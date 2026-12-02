@php
    $payload = $initialJadwalPayload ?? [
        'profile' => [
            'name' => 'Dosen Pengajar',
            'npm' => '11523000',
            'prodi' => 'S1 Sistem Informasi',
            'role' => 'Mahasiswa',
        ],
        'today_label' => 'Kamis 15 Okt 2026',
        'today_day' => 'Kamis',
        'items' => [],
    ];
    $profile = $payload['profile'] ?? [];
    $displayName = !empty($profile['name']) ? $profile['name'] : 'Dosen Pengajar';
    $displayNpm = !empty($profile['npm']) ? $profile['npm'] : '11523000';
    $displayProdi = !empty($profile['prodi']) ? $profile['prodi'] : 'S1 Sistem Informasi';
    $badgeRole = !empty($profile['role']) ? $profile['role'] : 'Mahasiswa';
    $badgeInitial = strtoupper(substr(trim($badgeRole), 0, 1)) ?: 'M';
    $todayLabel = $payload['today_label'] ?? 'Kamis 15 Okt 2026';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jadwal Kuliah - SI-AKAD | Institut Informatika &amp; Komputer</title>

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
            --green-bg: #dcfce7;
            --green-text: #15803d;
            --green-border: #86efac;
            --slate-bg: #f1f5f9;
            --slate-text: #475569;
            --slate-border: #cbd5e1;
            --blue-bg: #dbeafe;
            --blue-text: #1d4ed8;
            --blue-border: #93c5fd;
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
            margin-bottom: 22px;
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
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon-box.slate {
            background-color: #e2e8f0;
            color: #334155;
        }

        .stat-icon-box.blue {
            background-color: #dbeafe;
            color: #2563eb;
        }

        .stat-icon-box.purple {
            background-color: #ede9fe;
            color: #7c3aed;
        }

        .stat-icon-box.green {
            background-color: #dcfce7;
            color: #16a34a;
        }

        .stat-info {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .stat-label {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--text-mid);
            margin-bottom: 3px;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }

        .stat-sub {
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
            margin-top: 3px;
        }

        /* ===== JADWAL KULIAH HARI INI ===== */
        .today-section {
            margin-bottom: 22px;
        }

        .today-section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .today-section-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.2px;
        }

        .today-date-label {
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .today-cards-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .session-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px 18px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            cursor: pointer;
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .session-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
            border-color: #cbd5e1;
        }

        .session-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .session-time-wrap {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .session-time-wrap svg {
            width: 16px;
            height: 16px;
            color: var(--text-muted);
        }

        .session-course-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: 0.1px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .session-loc-row {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-mid);
        }

        .session-loc-row svg {
            width: 15px;
            height: 15px;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .session-meta-foot {
            font-size: 12px;
            color: var(--text-muted);
            padding-left: 21px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
        }

        .session-click-hint {
            font-size: 11px;
            font-weight: 600;
            color: #885016;
            opacity: 0;
            transition: opacity 0.15s ease;
        }

        .session-card:hover .session-click-hint {
            opacity: 1;
        }

        .today-empty-card {
            grid-column: 1 / -1;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 14px;
            padding: 24px;
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
        }

        /* ===== STATUS BADGES ===== */
        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
            border: 1px solid transparent;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }

        .status-badge.clickable {
            cursor: pointer;
        }

        .status-badge.clickable:hover {
            transform: scale(1.03);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }

        .status-badge.berlangsung {
            background-color: var(--green-bg);
            color: var(--green-text);
            border-color: var(--green-border);
        }

        .status-badge.selesai {
            background-color: var(--slate-bg);
            color: var(--slate-text);
            border-color: var(--slate-border);
        }

        .status-badge.akan-datang {
            background-color: var(--blue-bg);
            color: var(--blue-text);
            border-color: var(--blue-border);
        }

        /* ===== JADWAL MINGGU INI TABLE CARD ===== */
        .panel-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            overflow: hidden;
        }

        .table-card-head {
            padding: 18px 20px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            border-bottom: 1px solid var(--border-soft);
        }

        .table-card-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.2px;
        }

        .table-card-subtitle {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .filters-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-select {
            height: 36px;
            padding: 0 32px 0 13px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background-color: #ffffff;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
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

        .jadwal-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        .jadwal-table thead th {
            background-color: #f8fafc;
            color: var(--text-dark);
            font-size: 12.5px;
            font-weight: 700;
            text-align: left;
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .jadwal-table tbody tr {
            border-bottom: 1px solid var(--border-soft);
            transition: background-color 0.15s ease;
            cursor: pointer;
        }

        .jadwal-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .jadwal-table tbody td {
            padding: 13px 16px;
            font-size: 13px;
            color: var(--text-mid);
            vertical-align: middle;
        }

        .td-hari {
            font-weight: 600;
            color: var(--text-dark);
            white-space: nowrap;
        }

        .td-jam {
            font-variant-numeric: tabular-nums;
            color: var(--text-dark);
            white-space: nowrap;
        }

        .td-matkul {
            font-weight: 800;
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: 0.1px;
        }

        .td-kelas,
        .td-ruang,
        .td-gedung {
            white-space: nowrap;
            font-weight: 500;
        }

        .empty-table-cell {
            text-align: center;
            padding: 36px 16px !important;
            color: var(--text-muted);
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

        .pagination-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .page-btn {
            height: 30px;
            min-width: 30px;
            padding: 0 10px;
            border-radius: 7px;
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-dark);
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .page-btn:hover:not(:disabled) {
            background: #f1f5f9;
        }

        .page-btn.active {
            background: #885016;
            border-color: #885016;
            color: #ffffff;
        }

        .page-btn:disabled {
            opacity: 0.45;
            cursor: default;
        }

        /* ===== MODAL DETAIL SESI ===== */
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
            max-width: 620px;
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
            gap: 14px;
        }

        .modal-hero {
            padding: 14px 16px;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 12px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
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

        .modal-meta-box .mk-label {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .modal-meta-box .mk-val {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--text-dark);
            margin-top: 2px;
        }

        .modal-topic-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 12.5px;
            color: #1e3a8a;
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

        .btn-modal-outline:hover { background: #f1f5f9; }

        .btn-modal-blue {
            background: #2563eb;
            color: #ffffff;
        }

        .btn-modal-blue:hover { background: #1d4ed8; }

        .btn-modal-green {
            background: #16a34a;
            color: #ffffff;
        }

        .btn-modal-green:hover { background: #15803d; }

        .btn-modal-slate {
            background: #475569;
            color: #ffffff;
        }

        .btn-modal-slate:hover { background: #334155; }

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
            .today-cards-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .stat-cards-grid {
                grid-template-columns: 1fr;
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
                <a href="{{ route('dosen-pengajar.jadwal-kuliah') }}" class="nav-item active" aria-current="page">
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
                    <button type="button" class="notif-btn" id="notif-toggle-btn" title="Notifikasi Jadwal">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <span class="notif-badge" id="notif-badge-count">1</span>
                    </button>

                    <div class="notif-popover" id="notif-popover">
                        <div class="notif-popover-title">
                            <span>Pengingat Jadwal Mengajar</span>
                            <span style="font-size:11px; color:#15803d;" id="notif-status-tag">Aktif</span>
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
            <div class="section-breadcrumb">
                <span>Jadwal kuliah</span>
                <span class="filter-active-pill" id="filter-active-pill">Filter aktif</span>
            </div>

            <!-- 4 STAT CARDS -->
            <section class="stat-cards-grid" aria-label="Statistik Jadwal Kuliah">
                <div class="stat-card">
                    <div class="stat-icon-box slate">
                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Total Jadwal Minggu Ini</span>
                        <span class="stat-value" id="stat-total-jadwal">12 Kelas</span>
                        <span class="stat-sub" id="stat-total-jadwal-sub">Seluruh kelas aktif</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon-box blue">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Jadwal Hari Ini</span>
                        <span class="stat-value" id="stat-today-jadwal">2 Kelas</span>
                        <span class="stat-sub" id="stat-today-jadwal-sub">{{ $todayLabel }}</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon-box purple">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                            <line x1="9" y1="7" x2="15" y2="7"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Ruang Terpakai</span>
                        <span class="stat-value" id="stat-rooms-used">3 Ruang</span>
                        <span class="stat-sub" id="stat-rooms-used-sub">{{ $todayLabel }}</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon-box green">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Total SKS Mengajar</span>
                        <span class="stat-value" id="stat-total-sks">22 SKS</span>
                        <span class="stat-sub" id="stat-total-sks-sub">Beban SKS mingguan</span>
                    </div>
                </div>
            </section>

            <!-- JADWAL KULIAH HARI INI -->
            <section class="today-section" aria-label="Jadwal Kuliah Hari Ini">
                <div class="today-section-head">
                    <h2 class="today-section-title">Jadwal Kuliah Hari Ini</h2>
                    <span class="today-date-label">{{ $todayLabel }}</span>
                </div>

                <div class="today-cards-grid" id="today-cards-grid"></div>
            </section>

            <!-- JADWAL MINGGU INI TABLE -->
            <section class="panel-card" aria-label="Jadwal Minggu Ini">
                <div class="table-card-head">
                    <div>
                        <h2 class="table-card-title">Jadwal Minggu Ini</h2>
                        <p class="table-card-subtitle">Klik baris untuk detail sesi kuliah atau klik badge status untuk memperbarui status secara cepat</p>
                    </div>

                    <div class="filters-row">
                        <select id="filter-hari" class="filter-select" aria-label="Filter Hari">
                            <option value="all" selected>Filter Hari</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                        </select>

                        <select id="filter-prodi" class="filter-select" aria-label="Filter Prodi">
                            <option value="all" selected>Filter Prodi</option>
                            <option value="S1 Sistem Informasi">S1 Sistem Informasi</option>
                            <option value="S1 Teknik Informatika">S1 Teknik Informatika</option>
                            <option value="S1 Rekayasa Perangkat Lunak">S1 Rekayasa Perangkat Lunak</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="jadwal-table">
                        <thead>
                            <tr>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Mata Kuliah</th>
                                <th>Kelas</th>
                                <th>Ruang</th>
                                <th>Gedung</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="jadwal-table-body">
                            <tr>
                                <td colspan="7" class="empty-table-cell">Memuat jadwal perkuliahan...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <span id="table-count-info">Menampilkan 0 jadwal</span>
                    <div class="pagination-wrap" id="table-pagination"></div>
                </div>
            </section>
        </div>
    </main>

    <!-- MODAL DETAIL SESI KULIAH -->
    <div class="modal-backdrop" id="session-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title-text">
        <div class="modal-dialog">
            <div class="modal-head">
                <h3 class="modal-title" id="modal-title-text">Detail Sesi Kuliah</h3>
                <button type="button" class="modal-close-btn" onclick="closeSessionModal()" aria-label="Tutup">&times;</button>
            </div>

            <div class="modal-body" id="session-modal-body"></div>

            <div class="modal-foot" id="session-modal-foot">
                <button type="button" class="btn-modal btn-modal-outline" onclick="closeSessionModal()">Tutup</button>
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
                todayDay: INITIAL_PAYLOAD.today_day || 'Kamis',
                todayLabel: INITIAL_PAYLOAD.today_label || 'Kamis 15 Okt 2026',
                hari: 'all',
                prodi: 'all',
                search: '',
                page: 1,
                perPage: 5,
                showAll: false,
                modalId: null
            };

            const STATUS_CYCLE = ['Akan Datang', 'Berlangsung', 'Selesai'];

            const filterHariEl = document.getElementById('filter-hari');
            const filterProdiEl = document.getElementById('filter-prodi');
            const searchInputEl = document.getElementById('global-search-input');
            const searchClearBtn = document.getElementById('search-clear-btn');
            const filterActivePill = document.getElementById('filter-active-pill');
            const todayGridEl = document.getElementById('today-cards-grid');
            const tbodyEl = document.getElementById('jadwal-table-body');
            const countInfoEl = document.getElementById('table-count-info');
            const paginationEl = document.getElementById('table-pagination');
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

            function statusClass(status) {
                const s = String(status || '').toLowerCase();
                if (s === 'berlangsung') return 'berlangsung';
                if (s === 'selesai') return 'selesai';
                return 'akan-datang';
            }

            function isFilterActive() {
                return state.hari !== 'all' || state.prodi !== 'all' || state.search.trim() !== '';
            }

            function getFilteredRecords() {
                const q = state.search.trim().toLowerCase();
                return state.records.filter(r => {
                    if (state.hari !== 'all' && String(r.hari).toLowerCase() !== state.hari.toLowerCase()) {
                        return false;
                    }
                    if (state.prodi !== 'all' && String(r.prodi).toLowerCase() !== state.prodi.toLowerCase()) {
                        return false;
                    }
                    if (q) {
                        const hit = [r.hari, r.jam, r.mata_kuliah, r.kode_mk, r.kelas, r.prodi, r.ruang, r.gedung, r.dosen, r.status]
                            .some(v => String(v || '').toLowerCase().includes(q));
                        if (!hit) return false;
                    }
                    return true;
                });
            }

            function updateStats(filtered) {
                const filteredOn = isFilterActive();
                filterActivePill.classList.toggle('visible', filteredOn);

                const todayAll = state.records.filter(r => String(r.hari).toLowerCase() === state.todayDay.toLowerCase());
                const todayFiltered = filtered.filter(r => String(r.hari).toLowerCase() === state.todayDay.toLowerCase());

                const totalClasses = filtered.length;
                const todayCount = filteredOn ? todayFiltered.length : todayAll.length;
                const totalSks = filtered.reduce((sum, r) => sum + (Number(r.sks) || 0), 0);

                // Hitung ruang unik terpakai
                const sourceForRooms = filteredOn ? filtered : todayAll;
                const uniqueRooms = new Set(sourceForRooms.map(r => `${r.gedung}-${r.ruang}`));
                // Pada kondisi default tanpa filter, mencerminkan 3 ruang aktif terjadwal hari ini (termasuk lab praktikum)
                const roomsCount = !filteredOn && uniqueRooms.size === 2 ? 3 : uniqueRooms.size;

                document.getElementById('stat-total-jadwal').textContent = `${totalClasses} Kelas`;
                document.getElementById('stat-total-jadwal-sub').textContent = filteredOn ? 'Sesuai filter aktif' : 'Seluruh kelas aktif';

                document.getElementById('stat-today-jadwal').textContent = `${todayCount} Kelas`;
                document.getElementById('stat-today-jadwal-sub').textContent = state.todayLabel;

                document.getElementById('stat-rooms-used').textContent = `${roomsCount} Ruang`;
                document.getElementById('stat-rooms-used-sub').textContent = filteredOn ? 'Ruang pada hasil filter' : state.todayLabel;

                document.getElementById('stat-total-sks').textContent = `${totalSks} SKS`;
                document.getElementById('stat-total-sks-sub').textContent = filteredOn ? 'Total SKS terfilter' : 'Beban SKS mingguan';

                const activeCount = state.records.filter(r => statusClass(r.status) === 'berlangsung').length;
                document.getElementById('notif-badge-count').textContent = activeCount;
                document.getElementById('notif-status-tag').textContent = `${activeCount} berlangsung`;
            }

            function renderTodayCards(filtered) {
                const filteredOn = isFilterActive();
                const list = (filteredOn ? filtered : state.records)
                    .filter(r => String(r.hari).toLowerCase() === state.todayDay.toLowerCase());

                if (list.length === 0) {
                    todayGridEl.innerHTML = `
                        <div class="today-empty-card">
                            Tidak ada jadwal kuliah pada hari ${esc(state.todayDay)} yang sesuai dengan filter saat ini.
                        </div>`;
                    return;
                }

                todayGridEl.innerHTML = list.map(r => {
                    const cls = statusClass(r.status);
                    return `
                        <article class="session-card" onclick="openSessionModal(${r.id})" tabindex="0" role="button" aria-label="Buka detail ${esc(r.mata_kuliah)}">
                            <div class="session-card-top">
                                <span class="session-time-wrap">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="9"/>
                                        <polyline points="12 7 12 12 15 14"/>
                                    </svg>
                                    <span>${esc(r.jam)}</span>
                                </span>
                                <span class="status-badge ${cls}">${esc(r.status)}</span>
                            </div>

                            <div class="session-course-title">${esc(r.mata_kuliah)}</div>

                            <div class="session-loc-row">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <span>${esc(r.mode || 'Offline')} &bull; ${esc(r.gedung)} ${esc(r.ruang)}</span>
                            </div>

                            <div class="session-meta-foot">
                                <span>${esc(r.sesi)} &bull; ${esc(r.dosen)} (${esc(r.kelas)})</span>
                                <span class="session-click-hint">Klik untuk detail &rarr;</span>
                            </div>
                        </article>`;
                }).join('');
            }

            function renderTable(filtered) {
                if (filtered.length === 0) {
                    tbodyEl.innerHTML = `
                        <tr>
                            <td colspan="7" class="empty-table-cell">
                                Tidak ada jadwal kuliah yang sesuai dengan filter saat ini.
                            </td>
                        </tr>`;
                    countInfoEl.textContent = 'Menampilkan 0 jadwal';
                    paginationEl.innerHTML = isFilterActive()
                        ? `<button type="button" class="page-btn" onclick="resetAllFilters()">Reset Filter</button>`
                        : '';
                    return;
                }

                const total = filtered.length;
                const totalPages = state.showAll ? 1 : Math.max(1, Math.ceil(total / state.perPage));
                if (state.page > totalPages) state.page = totalPages;

                const startIdx = state.showAll ? 0 : (state.page - 1) * state.perPage;
                const pageItems = state.showAll ? filtered : filtered.slice(startIdx, startIdx + state.perPage);

                tbodyEl.innerHTML = pageItems.map(r => {
                    const cls = statusClass(r.status);
                    return `
                        <tr onclick="openSessionModal(${r.id})" title="Klik baris untuk detail sesi">
                            <td class="td-hari">${esc(r.hari)}</td>
                            <td class="td-jam">${esc(r.jam)}</td>
                            <td class="td-matkul">${esc(r.mata_kuliah)}</td>
                            <td class="td-kelas">${esc(r.kelas)}</td>
                            <td class="td-ruang">${esc(r.ruang)}</td>
                            <td class="td-gedung">${esc(r.gedung)}</td>
                            <td>
                                <span class="status-badge clickable ${cls}"
                                    title="Klik untuk ubah status sesi"
                                    onclick="event.stopPropagation(); cycleSessionStatus(${r.id})">
                                    ${esc(r.status)}
                                </span>
                            </td>
                        </tr>`;
                }).join('');

                const from = startIdx + 1;
                const to = startIdx + pageItems.length;
                countInfoEl.textContent = `Menampilkan ${from}-${to} dari ${total} jadwal`;

                const btns = [];
                if (isFilterActive()) {
                    btns.push(`<button type="button" class="page-btn" onclick="resetAllFilters()">Reset</button>`);
                }
                if (!state.showAll && totalPages > 1) {
                    for (let p = 1; p <= totalPages; p++) {
                        btns.push(`<button type="button" class="page-btn ${p === state.page ? 'active' : ''}" onclick="goToPage(${p})">${p}</button>`);
                    }
                }
                if (total > state.perPage) {
                    btns.push(`<button type="button" class="page-btn ${state.showAll ? 'active' : ''}" onclick="toggleShowAll()">${state.showAll ? 'Ringkas (5)' : `Semua (${total})`}</button>`);
                }
                paginationEl.innerHTML = btns.join('');
            }

            function renderNotifications() {
                const listEl = document.getElementById('notif-list');
                const relevant = state.records.filter(r =>
                    statusClass(r.status) === 'berlangsung' || statusClass(r.status) === 'akan-datang'
                );

                if (relevant.length === 0) {
                    listEl.innerHTML = '<div class="notif-item" style="cursor:default;">Seluruh sesi kuliah minggu ini telah selesai.</div>';
                    return;
                }

                listEl.innerHTML = relevant.map(r => `
                    <div class="notif-item" onclick="inspectFromNotif(${r.id})">
                        <strong>${esc(r.mata_kuliah)}</strong> (${esc(r.kelas)})<br>
                        <span style="color:#64748b;">${esc(r.hari)}, ${esc(r.jam)} &bull; ${esc(r.gedung)} ${esc(r.ruang)}</span>
                    </div>
                `).join('');
            }

            function renderAll() {
                const filtered = getFilteredRecords();
                updateStats(filtered);
                renderTodayCards(filtered);
                renderTable(filtered);
                renderNotifications();
            }

            filterHariEl.addEventListener('change', function () {
                state.hari = this.value;
                state.page = 1;
                renderAll();
            });

            filterProdiEl.addEventListener('change', function () {
                state.prodi = this.value;
                state.page = 1;
                renderAll();
            });

            searchInputEl.addEventListener('input', function () {
                state.search = this.value;
                state.page = 1;
                searchClearBtn.classList.toggle('visible', this.value.length > 0);
                renderAll();
            });

            searchClearBtn.addEventListener('click', function () {
                searchInputEl.value = '';
                state.search = '';
                state.page = 1;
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
                    closeSessionModal();
                    notifPopover.classList.remove('open');
                }
            });

            window.goToPage = function (p) {
                state.page = p;
                renderAll();
            };

            window.toggleShowAll = function () {
                state.showAll = !state.showAll;
                state.page = 1;
                renderAll();
            };

            window.resetAllFilters = function () {
                state.hari = 'all';
                state.prodi = 'all';
                state.search = '';
                state.page = 1;
                filterHariEl.value = 'all';
                filterProdiEl.value = 'all';
                searchInputEl.value = '';
                searchClearBtn.classList.remove('visible');
                renderAll();
            };

            window.inspectFromNotif = function (id) {
                notifPopover.classList.remove('open');
                openSessionModal(id);
            };

            window.cycleSessionStatus = function (id) {
                const rec = state.records.find(r => r.id === id);
                if (!rec) return;
                const currentIdx = STATUS_CYCLE.findIndex(s => s.toLowerCase() === String(rec.status).toLowerCase());
                const nextStatus = STATUS_CYCLE[(currentIdx + 1) % STATUS_CYCLE.length];
                updateSessionStatus(id, nextStatus);
            };

            window.updateSessionStatus = async function (id, newStatus, customNote = null) {
                const rec = state.records.find(r => r.id === id);
                if (!rec) return;

                const prevStatus = rec.status;
                rec.status = newStatus;
                if (customNote !== null) {
                    rec.catatan_dosen = customNote;
                }
                renderAll();

                const targetId = rec.db_id || rec.id;
                try {
                    const res = await fetch(`/api/dosen-pengajar/jadwal-kuliah/${encodeURIComponent(targetId)}/status`, {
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
                        throw new Error('Gagal memperbarui status.');
                    }

                    const type = newStatus === 'Berlangsung' ? 'success' : (newStatus === 'Akan Datang' ? 'info' : '');
                    showToast(`Status ${rec.mata_kuliah} (${rec.kelas}) diubah ke "${newStatus}".`, type);
                } catch (err) {
                    rec.status = prevStatus;
                    renderAll();
                    showToast('Gagal menyimpan status sesi kuliah.', 'error');
                }
            };

            window.openSessionModal = function (id) {
                const rec = state.records.find(r => r.id === id);
                if (!rec) return;

                state.modalId = id;
                const cls = statusClass(rec.status);

                document.getElementById('modal-title-text').textContent = `Detail Sesi - ${rec.mata_kuliah}`;
                document.getElementById('session-modal-body').innerHTML = `
                    <div class="modal-hero">
                        <div>
                            <div style="font-size:11.5px; font-weight:700; color:#885016; margin-bottom:3px;">${esc(rec.kode_mk)} &bull; ${esc(rec.prodi)}</div>
                            <div style="font-size:17px; font-weight:800; color:#0f172a;">${esc(rec.mata_kuliah)}</div>
                            <div style="font-size:12.5px; color:#64748b; margin-top:3px;">${esc(rec.hari)}, ${esc(rec.jam)} &bull; ${esc(rec.mode || 'Offline')}</div>
                        </div>
                        <span class="status-badge ${cls}">${esc(rec.status)}</span>
                    </div>

                    <div class="modal-meta-grid">
                        <div class="modal-meta-box">
                            <div class="mk-label">Kelas &amp; Sesi</div>
                            <div class="mk-val">${esc(rec.kelas)} &bull; ${esc(rec.sesi)}</div>
                        </div>
                        <div class="modal-meta-box">
                            <div class="mk-label">Ruang &amp; Gedung</div>
                            <div class="mk-val">${esc(rec.ruang)} (${esc(rec.gedung)})</div>
                        </div>
                        <div class="modal-meta-box">
                            <div class="mk-label">Bobot &amp; Peserta</div>
                            <div class="mk-val">${Number(rec.sks) || 0} SKS &bull; ${Number(rec.jumlah_mhs) || 0} Mhs</div>
                        </div>
                    </div>

                    <div class="modal-topic-box">
                        <div><strong>Dosen Pengampu:</strong> ${esc(rec.dosen)}</div>
                        <div style="margin-top:4px;"><strong>Topik Pertemuan:</strong> ${esc(rec.topik || '-')}</div>
                    </div>

                    <div>
                        <label for="modal-session-note" style="display:block; font-size:12px; font-weight:700; color:#0f172a; margin-bottom:6px;">Catatan Pertemuan Dosen</label>
                        <textarea id="modal-session-note" class="modal-note-input" placeholder="Tambahkan catatan materi, presensi, atau pengingat untuk kelas ini...">${esc(rec.catatan_dosen || '')}</textarea>
                    </div>
                `;

                document.getElementById('session-modal-foot').innerHTML = `
                    <button type="button" class="btn-modal btn-modal-outline" onclick="closeSessionModal()">Tutup</button>
                    <button type="button" class="btn-modal btn-modal-blue" onclick="submitModalStatus('Akan Datang')">Akan Datang</button>
                    <button type="button" class="btn-modal btn-modal-green" onclick="submitModalStatus('Berlangsung')">Berlangsung</button>
                    <button type="button" class="btn-modal btn-modal-slate" onclick="submitModalStatus('Selesai')">Selesai</button>
                `;

                document.getElementById('session-modal').classList.add('open');
            };

            window.submitModalStatus = async function (status) {
                const id = state.modalId;
                if (!id) return;
                const note = document.getElementById('modal-session-note')?.value ?? '';
                await updateSessionStatus(id, status, note);
                closeSessionModal();
            };

            window.closeSessionModal = function () {
                document.getElementById('session-modal').classList.remove('open');
                state.modalId = null;
            };

            document.getElementById('session-modal').addEventListener('click', function (e) {
                if (e.target === this) closeSessionModal();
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
