@extends('dosen-wali.layouts.app')

@section('title', 'KRS Mahasiswa')

@section('content')
    <!-- TOOLBAR -->
    <div class="page-toolbar">
        <div class="page-toolbar-left">
            <h1 class="page-heading">KRS Mahasiswa</h1>
            <button type="button" class="btn-purple" id="btn-bulk-approve">
                <span>+ Persetujuan Kolektif</span>
            </button>
        </div>
        <div class="page-toolbar-right">
            <div class="filter-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" id="search-krs" class="filter-input" placeholder="Cari Mahasiswa...">
            </div>
            <select id="filter-krs-status" class="filter-select">
                <option value="all">Status KRS</option>
                <option value="disetujui">Disetujui</option>
                <option value="belum_disetujui">Belum Disetujui</option>
                <option value="belum_mengisi">Belum Mengisi</option>
            </select>
        </div>
    </div>

    <!-- 3 SUMMARY CARDS -->
    <div class="summary-grid-3">
        <div class="summary-card yellow">
            <div class="summary-icon yellow">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <div class="summary-text">
                <div class="s-label">Belum disetujui</div>
                <div class="s-value" id="krs-sum-pending">-</div>
                <div class="s-sub">mahasiswa</div>
            </div>
        </div>

        <div class="summary-card green">
            <div class="summary-icon green">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <polyline points="9 15 11 17 15 13"/>
                </svg>
            </div>
            <div class="summary-text">
                <div class="s-label">Sudah disetujui</div>
                <div class="s-value" id="krs-sum-approved">-</div>
                <div class="s-sub">mahasiswa</div>
            </div>
        </div>

        <div class="summary-card blue">
            <div class="summary-icon blue">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
            </div>
            <div class="summary-text">
                <div class="s-label">Belum mengisi</div>
                <div class="s-value" id="krs-sum-empty">-</div>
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
            <span>Daftar KRS Mahasiswa Bimbingan</span>
        </div>
        <div class="table-responsive">
            <table class="siakad-table">
                <thead>
                    <tr>
                        <th style="width:52px;">No</th>
                        <th style="width:60px;">Foto</th>
                        <th>Nama mahasiswa</th>
                        <th>NPM</th>
                        <th>Jumlah SKS</th>
                        <th>Kelas</th>
                        <th>Status KRS</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="krs-tbody">
                    <tr><td colspan="8" class="empty-row">Memuat data KRS mahasiswa...</td></tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <div id="krs-showing">Menampilkan 0 data</div>
            <div class="pagination-wrap" id="krs-pagination"></div>
        </div>
    </div>

    <!-- DETAIL & APPROVAL MODAL -->
    <div class="modal-backdrop" id="krs-detail-modal">
        <div class="modal-box">
            <div class="modal-header">
                <span class="modal-title">Detail &amp; Persetujuan KRS Mahasiswa</span>
                <button type="button" class="modal-close" onclick="closeKrsModal()">&times;</button>
            </div>
            <div class="modal-body" id="krs-detail-body">Memuat...</div>
            <div class="modal-footer" id="krs-modal-footer">
                <button type="button" class="btn-outline" onclick="closeKrsModal()">Tutup</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let krsPage = 1;
let krsSearchTimer = null;

function krsStatusClass(status) {
    const s = String(status || '').toLowerCase();
    if (s.includes('disetujui') && !s.includes('belum')) return 'disetujui';
    if (s.includes('menunggu') || s.includes('draf') || s.includes('belum disetujui')) return 'belum-disetujui';
    return 'belum-mengisi';
}

function krsStatusLabel(status) {
    const s = String(status || '').toLowerCase();
    if (s === 'disetujui') return 'disetujui';
    if (s === 'menunggu' || s === 'draf') return 'belum disetujui';
    return String(status || 'belum mengisi').toLowerCase();
}

