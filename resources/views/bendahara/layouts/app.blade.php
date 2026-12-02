<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - Bendahara SI-AKAD | Institut Informatika &amp; Komputer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        :root {
            --ben-font: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --ben-gold: #a27a18;
            --ben-gold-dark: #876512;
            --ben-gold-btn: #b48619;
            --ben-gold-hover: rgba(255, 255, 255, 0.13);
            --ben-gold-active: rgba(255, 255, 255, 0.22);
            --ben-bg: #f6f7f9;
            --ben-card: #ffffff;
            --ben-border: #e2e8f0;
            --ben-text: #0f172a;
            --ben-muted: #64748b;
            --ben-green: #16a34a;
            --ben-red: #dc2626;
        }

        body {
            font-family: var(--ben-font);
            background-color: var(--ben-bg);
            color: var(--ben-text);
            margin: 0;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== SIDEBAR (FIXED, TIDAK IKUT TER-SCROLL) ===== */
        .ben-sidebar {
            width: 262px;
            background: linear-gradient(180deg, #a67d19 0%, #997214 100%);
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
            box-shadow: 4px 0 22px rgba(15, 23, 42, 0.08);
        }

        .ben-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 4px 8px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.22);
            margin-bottom: 14px;
            text-decoration: none;
            color: #ffffff;
        }

        .ben-brand-title { font-size: 18px; font-weight: 800; letter-spacing: 0.4px; line-height: 1.15; }
        .ben-brand-sub1 { font-size: 10px; font-weight: 600; color: rgba(255,255,255,0.92); line-height: 1.25; }
        .ben-brand-sub2 { font-size: 8.8px; color: rgba(255,255,255,0.78); line-height: 1.2; }

        .ben-nav {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .ben-nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 11px;
            border-radius: 9px;
            color: #fffbeb;
            text-decoration: none;
            transition: all 0.16s ease;
            border: 1px solid transparent;
            position: relative;
        }

        .ben-nav-item:hover {
            background-color: var(--ben-gold-hover);
            color: #ffffff;
        }

        .ben-nav-item.active {
            background-color: var(--ben-gold-active);
            border-color: rgba(255, 255, 255, 0.42);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.09);
        }

        .ben-nav-icon {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            opacity: 0.95;
        }

        .ben-nav-texts {
            display: flex;
            flex-direction: column;
            min-width: 0;
            flex: 1;
        }

        .ben-nav-title {
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ben-nav-item.active .ben-nav-title {
            font-weight: 700;
        }

        .ben-nav-sub {
            font-size: 10px;
            color: rgba(255, 251, 235, 0.78);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ben-nav-pill {
            font-size: 10px;
            font-weight: 800;
            background: rgba(255, 255, 255, 0.24);
            color: #ffffff;
            padding: 1px 6px;
            border-radius: 9999px;
            flex-shrink: 0;
        }

        .ben-sidebar-footer {
            padding-top: 12px;
            margin-top: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.22);
        }

        .ben-logout-btn {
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

        .ben-logout-btn:hover { background: rgba(220, 38, 38, 0.35); }

        /* ===== MAIN AREA & TOP HEADER ===== */
        .ben-main {
            margin-left: 262px;
            width: calc(100% - 262px);
            min-width: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--ben-bg);
        }

        .ben-topbar {
            background: rgba(255, 255, 255, 0.76);
            backdrop-filter: blur(14px) saturate(160%);
            -webkit-backdrop-filter: blur(14px) saturate(160%);
            border-bottom: 1px solid rgba(226, 232, 240, 0.78);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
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

        .ben-greeting {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .ben-mobile-toggle {
            display: none;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 7px 9px;
            cursor: pointer;
            color: #0f172a;
        }

        .ben-avatar-blue {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #bae6fd 0%, #7dd3fc 100%);
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(59, 130, 246, 0.18);
        }

        .ben-greet-sub { font-size: 12.5px; color: #475569; font-weight: 500; line-height: 1.25; }
        .ben-greet-title { font-size: 21px; font-weight: 800; color: #0f172a; line-height: 1.15; margin: 1px 0 2px; }
        .ben-greet-meta { font-size: 12px; color: #64748b; font-weight: 500; }

        .ben-top-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .ben-search-wrap {
            position: relative;
            width: 310px;
        }

        .ben-search-wrap input {
            width: 100%;
            padding: 8px 30px 8px 34px;
            background: rgba(248, 250, 252, 0.82);
            border: 1px solid rgba(203, 213, 225, 0.8);
            border-radius: 9999px;
            font-family: inherit;
            font-size: 12px;
            color: #0f172a;
            outline: none;
            transition: border-color 0.15s, background 0.15s, box-shadow 0.15s;
        }

        .ben-search-wrap input:focus {
            background: #ffffff;
            border-color: var(--ben-gold);
            box-shadow: 0 0 0 3px rgba(162, 122, 24, 0.12);
        }

        .ben-search-icon {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            color: #94a3b8;
            pointer-events: none;
        }

        .ben-search-clear {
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

        .ben-search-results {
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

        .ben-search-results.open { display: block; }

        .ben-notif-wrap { position: relative; }

        .ben-notif-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(248, 250, 252, 0.82);
            border: 1px solid rgba(203, 213, 225, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #334155;
            position: relative;
            transition: background 0.15s, border-color 0.15s;
        }

        .ben-notif-btn:hover { background: rgba(241, 245, 249, 0.95); border-color: #94a3b8; }

        .ben-notif-badge {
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

        .ben-notif-panel {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 340px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.16);
            z-index: 95;
            display: none;
            overflow: hidden;
        }

        .ben-notif-panel.open { display: block; }

        .ben-profile-pill {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 4px 10px 4px 4px;
            border-radius: 9999px;
            background: rgba(248, 250, 252, 0.82);
            border: 1px solid rgba(203, 213, 225, 0.8);
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s, border-color 0.15s;
        }
        .ben-profile-pill:hover { background: rgba(241, 245, 249, 0.95); border-color: #94a3b8; }

        .ben-profile-circle {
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

        .ben-profile-text { display: flex; flex-direction: column; line-height: 1.2; }
        .ben-profile-role { font-size: 12.5px; font-weight: 700; color: #0f172a; }
        .ben-profile-unit { font-size: 10.5px; color: #64748b; }

        .ben-top-right-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }

        .ben-breadcrumb {
            font-size: 11.5px;
            color: #64748b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .ben-breadcrumb a {
            color: #64748b;
            text-decoration: none;
        }
        .ben-breadcrumb a:hover { color: #a27a18; }
        .ben-breadcrumb strong { color: #0f172a; font-weight: 700; }

        /* ===== SHARED PAGE SHELL & UI PRIMITIVES ===== */
        .ben-content {
            padding: 20px 28px 42px;
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }

        .ben-filter-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
            margin-bottom: 16px;
        }

        .ben-filter-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .ben-filter-title {
            font-size: 15.5px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }

        .ben-filter-sub {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        .ben-filter-controls {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
        }

        .ben-ctrl-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .ben-ctrl-label {
            font-size: 11px;
            font-weight: 700;
            color: #475569;
        }

        .ben-ctrl-select, .ben-ctrl-input {
            height: 34px;
            padding: 0 11px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-family: inherit;
            font-size: 12px;
            color: #0f172a;
            background: #ffffff;
            outline: none;
        }
        .ben-ctrl-select:focus, .ben-ctrl-input:focus {
            border-color: var(--ben-gold);
            box-shadow: 0 0 0 2px rgba(162, 122, 24, 0.12);
        }

        .ben-summary-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        .ben-sum-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px 18px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .ben-sum-head {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }

        .ben-sum-val {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            letter-spacing: -0.3px;
        }

        .ben-sum-sub {
            font-size: 11.5px;
            color: #64748b;
        }

        .ben-bottom-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 16px;
        }

        .ben-panel-card {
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

        .ben-btn-sm {
            height: 28px;
            padding: 0 11px;
            font-size: 11.5px;
            line-height: 1;
            border-radius: 6px;
        }

        .ben-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
            overflow: hidden;
        }

        .ben-card-head {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .ben-card-title {
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .ben-card-subtitle {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        .ben-table-wrap { overflow-x: auto; }

        table.ben-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.8px;
        }

        table.ben-table thead th {
            text-align: left;
            padding: 10px 14px;
            font-size: 11.5px;
            font-weight: 700;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
            background: #fafbfc;
            white-space: nowrap;
        }

        table.ben-table tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        table.ben-table.ben-table-compact thead th {
            padding: 9px 11px;
            font-size: 11.2px;
        }

        table.ben-table.ben-table-compact tbody td {
            padding: 9px 11px;
            font-size: 12px;
        }

        .ben-table-footer {
            padding: 11px 16px;
            border-top: 1px solid #f1f5f9;
            background: #fafbfc;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 12px;
            color: #475569;
        }

        .ben-pager {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .ben-page-btn {
            min-width: 30px;
            height: 30px;
            padding: 0 9px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            border-radius: 6px;
            font-family: inherit;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
        }
        .ben-page-btn:hover:not(:disabled) { background: #f1f5f9; }
        .ben-page-btn.active { background: var(--ben-gold); color: #ffffff; border-color: var(--ben-gold); }
        .ben-page-btn:disabled { opacity: 0.45; cursor: not-allowed; }

        table.ben-table tbody tr:last-child td { border-bottom: none; }
        table.ben-table tbody tr:hover { background: #f8fafc; }

        .ben-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            border-radius: 7px;
            padding: 6px 13px;
            border: 1.5px solid transparent;
            background: transparent;
            cursor: pointer;
            transition: all 0.16s ease;
            text-decoration: none;
            white-space: nowrap;
        }

        .ben-btn:active { transform: scale(0.98); }

        /* Outlined Buttons (Sesuai Fungsi Semantik) */
        .ben-btn-green {
            background: rgba(22, 163, 74, 0.04);
            color: #15803d;
            border-color: #16a34a;
        }
        .ben-btn-green:hover {
            background: rgba(22, 163, 74, 0.13);
            border-color: #15803d;
            color: #14532d;
        }

        .ben-btn-red {
            background: rgba(220, 38, 38, 0.04);
            color: #b91c1c;
            border-color: #dc2626;
        }
        .ben-btn-red:hover {
            background: rgba(220, 38, 38, 0.13);
            border-color: #b91c1c;
            color: #7f1d1d;
        }

        .ben-btn-gold {
            background: rgba(180, 134, 25, 0.05);
            color: #8f650b;
            border-color: var(--ben-gold-btn);
        }
        .ben-btn-gold:hover {
            background: rgba(180, 134, 25, 0.14);
            border-color: #8f650b;
            color: #6d4c05;
        }

        .ben-btn-outline {
            background: rgba(255, 255, 255, 0.85);
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .ben-btn-outline:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }

        /* Ghost Button (Aksi Sekunder Ringan / Tutup / Toggle) */
        .ben-btn-ghost {
            background: transparent;
            color: #475569;
            border-color: transparent;
        }
        .ben-btn-ghost:hover {
            background: rgba(15, 23, 42, 0.06);
            color: #0f172a;
        }

        .ben-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }
        .ben-pill-green { background: #dcfce7; color: #166534; }
        .ben-pill-yellow { background: #fef3c7; color: #92400e; }
        .ben-pill-red { background: #fee2e2; color: #991b1b; }
        .ben-pill-blue { background: #dbeafe; color: #1e40af; }
        .ben-pill-slate { background: #f1f5f9; color: #334155; }

        /* ===== MODAL ===== */
        .ben-modal-backdrop {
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
        .ben-modal-backdrop.open { display: flex; }

        .ben-modal {
            background: #ffffff;
            border-radius: 14px;
            width: 100%;
            max-width: 560px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 24px 54px rgba(15, 23, 42, 0.25);
        }

        .ben-modal-head {
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .ben-modal-title { font-size: 15.5px; font-weight: 800; color: #0f172a; margin: 0; }

        .ben-modal-close {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            background: #f1f5f9;
            color: #475569;
            font-size: 17px;
            cursor: pointer;
        }

        .ben-modal-body { padding: 18px 20px; font-size: 13px; }
        .ben-modal-foot {
            padding: 13px 20px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .ben-field { margin-bottom: 13px; }
        .ben-label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px; }
        .ben-input, .ben-select, .ben-textarea {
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
        .ben-input:focus, .ben-select:focus, .ben-textarea:focus {
            border-color: var(--ben-gold);
            box-shadow: 0 0 0 3px rgba(162, 122, 24, 0.12);
        }

        /* ===== TOAST ===== */
        #ben-toast-container {
            position: fixed;
            bottom: 22px;
            right: 22px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            z-index: 300;
            pointer-events: none;
        }

        @media (max-width: 960px) {
            .ben-sidebar {
                left: -280px;
                transition: left 0.22s ease;
            }
            .ben-sidebar.mobile-open { left: 0; }
            .ben-main {
                margin-left: 0;
                width: 100%;
            }
            .ben-mobile-toggle { display: inline-flex; }
            .ben-search-wrap { width: 210px; }
            .ben-summary-3 { grid-template-columns: 1fr; }
            .ben-bottom-2 { grid-template-columns: 1fr; }
        }

        @media (max-width: 640px) {
            .ben-topbar { padding: 12px 16px; }
            .ben-content { padding: 16px; }
            .ben-search-wrap { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- SIDEBAR BENDAHARA (WARM CARAMEL GOLD THEME) -->
    <aside class="ben-sidebar" id="ben-sidebar">
        <a href="{{ route('bendahara.dashboard') }}" class="ben-brand">
            <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" width="38" height="38" style="flex-shrink:0;">
                <path d="M12 30C12 30 25 38 50 38C75 38 88 30 88 30C88 30 92 68 50 94C8 68 12 30 12 30Z" fill="#ffffff" fill-opacity="0.16"/>
                <path d="M22 40C22 40 32 44 47 45V78C32 77 22 72 22 72V40Z" fill="#FFFFFF"/>
                <path d="M78 40C78 40 68 44 53 45V78C68 77 78 72 78 72V40Z" fill="#FFFFFF"/>
                <path d="M50 8L62 23H38L50 8Z" fill="#FDE047"/>
                <circle cx="50" cy="24" r="3.5" fill="#FDE047"/>
                <path d="M48 45H52V76H48V45Z" fill="#FDE047"/>
            </svg>
            <div>
                <div class="ben-brand-title">SI-AKAD</div>
                <div class="ben-brand-sub1">Sistem Informasi Akademik</div>
                <div class="ben-brand-sub2">Institut Informatika &amp; Komputer</div>
            </div>
        </a>

        <ul class="ben-nav">
            <li>
                <a href="{{ route('bendahara.dashboard') }}" class="ben-nav-item {{ request()->routeIs('bendahara.dashboard') ? 'active' : '' }}">
                    <svg class="ben-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <div class="ben-nav-texts">
                        <span class="ben-nav-title">Beranda</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('bendahara.biaya-tarif') }}" class="ben-nav-item {{ request()->routeIs('bendahara.biaya-tarif') ? 'active' : '' }}">
                    <svg class="ben-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="6" width="20" height="12" rx="2"/>
                        <circle cx="12" cy="12" r="2.5"/>
                        <path d="M6 12h.01M18 12h.01"/>
                    </svg>
                    <div class="ben-nav-texts">
                        <span class="ben-nav-title">Biaya &amp; Tarif Semester</span>
                        <span class="ben-nav-sub">Neraca Biaya</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('bendahara.tagihan') }}" class="ben-nav-item {{ request()->routeIs('bendahara.tagihan') ? 'active' : '' }}">
                    <svg class="ben-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <line x1="2" y1="10" x2="22" y2="10"/>
                    </svg>
                    <div class="ben-nav-texts">
                        <span class="ben-nav-title">Tagihan Mahasiswa</span>
                        <span class="ben-nav-sub">Tagihan Tagihan</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('bendahara.cicilan') }}" class="ben-nav-item {{ request()->routeIs('bendahara.cicilan') ? 'active' : '' }}">
                    <svg class="ben-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                        <path d="M9 15l2 2 4-4"/>
                    </svg>
                    <div class="ben-nav-texts">
                        <span class="ben-nav-title">Ajuan Cicilan &amp; Angsuran</span>
                        <span class="ben-nav-sub">Persetujuan Cicilan</span>
                    </div>
                    <span class="ben-nav-pill" id="nav-badge-cicilan">24</span>
                </a>
            </li>
            <li>
                <a href="{{ route('bendahara.jadwal-agenda') }}" class="ben-nav-item {{ request()->routeIs('bendahara.jadwal-agenda') ? 'active' : '' }}">
                    <svg class="ben-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <div class="ben-nav-texts">
                        <span class="ben-nav-title">Jadwal Pembayaran &amp; Agenda</span>
                        <span class="ben-nav-sub">Seminar, Kegiatan</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('bendahara.konfirmasi-pembayaran') }}" class="ben-nav-item {{ request()->routeIs('bendahara.konfirmasi-pembayaran') ? 'active' : '' }}">
                    <svg class="ben-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <path d="M9 15l2 2 4-4"/>
                    </svg>
                    <div class="ben-nav-texts">
                        <span class="ben-nav-title">Konfirmasi Pembayaran</span>
                        <span class="ben-nav-sub">Upload Bukti &amp; Verifikasi Manual</span>
                    </div>
                    <span class="ben-nav-pill" id="nav-badge-pembayaran">8</span>
                </a>
            </li>
            <li>
                <a href="{{ route('bendahara.potongan-beasiswa') }}" class="ben-nav-item {{ request()->routeIs('bendahara.potongan-beasiswa') ? 'active' : '' }}">
                    <svg class="ben-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                        <line x1="7" y1="7" x2="7.01" y2="7"/>
                    </svg>
                    <div class="ben-nav-texts">
                        <span class="ben-nav-title">Potongan &amp; Beasiswa</span>
                        <span class="ben-nav-sub">Apply Diskon/Beasiswa</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('bendahara.kunci-krs') }}" class="ben-nav-item {{ request()->routeIs('bendahara.kunci-krs') ? 'active' : '' }}">
                    <svg class="ben-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <div class="ben-nav-texts">
                        <span class="ben-nav-title">Kunci Akses KRS</span>
                        <span class="ben-nav-sub">Buka/Kunci KRS Tunggakan</span>
                    </div>
                    <span class="ben-nav-pill" id="nav-badge-krs">18</span>
                </a>
            </li>
            <li>
                <a href="{{ route('bendahara.laporan') }}" class="ben-nav-item {{ request()->routeIs('bendahara.laporan') ? 'active' : '' }}">
                    <svg class="ben-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    <div class="ben-nav-texts">
                        <span class="ben-nav-title">Laporan &amp; Histori Keuangan</span>
                        <span class="ben-nav-sub">Download Catatan &amp; Bukti</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('bendahara.pengaturan') }}" class="ben-nav-item {{ request()->routeIs('bendahara.pengaturan') ? 'active' : '' }}">
                    <svg class="ben-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                    <div class="ben-nav-texts">
                        <span class="ben-nav-title">Pengaturan &amp; Akun</span>
                        <span class="ben-nav-sub">Login Google, OTP Reset</span>
                    </div>
                </a>
            </li>
        </ul>

        <div class="ben-sidebar-footer">
            <button type="button" class="ben-logout-btn" onclick="bendaharaLogout()">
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
    <div class="ben-main">
        <header class="ben-topbar">
            <div class="ben-greeting">
                <button type="button" class="ben-mobile-toggle" onclick="document.getElementById('ben-sidebar').classList.toggle('mobile-open')" aria-label="Menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
                <div class="ben-avatar-blue">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
                <div>
                    <div class="ben-greet-sub">Selamat Datang,</div>
                    <div class="ben-greet-title" id="ben-top-name">Bendahara</div>
                    <div class="ben-greet-meta" id="ben-top-meta">Bagian Keuangan &amp; Bendahara &nbsp;|&nbsp; NIP 19880412201501</div>
                </div>
            </div>

            <div class="ben-top-right-col">
                <div class="ben-top-actions">
                    <!-- Global Search -->
                    <div class="ben-search-wrap">
                        <svg class="ben-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input type="text" id="ben-global-search" placeholder="Cari data mahasiswa, tagihan, atau transaksi...">
                        <button type="button" class="ben-search-clear" id="ben-search-clear" title="Bersihkan pencarian">&times;</button>
                        <div class="ben-search-results" id="ben-search-results"></div>
                    </div>

                    <!-- Notifikasi -->
                    <div class="ben-notif-wrap">
                        <button type="button" class="ben-notif-btn" id="ben-notif-toggle" title="Notifikasi Keuangan">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                            </svg>
                            <span class="ben-notif-badge" id="ben-notif-count">3</span>
                        </button>
                        <div class="ben-notif-panel" id="ben-notif-panel">
                            <div style="padding:12px 14px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
                                <span style="font-size:13px;font-weight:800;color:#0f172a;">Notifikasi Keuangan</span>
                                <button type="button" onclick="window.BendaharaApp?.markAllNotificationsRead()" style="border:none;background:none;color:#a27a18;font-size:11.5px;font-weight:700;cursor:pointer;">Tandai Semua Dibaca</button>
                            </div>
                            <div id="ben-notif-list" style="max-height:300px;overflow-y:auto;"></div>
                        </div>
                    </div>

                    <!-- Profile Badge -->
                    <a href="{{ route('bendahara.pengaturan') }}" class="ben-profile-pill" title="Pengaturan & Akun Bendahara">
                        <div class="ben-profile-circle">B</div>
                        <div class="ben-profile-text">
                            <span class="ben-profile-role">Bendahara</span>
                            <span class="ben-profile-unit">Bagian Keuangan</span>
                        </div>
                    </a>
                </div>
                @hasSection('breadcrumb')
                    <div class="ben-breadcrumb">
                        <a href="{{ route('bendahara.dashboard') }}">Beranda</a>
                        <span>/</span>
                        <strong>@yield('breadcrumb')</strong>
                    </div>
                @endif
            </div>
        </header>

        <main class="ben-content">
            @yield('content')
        </main>
    </div>

    <!-- SHARED RECEIPT PREVIEW MODAL -->
    <div class="ben-modal-backdrop" id="ben-receipt-modal">
        <div class="ben-modal" style="max-width:540px;">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title">Pratinjau Bukti Pembayaran Manual</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('ben-receipt-modal')">&times;</button>
            </div>
            <div class="ben-modal-body" id="ben-receipt-modal-body"></div>
            <div class="ben-modal-foot" id="ben-receipt-modal-foot"></div>
        </div>
    </div>

    <!-- TOAST CONTAINER -->
    <div id="ben-toast-container"></div>

    <script>
        function openBenModal(id) {
            document.getElementById(id)?.classList.add('open');
        }
        function closeBenModal(id) {
            document.getElementById(id)?.classList.remove('open');
        }
        function bendaharaLogout() {
            if (confirm('Apakah Anda yakin ingin keluar dari sistem SI-AKAD?')) {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                fetch('/api/logout', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token }
                }).finally(() => { window.location.href = '/login'; });
            }
        }

        function openPaymentReceiptModal(paymentId) {
            const app = window.BendaharaApp;
            if (!app) return;
            const pay = app.getState().pembayaran.find((p) => p.id === paymentId);
            if (!pay) return;

            const statusBadge = pay.status === 'verified'
                ? '<span class="ben-pill ben-pill-green">Terverifikasi</span>'
                : pay.status === 'rejected'
                    ? '<span class="ben-pill ben-pill-red">Ditolak</span>'
                    : '<span class="ben-pill ben-pill-yellow">Menunggu Verifikasi</span>';

            document.getElementById('ben-receipt-modal-body').innerHTML = `
                <div style="border:1.5px dashed #cbd5e1; border-radius:12px; padding:16px; background:#f8fafc; margin-bottom:14px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #e2e8f0;padding-bottom:10px;margin-bottom:12px;">
                        <div>
                            <div style="font-size:11px;color:#64748b;font-weight:600;">STRUK TRANSFER DIGITAL</div>
                            <div style="font-size:14px;font-weight:800;color:#0f172a;">${app.esc(pay.bank || pay.metode)}</div>
                        </div>
                        ${statusBadge}
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:12.5px;">
                        <div><span style="color:#64748b;display:block;font-size:11px;">Mahasiswa / NIM</span><strong>${app.esc(pay.nama)} (${app.esc(pay.nim)})</strong></div>
                        <div><span style="color:#64748b;display:block;font-size:11px;">Program Studi</span><strong>${app.esc(pay.prodi || '-')}</strong></div>
                        <div><span style="color:#64748b;display:block;font-size:11px;">Nominal Transfer</span><strong style="color:#16a34a;font-size:15px;">${app.formatRupiah(pay.nominal)}</strong></div>
                        <div><span style="color:#64748b;display:block;font-size:11px;">Kode Referensi</span><strong style="font-family:monospace;">${app.esc(pay.ref)}</strong></div>
                        <div><span style="color:#64748b;display:block;font-size:11px;">Rekening Pengirim</span><strong>${app.esc(pay.rekening || '-')}</strong></div>
                        <div><span style="color:#64748b;display:block;font-size:11px;">Waktu Unggah</span><strong>${app.esc(pay.tanggal)}</strong></div>
                    </div>
                    <div style="margin-top:12px;padding-top:10px;border-top:1px solid #e2e8f0;font-size:12px;color:#334155;">
                        <strong>Catatan Mahasiswa:</strong> ${app.esc(pay.catatan || '-')}
                    </div>
                </div>
            `;

            const foot = document.getElementById('ben-receipt-modal-foot');
            if (pay.status === 'pending') {
                foot.innerHTML = `
                    <button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('ben-receipt-modal')">Tutup</button>
                    <button type="button" class="ben-btn ben-btn-red" onclick="window.BendaharaApp.verifyPayment('${pay.id}', 'rejected'); closeBenModal('ben-receipt-modal');">Tolak</button>
                    <button type="button" class="ben-btn ben-btn-green" onclick="window.BendaharaApp.verifyPayment('${pay.id}', 'verified'); closeBenModal('ben-receipt-modal');">Konfirmasi Pembayaran</button>
                `;
            } else {
                foot.innerHTML = `<button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('ben-receipt-modal')">Tutup</button>`;
            }
            openBenModal('ben-receipt-modal');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const app = window.BendaharaApp;
            if (!app) return;

            const searchInput = document.getElementById('ben-global-search');
            const searchClear = document.getElementById('ben-search-clear');
            const searchDropdown = document.getElementById('ben-search-results');
            const notifToggle = document.getElementById('ben-notif-toggle');
            const notifPanel = document.getElementById('ben-notif-panel');

            function renderShell(state, metrics, query) {
                // Header profile
                const p = state.profile || {};
                const metaEl = document.getElementById('ben-top-meta');
                if (metaEl) {
                    metaEl.textContent = `${p.unit || 'Bagian Keuangan & Bendahara'}  |  NIP ${p.nip || '19880412201501'}`;
                }

                // Sidebar badges
                const cicBadge = document.getElementById('nav-badge-cicilan');
                const payBadge = document.getElementById('nav-badge-pembayaran');
                const krsBadge = document.getElementById('nav-badge-krs');
                if (cicBadge) {
                    cicBadge.textContent = metrics.cicilanPending;
                    cicBadge.style.display = metrics.cicilanPending > 0 ? 'inline-block' : 'none';
                }
                if (payBadge) {
                    payBadge.textContent = metrics.pembayaranPending;
                    payBadge.style.display = metrics.pembayaranPending > 0 ? 'inline-block' : 'none';
                }
                if (krsBadge) {
                    krsBadge.textContent = metrics.krsLockedCount;
                    krsBadge.style.display = metrics.krsLockedCount > 0 ? 'inline-block' : 'none';
                }

                // Notifications
                const notifCount = document.getElementById('ben-notif-count');
                if (notifCount) {
                    notifCount.textContent = metrics.unreadNotifications;
                    notifCount.style.display = metrics.unreadNotifications > 0 ? 'flex' : 'none';
                }

                const notifList = document.getElementById('ben-notif-list');
                if (notifList) {
                    if (!state.notifications.length) {
                        notifList.innerHTML = '<div style="padding:20px;text-align:center;font-size:12px;color:#64748b;">Belum ada notifikasi.</div>';
                    } else {
                        notifList.innerHTML = state.notifications.map((n) => `
                            <a href="${app.esc(n.route || '/bendahara/dashboard')}"
                               onclick="window.BendaharaApp.markNotificationRead('${n.id}')"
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

                // Global quick search dropdown when >= 2 chars
                if (searchDropdown && query && query.length >= 2) {
                    const q = query.toLowerCase();
                    const matches = [];
                    state.students.filter((s) => s.nama.toLowerCase().includes(q) || s.nim.includes(q)).slice(0, 4).forEach((s) => {
                        const sisa = Math.max(0, s.tagihan - (s.potongan || 0) - s.terbayar);
                        matches.push({
                            tag: 'Mahasiswa',
                            title: `${s.nama} (${s.nim})`,
                            sub: `Sisa: ${app.formatRupiah(sisa)} • KRS ${s.krsLocked ? 'Terkunci' : 'Terbuka'}`,
                            href: '{{ route("bendahara.tagihan") }}',
                        });
                    });
                    state.cicilan.filter((c) => c.nama.toLowerCase().includes(q) || c.nim.includes(q) || c.alasan.toLowerCase().includes(q)).slice(0, 3).forEach((c) => {
                        matches.push({
                            tag: 'Cicilan',
                            title: `${c.nama} (${c.nim}) — ${c.skema}`,
                            sub: `${app.formatRupiah(c.tagihan)} • ${c.status}`,
                            href: '{{ route("bendahara.cicilan") }}',
                        });
                    });
                    state.pembayaran.filter((p) => p.nama.toLowerCase().includes(q) || p.nim.includes(q) || p.metode.toLowerCase().includes(q) || p.ref.toLowerCase().includes(q)).slice(0, 3).forEach((p) => {
                        matches.push({
                            tag: 'Pembayaran',
                            title: `${p.nama} (${p.nim}) — ${p.metode}`,
                            sub: `${app.formatRupiah(p.nominal)} • ${p.ref}`,
                            href: '{{ route("bendahara.konfirmasi-pembayaran") }}',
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

            // Close modal on backdrop click
            document.querySelectorAll('.ben-modal-backdrop').forEach((bd) => {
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
