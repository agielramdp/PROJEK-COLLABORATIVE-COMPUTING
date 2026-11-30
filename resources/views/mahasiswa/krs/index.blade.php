<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>KRS â€“ SI-AKAD</title>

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
            --green-400: #4ade80;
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
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 20px 18px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .brand-icon {
            width: 38px; height: 38px;
            background: rgba(255,255,255,0.12);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .brand-icon svg { width: 20px; height: 20px; color: #fff; }
        .brand-texts { line-height: 1.2; }
        .brand-texts .b1 { font-size: 15px; font-weight: 800; color: #fff; letter-spacing: -0.3px; }
        .brand-texts .b2 { font-size: 9px; font-weight: 500; color: rgba(255,255,255,0.55); line-height: 1.35; }

        .sidebar-nav { flex: 1; padding: 14px 0; overflow-y: auto; }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 500;
            color: rgba(255,255,255,0.6);
            cursor: pointer;
            text-decoration: none;
            transition: all 0.18s ease;
            margin: 2px 10px;
            border-radius: 8px;
        }
        .nav-item svg { width: 17px; height: 17px; flex-shrink: 0; }
        .nav-item:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .nav-item.active {
            background: var(--green-600);
            color: #fff;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(22,163,74,0.3);
        }

        /* ===== MAIN ===== */
        .main-wrap {
            margin-left: var(--sidebar-w);
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: var(--white);
            height: 72px;
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 0 28px;
            border-bottom: 1px solid var(--border);
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-uni {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            line-height: 1.3;
        }
        .topbar-uni .uni-name { font-size: 13px; font-weight: 700; color: var(--text-dark); }

        .topbar-page { flex: 1; }
        .topbar-page h1 { font-size: 26px; font-weight: 900; color: var(--text-dark); letter-spacing: -0.5px; line-height: 1; }
        .topbar-page .sub { font-size: 12px; color: var(--text-muted); font-weight: 500; margin-top: 2px; }

        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .topbar-search {
            display: flex; align-items: center; gap: 8px;
            background: var(--bg); border: 1px solid var(--border);
            border-radius: 8px; padding: 8px 12px; min-width: 200px;
        }
        .topbar-search input {
            border: none; background: transparent; outline: none;
            font-family: inherit; font-size: 13px; color: var(--text-dark); width: 100%;
        }
        .topbar-search svg { width: 15px; height: 15px; color: var(--text-muted); flex-shrink: 0; }

        .notif-btn {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--bg); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--text-muted); position: relative;
        }
        .notif-btn svg { width: 18px; height: 18px; }
        .notif-dot {
            position: absolute; top: 6px; right: 6px;
            width: 8px; height: 8px; background: #ef4444; border-radius: 50%;
            border: 2px solid var(--white);
        }

        .user-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--green-700); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; cursor: pointer;
        }
        .user-name { font-size: 13px; font-weight: 600; color: var(--text-dark); }

        /* ===== PAGE CONTENT ===== */
        .page-content { padding: 28px; flex: 1; }

        /* Header info (avatar + KRS title + prodi + npm) */
        .page-header {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 24px;
        }
        .page-header .avatar {
            width: 56px; height: 56px;
            background: #bfdbfe;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .page-header .avatar svg { width: 32px; height: 32px; color: #2563eb; }

        .page-header .info h2 {
            font-size: 28px; font-weight: 900; color: var(--text-dark); letter-spacing: -0.5px;
        }
        .page-header .info .meta {
            font-size: 13px; color: var(--text-muted); font-weight: 500; margin-top: 4px;
        }
        .page-header .info .meta span { margin: 0 6px; }

        /* Pilih Periode */
        .periode-section { margin-bottom: 20px; }
        .periode-label { font-size: 13px; font-weight: 600; color: var(--text-mid); margin-bottom: 8px; }
        .periode-select-wrap {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        .periode-select-wrap svg.arrow {
            position: absolute;
            left: 14px; top: 50%; transform: translateY(-50%);
            width: 18px; height: 18px;
            color: var(--text-muted);
            pointer-events: none;
        }
        .periode-select {
            width: 100%;
            padding: 12px 16px 12px 42px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--white);
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
            appearance: none;
            cursor: pointer;
            outline: none;
        }
        .periode-select:focus { border-color: var(--green-500); }

        /* SKS Stat Pills */
        .sks-pills {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            margin-bottom: 24px;
            border-radius: var(--radius);
            overflow: hidden;
            border: 1px solid var(--border);
        }
        .sks-pill {
            display: flex; align-items: center; justify-content: center;
            padding: 14px 20px;
            font-size: 15px; font-weight: 700;
        }
        .sks-pill.taken {
            background: #d1fae5;
            color: #065f46;
            border-right: 1px solid #a7f3d0;
        }
        .sks-pill.limit {
            background: #fef9c3;
            color: #713f12;
        }

        /* Course Cards */
        .course-list { display: flex; flex-direction: column; gap: 12px; }

        .course-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 16px 20px;
            transition: box-shadow 0.15s ease;
        }
        .course-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.07); }
        .course-card.selected { border-left: 4px solid var(--green-600); }

        .course-name {
            font-size: 13px; font-weight: 800;
            color: var(--text-dark); letter-spacing: 0.3px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .course-meta {
            font-size: 12px; color: var(--text-muted); font-weight: 500;
        }
        .course-meta .sep { margin: 0 8px; color: var(--border); }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }
        .empty-state svg { width: 48px; height: 48px; margin-bottom: 16px; color: var(--border); }
        .empty-state h3 { font-size: 16px; font-weight: 700; color: var(--text-mid); margin-bottom: 6px; }
        .empty-state p { font-size: 13px; }

        /* Loading */
        .loading-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
            font-size: 13px;
        }
        .spinner {
            display: inline-block;
            width: 24px; height: 24px;
            border: 3px solid var(--green-200);
            border-top-color: var(--green-600);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            margin-bottom: 12px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Toast */
        .toast-container {
            position: fixed; bottom: 24px; right: 24px; z-index: 9999;
            display: flex; flex-direction: column; gap: 8px;
        }
        .toast {
            background: var(--text-dark); color: #fff;
            padding: 12px 18px; border-radius: 10px;
            font-size: 13px; font-weight: 500;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            animation: slideUp 0.3s ease;
            max-width: 320px;
        }
        .toast.success { background: var(--green-700); }
        .toast.error { background: #dc2626; }
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to   { transform: translateY(0);    opacity: 1; }
        }

        /* Logout button */
        .logout-btn {
            width: 100%; display: flex; align-items: center; gap: 8px;
            padding: 8px 12px;
            background: rgba(239,68,68,0.15); color: #fca5a5;
            border: none; border-radius: 8px;
            font-family: inherit; font-size: 13px; font-weight: 600;
            cursor: pointer; transition: all 0.2s ease;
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
        <a class="nav-item" href="{{ route('mahasiswa.dashboard') }}" id="nav-beranda">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            Beranda
        </a>
        <a class="nav-item active" href="{{ route('mahasiswa.krs') }}" id="nav-krs">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            KRS
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.jadwal-kuliah') }}" id="nav-jadwal">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Jadwal Kuliah
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.nilai') }}" id="nav-nilai">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            Nilai
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.khs') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            Kartu Hasil Studi (KHS)
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.data-akademik') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            Data Akademik
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.keuangan') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            Keuangan
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.presensi') }}" id="nav-presensi">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            Presensi &amp; Perizinan
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.pengaturan') }}" id="nav-pengaturan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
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
        <!-- Left: Uni name + page title -->
        <div style="flex:1;">
            <div style="font-size:12px; font-weight:600; color:var(--text-muted);" id="topbar-uni-name">Universitas Informatika &amp; Komputer</div>
            <div style="display:flex; align-items:baseline; gap:12px;">
                <div style="font-size:26px; font-weight:900; color:var(--text-dark); letter-spacing:-0.5px;">KRS</div>
                <div style="font-size:13px; color:var(--text-muted);" id="topbar-prodi-npm">S1 Sistem Informasi &nbsp;|&nbsp; NPM <span id="topbar-npm">-</span></div>
            </div>
        </div>

        <!-- Right: Search + notif + user -->
        <div class="topbar-right">
            <div class="topbar-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" placeholder="Cari mata kuliah..." id="search-input">
            </div>
            <div class="notif-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <div class="notif-dot"></div>
            </div>
            <div style="display:flex; align-items:center; gap:8px;">
                <div class="user-avatar" id="user-avatar-initials">M</div>
                <div class="user-name" id="user-display-name">Mahasiswa</div>
            </div>
        </div>
    </header>

    <!-- PAGE CONTENT -->
    <main class="page-content">

        <!-- Page header info row -->
        <div class="page-header">
            <div class="avatar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="info">
                <h2>KRS</h2>
                <div class="meta" id="page-meta">
                    <span id="meta-prodi">S1 Sistem Informasi</span>
                    <span>|</span>
                    NPM <span id="meta-npm">-</span>
                </div>
            </div>
        </div>

        <!-- Pilih Periode -->
        <div class="periode-section">
            <div class="periode-label">Pilih Periode</div>
            <div class="periode-select-wrap">
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="17 11 12 6 7 11"/><polyline points="17 18 12 13 7 18"/></svg>
                <select class="periode-select" id="periode-select">
                    <option value="">Memuat periode...</option>
                </select>
            </div>
        </div>

        <!-- SKS Pills -->
        <div class="sks-pills" id="sks-pills">
            <div class="sks-pill taken" id="sks-diambil">SKS Diambil 0</div>
            <div class="sks-pill limit" id="sks-batas">Batas SKS 24</div>
        </div>

        <!-- Course List -->
        <div id="course-list-wrap">
            <div class="loading-state">
                <div class="spinner"></div>
                <div>Memuat data KRS...</div>
            </div>
        </div>

    </main>
</div>

<!-- Toast Container -->
<div class="toast-container" id="toast-container"></div>

<script>
// ===== TOAST =====
function showToast(msg, type = '') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = 'toast' + (type ? ' ' + type : '');
    toast.textContent = msg;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 3500);
}

