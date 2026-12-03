@extends('admin.layouts.app')

@section('title', 'Pengaturan')
@section('page_title', 'Pengaturan Sistem')
@section('top_sub', 'Universitas Informatika & Komputer')
@section('breadcrumb', 'Pengaturan')

@push('styles')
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
            
            .sidebar { width: 100%; min-height: auto; position: static; padding: 16px; }
            .nav-menu { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 6px; }
            .header-search { width: 100%; }
            .page-content { padding: 20px 16px; }
        }
    
</style>
@endpush

@section('content')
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

<div class="toast-container" id="toastContainer"></div>
@endsection

@push('scripts')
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
@endpush