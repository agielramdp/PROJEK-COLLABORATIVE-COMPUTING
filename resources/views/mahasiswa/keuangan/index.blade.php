<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keuangan – SI-AKAD</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green-900: #14532d;
            --green-800: #166534;
            --green-700: #15803d;
            --green-600: #16a34a;
            --green-500: #22c55e;
            --green-300: #86efac;
            --green-200: #bbf7d0;
            --green-100: #dcfce7;
            --green-50:  #f0fdf4;
            --bg:        #f0f5f1;
            --white:     #ffffff;
            --text-dark: #0f172a;
            --text-mid:  #334155;
            --text-muted:#64748b;
            --border:    #e2e8f0;
            --radius:    12px;
            --sidebar-w: 220px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--green-900);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0; top: 0; bottom: 0;
            z-index: 100;
            user-select: none;
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 10px;
            padding: 20px 18px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .brand-icon {
            width: 38px; height: 38px;
            background: rgba(255,255,255,0.12);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .brand-icon svg { width: 20px; height: 20px; color: #fff; }
        .brand-texts .b1 { font-size: 15px; font-weight: 800; color: #fff; letter-spacing: -0.3px; }
        .brand-texts .b2 { font-size: 9px; font-weight: 500; color: rgba(255,255,255,0.55); line-height: 1.35; }
        .sidebar-nav { flex: 1; padding: 14px 0; overflow-y: auto; }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 18px; font-size: 13px; font-weight: 500;
            color: rgba(255,255,255,0.6); text-decoration: none;
            border-radius: 8px; margin: 2px 10px; transition: all 0.18s;
        }
        .nav-item svg { width: 17px; height: 17px; flex-shrink: 0; }
        .nav-item:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .nav-item.active {
            background: var(--green-600); color: #fff;
            font-weight: 700; box-shadow: 0 4px 12px rgba(22,163,74,0.3);
        }

        /* ===== MAIN ===== */
        .main-wrap { margin-left: var(--sidebar-w); flex: 1; min-height: 100vh; display: flex; flex-direction: column; }

        /* ===== TOPBAR ===== */
        .topbar {
            background: var(--white); height: 72px;
            display: flex; align-items: center; gap: 20px;
            padding: 0 28px;
            border-bottom: 1px solid var(--border);
            position: sticky; top: 0; z-index: 50;
        }
        .notif-btn {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--bg); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--text-muted); position: relative;
        }
        .notif-btn svg { width: 18px; height: 18px; }
        .notif-dot { position: absolute; top: 6px; right: 6px; width: 8px; height: 8px; background: #ef4444; border-radius: 50%; border: 2px solid #fff; }
        .user-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--green-700); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700;
        }

        /* ===== PAGE CONTENT ===== */
        .page-content { padding: 24px 28px; flex: 1; }

        /* Page Header */
        .page-header-row {
            display: flex; align-items: center; gap: 16px; margin-bottom: 24px;
        }
        .page-avatar {
            width: 56px; height: 56px; border-radius: 50%;
            background: #bfdbfe;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .page-avatar svg { width: 32px; height: 32px; color: #2563eb; }
        .page-titles .uni-sub { font-size: 12px; font-weight: 600; color: var(--text-muted); }
        .page-titles h1 { font-size: 28px; font-weight: 900; letter-spacing: -0.5px; line-height: 1.15; }
        .page-titles .meta { font-size: 13px; color: var(--text-muted); font-weight: 500; margin-top: 3px; }

        /* ===== MAIN GRID ===== */
        .keuangan-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            background: var(--white);
            min-height: 500px;
        }

        /* Tab headers */
        .keuangan-col-header {
            padding: 16px 22px;
            font-size: 14px;
            font-weight: 800;
            text-align: center;
            border-bottom: 1px solid var(--border);
        }
        .col-header-belum {
            background: #fca5a5;
            color: #7f1d1d;
            border-right: 1px solid var(--border);
        }
        .col-header-riwayat {
            background: #fef08a;
            color: #713f12;
        }

        /* Left column – tagihan */
        .tagihan-col {
            padding: 20px;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .tagihan-filter-row {
            display: flex; align-items: center; justify-content: space-between;
            font-size: 12.5px; font-weight: 600; color: var(--text-mid);
        }
        .tagihan-filter-row label { display: flex; align-items: center; gap: 6px; cursor: pointer; }
        .tagihan-filter-row input[type="checkbox"] { accent-color: var(--green-600); width: 15px; height: 15px; }

        .tagihan-card {
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
        }
        .tagihan-card-head {
            display: flex; align-items: center; gap: 10px;
            padding: 13px 16px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
        }
        .tagihan-card-head input[type="checkbox"] { accent-color: var(--green-600); width: 15px; height: 15px; cursor: pointer; }
        .tagihan-card-head .title { font-size: 13px; font-weight: 800; color: var(--text-dark); }
        .tagihan-card-head .id-transaksi { font-size: 11px; color: var(--text-muted); font-weight: 500; margin-top: 2px; }

        .tagihan-rows { padding: 0 16px; }
        .tagihan-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 12.5px;
        }
        .tagihan-row:last-child { border-bottom: none; }
        .tagihan-row .row-label { color: var(--text-muted); font-weight: 500; }
        .tagihan-row .row-val { font-weight: 700; color: var(--text-dark); }

        /* Bottom saldo row */
        .saldo-bar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 20px;
            border-top: 1px solid var(--border);
            margin-top: auto;
            background: #f8fafc;
        }
        .saldo-info .saldo-label { font-size: 12px; font-weight: 600; color: var(--text-muted); }
        .saldo-info .saldo-val   { font-size: 14px; font-weight: 800; color: var(--text-dark); }
        .saldo-total { font-size: 13px; font-weight: 700; color: var(--text-mid); }
        .saldo-total .total-num { font-size: 15px; font-weight: 900; color: var(--text-dark); }

        .btn-bayar {
            padding: 10px 22px; border-radius: 8px; border: none;
            background: var(--green-600); color: #fff;
            font-family: inherit; font-size: 13px; font-weight: 700;
            cursor: pointer; transition: background 0.15s;
        }
        .btn-bayar:hover { background: var(--green-700); }
        .btn-bayar:disabled { background: #94a3b8; cursor: not-allowed; }

        /* Right column – riwayat */
        .riwayat-col {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            overflow-y: auto;
            max-height: 600px;
        }

        .riwayat-card {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
            background: #fafbfc;
            transition: box-shadow 0.15s;
        }
        .riwayat-card:hover { box-shadow: 0 2px 10px rgba(0,0,0,0.07); }
        .riwayat-id { font-size: 13px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px; }
        .riwayat-label { font-size: 11.5px; color: var(--text-muted); font-weight: 500; }
        .riwayat-val { font-size: 12px; font-weight: 600; color: var(--text-dark); margin-top: 2px; }
        .riwayat-paid-badge {
            display: inline-block; padding: 2px 10px; border-radius: 20px;
            background: var(--green-100); color: var(--green-700);
            font-size: 11px; font-weight: 700; margin-top: 6px;
        }

        /* Empty & loading */
        .empty-state { text-align: center; padding: 40px 20px; color: var(--text-muted); }
        .empty-state svg { width: 40px; height: 40px; margin-bottom: 10px; color: var(--border); }
        .empty-state h3 { font-size: 14px; font-weight: 700; color: var(--text-mid); margin-bottom: 4px; }
        .empty-state p { font-size: 12px; }

        .spinner {
            display: inline-block; width: 20px; height: 20px;
            border: 3px solid var(--green-200); border-top-color: var(--green-600);
            border-radius: 50%; animation: spin 0.7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .logout-btn {
            width: 100%; display: flex; align-items: center; gap: 8px;
            padding: 8px 12px; background: rgba(239,68,68,0.15); color: #fca5a5;
            border: none; border-radius: 8px; font-family: inherit;
            font-size: 13px; font-weight: 600; cursor: pointer;
        }
        .logout-btn:hover { background: rgba(239,68,68,0.25); }

        @media (max-width: 900px) {
            .keuangan-grid { grid-template-columns: 1fr; }
            .tagihan-col { border-right: none; border-bottom: 1px solid var(--border); }
        }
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
        <a class="nav-item active" href="{{ route('mahasiswa.keuangan') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            Keuangan
        </a>
        <a class="nav-item" href="{{ route('mahasiswa.presensi') }}">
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
    <header class="topbar">
        <div style="flex:1;"></div>
        <div class="notif-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            <div class="notif-dot"></div>
        </div>
        <div style="display:flex; align-items:center; gap:8px;">
            <div class="user-avatar" id="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'M', 0, 1)) }}</div>
            <div>
                <div style="font-size:13px;font-weight:700;" id="user-name">{{ Auth::user()->name ?? 'Mahasiswa' }}</div>
                <div style="font-size:11px;color:var(--text-muted);" id="user-npm">{{ Auth::user()->npm ?? '-' }}</div>
            </div>
        </div>
    </header>

    <main class="page-content">
        <!-- Page Header -->
        <div class="page-header-row">
            <div class="page-avatar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="page-titles">
                <div class="uni-sub">Universitas Informatika &amp; Komputer</div>
                <h1>Keuangan</h1>
                <div class="meta"><span id="meta-prodi">-</span> &nbsp;|&nbsp; NPM <span id="meta-npm">{{ Auth::user()->npm ?? '-' }}</span></div>
            </div>
        </div>

        <!-- Main Keuangan Grid -->
        <div class="keuangan-grid">
            <!-- Header row -->
            <div class="keuangan-col-header col-header-belum">Belum Dibayarkan</div>
            <div class="keuangan-col-header col-header-riwayat">Riwayat Pembayaran</div>

            <!-- Left: Tagihan -->
            <div class="tagihan-col" id="tagihan-col">
                <div style="text-align:center; padding:40px;">
                    <div class="spinner"></div>
                    <div style="margin-top:10px; color:var(--text-muted); font-size:13px;">Memuat tagihan...</div>
                </div>
            </div>

            <!-- Right: Riwayat -->
            <div class="riwayat-col" id="riwayat-col">
                <div style="text-align:center; padding:40px;">
                    <div class="spinner"></div>
                    <div style="margin-top:10px; color:var(--text-muted); font-size:13px;">Memuat riwayat...</div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

function escHtml(str) {
    return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function formatRupiah(num) {
    const n = parseInt(num) || 0;
    return 'Rp. ' + n.toLocaleString('id-ID');
}

// ===== Load profile =====
async function loadProfile() {
    try {
        const res = await fetch('/api/mahasiswa/profile', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }});
        if (!res.ok) return;
        const json = await res.json();
        const p = json.data || json;
        const name  = p.name  || 'Mahasiswa';
        const npm   = p.npm   || '-';
        const prodi = p.prodi || p.study_program || '-';
        const init  = name.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase() || 'M';

        document.getElementById('user-name').textContent   = name;
        document.getElementById('user-npm').textContent    = npm;
        document.getElementById('user-avatar').textContent = init;
        document.getElementById('meta-prodi').textContent  = prodi;
        document.getElementById('meta-npm').textContent    = npm;
    } catch (e) {}
}

// ===== Load tagihan (belum dibayar) =====
async function loadTagihan() {
    const col = document.getElementById('tagihan-col');
    try {
        const res = await fetch('/api/mahasiswa/keuangan/tagihan', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
        });

        if (!res.ok) {
            renderTagihanEmpty(col, 'Tidak ada tagihan yang perlu dibayar.');
            return;
        }

        const json = await res.json();
        const tagihan = json.data || json.tagihan || json || [];
        const saldo   = json.saldo ?? 0;

        if (!Array.isArray(tagihan) || tagihan.length === 0) {
            renderTagihanEmpty(col, 'Tidak ada tagihan yang perlu dibayar.');
            return;
        }

        let totalBayar = 0;
        const tagihanHtml = tagihan.map((t, i) => {
            const jumlah = parseInt(t.total_tagihan || t.amount || t.jumlah || 0);
            totalBayar += jumlah;
            return `
            <div class="tagihan-filter-row" style="margin-bottom:4px;">
                <span style="font-weight:700; color:var(--text-mid);">Semua Tagihan</span>
                <label>
                    <input type="checkbox" id="cb-all" onchange="toggleAllTagihan(this)" checked>
                    Pilih Semua
                </label>
            </div>
            <div class="tagihan-card">
                <div class="tagihan-card-head">
                    <input type="checkbox" class="tagihan-cb" data-id="${t.id}" data-amount="${jumlah}" checked onchange="recalcTotal()">
                    <div>
                        <div class="title">${escHtml(t.nama || t.title || t.deskripsi || 'Tagihan')}</div>
                        <div class="id-transaksi">ID Transaksi ${escHtml(t.invoice_no || t.id_transaksi || t.id || '-')}</div>
                    </div>
                </div>
                <div class="tagihan-rows">
                    <div class="tagihan-row">
                        <span class="row-label">Jatuh Tempo</span>
                        <span class="row-val">${escHtml(t.jatuh_tempo || t.due_date || '-')}</span>
                    </div>
                    <div class="tagihan-row">
                        <span class="row-label">Tagihan Awal</span>
                        <span class="row-val">${formatRupiah(t.tagihan_awal || t.original_amount || jumlah)}</span>
                    </div>
                    <div class="tagihan-row">
                        <span class="row-label">Potongan</span>
                        <span class="row-val">${t.potongan ? formatRupiah(t.potongan) : '-'}</span>
                    </div>
                    <div class="tagihan-row">
                        <span class="row-label">Denda</span>
                        <span class="row-val">${t.denda ? formatRupiah(t.denda) : '-'}</span>
                    </div>
                    <div class="tagihan-row">
                        <span class="row-label" style="font-weight:700; color:var(--text-dark);">Total Tagihan</span>
                        <span class="row-val" style="color:#dc2626;">${formatRupiah(jumlah)}</span>
                    </div>
                </div>
            </div>`;
        }).join('');

        col.innerHTML = `
            ${tagihanHtml}
            <div class="saldo-bar">
                <div>
                    <div class="saldo-info">
                        <div class="saldo-label">Saldo Saya</div>
                        <div class="saldo-val" id="saldo-val">${formatRupiah(saldo)}</div>
                    </div>
                    <div class="saldo-total" style="margin-top:6px;">
                        Total Bayar: <span class="total-num" id="total-bayar">${formatRupiah(totalBayar)}</span>
                    </div>
                </div>
                <button type="button" class="btn-bayar" onclick="bayarTagihan()">Bayar Tagihan</button>
            </div>`;

    } catch (e) {
        renderTagihanEmpty(col, 'Gagal memuat tagihan. Coba lagi nanti.');
    }
}

