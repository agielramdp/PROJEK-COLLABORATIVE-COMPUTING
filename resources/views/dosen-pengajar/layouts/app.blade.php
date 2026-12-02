<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - Dosen Pengajar SI-AKAD | Institut Informatika &amp; Komputer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        :root {
            --dp-font: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --dp-brown: #7c4916;
            --dp-brown-dark: #63380e;
            --dp-brown-btn: #7d4a16;
            --dp-brown-hover: rgba(255, 255, 255, 0.12);
            --dp-brown-active: rgba(255, 255, 255, 0.2);
            --dp-bg: #f6f7f9;
            --dp-card: #ffffff;
            --dp-border: #e2e8f0;
            --dp-text: #0f172a;
            --dp-muted: #64748b;
            --dp-green: #16a34a;
            --dp-red: #dc2626;
        }

        body {
            font-family: var(--dp-font);
            background-color: var(--dp-bg);
            color: var(--dp-text);
            margin: 0;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== SIDEBAR (WARM GOLDEN BROWN) ===== */
        .dp-sidebar {
            width: 262px;
            background: linear-gradient(180deg, #7e4b16 0%, #6d3f10 100%);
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

        .dp-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 4px 8px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 14px;
            text-decoration: none;
            color: #ffffff;
        }

        .dp-brand-title { font-size: 18px; font-weight: 800; letter-spacing: 0.4px; line-height: 1.15; }
        .dp-brand-sub1 { font-size: 10px; font-weight: 600; color: rgba(255,255,255,0.92); line-height: 1.25; }
        .dp-brand-sub2 { font-size: 8.8px; color: rgba(255,255,255,0.78); line-height: 1.2; }

        .dp-nav {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .dp-nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 11px;
            border-radius: 9px;
            color: #fef3c7;
            text-decoration: none;
            transition: all 0.16s ease;
            border: 1px solid transparent;
            position: relative;
        }

        .dp-nav-item:hover {
            background-color: var(--dp-brown-hover);
            color: #ffffff;
        }

        .dp-nav-item.active {
            background-color: var(--dp-brown-active);
            border-color: rgba(255, 255, 255, 0.4);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
        }

        .dp-nav-icon {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            opacity: 0.95;
        }

        .dp-nav-texts {
            display: flex;
            flex-direction: column;
            min-width: 0;
            flex: 1;
        }

        .dp-nav-title {
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .dp-nav-item.active .dp-nav-title { font-weight: 700; }

        .dp-nav-sub {
            font-size: 10px;
            color: rgba(254, 243, 199, 0.78);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .dp-nav-pill {
            font-size: 10px;
            font-weight: 800;
            background: rgba(255, 255, 255, 0.24);
            color: #ffffff;
            padding: 1px 6px;
            border-radius: 9999px;
            flex-shrink: 0;
        }

        .dp-sidebar-footer {
            padding-top: 12px;
            margin-top: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .dp-logout-btn {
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

        .dp-logout-btn:hover { background: rgba(220, 38, 38, 0.35); }

        /* ===== MAIN AREA & TOP HEADER ===== */
        .dp-main {
            margin-left: 262px;
            width: calc(100% - 262px);
            min-width: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--dp-bg);
        }

        .dp-topbar {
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
        }

        .dp-greeting {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .dp-mobile-toggle {
            display: none;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 7px 9px;
            cursor: pointer;
            color: #0f172a;
        }

        .dp-avatar-blue {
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

        .dp-avatar-blue img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .dp-greet-sub { font-size: 12.5px; color: #475569; font-weight: 500; line-height: 1.2; }
        .dp-greet-title { font-size: 21px; font-weight: 800; color: #0f172a; line-height: 1.15; margin: 1px 0 2px; }
        .dp-greet-meta { font-size: 12px; color: #64748b; font-weight: 500; }

        .dp-top-right-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }

        .dp-top-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dp-search-wrap {
            position: relative;
            width: 310px;
        }

        .dp-search-wrap input {
            width: 100%;
            padding: 8px 30px 8px 34px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 9999px;
            font-family: inherit;
            font-size: 12px;
            color: #0f172a;
            outline: none;
            transition: border-color 0.15s, background 0.15s, box-shadow 0.15s;
        }

        .dp-search-wrap input:focus {
            background: #ffffff;
            border-color: var(--dp-brown);
            box-shadow: 0 0 0 3px rgba(124, 73, 22, 0.12);
        }

        .dp-search-icon {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            color: #94a3b8;
            pointer-events: none;
        }

        .dp-search-clear {
            position: absolute;
            right: 9px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #94a3b8;
            cursor: pointer;
            font-size: 14px;
            display: none;
        }

        .dp-search-results {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.14);
            z-index: 90;
            max-height: 320px;
            overflow-y: auto;
            display: none;
        }
        .dp-search-results.open { display: block; }

        .dp-notif-wrap { position: relative; }

        .dp-notif-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #334155;
            position: relative;
            transition: background 0.15s, border-color 0.15s;
        }
        .dp-notif-btn:hover { background: #f1f5f9; border-color: #94a3b8; }

        .dp-notif-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            min-width: 17px;
            height: 17px;
            border-radius: 9999px;
            background: #ef4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            border: 2px solid #ffffff;
        }

        .dp-notif-panel {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 350px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.16);
            z-index: 95;
            display: none;
            overflow: hidden;
        }
        .dp-notif-panel.open { display: block; }

        .dp-profile-pill {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 4px 12px 4px 4px;
            border-radius: 9999px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s, border-color 0.15s;
        }
        .dp-profile-pill:hover { background: #f1f5f9; border-color: #94a3b8; }

        .dp-profile-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #0f172a;
            color: #ffffff;
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dp-profile-role { font-size: 12.5px; font-weight: 700; color: #0f172a; }

        .dp-breadcrumb-row {
            padding: 12px 28px 0;
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }

        .dp-breadcrumb {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .dp-breadcrumb a { color: #64748b; text-decoration: none; }
        .dp-breadcrumb a:hover { color: var(--dp-brown); }
        .dp-breadcrumb strong { color: #0f172a; font-weight: 700; }

        /* ===== SHARED PAGE SHELL & UI PRIMITIVES ===== */
        .dp-content {
            padding: 16px 28px 40px;
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }

        .dp-page-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .dp-page-title { font-size: 18px; font-weight: 800; color: #0f172a; margin: 0; }
        .dp-page-sub { font-size: 12.5px; color: #64748b; margin-top: 3px; }

        .dp-filter-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .dp-ctrl-select, .dp-ctrl-input {
            height: 36px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            color: #0f172a;
            background: #ffffff;
            outline: none;
        }
        .dp-ctrl-select:focus, .dp-ctrl-input:focus {
            border-color: var(--dp-brown);
            box-shadow: 0 0 0 2px rgba(124, 73, 22, 0.14);
        }

        .dp-summary-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        .dp-stats-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .dp-sum-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px 18px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
            display: flex;
            flex-direction: column;
            gap: 5px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .dp-sum-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.05);
        }

        .dp-sum-head {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }

        .dp-sum-val {
            font-size: 21px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            letter-spacing: -0.3px;
        }

        .dp-sum-sub {
            font-size: 11.5px;
            color: #64748b;
        }

        .dp-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
            overflow: hidden;
        }

        .dp-card-head {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .dp-card-title { font-size: 14.5px; font-weight: 800; color: #0f172a; margin: 0; }
        .dp-card-sub { font-size: 12px; color: #64748b; margin-top: 2px; }

        .dp-bottom-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 16px;
        }

        .dp-panel-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 12px;
        }

        .dp-table-wrap { overflow-x: auto; }

        table.dp-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.6px;
        }

        table.dp-table thead th {
            text-align: left;
            padding: 10px 14px;
            font-size: 11.5px;
            font-weight: 700;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
            background: #fafbfc;
            white-space: nowrap;
        }

        table.dp-table tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        table.dp-table tbody tr:last-child td { border-bottom: none; }
        table.dp-table tbody tr:hover { background: #f8fafc; }

        /* ===== BUTTONS ===== */
        .dp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-family: inherit;
            font-size: 12.2px;
            font-weight: 700;
            border-radius: 8px;
            padding: 7px 14px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.16s ease;
            text-decoration: none;
            white-space: nowrap;
        }
        .dp-btn:active { transform: scale(0.98); }

        .dp-btn-sm {
            height: 29px;
            padding: 0 11px;
            font-size: 11.5px;
            border-radius: 6px;
        }

        .dp-btn-brown {
            background: var(--dp-brown-btn);
            color: #ffffff;
            border-color: var(--dp-brown-btn);
        }
        .dp-btn-brown:hover { background: var(--dp-brown-dark); border-color: var(--dp-brown-dark); }

        .dp-btn-outline {
            background: #ffffff;
            color: #1e293b;
            border-color: #cbd5e1;
        }
        .dp-btn-outline:hover { background: #f8fafc; border-color: #94a3b8; }

        .dp-btn-green {
            background: #22c55e;
            color: #ffffff;
            border-color: #16a34a;
        }
        .dp-btn-green:hover { background: #16a34a; }

        .dp-btn-red {
            background: #ef4444;
            color: #ffffff;
            border-color: #dc2626;
        }
        .dp-btn-red:hover { background: #dc2626; }

        .dp-btn-ghost {
            background: transparent;
            color: #475569;
            border-color: transparent;
        }
        .dp-btn-ghost:hover { background: rgba(15, 23, 42, 0.06); color: #0f172a; }

        .dp-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }
        .dp-pill-green { background: #dcfce7; color: #166534; }
        .dp-pill-yellow { background: #fef3c7; color: #92400e; }
        .dp-pill-red { background: #fee2e2; color: #991b1b; }
        .dp-pill-blue { background: #dbeafe; color: #1e40af; }
        .dp-pill-slate { background: #f1f5f9; color: #334155; }

        /* ===== MODAL ===== */
        .dp-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.52);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            z-index: 200;
            backdrop-filter: blur(2px);
        }
        .dp-modal-backdrop.open { display: flex; }

        .dp-modal {
            background: #ffffff;
            border-radius: 14px;
            width: 100%;
            max-width: 580px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 24px 54px rgba(15, 23, 42, 0.25);
        }

        .dp-modal-head {
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .dp-modal-title { font-size: 15.5px; font-weight: 800; color: #0f172a; margin: 0; }

        .dp-modal-close {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            background: #f1f5f9;
            color: #475569;
            font-size: 17px;
            cursor: pointer;
        }

        .dp-modal-body { padding: 18px 20px; font-size: 13px; }
        .dp-modal-foot {
            padding: 13px 20px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .dp-field { margin-bottom: 12px; }
        .dp-label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px; }
        .dp-input, .dp-select, .dp-textarea {
            width: 100%;
            padding: 8.5px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            color: #0f172a;
            background: #ffffff;
            outline: none;
        }
        .dp-input:focus, .dp-select:focus, .dp-textarea:focus {
            border-color: var(--dp-brown);
            box-shadow: 0 0 0 3px rgba(124, 73, 22, 0.12);
        }

        /* ===== TOAST ===== */
        #dp-toast-container {
            position: fixed;
            bottom: 22px;
            right: 22px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            z-index: 300;
            pointer-events: none;
        }

        @media (max-width: 1180px) {
            .dp-stats-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 960px) {
            .dp-sidebar { left: -280px; transition: left 0.22s ease; }
            .dp-sidebar.mobile-open { left: 0; }
            .dp-main { margin-left: 0; width: 100%; }
            .dp-mobile-toggle { display: inline-flex; }
            .dp-search-wrap { width: 210px; }
            .dp-summary-3, .dp-bottom-2 { grid-template-columns: 1fr; }
        }

        @media (max-width: 640px) {
            .dp-topbar { padding: 12px 16px; }
            .dp-breadcrumb-row { padding: 10px 16px 0; }
            .dp-content { padding: 14px 16px 32px; }
            .dp-search-wrap { display: none; }
            .dp-stats-4 { grid-template-columns: 1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- SIDEBAR DOSEN PENGAJAR (GOLDEN BROWN THEME) -->
    <aside class="dp-sidebar" id="dp-sidebar">
        <a href="{{ route('dosen-pengajar.dashboard') }}" class="dp-brand">
            <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" width="38" height="38" style="flex-shrink:0;">
                <path d="M12 30C12 30 25 38 50 38C75 38 88 30 88 30C88 30 92 68 50 94C8 68 12 30 12 30Z" fill="#ffffff" fill-opacity="0.16"/>
                <path d="M22 40C22 40 32 44 47 45V78C32 77 22 72 22 72V40Z" fill="#FFFFFF"/>
                <path d="M78 40C78 40 68 44 53 45V78C68 77 78 72 78 72V40Z" fill="#FFFFFF"/>
                <path d="M50 8L62 23H38L50 8Z" fill="#FDE047"/>
                <circle cx="50" cy="24" r="3.5" fill="#FDE047"/>
                <path d="M48 45H52V76H48V45Z" fill="#FDE047"/>
            </svg>
            <div>
                <div class="dp-brand-title">SI-AKAD</div>
                <div class="dp-brand-sub1">Sistem Informasi Akademik</div>
                <div class="dp-brand-sub2">Institut Informatika &amp; Komputer</div>
            </div>
        </a>

        <ul class="dp-nav">
            <li>
                <a href="{{ route('dosen-pengajar.dashboard') }}" class="dp-nav-item {{ request()->routeIs('dosen-pengajar.dashboard') ? 'active' : '' }}">
                    <svg class="dp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <div class="dp-nav-texts">
                        <span class="dp-nav-title">Beranda</span>
                        <span class="dp-nav-sub">Ringkasan &amp; Dashboard</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.jadwal') }}" class="dp-nav-item {{ request()->routeIs('dosen-pengajar.jadwal*') ? 'active' : '' }}">
                    <svg class="dp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <div class="dp-nav-texts">
                        <span class="dp-nav-title">Jadwal &amp; Ketersediaan</span>
                        <span class="dp-nav-sub">Kelas, Gedung &amp; Waktu</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.mata-kuliah') }}" class="dp-nav-item {{ request()->routeIs('dosen-pengajar.mata-kuliah') ? 'active' : '' }}">
                    <svg class="dp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                    </svg>
                    <div class="dp-nav-texts">
                        <span class="dp-nav-title">Mata Kuliah &amp; Mahasiswa</span>
                        <span class="dp-nav-sub">Daftar Mhs &amp; BAP Audit</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.materi-tugas') }}" class="dp-nav-item {{ request()->routeIs('dosen-pengajar.materi-tugas') ? 'active' : '' }}">
                    <svg class="dp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    <div class="dp-nav-texts">
                        <span class="dp-nav-title">Materi &amp; Tugas</span>
                        <span class="dp-nav-sub">Upload &amp; Unduh Jawaban</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.presensi') }}" class="dp-nav-item {{ request()->routeIs('dosen-pengajar.presensi') ? 'active' : '' }}">
                    <svg class="dp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <div class="dp-nav-texts">
                        <span class="dp-nav-title">Presensi &amp; Izin Sakit</span>
                        <span class="dp-nav-sub">Absensi &amp; Bukti Surat</span>
                    </div>
                    <span class="dp-nav-pill" id="dp-nav-badge-izin">4</span>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.ujian') }}" class="dp-nav-item {{ request()->routeIs('dosen-pengajar.ujian') ? 'active' : '' }}">
                    <svg class="dp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 11l3 3L22 4"/>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                    <div class="dp-nav-texts">
                        <span class="dp-nav-title">Ujian &amp; Evaluasi</span>
                        <span class="dp-nav-sub">Soal, Durasi &amp; Hasil</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.penilaian') }}" class="dp-nav-item {{ request()->routeIs('dosen-pengajar.penilaian') ? 'active' : '' }}">
                    <svg class="dp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="7"/>
                        <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>
                    </svg>
                    <div class="dp-nav-texts">
                        <span class="dp-nav-title">Penilaian &amp; Bobot</span>
                        <span class="dp-nav-sub">Tugas, UTS, UAS &amp; Keaktifan</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.profil') }}" class="dp-nav-item {{ request()->routeIs('dosen-pengajar.profil') ? 'active' : '' }}">
                    <svg class="dp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <div class="dp-nav-texts">
                        <span class="dp-nav-title">Profil &amp; Akun</span>
                        <span class="dp-nav-sub">Login Google, OTP Reset</span>
                    </div>
                </a>
            </li>
        </ul>

        <div class="dp-sidebar-footer">
            <button type="button" class="dp-logout-btn" onclick="dosenLogout()">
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
    <div class="dp-main">
        <header class="dp-topbar">
            <div class="dp-greeting">
                <button type="button" class="dp-mobile-toggle" onclick="document.getElementById('dp-sidebar').classList.toggle('mobile-open')" aria-label="Menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
                <div class="dp-avatar-blue" id="dp-top-avatar">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
                <div>
                    <div class="dp-greet-sub">Selamat Datang,</div>
                    <div class="dp-greet-title" id="dp-top-name">Dosen Pengajar</div>
                    <div class="dp-greet-meta" id="dp-top-meta">Fakultas Teknik &amp; Informatika &nbsp;|&nbsp; NIDN 0415088802</div>
                </div>
            </div>

            <div class="dp-top-right-col">
                <div class="dp-top-actions">
                    <div class="dp-search-wrap">
                        <svg class="dp-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input type="text" id="dp-global-search" placeholder="@yield('search_placeholder', 'Cari mata kuliah, mahasiswa, atau jadwal...')">
                        <button type="button" class="dp-search-clear" id="dp-search-clear" title="Bersihkan pencarian">&times;</button>
                        <div class="dp-search-results" id="dp-search-results"></div>
                    </div>

                    <div class="dp-notif-wrap">
                        <button type="button" class="dp-notif-btn" id="dp-notif-toggle" title="Notifikasi Akademik">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                            </svg>
                            <span class="dp-notif-badge" id="dp-notif-count">3</span>
                        </button>
                        <div class="dp-notif-panel" id="dp-notif-panel">
                            <div style="padding:12px 14px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
                                <span style="font-size:13px;font-weight:800;color:#0f172a;">Notifikasi Dosen</span>
                                <button type="button" onclick="window.DosenPengajarApp?.markAllNotificationsRead()" style="border:none;background:none;color:#7c4916;font-size:11.5px;font-weight:700;cursor:pointer;">Tandai Semua Dibaca</button>
                            </div>
                            <div id="dp-notif-list" style="max-height:300px;overflow-y:auto;"></div>
                        </div>
                    </div>

                    <a href="{{ route('dosen-pengajar.profil') }}" class="dp-profile-pill" title="Profil & Keamanan Akun Dosen">
                        <div class="dp-profile-circle" id="dp-pill-initial">D</div>
                        <span class="dp-profile-role" id="dp-pill-name">Dosen Pengajar</span>
                    </a>
                </div>
            </div>
        </header>

        @hasSection('breadcrumb')
            <div class="dp-breadcrumb-row">
                <div class="dp-breadcrumb">
                    <a href="{{ route('dosen-pengajar.dashboard') }}">Beranda</a>
                    <span>/</span>
                    <strong>@yield('breadcrumb')</strong>
                </div>
            </div>
        @endif

        <main class="dp-content">
            @yield('content')
        </main>
    </div>

    <!-- SHARED MODAL: CATAT LAPORAN PERKULIAHAN HARIAN (BAP) -->
    <div class="dp-modal-backdrop" id="dp-bap-modal">
        <div class="dp-modal" style="max-width:540px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Catat Laporan Perkuliahan Harian (BAP)</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-bap-modal')">&times;</button>
            </div>
            <form onsubmit="submitSharedBapForm(event)">
                <div class="dp-modal-body">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="dp-field">
                            <label class="dp-label">Mata Kuliah &amp; Kelas</label>
                            <select class="dp-select" id="bap-course-id" required></select>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">Pertemuan Ke-</label>
                            <input type="number" class="dp-input" id="bap-pertemuan" min="1" max="16" value="7" required>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="dp-field">
                            <label class="dp-label">Tanggal Perkuliahan</label>
                            <input type="text" class="dp-input" id="bap-tanggal" value="15 Okt 2026" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">Jumlah Mahasiswa Hadir</label>
                            <input type="number" class="dp-input" id="bap-hadir" min="0" max="60" value="33" required>
                        </div>
                    </div>
                    <div class="dp-field">
                        <label class="dp-label">Pokok Bahasan / Materi Perkuliahan</label>
                        <input type="text" class="dp-input" id="bap-materi" placeholder="Contoh: Collaborative API & WebSockets Architecture" required>
                    </div>
                    <div class="dp-field">
                        <label class="dp-label">Metode &amp; Ruang Perkuliahan</label>
                        <input type="text" class="dp-input" id="bap-metode" value="Tatap Muka & Praktikum Lab C" required>
                    </div>
                    <div class="dp-field" style="margin-bottom:0;">
                        <label class="dp-label">Catatan Audit Mutu Prodi</label>
                        <textarea class="dp-textarea" id="bap-catatan" rows="2" placeholder="Ringkasan capaian pembelajaran pertemuan..."></textarea>
                    </div>
                </div>
                <div class="dp-modal-foot">
                    <button type="button" class="dp-btn dp-btn-ghost" onclick="closeDpModal('dp-bap-modal')">Batal</button>
                    <button type="submit" class="dp-btn dp-btn-brown">Simpan Laporan BAP</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SHARED MODAL: PREVIEW BUKTI SURAT IZIN / SAKIT -->
    <div class="dp-modal-backdrop" id="dp-leave-modal">
        <div class="dp-modal" style="max-width:520px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Pratinjau Bukti Keterangan Tidak Hadir</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-leave-modal')">&times;</button>
            </div>
            <div class="dp-modal-body" id="dp-leave-modal-body"></div>
            <div class="dp-modal-foot" id="dp-leave-modal-foot"></div>
        </div>
    </div>

    <div id="dp-toast-container"></div>

    <script>
        function openDpModal(id) {
            document.getElementById(id)?.classList.add('open');
        }
        function closeDpModal(id) {
            document.getElementById(id)?.classList.remove('open');
        }
        function dosenLogout() {
            if (confirm('Apakah Anda yakin ingin keluar dari sistem SI-AKAD?')) {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                fetch('/api/logout', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token }
                }).finally(() => { window.location.href = '/login'; });
            }
        }

        function openSharedBapModal(courseId = null) {
            const app = window.DosenPengajarApp;
            if (!app) return;
            const st = app.getState();
            const sel = document.getElementById('bap-course-id');
            const targetCourse = courseId || app.getActiveCourseId();
            sel.innerHTML = st.courses.map((c) => `
                <option value="${app.esc(c.id)}" ${c.id === targetCourse ? 'selected' : ''}>${app.esc(c.nama)} (${app.esc(c.id)})</option>
            `).join('');
            const course = app.getCourse(targetCourse);
            document.getElementById('bap-pertemuan').value = Math.min(16, Number(course.bapFilled || 6) + 1);
            document.getElementById('bap-hadir').value = course.baselinePresent || 33;
            document.getElementById('bap-materi').value = '';
            document.getElementById('bap-catatan').value = '';
            openDpModal('dp-bap-modal');
        }

        function submitSharedBapForm(e) {
            e.preventDefault();
            window.DosenPengajarApp.addBapReport({
                courseId: document.getElementById('bap-course-id').value,
                pertemuan: document.getElementById('bap-pertemuan').value,
                tanggal: document.getElementById('bap-tanggal').value.trim(),
                hadir: document.getElementById('bap-hadir').value,
                materi: document.getElementById('bap-materi').value.trim(),
                metode: document.getElementById('bap-metode').value.trim(),
                catatan: document.getElementById('bap-catatan').value.trim(),
            });
            closeDpModal('dp-bap-modal');
        }

        function openLeaveProofModal(leaveId) {
            const app = window.DosenPengajarApp;
            if (!app) return;
            const item = app.getState().leaveRequests.find((l) => l.id === leaveId);
            if (!item) return;

            const statusBadge = item.status === 'approved'
                ? '<span class="dp-pill dp-pill-green">Disetujui</span>'
                : item.status === 'rejected'
                    ? '<span class="dp-pill dp-pill-red">Ditolak</span>'
                    : '<span class="dp-pill dp-pill-yellow">Menunggu Verifikasi</span>';

            document.getElementById('dp-leave-modal-body').innerHTML = `
                <div style="border:1.5px dashed #cbd5e1;border-radius:12px;padding:16px;background:#f8fafc;">
                    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #e2e8f0;padding-bottom:10px;margin-bottom:12px;">
                        <div>
                            <div style="font-size:11px;color:#64748b;font-weight:700;">DOKUMEN SURAT KETERANGAN</div>
                            <div style="font-size:14px;font-weight:800;color:#0f172a;">${app.esc(item.file)}</div>
                        </div>
                        ${statusBadge}
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:12.5px;">
                        <div><span style="color:#64748b;display:block;font-size:11px;">Nama / NIM</span><strong>${app.esc(item.nama)} (${app.esc(item.nim)})</strong></div>
                        <div><span style="color:#64748b;display:block;font-size:11px;">Kelas / Tanggal</span><strong>${app.esc(item.courseId)} • ${app.esc(item.tanggal)}</strong></div>
                        <div><span style="color:#64748b;display:block;font-size:11px;">Kategori</span><strong>${app.esc(item.jenis)}</strong></div>
                        <div><span style="color:#64748b;display:block;font-size:11px;">Keterangan Mahasiswa</span><strong>${app.esc(item.alasan)}</strong></div>
                    </div>
                    <div style="margin-top:12px;padding:12px;background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;font-size:12px;color:#334155;">
                        <strong>Ringkasan Validasi Dokumen:</strong> Berkas PDF telah dipindai sistem (ukuran 420 KB, stempel/tanda tangan instansi terdeteksi valid).
                    </div>
                </div>
            `;

            const foot = document.getElementById('dp-leave-modal-foot');
            if (item.status === 'pending') {
                foot.innerHTML = `
                    <button type="button" class="dp-btn dp-btn-ghost" onclick="closeDpModal('dp-leave-modal')">Tutup</button>
                    <button type="button" class="dp-btn dp-btn-red" onclick="window.DosenPengajarApp.processLeaveRequest('${item.id}', 'rejected'); closeDpModal('dp-leave-modal');">Tolak</button>
                    <button type="button" class="dp-btn dp-btn-green" onclick="window.DosenPengajarApp.processLeaveRequest('${item.id}', 'approved'); closeDpModal('dp-leave-modal');">Setujui ${app.esc(item.jenis)}</button>
                `;
            } else {
                foot.innerHTML = `<button type="button" class="dp-btn dp-btn-ghost" onclick="closeDpModal('dp-leave-modal')">Tutup</button>`;
            }
            openDpModal('dp-leave-modal');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const app = window.DosenPengajarApp;
            if (!app) return;

            const searchInput = document.getElementById('dp-global-search');
            const searchClear = document.getElementById('dp-search-clear');
            const searchDropdown = document.getElementById('dp-search-results');
            const notifToggle = document.getElementById('dp-notif-toggle');
            const notifPanel = document.getElementById('dp-notif-panel');

            function renderShell(state, metrics, query) {
                const p = state.profile || {};
                const topName = document.getElementById('dp-top-name');
                const topMeta = document.getElementById('dp-top-meta');
                const pillName = document.getElementById('dp-pill-name');
                const pillInitial = document.getElementById('dp-pill-initial');
                const topAvatar = document.getElementById('dp-top-avatar');

                if (topName) topName.textContent = p.name || 'Dosen Pengajar';
                if (topMeta) topMeta.textContent = `${p.fakultas || 'Fakultas Teknik & Informatika'}  |  NIDN ${p.nidn || '0415088802'}`;
                if (pillName) pillName.textContent = p.name || 'Dosen Pengajar';
                if (pillInitial) pillInitial.textContent = (p.name || 'D').charAt(0).toUpperCase();
                if (topAvatar && p.photoDataUrl) {
                    topAvatar.innerHTML = `<img src="${p.photoDataUrl}" alt="Foto Dosen">`;
                }

                const izinBadge = document.getElementById('dp-nav-badge-izin');
                if (izinBadge) {
                    izinBadge.textContent = metrics.pendingLeaves;
                    izinBadge.style.display = metrics.pendingLeaves > 0 ? 'inline-block' : 'none';
                }

                const notifCount = document.getElementById('dp-notif-count');
                if (notifCount) {
                    notifCount.textContent = metrics.unreadNotifications;
                    notifCount.style.display = metrics.unreadNotifications > 0 ? 'flex' : 'none';
                }

                const notifList = document.getElementById('dp-notif-list');
                if (notifList) {
                    if (!state.notifications.length) {
                        notifList.innerHTML = '<div style="padding:20px;text-align:center;font-size:12px;color:#64748b;">Belum ada notifikasi.</div>';
                    } else {
                        notifList.innerHTML = state.notifications.map((n) => `
                            <a href="${app.esc(n.route || '/dosen-pengajar/dashboard')}"
                               onclick="window.DosenPengajarApp.markNotificationRead('${n.id}')"
                               style="display:block;padding:10px 14px;border-bottom:1px solid #f1f5f9;text-decoration:none;background:${n.read ? '#ffffff' : '#fffbeb'};">
                                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                                    <span style="font-size:12px;font-weight:700;color:#0f172a;">${app.esc(n.title)}</span>
                                    <span style="font-size:10px;color:#64748b;white-space:nowrap;">${app.esc(n.time)}</span>
                                </div>
                                <div style="font-size:11.5px;color:#475569;margin-top:2px;line-height:1.35;">${app.esc(n.message)}</div>
                            </a>
                        `).join('');
                    }
                }

                if (searchDropdown && query && query.length >= 2) {
                    const q = query.toLowerCase();
                    const matches = [];
                    state.students.filter((s) => s.nama.toLowerCase().includes(q) || s.nim.includes(q)).slice(0, 4).forEach((s) => {
                        matches.push({
                            tag: 'Mahasiswa',
                            title: `${s.nama} (${s.nim})`,
                            sub: `Kelas ${s.courseId} • Status: ${s.todayStatus} • UTS: ${s.grades.uts}`,
                            href: '{{ route("dosen-pengajar.mata-kuliah") }}',
                        });
                    });
                    state.courses.filter((c) => c.nama.toLowerCase().includes(q) || c.id.toLowerCase().includes(q)).slice(0, 3).forEach((c) => {
                        matches.push({
                            tag: 'Mata Kuliah',
                            title: `${c.nama} (${c.id})`,
                            sub: `${c.prodi} • ${c.ruang} • ${c.enrolledTotal} Mhs`,
                            href: '{{ route("dosen-pengajar.jadwal") }}',
                        });
                    });

                    if (matches.length) {
                        searchDropdown.innerHTML = matches.map((m) => `
                            <a href="${m.href}" style="display:block;padding:9px 12px;border-bottom:1px solid #f1f5f9;text-decoration:none;">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                    <span style="font-size:12px;font-weight:700;color:#0f172a;">${app.esc(m.title)}</span>
                                    <span style="font-size:10px;font-weight:700;background:#fef3c7;color:#92400e;padding:1px 7px;border-radius:9999px;">${m.tag}</span>
                                </div>
                                <div style="font-size:11px;color:#64748b;margin-top:2px;">${app.esc(m.sub)}</div>
                            </a>
                        `).join('');
                        searchDropdown.classList.add('open');
                    } else {
                        searchDropdown.innerHTML = '<div style="padding:12px;font-size:12px;color:#64748b;text-align:center;">Tidak ada data yang cocok.</div>';
                        searchDropdown.classList.add('open');
                    }
                } else if (searchDropdown) {
                    searchDropdown.classList.remove('open');
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', (e) => {
                    const val = e.target.value;
                    if (searchClear) searchClear.style.display = val ? 'block' : 'none';
                    app.setSearch(val);
                });
            }
            if (searchClear) {
                searchClear.addEventListener('click', () => {
                    searchInput.value = '';
                    searchClear.style.display = 'none';
                    app.setSearch('');
                });
            }
            if (notifToggle && notifPanel) {
                notifToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    notifPanel.classList.toggle('open');
                });
            }
            document.addEventListener('click', (e) => {
                if (notifPanel && !notifPanel.contains(e.target) && e.target !== notifToggle) {
                    notifPanel.classList.remove('open');
                }
                if (searchDropdown && !searchDropdown.contains(e.target) && e.target !== searchInput) {
                    searchDropdown.classList.remove('open');
                }
            });
            document.querySelectorAll('.dp-modal-backdrop').forEach((bd) => {
                bd.addEventListener('click', (e) => {
                    if (e.target === bd) bd.classList.remove('open');
                });
            });

            app.subscribe(renderShell);
            renderShell(app.getState(), app.getMetrics(), app.getSearch());
            app.init();
        });
    </script>
    @stack('scripts')
</body>
</html>
