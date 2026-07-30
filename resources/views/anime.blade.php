<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $selectedAnime['title'] }} - AnimeThisWay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --bg: #0d0d0d;
            --surface: #181818;
            --surface-2: #242424;
            --orange: #ffa200;
            --text: #f2f2f2;
            --text-dim: #aaa;
            --line: #333;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif;
            padding: 30px 20px 60px;
        }
        .container { max-width: 1000px; margin: 0 auto; }
        
        .btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; background: var(--surface); color: var(--text-dim);
            text-decoration: none; border-radius: 20px; font-size: 13px; font-weight: 700;
            border: 1px solid var(--line); margin-bottom: 25px; transition: all 0.25s;
        }
        .btn-back:hover { background: var(--orange); color: #000; border-color: var(--orange); }

        .detail-card {
            background: var(--surface); border-radius: 16px; border: 1px solid var(--line);
            padding: 25px; display: grid; grid-template-columns: 240px 1fr; gap: 30px;
            margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .poster-img { width: 100%; border-radius: 12px; object-fit: cover; aspect-ratio: 2/3; }

        .info-side h1 {
            font-family: 'Play', sans-serif; color: var(--orange); font-size: 32px; margin-bottom: 12px;
        }
        .meta-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
        .chip {
            background: var(--surface-2); padding: 5px 12px; border-radius: 6px;
            font-size: 12px; font-weight: 700; color: #fff; border: 1px solid #3a3a3a;
        }
        .chip.score { background: rgba(255,162,0,0.2); color: var(--orange); border-color: var(--orange); }

        .synopsis {
            font-size: 14px; line-height: 1.7; color: var(--text-dim); margin-bottom: 20px;
            background: rgba(0,0,0,0.2); padding: 15px; border-radius: 8px;
        }

        /* CARD TRAILER & EPISODE */
        .section-box {
            background: var(--surface); border-radius: 16px; border: 1px solid var(--line);
            padding: 25px; margin-bottom: 30px;
        }
        .section-box h3 {
            color: var(--orange); margin-bottom: 15px; font-family: 'Play', sans-serif;
            display: flex; align-items: center; gap: 10px;
        }
        
        /* RESPONSIVE YOUTUBE TRAILER CONTAINER */
        .trailer-wrapper {
            position: relative; padding-bottom: 56.25%; /* Ratio 16:9 */
            height: 0; overflow: hidden; border-radius: 12px; border: 1px solid var(--line);
        }
        .trailer-wrapper iframe {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;
        }

        .ep-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); gap: 10px; }
        .ep-btn {
            background: var(--surface-2); color: #fff; text-align: center; padding: 12px;
            border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 14px;
            border: 1px solid var(--line); transition: all 0.2s;
        }
        .ep-btn:hover { background: var(--orange); color: #000; border-color: var(--orange); transform: translateY(-2px); }

        .warning-box {
            background: #1e1b12; border: 1px solid #7a5000; color: #ffca66;
            padding: 20px; border-radius: 10px; text-align: center;
        }
        .warning-box i { font-size: 30px; margin-bottom: 10px; display: block; color: var(--orange); }

        @media (max-width: 650px) {
            .detail-card { grid-template-columns: 1fr; }
            .poster-img { max-width: 200px; margin: 0 auto; }
        }
    </style>
</head>
<body>

<div class="container">
    <a href="/" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>

    <!-- CARD DETAIL UTAMA -->
    <div class="detail-card">
        <div>
            <img src="{{ $selectedAnime['image'] }}" alt="{{ $selectedAnime['title'] }}" class="poster-img">
        </div>
        
        <div class="info-side">
            <h1>{{ $selectedAnime['title'] }}</h1>
            
            <div class="meta-chips">
                <span class="chip score"><i class="fas fa-star"></i> {{ $selectedAnime['score'] }}</span>
                <span class="chip"><i class="fas fa-tv"></i> {{ $selectedAnime['episodes'] }} Eps</span>
                <span class="chip"><i class="fas fa-film"></i> {{ $selectedAnime['studio'] }}</span>
                <span class="chip"><i class="fas fa-clock"></i> {{ $selectedAnime['status'] }}</span>
            </div>

            <div class="meta-chips" style="margin-bottom: 15px;">
                @foreach($selectedAnime['genres'] as $g)
                    <span class="chip" style="background:#2d2010; color:var(--orange);">{{ $g }}</span>
                @endforeach
            </div>

            <div class="synopsis">
                <strong>Sinopsis:</strong><br>
                {{ $selectedAnime['synopsis'] }}
            </div>
        </div>
    </div>

    <!-- AREA TRAILER YOUTUBE (KALAUN ADA) -->
    @if(!empty($selectedAnime['trailer_id']))
        <div class="section-box">
            <h3><i class="fab fa-youtube" style="color: #ff0000;"></i> Official Trailer</h3>
            <div class="trailer-wrapper">
                <iframe 
                    src="https://www.youtube.com/embed/{{ $selectedAnime['trailer_id'] }}" 
                    title="Official Trailer" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    @endif

    <!-- DAFTAR EPISODE ATAU WARNING BILA BELUM DI-DOWNLOAD -->
    <div class="section-box">
        <h3><i class="fas fa-play-circle"></i> Daftar Episode</h3>

        @if($selectedAnime['has_local_video'])
            <div class="ep-grid">
                @foreach($selectedAnime['local_episodes'] as $ep)
                    <a href="/watch/{{ $selectedAnime['slug'] }}/episode-{{ $ep['episode'] }}" class="ep-btn">
                        Eps {{ $ep['episode'] }}
                    </a>
                @endforeach
            </div>
        @else
            <div class="warning-box">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>File Video Belum Tersedia</strong>
                <p style="font-size: 13px; margin-top: 5px; color: #ccc;">
                    Anime ini belum kamu download. Kamu tetap bisa tonton trailer di atas & baca sinopsisnya!
                </p>
            </div>
        @endif
    </div>
</div>

</body>
</html>