async function fetchKrsMahasiswa(page = 1) {
    krsPage = page;
    const search = document.getElementById('search-krs').value.trim();
    const status = document.getElementById('filter-krs-status').value;

    const params = new URLSearchParams({ page, per_page: 5 });
    if (search) params.set('search', search);
    if (status && status !== 'all') params.set('status', status);

    const tbody = document.getElementById('krs-tbody');
    tbody.innerHTML = '<tr><td colspan="8" class="empty-row">Memuat data...</td></tr>';

    try {
        const res = await fetch(`/api/dosen-wali/krs-mahasiswa?${params.toString()}`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF }
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memuat data KRS');

        const d = json.data;
        dwUpdateProfileBanner(d.profile);

        document.getElementById('krs-sum-pending').textContent = d.summary.belum_disetujui;
        document.getElementById('krs-sum-approved').textContent = d.summary.sudah_disetujui;
        document.getElementById('krs-sum-empty').textContent = d.summary.belum_mengisi;

        const pag = d.pagination;
        if (!d.items || d.items.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" class="empty-row">Tidak ada data KRS mahasiswa ditemukan.</td></tr>';
        } else {
            const startNo = pag.from || 1;
            tbody.innerHTML = d.items.map((m, idx) => `
                <tr>
                    <td>${startNo + idx}</td>
                    <td><span class="student-photo-circle">${dwEsc((m.name || 'M').charAt(0).toUpperCase())}</span></td>
                    <td style="font-weight:600;">${dwEsc(m.name)}</td>
                    <td>${dwEsc(m.npm)}</td>
                    <td>${m.jumlah_sks || 0}</td>
                    <td>${dwEsc(m.kelas)}</td>
                    <td><span class="status-pill ${krsStatusClass(m.status_krs)}">${dwEsc(krsStatusLabel(m.status_krs))}</span></td>
                    <td style="text-align:center;">
                        <button type="button" class="btn-detail" onclick="openKrsModal(${m.student_id})">detail</button>
                    </td>
                </tr>
            `).join('');
        }

        renderKrsPagination(pag);
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="8" class="empty-row">Gagal memuat data: ${dwEsc(err.message)}</td></tr>`;
    }
}

function renderKrsPagination(pag) {
    document.getElementById('krs-showing').textContent =
        pag.total > 0 ? `Menampilkan ${pag.from}-${pag.to} dari ${pag.total} data` : 'Menampilkan 0 data';

    const wrap = document.getElementById('krs-pagination');
    if (pag.last_page <= 1 && pag.total === 0) {
        wrap.innerHTML = '';
        return;
    }

    let html = `<button class="page-btn" ${pag.current_page <= 1 ? 'disabled' : ''} onclick="fetchKrsMahasiswa(${pag.current_page - 1})">Sebelumnya</button>`;
    for (let p = 1; p <= pag.last_page; p++) {
        html += `<button class="page-btn ${p === pag.current_page ? 'active' : ''}" onclick="fetchKrsMahasiswa(${p})">${p}</button>`;
    }
    html += `<button class="page-btn" ${pag.current_page >= pag.last_page ? 'disabled' : ''} onclick="fetchKrsMahasiswa(${pag.current_page + 1})">Selanjutnya</button>`;
    wrap.innerHTML = html;
}

async function openKrsModal(studentId) {
    const modal = document.getElementById('krs-detail-modal');
    const body = document.getElementById('krs-detail-body');
    const footer = document.getElementById('krs-modal-footer');
    modal.classList.add('open');
    body.innerHTML = '<div style="padding:20px;text-align:center;color:#64748b;">Memuat detail KRS...</div>';
    footer.innerHTML = '<button type="button" class="btn-outline" onclick="closeKrsModal()">Tutup</button>';

    try {
        const res = await fetch(`/api/dosen-wali/krs-mahasiswa/${studentId}`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF }
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memuat detail');
        const m = json.data;

        body.innerHTML = `
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
                <div><div style="font-size:11px;color:#64748b;">Nama Mahasiswa</div><div style="font-weight:700;">${dwEsc(m.name)}</div></div>
                <div><div style="font-size:11px;color:#64748b;">NPM</div><div style="font-weight:700;">${dwEsc(m.npm)}</div></div>
                <div><div style="font-size:11px;color:#64748b;">Program Studi</div><div>${dwEsc(m.prodi)} (${dwEsc(m.kelas)})</div></div>
                <div><div style="font-size:11px;color:#64748b;">Status KRS</div><div><span class="status-pill ${krsStatusClass(m.krs_status)}">${dwEsc(krsStatusLabel(m.krs_status))}</span></div></div>
            </div>
            <div style="font-weight:700;margin-bottom:8px;">Daftar Pengajuan KRS</div>
            <div style="font-size:12.5px;">
                ${(m.krs_history && m.krs_history.length)
                    ? m.krs_history.map(k => `
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border:1px solid #e2e8f0;border-radius:8px;margin-bottom:8px;">
                            <div>
                                <div style="font-weight:700;">${dwEsc(k.semester)}</div>
                                <div style="color:#64748b;">Total: ${k.sks} SKS</div>
                            </div>
                            <span class="status-pill ${krsStatusClass(k.status)}">${dwEsc(krsStatusLabel(k.status))}</span>
                        </div>`).join('')
                    : '<div style="color:#64748b;">Mahasiswa belum mengisi KRS.</div>'}
            </div>
        `;

        if (m.latest_krs_id) {
            footer.innerHTML = `
                <button type="button" class="btn-outline" onclick="rejectKrs(${m.latest_krs_id})" style="color:#dc2626;border-color:#fca5a5;">Tolak / Revisi</button>
                <button type="button" class="btn-purple" onclick="approveKrs(${m.latest_krs_id})">Setujui KRS</button>
                <button type="button" class="btn-outline" onclick="closeKrsModal()">Tutup</button>
            `;
        }
    } catch (err) {
        body.innerHTML = `<div style="color:#dc2626;">${dwEsc(err.message)}</div>`;
    }
}

function closeKrsModal() {
    document.getElementById('krs-detail-modal').classList.remove('open');
}

async function approveKrs(krsId) {
    try {
        const res = await fetch(`/api/dosen-wali/krs-mahasiswa/${krsId}/approve`, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF }
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menyetujui KRS');
        alert(json.message);
        closeKrsModal();
        fetchKrsMahasiswa(krsPage);
    } catch (err) {
        alert(err.message);
    }
}

async function rejectKrs(krsId) {
    try {
        const res = await fetch(`/api/dosen-wali/krs-mahasiswa/${krsId}/reject`, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': DW_CSRF },
            body: JSON.stringify({ status: 'Ditolak' })
        });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menolak KRS');
        alert(json.message);
        closeKrsModal();
        fetchKrsMahasiswa(krsPage);
    } catch (err) {
        alert(err.message);
    }
}

document.getElementById('btn-bulk-approve').addEventListener('click', async () => {
    if (!confirm('Setujui seluruh KRS mahasiswa bimbingan yang berstatus menunggu / belum disetujui?')) return;
    const btn = document.getElementById('btn-bulk-approve');
    btn.disabled = true;
    try {
        const res = await fetch('/api/dosen-wali/krs-mahasiswa/approve-bulk', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF }
        });
        const json = await res.json();
        alert(json.message || 'Proses selesai');
        if (json.success) fetchKrsMahasiswa(krsPage);
    } catch (err) {
        alert('Gagal melakukan persetujuan kolektif.');
    } finally {
        btn.disabled = false;
    }
});

document.getElementById('search-krs').addEventListener('input', () => {
    clearTimeout(krsSearchTimer);
    krsSearchTimer = setTimeout(() => fetchKrsMahasiswa(1), 300);
});
document.getElementById('filter-krs-status').addEventListener('change', () => fetchKrsMahasiswa(1));

document.addEventListener('DOMContentLoaded', () => fetchKrsMahasiswa(1));
</script>
@endpush
