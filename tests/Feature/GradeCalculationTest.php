<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Assessment;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\StudentScore;
use App\Models\Subject;
use App\Models\TeacherSubjectClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeCalculationTest extends TestCase
{
    use RefreshDatabase;

    private function createTestData(): array
    {
        $teacher = User::create([
            'name' => 'Teacher Test',
            'email' => 'teacher@test.com',
            'password' => bcrypt('password'),
            'role' => 'teacher',
        ]);

        $subject = Subject::create([
            'name' => 'Mathematics',
            'code' => 'MATH101',
            'category' => 'wajib',
        ]);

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

        $teacherSubjectClass = TeacherSubjectClass::create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
        ]);

        $student = User::create([
            'name' => 'Student Test',
            'email' => 'student@test.com',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        $studentRecord = Student::create([
            'user_id' => $student->id,
            'nis' => '001',
            'nisn' => '12345',
            'gender' => 'L',
            'birth_date' => '2008-01-01',
            'class_id' => $class->id,
        ]);

        $assessment1 = Assessment::create([
            'teacher_subject_class_id' => $teacherSubjectClass->id,
            'title' => 'Quiz 1',
            'type' => 'formative',
            'weight' => 20.00,
        ]);

        $assessment2 = Assessment::create([
            'teacher_subject_class_id' => $teacherSubjectClass->id,
            'title' => 'Midterm',
            'type' => 'uts',
            'weight' => 30.00,
        ]);

        StudentScore::create([
            'assessment_id' => $assessment1->id,
            'student_id' => $studentRecord->id,
            'score' => 80.00,
        ]);

        StudentScore::create([
            'assessment_id' => $assessment2->id,
            'student_id' => $studentRecord->id,
            'score' => 90.00,
        ]);

        return [
            'teacherSubjectClass' => $teacherSubjectClass,
            'studentRecord' => $studentRecord,
        ];
    }

    public function test_calculate_final_score_with_weights()
    {
        $data = $this->createTestData();

        $service = new \App\Services\GradeCalculationService();
        $result = $service->calculateFinalScore(
            $data['studentRecord']->id,
            $data['teacherSubjectClass']->id
        );

        $expected = round((80 * 20 + 90 * 30) / (20 + 30), 2);
        $this->assertEquals($expected, $result);
    }

    public function test_calculate_final_score_returns_null_when_no_scores()
    {
        $teacher = User::create([
            'name' => 'Teacher Test 2',
            'email' => 'teacher2@test.com',
            'password' => bcrypt('password'),
            'role' => 'teacher',
        ]);

        $subject = Subject::create([
            'name' => 'Science',
            'code' => 'SCI101',
            'category' => 'wajib',
        ]);

        $academicYear = AcademicYear::create([
            'name' => '2024/2025',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $class = ClassModel::create([
            'name' => 'Class 1B',
            'grade_level' => 10,
            'academic_year_id' => $academicYear->id,
            'homeroom_teacher_id' => $teacher->id,
        ]);

        $teacherSubjectClass = TeacherSubjectClass::create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
        ]);

        $service = new \App\Services\GradeCalculationService();
        $result = $service->calculateFinalScore(1, $teacherSubjectClass->id);

        $this->assertNull($result);
    }

    public function test_generate_narrative_description_for_excellent_score()
    {
        $service = new \App\Services\GradeCalculationService();
        $result = $service->generateNarrativeDescription(95.00);

        $this->assertStringContainsString('penguasaan', $result);
        $this->assertStringContainsString('sangat', $result);
    }

    public function test_generate_narrative_description_for_good_score()
    {
        $service = new \App\Services\GradeCalculationService();
        $result = $service->generateNarrativeDescription(85.00);

        $this->assertStringContainsString('penguasaan', $result);
        $this->assertStringNotContainsString('sangat', $result);
    }

    public function test_generate_narrative_description_for_passing_score()
    {
        $service = new \App\Services\GradeCalculationService();
        $result = $service->generateNarrativeDescription(70.00);

        $this->assertStringContainsString('pemahaman', $result);
    }

    public function test_generate_narrative_description_for_failing_score()
    {
        $service = new \App\Services\GradeCalculationService();
        $result = $service->generateNarrativeDescription(55.00);

        $this->assertStringContainsString('pendampingan', $result);
    }
}
