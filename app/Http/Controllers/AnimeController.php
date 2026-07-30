<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AnimeController extends Controller
{
    private function getStoragePath()
    {
        return env('ANIME_STORAGE_PATH', 'E:/FolderAnime');
    }

    /**
     * Menampilkan Katalog Beranda, Filter Musim, Browse All, & Hero Slider Banner
     */
    public function index(Request $request)
    {
        $page          = (int) $request->get('page', 1);
        $search        = trim($request->get('search', ''));
        $selectedGenre = $request->get('genre', '');
        $localOnly     = $request->get('local_only', 0);
        $browseAll     = $request->get('browse_all', 0);
        
        $selectedSeason = strtoupper($request->get('season', ''));
        $selectedYear   = (int) $request->get('year', date('Y'));

        // 1. Fetch 5 Anime Trending untuk Hero Banner Slider
        $bannerList = Cache::remember('hero_banner_trending_v6', now()->addHours(6), function () {
            try {
                $query = '
                query {
                  Page (page: 1, perPage: 5) {
                    media (type: ANIME, sort: TRENDING_DESC) {
                      title { romaji english }
                      bannerImage
                      coverImage { extraLarge }
                      description
                      averageScore
                      genres
                      isAdult
                      trailer { id site }
                    }
                  }
                }';

                $res = Http::withoutVerifying()->timeout(5)->post('https://graphql.anilist.co', [
                    'query' => $query
                ]);

                if ($res->successful() && !empty($res->json()['data']['Page']['media'])) {
                    return collect($res->json()['data']['Page']['media'])->map(function ($item) {
                        return [
                            'title'    => $item['title']['english'] ?? $item['title']['romaji'],
                            'slug'     => Str::slug($item['title']['english'] ?? $item['title']['romaji']),
                            'banner'   => $item['bannerImage'] ?? $item['coverImage']['extraLarge'],
                            'score'    => $item['averageScore'] ? ($item['averageScore'] / 10) : 'N/A',
                            'synopsis' => Str::limit(strip_tags($item['description'] ?? ''), 160),
                            'genres'   => array_slice($item['genres'] ?? [], 0, 3),
                            'is_adult' => $item['isAdult'] ?? false,
                        ];
                    })->toArray();
                }
            } catch (\Exception $e) {}
            return [];
        });

        // 2. Scan Folder Penyimpanan Lokal
        $basePath = $this->getStoragePath();
        $localFolders = [];

        if (File::exists($basePath)) {
            $dirs = File::directories($basePath);
            foreach ($dirs as $dir) {
                $folderName = basename($dir);
                $subDirectories = File::directories($dir);
                if (count($subDirectories) > 0) {
                    $videos = File::glob($subDirectories[0] . '/*.{mp4,mkv,avi}', GLOB_BRACE);
                } else {
                    $videos = File::glob($dir . '/*.{mp4,mkv,avi}', GLOB_BRACE);
                }

                $localFolders[Str::slug($folderName)] = [
                    'title'  => $folderName,
                    'count'  => count($videos),
                    'folder' => $dir,
                ];
            }
        }

        // 3. Filter: Hanya Tampilkan Koleksi Lokal
        if ($localOnly) {
            $animeList = [];
            foreach ($localFolders as $slug => $data) {
                $coverImage = null;
                if (File::exists($data['folder'] . '/cover.jpg')) {
                    $coverImage = asset('storage/anime/' . $data['title'] . '/cover.jpg');
                } else {
                    $coverImage = Cache::remember('cover_api_' . $slug, now()->addDays(14), function () use ($data) {
                        try {
                            $query = 'query ($search: String) { Media (search: $search, type: ANIME) { coverImage { extraLarge } } }';
                            $res = Http::withoutVerifying()->timeout(3)->post('https://graphql.anilist.co', [
                                'query' => $query,
                                'variables' => ['search' => $data['title']]
                            ]);
                            if ($res->successful() && !empty($res->json()['data']['Media']['coverImage']['extraLarge'])) {
                                return $res->json()['data']['Media']['coverImage']['extraLarge'];
                            }
                        } catch (\Exception $e) {}
                        return 'https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png';
                    });
                }

                $animeList[] = [
                    'title'           => $data['title'],
                    'slug'            => $slug,
                    'image'           => $coverImage,
                    'score'           => 'Lokal',
                    'synopsis'        => 'Anime ini tersimpan di penyimpanan lokal server.',
                    'genres'          => ['Koleksi Lokal'],
                    'has_local_video' => true,
                    'total_episodes'  => $data['count'],
                    'is_adult'        => false,
                    'trailer_id'      => null,
                ];
            }

            $allGenres = ['Action', 'Adventure', 'Comedy', 'Drama', 'Ecchi', 'Fantasy', 'Horror', 'Mecha', 'Romance', 'Sci-Fi', 'Slice of Life', 'Supernatural'];
            $hasNextPage = false;

            return view('index', compact('animeList', 'page', 'search', 'selectedGenre', 'allGenres', 'hasNextPage', 'selectedSeason', 'selectedYear', 'browseAll', 'bannerList'));
        }

        // 4. Ambil Katalog API
        $cacheKey = 'cat_v6_p' . $page . '_s' . Str::slug($search) . '_g' . Str::slug($selectedGenre) . '_sea' . $selectedSeason . '_' . $selectedYear . '_b' . $browseAll;
        $apiResult = Cache::remember($cacheKey, now()->addHours(12), function () use ($page, $search, $selectedGenre, $selectedSeason, $selectedYear, $browseAll) {
            return $this->fetchFromAniList($page, $search, $selectedGenre, $selectedSeason, $selectedYear, $browseAll);
        });

        $catalog = $apiResult['items'] ?? [];
        $hasNextPage = $apiResult['hasNextPage'] ?? false;

        $animeList = [];
        if (!empty($catalog)) {
            foreach ($catalog as $item) {
                $slug = Str::slug($item['title']);
                $hasLocalVideo = isset($localFolders[$slug]) && $localFolders[$slug]['count'] > 0;

                $animeList[] = [
                    'title'           => $item['title'],
                    'slug'            => $slug,
                    'image'           => $item['image'],
                    'score'           => $item['score'],
                    'synopsis'        => $item['synopsis'] ?? '',
                    'genres'          => $item['genres'] ?? [],
                    'status'          => $item['status'] ?? 'FINISHED',
                    'has_local_video' => $hasLocalVideo,
                    'total_episodes'  => $hasLocalVideo ? $localFolders[$slug]['count'] : 0,
                    'is_adult'        => $item['is_adult'] ?? false,
                    'trailer_id'      => $item['trailer_id'] ?? null,
                ];
            }
        }

        $allGenres = ['Action', 'Adventure', 'Comedy', 'Drama', 'Ecchi', 'Fantasy', 'Horror', 'Mecha', 'Romance', 'Sci-Fi', 'Slice of Life', 'Supernatural'];

        return view('index', compact('animeList', 'page', 'search', 'selectedGenre', 'allGenres', 'hasNextPage', 'selectedSeason', 'selectedYear', 'browseAll', 'bannerList'));
    }

    private function fetchFromAniList($page, $search, $genre = '', $season = '', $year = 2026, $browseAll = 0)
    {
        try {
            $query = '
            query ($page: Int, $search: String, $genre: String, $season: MediaSeason, $seasonYear: Int, $status_in: [MediaStatus]) {
              Page (page: $page, perPage: 42) {
                pageInfo { hasNextPage }
                media (search: $search, genre: $genre, season: $season, seasonYear: $seasonYear, status_in: $status_in, type: ANIME, sort: POPULARITY_DESC) {
                  title { romaji english }
                  coverImage { extraLarge }
                  averageScore
                  description
                  genres
                  status
                  isAdult
                  trailer { id site }
                }
              }
            }';

            $variables = ['page' => $page];
            if (!empty($search)) $variables['search'] = $search;
            if (!empty($genre)) $variables['genre'] = $genre;
            
            if ($browseAll || empty($season)) {
                $variables['status_in'] = ['FINISHED', 'RELEASING'];
            }

            if (!empty($season)) {
                $variables['season']     = $season;
                $variables['seasonYear'] = $year;
            }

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
                        'title'      => $item['title']['english'] ?? $item['title']['romaji'],
                        'image'      => $item['coverImage']['extraLarge'],
                        'score'      => $item['averageScore'] ? ($item['averageScore'] / 10) : 'N/A',
                        'synopsis'   => strip_tags($item['description'] ?? 'Informasi sinopsis belum tersedia.'),
                        'genres'     => array_slice($item['genres'] ?? [], 0, 3),
                        'status'     => $item['status'] ?? 'FINISHED',
                        'is_adult'   => $item['isAdult'] ?? false,
                        'trailer_id' => $trailerId,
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
        $folderTitle = ucfirst(str_replace('-', ' ', $slug));

        foreach ($folders as $folder) {
            $folderName = basename($folder);
            if (Str::slug($folderName) === $slug) {
                $folderTitle = $folderName;
                $subDirectories = File::directories($folder);
                
                if (count($subDirectories) > 0) {
                    $videos = File::glob($subDirectories[0] . '/*.{mp4,mkv,avi}', GLOB_BRACE);
                } else {
                    $videos = File::glob($folder . '/*.{mp4,mkv,avi}', GLOB_BRACE);
                }

                foreach ($videos as $index => $video) {
                    $episodes[] = [
                        'episode' => $index + 1,
                        'file_name' => basename($video),
                    ];
                }
                $hasVideo = count($episodes) > 0;
                break;
            }
        }

        $animeDetail = Cache::remember('detail_info_v6_' . $slug, now()->addDays(7), function () use ($slug, $folderTitle) {
            try {
                $cleanSearch = str_replace('-', ' ', $slug);
                
                $searchQueries = [
                    $cleanSearch,
                    trim(preg_replace('/season\s*\d+/i', '', $cleanSearch)),
                    str_replace('rezero', 're:zero', $cleanSearch),
                    explode(' ', $cleanSearch)[0] ?? $cleanSearch,
                ];

                $gqlQuery = '
                query ($search: String) {
                  Media (search: $search, type: ANIME) {
                    title { romaji english }
                    coverImage { extraLarge }
                    description
                    episodes
                    status
                    seasonYear
                    studios (isMain: true) { nodes { name } }
                    genres
                    averageScore
                    trailer { id site }
                  }
                }';

                $mediaData = null;

                foreach ($searchQueries as $q) {
                    if (empty(trim($q))) continue;

                    $res = Http::withoutVerifying()->timeout(5)->post('https://graphql.anilist.co', [
                        'query' => $gqlQuery,
                        'variables' => ['search' => $q]
                    ]);

                    if ($res->successful() && !empty($res->json()['data']['Media'])) {
                        $mediaData = $res->json()['data']['Media'];
                        break;
                    }
                }

                if ($mediaData) {
                    $m = $mediaData;
                    $rawSynopsis = strip_tags($m['description'] ?? 'Informasi sinopsis belum tersedia.');

                    $synopsisIndo = $rawSynopsis;
                    if (!empty($rawSynopsis) && $rawSynopsis !== 'Informasi sinopsis belum tersedia.') {
                        try {
                            $trRes = Http::withoutVerifying()->timeout(5)->get('https://translate.googleapis.com/translate_a/single', [
                                'client' => 'gtx',
                                'sl'     => 'auto',
                                'tl'     => 'id',
                                'dt'     => 't',
                                'q'      => $rawSynopsis
                            ]);

                            if ($trRes->successful() && isset($trRes->json()[0])) {
                                $translatedText = '';
                                foreach ($trRes->json()[0] as $sentence) {
                                    $translatedText .= $sentence[0] ?? '';
                                }
                                if (!empty(trim($translatedText))) {
                                    $synopsisIndo = $translatedText;
                                }
                            }
                        } catch (\Exception $e) {}
                    }

                    $trailerId = null;
                    if (isset($m['trailer']['site']) && $m['trailer']['site'] === 'youtube') {
                        $trailerId = $m['trailer']['id'];
                    }

                    return [
                        'title'      => $m['title']['english'] ?? $m['title']['romaji'] ?? $folderTitle,
                        'image'      => $m['coverImage']['extraLarge'] ?? 'https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png',
                        'synopsis'   => $synopsisIndo,
                        'episodes'   => $m['episodes'] ?? '?',
                        'status'     => $m['status'] ?? 'Finished',
                        'studio'     => $m['studios']['nodes'][0]['name'] ?? 'N/A',
                        'genres'     => $m['genres'] ?? ['Action', 'Fantasy'],
                        'score'      => $m['averageScore'] ? ($m['averageScore'] / 10) : 'N/A',
                        'trailer_id' => $trailerId,
                    ];
                }
            } catch (\Exception $e) {}

            return [
                'title'      => $folderTitle,
                'image'      => 'https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png',
                'synopsis'   => 'Informasi detail untuk anime ini belum tersedia dari server API.',
                'episodes'   => '?',
                'status'     => 'Upcoming',
                'studio'     => 'N/A',
                'genres'     => ['Action', 'Fantasy'],
                'score'      => 'N/A',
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

        foreach ($folders as $folder) {
            $folderName = basename($folder);
            if (Str::slug($folderName) === $slug) {
                $folderTitle = $folderName;
                
                $subDirectories = File::directories($folder);
                
                if (count($subDirectories) > 0) {
                    foreach ($subDirectories as $subDir) {
                        $sName = basename($subDir);
                        preg_match('/\d+/', $sName, $m);
                        $sNum = isset($m[0]) ? (int)$m[0] : 1;
                        $availableSeasons[$sNum] = $sName;
                    }

                    $targetSeasonFolder = $folder . '/Season ' . $selectedSeason;
                    if (!File::exists($targetSeasonFolder)) {
                        $targetSeasonFolder = $subDirectories[0];
                    }

                    $videos = File::glob($targetSeasonFolder . '/*.{mp4,mkv,avi}', GLOB_BRACE);
                } else {
                    $videos = File::glob($folder . '/*.{mp4,mkv,avi}', GLOB_BRACE);
                    $availableSeasons[1] = 'Season 1';
                }

                $totalLocalEps = count($videos);

                if (isset($videos[$eps - 1])) {
                    $videoFileName = basename($videos[$eps - 1]);
                    $currentVideoUrl = url('/stream-video/' . $slug . '/' . rawurlencode($videoFileName) . '?season=' . $selectedSeason);
                }
                break;
            }
        }

        $animeDetail = Cache::remember('watch_info_' . $slug, now()->addDays(7), function () use ($slug, $folderTitle) {
            try {
                $query = '
                query ($search: String) {
                  Media (search: $search, type: ANIME) {
                    id
                    title { romaji english }
                    genres
                  }
                }';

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

            return [
                'id'     => null,
                'title'  => $folderTitle,
                'genres' => ['Action', 'Comedy'],
            ];
        });

        $mainGenre = $animeDetail['genres'][0] ?? 'Action';
        $recommendations = Cache::remember('recommendations_' . Str::slug($mainGenre), now()->addHours(12), function () use ($mainGenre) {
            try {
                $query = '
                query ($genre: String) {
                  Page (page: 1, perPage: 6) {
                    media (genre: $genre, type: ANIME, sort: POPULARITY_DESC) {
                      title { romaji english }
                      coverImage { large }
                      averageScore
                    }
                  }
                }';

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
            'slug', 'eps', 'folderTitle', 'currentVideoUrl', 
            'totalLocalEps', 'animeDetail', 'recommendations', 'mainGenre',
            'availableSeasons', 'selectedSeason'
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
            foreach ($folders as $folder) {
                if (Str::slug(basename($folder)) === $slug) {
                    $possiblePathSeason = $folder . '/Season ' . $selectedSeason . '/' . $filename;
                    $possiblePathDirect = $folder . '/' . $filename;

                    if (File::exists($possiblePathSeason)) {
                        $filePath = $possiblePathSeason;
                    } elseif (File::exists($possiblePathDirect)) {
                        $filePath = $possiblePathDirect;
                    }
                    break;
                }
            }
        }

        if (!$filePath) {
            abort(404, 'File video tidak ditemukan');
        }

        $size = filesize($filePath);
        $file = fopen($filePath, 'rb');
        $mime = mime_content_type($filePath) ?: 'video/mp4';

        $headers = [
            'Content-Type' => $mime,
            'Content-Length' => $size,
            'Accept-Ranges' => 'bytes',
        ];

        return response()->stream(function () use ($file) {
            fpassthru($file);
            if (is_resource($file)) {
                fclose($file);
            }
        }, 200, $headers);
    }

    public function streamSubtitle($slug, $eps)
    {
        $eps = (int) $eps;
        $basePath = $this->getStoragePath();
        $subPath = null;

        if (File::exists($basePath)) {
            $folders = File::directories($basePath);
            foreach ($folders as $folder) {
                if (Str::slug(basename($folder)) === $slug) {
                    $subFiles = File::glob($folder . '/*.{ass,vtt,srt}', GLOB_BRACE);
                    sort($subFiles);

                    if (isset($subFiles[$eps - 1])) {
                        $subPath = $subFiles[$eps - 1];
                    }
                    break;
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