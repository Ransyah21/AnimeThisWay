<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>AnimeThisWay - Mode Offline</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/localforage/1.10.0/localforage.min.js"></script>
    <!-- copy style dari index.blade.php yang relevan (anime-list, anime-item, dll) -->
</head>
<body>
    <div style="text-align:center; padding:15px; background:#1a1a1d; color:#ffa200;">
        <i class="fas fa-wifi" style="opacity:0.5;"></i> Kamu sedang offline — menampilkan koleksi lokal yang tersimpan di HP kamu
    </div>

    <div id="offline-anime-list" class="anime-list" style="padding:20px;"></div>

    <script>
        async function renderOfflineLibrary() {
            const keys = await localforage.keys();
            const animeKeys = keys.filter(k => k.startsWith('handles_'));
            const container = document.getElementById('offline-anime-list');

            if (animeKeys.length === 0) {
                container.innerHTML = `<p style="color:#888; text-align:center; grid-column:1/-1;">Belum ada anime lokal tersimpan. Sambungkan internet dulu, lalu scan folder HP kamu.</p>`;
                return;
            }

            let html = '';
            for (const key of animeKeys) {
                const slug = key.replace('handles_', '');
                const episodes = await localforage.getItem(key);
                html += `
                    <div class="anime-item">
                        <div class="anime-details">
                            <h3 class="anime-title">${slug.replace(/-/g, ' ')}</h3>
                            <p style="color:#28a745; font-size:11px;">${episodes.length} episode tersimpan</p>
                            <a href="/watch-offline/${slug}" style="color:#ffa200; font-size:12px;">Tonton →</a>
                        </div>
                    </div>
                `;
            }
            container.innerHTML = html;
        }
        renderOfflineLibrary();
    </script>
</body>
</html>