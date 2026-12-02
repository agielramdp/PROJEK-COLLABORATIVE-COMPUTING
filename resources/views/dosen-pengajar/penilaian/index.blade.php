@extends('dosen-pengajar.layouts.app')

@section('title', 'Penilaian & Bobot')
@section('breadcrumb', 'Penilaian & Bobot')
@section('search_placeholder', 'Cari NIM, nama mahasiswa, komponen nilai...')

@push('styles')
<style>
    .dp-grade-input {
        width: 58px;
        text-align: center;
        padding: 4px 6px;
        border: 1px solid transparent;
        border-radius: 6px;
        background: transparent;
        font-family: inherit;
        font-size: 12.6px;
        font-weight: 600;
        color: #0f172a;
        outline: none;
        transition: border-color 0.15s, background 0.15s;
    }
    .dp-grade-input:hover {
        border-color: #cbd5e1;
        background: #ffffff;
    }
    .dp-grade-input:focus {
        border-color: #7c4916;
        background: #ffffff;
        box-shadow: 0 0 0 2px rgba(124, 73, 22, 0.14);
    }

    .dp-weight-box {
        display: flex;
        align-items: center;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        overflow: hidden;
        background: #ffffff;
    }
    .dp-weight-box input {
        width: 56px;
        border: none;
        padding: 6px 8px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        outline: none;
    }
    .dp-weight-box span {
        padding: 6px 8px;
        background: #f8fafc;
        border-left: 1px solid #e2e8f0;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
    }
</style>
@endpush

