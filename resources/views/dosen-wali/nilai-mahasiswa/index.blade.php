@extends('dosen-wali.layouts.app')

@section('title', 'Nilai Mahasiswa')

@section('content')
    <!-- TOOLBAR -->
    <div class="page-toolbar">
        <div class="page-toolbar-left">
            <h1 class="page-heading">Nilai Mahasiswa</h1>
            <button type="button" class="btn-purple" id="btn-export-nilai">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                <span>Unduh Rekap</span>
            </button>
        </div>
        <div class="page-toolbar-right">
            <div class="filter-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" id="search-nilai" class="filter-input" placeholder="Cari Mahasiswa...">
            </div>
            <select id="filter-semester" class="filter-select">
                <option value="all">Semester</option>
            </select>
        </div>
    </div>

    <!-- 3 SUMMARY CARDS -->
    <div class="summary-grid-3">
        <div class="summary-card purple">
            <div class="summary-icon purple">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                    <polyline points="17 6 23 6 23 12"/>
                </svg>
            </div>
            <div class="summary-text">
                <div class="s-label">Rata-rata IPS Bimbingan</div>
                <div class="s-value" id="nilai-avg-ips">-</div>
            </div>
        </div>

        <div class="summary-card green">
            <div class="summary-icon green">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="8" r="7"/>
                    <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>
                </svg>
            </div>
            <div class="summary-text">
                <div class="s-label">IPK Tertinggi</div>
                <div class="s-value" id="nilai-max-ipk">-</div>
            </div>
        </div>

        <div class="summary-card yellow">
            <div class="summary-icon yellow">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="8" r="7"/>
                    <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>
                </svg>
            </div>
            <div class="summary-text">
                <div class="s-label">IPK Terendah</div>
                <div class="s-value" id="nilai-min-ipk">-</div>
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
            <span>Daftar Nilai Mahasiswa Bimbingan</span>
        </div>
        <div class="table-responsive">
            <table class="siakad-table">
                <thead>
                    <tr>
                        <th style="width:52px;">No</th>
                        <th style="width:60px;">Foto</th>
                        <th>Nama mahasiswa</th>
                        <th>NPM</th>
                        <th>IPS</th>
                        <th>IPK</th>
                        <th>SKS Lulus</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="nilai-tbody">
                    <tr><td colspan="9" class="empty-row">Memuat data nilai mahasiswa...</td></tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <div id="nilai-showing">Menampilkan 0 data</div>
            <div class="pagination-wrap" id="nilai-pagination"></div>
        </div>
    </div>

    <!-- DETAIL MODAL -->
    <div class="modal-backdrop" id="nilai-detail-modal">
        <div class="modal-box">
            <div class="modal-header">
                <span class="modal-title">Riwayat Nilai &amp; KHS Mahasiswa</span>
                <button type="button" class="modal-close" onclick="closeNilaiModal()">&times;</button>
            </div>
            <div class="modal-body" id="nilai-detail-body">Memuat...</div>
            <div class="modal-footer">
                <button type="button" class="btn-outline" onclick="closeNilaiModal()">Tutup</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let nilaiPage = 1;
let nilaiSearchTimer = null;

function fmtComma(val) {
    if (val === null || val === undefined || val === '') return '-';
    return Number(val).toFixed(2).replace('.', ',');
}

function nilaiStatusClass(status) {
    const s = String(status || '').toLowerCase();
    if (s === 'aktif') return 'aktif';
    if (s === 'cuti') return 'cuti';
    return 'nonaktif';
}

