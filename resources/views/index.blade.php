<!DOCTYPE html>
<html lang="id">
  <head>
    <link rel="manifest" href="{{ asset('manifest.json') }}" />
    <meta name="theme-color" content="#ffa200" />
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="AnimeThisWay">

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AnimeThisWay - Portal Informasi & Pemutar Anime</title>
    <link rel="icon" href="Gambar/Logo-APL-Myanime.png" type="image/x-icon" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- LIBRARY LOCALFORAGE UNTUK DATABASE OFFLINE INDEXEDDB -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/localforage/1.10.0/localforage.min.js"></script>

    <style>
      * { margin: 0; padding: 0; box-sizing: border-box; }
      html, body { width: 100%; min-height: 100vh; scroll-behavior: smooth; }

      body {
        background-color: #0c0c0e; color: #f0f0f0; font-family: 'Inter', sans-serif;
        overflow-x: hidden;
        background-image: radial-gradient(ellipse 1200px 700px at 50% -10%, rgba(255,162,0,0.08), transparent 60%);
        position: relative; z-index: 1;
      }
      body::-webkit-scrollbar { display: none; }

      #splash-screen {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background-color: #121212; display: flex; flex-direction: column;
        align-items: center; justify-content: center; z-index: 99999;
        opacity: 1; transition: opacity 0.5s ease-in-out;
      }
      #splash-screen.hidden { opacity: 0; pointer-events: none; }
      .splash-logo-text {
        font-family: 'Play', sans-serif; font-size: clamp(32px, 9vw, 50px);
        color: #ffa200; font-weight: 700;
        text-shadow: 0 0 10px #ff6b00, 0 0 20px #ff6b00;
        margin-bottom: 20px; letter-spacing: 1px; text-align: center; padding: 0 20px;
      }

      .scene { position: relative; z-index: 2; height: 165px; width: 165px; display: grid; place-items: center; }
      .cube-wrapper { transform-style: preserve-3d; animation: bouncing 2s infinite; }
      .cube { transform-style: preserve-3d; transform: rotateX(45deg) rotateZ(45deg); animation: rotation 2s infinite; }
      .cube-faces { transform-style: preserve-3d; height: 60px; width: 60px; position: relative; transform-origin: 0 0; transform: translateX(0) translateY(0) translateZ(-30px); }
      .cube-face { position: absolute; inset: 0; background: #181818; border: solid 1px #ffa200; }
      .cube-face.shadow { transform: translateZ(-60px); animation: bouncing-shadow 2s infinite; border: none; }
      .cube-face.top { transform: translateZ(60px); }
      .cube-face.front { transform-origin: 0 50%; transform: rotateY(-90deg); }
      .cube-face.back { transform-origin: 0 50%; transform: rotateY(-90deg) translateZ(-60px); }
      .cube-face.right { transform-origin: 50% 0; transform: rotateX(-90deg) translateY(-60px); }
      .cube-face.left { transform-origin: 50% 0; transform: rotateX(-90deg) translateY(-60px) translateZ(60px); }

      @keyframes rotation { 0% { transform: rotateX(45deg) rotateY(0) rotateZ(45deg); } 50% { transform: rotateX(45deg) rotateY(0) rotateZ(225deg); } 100% { transform: rotateX(45deg) rotateY(0) rotateZ(405deg); } }
      @keyframes bouncing { 0%, 100% { transform: translateY(-30px); } 45% { transform: translateY(30px); } }
      @keyframes bouncing-shadow { 0%, 100% { transform: translateZ(-60px) scale(1.3); opacity: .05; } 45% { transform: translateZ(0); opacity: .2; } }

      #particles-background { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; z-index: -2; overflow: hidden; }
      .container { max-width: 1350px; margin: 0 auto; padding: 0 20px; position: relative; z-index: 2; }
      
      /* NAVBAR ULTIMATE */
      .abt {
        background-color: rgba(18, 18, 20, 0.95); backdrop-filter: blur(12px);
        position: fixed; top: 0; left: 0; right: 0; padding: 10px 25px; z-index: 1001;
        display: flex; justify-content: space-between; align-items: center;
        border-bottom: 1px solid rgba(255, 162, 0, 0.2); box-shadow: 0 4px 20px rgba(0,0,0,0.6);
      }

      .nav-brand-animated {
        text-decoration: none; display: flex; align-items: center;
        font-size: 22px; font-family: "Play", sans-serif; font-weight: 700;
      }
      .nav-brand-animated span {
        display: inline-block;
        animation: title-bounce 2.5s infinite, fire-main 2s ease-in-out infinite alternate;
        margin: 0 0.5px; color: #ffa200; text-shadow: 0 0 10px #ff6b00;
      }

      @keyframes title-bounce { 0%, 60%, 100% { transform: translateY(0); } 30% { transform: translateY(-4px); } }
      @keyframes fire-main { 0% { text-shadow: 0 0 8px #ff6b00; } 100% { text-shadow: 0 0 18px #ff6b00; } }

      .nav-links { display: flex; gap: 8px; align-items: center; }
      .abt a {
        text-decoration: none; color: #bbb; padding: 8px 14px; border-radius: 8px;
        font-weight: 600; font-size: 13.5px; transition: all 0.3s ease; cursor: pointer; white-space: nowrap;
      }
      .abt a:hover { color: #ffa200; background-color: rgba(255, 162, 0, 0.12); }
      .abt a.active { color: #ffa200; background-color: rgba(255, 162, 0, 0.15); border: 1px solid rgba(255, 162, 0, 0.3); }

      .nav-search-container { position: relative; display: flex; align-items: center; }
      .nav-search-input {
        width: 0; padding: 8px 0; border: none; background: rgba(30,30,35,0.9); color: #fff;
        border-radius: 20px; font-size: 13px; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        opacity: 0; outline: none; font-family: inherit;
      }
      .nav-search-container.active .nav-search-input {
        width: 200px; padding: 8px 15px 8px 36px; border: 1px solid #ffa200;
        opacity: 1; box-shadow: 0 0 12px rgba(255,162,0,0.3);
      }
      .nav-search-btn {
        background: transparent; border: none; color: #ffa200; font-size: 16px; cursor: pointer;
        padding: 8px 12px; border-radius: 50%; transition: all 0.3s;
      }
      .nav-search-btn:hover { background: rgba(255,162,0,0.15); }
      .nav-search-icon-inside {
        position: absolute; left: 12px; color: #ffa200; font-size: 13px; opacity: 0; transition: opacity 0.3s; pointer-events: none;
      }
      .nav-search-container.active .nav-search-icon-inside { opacity: 1; }

      .nav-hamburger {
        display: none; background: none; border: none; color: #ffa200; font-size: 22px; cursor: pointer; padding: 4px;
      }

      /* FULL WIDTH HERO BANNER */
      .hero-slider-fullwidth {
        position: relative; width: 100vw; left: 50%; right: 50%; margin-left: -50vw; margin-right: -50vw;
        height: 360px; overflow: hidden; margin-top: 50px; margin-bottom: 25px;
      }
      .hero-slide-item {
        position: absolute; inset: 0; opacity: 0; transition: opacity 0.8s ease-in-out;
        background-size: cover; background-position: center 20%; display: flex; align-items: flex-end;
      }
      .hero-slide-item.active { opacity: 1; z-index: 2; }
      
      .hero-slide-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(to right, rgba(12, 12, 14, 0.95) 15%, rgba(12, 12, 14, 0.5) 50%, rgba(12, 12, 14, 0.2) 100%),
                    linear-gradient(to top, #0c0c0e 0%, rgba(12, 12, 14, 0.8) 25%, transparent 70%);
      }
      .hero-slide-container {
        max-width: 1350px; margin: 0 auto; width: 100%; padding: 0 30px 30px; position: relative; z-index: 3;
      }
      .hero-slide-content { max-width: 650px; }
      .hero-badge-trending {
        display: inline-flex; align-items: center; gap: 6px; background: #ffa200; color: #121212;
        padding: 4px 12px; border-radius: 20px; font-size: 10.5px; font-weight: 800; margin-bottom: 10px;
        box-shadow: 0 0 12px rgba(255,162,0,0.5); letter-spacing: 0.5px;
      }
      .hero-slide-title {
        font-size: clamp(22px, 4vw, 32px); font-weight: 800; color: #fff; margin-bottom: 8px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.9); line-height: 1.15; font-family: 'Play', sans-serif;
      }
      .hero-slide-synopsis {
        font-size: 13px; color: #ddd; margin-bottom: 15px; display: -webkit-box; -webkit-line-clamp: 2;
        -webkit-box-orient: vertical; overflow: hidden; line-height: 1.45; text-shadow: 0 1px 4px rgba(0,0,0,0.9);
      }
      .hero-slide-actions { display: flex; gap: 12px; align-items: center; }
      .btn-hero-watch {
        background: #ffa200; color: #121212; padding: 8px 20px; border-radius: 8px; font-weight: 700;
        text-decoration: none; font-size: 13px; transition: all 0.25s; box-shadow: 0 4px 15px rgba(255,162,0,0.3);
        display: inline-flex; align-items: center; gap: 8px;
      }
      .btn-hero-watch:hover { background: #ff8c00; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(255,162,0,0.45); }
      
      .hero-slider-dots {
        position: absolute; bottom: 25px; right: 40px; z-index: 10; display: flex; gap: 8px;
      }
      .dot-item {
        width: 9px; height: 9px; border-radius: 50%; background: rgba(255,255,255,0.3);
        cursor: pointer; transition: all 0.3s;
      }
      .dot-item.active { background: #ffa200; width: 24px; border-radius: 10px; box-shadow: 0 0 10px #ffa200; }

      .season-nav { display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; margin-bottom: 25px; }
      .season-tab {
        padding: 8px 16px; border-radius: 20px; background: #1a1a1d; color: #aaa;
        border: 1px solid #2a2a2e; text-decoration: none; font-size: 12.5px; font-weight: 600; transition: all 0.25s ease; white-space: nowrap;
      }
      .season-tab:hover { color: #ffa200; border-color: rgba(255,162,0,0.5); }
      .season-tab.active { background: #ffa200; color: #121212; border-color: #ffa200; font-weight: 700; }

      .notice {
        margin: 0 auto 25px; padding: 12px 18px; background: linear-gradient(135deg, rgba(35,35,40,0.9), rgba(25,25,28,0.9));
        border-radius: 10px; max-width: 750px; text-align: center; color: #ccc; border-left: 4px solid #ffa200;
        font-size: 12.5px; line-height: 1.6; position: relative; overflow: hidden;
      }
      .notice-text-item {
        opacity: 1; transition: opacity 0.5s ease-in-out; min-height: 20px;
        display: flex; align-items: center; justify-content: center; gap: 6px; flex-wrap: wrap; margin: 0;
      }
      .notice-text-item.fade-out { opacity: 0; }

      .section-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 22px; flex-wrap: wrap; gap: 12px; padding-bottom: 10px; border-bottom: 1px solid #222;
      }
      .section-header h2 { color: #ffa200; font-size: 18px; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 10px; }
      
      .view-switcher { display: flex; gap: 4px; background: #161618; padding: 4px; border-radius: 8px; border: 1px solid #2a2a2e; }
      .view-btn {
        background: transparent; border: none; color: #888; padding: 6px 12px;
        border-radius: 6px; cursor: pointer; font-size: 12.5px; font-weight: 600; transition: all 0.2s ease;
      }
      .view-btn:hover { color: #fff; }
      .view-btn.active { background: #ffa200; color: #121212; font-weight: 700; }

      .anime-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(135px, 1fr)); gap: 16px; }
      .anime-item {
        background-color: #1a1a1d; border-radius: 12px; box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
        text-align: center; display: flex; flex-direction: column; overflow: hidden; width: 100%;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease; border: 1px solid #26262a;
        position: relative;
      }
      .anime-item:hover { transform: translateY(-6px); box-shadow: 0 12px 25px rgba(255,162,0,0.2); border-color: rgba(255,162,0,0.5); }
      .anime-item .anime-image-link { display: block; overflow: hidden; width: 100%; aspect-ratio: 2 / 3; position: relative; border-top-left-radius: 12px; border-top-right-radius: 12px; }
      .anime-item img { display: block; width: 100%; height: 100%; object-fit: cover; transition: transform 0.35s ease, filter 0.35s ease; }
      .anime-item .anime-image-link:hover img { transform: scale(1.08); }

      /* BADGE ANIMASI COUNTDOWN TIMER NGIKUTIN KURSOR MOUSE */
      #cursor-countdown-badge {
        position: fixed !important;
        top: 0; left: 0;
        z-index: 9999999 !important;
        pointer-events: none;
        background: rgba(18, 18, 20, 0.95);
        color: #ffa200;
        border: 1px solid #ffa200;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
        font-family: 'Play', sans-serif;
        box-shadow: 0 0 15px rgba(255, 162, 0, 0.5);
        display: flex;
        align-items: center;
        gap: 6px;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease, visibility 0.2s ease;
      }
      #cursor-countdown-badge.show {
        opacity: 1 !important;
        visibility: visible !important;
      }

      /* CSS GLOBAL FLOATING TOOLTIP NEMPEL KURSOR */
      #global-hover-card {
        position: fixed !important;
        width: 280px;
        background: #161619;
        border-radius: 14px;
        border: 1px solid #ffa200;
        box-shadow: 0 15px 35px rgba(0,0,0,0.95), 0 0 25px rgba(255,162,0,0.35);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.2s ease, visibility 0.2s ease;
        z-index: 999999 !important;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        top: 0; left: 0;
      }
      #global-hover-card.show {
        opacity: 1 !important;
        visibility: visible !important;
      }
      .hover-video-container {
        width: 100%; aspect-ratio: 16 / 9; background: #000; position: relative; overflow: hidden;
      }
      .hover-video-container iframe {
        width: 100%; height: 100%; border: none; pointer-events: none;
      }
      .hover-fallback-banner {
        width: 100%; height: 100%; background-size: cover; background-position: center;
        position: relative; animation: kenburns 12s ease-out infinite alternate;
      }
      @keyframes kenburns { 0% { transform: scale(1); } 100% { transform: scale(1.15); } }

      .hover-preview-body { padding: 12px 14px; text-align: left; }
      .hover-preview-title { font-size: 13.5px; font-weight: 700; color: #ffa200; margin-bottom: 6px; font-family: 'Play'; }
      .hover-preview-meta { display: flex; gap: 8px; align-items: center; font-size: 11px; color: #aaa; margin-bottom: 8px; }
      .hover-preview-synopsis { font-size: 11.5px; color: #ccc; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 10px; }
      .btn-hover-watch {
        display: block; width: 100%; padding: 7px 0; text-align: center; background: #ffa200; color: #121212;
        font-weight: 700; font-size: 12px; border-radius: 6px; text-decoration: none; transition: background 0.2s;
      }
      .btn-hover-watch:hover { background: #ff8c00; }
      
      /* EFEK BLUR SENSOR 18+ */
      .anime-item.nsfw-blurred img { filter: blur(18px) grayscale(80%); pointer-events: none; }
      .nsfw-overlay-badge {
        position: absolute; inset: 0; z-index: 5; background: rgba(0,0,0,0.65); backdrop-filter: blur(8px);
        display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px;
        color: #ff4d4d; font-weight: bold; font-size: 12px; padding: 10px; text-align: center; cursor: pointer;
      }
      .nsfw-overlay-badge i { font-size: 22px; }

      .btn-bookmark {
        position: absolute; top: 8px; right: 8px; z-index: 10;
        background: rgba(0, 0, 0, 0.7); border: 1px solid rgba(255,162,0,0.5); color: #fff;
        width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.2s ease; font-size: 13px; backdrop-filter: blur(4px);
      }
      .btn-bookmark:hover, .btn-bookmark.active { background: #ffa200; color: #121212; border-color: #ffa200; }

      .anime-item .anime-details { display: flex; flex-direction: column; padding: 10px; gap: 6px; flex-grow: 1; text-align: left; }
      .anime-item .anime-title { font-size: 12.5px; font-weight: 600; color: #eee; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.7em; margin: 0; text-align: center; }
      .anime-item .anime-title a { color: inherit; text-decoration: none; transition: color 0.2s ease; }
      .anime-item .anime-title a:hover { color: #ffa200; }
      .anime-meta-info { font-size: 11px; color: #b0b0b0; display: flex; flex-direction: column; gap: 4px; margin-top: auto; padding-top: 6px; border-top: 1px solid #2a2a2e; }

      .anime-item .list-extra-content,
      .anime-item .btn-detail-link { display: none !important; }

      .anime-list.list-mode { display: flex; flex-direction: column; gap: 14px; grid-template-columns: none; }
      .anime-list.list-mode .anime-item {
        flex-direction: row; max-width: 100%; text-align: left; padding: 14px;
        align-items: flex-start; gap: 16px; border: 1px solid #2a2a2e; background: linear-gradient(145deg, #18181b, #141416);
        border-radius: 12px;
      }
      .anime-list.list-mode .anime-item:hover { transform: translateX(4px); border-color: #ffa200; }
      .anime-list.list-mode .anime-image-link { width: 90px; height: 130px; flex-shrink: 0; border-radius: 8px; aspect-ratio: auto; }
      .anime-list.list-mode .anime-details { padding: 0; gap: 6px; justify-content: flex-start; width: 100%; }
      .anime-list.list-mode .anime-title { font-size: 15px; font-weight: 700; text-align: left; min-height: auto; display: block; margin-bottom: 2px; color: #ffa200; }
      .anime-list.list-mode .anime-meta-info { border-top: none; padding-top: 0; flex-direction: row; align-items: center; gap: 12px; margin-top: 0; }
      .anime-list.list-mode .list-extra-content { display: flex !important; flex-direction: column; gap: 8px; margin-top: 4px; width: 100%; }
      .anime-list.list-mode .list-synopsis { font-size: 12.5px; color: #aaa; line-height: 1.45; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
      .anime-list.list-mode .list-genres-row { display: flex; gap: 5px; flex-wrap: wrap; align-items: center; }
      .anime-list.list-mode .genre-chip-mini { background: #252529; color: #ffa200; font-size: 10.5px; padding: 2px 8px; border-radius: 20px; border: 1px solid rgba(255,162,0,0.25); font-weight: 600; }
      .anime-list.list-mode .badge-score-pill { background: rgba(255, 162, 0, 0.15); border: 1px solid #ffa200; color: #ffa200; padding: 2px 8px; border-radius: 6px; font-size: 10.5px; font-weight: bold; display: inline-flex; align-items: center; gap: 4px; }
      .anime-list.list-mode .btn-detail-link {
        display: inline-block !important; align-self: center; margin-left: auto; background: #ffa200; color: #121212;
        padding: 8px 16px; border-radius: 8px; font-weight: 700; text-decoration: none; font-size: 12px;
        transition: all 0.25s ease; white-space: nowrap; box-shadow: 0 4px 12px rgba(255,162,0,0.2);
      }

      @media (max-width: 768px) {
        .nav-hamburger { display: block; }
        .nav-links {
          position: fixed; top: 52px; right: -100%; width: 250px; background: rgba(20, 20, 24, 0.98);
          flex-direction: column; padding: 20px; gap: 12px; border-left: 1px solid rgba(255, 162, 0, 0.3);
          border-bottom: 1px solid rgba(255, 162, 0, 0.3); transition: right 0.3s ease; box-shadow: -5px 10px 25px rgba(0,0,0,0.8);
          backdrop-filter: blur(12px); border-bottom-left-radius: 12px;
        }
        .nav-links.show { right: 0; }
        .abt a { width: 100%; text-align: left; padding: 10px 14px; font-size: 14px; }
        .hero-slider-fullwidth { height: 230px; margin-top: 48px; }
        .hero-slide-container { padding: 0 15px 15px; }
        .hero-slide-synopsis { display: none; }
        .hero-slider-dots { right: 15px; bottom: 12px; }
        #global-hover-card, #cursor-countdown-badge { display: none !important; }
        .season-nav { justify-content: flex-start; overflow-x: auto; padding-bottom: 8px; }
        .season-nav::-webkit-scrollbar { display: none; }
        .anime-list:not(.list-mode) { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .anime-list.list-mode .btn-detail-link { display: none !important; }
      }

      .popup-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.85); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center; padding: 20px; }
      .popup-modal.visible { display: flex; }
      .popup-modal-content { background-color: #1a1a1d; padding: 25px; border-radius: 16px; width: 100%; max-width: 850px; max-height: 85vh; overflow-y: auto; border: 1px solid rgba(255, 162, 0, 0.3); position: relative; box-shadow: 0 10px 40px rgba(0,0,0,0.8); }
      .popup-modal-close { position: absolute; top: 15px; right: 18px; background: none; border: none; color: #aaa; font-size: 26px; cursor: pointer; }

      .genre-list { display: flex; flex-wrap: wrap; gap: 8px; padding: 10px 0; justify-content: center; }
      .genre-btn { padding: 8px 16px; background: #26262a; border: 1px solid #333; border-radius: 25px; color: #ddd; cursor: pointer; font-weight: 600; font-size: 12.5px; text-decoration: none; transition: all 0.2s; }
      .genre-btn:hover, .genre-btn.selected { background: #ffa200; color: #121212; border-color: #ffa200; font-weight: 700; }

      .pagination-container { margin: 25px 0; display: flex; justify-content: center; }
      .pagination-btn { padding: 10px 20px; background: #ffa200; color: #121212; font-weight: 700; text-decoration: none; border-radius: 8px; transition: all 0.2s; font-size: 13px; }

      .footer { background-color: #111113; color: #aaa; padding: 40px 0 25px; font-size: 13.5px; margin-top: 60px; border-top: 1px solid #222; }
      .footer-section { display: flex; justify-content: space-between; flex-wrap: wrap; max-width: 1200px; margin: 0 auto; padding: 0 20px; gap: 30px; }
      .footer-item { flex: 1; min-width: 220px; text-align: left; }
      .footer-item h3 { color: #ffa200; font-size: 16px; margin-bottom: 14px; font-family: 'Play', sans-serif; display: flex; align-items: center; gap: 8px; }
      .footer-item p { color: #999; line-height: 1.6; font-size: 13px; margin-bottom: 8px; }
      .footer-item a { color: #ccc; text-decoration: none; }
      .footer-bottom { text-align: center; margin-top: 30px; padding-top: 15px; border-top: 1px solid #1a1a1d; color: #666; font-size: 12.5px; }

      #scrollToTopBtn { position: fixed; bottom: 20px; right: 20px; z-index: 1050; width: 44px; height: 44px; border-radius: 50%; background-color: #ffa200; color: #121212; border: none; font-size: 18px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; opacity: 0; transform: translateY(100px); transition: all 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.4); }
      #scrollToTopBtn.visible { opacity: 1; transform: translateY(0); }
    </style>
  </head>
  <body>
    <!-- SPLASH SCREEN -->
    <div id="splash-screen">
      <div class="splash-logo-text">AnimeThisWay</div>
      <div class="scene">
        <div class="cube-wrapper">
          <div class="cube">
            <div class="cube-faces">
              <div class="cube-face shadow"></div>
              <div class="cube-face bottom"></div>
              <div class="cube-face top"></div>
              <div class="cube-face left"></div>
              <div class="cube-face right"></div>
              <div class="cube-face back"></div>
              <div class="cube-face front"></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div id="particles-background"></div>

    <!-- NAVBAR -->
    <nav class="abt">
      <a href="{{ url('/') }}" class="nav-brand-animated">
        @foreach(str_split('AnimeThisWay') as $char)
          <span>{{ $char }}</span>
        @endforeach
      </a>

      <button type="button" class="nav-hamburger" id="hamburger-btn">
        <i class="fas fa-bars"></i>
      </button>

      <div class="nav-links" id="nav-links-menu">
        <a href="{{ url('/') }}" class="{{ request()->is('/') && !request('local_only') && empty($selectedSeason) && !request('browse_all') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang Kami</a>
        <a href="#" id="genre-popup-btn">Kategori Genre</a>
        <a href="#" id="mylist-btn"><i class="fas fa-bookmark" style="color:#ffa200"></i> My List (<span id="mylist-count">0</span>)</a>
        
        <div class="nav-search-container" id="nav-search-wrapper">
          <i class="fas fa-search nav-search-icon-inside"></i>
          <form action="{{ url('/') }}" method="GET" id="nav-search-form">
            <input type="text" name="search" id="nav-search-input" class="nav-search-input" placeholder="Cari anime..." value="{{ $search ?? '' }}" />
          </form>
          <button type="button" class="nav-search-btn" id="nav-search-toggle-btn" title="Cari Anime">
            <i class="fas fa-search"></i>
          </button>
        </div>

        <a href="#" id="nsfw-toggle-btn" style="color: #ff4d4d; border: 1px solid rgba(255, 77, 77, 0.4);"><i class="fas fa-eye-slash"></i> Sensor 18+ (ON)</a>

        <a href="#" id="scan-local-folder-btn" style="color:#ffa200; border:1px solid rgba(255,162,0,0.4); background:rgba(255,162,0,0.1);"><i class="fas fa-folder-plus"></i> Scan Folder HP</a>
        <a href="#" id="server-setting-btn" style="color: #28a745;"><i class="fas fa-server"></i> Server Rumah</a>
        
        <a href="{{ url('/') }}?local_only=1" class="{{ request('local_only') ? 'active' : '' }}" id="local-hdd-nav-item" style="display: none;"><i class="fas fa-folder-open"></i> Koleksi Lokal</a>
      </div>
    </nav>

    <!-- FULL WIDTH HERO BANNER -->
    @if(!empty($bannerList) && empty($search) && !request('local_only'))
    <div class="hero-slider-fullwidth">
      @foreach($bannerList as $idx => $slide)
        <div class="hero-slide-item {{ $idx === 0 ? 'active' : '' }}" style="background-image: url('{{ $slide['banner'] }}');">
          <div class="hero-slide-overlay"></div>
          <div class="hero-slide-container">
            <div class="hero-slide-content">
              <span class="hero-badge-trending"><i class="fas fa-fire"></i> TRENDING MINGGU INI</span>
              <h2 class="hero-slide-title">{{ $slide['title'] }}</h2>
              <p class="hero-slide-synopsis">{{ $slide['synopsis'] }}</p>
              <div class="hero-slide-actions">
                <a href="/anime/{{ $slide['slug'] }}" class="btn-hero-watch"><i class="fas fa-play"></i> Lihat Detail</a>
                <span style="color:#ffa200; font-weight:bold; font-size:14px;"><i class="fas fa-star"></i> {{ $slide['score'] }}</span>
              </div>
            </div>
          </div>
        </div>
      @endforeach

      <div class="hero-slider-dots">
        @foreach($bannerList as $idx => $slide)
          <div class="dot-item {{ $idx === 0 ? 'active' : '' }}" onclick="goToSlide({{ $idx }})"></div>
        @endforeach
      </div>
    </div>
    @endif

    <main>
      <div class="container" style="margin-top: {{ empty($bannerList) || !empty($search) || request('local_only') ? '80px' : '0px' }};">
        @php
          $currentYear = date('Y');
        @endphp

        <!-- TAB DOKUMENTASI MUSIM -->
        @if(!request('local_only') && empty($search))
        <div class="season-nav">
          <a href="{{ url('/') }}" class="season-tab {{ empty($selectedSeason) && !request('browse_all') ? 'active' : '' }}">
            <i class="fas fa-fire"></i> Populer
          </a>
          <a href="{{ url('/') }}?browse_all=1" class="season-tab {{ request('browse_all') ? 'active' : '' }}">
            <i class="fas fa-compass"></i> Browse All (Eksplorasi Rilis)
          </a>
          <a href="{{ url('/') }}?season=SPRING&year={{ $currentYear }}" class="season-tab {{ ($selectedSeason ?? '') === 'SPRING' ? 'active' : '' }}">
            <i class="fas fa-seedling"></i> Musim Semi {{ $currentYear }}
          </a>
          <a href="{{ url('/') }}?season=SUMMER&year={{ $currentYear }}" class="season-tab {{ ($selectedSeason ?? '') === 'SUMMER' ? 'active' : '' }}">
            <i class="fas fa-sun"></i> Musim Panas {{ $currentYear }}
          </a>
          <a href="{{ url('/') }}?season=FALL&year={{ $currentYear }}" class="season-tab {{ ($selectedSeason ?? '') === 'FALL' ? 'active' : '' }}">
            <i class="fas fa-leaf"></i> Musim Gugur {{ $currentYear }}
          </a>
          <a href="{{ url('/') }}?season=WINTER&year={{ $currentYear }}" class="season-tab {{ ($selectedSeason ?? '') === 'WINTER' ? 'active' : '' }}">
            <i class="fas fa-snowflake"></i> Musim Dingin {{ $currentYear }}
          </a>
        </div>
        @endif

        <!-- NOTICE BANNER DENGAN AUTO ROTATE TEXT 10 DETIK -->
        <div class="notice">
          <p class="notice-text-item" id="notice-dynamic-text">
            <!-- Teks diauto-rotate via JS tiap 10 Detik -->
          </p>
        </div>

        <div id="content">
          <section class="nama">
            <!-- PAGINASI ATAS -->
            <div class="pagination-container" style="display: flex; justify-content: center; gap: 12px; margin: 20px 0;">
              @php
                $queryExtra = (!empty($search) ? '&search='.urlencode($search) : '') . (!empty($selectedGenre) ? '&genre='.urlencode($selectedGenre) : '') . (!empty($selectedSeason) ? '&season='.urlencode($selectedSeason).'&year='.$selectedYear : '') . (request('browse_all') ? '&browse_all=1' : '') . (request('local_only') ? '&local_only=1' : '');
              @endphp

              @if(isset($page) && $page > 1)
                <a href="{{ url('/') }}?page={{ $page - 1 }}{{ $queryExtra }}" class="pagination-btn">← Halaman Sebelumnya</a>
              @endif

              <span style="color: #fff; align-self: center; font-weight: 700; font-size:13px;">Halaman {{ $page ?? 1 }}</span>

              @if(isset($hasNextPage) && $hasNextPage)
                <a href="{{ url('/') }}?page={{ ($page ?? 1) + 1 }}{{ $queryExtra }}" class="pagination-btn">Halaman Selanjutnya →</a>
              @endif
            </div>

            <div class="section-header">
              <h2>
                <i class="fas fa-layer-group"></i> 
                @if(request('local_only'))
                  Koleksi Anime Lokal Server
                @elseif(request('browse_all'))
                  Browse All (Semua Rilis Finished & Ongoing)
                @elseif(!empty($selectedSeason))
                  Anime Musim {{ $selectedSeason }} {{ $selectedYear }}
                @elseif(!empty($selectedGenre))
                  Genre: {{ $selectedGenre }}
                @elseif(!empty($search))
                  Hasil Pencarian: "{{ $search }}"
                @else
                  Katalog Anime Populer
                @endif
              </h2>
              <div class="view-switcher">
                <button type="button" class="view-btn active" id="btn-grid-view">
                  <i class="fas fa-th-large"></i> Grid Mode
                </button>
                <button type="button" class="view-btn" id="btn-list-view">
                  <i class="fas fa-list"></i> List Info
                </button>
              </div>
            </div>

            <!-- ANIME LIST CONTAINER (DENGAN ATRIBUT TITLE DIBERSIHKAN BIAR TULISAN ABU BROWSER HILANG) -->
            <div id="anime-list-container" class="anime-list">
              @forelse($animeList as $i => $anime)
                @php
                  $isAdultAnime = $anime['is_adult'] ?? false;
                  $trailerId    = $anime['trailer_id'] ?? null;
                  $genresStr    = implode(', ', array_slice($anime['genres'] ?? [], 0, 2));
                  $synopsisStr  = Str::limit($anime['synopsis'] ?? '', 100);
                @endphp
                <div class="anime-item {{ $isAdultAnime ? 'is-adult-item' : '' }}" 
                     data-slug="{{ $anime['slug'] }}" 
                     data-title="{{ $anime['title'] }}" 
                     data-image="{{ $anime['image'] }}"
                     data-score="{{ $anime['score'] }}"
                     data-genres="{{ $genresStr }}"
                     data-synopsis="{{ $synopsisStr }}"
                     data-trailer="{{ $trailerId }}">
                  
                  <button type="button" class="btn-bookmark" onclick="toggleBookmark('{{ $anime['slug'] }}', '{{ addslashes($anime['title']) }}', '{{ $anime['image'] }}')">
                    <i class="fas fa-bookmark"></i>
                  </button>

                  <a href="/anime/{{ $anime['slug'] }}" class="anime-image-link" onclick="return handleAnimeClick(event, '{{ $anime['slug'] }}', {{ $isAdultAnime ? 'true' : 'false' }});">
                    <img src="{{ $anime['image'] }}" alt="{{ $anime['title'] }}" onerror="this.onerror=null;this.src='https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png';">
                    
                    @if($isAdultAnime)
                      <div class="nsfw-overlay-badge">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>18+ Konten Dewasa</span>
                      </div>
                    @endif
                  </a>

                  <div class="anime-details">
                    <h3 class="anime-title">
                      <a href="/anime/{{ $anime['slug'] }}" onclick="return handleAnimeClick(event, '{{ $anime['slug'] }}', {{ $isAdultAnime ? 'true' : 'false' }});">{{ $anime['title'] }}</a>
                    </h3>
                    
                    <div class="anime-meta-info">
                      <p>
                        <i class="fas fa-play"></i>
                        @if($anime['has_local_video'])
                          <span style="color: #28a745; font-weight: bold;"> Tersedia ({{ $anime['total_episodes'] }} Eps)</span>
                        @else
                          <span style="color: #888;"> Katalog Luar</span>
                        @endif
                      </p>
                    </div>

                    <div class="list-extra-content">
                      <div class="list-genres-row">
                        @if(isset($anime['score']) && $anime['score'] !== 'Lokal')
                          <span class="badge-score-pill"><i class="fas fa-star"></i> {{ $anime['score'] }}</span>
                        @else
                          <span class="badge-score-pill"><i class="fas fa-folder"></i> Penyimpanan Lokal</span>
                        @endif

                        @foreach($anime['genres'] ?? [] as $g)
                          <span class="genre-chip-mini">{{ $g }}</span>
                        @endforeach
                      </div>

                      <p class="list-synopsis">
                        {{ !empty($anime['synopsis']) ? Str::limit($anime['synopsis'], 140, '...') : 'Silakan klik tombol detail untuk membaca ringkasan sinopsis anime ini.' }}
                      </p>
                    </div>
                  </div>

                  <a href="/anime/{{ $anime['slug'] }}" class="btn-detail-link" onclick="return handleAnimeClick(event, '{{ $anime['slug'] }}', {{ $isAdultAnime ? 'true' : 'false' }});">Lihat Detail →</a>
                </div>
              @empty
                <div style="text-align: center; color: #ccc; margin: 50px 0; grid-column: 1 / -1;">
                  <h3>Data anime tidak ditemukan.</h3>
                  <p><a href="{{ url('/') }}" style="color: #ffa200;">← Kembali ke Katalog Utama</a></p>
                </div>
              @endforelse
            </div>

            <!-- ELEMEN ANIMASI COUNTDOWN TIMER DI KURSOR -->
            <div id="cursor-countdown-badge">
              <i class="fas fa-spinner fa-spin"></i> Preview <span id="countdown-number">3</span>s
            </div>

            <!-- SINGLE GLOBAL FLOATING TOOLTIP -->
            <div id="global-hover-card">
              <div class="hover-video-container" id="global-hover-video-box"></div>
              <div class="hover-preview-body">
                <h4 class="hover-preview-title" id="global-hover-title">Title</h4>
                <div class="hover-preview-meta">
                  <span style="color:#ffa200; font-weight:bold;"><i class="fas fa-star"></i> <span id="global-hover-score">N/A</span></span>
                  <span>•</span>
                  <span id="global-hover-genres">Action</span>
                </div>
                <p class="hover-preview-synopsis" id="global-hover-synopsis">Synopsis...</p>
                <a href="#" class="btn-hover-watch" id="global-hover-link"><i class="fas fa-play"></i> Tonton Sekarang</a>
              </div>
            </div>
          </section>
        </div>
      </div>
    </main>

    <!-- POPUP WARNING AGE RESTRICTION -->
    <div id="age-warning-popup" class="popup-modal">
      <div class="popup-modal-content" style="max-width: 480px; text-align: center;">
        <button type="button" class="popup-modal-close" id="age-popup-close">&times;</button>
        <i class="fas fa-exclamation-triangle" style="font-size: 50px; color: #ff4d4d; margin-bottom: 15px;"></i>
        <h3 style="color:#ff4d4d; margin-bottom: 12px; font-family:'Play'; font-size:22px;">Peringatan Batasan Usia (18+)</h3>
        <p style="font-size:13.5px; color:#ccc; line-height:1.6; margin-bottom:22px;">
          Anime ini mengandung konten bertema dewasa/18+. Apakah kamu sudah berusia 18 tahun atau lebih untuk melanjutkan?
        </p>

        <div style="display: flex; gap: 12px; justify-content: center;">
          <button type="button" id="btn-confirm-age" style="background: #28a745; color: #fff; border: none; padding: 11px 22px; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 13.5px;">
            <i class="fas fa-check"></i> Ya, Saya 18+
          </button>
          <button type="button" id="btn-deny-age" style="background: #252529; color: #aaa; border: 1px solid #444; padding: 11px 22px; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 13.5px;">
            Batal
          </button>
        </div>
      </div>
    </div>

    <!-- POPUP SCRAPER MEDIA LOKAL HP -->
    <div id="scanned-media-popup" class="popup-modal">
      <div class="popup-modal-content">
        <button type="button" class="popup-modal-close" id="scanned-popup-close">&times;</button>
        <h3 style="color:#ffa200; margin-bottom: 15px; font-family:'Play'; font-size:20px; text-align:center;">
          <i class="fas fa-file-video"></i> Hasil Scan Video Anime di Perangkat Kamu
        </h3>
        <p style="font-size:12.5px; color:#aaa; text-align:center; margin-bottom:20px;" id="scan-status-text">
          Pilih folder koleksi/download di memori HP kamu.
        </p>
        <div id="scanned-items-container" class="anime-list" style="grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));"></div>
      </div>
    </div>

    <!-- POPUP PENGATURAN SERVER HDD RUMAH -->
    <div id="server-popup-container" class="popup-modal">
      <div class="popup-modal-content" style="max-width: 500px;">
        <button type="button" class="popup-modal-close" id="server-popup-close">&times;</button>
        <h3 style="color:#ffa200; margin-bottom: 15px; font-family:'Play'; font-size:20px; text-align:center;">
          <i class="fas fa-network-wired"></i> Pengaturan Server HDD Rumah
        </h3>
        <p style="font-size:13px; color:#aaa; line-height:1.5; margin-bottom:15px; text-align:center;">
          Aktifkan mode ini jika kamu berada di rumah dan ingin streaming koleksi video anime dari HDD PC/Laptop utama kamu.
        </p>

        <div style="margin-bottom: 15px;">
          <label style="display: block; font-size: 13px; color: #ddd; font-weight: bold; margin-bottom: 6px;">IP Server / PC Rumah:</label>
          <input type="text" id="server-ip-input" placeholder="Contoh: 192.168.1.3:8000" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ffa200; background: #222; color: #fff; font-size: 14px;" />
        </div>

        <div style="display: flex; gap: 10px; justify-content: center;">
          <button type="button" id="btn-save-server" style="background: #28a745; color: #fff; border: none; padding: 10px 18px; border-radius: 8px; font-weight: bold; cursor: pointer;">
            <i class="fas fa-plug"></i> Hubungkan Server
          </button>
          <button type="button" id="btn-disconnect-server" style="background: #ff4d4d; color: #fff; border: none; padding: 10px 18px; border-radius: 8px; font-weight: bold; cursor: pointer;">
            <i class="fas fa-power-off"></i> Mode HP Tamu (Off)
          </button>
        </div>
      </div>
    </div>

    <!-- POPUP FILTER GENRE -->
    <div id="genre-popup-container" class="popup-modal">
      <div class="popup-modal-content">
        <button type="button" class="popup-modal-close" id="genre-popup-close">&times;</button>
        <h3 style="color:#ffa200; margin-bottom: 15px; font-family:'Play'; font-size:20px; text-align:center;"><i class="fas fa-tags"></i> Kategori Genre Anime</h3>
        <div class="genre-list">
          <a href="{{ url('/') }}" class="genre-btn {{ empty($selectedGenre) ? 'selected' : '' }}">Semua Genre</a>
          @forelse($allGenres ?? [] as $genre)
            <a href="{{ url('/') }}?genre={{ urlencode($genre) }}"
               class="genre-btn {{ ($selectedGenre ?? '') === $genre ? 'selected' : '' }}">
              {{ $genre }}
            </a>
          @empty
            <p style="color:#888">Data genre tidak ditemukan.</p>
          @endforelse
        </div>
      </div>
    </div>

    <!-- POPUP MY LIST -->
    <div id="mylist-popup-container" class="popup-modal">
      <div class="popup-modal-content">
        <button type="button" class="popup-modal-close" id="mylist-popup-close">&times;</button>
        <h3 style="color:#ffa200; margin-bottom: 20px; font-family:'Play'; font-size:20px; text-align:center;">
          <i class="fas fa-bookmark"></i> Daftar Anime Favorit Saya (My List)
        </h3>
        <div id="mylist-items-wrapper" class="anime-list" style="grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));">
        </div>
      </div>
    </div>

    <footer class="footer">
      <div class="footer-section">
        <div class="footer-item">
          <h3><i class="fas fa-film"></i> AnimeThisWay</h3>
          <p>Portal katalog informasi anime interaktif berbasis web yang terintegrasi dengan AniList GraphQL API dan pemutar berkas media lokal.</p>
        </div>
        <div class="footer-item">
          <h3><i class="fas fa-compass"></i> Navigasi Utama</h3>
          <p><a href="{{ url('/') }}">Katalog Utama</a></p>
          <p><a href="#" onclick="document.getElementById('genre-popup-btn').click(); return false;">Kategori Genre</a></p>
          <p><a href="{{ url('/') }}?local_only=1">Koleksi Lokal Server</a></p>
        </div>
        <div class="footer-item">
          <h3><i class="fas fa-globe"></i> Informasi Pengembang</h3>
          <p><a href="https://www.instagram.com/ransyah_32/" target="_blank"><i class="fab fa-instagram"></i> Instagram (@ransyah_32)</a></p>
          <p><i class="fas fa-code"></i> Dikelola dengan Laravel & AniList API Service</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>© 2026 AnimeThisWay. Hak Cipta Dilindungi.</p>
      </div>
    </footer>

    <button id="scrollToTopBtn" title="Kembali ke atas">▲</button>

    <script>
        let pendingAdultSlug = null;
        let countdownInterval = null;
        let currentCountdownVal = 3;

        // REGISTRASI SERVICE WORKER UNTUK OFFLINE PWA
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('Offline Mode Aktif: SW Registered'))
                    .catch(err => console.log('SW Gagal:', err));
            });
        }

        // SMART INDEXER KELOMPOKIN FILE LOKAL
        function organizeAnimeFiles(foundVideos) {
            let library = {};
            foundVideos.forEach(video => {
                let groupTitle = video.cleanTitle.split(' ')[0]; 
                if (!library[groupTitle]) library[groupTitle] = [];
                library[groupTitle].push(video);
            });
            return library;
        }

        // DATABASE LOKAL (LOCALFORAGE)
        function loadLibraryFromDB() {
            if (typeof localforage !== 'undefined') {
                localforage.getItem('anime_library_data').then((data) => {
                    if (data && data.length > 0) {
                        const statusText = document.getElementById('scan-status-text');
                        if (statusText) statusText.innerText = `Memuat ${data.length} anime tersimpan dari memori HP...`;
                        renderLibrary(data);
                    }
                });
            }
        }

        function renderLibrary(data) {
            const container = document.getElementById('scanned-items-container');
            if (!container || !data) return;
            container.innerHTML = data.map((item, idx) => `
                <div class="anime-item" id="scanned-card-${idx}">
                    <div class="anime-image-link">
                        <img id="scanned-img-${idx}" src="https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png">
                    </div>
                    <div class="anime-details">
                        <h3 class="anime-title" id="scanned-title-${idx}">${item.cleanTitle}</h3>
                        <p style="font-size:10px; color:#28a745; margin-top:4px;"><i class="fas fa-check-circle"></i> Berkas Lokal</p>
                    </div>
                </div>
            `).join('');
        }

        // SCRIPT NOTICE TEXT ROTATE AUTOMATIS (10 DETIK)
        const noticeMessages = [
            `<i class="fas fa-info-circle" style="color:#ffa200;"></i> <strong>Informasi Sistem:</strong> Klik ikon bookmark <i class="fas fa-bookmark" style="color:#ffa200"></i> pada poster anime untuk menyimpannya ke daftar tontonan favorit kamu (My List).`,
            `<i class="fas fa-search" style="color:#ffa200;"></i> <strong>Pencarian Praktis:</strong> Tekan ikon <i class="fas fa-search" style="color:#ffa200"></i> di navbar untuk mencari judul anime kesukaanmu secara instan!`,
            `<i class="fas fa-folder-plus" style="color:#ffa200;"></i> <strong>Fitur Lokal:</strong> Klik <strong style="color:#ffa200;"><i class="fas fa-folder-plus"></i> Scan Folder HP</strong> di navbar untuk mendeteksi koleksi video anime di memori HP kamu sendiri.`,
            `<i class="fas fa-server" style="color:#28a745;"></i> <strong>Server Rumah:</strong> Klik <strong style="color:#28a745;"><i class="fas fa-server"></i> Server Rumah</strong> di navbar untuk menghubungkan HP kamu ke koleksi HDD PC/Laptop di rumah.`,
            `<i class="fas fa-play-circle" style="color:#ffa200;"></i> <strong>Fitur Keren:</strong> Tunjuk kursor kamu ke poster anime, tunggu <strong>3 detik countdown</strong> di kursor untuk memutar Trailer!`,
            `<i class="fas fa-shield-alt" style="color:#ff4d4d;"></i> <strong>Kontrol Usia:</strong> Gunakan toggle <strong style="color:#ff4d4d;">Sensor 18+</strong> di navbar jika ingin mengaktifkan atau mematikan filter blur konten dewasa.`
        ];

        let currentNoticeIndex = 0;

        function initAutoRotateNotice() {
            const noticeEl = document.getElementById('notice-dynamic-text');
            if (!noticeEl) return;

            noticeEl.innerHTML = noticeMessages[0];

            setInterval(() => {
                noticeEl.classList.add('fade-out');
                setTimeout(() => {
                    currentNoticeIndex = (currentNoticeIndex + 1) % noticeMessages.length;
                    noticeEl.innerHTML = noticeMessages[currentNoticeIndex];
                    noticeEl.classList.remove('fade-out');
                }, 500);
            }, 10000);
        }

        // SCRIPT CURSOR FLOATING TOOLTIP + COUNTDOWN BADGE ANIMATION (3..2..1)
        function initHoverTrailerPreview() {
            if (window.innerWidth <= 768) return;

            const globalCard     = document.getElementById('global-hover-card');
            const videoBox       = document.getElementById('global-hover-video-box');
            const titleEl        = document.getElementById('global-hover-title');
            const scoreEl        = document.getElementById('global-hover-score');
            const genresEl       = document.getElementById('global-hover-genres');
            const synopsisEl     = document.getElementById('global-hover-synopsis');
            const watchLink      = document.getElementById('global-hover-link');
            const countdownBadge = document.getElementById('cursor-countdown-badge');
            const countdownNumEl = document.getElementById('countdown-number');

            if (!globalCard || !videoBox || !countdownBadge) return;

            document.querySelectorAll('.anime-item').forEach((item) => {
                function updatePositions(e) {
                    let cardWidth = 280;
                    let cardHeight = 280;

                    let x = e.clientX + 15;
                    let y = e.clientY + 15;

                    countdownBadge.style.transform = `translate(${x}px, ${y}px)`;

                    if (x + cardWidth > window.innerWidth - 10) {
                        x = e.clientX - cardWidth - 15;
                    }
                    if (y + cardHeight > window.innerHeight - 10) {
                        y = e.clientY - cardHeight - 15;
                    }

                    globalCard.style.transform = `translate(${x}px, ${y}px)`;
                }

                item.addEventListener('mousemove', (e) => {
                    updatePositions(e);
                });

                item.addEventListener('mouseenter', (e) => {
                    updatePositions(e);

                    const slug      = item.getAttribute('data-slug');
                    const title     = item.getAttribute('data-title');
                    const image     = item.getAttribute('data-image');
                    const score     = item.getAttribute('data-score');
                    const genres    = item.getAttribute('data-genres');
                    const synopsis  = item.getAttribute('data-synopsis');
                    let trailerId   = item.getAttribute('data-trailer');

                    clearInterval(countdownInterval);
                    currentCountdownVal = 3;
                    countdownNumEl.innerText = currentCountdownVal;
                    countdownBadge.classList.add('show');

                    countdownInterval = setInterval(() => {
                        currentCountdownVal--;
                        if (currentCountdownVal > 0) {
                            countdownNumEl.innerText = currentCountdownVal;
                        } else {
                            clearInterval(countdownInterval);
                            countdownBadge.classList.remove('show');

                            titleEl.innerText    = title;
                            scoreEl.innerText    = score;
                            genresEl.innerText   = genres || 'Action';
                            synopsisEl.innerText = synopsis;
                            watchLink.href       = `/anime/${slug}`;

                            globalCard.classList.add('show');

                            if ((!trailerId || trailerId === 'null') && title) {
                                const searchQuery = encodeURIComponent(title + " official trailer");
                                videoBox.innerHTML = `
                                    <iframe src="https://www.youtube-nocookie.com/embed?listType=search&list=${searchQuery}&autoplay=1&mute=1&controls=0&modestbranding=1" 
                                            allow="autoplay; encrypted-media" 
                                            title="Trailer Search"></iframe>
                                `;
                            } else if (trailerId && trailerId !== 'null') {
                                videoBox.innerHTML = `
                                    <iframe src="https://www.youtube-nocookie.com/embed/${trailerId}?autoplay=1&mute=1&controls=0&loop=1&playlist=${trailerId}&modestbranding=1" 
                                            allow="autoplay; encrypted-media" 
                                            title="Trailer"></iframe>
                                `;
                            } else {
                                videoBox.innerHTML = `
                                    <div class="hover-fallback-banner" style="background-image: url('${image}');"></div>
                                `;
                            }
                        }
                    }, 1000);
                });

                item.addEventListener('mouseleave', () => {
                    clearInterval(countdownInterval);
                    countdownBadge.classList.remove('show');
                    globalCard.classList.remove('show');
                    
                    setTimeout(() => {
                        if (!globalCard.classList.contains('show')) {
                            videoBox.innerHTML = '';
                        }
                    }, 150);
                });
            });
        }

        function updateNsfwStateUI() {
            let nsfwEnabled = localStorage.getItem('nsfwEnabled') === 'true';
            let btn = document.getElementById('nsfw-toggle-btn');
            
            if (btn) {
                if (nsfwEnabled) {
                    btn.innerHTML = `<i class="fas fa-eye"></i> Sensor 18+ (OFF)`;
                    btn.style.color = '#28a745';
                    btn.style.borderColor = 'rgba(40,167,69,0.4)';
                } else {
                    btn.innerHTML = `<i class="fas fa-eye-slash"></i> Sensor 18+ (ON)`;
                    btn.style.color = '#ff4d4d';
                    btn.style.borderColor = 'rgba(255,77,77,0.4)';
                }
            }

            document.querySelectorAll('.is-adult-item').forEach(item => {
                let overlay = item.querySelector('.nsfw-overlay-badge');
                if (nsfwEnabled) {
                    item.classList.remove('nsfw-blurred');
                    if (overlay) overlay.style.display = 'none';
                } else {
                    item.classList.add('nsfw-blurred');
                    if (overlay) overlay.style.display = 'flex';
                }
            });
        }

        function handleAnimeClick(e, slug, isAdult) {
            let nsfwEnabled = localStorage.getItem('nsfwEnabled') === 'true';
            
            if (isAdult && !nsfwEnabled) {
                e.preventDefault();
                pendingAdultSlug = slug;
                const agePopup = document.getElementById('age-warning-popup');
                if (agePopup) agePopup.classList.add('visible');
                return false;
            }
            return true;
        }

        // CAROUSEL BANNER LOGIC
        let currentSlide = 0;
        const slides = document.querySelectorAll('.hero-slide-item');
        const dots = document.querySelectorAll('.dot-item');
        let slideInterval;

        function showSlide(index) {
            if (slides.length === 0) return;
            slides.forEach((s, i) => {
                s.classList.toggle('active', i === index);
                if (dots[i]) dots[i].classList.toggle('active', i === index);
            });
            currentSlide = index;
        }

        function goToSlide(index) {
            showSlide(index);
            resetSlideTimer();
        }

        function nextSlide() {
            if (slides.length === 0) return;
            let next = (currentSlide + 1) % slides.length;
            showSlide(next);
        }

        function resetSlideTimer() {
            clearInterval(slideInterval);
            slideInterval = setInterval(nextSlide, 5000);
        }

        // CLIENT-SIDE LOCAL FOLDER SCANNER + LOCALFORAGE DATABASE
        async function scanUserLocalFolder() {
            const popup = document.getElementById('scanned-media-popup');
            const statusText = document.getElementById('scan-status-text');
            const container = document.getElementById('scanned-items-container');

            if (!('showDirectoryPicker' in window)) {
                alert("Browser kamu belum mendukung File System API. Gunakan Chrome Desktop/Android versi terbaru.");
                return;
            }

            try {
                const dirHandle = await window.showDirectoryPicker();
                popup.classList.add('visible');
                statusText.innerText = "Memindai berkas video di dalam folder...";
                container.innerHTML = `<p style="color:#ffa200; grid-column:1/-1; text-align:center;">Scanning video .mp4 & .mkv...</p>`;

                const foundVideos = [];

                for await (const entry of dirHandle.values()) {
                    if (entry.kind === 'file') {
                        const name = entry.name;
                        if (name.endsWith('.mp4') || name.endsWith('.mkv')) {
                            let cleanTitle = name
                                .replace(/\[.*?\]|\(.*?\)|1080p|720p|480p|x264|x265|\.mp4|\.mkv/gi, '')
                                .replace(/[_.-]/g, ' ')
                                .replace(/\s+/g, ' ')
                                .trim();

                            foundVideos.push({ fileName: name, cleanTitle: cleanTitle });
                        }
                    }
                }

                if (foundVideos.length === 0) {
                    statusText.innerText = "Tidak ada berkas video .mp4 / .mkv di folder yang dipilih.";
                    container.innerHTML = `<p style="color:#888; grid-column:1/-1; text-align:center;">Folder kosong atau tidak berisi file video.</p>`;
                    return;
                }

                statusText.innerText = `Ditemukan ${foundVideos.length} berkas video! Menyimpan ke Database HP...`;

                // SIMPAN KE INDEXEDDB VIA LOCALFORAGE
                if (typeof localforage !== 'undefined') {
                    await localforage.setItem('anime_library_data', foundVideos);
                }

                renderLibrary(foundVideos);

                for (let i = 0; i < foundVideos.length; i++) {
                    const item = foundVideos[i];
                    try {
                        const gqlQuery = `query ($search: String) { Media (search: $search, type: ANIME) { title { romaji english } coverImage { large } } }`;
                        const res = await fetch('https://graphql.anilist.co', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ query: gqlQuery, variables: { search: item.cleanTitle } })
                        });
                        const data = await res.json();

                        if (data?.data?.Media) {
                            const m = data.data.Media;
                            const imgEl = document.getElementById(`scanned-img-${i}`);
                            const titleEl = document.getElementById(`scanned-title-${i}`);
                            if (imgEl) imgEl.src = m.coverImage.large;
                            if (titleEl) titleEl.innerText = m.title.english || m.title.romaji;
                        }
                    } catch (e) {}
                }

                statusText.innerText = `Pemindaian Selesai! Ditemukan ${foundVideos.length} anime lokal di memori HP kamu.`;

            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }

        function checkServerConnection() {
            let serverIp = localStorage.getItem('homeServerIp');
            let localNav = document.getElementById('local-hdd-nav-item');
            let serverBtn = document.getElementById('server-setting-btn');

            if (serverIp) {
                if (localNav) localNav.style.display = 'inline-block';
                if (serverBtn) serverBtn.innerHTML = `<i class="fas fa-wifi" style="color:#28a745;"></i> Terhubung (${serverIp})`;
            } else {
                if (localNav) localNav.style.display = 'none';
                if (serverBtn) serverBtn.innerHTML = `<i class="fas fa-server"></i> Server Rumah`;
            }
        }

        function getMyList() {
            return JSON.parse(localStorage.getItem('myAnimeList') || '[]');
        }

        function saveMyList(list) {
            localStorage.setItem('myAnimeList', JSON.stringify(list));
            updateMyListUI();
        }

        function toggleBookmark(slug, title, image) {
            let list = getMyList();
            let index = list.findIndex(item => item.slug === slug);
            if (index > -1) {
                list.splice(index, 1);
            } else {
                list.push({ slug, title, image });
            }
            saveMyList(list);
        }

        function updateMyListUI() {
            let list = getMyList();
            let countEl = document.getElementById('mylist-count');
            if (countEl) countEl.innerText = list.length;

            document.querySelectorAll('.anime-item').forEach(item => {
                let slug = item.getAttribute('data-slug');
                let btn = item.querySelector('.btn-bookmark');
                if (btn && slug) {
                    let isBookmarked = list.some(i => i.slug === slug);
                    btn.classList.toggle('active', isBookmarked);
                }
            });

            let wrapper = document.getElementById('mylist-items-wrapper');
            if (wrapper) {
                if (list.length === 0) {
                    wrapper.innerHTML = `<p style="color:#888; text-align:center; grid-column:1/-1; padding:30px;">Belum ada anime favorit yang kamu simpan.</p>`;
                } else {
                    wrapper.innerHTML = list.map(item => `
                        <div class="anime-item">
                            <a href="/anime/${item.slug}" class="anime-image-link">
                                <img src="${item.image}">
                            </a>
                            <div class="anime-details">
                                <h3 class="anime-title"><a href="/anime/${item.slug}">${item.title}</a></h3>
                                <button onclick="toggleBookmark('${item.slug}', '', '')" style="background:#ff4d4d; color:#fff; border:none; padding:4px 8px; border-radius:4px; font-size:11px; cursor:pointer; margin-top:5px;"><i class="fas fa-trash"></i> Hapus</button>
                            </div>
                        </div>
                    `).join('');
                }
            }
        }

        document.addEventListener("DOMContentLoaded", () => {
            loadLibraryFromDB();
            updateMyListUI();
            checkServerConnection();
            updateNsfwStateUI();
            resetSlideTimer();
            initHoverTrailerPreview();
            initAutoRotateNotice();

            const splashScreen = document.getElementById('splash-screen');
            if (splashScreen) {
                splashScreen.classList.add('hidden');
                setTimeout(() => { splashScreen.style.display = 'none'; }, 500);
            }

            const searchWrapper = document.getElementById('nav-search-wrapper');
            const searchToggleBtn = document.getElementById('nav-search-toggle-btn');
            const searchInput = document.getElementById('nav-search-input');
            const searchForm = document.getElementById('nav-search-form');

            if (searchToggleBtn && searchWrapper && searchInput) {
                searchToggleBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    if (!searchWrapper.classList.contains('active')) {
                        searchWrapper.classList.add('active');
                        searchInput.focus();
                    } else {
                        if (searchInput.value.trim() !== '') {
                            searchForm.submit();
                        } else {
                            searchWrapper.classList.remove('active');
                        }
                    }
                });

                document.addEventListener('click', (e) => {
                    if (!searchWrapper.contains(e.target) && searchInput.value.trim() === '') {
                        searchWrapper.classList.remove('active');
                    }
                });
            }

            const nsfwToggleBtn = document.getElementById('nsfw-toggle-btn');
            if (nsfwToggleBtn) {
                nsfwToggleBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    let current = localStorage.getItem('nsfwEnabled') === 'true';
                    localStorage.setItem('nsfwEnabled', (!current).toString());
                    updateNsfwStateUI();
                });
            }

            const agePopup = document.getElementById('age-warning-popup');
            const ageClose = document.getElementById('age-popup-close');
            const btnConfirmAge = document.getElementById('btn-confirm-age');
            const btnDenyAge = document.getElementById('btn-deny-age');

            if (btnConfirmAge && agePopup) {
                btnConfirmAge.addEventListener('click', () => {
                    localStorage.setItem('nsfwEnabled', 'true');
                    updateNsfwStateUI();
                    agePopup.classList.remove('visible');
                    if (pendingAdultSlug) {
                        window.location.href = '/anime/' + pendingAdultSlug;
                    }
                });
                btnDenyAge?.addEventListener('click', () => {
                    agePopup.classList.remove('visible');
                    pendingAdultSlug = null;
                });
                ageClose?.addEventListener('click', () => {
                    agePopup.classList.remove('visible');
                    pendingAdultSlug = null;
                });
            }

            const scanBtn = document.getElementById('scan-local-folder-btn');
            const scannedPopup = document.getElementById('scanned-media-popup');
            const scannedClose = document.getElementById('scanned-popup-close');
            if (scanBtn) {
                scanBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    scanUserLocalFolder();
                });
                scannedClose?.addEventListener('click', () => scannedPopup.classList.remove('visible'));
            }

            const hamburgerBtn = document.getElementById('hamburger-btn');
            const navLinksMenu = document.getElementById('nav-links-menu');
            if (hamburgerBtn && navLinksMenu) {
                hamburgerBtn.addEventListener('click', () => {
                    navLinksMenu.classList.toggle('show');
                });
            }

            const serverBtn = document.getElementById('server-setting-btn');
            const serverPopup = document.getElementById('server-popup-container');
            const serverClose = document.getElementById('server-popup-close');
            const btnSaveServer = document.getElementById('btn-save-server');
            const btnDisconnectServer = document.getElementById('btn-disconnect-server');
            const serverIpInput = document.getElementById('server-ip-input');

            if (serverBtn && serverPopup) {
                serverBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    serverIpInput.value = localStorage.getItem('homeServerIp') || '192.168.1.3:8000';
                    serverPopup.classList.add('visible');
                    navLinksMenu?.classList.remove('show');
                });

                serverClose?.addEventListener('click', () => serverPopup.classList.remove('visible'));

                btnSaveServer?.addEventListener('click', () => {
                    let ip = serverIpInput.value.trim();
                    if (ip) {
                        localStorage.setItem('homeServerIp', ip);
                        alert('Server rumah terhubung: ' + ip);
                        checkServerConnection();
                        serverPopup.classList.remove('visible');
                    }
                });

                btnDisconnectServer?.addEventListener('click', () => {
                    localStorage.removeItem('homeServerIp');
                    alert('Mode Tamu Aktif: Terputus dari HDD Server Rumah.');
                    checkServerConnection();
                    serverPopup.classList.remove('visible');
                    window.location.href = "{{ url('/') }}";
                });
            }

            const scrollToTopBtn = document.getElementById('scrollToTopBtn');
            if (scrollToTopBtn) {
                window.addEventListener('scroll', () => {
                    scrollToTopBtn.classList.toggle('visible', window.scrollY > 400);
                });
                scrollToTopBtn.addEventListener('click', () => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }

            const genreBtn = document.getElementById('genre-popup-btn');
            const genrePopup = document.getElementById('genre-popup-container');
            const genreClose = document.getElementById('genre-popup-close');
            if (genreBtn && genrePopup) {
                genreBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    genrePopup.classList.add('visible');
                    navLinksMenu?.classList.remove('show');
                });
                genreClose?.addEventListener('click', () => genrePopup.classList.remove('visible'));
                genrePopup.addEventListener('click', (e) => {
                    if (e.target === genrePopup) genrePopup.classList.remove('visible');
                });
            }

            const mylistBtn = document.getElementById('mylist-btn');
            const mylistPopup = document.getElementById('mylist-popup-container');
            const mylistClose = document.getElementById('mylist-popup-close');
            if (mylistBtn && mylistPopup) {
                mylistBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    updateMyListUI();
                    mylistPopup.classList.add('visible');
                    navLinksMenu?.classList.remove('show');
                });
                mylistClose?.addEventListener('click', () => mylistPopup.classList.remove('visible'));
                mylistPopup.addEventListener('click', (e) => {
                    if (e.target === mylistPopup) mylistPopup.classList.remove('visible');
                });
            }

            const btnGrid = document.getElementById('btn-grid-view');
            const btnList = document.getElementById('btn-list-view');
            const animeContainer = document.getElementById('anime-list-container');

            const savedView = localStorage.getItem('animeViewMode');
            if (savedView === 'list') {
                animeContainer.classList.add('list-mode');
                btnList.classList.add('active');
                btnGrid.classList.remove('active');
            }

            btnGrid?.addEventListener('click', () => {
                animeContainer.classList.remove('list-mode');
                btnGrid.classList.add('active');
                btnList.classList.remove('active');
                localStorage.setItem('animeViewMode', 'grid');
            });

            btnList?.addEventListener('click', () => {
                animeContainer.classList.add('list-mode');
                btnList.classList.add('active');
                btnGrid.classList.remove('active');
                localStorage.setItem('animeViewMode', 'list');
            });
        });
    </script>
  </body>
</html>