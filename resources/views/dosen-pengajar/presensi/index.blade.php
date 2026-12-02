@extends('dosen-pengajar.layouts.app')

@section('title', 'Presensi & Izin Sakit')
@section('breadcrumb', 'Presensi & Izin Sakit')
@section('search_placeholder', 'Cari NIM, nama mahasiswa, atau status presensi...')

@section('content')
    <div class="dp-page-head">
        <div>
            <h1 class="dp-page-title">Presensi &amp; Pengajuan Izin/ Sakit Mahasiswa</h1>
            <div class="dp-page-sub">Lakukan presensi kelas, pantau performa absensi mahasiswa, dan verifikasi dokumen surat keterangan izin atau sakit</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" class="dp-btn dp-btn-brown" onclick="savePresensiToday()">&#10003; Simpan Presensi Hari ini</button>
            <a href="/api/dosen-pengajar/export/presensi?course=SI-5A" id="pre-export-btn" class="dp-btn dp-btn-outline">Unduh Laporan Absensi (.xlsx)</a>
        </div>
    </div>

    <div class="dp-filter-bar">
        <select class="dp-ctrl-select" id="pre-filter-course"></select>
        <select class="dp-ctrl-select" id="pre-filter-pertemuan">
            <option value="Pertemuan 6 (15 Okt 2026)">Pertemuan: Pertemuan 6 (15 Okt 2026)</option>
            <option value="Pertemuan 5 (08 Okt 2026)">Pertemuan: Pertemuan 5 (08 Okt 2026)</option>
            <option value="Pertemuan 4 (01 Okt 2026)">Pertemuan: Pertemuan 4 (01 Okt 2026)</option>
        </select>
    </div>

    <!-- 3 KARTU RINGKASAN -->
    <div class="dp-summary-3">
        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <span>Tingkat Kehadiran Kelas</span>
            </div>
            <div class="dp-sum-val" id="pre-sum-att">94.2%</div>
            <div class="dp-sum-sub" id="pre-sum-att-sub">Rata-rata kehadiran Semester Ganjil</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#b45309" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span>Pengajuan Izin/Sakit Pending</span>
            </div>
            <div class="dp-sum-val" id="pre-sum-pending">4 Pengajuan</div>
            <div class="dp-sum-sub">Perlu verifikasi bukti pendukung</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                </svg>
                <span id="pre-sum-hadir-lbl">Hadir Pertemuan 6</span>
            </div>
            <div class="dp-sum-val" id="pre-sum-hadir">32 / 35 Mahasiswa</div>
            <div class="dp-sum-sub" id="pre-sum-hadir-sub">2 Sakit, 1 Izin terdaftar</div>
        </div>
    </div>

    <!-- TABEL PRESENSI MAHASISWA -->
    <div class="dp-card">
        <div class="dp-card-head">
            <h2 class="dp-card-title" id="pre-table-title">Presensi Mahasiswa - Pertemuan 6 (15 Okt 2026)</h2>
        </div>
        <div class="dp-table-wrap">
            <table class="dp-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Prodi</th>
                        <th>Kehadiran (H / S / I / A)</th>
                        <th>Status Hari Ini</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="pre-table-body"></tbody>
            </table>
        </div>
    </div>

    <!-- BOTTOM 2 PANELS -->
    <div class="dp-bottom-2">
        <div class="dp-panel-card">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:10px;">Persetujuan Keterangan Tidak Hadir (Izin / Sakit)</h2>
                <div id="pre-leave-list" style="display:flex;flex-direction:column;gap:9px;"></div>
            </div>
            <div style="font-size:11.5px;color:#64748b;border-top:1px solid #f1f5f9;padding-top:8px;">
                Dosen menentukan status pengajuan berdasarkan kelayakan bukti pendukung
            </div>
        </div>

        <div class="dp-panel-card">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:10px;">Statistik Performa Absensi Kelas (Audit Mutu)</h2>
                <div id="pre-audit-stats" style="display:flex;flex-direction:column;gap:7px;font-size:12.5px;color:#334155;"></div>
            </div>
            <div>
                <button type="button" class="dp-btn dp-btn-outline" onclick="openSemesterRecapModal()">Lihat Rekap Absensi Semester</button>
            </div>
        </div>
    </div>

    <!-- MODAL REKAP ABSENSI SEMESTER -->
    <div class="dp-modal-backdrop" id="dp-rekap-absensi-modal">
        <div class="dp-modal" style="max-width:680px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Rekapitulasi Absensi Semester</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-rekap-absensi-modal')">&times;</button>
            </div>
            <div class="dp-modal-body" id="dp-rekap-absensi-body"></div>
            <div class="dp-modal-foot">
                <button type="button" class="dp-btn dp-btn-outline" onclick="printPresensiRecap()">Cetak / PDF</button>
                <button type="button" class="dp-btn dp-btn-brown" onclick="closeDpModal('dp-rekap-absensi-modal')">Tutup</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function savePresensiToday() {
    const app = window.DosenPengajarApp;
    const courseId = app.getActiveCourseId();
    const pertemuan = document.getElementById('pre-filter-pertemuan').value;
    app.saveAttendanceSession(courseId, pertemuan);
}

