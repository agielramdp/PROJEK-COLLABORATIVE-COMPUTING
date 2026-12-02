/**
 * SI-AKAD Dosen Pengajar Centralized Store & Cross-Page State Engine
 * Menjaga seluruh statistik, jadwal, presensi, izin/sakit, BAP, materi/tugas,
 * ujian, penilaian & bobot, notifikasi, pencarian global, dan profil tetap
 * tersinkronisasi antar seluruh 8 halaman Dosen Pengajar.
 */

const STORAGE_KEY = 'siakad_dosen_pengajar_state_v1';

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function createFallbackState() {
    const courses = [
        {
            id: 'SI-5A', kode: 'SI501', nama: 'Collaborative Computing',
            prodi: 'S1 Sistem Informasi', semester: 'Ganjil 2026/2027', semesterNum: 5,
            sks: 3, kurikulum: '2022-MBKM', ruang: 'Gedung SH - Lab C',
            enrolledTotal: 35, bapFilled: 6, bapTotal: 16,
            ketuaKelas: 'Aditya Pratama (22115024)', kontakGrup: 'WhatsApp SI-5A',
            weights: { keaktifan: 10, tugas: 25, uts: 30, uas: 35 },
            baselineAvg: 81.4, baselineAttPct: 94.2,
            baselinePresent: 32, baselineSick: 2, baselinePermit: 1,
            baselineTaskDone: 32, baselineExamDone: 34,
        },
        {
            id: 'TI-3B', kode: 'TI302', nama: 'Basis Data Lanjut',
            prodi: 'S1 Teknik Informatika', semester: 'Ganjil 2026/2027', semesterNum: 3,
            sks: 3, kurikulum: '2022-MBKM', ruang: 'Gedung Utama - R.304',
            enrolledTotal: 34, bapFilled: 6, bapTotal: 16,
            ketuaKelas: 'Dimas Prayoga (23115023)', kontakGrup: 'WhatsApp TI-3B',
            weights: { keaktifan: 10, tugas: 25, uts: 30, uas: 35 },
            baselineAvg: 82.6, baselineAttPct: 95.0,
            baselinePresent: 32, baselineSick: 1, baselinePermit: 1,
            baselineTaskDone: 31, baselineExamDone: 33,
        },
        {
            id: 'SI-7A', kode: 'SI701', nama: 'Rekayasa Perangkat Lunak',
            prodi: 'S1 Sistem Informasi', semester: 'Ganjil 2026/2027', semesterNum: 7,
            sks: 3, kurikulum: '2022-MBKM', ruang: 'Gedung SH - R.202',
            enrolledTotal: 32, bapFilled: 5, bapTotal: 16,
            ketuaKelas: 'Nadia Kusuma (21115012)', kontakGrup: 'WhatsApp SI-7A',
            weights: { keaktifan: 15, tugas: 25, uts: 25, uas: 35 },
            baselineAvg: 84.1, baselineAttPct: 93.8,
            baselinePresent: 30, baselineSick: 1, baselinePermit: 1,
            baselineTaskDone: 30, baselineExamDone: 31,
        },
        {
            id: 'SI-5B', kode: 'SI501B', nama: 'Collaborative Computing (B)',
            prodi: 'S1 Sistem Informasi', semester: 'Ganjil 2026/2027', semesterNum: 5,
            sks: 3, kurikulum: '2022-MBKM', ruang: 'Gedung SH - Lab C',
            enrolledTotal: 33, bapFilled: 6, bapTotal: 16,
            ketuaKelas: 'Bagas Kurniawan (22115088)', kontakGrup: 'WhatsApp SI-5B',
            weights: { keaktifan: 10, tugas: 25, uts: 30, uas: 35 },
            baselineAvg: 80.5, baselineAttPct: 92.5,
            baselinePresent: 31, baselineSick: 1, baselinePermit: 1,
            baselineTaskDone: 29, baselineExamDone: 32,
        },
        {
            id: 'TI-5A', kode: 'TI504', nama: 'Arsitektur Enterprise',
            prodi: 'S1 Teknik Informatika', semester: 'Ganjil 2026/2027', semesterNum: 5,
            sks: 3, kurikulum: '2022-MBKM', ruang: 'Gedung Utama - R.304',
            enrolledTotal: 30, bapFilled: 5, bapTotal: 16,
            ketuaKelas: 'Galih Permana (22115891)', kontakGrup: 'WhatsApp TI-5A',
            weights: { keaktifan: 10, tugas: 30, uts: 30, uas: 30 },
            baselineAvg: 83.2, baselineAttPct: 95.5,
            baselinePresent: 29, baselineSick: 0, baselinePermit: 1,
            baselineTaskDone: 28, baselineExamDone: 29,
        },
    ];

    const students = [
        {
            id: 1, courseId: 'SI-5A', nim: '22115024', nama: 'Aditya Pratama',
            prodi: 'S1 Sistem Informasi', angkatan: '2022', keuangan: 'Lunas',
            attendance: { h: 6, s: 0, i: 0, a: 0 }, todayStatus: 'Hadir', todayNote: 'Tepat Waktu',
            grades: { keaktifan: 90, tugas: 85, uts: 85, uas: 82 },
            examSubmittedAt: '22 Okt 2026, 09:15', examFile: 'UTS_22115024_Aditya.pdf', examStatus: 'Selesai',
            taskSubmittedAt: '15 Okt 2026, 11:20', taskFile: 'Tugas6_22115024_Aditya.pdf', taskStatus: 'Dinilai',
        },
        {
            id: 2, courseId: 'SI-5A', nim: '22115112', nama: 'Rani Wijaya',
            prodi: 'S1 Sistem Informasi', angkatan: '2022', keuangan: 'Lunas',
            attendance: { h: 5, s: 0, i: 1, a: 0 }, todayStatus: 'Izin', todayNote: 'Kegiatan Universitas (Disetujui)',
            grades: { keaktifan: 85, tugas: 88, uts: 90, uas: 86 },
            examSubmittedAt: '22 Okt 2026, 09:22', examFile: 'UTS_22115112_Rani.pdf', examStatus: 'Selesai',
            taskSubmittedAt: '15 Okt 2026, 12:05', taskFile: 'Tugas6_22115112_Rani.pdf', taskStatus: 'Dinilai',
        },
        {
            id: 3, courseId: 'SI-5A', nim: '22115033', nama: 'Siti Maesaroh',
            prodi: 'S1 Sistem Informasi', angkatan: '2022', keuangan: 'Lunas',
            attendance: { h: 6, s: 0, i: 0, a: 0 }, todayStatus: 'Hadir', todayNote: 'Tepat Waktu',
            grades: { keaktifan: 95, tugas: 92, uts: 92, uas: 88 },
            examSubmittedAt: '22 Okt 2026, 09:10', examFile: 'UTS_22115033_Siti.pdf', examStatus: 'Selesai',
            taskSubmittedAt: '15 Okt 2026, 10:45', taskFile: 'Tugas6_22115033_Siti.pdf', taskStatus: 'Dinilai',
        },
        {
            id: 4, courseId: 'SI-5A', nim: '22115041', nama: 'Andi Saputra',
            prodi: 'S1 Sistem Informasi', angkatan: '2022', keuangan: 'Lunas',
            attendance: { h: 5, s: 1, i: 0, a: 0 }, todayStatus: 'Sakit', todayNote: 'Sakit (Surat Dokter Terlampir)',
            grades: { keaktifan: 80, tugas: 75, uts: 78, uas: 74 },
            examSubmittedAt: '22 Okt 2026, 09:28', examFile: 'UTS_22115041_Andi.pdf', examStatus: 'Selesai',
            taskSubmittedAt: '15 Okt 2026, 13:12', taskFile: 'Tugas6_22115041_Andi.pdf', taskStatus: 'Dinilai',
        },
        {
            id: 5, courseId: 'SI-5A', nim: '22115201', nama: 'Budi Hartono',
            prodi: 'S1 Sistem Informasi', angkatan: '2022', keuangan: 'Lunas',
            attendance: { h: 6, s: 0, i: 0, a: 0 }, todayStatus: 'Hadir', todayNote: 'Tepat Waktu',
            grades: { keaktifan: 85, tugas: 82, uts: 80, uas: 82 },
            examSubmittedAt: '22 Okt 2026, 09:20', examFile: 'UTS_22115201_Budi.pdf', examStatus: 'Selesai',
            taskSubmittedAt: '15 Okt 2026, 13:30', taskFile: 'Tugas6_22115201_Budi.pdf', taskStatus: 'Menunggu Nilai',
        },
        {
            id: 6, courseId: 'SI-5A', nim: '22115091', nama: 'Fahri Hidayat',
            prodi: 'S1 Sistem Informasi', angkatan: '2022', keuangan: 'Tunggakan',
            attendance: { h: 4, s: 0, i: 0, a: 2 }, todayStatus: 'Alpa', todayNote: 'Tanpa Keterangan',
            grades: { keaktifan: 70, tugas: 65, uts: 65, uas: 60 },
            examSubmittedAt: '22 Okt 2026, 09:25', examFile: 'UTS_22115091_Fahri.pdf', examStatus: 'Selesai',
            taskSubmittedAt: '15 Okt 2026, 13:55', taskFile: 'Tugas6_22115091_Fahri.pdf', taskStatus: 'Menunggu Nilai',
        },
        {
            id: 7, courseId: 'SI-5A', nim: '22115012', nama: 'Amanda Putri',
            prodi: 'S1 Sistem Informasi', angkatan: '2022', keuangan: 'Beasiswa',
            attendance: { h: 6, s: 0, i: 0, a: 0 }, todayStatus: 'Hadir', todayNote: 'Tepat Waktu',
            grades: { keaktifan: 95, tugas: 95, uts: 95, uas: 92 },
            examSubmittedAt: '22 Okt 2026, 09:05', examFile: 'UTS_22115012_Amanda.pdf', examStatus: 'Selesai',
            taskSubmittedAt: '15 Okt 2026, 10:15', taskFile: 'Tugas6_22115012_Amanda.pdf', taskStatus: 'Dinilai',
        },
        {
            id: 8, courseId: 'TI-3B', nim: '23115023', nama: 'Dimas Prayoga',
            prodi: 'S1 Teknik Informatika', angkatan: '2023', keuangan: 'Beasiswa',
            attendance: { h: 6, s: 0, i: 0, a: 0 }, todayStatus: 'Hadir', todayNote: 'Tepat Waktu',
            grades: { keaktifan: 90, tugas: 88, uts: 86, uas: 85 },
            examSubmittedAt: '22 Okt 2026, 10:12', examFile: 'UTS_23115023_Dimas.pdf', examStatus: 'Selesai',
            taskSubmittedAt: '15 Okt 2026, 11:00', taskFile: 'Tugas6_23115023_Dimas.pdf', taskStatus: 'Dinilai',
        },
        {
            id: 9, courseId: 'TI-3B', nim: '23115412', nama: 'Fajar Nugroho',
            prodi: 'S1 Teknik Informatika', angkatan: '2023', keuangan: 'Lunas',
            attendance: { h: 5, s: 1, i: 0, a: 0 }, todayStatus: 'Hadir', todayNote: 'Tepat Waktu',
            grades: { keaktifan: 84, tugas: 80, uts: 82, uas: 81 },
            examSubmittedAt: '22 Okt 2026, 10:20', examFile: 'UTS_23115412_Fajar.pdf', examStatus: 'Selesai',
            taskSubmittedAt: '15 Okt 2026, 12:40', taskFile: 'Tugas6_23115412_Fajar.pdf', taskStatus: 'Dinilai',
        },
        {
            id: 10, courseId: 'TI-3B', nim: '23115109', nama: 'Putri Maharani',
            prodi: 'S1 Teknik Informatika', angkatan: '2023', keuangan: 'Lunas',
            attendance: { h: 6, s: 0, i: 0, a: 0 }, todayStatus: 'Hadir', todayNote: 'Tepat Waktu',
            grades: { keaktifan: 88, tugas: 90, uts: 87, uas: 88 },
            examSubmittedAt: '22 Okt 2026, 10:05', examFile: 'UTS_23115109_Putri.pdf', examStatus: 'Selesai',
            taskSubmittedAt: '15 Okt 2026, 11:35', taskFile: 'Tugas6_23115109_Putri.pdf', taskStatus: 'Dinilai',
        },
        {
            id: 11, courseId: 'SI-7A', nim: '21115012', nama: 'Nadia Kusuma',
            prodi: 'S1 Sistem Informasi', angkatan: '2021', keuangan: 'Beasiswa',
            attendance: { h: 5, s: 0, i: 0, a: 0 }, todayStatus: 'Hadir', todayNote: 'Tepat Waktu',
            grades: { keaktifan: 92, tugas: 90, uts: 89, uas: 91 },
            examSubmittedAt: '23 Okt 2026, 14:15', examFile: 'UTS_21115012_Nadia.pdf', examStatus: 'Selesai',
            taskSubmittedAt: '15 Okt 2026, 15:10', taskFile: 'Tugas6_21115012_Nadia.pdf', taskStatus: 'Dinilai',
        },
        {
            id: 12, courseId: 'SI-7A', nim: '21115088', nama: 'Bagas Kurniawan',
            prodi: 'S1 Sistem Informasi', angkatan: '2021', keuangan: 'Lunas',
            attendance: { h: 4, s: 0, i: 1, a: 0 }, todayStatus: 'Hadir', todayNote: 'Tepat Waktu',
            grades: { keaktifan: 82, tugas: 84, uts: 80, uas: 83 },
            examSubmittedAt: '23 Okt 2026, 14:25', examFile: 'UTS_21115088_Bagas.pdf', examStatus: 'Selesai',
            taskSubmittedAt: '15 Okt 2026, 15:40', taskFile: 'Tugas6_21115088_Bagas.pdf', taskStatus: 'Dinilai',
        },
    ];

    return {
        semester: 'Ganjil 2026/2027',
        todayLabel: 'Kamis, 15 Okt 2026',
        activeCourse: 'SI-5A',
        profile: {
            name: 'Dosen Pengajar',
            fullName: 'Dosen Pengajar, M.T.',
            nidn: '0415088802',
            nip: '19850412201501',
            nidnNip: '0415088802 / 19850412201501',
            fakultas: 'Fakultas Teknik & Informatika',
            jabatan: 'Lektor - S1 Sistem Informasi',
            statusKepegawaian: 'Dosen Tetap (Lektor)',
            email: 'dosen@siakad.ac.id',
            recoveryEmail: 'dosen.siakad@gmail.com',
            phone: '+62 812-3456-7890',
            homebase: 'S1 Sistem Informasi - Fakultas Teknik & Informatika',
            alamat: 'Jl. Raya Kampus No. 12, Bogor, Jawa Barat',
            googleConnected: true,
            googleEmail: 'dosen.siakad@gmail.com',
            otpEnabled: true,
            photoDataUrl: null,
        },
        courses,
        students,
        schedules: [
            { id: 'SCH-01', hari: 'Senin',  jam: '08:00 - 10:30', courseId: 'SI-5A', mataKuliah: 'Collaborative Computing',  prodiSem: 'S1 Sistem Informasi (Sem 5)', kelas: 'SI-5A', gedungRuang: 'Gedung SH - Lab C',    sks: 3, status: 'Selesai',     isToday: false },
            { id: 'SCH-02', hari: 'Selasa', jam: '10:30 - 13:00', courseId: 'TI-3B', mataKuliah: 'Basis Data Lanjut',        prodiSem: 'S1 Informatika (Sem 3)',       kelas: 'TI-3B', gedungRuang: 'Gedung Utama - R.304', sks: 3, status: 'Selesai',     isToday: false },
            { id: 'SCH-03', hari: 'Rabu',   jam: '13:00 - 15:30', courseId: 'SI-7A', mataKuliah: 'Rekayasa Perangkat Lunak', prodiSem: 'S1 Sistem Informasi (Sem 7)', kelas: 'SI-7A', gedungRuang: 'Gedung SH - R.202',    sks: 3, status: 'Selesai',     isToday: false },
            { id: 'SCH-04', hari: 'Kamis',  jam: '08:00 - 10:30', courseId: 'SI-5A', mataKuliah: 'Collaborative Computing',  prodiSem: 'S1 Sistem Informasi (Sem 5)', kelas: 'SI-5A', gedungRuang: 'Gedung SH - Lab C',    sks: 3, status: 'Berlangsung', isToday: true },
            { id: 'SCH-05', hari: 'Kamis',  jam: '13:00 - 15:30', courseId: 'TI-3B', mataKuliah: 'Basis Data Lanjut',        prodiSem: 'S1 Informatika (Sem 3)',       kelas: 'TI-3B', gedungRuang: 'Gedung Utama - R.304', sks: 3, status: 'Mendatang',   isToday: true },
            { id: 'SCH-06', hari: 'Kamis',  jam: '16:00 - 18:30', courseId: 'SI-7A', mataKuliah: 'Rekayasa Perangkat Lunak', prodiSem: 'S1 Sistem Informasi (Sem 7)', kelas: 'SI-7A', gedungRuang: 'Gedung SH - R.202',    sks: 3, status: 'Terjadwal',   isToday: true },
        ],
        availability: {
            days: ['Senin', 'Selasa', 'Kamis'],
            timeRange: '08:00 - 12:00, 13:00 - 16:00',
            prefOffline: true,
            prefHybrid: true,
            note: 'Tidak bersedia hari Jumat karena kegiatan riset.',
            slotsSubmitted: 3,
            approvalStatus: 'Disetujui Prodi',
            slots: [
                { id: 'AV-01', hari: 'Senin',  jam: '08:00 - 12:00', mode: 'Tatap Muka (Offline)',   status: 'Disetujui Prodi' },
                { id: 'AV-02', hari: 'Selasa', jam: '10:00 - 13:30', mode: 'Tatap Muka (Offline)',   status: 'Disetujui Prodi' },
                { id: 'AV-03', hari: 'Kamis',  jam: '08:00 - 16:00', mode: 'Hybrid / Lab Praktikum', status: 'Disetujui Prodi' },
            ],
        },
        leaveRequests: [
            { id: 'LR-01', courseId: 'SI-5A', nim: '22115024', nama: 'Aditya Pratama', jenis: 'Sakit', alasan: 'Demam & kontrol klinik kampus',    file: 'Surat_Dokter.pdf',        tanggal: '15 Okt 2026', status: 'pending' },
            { id: 'LR-02', courseId: 'SI-5A', nim: '22115112', nama: 'Rani Wijaya',    jenis: 'Izin',  alasan: 'Kegiatan Universitas',              file: 'Surat_Tugas_Fakultas.pdf',tanggal: '15 Okt 2026', status: 'pending' },
            { id: 'LR-03', courseId: 'SI-5A', nim: '22115041', nama: 'Andi Saputra',   jenis: 'Sakit', alasan: 'Sakit (Surat Dokter Terlampir)',    file: 'Surat_Dokter_Andi.pdf',   tanggal: '15 Okt 2026', status: 'pending' },
            { id: 'LR-04', courseId: 'SI-5A', nim: '22115148', nama: 'Rizky Ramadhan', jenis: 'Sakit', alasan: 'Istirahat dokter 1 hari',           file: 'Bukti_Klinik_Rizky.pdf',  tanggal: '15 Okt 2026', status: 'pending' },
        ],
        bapReports: [
            { id: 'BAP-06', courseId: 'SI-5A', pertemuan: 6, tanggal: '15 Okt 2026', materi: 'Distributed Version Control & Team Workflow', hadir: 33, total: 35, metode: 'Tatap Muka & Praktikum Lab C', catatan: 'Mahasiswa mempraktikkan pull request & conflict resolution.', status: 'Terverifikasi' },
            { id: 'BAP-05', courseId: 'SI-5A', pertemuan: 5, tanggal: '08 Okt 2026', materi: 'Git Workflow & Branching Strategy',           hadir: 34, total: 35, metode: 'Tatap Muka & Diskusi Kasus',   catatan: 'Simulasi Gitflow antar anggota tim proyek.',                  status: 'Terverifikasi' },
            { id: 'BAP-04', courseId: 'TI-3B', pertemuan: 6, tanggal: '15 Okt 2026', materi: 'Query Optimization & Indexing B-Tree',        hadir: 32, total: 34, metode: 'Tatap Muka R.304',             catatan: 'Analisis execution plan query kompleks.',                      status: 'Terverifikasi' },
        ],
        materials: [
            { id: 'MAT-01', courseId: 'SI-5A', pertemuan: 'Pertemuan 6', judul: 'Modul 6: Distributed Version Control & Team Workflow', tipe: 'PDF Slide', file: 'Modul_06_Distributed_VCS.pdf', ukuran: '2.4 MB', tanggal: '14 Okt 2026', unduhan: 34 },
            { id: 'MAT-02', courseId: 'SI-5A', pertemuan: 'Pertemuan 5', judul: 'Panduan Praktikum Gitflow & Code Review',            tipe: 'Modul Lab', file: 'Lab_05_Gitflow_Guide.pdf',     ukuran: '1.8 MB', tanggal: '07 Okt 2026', unduhan: 35 },
            { id: 'MAT-03', courseId: 'TI-3B', pertemuan: 'Pertemuan 6', judul: 'Optimasi Index & Partitioning PostgreSQL',           tipe: 'PDF Slide', file: 'TI3B_Modul_06_Indexing.pdf',   ukuran: '3.1 MB', tanggal: '14 Okt 2026', unduhan: 31 },
        ],
        assignments: [
            { id: 'TGS-01', courseId: 'SI-5A', sesi: 'Sesi 6', judul: 'Studi Kasus: Distributed Git Workflow & Merge Conflict', deadline: '16 Okt 2026, 23:59', submitted: 32, total: 35, status: 'Aktif' },
            { id: 'TGS-02', courseId: 'TI-3B', sesi: 'Sesi 6', judul: 'Tuning Query & Composite Index Benchmark',             deadline: '18 Okt 2026, 23:59', submitted: 31, total: 34, status: 'Aktif' },
        ],
        exams: [
            { id: 'EXM-UTS-SI5A', courseId: 'SI-5A', jenis: 'UTS - Ganjil 2026/2027', fileName: 'Soal_UTS_Collab_Comp_2026.pdf', shortFileName: 'Soal_UTS_Collab_Comp.pdf', statusTerbit: 'UTS Terbit (1 File)', durasi: 90, toleransi: 15, jadwal: 'Kamis, 22 Okt 2026, 08:00 - 09:30', antiTabSwitch: true, maxViolations: 3, requireCamera: true, restrictLabIp: true, sessionLocked: false, readyStatus: 'Siap' },
            { id: 'EXM-UAS-SI5A', courseId: 'SI-5A', jenis: 'UAS - Ganjil 2026/2027', fileName: 'Draft_Soal_UAS_Collab_Comp.pdf', shortFileName: 'Draft_Soal_UAS_Collab.pdf', statusTerbit: 'UAS Draft (1 File)', durasi: 120, toleransi: 15, jadwal: 'Kamis, 17 Des 2026, 08:00 - 10:00', antiTabSwitch: true, maxViolations: 3, requireCamera: true, restrictLabIp: false, sessionLocked: false, readyStatus: 'Terjadwal' },
            { id: 'EXM-UTS-TI3B', courseId: 'TI-3B', jenis: 'UTS - Ganjil 2026/2027', fileName: 'Soal_UTS_BasisData_Lanjut.pdf', shortFileName: 'Soal_UTS_BasisData.pdf', statusTerbit: 'UTS Terbit (1 File)', durasi: 90, toleransi: 10, jadwal: 'Jumat, 23 Okt 2026, 10:00 - 11:30', antiTabSwitch: true, maxViolations: 3, requireCamera: true, restrictLabIp: true, sessionLocked: false, readyStatus: 'Siap' },
        ],
        notifications: [
            { id: 'NTF-01', title: '4 Pengajuan Izin / Sakit Baru', message: 'Aditya Pratama, Rani Wijaya, Andi Saputra, dan Rizky Ramadhan menunggu verifikasi surat keterangan.', time: '5 menit lalu', read: false, route: '/dosen-pengajar/presensi' },
            { id: 'NTF-02', title: '32/35 Jawaban Tugas Sesi 6 Terkumpul', message: 'Collaborative Computing (SI-5A): 2 mahasiswa menunggu penilaian tugas.', time: '25 menit lalu', read: false, route: '/dosen-pengajar/materi-tugas' },
            { id: 'NTF-03', title: 'Kesiapan Sesi UTS Terverifikasi', message: 'Soal_UTS_Collab_Comp_2026.pdf siap untuk jadwal Kamis, 22 Okt 2026 (08:00 - 09:30).', time: '1 jam lalu', read: false, route: '/dosen-pengajar/ujian' },
        ],
        securityLogs: [
            { label: 'Terakhir login via Google Account', detail: 'Hari ini, 08:15 WIB (Chrome - Windows, Bogor, ID)' },
            { label: 'Penggantian Password Terakhir',     detail: '12 Sep 2026 via Verifikasi OTP Gmail' },
            { label: 'Perubahan Profil Terakhir',         detail: '01 Okt 2026 (Update No. Telepon)' },
        ],
    };
}

