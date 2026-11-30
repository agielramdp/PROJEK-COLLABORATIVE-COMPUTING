<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nilai â€“ SI-AKAD</title>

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
        .topbar-search svg  { width: 15px; height: 15px; color: var(--text-muted); flex-shrink: 0; }
        .notif-btn {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--bg); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--text-muted); position: relative;
        }
        .notif-dot { position: absolute; top: 6px; right: 6px; width: 8px; height: 8px; background: #ef4444; border-radius: 50%; border: 2px solid #fff; }
        .user-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--green-700); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700;
        }

        /* ===== PAGE CONTENT ===== */
        .page-content { padding: 24px 28px; flex: 1; }

        /* Page header */
        .page-header-row {
            display: flex; align-items: center; gap: 16px; margin-bottom: 20px;
        }
        .page-avatar {
            width: 56px; height: 56px; border-radius: 50%;
            background: #bfdbfe;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .page-avatar svg { width: 32px; height: 32px; color: #2563eb; }
        .page-titles h1 { font-size: 26px; font-weight: 900; letter-spacing: -0.5px; }
        .page-titles .meta { font-size: 13px; color: var(--text-muted); font-weight: 500; margin-top: 3px; }

        /* Stat cards */
        .stat-cards {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 14px; margin-bottom: 24px;
        }
        .stat-card {
            background: var(--white); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 16px 18px;
            display: flex; align-items: center; gap: 14px;
        }
        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .stat-icon svg { width: 24px; height: 24px; }
        .stat-icon.blue   { background: #dbeafe; color: #2563eb; }
        .stat-icon.green  { background: var(--green-100); color: var(--green-700); }
        .stat-icon.orange { background: #fef3c7; color: #d97706; }
        .stat-icon.star   { background: #d1fae5; color: #059669; }

        .stat-label { font-size: 11px; font-weight: 600; color: var(--text-muted); margin-bottom: 4px; }
        .stat-value { font-size: 20px; font-weight: 900; color: var(--text-dark); line-height: 1; }
        .stat-badge {
            display: inline-block; margin-top: 4px;
            padding: 2px 8px; border-radius: 20px;
            font-size: 11px; font-weight: 700;
            background: var(--green-100); color: var(--green-700);
        }

        /* Main layout: left content + right panel */
        .content-layout {
            display: grid; grid-template-columns: 1fr 280px;
            gap: 20px; align-items: start;
        }

        /* Tab switcher */
        .tab-row {
            display: flex; gap: 0; margin-bottom: 18px;
            border-bottom: 2px solid var(--border);
        }
        .tab-btn {
            padding: 10px 20px; border: none; background: transparent;
            font-family: inherit; font-size: 13px; font-weight: 600;
            color: var(--text-muted); cursor: pointer;
            border-bottom: 2px solid transparent; margin-bottom: -2px;
            display: flex; align-items: center; gap: 7px; transition: all 0.15s;
        }
        .tab-btn svg { width: 16px; height: 16px; }
        .tab-btn.active { color: var(--green-700); border-bottom-color: var(--green-600); }
        .tab-btn:hover { color: var(--text-dark); }

        /* Filters */
        .filter-row {
            display: flex; gap: 10px; margin-bottom: 16px; flex-wrap: wrap; align-items: center;
        }
        .filter-select {
            padding: 8px 12px; border: 1px solid var(--border);
            border-radius: 8px; background: var(--white);
            font-family: inherit; font-size: 13px; font-weight: 600;
            cursor: pointer; outline: none; color: var(--text-dark);
        }
        .filter-select:focus { border-color: var(--green-500); }
        .search-wrap {
            display: flex; align-items: center; gap: 8px;
            background: var(--white); border: 1px solid var(--border);
            border-radius: 8px; padding: 8px 12px; flex: 1; min-width: 180px;
        }
        .search-wrap svg { width: 15px; height: 15px; color: var(--text-muted); }
        .search-wrap input { border: none; background: transparent; outline: none; font-family: inherit; font-size: 13px; width: 100%; }

        /* Grade table */
        .table-wrap {
            background: var(--white); border: 1px solid var(--border);
            border-radius: var(--radius); overflow: hidden;
        }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            padding: 11px 14px; text-align: left;
            font-size: 11px; font-weight: 700; color: var(--text-muted);
            text-transform: uppercase; letter-spacing: 0.5px;
            background: #f8fafc; border-bottom: 1px solid var(--border);
        }
        tbody td {
            padding: 12px 14px; font-size: 13px;
            border-bottom: 1px solid var(--border);
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: var(--green-50); }

        .kode-mk { font-weight: 700; color: var(--text-mid); }
        .nama-mk { font-weight: 600; color: var(--text-dark); }

        .status-lulus {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 3px 10px; border-radius: 20px;
            background: var(--green-100); color: var(--green-700);
            font-size: 11px; font-weight: 700;
        }
        .status-tidak-lulus {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 3px 10px; border-radius: 20px;
            background: #fee2e2; color: #991b1b;
            font-size: 11px; font-weight: 700;
        }

        /* Pagination */
        .pagination-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 16px; border-top: 1px solid var(--border);
            font-size: 13px; color: var(--text-muted);
        }
        .page-btns { display: flex; gap: 4px; }
        .page-btn {
            width: 30px; height: 30px; border-radius: 6px;
            border: 1px solid var(--border); background: var(--white);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 12px; font-weight: 600;
            color: var(--text-mid); transition: all 0.15s;
        }
        .page-btn:hover { background: var(--green-50); border-color: var(--green-300); }
        .page-btn.active { background: var(--green-600); border-color: var(--green-600); color: #fff; }
        .page-btn svg { width: 14px; height: 14px; }

        /* Right panel */
        .right-panel { display: flex; flex-direction: column; gap: 16px; }

        .ipk-card {
            background: var(--white); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 20px;
        }
        .ipk-card h3 { font-size: 14px; font-weight: 800; color: var(--text-dark); margin-bottom: 16px; }
        .ipk-chart-wrap { position: relative; width: 160px; height: 160px; margin: 0 auto 12px; }
        .ipk-chart-wrap canvas { width: 100% !important; height: 100% !important; }
        .ipk-center {
            position: absolute; inset: 0;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            pointer-events: none;
        }
        .ipk-value { font-size: 28px; font-weight: 900; color: var(--green-700); letter-spacing: -0.5px; }
        .ipk-label { font-size: 11px; font-weight: 600; color: var(--text-muted); }
        .ipk-status {
            background: var(--green-50); border: 1px solid var(--green-200);
            border-radius: 10px; padding: 10px 12px;
            font-size: 12px; color: var(--green-700); font-weight: 600;
            text-align: center; margin-top: 4px; line-height: 1.4;
        }

        .grade-scale-card {
            background: var(--white); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 18px;
        }
        .grade-scale-card h3 { font-size: 13px; font-weight: 800; color: var(--text-dark); margin-bottom: 12px; }
        .grade-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 6px 0; border-bottom: 1px solid var(--border); font-size: 12px;
        }
        .grade-row:last-child { border-bottom: none; }
        .grade-letter { font-weight: 800; color: var(--text-dark); min-width: 24px; }
        .grade-range  { color: var(--text-muted); font-weight: 500; flex: 1; text-align: center; }
        .grade-desc   { font-weight: 600; color: var(--text-mid); text-align: right; }

        /* Tab panels */
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        /* Empty + loading */
        .empty-state {
            text-align: center; padding: 50px 20px; color: var(--text-muted);
        }
        .empty-state svg { width: 48px; height: 48px; margin-bottom: 14px; color: var(--border); }
        .empty-state h3 { font-size: 16px; font-weight: 700; margin-bottom: 6px; color: var(--text-mid); }
        .spinner {
            display: inline-block; width: 20px; height: 20px;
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
        <a class="nav-item active" href="{{ route('mahasiswa.nilai') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            Nilai
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.khs') }}">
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

    <!-- TOPBAR -->
    <header class="topbar">
        <div style="flex:1;">
            <div style="font-size:12px;font-weight:600;color:var(--text-muted);">Universitas Informatika &amp; Komputer</div>
            <div style="display:flex;align-items:baseline;gap:12px;">
                <div style="font-size:26px;font-weight:900;color:var(--text-dark);letter-spacing:-0.5px;">Nilai</div>
                <div style="font-size:13px;color:var(--text-muted);">S1 Sistem Informasi &nbsp;|&nbsp; NPM <span id="topbar-npm">-</span></div>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:12px;">
            <div class="topbar-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" placeholder="Cari mata kuliah" id="search-input">
            </div>
            <div class="notif-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <div class="notif-dot"></div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <div class="user-avatar" id="user-avatar">AA</div>
                <span style="font-size:13px;font-weight:600;" id="user-name">Mahasiswa</span>
                <svg style="width:14px;height:14px;color:var(--text-muted);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
        </div>
    </header>

    <!-- PAGE CONTENT -->
    <main class="page-content">

        <!-- Page header -->
        <div class="page-header-row">
            <div class="page-avatar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="page-titles">
                <h1>Nilai</h1>
                <div class="meta">S1 Sistem Informasi &nbsp;|&nbsp; NPM <span id="page-npm">-</span></div>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="stat-cards">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                </div>
                <div>
                    <div class="stat-label">Total Mata Kuliah Semester Ini</div>
                    <div class="stat-value" id="stat-total">0 MK</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div>
                    <div class="stat-label">Mata Kuliah Lulus</div>
                    <div class="stat-value" id="stat-lulus">0 MK</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div>
                    <div class="stat-label">Mata Kuliah Belum Lulus</div>
                    <div class="stat-value" id="stat-belum">0 MK</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon star">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>
                <div>
                    <div class="stat-label">IP Semester Ini</div>
                    <div class="stat-value" id="stat-ips">0.00</div>
                    <div class="stat-badge" id="stat-predikat">-</div>
                </div>
            </div>
        </div>

        <!-- Main layout -->
        <div class="content-layout">

            <!-- Left: table area -->
            <div>
                <!-- Tabs -->
                <div class="tab-row">
                    <button class="tab-btn active" onclick="switchTab('jadwal')" id="tab-jadwal">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Jadwal Perkuliahan
                    </button>
                    <button class="tab-btn" onclick="switchTab('riwayat')" id="tab-riwayat">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                        Riwayat Nilai
                    </button>
                </div>

                <!-- Panel: Jadwal Perkuliahan (nilai semester ini) -->
                <div class="tab-panel active" id="panel-jadwal">
                    <!-- Filters -->
                    <div class="filter-row">
                        <select class="filter-select" id="semester-select">
                            <option value="">Memuat semester...</option>
                        </select>
                        <select class="filter-select" id="prodi-select">
                            <option value="">Semua Prodi</option>
                        </select>
                        <div class="search-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="text" placeholder="Cari Mata Kuliah..." id="table-search">
                        </div>
                    </div>

                    <!-- Table -->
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
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="grade-table-body">
                                <tr>
                                    <td colspan="7" style="text-align:center; padding:40px;">
                                        <div class="spinner"></div>
                                        <div style="margin-top:10px; color:var(--text-muted); font-size:13px;">Memuat data nilai...</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="pagination-row">
                            <span id="pagination-info">Memuat data...</span>
                            <div class="page-btns" id="page-btns"></div>
                        </div>
                    </div>
                </div>

                <!-- Panel: Riwayat Nilai -->
                <div class="tab-panel" id="panel-riwayat">
                    <!-- Filters for riwayat -->
                    <div class="filter-row">
                        <select class="filter-select" id="riwayat-semester-select">
                            <option value="">Semua Semester</option>
                        </select>
                        <div class="search-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="text" placeholder="Cari Mata Kuliah..." id="riwayat-search">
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
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="riwayat-table-body">
                                <tr>
                                    <td colspan="7" style="text-align:center; padding:40px;">
                                        <div class="spinner"></div>
                                        <div style="margin-top:10px; color:var(--text-muted); font-size:13px;">Memuat riwayat nilai...</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="pagination-row">
                            <span id="riwayat-pagination-info">Memuat data...</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right panel -->
            <div class="right-panel">
                <!-- IPK Card -->
                <div class="ipk-card">
                    <h3>Indeks Prestasi Kumulatif</h3>
                    <div class="ipk-chart-wrap">
                        <canvas id="ipkChart"></canvas>
                        <div class="ipk-center">
                            <div class="ipk-value" id="ipk-value">-</div>
                            <div class="ipk-label">IPK</div>
                        </div>
                    </div>
                    <div class="ipk-status" id="ipk-status-text">
                        Memuat data IPK...
                    </div>
                </div>

                <!-- Grade scale -->
                <div class="grade-scale-card">
                    <h3>Keterangan Nilai Huruf</h3>
                    <div class="grade-row"><span class="grade-letter">A</span><span class="grade-range">4.00â€“3.75</span><span class="grade-desc">Sangat Baik</span></div>
                    <div class="grade-row"><span class="grade-letter">A-</span><span class="grade-range">3.75â€“3.50</span><span class="grade-desc">Baik</span></div>
                    <div class="grade-row"><span class="grade-letter">B</span><span class="grade-range">3.49â€“3.25</span><span class="grade-desc">Cukup Baik</span></div>
                    <div class="grade-row"><span class="grade-letter">B+</span><span class="grade-range">3.24â€“3.00</span><span class="grade-desc">Baik</span></div>
                    <div class="grade-row"><span class="grade-letter">C</span><span class="grade-range">2.99â€“2.50</span><span class="grade-desc">Kurang</span></div>
                    <div class="grade-row"><span class="grade-letter">C+</span><span class="grade-range">2.49â€“2.00</span><span class="grade-desc">Kurang</span></div>
                    <div class="grade-row"><span class="grade-letter">D</span><span class="grade-range">1.99â€“1.00</span><span class="grade-desc">Tidak Lulus</span></div>
                    <div class="grade-row"><span class="grade-letter">E</span><span class="grade-range">0.00</span><span class="grade-desc">Tidak Lulus</span></div>
                </div>
            </div>
        </div>

    </main>
</div>

<script>
const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

let allGrades     = [];
let filteredGrades = [];
let currentPage   = 1;
const perPage     = 10;
let ipkChart      = null;
let activeTab     = 'jadwal';

// ===== Profile =====
async function loadProfile() {
    try {
        const res = await fetch('/api/mahasiswa/profile', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }});
        if (res.ok) {
            const data = await res.json();
            const npm  = data.npm  || data.data?.npm  || '-';
            const name = data.name || data.data?.name || 'Mahasiswa';
            document.getElementById('topbar-npm').textContent = npm;
            document.getElementById('page-npm').textContent   = npm;
            document.getElementById('user-name').textContent  = name;
            const initials = name.split(' ').map(w=>w[0]).join('').substring(0,2).toUpperCase();
            document.getElementById('user-avatar').textContent = initials;
        }
    } catch(e) {}
}

// ===== Load semesters =====
async function loadSemesters() {
    try {
        const res = await fetch('/api/mahasiswa/semesters', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }});
        const sel  = document.getElementById('semester-select');
        const sel2 = document.getElementById('riwayat-semester-select');

        if (res.ok) {
            const data = await res.json();
            const sems = data.data || data || [];
            if (sems.length > 0) {
                const opts = sems.map((s,i) => {
                    const val   = s.id || s.value || i;
                    const label = s.name || s.label || s.nama || s;
                    return `<option value="${val}">${escHtml(label)}</option>`;
                }).join('');
                sel.innerHTML  = opts;
                sel2.innerHTML = '<option value="">Semua Semester</option>' + opts;
            } else {
                sel.innerHTML  = '<option value="current">Semester Ganjil 2026/2027</option>';
                sel2.innerHTML = '<option value="">Semua Semester</option><option value="current">Semester Ganjil 2026/2027</option>';
            }
        } else {
            sel.innerHTML  = '<option value="current">Semester Ganjil 2026/2027</option>';
            sel2.innerHTML = '<option value="">Semua Semester</option>';
        }
    } catch(e) {
        document.getElementById('semester-select').innerHTML  = '<option value="current">Semester Ganjil 2026/2027</option>';
    }
    await loadGrades();
    await loadIPK();
}

