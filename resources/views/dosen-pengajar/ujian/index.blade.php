@extends('dosen-pengajar.layouts.app')

@section('title', 'Ujian & Evaluasi')
@section('breadcrumb', 'Ujian & Evaluasi')
@section('search_placeholder', 'Cari ujian, soal, NIM mahasiswa...')

@section('content')
    <div class="dp-page-head">
        <div>
            <h1 class="dp-page-title">Kelola Ujian &amp; Evaluasi Mahasiswa</h1>
            <div class="dp-page-sub">Upload materi &amp; soal ujian, atur durasi, jadwal, persyaratan ujian, serta pantau dan unduh jawaban ujian mahasiswa</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" class="dp-btn dp-btn-brown" onclick="openUploadExamModal()">+ Unggah Soal Ujian Baru</button>
            <button type="button" class="dp-btn dp-btn-outline" onclick="document.getElementById('uji-rules-panel').scrollIntoView({behavior:'smooth'});">Pengaturan Aturan Ujian</button>
        </div>
    </div>

    <div class="dp-filter-bar">
        <select class="dp-ctrl-select" id="uji-filter-course"></select>
        <select class="dp-ctrl-select" id="uji-filter-jenis">
            <option value="UTS - Ganjil 2026/2027">Jenis Ujian: UTS - Ganjil 2026/2027</option>
            <option value="UAS - Ganjil 2026/2027">Jenis Ujian: UAS - Ganjil 2026/2027</option>
        </select>
    </div>

    <!-- 3 KARTU RINGKASAN -->
    <div class="dp-summary-3">
        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                </svg>
                <span>Soal Ujian Terunggah</span>
            </div>
            <div class="dp-sum-val" id="uji-sum-status">UTS Terbit (1 File)</div>
            <div class="dp-sum-sub" id="uji-sum-file">Soal_UTS_Collab_Comp.pdf terverifikasi</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                </svg>
                <span>Durasi &amp; Sesi Aktif</span>
            </div>
            <div class="dp-sum-val" id="uji-sum-durasi">90 Menit</div>
            <div class="dp-sum-sub" id="uji-sum-jadwal">Jadwal: Kamis, 22 Okt 2026, 08:00 - 09:30</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                <span>Jawaban Ujian Terkumpul</span>
            </div>
            <div class="dp-sum-val" id="uji-sum-collected">34 / 35 Mahasiswa</div>
            <div class="dp-sum-sub" id="uji-sum-pct">97.1% mahasiswa telah selesai ujian</div>
        </div>
    </div>

    <!-- TABEL DAFTAR JAWABAN UJIAN -->
    <div class="dp-card">
        <div class="dp-card-head">
            <h2 class="dp-card-title" id="uji-table-title">Daftar Jawaban &amp; Hasil Ujian Mahasiswa - UTS Collaborative Computing (SI-5A)</h2>
        </div>
        <div class="dp-table-wrap">
            <table class="dp-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Waktu Kumpul</th>
                        <th>File Jawaban</th>
                        <th>Status Sesi</th>
                        <th id="uji-col-score">Nilai UTS</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="uji-table-body"></tbody>
            </table>
        </div>
    </div>

    <!-- BOTTOM 2 PANELS -->
    <div class="dp-bottom-2">
        <div class="dp-panel-card" id="uji-rules-panel">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:6px;">Pengaturan Sesi &amp; Persyaratan Ujian (Exam Proctoring)</h2>
                <div style="display:flex;gap:12px;margin-bottom:10px;flex-wrap:wrap;font-size:12px;color:#475569;">
                    <label style="display:inline-flex;align-items:center;gap:6px;">
                        <strong>Durasi (Menit):</strong>
                        <input type="number" id="rule-durasi" class="dp-ctrl-input" style="width:72px;height:28px;" min="15" max="240" value="90">
                    </label>
                    <label style="display:inline-flex;align-items:center;gap:6px;">
                        <strong>Toleransi Terlambat (Menit):</strong>
                        <input type="number" id="rule-toleransi" class="dp-ctrl-input" style="width:72px;height:28px;" min="0" max="60" value="15">
                    </label>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px;font-size:12.5px;color:#1e293b;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" id="rule-antitab">
                        <span>Aktifkan Deteksi Anti-Tab Switching (Maksimal 3x pelanggaran)</span>
                    </label>
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" id="rule-camera">
                        <span>Wajibkan Kamera Pengawas (Proctoring Kamera Aktif)</span>
                    </label>
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" id="rule-labip">
                        <span>Batasi IP Address Ruang Lab C (Hanya komputer kampus)</span>
                    </label>
                </div>
            </div>
            <div>
                <button type="button" class="dp-btn dp-btn-brown" onclick="saveExamRules()">Simpan Aturan &amp; Kunci Sesi Ujian</button>
            </div>
        </div>

        <div class="dp-panel-card">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:10px;">Upload Soal Ujian &amp; Unduh Hasil Kolektif</h2>
                <div style="padding:10px 12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;font-size:12.5px;margin-bottom:12px;">
                    <strong>Upload Soal Ujian (PDF):</strong>
                    <span id="uji-panel-filename">Soal_UTS_Collab_Comp_2026.pdf</span> &ndash;
                    <strong style="color:#16a34a;" id="uji-panel-terbit">Terbit</strong>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <button type="button" class="dp-btn dp-btn-outline" style="justify-content:flex-start;" onclick="downloadExamBundleZip()">
                        &#8681; Unduh Semua Jawaban Mahasiswa (.ZIP)
                    </button>
                    <a href="/api/dosen-pengajar/export/ujian?course=SI-5A" id="uji-export-btn" class="dp-btn dp-btn-outline" style="justify-content:flex-start;">
                        &#8681; Ekspor Rekap Nilai UTS (.xlsx)
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL UNGGAH SOAL UJIAN -->
    <div class="dp-modal-backdrop" id="dp-upload-exam-modal">
        <div class="dp-modal" style="max-width:480px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Unggah Soal Ujian Baru</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-upload-exam-modal')">&times;</button>
            </div>
            <form onsubmit="submitUploadExam(event)">
                <div class="dp-modal-body">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="dp-field">
                            <label class="dp-label">Mata Kuliah</label>
                            <select class="dp-select" id="exm-course-id" required></select>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">Jenis Ujian</label>
                            <select class="dp-select" id="exm-jenis">
                                <option value="UTS - Ganjil 2026/2027">UTS - Ganjil 2026/2027</option>
                                <option value="UAS - Ganjil 2026/2027">UAS - Ganjil 2026/2027</option>
                            </select>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:2fr 1fr;gap:10px;">
                        <div class="dp-field">
                            <label class="dp-label">Jadwal Pelaksanaan</label>
                            <input type="text" class="dp-input" id="exm-jadwal" value="Kamis, 22 Okt 2026, 08:00 - 09:30" required>
                        </div>
                        <div class="dp-field">
                            <label class="dp-label">Durasi (Menit)</label>
                            <input type="number" class="dp-input" id="exm-durasi" value="90" min="15" max="240" required>
                        </div>
                    </div>
                    <div class="dp-field" style="margin-bottom:0;">
                        <label class="dp-label">Berkas Soal Ujian (PDF)</label>
                        <input type="file" class="dp-input" id="exm-file" accept=".pdf,.doc,.docx">
                    </div>
                </div>
                <div class="dp-modal-foot">
                    <button type="button" class="dp-btn dp-btn-ghost" onclick="closeDpModal('dp-upload-exam-modal')">Batal</button>
                    <button type="submit" class="dp-btn dp-btn-brown">Terbitkan Soal Ujian</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL LIHAT JAWABAN -->
    <div class="dp-modal-backdrop" id="dp-exam-answer-modal">
        <div class="dp-modal" style="max-width:540px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Pratinjau Jawaban Ujian Mahasiswa</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-exam-answer-modal')">&times;</button>
            </div>
            <div class="dp-modal-body" id="dp-exam-answer-body"></div>
            <div class="dp-modal-foot" id="dp-exam-answer-foot"></div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let currentExamId = 'EXM-UTS-SI5A';

