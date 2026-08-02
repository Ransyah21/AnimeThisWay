<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AnimeController extends Controller
{
    private function getStoragePath()
    {
        if (File::exists('/mnt/anime_pc')) {
            return '/mnt/anime_pc';
        }
        return env('ANIME_STORAGE_PATH', 'E:/FolderAnime');
    }

    private function cleanFolderKeyword($name)
    {
        $clean = preg_replace('/\[.*?\]|\(.*?\)|S\d+E\d+.*|season\s*\d+|1080p|720p|bluray|v\d+/i', '', $name);
        $clean = str_replace(['_', '-', '.', 'mkv', 'mp4', 'avi'], ' ', $clean);
        return strtolower(trim(preg_replace('/\s+/', ' ', $clean)));
    }

    private function extractSeasonNumber($string)
    {
        $string = strtolower($string);
        if (preg_match('/(\d+)(?:st|nd|rd|th)[\s\-]*season/i', $string, $m)) {
            return (int) $m[1];
        }
        if (preg_match('/season[\s\-]?(\d+)|(?:^|[^a-z0-9])s(\d{1,2})(?:[^a-z0-9]|$)/i', $string, $m)) {
            return (int) ($m[1] ?: $m[2]);
        }
        return null;
    }

    private function findMatchingFolder($folders, $targetSlug)
    {
        $targetSlug   = strtolower($targetSlug);
        $targetSeason = $this->extractSeasonNumber($targetSlug);

        foreach ($folders as $folder) {
            $folderName   = basename($folder);
            $folderSlug   = strtolower(Str::slug($folderName));
            $folderSeason = $this->extractSeasonNumber($folderSlug);

            if ($targetSeason !== null) {
                if ($folderSeason === null || $targetSeason !== $folderSeason) {
                    continue;
                }
            } else {
                if ($folderSeason !== null && $folderSeason > 1) {
                    continue;
                }
            }

            if ($folderSlug === $targetSlug) {
                return $folder;
            }

            similar_text($targetSlug, $folderSlug, $percent);
            if ($percent >= 75) {
                return $folder;
            }
        }

        return null;
    }

    private function getLocalServerAnimeList($folders)
    {
        $localServerList = [];
        foreach ($folders as $dir) {
            $folderName = basename($dir);
            $slug = Str::slug($folderName);

            $videos = File::glob($dir . '/*.{mp4,mkv,avi,MP4,MKV,AVI}', GLOB_BRACE);
            if (count($videos) === 0) {
                $subDirectories = File::directories($dir);
                foreach ($subDirectories as $subDir) {
                    $subVideos = File::glob($subDir . '/*.{mp4,mkv,avi,MP4,MKV,AVI}', GLOB_BRACE);
                    $videos = array_merge($videos, $subVideos);
                }
            }

            if (count($videos) > 0) {
                $coverImage = Cache::remember('cover_api_v99_' . $slug, now()->addDays(14), function () use ($folderName) {
                    try {
                        $cleanSearch = preg_replace('/(\d+)(?:st|nd|rd|th)[\s\-]*season/i', 'Season $1', $folderName);
                        if (str_contains(strtolower($cleanSearch), 'rezero')) {
                            $cleanSearch = preg_replace('/rezero/i', 'Re:Zero', $cleanSearch);
                        }

                        $query = 'query ($search: String) { Media (search: $search, type: ANIME, sort: SEARCH_MATCH) { coverImage { extraLarge large } } }';
                        $res = Http::withoutVerifying()->timeout(4)->post('https://graphql.anilist.co', [
                            'query' => $query,
                            'variables' => ['search' => $cleanSearch]
                        ]);

                        if ($res->successful() && !empty($res->json()['data']['Media']['coverImage'])) {
                            $img = $res->json()['data']['Media']['coverImage'];
                            return $img['extraLarge'] ?? $img['large'];
                        }
                    } catch (\Exception $e) {}

                    return 'https://cdn.myanimelist.net/images/anime/11/88097.jpg';
                });

                $localServerList[] = [
                    'title'           => $folderName,
                    'slug'            => $slug,
                    'image'           => $coverImage,
                    'score'           => 'Lokal',
                    'synopsis'        => 'Anime ini siap ditonton langsung dari server HDD.',
                    'genres'          => ['Koleksi Server'],
                    'has_local_video' => true,
                    'total_episodes'  => count($videos),
                    'is_adult'        => false,
                    'trailer_id'      => null,
                    'next_airing_episode' => null,
                ];
            }
        }
        return $localServerList;
    }

    public function index(Request $request)
    {
        $page          = (int) $request->get('page', 1);
        $search        = trim($request->get('search', ''));
        $browseAll     = $request->get('browse_all', 0);
        $sortParam     = $request->get('sort', '');
        $localOnly     = $request->get('local_only', 0);

        // Tangkap Array Multi-Genre
        $selectedGenres = $request->get('genres', []);
        if (is_string($selectedGenres)) {
            $selectedGenres = array_filter(explode(',', $selectedGenres));
        }

        $currentYear  = (int) date('Y');
        $currentMonth = (int) date('n');

        $autoSeason = 'WINTER';
        if ($currentMonth >= 3 && $currentMonth <= 5) $autoSeason = 'SPRING';
        elseif ($currentMonth >= 6 && $currentMonth <= 8) $autoSeason = 'SUMMER';
        elseif ($currentMonth >= 9 && $currentMonth <= 11) $autoSeason = 'FALL';

        $selectedSeason = strtoupper($request->get('season', ''));
        $selectedYear   = (int) $request->get('year', $currentYear);

        $basePath = $this->getStoragePath();
        $folders = File::exists($basePath) ? File::directories($basePath) : [];

        // Daftar Genre Lengkap Komplit (Main Genres + Themes/Sub-Genres)
        $allGenres = [
            'Action', 'Adventure', 'Avant Garde', 'Boys Love', 'Comedy', 'Drama', 
            'Fantasy', 'Girls Love', 'Gourmet', 'Horror', 'Mystery', 'Romance', 
            'Sci-Fi', 'Slice of Life', 'Sports', 'Supernatural', 'Suspense',
            'Isekai', 'Cyberpunk', 'Harem', 'Psychological', 'School', 'Mecha', 
            'Military', 'Music', 'Parody', 'Super Power', 'Survival', 'Time Travel', 
            'Vampire', 'Video Game', 'Workplace', 'Historical', 'Martial Arts'
        ];

        // Status Full Catalog Mode (Cuma Aktif Pas Browse All, Search, Filter Genre, atau Season)
        $isFullCatalogMode = (bool) ($browseAll || !empty($search) || !empty($selectedGenres) || !empty($selectedSeason) || $localOnly);

        if ($isFullCatalogMode) {
            if ($localOnly) {
                $animeList = $this->getLocalServerAnimeList($folders);
                $hasNextPage = false;
            } else {
                $sortQuery = 'POPULARITY_DESC';
                $statusQuery = null;
                $formatQuery = null;

                if ($sortParam === 'UPDATED') {
                    $sortQuery = 'UPDATED_AT';
                    $statusQuery = ['RELEASING'];
                    $formatQuery = ['TV', 'TV_SHORT'];
                } elseif ($sortParam === 'POPULARITY') {
                    $sortQuery = 'POPULARITY_DESC';
                }

                $cacheKey = 'cat_full_v100_p' . $page . '_s' . Str::slug($search) . '_g' . implode('-', $selectedGenres) . '_sea' . $selectedSeason . '_sort' . $sortParam;
                $apiResult = Cache::remember($cacheKey, now()->addHours(3), function () use ($page, $search, $selectedGenres, $selectedSeason, $selectedYear, $sortQuery, $statusQuery, $formatQuery) {
                    return $this->fetchFromAniList($page, $search, $selectedGenres, $selectedSeason, $selectedYear, $sortQuery, 42, $statusQuery, $formatQuery);
                });

                $animeList = $this->attachLocalFolderData($apiResult['items'] ?? [], $folders);
                $hasNextPage = $apiResult['hasNextPage'] ?? false;
            }

            return view('index', compact('animeList', 'page', 'search', 'selectedGenres', 'allGenres', 'hasNextPage', 'selectedSeason', 'selectedYear', 'browseAll', 'isFullCatalogMode'));
        }

        // Beranda Utama (3 Seksi Terpisah)
        $popularList = Cache::remember('home_popular_v100_' . $autoSeason . '_' . $currentYear, now()->addHours(4), function () use ($currentYear, $autoSeason) {
            return $this->fetchFromAniList(1, '', [], $autoSeason, $currentYear, 'TRENDING_DESC', 12)['items'];
        });

        $localServerList = $this->getLocalServerAnimeList($folders);

        $latestList = Cache::remember('home_latest_v100', now()->addMinutes(20), function () {
            return $this->fetchFromAniList(1, '', [], '', null, 'UPDATED_AT', 12, ['RELEASING'], ['TV', 'TV_SHORT'])['items'];
        });

        $popularList = $this->attachLocalFolderData($popularList, $folders);
        $latestList  = $this->attachLocalFolderData($latestList, $folders);

        return view('index', compact('popularList', 'localServerList', 'latestList', 'page', 'search', 'selectedGenres', 'allGenres', 'selectedSeason', 'selectedYear', 'browseAll', 'isFullCatalogMode'));
    }

    private function attachLocalFolderData($items, $folders)
    {
        $animeList = [];
        foreach ($items as $item) {
            $slug = Str::slug($item['title']);
            $matchedFolder = $this->findMatchingFolder($folders, $slug);
            $hasLocalVideo = $matchedFolder !== null;

            $totalEps = 0;
            if ($hasLocalVideo) {
                $subDirectories = File::directories($matchedFolder);
                $videos = count($subDirectories) > 0
                    ? File::glob($subDirectories[0] . '/*.{mp4,mkv,avi}', GLOB_BRACE)
                    : File::glob($matchedFolder . '/*.{mp4,mkv,avi}', GLOB_BRACE);
                $totalEps = count($videos);
            }

            $airingInfo = null;
            if (!empty($item['nextAiringEpisode'])) {
                $airingAt = $item['nextAiringEpisode']['airingAt'];
                $nextAiringDate = \Carbon\Carbon::createFromTimestamp($airingAt)->setTimezone('Asia/Jakarta');
                $airingInfo = [
                    'episode' => $item['nextAiringEpisode']['episode'],
                    'time'    => $nextAiringDate->translatedFormat('d M (H:i) \W\I\B'),
                ];
            }

            $animeList[] = array_merge($item, [
                'slug'                => $slug,
                'has_local_video'     => $hasLocalVideo,
                'total_episodes'      => $totalEps,
                'next_airing_episode' => $airingInfo,
            ]);
        }
        return $animeList;
    }

    private function fetchFromAniList($page, $search = '', $genres = [], $season = '', $year = null, $sort = 'POPULARITY_DESC', $perPage = 42, $statusIn = null, $formatIn = null)
    {
        try {
            $query = '
            query ($page: Int, $perPage: Int, $search: String, $genre_in: [String], $season: MediaSeason, $seasonYear: Int, $status_in: [MediaStatus], $format_in: [MediaFormat], $sort: [MediaSort]) {
              Page (page: $page, perPage: $perPage) {
                pageInfo { hasNextPage }
                media (search: $search, genre_in: $genre_in, season: $season, seasonYear: $seasonYear, status_in: $status_in, format_in: $format_in, sort: $sort, type: ANIME) {
                  title { romaji english }
                  coverImage { extraLarge large }
                  averageScore
                  description
                  genres
                  status
                  isAdult
                  trailer { id site }
                  nextAiringEpisode {
                    airingAt
                    timeUntilAiring
                    episode
                  }
                }
              }
            }';

            $variables = ['page' => $page, 'perPage' => $perPage, 'sort' => [$sort]];
            if (!empty($search)) $variables['search'] = $search;
            if (!empty($genres) && is_array($genres)) $variables['genre_in'] = array_values($genres);
            if (!empty($season)) $variables['season'] = $season;
            if (!empty($year)) $variables['seasonYear'] = $year;
            if ($statusIn) $variables['status_in'] = $statusIn;
            if ($formatIn) $variables['format_in'] = $formatIn;

            $res = Http::withoutVerifying()->timeout(6)->post('https://graphql.anilist.co', [
                'query'     => $query,
                'variables' => $variables
            ]);

            if ($res->successful() && !empty($res->json()['data']['Page'])) {
                $pageData = $res->json()['data']['Page'];
                $items = collect($pageData['media'] ?? [])->map(function ($item) {
                    $trailerId = null;
                    if (isset($item['trailer']['site']) && $item['trailer']['site'] === 'youtube') {
                        $trailerId = $item['trailer']['id'];
                    }

                    return [
                        'title'             => $item['title']['english'] ?? $item['title']['romaji'],
                        'image'             => $item['coverImage']['extraLarge'] ?? $item['coverImage']['large'],
                        'score'             => $item['averageScore'] ? ($item['averageScore'] / 10) : 'N/A',
                        'synopsis'          => strip_tags($item['description'] ?? 'Informasi sinopsis belum tersedia.'),
                        'genres'            => array_slice($item['genres'] ?? [], 0, 3),
                        'status'            => $item['status'] ?? 'FINISHED',
                        'is_adult'          => $item['isAdult'] ?? false,
                        'trailer_id'        => $trailerId,
                        'nextAiringEpisode' => $item['nextAiringEpisode'] ?? null,
                    ];
                })->toArray();

                return [
                    'items'       => $items,
                    'hasNextPage' => $pageData['pageInfo']['hasNextPage'] ?? false
                ];
            }
        } catch (\Exception $e) {}

        return ['items' => [], 'hasNextPage' => false];
    }

    public function show($slug)
    {
        $basePath = $this->getStoragePath();
        $folders = File::exists($basePath) ? File::directories($basePath) : [];
        $episodes = [];
        $hasVideo = false;

        $folderTitle = ucwords(str_replace('-', ' ', $slug));
        $matchedFolder = $this->findMatchingFolder($folders, $slug);

        if ($matchedFolder) {
            $folderTitle = basename($matchedFolder);
            $subDirectories = File::directories($matchedFolder);

            if (count($subDirectories) > 0) {
                $videos = File::glob($subDirectories[0] . '/*.{mp4,mkv,avi,MP4,MKV,AVI}', GLOB_BRACE);
            } else {
                $videos = File::glob($matchedFolder . '/*.{mp4,mkv,avi,MP4,MKV,AVI}', GLOB_BRACE);
            }

            natsort($videos);
            $videos = array_values($videos);

            foreach ($videos as $index => $video) {
                $episodes[] = [
                    'episode' => $index + 1,
                    'file_name' => basename($video),
                ];
            }
            $hasVideo = count($episodes) > 0;
        }

        $animeDetail = Cache::remember('detail_info_v100_' . $slug, now()->addDays(7), function () use ($slug, $folderTitle) {
            try {
                $searchQuery = str_replace('-', ' ', $slug);
                $searchQuery = preg_replace('/(\d+)(?:st|nd|rd|th)[\s\-]*season/i', 'Season $1', $searchQuery);
                if (str_contains(strtolower($searchQuery), 'rezero')) {
                    $searchQuery = preg_replace('/rezero/i', 'Re:Zero', $searchQuery);
                }

                $gqlQuery = '
                query ($search: String) {
                  Media (search: $search, type: ANIME, sort: SEARCH_MATCH) {
                    id
                    title { romaji english native }
                    coverImage { extraLarge large }
                    synonyms format episodes status
                    startDate { year month day } endDate { year month day }
                    season seasonYear
                    studios { edges { isMain node { name } } }
                    source genres duration averageScore popularity favourites isAdult
                    trailer { id site } description
                  }
                }';

                $res = Http::withoutVerifying()->timeout(4)->post('https://graphql.anilist.co', [
                    'query' => $gqlQuery,
                    'variables' => ['search' => $searchQuery]
                ]);

                if ($res->successful() && !empty($res->json()['data']['Media'])) {
                    $m = $res->json()['data']['Media'];
                    $rawSynopsis = strip_tags($m['description'] ?? 'Informasi sinopsis belum tersedia.');

                    $synopsisIndo = $rawSynopsis;
                    if (!empty($rawSynopsis) && $rawSynopsis !== 'Informasi sinopsis belum tersedia.') {
                        try {
                            $trRes = Http::withoutVerifying()->timeout(3)->get('https://translate.googleapis.com/translate_a/single', [
                                'client' => 'gtx',
                                'sl' => 'auto',
                                'tl' => 'id',
                                'dt' => 't',
                                'q' => $rawSynopsis
                            ]);
                            if ($trRes->successful() && isset($trRes->json()[0])) {
                                $translatedText = '';
                                foreach ($trRes->json()[0] as $s) {
                                    $translatedText .= $s[0] ?? '';
                                }
                                if (!empty(trim($translatedText))) {
                                    $synopsisIndo = $translatedText;
                                }
                            }
                        } catch (\Exception $e) {}
                    }

                    $mainStudio = 'N/A';
                    $producers = [];
                    if (!empty($m['studios']['edges'])) {
                        foreach ($m['studios']['edges'] as $edge) {
                            if ($edge['isMain']) {
                                $mainStudio = $edge['node']['name'];
                            } else {
                                $producers[] = $edge['node']['name'];
                            }
                        }
                    }

                    $startStr = isset($m['startDate']['year']) ? $m['startDate']['year'] . '-' . ($m['startDate']['month'] ?? '1') . '-' . ($m['startDate']['day'] ?? '1') : '?';
                    $endStr = isset($m['endDate']['year']) ? $m['endDate']['year'] . '-' . ($m['endDate']['month'] ?? '1') . '-' . ($m['endDate']['day'] ?? '1') : '?';

                    $coverUrl = $m['coverImage']['extraLarge'] ?? $m['coverImage']['large'] ?? null;

                    return [
                        'title_jp'     => $folderTitle,
                        'title_en'     => $m['title']['english'] ?? '-',
                        'title_native' => $m['title']['native'] ?? '-',
                        'synonyms'     => implode(', ', array_slice($m['synonyms'] ?? [], 0, 3)),
                        'image'        => $coverUrl ?: 'https://cdn.myanimelist.net/images/anime/11/88097.jpg',
                        'synopsis'     => $synopsisIndo,
                        'format'       => $m['format'] ?? 'TV',
                        'episodes'     => $m['episodes'] ?? '?',
                        'status'       => $m['status'] ?? 'Finished Airing',
                        'aired'        => "$startStr to $endStr",
                        'premiered'    => ($m['season'] ?? '') . ' ' . ($m['seasonYear'] ?? ''),
                        'studio'       => $mainStudio,
                        'producers'    => count($producers) ? implode(', ', array_slice($producers, 0, 2)) : 'N/A',
                        'source'       => $m['source'] ?? 'Original',
                        'genres'       => $m['genres'] ?? ['Action'],
                        'duration'     => ($m['duration'] ?? '24') . ' min. per ep.',
                        'rating'       => ($m['isAdult'] ?? false) ? 'R+ - Mild Nudity' : 'PG-13 - Teens 13+',
                        'score'        => $m['averageScore'] ? ($m['averageScore'] / 10) : 'N/A',
                        'popularity'   => '#' . ($m['popularity'] ?? '?'),
                        'members'      => number_format($m['favourites'] ?? 0),
                        'trailer_id'   => ($m['trailer']['site'] ?? '') === 'youtube' ? $m['trailer']['id'] : null,
                    ];
                }
            } catch (\Exception $e) {}

            return [
                'title_jp' => $folderTitle,
                'title_en' => '-',
                'title_native' => '-',
                'synonyms' => '-',
                'image' => 'https://cdn.myanimelist.net/images/anime/11/88097.jpg',
                'synopsis' => 'Informasi detail belum tersedia.',
                'format' => 'TV',
                'episodes' => '?',
                'status' => 'Unknown',
                'aired' => '?',
                'premiered' => '?',
                'studio' => 'N/A',
                'producers' => 'N/A',
                'source' => 'Manga',
                'genres' => ['Action'],
                'duration' => '24 min.',
                'rating' => 'PG-13',
                'score' => 'N/A',
                'popularity' => '?',
                'members' => '0',
                'trailer_id' => null,
            ];
        });

        $selectedAnime = array_merge($animeDetail, [
            'slug'            => $slug,
            'local_episodes'  => $episodes,
            'has_local_video' => $hasVideo
        ]);

        return view('anime', compact('selectedAnime'));
    }

    public function watch($slug, $eps, Request $request)
    {
        $eps = (int) $eps;
        $selectedSeason = (int) $request->get('season', 1);
        $basePath = $this->getStoragePath();
        $folders = File::exists($basePath) ? File::directories($basePath) : [];

        $folderTitle = ucfirst(str_replace('-', ' ', $slug));
        $currentVideoUrl = null;
        $totalLocalEps = 0;
        $availableSeasons = [];

        $matchedFolder = $this->findMatchingFolder($folders, $slug);

        if ($matchedFolder) {
            $folderTitle = basename($matchedFolder);
            $subDirectories = File::directories($matchedFolder);

            if (count($subDirectories) > 0) {
                foreach ($subDirectories as $subDir) {
                    $sName = basename($subDir);
                    preg_match('/\d+/', $sName, $m);
                    $sNum = isset($m[0]) ? (int)$m[0] : 1;
                    $availableSeasons[$sNum] = $sName;
                }

                $targetSeasonFolder = $matchedFolder . '/Season ' . $selectedSeason;
                if (!File::exists($targetSeasonFolder)) {
                    $targetSeasonFolder = $subDirectories[0];
                }

                $videos = File::glob($targetSeasonFolder . '/*.{mp4,mkv,avi}', GLOB_BRACE);
            } else {
                $videos = File::glob($matchedFolder . '/*.{mp4,mkv,avi}', GLOB_BRACE);
                $availableSeasons[1] = 'Season 1';
            }

            natsort($videos);
            $videos = array_values($videos);
            $totalLocalEps = count($videos);

            if (isset($videos[$eps - 1])) {
                $videoFileName = basename($videos[$eps - 1]);
                $currentVideoUrl = url('/stream-video/' . $slug . '/' . rawurlencode($videoFileName) . '?season=' . $selectedSeason);
            }
        }

        $animeDetail = Cache::remember('watch_info_' . $slug, now()->addDays(7), function () use ($slug, $folderTitle) {
            try {
                $query = 'query ($search: String) { Media (search: $search, type: ANIME) { id title { romaji english } genres } }';
                $res = Http::withoutVerifying()->timeout(3)->post('https://graphql.anilist.co', [
                    'query' => $query,
                    'variables' => ['search' => str_replace('-', ' ', $slug)]
                ]);

                if ($res->successful() && !empty($res->json()['data']['Media'])) {
                    $m = $res->json()['data']['Media'];
                    return [
                        'id'     => $m['id'],
                        'title'  => $m['title']['english'] ?? $m['title']['romaji'] ?? $folderTitle,
                        'genres' => $m['genres'] ?? [],
                    ];
                }
            } catch (\Exception $e) {}

            return ['id' => null, 'title' => $folderTitle, 'genres' => ['Action', 'Comedy']];
        });

        $mainGenre = $animeDetail['genres'][0] ?? 'Action';
        $recommendations = Cache::remember('recommendations_' . Str::slug($mainGenre), now()->addHours(12), function () use ($mainGenre) {
            try {
                $query = 'query ($genre: String) { Page (page: 1, perPage: 6) { media (genre: $genre, type: ANIME, sort: POPULARITY_DESC) { title { romaji english } coverImage { large } averageScore } } }';
                $res = Http::withoutVerifying()->timeout(3)->post('https://graphql.anilist.co', [
                    'query' => $query,
                    'variables' => ['genre' => $mainGenre]
                ]);

                if ($res->successful() && !empty($res->json()['data']['Page']['media'])) {
                    return collect($res->json()['data']['Page']['media'])->map(function ($item) {
                        return [
                            'title' => $item['title']['english'] ?? $item['title']['romaji'],
                            'slug'  => Str::slug($item['title']['english'] ?? $item['title']['romaji']),
                            'image' => $item['coverImage']['large'],
                            'score' => $item['averageScore'] ? ($item['averageScore'] / 10) : 'N/A'
                        ];
                    })->toArray();
                }
            } catch (\Exception $e) {}

            return [];
        });

        return view('watch', compact(
            'slug',
            'eps',
            'folderTitle',
            'currentVideoUrl',
            'totalLocalEps',
            'animeDetail',
            'recommendations',
            'mainGenre',
            'availableSeasons',
            'selectedSeason'
        ));
    }

    public function streamVideo(Request $request, $slug, $filename)
    {
        $basePath = $this->getStoragePath();
        $filename = rawurldecode($filename);
        $selectedSeason = (int) $request->get('season', 1);
        $filePath = null;

        if (File::exists($basePath)) {
            $folders = File::directories($basePath);
            $matchedFolder = $this->findMatchingFolder($folders, $slug);

            if ($matchedFolder) {
                $possiblePathSeason = $matchedFolder . '/Season ' . $selectedSeason . '/' . $filename;
                $possiblePathDirect = $matchedFolder . '/' . $filename;

                if (File::exists($possiblePathSeason)) {
                    $filePath = $possiblePathSeason;
                } elseif (File::exists($possiblePathDirect)) {
                    $filePath = $possiblePathDirect;
                }
            }
        }

        if (!$filePath || !File::exists($filePath)) {
            abort(404, 'File video tidak ditemukan');
        }

        $response = new BinaryFileResponse($filePath);
        BinaryFileResponse::trustXSendfileTypeHeader();

        $mime = File::mimeType($filePath) ?: 'video/mp4';

        $response->headers->set('Content-Type', $mime);
        $response->headers->set('Accept-Ranges', 'bytes');

        return $response;
    }

    public function streamSubtitle($slug, $eps)
    {
        $eps = (int) $eps;
        $basePath = $this->getStoragePath();
        $subPath = null;

        if (File::exists($basePath)) {
            $folders = File::directories($basePath);
            $matchedFolder = $this->findMatchingFolder($folders, $slug);

            if ($matchedFolder) {
                $subFiles = File::glob($matchedFolder . '/*.{ass,vtt,srt}', GLOB_BRACE);
                sort($subFiles);

                if (isset($subFiles[$eps - 1])) {
                    $subPath = $subFiles[$eps - 1];
                }
            }
        }

        if (!$subPath || !File::exists($subPath)) {
            return response("WEBVTT\n\n", 200, ['Content-Type' => 'text/vtt']);
        }

        $content = File::get($subPath);
        $ext = strtolower(pathinfo($subPath, PATHINFO_EXTENSION));

        if ($ext === 'ass') {
            $vttContent = "WEBVTT\n\n";
            $lines = explode("\n", $content);

            foreach ($lines as $line) {
                if (str_starts_with(trim($line), 'Dialogue:')) {
                    $parts = explode(',', $line, 10);
                    if (count($parts) >= 10) {
                        $start = trim($parts[1]);
                        $end   = trim($parts[2]);
                        $text  = trim($parts[9]);

                        $sArr = explode(':', str_replace(',', '.', $start));
                        $eArr = explode(':', str_replace(',', '.', $end));

                        if (count($sArr) == 3 && count($eArr) == 3) {
                            $sTime = sprintf('%02d:%02d:%06.3f', $sArr[0], $sArr[1], $sArr[2]);
                            $eTime = sprintf('%02d:%02d:%06.3f', $eArr[0], $eArr[1], $eArr[2]);

                            $cleanText = preg_replace('/\{[^}]+\}/', '', $text);
                            $cleanText = str_replace(['\N', '\n'], ' ', $cleanText);
                            $cleanText = trim(preg_replace('/\s+/', ' ', $cleanText));

                            if (!empty($cleanText)) {
                                $vttContent .= "{$sTime} --> {$eTime}\n{$cleanText}\n\n";
                            }
                        }
                    }
                }
            }
            $content = $vttContent;
        }

        return response($content, 200, [
            'Content-Type' => 'text/vtt; charset=utf-8',
            'Access-Control-Allow-Origin' => '*'
        ]);
    }
}