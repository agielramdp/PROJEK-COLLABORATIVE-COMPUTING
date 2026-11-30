<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>KHS – SI-AKAD</title>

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
            display: flex; align-items: center; gap: 16px; margin-bottom: 22px;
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

        /* 4 Stat Cards */
        .stats-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 14px; margin-bottom: 22px;
        }
        .stat-card {
            background: #ecfdf5;
            border: 1px solid #d1fae5;
            border-radius: var(--radius);
            padding: 16px 18px;
            display: flex; align-items: center; gap: 14px;
        }
        .stat-icon {
            width: 42px; height: 42px; border-radius: 10px;
            background: var(--white); border: 1px solid #d1fae5;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
            color: var(--text-dark);
        }
        .stat-icon svg { width: 22px; height: 22px; }
        .stat-label { font-size: 11px; font-weight: 600; color: var(--text-mid); margin-bottom: 2px; }
        .stat-val { font-size: 20px; font-weight: 900; color: var(--text-dark); line-height: 1.1; }
        .stat-sub { font-size: 11px; color: var(--text-muted); font-weight: 500; margin-top: 2px; }

        /* Main Grid */
        .khs-layout {
            display: grid; grid-template-columns: 1fr 310px;
            gap: 20px; align-items: start;
        }

        /* KHS Main Card */
        .khs-card {
            background: var(--white); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 22px;
        }
        .khs-card-head {
            display: flex; align-items: center; gap: 12px; margin-bottom: 18px;
        }
        .khs-card-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: var(--green-100); color: var(--green-700);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .khs-card-icon svg { width: 22px; height: 22px; }
        .khs-card-head h2 { font-size: 18px; font-weight: 800; color: var(--text-dark); }
        .khs-card-head p { font-size: 12px; color: var(--text-muted); font-weight: 500; margin-top: 2px; }

        .khs-toolbar {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px; margin-bottom: 18px; flex-wrap: wrap;
        }
        .semester-select {
            padding: 9px 14px; border: 1px solid var(--border);
            border-radius: 8px; background: var(--white);
            font-family: inherit; font-size: 13px; font-weight: 600;
            color: var(--text-dark); cursor: pointer; outline: none; min-width: 210px;
        }
        .semester-select:focus { border-color: var(--green-500); }

        .khs-actions { display: flex; gap: 10px; }
        .btn-cetak {
            padding: 9px 18px; border-radius: 8px; border: none;
            background: var(--green-800); color: #fff;
            font-family: inherit; font-size: 12.5px; font-weight: 700;
            cursor: pointer; transition: background 0.15s;
        }
        .btn-cetak:hover { background: var(--green-900); }
        .btn-pdf {
            padding: 9px 18px; border-radius: 8px; border: none;
            background: #dc2626; color: #fff;
            font-family: inherit; font-size: 12.5px; font-weight: 700;
            cursor: pointer; transition: background 0.15s;
        }
        .btn-pdf:hover { background: #b91c1c; }

        /* Table */
        .table-wrap {
            border: 1px solid var(--border);
            border-radius: 10px; overflow: hidden;
        }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            padding: 12px 14px; text-align: left;
            font-size: 11.5px; font-weight: 700; color: var(--text-mid);
            background: #f8fafc; border-bottom: 1px solid var(--border);
        }
        tbody td {
            padding: 12px 14px; font-size: 13px;
            border-bottom: 1px solid #f1f5f9;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: var(--green-50); }
        .kode-mk { font-weight: 700; color: var(--text-mid); }
        .nama-mk { font-weight: 600; color: var(--text-dark); }
        .nilai-huruf { font-weight: 800; color: var(--green-700); }

        /* Right Charts */
        .charts-col { display: flex; flex-direction: column; gap: 18px; }
        .chart-card {
            background: var(--white); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 18px;
        }
        .chart-card-head {
            display: flex; align-items: center; gap: 8px;
            font-size: 13.5px; font-weight: 800; color: var(--text-dark);
            margin-bottom: 14px;
        }
        .chart-card-head svg { width: 17px; height: 17px; color: var(--green-600); }
        .trend-box { height: 170px; position: relative; }

        .dist-wrap {
            display: flex; align-items: center; gap: 14px;
        }
        .dist-donut-box { position: relative; width: 125px; height: 125px; flex-shrink: 0; }
        .dist-center {
            position: absolute; inset: 0;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            pointer-events: none;
        }
        .dist-center .val { font-size: 20px; font-weight: 900; color: var(--text-dark); line-height: 1; }
        .dist-center .lbl { font-size: 10px; font-weight: 600; color: var(--text-muted); margin-top: 2px; }

        .dist-legend { flex: 1; display: flex; flex-direction: column; gap: 7px; }
        .legend-row {
            display: flex; align-items: center; justify-content: space-between;
            font-size: 11.5px; font-weight: 600; color: var(--text-mid);
        }
        .legend-left { display: flex; align-items: center; gap: 6px; }
        .legend-box { width: 11px; height: 11px; border-radius: 3px; flex-shrink: 0; }

        /* Empty & loading */
        .empty-state { text-align: center; padding: 48px 20px; color: var(--text-muted); }
        .empty-state svg { width: 44px; height: 44px; margin-bottom: 12px; color: var(--border); }
        .empty-state h3 { font-size: 15px; font-weight: 700; color: var(--text-mid); margin-bottom: 4px; }
        .empty-state p { font-size: 12.5px; }
        .spinner {
            display: inline-block; width: 22px; height: 22px;
            border: 3px solid var(--green-200); border-top-color: var(--green-600);
            border-radius: 50%; animation: spin 0.7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .logout-btn {
            width: 100%; display: flex; align-items: center; gap: 8px;
            padding: 8px 12px; background: rgba(239,68,68,0.15); color: #fca5a5;
            border: none; border-radius: 8px; font-family: inherit;
            font-size: 13px; font-weight: 600; cursor: pointer;
        }
        .logout-btn:hover { background: rgba(239,68,68,0.25); }

        @media (max-width: 1100px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .khs-layout { grid-template-columns: 1fr; }
        }
        @media print {
            .sidebar, .topbar, .khs-actions, .charts-col { display: none !important; }
            .main-wrap { margin-left: 0; }
            .khs-layout { grid-template-columns: 1fr; }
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
        <a class="nav-item active" href="{{ route('mahasiswa.khs') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            Kartu Hasil Studi (KHS)
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.data-akademik') }}">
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
            <input type="text" placeholder="Cari mata kuliah..." id="search-input">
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
                <h1>KHS</h1>
                <div class="meta"><span id="meta-prodi">-</span> &nbsp;|&nbsp; NPM <span id="meta-npm">{{ Auth::user()->npm ?? '-' }}</span></div>
            </div>
        </div>

        <!-- 4 Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                </div>
                <div>
                    <div class="stat-label">IPS</div>
                    <div class="stat-val" id="stat-ips">0.00</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <div>
                    <div class="stat-label">IPK</div>
                    <div class="stat-val" id="stat-ipk">0.00</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                </div>
                <div>
                    <div class="stat-label">Total SKS</div>
                    <div class="stat-val" id="stat-sks-now">0</div>
                    <div class="stat-sub">saat ini</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div>
                    <div class="stat-label">Total SKS</div>
                    <div class="stat-val" id="stat-sks-total">0</div>
                    <div class="stat-sub">keseluruhan</div>
                </div>
            </div>
        </div>

        <!-- Main Layout -->
        <div class="khs-layout">
            <!-- Left: KHS Table -->
            <div class="khs-card">
                <div class="khs-card-head">
                    <div class="khs-card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    </div>
                    <div>
                        <h2>Kartu Hasil Studi (KHS)</h2>
                        <p>Lihat dan unduh KHS semester anda</p>
                    </div>
                </div>

                <div class="khs-toolbar">
                    <select class="semester-select" id="semester-select">
                        <option value="">Memuat semester...</option>
                    </select>
                    <div class="khs-actions">
                        <button type="button" class="btn-cetak" onclick="window.print()">Cetak KHS</button>
                        <button type="button" class="btn-pdf" onclick="downloadPdf()">Unduh PDF</button>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode MK</th>
                                <th>Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Nilai Angka</th>
                                <th>Nilai Huruf</th>
                            </tr>
                        </thead>
                        <tbody id="khs-table-body">
                            <tr>
                                <td colspan="6" style="text-align:center; padding:40px;">
                                    <div class="spinner"></div>
                                    <div style="margin-top:10px; color:var(--text-muted); font-size:13px;">Memuat data KHS...</div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Right: Trend IPK & Distribusi Nilai -->
            <div class="charts-col">
                <div class="chart-card">
                    <div class="chart-card-head">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                        Trend IPK
                    </div>
                    <div class="trend-box">
                        <canvas id="trendIpkChart"></canvas>
                    </div>
                </div>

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
        </div>
    </main>
</div>

<script>
const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
let allRows = [];
let trendChart = null;
let distChart  = null;

function escHtml(str) {
    return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

async function loadProfile() {
    try {
        const res = await fetch('/api/mahasiswa/profile', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }});
        if (!res.ok) return;
        const json = await res.json();
        const p = json.data || json;
        const name  = p.name || 'Mahasiswa';
        const npm   = p.npm || '-';
        const prodi = p.prodi || p.study_program || '-';
        const init  = name.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase() || 'M';

        document.getElementById('user-name').textContent   = name;
        document.getElementById('user-npm').textContent    = npm;
        document.getElementById('user-avatar').textContent = init;
        document.getElementById('meta-prodi').textContent  = prodi;
        document.getElementById('meta-npm').textContent    = npm;
    } catch (e) {}
}

async function loadSemesters() {
    const sel = document.getElementById('semester-select');
    try {
        const res = await fetch('/api/mahasiswa/semesters', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }});
        if (res.ok) {
            const json = await res.json();
            const sems = json.data || json || [];
            if (sems.length > 0) {
                sel.innerHTML = sems.map((s, i) => {
                    const val = s.id || s.value || i;
                    const lbl = s.name || s.label || s.nama || s;
                    return `<option value="${escHtml(val)}">${escHtml(lbl)}</option>`;
                }).join('');
            } else {
                sel.innerHTML = '<option value="">Belum ada semester</option>';
            }
        } else {
            sel.innerHTML = '<option value="current">Semester Berjalan</option>';
        }
    } catch (e) {
        sel.innerHTML = '<option value="current">Semester Berjalan</option>';
    }
    await loadKHS();
}

