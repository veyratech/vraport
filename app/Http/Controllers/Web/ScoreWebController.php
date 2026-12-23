<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Assessment;
use App\Models\ClassModel;
use App\Models\ReportCard;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentScore;
use App\Models\TeacherSubjectClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ScoreWebController extends Controller
{
    /**
     * Resolve the school context for the current user.
     */
    protected function resolveSchoolId(): ?int
    {
        $user = Auth::user();

        if ($user->role === 'super_admin') {
            return session('superadmin_active_school_id')
                ? (int) session('superadmin_active_school_id')
                : null;
        }

        return $user->school_id ? (int) $user->school_id : null;
    }

    /**
     * Resolve the school that owns a teacher/subject/class assignment.
     */
    protected function tscSchoolId(TeacherSubjectClass $tsc): ?int
    {
        $schoolId = ClassModel::withoutGlobalScopes()
            ->whereKey($tsc->class_id)
            ->value('school_id');

        return $schoolId ? (int) $schoolId : null;
    }

    /**
     * Ensure the current user is allowed to manage this assignment.
     */
    protected function assertTscAccess(TeacherSubjectClass $tsc): void
    {
        $user = Auth::user();

        if ($user->role === 'super_admin') {
            $contextSchoolId = $this->resolveSchoolId();

            if ($contextSchoolId !== null && $this->tscSchoolId($tsc) !== $contextSchoolId) {
                abort(403, 'Anda tidak memiliki hak akses untuk penilaian sekolah lain.');
            }

            return;
        }

        if ($user->role === 'teacher') {
            if ((int) $tsc->teacher_id !== (int) $user->id) {
                abort(403, 'Anda tidak memiliki hak akses untuk penilaian mata pelajaran ini.');
            }

            return;
        }

        if ($this->tscSchoolId($tsc) !== (int) $user->school_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk penilaian sekolah lain.');
        }
    }

    /**
     * Resolve the active academic year for the school that owns an assignment.
     */
    protected function activeYearForTsc(TeacherSubjectClass $tsc): ?AcademicYear
    {
        $schoolId = $this->tscSchoolId($tsc);

        if (!$schoolId) {
            return null;
        }

        return AcademicYear::where('school_id', $schoolId)->where('is_active', true)->first()
            ?? AcademicYear::where('school_id', $schoolId)->orderByDesc('id')->first();
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. Classes Query
        $classesQuery = ClassModel::with('school')->orderBy('grade_level')->orderBy('name');
        if ($user->role === 'super_admin') {
            if ($request->filled('school_id')) {
                $classesQuery->where('school_id', $request->school_id);
            } elseif (!empty(session('superadmin_active_school_id'))) {
                $classesQuery->where('school_id', session('superadmin_active_school_id'));
            }
        } elseif ($user->role === 'teacher') {
            $classesQuery->whereHas('teacherSubjectClasses', function ($q) use ($user) {
                $q->where('teacher_id', $user->id);
            });
        }
        $classes = $classesQuery->get();

        $selectedClassId = $request->class_id ?? $classes->first()?->id;
        $selectedClass = $classes->firstWhere('id', $selectedClassId);

        $teacherSubjectClasses = collect();
        if ($selectedClassId) {
            $tsQuery = TeacherSubjectClass::with(['subject', 'teacher'])
                ->where('class_id', $selectedClassId);

            if ($user->role === 'teacher') {
                // If logged in as teacher, default to their assignments
                $tsQuery->where('teacher_id', $user->id);
            }

            $teacherSubjectClasses = $tsQuery->get();
        }

        $selectedTscId = $request->teacher_subject_class_id;
        $selectedTsc = $selectedTscId ? $teacherSubjectClasses->firstWhere('id', $selectedTscId) : null;
        if (!$selectedTsc) {
            $selectedTsc = $teacherSubjectClasses->first();
            $selectedTscId = $selectedTsc?->id;
        }

        $assessments = collect();
        $students = collect();
        $scoresMatrix = [];

        $activeYear = $selectedClass
            ? AcademicYear::where('school_id', $selectedClass->school_id)->where('is_active', true)->first()
            : null;
        $lockedStudentIds = collect();
        $isClassLocked = false;

        if ($selectedTscId && $selectedClassId) {
            $assessments = Assessment::where('teacher_subject_class_id', $selectedTscId)
                ->orderBy('id')
                ->get();

            $students = Student::with('user')
                ->where('class_id', $selectedClassId)
                ->get();

            // Load existing scores
            $scores = StudentScore::whereIn('assessment_id', $assessments->pluck('id'))
                ->whereIn('student_id', $students->pluck('id'))
                ->get();

            foreach ($scores as $score) {
                $scoresMatrix[$score->student_id][$score->assessment_id] = $score->score;
            }

            if ($activeYear) {
                $lockedReports = ReportCard::where('class_id', $selectedClassId)
                    ->where('academic_year_id', $activeYear->id)
                    ->where('is_locked', true)
                    ->get();

                $lockedStudentIds = $lockedReports->pluck('student_id');
                $isClassLocked = ($students->isNotEmpty() && $lockedStudentIds->count() >= $students->count());
            }
        }

        $schools = $user->role === 'super_admin' ? School::orderBy('name')->get() : collect();

        return view('dashboard.scores.index', compact(
            'classes',
            'selectedClass',
            'teacherSubjectClasses',
            'selectedTsc',
            'assessments',
            'students',
            'scoresMatrix',
            'schools',
            'isClassLocked',
            'lockedStudentIds'
        ));
    }

    public function storeAssessment(Request $request)
    {
        $validated = $request->validate([
            'teacher_subject_class_id' => 'required|exists:teacher_subject_classes,id',
            'title'                    => 'required|string|max:100',
            'type'                     => 'required|in:formative,sumative,uts,uas',
            'weight'                   => 'required|numeric|min:1|max:100',
        ]);

        $tsc = TeacherSubjectClass::with('class')->findOrFail($validated['teacher_subject_class_id']);
        $this->assertTscAccess($tsc);
        if (Auth::user()->role === 'teacher') {
            abort(403, 'Hanya admin sekolah yang dapat menambah kolom asesmen.');
        }

        // Buat asesmen untuk semua mapel (TSC) lintas semua kelas pada sekolah/tahun ajaran yang sama.
        $schoolId = $tsc->class?->school_id;
        $targets = TeacherSubjectClass::query()
            ->when($schoolId, function ($q) use ($schoolId) {
                $q->whereHas('class', function ($cq) use ($schoolId) {
                    $cq->where('school_id', $schoolId)->whereNull('deleted_at');
                });
            }, function ($q) use ($tsc) {
                $q->where('class_id', $tsc->class_id);
            })
            ->when($tsc->academic_year_id, fn($q) => $q->where('academic_year_id', $tsc->academic_year_id))
            ->get();

        $created = 0;
        foreach ($targets as $target) {
            $exists = Assessment::where('teacher_subject_class_id', $target->id)
                ->where('title', $validated['title'])
                ->where('type', $validated['type'])
                ->exists();
            if ($exists) continue;

            Assessment::create([
                'teacher_subject_class_id' => $target->id,
                'title'                    => $validated['title'],
                'type'                     => $validated['type'],
                'weight'                   => $validated['weight'],
            ]);
            $created++;
        }

        return redirect()->back()->with('success', "Asesmen '{$validated['title']}' berhasil ditambahkan ke {$created} mapel (lintas semua kelas).");
    }

    public function updateAssessment(Request $request, int $id)
    {
        $assessment = Assessment::with('teacherSubjectClass')->findOrFail($id);
        $this->assertTscAccess($assessment->teacherSubjectClass);
        if (Auth::user()->role === 'teacher') {
            abort(403, 'Hanya admin sekolah yang dapat mengubah asesmen.');
        }

        $validated = $request->validate([
            'title'  => 'required|string|max:100',
            'type'   => 'required|in:formative,sumative,uts,uas',
            'weight' => 'required|numeric|min:1|max:100',
        ]);

        $assessment->update($validated);

        return redirect()->back()->with('success', "Asesmen '{$assessment->title}' berhasil diperbarui!");
    }

    public function destroyAssessment(int $id)
    {
        $assessment = Assessment::with('teacherSubjectClass')->findOrFail($id);
        $this->assertTscAccess($assessment->teacherSubjectClass);
        if (Auth::user()->role === 'teacher') {
            abort(403, 'Hanya admin sekolah yang dapat menghapus asesmen.');
        }

        $title = $assessment->title;
        $assessment->delete();

        return redirect()->back()->with('success', "Asesmen '{$title}' berhasil dihapus.");
    }

    public function applyWeightPreset(Request $request, int $teacherSubjectClassId)
    {
        $tsc = TeacherSubjectClass::findOrFail($teacherSubjectClassId);
        $this->assertTscAccess($tsc);
        if (Auth::user()->role === 'teacher') {
            abort(403, 'Hanya admin sekolah yang dapat mengatur bobot asesmen.');
        }

        $preset = $request->validate([
            'preset' => 'required|in:balanced,merdeka_standard,summative_focus,equal',
        ])['preset'];

        $assessments = Assessment::where('teacher_subject_class_id', $teacherSubjectClassId)->get();
        if ($assessments->isEmpty()) {
            return redirect()->back()->with('error', 'Belum ada kolom asesmen yang dibuat untuk rombel ini.');
        }

        $formative = $assessments->where('type', 'formative');
        $summative = $assessments->whereIn('type', ['sumative', 'uts']);
        $sas = $assessments->where('type', 'uas');

        if ($preset === 'equal') {
            // Bobot Rata Sama
            $equalWeight = round(100 / $assessments->count(), 1);
            foreach ($assessments as $a) {
                $a->update(['weight' => $equalWeight]);
            }
        } elseif ($preset === 'balanced') {
            // 50% Formatif : 50% Sumatif (Termasuk SAS)
            $fCount = $formative->count();
            $sCount = $summative->count() + $sas->count();

            if ($fCount > 0) {
                $w = round(50 / $fCount, 1);
                foreach ($formative as $a) $a->update(['weight' => $w]);
            }
            if ($sCount > 0) {
                $w = round(50 / $sCount, 1);
                foreach ($summative as $a) $a->update(['weight' => $w]);
                foreach ($sas as $a) $a->update(['weight' => $w]);
            }
        } elseif ($preset === 'merdeka_standard') {
            // 30% Formatif : 40% Sumatif LM : 30% SAS (Standar Panduan Pembelajaran & Asesmen Kemdikbudristek)
            if ($formative->count() > 0) {
                $w = round(30 / $formative->count(), 1);
                foreach ($formative as $a) $a->update(['weight' => $w]);
            }
            if ($summative->count() > 0) {
                $w = round(40 / $summative->count(), 1);
                foreach ($summative as $a) $a->update(['weight' => $w]);
            }
            if ($sas->count() > 0) {
                $w = round(30 / $sas->count(), 1);
                foreach ($sas as $a) $a->update(['weight' => $w]);
            }
        } elseif ($preset === 'summative_focus') {
            // 20% Formatif : 50% Sumatif LM : 30% SAS
            if ($formative->count() > 0) {
                $w = round(20 / $formative->count(), 1);
                foreach ($formative as $a) $a->update(['weight' => $w]);
            }
            if ($summative->count() > 0) {
                $w = round(50 / $summative->count(), 1);
                foreach ($summative as $a) $a->update(['weight' => $w]);
            }
            if ($sas->count() > 0) {
                $w = round(30 / $sas->count(), 1);
                foreach ($sas as $a) $a->update(['weight' => $w]);
            }
        }

        // F15: distribusi ulang sisa ke bobot terbesar agar total = 100 (±0,1) —
        // koreksi *cotanganan* per suku petab tanpa mengubah rumus preset.
        $total = (float) $assessments->sum('weight');
        $diff  = round(100.0 - $total, 2);
        if ($diff !== 0 && $assessments->count() > 0) {
            $largest = $assessments->sortByDesc(function ($a) { return (float) $a->weight; })->first();
            $largest->update(['weight' => round((float) $largest->weight + $diff, 1)]);
        }

        return redirect()->back()->with('success', 'Preset pembobotan nilai asesmen Kurikulum Merdeka berhasil diterapkan!');
    }

    public function storeScores(Request $request)
    {
        $scores = $request->input('scores', []);

        if (empty($scores) || !is_array($scores)) {
            return redirect()->back()->with('info', 'Tidak ada data nilai yang dikirim.');
        }

        // Collect the assessments referenced by this submission.
        $assessmentIds = [];
        foreach ($scores as $assessmentScores) {
            if (is_array($assessmentScores)) {
                $assessmentIds = array_merge($assessmentIds, array_keys($assessmentScores));
            }
        }
        $assessmentIds = array_values(array_unique(array_map('intval', $assessmentIds)));

        if (empty($assessmentIds)) {
            return redirect()->back()->with('info', 'Tidak ada data nilai yang dikirim.');
        }

        $assessments = Assessment::with('teacherSubjectClass')
            ->whereIn('id', $assessmentIds)
            ->get()
            ->keyBy('id');

        if ($assessments->count() !== count($assessmentIds)) {
            abort(403, 'Data nilai memuat asesmen yang tidak valid.');
        }

        // Verify every assessment belongs to an assignment the user may manage.
        $classIds = collect();
        foreach ($assessments as $assessment) {
            $this->assertTscAccess($assessment->teacherSubjectClass);
            $classIds->push((int) $assessment->teacherSubjectClass->class_id);
        }
        $classIds = $classIds->unique()->values();

        // Only students enrolled in the assessed classes may receive scores.
        $allowedStudentIds = Student::withoutGlobalScopes()
            ->whereIn('class_id', $classIds->all())
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        foreach (array_keys($scores) as $studentId) {
            if (!in_array((int) $studentId, $allowedStudentIds, true)) {
                abort(403, 'Data nilai memuat siswa yang tidak terdaftar pada kelas tersebut.');
            }
        }

        // Resolve the active academic year per class school (multi-tenant safe).
        $classSchools = ClassModel::withoutGlobalScopes()
            ->whereIn('id', $classIds->all())
            ->pluck('school_id', 'id');

        $activeYears = AcademicYear::withoutGlobalScopes()
            ->whereIn('school_id', $classSchools->filter()->unique()->values()->all())
            ->where('is_active', true)
            ->pluck('id', 'school_id');

        $lockedStudentIds = [];
        foreach ($classIds as $classId) {
            $yearId = $activeYears->get($classSchools->get($classId));
            if (!$yearId) {
                continue;
            }

            $lockedStudentIds = array_merge($lockedStudentIds, ReportCard::withoutGlobalScopes()
                ->where('class_id', $classId)
                ->where('academic_year_id', $yearId)
                ->where('is_locked', true)
                ->pluck('student_id')
                ->all());
        }
        $lockedStudentIds = array_map('intval', array_unique($lockedStudentIds));

        if (!empty($lockedStudentIds) && count($lockedStudentIds) === count($scores)) {
            return redirect()->back()->with('error', 'Gagal menyimpan: Seluruh rapor siswa di kelas ini telah DIKUNCI oleh Wali Kelas. Buka kunci rapor terlebih dahulu untuk mengubah nilai.');
        }

        $skippedCount = 0;
        DB::transaction(function () use ($scores, $lockedStudentIds, &$skippedCount) {
            foreach ($scores as $studentId => $assessmentScores) {
                if (in_array((int) $studentId, $lockedStudentIds, true)) {
                    $skippedCount++;
                    continue;
                }

                if (!is_array($assessmentScores)) {
                    continue;
                }

                foreach ($assessmentScores as $assessmentId => $value) {
                    if ($value === null || $value === '') {
                        StudentScore::where('assessment_id', $assessmentId)
                            ->where('student_id', $studentId)
                            ->delete();
                    } else {
                        StudentScore::updateOrCreate(
                            [
                                'assessment_id' => $assessmentId,
                                'student_id'    => $studentId,
                            ],
                            [
                                'score' => min(100, max(0, (float) $value)),
                            ]
                        );
                    }
                }
            }
        });

        if ($skippedCount > 0) {
            return redirect()->back()->with('warning', "Nilai berhasil disimpan, namun terdapat {$skippedCount} siswa yang tidak diubah karena rapornya telah dikunci.");
        }

        return redirect()->back()->with('success', 'Nilai siswa berhasil disimpan!');
    }

    public function downloadTemplate(int $teacherSubjectClassId)
    {
        $tsc = TeacherSubjectClass::with(['class.students.user', 'subject', 'assessments'])->findOrFail($teacherSubjectClassId);
        $this->assertTscAccess($tsc);

        // Get assessments for this class & subject
        $assessments = Assessment::where('teacher_subject_class_id', $tsc->id)->orderBy('id')->get();

        // If no assessments yet, create standard default assessments for convenience
        if ($assessments->isEmpty()) {
            $defaultAssessments = [
                ['title' => 'Formatif 1 (TP 1)', 'type' => 'formative', 'weight' => 20],
                ['title' => 'Formatif 2 (TP 2)', 'type' => 'formative', 'weight' => 20],
                ['title' => 'Sumatif Lingkup Materi', 'type' => 'sumative', 'weight' => 30],
                ['title' => 'Sumatif Akhir Semester (SAS)', 'type' => 'uas', 'weight' => 30],
            ];

            foreach ($defaultAssessments as $def) {
                Assessment::create([
                    'teacher_subject_class_id' => $tsc->id,
                    'title'                    => $def['title'],
                    'type'                     => $def['type'],
                    'weight'                   => $def['weight'],
                ]);
            }

            $assessments = Assessment::where('teacher_subject_class_id', $tsc->id)->orderBy('id')->get();
        }

        $students = Student::with('user')
            ->where('class_id', $tsc->class_id)
            ->orderBy('nis')
            ->get();

        $scores = StudentScore::whereIn('assessment_id', $assessments->pluck('id'))
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->groupBy('student_id');

        $cleanSubjectName = Str::slug($tsc->subject->name ?? 'Mapel', '_');
        $cleanClassName   = Str::slug($tsc->class->name ?? 'Kelas', '_');
        $filename = "Format_Nilai_{$cleanSubjectName}_{$cleanClassName}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($assessments, $students, $scores) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            // Column Header
            $colHeader = ['nis', 'nisn', 'nama'];
            foreach ($assessments as $a) {
                $colHeader[] = 'asesmen_' . $a->id . '_' . Str::slug($a->title, '_');
            }
            fputcsv($handle, $colHeader);

            // Student Rows
            foreach ($students as $student) {
                $row = [
                    $student->nis,
                    $student->nisn,
                    $student->user->name ?? '',
                ];

                $studentScores = $scores->get($student->id, collect())->keyBy('assessment_id');

                foreach ($assessments as $a) {
                    $scoreObj = $studentScores->get($a->id);
                    $row[] = $scoreObj ? $scoreObj->score : '';
                }

                fputcsv($handle, $row);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importScores(Request $request)
    {
        $request->validate([
            'file'                     => 'required|file|mimes:csv,txt|max:5120',
            'teacher_subject_class_id' => 'required|exists:teacher_subject_classes,id',
        ]);

        $tsc = TeacherSubjectClass::with('class')->findOrFail($request->teacher_subject_class_id);
        $this->assertTscAccess($tsc);

        $file = $request->file('file');
        $filePath = $file->getRealPath();

        $content = file_get_contents($filePath);
        $bom = pack('H*','EFBBBF');
        $content = preg_replace("/^$bom/", '', $content);

        $lines = preg_split('/\r\n|\r|\n/', trim($content));
        if (empty($lines)) {
            return redirect()->back()->with('error', 'File CSV penilaian kosong atau tidak valid.');
        }

        $firstLine = $lines[0];
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $header = str_getcsv(array_shift($lines), $delimiter);
        $header = array_map(fn($h) => strtolower(trim($h)), $header);

        $assessmentMap = []; // index => assessment_id
        $validAssessments = Assessment::where('teacher_subject_class_id', $tsc->id)->get()->keyBy('id');

        foreach ($header as $index => $colName) {
            if (preg_match('/(?:asesmen|assessment)_(\d+)/', $colName, $matches)) {
                $assessmentId = (int) $matches[1];
                if ($validAssessments->has($assessmentId)) {
                    $assessmentMap[$index] = $assessmentId;
                }
            }
        }

        // Fallback: match by title
        if (empty($assessmentMap)) {
            foreach ($header as $index => $colName) {
                if (in_array($colName, ['nis', 'nisn', 'nama', 'nama_siswa', 'no'])) continue;
                foreach ($validAssessments as $a) {
                    if (str_contains(strtolower($colName), strtolower($a->title)) || str_contains(strtolower($a->title), strtolower($colName))) {
                        $assessmentMap[$index] = $a->id;
                        break;
                    }
                }
            }
        }

        if (empty($assessmentMap)) {
            return redirect()->back()->with('error', 'Tidak ditemukan kolom asesmen yang cocok pada file CSV. Pastikan Anda menggunakan file format yang diunduh dari tombol "Unduh Template CSV".');
        }

        $students = Student::where('class_id', $tsc->class_id)->get()->keyBy('nis');
        $studentsByNisn = Student::where('class_id', $tsc->class_id)->get()->keyBy('nisn');

        $activeYear = $this->activeYearForTsc($tsc);
        $lockedStudentIds = [];
        if ($activeYear) {
            $lockedStudentIds = ReportCard::where('class_id', $tsc->class_id)
                ->where('academic_year_id', $activeYear->id)
                ->where('is_locked', true)
                ->pluck('student_id')
                ->toArray();
        }

        if (!empty($lockedStudentIds) && count($lockedStudentIds) >= $students->count() && $students->count() > 0) {
            return redirect()->back()->with('error', "Gagal mengimpor nilai: Seluruh rapor pada rombel '{$tsc->class->name}' sudah berstatus DIKUNCI (" . count($lockedStudentIds) . " siswa). Silakan minta Wali Kelas membuka kunci rapor terlebih dahulu untuk memperbarui nilai.");
        }

        $nisIndex  = array_search('nis', $header);
        $nisnIndex = array_search('nisn', $header);

        $importedStudents = 0;
        $savedScoreEntries = 0;
        $skippedLockedCount = 0;

        DB::beginTransaction();
        try {
            foreach ($lines as $line) {
                if (empty(trim($line))) continue;

                $row = str_getcsv($line, $delimiter);
                if (count($row) < 2) continue;

                $nis  = ($nisIndex !== false && isset($row[$nisIndex])) ? trim($row[$nisIndex]) : '';
                $nisn = ($nisnIndex !== false && isset($row[$nisnIndex])) ? trim($row[$nisnIndex]) : '';

                $student = null;
                if (!empty($nis) && $students->has($nis)) {
                    $student = $students->get($nis);
                } elseif (!empty($nisn) && $studentsByNisn->has($nisn)) {
                    $student = $studentsByNisn->get($nisn);
                }

                if (!$student) continue;

                if (in_array($student->id, $lockedStudentIds)) {
                    $skippedLockedCount++;
                    continue;
                }

                $hasUpdated = false;
                foreach ($assessmentMap as $colIndex => $assessmentId) {
                    if (!isset($row[$colIndex])) continue;
                    $val = trim($row[$colIndex]);

                    // Convert comma decimal e.g. "85,5" to "85.5"
                    $val = str_replace(',', '.', $val);

                    if ($val === '') {
                        StudentScore::where('assessment_id', $assessmentId)
                            ->where('student_id', $student->id)
                            ->delete();
                    } elseif (is_numeric($val)) {
                        $scoreFloat = min(100, max(0, (float) $val));
                        StudentScore::updateOrCreate(
                            [
                                'assessment_id' => $assessmentId,
                                'student_id'    => $student->id,
                            ],
                            [
                                'score' => $scoreFloat,
                            ]
                        );
                        $savedScoreEntries++;
                        $hasUpdated = true;
                    }
                }

                if ($hasUpdated) {
                    $importedStudents++;
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error($e);
            return redirect()->back()->with('error', 'Gagal memproses import nilai. Coba periksa file dan ulangi.');
        }

        $message = "Proses import nilai selesai! Berhasil menyimpan {$savedScoreEntries} entri nilai untuk {$importedStudents} siswa.";
        if ($skippedLockedCount > 0) {
            $message .= " Catatan: {$skippedLockedCount} siswa dilewati karena rapornya sudah berstatus dikunci.";
        }

        return redirect()->back()->with('success', $message);
    }
}
