<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\StudentScore;
use App\Models\TeacherSubjectClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TeacherScoreController extends Controller
{
    /**
     * Ensure the authenticated user may manage scores for this assignment.
     */
    protected function canManageTsc(TeacherSubjectClass $tsc): bool
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        if ($user->role === 'super_admin') {
            return true;
        }

        if ($user->role === 'teacher') {
            return (int) $tsc->teacher_id === (int) $user->id;
        }

        $schoolId = ClassModel::withoutGlobalScopes()
            ->whereKey($tsc->class_id)
            ->value('school_id');

        return (int) $schoolId === (int) $user->school_id;
    }

    public function storeOrUpdate(Request $request): JsonResponse
    {
        $request->validate([
            'assessment_id' => 'required|exists:assessments,id',
            'student_id'    => 'required|exists:students,id',
            'score'         => 'nullable|numeric|min:0|max:100',
        ]);

        $assessment = Assessment::with('teacherSubjectClass')
            ->where('id', $request->assessment_id)
            ->first();

        if (!$assessment || !$assessment->teacherSubjectClass) {
            return response()->json([
                'message' => 'Asesmen tidak ditemukan.',
            ], 404);
        }

        if (!$this->canManageTsc($assessment->teacherSubjectClass)) {
            return response()->json([
                'message' => 'Anda tidak memiliki hak akses untuk menilai asesmen ini.',
            ], 403);
        }

        // The student must be enrolled in the class that owns this assessment.
        $student = Student::withoutGlobalScopes()->find($request->student_id);

        if (!$student || (int) $student->class_id !== (int) $assessment->teacherSubjectClass->class_id) {
            return response()->json([
                'message' => 'Siswa tersebut tidak terdaftar pada kelas asesmen ini.',
            ], 422);
        }

        // Nilai sudah dikunci → tidak boleh diubah (F1 critical).
        $lockedReportCard = ReportCard::withoutGlobalScopes()
            ->where('student_id', $request->student_id)
            ->where('academic_year_id', $assessment->teacherSubjectClass->academic_year_id)
            ->where('is_locked', true)
            ->first();

        if ($lockedReportCard) {
            return response()->json([
                'message' => 'Rapor siswa sudah dikunci — buka kunci rapor terlebih dahulu sebelum mengubah nilai.',
            ], 409);
        }

        DB::beginTransaction();
        try {
            $studentScore = StudentScore::updateOrCreate(
                [
                    'assessment_id' => $request->assessment_id,
                    'student_id'    => $request->student_id,
                ],
                [
                    'score' => $request->score,
                ]
            );

            DB::commit();

            return response()->json([
                'message' => 'Nilai berhasil disimpan.',
                'data'    => $studentScore->load('assessment', 'student.user'),
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error($th);
            return response()->json([
                'message' => 'Gagal menyimpan nilai.',
            ], 500);
        }
    }

    public function getStudentScoresByClass(Request $request): JsonResponse
    {
        $request->validate([
            'class_id'         => 'required|exists:classes,id',
            'teacher_subject_class_id' => 'required|exists:teacher_subject_classes,id',
        ]);

        $tsc = TeacherSubjectClass::find($request->teacher_subject_class_id);

        if (!$tsc) {
            return response()->json([
                'message' => 'Penugasan mata pelajaran tidak ditemukan.',
            ], 404);
        }

        if (!$this->canManageTsc($tsc)) {
            return response()->json([
                'message' => 'Anda tidak memiliki hak akses untuk melihat nilai kelas ini.',
            ], 403);
        }

        if ((int) $tsc->class_id !== (int) $request->class_id) {
            return response()->json([
                'message' => 'Kelas tidak sesuai dengan penugasan mata pelajaran yang dipilih.',
            ], 422);
        }

        $teacherSubjectClassId = $request->teacher_subject_class_id;

        $assessments = Assessment::where('teacher_subject_class_id', $teacherSubjectClassId)
            ->with('studentScores.student.user')
            ->get();

        $students = \App\Models\Student::where('class_id', $request->class_id)
            ->with('user')
            ->join('users', 'users.id', '=', 'students.user_id')
            ->orderBy('users.name')
            ->select('students.*')
            ->get();

        $scoresData = [];

        foreach ($students as $student) {
            $studentScores = [];
            $totalWeight = 0.0;
            $weightedSum = 0.0;
            $hasScore = false;

            foreach ($assessments as $assessment) {
                $studentScore = $assessment->studentScores->firstWhere('student_id', $student->id);
                $scoreValue = $studentScore?->score ?? null;

                $studentScores[] = [
                    'assessment_id' => $assessment->id,
                    'title'         => $assessment->title,
                    'type'          => $assessment->type,
                    'weight'        => (float) $assessment->weight,
                    'score'         => $scoreValue,
                ];

                if ($scoreValue !== null) {
                    $hasScore = true;
                    $weightedSum += (float) $scoreValue * (float) $assessment->weight;
                    $totalWeight += (float) $assessment->weight;
                }
            }

            $finalScore = $totalWeight > 0 ? round($weightedSum / $totalWeight, 2) : null;

            $scoresData[] = [
                'student_id'    => $student->id,
                'student_name'  => $student->user?->name ?? '-',
                'nisn'          => $student->nisn,
                'student_scores' => $studentScores,
                'final_score'   => $finalScore,
                'has_score'     => $hasScore,
            ];
        }

        return response()->json([
            'message' => 'Daftar nilai siswa kelas berhasil diambil.',
            'data'    => $scoresData,
        ], 200);
    }
}
