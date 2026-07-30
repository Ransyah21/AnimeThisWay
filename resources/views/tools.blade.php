<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tools - AnimeThisWay</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&display=swap" rel="stylesheet">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      background-color:#0d0d0d; color:#fff; font-family:sans-serif; min-height:100vh;
      display:flex; align-items:center; justify-content:center; text-align:center; padding:20px;
      background-image: radial-gradient(ellipse 1000px 600px at 50% 0%, rgba(255,162,0,0.07), transparent 60%);
    }
    .wrap { max-width: 560px; }
    h1 { font-family:'Play', sans-serif; color:#ffa200; font-size: clamp(28px, 6vw, 40px); text-shadow: 0 0 15px rgba(255,107,0,0.5); margin-bottom: 14px; }
    p { color:#bbb; line-height:1.6; margin-bottom: 24px; }
    .icon-row { display:flex; gap: 16px; justify-content:center; margin-bottom: 28px; }
    .icon-box {
      width:56px; height:56px; border-radius:12px; background:#1c1c1c; border:1px solid #2a2a2a;
      display:flex; align-items:center; justify-content:center; font-size: 22px; color:#ffa200;
      opacity:0; transform: translateY(10px);
      animation: fadeUp 0.5s ease forwards;
    }
    .icon-box:nth-child(1){ animation-delay: 0.1s; }
    .icon-box:nth-child(2){ animation-delay: 0.2s; }
    .icon-box:nth-child(3){ animation-delay: 0.3s; }
    @keyframes fadeUp { to { opacity:1; transform: translateY(0); } }
    .badge {
      display:inline-block; padding: 6px 16px; border:1px solid #ffa200; color:#ffa200;
      border-radius: 20px; font-size: 13px; font-weight:bold; letter-spacing: 1px;
      animation: pulse 2s infinite;
    }
    @keyframes pulse { 0%,100%{ box-shadow:0 0 0 0 rgba(255,162,0,0.4);} 50%{ box-shadow:0 0 0 8px rgba(255,162,0,0);} }
    .back { display:inline-block; margin-top: 28px; color:#888; text-decoration:none; font-size:14px; }
    .back:hover { color:#ffa200; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="icon-row">
      <div class="icon-box">⚙️</div>
      <div class="icon-box">📥</div>
      <div class="icon-box">🔍</div>
    </div>
    <h1>Tools</h1>
    <p>
      Bagian ini bakal diisi tools pembantu buat kamu, misalnya: pengecek episode yang belum ke-download,
      pencarian anime lintas genre, atau converter subtitle. Masih dalam tahap perencanaan.
    </p>
    <span class="badge">COMING SOON</span>
    <br>
    <a href="{{ url('/') }}" class="back">← Kembali ke Beranda</a>
  </div>
</body>
</html>