@section('content')
    <div class="dp-page-head">
        <div>
            <h1 class="dp-page-title">Pengaturan Bobot &amp; Penilaian Mata Kuliah</h1>
            <div class="dp-page-sub">Tetapkan bobot persentase komponen penilaian (Tugas, UTS, UAS, Keaktifan) dan input nilai terpisah untuk kalkulasi otomatis nilai akhir</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" class="dp-btn dp-btn-brown" onclick="saveAndRecalcGrades()">Simpan Nilai &amp; Kalkulasi</button>
            <a href="/api/dosen-pengajar/export/nilai?course=SI-5A" id="pen-export-btn" class="dp-btn dp-btn-outline">Ekspor Daftar Nilai (.xlsx)</a>
        </div>
    </div>

    <div class="dp-filter-bar">
        <select class="dp-ctrl-select" id="pen-filter-course"></select>
        <select class="dp-ctrl-select" id="pen-filter-semester">
            <option value="Ganjil 2026/2027">Semester: Ganjil 2026/2027</option>
            <option value="Genap 2025/2026">Semester: Genap 2025/2026</option>
        </select>
    </div>

    <!-- 3 KARTU RINGKASAN -->
    <div class="dp-summary-3">
        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <span style="font-weight:800;color:#7c4916;">%</span>
                <span>Bobot Komponen Penilaian</span>
            </div>
            <div class="dp-sum-val" style="font-size:15.5px;" id="pen-sum-weights">Tugas 25% &bull; UTS 30% &bull; UAS 35% &bull; Keaktifan 10%</div>
            <div class="dp-sum-sub" id="pen-sum-weights-sub">Total Bobot: 100% (Sesuai Kurikulum)</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>
                </svg>
                <span>Rata-Rata Nilai Akhir Kelas</span>
            </div>
            <div class="dp-sum-val" id="pen-sum-avg">81.4 (B+)</div>
            <div class="dp-sum-sub" id="pen-sum-avg-sub">35 Mahasiswa dinilai</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <span>Status Penilaian Komponen</span>
            </div>
            <div class="dp-sum-val">94% Selesai</div>
            <div class="dp-sum-sub">Tugas 2, UTS, Keaktifan terisi &bull; UAS terjadwal</div>
        </div>
    </div>

    <!-- TABEL LEMBAR PENILAIAN MAHASISWA -->
    <div class="dp-card">
        <div class="dp-card-head">
            <h2 class="dp-card-title" id="pen-table-title">Lembar Penilaian Mahasiswa - Collaborative Computing (SI-5A)</h2>
        </div>
        <div class="dp-table-wrap">
            <table class="dp-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th id="th-keaktifan" style="text-align:center;">Keaktifan (10%)</th>
                        <th id="th-tugas" style="text-align:center;">Tugas (25%)</th>
                        <th id="th-uts" style="text-align:center;">UTS (30%)</th>
                        <th id="th-uas" style="text-align:center;">UAS (35%)</th>
                        <th style="text-align:center;">Nilai Akhir</th>
                        <th style="text-align:center;">Grade</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="pen-table-body"></tbody>
            </table>
        </div>
    </div>

    <!-- BOTTOM 2 PANELS -->
    <div class="dp-bottom-2">
        <div class="dp-panel-card">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:10px;">Atur Bobot Penilaian Mata Kuliah (Kalkulasi Otomatis)</h2>
                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:10px;">
                    <div>
                        <div style="font-size:11.5px;font-weight:700;color:#475569;margin-bottom:4px;">Keaktifan (%):</div>
                        <div class="dp-weight-box"><input type="number" id="w-keaktifan" min="0" max="100" oninput="previewWeightFormula()"><span>%</span></div>
                    </div>
                    <div>
                        <div style="font-size:11.5px;font-weight:700;color:#475569;margin-bottom:4px;">Tugas (%):</div>
                        <div class="dp-weight-box"><input type="number" id="w-tugas" min="0" max="100" oninput="previewWeightFormula()"><span>%</span></div>
                    </div>
                    <div>
                        <div style="font-size:11.5px;font-weight:700;color:#475569;margin-bottom:4px;">UTS (%):</div>
                        <div class="dp-weight-box"><input type="number" id="w-uts" min="0" max="100" oninput="previewWeightFormula()"><span>%</span></div>
                    </div>
                    <div>
                        <div style="font-size:11.5px;font-weight:700;color:#475569;margin-bottom:4px;">UAS (%):</div>
                        <div class="dp-weight-box"><input type="number" id="w-uas" min="0" max="100" oninput="previewWeightFormula()"><span>%</span></div>
                    </div>
                </div>
                <div id="w-formula-text" style="font-size:11.5px;color:#475569;line-height:1.45;margin-bottom:12px;"></div>
            </div>
            <div>
                <button type="button" class="dp-btn dp-btn-brown" onclick="applyNewWeights()">Terapkan &amp; Simpan Bobot Baru</button>
            </div>
        </div>

        <div class="dp-panel-card">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:10px;">Input Cepat Komponen Nilai</h2>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px;">
                    <span style="font-size:12.5px;font-weight:600;color:#334155;">Pilih Komponen:</span>
                    <select class="dp-ctrl-select" id="pen-quick-comp" style="height:32px;font-size:12px;">
                        <option value="tugas">Tugas 2 (Studi Kasus)</option>
                        <option value="keaktifan">Keaktifan Kelas</option>
                        <option value="uts">Ujian Tengah Semester (UTS)</option>
                        <option value="uas">Ujian Akhir Semester (UAS)</option>
                    </select>
                </div>
                <div style="font-size:12px;color:#64748b;margin-bottom:12px;">
                    Ketik nilai langsung pada tabel di atas, atau impor file nilai (.csv / .xlsx)
                </div>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <button type="button" class="dp-btn dp-btn-outline" onclick="openDpModal('dp-import-grades-modal')">&#8679; Impor Nilai dari Excel</button>
                <button type="button" class="dp-btn dp-btn-outline" onclick="openDistributionModal()">&#128202; Lihat Kurva Distribusi Nilai</button>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT NILAI MAHASISWA -->
    <div class="dp-modal-backdrop" id="dp-edit-grade-modal">
        <div class="dp-modal" style="max-width:460px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title" id="eg-title">Edit Nilai Komponen</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-edit-grade-modal')">&times;</button>
            </div>
            <form onsubmit="submitEditGradeModal(event)">
                <div class="dp-modal-body">
                    <input type="hidden" id="eg-stu-id">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="dp-field"><label class="dp-label">Keaktifan</label><input type="number" class="dp-input" id="eg-keaktifan" min="0" max="100" required></div>
                        <div class="dp-field"><label class="dp-label">Tugas</label><input type="number" class="dp-input" id="eg-tugas" min="0" max="100" required></div>
                        <div class="dp-field"><label class="dp-label">UTS</label><input type="number" class="dp-input" id="eg-uts" min="0" max="100" required></div>
                        <div class="dp-field"><label class="dp-label">UAS</label><input type="number" class="dp-input" id="eg-uas" min="0" max="100" required></div>
                    </div>
                </div>
                <div class="dp-modal-foot">
                    <button type="button" class="dp-btn dp-btn-ghost" onclick="closeDpModal('dp-edit-grade-modal')">Batal</button>
                    <button type="submit" class="dp-btn dp-btn-brown">Simpan &amp; Hitung Ulang</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL DETAIL NILAI MAHASISWA -->
    <div class="dp-modal-backdrop" id="dp-grade-detail-modal">
        <div class="dp-modal" style="max-width:480px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Rincian Kalkulasi Nilai Akhir</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-grade-detail-modal')">&times;</button>
            </div>
            <div class="dp-modal-body" id="dp-grade-detail-body"></div>
            <div class="dp-modal-foot">
                <button type="button" class="dp-btn dp-btn-brown" onclick="closeDpModal('dp-grade-detail-modal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL IMPOR NILAI -->
    <div class="dp-modal-backdrop" id="dp-import-grades-modal">
        <div class="dp-modal" style="max-width:460px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Impor Nilai Komponen dari Excel / CSV</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-import-grades-modal')">&times;</button>
            </div>
            <form onsubmit="submitImportGrades(event)">
                <div class="dp-modal-body">
                    <div class="dp-field">
                        <label class="dp-label">Pilih File (.csv / .xlsx)</label>
                        <input type="file" class="dp-input" id="imp-grade-file" accept=".csv,.xlsx,.xls">
                    </div>
                    <div class="dp-field" style="margin-bottom:0;">
                        <label class="dp-label">Penyesuaian Nilai Komponen (Opsional Simulasi)</label>
                        <select class="dp-select" id="imp-bonus">
                            <option value="2">Terapkan Impor + Bonus +2 poin untuk komponen terpilih</option>
                            <option value="0">Terapkan nilai dari file tanpa penyesuaian</option>
                        </select>
                    </div>
                </div>
                <div class="dp-modal-foot">
                    <button type="button" class="dp-btn dp-btn-ghost" onclick="closeDpModal('dp-import-grades-modal')">Batal</button>
                    <button type="submit" class="dp-btn dp-btn-brown">Proses Impor Nilai</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KURVA DISTRIBUSI NILAI -->
    <div class="dp-modal-backdrop" id="dp-dist-chart-modal">
        <div class="dp-modal" style="max-width:600px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Kurva Distribusi Nilai Kelas</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-dist-chart-modal')">&times;</button>
            </div>
            <div class="dp-modal-body">
                <div style="height:260px;position:relative;">
                    <canvas id="dp-dist-canvas"></canvas>
                </div>
            </div>
            <div class="dp-modal-foot">
                <button type="button" class="dp-btn dp-btn-brown" onclick="closeDpModal('dp-dist-chart-modal')">Tutup</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let distChartInstance = null;
