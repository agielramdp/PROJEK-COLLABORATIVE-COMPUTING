@extends('dosen-wali.layouts.app')

@section('title', 'Beranda Dosen Wali')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
@endpush

@push('styles')
<style>
    .stat-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 18px 20px;
        border: 1.5px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }
    .stat-card.purple-border { background: #faf5ff; border-color: #d8b4fe; }
    .stat-card.green-border  { background: #ecfdf5; border-color: #6ee7b7; }
    .stat-card.yellow-border { background: #fefce8; border-color: #fde047; }
    .stat-card.blue-border   { background: #eff6ff; border-color: #93c5fd; }

    .stat-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .stat-icon-box.purple { background: #6b21a8; color: #fff; }
    .stat-icon-box.green  { background: #10b981; color: #fff; }
    .stat-icon-box.yellow { background: #f59e0b; color: #fff; }
    .stat-icon-box.blue   { background: #2563eb; color: #fff; }

    .stat-info-col { display: flex; flex-direction: column; }
    .stat-label-top { font-size: 12px; font-weight: 600; color: #334155; }
    .stat-number-main { font-size: 25px; font-weight: 800; color: #0f172a; line-height: 1.2; margin: 2px 0; }
    .stat-sub-text { font-size: 11.5px; color: #64748b; }

    .mid-grid {
        display: grid;
        grid-template-columns: 1.75fr 1fr;
        gap: 18px;
        margin-bottom: 22px;
    }

    .bottom-three-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .dashboard-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        display: flex;
        flex-direction: column;
    }

    .card-header-row {
        padding: 14px 18px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .card-title-group {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }
    .link-see-all {
        font-size: 12px;
        font-weight: 600;
        color: #5c2a82;
        text-decoration: none;
    }
    .link-see-all:hover { text-decoration: underline; }

    .card-body { padding: 16px 18px; flex: 1; }

    .donut-wrap { display: flex; flex-direction: column; align-items: center; gap: 16px; }
    .donut-canvas-box { position: relative; width: 170px; height: 170px; }
    .donut-center-lbl {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }
    .donut-center-val { font-size: 26px; font-weight: 800; color: #0f172a; line-height: 1; }
    .donut-center-sub { font-size: 11px; color: #64748b; font-weight: 600; margin-top: 3px; }
    .donut-legend-col { width: 100%; display: flex; flex-direction: column; gap: 8px; }
    .donut-legend-item { display: flex; align-items: center; gap: 8px; font-size: 12.5px; color: #334155; font-weight: 600; }
    .donut-legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

    .chart-stat-floating {
        margin-top: 12px;
        padding: 10px 14px;
        background: #f8fafc;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
    }
    .csf-val { font-size: 18px; font-weight: 800; color: #0f172a; }

    .schedule-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 12px;
        margin-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .schedule-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .schedule-date-box {
        width: 42px;
        height: 42px;
        background: #e0f2fe;
        color: #0369a1;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .schedule-date-box .sdb-d { font-size: 14px; font-weight: 800; line-height: 1; }
    .schedule-date-box .sdb-m { font-size: 9.5px; font-weight: 700; text-transform: uppercase; }
    .schedule-info { display: flex; flex-direction: column; }
    .schedule-title { font-size: 12.5px; font-weight: 700; color: #0f172a; }
    .schedule-time-room { font-size: 11px; color: #64748b; margin-top: 2px; }

    .announcement-list { display: flex; flex-direction: column; gap: 10px; }
    .announcement-item {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 12px;
        padding-bottom: 8px;
        border-bottom: 1px solid #f1f5f9;
    }
    .announcement-item:last-child { border-bottom: none; padding-bottom: 0; }
    .ann-dot { width: 7px; height: 7px; border-radius: 50%; background: #2563eb; margin-top: 5px; flex-shrink: 0; }
    .ann-dot.Penting { background: #f97316; }
    .ann-dot.Mendesak { background: #ef4444; }
    .ann-title { font-weight: 600; color: #0f172a; display: block; }
    .ann-date { font-size: 10.5px; color: #94a3b8; }

    @media (max-width: 1150px) {
        .stat-cards-grid { grid-template-columns: repeat(2, 1fr); }
        .mid-grid, .bottom-three-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .stat-cards-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <!-- 4 STAT CARDS -->
    <div class="stat-cards-grid">
        <div class="stat-card purple-border">
            <div class="stat-icon-box purple">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div class="stat-info-col">
                <span class="stat-label-top">Total mahasiswa bimbingan</span>
                <span class="stat-number-main" id="stat-total-mhs">-</span>
                <span class="stat-sub-text" id="stat-sub-aktif">memuat...</span>
            </div>
        </div>

        <div class="stat-card green-border">
            <div class="stat-icon-box green">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <polyline points="9 15 11 17 15 13"/>
                </svg>
            </div>
            <div class="stat-info-col">
                <span class="stat-label-top">KRS disetujui</span>
                <span class="stat-number-main" id="stat-krs-approved">-</span>
                <span class="stat-sub-text" id="stat-sub-approved">memuat...</span>
            </div>
        </div>

        <div class="stat-card yellow-border">
            <div class="stat-icon-box yellow">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <div class="stat-info-col">
                <span class="stat-label-top">KRS belum disetujui</span>
                <span class="stat-number-main" id="stat-krs-pending">-</span>
                <span class="stat-sub-text">perlu diperiksa</span>
            </div>
        </div>

        <div class="stat-card blue-border">
            <div class="stat-icon-box blue">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
            </div>
            <div class="stat-info-col">
                <span class="stat-label-top">Rata-rata IPK bimbingan</span>
                <span class="stat-number-main" id="stat-avg-ipk">-</span>
                <span class="stat-sub-text" id="stat-sub-ipk">memuat...</span>
            </div>
        </div>
    </div>

    <!-- ROW 2: TABLE & DONUT -->
    <div class="mid-grid">
        <div class="dashboard-card">
            <div class="card-header-row">
                <div class="card-title-group">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                    <span>Daftar Mahasiswa Bimbingan</span>
                </div>
                <a href="{{ route('dosen-wali.mahasiswa-bimbingan') }}" class="link-see-all">Lihat semua &rsaquo;</a>
            </div>
            <div class="table-responsive">
                <table class="siakad-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama mahasiswa</th>
                            <th>NPM</th>
                            <th>Program Studi</th>
                            <th>Status KRS</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="preview-students-tbody">
                        <tr><td colspan="6" class="empty-row">Memuat data dari database...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-header-row">
                <div class="card-title-group">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                    </svg>
                    <span>Status KRS Mahasiswa Bimbingan</span>
                </div>
            </div>
            <div class="card-body">
                <div class="donut-wrap">
                    <div class="donut-canvas-box">
                        <canvas id="krsDonutChart"></canvas>
                        <div class="donut-center-lbl">
                            <span class="donut-center-val" id="donut-total">0</span>
                            <span class="donut-center-sub">Mahasiswa</span>
                        </div>
                    </div>
                    <div class="donut-legend-col">
                        <div class="donut-legend-item">
                            <span class="donut-legend-dot" style="background-color: #14b8a6;"></span>
                            <span>Disetujui</span>
                            <span style="margin-left:auto;color:#64748b;" id="legend-approved">0 (0%)</span>
                        </div>
                        <div class="donut-legend-item">
                            <span class="donut-legend-dot" style="background-color: #f59e0b;"></span>
                            <span>Belum Disetujui</span>
                            <span style="margin-left:auto;color:#64748b;" id="legend-pending">0 (0%)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 3: 3 CARDS -->
    <div class="bottom-three-grid">
        <div class="dashboard-card">
            <div class="card-header-row">
                <div class="card-title-group">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                    </svg>
                    <span>Perkembangan IPK Bimbingan</span>
                </div>
            </div>
            <div class="card-body">
                <div style="height:145px;position:relative;">
                    <canvas id="ipkLineChart"></canvas>
                </div>
                <div class="chart-stat-floating">
                    <div>
                        <div style="font-size:11px;color:#64748b;">IPK Rata-rata</div>
                        <div class="csf-val" id="trend-latest-avg">-</div>
                    </div>
                    <div id="trend-delta-wrap" style="color:#10b981;font-weight:700;">-</div>
                </div>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-header-row">
                <div class="card-title-group">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span>Jadwal / Kalender Akademik</span>
                </div>
            </div>
            <div class="card-body" id="schedules-container">
                <div style="color:#64748b;font-size:12.5px;">Memuat jadwal...</div>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-header-row">
                <div class="card-title-group">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <span>Pengumuman</span>
                </div>
            </div>
            <div class="card-body">
                <div class="announcement-list" id="announcements-container">
                    <div style="color:#64748b;font-size:12.5px;">Memuat pengumuman...</div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let krsDonutInstance = null;
let ipkLineInstance = null;

function mapKrsBadgeClass(status) {
    const s = String(status || '').toLowerCase();
    if (s.includes('disetujui') && !s.includes('belum')) return 'disetujui';
    if (s.includes('menunggu') || s.includes('draf') || s.includes('belum disetujui')) return 'belum-disetujui';
    return 'belum-mengisi';
}

async function loadDashboard() {
    try {
        const res = await fetch('/api/dosen-wali/dashboard', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': DW_CSRF }
        });
        const json = await res.json();
        if (!res.ok || !json.success) {
            throw new Error(json.message || 'Gagal memuat dashboard');
        }

        const data = json.data;
        dwUpdateProfileBanner(data.profile);

        // Stats
        const st = data.stats;
        document.getElementById('stat-total-mhs').textContent = st.total_mahasiswa;
        document.getElementById('stat-sub-aktif').textContent = `${st.mahasiswa_aktif} mahasiswa aktif`;
        document.getElementById('stat-krs-approved').textContent = st.krs_disetujui;
        document.getElementById('stat-sub-approved').textContent = `dari ${st.total_mahasiswa} mahasiswa`;
        document.getElementById('stat-krs-pending').textContent = st.krs_belum_disetujui;
        document.getElementById('stat-avg-ipk').textContent = Number(st.rata_rata_ipk || 0).toFixed(2).replace('.', ',');
        document.getElementById('stat-sub-ipk').textContent = `dari ${st.total_mahasiswa} mahasiswa`;

        // Table Preview
        const tbody = document.getElementById('preview-students-tbody');
        if (!data.students_preview || data.students_preview.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="empty-row">Belum ada mahasiswa bimbingan yang ditetapkan di database.</td></tr>';
        } else {
            tbody.innerHTML = data.students_preview.map((m, idx) => `
                <tr>
                    <td>${idx + 1}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span class="student-photo-circle">${dwEsc((m.name || 'M').charAt(0).toUpperCase())}</span>
                            <span style="font-weight:600;">${dwEsc(m.name)}</span>
                        </div>
                    </td>
                    <td>${dwEsc(m.npm)}</td>
                    <td>${dwEsc(m.prodi)}</td>
                    <td><span class="status-pill ${mapKrsBadgeClass(m.krs_status)}">${dwEsc(m.krs_status)}</span></td>
                    <td style="text-align:center;">
                        <a href="{{ route('dosen-wali.mahasiswa-bimbingan') }}?student_id=${m.student_id}" class="btn-detail" style="text-decoration:none;display:inline-block;">detail</a>
                    </td>
                </tr>
            `).join('');
        }

        // Donut Chart
        const kc = data.krs_chart;
        document.getElementById('donut-total').textContent = kc.total;
        document.getElementById('legend-approved').textContent = `${kc.disetujui} (${kc.pct_disetujui}%)`;
        document.getElementById('legend-pending').textContent = `${kc.belum_disetujui} (${kc.pct_belum_disetujui}%)`;
        renderDonutChart(kc.disetujui, kc.belum_disetujui, kc.belum_mengisi);

        // IPK Line Chart
        const trend = data.ipk_trend;
        document.getElementById('trend-latest-avg').textContent = trend.latest_avg ? Number(trend.latest_avg).toFixed(2) : '-';
        const delta = Number(trend.delta || 0);
        const arrow = delta >= 0 ? '↑' : '↓';
        const deltaColor = delta >= 0 ? '#10b981' : '#ef4444';
        document.getElementById('trend-delta-wrap').style.color = deltaColor;
        document.getElementById('trend-delta-wrap').innerHTML = `${arrow} ${Math.abs(delta).toFixed(2)} <span style="font-size:10px;font-weight:500;color:#64748b;">dari semester lalu</span>`;
        renderLineChart(trend.labels, trend.values);

        // Schedules
        const schedEl = document.getElementById('schedules-container');
        if (!data.schedules || data.schedules.length === 0) {
            schedEl.innerHTML = '<div style="color:#64748b;font-size:12.5px;">Belum ada agenda kalender akademik mendatang.</div>';
        } else {
            schedEl.innerHTML = data.schedules.map(ev => `
                <div class="schedule-item">
                    <div class="schedule-date-box">
                        <span class="sdb-d">${dwEsc(ev.day)}</span>
                        <span class="sdb-m">${dwEsc(ev.month)}</span>
                    </div>
                    <div class="schedule-info">
                        <span class="schedule-title">${dwEsc(ev.title)}</span>
                        <span class="schedule-time-room">${dwEsc(ev.meta)}</span>
                    </div>
                </div>
            `).join('');
        }

        // Announcements
        const annEl = document.getElementById('announcements-container');
        document.getElementById('notif-count').textContent = data.announcements ? data.announcements.length : 0;
        if (!data.announcements || data.announcements.length === 0) {
            annEl.innerHTML = '<div style="color:#64748b;font-size:12.5px;">Belum ada pengumuman aktif.</div>';
        } else {
            annEl.innerHTML = data.announcements.map(a => `
                <div class="announcement-item">
                    <span class="ann-dot ${dwEsc(a.priority)}"></span>
                    <div>
                        <span class="ann-title">${dwEsc(a.title)}</span>
                        <span class="ann-date">${dwEsc(a.date)}</span>
                    </div>
                </div>
            `).join('');
        }
    } catch (err) {
        document.getElementById('preview-students-tbody').innerHTML =
            `<tr><td colspan="6" class="empty-row">Gagal memuat data: ${dwEsc(err.message)}</td></tr>`;
    }
}

function renderDonutChart(approved, pending, notFilled) {
    const ctx = document.getElementById('krsDonutChart').getContext('2d');
    if (krsDonutInstance) krsDonutInstance.destroy();
    const hasData = (approved + pending + notFilled) > 0;
    krsDonutInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: hasData ? ['Disetujui', 'Belum Disetujui', 'Belum Mengisi'] : ['Kosong'],
            datasets: [{
                data: hasData ? [approved, pending, notFilled] : [1],
                backgroundColor: hasData ? ['#14b8a6', '#f59e0b', '#cbd5e1'] : ['#e2e8f0'],
                borderWidth: 2,
                borderColor: '#ffffff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: { legend: { display: false } }
        }
    });
}

function renderLineChart(labels, values) {
    const ctx = document.getElementById('ipkLineChart').getContext('2d');
    if (ipkLineInstance) ipkLineInstance.destroy();
    const grad = ctx.createLinearGradient(0, 0, 0, 145);
    grad.addColorStop(0, 'rgba(59, 130, 246, 0.25)');
    grad.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

    ipkLineInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels.length ? labels : ['-'],
            datasets: [{
                data: values.length ? values : [0],
                borderColor: '#3b82f6',
                backgroundColor: grad,
                fill: true,
                tension: 0.3,
                borderWidth: 2,
                pointRadius: 3,
                pointBackgroundColor: '#3b82f6',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 10 }, color: '#94a3b8' } },
                y: { min: 0, max: 4.0, ticks: { font: { size: 10 }, color: '#94a3b8', stepSize: 1 }, grid: { color: '#f1f5f9' } }
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', loadDashboard);
</script>
@endpush
