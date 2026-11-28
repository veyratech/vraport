<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\ReportCard;
use App\Services\GradeCalculationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeroomDashboardController extends Controller
{
    protected GradeCalculationService $gradeCalculationService;

    public function __construct(GradeCalculationService $gradeCalculationService)
    {
        $this->gradeCalculationService = $gradeCalculationService;
    }

    /**
     * Only the homeroom teacher of the class, a school admin of the same school,
     * or a super admin may access homeroom data.
     */
    protected function canManageClass(ClassModel $class): bool
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        if ($user->role === 'super_admin') {
            return true;
        }

        if ($user->role === 'school_admin') {
            return (int) $class->school_id === (int) $user->school_id;
        }

        return (int) $class->homeroom_teacher_id === (int) $user->id;
    }

    public function getSummary(Request $request): JsonResponse
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
        ]);

        $class = ClassModel::with([
            'academicYear',
            'homeroomTeacher.user',
            'students.user',
        ])
            ->where('id', $request->class_id)
            ->first();

        if (!$class) {
            return response()->json([
                'message' => 'Kelas tidak ditemukan.',
            ], 404);
        }

        if (!$this->canManageClass($class)) {
            return response()->json([
                'message' => 'Anda tidak memiliki hak akses untuk data kelas ini.',
            ], 403);
        }

        $students = $class->students;
        $totalStudents = $students->count();

        $attendanceStats = [
            'sick'    => 0,
            'permission' => 0,
            'alpha'   => 0,
        ];

        $subjectSummary = [];
        $reportCardStats = [
            'locked'   => 0,
            'pending'  => 0,
            'total'    => 0,
        ];

        foreach ($students as $student) {
            // F6: query rapor dengan tahun ajaran kelas, bukan relation bebas-tahun.
            $reportCard = ReportCard::where('student_id', $student->id)
                ->where('academic_year_id', $class->academic_year_id)
                ->first();

            if ($reportCard) {
                $reportCardStats['total']++;
                if ($reportCard->is_locked) {
                    $reportCardStats['locked']++;
                } else {
                    $reportCardStats['pending']++;
                }

                $attendanceStats['sick']    += $reportCard->final_attendance_sick ?? 0;
                $attendanceStats['permission'] += $reportCard->final_attendance_permission ?? 0;
                $attendanceStats['alpha']   += $reportCard->final_attendance_alpha ?? 0;
            }
        }

        $teacherSubjectClasses = $class->teacherSubjectClasses;

        foreach ($teacherSubjectClasses as $tsClass) {
            $assessmentCount = $tsClass->assessments()->count();
            $avgScore = null;

            if ($assessmentCount > 0) {
                $scores = [];
                foreach ($students as $student) {
                    $scoreData = $this->gradeCalculationService->getScoresByStudentAndSubject(
                        $student->id,
                        $tsClass->id
                    );
                    if ($scoreData['final_score'] !== null) {
                        $scores[] = $scoreData['final_score'];
                    }
                }

                if (!empty($scores)) {
                    $avgScore = round(array_sum($scores) / count($scores), 2);
                }
            }

            $subjectSummary[] = [
                'subject_id'        => $tsClass->subject->id,
                'subject_code'      => $tsClass->subject->code,
                'subject_name'      => $tsClass->subject->name,
                'category'          => $tsClass->subject->category,
                'teacher_name'      => $tsClass->teacher?->name ?? '-',
                'assessment_count'  => $assessmentCount,
                'average_score'     => $avgScore,
            ];
        }

        $summary = [
            'class' => [
                'id'                => $class->id,
                'name'              => $class->name,
                'grade_level'       => $class->grade_level,
                'academic_year'     => $class->academicYear?->name ?? '-',
                'semester'          => $class->academicYear?->semester ?? '-',
                'homeroom_teacher'  => $class->homeroomTeacher?->name ?? '-',
                'total_students'    => $totalStudents,
            ],
            'attendance_summary' => [
                'total_sick'       => $attendanceStats['sick'],
                'total_permission' => $attendanceStats['permission'],
                'total_alpha'      => $attendanceStats['alpha'],
                'avg_sick'         => $totalStudents > 0 ? round($attendanceStats['sick'] / $totalStudents, 2) : 0,
                'avg_permission'   => $totalStudents > 0 ? round($attendanceStats['permission'] / $totalStudents, 2) : 0,
                'avg_alpha'        => $totalStudents > 0 ? round($attendanceStats['alpha'] / $totalStudents, 2) : 0,
            ],
            'report_card_stats' => $reportCardStats,
            'subject_summary'   => $subjectSummary,
        ];

        return response()->json([
            'message' => 'Ringkasan dashboard wali kelas berhasil diambil.',
            'data'    => $summary,
        ], 200);
    }

    public function updateAttendance(Request $request, int $classId): JsonResponse
    {
        $request->validate([
            'attendance'                   => 'required|array',
            'attendance.*.student_id'      => 'required|integer',
            'attendance.*.sick'            => 'nullable|integer|min:0',
            'attendance.*.permission'      => 'nullable|integer|min:0',
            'attendance.*.alpha'           => 'nullable|integer|min:0',
        ]);

        $class = ClassModel::with('students.reportCard')->find($classId);

        if (!$class) {
            return response()->json([
                'message' => 'Kelas tidak ditemukan.',
            ], 404);
        }

        if (!$this->canManageClass($class)) {
            return response()->json([
                'message' => 'Anda tidak memiliki hak akses untuk data kelas ini.',
            ], 403);
        }

        DB::beginTransaction();
        try {
            foreach ($request->attendance as $attendanceItem) {
                $studentId = $attendanceItem['student_id'];
                $sick = $attendanceItem['sick'] ?? 0;
                $permission = $attendanceItem['permission'] ?? 0;
                $alpha = $attendanceItem['alpha'] ?? 0;

                // F6 fix: query rapor dengan tahun ajaran yang benar (kelas saat ini)
                // biar absensi tidak tertulis ke rapor tahun sebelumnya.
                $reportCard = ReportCard::where('student_id', $studentId)
                    ->where('academic_year_id', $class->academic_year_id)
                    ->first();

                if ($reportCard) {
                    if ($reportCard->is_locked) {
                        $student     = $class->students->firstWhere('id', $studentId);
                        $studentName = $student ? $student->user->name ?? $student->name : $studentId;
                        return response()->json([
                            'message' => "Rapor siswa {$studentName} sudah dikunci — buka kunci rapor terlebih dahulu sebelum mengubah kehadiran.",
                        ], 423);
                    }

                    $reportCard->update([
                        'final_attendance_sick'       => $sick,
                        'final_attendance_permission' => $permission,
                        'final_attendance_alpha'      => $alpha,
                    ]);

                    //Stay in sync: keep Attendance table as mirror (F7), used by PDF before fix.
                    Attendance::updateOrCreate(
                        ['student_id' => $studentId, 'academic_year_id' => $class->academic_year_id],
                        ['sick' => $sick, 'permission' => $permission, 'alpha' => $alpha]
                    );
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'Data kehadiran berhasil diperbarui.',
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error($th);
            return response()->json([
                'message' => 'Gagal memperbarui data kehadiran.',
            ], 500);
        }
    }
}
