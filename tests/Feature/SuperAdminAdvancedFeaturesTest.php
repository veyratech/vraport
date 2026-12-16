<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ActivityLog;
use App\Models\Assessment;
use App\Models\ClassModel;
use App\Models\PlatformSetting;
use App\Models\ReportCard;
use App\Models\School;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeacherSubjectClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SuperAdminAdvancedFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private School $school;
    private User $schoolAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::create([
            'name'     => 'Super Admin Test',
            'email'    => 'superadmin@veyra.id',
            'password' => Hash::make('password'),
            'role'     => 'super_admin',
        ]);

        $this->school = School::create([
            'name'                    => 'SMA Nusantara Satu',
            'code'                    => 'smanusantara',
            'npsn'                    => '98765432',
            'level'                   => 'SMA',
            'status'                  => 'active',
            'subscription_expires_at' => now()->addMonths(6),
        ]);

        $this->schoolAdmin = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Admin Nusantara',
            'email'     => 'admin@nusantara.id',
            'password'  => Hash::make('password123'),
            'role'      => 'school_admin',
        ]);
    }

    public function test_super_admin_can_view_school_detail_page()
    {
        $response = $this->actingAs($this->superAdmin)->get(route('schools.show', $this->school->id));

        $response->assertStatus(200);
        $response->assertSee('SMA Nusantara Satu');
        $response->assertSee('admin@nusantara.id');
        $response->assertSee('Admin Nusantara');
    }

    public function test_super_admin_can_impersonate_school_admin_and_leave()
    {
        // 1. Impersonate
        $response = $this->actingAs($this->superAdmin)->post(route('schools.impersonate', $this->school->id));

        $response->assertRedirect(route('dashboard'));
        $this->assertEquals($this->schoolAdmin->id, auth()->id());
        $this->assertEquals($this->superAdmin->id, session('impersonator_id'));

        // Verify activity log recorded
        $this->assertDatabaseHas('activity_logs', [
            'action'    => 'impersonate',
            'school_id' => $this->school->id,
        ]);

        // 2. View page during impersonation - should see impersonation banner
        $dashResponse = $this->get(route('dashboard'));
        $dashResponse->assertSee('Mode Penyamaran');

        // 3. Leave Impersonation
        $leaveResponse = $this->post(route('impersonate.leave'));
        $leaveResponse->assertRedirect(route('schools.index'));
        $this->assertEquals($this->superAdmin->id, auth()->id());
        $this->assertFalse(session()->has('impersonator_id'));
    }

    public function test_non_super_admin_cannot_impersonate()
    {
        $teacher = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Guru Test',
            'email'     => 'guru@nusantara.id',
            'password'  => Hash::make('password'),
            'role'      => 'teacher',
        ]);

        $response = $this->actingAs($teacher)->post(route('schools.impersonate', $this->school->id));
        $response->assertStatus(403);
    }

    public function test_super_admin_can_reset_school_admin_password()
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('schools.admins.reset-password', ['school' => $this->school->id, 'user' => $this->schoolAdmin->id]),
            ['password' => 'newsecretpassword123']
        );

        $response->assertRedirect();
        $this->schoolAdmin->refresh();
        $this->assertTrue(Hash::check('newsecretpassword123', $this->schoolAdmin->password));

        $this->assertDatabaseHas('activity_logs', [
            'action'    => 'reset_password',
            'school_id' => $this->school->id,
        ]);
    }

    public function test_super_admin_can_add_additional_admin_to_school()
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('schools.admins.store', $this->school->id),
            [
                'name'     => 'Wakasek Kurikulum',
                'email'    => 'kurikulum@nusantara.id',
                'password' => 'kurikulum123',
            ]
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'school_id' => $this->school->id,
            'email'     => 'kurikulum@nusantara.id',
            'role'      => 'school_admin',
        ]);
    }

    public function test_super_admin_can_export_schools_to_csv()
    {
        $response = $this->actingAs($this->superAdmin)->get(route('schools.export'));

        $response->assertStatus(200);
        $this->assertEquals('text/csv; charset=UTF-8', $response->headers->get('content-type'));
    }

    public function test_super_admin_can_switch_global_context_filter()
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('schools.switch-context'),
            ['school_id' => $this->school->id]
        );

        $response->assertRedirect();
        $this->assertEquals($this->school->id, session('superadmin_active_school_id'));

        // Reset context
        $resetResponse = $this->actingAs($this->superAdmin)->post(
            route('schools.switch-context'),
            ['school_id' => 'all']
        );

        $resetResponse->assertRedirect();
        $this->assertFalse(session()->has('superadmin_active_school_id'));
    }

    public function test_super_admin_can_broadcast_announcement()
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('announcements.update'),
            [
                'is_active' => '1',
                'title'     => 'Jadwal Pemeliharaan Server',
                'message'   => 'Server akan mengalami maintenance pada hari Sabtu jam 23:00 WIB.',
                'type'      => 'warning',
            ]
        );

        $response->assertRedirect();
        $this->assertEquals('1', PlatformSetting::get('announcement_active'));
        $this->assertEquals('Jadwal Pemeliharaan Server', PlatformSetting::get('announcement_title'));

        // Check if visible on dashboard
        $dashResponse = $this->actingAs($this->schoolAdmin)->get(route('dashboard'));
        $dashResponse->assertSee('Jadwal Pemeliharaan Server');
        $dashResponse->assertSee('Server akan mengalami maintenance');
    }

    public function test_super_admin_can_access_teachers_index_without_and_with_context()
    {
        // 1. Without context
        $response = $this->actingAs($this->superAdmin)->get(route('teachers.index'));
        $response->assertStatus(200);
        $response->assertSee('Daftar Guru & Akun Pengajar', false);

        // 2. With context
        $responseCtx = $this->actingAs($this->superAdmin)
            ->withSession(['superadmin_active_school_id' => $this->school->id])
            ->get(route('teachers.index'));
        $responseCtx->assertStatus(200);
        $responseCtx->assertSee('Admin Nusantara');

        // 3. Store teacher as super admin
        $storeResponse = $this->actingAs($this->superAdmin)->post(route('teachers.store'), [
            'name'      => 'Guru Kimia Baru',
            'email'     => 'kimia.baru@nusantara.id',
            'password'  => 'guru12345',
            'role'      => 'teacher',
            'school_id' => $this->school->id,
        ]);
        $storeResponse->assertRedirect(route('teachers.index'));
        $this->assertDatabaseHas('users', [
            'email'     => 'kimia.baru@nusantara.id',
            'school_id' => $this->school->id,
        ]);
    }

    public function test_super_admin_can_access_students_index_without_and_with_context()
    {
        $academicYear = AcademicYear::create([
            'school_id' => $this->school->id,
            'name'      => '2024/2025',
            'semester'  => 'Ganjil',
            'is_active' => true,
        ]);

        $class = ClassModel::create([
            'school_id'           => $this->school->id,
            'name'                => 'X MIPA 1',
            'grade_level'         => 10,
            'academic_year_id'    => $academicYear->id,
            'homeroom_teacher_id' => $this->schoolAdmin->id,
        ]);

        // 1. Without context
        $response = $this->actingAs($this->superAdmin)->get(route('students.index'));
        $response->assertStatus(200);

        // 2. With context
        $responseCtx = $this->actingAs($this->superAdmin)
            ->withSession(['superadmin_active_school_id' => $this->school->id])
            ->get(route('students.index'));
        $responseCtx->assertStatus(200);

        // 3. Store student as super admin
        $storeResponse = $this->actingAs($this->superAdmin)->post(route('students.store'), [
            'name'       => 'Siswa Baru Nusantara',
            'email'      => 'siswa.baru@nusantara.id',
            'nis'        => '5501',
            'nisn'       => '0055112233',
            'gender'     => 'L',
            'birth_date' => '2008-01-01',
            'class_id'   => $class->id,
        ]);

        $storeResponse->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students', [
            'nis'       => '5501',
            'school_id' => $this->school->id,
        ]);
        $this->assertDatabaseHas('users', [
            'email'     => 'siswa.baru@nusantara.id',
            'school_id' => $this->school->id,
        ]);
    }

    public function test_super_admin_can_manage_classes_with_and_without_context()
    {
        // 1. Without context
        $response = $this->actingAs($this->superAdmin)->get(route('classes.index'));
        $response->assertStatus(200);

        // 2. With context
        $responseCtx = $this->actingAs($this->superAdmin)
            ->withSession(['superadmin_active_school_id' => $this->school->id])
            ->get(route('classes.index'));
        $responseCtx->assertStatus(200);

        // 3. Store class as super admin
        $storeResponse = $this->actingAs($this->superAdmin)->post(route('classes.store'), [
            'name'                => 'XII IPA Unggulan',
            'grade_level'         => 12,
            'homeroom_teacher_id' => $this->schoolAdmin->id,
            'school_id'           => $this->school->id,
        ]);
        $storeResponse->assertRedirect(route('classes.index'));
        $this->assertDatabaseHas('classes', [
            'name'      => 'XII IPA Unggulan',
            'school_id' => $this->school->id,
        ]);
    }

    public function test_super_admin_can_manage_subjects_and_assignments()
    {
        // 1. Index subjects
        $response = $this->actingAs($this->superAdmin)->get(route('subjects.index'));
        $response->assertStatus(200);

        // 2. Store subject
        $storeResponse = $this->actingAs($this->superAdmin)->post(route('subjects.store'), [
            'code'      => 'BIO-XI',
            'name'      => 'Biologi Terapan',
            'category'  => 'pilihan',
            'school_id' => $this->school->id,
        ]);
        $storeResponse->assertRedirect(route('subjects.index'));
        $this->assertDatabaseHas('subjects', [
            'code'      => 'BIO-XI',
            'name'      => 'Biologi Terapan',
            'school_id' => $this->school->id,
        ]);
    }

    public function test_super_admin_can_manage_academic_years_and_school_profile()
    {
        // 1. Index academic years
        $response = $this->actingAs($this->superAdmin)->get(route('academic-years.index'));
        $response->assertStatus(200);

        // 2. Store academic year
        $storeResponse = $this->actingAs($this->superAdmin)->post(route('academic-years.store'), [
            'name'      => '2027/2028',
            'semester'  => 'Ganjil',
            'school_id' => $this->school->id,
        ]);
        $storeResponse->assertRedirect(route('academic-years.index'));
        $this->assertDatabaseHas('academic_years', [
            'name'      => '2027/2028',
            'school_id' => $this->school->id,
        ]);

        // 3. Access school profile as super admin
        $profileResponse = $this->actingAs($this->superAdmin)
            ->get(route('school.profile', ['school_id' => $this->school->id]));
        $profileResponse->assertStatus(200);
        $profileResponse->assertSee($this->school->name);
    }

    public function test_super_admin_can_filter_scores_and_reports_by_school()
    {
        $responseScores = $this->actingAs($this->superAdmin)
            ->get(route('scores.index', ['school_id' => $this->school->id]));
        $responseScores->assertStatus(200);

        $responseReports = $this->actingAs($this->superAdmin)
            ->get(route('reports.index', ['school_id' => $this->school->id]));
        $responseReports->assertStatus(200);
    }

    public function test_score_updates_and_imports_are_rejected_when_report_card_is_locked()
    {
        // 1. Setup Academic Year, Class, Teacher, Subject, TSC, Assessment, Student
        $academicYear = AcademicYear::create([
            'school_id' => $this->school->id,
            'name'      => '2025/2026',
            'semester'  => 'Ganjil',
            'is_active' => true,
        ]);

        $class = ClassModel::create([
            'school_id'           => $this->school->id,
            'name'                => 'X-IPA-1',
            'grade_level'         => 10,
            'academic_year_id'    => $academicYear->id,
            'homeroom_teacher_id' => $this->schoolAdmin->id,
        ]);

        $studentUser = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Budi Santoso',
            'email'     => 'budi@test.com',
            'password'  => Hash::make('password'),
            'role'      => 'student',
        ]);

        $student = Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $studentUser->id,
            'class_id'   => $class->id,
            'nis'        => '1001',
            'nisn'       => '0011223344',
            'gender'     => 'L',
            'birth_date' => '2008-01-01',
        ]);

        $subject = Subject::create([
            'school_id' => $this->school->id,
            'name'      => 'Matematika Wajib',
            'code'      => 'MAT-10',
            'category'  => 'wajib',
        ]);

        $tsc = TeacherSubjectClass::create([
            'school_id'        => $this->school->id,
            'academic_year_id' => $academicYear->id,
            'class_id'         => $class->id,
            'subject_id'       => $subject->id,
            'teacher_id'       => $this->schoolAdmin->id,
        ]);

        $assessment = Assessment::create([
            'teacher_subject_class_id' => $tsc->id,
            'academic_year_id'         => $academicYear->id,
            'title'                    => 'Formatif 1',
            'type'                     => 'formative',
            'weight'                   => 20,
        ]);

        // 2. Lock the report card
        ReportCard::create([
            'school_id'                   => $this->school->id,
            'student_id'                  => $student->id,
            'class_id'                    => $class->id,
            'academic_year_id'            => $academicYear->id,
            'is_locked'                   => true,
            'final_attendance_sick'       => 0,
            'final_attendance_permission' => 0,
            'final_attendance_alpha'      => 0,
        ]);

        // 3. Attempt to save score via POST /scores
        $response = $this->actingAs($this->superAdmin)->post(route('scores.store'), [
            'scores' => [
                $student->id => [
                    $assessment->id => 90,
                ],
            ],
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('student_scores', [
            'student_id'    => $student->id,
            'assessment_id' => $assessment->id,
        ]);

        // 4. Attempt to import score via CSV
        $csvContent = "nis,nisn,nama,asesmen_{$assessment->id}_formatif_1\n1001,0011223344,Budi Santoso,95\n";
        $tempFile = \Illuminate\Http\UploadedFile::fake()->createWithContent('scores.csv', $csvContent);

        $importResponse = $this->actingAs($this->superAdmin)->post(route('scores.import'), [
            'teacher_subject_class_id' => $tsc->id,
            'file'                     => $tempFile,
        ]);

        $importResponse->assertSessionHas('error');
        $this->assertDatabaseMissing('student_scores', [
            'student_id'    => $student->id,
            'assessment_id' => $assessment->id,
        ]);
    }
}
