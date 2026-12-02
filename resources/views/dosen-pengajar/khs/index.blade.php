@php
    $payload = $initialKhsPayload ?? [
        'profile' => [
            'name' => 'Dosen Pengajar',
            'npm' => '11523000',
            'prodi' => 'S1 Sistem Informasi',
            'role' => 'Mahasiswa',
        ],
        'selected_semester' => 'Semester Ganjil 2026-2027',
        'semester_options' => ['Semester Ganjil 2026-2027'],
        'semesters' => [],
        'items' => [],
    ];
    $profile = $payload['profile'] ?? [];
    $displayName = !empty($profile['name']) ? $profile['name'] : 'Dosen Pengajar';
    $displayNpm = !empty($profile['npm']) ? $profile['npm'] : '11523000';
    $displayProdi = !empty($profile['prodi']) ? $profile['prodi'] : 'S1 Sistem Informasi';
    $badgeRole = !empty($profile['role']) ? $profile['role'] : 'Mahasiswa';
    $badgeInitial = strtoupper(substr(trim($badgeRole), 0, 1)) ?: 'M';
    $selectedSemester = $payload['selected_semester'] ?? 'Semester Ganjil 2026-2027';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kartu Hasil Studi (KHS) - SI-AKAD | Institut Informatika &amp; Komputer</title>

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
            --blue-btn: #2563eb;
            --blue-btn-hover: #1d4ed8;
            --banner-bg: #e7eefb;
            --mint-card: #b6ebc6;
            --mint-border: #86efac;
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

        .brand-logo-wrap { width: 40px; height: 40px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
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

        .header-left-group { display: flex; align-items: center; gap: 14px; min-width: 0; }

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

        .greeting-text-col { display: flex; flex-direction: column; min-width: 0; }
        .welcome-subtitle { font-size: 12.5px; font-weight: 500; color: var(--text-mid); line-height: 1.25; }
        .page-title-main { font-size: 21px; font-weight: 800; color: var(--text-dark); letter-spacing: -0.3px; line-height: 1.18; }
        .page-meta-sub { font-size: 12.5px; font-weight: 500; color: var(--text-muted); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .header-right-group { display: flex; align-items: center; gap: 14px; flex-shrink: 0; }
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

        .notif-item { font-size: 12px; color: var(--text-mid); padding: 7px 8px; border-radius: 8px; line-height: 1.4; }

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

        /* ===== HERO KHS BANNER + 3 SUMMARY CARDS ===== */
        .khs-banner-card {
            background: linear-gradient(135deg, #eaeffb 0%, #e1e9fb 100%);
            border: 1px solid #d7e2fa;
            border-radius: 18px;
            padding: 20px 22px 22px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(37, 99, 235, 0.05);
        }

        .khs-banner-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .khs-banner-title {
            font-size: 24px;
            font-weight: 900;
            color: var(--text-dark);
            letter-spacing: -0.35px;
            line-height: 1.18;
        }

        .khs-banner-subtitle {
            font-size: 13.5px;
            font-weight: 500;
            color: var(--text-mid);
            margin-top: 3px;
        }

        .khs-banner-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-action-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 16px;
            background: var(--blue-btn);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.22);
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        .btn-action-primary:hover {
            background: var(--blue-btn-hover);
            transform: translateY(-1px);
        }

        .btn-action-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 16px;
            background: #ffffff;
            color: var(--text-dark);
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-action-outline:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .stat-cards-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 16px 18px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.06);
        }

        .stat-card.mint {
            background: linear-gradient(135deg, #baf0cb 0%, #aae8bd 100%);
            border-color: #86efac;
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

        .stat-icon-box.dark-mint { background-color: rgba(255, 255, 255, 0.45); color: #1f2937; }
        .stat-icon-box.amber { background-color: #fef3c7; color: #eab308; }
        .stat-icon-box.sky { background-color: #dbeafe; color: #2563eb; }

        .stat-info { display: flex; flex-direction: column; min-width: 0; }
        .stat-label { font-size: 12px; font-weight: 700; color: var(--text-dark); margin-bottom: 2px; }
        .stat-value { font-size: 24px; font-weight: 900; color: var(--text-dark); line-height: 1.1; font-variant-numeric: tabular-nums; }
        .stat-sub { font-size: 11.5px; font-weight: 500; color: var(--text-mid); margin-top: 3px; }

        /* ===== DAFTAR MATA KULIAH KHS ===== */
        .khs-section-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .khs-section-title {
            font-size: 19px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.25px;
        }

        .khs-section-sub {
            font-size: 12.5px;
            color: var(--text-mid);
            margin-top: 2px;
        }

        .khs-filters {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-select {
            height: 36px;
            padding: 0 32px 0 12px;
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
        }

        .filter-select:focus { border-color: #64748b; }

        .panel-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            overflow: hidden;
        }

        .table-responsive { width: 100%; overflow-x: auto; }

        .khs-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        .khs-table thead th {
            background-color: #f8fafc;
            color: var(--text-dark);
            font-size: 12.5px;
            font-weight: 700;
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            white-space: nowrap;
        }

        .khs-table thead th.center,
        .khs-table tbody td.center {
            text-align: center;
        }

        .khs-table tbody tr {
            border-bottom: 1px solid var(--border-soft);
            transition: background-color 0.14s ease;
            cursor: pointer;
        }

        .khs-table tbody tr:hover { background-color: #f8fafc; }

        .khs-table tbody td {
            padding: 12px 16px;
            font-size: 13px;
            color: var(--text-mid);
            vertical-align: middle;
        }

        .td-no { font-weight: 600; color: var(--text-muted); width: 48px; }
        .td-kode { font-weight: 600; color: var(--text-dark); white-space: nowrap; font-variant-numeric: tabular-nums; }
        .td-mk { font-weight: 700; color: var(--text-dark); text-transform: uppercase; letter-spacing: 0.1px; }
        .td-num { font-weight: 600; color: var(--text-dark); font-variant-numeric: tabular-nums; }

        .status-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-pill.lulus {
            background-color: #bbf7d0;
            color: #15803d;
        }

        .status-pill.tidak-lulus {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        /* ===== RINGKASAN HASIL STUDI PANEL ===== */
        .summary-footer-card {
            background: linear-gradient(135deg, #eaeffb 0%, #e1e9fb 100%);
            border: 1px solid #d7e2fa;
            border-radius: 16px;
            padding: 18px 24px;
            margin-top: 14px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
        }

        .summary-footer-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--text-dark);
        }

        .summary-kv-grid {
            display: grid;
            grid-template-columns: auto auto;
            gap: 6px 32px;
            font-size: 13.5px;
        }

        .summary-kv-label {
            font-weight: 700;
            color: var(--text-dark);
        }

        .summary-kv-value {
            font-weight: 800;
            color: var(--text-dark);
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .official-footnote-row {
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 11px;
            color: var(--text-mid);
            padding: 4px 4px 0;
        }

        .official-seal-note {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            color: var(--text-dark);
        }

        /* ===== MODAL DETAIL MATA KULIAH KHS ===== */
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
            max-width: 540px;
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
            padding: 0 16px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: var(--text-dark);
        }

        .btn-modal:hover { background: #f1f5f9; }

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
        .toast.info { background: #1d4ed8; }

        @keyframes toastIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== PRINT STYLES ===== */
        @media print {
            body {
                background: #ffffff !important;
                display: block !important;
            }
            .sidebar,
            .sidebar-overlay,
            .header-right-group,
            .mobile-menu-btn,
            .khs-banner-actions,
            .khs-filters,
            .toast-container,
            .modal-backdrop {
                display: none !important;
            }
            .main-wrapper {
                background: #ffffff !important;
            }
            .top-header-bar {
                position: static !important;
                border-bottom: 2px solid #0f172a !important;
                padding: 8px 0 12px !important;
            }
            .page-content {
                padding: 16px 0 !important;
            }
            .khs-banner-card,
            .summary-footer-card,
            .panel-card {
                box-shadow: none !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .stat-cards-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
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
                <a href="{{ route('dosen-pengajar.nilai') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                    </svg>
                    <span>Nilai</span>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.khs') }}" class="nav-item active" aria-current="page">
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
                    <input type="text" id="global-search-input" placeholder="Cari Informasi" autocomplete="off">
                    <button type="button" class="search-clear-btn" id="search-clear-btn" aria-label="Hapus pencarian">&times;</button>
                </div>

                <div class="notif-wrap">
                    <button type="button" class="notif-btn" id="notif-toggle-btn" title="Notifikasi KHS">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <span class="notif-badge" id="notif-badge-count">1</span>
                    </button>

                    <div class="notif-popover" id="notif-popover">
                        <div class="notif-popover-title">
                            <span>Status KHS</span>
                            <span style="font-size:11px; color:#15803d;">Disahkan</span>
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
            <!-- BANNER HEADER KHS + 3 SUMMARY CARDS -->
            <section class="khs-banner-card" aria-label="Header dan Ringkasan Kartu Hasil Studi">
                <div class="khs-banner-top">
                    <div>
                        <h2 class="khs-banner-title">Kartu Hasil Studi (KHS)</h2>
                        <div class="khs-banner-subtitle" id="banner-semester-label">{{ $selectedSemester }}</div>
                    </div>

                    <div class="khs-banner-actions">
                        <button type="button" class="btn-action-primary" onclick="printKhs()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 6 2 18 2 18 9"/>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                                <rect x="6" y="14" width="12" height="8"/>
                            </svg>
                            <span>Cetak KHS</span>
                        </button>

                        <button type="button" class="btn-action-outline" onclick="downloadKhsPdf()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            <span>Unduh PDF</span>
                        </button>
                    </div>
                </div>

                <div class="stat-cards-grid-3">
                    <div class="stat-card mint">
                        <div class="stat-icon-box dark-mint">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                            </svg>
                        </div>
                        <div class="stat-info">
                            <span class="stat-label">Total SKS</span>
                            <span class="stat-value" id="stat-total-sks">22 SKS</span>
                            <span class="stat-sub" id="stat-total-sks-sub">{{ $selectedSemester }}</span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon-box amber">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                            </svg>
                        </div>
                        <div class="stat-info">
                            <span class="stat-label">IP Semester</span>
                            <span class="stat-value" id="stat-ip-semester">4.00</span>
                            <span class="stat-sub" id="stat-ip-semester-sub">Semester ini</span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon-box sky">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                                <polyline points="17 6 23 6 23 12"/>
                            </svg>
                        </div>
                        <div class="stat-info">
                            <span class="stat-label">IPK Kumulatif</span>
                            <span class="stat-value" id="stat-ipk-kumulatif">3.90</span>
                            <span class="stat-sub">Kumulatif</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- DAFTAR MATA KULIAH - KARTU HASIL STUDI -->
            <section aria-label="Daftar Mata Kuliah Kartu Hasil Studi">
                <div class="khs-section-head">
                    <div>
                        <h2 class="khs-section-title">Daftar Mata Kuliah &ndash; Kartu Hasil Studi</h2>
                        <p class="khs-section-sub" id="table-semester-subtitle">Berikut adalah hasil studi untuk {{ $selectedSemester }}</p>
                    </div>

                    <div class="khs-filters">
                        <select id="filter-semester" class="filter-select" aria-label="Pilih Semester KHS">
                            @foreach(($payload['semester_options'] ?? ['Semester Ganjil 2026-2027']) as $semOpt)
                                <option value="{{ $semOpt }}" {{ $semOpt === $selectedSemester ? 'selected' : '' }}>{{ $semOpt }}</option>
                            @endforeach
                        </select>

                        <select id="filter-status" class="filter-select" aria-label="Filter Status Kelulusan">
                            <option value="all" selected>Semua Status</option>
                            <option value="Lulus">Lulus</option>
                            <option value="Tidak Lulus">Tidak Lulus</option>
                        </select>
                    </div>
                </div>

                <div class="panel-card">
                    <div class="table-responsive">
                        <table class="khs-table">
                            <thead>
                                <tr>
                                    <th style="width:48px;">No</th>
                                    <th>Kode MK</th>
                                    <th>Mata Kuliah</th>
                                    <th class="center">SKS</th>
                                    <th class="center">Nilai Huruf</th>
                                    <th class="center">Bobot</th>
                                    <th class="center">Nilai x SKS</th>
                                    <th class="center">Status</th>
                                </tr>
                            </thead>
                            <tbody id="khs-table-body">
                                <tr>
                                    <td colspan="8" style="text-align:center; padding:32px; color:#64748b;">Memuat daftar mata kuliah KHS...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- RINGKASAN HASIL STUDI PANEL -->
                <div class="summary-footer-card" aria-label="Ringkasan Hasil Studi">
                    <div class="summary-footer-title">Ringkasan Hasil Studi:</div>
                    <div class="summary-kv-grid">
                        <span class="summary-kv-label">Total SKS Semester:</span>
                        <span class="summary-kv-value" id="summary-total-sks">22</span>

                        <span class="summary-kv-label">Total Nilai x SKS:</span>
                        <span class="summary-kv-value" id="summary-total-nilai-sks">88.00</span>

                        <span class="summary-kv-label">IP Semester:</span>
                        <span class="summary-kv-value" id="summary-ip-semester">4.00</span>

                        <span class="summary-kv-label">IPK Kumulatif:</span>
                        <span class="summary-kv-value" id="summary-ipk-kumulatif">3.90</span>
                    </div>
                </div>

                <!-- CATATAN KAKI RESMI -->
                <div class="official-footnote-row">
                    <span id="official-footnote-text">*Catatan: Nilai A = 4.00. KHS ini adalah dokumen resmi dan sah untuk Semester Ganjil 2026-2027. Diterbitkan pada 15 Oktober 2026.</span>
                    <span class="official-seal-note" id="official-issuer-text">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <line x1="7" y1="9" x2="17" y2="9"/>
                            <line x1="7" y1="13" x2="13" y2="13"/>
                        </svg>
                        <span>Status: Disahkan &bull; Diterbitkan oleh Program Studi S1 Sistem Informasi</span>
                    </span>
                </div>
            </section>
        </div>
    </main>

    <!-- MODAL DETAIL MATA KULIAH KHS -->
    <div class="modal-backdrop" id="khs-detail-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title-text">
        <div class="modal-dialog">
            <div class="modal-head">
                <h3 class="modal-title" id="modal-title-text">Detail Hasil Studi Mata Kuliah</h3>
                <button type="button" class="modal-close-btn" onclick="closeKhsModal()" aria-label="Tutup">&times;</button>
            </div>

            <div class="modal-body" id="khs-modal-body"></div>

            <div class="modal-foot">
                <button type="button" class="btn-modal" onclick="closeKhsModal()">Tutup</button>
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
                semesters: INITIAL_PAYLOAD.semesters || {},
                selectedSemester: INITIAL_PAYLOAD.selected_semester || 'Semester Ganjil 2026-2027',
                statusFilter: 'all',
                search: '',
                npm: (INITIAL_PAYLOAD.profile && INITIAL_PAYLOAD.profile.npm) || '11523000'
            };

            const filterSemesterEl = document.getElementById('filter-semester');
            const filterStatusEl = document.getElementById('filter-status');
            const searchInputEl = document.getElementById('global-search-input');
            const searchClearBtn = document.getElementById('search-clear-btn');
            const tbodyEl = document.getElementById('khs-table-body');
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

            function getCurrentSemesterData() {
                return state.semesters[state.selectedSemester] || {
                    label: state.selectedSemester,
                    published_date: '15 Oktober 2026',
                    issuer: 'Program Studi S1 Sistem Informasi',
                    previous_credits: 116,
                    previous_points: 450.20,
                    courses: []
                };
            }

            function getFilteredCourses(semData) {
                const q = state.search.trim().toLowerCase();
                return (semData.courses || []).filter(c => {
                    if (state.statusFilter !== 'all' && String(c.status).toLowerCase() !== state.statusFilter.toLowerCase()) {
                        return false;
                    }
                    if (q) {
                        const hit = [c.kode, c.nama, c.nilai_huruf, c.status, c.dosen, c.kelas]
                            .some(v => String(v || '').toLowerCase().includes(q));
                        if (!hit) return false;
                    }
                    return true;
                });
            }

            function renderAll() {
                const semData = getCurrentSemesterData();
                const allCourses = semData.courses || [];
                const filtered = getFilteredCourses(semData);
                const isFiltered = state.statusFilter !== 'all' || state.search.trim() !== '';

                // Hitung metrik semester penuh & hasil filter
                const targetCourses = isFiltered ? filtered : allCourses;
                const totalSks = targetCourses.reduce((sum, c) => sum + (Number(c.sks) || 0), 0);
                const totalNilaiSks = targetCourses.reduce((sum, c) => {
                    const b = GRADE_WEIGHT[c.nilai_huruf] ?? Number(c.bobot) ?? 0;
                    return sum + ((Number(c.sks) || 0) * b);
                }, 0);
                const ipSemester = totalSks > 0 ? totalNilaiSks / totalSks : 0;

                // Kumulatif selalu dihitung dari seluruh MK semester ini + riwayat semester sebelumnya
                const semFullSks = allCourses.reduce((sum, c) => sum + (Number(c.sks) || 0), 0);
                const semFullPoints = allCourses.reduce((sum, c) => {
                    const b = GRADE_WEIGHT[c.nilai_huruf] ?? Number(c.bobot) ?? 0;
                    return sum + ((Number(c.sks) || 0) * b);
                }, 0);
                const cumCredits = (Number(semData.previous_credits) || 0) + semFullSks;
                const cumPoints = (Number(semData.previous_points) || 0) + semFullPoints;
                const ipkKumulatif = cumCredits > 0 ? cumPoints / cumCredits : 0;

                // Update banner & 3 kartu ringkasan
                document.getElementById('banner-semester-label').textContent = semData.label;
                document.getElementById('table-semester-subtitle').textContent = `Berikut adalah hasil studi untuk ${semData.label}`;
                document.getElementById('stat-total-sks').textContent = `${totalSks} SKS`;
                document.getElementById('stat-total-sks-sub').textContent = isFiltered ? `Hasil filter (${filtered.length} MK)` : semData.label;
                document.getElementById('stat-ip-semester').textContent = ipSemester.toFixed(2);
                document.getElementById('stat-ip-semester-sub').textContent = isFiltered ? 'Rata-rata filter' : 'Semester ini';
                document.getElementById('stat-ipk-kumulatif').textContent = ipkKumulatif.toFixed(2);

                // Update Ringkasan Hasil Studi panel
                document.getElementById('summary-total-sks').textContent = totalSks;
                document.getElementById('summary-total-nilai-sks').textContent = totalNilaiSks.toFixed(2);
                document.getElementById('summary-ip-semester').textContent = ipSemester.toFixed(2);
                document.getElementById('summary-ipk-kumulatif').textContent = ipkKumulatif.toFixed(2);

                // Update catatan kaki resmi
                document.getElementById('official-footnote-text').textContent =
                    `*Catatan: Nilai A = 4.00. KHS ini adalah dokumen resmi dan sah untuk ${semData.label}. Diterbitkan pada ${semData.published_date}.`;
                document.getElementById('official-issuer-text').querySelector('span').textContent =
                    `Status: Disahkan • Diterbitkan oleh ${semData.issuer}`;

                // Update notifikasi popover
                document.getElementById('notif-list').innerHTML = `
                    <div class="notif-item">
                        <strong>KHS ${esc(semData.label)}</strong> telah disahkan pada ${esc(semData.published_date)} dengan IP Semester <strong>${(semFullSks > 0 ? semFullPoints / semFullSks : 0).toFixed(2)}</strong>.
                    </div>`;

                // Render table rows
                if (filtered.length === 0) {
                    tbodyEl.innerHTML = `
                        <tr>
                            <td colspan="8" style="text-align:center; padding:32px; color:#64748b;">
                                Tidak ada mata kuliah KHS yang sesuai dengan filter atau pencarian.
                            </td>
                        </tr>`;
                    return;
                }

                tbodyEl.innerHTML = filtered.map((c, idx) => {
                    const sks = Number(c.sks) || 0;
                    const bobot = GRADE_WEIGHT[c.nilai_huruf] ?? Number(c.bobot) ?? 0;
                    const nilaiSks = sks * bobot;
                    const isPass = String(c.status).toLowerCase() === 'lulus';

                    return `
                        <tr onclick="openKhsModal(${c.id})" title="Klik untuk melihat rincian hasil studi mata kuliah">
                            <td class="td-no">${idx + 1}</td>
                            <td class="td-kode">${esc(c.kode)}</td>
                            <td class="td-mk">${esc(c.nama)}</td>
                            <td class="center td-num">${sks}</td>
                            <td class="center td-num">${esc(c.nilai_huruf)}</td>
                            <td class="center td-num">${bobot.toFixed(2)}</td>
                            <td class="center td-num">${nilaiSks.toFixed(2)}</td>
                            <td class="center">
                                <span class="status-pill ${isPass ? 'lulus' : 'tidak-lulus'}">${esc(c.status)}</span>
                            </td>
                        </tr>`;
                }).join('');
            }

            filterSemesterEl.addEventListener('change', function () {
                state.selectedSemester = this.value;
                renderAll();
                showToast(`Menampilkan KHS ${this.value}.`, 'info');
            });

            filterStatusEl.addEventListener('change', function () {
                state.statusFilter = this.value;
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
                    closeKhsModal();
                    notifPopover.classList.remove('open');
                }
            });

            window.openKhsModal = function (courseId) {
                const semData = getCurrentSemesterData();
                const rec = (semData.courses || []).find(c => c.id === courseId);
                if (!rec) return;

                const bobot = GRADE_WEIGHT[rec.nilai_huruf] ?? Number(rec.bobot) ?? 0;
                const nilaiSks = (Number(rec.sks) || 0) * bobot;
                const isPass = String(rec.status).toLowerCase() === 'lulus';

                document.getElementById('modal-title-text').textContent = `Detail KHS - ${rec.kode}`;
                document.getElementById('khs-modal-body').innerHTML = `
                    <div class="modal-hero">
                        <div>
                            <div style="font-size:11.5px; font-weight:700; color:#885016; margin-bottom:2px;">${esc(rec.kode)} &bull; ${esc(semData.label)}</div>
                            <div style="font-size:16px; font-weight:800; color:#0f172a;">${esc(rec.nama)}</div>
                            <div style="font-size:12px; color:#64748b; margin-top:2px;">Kelas ${esc(rec.kelas || 'SI-7A')} &bull; ${esc(rec.dosen || '-')}</div>
                        </div>
                        <span class="status-pill ${isPass ? 'lulus' : 'tidak-lulus'}">${esc(rec.status)}</span>
                    </div>

                    <div class="modal-meta-grid">
                        <div class="modal-meta-box">
                            <div class="mk-label">SKS</div>
                            <div class="mk-val">${rec.sks} SKS</div>
                        </div>
                        <div class="modal-meta-box">
                            <div class="mk-label">Nilai (Angka / Huruf)</div>
                            <div class="mk-val">${rec.nilai_angka ?? '-'} (${esc(rec.nilai_huruf)})</div>
                        </div>
                        <div class="modal-meta-box">
                            <div class="mk-label">Bobot &times; SKS</div>
                            <div class="mk-val">${bobot.toFixed(2)} &times; ${rec.sks} = ${nilaiSks.toFixed(2)}</div>
                        </div>
                    </div>

                    <div style="padding:11px 14px; background:#eff6ff; border:1px solid #bfdbfe; border-radius:10px; font-size:12px; color:#1e3a8a;">
                        <strong>Pengesahan:</strong> Nilai telah diverifikasi dan disahkan oleh ${esc(semData.issuer)} pada ${esc(semData.published_date)}.
                    </div>
                `;

                document.getElementById('khs-detail-modal').classList.add('open');
            };

            window.closeKhsModal = function () {
                document.getElementById('khs-detail-modal').classList.remove('open');
            };

            document.getElementById('khs-detail-modal').addEventListener('click', function (e) {
                if (e.target === this) closeKhsModal();
            });

            window.printKhs = function () {
                const origTitle = document.title;
                document.title = `KHS_${state.selectedSemester.replace(/\s+/g, '_')}_${state.npm}`;
                window.print();
                setTimeout(() => { document.title = origTitle; }, 500);
            };

            window.downloadKhsPdf = function () {
                showToast(`Menyiapkan dokumen PDF resmi KHS (${state.selectedSemester})...`, 'success');
                const origTitle = document.title;
                document.title = `KHS_${state.selectedSemester.replace(/\s+/g, '_')}_${state.npm}`;
                setTimeout(() => {
                    window.print();
                    setTimeout(() => { document.title = origTitle; }, 500);
                }, 250);
            };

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
