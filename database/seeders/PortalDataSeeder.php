<?php

namespace Database\Seeders;

use App\Models\AcademicAdvisor;
use App\Models\AcademicCalendarEvent;
use App\Models\AcademicYear;
use App\Models\AdvisorPreference;
use App\Models\AdvisorReport;
use App\Models\KrsKhs;
use App\Models\KrsPeriod;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentEnrollment;
use App\Models\StudentInvoice;
use App\Models\StudentLeaveRequest;
use App\Models\StudentPayment;
use App\Models\StudentPreference;
use App\Models\StudentStatus;
use App\Models\StudentTask;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;

class PortalDataSeeder extends Seeder
{
    public function run(): void
    {
        $activeYear = AcademicYear::where('is_active', true)->first()
            ?? AcademicYear::first();

        $prodiTI = StudyProgram::where('name', 'like', '%Teknik Informatika%')->first() ?? StudyProgram::first();
        $prodiSI = StudyProgram::where('name', 'like', '%Sistem Informasi%')->first() ?? $prodiTI;

        $mahasiswaUsers = User::where('role', 'Mahasiswa')->get();
        $dosenWali = User::where('role', 'Dosen Wali')->first();
        $dosenPengajar = User::where('role', 'Dosen Pengajar')->first();

        // 1. Seed Lecturer profiles
        if ($dosenWali) {
            Lecturer::updateOrCreate(
                ['user_id' => $dosenWali->id],
                [
                    'study_program_id' => $prodiSI?->id,
                    'faculty_id'       => $prodiSI?->faculty_id,
                    'nidn'             => $dosenWali->npm ?: '0425097902',
                    'nip'              => '197909252008012001',
                    'name'             => $dosenWali->name,
                    'email'            => $dosenWali->email,
                    'phone'            => '081298765432',
                    'is_active'        => true,
                ]
            );

            AdvisorPreference::firstOrCreate(
                ['lecturer_id' => $dosenWali->id],
                [
                    'student_quota'         => 24,
                    'advising_room'         => 'Ruang Dosen Gedung FTI Lt. 2',
                    'online_consultation'   => true,
                    'krs_submission_notif'  => true,
                    'allow_student_message' => true,
                    'monthly_email_report'  => false,
                ]
            );

            if (AdvisorReport::where('lecturer_id', $dosenWali->id)->count() === 0) {
                AdvisorReport::create([
                    'lecturer_id'         => $dosenWali->id,
                    'academic_year_id'    => $activeYear?->id,
                    'title'               => 'Laporan Evaluasi Bimbingan Akademik Tengah Semester',
                    'academic_year_label' => 'Ganjil 2026/2027',
                    'angkatan'            => '2022',
                    'evaluated_count'     => $mahasiswaUsers->count(),
                    'notes'               => 'Seluruh mahasiswa bimbingan aktif mengikuti perkuliahan dengan rata-rata IPK di atas 3.40.',
                    'status'              => 'Terkirim',
                    'submitted_at'        => now()->subDays(5),
                ]);
            }
        }

        if ($dosenPengajar) {
            Lecturer::updateOrCreate(
                ['user_id' => $dosenPengajar->id],
                [
                    'study_program_id' => $prodiSI?->id,
                    'faculty_id'       => $prodiSI?->faculty_id,
                    'nidn'             => $dosenPengajar->npm ?: '0412088501',
                    'nip'              => '198504122015011002',
                    'name'             => $dosenPengajar->name,
                    'email'            => $dosenPengajar->email,
                    'phone'            => '081234567890',
                    'is_active'        => true,
                ]
            );
        }

        // 2. Pastikan KRS Period & Academic Calendar Events ada
        if ($activeYear && KrsPeriod::count() === 0) {
            KrsPeriod::create([
                'academic_year_id' => $activeYear->id,
                'study_program_id' => $prodiSI?->id,
                'name'             => 'Pengisian KRS Semester Ganjil 2026/2027',
                'start_date'       => now()->subDays(10)->toDateString(),
                'end_date'         => now()->addDays(20)->toDateString(),
                'is_open'          => true,
                'auto_by_date'     => true,
                'allow_revision'   => true,
            ]);
        }

        if ($activeYear && AcademicCalendarEvent::whereDate('end_date', '>=', now()->toDateString())->count() === 0) {
            AcademicCalendarEvent::create([
                'academic_year_id' => $activeYear->id,
                'title'            => 'Bimbingan KRS & Konsultasi Akademik',
                'event_type'       => 'Akademik',
                'start_date'       => now()->toDateString(),
                'end_date'         => now()->addDays(14)->toDateString(),
                'description'      => 'Periode bimbingan KRS bersama Dosen Pembimbing Akademik',
                'is_public'        => true,
            ]);
            AcademicCalendarEvent::create([
                'academic_year_id' => $activeYear->id,
                'title'            => 'Periode Ujian Tengah Semester (UTS)',
                'event_type'       => 'Ujian',
                'start_date'       => now()->addDays(21)->toDateString(),
                'end_date'         => now()->addDays(28)->toDateString(),
                'description'      => 'Pelaksanaan UTS Semester Berjalan',
                'is_public'        => true,
            ]);
        }

        // 3. Seed Student profiles, advisor links, enrollments, grades, KHS, attendance, finance, preferences
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $todayMap = [
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
            'Sunday'    => 'Minggu',
        ];
        $todayIndo = $todayMap[now()->format('l')] ?? 'Senin';
        $firstDay = in_array($todayIndo, $hariList) ? $todayIndo : 'Senin';

        $currentCourses = [
            ['kode' => 'SI501', 'nama' => 'Collaborative Computing',      'sks' => 3, 'kelas' => 'SI-5A', 'dosen' => 'Dr. Ir. Budi Santoso, M.T.',    'hari' => $firstDay, 'mulai' => '08:00', 'selesai' => '10:30', 'ruang' => 'Gedung SH - Lab C',     'type' => 'praktik'],
            ['kode' => 'TI302', 'nama' => 'Basis Data Lanjut',            'sks' => 3, 'kelas' => 'TI-3B', 'dosen' => 'Siti Rahmawati, S.Kom., M.Cs.', 'hari' => 'Selasa',  'mulai' => '10:30', 'selesai' => '13:00', 'ruang' => 'Gedung Utama - R.304',  'type' => 'teori'],
            ['kode' => 'SI503', 'nama' => 'Rekayasa Perangkat Lunak',     'sks' => 3, 'kelas' => 'SI-5A', 'dosen' => 'Dr. Ahmad Yani, M.T.',          'hari' => 'Rabu',    'mulai' => '13:00', 'selesai' => '15:30', 'ruang' => 'Gedung SH - R.202',     'type' => 'teori'],
            ['kode' => 'SI504', 'nama' => 'Arsitektur Enterprise',        'sks' => 3, 'kelas' => 'SI-5A', 'dosen' => 'Dr. Ir. Budi Santoso, M.T.',    'hari' => 'Kamis',   'mulai' => '08:00', 'selesai' => '10:30', 'ruang' => 'Gedung Utama - R.304',  'type' => 'teori'],
            ['kode' => 'SI505', 'nama' => 'Keamanan Sistem Informasi',    'sks' => 3, 'kelas' => 'SI-5A', 'dosen' => 'Dewi Lestari, M.T.',            'hari' => 'Jumat',   'mulai' => '09:00', 'selesai' => '11:30', 'ruang' => 'Online (Zoom)',         'type' => 'online'],
            ['kode' => 'SI506', 'nama' => 'Pemrograman Web Lanjut',       'sks' => 3, 'kelas' => 'SI-5A', 'dosen' => 'Eko Prasetyo, M.Kom.',          'hari' => $firstDay, 'mulai' => '13:00', 'selesai' => '15:30', 'ruang' => 'Gedung SH - Lab A',     'type' => 'praktik'],
        ];

        $pastCoursesSem4 = [
            ['kode' => 'SI401', 'nama' => 'Pemrograman Berorientasi Objek', 'sks' => 4, 'angka' => 4.00, 'huruf' => 'A',  'dosen' => 'Dr. Ir. Budi Santoso, M.T.'],
            ['kode' => 'SI402', 'nama' => 'Analisis & Perancangan Sistem',  'sks' => 3, 'angka' => 3.75, 'huruf' => 'A-', 'dosen' => 'Siti Rahmawati, S.Kom., M.Cs.'],
            ['kode' => 'SI403', 'nama' => 'Jaringan Komputer',              'sks' => 3, 'angka' => 3.50, 'huruf' => 'B+', 'dosen' => 'Dewi Lestari, M.T.'],
            ['kode' => 'SI404', 'nama' => 'Interaksi Manusia & Komputer',   'sks' => 3, 'angka' => 4.00, 'huruf' => 'A',  'dosen' => 'Dr. Ahmad Yani, M.T.'],
            ['kode' => 'SI405', 'nama' => 'Statistika & Probabilitas',      'sks' => 3, 'angka' => 3.50, 'huruf' => 'B+', 'dosen' => 'Eko Prasetyo, M.Kom.'],
        ];

        $pastCoursesSem3 = [
            ['kode' => 'SI301', 'nama' => 'Struktur Data & Algoritma',      'sks' => 4, 'angka' => 3.75, 'huruf' => 'A-', 'dosen' => 'Dr. Ir. Budi Santoso, M.T.'],
            ['kode' => 'SI302', 'nama' => 'Sistem Operasi',                 'sks' => 3, 'angka' => 3.50, 'huruf' => 'B+', 'dosen' => 'Dewi Lestari, M.T.'],
            ['kode' => 'SI303', 'nama' => 'Basis Data Dasar',               'sks' => 3, 'angka' => 4.00, 'huruf' => 'A',  'dosen' => 'Siti Rahmawati, S.Kom., M.Cs.'],
            ['kode' => 'SI304', 'nama' => 'Matematika Diskrit',             'sks' => 3, 'angka' => 3.50, 'huruf' => 'B+', 'dosen' => 'Eko Prasetyo, M.Kom.'],
        ];

        foreach ($mahasiswaUsers as $idx => $mhs) {
            if (str_starts_with($mhs->username ?? '', 'test.user.') || str_starts_with($mhs->username ?? '', 'import')) {
                continue;
            }

            $prodi = ($idx % 2 === 0) ? $prodiSI : $prodiTI;
            $nim = $mhs->npm ?: ('220101' . str_pad((string) $mhs->id, 4, '0', STR_PAD_LEFT));

            Student::updateOrCreate(
                ['user_id' => $mhs->id],
                [
                    'study_program_id' => $prodi?->id,
                    'academic_year_id' => $activeYear?->id,
                    'nim'              => $nim,
                    'name'             => $mhs->name,
                    'email'            => $mhs->email,
                    'phone'            => '08120000' . str_pad((string) $mhs->id, 4, '0', STR_PAD_LEFT),
                    'is_active'        => true,
                ]
            );

            if ($dosenWali && $activeYear) {
                AcademicAdvisor::updateOrCreate(
                    [
                        'lecturer_id' => $dosenWali->id,
                        'student_id'  => $mhs->id,
                    ],
                    [
                        'academic_year_id' => $activeYear->id,
                        'assigned_date'    => now()->toDateString(),
                        'is_active'        => true,
                        'notes'            => 'Bimbingan Akademik Angkatan 2022',
                    ]
                );
            }

            if (StudentStatus::where('student_id', $mhs->id)->count() === 0 && $activeYear) {
                StudentStatus::create([
                    'student_id'       => $mhs->id,
                    'academic_year_id' => $activeYear->id,
                    'status'           => 'Aktif',
                    'reason'           => 'Registrasi Semester Aktif',
                    'effective_date'   => now()->startOfMonth()->toDateString(),
                ]);
            }

            // Link krs_khs student_id if matching NIM exists
            KrsKhs::where('nim', $nim)->whereNull('student_id')->update(['student_id' => $mhs->id]);

            if (KrsKhs::where('student_id', $mhs->id)->where('type', 'KRS')->count() === 0) {
                KrsKhs::create([
                    'type'       => 'KRS',
                    'student_id' => $mhs->id,
                    'nim'        => $nim,
                    'nama'       => $mhs->name,
                    'prodi'      => $prodi?->name ?? 'Sistem Informasi',
                    'semester'   => 'Semester 5',
                    'sks'        => 18,
                    'status'     => $idx === 0 ? 'Disetujui' : 'Menunggu',
                ]);
            }

            if (KrsKhs::where('student_id', $mhs->id)->where('type', 'KHS')->count() === 0) {
                KrsKhs::create([
                    'type'       => 'KHS',
                    'student_id' => $mhs->id,
                    'nim'        => $nim,
                    'nama'       => $mhs->name,
                    'prodi'      => $prodi?->name ?? 'Sistem Informasi',
                    'semester'   => 'Semester 3',
                    'sks'        => 13,
                    'ipk'        => '3.69 / 3.65',
                    'status'     => 'Diterbitkan',
                ]);
                KrsKhs::create([
                    'type'       => 'KHS',
                    'student_id' => $mhs->id,
                    'nim'        => $nim,
                    'nama'       => $mhs->name,
                    'prodi'      => $prodi?->name ?? 'Sistem Informasi',
                    'semester'   => 'Semester 4',
                    'sks'        => 16,
                    'ipk'        => '3.78 / 3.72',
                    'status'     => 'Diterbitkan',
                ]);
            }

            // Enrollments (Current + History)
            if (StudentEnrollment::where('student_id', $mhs->id)->count() === 0) {
                foreach ($currentCourses as $c) {
                    StudentEnrollment::create([
                        'student_id'       => $mhs->id,
                        'academic_year_id' => $activeYear?->id,
                        'semester_label'   => 'Ganjil 2026/2027 (Sem 5)',
                        'kode_mk'          => $c['kode'],
                        'nama_mk'          => $c['nama'],
                        'sks'              => $c['sks'],
                        'kelas'            => $c['kelas'],
                        'dosen_name'       => $c['dosen'],
                        'hari'             => $c['hari'],
                        'jam_mulai'        => $c['mulai'],
                        'jam_selesai'      => $c['selesai'],
                        'ruangan'          => $c['ruang'],
                        'schedule_type'    => $c['type'],
                        'krs_status'       => 'Disetujui',
                        'nilai_angka'      => 3.75,
                        'nilai_huruf'      => 'A-',
                        'keaktifan_score'  => 90,
                        'tugas_score'      => 86,
                        'uts_score'        => 85,
                        'uas_score'        => 84,
                    ]);
                }

                foreach ($pastCoursesSem4 as $c) {
                    StudentEnrollment::create([
                        'student_id'       => $mhs->id,
                        'academic_year_id' => $activeYear?->id,
                        'semester_label'   => 'Genap 2025/2026 (Sem 4)',
                        'kode_mk'          => $c['kode'],
                        'nama_mk'          => $c['nama'],
                        'sks'              => $c['sks'],
                        'kelas'            => 'SI-4A',
                        'dosen_name'       => $c['dosen'],
                        'hari'             => 'Senin',
                        'jam_mulai'        => '08:00',
                        'jam_selesai'      => '10:30',
                        'ruangan'          => 'Gedung SH - R.201',
                        'schedule_type'    => 'teori',
                        'krs_status'       => 'Selesai',
                        'nilai_angka'      => $c['angka'],
                        'nilai_huruf'      => $c['huruf'],
                    ]);
                }

                foreach ($pastCoursesSem3 as $c) {
                    StudentEnrollment::create([
                        'student_id'       => $mhs->id,
                        'academic_year_id' => $activeYear?->id,
                        'semester_label'   => 'Ganjil 2025/2026 (Sem 3)',
                        'kode_mk'          => $c['kode'],
                        'nama_mk'          => $c['nama'],
                        'sks'              => $c['sks'],
                        'kelas'            => 'SI-3A',
                        'dosen_name'       => $c['dosen'],
                        'hari'             => 'Selasa',
                        'jam_mulai'        => '10:00',
                        'jam_selesai'      => '12:30',
                        'ruangan'          => 'Gedung Utama - R.202',
                        'schedule_type'    => 'teori',
                        'krs_status'       => 'Selesai',
                        'nilai_angka'      => $c['angka'],
                        'nilai_huruf'      => $c['huruf'],
                    ]);
                }
            }

            // Attendances
            if (StudentAttendance::where('student_id', $mhs->id)->count() === 0) {
                $statuses = ['Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Izin', 'Hadir', 'Sakit', 'Hadir', 'Hadir'];
                foreach ($statuses as $m => $st) {
                    StudentAttendance::create([
                        'student_id'     => $mhs->id,
                        'semester_label' => 'Ganjil 2026/2027 (Sem 5)',
                        'nama_mk'        => $currentCourses[$m % count($currentCourses)]['nama'],
                        'meeting_number' => $m + 1,
                        'date'           => now()->subDays(30 - ($m * 3))->toDateString(),
                        'status'         => $st,
                        'note'           => $st === 'Hadir' ? 'Tepat waktu' : 'Dengan keterangan',
                    ]);
                }
            }

            // Leave Requests
            if (StudentLeaveRequest::where('student_id', $mhs->id)->count() === 0) {
                StudentLeaveRequest::create([
                    'student_id'  => $mhs->id,
                    'course_name' => 'Collaborative Computing',
                    'tanggal'     => now()->subDays(5)->toDateString(),
                    'jenis'       => 'Izin',
                    'keterangan'  => 'Mengikuti kegiatan seminar mahasiswa tingkat fakultas',
                    'status'      => 'disetujui',
                ]);
            }

            // Tasks
            if (StudentTask::where('student_id', $mhs->id)->count() === 0) {
                StudentTask::create([
                    'student_id'   => $mhs->id,
                    'jenis'        => 'Tugas',
                    'nama_mk'      => 'Collaborative Computing',
                    'title'        => 'Studi Kasus: Distributed Git Workflow & Merge Conflict',
                    'deadline'     => now()->addDays(4)->translatedFormat('d M Y, 23:59'),
                    'is_submitted' => false,
                ]);
                StudentTask::create([
                    'student_id'   => $mhs->id,
                    'jenis'        => 'Kuis',
                    'nama_mk'      => 'Basis Data Lanjut',
                    'title'        => 'Optimasi Query & Indexing B-Tree',
                    'deadline'     => now()->addDays(7)->translatedFormat('d M Y, 23:59'),
                    'is_submitted' => false,
                ]);
            }

            // Invoices & Payments
            if (StudentInvoice::where('student_id', $mhs->id)->count() === 0) {
                $invPast = StudentInvoice::create([
                    'student_id'      => $mhs->id,
                    'invoice_no'      => 'INV-' . date('Y') . '-0' . $mhs->id . '01',
                    'title'           => 'UKT Semester Genap 2025/2026',
                    'semester'        => 'Genap 2025/2026',
                    'due_date'        => now()->subMonths(4)->toDateString(),
                    'original_amount' => 4500000,
                    'discount_amount' => 0,
                    'penalty_amount'  => 0,
                    'paid_amount'     => 4500000,
                    'total_amount'    => 0,
                    'status'          => 'Lunas',
                    'krs_locked'      => false,
                ]);

                StudentPayment::create([
                    'student_id'     => $mhs->id,
                    'invoice_id'     => $invPast->id,
                    'payment_no'     => 'PAY-' . date('Y') . '-0' . $mhs->id . '01',
                    'amount'         => 4500000,
                    'method'         => 'Mandiri Virtual Account',
                    'bank'           => 'Bank Mandiri',
                    'reference_code' => 'TRX-MDR-' . $mhs->id . '001',
                    'description'    => 'Pelunasan UKT Semester Genap 2025/2026',
                    'paid_at'        => now()->subMonths(4),
                    'status'         => 'verified',
                ]);

                StudentInvoice::create([
                    'student_id'      => $mhs->id,
                    'invoice_no'      => 'INV-' . date('Y') . '-0' . $mhs->id . '02',
                    'title'           => 'UKT & Praktikum Semester Ganjil 2026/2027',
                    'semester'        => 'Ganjil 2026/2027',
                    'due_date'        => now()->addDays(25)->toDateString(),
                    'original_amount' => 4500000,
                    'discount_amount' => 500000,
                    'penalty_amount'  => 0,
                    'paid_amount'     => 0,
                    'total_amount'    => 4000000,
                    'status'          => 'Belum Lunas',
                    'krs_locked'      => false,
                ]);
            }

            // Preferences
            StudentPreference::firstOrCreate(
                ['student_id' => $mhs->id],
                [
                    'phone'            => '08120000' . str_pad((string) $mhs->id, 4, '0', STR_PAD_LEFT),
                    'notif_email'      => true,
                    'notif_pengumuman' => true,
                    'notif_jadwal'     => true,
                    'tema'             => 'terang',
                    'ukuran_teks'      => 'sedang',
                    'verifikasi_login' => false,
                    'saldo'            => 5500000,
                ]
            );
        }
    }
}
