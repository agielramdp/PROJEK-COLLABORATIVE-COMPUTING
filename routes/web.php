<?php

use App\Http\Controllers\AcademicCalendarController;
use App\Http\Controllers\AcademicReportController;
use App\Http\Controllers\AcademicSettingController;
use App\Http\Controllers\AcademicStructureController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BendaharaDashboardController;
use App\Http\Controllers\ClassAssignmentController;
use App\Http\Controllers\CurriculumCourseController;
use App\Http\Controllers\DosenPengajarDashboardController;
use App\Http\Controllers\DosenWaliDashboardController;
use App\Http\Controllers\ExamScheduleController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\GradeLockController;
use App\Http\Controllers\KrsKhsController;
use App\Http\Controllers\KrsPeriodController;
use App\Http\Controllers\LecturerAssignmentController;
use App\Http\Controllers\MahasiswaDashboardController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StudentStatusController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SI-AKAD
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. PUBLIC & AUTHENTICATION
// ==========================================
Route::get('/', function () {
    return view('login', [
        'googleConfigured' => !empty(config('services.google.client_id')),
    ]);
})->name('home');

Route::get('/login', function () {
    return view('login', [
        'googleConfigured' => !empty(config('services.google.client_id')),
    ]);
})->name('login');

// Google OAuth 2.0 Web Flow
Route::get('/auth/google/redirect', [AuthController::class, 'googleRedirect'])->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'googleCallback'])->name('google.callback');

// Logout GET route
Route::get('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// ==========================================
// 2. ADMIN PORTAL (/admin/...)
// ==========================================
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Manajemen Pengguna
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/manajemen-pengguna', [AdminUserController::class, 'index'])->name('users.alias');

    // Master Data Akademik
    Route::get('/master-data', [AdminDashboardController::class, 'masterData'])->name('master-data');

    // Jadwal Kuliah & Ujian
    Route::get('/jadwal', [AdminDashboardController::class, 'schedules'])->name('schedules.index');

    // Penugasan Dosen
    Route::get('/penugasan-dosen', [AdminDashboardController::class, 'lecturerAssignments'])->name('lecturer-assignments.index');

    // KRS & KHS
    Route::get('/krs-khs', [AdminDashboardController::class, 'krsKhs'])->name('krs-khs.index');

    // Pengumuman
    Route::get('/pengumuman', [AdminDashboardController::class, 'announcements'])->name('announcements.index');

    // Audit Log
    Route::get('/audit-log', [AdminDashboardController::class, 'auditLogs'])->name('audit-logs.index');

    // Pengaturan
    Route::get('/pengaturan', [AdminDashboardController::class, 'settings'])->name('settings.index');
});

// Admin Route Aliases / Backward Compatibility
Route::get('/admin', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    return redirect()->route('admin.dashboard');
});
Route::get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    $role = Auth::user()->role;
    return match ($role) {
        'Mahasiswa'      => redirect()->route('mahasiswa.dashboard'),
        'Dosen Pengajar' => redirect()->route('dosen-pengajar.dashboard'),
        'Dosen Wali'     => redirect()->route('dosen-wali.dashboard'),
        'Bendahara'      => redirect()->route('bendahara.dashboard'),
        default          => redirect()->route('admin.dashboard'),
    };
})->name('dashboard');

// ==========================================
// 3. MAHASISWA PORTAL (/mahasiswa/...)
// ==========================================
Route::prefix('mahasiswa')->name('mahasiswa.')->middleware('auth')->group(function () {
    // Mahasiswa Dashboard
    Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');
    // Mahasiswa KRS
    Route::get('/krs', [MahasiswaDashboardController::class, 'krs'])->name('krs');
    // Mahasiswa Jadwal Kuliah
    Route::get('/jadwal-kuliah', [MahasiswaDashboardController::class, 'jadwalKuliah'])->name('jadwal-kuliah');
    // Mahasiswa Nilai
    Route::get('/nilai', [MahasiswaDashboardController::class, 'nilai'])->name('nilai');
    // Mahasiswa KHS
    Route::get('/khs', [MahasiswaDashboardController::class, 'khs'])->name('khs');
    // Mahasiswa Data Akademik
    Route::get('/data-akademik', [MahasiswaDashboardController::class, 'dataAkademik'])->name('data-akademik');
    // Mahasiswa Keuangan
    Route::get('/keuangan', [MahasiswaDashboardController::class, 'keuangan'])->name('keuangan');
    // Mahasiswa Presensi & Perizinan
    Route::get('/presensi', [MahasiswaDashboardController::class, 'presensi'])->name('presensi');
    // Mahasiswa Pengaturan
    Route::get('/pengaturan', [MahasiswaDashboardController::class, 'pengaturan'])->name('pengaturan');
});

