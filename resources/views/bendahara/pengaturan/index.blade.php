@extends('bendahara.layouts.app')

@section('title', 'Pengaturan & Akun')
@section('breadcrumb', 'Pengaturan & Akun')

@section('content')
    <!-- TOP INTRO CARD -->
    <div class="ben-filter-card" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;">
        <div>
            <h1 class="ben-filter-title">Pengaturan Akun &amp; Keamanan Bendahara</h1>
            <div class="ben-filter-sub">Kelola profil, metode login (Email, Google Account), reset password via OTP Gmail, dan hak akses otorisasi bendahara</div>
        </div>
        <button type="button" class="ben-btn ben-btn-ghost" onclick="if(confirm('Kembalikan seluruh data simulasi Bendahara ke kondisi awal?')) window.BendaharaApp.resetDemoData();">Reset Data Simulasi</button>
    </div>

    <!-- TOP 3-COLUMN CARDS -->
    <div class="ben-summary-3">
        <!-- 1. Metode Login & Hubungkan Akun -->
        <div class="ben-panel-card" style="justify-content:flex-start;">
            <div style="font-size:14px;font-weight:800;color:#0f172a;">Metode Login &amp; Hubungkan Akun</div>
            <div style="font-size:12px;color:#16a34a;font-weight:700;" id="set-google-badge">✓ Login Terhubung dengan Google</div>
            <div style="font-size:12px;color:#334155;">Google Account: <strong id="set-google-email">bendahara.siakad@gmail.com</strong></div>
            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <button type="button" class="ben-btn ben-btn-outline ben-btn-sm" id="btn-toggle-google" onclick="toggleGoogleLink()">Putuskan Hubungan</button>
                <a href="{{ route('google.redirect') }}" class="ben-btn ben-btn-gold ben-btn-sm">Terhubung dengan Google Account</a>
            </div>
            <div style="border-top:1px solid #f1f5f9;padding-top:10px;display:flex;align-items:center;justify-content:space-between;gap:8px;">
                <div style="font-size:11.5px;color:#475569;"><strong>Login Email &amp; Password:</strong><br><span id="set-login-email">bendahara@siakad.ac.id</span> (Aktif)</div>
                <button type="button" class="ben-btn ben-btn-outline ben-btn-sm" onclick="document.getElementById('otp-code')?.focus()">Ubah Password</button>
            </div>
        </div>

        <!-- 2. Reset Password via OTP Gmail -->
        <div class="ben-panel-card" style="justify-content:flex-start;">
            <div style="font-size:14px;font-weight:800;color:#0f172a;">Reset Password via OTP Gmail</div>
            <div style="font-size:12px;color:#334155;">Keamanan OTP Gmail: <strong style="color:#16a34a;">Aktif</strong></div>
            <div style="font-size:11.5px;color:#64748b;line-height:1.45;">Gunakan kode OTP 6-digit yang dikirim ke Gmail untuk reset password &amp; otorisasi transaksi besar.</div>
            <div style="font-size:12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:7px;padding:7px 10px;color:#334155;">
                Email Pemulihan: <strong id="set-recovery-email">bendahara.siakad@gmail.com</strong>
            </div>
            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <button type="button" class="ben-btn ben-btn-gold ben-btn-sm" onclick="sendBendaharaOtp()">Kirim Kode OTP Uji Coba</button>
                <button type="button" class="ben-btn ben-btn-ghost ben-btn-sm" onclick="document.getElementById('otp-email')?.focus()">Pengaturan OTP</button>
            </div>
        </div>

        <!-- 3. Otoritas & Hak Akses Bendahara -->
        <div class="ben-panel-card" style="justify-content:flex-start;">
            <div style="font-size:14px;font-weight:800;color:#0f172a;">Otoritas &amp; Hak Akses Bendahara</div>
            <div style="font-size:12.5px;font-weight:700;color:#334155;">Bendahara Utama (Finance Admin)</div>
            <div style="font-size:12px;color:#334155;line-height:1.7;">
                <div><span style="color:#16a34a;font-weight:800;">✓</span> Atur Tarif &amp; Biaya Semester</div>
                <div><span style="color:#16a34a;font-weight:800;">✓</span> Verifikasi Pembayaran Manual</div>
                <div><span style="color:#16a34a;font-weight:800;">✓</span> Approval Cicilan Mahasiswa</div>
                <div><span style="color:#16a34a;font-weight:800;">✓</span> Kontrol Buka/Kunci Akses KRS</div>
                <div><span style="color:#16a34a;font-weight:800;">✓</span> Generate Laporan Keuangan</div>
            </div>
        </div>
    </div>

    <!-- MIDDLE 2-COLUMN CARDS -->
    <div class="ben-bottom-2">
        <!-- Detail Profil & Informasi Akun -->
        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Detail Profil &amp; Informasi Akun</div>
            <form onsubmit="submitProfileForm(event)" style="display:flex;gap:18px;align-items:flex-start;flex-wrap:wrap;">
                <div style="display:flex;flex-direction:column;align-items:center;gap:8px;">
                    <div class="ben-avatar-blue" style="width:74px;height:74px;">
                        <svg width="42" height="42" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </div>
                    <button type="button" class="ben-btn ben-btn-ghost ben-btn-sm" onclick="window.BendaharaApp.toast('Foto Profil', 'Avatar profil Bendahara menggunakan identitas resmi unit keuangan.', 'info')">Ubah Foto</button>
                </div>
                <div style="flex:1;min-width:230px;">
                    <div class="ben-field">
                        <label class="ben-label">Nama Lengkap</label>
                        <input type="text" class="ben-input" id="set-authname" required>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="ben-field">
                            <label class="ben-label">NIP / Identitas</label>
                            <input type="text" class="ben-input" id="set-nip" required>
                        </div>
                        <div class="ben-field">
                            <label class="ben-label">No. WhatsApp / Telepon</label>
                            <input type="text" class="ben-input" id="set-phone" required>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="ben-field">
                            <label class="ben-label">Unit Kerja</label>
                            <input type="text" class="ben-input" id="set-unit" required>
                        </div>
                        <div class="ben-field">
                            <label class="ben-label">Email Akun</label>
                            <input type="email" class="ben-input" id="set-email" required>
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <button type="submit" class="ben-btn ben-btn-gold">Simpan Perubahan Profil</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Keamanan & Pengaturan Reset Password -->
        <div class="ben-panel-card" style="justify-content:flex-start;">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Keamanan &amp; Pengaturan Reset Password</div>
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px;">
                <div style="font-size:13px;font-weight:800;color:#0f172a;">Reset Password Baru &amp; Verifikasi OTP Gmail</div>
                <div style="font-size:11.5px;color:#64748b;margin-top:2px;margin-bottom:10px;">Reset password aman melalui OTP yang dikirim ke email terdaftar</div>

                <div style="font-size:12px;font-weight:700;color:#92400e;margin-bottom:8px;">🔑 Reset Password Via OTP Gmail</div>
                <div style="display:flex;gap:8px;margin-bottom:8px;">
                    <input type="email" class="ben-input" id="otp-email" placeholder="bendahara@siakad.ac.id">
                    <button type="button" class="ben-btn ben-btn-gold" onclick="sendBendaharaOtp()">Kirim OTP</button>
                </div>
                <div style="display:flex;gap:8px;margin-bottom:8px;">
                    <input type="text" class="ben-input" id="otp-code" placeholder="Masukkan Kode OTP (6 Digit)">
                    <input type="password" class="ben-input" id="otp-newpass" placeholder="Password Baru (min. 6)">
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
                    <div id="otp-feedback" style="font-size:11.5px;color:#475569;"></div>
                    <button type="button" class="ben-btn ben-btn-gold" onclick="submitOtpReset()">Perbarui Password</button>
                </div>
            </div>
        </div>
    </div>

    <!-- BOTTOM FULL-WIDTH SECURITY LOG -->
    <div class="ben-card" style="margin-top:16px;">
        <div class="ben-card-head">
            <h2 class="ben-card-title">Log Aktivitas Keamanan &amp; Sesi Terakhir (Security Log)</h2>
            <button type="button" class="ben-btn ben-btn-red ben-btn-sm" onclick="bendaharaLogout()">Keluar dari Semua Sesi / Logout</button>
        </div>
        <div style="padding:14px 18px;font-size:12.5px;color:#334155;" id="set-security-logs"></div>
    </div>
