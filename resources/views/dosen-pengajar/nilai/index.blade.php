@php
    $payload = $initialNilaiPayload ?? [
        'profile' => [
            'name' => 'Dosen Pengajar',
            'npm' => '11523000',
            'prodi' => 'S1 Sistem Informasi',
            'role' => 'Mahasiswa',
        ],
        'active_semester' => 'Semester Ganjil 2026/2027',
        'previous_credits' => 116,
        'previous_points' => 450.20,
        'ipk_trend' => [],
        'items' => [],
    ];
    $profile = $payload['profile'] ?? [];
    $displayName = !empty($profile['name']) ? $profile['name'] : 'Dosen Pengajar';
    $badgeRole = !empty($profile['role']) ? $profile['role'] : 'Mahasiswa';
    $badgeInitial = strtoupper(substr(trim($badgeRole), 0, 1)) ?: 'M';
    $activeSemester = $payload['active_semester'] ?? 'Semester Ganjil 2026/2027';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nilai - SI-AKAD | Institut Informatika &amp; Komputer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --sidebar-bg: #885016;
            --sidebar-hover: rgba(255, 255, 255, 0.11);
            --sidebar-active: rgba(255, 255, 255, 0.22);
            --bg-page: #f8fafc;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --border-soft: #f1f5f9;
            --text-dark: #0f172a;
            --text-mid: #334155;
            --text-muted: #64748b;
            --blue-primary: #2563eb;
            --green-bg: #dcfce7;
            --green-text: #15803d;
            --green-border: #86efac;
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
            width: 244px;
            background: linear-gradient(180deg, #8e5418 0%, #7d4812 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            min-height: 100vh;
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 20px 14px 18px;
            z-index: 60;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.08);
            transition: transform 0.25s ease;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 4px 8px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.16);
            margin-bottom: 16px;
            text-decoration: none;
            color: #ffffff;
        }

        .brand-logo-wrap {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-text-col { display: flex; flex-direction: column; }
        .brand-title { font-size: 18px; font-weight: 800; letter-spacing: 0.4px; color: #ffffff; line-height: 1.15; }
        .brand-sub1 { font-size: 10px; font-weight: 600; color: rgba(255, 255, 255, 0.92); line-height: 1.3; }
        .brand-sub2 { font-size: 8.8px; font-weight: 400; color: rgba(255, 255, 255, 0.72); line-height: 1.2; }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex-grow: 1;
            list-style: none;
            overflow-y: auto;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 14px;
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.88);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.18s ease;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .nav-item:hover { background-color: var(--sidebar-hover); color: #ffffff; }
        .nav-item.active {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.24) 0%, rgba(255, 255, 255, 0.14) 100%);
            color: #ffffff;
            font-weight: 700;
            border-color: rgba(255, 255, 255, 0.22);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .nav-icon { width: 18px; height: 18px; flex-shrink: 0; opacity: 0.92; }
        .sidebar-footer { padding-top: 12px; border-top: 1px solid rgba(255, 255, 255, 0.15); }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 14px;
            background: rgba(255, 255, 255, 0.08);
            border: none;
            color: #fef08a;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .logout-btn:hover { background: rgba(239, 68, 68, 0.22); color: #ffffff; }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 55;
        }

        /* ===== MAIN WRAPPER ===== */
        .main-wrapper {
            flex-grow: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: radial-gradient(circle at 12% 96%, rgba(148, 163, 184, 0.18) 0%, transparent 32%),
                        var(--bg-page);
        }

        /* ===== TOP HEADER BAR ===== */
        .top-header-bar {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .header-left-group {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .mobile-menu-btn {
            display: none;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-dark);
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
        }

        .avatar-silhouette-circle {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, #93c5fd 0%, #60a5fa 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
            box-shadow: 0 4px 12px rgba(96, 165, 250, 0.25);
            flex-shrink: 0;
        }

        .greeting-text-col {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .page-title-main {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.35px;
            line-height: 1.15;
        }

        .page-meta-sub {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-mid);
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .header-right-group {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }

        .header-search { position: relative; width: 280px; }

        .header-search input {
            width: 100%;
            padding: 9px 34px 9px 36px;
            background-color: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 9999px;
            font-family: inherit;
            font-size: 12.5px;
            color: var(--text-dark);
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .header-search input:focus {
            border-color: #94a3b8;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15);
        }

        .header-search .search-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            color: #94a3b8;
            pointer-events: none;
        }

        .search-clear-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            font-size: 15px;
            line-height: 1;
            display: none;
            padding: 2px;
        }

        .search-clear-btn.visible { display: block; }

        .notif-wrap { position: relative; }

        .notif-btn {
            position: relative;
            background: #f8fafc;
            border: 1px solid var(--border);
            cursor: pointer;
            width: 38px;
            height: 38px;
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .notif-btn:hover { background: #f1f5f9; }

        .notif-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            background-color: #ef4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            min-width: 16px;
            height: 16px;
            padding: 0 4px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #ffffff;
        }

        .notif-popover {
            position: absolute;
            top: 46px;
            right: 0;
            width: 295px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.12);
            padding: 12px;
            display: none;
            z-index: 80;
        }

        .notif-popover.open { display: block; }

        .notif-popover-title {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-dark);
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border-soft);
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notif-item {
            font-size: 12px;
            color: var(--text-mid);
            padding: 7px 8px;
            border-radius: 8px;
            line-height: 1.4;
        }

        .header-user-profile {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 4px 10px 4px 4px;
            border-radius: 9999px;
            border: 1px solid var(--border);
            background: #ffffff;
        }

        .header-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: #0f172a;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header-user-name { font-size: 12.5px; font-weight: 600; color: var(--text-dark); }

        /* ===== PAGE CONTENT ===== */
        .page-content {
            padding: 20px 28px 36px;
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }

        /* ===== 3 STAT CARDS ===== */
        .stat-cards-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--card-bg);
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.06);
        }

        .stat-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon-box.slate { background-color: #e2e8f0; color: #334155; }
        .stat-icon-box.amber { background-color: #fef3c7; color: #eab308; }
        .stat-icon-box.green { background-color: #dcfce7; color: #16a34a; }

        .stat-info { display: flex; flex-direction: column; min-width: 0; }
        .stat-label { font-size: 12px; font-weight: 600; color: var(--text-mid); margin-bottom: 3px; }
        .stat-value { font-size: 24px; font-weight: 800; color: var(--text-dark); line-height: 1.1; font-variant-numeric: tabular-nums; }
        .stat-sub { font-size: 11.5px; font-weight: 500; color: var(--text-muted); margin-top: 3px; }

        /* ===== MAIN 2-COLUMN WORKSPACE ===== */
        .nilai-workspace-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.32fr) minmax(320px, 1fr);
            gap: 18px;
            align-items: start;
        }

        .panel-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            overflow: hidden;
        }

        /* ===== LEFT CARD: DAFTAR NILAI MATA KULIAH ===== */
        .card-header-bar {
            padding: 18px 20px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            border-bottom: 1px solid var(--border-soft);
        }

        .card-title-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-icon-pill {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: #f1f5f9;
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .card-heading {
            font-size: 17px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.2px;
        }

        .semester-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #dbeafe;
            color: #1e40af;
            font-size: 11.5px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 9999px;
            border: 1px solid #bfdbfe;
        }

        .table-responsive { width: 100%; overflow-x: auto; }

        .nilai-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 580px;
        }

        .nilai-table thead th {
            background-color: #f8fafc;
            color: var(--text-dark);
            font-size: 12px;
            font-weight: 700;
            padding: 11px 14px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            white-space: nowrap;
        }

        .nilai-table thead th.center,
        .nilai-table tbody td.center,
        .nilai-table tfoot td.center {
            text-align: center;
        }

        .nilai-table thead th.right,
        .nilai-table tbody td.right,
        .nilai-table tfoot td.right {
            text-align: right;
        }

        .nilai-table tbody tr {
            border-bottom: 1px solid var(--border-soft);
            transition: background-color 0.14s ease;
            cursor: pointer;
        }

        .nilai-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .nilai-table tbody td {
            padding: 11px 14px;
            font-size: 12.5px;
            color: var(--text-mid);
            vertical-align: middle;
        }

        .td-no {
            font-weight: 600;
            color: var(--text-muted);
            width: 42px;
        }

        .mk-name {
            font-size: 12.5px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: 0.1px;
            text-transform: uppercase;
            line-height: 1.3;
        }

        .mk-sub {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 500;
            margin-top: 2px;
        }

        .td-num {
            font-weight: 600;
            color: var(--text-dark);
            font-variant-numeric: tabular-nums;
        }

        .td-bobot-total {
            font-weight: 700;
            color: var(--text-dark);
            font-variant-numeric: tabular-nums;
        }

        /* Grade Pill / Quick Selector */
        .grade-select-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .grade-pill-select {
            appearance: none;
            -webkit-appearance: none;
            border: 1px solid transparent;
            border-radius: 7px;
            min-width: 44px;
            height: 28px;
            padding: 0 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 800;
            text-align: center;
            text-align-last: center;
            cursor: pointer;
            outline: none;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }

        .grade-pill-select:hover {
            transform: scale(1.05);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }

        .grade-pill-select.grade-A { background: #bbf7d0; color: #14532d; border-color: #86efac; }
        .grade-pill-select.grade-B { background: #dbeafe; color: #1e40af; border-color: #93c5fd; }
        .grade-pill-select.grade-C { background: #fef3c7; color: #b45309; border-color: #fde68a; }
        .grade-pill-select.grade-D { background: #ffedd5; color: #c2410c; border-color: #fdba74; }
        .grade-pill-select.grade-E { background: #fee2e2; color: #b91c1c; border-color: #fecaca; }

        .nilai-table tfoot tr {
            background-color: #ffffff;
            border-top: 1.5px solid var(--border);
        }

        .nilai-table tfoot td {
            padding: 13px 14px;
            font-size: 14px;
            font-weight: 800;
            color: var(--text-dark);
            font-variant-numeric: tabular-nums;
        }

        .formula-note-bar {
            padding: 10px 18px 16px;
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .hint-chip {
            font-size: 11px;
            color: #885016;
            font-weight: 600;
        }

        /* ===== RIGHT CARD: IPK & PRESTASI AKADEMIK ===== */
        .chart-card-body {
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .chart-container-box {
            position: relative;
            width: 100%;
            min-height: 230px;
        }

        .ipk-svg-chart {
            width: 100%;
            height: 230px;
            display: block;
            overflow: visible;
        }

        .chart-point-ring {
            transition: r 0.15s ease, fill 0.15s ease;
            cursor: pointer;
        }

        .chart-point-ring:hover {
            r: 6;
        }

        .chart-tooltip {
            position: absolute;
            pointer-events: none;
            background: #0f172a;
            color: #ffffff;
            padding: 7px 11px;
            border-radius: 8px;
            font-size: 11.5px;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.25);
            opacity: 0;
            transform: translate(-50%, -115%);
            transition: opacity 0.15s ease;
            white-space: nowrap;
            z-index: 20;
        }

        .chart-tooltip.visible {
            opacity: 1;
        }

        .chart-selected-info {
            font-size: 11.5px;
            color: var(--text-mid);
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .ipk-highlight-box {
            background: linear-gradient(135deg, #c2e5d0 0%, #b8dfc8 100%);
            border: 1px solid #9bd1b1;
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .ipk-box-label {
            font-size: 12.5px;
            font-weight: 600;
            color: #14532d;
        }

        .ipk-box-value {
            font-size: 32px;
            font-weight: 900;
            color: #052e16;
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }

        .ipk-box-delta {
            font-size: 12px;
            font-weight: 700;
            color: #166534;
            margin-top: 2px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* ===== MODAL DETAIL & EDIT NILAI ===== */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(2px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 120;
        }

        .modal-backdrop.open { display: flex; }

        .modal-dialog {
            background: #ffffff;
            width: 100%;
            max-width: 580px;
            max-height: 90vh;
            border-radius: 16px;
            box-shadow: 0 24px 50px rgba(15, 23, 42, 0.25);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            animation: modalPop 0.18s ease-out;
        }

        @keyframes modalPop {
            from { opacity: 0; transform: translateY(10px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .modal-head {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .modal-title { font-size: 16px; font-weight: 800; color: var(--text-dark); }

        .modal-close-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-mid);
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
        }

        .modal-close-btn:hover { background: #f1f5f9; }

        .modal-body {
            padding: 20px 22px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .modal-hero {
            padding: 14px 16px;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .modal-meta-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .modal-meta-box {
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #ffffff;
        }

        .modal-meta-box .mk-label { font-size: 11px; color: var(--text-muted); font-weight: 600; }
        .modal-meta-box .mk-val { font-size: 14px; font-weight: 800; color: var(--text-dark); margin-top: 2px; }

        .modal-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .form-field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .form-control {
            width: 100%;
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            padding: 0 12px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dark);
            outline: none;
        }

        .form-control:focus { border-color: #885016; }

        .modal-note-input {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 10px 12px;
            font-family: inherit;
            font-size: 12.5px;
            color: var(--text-dark);
            resize: vertical;
            min-height: 68px;
            outline: none;
        }

        .modal-note-input:focus { border-color: #885016; }

        .modal-foot {
            padding: 14px 22px;
            border-top: 1px solid var(--border);
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        .btn-modal {
            height: 36px;
            padding: 0 15px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .btn-modal-outline { background: #ffffff; border-color: #cbd5e1; color: var(--text-dark); }
        .btn-modal-outline:hover { background: #f1f5f9; }
        .btn-modal-primary { background: #885016; color: #ffffff; }
        .btn-modal-primary:hover { background: #744210; }

        /* ===== TOAST ===== */
        .toast-container {
            position: fixed;
            bottom: 22px;
            right: 22px;
            z-index: 200;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .toast {
            display: flex;
            align-items: center;
            gap: 9px;
            background: #0f172a;
            color: #ffffff;
            padding: 11px 16px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.22);
            max-width: 360px;
            animation: toastIn 0.2s ease-out;
        }

        .toast.success { background: #15803d; }
        .toast.error { background: #dc2626; }
        .toast.info { background: #1d4ed8; }

        @keyframes toastIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1140px) {
            .nilai-workspace-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 960px) {
            .stat-cards-grid-3 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .header-search { width: 200px; }
        }

        @media (max-width: 860px) {
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                transform: translateX(-100%);
            }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .mobile-menu-btn { display: inline-flex; }
            .top-header-bar { padding: 12px 16px; flex-wrap: wrap; }
            .header-right-group { width: 100%; justify-content: flex-end; }
            .header-search { flex: 1; width: auto; }
            .page-content { padding: 16px; }
        }

        @media (max-width: 600px) {
            .stat-cards-grid-3 { grid-template-columns: 1fr; }
            .modal-meta-grid { grid-template-columns: 1fr; }
            .modal-form-grid { grid-template-columns: 1fr; }
            .header-user-name { display: none; }
        }
    </style>
</head>
<body>

    <div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleMobileSidebar(false)"></div>

    <!-- SIDEBAR COKELAT KARAMEL SI-AKAD -->
    <aside class="sidebar" id="app-sidebar">
        <a href="{{ route('dosen-pengajar.dashboard') }}" class="brand-header">
            <div class="brand-logo-wrap">
                <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" width="38" height="38">
                    <path d="M12 30C12 30 25 38 50 38C75 38 88 30 88 30C88 30 92 68 50 94C8 68 12 30 12 30Z" fill="#ffffff" fill-opacity="0.14"/>
                    <path d="M22 40C22 40 32 44 47 45V78C32 77 22 72 22 72V40Z" fill="#FFFFFF"/>
                    <path d="M78 40C78 40 68 44 53 45V78C68 77 78 72 78 72V40Z" fill="#FFFFFF"/>
                    <path d="M50 8L62 23H38L50 8Z" fill="#F5C036"/>
                    <circle cx="50" cy="24" r="3.5" fill="#F5C036"/>
                    <path d="M48 45H52V76H48V45Z" fill="#F5C036"/>
                </svg>
            </div>
            <div class="brand-text-col">
                <span class="brand-title">SI-AKAD</span>
                <span class="brand-sub1">Sistem Informasi Akademik</span>
                <span class="brand-sub2">Institut Informatika &amp; Komputer</span>
            </div>
        </a>

        <ul class="nav-menu">
            <li>
                <a href="{{ route('dosen-pengajar.dashboard') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <span>Beranda</span>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.krs') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    <span>KRS</span>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.jadwal-kuliah') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span>Jadwal kuliah</span>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.nilai') }}" class="nav-item active" aria-current="page">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                    </svg>
                    <span>Nilai</span>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.khs') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                    <span>Kartu Hasil Studi (KHS)</span>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.data-akademik') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                    <span>Data Akademik</span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0)" class="nav-item" onclick="notifyMenu('Keuangan')">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2"/>
                        <line x1="2" y1="10" x2="22" y2="10"/>
                    </svg>
                    <span>Keuangan</span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0)" class="nav-item" onclick="notifyMenu('Pengajuan Surat')">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                    <span>Pengajuan Surat</span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0)" class="nav-item" onclick="notifyMenu('Pengaturan')">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                    <span>Pengaturan</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <button type="button" class="logout-btn" onclick="handleLogout()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span>Keluar Sistem</span>
            </button>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-wrapper">
        <!-- TOP BAR -->
        <header class="top-header-bar">
            <div class="header-left-group">
                <button type="button" class="mobile-menu-btn" onclick="toggleMobileSidebar(true)" aria-label="Buka Menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>

                <div class="avatar-silhouette-circle">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>

                <div class="greeting-text-col">
                    <h1 class="page-title-main">Nilai</h1>
                    <div class="page-meta-sub">Daftar Nilai Mata Kuliah &nbsp;|&nbsp; {{ $activeSemester }}</div>
                </div>
            </div>

            <div class="header-right-group">
                <div class="header-search">
                    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" id="global-search-input" placeholder="Cari Informasi" autocomplete="off">
                    <button type="button" class="search-clear-btn" id="search-clear-btn" aria-label="Hapus pencarian">&times;</button>
                </div>

                <div class="notif-wrap">
                    <button type="button" class="notif-btn" id="notif-toggle-btn" title="Notifikasi Nilai">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <span class="notif-badge" id="notif-badge-count">1</span>
                    </button>

                    <div class="notif-popover" id="notif-popover">
                        <div class="notif-popover-title">
                            <span>Status Penilaian</span>
                            <span style="font-size:11px; color:#15803d;" id="notif-status-tag">Lengkap</span>
                        </div>
                        <div id="notif-list"></div>
                    </div>
                </div>

                <div class="header-user-profile" title="{{ $displayName }}">
                    <div class="header-avatar">{{ $badgeInitial }}</div>
                    <span class="header-user-name">{{ $badgeRole }}</span>
                </div>
            </div>
        </header>

        <div class="page-content">
            <!-- 3 SUMMARY CARDS -->
            <section class="stat-cards-grid-3" aria-label="Ringkasan Nilai dan IPK">
                <div class="stat-card">
                    <div class="stat-icon-box slate">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">IPK Kumulatif</span>
                        <span class="stat-value" id="stat-ipk-kumulatif">3.90</span>
                        <span class="stat-sub">dari 4.00</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon-box amber">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">IPK Semester Ini</span>
                        <span class="stat-value" id="stat-ipk-semester">4.00</span>
                        <span class="stat-sub" id="stat-ipk-semester-sub">{{ $activeSemester }}</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon-box green">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Total SKS Lulus</span>
                        <span class="stat-value" id="stat-sks-lulus">22 SKS</span>
                        <span class="stat-sub" id="stat-sks-lulus-sub">dari 22 SKS</span>
                    </div>
                </div>
            </section>

            <!-- MAIN 2-COLUMN WORKSPACE -->
            <div class="nilai-workspace-grid">
                <!-- LEFT: DAFTAR NILAI MATA KULIAH -->
                <section class="panel-card" aria-label="Daftar Nilai Mata Kuliah">
                    <div class="card-header-bar">
                        <div class="card-title-group">
                            <span class="card-icon-pill">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                    <rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>
                                    <path d="M9 14l2 2 4-4"/>
                                </svg>
                            </span>
                            <h2 class="card-heading">Daftar Nilai Mata Kuliah</h2>
                        </div>

                        <span class="semester-badge" id="table-semester-badge">{{ $activeSemester }}</span>
                    </div>

                    <div class="table-responsive">
                        <table class="nilai-table">
                            <thead>
                                <tr>
                                    <th style="width:42px;">No</th>
                                    <th>Mata Kuliah</th>
                                    <th class="center">SKS</th>
                                    <th class="center">Nilai Huruf</th>
                                    <th class="center">Bobot</th>
                                    <th class="right">Nilai Bobot</th>
                                </tr>
                            </thead>
                            <tbody id="nilai-table-body">
                                <tr>
                                    <td colspan="6" style="text-align:center; padding:32px; color:#64748b;">Memuat daftar nilai...</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2">Total</td>
                                    <td class="center" id="total-sks-cell">22</td>
                                    <td class="center">-</td>
                                    <td class="center">-</td>
                                    <td class="right" id="total-bobot-cell">88.00</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="formula-note-bar">
                        <span id="formula-note-text">*Bobot = SKS &times; Nilai (A=4.00, B=3.00, C=2.00, D=1.00, E=0.00). IPS = Total Nilai Bobot / Total SKS = 88.00 / 22 = 4.00</span>
                        <span class="hint-chip">Klik nilai huruf atau baris untuk edit nilai</span>
                    </div>
                </section>

                <!-- RIGHT: IPK & PRESTASI AKADEMIK -->
                <aside class="panel-card" aria-label="IPK dan Prestasi Akademik">
                    <div class="card-header-bar">
                        <div class="card-title-group">
                            <span class="card-icon-pill">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                    <rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>
                                    <line x1="9" y1="12" x2="15" y2="12"/>
                                    <line x1="9" y1="16" x2="13" y2="16"/>
                                </svg>
                            </span>
                            <h2 class="card-heading">IPK &amp; Prestasi Akademik</h2>
                        </div>
                    </div>

                    <div class="chart-card-body">
                        <div class="chart-container-box">
                            <svg id="ipk-svg-chart" class="ipk-svg-chart" viewBox="0 0 430 230" role="img" aria-label="Grafik Tren IPK Semester 1 sampai 7"></svg>
                            <div id="chart-tooltip" class="chart-tooltip"></div>
                        </div>

                        <div class="chart-selected-info" id="chart-selected-info">
                            <span><strong>Sem 7 (2026/2027)</strong> &bull; IPS: 4.00</span>
                            <span style="color:#15803d; font-weight:700;">IPK: 3.90</span>
                        </div>

                        <div class="ipk-highlight-box">
                            <span class="ipk-box-label">IPK saat ini</span>
                            <span class="ipk-box-value" id="panel-ipk-saat-ini">3.90</span>
                            <span class="ipk-box-delta" id="panel-ipk-delta">&#8593; 0.10 dari semester lalu</span>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <!-- MODAL DETAIL & EDIT NILAI -->
    <div class="modal-backdrop" id="grade-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title-text">
        <div class="modal-dialog">
            <div class="modal-head">
                <h3 class="modal-title" id="modal-title-text">Detail &amp; Edit Nilai Mata Kuliah</h3>
                <button type="button" class="modal-close-btn" onclick="closeGradeModal()" aria-label="Tutup">&times;</button>
            </div>

            <div class="modal-body" id="grade-modal-body"></div>

            <div class="modal-foot">
                <button type="button" class="btn-modal btn-modal-outline" onclick="closeGradeModal()">Batal</button>
                <button type="button" class="btn-modal btn-modal-primary" onclick="saveGradeFromModal()">Simpan Perubahan Nilai</button>
            </div>
        </div>
    </div>

    <!-- TOAST CONTAINER -->
    <div class="toast-container" id="toast-container" aria-live="polite"></div>

    <script>
        (function () {
            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const INITIAL_PAYLOAD = @json($payload);

            const GRADE_WEIGHT = { A: 4.00, B: 3.00, C: 2.00, D: 1.00, E: 0.00 };

            const state = {
                courses: Array.isArray(INITIAL_PAYLOAD.items) ? INITIAL_PAYLOAD.items : [],
                trend: Array.isArray(INITIAL_PAYLOAD.ipk_trend) ? INITIAL_PAYLOAD.ipk_trend : [],
                prevCredits: Number(INITIAL_PAYLOAD.previous_credits) || 116,
                prevPoints: Number(INITIAL_PAYLOAD.previous_points) || 450.20,
                activeSemester: INITIAL_PAYLOAD.active_semester || 'Semester Ganjil 2026/2027',
                search: '',
                selectedSemIndex: 6,
                modalCourseId: null
            };

            const tbodyEl = document.getElementById('nilai-table-body');
            const searchInputEl = document.getElementById('global-search-input');
            const searchClearBtn = document.getElementById('search-clear-btn');
            const notifBtn = document.getElementById('notif-toggle-btn');
            const notifPopover = document.getElementById('notif-popover');
            const chartSvgEl = document.getElementById('ipk-svg-chart');
            const chartTooltipEl = document.getElementById('chart-tooltip');

            function esc(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function letterFromScore(score) {
                const n = Number(score) || 0;
                if (n >= 85) return 'A';
                if (n >= 75) return 'B';
                if (n >= 65) return 'C';
                if (n >= 55) return 'D';
                return 'E';
            }

            function defaultScoreForLetter(letter) {
                const map = { A: 90, B: 80, C: 70, D: 60, E: 45 };
                return map[letter] ?? 85;
            }

            function getFilteredCourses() {
                const q = state.search.trim().toLowerCase();
                if (!q) return state.courses;
                return state.courses.filter(c =>
                    [c.nama, c.kode, c.dosen, c.sesi, c.nilai_huruf]
                        .some(v => String(v || '').toLowerCase().includes(q))
                );
            }

            function computeMetrics() {
                const allSks = state.courses.reduce((sum, c) => sum + (Number(c.sks) || 0), 0);
                const allPoints = state.courses.reduce((sum, c) => {
                    const b = GRADE_WEIGHT[c.nilai_huruf] ?? Number(c.bobot) ?? 0;
                    return sum + ((Number(c.sks) || 0) * b);
                }, 0);

                const sksLulus = state.courses.reduce((sum, c) => {
                    return sum + (c.nilai_huruf !== 'E' ? (Number(c.sks) || 0) : 0);
                }, 0);

                const ips = allSks > 0 ? allPoints / allSks : 0;
                const totalCumSks = state.prevCredits + allSks;
                const ipk = totalCumSks > 0 ? (state.prevPoints + allPoints) / totalCumSks : 0;

                // Sinkronkan titik terakhir pada trend (Sem 7)
                if (state.trend.length > 0) {
                    const last = state.trend[state.trend.length - 1];
                    last.ips = Number(ips.toFixed(2));
                    last.ipk = Number(ipk.toFixed(2));
                    last.sks = allSks;
                }

                return { allSks, allPoints, sksLulus, ips, ipk };
            }

            function updateSummaryUI(metrics, filtered) {
                const filteredSks = filtered.reduce((s, c) => s + (Number(c.sks) || 0), 0);
                const filteredPoints = filtered.reduce((s, c) => {
                    const b = GRADE_WEIGHT[c.nilai_huruf] ?? Number(c.bobot) ?? 0;
                    return s + ((Number(c.sks) || 0) * b);
                }, 0);
                const filteredIps = filteredSks > 0 ? filteredPoints / filteredSks : 0;
                const filteredLulus = filtered.reduce((s, c) => s + (c.nilai_huruf !== 'E' ? (Number(c.sks) || 0) : 0), 0);

                const isSearching = state.search.trim() !== '';

                document.getElementById('stat-ipk-kumulatif').textContent = metrics.ipk.toFixed(2);
                document.getElementById('stat-ipk-semester').textContent = (isSearching ? filteredIps : metrics.ips).toFixed(2);
                document.getElementById('stat-ipk-semester-sub').textContent = isSearching
                    ? `Hasil filter (${filtered.length} matkul)`
                    : state.activeSemester;

                document.getElementById('stat-sks-lulus').textContent = `${isSearching ? filteredLulus : metrics.sksLulus} SKS`;
                document.getElementById('stat-sks-lulus-sub').textContent = `dari ${isSearching ? filteredSks : metrics.allSks} SKS`;

                document.getElementById('total-sks-cell').textContent = filteredSks;
                document.getElementById('total-bobot-cell').textContent = filteredPoints.toFixed(2);

                const shownIps = filteredSks > 0 ? (filteredPoints / filteredSks).toFixed(2) : '0.00';
                document.getElementById('formula-note-text').textContent =
                    `*Bobot = SKS × Nilai (A=4.00, B=3.00, C=2.00, D=1.00, E=0.00). IPK Semester = Total Nilai Bobot / Total SKS = ${filteredPoints.toFixed(2)} / ${filteredSks} = ${shownIps}`;

                // Panel kanan IPK saat ini
                document.getElementById('panel-ipk-saat-ini').textContent = metrics.ipk.toFixed(2);
                const prevSemIpk = state.trend.length >= 2 ? Number(state.trend[state.trend.length - 2].ipk) : metrics.ipk;
                const delta = metrics.ipk - prevSemIpk;
                const deltaEl = document.getElementById('panel-ipk-delta');
                if (delta > 0.004) {
                    deltaEl.innerHTML = `&#8593; ${delta.toFixed(2)} dari semester lalu`;
                } else if (delta < -0.004) {
                    deltaEl.innerHTML = `&#8595; ${Math.abs(delta).toFixed(2)} dari semester lalu`;
                } else {
                    deltaEl.innerHTML = `&bull; Stabil dari semester lalu`;
                }

                // Notifikasi popover
                const nonA = state.courses.filter(c => c.nilai_huruf !== 'A');
                document.getElementById('notif-badge-count').textContent = nonA.length > 0 ? nonA.length : 1;
                document.getElementById('notif-status-tag').textContent = `${state.courses.length} matkul`;
                document.getElementById('notif-list').innerHTML = `
                    <div class="notif-item">
                        <strong>${esc(state.activeSemester)}</strong><br>
                        IPK Kumulatif saat ini <strong>${metrics.ipk.toFixed(2)}</strong> &bull; IPS <strong>${metrics.ips.toFixed(2)}</strong> (${metrics.sksLulus}/${metrics.allSks} SKS lulus).
                    </div>`;
            }

            function renderTable(filtered) {
                if (filtered.length === 0) {
                    tbodyEl.innerHTML = `
                        <tr>
                            <td colspan="6" style="text-align:center; padding:32px; color:#64748b;">
                                Tidak ada mata kuliah yang cocok dengan pencarian "${esc(state.search)}".
                            </td>
                        </tr>`;
                    return;
                }

                tbodyEl.innerHTML = filtered.map((c, idx) => {
                    const sks = Number(c.sks) || 0;
                    const bobot = GRADE_WEIGHT[c.nilai_huruf] ?? Number(c.bobot) ?? 0;
                    const nilaiBobot = sks * bobot;

                    return `
                        <tr onclick="openGradeModal(${c.id})" title="Klik baris untuk detail &amp; edit nilai">
                            <td class="td-no">${idx + 1}</td>
                            <td>
                                <div class="mk-name">${esc(c.nama)}</div>
                                <div class="mk-sub">${esc(c.sesi)} &bull; ${esc(c.dosen)}</div>
                            </td>
                            <td class="center td-num">${sks}</td>
                            <td class="center" onclick="event.stopPropagation();">
                                <div class="grade-select-wrap">
                                    <select class="grade-pill-select grade-${esc(c.nilai_huruf)}"
                                        aria-label="Ubah nilai ${esc(c.nama)}"
                                        onchange="changeCourseGrade(${c.id}, this.value)">
                                        ${['A', 'B', 'C', 'D', 'E'].map(g =>
                                            `<option value="${g}" ${c.nilai_huruf === g ? 'selected' : ''}>${g}</option>`
                                        ).join('')}
                                    </select>
                                </div>
                            </td>
                            <td class="center td-num">${bobot.toFixed(2)}</td>
                            <td class="right td-bobot-total">${nilaiBobot.toFixed(2)}</td>
                        </tr>`;
                }).join('');
            }

            function renderIpkChart() {
                const points = state.trend;
                if (!points || points.length === 0) return;

                const W = 430;
                const H = 230;
                const padL = 42;
                const padR = 18;
                const padT = 18;
                const padB = 42;
                const plotW = W - padL - padR;
                const plotH = H - padT - padB;

                const minY = 3.00;
                const maxY = 4.00;
                const yTicks = [3.00, 3.25, 3.50, 3.75, 4.00];

                const xPos = (i) => points.length === 1
                    ? padL + plotW / 2
                    : padL + (i / (points.length - 1)) * plotW;

                const yPos = (val) => {
                    const clamped = Math.max(minY, Math.min(maxY, Number(val) || minY));
                    return padT + ((maxY - clamped) / (maxY - minY)) * plotH;
                };

                const coords = points.map((p, i) => ({
                    ...p,
                    idx: i,
                    cx: xPos(i),
                    cy: yPos(p.ipk)
                }));

                const linePoints = coords.map(c => `${c.cx.toFixed(1)},${c.cy.toFixed(1)}`).join(' ');
                const areaPath = `M ${coords[0].cx.toFixed(1)} ${(padT + plotH).toFixed(1)} `
                    + coords.map(c => `L ${c.cx.toFixed(1)} ${c.cy.toFixed(1)}`).join(' ')
                    + ` L ${coords[coords.length - 1].cx.toFixed(1)} ${(padT + plotH).toFixed(1)} Z`;

                const gridLinesSvg = yTicks.map(t => {
                    const y = yPos(t).toFixed(1);
                    return `
                        <line x1="${padL}" y1="${y}" x2="${W - padR}" y2="${y}" stroke="#e2e8f0" stroke-width="1"/>
                        <text x="${padL - 8}" y="${Number(y) + 4}" text-anchor="end" font-size="10.5" font-weight="600" fill="#475569">${t.toFixed(2)}</text>`;
                }).join('');

                const xLabelsSvg = coords.map(c => `
                    <text x="${c.cx.toFixed(1)}" y="${H - 20}" text-anchor="middle" font-size="10" font-weight="700" fill="#1e293b">${esc(c.label)}</text>
                    <text x="${c.cx.toFixed(1)}" y="${H - 7}" text-anchor="middle" font-size="9" font-weight="500" fill="#64748b">${esc(c.tahun)}</text>
                `).join('');

                const dotsSvg = coords.map(c => {
                    const isSelected = c.idx === state.selectedSemIndex;
                    return `
                        <g>
                            ${isSelected ? `<circle cx="${c.cx.toFixed(1)}" cy="${c.cy.toFixed(1)}" r="9" fill="rgba(37,99,235,0.16)"/>` : ''}
                            <circle class="chart-point-ring"
                                cx="${c.cx.toFixed(1)}"
                                cy="${c.cy.toFixed(1)}"
                                r="${isSelected ? 5 : 4}"
                                fill="${isSelected ? '#1d4ed8' : '#2563eb'}"
                                stroke="#ffffff"
                                stroke-width="2"
                                data-idx="${c.idx}"/>
                        </g>`;
                }).join('');

                chartSvgEl.innerHTML = `
                    <defs>
                        <linearGradient id="ipkAreaGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.28"/>
                            <stop offset="100%" stop-color="#3b82f6" stop-opacity="0.02"/>
                        </linearGradient>
                    </defs>
                    ${gridLinesSvg}
                    <path d="${areaPath}" fill="url(#ipkAreaGrad)"/>
                    <polyline points="${linePoints}" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
                    ${xLabelsSvg}
                    ${dotsSvg}
                `;

                // Bind hover & click pada titik grafik
                chartSvgEl.querySelectorAll('.chart-point-ring').forEach(dot => {
                    dot.addEventListener('mouseenter', function () {
                        const idx = Number(this.getAttribute('data-idx'));
                        const pt = coords[idx];
                        if (!pt) return;
                        chartTooltipEl.innerHTML = `${esc(pt.label)} (${esc(pt.tahun)})<br>IPK: <strong>${Number(pt.ipk).toFixed(2)}</strong> &bull; IPS: <strong>${Number(pt.ips).toFixed(2)}</strong>`;
                        chartTooltipEl.style.left = `${(pt.cx / W) * 100}%`;
                        chartTooltipEl.style.top = `${(pt.cy / H) * 100}%`;
                        chartTooltipEl.classList.add('visible');
                    });

                    dot.addEventListener('mouseleave', function () {
                        chartTooltipEl.classList.remove('visible');
                    });

                    dot.addEventListener('click', function () {
                        const idx = Number(this.getAttribute('data-idx'));
                        state.selectedSemIndex = idx;
                        renderIpkChart();
                        updateSelectedSemInfo();
                    });
                });

                updateSelectedSemInfo();
            }

            function updateSelectedSemInfo() {
                const pt = state.trend[state.selectedSemIndex] || state.trend[state.trend.length - 1];
                if (!pt) return;
                document.getElementById('chart-selected-info').innerHTML = `
                    <span><strong>${esc(pt.label)} (${esc(pt.tahun)})</strong> &bull; IPS: ${Number(pt.ips).toFixed(2)} (${pt.sks} SKS)</span>
                    <span style="color:#15803d; font-weight:700;">IPK: ${Number(pt.ipk).toFixed(2)}</span>
                `;
            }

            function renderAll() {
                const metrics = computeMetrics();
                const filtered = getFilteredCourses();
                renderTable(filtered);
                updateSummaryUI(metrics, filtered);
                renderIpkChart();
            }

            window.changeCourseGrade = async function (courseId, newLetter, customScore = null, customNote = null) {
                const rec = state.courses.find(c => c.id === courseId);
                if (!rec) return;

                const prevLetter = rec.nilai_huruf;
                const prevBobot = rec.bobot;
                const prevScore = rec.nilai_angka;

                rec.nilai_huruf = newLetter;
                rec.bobot = GRADE_WEIGHT[newLetter] ?? 0;
                rec.nilai_angka = customScore !== null ? Number(customScore) : defaultScoreForLetter(newLetter);
                if (customNote !== null) {
                    rec.catatan_dosen = customNote;
                }

                renderAll();

                try {
                    const res = await fetch(`/api/dosen-pengajar/nilai/${encodeURIComponent(courseId)}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        body: JSON.stringify({
                            nilai_huruf: rec.nilai_huruf,
                            nilai_angka: rec.nilai_angka,
                            catatan_dosen: rec.catatan_dosen || ''
                        })
                    });

                    if (!res.ok) throw new Error('Gagal menyimpan nilai.');
                    showToast(`Nilai ${rec.nama} diperbarui menjadi ${newLetter} (${rec.bobot.toFixed(2)}).`, 'success');
                } catch (err) {
                    rec.nilai_huruf = prevLetter;
                    rec.bobot = prevBobot;
                    rec.nilai_angka = prevScore;
                    renderAll();
                    showToast('Gagal menyimpan perubahan nilai.', 'error');
                }
            };

            window.openGradeModal = function (courseId) {
                const rec = state.courses.find(c => c.id === courseId);
                if (!rec) return;
                state.modalCourseId = courseId;

                const bobot = GRADE_WEIGHT[rec.nilai_huruf] ?? Number(rec.bobot) ?? 0;
                const nilaiBobot = (Number(rec.sks) || 0) * bobot;

                document.getElementById('modal-title-text').textContent = `Detail Nilai - ${rec.nama}`;
                document.getElementById('grade-modal-body').innerHTML = `
                    <div class="modal-hero">
                        <div>
                            <div style="font-size:11.5px; font-weight:700; color:#885016; margin-bottom:2px;">${esc(rec.kode)} &bull; ${esc(rec.semester)}</div>
                            <div style="font-size:16px; font-weight:800; color:#0f172a;">${esc(rec.nama)}</div>
                            <div style="font-size:12px; color:#64748b; margin-top:2px;">${esc(rec.sesi)} &bull; ${esc(rec.dosen)}</div>
                        </div>
                        <span class="grade-pill-select grade-${esc(rec.nilai_huruf)}" style="display:inline-flex; align-items:center; justify-content:center; pointer-events:none;">${esc(rec.nilai_huruf)}</span>
                    </div>

                    <div class="modal-meta-grid">
                        <div class="modal-meta-box">
                            <div class="mk-label">SKS</div>
                            <div class="mk-val">${rec.sks} SKS</div>
                        </div>
                        <div class="modal-meta-box">
                            <div class="mk-label">Komponen (Tgs/UTS/UAS)</div>
                            <div class="mk-val">${rec.tugas ?? '-'} / ${rec.uts ?? '-'} / ${rec.uas ?? '-'}</div>
                        </div>
                        <div class="modal-meta-box">
                            <div class="mk-label">Nilai Bobot</div>
                            <div class="mk-val">${nilaiBobot.toFixed(2)}</div>
                        </div>
                    </div>

                    <div class="modal-form-grid">
                        <div class="form-field">
                            <label for="modal-nilai-angka">Nilai Angka (0 - 100)</label>
                            <input type="number" id="modal-nilai-angka" class="form-control" min="0" max="100" value="${Number(rec.nilai_angka) || 90}" oninput="syncLetterFromScore(this.value)">
                        </div>
                        <div class="form-field">
                            <label for="modal-nilai-huruf">Nilai Huruf</label>
                            <select id="modal-nilai-huruf" class="form-control">
                                ${['A', 'B', 'C', 'D', 'E'].map(g =>
                                    `<option value="${g}" ${rec.nilai_huruf === g ? 'selected' : ''}>${g} (Bobot ${GRADE_WEIGHT[g].toFixed(2)})</option>`
                                ).join('')}
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="modal-grade-note" style="display:block; font-size:12px; font-weight:700; color:#0f172a; margin-bottom:6px;">Catatan Evaluasi Dosen</label>
                        <textarea id="modal-grade-note" class="modal-note-input" placeholder="Tambahkan catatan penilaian mata kuliah...">${esc(rec.catatan_dosen || '')}</textarea>
                    </div>
                `;

                document.getElementById('grade-modal').classList.add('open');
            };

            window.syncLetterFromScore = function (val) {
                const selectEl = document.getElementById('modal-nilai-huruf');
                if (selectEl) {
                    selectEl.value = letterFromScore(val);
                }
            };

            window.saveGradeFromModal = async function () {
                const id = state.modalCourseId;
                if (!id) return;
                const score = document.getElementById('modal-nilai-angka')?.value ?? 90;
                const letter = document.getElementById('modal-nilai-huruf')?.value ?? 'A';
                const note = document.getElementById('modal-grade-note')?.value ?? '';
                await changeCourseGrade(id, letter, score, note);
                closeGradeModal();
            };

            window.closeGradeModal = function () {
                document.getElementById('grade-modal').classList.remove('open');
                state.modalCourseId = null;
            };

            document.getElementById('grade-modal').addEventListener('click', function (e) {
                if (e.target === this) closeGradeModal();
            });

            searchInputEl.addEventListener('input', function () {
                state.search = this.value;
                searchClearBtn.classList.toggle('visible', this.value.length > 0);
                renderAll();
            });

            searchClearBtn.addEventListener('click', function () {
                searchInputEl.value = '';
                state.search = '';
                searchClearBtn.classList.remove('visible');
                renderAll();
            });

            notifBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                notifPopover.classList.toggle('open');
            });

            document.addEventListener('click', function (e) {
                if (!notifPopover.contains(e.target) && !notifBtn.contains(e.target)) {
                    notifPopover.classList.remove('open');
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeGradeModal();
                    notifPopover.classList.remove('open');
                }
            });

            window.showToast = function (msg, type = '') {
                const container = document.getElementById('toast-container');
                const toast = document.createElement('div');
                toast.className = 'toast' + (type ? ' ' + type : '');
                toast.textContent = msg;
                container.appendChild(toast);
                setTimeout(() => toast.remove(), 3400);
            };

            window.notifyMenu = function (menuName) {
                showToast(`Menu "${menuName}" siap diakses pada modul berikutnya.`, 'info');
            };

            window.toggleMobileSidebar = function (open) {
                document.getElementById('app-sidebar').classList.toggle('open', open);
                document.getElementById('sidebar-overlay').classList.toggle('open', open);
            };

            window.handleLogout = function () {
                if (confirm('Apakah Anda yakin ingin keluar dari sistem SI-AKAD?')) {
                    fetch('/api/logout', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN }
                    }).finally(() => {
                        window.location.href = '/login';
                    });
                }
            };

            renderAll();
        })();
    </script>
</body>
</html>