function openSemesterRecapModal() {
    const app = window.DosenPengajarApp;
    const course = app.getCourse();
    const students = app.getCourseStudents(course.id);

    document.getElementById('dp-rekap-absensi-body').innerHTML = `
        <div style="margin-bottom:10px;font-size:12.5px;color:#475569;">
            <strong>${app.esc(course.nama)} (${app.esc(course.id)})</strong> &bull; Total Pertemuan: ${course.bapFilled} / ${course.bapTotal}
        </div>
        <div class="dp-table-wrap">
            <table class="dp-table">
                <thead><tr><th>NIM</th><th>Nama</th><th>Hadir</th><th>Sakit</th><th>Izin</th><th>Alpa</th><th>Persentase</th></tr></thead>
                <tbody>
                    ${students.map((s) => {
                        const tot = Math.max(1, s.attendance.h + s.attendance.s + s.attendance.i + s.attendance.a);
                        const pct = Math.round((s.attendance.h / tot) * 100);
                        return `<tr>
                            <td>${app.esc(s.nim)}</td>
                            <td><strong>${app.esc(s.nama)}</strong></td>
                            <td>${s.attendance.h}</td><td>${s.attendance.s}</td><td>${s.attendance.i}</td><td>${s.attendance.a}</td>
                            <td><span class="dp-pill ${pct < 75 ? 'dp-pill-red' : 'dp-pill-green'}">${pct}%</span></td>
                        </tr>`;
                    }).join('')}
                </tbody>
            </table>
        </div>
    `;
    openDpModal('dp-rekap-absensi-modal');
}

function printPresensiRecap() {
    const app = window.DosenPengajarApp;
    const course = app.getCourse();
    const rows = app.getCourseStudents(course.id).map((s, idx) => {
        const tot = Math.max(1, s.attendance.h + s.attendance.s + s.attendance.i + s.attendance.a);
        const pct = Math.round((s.attendance.h / tot) * 100);
        return [idx + 1, s.nim, s.nama, s.attendance.h, s.attendance.s, s.attendance.i, s.attendance.a, `${pct}%`, s.todayStatus];
    });
    app.openPrintReport(`Rekap Absensi Semester - ${course.nama} (${course.id})`, ['No', 'NIM', 'Nama Mahasiswa', 'H', 'S', 'I', 'A', 'Persentase', 'Status Terakhir'], rows);
}