function renderTagihanEmpty(col, msg) {
    col.innerHTML = `
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <h3>Tidak Ada Tagihan</h3>
            <p>${escHtml(msg)}</p>
        </div>
        <div class="saldo-bar" style="margin-top:auto;">
            <div class="saldo-info">
                <div class="saldo-label">Saldo Saya</div>
                <div class="saldo-val" id="saldo-val">Rp. 0</div>
            </div>
            <button type="button" class="btn-bayar" disabled>Bayar Tagihan</button>
        </div>`;
}

function toggleAllTagihan(cb) {
    document.querySelectorAll('.tagihan-cb').forEach(c => { c.checked = cb.checked; });
    recalcTotal();
}

function recalcTotal() {
    let total = 0;
    document.querySelectorAll('.tagihan-cb:checked').forEach(c => { total += parseInt(c.dataset.amount) || 0; });
    const el = document.getElementById('total-bayar');
    if (el) el.textContent = formatRupiah(total);
}

async function bayarTagihan() {
    const checked = Array.from(document.querySelectorAll('.tagihan-cb:checked'));
    if (checked.length === 0) {
        alert('Silakan pilih minimal satu tagihan untuk dibayar.');
        return;
    }
    const invoiceIds = checked.map(c => parseInt(c.dataset.id, 10)).filter(id => !isNaN(id));
    const total = document.getElementById('total-bayar')?.textContent || '-';
    if (!confirm(`Konfirmasi pembayaran tagihan sebesar ${total} menggunakan saldo akun?`)) {
        return;
    }

    const btn = document.querySelector('.btn-bayar');
    if (btn) { btn.disabled = true; btn.textContent = 'Memproses...'; }

    try {
        const res = await fetch('/api/mahasiswa/keuangan/bayar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify({ invoice_ids: invoiceIds })
        });
        const json = await res.json();
        if (res.ok && json.success) {
            alert(json.message || 'Pembayaran berhasil!');
            await Promise.all([loadTagihan(), loadRiwayat()]);
        } else {
            alert(json.message || 'Gagal memproses pembayaran.');
            if (btn) { btn.disabled = false; btn.textContent = 'Bayar Tagihan'; }
        }
    } catch (e) {
        alert('Terjadi kesalahan koneksi saat memproses pembayaran.');
        if (btn) { btn.disabled = false; btn.textContent = 'Bayar Tagihan'; }
    }
}

