<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login', [
            'ssoLoginUrl' => config('services.veyra_sso.login_url'),
        ]);
    }

    public function store(Request $request)
    {
        // Backward compatible: accept "username" (new UI) or "email" (legacy form/API clients).
        $identifier = trim((string) ($request->input('username', $request->input('email', ''))));
        $request->merge(['username' => $identifier]);

        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:6',
        ], [
            'username.required' => 'Username / email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = \App\Models\User::where('email', $identifier)->first();

        // Admin sekolah wajib masuk melalui SSO Veyra Educate.
        if ($user && $user->role === 'school_admin') {
            throw ValidationException::withMessages([
                'username' => ['Akun Admin Sekolah wajib masuk melalui SSO Veyra Educate.'],
            ]);
        }

        if (!Auth::attempt(['email' => $identifier, 'password' => $request->input('password')], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'username' => ['Username/email atau password salah.'],
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        if ($user && $user->role === 'student') {
            return redirect()->route('student.portal');
        }

        return redirect()->intended('/dashboard');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
