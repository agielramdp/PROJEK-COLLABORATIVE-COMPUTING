@extends('dosen-pengajar.layouts.app')

@section('title', 'Beranda Dosen Pengajar')
@section('search_placeholder', 'Cari mata kuliah, mahasiswa, atau jadwal...')

@push('styles')
<style>
    .dp-dash-mid {
        display: grid;
        grid-template-columns: 1.55fr 1fr;
        gap: 16px;
        margin-bottom: 16px;
    }

    .dp-dash-bot {
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 16px;
    }

    .dp-sched-row {
        display: grid;
        grid-template-columns: 105px 1.2fr 1fr auto;
        align-items: center;
        gap: 12px;
        padding: 12px 18px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12.5px;
    }
    .dp-sched-row:last-child { border-bottom: none; }

    .dp-leave-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 18px;
        border-bottom: 1px solid #f1f5f9;
        flex-wrap: wrap;
    }
    .dp-leave-row:last-child { border-bottom: none; }

    .dp-summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 18px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12.5px;
    }
    .dp-summary-row:last-child { border-bottom: none; }

    .dp-bap-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 13px 15px;
        font-size: 12.5px;
        line-height: 1.55;
        color: #334155;
    }

    @media (max-width: 1020px) {
        .dp-dash-mid, .dp-dash-bot { grid-template-columns: 1fr; }
    }
    @media (max-width: 680px) {
        .dp-sched-row { grid-template-columns: 1fr auto; }
    }
</style>
@endpush

