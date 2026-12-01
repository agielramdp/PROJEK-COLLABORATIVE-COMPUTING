@extends('dosen-wali.layouts.app')

@section('title', 'Pengaturan Dosen Wali')

@push('styles')
<style>
    .settings-tabs {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .settings-tab-btn {
        background: transparent;
        border: none;
        padding: 9px 18px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 600;
        color: #1e293b;
        cursor: pointer;
        transition: all 0.15s;
    }
    .settings-tab-btn:hover { background: #e2e8f0; }
    .settings-tab-btn.active { background: var(--purple-primary); color: #ffffff; }

    .settings-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .settings-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px 24px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        display: flex;
        flex-direction: column;
    }
    .settings-card-title {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 16px;
    }

    .avatar-upload-row {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 18px;
    }
    .avatar-preview {
        width: 78px;
        height: 78px;
        border-radius: 50%;
        background: #e2e8f0;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 800;
        color: #475569;
        flex-shrink: 0;
        border: 2px solid #cbd5e1;
    }
    .avatar-preview img { width: 100%; height: 100%; object-fit: cover; }

    .btn-ubah-foto {
        background: #ffffff;
        border: 1.5px solid #5c2a82;
        color: #5c2a82;
        border-radius: 8px;
        padding: 7px 16px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-ubah-foto:hover { background: #f3e8ff; }

    .set-field { margin-bottom: 14px; }
    .set-label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
    .set-input {
        width: 100%;
        padding: 10px 14px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13.5px;
        color: #0f172a;
        outline: none;
    }
    .set-input:focus { background: #ffffff; border-color: var(--purple-primary); }

    .toggle-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin: 10px 0 24px;
        flex: 1;
    }
    .toggle-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        cursor: pointer;
    }
    .toggle-left {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        font-weight: 500;
        color: #1e293b;
    }
    .toggle-check-box {
        width: 17px;
        height: 17px;
        border-radius: 4px;
        border: 1.5px solid #94a3b8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        flex-shrink: 0;
    }
    .toggle-check-box.checked { background: #10b981; border-color: #10b981; }

    .switch-pill {
        position: relative;
        width: 44px;
        height: 24px;
        background: #cbd5e1;
        border-radius: 9999px;
        transition: background 0.2s;
        flex-shrink: 0;
    }
    .switch-pill::after {
        content: '';
        position: absolute;
        top: 3px;
        left: 3px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #ffffff;
        transition: transform 0.2s;
        box-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }
    .switch-pill.on { background: #10b981; }
    .switch-pill.on::after { transform: translateX(20px); }

    .settings-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: auto;
    }

    .tab-pane { display: none; }
    .tab-pane.active { display: block; }

    @media (max-width: 960px) {
        .settings-grid-2 { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <div class="settings-tabs">
        <button type="button" class="settings-tab-btn active" data-tab="tab-profil">Profil Saya</button>
        <button type="button" class="settings-tab-btn" data-tab="tab-keamanan">Keamanan &amp; Kata Sandi</button>
        <button type="button" class="settings-tab-btn" data-tab="tab-notifikasi">Notifikasi &amp; Alert</button>
        <button type="button" class="settings-tab-btn" data-tab="tab-preferensi">Preferensi Bimbingan</button>
    </div>

    <!-- TAB 1: PROFIL SAYA (MATCHING IMAGE LAYOUT) -->
    <div class="tab-pane active" id="tab-profil">
        <div class="settings-grid-2">
            <!-- LEFT: PROFIL SAYA -->
            <div class="settings-card">
                <div class="settings-card-title">Profil Saya</div>

                <div class="avatar-upload-row">
                    <div class="avatar-preview" id="avatar-preview-box">D</div>
                    <div>
                        <input type="file" id="avatar-file-input" accept="image/*" style="display:none;">
                        <button type="button" class="btn-ubah-foto" onclick="document.getElementById('avatar-file-input').click()">Ubah Foto</button>
                    </div>
                </div>

                <div class="set-field">
                    <label class="set-label">Nama Lengkap</label>
                    <input type="text" id="set-name" class="set-input" placeholder="Nama Lengkap">
                </div>
                <div class="set-field">
                    <label class="set-label">NIP/NIDN</label>
                    <input type="text" id="set-nip" class="set-input" placeholder="NIP / NIDN">
                </div>
                <div class="set-field">
                    <label class="set-label">Program Studi</label>
                    <select id="set-prodi" class="set-input"></select>
                </div>
                <div class="set-field">
                    <label class="set-label">Email</label>
                    <input type="email" id="set-email" class="set-input" placeholder="email@siakad.ac.id">
                </div>
                <div class="set-field" style="margin-bottom:0;">
                    <label class="set-label">No. Telepon</label>
                    <input type="text" id="set-phone" class="set-input" placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <!-- RIGHT: PREFERENSI & BIMBINGAN -->
            <div class="settings-card">
                <div class="settings-card-title">Preferensi &amp; Bimbingan</div>

                <div class="set-field">
                    <label class="set-label">Kuota Mahasiswa Bimbingan</label>
                    <input type="number" id="set-quota" class="set-input" min="1" max="200">
                </div>
                <div class="set-field">
                    <label class="set-label">Ruang Bimbingan</label>
                    <input type="text" id="set-room" class="set-input" placeholder="Ruang Dosen 2 (Gedung B)">
                </div>

                <div class="toggle-list">
                    <div class="toggle-row" onclick="togglePref('online_consultation')">
                        <div class="toggle-left">
                            <span class="toggle-check-box" id="chk-online_consultation">&#10003;</span>
                            <span>Aktifkan Konsultasi Online</span>
                        </div>
                        <div class="switch-pill" id="sw-online_consultation"></div>
                    </div>

                    <div class="toggle-row" onclick="togglePref('krs_submission_notif')">
                        <div class="toggle-left">
                            <span class="toggle-check-box" id="chk-krs_submission_notif">&#10003;</span>
                            <span>Kirim Notifikasi Pengajuan KRS</span>
                        </div>
                        <div class="switch-pill" id="sw-krs_submission_notif"></div>
                    </div>

                    <div class="toggle-row" onclick="togglePref('allow_student_message')">
                        <div class="toggle-left">
                            <span class="toggle-check-box" id="chk-allow_student_message">&#10003;</span>
                            <span>Izinkan Mahasiswa Hubungi via Sistem</span>
                        </div>
                        <div class="switch-pill" id="sw-allow_student_message"></div>
                    </div>

                    <div class="toggle-row" onclick="togglePref('monthly_email_report')">
                        <div class="toggle-left">
                            <span class="toggle-check-box" id="chk-monthly_email_report"></span>
                            <span>Terima Laporan Bulanan via Email</span>
                        </div>
                        <div class="switch-pill" id="sw-monthly_email_report"></div>
                    </div>
                </div>

                <div class="settings-actions">
                    <button type="button" class="btn-outline" onclick="loadPengaturan()">Batal</button>
                    <button type="button" class="btn-purple" id="btn-save-settings" onclick="savePengaturan()">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: KEAMANAN & KATA SANDI -->
    <div class="tab-pane" id="tab-keamanan">
        <div class="settings-card" style="max-width:540px;">
            <div class="settings-card-title">Ubah Kata Sandi</div>
            <div class="set-field">
                <label class="set-label">Kata Sandi Saat Ini</label>
                <input type="password" id="pwd-current" class="set-input" placeholder="Masukkan kata sandi saat ini">
            </div>
            <div class="set-field">
                <label class="set-label">Kata Sandi Baru</label>
                <input type="password" id="pwd-new" class="set-input" placeholder="Minimal 8 karakter">
            </div>
            <div class="set-field">
                <label class="set-label">Konfirmasi Kata Sandi Baru</label>
                <input type="password" id="pwd-confirm" class="set-input" placeholder="Ulangi kata sandi baru">
            </div>
            <div class="settings-actions" style="margin-top:10px;">
                <button type="button" class="btn-purple" onclick="savePassword()">Perbarui Kata Sandi</button>
            </div>
        </div>
    </div>

    <!-- TAB 3: NOTIFIKASI & ALERT -->
    <div class="tab-pane" id="tab-notifikasi">
        <div class="settings-card" style="max-width:600px;">
            <div class="settings-card-title">Pengaturan Notifikasi &amp; Alert</div>
            <p style="font-size:13px;color:#64748b;margin-bottom:14px;">
                Pengaturan notifikasi berikut terhubung langsung dengan preferensi akun Dosen Wali Anda di database.
            </p>
            <div class="toggle-list">
                <div class="toggle-row" onclick="togglePref('krs_submission_notif')">
                    <div class="toggle-left">
                        <span class="toggle-check-box" id="chk2-krs_submission_notif">&#10003;</span>
                        <span>Kirim Notifikasi Pengajuan KRS</span>
                    </div>
                    <div class="switch-pill" id="sw2-krs_submission_notif"></div>
                </div>
                <div class="toggle-row" onclick="togglePref('monthly_email_report')">
                    <div class="toggle-left">
                        <span class="toggle-check-box" id="chk2-monthly_email_report"></span>
                        <span>Terima Laporan Bulanan via Email</span>
                    </div>
                    <div class="switch-pill" id="sw2-monthly_email_report"></div>
                </div>
            </div>
            <div class="settings-actions">
                <button type="button" class="btn-purple" onclick="savePengaturan()">Simpan Perubahan</button>
            </div>
        </div>
    </div>

    <!-- TAB 4: PREFERENSI BIMBINGAN -->
    <div class="tab-pane" id="tab-preferensi">
        <div class="settings-card" style="max-width:600px;">
            <div class="settings-card-title">Preferensi Bimbingan Akademik</div>
            <p style="font-size:13px;color:#64748b;margin-bottom:16px;">
                Atur kuota, ruang bimbingan, dan kanal komunikasi mahasiswa bimbingan pada tab <strong>Profil Saya</strong> atau simpan langsung dari sini.
            </p>
            <div class="settings-actions">
                <button type="button" class="btn-purple" onclick="switchTab('tab-profil')">Buka Pengaturan Bimbingan</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
const prefState = {
    online_consultation: true,
    krs_submission_notif: true,
    allow_student_message: true,
    monthly_email_report: false,
};

function switchTab(tabId) {
    document.querySelectorAll('.settings-tab-btn').forEach(b => {
        b.classList.toggle('active', b.dataset.tab === tabId);
    });
    document.querySelectorAll('.tab-pane').forEach(p => {
        p.classList.toggle('active', p.id === tabId);
    });
}

document.querySelectorAll('.settings-tab-btn').forEach(btn => {
    btn.addEventListener('click', () => switchTab(btn.dataset.tab));
});

function syncToggleUI() {
    Object.keys(prefState).forEach(key => {
        const val = !!prefState[key];
        ['', '2'].forEach(suffix => {
            const chk = document.getElementById(`chk${suffix}-${key}`);
            const sw  = document.getElementById(`sw${suffix}-${key}`);
            if (chk) {
                chk.classList.toggle('checked', val);
                chk.innerHTML = val ? '&#10003;' : '';
            }
            if (sw) sw.classList.toggle('on', val);
        });
    });
}

function togglePref(key) {
    prefState[key] = !prefState[key];
    syncToggleUI();
}

async function loadPengaturan() {
    try {
        const res = await fetch('/api/dosen-wali/pengaturan', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF }
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memuat pengaturan');

        const d = json.data;
        dwUpdateProfileBanner(d.banner_profile);

        document.getElementById('set-name').value = d.profile.name || '';
        document.getElementById('set-nip').value = d.profile.nip_nidn || '';
        document.getElementById('set-email').value = d.profile.email || '';
        document.getElementById('set-phone').value = d.profile.phone || '';

        const prodiSel = document.getElementById('set-prodi');
        prodiSel.innerHTML = (d.study_programs || []).map(sp =>
            `<option value="${sp.id}">${dwEsc(sp.name)}</option>`
        ).join('');
        if (d.profile.study_program_id) prodiSel.value = d.profile.study_program_id;

        const avBox = document.getElementById('avatar-preview-box');
        if (d.profile.avatar_url) {
            avBox.innerHTML = `<img src="${dwEsc(d.profile.avatar_url)}" alt="Avatar">`;
        } else {
            avBox.textContent = (d.profile.name || 'D').trim().charAt(0).toUpperCase();
        }

        document.getElementById('set-quota').value = d.preferences.student_quota ?? 24;
        document.getElementById('set-room').value = d.preferences.advising_room || '';
        prefState.online_consultation   = !!d.preferences.online_consultation;
        prefState.krs_submission_notif  = !!d.preferences.krs_submission_notif;
        prefState.allow_student_message = !!d.preferences.allow_student_message;
        prefState.monthly_email_report  = !!d.preferences.monthly_email_report;
        syncToggleUI();
    } catch (err) {
        alert(err.message);
    }
}

document.getElementById('avatar-file-input').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('avatar-preview-box').innerHTML = `<img src="${e.target.result}" alt="Preview">`;
    };
    reader.readAsDataURL(file);
});

async function savePengaturan() {
    const formData = new FormData();
    formData.append('name', document.getElementById('set-name').value.trim());
    formData.append('nip_nidn', document.getElementById('set-nip').value.trim());
    formData.append('study_program_id', document.getElementById('set-prodi').value);
    formData.append('email', document.getElementById('set-email').value.trim());
    formData.append('phone', document.getElementById('set-phone').value.trim());
    formData.append('student_quota', document.getElementById('set-quota').value || 24);
    formData.append('advising_room', document.getElementById('set-room').value.trim());

    Object.keys(prefState).forEach(k => formData.append(k, prefState[k] ? '1' : '0'));

    const avatarFile = document.getElementById('avatar-file-input').files[0];
    if (avatarFile) formData.append('avatar', avatarFile);

    try {
        const res = await fetch('/api/dosen-wali/pengaturan', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF },
            body: formData
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menyimpan perubahan');
        alert(json.message);
        loadPengaturan();
    } catch (err) {
        alert(err.message);
    }
}

async function savePassword() {
    const payload = {
        current_password: document.getElementById('pwd-current').value,
        new_password: document.getElementById('pwd-new').value,
        new_password_confirmation: document.getElementById('pwd-confirm').value,
    };
    try {
        const res = await fetch('/api/dosen-wali/pengaturan/password', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': DW_CSRF
            },
            body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memperbarui kata sandi');
        alert(json.message);
        document.getElementById('pwd-current').value = '';
        document.getElementById('pwd-new').value = '';
        document.getElementById('pwd-confirm').value = '';
    } catch (err) {
        alert(err.message);
    }
}

document.addEventListener('DOMContentLoaded', loadPengaturan);
</script>
@endpush
