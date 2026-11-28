<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolManagementWebTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $schoolAdmin;
    private School $school;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::create([
            'name'      => 'Super Admin Veyra',
            'email'     => 'super@veyra.id',
            'password'  => bcrypt('password'),
            'role'      => 'super_admin',
            'school_id' => null,
        ]);

        $this->school = School::create([
            'name'           => 'SMA Pelita Harapan',
            'code'           => 'smapelita',
            'npsn'           => '12345678',
            'level'          => 'SMA',
            'principal_name' => 'Drs. H. Mulyono',
            'status'         => 'active',
        ]);

        $this->schoolAdmin = User::create([
            'name'      => 'Admin Pelita',
            'email'     => 'admin@pelita.sch.id',
            'password'  => bcrypt('password'),
            'role'      => 'school_admin',
            'school_id' => $this->school->id,
        ]);
    }

    public function test_super_admin_can_view_schools_index_page()
    {
        $response = $this->actingAs($this->superAdmin)->get(route('schools.index'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen Lembaga');
        $response->assertSee('SMA Pelita Harapan');
    }

    public function test_school_admin_cannot_access_schools_management_page()
    {
        $response = $this->actingAs($this->schoolAdmin)->get(route('schools.index'));

        $response->assertStatus(403);
    }

    public function test_super_admin_can_register_new_school_with_auto_onboarding()
    {
        $payload = [
            'name'           => 'SMK Telkom Malang',
            'code'           => 'smktelkommlg',
            'npsn'           => '99887766',
            'level'          => 'SMK',
            'address'        => 'Jl. Danau Ranau, Malang',
            'phone'          => '0341-712500',
            'email'          => 'info@smktelkom-mlg.sch.id',
            'principal_name' => 'Rahmat Dwi, M.Pd.',
            'status'         => 'active',

            // Initial School Admin
            'admin_name'     => 'Operator SMK Telkom',
            'admin_email'    => 'operator@smktelkom-mlg.sch.id',
            'admin_password' => 'secret123',
        ];

        $response = $this->actingAs($this->superAdmin)->post(route('schools.store'), $payload);

        $response->assertRedirect(route('schools.index'));
        $response->assertSessionHas('success');

        // Verify school was created
        $this->assertDatabaseHas('schools', [
            'code' => 'smktelkommlg',
            'name' => 'SMK Telkom Malang',
        ]);

        $newSchool = School::where('code', 'smktelkommlg')->first();

        // Verify default active academic year was created for this school
        $this->assertDatabaseHas('academic_years', [
            'school_id' => $newSchool->id,
            'is_active' => true,
        ]);

        // Verify school admin user was created
        $this->assertDatabaseHas('users', [
            'email'     => 'operator@smktelkom-mlg.sch.id',
            'role'      => 'school_admin',
            'school_id' => $newSchool->id,
        ]);
    }

    public function test_super_admin_can_update_school_profile()
    {
        $response = $this->actingAs($this->superAdmin)->put(route('schools.update', $this->school->id), [
            'name'           => 'SMA Pelita Harapan Unggulan',
            'code'           => 'smapelita',
            'npsn'           => '12345678',
            'level'          => 'SMA',
            'status'         => 'active',
            'principal_name' => 'Dr. H. Mulyono, M.Ed.',
        ]);

        $response->assertRedirect(route('schools.index'));
        $this->assertDatabaseHas('schools', [
            'id'             => $this->school->id,
            'name'           => 'SMA Pelita Harapan Unggulan',
            'principal_name' => 'Dr. H. Mulyono, M.Ed.',
        ]);
    }

    public function test_dashboard_renders_for_super_admin_and_school_admin()
    {
        // Super Admin dashboard
        $superResponse = $this->actingAs($this->superAdmin)->get(route('dashboard'));
        $superResponse->assertStatus(200);
        $superResponse->assertSee('Ringkasan Platform Veyra Educate');

        // School Admin dashboard
        $schoolResponse = $this->actingAs($this->schoolAdmin)->get(route('dashboard'));
        $schoolResponse->assertStatus(200);
        $schoolResponse->assertSee('SMA Pelita Harapan');
    }

    public function test_super_admin_can_upload_school_logo_and_principal_signature()
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $logoFile = \Illuminate\Http\UploadedFile::fake()->image('school_logo.png', 200, 200);
        $sigFile = \Illuminate\Http\UploadedFile::fake()->image('principal_signature.png', 300, 100);

        $response = $this->actingAs($this->superAdmin)->put(route('schools.update', $this->school->id), [
            'name'                => 'SMA Pelita Harapan Berlogo',
            'code'                => 'smapelita',
            'npsn'                => '12345678',
            'level'               => 'SMA',
            'status'              => 'active',
            'principal_name'      => 'Dr. H. Mulyono',
            'logo'                => $logoFile,
            'principal_signature' => $sigFile,
        ]);

        $response->assertRedirect(route('schools.index'));

        $this->school->refresh();
        $this->assertNotNull($this->school->logo);
        $this->assertNotNull($this->school->principal_signature);

        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($this->school->logo);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($this->school->principal_signature);
    }

    public function test_school_admin_can_view_and_update_their_own_school_profile_with_logo_and_signature()
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        // 1. View profile page
        $response = $this->actingAs($this->schoolAdmin)->get(route('school.profile'));
        $response->assertStatus(200);
        $response->assertSee('Pengaturan Profil, Logo');
        $response->assertSee('SMA Pelita Harapan');

        // 2. Upload logo and signature
        $logo = \Illuminate\Http\UploadedFile::fake()->image('my_logo.png', 100, 100);
        $sig = \Illuminate\Http\UploadedFile::fake()->image('my_sig.png', 200, 80);

        $updateResponse = $this->actingAs($this->schoolAdmin)->put(route('school.profile.update'), [
            'name'                => 'SMA Pelita Harapan Modern',
            'npsn'                => '12345678',
            'level'               => 'SMA',
            'principal_name'      => 'Dr. H. Mulyono',
            'logo'                => $logo,
            'principal_signature' => $sig,
        ]);

        $updateResponse->assertRedirect(route('school.profile'));

        $this->school->refresh();
        $this->assertEquals('SMA Pelita Harapan Modern', $this->school->name);
        $this->assertNotNull($this->school->logo);
        $this->assertNotNull($this->school->principal_signature);

        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($this->school->logo);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($this->school->principal_signature);
    }
}