// ===== Load grades =====
async function loadGrades() {
    const semVal = document.getElementById('semester-select').value;
    const tbody  = document.getElementById('grade-table-body');
    tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;padding:40px;"><div class="spinner"></div><div style="margin-top:10px;color:var(--text-muted);font-size:13px;">Memuat data nilai...</div></td></tr>`;

    try {
        const url = '/api/mahasiswa/grades' + (semVal ? '?semester=' + encodeURIComponent(semVal) : '');
        const res = await fetch(url, { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }});
        if (res.ok) {
            const data = await res.json();
            allGrades = data.data || data.grades || data || [];
        } else {
            allGrades = [];
        }
    } catch(e) {
        allGrades = [];
    }

    // Compute stats
    const total  = allGrades.length;
    const lulus  = allGrades.filter(g => isLulus(g)).length;
    const belum  = total - lulus;
    const ips    = computeIPS(allGrades);
    const predikat = getPredikat(ips);

    document.getElementById('stat-total').textContent  = total + ' MK';
    document.getElementById('stat-lulus').textContent  = lulus + ' MK';
    document.getElementById('stat-belum').textContent  = belum + ' MK';
    document.getElementById('stat-ips').textContent    = ips.toFixed(2);
    document.getElementById('stat-predikat').textContent = predikat;

    filteredGrades = [...allGrades];
    currentPage = 1;
    renderTable();
}

