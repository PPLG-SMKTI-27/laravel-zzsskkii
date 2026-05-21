<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GPS Tracker HP</title>
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    >
    <style>
        :root {
            color-scheme: light;
            --bg: #f4efe6;
            --panel: rgba(255, 252, 247, 0.9);
            --text: #1f2937;
            --accent: #b45309;
            --accent-dark: #78350f;
            --line: #e5d7c5;
            --ok: #166534;
            --warn: #991b1b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(180, 83, 9, 0.18), transparent 25%),
                linear-gradient(135deg, #f4efe6 0%, #fdf7ef 50%, #efe2cf 100%);
            min-height: 100vh;
        }

        .container {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
            padding: 32px 0 48px;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.3fr 0.9fr;
            gap: 20px;
            align-items: stretch;
            margin-bottom: 20px;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(120, 53, 15, 0.08);
            backdrop-filter: blur(12px);
        }

        .hero-copy {
            padding: 28px;
        }

        .eyebrow {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(180, 83, 9, 0.1);
            color: var(--accent-dark);
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        h1 {
            margin: 14px 0 10px;
            font-size: clamp(2rem, 4vw, 3.5rem);
            line-height: 1;
        }

        p {
            line-height: 1.6;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }

        button {
            border: 0;
            border-radius: 999px;
            padding: 14px 18px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .primary {
            background: linear-gradient(135deg, var(--accent) 0%, #d97706 100%);
            color: #fff;
        }

        .secondary {
            background: #fff;
            color: var(--accent-dark);
            border: 1px solid rgba(180, 83, 9, 0.2);
        }

        .latest-card {
            padding: 24px;
            display: grid;
            gap: 16px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .stat-box {
            padding: 14px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid var(--line);
        }

        .stat-label {
            display: block;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #6b7280;
            margin-bottom: 6px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 20px;
        }

        #map {
            height: 460px;
            border-radius: 24px;
            overflow: hidden;
        }

        .map-panel,
        .list-panel,
        .guide-panel {
            padding: 20px;
        }

        .list-panel {
            display: grid;
            gap: 16px;
            align-content: start;
        }

        .message {
            padding: 12px 14px;
            border-radius: 16px;
            font-size: 14px;
            display: none;
        }

        .message.success {
            display: block;
            background: rgba(22, 101, 52, 0.1);
            color: var(--ok);
        }

        .message.error {
            display: block;
            background: rgba(153, 27, 27, 0.1);
            color: var(--warn);
        }

        .locations {
            margin: 0;
            padding: 0;
            list-style: none;
            display: grid;
            gap: 10px;
            max-height: 440px;
            overflow: auto;
        }

        .locations li {
            padding: 14px;
            border-radius: 18px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.72);
        }

        code,
        pre {
            font-family: "SFMono-Regular", Consolas, monospace;
        }

        pre {
            margin: 0;
            padding: 14px;
            border-radius: 18px;
            background: #1f2937;
            color: #f9fafb;
            overflow: auto;
            font-size: 13px;
        }

        .guide-panel {
            margin-top: 20px;
            display: grid;
            gap: 16px;
        }

        .guide-block {
            padding: 18px;
            border-radius: 18px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.76);
        }

        @media (max-width: 900px) {
            .hero,
            .grid {
                grid-template-columns: 1fr;
            }

            #map {
                height: 360px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <section class="hero">
            <div class="panel hero-copy">
                <span class="eyebrow">Laravel GPS Tracker</span>
                <h1>Tracker lokasi HP tanpa ESP.</h1>
                <p>
                    Halaman ini cocok untuk tugas kampus: HP mengambil GPS dari browser,
                    Laravel menyimpan titik koordinat, lalu peta menampilkan posisi terbaru
                    dan riwayat pergerakan.
                </p>
                <p>
                    Cukup buka halaman ini dari HP, izinkan akses lokasi, lalu tekan tombol kirim lokasi.
                </p>
                <div class="actions">
                    <button class="primary" id="send-location-button">Kirim Lokasi HP</button>
                    <button class="secondary" id="refresh-button">Muat Ulang Data</button>
                </div>
                <div id="status-message" class="message"></div>
            </div>

            <aside class="panel latest-card">
                <div>
                    <strong>Lokasi terbaru</strong>
                    <p id="latest-summary" style="margin: 8px 0 0;">
                        @if ($latestLocation)
                            {{ $latestLocation['device_name'] }} pada {{ $latestLocation['tracked_at'] }}
                        @else
                            Belum ada data lokasi. Coba kirim satu titik dari HP kamu.
                        @endif
                    </p>
                </div>

                <div class="stats">
                    <div class="stat-box">
                        <span class="stat-label">Latitude</span>
                        <strong id="latest-latitude">{{ $latestLocation['latitude'] ?? '-' }}</strong>
                    </div>
                    <div class="stat-box">
                        <span class="stat-label">Longitude</span>
                        <strong id="latest-longitude">{{ $latestLocation['longitude'] ?? '-' }}</strong>
                    </div>
                    <div class="stat-box">
                        <span class="stat-label">Akurasi</span>
                        <strong id="latest-accuracy">
                            {{ isset($latestLocation['accuracy']) ? $latestLocation['accuracy'].' m' : '-' }}
                        </strong>
                    </div>
                    <div class="stat-box">
                        <span class="stat-label">Total Titik</span>
                        <strong id="total-points">{{ count($mapPoints) }}</strong>
                    </div>
                </div>
            </aside>
        </section>

        <section class="grid">
            <div class="panel map-panel">
                <div id="map"></div>
            </div>

            <aside class="panel list-panel">
                <div>
                    <strong>Riwayat Lokasi</strong>
                    <p style="margin: 8px 0 0;">50 titik terbaru akan tampil di sini.</p>
                </div>
                <ul id="locations-list" class="locations"></ul>
            </aside>
        </section>

        <section class="panel guide-panel">
            <div class="guide-block">
                <strong>Cara pakai cepat</strong>
                <p>1. Jalankan Laravel.</p>
                <p>2. Migrasi database agar tabel GPS dibuat.</p>
                <p>3. Buka <code>/gps-tracker</code> dari browser HP.</p>
                <p>4. Izinkan GPS, lalu tekan tombol kirim lokasi.</p>
            </div>

            <div class="guide-block">
                <strong>Contoh kirim data dari aplikasi HP</strong>
                <p>Kalau nanti kamu mau pakai aplikasi Android atau HTTP client, endpoint API-nya sudah siap.</p>
<pre>POST {{ url('/api/gps-tracker/locations') }}
Header: {{ $trackerTokenHeader }}: YOUR_TOKEN
Body JSON:
{
  "device_name": "HP Andi",
  "latitude": -5.147665,
  "longitude": 119.432732,
  "accuracy": 8.5,
  "tracked_at": "2026-04-08 12:00:00",
  "source": "android-browser"
}</pre>
            </div>
        </section>
    </div>

    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""
    ></script>
    <script>
        const trackerState = {
            points: @json($mapPoints),
            map: null,
            markers: null,
            path: null,
        };

        const trackerRoutes = {
            save: @json(route('gps-tracker.locations.store')),
            latest: @json(route('api.gps-tracker.locations.latest')),
        };

        const map = L.map('map').setView([-2.5489, 118.0149], 5);
        trackerState.map = map;

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors',
        }).addTo(map);

        trackerState.markers = L.layerGroup().addTo(map);

        function setMessage(type, text) {
            const message = document.getElementById('status-message');
            message.className = `message ${type}`;
            message.textContent = text;
        }

        function updateLatestCard(latest) {
            document.getElementById('latest-summary').textContent = latest
                ? `${latest.device_name} pada ${latest.tracked_at}`
                : 'Belum ada data lokasi. Coba kirim satu titik dari HP kamu.';
            document.getElementById('latest-latitude').textContent = latest ? latest.latitude : '-';
            document.getElementById('latest-longitude').textContent = latest ? latest.longitude : '-';
            document.getElementById('latest-accuracy').textContent = latest && latest.accuracy !== null
                ? `${latest.accuracy} m`
                : '-';
            document.getElementById('total-points').textContent = trackerState.points.length;
        }

        function renderLocationsList() {
            const list = document.getElementById('locations-list');
            list.innerHTML = '';

            if (!trackerState.points.length) {
                const item = document.createElement('li');
                item.textContent = 'Belum ada titik lokasi tersimpan.';
                list.appendChild(item);
                return;
            }

            [...trackerState.points].reverse().forEach((point) => {
                const item = document.createElement('li');
                item.innerHTML = `
                    <strong>${point.device_name}</strong><br>
                    ${point.latitude}, ${point.longitude}<br>
                    Akurasi: ${point.accuracy ?? '-'} m<br>
                    Waktu: ${point.tracked_at}
                `;
                list.appendChild(item);
            });
        }

        function renderMap() {
            trackerState.markers.clearLayers();

            if (trackerState.path) {
                trackerState.map.removeLayer(trackerState.path);
                trackerState.path = null;
            }

            if (!trackerState.points.length) {
                updateLatestCard(null);
                renderLocationsList();
                return;
            }

            const latLngs = trackerState.points.map((point) => [point.latitude, point.longitude]);

            trackerState.points.forEach((point) => {
                L.marker([point.latitude, point.longitude])
                    .bindPopup(`
                        <strong>${point.device_name}</strong><br>
                        ${point.latitude}, ${point.longitude}<br>
                        ${point.tracked_at}
                    `)
                    .addTo(trackerState.markers);
            });

            trackerState.path = L.polyline(latLngs, {
                color: '#b45309',
                weight: 4,
                opacity: 0.8,
            }).addTo(trackerState.map);

            if (latLngs.length === 1) {
                trackerState.map.setView(latLngs[0], 16);
            } else {
                trackerState.map.fitBounds(trackerState.path.getBounds(), {
                    padding: [24, 24],
                });
            }

            updateLatestCard(trackerState.points[trackerState.points.length - 1]);
            renderLocationsList();
        }

        function formatLocalDateTime(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            const seconds = String(date.getSeconds()).padStart(2, '0');

            return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
        }

        async function refreshData() {
            const response = await fetch(trackerRoutes.latest, {
                headers: {
                    'Accept': 'application/json',
                },
            });

            if (!response.ok) {
                throw new Error('Gagal memuat data terbaru.');
            }

            const payload = await response.json();
            trackerState.points = payload.locations || [];
            renderMap();
        }

        async function sendLocation(position) {
            const response = await fetch(trackerRoutes.save, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    device_name: 'HP Saya',
                    latitude: position.coords.latitude,
                    longitude: position.coords.longitude,
                    accuracy: position.coords.accuracy,
                    speed: position.coords.speed,
                    source: 'browser-geolocation',
                    tracked_at: formatLocalDateTime(new Date()),
                }),
            });

            const payload = await response.json();

            if (!response.ok) {
                throw new Error(payload.message || 'Gagal menyimpan lokasi.');
            }

            setMessage('success', payload.message);
            await refreshData();
        }

        function requestCurrentLocation() {
            if (!navigator.geolocation) {
                setMessage('error', 'Browser ini tidak mendukung geolocation.');
                return;
            }

            setMessage('success', 'Mengambil lokasi dari GPS HP...');

            navigator.geolocation.getCurrentPosition(
                sendLocation,
                (error) => {
                    setMessage('error', `Gagal mengambil lokasi: ${error.message}`);
                },
                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0,
                }
            );
        }

        document.getElementById('send-location-button').addEventListener('click', requestCurrentLocation);
        document.getElementById('refresh-button').addEventListener('click', async () => {
            try {
                await refreshData();
                setMessage('success', 'Data lokasi berhasil dimuat ulang.');
            } catch (error) {
                setMessage('error', error.message);
            }
        });

        renderMap();
        setInterval(() => {
            refreshData().catch(() => {});
        }, 20000);
    </script>
</body>
</html>
