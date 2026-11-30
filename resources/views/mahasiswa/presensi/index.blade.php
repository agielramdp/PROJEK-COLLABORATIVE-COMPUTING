<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi & Perizinan – SI-AKAD</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --green-900: #1a4731;
            --green-700: #256346;
            --green-600: #2d7a56;
            --green-100: #d1fae5;
            --sidebar-w: 220px;
            --radius: 10px;
            --shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f5f6fa; color: #1e293b; display: flex; min-height: 100vh; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--green-900);
            color: #fff;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }
        .sidebar-brand {
            padding: 18px 14px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .brand-icon { width: 36px; height: 36px; background: rgba(255,255,255,0.15); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .brand-icon svg { width: 20px; height: 20px; }
        .brand-texts .b1 { font-size: 14px; font-weight: 800; letter-spacing: .5px; }
        .brand-texts .b2 { font-size: 9px; opacity: .7; line-height: 1.4; margin-top: 1px; }
        .sidebar-nav { flex: 1; padding: 14px 0; overflow-y: auto; }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 16px; font-size: 13px; font-weight: 500;
            color: rgba(255,255,255,0.8); text-decoration: none;
            border-radius: 0; transition: background .15s;
        }
        .nav-item svg { width: 17px; height: 17px; flex-shrink: 0; }
        .nav-item:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .nav-item.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
            font-weight: 700;
            border-left: 3px solid #fff;
        }
        .logout-btn {
            width: 100%; padding: 10px 16px; background: transparent; border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.8); border-radius: 7px; cursor: pointer; font-size: 13px; font-weight: 500;
            display: flex; align-items: center; gap: 8px; transition: background .15s;
        }
        .logout-btn:hover { background: rgba(255,255,255,0.1); color: #fff; }

        /* ===== MAIN ===== */
        .main-wrap { margin-left: var(--sidebar-w); flex: 1; min-height: 100vh; display: flex; flex-direction: column; }

        /* ===== TOPBAR ===== */
        .topbar {
            background: #fff; padding: 14px 28px; display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid #e8edf2; position: sticky; top: 0; z-index: 50;
        }
        .topbar-left { display: flex; flex-direction: column; }
        .univ-name { font-size: 11px; color: #64748b; font-weight: 500; }
        .page-title { font-size: 22px; font-weight: 800; color: #1e293b; }
        .student-info { font-size: 12px; color: #64748b; margin-top: 2px; }
        .topbar-right { display: flex; align-items: center; gap: 14px; }
        .avatar { width: 36px; height: 36px; background: var(--green-900); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 14px; }
        .notif-btn { background: none; border: none; cursor: pointer; position: relative; }
        .notif-btn svg { width: 22px; height: 22px; color: #64748b; }
        .notif-badge { position: absolute; top: -3px; right: -3px; width: 10px; height: 10px; background: #ef4444; border-radius: 50%; border: 2px solid #fff; }
        .user-label { font-size: 12px; font-weight: 600; color: #1e293b; }
        .student-avatar { width: 56px; height: 56px; background: #94a3b8; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .student-avatar svg { width: 32px; height: 32px; color: #fff; }

        /* ===== CONTENT ===== */
        .content { padding: 24px 28px; flex: 1; }

        /* ===== TOP GRID ===== */
        .top-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }

        /* ===== QR SCAN CARD ===== */
        .qr-card {
            background: #fff; border-radius: var(--radius); box-shadow: var(--shadow);
            padding: 20px; display: flex; align-items: stretch; gap: 20px;
        }
        .qr-left { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px; min-width: 130px; }
        .qr-box {
            width: 110px; height: 110px; border: 3px dashed #94a3b8; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; background: #f8fafc;
        }
        .qr-box svg { width: 72px; height: 72px; color: #94a3b8; }
        .qr-label { font-size: 12px; font-weight: 600; color: #64748b; text-align: center; }
        .qr-right { flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .qr-top { }
        .qr-next-label { font-size: 11px; font-weight: 600; background: #f0fdf4; color: var(--green-700); padding: 4px 10px; border-radius: 20px; display: inline-block; margin-bottom: 10px; }
        .qr-mk-name { font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 10px; }
        .qr-info-row { display: flex; align-items: center; gap: 7px; font-size: 12px; color: #475569; margin-bottom: 6px; }
        .qr-info-row svg { width: 14px; height: 14px; color: var(--green-600); flex-shrink: 0; }
        .qr-warning { display: flex; align-items: center; gap: 7px; background: #fef2f2; border-radius: 7px; padding: 8px 12px; margin-top: 10px; }
        .qr-warning svg { width: 15px; height: 15px; color: #ef4444; flex-shrink: 0; }
        .qr-warning span { font-size: 11px; color: #ef4444; font-weight: 500; }
        .qr-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; flex: 1; color: #94a3b8; font-size: 13px; }

        /* ===== REKAP CARD ===== */
        .rekap-card { background: #fff; border-radius: var(--radius); box-shadow: var(--shadow); padding: 20px; }
        .card-header-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
        .card-title { font-size: 14px; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 7px; }
        .card-title svg { width: 16px; height: 16px; }
        .semester-badge { font-size: 11px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 20px; padding: 3px 10px; color: #64748b; display: flex; align-items: center; gap: 5px; }
        .rekap-body { display: flex; align-items: center; gap: 24px; }
        .donut-wrap { position: relative; width: 100px; height: 100px; flex-shrink: 0; }
        .donut-wrap canvas { width: 100px !important; height: 100px !important; }
        .donut-center { position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%); text-align: center; }
        .donut-pct { font-size: 20px; font-weight: 800; color: #1e293b; }
        .donut-sub { font-size: 10px; color: #64748b; }
        .rekap-legend { flex: 1; display: flex; flex-direction: column; gap: 10px; }
        .legend-row { display: flex; align-items: center; justify-content: space-between; }
        .legend-left { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #475569; }
        .legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
        .legend-count { font-size: 15px; font-weight: 700; color: #1e293b; }

        /* ===== BOTTOM GRID ===== */
        .bottom-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        /* ===== IZIN FORM CARD ===== */
        .izin-card { background: #fff; border-radius: var(--radius); box-shadow: var(--shadow); padding: 20px; }
        .izin-inner { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 14px; }
        .form-label { font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 5px; display: block; }
        .form-control {
            width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 7px;
            font-size: 13px; font-family: inherit; color: #1e293b; outline: none; transition: border .15s;
            background: #fff;
        }
        .form-control:focus { border-color: var(--green-600); box-shadow: 0 0 0 3px rgba(45,122,86,0.1); }
        textarea.form-control { resize: vertical; min-height: 80px; }
        .upload-box {
            border: 2px dashed #d1d5db; border-radius: 10px; padding: 24px 16px;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 8px; cursor: pointer; transition: border-color .15s; text-align: center;
        }
        .upload-box:hover { border-color: var(--green-600); background: #f0fdf4; }
        .upload-box svg { width: 32px; height: 32px; color: #94a3b8; }
        .upload-box .upload-hint { font-size: 12px; color: #94a3b8; }
        .upload-box .upload-format { font-size: 11px; color: #cbd5e1; margin-top: 2px; }
        .upload-tips { margin-top: 12px; }
        .upload-tips p { font-size: 11px; color: #64748b; font-weight: 600; margin-bottom: 4px; }
        .upload-tips li { font-size: 11px; color: #94a3b8; list-style: disc; margin-left: 16px; line-height: 1.6; }
        .btn-submit {
            width: 100%; padding: 11px; background: var(--green-900); color: #fff;
            border: none; border-radius: 8px; font-size: 14px; font-weight: 700;
            cursor: pointer; margin-top: 14px; transition: background .15s;
        }
        .btn-submit:hover { background: var(--green-700); }
        .btn-submit:disabled { background: #94a3b8; cursor: not-allowed; }

        /* ===== RIWAYAT CARD ===== */
        .riwayat-card { background: #fff; border-radius: var(--radius); box-shadow: var(--shadow); padding: 20px; }
        .riwayat-list { display: flex; flex-direction: column; gap: 12px; margin-top: 12px; }
        .riwayat-item {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 12px; border-radius: 8px; border: 1px solid #f1f5f9;
            transition: background .15s;
        }
        .riwayat-item:hover { background: #f8fafc; }
        .riwayat-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .riwayat-icon.izin { background: #eff6ff; }
        .riwayat-icon.izin svg { color: #3b82f6; }
        .riwayat-icon.sakit { background: #fff7ed; }
        .riwayat-icon.sakit svg { color: #f97316; }
        .riwayat-icon svg { width: 18px; height: 18px; }
        .riwayat-info { flex: 1; }
        .riwayat-type { font-size: 13px; font-weight: 700; color: #1e293b; }
        .riwayat-date { font-size: 11px; color: #94a3b8; margin-top: 2px; }
        .riwayat-mk { font-size: 11px; color: #64748b; margin-top: 2px; }
        .status-badge { padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .status-badge.disetujui { background: #f0fdf4; color: #16a34a; }
        .status-badge.pending { background: #fffbeb; color: #d97706; }
        .status-badge.ditolak { background: #fef2f2; color: #ef4444; }

        .empty-state { text-align: center; padding: 32px 16px; color: #94a3b8; }
        .empty-state svg { width: 40px; height: 40px; margin: 0 auto 10px; display: block; }
        .empty-state p { font-size: 13px; }

        .loading-spin { display: inline-block; width: 18px; height: 18px; border: 2px solid #e2e8f0; border-top-color: var(--green-600); border-radius: 50%; animation: spin .6s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
            </svg>
        </div>
        <div class="brand-texts">
            <div class="b1">SI-AKAD</div>
            <div class="b2">Sistem Informasi Akademik<br>Institut Informatika &amp; Komputer</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a class="nav-item" href="{{ route('mahasiswa.dashboard') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            Beranda
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.krs') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            KRS
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.jadwal-kuliah') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Jadwal Kuliah
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.nilai') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            Nilai
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.khs') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            Kartu Hasil Studi (KHS)
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.data-akademik') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            Data Akademik
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.keuangan') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            Keuangan
        </a>
        <a class="nav-item active" href="{{ route('mahasiswa.presensi') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            Presensi &amp; Perizinan
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.pengaturan') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            Pengaturan
        </a>
    </nav>

    <div style="padding: 12px 14px; border-top: 1px solid rgba(255,255,255,0.1);">
        <button type="button" onclick="handleLogout()" class="logout-btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Keluar Sistem
        </button>
    </div>
</aside>

<!-- ===== MAIN ===== -->
<div class="main-wrap">
    <!-- TOPBAR -->
    <div class="topbar">
        <div style="display:flex; align-items:center; gap:14px;">
            <div class="student-avatar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="topbar-left">
                <div class="univ-name">Universitas Informatika &amp; Komputer</div>
                <div class="page-title">Presensi &amp; Perizinan</div>
                <div class="student-info" id="student-info">memuat data...</div>
            </div>
        </div>
        <div class="topbar-right">
            <button class="notif-btn" title="Notifikasi">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span class="notif-badge"></span>
            </button>
            <div class="avatar" id="topbar-avatar">M</div>
            <span class="user-label">Mahasiswa</span>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- TOP GRID: QR + Rekap -->
        <div class="top-grid">
            <!-- QR SCAN CARD -->
            <div class="qr-card">
                <div class="qr-left">
                    <div class="qr-box">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
                            <rect x="5" y="5" width="3" height="3"/><rect x="16" y="5" width="3" height="3"/><rect x="5" y="16" width="3" height="3"/>
                            <line x1="14" y1="14" x2="14" y2="14"/><line x1="17" y1="14" x2="17" y2="14"/><line x1="20" y1="14" x2="20" y2="14"/>
                            <line x1="14" y1="17" x2="14" y2="17"/><line x1="20" y1="17" x2="20" y2="17"/>
                            <line x1="14" y1="20" x2="17" y2="20"/><line x1="20" y1="20" x2="20" y2="20"/>
                        </svg>
                    </div>
                    <div class="qr-label">Pindai Kode Presensi</div>
                </div>
                <div class="qr-right">
                    <div id="qr-info">
                        <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#94a3b8;">
                            <span class="loading-spin"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- REKAP KEHADIRAN -->
            <div class="rekap-card">
                <div class="card-header-row">
                    <div class="card-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Rekap Kehadiran
                    </div>
                    <div class="semester-badge" id="rekap-semester">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>
                        memuat...
                    </div>
                </div>
                <div class="rekap-body">
                    <div class="donut-wrap">
                        <canvas id="rekapChart"></canvas>
                        <div class="donut-center">
                            <div class="donut-pct" id="rekap-pct">-</div>
                            <div class="donut-sub">Hadir</div>
                        </div>
                    </div>
                    <div class="rekap-legend" id="rekap-legend">
                        <div style="display:flex;align-items:center;gap:8px;color:#94a3b8;font-size:13px;"><span class="loading-spin"></span> memuat...</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BOTTOM GRID: Form Izin + Riwayat -->
        <div class="bottom-grid">
            <!-- FORM AJUKAN IZIN/SAKIT -->
            <div class="izin-card">
                <div class="card-title" style="margin-bottom:16px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Ajukan Izin/Sakit
                </div>
                <div class="izin-inner">
                    <!-- Form kiri -->
                    <div>
                        <div class="form-group">
                            <label class="form-label">Tanggal Tidak Hadir</label>
                            <input type="date" class="form-control" id="izin-tanggal">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mata Kuliah</label>
                            <select class="form-control" id="izin-matkul">
                                <option value="">Pilih Mata Kuliah</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jenis Perizinan</label>
                            <select class="form-control" id="izin-jenis">
                                <option value="">Pilih Jenis</option>
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control" id="izin-keterangan" placeholder="Tulis keterangan..."></textarea>
                        </div>
                    </div>
                    <!-- Upload kanan -->
                    <div>
                        <label class="form-label">Upload Bukti</label>
                        <div class="upload-box" onclick="document.getElementById('izin-file').click()">
                            <input type="file" id="izin-file" accept=".jpg,.jpeg,.png,.pdf" style="display:none" onchange="handleFileChange(this)">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            <div class="upload-hint" id="upload-hint">Klik untuk upload atau drag & drop</div>
                            <div class="upload-format">Format: JPG, PNG, atau PDF (Maks 5MB)</div>
                        </div>
                        <div class="upload-tips">
                            <p>Contoh Bukti:</p>
                            <ul>
                                <li>Surat Keterangan Sakit</li>
                                <li>Foto bukti (jika diperlukan)</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <button class="btn-submit" id="btn-ajukan" onclick="submitIzin()">Ajukan</button>
            </div>

            <!-- RIWAYAT PENGAJUAN -->
            <div class="riwayat-card">
                <div class="card-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Riwayat Pengajuan
                </div>
                <div class="riwayat-list" id="riwayat-list">
                    <div style="display:flex;align-items:center;gap:8px;color:#94a3b8;font-size:13px;padding:16px 0;"><span class="loading-spin"></span> memuat riwayat...</div>
                </div>
            </div>
        </div>

    </div><!-- /content -->
</div><!-- /main-wrap -->

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
let rekapChartInstance = null;

// ===== LOAD PROFILE =====
async function loadProfile() {
    try {
        const res = await fetch('/api/mahasiswa/profile', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const data = await res.json();
        const profile = data.data || data;
        document.getElementById('student-info').textContent =
            (profile.program_studi || profile.prodi || '') + '  |  NPM ' + (profile.npm || '');
        const initials = (profile.nama || profile.name || 'M').split(' ').map(w => w[0]).join('').substring(0,2).toUpperCase();
        document.getElementById('topbar-avatar').textContent = initials;
        // populate matkul dropdown
        await loadMatkulDropdown();
    } catch (e) { console.error('profile error', e); }
}

// ===== LOAD MATKUL DROPDOWN =====
async function loadMatkulDropdown() {
    try {
        const res = await fetch('/api/mahasiswa/schedules', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const data = await res.json();
        const list = data.data || data || [];
        const sel = document.getElementById('izin-matkul');
        sel.innerHTML = '<option value="">Pilih Mata Kuliah</option>';
        list.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.id || item.matkul_id || '';
            opt.textContent = item.nama_mk || item.nama || '';
            sel.appendChild(opt);
        });
    } catch (e) { console.error('matkul dropdown error', e); }
}

// ===== LOAD REKAP =====
async function loadRekap() {
    try {
        const res = await fetch('/api/mahasiswa/presensi/rekap', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) { renderRekapEmpty(); return; }
        const data = await res.json();
        const rekap = data.data || data;
        renderRekap(rekap);
    } catch (e) { renderRekapEmpty(); }
}

function renderRekap(rekap) {
    const hadir  = rekap.hadir  ?? 0;
    const izin   = rekap.izin   ?? 0;
    const sakit  = rekap.sakit  ?? 0;
    const alpa   = rekap.alpa   ?? 0;
    const total  = hadir + izin + sakit + alpa;
    const pct    = total > 0 ? Math.round((hadir / total) * 100) : 0;

    document.getElementById('rekap-pct').textContent = pct + '%';
    const semLabel = rekap.semester_label || rekap.semester || '';
    if (semLabel) document.getElementById('rekap-semester').lastChild.textContent = ' ' + semLabel;

    const legend = document.getElementById('rekap-legend');
    legend.innerHTML = `
        <div class="legend-row"><div class="legend-left"><span class="legend-dot" style="background:#22c55e"></span>Hadir</div><span class="legend-count">${hadir}</span></div>
        <div class="legend-row"><div class="legend-left"><span class="legend-dot" style="background:#f59e0b"></span>Izin</div><span class="legend-count">${izin}</span></div>
        <div class="legend-row"><div class="legend-left"><span class="legend-dot" style="background:#ef4444"></span>Sakit</div><span class="legend-count">${sakit}</span></div>
        <div class="legend-row"><div class="legend-left"><span class="legend-dot" style="background:#94a3b8"></span>Alpa</div><span class="legend-count">${alpa}</span></div>
    `;

    if (rekapChartInstance) rekapChartInstance.destroy();
    const ctx = document.getElementById('rekapChart').getContext('2d');
    rekapChartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [hadir, izin, sakit, alpa],
                backgroundColor: ['#22c55e','#f59e0b','#ef4444','#94a3b8'],
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            cutout: '70%',
            plugins: { legend: { display: false }, tooltip: { enabled: true } },
            responsive: false,
        }
    });
}

function renderRekapEmpty() {
    document.getElementById('rekap-pct').textContent = '0%';
    document.getElementById('rekap-legend').innerHTML = `
        <div class="legend-row"><div class="legend-left"><span class="legend-dot" style="background:#22c55e"></span>Hadir</div><span class="legend-count">0</span></div>
        <div class="legend-row"><div class="legend-left"><span class="legend-dot" style="background:#f59e0b"></span>Izin</div><span class="legend-count">0</span></div>
        <div class="legend-row"><div class="legend-left"><span class="legend-dot" style="background:#ef4444"></span>Sakit</div><span class="legend-count">0</span></div>
        <div class="legend-row"><div class="legend-left"><span class="legend-dot" style="background:#94a3b8"></span>Alpa</div><span class="legend-count">0</span></div>
    `;
    const ctx = document.getElementById('rekapChart').getContext('2d');
    if (rekapChartInstance) rekapChartInstance.destroy();
    rekapChartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: { datasets: [{ data: [1], backgroundColor: ['#e2e8f0'], borderWidth: 0 }] },
        options: { cutout: '70%', plugins: { legend: { display: false }, tooltip: { enabled: false } }, responsive: false }
    });
}

// ===== LOAD QR INFO (Jadwal Hari Ini) =====
async function loadQrInfo() {
    try {
        const res = await fetch('/api/mahasiswa/presensi/jadwal-hari-ini', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) { renderQrEmpty(); return; }
        const data = await res.json();
        const jadwal = data.data || data;
        renderQrInfo(jadwal);
    } catch (e) { renderQrEmpty(); }
}

function renderQrInfo(jadwal) {
    const qr = document.getElementById('qr-info');
    if (!jadwal || !jadwal.nama_mk) { renderQrEmpty(); return; }
    qr.innerHTML = `
        <div class="qr-next-label">Mata Kuliah Hari Ini</div>
        <div class="qr-mk-name">${jadwal.nama_mk || '-'}</div>
        <div class="qr-info-row">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Dosen<br>${jadwal.dosen || '-'}
        </div>
        <div class="qr-info-row">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            Lokasi<br>${jadwal.ruangan || '-'}
        </div>
        <div class="qr-info-row">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Waktu<br>${jadwal.jam_mulai || ''} - ${jadwal.jam_selesai || ''}
        </div>
        <div class="qr-warning">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span>Pastikan kamu berada di lokasi saat melakukan scan QR untuk presensi!</span>
        </div>
    `;
}

function renderQrEmpty() {
    document.getElementById('qr-info').innerHTML = `
        <div class="qr-empty">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <p>Tidak ada jadwal kuliah hari ini</p>
        </div>
    `;
}

// ===== LOAD RIWAYAT PENGAJUAN =====
async function loadRiwayat() {
    try {
        const res = await fetch('/api/mahasiswa/presensi/riwayat', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) { renderRiwayatEmpty(); return; }
        const data = await res.json();
        const list = data.data || data || [];
        renderRiwayat(list);
    } catch (e) { renderRiwayatEmpty(); }
}

function renderRiwayat(list) {
    const el = document.getElementById('riwayat-list');
    if (!list.length) { renderRiwayatEmpty(); return; }
    el.innerHTML = list.map(item => {
        const isIzin = (item.jenis || '').toLowerCase() === 'izin';
        const statusClass = { 'disetujui': 'disetujui', 'ditolak': 'ditolak', 'pending': 'pending' }[item.status] || 'pending';
        const statusLabel = { 'disetujui': 'Disetujui', 'ditolak': 'Ditolak', 'pending': 'Pending' }[item.status] || (item.status || 'Pending');
        return `
        <div class="riwayat-item">
            <div class="riwayat-icon ${isIzin ? 'izin' : 'sakit'}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    ${isIzin
                        ? '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>'
                        : '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>'}
                </svg>
            </div>
            <div class="riwayat-info">
                <div class="riwayat-type">${isIzin ? 'Izin' : 'Sakit'}</div>
                <div class="riwayat-date">${formatDate(item.tanggal)}</div>
                <div class="riwayat-mk">${item.nama_mk || item.matkul || ''}</div>
            </div>
            <span class="status-badge ${statusClass}">${statusLabel}</span>
        </div>`;
    }).join('');
}

function renderRiwayatEmpty() {
    document.getElementById('riwayat-list').innerHTML = `
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
            <p>Belum ada riwayat pengajuan</p>
        </div>
    `;
}

// ===== SUBMIT IZIN =====
async function submitIzin() {
    const tanggal   = document.getElementById('izin-tanggal').value;
    const matkul    = document.getElementById('izin-matkul').value;
    const jenis     = document.getElementById('izin-jenis').value;
    const keterangan = document.getElementById('izin-keterangan').value;
    const file      = document.getElementById('izin-file').files[0];

    if (!tanggal || !matkul || !jenis) {
        alert('Harap lengkapi: Tanggal, Mata Kuliah, dan Jenis Perizinan.');
        return;
    }

    const btn = document.getElementById('btn-ajukan');
    btn.disabled = true;
    btn.textContent = 'Mengirim...';

    try {
        const formData = new FormData();
        formData.append('tanggal', tanggal);
        formData.append('matkul_id', matkul);
        formData.append('jenis', jenis);
        formData.append('keterangan', keterangan);
        if (file) formData.append('bukti', file);

        const res = await fetch('/api/mahasiswa/presensi/ajukan', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: formData
        });

        if (res.ok) {
            alert('Pengajuan berhasil dikirim!');
            // reset form
            document.getElementById('izin-tanggal').value = '';
            document.getElementById('izin-matkul').value = '';
            document.getElementById('izin-jenis').value = '';
            document.getElementById('izin-keterangan').value = '';
            document.getElementById('izin-file').value = '';
            document.getElementById('upload-hint').textContent = 'Klik untuk upload atau drag & drop';
            await loadRiwayat();
        } else {
            const err = await res.json().catch(() => ({}));
            alert(err.message || 'Gagal mengirim pengajuan. Coba lagi.');
        }
    } catch (e) {
        alert('Terjadi kesalahan jaringan. Coba lagi.');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Ajukan';
    }
}

function handleFileChange(input) {
    const f = input.files[0];
    if (f) document.getElementById('upload-hint').textContent = f.name;
}

function formatDate(str) {
    if (!str) return '-';
    const d = new Date(str);
    if (isNaN(d)) return str;
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
}

// ===== LOGOUT =====
async function handleLogout() {
    try {
        await fetch('/api/logout', { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
    } finally {
        window.location.href = '/login';
    }
}

// ===== INIT =====
(async () => {
    await loadProfile();
    await Promise.all([loadRekap(), loadQrInfo(), loadRiwayat()]);
})();
</script>
</body>
</html>
