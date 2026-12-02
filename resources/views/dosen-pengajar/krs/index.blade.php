@php
    $payload = $initialKrsPayload ?? [
        'profile' => [
            'name' => 'Dosen Pengajar',
            'npm' => '11523000',
            'prodi' => 'S1 Sistem Informasi',
            'role' => 'Mahasiswa',
        ],
        'cohort_baseline' => [],
        'items' => [],
    ];
    $profile = $payload['profile'] ?? [];
    $displayName = !empty($profile['name']) ? $profile['name'] : 'Dosen Pengajar';
    $displayNpm = !empty($profile['npm']) ? $profile['npm'] : '11523000';
    $displayProdi = !empty($profile['prodi']) ? $profile['prodi'] : 'S1 Sistem Informasi';
    $badgeRole = !empty($profile['role']) ? $profile['role'] : 'Mahasiswa';
    $badgeInitial = strtoupper(substr(trim($badgeRole), 0, 1)) ?: 'M';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>KRS - SI-AKAD | Institut Informatika &amp; Komputer</title>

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
            --sidebar-bg-dark: #744210;
            --sidebar-hover: rgba(255, 255, 255, 0.11);
            --sidebar-active: rgba(255, 255, 255, 0.22);
            --sidebar-text: #fef3c7;
            --avatar-blue: #60a5fa;
            --bg-page: #f8fafc;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --border-soft: #f1f5f9;
            --text-dark: #0f172a;
            --text-mid: #334155;
            --text-muted: #64748b;
            --teal: #14b8a6;
            --blue: #2563eb;
            --green-bg: #dcfce7;
            --green-text: #15803d;
            --green-border: #86efac;
            --amber-bg: #fef3c7;
            --amber-text: #b45309;
            --amber-border: #fde68a;
            --red-bg: #fee2e2;
            --red-text: #b91c1c;
            --red-border: #fecaca;
            --action-coral: #ef5a3c;
            --action-coral-hover: #dc2626;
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

        .brand-text-col {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0.4px;
            color: #ffffff;
            line-height: 1.15;
        }

        .brand-sub1 {
            font-size: 10px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.92);
            line-height: 1.3;
        }

        .brand-sub2 {
            font-size: 8.8px;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.72);
            line-height: 1.2;
        }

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

        .nav-item:hover {
            background-color: var(--sidebar-hover);
            color: #ffffff;
        }

        .nav-item.active {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.24) 0%, rgba(255, 255, 255, 0.14) 100%);
            color: #ffffff;
            font-weight: 700;
            border-color: rgba(255, 255, 255, 0.22);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .nav-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            opacity: 0.92;
        }

        .sidebar-footer {
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }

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

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.22);
            color: #ffffff;
        }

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

        /* ===== TOP HEADER / NAVBAR ===== */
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

        .welcome-subtitle {
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-mid);
            line-height: 1.25;
        }

        .page-title-main {
            font-size: 21px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.3px;
            line-height: 1.18;
        }

        .page-meta-sub {
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-muted);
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

        .header-search {
            position: relative;
            width: 280px;
        }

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

        .search-clear-btn.visible {
            display: block;
        }

        .notif-wrap {
            position: relative;
        }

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
            transition: background-color 0.15s ease;
        }

        .notif-btn:hover {
            background: #f1f5f9;
        }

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
            width: 300px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.12);
            padding: 12px;
            display: none;
            z-index: 80;
        }

        .notif-popover.open {
            display: block;
        }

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
            cursor: pointer;
        }

        .notif-item:hover {
            background: #f8fafc;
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

        .header-user-name {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-dark);
        }

        /* ===== PAGE CONTENT ===== */
        .page-content {
            padding: 18px 28px 36px;
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }

        .section-breadcrumb {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-mid);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .filter-active-pill {
            display: none;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 9999px;
        }

        .filter-active-pill.visible {
            display: inline-flex;
        }

        /* ===== 4 STAT CARDS ===== */
        .stat-cards-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--card-bg);
            border-radius: 14px;
            padding: 16px 18px;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.06);
        }

        .stat-icon-box {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon-box.blue {
            background-color: #dbeafe;
            color: #2563eb;
        }

        .stat-icon-box.green {
            background-color: #dcfce7;
            color: #16a34a;
        }

        .stat-icon-box.amber {
            background-color: #fef3c7;
            color: #d97706;
        }

        .stat-icon-box.cyan {
            background-color: #cffafe;
            color: #0891b2;
        }

        .stat-info {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-mid);
            margin-bottom: 3px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }

        .stat-sub {
            font-size: 11.5px;
            font-weight: 500;
            color: var(--text-muted);
            margin-top: 3px;
        }

        /* ===== MAIN WORKSPACE 2-COLUMN GRID ===== */
        .workspace-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 295px;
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

        /* ===== TABLE CARD ===== */
        .table-card-head {
            padding: 18px 20px 14px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            border-bottom: 1px solid var(--border-soft);
        }

        .table-card-title {
            font-size: 19px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.25px;
            line-height: 1.25;
        }

        .table-card-subtitle {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .filters-row {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .filter-group label {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .filter-select {
            height: 36px;
            padding: 0 30px 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background-color: #ffffff;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-dark);
            cursor: pointer;
            outline: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            transition: border-color 0.15s ease;
        }

        .filter-select:focus {
            border-color: #64748b;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .krs-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 780px;
        }

        .krs-table thead th {
            background-color: #f8fafc;
            color: var(--text-dark);
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 11px 12px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .krs-table tbody tr {
            border-bottom: 1px solid var(--border-soft);
            transition: background-color 0.15s ease;
            cursor: pointer;
        }

        .krs-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .krs-table tbody tr.selected-row {
            background-color: #f0fdfa;
        }

        .krs-table tbody tr.selected-row td:first-child {
            box-shadow: inset 3px 0 0 var(--teal);
        }

        .krs-table tbody td {
            padding: 12px 12px;
            font-size: 12.5px;
            color: var(--text-mid);
            vertical-align: middle;
        }

        .td-no {
            font-weight: 600;
            color: var(--text-muted);
            width: 40px;
        }

        .td-nama {
            font-weight: 700;
            color: var(--text-dark);
            white-space: nowrap;
        }

        .td-npm {
            font-variant-numeric: tabular-nums;
            color: var(--text-mid);
            white-space: nowrap;
        }

        .td-prodi,
        .td-semester {
            white-space: nowrap;
        }

        .td-num {
            font-weight: 700;
            color: var(--text-dark);
            font-variant-numeric: tabular-nums;
            text-align: center;
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 7px;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .status-badge.disetujui {
            background-color: var(--green-bg);
            color: var(--green-text);
            border-color: var(--green-border);
        }

        .status-badge.menunggu {
            background-color: var(--amber-bg);
            color: var(--amber-text);
            border-color: var(--amber-border);
        }

        .status-badge.ditolak {
            background-color: var(--red-bg);
            color: var(--red-text);
            border-color: var(--red-border);
        }

        /* Action Buttons */
        .aksi-group {
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .btn-aksi {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            height: 28px;
            padding: 0 9px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }

        .btn-approve {
            background-color: #16a34a;
            color: #ffffff;
        }

        .btn-approve:hover:not(:disabled) {
            background-color: #15803d;
        }

        .btn-approve:disabled {
            background-color: #dcfce7;
            color: #15803d;
            border-color: #bbf7d0;
            cursor: default;
            opacity: 0.78;
        }

        .btn-reject {
            background-color: var(--action-coral);
            color: #ffffff;
        }

        .btn-reject:hover:not(:disabled) {
            background-color: var(--action-coral-hover);
        }

        .btn-reject:disabled {
            background-color: #fee2e2;
            color: #b91c1c;
            border-color: #fecaca;
            cursor: default;
            opacity: 0.78;
        }

        .btn-detail {
            background-color: #ffffff;
            color: var(--text-dark);
            border-color: #cbd5e1;
            border-radius: 9999px;
            padding: 0 11px;
        }

        .btn-detail:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
        }

        .table-footer {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 12px;
            color: var(--text-muted);
            background: #ffffff;
        }

        .btn-reset-filter {
            background: #f1f5f9;
            border: 1px solid var(--border);
            color: var(--text-dark);
            font-family: inherit;
            font-size: 11.5px;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 7px;
            cursor: pointer;
        }

        .btn-reset-filter:hover {
            background: #e2e8f0;
        }

        .empty-table-cell {
            text-align: center;
            padding: 36px 16px !important;
            color: var(--text-muted);
        }

        /* ===== RIGHT SIDE PANEL (DONUT SUMMARY) ===== */
        .side-summary-card {
            padding: 18px;
        }

        .side-card-header {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-bottom: 12px;
        }

        .side-card-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.3;
        }

        .selected-student-chip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 7px 11px;
            border-radius: 9px;
            background: #f8fafc;
            border: 1px solid var(--border);
            margin-bottom: 14px;
            font-size: 11.5px;
        }

        .selected-student-chip .ss-name {
            font-weight: 700;
            color: var(--text-dark);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .selected-student-chip .ss-npm {
            color: var(--text-muted);
            font-variant-numeric: tabular-nums;
            flex-shrink: 0;
        }

        .donut-wrap {
            position: relative;
            width: 168px;
            height: 168px;
            margin: 6px auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .donut-svg {
            width: 168px;
            height: 168px;
            transform: rotate(-90deg);
        }

        .donut-center {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            pointer-events: none;
        }

        .donut-center-value {
            font-size: 20px;
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.15;
        }

        .donut-center-sub {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-mid);
            margin-top: 2px;
        }

        .legend-list {
            display: flex;
            flex-direction: column;
            gap: 9px;
            margin-bottom: 16px;
        }

        .legend-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12.5px;
            color: var(--text-mid);
        }

        .legend-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .legend-dot.teal { background-color: var(--teal); }
        .legend-dot.blue { background-color: var(--blue); }
        .legend-dot.gray { background-color: #cbd5e1; }

        .legend-val {
            font-weight: 800;
            color: var(--text-dark);
            font-variant-numeric: tabular-nums;
        }

        .side-status-banner {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .side-status-banner.disetujui {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
        }

        .side-status-banner.menunggu {
            background-color: #fffbeb;
            border-color: #fde68a;
            color: #b45309;
        }

        .side-status-banner.ditolak {
            background-color: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        /* ===== MODAL DETAIL ===== */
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

        .modal-backdrop.open {
            display: flex;
        }

        .modal-dialog {
            background: #ffffff;
            width: 100%;
            max-width: 720px;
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

        .modal-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-dark);
        }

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

        .modal-close-btn:hover {
            background: #f1f5f9;
        }

        .modal-body {
            padding: 20px 22px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .modal-student-hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding: 14px 16px;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .modal-student-id {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .modal-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #885016;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
            flex-shrink: 0;
        }

        .modal-meta-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
        }

        .modal-meta-box {
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #ffffff;
        }

        .modal-meta-box .mk-label {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .modal-meta-box .mk-val {
            font-size: 15px;
            font-weight: 800;
            color: var(--text-dark);
            margin-top: 2px;
        }

        .modal-courses-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
        }

        .modal-courses-table th {
            background: #f8fafc;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-dark);
            padding: 9px 10px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .modal-courses-table td {
            font-size: 12px;
            color: var(--text-mid);
            padding: 9px 10px;
            border-bottom: 1px solid var(--border-soft);
        }

        .modal-note-box {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 12.5px;
            color: #78350f;
            line-height: 1.5;
        }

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

        .modal-note-input:focus {
            border-color: #885016;
        }

        .modal-foot {
            padding: 14px 22px;
            border-top: 1px solid var(--border);
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-modal {
            height: 36px;
            padding: 0 14px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }

        .btn-modal-outline {
            background: #ffffff;
            border-color: #cbd5e1;
            color: var(--text-dark);
        }

        .btn-modal-outline:hover {
            background: #f1f5f9;
        }

        .btn-modal-amber {
            background: #fef3c7;
            border-color: #fde68a;
            color: #b45309;
        }

        .btn-modal-amber:hover {
            background: #fde68a;
        }

        .btn-modal-reject {
            background: var(--action-coral);
            color: #ffffff;
        }

        .btn-modal-reject:hover {
            background: var(--action-coral-hover);
        }

        .btn-modal-approve {
            background: #16a34a;
            color: #ffffff;
        }

        .btn-modal-approve:hover {
            background: #15803d;
        }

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
            max-width: 350px;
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
        @media (max-width: 1180px) {
            .workspace-grid {
                grid-template-columns: 1fr;
            }
            .side-summary-card {
                display: grid;
                grid-template-columns: auto 1fr;
                gap: 16px 24px;
                align-items: center;
            }
            .side-summary-left {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 1024px) {
            .stat-cards-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .header-search {
                width: 210px;
            }
        }

        @media (max-width: 860px) {
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .sidebar-overlay.open {
                display: block;
            }
            .mobile-menu-btn {
                display: inline-flex;
            }
            .top-header-bar {
                padding: 12px 16px;
                flex-wrap: wrap;
            }
            .header-right-group {
                width: 100%;
                justify-content: flex-end;
            }
            .header-search {
                flex: 1;
                width: auto;
            }
            .page-content {
                padding: 16px;
            }
        }

        @media (max-width: 600px) {
            .stat-cards-grid {
                grid-template-columns: 1fr;
            }
            .side-summary-card {
                display: block;
            }
            .modal-meta-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .header-user-name {
                display: none;
            }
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
                <a href="{{ route('dosen-pengajar.krs') }}" class="nav-item active" aria-current="page">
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
                <a href="{{ route('dosen-pengajar.nilai') }}" class="nav-item">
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
                    <span class="welcome-subtitle">Selamat Datang,</span>
                    <h1 class="page-title-main">{{ $displayName }}</h1>
                    <div class="page-meta-sub">{{ $displayProdi }} &nbsp;|&nbsp; NPM {{ $displayNpm }}</div>
                </div>
            </div>

            <div class="header-right-group">
                <div class="header-search">
                    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" id="global-search-input" placeholder="Cari informasi" autocomplete="off">
                    <button type="button" class="search-clear-btn" id="search-clear-btn" aria-label="Hapus pencarian">&times;</button>
                </div>

                <div class="notif-wrap">
                    <button type="button" class="notif-btn" id="notif-toggle-btn" title="Notifikasi KRS">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <span class="notif-badge" id="notif-badge-count">12</span>
                    </button>

                    <div class="notif-popover" id="notif-popover">
                        <div class="notif-popover-title">
                            <span>Notifikasi KRS</span>
                            <span style="font-size:11px; color:#b45309;" id="notif-pending-tag">12 menunggu</span>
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
            <!-- SECTION LABEL -->
            <div class="section-breadcrumb">
                <span>KRS</span>
                <span class="filter-active-pill" id="filter-active-pill">Filter aktif</span>
            </div>

            <!-- 4 STAT CARDS -->
            <section class="stat-cards-grid" aria-label="Ringkasan Statistik KRS">
                <div class="stat-card">
                    <div class="stat-icon-box blue">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="4" width="16" height="16" rx="3"/>
                            <line x1="12" y1="8" x2="12" y2="16"/>
                            <line x1="8" y1="12" x2="16" y2="12"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Total KRS Diajukan</span>
                        <span class="stat-value" id="stat-total-krs">120</span>
                        <span class="stat-sub" id="stat-total-sub">dari 120 Mahasiswa</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon-box green">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">KRS Disetujui</span>
                        <span class="stat-value" id="stat-approved-krs">108</span>
                        <span class="stat-sub" id="stat-approved-sub">dari 120</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon-box amber">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <polyline points="12 7 12 12 15.5 14"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">KRS Menunggu</span>
                        <span class="stat-value" id="stat-pending-krs">12</span>
                        <span class="stat-sub" id="stat-pending-sub">perlu diperiksa</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon-box cyan">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="20" x2="18" y2="10"/>
                            <line x1="12" y1="20" x2="12" y2="4"/>
                            <line x1="6" y1="20" x2="6" y2="14"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Rata-rata SKS</span>
                        <span class="stat-value" id="stat-avg-sks">22 SKS</span>
                        <span class="stat-sub" id="stat-avg-sub">dari 24 SKS</span>
                    </div>
                </div>
            </section>

            <!-- MAIN WORKSPACE: TABLE + RIGHT DONUT PANEL -->
            <div class="workspace-grid">
                <!-- LEFT: TABLE CARD -->
                <section class="panel-card" aria-label="Daftar Pengajuan KRS Mahasiswa">
                    <div class="table-card-head">
                        <div>
                            <h2 class="table-card-title">Daftar Pengajuan KRS Mahasiswa</h2>
                            <p class="table-card-subtitle">Klik baris mahasiswa untuk melihat progres SKS pada panel kanan</p>
                        </div>

                        <div class="filters-row">
                            <div class="filter-group">
                                <label for="filter-semester">Filter Semester:</label>
                                <select id="filter-semester" class="filter-select">
                                    <option value="Semester Ganjil 2026/2027" selected>Semester Ganjil 2026/2027</option>
                                    <option value="Semester Genap 2025/2026">Semester Genap 2025/2026</option>
                                    <option value="all">Semua Semester</option>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label for="filter-status">Filter Status:</label>
                                <select id="filter-status" class="filter-select">
                                    <option value="all" selected>Semua Status</option>
                                    <option value="Disetujui">Disetujui</option>
                                    <option value="Menunggu">Menunggu</option>
                                    <option value="Ditolak">Ditolak</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="krs-table">
                            <thead>
                                <tr>
                                    <th style="width:44px;">No</th>
                                    <th>Nama</th>
                                    <th>NPM</th>
                                    <th>Prodi</th>
                                    <th>Semester</th>
                                    <th style="text-align:center;">SKS</th>
                                    <th style="text-align:center;">Matkul</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="krs-table-body">
                                <tr>
                                    <td colspan="9" class="empty-table-cell">Memuat data pengajuan KRS...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-footer">
                        <span id="table-count-info">Menampilkan 0 pengajuan KRS</span>
                        <button type="button" class="btn-reset-filter" id="btn-reset-filters" style="display:none;" onclick="resetAllFilters()">Reset Filter</button>
                    </div>
                </section>

                <!-- RIGHT: KRS PROGRESS DONUT PANEL -->
                <aside class="panel-card side-summary-card" aria-label="Ringkasan Progres SKS">
                    <div class="side-summary-left">
                        <div class="side-card-header">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" style="flex-shrink:0; margin-top:2px;">
                                <circle cx="12" cy="12" r="9" stroke="#e2e8f0" stroke-width="4"/>
                                <path d="M12 3a9 9 0 0 1 9 9" stroke="#ef5a3c" stroke-width="4" stroke-linecap="round"/>
                                <path d="M21 12a9 9 0 0 1-9 9" stroke="#64748b" stroke-width="4" stroke-linecap="round"/>
                            </svg>
                            <h3 class="side-card-title" id="side-panel-title">KRS Semester Ganjil 2026-2027</h3>
                        </div>

                        <div class="selected-student-chip" id="selected-student-chip">
                            <span class="ss-name" id="side-student-name">Ahmad Fauzi</span>
                            <span class="ss-npm" id="side-student-npm">11523001</span>
                        </div>
                    </div>

                    <div class="side-summary-body">
                        <div class="donut-wrap">
                            <svg class="donut-svg" viewBox="0 0 160 160" aria-hidden="true">
                                <!-- Track: SKS Maksimal -->
                                <circle cx="80" cy="80" r="60" fill="none" stroke="#e2e8f0" stroke-width="22"/>
                                <!-- Segmen 1: Teal -->
                                <circle id="donut-arc-teal" cx="80" cy="80" r="60" fill="none" stroke="#14b8a6" stroke-width="22" stroke-dasharray="0 377" stroke-dashoffset="0"/>
                                <!-- Segmen 2: Blue -->
                                <circle id="donut-arc-blue" cx="80" cy="80" r="60" fill="none" stroke="#2563eb" stroke-width="22" stroke-dasharray="0 377" stroke-dashoffset="0"/>
                            </svg>
                            <div class="donut-center">
                                <span class="donut-center-value" id="donut-sks-text">22 SKS</span>
                                <span class="donut-center-sub">Terpenuhi</span>
                            </div>
                        </div>

                        <div class="legend-list">
                            <div class="legend-row">
                                <span class="legend-left">
                                    <span class="legend-dot teal"></span>
                                    <span>Matkul Diambil</span>
                                </span>
                                <span class="legend-val" id="legend-matkul">7</span>
                            </div>
                            <div class="legend-row">
                                <span class="legend-left">
                                    <span class="legend-dot blue"></span>
                                    <span>SKS Terpenuhi</span>
                                </span>
                                <span class="legend-val" id="legend-sks-terpenuhi">22</span>
                            </div>
                            <div class="legend-row">
                                <span class="legend-left">
                                    <span class="legend-dot gray"></span>
                                    <span>SKS Maksimal</span>
                                </span>
                                <span class="legend-val" id="legend-sks-maksimal">22</span>
                            </div>
                        </div>

                        <div class="side-status-banner disetujui" id="side-status-banner">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="flex-shrink:0;">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="16" x2="12" y2="12"/>
                                <line x1="12" y1="8" x2="12.01" y2="8"/>
                            </svg>
                            <span id="side-status-text">KRS Sudah Disetujui</span>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <!-- DETAIL MODAL -->
    <div class="modal-backdrop" id="detail-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title-text">
        <div class="modal-dialog">
            <div class="modal-head">
                <h3 class="modal-title" id="modal-title-text">Rincian Pengajuan KRS Mahasiswa</h3>
                <button type="button" class="modal-close-btn" onclick="closeDetailModal()" aria-label="Tutup">&times;</button>
            </div>

            <div class="modal-body" id="detail-modal-body"></div>

            <div class="modal-foot" id="detail-modal-foot">
                <button type="button" class="btn-modal btn-modal-outline" onclick="closeDetailModal()">Tutup</button>
            </div>
        </div>
    </div>

    <!-- TOAST CONTAINER -->
    <div class="toast-container" id="toast-container" aria-live="polite"></div>

    <script>
        (function () {
            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const INITIAL_PAYLOAD = @json($payload);

            const state = {
                records: Array.isArray(INITIAL_PAYLOAD.items) ? INITIAL_PAYLOAD.items : [],
                cohortBaseline: INITIAL_PAYLOAD.cohort_baseline || {},
                semester: 'Semester Ganjil 2026/2027',
                status: 'all',
                search: '',
                selectedId: null,
                modalRecordId: null
            };

            if (state.records.length > 0) {
                const defaultRow = state.records.find(r => r.semester_label === state.semester) || state.records[0];
                state.selectedId = defaultRow.id;
            }

            // DOM refs
            const tbodyEl = document.getElementById('krs-table-body');
            const filterSemesterEl = document.getElementById('filter-semester');
            const filterStatusEl = document.getElementById('filter-status');
            const searchInputEl = document.getElementById('global-search-input');
            const searchClearBtn = document.getElementById('search-clear-btn');
            const resetBtnEl = document.getElementById('btn-reset-filters');
            const filterActivePill = document.getElementById('filter-active-pill');
            const countInfoEl = document.getElementById('table-count-info');

            const notifBtn = document.getElementById('notif-toggle-btn');
            const notifPopover = document.getElementById('notif-popover');

            function esc(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function statusKey(status) {
                const s = String(status || '').toLowerCase();
                if (s === 'disetujui') return 'disetujui';
                if (s === 'ditolak') return 'ditolak';
                return 'menunggu';
            }

            function renderStatusIcon(key) {
                if (key === 'disetujui') {
                    return '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><polyline points="20 6 9 17 4 12"/></svg>';
                }
                if (key === 'ditolak') {
                    return '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
                }
                return '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>';
            }

            function getFilteredRecords() {
                const q = state.search.trim().toLowerCase();
                return state.records.filter(r => {
                    if (state.semester !== 'all' && r.semester_label !== state.semester) {
                        return false;
                    }
                    if (state.status !== 'all' && String(r.status).toLowerCase() !== state.status.toLowerCase()) {
                        return false;
                    }
                    if (q) {
                        const inBasic = [r.nama, r.npm, r.prodi, r.semester, r.status]
                            .some(v => String(v || '').toLowerCase().includes(q));
                        const inCourse = Array.isArray(r.courses) && r.courses.some(c =>
                            String(c.nama || '').toLowerCase().includes(q) ||
                            String(c.kode || '').toLowerCase().includes(q)
                        );
                        if (!inBasic && !inCourse) return false;
                    }
                    return true;
                });
            }

            function isCustomFilterApplied() {
                return state.status !== 'all' || state.search.trim() !== '' || state.semester !== 'Semester Ganjil 2026/2027';
            }

            function updateStats(filtered) {
                const customFiltered = state.status !== 'all' || state.search.trim() !== '';
                const baseline = state.cohortBaseline[state.semester];

                if (!customFiltered && baseline && baseline.extra_total > 0) {
                    const semRecords = state.records.filter(r => r.semester_label === state.semester);
                    const rowApproved = semRecords.filter(r => statusKey(r.status) === 'disetujui').length;
                    const rowPending = semRecords.filter(r => statusKey(r.status) === 'menunggu').length;
                    const rowSksSum = semRecords.reduce((acc, r) => acc + (Number(r.sks) || 0), 0);

                    const total = baseline.extra_total + semRecords.length;
                    const approved = baseline.extra_approved + rowApproved;
                    const pending = baseline.extra_pending + rowPending;
                    const avgSks = total > 0 ? Math.round((baseline.extra_sks_sum + rowSksSum) / total) : 0;

                    document.getElementById('stat-total-krs').textContent = total;
                    document.getElementById('stat-total-sub').textContent = `dari ${total} Mahasiswa`;
                    document.getElementById('stat-approved-krs').textContent = approved;
                    document.getElementById('stat-approved-sub').textContent = `dari ${total}`;
                    document.getElementById('stat-pending-krs').textContent = pending;
                    document.getElementById('stat-pending-sub').textContent = pending > 0 ? 'perlu diperiksa' : 'semua selesai';
                    document.getElementById('stat-avg-sks').textContent = `${avgSks} SKS`;
                    document.getElementById('stat-avg-sub').textContent = 'dari 24 SKS';

                    document.getElementById('notif-badge-count').textContent = pending;
                    document.getElementById('notif-pending-tag').textContent = `${pending} menunggu`;
                    return;
                }

                // Saat filter status/pencarian/semester lain aktif, tampilkan metrik dari hasil filter
                const total = filtered.length;
                const approved = filtered.filter(r => statusKey(r.status) === 'disetujui').length;
                const pending = filtered.filter(r => statusKey(r.status) === 'menunggu').length;
                const sksSum = filtered.reduce((acc, r) => acc + (Number(r.sks) || 0), 0);
                const avgSks = total > 0 ? Math.round(sksSum / total) : 0;

                document.getElementById('stat-total-krs').textContent = total;
                document.getElementById('stat-total-sub').textContent = customFiltered ? 'hasil filter aktif' : 'pengajuan pada semester ini';
                document.getElementById('stat-approved-krs').textContent = approved;
                document.getElementById('stat-approved-sub').textContent = `dari ${total} hasil`;
                document.getElementById('stat-pending-krs').textContent = pending;
                document.getElementById('stat-pending-sub').textContent = pending > 0 ? 'perlu diperiksa' : 'tidak ada menunggu';
                document.getElementById('stat-avg-sks').textContent = `${avgSks} SKS`;
                document.getElementById('stat-avg-sub').textContent = 'dari 24 SKS';

                const allPending = state.records.filter(r => statusKey(r.status) === 'menunggu').length;
                document.getElementById('notif-badge-count').textContent = allPending;
                document.getElementById('notif-pending-tag').textContent = `${allPending} menunggu`;
            }

            function renderTable(filtered) {
                const filterApplied = isCustomFilterApplied();
                resetBtnEl.style.display = filterApplied ? 'inline-block' : 'none';
                filterActivePill.classList.toggle('visible', filterApplied);

                if (filtered.length === 0) {
                    tbodyEl.innerHTML = `
                        <tr>
                            <td colspan="9" class="empty-table-cell">
                                Tidak ada data pengajuan KRS yang sesuai dengan filter saat ini.
                            </td>
                        </tr>`;
                    countInfoEl.textContent = 'Menampilkan 0 pengajuan KRS';
                    return;
                }

                // Pastikan selectedId masih berada di hasil filter agar donut panel sinkron
                if (!filtered.some(r => r.id === state.selectedId)) {
                    state.selectedId = filtered[0].id;
                }

                tbodyEl.innerHTML = filtered.map((r, idx) => {
                    const key = statusKey(r.status);
                    const isSelected = r.id === state.selectedId;
                    const matkulTotal = r.matkul_count || (Array.isArray(r.courses) ? r.courses.length : 0);

                    return `
                        <tr class="${isSelected ? 'selected-row' : ''}" data-row-id="${r.id}">
                            <td class="td-no">${idx + 1}</td>
                            <td class="td-nama">${esc(r.nama)}</td>
                            <td class="td-npm">${esc(r.npm)}</td>
                            <td class="td-prodi">${esc(r.prodi)}</td>
                            <td class="td-semester">${esc(r.semester)}</td>
                            <td class="td-num">${Number(r.sks) || 0}</td>
                            <td class="td-num">${matkulTotal}</td>
                            <td>
                                <span class="status-badge ${key}">
                                    ${renderStatusIcon(key)}
                                    <span>${esc(r.status)}</span>
                                </span>
                            </td>
                            <td>
                                <div class="aksi-group">
                                    <button type="button"
                                        class="btn-aksi btn-approve"
                                        ${key === 'disetujui' ? 'disabled' : ''}
                                        onclick="event.stopPropagation(); updateKrsStatus(${r.id}, 'Disetujui')"
                                        title="Setujui KRS">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8"><polyline points="20 6 9 17 4 12"/></svg>
                                        <span>Setujui</span>
                                    </button>
                                    <button type="button"
                                        class="btn-aksi btn-reject"
                                        ${key === 'ditolak' ? 'disabled' : ''}
                                        onclick="event.stopPropagation(); updateKrsStatus(${r.id}, 'Ditolak')"
                                        title="Tolak KRS">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                        <span>Tolak</span>
                                    </button>
                                    <button type="button"
                                        class="btn-aksi btn-detail"
                                        onclick="event.stopPropagation(); openDetailModal(${r.id})"
                                        title="Lihat detail mata kuliah">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <span>Detail</span>
                                    </button>
                                </div>
                            </td>
                        </tr>`;
                }).join('');

                countInfoEl.textContent = `Menampilkan ${filtered.length} pengajuan KRS`;
            }

            function renderSidePanel(filtered) {
                const titleEl = document.getElementById('side-panel-title');
                const nameEl = document.getElementById('side-student-name');
                const npmEl = document.getElementById('side-student-npm');
                const sksCenterEl = document.getElementById('donut-sks-text');
                const legendMatkulEl = document.getElementById('legend-matkul');
                const legendTerpenuhiEl = document.getElementById('legend-sks-terpenuhi');
                const legendMaksEl = document.getElementById('legend-sks-maksimal');
                const bannerEl = document.getElementById('side-status-banner');
                const bannerTextEl = document.getElementById('side-status-text');
                const arcTeal = document.getElementById('donut-arc-teal');
                const arcBlue = document.getElementById('donut-arc-blue');

                const circumference = 2 * Math.PI * 60; // ~376.99

                const selected = filtered.find(r => r.id === state.selectedId) || filtered[0] || null;
                if (!selected) {
                    titleEl.textContent = state.semester === 'all'
                        ? 'KRS Semua Semester'
                        : `KRS ${state.semester.replace('/', '-')}`;
                    nameEl.textContent = 'Tidak ada data terpilih';
                    npmEl.textContent = '-';
                    sksCenterEl.textContent = '0 SKS';
                    legendMatkulEl.textContent = '0';
                    legendTerpenuhiEl.textContent = '0';
                    legendMaksEl.textContent = '24';
                    arcTeal.setAttribute('stroke-dasharray', `0 ${circumference}`);
                    arcBlue.setAttribute('stroke-dasharray', `0 ${circumference}`);
                    bannerEl.className = 'side-status-banner menunggu';
                    bannerTextEl.textContent = 'Tidak ada pengajuan KRS';
                    return;
                }

                const semDisplay = (selected.semester || 'Ganjil 2026/2027').replace('/', '-');
                titleEl.textContent = `KRS Semester ${semDisplay}`;
                nameEl.textContent = selected.nama;
                npmEl.textContent = selected.npm;

                const sks = Number(selected.sks) || 0;
                const sksMax = Number(selected.sks_maksimal) || 24;
                const matkul = selected.matkul_count || (Array.isArray(selected.courses) ? selected.courses.length : 0);

                sksCenterEl.textContent = `${sks} SKS`;
                legendMatkulEl.textContent = matkul;
                legendTerpenuhiEl.textContent = sks;
                legendMaksEl.textContent = sksMax;

                const ratio = Math.min(1, Math.max(0, sksMax > 0 ? sks / sksMax : 0));
                const totalArc = ratio * circumference;
                const tealLen = totalArc * 0.65;
                const blueLen = totalArc * 0.35;

                arcTeal.setAttribute('stroke-dasharray', `${tealLen.toFixed(2)} ${circumference.toFixed(2)}`);
                arcTeal.setAttribute('stroke-dashoffset', '0');

                arcBlue.setAttribute('stroke-dasharray', `${blueLen.toFixed(2)} ${circumference.toFixed(2)}`);
                arcBlue.setAttribute('stroke-dashoffset', (-tealLen).toFixed(2));

                const key = statusKey(selected.status);
                bannerEl.className = `side-status-banner ${key}`;
                if (key === 'disetujui') {
                    bannerTextEl.textContent = 'KRS Sudah Disetujui';
                } else if (key === 'ditolak') {
                    bannerTextEl.textContent = 'KRS Ditolak';
                } else {
                    bannerTextEl.textContent = 'Menunggu Persetujuan';
                }
            }

            function renderNotifications() {
                const listEl = document.getElementById('notif-list');
                const pendingRows = state.records.filter(r => statusKey(r.status) === 'menunggu');

                if (pendingRows.length === 0) {
                    listEl.innerHTML = '<div class="notif-item" style="cursor:default;">Semua pengajuan KRS telah diperiksa.</div>';
                    return;
                }

                listEl.innerHTML = pendingRows.map(r => `
                    <div class="notif-item" onclick="selectAndInspect(${r.id})">
                        <strong>${esc(r.nama)}</strong> (${esc(r.npm)}) mengajukan <strong>${r.sks} SKS</strong> &bull; Menunggu pemeriksaan
                    </div>
                `).join('');
            }

            function renderAll() {
                const filtered = getFilteredRecords();
                updateStats(filtered);
                renderTable(filtered);
                renderSidePanel(filtered);
                renderNotifications();
            }

            // Pilih baris saat diklik
            tbodyEl.addEventListener('click', function (e) {
                const row = e.target.closest('tr[data-row-id]');
                if (!row) return;
                const id = Number(row.getAttribute('data-row-id'));
                if (!Number.isNaN(id)) {
                    state.selectedId = id;
                    renderAll();
                }
            });

            // Filter & Search events
            filterSemesterEl.addEventListener('change', function () {
                state.semester = this.value;
                renderAll();
            });

            filterStatusEl.addEventListener('change', function () {
                state.status = this.value;
                renderAll();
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
                    closeDetailModal();
                    notifPopover.classList.remove('open');
                }
            });

            window.selectAndInspect = function (id) {
                notifPopover.classList.remove('open');
                state.selectedId = id;
                renderAll();
                openDetailModal(id);
            };

            window.resetAllFilters = function () {
                state.semester = 'Semester Ganjil 2026/2027';
                state.status = 'all';
                state.search = '';
                filterSemesterEl.value = state.semester;
                filterStatusEl.value = 'all';
                searchInputEl.value = '';
                searchClearBtn.classList.remove('visible');
                renderAll();
            };

            window.updateKrsStatus = async function (id, newStatus, customNote = null) {
                const rec = state.records.find(r => r.id === id);
                if (!rec) return;

                const prevStatus = rec.status;
                rec.status = newStatus;
                if (customNote !== null) {
                    rec.catatan_dosen = customNote;
                }
                state.selectedId = id;
                renderAll();

                const targetId = rec.db_id || rec.npm || rec.id;
                try {
                    const res = await fetch(`/api/dosen-pengajar/krs/${encodeURIComponent(targetId)}/status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        body: JSON.stringify({
                            status: newStatus,
                            catatan_dosen: rec.catatan_dosen || ''
                        })
                    });

                    if (!res.ok) {
                        throw new Error('Gagal menyimpan status ke server.');
                    }

                    const toastType = newStatus === 'Disetujui' ? 'success' : (newStatus === 'Ditolak' ? 'error' : 'info');
                    showToast(`KRS ${rec.nama} (${rec.npm}) diubah menjadi ${newStatus}.`, toastType);
                } catch (err) {
                    // Rollback bila endpoint menolak secara eksplisit
                    rec.status = prevStatus;
                    renderAll();
                    showToast('Gagal memperbarui status KRS. Silakan coba lagi.', 'error');
                }
            };

            window.openDetailModal = function (id) {
                const rec = state.records.find(r => r.id === id);
                if (!rec) return;

                state.selectedId = id;
                state.modalRecordId = id;
                renderAll();

                const key = statusKey(rec.status);
                const initials = rec.nama.split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();
                const courses = Array.isArray(rec.courses) ? rec.courses : [];
                const matkulCount = rec.matkul_count || courses.length;

                document.getElementById('modal-title-text').textContent = `Detail KRS - ${rec.nama}`;
                document.getElementById('detail-modal-body').innerHTML = `
                    <div class="modal-student-hero">
                        <div class="modal-student-id">
                            <div class="modal-avatar">${esc(initials)}</div>
                            <div>
                                <div style="font-size:15px; font-weight:800; color:#0f172a;">${esc(rec.nama)}</div>
                                <div style="font-size:12px; color:#64748b;">NPM ${esc(rec.npm)} &bull; ${esc(rec.prodi)} &bull; ${esc(rec.semester)}</div>
                            </div>
                        </div>
                        <span class="status-badge ${key}">
                            ${renderStatusIcon(key)}
                            <span>${esc(rec.status)}</span>
                        </span>
                    </div>

                    <div class="modal-meta-grid">
                        <div class="modal-meta-box">
                            <div class="mk-label">Matkul Diambil</div>
                            <div class="mk-val">${matkulCount} Matkul</div>
                        </div>
                        <div class="modal-meta-box">
                            <div class="mk-label">Total SKS</div>
                            <div class="mk-val">${rec.sks} SKS</div>
                        </div>
                        <div class="modal-meta-box">
                            <div class="mk-label">SKS Maksimal</div>
                            <div class="mk-val">${rec.sks_maksimal || 24} SKS</div>
                        </div>
                        <div class="modal-meta-box">
                            <div class="mk-label">IPK Terakhir</div>
                            <div class="mk-val">${esc(rec.ipk || '3.75')}</div>
                        </div>
                    </div>

                    <div>
                        <div style="font-size:13px; font-weight:700; color:#0f172a; margin-bottom:8px;">Daftar Mata Kuliah Diajukan</div>
                        <div style="overflow-x:auto;">
                            <table class="modal-courses-table">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Mata Kuliah</th>
                                        <th style="text-align:center;">SKS</th>
                                        <th>Kelas</th>
                                        <th>Jadwal</th>
                                        <th>Dosen Pengampu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${courses.length > 0 ? courses.map(c => `
                                        <tr>
                                            <td style="font-weight:700; color:#0f172a;">${esc(c.kode)}</td>
                                            <td style="font-weight:600; color:#0f172a;">${esc(c.nama)}</td>
                                            <td style="text-align:center; font-weight:700;">${Number(c.sks) || 0}</td>
                                            <td>${esc(c.kelas)}</td>
                                            <td>${esc(c.jadwal)}</td>
                                            <td>${esc(c.dosen)}</td>
                                        </tr>
                                    `).join('') : '<tr><td colspan="6" style="text-align:center;">Belum ada rincian mata kuliah.</td></tr>'}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="modal-note-box">
                        <strong>Catatan Mahasiswa:</strong> ${esc(rec.catatan_mahasiswa || 'Tidak ada catatan.')}
                    </div>

                    <div>
                        <label for="modal-dosen-note" style="display:block; font-size:12px; font-weight:700; color:#0f172a; margin-bottom:6px;">Catatan Dosen Pengajar (Opsional)</label>
                        <textarea id="modal-dosen-note" class="modal-note-input" placeholder="Tambahkan catatan persetujuan atau revisi untuk mahasiswa...">${esc(rec.catatan_dosen || '')}</textarea>
                    </div>
                `;

                document.getElementById('detail-modal-foot').innerHTML = `
                    <button type="button" class="btn-modal btn-modal-outline" onclick="closeDetailModal()">Tutup</button>
                    ${key !== 'menunggu' ? `<button type="button" class="btn-modal btn-modal-amber" onclick="submitModalDecision('Menunggu')">Set Menunggu</button>` : ''}
                    <button type="button" class="btn-modal btn-modal-reject" onclick="submitModalDecision('Ditolak')">Tolak KRS</button>
                    <button type="button" class="btn-modal btn-modal-approve" onclick="submitModalDecision('Disetujui')">Setujui KRS</button>
                `;

                document.getElementById('detail-modal').classList.add('open');
            };

            window.submitModalDecision = async function (status) {
                const id = state.modalRecordId;
                if (!id) return;
                const note = document.getElementById('modal-dosen-note')?.value ?? '';
                await updateKrsStatus(id, status, note);
                closeDetailModal();
            };

            window.closeDetailModal = function () {
                document.getElementById('detail-modal').classList.remove('open');
                state.modalRecordId = null;
            };

            document.getElementById('detail-modal').addEventListener('click', function (e) {
                if (e.target === this) closeDetailModal();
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

            // Render awal langsung dari payload server tanpa delay
            renderAll();
        })();
    </script>
</body>
</html>
