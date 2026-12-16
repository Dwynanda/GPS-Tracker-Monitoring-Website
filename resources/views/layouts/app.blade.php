<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>
<body>

    <div class="app-shell">

        {{-- ====================== SIDEBAR ====================== --}}
        <aside class="sidebar">

            <div class="sidebar-brand">
                <span class="brand-icon">
                    <svg class="icon" viewBox="0 0 24 24">
                        <path d="M12 21s7-7.58 7-12a7 7 0 1 0-14 0c0 4.42 7 12 7 12z"/>
                        <circle cx="12" cy="9" r="2.5"/>
                    </svg>
                </span>
                <div class="brand-text">
                    <strong>GPS Tracker</strong>
                    <span>Real-Time Tracking</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="/dashboard" class="nav-item active">
                    <svg class="icon" viewBox="0 0 24 24">
                        <path d="M3 11.5 12 4l9 7.5"/>
                        <path d="M5 10v9a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1v-9"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="/riwayat" class="nav-item">
                    <svg class="icon" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 3"/>
                    </svg>
                    <span>Riwayat</span>
                </a>
                <a href="/perangkat" class="nav-item">
                    <svg class="icon" viewBox="0 0 24 24">
                        <rect x="3" y="8" width="18" height="10" rx="2"/>
                        <path d="M7 8V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"/>
                        <circle cx="12" cy="13" r="1.4"/>   
                    </svg>
                    <span>Perangkat</span>
                </a>
                <a href="/pengaturan" class="nav-item">
                    <svg class="icon" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9c.14.36.22.75.22 1.15"/>
                    </svg>
                    <span>Pengaturan</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <span class="status-dot"></span>
                <div class="status-text">
                    <strong>Server Online</strong>
                    @php
                        $bulanIndo = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
                        $now = now();
                        $tanggalServer = $now->day.' '.$bulanIndo[$now->month - 1].' '.$now->year.', '.$now->format('H:i:s');
                    @endphp
                    <span>{{ $tanggalServer }}</span>
                </div>
            </div>
        </aside>

        {{-- ====================== MAIN CONTENT ====================== --}}
        <main class="main-content">
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

            @yield('content')
        </main>

    </div>

</body>
</html>