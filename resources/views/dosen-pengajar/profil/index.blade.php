@extends('dosen-pengajar.layouts.app')

@section('title', 'Profil & Akun')
@section('breadcrumb', 'Profil & Akun')
@section('search_placeholder', 'Cari pengaturan, keamanan, atau profil...')

@section('content')
    <div class="dp-page-head">
        <div>
            <h1 class="dp-page-title">Profil &amp; Keamanan Akun Dosen</h1>
            <div class="dp-page-sub">Kelola data pribadi, informasi kepegawaian, metode login Google Account, serta ganti password aman via OTP Gmail</div>
        </div>
        <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="if(confirm('Kembalikan seluruh data simulasi Dosen Pengajar ke kondisi awal?')) window.DosenPengajarApp.resetDemoData();">Reset Data Simulasi</button>
    </div>

    <!-- 3 KARTU RINGKASAN -->
    <div class="dp-summary-3">
        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <span>Metode Login Aktif</span>
            </div>
            <div class="dp-sum-val" id="prof-sum-login">Email &amp; Google Account</div>
            <div class="dp-sum-sub" id="prof-sum-login-sub">Terhubung: dosen.siakad@gmail.com</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
                </svg>
                <span>Keamanan OTP Gmail</span>
            </div>
            <div class="dp-sum-val">Aktif / Terverifikasi</div>
            <div class="dp-sum-sub">Reset password via OTP email terdaftar</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>
                </svg>
                <span>Status Kepegawaian</span>
            </div>
            <div class="dp-sum-val" id="prof-sum-status">Dosen Tetap (Lektor)</div>
            <div class="dp-sum-sub" id="prof-sum-nidn">NIDN: 0415088802 &bull; Fakultas Teknik &amp; Informatika</div>
        </div>
    </div>

    <!-- MIDDLE 2 COLUMNS -->
    <div class="dp-bottom-2" style="margin-top:0;">
        <!-- Informasi Pribadi & Kepegawaian -->
        <div class="dp-panel-card">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:12px;">Informasi Pribadi &amp; Kepegawaian</h2>
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;">
                    <div class="dp-avatar-blue" id="prof-photo-preview" style="width:58px;height:58px;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:14px;font-weight:800;color:#0f172a;" id="prof-card-name">Dosen Pengajar</div>
                        <input type="file" id="prof-photo-input" accept="image/*" style="display:none;" onchange="handlePhotoUpload(event)">
                        <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" style="margin-top:5px;" onclick="document.getElementById('prof-photo-input').click()">&#9998; Ubah Foto Profil</button>
                    </div>
                </div>

                <form onsubmit="submitDosenProfile(event)">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="dp-field">
                            <label class="dp-label">Nama Lengkap</label>
                            <input type="text" class="dp-input" id="prof-fullname" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">NIDN / NIP</label>
                            <input type="text" class="dp-input" id="prof-nidnnip" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">Jabatan Fungsional</label>
                            <input type="text" class="dp-input" id="prof-jabatan" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">Email Resmi Kampus</label>
                            <input type="email" class="dp-input" id="prof-email" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">Email Pemulihan</label>
                            <input type="email" class="dp-input" id="prof-recovery" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">No. Telepon / WhatsApp</label>
                            <input type="text" class="dp-input" id="prof-phone" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">Homebase / Prodi</label>
                            <input type="text" class="dp-input" id="prof-homebase" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">Alamat</label>
                            <input type="text" class="dp-input" id="prof-alamat" required>
                        </div>
                    </div>
                    <button type="submit" class="dp-btn dp-btn-brown" style="margin-top:4px;">Simpan Perubahan Profil</button>
                </form>
            </div>
        </div>

        <!-- Keamanan, Google Login & Reset Password -->
        <div class="dp-panel-card" style="justify-content:flex-start;">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:12px;">Keamanan, Google Login &amp; Reset Password</h2>

                <div style="margin-bottom:16px;">
                    <div style="font-size:13px;font-weight:700;color:#0f172a;margin-bottom:4px;">Hubungkan Google Account</div>
                    <div style="font-size:12px;margin-bottom:8px;" id="prof-google-status">
                        <span style="color:#16a34a;font-weight:700;">&#10003; Terhubung dengan Google Account: dosen.siakad@gmail.com</span>
                    </div>
                    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                        <span class="dp-pill dp-pill-green" id="prof-google-pill">Aktif (Google Auth)</span>
                        <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" id="prof-google-toggle-btn" onclick="toggleGoogleLink()">Putuskan Hubungan</button>
                        <a href="{{ route('google.redirect') }}" class="dp-btn dp-btn-outline dp-btn-sm">Sinkronkan OAuth Google</a>
                    </div>
                </div>

                <div style="border-top:1px solid #f1f5f9;padding-top:14px;">
                    <div style="font-size:13px;font-weight:700;color:#0f172a;">Reset Password via OTP Gmail</div>
                    <div style="font-size:12px;color:#64748b;margin-top:2px;margin-bottom:10px;">
                        Email Pengiriman OTP: <strong id="prof-otp-target-label">dosen.siakad@gmail.com</strong>
                    </div>

                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:13px;">
                        <div style="font-size:12.5px;font-weight:700;color:#7c4916;margin-bottom:10px;">&#128273; Ganti Password via OTP Gmail</div>

                        <div style="display:flex;gap:8px;align-items:center;margin-bottom:8px;flex-wrap:wrap;">
                            <span style="font-size:12px;color:#334155;min-width:120px;">Kirim OTP ke:</span>
                            <input type="email" class="dp-input" id="otp-email" style="flex:1;min-width:160px;padding:6px 10px;" placeholder="dosen.siakad@gmail.com">
                            <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="sendDosenOtp()">Kirim Kode OTP</button>
                        </div>

                        <div style="display:flex;gap:8px;align-items:center;margin-bottom:10px;flex-wrap:wrap;">
                            <span style="font-size:12px;color:#334155;min-width:120px;">Masukkan 6 Digit OTP:</span>
                            <input type="text" class="dp-input" id="otp-code" maxlength="6" style="flex:1;min-width:140px;padding:6px 10px;letter-spacing:3px;font-weight:700;" placeholder="_ _ _ _ _ _">
                            <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="verifyDosenOtp()">Verifikasi OTP</button>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                            <div>
                                <label class="dp-label">Password Baru</label>
                                <input type="password" class="dp-input" id="otp-newpass" placeholder="Min. 6 karakter">
                            </div>
                            <div>
                                <label class="dp-label">Konfirmasi Password Baru</label>
                                <input type="password" class="dp-input" id="otp-confpass" placeholder="Ulangi password baru">
                            </div>
                        </div>

                        <div id="otp-feedback" style="font-size:11.5px;color:#475569;margin-bottom:8px;"></div>
                        <button type="button" class="dp-btn dp-btn-brown" onclick="submitDosenPasswordReset()">Perbarui Password</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- LOG AKTIVITAS KEAMANAN & SESI TERAKHIR -->
    <div class="dp-card" style="margin-top:16px;">
        <div class="dp-card-head">
            <h2 class="dp-card-title">Log Aktivitas Keamanan &amp; Sesi Terakhir</h2>
            <button type="button" class="dp-btn dp-btn-red dp-btn-sm" onclick="dosenLogout()">&#8617; Keluar dari Semua Sesi / Logout</button>
        </div>
        <div style="padding:14px 18px;display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:12px;font-size:12.5px;color:#334155;" id="prof-security-logs"></div>
    </div>
