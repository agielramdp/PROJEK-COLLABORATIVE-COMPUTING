@extends('dosen-pengajar.layouts.app')

@section('title', 'Mata Kuliah & Mahasiswa')
@section('breadcrumb', 'Mata Kuliah & Mahasiswa')
@section('search_placeholder', 'Cari NIM, nama mahasiswa, atau materi perkuliahan...')

@section('content')
    <div class="dp-page-head">
        <div>
            <h1 class="dp-page-title">Kelola Mata Kuliah &amp; Daftar Mahasiswa</h1>
            <div class="dp-page-sub">Lihat daftar mahasiswa per kelas, ekspor data, dan isi Laporan Perkuliahan Harian (BAP) untuk audit mutu prodi</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" class="dp-btn dp-btn-brown" onclick="openSharedBapModal()">+ Catat BAP Pertemuan</button>
            <a href="/api/dosen-pengajar/export/mahasiswa?course=SI-5A" id="mk-export-btn" class="dp-btn dp-btn-outline">Ekspor Daftar Mhs (Excel)</a>
        </div>
    </div>

    <!-- FILTER BAR -->
    <div class="dp-filter-bar">
        <select class="dp-ctrl-select" id="mk-filter-course"></select>
        <select class="dp-ctrl-select" id="mk-filter-semester">
            <option value="Ganjil 2026/2027">Semester: Ganjil 2026/2027</option>
            <option value="Genap 2025/2026">Semester: Genap 2025/2026</option>
        </select>
        <select class="dp-ctrl-select" id="mk-filter-prodi">
            <option value="all">Program Studi: Semua Prodi</option>
            <option value="S1 Sistem Informasi">Program Studi: S1 Sistem Informasi</option>
            <option value="S1 Teknik Informatika">Program Studi: S1 Teknik Informatika</option>
        </select>
    </div>

    <!-- 3 KARTU RINGKASAN -->
    <div class="dp-summary-3">
        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                </svg>
                <span>Jumlah Mahasiswa Terdaftar</span>
            </div>
            <div class="dp-sum-val" id="mk-sum-enrolled">35 Mahasiswa</div>
            <div class="dp-sum-sub" id="mk-sum-enrolled-sub">Kelas SI-5A &bull; S1 Sistem Informasi</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <span style="font-weight:800;color:#7c4916;">%</span>
                <span>Kehadiran Rata-Rata</span>
            </div>
            <div class="dp-sum-val" id="mk-sum-att">94.2%</div>
            <div class="dp-sum-sub" id="mk-sum-att-sub">Hingga Pertemuan Ke-6</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                </svg>
                <span>BAP / Laporan Terisi</span>
            </div>
            <div class="dp-sum-val" id="mk-sum-bap">6 / 16 Pertemuan</div>
            <div class="dp-sum-sub">Sesuai standar audit mutu prodi</div>
        </div>
    </div>

    <!-- TABEL DAFTAR MAHASISWA -->
    <div class="dp-card">
        <div class="dp-card-head">
            <h2 class="dp-card-title" id="mk-table-title">Daftar Mahasiswa - Collaborative Computing (Kelas SI-5A)</h2>
        </div>
        <div class="dp-table-wrap">
            <table class="dp-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Prodi / Angkatan</th>
                        <th>Presensi</th>
                        <th>Status Keuangan</th>
                        <th>Nilai Sementara</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="mk-table-body"></tbody>
            </table>
        </div>
    </div>

    <!-- BOTTOM 2 PANELS -->
    <div class="dp-bottom-2">
        <div class="dp-panel-card">
            <div>
                <h2 class="dp-card-title">Catatan Laporan Perkuliahan Harian (BAP) - Audit Mutu Prodi</h2>
                <div style="font-size:12px;color:#64748b;margin-top:2px;margin-bottom:10px;" id="mk-bap-last">Terakhir diisi: Pertemuan ke-6 (15 Okt 2026)</div>
                <div id="mk-bap-list" style="display:flex;flex-direction:column;gap:8px;font-size:12.5px;"></div>
            </div>
            <div>
                <button type="button" class="dp-btn dp-btn-brown" onclick="openSharedBapModal()">+ Isi Laporan BAP Baru</button>
            </div>
        </div>

        <div class="dp-panel-card">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:10px;">Informasi &amp; Statistik Kelas</h2>
                <div id="mk-class-info" style="display:flex;flex-direction:column;gap:8px;font-size:12.5px;color:#334155;"></div>
            </div>
            <div>
                <a href="/api/dosen-pengajar/export/rps?course=SI-5A" id="mk-rps-btn" class="dp-btn dp-btn-outline">Unduh Silabus &amp; RPS</a>
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL MAHASISWA -->
    <div class="dp-modal-backdrop" id="dp-stu-detail-modal">
        <div class="dp-modal" style="max-width:520px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Detail Akademik Mahasiswa</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-stu-detail-modal')">&times;</button>
            </div>
            <div class="dp-modal-body" id="dp-stu-detail-body"></div>
            <div class="dp-modal-foot">
                <button type="button" class="dp-btn dp-btn-brown" onclick="closeDpModal('dp-stu-detail-modal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT NILAI CEPAT -->
    <div class="dp-modal-backdrop" id="dp-quick-grade-modal">
        <div class="dp-modal" style="max-width:460px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title" id="qg-title">Input / Edit Nilai Mahasiswa</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-quick-grade-modal')">&times;</button>
            </div>
            <form onsubmit="submitQuickGrade(event)">
                <div class="dp-modal-body">
                    <input type="hidden" id="qg-stu-id">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="dp-field">
                            <label class="dp-label">Keaktifan (0-100)</label>
                            <input type="number" class="dp-input" id="qg-keaktifan" min="0" max="100" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">Tugas (0-100)</label>
                            <input type="number" class="dp-input" id="qg-tugas" min="0" max="100" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">UTS (0-100)</label>
                            <input type="number" class="dp-input" id="qg-uts" min="0" max="100" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">UAS (0-100)</label>
                            <input type="number" class="dp-input" id="qg-uas" min="0" max="100" required>
                        </div>
                    </div>
                </div>
                <div class="dp-modal-foot">
                    <button type="button" class="dp-btn dp-btn-ghost" onclick="closeDpModal('dp-quick-grade-modal')">Batal</button>
                    <button type="submit" class="dp-btn dp-btn-brown">Simpan Nilai</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function openStudentDetailModal(stuId) {
    const app = window.DosenPengajarApp;
    const stu = app.getState().students.find((s) => s.id === Number(stuId));
    if (!stu) return;
    const course = app.getCourse(stu.courseId);
    const finalScore = app.calcFinalScore(stu.grades, course.weights);
    const grade = app.calcGrade(finalScore);
    const tot = stu.attendance.h + stu.attendance.s + stu.attendance.i + stu.attendance.a;

    document.getElementById('dp-stu-detail-body').innerHTML = `
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:12.5px;">
            <div><span style="color:#64748b;display:block;font-size:11px;">Nama Lengkap</span><strong>${app.esc(stu.nama)}</strong></div>
            <div><span style="color:#64748b;display:block;font-size:11px;">NIM / Angkatan</span><strong>${app.esc(stu.nim)} (${app.esc(stu.angkatan)})</strong></div>
            <div><span style="color:#64748b;display:block;font-size:11px;">Program Studi</span><strong>${app.esc(stu.prodi)}</strong></div>
            <div><span style="color:#64748b;display:block;font-size:11px;">Status Keuangan</span><strong>${app.esc(stu.keuangan)}</strong></div>
            <div><span style="color:#64748b;display:block;font-size:11px;">Rekap Presensi (H/S/I/A)</span><strong>${stu.attendance.h} / ${stu.attendance.s} / ${stu.attendance.i} / ${stu.attendance.a} (${Math.round((stu.attendance.h / Math.max(1, tot)) * 100)}%)</strong></div>
            <div><span style="color:#64748b;display:block;font-size:11px;">Nilai Sementara</span><strong>${grade} (${finalScore.toFixed(2)})</strong></div>
        </div>
        <div style="margin-top:12px;padding:10px 12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;font-size:12px;">
            <strong>Rincian Nilai:</strong> Keaktifan ${stu.grades.keaktifan} &bull; Tugas ${stu.grades.tugas} &bull; UTS ${stu.grades.uts} &bull; UAS ${stu.grades.uas}
        </div>
    `;
    openDpModal('dp-stu-detail-modal');
}