// ===== CSRF =====
const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

// ===== STATE =====
let allCourses = [];
let currentPeriode = '';

// ===== LOAD PROFILE =====
async function loadProfile() {
    try {
        const res = await fetch('/api/mahasiswa/profile', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
        });
        if (res.ok) {
            const data = await res.json();
            const npm  = data.npm || data.data?.npm || '-';
            const name = data.name || data.data?.name || 'Mahasiswa';
            const prodi = data.prodi || data.data?.prodi || 'S1 Sistem Informasi';

            document.getElementById('topbar-npm').textContent = npm;
            document.getElementById('meta-npm').textContent   = npm;
            document.getElementById('meta-prodi').textContent = prodi;
            document.getElementById('user-display-name').textContent = name;

            const initials = name.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase();
            document.getElementById('user-avatar-initials').textContent = initials;
        }
    } catch (e) {
        // Profile tidak wajib berhasil â€” lanjut tanpa profil
    }
}

// ===== LOAD PERIODE =====
async function loadPeriode() {
    try {
        const res = await fetch('/api/mahasiswa/krs/periodes', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
        });
        const sel = document.getElementById('periode-select');

        if (res.ok) {
            const data = await res.json();
            const periodes = data.data || data || [];

            sel.innerHTML = '';
            if (periodes.length === 0) {
                sel.innerHTML = '<option value="">Tidak ada periode tersedia</option>';
            } else {
                periodes.forEach((p, i) => {
                    const val   = p.id || p.value || p.code || i;
                    const label = p.name || p.label || p.tahun_akademik || p;
                    const opt   = document.createElement('option');
                    opt.value   = val;
                    opt.textContent = label;
                    if (i === 0) opt.selected = true;
                    sel.appendChild(opt);
                });
                currentPeriode = sel.value;
                await loadKRS(currentPeriode);
            }
        } else {
            // Fallback: gunakan periode default dari teks
            sel.innerHTML = '<option value="current">Periode Berjalan</option>';
            currentPeriode = 'current';
            await loadKRS(currentPeriode);
        }
    } catch (e) {
        const sel = document.getElementById('periode-select');
        sel.innerHTML = '<option value="current">Periode Berjalan</option>';
        currentPeriode = 'current';
        await loadKRS(currentPeriode);
    }
}

