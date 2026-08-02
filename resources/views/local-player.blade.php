<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Pemutar Anime HP - AnimeThisWay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- PLYR PLAYER CSS & JS -->
    <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
    <script src="https://cdn.plyr.io/3.7.8/plyr.js"></script>

    <style>
        :root {
            --bg: #0c0c0e;
            --surface: #18181b;
            --surface-2: #26262a;
            --line: rgba(255, 162, 0, 0.2);
            --orange: #ffa200;
            --text: #f0f0f0;
            --text-dim: #aaa;
            --plyr-color-main: #ffa200;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; 
            padding: 65px 0 40px; min-height: 100vh; overflow-x: hidden;
        }

        /* NAVBAR CLEAN ULTIMATE */
        .local-nav {
            position: fixed; top: 0; left: 0; right: 0; height: 55px;
            background: rgba(18, 18, 20, 0.95); backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--line); z-index: 1000;
            display: flex; align-items: center; justify-content: space-between; padding: 0 16px;
        }
        .nav-brand {
            text-decoration: none; color: var(--orange); font-family: 'Play', sans-serif;
            font-weight: 700; font-size: 16px; display: flex; align-items: center; gap: 8px;
        }
        .nav-actions { display: flex; align-items: center; gap: 10px; }

        .btn-nav-icon {
            background: rgba(255,162,0,0.1); border: 1px solid var(--line); color: var(--orange);
            width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center;
            justify-content: center; cursor: pointer; font-size: 14px; transition: all 0.2s;
        }
        .btn-nav-icon:hover { background: var(--orange); color: #121212; }

        /* DROPDOWN FLOATING SEARCH PANEL */
        .search-dropdown-panel {
            position: fixed; top: 60px; left: 50%; transform: translateX(-50%) translateY(-10px);
            width: calc(100% - 24px); max-width: 480px; background: #18181b;
            border: 1px solid var(--orange); border-radius: 14px; box-shadow: 0 15px 35px rgba(0,0,0,0.9);
            z-index: 1005; padding: 12px; opacity: 0; visibility: hidden; pointer-events: none;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .search-dropdown-panel.show {
            opacity: 1; visibility: visible; pointer-events: auto;
            transform: translateX(-50%) translateY(0);
        }
        .search-input-box {
            position: relative; display: flex; align-items: center; margin-bottom: 8px;
        }
        .search-input-box input {
            width: 100%; padding: 10px 14px 10px 38px; background: #111113; border: 1px solid #333;
            border-radius: 8px; color: #fff; font-size: 13px; outline: none;
        }
        .search-input-box input:focus { border-color: var(--orange); }
        .search-input-box i { position: absolute; left: 12px; color: var(--orange); font-size: 13px; }

        .search-results-list { max-height: 240px; overflow-y: auto; display: flex; flex-direction: column; gap: 6px; }
        .dropdown-item {
            display: flex; align-items: center; gap: 10px; padding: 8px; border-radius: 8px;
            color: #fff; text-decoration: none; font-size: 12px; transition: background 0.2s; cursor: pointer;
        }
        .dropdown-item:hover { background: rgba(255,162,0,0.15); color: var(--orange); }
        .dropdown-item img { width: 36px; height: 50px; object-fit: cover; border-radius: 4px; }

        /* HEADER & VIDEO CINEMA MENTOK EDGE-TO-EDGE */
        .watch-header { text-align: center; padding: 15px 12px 10px; }
        .watch-header h1 { font-family: 'Play', sans-serif; color: var(--orange); font-size: clamp(20px, 4.5vw, 28px); margin-bottom: 4px; }
        .watch-header p { color: var(--text-dim); font-size: 12px; }

        .player-wrapper {
    position: relative;
    background: #000;
    width: 100%;
    max-width: 960px; /* Lebar standar player YouTube di Desktop */
    margin: 0 auto 20px; /* Center di tengah layar desktop */
    aspect-ratio: 16 / 9;
    border-radius: 12px;
    overflow: hidden;
    display: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.9);
}
        .plyr, .plyr__video-wrapper { width: 100% !important; height: 100% !important; }
        .plyr video { object-fit: contain !important; }

        /* OVERLAY DOUBLE TAP YOUTUBE */
        .touch-seek-overlay { position: absolute; inset: 0; display: none; z-index: 10; pointer-events: none; }
        .is-landscape .touch-seek-overlay, .plyr--fullscreen-active .touch-seek-overlay { display: flex !important; }
        .seek-zone { flex: 1; height: 100%; display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.2s; pointer-events: auto; }
        .seek-zone.active { opacity: 1; }
        .seek-ripple {
            background: rgba(255, 162, 0, 0.35); border-radius: 50%; width: 100px; height: 100px;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            color: var(--orange); font-weight: bold; font-size: 11px; box-shadow: 0 0 20px rgba(255, 162, 0, 0.5);
            backdrop-filter: blur(4px);
        }

        .content-body { padding: 0 12px; max-width: 1250px; margin: 0 auto; }

        .nav-prevnext { display: none; justify-content: space-between; gap: 10px; margin: 12px 0; }
        .nav-btn {
            background: var(--surface); color: var(--orange); padding: 10px 14px;
            border-radius: 8px; font-weight: 700; font-size: 12px; border: 1px solid var(--line);
            display: inline-flex; align-items: center; gap: 6px; flex: 1; justify-content: center; cursor: pointer;
        }
        .nav-btn:hover { background: var(--orange); color: #000; }

        /* LIST EPISODE GRID KOTAK-KOTAK RAPI */
        .ep-list-section { display: none; background: var(--surface); padding: 14px; border-radius: 12px; margin-bottom: 20px; border: 1px solid var(--line); }
        .ep-grid-box { display: grid; grid-template-columns: repeat(auto-fill, minmax(42px, 1fr)); gap: 8px; }
        .ep-btn-grid {
            background: var(--surface-2); color: var(--text-dim); border: 1px solid #333;
            padding: 8px 0; border-radius: 6px; font-weight: bold; font-size: 12px; cursor: pointer;
            text-align: center; transition: all 0.2s;
        }
        .ep-btn-grid.active, .ep-btn-grid:hover { background: var(--orange); color: #000; border-color: var(--orange); }

        /* GRID KATALOG CARD KOTAK-KOTAK AWAL */
        .anime-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 14px; }
        .anime-item {
            background-color: var(--surface); border-radius: 12px;
            text-align: center; display: flex; flex-direction: column; overflow: hidden;
            transition: all 0.25s ease; border: 1px solid var(--surface-2); position: relative;
        }
        .anime-item:hover { transform: translateY(-5px); border-color: var(--orange); box-shadow: 0 10px 20px rgba(255,162,0,0.2); }
        .poster-box { width: 100%; aspect-ratio: 2/3; position: relative; overflow: hidden; background: #1a1a1e; }
        .poster-box img { width: 100%; height: 100%; object-fit: cover; display: block; }
        
        .btn-shortcut-info {
            position: absolute; top: 6px; right: 6px; z-index: 5;
            background: rgba(18, 18, 20, 0.85); border: 1px solid var(--orange);
            color: var(--orange); width: 22px; height: 22px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 10px; text-decoration: none; backdrop-filter: blur(4px);
            transition: all 0.2s ease; box-shadow: 0 2px 6px rgba(0,0,0,0.5);
        }
        .btn-shortcut-info:hover { background: var(--orange); color: #121212; transform: scale(1.15); }

        .anime-details { padding: 10px; display: flex; flex-direction: column; gap: 6px; flex-grow: 1; justify-content: space-between; }
        .anime-title { font-size: 12px; font-weight: 700; color: #fff; line-height: 1.35; font-family: 'Play'; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .badge-eps { background: rgba(40,167,69,0.2); color: #28a745; border: 1px solid #28a745; padding: 3px 8px; border-radius: 6px; font-size: 10px; font-weight: bold; }
        .btn-play-card { background: var(--orange); color: #121212; border: none; padding: 7px 0; border-radius: 6px; font-size: 11.5px; font-weight: bold; cursor: pointer; width: 100%; }

        /* DROPDOWN EXPAND DI DALAM CARD ITEM ANIME */
        .btn-card-dropdown {
            background: rgba(255,255,255,0.05); border: 1px solid #333; color: #aaa;
            padding: 5px 0; border-radius: 6px; font-size: 10.5px; font-weight: 600;
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px;
            transition: all 0.2s; margin-top: 4px;
        }
        .btn-card-dropdown:hover { color: #fff; border-color: var(--orange); }
        .card-dropdown-content {
            display: none; padding-top: 8px; border-top: 1px solid #26262a; margin-top: 6px;
            font-size: 11px; text-align: left;
        }
        .anime-item.expanded .card-dropdown-content { display: block; }
        .anime-item.expanded .btn-card-dropdown i { transform: rotate(180deg); }

        /* POPUP GUIDE DETAIL & PROFESIONAL */
        .guide-modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.85); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center; padding: 20px; }
        .guide-modal.show { display: flex; }
        .guide-content { background: #18181b; border: 1px solid var(--orange); border-radius: 16px; padding: 24px; max-width: 500px; width: 100%; text-align: left; box-shadow: 0 15px 40px rgba(0,0,0,0.9); }
        .guide-header { text-align: center; margin-bottom: 18px; }
        .guide-header h3 { font-family: 'Play'; color: var(--orange); font-size: 20px; margin-top: 8px; }
        
        .guide-section-item { margin-bottom: 14px; background: #222226; padding: 12px 14px; border-radius: 10px; border-left: 3px solid var(--orange); }
        .guide-section-item h4 { color: #fff; font-size: 13px; margin-bottom: 4px; display: flex; align-items: center; gap: 8px; }
        .guide-section-item p { font-size: 11.5px; color: #bbb; line-height: 1.5; margin: 0; }

        /* ANIMASI SLIDE-UP SMOOTH ALA APP NATIVE */
@keyframes pageSlideUp {
    from {
        transform: translateY(100px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

body {
    background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; 
    padding: 65px 0 40px; min-height: 100vh; overflow-x: hidden;
    /* Aktifkan Animasi Entry Transisi Soft */
    animation: pageSlideUp 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

    </style>
</head>
<body>

<!-- NAVBAR CLEAN ULTIMATE -->
<nav class="local-nav">
    <a href="{{ url('/') }}" class="nav-brand">
        <i class="fas fa-arrow-left" style="font-size:13px;"></i> AnimeThisWay
    </a>

    <div class="nav-actions">
        <button class="btn-nav-icon" id="btn-toggle-search" title="Cari Anime">
            <i class="fas fa-search"></i>
        </button>

        <button class="btn-nav-icon" onclick="document.getElementById('hp-folder-input').click()" title="Pilih Master Folder HP">
            <i class="fas fa-folder-plus"></i>
        </button>

        <button class="btn-nav-icon" onclick="openGuideModal()" title="Panduan Penggunaan">
            <i class="fas fa-question-circle"></i>
        </button>
    </div>
</nav>

<!-- DROPDOWN SEARCH PANEL FLOATING -->
<div class="search-dropdown-panel" id="search-panel-box">
    <div class="search-input-box">
        <i class="fas fa-search"></i>
        <input type="text" id="local-search-input" placeholder="Ketik judul anime..." onkeyup="handleLiveSearch(event)" autocomplete="off">
    </div>
    <div class="search-results-list" id="search-results-container"></div>
</div>

<input type="file" id="hp-folder-input" style="display: none;" webkitdirectory directory multiple accept="video/*,.mkv,.mp4,.avi,.webm,.srt,.vtt,.ass" onchange="handleFolderSelected(event)">

<div class="watch-header">
    <h1 id="watch-title"><i class="fas fa-play-circle"></i> Pemutar Anime HP</h1>
    <p id="watch-subtitle">Tekan ikon folder di pojok kanan atas untuk memuat koleksi anime kamu</p>
</div>

<!-- PLAYER WRAPPER MENTOK ANGIN LAYAR 16:9 -->
<div class="player-wrapper" id="player-box">
    <div id="plyr-target" style="width: 100%; height: 100%;"></div>
</div>

<div class="content-body">
    <!-- NAV PREV/NEXT -->
    <div class="nav-prevnext" id="nav-prevnext-box">
        <button class="nav-btn" id="btn-prev">← Prev Ep</button>
        <button class="nav-btn" id="btn-next">Next Ep →</button>
    </div>

    <!-- LIST EPISODE GRID KOTAK-KOTAK RAPI -->
    <div class="ep-list-section" id="ep-bar-box">
        <div style="font-size: 11px; color: var(--text-dim); font-weight: 700; margin-bottom: 8px;">PILIH EPISODE:</div>
        <div class="ep-grid-box" id="ep-pills-container"></div>
    </div>

    <!-- KATALOG GRID KOTAK-KOTAK DENGAN DROPDOWN DI DALAM CARD -->
    <div id="anime-catalog-container" class="anime-list">
        <div style="grid-column: 1 / -1; text-align: center; color: #888; padding: 40px 0;">
            <i class="fas fa-folder-open" style="font-size: 45px; color: var(--orange); margin-bottom: 12px;"></i>
            <p style="font-size: 13px;">Belum ada berkas tersimpan. Pilih folder di kanan atas untuk memindai memori HP!</p>
        </div>
    </div>
</div>

<!-- POPUP ONBOARDING GUIDE PROFESIONAL & DETAIL -->
<div class="guide-modal" id="onboarding-guide-modal">
    <div class="guide-content">
        <div class="guide-header">
            <i class="fas fa-mobile-alt" style="font-size: 38px; color: var(--orange);"></i>
            <h3>Panduan Pemutar Media HP</h3>
        </div>

        <div class="guide-section-item">
            <h4><i class="fas fa-folder-open" style="color:var(--orange)"></i> 1. Hubungkan Folder Anime</h4>
            <p>Tekan ikon folder di navbar kanan atas, lalu pilih folder utama di HP kamu tempat berkas video anime tersimpan (misalnya folder <code>Download</code> atau <code>Anime</code>).</p>
        </div>

        <div class="guide-section-item">
            <h4><i class="fas fa-bolt" style="color:var(--orange)"></i> 2. Pemutaran Luring Instan</h4>
            <p>Sistem akan memindai berkas secara otomatis. Kamu dapat langsung memutar video tanpa menggunakan kuota internet (luring/offline).</p>
        </div>

        <div class="guide-section-item">
            <h4><i class="fas fa-sliders-h" style="color:var(--orange)"></i> 3. Fitur Pemutar Lengkap</h4>
            <p>Mendukung double-tap skip 10 detik, pemutaran otomatis mode layar penuh (landscape), serta pencarian sinopsis resmi melalui ikon <strong>i</strong> pada setiap kartu anime.</p>
        </div>

        <button onclick="closeGuideModal()" style="width: 100%; background: var(--orange); color: #121212; border: none; padding: 11px; border-radius: 8px; font-weight: bold; font-size: 13px; cursor: pointer; margin-top: 10px;">
            Mengerti, Lanjutkan Pemutaran
        </button>
    </div>
</div>

<script>
window.localAnimeLibrary = {};
window.activeSlug = null;
window.activeEpIdx = 0;
window.plyrInstance = null;

const DEFAULT_COVER = 'https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png';

function convertAssToVtt(assText) {
    let vtt = "WEBVTT\n\n";
    assText.split('\n').forEach(line => {
        if (!line.trim().startsWith('Dialogue:')) return;
        const parts = line.split(',');
        if (parts.length < 10) return;
        const start = parts[1].trim(), end = parts[2].trim();
        const text = parts.slice(9).join(',').trim();

        const toVttTime = (t) => {
            const bits = t.split(':');
            if (bits.length !== 3) return '00:00:00.000';
            const h = bits[0], m = bits[1], s = parseFloat(bits[2]);
            return `${h.padStart(2,'0')}:${m.padStart(2,'0')}:${s.toFixed(3).padStart(6,'0')}`;
        };

        let cleanText = text.replace(/\{[^}]+\}/g, '').replace(/\\N|\\n/g, ' ').trim();
        if (cleanText) vtt += `${toVttTime(start)} --> ${toVttTime(end)}\n${cleanText}\n\n`;
    });
    return vtt;
}

function convertSrtToVtt(srtText) {
    return "WEBVTT\n\n" + srtText.replace(/(\d{2}):(\d{2}):(\d{2}),(\d{3})/g, '$1:$2:$3.$4');
}

function cleanAnimeFileName(name) {
    let clean = name.replace(/\[.*?\]|\(.*?\)/g, '').replace(/\.(mkv|mp4|avi|webm)$/i, '');
    clean = clean.replace(/v\d+|1080p|720p|480p|x264|x265|bluray|hevc|aac/gi, '');
    clean = clean.replace(/S\d+E\d+.*|Eps?\s*\d+|-\s*\d+(?!\d)/gi, '');
    clean = clean.replace(/[\._\-]/g, ' ').replace(/\s+/g, ' ').trim();
    return clean;
}

function cleanTitleForSearch(title) {
    let searchClean = title.replace(/re\s*:\s*zero|re\s*-\s*zero|rezero/gi, 'Re:Zero');
    return searchClean.trim();
}

function extractEpisodeNumber(name) {
    let m = name.match(/S\d+E(\d+)|Eps?\s*(\d+)|-\s*(\d+)(?!\d)|(?:^|\D)(\d{1,3})(?=\D*\.(mp4|mkv|avi|webm)$)/i);
    return m ? parseInt(m[1]||m[2]||m[3]||m[4]) : 1;
}

function getFolderOrTitleName(file) {
    if (file.webkitRelativePath) {
        let parts = file.webkitRelativePath.split('/');
        if (parts.length > 1) {
            return parts[parts.length - 2];
        }
    }
    return cleanAnimeFileName(file.name);
}

async function fetchCoverFromAniList(rawTitle) {
    let queryTitle = cleanTitleForSearch(rawTitle);

    let sMatch = rawTitle.match(/season\s*(\d+)|s(\d+)/i);
    let seasonNum = sMatch ? (sMatch[1] || sMatch[2]) : null;

    let searchVariations = [];
    if (seasonNum) {
        searchVariations.push(queryTitle + " Season " + seasonNum);
        searchVariations.push(queryTitle + " " + seasonNum + "rd Season");
        searchVariations.push(queryTitle + " " + seasonNum + "th Season");
    }
    searchVariations.push(queryTitle);

    const query = `
    query ($search: String) {
      Media (search: $search, type: ANIME, sort: SEARCH_MATCH) {
        coverImage { extraLarge }
      }
    }`;

    for (let searchKey of searchVariations) {
        try {
            const res = await fetch('https://graphql.anilist.co', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ query, variables: { search: searchKey } })
            });
            const data = await res.json();
            const coverUrl = data?.data?.Media?.coverImage?.extraLarge;
            if (coverUrl) return coverUrl;
        } catch(e) {}
    }

    return DEFAULT_COVER;
}

async function handleFolderSelected(e) {
    const files = e.target.files;
    if (!files || files.length === 0) return;

    let vFiles = [], sFiles = [];
    for (let f of files) {
        if (f.type.startsWith('video/') || /\.(mkv|mp4|avi|webm)$/i.test(f.name)) vFiles.push(f);
        else if (/\.(srt|vtt|ass)$/i.test(f.name)) sFiles.push(f);
    }

    if (vFiles.length === 0) return alert("Berkas video tidak ditemukan di dalam folder ini!");

    document.getElementById('watch-subtitle').innerText = "Memuat poster & berkas anime di HP kamu...";

    window.localAnimeLibrary = {};

    for (let f of vFiles) {
        let titleName = getFolderOrTitleName(f) || "Anime HP";
        let ep = extractEpisodeNumber(f.name);
        let slug = titleName.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');

        if (!window.localAnimeLibrary[slug]) {
            let coverImg = await fetchCoverFromAniList(titleName);
            window.localAnimeLibrary[slug] = { 
                title: titleName, 
                slug: slug, 
                cover: coverImg,
                episodes: [] 
            };
        }

        let sub = sFiles.find(s => cleanAnimeFileName(s.name) === cleanAnimeFileName(f.name) || s.name.includes(ep));
        window.localAnimeLibrary[slug].episodes.push({ episode: ep, videoFile: f, subFile: sub });
    }

    for (let s in window.localAnimeLibrary) {
        window.localAnimeLibrary[s].episodes.sort((a,b) => a.episode - b.episode);
    }

    document.getElementById('watch-subtitle').innerText = `Terbaca ${vFiles.length} episode dari ${Object.keys(window.localAnimeLibrary).length} anime di HP kamu!`;
    renderCatalog();
}

// RENDER KATALOG CARD KOTAK DENGAN DROPDOWN DETAIL DI DALAMNYA
function renderCatalog() {
    const container = document.getElementById('anime-catalog-container');
    let html = '';
    for (let s in window.localAnimeLibrary) {
        let item = window.localAnimeLibrary[s];
        let searchParam = encodeURIComponent(cleanTitleForSearch(item.title));

        html += `
            <div class="anime-item" id="card-item-${item.slug}">
                <div class="poster-box">
                    <img src="${item.cover}" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='${DEFAULT_COVER}';">
                    <a href="/?search=${searchParam}" target="_blank" class="btn-shortcut-info" title="Lihat Sinopsis di Beranda">
                        <i class="fas fa-info"></i>
                    </a>
                </div>
                <div class="anime-details">
                    <h3 class="anime-title">${item.title}</h3>
                    <div><span class="badge-eps"><i class="fas fa-play"></i> ${item.episodes.length} Episode</span></div>
                    <button class="btn-play-card" onclick="playEpisode('${item.slug}', 0)">
                        <i class="fas fa-play"></i> Tonton
                    </button>
                    
                    <!-- TOGGLE DROPDOWN DI DALAM CARD -->
                    <button class="btn-card-dropdown" onclick="toggleCardDropdown('${item.slug}')">
                        Detail Berkas <i class="fas fa-chevron-down"></i>
                    </button>

                    <div class="card-dropdown-content">
                        <div style="color:var(--text-dim); margin-bottom:4px;">Format: Video Lokal HP</div>
                        <div style="color:#28a745;">Penyimpanan: Offline</div>
                    </div>
                </div>
            </div>
        `;
    }
    container.innerHTML = html;
}

function toggleCardDropdown(slug) {
    const card = document.getElementById(`card-item-${slug}`);
    if (card) {
        card.classList.toggle('expanded');
    }
}

// DROPDOWN SEARCH PANEL LOGIC
const searchPanelBox = document.getElementById('search-panel-box');
const searchInputEl = document.getElementById('local-search-input');
const btnToggleSearch = document.getElementById('btn-toggle-search');
const searchResultsContainer = document.getElementById('search-results-container');

btnToggleSearch.addEventListener('click', (e) => {
    e.stopPropagation();
    const isShow = searchPanelBox.classList.toggle('show');
    if (isShow) {
        setTimeout(() => { searchInputEl.focus(); }, 100);
    } else {
        closeSearchPanel();
    }
});

searchInputEl.addEventListener('blur', () => {
    setTimeout(() => { closeSearchPanel(); }, 200);
});

searchPanelBox.addEventListener('click', (e) => { e.stopPropagation(); });

function closeSearchPanel() {
    searchPanelBox.classList.remove('show');
    searchInputEl.value = '';
    searchResultsContainer.innerHTML = '';
}

function handleLiveSearch(e) {
    const query = e.target.value.toLowerCase().trim();

    if (query.length === 0) {
        searchResultsContainer.innerHTML = '';
        return;
    }

    let matches = [];
    for (let s in window.localAnimeLibrary) {
        let item = window.localAnimeLibrary[s];
        if (item.title.toLowerCase().includes(query)) {
            matches.push(item);
        }
    }

    if (matches.length > 0) {
        searchResultsContainer.innerHTML = matches.map(item => `
            <div class="dropdown-item" onclick="playEpisode('${item.slug}', 0); closeSearchPanel();">
                <img src="${item.cover}" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='${DEFAULT_COVER}';">
                <div>
                    <div style="font-weight:bold; color:#fff;">${item.title}</div>
                    <div style="font-size:10px; color:#28a745;">${item.episodes.length} Episode Tersedia</div>
                </div>
            </div>
        `).join('');
    } else {
        searchResultsContainer.innerHTML = `<div style="padding:10px; font-size:11px; color:#888; text-align:center;">Anime tidak ditemukan</div>`;
    }
}

function updateOrientationState() {
    const isLandscape = window.innerWidth > window.innerHeight;
    if (isLandscape) {
        document.body.classList.add('is-landscape');
    } else {
        document.body.classList.remove('is-landscape');
    }
}
window.addEventListener('resize', updateOrientationState);
updateOrientationState();

// PEMUTAR PLYR HYBRID
async function playEpisode(slug, epIndex) {
    const anime = window.localAnimeLibrary[slug];
    if (!anime || !anime.episodes[epIndex]) return;

    window.activeSlug = slug;
    window.activeEpIdx = epIndex;
    const epData = anime.episodes[epIndex];

    document.getElementById('watch-title').innerText = anime.title;
    document.getElementById('watch-subtitle').innerText = `Sedang Memutar Episode ${epData.episode}`;

    if (window.plyrInstance) window.plyrInstance.destroy();

    let mimeType = epData.videoFile.type || 'video/mp4';
    if (epData.videoFile.name.endsWith('.mkv')) mimeType = 'video/x-matroska';
    
    const videoBlobUrl = URL.createObjectURL(new Blob([epData.videoFile], { type: mimeType }));

    let trackHtml = '';
    if (epData.subFile) {
        try {
            const subText = await epData.subFile.text();
            const ext = epData.subFile.name.split('.').pop().toLowerCase();
            let vttText = subText;

            if (ext === 'ass') vttText = convertAssToVtt(subText);
            else if (ext === 'srt') vttText = convertSrtToVtt(subText);

            const vttBlob = new Blob([vttText], { type: 'text/vtt' });
            trackHtml = `<track kind="subtitles" label="Indonesia" srclang="id" src="${URL.createObjectURL(vttBlob)}" default />`;
        } catch(e) {}
    }

    document.getElementById('plyr-target').innerHTML = `
        <div style="position: relative; width: 100%; height: 100%;">
            <video id="main-v" playsinline controls style="width:100%; height:100%;">
                <source src="${videoBlobUrl}" type="${mimeType}" />
                ${trackHtml}
            </video>
            <div class="touch-seek-overlay" id="touch-overlay">
                <div class="seek-zone" id="zone-rewind"><div class="seek-ripple"><i class="fas fa-backward"></i> <span>-10s</span></div></div>
                <div class="seek-zone" id="zone-forward"><div class="seek-ripple"><i class="fas fa-forward"></i> <span>+10s</span></div></div>
            </div>
        </div>
    `;

    window.plyrInstance = new Plyr('#main-v', {
        controls: ['play-large', 'play', 'progress', 'current-time', 'mute', 'volume', 'captions', 'settings', 'pip', 'airplay', 'fullscreen'],
        captions: { active: true, update: true, language: 'id' }
    });

    const vPlayer = document.getElementById('main-v');
    vPlayer.play().catch(e => console.log("Autoplay ditahan browser"));

    window.plyrInstance.on('enterfullscreen', () => {
        if (screen.orientation && screen.orientation.lock) {
            screen.orientation.lock('landscape').catch(() => {});
        }
    });

    window.plyrInstance.on('exitfullscreen', () => {
        if (screen.orientation && screen.orientation.unlock) {
            screen.orientation.unlock().catch(() => {});
        }
    });

    setupDoubleTapSeek(vPlayer);

    document.getElementById('player-box').style.display = 'block';
    document.getElementById('nav-prevnext-box').style.display = 'flex';
    document.getElementById('ep-bar-box').style.display = 'block';

    document.getElementById('btn-prev').onclick = () => { if(epIndex > 0) playEpisode(slug, epIndex - 1); };
    document.getElementById('btn-next').onclick = () => { if(epIndex < anime.episodes.length - 1) playEpisode(slug, epIndex + 1); };

    document.getElementById('ep-pills-container').innerHTML = anime.episodes.map((e, idx) => `
        <button class="ep-btn-grid ${idx === epIndex ? 'active' : ''}" onclick="playEpisode('${slug}', ${idx})">
            ${e.episode}
        </button>
    `).join('');

    document.getElementById('player-box').scrollIntoView({ behavior: 'smooth' });
}

function setupDoubleTapSeek(videoElement) {
    let lastTapLeft = 0, lastTapRight = 0;
    const rZone = document.getElementById('zone-rewind'), fZone = document.getElementById('zone-forward');

    if(!rZone || !fZone) return;

    rZone.addEventListener('click', (e) => {
        let now = new Date().getTime();
        if (now - lastTapLeft < 300 && now - lastTapLeft > 0) {
            e.stopPropagation();
            videoElement.currentTime = Math.max(0, videoElement.currentTime - 10);
            rZone.classList.add('active');
            setTimeout(() => rZone.classList.remove('active'), 500);
        }
        lastTapLeft = now;
    });

    fZone.addEventListener('click', (e) => {
        let now = new Date().getTime();
        if (now - lastTapRight < 300 && now - lastTapRight > 0) {
            e.stopPropagation();
            videoElement.currentTime = Math.min(videoElement.duration, videoElement.currentTime + 10);
            fZone.classList.add('active');
            setTimeout(() => fZone.classList.remove('active'), 500);
        }
        lastTapRight = now;
    });
}

function openGuideModal() {
    document.getElementById('onboarding-guide-modal').classList.add('show');
}
function closeGuideModal() {
    document.getElementById('onboarding-guide-modal').classList.remove('show');
    localStorage.setItem('hasSeenGuide', 'true');
}

document.addEventListener('DOMContentLoaded', () => {
    if (!localStorage.getItem('hasSeenGuide')) {
        openGuideModal();
    }
});


</script>
</body>
</html>