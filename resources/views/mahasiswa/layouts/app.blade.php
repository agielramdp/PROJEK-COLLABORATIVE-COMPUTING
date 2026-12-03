<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - Mahasiswa SI-AKAD | Institut Informatika &amp; Komputer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        :root {
            --mhs-font: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --mhs-green: #1a4731;
            --mhs-green-dark: #133524;
            --mhs-green-btn: #256346;
            --mhs-green-hover: rgba(255, 255, 255, 0.12);
            --mhs-green-active: rgba(255, 255, 255, 0.2);
            --mhs-bg: #f6f7f9;
            --mhs-card: #ffffff;
            --mhs-border: #e2e8f0;
            --mhs-text: #0f172a;
            --mhs-muted: #64748b;
            --green-900: #1a4731;
            --green-700: #256346;
            --green-600: #2d7a56;
            --green-100: #d1fae5;
            --radius: 14px;
            --shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        @keyframes mhsFadeSlideUp {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes mhsModalPop {
            from { opacity: 0; transform: scale(0.96) translateY(6px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        body {
            font-family: var(--mhs-font);
            background-color: var(--mhs-bg);
            color: var(--mhs-text);
            margin: 0;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== SIDEBAR (IDENTIK DENGAN DOSEN PENGAJAR, TEMA HIJAU MAHASISWA) ===== */
        .mhs-sidebar {
            width: 262px;
            background: linear-gradient(180deg, #1d5037 0%, #153c29 100%);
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
            box-shadow: 4px 0 22px rgba(15, 23, 42, 0.09);
        }

        .mhs-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 4px 8px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 14px;
            text-decoration: none;
            color: #ffffff;
        }

        .mhs-brand-title { font-size: 18px; font-weight: 800; letter-spacing: 0.4px; line-height: 1.15; }
        .mhs-brand-sub1 { font-size: 10px; font-weight: 600; color: rgba(255,255,255,0.92); line-height: 1.25; }
        .mhs-brand-sub2 { font-size: 8.8px; color: rgba(255,255,255,0.78); line-height: 1.2; }

        .mhs-nav {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .mhs-nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 11px;
            border-radius: 9px;
            color: #ecfdf5;
            text-decoration: none;
            transition: all 0.16s ease;
            border: 1px solid transparent;
            position: relative;
        }

        .mhs-nav-item:hover {
            background-color: var(--mhs-green-hover);
            color: #ffffff;
        }

        .mhs-nav-item.active {
            background-color: var(--mhs-green-active);
            border-color: rgba(255, 255, 255, 0.4);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
        }

        .mhs-nav-icon {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            opacity: 0.95;
        }

        .mhs-nav-texts {
            display: flex;
            flex-direction: column;
            min-width: 0;
            flex: 1;
        }

        .mhs-nav-title {
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mhs-nav-item.active .mhs-nav-title { font-weight: 700; }

        .mhs-nav-sub {
            font-size: 10px;
            color: rgba(209, 250, 229, 0.78);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mhs-sidebar-footer {
            padding-top: 12px;
            margin-top: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .mhs-logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 12px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #ffffff;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.18s;
        }

        .mhs-logout-btn:hover { background: rgba(220, 38, 38, 0.35); }

        /* ===== MAIN AREA & TOP HEADER ===== */
        .mhs-main {
            margin-left: 262px;
            width: calc(100% - 262px);
            min-width: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--mhs-bg);
        }

        .mhs-topbar {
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

        .mhs-greeting {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .mhs-mobile-toggle {
            display: none;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 7px 9px;
            cursor: pointer;
            color: #0f172a;
        }

        .mhs-avatar-blue {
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

        .mhs-greet-sub { font-size: 12.5px; color: #475569; font-weight: 500; line-height: 1.2; }
        .mhs-greet-title { font-size: 21px; font-weight: 800; color: #0f172a; line-height: 1.15; margin: 1px 0 2px; }
        .mhs-greet-meta { font-size: 12px; color: #64748b; font-weight: 500; }

        .mhs-top-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mhs-search-wrap {
            position: relative;
            width: 280px;
        }
        .mhs-search-wrap input {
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
        .mhs-search-wrap input:focus {
            background: #ffffff;
            border-color: var(--mhs-green);
            box-shadow: 0 0 0 3px rgba(26, 71, 49, 0.12);
        }
        .mhs-search-icon {
            position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
            width: 15px; height: 15px; color: #94a3b8; pointer-events: none;
        }
        .mhs-search-results {
            position: absolute; top: calc(100% + 6px); left: 0; right: 0;
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.14); z-index: 90;
            max-height: 280px; overflow-y: auto; display: none;
        }
        .mhs-search-results.open { display: block; }
        .mhs-search-item {
            display: block; padding: 9px 13px; text-decoration: none; color: #0f172a;
            border-bottom: 1px solid #f1f5f9; font-size: 12px;
        }
        .mhs-search-item:hover { background: #ecfdf5; }
        .mhs-search-item strong { display: block; font-size: 12.5px; color: #1a4731; }
        .mhs-search-item span { font-size: 11px; color: #64748b; }

        .mhs-notif-wrap { position: relative; }
        .mhs-notif-btn {
            position: relative;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #0f172a;
            transition: background 0.15s, border-color 0.15s;
        }

        .mhs-notif-btn:hover { background: #ecfdf5; border-color: #6ee7b7; }

        .mhs-notif-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            background: #ef4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            min-width: 17px;
            height: 17px;
            border-radius: 9999px;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            border: 2px solid #ffffff;
        }
        .mhs-notif-badge.show { display: flex; }

        .mhs-notif-panel {
            position: absolute; top: calc(100% + 8px); right: 0; width: 340px;
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.16); z-index: 95;
            display: none; overflow: hidden;
        }
        .mhs-notif-panel.open { display: block; animation: mhsModalPop 0.16s ease; }
        .mhs-notif-item {
            display: flex; gap: 10px; padding: 10px 14px; text-decoration: none;
            color: #0f172a; border-bottom: 1px solid #f1f5f9; transition: background 0.12s;
        }
        .mhs-notif-item:hover { background: #f8fafc; }
        .mhs-notif-item.unread { background: #ecfdf5; }
        .mhs-notif-dot { width: 8px; height: 8px; border-radius: 50%; background: #16a34a; margin-top: 5px; flex-shrink: 0; }
        .mhs-notif-item:not(.unread) .mhs-notif-dot { background: #cbd5e1; }

        @media (max-width: 760px) {
            .mhs-search-wrap { display: none; }
        }

        .mhs-profile-pill {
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

        .mhs-profile-pill:hover { background: #ecfdf5; border-color: #6ee7b7; }

        .mhs-profile-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #1a4731;
            color: #ffffff;
            font-size: 12px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mhs-profile-role { font-size: 12px; font-weight: 700; color: #0f172a; }

        .mhs-breadcrumb-row {
            padding: 12px 28px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .mhs-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
        }

        .mhs-breadcrumb a { color: var(--mhs-green); text-decoration: none; font-weight: 600; }
        .mhs-breadcrumb strong { color: #0f172a; font-weight: 700; }

        .mhs-content {
            padding: 18px 28px 34px;
            flex: 1;
            animation: mhsFadeSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        /* Tactile button & smooth transition defaults */
        button, .btn, [class*="btn-"] { transition: all 0.16s ease; }
        button:active, .btn:active, [class*="btn-"]:active { transform: scale(0.98); }
        input, select, textarea { transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease; }

        .modal-backdrop { backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px); }
        .modal-backdrop.open .modal-box { animation: mhsModalPop 0.2s cubic-bezier(0.16, 1, 0.3, 1); }

        @media (max-width: 960px) {
            .mhs-sidebar {
                left: -280px;
                transition: left 0.22s ease;
            }
            .mhs-sidebar.mobile-open { left: 0; }
            .mhs-main {
                margin-left: 0;
                width: 100%;
            }
            .mhs-mobile-toggle { display: inline-flex; }
        }

        @media (max-width: 640px) {
            .mhs-topbar { padding: 12px 16px; }
            .mhs-content { padding: 16px; }
            .mhs-breadcrumb-row { padding: 12px 16px 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR MAHASISWA -->
<aside class="mhs-sidebar" id="mhs-sidebar">
    <a href="{{ route('mahasiswa.dashboard') }}" class="mhs-brand">
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" width="38" height="38" style="flex-shrink:0;">
            <path d="M12 30C12 30 25 38 50 38C75 38 88 30 88 30C88 30 92 68 50 94C8 68 12 30 12 30Z" fill="#ffffff" fill-opacity="0.16"/>
            <path d="M12 30C12 30 25 38 50 38C75 38 88 30 88 30C88 30 92 68 50 94C8 68 12 30 12 30Z" stroke="#ffffff" stroke-width="5.5" stroke-linejoin="round"/>
            <path d="M22 46C34 50 48 52 50 56C52 52 66 50 78 46V70C66 74 52 76 50 80C48 76 34 74 22 70V46Z" stroke="#ffffff" stroke-width="4.5" stroke-linejoin="round"/>
            <path d="M50 56V80" stroke="#ffffff" stroke-width="4.5" stroke-linecap="round"/>
            <circle cx="50" cy="21" r="7" fill="#ffffff"/>
        </svg>
        <div>
            <div class="mhs-brand-title">SI-AKAD</div>
            <div class="mhs-brand-sub1">Sistem Informasi Akademik</div>
            <div class="mhs-brand-sub2">Institut Informatika &amp; Komputer</div>
        </div>
    </a>

    <ul class="mhs-nav">
        <li>
            <a href="{{ route('mahasiswa.dashboard') }}" class="mhs-nav-item {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
                <svg class="mhs-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <div class="mhs-nav-texts">
                    <span class="mhs-nav-title">Beranda</span>
                    <span class="mhs-nav-sub">Ringkasan Akademik</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('mahasiswa.krs') }}" class="mhs-nav-item {{ request()->routeIs('mahasiswa.krs') ? 'active' : '' }}">
                <svg class="mhs-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                <div class="mhs-nav-texts">
                    <span class="mhs-nav-title">KRS</span>
                    <span class="mhs-nav-sub">Kartu Rencana Studi</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('mahasiswa.jadwal-kuliah') }}" class="mhs-nav-item {{ request()->routeIs('mahasiswa.jadwal-kuliah') ? 'active' : '' }}">
                <svg class="mhs-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <div class="mhs-nav-texts">
                    <span class="mhs-nav-title">Jadwal Kuliah</span>
                    <span class="mhs-nav-sub">Kalender &amp; Ruang Kelas</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('mahasiswa.nilai') }}" class="mhs-nav-item {{ request()->routeIs('mahasiswa.nilai') ? 'active' : '' }}">
                <svg class="mhs-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                <div class="mhs-nav-texts">
                    <span class="mhs-nav-title">Nilai</span>
                    <span class="mhs-nav-sub">Nilai &amp; Riwayat Mata Kuliah</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('mahasiswa.khs') }}" class="mhs-nav-item {{ request()->routeIs('mahasiswa.khs') ? 'active' : '' }}">
                <svg class="mhs-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                <div class="mhs-nav-texts">
                    <span class="mhs-nav-title">Kartu Hasil Studi (KHS)</span>
                    <span class="mhs-nav-sub">IPS, IPK &amp; Unduh PDF</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('mahasiswa.data-akademik') }}" class="mhs-nav-item {{ request()->routeIs('mahasiswa.data-akademik') ? 'active' : '' }}">
                <svg class="mhs-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <div class="mhs-nav-texts">
                    <span class="mhs-nav-title">Data Akademik</span>
                    <span class="mhs-nav-sub">Tren IPK &amp; Progres SKS</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('mahasiswa.keuangan') }}" class="mhs-nav-item {{ request()->routeIs('mahasiswa.keuangan') ? 'active' : '' }}">
                <svg class="mhs-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                <div class="mhs-nav-texts">
                    <span class="mhs-nav-title">Keuangan</span>
                    <span class="mhs-nav-sub">Tagihan &amp; Pembayaran</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('mahasiswa.presensi') }}" class="mhs-nav-item {{ request()->routeIs('mahasiswa.presensi') ? 'active' : '' }}">
                <svg class="mhs-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                <div class="mhs-nav-texts">
                    <span class="mhs-nav-title">Presensi &amp; Perizinan</span>
                    <span class="mhs-nav-sub">Scan QR &amp; Ajukan Izin</span>
                </div>
            </a>
        </li>
        <li>
            <a href="{{ route('mahasiswa.pengaturan') }}" class="mhs-nav-item {{ request()->routeIs('mahasiswa.pengaturan') ? 'active' : '' }}">
                <svg class="mhs-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                <div class="mhs-nav-texts">
                    <span class="mhs-nav-title">Pengaturan</span>
                    <span class="mhs-nav-sub">Profil, Keamanan &amp; Tema</span>
                </div>
            </a>
        </li>
    </ul>

    <div class="mhs-sidebar-footer">
        <button type="button" class="mhs-logout-btn" onclick="handleLogout()">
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
<div class="mhs-main">
    <header class="mhs-topbar">
        <div class="mhs-greeting">
            <button type="button" class="mhs-mobile-toggle" onclick="document.getElementById('mhs-sidebar').classList.toggle('mobile-open')" aria-label="Menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
            <div class="mhs-avatar-blue">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
            </div>
            <div>
                <div class="mhs-greet-sub">@yield('top_sub', 'Universitas Informatika & Komputer')</div>
                <div class="mhs-greet-title" id="mhs-top-title">@yield('page_title', 'Mahasiswa')</div>
                <div class="mhs-greet-meta" id="mhs-top-meta">memuat data...</div>
            </div>
        </div>

        <div class="mhs-top-actions">
            @yield('topbar_extra')
            <div class="mhs-search-wrap">
                <svg class="mhs-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" id="mhs-global-search" placeholder="Cari menu, KRS, nilai, atau jadwal...">
                <div class="mhs-search-results" id="mhs-search-results"></div>
            </div>

            <div class="mhs-notif-wrap" id="mhs-notif-wrap">
                <button type="button" class="mhs-notif-btn" id="mhs-notif-toggle" title="Notifikasi Mahasiswa">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <span class="mhs-notif-badge" id="mhs-notif-badge">0</span>
                </button>
                <div class="mhs-notif-panel" id="mhs-notif-panel">
                    <div style="padding:12px 14px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-size:13px;font-weight:800;color:#0f172a;">Notifikasi Mahasiswa</span>
                        <button type="button" onclick="markAllMhsNotificationsRead()" style="border:none;background:none;color:#1a4731;font-size:11.5px;font-weight:700;cursor:pointer;">Tandai Semua Dibaca</button>
                    </div>
                    <div id="mhs-notif-list" style="max-height:300px;overflow-y:auto;">
                        <div style="padding:18px;text-align:center;color:#64748b;font-size:12px;">Memuat notifikasi...</div>
                    </div>
                </div>
            </div>

            <a href="{{ route('mahasiswa.pengaturan') }}" class="mhs-profile-pill" title="Pengaturan Akun Mahasiswa">
                <div class="mhs-profile-circle" id="mhs-pill-initial">M</div>
                <span class="mhs-profile-role" id="mhs-pill-name">Mahasiswa</span>
            </a>
        </div>
    </header>

    @hasSection('breadcrumb')
        <div class="mhs-breadcrumb-row">
            <div class="mhs-breadcrumb">
                <a href="{{ route('mahasiswa.dashboard') }}">Beranda</a>
                <span>/</span>
                <strong>@yield('breadcrumb')</strong>
            </div>
        </div>
    @endif

    <main class="mhs-content">
        @yield('content')
    </main>
</div>

<script>
    const MHS_CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

    async function loadMahasiswaHeaderProfile() {
        try {
            const res = await fetch('/api/mahasiswa/profile', { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const json = await res.json();
            const p = json.data || json || {};
            const nama  = p.nama || p.name || 'Mahasiswa';
            const prodi = p.program_studi || p.prodi || '';
            const npm   = p.npm || '';
            const metaEl = document.getElementById('mhs-top-meta');
            if (metaEl) metaEl.textContent = (prodi ? prodi + '  |  ' : '') + (npm ? 'NPM ' + npm : '');
            const pillName = document.getElementById('mhs-pill-name');
            if (pillName) pillName.textContent = nama;
            const pillInit = document.getElementById('mhs-pill-initial');
            if (pillInit) pillInit.textContent = nama.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase() || 'M';
            window.__mahasiswaProfile = p;
        } catch (e) { /* silent */ }
    }

    async function handleLogout() {
        try {
            await fetch('/api/logout', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': MHS_CSRF, 'Accept': 'application/json' }
            });
        } finally {
            window.location.href = '/login';
        }
    }

    const MHS_READ_KEY = 'siakad_mhs_notif_read_at';

    function escMhs(str) {
        return String(str ?? '').replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
    }

    async function loadMhsNotifications() {
        const listEl = document.getElementById('mhs-notif-list');
        const badgeEl = document.getElementById('mhs-notif-badge');
        if (!listEl || !badgeEl) return;

        try {
            const [dashRes, tagihanRes] = await Promise.allSettled([
                fetch('/api/mahasiswa/dashboard', { headers: { 'Accept': 'application/json' } }),
                fetch('/api/mahasiswa/keuangan/tagihan', { headers: { 'Accept': 'application/json' } }),
            ]);

            const items = [];

            if (dashRes.status === 'fulfilled' && dashRes.value.ok) {
                const json = await dashRes.value.json();
                const d = json.data || json || {};
                (Array.isArray(d.informasi) ? d.informasi : []).slice(0, 4).forEach(info => {
                    items.push({
                        title: info.judul || info.title || 'Pengumuman Akademik',
                        desc: (info.isi || info.content || info.deskripsi || '').replace(/<[^>]*>/g, '').slice(0, 80),
                        time: info.created_at || info.tanggal || '',
                        url: '{{ route("mahasiswa.dashboard") }}'
                    });
                });
                (Array.isArray(d.tugas) ? d.tugas : []).slice(0, 3).forEach(t => {
                    items.push({
                        title: 'Tugas: ' + (t.judul || t.title || 'Tugas Kuliah'),
                        desc: (t.nama_mk || '') + (t.deadline ? ' • Tenggat ' + t.deadline : ''),
                        time: t.created_at || '',
                        url: '{{ route("mahasiswa.jadwal-kuliah") }}'
                    });
                });
            }

            if (tagihanRes.status === 'fulfilled' && tagihanRes.value.ok) {
                const json = await tagihanRes.value.json();
                const rows = json.data || json || [];
                (Array.isArray(rows) ? rows : []).filter(r => (r.status || '').toLowerCase() !== 'lunas').slice(0, 3).forEach(inv => {
                    items.push({
                        title: 'Tagihan: ' + (inv.title || inv.judul || 'Pembayaran'),
                        desc: 'Jatuh tempo: ' + (inv.due_date || inv.jatuh_tempo || '-'),
                        time: inv.created_at || '',
                        url: '{{ route("mahasiswa.keuangan") }}'
                    });
                });
            }

            const readAt = Number(localStorage.getItem(MHS_READ_KEY) || 0);
            let unreadCount = 0;

            if (!items.length) {
                listEl.innerHTML = '<div style="padding:20px;text-align:center;color:#64748b;font-size:12px;">Belum ada notifikasi terbaru.</div>';
                badgeEl.classList.remove('show');
                return;
            }

            listEl.innerHTML = items.slice(0, 8).map(item => {
                const ts = item.time ? new Date(item.time).getTime() : Date.now();
                const isUnread = ts > readAt;
                if (isUnread) unreadCount++;
                return `
                    <a href="${escMhs(item.url)}" class="mhs-notif-item ${isUnread ? 'unread' : ''}">
                        <span class="mhs-notif-dot"></span>
                        <div style="min-width:0;flex:1;">
                            <div style="font-size:12px;font-weight:700;color:#0f172a;">${escMhs(item.title)}</div>
                            <div style="font-size:11px;color:#64748b;margin-top:2px;line-height:1.35;">${escMhs(item.desc)}</div>
                        </div>
                    </a>
                `;
            }).join('');

            badgeEl.textContent = unreadCount > 9 ? '9+' : String(unreadCount);
            badgeEl.classList.toggle('show', unreadCount > 0);
        } catch (e) {
            listEl.innerHTML = '<div style="padding:18px;text-align:center;color:#64748b;font-size:12px;">Gagal memuat notifikasi.</div>';
        }
    }

    function markAllMhsNotificationsRead() {
        localStorage.setItem(MHS_READ_KEY, String(Date.now()));
        document.querySelectorAll('#mhs-notif-list .mhs-notif-item.unread').forEach(el => el.classList.remove('unread'));
        const badgeEl = document.getElementById('mhs-notif-badge');
        if (badgeEl) {
            badgeEl.textContent = '0';
            badgeEl.classList.remove('show');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        loadMahasiswaHeaderProfile();
        loadMhsNotifications();

        const toggleBtn = document.getElementById('mhs-notif-toggle');
        const panelEl = document.getElementById('mhs-notif-panel');
        if (toggleBtn && panelEl) {
            toggleBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                panelEl.classList.toggle('open');
            });
            document.addEventListener('click', (e) => {
                if (!e.target.closest('#mhs-notif-wrap')) panelEl.classList.remove('open');
            });
        }

        const searchInput = document.getElementById('mhs-global-search');
        const searchResults = document.getElementById('mhs-search-results');
        const menuLinks = [
            { title: 'Beranda', sub: 'Ringkasan akademik mahasiswa', url: '{{ route("mahasiswa.dashboard") }}' },
            { title: 'KRS', sub: 'Kartu Rencana Studi', url: '{{ route("mahasiswa.krs") }}' },
            { title: 'Jadwal Kuliah', sub: 'Kalender & ruang perkuliahan', url: '{{ route("mahasiswa.jadwal-kuliah") }}' },
            { title: 'Nilai', sub: 'Nilai & riwayat mata kuliah', url: '{{ route("mahasiswa.nilai") }}' },
            { title: 'Kartu Hasil Studi (KHS)', sub: 'IPS, IPK & unduh PDF', url: '{{ route("mahasiswa.khs") }}' },
            { title: 'Data Akademik', sub: 'Tren IPK & progres SKS', url: '{{ route("mahasiswa.data-akademik") }}' },
            { title: 'Keuangan', sub: 'Tagihan & riwayat pembayaran', url: '{{ route("mahasiswa.keuangan") }}' },
            { title: 'Presensi & Perizinan', sub: 'Scan QR & ajukan izin/sakit', url: '{{ route("mahasiswa.presensi") }}' },
            { title: 'Pengaturan', sub: 'Profil, keamanan & tema', url: '{{ route("mahasiswa.pengaturan") }}' },
        ];

        if (searchInput && searchResults) {
            searchInput.addEventListener('input', () => {
                const q = searchInput.value.trim().toLowerCase();
                if (!q) { searchResults.classList.remove('open'); return; }
                const matches = menuLinks.filter(m => m.title.toLowerCase().includes(q) || m.sub.toLowerCase().includes(q));
                searchResults.innerHTML = matches.length
                    ? matches.map(m => `<a class="mhs-search-item" href="${m.url}"><strong>${m.title}</strong><span>${m.sub}</span></a>`).join('')
                    : '<div style="padding:12px;text-align:center;color:#64748b;font-size:12px;">Menu tidak ditemukan</div>';
                searchResults.classList.add('open');
            });
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.mhs-search-wrap')) searchResults.classList.remove('open');
            });
        }
    });
</script>
@stack('scripts')
</body>
</html>