function openQuickGradeModal(stuId) {
    const app = window.DosenPengajarApp;
    const stu = app.getState().students.find((s) => s.id === Number(stuId));
    if (!stu) return;
    document.getElementById('qg-title').textContent = `Nilai Mahasiswa: ${stu.nama} (${stu.nim})`;
    document.getElementById('qg-stu-id').value = stu.id;
    document.getElementById('qg-keaktifan').value = stu.grades.keaktifan;
    document.getElementById('qg-tugas').value = stu.grades.tugas;
    document.getElementById('qg-uts').value = stu.grades.uts;
    document.getElementById('qg-uas').value = stu.grades.uas;
    openDpModal('dp-quick-grade-modal');
}

function submitQuickGrade(e) {
    e.preventDefault();
    window.DosenPengajarApp.updateStudentGrades(document.getElementById('qg-stu-id').value, {
        keaktifan: document.getElementById('qg-keaktifan').value,
        tugas: document.getElementById('qg-tugas').value,
        uts: document.getElementById('qg-uts').value,
        uas: document.getElementById('qg-uas').value,
    });
    closeDpModal('dp-quick-grade-modal');
}

document.addEventListener('DOMContentLoaded', () => {
    const app = window.DosenPengajarApp;
    if (!app) return;

    const courseSel = document.getElementById('mk-filter-course');
    const prodiSel = document.getElementById('mk-filter-prodi');

    courseSel.addEventListener('change', (e) => app.setActiveCourse(e.target.value));
    prodiSel.addEventListener('change', () => renderPage(app.getState(), app.getMetrics(), app.getSearch()));

    function renderPage(state, metrics, query) {
        const activeId = app.getActiveCourseId();
        courseSel.innerHTML = state.courses.map((c) => `
            <option value="${app.esc(c.id)}" ${c.id === activeId ? 'selected' : ''}>Pilih Mata Kuliah: ${app.esc(c.nama)} (${app.esc(c.id)})</option>
        `).join('');

        const stats = metrics.activeStats;
        const course = stats.course;

        document.getElementById('mk-export-btn').href = `/api/dosen-pengajar/export/mahasiswa?course=${encodeURIComponent(course.id)}`;
        document.getElementById('mk-rps-btn').href = `/api/dosen-pengajar/export/rps?course=${encodeURIComponent(course.id)}`;
        document.getElementById('mk-sum-enrolled').textContent = `${stats.enrolledTotal} Mahasiswa`;
        document.getElementById('mk-sum-enrolled-sub').textContent = `Kelas ${course.id} • ${course.prodi}`;
        document.getElementById('mk-sum-att').textContent = `${stats.attPct}%`;
        document.getElementById('mk-sum-att-sub').textContent = `Hingga Pertemuan Ke-${stats.bapFilled}`;
        document.getElementById('mk-sum-bap').textContent = `${stats.bapFilled} / ${stats.bapTotal} Pertemuan`;
        document.getElementById('mk-table-title').textContent = `Daftar Mahasiswa - ${course.nama} (Kelas ${course.id})`;

        const q = (query || '').toLowerCase();
        const prodiFilter = prodiSel.value;
        const students = app.getCourseStudents(course.id).filter((s) => {
            if (prodiFilter !== 'all' && s.prodi !== prodiFilter) return false;
            if (!q) return true;
            return s.nama.toLowerCase().includes(q) || s.nim.includes(q) || s.prodi.toLowerCase().includes(q);
        });

        const tbody = document.getElementById('mk-table-body');
        if (!students.length) {
            tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:#64748b;padding:22px;">Tidak ada data mahasiswa sesuai filter atau pencarian.</td></tr>';
        } else {
            tbody.innerHTML = students.map((s, idx) => {
                const tot = Math.max(1, s.attendance.h + s.attendance.s + s.attendance.i + s.attendance.a);
                const pct = Math.round((s.attendance.h / tot) * 100);
                const finPill = s.keuangan === 'Lunas'
                    ? 'dp-pill-green'
                    : s.keuangan === 'Tunggakan'
                        ? 'dp-pill-yellow'
                        : 'dp-pill-green';
                const finalScore = app.calcFinalScore(s.grades, course.weights);
                const grade = app.calcGrade(finalScore);
                return `
                    <tr>
                        <td>${idx + 1}</td>
                        <td>${app.esc(s.nim)}</td>
                        <td><strong>${app.esc(s.nama)}</strong></td>
                        <td>${app.esc(s.prodi)} (${app.esc(s.angkatan)})</td>
                        <td>${s.attendance.h} / ${tot} (${pct}%)</td>
                        <td><span class="dp-pill ${finPill}">${app.esc(s.keuangan)}</span></td>
                        <td><strong>${app.esc(grade)}</strong> (${finalScore.toFixed(1)})</td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="openStudentDetailModal(${s.id})">Detail Mhs</button>
                                <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="openQuickGradeModal(${s.id})">Nilai</button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // BAP List
        const baps = state.bapReports.filter((b) => b.courseId === course.id && (!q || b.materi.toLowerCase().includes(q)));
        const bapToShow = (baps.length ? baps : state.bapReports).slice(0, 3);
        const latest = bapToShow[0];
        document.getElementById('mk-bap-last').textContent = latest
            ? `Terakhir diisi: Pertemuan ke-${latest.pertemuan} (${latest.tanggal})`
            : 'Belum ada laporan BAP';
        document.getElementById('mk-bap-list').innerHTML = bapToShow.map((b) => `
            <div style="padding:7px 10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
                <div style="font-weight:700;color:#0f172a;">&bull; Pertemuan ${app.esc(b.pertemuan)} (${app.esc(b.tanggal)})</div>
                <div style="color:#475569;margin-top:2px;">${app.esc(b.materi)} &bull; Hadir: ${b.hadir} &bull; Status: <strong style="color:#16a34a;">${app.esc(b.status)}</strong></div>
            </div>
        `).join('');

        // Class info
        document.getElementById('mk-class-info').innerHTML = `
            <div><strong>Total SKS:</strong> ${course.sks} SKS &nbsp;|&nbsp; <strong>Kurikulum:</strong> ${app.esc(course.kurikulum)}</div>
            <div><strong>Ketua Kelas:</strong> ${app.esc(course.ketuaKelas)}</div>
            <div><strong>Kontak Grup:</strong> ${app.esc(course.kontakGrup)}</div>
            <div><strong>Ruang Terjadwal:</strong> ${app.esc(course.ruang)}</div>
        `;
    }

    app.subscribe(renderPage);
    renderPage(app.getState(), app.getMetrics(), app.getSearch());
});
</script>
@endpush