@endsection

@push('scripts')
<script>
    let demoOtpCode = null;

    function submitProfileForm(e) {
        e.preventDefault();
        window.BendaharaApp.updateProfile({
            authName: document.getElementById('set-authname').value.trim(),
            nip: document.getElementById('set-nip').value.trim(),
            phone: document.getElementById('set-phone').value.trim(),
            unit: document.getElementById('set-unit').value.trim(),
            email: document.getElementById('set-email').value.trim(),
        });
    }

    function toggleGoogleLink() {
        const app = window.BendaharaApp;
        app.updateProfile({ googleConnected: !app.getState().profile.googleConnected });
    }

    async function sendBendaharaOtp() {
        const app = window.BendaharaApp;
        const email = document.getElementById('otp-email').value.trim();
        const fb = document.getElementById('otp-feedback');
        if (!email) {
            app.toast('Email Diperlukan', 'Masukkan email akun terlebih dahulu.', 'warning');
            return;
        }
        fb.textContent = 'Mengirim OTP...';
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
                fb.style.color = '#16a34a';
                fb.textContent = data.otp_demo ? `${data.message} (OTP Demo: ${data.otp_demo})` : (data.message || 'Kode OTP dikirim ke email.');
                app.toast('Kode OTP Terkirim', fb.textContent, 'info');
                return;
            }
            throw new Error('Fallback');
        } catch (_) {
            demoOtpCode = String(Math.floor(100000 + Math.random() * 900000));
            fb.style.color = '#a27a18';
            fb.textContent = `Kode OTP simulasi: ${demoOtpCode}`;
            app.toast('Kode OTP Terkirim', `Kode OTP uji coba Anda: ${demoOtpCode}`, 'info');
        }
    }

    async function submitOtpReset() {
        const app = window.BendaharaApp;
        const email = document.getElementById('otp-email').value.trim();
        const otp = document.getElementById('otp-code').value.trim();
        const password = document.getElementById('otp-newpass').value;
        const fb = document.getElementById('otp-feedback');

        if (!otp || password.length < 6) {
            app.toast('Input Tidak Lengkap', 'Masukkan kode OTP dan password baru minimal 6 karakter.', 'warning');
            return;
        }

        if (demoOtpCode && otp === demoOtpCode) {
            fb.style.color = '#16a34a';
            fb.textContent = 'Password berhasil diperbarui.';
            app.pushSecurityLog('Reset Password via OTP Gmail berhasil');
            app.commit('otp_reset_demo', email);
            app.toast('Password Direset', 'Password akun Bendahara berhasil diperbarui.', 'success');
            demoOtpCode = null;
            return;
        }

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const vRes = await fetch('/api/verify-otp', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ email, otp }),
            });
            const vData = await vRes.json();
            if (!vRes.ok || !vData?.success) {
                fb.style.color = '#dc2626';
                fb.textContent = vData?.message || 'Kode OTP tidak valid.';
                return;
            }
            const rRes = await fetch('/api/reset-password', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ email, otp, password, password_confirmation: password }),
            });
            const rData = await rRes.json();
            if (rRes.ok && rData?.success) {
                fb.style.color = '#16a34a';
                fb.textContent = rData.message || 'Password berhasil diperbarui.';
                app.toast('Password Direset', 'Password akun Bendahara berhasil diperbarui.', 'success');
            } else {
                fb.style.color = '#dc2626';
                fb.textContent = rData?.message || 'Gagal mereset password.';
            }
        } catch (_) {
            fb.style.color = '#dc2626';
            fb.textContent = 'Gagal memverifikasi OTP.';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = window.BendaharaApp;
        function render(state) {
            const p = state.profile || {};
            document.getElementById('set-authname').value = p.authName || '';
            document.getElementById('set-nip').value = p.nip || '';
            document.getElementById('set-phone').value = p.phone || '+62 812-3456-7890';
            document.getElementById('set-unit').value = p.unit || '';
            document.getElementById('set-email').value = p.email || '';
            document.getElementById('set-login-email').textContent = p.email || 'bendahara@siakad.ac.id';
            document.getElementById('set-google-email').textContent = p.googleEmail || p.email;
            document.getElementById('set-recovery-email').textContent = p.googleEmail || p.email;
            if (!document.getElementById('otp-email').value) {
                document.getElementById('otp-email').value = p.email || p.googleEmail || '';
            }

            document.getElementById('set-google-badge').innerHTML = p.googleConnected
                ? '<span style="color:#16a34a;">✓ Login Terhubung dengan Google</span>'
                : '<span style="color:#64748b;">• Belum Terhubung dengan Google</span>';
            document.getElementById('btn-toggle-google').textContent = p.googleConnected ? 'Putuskan Hubungan' : 'Aktifkan Simulasi';

            const logs = state.securityLogs || [];
            document.getElementById('set-security-logs').innerHTML = logs.map((l) => `
                <div style="padding:4px 0;border-bottom:1px solid #f8fafc;">• <strong>${app.esc(l.time)}</strong> &nbsp;|&nbsp; ${app.esc(l.desc)}</div>
            `).join('');
        }
        app.subscribe(render);
        render(app.getState());
    });
</script>
@endpush