async function loadKHS() {
    const sem = document.getElementById('semester-select').value;
    const tbody = document.getElementById('khs-table-body');
    tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:40px;"><div class="spinner"></div><div style="margin-top:10px;color:var(--text-muted);font-size:13px;">Memuat data KHS...</div></td></tr>`;

    try {
        const url = '/api/mahasiswa/khs' + (sem ? '?semester=' + encodeURIComponent(sem) : '');
        const res = await fetch(url, { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }});
        if (!res.ok) {
            allRows = [];
            renderTable([]);
            renderTrendChart([], []);
            renderDistChart([]);
            return;
        }
        const json = await res.json();
        const d = json.data || json;

        allRows = Array.isArray(d) ? d : (d.courses || d.items || d.grades || []);

        const ips        = Number(d.ips ?? computeIPS(allRows));
        const ipk        = Number(d.ipk ?? 0);
        const sksNow     = d.total_sks_semester ?? allRows.reduce((s, r) => s + (parseInt(r.sks) || 0), 0);
        const sksTotal   = d.total_sks_keseluruhan ?? sksNow;

        document.getElementById('stat-ips').textContent       = ips.toFixed(2);
        document.getElementById('stat-ipk').textContent       = ipk.toFixed(2);
        document.getElementById('stat-sks-now').textContent   = sksNow;
        document.getElementById('stat-sks-total').textContent = sksTotal;

        renderTable(allRows);

        const trend = d.trend_ipk || d.ipk_history || [];
        renderTrendChart(trend.map(t => t.label || t.periode || ''), trend.map(t => Number(t.ipk || 0)));
        renderDistChart(allRows);
    } catch (e) {
        allRows = [];
        renderTable([]);
        renderTrendChart([], []);
        renderDistChart([]);
    }
}

