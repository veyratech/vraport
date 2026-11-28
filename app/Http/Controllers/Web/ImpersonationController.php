<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ImpersonationController extends Controller
{
    public function impersonate(Request $request, School $school)
    {
        $currentUser = Auth::user();

        if ($currentUser->role !== 'super_admin') {
            abort(403, 'Hanya Super Admin yang berhak menggunakan fitur impersonasi.');
        }

        // Determine target user to impersonate
        $targetUser = null;
        if ($request->filled('user_id')) {
            $targetUser = User::where('school_id', $school->id)->where('id', $request->user_id)->first();
        }

        if (!$targetUser) {
            $targetUser = User::where('school_id', $school->id)
                ->where('role', 'school_admin')
                ->first();
        }

        // If no school admin, try any user in that school
        if (!$targetUser) {
            $targetUser = User::where('school_id', $school->id)->first();
        }

        // If school has no users at all, auto-create one
        if (!$targetUser) {
            $targetUser = User::create([
                'school_id' => $school->id,
                'name'      => 'Admin ' . $school->name,
                'email'     => 'admin.' . $school->code . '@veyra.id',
                'password'  => Hash::make(Str::random(12)),
                'role'      => 'school_admin',
            ]);
        }

        // Save original super admin ID into session if not already in session
        if (!session()->has('impersonator_id')) {
            session([
                'impersonator_id'        => $currentUser->id,
                'impersonator_name'      => $currentUser->name,
                'impersonated_school_id' => $school->id,
            ]);
        }

        ActivityLog::record(
            'impersonate',
            "Super Admin {$currentUser->name} ({$currentUser->email}) masuk sebagai '{$targetUser->name}' ({$targetUser->email}) di lembaga '{$school->name}'",
            $school->id,
            $currentUser->id
        );

        Auth::login($targetUser);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with(
            'success',
            "Mode Penyamaran Aktif: Anda sekarang mengakses sistem sebagai {$targetUser->name} ({$school->name})."
        );
    }

    public function leave(Request $request)
    {
        if (!session()->has('impersonator_id')) {
            return redirect()->route('dashboard');
        }

        $originalUserId = session('impersonator_id');
        $originalUser = User::find($originalUserId);

        if (!$originalUser || $originalUser->role !== 'super_admin') {
            session()->forget(['impersonator_id', 'impersonator_name', 'impersonated_school_id']);
            return redirect()->route('login');
        }

        $impersonatedUser = Auth::user();
        session()->forget(['impersonator_id', 'impersonator_name', 'impersonated_school_id']);

        Auth::login($originalUser);
        $request->session()->regenerate();

        ActivityLog::record(
            'leave_impersonate',
            "Super Admin kembali dari sesi penyamaran akun {$impersonatedUser->name}",
            $impersonatedUser?->school_id
        );

        return redirect()->route('schools.index')->with(
            'success',
            "Selesai: Anda telah kembali ke akun Super Admin ({$originalUser->name})."
        );
    }
}
