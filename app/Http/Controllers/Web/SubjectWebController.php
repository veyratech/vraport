<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ActivityLog;
use App\Models\ClassModel;
use App\Models\School;
use App\Models\Subject;
use App\Models\TeacherSubjectClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class SubjectWebController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = Auth::user();

        // 1. Subjects Query
        $query = Subject::with(['school'])->withCount('teacherSubjectClasses');

        if ($currentUser->role === 'super_admin' && $request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $subjects = $query->orderBy('name')->paginate(15)->withQueryString();

        $statsQuery = Subject::query();
        if ($currentUser->role === 'super_admin' && $request->filled('school_id')) {
            $statsQuery->where('school_id', $request->school_id);
        }

        $stats = [
            'total'     => (clone $statsQuery)->count(),
            'wajib'     => (clone $statsQuery)->where('category', 'wajib')->count(),
            'pilihan'   => (clone $statsQuery)->where('category', 'pilihan')->count(),
            'mulok'     => (clone $statsQuery)->where('category', 'muatan_lokal')->count(),
        ];

        // 2. Plotting / Assignments Query
        $assignmentsQuery = TeacherSubjectClass::with(['teacher.school', 'subject', 'class.school', 'academicYear']);
        if ($currentUser->role !== 'super_admin' && !empty($currentUser->school_id)) {
            $assignmentsQuery->whereHas('class', function ($q) use ($currentUser) {
                $q->where('school_id', $currentUser->school_id);
            });
        } elseif (!empty(session('superadmin_active_school_id'))) {
            $activeSchoolId = session('superadmin_active_school_id');
            $assignmentsQuery->whereHas('class', function ($q) use ($activeSchoolId) {
                $q->where('school_id', $activeSchoolId);
            });
        } elseif ($currentUser->role === 'super_admin' && $request->filled('school_id')) {
            $filterSchId = $request->school_id;
            $assignmentsQuery->whereHas('class', function ($q) use ($filterSchId) {
                $q->where('school_id', $filterSchId);
            });
        }

        if ($request->filled('filter_class_id')) {
            $assignmentsQuery->where('class_id', $request->filter_class_id);
        }
        if ($request->filled('filter_teacher_id')) {
            $assignmentsQuery->where('teacher_id', $request->filter_teacher_id);
        }

        $assignments = $assignmentsQuery->latest()->get();

        // 3. Dropdown Options for Assignment Modal
        $teachersQuery = User::with('school')->whereIn('role', ['teacher', 'school_admin']);
        if ($currentUser->role !== 'super_admin' && !empty($currentUser->school_id)) {
            $teachersQuery->where('school_id', $currentUser->school_id);
        } elseif (!empty(session('superadmin_active_school_id'))) {
            $teachersQuery->where('school_id', session('superadmin_active_school_id'));
        }
        $teachers = $teachersQuery->orderBy('name')->get();

        $classesQuery = ClassModel::with('school')->orderBy('grade_level')->orderBy('name');
        if ($currentUser->role !== 'super_admin' && !empty($currentUser->school_id)) {
            $classesQuery->where('school_id', $currentUser->school_id);
        } elseif (!empty(session('superadmin_active_school_id'))) {
            $classesQuery->where('school_id', session('superadmin_active_school_id'));
        }
        $classes = $classesQuery->get();

        $allSubjects = Subject::orderBy('name')->get();
        $academicYears = AcademicYear::orderByDesc('name')->get();
        $activeYear = $academicYears->firstWhere('is_active', true);
        $schools = $currentUser->role === 'super_admin' ? \App\Models\School::orderBy('name')->get() : collect();

        return view('dashboard.subjects.index', compact(
            'subjects',
            'stats',
            'assignments',
            'teachers',
            'classes',
            'allSubjects',
            'academicYears',
            'activeYear',
            'schools'
        ));
    }

    public function store(Request $request)
    {
        $currentUser = Auth::user();
        $validated = $request->validate([
            'code'      => 'required|string|max:20',
            'name'      => 'required|string|max:255',
            'category'  => ['required', Rule::in(['wajib', 'pilihan', 'muatan_lokal'])],
            'school_id' => 'nullable|exists:schools,id',
        ]);

        if ($currentUser->role === 'super_admin') {
            $validated['school_id'] = $validated['school_id'] ?? session('superadmin_active_school_id') ?? \App\Models\School::first()?->id;
        } else {
            $validated['school_id'] = $currentUser->school_id;
        }

        if (empty($validated['school_id'])) {
            return redirect()->route('subjects.index')
                ->with('error', 'Akun Anda belum terhubung ke sekolah mana pun. Hubungi administrator.');
        }

        $subject = Subject::create($validated);

        return redirect()->route('subjects.index')->with(
            'success',
            "Mata Pelajaran '{$subject->name}' ({$subject->code}) berhasil ditambahkan!"
        );
    }

    protected function resolveSchoolId(?ClassModel $class = null): ?int
    {
        $currentUser = Auth::user();

        if ($currentUser->role === 'super_admin') {
            return session('superadmin_active_school_id')
                ? (int) session('superadmin_active_school_id')
                : ($class?->school_id ? (int) $class->school_id : null);
        }

        return $currentUser->school_id ? (int) $currentUser->school_id : null;
    }

    public function assignTeacher(Request $request)
    {
        $validated = $request->validate([
            'teacher_id'       => 'required|integer',
            'subject_id'       => 'required|integer',
            'class_id'         => 'required', // integer id or "all"
            'academic_year_id' => 'nullable|integer',
        ]);

        $isAllClasses = (string) $validated['class_id'] === 'all';

        $class = null;
        if (!$isAllClasses) {
            $class = ClassModel::withoutGlobalScopes()->whereNull('deleted_at')->find((int) $validated['class_id']);
            if (!$class) {
                return redirect()->route('subjects.index', ['tab' => 'assignments'])
                    ->withErrors(['class_id' => 'Kelas yang dipilih tidak ditemukan.']);
            }
        }

        $schoolId = $isAllClasses ? $this->resolveSchoolId(null) : $this->resolveSchoolId($class);

        if (!$isAllClasses && (!$schoolId || (int) $class->school_id !== $schoolId)) {
            abort(403, 'Kelas yang dipilih bukan milik sekolah ini.');
        }

        if ($isAllClasses && !$schoolId) {
            return redirect()->route('subjects.index', ['tab' => 'assignments'])
                ->withErrors(['class_id' => 'Pilih konteks sekolah dulu sebelum menugaskan ke semua kelas.']);
        }

        $teacher = User::withoutGlobalScopes()->whereNull('deleted_at')->find($validated['teacher_id']);

        if (!$teacher || (int) $teacher->school_id !== $schoolId || !in_array($teacher->role, ['teacher', 'school_admin'], true)) {
            return redirect()->route('subjects.index', ['tab' => 'assignments'])
                ->withErrors(['teacher_id' => 'Guru yang dipilih tidak terdaftar pada sekolah ini.']);
        }

        $subject = Subject::withoutGlobalScopes()->whereNull('deleted_at')->find($validated['subject_id']);

        if (!$subject || (int) $subject->school_id !== $schoolId) {
            return redirect()->route('subjects.index', ['tab' => 'assignments'])
                ->withErrors(['subject_id' => 'Mata pelajaran yang dipilih bukan milik sekolah ini.']);
        }

        $academicYearId = $validated['academic_year_id'] ?? null;

        if ($academicYearId) {
            $academicYear = AcademicYear::withoutGlobalScopes()->whereNull('deleted_at')->find($academicYearId);

            if (!$academicYear || (int) $academicYear->school_id !== $schoolId) {
                return redirect()->route('subjects.index', ['tab' => 'assignments'])
                    ->withErrors(['academic_year_id' => 'Tahun pelajaran yang dipilih bukan milik sekolah ini.']);
            }
        } else {
            $academicYearId = AcademicYear::withoutGlobalScopes()
                ->where('school_id', $schoolId)
                ->whereNull('deleted_at')
                ->where('is_active', true)
                ->value('id')
                ?? AcademicYear::withoutGlobalScopes()
                    ->where('school_id', $schoolId)
                    ->whereNull('deleted_at')
                    ->orderByDesc('id')
                    ->value('id');
        }

        if (!$academicYearId) {
            return redirect()->route('subjects.index', ['tab' => 'assignments'])
                ->withErrors(['academic_year_id' => 'Belum ada tahun pelajaran pada sekolah ini.']);
        }

        if ($isAllClasses) {
            $classes = ClassModel::withoutGlobalScopes()
                ->whereNull('deleted_at')
                ->where('school_id', $schoolId)
                ->orderBy('grade_level')
                ->orderBy('name')
                ->get();

            if ($classes->isEmpty()) {
                return redirect()->route('subjects.index', ['tab' => 'assignments'])->with('error', 'Belum ada kelas pada sekolah ini.');
            }

            $created = 0;
            $skipped = 0;
            foreach ($classes as $c) {
                $exists = TeacherSubjectClass::where('subject_id', $validated['subject_id'])
                    ->where('class_id', $c->id)
                    ->where('academic_year_id', $academicYearId)
                    ->exists();
                if ($exists) { $skipped++; continue; }

                TeacherSubjectClass::create([
                    'teacher_id'       => $validated['teacher_id'],
                    'subject_id'       => $validated['subject_id'],
                    'class_id'         => $c->id,
                    'academic_year_id' => $academicYearId,
                ]);
                $created++;
            }

            ActivityLog::record(
                'assign_teacher',
                "Guru '{$teacher->name}' ditugaskan mengajar mapel '{$subject->name}' ke semua kelas ({$created} kelas baru, {$skipped} sudah ada).",
                $schoolId
            );

            return redirect()->route('subjects.index', ['tab' => 'assignments'])->with(
                'success',
                "Penugasan semua kelas berhasil: {$teacher->name} mengampu {$subject->name} pada {$created} kelas." . ($skipped > 0 ? " {$skipped} kelas dilewati karena sudah ada penugasan." : '')
            );
        }

        // F14: Cek duplikat berdasarkan subjek+kelas+tahun — bukan per guru.
        // (Jika sudah ada, jawab "mapel sudah ditugaskan", biar 1 mapel/kels.)
        $exists = TeacherSubjectClass::where('subject_id', $validated['subject_id'])
            ->where('class_id', $class->id)
            ->where('academic_year_id', $academicYearId)
            ->exists();

        if ($exists) {
            return redirect()->route('subjects.index', ['tab' => 'assignments'])->with(
                'error',
                'Mata pelajaran ini sudah ditugaskan pada kelas rombel ini (subjek sama ditugaskan ke rombel bisa berdampingan hanya di level DB).'
            );
        }

        TeacherSubjectClass::create([
            'teacher_id'       => $validated['teacher_id'],
            'subject_id'       => $validated['subject_id'],
            'class_id'         => $class->id,
            'academic_year_id' => $academicYearId,
        ]);

        ActivityLog::record(
            'assign_teacher',
            "Guru '{$teacher->name}' ditugaskan mengajar mapel '{$subject->name}' di kelas '{$class->name}'.",
            $schoolId
        );

        return redirect()->route('subjects.index', ['tab' => 'assignments'])->with(
            'success',
            "Penugasan berhasil: {$teacher->name} mengampu {$subject->name} di {$class->name}."
        );
    }

    public function unassignTeacher(int $id)
    {
        $currentUser = Auth::user();
        $assignment = TeacherSubjectClass::with(['teacher', 'subject', 'class'])->findOrFail($id);
        $class = ClassModel::withoutGlobalScopes()->find($assignment->class_id);
        $schoolId = $class?->school_id ? (int) $class->school_id : null;

        if ($currentUser->role === 'super_admin') {
            $contextSchoolId = session('superadmin_active_school_id')
                ? (int) session('superadmin_active_school_id')
                : null;

            if ($contextSchoolId !== null && $schoolId !== $contextSchoolId) {
                abort(403, 'Anda tidak memiliki hak akses untuk penugasan sekolah lain.');
            }
        } elseif ($schoolId !== (int) $currentUser->school_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk penugasan sekolah lain.');
        }

        $desc = "Penugasan guru '{$assignment->teacher?->name}' di kelas '{$assignment->class?->name}' berhasil dibatalkan.";
        $assignment->delete();

        ActivityLog::record('unassign_teacher', $desc, $schoolId);

        return redirect()->route('subjects.index', ['tab' => 'assignments'])->with('success', $desc);
    }

    public function update(Request $request, int $id)
    {
        $currentUser = Auth::user();
        $subject = Subject::findOrFail($id);

        $validated = $request->validate([
            'code'      => 'required|string|max:20',
            'name'      => 'required|string|max:255',
            'category'  => ['required', Rule::in(['wajib', 'pilihan', 'muatan_lokal'])],
            'school_id' => 'nullable|exists:schools,id',
        ]);

        if ($currentUser->role === 'super_admin' && !empty($validated['school_id'])) {
            $subject->school_id = $validated['school_id'];
        }

        // Non-super-admin users may never move a subject to another school.
        unset($validated['school_id']);

        $subject->update($validated);

        return redirect()->route('subjects.index')->with(
            'success',
            "Mata Pelajaran '{$subject->name}' berhasil diperbarui."
        );
    }

    public function destroy(int $id)
    {
        $subject = Subject::findOrFail($id);
        $name = $subject->name;
        $subject->delete();

        return redirect()->route('subjects.index')->with(
            'success',
            "Mata Pelajaran '{$name}' telah dihapus."
        );
    }

    public function destroyAll(Request $request)
    {
        $currentUser = Auth::user();
        $query = Subject::query();

        if ($currentUser->role !== 'super_admin') {
            $query->where('school_id', $currentUser->school_id);
        }

        $count = $query->count();
        if ($count === 0) {
            return redirect()->route('subjects.index')->with('error', 'Tidak ada data mata pelajaran untuk dihapus.');
        }

        $query->delete();

        return redirect()->route('subjects.index')->with(
            'success',
            "Seluruh data mata pelajaran ({$count} mapel) berhasil dikosongkan."
        );
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'exists:subjects,id',
        ]);

        $currentUser = Auth::user();
        $query = Subject::whereIn('id', $validated['ids']);

        if ($currentUser->role !== 'super_admin') {
            $query->where('school_id', $currentUser->school_id);
        }

        $deletedCount = $query->delete();

        return redirect()->route('subjects.index')->with(
            'success',
            "Sebanyak {$deletedCount} mata pelajaran terpilih berhasil dihapus."
        );
    }

    public function downloadTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Mapel');

        $headers = ['kode', 'nama', 'kategori', 'kkm'];
        $rows = [
            ['MTK', 'Matematika', 'wajib', '75'],
            ['BIN', 'Bahasa Indonesia', 'wajib', '75'],
            ['BJR', 'Bahasa Jawa', 'muatan_lokal', '70'],
        ];

        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . '1', $h);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }
        $sheet->getStyle('A1:D1')->getFont()->setBold(true);

        $rowNum = 2;
        foreach ($rows as $row) {
            $col = 'A';
            foreach ($row as $value) {
                $sheet->setCellValue($col . $rowNum, $value);
                $col++;
            }
            $rowNum++;
        }

        $filename = 'template_import_mapel.xlsx';
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file'      => 'required|file|mimes:csv,txt,xlsx,xls|max:5120',
            'school_id' => 'nullable|exists:schools,id',
        ]);

        $file = $request->file('file');
        $extension = strtolower((string) $file->getClientOriginalExtension());

        $header = [];
        $rows = [];

        if (in_array($extension, ['xlsx', 'xls'], true)) {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $allRows = $sheet->toArray(null, true, true, true);
            if (empty($allRows)) {
                return redirect()->route('subjects.index')->with('error', 'File Excel kosong atau tidak valid.');
            }
            $first = array_shift($allRows);
            $header = array_map(fn($h) => strtolower(trim((string) $h)), array_values($first));
            foreach ($allRows as $r) {
                $rows[] = array_values($r);
            }
        } else {
            $content = file_get_contents($file->getRealPath());
            $bom = pack('H*', 'EFBBBF');
            $content = preg_replace("/^$bom/", '', $content);
            $lines = preg_split('/\r\n|\r|\n/', trim($content));
            if (empty($lines)) {
                return redirect()->route('subjects.index')->with('error', 'File CSV kosong atau tidak valid.');
            }
            $firstLine = $lines[0];
            $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
            $header = str_getcsv(array_shift($lines), $delimiter);
            $header = array_map(fn($h) => strtolower(trim((string) $h)), $header);
            foreach ($lines as $line) {
                if (trim($line) === '') continue;
                $rows[] = str_getcsv($line, $delimiter);
            }
        }

        $currentUser = Auth::user();
        $schoolId = $currentUser->school_id;
        if ($currentUser->role === 'super_admin') {
            $schoolId = $request->input('school_id') ?? session('superadmin_active_school_id') ?? School::first()?->id;
        }

        $imported = 0;
        $skipped = 0;

        try {
            foreach ($rows as $row) {
                if (!is_array($row)) {
                    continue;
                }

                // Skip fully empty rows
                $nonEmpty = array_filter($row, fn($v) => trim((string) $v) !== '');
                if (empty($nonEmpty)) {
                    continue;
                }

                if (count($row) < 2) {
                    continue;
                }

                $data = [];
                foreach ($header as $index => $colName) {
                    $data[$colName] = isset($row[$index]) ? trim((string) $row[$index]) : '';
                }

                $code = trim((string) ($data['kode'] ?? $data['code'] ?? ''));
                $name = trim((string) ($data['nama'] ?? $data['name'] ?? ''));
                $category = strtolower(trim((string) ($data['kategori'] ?? $data['category'] ?? 'wajib')));
                $kkmRaw = trim((string) ($data['kkm'] ?? ''));

                $categoryMap = [
                    'wajib' => 'wajib',
                    'pilihan' => 'pilihan',
                    'muatan_lokal' => 'muatan_lokal',
                    'muatan lokal' => 'muatan_lokal',
                    'mulok' => 'muatan_lokal',
                ];
                $category = $categoryMap[$category] ?? 'wajib';

                if ($name === '') {
                    $skipped++;
                    continue;
                }

                if ($code === '') {
                    $code = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 10));
                    if ($code === '') {
                        $code = 'MAPEL' . random_int(100, 999);
                    }
                }

                $existing = Subject::withoutGlobalScopes()->withTrashed()
                    ->where(function ($q) use ($schoolId, $code, $name) {
                        $q->where('code', $code)
                          ->orWhere(function ($q2) use ($schoolId, $name) {
                              $q2->where('school_id', $schoolId)->where('name', $name);
                          });
                    })
                    ->first();

                if ($existing) {
                    if ($existing->trashed()) {
                        $existing->restore();
                        $payload = [
                            'school_id' => $schoolId,
                            'code'      => $code,
                            'name'      => $name,
                            'category'  => $category,
                        ];
                        if ($kkmRaw !== '' && is_numeric($kkmRaw) && \Illuminate\Support\Facades\Schema::hasColumn('subjects', 'kkm')) {
                            $payload['kkm'] = (int) $kkmRaw;
                        }
                        $existing->forceFill($payload)->save();
                        $imported++;
                    } else {
                        $skipped++;
                    }
                    continue;
                }

                $payload = [
                    'school_id' => $schoolId,
                    'code'      => $code,
                    'name'      => $name,
                    'category'  => $category,
                ];

                // Simpan KKM jika kolom tersedia di tabel.
                if ($kkmRaw !== '' && is_numeric($kkmRaw) && \Illuminate\Support\Facades\Schema::hasColumn('subjects', 'kkm')) {
                    $payload['kkm'] = (int) $kkmRaw;
                }

                try {
                    Subject::create($payload);
                    $imported++;
                } catch (\Illuminate\Database\QueryException $e) {
                    // Skip duplicates caused by DB unique constraints (e.g. global code unique).
                    if ((string) $e->getCode() === '23000') {
                        $skipped++;
                        continue;
                    }
                    throw $e;
                }
            }
        } catch (\Throwable $e) {
            Log::error($e);
            return redirect()->route('subjects.index')->with('error', 'Gagal mengimpor data mapel. Periksa format file lalu coba lagi. Detail: ' . $e->getMessage());
        }

        return redirect()->route('subjects.index')->with(
            'success',
            "Import mapel selesai. Berhasil menambahkan {$imported} mapel. ({$skipped} baris dilewati karena duplikat/data tidak lengkap)."
        );
    }
}
