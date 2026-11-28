<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\ReportCard;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function storeOrUpdate(Request $request): JsonResponse
    {
        $request->validate([
            'student_id'       => 'required|exists:students,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'sick'             => 'nullable|integer|min:0',
            'permission'       => 'nullable|integer|min:0',
            'alpha'            => 'nullable|integer|min:0',
        ]);

        $student = Student::with('class')->find($request->student_id);

        if (!$student) {
            return response()->json([
                'message' => 'Siswa tidak ditemukan.',
            ], 404);
        }

        $class = $student->class;

        if (!$class) {
            return response()->json([
                'message' => 'Siswa belum memiliki kelas.',
            ], 404);
        }

        $isHomeroom = (int) $class->homeroom_teacher_id === (int) $request->user()?->id;
        $isSchoolAdmin = $request->user()?->role === 'school_admin'
            && (int) $class->school_id === (int) $request->user()?->school_id;

        if (!$isHomeroom && !$isSchoolAdmin) {
            return response()->json([
                'message' => 'Anda bukan wali kelas dari siswa tersebut.',
            ], 403);
        }

        // Rapor sudah dikunci → tidak boleh diubah kehadirannya.
        $lockedReportCard = ReportCard::withoutGlobalScopes()
            ->where('student_id', $request->student_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('is_locked', true)
            ->first();

        if ($lockedReportCard) {
            return response()->json([
                'message' => 'Rapor siswa sudah dikunci — buka kunci rapor terlebih dahulu sebelum mengubah kehadiran.',
            ], 409);
        }

        $academicYear = AcademicYear::withoutGlobalScopes()->find($request->academic_year_id);

        if (!$academicYear || (int) $academicYear->school_id !== (int) $class->school_id) {
            return response()->json([
                'message' => 'Tahun pelajaran tidak sesuai dengan sekolah siswa tersebut.',
            ], 422);
        }

        DB::beginTransaction();
        try {
            $attendance = Attendance::withTrashed()
                ->where('student_id', $request->student_id)
                ->where('academic_year_id', $request->academic_year_id)
                ->first();

            if ($attendance) {
                if ($attendance->trashed()) {
                    $attendance->restore();
                }

                $attendance->update([
                    'sick'       => $request->sick ?? 0,
                    'permission' => $request->permission ?? 0,
                    'alpha'      => $request->alpha ?? 0,
                ]);
            } else {
                $attendance = Attendance::create([
                    'student_id'       => $request->student_id,
                    'academic_year_id' => $request->academic_year_id,
                    'sick'             => $request->sick ?? 0,
                    'permission'       => $request->permission ?? 0,
                    'alpha'            => $request->alpha ?? 0,
                ]);
            }

            ReportCard::where('student_id', $request->student_id)
                ->where('academic_year_id', $request->academic_year_id)
                ->update([
                    'final_attendance_sick'       => $request->sick ?? 0,
                    'final_attendance_permission' => $request->permission ?? 0,
                    'final_attendance_alpha'      => $request->alpha ?? 0,
                ]);

            DB::commit();

            return response()->json([
                'message' => 'Data ketidakhadiran siswa berhasil disimpan.',
                'data'    => $attendance->load('student.user', 'academicYear'),
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error($th);
            return response()->json([
                'message' => 'Gagal menyimpan data ketidakhadiran.',
            ], 500);
        }
    }
}