let weightsInitializedFor = null;

function previewWeightFormula() {
    const k = Number(document.getElementById('w-keaktifan').value || 0);
    const t = Number(document.getElementById('w-tugas').value || 0);
    const u1 = Number(document.getElementById('w-uts').value || 0);
    const u2 = Number(document.getElementById('w-uas').value || 0);
    const sum = k + t + u1 + u2;
    const el = document.getElementById('w-formula-text');
    el.style.color = sum === 100 ? '#475569' : '#dc2626';
    el.textContent = `Total Bobot: ${sum}% | Kalkulasi nilai akhir otomatis = (Keaktifan×${(k/100).toFixed(2)}) + (Tugas×${(t/100).toFixed(2)}) + (UTS×${(u1/100).toFixed(2)}) + (UAS×${(u2/100).toFixed(2)})`;
}

function applyNewWeights() {
    const app = window.DosenPengajarApp;
    app.updateCourseWeights(app.getActiveCourseId(), {
        keaktifan: document.getElementById('w-keaktifan').value,
        tugas: document.getElementById('w-tugas').value,
        uts: document.getElementById('w-uts').value,
        uas: document.getElementById('w-uas').value,
    });
}

function saveAndRecalcGrades() {
    const app = window.DosenPengajarApp;
    const course = app.getCourse();
    app.commit('save_grades', course.id);
    app.toast('Nilai & Kalkulasi Tersimpan', `Seluruh nilai ${course.nama} (${course.id}) telah disinkronkan ke sistem.`, 'success');
}

function openEditGradeModal(stuId) {
    const app = window.DosenPengajarApp;
    const stu = app.getState().students.find((s) => s.id === Number(stuId));
    if (!stu) return;
    document.getElementById('eg-title').textContent = `Edit Nilai: ${stu.nama} (${stu.nim})`;
    document.getElementById('eg-stu-id').value = stu.id;
    document.getElementById('eg-keaktifan').value = stu.grades.keaktifan;
    document.getElementById('eg-tugas').value = stu.grades.tugas;
    document.getElementById('eg-uts').value = stu.grades.uts;
    document.getElementById('eg-uas').value = stu.grades.uas;
    openDpModal('dp-edit-grade-modal');
}

