<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SsoController extends Controller
{
    /**
     * Handle incoming SSO login request from Veyra Educate portal.
     * Supports both Veyra Educate JWT Tokens (?token= or ?sso_token=)
     * and query signature format (?email=...&signature=...).
     */
    public function login(Request $request)
    {
        // 1. Check for JWT Token (Official Veyra Educate format)
        $token = trim((string) ($request->query('token') ?? $request->query('sso_token') ?? $request->cookie('veyra_sso', '')));

        if ($token !== '') {
            $payload = $this->decodeJwt($token);

            if (!$payload) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Token autentikasi SSO dari Veyra Educate tidak valid atau telah kadaluarsa.',
                ]);
            }

            $userPayload = $payload['user'] ?? $payload;
            $email = trim((string) ($userPayload['email'] ?? ''));
            $role = strtolower((string) ($userPayload['role'] ?? 'admin'));
            $schoolCode = (string) ($userPayload['school_code'] ?? $userPayload['school_id'] ?? '');

            if (!$email) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Data pengguna dalam token SSO tidak memiliki alamat email yang valid.',
                ]);
            }

            // Find user in E-Rapor by exact email only.
            // No fallback to any other account — we never log in as another
            // user's account (previously allowed escalation to super_admin).
            $user = User::where('email', $email)->first();

            if (!$user) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun dengan alamat email ini belum terdaftar di sistem E-Rapor. Silakan registrasi lebih dulu di sekolah.',
                ]);
            }

            Auth::login($user);
            $request->session()->regenerate();

            if ($user->role === 'student') {
                return redirect()->route('student.portal')->with('status', 'Berhasil masuk otomatis via Veyra Educate.');
            }

            return redirect()->route('dashboard')->with('status', 'Berhasil masuk via Single Sign-On Veyra Educate.');
        }

        // 2. Check for HMAC query signature format
        $email = trim((string) $request->query('email', ''));
        $time = (int) $request->query('time', 0);
        $nonce = (string) $request->query('nonce', '');
        $signature = (string) $request->query('signature', '');
        $role = (string) $request->query('role', '');

        if (!$email || !$time || !$nonce || !$signature) {
            return redirect()->route('login')->withErrors([
                'email' => 'Parameter autentikasi SSO dari Veyra Educate tidak lengkap.',
            ]);
        }

        // Validate timestamp (5-minute window)
        if (abs(time() - $time) > 300) {
            return redirect()->route('login')->withErrors([
                'email' => 'Tautan sesi login SSO telah kadaluarsa. Silakan klik kembali dari portal Veyra Educate.',
            ]);
        }

        // Validate HMAC signature using the single configured secret.
        $ssoSecret = (string) config('services.veyra_sso.secret');

        if ($ssoSecret === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Konfigurasi SSO belum lengkap. Hubungi administrator sistem.',
            ]);
        }

        $expectedSignature = hash_hmac('sha256', "{$email}|{$time}|{$nonce}", $ssoSecret);
        if (!hash_equals($expectedSignature, $signature)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Validasi tanda tangan keamanan SSO tidak valid.',
            ]);
        }

        // Find user by exact email only — never fall back to another account.
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun dengan alamat email ini belum terdaftar di sistem E-Rapor. Silakan registrasi lebih dulu di sekolah.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->role === 'student') {
            return redirect()->route('student.portal')->with('status', 'Berhasil masuk otomatis dari Veyra Educate.');
        }

        return redirect()->route('dashboard')->with('status', 'Berhasil masuk melalui Single Sign-On Veyra Educate.');
    }

    /**
     * Decode and validate JWT token from Veyra Educate ecosystem.
     */
    private function decodeJwt(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        [$headerB64, $payloadB64, $sigB64] = $parts;

        $sig = $this->base64UrlDecode($sigB64);
        $signingInput = "{$headerB64}.{$payloadB64}";

        $ssoSecret = (string) config('services.veyra_sso.secret');

        if ($ssoSecret === '') {
            return null;
        }

        // Only HS256 is supported; reject any other algorithm to avoid confusion attacks.
        $header = json_decode($this->base64UrlDecode($headerB64), true);
        if (!is_array($header) || ($header['alg'] ?? null) !== 'HS256') {
            return null;
        }

        $expectedSig = hash_hmac('sha256', $signingInput, $ssoSecret, true);
        if (!hash_equals($expectedSig, $sig)) {
            return null;
        }

        $payloadJson = $this->base64UrlDecode($payloadB64);
        $payload = json_decode($payloadJson, true);

        if (!is_array($payload)) {
            return null;
        }

        // Check expiration with 5-minute clock-skew tolerance
        if (isset($payload['exp']) && $payload['exp'] < (time() - 300)) {
            return null;
        }

        return $payload;
    }

    private function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return (string) base64_decode(strtr($data, '-_', '+/'));
    }
}