function computeIPS(rows) {
    if (!rows || rows.length === 0) return 0;
    let bobot = 0, sks = 0;
    rows.forEach(r => {
        const s = parseInt(r.sks) || 0;
        const n = parseFloat(r.nilai_angka ?? r.grade_numeric ?? 0);
        bobot += s * n;
        sks += s;
    });
    return sks > 0 ? bobot / sks : 0;
}

function renderTable(rows) {
    const tbody = document.getElementById('khs-table-body');
    if (!rows || rows.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6">
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <h3>Belum Ada Data KHS</h3>
                <p>Data Kartu Hasil Studi untuk semester ini belum tersedia.</p>
            </div>
        </td></tr>`;
        return;
    }

    tbody.innerHTML = rows.map((r, i) => `
        <tr>
            <td>${i + 1}</td>
            <td class="kode-mk">${escHtml(r.kode_mk || r.course_code || '-')}</td>
            <td class="nama-mk">${escHtml(r.nama_mk || r.course_name || r.name || '-')}</td>
            <td>${r.sks ?? 0}</td>
            <td>${r.nilai_angka !== undefined ? Number(r.nilai_angka).toFixed(2) : '-'}</td>
            <td class="nilai-huruf">${escHtml(r.nilai_huruf || r.grade_letter || '-')}</td>
        </tr>
    `).join('');
}

function renderTrendChart(labels, values) {
    const ctx = document.getElementById('trendIpkChart').getContext('2d');
    if (trendChart) trendChart.destroy();

    const safeLabels = labels.length ? labels : ['-'];
    const safeValues = values.length ? values : [0];

    const grad = ctx.createLinearGradient(0, 0, 0, 170);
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

function renderDistChart(rows) {
    const groups = { A: 0, B: 0, C: 0, D: 0, E: 0 };
    let totalSks = 0;

    (rows || []).forEach(r => {
        const sks = parseInt(r.sks) || 0;
        const h = (r.nilai_huruf || r.grade_letter || '').toUpperCase();
        const key = h.startsWith('A') ? 'A' : h.startsWith('B') ? 'B' : h.startsWith('C') ? 'C' : h.startsWith('D') ? 'D' : h ? 'E' : null;
        if (key) {
            groups[key] += sks;
            totalSks += sks;
        }
    });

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

function downloadPdf() {
    const sem = document.getElementById('semester-select').value;
    window.open('/api/mahasiswa/khs/pdf' + (sem ? '?semester=' + encodeURIComponent(sem) : ''), '_blank');
}

document.getElementById('search-input').addEventListener('input', function () {
    const q = this.value.toLowerCase().trim();
    if (!q) { renderTable(allRows); return; }
    renderTable(allRows.filter(r =>
        (r.nama_mk || r.course_name || r.name || '').toLowerCase().includes(q) ||
        (r.kode_mk || r.course_code || '').toLowerCase().includes(q)
    ));
});

document.getElementById('semester-select').addEventListener('change', loadKHS);

function handleLogout() {
    if (confirm('Apakah Anda yakin ingin keluar dari sistem SI-AKAD?')) {
        fetch('/api/logout', { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf } })
            .finally(() => { window.location.href = '/login'; });
    }
}

loadProfile();
loadSemesters();
</script>
</body>
</html>
