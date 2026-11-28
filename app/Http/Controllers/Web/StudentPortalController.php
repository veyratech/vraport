<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ReportCard;
use App\Models\Student;
use App\Services\GradeCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentPortalController extends Controller
{
    protected GradeCalculationService $gradeCalculationService;

    public function __construct(GradeCalculationService $gradeCalculationService)
    {
        $this->gradeCalculationService = $gradeCalculationService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        $student = Student::with([
            'school',
            'class.homeroomTeacher',
            'class.teacherSubjectClasses.subject',
            'class.teacherSubjectClasses.teacher',
            'class.teacherSubjectClasses.assessments',
            'user',
        ])
        ->where('user_id', $user->id)
        ->first();

        if (!$student) {
            return view('student.not_found', compact('user'));
        }

        $activeAcademicYear = AcademicYear::where('school_id', $student->school_id)
            ->where('is_active', true)
            ->first();

        // Current semester report card
        $currentReportCard = null;
        if ($activeAcademicYear) {
            $currentReportCard = ReportCard::with(['academicYear', 'class'])
                ->where('student_id', $student->id)
                ->where('academic_year_id', $activeAcademicYear->id)
                ->first();
        }

        // Calculate subject grades
        $subjectScores = [];
        $totalScore = 0;
        $scoredSubjectsCount = 0;
        $teacherSubjectClasses = $student->class?->teacherSubjectClasses ?? collect();

        foreach ($teacherSubjectClasses as $tsClass) {
            $finalScore = $this->gradeCalculationService->calculateFinalScore(
                $student->id,
                $tsClass->id
            );

            if ($finalScore !== null) {
                $totalScore += $finalScore;
                $scoredSubjectsCount++;
            }

            $narrative = $finalScore !== null
                ? $this->gradeCalculationService->generateNarrativeDescription($finalScore)
                : 'Belum ada penilaian yang diinput oleh guru pengampu.';

            $subjectScores[] = [
                'subject'          => $tsClass->subject,
                'teacher'          => $tsClass->teacher,
                'final_score'      => $finalScore,
                'narrative'        => $narrative,
                'assessment_count' => $tsClass->assessments->count(),
            ];
        }

        $averageScore = $scoredSubjectsCount > 0 ? round($totalScore / $scoredSubjectsCount, 2) : null;

        // Attendance data
        $attendance = Attendance::where('student_id', $student->id)
            ->where('academic_year_id', $activeAcademicYear?->id)
            ->first();

        $attendanceData = [
            'sick'       => $attendance?->sick ?? $currentReportCard?->final_attendance_sick ?? 0,
            'permission' => $attendance?->permission ?? $currentReportCard?->final_attendance_permission ?? 0,
            'alpha'      => $attendance?->alpha ?? $currentReportCard?->final_attendance_alpha ?? 0,
        ];

        // Past report card history (locked only)
        $reportHistory = ReportCard::with(['academicYear', 'class'])
            ->where('student_id', $student->id)
            ->where('is_locked', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.portal', compact(
            'student',
            'activeAcademicYear',
            'currentReportCard',
            'subjectScores',
            'averageScore',
            'attendanceData',
            'reportHistory'
        ));
    }
}