// Mahasiswa Route Aliases / Backward Compatibility
Route::get('/dashboard-mahasiswa', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    return redirect()->route('mahasiswa.dashboard');
})->name('dashboard.mahasiswa');

// ==========================================
// 4. DOSEN WALI PORTAL (/dosen-wali/...)
// ==========================================
Route::prefix('dosen-wali')->name('dosen-wali.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DosenWaliDashboardController::class, 'index'])->name('dashboard');
    Route::get('/mahasiswa-bimbingan', [DosenWaliDashboardController::class, 'mahasiswaBimbingan'])->name('mahasiswa-bimbingan');
    Route::get('/krs-mahasiswa', [DosenWaliDashboardController::class, 'krsMahasiswa'])->name('krs-mahasiswa');
    Route::get('/nilai-mahasiswa', [DosenWaliDashboardController::class, 'nilaiMahasiswa'])->name('nilai-mahasiswa');
    Route::get('/laporan', [DosenWaliDashboardController::class, 'laporan'])->name('laporan');
    Route::get('/pengaturan', [DosenWaliDashboardController::class, 'pengaturan'])->name('pengaturan');
});

Route::get('/dosen-wali', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    return redirect()->route('dosen-wali.dashboard');
});

// ==========================================
// 5. DOSEN PENGAJAR PORTAL (/dosen-pengajar/...)
// ==========================================
Route::prefix('dosen-pengajar')->name('dosen-pengajar.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DosenPengajarDashboardController::class, 'index'])->name('dashboard');
    Route::get('/jadwal-ketersediaan', [DosenPengajarDashboardController::class, 'jadwalKetersediaan'])->name('jadwal');
    Route::get('/mata-kuliah', [DosenPengajarDashboardController::class, 'mataKuliah'])->name('mata-kuliah');
    Route::get('/materi-tugas', [DosenPengajarDashboardController::class, 'materiTugas'])->name('materi-tugas');
    Route::get('/presensi', [DosenPengajarDashboardController::class, 'presensi'])->name('presensi');
    Route::get('/ujian', [DosenPengajarDashboardController::class, 'ujian'])->name('ujian');
    Route::get('/penilaian', [DosenPengajarDashboardController::class, 'penilaian'])->name('penilaian');
    Route::get('/profil', [DosenPengajarDashboardController::class, 'profil'])->name('profil');

    // Legacy route aliases for backward compatibility
    Route::get('/krs', [DosenPengajarDashboardController::class, 'krs'])->name('krs');
    Route::get('/jadwal-kuliah', [DosenPengajarDashboardController::class, 'jadwalKuliah'])->name('jadwal-kuliah');
    Route::get('/nilai', [DosenPengajarDashboardController::class, 'nilai'])->name('nilai');
    Route::get('/khs', [DosenPengajarDashboardController::class, 'khs'])->name('khs');
    Route::get('/data-akademik', [DosenPengajarDashboardController::class, 'dataAkademik'])->name('data-akademik');
});

Route::get('/dosen-pengajar', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    return redirect()->route('dosen-pengajar.dashboard');
});

// ==========================================
// 6. BENDAHARA PORTAL (/bendahara/...)
// ==========================================
Route::prefix('bendahara')->name('bendahara.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [BendaharaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/biaya-tarif', [BendaharaDashboardController::class, 'biayaTarif'])->name('biaya-tarif');
    Route::get('/tagihan', [BendaharaDashboardController::class, 'tagihan'])->name('tagihan');
    Route::get('/cicilan', [BendaharaDashboardController::class, 'cicilan'])->name('cicilan');
    Route::get('/jadwal-agenda', [BendaharaDashboardController::class, 'jadwalAgenda'])->name('jadwal-agenda');
    Route::get('/konfirmasi-pembayaran', [BendaharaDashboardController::class, 'konfirmasiPembayaran'])->name('konfirmasi-pembayaran');
    Route::get('/potongan-beasiswa', [BendaharaDashboardController::class, 'potonganBeasiswa'])->name('potongan-beasiswa');
    Route::get('/kunci-krs', [BendaharaDashboardController::class, 'kunciKrs'])->name('kunci-krs');
    Route::get('/laporan', [BendaharaDashboardController::class, 'laporan'])->name('laporan');
    Route::get('/pengaturan', [BendaharaDashboardController::class, 'pengaturan'])->name('pengaturan');
});

