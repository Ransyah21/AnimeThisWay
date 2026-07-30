<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nonton {{ $animeDetail['title'] }} Episode {{ $eps }} - MyAnime</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- PLYR PLAYER -->
<link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
<script src="https://cdn.plyr.io/3.7.8/plyr.js"></script>

<style>
  :root{
    --bg: #0a0a0a;
    --surface: #151515;
    --surface-2: #1c1c1c;
    --line: #2a2a2a;
    --orange: #ffa200;
    --text: #f2f2f2;
    --text-dim: #949494;

    --plyr-color-main: #ffa200;
    --plyr-video-control-color: #ffffff;
    --plyr-control-radius: 8px;
  }
  * { box-sizing: border-box; }
  html { scroll-behavior: smooth; }
  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'Inter', sans-serif;
    margin: 0;
    padding: 28px 20px 60px;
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
    margin: 0 0 8px 0; font-size: clamp(28px, 5vw, 40px); font-weight: 700;
    text-shadow: 0 0 18px rgba(255,162,0,0.45);
  }
  .watch-header p { color: var(--text-dim); margin: 0; font-size: 15px; }

  .player-wrapper {
    position: relative; background: #000; border-radius: 14px;
    overflow: hidden; border: 1px solid var(--line); margin-bottom: 22px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.8);
  }

  .plyr--video { border-radius: 14px; }
  .plyr__control--overlaid { background: rgba(255, 162, 0, 0.9) !important; color: #000 !important; }
  .plyr__menu__container { background: #1a1a1a !important; color: #fff !important; border: 1px solid #333; }

  .no-video { padding: 70px 30px; text-align: center; color: #ff6b6b; background: #0e0e0e; }

  .nav-prevnext { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
  .nav-btn {
    background: var(--surface); color: var(--orange); padding: 11px 18px;
    text-decoration: none; border-radius: 8px; font-weight: 700; font-size: 13px;
    border: 1px solid var(--line); display: inline-flex; align-items: center; gap: 6px; flex: 1; justify-content: center;
  }
  .nav-btn:hover { background: var(--orange); color: #000; }
  .nav-btn.disabled { opacity: 0.25; pointer-events: none; }

  .ep-list-section { background: var(--surface); padding: 14px 16px; border-radius: 12px; margin-bottom: 34px; border: 1px solid var(--line); }
  .ep-list-bar { display: flex; gap: 8px; overflow-x: auto; padding: 4px 2px; }
  .ep-pill { background: var(--surface-2); color: var(--text-dim); min-width: 38px; text-align:center; padding: 8px 10px; text-decoration: none; border-radius: 6px; font-size: 13px; font-weight: 700; }
  .ep-pill.active { background: var(--orange); color: #000; }

  .rec-section { margin-top: 10px; border-top: 1px solid var(--line); padding-top: 26px; }
  .rec-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 16px; }
  .rec-card { background: var(--surface); border-radius: 10px; overflow: hidden; text-decoration: none; color: #fff; border: 1px solid var(--line); }
  .rec-card img { width: 100%; height: 190px; object-fit: cover; display: block; }
  .rec-card p { padding: 10px; margin: 0; font-size: 13px; font-weight: 700; }
</style>
</head>
<body>

<div class="bg-ambient"><div class="blob blob-a"></div><div class="blob blob-b"></div></div>

<div class="container">
  <a href="/anime/{{ $slug }}" class="btn-back">← Kembali ke Detail Anime</a>

  <div class="watch-header">
    <h1>{{ $animeDetail['title'] }}</h1>
    <p>Kamu sedang menonton <strong>Episode {{ $eps }}</strong></p>
  </div>

  <div class="player-wrapper">
    @if($currentVideoUrl)
      <video id="yt-player" playsinline controls data-poster="{{ $animeDetail['image'] ?? '' }}">
  <source src="{{ $currentVideoUrl }}" type="video/mp4" size="1080" />
  
  <!-- Ganti kind="captions" jadi kind="subtitles" -->
  <track 
    kind="subtitles" 
    label="Indonesia" 
    srclang="id" 
    src="/stream-subtitle/{{ $slug }}/{{ $eps }}" 
    default 
  />
</video>
    @else
      <div class="no-video">
        <h3>⚠️ File Video Episode {{ $eps }} Tidak Ditemukan</h3>
        <span>Pastikan file video berada di folder HDD lokal kamu.</span>
      </div>
    @endif
  </div>

  <div class="nav-prevnext">
    <a href="/watch/{{ $slug }}/episode-{{ $eps - 1 }}" class="nav-btn {{ $eps <= 1 ? 'disabled' : '' }}">← Episode Sebelumnya</a>
    <a href="/watch/{{ $slug }}/episode-{{ $eps + 1 }}" class="nav-btn {{ $eps >= $totalLocalEps ? 'disabled' : '' }}">Episode Selanjutnya →</a>
  </div>

  <div class="ep-list-section">
    <div style="font-size: 11px; color: var(--text-dim); font-weight: 700; margin-bottom: 10px;">DAFTAR EPISODE</div>
    <div class="ep-list-bar">
      @for($i = 1; $i <= $totalLocalEps; $i++)
        <a href="/watch/{{ $slug }}/episode-{{ $i }}" class="ep-pill {{ $i == $eps ? 'active' : '' }}" id="pill-ep-{{ $i }}">{{ $i }}</a>
      @endfor
    </div>
  </div>

  <div class="rec-section">
    <h3 style="margin-bottom: 15px;">Rekomendasi Genre '<span style="color:var(--orange)">{{ $mainGenre }}</span>'</h3>
    <div class="rec-grid">
      @forelse($recommendations as $rec)
        <a href="/anime/{{ $rec['slug'] }}" class="rec-card">
          <img src="{{ $rec['image'] }}" alt="{{ $rec['title'] }}">
          <p>{{ $rec['title'] }}</p>
        </a>
      @empty
        <p style="color: var(--text-dim);">Belum ada rekomendasi untuk genre ini.</p>
      @endforelse
    </div>
  </div>
</div>

<!-- DROPDOWN PILIHAN SEASON (BILA LEBIH DARI 1 SEASON) -->
@if(count($availableSeasons) > 1)
  <div style="margin-bottom: 15px;">
    <label style="font-size: 12px; color: var(--text-dim); font-weight: bold; margin-right: 8px;">PILIH SEASON:</label>
    <select onchange="location = this.value;" style="background: var(--surface-2); color: var(--orange); border: 1px solid var(--line); padding: 8px 12px; border-radius: 6px; font-weight: bold; cursor: pointer;">
      @foreach($availableSeasons as $num => $sLabel)
        <option value="/watch/{{ $slug }}/episode-1?season={{ $num }}" {{ $selectedSeason == $num ? 'selected' : '' }}>
          {{ $sLabel }}
        </option>
      @endforeach
    </select>
  </div>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
    const videoElement = document.getElementById('yt-player');
    if (!videoElement) return;

    // 1. INIT PLYR PLAYER WITH CAPTIONS
    const player = new Plyr('#yt-player', {
    controls: [
        'play-large', 'restart', 'rewind', 'play', 'fast-forward',
        'progress', 'current-time', 'duration', 'mute', 'volume',
        'captions', 'settings', 'pip', 'airplay', 'fullscreen'
    ],
    settings: ['captions', 'quality', 'speed'],
    // Tambahin settingan quality di sini
    quality: {
        default: 1080,
        options: [1080],
        forced: true,
        onChange: (quality) => console.log('Quality changed to ' + quality)
    },
    speed: { selected: 1, options: [0.5, 0.75, 1, 1.25, 1.5, 2] },
    seekTime: 10,
    keyboard: { focused: true, global: true },
    captions: { active: true, language: 'id', update: true }
});

    const animeSlug = "{{ $slug }}";
    const currentEps = "{{ $eps }}";
    const timestampKey = `time_${animeSlug}_ep${currentEps}`;

    // 2. AUTO RESUME
    player.on('ready', () => {
        const savedTime = localStorage.getItem(timestampKey);
        if (savedTime && parseFloat(savedTime) > 3) {
            player.currentTime = parseFloat(savedTime);
            const mins = Math.floor(savedTime / 60);
            const secs = Math.floor(savedTime % 60).toString().padStart(2, '0');
            showToast(`▶ Auto Resume: Lanjut dari menit ${mins}:${secs}`);
        }
    });

    // 3. AUTO LANDSCAPE
    player.on('enterfullscreen', () => {
        if (screen.orientation && screen.orientation.lock) {
            screen.orientation.lock('landscape').catch(() => {});
        }
    });

    player.on('exitfullscreen', () => {
        if (screen.orientation && screen.orientation.unlock) {
            screen.orientation.unlock();
        }
    });

    // 4. SAVE TIMESTAMP
    player.on('timeupdate', () => {
        if (player.currentTime > 3) {
            localStorage.setItem(timestampKey, player.currentTime);
        }
    });

    // 5. HIGHLIGHT WATCHED EPISODES
    for (let i = 1; i <= 50; i++) {
        const epPill = document.getElementById(`pill-ep-${i}`);
        if (epPill) {
            const hasHistory = localStorage.getItem(`time_${animeSlug}_ep${i}`);
            if (hasHistory && i != currentEps) {
                epPill.style.border = '1px solid #ffa200';
                epPill.style.color = '#ffa200';
            }
        }
    }

    function showToast(text) {
        const toast = document.createElement('div');
        toast.innerText = text;
        toast.style.cssText = `
            position: fixed; bottom: 25px; right: 25px;
            background: #ffa200; color: #000; font-weight: bold;
            padding: 12px 20px; border-radius: 8px; font-size: 13px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.8); z-index: 9999;
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 4000);
    }
});
</script>
</body>
</html>