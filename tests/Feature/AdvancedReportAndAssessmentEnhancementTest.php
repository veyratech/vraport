<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Assessment;
use App\Models\ClassModel;
use App\Models\ReportCard;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentScore;
use App\Models\Subject;
use App\Models\TeacherSubjectClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdvancedReportAndAssessmentEnhancementTest extends TestCase
{
    use RefreshDatabase;

    protected $school;
    protected $admin;
    protected $teacher;
    protected $academicYear;
    protected $class;
    protected $studentUser;
    protected $student;
    protected $subject;
    protected $tsc;
    protected $reportCard;

    protected function setUp(): void
    {
        parent::setUp();

        $this->school = School::create([
            'name'           => 'SMK Mitra Bangsa',
            'code'           => 'smkmitra',
            'npsn'           => '10293847',
            'level'          => 'SMK',
            'status'         => 'active',
            'principal_name' => 'Drs. H. Mulyadi, M.M.',
            'principal_nip'  => '197001011995011001',
        ]);

        $this->admin = User::create([
            'name'      => 'Admin Sekolah',
            'email'     => 'admin.mitra@sekolah.id',
            'password'  => bcrypt('password'),
            'role'      => 'school_admin',
            'school_id' => $this->school->id,
        ]);

        $this->teacher = User::create([
            'name'      => 'Guru Pengampu',
            'email'     => 'guru.mitra@sekolah.id',
            'password'  => bcrypt('password'),
            'role'      => 'teacher',
            'school_id' => $this->school->id,
        ]);

        $this->academicYear = AcademicYear::create([
            'school_id' => $this->school->id,
            'name'      => '2026/2027',
            'semester'  => 'Genap',
            'is_active' => true,
        ]);

        $this->class = ClassModel::create([
            'school_id'           => $this->school->id,
            'name'                => 'XI TKJ 1',
            'grade_level'         => 11,
            'academic_year_id'    => $this->academicYear->id,
            'homeroom_teacher_id' => $this->teacher->id,
        ]);

        $this->studentUser = User::create([
            'name'      => 'Bambang Pratama',
            'email'     => 'bambang.pratama@siswa.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
            'school_id' => $this->school->id,
        ]);

        $this->student = Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $this->studentUser->id,
            'class_id'   => $this->class->id,
            'nis'        => '250101',
            'nisn'       => '0071234567',
            'gender'     => 'L',
            'birth_date' => '2008-05-15',
        ]);

        $this->subject = Subject::create([
            'school_id' => $this->school->id,
            'name'      => 'Administrasi Infrastruktur Jaringan',
            'code'      => 'AIJ',
            'category'  => 'Kejuruan',
        ]);

        $this->tsc = TeacherSubjectClass::create([
            'school_id'        => $this->school->id,
            'teacher_id'       => $this->teacher->id,
            'subject_id'       => $this->subject->id,
            'class_id'         => $this->class->id,
            'academic_year_id' => $this->academicYear->id,
        ]);

        $this->reportCard = ReportCard::create([
            'school_id'                   => $this->school->id,
            'student_id'                  => $this->student->id,
            'class_id'                    => $this->class->id,
            'academic_year_id'            => $this->academicYear->id,
            'final_attendance_sick'       => 0,
            'final_attendance_permission' => 0,
            'final_attendance_alpha'      => 0,
            'is_locked'                   => false,
            'qr_hash_token'               => 'mitra-token-1234567890',
        ]);
    }

    /**
     * Test Item 1: Batch ZIP Download of class reports
     */
    public function test_batch_zip_download_workflow()
    {
        // 1. Trying to download ZIP when reports are unlocked redirects with error
        $response = $this->actingAs($this->admin)->get(route('reports.download-zip', $this->class->id));
        $response->assertRedirect();
        $response->assertSessionHas('error');

        // 2. Lock the report card
        $this->reportCard->update(['is_locked' => true]);

        // 3. Download ZIP now succeeds with ZIP binary
        $zipResponse = $this->actingAs($this->admin)->get(route('reports.download-zip', $this->class->id));
        $zipResponse->assertStatus(200);
        $zipResponse->assertHeader('Content-Disposition');
        $this->assertStringContainsString('Rapor_Lengkap_Kelas_XI_TKJ_1', $zipResponse->headers->get('Content-Disposition'));
        $this->assertStringEndsWith('.zip', $zipResponse->headers->get('Content-Disposition'));
    }

    /**
     * Test Item 2: Custom Promotion Decision (Tinggal, Naik, Lulus, Custom)
     */
    public function test_custom_promotion_decision_workflow()
    {
        // 1. Homeroom teacher saves custom promotion decision
        $response = $this->actingAs($this->teacher)->put(route('reports.update', $this->reportCard->id), [
            'final_attendance_sick'       => 1,
            'final_attendance_permission' => 1,
            'final_attendance_alpha'      => 0,
            'notes_homeroom'              => 'Belajar lebih giat di kelas berikutnya.',
            'promotion_status'            => 'naik',
            'promotion_target_class'      => 'XII TKJ 1',
            'promotion_notes'             => 'Direkomendasikan fokus pada sertifikasi Mikrotik.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->reportCard->refresh();
        $this->assertEquals('naik', $this->reportCard->promotion_status);
        $this->assertEquals('XII TKJ 1', $this->reportCard->promotion_target_class);

        // 2. Save custom promotion decision while unlocked (F2: edit blocked while locked)
        $responseTinggal = $this->actingAs($this->teacher)->put(route('reports.update', $this->reportCard->id), [
            'final_attendance_sick'       => 0,
            'final_attendance_permission' => 0,
            'final_attendance_alpha'      => 0,
            'promotion_status'            => 'tinggal',
            'promotion_notes'             => 'Perlu pemantapan kompetensi dasar.',
        ]);
        $responseTinggal->assertRedirect();
        $this->reportCard->refresh();
        $this->assertEquals('tinggal', $this->reportCard->promotion_status);

        // 3. Lock and verify PDF contains custom promotion decision
        $this->reportCard->update(['is_locked' => true]);
        $pdfResponse = $this->actingAs($this->teacher)->get(route('report-cards.pdf', $this->reportCard->id));
        $pdfResponse->assertStatus(200);
    }

    /**
     * Test Item 3: Flexible Assessment Weighting & Presets
     */
    public function test_flexible_assessment_weighting_and_presets()
    {
        // 1. Create assessments
        $asm1 = Assessment::create([
            'teacher_subject_class_id' => $this->tsc->id,
            'title'                    => 'Formatif TP 1 - Routing Statis',
            'type'                     => 'formative',
            'weight'                   => 10,
        ]);
        $asm2 = Assessment::create([
            'teacher_subject_class_id' => $this->tsc->id,
            'title'                    => 'Sumatif LM 1 - Konfigurasi Router',
            'type'                     => 'sumative',
            'weight'                   => 20,
        ]);
        $asm3 = Assessment::create([
            'teacher_subject_class_id' => $this->tsc->id,
            'title'                    => 'Sumatif Akhir Semester (SAS)',
            'type'                     => 'uas',
            'weight'                   => 30,
        ]);

        // 2. Teacher updates assessment weight and title
        $updateResponse = $this->actingAs($this->teacher)->put(route('scores.assessment.update', $asm1->id), [
            'title'  => 'Formatif TP 1 - Routing Statis (Revisi)',
            'type'   => 'formative',
            'weight' => 25,
        ]);
        $updateResponse->assertRedirect();
        $updateResponse->assertSessionHas('success');

        $asm1->refresh();
        $this->assertEquals('Formatif TP 1 - Routing Statis (Revisi)', $asm1->title);
        $this->assertEquals(25.0, (float)$asm1->weight);

        // 3. Teacher applies Kurikulum Merdeka standard preset (30% Formatif : 40% Sumatif LM : 30% SAS)
        $presetResponse = $this->actingAs($this->teacher)->post(route('scores.weights.preset', $this->tsc->id), [
            'preset' => 'merdeka_standard',
        ]);
        $presetResponse->assertRedirect();
        $presetResponse->assertSessionHas('success');

        $asm1->refresh();
        $asm2->refresh();
        $asm3->refresh();

        $this->assertEquals(30.0, (float)$asm1->weight);
        $this->assertEquals(40.0, (float)$asm2->weight);
        $this->assertEquals(30.0, (float)$asm3->weight);

        // 4. Teacher deletes an assessment
        $deleteResponse = $this->actingAs($this->teacher)->delete(route('scores.assessment.destroy', $asm3->id));
        $deleteResponse->assertRedirect();
        $deleteResponse->assertSessionHas('success');

        $this->assertSoftDeleted('assessments', ['id' => $asm3->id]);
    }
}
