<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Akademik – SI-AKAD</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green-900: #14532d;
            --green-800: #166534;
            --green-700: #15803d;
            --green-600: #16a34a;
            --green-500: #22c55e;
            --green-300: #86efac;
            --green-200: #bbf7d0;
            --green-100: #dcfce7;
            --green-50:  #f0fdf4;
            --bg:        #f0f5f1;
            --white:     #ffffff;
            --text-dark: #0f172a;
            --text-mid:  #334155;
            --text-muted:#64748b;
            --border:    #e2e8f0;
            --radius:    12px;
            --sidebar-w: 220px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--green-900);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0; top: 0; bottom: 0;
            z-index: 100;
            user-select: none;
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 10px;
            padding: 20px 18px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .brand-icon {
            width: 38px; height: 38px;
            background: rgba(255,255,255,0.12);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .brand-icon svg { width: 20px; height: 20px; color: #fff; }
        .brand-texts .b1 { font-size: 15px; font-weight: 800; color: #fff; letter-spacing: -0.3px; }
        .brand-texts .b2 { font-size: 9px; font-weight: 500; color: rgba(255,255,255,0.55); line-height: 1.35; }
        .sidebar-nav { flex: 1; padding: 14px 0; overflow-y: auto; }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 18px; font-size: 13px; font-weight: 500;
            color: rgba(255,255,255,0.6); text-decoration: none;
            border-radius: 8px; margin: 2px 10px; transition: all 0.18s;
        }
        .nav-item svg { width: 17px; height: 17px; flex-shrink: 0; }
        .nav-item:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .nav-item.active {
            background: var(--green-600); color: #fff;
            font-weight: 700; box-shadow: 0 4px 12px rgba(22,163,74,0.3);
        }

        /* ===== MAIN ===== */
        .main-wrap { margin-left: var(--sidebar-w); flex: 1; min-height: 100vh; display: flex; flex-direction: column; }

        /* ===== TOPBAR ===== */
        .topbar {
            background: var(--white); height: 72px;
            display: flex; align-items: center; gap: 20px;
            padding: 0 28px;
            border-bottom: 1px solid var(--border);
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-search {
            display: flex; align-items: center; gap: 8px;
            background: var(--bg); border: 1px solid var(--border);
            border-radius: 8px; padding: 8px 12px; min-width: 220px;
        }
        .topbar-search input { border: none; background: transparent; outline: none; font-family: inherit; font-size: 13px; width: 100%; }
        .topbar-search svg { width: 15px; height: 15px; color: var(--text-muted); flex-shrink: 0; }
        .notif-btn {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--bg); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--text-muted); position: relative;
        }
        .notif-btn svg { width: 18px; height: 18px; }
        .notif-dot { position: absolute; top: 6px; right: 6px; width: 8px; height: 8px; background: #ef4444; border-radius: 50%; border: 2px solid #fff; }
        .user-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--green-700); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700;
        }

        /* ===== PAGE CONTENT ===== */
        .page-content { padding: 24px 28px; flex: 1; }

        /* Page Header */
        .page-header-row {
            display: flex; align-items: center; gap: 16px; margin-bottom: 20px;
        }
        .page-avatar {
            width: 56px; height: 56px; border-radius: 50%;
            background: #bfdbfe;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .page-avatar svg { width: 32px; height: 32px; color: #2563eb; }
        .page-titles .uni-sub { font-size: 12px; font-weight: 600; color: var(--text-muted); }
        .page-titles h1 { font-size: 28px; font-weight: 900; letter-spacing: -0.5px; line-height: 1.15; }
        .page-titles .meta { font-size: 13px; color: var(--text-muted); font-weight: 500; margin-top: 3px; }

        /* Info Mahasiswa Banner */
        .info-banner {
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: var(--radius);
            padding: 18px 22px;
            display: flex; align-items: center; gap: 22px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .info-banner-title {
            display: flex; align-items: center; gap: 12px;
            min-width: 170px;
        }
        .info-banner-title svg { width: 32px; height: 32px; color: var(--text-dark); flex-shrink: 0; }
        .info-banner-title span { font-size: 13.5px; font-weight: 800; color: var(--text-dark); line-height: 1.3; }

        .info-banner-cols {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 14px;
        }
        .info-col .lbl { font-size: 11px; font-weight: 600; color: var(--text-muted); margin-bottom: 4px; }
        .info-col .val { font-size: 13px; font-weight: 700; color: var(--text-dark); }

        /* 4 Colored Stat Cards */
        .stats-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 14px; margin-bottom: 22px;
        }
        .stat-card {
            border-radius: var(--radius);
            padding: 18px 20px;
            display: flex; align-items: center; gap: 14px;
            border: 1px solid transparent;
        }
        .stat-card.mint   { background: #bbf7d0; border-color: #86efac; }
        .stat-card.yellow { background: #fef08a; border-color: #fde047; }
        .stat-card.lime   { background: #bef264; border-color: #a3e635; }
        .stat-card.coral  { background: #fca5a5; border-color: #f87171; }

        .stat-card svg { width: 30px; height: 30px; color: var(--text-dark); flex-shrink: 0; }
        .stat-card .lbl { font-size: 12px; font-weight: 700; color: var(--text-dark); margin-bottom: 2px; }
        .stat-card .val { font-size: 22px; font-weight: 900; color: var(--text-dark); line-height: 1.1; }

        /* 3 Charts Row */
        .charts-grid {
            display: grid;
            grid-template-columns: 1.1fr 1.1fr 0.9fr;
            gap: 18px;
            align-items: stretch;
        }
        .chart-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 18px;
            display: flex;
            flex-direction: column;
        }
        .chart-card-head {
            display: flex; align-items: center; gap: 8px;
            font-size: 13.5px; font-weight: 800; color: var(--text-dark);
            margin-bottom: 14px;
        }
        .chart-card-head svg { width: 17px; height: 17px; color: var(--green-600); }
        .chart-box { flex: 1; min-height: 200px; position: relative; }

        .dist-wrap {
            display: flex; align-items: center; gap: 12px; flex: 1;
        }
        .dist-donut-box { position: relative; width: 120px; height: 120px; flex-shrink: 0; }
        .dist-center {
            position: absolute; inset: 0;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            pointer-events: none;
        }
        .dist-center .val { font-size: 19px; font-weight: 900; color: var(--text-dark); line-height: 1; }
        .dist-center .lbl { font-size: 9.5px; font-weight: 600; color: var(--text-muted); margin-top: 2px; }
        .dist-legend { flex: 1; display: flex; flex-direction: column; gap: 6px; }
        .legend-row {
            display: flex; align-items: center; justify-content: space-between;
            font-size: 11px; font-weight: 600; color: var(--text-mid);
        }
        .legend-left { display: flex; align-items: center; gap: 6px; }
        .legend-box { width: 10px; height: 10px; border-radius: 2px; flex-shrink: 0; }

        .logout-btn {
            width: 100%; display: flex; align-items: center; gap: 8px;
            padding: 8px 12px; background: rgba(239,68,68,0.15); color: #fca5a5;
            border: none; border-radius: 8px; font-family: inherit;
            font-size: 13px; font-weight: 600; cursor: pointer;
        }
        .logout-btn:hover { background: rgba(239,68,68,0.25); }

        @media (max-width: 1150px) {
            .info-banner-cols { grid-template-columns: repeat(3, 1fr); }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .charts-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
            </svg>
        </div>
        <div class="brand-texts">
            <div class="b1">SI-AKAD</div>
            <div class="b2">Sistem Informasi Akademik<br>Institut Informatika &amp; Komputer</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a class="nav-item" href="{{ route('mahasiswa.dashboard') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            Beranda
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.krs') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            KRS
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.jadwal-kuliah') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Jadwal Kuliah
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.nilai') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            Nilai
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.khs') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            Kartu Hasil Studi (KHS)
        </a>
        <a class="nav-item active" href="{{ route('mahasiswa.data-akademik') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            Data Akademik
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.keuangan') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            Keuangan
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.presensi') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            Presensi &amp; Perizinan
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.pengaturan') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            Pengaturan
        </a>
    </nav>

    <div style="padding: 12px 14px; border-top: 1px solid rgba(255,255,255,0.1);">
        <button type="button" onclick="handleLogout()" class="logout-btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Keluar Sistem
        </button>
    </div>
</aside>

<!-- ===== MAIN ===== -->
<div class="main-wrap">
    <header class="topbar">
        <div style="flex:1;"></div>
        <div class="topbar-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" placeholder="Cari..." id="search-input">
        </div>
        <div class="notif-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            <div class="notif-dot"></div>
        </div>
        <div style="display:flex; align-items:center; gap:8px;">
            <div class="user-avatar" id="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'M', 0, 1)) }}</div>
            <div>
                <div style="font-size:13px;font-weight:700;" id="user-name">{{ Auth::user()->name ?? 'Mahasiswa' }}</div>
                <div style="font-size:11px;color:var(--text-muted);" id="user-npm">{{ Auth::user()->npm ?? '-' }}</div>
            </div>
        </div>
    </header>

    <main class="page-content">
        <!-- Page Header -->
        <div class="page-header-row">
            <div class="page-avatar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="page-titles">
                <div class="uni-sub">Universitas Informatika &amp; Komputer</div>
                <h1>Data Akademik</h1>
                <div class="meta"><span id="meta-prodi">-</span> &nbsp;|&nbsp; NPM <span id="meta-npm">{{ Auth::user()->npm ?? '-' }}</span></div>
            </div>
        </div>

        <!-- Info Mahasiswa Banner -->
        <div class="info-banner">
            <div class="info-banner-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="4" width="20" height="16" rx="2"/><circle cx="8" cy="10" r="2"/><path d="M5 16c0-1.5 1.5-2.5 3-2.5s3 1 3 2.5"/><line x1="14" y1="9" x2="19" y2="9"/><line x1="14" y1="13" x2="19" y2="13"/></svg>
                <span>Informasi<br>Mahasiswa</span>
            </div>
            <div class="info-banner-cols">
                <div class="info-col">
                    <div class="lbl">Nama</div>
                    <div class="val" id="info-nama">{{ Auth::user()->name ?? '-' }}</div>
                </div>
                <div class="info-col">
                    <div class="lbl">NPM</div>
                    <div class="val" id="info-npm">{{ Auth::user()->npm ?? '-' }}</div>
                </div>
                <div class="info-col">
                    <div class="lbl">Program Studi</div>
                    <div class="val" id="info-prodi">-</div>
                </div>
                <div class="info-col">
                    <div class="lbl">Status</div>
                    <div class="val" id="info-status">-</div>
                </div>
                <div class="info-col">
                    <div class="lbl">Semester</div>
                    <div class="val" id="info-semester">-</div>
                </div>
                <div class="info-col">
                    <div class="lbl">Angkatan</div>
                    <div class="val" id="info-angkatan">-</div>
                </div>
            </div>
        </div>

        <!-- 4 Colored Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card mint">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                <div>
                    <div class="lbl">IPK</div>
                    <div class="val" id="stat-ipk">0.00</div>
                </div>
            </div>
            <div class="stat-card yellow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                <div>
                    <div class="lbl">Total SKS</div>
                    <div class="val" id="stat-total-sks">0</div>
                </div>
            </div>
            <div class="stat-card lime">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                <div>
                    <div class="lbl">Target SKS</div>
                    <div class="val" id="stat-target-sks">144</div>
                </div>
            </div>
            <div class="stat-card coral">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="7" y1="9" x2="12" y2="9"/><line x1="7" y1="13" x2="10" y2="13"/><line x1="15" y1="9" x2="17" y2="9"/><line x1="15" y1="13" x2="17" y2="13"/></svg>
                <div>
                    <div class="lbl">Sisa SKS</div>
                    <div class="val" id="stat-sisa-sks">144</div>
                </div>
            </div>
        </div>

        <!-- 3 Charts Row -->
        <div class="charts-grid">
            <!-- Trend IPK -->
            <div class="chart-card">
                <div class="chart-card-head">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    Trend IPK
                </div>
                <div class="chart-box">
                    <canvas id="trendIpkChart"></canvas>
                </div>
            </div>

            <!-- SKS Lulus Per Semester -->
            <div class="chart-card">
                <div class="chart-card-head">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    SKS Lulus per Semester
                </div>
                <div class="chart-box">
                    <canvas id="sksBarChart"></canvas>
                </div>
            </div>

            <!-- Distribusi Nilai -->
            <div class="chart-card">
                <div class="chart-card-head">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/></svg>
                    Distribusi Nilai (Semester Ini)
                </div>
                <div class="dist-wrap">
                    <div class="dist-donut-box">
                        <canvas id="distChart"></canvas>
                        <div class="dist-center">
                            <div class="val" id="dist-total-sks">0</div>
                            <div class="lbl">Total SKS</div>
                        </div>
                    </div>
                    <div class="dist-legend" id="dist-legend">
                        <div class="legend-row"><span class="legend-left"><span class="legend-box" style="background:#16a34a;"></span> A (0%)</span><span>0 SKS</span></div>
                        <div class="legend-row"><span class="legend-left"><span class="legend-box" style="background:#2563eb;"></span> B (0%)</span><span>0 SKS</span></div>
                        <div class="legend-row"><span class="legend-left"><span class="legend-box" style="background:#eab308;"></span> C (0%)</span><span>0 SKS</span></div>
                        <div class="legend-row"><span class="legend-left"><span class="legend-box" style="background:#f97316;"></span> D (0%)</span><span>0 SKS</span></div>
                        <div class="legend-row"><span class="legend-left"><span class="legend-box" style="background:#dc2626;"></span> E (0%)</span><span>0 SKS</span></div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
let trendChart = null;
let sksBarChart = null;
let distChart = null;

async function loadAcademicData() {
    try {
        const [profRes, acadRes] = await Promise.all([
            fetch('/api/mahasiswa/profile', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }}).catch(() => null),
            fetch('/api/mahasiswa/academic-data', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }}).catch(() => null)
        ]);

        if (profRes && profRes.ok) {
            const pJson = await profRes.json();
            const p = pJson.data || pJson;
            const name = p.name || 'Mahasiswa';
            const npm = p.npm || '-';
            const prodi = p.prodi || p.study_program || '-';
            const init = name.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase() || 'M';

            document.getElementById('user-name').textContent   = name;
            document.getElementById('user-npm').textContent    = npm;
            document.getElementById('user-avatar').textContent = init;
            document.getElementById('meta-prodi').textContent  = prodi;
            document.getElementById('meta-npm').textContent    = npm;

            document.getElementById('info-nama').textContent     = name;
            document.getElementById('info-npm').textContent      = npm;
            document.getElementById('info-prodi').textContent    = prodi;
            document.getElementById('info-status').textContent   = p.status || p.academic_status || '-';
            document.getElementById('info-semester').textContent = p.semester || '-';
            document.getElementById('info-angkatan').textContent = p.angkatan || p.batch_year || '-';
        }

        if (acadRes && acadRes.ok) {
            const aJson = await acadRes.json();
            const d = aJson.data || aJson;

            if (d.status)   document.getElementById('info-status').textContent   = d.status;
            if (d.semester) document.getElementById('info-semester').textContent = d.semester;
            if (d.angkatan) document.getElementById('info-angkatan').textContent = d.angkatan;

            const ipk       = Number(d.ipk ?? 0);
            const totalSks  = parseInt(d.total_sks ?? 0);
            const targetSks = parseInt(d.target_sks ?? 144);
            const sisaSks   = d.sisa_sks !== undefined ? parseInt(d.sisa_sks) : Math.max(0, targetSks - totalSks);

            document.getElementById('stat-ipk').textContent        = ipk.toFixed(2);
            document.getElementById('stat-total-sks').textContent  = totalSks;
            document.getElementById('stat-target-sks').textContent = targetSks;
            document.getElementById('stat-sisa-sks').textContent   = sisaSks;

            const trend = d.trend_ipk || d.ipk_history || [];
            renderTrendChart(trend.map(t => t.label || t.periode || ''), trend.map(t => Number(t.ipk || 0)));

            const sksPerSem = d.sks_per_semester || [];
            renderSksBarChart(sksPerSem.map(s => s.semester || s.label || ''), sksPerSem.map(s => parseInt(s.sks || 0)));

            renderDistChart(d.distribusi_nilai || d.grade_distribution || {});
        } else {
            renderTrendChart([], []);
            renderSksBarChart([], []);
            renderDistChart({});
        }
    } catch (e) {
        renderTrendChart([], []);
        renderSksBarChart([], []);
        renderDistChart({});
    }
}

function renderTrendChart(labels, values) {
    const ctx = document.getElementById('trendIpkChart').getContext('2d');
    if (trendChart) trendChart.destroy();
    const safeLabels = labels.length ? labels : ['-'];
    const safeValues = values.length ? values : [0];
    const grad = ctx.createLinearGradient(0, 0, 0, 200);
    grad.addColorStop(0, 'rgba(22,163,74,0.28)');
    grad.addColorStop(1, 'rgba(22,163,74,0)');

    trendChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: safeLabels,
            datasets: [{
                label: 'IPK',
                data: safeValues,
                borderColor: '#16a34a',
                backgroundColor: grad,
                borderWidth: 2.5,
                pointBackgroundColor: '#16a34a',
                pointRadius: 4,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { font: { family: 'Plus Jakarta Sans', size: 10 }, color: '#64748b' } },
                y: { min: 0, max: 4.0, grid: { color: '#f1f5f9' }, ticks: { stepSize: 0.5, font: { family: 'Plus Jakarta Sans', size: 10 }, color: '#64748b' } }
            }
        }
    });
}

