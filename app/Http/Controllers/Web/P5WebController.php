<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\P5Project;
use App\Models\P5ProjectTarget;
use App\Models\P5Score;
use App\Models\P5StudentNote;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class P5WebController extends Controller
{
    /**
     * Resolves current school context (handles super admin context switch).
     */
    protected function getEffectiveSchoolId(): ?int
    {
        $user = Auth::user();
        if ($user->role === 'super_admin') {
            return session('superadmin_active_school_id')
                ? (int) session('superadmin_active_school_id')
                : (School::first()?->id ?? null);
        }
        return $user->school_id;
    }

    /**
     * Display list of P5 projects for the selected class.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $schoolId = $this->getEffectiveSchoolId();

        $classesQuery = ClassModel::where('school_id', $schoolId)->orderBy('grade_level')->orderBy('name');
        
        // If teacher is not admin, they might be homeroom or facilitator
        if ($user->role === 'teacher') {
            // allow access to all classes in their school, but highlight their homeroom class
        }
        $classes = $classesQuery->get();

        $selectedClassId = $request->query('class_id', $classes->first()?->id);
        $selectedClass = $classes->firstWhere('id', $selectedClassId) ?? $classes->first();

        $activeAcademicYear = AcademicYear::where('school_id', $schoolId)->where('is_active', true)->first()
            ?? AcademicYear::where('school_id', $schoolId)->orderByDesc('id')->first();

        $projects = collect();
        if ($selectedClass && $activeAcademicYear) {
            $projects = P5Project::with(['facilitator', 'targets.scores', 'class'])
                ->where('school_id', $schoolId)
                ->where('class_id', $selectedClass->id)
                ->where('academic_year_id', $activeAcademicYear->id)
                ->latest()
                ->get();
        }

        $teachers = User::where('school_id', $schoolId)->where('role', 'teacher')->orderBy('name')->get();

        return view('dashboard.p5.index', compact(
            'classes',
            'selectedClass',
            'activeAcademicYear',
            'projects',
            'teachers'
        ));
    }

    /**
     * Store a new P5 project.
     */
    public function store(Request $request)
    {
        $schoolId = $this->getEffectiveSchoolId();

        $validated = $request->validate([
            'class_id'       => [
                'required',
                Rule::exists('classes', 'id')->where(function ($query) use ($schoolId) {
                    $query->where('school_id', $schoolId)->whereNull('deleted_at');
                }),
            ],
            'theme'          => 'required|string|max:150',
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'facilitator_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(function ($query) use ($schoolId) {
                    $query->where('school_id', $schoolId)->where('role', 'teacher')->whereNull('deleted_at');
                }),
            ],
        ]);

        $activeAcademicYear = AcademicYear::where('school_id', $schoolId)->where('is_active', true)->first()
            ?? AcademicYear::where('school_id', $schoolId)->first();

        if (!$activeAcademicYear) {
            return redirect()->back()->with('error', 'Tahun pelajaran aktif belum dikonfigurasi.');
        }

        $project = P5Project::create([
            'school_id'        => $schoolId,
            'academic_year_id' => $activeAcademicYear->id,
            'class_id'         => $validated['class_id'],
            'theme'            => $validated['theme'],
            'title'            => $validated['title'],
            'description'      => $validated['description'] ?? null,
            'facilitator_id'   => $validated['facilitator_id'] ?? Auth::id(),
        ]);

        return redirect()->route('p5.show', $project->id)
            ->with('success', "Projek P5 '{$project->title}' berhasil dibuat. Silakan tambahkan target dimensi & sub-elemen.");
    }

    /**
     * Detail workspace for a P5 project (targets & grading matrix).
     */
    public function show(Request $request, int $id)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $project = P5Project::with([
            'class.students.user',
            'academicYear',
            'school',
            'facilitator',
            'targets.scores',
            'notes',
        ])->where('school_id', $schoolId)->findOrFail($id);

        $students = $project->class->students()->with('user')->orderBy('nis')->get();
        $targets = $project->targets;

        // Group scores by [target_id][student_id]
        $scoresMap = [];
        foreach ($targets as $target) {
            foreach ($target->scores as $score) {
                $scoresMap[$target->id][$score->student_id] = $score->predicate;
            }
        }

        // Map student notes [student_id] => notes
        $notesMap = [];
        foreach ($project->notes as $note) {
            $notesMap[$note->student_id] = $note->process_notes;
        }

        $teachers = User::where('school_id', $schoolId)->where('role', 'teacher')->orderBy('name')->get();

        return view('dashboard.p5.show', compact(
            'project',
            'students',
            'targets',
            'scoresMap',
            'notesMap',
            'teachers'
        ));
    }

    /**
     * Update P5 project information.
     */
    public function update(Request $request, int $id)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $project = P5Project::where('school_id', $schoolId)->findOrFail($id);

        $validated = $request->validate([
            'theme'          => 'required|string|max:150',
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'facilitator_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(function ($query) use ($schoolId) {
                    $query->where('school_id', $schoolId)->where('role', 'teacher')->whereNull('deleted_at');
                }),
            ],
        ]);

        $project->update($validated);

        return redirect()->back()->with('success', "Informasi projek P5 berhasil diperbarui.");
    }

    /**
     * Delete P5 project.
     */
    public function destroy(int $id)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $project = P5Project::where('school_id', $schoolId)->findOrFail($id);
        $projectTitle = $project->title;
        $classId = $project->class_id;

        $project->delete();

        return redirect()->route('p5.index', ['class_id' => $classId])
            ->with('success', "Projek P5 '{$projectTitle}' berhasil dihapus.");
    }

    /**
     * Add target dimension & sub-element to project.
     */
    public function storeTarget(Request $request, int $id)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $project = P5Project::where('school_id', $schoolId)->findOrFail($id);

        $validated = $request->validate([
            'dimension'   => 'required|string|max:150',
            'element'     => 'nullable|string|max:200',
            'sub_element' => 'required|string',
        ]);

        $project->targets()->create($validated);

        return redirect()->back()->with('success', 'Target capaian dimensi & sub-elemen P5 berhasil ditambahkan.');
    }

    /**
     * Remove target dimension from project.
     */
    public function destroyTarget(int $targetId)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $target = P5ProjectTarget::whereHas('project', function ($q) use ($schoolId) {
            $q->where('school_id', $schoolId);
        })->findOrFail($targetId);

        $target->delete();

        return redirect()->back()->with('success', 'Target sub-elemen berhasil dihapus.');
    }

    /**
     * Bulk save assessment scores (MB, SB, BSH, SAB) and student process notes.
     */
    public function saveScores(Request $request, int $id)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $project = P5Project::with('targets')->where('school_id', $schoolId)->findOrFail($id);

        $scoresData = $request->input('scores', []); // [target_id][student_id] => predicate
        $notesData = $request->input('notes', []);   // [student_id] => text

        $allowedStudentIds = $project->class
            ? $project->class->students()->pluck('id')->map(fn ($id) => (int) $id)->all()
            : [];

        $assertStudentAllowed = function ($studentId) use ($allowedStudentIds) {
            if (!in_array((int) $studentId, $allowedStudentIds, true)) {
                abort(403, 'Data penilaian memuat siswa yang tidak terdaftar pada kelas projek ini.');
            }
        };

        // Save scores
        foreach ($scoresData as $targetId => $studentScores) {
            // Verify target belongs to project
            if (!$project->targets->contains('id', $targetId)) {
                continue;
            }

            if (!is_array($studentScores)) {
                continue;
            }

            foreach ($studentScores as $studentId => $predicate) {
                $assertStudentAllowed($studentId);

                if (!in_array($predicate, ['MB', 'SB', 'BSH', 'SAB', null, ''])) {
                    continue;
                }

                if (empty($predicate)) {
                    P5Score::where('p5_project_target_id', $targetId)
                        ->where('student_id', $studentId)
                        ->delete();
                } else {
                    P5Score::updateOrCreate(
                        ['p5_project_target_id' => $targetId, 'student_id' => $studentId],
                        ['predicate' => $predicate]
                    );
                }
            }
        }

        // Save student process notes
        foreach ($notesData as $studentId => $processNotes) {
            $assertStudentAllowed($studentId);

            if (!empty(trim($processNotes ?? ''))) {
                P5StudentNote::updateOrCreate(
                    ['p5_project_id' => $project->id, 'student_id' => $studentId],
                    ['process_notes' => trim($processNotes)]
                );
            } else {
                P5StudentNote::where('p5_project_id', $project->id)
                    ->where('student_id', $studentId)
                    ->delete();
            }
        }

        return redirect()->back()->with('success', 'Penilaian asesmen dan catatan proses P5 berhasil disimpan.');
    }

    /**
     * Prepare data array for rendering single student P5 report card PDF.
     */
    protected function prepareStudentPdfData(P5Project $project, Student $student): array
    {
        $school = $project->school ?? School::find($project->school_id);
        $academicYear = $project->academicYear;
        $class = $project->class;
        $facilitator = $project->facilitator ?? $class->homeroomTeacher;

        $targets = $project->targets()->with(['scores' => function ($q) use ($student) {
            $q->where('student_id', $student->id);
        }])->get();

        $studentNote = P5StudentNote::where('p5_project_id', $project->id)
            ->where('student_id', $student->id)
            ->first();

        // Calculate Phase (Fase)
        $gradeLevel = (int) ($class->grade_level ?? 10);
        $phase = 'Fase E';
        if ($gradeLevel >= 11) {
            $phase = 'Fase F';
        } elseif ($gradeLevel >= 7 && $gradeLevel <= 9) {
            $phase = 'Fase D';
        } elseif ($gradeLevel >= 5) {
            $phase = 'Fase C';
        } elseif ($gradeLevel >= 3) {
            $phase = 'Fase B';
        } elseif ($gradeLevel >= 1) {
            $phase = 'Fase A';
        }

        return compact(
            'project',
            'student',
            'school',
            'academicYear',
            'class',
            'facilitator',
            'targets',
            'studentNote',
            'phase'
        );
    }

    /**
     * Download Kemendikbudristek P5 Report Card PDF for a single student.
     */
    public function downloadStudentPdf(int $projectId, int $studentId)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $project = P5Project::where('school_id', $schoolId)->findOrFail($projectId);
        $student = Student::with(['user', 'class'])->where('school_id', $schoolId)->findOrFail($studentId);

        if ($project->class_id && (int) $student->class_id !== (int) $project->class_id) {
            abort(403, 'Siswa tersebut tidak terdaftar pada kelas projek P5 ini.');
        }

        if (Auth::user()->role === 'student') {
            if ($student->user_id !== Auth::id()) {
                abort(403, 'Anda hanya dapat mengunduh dokumen rapor P5 milik Anda sendiri.');
            }
            if (!$student->is_cleared) {
                $notes = $student->clearance_notes ?: 'Harap menyelesaikan administrasi atau pengembalian buku di ruang Tata Usaha.';
                return redirect()->route('student.p5')->with('error', "Pengunduhan Rapor P5 ditangguhkan: {$notes}");
            }
        }

        $data = $this->prepareStudentPdfData($project, $student);
        $pdf = Pdf::loadView('pdf.p5-report-card', $data);

        $cleanStudentName = preg_replace('/[^A-Za-z0-9_-]/', '_', $student->user->name ?? 'Siswa');
        $cleanProjectTitle = preg_replace('/[^A-Za-z0-9_-]/', '_', substr($project->title, 0, 25));
        $filename = "Rapor_P5_{$cleanStudentName}_{$cleanProjectTitle}.pdf";

        return $pdf->download($filename);
    }

    /**
     * Download all students' P5 report cards in a single ZIP archive.
     */
    public function downloadClassZip(int $projectId)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $project = P5Project::with(['class.students.user'])->where('school_id', $schoolId)->findOrFail($projectId);

        $students = $project->class->students()->with('user')->orderBy('nis')->get();

        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada siswa yang terdaftar di kelas projek ini.');
        }

        $cleanClassName = preg_replace('/[^A-Za-z0-9_-]/', '_', $project->class->name);
        $cleanTitle = preg_replace('/[^A-Za-z0-9_-]/', '_', substr($project->title, 0, 20));
        $zipFileName = "Rapor_P5_{$cleanClassName}_{$cleanTitle}_" . now()->format('Ymd_His') . ".zip";
        $tempZipPath = storage_path('app/' . $zipFileName);

        $zip = new \ZipArchive();
        if ($zip->open($tempZipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Gagal membuat berkas ZIP arsip rapor P5.');
        }

        $filesToClean = [];

        foreach ($students as $student) {
            $data = $this->prepareStudentPdfData($project, $student);
            $pdf = Pdf::loadView('pdf.p5-report-card', $data);

            $cleanName = preg_replace('/[^A-Za-z0-9_-]/', '_', $student->user->name ?? 'Siswa');
            $nis = $student->nisn ?? $student->nis ?? 'NIS';
            $entryName = "Rapor_P5_{$nis}_{$cleanName}.pdf";

            $pdfContent = $pdf->output();
            $zip->addFromString($entryName, $pdfContent);
        }

        $zip->close();

        return response()->download($tempZipPath, $zipFileName, [
            'Content-Type' => 'application/zip',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Student Portal view for P5 projects.
     */
    public function studentP5Index()
    {
        $user = Auth::user();
        if ($user->role !== 'student') {
            abort(403);
        }

        $student = Student::where('user_id', $user->id)->firstOrFail();
        $projects = P5Project::with(['facilitator', 'targets.scores' => function ($q) use ($student) {
            $q->where('student_id', $student->id);
        }, 'notes' => function ($q) use ($student) {
            $q->where('student_id', $student->id);
        }, 'class', 'academicYear'])
            ->where('class_id', $student->class_id)
            ->latest()
            ->get();

        return view('student.p5-index', compact('student', 'projects'));
    }
}
