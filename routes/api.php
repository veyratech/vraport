<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeroomDashboardController;
use App\Http\Controllers\ReportCardController;
use App\Http\Controllers\ReportCardPdfController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\ScoreExcelController;
use App\Http\Controllers\StudentExcelController;
use App\Http\Controllers\TeacherScoreController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
});

Route::middleware(['auth:sanctum', 'role:super_admin'])->prefix('schools')->group(function () {
    Route::get('/', [SchoolController::class, 'index']);
    Route::post('/', [SchoolController::class, 'store']);
    Route::get('/{id}', [SchoolController::class, 'show']);
    Route::put('/{id}', [SchoolController::class, 'update']);
    Route::delete('/{id}', [SchoolController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'role:super_admin,school_admin'])->prefix('student-excel')->group(function () {
    Route::post('/import', [StudentExcelController::class, 'import']);
    Route::get('/export/{classId}', [StudentExcelController::class, 'export']);
});

Route::middleware(['auth:sanctum', 'role:teacher,school_admin'])->prefix('score-excel')->group(function () {
    Route::get('/template', [ScoreExcelController::class, 'exportTemplate']);
    Route::post('/import', [ScoreExcelController::class, 'importScore']);
});

Route::middleware(['auth:sanctum', 'role:teacher,school_admin'])->prefix('attendance')->group(function () {
    Route::post('/store-or-update', [AttendanceController::class, 'storeOrUpdate']);
});

Route::middleware(['auth:sanctum', 'role:teacher,school_admin'])->prefix('report-cards')->group(function () {
    Route::get('/', [ReportCardController::class, 'index']);
    // F25: mutasi via HTTP GET agar rawat CSRF tidak lolos; jika ada klien
    // kuno pakai GET — diperlukan migrasi klien ke POST.
    Route::post('/student/{studentId}', [ReportCardController::class, 'storeWithScores']);
    Route::post('/{id}/lock', [ReportCardController::class, 'lockReportCard']);
    Route::post('/{id}/unlock', [ReportCardController::class, 'unlockReportCard']);
    Route::get('/{id}/pdf', [ReportCardPdfController::class, 'downloadPdf']);
});

Route::middleware(['auth:sanctum', 'role:teacher'])->prefix('scores')->group(function () {
    Route::post('/', [TeacherScoreController::class, 'storeOrUpdate']);
    Route::get('/class', [TeacherScoreController::class, 'getStudentScoresByClass']);
});

Route::middleware(['auth:sanctum', 'role:teacher,school_admin'])->prefix('homeroom')->group(function () {
    Route::get('/summary', [HomeroomDashboardController::class, 'getSummary']);
    Route::put('/{classId}/attendance', [HomeroomDashboardController::class, 'updateAttendance']);
});