function openUploadExamModal() {
    const app = window.DosenPengajarApp;
    const activeId = app.getActiveCourseId();
    document.getElementById('exm-course-id').innerHTML = app.getState().courses.map((c) => `
        <option value="${app.esc(c.id)}" ${c.id === activeId ? 'selected' : ''}>${app.esc(c.nama)} (${app.esc(c.id)})</option>
    `).join('');
    document.getElementById('exm-jenis').value = document.getElementById('uji-filter-jenis').value;
    openDpModal('dp-upload-exam-modal');
}

function submitUploadExam(e) {
    e.preventDefault();
    const courseId = document.getElementById('exm-course-id').value;
    const jenis = document.getElementById('exm-jenis').value;
    const fileInput = document.getElementById('exm-file');
    const picked = fileInput.files && fileInput.files[0];
    const tag = jenis.startsWith('UAS') ? 'UAS' : 'UTS';
    window.DosenPengajarApp.uploadExamFile({
        courseId,
        jenis,
        jadwal: document.getElementById('exm-jadwal').value.trim(),
        durasi: document.getElementById('exm-durasi').value,
        fileName: picked ? picked.name : `Soal_${tag}_${courseId}_2026.pdf`,
    });
    closeDpModal('dp-upload-exam-modal');
}

function saveExamRules() {
    window.DosenPengajarApp.updateExamRules(currentExamId, {
        durasi: Number(document.getElementById('rule-durasi').value || 90),
        toleransi: Number(document.getElementById('rule-toleransi').value || 15),
        antiTabSwitch: document.getElementById('rule-antitab').checked,
        requireCamera: document.getElementById('rule-camera').checked,
        restrictLabIp: document.getElementById('rule-labip').checked,
        sessionLocked: true,
        readyStatus: 'Siap',
    });
}

