<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengaturan - SI-AKAD | Institut Informatika & Komputer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --color-sidebar-bg: #0e2954;
            --color-sidebar-hover: rgba(255, 255, 255, 0.08);
            --color-sidebar-active-border: rgba(255, 255, 255, 0.55);
            --color-sidebar-text: #e2e8f0;
            --color-primary-blue: #0d6efd;
            --color-bg-page: #f8fafc;
            --color-border: #e2e8f0;
            --color-text-dark: #1e293b;
            --color-text-muted: #64748b;
            --color-success: #10b981;
            --color-danger: #ef4444;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--color-bg-page);
            color: var(--color-text-dark);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ========================================================
           SIDEBAR
           ======================================================== */
        .sidebar {
            width: 270px;
            background-color: var(--color-sidebar-bg);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            min-height: 100vh;
            position: sticky;
            top: 0;
            padding: 24px 16px 20px 16px;
            z-index: 50;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.08);
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 10px 24px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
            text-decoration: none;
            color: #ffffff;
        }

        .brand-logo-wrap { width: 44px; height: 44px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
        .brand-text-col { display: flex; flex-direction: column; }
        .brand-title { font-size: 19px; font-weight: 800; letter-spacing: 0.5px; color: #ffffff; line-height: 1.2; }
        .brand-sub1 { font-size: 11px; font-weight: 600; color: rgba(255, 255, 255, 0.85); line-height: 1.3; }
        .brand-sub2 { font-size: 9.5px; font-weight: 400; color: rgba(255, 255, 255, 0.65); line-height: 1.2; }

        .nav-menu { display: flex; flex-direction: column; gap: 6px; list-style: none; flex: 1; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 8px;
            color: var(--color-sidebar-text);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .nav-item:hover { background-color: var(--color-sidebar-hover); color: #ffffff; }
        .nav-item.active {
            background-color: rgba(255, 255, 255, 0.12);
            border-color: var(--color-sidebar-active-border);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        }

        .nav-icon { width: 18px; height: 18px; flex-shrink: 0; stroke-width: 1.8; opacity: 0.9; }

        .sidebar-footer { margin-top: auto; padding-top: 16px; border-top: 1px solid rgba(255, 255, 255, 0.1); }
        .btn-logout-sidebar {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 8px;
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.25);
            color: #fecaca;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-logout-sidebar:hover { background: rgba(239, 68, 68, 0.25); color: #ffffff; }

        /* ========================================================
           MAIN WORKSPACE
           ======================================================== */
        .main-wrapper { flex: 1; display: flex; flex-direction: column; min-width: 0; background-color: #f8fafc; }

        .top-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 32px;
            background-color: #ffffff;
            border-bottom: 1px solid var(--color-border);
            gap: 16px;
            flex-wrap: wrap;
        }

        .header-left { display: flex; align-items: center; gap: 16px; }
        .header-avatar-circle {
            width: 52px; height: 52px; border-radius: 50%;
            background: linear-gradient(135deg, #93c5fd 0%, #60a5fa 100%);
            display: flex; align-items: center; justify-content: center;
            color: #1e3a8a; flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(96, 165, 250, 0.3);
        }

        .header-title-group { display: flex; flex-direction: column; }
        .header-welcome { font-size: 12px; font-weight: 500; color: var(--color-text-muted); margin-bottom: 2px; }
        .header-title { font-size: 23px; font-weight: 800; color: #0f172a; letter-spacing: -0.4px; line-height: 1.2; }
        .header-subtitle { font-size: 12.5px; color: var(--color-text-muted); margin-top: 3px; }

        .header-right { display: flex; align-items: center; gap: 16px; }
        .header-search { position: relative; width: 290px; }
        .header-search svg {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            width: 16px; height: 16px; color: #94a3b8; pointer-events: none;
        }
        .header-search input {
            width: 100%; padding: 9px 14px 9px 38px;
            border: 1px solid #e2e8f0; border-radius: 999px;
            background-color: #f8fafc; font-family: inherit; font-size: 12.5px;
            color: var(--color-text-dark); outline: none; transition: all 0.2s;
        }
        .header-search input:focus {
            background-color: #ffffff; border-color: var(--color-primary-blue);
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
        }

        .notif-btn {
            position: relative; width: 40px; height: 40px; border-radius: 50%;
            border: 1px solid #e2e8f0; background: #ffffff;
            display: flex; align-items: center; justify-content: center;
            color: #475569; cursor: pointer; transition: all 0.2s;
        }
        .notif-btn:hover { background: #f1f5f9; color: #0f172a; }
        .notif-badge {
            position: absolute; top: -3px; right: -3px; width: 18px; height: 18px;
            border-radius: 50%; background: #ef4444; color: #ffffff;
            font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center;
            border: 2px solid #ffffff;
        }

        .profile-pill {
            display: flex; align-items: center; gap: 10px;
            padding: 5px 14px 5px 6px; border-radius: 999px;
            background: #f8fafc; border: 1px solid #e2e8f0;
        }
        .profile-initials {
            width: 32px; height: 32px; border-radius: 50%;
            background: #0e2954; color: #ffffff; font-size: 12px; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }
        .profile-name { font-size: 12.5px; font-weight: 600; color: #1e293b; }

        /* ========================================================
           PAGE CONTENT
           ======================================================== */
        .page-content {
            padding: 24px 32px 40px 32px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* TABS */
        .settings-tabs {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .settings-tab-btn {
            padding: 10px 20px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .settings-tab-btn:hover { background: #f1f5f9; border-color: #94a3b8; }
        .settings-tab-btn.active {
            background: #0e2954;
            color: #ffffff;
            border-color: #0e2954;
            box-shadow: 0 3px 10px rgba(14, 41, 84, 0.18);
        }

        /* SETTINGS CARDS */
        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            align-items: start;
        }

        .settings-card {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .settings-card-title {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 2px;
        }

        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-inline {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .form-label { font-size: 13px; font-weight: 600; color: #1e293b; }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            color: #0f172a;
            outline: none;
            background: #ffffff;
            transition: all 0.15s;
        }
        .form-control:focus { border-color: #0e2954; box-shadow: 0 0 0 3px rgba(14, 41, 84, 0.1); }

        /* FEATURE TOGGLE ROWS */
        .feature-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 6px 0;
        }
        .feature-left {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            font-weight: 500;
            color: #1e293b;
        }
        .feature-check {
            width: 17px;
            height: 17px;
            accent-color: #16a34a;
            cursor: pointer;
        }

        /* SWITCH */
        .switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
            flex-shrink: 0;
        }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background-color: #cbd5e1;
            transition: 0.2s;
            border-radius: 999px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: #ffffff;
            transition: 0.2s;
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }
        .switch input:checked + .slider { background-color: #16a34a; }
        .switch input:checked + .slider:before { transform: translateX(20px); }

        /* FOOTER BUTTONS */
        .settings-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 4px;
        }

        .btn-primary-navy {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 22px; background-color: #0e2954; color: #ffffff;
            border: none; border-radius: 10px; font-family: inherit;
            font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.2s;
            box-shadow: 0 3px 10px rgba(14, 41, 84, 0.18);
        }
        .btn-primary-navy:hover { background-color: #163b75; transform: translateY(-1px); }

        .btn-outline {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 20px; background-color: #ffffff; color: #1e293b;
            border: 1px solid #cbd5e1; border-radius: 10px; font-family: inherit;
            font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
        }
        .btn-outline:hover { background-color: #f1f5f9; border-color: #94a3b8; }

        .tab-panel { display: none; flex-direction: column; gap: 20px; }
        .tab-panel.active { display: flex; }

        /* TOAST */
        .toast-container { position: fixed; bottom: 24px; right: 24px; z-index: 200; display: flex; flex-direction: column; gap: 10px; }
        .toast {
            padding: 12px 18px; border-radius: 10px; font-size: 13px; font-weight: 600; color: #ffffff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15); animation: slideIn 0.25s ease-out;
        }
        .toast.success { background: #059669; }
        .toast.error { background: #dc2626; }
        @keyframes slideIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }

        @media (max-width: 1024px) {
            .settings-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; min-height: auto; position: static; padding: 16px; }
            .nav-menu { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 6px; }
            .header-search { width: 100%; }
            .page-content { padding: 20px 16px; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand-header">
            <div class="brand-logo-wrap">
                <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" width="40" height="40">
                    <path d="M12 30C12 30 25 38 50 38C75 38 88 30 88 30C88 30 92 68 50 94C8 68 12 30 12 30Z" fill="#ffffff" fill-opacity="0.12"/>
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
                <span class="brand-sub2">Institut Informatika & Komputer</span>
            </div>
        </a>

        <ul class="nav-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.users.index') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <span>Manajemen Pengguna</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.master-data') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                    <span>Master Data Akademik</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.schedules.index') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span>Jadwal Kuliah & Ujian</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.lecturer-assignments.index') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <rect x="3" y="3" width="7" height="7"/>
                        <rect x="14" y="3" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/>
                        <rect x="3" y="14" width="7" height="7"/>
                    </svg>
                    <span>Penugasan Dosen</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.krs-khs.index') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    <span>KRS & KHS</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.announcements.index') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <span>Pengumuman</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.audit-logs.index') }}" class="nav-item">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                    <span>Audit Log</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.settings.index') }}" class="nav-item active">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                    <span>Pengaturan</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <button type="button" class="btn-logout-sidebar" onclick="handleLogout()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span>Keluar</span>
            </button>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">
        <header class="top-header">
            <div class="header-left">
                <div class="header-avatar-circle">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
                <div class="header-title-group">
                    <span class="header-welcome">Selamat Datang, Admin</span>
                    <h1 class="header-title">Pengaturan</h1>
                    <p class="header-subtitle">Kelola konfigurasi sistem, akun, dan preferensi aplikasi</p>
                </div>
            </div>

            <div class="header-right">
                <div class="header-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" id="searchInput" placeholder="Cari pengaturan...">
                </div>

                <button class="notif-btn" type="button" title="Notifikasi">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <span class="notif-badge">1</span>
                </button>

                <div class="profile-pill">
                    <div class="profile-initials">AA</div>
                    <span class="profile-name">Admin Akademik</span>
                </div>
            </div>
        </header>

        <main class="page-content">
            <!-- SETTINGS TABS -->
            <div class="settings-tabs">
                <button type="button" class="settings-tab-btn" onclick="switchTab('profil', this)">Profil Admin</button>
                <button type="button" class="settings-tab-btn active" onclick="switchTab('konfigurasi', this)">Konfigurasi Sistem</button>
                <button type="button" class="settings-tab-btn" onclick="switchTab('keamanan', this)">Keamanan</button>
                <button type="button" class="settings-tab-btn" onclick="switchTab('notifikasi', this)">Notifikasi</button>
                <button type="button" class="settings-tab-btn" onclick="switchTab('tahun', this)">Tahun Akademik</button>
            </div>

            <form id="settingsForm" onsubmit="saveSettings(event)">
                <!-- TAB: KONFIGURASI SISTEM -->
                <div class="tab-panel active" id="panel-konfigurasi">
                    <div class="settings-grid">
                        <div class="settings-card">
                            <h2 class="settings-card-title">Konfigurasi Umum</h2>

                            <div class="form-group">
                                <label class="form-label" for="sysName">Nama Sistem</label>
                                <input type="text" class="form-control" id="sysName" placeholder="Sistem Informasi Akademik (SI-AKAD)">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="instName">Nama Institusi</label>
                                <input type="text" class="form-control" id="instName" placeholder="Institut Informatika & Komputer">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="contactEmail">Email Kontak</label>
                                <input type="email" class="form-control" id="contactEmail" placeholder="info@siakad.ac.id">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="activeYear">Tahun Ajaran Aktif</label>
                                <select class="form-control" id="activeYear">
                                    <option value="">-- Pilih Tahun Ajaran --</option>
                                    <option value="2024/2025 - Ganjil">2024/2025 - Ganjil</option>
                                    <option value="2024/2025 - Genap">2024/2025 - Genap</option>
                                    <option value="2025/2026 - Ganjil">2025/2026 - Ganjil</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="systemStatus">Status Sistem</label>
                                <select class="form-control" id="systemStatus">
                                    <option value="Aktif">Aktif (Dapat Diakses)</option>
                                    <option value="Maintenance">Pemeliharaan (Maintenance)</option>
                                </select>
                            </div>
                        </div>

                        <div class="settings-card">
                            <h2 class="settings-card-title">Pengaturan Akses &amp; Fitur</h2>

                            <div class="form-group">
                                <label class="form-label" for="krsPeriod">Batas Pengisian KRS</label>
                                <input type="text" class="form-control" id="krsPeriod" placeholder="Contoh: 16 Juni 2025 - 27 Juni 2025">
                            </div>

                            <div class="feature-row">
                                <label class="feature-left">
                                    <input type="checkbox" class="feature-check" id="chkInputNilai" onchange="syncToggle('chkInputNilai', 'swInputNilai')">
                                    <span>Izinkan Dosen Menginput Nilai</span>
                                </label>
                                <label class="switch">
                                    <input type="checkbox" id="swInputNilai" onchange="syncToggle('swInputNilai', 'chkInputNilai')">
                                    <span class="slider"></span>
                                </label>
                            </div>

                            <div class="feature-row">
                                <label class="feature-left">
                                    <input type="checkbox" class="feature-check" id="chkIsiKrs" onchange="syncToggle('chkIsiKrs', 'swIsiKrs')">
                                    <span>Izinkan Mahasiswa Mengisi KRS</span>
                                </label>
                                <label class="switch">
                                    <input type="checkbox" id="swIsiKrs" onchange="syncToggle('swIsiKrs', 'chkIsiKrs')">
                                    <span class="slider"></span>
                                </label>
                            </div>

                            <div class="feature-row">
                                <label class="feature-left">
                                    <input type="checkbox" class="feature-check" id="chkEmailNotif" onchange="syncToggle('chkEmailNotif', 'swEmailNotif')">
                                    <span>Kirim Notifikasi Email Otomatis</span>
                                </label>
                                <label class="switch">
                                    <input type="checkbox" id="swEmailNotif" onchange="syncToggle('swEmailNotif', 'chkEmailNotif')">
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB: PROFIL ADMIN -->
                <div class="tab-panel" id="panel-profil">
                    <div class="settings-card" style="max-width: 640px;">
                        <h2 class="settings-card-title">Profil Admin</h2>
                        <div class="form-group">
                            <label class="form-label" for="adminName">Nama Lengkap</label>
                            <input type="text" class="form-control" id="adminName" placeholder="Masukkan nama admin">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="adminEmail">Email</label>
                            <input type="email" class="form-control" id="adminEmail" placeholder="Masukkan email admin">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="adminPhone">Nomor Telepon</label>
                            <input type="text" class="form-control" id="adminPhone" placeholder="Masukkan nomor telepon">
                        </div>
                    </div>
                </div>

                <!-- TAB: KEAMANAN -->
                <div class="tab-panel" id="panel-keamanan">
                    <div class="settings-card" style="max-width: 640px;">
                        <h2 class="settings-card-title">Keamanan Akun &amp; Sesi</h2>
                        <div class="form-group">
                            <label class="form-label" for="oldPass">Kata Sandi Saat Ini</label>
                            <input type="password" class="form-control" id="oldPass" placeholder="••••••••">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="newPass">Kata Sandi Baru</label>
                            <input type="password" class="form-control" id="newPass" placeholder="Minimal 8 karakter">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="confirmPass">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" class="form-control" id="confirmPass" placeholder="Ulangi kata sandi baru">
                        </div>
                    </div>
                </div>

                <!-- TAB: NOTIFIKASI -->
                <div class="tab-panel" id="panel-notifikasi">
                    <div class="settings-card" style="max-width: 640px;">
                        <h2 class="settings-card-title">Preferensi Notifikasi</h2>
                        <div class="feature-row">
                            <span class="feature-left">Notifikasi Pengajuan KRS Baru</span>
                            <label class="switch">
                                <input type="checkbox" id="notifKrs">
                                <span class="slider"></span>
                            </label>
                        </div>
                        <div class="feature-row">
                            <span class="feature-left">Peringatan Gagal Login Mencurigakan</span>
                            <label class="switch">
                                <input type="checkbox" id="notifSecurity">
                                <span class="slider"></span>
                            </label>
                        </div>
                        <div class="feature-row">
                            <span class="feature-left">Pengingat Batas Input Nilai Dosen</span>
                            <label class="switch">
                                <input type="checkbox" id="notifGrade">
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- TAB: TAHUN AKADEMIK -->
                <div class="tab-panel" id="panel-tahun">
                    <div class="settings-card" style="max-width: 640px;">
                        <h2 class="settings-card-title">Parameter Tahun Akademik</h2>
                        <div class="form-group">
                            <label class="form-label" for="maxSks">Batas Maksimal SKS per Semester</label>
                            <input type="number" min="1" max="24" class="form-control" id="maxSks" placeholder="24">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="minAttendance">Minimal Persentase Kehadiran Ujian (%)</label>
                            <input type="number" min="0" max="100" class="form-control" id="minAttendance" placeholder="75">
                        </div>
                    </div>
                </div>

                <!-- ACTION BUTTONS -->
                <div class="settings-actions">
                    <button type="button" class="btn-outline" onclick="resetForm()">Batal</button>
                    <button type="submit" class="btn-primary-navy">Simpan Perubahan</button>
                </div>
            </form>
        </main>
    </div>

    <div class="toast-container" id="toastContainer"></div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        function switchTab(tabKey, btnEl) {
            document.querySelectorAll('.settings-tab-btn').forEach(b => b.classList.remove('active'));
            btnEl.classList.add('active');

            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            document.getElementById('panel-' + tabKey).classList.add('active');
        }

        function syncToggle(sourceId, targetId) {
            document.getElementById(targetId).checked = document.getElementById(sourceId).checked;
        }

        function resetForm() {
            document.getElementById('settingsForm').reset();
            loadSettings();
            showToast('Perubahan dibatalkan.', 'success');
        }

        async function loadSettings() {
            try {
                const res = await fetch('/api/admin/settings', {
                    headers: { 'Accept': 'application/json' }
                });
                const result = await res.json();
                if (result.success && result.flat) {
                    const f = result.flat;
                    if (f.system_name && document.getElementById('sysName')) document.getElementById('sysName').value = f.system_name;
                    if (f.institution_name && document.getElementById('instName')) document.getElementById('instName').value = f.institution_name;
                    if (f.contact_email && document.getElementById('contactEmail')) document.getElementById('contactEmail').value = f.contact_email;
                    if (f.active_academic_year && document.getElementById('activeYear')) document.getElementById('activeYear').value = f.active_academic_year;
                    if (f.system_status && document.getElementById('systemStatus')) document.getElementById('systemStatus').value = f.system_status;
                    if (f.krs_period_dates && document.getElementById('krsPeriod')) document.getElementById('krsPeriod').value = f.krs_period_dates;

                    if (f.allow_grade_submission !== undefined) {
                        const val = (f.allow_grade_submission === true || f.allow_grade_submission === '1' || f.allow_grade_submission === 1);
                        if (document.getElementById('swInputNilai')) document.getElementById('swInputNilai').checked = val;
                        if (document.getElementById('chkInputNilai')) document.getElementById('chkInputNilai').checked = val;
                    }
                    if (f.allow_krs_submission !== undefined) {
                        const val = (f.allow_krs_submission === true || f.allow_krs_submission === '1' || f.allow_krs_submission === 1);
                        if (document.getElementById('swIsiKrs')) document.getElementById('swIsiKrs').checked = val;
                        if (document.getElementById('chkIsiKrs')) document.getElementById('chkIsiKrs').checked = val;
                    }
                    if (f.send_email_notifications !== undefined) {
                        const val = (f.send_email_notifications === true || f.send_email_notifications === '1' || f.send_email_notifications === 1);
                        if (document.getElementById('swEmailNotif')) document.getElementById('swEmailNotif').checked = val;
                        if (document.getElementById('chkEmailNotif')) document.getElementById('chkEmailNotif').checked = val;
                    }
                    if (f.notif_krs !== undefined && document.getElementById('notifKrs')) {
                        document.getElementById('notifKrs').checked = (f.notif_krs === true || f.notif_krs === '1' || f.notif_krs === 1);
                    }
                    if (f.notif_security !== undefined && document.getElementById('notifSecurity')) {
                        document.getElementById('notifSecurity').checked = (f.notif_security === true || f.notif_security === '1' || f.notif_security === 1);
                    }
                    if (f.notif_grade !== undefined && document.getElementById('notifGrade')) {
                        document.getElementById('notifGrade').checked = (f.notif_grade === true || f.notif_grade === '1' || f.notif_grade === 1);
                    }

                    if (f.max_sks && document.getElementById('maxSks')) document.getElementById('maxSks').value = f.max_sks;
                    if (f.min_attendance_percentage && document.getElementById('minAttendance')) document.getElementById('minAttendance').value = f.min_attendance_percentage;
                }
            } catch (err) {
                console.error('Gagal memuat pengaturan:', err);
            }
        }

        async function saveSettings(e) {
            e.preventDefault();
            const payload = {
                settings: {
                    system_name: document.getElementById('sysName')?.value || '',
                    institution_name: document.getElementById('instName')?.value || '',
                    contact_email: document.getElementById('contactEmail')?.value || '',
                    active_academic_year: document.getElementById('activeYear')?.value || '',
                    system_status: document.getElementById('systemStatus')?.value || 'Aktif',
                    krs_period_dates: document.getElementById('krsPeriod')?.value || '',
                    allow_grade_submission: document.getElementById('swInputNilai')?.checked ?? true,
                    allow_krs_submission: document.getElementById('swIsiKrs')?.checked ?? true,
                    send_email_notifications: document.getElementById('swEmailNotif')?.checked ?? true,
                    max_sks: parseInt(document.getElementById('maxSks')?.value, 10) || 24,
                    min_attendance_percentage: parseInt(document.getElementById('minAttendance')?.value, 10) || 75,
                    notif_krs: document.getElementById('notifKrs')?.checked ?? true,
                    notif_security: document.getElementById('notifSecurity')?.checked ?? true,
                    notif_grade: document.getElementById('notifGrade')?.checked ?? true
                }
            };

            try {
                const res = await fetch('/api/admin/settings', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                });
                const result = await res.json();
                if (result.success) {
                    showToast(result.message || 'Pengaturan berhasil diperbarui!', 'success');
                } else {
                    showToast(result.message || 'Gagal memperbarui pengaturan.', 'error');
                }
            } catch (err) {
                showToast('Terjadi kesalahan koneksi server.', 'error');
            }
        }

        function showToast(msg, type = 'success') {
            const container = document.getElementById('toastContainer');
            const el = document.createElement('div');
            el.className = `toast ${type}`;
            el.textContent = msg;
            container.appendChild(el);
            setTimeout(() => el.remove(), 3000);
        }

        async function handleLogout() {
            try {
                await fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
            } finally {
                window.location.href = '{{ route("login") }}';
            }
        }

        loadSettings();
    </script>
</body>
</html>
