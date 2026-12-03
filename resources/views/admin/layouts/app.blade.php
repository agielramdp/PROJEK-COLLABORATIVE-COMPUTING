<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Admin SI-AKAD | Institut Informatika &amp; Komputer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        :root {
            --adm-font: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --adm-navy: #0e2954;
            --adm-navy-dark: #091d3d;
            --adm-navy-hover: rgba(255, 255, 255, 0.12);
            --adm-navy-active: rgba(255, 255, 255, 0.2);
            --adm-bg: #f6f7f9;
            --adm-card: #ffffff;
            --adm-border: #e2e8f0;
            --adm-text: #0f172a;
            --adm-muted: #64748b;
        }

        @keyframes admFadeSlideUp {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes admModalPop {
            from { opacity: 0; transform: scale(0.96) translateY(6px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        body {
            font-family: var(--adm-font);
            background-color: var(--adm-bg);
            color: var(--adm-text);
            margin: 0;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== SIDEBAR (IDENTIK DENGAN DOSEN PENGAJAR, TEMA BIRU NAVY ADMIN) ===== */
        .adm-sidebar {
            width: 262px;
            background: linear-gradient(180deg, #0e2954 0%, #091c3a 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.28) transparent;
            padding: 18px 12px 16px;
            z-index: 50;
            box-shadow: 4px 0 22px rgba(15, 23, 42, 0.1);
        }

        .adm-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 4px 8px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.18);
            margin-bottom: 14px;
            text-decoration: none;
            color: #ffffff;
        }

        .adm-brand-title { font-size: 18px; font-weight: 800; letter-spacing: 0.4px; line-height: 1.15; }
        .adm-brand-sub1 { font-size: 10px; font-weight: 600; color: rgba(255,255,255,0.92); line-height: 1.25; }
        .adm-brand-sub2 { font-size: 8.8px; color: rgba(255,255,255,0.75); line-height: 1.2; }

        .adm-nav {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .adm-nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 11px;
            border-radius: 9px;
            color: #e2e8f0;
            text-decoration: none;
            transition: all 0.16s ease;
            border: 1px solid transparent;
            position: relative;
        }

        .adm-nav-item:hover {
            background-color: var(--adm-navy-hover);
            color: #ffffff;
        }

        .adm-nav-item.active {
            background-color: var(--adm-navy-active);
            border-color: rgba(255, 255, 255, 0.4);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.14);
        }

        .adm-nav-icon {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            opacity: 0.95;
        }

        .adm-nav-texts {
            display: flex;
            flex-direction: column;
            min-width: 0;
            flex: 1;
        }

        .adm-nav-title {
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .adm-nav-item.active .adm-nav-title { font-weight: 700; }

        .adm-nav-sub {
            font-size: 10px;
            color: rgba(226, 232, 240, 0.72);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .adm-sidebar-footer {
            padding-top: 12px;
            margin-top: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.18);
        }

        .adm-logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 12px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #ffffff;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.18s;
        }

        .adm-logout-btn:hover { background: rgba(220, 38, 38, 0.35); }

        /* ===== MAIN AREA & TOP HEADER ===== */
        .adm-main {
            margin-left: 262px;
            width: calc(100% - 262px);
            min-width: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--adm-bg);
        }

        .adm-topbar {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px) saturate(160%);
            -webkit-backdrop-filter: blur(14px) saturate(160%);
            border-bottom: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 3px 16px rgba(15, 23, 42, 0.04);
            padding: 13px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
            position: sticky;
            top: 0;
            z-index: 40;
            transition: background 0.2s ease, box-shadow 0.2s ease;
        }

        .adm-greeting {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .adm-mobile-toggle {
            display: none;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 7px 9px;
            cursor: pointer;
            color: #0f172a;
        }

        .adm-avatar-blue {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, #93c5fd 0%, #60a5fa 100%);
            color: #e0f2fe;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(59, 130, 246, 0.18);
        }

        .adm-greet-sub { font-size: 12.5px; color: #475569; font-weight: 500; line-height: 1.2; }
        .adm-greet-title { font-size: 21px; font-weight: 800; color: #0f172a; line-height: 1.15; margin: 1px 0 2px; }
        .adm-greet-meta { font-size: 12px; color: #64748b; font-weight: 500; }

        .adm-top-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .adm-search-wrap {
            position: relative;
            width: 280px;
        }
        .adm-search-wrap input {
            width: 100%;
            padding: 8px 28px 8px 34px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 9999px;
            font-family: inherit;
            font-size: 12px;
            color: #0f172a;
            outline: none;
        }
        .adm-search-wrap input:focus {
            background: #ffffff;
            border-color: var(--adm-navy);
            box-shadow: 0 0 0 3px rgba(14, 41, 84, 0.12);
        }
        .adm-search-icon {
            position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
            width: 15px; height: 15px; color: #94a3b8; pointer-events: none;
        }
        .adm-search-results {
            position: absolute; top: calc(100% + 6px); left: 0; right: 0;
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.14); z-index: 90;
            max-height: 280px; overflow-y: auto; display: none;
        }
        .adm-search-results.open { display: block; }
        .adm-search-item {
            display: block; padding: 9px 13px; text-decoration: none; color: #0f172a;
            border-bottom: 1px solid #f1f5f9; font-size: 12px;
        }
        .adm-search-item:hover { background: #eff6ff; }
        .adm-search-item strong { display: block; font-size: 12.5px; color: #0e2954; }
        .adm-search-item span { font-size: 11px; color: #64748b; }

        .adm-notif-wrap { position: relative; }
        .adm-notif-btn {
            position: relative; width: 38px; height: 38px; border-radius: 50%;
            background: #f8fafc; border: 1px solid #e2e8f0;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: #0f172a;
        }
        .adm-notif-btn:hover { background: #eff6ff; border-color: #93c5fd; }
        .adm-notif-badge {
            position: absolute; top: -3px; right: -3px;
            background: #ef4444; color: #ffffff; font-size: 10px; font-weight: 800;
            min-width: 17px; height: 17px; border-radius: 9999px;
            display: none; align-items: center; justify-content: center;
            padding: 0 4px; border: 2px solid #ffffff;
        }
        .adm-notif-badge.show { display: flex; }
        .adm-notif-panel {
            position: absolute; top: calc(100% + 8px); right: 0; width: 340px;
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.16); z-index: 95;
            display: none; overflow: hidden;
        }
        .adm-notif-panel.open { display: block; animation: admModalPop 0.16s ease; }
        .adm-notif-item {
            display: flex; gap: 10px; padding: 10px 14px; text-decoration: none;
            color: #0f172a; border-bottom: 1px solid #f1f5f9; transition: background 0.12s;
        }
        .adm-notif-item:hover { background: #f8fafc; }
        .adm-notif-item.unread { background: #eff6ff; }
        .adm-notif-dot { width: 8px; height: 8px; border-radius: 50%; background: #2563eb; margin-top: 5px; flex-shrink: 0; }
        .adm-notif-item:not(.unread) .adm-notif-dot { background: #cbd5e1; }

        @media (max-width: 760px) {
            .adm-search-wrap { display: none; }
        }

        .adm-profile-pill {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 5px 12px 5px 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9999px;
            text-decoration: none;
            color: #0f172a;
            transition: background 0.15s, border-color 0.15s;
        }

        .adm-profile-pill:hover { background: #eff6ff; border-color: #93c5fd; }

        .adm-profile-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #0e2954;
            color: #ffffff;
            font-size: 12px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .adm-profile-role { font-size: 12px; font-weight: 700; color: #0f172a; }

        .adm-breadcrumb-row {
            padding: 12px 28px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .adm-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
        }

        .adm-breadcrumb a { color: var(--adm-navy); text-decoration: none; font-weight: 600; }
        .adm-breadcrumb strong { color: #0f172a; font-weight: 700; }

        .adm-content {
            padding: 18px 28px 34px;
            flex: 1;
            animation: admFadeSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        button, .btn, [class*="btn-"] { transition: all 0.16s ease; }
        button:active, .btn:active, [class*="btn-"]:active { transform: scale(0.98); }
        input, select, textarea { transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease; }

        .modal-backdrop, .modal-overlay { backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px); }
        .modal-backdrop.open .modal-box, .modal-overlay.open .modal-card { animation: admModalPop 0.2s cubic-bezier(0.16, 1, 0.3, 1); }

        @media (max-width: 960px) {
            .adm-sidebar {
                left: -280px;
                transition: left 0.22s ease;
            }
            .adm-sidebar.mobile-open { left: 0; }
            .adm-main {
                margin-left: 0;
                width: 100%;
            }
            .adm-mobile-toggle { display: inline-flex; }
        }

        @media (max-width: 640px) {
            .adm-topbar { padding: 12px 16px; }
            .adm-content { padding: 16px; }
            .adm-breadcrumb-row { padding: 12px 16px 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR ADMIN -->
<aside class="adm-sidebar" id="adm-sidebar">
    <a href="{{ route('admin.dashboard') }}" class="adm-brand">
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" width="38" height="38" style="flex-shrink:0;">
            <path d="M12 30C12 30 25 38 50 38C75 38 88 30 88 30C88 30 92 68 50 94C8 68 12 30 12 30Z" fill="#ffffff" fill-opacity="0.14"/>
            <path d="M22 40C22 40 32 44 47 45V78C32 77 22 72 22 72V40Z" fill="#FFFFFF"/>
            <path d="M78 40C78 40 68 44 53 45V78C68 77 78 72 78 72V40Z" fill="#FFFFFF"/>
            <path d="M50 8L62 23H38L50 8Z" fill="#F5C036"/>
            <circle cx="50" cy="24" r="3.5" fill="#F5C036"/>
            <path d="M48 45H52V76H48V45Z" fill="#F5C036"/>
        </svg>
        <div>
            <div class="adm-brand-title">SI-AKAD</div>
            <div class="adm-brand-sub1">Sistem Informasi Akademik</div>
            <div class="adm-brand-sub2">Institut Informatika &amp; Komputer</div>
        </div>
    </a>

    <ul class="adm-nav">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="adm-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg class="adm-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <div class="adm-nav-texts">
                    <span class="adm-nav-title">Dashboard</span>
                    <span class="adm-nav-sub">Ringkasan Sistem</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.users.index') }}" class="adm-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <svg class="adm-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <div class="adm-nav-texts">
                    <span class="adm-nav-title">Manajemen Pengguna</span>
                    <span class="adm-nav-sub">Akun, Role &amp; Akses</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.master-data') }}" class="adm-nav-item {{ request()->routeIs('admin.master-data*') ? 'active' : '' }}">
                <svg class="adm-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                <div class="adm-nav-texts">
                    <span class="adm-nav-title">Master Data Akademik</span>
                    <span class="adm-nav-sub">Prodi, Kurikulum &amp; MK</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.schedules.index') }}" class="adm-nav-item {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}">
                <svg class="adm-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <div class="adm-nav-texts">
                    <span class="adm-nav-title">Jadwal Kuliah &amp; Ujian</span>
                    <span class="adm-nav-sub">Plotting Ruang &amp; Waktu</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.lecturer-assignments.index') }}" class="adm-nav-item {{ request()->routeIs('admin.lecturer-assignments.*') ? 'active' : '' }}">
                <svg class="adm-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                <div class="adm-nav-texts">
                    <span class="adm-nav-title">Penugasan Dosen</span>
                    <span class="adm-nav-sub">Pengampu &amp; Dosen Wali</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.krs-khs.index') }}" class="adm-nav-item {{ request()->routeIs('admin.krs-khs.*') ? 'active' : '' }}">
                <svg class="adm-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                <div class="adm-nav-texts">
                    <span class="adm-nav-title">KRS &amp; KHS</span>
                    <span class="adm-nav-sub">Periode &amp; Validasi Nilai</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.announcements.index') }}" class="adm-nav-item {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                <svg class="adm-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <div class="adm-nav-texts">
                    <span class="adm-nav-title">Pengumuman</span>
                    <span class="adm-nav-sub">Informasi &amp; Kalender</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.audit-logs.index') }}" class="adm-nav-item {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">
                <svg class="adm-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <div class="adm-nav-texts">
                    <span class="adm-nav-title">Audit Log</span>
                    <span class="adm-nav-sub">Riwayat Aktivitas</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.settings.index') }}" class="adm-nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <svg class="adm-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                <div class="adm-nav-texts">
                    <span class="adm-nav-title">Pengaturan</span>
                    <span class="adm-nav-sub">Konfigurasi Sistem</span>
                </div>
            </a>
        </li>
    </ul>

    <div class="adm-sidebar-footer">
        <button type="button" class="adm-logout-btn" onclick="handleLogout()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            <span>Keluar Sistem</span>
        </button>
    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="adm-main">
    <header class="adm-topbar">
        <div class="adm-greeting">
            <button type="button" class="adm-mobile-toggle" onclick="document.getElementById('adm-sidebar').classList.toggle('mobile-open')" aria-label="Menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
            <div class="adm-avatar-blue">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
            </div>
            <div>
                <div class="adm-greet-sub">@yield('top_sub', 'Universitas Informatika & Komputer')</div>
                <div class="adm-greet-title">@yield('page_title', 'Dashboard Admin')</div>
                <div class="adm-greet-meta">@yield('top_meta', 'Administrator Sistem Informasi Akademik')</div>
            </div>
        </div>

        <div class="adm-top-actions">
            @yield('topbar_extra')
            <div class="adm-search-wrap">
                <svg class="adm-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" id="adm-global-search" placeholder="Cari menu, pengguna, atau data...">
                <div class="adm-search-results" id="adm-search-results"></div>
            </div>

            <div class="adm-notif-wrap" id="adm-notif-wrap">
                <button type="button" class="adm-notif-btn" id="adm-notif-toggle" title="Notifikasi Admin">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <span class="adm-notif-badge" id="adm-notif-badge">0</span>
                </button>
                <div class="adm-notif-panel" id="adm-notif-panel">
                    <div style="padding:12px 14px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-size:13px;font-weight:800;color:#0f172a;">Notifikasi Admin</span>
                        <button type="button" onclick="markAllAdminNotificationsRead()" style="border:none;background:none;color:#0e2954;font-size:11.5px;font-weight:700;cursor:pointer;">Tandai Semua Dibaca</button>
                    </div>
                    <div id="adm-notif-list" style="max-height:300px;overflow-y:auto;">
                        <div style="padding:18px;text-align:center;color:#64748b;font-size:12px;">Memuat notifikasi...</div>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.settings.index') }}" class="adm-profile-pill" title="Pengaturan Admin">
                <div class="adm-profile-circle">A</div>
                <span class="adm-profile-role">{{ auth()->user()->name ?? 'Administrator' }}</span>
            </a>
        </div>
    </header>

    @hasSection('breadcrumb')
        <div class="adm-breadcrumb-row">
            <div class="adm-breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <span>/</span>
                <strong>@yield('breadcrumb')</strong>
            </div>
        </div>
    @endif

    <main class="adm-content">
        @yield('content')
    </main>
</div>

<script>
    async function handleLogout() {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
        try {
            await fetch('/api/logout', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
            });
        } finally {
            window.location.href = '/login';
        }
    }

    const ADM_READ_KEY = 'siakad_admin_notif_read_at';
    let adminNotifications = [];

    function escAdm(str) {
        return String(str ?? '').replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
    }

    async function loadAdminNotifications() {
        const listEl = document.getElementById('adm-notif-list');
        const badgeEl = document.getElementById('adm-notif-badge');
        try {
            const [logsRes, annRes] = await Promise.allSettled([
                fetch('/api/admin/audit-logs?per_page=5', { headers: { 'Accept': 'application/json' } }),
                fetch('/api/admin/announcements?per_page=5', { headers: { 'Accept': 'application/json' } }),
            ]);

            const items = [];

            if (logsRes.status === 'fulfilled' && logsRes.value.ok) {
                const json = await logsRes.value.json();
                const rows = json.data?.data || json.data || [];
                (Array.isArray(rows) ? rows.slice(0, 5) : []).forEach(r => {
                    items.push({
                        title: r.action || r.module || 'Aktivitas Sistem',
                        desc: r.description || (r.user_name ? `Oleh ${r.user_name}` : 'Aktivitas tercatat di Audit Log'),
                        time: r.created_at || '',
                        url: '{{ route("admin.audit-logs.index") }}'
                    });
                });
            }

            if (annRes.status === 'fulfilled' && annRes.value.ok) {
                const json = await annRes.value.json();
                const rows = json.data?.data || json.data || [];
                (Array.isArray(rows) ? rows.slice(0, 5) : []).forEach(a => {
                    items.push({
                        title: 'Pengumuman: ' + (a.title || 'Informasi'),
                        desc: (a.content || '').replace(/<[^>]*>/g, '').slice(0, 80),
                        time: a.created_at || a.published_at || '',
                        url: '{{ route("admin.announcements.index") }}'
                    });
                });
            }

            items.sort((a, b) => new Date(b.time || 0) - new Date(a.time || 0));
            adminNotifications = items.slice(0, 8);

            const readAt = Number(localStorage.getItem(ADM_READ_KEY) || 0);
            let unreadCount = 0;

            if (!adminNotifications.length) {
                listEl.innerHTML = '<div style="padding:20px;text-align:center;color:#64748b;font-size:12px;">Belum ada notifikasi terbaru.</div>';
                badgeEl.classList.remove('show');
                return;
            }

            listEl.innerHTML = adminNotifications.map(item => {
                const ts = item.time ? new Date(item.time).getTime() : Date.now();
                const isUnread = ts > readAt;
                if (isUnread) unreadCount++;
                const timeText = item.time ? new Date(item.time).toLocaleString('id-ID', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' }) : '';
                return `
                    <a href="${escAdm(item.url)}" class="adm-notif-item ${isUnread ? 'unread' : ''}">
                        <span class="adm-notif-dot"></span>
                        <div style="min-width:0;flex:1;">
                            <div style="font-size:12px;font-weight:700;color:#0f172a;">${escAdm(item.title)}</div>
                            <div style="font-size:11px;color:#64748b;margin-top:2px;line-height:1.35;">${escAdm(item.desc)}</div>
                            ${timeText ? `<div style="font-size:10px;color:#94a3b8;margin-top:3px;">${escAdm(timeText)}</div>` : ''}
                        </div>
                    </a>
                `;
            }).join('');

            badgeEl.textContent = unreadCount > 9 ? '9+' : String(unreadCount);
            badgeEl.classList.toggle('show', unreadCount > 0);
        } catch (e) {
            if (listEl) listEl.innerHTML = '<div style="padding:18px;text-align:center;color:#64748b;font-size:12px;">Gagal memuat notifikasi.</div>';
        }
    }

    function markAllAdminNotificationsRead() {
        localStorage.setItem(ADM_READ_KEY, String(Date.now()));
        document.querySelectorAll('#adm-notif-list .adm-notif-item.unread').forEach(el => el.classList.remove('unread'));
        const badgeEl = document.getElementById('adm-notif-badge');
        if (badgeEl) {
            badgeEl.textContent = '0';
            badgeEl.classList.remove('show');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('adm-notif-toggle');
        const panelEl = document.getElementById('adm-notif-panel');
        if (toggleBtn && panelEl) {
            toggleBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                panelEl.classList.toggle('open');
            });
            document.addEventListener('click', (e) => {
                if (!e.target.closest('#adm-notif-wrap')) panelEl.classList.remove('open');
            });
        }

        const searchInput = document.getElementById('adm-global-search');
        const searchResults = document.getElementById('adm-search-results');
        const menuLinks = [
            { title: 'Dashboard', sub: 'Ringkasan sistem & statistik', url: '{{ route("admin.dashboard") }}' },
            { title: 'Manajemen Pengguna', sub: 'Kelola akun mahasiswa, dosen, admin', url: '{{ route("admin.users.index") }}' },
            { title: 'Master Data Akademik', sub: 'Fakultas, prodi, kurikulum, mata kuliah', url: '{{ route("admin.master-data") }}' },
            { title: 'Jadwal Kuliah & Ujian', sub: 'Plotting jadwal ruang & pengawas', url: '{{ route("admin.schedules.index") }}' },
            { title: 'Penugasan Dosen', sub: 'Dosen pengampu & dosen wali', url: '{{ route("admin.lecturer-assignments.index") }}' },
            { title: 'KRS & KHS', sub: 'Periode KRS & validasi nilai', url: '{{ route("admin.krs-khs.index") }}' },
            { title: 'Pengumuman', sub: 'Buat & kelola pengumuman kampus', url: '{{ route("admin.announcements.index") }}' },
            { title: 'Audit Log', sub: 'Riwayat aktivitas pengguna & sistem', url: '{{ route("admin.audit-logs.index") }}' },
            { title: 'Pengaturan Sistem', sub: 'Konfigurasi global akademik', url: '{{ route("admin.settings.index") }}' },
        ];

        if (searchInput && searchResults) {
            searchInput.addEventListener('input', () => {
                const q = searchInput.value.trim().toLowerCase();
                if (!q) { searchResults.classList.remove('open'); return; }
                const matches = menuLinks.filter(m => m.title.toLowerCase().includes(q) || m.sub.toLowerCase().includes(q));
                searchResults.innerHTML = matches.length
                    ? matches.map(m => `<a class="adm-search-item" href="${m.url}"><strong>${m.title}</strong><span>${m.sub}</span></a>`).join('')
                    : '<div style="padding:12px;text-align:center;color:#64748b;font-size:12px;">Menu tidak ditemukan</div>';
                searchResults.classList.add('open');
            });
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.adm-search-wrap')) searchResults.classList.remove('open');
            });
        }

        loadAdminNotifications();
    });
</script>
@stack('scripts')
</body>
</html>
