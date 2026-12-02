<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\PortalState;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class DosenPengajarDashboardController extends Controller
{
    private const SESSION_STATE_KEY = 'dosen_pengajar_portal_state_v1';

    // =========================================================================
    // WEB VIEW ROUTES (8 MENU TERINTEGRASI DOSEN PENGAJAR)
    // =========================================================================

    public function index()
    {
        return view('dosen-pengajar.dashboard');
    }

    public function jadwalKetersediaan()
    {
        return view('dosen-pengajar.jadwal-ketersediaan.index');
    }

    public function mataKuliah()
    {
        return view('dosen-pengajar.mata-kuliah.index');
    }

    public function materiTugas()
    {
        return view('dosen-pengajar.materi-tugas.index');
    }

    public function presensi()
    {
        return view('dosen-pengajar.presensi.index');
    }

    public function ujian()
    {
        return view('dosen-pengajar.ujian.index');
    }

    public function penilaian()
    {
        return view('dosen-pengajar.penilaian.index');
    }

    public function profil()
    {
        return view('dosen-pengajar.profil.index');
    }

    // Backward compatibility redirects for legacy routes
    public function jadwalKuliah()
    {
        return redirect()->route('dosen-pengajar.jadwal');
    }

    public function nilai()
    {
        return redirect()->route('dosen-pengajar.penilaian');
    }

    public function krs()
    {
        return redirect()->route('dosen-pengajar.mata-kuliah');
    }

    public function khs()
    {
        return redirect()->route('dosen-pengajar.penilaian');
    }

    public function dataAkademik()
    {
        return redirect()->route('dosen-pengajar.profil');
    }

    // =========================================================================
    // CENTRALIZED STATE & EXPORT API ENDPOINTS (/api/dosen-pengajar/...)
    // =========================================================================

    public function apiBootstrap(Request $request)
    {
        $user = Auth::user();
        $portalKey = 'dosen_pengajar_portal_' . ($user?->id ?? 'default');
        $record = PortalState::where('portal_key', $portalKey)->first();

        if (!$record || !is_array($record->state_json)) {
            $state = $this->buildDefaultState();
            $record = PortalState::updateOrCreate(
                ['portal_key' => $portalKey],
                ['user_id' => $user?->id, 'state_json' => $state]
            );
        } else {
            $state = $record->state_json;
        }

        if ($user) {
            $state['profile']['authUserId'] = $user->id;
            if (!empty($user->name) && $user->name !== 'Dosen Pengajar') {
                $state['profile']['name'] = $user->name;
            }
            if (!empty($user->email)) {
                $state['profile']['email'] = $user->email;
            }
            if (!empty($user->google_id)) {
                $state['profile']['googleConnected'] = true;
            }
        }

        return response()->json([
            'success' => true,
            'data'    => $state,
        ]);
    }

    public function apiSyncState(Request $request)
    {
        $payload = $request->input('state');
        if (!is_array($payload)) {
            return response()->json([
                'success' => false,
                'message' => 'Format state tidak valid.',
            ], 422);
        }

        $user = Auth::user();
        $portalKey = 'dosen_pengajar_portal_' . ($user?->id ?? 'default');

        PortalState::updateOrCreate(
            ['portal_key' => $portalKey],
            ['user_id' => $user?->id, 'state_json' => $payload]
        );

        $actionLog = (string) $request->input('auditAction', '');
        if ($user && $actionLog === 'update_profile' && isset($payload['profile'])) {
            $newName = trim((string) ($payload['profile']['fullName'] ?? $payload['profile']['name'] ?? ''));
            if ($newName !== '') {
                $user->name = $newName;
                $user->save();
            }
        }

        if ($actionLog !== '') {
            $this->safeAuditLog('DosenPengajar', $actionLog, (string) $request->input('auditDetail', ''));
        }

        return response()->json([
            'success' => true,
            'message' => 'State Dosen Pengajar tersinkronisasi ke database.',
        ]);
    }

    public function apiResetState(Request $request)
    {
        $user = Auth::user();
        $portalKey = 'dosen_pengajar_portal_' . ($user?->id ?? 'default');
        $state = $this->buildDefaultState();

        PortalState::updateOrCreate(
            ['portal_key' => $portalKey],
            ['user_id' => $user?->id, 'state_json' => $state]
        );

        return response()->json([
            'success' => true,
            'data'    => $state,
            'message' => 'Data portal Dosen Pengajar dikembalikan ke kondisi awal.',
        ]);
    }

    public function apiExport(Request $request, string $type)
    {
        $user = Auth::user();
        $portalKey = 'dosen_pengajar_portal_' . ($user?->id ?? 'default');
        $record = PortalState::where('portal_key', $portalKey)->first();
        $state = ($record && is_array($record->state_json)) ? $record->state_json : $this->buildDefaultState();
        $courseId = $request->query('course', 'SI-5A');

        $filename = match ($type) {
            'mahasiswa' => "daftar-mahasiswa-{$courseId}-" . date('Y-m-d') . '.csv',
            'presensi'  => "rekap-absensi-{$courseId}-" . date('Y-m-d') . '.csv',
            'nilai'     => "daftar-nilai-{$courseId}-" . date('Y-m-d') . '.csv',
            'ujian'     => "rekap-nilai-uts-{$courseId}-" . date('Y-m-d') . '.csv',
            'tugas'     => "rekap-tugas-{$courseId}-" . date('Y-m-d') . '.csv',
            'rps'       => "silabus-rps-{$courseId}-" . date('Y-m-d') . '.csv',
            default     => "laporan-akademik-dosen-" . date('Y-m-d') . '.csv',
        };

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $students = array_values(array_filter(
            $state['students'] ?? [],
            fn ($s) => ($s['courseId'] ?? 'SI-5A') === $courseId
        ));

        $course = null;
        foreach (($state['courses'] ?? []) as $c) {
            if (($c['id'] ?? '') === $courseId) {
                $course = $c;
                break;
            }
        }
        $weights = $course['weights'] ?? ['keaktifan' => 10, 'tugas' => 25, 'uts' => 30, 'uas' => 35];

        return response()->stream(function () use ($type, $students, $weights, $course, $courseId) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            if ($type === 'mahasiswa') {
                fputcsv($out, ['No', 'NIM', 'Nama Mahasiswa', 'Prodi / Angkatan', 'Kelas', 'Presensi (H/Total)', 'Status Keuangan', 'Nilai Sementara']);
                foreach ($students as $i => $s) {
                    $att = $s['attendance'] ?? ['h' => 6, 's' => 0, 'i' => 0, 'a' => 0];
                    $tot = max(1, ($att['h'] ?? 0) + ($att['s'] ?? 0) + ($att['i'] ?? 0) + ($att['a'] ?? 0));
                    $pct = round((($att['h'] ?? 0) / $tot) * 100);
                    $final = $this->calcFinalScore($s['grades'] ?? [], $weights);
                    $grade = $this->calcGrade($final);
                    fputcsv($out, [
                        $i + 1,
                        $s['nim'] ?? '',
                        $s['nama'] ?? '',
                        ($s['prodi'] ?? '') . ' (' . ($s['angkatan'] ?? '2022') . ')',
                        $courseId,
                        "{$att['h']} / {$tot} ({$pct}%)",
                        $s['keuangan'] ?? 'Lunas',
                        "{$grade} (" . number_format($final, 1) . ")",
                    ]);
                }
            } elseif ($type === 'presensi') {
                fputcsv($out, ['No', 'NIM', 'Nama Mahasiswa', 'Prodi', 'Hadir', 'Sakit', 'Izin', 'Alpa', 'Status Hari Ini', 'Keterangan']);
                foreach ($students as $i => $s) {
                    $att = $s['attendance'] ?? ['h' => 6, 's' => 0, 'i' => 0, 'a' => 0];
                    fputcsv($out, [
                        $i + 1,
                        $s['nim'] ?? '',
                        $s['nama'] ?? '',
                        $s['prodi'] ?? '',
                        $att['h'] ?? 0,
                        $att['s'] ?? 0,
                        $att['i'] ?? 0,
                        $att['a'] ?? 0,
                        $s['todayStatus'] ?? 'Hadir',
                        $s['todayNote'] ?? 'Tepat Waktu',
                    ]);
                }
            } elseif ($type === 'ujian') {
                fputcsv($out, ['No', 'NIM', 'Nama Mahasiswa', 'Waktu Kumpul', 'File Jawaban', 'Status Sesi', 'Nilai Ujian']);
                foreach ($students as $i => $s) {
                    fputcsv($out, [
                        $i + 1,
                        $s['nim'] ?? '',
                        $s['nama'] ?? '',
                        $s['examSubmittedAt'] ?? '22 Okt 2026, 09:15',
                        $s['examFile'] ?? ('UTS_' . ($s['nim'] ?? '') . '.pdf'),
                        $s['examStatus'] ?? 'Selesai',
                        ($s['grades']['uts'] ?? 0) . ' / 100',
                    ]);
                }
            } elseif ($type === 'tugas') {
                fputcsv($out, ['No', 'NIM', 'Nama Mahasiswa', 'File Jawaban Tugas', 'Waktu Unggah', 'Status', 'Nilai Tugas']);
                foreach ($students as $i => $s) {
                    fputcsv($out, [
                        $i + 1,
                        $s['nim'] ?? '',
                        $s['nama'] ?? '',
                        $s['taskFile'] ?? ('Tugas6_' . ($s['nim'] ?? '') . '.pdf'),
                        $s['taskSubmittedAt'] ?? '15 Okt 2026, 13:40',
                        $s['taskStatus'] ?? 'Terkumpul',
                        $s['grades']['tugas'] ?? 0,
                    ]);
                }
            } elseif ($type === 'rps') {
                fputcsv($out, ['Kode MK', 'Mata Kuliah', 'Kelas', 'SKS', 'Kurikulum', 'Pertemuan', 'Topik Perkuliahan']);
                $topics = [
                    'Kontrak Kuliah & Pengantar Collaborative Computing',
                    'Groupware & Computer-Supported Cooperative Work (CSCW)',
                    'Sinkronisasi Real-Time & Operational Transformation',
                    'CRDT & Distributed State Management',
                    'Git Workflow & Branching Strategy',
                    'Distributed Version Control & Team Workflow',
                    'Collaborative API & WebSockets Architecture',
                    'Ujian Tengah Semester (UTS)',
                ];
                foreach ($topics as $idx => $topic) {
                    fputcsv($out, [
                        $course['kode'] ?? 'SI501',
                        $course['nama'] ?? 'Collaborative Computing',
                        $courseId,
                        $course['sks'] ?? 3,
                        $course['kurikulum'] ?? '2022-MBKM',
                        'Pertemuan ' . ($idx + 1),
                        $topic,
                    ]);
                }
            } else {
                fputcsv($out, ['No', 'NIM', 'Nama Mahasiswa', "Keaktifan ({$weights['keaktifan']}%)", "Tugas ({$weights['tugas']}%)", "UTS ({$weights['uts']}%)", "UAS ({$weights['uas']}%)", 'Nilai Akhir', 'Grade']);
                foreach ($students as $i => $s) {
                    $g = $s['grades'] ?? ['keaktifan' => 0, 'tugas' => 0, 'uts' => 0, 'uas' => 0];
                    $final = $this->calcFinalScore($g, $weights);
                    $grade = $this->calcGrade($final);
                    fputcsv($out, [
                        $i + 1,
                        $s['nim'] ?? '',
                        $s['nama'] ?? '',
                        $g['keaktifan'] ?? 0,
                        $g['tugas'] ?? 0,
                        $g['uts'] ?? 0,
                        $g['uas'] ?? 0,
                        number_format($final, 2),
                        $grade,
                    ]);
                }
            }

            fclose($out);
        }, 200, $headers);
    }

    private function calcFinalScore(array $g, array $w): float
    {
        return (($g['keaktifan'] ?? 0) * (($w['keaktifan'] ?? 10) / 100))
            + (($g['tugas'] ?? 0) * (($w['tugas'] ?? 25) / 100))
            + (($g['uts'] ?? 0) * (($w['uts'] ?? 30) / 100))
            + (($g['uas'] ?? 0) * (($w['uas'] ?? 35) / 100));
    }

    private function calcGrade(float $score): string
    {
        if ($score >= 85) return 'A';
        if ($score >= 83) return 'A-';
        if ($score >= 80) return 'B+';
        if ($score >= 75) return 'B';
        if ($score >= 70) return 'B-';
        if ($score >= 65) return 'C+';
        if ($score >= 60) return 'C';
        if ($score >= 50) return 'D';
        return 'E';
    }

    private function safeAuditLog(string $module, string $action, string $description): void
    {
        try {
            if (class_exists(AuditLogger::class)) {
                AuditLogger::log(strtoupper($action), $module, ['detail' => $description]);
            }
        } catch (Throwable $e) {
            // Silently ignore if DB is offline
        }
    }

    private function buildDefaultState(): array
    {
        $semesterLabel = 'Ganjil 2026/2027';

        try {
            $activeYear = AcademicYear::where('is_active', true)->first();
            if ($activeYear && !empty($activeYear->name)) {
                $semesterLabel = str_replace('Semester ', '', $activeYear->name);
            }
        } catch (Throwable $e) {
            // Keep default label
        }

        $courses = [
            [
                'id'              => 'SI-5A',
                'kode'            => 'SI501',
                'nama'            => 'Collaborative Computing',
                'prodi'           => 'S1 Sistem Informasi',
                'semester'        => $semesterLabel,
                'semesterNum'     => 5,
                'sks'             => 3,
                'kurikulum'       => '2022-MBKM',
                'ruang'           => 'Gedung SH - Lab C',
                'enrolledTotal'   => 35,
                'bapFilled'       => 6,
                'bapTotal'        => 16,
                'ketuaKelas'      => 'Aditya Pratama (22115024)',
                'kontakGrup'      => 'WhatsApp SI-5A',
                'weights'         => ['keaktifan' => 10, 'tugas' => 25, 'uts' => 30, 'uas' => 35],
                'baselineAvg'     => 81.4,
                'baselineAttPct'  => 94.2,
                'baselinePresent' => 32,
                'baselineSick'    => 2,
                'baselinePermit'  => 1,
                'baselineTaskDone'=> 32,
                'baselineExamDone'=> 34,
            ],
            [
                'id'              => 'TI-3B',
                'kode'            => 'TI302',
                'nama'            => 'Basis Data Lanjut',
                'prodi'           => 'S1 Teknik Informatika',
                'semester'        => $semesterLabel,
                'semesterNum'     => 3,
                'sks'             => 3,
                'kurikulum'       => '2022-MBKM',
                'ruang'           => 'Gedung Utama - R.304',
                'enrolledTotal'   => 34,
                'bapFilled'       => 6,
                'bapTotal'        => 16,
                'ketuaKelas'      => 'Dimas Prayoga (23115023)',
                'kontakGrup'      => 'WhatsApp TI-3B',
                'weights'         => ['keaktifan' => 10, 'tugas' => 25, 'uts' => 30, 'uas' => 35],
                'baselineAvg'     => 82.6,
                'baselineAttPct'  => 95.0,
                'baselinePresent' => 32,
                'baselineSick'    => 1,
                'baselinePermit'  => 1,
                'baselineTaskDone'=> 31,
                'baselineExamDone'=> 33,
            ],
            [
                'id'              => 'SI-7A',
                'kode'            => 'SI701',
                'nama'            => 'Rekayasa Perangkat Lunak',
                'prodi'           => 'S1 Sistem Informasi',
                'semester'        => $semesterLabel,
                'semesterNum'     => 7,
                'sks'             => 3,
                'kurikulum'       => '2022-MBKM',
                'ruang'           => 'Gedung SH - R.202',
                'enrolledTotal'   => 32,
                'bapFilled'       => 5,
                'bapTotal'        => 16,
                'ketuaKelas'      => 'Nadia Kusuma (21115012)',
                'kontakGrup'      => 'WhatsApp SI-7A',
                'weights'         => ['keaktifan' => 15, 'tugas' => 25, 'uts' => 25, 'uas' => 35],
                'baselineAvg'     => 84.1,
                'baselineAttPct'  => 93.8,
                'baselinePresent' => 30,
                'baselineSick'    => 1,
                'baselinePermit'  => 1,
                'baselineTaskDone'=> 30,
                'baselineExamDone'=> 31,
            ],
            [
                'id'              => 'SI-5B',
                'kode'            => 'SI501B',
                'nama'            => 'Collaborative Computing (B)',
                'prodi'           => 'S1 Sistem Informasi',
                'semester'        => $semesterLabel,
                'semesterNum'     => 5,
                'sks'             => 3,
                'kurikulum'       => '2022-MBKM',
                'ruang'           => 'Gedung SH - Lab C',
                'enrolledTotal'   => 33,
                'bapFilled'       => 6,
                'bapTotal'        => 16,
                'ketuaKelas'      => 'Bagas Kurniawan (22115088)',
                'kontakGrup'      => 'WhatsApp SI-5B',
                'weights'         => ['keaktifan' => 10, 'tugas' => 25, 'uts' => 30, 'uas' => 35],
                'baselineAvg'     => 80.5,
                'baselineAttPct'  => 92.5,
                'baselinePresent' => 31,
                'baselineSick'    => 1,
                'baselinePermit'  => 1,
                'baselineTaskDone'=> 29,
                'baselineExamDone'=> 32,
            ],
            [
                'id'              => 'TI-5A',
                'kode'            => 'TI504',
                'nama'            => 'Arsitektur Enterprise',
                'prodi'           => 'S1 Teknik Informatika',
                'semester'        => $semesterLabel,
                'semesterNum'     => 5,
                'sks'             => 3,
                'kurikulum'       => '2022-MBKM',
                'ruang'           => 'Gedung Utama - R.304',
                'enrolledTotal'   => 30,
                'bapFilled'       => 5,
                'bapTotal'        => 16,
                'ketuaKelas'      => 'Galih Permana (22115891)',
                'kontakGrup'      => 'WhatsApp TI-5A',
                'weights'         => ['keaktifan' => 10, 'tugas' => 30, 'uts' => 30, 'uas' => 30],
                'baselineAvg'     => 83.2,
                'baselineAttPct'  => 95.5,
                'baselinePresent' => 29,
                'baselineSick'    => 0,
                'baselinePermit'  => 1,
                'baselineTaskDone'=> 28,
                'baselineExamDone'=> 29,
            ],
        ];

        $students = [
            // SI-5A (7 managed rows matching exact reference data)
            [
                'id' => 1, 'courseId' => 'SI-5A', 'nim' => '22115024', 'nama' => 'Aditya Pratama',
                'prodi' => 'S1 Sistem Informasi', 'angkatan' => '2022', 'keuangan' => 'Lunas',
                'attendance' => ['h' => 6, 's' => 0, 'i' => 0, 'a' => 0],
                'todayStatus' => 'Hadir', 'todayNote' => 'Tepat Waktu',
                'grades' => ['keaktifan' => 90, 'tugas' => 85, 'uts' => 85, 'uas' => 82],
                'examSubmittedAt' => '22 Okt 2026, 09:15', 'examFile' => 'UTS_22115024_Aditya.pdf', 'examStatus' => 'Selesai',
                'taskSubmittedAt' => '15 Okt 2026, 11:20', 'taskFile' => 'Tugas6_22115024_Aditya.pdf', 'taskStatus' => 'Dinilai',
            ],
            [
                'id' => 2, 'courseId' => 'SI-5A', 'nim' => '22115112', 'nama' => 'Rani Wijaya',
                'prodi' => 'S1 Sistem Informasi', 'angkatan' => '2022', 'keuangan' => 'Lunas',
                'attendance' => ['h' => 5, 's' => 0, 'i' => 1, 'a' => 0],
                'todayStatus' => 'Izin', 'todayNote' => 'Kegiatan Universitas (Disetujui)',
                'grades' => ['keaktifan' => 85, 'tugas' => 88, 'uts' => 90, 'uas' => 86],
                'examSubmittedAt' => '22 Okt 2026, 09:22', 'examFile' => 'UTS_22115112_Rani.pdf', 'examStatus' => 'Selesai',
                'taskSubmittedAt' => '15 Okt 2026, 12:05', 'taskFile' => 'Tugas6_22115112_Rani.pdf', 'taskStatus' => 'Dinilai',
            ],
            [
                'id' => 3, 'courseId' => 'SI-5A', 'nim' => '22115033', 'nama' => 'Siti Maesaroh',
                'prodi' => 'S1 Sistem Informasi', 'angkatan' => '2022', 'keuangan' => 'Lunas',
                'attendance' => ['h' => 6, 's' => 0, 'i' => 0, 'a' => 0],
                'todayStatus' => 'Hadir', 'todayNote' => 'Tepat Waktu',
                'grades' => ['keaktifan' => 95, 'tugas' => 92, 'uts' => 92, 'uas' => 88],
                'examSubmittedAt' => '22 Okt 2026, 09:10', 'examFile' => 'UTS_22115033_Siti.pdf', 'examStatus' => 'Selesai',
                'taskSubmittedAt' => '15 Okt 2026, 10:45', 'taskFile' => 'Tugas6_22115033_Siti.pdf', 'taskStatus' => 'Dinilai',
            ],
            [
                'id' => 4, 'courseId' => 'SI-5A', 'nim' => '22115041', 'nama' => 'Andi Saputra',
                'prodi' => 'S1 Sistem Informasi', 'angkatan' => '2022', 'keuangan' => 'Lunas',
                'attendance' => ['h' => 5, 's' => 1, 'i' => 0, 'a' => 0],
                'todayStatus' => 'Sakit', 'todayNote' => 'Sakit (Surat Dokter Terlampir)',
                'grades' => ['keaktifan' => 80, 'tugas' => 75, 'uts' => 78, 'uas' => 74],
                'examSubmittedAt' => '22 Okt 2026, 09:28', 'examFile' => 'UTS_22115041_Andi.pdf', 'examStatus' => 'Selesai',
                'taskSubmittedAt' => '15 Okt 2026, 13:12', 'taskFile' => 'Tugas6_22115041_Andi.pdf', 'taskStatus' => 'Dinilai',
            ],
            [
                'id' => 5, 'courseId' => 'SI-5A', 'nim' => '22115201', 'nama' => 'Budi Hartono',
                'prodi' => 'S1 Sistem Informasi', 'angkatan' => '2022', 'keuangan' => 'Lunas',
                'attendance' => ['h' => 6, 's' => 0, 'i' => 0, 'a' => 0],
                'todayStatus' => 'Hadir', 'todayNote' => 'Tepat Waktu',
                'grades' => ['keaktifan' => 85, 'tugas' => 82, 'uts' => 80, 'uas' => 82],
                'examSubmittedAt' => '22 Okt 2026, 09:20', 'examFile' => 'UTS_22115201_Budi.pdf', 'examStatus' => 'Selesai',
                'taskSubmittedAt' => '15 Okt 2026, 13:30', 'taskFile' => 'Tugas6_22115201_Budi.pdf', 'taskStatus' => 'Menunggu Nilai',
            ],
            [
                'id' => 6, 'courseId' => 'SI-5A', 'nim' => '22115091', 'nama' => 'Fahri Hidayat',
                'prodi' => 'S1 Sistem Informasi', 'angkatan' => '2022', 'keuangan' => 'Tunggakan',
                'attendance' => ['h' => 4, 's' => 0, 'i' => 0, 'a' => 2],
                'todayStatus' => 'Alpa', 'todayNote' => 'Tanpa Keterangan',
                'grades' => ['keaktifan' => 70, 'tugas' => 65, 'uts' => 65, 'uas' => 60],
                'examSubmittedAt' => '22 Okt 2026, 09:25', 'examFile' => 'UTS_22115091_Fahri.pdf', 'examStatus' => 'Selesai',
                'taskSubmittedAt' => '15 Okt 2026, 13:55', 'taskFile' => 'Tugas6_22115091_Fahri.pdf', 'taskStatus' => 'Menunggu Nilai',
            ],
            [
                'id' => 7, 'courseId' => 'SI-5A', 'nim' => '22115012', 'nama' => 'Amanda Putri',
                'prodi' => 'S1 Sistem Informasi', 'angkatan' => '2022', 'keuangan' => 'Beasiswa',
                'attendance' => ['h' => 6, 's' => 0, 'i' => 0, 'a' => 0],
                'todayStatus' => 'Hadir', 'todayNote' => 'Tepat Waktu',
                'grades' => ['keaktifan' => 95, 'tugas' => 95, 'uts' => 95, 'uas' => 92],
                'examSubmittedAt' => '22 Okt 2026, 09:05', 'examFile' => 'UTS_22115012_Amanda.pdf', 'examStatus' => 'Selesai',
                'taskSubmittedAt' => '15 Okt 2026, 10:15', 'taskFile' => 'Tugas6_22115012_Amanda.pdf', 'taskStatus' => 'Dinilai',
            ],
            // TI-3B
            [
                'id' => 8, 'courseId' => 'TI-3B', 'nim' => '23115023', 'nama' => 'Dimas Prayoga',
                'prodi' => 'S1 Teknik Informatika', 'angkatan' => '2023', 'keuangan' => 'Beasiswa',
                'attendance' => ['h' => 6, 's' => 0, 'i' => 0, 'a' => 0],
                'todayStatus' => 'Hadir', 'todayNote' => 'Tepat Waktu',
                'grades' => ['keaktifan' => 90, 'tugas' => 88, 'uts' => 86, 'uas' => 85],
                'examSubmittedAt' => '22 Okt 2026, 10:12', 'examFile' => 'UTS_23115023_Dimas.pdf', 'examStatus' => 'Selesai',
                'taskSubmittedAt' => '15 Okt 2026, 11:00', 'taskFile' => 'Tugas6_23115023_Dimas.pdf', 'taskStatus' => 'Dinilai',
            ],
            [
                'id' => 9, 'courseId' => 'TI-3B', 'nim' => '23115412', 'nama' => 'Fajar Nugroho',
                'prodi' => 'S1 Teknik Informatika', 'angkatan' => '2023', 'keuangan' => 'Lunas',
                'attendance' => ['h' => 5, 's' => 1, 'i' => 0, 'a' => 0],
                'todayStatus' => 'Hadir', 'todayNote' => 'Tepat Waktu',
                'grades' => ['keaktifan' => 84, 'tugas' => 80, 'uts' => 82, 'uas' => 81],
                'examSubmittedAt' => '22 Okt 2026, 10:20', 'examFile' => 'UTS_23115412_Fajar.pdf', 'examStatus' => 'Selesai',
                'taskSubmittedAt' => '15 Okt 2026, 12:40', 'taskFile' => 'Tugas6_23115412_Fajar.pdf', 'taskStatus' => 'Dinilai',
            ],
            [
                'id' => 10, 'courseId' => 'TI-3B', 'nim' => '23115109', 'nama' => 'Putri Maharani',
                'prodi' => 'S1 Teknik Informatika', 'angkatan' => '2023', 'keuangan' => 'Lunas',
                'attendance' => ['h' => 6, 's' => 0, 'i' => 0, 'a' => 0],
                'todayStatus' => 'Hadir', 'todayNote' => 'Tepat Waktu',
                'grades' => ['keaktifan' => 88, 'tugas' => 90, 'uts' => 87, 'uas' => 88],
                'examSubmittedAt' => '22 Okt 2026, 10:05', 'examFile' => 'UTS_23115109_Putri.pdf', 'examStatus' => 'Selesai',
                'taskSubmittedAt' => '15 Okt 2026, 11:35', 'taskFile' => 'Tugas6_23115109_Putri.pdf', 'taskStatus' => 'Dinilai',
            ],
            // SI-7A
            [
                'id' => 11, 'courseId' => 'SI-7A', 'nim' => '21115012', 'nama' => 'Nadia Kusuma',
                'prodi' => 'S1 Sistem Informasi', 'angkatan' => '2021', 'keuangan' => 'Beasiswa',
                'attendance' => ['h' => 5, 's' => 0, 'i' => 0, 'a' => 0],
                'todayStatus' => 'Hadir', 'todayNote' => 'Tepat Waktu',
                'grades' => ['keaktifan' => 92, 'tugas' => 90, 'uts' => 89, 'uas' => 91],
                'examSubmittedAt' => '23 Okt 2026, 14:15', 'examFile' => 'UTS_21115012_Nadia.pdf', 'examStatus' => 'Selesai',
                'taskSubmittedAt' => '15 Okt 2026, 15:10', 'taskFile' => 'Tugas6_21115012_Nadia.pdf', 'taskStatus' => 'Dinilai',
            ],
            [
                'id' => 12, 'courseId' => 'SI-7A', 'nim' => '21115088', 'nama' => 'Bagas Kurniawan',
                'prodi' => 'S1 Sistem Informasi', 'angkatan' => '2021', 'keuangan' => 'Lunas',
                'attendance' => ['h' => 4, 's' => 0, 'i' => 1, 'a' => 0],
                'todayStatus' => 'Hadir', 'todayNote' => 'Tepat Waktu',
                'grades' => ['keaktifan' => 82, 'tugas' => 84, 'uts' => 80, 'uas' => 83],
                'examSubmittedAt' => '23 Okt 2026, 14:25', 'examFile' => 'UTS_21115088_Bagas.pdf', 'examStatus' => 'Selesai',
                'taskSubmittedAt' => '15 Okt 2026, 15:40', 'taskFile' => 'Tugas6_21115088_Bagas.pdf', 'taskStatus' => 'Dinilai',
            ],
        ];

        $schedules = [
            [
                'id' => 'SCH-01', 'hari' => 'Senin', 'jam' => '08:00 - 10:30',
                'courseId' => 'SI-5A', 'mataKuliah' => 'Collaborative Computing',
                'prodiSem' => 'S1 Sistem Informasi (Sem 5)', 'kelas' => 'SI-5A',
                'gedungRuang' => 'Gedung SH - Lab C', 'sks' => 3, 'status' => 'Selesai',
                'isToday' => false,
            ],
            [
                'id' => 'SCH-02', 'hari' => 'Selasa', 'jam' => '10:30 - 13:00',
                'courseId' => 'TI-3B', 'mataKuliah' => 'Basis Data Lanjut',
                'prodiSem' => 'S1 Informatika (Sem 3)', 'kelas' => 'TI-3B',
                'gedungRuang' => 'Gedung Utama - R.304', 'sks' => 3, 'status' => 'Selesai',
                'isToday' => false,
            ],
            [
                'id' => 'SCH-03', 'hari' => 'Rabu', 'jam' => '13:00 - 15:30',
                'courseId' => 'SI-7A', 'mataKuliah' => 'Rekayasa Perangkat Lunak',
                'prodiSem' => 'S1 Sistem Informasi (Sem 7)', 'kelas' => 'SI-7A',
                'gedungRuang' => 'Gedung SH - R.202', 'sks' => 3, 'status' => 'Selesai',
                'isToday' => false,
            ],
            [
                'id' => 'SCH-04', 'hari' => 'Kamis', 'jam' => '08:00 - 10:30',
                'courseId' => 'SI-5A', 'mataKuliah' => 'Collaborative Computing',
                'prodiSem' => 'S1 Sistem Informasi (Sem 5)', 'kelas' => 'SI-5A',
                'gedungRuang' => 'Gedung SH - Lab C', 'sks' => 3, 'status' => 'Berlangsung',
                'isToday' => true,
            ],
            [
                'id' => 'SCH-05', 'hari' => 'Kamis', 'jam' => '13:00 - 15:30',
                'courseId' => 'TI-3B', 'mataKuliah' => 'Basis Data Lanjut',
                'prodiSem' => 'S1 Informatika (Sem 3)', 'kelas' => 'TI-3B',
                'gedungRuang' => 'Gedung Utama - R.304', 'sks' => 3, 'status' => 'Mendatang',
                'isToday' => true,
            ],
            [
                'id' => 'SCH-06', 'hari' => 'Kamis', 'jam' => '16:00 - 18:30',
                'courseId' => 'SI-7A', 'mataKuliah' => 'Rekayasa Perangkat Lunak',
                'prodiSem' => 'S1 Sistem Informasi (Sem 7)', 'kelas' => 'SI-7A',
                'gedungRuang' => 'Gedung SH - R.202', 'sks' => 3, 'status' => 'Terjadwal',
                'isToday' => true,
            ],
        ];

        $availability = [
            'days'           => ['Senin', 'Selasa', 'Kamis'],
            'timeRange'      => '08:00 - 12:00, 13:00 - 16:00',
            'prefOffline'    => true,
            'prefHybrid'     => true,
            'note'           => 'Tidak bersedia hari Jumat karena kegiatan riset.',
            'slotsSubmitted' => 3,
            'approvalStatus' => 'Disetujui Prodi',
            'slots'          => [
                ['id' => 'AV-01', 'hari' => 'Senin',  'jam' => '08:00 - 12:00', 'mode' => 'Tatap Muka (Offline)',  'status' => 'Disetujui Prodi'],
                ['id' => 'AV-02', 'hari' => 'Selasa', 'jam' => '10:00 - 13:30', 'mode' => 'Tatap Muka (Offline)',  'status' => 'Disetujui Prodi'],
                ['id' => 'AV-03', 'hari' => 'Kamis',  'jam' => '08:00 - 16:00', 'mode' => 'Hybrid / Lab Praktikum', 'status' => 'Disetujui Prodi'],
            ],
        ];

        $leaveRequests = [
            [
                'id'       => 'LR-01',
                'courseId' => 'SI-5A',
                'nim'      => '22115024',
                'nama'     => 'Aditya Pratama',
                'jenis'    => 'Sakit',
                'alasan'   => 'Demam & kontrol klinik kampus',
                'file'     => 'Surat_Dokter.pdf',
                'tanggal'  => '15 Okt 2026',
                'status'   => 'pending',
            ],
            [
                'id'       => 'LR-02',
                'courseId' => 'SI-5A',
                'nim'      => '22115112',
                'nama'     => 'Rani Wijaya',
                'jenis'    => 'Izin',
                'alasan'   => 'Kegiatan Universitas',
                'file'     => 'Surat_Tugas_Fakultas.pdf',
                'tanggal'  => '15 Okt 2026',
                'status'   => 'pending',
            ],
            [
                'id'       => 'LR-03',
                'courseId' => 'SI-5A',
                'nim'      => '22115041',
                'nama'     => 'Andi Saputra',
                'jenis'    => 'Sakit',
                'alasan'   => 'Sakit (Surat Dokter Terlampir)',
                'file'     => 'Surat_Dokter_Andi.pdf',
                'tanggal'  => '15 Okt 2026',
                'status'   => 'pending',
            ],
            [
                'id'       => 'LR-04',
                'courseId' => 'SI-5A',
                'nim'      => '22115148',
                'nama'     => 'Rizky Ramadhan',
                'jenis'    => 'Sakit',
                'alasan'   => 'Istirahat dokter 1 hari',
                'file'     => 'Bukti_Klinik_Rizky.pdf',
                'tanggal'  => '15 Okt 2026',
                'status'   => 'pending',
            ],
        ];

        $bapReports = [
            [
                'id'        => 'BAP-06',
                'courseId'  => 'SI-5A',
                'pertemuan' => 6,
                'tanggal'   => '15 Okt 2026',
                'materi'    => 'Distributed Version Control & Team Workflow',
                'hadir'     => 33,
                'total'     => 35,
                'metode'    => 'Tatap Muka & Praktikum Lab C',
                'catatan'   => 'Mahasiswa mempraktikkan pull request & conflict resolution.',
                'status'    => 'Terverifikasi',
            ],
            [
                'id'        => 'BAP-05',
                'courseId'  => 'SI-5A',
                'pertemuan' => 5,
                'tanggal'   => '08 Okt 2026',
                'materi'    => 'Git Workflow & Branching Strategy',
                'hadir'     => 34,
                'total'     => 35,
                'metode'    => 'Tatap Muka & Diskusi Kasus',
                'catatan'   => 'Simulasi Gitflow antar anggota tim proyek.',
                'status'    => 'Terverifikasi',
            ],
            [
                'id'        => 'BAP-04',
                'courseId'  => 'TI-3B',
                'pertemuan' => 6,
                'tanggal'   => '15 Okt 2026',
                'materi'    => 'Query Optimization & Indexing B-Tree',
                'hadir'     => 32,
                'total'     => 34,
                'metode'    => 'Tatap Muka R.304',
                'catatan'   => 'Analisis execution plan query kompleks.',
                'status'    => 'Terverifikasi',
            ],
        ];

        $materials = [
            [
                'id'        => 'MAT-01',
                'courseId'  => 'SI-5A',
                'pertemuan' => 'Pertemuan 6',
                'judul'     => 'Modul 6: Distributed Version Control & Team Workflow',
                'tipe'      => 'PDF Slide',
                'file'      => 'Modul_06_Distributed_VCS.pdf',
                'ukuran'    => '2.4 MB',
                'tanggal'   => '14 Okt 2026',
                'unduhan'   => 34,
            ],
            [
                'id'        => 'MAT-02',
                'courseId'  => 'SI-5A',
                'pertemuan' => 'Pertemuan 5',
                'judul'     => 'Panduan Praktikum Gitflow & Code Review',
                'tipe'      => 'Modul Lab',
                'file'      => 'Lab_05_Gitflow_Guide.pdf',
                'ukuran'    => '1.8 MB',
                'tanggal'   => '07 Okt 2026',
                'unduhan'   => 35,
            ],
            [
                'id'        => 'MAT-03',
                'courseId'  => 'TI-3B',
                'pertemuan' => 'Pertemuan 6',
                'judul'     => 'Optimasi Index & Partitioning PostgreSQL',
                'tipe'      => 'PDF Slide',
                'file'      => 'TI3B_Modul_06_Indexing.pdf',
                'ukuran'    => '3.1 MB',
                'tanggal'   => '14 Okt 2026',
                'unduhan'   => 31,
            ],
        ];

        $assignments = [
            [
                'id'         => 'TGS-01',
                'courseId'   => 'SI-5A',
                'sesi'       => 'Sesi 6',
                'judul'      => 'Studi Kasus: Distributed Git Workflow & Merge Conflict',
                'deadline'   => '16 Okt 2026, 23:59',
                'submitted'  => 32,
                'total'      => 35,
                'status'     => 'Aktif',
            ],
            [
                'id'         => 'TGS-02',
                'courseId'   => 'TI-3B',
                'sesi'       => 'Sesi 6',
                'judul'      => 'Tuning Query & Composite Index Benchmark',
                'deadline'   => '18 Okt 2026, 23:59',
                'submitted'  => 31,
                'total'      => 34,
                'status'     => 'Aktif',
            ],
        ];

        $exams = [
            [
                'id'               => 'EXM-UTS-SI5A',
                'courseId'         => 'SI-5A',
                'jenis'            => 'UTS - Ganjil 2026/2027',
                'fileName'         => 'Soal_UTS_Collab_Comp_2026.pdf',
                'shortFileName'    => 'Soal_UTS_Collab_Comp.pdf',
                'statusTerbit'     => 'UTS Terbit (1 File)',
                'durasi'           => 90,
                'toleransi'        => 15,
                'jadwal'           => 'Kamis, 22 Okt 2026, 08:00 - 09:30',
                'antiTabSwitch'    => true,
                'maxViolations'    => 3,
                'requireCamera'    => true,
                'restrictLabIp'    => true,
                'sessionLocked'    => false,
                'readyStatus'      => 'Siap',
            ],
            [
                'id'               => 'EXM-UAS-SI5A',
                'courseId'         => 'SI-5A',
                'jenis'            => 'UAS - Ganjil 2026/2027',
                'fileName'         => 'Draft_Soal_UAS_Collab_Comp.pdf',
                'shortFileName'    => 'Draft_Soal_UAS_Collab.pdf',
                'statusTerbit'     => 'UAS Draft (1 File)',
                'durasi'           => 120,
                'toleransi'        => 15,
                'jadwal'           => 'Kamis, 17 Des 2026, 08:00 - 10:00',
                'antiTabSwitch'    => true,
                'maxViolations'    => 3,
                'requireCamera'    => true,
                'restrictLabIp'    => false,
                'sessionLocked'    => false,
                'readyStatus'      => 'Terjadwal',
            ],
            [
                'id'               => 'EXM-UTS-TI3B',
                'courseId'         => 'TI-3B',
                'jenis'            => 'UTS - Ganjil 2026/2027',
                'fileName'         => 'Soal_UTS_BasisData_Lanjut.pdf',
                'shortFileName'    => 'Soal_UTS_BasisData.pdf',
                'statusTerbit'     => 'UTS Terbit (1 File)',
                'durasi'           => 90,
                'toleransi'        => 10,
                'jadwal'           => 'Jumat, 23 Okt 2026, 10:00 - 11:30',
                'antiTabSwitch'    => true,
                'maxViolations'    => 3,
                'requireCamera'    => true,
                'restrictLabIp'    => true,
                'sessionLocked'    => false,
                'readyStatus'      => 'Siap',
            ],
        ];

        $notifications = [
            [
                'id'      => 'NTF-01',
                'title'   => '4 Pengajuan Izin / Sakit Baru',
                'message' => 'Aditya Pratama, Rani Wijaya, Andi Saputra, dan Rizky Ramadhan menunggu verifikasi surat keterangan.',
                'time'    => '5 menit lalu',
                'read'    => false,
                'route'   => '/dosen-pengajar/presensi',
            ],
            [
                'id'      => 'NTF-02',
                'title'   => '32/35 Jawaban Tugas Sesi 6 Terkumpul',
                'message' => 'Collaborative Computing (SI-5A): 2 mahasiswa menunggu penilaian tugas.',
                'time'    => '25 menit lalu',
                'read'    => false,
                'route'   => '/dosen-pengajar/materi-tugas',
            ],
            [
                'id'      => 'NTF-03',
                'title'   => 'Kesiapan Sesi UTS Terverifikasi',
                'message' => 'Soal_UTS_Collab_Comp_2026.pdf siap untuk jadwal Kamis, 22 Okt 2026 (08:00 - 09:30).',
                'time'    => '1 jam lalu',
                'read'    => false,
                'route'   => '/dosen-pengajar/ujian',
            ],
        ];

        $securityLogs = [
            ['label' => 'Terakhir login via Google Account', 'detail' => 'Hari ini, 08:15 WIB (Chrome - Windows, Bogor, ID)'],
            ['label' => 'Penggantian Password Terakhir',     'detail' => '12 Sep 2026 via Verifikasi OTP Gmail'],
            ['label' => 'Perubahan Profil Terakhir',         'detail' => '01 Okt 2026 (Update No. Telepon)'],
        ];

        return [
            'semester'      => $semesterLabel,
            'todayLabel'    => 'Kamis, 15 Okt 2026',
            'activeCourse'  => 'SI-5A',
            'profile'       => [
                'name'              => 'Dosen Pengajar',
                'fullName'          => 'Dosen Pengajar, M.T.',
                'nidn'              => '0415088802',
                'nip'               => '19850412201501',
                'nidnNip'           => '0415088802 / 19850412201501',
                'fakultas'          => 'Fakultas Teknik & Informatika',
                'jabatan'           => 'Lektor - S1 Sistem Informasi',
                'statusKepegawaian' => 'Dosen Tetap (Lektor)',
                'email'             => 'dosen@siakad.ac.id',
                'recoveryEmail'     => 'dosen.siakad@gmail.com',
                'phone'             => '+62 812-3456-7890',
                'homebase'          => 'S1 Sistem Informasi - Fakultas Teknik & Informatika',
                'alamat'            => 'Jl. Raya Kampus No. 12, Bogor, Jawa Barat',
                'googleConnected'   => true,
                'googleEmail'       => 'dosen.siakad@gmail.com',
                'otpEnabled'        => true,
                'photoDataUrl'      => null,
            ],
            'courses'       => $courses,
            'students'      => $students,
            'schedules'     => $schedules,
            'availability'  => $availability,
            'leaveRequests' => $leaveRequests,
            'bapReports'    => $bapReports,
            'materials'     => $materials,
            'assignments'   => $assignments,
            'exams'         => $exams,
            'notifications' => $notifications,
            'securityLogs'  => $securityLogs,
        ];
    }
}
