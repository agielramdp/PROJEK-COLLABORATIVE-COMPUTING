@extends('dosen-wali.layouts.app')

@section('title', 'Laporan Perkembangan Akademik')

@push('styles')
<style>
    .status-pill.terkirim { background: #a7f3d0; color: #065f46; text-transform: none; }
    .status-pill.draf { background: #e2e8f0; color: #475569; text-transform: none; }
    .btn-unduh-pill {
        background: var(--purple-primary);
        color: #ffffff;
        border: none;
        border-radius: 9999px;
        padding: 5px 14px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }
    .btn-unduh-pill:hover { opacity: 0.9; }
    .form-group { margin-bottom: 14px; }
    .form-label { display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 6px; }
    .form-control {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        color: #0f172a;
        outline: none;
    }
    .form-control:focus { border-color: var(--purple-primary); }
</style>
@endpush

@section('content')
    <!-- TOOLBAR -->
    <div class="page-toolbar">
        <div class="page-toolbar-left">
            <h1 class="page-heading">Laporan Perkembangan Akademik</h1>
        </div>
        <div class="page-toolbar-right">
            <button type="button" class="btn-purple" onclick="openReportFormModal()">
                <span>+ Buat Laporan</span>
            </button>
            <select id="filter-laporan-ay" class="filter-select">
                <option value="all">Pilih Tahun Akademik</option>
            </select>
            <select id="filter-laporan-angkatan" class="filter-select">
                <option value="all">Angkatan</option>
            </select>
        </div>
    </div>

    <!-- 3 SUMMARY CARDS -->
    <div class="summary-grid-3">
        <div class="summary-card purple">
            <div class="summary-icon purple">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <div class="summary-text">
                <div class="s-label">Laporan Terkirim</div>
                <div class="s-value" id="lap-sum-terkirim">0 Dokumen</div>
            </div>
        </div>

        <div class="summary-card yellow">
            <div class="summary-icon yellow">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
            </div>
            <div class="summary-text">
                <div class="s-label">Laporan Draf</div>
                <div class="s-value" id="lap-sum-draf">0 Dokumen</div>
            </div>
        </div>

        <div class="summary-card blue">
            <div class="summary-icon blue">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <div class="summary-text">
                <div class="s-label">Total Mahasiswa Evaluasi</div>
                <div class="s-value" id="lap-sum-mhs">0</div>
            </div>
        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="table-card">
        <div class="table-card-header">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
            </svg>
            <span>Daftar Laporan Akademik</span>
        </div>
        <div class="table-responsive">
            <table class="siakad-table">
                <thead>
                    <tr>
                        <th style="width:52px;">No</th>
                        <th>Judul Laporan</th>
                        <th>Tahun Akademik</th>
                        <th>Tanggal Dibuat</th>
                        <th>Penanggung Jawab</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="laporan-tbody">
                    <tr><td colspan="7" class="empty-row">Memuat daftar laporan akademik...</td></tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <div id="laporan-showing">Menampilkan 0 data</div>
            <div class="pagination-wrap" id="laporan-pagination"></div>
        </div>
    </div>

    <!-- CREATE / EDIT REPORT MODAL -->
    <div class="modal-backdrop" id="laporan-form-modal">
        <div class="modal-box">
            <div class="modal-header">
                <span class="modal-title" id="laporan-form-title">Buat Laporan Akademik</span>
                <button type="button" class="modal-close" onclick="closeReportFormModal()">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="rep-id">
                <div class="form-group">
                    <label class="form-label">Judul Laporan</label>
                    <input type="text" id="rep-title" class="form-control" placeholder="Contoh: Laporan Perkembangan Akademik Mahasiswa Bimbingan">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="form-group">
                        <label class="form-label">Tahun Akademik</label>
                        <select id="rep-ay" class="form-control"></select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Target Angkatan</label>
                        <select id="rep-angkatan" class="form-control">
                            <option value="all">Semua Angkatan</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan / Ringkasan Evaluasi</label>
                    <textarea id="rep-notes" class="form-control" rows="4" placeholder="Tuliskan hasil evaluasi atau catatan perkembangan mahasiswa..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-outline" id="btn-delete-rep" style="display:none;color:#dc2626;border-color:#fca5a5;margin-right:auto;" onclick="deleteReport()">Hapus</button>
                <button type="button" class="btn-outline" onclick="saveReport('Draf')">Simpan Draf</button>
                <button type="button" class="btn-purple" onclick="saveReport('Terkirim')">Kirim Laporan</button>
            </div>
        </div>
    </div>

    <!-- DETAIL REPORT MODAL -->
    <div class="modal-backdrop" id="laporan-detail-modal">
        <div class="modal-box">
            <div class="modal-header">
                <span class="modal-title">Detail Laporan Akademik</span>
                <button type="button" class="modal-close" onclick="closeReportDetailModal()">&times;</button>
            </div>
            <div class="modal-body" id="laporan-detail-body">Memuat...</div>
            <div class="modal-footer">
                <button type="button" class="btn-outline" onclick="closeReportDetailModal()">Tutup</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let lapPage = 1;
let cachedReports = [];
let ayOptions = [];
let angOptions = [];

async function fetchLaporan(page = 1) {
    lapPage = page;
    const ay = document.getElementById('filter-laporan-ay').value;
    const angkatan = document.getElementById('filter-laporan-angkatan').value;
    const params = new URLSearchParams({ page, per_page: 5 });
    if (ay && ay !== 'all') params.set('academic_year_id', ay);
    if (angkatan && angkatan !== 'all') params.set('angkatan', angkatan);

    const tbody = document.getElementById('laporan-tbody');
    tbody.innerHTML = '<tr><td colspan="7" class="empty-row">Memuat data...</td></tr>';

    try {
        const res = await fetch(`/api/dosen-wali/laporan?${params.toString()}`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF }
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memuat laporan');

        const d = json.data;
        dwUpdateProfileBanner(d.profile);

        document.getElementById('lap-sum-terkirim').textContent = `${d.summary.laporan_terkirim} Dokumen`;
        document.getElementById('lap-sum-draf').textContent = `${d.summary.laporan_draf} Dokumen`;
        document.getElementById('lap-sum-mhs').textContent = d.summary.total_mahasiswa_evaluasi;

        ayOptions = d.academic_year_options || [];
        angOptions = d.angkatan_options || [];

        const aySel = document.getElementById('filter-laporan-ay');
        const prevAy = aySel.value;
        aySel.innerHTML = '<option value="all">Pilih Tahun Akademik</option>' +
            ayOptions.map(o => `<option value="${o.id}">${dwEsc(o.label)}</option>`).join('');
        if ([...aySel.options].some(o => o.value === prevAy)) aySel.value = prevAy;

        const angSel = document.getElementById('filter-laporan-angkatan');
        const prevAng = angSel.value;
        angSel.innerHTML = '<option value="all">Angkatan</option>' +
            angOptions.map(a => `<option value="${dwEsc(a)}">${dwEsc(a)}</option>`).join('');
        if ([...angSel.options].some(o => o.value === prevAng)) angSel.value = prevAng;

        cachedReports = d.items || [];
        const pag = d.pagination;

        if (cachedReports.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="empty-row">Belum ada laporan akademik. Klik "+ Buat Laporan" untuk membuat laporan baru.</td></tr>';
        } else {
            const startNo = pag.from || 1;
            tbody.innerHTML = cachedReports.map((r, idx) => {
                const isSent = r.status === 'Terkirim';
                const actionBtn = isSent
                    ? `<a href="/api/dosen-wali/laporan/${r.id}/download" class="btn-unduh-pill">Unduh</a>`
                    : `<button type="button" class="btn-detail" onclick="openEditReport(${r.id})">edit</button>`;
                return `
                    <tr>
                        <td>${startNo + idx}</td>
                        <td style="font-weight:600;max-width:260px;">${dwEsc(r.title)}</td>
                        <td>${dwEsc(r.academic_year_label)}</td>
                        <td>${dwEsc(r.tanggal_dibuat)}</td>
                        <td>${dwEsc(r.penanggung_jawab)}</td>
                        <td><span class="status-pill ${isSent ? 'terkirim' : 'draf'}">${dwEsc(r.status)}</span></td>
                        <td style="text-align:center;white-space:nowrap;">
                            <button type="button" class="btn-detail" onclick="openDetailReport(${r.id})">detail</button>
                            ${actionBtn}
                        </td>
                    </tr>
                `;
            }).join('');
        }

        renderLapPagination(pag);
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="7" class="empty-row">Gagal memuat data: ${dwEsc(err.message)}</td></tr>`;
    }
}

function renderLapPagination(pag) {
    document.getElementById('laporan-showing').textContent =
        pag.total > 0 ? `Menampilkan ${pag.from}-${pag.to} dari ${pag.total} data` : 'Menampilkan 0 data';

    const wrap = document.getElementById('laporan-pagination');
    if (pag.last_page <= 1 && pag.total === 0) {
        wrap.innerHTML = '';
        return;
    }

    let html = `<button class="page-btn" ${pag.current_page <= 1 ? 'disabled' : ''} onclick="fetchLaporan(${pag.current_page - 1})">Sebelumnya</button>`;
    for (let p = 1; p <= pag.last_page; p++) {
        html += `<button class="page-btn ${p === pag.current_page ? 'active' : ''}" onclick="fetchLaporan(${p})">${p}</button>`;
    }
    html += `<button class="page-btn" ${pag.current_page >= pag.last_page ? 'disabled' : ''} onclick="fetchLaporan(${pag.current_page + 1})">Selanjutnya</button>`;
    wrap.innerHTML = html;
}

function populateFormSelects() {
    document.getElementById('rep-ay').innerHTML = ayOptions.map(o => `<option value="${o.id}">${dwEsc(o.label)}</option>`).join('');
    document.getElementById('rep-angkatan').innerHTML = '<option value="all">Semua Angkatan</option>' +
        angOptions.map(a => `<option value="${dwEsc(a)}">${dwEsc(a)}</option>`).join('');
}

function openReportFormModal() {
    populateFormSelects();
    document.getElementById('laporan-form-title').textContent = 'Buat Laporan Akademik';
    document.getElementById('rep-id').value = '';
    document.getElementById('rep-title').value = '';
    document.getElementById('rep-notes').value = '';
    document.getElementById('btn-delete-rep').style.display = 'none';
    document.getElementById('laporan-form-modal').classList.add('open');
}

function openEditReport(id) {
    const rep = cachedReports.find(r => r.id === id);
    if (!rep) return;
    populateFormSelects();
    document.getElementById('laporan-form-title').textContent = 'Edit Draf Laporan Akademik';
    document.getElementById('rep-id').value = rep.id;
    document.getElementById('rep-title').value = rep.title || '';
    document.getElementById('rep-notes').value = rep.notes || '';
    if (rep.academic_year_id) document.getElementById('rep-ay').value = rep.academic_year_id;
    document.getElementById('rep-angkatan').value = rep.angkatan && rep.angkatan !== 'Semua' ? rep.angkatan : 'all';
    document.getElementById('btn-delete-rep').style.display = 'inline-flex';
    document.getElementById('laporan-form-modal').classList.add('open');
}

function closeReportFormModal() {
    document.getElementById('laporan-form-modal').classList.remove('open');
}

async function saveReport(status) {
    const id = document.getElementById('rep-id').value;
    const payload = {
        title: document.getElementById('rep-title').value.trim(),
        academic_year_id: document.getElementById('rep-ay').value || null,
        angkatan: document.getElementById('rep-angkatan').value,
        notes: document.getElementById('rep-notes').value.trim(),
        status: status,
    };

    if (!payload.title) {
        alert('Judul laporan wajib diisi.');
        return;
    }

    const url = id ? `/api/dosen-wali/laporan/${id}` : '/api/dosen-wali/laporan';
    const method = id ? 'PUT' : 'POST';

    try {
        const res = await fetch(url, {
            method,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': DW_CSRF
            },
            body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menyimpan laporan');
        closeReportFormModal();
        fetchLaporan(lapPage);
    } catch (err) {
        alert(err.message);
    }
}

async function deleteReport() {
    const id = document.getElementById('rep-id').value;
    if (!id || !confirm('Hapus draf laporan ini?')) return;
    try {
        const res = await fetch(`/api/dosen-wali/laporan/${id}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF }
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menghapus');
        closeReportFormModal();
        fetchLaporan(lapPage);
    } catch (err) {
        alert(err.message);
    }
}

function openDetailReport(id) {
    const rep = cachedReports.find(r => r.id === id);
    if (!rep) return;
    document.getElementById('laporan-detail-body').innerHTML = `
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
            <div><div style="font-size:11px;color:#64748b;">Judul Laporan</div><div style="font-weight:700;">${dwEsc(rep.title)}</div></div>
            <div><div style="font-size:11px;color:#64748b;">Tahun Akademik</div><div>${dwEsc(rep.academic_year_label)}</div></div>
            <div><div style="font-size:11px;color:#64748b;">Target Angkatan</div><div>${dwEsc(rep.angkatan)}</div></div>
            <div><div style="font-size:11px;color:#64748b;">Mahasiswa Evaluasi</div><div style="font-weight:700;">${rep.evaluated_count} Mahasiswa</div></div>
            <div><div style="font-size:11px;color:#64748b;">Tanggal Dibuat</div><div>${dwEsc(rep.tanggal_dibuat)}</div></div>
            <div><div style="font-size:11px;color:#64748b;">Status</div><div><span class="status-pill ${rep.status === 'Terkirim' ? 'terkirim' : 'draf'}">${dwEsc(rep.status)}</span></div></div>
        </div>
        <div style="font-size:12px;font-weight:700;color:#334155;margin-bottom:6px;">Catatan Evaluasi</div>
        <div style="background:#f8fafc;padding:12px 14px;border-radius:10px;border:1px solid #e2e8f0;white-space:pre-line;">${dwEsc(rep.notes || 'Tidak ada catatan tambahan.')}</div>
    `;
    document.getElementById('laporan-detail-modal').classList.add('open');
}

function closeReportDetailModal() {
    document.getElementById('laporan-detail-modal').classList.remove('open');
}

document.getElementById('filter-laporan-ay').addEventListener('change', () => fetchLaporan(1));
document.getElementById('filter-laporan-angkatan').addEventListener('change', () => fetchLaporan(1));
document.addEventListener('DOMContentLoaded', () => fetchLaporan(1));
</script>
@endpush
