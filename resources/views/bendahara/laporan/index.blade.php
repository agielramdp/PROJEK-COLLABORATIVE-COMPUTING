@extends('bendahara.layouts.app')

@section('title', 'Laporan & Histori Keuangan')
@section('breadcrumb', 'Laporan & Histori Keuangan')

@section('content')
    <!-- TOP FILTER CARD -->
    <div class="ben-filter-card">
        <div class="ben-filter-top">
            <div>
                <h1 class="ben-filter-title">Laporan Keuangan &amp; Histori Transaksi Mahasiswa</h1>
                <div class="ben-filter-sub">Lihat, filter, dan unduh catatan keuangan, riwayat transaksi, serta bukti pembayaran mahasiswa</div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="ben-btn ben-btn-gold" onclick="window.BendaharaApp.exportCsv('rekap')">Unduh Rekap Excel (.csv)</button>
                <button type="button" class="ben-btn ben-btn-outline" onclick="window.BendaharaApp.openPrintableReport('transaksi')">Unduh Semua Bukti (.pdf)</button>
            </div>
        </div>
        <div class="ben-filter-controls">
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Tahun Akademik:</span>
                <select class="ben-ctrl-select">
                    <option>2026/2027 Ganjil</option>
                    <option>2025/2026 Genap</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Jenis Transaksi:</span>
                <select class="ben-ctrl-select" id="lap-cat-filter">
                    <option value="all">Semua Transaksi</option>
                    <option value="Pembayaran">Pembayaran</option>
                    <option value="Cicilan">Cicilan</option>
                    <option value="Beasiswa">Beasiswa</option>
                    <option value="Akses KRS">Akses KRS</option>
                    <option value="Tarif Semester">Tarif Semester</option>
                    <option value="Agenda">Agenda</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Status:</span>
                <select class="ben-ctrl-select" id="lap-status-filter">
                    <option value="all">Semua Status</option>
                    <option value="Terverifikasi">Terverifikasi</option>
                    <option value="Disetujui">Disetujui</option>
                    <option value="Aktif">Aktif</option>
                </select>
            </div>
            <div class="ben-ctrl-group" style="flex:1;min-width:200px;">
                <span class="ben-ctrl-label">Cari Transaksi:</span>
                <input type="text" class="ben-ctrl-input" id="lap-search" placeholder="Cari ID Transaksi / NIM / Nama...">
            </div>
        </div>
    </div>

    <!-- 3 SUMMARY CARDS -->
    <div class="ben-summary-3">
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/>
                </svg>
                <span>Total Pemasukan Terverifikasi</span>
            </div>
            <div class="ben-sum-val" id="lap-total-verified">Rp 3.120.500.000</div>
            <div class="ben-sum-sub" id="lap-smt-sub">Semester Ganjil 2026/2027</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                </svg>
                <span>Total Transaksi Tercatat</span>
            </div>
            <div class="ben-sum-val" id="lap-count">4 Transaksi</div>
            <div class="ben-sum-sub">Semua metode pembayaran &amp; aktivitas</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
                <span>Bukti Transaksi Tersimpan</span>
            </div>
            <div class="ben-sum-val" id="lap-docs-count">4 Dokumen</div>
            <div class="ben-sum-sub">Siap cetak &amp; unduh PDF</div>
        </div>
    </div>

    <!-- MAIN TABLE CARD -->
    <div class="ben-card">
        <div class="ben-card-head">
            <h2 class="ben-card-title">Daftar Histori Transaksi &amp; Catatan Keuangan Mahasiswa</h2>
        </div>
        <div class="ben-table-wrap">
            <table class="ben-table ben-table-compact">
                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Tanggal &amp; Waktu</th>
                        <th>NIM &amp; Nama Mahasiswa</th>
                        <th>Kategori</th>
                        <th>Metode</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th style="text-align:right;width:190px;">Catatan &amp; Bukti</th>
                    </tr>
                </thead>
                <tbody id="lap-tbody"></tbody>
            </table>
        </div>
    </div>

    <!-- BOTTOM 2 CARDS -->
    <div class="ben-bottom-2">
        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Unduh Catatan Keuangan per Mahasiswa</div>
            <div>
                <label class="ben-ctrl-label" style="display:block;margin-bottom:4px;">Masukkan NIM Mahasiswa:</label>
                <input type="text" class="ben-ctrl-input" id="lap-nim-lookup" value="22115924" style="width:100%;margin-bottom:8px;">
                <div id="lap-nim-preview" style="font-size:12px;color:#334155;margin-bottom:10px;"></div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <button type="button" class="ben-btn ben-btn-gold" onclick="window.BendaharaApp.openPrintableReport('mahasiswa', document.getElementById('lap-nim-lookup').value.trim())">Download Kartu Keuangan (PDF)</button>
                    <button type="button" class="ben-btn ben-btn-outline" onclick="window.BendaharaApp.exportCsv('rekap', document.getElementById('lap-nim-lookup').value.trim())">Export Histori (CSV)</button>
                </div>
            </div>
        </div>

        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Laporan Rekapitulasi Keuangan Periodik</div>
            <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:14px;flex-wrap:wrap;">
                <ul style="margin:0;padding-left:18px;font-size:12px;color:#334155;line-height:1.65;">
                    <li>Laporan Pemasukan Harian &amp; Bulanan</li>
                    <li>Rekap Tunggakan &amp; Piutang Mahasiswa</li>
                    <li>Arsip Bukti Transfer Terverifikasi</li>
                </ul>
                <button type="button" class="ben-btn ben-btn-gold" onclick="window.BendaharaApp.openPrintableReport('tunggakan')">Generate Laporan Periodik</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const app = window.BendaharaApp;
        const catSel = document.getElementById('lap-cat-filter');
        const stSel = document.getElementById('lap-status-filter');
        const localSearch = document.getElementById('lap-search');
        const nimLookup = document.getElementById('lap-nim-lookup');

        [catSel, stSel].forEach((el) => el?.addEventListener('change', () => render(app.getState(), app.getMetrics(), app.getSearch())));
        localSearch?.addEventListener('input', () => render(app.getState(), app.getMetrics(), app.getSearch()));
        nimLookup?.addEventListener('input', () => updateNimPreview(app.getState()));

        function updateNimPreview(state) {
            const nim = nimLookup?.value.trim();
            const st = state.students.find((s) => s.nim === nim);
            const prev = document.getElementById('lap-nim-preview');
            if (!prev) return;
            if (st) {
                const sisa = Math.max(0, st.tagihan - (st.potongan || 0) - st.terbayar);
                prev.textContent = `${st.nama} - ${st.prodi} (Total Terbayar: ${app.formatRupiah(st.terbayar)} | Sisa: ${app.formatRupiah(sisa)})`;
            } else {
                prev.textContent = 'Ketik NIM mahasiswa untuk melihat ringkasan saldo.';
            }
        }

        function render(state, metrics, globalQuery) {
            const q = (localSearch?.value || globalQuery || '').toLowerCase().trim();
            const cat = catSel?.value || 'all';
            const stFilter = stSel?.value || 'all';

            document.getElementById('lap-total-verified').textContent = app.formatRupiah(metrics.terverifikasi);
            document.getElementById('lap-smt-sub').textContent = state.semester;
            updateNimPreview(state);

            const rows = state.history.filter((h) => {
                if (cat !== 'all' && h.kategori !== cat) return false;
                if (stFilter !== 'all' && h.status !== stFilter) return false;
                if (q && !h.deskripsi.toLowerCase().includes(q) && !String(h.nim).toLowerCase().includes(q) && !h.ref.toLowerCase().includes(q)) return false;
                return true;
            });

            document.getElementById('lap-count').textContent = `${rows.length} Transaksi`;
            document.getElementById('lap-docs-count').textContent = `${rows.length} Dokumen`;
            document.getElementById('lap-tbody').innerHTML = rows.map((h) => {
                const payMatch = state.pembayaran.find((p) => p.ref === h.ref || p.id === h.ref);
                const viewAction = payMatch
                    ? `openPaymentReceiptModal('${payMatch.id}')`
                    : `window.BendaharaApp.openPrintableReport('mahasiswa', '${app.esc(h.nim)}')`;

                return `
                    <tr>
                        <td style="font-family:monospace;font-weight:700;">${app.esc(h.ref)}</td>
                        <td style="font-size:12px;color:#475569;white-space:nowrap;">${app.esc(h.tanggal)}</td>
                        <td><strong>${app.esc(h.nim)} - ${app.esc(h.nama || h.deskripsi)}</strong><div style="font-size:11px;color:#64748b;">${app.esc(h.prodi || '')}</div></td>
                        <td>${app.esc(h.kategori)}</td>
                        <td>${app.esc(h.metode)}</td>
                        <td style="font-weight:700;">${h.nominal > 0 ? app.formatRupiah(h.nominal) : '-'}</td>
                        <td><span class="ben-pill ben-pill-green">${app.esc(h.status)}</span></td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;gap:5px;">
                                <button type="button" class="ben-btn ben-btn-ghost ben-btn-sm" onclick="${viewAction}">Lihat Bukti</button>
                                <button type="button" class="ben-btn ben-btn-outline ben-btn-sm" onclick="window.BendaharaApp.openPrintableReport('transaksi')">Unduh PDF</button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('') || '<tr><td colspan="8" style="text-align:center;padding:24px;color:#64748b;">Tidak ada histori transaksi yang cocok.</td></tr>';
        }
        app.subscribe(render);
        render(app.getState(), app.getMetrics(), app.getSearch());
    });
</script>
@endpush