@section('content')
    <!-- 4 KARTU STATISTIK ATAS -->
    <div class="dp-stats-4">
        <a href="{{ route('dosen-pengajar.jadwal') }}" class="dp-sum-card" style="text-decoration:none;color:inherit;">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span>Jadwal Mengajar Hari ini</span>
            </div>
            <div class="dp-sum-val" id="dash-stat-today">3 Kelas</div>
            <div class="dp-sum-sub">Prodi SI &amp; TI &bull; Gedung SH</div>
        </a>

        <a href="{{ route('dosen-pengajar.mata-kuliah') }}" class="dp-sum-card" style="text-decoration:none;color:inherit;">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                </svg>
                <span>Total Mata Kuliah Diampu</span>
            </div>
            <div class="dp-sum-val" id="dash-stat-courses">5 Matkul</div>
            <div class="dp-sum-sub" id="dash-stat-semester">Semester Ganjil 2026/2027</div>
        </a>

        <a href="{{ route('dosen-pengajar.mata-kuliah') }}" class="dp-sum-card" style="text-decoration:none;color:inherit;">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span>Total Mahasiswa Diampu</span>
            </div>
            <div class="dp-sum-val" id="dash-stat-students">164 Mahasiswa</div>
            <div class="dp-sum-sub" id="dash-stat-att">Kehadiran Rata-rata 94.2%</div>
        </a>

        <a href="{{ route('dosen-pengajar.presensi') }}" class="dp-sum-card" style="text-decoration:none;color:inherit;">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#b45309" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="12" y1="18" x2="12" y2="12"/>
                </svg>
                <span>Pengajuan Izin / Sakit</span>
            </div>
            <div class="dp-sum-val" id="dash-stat-pending">4 Pending</div>
            <div class="dp-sum-sub">Perlu verifikasi bukti</div>
        </a>
    </div>

    <!-- MIDDLE ROW: JADWAL HARI INI + LAPORAN BAP -->
    <div class="dp-dash-mid">
        <div class="dp-card" style="display:flex;flex-direction:column;justify-content:space-between;">
            <div>
                <div class="dp-card-head">
                    <div>
                        <h2 class="dp-card-title">Jadwal Mengajar Hari Ini (<span id="dash-today-date">Kamis, 15 Okt 2026</span>)</h2>
                        <div class="dp-card-sub">Daftar perkuliahan terjadwal hari ini dan ruang kelas</div>
                    </div>
                </div>
                <div id="dash-today-schedule"></div>
            </div>
            <div style="padding:12px 18px;border-top:1px solid #f1f5f9;display:flex;justify-content:flex-end;">
                <a href="{{ route('dosen-pengajar.jadwal') }}" class="dp-btn dp-btn-brown">Atur Ketersediaan Waktu</a>
            </div>
        </div>

        <div class="dp-panel-card">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:12px;">Laporan Perkuliahan Harian (Audit Mutu Prodi)</h2>
                <div class="dp-bap-box" id="dash-bap-preview"></div>
                <div style="margin-top:12px;font-size:12px;color:#475569;font-weight:500;" id="dash-bap-status">
                    BAP Terisi &bull; Berita Acara &amp; Silabus Terverifikasi
                </div>
            </div>
            <button type="button" class="dp-btn dp-btn-brown" style="width:100%;" onclick="openSharedBapModal()">
                + Catat Laporan Pertemuan
            </button>
        </div>
    </div>

    <!-- BOTTOM ROW: VERIFIKASI IZIN/SAKIT + RINGKASAN TUGAS, UJIAN & BOBOT -->
    <div class="dp-dash-bot">
        <div class="dp-card" style="display:flex;flex-direction:column;justify-content:space-between;">
            <div>
                <div class="dp-card-head">
                    <h2 class="dp-card-title">Verifikasi Surat Izin / Sakit &amp; Performa Absensi</h2>
                    <a href="{{ route('dosen-pengajar.presensi') }}" style="font-size:11.5px;font-weight:700;color:#7c4916;text-decoration:none;">Kelola Semua &rarr;</a>
                </div>
                <div id="dash-leave-list"></div>
            </div>
            <div style="padding:11px 18px;background:#fafbfc;border-top:1px solid #f1f5f9;font-size:11.5px;color:#475569;" id="dash-leave-footer"></div>
        </div>

        <div class="dp-card" style="display:flex;flex-direction:column;justify-content:space-between;">
            <div>
                <div class="dp-card-head">
                    <h2 class="dp-card-title">Ringkasan Tugas, Ujian &amp; Bobot Nilai</h2>
                </div>
                <div id="dash-summary-eval"></div>
            </div>
            <div style="padding:12px 18px;border-top:1px solid #f1f5f9;display:flex;justify-content:flex-end;">
                <a href="{{ route('dosen-pengajar.penilaian') }}" class="dp-btn dp-btn-brown">Kelola Nilai &amp; Bobot</a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const app = window.DosenPengajarApp;
    if (!app) return;

    function renderDashboard(state, metrics, query) {
        const q = (query || '').toLowerCase();

        document.getElementById('dash-stat-today').textContent = `${metrics.todayClasses} Kelas`;
        document.getElementById('dash-stat-courses').textContent = `${metrics.totalCourses} Matkul`;
        document.getElementById('dash-stat-semester').textContent = `Semester ${state.semester}`;
        document.getElementById('dash-stat-students').textContent = `${metrics.totalStudents} Mahasiswa`;
        document.getElementById('dash-stat-att').textContent = `Kehadiran Rata-rata ${metrics.avgAttendanceGlobal}%`;
        document.getElementById('dash-stat-pending').textContent = `${metrics.pendingLeaves} Pending`;
        document.getElementById('dash-today-date').textContent = state.todayLabel || 'Kamis, 15 Okt 2026';

        // 1. Jadwal Mengajar Hari Ini
        const todayList = state.schedules.filter((s) => s.isToday && (!q ||
            s.mataKuliah.toLowerCase().includes(q) ||
            s.kelas.toLowerCase().includes(q) ||
            s.gedungRuang.toLowerCase().includes(q) ||
            s.prodiSem.toLowerCase().includes(q)));

        const schEl = document.getElementById('dash-today-schedule');
        if (!todayList.length) {
            schEl.innerHTML = '<div style="padding:20px;text-align:center;font-size:12.5px;color:#64748b;">Tidak ada jadwal mengajar yang cocok dengan pencarian.</div>';
        } else {
            schEl.innerHTML = todayList.map((s) => {
                const badgeClass = s.status === 'Berlangsung'
                    ? 'dp-pill-green'
                    : s.status === 'Selesai'
                        ? 'dp-pill-slate'
                        : 'dp-pill-blue';
                return `
                    <div class="dp-sched-row">
                        <div style="font-weight:700;color:#0f172a;">${app.esc(s.jam)}</div>
                        <div>
                            <div style="font-weight:700;color:#0f172a;">${app.esc(s.prodiSem)}</div>
                            <div style="font-size:11.5px;color:#64748b;">${app.esc(s.mataKuliah)}</div>
                        </div>
                        <div>
                            <div style="font-weight:700;color:#0f172a;">Kelas ${app.esc(s.kelas)}</div>
                            <div style="font-size:11.5px;color:#64748b;">${app.esc(s.gedungRuang)}</div>
                        </div>
                        <div><span class="dp-pill ${badgeClass}">${app.esc(s.status)}</span></div>
                    </div>
                `;
            }).join('');
        }

        // 2. Laporan Perkuliahan Harian (BAP)
        const si5a = metrics.si5aStats;
        const latestBap = si5a.latestBap || state.bapReports[0];
        const bapCourse = app.getCourse(latestBap?.courseId || 'SI-5A');
        document.getElementById('dash-bap-preview').innerHTML = `
            <div style="font-weight:800;color:#0f172a;margin-bottom:6px;">Pertemuan ${app.esc(latestBap.pertemuan)} - ${app.esc(bapCourse.nama)}</div>
            <div style="font-size:11.5px;color:#64748b;font-weight:600;">Materi:</div>
            <div style="font-weight:600;color:#1e293b;margin-bottom:6px;">${app.esc(latestBap.materi)}</div>
            <div style="font-size:11.5px;color:#64748b;font-weight:600;">Mahasiswa Hadir:</div>
            <div style="font-weight:700;color:#0f172a;">${app.esc(latestBap.hadir)} / ${app.esc(latestBap.total)} (${si5a.attPct}%)</div>
        `;
        document.getElementById('dash-bap-status').textContent = `BAP Terisi (${si5a.bapFilled}/${si5a.bapTotal}) • Berita Acara & Silabus Terverifikasi`;

        // 3. Verifikasi Surat Izin / Sakit
        const leaveList = state.leaveRequests.filter((l) => !q ||
            l.nama.toLowerCase().includes(q) ||
            l.nim.includes(q) ||
            l.jenis.toLowerCase().includes(q));

        const pendingOnly = leaveList.filter((l) => l.status === 'pending');
        const visibleLeaves = (pendingOnly.length ? pendingOnly : leaveList).slice(0, 3);
        const leaveEl = document.getElementById('dash-leave-list');

        if (!visibleLeaves.length) {
            leaveEl.innerHTML = '<div style="padding:20px;text-align:center;font-size:12.5px;color:#64748b;">Semua pengajuan izin/sakit telah diverifikasi.</div>';
        } else {
            leaveEl.innerHTML = visibleLeaves.map((l) => `
                <div class="dp-leave-row">
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#0f172a;">${app.esc(l.nama)} (${app.esc(l.nim)})</div>
                        <div style="font-size:11.5px;color:#64748b;">${app.esc(l.jenis)} - ${app.esc(l.alasan)} (${app.esc(l.file)})</div>
                    </div>
                    <div style="display:flex;align-items:center;gap:6px;">
                        <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="openLeaveProofModal('${l.id}')">Lihat Bukti</button>
                        ${l.status === 'pending' ? `
                            <button type="button" class="dp-btn dp-btn-green dp-btn-sm" onclick="window.DosenPengajarApp.processLeaveRequest('${l.id}', 'approved')">Setujui</button>
                            <button type="button" class="dp-btn dp-btn-red dp-btn-sm" onclick="window.DosenPengajarApp.processLeaveRequest('${l.id}', 'rejected')">Tolak</button>
                        ` : `
                            <span class="dp-pill ${l.status === 'approved' ? 'dp-pill-green' : 'dp-pill-red'}">${l.status === 'approved' ? 'Disetujui' : 'Ditolak'}</span>
                        `}
                    </div>
                </div>
            `).join('');
        }

        document.getElementById('dash-leave-footer').textContent = `Rata-rata Kehadiran Semester Ini: ${metrics.avgAttendanceGlobal}%  •  ${metrics.pendingLeaves} Pengajuan Menunggu`;

        // 4. Ringkasan Tugas, Ujian & Bobot Nilai
        const task = state.assignments.find((t) => t.courseId === 'SI-5A') || state.assignments[0];
        const exam = state.exams.find((e) => e.courseId === 'SI-5A' && e.jenis.startsWith('UTS')) || state.exams[0];
        const w = si5a.course.weights;

        document.getElementById('dash-summary-eval').innerHTML = `
            <div class="dp-summary-row">
                <div><strong>Tugas ${app.esc(task.sesi)}:</strong> ${app.esc(task.submitted)}/${app.esc(task.total)} Mengumpulkan</div>
                <a href="/api/dosen-pengajar/export/tugas?course=SI-5A" class="dp-btn dp-btn-outline dp-btn-sm">Unduh Hasil</a>
            </div>
            <div class="dp-summary-row">
                <div><strong>Ujian UTS:</strong> Durasi ${app.esc(exam.durasi)} Menit &bull; ${exam.antiTabSwitch ? 'Anti-Tab Switch Aktif' : 'Standar'}</div>
                <span class="dp-pill dp-pill-green">${app.esc(exam.readyStatus)}</span>
            </div>
            <div class="dp-summary-row">
                <div><strong>% Bobot Nilai:</strong> Tugas ${w.tugas}%, UTS ${w.uts}%, UAS ${w.uas}%, Keaktifan ${w.keaktifan}%</div>
            </div>
        `;
    }

    app.subscribe(renderDashboard);
    renderDashboard(app.getState(), app.getMetrics(), app.getSearch());
});
</script>
@endpush
