@extends('bendahara.layouts.app')

@section('title', 'Kunci Akses KRS')
@section('breadcrumb', 'Kunci Akses KRS')

@section('content')
    <!-- TOP FILTER CARD -->
    <div class="ben-filter-card">
        <div class="ben-filter-top">
            <div>
                <h1 class="ben-filter-title">Kontrol Akses KRS (Kartu Rencana Studi)</h1>
                <div class="ben-filter-sub">Buka dan kunci akses pengisian KRS mahasiswa berdasarkan status pelunasan tunggakan biaya kuliah</div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="ben-btn ben-btn-red" onclick="window.BendaharaApp.bulkKrsAction('lock_overdue')">Kunci Massal (Tunggakan)</button>
                <button type="button" class="ben-btn ben-btn-green" onclick="window.BendaharaApp.bulkKrsAction('unlock_all')">Buka Massal Akses KRS</button>
            </div>
        </div>
        <div class="ben-filter-controls">
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Status Akses:</span>
                <select class="ben-ctrl-select" id="krs-flt-status">
                    <option value="all">Semua Status (Kunci &amp; Buka)</option>
                    <option value="locked">Terkunci</option>
                    <option value="open">Terbuka</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Program Studi:</span>
                <select class="ben-ctrl-select" id="krs-flt-prodi">
                    <option value="all">Semua S1</option>
                    <option value="S1 Sistem Informasi">S1 Sistem Informasi</option>
                    <option value="S1 Teknik Informatika">S1 Teknik Informatika</option>
                    <option value="S1 Ilmu Komputer">S1 Ilmu Komputer</option>
                    <option value="S1 Manajemen Informatika">S1 Manajemen Informatika</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Kondisi Tunggakan:</span>
                <select class="ben-ctrl-select" id="krs-flt-tunggakan">
                    <option value="all">Semua Kondisi</option>
                    <option value="over">Tunggakan &gt; Rp 1.000.000</option>
                    <option value="under">Tunggakan &le; Rp 1.000.000</option>
                </select>
            </div>
            <div class="ben-ctrl-group" style="flex:1;min-width:200px;">
                <span class="ben-ctrl-label">Cari Mahasiswa:</span>
                <input type="text" class="ben-ctrl-input" id="krs-flt-search" placeholder="Cari Nama / NIM...">
            </div>
        </div>
    </div>

    <!-- 3 SUMMARY CARDS -->
    <div class="ben-summary-3">
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/>
                </svg>
                <span>Akses KRS Terbuka</span>
            </div>
            <div class="ben-sum-val" id="krs-cnt-open">4 Mahasiswa</div>
            <div class="ben-sum-sub">Bisa mengisi KRS semester ganjil</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <span>Akses KRS Terkunci</span>
            </div>
            <div class="ben-sum-val" id="krs-cnt-locked">18 Mahasiswa</div>
            <div class="ben-sum-sub">Terblokir karena tunggakan biaya</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                <span>Tunggakan Belum Lunas</span>
            </div>
            <div class="ben-sum-val" id="krs-total-arrears">Rp 52.350.000</div>
            <div class="ben-sum-sub" id="krs-threshold-sub">Batas dispensasi: Tunggakan &lt; Rp 1.000.000</div>
        </div>
    </div>

    <!-- MAIN TABLE CARD -->
    <div class="ben-card">
        <div class="ben-card-head">
            <h2 class="ben-card-title">Daftar Mahasiswa &amp; Status Akses KRS Semester Ganjil 2026/2027</h2>
        </div>
        <div class="ben-table-wrap">
            <table class="ben-table ben-table-compact">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Program Studi</th>
                        <th>Total Tagihan</th>
                        <th>Sisa Tunggakan</th>
                        <th>Status Pembayaran</th>
                        <th>Status Akses KRS</th>
                        <th style="text-align:right;width:210px;">Aksi Kontrol</th>
                    </tr>
                </thead>
                <tbody id="krs-tbody"></tbody>
            </table>
        </div>
    </div>

    <!-- BOTTOM 2 CARDS -->
    <div class="ben-bottom-2">
        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Aturan &amp; Parameter Kunci Akses KRS Otomatis</div>
            <form onsubmit="submitKrsRule(event)">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;flex-wrap:wrap;">
                    <label style="font-size:12.5px;font-weight:700;color:#334155;">Batas Toleransi Tunggakan (Rp):</label>
                    <input type="number" class="ben-ctrl-input" id="krs-rule-threshold" min="0" step="100000" style="width:160px;" required>
                </div>
                <div style="font-size:11.5px;color:#64748b;margin-bottom:10px;">(Mahasiswa dengan tunggakan melebihi batas otomatis terkunci KRS-nya)</div>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                    <label style="display:flex;align-items:center;gap:7px;font-size:12px;color:#334155;cursor:pointer;">
                        <input type="checkbox" id="krs-rule-auto" checked>
                        <span>Kunci otomatis saat penutupan periode pembayaran (H-3 KRS)</span>
                    </label>
                    <button type="submit" class="ben-btn ben-btn-gold">Simpan Aturan Kunci KRS</button>
                </div>
            </form>
        </div>

        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Buka Akses Sementara (Dispensasi Khusus)</div>
            <form onsubmit="submitDispensation(event)">
                <div style="display:grid;grid-template-columns:1fr 1.3fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label class="ben-ctrl-label" style="display:block;margin-bottom:4px;">Masukkan NIM:</label>
                        <input type="text" class="ben-ctrl-input" id="disp-nim" value="22115924" style="width:100%;" required>
                    </div>
                    <div>
                        <label class="ben-ctrl-label" style="display:block;margin-bottom:4px;">Masa Berlaku Dispensasi:</label>
                        <input type="text" class="ben-ctrl-input" id="disp-date" value="s/d 15 Des 2026" style="width:100%;" required>
                    </div>
                </div>
                <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                    <div style="flex:1;min-width:180px;">
                        <label class="ben-ctrl-label" style="display:block;margin-bottom:4px;">Alasan:</label>
                        <input type="text" class="ben-ctrl-input" id="disp-reason" value="Ajuan cicilan disetujui / Surat perjanjian bermaterai" style="width:100%;" required>
                    </div>
                    <button type="submit" class="ben-btn ben-btn-outline" style="height:34px;">Beri Dispensasi Akses KRS</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function submitKrsRule(e) {
        e.preventDefault();
        window.BendaharaApp.updateKrsRule(
            document.getElementById('krs-rule-threshold').value,
            document.getElementById('krs-rule-auto').checked
        );
    }

    function submitDispensation(e) {
        e.preventDefault();
        const app = window.BendaharaApp;
        const nim = document.getElementById('disp-nim').value.trim();
        const date = document.getElementById('disp-date').value.trim();
        const reason = document.getElementById('disp-reason').value.trim();
        const ok = app.setStudentKrsLock(nim, false, `Dispensasi ${date}: ${reason}`);
        if (!ok) {
            app.toast('NIM Tidak Ditemukan', `Mahasiswa dengan NIM ${nim} tidak ditemukan dalam daftar.`, 'warning');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = window.BendaharaApp;
        const statusSel = document.getElementById('krs-flt-status');
        const prodiSel = document.getElementById('krs-flt-prodi');
        const tungSel = document.getElementById('krs-flt-tunggakan');
        const localSearch = document.getElementById('krs-flt-search');

        [statusSel, prodiSel, tungSel].forEach((el) => el?.addEventListener('change', () => render(app.getState(), app.getMetrics(), app.getSearch())));
        localSearch?.addEventListener('input', () => render(app.getState(), app.getMetrics(), app.getSearch()));

        function render(state, metrics, globalQuery) {
            const q = (localSearch?.value || globalQuery || '').toLowerCase().trim();
            const statusF = statusSel?.value || 'all';
            const prodiF = prodiSel?.value || 'all';
            const tungF = tungSel?.value || 'all';
            const threshold = Number(state.cohortBase?.krsLockThreshold ?? 1000000);

            const openCount = state.students.filter((s) => !s.krsLocked).length;
            const totalArrears = state.students.reduce((sum, s) => sum + Math.max(0, s.tagihan - (s.potongan || 0) - s.terbayar), 0);

            document.getElementById('krs-cnt-open').textContent = `${openCount} Mahasiswa`;
            document.getElementById('krs-cnt-locked').textContent = `${metrics.krsLockedCount} Mahasiswa`;
            document.getElementById('krs-total-arrears').textContent = app.formatRupiah(totalArrears);
            document.getElementById('krs-threshold-sub').textContent = `Batas dispensasi: Tunggakan < ${app.formatRupiah(threshold)}`;
            document.getElementById('krs-rule-threshold').value = threshold;
            document.getElementById('krs-rule-auto').checked = state.cohortBase?.autoLockBeforeKrs !== false;

            const rows = state.students.filter((s) => {
                const sisa = Math.max(0, s.tagihan - (s.potongan || 0) - s.terbayar);
                if (statusF === 'locked' && !s.krsLocked) return false;
                if (statusF === 'open' && s.krsLocked) return false;
                if (prodiF !== 'all' && s.prodi !== prodiF) return false;
                if (tungF === 'over' && sisa <= threshold) return false;
                if (tungF === 'under' && sisa > threshold) return false;
                if (q && !s.nama.toLowerCase().includes(q) && !s.nim.includes(q) && !s.prodi.toLowerCase().includes(q)) return false;
                return true;
            });

            document.getElementById('krs-tbody').innerHTML = rows.map((s) => {
                const net = Math.max(0, s.tagihan - (s.potongan || 0));
                const sisa = Math.max(0, net - s.terbayar);
                const payBadge = sisa <= 0
                    ? `<span class="ben-pill ben-pill-green">${app.esc(s.status || 'Lunas')}</span>`
                    : sisa > threshold
                        ? `<span class="ben-pill ben-pill-red">Tunggakan &gt; 1 Jt</span>`
                        : `<span class="ben-pill ben-pill-blue">Di Bawah Toleransi</span>`;

                return `
                    <tr>
                        <td style="font-family:monospace;font-weight:700;">${app.esc(s.nim)}</td>
                        <td><strong>${app.esc(s.nama)}</strong></td>
                        <td>${app.esc(s.prodi)}</td>
                        <td>${app.formatRupiah(net)}</td>
                        <td style="font-weight:800;color:${sisa > threshold ? '#dc2626' : '#0f172a'};">${app.formatRupiah(sisa)}</td>
                        <td>${payBadge}</td>
                        <td>${s.krsLocked
                            ? '<span class="ben-pill ben-pill-red">Terkunci</span>'
                            : `<span class="ben-pill ben-pill-green">${s.dispensationNote ? 'Terbuka (Dispensasi)' : 'Terbuka'}</span>`
                        }</td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;gap:5px;">
                                ${s.krsLocked
                                    ? `<button type="button" class="ben-btn ben-btn-green ben-btn-sm" onclick="window.BendaharaApp.setStudentKrsLock('${s.nim}', false)">Buka Akses</button>`
                                    : `<button type="button" class="ben-btn ben-btn-red ben-btn-sm" onclick="window.BendaharaApp.setStudentKrsLock('${s.nim}', true)">Kunci Akses</button>`
                                }
                                <button type="button" class="ben-btn ben-btn-ghost ben-btn-sm" onclick="window.BendaharaApp.toast('Peringatan Terkirim', 'Notifikasi tunggakan dikirim ke ${app.esc(s.nama)} (${app.esc(s.nim)}).', 'info')">Kirim Peringatan</button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('') || '<tr><td colspan="8" style="text-align:center;padding:24px;color:#64748b;">Tidak ada mahasiswa sesuai filter.</td></tr>';
        }
        app.subscribe(render);
        render(app.getState(), app.getMetrics(), app.getSearch());
    });
</script>
@endpush
