<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicReportVerificationController;
use App\Http\Controllers\ReportCardPdfController;
use App\Http\Controllers\Web\AcademicYearWebController;
use App\Http\Controllers\Web\ClassWebController;
use App\Http\Controllers\Web\ReportCardWebController;
use App\Http\Controllers\Web\ProfileWebController;
use App\Http\Controllers\Web\SchoolWebController;
use App\Http\Controllers\Web\ScoreWebController;
use App\Http\Controllers\Web\StudentWebController;
use App\Http\Controllers\Web\SubjectWebController;
use App\Http\Controllers\Web\TeacherWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'student'
            ? redirect()->route('student.portal')
            : redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('/verify', [PublicReportVerificationController::class, 'index'])->name('report-cards.verify.index');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1')->name('login.attempt');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
Route::get('/sso/login', [\App\Http\Controllers\Auth\SsoController::class, 'login'])->name('sso.login');
Route::get('/sso/callback.php', [\App\Http\Controllers\Auth\SsoController::class, 'login'])->name('sso.callback.php');
Route::get('/sso/callback', [\App\Http\Controllers\Auth\SsoController::class, 'login'])->name('sso.callback');

// Pengaturan Profil & Ganti Password (Semua Peran)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileWebController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileWebController::class, 'update'])->name('profile.update');
    Route::post('/impersonate/leave', [\App\Http\Controllers\Web\ImpersonationController::class, 'leave'])->name('impersonate.leave');
});

