<?php

namespace App\Http\Controllers;

use App\Models\AcademicAdvisor;
use App\Models\AcademicSetting;
use App\Models\Announcement;
use App\Models\KrsKhs;
use App\Models\KrsPeriod;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentEnrollment;
use App\Models\StudentInvoice;
use App\Models\StudentLeaveRequest;
use App\Models\StudentPayment;
use App\Models\StudentPreference;
use App\Models\StudentStatus;
use App\Models\StudentTask;
use App\Models\User;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Throwable;

class MahasiswaDashboardController extends Controller
{
    // =========================================================================
    // WEB VIEW ROUTES (9 MENU MAHASISWA)
    // =========================================================================

    public function index()
    {
        return view('mahasiswa.dashboard');
    }

    public function krs()
    {
        return view('mahasiswa.krs.index');
    }

    public function jadwalKuliah()
    {
        return view('mahasiswa.jadwal-kuliah.index');
    }

    public function nilai()
    {
        return view('mahasiswa.nilai.index');
    }

    public function khs()
    {
        return view('mahasiswa.khs.index');
    }

    public function dataAkademik()
    {
        return view('mahasiswa.data-akademik.index');
    }

    public function keuangan()
    {
        return view('mahasiswa.keuangan.index');
    }

    public function presensi()
    {
        return view('mahasiswa.presensi.index');
    }

    public function pengaturan()
    {
        return view('mahasiswa.pengaturan.index');
    }

    // =========================================================================
    // API ENDPOINTS (/api/mahasiswa/...)
    // =========================================================================