// ===== Load riwayat pembayaran =====
async function loadRiwayat() {
    const col = document.getElementById('riwayat-col');
    try {
        const res = await fetch('/api/mahasiswa/keuangan/riwayat', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
        });

        if (!res.ok) {
            col.innerHTML = `<div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                <h3>Belum Ada Riwayat</h3>
                <p>Belum ada riwayat pembayaran yang tercatat.</p>
            </div>`;
            return;
        }

        const json = await res.json();
        const riwayat = json.data || json.riwayat || json || [];

        if (!Array.isArray(riwayat) || riwayat.length === 0) {
            col.innerHTML = `<div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                <h3>Belum Ada Riwayat</h3>
                <p>Belum ada riwayat pembayaran yang tercatat.</p>
            </div>`;
            return;
        }

        col.innerHTML = riwayat.map(r => `
            <div class="riwayat-card">
                <div class="riwayat-id">${escHtml(r.payment_no || r.nomor_bayar || r.invoice_no || r.id || '-')}</div>
                <div>
                    <div class="riwayat-label">Tanggal Pembayaran</div>
                    <div class="riwayat-val">${escHtml(r.tanggal_bayar || r.paid_at || r.payment_date || '-')}</div>
                </div>
                ${r.jumlah || r.amount ? `<div>
                    <div class="riwayat-label">Jumlah Bayar</div>
                    <div class="riwayat-val">${formatRupiah(r.jumlah || r.amount)}</div>
                </div>` : ''}
                ${r.keterangan || r.description ? `<div>
                    <div class="riwayat-label">Keterangan</div>
                    <div class="riwayat-val">${escHtml(r.keterangan || r.description)}</div>
                </div>` : ''}
                <span class="riwayat-paid-badge">✓ Lunas</span>
            </div>
        `).join('');

    } catch (e) {
        col.innerHTML = `<div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            <h3>Gagal Memuat Riwayat</h3>
            <p>Tidak dapat terhubung ke server.</p>
        </div>`;
    }
}

function handleLogout() {
    if (confirm('Apakah Anda yakin ingin keluar dari sistem SI-AKAD?')) {
        fetch('/api/logout', { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf } })
            .finally(() => { window.location.href = '/login'; });
    }
}

loadProfile();
loadTagihan();
loadRiwayat();
</script>
</body>
</html>
