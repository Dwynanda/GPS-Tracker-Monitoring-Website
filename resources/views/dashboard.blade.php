@extends('layouts.app')

@section('title', 'GPS Tracker - Live Map')

@section('content')
    {{-- ====================== HEADER ====================== --}}
    <div class="page-header">
        <div>
            <h1>Dashboard</h1>
            <p>Pantau kendaraan Anda secara real-time</p>
        </div>

        <div class="page-header-actions">
            <span class="live-badge">
                <span class="live-dot"></span>
                Live
            </span>
            <button type="button" class="icon-btn" title="Muat ulang">
                <svg class="icon" viewBox="0 0 24 24">
                    <path d="M21 12a9 9 0 0 1-15.3 6.4L3 16"/>
                    <path d="M3 12a9 9 0 0 1 15.3-6.4L21 8"/>
                    <path d="M3 16v4h4"/>
                    <path d="M21 8V4h-4"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- ====================== STAT CARDS ====================== --}}
    <div class="stat-cards">
        <div class="stat-card">
            <span class="stat-icon stat-icon--blue">
                <svg class="icon" viewBox="0 0 24 24">
                    <path d="M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11"/>
                    <rect x="3" y="11" width="18" height="6" rx="2"/>
                    <circle cx="7.5" cy="17" r="1.5"/>
                    <circle cx="16.5" cy="17" r="1.5"/>
                </svg>
            </span>
            <div class="stat-text">
                <strong>{{ $totalKendaraan ?? 2 }}</strong>
                <span>Total Kendaraan</span>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon stat-icon--green">
                <svg class="icon" viewBox="0 0 24 24">
                    <path d="M2 8.5a15 15 0 0 1 20 0"/>
                    <path d="M5 12.3a10.5 10.5 0 0 1 14 0"/>
                    <path d="M8.5 16a6 6 0 0 1 7 0"/>
                    <circle cx="12" cy="19.2" r="1"/>
                </svg>
            </span>
            <div class="stat-text">
                <strong>{{ $kendaraanOnline ?? 2 }}</strong>
                <span>Kendaraan Online</span>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon stat-icon--purple">
                <svg class="icon" viewBox="0 0 24 24">
                    <circle cx="6" cy="6" r="2.2"/>
                    <circle cx="18" cy="18" r="2.2"/>
                    <path d="M7.8 7.8c3 3 5.4 5.4 8.4 8.4" stroke-dasharray="2 3"/>
                </svg>
            </span>
            <div class="stat-text">
                <strong>{{ $totalJarak ?? '245,80 km' }}</strong>
                <span>Total Jarak Perjalanan</span>
            </div>
        </div>
    </div>

    {{-- ====================== MAP SECTION ====================== --}}
    <div class="map-section">        
        {{-- Map --}}
        <div class="map-wrapper">
            <div id="map"></div>

            {{-- Kontrol zoom peta --}}
            <div class="map-floating-controls">
                <div class="map-control-group">
                    <button type="button" class="map-control" id="zoomIn" title="Zoom In">
                        <svg class="icon" viewBox="0 0 24 24">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                    </button>

                    <button type="button" class="map-control" id="zoomOut" title="Zoom Out">
                        <svg class="icon" viewBox="0 0 24 24">
                            <path d="M5 12h14"/>
                        </svg>
                    </button>

                    <button type="button" class="map-control" id="historyPath" title="History Path">
                        <svg class="icon" viewBox="0 0 24 24">
                            <circle cx="6" cy="18" r="2"/>
                            <circle cx="18" cy="6" r="2"/>
                            <path d="M8 18h3a3 3 0 0 0 3-3V9a3 3 0 0 1 3-3"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Panel History Path --}}
            <div class="history-panel" id="historyPanel">
                <div class="history-panel-header">
                    <strong>History Path</strong>
                    <button type="button" id="closeHistoryPanel">✕</button>
                </div>

                <div class="history-panel-content">
                    <label for="historyVehicle">Pilih Kendaraan</label>
                    <select id="historyVehicle">
                        <option value="">Pilih kendaraan...</option>
                    </select>

                    <button type="button" id="showHistoryPath">
                        Tampilkan Rute
                    </button>
                </div>
            </div>

            {{-- Panel daftar kendaraan --}}
            <div class="device-panel" id="devicePanel">

                <div class="device-panel-header">
                    <span>Daftar Kendaraan</span>

                    <button
                        type="button"
                        class="device-panel-btn"
                        id="toggleDevicePanel"
                        title="Tutup daftar kendaraan"
                    >
                        <svg class="icon" viewBox="0 0 24 24">
                            <polyline points="15 18 9 12 15 6"/>
                        </svg>
                    </button>
                </div>

                <div class="device-list">
                    <p class="device-empty">Memuat kendaraan...</p>
                </div>

            </div>

        </div>
    </div>

    <script>
        console.log('Leaflet:', typeof L);
        const map = L.map('map').setView([-8.6500, 115.2167], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        //Mengambil data perangkat dari Controller TraccarController dan menyimpannya ke dalam array daftar_perangkat
        let daftar_perangkat = [];
        const deviceList = document.querySelector('.device-list');
        fetch('/perangkat')
            .then(response => response.json())
            .then(data => {
                daftar_perangkat = data;
                

                const kendaraan_aktif = daftar_perangkat.filter(item => item.status === 'online');
                const history_vehicle = document.getElementById('historyVehicle');
                
                kendaraan_aktif

                deviceList.innerHTML = '';
                if (kendaraan_aktif.length === 0) {
                    deviceList.textContent = 'Tidak ada kendaraan aktif';
                    return;
                }

                kendaraan_aktif.forEach(perangkat => {
                    const item = document.createElement('div');
                    item.className = 'device-item';

                    item.style.cursor = 'pointer';

                item.addEventListener('click', () => {
                    const marker = markers[perangkat.id];

                    if (marker) {
                        map.flyTo(marker.getLatLng(), 17, {
                            animate: true,
                            duration: 1
                        });

                        marker.openPopup();
                    } else {
                        console.log('Lokasi kendaraan belum tersedia');
                    }
                });item.style.cursor = 'pointer';

                item.addEventListener('click', () => {
                    const marker = markers[perangkat.id];

                    if (marker) {
                        map.flyTo(marker.getLatLng(), 17, {
                            animate: true,
                            duration: 1
                        });

                        marker.openPopup();
                    } else {
                        console.log('Lokasi kendaraan belum tersedia');
                    }
                });

                    const icon = document.createElement('div');
                    icon.className = 'device-icon device-icon--blue';
                    icon.textContent = '🚗';

                    const info = document.createElement('div');
                    info.className = 'device-info';

                    const nama = document.createElement('strong');
                    nama.textContent = perangkat.name;

                    const status = document.createElement('span');
                    status.className = 'device-status';
                    status.textContent = '● Online';

                    info.appendChild(nama);
                    info.appendChild(status);

                    item.appendChild(icon);
                    item.appendChild(info);

                    deviceList.appendChild(item);
                });

            })
            .catch(error => {console.error('Fetch error:', error)
                deviceList.textContent = 'Gagal memuat kendaraan!';
            });

        //Mengambil data posisi dari Controller TraccarController dan menampilkan markernya pada peta
        const markers = {}
        setInterval(() => {
            fetch('/posisi')
                .then(response=> response.json())
                .then(data => {
                    data.forEach(position => {
                        const latitude = position.latitude;
                        const longitude = position.longitude;
                        const deviceId = position.deviceId;
                        const speed = (position.speed * 1.852).toFixed(2);
                        const perangkat = daftar_perangkat.find(item => item.id === deviceId);
                        const nama_kendaraan = perangkat ? perangkat.name : 'Tidak Diketahui';

                        if (markers[deviceId]) {
                            markers[deviceId].setLatLng([latitude, longitude]);
                            markers[deviceId].setPopupContent(`Kendaraan : ${nama_kendaraan} <br> Kecepatan ${speed} km/jam`);
                        } else {
                            markers[deviceId] = L.marker([latitude, longitude])
                                .addTo(map)
                                .bindPopup(`Kendaraan : ${nama_kendaraan} <br> Kecepatan ${speed} km/jam`);
                        }

                        console.log(`Kendaraan ID: ${deviceId}, Latitude: ${latitude}, Longitude: ${longitude}, Speed: ${speed} km/jam`);
                    })
                })
                .catch(error => console.error('Fetch error:', error));
        }, 5000);


        //fungsi untuk buka tutup sidebar list kendaraan
        const devicePanel = document.getElementById('devicePanel');
        const toggleDevicePanelBtn = document.getElementById('toggleDevicePanel');
        toggleDevicePanelBtn.addEventListener('click', () => {
            devicePanel.classList.toggle('collapsed');
        });


        //fungsi untuk zoom in dan zoom out peta
        document.getElementById('zoomIn').addEventListener('click', () => {
            map.zoomIn();
        });
        document.getElementById('zoomOut').addEventListener('click', () => {
            map.zoomOut();
        });


        const historyPanel = document.getElementById('historyPanel');
        const historyPathBtn = document.getElementById('historyPath');
        const closeHistoryPanelBtn = document.getElementById('closeHistoryPanel');
        historyPathBtn.addEventListener('click', () => {
            historyPanel.classlist.toggle('active');
        });

        closeHistoryPanel.addEventListener('click', () => {
            historyPanel.classList.remove('active');
        });

    </script>
@endsection

