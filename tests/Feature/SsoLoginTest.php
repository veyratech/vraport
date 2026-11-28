<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SsoLoginTest extends TestCase
{
    use RefreshDatabase;

    private string $secret = 'test-sso-secret';

    private function generateJwt(array $payload, ?string $key = null): string
    {
        $key = $key ?? $this->secret;
        $header = ['typ' => 'JWT', 'alg' => 'HS256'];

        $b64Url = fn($data) => rtrim(strtr(base64_encode(is_array($data) ? json_encode($data) : $data), '+/', '-_'), '=');

        $h = $b64Url($header);
        $p = $b64Url($payload);
        $sig = hash_hmac('sha256', "{$h}.{$p}", $key, true);
        $s = $b64Url($sig);

        return "{$h}.{$p}.{$s}";
    }

    public function test_sso_login_successful_with_veyra_jwt_token()
    {
        $school = School::create(['name' => 'SMK Veyra', 'code' => 'smkveyra']);
        $user = User::create([
            'name'      => 'Guru Veyra',
            'email'     => 'guru@veyra.id',
            'password'  => Hash::make('secret123'),
            'role'      => 'teacher',
            'school_id' => $school->id,
        ]);

        $payload = [
            'sub'  => '101',
            'exp'  => time() + 300,
            'user' => [
                'name'        => 'Guru Veyra',
                'email'       => 'guru@veyra.id',
                'role'        => 'teacher',
                'school_code' => 'smkveyra',
            ],
        ];

        $token = $this->generateJwt($payload);

        $response = $this->get("/sso/callback.php?token={$token}");

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_sso_login_successful_with_valid_signature()
    {
        $school = School::create(['name' => 'SMK Veyra', 'code' => 'smkveyra']);
        $user = User::create([
            'name'      => 'Guru Veyra',
            'email'     => 'guru@veyra.id',
            'password'  => Hash::make('secret123'),
            'role'      => 'teacher',
            'school_id' => $school->id,
        ]);

        $time = time();
        $nonce = 'nonce12345';
        $signature = hash_hmac('sha256', "guru@veyra.id|{$time}|{$nonce}", $this->secret);

        $response = $this->get("/sso/login?email=guru@veyra.id&time={$time}&nonce={$nonce}&signature={$signature}");

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_sso_login_fails_with_invalid_signature()
    {
        $time = time();
        $nonce = 'nonce12345';
        $signature = 'invalid_hash_signature';

        $response = $this->get("/sso/login?email=admin@sekolah.id&time={$time}&nonce={$nonce}&signature={$signature}");

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_sso_login_fails_with_expired_timestamp()
    {
        $time = time() - 600; // 10 minutes ago
        $nonce = 'nonce12345';
        $signature = hash_hmac('sha256', "admin@sekolah.id|{$time}|{$nonce}", $this->secret);

        $response = $this->get("/sso/login?email=admin@sekolah.id&time={$time}&nonce={$nonce}&signature={$signature}");

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_sso_login_rejects_unregistered_email_never_falls_back_to_super_admin()
    {
        User::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@sekolah.id',
            'password' => Hash::make('secret123'),
            'role'     => 'super_admin',
        ]);

        $time = time();
        $nonce = 'nonce999';
        $email = 'unknown.admin@veyra.id';
        $signature = hash_hmac('sha256', "{$email}|{$time}|{$nonce}", $this->secret);

        $response = $this->get("/sso/login?email={$email}&role=admin&time={$time}&nonce={$nonce}&signature={$signature}");

        // Setelah fix C-1: tidak ada kFallback — email tak terdaftar harus ditolak.
        $response->assertRedirect('/login');
        $this->assertGuest();
    }
}