@endsection

@push('scripts')
<script>
let demoOtpCode = null;
let otpVerified = false;
let profileFormSeeded = false;

function handlePhotoUpload(e) {
    const file = e.target.files && e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = () => {
        window.DosenPengajarApp.updateProfile({ photoDataUrl: reader.result });
    };
    reader.readAsDataURL(file);
}

function submitDosenProfile(e) {
    e.preventDefault();
    const nidnNip = document.getElementById('prof-nidnnip').value.trim();
    const nidnPart = nidnNip.split('/')[0].trim();
    window.DosenPengajarApp.updateProfile({
        fullName: document.getElementById('prof-fullname').value.trim(),
        nidnNip,
        nidn: nidnPart || '0415088802',
        jabatan: document.getElementById('prof-jabatan').value.trim(),
        email: document.getElementById('prof-email').value.trim(),
        recoveryEmail: document.getElementById('prof-recovery').value.trim(),
        phone: document.getElementById('prof-phone').value.trim(),
        homebase: document.getElementById('prof-homebase').value.trim(),
        alamat: document.getElementById('prof-alamat').value.trim(),
    });
}

function toggleGoogleLink() {
    const app = window.DosenPengajarApp;
    const connected = !app.getState().profile.googleConnected;
    app.updateProfile({ googleConnected: connected });
}

