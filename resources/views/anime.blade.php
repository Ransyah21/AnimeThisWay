<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $selectedAnime['title_jp'] }} - AnimeThisWay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- LIBRARY LOCALFORAGE UNTUK BACA HANDLE DARI INDEXEDDB HP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/localforage/1.10.0/localforage.min.js"></script>

    <style>
        :root {
            --bg-dark: #08090d;
            --card-bg: #11131a;
            --card-bg-light: #181b24;
            --accent: #ffa200;
            --accent-glow: rgba(255, 162, 0, 0.2);
            --text-main: #f3f4f8;
            --text-sub: #8d93a5;
            --border-line: rgba(255, 255, 255, 0.08);
            --radius-main: 18px;
        }

        * { 
            box-sizing: border-box; margin: 0; padding: 0; 
            -webkit-tap-highlight-color: transparent !important;
            outline: none !important;
        }
        body {
            background: var(--bg-dark); color: var(--text-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            padding: 25px 20px 80px; min-height: 100vh;
        }

        .container { max-width: 1100px; margin: 0 auto; }

        .nav-back {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; background: var(--card-bg); color: var(--text-sub);
            text-decoration: none; border-radius: 30px; font-size: 13px; font-weight: 700;
            border: 1px solid var(--border-line); margin-bottom: 25px; transition: all 0.25s ease;
        }
        .nav-back:hover {
            background: var(--accent); color: #000; border-color: var(--accent);
            box-shadow: 0 0 18px var(--accent-glow); transform: translateX(-3px);
        }

        .hero-card {
            background: linear-gradient(135deg, var(--card-bg) 0%, #151822 100%);
            border-radius: var(--radius-main); border: 1px solid var(--border-line);
            padding: 30px; display: grid; grid-template-columns: 260px 1fr; gap: 30px;
            margin-bottom: 25px; box-shadow: 0 20px 40px rgba(0,0,0,0.5); position: relative;
        }

        .poster-box {
            position: relative; border-radius: 14px; overflow: hidden;
            border: 1px solid var(--border-line); box-shadow: 0 10px 30px rgba(0,0,0,0.7);
            background: #18181b; min-height: 350px;
        }
        .poster-box img { width: 100%; aspect-ratio: 2/3; object-fit: cover; display: block; }

        .title-jp {
            font-family: 'Play', sans-serif; font-size: 34px; color: #fff;
            margin-bottom: 4px; line-height: 1.2;
        }
        .title-native { color: var(--accent); font-size: 14px; font-weight: 600; margin-bottom: 20px; }

        .metrics-bar { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; }
        .metric-pill {
            background: var(--card-bg-light); border: 1px solid var(--border-line);
            padding: 8px 16px; border-radius: 12px; display: flex; align-items: center; gap: 8px;
            font-size: 13px; font-weight: 600; color: var(--text-sub);
        }
        .metric-pill i { color: var(--accent); }
        .metric-pill strong { color: #fff; }

        .genre-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; }
        .tag {
            background: rgba(255, 162, 0, 0.1); color: var(--accent);
            border: 1px solid rgba(255, 162, 0, 0.25); padding: 5px 14px;
            border-radius: 20px; font-size: 12px; font-weight: 700;
        }

        .synopsis-text {
            background: rgba(0,0,0,0.2); border-radius: 12px; padding: 18px;
            font-size: 13.5px; line-height: 1.7; color: var(--text-sub); border: 1px solid var(--border-line);
        }
        .synopsis-text h4 { color: #fff; font-size: 14px; margin-bottom: 8px; font-family: 'Play', sans-serif; }

        .details-grid { display: grid; grid-template-columns: 1fr 340px; gap: 25px; }

        .box-card {
            background: var(--card-bg); border-radius: var(--radius-main);
            border: 1px solid var(--border-line); padding: 25px; margin-bottom: 25px;
        }
        .box-card h3 {
            color: var(--accent); font-family: 'Play', sans-serif; font-size: 18px;
            margin-bottom: 18px; display: flex; align-items: center; gap: 10px;
        }

        .video-responsive {
            position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;
            border-radius: 12px; border: 1px solid var(--border-line);
        }
        .video-responsive iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; }

        .ep-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(85px, 1fr)); gap: 10px; }
        .ep-card {
            background: var(--card-bg-light); color: #fff; text-align: center; padding: 12px;
            border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 13px;
            border: 1px solid var(--border-line); transition: all 0.2s ease; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        }
        .ep-card:hover, .ep-card.active-ep {
            background: var(--accent); color: #000; border-color: var(--accent);
            transform: translateY(-2px); box-shadow: 0 6px 15px var(--accent-glow);
        }

        .spec-list { display: flex; flex-direction: column; gap: 10px; }
        .spec-item {
            display: flex; justify-content: space-between; align-items: center;
            background: var(--card-bg-light); padding: 10px 14px; border-radius: 10px;
            font-size: 12px; border: 1px solid var(--border-line);
        }
        .spec-item span { color: var(--text-sub); }
        .spec-item strong { color: #fff; font-weight: 600; text-align: right; max-width: 60%; }

        .empty-alert {
            background: rgba(255, 162, 0, 0.05); border: 1px solid rgba(255, 162, 0, 0.25);
            border-radius: 12px; padding: 22px; text-align: center; color: var(--accent);
        }

        @media (max-width: 850px) {
            .hero-card { grid-template-columns: 1fr; }
            .poster-box { max-width: 200px; margin: 0 auto; }
            .details-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="container">
    @php
        $prevUrl = url()->previous();
        // Cek jika halaman sebelumnya berasal dari /watch atau sama dengan halaman sekarang, lempar langsung ke Beranda (/)
        $backLink = (str_contains($prevUrl, '/watch/') || $prevUrl == url()->current()) ? url('/') : $prevUrl;
    @endphp

    <a href="{{ $backLink }}" class="nav-back">
        <i class="fas fa-arrow-left"></i> Kembali ke Katalog
    </a>

    <!-- HERO SECTION -->
    <div class="hero-card">
        <div class="poster-box">
            @php
                $fallbackCover = 'https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png';
                $posterImg = !empty($selectedAnime['image']) ? $selectedAnime['image'] : $fallbackCover;
            @endphp
            <img src="{{ $posterImg }}" 
                 alt="Cover Poster Anime" 
                 onerror="this.onerror=null; this.src='{{ $fallbackCover }}';">
        </div>

        <div>
            <h1 class="title-jp">{{ $selectedAnime['title_jp'] }}</h1>
            <div class="title-native">{{ $selectedAnime['title_native'] ?? '-' }}</div>

            <div class="metrics-bar">
                <div class="metric-pill"><i class="fas fa-star"></i> <span>Score: <strong>{{ $selectedAnime['score'] ?? 'N/A' }}</strong></span></div>
                <div class="metric-pill"><i class="fas fa-film"></i> <span>Format: <strong>{{ $selectedAnime['format'] ?? 'TV' }}</strong></span></div>
                <div class="metric-pill"><i class="fas fa-clock"></i> <span>Durasi: <strong>{{ $selectedAnime['duration'] ?? '24 min.' }}</strong></span></div>
                <div class="metric-pill"><i class="fas fa-layer-group"></i> <span>Total: <strong>{{ $selectedAnime['episodes'] ?? '?' }} Eps</strong></span></div>
            </div>

            <div class="genre-tags">
                @foreach($selectedAnime['genres'] ?? ['Action'] as $g)
                    <span class="tag">{{ $g }}</span>
                @endforeach
            </div>

            <div class="synopsis-text">
                <h4><i class="fas fa-book-open" style="color:var(--accent);"></i> Alur Cerita</h4>
                {{ $selectedAnime['synopsis'] ?? 'Informasi detail belum tersedia.' }}
            </div>
        </div>
    </div>

    <!-- MAIN & SIDEBAR CONTENT -->
    <div class="details-grid">
        <div>
            @if(!empty($selectedAnime['trailer_id']))
                <div class="box-card" id="trailer-box-card">
                    <h3><i class="fab fa-youtube" style="color:#ff3333;"></i> Trailer Cuplikan</h3>
                    <div class="video-responsive">
                        <iframe src="https://www.youtube.com/embed/{{ $selectedAnime['trailer_id'] }}" title="Trailer" allowfullscreen></iframe>
                    </div>
                </div>
            @endif

            <!-- PLAY EPISODE AREA (HYBRID SERVER / HP) -->
            <div class="box-card">
                <h3><i class="fas fa-play-circle"></i> Episode Tersedia</h3>

                <!-- CONTAINER EPISODE SERBA-BISA -->
                <div class="ep-grid" id="main-ep-grid" style="{{ !empty($selectedAnime['has_local_video']) ? 'display:grid;' : 'display:none;' }}">
                    @if(!empty($selectedAnime['has_local_video']))
                        @foreach($selectedAnime['local_episodes'] as $ep)
                            <a href="/watch/{{ $selectedAnime['slug'] }}/episode-{{ $ep['episode'] }}" class="ep-card">
                                Eps {{ $ep['episode'] }}
                            </a>
                        @endforeach
                    @endif
                </div>

                <!-- ALERT HANYA MUNCUL JIKA SERVER ATAU LOKAL HP TIDAK PUNYA FILE VIDEO -->
                <div class="empty-alert" id="hdd-warning-alert" style="{{ !empty($selectedAnime['has_local_video']) ? 'display:none;' : 'display:block;' }}">
                    <i class="fas fa-box-open" style="font-size:26px; margin-bottom:8px;"></i>
                    <div style="font-weight:700;">Belum Di-download Ke HDD Server</div>
                    <p style="font-size:12px; margin-top:4px; color:var(--text-sub);">Memeriksa koleksi lokal HP kamu...</p>
                </div>
            </div>
        </div>

        <div>
            <div class="box-card">
                <h3><i class="fas fa-sliders-h"></i> Detail Produksi</h3>
                <div class="spec-list">
                    <div class="spec-item"><span>Judul Inggris</span><strong>{{ $selectedAnime['title_en'] ?? '-' }}</strong></div>
                    <div class="spec-item"><span>Status Rilis</span><strong>{{ $selectedAnime['status'] ?? 'Unknown' }}</strong></div>
                    <div class="spec-item"><span>Tanggal Tayang</span><strong>{{ $selectedAnime['aired'] ?? '?' }}</strong></div>
                    <div class="spec-item"><span>Musim & Tahun</span><strong>{{ $selectedAnime['premiered'] ?? '?' }}</strong></div>
                    <div class="spec-item"><span>Studio Utama</span><strong>{{ $selectedAnime['studio'] ?? 'N/A' }}</strong></div>
                    <div class="spec-item"><span>Produser</span><strong>{{ $selectedAnime['producers'] ?? 'N/A' }}</strong></div>
                    <div class="spec-item"><span>Adaptasi dari</span><strong>{{ $selectedAnime['source'] ?? 'Manga' }}</strong></div>
                    <div class="spec-item"><span>Rating Umur</span><strong>{{ $selectedAnime['rating'] ?? 'PG-13' }}</strong></div>
                    <div class="spec-item"><span>Popularitas</span><strong>{{ $selectedAnime['popularity'] ?? '?' }}</strong></div>
                    <div class="spec-item"><span>Favorit User</span><strong>{{ $selectedAnime['members'] ?? '0' }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Helper Ambil Nomor Season dari Slug (Support: 4th, 4rd, s4, season 4)
function extractSeasonNum(str) {
    if (!str) return null;
    const cleanStr = str.toLowerCase();
    
    // Tangkap angka sebelum st/nd/rd/th season (termasuk typos 4rd)
    const ordinalMatch = cleanStr.match(/(\d+)(?:st|nd|rd|th)[\s\-]*season/i);
    if (ordinalMatch) return parseInt(ordinalMatch[1]);

    // Tangkap format season 4, season-4, atau s4
    const standardMatch = cleanStr.match(/season[\s\-]?(\d+)|(?:^|[^a-z0-9])s(\d{1,2})(?:[^a-z0-9]|$)/i);
    if (standardMatch) return parseInt(standardMatch[1] || standardMatch[2]);

    return null;
}

function superNormalize(str) {
    return str.toLowerCase()
        .replace(/(\d+)(?:st|nd|rd|th)[\s\-]*season/gi, '')
        .replace(/season\s*\d+|(?:^|[^a-z0-9])s\d{1,2}(?:[^a-z0-9]|$)/gi, '')
        .replace(/ovas?|breaktime|part\s*\d+/gi, '')
        .replace(/[^a-z0-9]/g, '');
}

document.addEventListener('DOMContentLoaded', async function() {
    const currentSlug    = "{{ $selectedAnime['slug'] }}";
    const mainGrid       = document.getElementById('main-ep-grid');
    const warningAlert   = document.getElementById('hdd-warning-alert');
    const hasServerVideo = {{ !empty($selectedAnime['has_local_video']) ? 'true' : 'false' }};

    if (hasServerVideo) {
        if (warningAlert) warningAlert.style.display = 'none';
        return;
    }

    if (typeof localforage === 'undefined') return;

    try {
        const keys = await localforage.keys();
        const handleKeys = keys.filter(k => k.startsWith('handles_'));

        const targetSeason = extractSeasonNum(currentSlug);
        const cleanTarget   = superNormalize(currentSlug);

        const matchedKey = handleKeys.find(k => {
            let keyName   = k.replace('handles_', '');
            let keySeason = extractSeasonNum(keyName);

            // Cek Season Strict
            if (targetSeason !== null) {
                if (keySeason === null || targetSeason !== keySeason) {
                    return false;
                }
            } else {
                if (keySeason !== null && keySeason > 1) {
                    return false;
                }
            }

            if (currentSlug.includes('ova') && !keyName.toLowerCase().includes('ova')) return false;
            if (currentSlug.includes('break-time') && !keyName.toLowerCase().includes('break-time')) return false;

            let cleanKey = superNormalize(keyName);
            return cleanTarget === cleanKey || 
                   cleanTarget.includes(cleanKey) || 
                   cleanKey.includes(cleanTarget);
        });

        if (matchedKey) {
            const episodes = await localforage.getItem(matchedKey) || [];
            if (episodes.length > 0) {
                if (warningAlert) warningAlert.style.display = 'none';
                if (mainGrid) {
                    mainGrid.style.display = 'grid';
                    mainGrid.innerHTML = episodes.map(e => `
                        <a href="/watch/${currentSlug}/episode-${e.episode}?source=local_hp" class="ep-card" style="border-color: #28a745;">
                            <i class="fas fa-play" style="color:#28a745; font-size:11px;"></i> Eps ${e.episode}
                        </a>
                    `).join('');
                }
                return;
            }
        }

        if (warningAlert) warningAlert.style.display = 'block';
        if (mainGrid) mainGrid.style.display = 'none';

    } catch(e) { console.error(e); }
});
</script>
</body>
</html>