function renderSksBarChart(labels, values) {
    const ctx = document.getElementById('sksBarChart').getContext('2d');
    if (sksBarChart) sksBarChart.destroy();
    const safeLabels = labels.length ? labels : ['-'];
    const safeValues = values.length ? values : [0];

    sksBarChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: safeLabels,
            datasets: [{
                label: 'SKS Lulus',
                data: safeValues,
                backgroundColor: '#15803d',
                borderRadius: 4,
                barPercentage: 0.55
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { font: { family: 'Plus Jakarta Sans', size: 10 }, color: '#64748b' } },
                y: { beginAtZero: true, suggestedMax: 25, grid: { color: '#f1f5f9' }, ticks: { stepSize: 5, font: { family: 'Plus Jakarta Sans', size: 10 }, color: '#64748b' } }
            }
        }
    });
}

function renderDistChart(dist) {
    const groups = {
        A: parseInt(dist.A || 0),
        B: parseInt(dist.B || 0),
        C: parseInt(dist.C || 0),
        D: parseInt(dist.D || 0),
        E: parseInt(dist.E || 0)
    };
    const totalSks = Object.values(groups).reduce((a, b) => a + b, 0);
    document.getElementById('dist-total-sks').textContent = totalSks;

    const colors = { A: '#16a34a', B: '#2563eb', C: '#eab308', D: '#f97316', E: '#dc2626' };
    document.getElementById('dist-legend').innerHTML = Object.keys(groups).map(k => {
        const pct = totalSks > 0 ? Math.round((groups[k] / totalSks) * 100) : 0;
        return `<div class="legend-row">
            <span class="legend-left"><span class="legend-box" style="background:${colors[k]};"></span> ${k} (${pct}%)</span>
            <span>${groups[k]} SKS</span>
        </div>`;
    }).join('');

    const ctx = document.getElementById('distChart').getContext('2d');
    if (distChart) distChart.destroy();
    const dataVals = totalSks > 0 ? [groups.A, groups.B, groups.C, groups.D, groups.E] : [1];
    const dataCols = totalSks > 0 ? Object.values(colors) : ['#e2e8f0'];

    distChart = new Chart(ctx, {
        type: 'doughnut',
        data: { datasets: [{ data: dataVals, backgroundColor: dataCols, borderWidth: 0 }] },
        options: {
            cutout: '70%', responsive: true, maintainAspectRatio: true,
            plugins: { legend: { display: false }, tooltip: { enabled: totalSks > 0 } }
        }
    });
}

function handleLogout() {
    if (confirm('Apakah Anda yakin ingin keluar dari sistem SI-AKAD?')) {
        fetch('/api/logout', { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf } })
            .finally(() => { window.location.href = '/login'; });
    }
}

loadAcademicData();
</script>
</body>
</html>