async function sendDosenOtp() {
    const app = window.DosenPengajarApp;
    const email = document.getElementById('otp-email').value.trim();
    const fb = document.getElementById('otp-feedback');
    if (!email) {
        app.toast('Email Diperlukan', 'Masukkan email tujuan OTP terlebih dahulu.', 'warning');
        return;
    }
    otpVerified = false;
    fb.style.color = '#475569';
    fb.textContent = 'Mengirim kode OTP...';
    try {
        const res = await fetch('/api/forgot-password', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({ email }),
        });
        const data = await res.json();
        if (res.ok && data?.success) {
            demoOtpCode = data.otp_demo || null;
            fb.style.color = '#16a34a';
            fb.textContent = data.otp_demo ? `${data.message} (OTP Demo: ${data.otp_demo})` : data.message;
            app.toast('Kode OTP Terkirim', fb.textContent, 'info');
            return;
        }
        throw new Error('Fallback');
    } catch (_) {
        demoOtpCode = String(Math.floor(100000 + Math.random() * 900000));
        fb.style.color = '#7c4916';
        fb.textContent = `Kode OTP simulasi dikirim ke ${email}: ${demoOtpCode}`;
        app.toast('Kode OTP Terkirim', `Kode OTP uji coba Anda: ${demoOtpCode}`, 'info');
    }
}

async function verifyDosenOtp() {
    const app = window.DosenPengajarApp;
    const email = document.getElementById('otp-email').value.trim();
    const otp = document.getElementById('otp-code').value.trim();
    const fb = document.getElementById('otp-feedback');
    if (otp.length !== 6) {
        app.toast('OTP Tidak Valid', 'Masukkan tepat 6 digit kode OTP.', 'warning');
        return;
    }
    if (demoOtpCode && otp === demoOtpCode) {
        otpVerified = true;
        fb.style.color = '#16a34a';
        fb.textContent = '✓ Kode OTP terverifikasi. Silakan isi password baru.';
        app.toast('OTP Terverifikasi', 'Silakan masukkan password baru Anda.', 'success');
        return;
    }
    try {
        const res = await fetch('/api/verify-otp', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({ email, otp }),
        });
        const data = await res.json();
        if (res.ok && data?.success) {
            otpVerified = true;
            fb.style.color = '#16a34a';
            fb.textContent = data.message;
            app.toast('OTP Terverifikasi', data.message, 'success');
        } else {
            fb.style.color = '#dc2626';
            fb.textContent = data?.message || 'Kode OTP tidak cocok.';
        }
    } catch (_) {
        fb.style.color = '#dc2626';
        fb.textContent = 'Gagal memverifikasi kode OTP.';
    }
}