    public function apiProfile()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        return response()->json([
            'success' => true,
            'data'    => $this->buildProfileData($user),
        ]);
    }

    public function apiUpdateProfile(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'nama'    => 'required|string|max:100',
            'email'   => 'required|email|max:100|unique:users,email,' . $user->id,
            'telepon' => 'nullable|string|max:30',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        try {
            $user->name = trim($request->input('nama'));
            $user->email = strtolower(trim($request->input('email')));
            $user->save();

            Student::where('user_id', $user->id)->update([
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $request->input('telepon'),
            ]);

            StudentPreference::updateOrCreate(
                ['student_id' => $user->id],
                ['phone' => $request->input('telepon')]
            );

            AuditLogger::log('UPDATE_MAHASISWA_PROFILE', 'Mahasiswa', ['name' => $user->name, 'email' => $user->email], $user->id);

            return response()->json([
                'success' => true,
                'message' => 'Profil mahasiswa berhasil diperbarui.',
                'data'    => $this->buildProfileData($user->fresh()),
            ]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function apiDashboard()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $currentSemester = $this->getLatestSemesterLabel($user->id);
        $currentEnrollments = StudentEnrollment::where('student_id', $user->id)
            ->where('semester_label', $currentSemester)
            ->get();

        $sksDiambil = (int) $currentEnrollments->sum('sks');
        $sksMaks = (int) (AcademicSetting::getVal('max_sks') ?? 24);
        $totalMatkul = $currentEnrollments->count();

        $ipk = $this->calculateCumulativeIpk($user->id);
        $latestStatus = StudentStatus::where('student_id', $user->id)->orderByDesc('id')->first();
        $statusAkademik = $latestStatus?->status ?? ($user->status === 'active' ? 'Aktif' : ($user->status ?? 'Aktif'));

        $todayName = $this->getTodayIndo();
        $jadwalHariIni = $currentEnrollments->filter(function ($e) use ($todayName) {
            return strcasecmp((string) $e->hari, $todayName) === 0;
        })->map(function ($e) {
            return [
                'id'          => $e->id,
                'waktu'       => ($e->jam_mulai ?? '') . ($e->jam_selesai ? ' - ' . $e->jam_selesai : ''),
                'jam_mulai'   => $e->jam_mulai,
                'jam_selesai' => $e->jam_selesai,
                'status'      => 'Terjadwal',
                'nama_mk'     => $e->nama_mk,
                'course_name' => $e->nama_mk,
                'ruangan'     => $e->ruangan,
                'mode'        => $e->schedule_type,
                'sesi'        => $e->kelas,
                'dosen'       => $e->dosen_name,
                'lecturer'    => $e->dosen_name,
            ];
        })->values();

        $krsRecord = KrsKhs::where('student_id', $user->id)->where('type', 'KRS')->orderByDesc('id')->first();
        $krsStatusLabel = $krsRecord?->status ?? ($totalMatkul > 0 ? 'Disetujui' : 'Belum Mengisi');

        $announcements = Announcement::activeForRole('Mahasiswa')
            ->orderByDesc('published_at')
            ->limit(5)
            ->get()
            ->map(fn ($a) => [
                'id'       => $a->id,
                'title'    => $a->title,
                'judul'    => $a->title,
                'message'  => $a->content,
                'category' => $a->category ?? 'Akademik',
            ])->values();

        $ipkHistory = $this->buildIpkHistory($user->id);

        $tugas = StudentTask::where('student_id', $user->id)
            ->where('is_submitted', false)
            ->orderBy('id', 'asc')
            ->limit(5)
            ->get()
            ->map(fn ($t) => [
                'id'       => $t->id,
                'jenis'    => $t->jenis,
                'type'     => $t->jenis,
                'nama_mk'  => $t->nama_mk . ' — ' . $t->title,
                'title'    => $t->title,
                'deadline' => $t->deadline,
            ])->values();

        $unpaidInvoices = StudentInvoice::where('student_id', $user->id)
            ->where('total_amount', '>', 0)
            ->where('status', '!=', 'Lunas')
            ->get();

        $keuangan = $unpaidInvoices->isEmpty()
            ? [
                'lunas'   => true,
                'status'  => 'paid',
                'message' => 'Seluruh tagihan semester Anda sudah lunas. Akses KRS & Ujian terbuka.',
            ]
            : [
                'lunas'   => false,
                'status'  => 'unpaid',
                'message' => 'Anda memiliki ' . $unpaidInvoices->count() . ' tagihan belum lunas sebesar Rp ' . number_format($unpaidInvoices->sum('total_amount'), 0, ',', '.'),
            ];

        return response()->json([
            'success' => true,
            'data'    => [
                'sks_diambil'     => $sksDiambil,
                'sks_maksimal'    => $sksMaks,
                'total_matkul'    => $totalMatkul,
                'semester_label'  => $currentSemester,
                'semester'        => $currentSemester,
                'ipk'             => $ipk,
                'status_akademik' => $statusAkademik,
                'jadwal_hari_ini' => $jadwalHariIni,
                'krs'             => [
                    'periode'       => $currentSemester,
                    'sks_diambil'   => $sksDiambil,
                    'total_matkul'  => $totalMatkul,
                    'sks_terpenuhi' => $sksDiambil,
                    'sks_maksimal'  => $sksMaks,
                    'status_label'  => $krsStatusLabel,
                    'updated_at'    => $krsRecord?->updated_at ? $krsRecord->updated_at->translatedFormat('d M Y') : now()->translatedFormat('d M Y'),
                ],
                'informasi'       => $announcements,
                'ipk_history'     => $ipkHistory,
                'tugas'           => $tugas,
                'keuangan'        => $keuangan,
            ],
        ]);
    }

    public function apiSemesters()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $sems = StudentEnrollment::where('student_id', $user->id)
            ->select('semester_label')
            ->distinct()
            ->orderByDesc('id')
            ->pluck('semester_label')
            ->map(fn ($label) => ['id' => $label, 'name' => $label, 'label' => $label])
            ->values();

        if ($sems->isEmpty()) {
            $sems = collect([['id' => 'Ganjil 2026/2027 (Sem 5)', 'name' => 'Ganjil 2026/2027 (Sem 5)', 'label' => 'Ganjil 2026/2027 (Sem 5)']]);
        }

        return response()->json(['success' => true, 'data' => $sems]);
    }

    public function apiKrsPeriodes()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $sems = StudentEnrollment::where('student_id', $user->id)
            ->select('semester_label')
            ->distinct()
            ->orderByDesc('id')
            ->pluck('semester_label');

        $data = $sems->map(fn ($label) => ['id' => $label, 'name' => $label, 'label' => $label])->values();

        if ($data->isEmpty()) {
            $periods = KrsPeriod::orderByDesc('id')->get();
            $data = $periods->map(fn ($p) => ['id' => $p->name, 'name' => $p->name, 'label' => $p->name])->values();
        }

        return response()->json(['success' => true, 'data' => $data]);
    }

    public function apiKrs(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $periode = $request->query('periode');
        $query = StudentEnrollment::where('student_id', $user->id);

        if ($periode && $periode !== 'current') {
            $query->where('semester_label', $periode);
        } else {
            $query->where('semester_label', $this->getLatestSemesterLabel($user->id));
        }

        $courses = $query->orderBy('id', 'asc')->get()->map(fn ($e) => [
            'id'          => $e->id,
            'kode_mk'     => $e->kode_mk,
            'nama_mk'     => $e->nama_mk,
            'course_name' => $e->nama_mk,
            'sks'         => (int) $e->sks,
            'kelas'       => $e->kelas,
            'dosen_name'  => $e->dosen_name,
            'dosen'       => $e->dosen_name,
            'hari'        => $e->hari,
            'waktu'       => ($e->jam_mulai ?? '') . ($e->jam_selesai ? ' - ' . $e->jam_selesai : ''),
            'ruangan'     => $e->ruangan,
            'status'      => $e->krs_status,
        ])->values();

        $maxSks = (int) (AcademicSetting::getVal('max_sks') ?? 24);

        return response()->json([
            'success'   => true,
            'batas_sks' => $maxSks,
            'max_sks'   => $maxSks,
            'data'      => $courses,
        ]);
    }

    public function apiSchedules(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $sem = $request->query('semester');
        $query = StudentEnrollment::where('student_id', $user->id);

        if ($sem && $sem !== 'current') {
            $query->where('semester_label', $sem);
        } else {
            $query->where('semester_label', $this->getLatestSemesterLabel($user->id));
        }

        $schedules = $query->orderBy('id', 'asc')->get()->map(fn ($e) => [
            'id'          => $e->id,
            'matkul_id'   => $e->id,
            'kode_mk'     => $e->kode_mk,
            'nama_mk'     => $e->nama_mk,
            'course_name' => $e->nama_mk,
            'sks'         => (int) $e->sks,
            'kelas'       => $e->kelas,
            'hari'        => $e->hari,
            'day'         => $e->hari,
            'jam_mulai'   => $e->jam_mulai,
            'start_time'  => $e->jam_mulai,
            'jam_selesai' => $e->jam_selesai,
            'end_time'    => $e->jam_selesai,
            'dosen_name'  => $e->dosen_name,
            'dosen'       => $e->dosen_name,
            'ruangan'     => $e->ruangan,
            'type'        => $e->schedule_type ?? 'teori',
            'jenis'       => $e->schedule_type ?? 'teori',
        ])->values();

        return response()->json(['success' => true, 'data' => $schedules]);
    }

    public function apiGrades(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $sem = $request->query('semester');
        $query = StudentEnrollment::where('student_id', $user->id);

        if ($sem && $sem !== 'current') {
            $query->where('semester_label', $sem);
        } else {
            $query->where('semester_label', $this->getLatestSemesterLabel($user->id));
        }

        $grades = $query->orderBy('id', 'asc')->get()->map(fn ($e) => [
            'id'            => $e->id,
            'kode_mk'       => $e->kode_mk,
            'course_code'   => $e->kode_mk,
            'nama_mk'       => $e->nama_mk,
            'course_name'   => $e->nama_mk,
            'sks'           => (int) $e->sks,
            'nilai_angka'   => $e->nilai_angka !== null ? (float) $e->nilai_angka : 0.0,
            'grade_numeric' => $e->nilai_angka !== null ? (float) $e->nilai_angka : 0.0,
            'nilai_huruf'   => $e->nilai_huruf ?? '-',
            'grade_letter'  => $e->nilai_huruf ?? '-',
            'semester'      => $e->semester_label,
        ])->values();

        return response()->json(['success' => true, 'data' => $grades]);
    }

    public function apiIpk()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $ipk = $this->calculateCumulativeIpk($user->id);

        return response()->json([
            'success' => true,
            'ipk'     => $ipk,
            'data'    => ['ipk' => $ipk],
        ]);
    }

    public function apiGradesHistory(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $sem = $request->query('semester');
        $query = StudentEnrollment::where('student_id', $user->id)->whereNotNull('nilai_huruf');

        if ($sem && $sem !== 'current') {
            $query->where('semester_label', $sem);
        }

        $grades = $query->orderByDesc('id')->get()->map(fn ($e) => [
            'id'            => $e->id,
            'kode_mk'       => $e->kode_mk,
            'course_code'   => $e->kode_mk,
            'nama_mk'       => $e->nama_mk,
            'course_name'   => $e->nama_mk,
            'sks'           => (int) $e->sks,
            'nilai_angka'   => $e->nilai_angka !== null ? (float) $e->nilai_angka : 0.0,
            'grade_numeric' => $e->nilai_angka !== null ? (float) $e->nilai_angka : 0.0,
            'nilai_huruf'   => $e->nilai_huruf ?? '-',
            'grade_letter'  => $e->nilai_huruf ?? '-',
            'semester'      => $e->semester_label,
        ])->values();

        return response()->json(['success' => true, 'data' => $grades]);
    }

    public function apiKhs(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $sem = $request->query('semester');
        if (!$sem || $sem === 'current') {
            $sem = $this->getLatestSemesterLabel($user->id);
        }

        $courses = StudentEnrollment::where('student_id', $user->id)
            ->where('semester_label', $sem)
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn ($e) => [
                'id'            => $e->id,
                'kode_mk'       => $e->kode_mk,
                'course_code'   => $e->kode_mk,
                'nama_mk'       => $e->nama_mk,
                'course_name'   => $e->nama_mk,
                'sks'           => (int) $e->sks,
                'nilai_angka'   => $e->nilai_angka !== null ? (float) $e->nilai_angka : 0.0,
                'grade_numeric' => $e->nilai_angka !== null ? (float) $e->nilai_angka : 0.0,
                'nilai_huruf'   => $e->nilai_huruf ?? '-',
                'grade_letter'  => $e->nilai_huruf ?? '-',
            ])->values();

        $totalBobot = 0;
        $totalSksSem = 0;
        foreach ($courses as $c) {
            $totalBobot += $c['sks'] * $c['nilai_angka'];
            $totalSksSem += $c['sks'];
        }

        $ips = $totalSksSem > 0 ? round($totalBobot / $totalSksSem, 2) : 0.0;
        $ipk = $this->calculateCumulativeIpk($user->id);
        $totalSksKeseluruhan = (int) StudentEnrollment::where('student_id', $user->id)->whereNotNull('nilai_huruf')->sum('sks');

        return response()->json([
            'success' => true,
            'data'    => [
                'semester'              => $sem,
                'ips'                   => $ips,
                'ipk'                   => $ipk,
                'total_sks_semester'    => $totalSksSem,
                'total_sks_keseluruhan' => $totalSksKeseluruhan,
                'trend_ipk'             => $this->buildIpkHistory($user->id),
                'courses'               => $courses,
            ],
        ]);
    }

    public function apiKhsPdf(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            abort(401);
        }

        $sem = $request->query('semester') ?: $this->getLatestSemesterLabel($user->id);
        $profile = $this->buildProfileData($user);
        $courses = StudentEnrollment::where('student_id', $user->id)
            ->where('semester_label', $sem)
            ->orderBy('id', 'asc')
            ->get();

        $totalBobot = 0;
        $totalSks = 0;
        foreach ($courses as $c) {
            $totalBobot += ((int) $c->sks) * ((float) ($c->nilai_angka ?? 0));
            $totalSks += (int) $c->sks;
        }
        $ips = $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0;
        $ipk = $this->calculateCumulativeIpk($user->id);

        $rowsHtml = '';
        foreach ($courses as $i => $c) {
            $rowsHtml .= '<tr>'
                . '<td>' . ($i + 1) . '</td>'
                . '<td>' . e($c->kode_mk) . '</td>'
                . '<td>' . e($c->nama_mk) . '</td>'
                . '<td>' . (int) $c->sks . '</td>'
                . '<td>' . number_format((float) ($c->nilai_angka ?? 0), 2) . '</td>'
                . '<td><strong>' . e($c->nilai_huruf ?? '-') . '</strong></td>'
                . '</tr>';
        }

        $html = '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>KHS - ' . e($profile['npm']) . '</title>'
            . '<style>body{font-family:Segoe UI,Arial,sans-serif;padding:36px;color:#0f172a}h1{font-size:20px;margin:0}table{width:100%;border-collapse:collapse;margin-top:18px;font-size:13px}th,td{border:1px solid #cbd5e1;padding:8px 10px;text-align:left}th{background:#f1f5f9}.head{border-bottom:3px solid #166534;padding-bottom:12px;margin-bottom:18px}.meta{display:grid;grid-template-columns:1fr 1fr;gap:8px;font-size:13px;background:#f8fafc;padding:12px;border-radius:8px;border:1px solid #e2e8f0}.sum{margin-top:16px;font-size:13px;font-weight:700}@media print{.no-print{display:none}}</style>'
            . '</head><body>'
            . '<div class="head"><h1>SI-AKAD — KARTU HASIL STUDI (KHS)</h1><div>Institut Informatika &amp; Komputer</div></div>'
            . '<div class="meta">'
            . '<div><strong>Nama:</strong> ' . e($profile['name']) . '</div>'
            . '<div><strong>NPM:</strong> ' . e($profile['npm']) . '</div>'
            . '<div><strong>Program Studi:</strong> ' . e($profile['prodi']) . '</div>'
            . '<div><strong>Semester:</strong> ' . e($sem) . '</div>'
            . '</div>'
            . '<table><thead><tr><th>No</th><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th><th>Angka</th><th>Huruf</th></tr></thead><tbody>' . $rowsHtml . '</tbody></table>'
            . '<div class="sum">Total SKS Semester: ' . $totalSks . ' &nbsp;|&nbsp; IPS: ' . number_format($ips, 2) . ' &nbsp;|&nbsp; IPK Kumulatif: ' . number_format($ipk, 2) . '</div>'
            . '<div class="no-print" style="margin-top:24px"><button onclick="window.print()" style="padding:10px 20px;background:#166534;color:#fff;border:none;border-radius:8px;font-weight:700;cursor:pointer">Cetak / Simpan PDF</button></div>'
            . '</body></html>';

        return response($html, 200)->header('Content-Type', 'text/html');
    }

    public function apiAcademicData()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $profile = $this->buildProfileData($user);
        $allEnrollments = StudentEnrollment::where('student_id', $user->id)->get();
        $ipk = $this->calculateCumulativeIpk($user->id);
        $totalSks = (int) $allEnrollments->whereNotNull('nilai_huruf')->sum('sks');
        $targetSks = 144;
        $sisaSks = max(0, $targetSks - $totalSks);

        $sksPerSemester = $allEnrollments->groupBy('semester_label')->map(function ($rows, $label) {
            return [
                'semester' => $label,
                'label'    => $label,
                'sks'      => (int) $rows->sum('sks'),
            ];
        })->values();

        $dist = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0];
        foreach ($allEnrollments as $e) {
            $h = strtoupper((string) ($e->nilai_huruf ?? ''));
            if ($h === '') {
                continue;
            }
            $key = str_starts_with($h, 'A') ? 'A' : (str_starts_with($h, 'B') ? 'B' : (str_starts_with($h, 'C') ? 'C' : (str_starts_with($h, 'D') ? 'D' : 'E')));
            $dist[$key] += (int) $e->sks;
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'status'           => $profile['status'],
                'semester'         => $profile['semester'],
                'angkatan'         => $profile['angkatan'],
                'ipk'              => $ipk,
                'total_sks'        => $totalSks,
                'target_sks'       => $targetSks,
                'sisa_sks'         => $sisaSks,
                'trend_ipk'        => $this->buildIpkHistory($user->id),
                'sks_per_semester' => $sksPerSemester,
                'distribusi_nilai' => $dist,
            ],
        ]);
    }

    public function apiKeuanganTagihan()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $pref = StudentPreference::firstOrCreate(['student_id' => $user->id], ['saldo' => 5500000]);

        $tagihan = StudentInvoice::where('student_id', $user->id)
            ->where('total_amount', '>', 0)
            ->where('status', '!=', 'Lunas')
            ->orderBy('due_date', 'asc')
            ->get()
            ->map(fn ($inv) => [
                'id'              => $inv->id,
                'invoice_no'      => $inv->invoice_no,
                'id_transaksi'    => $inv->invoice_no,
                'nama'            => $inv->title,
                'title'           => $inv->title,
                'jatuh_tempo'     => $inv->due_date ? $inv->due_date->translatedFormat('d M Y') : '-',
                'due_date'        => $inv->due_date?->toDateString(),
                'tagihan_awal'    => (int) $inv->original_amount,
                'original_amount' => (int) $inv->original_amount,
                'potongan'        => (int) $inv->discount_amount,
                'denda'           => (int) $inv->penalty_amount,
                'total_tagihan'   => (int) $inv->total_amount,
                'amount'          => (int) $inv->total_amount,
                'status'          => $inv->status,
                'krs_locked'      => (bool) $inv->krs_locked,
            ])->values();

        return response()->json([
            'success' => true,
            'saldo'   => (int) $pref->saldo,
            'data'    => $tagihan,
        ]);
    }

    public function apiKeuanganRiwayat()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $riwayat = StudentPayment::where('student_id', $user->id)
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn ($p) => [
                'id'            => $p->id,
                'payment_no'    => $p->payment_no,
                'nomor_bayar'   => $p->payment_no,
                'tanggal_bayar' => $p->paid_at ? $p->paid_at->translatedFormat('d M Y H:i') : '-',
                'paid_at'       => $p->paid_at?->toDateTimeString(),
                'jumlah'        => (int) $p->amount,
                'amount'        => (int) $p->amount,
                'keterangan'    => $p->description ?? $p->method,
                'description'   => $p->description ?? $p->method,
                'status'        => $p->status,
            ])->values();

        return response()->json([
            'success' => true,
            'data'    => $riwayat,
        ]);
    }

    public function apiKeuanganBayar(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $invoiceIds = $request->input('invoice_ids', []);
        $query = StudentInvoice::where('student_id', $user->id)
            ->where('total_amount', '>', 0)
            ->where('status', '!=', 'Lunas');

        if (!empty($invoiceIds) && is_array($invoiceIds)) {
            $query->whereIn('id', $invoiceIds);
        }

        $invoices = $query->get();
        if ($invoices->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Tidak ada tagihan aktif yang dipilih.'], 422);
        }

        $totalNeed = (int) $invoices->sum('total_amount');
        $pref = StudentPreference::firstOrCreate(['student_id' => $user->id], ['saldo' => 5500000]);

        if ((int) $pref->saldo < $totalNeed) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo Anda tidak mencukupi (Saldo: Rp ' . number_format($pref->saldo, 0, ',', '.') . ').',
            ], 422);
        }

        try {
            DB::transaction(function () use ($user, $invoices, $totalNeed, $pref) {
                $pref->saldo = (int) $pref->saldo - $totalNeed;
                $pref->save();

                foreach ($invoices as $inv) {
                    $paid = (int) $inv->total_amount;
                    $inv->paid_amount = (int) $inv->paid_amount + $paid;
                    $inv->total_amount = 0;
                    $inv->status = 'Lunas';
                    $inv->krs_locked = false;
                    $inv->save();

                    StudentPayment::create([
                        'student_id'     => $user->id,
                        'invoice_id'     => $inv->id,
                        'payment_no'     => 'PAY-' . date('YmdHis') . '-' . $inv->id,
                        'amount'         => $paid,
                        'method'         => 'Saldo Mahasiswa SI-AKAD',
                        'bank'           => 'Dompet SI-AKAD',
                        'reference_code' => 'TRX-' . strtoupper(uniqid()),
                        'description'    => 'Pembayaran ' . $inv->title,
                        'paid_at'        => now(),
                        'status'         => 'verified',
                    ]);
                }

                AuditLogger::log('PAYMENT_MAHASISWA', 'Keuangan', [
                    'student_id' => $user->id,
                    'amount'     => $totalNeed,
                    'count'      => $invoices->count(),
                ], $user->id);
            });

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran sebesar Rp ' . number_format($totalNeed, 0, ',', '.') . ' berhasil diproses dan lunas!',
            ]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Gagal memproses pembayaran: ' . $e->getMessage()], 500);
        }
    }

    public function apiPresensiRekap()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $rows = StudentAttendance::where('student_id', $user->id)->get();
        $hadir = $rows->where('status', 'Hadir')->count();
        $izin  = $rows->where('status', 'Izin')->count();
        $sakit = $rows->where('status', 'Sakit')->count();
        $alpa  = $rows->where('status', 'Alpa')->count();

        return response()->json([
            'success' => true,
            'data'    => [
                'hadir'          => $hadir,
                'izin'           => $izin,
                'sakit'          => $sakit,
                'alpa'           => $alpa,
                'semester_label' => $this->getLatestSemesterLabel($user->id),
            ],
        ]);
    }

    public function apiPresensiJadwalHariIni()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $todayName = $this->getTodayIndo();
        $currentSemester = $this->getLatestSemesterLabel($user->id);

        $jadwal = StudentEnrollment::where('student_id', $user->id)
            ->where('semester_label', $currentSemester)
            ->where('hari', $todayName)
            ->orderBy('jam_mulai', 'asc')
            ->first();

        if (!$jadwal) {
            $jadwal = StudentEnrollment::where('student_id', $user->id)
                ->where('semester_label', $currentSemester)
                ->orderBy('id', 'asc')
                ->first();
        }

        return response()->json([
            'success' => true,
            'data'    => $jadwal ? [
                'id'          => $jadwal->id,
                'nama_mk'     => $jadwal->nama_mk,
                'dosen'       => $jadwal->dosen_name,
                'ruangan'     => $jadwal->ruangan,
                'jam_mulai'   => $jadwal->jam_mulai,
                'jam_selesai' => $jadwal->jam_selesai,
            ] : null,
        ]);
    }

    public function apiPresensiRiwayat()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $list = StudentLeaveRequest::where('student_id', $user->id)
            ->orderByDesc('id')
            ->get()
            ->map(fn ($r) => [
                'id'         => $r->id,
                'jenis'      => $r->jenis,
                'tanggal'    => $r->tanggal ? $r->tanggal->toDateString() : '-',
                'nama_mk'    => $r->course_name,
                'matkul'     => $r->course_name,
                'keterangan' => $r->keterangan,
                'bukti_path' => $r->bukti_path,
                'status'     => $r->status,
            ])->values();

        return response()->json(['success' => true, 'data' => $list]);
    }

    public function apiPresensiAjukan(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'tanggal'    => 'required|date',
            'matkul_id'  => 'required',
            'jenis'      => 'required|in:Izin,Sakit,izin,sakit',
            'keterangan' => 'nullable|string|max:1000',
            'bukti'      => 'nullable|file|max:5120',
        ], [
            'tanggal.required'   => 'Tanggal izin/sakit wajib diisi.',
            'matkul_id.required' => 'Mata kuliah wajib dipilih.',
            'jenis.required'     => 'Jenis perizinan wajib dipilih.',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $enrollment = StudentEnrollment::where('student_id', $user->id)
            ->where('id', $request->input('matkul_id'))
            ->first();

        $courseName = $enrollment?->nama_mk ?? (string) $request->input('matkul_id');
        $buktiPath = null;

        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $ext = strtolower($file->getClientOriginalExtension());
            if (!in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'])) {
                return response()->json(['success' => false, 'message' => 'Format file bukti harus PDF, JPG, JPEG, atau PNG.'], 422);
            }
            $buktiPath = $file->store('izin-bukti', 'public');
        }

        $jenis = ucfirst(strtolower($request->input('jenis')));

        $leave = StudentLeaveRequest::create([
            'student_id'    => $user->id,
            'enrollment_id' => $enrollment?->id,
            'course_name'   => $courseName,
            'tanggal'       => $request->input('tanggal'),
            'jenis'         => in_array($jenis, ['Izin', 'Sakit']) ? $jenis : 'Izin',
            'keterangan'    => $request->input('keterangan'),
            'bukti_path'    => $buktiPath,
            'status'        => 'pending',
        ]);

        AuditLogger::log('SUBMIT_LEAVE_REQUEST', 'Presensi', [
            'jenis'   => $leave->jenis,
            'matkul'  => $leave->course_name,
            'tanggal' => $leave->tanggal?->toDateString(),
        ], $leave->id);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan perizinan berhasil dikirim.',
            'data'    => $leave,
        ], 201);
    }

    public function apiPengaturan()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $pref = StudentPreference::firstOrCreate(['student_id' => $user->id]);
        $activeSessions = DB::table('sessions')->where('user_id', $user->id)->count();

        return response()->json([
            'success' => true,
            'data'    => [
                'notif_email'      => (bool) $pref->notif_email,
                'notif_pengumuman' => (bool) $pref->notif_pengumuman,
                'notif_jadwal'     => (bool) $pref->notif_jadwal,
                'tema'             => $pref->tema ?? 'terang',
                'ukuran_teks'      => $pref->ukuran_teks ?? 'sedang',
                'verifikasi_login' => (bool) $pref->verifikasi_login,
                'perangkat_aktif'  => max(1, $activeSessions),
                'sesi_aktif'       => max(1, $activeSessions),
            ],
        ]);
    }

    public function apiPengaturanNotifikasi(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $pref = StudentPreference::firstOrCreate(['student_id' => $user->id]);
        $pref->update([
            'notif_email'      => $request->boolean('notif_email'),
            'notif_pengumuman' => $request->boolean('notif_pengumuman'),
            'notif_jadwal'     => $request->boolean('notif_jadwal'),
        ]);

        AuditLogger::log('UPDATE_MAHASISWA_NOTIF', 'Mahasiswa', [], $user->id);

        return response()->json(['success' => true, 'message' => 'Pengaturan notifikasi diperbarui.', 'data' => $pref]);
    }

    public function apiPengaturanPreferensi(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $pref = StudentPreference::firstOrCreate(['student_id' => $user->id]);
        $pref->update([
            'tema'        => $request->input('tema', 'terang'),
            'ukuran_teks' => $request->input('ukuran_teks', 'sedang'),
        ]);

        AuditLogger::log('UPDATE_MAHASISWA_PREF', 'Mahasiswa', ['tema' => $pref->tema], $user->id);

        return response()->json(['success' => true, 'message' => 'Preferensi tampilan diperbarui.', 'data' => $pref]);
    }

    public function apiPengaturanPassword(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.min'              => 'Password baru minimal 6 karakter.',
            'password.confirmed'        => 'Konfirmasi password tidak cocok.',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        if (!Hash::check($request->input('current_password'), $user->getAuthPassword())) {
            return response()->json(['success' => false, 'message' => 'Password saat ini tidak sesuai.'], 422);
        }

        $user->password_hash = Hash::make($request->input('password'));
        $user->save();

        AuditLogger::log('CHANGE_PASSWORD_MAHASISWA', 'Mahasiswa', ['email' => $user->email], $user->id);

        return response()->json(['success' => true, 'message' => 'Password akun berhasil diperbarui.']);
    }

    public function apiPengaturanSesi(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $sessions = DB::table('sessions')
            ->where('user_id', $user->id)
            ->orderByDesc('last_activity')
            ->get()
            ->map(fn ($s) => [
                'device'      => $s->user_agent ?: 'Browser Web',
                'ip_address'  => $s->ip_address ?: '127.0.0.1',
                'last_active' => Carbon::createFromTimestamp($s->last_activity)->translatedFormat('d M Y H:i'),
            ]);

        if ($sessions->isEmpty()) {
            $sessions = collect([[
                'device'      => $request->userAgent() ?: 'Browser Sesi Ini',
                'ip_address'  => $request->ip() ?: '127.0.0.1',
                'last_active' => 'Aktif sekarang',
            ]]);
        }

        return response()->json(['success' => true, 'data' => $sessions]);
    }

    // =========================================================================
    // HELPER METHODS
    // =========================================================================

    private function buildProfileData(User $user): array
    {
        $student = Student::with(['studyProgram', 'academicYear'])->where('user_id', $user->id)->first();
        $pref = StudentPreference::where('student_id', $user->id)->first();
        $advisor = AcademicAdvisor::with('lecturer')->where('student_id', $user->id)->where('is_active', true)->first();
        $latestStatus = StudentStatus::where('student_id', $user->id)->orderByDesc('id')->first();

        $prodiName = $student?->studyProgram?->name ?? 'Sistem Informasi';
        $npm = $user->npm ?? $student?->nim ?? '-';
        $angkatan = preg_match('/^(2\d)/', (string) $npm, $m) ? '20' . $m[1] : '2022';

        return [
            'id'              => $user->id,
            'name'            => $user->name,
            'nama'            => $user->name,
            'npm'             => $npm,
            'email'           => $user->email,
            'telepon'         => $pref?->phone ?? $student?->phone ?? '-',
            'no_hp'           => $pref?->phone ?? $student?->phone ?? '-',
            'prodi'           => $prodiName,
            'program_studi'   => $prodiName,
            'study_program'   => $prodiName,
            'status'          => $latestStatus?->status ?? 'Aktif',
            'academic_status' => $latestStatus?->status ?? 'Aktif',
            'semester'        => 'Semester 5',
            'angkatan'        => $angkatan,
            'batch_year'      => $angkatan,
            'dosen_wali'      => $advisor?->lecturer?->name ?? 'Siti Rahmawati, S.Kom., M.Cs.',
        ];
    }

    private function getLatestSemesterLabel(int $studentId): string
    {
        return StudentEnrollment::where('student_id', $studentId)
            ->orderBy('id', 'asc')
            ->value('semester_label') ?? 'Ganjil 2026/2027 (Sem 5)';
    }

    private function calculateCumulativeIpk(int $studentId): float
    {
        $graded = StudentEnrollment::where('student_id', $studentId)
            ->whereNotNull('nilai_huruf')
            ->get();

        $bobot = 0;
        $sks = 0;
        foreach ($graded as $g) {
            $bobot += ((int) $g->sks) * ((float) ($g->nilai_angka ?? 0));
            $sks += (int) $g->sks;
        }

        if ($sks > 0) {
            return round($bobot / $sks, 2);
        }

        return 0.0;
    }

    private function buildIpkHistory(int $studentId): array
    {
        $grouped = StudentEnrollment::where('student_id', $studentId)
            ->whereNotNull('nilai_huruf')
            ->get()
            ->groupBy('semester_label');

        if ($grouped->isEmpty()) {
            return [];
        }

        $history = [];
        foreach ($grouped as $label => $rows) {
            $bobot = 0;
            $sks = 0;
            foreach ($rows as $r) {
                $bobot += ((int) $r->sks) * ((float) ($r->nilai_angka ?? 0));
                $sks += (int) $r->sks;
            }
            $ips = $sks > 0 ? round($bobot / $sks, 2) : 0.0;
            $history[] = [
                'label'    => $label,
                'periode'  => $label,
                'semester' => $label,
                'ipk'      => $ips,
            ];
        }

        return array_reverse($history);
    }

    private function getTodayIndo(): string
    {
        $map = [
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
            'Sunday'    => 'Minggu',
        ];
        return $map[now()->format('l')] ?? 'Senin';
    }
}
