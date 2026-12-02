@extends('bendahara.layouts.app')

@section('title', 'Konfirmasi Pembayaran')
@section('breadcrumb', 'Konfirmasi Pembayaran')

@section('content')
    <!-- TOP FILTER CARD -->
    <div class="ben-filter-card">
        <div class="ben-filter-top">
            <div>
                <h1 class="ben-filter-title">Konfirmasi &amp; Verifikasi Pembayaran Manual</h1>
                <div class="ben-filter-sub">Verifikasi bukti transfer pembayaran biaya kuliah yang diunggah secara mandiri oleh mahasiswa</div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="ben-btn ben-btn-outline" onclick="window.BendaharaApp.exportCsv('rekap')">Unduh Laporan Konfirmasi</button>
                <button type="button" class="ben-btn ben-btn-outline" onclick="window.BendaharaApp.toast('Aturan Verifikasi', 'Pastikan nominal transfer dan kode referensi sesuai dengan mutasi rekening koran bank.', 'info')">Aturan Verifikasi</button>
            </div>
        </div>
        <div class="ben-filter-controls">
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Status Verifikasi:</span>
                <select class="ben-ctrl-select" id="kp-flt-status">
                    <option value="pending">Menunggu Verifikasi (Pending)</option>
                    <option value="all">Semua Status</option>
                    <option value="verified">Diverifikasi</option>
                    <option value="rejected">Ditolak</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Metode Transfer:</span>
                <select class="ben-ctrl-select" id="kp-flt-bank">
                    <option value="all">Semua Bank</option>
                    <option value="Mandiri">Bank Mandiri</option>
                    <option value="BNI">Bank BNI</option>
                    <option value="BRI">Bank BRI</option>
                    <option value="BCA">Bank BCA</option>
                    <option value="BSI">Bank BSI</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Tahun Akademik:</span>
                <select class="ben-ctrl-select">
                    <option>2026/2027 Ganjil</option>
                </select>
            </div>
            <div class="ben-ctrl-group" style="flex:1;min-width:200px;">
                <span class="ben-ctrl-label">Cari Mahasiswa:</span>
                <input type="text" class="ben-ctrl-input" id="kp-flt-search" placeholder="Cari NIM / Nama...">
            </div>
        </div>
    </div>

    <!-- 3 SUMMARY CARDS -->
    <div class="ben-summary-3">
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
                </svg>
                <span>Bukti Transfer Masuk</span>
            </div>
            <div class="ben-sum-val" id="kp-sum-pending">8 Bukti Baru</div>
            <div class="ben-sum-sub">Menunggu verifikasi bendahara</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2">
                    <rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/>
                </svg>
                <span>Total Dana Pending</span>
            </div>
            <div class="ben-sum-val" id="kp-sum-pending-amt">Rp 19.200.000</div>
            <div class="ben-sum-sub">Perlu dicocokkan dengan rekening koran</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/><polyline points="8.5 12.5 11 15 15.5 9.5"/>
                </svg>
                <span>Telah Diverifikasi</span>
            </div>
            <div class="ben-sum-val" id="kp-sum-ver-cnt">2 Transaksi</div>
            <div class="ben-sum-sub" id="kp-sum-ver-amt">Rp 9.000.000 sukses dikonfirmasi</div>
        </div>
    </div>

    <!-- MAIN TABLE CARD -->
    <div class="ben-card">
        <div class="ben-card-head">
            <div>
                <h2 class="ben-card-title">Daftar Unggahan Bukti Transfer Mahasiswa (Menunggu Verifikasi)</h2>
                <div class="ben-card-subtitle" id="kp-verified-total">Terverifikasi Semester: Rp 3.120.500.000 (92%)</div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <span style="font-size:11.5px;color:#64748b;font-weight:600;">Tampilkan:</span>
                <select class="ben-ctrl-select" id="kp-page-size" style="height:28px;font-size:11.5px;padding:0 8px;">
                    <option value="7" selected>7 baris</option>
                    <option value="12">12 baris</option>
                    <option value="999">Semua</option>
                </select>
            </div>
        </div>
        <div class="ben-table-wrap">
            <table class="ben-table ben-table-compact">
                <thead>
                    <tr>
                        <th>Mahasiswa / NIM</th>
                        <th>Bank &amp; Waktu</th>
                        <th>Nominal</th>
                        <th>Keterangan</th>
                        <th>Bukti Transfer</th>
                        <th>Status</th>
                        <th style="text-align:right;width:205px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="kp-tbody"></tbody>
            </table>
        </div>
        <div class="ben-table-footer">
            <div id="kp-page-info">Menampilkan 1-7 dari 8 bukti</div>
            <div class="ben-pager" id="kp-pager"></div>
        </div>
    </div>

    <!-- BOTTOM 2 CARDS -->
    <div class="ben-bottom-2">
        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Panel Cepat Verifikasi Manual</div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;font-size:12px;color:#334155;">
                <span>Upload Rekening Koran Bank (.xlsx / .csv):</span>
                <label class="ben-btn ben-btn-outline ben-btn-sm" style="cursor:pointer;">
                    Pilih File Bank
                    <input type="file" accept=".csv,.xlsx" style="display:none;" onchange="window.BendaharaApp.toast('Rekening Koran Dimuat', 'File mutasi bank berhasil dipindai untuk pencocokan otomatis.', 'info')">
                </label>
                <span style="color:#64748b;">Cek Kesesuaian Otomatis</span>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                <div style="font-size:12px;color:#475569;"><strong>Status Rekening Koran:</strong><br>Terhubung dengan Bank Mandiri &amp; BCA</div>
                <button type="button" class="ben-btn ben-btn-gold" onclick="window.BendaharaApp.toast('Sinkronisasi Berhasil', 'Mutasi rekening koran Bank Mandiri, BNI, BRI & BCA berhasil disinkronkan.', 'success')">Sinkronisasi Rekening Koran</button>
            </div>
        </div>

        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Catatan Penolakan (Jika Bukti Tidak Valid)</div>
            <div>
                <div style="font-size:12px;font-weight:700;color:#334155;margin-bottom:6px;">Pilih alasan penolakan standar:</div>
                <select class="ben-ctrl-select" id="kp-reject-reason" style="width:100%;">
                    <option value="Nominal tidak sesuai">Nominal tidak sesuai</option>
                    <option value="Bukti transfer buram / tidak terbaca">Bukti transfer buram / tidak terbaca</option>
                    <option value="Dana belum masuk ke mutasi rekening kampus">Dana belum masuk ke mutasi rekening kampus</option>
                </select>
            </div>
            <div style="display:flex;justify-content:flex-end;">
                <button type="button" class="ben-btn ben-btn-gold" onclick="window.BendaharaApp.toast('Template Siap', 'Alasan penolakan aktif: ' + document.getElementById('kp-reject-reason').value, 'info')">Kirim Pemberitahuan Penolakan</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let kpCurrentPage = 1;

    function setKpPage(p) {
        kpCurrentPage = p;
        window.dispatchEvent(new CustomEvent('kp-rerender'));
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = window.BendaharaApp;
        const statusSel = document.getElementById('kp-flt-status');
        const bankSel = document.getElementById('kp-flt-bank');
        const localSearch = document.getElementById('kp-flt-search');
        const pageSizeSel = document.getElementById('kp-page-size');

        [statusSel, bankSel, pageSizeSel].forEach((el) => el?.addEventListener('change', () => {
            kpCurrentPage = 1;
            render(app.getState(), app.getMetrics(), app.getSearch());
        }));
        localSearch?.addEventListener('input', () => {
            kpCurrentPage = 1;
            render(app.getState(), app.getMetrics(), app.getSearch());
        });
        window.addEventListener('kp-rerender', () => render(app.getState(), app.getMetrics(), app.getSearch()));

        function render(state, metrics, globalQuery) {
            const q = (localSearch?.value || globalQuery || '').toLowerCase().trim();
            const statusF = statusSel?.value || 'pending';
            const bankF = bankSel?.value || 'all';
            const pageSize = Number(pageSizeSel?.value || 7);

            const pendingList = state.pembayaran.filter((p) => p.status === 'pending');
            const pendingAmt = pendingList.reduce((sum, p) => sum + Number(p.nominal || 0), 0);
            const verifiedList = state.pembayaran.filter((p) => p.status === 'verified');
            const verifiedAmt = verifiedList.reduce((sum, p) => sum + Number(p.nominal || 0), 0);

            document.getElementById('kp-sum-pending').textContent = `${pendingList.length} Bukti Baru`;
            document.getElementById('kp-sum-pending-amt').textContent = app.formatRupiah(pendingAmt);
            document.getElementById('kp-sum-ver-cnt').textContent = `${verifiedList.length} Transaksi`;
            document.getElementById('kp-sum-ver-amt').textContent = `${app.formatRupiah(verifiedAmt)} sukses dikonfirmasi`;
            document.getElementById('kp-verified-total').textContent = `Terverifikasi Semester: ${app.formatRupiah(metrics.terverifikasi)} (${metrics.persentase})`;

            const filtered = state.pembayaran.filter((p) => {
                if (statusF !== 'all' && p.status !== statusF) return false;
                if (bankF !== 'all' && !(p.bank || p.metode).toLowerCase().includes(bankF.toLowerCase())) return false;
                if (q && !p.nama.toLowerCase().includes(q) && !p.nim.includes(q) && !p.metode.toLowerCase().includes(q) && !p.ref.toLowerCase().includes(q)) return false;
                return true;
            });

            const totalRows = filtered.length;
            const totalPages = Math.max(1, Math.ceil(totalRows / pageSize));
            if (kpCurrentPage > totalPages) kpCurrentPage = totalPages;
            const startIdx = (kpCurrentPage - 1) * pageSize;
            const pageRows = filtered.slice(startIdx, startIdx + pageSize);

            document.getElementById('kp-tbody').innerHTML = pageRows.map((p) => {
                const badge = p.status === 'verified'
                    ? '<span class="ben-pill ben-pill-green">Diverifikasi</span>'
                    : p.status === 'rejected'
                        ? '<span class="ben-pill ben-pill-red">Ditolak</span>'
                        : '<span class="ben-pill ben-pill-yellow">Pending</span>';

                const actions = p.status === 'pending'
                    ? `<div style="display:inline-flex;align-items:center;gap:5px;white-space:nowrap;">
                        <button type="button" class="ben-btn ben-btn-green ben-btn-sm" onclick="window.BendaharaApp.verifyPayment('${p.id}', 'verified')">Konfirmasi</button>
                        <button type="button" class="ben-btn ben-btn-red ben-btn-sm" onclick="window.BendaharaApp.verifyPayment('${p.id}', 'rejected', document.getElementById('kp-reject-reason').value)">Tolak</button>
                        <button type="button" class="ben-btn ben-btn-ghost ben-btn-sm" onclick="openPaymentReceiptModal('${p.id}')">Detail</button>
                       </div>`
                    : `<div style="display:inline-flex;align-items:center;gap:6px;white-space:nowrap;">
                        <button type="button" class="ben-btn ben-btn-outline ben-btn-sm" onclick="openPaymentReceiptModal('${p.id}')">Detail</button>
                        <span style="font-size:11px;color:#64748b;">Selesai</span>
                       </div>`;

                return `
                    <tr>
                        <td>
                            <div style="font-weight:700;color:#0f172a;">${app.esc(p.nama)}</div>
                            <div style="font-size:11px;color:#64748b;font-family:monospace;">${app.esc(p.nim)}</div>
                        </td>
                        <td>
                            <div>${app.esc(p.bank || p.metode)}</div>
                            <div style="font-size:11px;color:#64748b;white-space:nowrap;">${app.esc(p.tanggal)}</div>
                        </td>
                        <td style="font-weight:800;color:#0f172a;white-space:nowrap;">${app.formatRupiah(p.nominal)}</td>
                        <td style="max-width:190px;">${app.esc(p.catatan)}</td>
                        <td>
                            <div style="font-size:11.5px;color:#475569;">${app.esc(p.filename || 'Bukti.jpg')}</div>
                            <button type="button" onclick="openPaymentReceiptModal('${p.id}')" style="border:none;background:none;color:#2563eb;font-size:11.5px;font-weight:700;cursor:pointer;padding:0;text-decoration:underline;">Lihat Bukti</button>
                        </td>
                        <td>${badge}</td>
                        <td style="text-align:right;">${actions}</td>
                    </tr>
                `;
            }).join('') || '<tr><td colspan="7" style="text-align:center;padding:24px;color:#64748b;">Tidak ada bukti pembayaran yang sesuai filter.</td></tr>';

            const infoEl = document.getElementById('kp-page-info');
            const pagerEl = document.getElementById('kp-pager');
            if (!totalRows) {
                infoEl.textContent = 'Menampilkan 0 bukti pembayaran';
                pagerEl.innerHTML = '';
            } else {
                const endIdx = Math.min(totalRows, startIdx + pageRows.length);
                infoEl.textContent = `Menampilkan ${startIdx + 1}-${endIdx} dari ${totalRows} bukti`;
                let btns = `<button type="button" class="ben-page-btn" ${kpCurrentPage <= 1 ? 'disabled' : ''} onclick="setKpPage(${kpCurrentPage - 1})">&lsaquo; Prev</button>`;
                for (let p = 1; p <= totalPages; p++) {
                    btns += `<button type="button" class="ben-page-btn ${p === kpCurrentPage ? 'active' : ''}" onclick="setKpPage(${p})">${p}</button>`;
                }
                btns += `<button type="button" class="ben-page-btn" ${kpCurrentPage >= totalPages ? 'disabled' : ''} onclick="setKpPage(${kpCurrentPage + 1})">Next &rsaquo;</button>`;
                pagerEl.innerHTML = btns;
            }
        }

        app.subscribe(render);
        render(app.getState(), app.getMetrics(), app.getSearch());
    });
</script>
@endpush