function submitEditGradeModal(e) {
    e.preventDefault();
    window.DosenPengajarApp.updateStudentGrades(document.getElementById('eg-stu-id').value, {
        keaktifan: document.getElementById('eg-keaktifan').value,
        tugas: document.getElementById('eg-tugas').value,
        uts: document.getElementById('eg-uts').value,
        uas: document.getElementById('eg-uas').value,
    });
    closeDpModal('dp-edit-grade-modal');
}

function openGradeDetailModal(stuId) {
    const app = window.DosenPengajarApp;
    const stu = app.getState().students.find((s) => s.id === Number(stuId));
    if (!stu) return;
    const w = app.getCourse(stu.courseId).weights;
    const kPart = (stu.grades.keaktifan * w.keaktifan) / 100;
    const tPart = (stu.grades.tugas * w.tugas) / 100;
    const utsPart = (stu.grades.uts * w.uts) / 100;
    const uasPart = (stu.grades.uas * w.uas) / 100;
    const total = kPart + tPart + utsPart + uasPart;
    const grade = app.calcGrade(total);

    document.getElementById('dp-grade-detail-body').innerHTML = `
        <div style="margin-bottom:12px;">
            <strong style="font-size:14px;">${app.esc(stu.nama)} (${app.esc(stu.nim)})</strong>
            <div style="font-size:12px;color:#64748b;">Kelas ${app.esc(stu.courseId)} &bull; ${app.esc(stu.prodi)}</div>
        </div>
        <table class="dp-table" style="border:1px solid #e2e8f0;border-radius:8px;">
            <thead><tr><th>Komponen</th><th>Nilai</th><th>Bobot</th><th>Kontribusi</th></tr></thead>
            <tbody>
                <tr><td>Keaktifan</td><td>${stu.grades.keaktifan}</td><td>${w.keaktifan}%</td><td><strong>${kPart.toFixed(2)}</strong></td></tr>
                <tr><td>Tugas</td><td>${stu.grades.tugas}</td><td>${w.tugas}%</td><td><strong>${tPart.toFixed(2)}</strong></td></tr>
                <tr><td>UTS</td><td>${stu.grades.uts}</td><td>${w.uts}%</td><td><strong>${utsPart.toFixed(2)}</strong></td></tr>
                <tr><td>UAS</td><td>${stu.grades.uas}</td><td>${w.uas}%</td><td><strong>${uasPart.toFixed(2)}</strong></td></tr>
                <tr style="background:#f8fafc;"><td><strong>Nilai Akhir</strong></td><td colspan="2"><strong>Grade ${grade}</strong></td><td><strong style="color:#7c4916;font-size:14px;">${total.toFixed(2)}</strong></td></tr>
            </tbody>
        </table>
    `;
    openDpModal('dp-grade-detail-modal');
}

function submitImportGrades(e) {
    e.preventDefault();
    const app = window.DosenPengajarApp;
    const comp = document.getElementById('pen-quick-comp').value;
    const bonus = Number(document.getElementById('imp-bonus').value || 0);
    const list = app.getCourseStudents(app.getActiveCourseId());
    if (bonus > 0) {
        list.forEach((s) => {
            s.grades[comp] = Math.min(100, Number(s.grades[comp] || 0) + bonus);
        });
        app.commit('import_grades', `${comp} +${bonus}`);
    }
    app.toast('Impor Nilai Berhasil', `Data nilai komponen ${comp.toUpperCase()} telah diimpor & dikalkulasi ulang.`, 'success');
    closeDpModal('dp-import-grades-modal');
}