document.addEventListener('DOMContentLoaded', () => {
    const app = window.DosenPengajarApp;
    if (!app) return;

    const courseSel = document.getElementById('pre-filter-course');
    const pertSel = document.getElementById('pre-filter-pertemuan');
    courseSel.addEventListener('change', (e) => app.setActiveCourse(e.target.value));
    pertSel.addEventListener('change', () => renderPage(app.getState(), app.getMetrics(), app.getSearch()));

    function renderPage(state, metrics, query) {
        const activeId = app.getActiveCourseId();
        courseSel.innerHTML = state.courses.map((c) => `
            <option value="${app.esc(c.id)}" ${c.id === activeId ? 'selected' : ''}>Mata Kuliah: ${app.esc(c.nama)} (${app.esc(c.id)})</option>
        `).join('');

        const stats = metrics.activeStats;
        const course = stats.course;
        const pertLabel = pertSel.value;

        document.getElementById('pre-export-btn').href = `/api/dosen-pengajar/export/presensi?course=${encodeURIComponent(course.id)}`;
        document.getElementById('pre-sum-att').textContent = `${stats.attPct}%`;
        document.getElementById('pre-sum-att-sub').textContent = `Rata-rata kehadiran Semester ${state.semester.split(' ')[0]}`;
        document.getElementById('pre-sum-pending').textContent = `${metrics.pendingLeaves} Pengajuan`;
        document.getElementById('pre-sum-hadir').textContent = `${stats.presentCount} / ${stats.enrolledTotal} Mahasiswa`;
        document.getElementById('pre-sum-hadir-sub').textContent = `${stats.sickCount} Sakit, ${stats.permitCount} Izin terdaftar`;
        document.getElementById('pre-table-title').textContent = `Presensi Mahasiswa - ${pertLabel}`;

        const q = (query || '').toLowerCase();
        const students = app.getCourseStudents(course.id).filter((s) => !q ||
            s.nama.toLowerCase().includes(q) ||
            s.nim.includes(q) ||
            s.todayStatus.toLowerCase().includes(q) ||
            s.todayNote.toLowerCase().includes(q));

        const tbody = document.getElementById('pre-table-body');
        if (!students.length) {
            tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:#64748b;padding:22px;">Tidak ada data mahasiswa sesuai pencarian.</td></tr>';
        } else {
            tbody.innerHTML = students.map((s, idx) => {
                const pill = s.todayStatus === 'Hadir'
                    ? 'dp-pill-green'
                    : s.todayStatus === 'Izin'
                        ? 'dp-pill-blue'
                        : s.todayStatus === 'Sakit'
                            ? 'dp-pill-yellow'
                            : 'dp-pill-red';
                return `
                    <tr>
                        <td>${idx + 1}</td>
                        <td>${app.esc(s.nim)}</td>
                        <td><strong>${app.esc(s.nama)}</strong></td>
                        <td>${app.esc(s.prodi)}</td>
                        <td>${s.attendance.h} / ${s.attendance.s} / ${s.attendance.i} / ${s.attendance.a}</td>
                        <td><span class="dp-pill ${pill}">${app.esc(s.todayStatus)}</span></td>
                        <td>${app.esc(s.todayNote)}</td>
                        <td>
                            <select class="dp-ctrl-select" style="height:29px;font-size:11.5px;padding:0 8px;" onchange="window.DosenPengajarApp.updateStudentAttendance(${s.id}, this.value)">
                                <option value="Hadir" ${s.todayStatus === 'Hadir' ? 'selected' : ''}>Ubah: Hadir</option>
                                <option value="Izin" ${s.todayStatus === 'Izin' ? 'selected' : ''}>Ubah: Izin</option>
                                <option value="Sakit" ${s.todayStatus === 'Sakit' ? 'selected' : ''}>Ubah: Sakit</option>
                                <option value="Alpa" ${s.todayStatus === 'Alpa' ? 'selected' : ''}>Ubah: Alpa</option>
                            </select>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Leave approval panel
        const leaveEl = document.getElementById('pre-leave-list');
        const leaves = state.leaveRequests;
        leaveEl.innerHTML = leaves.map((l) => `
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:8px 10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;flex-wrap:wrap;">
                <div>
                    <div style="font-size:12.5px;font-weight:700;color:#0f172a;">&bull; ${app.esc(l.nama)} (${app.esc(l.nim)}) - ${app.esc(l.jenis)}</div>
                    <div style="font-size:11.5px;color:#64748b;margin-top:2px;">
                        &#128196; ${app.esc(l.file)}
                        <button type="button" onclick="openLeaveProofModal('${l.id}')" style="border:none;background:none;color:#7c4916;font-weight:700;cursor:pointer;text-decoration:underline;font-size:11.5px;padding:0 4px;">(Unduh / Lihat)</button>
                    </div>
                </div>
                <div style="display:flex;gap:6px;align-items:center;">
                    ${l.status === 'pending' ? `
                        <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="window.DosenPengajarApp.processLeaveRequest('${l.id}', 'approved')">Setujui ${app.esc(l.jenis)}</button>
                        <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="window.DosenPengajarApp.processLeaveRequest('${l.id}', 'rejected')">Tolak</button>
                    ` : `
                        <span class="dp-pill ${l.status === 'approved' ? 'dp-pill-green' : 'dp-pill-red'}">${l.status === 'approved' ? 'Disetujui' : 'Ditolak'}</span>
                    `}
                </div>
            </div>
        `).join('');

        // Audit stats
        const lowAtt = app.getCourseStudents(course.id).filter((s) => {
            const tot = Math.max(1, s.attendance.h + s.attendance.s + s.attendance.i + s.attendance.a);
            return (s.attendance.h / tot) * 100 < 75;
        });
        document.getElementById('pre-audit-stats').innerHTML = `
            <div>&bull; <strong>Total Pertemuan Terlaksana:</strong> ${course.bapFilled} / ${course.bapTotal}</div>
            <div>&bull; <strong>Rata-rata Kehadiran:</strong> ${stats.attPct}% &nbsp;|&nbsp; Sakit: 2.4% &nbsp;|&nbsp; Izin: 1.8% &nbsp;|&nbsp; Alpa: 1.6%</div>
            <div>&bull; <strong>Mahasiswa dengan Kehadiran &lt; 75%:</strong> ${lowAtt.length} Mahasiswa ${lowAtt.length ? '(' + lowAtt.map((x) => `${x.nama} - ${Math.round((x.attendance.h / Math.max(1, x.attendance.h + x.attendance.s + x.attendance.i + x.attendance.a)) * 100)}%`).join(', ') + ')' : ''}</div>
        `;
    }

    app.subscribe(renderPage);
    renderPage(app.getState(), app.getMetrics(), app.getSearch());
});
</script>
@endpush
