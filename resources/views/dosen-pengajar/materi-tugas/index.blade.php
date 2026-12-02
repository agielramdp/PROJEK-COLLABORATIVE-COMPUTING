@extends('dosen-pengajar.layouts.app')

@section('title', 'Materi & Tugas')
@section('breadcrumb', 'Materi & Tugas')
@section('search_placeholder', 'Cari materi perkuliahan, tugas, atau NIM mahasiswa...')

@section('content')
    <div class="dp-page-head">
        <div>
            <h1 class="dp-page-title">Kelola Materi Perkuliahan &amp; Tugas Mahasiswa</h1>
            <div class="dp-page-sub">Unggah modul perkuliahan, publikasikan tugas per sesi, serta unduh dan nilai jawaban tugas mahasiswa</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" class="dp-btn dp-btn-brown" onclick="openUploadMaterialModal()">+ Unggah Materi Baru</button>
            <button type="button" class="dp-btn dp-btn-outline" onclick="openCreateTaskModal()">+ Buat Tugas Baru</button>
        </div>
    </div>

    <div class="dp-filter-bar">
        <select class="dp-ctrl-select" id="mt-filter-course"></select>
        <select class="dp-ctrl-select" id="mt-filter-sesi">
            <option value="Sesi 6">Tugas: Sesi 6 (Studi Kasus Git Workflow)</option>
            <option value="all">Semua Sesi Perkuliahan</option>
        </select>
    </div>

    <!-- 3 KARTU RINGKASAN -->
    <div class="dp-summary-3">
        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                </svg>
                <span>Materi Perkuliahan Terunggah</span>
            </div>
            <div class="dp-sum-val" id="mt-sum-mat">2 Modul Aktif</div>
            <div class="dp-sum-sub" id="mt-sum-mat-sub">Modul_06_Distributed_VCS.pdf</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                </svg>
                <span>Tugas Sesi Aktif</span>
            </div>
            <div class="dp-sum-val" id="mt-sum-task">Sesi 6 (Aktif)</div>
            <div class="dp-sum-sub" id="mt-sum-task-sub">Batas waktu: 16 Okt 2026, 23:59</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                <span>Jawaban Tugas Terkumpul</span>
            </div>
            <div class="dp-sum-val" id="mt-sum-subm">32 / 35 Mahasiswa</div>
            <div class="dp-sum-sub" id="mt-sum-subm-sub">Terhubung langsung ke komponen Tugas (25%)</div>
        </div>
    </div>

    <!-- TABEL JAWABAN TUGAS MAHASISWA -->
    <div class="dp-card">
        <div class="dp-card-head">
            <h2 class="dp-card-title" id="mt-table-title">Daftar Pengumpulan Jawaban Tugas - Collaborative Computing (SI-5A)</h2>
            <a href="/api/dosen-pengajar/export/tugas?course=SI-5A" id="mt-export-btn" class="dp-btn dp-btn-outline dp-btn-sm">Ekspor Nilai Tugas (.xlsx)</a>
        </div>
        <div class="dp-table-wrap">
            <table class="dp-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>File Jawaban</th>
                        <th>Waktu Unggah</th>
                        <th>Status</th>
                        <th>Nilai Tugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="mt-table-body"></tbody>
            </table>
        </div>
    </div>

    <!-- BOTTOM 2 PANELS -->
    <div class="dp-bottom-2">
        <div class="dp-panel-card">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:10px;">Daftar Materi &amp; Modul Kuliah Terunggah</h2>
                <div id="mt-materials-list" style="display:flex;flex-direction:column;gap:8px;font-size:12.5px;"></div>
            </div>
            <div>
                <button type="button" class="dp-btn dp-btn-brown" onclick="openUploadMaterialModal()">+ Tambah / Unggah Materi</button>
            </div>
        </div>

        <div class="dp-panel-card">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:10px;">Penugasan Aktif &amp; Unduh Jawaban Kolektif</h2>
                <div id="mt-assignments-list" style="display:flex;flex-direction:column;gap:8px;font-size:12.5px;margin-bottom:10px;"></div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="dp-btn dp-btn-outline" onclick="downloadAllTasksBundle()">Unduh Semua Jawaban (.ZIP)</button>
                <a href="/api/dosen-pengajar/export/tugas?course=SI-5A" id="mt-export-btn-2" class="dp-btn dp-btn-outline">Rekap Nilai Tugas (.xlsx)</a>
            </div>
        </div>
    </div>

    <!-- MODAL UNGGAH MATERI -->
    <div class="dp-modal-backdrop" id="dp-upload-material-modal">
        <div class="dp-modal" style="max-width:480px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Unggah Materi Perkuliahan Baru</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-upload-material-modal')">&times;</button>
            </div>
            <form onsubmit="submitMaterialForm(event)">
                <div class="dp-modal-body">
                    <div class="dp-field">
                        <label class="dp-label">Mata Kuliah</label>
                        <select class="dp-select" id="mat-course-id" required></select>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="dp-field">
                            <label class="dp-label">Pertemuan</label>
                            <input type="text" class="dp-input" id="mat-pertemuan" value="Pertemuan 7" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">Tipe Dokumen</label>
                            <select class="dp-select" id="mat-tipe">
                                <option value="PDF Slide">PDF Slide</option>
                                <option value="Modul Lab">Modul Lab</option>
                                <option value="Video / Link">Video / Link</option>
                            </select>
                        </div>
                    </div>
                    <div class="dp-field">
                        <label class="dp-label">Judul Materi</label>
                        <input type="text" class="dp-input" id="mat-judul" placeholder="Contoh: Arsitektur WebSocket & Real-Time Sync" required>
                    </div>
                    <div class="dp-field" style="margin-bottom:0;">
                        <label class="dp-label">Pilih File Materi (PDF / PPTX)</label>
                        <input type="file" class="dp-input" id="mat-file" accept=".pdf,.ppt,.pptx,.zip">
                    </div>
                </div>
                <div class="dp-modal-foot">
                    <button type="button" class="dp-btn dp-btn-ghost" onclick="closeDpModal('dp-upload-material-modal')">Batal</button>
                    <button type="submit" class="dp-btn dp-btn-brown">Publikasikan Materi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL BUAT TUGAS -->
    <div class="dp-modal-backdrop" id="dp-create-task-modal">
        <div class="dp-modal" style="max-width:480px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Buat Penugasan Baru</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-create-task-modal')">&times;</button>
            </div>
            <form onsubmit="submitTaskForm(event)">
                <div class="dp-modal-body">
                    <div class="dp-field">
                        <label class="dp-label">Mata Kuliah</label>
                        <select class="dp-select" id="tsk-course-id" required></select>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="dp-field">
                            <label class="dp-label">Sesi</label>
                            <input type="text" class="dp-input" id="tsk-sesi" value="Sesi 7" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">Batas Waktu</label>
                            <input type="text" class="dp-input" id="tsk-deadline" value="23 Okt 2026, 23:59" required>
                        </div>
                    </div>
                    <div class="dp-field" style="margin-bottom:0;">
                        <label class="dp-label">Judul &amp; Instruksi Tugas</label>
                        <input type="text" class="dp-input" id="tsk-judul" placeholder="Contoh: Implementasi CRDT Sederhana" required>
                    </div>
                </div>
                <div class="dp-modal-foot">
                    <button type="button" class="dp-btn dp-btn-ghost" onclick="closeDpModal('dp-create-task-modal')">Batal</button>
                    <button type="submit" class="dp-btn dp-btn-brown">Terbitkan Tugas</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function openUploadMaterialModal() {
    const app = window.DosenPengajarApp;
    const active = app.getActiveCourseId();
    document.getElementById('mat-course-id').innerHTML = app.getState().courses.map((c) => `
        <option value="${app.esc(c.id)}" ${c.id === active ? 'selected' : ''}>${app.esc(c.nama)} (${app.esc(c.id)})</option>
    `).join('');
    document.getElementById('mat-judul').value = '';
    openDpModal('dp-upload-material-modal');
}

