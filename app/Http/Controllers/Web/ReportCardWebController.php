<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\ReportCard;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ReportCardWebController extends Controller
{
    /**
     * F19: hanya super admin, school admin, atau wali kelas dari rombel
     * itu sendiri yang boleh mengatur rapor (samakan dengan HomeroomDashboard).
     */
    protected function isHomeroomOrAdmin(User $user, ClassModel $class): bool
    {
        if ($user->role === 'super_admin' || $user->role === 'school_admin') {
            return true;
        }

        return (int) $class->homeroom_teacher_id === (int) $user->id;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        $classesQuery = ClassModel::with(['school', 'homeroomTeacher'])->orderBy('grade_level')->orderBy('name');
        if ($user->role === 'super_admin') {
            if ($request->filled('school_id')) {
                $classesQuery->where('school_id', $request->school_id);
            } elseif (!empty(session('superadmin_active_school_id'))) {
                $classesQuery->where('school_id', session('superadmin_active_school_id'));
            }
        } elseif ($user->role !== 'super_admin') {
            $classesQuery->where('school_id', $user->school_id);
        }

        $classes = $classesQuery->get();
        $selectedClassId = $request->class_id ?? $classes->first()?->id;
        $selectedClass = $classes->firstWhere('id', $selectedClassId);

        $activeAcademicYear = AcademicYear::where('is_active', true);
        if ($selectedClass) {
            $activeAcademicYear->where('school_id', $selectedClass->school_id);
        } elseif ($user->role !== 'super_admin') {
            $activeAcademicYear->where('school_id', $user->school_id);
        }
        $activeAcademicYear = $activeAcademicYear->first();
        if (!$activeAcademicYear && $user->role === 'super_admin' && !empty(session('superadmin_active_school_id'))) {
            $activeAcademicYear = AcademicYear::where('school_id', session('superadmin_active_school_id'))
                ->where('is_active', true)
                ->first();
        }

        $reportCards = collect();
        if ($selectedClass && $activeAcademicYear) {
            // Ensure report cards exist for all students in the selected class
            $students = Student::with('user')->where('class_id', $selectedClassId)->get();

            foreach ($students as $student) {
                ReportCard::firstOrCreate(
                    [
                        'student_id'       => $student->id,
                        'academic_year_id' => $activeAcademicYear->id,
                        'class_id'         => $selectedClassId,
                    ],
                    [
                        'school_id'                   => $selectedClass->school_id ?? Auth::user()->school_id ?? session('superadmin_active_school_id'),
                        'final_attendance_sick'       => 0,
                        'final_attendance_permission' => 0,
                        'final_attendance_alpha'      => 0,
                        'qr_hash_token'               => sha1(Str::uuid() . now()->timestamp . Str::random(16)),
                        'is_locked'                   => false,
                    ]
                );
            }

            $reportCards = ReportCard::with(['student.user', 'class', 'academicYear'])
                ->where('class_id', $selectedClassId)
                ->where('academic_year_id', $activeAcademicYear->id)
                ->get();
        }

        $stats = [
            'total'   => $reportCards->count(),
            'locked'  => $reportCards->where('is_locked', true)->count(),
            'pending' => $reportCards->where('is_locked', false)->count(),
        ];

        // Bintang Kelas: ranking gabungan seluruh kelas (top 3).
        $bintangKelas = null;
        $bintangKelasTop3 = collect();
        if ($activeAcademicYear) {
            $schoolId = $selectedClass->school_id
                ?? $activeAcademicYear->school_id
                ?? $user->school_id
                ?? session('superadmin_active_school_id');

            if ($schoolId) {
                $schoolClasses = ClassModel::withoutGlobalScopes()
                    ->where('school_id', $schoolId)
                    ->whereNull('deleted_at')
                    ->get();

                $allTsc = \App\Models\TeacherSubjectClass::with('subject')
                    ->whereIn('class_id', $schoolClasses->pluck('id'))
                    ->where('academic_year_id', $activeAcademicYear->id)
                    ->get()
                    ->groupBy('class_id');

                $allStudents = Student::with(['user', 'class.homeroomTeacher'])
                    ->whereIn('class_id', $schoolClasses->pluck('id'))
                    ->where('school_id', $schoolId)
                    ->get();

                $gradeCalc = app(\App\Services\GradeCalculationService::class);
                $rows = [];
                foreach ($allStudents as $stu) {
                    $tscs = $allTsc->get($stu->class_id, collect());
                    $total = 0.0;
                    $count = 0;
                    foreach ($tscs as $tsc) {
                        $score = $gradeCalc->calculateFinalScore($stu->id, $tsc->id);
                        if ($score !== null) {
                            $total += (float) $score;
                            $count++;
                        }
                    }
                    if ($count === 0) continue;
                    $rows[] = [
                        'student' => $stu,
                        'average' => round($total / $count, 2),
                        'total'   => round($total, 2),
                        'class'   => $stu->class?->name ?? '-',
                    ];
                }
                usort($rows, fn($a, $b) => $b['average'] <=> $a['average']);
                $rank = 0;
                foreach ($rows as $i => &$row) {
                    if ($i > 0 && $row['average'] === $rows[$i - 1]['average']) {
                        $row['rank'] = $rows[$i - 1]['rank'];
                    } else {
                        $rank = $i + 1;
                        $row['rank'] = $rank;
                    }
                }
                unset($row);
                $bintangKelasTop3 = collect($rows)->filter(fn($r) => $r['rank'] <= 3)->values();
                $bintangKelas = $bintangKelasTop3->first();
            }
        }

        $schools = $user->role === 'super_admin' ? School::orderBy('name')->get() : collect();

        return view('dashboard.reports.index', compact(
            'classes',
            'selectedClass',
            'activeAcademicYear',
            'reportCards',
            'stats',
            'schools',
            'bintangKelas',
            'bintangKelasTop3'
        ));
    }

    public function bulkLock(Request $request, int $classId)
    {
        $class = ClassModel::findOrFail($classId);
        $user = Auth::user();
        if ($user->role !== 'super_admin' && (int) $class->school_id !== (int) $user->school_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunci rapor rombel ini.');
        }
        if (!$this->isHomeroomOrAdmin($user, $class)) {
            abort(403, 'Hanya wali kelas rombel ini yang boleh mengunci rapor.');
        }

        $activeAcademicYear = AcademicYear::where('school_id', $class->school_id)
            ->where('is_active', true)
            ->first();

        if (!$activeAcademicYear) {
            return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $reportCards = ReportCard::where('class_id', $classId)
            ->where('academic_year_id', $activeAcademicYear->id)
            ->get();

        foreach ($reportCards as $rc) {
            if (empty($rc->qr_hash_token)) {
                $rc->qr_hash_token = sha1(Str::uuid() . now()->timestamp . Str::random(16));
            }
            $rc->is_locked = true;
            $rc->save();
        }

        return redirect()->back()->with(
            'success',
            "Seluruh rapor kelas '{$class->name}' (" . $reportCards->count() . " siswa) berhasil dikunci dan siap dicetak!"
        );
    }

    public function toggleLock(int $id)
    {
        $reportCard = ReportCard::with('class')->findOrFail($id);
        $user = Auth::user();
        $reportSchoolId = $reportCard->school_id ?? $reportCard->class?->school_id;
        if ($user->role !== 'super_admin' && (int) $reportSchoolId !== (int) $user->school_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah status kunci rapor ini.');
        }
        if ($reportCard->class && !$this->isHomeroomOrAdmin($user, $reportCard->class)) {
            abort(403, 'Hanya wali kelas rombel ini yang boleh mengubah rapor.');
        }

        $newStatus = !$reportCard->is_locked;

        if ($newStatus && empty($reportCard->qr_hash_token)) {
            $reportCard->qr_hash_token = sha1(Str::uuid() . now()->timestamp . Str::random(16));
        }

        $reportCard->update([
            'is_locked' => $newStatus,
        ]);

        $message = $newStatus
            ? "Rapor untuk {$reportCard->student->user->name} berhasil dikunci dan disahkan untuk dicetak."
            : "Rapor untuk {$reportCard->student->user->name} dibuka kuncinya untuk perbaikan nilai.";

        return redirect()->back()->with('success', $message);
    }

    public function updateDetails(Request $request, int $id)
    {
        $reportCard = ReportCard::with('class')->findOrFail($id);

        if ($reportCard->is_locked) {
            abort(423, 'Rapor sudah dikunci — buka kunci rapor dulu sebelum mengedit catatan/absensi/kenaikan rapor.');
        }

        $user = Auth::user();
        $reportSchoolId = $reportCard->school_id ?? $reportCard->class?->school_id;
        if ($user->role !== 'super_admin' && (int) $reportSchoolId !== (int) $user->school_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk memperbarui catatan rapor ini.');
        }

        $validated = $request->validate([
            'notes_homeroom'              => 'nullable|string|max:1000',
            'final_attendance_sick'       => 'required|integer|min:0',
            'final_attendance_permission' => 'required|integer|min:0',
            'final_attendance_alpha'      => 'required|integer|min:0',
            'promotion_status'            => 'nullable|string|in:auto,naik,tinggal,lulus,tidak_lulus,custom',
            'promotion_target_class'      => 'nullable|string|max:100',
            'promotion_notes'             => 'nullable|string|max:500',
            'extracurriculars'            => 'nullable|array',
            'extracurriculars.*.name'     => 'nullable|string|max:150',
            'extracurriculars.*.predicate'=> 'nullable|string|max:50',
            'extracurriculars.*.notes'    => 'nullable|string|max:500',
            'achievements'                => 'nullable|array',
            'achievements.*.name'         => 'nullable|string|max:150',
            'achievements.*.category'     => 'nullable|string|max:100',
            'achievements.*.notes'        => 'nullable|string|max:500',
        ]);

        // Filter and clean extracurriculars
        $extracurriculars = [];
        if (!empty($validated['extracurriculars']) && is_array($validated['extracurriculars'])) {
            foreach ($validated['extracurriculars'] as $ekskul) {
                if (!empty(trim($ekskul['name'] ?? ''))) {
                    $extracurriculars[] = [
                        'name'      => trim($ekskul['name']),
                        'predicate' => trim($ekskul['predicate'] ?? 'A (Sangat Baik)'),
                        'notes'     => trim($ekskul['notes'] ?? '-'),
                    ];
                }
            }
        }
        $validated['extracurriculars'] = !empty($extracurriculars) ? $extracurriculars : null;

        // Filter and clean achievements
        $achievements = [];
        if (!empty($validated['achievements']) && is_array($validated['achievements'])) {
            foreach ($validated['achievements'] as $prestasi) {
                if (!empty(trim($prestasi['name'] ?? ''))) {
                    $achievements[] = [
                        'name'     => trim($prestasi['name']),
                        'category' => trim($prestasi['category'] ?? 'Akademik'),
                        'notes'    => trim($prestasi['notes'] ?? '-'),
                    ];
                }
            }
        }
        $validated['achievements'] = !empty($achievements) ? $achievements : null;

        $reportCard->update($validated);

        return redirect()->back()->with(
            'success',
            "Data catatan, absensi, ekskul, prestasi & kenaikan rapor untuk {$reportCard->student->user->name} berhasil disimpan."
        );
    }

    /**
     * Download all locked report card PDFs of a class as a single ZIP archive.
     */
    public function downloadClassZip(Request $request, int $classId)
    {
        $currentUser = Auth::user();
        $class = ClassModel::with(['school', 'students.user'])->findOrFail($classId);

        if ($currentUser->role !== 'super_admin' && (int) $class->school_id !== (int) $currentUser->school_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunduh arsip rapor kelas ini.');
        }

        $activeAcademicYear = AcademicYear::where('school_id', $class->school_id)
            ->where('is_active', true)
            ->first();

        $reportCards = ReportCard::with(['student.user', 'class', 'academicYear', 'school'])
            ->where('class_id', $classId)
            ->when($activeAcademicYear, fn($q) => $q->where('academic_year_id', $activeAcademicYear->id))
            ->where('is_locked', true)
            ->get();

        if ($reportCards->isEmpty()) {
            return redirect()->back()->with('error', 'Belum ada rapor yang berstatus disahkan/dikunci untuk kelas ini. Kunci rapor terlebih dahulu.');
        }

        $pdfController = app(\App\Http\Controllers\ReportCardPdfController::class);
        $cleanClassName = preg_replace('/[^A-Za-z0-9_-]/', '_', $class->name);
        $zipFileName = "Rapor_Lengkap_Kelas_{$cleanClassName}_" . now()->format('Ymd_His') . ".zip";
        $tempZipPath = storage_path('app/' . $zipFileName);

        $zip = new \ZipArchive();
        if ($zip->open($tempZipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Gagal membuat berkas ZIP arsip rapor.');
        }

        foreach ($reportCards as $idx => $rc) {
            $studentName = preg_replace('/[^A-Za-z0-9_-]/', '_', $rc->student->user->name ?? 'Siswa_' . ($idx + 1));
            $nis = $rc->student->nis ?? ($idx + 1);
            $pdfFileName = sprintf("%02d_%s_%s_Rapor.pdf", $idx + 1, $nis, $studentName);

            $pdfResponse = $pdfController->downloadBundlePdf($rc->id);
            if ($pdfResponse instanceof \Illuminate\Http\Response) {
                $zip->addFromString($pdfFileName, $pdfResponse->getContent());
            }
        }

        $zip->close();

        return response()->download($tempZipPath, $zipFileName)->deleteFileAfterSend(true);
    }

    public function bintangKelas(Request $request)
    {
        $user = Auth::user();

        $classesQuery = ClassModel::with(['school', 'homeroomTeacher'])->orderBy('grade_level')->orderBy('name');
        if ($user->role === 'super_admin') {
            if ($request->filled('school_id')) {
                $classesQuery->where('school_id', $request->school_id);
            } elseif (!empty(session('superadmin_active_school_id'))) {
                $classesQuery->where('school_id', session('superadmin_active_school_id'));
            }
        } else {
            $classesQuery->where('school_id', $user->school_id);
        }

        $classes = $classesQuery->get();
        $selectedClassId = $request->class_id ?? $classes->first()?->id;
        $selectedClass = $classes->firstWhere('id', $selectedClassId);

        $top3 = collect();
        $activeAcademicYear = null;
        if ($selectedClass) {
            $data = $this->prepareLegerData($selectedClass->id);
            $activeAcademicYear = $data['activeAcademicYear'] ?? null;
            $rows = collect($data['studentRows'] ?? [])
                ->filter(fn($r) => ($r['average_score'] ?? 0) > 0)
                ->sortBy('rank')
                ->values();
            $top3 = $rows->filter(fn($r) => ($r['rank'] ?? 99) <= 3)->take(3)->map(fn($r) => [
                'rank' => $r['rank'],
                'student' => $r['student'],
                'class' => $selectedClass->name,
                'class_id' => $selectedClass->id,
                'average' => $r['average_score'],
                'total' => round(collect($r['scores'] ?? [])->filter(fn($v) => is_numeric($v))->sum(), 2),
            ])->values();
        }

        $schools = $user->role === 'super_admin' ? School::orderBy('name')->get() : collect();

        return view('dashboard.reports.bintang-kelas', compact(
            'classes',
            'selectedClass',
            'activeAcademicYear',
            'top3',
            'schools'
        ));
    }

    public function bintangKelasCertificate(Request $request)
    {
        $user = Auth::user();
        $rankWanted = (int) $request->query('rank', 1);
        if (!in_array($rankWanted, [1,2,3], true)) $rankWanted = 1;
        $classId = $request->query('class_id');

        // Jika class_id ada: peringkat per kelas.
        if ($classId) {
            $data = $this->prepareLegerData((int) $classId);
            $class = $data['class'];
            $activeAcademicYear = $data['activeAcademicYear'];
            $school = $class->school ?? School::find($class->school_id);
            $rows = collect($data['studentRows'] ?? [])
                ->filter(fn($r) => ($r['average_score'] ?? 0) > 0)
                ->sortBy('rank')
                ->values()
                ->map(fn($r) => [
                    'rank' => $r['rank'],
                    'student' => $r['student'],
                    'average' => $r['average_score'],
                    'total' => round(collect($r['scores'] ?? [])->filter(fn($v) => is_numeric($v))->sum(), 2),
                    'class' => $class->name,
                    'class_id' => $class->id,
                ])->all();
            usort($rows, fn($a, $b) => $b['average'] <=> $a['average']);
            $rank = 0;
            foreach ($rows as $i => &$row) {
                if ($i > 0 && $row['average'] === $rows[$i - 1]['average']) $row['rank'] = $rows[$i - 1]['rank'];
                else { $rank = $i + 1; $row['rank'] = $rank; }
            }
            unset($row);
            $recipient = collect($rows)->first(fn($r) => $r['rank'] === $rankWanted);
            if (!$recipient) return redirect()->back()->with('error', 'Data peringkat belum tersedia untuk kelas ini.');
            $top3 = collect($rows)->filter(fn($r) => $r['rank'] <= 3)->values();
            $scopeLabel = 'Kelas ' . ($class->name ?? '-');
            return view('dashboard.reports.bintang-kelas-piagam', compact('recipient', 'top3', 'school', 'activeAcademicYear', 'rankWanted', 'scopeLabel', 'class'));
        }

        $activeAcademicYear = AcademicYear::where('is_active', true);
        if ($user->role !== 'super_admin') {
            $activeAcademicYear->where('school_id', $user->school_id);
        } elseif (session('superadmin_active_school_id')) {
            $activeAcademicYear->where('school_id', session('superadmin_active_school_id'));
        }
        $activeAcademicYear = $activeAcademicYear->first();
        if (!$activeAcademicYear) return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif.');

        $schoolId = $activeAcademicYear->school_id ?? $user->school_id ?? session('superadmin_active_school_id');
        $school = School::find($schoolId);
        $schoolClasses = ClassModel::withoutGlobalScopes()->where('school_id', $schoolId)->whereNull('deleted_at')->get();
        $allTsc = \App\Models\TeacherSubjectClass::with('subject')
            ->whereIn('class_id', $schoolClasses->pluck('id'))
            ->where('academic_year_id', $activeAcademicYear->id)
            ->get()->groupBy('class_id');
        $allStudents = Student::with(['user', 'class.homeroomTeacher'])
            ->whereIn('class_id', $schoolClasses->pluck('id'))
            ->where('school_id', $schoolId)
            ->get();

        $gradeCalc = app(\App\Services\GradeCalculationService::class);
        $rows = [];
        foreach ($allStudents as $stu) {
            $tscs = $allTsc->get($stu->class_id, collect());
            $total = 0.0; $count = 0;
            foreach ($tscs as $tsc) {
                $score = $gradeCalc->calculateFinalScore($stu->id, $tsc->id);
                if ($score !== null) { $total += (float) $score; $count++; }
            }
            if ($count === 0) continue;
            $rows[] = [
                'student' => $stu,
                'average' => round($total / $count, 2),
                'total'   => round($total, 2),
                'class'   => $stu->class?->name ?? '-',
            ];
        }
        usort($rows, fn($a, $b) => $b['average'] <=> $a['average']);
        $rank = 0;
        foreach ($rows as $i => &$row) {
            if ($i > 0 && $row['average'] === $rows[$i - 1]['average']) $row['rank'] = $rows[$i - 1]['rank'];
            else { $rank = $i + 1; $row['rank'] = $rank; }
        }
        unset($row);

        $recipient = collect($rows)->first(fn($r) => $r['rank'] === $rankWanted);
        if (!$recipient) return redirect()->back()->with('error', 'Data peringkat belum tersedia.');

        $top3 = collect($rows)->filter(fn($r) => $r['rank'] <= 3)->values();
        $scopeLabel = 'Gabungan Semua Kelas';
        return view('dashboard.reports.bintang-kelas-piagam', compact('recipient', 'top3', 'school', 'activeAcademicYear', 'rankWanted', 'scopeLabel'));
    }

    /**
     * Helper to prepare consolidated Leger data with ranking and statistics.
     */
    protected function prepareLegerData(int $classId): array
    {
        $currentUser = Auth::user();
        $class = ClassModel::with([
            'school',
            'homeroomTeacher',
            'students.user',
            'teacherSubjectClasses.subject',
            'teacherSubjectClasses.assessments',
        ])->findOrFail($classId);

        if ($currentUser->role !== 'super_admin' && (int) $class->school_id !== (int) $currentUser->school_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk data leger kelas ini.');
        }

        $activeAcademicYear = AcademicYear::where('school_id', $class->school_id)
            ->where('is_active', true)
            ->first();

        // Extract unique subjects in class
        $subjects = $class->teacherSubjectClasses
            ->map(fn($tsc) => $tsc->subject)
            ->filter()
            ->unique('id')
            ->values();

        $gradeCalc = app(\App\Services\GradeCalculationService::class);

        $reportCards = ReportCard::where('class_id', $classId)
            ->when($activeAcademicYear, fn($q) => $q->where('academic_year_id', $activeAcademicYear->id))
            ->get()
            ->keyBy('student_id');

        $studentRows = [];
        foreach ($class->students as $student) {
            $scoresBySubject = [];
            $totalScore = 0;
            $scoredCount = 0;

            foreach ($class->teacherSubjectClasses as $tsc) {
                if (!$tsc->subject_id) continue;
                $score = $gradeCalc->calculateFinalScore($student->id, $tsc->id);
                $scoresBySubject[$tsc->subject_id] = $score;
                if ($score !== null) {
                    $totalScore += $score;
                    $scoredCount++;
                }
            }

            $avgScore = $scoredCount > 0 ? round($totalScore / $scoredCount, 2) : 0;
            $rc = $reportCards->get($student->id);

            $studentRows[] = [
                'student'       => $student,
                'scores'        => $scoresBySubject,
                'total_score'   => round($totalScore, 2),
                'average_score' => $avgScore,
                'sick'          => $rc?->final_attendance_sick ?? 0,
                'permission'    => $rc?->final_attendance_permission ?? 0,
                'alpha'         => $rc?->final_attendance_alpha ?? 0,
                'status'        => $rc?->is_locked ? 'Disahkan' : 'Draf',
            ];
        }

        // Sort descending by average score
        usort($studentRows, fn($a, $b) => $b['average_score'] <=> $a['average_score']);

        // Assign rank with tie handling
        foreach ($studentRows as $i => &$row) {
            if ($i > 0 && $row['average_score'] === $studentRows[$i - 1]['average_score']) {
                $row['rank'] = $studentRows[$i - 1]['rank'];
            } else {
                $row['rank'] = $i + 1;
            }
        }
        unset($row);

        // Calculate subject-level statistics
        $subjectStats = [];
        foreach ($subjects as $sub) {
            $validScores = [];
            foreach ($studentRows as $row) {
                $val = $row['scores'][$sub->id] ?? null;
                if ($val !== null && is_numeric($val)) {
                    $validScores[] = (float) $val;
                }
            }

            $count = count($validScores);
            $subjectStats[$sub->id] = [
                'average' => $count > 0 ? round(array_sum($validScores) / $count, 2) : '-',
                'highest' => $count > 0 ? round(max($validScores), 2) : '-',
                'lowest'  => $count > 0 ? round(min($validScores), 2) : '-',
            ];
        }

        $allAverages = array_filter(array_column($studentRows, 'average_score'), fn($v) => $v > 0);
        $overallStats = [
            'class_average'    => count($allAverages) > 0 ? round(array_sum($allAverages) / count($allAverages), 2) : 0,
            'highest_average'  => count($allAverages) > 0 ? max($allAverages) : 0,
            'lowest_average'   => count($allAverages) > 0 ? min($allAverages) : 0,
            'total_sick'       => array_sum(array_column($studentRows, 'sick')),
            'total_permission' => array_sum(array_column($studentRows, 'permission')),
            'total_alpha'      => array_sum(array_column($studentRows, 'alpha')),
            'total_students'   => count($studentRows),
        ];

        return [
            'class'              => $class,
            'activeAcademicYear' => $activeAcademicYear,
            'subjects'           => $subjects,
            'studentRows'        => $studentRows,
            'subjectStats'       => $subjectStats,
            'overallStats'       => $overallStats,
        ];
    }

    /**
     * Show interactive, printable Buku Leger Nilai view.
     */
    public function showLeger(Request $request, int $classId)
    {
        $data = $this->prepareLegerData($classId);
        return view('dashboard.reports.leger', $data);
    }

    /**
     * Leger peringkat (tanpa kolom mapel): ranking, akumulasi, rata-rata.
     */
    public function showLegerRanking(Request $request, int $classId)
    {
        $data = $this->prepareLegerData($classId);
        return view('dashboard.reports.leger-ranking', $data);
    }

    public function exportLegerRanking(Request $request, int $classId)
    {
        $data = $this->prepareLegerData($classId);
        $class = $data['class'];
        $studentRows = $data['studentRows'];
        $cleanClassName = preg_replace('/[^A-Za-z0-9_-]/', '_', $class->name);
        $filename = "Leger_Peringkat_{$cleanClassName}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($class, $studentRows) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, ['LEGER PERINGKAT KELAS ' . strtoupper($class->name)]);
            fputcsv($handle, []);
            fputcsv($handle, ['Peringkat', 'Nama Siswa', 'NIS', 'Akumulasi Nilai', 'Rata-Rata Nilai', 'Sakit', 'Izin', 'Alpha']);

            foreach ($studentRows as $row) {
                $total = round(collect($row['scores'] ?? [])->filter(fn($v) => is_numeric($v))->sum(), 2);
                fputcsv($handle, [
                    $row['rank'],
                    $row['student']->user->name ?? '-',
                    $row['student']->nis ?? '-',
                    $total,
                    $row['average_score'],
                    $row['sick'],
                    $row['permission'],
                    $row['alpha'],
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export consolidated Leger to CSV with UTF-8 BOM, subject stats & signatures.
     */
    public function exportLeger(Request $request, int $classId)
    {
        $data = $this->prepareLegerData($classId);
        $class = $data['class'];
        $activeAcademicYear = $data['activeAcademicYear'];
        $subjects = $data['subjects'];
        $studentRows = $data['studentRows'];
        $subjectStats = $data['subjectStats'];
        $overallStats = $data['overallStats'];

        $cleanClassName = preg_replace('/[^A-Za-z0-9_-]/', '_', $class->name);
        $filename = "Leger_Nilai_{$cleanClassName}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($class, $activeAcademicYear, $subjects, $studentRows, $subjectStats, $overallStats) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            // Header information
            fputcsv($handle, ['BUKU LEGER HASIL BELAJAR PESERTA DIDIK']);
            fputcsv($handle, ['Sekolah', $class->school->name ?? '-']);
            fputcsv($handle, ['NPSN', $class->school->npsn ?? '-']);
            fputcsv($handle, ['Kelas', $class->name]);
            fputcsv($handle, ['Wali Kelas', $class->homeroomTeacher->name ?? '-']);
            fputcsv($handle, ['Tahun Pelajaran', ($activeAcademicYear->name ?? '-') . ' - Semester ' . ($activeAcademicYear->semester ?? '-')]);
            fputcsv($handle, ['Tanggal Unduh', now()->translatedFormat('d F Y H:i')]);
            fputcsv($handle, []);

            // Table headers
            $colHeaders = ['Rank', 'NIS', 'NISN', 'Nama Siswa', 'Gender'];
            foreach ($subjects as $sub) {
                $colHeaders[] = $sub->name . ' (' . $sub->code . ')';
            }
            $colHeaders[] = 'Total Nilai';
            $colHeaders[] = 'Rata-Rata';
            $colHeaders[] = 'Sakit';
            $colHeaders[] = 'Izin';
            $colHeaders[] = 'Alpa';
            $colHeaders[] = 'Status Rapor';

            fputcsv($handle, $colHeaders);

            // Table rows
            foreach ($studentRows as $row) {
                $line = [
                    $row['rank'],
                    $row['student']->nis ?? '-',
                    $row['student']->nisn ?? '-',
                    $row['student']->user->name ?? '-',
                    $row['student']->gender ?? '-',
                ];

                foreach ($subjects as $sub) {
                    $score = $row['scores'][$sub->id] ?? null;
                    $line[] = $score !== null ? $score : '-';
                }

                $line[] = $row['total_score'];
                $line[] = $row['average_score'];
                $line[] = $row['sick'];
                $line[] = $row['permission'];
                $line[] = $row['alpha'];
                $line[] = $row['status'];

                fputcsv($handle, $line);
            }

            // Summary Statistics rows
            fputcsv($handle, []);
            fputcsv($handle, ['--- RINGKASAN STATISTIK KELAS ---']);

            // Rata-rata Kelas
            $avgLine = ['-', '-', '-', 'RATA-RATA KELAS', '-'];
            foreach ($subjects as $sub) {
                $avgLine[] = $subjectStats[$sub->id]['average'];
            }
            $avgLine[] = '-';
            $avgLine[] = $overallStats['class_average'];
            $avgLine[] = $overallStats['total_sick'];
            $avgLine[] = $overallStats['total_permission'];
            $avgLine[] = $overallStats['total_alpha'];
            $avgLine[] = '-';
            fputcsv($handle, $avgLine);

            // Nilai Tertinggi
            $maxLine = ['-', '-', '-', 'NILAI TERTINGGI', '-'];
            foreach ($subjects as $sub) {
                $maxLine[] = $subjectStats[$sub->id]['highest'];
            }
            $maxLine[] = '-';
            $maxLine[] = $overallStats['highest_average'];
            $maxLine[] = '-';
            $maxLine[] = '-';
            $maxLine[] = '-';
            $maxLine[] = '-';
            fputcsv($handle, $maxLine);

            // Nilai Terendah
            $minLine = ['-', '-', '-', 'NILAI TERENDAH', '-'];
            foreach ($subjects as $sub) {
                $minLine[] = $subjectStats[$sub->id]['lowest'];
            }
            $minLine[] = '-';
            $minLine[] = $overallStats['lowest_average'];
            $minLine[] = '-';
            $minLine[] = '-';
            $minLine[] = '-';
            $minLine[] = '-';
            fputcsv($handle, $minLine);

            // Signatures block
            fputcsv($handle, []);
            fputcsv($handle, ['', '', 'Mengetahui,', '', '', '', 'Ditetapkan di', $class->school->city ?? 'Tempat']);
            fputcsv($handle, ['', '', 'Kepala Sekolah,', '', '', '', 'Wali Kelas,', '']);
            fputcsv($handle, []);
            fputcsv($handle, []);
            fputcsv($handle, ['', '', $class->school->principal_name ?? '-', '', '', '', $class->homeroomTeacher->name ?? '-']);
            fputcsv($handle, ['', '', 'NIP. ' . ($class->school->principal_nip ?? '-'), '', '', '', 'NIP. ' . ($class->homeroomTeacher->nip ?? '-')]);

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
