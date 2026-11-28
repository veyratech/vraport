<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\ReportCard;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicReportVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function createLockedReportCard(): ReportCard
    {
        $academicYear = AcademicYear::create([
            'name' => '2024/2025',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $teacher = User::create([
            'name' => 'Teacher Test',
            'email' => 'teacher@verify.com',
            'password' => bcrypt('password'),
            'role' => 'teacher',
        ]);

        $class = ClassModel::create([
            'name' => 'Class 1A',
            'grade_level' => 10,
            'academic_year_id' => $academicYear->id,
            'homeroom_teacher_id' => $teacher->id,
        ]);

        $user = User::create([
            'name' => 'Student Test',
            'email' => 'student@test.com',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        $student = Student::create([
            'user_id' => $user->id,
            'nis' => '001',
            'nisn' => '12345',
            'gender' => 'L',
            'birth_date' => '2008-01-01',
            'class_id' => $class->id,
        ]);

        return ReportCard::create([
            'student_id' => $student->id,
            'academic_year_id' => $academicYear->id,
            'class_id' => $class->id,
            'final_attendance_sick' => 2,
            'final_attendance_permission' => 1,
            'final_attendance_alpha' => 0,
            'notes_homeroom' => 'Good progress',
            'qr_hash_token' => 'test-token-123',
            'is_locked' => true,
        ]);
    }

    public function test_verify_locked_report_card_returns_valid_data()
    {
        $reportCard = $this->createLockedReportCard();

        $response = $this->get('/verify/' . $reportCard->qr_hash_token);

        $response->assertStatus(200);
        $response->assertJson([
            'valid' => true,
            'message' => 'VALID - Rapor Resmi Terverifikasi',
        ]);
        $response->assertJsonFragment([
            'nama_siswa' => 'Student Test',
            'nisn' => '12345',
        ]);
    }

    public function test_verify_unlocked_report_card_returns_error()
    {
        $academicYear = AcademicYear::create([
            'name' => '2024/2025',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $teacher = User::create([
            'name' => 'Teacher Test',
            'email' => 'teacher2@verify.com',
            'password' => bcrypt('password'),
            'role' => 'teacher',
        ]);

        $class = ClassModel::create([
            'name' => 'Class 1A',
            'grade_level' => 10,
            'academic_year_id' => $academicYear->id,
            'homeroom_teacher_id' => $teacher->id,
        ]);

        $user = User::create([
            'name' => 'Student Test',
            'email' => 'student2@test.com',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        $student = Student::create([
            'user_id' => $user->id,
            'nis' => '002',
            'nisn' => '12346',
            'gender' => 'L',
            'birth_date' => '2008-01-01',
            'class_id' => $class->id,
        ]);

        $reportCard = ReportCard::create([
            'student_id' => $student->id,
            'academic_year_id' => $academicYear->id,
            'class_id' => $class->id,
            'final_attendance_sick' => 2,
            'final_attendance_permission' => 1,
            'final_attendance_alpha' => 0,
            'notes_homeroom' => 'Good progress',
            'qr_hash_token' => 'unlocked-token',
            'is_locked' => false,
        ]);

        $response = $this->get('/verify/' . $reportCard->qr_hash_token);

        $response->assertStatus(404);
        $response->assertJson([
            'valid' => false,
        ]);
    }

    public function test_verify_with_wrong_token_returns_error()
    {
        $this->createLockedReportCard();

        $response = $this->get('/verify/wrong-token');

        $response->assertStatus(404);
        $response->assertJson([
            'valid' => false,
        ]);
    }

    public function test_verify_with_nonexistent_token_returns_error()
    {
        $response = $this->get('/verify/nonexistent-token-123');

        $response->assertStatus(404);
        $response->assertJson([
            'valid' => false,
        ]);
    }

    public function test_verify_locked_report_card_renders_html_view_when_requested()
    {
        $reportCard = $this->createLockedReportCard();

        $response = $this->get('/verify/' . $reportCard->qr_hash_token . '?format=html');

        $response->assertStatus(200);
        $response->assertSee('DOKUMEN VALID');
        $response->assertSee('Student Test');
        $response->assertSee('12345');
    }

    public function test_verify_unlocked_or_invalid_report_card_renders_html_view_when_requested()
    {
        $response = $this->get('/verify/invalid-token-123?format=html');

        $response->assertStatus(404);
        $response->assertSee('TIDAK VALID');
    }
}