function editExamScore(stuId) {
    const app = window.DosenPengajarApp;
    const stu = app.getState().students.find((s) => s.id === Number(stuId));
    if (!stu) return;
    const isUas = document.getElementById('uji-filter-jenis').value.startsWith('UAS');
    const key = isUas ? 'uas' : 'uts';
    const label = isUas ? 'UAS' : 'UTS';
    const val = prompt(`Masukkan Nilai ${label} untuk ${stu.nama} (${stu.nim}) [0-100]:`, stu.grades[key]);
    if (val !== null && val.trim() !== '') {
        app.updateStudentGrades(stu.id, { [key]: Number(val) });
    }
}

function openExamAnswerModal(stuId) {
    const app = window.DosenPengajarApp;
    const stu = app.getState().students.find((s) => s.id === Number(stuId));
    if (!stu) return;
    const isUas = document.getElementById('uji-filter-jenis').value.startsWith('UAS');
    const score = isUas ? stu.grades.uas : stu.grades.uts;

    document.getElementById('dp-exam-answer-body').innerHTML = `
        <div style="border:1px solid #e2e8f0;border-radius:10px;padding:14px;background:#f8fafc;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <div>
                    <div style="font-size:11px;color:#64748b;font-weight:700;">LEMBAR JAWABAN MAHASISWA</div>
                    <div style="font-size:14px;font-weight:800;color:#0f172a;">${app.esc(stu.examFile)}</div>
                </div>
                <span class="dp-pill dp-pill-green">${app.esc(stu.examStatus)}</span>
            </div>
            <div style="font-size:12.5px;display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px;">
                <div><strong>Mahasiswa:</strong> ${app.esc(stu.nama)} (${app.esc(stu.nim)})</div>
                <div><strong>Waktu Kumpul:</strong> ${app.esc(stu.examSubmittedAt)}</div>
                <div><strong>Pelanggaran Tab:</strong> 0x (Lolos Proctoring)</div>
                <div><strong>Nilai Saat Ini:</strong> ${score} / 100</div>
            </div>
            <div style="background:#ffffff;border:1px solid #cbd5e1;border-radius:8px;padding:10px;font-size:12px;color:#334155;line-height:1.5;">
                <strong>Ringkasan Jawaban Bagian Esai &amp; Analisis:</strong><br>
                1. Implementasi Operational Transformation (OT) &amp; CRDT menjamin eventual consistency pada kolaborasi multi-user real-time.<br>
                2. Strategi Gitflow memisahkan branch main, develop, dan feature untuk menjaga stabilitas rilis produksi.
            </div>
        </div>
    `;
    document.getElementById('dp-exam-answer-foot').innerHTML = `
        <button type="button" class="dp-btn dp-btn-ghost" onclick="closeDpModal('dp-exam-answer-modal')">Tutup</button>
        <button type="button" class="dp-btn dp-btn-brown" onclick="closeDpModal('dp-exam-answer-modal'); editExamScore(${stu.id});">Input / Ubah Nilai</button>
    `;
    openDpModal('dp-exam-answer-modal');
}

function printStudentExamPdf(stuId) {
    const app = window.DosenPengajarApp;
    const stu = app.getState().students.find((s) => s.id === Number(stuId));
    if (!stu) return;
    const isUas = document.getElementById('uji-filter-jenis').value.startsWith('UAS');
    const jenis = isUas ? 'UAS' : 'UTS';
    const score = isUas ? stu.grades.uas : stu.grades.uts;
    app.openPrintReport(`Lembar Hasil ${jenis} - ${stu.nama} (${stu.nim})`,
        ['NIM', 'Nama Mahasiswa', 'Kelas', 'Waktu Kumpul', 'File Jawaban', 'Status', `Nilai ${jenis}`],
        [[stu.nim, stu.nama, stu.courseId, stu.examSubmittedAt, stu.examFile, stu.examStatus, `${score} / 100`]]
    );
}

