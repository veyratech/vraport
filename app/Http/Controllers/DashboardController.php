<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ActivityLog;
use App\Models\ClassModel;
use App\Models\PlatformSetting;
use App\Models\ReportCard;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentScore;
use App\Models\User;
use App\Scopes\SchoolScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'student') {
            return redirect()->route('student.portal');
        }

        $isSuperAdmin = ($user->role === 'super_admin');

        if ($isSuperAdmin) {
            $stats = [
                'total_schools'      => School::count(),
                'active_schools'     => School::where('status', 'active')->count(),
                'trial_schools'      => School::where('status', 'trial')->count(),
                'inactive_schools'   => School::where('status', 'inactive')->count(),
                'expiring_schools'   => School::whereNotNull('subscription_expires_at')
                                            ->where('subscription_expires_at', '>=', now()->startOfDay())
                                            ->where('subscription_expires_at', '<=', now()->addDays(30)->endOfDay())
                                            ->count(),
                'total_students'     => Student::withoutGlobalScope(SchoolScope::class)->count(),
                'total_teachers'     => User::where('role', 'teacher')->count(),
                'total_classes'      => ClassModel::withoutGlobalScope(SchoolScope::class)->count(),
                'locked_reports'     => ReportCard::withoutGlobalScope(SchoolScope::class)->where('is_locked', true)->count(),
                'pending_reports'    => ReportCard::withoutGlobalScope(SchoolScope::class)->where('is_locked', false)->count(),
            ];

            $recentSchools = School::withCount(['students', 'users', 'classes'])
                ->with(['schoolAdmins'])
                ->latest()
                ->take(6)
                ->get();

            $recentActivities = ActivityLog::with(['user', 'school'])
                ->latest()
                ->take(8)
                ->get();

            $announcement = [
                'is_active' => PlatformSetting::get('announcement_active', '0') === '1',
                'title'     => PlatformSetting::get('announcement_title', ''),
                'message'   => PlatformSetting::get('announcement_message', ''),
                'type'      => PlatformSetting::get('announcement_type', 'info'),
            ];

            $topStudents = [];
            return view('dashboard.index', compact('stats', 'isSuperAdmin', 'recentSchools', 'recentActivities', 'announcement', 'topStudents'));
        }

        // School Admin or Teacher context (isolated by SchoolScope)
        $activeAcademicYear = AcademicYear::where('is_active', true)->first();
        $totalStudents = Student::count();
        $totalClasses = ClassModel::count();
        $totalTeachers = User::where('school_id', $user->school_id)
            ->where('role', 'teacher')
            ->count();

        $lockedReports = ReportCard::where('is_locked', true)->count();
        $pendingReports = ReportCard::where('is_locked', false)->count();
        $totalReports = $lockedReports + $pendingReports;
        $lockedPercentage = $totalReports > 0 ? round(($lockedReports / $totalReports) * 100) : 0;
        $pendingPercentage = $totalReports > 0 ? (100 - $lockedPercentage) : 0;

        $stats = [
            'total_students'       => $totalStudents,
            'total_classes'        => $totalClasses,
            'total_teachers'       => $totalTeachers,
            'academic_year'        => $activeAcademicYear?->name ?? 'Belum Diatur',
            'semester'             => $activeAcademicYear?->semester ?? '-',
            'locked_reports'       => $lockedReports,
            'pending_reports'      => $pendingReports,
            'locked_percentage'    => $lockedPercentage,
            'pending_percentage'   => $pendingPercentage,
            'total_reports'        => $totalReports,
        ];

        // Recent student score entries
        $recentScores = StudentScore::with([
            'student.user',
            'assessment.teacherSubjectClass.subject',
            'assessment.teacherSubjectClass.class',
        ])
        ->whereHas('student', function ($query) use ($user) {
            if ($user->school_id) {
                $query->where('school_id', $user->school_id);
            }
        })
        ->latest('updated_at')
        ->take(5)
        ->get();

        // Top 10 Students Leaderboard - optimized with eager loading to avoid N+1 queries
        $schoolId = $user->school_id;

        $students = Student::when($schoolId, fn($q) => $q->where('school_id', $schoolId))
            ->with(['user', 'class', 'studentScores.assessment'])
            ->get();

        // Dapatkan semua teacher_subject_class untuk kelas-kelas siswa
        $classIds = $students->pluck('class_id')->unique()->all();
        $allTSCs = \App\Models\TeacherSubjectClass::whereIn('class_id', $classIds)
            ->when($schoolId, fn($q) => $q->whereHas('class', fn($cq) => $cq->where('school_id', $schoolId)))
            ->get();

        // Bangun mapping: student_id -> [teacher_subject_class_id => [score, weight]]
        $studentScoreMap = [];
        foreach ($students as $student) {
            $studentScoreMap[$student->id] = [];
            foreach ($student->studentScores as $scoreEntry) {
                $assessment = $scoreEntry->assessment;
                if ($assessment) {
                    $tscId = $assessment->teacher_subject_class_id;
                    $studentScoreMap[$student->id][$tscId] = [
                        'score' => $scoreEntry->score,
                        'weight' => (float) $assessment->weight,
                    ];
                }
            }
        }

        $topStudents = [];

        foreach ($students as $student) {
            $totalWeightedScore = 0.0;
            $totalWeight = 0.0;
            $validCount = 0;

            foreach ($allTSCs as $tsc) {
                if (isset($studentScoreMap[$student->id][$tsc->id])) {
                    $data = $studentScoreMap[$student->id][$tsc->id];
                    $score = $data['score'];
                    $weight = $data['weight'];

                    if ($score !== null) {
                        $totalWeightedScore += $score * $weight;
                        $totalWeight += $weight;
                        $validCount++;
                    }
                }
            }

            $average = $validCount > 0 ? round($totalWeightedScore / $totalWeight, 2) :
                       ($student->studentScores->avg('score') ?? 0);

            $topStudents[] = [
                'id'            => $student->id,
                'name'          => $student->user?->name ?? 'Tanpa Nama',
                'nis'           => $student->nis,
                'nisn'          => $student->nisn,
                'class_name'    => $student->class?->name ?? '-',
                'average_score' => $average,
                'gender'        => $student->gender,
            ];
        }

        usort($topStudents, fn($a, $b) => $b['average_score'] <=> $a['average_score']);
        $topStudents = array_slice($topStudents, 0, 10);

        return view('dashboard.index', compact('stats', 'isSuperAdmin', 'recentScores', 'topStudents'));
    }
}
