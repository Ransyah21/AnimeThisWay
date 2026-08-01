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
        return env('ANIME_STORAGE_PATH', 'E:/FolderAnime');
    }

    /**
     * HELPER PINTAR: MemberSIHKAN KATA KUNCI NAMA FOLDER
     */
    private function cleanFolderKeyword($name)
    {
        $clean = preg_replace('/\[.*?\]|\(.*?\)|S\d+E\d+.*|season\s*\d+|1080p|720p|bluray|v\d+/i', '', $name);
        $clean = str_replace(['_', '-', '.', 'mkv', 'mp4', 'avi'], ' ', $clean);
        return strtolower(trim(preg_replace('/\s+/', ' ', $clean)));
    }

    /**
     * HELPER PINTAR: NGE-MATCHING SLUG WEB SAMA NAMA FOLDER LOKAL DENGAN PERSENTASE KEMIRIPAN
     */
/**
     * HELPER PINTAR: NGE-MATCHING SLUG WEB SAMA NAMA FOLDER LOKAL (DENGAN FILTER SEASON)
     */
    private function findMatchingFolder($folders, $targetSlug)
    {
        $cleanTarget = str_replace('-', ' ', $targetSlug);
        
        // 1. Cek Apakah URL/Slug Mengandung Nomor Season (misal: season-4, season-2, s4, s2)
        preg_match('/season\s*(\d+)|s0?(\d+)/i', $cleanTarget, $seasonMatches);
        $targetSeasonNum = $seasonMatches[1] ?? $seasonMatches[2] ?? null;

        $bestMatchFolder = null;
        $highestSimilarity = 0;

        foreach ($folders as $folder) {
            $folderName = basename($folder);
            $cleanFolder = $this->cleanFolderKeyword($folderName);

            // Cek Nomor Season di Nama Folder HDD
            preg_match('/season\s*(\d+)|s0?(\d+)/i', $folderName, $folderSeasonMatches);
            $folderSeasonNum = $folderSeasonMatches[1] ?? $folderSeasonMatches[2] ?? null;

            // Kalo Slug URL ada Season-nya (misal Season 4), Folder HDD WAJIB punya Season yang sama!
            if ($targetSeasonNum !== null) {
                if ($folderSeasonNum != $targetSeasonNum) {
                    continue; // Skip folder yang Season-nya gak cocok!
                }
            }

            // 2. Cek Kesamaan Kata Kunci Utama
            if (!empty($cleanFolder) && (str_contains($cleanFolder, $cleanTarget) || str_contains($cleanTarget, $cleanFolder))) {
                return $folder;
            }

            // 3. Hitung Kemiripan String (Fuzzy Match)
            similar_text($cleanTarget, $cleanFolder, $percent);
            if ($percent > $highestSimilarity && $percent >= 35) {
                $highestSimilarity = $percent;
                $bestMatchFolder = $folder;
            }
        }

        return $bestMatchFolder;
    }
    /**
     * Menampilkan Katalog Beranda, Filter Musim, Browse All, & Hero Slider Banner
     */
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

        // Fetch 5 Anime Trending untuk Hero Banner Slider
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

        // Scan Folder Penyimpanan Lokal
        $basePath = $this->getStoragePath();
        $folders = File::exists($basePath) ? File::directories($basePath) : [];

        // Filter: Hanya Tampilkan Koleksi Lokal
        if ($localOnly) {
            $animeList = [];
            foreach ($folders as $dir) {
                $folderName = basename($dir);
                $slug = Str::slug($folderName);

                $subDirectories = File::directories($dir);
                if (count($subDirectories) > 0) {
                    $videos = File::glob($subDirectories[0] . '/*.{mp4,mkv,avi}', GLOB_BRACE);
                } else {
                    $videos = File::glob($dir . '/*.{mp4,mkv,avi}', GLOB_BRACE);
                }

                $coverImage = Cache::remember('cover_api_' . $slug, now()->addDays(14), function () use ($folderName) {
                    try {
                        $query = 'query ($search: String) { Media (search: $search, type: ANIME) { coverImage { extraLarge } } }';
                        $res = Http::withoutVerifying()->timeout(3)->post('https://graphql.anilist.co', [
                            'query' => $query,
                            'variables' => ['search' => $folderName]
                        ]);
                        if ($res->successful() && !empty($res->json()['data']['Media']['coverImage']['extraLarge'])) {
                            return $res->json()['data']['Media']['coverImage']['extraLarge'];
                        }
                    } catch (\Exception $e) {}
                    return 'https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png';
                });

                $animeList[] = [
                    'title'           => $folderName,
                    'slug'            => $slug,
                    'image'           => $coverImage,
                    'score'           => 'Lokal',
                    'synopsis'        => 'Anime ini tersimpan di penyimpanan lokal server.',
                    'genres'          => ['Koleksi Lokal'],
                    'has_local_video' => true,
                    'total_episodes'  => count($videos),
                    'is_adult'        => false,
                    'trailer_id'      => null,
                ];
            }

            $allGenres = ['Action', 'Adventure', 'Comedy', 'Drama', 'Ecchi', 'Fantasy', 'Horror', 'Mecha', 'Romance', 'Sci-Fi', 'Slice of Life', 'Supernatural'];
            $hasNextPage = false;

            return view('index', compact('animeList', 'page', 'search', 'selectedGenre', 'allGenres', 'hasNextPage', 'selectedSeason', 'selectedYear', 'browseAll', 'bannerList'));
        }

        // Ambil Katalog API & COCOKKAN DENGAN AI MATCHING FOLDER
        $cacheKey = 'cat_v7_p' . $page . '_s' . Str::slug($search) . '_g' . Str::slug($selectedGenre) . '_sea' . $selectedSeason . '_' . $selectedYear . '_b' . $browseAll;
        $apiResult = Cache::remember($cacheKey, now()->addHours(12), function () use ($page, $search, $selectedGenre, $selectedSeason, $selectedYear, $browseAll) {
            return $this->fetchFromAniList($page, $search, $selectedGenre, $selectedSeason, $selectedYear, $browseAll);
        });

        $catalog = $apiResult['items'] ?? [];
        $hasNextPage = $apiResult['hasNextPage'] ?? false;

        $animeList = [];
        if (!empty($catalog)) {
            foreach ($catalog as $item) {
                $slug = Str::slug($item['title']);
                
                // PANGGIL AI FUZZY MATCHING BIAR DETEKSI FOLDER LOKAL BIARPUN NAMANYA ANEH
                $matchedFolder = $this->findMatchingFolder($folders, $slug);
                $hasLocalVideo = $matchedFolder !== null;

                $totalEps = 0;
                if ($hasLocalVideo) {
                    $subDirectories = File::directories($matchedFolder);
                    if (count($subDirectories) > 0) {
                        $videos = File::glob($subDirectories[0] . '/*.{mp4,mkv,avi}', GLOB_BRACE);
                    } else {
                        $videos = File::glob($matchedFolder . '/*.{mp4,mkv,avi}', GLOB_BRACE);
                    }
                    $totalEps = count($videos);
                }

                $animeList[] = [
                    'title'           => $item['title'],
                    'slug'            => $slug,
                    'image'           => $item['image'],
                    'score'           => $item['score'],
                    'synopsis'        => $item['synopsis'] ?? '',
                    'genres'          => $item['genres'] ?? [],
                    'status'          => $item['status'] ?? 'FINISHED',
                    'has_local_video' => $hasLocalVideo,
                    'total_episodes'  => $totalEps,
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

        // 1. PANGGIL MATCHING FOLDER LOKAL
        $matchedFolder = $this->findMatchingFolder($folders, $slug);

        if ($matchedFolder) {
            $folderTitle = basename($matchedFolder);
            $subDirectories = File::directories($matchedFolder);
            
            if (count($subDirectories) > 0) {
                $videos = File::glob($subDirectories[0] . '/*.{mp4,mkv,avi}', GLOB_BRACE);
            } else {
                $videos = File::glob($matchedFolder . '/*.{mp4,mkv,avi}', GLOB_BRACE);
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

        // 2. METADATA ANILIST DENGAN SMART SEARCH FALLBACK
        $animeDetail = Cache::remember('detail_info_v13_' . $slug, now()->addDays(7), function () use ($slug, $folderTitle) {
            try {
                $rawSlug = str_replace('-', ' ', $slug);

                // Bersihkan slug dari simbol/kata aneh buat query AniList
                $cleanSearch = trim(preg_replace('/cant|can-t|season\s*\d+/i', '', $rawSlug));
                $cleanSearch = preg_replace('/[^a-zA-Z0-9\s]/', ' ', $cleanSearch);

                $searchQueries = array_unique([
                    $rawSlug,
                    $cleanSearch,
                    str_replace('cant', 'cant decline', $rawSlug),
                    trim(explode(' ', $rawSlug)[0] ?? '') // Ambil kata pertama (Komori)
                ]);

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

                $mediaData = null;

                foreach ($searchQueries as $q) {
                    if (strlen(trim($q)) < 3) continue;

                    $res = Http::withoutVerifying()->timeout(4)->post('https://graphql.anilist.co', [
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
                            $trRes = Http::withoutVerifying()->timeout(3)->get('https://translate.googleapis.com/translate_a/single', [
                                'client' => 'gtx', 'sl' => 'auto', 'tl' => 'id', 'dt' => 't', 'q' => $rawSynopsis
                            ]);
                            if ($trRes->successful() && isset($trRes->json()[0])) {
                                $translatedText = '';
                                foreach ($trRes->json()[0] as $s) { $translatedText .= $s[0] ?? ''; }
                                if (!empty(trim($translatedText))) { $synopsisIndo = $translatedText; }
                            }
                        } catch (\Exception $e) {}
                    }

                    $mainStudio = 'N/A';
                    $producers = [];
                    if (!empty($m['studios']['edges'])) {
                        foreach ($m['studios']['edges'] as $edge) {
                            if ($edge['isMain']) { $mainStudio = $edge['node']['name']; }
                            else { $producers[] = $edge['node']['name']; }
                        }
                    }

                    $startStr = isset($m['startDate']['year']) ? $m['startDate']['year'].'-'.($m['startDate']['month']??'1').'-'.($m['startDate']['day']??'1') : '?';
                    $endStr = isset($m['endDate']['year']) ? $m['endDate']['year'].'-'.($m['endDate']['month']??'1').'-'.($m['endDate']['day']??'1') : '?';

                    $coverUrl = $m['coverImage']['extraLarge'] ?? $m['coverImage']['large'] ?? null;

                    return [
                        'title_jp'     => $m['title']['romaji'] ?? $m['title']['native'] ?? $folderTitle,
                        'title_en'     => $m['title']['english'] ?? '-',
                        'title_native' => $m['title']['native'] ?? '-',
                        'synonyms'     => implode(', ', array_slice($m['synonyms'] ?? [], 0, 3)),
                        'image'        => $coverUrl ?: 'https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png',
                        'synopsis'     => $synopsisIndo,
                        'format'       => $m['format'] ?? 'TV',
                        'episodes'     => $m['episodes'] ?? '?',
                        'status'       => $m['status'] ?? 'Finished Airing',
                        'aired'        => "$startStr to $endStr",
                        'premiered'    => ($m['season'] ?? '').' '.($m['seasonYear'] ?? ''),
                        'studio'       => $mainStudio,
                        'producers'    => count($producers) ? implode(', ', array_slice($producers, 0, 2)) : 'N/A',
                        'source'       => $m['source'] ?? 'Original',
                        'genres'       => $m['genres'] ?? ['Action'],
                        'duration'     => ($m['duration'] ?? '24').' min. per ep.',
                        'rating'       => ($m['isAdult'] ?? false) ? 'R+ - Mild Nudity' : 'PG-13 - Teens 13+',
                        'score'        => $m['averageScore'] ? ($m['averageScore'] / 10) : 'N/A',
                        'popularity'   => '#'.($m['popularity'] ?? '?'),
                        'members'      => number_format($m['favourites'] ?? 0),
                        'trailer_id'   => ($m['trailer']['site'] ?? '') === 'youtube' ? $m['trailer']['id'] : null,
                    ];
                }
            } catch (\Exception $e) {}

            return [
                'title_jp' => $folderTitle, 'title_en' => '-', 'title_native' => '-', 'synonyms' => '-',
                'image' => 'https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png',
                'synopsis' => 'Informasi detail belum tersedia.', 'format' => 'TV', 'episodes' => '?',
                'status' => 'Unknown', 'aired' => '?', 'premiered' => '?', 'studio' => 'N/A',
                'producers' => 'N/A', 'source' => 'Manga', 'genres' => ['Action'], 'duration' => '24 min.',
                'rating' => 'PG-13', 'score' => 'N/A', 'popularity' => '?', 'members' => '0', 'trailer_id' => null,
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

        // PANGGIL HELPER MATCHING PINTAR KITA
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
            'slug', 'eps', 'folderTitle', 'currentVideoUrl', 
            'totalLocalEps', 'animeDetail', 'recommendations', 'mainGenre',
            'availableSeasons', 'selectedSeason'
        ));
    }

    /**
     * STREAM VIDEO DENGAN BINARY FILE RESPONSE & FULL HTTP RANGE REQUEST
     */
    public function streamVideo(Request $request, $slug, $filename)
    {
        $basePath = $this->getStoragePath();
        $filename = rawurldecode($filename);
        $selectedSeason = (int) $request->get('season', 1);
        $filePath = null;

        if (File::exists($basePath)) {
            $folders = File::directories($basePath);
            // PANGGIL MATCHING PINTAR SUPAYA TAHU PATH VIDEO ASLINYA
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