// ===== LOAD KRS =====
async function loadKRS(periode) {
    const wrap = document.getElementById('course-list-wrap');
    wrap.innerHTML = '<div class="loading-state"><div class="spinner"></div><div>Memuat data KRS...</div></div>';

    try {
        const url = '/api/mahasiswa/krs' + (periode ? '?periode=' + encodeURIComponent(periode) : '');
        const res = await fetch(url, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
        });

        if (res.ok) {
            const data = await res.json();
            allCourses = data.data || data.courses || data || [];

            const totalSKS = allCourses.reduce((sum, c) => sum + (parseInt(c.sks) || 0), 0);
            const batasSKS = data.batas_sks || data.max_sks || 24;

            document.getElementById('sks-diambil').textContent = `SKS Diambil ${totalSKS}`;
            document.getElementById('sks-batas').textContent   = `Batas SKS ${batasSKS}`;

            renderCourses(allCourses);
        } else if (res.status === 404 || res.status === 401) {
            allCourses = [];
            renderCourses([]);
        } else {
            throw new Error('Gagal memuat KRS');
        }
    } catch (e) {
        wrap.innerHTML = `
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <h3>Gagal Memuat Data</h3>
                <p>Tidak dapat terhubung ke server. Silakan coba lagi.</p>
            </div>`;
    }
}

