<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AcademicYearWebController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = Auth::user();
        $query = AcademicYear::with(['school'])->withCount(['classes', 'reportCards']);

        if ($currentUser->role === 'super_admin' && $request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }

        $years = $query->orderByDesc('name')
            ->orderBy('semester')
            ->get();

        $activeYear = $years->firstWhere('is_active', true);
        $schools = $currentUser->role === 'super_admin' ? School::orderBy('name')->get() : collect();

        return view('dashboard.academic_years.index', compact('years', 'activeYear', 'schools'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:50',
            'semester'    => 'required|in:Ganjil,Genap,ganjil,genap',
            'report_date' => 'nullable|date',
            'is_active'   => 'nullable|boolean',
            'school_id'   => 'nullable|exists:schools,id',
        ]);
        $validated['semester'] = ucfirst(strtolower($validated['semester']));

        $user = Auth::user();
        $schoolId = $user->role === 'super_admin'
            ? ($validated['school_id'] ?? session('superadmin_active_school_id') ?? School::first()?->id)
            : $user->school_id;

        if (empty($schoolId)) {
            return redirect()->route('academic-years.index')
                ->with('error', 'Akun Anda belum terhubung ke sekolah mana pun. Hubungi administrator.');
        }

        DB::transaction(function () use ($validated, $schoolId, $request) {
            $isActive = $request->has('is_active') && $request->is_active;

            if ($isActive) {
                // Set all others inactive for this school
                AcademicYear::where('school_id', $schoolId)->update(['is_active' => false]);
            }

            AcademicYear::create([
                'school_id'   => $schoolId,
                'name'        => $validated['name'],
                'semester'    => $validated['semester'],
                'report_date' => $validated['report_date'] ?? null,
                'is_active'   => $isActive,
            ]);
        });

        return redirect()->route('academic-years.index')->with('success', "Tahun Ajaran {$validated['name']} ({$validated['semester']}) berhasil ditambahkan!");
    }

    public function update(Request $request, $id)
    {
        $year = AcademicYear::findOrFail($id);
        $validated = $request->validate([
            'name'        => 'required|string|max:50',
            'semester'    => 'required|in:Ganjil,Genap,ganjil,genap',
            'report_date' => 'nullable|date',
        ]);
        $validated['semester'] = ucfirst(strtolower($validated['semester']));

        $year->update($validated);

        return redirect()->route('academic-years.index')->with('success', "Data tahun ajaran & titimangsa rapor berhasil diperbarui!");
    }

    public function activate($id)
    {
        $year = AcademicYear::findOrFail($id);
        $schoolId = $year->school_id;

        DB::transaction(function () use ($year, $schoolId) {
            AcademicYear::where('school_id', $schoolId)->update(['is_active' => false]);
            $year->update(['is_active' => true]);
        });

        return redirect()->route('academic-years.index')->with('success', "Periode akademik aktif diubah ke {$year->name} ({$year->semester})!");
    }

    public function destroy($id)
    {
        $year = AcademicYear::findOrFail($id);

        if ($year->is_active) {
            return redirect()->route('academic-years.index')->with('error', 'Tidak dapat menghapus tahun ajaran yang sedang aktif!');
        }

        $year->delete();

        return redirect()->route('academic-years.index')->with('success', 'Tahun ajaran berhasil dihapus.');
    }
}