function submitMaterialForm(e) {
    e.preventDefault();
    const fileInput = document.getElementById('mat-file');
    const picked = fileInput.files && fileInput.files[0];
    const judul = document.getElementById('mat-judul').value.trim();
    window.DosenPengajarApp.addMaterial({
        courseId: document.getElementById('mat-course-id').value,
        pertemuan: document.getElementById('mat-pertemuan').value.trim(),
        tipe: document.getElementById('mat-tipe').value,
        judul,
        file: picked ? picked.name : judul.replace(/\s+/g, '_') + '.pdf',
        ukuran: picked ? Math.max(0.2, picked.size / (1024 * 1024)).toFixed(1) + ' MB' : '1.9 MB',
    });
    closeDpModal('dp-upload-material-modal');
}

function openCreateTaskModal() {
    const app = window.DosenPengajarApp;
    const active = app.getActiveCourseId();
    document.getElementById('tsk-course-id').innerHTML = app.getState().courses.map((c) => `
        <option value="${app.esc(c.id)}" ${c.id === active ? 'selected' : ''}>${app.esc(c.nama)} (${app.esc(c.id)})</option>
    `).join('');
    document.getElementById('tsk-judul').value = '';
    openDpModal('dp-create-task-modal');
}

function submitTaskForm(e) {
    e.preventDefault();
    window.DosenPengajarApp.addAssignment({
        courseId: document.getElementById('tsk-course-id').value,
        sesi: document.getElementById('tsk-sesi').value.trim(),
        deadline: document.getElementById('tsk-deadline').value.trim(),
        judul: document.getElementById('tsk-judul').value.trim(),
    });
    closeDpModal('dp-create-task-modal');
}