// ===== RENDER COURSES =====
function renderCourses(courses) {
    const wrap = document.getElementById('course-list-wrap');

    if (!courses || courses.length === 0) {
        wrap.innerHTML = `
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <h3>Belum Ada Mata Kuliah</h3>
                <p>Belum ada mata kuliah yang terdaftar pada periode ini.</p>
            </div>`;
        return;
    }

    const html = courses.map(c => {
        const name   = c.nama_mk || c.course_name || c.name || '-';
        const sks    = c.sks || 0;
        const dosen  = c.dosen_name || c.dosen || c.lecturer || '-';
        const hari   = c.hari || c.day || '';
        const waktu  = c.waktu || c.time || '';
        const jadwal = [hari, waktu].filter(Boolean).join(', ');

        return `
        <div class="course-card">
            <div class="course-name">${escHtml(name)}</div>
            <div class="course-meta">
                ${sks} sks
                <span class="sep">|</span>
                ${escHtml(dosen)}
                ${jadwal ? `<br><span style="margin-top:4px;display:inline-block;">${escHtml(jadwal)}</span>` : ''}
            </div>
        </div>`;
    }).join('');

    wrap.innerHTML = `<div class="course-list">${html}</div>`;
}

function escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ===== SEARCH =====
document.getElementById('search-input').addEventListener('input', function () {
    const q = this.value.toLowerCase().trim();
    if (!q) { renderCourses(allCourses); return; }
    const filtered = allCourses.filter(c => {
        const name  = (c.nama_mk || c.course_name || c.name || '').toLowerCase();
        const dosen = (c.dosen_name || c.dosen || c.lecturer || '').toLowerCase();
        return name.includes(q) || dosen.includes(q);
    });
    renderCourses(filtered);
});

// ===== PERIODE CHANGE =====
document.getElementById('periode-select').addEventListener('change', function () {
    currentPeriode = this.value;
    loadKRS(currentPeriode);
});

// ===== LOGOUT =====
function handleLogout() {
    if (confirm('Apakah Anda yakin ingin keluar dari sistem SI-AKAD?')) {
        fetch('/api/logout', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
        }).finally(() => { window.location.href = '/login'; });
    }
}

// ===== INIT =====
loadProfile();
loadPeriode();
</script>
</body>
</html>

