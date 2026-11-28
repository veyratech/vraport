<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\ReportCard;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeacherSubjectClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function createTeacher(): User
    {
        return User::create([
            'name' => 'Teacher Test',
            'email' => 'teacher@test.com',
            'password' => bcrypt('password'),
            'role' => 'teacher',
        ]);
    }

    private function createStudent(): User
    {
        return User::create([
            'name' => 'Student Test',
            'email' => 'student@test.com',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);
    }

    private function createSchoolAdmin(): User
    {
        return User::create([
            'name' => 'School Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'school_admin',
        ]);
    }

    private function createSuperAdmin(): User
    {
        return User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@test.com',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);
    }

    public function test_teacher_can_access_score_routes()
    {
        $teacher = $this->createTeacher();

        $academicYear = AcademicYear::create([
            'name' => '2024/2025',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $class = ClassModel::create([
            'name' => 'Class 1A',
            'grade_level' => 10,
            'academic_year_id' => $academicYear->id,
            'homeroom_teacher_id' => $teacher->id,
        ]);

        $subject = Subject::create([
            'code' => 'TEST',
            'name' => 'Test Subject',
            'category' => 'wajib',
        ]);

        $teacherSubjectClass = TeacherSubjectClass::create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
        ]);

        $this->actingAs($teacher, 'sanctum');

        $response = $this->getJson('/api/scores/class?class_id=' . $class->id . '&teacher_subject_class_id=' . $teacherSubjectClass->id);

        $response->assertStatus(200);
    }

    public function test_student_cannot_access_teacher_routes()
    {
        $student = $this->createStudent();

        $this->actingAs($student, 'sanctum');

        $response = $this->getJson('/api/scores/class');

        $response->assertStatus(403);
        $response->assertJson([
            'message' => 'Forbidden - insufficient role',
        ]);
    }

    public function test_student_cannot_access_report_card_lock_route()
    {
        $student = $this->createStudent();

        $teacher = $this->createTeacher();

        $academicYear = AcademicYear::create([
            'name' => '2024/2025',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $class = ClassModel::create([
            'name' => 'Class 1A',
            'grade_level' => 10,
            'academic_year_id' => $academicYear->id,
            'homeroom_teacher_id' => $teacher->id,
        ]);

        $studentRecord = Student::create([
            'user_id' => $student->id,
            'nis' => '001',
            'nisn' => '12345',
            'gender' => 'L',
            'birth_date' => '2008-01-01',
            'class_id' => $class->id,
        ]);

        $reportCard = ReportCard::create([
            'student_id' => $studentRecord->id,
            'academic_year_id' => $academicYear->id,
            'class_id' => $class->id,
            'qr_hash_token' => 'test-token',
            'is_locked' => false,
        ]);

        $this->actingAs($student, 'sanctum');

        $response = $this->postJson('/api/report-cards/' . $reportCard->id . '/lock');

        $response->assertStatus(403);
        $response->assertJson([
            'message' => 'Forbidden - insufficient role',
        ]);
    }

    public function test_school_admin_can_access_student_excel_routes()
    {
        $admin = $this->createSchoolAdmin();

        $academicYear = AcademicYear::create([
            'name' => '2024/2025',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $class = ClassModel::create([
            'name' => 'Class 1A',
            'grade_level' => 10,
            'academic_year_id' => $academicYear->id,
            'homeroom_teacher_id' => $admin->id,
        ]);

        $this->actingAs($admin, 'sanctum');

        $response = $this->getJson('/api/student-excel/export/' . $class->id);

        $response->assertStatus(200);
    }

    public function test_unauthenticated_user_gets_401()
    {
        $response = $this->getJson('/api/scores/class');

        $response->assertStatus(401);
    }

    public function test_teacher_cannot_access_super_admin_routes()
    {
        $teacher = $this->createTeacher();

        $academicYear = AcademicYear::create([
            'name' => '2024/2025',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $class = ClassModel::create([
            'name' => 'Class 1A',
            'grade_level' => 10,
            'academic_year_id' => $academicYear->id,
            'homeroom_teacher_id' => $teacher->id,
        ]);

        $this->actingAs($teacher, 'sanctum');

        $response = $this->getJson('/api/student-excel/export/' . $class->id);

        $response->assertStatus(403);
    }
}
