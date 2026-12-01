@extends('dosen-wali.layouts.app')

@section('title', 'Mahasiswa Bimbingan')

@section('content')
    <!-- TOOLBAR -->
    <div class="page-toolbar">
        <div class="page-toolbar-left">
            <h1 class="page-heading">Mahasiswa Bimbingan</h1>
            <div class="filter-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" id="search-mhs" class="filter-input" placeholder="Cari Mahasiswa">
            </div>
        </div>
        <div class="page-toolbar-right">
            <button type="button" class="btn-purple" id="btn-export-mhs">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                <span>Ekspor data</span>
            </button>
            <select id="filter-angkatan" class="filter-select">
                <option value="all">Angkatan</option>
            </select>
        </div>
    </div>

    <!-- 3 SUMMARY CARDS -->
    <div class="summary-grid-3">
        <div class="summary-card purple">
            <div class="summary-icon purple">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div class="summary-text">
                <div class="s-label">Total mahasiswa bimbingan</div>
                <div class="s-value" id="sum-total-bimbingan">-</div>
                <div class="s-sub" id="sum-total-aktif">- mahasiswa aktif</div>
            </div>
        </div>

        <div class="summary-card green">
            <div class="summary-icon green">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
            </div>
            <div class="summary-text">
                <div class="s-label" id="sum-ang1-label">Angkatan -</div>
                <div class="s-value" id="sum-ang1-val">-</div>
                <div class="s-sub">mahasiswa</div>
            </div>
        </div>

        <div class="summary-card blue">
            <div class="summary-icon blue">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
            </div>
            <div class="summary-text">
                <div class="s-label" id="sum-ang2-label">Angkatan -</div>
                <div class="s-value" id="sum-ang2-val">-</div>
                <div class="s-sub">mahasiswa</div>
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
            <span>Daftar Mahasiswa Bimbingan</span>
        </div>
        <div class="table-responsive">
            <table class="siakad-table">
                <thead>
                    <tr>
                        <th style="width:52px;">No</th>
                        <th style="width:60px;">Foto</th>
                        <th>Nama mahasiswa</th>
                        <th>NPM</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                        <th>IPK</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="mhs-tbody">
                    <tr><td colspan="9" class="empty-row">Memuat data mahasiswa bimbingan...</td></tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <div id="mhs-showing">Menampilkan 0 data</div>
            <div class="pagination-wrap" id="mhs-pagination"></div>
        </div>
    </div>

    <!-- DETAIL MODAL -->
    <div class="modal-backdrop" id="mhs-detail-modal">
        <div class="modal-box">
            <div class="modal-header">
                <span class="modal-title">Detail Mahasiswa Bimbingan</span>
                <button type="button" class="modal-close" onclick="closeDetailModal()">&times;</button>
            </div>
            <div class="modal-body" id="mhs-detail-body">Memuat...</div>
            <div class="modal-footer">
                <button type="button" class="btn-outline" onclick="closeDetailModal()">Tutup</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let currentPage = 1;
let searchTimer = null;

function statusPillClass(status) {
    const s = String(status || '').toLowerCase();
    if (s === 'aktif') return 'aktif';
    if (s === 'cuti') return 'cuti';
    return 'nonaktif';
}

