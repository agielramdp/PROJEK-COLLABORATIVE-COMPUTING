@extends('bendahara.layouts.app')

@section('title', 'Tagihan Mahasiswa')
@section('breadcrumb', 'Tagihan Mahasiswa')

@section('content')
    <!-- TOP FILTER CARD -->
    <div class="ben-filter-card">
        <div class="ben-filter-top">
            <div>
                <h1 class="ben-filter-title">Atur &amp; Rincian Tagihan Biaya Mahasiswa</h1>
                <div class="ben-filter-sub">Rincian &amp; Pembaruan Status Tagihan Mahasiswa</div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="ben-btn ben-btn-gold" onclick="openBenModal('modal-add-tagihan')">+ Buat Tagihan Baru</button>
                <button type="button" class="ben-btn ben-btn-gold" onclick="window.BendaharaApp.exportCsv('tunggakan')">Ekspor Tagihan</button>
            </div>
        </div>
        <div class="ben-filter-controls">
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Tahun Akademik:</span>
                <select class="ben-ctrl-select" id="tag-flt-ta">
                    <option value="2026/2027 Ganjil">2026/2027 Ganjil</option>
                    <option value="2025/2026 Genap">2025/2026 Genap</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Program Studi:</span>
                <select class="ben-ctrl-select" id="tag-flt-prodi">
                    <option value="all">Semua S1</option>
                    <option value="S1 Sistem Informasi">S1 Sistem Informasi</option>
                    <option value="S1 Teknik Informatika">S1 Teknik Informatika</option>
                    <option value="S1 Ilmu Komputer">S1 Ilmu Komputer</option>
                    <option value="S1 Manajemen Informatika">S1 Manajemen Informatika</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Status Tagihan:</span>
                <select class="ben-ctrl-select" id="tag-flt-status">
                    <option value="all">Semua Status</option>
                    <option value="belum_lunas">Belum Lunas / Tunggakan</option>
                    <option value="cicilan">Cicilan Aktif</option>
                    <option value="lunas">Lunas</option>
                </select>
            </div>
            <div class="ben-ctrl-group" style="flex:1;min-width:200px;">
                <span class="ben-ctrl-label">Cari Mahasiswa:</span>
                <input type="text" class="ben-ctrl-input" id="tag-flt-search" placeholder="Cari Nama / NIM...">
            </div>
        </div>
    </div>

    <!-- 3 SUMMARY CARDS -->
    <div class="ben-summary-3">
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span>Total Mahasiswa Ditagih</span>
            </div>
            <div class="ben-sum-val" id="tag-sum-total-mhs">2.410 Mahasiswa</div>
            <div class="ben-sum-sub" id="tag-sum-smt">Semester Ganjil 2026/2027</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                <span>Tagihan Belum Lunas</span>
            </div>
            <div class="ben-sum-val" id="tag-sum-unpaid">Rp 1.129.500.000</div>
            <div class="ben-sum-sub" id="tag-sum-unpaid-cnt">18 Mahasiswa menunggak</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/><polyline points="8.5 12.5 11 15 15.5 9.5"/>
                </svg>
                <span>Tagihan Lunas / Terverifikasi</span>
            </div>
            <div class="ben-sum-val" id="tag-sum-paid">Rp 3.120.500.000</div>
            <div class="ben-sum-sub" id="tag-sum-paid-cnt">92% dari Total Tagihan</div>
        </div>
    </div>

    <!-- MAIN TABLE CARD -->
    <div class="ben-card">
        <div class="ben-card-head">
            <h2 class="ben-card-title">Daftar Rincian Tagihan Pendidikan Mahasiswa</h2>
            <span class="ben-card-subtitle" id="tag-table-count">Menampilkan 22 mahasiswa aktif</span>
        </div>
        <div class="ben-table-wrap">
            <table class="ben-table ben-table-compact">
                <thead>
                    <tr>
                        <th style="width:36px;"><input type="checkbox" id="tag-check-all" title="Pilih semua"></th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Program Studi</th>
                        <th>Total Tagihan</th>
                        <th>Terbayar</th>
                        <th>Sisa Tunggakan</th>
                        <th>Status</th>
                        <th style="text-align:right;width:210px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tagihan-tbody"></tbody>
            </table>
        </div>
    </div>

    <!-- BOTTOM 2 CARDS -->
    <div class="ben-bottom-2">
        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Aksi Massal &amp; Pembaruan Tagihan</div>
            <div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <span style="font-size:12px;color:#475569;font-weight:600;">Pilih tindakan untuk mahasiswa terpilih:</span>
                    <select class="ben-ctrl-select" id="tag-bulk-action">
                        <option value="">Pilih Tindakan</option>
                        <option value="unlock_krs">Buka Akses KRS Terpilih</option>
                        <option value="lock_krs">Kunci KRS Massal Terpilih</option>
                        <option value="reminder">Kirim Reminder Tagihan</option>
                    </select>
                    <button type="button" class="ben-btn ben-btn-gold" onclick="applyTagihanBulkAction()">Terapkan Aksi Massal</button>
                </div>
                <div style="font-size:11.5px;color:#64748b;margin-top:8px;">Contoh: Kirim Reminder Tagihan via Email, Kunci KRS Massal, atau Buka Akses KRS Terpilih</div>
            </div>
        </div>

        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Ringkasan Komponen Tagihan Semester Ini</div>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                <div style="font-size:12px;color:#334155;line-height:1.55;" id="tag-tariff-summary">
                    UKT Pokok: Rp 4.500.000 | Biaya SKS: Rp 150.000/SKS<br>Kemahasiswaan: Rp 350.000
                </div>
                <a href="{{ route('bendahara.biaya-tarif') }}" class="ben-btn ben-btn-outline">Sesuaikan Komponen Tagihan</a>
            </div>
        </div>
    </div>

    <!-- MODAL BUAT TAGIHAN -->
    <div class="ben-modal-backdrop" id="modal-add-tagihan">
        <div class="ben-modal">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title">Buat / Tambah Tagihan Mahasiswa</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('modal-add-tagihan')">&times;</button>
            </div>
            <form onsubmit="submitAddTagihan(event)">
                <div class="ben-modal-body">
                    <div style="display:grid;grid-template-columns:1fr 1.6fr;gap:12px;">
                        <div class="ben-field">
                            <label class="ben-label">NIM</label>
                            <input type="text" class="ben-input" id="tag-nim" placeholder="24115300" required>
                        </div>
                        <div class="ben-field">
                            <label class="ben-label">Nama Mahasiswa</label>
                            <input type="text" class="ben-input" id="tag-nama" placeholder="Nama lengkap" required>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:2fr 1fr;gap:12px;">
                        <div class="ben-field">
                            <label class="ben-label">Program Studi</label>
                            <select class="ben-select" id="tag-prodi">
                                <option value="S1 Sistem Informasi">S1 Sistem Informasi</option>
                                <option value="S1 Teknik Informatika">S1 Teknik Informatika</option>
                                <option value="S1 Ilmu Komputer">S1 Ilmu Komputer</option>
                                <option value="S1 Manajemen Informatika">S1 Manajemen Informatika</option>
                            </select>
                        </div>
                        <div class="ben-field">
                            <label class="ben-label">Semester</label>
                            <input type="number" class="ben-input" id="tag-smt" value="3" min="1" max="14" required>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="ben-field" style="margin-bottom:0;">
                            <label class="ben-label">Nominal Tagihan (Rp)</label>
                            <input type="number" class="ben-input" id="tag-nominal" value="4500000" min="0" step="50000" required>
                        </div>
                        <div class="ben-field" style="margin-bottom:0;">
                            <label class="ben-label">Potongan Awal (Rp)</label>
                            <input type="number" class="ben-input" id="tag-potongan" value="0" min="0" step="50000">
                        </div>
                    </div>
                </div>
                <div class="ben-modal-foot">
                    <button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-add-tagihan')">Batal</button>
                    <button type="submit" class="ben-btn ben-btn-gold">Simpan Tagihan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL ATUR / BAYAR TAGIHAN -->
    <div class="ben-modal-backdrop" id="modal-pay-direct">
        <div class="ben-modal" style="max-width:460px;">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title">Atur &amp; Perbarui Pembayaran Tagihan</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('modal-pay-direct')">&times;</button>
            </div>
            <form onsubmit="submitDirectPay(event)">
                <input type="hidden" id="dp-nim">
                <div class="ben-modal-body">
                    <div id="dp-student-info" style="font-size:13px;font-weight:700;color:#0f172a;margin-bottom:12px;"></div>
                    <div class="ben-field">
                        <label class="ben-label">Nominal Pembayaran Masuk (Rp)</label>
                        <input type="number" class="ben-input" id="dp-nominal" min="50000" step="50000" required>
                    </div>
                    <div class="ben-field" style="margin-bottom:0;">
                        <label class="ben-label">Metode Pembayaran</label>
                        <select class="ben-select" id="dp-metode">
                            <option value="Tunai Loket Keuangan">Tunai Loket Keuangan</option>
                            <option value="EDC / QRIS Kampus">EDC / QRIS Kampus</option>
                            <option value="Transfer Terkonfirmasi">Transfer Terkonfirmasi</option>
                        </select>
                    </div>
                </div>
                <div class="ben-modal-foot">
                    <button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-pay-direct')">Batal</button>
                    <button type="submit" class="ben-btn ben-btn-green">Catat &amp; Verifikasi</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function submitAddTagihan(e) {
        e.preventDefault();
        window.BendaharaApp.addInvoice({
            nim: document.getElementById('tag-nim').value.trim(),
            nama: document.getElementById('tag-nama').value.trim(),
            prodi: document.getElementById('tag-prodi').value,
            semester: document.getElementById('tag-smt').value,
            tagihan: document.getElementById('tag-nominal').value,
            potongan: document.getElementById('tag-potongan').value,
            terbayar: 0,
        });
        e.target.reset();
        closeBenModal('modal-add-tagihan');
    }

    function openDirectPay(nim) {
        const app = window.BendaharaApp;
        const st = app.getState().students.find((s) => s.nim === nim);
        if (!st) return;
        const sisa = Math.max(0, st.tagihan - (st.potongan || 0) - st.terbayar);
        document.getElementById('dp-nim').value = st.nim;
        document.getElementById('dp-student-info').textContent = `${st.nama} (${st.nim}) • Sisa Tunggakan: ${app.formatRupiah(sisa)}`;
        document.getElementById('dp-nominal').value = sisa > 0 ? sisa : 500000;
        openBenModal('modal-pay-direct');
    }

    function submitDirectPay(e) {
        e.preventDefault();
        window.BendaharaApp.recordDirectPayment(
            document.getElementById('dp-nim').value,
            document.getElementById('dp-nominal').value,
            document.getElementById('dp-metode').value
        );
        closeBenModal('modal-pay-direct');
    }

    function applyTagihanBulkAction() {
        const app = window.BendaharaApp;
        const act = document.getElementById('tag-bulk-action').value;
        const checked = Array.from(document.querySelectorAll('.tag-row-chk:checked')).map((el) => el.value);
        if (!act) {
            app.toast('Pilih Tindakan', 'Silakan pilih tindakan massal terlebih dahulu.', 'warning');
            return;
        }
        if (!checked.length) {
            app.toast('Belum Ada Mahasiswa Dipilih', 'Centang minimal satu mahasiswa pada tabel tagihan.', 'warning');
            return;
        }
        if (act === 'unlock_krs') {
            checked.forEach((nim) => app.setStudentKrsLock(nim, false, 'Aksi massal tagihan'));
        } else if (act === 'lock_krs') {
            checked.forEach((nim) => app.setStudentKrsLock(nim, true, 'Kunci massal tunggakan'));
        } else if (act === 'reminder') {
            app.pushNotification('Reminder Tagihan Terkirim', `Pengingat tagihan dikirim ke ${checked.length} mahasiswa terpilih.`, '/bendahara/tagihan');
            app.commit('bulk_reminder', `${checked.length} mahasiswa`);
            app.toast('Reminder Terkirim', `Pengingat tagihan berhasil dikirim ke ${checked.length} mahasiswa.`, 'success');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = window.BendaharaApp;
        const prodiSel = document.getElementById('tag-flt-prodi');
        const statusSel = document.getElementById('tag-flt-status');
        const localSearch = document.getElementById('tag-flt-search');
        const checkAll = document.getElementById('tag-check-all');

        [prodiSel, statusSel].forEach((el) => el?.addEventListener('change', () => render(app.getState(), app.getMetrics(), app.getSearch())));
        localSearch?.addEventListener('input', () => render(app.getState(), app.getMetrics(), app.getSearch()));
        checkAll?.addEventListener('change', () => {
            document.querySelectorAll('.tag-row-chk').forEach((chk) => { chk.checked = checkAll.checked; });
        });

        function render(state, metrics, globalQuery) {
            const q = (localSearch?.value || globalQuery || '').toLowerCase().trim();
            const prodiF = prodiSel?.value || 'all';
            const statusF = statusSel?.value || 'all';

            const unpaidStudents = state.students.filter((s) => Math.max(0, s.tagihan - (s.potongan || 0) - s.terbayar) > 0);
            document.getElementById('tag-sum-total-mhs').textContent = `${(2388 + state.students.length).toLocaleString('id-ID')} Mahasiswa`;
            document.getElementById('tag-sum-smt').textContent = state.semester;
            document.getElementById('tag-sum-unpaid').textContent = app.formatRupiah(metrics.totalTunggakan);
            document.getElementById('tag-sum-unpaid-cnt').textContent = `${unpaidStudents.length} Mahasiswa menunggak aktif`;
            document.getElementById('tag-sum-paid').textContent = app.formatRupiah(metrics.terverifikasi);
            document.getElementById('tag-sum-paid-cnt').textContent = `${metrics.persentase} dari Total Tagihan`;

            const iurMhs = state.tariffs.find((t) => t.kode === 'IUR-MHS')?.nominal ?? 350000;
            document.getElementById('tag-tariff-summary').innerHTML = `UKT Pokok: ${app.formatRupiah(metrics.uktReguler)} | Biaya SKS: ${app.formatRupiah(metrics.biayaSks)}/SKS<br>Kemahasiswaan: ${app.formatRupiah(iurMhs)}`;

            const rows = state.students.filter((st) => {
                const sisa = Math.max(0, st.tagihan - (st.potongan || 0) - st.terbayar);
                if (prodiF !== 'all' && st.prodi !== prodiF) return false;
                if (statusF === 'lunas' && sisa > 0) return false;
                if (statusF === 'belum_lunas' && sisa <= 0) return false;
                if (statusF === 'cicilan' && !st.status.toLowerCase().includes('cicilan')) return false;
                if (q && !st.nama.toLowerCase().includes(q) && !st.nim.includes(q) && !st.prodi.toLowerCase().includes(q)) return false;
                return true;
            });

            document.getElementById('tag-table-count').textContent = `Menampilkan ${rows.length} dari ${state.students.length} mahasiswa`;
            document.getElementById('tagihan-tbody').innerHTML = rows.map((st) => {
                const net = Math.max(0, st.tagihan - (st.potongan || 0));
                const sisa = Math.max(0, net - st.terbayar);
                let badge = '<span class="ben-pill ben-pill-yellow">Belum Lunas</span>';
                if (sisa <= 0) badge = `<span class="ben-pill ben-pill-green">${app.esc(st.status || 'Lunas')}</span>`;
                else if (st.status.toLowerCase().includes('cicilan')) badge = '<span class="ben-pill ben-pill-blue">Cicilan Aktif</span>';
                else if (st.terbayar === 0) badge = '<span class="ben-pill ben-pill-red">Belum Bayar</span>';

                return `
                    <tr>
                        <td><input type="checkbox" class="tag-row-chk" value="${app.esc(st.nim)}"></td>
                        <td style="font-family:monospace;font-weight:700;">${app.esc(st.nim)}</td>
                        <td><strong>${app.esc(st.nama)}</strong></td>
                        <td>${app.esc(st.prodi)}</td>
                        <td style="font-weight:700;">${app.formatRupiah(net)}</td>
                        <td style="color:#16a34a;font-weight:600;">${app.formatRupiah(st.terbayar)}</td>
                        <td style="font-weight:700;color:${sisa > 0 ? '#0f172a' : '#64748b'};">${app.formatRupiah(sisa)}</td>
                        <td>${badge}</td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;gap:6px;">
                                <button type="button" class="ben-btn ben-btn-gold ben-btn-sm" onclick="openDirectPay('${st.nim}')">Atur Tagihan</button>
                                <button type="button" class="ben-btn ${st.krsLocked ? 'ben-btn-green' : 'ben-btn-red'} ben-btn-sm" onclick="window.BendaharaApp.setStudentKrsLock('${st.nim}', ${!st.krsLocked})">${st.krsLocked ? 'Buka KRS' : 'Kunci KRS'}</button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('') || '<tr><td colspan="9" style="text-align:center;padding:24px;color:#64748b;">Tidak ada tagihan yang sesuai filter.</td></tr>';
        }

        app.subscribe(render);
        render(app.getState(), app.getMetrics(), app.getSearch());
    });
</script>
@endpush
