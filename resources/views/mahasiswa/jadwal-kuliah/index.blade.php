<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jadwal Kuliah â€“ SI-AKAD</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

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
            color: rgba(255,255,255,0.6);
            text-decoration: none; border-radius: 8px; margin: 2px 10px;
            transition: all 0.18s ease;
        }
        .nav-item svg { width: 17px; height: 17px; flex-shrink: 0; }
        .nav-item:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .nav-item.active {
            background: var(--green-600); color: #fff;
            font-weight: 700; box-shadow: 0 4px 12px rgba(22,163,74,0.3);
        }

        /* ===== MAIN ===== */
        .main-wrap {
            margin-left: var(--sidebar-w);
            flex: 1; min-height: 100vh;
            display: flex; flex-direction: column;
        }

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
            border-radius: 8px; padding: 8px 12px; min-width: 200px;
        }
        .topbar-search input {
            border: none; background: transparent; outline: none;
            font-family: inherit; font-size: 13px; width: 100%;
        }
        .topbar-search svg { width: 15px; height: 15px; color: var(--text-muted); flex-shrink: 0; }
        .notif-btn {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--bg); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--text-muted); position: relative;
        }
        .notif-dot {
            position: absolute; top: 6px; right: 6px;
            width: 8px; height: 8px; background: #ef4444;
            border-radius: 50%; border: 2px solid var(--white);
        }
        .user-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--green-700); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; cursor: pointer;
        }

        /* ===== PAGE CONTENT ===== */
        .page-content { padding: 24px 28px; flex: 1; }

        /* Page header */
        .page-header-row {
            display: flex; align-items: center; gap: 16px;
            margin-bottom: 20px;
        }
        .page-avatar {
            width: 56px; height: 56px; border-radius: 50%;
            background: #bfdbfe;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .page-avatar svg { width: 32px; height: 32px; color: #2563eb; }
        .page-titles h1 { font-size: 26px; font-weight: 900; color: var(--text-dark); letter-spacing: -0.5px; }
        .page-titles .meta { font-size: 13px; color: var(--text-muted); font-weight: 500; margin-top: 3px; }

        /* Breadcrumb */
        .breadcrumb {
            display: flex; align-items: center; gap: 6px;
            font-size: 13px; color: var(--text-muted);
            margin-bottom: 16px;
        }
        .breadcrumb a { color: var(--text-muted); text-decoration: none; }
        .breadcrumb a:hover { color: var(--green-600); }
        .breadcrumb svg { width: 13px; height: 13px; }

        /* Section title */
        .section-title-row {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 16px;
        }
        .section-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: var(--green-100);
            display: flex; align-items: center; justify-content: center;
        }
        .section-icon svg { width: 20px; height: 20px; color: var(--green-700); }
        .section-title-text h2 { font-size: 17px; font-weight: 800; color: var(--text-dark); }
        .section-title-text p  { font-size: 12px; color: var(--text-muted); font-weight: 500; }

        /* Controls row */
        .controls-row {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 16px; flex-wrap: wrap;
        }
        .semester-select {
            padding: 8px 12px;
            border: 1px solid var(--border); border-radius: 8px;
            background: var(--white); font-family: inherit;
            font-size: 13px; font-weight: 600; cursor: pointer; outline: none;
            color: var(--text-dark);
        }
        .semester-select:focus { border-color: var(--green-500); }

        .view-toggle {
            display: flex; border: 1px solid var(--border);
            border-radius: 8px; overflow: hidden; margin-left: auto;
        }
        .view-btn {
            padding: 8px 14px; border: none; background: var(--white);
            font-family: inherit; font-size: 13px; font-weight: 600;
            cursor: pointer; color: var(--text-muted);
            display: flex; align-items: center; gap: 6px;
            transition: all 0.15s;
        }
        .view-btn svg { width: 15px; height: 15px; }
        .view-btn.active { background: var(--green-600); color: #fff; }
        .view-btn:first-child { border-right: 1px solid var(--border); }

        /* Week nav */
        .week-nav {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 16px;
        }
        .week-nav-btn {
            width: 32px; height: 32px; border-radius: 50%;
            border: 1px solid var(--border); background: var(--white);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--text-mid);
            transition: all 0.15s;
        }
        .week-nav-btn:hover { background: var(--green-50); border-color: var(--green-300); }
        .week-nav-btn svg { width: 14px; height: 14px; }
        .week-label {
            font-size: 14px; font-weight: 700; color: var(--text-dark);
            min-width: 160px; text-align: center;
        }
        .today-btn {
            padding: 7px 18px; background: var(--green-600);
            color: #fff; border: none; border-radius: 8px;
            font-family: inherit; font-size: 13px; font-weight: 700;
            cursor: pointer; transition: background 0.15s;
        }
        .today-btn:hover { background: var(--green-700); }

        /* Calendar Grid */
        .calendar-wrap {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            margin-bottom: 24px;
        }
        .cal-header {
            display: grid;
            grid-template-columns: 60px repeat(5, 1fr);
            border-bottom: 1px solid var(--border);
            background: var(--green-50);
        }
        .cal-header-cell {
            padding: 12px 10px; text-align: center;
            font-size: 12px; font-weight: 700; color: var(--text-mid);
            border-right: 1px solid var(--border);
        }
        .cal-header-cell:last-child { border-right: none; }
        .cal-header-cell.time-cell { color: var(--text-muted); font-weight: 500; }
        .cal-header-cell .day-name { font-size: 12px; font-weight: 700; }
        .cal-header-cell .day-date {
            font-size: 11px; color: var(--text-muted); font-weight: 500; margin-top: 2px;
        }
        .cal-header-cell.today-col { background: var(--green-100); }

        .cal-body { }
        .cal-row {
            display: grid;
            grid-template-columns: 60px repeat(5, 1fr);
            border-bottom: 1px solid var(--border);
            min-height: 80px;
        }
        .cal-row:last-child { border-bottom: none; }
        .cal-cell {
            border-right: 1px solid var(--border);
            padding: 6px;
            vertical-align: top;
            position: relative;
        }
        .cal-cell:last-child { border-right: none; }
        .cal-time-cell {
            display: flex; align-items: flex-start; justify-content: center;
            padding: 10px 4px 0;
            font-size: 11px; font-weight: 700; color: var(--text-muted);
        }

        .cal-event {
            background: var(--green-50);
            border: 1px solid var(--green-200);
            border-left: 3px solid var(--green-600);
            border-radius: 6px;
            padding: 6px 8px;
            font-size: 11px;
            cursor: pointer;
            transition: box-shadow 0.15s;
        }
        .cal-event:hover { box-shadow: 0 2px 8px rgba(22,163,74,0.2); }
        .cal-event .ev-name { font-weight: 700; color: var(--text-dark); line-height: 1.3; margin-bottom: 3px; }
        .cal-event .ev-time { color: var(--text-muted); display: flex; align-items: center; gap: 3px; }
        .cal-event .ev-time svg { width: 10px; height: 10px; }
        .cal-event .ev-dosen { color: var(--text-muted); display: flex; align-items: center; gap: 3px; margin-top: 2px; }
        .cal-event .ev-dosen svg { width: 10px; height: 10px; }

        /* List view */
        .list-view { display: none; flex-direction: column; gap: 10px; margin-bottom: 24px; }
        .list-event {
            background: var(--white); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 14px 18px;
            display: flex; align-items: center; gap: 16px;
        }
        .list-event-day {
            min-width: 60px; text-align: center;
        }
        .list-event-day .day-name { font-size: 12px; font-weight: 700; color: var(--green-700); }
        .list-event-day .day-date { font-size: 11px; color: var(--text-muted); }
        .list-event-info { flex: 1; }
        .list-event-info .ev-name { font-size: 14px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px; }
        .list-event-meta { font-size: 12px; color: var(--text-muted); display: flex; gap: 12px; flex-wrap: wrap; }
        .list-event-meta span { display: flex; align-items: center; gap: 4px; }
        .list-event-meta svg { width: 12px; height: 12px; }

        .ev-type-badge {
            padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;
        }
        .ev-type-badge.teori    { background: var(--green-100); color: var(--green-700); }
        .ev-type-badge.praktik  { background: #fef3c7; color: #92400e; }
        .ev-type-badge.online   { background: #ede9fe; color: #6d28d9; }

        /* Upcoming section */
        .upcoming-section { margin-top: 8px; }
        .upcoming-section h3 {
            font-size: 15px; font-weight: 800; color: var(--text-dark);
            margin-bottom: 12px; display: flex; align-items: center; gap: 8px;
        }
        .upcoming-section h3 svg { width: 18px; height: 18px; color: var(--green-600); }

        .legend-row {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 12px; flex-wrap: wrap;
        }
        .legend-item { display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; }
        .legend-dot { width: 12px; height: 12px; border-radius: 3px; }
        .legend-dot.teori   { background: var(--green-500); }
        .legend-dot.praktik { background: #f59e0b; }
        .legend-dot.online  { background: #8b5cf6; }

        .upcoming-card {
            background: var(--white); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 14px 18px;
            display: flex; align-items: center; gap: 16px;
            margin-bottom: 8px;
        }
        .upcoming-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: var(--green-100);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .upcoming-icon svg { width: 18px; height: 18px; color: var(--green-700); }
        .upcoming-info { flex: 1; }
        .upcoming-name { font-size: 14px; font-weight: 700; color: var(--text-dark); }
        .upcoming-meta { font-size: 12px; color: var(--text-muted); margin-top: 3px; display: flex; gap: 10px; flex-wrap: wrap; }
        .upcoming-meta span { display: flex; align-items: center; gap: 4px; }
        .upcoming-meta svg { width: 12px; height: 12px; }

        .status-badge {
            padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700;
        }
        .status-badge.soon    { background: #d1fae5; color: #065f46; }
        .status-badge.today   { background: #fef3c7; color: #92400e; }

        /* Empty + loading */
        .empty-state {
            text-align: center; padding: 50px 20px; color: var(--text-muted);
        }
        .empty-state svg { width: 48px; height: 48px; margin-bottom: 14px; color: var(--border); }
        .empty-state h3 { font-size: 16px; font-weight: 700; margin-bottom: 6px; color: var(--text-mid); }
        .empty-state p { font-size: 13px; }

        .spinner {
            display: inline-block; width: 24px; height: 24px;
            border: 3px solid var(--green-200); border-top-color: var(--green-600);
            border-radius: 50%; animation: spin 0.7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .loading-state { text-align: center; padding: 40px 20px; color: var(--text-muted); font-size: 13px; }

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
        <a class="nav-item active" href="{{ route('mahasiswa.jadwal-kuliah') }}">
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
                <div style="font-size:26px;font-weight:900;color:var(--text-dark);letter-spacing:-0.5px;">Jadwal Kuliah</div>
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
                <h1>Jadwal Kuliah</h1>
                <div class="meta">S1 Sistem Informasi &nbsp;|&nbsp; NPM <span id="page-npm">-</span></div>
            </div>
        </div>

        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <a href="{{ route('mahasiswa.dashboard') }}">Beranda</a>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span style="color:var(--text-dark);font-weight:600;">Jadwal Kuliah</span>
        </div>

        <!-- Section header -->
        <div class="section-title-row">
            <div class="section-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div class="section-title-text">
                <h2>Jadwal Perkuliahan</h2>
                <p>Lihat jadwal mata kuliah kamu selama satu minggu dalam semester berjalan.</p>
            </div>
        </div>

        <!-- Controls -->
        <div class="controls-row">
            <select class="semester-select" id="semester-select">
                <option value="">Memuat semester...</option>
            </select>
            <div class="view-toggle">
                <button class="view-btn active" id="btn-weekly" onclick="switchView('weekly')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    Mingguan
                </button>
                <button class="view-btn" id="btn-list" onclick="switchView('list')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                    Daftar
                </button>
            </div>
        </div>

        <!-- Week nav -->
        <div class="week-nav">
            <button class="week-nav-btn" onclick="prevWeek()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <div class="week-label" id="week-label">-- â€“ -- Oktober 2026</div>
            <button class="week-nav-btn" onclick="nextWeek()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
            <button class="today-btn" onclick="goToday()">Hari ini</button>
        </div>

        <!-- Calendar (Weekly) -->
        <div id="weekly-view">
            <div class="calendar-wrap" id="calendar-wrap">
                <div class="loading-state">
                    <div class="spinner"></div>
                    <div style="margin-top:10px;">Memuat jadwal...</div>
                </div>
            </div>
        </div>

        <!-- List view -->
        <div class="list-view" id="list-view">
            <!-- filled by JS -->
        </div>

        <!-- Upcoming section -->
        <div class="upcoming-section">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Jadwal Perkuliahan
            </h3>
            <div class="legend-row">
                <div class="legend-item"><div class="legend-dot teori"></div> Kuliah teori</div>
                <div class="legend-item"><div class="legend-dot praktik"></div> Praktikum</div>
                <div class="legend-item"><div class="legend-dot online"></div> Online</div>
            </div>
            <div id="upcoming-list">
                <div class="loading-state"><div class="spinner"></div><div style="margin-top:10px;">Memuat jadwal perkuliahan...</div></div>
            </div>
        </div>

    </main>
</div>

<script>
const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

// ===== State =====
let schedules = [];
let currentWeekStart = getMonday(new Date());
let currentView = 'weekly';

const DAYS = ['Senin','Selasa','Rabu','Kamis','Jumat'];
const DAY_KEYS = ['monday','tuesday','wednesday','thursday','friday'];

function getMonday(d) {
    const dt = new Date(d);
    const day = dt.getDay();
    const diff = dt.getDate() - day + (day === 0 ? -6 : 1);
    dt.setDate(diff);
    dt.setHours(0,0,0,0);
    return dt;
}

function addDays(d, n) {
    const dt = new Date(d);
    dt.setDate(dt.getDate() + n);
    return dt;
}

function fmtDate(d) {
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
}

function fmtDateFull(d) {
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
}

function updateWeekLabel() {
    const start = currentWeekStart;
    const end   = addDays(start, 4);
    document.getElementById('week-label').textContent =
        fmtDate(start) + ' â€“ ' + fmtDate(end) + ' ' + end.toLocaleDateString('id-ID', { year: 'numeric' });
}

function prevWeek() { currentWeekStart = addDays(currentWeekStart, -7); updateWeekLabel(); renderCalendar(); }
function nextWeek() { currentWeekStart = addDays(currentWeekStart, 7);  updateWeekLabel(); renderCalendar(); }
function goToday()  { currentWeekStart = getMonday(new Date()); updateWeekLabel(); renderCalendar(); }

// ===== Load profile =====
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
    } catch (e) {}
}

// ===== Load semesters =====
async function loadSemesters() {
    try {
        const res = await fetch('/api/mahasiswa/semesters', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }});
        const sel = document.getElementById('semester-select');
        if (res.ok) {
            const data = await res.json();
            const sems = data.data || data || [];
            sel.innerHTML = '';
            if (sems.length === 0) {
                sel.innerHTML = '<option value="current">Semester Berjalan</option>';
            } else {
                sems.forEach((s, i) => {
                    const val   = s.id || s.value || i;
                    const label = s.name || s.label || s.nama || s;
                    const opt   = document.createElement('option');
                    opt.value = val; opt.textContent = label;
                    if (i === 0) opt.selected = true;
                    sel.appendChild(opt);
                });
            }
        } else {
            sel.innerHTML = '<option value="current">Semester Ganjil 2026/2027</option>';
        }
    } catch(e) {
        document.getElementById('semester-select').innerHTML = '<option value="current">Semester Ganjil 2026/2027</option>';
    }
    await loadSchedules();
}

// ===== Load schedules =====
async function loadSchedules() {
    const semVal = document.getElementById('semester-select').value;
    try {
        const url = '/api/mahasiswa/schedules' + (semVal ? '?semester=' + encodeURIComponent(semVal) : '');
        const res = await fetch(url, { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }});
        if (res.ok) {
            const data = await res.json();
            schedules = data.data || data.schedules || data || [];
        } else {
            schedules = [];
        }
    } catch(e) {
        schedules = [];
    }
    renderCalendar();
    renderUpcoming();
}

// ===== Render calendar =====
function renderCalendar() {
    const wrap = document.getElementById('calendar-wrap');
    if (!wrap) return;

    const today = new Date(); today.setHours(0,0,0,0);

    // Build columns (Mon-Fri dates for this week)
    const weekDates = DAYS.map((d,i) => addDays(currentWeekStart, i));

    // Collect unique time slots from schedules
    const timeSlotsSet = new Set();
    schedules.forEach(s => {
        const t = s.jam_mulai || s.start_time || s.waktu_mulai || '';
        if (t) timeSlotsSet.add(t.substring(0,5));
    });
    let timeSlots = Array.from(timeSlotsSet).sort();
    if (timeSlots.length === 0) timeSlots = ['08:00','10:00','13:00'];

    // Header
    let headerHtml = '<div class="cal-header-cell time-cell">Waktu</div>';
    weekDates.forEach((d, i) => {
        const isToday = d.getTime() === today.getTime();
        headerHtml += `<div class="cal-header-cell${isToday ? ' today-col' : ''}">
            <div class="day-name">${DAYS[i]}</div>
            <div class="day-date">${fmtDate(d)}</div>
        </div>`;
    });

    // Rows
    let rowsHtml = '';
    timeSlots.forEach(time => {
        rowsHtml += `<div class="cal-row"><div class="cal-cell cal-time-cell">${time}</div>`;
        weekDates.forEach((d, di) => {
            const dayName = DAYS[di];
            const dayEn  = DAY_KEYS[di];
            // Find events for this day+time
            const events = schedules.filter(s => {
                const hari = (s.hari || s.day || '').toLowerCase();
                const tStart = (s.jam_mulai || s.start_time || '').substring(0,5);
                const matchDay = hari === dayName.toLowerCase() || hari === dayEn;
                const matchTime = tStart === time;
                return matchDay && matchTime;
            });
            const isToday = d.getTime() === today.getTime();
            rowsHtml += `<div class="cal-cell" style="${isToday ? 'background:#f0fdf4;' : ''}">`;
            events.forEach(ev => {
                const name   = ev.nama_mk || ev.course_name || ev.name || '-';
                const start  = (ev.jam_mulai || ev.start_time || '').substring(0,5);
                const end    = (ev.jam_selesai || ev.end_time   || '').substring(0,5);
                const dosen  = ev.dosen_name || ev.dosen || ev.lecturer || '';
                rowsHtml += `<div class="cal-event">
                    <div class="ev-name">${escHtml(name)}</div>
                    <div class="ev-time">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        ${start}${end ? ' â€“ ' + end : ''} WIB
                    </div>
                    ${dosen ? `<div class="ev-dosen">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        ${escHtml(dosen)}
                    </div>` : ''}
                </div>`;
            });
            rowsHtml += `</div>`;
        });
        rowsHtml += `</div>`;
    });

    if (schedules.length === 0) {
        wrap.innerHTML = `<div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <h3>Belum Ada Jadwal</h3>
            <p>Tidak ada jadwal kuliah untuk semester ini.</p>
        </div>`;
        return;
    }

    wrap.innerHTML = `<div class="cal-header">${headerHtml}</div><div class="cal-body">${rowsHtml}</div>`;
}

// ===== Render list view =====
function renderListView() {
    const wrap = document.getElementById('list-view');
    if (schedules.length === 0) {
        wrap.innerHTML = `<div class="empty-state"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg><h3>Belum Ada Jadwal</h3><p>Tidak ada jadwal kuliah.</p></div>`;
        return;
    }
    wrap.innerHTML = schedules.map(ev => {
        const name  = ev.nama_mk || ev.course_name || ev.name || '-';
        const hari  = ev.hari || ev.day || '-';
        const start = (ev.jam_mulai || ev.start_time || '').substring(0,5);
        const end   = (ev.jam_selesai || ev.end_time   || '').substring(0,5);
        const dosen = ev.dosen_name || ev.dosen || ev.lecturer || '-';
        const type  = ev.type || ev.jenis || 'teori';
        return `<div class="list-event">
            <div class="list-event-day">
                <div class="day-name">${escHtml(hari)}</div>
            </div>
            <div class="list-event-info">
                <div class="ev-name">${escHtml(name)}</div>
                <div class="list-event-meta">
                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>${start}${end?' â€“ '+end:''} WIB</span>
                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>${escHtml(dosen)}</span>
                </div>
            </div>
            <span class="ev-type-badge ${type}">${type === 'praktik' ? 'Praktikum' : type === 'online' ? 'Online' : 'Kuliah Teori'}</span>
        </div>`;
    }).join('');
}

// ===== Render upcoming =====
function renderUpcoming() {
    const wrap = document.getElementById('upcoming-list');
    if (schedules.length === 0) {
        wrap.innerHTML = `<div class="empty-state" style="padding:30px;"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:40px;height:40px;"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg><h3>Belum Ada Jadwal</h3><p>Tidak ada mata kuliah yang akan segera berlangsung.</p></div>`;
        return;
    }
    wrap.innerHTML = schedules.map(ev => {
        const name  = ev.nama_mk || ev.course_name || ev.name || '-';
        const hari  = ev.hari || ev.day || '-';
        const start = (ev.jam_mulai || ev.start_time || '').substring(0,5);
        const end   = (ev.jam_selesai || ev.end_time   || '').substring(0,5);
        const dosen = ev.dosen_name || ev.dosen || ev.lecturer || '-';
        return `<div class="upcoming-card">
            <div class="upcoming-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div class="upcoming-info">
                <div class="upcoming-name">${escHtml(name)}</div>
                <div class="upcoming-meta">
                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>${start}${end?' â€“ '+end:''} WIB</span>
                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>${escHtml(dosen)}</span>
                </div>
            </div>
            <span class="status-badge soon">Akan Datang</span>
        </div>`;
    }).join('');
}

// ===== View switch =====
function switchView(v) {
    currentView = v;
    document.getElementById('btn-weekly').classList.toggle('active', v === 'weekly');
    document.getElementById('btn-list').classList.toggle('active',   v === 'list');
    document.getElementById('weekly-view').style.display = v === 'weekly' ? '' : 'none';
    const lv = document.getElementById('list-view');
    lv.style.display = v === 'list' ? 'flex' : 'none';
    if (v === 'list') renderListView();
}

function escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

function handleLogout() {
    if (confirm('Apakah Anda yakin ingin keluar dari sistem SI-AKAD?')) {
        fetch('/api/logout', { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }})
            .finally(() => { window.location.href = '/login'; });
    }
}

document.getElementById('semester-select').addEventListener('change', loadSchedules);

// ===== INIT =====
updateWeekLabel();
loadProfile();
loadSemesters();
</script>
</body>
</html>


