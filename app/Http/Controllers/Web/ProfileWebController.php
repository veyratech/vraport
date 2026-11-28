<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileWebController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $student = $user->student;
        $school = $user->school;

        return view('profile.show', compact('user', 'student', 'school'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'                  => 'required|string|max:100',
            'email'                 => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'signature'             => 'nullable|mimes:jpeg,png,jpg,webp|max:2048',
            'current_password'      => 'nullable|required_with:password|string',
            'password'              => 'nullable|string|min:6|confirmed',
        ], [
            'name.required'                  => 'Nama lengkap wajib diisi.',
            'email.required'                 => 'Alamat email wajib diisi.',
            'email.unique'                   => 'Email ini sudah digunakan oleh akun lain.',
            'current_password.required_with' => 'Kata sandi saat ini wajib diisi untuk mengubah kata sandi.',
            'password.min'                   => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed'             => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        // If user wants to change password, verify current password
        if (!empty($validated['password'])) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                throw ValidationException::withMessages([
                    'current_password' => ['Kata sandi saat ini yang Anda masukkan salah.'],
                ]);
            }

            $user->password = Hash::make($validated['password']);
        }

        if ($request->hasFile('signature')) {
            if (!empty($user->signature) && Storage::disk('public')->exists($user->signature)) {
                Storage::disk('public')->delete($user->signature);
            }
            $user->signature = $request->file('signature')->store('users/signatures', 'public');
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profil dan pengaturan akun Anda berhasil diperbarui!');
    }
}
