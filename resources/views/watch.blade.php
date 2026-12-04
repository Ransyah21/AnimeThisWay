<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Nonton {{ $animeDetail['title'] ?? 'Anime' }} Episode {{ $eps }} - AnimeThisWay</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
  <script src="https://cdn.plyr.io/3.7.8/plyr.js"></script>

  <style>
    :root {
      --bg: #0a0a0a;
      --surface: #151515;
      --surface-2: #1c1c1c;
      --line: #2a2a2e;
      --orange: #ffa200;
      --text: #f2f2f2;
      --text-dim: #949494;
      --plyr-color-main: #ffa200;
      --plyr-video-control-color: #ffffff;
      --plyr-control-radius: 8px;
    }
    * { 
      box-sizing: border-box; 
      -webkit-tap-highlight-color: transparent !important;
      outline: none !important;
    }
    html { scroll-behavior: smooth; }
    body {
      background: var(--bg); color: var(--text);
      font-family: 'Inter', sans-serif; margin: 0; padding: 28px 20px 60px;
    }

    .bg-ambient { position: fixed; inset: 0; z-index: -1; overflow: hidden; pointer-events: none; }
    .blob { position: absolute; width: 480px; height: 480px; border-radius: 50%; filter: blur(90px); opacity: 0.16; background: radial-gradient(circle, var(--orange), transparent 70%); }
    .blob-a { top: -180px; left: -120px; }
    .blob-b { bottom: -220px; right: -140px; width: 420px; height: 420px; opacity: 0.12; }

    .container { max-width: 1000px; margin: 0 auto; }

    .btn-back {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 9px 18px; background: var(--surface); color: var(--text-dim);
      text-decoration: none; border-radius: 20px; font-size: 13px; font-weight: 600;
      border: 1px solid var(--line); margin-bottom: 24px; transition: all 0.25s ease;
    }
    .btn-back:hover { background: var(--orange); color: #000; border-color: var(--orange); }

    .watch-header { text-align: center; margin-bottom: 24px; }
    .watch-header h1 {
      font-family: 'Play', sans-serif; color: var(--orange);
      margin: 0 0 8px 0; font-size: clamp(24px, 5vw, 36px); font-weight: 700;
      text-shadow: 0 0 18px rgba(255,162,0,0.45);
    }
    .watch-header p { color: var(--text-dim); margin: 0; font-size: 14px; }

    .player-wrapper {
      position: relative; background: #000; border-radius: 14px;
      overflow: hidden; border: 1px solid var(--line); margin-bottom: 22px;
      box-shadow: 0 20px 50px rgba(0,0,0,0.8); width: 100%;
    }

    .plyr--video { border-radius: 14px; }
    .no-video { padding: 70px 30px; text-align: center; color: #ff6b6b; background: #0e0e0e; }

    /* STYLING SEAMLESS TOMBOL SKIP OP (TANPA BACKGROUND, IKUT GAYA NATIVE PLYR) */
    .plyr__controls .btn-plyr-skip-op {
      background: transparent !important;
      border: none !important;
      color: #ffffff !important;
      padding: 6px 8px;
      border-radius: var(--plyr-control-radius, 4px);
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      margin-left: 2px;
      margin-right: 4px;
      transition: color 0.2s ease, transform 0.15s ease;
    }
    .plyr__controls .btn-plyr-skip-op i {
      font-size: 13px;
      color: #ffffff;
      transition: color 0.2s ease;
    }
    .plyr__controls .btn-plyr-skip-op:hover {
      color: var(--orange) !important;
      background: rgba(255, 255, 255, 0.1) !important;
    }
    .plyr__controls .btn-plyr-skip-op:hover i {
      color: var(--orange) !important;
    }

    .nav-prevnext { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
    .nav-btn {
      background: var(--surface); color: var(--orange); padding: 11px 18px;
      text-decoration: none; border-radius: 8px; font-weight: 700; font-size: 13px;
      border: 1px solid var(--line); display: inline-flex; align-items: center; gap: 6px; flex: 1; justify-content: center;
      transition: all 0.2s ease;
    }
    .nav-btn:hover { background: var(--orange); color: #000; }
    .nav-btn.disabled { opacity: 0.25; pointer-events: none; }

    .ep-list-section { background: var(--surface); padding: 14px 16px; border-radius: 12px; margin-bottom: 16px; border: 1px solid var(--line); }
    .ep-list-bar { display: flex; gap: 8px; overflow-x: auto; padding: 4px 2px; scrollbar-width: none; }
    .ep-list-bar::-webkit-scrollbar { display: none; }
    .ep-pill { background: var(--surface-2); color: var(--text-dim); min-width: 38px; text-align:center; padding: 8px 10px; text-decoration: none; border-radius: 6px; font-size: 13px; font-weight: 700; }
    .ep-pill.active { background: var(--orange); color: #000; }

    .season-list-section { 
      background: var(--surface); padding: 14px 16px; border-radius: 12px; margin-bottom: 34px; border: 1px solid var(--line); 
    }
    .season-list-bar { 
      display: flex; gap: 10px; overflow-x: auto; padding: 4px 2px; scrollbar-width: none; -webkit-overflow-scrolling: touch;
    }
    .season-list-bar::-webkit-scrollbar { display: none; }
    
    .season-pill { 
      background: var(--surface-2); color: var(--text-dim); padding: 10px 16px; text-decoration: none; 
      border-radius: 8px; font-size: 13px; font-weight: 700; white-space: nowrap; border: 1px solid var(--line);
      display: inline-flex; align-items: center; gap: 6px; transition: all 0.25s ease;
    }
    .season-pill:hover { border-color: var(--orange); color: var(--orange); }
    .season-pill.active { background: var(--orange); color: #000; border-color: var(--orange); }
  </style>
</head>
<body>

<div class="bg-ambient"><div class="blob blob-a"></div><div class="blob blob-b"></div></div>

<div class="container">
  <a href="/anime/{{ $slug }}" class="btn-back">← Kembali ke Detail Anime</a>

  <div class="watch-header">
    <h1>{{ $animeDetail['title'] ?? $folderTitle }}</h1>
    <p>Kamu sedang menonton <strong>Episode {{ $eps }}</strong></p>
  </div>

  <div class="player-wrapper" id="player-container-box">
    @if($currentVideoUrl)
      <video id="main-video-player" playsinline controls preload="metadata" crossorigin="anonymous" data-poster="{{ $animeDetail['image'] ?? '' }}">
        <source src="{{ $currentVideoUrl }}" type="video/mp4" size="1080" />
        <track kind="subtitles" label="Indonesia" srclang="id" src="/stream-subtitle/{{ $slug }}/{{ $eps }}" default />
      </video>
    @else
      <div class="no-video" id="no-video-alert">
        <h3 style="margin-bottom: 8px;">⚠️ File Video Episode {{ $eps }} Tidak Ditemukan di Server</h3>
        <span style="font-size: 13px; color: #888;">Memeriksa berkas lokal HP kamu...</span>
      </div>
    @endif
  </div>

  <div class="nav-prevnext">
    <a href="/watch/{{ $slug }}/episode-{{ $eps - 1 }}?season={{ $selectedSeason ?? 1 }}" class="nav-btn {{ $eps <= 1 ? 'disabled' : '' }}">← Episode Sebelumnya</a>
    <a href="/watch/{{ $slug }}/episode-{{ $eps + 1 }}?season={{ $selectedSeason ?? 1 }}" class="nav-btn {{ isset($totalLocalEps) && $eps >= $totalLocalEps ? 'disabled' : '' }}">Episode Selanjutnya →</a>
  </div>

  <!-- DAFTAR EPISODE -->
  <div class="ep-list-section">
    <div style="font-size: 11px; color: var(--text-dim); font-weight: 700; margin-bottom: 10px;">DAFTAR EPISODE</div>
    <div class="ep-list-bar">
      @for($i = 1; $i <= ($totalLocalEps > 0 ? $totalLocalEps : 24); $i++)
        <a href="/watch/{{ $slug }}/episode-{{ $i }}?season={{ $selectedSeason ?? 1 }}" class="ep-pill {{ $i == $eps ? 'active' : '' }}">{{ $i }}</a>
      @endfor
    </div>
  </div>

  <!-- PILIHAN LANJUTAN SEASON / MUSIM ANIME -->
  @if(!empty($availableSeasons) && count($availableSeasons) > 1)
  <div class="season-list-section">
    <div style="font-size: 11px; color: var(--text-dim); font-weight: 700; margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
      <i class="fas fa-layer-group" style="color: var(--orange);"></i> PILIH LANJUTAN SEASON / MUSIM
    </div>
    <div class="season-list-bar">
      @foreach($availableSeasons as $sNum => $sName)
        <a href="/watch/{{ $slug }}/episode-1?season={{ $sNum }}" class="season-pill {{ $sNum == ($selectedSeason ?? 1) ? 'active' : '' }}">
          <i class="fas fa-play-circle"></i> {{ $sName }}
        </a>
      @endforeach
    </div>
  </div>
  @endif
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/localforage/1.10.0/localforage.min.js"></script>
<script>
let globalPlyrInstance = null;

// FUNGSI INJEKSI TOMBOL SKIP OP KETIKAN PLAYER SELESAI SIAP
function injectSkipOpButton(player) {
    const playBtn = player.elements.container.querySelector('[data-plyr="play"]');
    if (playBtn && !player.elements.container.querySelector('.btn-plyr-skip-op')) {
        const skipBtn = document.createElement('button');
        skipBtn.type = 'button';
        skipBtn.className = 'btn-plyr-skip-op';
        skipBtn.title = 'Lompat 85 Detik (Skip OP)';
        skipBtn.innerHTML = `<i class="fas fa-forward-step"></i> Skip`;

        skipBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            player.forward(85); // Maju 85 Detik
        });

        // Selipkan tombol persis di samping tombol Play/Pause!
        playBtn.parentNode.insertBefore(skipBtn, playBtn.nextSibling);
    }
}

document.addEventListener('DOMContentLoaded', async function() {
    const serverVideo = document.getElementById('main-video-player');

    if (serverVideo) {
        globalPlyrInstance = new Plyr(serverVideo, {
            controls: ['play-large', 'play', 'progress', 'current-time', 'duration', 'mute', 'volume', 'captions', 'settings', 'pip', 'airplay', 'fullscreen'],
            captions: { active: true, update: true, language: 'id' }
        });

        globalPlyrInstance.on('ready', () => {
            injectSkipOpButton(globalPlyrInstance);
        });
    }

    if (!serverVideo && typeof localforage !== 'undefined') {
        const currentSlug = "{{ $slug }}";
        const currentEps  = {{ $eps }};
        const playerBox   = document.getElementById('player-container-box');
        const noVideoAlert= document.getElementById('no-video-alert');

        try {
            const keys = await localforage.keys();
            const matchedKey = keys.find(k => {
                if (!k.startsWith('handles_')) return false;
                let keyName = k.replace('handles_', '');
                let cleanSlug = currentSlug.replace(/season-\d+|ovas?|break-time/gi, '').replace(/-+/g, '-').trim();
                return currentSlug.includes(keyName) || keyName.includes(cleanSlug);
            });

            if (matchedKey) {
                const episodes = await localforage.getItem(matchedKey) || [];
                const epData = episodes.find(e => e.episode === currentEps);

                if (epData) {
                    let videoSrcUrl = null;
                    let subSrcUrl   = null;

                    if (epData.videoBlob) {
                        videoSrcUrl = URL.createObjectURL(epData.videoBlob);
                        if (epData.subtitleBlob) {
                            subSrcUrl = URL.createObjectURL(epData.subtitleBlob);
                        }
                    } 
                    else if (epData.videoHandle) {
                        try {
                            const perm = await epData.videoHandle.requestPermission({ mode: 'read' });
                            if (perm === 'granted') {
                                const file = await epData.videoHandle.getFile();
                                videoSrcUrl = URL.createObjectURL(file);
                                if (epData.subtitleHandle) {
                                    const subFile = await epData.subtitleHandle.getFile();
                                    subSrcUrl = URL.createObjectURL(subFile);
                                }
                            }
                        } catch(err) {
                            console.warn("Izin akses file lokal dibatalkan.");
                        }
                    }

                    if (videoSrcUrl) {
                        if (noVideoAlert) noVideoAlert.style.display = 'none';

                        playerBox.innerHTML = `
                            <video id="main-video-player" playsinline controls style="width:100%; border-radius:14px; background:#000;">
                                <source src="${videoSrcUrl}" type="video/mp4" />
                            </video>
                        `;

                        const vPlayer = document.getElementById('main-video-player');

                        if (subSrcUrl) {
                            const track = document.createElement('track');
                            track.kind  = 'subtitles';
                            track.label = 'Indonesia';
                            track.srclang = 'id';
                            track.default = true;
                            track.src   = subSrcUrl;
                            vPlayer.appendChild(track);
                        }

                        globalPlyrInstance = new Plyr(vPlayer, {
                            controls: ['play-large', 'play', 'progress', 'current-time', 'duration', 'mute', 'volume', 'captions', 'settings', 'pip', 'airplay', 'fullscreen'],
                            captions: { active: true, update: true, language: 'id' }
                        });

                        globalPlyrInstance.on('ready', () => {
                            injectSkipOpButton(globalPlyrInstance);
                        });

                        vPlayer.play();
                    }
                }
            }
        } catch(e) {
            console.error("Gagal memutar media lokal HP:", e);
        }
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const video = document.getElementById('main-video-player');
    const animeSlug = "{{ $slug }}";
    const currentEp = {{ $eps }};
    const animeTitle = "{{ addslashes($animeDetail['title'] ?? $folderTitle) }}";
    const animeImage = "{{ $animeDetail['image'] ?? 'https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png' }}";

    if (!video) return;

    // AUTO RESUME: Lanjutkan waktu tonton terakhir
    const historyKey = `watch_progress_${animeSlug}_ep${currentEp}`;
    const savedTime = localStorage.getItem(historyKey);

    if (savedTime && parseFloat(savedTime) > 5) {
        video.addEventListener('loadedmetadata', function () {
            setTimeout(() => {
                video.currentTime = parseFloat(savedTime);
            }, 500);
        });
    }

    // FUNGSI UNTUK MENANGKAP GAMBAR (SNAPSHOT) DARI FRAME VIDEO
    function captureVideoFrame() {
        if (!video || video.paused || video.ended || video.readyState < 2) return null;
        try {
            const canvas = document.createElement('canvas');
            canvas.width = 320;  // Ukuran compact agar ringan disimpan di localStorage
            canvas.height = 180; // Rasio 16:9 pas
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            return canvas.toDataURL('image/jpeg', 0.65); // Kompresi format JPEG kualitas 65%
        } catch (e) {
            return null;
        }
    }

    let lastSnapshotTime = 0;
    let currentCapturedImg = animeImage; // Default fallback ke poster anime

    // AUTO SAVE + AUTO SNAPSHOT FRAME
    video.addEventListener('timeupdate', function () {
        if (video.currentTime > 2) {
            localStorage.setItem(historyKey, video.currentTime);

            // Ambil snapshot frame baru setiap selang 8 detik pemutaran video
            if (Math.abs(video.currentTime - lastSnapshotTime) > 8) {
                const snapshot = captureVideoFrame();
                if (snapshot) {
                    currentCapturedImg = snapshot;
                    window.lastCapturedFrame = snapshot;
                    lastSnapshotTime = video.currentTime;
                }
            } else if (window.lastCapturedFrame) {
                currentCapturedImg = window.lastCapturedFrame;
            }

            saveGlobalWatchHistory({
                slug: animeSlug,
                title: animeTitle,
                episode: currentEp,
                image: currentCapturedImg, // Menyimpan gambar hasil screenshot frame video!
                currentTime: video.currentTime,
                duration: video.duration || 0,
                updatedAt: new Date().getTime()
            });
        }
    });

    function saveGlobalWatchHistory(data) {
        let history = JSON.parse(localStorage.getItem('user_watch_history') || '[]');
        history = history.filter(item => item.slug !== data.slug);
        history.unshift(data);
        if (history.length > 10) history.pop();
        localStorage.setItem('user_watch_history', JSON.stringify(history));
    }
});
</script>
</body>
</html>