function openDistributionModal() {
    const app = window.DosenPengajarApp;
    const course = app.getCourse();
    const students = app.getCourseStudents(course.id);
    const buckets = { 'A': 0, 'A-': 0, 'B+': 0, 'B': 0, 'B-': 0, 'C+': 0, 'C': 0, 'D/E': 0 };

    students.forEach((s) => {
        const g = app.calcGrade(app.calcFinalScore(s.grades, course.weights));
        if (buckets[g] !== undefined) buckets[g] += 1;
        else buckets['D/E'] += 1;
    });

    openDpModal('dp-dist-chart-modal');
    setTimeout(() => {
        const ctx = document.getElementById('dp-dist-canvas').getContext('2d');
        if (distChartInstance) distChartInstance.destroy();
        distChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: Object.keys(buckets),
                datasets: [{
                    label: `Jumlah Mahasiswa (${course.id})`,
                    data: Object.values(buckets),
                    backgroundColor: '#7c4916',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    }, 80);
}

document.addEventListener('DOMContentLoaded', () => {
    const app = window.DosenPengajarApp;
    if (!app) return;

    const courseSel = document.getElementById('pen-filter-course');
    courseSel.addEventListener('change', (e) => {
        weightsInitializedFor = null;
        app.setActiveCourse(e.target.value);
    });

    function renderPage(state, metrics, query) {
        const activeId = app.getActiveCourseId();
        courseSel.innerHTML = state.courses.map((c) => `
            <option value="${app.esc(c.id)}" ${c.id === activeId ? 'selected' : ''}>Mata Kuliah: ${app.esc(c.nama)} (${app.esc(c.id)})</option>
        `).join('');

        const stats = metrics.activeStats;
        const course = stats.course;
        const w = course.weights;

        document.getElementById('pen-export-btn').href = `/api/dosen-pengajar/export/nilai?course=${encodeURIComponent(course.id)}`;
        document.getElementById('pen-sum-weights').textContent = `Tugas ${w.tugas}% • UTS ${w.uts}% • UAS ${w.uas}% • Keaktifan ${w.keaktifan}%`;
        document.getElementById('pen-sum-weights-sub').textContent = `Total Bobot: ${w.tugas + w.uts + w.uas + w.keaktifan}% (Sesuai Kurikulum)`;
        document.getElementById('pen-sum-avg').textContent = `${stats.avgFinal} (${stats.avgGrade})`;
        document.getElementById('pen-sum-avg-sub').textContent = `${course.enrolledTotal} Mahasiswa dinilai`;
        document.getElementById('pen-table-title').textContent = `Lembar Penilaian Mahasiswa - ${course.nama} (${course.id})`;

        document.getElementById('th-keaktifan').textContent = `Keaktifan (${w.keaktifan}%)`;
        document.getElementById('th-tugas').textContent = `Tugas (${w.tugas}%)`;
        document.getElementById('th-uts').textContent = `UTS (${w.uts}%)`;
        document.getElementById('th-uas').textContent = `UAS (${w.uas}%)`;

        if (weightsInitializedFor !== course.id) {
            document.getElementById('w-keaktifan').value = w.keaktifan;
            document.getElementById('w-tugas').value = w.tugas;
            document.getElementById('w-uts').value = w.uts;
            document.getElementById('w-uas').value = w.uas;
            previewWeightFormula();
            weightsInitializedFor = course.id;
        }

        const q = (query || '').toLowerCase();
        const students = app.getCourseStudents(course.id).filter((s) => !q ||
            s.nama.toLowerCase().includes(q) || s.nim.includes(q));

        const tbody = document.getElementById('pen-table-body');
        if (!students.length) {
            tbody.innerHTML = '<tr><td colspan="10" style="text-align:center;color:#64748b;padding:22px;">Tidak ada data mahasiswa sesuai pencarian.</td></tr>';
            return;
        }

        tbody.innerHTML = students.map((s, idx) => {
            const finalScore = app.calcFinalScore(s.grades, w);
            const grade = app.calcGrade(finalScore);
            const gradePill = grade.startsWith('A')
                ? 'dp-pill-green'
                : grade.startsWith('B')
                    ? 'dp-pill-yellow'
                    : 'dp-pill-red';
            return `
                <tr>
                    <td>${idx + 1}</td>
                    <td>${app.esc(s.nim)}</td>
                    <td><strong>${app.esc(s.nama)}</strong></td>
                    <td style="text-align:center;">
                        <input type="number" class="dp-grade-input" min="0" max="100" value="${s.grades.keaktifan}" onchange="window.DosenPengajarApp.updateStudentGrades(${s.id}, {keaktifan: this.value})">
                    </td>
                    <td style="text-align:center;">
                        <input type="number" class="dp-grade-input" min="0" max="100" value="${s.grades.tugas}" onchange="window.DosenPengajarApp.updateStudentGrades(${s.id}, {tugas: this.value})">
                    </td>
                    <td style="text-align:center;">
                        <input type="number" class="dp-grade-input" min="0" max="100" value="${s.grades.uts}" onchange="window.DosenPengajarApp.updateStudentGrades(${s.id}, {uts: this.value})">
                    </td>
                    <td style="text-align:center;">
                        <input type="number" class="dp-grade-input" min="0" max="100" value="${s.grades.uas}" onchange="window.DosenPengajarApp.updateStudentGrades(${s.id}, {uas: this.value})">
                    </td>
                    <td style="text-align:center;"><strong>${finalScore.toFixed(2)}</strong></td>
                    <td style="text-align:center;"><span class="dp-pill ${gradePill}">${app.esc(grade)}</span></td>
                    <td>
                        <div style="display:flex;gap:5px;">
                            <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="openEditGradeModal(${s.id})">Edit</button>
                            <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="openGradeDetailModal(${s.id})">Detail</button>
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
