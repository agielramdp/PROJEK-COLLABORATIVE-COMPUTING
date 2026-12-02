@extends('bendahara.layouts.app')

@section('title', 'Ajuan Cicilan & Angsuran')
@section('breadcrumb', 'Ajuan Cicilan & Angsuran')

@section('content')
    <!-- TOP FILTER CARD -->
    <div class="ben-filter-card">
        <div class="ben-filter-top">
            <div>
                <h1 class="ben-filter-title">Penerimaan / Penolakan Ajuan Cicilan &amp; Angsuran</h1>
                <div class="ben-filter-sub">Kelola pengajuan cicilan pembayaran biaya kuliah mahasiswa semester ini</div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="ben-btn ben-btn-outline" onclick="window.BendaharaApp.exportCsv('cicilan')">Unduh Rekap Ajuan</button>
                <button type="button" class="ben-btn ben-btn-outline" onclick="openCicPolicyModal()">Pengaturan Aturan Cicilan</button>
            </div>
        </div>
        <div class="ben-filter-controls">
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Status Ajuan:</span>
                <select class="ben-ctrl-select" id="cic-flt-status">
                    <option value="pending">Menunggu Persetujuan</option>
                    <option value="all">Semua Status</option>
                    <option value="approved">Disetujui</option>
                    <option value="rejected">Ditolak</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Program Studi:</span>
                <select class="ben-ctrl-select" id="cic-flt-prodi">
                    <option value="all">Semua Prodi</option>
                    <option value="S1 Sistem Informasi">S1 Sistem Informasi</option>
                    <option value="S1 Teknik Informatika">S1 Teknik Informatika</option>
                    <option value="S1 Ilmu Komputer">S1 Ilmu Komputer</option>
                    <option value="S1 Manajemen Informatika">S1 Manajemen Informatika</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Gelombang:</span>
                <select class="ben-ctrl-select">
                    <option>2026/2027 Ganjil</option>
                </select>
            </div>
            <div class="ben-ctrl-group" style="flex:1;min-width:190px;">
                <span class="ben-ctrl-label">Cari Mahasiswa:</span>
                <input type="text" class="ben-ctrl-input" id="cic-flt-search" placeholder="Cari NIM / Nama / Alasan...">
            </div>
        </div>
    </div>

    <!-- 3 SUMMARY CARDS -->
    <div class="ben-summary-3">
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                </svg>
                <span>Total Ajuan Masuk</span>
            </div>
            <div class="ben-sum-val" id="cic-sum-total">25 Pengajuan</div>
            <div class="ben-sum-sub" id="cic-sum-smt">Semester Ganjil 2026/2027</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/>
                </svg>
                <span>Menunggu Review</span>
            </div>
            <div class="ben-sum-val" id="cic-sum-pending">24 Ajuan Pending</div>
            <div class="ben-sum-sub">Perlu tindakan segera</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/><polyline points="8.5 12.5 11 15 15.5 9.5"/>
                </svg>
                <span>Ajuan Disetujui</span>
            </div>
            <div class="ben-sum-val" id="cic-sum-approved">1 Ajuan Disetujui</div>
            <div class="ben-sum-sub" id="cic-sum-approved-val">Total Rp 4.500.000 disetujui</div>
        </div>
    </div>

    <!-- MAIN TABLE CARD (USER-FRIENDLY, TANPA SCROLL HORIZONTAL) -->
    <div class="ben-card">
        <div class="ben-card-head">
            <div>
                <h2 class="ben-card-title">Daftar Pengajuan Cicilan Mahasiswa (Menunggu Persetujuan &amp; Riwayat)</h2>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <span style="font-size:11.5px;color:#64748b;font-weight:600;">Tampilkan:</span>
                <select class="ben-ctrl-select" id="cic-page-size" style="height:28px;font-size:11.5px;padding:0 8px;">
                    <option value="7" selected>7 baris</option>
                    <option value="12">12 baris</option>
                    <option value="25">25 baris</option>
                    <option value="999">Semua</option>
                </select>
            </div>
        </div>
        <div class="ben-table-wrap">
            <table class="ben-table ben-table-compact">
                <thead>
                    <tr>
                        <th>Mahasiswa / NIM / Prodi</th>
                        <th>Total Tagihan</th>
                        <th>Skema Diajukan</th>
                        <th>Alasan &amp; Dokumen Pendukung</th>
                        <th>Status</th>
                        <th style="text-align:right;width:185px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="cic-tbody"></tbody>
            </table>
        </div>
        <div class="ben-table-footer">
            <div id="cic-page-info">Menampilkan 1-7 dari 24 pengajuan</div>
            <div class="ben-pager" id="cic-pager"></div>
        </div>
    </div>

    <!-- BOTTOM 2 CARDS -->
    <div class="ben-bottom-2">
        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Kebijakan &amp; Ketentuan Cicilan Semester Ini</div>
            <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:14px;flex-wrap:wrap;">
                <ul style="margin:0;padding-left:18px;font-size:12px;color:#334155;line-height:1.6;" id="cic-policy-list"></ul>
                <button type="button" class="ben-btn ben-btn-gold" onclick="openCicPolicyModal()">Ubah Kebijakan Angsuran</button>
            </div>
        </div>
        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Detail Riwayat Angsuran Terakhir</div>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;">
                <div style="font-size:12px;color:#334155;line-height:1.6;">
                    <div>Total dana diangsur semester ini: <strong id="cic-total-angsuran">Rp 4.500.000</strong></div>
                    <div>Tingkat ketepatan waktu bayar angsuran: <strong>92.4%</strong></div>
                </div>
                <a href="{{ route('bendahara.laporan') }}" class="ben-btn ben-btn-gold">Lihat Laporan Angsuran</a>
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL CICILAN -->
    <div class="ben-modal-backdrop" id="modal-cic-detail">
        <div class="ben-modal" style="max-width:480px;">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title">Detail Jadwal &amp; Dokumen Cicilan</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('modal-cic-detail')">&times;</button>
            </div>
            <div class="ben-modal-body" id="cic-detail-body"></div>
            <div class="ben-modal-foot" id="cic-detail-foot"></div>
        </div>
    </div>

    <!-- MODAL KEBIJAKAN ANGSURAN -->
    <div class="ben-modal-backdrop" id="modal-cic-policy">
        <div class="ben-modal" style="max-width:440px;">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title">Ubah Kebijakan Angsuran</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('modal-cic-policy')">&times;</button>
            </div>
            <form onsubmit="submitCicPolicy(event)">
                <div class="ben-modal-body">
                    <div class="ben-field">
                        <label class="ben-label">Batas Maksimal Cicilan (x per semester)</label>
                        <input type="number" class="ben-input" id="cp-tenor" min="1" max="6" required>
                    </div>
                    <div class="ben-field">
                        <label class="ben-label">DP Minimal Sebelum KRS (Rp)</label>
                        <input type="number" class="ben-input" id="cp-dp" min="0" step="100000" required>
                    </div>
                    <div class="ben-field" style="margin-bottom:0;">
                        <label class="ben-label">Tanggal Jatuh Tempo Setiap Bulan</label>
                        <input type="number" class="ben-input" id="cp-due" min="1" max="28" required>
                    </div>
                </div>
                <div class="ben-modal-foot">
                    <button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-cic-policy')">Batal</button>
                    <button type="submit" class="ben-btn ben-btn-gold">Simpan Kebijakan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let cicCurrentPage = 1;

    function openCicPolicyModal() {
        const pol = window.BendaharaApp.getState().cicilanPolicy || {};
        document.getElementById('cp-tenor').value = pol.maxTenor ?? 3;
        document.getElementById('cp-dp').value = pol.minDp ?? 1500000;
        document.getElementById('cp-due').value = pol.dueDay ?? 10;
        openBenModal('modal-cic-policy');
    }

    function submitCicPolicy(e) {
        e.preventDefault();
        window.BendaharaApp.updateCicilanPolicy({
            maxTenor: document.getElementById('cp-tenor').value,
            minDp: document.getElementById('cp-dp').value,
            dueDay: document.getElementById('cp-due').value,
        });
        closeBenModal('modal-cic-policy');
    }

    function openCicDetailModal(id) {
        const app = window.BendaharaApp;
        const c = app.getState().cicilan.find((x) => x.id === id);
        if (!c) return;
        const tenor = Math.max(1, c.tenor || 2);
        const per = Math.round(c.tagihan / tenor);
        const terminRows = Array.from({ length: tenor }, (_, idx) => `
            <div style="display:flex;justify-content:space-between;padding:6px 10px;border-bottom:1px solid #f1f5f9;">
                <span>Termin ${idx + 1}</span>
                <strong>${app.formatRupiah(per)}</strong>
            </div>
        `).join('');

        document.getElementById('cic-detail-body').innerHTML = `
            <div style="margin-bottom:12px;">
                <div style="font-size:14px;font-weight:800;">${app.esc(c.nama)} (${app.esc(c.nim)})</div>
                <div style="font-size:12px;color:#64748b;">${app.esc(c.prodi)} • Diajukan ${app.esc(c.tanggal)}</div>
            </div>
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:10px;margin-bottom:12px;font-size:12px;">
                <div><strong>Alasan:</strong> ${app.esc(c.alasan)}</div>
                <div style="margin-top:4px;"><strong>Dokumen Pendukung:</strong> ${app.esc(c.dokumen || 'Dokumen.pdf')}</div>
            </div>
            <div style="border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;font-size:12px;">
                <div style="background:#fafbfc;padding:7px 10px;font-weight:700;border-bottom:1px solid #e2e8f0;">Rencana Pembayaran (${app.esc(c.skema)})</div>
                ${terminRows}
            </div>
        `;
        document.getElementById('cic-detail-foot').innerHTML = c.status === 'pending'
            ? `<button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-cic-detail')">Tutup</button>
               <button type="button" class="ben-btn ben-btn-red" onclick="window.BendaharaApp.decideCicilan('${c.id}', 'rejected'); closeBenModal('modal-cic-detail');">Tolak</button>
               <button type="button" class="ben-btn ben-btn-green" onclick="window.BendaharaApp.decideCicilan('${c.id}', 'approved'); closeBenModal('modal-cic-detail');">Terima</button>`
            : `<button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-cic-detail')">Tutup</button>`;
        openBenModal('modal-cic-detail');
    }

    function setCicPage(page) {
        cicCurrentPage = page;
        const app = window.BendaharaApp;
        window.dispatchEvent(new CustomEvent('cic-rerender'));
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = window.BendaharaApp;
        const statusSel = document.getElementById('cic-flt-status');
        const prodiSel = document.getElementById('cic-flt-prodi');
        const localSearch = document.getElementById('cic-flt-search');
        const pageSizeSel = document.getElementById('cic-page-size');

        [statusSel, prodiSel, pageSizeSel].forEach((el) => el?.addEventListener('change', () => {
            cicCurrentPage = 1;
            render(app.getState(), app.getMetrics(), app.getSearch());
        }));
        localSearch?.addEventListener('input', () => {
            cicCurrentPage = 1;
            render(app.getState(), app.getMetrics(), app.getSearch());
        });
        window.addEventListener('cic-rerender', () => render(app.getState(), app.getMetrics(), app.getSearch()));

        function render(state, metrics, globalQuery) {
            const q = (localSearch?.value || globalQuery || '').toLowerCase().trim();
            const statusF = statusSel?.value || 'pending';
            const prodiF = prodiSel?.value || 'all';
            const pageSize = Number(pageSizeSel?.value || 7);

            const approvedList = state.cicilan.filter((c) => c.status === 'approved');
            const approvedTotal = approvedList.reduce((acc, c) => acc + Number(c.tagihan || 0), 0);

            document.getElementById('cic-sum-total').textContent = `${state.cicilan.length} Pengajuan`;
            document.getElementById('cic-sum-smt').textContent = state.semester;
            document.getElementById('cic-sum-pending').textContent = `${metrics.cicilanPending} Ajuan Pending`;
            document.getElementById('cic-sum-approved').textContent = `${approvedList.length} Ajuan Disetujui`;
            document.getElementById('cic-sum-approved-val').textContent = `Total ${app.formatRupiah(approvedTotal)} disetujui`;
            document.getElementById('cic-total-angsuran').textContent = app.formatRupiah(approvedTotal);

            const pol = state.cicilanPolicy || { maxTenor: 3, minDp: 1500000, dueDay: 10 };
            document.getElementById('cic-policy-list').innerHTML = `
                <li>Batas Maksimal: ${pol.maxTenor}x Angsuran per semester</li>
                <li>DP Minimal: ${app.formatRupiah(pol.minDp)} sebelum KRS</li>
                <li>Jatuh Tempo: Tanggal ${pol.dueDay} setiap bulan (Bulan 1, 2, ${pol.maxTenor})</li>
            `;

            const filtered = state.cicilan.filter((c) => {
                if (statusF !== 'all' && c.status !== statusF) return false;
                if (prodiF !== 'all' && c.prodi !== prodiF) return false;
                if (q && !c.nama.toLowerCase().includes(q) && !c.nim.includes(q) && !c.alasan.toLowerCase().includes(q)) return false;
                return true;
            });

            const totalRows = filtered.length;
            const totalPages = Math.max(1, Math.ceil(totalRows / pageSize));
            if (cicCurrentPage > totalPages) cicCurrentPage = totalPages;
            const startIdx = (cicCurrentPage - 1) * pageSize;
            const pageRows = filtered.slice(startIdx, startIdx + pageSize);

            document.getElementById('cic-tbody').innerHTML = pageRows.map((c) => {
                const per = Math.round(c.tagihan / Math.max(1, c.tenor || 2));
                const badge = c.status === 'approved'
                    ? '<span class="ben-pill ben-pill-green">Disetujui</span>'
                    : c.status === 'rejected'
                        ? '<span class="ben-pill ben-pill-red">Ditolak</span>'
                        : '<span class="ben-pill ben-pill-yellow">Menunggu Review</span>';

                const actions = c.status === 'pending'
                    ? `<div style="display:inline-flex;gap:5px;white-space:nowrap;">
                        <button type="button" class="ben-btn ben-btn-green ben-btn-sm" onclick="window.BendaharaApp.decideCicilan('${c.id}', 'approved')">Terima</button>
                        <button type="button" class="ben-btn ben-btn-red ben-btn-sm" onclick="window.BendaharaApp.decideCicilan('${c.id}', 'rejected')">Tolak</button>
                        <button type="button" class="ben-btn ben-btn-ghost ben-btn-sm" onclick="openCicDetailModal('${c.id}')">Detail</button>
                       </div>`
                    : `<div style="display:inline-flex;align-items:center;gap:6px;white-space:nowrap;">
                        <button type="button" class="ben-btn ben-btn-outline ben-btn-sm" onclick="openCicDetailModal('${c.id}')">Detail</button>
                        <span style="font-size:11px;color:#64748b;">Selesai</span>
                       </div>`;

                return `
                    <tr>
                        <td>
                            <div style="font-weight:700;color:#0f172a;">${app.esc(c.nama)}</div>
                            <div style="font-size:11px;color:#64748b;margin-top:1px;">
                                <span style="font-family:monospace;font-weight:700;color:#334155;">${app.esc(c.nim)}</span> &bull; ${app.esc(c.prodi)}
                            </div>
                        </td>
                        <td style="font-weight:700;white-space:nowrap;">${app.formatRupiah(c.tagihan)}</td>
                        <td style="white-space:nowrap;">
                            <strong>${app.esc(c.skema)}</strong>
                            <div style="font-size:11px;color:#64748b;">${app.formatRupiah(per)}/bln</div>
                        </td>
                        <td style="max-width:250px;">
                            <div style="color:#1e293b;line-height:1.35;">${app.esc(c.alasan)}</div>
                            <button type="button" onclick="openCicDetailModal('${c.id}')" style="margin-top:3px;display:inline-flex;align-items:center;gap:4px;border:none;background:none;color:#2563eb;font-size:11px;font-weight:600;cursor:pointer;padding:0;text-decoration:underline;">
                                &#128196; ${app.esc(c.dokumen || 'Dokumen.pdf')}
                            </button>
                        </td>
                        <td>${badge}</td>
                        <td style="text-align:right;">${actions}</td>
                    </tr>
                `;
            }).join('') || '<tr><td colspan="6" style="text-align:center;padding:24px;color:#64748b;">Tidak ada ajuan cicilan pada filter ini.</td></tr>';

            // Pagination info & buttons
            const infoEl = document.getElementById('cic-page-info');
            const pagerEl = document.getElementById('cic-pager');
            if (!totalRows) {
                infoEl.textContent = 'Menampilkan 0 pengajuan';
                pagerEl.innerHTML = '';
            } else {
                const endIdx = Math.min(totalRows, startIdx + pageRows.length);
                infoEl.textContent = `Menampilkan ${startIdx + 1}-${endIdx} dari ${totalRows} pengajuan`;
                let btns = `<button type="button" class="ben-page-btn" ${cicCurrentPage <= 1 ? 'disabled' : ''} onclick="setCicPage(${cicCurrentPage - 1})">&lsaquo; Prev</button>`;
                for (let p = 1; p <= totalPages; p++) {
                    btns += `<button type="button" class="ben-page-btn ${p === cicCurrentPage ? 'active' : ''}" onclick="setCicPage(${p})">${p}</button>`;
                }
                btns += `<button type="button" class="ben-page-btn" ${cicCurrentPage >= totalPages ? 'disabled' : ''} onclick="setCicPage(${cicCurrentPage + 1})">Next &rsaquo;</button>`;
                pagerEl.innerHTML = btns;
            }
        }
        app.subscribe(render);
        render(app.getState(), app.getMetrics(), app.getSearch());
    });
</script>
@endpush
