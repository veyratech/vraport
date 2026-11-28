<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ActivityLog;
use App\Models\ClassModel;
use App\Models\PlatformSetting;
use App\Models\ReportCard;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use App\Scopes\SchoolScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SchoolWebController extends Controller
{
    public function index(Request $request)
    {
        $query = School::withCount(['users', 'classes', 'students', 'teachers'])
            ->with(['schoolAdmins']);

        // Filter status
        if ($request->filled('status')) {
            if ($request->status === 'expiring_soon') {
                $query->whereNotNull('subscription_expires_at')
                    ->where('subscription_expires_at', '>=', now()->startOfDay())
                    ->where('subscription_expires_at', '<=', now()->addDays(30)->endOfDay());
            } elseif ($request->status === 'expired') {
                $query->where(function ($q) {
                    $q->where('status', 'inactive')
                      ->orWhere(function ($sub) {
                          $sub->whereNotNull('subscription_expires_at')
                              ->where('subscription_expires_at', '<', now()->startOfDay());
                      });
                });
            } else {
                $query->where('status', $request->status);
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('npsn', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by Level (Jenjang)
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        $schools = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total'         => School::count(),
            'active'        => School::where('status', 'active')->count(),
            'trial'         => School::where('status', 'trial')->count(),
            'inactive'      => School::where('status', 'inactive')->count(),
            'expiring_soon' => School::whereNotNull('subscription_expires_at')
                                ->where('subscription_expires_at', '>=', now()->startOfDay())
                                ->where('subscription_expires_at', '<=', now()->addDays(30)->endOfDay())
                                ->count(),
            'expired'       => School::whereNotNull('subscription_expires_at')
                                ->where('subscription_expires_at', '<', now()->startOfDay())
                                ->count(),
        ];

        return view('dashboard.schools.index', compact('schools', 'stats'));
    }

    public function show(int $id)
    {
        $school = School::with([
            'schoolAdmins',
            'teachers',
            'academicYears' => function ($q) {
                $q->orderByDesc('name')->orderBy('semester');
            },
            'classes' => function ($q) {
                $q->with(['homeroomTeacher', 'academicYear'])->withCount('students');
            },
            'activityLogs' => function ($q) {
                $q->with('user')->take(20);
            }
        ])->findOrFail($id);

        $metrics = [
            'students_count' => Student::withoutGlobalScope(SchoolScope::class)->where('school_id', $id)->count(),
            'classes_count'  => ClassModel::withoutGlobalScope(SchoolScope::class)->where('school_id', $id)->count(),
            'teachers_count' => User::where('school_id', $id)->where('role', 'teacher')->count(),
            'admins_count'   => User::where('school_id', $id)->where('role', 'school_admin')->count(),
            'locked_reports' => ReportCard::withoutGlobalScope(SchoolScope::class)->where('school_id', $id)->where('is_locked', true)->count(),
            'pending_reports'=> ReportCard::withoutGlobalScope(SchoolScope::class)->where('school_id', $id)->where('is_locked', false)->count(),
        ];

        return view('dashboard.schools.show', compact('school', 'metrics'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                    => 'required|string|max:255',
            'code'                    => 'required|string|max:50|alpha_dash|unique:schools,code',
            'npsn'                    => 'nullable|string|max:20',
            'level'                   => ['required', Rule::in(['SD', 'SMP', 'SMA', 'SMK', 'Madrasah', 'Lainnya'])],
            'address'                 => 'nullable|string',
            'phone'                   => 'nullable|string|max:30',
            'email'                   => 'nullable|email|max:255',
            'website'                 => 'nullable|url|max:255',
            'principal_name'          => 'nullable|string|max:255',
            'principal_nip'           => 'nullable|string|max:50',
            'status'                  => ['required', Rule::in(['active', 'trial', 'inactive'])],
            'subscription_expires_at' => 'nullable|date',
            'logo'                    => 'nullable|mimes:jpeg,png,jpg,webp|max:2048',
            'principal_signature'     => 'nullable|mimes:jpeg,png,jpg,webp|max:2048',

            // Initial School Admin account
            'admin_name'     => 'required|string|max:255',
            'admin_email'    => 'required|email|max:255|unique:users,email',
            'admin_password' => 'required|string|min:6',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('schools/logos', 'public');
        }

        $sigPath = null;
        if ($request->hasFile('principal_signature')) {
            $sigPath = $request->file('principal_signature')->store('schools/signatures', 'public');
        }

        DB::transaction(function () use ($validated, $logoPath, $sigPath, &$school, &$admin) {
            // 1. Create School
            $school = School::create([
                'name'                    => $validated['name'],
                'code'                    => strtolower($validated['code']),
                'npsn'                    => $validated['npsn'] ?? null,
                'level'                   => $validated['level'],
                'address'                 => $validated['address'] ?? null,
                'phone'                   => $validated['phone'] ?? null,
                'email'                   => $validated['email'] ?? null,
                'website'                 => $validated['website'] ?? null,
                'logo'                    => $logoPath,
                'principal_name'          => $validated['principal_name'] ?? null,
                'principal_nip'           => $validated['principal_nip'] ?? null,
                'principal_signature'     => $sigPath,
                'status'                  => $validated['status'],
                'subscription_expires_at' => $validated['subscription_expires_at'] ?? null,
            ]);

            // 2. Create Initial Active Academic Year
            AcademicYear::create([
                'school_id' => $school->id,
                'name'      => '2026/2027',
                'semester'  => 'Ganjil',
                'is_active' => true,
            ]);

            // 3. Create Initial School Admin user
            $admin = User::create([
                'school_id' => $school->id,
                'name'      => $validated['admin_name'],
                'email'     => $validated['admin_email'],
                'password'  => Hash::make($validated['admin_password']),
                'role'      => 'school_admin',
            ]);

            ActivityLog::record(
                'create_school',
                "Lembaga baru '{$school->name}' berhasil didaftarkan dengan admin utama '{$admin->email}'.",
                $school->id
            );
        });

        return redirect()->route('schools.index')->with(
            'success',
            "Lembaga '{$school->name}' berhasil didaftarkan! Akun admin: {$validated['admin_email']} siap digunakan."
        );
    }

    public function update(Request $request, int $id)
    {
        $school = School::findOrFail($id);

        $validated = $request->validate([
            'name'                    => 'required|string|max:255',
            'code'                    => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('schools', 'code')->ignore($school->id)],
            'npsn'                    => 'nullable|string|max:20',
            'level'                   => ['required', Rule::in(['SD', 'SMP', 'SMA', 'SMK', 'Madrasah', 'Lainnya'])],
            'address'                 => 'nullable|string',
            'phone'                   => 'nullable|string|max:30',
            'email'                   => 'nullable|email|max:255',
            'website'                 => 'nullable|url|max:255',
            'principal_name'          => 'nullable|string|max:255',
            'principal_nip'           => 'nullable|string|max:50',
            'status'                  => ['required', Rule::in(['active', 'trial', 'inactive'])],
            'subscription_expires_at' => 'nullable|date',
            'logo'                    => 'nullable|mimes:jpeg,png,jpg,webp|max:2048',
            'principal_signature'     => 'nullable|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $updateData = $validated;
        unset($updateData['logo'], $updateData['principal_signature']);

        if ($request->hasFile('logo')) {
            if (!empty($school->logo) && Storage::disk('public')->exists($school->logo)) {
                Storage::disk('public')->delete($school->logo);
            }
            $updateData['logo'] = $request->file('logo')->store('schools/logos', 'public');
        }

        if ($request->hasFile('principal_signature')) {
            if (!empty($school->principal_signature) && Storage::disk('public')->exists($school->principal_signature)) {
                Storage::disk('public')->delete($school->principal_signature);
            }
            $updateData['principal_signature'] = $request->file('principal_signature')->store('schools/signatures', 'public');
        }

        $school->update($updateData);

        ActivityLog::record(
            'update_school',
            "Profil dan status lisensi lembaga '{$school->name}' berhasil diperbarui.",
            $school->id
        );

        if ($request->input('redirect_to') === 'show') {
            return redirect()->route('schools.show', $school->id)->with(
                'success',
                "Profil lembaga '{$school->name}' berhasil diperbarui."
            );
        }

        return redirect()->route('schools.index')->with(
            'success',
            "Profil lembaga '{$school->name}' berhasil diperbarui."
        );
    }

    public function destroy(int $id)
    {
        $school = School::findOrFail($id);
        $name = $school->name;
        $school->delete();

        ActivityLog::record(
            'delete_school',
            "Lembaga '{$name}' telah dinonaktifkan oleh Super Admin.",
            $id
        );

        return redirect()->route('schools.index')->with(
            'success',
            "Lembaga '{$name}' telah dinonaktifkan."
        );
    }

    public function resetAdminPassword(Request $request, int $schoolId, int $userId)
    {
        $school = School::findOrFail($schoolId);
        $user = User::where('school_id', $school->id)->findOrFail($userId);

        $request->validate([
            'password' => 'required|string|min:6',
        ]);

        $user->password = Hash::make($request->password);
        $user->save();

        ActivityLog::record(
            'reset_password',
            "Password untuk akun {$user->role} '{$user->email}' diatur ulang oleh Super Admin.",
            $school->id,
            $user->id
        );

        return redirect()->back()->with(
            'success',
            "Password akun {$user->name} ({$user->email}) berhasil diperbarui!"
        );
    }

    public function addAdmin(Request $request, int $schoolId)
    {
        $school = School::findOrFail($schoolId);

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $admin = User::create([
            'school_id' => $school->id,
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
            'role'      => 'school_admin',
        ]);

        ActivityLog::record(
            'create_admin',
            "Akun admin baru '{$admin->email}' ditambahkan ke lembaga '{$school->name}'.",
            $school->id,
            $admin->id
        );

        return redirect()->back()->with(
            'success',
            "Admin baru '{$admin->name}' ({$admin->email}) berhasil ditambahkan!"
        );
    }

    public function export(Request $request): StreamedResponse
    {
        $fileName = 'rekap_lembaga_veyra_' . date('Ymd_His') . '.csv';

        $schools = School::withCount(['users', 'classes', 'students', 'teachers'])
            ->with(['schoolAdmins'])
            ->orderBy('name')
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($schools) {
            $handle = fopen('php://output', 'w');
            // Write UTF-8 BOM for Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'ID',
                'Nama Lembaga',
                'Kode Unik',
                'NPSN',
                'Jenjang',
                'Email',
                'No. Telepon',
                'Kepala Sekolah',
                'NIP Kepala Sekolah',
                'Status Lisensi',
                'Masa Berlaku Lisensi',
                'Email Admin Lembaga',
                'Jumlah Siswa',
                'Jumlah Guru',
                'Jumlah Kelas',
                'Tanggal Terdaftar',
            ]);

            foreach ($schools as $school) {
                $admins = $school->schoolAdmins->pluck('email')->implode(', ');
                fputcsv($handle, [
                    $school->id,
                    $school->name,
                    $school->code,
                    $school->npsn ?? '-',
                    $school->level,
                    $school->email ?? '-',
                    $school->phone ?? '-',
                    $school->principal_name ?? '-',
                    $school->principal_nip ?? '-',
                    ucfirst($school->status),
                    $school->subscription_expires_at ? $school->subscription_expires_at->format('d/m/Y') : 'Tanpa Batas',
                    $admins ?: '-',
                    $school->students_count,
                    $school->teachers_count,
                    $school->classes_count,
                    $school->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function switchContext(Request $request)
    {
        $schoolId = $request->input('school_id');

        if (empty($schoolId) || $schoolId === 'all') {
            session()->forget('superadmin_active_school_id');
            return redirect()->back()->with('info', 'Filter konteks lembaga dinonaktifkan (Menampilkan semua lembaga).');
        }

        $school = School::findOrFail($schoolId);
        session(['superadmin_active_school_id' => $school->id]);

        return redirect()->back()->with('success', "Filter aktif: Bekerja pada konteks '{$school->name}'.");
    }

    public function updateAnnouncement(Request $request)
    {
        $validated = $request->validate([
            'is_active' => 'nullable|boolean',
            'title'     => 'required_if:is_active,1|nullable|string|max:255',
            'message'   => 'required_if:is_active,1|nullable|string',
            'type'      => 'required|in:info,warning,success,danger',
        ]);

        $isActive = $request->boolean('is_active');
        PlatformSetting::set('announcement_active', $isActive ? '1' : '0');
        PlatformSetting::set('announcement_title', $validated['title'] ?? '');
        PlatformSetting::set('announcement_message', $validated['message'] ?? '');
        PlatformSetting::set('announcement_type', $validated['type']);

        ActivityLog::record(
            'broadcast_announcement',
            $isActive
                ? "Super Admin mempublikasikan pengumuman sistem: '{$validated['title']}'."
                : "Super Admin menonaktifkan pengumuman sistem."
        );

        return redirect()->back()->with('success', 'Pengumuman broadcast berhasil diperbarui!');
    }

    public function profile(Request $request)
    {
        $currentUser = Auth::user();
        if ($currentUser->role === 'super_admin') {
            $schoolId = $request->query('school_id') ?? session('superadmin_active_school_id') ?? School::first()?->id;
            $school = School::find($schoolId);
            $schools = School::orderBy('name')->get();
        } else {
            $school = $currentUser->school;
            $schools = collect();
        }

        if (!$school) {
            return redirect()->route('schools.index')->with('error', 'Belum ada data lembaga terdaftar.');
        }

        return view('dashboard.schools.profile', compact('school', 'schools'));
    }

    public function updateProfile(Request $request)
    {
        $currentUser = Auth::user();
        if ($currentUser->role === 'super_admin') {
            $schoolId = $request->input('school_id') ?? session('superadmin_active_school_id') ?? School::first()?->id;
            $school = School::findOrFail($schoolId);
        } else {
            $school = $currentUser->school;
        }

        if (!$school) {
            abort(404, 'Data lembaga tidak ditemukan.');
        }

        $validated = $request->validate([
            'school_id'           => 'nullable|exists:schools,id',
            'name'                => 'required|string|max:255',
            'npsn'                => 'nullable|string|max:20',
            'level'               => ['required', Rule::in(['SD', 'SMP', 'SMA', 'SMK', 'Madrasah', 'Lainnya'])],
            'address'             => 'nullable|string',
            'phone'               => 'nullable|string|max:30',
            'email'               => 'nullable|email|max:255',
            'website'             => 'nullable|url|max:255',
            'principal_name'           => 'nullable|string|max:255',
            'principal_nip'            => 'nullable|string|max:50',
            'graduation_date'          => 'nullable|date',
            'skl_letter_number_format' => 'nullable|string|max:150',
            'logo'                     => 'nullable|mimes:jpeg,png,jpg,webp|max:2048',
            'principal_signature'      => 'nullable|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $updateData = $validated;
        unset($updateData['logo'], $updateData['principal_signature'], $updateData['school_id']);

        if ($request->hasFile('logo')) {
            if (!empty($school->logo) && Storage::disk('public')->exists($school->logo)) {
                Storage::disk('public')->delete($school->logo);
            }
            $updateData['logo'] = $request->file('logo')->store('schools/logos', 'public');
        }

        if ($request->hasFile('principal_signature')) {
            if (!empty($school->principal_signature) && Storage::disk('public')->exists($school->principal_signature)) {
                Storage::disk('public')->delete($school->principal_signature);
            }
            $updateData['principal_signature'] = $request->file('principal_signature')->store('schools/signatures', 'public');
        }

        $school->update($updateData);

        $redirectParams = $currentUser->role === 'super_admin' ? ['school_id' => $school->id] : [];

        return redirect()->route('school.profile', $redirectParams)->with(
            'success',
            "Profil, Logo, dan Tanda Tangan Lembaga '{$school->name}' berhasil diperbarui!"
        );
    }
}