// ===== Compute IPS =====
function computeIPS(grades) {
    if (!grades || grades.length === 0) return 0;
    let totalBobot = 0, totalSKS = 0;
    grades.forEach(g => {
        const sks   = parseInt(g.sks) || 0;
        const nilaiA = parseFloat(g.nilai_angka || g.grade_numeric || g.score || 0);
        totalBobot += sks * nilaiA;
        totalSKS   += sks;
    });
    return totalSKS > 0 ? totalBobot / totalSKS : 0;
}

function isLulus(g) {
    const huruf = (g.nilai_huruf || g.grade_letter || '').toUpperCase();
    return !['D','E',''].includes(huruf) && huruf !== '';
}

function getPredikat(ips) {
    if (ips >= 3.75) return 'Sangat Baik';
    if (ips >= 3.50) return 'Baik';
    if (ips >= 3.25) return 'Cukup Baik';
    if (ips >= 3.00) return 'Baik';
    if (ips >= 2.50) return 'Kurang';
    return 'Tidak Lulus';
}

// ===== Load IPK =====
async function loadIPK() {
    try {
        const res = await fetch('/api/mahasiswa/ipk', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }});
        let ipk = 0;
        if (res.ok) {
            const data = await res.json();
            ipk = parseFloat(data.ipk || data.data?.ipk || data.value || 0);
        }
        renderIPKChart(ipk);
    } catch(e) {
        renderIPKChart(0);
    }
}

