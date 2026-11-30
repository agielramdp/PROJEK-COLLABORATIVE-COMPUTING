<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan – SI-AKAD</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --green-900: #1a4731;
            --green-700: #256346;
            --green-600: #2d7a56;
            --green-100: #d1fae5;
            --sidebar-w: 220px;
            --radius: 10px;
            --shadow: 0 2px 12px rgba(0,0,0,0.06);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f5f6fa; color: #1e293b; display: flex; min-height: 100vh; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--green-900);
            color: #fff;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }
        .sidebar-brand {
            padding: 18px 14px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .brand-icon { width: 36px; height: 36px; background: rgba(255,255,255,0.15); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .brand-icon svg { width: 20px; height: 20px; }
        .brand-texts .b1 { font-size: 14px; font-weight: 800; letter-spacing: .5px; }
        .brand-texts .b2 { font-size: 9px; opacity: .7; line-height: 1.4; margin-top: 1px; }
        .sidebar-nav { flex: 1; padding: 14px 0; overflow-y: auto; }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 16px; font-size: 13px; font-weight: 500;
            color: rgba(255,255,255,0.8); text-decoration: none;
            transition: background .15s;
        }
        .nav-item svg { width: 17px; height: 17px; flex-shrink: 0; }
        .nav-item:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .nav-item.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
            font-weight: 700;
            border-left: 3px solid #fff;
        }
        .logout-btn {
            width: 100%; padding: 10px 16px; background: transparent; border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.8); border-radius: 7px; cursor: pointer; font-size: 13px; font-weight: 500;
            display: flex; align-items: center; gap: 8px; transition: background .15s;
        }
        .logout-btn:hover { background: rgba(255,255,255,0.1); color: #fff; }

        /* ===== MAIN ===== */
        .main-wrap { margin-left: var(--sidebar-w); flex: 1; min-height: 100vh; display: flex; flex-direction: column; }

        /* ===== TOPBAR ===== */
        .topbar {
            background: #fff; padding: 14px 28px; display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid #e8edf2; position: sticky; top: 0; z-index: 50;
        }
        .topbar-left { display: flex; flex-direction: column; }
        .univ-name { font-size: 11px; color: #64748b; font-weight: 500; }
        .page-title { font-size: 22px; font-weight: 800; color: #1e293b; }
        .page-subtitle { font-size: 12px; color: #64748b; margin-top: 2px; }
        .student-avatar { width: 56px; height: 56px; background: #93c5fd; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .student-avatar svg { width: 30px; height: 30px; color: #60a5fa; fill: #60a5fa; }

        .topbar-right { display: flex; align-items: center; gap: 14px; }
        .search-box {
            display: flex; align-items: center; gap: 8px;
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 20px;
            padding: 6px 14px; width: 210px;
        }
        .search-box svg { width: 15px; height: 15px; color: #94a3b8; flex-shrink: 0; }
        .search-box input { border: none; background: transparent; outline: none; font-size: 12px; width: 100%; font-family: inherit; color: #1e293b; }
        .notif-btn { background: none; border: none; cursor: pointer; position: relative; }
        .notif-btn svg { width: 22px; height: 22px; color: #64748b; }
        .notif-badge { position: absolute; top: -3px; right: -3px; width: 10px; height: 10px; background: #ef4444; border-radius: 50%; border: 2px solid #fff; }
        .user-chip { display: flex; align-items: center; gap: 8px; }
        .avatar { width: 34px; height: 34px; background: #1e293b; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 12px; }
        .user-chip-text { display: flex; flex-direction: column; line-height: 1.2; }
        .user-chip-name { font-size: 12px; font-weight: 600; color: #1e293b; }
        .user-chip-npm { font-size: 10px; color: #64748b; }

        /* ===== CONTENT ===== */
        .content { padding: 24px 28px; flex: 1; display: flex; flex-direction: column; gap: 20px; }

        /* ===== SETTINGS GRID ===== */
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        @media (max-width: 1100px) { .settings-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 720px)  { .settings-grid { grid-template-columns: 1fr; } }

        .setting-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: var(--shadow);
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 220px;
        }
        .card-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }
        .card-icon {
            width: 38px; height: 38px;
            border-radius: 50%;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .card-icon svg { width: 20px; height: 20px; color: #475569; }
        .card-icon.purple { background: #eef2ff; border-color: #c7d2fe; }
        .card-icon.purple svg { color: #6366f1; }
        .card-title { font-size: 15px; font-weight: 700; color: var(--green-700); }

        .card-body { flex: 1; display: flex; flex-direction: column; gap: 10px; margin-bottom: 16px; }

        /* Profil rows */
        .profile-row { font-size: 13px; color: #1e293b; font-weight: 500; line-height: 1.5; }
        .profile-row span { font-weight: 600; color: #0f172a; }

        /* Action link rows */
        .link-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 6px 4px; border-radius: 6px;
            font-size: 13px; font-weight: 500; color: #1e293b;
            cursor: pointer; transition: background .15s; border: none; background: transparent; width: 100%; text-align: left; font-family: inherit;
        }
        .link-row:hover { background: #f8fafc; color: var(--green-700); }
        .link-row svg { width: 16px; height: 16px; color: #64748b; }

        /* Notifikasi toggle rows */
        .notif-row {
            display: flex; align-items: center; justify-content: space-between;
            font-size: 13px; font-weight: 500; color: #1e293b; padding: 3px 0;
        }
        .switch { position: relative; display: inline-block; width: 38px; height: 20px; flex-shrink: 0; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
            background-color: #cbd5e1; transition: .2s; border-radius: 20px;
        }
        .slider:before {
            position: absolute; content: ""; height: 14px; width: 14px; left: 3px; bottom: 3px;
            background-color: white; transition: .2s; border-radius: 50%;
        }
        input:checked + .slider { background-color: var(--green-600); }
        input:checked + .slider:before { transform: translateX(18px); }

        /* Preferensi rows */
        .pref-row {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            font-size: 13px; font-weight: 500; color: #1e293b;
        }
        .pref-select {
            padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 8px;
            font-size: 12px; font-family: inherit; color: #1e293b; background: #fff;
            min-width: 130px; outline: none; cursor: pointer;
        }
        .pref-select:focus { border-color: var(--green-600); }

        /* Privasi & Akses rows */
        .access-row { display: flex; align-items: flex-start; gap: 10px; }
        .access-row svg { width: 18px; height: 18px; color: #475569; margin-top: 2px; flex-shrink: 0; }
        .access-title { font-size: 13px; font-weight: 600; color: #1e293b; }
        .access-sub { font-size: 11px; color: #64748b; margin-top: 1px; }

        /* Bantuan rows */
        .help-row {
            display: flex; align-items: center; gap: 10px;
            padding: 4px 2px; font-size: 13px; font-weight: 500; color: #1e293b;
            cursor: pointer; background: none; border: none; width: 100%; text-align: left; font-family: inherit;
        }
        .help-row:hover { color: var(--green-700); }
        .help-row svg { width: 17px; height: 17px; color: #64748b; flex-shrink: 0; }

        /* Card Action Button */
        .btn-outline-green {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 8px 16px; border: 1px solid var(--green-600); background: #fff;
            color: var(--green-700); border-radius: 6px; font-size: 13px; font-weight: 600;
            cursor: pointer; transition: all .15s; font-family: inherit; align-self: flex-start;
        }
        .btn-outline-green:hover { background: var(--green-900); color: #fff; border-color: var(--green-900); }
        .btn-outline-green svg { width: 15px; height: 15px; }

        /* Footer Status Banner */
        .status-banner {
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            color: #475569;
        }
        .status-banner svg { width: 18px; height: 18px; color: #64748b; flex-shrink: 0; }
        .status-banner.success { border-color: #86efac; background: #f0fdf4; color: #166534; }
        .status-banner.success svg { color: #16a34a; }

        /* Modal */
        .modal-backdrop {
            display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.45);
            z-index: 200; align-items: center; justify-content: center; padding: 16px;
        }
        .modal-backdrop.open { display: flex; }
        .modal-box {
            background: #fff; border-radius: 12px; width: 100%; max-width: 440px;
            padding: 22px; box-shadow: 0 10px 30px rgba(0,0,0,0.18);
        }
        .modal-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
        .modal-title { font-size: 16px; font-weight: 700; color: #1e293b; }
        .modal-close { background: none; border: none; font-size: 20px; cursor: pointer; color: #64748b; }
        .form-group { margin-bottom: 12px; }
        .form-label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
        .form-input {
            width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 7px;
            font-size: 13px; font-family: inherit; outline: none;
        }
        .form-input:focus { border-color: var(--green-600); }
        .modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 16px; }
        .btn-cancel { padding: 8px 14px; border: 1px solid #cbd5e1; background: #fff; border-radius: 7px; font-size: 13px; cursor: pointer; font-family: inherit; }
        .btn-primary { padding: 8px 16px; border: none; background: var(--green-900); color: #fff; border-radius: 7px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: inherit; }
        .btn-primary:hover { background: var(--green-700); }

        /* Dark & text-size preference helpers */
        body.theme-dark { background: #0f172a; color: #e2e8f0; }
        body.theme-dark .topbar,
        body.theme-dark .setting-card,
        body.theme-dark .status-banner,
        body.theme-dark .modal-box { background: #1e293b; border-color: #334155; color: #e2e8f0; }
        body.theme-dark .page-title,
        body.theme-dark .profile-row,
        body.theme-dark .profile-row span,
        body.theme-dark .link-row,
        body.theme-dark .notif-row,
        body.theme-dark .pref-row,
        body.theme-dark .access-title,
        body.theme-dark .help-row,
        body.theme-dark .user-chip-name { color: #f1f5f9; }
        body.theme-dark .pref-select,
        body.theme-dark .search-box,
        body.theme-dark .form-input { background: #0f172a; border-color: #334155; color: #f1f5f9; }
        body.text-small { font-size: 12px; }
        body.text-large { font-size: 16px; }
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
        <a class="nav-item active" href="{{ route('mahasiswa.pengaturan') }}">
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
    <div class="topbar">
        <div style="display:flex; align-items:center; gap:14px;">
            <div class="student-avatar">
                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="topbar-left">
                <div class="univ-name">Universitas Informatika &amp; Komputer</div>
                <div class="page-title">Pengaturan</div>
                <div class="page-subtitle">Kelola preferensi akun dan sistem akademik</div>
            </div>
        </div>
        <div class="topbar-right">
            <div class="search-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="setting-search" placeholder="Cari pengaturan..." oninput="filterCards(this.value)">
            </div>
            <button class="notif-btn" title="Notifikasi">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span class="notif-badge"></span>
            </button>
            <div class="user-chip">
                <div class="avatar" id="topbar-avatar">M</div>
                <div class="user-chip-text">
                    <span class="user-chip-name" id="topbar-name">Mahasiswa</span>
                    <span class="user-chip-npm" id="topbar-npm">-</span>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <div class="settings-grid" id="settings-grid">

            <!-- 1. Profil & Data diri -->
            <div class="setting-card" data-keywords="profil data diri nama npm program studi">
                <div>
                    <div class="card-head">
                        <div class="card-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <div class="card-title">1. Profil &amp; Data diri</div>
                    </div>
                    <div class="card-body">
                        <div class="profile-row">Nama : <span id="prof-nama">memuat...</span></div>
                        <div class="profile-row">NPM : <span id="prof-npm">memuat...</span></div>
                        <div class="profile-row">Program Studi : <span id="prof-prodi">memuat...</span></div>
                    </div>
                </div>
                <button type="button" class="btn-outline-green" onclick="openProfileModal()">Kelola Profil</button>
            </div>

            <!-- 2. Keamanan Akun -->
            <div class="setting-card" data-keywords="keamanan akun ubah password verifikasi login">
                <div>
                    <div class="card-head">
                        <div class="card-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <div class="card-title">2. Keamanan Akun</div>
                    </div>
                    <div class="card-body">
                        <button type="button" class="link-row" onclick="openPasswordModal()">
                            <span>Ubah Password</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                        </button>
                        <button type="button" class="link-row" onclick="openVerifikasiModal()">
                            <span>Verifikasi Login <small id="verif-status" style="color:#64748b;font-weight:400;"></small></span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                        </button>
                    </div>
                </div>
                <button type="button" class="btn-outline-green" onclick="openPasswordModal()">Pengaturan Keamanan</button>
            </div>

            <!-- 3. Notifikasi -->
            <div class="setting-card" data-keywords="notifikasi email pengumuman akademik pengingat jadwal">
                <div>
                    <div class="card-head">
                        <div class="card-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        </div>
                        <div class="card-title">3. Notifikasi</div>
                    </div>
                    <div class="card-body">
                        <div class="notif-row">
                            <span>Email</span>
                            <label class="switch">
                                <input type="checkbox" id="notif-email" onchange="saveNotifications()">
                                <span class="slider"></span>
                            </label>
                        </div>
                        <div class="notif-row">
                            <span>Pengumuman Akademik</span>
                            <label class="switch">
                                <input type="checkbox" id="notif-pengumuman" onchange="saveNotifications()">
                                <span class="slider"></span>
                            </label>
                        </div>
                        <div class="notif-row">
                            <span>Pengingat Jadwal</span>
                            <label class="switch">
                                <input type="checkbox" id="notif-jadwal" onchange="saveNotifications()">
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Preferensi Tampilan -->
            <div class="setting-card" data-keywords="preferensi tampilan tema terang gelap ukuran teks">
                <div>
                    <div class="card-head">
                        <div class="card-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="7" width="20" height="14" rx="2"/><polyline points="17 2 12 7 7 2"/></svg>
                        </div>
                        <div class="card-title">4. Preferensi Tampilan</div>
                    </div>
                    <div class="card-body">
                        <div class="pref-row">
                            <span>Tema</span>
                            <select class="pref-select" id="pref-tema">
                                <option value="terang">Tema Terang</option>
                                <option value="gelap">Tema Gelap</option>
                            </select>
                        </div>
                        <div class="pref-row">
                            <span>Ukuran Teks</span>
                            <select class="pref-select" id="pref-teks">
                                <option value="kecil">Kecil</option>
                                <option value="sedang">Sedang</option>
                                <option value="besar">Besar</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-outline-green" onclick="savePreferensi()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    Simpan Preferensi
                </button>
            </div>

            <!-- 5. Privasi & Akses -->
            <div class="setting-card" data-keywords="privasi akses perangkat login sesi aktif">
                <div>
                    <div class="card-head">
                        <div class="card-icon purple">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><rect x="9" y="10" width="6" height="5" rx="1"/></svg>
                        </div>
                        <div class="card-title">Privasi &amp; Akses</div>
                    </div>
                    <div class="card-body">
                        <div class="access-row">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                            <div>
                                <div class="access-title">Perangkat Login</div>
                                <div class="access-sub" id="perangkat-aktif">memuat...</div>
                            </div>
                        </div>
                        <div class="access-row">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <div>
                                <div class="access-title">Sesi Aktif</div>
                                <div class="access-sub" id="sesi-aktif">memuat...</div>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-outline-green" onclick="openAksesModal()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
                    Kelola Akses
                </button>
            </div>

            <!-- 6. Bantuan & Informasi -->
            <div class="setting-card" data-keywords="bantuan informasi panduan pengguna faq hubungi admin">
                <div>
                    <div class="card-head">
                        <div class="card-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        </div>
                        <div class="card-title">Bantuan &amp; Informasi</div>
                    </div>
                    <div class="card-body">
                        <button type="button" class="help-row" onclick="openHelpModal('panduan')">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            Panduan Pengguna
                        </button>
                        <button type="button" class="help-row" onclick="openHelpModal('faq')">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            FAQ
                        </button>
                        <button type="button" class="help-row" onclick="openHelpModal('admin')">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                            Hubungi Admin
                        </button>
                    </div>
                </div>
                <button type="button" class="btn-outline-green" onclick="openHelpModal('bantuan')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    Buat Bantuan
                </button>
            </div>

        </div>

        <!-- STATUS BANNER -->
        <div class="status-banner" id="status-banner">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <span id="status-text">Perubahan pengaturan tersimpan pada akun Anda</span>
        </div>
    </div>
</div>

<!-- MODAL: KELOLA PROFIL -->
<div class="modal-backdrop" id="modal-profil">
    <div class="modal-box">
        <div class="modal-head">
            <div class="modal-title">Kelola Profil</div>
            <button class="modal-close" onclick="closeModal('modal-profil')">&times;</button>
        </div>
        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-input" id="edit-nama">
        </div>
        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" class="form-input" id="edit-email">
        </div>
        <div class="form-group">
            <label class="form-label">No. Telepon</label>
            <input type="text" class="form-input" id="edit-telepon">
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeModal('modal-profil')">Batal</button>
            <button type="button" class="btn-primary" onclick="saveProfile()">Simpan</button>
        </div>
    </div>
</div>

<!-- MODAL: UBAH PASSWORD -->
<div class="modal-backdrop" id="modal-password">
    <div class="modal-box">
        <div class="modal-head">
            <div class="modal-title">Ubah Password</div>
            <button class="modal-close" onclick="closeModal('modal-password')">&times;</button>
        </div>
        <div class="form-group">
            <label class="form-label">Password Saat Ini</label>
            <input type="password" class="form-input" id="pw-current">
        </div>
        <div class="form-group">
            <label class="form-label">Password Baru</label>
            <input type="password" class="form-input" id="pw-new">
        </div>
        <div class="form-group">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" class="form-input" id="pw-confirm">
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeModal('modal-password')">Batal</button>
            <button type="button" class="btn-primary" onclick="savePassword()">Simpan Password</button>
        </div>
    </div>
</div>

<!-- MODAL: INFO / AKSES / BANTUAN -->
<div class="modal-backdrop" id="modal-info">
    <div class="modal-box">
        <div class="modal-head">
            <div class="modal-title" id="modal-info-title">Informasi</div>
            <button class="modal-close" onclick="closeModal('modal-info')">&times;</button>
        </div>
        <div id="modal-info-body" style="font-size:13px; color:#475569; line-height:1.6;"></div>
        <div class="modal-actions">
            <button type="button" class="btn-primary" onclick="closeModal('modal-info')">Tutup</button>
        </div>
    </div>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
let profileData = {};
let settingsData = {};

function showStatus(msg, isSuccess = true) {
    const banner = document.getElementById('status-banner');
    document.getElementById('status-text').textContent = msg;
    banner.classList.toggle('success', isSuccess);
}

// ===== LOAD PROFILE =====
async function loadProfile() {
    try {
        const res = await fetch('/api/mahasiswa/profile', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) { setProfileEmpty(); return; }
        const data = await res.json();
        profileData = data.data || data || {};

        const nama  = profileData.nama || profileData.name || '-';
        const npm   = profileData.npm || '-';
        const prodi = profileData.program_studi || profileData.prodi || '-';

        document.getElementById('prof-nama').textContent  = nama;
        document.getElementById('prof-npm').textContent   = npm;
        document.getElementById('prof-prodi').textContent = prodi;

        document.getElementById('topbar-name').textContent = nama;
        document.getElementById('topbar-npm').textContent  = npm;
        const initials = nama !== '-' ? nama.split(' ').map(w => w[0]).join('').substring(0,2).toUpperCase() : 'M';
        document.getElementById('topbar-avatar').textContent = initials;
    } catch (e) { setProfileEmpty(); }
}

function setProfileEmpty() {
    document.getElementById('prof-nama').textContent  = '-';
    document.getElementById('prof-npm').textContent   = '-';
    document.getElementById('prof-prodi').textContent = '-';
}

// ===== LOAD PENGATURAN =====
async function loadSettings() {
    try {
        const res = await fetch('/api/mahasiswa/pengaturan', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) { setSettingsEmpty(); return; }
        const data = await res.json();
        settingsData = data.data || data || {};

        document.getElementById('notif-email').checked      = Boolean(settingsData.notif_email);
        document.getElementById('notif-pengumuman').checked = Boolean(settingsData.notif_pengumuman);
        document.getElementById('notif-jadwal').checked     = Boolean(settingsData.notif_jadwal);

        const tema = settingsData.tema || 'terang';
        const teks = settingsData.ukuran_teks || 'sedang';
        document.getElementById('pref-tema').value = tema;
        document.getElementById('pref-teks').value = teks;
        applyPreferences(tema, teks);

        document.getElementById('verif-status').textContent = settingsData.verifikasi_login ? '(Aktif)' : '';
        document.getElementById('perangkat-aktif').textContent =
            settingsData.perangkat_aktif != null ? `${settingsData.perangkat_aktif} Perangkat aktif` : 'Belum ada data';
        document.getElementById('sesi-aktif').textContent =
            settingsData.sesi_aktif != null ? `${settingsData.sesi_aktif} Sesi aktif saat ini` : 'Belum ada data';
    } catch (e) { setSettingsEmpty(); }
}

function setSettingsEmpty() {
    document.getElementById('perangkat-aktif').textContent = 'Belum ada data';
    document.getElementById('sesi-aktif').textContent      = 'Belum ada data';
}

function applyPreferences(tema, teks) {
    document.body.classList.toggle('theme-dark', tema === 'gelap');
    document.body.classList.remove('text-small', 'text-large');
    if (teks === 'kecil') document.body.classList.add('text-small');
    if (teks === 'besar') document.body.classList.add('text-large');
}

// ===== SAVE NOTIFICATIONS =====
async function saveNotifications() {
    const payload = {
        notif_email: document.getElementById('notif-email').checked,
        notif_pengumuman: document.getElementById('notif-pengumuman').checked,
        notif_jadwal: document.getElementById('notif-jadwal').checked,
    };
    try {
        const res = await fetch('/api/mahasiswa/pengaturan/notifikasi', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: JSON.stringify(payload)
        });
        if (res.ok) showStatus('Pengaturan notifikasi berhasil diperbarui pada akun Anda');
        else showStatus('Gagal menyimpan pengaturan notifikasi', false);
    } catch (e) { showStatus('Terjadi kesalahan jaringan saat menyimpan notifikasi', false); }
}

// ===== SAVE PREFERENCES =====
async function savePreferensi() {
    const tema = document.getElementById('pref-tema').value;
    const ukuran_teks = document.getElementById('pref-teks').value;
    applyPreferences(tema, ukuran_teks);

    try {
        const res = await fetch('/api/mahasiswa/pengaturan/preferensi', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: JSON.stringify({ tema, ukuran_teks })
        });
        if (res.ok) showStatus('Preferensi tampilan berhasil disimpan pada akun Anda');
        else showStatus('Gagal menyimpan preferensi tampilan', false);
    } catch (e) { showStatus('Terjadi kesalahan jaringan saat menyimpan preferensi', false); }
}

// ===== MODALS =====
function openProfileModal() {
    document.getElementById('edit-nama').value    = profileData.nama || profileData.name || '';
    document.getElementById('edit-email').value   = profileData.email || '';
    document.getElementById('edit-telepon').value = profileData.telepon || profileData.no_hp || '';
    document.getElementById('modal-profil').classList.add('open');
}

async function saveProfile() {
    const payload = {
        nama: document.getElementById('edit-nama').value,
        email: document.getElementById('edit-email').value,
        telepon: document.getElementById('edit-telepon').value,
    };
    try {
        const res = await fetch('/api/mahasiswa/profile', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: JSON.stringify(payload)
        });
        if (res.ok) {
            closeModal('modal-profil');
            await loadProfile();
            showStatus('Profil berhasil diperbarui pada akun Anda');
        } else {
            const err = await res.json().catch(() => ({}));
            alert(err.message || 'Gagal memperbarui profil.');
        }
    } catch (e) { alert('Terjadi kesalahan jaringan.'); }
}

function openPasswordModal() {
    document.getElementById('pw-current').value = '';
    document.getElementById('pw-new').value = '';
    document.getElementById('pw-confirm').value = '';
    document.getElementById('modal-password').classList.add('open');
}

async function savePassword() {
    const current_password = document.getElementById('pw-current').value;
    const password = document.getElementById('pw-new').value;
    const password_confirmation = document.getElementById('pw-confirm').value;

    if (!current_password || !password || password !== password_confirmation) {
        alert('Periksa kembali password saat ini dan konfirmasi password baru.');
        return;
    }

    try {
        const res = await fetch('/api/mahasiswa/pengaturan/password', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: JSON.stringify({ current_password, password, password_confirmation })
        });
        if (res.ok) {
            closeModal('modal-password');
            showStatus('Password akun berhasil diperbarui');
        } else {
            const err = await res.json().catch(() => ({}));
            alert(err.message || 'Gagal mengubah password.');
        }
    } catch (e) { alert('Terjadi kesalahan jaringan.'); }
}

function openVerifikasiModal() {
    document.getElementById('modal-info-title').textContent = 'Verifikasi Login';
    const aktif = settingsData.verifikasi_login ? 'Aktif' : 'Nonaktif';
    document.getElementById('modal-info-body').innerHTML = `<p>Status verifikasi login saat ini: <strong>${aktif}</strong>.</p>`;
    document.getElementById('modal-info').classList.add('open');
}

async function openAksesModal() {
    document.getElementById('modal-info-title').textContent = 'Kelola Akses & Sesi';
    const body = document.getElementById('modal-info-body');
    body.innerHTML = '<p>Memuat daftar sesi aktif...</p>';
    document.getElementById('modal-info').classList.add('open');

    try {
        const res = await fetch('/api/mahasiswa/pengaturan/sesi', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) { body.innerHTML = '<p>Tidak ada data sesi yang tersedia.</p>'; return; }
        const data = await res.json();
        const sessions = data.data || data || [];
        if (!sessions.length) {
            body.innerHTML = '<p>Belum ada riwayat perangkat login.</p>';
            return;
        }
        body.innerHTML = sessions.map(s => `
            <div style="padding:8px 0;border-bottom:1px solid #e2e8f0;">
                <strong>${s.device || s.user_agent || 'Perangkat'}</strong><br>
                <small style="color:#64748b;">IP: ${s.ip_address || '-'} • ${s.last_active || ''}</small>
            </div>
        `).join('');
    } catch (e) {
        body.innerHTML = '<p>Gagal memuat daftar sesi aktif.</p>';
    }
}

function openHelpModal(type) {
    const titles = {
        panduan: 'Panduan Pengguna',
        faq: 'Pertanyaan Umum (FAQ)',
        admin: 'Hubungi Admin',
        bantuan: 'Buat Tiket Bantuan'
    };
    document.getElementById('modal-info-title').textContent = titles[type] || 'Bantuan & Informasi';
    const content = {
        panduan: '<p>Gunakan menu di sidebar kiri untuk mengakses KRS, Jadwal Kuliah, Nilai, KHS, Data Akademik, Keuangan, serta Presensi & Perizinan.</p>',
        faq: '<p><strong>Bagaimana cara mengisi KRS?</strong><br>Buka menu KRS, pilih periode aktif, lalu pilih mata kuliah sesuai batas SKS.</p><p style="margin-top:8px;"><strong>Bagaimana mengajukan izin?</strong><br>Buka menu Presensi & Perizinan lalu lengkapi form pengajuan dan unggah bukti.</p>',
        admin: '<p>Silakan hubungi bagian Akademik / IT Helpdesk kampus melalui email resmi atau loket layanan akademik.</p>',
        bantuan: '<p>Silakan sampaikan kendala Anda melalui layanan helpdesk akademik kampus agar dapat segera ditindaklanjuti.</p>'
    };
    document.getElementById('modal-info-body').innerHTML = content[type] || '';
    document.getElementById('modal-info').classList.add('open');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
}

// ===== FILTER SEARCH =====
function filterCards(q) {
    const query = q.trim().toLowerCase();
    document.querySelectorAll('.setting-card').forEach(card => {
        const kw = (card.dataset.keywords || '') + ' ' + card.textContent.toLowerCase();
        card.style.display = !query || kw.includes(query) ? 'flex' : 'none';
    });
}

// ===== LOGOUT =====
async function handleLogout() {
    try {
        await fetch('/api/logout', { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
    } finally {
        window.location.href = '/login';
    }
}

// ===== INIT =====
(async () => {
    await Promise.all([loadProfile(), loadSettings()]);
})();
</script>
</body>
</html>