function editTaskScorePrompt(stuId) {
    const app = window.DosenPengajarApp;
    const stu = app.getState().students.find((s) => s.id === Number(stuId));
    if (!stu) return;
    const val = prompt(`Masukkan Nilai Tugas untuk ${stu.nama} (${stu.nim}) [0-100]:`, stu.grades.tugas);
    if (val !== null && val.trim() !== '') {
        app.updateStudentGrades(stu.id, { tugas: Number(val) });
    }
}

function downloadAllTasksBundle() {
    const app = window.DosenPengajarApp;
    const course = app.getCourse();
    app.toast('Mengunduh Paket Jawaban (.ZIP)', `Mengompresi ${course.baselineTaskDone} berkas jawaban tugas ${course.id}...`, 'info');
    window.location.href = `/api/dosen-pengajar/export/tugas?course=${encodeURIComponent(course.id)}`;
}

document.addEventListener('DOMContentLoaded', () => {
    const app = window.DosenPengajarApp;
    if (!app) return;

    const courseSel = document.getElementById('mt-filter-course');
    courseSel.addEventListener('change', (e) => app.setActiveCourse(e.target.value));

    function renderPage(state, metrics, query) {
        const activeId = app.getActiveCourseId();
        courseSel.innerHTML = state.courses.map((c) => `
            <option value="${app.esc(c.id)}" ${c.id === activeId ? 'selected' : ''}>Mata Kuliah: ${app.esc(c.nama)} (${app.esc(c.id)})</option>
        `).join('');

        const course = app.getCourse(activeId);
        const mats = state.materials.filter((m) => m.courseId === course.id);
        const tasks = state.assignments.filter((t) => t.courseId === course.id);
        const activeTask = tasks[0] || state.assignments[0];

        document.getElementById('mt-export-btn').href = `/api/dosen-pengajar/export/tugas?course=${encodeURIComponent(course.id)}`;
        document.getElementById('mt-export-btn-2').href = `/api/dosen-pengajar/export/tugas?course=${encodeURIComponent(course.id)}`;
        document.getElementById('mt-sum-mat').textContent = `${mats.length} Modul Aktif`;
        document.getElementById('mt-sum-mat-sub').textContent = mats[0] ? mats[0].file : 'Belum ada materi';
        document.getElementById('mt-sum-task').textContent = `${activeTask.sesi} (${activeTask.status})`;
        document.getElementById('mt-sum-task-sub').textContent = `Batas waktu: ${activeTask.deadline}`;
        document.getElementById('mt-sum-subm').textContent = `${activeTask.submitted} / ${activeTask.total} Mahasiswa`;
        document.getElementById('mt-sum-subm-sub').textContent = `Bobot Tugas saat ini: ${course.weights.tugas}%`;
        document.getElementById('mt-table-title').textContent = `Daftar Pengumpulan Jawaban Tugas - ${course.nama} (${course.id})`;

        const q = (query || '').toLowerCase();
        const students = app.getCourseStudents(course.id).filter((s) => !q ||
            s.nama.toLowerCase().includes(q) || s.nim.includes(q) || s.taskFile.toLowerCase().includes(q));

        const tbody = document.getElementById('mt-table-body');
        if (!students.length) {
            tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:#64748b;padding:22px;">Tidak ada data mahasiswa sesuai pencarian.</td></tr>';
        } else {
            tbody.innerHTML = students.map((s, idx) => `
                <tr>
                    <td>${idx + 1}</td>
                    <td>${app.esc(s.nim)}</td>
                    <td><strong>${app.esc(s.nama)}</strong></td>
                    <td><span style="color:#1e293b;font-weight:600;">&#128196; ${app.esc(s.taskFile)}</span></td>
                    <td>${app.esc(s.taskSubmittedAt)}</td>
                    <td><span class="dp-pill ${s.taskStatus === 'Dinilai' ? 'dp-pill-green' : 'dp-pill-yellow'}">${app.esc(s.taskStatus)}</span></td>
                    <td><strong>${s.grades.tugas} / 100</strong></td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="window.DosenPengajarApp.toast('Mengunduh Berkas', '${app.esc(s.taskFile)} berhasil diunduh.', 'info')">Unduh</button>
                            <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="editTaskScorePrompt(${s.id})">Nilai</button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        const matList = document.getElementById('mt-materials-list');
        matList.innerHTML = (mats.length ? mats : state.materials).map((m) => `
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:9px 11px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
                <div>
                    <div style="font-weight:700;color:#0f172a;">${app.esc(m.judul)}</div>
                    <div style="font-size:11.5px;color:#64748b;">${app.esc(m.pertemuan)} &bull; ${app.esc(m.file)} (${app.esc(m.ukuran)}) &bull; ${m.unduhan} unduhan</div>
                </div>
                <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="window.DosenPengajarApp.toast('Unduh Materi', '${app.esc(m.file)} dibuka.', 'info')">Unduh</button>
            </div>
        `).join('');

        const tskList = document.getElementById('mt-assignments-list');
        tskList.innerHTML = (tasks.length ? tasks : state.assignments).map((t) => `
            <div style="padding:9px 11px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
                <div style="display:flex;justify-content:space-between;gap:8px;">
                    <strong style="color:#0f172a;">${app.esc(t.sesi)} &mdash; ${app.esc(t.judul)}</strong>
                    <span class="dp-pill dp-pill-green">${app.esc(t.status)}</span>
                </div>
                <div style="font-size:11.5px;color:#64748b;margin-top:3px;">Deadline: ${app.esc(t.deadline)} &bull; Terkumpul: <strong>${t.submitted}/${t.total}</strong></div>
            </div>
        `).join('');
    }

    app.subscribe(renderPage);
    renderPage(app.getState(), app.getMetrics(), app.getSearch());
});
</script>
@endpush
