<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ActivityLog;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\TeacherSubjectClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            'class_id'         => 'required|integer',
            'academic_year_id' => 'nullable|integer',
        ]);

        $class = ClassModel::withoutGlobalScopes()->whereNull('deleted_at')->find($validated['class_id']);

        if (!$class) {
            return redirect()->route('subjects.index', ['tab' => 'assignments'])
                ->withErrors(['class_id' => 'Kelas yang dipilih tidak ditemukan.']);
        }

        $schoolId = $this->resolveSchoolId($class);

        if (!$schoolId || (int) $class->school_id !== $schoolId) {
            abort(403, 'Kelas yang dipilih bukan milik sekolah ini.');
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

        // F14: Cek duplikat berdasarkan subjek+kelas+tahun — bukan per guru.
        // (Jika sudah ada, jawab "mapel sudah ditugaskan", biar 1 mapel/kels.)
        $exists = TeacherSubjectClass::where('subject_id', $validated['subject_id'])
            ->where('class_id', $validated['class_id'])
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
            'class_id'         => $validated['class_id'],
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
}
