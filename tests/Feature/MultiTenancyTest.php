<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\School;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiTenancyTest extends TestCase
{
    use RefreshDatabase;

    private School $schoolA;
    private School $schoolB;
    private User $adminA;
    private User $adminB;
    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create two separate schools (Tenants)
        $this->schoolA = School::create([
            'name' => 'SMK Negeri 1 Jakarta',
            'code' => 'smkn1jkt',
            'status' => 'active',
        ]);

        $this->schoolB = School::create([
            'name' => 'SMA Swasta Teladan',
            'code' => 'smateladan',
            'status' => 'active',
        ]);

        // Create school admins for each school
        $this->adminA = User::create([
            'name'      => 'Admin Sekolah A',
            'email'     => 'admin@schoola.com',
            'password'  => bcrypt('password'),
            'role'      => 'school_admin',
            'school_id' => $this->schoolA->id,
        ]);

        $this->adminB = User::create([
            'name'      => 'Admin Sekolah B',
            'email'     => 'admin@schoolb.com',
            'password'  => bcrypt('password'),
            'role'      => 'school_admin',
            'school_id' => $this->schoolB->id,
        ]);

        // Create Super Admin (belongs to Veyra Educate platform, no school_id)
        $this->superAdmin = User::create([
            'name'      => 'Super Admin Veyra',
            'email'     => 'superadmin@veyra.id',
            'password'  => bcrypt('password'),
            'role'      => 'super_admin',
            'school_id' => null,
        ]);
    }

    public function test_tenant_data_is_isolated_between_schools()
    {
        // Act as School Admin A and create data
        $this->actingAs($this->adminA);

        $academicYearA = AcademicYear::create([
            'name' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $classA = ClassModel::create([
            'name' => 'X RPL-1',
            'grade_level' => 10,
            'academic_year_id' => $academicYearA->id,
            'homeroom_teacher_id' => $this->adminA->id,
        ]);

        // Assert school_id is automatically assigned to School A
        $this->assertEquals($this->schoolA->id, $academicYearA->school_id);
        $this->assertEquals($this->schoolA->id, $classA->school_id);

        // School Admin A sees their class
        $this->assertCount(1, ClassModel::all());

        // Now act as School Admin B
        $this->actingAs($this->adminB);

        // School Admin B must NOT see School A's class
        $this->assertCount(0, ClassModel::all());
        $this->assertCount(0, AcademicYear::all());

        // Admin B creates their own class
        $academicYearB = AcademicYear::create([
            'name' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $classB = ClassModel::create([
            'name' => 'X IPA-1',
            'grade_level' => 10,
            'academic_year_id' => $academicYearB->id,
            'homeroom_teacher_id' => $this->adminB->id,
        ]);

        // School Admin B only sees their own class (count is 1, not 2)
        $this->assertCount(1, ClassModel::all());
        $this->assertEquals('X IPA-1', ClassModel::first()->name);

        // Switch to Super Admin: Super Admin sees ALL classes across schools
        $this->actingAs($this->superAdmin);
        $this->assertCount(2, ClassModel::all());
        $this->assertCount(2, AcademicYear::all());
    }

    public function test_school_relationship_works_on_user()
    {
        $this->assertEquals('SMK Negeri 1 Jakarta', $this->adminA->school->name);
        $this->assertEquals('SMA Swasta Teladan', $this->adminB->school->name);
        $this->assertNull($this->superAdmin->school);
    }

    public function test_super_admin_can_manage_schools_via_api()
    {
        $this->actingAs($this->superAdmin, 'sanctum');

        // Test GET /api/schools
        $response = $this->getJson('/api/schools');
        $response->assertStatus(200);
        $this->assertGreaterThanOrEqual(2, count($response->json('data.data')));

        // Test POST /api/schools
        $createResponse = $this->postJson('/api/schools', [
            'name' => 'SMP IT Bina Insani',
            'code' => 'smpitbinainsani',
            'level' => 'SMP',
            'status' => 'active',
        ]);
        $createResponse->assertStatus(201);
        $this->assertDatabaseHas('schools', ['code' => 'smpitbinainsani']);
    }

    public function test_teacher_or_school_admin_cannot_manage_schools_via_api()
    {
        $this->actingAs($this->adminA, 'sanctum');

        $response = $this->getJson('/api/schools');
        $response->assertStatus(403);

        $createResponse = $this->postJson('/api/schools', [
            'name' => 'Sekolah Hacking',
            'code' => 'hacked',
        ]);
        $createResponse->assertStatus(403);
    }
}