Route::middleware(['auth', 'role:super_admin,school_admin,teacher'])->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Super Admin: Kelola Lembaga (Schools) & Operasional Platform
    Route::middleware(['role:super_admin'])->group(function () {
        Route::post('/switch-school', [SchoolWebController::class, 'switchContext'])->name('schools.switch-context');
        Route::post('/announcements', [SchoolWebController::class, 'updateAnnouncement'])->name('announcements.update');

        Route::prefix('schools')->name('schools.')->group(function () {
            Route::get('/', [SchoolWebController::class, 'index'])->name('index');
            Route::get('/export', [SchoolWebController::class, 'export'])->name('export');
            Route::post('/', [SchoolWebController::class, 'store'])->name('store');
            Route::get('/{id}', [SchoolWebController::class, 'show'])->name('show');
            Route::put('/{id}', [SchoolWebController::class, 'update'])->name('update');
            Route::delete('/{id}', [SchoolWebController::class, 'destroy'])->name('destroy');

            // Impersonation & Admin Management
            Route::post('/{school}/impersonate', [\App\Http\Controllers\Web\ImpersonationController::class, 'impersonate'])->name('impersonate');
            Route::post('/{school}/admins', [SchoolWebController::class, 'addAdmin'])->name('admins.store');
            Route::post('/{school}/admins/{user}/reset-password', [SchoolWebController::class, 'resetAdminPassword'])->name('admins.reset-password');
        });
    });

    // Profil & Kop Lembaga (School Admin & Super Admin)
    Route::middleware(['role:super_admin,school_admin'])->prefix('school')->name('school.')->group(function () {
        Route::get('/profile', [SchoolWebController::class, 'profile'])->name('profile');
        Route::put('/profile', [SchoolWebController::class, 'updateProfile'])->name('profile.update');
    });

    // Tahun Pelajaran & Periode
    Route::prefix('academic-years')->name('academic-years.')->middleware(['role:super_admin,school_admin'])->group(function () {
        Route::get('/', [AcademicYearWebController::class, 'index'])->name('index');
        Route::post('/', [AcademicYearWebController::class, 'store'])->name('store');
        Route::put('/{id}', [AcademicYearWebController::class, 'update'])->name('update');
        Route::post('/{id}/activate', [AcademicYearWebController::class, 'activate'])->name('activate');
        Route::delete('/{id}', [AcademicYearWebController::class, 'destroy'])->name('destroy');
    });

    // Data Guru & Staf
    Route::prefix('teachers')->name('teachers.')->middleware(['role:super_admin,school_admin'])->group(function () {
        Route::get('/', [TeacherWebController::class, 'index'])->name('index');
        Route::get('/template', [TeacherWebController::class, 'downloadTemplate'])->name('template');
        Route::post('/import', [TeacherWebController::class, 'import'])->name('import');
        Route::post('/', [TeacherWebController::class, 'store'])->name('store');
        Route::delete('/destroy-all', [TeacherWebController::class, 'destroyAll'])->name('destroy-all');
        Route::post('/bulk-destroy', [TeacherWebController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::put('/{id}', [TeacherWebController::class, 'update'])->name('update');
        Route::delete('/{id}', [TeacherWebController::class, 'destroy'])->name('destroy');
    });

    // Data Rombel / Kelas
    Route::prefix('classes')->name('classes.')->middleware(['role:super_admin,school_admin'])->group(function () {
        Route::get('/', [ClassWebController::class, 'index'])->name('index');
        Route::post('/', [ClassWebController::class, 'store'])->name('store');
        Route::delete('/destroy-all', [ClassWebController::class, 'destroyAll'])->name('destroy-all');
        Route::post('/bulk-destroy', [ClassWebController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::put('/{id}', [ClassWebController::class, 'update'])->name('update');
        Route::delete('/{id}', [ClassWebController::class, 'destroy'])->name('destroy');
    });

    // Data Siswa
    Route::prefix('students')->name('students.')->middleware(['role:super_admin,school_admin'])->group(function () {
        Route::get('/', [StudentWebController::class, 'index'])->name('index');
        Route::get('/template', [StudentWebController::class, 'downloadTemplate'])->name('template');
        Route::post('/import', [StudentWebController::class, 'import'])->name('import');
        Route::post('/', [StudentWebController::class, 'store'])->name('store');
        Route::delete('/destroy-all', [StudentWebController::class, 'destroyAll'])->name('destroy-all');
        Route::post('/bulk-destroy', [StudentWebController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::post('/bulk-clearance', [StudentWebController::class, 'bulkClearance'])->name('bulk-clearance');
        Route::post('/{id}/clearance', [StudentWebController::class, 'updateClearance'])->name('clearance');
        Route::put('/{id}', [StudentWebController::class, 'update'])->name('update');
        Route::delete('/{id}', [StudentWebController::class, 'destroy'])->name('destroy');
    });

    // Mata Pelajaran & Plotting Guru Mengajar
    Route::prefix('subjects')->name('subjects.')->middleware(['role:super_admin,school_admin'])->group(function () {
        Route::get('/', [SubjectWebController::class, 'index'])->name('index');
        Route::get('/template', [SubjectWebController::class, 'downloadTemplate'])->name('template');
        Route::post('/import', [SubjectWebController::class, 'import'])->name('import');
        Route::post('/', [SubjectWebController::class, 'store'])->name('store');
        Route::post('/assign', [SubjectWebController::class, 'assignTeacher'])->name('assign');
        Route::delete('/assignments/{id}', [SubjectWebController::class, 'unassignTeacher'])->name('unassign');
        Route::delete('/destroy-all', [SubjectWebController::class, 'destroyAll'])->name('destroy-all');
        Route::post('/bulk-destroy', [SubjectWebController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::put('/{id}', [SubjectWebController::class, 'update'])->name('update');
        Route::delete('/{id}', [SubjectWebController::class, 'destroy'])->name('destroy');
    });

    // Input Nilai
    Route::prefix('scores')->name('scores.')->group(function () {
        Route::get('/', [ScoreWebController::class, 'index'])->name('index');
        Route::get('/template/{teacherSubjectClassId}', [ScoreWebController::class, 'downloadTemplate'])->name('template');
        Route::post('/import', [ScoreWebController::class, 'importScores'])->name('import');
        Route::post('/', [ScoreWebController::class, 'storeScores'])->name('store');
        Route::post('/assessment', [ScoreWebController::class, 'storeAssessment'])->name('assessment.store');
        Route::put('/assessment/{id}', [ScoreWebController::class, 'updateAssessment'])->name('assessment.update');
        Route::delete('/assessment/{id}', [ScoreWebController::class, 'destroyAssessment'])->name('assessment.destroy');
        Route::post('/preset-weights/{teacherSubjectClassId}', [ScoreWebController::class, 'applyWeightPreset'])->name('weights.preset');
    });

    // Rekap Rapor
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportCardWebController::class, 'index'])->name('index');
        Route::get('/bintang-kelas', [ReportCardWebController::class, 'bintangKelas'])->name('bintang-kelas');
        Route::get('/bintang-kelas/piagam', [ReportCardWebController::class, 'bintangKelasCertificate'])->name('bintang-kelas.certificate');
        Route::get('/leger/{classId}', [ReportCardWebController::class, 'exportLeger'])->name('leger');
        Route::get('/leger/{classId}/preview', [ReportCardWebController::class, 'showLeger'])->name('leger.preview');
        Route::get('/leger/{classId}/ranking', [ReportCardWebController::class, 'exportLegerRanking'])->name('leger.ranking');
        Route::get('/leger/{classId}/ranking/preview', [ReportCardWebController::class, 'showLegerRanking'])->name('leger.ranking.preview');
        Route::get('/{classId}/download-zip', [ReportCardWebController::class, 'downloadClassZip'])->name('download-zip');
        Route::post('/{classId}/bulk-lock', [ReportCardWebController::class, 'bulkLock'])->name('bulk-lock');
        Route::post('/{id}/lock', [ReportCardWebController::class, 'toggleLock'])->name('lock');
        Route::put('/{id}', [ReportCardWebController::class, 'updateDetails'])->name('update');
    });

    // Projek Penguatan Profil Pelajar Pancasila (P5) - Kurikulum Merdeka
    Route::prefix('p5')->name('p5.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\P5WebController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\Web\P5WebController::class, 'store'])->name('store');
        Route::get('/{id}', [\App\Http\Controllers\Web\P5WebController::class, 'show'])->name('show');
        Route::put('/{id}', [\App\Http\Controllers\Web\P5WebController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\Web\P5WebController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/targets', [\App\Http\Controllers\Web\P5WebController::class, 'storeTarget'])->name('targets.store');
        Route::delete('/targets/{targetId}', [\App\Http\Controllers\Web\P5WebController::class, 'destroyTarget'])->name('targets.destroy');
        Route::post('/{id}/scores', [\App\Http\Controllers\Web\P5WebController::class, 'saveScores'])->name('scores.save');
        Route::get('/{projectId}/students/{studentId}/pdf', [\App\Http\Controllers\Web\P5WebController::class, 'downloadStudentPdf'])->name('student.pdf');
        Route::get('/{projectId}/download-zip', [\App\Http\Controllers\Web\P5WebController::class, 'downloadClassZip'])->name('download-zip');
    });
    // Kelulusan & Surat Keterangan Lulus (SKL)
    Route::prefix('graduation')->name('graduation.')->middleware(['role:super_admin,school_admin'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\GraduationWebController::class, 'index'])->name('index');
        Route::get('/{classId}/template', [\App\Http\Controllers\Web\GraduationWebController::class, 'downloadTemplate'])->name('template');
        Route::post('/{classId}/import', [\App\Http\Controllers\Web\GraduationWebController::class, 'importCsv'])->name('import');
        Route::post('/{classId}/generate', [\App\Http\Controllers\Web\GraduationWebController::class, 'generateNumbers'])->name('generate');
        Route::post('/{classId}/save', [\App\Http\Controllers\Web\GraduationWebController::class, 'saveRecords'])->name('save');
        Route::get('/pdf/{id}', [\App\Http\Controllers\Web\GraduationWebController::class, 'downloadPdf'])->name('pdf');
        Route::get('/{classId}/download-zip', [\App\Http\Controllers\Web\GraduationWebController::class, 'downloadZip'])->name('download-zip');
    });

    // Pengumuman & Kalender Akademik Sekolah
    Route::prefix('school-announcements')->name('school-announcements.')->middleware(['role:super_admin,school_admin'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\AnnouncementWebController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\Web\AnnouncementWebController::class, 'store'])->name('store');
        Route::put('/{id}', [\App\Http\Controllers\Web\AnnouncementWebController::class, 'update'])->name('update-item');
        Route::delete('/{id}', [\App\Http\Controllers\Web\AnnouncementWebController::class, 'destroy'])->name('destroy');
    });

    // Pencadangan Database (Super Admin)
    Route::middleware(['role:super_admin'])->prefix('backups')->name('backups.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Web\BackupWebController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\Web\BackupWebController::class, 'create'])->name('create');
        Route::get('/{filename}/download', [\App\Http\Controllers\Web\BackupWebController::class, 'download'])->name('download');
        Route::delete('/{filename}', [\App\Http\Controllers\Web\BackupWebController::class, 'destroy'])->name('destroy');
    });
});