function downloadExamBundleZip() {
    const app = window.DosenPengajarApp;
    const course = app.getCourse();
    app.toast('Mengunduh Jawaban (.ZIP)', `Menyiapkan arsip jawaban ${course.baselineExamDone} mahasiswa (${course.id})...`, 'info');
    window.location.href = `/api/dosen-pengajar/export/ujian?course=${encodeURIComponent(course.id)}`;
}

document.addEventListener('DOMContentLoaded', () => {
    const app = window.DosenPengajarApp;
    if (!app) return;

    const courseSel = document.getElementById('uji-filter-course');
    const jenisSel = document.getElementById('uji-filter-jenis');
    courseSel.addEventListener('change', (e) => app.setActiveCourse(e.target.value));
    jenisSel.addEventListener('change', () => renderPage(app.getState(), app.getMetrics(), app.getSearch()));

    function renderPage(state, metrics, query) {
        const activeId = app.getActiveCourseId();
        courseSel.innerHTML = state.courses.map((c) => `
            <option value="${app.esc(c.id)}" ${c.id === activeId ? 'selected' : ''}>Mata Kuliah: ${app.esc(c.nama)} (${app.esc(c.id)})</option>
        `).join('');

        const course = app.getCourse(activeId);
        const jenis = jenisSel.value;
        const isUas = jenis.startsWith('UAS');
        const exam = state.exams.find((e) => e.courseId === course.id && e.jenis === jenis)
            || state.exams.find((e) => e.courseId === course.id)
            || state.exams[0];

        currentExamId = exam.id;

        document.getElementById('uji-export-btn').href = `/api/dosen-pengajar/export/ujian?course=${encodeURIComponent(course.id)}`;
        document.getElementById('uji-sum-status').textContent = exam.statusTerbit;
        document.getElementById('uji-sum-file').textContent = `${exam.shortFileName} terverifikasi`;
        document.getElementById('uji-sum-durasi').textContent = `${exam.durasi} Menit`;
        document.getElementById('uji-sum-jadwal').textContent = `Jadwal: ${exam.jadwal}`;

        const collected = course.baselineExamDone || 34;
        const pct = ((collected / course.enrolledTotal) * 100).toFixed(1);
        document.getElementById('uji-sum-collected').textContent = `${collected} / ${course.enrolledTotal} Mahasiswa`;
        document.getElementById('uji-sum-pct').textContent = `${pct}% mahasiswa telah selesai ujian`;

        const tag = isUas ? 'UAS' : 'UTS';
        document.getElementById('uji-table-title').textContent = `Daftar Jawaban & Hasil Ujian Mahasiswa - ${tag} ${course.nama} (${course.id})`;
        document.getElementById('uji-col-score').textContent = `Nilai ${tag}`;
        document.getElementById('uji-panel-filename').textContent = exam.fileName;
        document.getElementById('uji-panel-terbit').textContent = exam.sessionLocked ? 'Terkunci & Terbit' : 'Terbit';

        document.getElementById('rule-durasi').value = exam.durasi;
        document.getElementById('rule-toleransi').value = exam.toleransi;
        document.getElementById('rule-antitab').checked = !!exam.antiTabSwitch;
        document.getElementById('rule-camera').checked = !!exam.requireCamera;
        document.getElementById('rule-labip').checked = !!exam.restrictLabIp;

        const q = (query || '').toLowerCase();
        const students = app.getCourseStudents(course.id).filter((s) => !q ||
            s.nama.toLowerCase().includes(q) || s.nim.includes(q) || s.examFile.toLowerCase().includes(q));

        const tbody = document.getElementById('uji-table-body');
        if (!students.length) {
            tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:#64748b;padding:22px;">Tidak ada data mahasiswa sesuai pencarian.</td></tr>';
            return;
        }

        tbody.innerHTML = students.map((s, idx) => {
            const score = isUas ? s.grades.uas : s.grades.uts;
            return `
                <tr>
                    <td>${idx + 1}</td>
                    <td>${app.esc(s.nim)}</td>
                    <td><strong>${app.esc(s.nama)}</strong></td>
                    <td>${app.esc(s.examSubmittedAt)}</td>
                    <td>&#128196; ${app.esc(s.examFile)}</td>
                    <td><span class="dp-pill dp-pill-green">${app.esc(s.examStatus)}</span></td>
                    <td><strong>${score} / 100</strong></td>
                    <td>
                        <div style="display:flex;gap:5px;flex-wrap:wrap;">
                            <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="openExamAnswerModal(${s.id})">Lihat Jawaban</button>
                            <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="editExamScore(${s.id})">Nilai</button>
                            <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="printStudentExamPdf(${s.id})">Unduh PDF</button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    app.subscribe(renderPage);
    renderPage(app.getState(), app.getMetrics(), app.getSearch());
});
</script>
@endpush
