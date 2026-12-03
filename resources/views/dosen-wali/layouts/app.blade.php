<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dosen Wali') - SI-AKAD | Institut Informatika & Komputer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --sidebar-bg: #5c2a82;
            --sidebar-hover: rgba(255, 255, 255, 0.12);
            --sidebar-active: rgba(255, 255, 255, 0.22);
            --sidebar-text: #f3e8ff;
            --bg-page: #f4f6fb;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --purple-primary: #5c2a82;
            --purple-light: #f3e8ff;
            --green-light: #dcfce7;
            --blue-light: #dbeafe;
            --yellow-light: #fef3c7;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-page);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 262px;
            background: linear-gradient(180deg, #642f8e 0%, #4b1f6f 100%);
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

        .brand-header {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 4px 8px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            margin-bottom: 18px;
            text-decoration: none;
            color: #ffffff;
        }

        .brand-text-col { display: flex; flex-direction: column; }
        .brand-title { font-size: 18px; font-weight: 800; letter-spacing: 0.4px; line-height: 1.15; }
        .brand-sub1 { font-size: 10px; font-weight: 600; color: rgba(255, 255, 255, 0.9); line-height: 1.3; }
        .brand-sub2 { font-size: 9px; color: rgba(255, 255, 255, 0.72); line-height: 1.2; }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex-grow: 1;
            list-style: none;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 11px;
            border-radius: 9px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 600;
            border: 1px solid transparent;
            transition: all 0.16s ease;
        }

        .nav-texts { display: flex; flex-direction: column; min-width: 0; flex: 1; }
        .nav-title { font-size: 12.5px; font-weight: 600; line-height: 1.25; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .nav-item.active .nav-title { font-weight: 700; }
        .nav-sub { font-size: 10px; color: rgba(243, 232, 255, 0.78); line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .dw-mobile-toggle {
            display: none;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 7px 9px;
            cursor: pointer;
            color: #0f172a;
        }

        .nav-item:hover { background-color: var(--sidebar-hover); color: #ffffff; }
        .nav-item.active {
            background-color: var(--sidebar-active);
            color: #ffffff;
            font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.35);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .nav-icon { width: 18px; height: 18px; flex-shrink: 0; }

        .sidebar-footer { padding-top: 14px; border-top: 1px solid rgba(255, 255, 255, 0.15); }
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 14px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: #fce7f3;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.18s;
        }
        .logout-btn:hover { background: rgba(239, 68, 68, 0.28); color: #ffffff; }

        /* ===== MAIN CONTENT & TOP BANNER ===== */
        .main-wrapper {
            margin-left: 262px;
            width: calc(100% - 262px);
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 20px 28px 32px;
        }

        .welcome-banner {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px) saturate(160%);
            -webkit-backdrop-filter: blur(14px) saturate(160%);
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 3px 16px rgba(15, 23, 42, 0.04);
            border-radius: 14px;
            padding: 14px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 22px;
            flex-wrap: wrap;
            position: sticky;
            top: 10px;
            z-index: 40;
            transition: background 0.2s ease, box-shadow 0.2s ease;
        }

        .banner-left { display: flex; align-items: center; gap: 16px; }
        .banner-avatar {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #93c5fd;
            color: #60a5fa;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(96, 165, 250, 0.25);
        }
        .banner-avatar svg { width: 34px; height: 34px; color: #3b82f6; }

        .banner-info .welcome-sub { font-size: 12.5px; color: #334155; font-weight: 500; }
        .banner-info .welcome-title {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.3px;
            margin: 1px 0 3px;
        }
        .banner-info .welcome-meta { font-size: 12px; color: #475569; line-height: 1.45; }

        .banner-right { display: flex; align-items: center; gap: 14px; }
        .top-search-box {
            position: relative;
            width: 250px;
        }
        .top-search-box input {
            width: 100%;
            padding: 8px 14px 8px 34px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 9999px;
            font-family: inherit;
            font-size: 12.5px;
            color: var(--text-dark);
            outline: none;
        }
        .top-search-box svg {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            color: #94a3b8;
        }

        .notif-btn {
            position: relative;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #334155;
        }
        .notif-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            background: #ef4444;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            min-width: 17px;
            height: 17px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 4px 12px 4px 4px;
            border-radius: 9999px;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .user-pill:hover {
            background: #f3e8ff;
            border-color: #d8b4fe;
        }
        .user-pill-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #1e293b;
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .user-pill-name { font-size: 12.5px; font-weight: 600; color: #1e293b; }

        /* ===== SHARED PAGE CONTROLS & CARDS ===== */
        .page-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }
        .page-toolbar-left { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
        .page-toolbar-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .page-heading { font-size: 21px; font-weight: 800; color: #0f172a; }

        .btn-purple {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--purple-primary);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 9px 16px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.15s;
            text-decoration: none;
        }
        .btn-purple:hover { opacity: 0.92; }
        .btn-purple:disabled { opacity: 0.6; cursor: not-allowed; }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 14px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .filter-input {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 14px 8px 34px;
            font-family: inherit;
            font-size: 12.5px;
            color: var(--text-dark);
            outline: none;
            min-width: 220px;
        }
        .filter-input-wrap { position: relative; }
        .filter-input-wrap svg {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            color: #94a3b8;
        }
        .filter-select {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 12px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            outline: none;
            cursor: pointer;
        }

        /* ===== 3 SUMMARY CARDS ===== */
        .summary-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .summary-card {
            border-radius: 14px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            border: 1.5px solid transparent;
        }
        .summary-card.purple { background: #f5ecff; border-color: #c084fc; }
        .summary-card.green { background: #e6faee; border-color: #6ee7b7; }
        .summary-card.blue { background: #e8f3ff; border-color: #93c5fd; }
        .summary-card.yellow { background: #fef3c7; border-color: #fcd34d; }

        .summary-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .summary-icon.purple { background: #6b21a8; color: #ffffff; }
        .summary-icon.green { background: #10b981; color: #064e3b; }
        .summary-icon.blue { background: #1d4ed8; color: #ffffff; }
        .summary-icon.yellow { background: #facc15; color: #713f12; }

        .summary-text .s-label { font-size: 12.5px; font-weight: 600; color: #334155; }
        .summary-text .s-value { font-size: 26px; font-weight: 800; color: #0f172a; line-height: 1.15; margin: 2px 0; }
        .summary-text .s-sub { font-size: 12px; color: #475569; }

        /* ===== DATA TABLE CARD ===== */
        .table-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }
        .table-card-header {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
        }
        .table-responsive { overflow-x: auto; }
        table.siakad-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        table.siakad-table thead th {
            text-align: left;
            padding: 12px 16px;
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
            background: #fafbfc;
            white-space: nowrap;
        }
        table.siakad-table tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            color: #1e293b;
        }
        table.siakad-table tbody tr:last-child td { border-bottom: none; }
        table.siakad-table tbody tr:hover { background: #f8fafc; }

        .student-photo-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #93c5fd;
            color: #1e40af;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
        }

        .status-pill {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 11.5px;
            font-weight: 600;
            text-transform: lowercase;
        }
        .status-pill.aktif, .status-pill.disetujui { background: #a7f3d0; color: #065f46; }
        .status-pill.cuti, .status-pill.belum-disetujui, .status-pill.menunggu { background: #fde68a; color: #92400e; }
        .status-pill.nonaktif, .status-pill.ditolak, .status-pill.belum-mengisi { background: #fecaca; color: #991b1b; }

        .btn-detail {
            background: #e2e8f0;
            color: #334155;
            border: none;
            border-radius: 9999px;
            padding: 5px 16px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }
        .btn-detail:hover { background: #cbd5e1; color: #0f172a; }

        .table-footer {
            padding: 14px 20px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 12.5px;
            color: #475569;
        }
        .pagination-wrap { display: flex; align-items: center; gap: 6px; }
        .page-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .page-btn.active { background: var(--purple-primary); color: #ffffff; border-color: var(--purple-primary); }
        .page-btn:disabled { opacity: 0.45; cursor: not-allowed; }

        /* ===== MODAL ===== */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 200;
        }
        .modal-backdrop.open { display: flex; }
        .modal-box {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 620px;
            max-height: 88vh;
            overflow-y: auto;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
        }
        .modal-header {
            padding: 16px 22px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .modal-title { font-size: 16px; font-weight: 800; color: #0f172a; }
        .modal-close {
            background: #f1f5f9;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 16px;
            color: #475569;
        }
        .modal-body { padding: 20px 22px; font-size: 13.5px; }
        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .empty-row { text-align: center; padding: 36px 16px !important; color: #64748b; }

        @media (max-width: 1024px) {
            .summary-grid-3 { grid-template-columns: 1fr; }
        }
        @media (max-width: 960px) {
            .sidebar { left: -280px; transition: left 0.22s ease; }
            .sidebar.mobile-open { left: 0; }
            .main-wrapper { margin-left: 0; width: 100%; padding: 14px; }
            .dw-mobile-toggle { display: inline-flex; }
            .top-search-box { display: none; }
        }
        .notif-btn:hover { background: #f3e8ff; border-color: #d8b4fe; }
        .dw-search-results {
            position: absolute; top: calc(100% + 6px); left: 0; right: 0;
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.14); z-index: 90;
            max-height: 280px; overflow-y: auto; display: none;
        }
        .dw-search-results.open { display: block; }
        .dw-search-item {
            display: block; padding: 9px 13px; text-decoration: none; color: #0f172a;
            border-bottom: 1px solid #f1f5f9; font-size: 12px;
        }
        .dw-search-item:hover { background: #f3e8ff; }
        .dw-search-item strong { display: block; font-size: 12.5px; color: #5c2a82; }
        .dw-search-item span { font-size: 11px; color: #64748b; }

        .dw-notif-wrap { position: relative; }
        .dw-notif-panel {
            position: absolute; top: calc(100% + 8px); right: 0; width: 340px;
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.16); z-index: 95;
            display: none; overflow: hidden;
        }
        .dw-notif-panel.open { display: block; animation: siakadModalPop 0.16s ease; }
        .dw-notif-item {
            display: flex; gap: 10px; padding: 10px 14px; text-decoration: none;
            color: #0f172a; border-bottom: 1px solid #f1f5f9; transition: background 0.12s;
        }
        .dw-notif-item:hover { background: #f8fafc; }
        .dw-notif-item.unread { background: #f3e8ff; }
        .dw-notif-dot { width: 8px; height: 8px; border-radius: 50%; background: #7e22ce; margin-top: 5px; flex-shrink: 0; }
        .dw-notif-item:not(.unread) .dw-notif-dot { background: #cbd5e1; }
    </style>
    @include('partials.portal-polish')
    @stack('styles')
</head>
<body>
    <aside class="sidebar" id="dw-sidebar">
        <a href="{{ route('dosen-wali.dashboard') }}" class="brand-header">
            <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" width="38" height="38">
                <path d="M12 30C12 30 25 38 50 38C75 38 88 30 88 30C88 30 92 68 50 94C8 68 12 30 12 30Z" fill="#ffffff" fill-opacity="0.14"/>
                <path d="M22 40C22 40 32 44 47 45V78C32 77 22 72 22 72V40Z" fill="#FFFFFF"/>
                <path d="M78 40C78 40 68 44 53 45V78C68 77 78 72 78 72V40Z" fill="#FFFFFF"/>
                <path d="M50 8L62 23H38L50 8Z" fill="#F5C036"/>
                <circle cx="50" cy="24" r="3.5" fill="#F5C036"/>
                <path d="M48 45H52V76H48V45Z" fill="#F5C036"/>
            </svg>
            <div class="brand-text-col">
                <span class="brand-title">SI-AKAD</span>
                <span class="brand-sub1">Sistem Informasi Akademik</span>
                <span class="brand-sub2">Institut Informatika &amp; Komputer</span>
            </div>
        </a>

        <ul class="nav-menu">
            <li>
                <a href="{{ route('dosen-wali.dashboard') }}" class="nav-item {{ request()->routeIs('dosen-wali.dashboard') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <div class="nav-texts">
                        <span class="nav-title">Beranda</span>
                        <span class="nav-sub">Ringkasan Perwalian</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-wali.mahasiswa-bimbingan') }}" class="nav-item {{ request()->routeIs('dosen-wali.mahasiswa-bimbingan') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                    <div class="nav-texts">
                        <span class="nav-title">Mahasiswa Bimbingan</span>
                        <span class="nav-sub">Monitoring &amp; Konsultasi</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-wali.krs-mahasiswa') }}" class="nav-item {{ request()->routeIs('dosen-wali.krs-mahasiswa') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    <div class="nav-texts">
                        <span class="nav-title">KRS Mahasiswa</span>
                        <span class="nav-sub">Validasi &amp; Persetujuan</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-wali.nilai-mahasiswa') }}" class="nav-item {{ request()->routeIs('dosen-wali.nilai-mahasiswa') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                    </svg>
                    <div class="nav-texts">
                        <span class="nav-title">Nilai Mahasiswa</span>
                        <span class="nav-sub">Rekap Nilai &amp; IPK</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-wali.laporan') }}" class="nav-item {{ request()->routeIs('dosen-wali.laporan') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    <div class="nav-texts">
                        <span class="nav-title">Laporan</span>
                        <span class="nav-sub">Evaluasi &amp; Berita Acara</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-wali.pengaturan') }}" class="nav-item {{ request()->routeIs('dosen-wali.pengaturan') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                    <div class="nav-texts">
                        <span class="nav-title">Pengaturan</span>
                        <span class="nav-sub">Profil &amp; Preferensi</span>
                    </div>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <button type="button" class="logout-btn" onclick="handleLogout()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span>Keluar Sistem</span>
            </button>
        </div>
    </aside>

    <main class="main-wrapper">
        <div class="welcome-banner">
            <div class="banner-left">
                <button type="button" class="dw-mobile-toggle" onclick="document.getElementById('dw-sidebar').classList.toggle('mobile-open')" aria-label="Menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
                <div class="banner-avatar">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
                <div class="banner-info">
                    <div class="welcome-sub">Selamat Datang,</div>
                    <div class="welcome-title" id="banner-role-title">DOSEN WALI</div>
                    <div class="welcome-meta">
                        Program studi &nbsp;:&nbsp; <span id="banner-prodi">-</span><br>
                        Tahun akademik : <span id="banner-tahun-akademik">-</span>
                    </div>
                </div>
            </div>

            <div class="banner-right">
                <div class="top-search-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" id="global-search-input" placeholder="Cari menu, mahasiswa, atau KRS...">
                    <div class="dw-search-results" id="dw-search-results"></div>
                </div>

                <div class="dw-notif-wrap" id="dw-notif-wrap">
                    <button type="button" class="notif-btn" title="Notifikasi" id="notif-bell-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <span class="notif-badge" id="notif-count" style="display:none;">0</span>
                    </button>
                    <div class="dw-notif-panel" id="dw-notif-panel">
                        <div style="padding:12px 14px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
                            <span style="font-size:13px;font-weight:800;color:#0f172a;">Notifikasi Dosen Wali</span>
                            <button type="button" onclick="markAllDwNotificationsRead()" style="border:none;background:none;color:#5c2a82;font-size:11.5px;font-weight:700;cursor:pointer;">Tandai Semua Dibaca</button>
                        </div>
                        <div id="dw-notif-list" style="max-height:300px;overflow-y:auto;">
                            <div style="padding:18px;text-align:center;color:#64748b;font-size:12px;">Memuat notifikasi...</div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('dosen-wali.pengaturan') }}" class="user-pill" title="Pengaturan Akun Dosen Wali">
                    <div class="user-pill-avatar" id="header-user-initial">D</div>
                    <span class="user-pill-name" id="header-user-name">Dosen Wali</span>
                </a>
            </div>
        </div>

        @yield('content')
    </main>

    <script>
        const DW_CSRF = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        function dwEsc(str) {
            return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }

        function dwUpdateProfileBanner(profile) {
            if (!profile) return;
            const prodiEl = document.getElementById('banner-prodi');
            const taEl = document.getElementById('banner-tahun-akademik');
            const nameEl = document.getElementById('header-user-name');
            const initEl = document.getElementById('header-user-initial');
            if (prodiEl) prodiEl.textContent = profile.prodi || '-';
            if (taEl) taEl.textContent = profile.tahun_akademik || '-';
            if (nameEl && profile.name) nameEl.textContent = profile.name;
            if (initEl && profile.name) initEl.textContent = profile.name.trim().charAt(0).toUpperCase();
        }

        function handleLogout() {
            if (confirm('Apakah Anda yakin ingin keluar dari sistem SI-AKAD?')) {
                fetch('/api/logout', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF }
                }).finally(() => { window.location.href = '/login'; });
            }
        }

        const DW_READ_KEY = 'siakad_dw_notif_read_at';

        async function loadDwNotifications() {
            const listEl = document.getElementById('dw-notif-list');
            const badgeEl = document.getElementById('notif-count');
            if (!listEl || !badgeEl) return;

            try {
                const [krsRes, dashRes] = await Promise.allSettled([
                    fetch('/api/dosen-wali/krs-mahasiswa', { headers: { 'Accept': 'application/json' } }),
                    fetch('/api/dosen-wali/dashboard', { headers: { 'Accept': 'application/json' } }),
                ]);

                const items = [];

                if (krsRes.status === 'fulfilled' && krsRes.value.ok) {
                    const json = await krsRes.value.json();
                    const rows = json.data?.students || json.data || json || [];
                    (Array.isArray(rows) ? rows : []).filter(r => {
                        const st = (r.krs_status || r.status || '').toLowerCase();
                        return st.includes('menunggu') || st.includes('pending') || st.includes('diajukan');
                    }).slice(0, 5).forEach(s => {
                        items.push({
                            title: 'Pengajuan KRS: ' + (s.nama || s.name || 'Mahasiswa'),
                            desc: `NPM ${s.npm || '-'} • Menunggu validasi Dosen Wali`,
                            time: s.updated_at || s.created_at || '',
                            url: '{{ route("dosen-wali.krs-mahasiswa") }}'
                        });
                    });
                }

                if (dashRes.status === 'fulfilled' && dashRes.value.ok) {
                    const json = await dashRes.value.json();
                    const d = json.data || json || {};
                    if (d.profile) dwUpdateProfileBanner(d.profile);
                    (Array.isArray(d.notifications) ? d.notifications : []).slice(0, 4).forEach(n => {
                        items.push({
                            title: n.title || n.judul || 'Informasi Perwalian',
                            desc: n.message || n.deskripsi || '',
                            time: n.created_at || '',
                            url: '{{ route("dosen-wali.dashboard") }}'
                        });
                    });
                }

                const readAt = Number(localStorage.getItem(DW_READ_KEY) || 0);
                let unreadCount = 0;

                if (!items.length) {
                    listEl.innerHTML = '<div style="padding:20px;text-align:center;color:#64748b;font-size:12px;">Belum ada notifikasi terbaru.</div>';
                    badgeEl.style.display = 'none';
                    return;
                }

                listEl.innerHTML = items.slice(0, 8).map(item => {
                    const ts = item.time ? new Date(item.time).getTime() : Date.now();
                    const isUnread = ts > readAt;
                    if (isUnread) unreadCount++;
                    return `
                        <a href="${dwEsc(item.url)}" class="dw-notif-item ${isUnread ? 'unread' : ''}">
                            <span class="dw-notif-dot"></span>
                            <div style="min-width:0;flex:1;">
                                <div style="font-size:12px;font-weight:700;color:#0f172a;">${dwEsc(item.title)}</div>
                                <div style="font-size:11px;color:#64748b;margin-top:2px;line-height:1.35;">${dwEsc(item.desc)}</div>
                            </div>
                        </a>
                    `;
                }).join('');

                badgeEl.textContent = unreadCount > 9 ? '9+' : String(unreadCount);
                badgeEl.style.display = unreadCount > 0 ? 'flex' : 'none';
            } catch (e) {
                listEl.innerHTML = '<div style="padding:18px;text-align:center;color:#64748b;font-size:12px;">Gagal memuat notifikasi.</div>';
            }
        }

        function markAllDwNotificationsRead() {
            localStorage.setItem(DW_READ_KEY, String(Date.now()));
            document.querySelectorAll('#dw-notif-list .dw-notif-item.unread').forEach(el => el.classList.remove('unread'));
            const badgeEl = document.getElementById('notif-count');
            if (badgeEl) {
                badgeEl.textContent = '0';
                badgeEl.style.display = 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadDwNotifications();

            const toggleBtn = document.getElementById('notif-bell-btn');
            const panelEl = document.getElementById('dw-notif-panel');
            if (toggleBtn && panelEl) {
                toggleBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    panelEl.classList.toggle('open');
                });
                document.addEventListener('click', (e) => {
                    if (!e.target.closest('#dw-notif-wrap')) panelEl.classList.remove('open');
                });
            }

            const searchInput = document.getElementById('global-search-input');
            const searchResults = document.getElementById('dw-search-results');
            const menuLinks = [
                { title: 'Beranda', sub: 'Ringkasan perwalian akademik', url: '{{ route("dosen-wali.dashboard") }}' },
                { title: 'Mahasiswa Bimbingan', sub: 'Monitoring & konsultasi mahasiswa', url: '{{ route("dosen-wali.mahasiswa-bimbingan") }}' },
                { title: 'KRS Mahasiswa', sub: 'Validasi & persetujuan KRS', url: '{{ route("dosen-wali.krs-mahasiswa") }}' },
                { title: 'Nilai Mahasiswa', sub: 'Rekap nilai & IPK bimbingan', url: '{{ route("dosen-wali.nilai-mahasiswa") }}' },
                { title: 'Laporan', sub: 'Evaluasi & berita acara perwalian', url: '{{ route("dosen-wali.laporan") }}' },
                { title: 'Pengaturan', sub: 'Profil & preferensi Dosen Wali', url: '{{ route("dosen-wali.pengaturan") }}' },
            ];

            if (searchInput && searchResults) {
                searchInput.addEventListener('input', () => {
                    const q = searchInput.value.trim().toLowerCase();
                    if (!q) { searchResults.classList.remove('open'); return; }
                    const matches = menuLinks.filter(m => m.title.toLowerCase().includes(q) || m.sub.toLowerCase().includes(q));
                    searchResults.innerHTML = matches.length
                        ? matches.map(m => `<a class="dw-search-item" href="${m.url}"><strong>${m.title}</strong><span>${m.sub}</span></a>`).join('')
                        : '<div style="padding:12px;text-align:center;color:#64748b;font-size:12px;">Menu tidak ditemukan</div>';
                    searchResults.classList.add('open');
                });
                document.addEventListener('click', (e) => {
                    if (!e.target.closest('.top-search-box')) searchResults.classList.remove('open');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