// ===== Render IPK chart =====
function renderIPKChart(ipk) {
    document.getElementById('ipk-value').textContent = ipk.toFixed(2);
    const predikat = getPredikat(ipk);
    document.getElementById('ipk-status-text').innerHTML =
        `IPK Anda berada pada kategori <strong>${predikat}</strong>. Tetap Pertahankan Prestasi Anda!`;

    const ctx = document.getElementById('ipkChart').getContext('2d');
    if (ipkChart) ipkChart.destroy();

    const pct  = Math.min(ipk / 4.0, 1);
    const rem  = 1 - pct;

    ipkChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [pct, rem],
                backgroundColor: ['#16a34a', '#e2e8f0'],
                borderWidth: 0,
                borderRadius: 6,
            }]
        },
        options: {
            cutout: '75%',
            responsive: true,
            maintainAspectRatio: true,
            plugins: { legend: { display: false }, tooltip: { enabled: false } },
            animation: { animateRotate: true, duration: 800 }
        }
    });
}

// ===== Render table =====
function renderTable() {
    const tbody = document.getElementById('grade-table-body');
    const start = (currentPage - 1) * perPage;
    const pageData = filteredGrades.slice(start, start + perPage);

    if (filteredGrades.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7">
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                <h3>Belum Ada Data Nilai</h3>
                <p>Belum ada nilai yang tersedia untuk semester ini.</p>
            </div>
        </td></tr>`;
        document.getElementById('pagination-info').textContent = 'Tidak ada data';
        document.getElementById('page-btns').innerHTML = '';
        return;
    }

    tbody.innerHTML = pageData.map((g, i) => {
        const kode   = g.kode_mk || g.course_code || '-';
        const nama   = g.nama_mk || g.course_name || g.name || '-';
        const sks    = g.sks || 0;
        const angka  = g.nilai_angka !== undefined ? parseFloat(g.nilai_angka || 0).toFixed(2) : '-';
        const huruf  = g.nilai_huruf || g.grade_letter || '-';
        const lulus  = isLulus(g);
        const badge  = lulus
            ? `<span class="status-lulus">âœ“ Lulus</span>`
            : `<span class="status-tidak-lulus">âœ— Belum Lulus</span>`;
        return `<tr>
            <td>${start + i + 1}</td>
            <td class="kode-mk">${escHtml(kode)}</td>
            <td class="nama-mk">${escHtml(nama)}</td>
            <td>${sks} SKS</td>
            <td>${angka}</td>
            <td style="font-weight:700;">${escHtml(huruf)}</td>
            <td>${badge}</td>
        </tr>`;
    }).join('');

    // Pagination info
    const totalPages = Math.ceil(filteredGrades.length / perPage);
    document.getElementById('pagination-info').textContent =
        `Menampilkan ${start + 1} â€“ ${Math.min(start + perPage, filteredGrades.length)} dari ${filteredGrades.length} Mata Kuliah`;

    // Pagination buttons
    let btnsHtml = `<button class="page-btn" onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
    </button>`;
    for (let p = 1; p <= totalPages; p++) {
        btnsHtml += `<button class="page-btn${p === currentPage ? ' active' : ''}" onclick="changePage(${p})">${p}</button>`;
    }
    btnsHtml += `<button class="page-btn" onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
    </button>`;
    document.getElementById('page-btns').innerHTML = btnsHtml;
}

function changePage(p) {
    const totalPages = Math.ceil(filteredGrades.length / perPage);
    if (p < 1 || p > totalPages) return;
    currentPage = p;
    renderTable();
}

// ===== Riwayat =====
async function loadRiwayat() {
    const semVal = document.getElementById('riwayat-semester-select').value;
    const tbody  = document.getElementById('riwayat-table-body');
    tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;padding:40px;"><div class="spinner"></div><div style="margin-top:10px;color:var(--text-muted);font-size:13px;">Memuat riwayat nilai...</div></td></tr>`;

    try {
        const url = '/api/mahasiswa/grades/history' + (semVal ? '?semester=' + encodeURIComponent(semVal) : '');
        const res = await fetch(url, { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }});
        let grades = [];
        if (res.ok) {
            const data = await res.json();
            grades = data.data || data.grades || data || [];
        }
        renderRiwayat(grades);
    } catch(e) {
        renderRiwayat([]);
    }
}