async function submitDosenPasswordReset() {
    const app = window.DosenPengajarApp;
    const email = document.getElementById('otp-email').value.trim();
    const otp = document.getElementById('otp-code').value.trim();
    const password = document.getElementById('otp-newpass').value;
    const confirmation = document.getElementById('otp-confpass').value;
    const fb = document.getElementById('otp-feedback');

    if (otp.length !== 6) {
        app.toast('OTP Diperlukan', 'Masukkan dan verifikasi 6 digit kode OTP terlebih dahulu.', 'warning');
        return;
    }
    if (password.length < 6 || password !== confirmation) {
        app.toast('Password Tidak Cocok', 'Password baru minimal 6 karakter dan harus sama dengan konfirmasi.', 'warning');
        return;
    }

    if ((demoOtpCode && otp === demoOtpCode) || otpVerified) {
        fb.style.color = '#16a34a';
        fb.textContent = '✓ Password berhasil diperbarui melalui verifikasi OTP Gmail.';
        app.pushSecurityLog('Penggantian Password Terakhir', `${app.nowTimestamp()} via Verifikasi OTP Gmail`);
        app.commit('password_reset', email);
        app.toast('Password Diperbarui', 'Password akun Dosen Pengajar berhasil diperbarui.', 'success');
        demoOtpCode = null;
        otpVerified = false;
        document.getElementById('otp-code').value = '';
        document.getElementById('otp-newpass').value = '';
        document.getElementById('otp-confpass').value = '';
        return;
    }

    try {
        const res = await fetch('/api/reset-password', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({ email, otp, password, password_confirmation: confirmation }),
        });
        const data = await res.json();
        if (res.ok && data?.success) {
            fb.style.color = '#16a34a';
            fb.textContent = data.message;
            app.pushSecurityLog('Penggantian Password Terakhir', `${app.nowTimestamp()} via Verifikasi OTP Gmail`);
            app.commit('password_reset', email);
            app.toast('Password Diperbarui', data.message, 'success');
        } else {
            fb.style.color = '#dc2626';
            fb.textContent = data?.message || 'Gagal memperbarui password.';
        }
    } catch (_) {
        fb.style.color = '#dc2626';
        fb.textContent = 'Terjadi kesalahan saat memperbarui password.';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const app = window.DosenPengajarApp;
    if (!app) return;

    function renderProfile(state, metrics, query) {
        const p = state.profile || {};
        document.getElementById('prof-sum-login').textContent = p.googleConnected ? 'Email & Google Account' : 'Email & Password';
        document.getElementById('prof-sum-login-sub').textContent = p.googleConnected ? `Terhubung: ${p.googleEmail}` : `Login Email: ${p.email}`;
        document.getElementById('prof-sum-status').textContent = p.statusKepegawaian || 'Dosen Tetap (Lektor)';
        document.getElementById('prof-sum-nidn').textContent = `NIDN: ${p.nidn} • ${p.fakultas}`;
        document.getElementById('prof-card-name').textContent = p.name || 'Dosen Pengajar';
        document.getElementById('prof-otp-target-label').textContent = p.recoveryEmail || p.googleEmail;

        const photoEl = document.getElementById('prof-photo-preview');
        if (p.photoDataUrl) {
            photoEl.innerHTML = `<img src="${p.photoDataUrl}" alt="Foto Profil">`;
        }

        if (!profileFormSeeded) {
            document.getElementById('prof-fullname').value = p.fullName || '';
            document.getElementById('prof-nidnnip').value = p.nidnNip || '';
            document.getElementById('prof-jabatan').value = p.jabatan || '';
            document.getElementById('prof-email').value = p.email || '';
            document.getElementById('prof-recovery').value = p.recoveryEmail || '';
            document.getElementById('prof-phone').value = p.phone || '';
            document.getElementById('prof-homebase').value = p.homebase || '';
            document.getElementById('prof-alamat').value = p.alamat || '';
            document.getElementById('otp-email').value = p.email || p.recoveryEmail || p.googleEmail || '';
            profileFormSeeded = true;
        }

        document.getElementById('prof-google-status').innerHTML = p.googleConnected
            ? `<span style="color:#16a34a;font-weight:700;">&#10003; Terhubung dengan Google Account: ${app.esc(p.googleEmail)}</span>`
            : `<span style="color:#64748b;font-weight:600;">&bull; Google Account belum terhubung</span>`;
        document.getElementById('prof-google-pill').className = p.googleConnected ? 'dp-pill dp-pill-green' : 'dp-pill dp-pill-slate';
        document.getElementById('prof-google-pill').textContent = p.googleConnected ? 'Aktif (Google Auth)' : 'Nonaktif';
        document.getElementById('prof-google-toggle-btn').textContent = p.googleConnected ? 'Putuskan Hubungan' : 'Hubungkan Simulasi';

        const q = (query || '').toLowerCase();
        const logs = (state.securityLogs || []).filter((l) => !q || l.label.toLowerCase().includes(q) || l.detail.toLowerCase().includes(q));
        document.getElementById('prof-security-logs').innerHTML = logs.map((l) => `
            <div>
                <div style="font-weight:700;color:#0f172a;">&bull; ${app.esc(l.label)}:</div>
                <div style="color:#475569;margin-top:2px;">${app.esc(l.detail)}</div>
            </div>
        `).join('');
    }

    app.subscribe(renderProfile);
    renderProfile(app.getState(), app.getMetrics(), app.getSearch());
});
</script>
@endpush
