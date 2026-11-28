<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportCardWithScoresRequest;
use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\ReportCard;
use App\Models\Student;
use App\Models\TeacherSubjectClass;
use App\Services\GradeCalculationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReportCardController extends Controller
{
    protected GradeCalculationService $gradeCalculationService;

    public function __construct(GradeCalculationService $gradeCalculationService)
    {
        $this->gradeCalculationService = $gradeCalculationService;
    }

    public function index(Request $request): JsonResponse
    {
        $query = ReportCard::with(['student.user', 'academicYear', 'class']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }
        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        return response()->json($query->latest()->paginate(15));
    }

    public function show(string $qrHashToken): JsonResponse
    {
        $reportCard = ReportCard::with([
            'student.user',
            'academicYear',
            'class.homeroomTeacher',
            'class.students',
        ])
            ->where('qr_hash_token', $qrHashToken)
            ->first();

        if (!$reportCard) {
            return response()->json([
                'message' => 'Rapor tidak ditemukan atau token tidak valid.',
            ], 404);
        }

        return response()->json($reportCard);
    }

    public function lockReportCard(int $id): JsonResponse
    {
        $reportCard = ReportCard::find($id);

        if (!$reportCard) {
            return response()->json([
                'message' => 'Rapor tidak ditemukan.',
            ], 404);
        }

        if ($reportCard->is_locked) {
            return response()->json([
                'message' => 'Rapor sudah dikunci sebelumnya.',
                'data' => $reportCard,
            ], 200);
        }

        DB::beginTransaction();
        try {
            // F18: token dibuat sekali saat rapor pertama kali dikunci (jika belum ada) —
            // menjaga agar QR yang sudah tercetak tidak tiba-tiba invalid.
            if (empty($reportCard->qr_hash_token)) {
                $reportCard->qr_hash_token = sha1(Str::uuid() . now()->timestamp . Str::random(32));
            }
            $reportCard->is_locked = true;
            $reportCard->save();

            DB::commit();

            return response()->json([
                'message' => 'Rapor berhasil dikunci dan token verifikasi digital dibuat.',
                'data' => $reportCard->only(['id', 'qr_hash_token', 'is_locked', 'updated_at']),
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error($th);
            return response()->json([
                'message' => 'Gagal mengunci rapor.',
            ], 500);
        }
    }

    public function unlockReportCard(int $id): JsonResponse
    {
        $reportCard = ReportCard::find($id);

        if (!$reportCard) {
            return response()->json([
                'message' => 'Rapor tidak ditemukan.',
            ], 404);
        }

        if (!$reportCard->is_locked) {
            return response()->json([
                'message' => 'Rapor belum dikunci.',
            ], 400);
        }

        $reportCard->is_locked = false;
        $reportCard->save();

        return response()->json([
            'message' => 'Rapor berhasil dibuka kembali.',
            'data' => $reportCard->only(['id', 'is_locked', 'updated_at']),
        ], 200);
    }

    public function storeWithScores(StoreReportCardWithScoresRequest $request, int $studentId): JsonResponse
    {
        $request->validated();

        $user = Auth::user();
        $student = Student::withoutGlobalScopes()->find($studentId);
        $class = ClassModel::withoutGlobalScopes()->find($request->class_id);
        $academicYear = AcademicYear::withoutGlobalScopes()->find($request->academic_year_id);

        if (!$student) {
            return response()->json(['message' => 'Siswa tidak ditemukan.'], 404);
        }

        if ($user->role !== 'super_admin' && (int) $student->school_id !== (int) $user->school_id) {
            return response()->json(['message' => 'Anda tidak memiliki hak akses untuk siswa sekolah lain.'], 403);
        }

        if (
            !$class
            || !$academicYear
            || (int) $class->school_id !== (int) $student->school_id
            || (int) $academicYear->school_id !== (int) $student->school_id
            || (int) $student->class_id !== (int) $class->id
        ) {
            return response()->json(['message' => 'Kelas atau tahun pelajaran tidak sesuai dengan data siswa.'], 422);
        }

        // Every assignment must belong to the selected class.
        $tscIds = collect($request->subjects)->pluck('teacher_subject_class_id')->map(fn ($id) => (int) $id)->all();
        $validTscCount = TeacherSubjectClass::whereIn('id', $tscIds)
            ->where('class_id', $class->id)
            ->count();

        if ($validTscCount !== count(array_unique($tscIds))) {
            return response()->json(['message' => 'Terdapat mata pelajaran yang bukan milik kelas siswa tersebut.'], 422);
        }

        // Rapor sudah dikunci → tidak boleh disimpan kembali (baca & salurkan).
        $lockedExisting = ReportCard::withoutGlobalScopes()
            ->where('student_id', $studentId)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('class_id', $request->class_id)
            ->where('is_locked', true)
            ->first();

        if ($lockedExisting) {
            return response()->json([
                'message' => 'Rapor siswa sudah dikunci — buka kunci rapor terlebih dahulu sebelum disimpan.',
            ], 409);
        }

        DB::beginTransaction();
        try {
            $reportCard = ReportCard::updateOrCreate(
                [
                    'student_id'      => $studentId,
                    'academic_year_id' => $request->academic_year_id,
                    'class_id'        => $request->class_id,
                ],
                [
                    'final_attendance_sick'     => $request->final_attendance_sick ?? 0,
                    'final_attendance_permission' => $request->final_attendance_permission ?? 0,
                    'final_attendance_alpha'    => $request->final_attendance_alpha ?? 0,
                    'notes_homeroom'            => $request->subjects[0]['notes_homeroom'] ?? null,
                ]
            );

            $grades = [];
            foreach ($request->subjects as $subjectData) {
                $tsClassId = $subjectData['teacher_subject_class_id'];

                $finalScore = $this->gradeCalculationService->calculateFinalScore($studentId, $tsClassId);
                $narrative  = $finalScore !== null ? $this->gradeCalculationService->generateNarrativeDescription($finalScore) : null;

                $grades[] = [
                    'teacher_subject_class_id' => $tsClassId,
                    'final_score'              => $finalScore,
                    'narrative_description'    => $narrative,
                ];
            }

            $reportCard->load('student.user', 'academicYear', 'class');

            DB::commit();

            return response()->json([
                'message' => 'Rapor berhasil dibuat.',
                'report_card' => $reportCard,
                'grades'      => $grades,
            ], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error($th);
            return response()->json([
                'message' => 'Gagal membuat rapor.',
            ], 500);
        }
    }
}
