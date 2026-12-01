<?php

namespace App\Http\Controllers;

use App\Models\AcademicAdvisor;
use App\Models\AcademicCalendarEvent;
use App\Models\AcademicYear;
use App\Models\AdvisorPreference;
use App\Models\AdvisorReport;
use App\Models\Announcement;
use App\Models\KrsKhs;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\StudentStatus;
use App\Models\StudyProgram;
use App\Models\User;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Throwable;

class DosenWaliDashboardController extends Controller
{
    // =========================================================================
    // VIEW ROUTES (WEB)
    // =========================================================================

    public function index()
    {
        return view('dosen-wali.dashboard');
    }

    public function mahasiswaBimbingan()
    {
        return view('dosen-wali.mahasiswa-bimbingan.index');
    }

    public function krsMahasiswa()
    {
        return view('dosen-wali.krs-mahasiswa.index');
    }

    public function nilaiMahasiswa()
    {
        return view('dosen-wali.nilai-mahasiswa.index');
    }

    public function laporan()
    {
        return view('dosen-wali.laporan.index');
    }

    public function pengaturan()
    {
        return view('dosen-wali.pengaturan.index');
    }

    // =========================================================================
    // API ENDPOINTS (/api/dosen-wali/...)
    // =========================================================================

    /**
     * GET /api/dosen-wali/profile
     */
    public function apiProfile()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        return response()->json([
            'success' => true,
            'data'    => $this->buildDosenProfile($user),
        ]);
    }

    /**
     * GET /api/dosen-wali/dashboard
     */
    public function apiDashboard()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        try {
            $profile  = $this->buildDosenProfile($user);
            $advisees = $this->getEnrichedAdvisees($user->id);

            $totalMahasiswa = $advisees->count();
            $aktifCount     = $advisees->filter(fn ($s) => strcasecmp($s['status'], 'Aktif') === 0)->count();

            $krsDisetujui = $advisees->filter(fn ($s) => $this->isKrsApproved($s['krs_status']))->count();
            $krsBelumDisetujui = $advisees->filter(fn ($s) => $this->isKrsPending($s['krs_status']))->count();
            $krsBelumMengisi   = max(0, $totalMahasiswa - $krsDisetujui - $krsBelumDisetujui);

            $ipkValues = $advisees->pluck('ipk')->filter(fn ($v) => $v !== null && $v > 0);
            $avgIpk    = $ipkValues->count() > 0 ? round($ipkValues->avg(), 2) : 0.0;

            // Preview 5 mahasiswa bimbingan
            $studentsPreview = $advisees->take(5)->map(fn ($s) => [
                'student_id' => $s['student_id'],
                'name'       => $s['name'],
                'npm'        => $s['npm'],
                'prodi'      => $s['prodi'],
                'krs_status' => $s['krs_status'],
                'status'     => $s['status'],
                'ipk'        => $s['ipk'],
            ])->values();

            // Perkembangan IPK per semester dari data KHS di database
            $ipkTrend = $this->buildIpkTrend($advisees);

            // Jadwal Bimbingan / Kalender Akademik mendatang dari database
            $today = Carbon::today();
            $schedules = AcademicCalendarEvent::where('is_public', true)
                ->whereDate('end_date', '>=', $today)
                ->orderBy('start_date', 'asc')
                ->limit(4)
                ->get()
                ->map(function ($ev) {
                    $start = $ev->start_date ? Carbon::parse($ev->start_date) : null;
                    $end   = $ev->end_date ? Carbon::parse($ev->end_date) : null;
                    $dateRange = $start ? $start->format('d M Y') : '-';
                    if ($end && $start && !$end->equalTo($start)) {
                        $dateRange .= ' - ' . $end->format('d M Y');
                    }
                    return [
                        'id'         => $ev->id,
                        'day'        => $start ? $start->format('d') : '-',
                        'month'      => $start ? $start->translatedFormat('M') : '-',
                        'title'      => $ev->title,
                        'event_type' => $ev->event_type,
                        'meta'       => $dateRange . ($ev->description ? ' | ' . $ev->description : ''),
                    ];
                })->values();

            // Pengumuman aktif untuk Dosen Wali
            $announcements = Announcement::activeForRole('Dosen Wali')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get()
                ->map(function ($a) {
                    $date = $a->published_at ?? $a->created_at;
                    return [
                        'id'       => $a->id,
                        'title'    => $a->title,
                        'priority' => $a->priority,
                        'category' => $a->category ?? 'Akademik',
                        'date'     => $date ? Carbon::parse($date)->translatedFormat('d M Y') : '-',
                    ];
                })->values();

            return response()->json([
                'success' => true,
                'data'    => [
                    'profile' => $profile,
                    'stats'   => [
                        'total_mahasiswa'     => $totalMahasiswa,
                        'mahasiswa_aktif'     => $aktifCount,
                        'krs_disetujui'       => $krsDisetujui,
                        'krs_belum_disetujui' => $krsBelumDisetujui,
                        'krs_belum_mengisi'   => $krsBelumMengisi,
                        'rata_rata_ipk'       => $avgIpk,
                    ],
                    'krs_chart' => [
                        'total'               => $totalMahasiswa,
                        'disetujui'           => $krsDisetujui,
                        'belum_disetujui'     => $krsBelumDisetujui,
                        'belum_mengisi'       => $krsBelumMengisi,
                        'pct_disetujui'       => $totalMahasiswa > 0 ? round(($krsDisetujui / $totalMahasiswa) * 100) : 0,
                        'pct_belum_disetujui' => $totalMahasiswa > 0 ? round(($krsBelumDisetujui / $totalMahasiswa) * 100) : 0,
                    ],
                    'students_preview' => $studentsPreview,
                    'ipk_trend'        => $ipkTrend,
                    'schedules'        => $schedules,
                    'announcements'    => $announcements,
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data dashboard dosen wali: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/dosen-wali/mahasiswa-bimbingan
     */
    public function apiMahasiswaBimbingan(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        try {
            $allAdvisees = $this->getEnrichedAdvisees($user->id);

            // Ringkasan sebelum filter
            $totalAktif = $allAdvisees->filter(fn ($s) => strcasecmp($s['status'], 'Aktif') === 0)->count();
            $angkatanGroups = $allAdvisees->groupBy('angkatan')
                ->map(fn ($group, $year) => ['angkatan' => (string) $year, 'count' => $group->count()])
                ->sortBy('angkatan')
                ->values();

            $angkatanOptions = $angkatanGroups->pluck('angkatan')->values();

            // Terapkan filter
            $filtered = $this->filterAdvisees($allAdvisees, $request);

            // Pagination
            $perPage = max(1, min(50, (int) $request->input('per_page', 5)));
            $page    = max(1, (int) $request->input('page', 1));
            $total   = $filtered->count();
            $items   = $filtered->slice(($page - 1) * $perPage, $perPage)->values();

            return response()->json([
                'success' => true,
                'data'    => [
                    'profile'          => $this->buildDosenProfile($user),
                    'summary'          => [
                        'total_bimbingan' => $allAdvisees->count(),
                        'total_aktif'     => $totalAktif,
                        'angkatan_groups' => $angkatanGroups,
                    ],
                    'angkatan_options' => $angkatanOptions,
                    'items'            => $items,
                    'pagination'       => $this->buildPagination($total, $page, $perPage),
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat daftar mahasiswa bimbingan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/dosen-wali/mahasiswa-bimbingan/export
     */
    public function apiMahasiswaBimbinganExport(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $filtered = $this->filterAdvisees($this->getEnrichedAdvisees($user->id), $request);

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="mahasiswa-bimbingan-' . date('Ymd-His') . '.csv"',
        ];

        $callback = function () use ($filtered) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM for Excel
            fputcsv($out, ['No', 'Nama Mahasiswa', 'NPM', 'Program Studi', 'Angkatan', 'IPK', 'Status', 'Status KRS']);
            foreach ($filtered->values() as $idx => $s) {
                fputcsv($out, [
                    $idx + 1,
                    $s['name'],
                    $s['npm'],
                    $s['prodi'],
                    $s['angkatan'],
                    $s['ipk'] !== null ? number_format((float) $s['ipk'], 2) : '-',
                    $s['status'],
                    $s['krs_status'],
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * GET /api/dosen-wali/mahasiswa-bimbingan/{studentId}
     */
    public function apiMahasiswaBimbinganDetail($studentId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $advisees = $this->getEnrichedAdvisees($user->id);
        $student  = $advisees->firstWhere('student_id', (int) $studentId);

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Mahasiswa bimbingan tidak ditemukan.'], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $student,
        ]);
    }

    /**
     * GET /api/dosen-wali/krs-mahasiswa
     */
    public function apiKrsMahasiswa(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        try {
            $allAdvisees = $this->getEnrichedAdvisees($user->id);

            $belumDisetujui = $allAdvisees->filter(fn ($s) => $this->isKrsPending($s['krs_status']))->count();
            $sudahDisetujui = $allAdvisees->filter(fn ($s) => $this->isKrsApproved($s['krs_status']))->count();
            $belumMengisi   = $allAdvisees->filter(fn ($s) => strcasecmp($s['krs_status'], 'Belum Mengisi') === 0)->count();

            $filtered = $allAdvisees;

            if ($request->filled('search')) {
                $q = mb_strtolower(trim($request->search));
                $filtered = $filtered->filter(function ($s) use ($q) {
                    return str_contains(mb_strtolower($s['name']), $q)
                        || str_contains(mb_strtolower($s['npm']), $q)
                        || str_contains(mb_strtolower($s['prodi']), $q);
                });
            }

            if ($request->filled('status') && $request->status !== 'all') {
                $st = $request->status;
                $filtered = $filtered->filter(function ($s) use ($st) {
                    if ($st === 'disetujui') {
                        return $this->isKrsApproved($s['krs_status']);
                    }
                    if ($st === 'belum_disetujui') {
                        return $this->isKrsPending($s['krs_status']);
                    }
                    if ($st === 'belum_mengisi') {
                        return strcasecmp($s['krs_status'], 'Belum Mengisi') === 0;
                    }
                    return strcasecmp($s['krs_status'], $st) === 0;
                });
            }

            $perPage = max(1, min(50, (int) $request->input('per_page', 5)));
            $page    = max(1, (int) $request->input('page', 1));
            $total   = $filtered->count();
            $items   = $filtered->slice(($page - 1) * $perPage, $perPage)->map(fn ($s) => [
                'student_id' => $s['student_id'],
                'krs_id'     => $s['latest_krs_id'],
                'name'       => $s['name'],
                'npm'        => $s['npm'],
                'prodi'      => $s['prodi'],
                'jumlah_sks' => $s['krs_sks'],
                'semester'   => $s['krs_semester'],
                'kelas'      => $s['kelas'],
                'status_krs' => $s['krs_status'],
            ])->values();

            return response()->json([
                'success' => true,
                'data'    => [
                    'profile'    => $this->buildDosenProfile($user),
                    'summary'    => [
                        'belum_disetujui' => $belumDisetujui,
                        'sudah_disetujui' => $sudahDisetujui,
                        'belum_mengisi'   => $belumMengisi,
                    ],
                    'items'      => $items,
                    'pagination' => $this->buildPagination($total, $page, $perPage),
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data KRS mahasiswa: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/dosen-wali/krs-mahasiswa/{studentId}
     */
    public function apiKrsMahasiswaDetail($studentId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $advisees = $this->getEnrichedAdvisees($user->id);
        $student  = $advisees->firstWhere('student_id', (int) $studentId);

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Data KRS mahasiswa tidak ditemukan.'], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $student,
        ]);
    }

    /**
     * POST /api/dosen-wali/krs-mahasiswa/{krsId}/approve
     */
    public function apiKrsApprove($krsId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $krs = KrsKhs::where('id', $krsId)->where('type', 'KRS')->first();
        if (!$krs) {
            return response()->json(['success' => false, 'message' => 'Data KRS tidak ditemukan.'], 404);
        }

        if (!$this->lecturerOwnsKrs($user->id, $krs)) {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses ke KRS mahasiswa ini.'], 403);
        }

        $krs->status = 'Disetujui';
        $krs->save();

        AuditLogger::log('APPROVE_KRS', 'DosenWali', [
            'krs_id' => $krs->id,
            'nim'    => $krs->nim,
            'nama'   => $krs->nama,
        ], $krs->id);

        return response()->json([
            'success' => true,
            'message' => "KRS {$krs->nama} ({$krs->nim}) berhasil disetujui.",
            'data'    => $krs,
        ]);
    }

    /**
     * POST /api/dosen-wali/krs-mahasiswa/{krsId}/reject
     */
    public function apiKrsReject(Request $request, $krsId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $krs = KrsKhs::where('id', $krsId)->where('type', 'KRS')->first();
        if (!$krs) {
            return response()->json(['success' => false, 'message' => 'Data KRS tidak ditemukan.'], 404);
        }

        if (!$this->lecturerOwnsKrs($user->id, $krs)) {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses ke KRS mahasiswa ini.'], 403);
        }

        $krs->status = $request->input('status', 'Ditolak');
        $krs->save();

        AuditLogger::log('REJECT_KRS', 'DosenWali', [
            'krs_id' => $krs->id,
            'nim'    => $krs->nim,
            'status' => $krs->status,
        ], $krs->id);

        return response()->json([
            'success' => true,
            'message' => "KRS {$krs->nama} ({$krs->nim}) diperbarui menjadi {$krs->status}.",
            'data'    => $krs,
        ]);
    }

    /**
     * POST /api/dosen-wali/krs-mahasiswa/approve-bulk
     */
    public function apiKrsApproveBulk(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        try {
            $advisees = $this->getEnrichedAdvisees($user->id);
            $targetIds = $request->input('krs_ids');

            $krsIdsToApprove = $advisees
                ->filter(function ($s) use ($targetIds) {
                    if (!$s['latest_krs_id']) {
                        return false;
                    }
                    if (is_array($targetIds) && count($targetIds) > 0) {
                        return in_array($s['latest_krs_id'], $targetIds);
                    }
                    return $this->isKrsPending($s['krs_status']);
                })
                ->pluck('latest_krs_id')
                ->filter()
                ->values()
                ->all();

            if (empty($krsIdsToApprove)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada KRS berstatus menunggu/belum disetujui untuk diproses.',
                ], 422);
            }

            DB::transaction(function () use ($krsIdsToApprove) {
                KrsKhs::whereIn('id', $krsIdsToApprove)
                    ->where('type', 'KRS')
                    ->update(['status' => 'Disetujui']);
            });

            AuditLogger::log('BULK_APPROVE_KRS', 'DosenWali', [
                'count'   => count($krsIdsToApprove),
                'krs_ids' => $krsIdsToApprove,
            ]);

            return response()->json([
                'success' => true,
                'message' => count($krsIdsToApprove) . ' KRS mahasiswa berhasil disetujui secara kolektif.',
                'data'    => ['approved_count' => count($krsIdsToApprove)],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan persetujuan kolektif: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/dosen-wali/nilai-mahasiswa
     */
    public function apiNilaiMahasiswa(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        try {
            $allAdvisees = $this->getEnrichedAdvisees($user->id);
            $semesterFilter = $request->input('semester');

            // Kumpulkan opsi semester dari KHS
            $semesterOptions = $allAdvisees
                ->flatMap(fn ($s) => collect($s['khs_history'])->pluck('semester'))
                ->filter()
                ->unique()
                ->sort()
                ->values();

            // Hitung ringkasan nilai
            $ipsList = $allAdvisees->pluck('ips')->filter(fn ($v) => $v !== null && $v > 0);
            $ipkList = $allAdvisees->pluck('ipk')->filter(fn ($v) => $v !== null && $v > 0);

            $rataRataIps  = $ipsList->count() > 0 ? round($ipsList->avg(), 2) : 0.0;
            $ipkTertinggi = $ipkList->count() > 0 ? round($ipkList->max(), 2) : 0.0;
            $ipkTerendah  = $ipkList->count() > 0 ? round($ipkList->min(), 2) : 0.0;

            $filtered = $allAdvisees;

            if ($request->filled('search')) {
                $q = mb_strtolower(trim($request->search));
                $filtered = $filtered->filter(function ($s) use ($q) {
                    return str_contains(mb_strtolower($s['name']), $q)
                        || str_contains(mb_strtolower($s['npm']), $q)
                        || str_contains(mb_strtolower($s['prodi']), $q);
                });
            }

            if ($semesterFilter && $semesterFilter !== 'all') {
                $filtered = $filtered->map(function ($s) use ($semesterFilter) {
                    $match = collect($s['khs_history'])->firstWhere('semester', $semesterFilter);
                    if ($match) {
                        $s['ips'] = $match['ips'];
                        $s['ipk'] = $match['ipk'];
                    }
                    return $s;
                })->filter(function ($s) use ($semesterFilter) {
                    return collect($s['khs_history'])->contains('semester', $semesterFilter);
                });
            }

            $perPage = max(1, min(50, (int) $request->input('per_page', 5)));
            $page    = max(1, (int) $request->input('page', 1));
            $total   = $filtered->count();
            $items   = $filtered->slice(($page - 1) * $perPage, $perPage)->map(fn ($s) => [
                'student_id' => $s['student_id'],
                'name'       => $s['name'],
                'npm'        => $s['npm'],
                'prodi'      => $s['prodi'],
                'ips'        => $s['ips'],
                'ipk'        => $s['ipk'],
                'sks_lulus'  => $s['sks_lulus'],
                'status'     => $s['status'],
            ])->values();

            return response()->json([
                'success' => true,
                'data'    => [
                    'profile'          => $this->buildDosenProfile($user),
                    'summary'          => [
                        'rata_rata_ips' => $rataRataIps,
                        'ipk_tertinggi' => $ipkTertinggi,
                        'ipk_terendah'  => $ipkTerendah,
                    ],
                    'semester_options' => $semesterOptions,
                    'items'            => $items,
                    'pagination'       => $this->buildPagination($total, $page, $perPage),
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat nilai mahasiswa: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/dosen-wali/nilai-mahasiswa/{studentId}
     */
    public function apiNilaiMahasiswaDetail($studentId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $advisees = $this->getEnrichedAdvisees($user->id);
        $student  = $advisees->firstWhere('student_id', (int) $studentId);

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Data nilai mahasiswa tidak ditemukan.'], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $student,
        ]);
    }

    /**
     * GET /api/dosen-wali/nilai-mahasiswa/export
     */
    public function apiNilaiMahasiswaExport(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $filtered = $this->filterAdvisees($this->getEnrichedAdvisees($user->id), $request);

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="rekap-nilai-mahasiswa-' . date('Ymd-His') . '.csv"',
        ];

        $callback = function () use ($filtered) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['No', 'Nama Mahasiswa', 'NPM', 'Program Studi', 'IPS', 'IPK', 'SKS Lulus', 'Status']);
            foreach ($filtered->values() as $idx => $s) {
                fputcsv($out, [
                    $idx + 1,
                    $s['name'],
                    $s['npm'],
                    $s['prodi'],
                    $s['ips'] !== null ? number_format((float) $s['ips'], 2) : '-',
                    $s['ipk'] !== null ? number_format((float) $s['ipk'], 2) : '-',
                    $s['sks_lulus'],
                    $s['status'],
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * GET /api/dosen-wali/laporan
     */
    public function apiLaporan(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        try {
            $advisees = $this->getEnrichedAdvisees($user->id);
            $angkatanOptions = $advisees->pluck('angkatan')->filter()->unique()->sort()->values();
            $academicYears = AcademicYear::orderByDesc('is_active')->orderByDesc('year_name')->get()
                ->map(fn ($ay) => [
                    'id'    => $ay->id,
                    'label' => trim($ay->year_name . ' ' . $ay->semester),
                ])->values();

            $baseQuery = AdvisorReport::where('lecturer_id', $user->id);
            $terkirimCount = (clone $baseQuery)->where('status', 'Terkirim')->count();
            $drafCount     = (clone $baseQuery)->where('status', 'Draf')->count();

            $query = AdvisorReport::with('academicYear')
                ->where('lecturer_id', $user->id)
                ->orderByDesc('id');

            if ($request->filled('academic_year_id') && $request->academic_year_id !== 'all') {
                $query->where('academic_year_id', $request->academic_year_id);
            }
            if ($request->filled('angkatan') && $request->angkatan !== 'all') {
                $query->where('angkatan', $request->angkatan);
            }

            $allReports = $query->get();
            $perPage = max(1, min(50, (int) $request->input('per_page', 5)));
            $page    = max(1, (int) $request->input('page', 1));
            $total   = $allReports->count();
            $items   = $allReports->slice(($page - 1) * $perPage, $perPage)->map(function ($r) use ($user) {
                $ayLabel = $r->academic_year_label
                    ?? ($r->academicYear ? trim($r->academicYear->year_name . ' ' . $r->academicYear->semester) : '-');
                $dateSource = $r->submitted_at ?? $r->created_at;
                return [
                    'id'                  => $r->id,
                    'title'               => $r->title,
                    'academic_year_id'    => $r->academic_year_id,
                    'academic_year_label' => $ayLabel,
                    'angkatan'            => $r->angkatan ?: 'Semua',
                    'evaluated_count'     => $r->evaluated_count,
                    'tanggal_dibuat'      => $dateSource ? Carbon::parse($dateSource)->translatedFormat('d M Y') : '-',
                    'penanggung_jawab'    => $user->name ?: 'Dosen Wali',
                    'status'              => $r->status,
                    'notes'               => $r->notes,
                ];
            })->values();

            return response()->json([
                'success' => true,
                'data'    => [
                    'profile'               => $this->buildDosenProfile($user),
                    'summary'               => [
                        'laporan_terkirim'         => $terkirimCount,
                        'laporan_draf'             => $drafCount,
                        'total_mahasiswa_evaluasi' => $advisees->count(),
                    ],
                    'academic_year_options' => $academicYears,
                    'angkatan_options'      => $angkatanOptions,
                    'items'                 => $items,
                    'pagination'            => $this->buildPagination($total, $page, $perPage),
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat daftar laporan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * POST /api/dosen-wali/laporan
     */
    public function apiLaporanStore(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'title'            => 'required|string|max:200',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'angkatan'         => 'nullable|string|max:20',
            'notes'            => 'nullable|string',
            'status'           => 'required|in:Draf,Terkirim',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        try {
            $advisees = $this->getEnrichedAdvisees($user->id);
            $angkatan = ($request->angkatan && $request->angkatan !== 'all') ? $request->angkatan : null;
            $evalCount = $angkatan
                ? $advisees->filter(fn ($s) => (string) $s['angkatan'] === (string) $angkatan)->count()
                : $advisees->count();

            $ay = $request->academic_year_id
                ? AcademicYear::find($request->academic_year_id)
                : AcademicYear::getActive();

            $report = AdvisorReport::create([
                'lecturer_id'         => $user->id,
                'academic_year_id'    => $ay?->id,
                'title'               => $request->title,
                'academic_year_label' => $ay ? trim($ay->year_name . ' ' . $ay->semester) : '-',
                'angkatan'            => $angkatan,
                'evaluated_count'     => $evalCount,
                'notes'               => $request->notes,
                'status'              => $request->status,
                'submitted_at'        => $request->status === 'Terkirim' ? Carbon::now() : null,
            ]);

            AuditLogger::log('CREATE_ADVISOR_REPORT', 'DosenWali', ['title' => $report->title, 'status' => $report->status], $report->id);

            return response()->json([
                'success' => true,
                'message' => 'Laporan akademik berhasil disimpan.',
                'data'    => $report,
            ], 201);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan laporan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * GET /api/dosen-wali/laporan/{id}
     */
    public function apiLaporanShow($id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $report = AdvisorReport::with('academicYear')
            ->where('lecturer_id', $user->id)
            ->find($id);

        if (!$report) {
            return response()->json(['success' => false, 'message' => 'Laporan tidak ditemukan.'], 404);
        }

        return response()->json(['success' => true, 'data' => $report]);
    }

    /**
     * PUT /api/dosen-wali/laporan/{id}
     */
    public function apiLaporanUpdate(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $report = AdvisorReport::where('lecturer_id', $user->id)->find($id);
        if (!$report) {
            return response()->json(['success' => false, 'message' => 'Laporan tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'title'            => 'required|string|max:200',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'angkatan'         => 'nullable|string|max:20',
            'notes'            => 'nullable|string',
            'status'           => 'required|in:Draf,Terkirim',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $ay = $request->academic_year_id ? AcademicYear::find($request->academic_year_id) : $report->academicYear;
        $angkatan = ($request->angkatan && $request->angkatan !== 'all') ? $request->angkatan : null;

        $report->update([
            'title'               => $request->title,
            'academic_year_id'    => $ay?->id,
            'academic_year_label' => $ay ? trim($ay->year_name . ' ' . $ay->semester) : $report->academic_year_label,
            'angkatan'            => $angkatan,
            'notes'               => $request->notes,
            'status'              => $request->status,
            'submitted_at'        => $request->status === 'Terkirim' ? ($report->submitted_at ?? Carbon::now()) : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Laporan akademik berhasil diperbarui.',
            'data'    => $report,
        ]);
    }

    /**
     * DELETE /api/dosen-wali/laporan/{id}
     */
    public function apiLaporanDestroy($id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $report = AdvisorReport::where('lecturer_id', $user->id)->find($id);
        if (!$report) {
            return response()->json(['success' => false, 'message' => 'Laporan tidak ditemukan.'], 404);
        }

        $report->delete();
        return response()->json(['success' => true, 'message' => 'Laporan berhasil dihapus.']);
    }

    /**
     * GET /api/dosen-wali/laporan/{id}/download
     */
    public function apiLaporanDownload($id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $report = AdvisorReport::where('lecturer_id', $user->id)->find($id);
        if (!$report) {
            return response()->json(['success' => false, 'message' => 'Laporan tidak ditemukan.'], 404);
        }

        $advisees = $this->getEnrichedAdvisees($user->id);
        if ($report->angkatan) {
            $advisees = $advisees->filter(fn ($s) => (string) $s['angkatan'] === (string) $report->angkatan)->values();
        }

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-akademik-' . $report->id . '.csv"',
        ];

        $callback = function () use ($report, $advisees, $user) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Judul Laporan', $report->title]);
            fputcsv($out, ['Tahun Akademik', $report->academic_year_label]);
            fputcsv($out, ['Penanggung Jawab', $user->name]);
            fputcsv($out, ['Status', $report->status]);
            fputcsv($out, []);
            fputcsv($out, ['No', 'Nama Mahasiswa', 'NPM', 'Program Studi', 'Angkatan', 'IPS', 'IPK', 'Status KRS', 'Status']);
            foreach ($advisees as $idx => $s) {
                fputcsv($out, [
                    $idx + 1,
                    $s['name'],
                    $s['npm'],
                    $s['prodi'],
                    $s['angkatan'],
                    $s['ips'] !== null ? number_format((float) $s['ips'], 2) : '-',
                    $s['ipk'] !== null ? number_format((float) $s['ipk'], 2) : '-',
                    $s['krs_status'],
                    $s['status'],
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * GET /api/dosen-wali/pengaturan
     */
    public function apiPengaturan()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $lecturer = Lecturer::with('studyProgram')->where('user_id', $user->id)->first();
        $pref = AdvisorPreference::where('lecturer_id', $user->id)->first();
        $studyPrograms = StudyProgram::orderBy('name')->get(['id', 'name']);

        return response()->json([
            'success' => true,
            'data'    => [
                'banner_profile' => $this->buildDosenProfile($user),
                'profile'        => [
                    'name'             => $user->name,
                    'nip_nidn'         => $lecturer?->nidn ?? $lecturer?->nip ?? $user->npm ?? '',
                    'study_program_id' => $lecturer?->study_program_id,
                    'prodi'            => $lecturer?->studyProgram?->name ?? 'Sistem Informasi',
                    'email'            => $user->email,
                    'phone'            => $lecturer?->phone ?? '',
                    'avatar_url'       => $pref?->avatar_path ? asset('storage/' . $pref->avatar_path) : null,
                ],
                'preferences'    => [
                    'student_quota'         => $pref?->student_quota ?? 24,
                    'advising_room'         => $pref?->advising_room ?? 'Ruang Dosen 2 (Gedung B)',
                    'online_consultation'   => $pref ? (bool) $pref->online_consultation : true,
                    'krs_submission_notif'  => $pref ? (bool) $pref->krs_submission_notif : true,
                    'allow_student_message' => $pref ? (bool) $pref->allow_student_message : true,
                    'monthly_email_report'  => $pref ? (bool) $pref->monthly_email_report : false,
                ],
                'study_programs' => $studyPrograms,
            ],
        ]);
    }

    /**
     * POST /api/dosen-wali/pengaturan (supports multipart form-data for avatar + profile + preferences)
     */
    public function apiPengaturanUpdate(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'name'             => 'required|string|max:150',
            'email'            => 'required|email|max:150|unique:users,email,' . $user->id,
            'nip_nidn'         => 'nullable|string|max:50',
            'phone'            => 'nullable|string|max:30',
            'study_program_id' => 'nullable|exists:study_programs,id',
            'student_quota'    => 'nullable|integer|min:1|max:200',
            'advising_room'    => 'nullable|string|max:150',
            'avatar'           => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        try {
            DB::transaction(function () use ($request, $user) {
                $user->name  = $request->name;
                $user->email = $request->email;
                if ($request->filled('nip_nidn')) {
                    $user->npm = $request->nip_nidn;
                }
                $user->save();

                $lecturer = Lecturer::firstOrNew(['user_id' => $user->id]);
                $lecturer->name  = $request->name;
                $lecturer->email = $request->email;
                if ($request->filled('nip_nidn')) {
                    $lecturer->nidn = $request->nip_nidn;
                }
                if ($request->has('phone')) {
                    $lecturer->phone = $request->phone;
                }
                if ($request->filled('study_program_id')) {
                    $lecturer->study_program_id = $request->study_program_id;
                }
                $lecturer->save();

                $pref = AdvisorPreference::firstOrNew(['lecturer_id' => $user->id]);
                if ($request->filled('student_quota')) {
                    $pref->student_quota = (int) $request->student_quota;
                }
                if ($request->has('advising_room')) {
                    $pref->advising_room = $request->advising_room;
                }
                $pref->online_consultation   = filter_var($request->input('online_consultation', true), FILTER_VALIDATE_BOOLEAN);
                $pref->krs_submission_notif  = filter_var($request->input('krs_submission_notif', true), FILTER_VALIDATE_BOOLEAN);
                $pref->allow_student_message = filter_var($request->input('allow_student_message', true), FILTER_VALIDATE_BOOLEAN);
                $pref->monthly_email_report  = filter_var($request->input('monthly_email_report', false), FILTER_VALIDATE_BOOLEAN);

                if ($request->hasFile('avatar')) {
                    $path = $request->file('avatar')->store('avatars/dosen-wali', 'public');
                    $pref->avatar_path = $path;
                }

                $pref->save();
            });

            AuditLogger::log('UPDATE_ADVISOR_SETTINGS', 'DosenWali', ['user_id' => $user->id], $user->id);

            return response()->json([
                'success' => true,
                'message' => 'Pengaturan profil dan preferensi bimbingan berhasil disimpan.',
            ]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan pengaturan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * POST /api/dosen-wali/pengaturan/password
     */
    public function apiPengaturanPassword(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password'     => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'new_password.required'     => 'Kata sandi baru wajib diisi.',
            'new_password.min'          => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed'    => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        if (!Hash::check($request->current_password, $user->getAuthPassword())) {
            return response()->json(['success' => false, 'message' => 'Kata sandi saat ini salah.'], 422);
        }

        $user->password_hash = Hash::make($request->new_password);
        $user->save();

        AuditLogger::log('CHANGE_PASSWORD', 'DosenWali', ['user_id' => $user->id], $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Kata sandi berhasil diperbarui.',
        ]);
    }

    // =========================================================================
    // PRIVATE HELPERS (REAL DATABASE QUERIES)
    // =========================================================================

    private function buildDosenProfile(User $user): array
    {
        $lecturer = Lecturer::with('studyProgram')->where('user_id', $user->id)->first();
        $activeYear = AcademicYear::getActive();

        $prodiName = $lecturer?->studyProgram?->name ?? 'Sistem Informasi';
        $tahunAkademik = $activeYear
            ? trim($activeYear->year_name . ' ' . strtolower($activeYear->semester))
            : '-';

        return [
            'id'             => $user->id,
            'name'           => $user->name,
            'nidn'           => $lecturer?->nidn ?? $user->npm ?? '-',
            'email'          => $user->email,
            'role'           => $user->role,
            'prodi'          => $prodiName,
            'tahun_akademik' => $tahunAkademik,
        ];
    }

    private function getEnrichedAdvisees(int $lecturerId): Collection
    {
        $advisors = AcademicAdvisor::with(['student'])
            ->where('lecturer_id', $lecturerId)
            ->where('is_active', true)
            ->orderBy('id', 'asc')
            ->get();

        if ($advisors->isEmpty()) {
            return collect();
        }

        $studentUsers = $advisors->pluck('student')->filter()->values();
        $studentIds   = $studentUsers->pluck('id')->all();
        $studentNims  = $studentUsers->pluck('npm')->filter()->all();

        $studentProfiles = Student::with(['studyProgram', 'academicYear'])
            ->whereIn('user_id', $studentIds)
            ->get()
            ->keyBy('user_id');

        $latestStatuses = StudentStatus::whereIn('student_id', $studentIds)
            ->orderByDesc('id')
            ->get()
            ->unique('student_id')
            ->keyBy('student_id');

        $allKrsKhs = KrsKhs::where(function ($q) use ($studentIds, $studentNims) {
                $q->whereIn('student_id', $studentIds);
                if (!empty($studentNims)) {
                    $q->orWhereIn('nim', $studentNims);
                }
            })
            ->orderByDesc('id')
            ->get();

        return $advisors->map(function ($advisor) use ($studentProfiles, $latestStatuses, $allKrsKhs) {
            $u = $advisor->student;
            if (!$u) {
                return null;
            }

            $profile = $studentProfiles->get($u->id);
            $statusModel = $latestStatuses->get($u->id);
            $status = $statusModel?->status ?? $u->status ?? 'Aktif';

            $studentKrs = $allKrsKhs->filter(function ($row) use ($u) {
                return strtoupper($row->type) === 'KRS'
                    && ((int) $row->student_id === (int) $u->id || ($u->npm && $row->nim === $u->npm));
            })->values();

            $studentKhs = $allKrsKhs->filter(function ($row) use ($u) {
                return strtoupper($row->type) === 'KHS'
                    && ((int) $row->student_id === (int) $u->id || ($u->npm && $row->nim === $u->npm));
            })->values();

            $latestKrs = $studentKrs->first();
            $latestKhs = $studentKhs->first();

            $parsedLatest = $this->parseIpsIpk($latestKhs?->ipk);

            $khsHistory = $studentKhs->map(function ($khs) {
                $parsed = $this->parseIpsIpk($khs->ipk);
                return [
                    'id'       => $khs->id,
                    'semester' => $khs->semester,
                    'sks'      => (int) $khs->sks,
                    'ips'      => $parsed['ips'],
                    'ipk'      => $parsed['ipk'],
                    'status'   => $khs->status,
                ];
            })->values()->all();

            $krsHistory = $studentKrs->map(function ($krs) {
                return [
                    'id'       => $krs->id,
                    'semester' => $krs->semester,
                    'sks'      => (int) $krs->sks,
                    'status'   => $krs->status,
                ];
            })->values()->all();

            $prodi = $profile?->studyProgram?->name
                ?? $latestKrs?->prodi
                ?? $latestKhs?->prodi
                ?? 'Sistem Informasi';

            $angkatan = $this->resolveAngkatan($u, $profile);
            $sksLulus = (int) $studentKhs->sum('sks');

            $prodiCode = $profile?->studyProgram?->code
                ? explode('-', $profile->studyProgram->code)[0]
                : (str_contains(strtolower($prodi), 'informasi') ? 'SI' : 'IF');

            return [
                'student_id'    => $u->id,
                'name'          => $u->name,
                'npm'           => $u->npm ?? $profile?->nim ?? '-',
                'email'         => $u->email,
                'prodi'         => $prodi,
                'kelas'         => $prodiCode . '-' . (substr((string) $angkatan, -1) ?: 'A'),
                'angkatan'      => $angkatan,
                'status'        => $status,
                'ips'           => $parsedLatest['ips'],
                'ipk'           => $parsedLatest['ipk'],
                'sks_lulus'     => $sksLulus,
                'latest_krs_id' => $latestKrs?->id,
                'krs_sks'       => $latestKrs ? (int) $latestKrs->sks : 0,
                'krs_semester'  => $latestKrs?->semester ?? '-',
                'krs_status'    => $latestKrs?->status ?? 'Belum Mengisi',
                'notes'         => $advisor->notes,
                'krs_history'   => $krsHistory,
                'khs_history'   => $khsHistory,
            ];
        })->filter()->values();
    }

    private function parseIpsIpk(?string $raw): array
    {
        if (!$raw) {
            return ['ips' => null, 'ipk' => null];
        }

        if (str_contains($raw, '/')) {
            $parts = array_map('trim', explode('/', $raw));
            $ips = is_numeric($parts[0] ?? null) ? round((float) $parts[0], 2) : null;
            $ipk = is_numeric($parts[1] ?? null) ? round((float) $parts[1], 2) : $ips;
            return ['ips' => $ips, 'ipk' => $ipk];
        }

        $val = is_numeric(trim($raw)) ? round((float) trim($raw), 2) : null;
        return ['ips' => $val, 'ipk' => $val];
    }

    private function resolveAngkatan(User $user, ?Student $profile): string
    {
        if ($profile?->academicYear?->year_name) {
            if (preg_match('/^(\d{4})/', $profile->academicYear->year_name, $m)) {
                return $m[1];
            }
        }

        $npm = (string) ($user->npm ?? $profile?->nim ?? '');
        if (preg_match('/^(2[0-9])\d{6,}/', $npm, $m)) {
            return '20' . $m[1];
        }
        if (preg_match('/^\d{3}(2[0-9])\d{3}/', $npm, $m)) {
            return '20' . $m[1];
        }

        return $user->created_at ? $user->created_at->format('Y') : date('Y');
    }

    private function filterAdvisees(Collection $advisees, Request $request): Collection
    {
        $filtered = $advisees;

        if ($request->filled('search')) {
            $q = mb_strtolower(trim($request->search));
            $filtered = $filtered->filter(function ($s) use ($q) {
                return str_contains(mb_strtolower($s['name']), $q)
                    || str_contains(mb_strtolower($s['npm']), $q)
                    || str_contains(mb_strtolower($s['prodi']), $q);
            });
        }

        if ($request->filled('angkatan') && $request->angkatan !== 'all') {
            $angkatan = (string) $request->angkatan;
            $filtered = $filtered->filter(fn ($s) => (string) $s['angkatan'] === $angkatan);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $status = mb_strtolower($request->status);
            $filtered = $filtered->filter(fn ($s) => mb_strtolower($s['status']) === $status);
        }

        return $filtered->values();
    }

    private function buildIpkTrend(Collection $advisees): array
    {
        $bySemester = [];
        foreach ($advisees as $s) {
            foreach ($s['khs_history'] as $khs) {
                if ($khs['ipk'] === null) {
                    continue;
                }
                $sem = $khs['semester'] ?: 'Semester';
                $bySemester[$sem][] = $khs['ipk'];
            }
        }

        if (empty($bySemester)) {
            return [
                'labels'     => [],
                'values'     => [],
                'latest_avg' => 0.0,
                'delta'      => 0.0,
            ];
        }

        ksort($bySemester, SORT_NATURAL);

        $labels = [];
        $values = [];
        foreach ($bySemester as $sem => $list) {
            $labels[] = str_replace('Semester ', 'Smt ', $sem);
            $values[] = round(array_sum($list) / count($list), 2);
        }

        $latest = end($values);
        $prev   = count($values) >= 2 ? $values[count($values) - 2] : $latest;

        return [
            'labels'     => $labels,
            'values'     => $values,
            'latest_avg' => $latest,
            'delta'      => round($latest - $prev, 2),
        ];
    }

    private function isKrsApproved(?string $status): bool
    {
        return in_array(mb_strtolower((string) $status), ['disetujui', 'approved', 'diterbitkan'], true);
    }

    private function isKrsPending(?string $status): bool
    {
        return in_array(mb_strtolower((string) $status), ['menunggu', 'draf', 'belum disetujui', 'pending'], true);
    }

    private function lecturerOwnsKrs(int $lecturerId, KrsKhs $krs): bool
    {
        $advisees = AcademicAdvisor::with('student')
            ->where('lecturer_id', $lecturerId)
            ->where('is_active', true)
            ->get();

        foreach ($advisees as $adv) {
            $u = $adv->student;
            if (!$u) {
                continue;
            }
            if ((int) $krs->student_id === (int) $u->id || ($u->npm && $krs->nim === $u->npm)) {
                return true;
            }
        }
        return false;
    }

    private function buildPagination(int $total, int $page, int $perPage): array
    {
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page     = min($page, $lastPage);
        $from     = $total > 0 ? (($page - 1) * $perPage) + 1 : 0;
        $to       = min($total, $page * $perPage);

        return [
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => $lastPage,
            'from'         => $from,
            'to'           => $to,
        ];
    }
}