class DosenPengajarStore {
    constructor() {
        this.state = this.loadLocal() || createFallbackState();
        this.listeners = new Set();
        this.searchQuery = '';
        this.ready = false;

        window.addEventListener('storage', (e) => {
            if (e.key === STORAGE_KEY && e.newValue) {
                try {
                    this.state = JSON.parse(e.newValue);
                    this.notify();
                } catch (_) {
                    // ignore malformed storage
                }
            }
        });
    }

    loadLocal() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) return null;
            const parsed = JSON.parse(raw);
            if (parsed && Array.isArray(parsed.students) && Array.isArray(parsed.courses)) {
                return parsed;
            }
        } catch (_) {
            // ignore
        }
        return null;
    }

    saveLocal() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(this.state));
        } catch (_) {
            // ignore
        }
    }

    async init() {
        try {
            const res = await fetch('/api/dosen-pengajar/bootstrap', {
                headers: { Accept: 'application/json' },
            });
            if (res.ok) {
                const json = await res.json();
                if (json?.success && json?.data) {
                    const local = this.loadLocal();
                    this.state = local ? { ...json.data, ...local } : json.data;
                    this.saveLocal();
                }
            }
        } catch (_) {
            // fallback to localStorage / default
        }
        this.ready = true;
        this.notify();
    }

    async syncToServer(auditAction = '', auditDetail = '') {
        try {
            await fetch('/api/dosen-pengajar/sync', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: JSON.stringify({
                    state: this.state,
                    auditAction,
                    auditDetail,
                }),
            });
        } catch (_) {
            // offline safe
        }
    }

    commit(auditAction = '', auditDetail = '') {
        this.saveLocal();
        this.notify();
        this.syncToServer(auditAction, auditDetail);
    }

    subscribe(fn) {
        this.listeners.add(fn);
        return () => this.listeners.delete(fn);
    }

    notify() {
        const metrics = this.getMetrics();
        this.listeners.forEach((fn) => {
            try {
                fn(this.state, metrics, this.searchQuery);
            } catch (err) {
                console.error('DosenPengajarStore subscriber error:', err);
            }
        });
    }

    getState() {
        return this.state;
    }

    getSearch() {
        return this.searchQuery;
    }

    setSearch(q) {
        this.searchQuery = (q || '').trim();
        this.notify();
    }

    getActiveCourseId() {
        return this.state.activeCourse || 'SI-5A';
    }

    setActiveCourse(courseId) {
        if (this.state.courses.some((c) => c.id === courseId)) {
            this.state.activeCourse = courseId;
            this.commit();
        }
    }

    getCourse(courseId = null) {
        const id = courseId || this.getActiveCourseId();
        return this.state.courses.find((c) => c.id === id) || this.state.courses[0];
    }

    getCourseStudents(courseId = null) {
        const id = courseId || this.getActiveCourseId();
        return this.state.students.filter((s) => s.courseId === id);
    }

    calcFinalScore(grades, weights) {
        const g = grades || {};
        const w = weights || { keaktifan: 10, tugas: 25, uts: 30, uas: 35 };
        return (
            Number(g.keaktifan || 0) * (Number(w.keaktifan || 0) / 100) +
            Number(g.tugas || 0) * (Number(w.tugas || 0) / 100) +
            Number(g.uts || 0) * (Number(w.uts || 0) / 100) +
            Number(g.uas || 0) * (Number(w.uas || 0) / 100)
        );
    }

    calcGrade(score) {
        const s = Number(score || 0);
        if (s >= 85) return 'A';
        if (s >= 83) return 'A-';
        if (s >= 80) return 'B+';
        if (s >= 75) return 'B';
        if (s >= 70) return 'B-';
        if (s >= 65) return 'C+';
        if (s >= 60) return 'C';
        if (s >= 50) return 'D';
        return 'E';
    }

    getCourseStats(courseId = null) {
        const course = this.getCourse(courseId);
        const list = this.getCourseStudents(course.id);
        const weights = course.weights || { keaktifan: 10, tugas: 25, uts: 30, uas: 35 };

        // Baseline adjustments vs initial managed records so initial metrics match screenshots cleanly
        const defaultCourse = createFallbackState().courses.find((c) => c.id === course.id) || course;
        const defaultList = createFallbackState().students.filter((s) => s.courseId === course.id);

        let avgFinal = Number(course.baselineAvg || 81.4);
        if (list.length > 0 && defaultList.length > 0) {
            const curSum = list.reduce((acc, s) => acc + this.calcFinalScore(s.grades, weights), 0);
            const defSum = defaultList.reduce((acc, s) => acc + this.calcFinalScore(s.grades, defaultCourse.weights), 0);
            const deltaAvg = (curSum - defSum) / list.length;
            avgFinal = Math.max(0, Math.min(100, Number((course.baselineAvg + deltaAvg).toFixed(1))));
        }

        let presentCount = Number(course.baselinePresent || 32);
        let sickCount = Number(course.baselineSick || 2);
        let permitCount = Number(course.baselinePermit || 1);

        if (list.length > 0 && defaultList.length > 0) {
            const countStatus = (arr, st) => arr.filter((x) => x.todayStatus === st).length;
            presentCount = Math.max(0, Math.min(course.enrolledTotal, course.baselinePresent + (countStatus(list, 'Hadir') - countStatus(defaultList, 'Hadir'))));
            sickCount = Math.max(0, course.baselineSick + (countStatus(list, 'Sakit') - countStatus(defaultList, 'Sakit')));
            permitCount = Math.max(0, course.baselinePermit + (countStatus(list, 'Izin') - countStatus(defaultList, 'Izin')));
        }

        const totalAttSessions = list.reduce((acc, s) => acc + s.attendance.h + s.attendance.s + s.attendance.i + s.attendance.a, 0);
        const totalPresentSessions = list.reduce((acc, s) => acc + s.attendance.h, 0);
        const defTotalSessions = defaultList.reduce((acc, s) => acc + s.attendance.h + s.attendance.s + s.attendance.i + s.attendance.a, 0);
        const defPresentSessions = defaultList.reduce((acc, s) => acc + s.attendance.h, 0);

        let attPct = Number(course.baselineAttPct || 94.2);
        if (totalAttSessions > 0 && defTotalSessions > 0) {
            const curRatio = (totalPresentSessions / totalAttSessions) * 100;
            const defRatio = (defPresentSessions / defTotalSessions) * 100;
            attPct = Math.max(0, Math.min(100, Number((course.baselineAttPct + (curRatio - defRatio) * 0.4).toFixed(1))));
        }

        const pendingLeaves = this.state.leaveRequests.filter((l) => l.status === 'pending' && (!courseId || l.courseId === course.id)).length;
        const bapsForCourse = this.state.bapReports.filter((b) => b.courseId === course.id);

        return {
            course,
            enrolledTotal: course.enrolledTotal,
            presentCount,
            sickCount,
            permitCount,
            attPct,
            avgFinal,
            avgGrade: this.calcGrade(avgFinal),
            bapFilled: course.bapFilled,
            bapTotal: course.bapTotal,
            latestBap: bapsForCourse[0] || this.state.bapReports[0],
            pendingLeaves,
        };
    }

    getMetrics() {
        const totalCourses = this.state.courses.length;
        const totalStudents = this.state.courses.reduce((acc, c) => acc + Number(c.enrolledTotal || 0), 0);
        const todayClasses = this.state.schedules.filter((s) => s.isToday).length;
        const pendingLeaves = this.state.leaveRequests.filter((l) => l.status === 'pending').length;
        const unreadNotifications = this.state.notifications.filter((n) => !n.read).length;

        const si5aStats = this.getCourseStats('SI-5A');
        const activeStats = this.getCourseStats(this.getActiveCourseId());
        const weeklySks = this.state.courses.slice(0, 4).reduce((acc, c) => acc + Number(c.sks || 3), 0); // 12 SKS / Minggu

        return {
            todayClasses,
            totalCourses,
            totalStudents,
            pendingLeaves,
            unreadNotifications,
            avgAttendanceGlobal: si5aStats.attPct,
            weeklySks,
            activeStats,
            si5aStats,
        };
    }

    nowTimestamp() {
        const d = new Date();
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const dd = String(d.getDate()).padStart(2, '0');
        const mm = months[d.getMonth()];
        const yyyy = d.getFullYear();
        const hh = String(d.getHours()).padStart(2, '0');
        const min = String(d.getMinutes()).padStart(2, '0');
        return `${dd} ${mm} ${yyyy}, ${hh}:${min}`;
    }

    pushNotification(title, message, route = '/dosen-pengajar/dashboard') {
        const id = 'NTF-' + Date.now();
        this.state.notifications.unshift({
            id,
            title,
            message,
            time: 'Baru saja',
            read: false,
            route,
        });
        if (this.state.notifications.length > 12) {
            this.state.notifications = this.state.notifications.slice(0, 12);
        }
    }

    pushSecurityLog(label, detail) {
        this.state.securityLogs.unshift({ label, detail });
        if (this.state.securityLogs.length > 8) {
            this.state.securityLogs = this.state.securityLogs.slice(0, 8);
        }
    }

    markNotificationRead(id) {
        const n = this.state.notifications.find((item) => item.id === id);
        if (n) {
            n.read = true;
            this.commit();
        }
    }

    markAllNotificationsRead() {
        this.state.notifications.forEach((n) => { n.read = true; });
        this.commit();
    }

    // =========================================================================
    // DOMAIN ACTIONS (CROSS-PAGE SYNCHRONIZED)
    // =========================================================================

    processLeaveRequest(leaveId, decision) {
        const req = this.state.leaveRequests.find((l) => l.id === leaveId);
        if (!req || req.status !== 'pending') return;

        req.status = decision === 'approved' ? 'approved' : 'rejected';
        const stu = this.state.students.find((s) => s.nim === req.nim && s.courseId === req.courseId);

        if (stu) {
            if (decision === 'approved') {
                if (stu.todayStatus === 'Hadir') stu.attendance.h = Math.max(0, stu.attendance.h - 1);
                if (stu.todayStatus === 'Alpa') stu.attendance.a = Math.max(0, stu.attendance.a - 1);
                if (req.jenis === 'Sakit') {
                    if (stu.todayStatus !== 'Sakit') stu.attendance.s += 1;
                    stu.todayStatus = 'Sakit';
                    stu.todayNote = `Sakit (${req.file} - Disetujui)`;
                } else {
                    if (stu.todayStatus !== 'Izin') stu.attendance.i += 1;
                    stu.todayStatus = 'Izin';
                    stu.todayNote = `${req.alasan} (Disetujui)`;
                }
            } else {
                stu.todayStatus = 'Alpa';
                stu.todayNote = `Pengajuan ${req.jenis} ditolak`;
                stu.attendance.a += 1;
            }
        }

        const label = decision === 'approved' ? `Disetujui (${req.jenis})` : 'Ditolak';
        this.pushNotification(
            `Verifikasi ${req.jenis}: ${req.nama}`,
            `Pengajuan ${req.jenis} mahasiswa ${req.nama} (${req.nim}) telah ${label.toLowerCase()}.`,
            '/dosen-pengajar/presensi'
        );
        this.commit('verify_leave', `${req.nim} ${label}`);
        this.toast(
            `Pengajuan ${label}`,
            `${req.nama} (${req.nim}) berhasil diperbarui dan disinkronkan ke daftar presensi.`,
            decision === 'approved' ? 'success' : 'warning'
        );
    }

    updateStudentAttendance(studentId, newStatus, customNote = '') {
        const stu = this.state.students.find((s) => s.id === Number(studentId));
        if (!stu) return;

        const oldStatus = stu.todayStatus;
        if (oldStatus === newStatus && !customNote) return;

        const decKey = { Hadir: 'h', Sakit: 's', Izin: 'i', Alpa: 'a' }[oldStatus];
        const incKey = { Hadir: 'h', Sakit: 's', Izin: 'i', Alpa: 'a' }[newStatus];
        if (decKey && stu.attendance[decKey] > 0) stu.attendance[decKey] -= 1;
        if (incKey) stu.attendance[incKey] += 1;

        stu.todayStatus = newStatus;
        if (customNote) {
            stu.todayNote = customNote;
        } else {
            stu.todayNote = {
                Hadir: 'Tepat Waktu',
                Sakit: 'Sakit (Surat Terlampir)',
                Izin: 'Izin Kegiatan Akademik',
                Alpa: 'Tanpa Keterangan',
            }[newStatus] || 'Tepat Waktu';
        }

        this.commit('update_attendance', `${stu.nim} -> ${newStatus}`);
        this.toast('Status Presensi Diperbarui', `${stu.nama} ditandai sebagai ${newStatus}.`, 'success');
    }

    saveAttendanceSession(courseId, pertemuanLabel) {
        const course = this.getCourse(courseId);
        this.pushNotification(
            `Presensi ${course.id} Tersimpan`,
            `Rekap presensi ${course.nama} (${pertemuanLabel}) telah disimpan dan disinkronkan.`,
            '/dosen-pengajar/presensi'
        );
        this.commit('save_attendance_session', `${course.id} ${pertemuanLabel}`);
        this.toast('Presensi Tersimpan', `Data presensi ${course.nama} (${pertemuanLabel}) berhasil disimpan.`, 'success');
    }

    addBapReport({ courseId, pertemuan, tanggal, materi, hadir, metode, catatan }) {
        const course = this.getCourse(courseId);
        const newId = 'BAP-' + Date.now();
        this.state.bapReports.unshift({
            id: newId,
            courseId: course.id,
            pertemuan: Number(pertemuan),
            tanggal: tanggal || this.state.todayLabel.replace('Kamis, ', ''),
            materi,
            hadir: Number(hadir || course.baselinePresent),
            total: course.enrolledTotal,
            metode: metode || 'Tatap Muka',
            catatan: catatan || '-',
            status: 'Terverifikasi',
        });
        course.bapFilled = Math.min(course.bapTotal, Number(course.bapFilled) + 1);

        this.pushNotification(
            `Laporan BAP Pertemuan ${pertemuan}`,
            `Berita Acara Perkuliahan ${course.nama} (${course.id}) tercatat untuk Audit Mutu Prodi.`,
            '/dosen-pengajar/mata-kuliah'
        );
        this.commit('create_bap', `${course.id} Pertemuan ${pertemuan}`);
        this.toast('Laporan BAP Tersimpan', `BAP Pertemuan ${pertemuan} (${course.nama}) berhasil dicatat.`, 'success');
    }

    submitAvailability({ days, timeRange, prefOffline, prefHybrid, note }) {
        const av = this.state.availability;
        av.days = days && days.length ? days : ['Senin', 'Selasa', 'Kamis'];
        av.timeRange = timeRange || av.timeRange;
        av.prefOffline = !!prefOffline;
        av.prefHybrid = !!prefHybrid;
        av.note = note || '';
        av.slotsSubmitted = av.days.length;
        av.approvalStatus = 'Menunggu Review Kaprodi';

        const modeLabel = prefOffline && prefHybrid
            ? 'Offline & Hybrid / Lab'
            : prefHybrid ? 'Hybrid / Lab Praktikum' : 'Tatap Muka (Offline)';

        av.slots = av.days.map((hari, idx) => ({
            id: 'AV-' + (idx + 1),
            hari,
            jam: av.timeRange,
            mode: modeLabel,
            status: 'Diajukan ke Kaprodi',
        }));

        this.pushNotification(
            'Pengajuan Ketersediaan Mengajar',
            `${av.slotsSubmitted} slot hari (${av.days.join(', ')}) telah dikirim ke Kaprodi.`,
            '/dosen-pengajar/jadwal-ketersediaan'
        );
        this.commit('submit_availability', av.days.join(','));
        this.toast('Pengajuan Terkirim', 'Slot ketersediaan waktu mengajar berhasil dikirim ke Kaprodi.', 'success');
    }

    updateScheduleStatus(scheduleId, status) {
        const sch = this.state.schedules.find((s) => s.id === scheduleId);
        if (!sch) return;
        sch.status = status;
        this.commit('update_schedule_status', `${sch.kelas} -> ${status}`);
        this.toast('Status Jadwal Diperbarui', `${sch.mataKuliah} (${sch.kelas}) kini berstatus ${status}.`, 'info');
    }

    addMaterial({ courseId, pertemuan, judul, tipe, file, ukuran }) {
        const course = this.getCourse(courseId);
        this.state.materials.unshift({
            id: 'MAT-' + Date.now(),
            courseId: course.id,
            pertemuan: pertemuan || 'Pertemuan 7',
            judul,
            tipe: tipe || 'PDF Slide',
            file: file || 'Materi_Kuliah.pdf',
            ukuran: ukuran || '2.1 MB',
            tanggal: '15 Okt 2026',
            unduhan: 0,
        });
        this.pushNotification(
            `Materi Baru: ${course.id}`,
            `${judul} telah diunggah ke halaman Materi & Tugas.`,
            '/dosen-pengajar/materi-tugas'
        );
        this.commit('upload_material', `${course.id}: ${judul}`);
        this.toast('Materi Diunggah', `${judul} berhasil dipublikasikan ke mahasiswa.`, 'success');
    }

    addAssignment({ courseId, sesi, judul, deadline }) {
        const course = this.getCourse(courseId);
        this.state.assignments.unshift({
            id: 'TGS-' + Date.now(),
            courseId: course.id,
            sesi: sesi || 'Sesi 7',
            judul,
            deadline: deadline || '22 Okt 2026, 23:59',
            submitted: 0,
            total: course.enrolledTotal,
            status: 'Aktif',
        });
        this.pushNotification(
            `Tugas Baru: ${course.nama}`,
            `${sesi}: ${judul} dibuka hingga ${deadline}.`,
            '/dosen-pengajar/materi-tugas'
        );
        this.commit('create_assignment', `${course.id}: ${judul}`);
        this.toast('Tugas Dibuat', `Penugasan ${sesi} untuk kelas ${course.id} berhasil dipublikasikan.`, 'success');
    }

    updateStudentGrades(studentId, patchGrades) {
        const stu = this.state.students.find((s) => s.id === Number(studentId));
        if (!stu) return;

        ['keaktifan', 'tugas', 'uts', 'uas'].forEach((k) => {
            if (patchGrades[k] !== undefined && patchGrades[k] !== null && patchGrades[k] !== '') {
                const v = Math.max(0, Math.min(100, Number(patchGrades[k])));
                if (!Number.isNaN(v)) stu.grades[k] = v;
            }
        });
        if (patchGrades.tugas !== undefined) {
            stu.taskStatus = 'Dinilai';
        }

        const course = this.getCourse(stu.courseId);
        const finalScore = this.calcFinalScore(stu.grades, course.weights);
        const grade = this.calcGrade(finalScore);

        this.commit('update_grade', `${stu.nim} -> ${finalScore.toFixed(2)} (${grade})`);
        this.toast('Nilai Diperbarui', `${stu.nama}: Nilai Akhir ${finalScore.toFixed(2)} (${grade}).`, 'success');
    }

    updateCourseWeights(courseId, newWeights) {
        const course = this.getCourse(courseId);
        const total = Number(newWeights.keaktifan) + Number(newWeights.tugas) + Number(newWeights.uts) + Number(newWeights.uas);
        if (total !== 100) {
            this.toast('Total Bobot Harus 100%', `Total bobot saat ini ${total}%. Sesuaikan komponen hingga 100%.`, 'warning');
            return false;
        }
        course.weights = {
            keaktifan: Number(newWeights.keaktifan),
            tugas: Number(newWeights.tugas),
            uts: Number(newWeights.uts),
            uas: Number(newWeights.uas),
        };
        this.pushNotification(
            `Bobot Nilai ${course.id} Diperbarui`,
            `Tugas ${course.weights.tugas}%, UTS ${course.weights.uts}%, UAS ${course.weights.uas}%, Keaktifan ${course.weights.keaktifan}%.`,
            '/dosen-pengajar/penilaian'
        );
        this.commit('update_weights', `${course.id}: ${JSON.stringify(course.weights)}`);
        this.toast('Bobot Diterapkan', `Kalkulasi otomatis nilai akhir ${course.nama} berhasil diperbarui.`, 'success');
        return true;
    }

    uploadExamFile({ courseId, jenis, fileName, jadwal, durasi }) {
        const course = this.getCourse(courseId);
        let exam = this.state.exams.find((e) => e.courseId === course.id && e.jenis === jenis);
        if (!exam) {
            exam = {
                id: 'EXM-' + Date.now(),
                courseId: course.id,
                jenis,
                fileName: fileName || `Soal_${course.id}.pdf`,
                shortFileName: fileName || `Soal_${course.id}.pdf`,
                statusTerbit: `${jenis.split(' ')[0]} Terbit (1 File)`,
                durasi: Number(durasi || 90),
                toleransi: 15,
                jadwal: jadwal || 'Kamis, 22 Okt 2026, 08:00 - 09:30',
                antiTabSwitch: true,
                maxViolations: 3,
                requireCamera: true,
                restrictLabIp: true,
                sessionLocked: false,
                readyStatus: 'Siap',
            };
            this.state.exams.push(exam);
        } else {
            exam.fileName = fileName || exam.fileName;
            exam.shortFileName = fileName ? fileName.slice(0, 26) : exam.shortFileName;
            exam.jadwal = jadwal || exam.jadwal;
            exam.durasi = Number(durasi || exam.durasi);
            exam.statusTerbit = `${jenis.split(' ')[0]} Terbit (1 File)`;
            exam.readyStatus = 'Siap';
        }
        this.pushNotification(
            `Soal Ujian Diunggah (${course.id})`,
            `${exam.fileName} terverifikasi untuk ${jenis}.`,
            '/dosen-pengajar/ujian'
        );
        this.commit('upload_exam', `${course.id} ${exam.fileName}`);
        this.toast('Soal Ujian Terbit', `${exam.fileName} berhasil diunggah dan siap diujikan.`, 'success');
    }

    updateExamRules(examId, rules) {
        const exam = this.state.exams.find((e) => e.id === examId);
        if (!exam) return;
        Object.assign(exam, rules);
        this.pushNotification(
            `Aturan Ujian ${exam.courseId} Disimpan`,
            `Durasi ${exam.durasi} Menit • ${exam.antiTabSwitch ? 'Anti-Tab Switch Aktif' : 'Anti-Tab Nonaktif'}${exam.sessionLocked ? ' • Sesi Dikunci' : ''}.`,
            '/dosen-pengajar/ujian'
        );
        this.commit('update_exam_rules', exam.id);
        this.toast('Aturan Ujian Disimpan', 'Konfigurasi proctoring & kunci sesi ujian berhasil diterapkan.', 'success');
    }

    updateProfile(patch) {
        Object.assign(this.state.profile, patch);
        if (patch.fullName) {
            this.state.profile.name = patch.fullName.split(',')[0].trim() || 'Dosen Pengajar';
        }
        this.pushSecurityLog('Perubahan Profil Terbaru', `${this.nowTimestamp()} (Pembaruan Data Dosen)`);
        this.commit('update_profile', this.state.profile.fullName);
        this.toast('Profil Disimpan', 'Data pribadi & kepegawaian dosen berhasil diperbarui.', 'success');
    }

    async resetDemoData() {
        localStorage.removeItem(STORAGE_KEY);
        this.state = createFallbackState();
        try {
            await fetch('/api/dosen-pengajar/reset', {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': getCsrfToken() },
            });
        } catch (_) {
            // ignore
        }
        this.saveLocal();
        this.notify();
        this.toast('Data Direset', 'Seluruh data simulasi Dosen Pengajar dikembalikan ke kondisi awal.', 'info');
    }

    openPrintReport(title, columns, rows) {
        const win = window.open('', '_blank', 'width=960,height=700');
        if (!win) {
            this.toast('Popup Diblokir', 'Izinkan popup browser untuk melihat pratinjau cetak / PDF.', 'warning');
            return;
        }
        const ths = columns.map((c) => `<th>${this.esc(c)}</th>`).join('');
        const trs = rows.map((r) => `<tr>${r.map((cell) => `<td>${this.esc(cell)}</td>`).join('')}</tr>`).join('');
        win.document.write(`
            <!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>${this.esc(title)} - SI-AKAD</title>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; color: #1e293b; padding: 32px; }
                .head { display:flex; justify-content:space-between; border-bottom: 3px solid #854d0e; padding-bottom: 14px; margin-bottom: 18px; }
                h1 { margin: 0 0 4px; font-size: 19px; color: #0f172a; }
                .sub { font-size: 12px; color: #64748b; }
                table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 10px; }
                th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
                th { background: #f8fafc; font-weight: 700; }
                .sign { margin-top: 32px; text-align: right; font-size: 12px; }
                .space { height: 52px; }
                @media print { .no-print { display: none; } }
            </style></head><body>
            <div class="head">
                <div><h1>SI-AKAD — Institut Informatika & Komputer</h1><div class="sub">${this.esc(title)} | Semester ${this.esc(this.state.semester)}</div></div>
                <div style="text-align:right;font-size:12px;"><div>Dicetak: ${this.esc(this.nowTimestamp())}</div><div>NIDN: ${this.esc(this.state.profile.nidn)}</div></div>
            </div>
            <table><thead><tr>${ths}</tr></thead><tbody>${trs}</tbody></table>
            <div class="sign"><div>Dosen Pengampu Mata Kuliah,</div><div class="space"></div><strong>${this.esc(this.state.profile.fullName)}</strong><br>NIDN ${this.esc(this.state.profile.nidn)}</div>
            <div class="no-print" style="margin-top:22px;text-align:center;"><button onclick="window.print()" style="padding:9px 20px;background:#854d0e;color:#fff;border:none;border-radius:8px;font-weight:700;cursor:pointer;">Cetak / Simpan sebagai PDF</button></div>
            </body></html>
        `);
        win.document.close();
    }

    esc(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    toast(title, message, variant = 'success') {
        const container = document.getElementById('dp-toast-container');
        if (!container) return;
        const colors = {
            success: { bg: '#ecfdf5', border: '#10b981', text: '#065f46', icon: '✓' },
            warning: { bg: '#fffbeb', border: '#f59e0b', text: '#92400e', icon: '!' },
            danger:  { bg: '#fef2f2', border: '#ef4444', text: '#991b1b', icon: '✕' },
            info:    { bg: '#eff6ff', border: '#3b82f6', text: '#1e40af', icon: 'i' },
        };
        const c = colors[variant] || colors.info;
        const el = document.createElement('div');
        el.style.cssText = `background:${c.bg}; border:1px solid ${c.border}; color:${c.text}; padding:12px 14px; border-radius:10px; box-shadow:0 10px 25px rgba(15,23,42,0.12); display:flex; align-items:flex-start; gap:10px; min-width:290px; max-width:390px; transition:all .25s ease; pointer-events:auto;`;
        el.innerHTML = `
            <span style="width:22px;height:22px;border-radius:50%;background:${c.border};color:#fff;font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;">${c.icon}</span>
            <div style="flex:1;min-width:0;">
                <div style="font-size:12.5px;font-weight:800;line-height:1.25;">${this.esc(title)}</div>
                <div style="font-size:11.5px;opacity:0.92;margin-top:2px;line-height:1.35;">${this.esc(message)}</div>
            </div>
        `;
        container.appendChild(el);
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transform = 'translateX(16px)';
            setTimeout(() => el.remove(), 260);
        }, 3800);
    }
}

window.DosenPengajarApp = new DosenPengajarStore();
export default window.DosenPengajarApp;