async function fetchMahasiswaBimbingan(page = 1) {
    currentPage = page;
    const search = document.getElementById('search-mhs').value.trim();
    const angkatan = document.getElementById('filter-angkatan').value;

    const params = new URLSearchParams({ page, per_page: 5 });
    if (search) params.set('search', search);
    if (angkatan && angkatan !== 'all') params.set('angkatan', angkatan);

    const tbody = document.getElementById('mhs-tbody');
    tbody.innerHTML = '<tr><td colspan="9" class="empty-row">Memuat data...</td></tr>';

    try {
        const res = await fetch(`/api/dosen-wali/mahasiswa-bimbingan?${params.toString()}`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF }
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memuat data');

        const d = json.data;
        dwUpdateProfileBanner(d.profile);

        // Summary cards
        document.getElementById('sum-total-bimbingan').textContent = d.summary.total_bimbingan;
        document.getElementById('sum-total-aktif').textContent = `${d.summary.total_aktif} mahasiswa aktif`;

        const groups = d.summary.angkatan_groups || [];
        const g1 = groups[0] || { angkatan: '-', count: 0 };
        const g2 = groups[1] || { angkatan: '-', count: 0 };
        document.getElementById('sum-ang1-label').textContent = g1.angkatan !== '-' ? `Angkatan ${g1.angkatan}` : 'Angkatan 1';
        document.getElementById('sum-ang1-val').textContent = g1.count;
        document.getElementById('sum-ang2-label').textContent = g2.angkatan !== '-' ? `Angkatan ${g2.angkatan}` : 'Angkatan 2';
        document.getElementById('sum-ang2-val').textContent = g2.count;

        // Dropdown angkatan
        const sel = document.getElementById('filter-angkatan');
        const prevVal = sel.value;
        sel.innerHTML = '<option value="all">Angkatan</option>' +
            (d.angkatan_options || []).map(a => `<option value="${dwEsc(a)}">${dwEsc(a)}</option>`).join('');
        if ([...sel.options].some(o => o.value === prevVal)) sel.value = prevVal;

        // Table rows
        const pag = d.pagination;
        if (!d.items || d.items.length === 0) {
            tbody.innerHTML = '<tr><td colspan="9" class="empty-row">Tidak ada mahasiswa bimbingan yang ditemukan.</td></tr>';
        } else {
            const startNo = pag.from || 1;
            tbody.innerHTML = d.items.map((m, idx) => `
                <tr>
                    <td>${startNo + idx}</td>
                    <td><span class="student-photo-circle">${dwEsc((m.name || 'M').charAt(0).toUpperCase())}</span></td>
                    <td style="font-weight:600;">${dwEsc(m.name)}</td>
                    <td>${dwEsc(m.npm)}</td>
                    <td>${dwEsc(m.prodi)}</td>
                    <td>${dwEsc(m.angkatan)}</td>
                    <td style="font-weight:600;">${m.ipk !== null ? Number(m.ipk).toFixed(2) : '-'}</td>
                    <td><span class="status-pill ${statusPillClass(m.status)}">${dwEsc(m.status)}</span></td>
                    <td style="text-align:center;">
                        <button type="button" class="btn-detail" onclick="openDetailModal(${m.student_id})">detail</button>
                    </td>
                </tr>
            `).join('');
        }

        renderPagination(pag);
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="9" class="empty-row">Gagal memuat data: ${dwEsc(err.message)}</td></tr>`;
    }
}

function renderPagination(pag) {
    document.getElementById('mhs-showing').textContent =
        pag.total > 0 ? `Menampilkan ${pag.from}-${pag.to} dari ${pag.total} data` : 'Menampilkan 0 data';

    const wrap = document.getElementById('mhs-pagination');
    if (pag.last_page <= 1 && pag.total === 0) {
        wrap.innerHTML = '';
        return;
    }

    let html = `<button class="page-btn" ${pag.current_page <= 1 ? 'disabled' : ''} onclick="fetchMahasiswaBimbingan(${pag.current_page - 1})">Sebelumnya</button>`;
    for (let p = 1; p <= pag.last_page; p++) {
        html += `<button class="page-btn ${p === pag.current_page ? 'active' : ''}" onclick="fetchMahasiswaBimbingan(${p})">${p}</button>`;
    }
    html += `<button class="page-btn" ${pag.current_page >= pag.last_page ? 'disabled' : ''} onclick="fetchMahasiswaBimbingan(${pag.current_page + 1})">Selanjutnya</button>`;
    wrap.innerHTML = html;
}

async function openDetailModal(studentId) {
    const modal = document.getElementById('mhs-detail-modal');
    const body = document.getElementById('mhs-detail-body');
    modal.classList.add('open');
    body.innerHTML = '<div style="padding:20px;text-align:center;color:#64748b;">Memuat detail mahasiswa...</div>';

    try {
        const res = await fetch(`/api/dosen-wali/mahasiswa-bimbingan/${studentId}`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF }
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memuat detail');
        const m = json.data;

        body.innerHTML = `
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
                <div><div style="font-size:11px;color:#64748b;">Nama Lengkap</div><div style="font-weight:700;">${dwEsc(m.name)}</div></div>
                <div><div style="font-size:11px;color:#64748b;">NPM</div><div style="font-weight:700;">${dwEsc(m.npm)}</div></div>
                <div><div style="font-size:11px;color:#64748b;">Program Studi</div><div>${dwEsc(m.prodi)}</div></div>
                <div><div style="font-size:11px;color:#64748b;">Angkatan / Kelas</div><div>${dwEsc(m.angkatan)} (${dwEsc(m.kelas)})</div></div>
                <div><div style="font-size:11px;color:#64748b;">Email</div><div>${dwEsc(m.email)}</div></div>
                <div><div style="font-size:11px;color:#64748b;">Status Mahasiswa</div><div><span class="status-pill ${statusPillClass(m.status)}">${dwEsc(m.status)}</span></div></div>
                <div><div style="font-size:11px;color:#64748b;">IPK Terakhir</div><div style="font-weight:700;">${m.ipk !== null ? Number(m.ipk).toFixed(2) : '-'}</div></div>
                <div><div style="font-size:11px;color:#64748b;">Total SKS Lulus</div><div style="font-weight:700;">${m.sks_lulus} SKS</div></div>
            </div>
            ${m.notes ? `<div style="background:#f8fafc;padding:10px 14px;border-radius:8px;margin-bottom:14px;"><strong>Catatan Perwalian:</strong> ${dwEsc(m.notes)}</div>` : ''}
            <div style="font-weight:700;margin-bottom:8px;">Riwayat KRS Terbaru</div>
            <div style="font-size:12.5px;color:#334155;">
                ${(m.krs_history && m.krs_history.length)
                    ? m.krs_history.map(k => `<div style="padding:6px 0;border-bottom:1px solid #f1f5f9;">${dwEsc(k.semester)} — ${k.sks} SKS (<strong>${dwEsc(k.status)}</strong>)</div>`).join('')
                    : 'Belum ada data KRS.'}
            </div>
        `;
    } catch (err) {
        body.innerHTML = `<div style="color:#dc2626;">${dwEsc(err.message)}</div>`;
    }
}

function closeDetailModal() {
    document.getElementById('mhs-detail-modal').classList.remove('open');
}

document.getElementById('search-mhs').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => fetchMahasiswaBimbingan(1), 300);
});
document.getElementById('filter-angkatan').addEventListener('change', () => fetchMahasiswaBimbingan(1));
document.getElementById('btn-export-mhs').addEventListener('click', () => {
    const search = document.getElementById('search-mhs').value.trim();
    const angkatan = document.getElementById('filter-angkatan').value;
    const params = new URLSearchParams();
    if (search) params.set('search', search);
    if (angkatan && angkatan !== 'all') params.set('angkatan', angkatan);
    window.location.href = `/api/dosen-wali/mahasiswa-bimbingan/export?${params.toString()}`;
});

document.addEventListener('DOMContentLoaded', () => {
    fetchMahasiswaBimbingan(1);
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('student_id')) {
        openDetailModal(urlParams.get('student_id'));
    }
});
</script>
@endpush