// Portal Siswa / Orang Tua
Route::middleware(['auth', 'role:student'])->prefix('portal')->name('student.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Web\StudentPortalController::class, 'index'])->name('portal');
    Route::get('/p5', [\App\Http\Controllers\Web\P5WebController::class, 'studentP5Index'])->name('p5');
    Route::get('/p5/{projectId}/pdf', function ($projectId) {
        $student = \App\Models\Student::where('user_id', auth()->id())->firstOrFail();
        return app(\App\Http\Controllers\Web\P5WebController::class)->downloadStudentPdf($projectId, $student->id);
    })->name('p5.pdf');
    Route::get('/skl', [\App\Http\Controllers\Web\GraduationWebController::class, 'studentDownloadOwnSkl'])->name('skl.download');
});

Route::get('/verify/{token}', [PublicReportVerificationController::class, 'verify']);
Route::get('/verify/skl/{token}', [PublicReportVerificationController::class, 'verifySkl'])->name('verify.skl');

Route::middleware(['auth', 'role:super_admin,school_admin,teacher,student'])->prefix('report-cards')->group(function () {
    Route::get('/{id}/pdf', [ReportCardPdfController::class, 'downloadPdf'])->name('report-cards.pdf');
    Route::get('/{id}/cover-pdf', [ReportCardPdfController::class, 'downloadCoverPdf'])->name('report-cards.cover-pdf');
    Route::get('/{id}/biodata-pdf', [ReportCardPdfController::class, 'downloadBiodataPdf'])->name('report-cards.biodata-pdf');
    Route::get('/{id}/bundle-pdf', [ReportCardPdfController::class, 'downloadBundlePdf'])->name('report-cards.bundle-pdf');
});
