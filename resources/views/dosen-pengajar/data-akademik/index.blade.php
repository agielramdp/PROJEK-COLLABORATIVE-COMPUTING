@php
    $payload = $initialDataAkademik ?? [
        'profile' => [
            'name' => 'Dosen Pengajar',
            'npm' => '11523000',
            'prodi' => 'S1 Sistem Informasi',
            'semester' => 7,
            'status_akademik' => 'Aktif',
            'dosen_wali' => 'Hartanto Satyo Nugroho',
            'konsentrasi' => 'Enterprise Information Systems',
            'fakultas' => 'Teknologi & Informatika',
            'angkatan' => '2023',
            'role' => 'Mahasiswa',
        ],
        'education_history' => [],
        'course_stats' => [
            'matkul_diambil' => 7,
            'sks_kumulatif' => 22,
            'sks_maksimal' => 24,
            'sks_maks_info' => 'Batas maksimal 24 SKS per semester berlaku untuk IPK di atas 3.50.',
            'batas_studi' => '14 Semester',
        ],
        'academic_info' => [
            'status' => 'Aktif – Semester Ganjil 2026/2027',
            'periode_akademik' => '2026/2027 Ganjil',
            'batas_studi' => '14 Semester',
            'keterangan' => 'Data akademik terkini per 15 Okt 2026',
        ],
        'transcript_summary' => [
            'total_sks_lulus' => 22,
            'ipk_kumulatif' => 3.90,
            'predikat' => 'Sangat Baik',
        ],
        'transcript_items' => [],
    ];
    $profile = $payload['profile'] ?? [];
    $displayName = !empty($profile['name']) ? $profile['name'] : 'Dosen Pengajar';
    $badgeRole = !empty($profile['role']) ? $profile['role'] : 'Mahasiswa';
    $badgeInitial = strtoupper(substr(trim($badgeRole), 0, 1)) ?: 'M';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Akademik - SI-AKAD | Institut Informatika &amp; Komputer</title>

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
            padding: 16px 28px;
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

        .page-title-main {
            font-size: 26px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.4px;
            line-height: 1.15;
        }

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
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .panel-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            overflow: hidden;
        }

        /* ===== KARTU PROFIL AKADEMIK ===== */
        .profile-card {
            padding: 20px 24px;
            display: flex;
            align-items: flex-start;
            gap: 22px;
            position: relative;
        }

        .profile-avatar-lg {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, #93c5fd 0%, #60a5fa 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
            box-shadow: 0 6px 16px rgba(96, 165, 250, 0.25);
            flex-shrink: 0;
            margin-top: 4px;
        }

        .profile-main-col {
            flex: 1;
            min-width: 0;
        }

        .profile-head-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .profile-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
        }

        .btn-edit-profile {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: var(--text-dark);
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-edit-profile:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .profile-info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px 24px;
        }

        .profile-field {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .pf-label {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .pf-value {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
            word-break: break-word;
        }

        .status-pill-inline {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 11px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            width: fit-content;
            cursor: pointer;
        }

        .status-pill-inline.aktif {
            background: #bbf7d0;
            color: #15803d;
        }

        .status-pill-inline.cuti {
            background: #fef3c7;
            color: #b45309;
        }

        .status-pill-inline.nonaktif {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* ===== LOWER 2-COLUMN WORKSPACE ===== */
        .academic-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.25fr) minmax(310px, 1fr);
            gap: 18px;
            align-items: start;
        }

        .col-stack {
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-width: 0;
        }

        .card-head {
            padding: 16px 20px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .card-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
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

        /* ===== RIWAYAT PENDIDIKAN ===== */
        .edu-list {
            padding: 0 20px 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .edu-item {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 13px 16px;
            background: #ffffff;
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .edu-item:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .edu-title {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .edu-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #475569;
            flex-shrink: 0;
        }

        .edu-sub {
            font-size: 12px;
            color: var(--text-mid);
            margin-top: 3px;
            padding-left: 13px;
        }

        .edu-arrow {
            color: var(--text-muted);
            flex-shrink: 0;
        }

        /* ===== TRANSKRIP RINGKAS ===== */
        .transcript-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .filter-select {
            height: 32px;
            padding: 0 28px 0 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background-color: #ffffff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-dark);
            cursor: pointer;
            outline: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
        }

        .transcript-badges-3 {
            padding: 0 20px 14px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .t-badge-box {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 10px 12px;
            text-align: center;
            background: #ffffff;
        }

        .t-badge-box.green {
            background: linear-gradient(135deg, #bbf0cb 0%, #a9e6bc 100%);
            border-color: #86efac;
        }

        .t-badge-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-mid);
        }

        .t-badge-val {
            font-size: 15px;
            font-weight: 800;
            color: var(--text-dark);
            margin-top: 2px;
        }

        .table-responsive { width: 100%; overflow-x: auto; }

        .transcript-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 520px;
        }

        .transcript-table thead th {
            background: #f8fafc;
            color: var(--text-dark);
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 10px 16px;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
            cursor: pointer;
            user-select: none;
        }

        .transcript-table thead th:hover {
            background: #f1f5f9;
        }

        .sort-indicator {
            font-size: 10px;
            color: #64748b;
            margin-left: 4px;
        }

        .transcript-table tbody tr {
            border-bottom: 1px solid var(--border-soft);
            transition: background-color 0.14s ease;
        }

        .transcript-table tbody tr:hover { background: #f8fafc; }

        .transcript-table tbody td {
            padding: 10px 16px;
            font-size: 12.5px;
            color: var(--text-mid);
            vertical-align: middle;
        }

        .td-kode { font-weight: 700; color: var(--text-dark); white-space: nowrap; }
        .td-mk { font-weight: 700; color: var(--text-dark); text-transform: uppercase; }
        .td-num { font-weight: 700; color: var(--text-dark); text-align: center; }

        .transcript-footer {
            padding: 10px 20px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .btn-toggle-rows {
            background: #f1f5f9;
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 4px 10px;
            font-family: inherit;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-dark);
            cursor: pointer;
        }

        .btn-toggle-rows:hover { background: #e2e8f0; }

        /* ===== DATA MATA KULIAH (KANAN TENGAH) ===== */
        .mk-stats-body {
            padding: 4px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .mk-stat-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 13.5px;
        }

        .mk-stat-left {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-dark);
            font-weight: 600;
        }

        .mk-stat-left svg {
            width: 18px;
            height: 18px;
            color: #475569;
            flex-shrink: 0;
        }

        .mk-stat-val {
            font-size: 15px;
            font-weight: 800;
            color: var(--text-dark);
            font-variant-numeric: tabular-nums;
        }

        .info-tooltip-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .info-circle-btn {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 1.5px solid #94a3b8;
            background: #ffffff;
            color: #475569;
            font-size: 11px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .info-circle-btn:hover {
            border-color: #2563eb;
            color: #2563eb;
        }

        .info-tooltip-box {
            display: none;
            position: absolute;
            right: 0;
            top: 28px;
            width: 240px;
            background: #0f172a;
            color: #ffffff;
            padding: 9px 11px;
            border-radius: 9px;
            font-size: 11.5px;
            font-weight: 500;
            line-height: 1.45;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.22);
            z-index: 30;
        }

        .info-tooltip-wrap:hover .info-tooltip-box,
        .info-tooltip-wrap.open .info-tooltip-box {
            display: block;
        }

        /* ===== INFORMASI AKADEMIK (KANAN BAWAH) ===== */
        .academic-info-body {
            padding: 4px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .status-check-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .status-check-pill {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            background: #dcfce7;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .info-kv-line {
            font-size: 13px;
            color: var(--text-dark);
            line-height: 1.45;
        }

        .info-kv-line span.lbl {
            font-weight: 700;
        }

        .info-note-box {
            background: #eff4fb;
            border: 1px solid #dbeafe;
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 12.5px;
            color: var(--text-dark);
            line-height: 1.45;
            margin-top: 4px;
        }

        /* ===== MODAL ===== */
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
            gap: 13px;
        }

        .form-grid-2 {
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
            font-weight: 500;
            color: var(--text-dark);
            outline: none;
        }

        .form-control:focus { border-color: #885016; }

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
        @media (max-width: 1120px) {
            .academic-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 960px) {
            .profile-info-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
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

        @media (max-width: 640px) {
            .profile-card { flex-direction: column; gap: 14px; }
            .profile-info-grid { grid-template-columns: 1fr; }
            .transcript-badges-3 { grid-template-columns: 1fr; }
            .form-grid-2 { grid-template-columns: 1fr; }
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
                <a href="{{ route('dosen-pengajar.khs') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                    <span>Kartu Hasil Studi (KHS)</span>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen-pengajar.data-akademik') }}" class="nav-item active" aria-current="page">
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
                <h1 class="page-title-main">Data Akademik</h1>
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
                    <button type="button" class="notif-btn" id="notif-toggle-btn" title="Notifikasi Data Akademik">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <span class="notif-badge">1</span>
                    </button>

                    <div class="notif-popover" id="notif-popover">
                        <div class="notif-popover-title">
                            <span>Pembaruan Akademik</span>
                            <span style="font-size:11px; color:#15803d;">Aktif</span>
                        </div>
                        <div class="notif-item">
                            Data akademik periode <strong>2026/2027 Ganjil</strong> telah diperbarui per 15 Okt 2026.
                        </div>
                    </div>
                </div>

                <div class="header-user-profile" title="{{ $displayName }}">
                    <div class="header-avatar">{{ $badgeInitial }}</div>
                    <span class="header-user-name">{{ $badgeRole }}</span>
                </div>
            </div>
        </header>

        <div class="page-content">
            <!-- KARTU PROFIL AKADEMIK -->
            <section class="panel-card profile-card" aria-label="Profil Akademik">
                <div class="profile-avatar-lg">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>

                <div class="profile-main-col">
                    <div class="profile-head-row">
                        <h2 class="profile-title">Profil Akademik</h2>
                        <button type="button" class="btn-edit-profile" onclick="openProfileModal()">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                            <span>Edit / Detail Profil</span>
                        </button>
                    </div>

                    <div class="profile-info-grid">
                        <div class="profile-field">
                            <span class="pf-label">Nama</span>
                            <span class="pf-value" id="prof-name">{{ $displayName }}</span>
                        </div>
                        <div class="profile-field">
                            <span class="pf-label">NPM</span>
                            <span class="pf-value" id="prof-npm">{{ $profile['npm'] ?? '11523000' }}</span>
                        </div>
                        <div class="profile-field">
                            <span class="pf-label">Status Akademik</span>
                            <span class="status-pill-inline aktif" id="prof-status-badge" onclick="cycleAcademicStatus()" title="Klik untuk ubah status atau lihat detail">Aktif</span>
                        </div>

                        <div class="profile-field">
                            <span class="pf-label">Program Studi</span>
                            <span class="pf-value" id="prof-prodi">{{ $profile['prodi'] ?? 'S1 Sistem Informasi' }}</span>
                        </div>
                        <div class="profile-field">
                            <span class="pf-label">Semester</span>
                            <span class="pf-value" id="prof-semester">{{ $profile['semester'] ?? 7 }}</span>
                        </div>
                        <div class="profile-field">
                            <span class="pf-label">Dosen Wali</span>
                            <span class="pf-value" id="prof-dosen-wali">{{ $profile['dosen_wali'] ?? 'Hartanto Satyo Nugroho' }}</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- LOWER 2-COLUMN GRID -->
            <div class="academic-grid">
                <!-- LEFT COLUMN: RIWAYAT PENDIDIKAN + TRANSKRIP RINGKAS -->
                <div class="col-stack">
                    <!-- RIWAYAT PENDIDIKAN -->
                    <section class="panel-card" aria-label="Riwayat Pendidikan">
                        <div class="card-head">
                            <div class="card-title-wrap">
                                <span class="card-icon">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                                    </svg>
                                </span>
                                <h2 class="card-heading">Riwayat Pendidikan</h2>
                            </div>
                        </div>

                        <div class="edu-list" id="edu-history-list"></div>
                    </section>

                    <!-- TRANSKRIP RINGKAS -->
                    <section class="panel-card" aria-label="Transkrip Ringkas">
                        <div class="card-head">
                            <div class="card-title-wrap">
                                <span class="card-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                        <polyline points="14 2 14 8 20 8"/>
                                        <line x1="16" y1="13" x2="8" y2="13"/>
                                        <line x1="16" y1="17" x2="8" y2="17"/>
                                    </svg>
                                </span>
                                <h2 class="card-heading">Transkrip Ringkas</h2>
                            </div>

                            <div class="transcript-controls">
                                <select id="filter-transcript-semester" class="filter-select" aria-label="Filter Semester Transkrip">
                                    <option value="all" selected>Semua Semester</option>
                                    <option value="Semester 7">Semester 7</option>
                                    <option value="Semester 6">Semester 6</option>
                                    <option value="Semester 5">Semester 5</option>
                                </select>
                            </div>
                        </div>

                        <div class="transcript-badges-3">
                            <div class="t-badge-box">
                                <div class="t-badge-label">Total SKS Lulus</div>
                                <div class="t-badge-val" id="tr-sum-sks">22 SKS</div>
                            </div>
                            <div class="t-badge-box">
                                <div class="t-badge-label">IPK Kumulatif</div>
                                <div class="t-badge-val" id="tr-sum-ipk">3.90</div>
                            </div>
                            <div class="t-badge-box green">
                                <div class="t-badge-label">Predikat</div>
                                <div class="t-badge-val" id="tr-sum-predikat">Sangat Baik</div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="transcript-table">
                                <thead>
                                    <tr>
                                        <th onclick="sortTranscript('kode')">Kode MK <span class="sort-indicator" id="sort-kode"></span></th>
                                        <th onclick="sortTranscript('nama')">Mata Kuliah <span class="sort-indicator" id="sort-nama"></span></th>
                                        <th style="text-align:center;" onclick="sortTranscript('sks')">SKS <span class="sort-indicator" id="sort-sks"></span></th>
                                        <th style="text-align:center;" onclick="sortTranscript('nilai')">Nilai <span class="sort-indicator" id="sort-nilai"></span></th>
                                        <th onclick="sortTranscript('semester')">Semester <span class="sort-indicator" id="sort-semester"></span></th>
                                    </tr>
                                </thead>
                                <tbody id="transcript-table-body"></tbody>
                            </table>
                        </div>

                        <div class="transcript-footer">
                            <span id="transcript-count-info">Menampilkan 5 dari 7 mata kuliah</span>
                            <button type="button" class="btn-toggle-rows" id="btn-toggle-transcript" onclick="toggleShowAllTranscript()">Lihat Semua (7)</button>
                        </div>
                    </section>
                </div>

                <!-- RIGHT COLUMN: DATA MATA KULIAH + INFORMASI AKADEMIK -->
                <div class="col-stack">
                    <!-- DATA MATA KULIAH -->
                    <section class="panel-card" aria-label="Data Mata Kuliah">
                        <div class="card-head">
                            <div class="card-title-wrap">
                                <span class="card-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                        <polyline points="14 2 14 8 20 8"/>
                                        <line x1="8" y1="13" x2="16" y2="13"/>
                                    </svg>
                                </span>
                                <h2 class="card-heading">Data Mata Kuliah</h2>
                            </div>
                        </div>

                        <div class="mk-stats-body">
                            <div class="mk-stat-row">
                                <span class="mk-stat-left">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                        <polyline points="14 2 14 8 20 8"/>
                                    </svg>
                                    <span>Mata Kuliah Diambil:</span>
                                </span>
                                <span class="mk-stat-val" id="mk-stat-taken">7</span>
                            </div>

                            <div class="mk-stat-row">
                                <span class="mk-stat-left">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                                    </svg>
                                    <span>SKS Kumulatif:</span>
                                </span>
                                <span class="mk-stat-val" id="mk-stat-sks">22</span>
                            </div>

                            <div class="mk-stat-row">
                                <span class="mk-stat-left" style="padding-left:28px;">
                                    <span>SKS Maksimal:</span>
                                </span>
                                <div class="info-tooltip-wrap" id="sks-max-tooltip-wrap">
                                    <span class="mk-stat-val" style="font-size:13.5px; color:#475569;">24 SKS</span>
                                    <button type="button" class="info-circle-btn" onclick="toggleSksInfoTooltip()" aria-label="Informasi SKS Maksimal">i</button>
                                    <div class="info-tooltip-box" id="sks-max-tooltip-box">
                                        {{ $payload['course_stats']['sks_maks_info'] ?? 'Batas maksimal 24 SKS per semester berlaku untuk IPK di atas 3.50.' }}
                                    </div>
                                </div>
                            </div>

                            <div class="mk-stat-row">
                                <span class="mk-stat-left" style="padding-left:28px;">
                                    <span>{{ $payload['course_stats']['batas_studi'] ?? '14 Semester' }}</span>
                                </span>
                            </div>
                        </div>
                    </section>

                    <!-- INFORMASI AKADEMIK -->
                    <section class="panel-card" aria-label="Informasi Akademik">
                        <div class="card-head">
                            <div class="card-title-wrap">
                                <span class="card-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <line x1="12" y1="16" x2="12" y2="12"/>
                                        <line x1="12" y1="8" x2="12.01" y2="8"/>
                                    </svg>
                                </span>
                                <h2 class="card-heading">Informasi Akademik</h2>
                            </div>
                        </div>

                        <div class="academic-info-body">
                            <div class="status-check-row">
                                <span class="status-check-pill">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                </span>
                                <div class="info-kv-line">
                                    <span class="lbl">Status:</span><br>
                                    <span id="info-academic-status">{{ $payload['academic_info']['status'] ?? 'Aktif – Semester Ganjil 2026/2027' }}</span>
                                </div>
                            </div>

                            <div class="info-kv-line">
                                <span class="lbl">Periode Akademik:</span>
                                <span id="info-periode">{{ $payload['academic_info']['periode_akademik'] ?? '2026/2027 Ganjil' }}</span>
                            </div>

                            <div class="info-kv-line">
                                <span class="lbl">Batas Studi:</span>
                                <span>{{ $payload['academic_info']['batas_studi'] ?? '14 Semester' }}</span>
                            </div>

                            <div class="info-note-box">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="2" style="flex-shrink:0; margin-top:1px;">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="12" y1="16" x2="12" y2="12"/>
                                    <line x1="12" y1="8" x2="12.01" y2="8"/>
                                </svg>
                                <div>
                                    <strong>Keterangan:</strong><br>
                                    <span>{{ $payload['academic_info']['keterangan'] ?? 'Data akademik terkini per 15 Okt 2026' }}</span>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <!-- MODAL DETAIL / EDIT PROFIL & RIWAYAT -->
    <div class="modal-backdrop" id="akademik-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title-text">
        <div class="modal-dialog">
            <div class="modal-head">
                <h3 class="modal-title" id="modal-title-text">Detail</h3>
                <button type="button" class="modal-close-btn" onclick="closeAkademikModal()" aria-label="Tutup">&times;</button>
            </div>
            <div class="modal-body" id="akademik-modal-body"></div>
            <div class="modal-foot" id="akademik-modal-foot"></div>
        </div>
    </div>

    <!-- TOAST CONTAINER -->
    <div class="toast-container" id="toast-container" aria-live="polite"></div>

    <script>
        (function () {
            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const INITIAL = @json($payload);

            const state = {
                profile: INITIAL.profile || {},
                educationHistory: Array.isArray(INITIAL.education_history) ? INITIAL.education_history : [],
                transcriptItems: Array.isArray(INITIAL.transcript_items) ? INITIAL.transcript_items : [],
                transcriptSummary: INITIAL.transcript_summary || { total_sks_lulus: 22, ipk_kumulatif: 3.90, predikat: 'Sangat Baik' },
                semesterFilter: 'all',
                search: '',
                sortBy: null,
                sortDir: 'asc',
                showAllTranscript: false
            };

            const searchInputEl = document.getElementById('global-search-input');
            const searchClearBtn = document.getElementById('search-clear-btn');
            const filterSemEl = document.getElementById('filter-transcript-semester');
            const eduListEl = document.getElementById('edu-history-list');
            const tbodyEl = document.getElementById('transcript-table-body');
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

            function renderProfileCard() {
                const p = state.profile;
                document.getElementById('prof-name').textContent = p.name || 'Dosen Pengajar';
                document.getElementById('prof-npm').textContent = p.npm || '11523000';
                document.getElementById('prof-prodi').textContent = p.prodi || 'S1 Sistem Informasi';
                document.getElementById('prof-semester').textContent = p.semester || 7;
                document.getElementById('prof-dosen-wali').textContent = p.dosen_wali || 'Hartanto Satyo Nugroho';

                const statusText = p.status_akademik || 'Aktif';
                const badgeEl = document.getElementById('prof-status-badge');
                badgeEl.textContent = statusText;
                badgeEl.className = 'status-pill-inline ' + statusText.toLowerCase();

                document.getElementById('info-academic-status').textContent =
                    `${statusText} – Semester Ganjil 2026/2027`;
            }

            function renderEducationHistory() {
                const q = state.search.trim().toLowerCase();
                const filteredEdu = q
                    ? state.educationHistory.filter(e =>
                        [e.judul, e.detail_line, e.institusi].some(v => String(v || '').toLowerCase().includes(q))
                    )
                    : state.educationHistory;

                if (filteredEdu.length === 0) {
                    eduListEl.innerHTML = `<div style="font-size:12.5px; color:#64748b; padding:8px 4px;">Tidak ada riwayat pendidikan yang cocok dengan pencarian.</div>`;
                    return;
                }

                eduListEl.innerHTML = filteredEdu.map(e => `
                    <div class="edu-item" onclick="openEducationModal(${e.id})" role="button" tabindex="0">
                        <div>
                            <div class="edu-title">
                                <span class="edu-dot"></span>
                                <span>${esc(e.judul)}</span>
                            </div>
                            <div class="edu-sub">${esc(e.detail_line)}</div>
                        </div>
                        <svg class="edu-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </div>
                `).join('');
            }

            function getFilteredTranscript() {
                const q = state.search.trim().toLowerCase();
                let list = state.transcriptItems.filter(t => {
                    if (state.semesterFilter !== 'all' && String(t.semester).toLowerCase() !== state.semesterFilter.toLowerCase()) {
                        return false;
                    }
                    if (q) {
                        const hit = [t.kode, t.nama, t.nilai, t.semester]
                            .some(v => String(v || '').toLowerCase().includes(q));
                        if (!hit) return false;
                    }
                    return true;
                });

                if (state.sortBy) {
                    const key = state.sortBy;
                    const dir = state.sortDir === 'asc' ? 1 : -1;
                    list = [...list].sort((a, b) => {
                        if (key === 'sks') return ((Number(a.sks) || 0) - (Number(b.sks) || 0)) * dir;
                        return String(a[key] || '').localeCompare(String(b[key] || '')) * dir;
                    });
                }

                return list;
            }

            function renderTranscript() {
                const filtered = getFilteredTranscript();
                const isFiltered = state.semesterFilter !== 'all' || state.search.trim() !== '';

                // Update 3 summary badges & Data Mata Kuliah card
                const sksSum = filtered.reduce((s, r) => s + (Number(r.sks) || 0), 0);
                const pointSum = filtered.reduce((s, r) => s + ((Number(r.sks) || 0) * (Number(r.bobot) || 0)), 0);
                const computedIpk = sksSum > 0 ? pointSum / sksSum : 0;

                const shownSks = isFiltered ? sksSum : state.transcriptSummary.total_sks_lulus;
                const shownIpk = isFiltered ? computedIpk : Number(state.transcriptSummary.ipk_kumulatif);
                const shownPredikat = shownIpk >= 3.51 ? 'Sangat Baik' : (shownIpk >= 3.00 ? 'Baik' : 'Cukup');

                document.getElementById('tr-sum-sks').textContent = `${shownSks} SKS`;
                document.getElementById('tr-sum-ipk').textContent = shownIpk.toFixed(2);
                document.getElementById('tr-sum-predikat').textContent = shownPredikat;

                document.getElementById('mk-stat-taken').textContent = filtered.length;
                document.getElementById('mk-stat-sks').textContent = shownSks;

                // Update sort indicators
                ['kode', 'nama', 'sks', 'nilai', 'semester'].forEach(col => {
                    const el = document.getElementById(`sort-${col}`);
                    if (!el) return;
                    el.textContent = state.sortBy === col ? (state.sortDir === 'asc' ? '▲' : '▼') : '';
                });

                const toggleBtn = document.getElementById('btn-toggle-transcript');
                if (filtered.length <= 5) {
                    toggleBtn.style.display = 'none';
                } else {
                    toggleBtn.style.display = 'inline-block';
                    toggleBtn.textContent = state.showAllTranscript ? 'Ringkas (5)' : `Lihat Semua (${filtered.length})`;
                }

                if (filtered.length === 0) {
                    tbodyEl.innerHTML = `
                        <tr>
                            <td colspan="5" style="text-align:center; padding:26px; color:#64748b;">
                                Tidak ada mata kuliah pada transkrip yang cocok dengan filter saat ini.
                            </td>
                        </tr>`;
                    document.getElementById('transcript-count-info').textContent = 'Menampilkan 0 mata kuliah';
                    return;
                }

                const visible = state.showAllTranscript ? filtered : filtered.slice(0, 5);
                tbodyEl.innerHTML = visible.map(r => `
                    <tr>
                        <td class="td-kode">${esc(r.kode)}</td>
                        <td class="td-mk">${esc(r.nama)}</td>
                        <td class="td-num">${Number(r.sks) || 0}</td>
                        <td class="td-num">${esc(r.nilai)}</td>
                        <td>${esc(r.semester)}</td>
                    </tr>
                `).join('');

                document.getElementById('transcript-count-info').textContent =
                    `Menampilkan ${visible.length} dari ${filtered.length} mata kuliah`;
            }

            function renderAll() {
                renderProfileCard();
                renderEducationHistory();
                renderTranscript();
            }

            window.sortTranscript = function (col) {
                if (state.sortBy === col) {
                    state.sortDir = state.sortDir === 'asc' ? 'desc' : 'asc';
                } else {
                    state.sortBy = col;
                    state.sortDir = 'asc';
                }
                renderTranscript();
            };

            window.toggleShowAllTranscript = function () {
                state.showAllTranscript = !state.showAllTranscript;
                renderTranscript();
            };

            window.cycleAcademicStatus = function () {
                const cycle = ['Aktif', 'Cuti', 'Nonaktif'];
                const idx = cycle.indexOf(state.profile.status_akademik || 'Aktif');
                state.profile.status_akademik = cycle[(idx + 1) % cycle.length];
                renderProfileCard();
                showToast(`Status Akademik diperbarui menjadi ${state.profile.status_akademik}.`, 'info');
            };

            window.toggleSksInfoTooltip = function () {
                document.getElementById('sks-max-tooltip-wrap').classList.toggle('open');
            };

            window.openEducationModal = function (id) {
                const edu = state.educationHistory.find(e => e.id === id);
                if (!edu) return;

                document.getElementById('modal-title-text').textContent = `Rincian Riwayat Pendidikan (${edu.jenjang})`;
                document.getElementById('akademik-modal-body').innerHTML = `
                    <div style="padding:14px 16px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px;">
                        <div style="font-size:11.5px; font-weight:700; color:#885016;">${esc(edu.jenjang)} &bull; ${esc(edu.periode)}</div>
                        <div style="font-size:16px; font-weight:800; color:#0f172a; margin-top:2px;">${esc(edu.judul)}</div>
                        <div style="font-size:12.5px; color:#475569; margin-top:2px;">${esc(edu.institusi)}</div>
                    </div>

                    <div class="form-grid-2">
                        <div style="padding:10px 12px; border:1px solid #e2e8f0; border-radius:10px;">
                            <div style="font-size:11px; color:#64748b; font-weight:600;">Status Studi</div>
                            <div style="font-size:13.5px; font-weight:800; color:#0f172a; margin-top:2px;">${esc(edu.status)}</div>
                        </div>
                        <div style="padding:10px 12px; border:1px solid #e2e8f0; border-radius:10px;">
                            <div style="font-size:11px; color:#64748b; font-weight:600;">Capaian / Nilai</div>
                            <div style="font-size:13.5px; font-weight:800; color:#15803d; margin-top:2px;">${esc(edu.nilai_akhir)}</div>
                        </div>
                    </div>

                    <div style="padding:12px 14px; background:#eff6ff; border:1px solid #bfdbfe; border-radius:10px; font-size:12.5px; color:#1e3a8a; line-height:1.5;">
                        <div><strong>Akreditasi:</strong> ${esc(edu.akreditasi)}</div>
                        <div style="margin-top:4px;"><strong>Catatan:</strong> ${esc(edu.catatan)}</div>
                    </div>
                `;
                document.getElementById('akademik-modal-foot').innerHTML = `
                    <button type="button" class="btn-modal btn-modal-outline" onclick="closeAkademikModal()">Tutup</button>
                `;
                document.getElementById('akademik-modal').classList.add('open');
            };

            window.openProfileModal = function () {
                const p = state.profile;
                document.getElementById('modal-title-text').textContent = 'Detail & Edit Profil Akademik';
                document.getElementById('akademik-modal-body').innerHTML = `
                    <div class="form-grid-2">
                        <div class="form-field">
                            <label>Nama Lengkap</label>
                            <input type="text" class="form-control" value="${esc(p.name)}" readonly style="background:#f8fafc;">
                        </div>
                        <div class="form-field">
                            <label>NPM</label>
                            <input type="text" class="form-control" value="${esc(p.npm)}" readonly style="background:#f8fafc;">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-field">
                            <label for="edit-prodi">Program Studi</label>
                            <input type="text" id="edit-prodi" class="form-control" value="${esc(p.prodi || 'S1 Sistem Informasi')}">
                        </div>
                        <div class="form-field">
                            <label for="edit-semester">Semester Berjalan</label>
                            <input type="number" id="edit-semester" class="form-control" min="1" max="14" value="${Number(p.semester) || 7}">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-field">
                            <label for="edit-status">Status Akademik</label>
                            <select id="edit-status" class="form-control">
                                ${['Aktif', 'Cuti', 'Nonaktif'].map(st =>
                                    `<option value="${st}" ${(p.status_akademik || 'Aktif') === st ? 'selected' : ''}>${st}</option>`
                                ).join('')}
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="edit-dosen-wali">Dosen Wali</label>
                            <input type="text" id="edit-dosen-wali" class="form-control" value="${esc(p.dosen_wali || 'Hartanto Satyo Nugroho')}">
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="edit-konsentrasi">Konsentrasi / Peminatan</label>
                        <input type="text" id="edit-konsentrasi" class="form-control" value="${esc(p.konsentrasi || 'Enterprise Information Systems')}">
                    </div>
                `;
                document.getElementById('akademik-modal-foot').innerHTML = `
                    <button type="button" class="btn-modal btn-modal-outline" onclick="closeAkademikModal()">Batal</button>
                    <button type="button" class="btn-modal btn-modal-primary" onclick="saveProfileModal()">Simpan Perubahan</button>
                `;
                document.getElementById('akademik-modal').classList.add('open');
            };

            window.saveProfileModal = async function () {
                const payload = {
                    prodi: document.getElementById('edit-prodi')?.value.trim() || 'S1 Sistem Informasi',
                    semester: Number(document.getElementById('edit-semester')?.value) || 7,
                    status_akademik: document.getElementById('edit-status')?.value || 'Aktif',
                    dosen_wali: document.getElementById('edit-dosen-wali')?.value.trim() || 'Hartanto Satyo Nugroho',
                    konsentrasi: document.getElementById('edit-konsentrasi')?.value.trim() || ''
                };

                try {
                    const res = await fetch('/api/dosen-pengajar/data-akademik/profile', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        body: JSON.stringify(payload)
                    });
                    if (!res.ok) throw new Error('Gagal menyimpan profil.');

                    Object.assign(state.profile, payload);
                    renderProfileCard();
                    closeAkademikModal();
                    showToast('Profil akademik berhasil diperbarui.', 'success');
                } catch (err) {
                    showToast('Gagal memperbarui profil akademik.', 'error');
                }
            };

            window.closeAkademikModal = function () {
                document.getElementById('akademik-modal').classList.remove('open');
            };

            document.getElementById('akademik-modal').addEventListener('click', function (e) {
                if (e.target === this) closeAkademikModal();
            });

            filterSemEl.addEventListener('change', function () {
                state.semesterFilter = this.value;
                renderTranscript();
            });

            searchInputEl.addEventListener('input', function () {
                state.search = this.value;
                searchClearBtn.classList.toggle('visible', this.value.length > 0);
                renderEducationHistory();
                renderTranscript();
            });

            searchClearBtn.addEventListener('click', function () {
                searchInputEl.value = '';
                state.search = '';
                searchClearBtn.classList.remove('visible');
                renderEducationHistory();
                renderTranscript();
            });

            notifBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                notifPopover.classList.toggle('open');
            });

            document.addEventListener('click', function (e) {
                if (!notifPopover.contains(e.target) && !notifBtn.contains(e.target)) {
                    notifPopover.classList.remove('open');
                }
                const tooltipWrap = document.getElementById('sks-max-tooltip-wrap');
                if (tooltipWrap && !tooltipWrap.contains(e.target)) {
                    tooltipWrap.classList.remove('open');
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeAkademikModal();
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