function renderRiwayat(grades) {
    const tbody = document.getElementById('riwayat-table-body');
    if (grades.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg><h3>Belum Ada Riwayat Nilai</h3><p>Belum ada riwayat nilai yang tersedia.</p></div></td></tr>`;
        document.getElementById('riwayat-pagination-info').textContent = 'Tidak ada data';
        return;
    }
    tbody.innerHTML = grades.map((g, i) => {
        const kode  = g.kode_mk || g.course_code || '-';
        const nama  = g.nama_mk || g.course_name || g.name || '-';
        const sks   = g.sks || 0;
        const angka = g.nilai_angka !== undefined ? parseFloat(g.nilai_angka || 0).toFixed(2) : '-';
        const huruf = g.nilai_huruf || g.grade_letter || '-';
        const lulus = isLulus(g);
        const badge = lulus
            ? `<span class="status-lulus">âœ“ Lulus</span>`
            : `<span class="status-tidak-lulus">âœ— Belum Lulus</span>`;
        return `<tr>
            <td>${i + 1}</td>
            <td class="kode-mk">${escHtml(kode)}</td>
            <td class="nama-mk">${escHtml(nama)}</td>
            <td>${sks} SKS</td>
            <td>${angka}</td>
            <td style="font-weight:700;">${escHtml(huruf)}</td>
            <td>${badge}</td>
        </tr>`;
    }).join('');
    document.getElementById('riwayat-pagination-info').textContent =
        `Menampilkan 1 â€“ ${grades.length} dari ${grades.length} Mata Kuliah`;
}

// ===== Tab switch =====
function switchTab(tab) {
    activeTab = tab;
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    document.getElementById('panel-' + tab).classList.add('active');
    if (tab === 'riwayat') loadRiwayat();
}

// ===== Search + filter =====
document.getElementById('table-search').addEventListener('input', function () {
    const q = this.value.toLowerCase().trim();
    filteredGrades = q
        ? allGrades.filter(g => (g.nama_mk||g.course_name||g.name||'').toLowerCase().includes(q)
                             || (g.kode_mk||g.course_code||'').toLowerCase().includes(q))
        : [...allGrades];
    currentPage = 1;
    renderTable();
});

document.getElementById('riwayat-search').addEventListener('input', function () {
    // Re-filter riwayat â€” just reload
    loadRiwayat();
});

document.getElementById('semester-select').addEventListener('change', loadGrades);
document.getElementById('riwayat-semester-select').addEventListener('change', loadRiwayat);

function escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

function handleLogout() {
    if (confirm('Apakah Anda yakin ingin keluar dari sistem SI-AKAD?')) {
        fetch('/api/logout', { method:'POST', headers:{'Accept':'application/json','X-CSRF-TOKEN':csrf}})
            .finally(() => { window.location.href = '/login'; });
    }
}

// ===== INIT =====
loadProfile();
loadSemesters();
</script>
</body>
</html>