Route::get('/bendahara', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    return redirect()->route('bendahara.dashboard');
});

// ==========================================
// 7. API ENDPOINTS (/api/...)
// ==========================================
Route::prefix('api')->group(function () {
    // Auth API
    Route::post('/login', [AuthController::class, 'login'])->name('api.login');
    Route::post('/login-status', [AuthController::class, 'checkLoginStatus'])->name('api.login.status');
    Route::post('/reset-attempts', [AuthController::class, 'resetAttempts'])->name('api.reset.attempts');
    Route::post('/auth/google', [AuthController::class, 'googleLogin'])->name('api.google.login');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('api.forgot.password');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('api.verify.otp');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('api.reset.password');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    // Admin API
    Route::prefix('admin')->name('api.admin.')->group(function () {
        // Admin Dashboard Stats
        Route::get('/dashboard/stats', [AdminDashboardController::class, 'apiStats'])->name('dashboard.stats');

        // User Management CRUD (Item 1)
        Route::get('/users', [AdminUserController::class, 'apiIndex'])->name('users.index');
        Route::post('/users', [AdminUserController::class, 'apiStore'])->name('users.store');
        Route::get('/users/export', [AdminUserController::class, 'apiExport'])->name('users.export'); // Item 7
        Route::post('/users/import', [AdminUserController::class, 'apiImport'])->name('users.import'); // Item 7
        Route::get('/users/{id}', [AdminUserController::class, 'apiShow'])->name('users.show');
        Route::put('/users/{id}', [AdminUserController::class, 'apiUpdate'])->name('users.update');
        Route::delete('/users/{id}', [AdminUserController::class, 'apiDestroy'])->name('users.destroy');
        Route::post('/users/{id}/reset-password', [AdminUserController::class, 'apiResetPasswordManual'])->name('users.reset-password'); // Item 10
        Route::post('/users/{id}/assign-role', [RolePermissionController::class, 'assignUserRole'])->name('users.assign-role'); // Item 2

        // 2. Roles & Permissions (Item 2)
        Route::get('/roles', [RolePermissionController::class, 'indexRoles'])->name('roles.index');
        Route::post('/roles', [RolePermissionController::class, 'storeRole'])->name('roles.store');
        Route::get('/roles/{id}', [RolePermissionController::class, 'showRole'])->name('roles.show');
        Route::put('/roles/{id}', [RolePermissionController::class, 'updateRole'])->name('roles.update');
        Route::delete('/roles/{id}', [RolePermissionController::class, 'destroyRole'])->name('roles.destroy');
        Route::get('/permissions', [RolePermissionController::class, 'indexPermissions'])->name('permissions.index');
        Route::post('/roles/{id}/permissions', [RolePermissionController::class, 'syncPermissions'])->name('roles.permissions.sync');

        // 3. Fakultas, Jenjang Pendidikan & Program Studi (Item 3)
        Route::get('/faculties', [AcademicStructureController::class, 'indexFaculties'])->name('faculties.index');
        Route::post('/faculties', [AcademicStructureController::class, 'storeFaculty'])->name('faculties.store');
        Route::get('/faculties/{id}', [AcademicStructureController::class, 'showFaculty'])->name('faculties.show');
        Route::put('/faculties/{id}', [AcademicStructureController::class, 'updateFaculty'])->name('faculties.update');
        Route::delete('/faculties/{id}', [AcademicStructureController::class, 'destroyFaculty'])->name('faculties.destroy');

        Route::get('/education-levels', [AcademicStructureController::class, 'indexEducationLevels'])->name('education-levels.index');
        Route::post('/education-levels', [AcademicStructureController::class, 'storeEducationLevel'])->name('education-levels.store');
        Route::get('/education-levels/{id}', [AcademicStructureController::class, 'showEducationLevel'])->name('education-levels.show');
        Route::put('/education-levels/{id}', [AcademicStructureController::class, 'updateEducationLevel'])->name('education-levels.update');
        Route::delete('/education-levels/{id}', [AcademicStructureController::class, 'destroyEducationLevel'])->name('education-levels.destroy');

        Route::get('/study-programs', [AcademicStructureController::class, 'indexStudyPrograms'])->name('study-programs.index');
        Route::post('/study-programs', [AcademicStructureController::class, 'storeStudyProgram'])->name('study-programs.store');
        Route::get('/study-programs/{id}', [AcademicStructureController::class, 'showStudyProgram'])->name('study-programs.show');
        Route::put('/study-programs/{id}', [AcademicStructureController::class, 'updateStudyProgram'])->name('study-programs.update');
        Route::delete('/study-programs/{id}', [AcademicStructureController::class, 'destroyStudyProgram'])->name('study-programs.destroy');

        // 4. Tahun Akademik & Semester Aktif (Item 4)
        Route::get('/academic-years', [AcademicYearController::class, 'index'])->name('academic-years.index');
        Route::get('/academic-years/active', [AcademicYearController::class, 'getActive'])->name('academic-years.active');
        Route::post('/academic-years', [AcademicYearController::class, 'store'])->name('academic-years.store');
        Route::get('/academic-years/{id}', [AcademicYearController::class, 'show'])->name('academic-years.show');
        Route::put('/academic-years/{id}', [AcademicYearController::class, 'update'])->name('academic-years.update');
        Route::delete('/academic-years/{id}', [AcademicYearController::class, 'destroy'])->name('academic-years.destroy');
        Route::post('/academic-years/{id}/set-active', [AcademicYearController::class, 'setActive'])->name('academic-years.set-active');

        // 5. Gedung, Lantai & Ruangan (Item 5)
        Route::get('/buildings', [FacilityController::class, 'indexBuildings'])->name('buildings.index');
        Route::post('/buildings', [FacilityController::class, 'storeBuilding'])->name('buildings.store');
        Route::get('/buildings/{id}', [FacilityController::class, 'showBuilding'])->name('buildings.show');
        Route::put('/buildings/{id}', [FacilityController::class, 'updateBuilding'])->name('buildings.update');
        Route::delete('/buildings/{id}', [FacilityController::class, 'destroyBuilding'])->name('buildings.destroy');

        Route::get('/rooms', [FacilityController::class, 'indexRooms'])->name('rooms.index');
        Route::post('/rooms', [FacilityController::class, 'storeRoom'])->name('rooms.store');
        Route::get('/rooms/{id}', [FacilityController::class, 'showRoom'])->name('rooms.show');
        Route::put('/rooms/{id}', [FacilityController::class, 'updateRoom'])->name('rooms.update');
        Route::delete('/rooms/{id}', [FacilityController::class, 'destroyRoom'])->name('rooms.destroy');

        // 6. Pengaturan Periode KRS (Item 6)
        Route::get('/krs-periods', [KrsPeriodController::class, 'index'])->name('krs-periods.index');
        Route::get('/krs-periods/status', [KrsPeriodController::class, 'checkStatus'])->name('krs-periods.status');
        Route::post('/krs-periods', [KrsPeriodController::class, 'store'])->name('krs-periods.store');
        Route::get('/krs-periods/{id}', [KrsPeriodController::class, 'show'])->name('krs-periods.show');
        Route::put('/krs-periods/{id}', [KrsPeriodController::class, 'update'])->name('krs-periods.update');
        Route::delete('/krs-periods/{id}', [KrsPeriodController::class, 'destroy'])->name('krs-periods.destroy');
        Route::post('/krs-periods/{id}/toggle', [KrsPeriodController::class, 'toggle'])->name('krs-periods.toggle');

        // 8. Laporan Akademik (Item 8)
        Route::get('/reports/types', [AcademicReportController::class, 'getTypes'])->name('reports.types');
        Route::get('/reports/download', [AcademicReportController::class, 'download'])->name('reports.download');

        // 9. Validasi & Upload File (Item 9)
        Route::get('/upload-rules', [FileUploadController::class, 'getRules'])->name('upload.rules');
        Route::post('/upload-file', [FileUploadController::class, 'upload'])->name('upload.file');

        // 11. Audit Log Aktivitas Admin (Item 11)
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/audit-logs/modules', [AuditLogController::class, 'getModules'])->name('audit-logs.modules');
        Route::post('/audit-logs', [AuditLogController::class, 'store'])->name('audit-logs.store');

        // 12 & 23. Kunci Nilai & Batas Waktu Input Nilai Dosen (Item 12 & 23)
        Route::get('/grades/locks', [GradeLockController::class, 'indexLocks'])->name('grades.locks.index');
        Route::post('/grades/locks/{classId}/unlock', [GradeLockController::class, 'unlockGrade'])->name('grades.locks.unlock');
        Route::post('/grades/locks/{classId}/lock', [GradeLockController::class, 'lockGrade'])->name('grades.locks.lock');
        Route::get('/grade-deadlines', [GradeLockController::class, 'indexDeadlines'])->name('grade-deadlines.index');
        Route::post('/grade-deadlines', [GradeLockController::class, 'storeDeadline'])->name('grade-deadlines.store');
        Route::put('/grade-deadlines/{id}', [GradeLockController::class, 'updateDeadline'])->name('grade-deadlines.update');
        Route::delete('/grade-deadlines/{id}', [GradeLockController::class, 'destroyDeadline'])->name('grade-deadlines.destroy');
        Route::get('/grade-deadlines/check-status', [GradeLockController::class, 'checkGradeInputStatus'])->name('grade-deadlines.check');

        // 13 & 14. Kurikulum, Mata Kuliah & Prasyarat (Item 13 & 14)
        Route::get('/curriculums', [CurriculumCourseController::class, 'indexCurriculums'])->name('curriculums.index');
        Route::post('/curriculums', [CurriculumCourseController::class, 'storeCurriculum'])->name('curriculums.store');
        Route::get('/curriculums/{id}', [CurriculumCourseController::class, 'showCurriculum'])->name('curriculums.show');
        Route::put('/curriculums/{id}', [CurriculumCourseController::class, 'updateCurriculum'])->name('curriculums.update');
        Route::delete('/curriculums/{id}', [CurriculumCourseController::class, 'destroyCurriculum'])->name('curriculums.destroy');

        Route::get('/courses', [CurriculumCourseController::class, 'indexCourses'])->name('courses.index');
        Route::post('/courses', [CurriculumCourseController::class, 'storeCourse'])->name('courses.store');
        Route::get('/courses/{id}', [CurriculumCourseController::class, 'showCourse'])->name('courses.show');
        Route::put('/courses/{id}', [CurriculumCourseController::class, 'updateCourse'])->name('courses.update');
        Route::delete('/courses/{id}', [CurriculumCourseController::class, 'destroyCourse'])->name('courses.destroy');
        Route::get('/courses/{courseId}/prerequisites', [CurriculumCourseController::class, 'getPrerequisites'])->name('courses.prerequisites.index');
        Route::post('/courses/{courseId}/prerequisites', [CurriculumCourseController::class, 'addPrerequisite'])->name('courses.prerequisites.store');
        Route::delete('/courses/{courseId}/prerequisites/{prerequisiteId}', [CurriculumCourseController::class, 'removePrerequisite'])->name('courses.prerequisites.destroy');
        Route::post('/courses/check-prerequisites', [CurriculumCourseController::class, 'checkPrerequisites'])->name('courses.check-prerequisites');

        // 15 & 16. Kelas Kuliah, Dosen Pengampu & Dosen Pembimbing Akademik (Item 15 & 16)
        Route::get('/course-classes', [ClassAssignmentController::class, 'indexCourseClasses'])->name('course-classes.index');
        Route::post('/course-classes', [ClassAssignmentController::class, 'storeCourseClass'])->name('course-classes.store');
        Route::get('/course-classes/{id}', [ClassAssignmentController::class, 'showCourseClass'])->name('course-classes.show');
        Route::put('/course-classes/{id}', [ClassAssignmentController::class, 'updateCourseClass'])->name('course-classes.update');
        Route::delete('/course-classes/{id}', [ClassAssignmentController::class, 'destroyCourseClass'])->name('course-classes.destroy');
        Route::get('/course-classes/{classId}/lecturers', [ClassAssignmentController::class, 'getCourseClassLecturers'])->name('course-classes.lecturers.index');
        Route::post('/course-classes/{classId}/lecturers', [ClassAssignmentController::class, 'assignClassLecturer'])->name('course-classes.lecturers.assign');
        Route::delete('/course-classes/{classId}/lecturers/{lecturerId}', [ClassAssignmentController::class, 'removeClassLecturer'])->name('course-classes.lecturers.remove');

        Route::get('/academic-advisors', [ClassAssignmentController::class, 'indexAdvisors'])->name('academic-advisors.index');
        Route::post('/academic-advisors/assign', [ClassAssignmentController::class, 'assignAdvisor'])->name('academic-advisors.assign');
        Route::delete('/academic-advisors/{id}', [ClassAssignmentController::class, 'removeAdvisor'])->name('academic-advisors.remove');

        // 17 & 18. Jadwal Perkuliahan & Cek Bentrok (Item 17 & 18)
        Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
        Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
        Route::get('/schedules/{id}', [ScheduleController::class, 'show'])->name('schedules.show');
        Route::put('/schedules/{id}', [ScheduleController::class, 'update'])->name('schedules.update');
        Route::delete('/schedules/{id}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
        Route::post('/schedules/check-conflict', [ScheduleController::class, 'checkConflict'])->name('schedules.check-conflict');

        // 19. Status Kemahasiswaan (Item 19)
        Route::get('/students/status', [StudentStatusController::class, 'index'])->name('students.status.index');
        Route::post('/students/{id}/status', [StudentStatusController::class, 'changeStatus'])->name('students.status.change');
        Route::get('/students/{id}/status-history', [StudentStatusController::class, 'getHistory'])->name('students.status.history');

        // 20 & 21. Jadwal Ujian UTS/UAS & Pengawas Ujian (Item 20 & 21)
        Route::get('/exam-schedules', [ExamScheduleController::class, 'index'])->name('exam-schedules.index');
        Route::post('/exam-schedules', [ExamScheduleController::class, 'store'])->name('exam-schedules.store');
        Route::get('/exam-schedules/{id}', [ExamScheduleController::class, 'show'])->name('exam-schedules.show');
        Route::put('/exam-schedules/{id}', [ExamScheduleController::class, 'update'])->name('exam-schedules.update');
        Route::delete('/exam-schedules/{id}', [ExamScheduleController::class, 'destroy'])->name('exam-schedules.destroy');
        Route::get('/exam-schedules/{id}/invigilators', [ExamScheduleController::class, 'getInvigilators'])->name('exam-schedules.invigilators.index');
        Route::post('/exam-schedules/{id}/invigilators', [ExamScheduleController::class, 'assignInvigilator'])->name('exam-schedules.invigilators.assign');
        Route::delete('/exam-schedules/{id}/invigilators/{invigilatorId}', [ExamScheduleController::class, 'removeInvigilator'])->name('exam-schedules.invigilators.remove');

        // 22. Parameter Global Akademik (Item 22)
        Route::get('/settings', [AcademicSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AcademicSettingController::class, 'update'])->name('settings.update');
        Route::get('/settings/{key}', [AcademicSettingController::class, 'show'])->name('settings.show');

        // 24. Tanggal Penting Kalender Akademik (Item 24)
        Route::get('/academic-calendar', [AcademicCalendarController::class, 'index'])->name('academic-calendar.index');
        Route::post('/academic-calendar', [AcademicCalendarController::class, 'store'])->name('academic-calendar.store');
        Route::get('/academic-calendar/{id}', [AcademicCalendarController::class, 'show'])->name('academic-calendar.show');
        Route::put('/academic-calendar/{id}', [AcademicCalendarController::class, 'update'])->name('academic-calendar.update');
        Route::delete('/academic-calendar/{id}', [AcademicCalendarController::class, 'destroy'])->name('academic-calendar.destroy');

        // 25. Pengumuman Dashboard (Item 25)
        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::get('/announcements/{id}', [AnnouncementController::class, 'show'])->name('announcements.show');
        Route::put('/announcements/{id}', [AnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

        // 26. KRS & KHS Management
        Route::get('/krs-khs', [KrsKhsController::class, 'index'])->name('krs-khs.index');
        Route::post('/krs-khs', [KrsKhsController::class, 'store'])->name('krs-khs.store');
        Route::get('/krs-khs/{id}', [KrsKhsController::class, 'show'])->name('krs-khs.show');
        Route::put('/krs-khs/{id}', [KrsKhsController::class, 'update'])->name('krs-khs.update');
        Route::delete('/krs-khs/{id}', [KrsKhsController::class, 'destroy'])->name('krs-khs.destroy');

        // 27. Penugasan Dosen Management
        Route::get('/lecturer-assignments', [LecturerAssignmentController::class, 'index'])->name('lecturer-assignments.index');
        Route::post('/lecturer-assignments', [LecturerAssignmentController::class, 'store'])->name('lecturer-assignments.store');
        Route::get('/lecturer-assignments/{id}', [LecturerAssignmentController::class, 'show'])->name('lecturer-assignments.show');
        Route::put('/lecturer-assignments/{id}', [LecturerAssignmentController::class, 'update'])->name('lecturer-assignments.update');
        Route::delete('/lecturer-assignments/{id}', [LecturerAssignmentController::class, 'destroy'])->name('lecturer-assignments.destroy');
    });

    // Mahasiswa API
    Route::prefix('mahasiswa')->name('api.mahasiswa.')->middleware('auth')->group(function () {
        Route::get('/profile', [MahasiswaDashboardController::class, 'apiProfile'])->name('profile');
        Route::put('/profile', [MahasiswaDashboardController::class, 'apiUpdateProfile'])->name('profile.update');
        Route::get('/dashboard', [MahasiswaDashboardController::class, 'apiDashboard'])->name('dashboard');
        Route::get('/semesters', [MahasiswaDashboardController::class, 'apiSemesters'])->name('semesters');
        Route::get('/krs/periodes', [MahasiswaDashboardController::class, 'apiKrsPeriodes'])->name('krs.periodes');
        Route::get('/krs', [MahasiswaDashboardController::class, 'apiKrs'])->name('krs');
        Route::get('/schedules', [MahasiswaDashboardController::class, 'apiSchedules'])->name('schedules');
        Route::get('/grades', [MahasiswaDashboardController::class, 'apiGrades'])->name('grades');
        Route::get('/ipk', [MahasiswaDashboardController::class, 'apiIpk'])->name('ipk');
        Route::get('/grades/history', [MahasiswaDashboardController::class, 'apiGradesHistory'])->name('grades.history');
        Route::get('/khs', [MahasiswaDashboardController::class, 'apiKhs'])->name('khs');
        Route::get('/khs/pdf', [MahasiswaDashboardController::class, 'apiKhsPdf'])->name('khs.pdf');
        Route::get('/academic-data', [MahasiswaDashboardController::class, 'apiAcademicData'])->name('academic-data');
        Route::get('/keuangan/tagihan', [MahasiswaDashboardController::class, 'apiKeuanganTagihan'])->name('keuangan.tagihan');
        Route::get('/keuangan/riwayat', [MahasiswaDashboardController::class, 'apiKeuanganRiwayat'])->name('keuangan.riwayat');
        Route::post('/keuangan/bayar', [MahasiswaDashboardController::class, 'apiKeuanganBayar'])->name('keuangan.bayar');
        Route::get('/presensi/rekap', [MahasiswaDashboardController::class, 'apiPresensiRekap'])->name('presensi.rekap');
        Route::get('/presensi/jadwal-hari-ini', [MahasiswaDashboardController::class, 'apiPresensiJadwalHariIni'])->name('presensi.jadwal-hari-ini');
        Route::get('/presensi/riwayat', [MahasiswaDashboardController::class, 'apiPresensiRiwayat'])->name('presensi.riwayat');
        Route::post('/presensi/ajukan', [MahasiswaDashboardController::class, 'apiPresensiAjukan'])->name('presensi.ajukan');
        Route::get('/pengaturan', [MahasiswaDashboardController::class, 'apiPengaturan'])->name('pengaturan');
        Route::put('/pengaturan/notifikasi', [MahasiswaDashboardController::class, 'apiPengaturanNotifikasi'])->name('pengaturan.notifikasi');
        Route::put('/pengaturan/preferensi', [MahasiswaDashboardController::class, 'apiPengaturanPreferensi'])->name('pengaturan.preferensi');
        Route::put('/pengaturan/password', [MahasiswaDashboardController::class, 'apiPengaturanPassword'])->name('pengaturan.password');
        Route::get('/pengaturan/sesi', [MahasiswaDashboardController::class, 'apiPengaturanSesi'])->name('pengaturan.sesi');
    });

    // Dosen Wali API
    Route::prefix('dosen-wali')->name('api.dosen-wali.')->middleware('auth')->group(function () {
        Route::get('/profile', [DosenWaliDashboardController::class, 'apiProfile'])->name('profile');
        Route::get('/dashboard', [DosenWaliDashboardController::class, 'apiDashboard'])->name('dashboard');

        // Mahasiswa Bimbingan
        Route::get('/mahasiswa-bimbingan', [DosenWaliDashboardController::class, 'apiMahasiswaBimbingan'])->name('mahasiswa-bimbingan.index');
        Route::get('/mahasiswa-bimbingan/export', [DosenWaliDashboardController::class, 'apiMahasiswaBimbinganExport'])->name('mahasiswa-bimbingan.export');
        Route::get('/mahasiswa-bimbingan/{studentId}', [DosenWaliDashboardController::class, 'apiMahasiswaBimbinganDetail'])->name('mahasiswa-bimbingan.show');

        // KRS Mahasiswa
        Route::get('/krs-mahasiswa', [DosenWaliDashboardController::class, 'apiKrsMahasiswa'])->name('krs-mahasiswa.index');
        Route::post('/krs-mahasiswa/approve-bulk', [DosenWaliDashboardController::class, 'apiKrsApproveBulk'])->name('krs-mahasiswa.approve-bulk');
        Route::get('/krs-mahasiswa/{studentId}', [DosenWaliDashboardController::class, 'apiKrsMahasiswaDetail'])->name('krs-mahasiswa.show');
        Route::post('/krs-mahasiswa/{krsId}/approve', [DosenWaliDashboardController::class, 'apiKrsApprove'])->name('krs-mahasiswa.approve');
        Route::post('/krs-mahasiswa/{krsId}/reject', [DosenWaliDashboardController::class, 'apiKrsReject'])->name('krs-mahasiswa.reject');

        // Nilai Mahasiswa
        Route::get('/nilai-mahasiswa', [DosenWaliDashboardController::class, 'apiNilaiMahasiswa'])->name('nilai-mahasiswa.index');
        Route::get('/nilai-mahasiswa/export', [DosenWaliDashboardController::class, 'apiNilaiMahasiswaExport'])->name('nilai-mahasiswa.export');
        Route::get('/nilai-mahasiswa/{studentId}', [DosenWaliDashboardController::class, 'apiNilaiMahasiswaDetail'])->name('nilai-mahasiswa.show');

        // Laporan Perkembangan Akademik
        Route::get('/laporan', [DosenWaliDashboardController::class, 'apiLaporan'])->name('laporan.index');
        Route::post('/laporan', [DosenWaliDashboardController::class, 'apiLaporanStore'])->name('laporan.store');
        Route::get('/laporan/{id}', [DosenWaliDashboardController::class, 'apiLaporanShow'])->name('laporan.show');
        Route::put('/laporan/{id}', [DosenWaliDashboardController::class, 'apiLaporanUpdate'])->name('laporan.update');
        Route::delete('/laporan/{id}', [DosenWaliDashboardController::class, 'apiLaporanDestroy'])->name('laporan.destroy');
        Route::get('/laporan/{id}/download', [DosenWaliDashboardController::class, 'apiLaporanDownload'])->name('laporan.download');

        // Pengaturan Dosen Wali
        Route::get('/pengaturan', [DosenWaliDashboardController::class, 'apiPengaturan'])->name('pengaturan.index');
        Route::post('/pengaturan', [DosenWaliDashboardController::class, 'apiPengaturanUpdate'])->name('pengaturan.update');
        Route::post('/pengaturan/password', [DosenWaliDashboardController::class, 'apiPengaturanPassword'])->name('pengaturan.password');
    });

    // Dosen Pengajar API
    Route::prefix('dosen-pengajar')->name('api.dosen-pengajar.')->middleware('auth')->group(function () {
        Route::get('/bootstrap', [DosenPengajarDashboardController::class, 'apiBootstrap'])->name('bootstrap');
        Route::post('/sync', [DosenPengajarDashboardController::class, 'apiSyncState'])->name('sync');
        Route::post('/reset', [DosenPengajarDashboardController::class, 'apiResetState'])->name('reset');
        Route::get('/export/{type}', [DosenPengajarDashboardController::class, 'apiExport'])->name('export');
    });

    // Bendahara API
    Route::prefix('bendahara')->name('api.bendahara.')->middleware('auth')->group(function () {
        Route::get('/bootstrap', [BendaharaDashboardController::class, 'apiBootstrap'])->name('bootstrap');
        Route::post('/sync', [BendaharaDashboardController::class, 'apiSyncState'])->name('sync');
        Route::post('/reset', [BendaharaDashboardController::class, 'apiResetState'])->name('reset');
        Route::get('/export/{type}', [BendaharaDashboardController::class, 'apiExport'])->name('export');
    });

    // Public / Shared Feeds for User Dashboards (Mahasiswa, Dosen, etc.)
    Route::get('/announcements/feed', [AnnouncementController::class, 'feed'])->name('api.announcements.feed'); // Item 25
    Route::get('/academic-calendar', [AcademicCalendarController::class, 'feed'])->name('api.academic-calendar'); // Item 24
    Route::get('/krs/status', [KrsPeriodController::class, 'checkStatus'])->name('api.krs.status'); // Item 6
});
