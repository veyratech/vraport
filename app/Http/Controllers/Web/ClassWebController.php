<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassWebController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = Auth::user();
        $query = ClassModel::with(['homeroomTeacher.school', 'academicYear', 'school'])
            ->withCount('students');

        // Tenant scope is applied via SchoolScope, but for super_admin allow filtering
        if ($currentUser->role === 'super_admin' && $request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        // Filter by grade level
        if ($request->filled('grade_level')) {
            $query->where('grade_level', $request->grade_level);
        }

        $classes = $query->orderBy('grade_level')->orderBy('name')->paginate(12)->withQueryString();

        // Teachers for homeroom dropdown
        $teachersQuery = User::with('school')->whereIn('role', ['teacher', 'school_admin']);
        if ($currentUser->role !== 'super_admin') {
            $teachersQuery->where('school_id', $currentUser->school_id);
        } elseif (!empty(session('superadmin_active_school_id'))) {
            $teachersQuery->where('school_id', session('superadmin_active_school_id'));
        }
        $teachers = $teachersQuery->orderBy('name')->get();

        // Academic years for dropdown
        $academicYears = AcademicYear::with('school')->orderByDesc('name')->get();
        $activeYear = $academicYears->firstWhere('is_active', true);

        // Stats
        $baseStat = ClassModel::query();
        if ($currentUser->role === 'super_admin' && $request->filled('school_id')) {
            $baseStat->where('school_id', $request->school_id);
        }
        $totalClasses = (clone $baseStat)->count();
        $totalStudents = (clone $baseStat)->withCount('students')->get()->sum('students_count');

        $schools = $currentUser->role === 'super_admin' ? School::orderBy('name')->get() : collect();

        return view('dashboard.classes.index', compact(
            'classes',
            'teachers',
            'academicYears',
            'activeYear',
            'totalClasses',
            'totalStudents',
            'schools'
        ));
    }

    public function store(Request $request)
    {
        $currentUser = Auth::user();
        $validated = $request->validate([
            'name'                => 'required|string|max:50',
            'grade_level'         => 'required|integer|min:1|max:13',
            'homeroom_teacher_id' => 'required|exists:users,id',
            'academic_year_id'    => 'nullable|exists:academic_years,id',
            'school_id'           => 'nullable|exists:schools,id',
        ]);

        $schoolId = $currentUser->role === 'super_admin'
            ? ($validated['school_id'] ?? session('superadmin_active_school_id') ?? School::first()?->id)
            : $currentUser->school_id;

        $academicYearId = $validated['academic_year_id']
            ?? AcademicYear::where('school_id', $schoolId)->where('is_active', true)->first()?->id
            ?? AcademicYear::where('school_id', $schoolId)->first()?->id
            ?? AcademicYear::first()?->id;

        if (!$academicYearId) {
            $defaultYear = AcademicYear::create([
                'school_id' => $schoolId,
                'name'      => date('Y') . '/' . (date('Y') + 1),
                'semester'  => 'Ganjil',
                'is_active' => true,
            ]);
            $academicYearId = $defaultYear->id;
        }

        ClassModel::create([
            'school_id'           => $schoolId,
            'name'                => $validated['name'],
            'grade_level'         => $validated['grade_level'],
            'academic_year_id'    => $academicYearId,
            'homeroom_teacher_id' => $validated['homeroom_teacher_id'],
        ]);

        return redirect()->route('classes.index')->with('success', "Rombel Kelas '{$validated['name']}' berhasil ditambahkan!");
    }

    public function update(Request $request, $id)
    {
        $currentUser = Auth::user();
        $class = ClassModel::findOrFail($id);

        $validated = $request->validate([
            'name'                => 'required|string|max:50',
            'grade_level'         => 'required|integer|min:1|max:13',
            'homeroom_teacher_id' => 'required|exists:users,id',
            'academic_year_id'    => 'nullable|exists:academic_years,id',
            'school_id'           => 'nullable|exists:schools,id',
        ]);

        $updateData = [
            'name'                => $validated['name'],
            'grade_level'         => $validated['grade_level'],
            'homeroom_teacher_id' => $validated['homeroom_teacher_id'],
        ];

        if (!empty($validated['academic_year_id'])) {
            $updateData['academic_year_id'] = $validated['academic_year_id'];
        }

        if ($currentUser->role === 'super_admin' && !empty($validated['school_id'])) {
            $updateData['school_id'] = $validated['school_id'];
        }

        $class->update($updateData);

        return redirect()->route('classes.index')->with('success', "Data kelas '{$class->name}' berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $class = ClassModel::findOrFail($id);

        if ($class->students()->count() > 0) {
            return redirect()->route('classes.index')->with('error', "Tidak dapat menghapus kelas '{$class->name}' karena masih memiliki {$class->students()->count()} siswa terdaftar. Silakan pindahkan siswa terlebih dahulu.");
        }

        $class->delete();

        return redirect()->route('classes.index')->with('success', "Kelas '{$class->name}' berhasil dihapus.");
    }

    public function destroyAll(Request $request)
    {
        $currentUser = Auth::user();
        $query = ClassModel::query();

        if ($currentUser->role !== 'super_admin') {
            $query->where('school_id', $currentUser->school_id);
        }

        $classes = $query->withCount('students')->get();
        if ($classes->isEmpty()) {
            return redirect()->route('classes.index')->with('error', 'Tidak ada data rombel kelas untuk dihapus.');
        }

        $withStudents = $classes->filter(fn($c) => $c->students_count > 0);
        if ($withStudents->isNotEmpty()) {
            return redirect()->route('classes.index')->with(
                'error',
                "Terdapat {$withStudents->count()} kelas yang masih memiliki siswa terdaftar. Hapus atau pindahkan data siswa terlebih dahulu sebelum menghapus rombel."
            );
        }

        $count = $classes->count();
        ClassModel::whereIn('id', $classes->pluck('id'))->delete();

        return redirect()->route('classes.index')->with(
            'success',
            "Berhasil menghapus seluruh ({$count}) rombel kelas."
        );
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'exists:classes,id',
        ], [
            'ids.required' => 'Pilih minimal satu kelas untuk dihapus.',
        ]);

        $currentUser = Auth::user();
        $query = ClassModel::whereIn('id', $validated['ids']);

        if ($currentUser->role !== 'super_admin') {
            $query->where('school_id', $currentUser->school_id);
        }

        $classes = $query->withCount('students')->get();
        $withStudents = $classes->filter(fn($c) => $c->students_count > 0);

        if ($withStudents->isNotEmpty()) {
            $names = $withStudents->pluck('name')->implode(', ');
            return redirect()->route('classes.index')->with(
                'error',
                "Kelas ({$names}) masih memiliki siswa terdaftar dan tidak dapat dihapus."
            );
        }

        $count = $classes->count();
        ClassModel::whereIn('id', $classes->pluck('id'))->delete();

        return redirect()->route('classes.index')->with(
            'success',
            "Berhasil menghapus {$count} data kelas yang dipilih."
        );
    }
}