async function fetchNilaiMahasiswa(page = 1) {
    nilaiPage = page;
    const search = document.getElementById('search-nilai').value.trim();
    const semester = document.getElementById('filter-semester').value;

    const params = new URLSearchParams({ page, per_page: 5 });
    if (search) params.set('search', search);
    if (semester && semester !== 'all') params.set('semester', semester);

    const tbody = document.getElementById('nilai-tbody');
    tbody.innerHTML = '<tr><td colspan="9" class="empty-row">Memuat data...</td></tr>';

    try {
        const res = await fetch(`/api/dosen-wali/nilai-mahasiswa?${params.toString()}`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF }
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memuat nilai mahasiswa');

        const d = json.data;
        dwUpdateProfileBanner(d.profile);

        document.getElementById('nilai-avg-ips').textContent = fmtComma(d.summary.rata_rata_ips);
        document.getElementById('nilai-max-ipk').textContent = fmtComma(d.summary.ipk_tertinggi);
        document.getElementById('nilai-min-ipk').textContent = fmtComma(d.summary.ipk_terendah);

        const sel = document.getElementById('filter-semester');
        const prevVal = sel.value;
        sel.innerHTML = '<option value="all">Semester</option>' +
            (d.semester_options || []).map(s => `<option value="${dwEsc(s)}">${dwEsc(s)}</option>`).join('');
        if ([...sel.options].some(o => o.value === prevVal)) sel.value = prevVal;

        const pag = d.pagination;
        if (!d.items || d.items.length === 0) {
            tbody.innerHTML = '<tr><td colspan="9" class="empty-row">Tidak ada data nilai mahasiswa ditemukan.</td></tr>';
        } else {
            const startNo = pag.from || 1;
            tbody.innerHTML = d.items.map((m, idx) => `
                <tr>
                    <td>${startNo + idx}</td>
                    <td><span class="student-photo-circle">${dwEsc((m.name || 'M').charAt(0).toUpperCase())}</span></td>
                    <td style="font-weight:600;">${dwEsc(m.name)}</td>
                    <td>${dwEsc(m.npm)}</td>
                    <td style="font-weight:600;">${fmtComma(m.ips)}</td>
                    <td style="font-weight:700;">${fmtComma(m.ipk)}</td>
                    <td>${m.sks_lulus || 0}</td>
                    <td><span class="status-pill ${nilaiStatusClass(m.status)}">${dwEsc(m.status)}</span></td>
                    <td style="text-align:center;">
                        <button type="button" class="btn-detail" onclick="openNilaiModal(${m.student_id})">detail</button>
                    </td>
                </tr>
            `).join('');
        }

        renderNilaiPagination(pag);
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="9" class="empty-row">Gagal memuat data: ${dwEsc(err.message)}</td></tr>`;
    }
}

function renderNilaiPagination(pag) {
    document.getElementById('nilai-showing').textContent =
        pag.total > 0 ? `Menampilkan ${pag.from}-${pag.to} dari ${pag.total} data` : 'Menampilkan 0 data';

    const wrap = document.getElementById('nilai-pagination');
    if (pag.last_page <= 1 && pag.total === 0) {
        wrap.innerHTML = '';
        return;
    }

    let html = `<button class="page-btn" ${pag.current_page <= 1 ? 'disabled' : ''} onclick="fetchNilaiMahasiswa(${pag.current_page - 1})">Sebelumnya</button>`;
    for (let p = 1; p <= pag.last_page; p++) {
        html += `<button class="page-btn ${p === pag.current_page ? 'active' : ''}" onclick="fetchNilaiMahasiswa(${p})">${p}</button>`;
    }
    html += `<button class="page-btn" ${pag.current_page >= pag.last_page ? 'disabled' : ''} onclick="fetchNilaiMahasiswa(${pag.current_page + 1})">Selanjutnya</button>`;
    wrap.innerHTML = html;
}

async function openNilaiModal(studentId) {
    const modal = document.getElementById('nilai-detail-modal');
    const body = document.getElementById('nilai-detail-body');
    modal.classList.add('open');
    body.innerHTML = '<div style="padding:20px;text-align:center;color:#64748b;">Memuat riwayat nilai...</div>';

    try {
        const res = await fetch(`/api/dosen-wali/nilai-mahasiswa/${studentId}`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF }
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memuat detail nilai');
        const m = json.data;

        body.innerHTML = `
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
                <div><div style="font-size:11px;color:#64748b;">Nama Lengkap</div><div style="font-weight:700;">${dwEsc(m.name)}</div></div>
                <div><div style="font-size:11px;color:#64748b;">NPM</div><div style="font-weight:700;">${dwEsc(m.npm)}</div></div>
                <div><div style="font-size:11px;color:#64748b;">Program Studi</div><div>${dwEsc(m.prodi)}</div></div>
                <div><div style="font-size:11px;color:#64748b;">Total SKS Lulus</div><div style="font-weight:700;">${m.sks_lulus} SKS</div></div>
            </div>
            <div style="font-weight:700;margin-bottom:8px;">Riwayat KHS per Semester</div>
            ${(m.khs_history && m.khs_history.length)
                ? `<table class="siakad-table" style="border:1px solid #e2e8f0;border-radius:8px;">
                    <thead><tr><th>Semester</th><th>SKS</th><th>IPS</th><th>IPK</th><th>Status</th></tr></thead>
                    <tbody>
                        ${m.khs_history.map(k => `
                            <tr>
                                <td style="font-weight:600;">${dwEsc(k.semester)}</td>
                                <td>${k.sks}</td>
                                <td>${fmtComma(k.ips)}</td>
                                <td style="font-weight:700;">${fmtComma(k.ipk)}</td>
                                <td>${dwEsc(k.status)}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                   </table>`
                : '<div style="color:#64748b;">Belum ada riwayat KHS di database.</div>'}
        `;
    } catch (err) {
        body.innerHTML = `<div style="color:#dc2626;">${dwEsc(err.message)}</div>`;
    }
}

function closeNilaiModal() {
    document.getElementById('nilai-detail-modal').classList.remove('open');
}

document.getElementById('search-nilai').addEventListener('input', () => {
    clearTimeout(nilaiSearchTimer);
    nilaiSearchTimer = setTimeout(() => fetchNilaiMahasiswa(1), 300);
});
document.getElementById('filter-semester').addEventListener('change', () => fetchNilaiMahasiswa(1));
document.getElementById('btn-export-nilai').addEventListener('click', () => {
    const search = document.getElementById('search-nilai').value.trim();
    const params = new URLSearchParams();
    if (search) params.set('search', search);
    window.location.href = `/api/dosen-wali/nilai-mahasiswa/export?${params.toString()}`;
});

document.addEventListener('DOMContentLoaded', () => fetchNilaiMahasiswa(1));
</script>
@endpush
