<!DOCTYPE html>
<html lang="id">
  <head>
    <link rel="manifest" href="{{ asset('manifest.json') }}" />
    <meta name="theme-color" content="#ffa200" />
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="AnimeThisWay">

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>AnimeThisWay</title>
    <link rel="icon" href="Gambar/Logo-APL-Myanime.png" type="image/x-icon" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- LIBRARY LOCALFORAGE UNTUK DATABASE OFFLINE INDEXEDDB -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/localforage/1.10.0/localforage.min.js"></script>

    <style>
      /* FIX 2: ILANGIN HIGHLIGHT BIRU & OUTLINE PAS DI-TAP DI HP */
      * { 
        margin: 0; padding: 0; box-sizing: border-box; 
        -webkit-tap-highlight-color: transparent !important;
        outline: none !important;
      }
      
      html, body { 
        width: 100%; min-height: 100vh; scroll-behavior: smooth; 
        /* FIX 1: HILANGKAN DOUBLE SCROLLBAR */
        scrollbar-width: none; 
        -ms-overflow-style: none;
      }
      html::-webkit-scrollbar, body::-webkit-scrollbar { display: none; }

      body {
        background-color: #0c0c0e; color: #f0f0f0; font-family: 'Inter', sans-serif;
        overflow-x: hidden;
        background-image: radial-gradient(ellipse 1200px 700px at 50% -10%, rgba(255,162,0,0.08), transparent 60%);
        position: relative; z-index: 1;
        padding-bottom: 0px;
      }
      body.no-scroll { overflow: hidden !important; }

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

      /* NOTIFIKASI TOAST */
      #toast-container {
        position: fixed; bottom: 30px; left: 30px; z-index: 9999999;
        display: flex; flex-direction: column; gap: 10px; pointer-events: none;
      }
      .toast-msg {
        background: rgba(26, 26, 29, 0.95); border: 1px solid #ffa200; color: #fff;
        padding: 12px 20px; border-radius: 10px; font-size: 13px; font-weight: 600;
        box-shadow: 0 8px 25px rgba(0,0,0,0.8), 0 0 15px rgba(255,162,0,0.3);
        display: flex; align-items: center; gap: 10px; backdrop-filter: blur(8px);
        animation: toastIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
      }
      @keyframes toastIn { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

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
        display: none; background: none; border: none; cursor: pointer; padding: 8px;
        width: 40px; height: 40px; position: relative; flex-direction: column;
        align-items: center; justify-content: center; gap: 5px; z-index: 1002;
      }
      .burger-line {
        display: block; width: 22px; height: 2.5px; border-radius: 3px;
        background: #ffa200; transition: transform 0.35s cubic-bezier(.68,-0.55,.27,1.55), opacity 0.25s ease, width 0.3s ease;
      }
      .nav-hamburger.active .burger-line:nth-child(1) { transform: translateY(7.5px) rotate(45deg); }
      .nav-hamburger.active .burger-line:nth-child(2) { opacity: 0; width: 0; }
      .nav-hamburger.active .burger-line:nth-child(3) { transform: translateY(-7.5px) rotate(-45deg); }

      .nav-menu-eyebrow, .mobile-menu-header { display: none; }

      .mobile-bottom-nav { display: none; }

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

      .season-nav { 
        display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; margin-bottom: 25px; 
      }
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
        margin-bottom: 15px; margin-top: 35px; flex-wrap: wrap; gap: 12px; padding-bottom: 8px; border-bottom: 1px solid #222;
      }
      .section-header h2 { color: #ffa200; font-size: 17px; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 10px; font-family: 'Play', sans-serif; }
      .link-view-more {
        color: #ffa200; font-size: 12.5px; text-decoration: none; font-weight: 700; transition: all 0.2s;
        display: inline-flex; align-items: center; gap: 4px;
      }
      .link-view-more:hover { color: #ff8c00; text-decoration: underline; }

      .view-switcher { display: flex; gap: 4px; background: #161618; padding: 4px; border-radius: 8px; border: 1px solid #2a2a2e; }
      .view-btn {
        background: transparent; border: none; color: #888; padding: 6px 12px;
        border-radius: 6px; cursor: pointer; font-size: 12.5px; font-weight: 600; transition: all 0.2s ease;
      }
      .view-btn:hover { color: #fff; }
      .view-btn.active { background: #ffa200; color: #121212; font-weight: 700; }

      .anime-list { 
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 16px; 
      }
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

      .airing-schedule-tag {
        position: absolute; bottom: 6px; left: 6px; right: 6px;
        background: rgba(18, 18, 20, 0.88); border: 1px solid rgba(255, 162, 0, 0.6);
        color: #ffa200; font-size: 9.5px; font-weight: 800; border-radius: 6px;
        padding: 3px 6px; backdrop-filter: blur(4px); text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
      }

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

      /* FIX 3 & 4: NATIVE BOTTOM SHEET MODAL (BISA SWIPE NAIK-TURUN DI HP) */
      .popup-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.8); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center; padding: 20px; }
      .popup-modal.visible { display: flex; }
      .popup-modal-content { background-color: #1a1a1d; padding: 25px; border-radius: 16px; width: 100%; max-width: 850px; max-height: 85vh; overflow-y: auto; border: 1px solid rgba(255, 162, 0, 0.3); position: relative; box-shadow: 0 10px 40px rgba(0,0,0,0.8); }
      .popup-modal-close { position: absolute; top: 15px; right: 18px; background: none; border: none; color: #aaa; font-size: 26px; cursor: pointer; }

      .genre-list { display: flex; flex-wrap: wrap; gap: 8px; padding: 10px 0; justify-content: center; }
      .genre-btn { padding: 8px 16px; background: #26262a; border: 1px solid #333; border-radius: 25px; color: #ddd; cursor: pointer; font-weight: 600; font-size: 12.5px; text-decoration: none; transition: all 0.2s; }
      .genre-btn:hover, .genre-btn.selected { background: #ffa200; color: #121212; border-color: #ffa200; font-weight: 700; }

      .pagination-container { margin: 35px 0 20px; display: flex; justify-content: center; gap: 12px; }
      .pagination-btn { padding: 10px 22px; background: #ffa200; color: #121212; font-weight: 700; text-decoration: none; border-radius: 8px; transition: all 0.2s; font-size: 13px; box-shadow: 0 4px 15px rgba(255,162,0,0.2); }
      .pagination-btn:hover { background: #ff8c00; transform: translateY(-2px); }

      .footer { background-color: #111113; color: #aaa; padding: 40px 0 25px; font-size: 13.5px; margin-top: 40px; border-top: 1px solid #222; }
      .footer-section { display: flex; justify-content: space-between; flex-wrap: wrap; max-width: 1200px; margin: 0 auto; padding: 0 20px; gap: 30px; }
      .footer-item { flex: 1; min-width: 220px; text-align: left; }
      .footer-item h3 { color: #ffa200; font-size: 16px; margin-bottom: 14px; font-family: 'Play', sans-serif; display: flex; align-items: center; gap: 8px; }
      .footer-item p { color: #999; line-height: 1.6; font-size: 13px; margin-bottom: 8px; }
      .footer-item a { color: #ccc; text-decoration: none; }
      .footer-bottom { text-align: center; margin-top: 30px; padding-top: 15px; border-top: 1px solid #1a1a1d; color: #666; font-size: 12.5px; }

      #scrollToTopBtn { position: fixed; bottom: 75px; right: 20px; z-index: 1050; width: 44px; height: 44px; border-radius: 50%; background-color: #ffa200; color: #121212; border: none; font-size: 18px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; opacity: 0; transform: translateY(100px); transition: all 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.4); }
      #scrollToTopBtn.visible { opacity: 1; transform: translateY(0); }

      /* STYLING KHUSUS TAMPILAN MOBILE (HP) < 768px */
      @media (max-width: 768px) {
        body { padding-bottom: 65px; }
        #scrollToTopBtn { bottom: 75px; }

        .nav-hamburger { display: flex; }
        .nav-hamburger.active { display: none !important; }

        .nav-menu-eyebrow {
          display: block !important;
          font-size: 10.5px; font-weight: 800; letter-spacing: 1.5px; color: #ffa200;
          text-transform: uppercase; margin: 18px 4px 8px; opacity: 0.9;
        }

        .mobile-hide-drawer-item { display: none !important; }

        .mobile-menu-header {
          display: flex !important; align-items: center; justify-content: space-between;
          padding: 20px 4px 18px; position: sticky; top: 0;
          background: #0c0c0f; margin-bottom: 6px; z-index: 2;
        }
        .mobile-menu-header .mmh-title {
          font-family: 'Play', sans-serif; color: #ffa200; font-size: 18px; font-weight: 700;
          display: flex; align-items: center; gap: 8px;
        }
        .mobile-menu-close {
          background: rgba(255,162,0,0.15); border: 1px solid rgba(255,162,0,0.4); color: #ffa200;
          width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
          font-size: 16px; cursor: pointer;
        }

        .nav-links {
          position: fixed; inset: 0; width: 100%; height: 100dvh;
          background: rgba(12, 12, 15, 0.97) !important;
          backdrop-filter: blur(25px) !important; -webkit-backdrop-filter: blur(25px) !important;
          flex-direction: column; align-items: stretch; justify-content: flex-start;
          gap: 0; padding: 0 18px 30px;
          transform: translateX(100%);
          transition: transform 0.35s cubic-bezier(.16,1,.3,1);
          overflow-y: auto; z-index: 9999;
          scrollbar-width: none;
        }
        .nav-links.show { transform: translateX(0); }

        .abt .nav-links a.nav-menu-item,
        .abt .nav-links .nav-menu-item {
          display: flex !important; align-items: center; width: 100%;
          padding: 12px 14px; border-radius: 12px; margin-bottom: 8px;
          background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08);
          color: #e8e8e8 !important; font-size: 14px; font-weight: 600;
        }
        .abt .nav-links a.nav-menu-item.active {
          background: rgba(255,162,0,0.15) !important; border-color: rgba(255,162,0,0.5) !important; color: #ffa200 !important;
        }

        .hero-slider-fullwidth { height: 230px; margin-top: 48px; }
        .hero-slide-container { padding: 0 15px 15px; }
        .hero-slide-synopsis { display: none; }
        .hero-slider-dots { right: 15px; bottom: 12px; }
        #global-hover-card, #cursor-countdown-badge { display: none !important; }

        .season-nav { 
          display: flex; flex-wrap: nowrap !important; justify-content: flex-start; 
          overflow-x: auto; padding-bottom: 10px; margin-bottom: 15px;
          -webkit-overflow-scrolling: touch; scrollbar-width: none;
        }
        .season-nav::-webkit-scrollbar { display: none; }
        .season-tab { flex: 0 0 auto; }

        .anime-list:not(.list-mode) { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .anime-list.list-mode .btn-detail-link { display: none !important; }

        .mobile-bottom-nav {
          display: flex !important;
          position: fixed; bottom: 0; left: 0; right: 0; height: 60px;
          background: rgba(18, 18, 20, 0.96); backdrop-filter: blur(12px);
          border-top: 1px solid rgba(255, 162, 0, 0.25); z-index: 1000;
          justify-content: space-around; align-items: center; padding: 0 5px;
        }
        .mobile-bottom-nav a {
          display: flex; flex-direction: column; align-items: center; justify-content: center;
          color: #aaa; text-decoration: none; font-size: 10.5px; font-weight: 600; gap: 3px; flex: 1; transition: all 0.2s ease;
        }
        .mobile-bottom-nav a i { font-size: 17px; }
        .mobile-bottom-nav a.active, .mobile-bottom-nav a:active { color: #ffa200; }

        /* FIX 3 & 4: DESAIN SWIPEABLE BOTTOM SHEET KHUSUS MOBILE */
        .popup-modal {
          align-items: flex-end !important;
          padding: 0 !important;
        }
        .popup-modal-content {
          border-bottom-left-radius: 0 !important;
          border-bottom-right-radius: 0 !important;
          border-top-left-radius: 24px !important;
          border-top-right-radius: 24px !important;
          max-height: 80vh !important;
          padding: 15px 20px 30px !important;
          transform: translateY(100%);
          transition: transform 0.35s cubic-bezier(0.1, 1, 0.1, 1) !important;
          border: 1px solid rgba(255, 162, 0, 0.4) !important;
          border-bottom: none !important;
        }
        .popup-modal.visible .popup-modal-content {
          transform: translateY(0);
        }
        /* SWIPE HANDLE (GARIS DI ATAS BOTTOM SHEET) */
        .sheet-drag-handle {
          width: 40px; height: 5px; background: rgba(255,255,255,0.3);
          border-radius: 10px; margin: 0 auto 15px; display: block;
        }
      }
    </style>
  </head>
  <body>
    <!-- CONTAINER TOAST NOTIFIKASI -->
    <div id="toast-container"></div>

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

    <!-- NAVBAR UTAMA -->
    <nav class="abt">
      <a href="{{ url('/') }}" class="nav-brand-animated">
        @foreach(str_split('AnimeThisWay') as $char)
          <span>{{ $char }}</span>
        @endforeach
      </a>

      <!-- SEARCH BAR UTAMA PADA NAVBAR -->
      <div class="nav-search-container" id="nav-search-wrapper" style="margin-left: auto; margin-right: 10px;">
        <i class="fas fa-search nav-search-icon-inside"></i>
        <form action="{{ url('/') }}" method="GET" id="nav-search-form">
          <input type="text" name="search" id="nav-search-input" class="nav-search-input" placeholder="Cari anime..." value="{{ $search ?? '' }}" />
        </form>
        <button type="button" class="nav-search-btn" id="nav-search-toggle-btn" title="Cari Anime">
          <i class="fas fa-search"></i>
        </button>
      </div>

      <button type="button" class="nav-hamburger" id="hamburger-btn" aria-label="Buka menu">
        <span class="burger-line"></span>
        <span class="burger-line"></span>
        <span class="burger-line"></span>
      </button>

      <!-- SLIDE DRAWER MENU SIDE-SHEET -->
      <div class="nav-links" id="nav-links-menu">

        <!-- HEADER MENU HP -->
        <div class="mobile-menu-header">
          <span class="mmh-title"><i class="fas fa-fire"></i> Menu Utama</span>
          <button type="button" class="mobile-menu-close" id="mobile-menu-close-btn" aria-label="Tutup menu">
            <i class="fas fa-times"></i>
          </button>
        </div>

        <div class="nav-menu-eyebrow">Jelajah & Kategori</div>

        <a href="{{ url('/') }}" class="nav-menu-item mobile-hide-drawer-item {{ request()->is('/') && !request('local_only') && empty($selectedSeason) && !request('browse_all') ? 'active' : '' }}">
          <i class="fas fa-house" style="margin-right:10px;"></i> Beranda
        </a>
        <a href="#" id="genre-popup-btn" class="nav-menu-item">
          <i class="fas fa-tags" style="margin-right:10px;"></i> Kategori Genre Anime
        </a>

        <div class="nav-menu-eyebrow mobile-hide-drawer-item">Koleksi Saya</div>

        <a href="#" id="mylist-btn" class="nav-menu-item mobile-hide-drawer-item" style="color:#ffa200;">
          <i class="fas fa-bookmark" style="color:#ffa200; margin-right:10px;"></i> My List (<span id="mylist-count">0</span>)
        </a>

        <div class="nav-menu-eyebrow mobile-hide-drawer-item">Pemutar & Akses</div>

        <a href="#" id="drawer-local-player-btn" class="nav-menu-item mobile-hide-drawer-item" style="color:#ffa200;">
          <i class="fas fa-folder-plus" style="color:#ffa200; margin-right:10px;"></i> Pemutar Media HP
        </a>

        <div class="nav-menu-eyebrow">Pengaturan & Fitur</div>

        <a href="#" id="audio-toggle-btn" class="nav-menu-item" style="color:#ffa200;">
          <i class="fas fa-volume-up" style="color:#ffa200; margin-right:10px;"></i> Suara Trailer (<span id="audio-state-label">ON</span>)
        </a>
        <a href="#" id="nsfw-toggle-btn" class="nav-menu-item" style="color:#ff4d4d;">
          <i class="fas fa-eye-slash" style="color:#ff4d4d; margin-right:10px;"></i> Sensor 18+ (<span id="nsfw-state-label">ON</span>)
        </a>

        <div class="nav-menu-eyebrow">Informasi Web</div>

        <a href="{{ route('about') }}" class="nav-menu-item {{ request()->routeIs('about') ? 'active' : '' }}">
          <i class="fas fa-circle-info" style="margin-right:10px;"></i> Tentang Kami
        </a>

      </div>
    </nav>

    <!-- FULL WIDTH HERO BANNER -->
    @if(!empty($bannerList) && empty($search) && !request('local_only') && !request('browse_all'))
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
      <div class="container" style="margin-top: {{ empty($bannerList) || !empty($search) || request('local_only') || request('browse_all') ? '80px' : '0px' }};">
        @php
          $currentYear = date('Y');
          $isFullCatalogMode = request('browse_all') || !empty($search) || !empty($selectedGenre) || !empty($selectedSeason) || request('local_only');
        @endphp

        <!-- TAB DOKUMENTASI MUSIM (Horizontal Scroll di HP) -->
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

            @if(!$isFullCatalogMode)
              <!-- TAMPILAN BERANDA UTAMA -->

              <!-- SEKSI 1: ANIME POPULER MINGGU INI -->
              <div class="section-header">
  <h2><i class="fas fa-fire"></i> Populer Minggu Ini</h2>
  <a href="{{ url('/') }}?browse_all=1&sort=POPULARITY" class="link-view-more">Lihat Semua <i class="fas fa-chevron-right"></i></a>
</div>
              <div class="anime-list">
                @foreach($popularList ?? [] as $anime)
                  @php
                    $isAdultAnime = $anime['is_adult'] ?? false;
                    $trailerId    = $anime['trailer_id'] ?? null;
                    $genresStr    = implode(', ', array_slice($anime['genres'] ?? [], 0, 2));
                    $synopsisStr  = Str::limit($anime['synopsis'] ?? '', 100);
                    $airingInfo   = $anime['next_airing_episode'] ?? null;
                  @endphp
                  <div class="anime-item {{ $isAdultAnime ? 'is-adult-item' : '' }}" data-slug="{{ $anime['slug'] }}" data-title="{{ $anime['title'] }}" data-image="{{ $anime['image'] }}" data-score="{{ $anime['score'] }}" data-genres="{{ $genresStr }}" data-synopsis="{{ $synopsisStr }}" data-trailer="{{ $trailerId }}">
                    <button type="button" class="btn-bookmark" onclick="toggleBookmark('{{ $anime['slug'] }}', '{{ addslashes($anime['title']) }}', '{{ $anime['image'] }}')"><i class="fas fa-bookmark"></i></button>
                    <a href="/anime/{{ $anime['slug'] }}" class="anime-image-link" onclick="return handleAnimeClick(event, '{{ $anime['slug'] }}', {{ $isAdultAnime ? 'true' : 'false' }});">
                      <img src="{{ $anime['image'] }}" alt="{{ $anime['title'] }}" onerror="this.onerror=null;this.src='https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png';">
                      @if(!empty($airingInfo)) <div class="airing-schedule-tag"><i class="fas fa-clock"></i> Eps {{ $airingInfo['episode'] }} Rilis: {{ $airingInfo['time'] }}</div> @endif
                      @if($isAdultAnime) <div class="nsfw-overlay-badge"><i class="fas fa-exclamation-triangle"></i><span>18+ Dewasa</span></div> @endif
                    </a>
                    <div class="anime-details">
                      <h3 class="anime-title"><a href="/anime/{{ $anime['slug'] }}">{{ $anime['title'] }}</a></h3>
                      <div class="anime-meta-info"><p><i class="fas fa-play"></i> @if($anime['has_local_video']) <span style="color: #28a745; font-weight: bold;"> Tersedia ({{ $anime['total_episodes'] }} Eps)</span> @else <span style="color: #888;"> Katalog Luar</span> @endif</p></div>
                    </div>
                  </div>
                @endforeach
              </div>

              <!-- SEKSI 2: TERSEDIA DITONTON DI SERVER (ANIME DARI HDD UTAMA LU) -->
              <div class="section-header" style="margin-top: 35px;">
  <h2><i class="fas fa-play-circle" style="color:#28a745;"></i> Tersedia Ditonton di Server</h2>
  <a href="{{ url('/') }}?local_only=1" class="link-view-more">Lihat Semua <i class="fas fa-chevron-right"></i></a>
</div>
              <div class="anime-list">
                @forelse($localServerList ?? [] as $anime)
                  @php
                    $isAdultAnime = $anime['is_adult'] ?? false;
                    $trailerId    = $anime['trailer_id'] ?? null;
                    $genresStr    = implode(', ', array_slice($anime['genres'] ?? [], 0, 2));
                    $synopsisStr  = Str::limit($anime['synopsis'] ?? '', 100);
                  @endphp
                  <div class="anime-item {{ $isAdultAnime ? 'is-adult-item' : '' }}" data-slug="{{ $anime['slug'] }}" data-title="{{ $anime['title'] }}" data-image="{{ $anime['image'] }}" data-score="{{ $anime['score'] }}" data-genres="{{ $genresStr }}" data-synopsis="{{ $synopsisStr }}" data-trailer="{{ $trailerId }}">
                    <button type="button" class="btn-bookmark" onclick="toggleBookmark('{{ $anime['slug'] }}', '{{ addslashes($anime['title']) }}', '{{ $anime['image'] }}')"><i class="fas fa-bookmark"></i></button>
                    <a href="/anime/{{ $anime['slug'] }}" class="anime-image-link" onclick="return handleAnimeClick(event, '{{ $anime['slug'] }}', {{ $isAdultAnime ? 'true' : 'false' }});">
                      <img src="{{ $anime['image'] }}" alt="{{ $anime['title'] }}" onerror="this.onerror=null;this.src='https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png';">
                    </a>
                    <div class="anime-details">
                      <h3 class="anime-title"><a href="/anime/{{ $anime['slug'] }}">{{ $anime['title'] }}</a></h3>
                      <div class="anime-meta-info"><p><i class="fas fa-play"></i> <span style="color: #28a745; font-weight: bold;"> Tersedia ({{ $anime['total_episodes'] }} Eps)</span></p></div>
                    </div>
                  </div>
                @empty
                  <p style="color:#888; grid-column:1/-1; text-align:center; padding:15px;">Belum ada koleksi video anime di folder server HDD.</p>
                @endforelse
              </div>

              <!-- SEKSI 3: UPDATE RILIS TERBARU -->
              <div class="section-header" style="margin-top: 35px;">
  <h2><i class="fas fa-clock"></i> Update Rilis Terbaru</h2>
  <a href="{{ url('/') }}?browse_all=1&sort=UPDATED&status=RELEASING" class="link-view-more">Lihat Semua <i class="fas fa-chevron-right"></i></a>
</div>
              <div class="anime-list">
                @foreach($latestList ?? [] as $anime)
                  @php
                    $isAdultAnime = $anime['is_adult'] ?? false;
                    $trailerId    = $anime['trailer_id'] ?? null;
                    $genresStr    = implode(', ', array_slice($anime['genres'] ?? [], 0, 2));
                    $synopsisStr  = Str::limit($anime['synopsis'] ?? '', 100);
                    $airingInfo   = $anime['next_airing_episode'] ?? null;
                  @endphp
                  <div class="anime-item {{ $isAdultAnime ? 'is-adult-item' : '' }}" data-slug="{{ $anime['slug'] }}" data-title="{{ $anime['title'] }}" data-image="{{ $anime['image'] }}" data-score="{{ $anime['score'] }}" data-genres="{{ $genresStr }}" data-synopsis="{{ $synopsisStr }}" data-trailer="{{ $trailerId }}">
                    <button type="button" class="btn-bookmark" onclick="toggleBookmark('{{ $anime['slug'] }}', '{{ addslashes($anime['title']) }}', '{{ $anime['image'] }}')"><i class="fas fa-bookmark"></i></button>
                    <a href="/anime/{{ $anime['slug'] }}" class="anime-image-link" onclick="return handleAnimeClick(event, '{{ $anime['slug'] }}', {{ $isAdultAnime ? 'true' : 'false' }});">
                      <img src="{{ $anime['image'] }}" alt="{{ $anime['title'] }}" onerror="this.onerror=null;this.src='https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png';">
                      @if(!empty($airingInfo)) <div class="airing-schedule-tag"><i class="fas fa-clock"></i> Eps {{ $airingInfo['episode'] }} Rilis: {{ $airingInfo['time'] }}</div> @endif
                      @if($isAdultAnime) <div class="nsfw-overlay-badge"><i class="fas fa-exclamation-triangle"></i><span>18+ Dewasa</span></div> @endif
                    </a>
                    <div class="anime-details">
                      <h3 class="anime-title"><a href="/anime/{{ $anime['slug'] }}">{{ $anime['title'] }}</a></h3>
                      <div class="anime-meta-info"><p><i class="fas fa-play"></i> @if($anime['has_local_video']) <span style="color: #28a745; font-weight: bold;"> Tersedia ({{ $anime['total_episodes'] }} Eps)</span> @else <span style="color: #888;"> Katalog Luar</span> @endif</p></div>
                    </div>
                  </div>
                @endforeach
              </div>

            @else
              <!-- TAMPILAN FULL CATALOG -->
              <div class="section-header">
                <h2>
                  <i class="fas fa-layer-group"></i>
                  @if(request('local_only'))
                    Koleksi Anime Lokal Server HDD
                  @elseif(request('browse_all'))
                    Browse All (42 Anime per Halaman)
                  @elseif(!empty($selectedSeason))
                    Anime Musim {{ $selectedSeason }} {{ $selectedYear }}
                  @elseif(!empty($selectedGenre))
                    Genre: {{ $selectedGenre }}
                  @elseif(!empty($search))
                    Hasil Pencarian: "{{ $search }}"
                  @endif
                </h2>

                <div class="view-switcher">
                  <button type="button" class="view-btn active" id="btn-grid-view">
                    <i class="fas fa-th-large"></i> Grid
                  </button>
                  <button type="button" class="view-btn" id="btn-list-view">
                    <i class="fas fa-list"></i> List
                  </button>
                </div>
              </div>

              <div id="anime-list-container" class="anime-list">
                @forelse($animeList as $anime)
                  @php
                    $isAdultAnime = $anime['is_adult'] ?? false;
                    $trailerId    = $anime['trailer_id'] ?? null;
                    $genresStr    = implode(', ', array_slice($anime['genres'] ?? [], 0, 2));
                    $synopsisStr  = Str::limit($anime['synopsis'] ?? '', 100);
                    $airingInfo   = $anime['next_airing_episode'] ?? null;
                  @endphp
                  <div class="anime-item {{ $isAdultAnime ? 'is-adult-item' : '' }}" data-slug="{{ $anime['slug'] }}" data-title="{{ $anime['title'] }}" data-image="{{ $anime['image'] }}" data-score="{{ $anime['score'] }}" data-genres="{{ $genresStr }}" data-synopsis="{{ $synopsisStr }}" data-trailer="{{ $trailerId }}">
                    <button type="button" class="btn-bookmark" onclick="toggleBookmark('{{ $anime['slug'] }}', '{{ addslashes($anime['title']) }}', '{{ $anime['image'] }}')"><i class="fas fa-bookmark"></i></button>
                    <a href="/anime/{{ $anime['slug'] }}" class="anime-image-link" onclick="return handleAnimeClick(event, '{{ $anime['slug'] }}', {{ $isAdultAnime ? 'true' : 'false' }});">
                      <img src="{{ $anime['image'] }}" alt="{{ $anime['title'] }}" onerror="this.onerror=null;this.src='https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png';">
                      @if(!empty($airingInfo)) <div class="airing-schedule-tag"><i class="fas fa-clock"></i> Eps {{ $airingInfo['episode'] }} Rilis: {{ $airingInfo['time'] }}</div> @endif
                      @if($isAdultAnime) <div class="nsfw-overlay-badge"><i class="fas fa-exclamation-triangle"></i><span>18+ Dewasa</span></div> @endif
                    </a>
                    <div class="anime-details">
                      <h3 class="anime-title"><a href="/anime/{{ $anime['slug'] }}">{{ $anime['title'] }}</a></h3>
                      <div class="anime-meta-info"><p><i class="fas fa-play"></i> @if($anime['has_local_video']) <span style="color: #28a745; font-weight: bold;"> Tersedia ({{ $anime['total_episodes'] }} Eps)</span> @else <span style="color: #888;"> Katalog Luar</span> @endif</p></div>
                    </div>
                  </div>
                @empty
                  <div style="text-align: center; color: #ccc; margin: 50px 0; grid-column: 1 / -1;">
                    <h3>Data anime tidak ditemukan.</h3>
                    <p><a href="{{ url('/') }}" style="color: #ffa200;">← Kembali ke Katalog Utama</a></p>
                  </div>
                @endforelse
              </div>

            @endif

            <!-- PAGINASI DITARUH DI PALING BAWAH -->
            <div class="pagination-container">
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

            <!-- ELEMEN ANIMASI COUNTDOWN TIMER DI KURSOR -->
            <div id="cursor-countdown-badge">
              <i class="fas fa-spinner fa-spin"></i> Preview <span id="countdown-number">1</span>s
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

    <!-- BOTTOM NAVIGATION BAR (3 TAB RINGKAS UNTUK MOBILE) -->
    <div class="mobile-bottom-nav">
      <a href="{{ url('/') }}" class="{{ request()->is('/') && !request('local_only') ? 'active' : '' }}">
        <i class="fas fa-house"></i>
        <span>Beranda</span>
      </a>
      <a href="#" id="mobile-bottom-mylist-btn">
        <i class="fas fa-bookmark"></i>
        <span>My List</span>
      </a>
      <a href="#" id="mobile-bottom-localplayer-btn">
        <i class="fas fa-folder-plus"></i>
        <span>Pemutar HP</span>
      </a>
    </div>

    <!-- POPUP WARNING AGE RESTRICTION -->
    <div id="age-warning-popup" class="popup-modal">
      <div class="popup-modal-content" style="max-width: 480px; text-align: center;">
        <span class="sheet-drag-handle"></span>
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

    <!-- POPUP FILTER GENRE -->
    <div id="genre-popup-container" class="popup-modal">
      <div class="popup-modal-content">
        <span class="sheet-drag-handle"></span>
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

    <!-- NATIVE BOTTOM SHEET MY LIST (SWIPEABLE MODAL) -->
    <div id="mylist-popup-container" class="popup-modal">
      <div class="popup-modal-content">
        <span class="sheet-drag-handle"></span>
        <button type="button" class="popup-modal-close" id="mylist-popup-close">&times;</button>
        <h3 style="color:#ffa200; margin-bottom: 20px; font-family:'Play'; font-size:20px; text-align:center;">
          <i class="fas fa-bookmark"></i> Daftar Anime Favorit (My List)
        </h3>
        <div id="mylist-items-wrapper" class="anime-list" style="grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));">
        </div>
      </div>
    </div>

    <!-- NATIVE BOTTOM SHEET PEMUTAR MEDIA LOKAL HP -->
    <div id="localplayer-popup-container" class="popup-modal">
      <div class="popup-modal-content" style="text-align: center;">
        <span class="sheet-drag-handle"></span>
        <button type="button" class="popup-modal-close" id="localplayer-popup-close">&times;</button>
        <h3 style="color:#ffa200; margin-bottom: 15px; font-family:'Play'; font-size:20px;">
          <i class="fas fa-folder-plus"></i> Pemutar Media Lokal HP
        </h3>
        <p style="color:#ccc; font-size:13px; line-height:1.5; margin-bottom:20px;">
          Akses langsung berkas video anime yang tersimpan di memori HP-mu tanpa makan kuota internet!
        </p>
        <a href="/local-player" style="background:#ffa200; color:#121212; padding:12px 24px; border-radius:10px; font-weight:bold; text-decoration:none; display:inline-block; font-size:14px; box-shadow:0 4px 15px rgba(255,162,0,0.3);">
          <i class="fas fa-play"></i> Buka Pemutar Lokal
        </a>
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
        let currentCountdownVal = 1;
        let isAudioEnabled = true;

        function showToast(message) {
            const container = document.getElementById('toast-container');
            if (!container) return;
            const toast = document.createElement('div');
            toast.className = 'toast-msg';
            toast.innerHTML = `<i class="fas fa-info-circle" style="color:#ffa200"></i> ${message}`;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.4s ease';
                setTimeout(() => toast.remove(), 400);
            }, 3000);
        }

        function playCursorBeep() {
            if (!isAudioEnabled) return;
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(600, ctx.currentTime);
                gain.gain.setValueAtTime(0.03, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.00001, ctx.currentTime + 0.1);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.1);
            } catch(e) {}
        }

        document.addEventListener('DOMContentLoaded', async function() {
            if (typeof localforage === 'undefined') return;
            try {
                const keys = await localforage.keys();
                const handleKeys = keys.filter(k => k.startsWith('handles_'));

                document.querySelectorAll('.anime-item[data-slug]').forEach(async (card) => {
                    const slug = card.getAttribute('data-slug');
                    const matchedKey = handleKeys.find(k => {
                        let s = k.replace('handles_', '');
                        return slug.includes(s) || s.includes(slug) || (slug.includes('rezero') && s.includes('rezero'));
                    });

                    if (matchedKey) {
                        const episodes = await localforage.getItem(matchedKey) || [];
                        if (episodes.length > 0) {
                            const metaInfo = card.querySelector('.anime-meta-info p');
                            if (metaInfo) {
                                metaInfo.innerHTML = `<i class="fas fa-mobile-alt" style="color:#28a745;"></i> <span style="color:#28a745; font-weight:bold;"> Tersedia (${episodes.length} Eps)</span>`;
                            }
                        }
                    }
                });
            } catch(e) {}
        });

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('Offline Mode Aktif: SW Registered'))
                    .catch(err => console.log('SW Gagal:', err));
            });
        }

        const noticeMessages = [
            `<i class="fas fa-info-circle" style="color:#ffa200;"></i> <strong>Informasi Sistem:</strong> Klik ikon bookmark <i class="fas fa-bookmark" style="color:#ffa200"></i> pada poster anime untuk menyimpannya ke daftar tontonan favorit kamu (My List).`,
            `<i class="fas fa-search" style="color:#ffa200;"></i> <strong>Pencarian Praktis:</strong> Tekan ikon <i class="fas fa-search" style="color:#ffa200;"></i> di navbar untuk mencari judul anime kesukaanmu secara instan!`,
            `<i class="fas fa-folder-plus" style="color:#ffa200;"></i> <strong>Pemutar Lokal:</strong> Akses menu <strong style="color:#ffa200;"><i class="fas fa-folder-plus"></i> Pemutar Lokal HP</strong> di navbar untuk memutar langsung koleksi video anime di HP-mu.`,
            `<i class="fas fa-play-circle" style="color:#28a745;"></i> <strong>Koleksi Server:</strong> Lihat seksi "Tersedia Ditonton di Server" untuk memutar langsung anime yang tersimpan di server HDD.`,
            `<i class="fas fa-play-circle" style="color:#ffa200;"></i> <strong>Fitur Keren:</strong> Tunjuk kursor kamu ke poster anime, tunggu <strong>1 detik countdown</strong> di kursor untuk memutar Trailer!`,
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

            document.querySelectorAll('.anime-item[data-slug]').forEach((item) => {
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
                    if (item.classList.contains('local-hp-card')) return;

                    playCursorBeep();
                    updatePositions(e);

                    const slug      = item.getAttribute('data-slug');
                    const title     = item.getAttribute('data-title');
                    const image     = item.getAttribute('data-image');
                    const score     = item.getAttribute('data-score');
                    const genres    = item.getAttribute('data-genres');
                    const synopsis  = item.getAttribute('data-synopsis');
                    let trailerId   = item.getAttribute('data-trailer');

                    clearInterval(countdownInterval);
                    currentCountdownVal = 1;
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

                            // Paksa autoplay=1 & mute=1 agar lolos Autoplay Policy Browser
let soundParam = 'autoplay=1&mute=1&enablejsapi=1';

if ((!trailerId || trailerId === 'null') && title) {
    let cleanTitleForTrailer = title
        .replace(/(\d+)(?:st|nd|rd|th)[\s\-]*season/gi, 'Season $1')
        .replace(/rezero/gi, 'Re:Zero');

    const searchQuery = encodeURIComponent(cleanTitleForTrailer + " official trailer");
    
    videoBox.innerHTML = `
        <iframe src="https://www.youtube-nocookie.com/embed?listType=search&list=${searchQuery}&${soundParam}&controls=0&modestbranding=1"
                allow="autoplay; encrypted-media; picture-in-picture"
                title="Trailer Search"></iframe>
    `;
} else if (trailerId && trailerId !== 'null') {
    videoBox.innerHTML = `
        <iframe src="https://www.youtube-nocookie.com/embed/${trailerId}?${soundParam}&controls=0&modestbranding=1"
                allow="autoplay; encrypted-media; picture-in-picture"
                title="Trailer Video"></iframe>
    `;
}

 else if (trailerId && trailerId !== 'null') {
                                videoBox.innerHTML = `
<iframe 
    src="https://www.youtube-nocookie.com/embed/{{ $trailerId }}?autoplay=0&rel=0&enablejsapi=1" 
    title="Trailer Video" 
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
    allowfullscreen>
</iframe>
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
            let label = document.getElementById('nsfw-state-label');

            if (btn) {
                if (nsfwEnabled) {
                    btn.querySelector('i').className = 'fas fa-eye';
                    btn.style.color = '#28a745';
                    if (label) label.innerText = 'OFF';
                } else {
                    btn.querySelector('i').className = 'fas fa-eye-slash';
                    btn.style.color = '#ff4d4d';
                    if (label) label.innerText = 'ON';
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

        function getMyList() {
            return JSON.parse(localStorage.getItem('myAnimeList') || '[]');
        }

        function saveMyList(list, actionText) {
            localStorage.setItem('myAnimeList', JSON.stringify(list));
            updateMyListUI();
            if (actionText) showToast(actionText);
        }

        function toggleBookmark(slug, title, image) {
            let list = getMyList();
            let index = list.findIndex(item => item.slug === slug);
            if (index > -1) {
                let removedItem = list[index];
                list.splice(index, 1);
                saveMyList(list, `Dihapus dari My List: <strong>${removedItem.title || title || 'Anime'}</strong>`);
            } else {
                list.push({ slug, title, image });
                saveMyList(list, `Ditambahkan ke My List: <strong>${title}</strong>`);
            }
        }

        function updateMyListUI() {
            let list = getMyList();
            let countEl = document.getElementById('mylist-count');
            if (countEl) countEl.innerText = list.length;

            document.querySelectorAll('.anime-item[data-slug]').forEach(item => {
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
                            <button type="button" class="btn-bookmark active" onclick="toggleBookmark('${item.slug}', '${addslashes(item.title)}', '${item.image}')">
                                <i class="fas fa-bookmark"></i>
                            </button>
                            <a href="/anime/${item.slug}" class="anime-image-link">
                                <img src="${item.image}">
                            </a>
                            <div class="anime-details">
                                <h3 class="anime-title"><a href="/anime/${item.slug}">${item.title}</a></h3>
                                <button onclick="toggleBookmark('${item.slug}', '', '')" style="background:#ff4d4d; color:#fff; border:none; padding:6px 10px; border-radius:6px; font-size:11px; font-weight:bold; cursor:pointer; margin-top:5px; width:100%;"><i class="fas fa-trash"></i> Unlist / Hapus</button>
                            </div>
                        </div>
                    `).join('');
                }
            }
        }

        function addslashes(str) {
            return (str + '').replace(/[\\"']/g, '\\$&').replace(/\u0000/g, '\\0');
        }

        document.addEventListener("DOMContentLoaded", () => {
            updateMyListUI();
            updateNsfwStateUI();
            resetSlideTimer();
            initAutoRotateNotice();

            setTimeout(initHoverTrailerPreview, 300);

            // LOGIKA HAMBURGER & DRAWER MOBILE
            const hamburgerBtn   = document.getElementById('hamburger-btn');
            const navLinksMenu   = document.getElementById('nav-links-menu');
            const mobileCloseBtn = document.getElementById('mobile-menu-close-btn');

            function openMobileMenu() {
                navLinksMenu.classList.add('show');
                hamburgerBtn.classList.add('active');
                document.body.classList.add('no-scroll');
            }
            function closeMobileMenu() {
                navLinksMenu.classList.remove('show');
                hamburgerBtn.classList.remove('active');
                document.body.classList.remove('no-scroll');
            }

            if (hamburgerBtn && navLinksMenu) {
                hamburgerBtn.addEventListener('click', () => {
                    if (navLinksMenu.classList.contains('show')) closeMobileMenu();
                    else openMobileMenu();
                });
            }
            mobileCloseBtn?.addEventListener('click', closeMobileMenu);

            document.querySelectorAll('.nav-links a.nav-menu-item').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth <= 768) {
                        setTimeout(closeMobileMenu, 150);
                    }
                });
            });

            // LOGIKA BOTTOM SHEET GESTURE / SWIPE CLOSE UNTUK MOBILE
            document.querySelectorAll('.popup-modal').forEach(modal => {
                let startY = 0;
                let currentY = 0;
                const content = modal.querySelector('.popup-modal-content');

                if (content) {
                    content.addEventListener('touchstart', (e) => {
                        startY = e.touches[0].clientY;
                    }, { passive: true });

                    content.addEventListener('touchmove', (e) => {
                        currentY = e.touches[0].clientY;
                        let diff = currentY - startY;
                        if (diff > 0 && content.scrollTop === 0) {
                            content.style.transform = `translateY(${diff}px)`;
                        }
                    }, { passive: true });

                    content.addEventListener('touchend', () => {
                        let diff = currentY - startY;
                        if (diff > 100 && content.scrollTop === 0) {
                            modal.classList.remove('visible');
                            document.body.classList.remove('no-scroll');
                        }
                        content.style.transform = '';
                        startY = 0; currentY = 0;
                    });
                }
            });

            // BOTTOM NAV MOBILE EVENT HANDLERS
            const mobileMylistBtn = document.getElementById('mobile-bottom-mylist-btn');
            const mobileLocalPlayerBtn = document.getElementById('mobile-bottom-localplayer-btn');
            const localPlayerPopup = document.getElementById('localplayer-popup-container');
            const localPlayerClose = document.getElementById('localplayer-popup-close');

            mobileMylistBtn?.addEventListener('click', (e) => {
                e.preventDefault();
                document.getElementById('mylist-btn')?.click();
            });

            mobileLocalPlayerBtn?.addEventListener('click', (e) => {
                e.preventDefault();
                if (window.innerWidth <= 768) {
                    localPlayerPopup?.classList.add('visible');
                    document.body.classList.add('no-scroll');
                } else {
                    window.location.href = '/local-player';
                }
            });

            document.getElementById('drawer-local-player-btn')?.addEventListener('click', (e) => {
                e.preventDefault();
                window.location.href = '/local-player';
            });

            localPlayerClose?.addEventListener('click', () => {
                localPlayerPopup?.classList.remove('visible');
                document.body.classList.remove('no-scroll');
            });

            localPlayerPopup?.addEventListener('click', (e) => {
                if (e.target === localPlayerPopup) {
                    localPlayerPopup.classList.remove('visible');
                    document.body.classList.remove('no-scroll');
                }
            });

            const audioBtn = document.getElementById('audio-toggle-btn');
            if (audioBtn) {
                audioBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    isAudioEnabled = !isAudioEnabled;
                    const label = document.getElementById('audio-state-label');
                    if (isAudioEnabled) {
                        audioBtn.querySelector('i').className = 'fas fa-volume-up';
                        audioBtn.style.color = '#ffa200';
                        if (label) label.innerText = 'ON';
                        showToast('Suara trailer & efek kursor: <strong>AKTIF</strong>');
                    } else {
                        audioBtn.querySelector('i').className = 'fas fa-volume-mute';
                        audioBtn.style.color = '#888';
                        if (label) label.innerText = 'OFF';
                        showToast('Suara trailer & efek kursor: <strong>BISU</strong>');
                    }
                });
            }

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
                    if (window.innerWidth > 768 && !searchWrapper.contains(e.target) && searchInput.value.trim() === '') {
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
                    document.body.classList.remove('no-scroll');
                    if (pendingAdultSlug) {
                        window.location.href = '/anime/' + pendingAdultSlug;
                    }
                });
                btnDenyAge?.addEventListener('click', () => {
                    agePopup.classList.remove('visible');
                    document.body.classList.remove('no-scroll');
                    pendingAdultSlug = null;
                });
                ageClose?.addEventListener('click', () => {
                    agePopup.classList.remove('visible');
                    document.body.classList.remove('no-scroll');
                    pendingAdultSlug = null;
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
                    document.body.classList.add('no-scroll');
                    if (window.innerWidth <= 768) closeMobileMenu();
                });
                genreClose?.addEventListener('click', () => {
                    genrePopup.classList.remove('visible');
                    document.body.classList.remove('no-scroll');
                });
                genrePopup.addEventListener('click', (e) => {
                    if (e.target === genrePopup) {
                        genrePopup.classList.remove('visible');
                        document.body.classList.remove('no-scroll');
                    }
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
                    document.body.classList.add('no-scroll');
                    if (window.innerWidth <= 768) closeMobileMenu();
                });
                mylistClose?.addEventListener('click', () => {
                    mylistPopup.classList.remove('visible');
                    document.body.classList.remove('no-scroll');
                });
                mylistPopup.addEventListener('click', (e) => {
                    if (e.target === mylistPopup) {
                        mylistPopup.classList.remove('visible');
                        document.body.classList.remove('no-scroll');
                    }
                });
            }

            const btnGrid = document.getElementById('btn-grid-view');
            const btnList = document.getElementById('btn-list-view');
            const animeContainer = document.getElementById('anime-list-container');

            const savedView = localStorage.getItem('animeViewMode');
            if (savedView === 'list' && animeContainer) {
                animeContainer.classList.add('list-mode');
                btnList?.classList.add('active');
                btnGrid?.classList.remove('active');
            }

            btnGrid?.addEventListener('click', () => {
                if (animeContainer) animeContainer.classList.remove('list-mode');
                btnGrid.classList.add('active');
                btnList.classList.remove('active');
                localStorage.setItem('animeViewMode', 'grid');
            });

            btnList?.addEventListener('click', () => {
                if (animeContainer) animeContainer.classList.add('list-mode');
                btnList.classList.add('active');
                btnGrid.classList.remove('active');
                localStorage.setItem('animeViewMode', 'list');
            });
        });
    </script>
  </body>
</html>