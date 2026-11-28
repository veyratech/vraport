<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\P5Project;
use App\Models\P5ProjectTarget;
use App\Models\P5Score;
use App\Models\P5StudentNote;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class P5KurikulumMerdekaModuleTest extends TestCase
{
    use RefreshDatabase;

    protected $school;
    protected $admin;
    protected $teacher;
    protected $academicYear;
    protected $class;
    protected $studentUser;
    protected $student;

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
            'name'      => 'Guru Fasilitator P5',
            'email'     => 'fasilitator.mitra@sekolah.id',
            'password'  => bcrypt('password'),
            'role'      => 'teacher',
            'school_id' => $this->school->id,
        ]);

        $this->academicYear = AcademicYear::create([
            'school_id' => $this->school->id,
            'name'      => '2026/2027',
            'semester'  => 'Ganjil',
            'is_active' => true,
        ]);

        $this->class = ClassModel::create([
            'school_id'           => $this->school->id,
            'name'                => 'X TKJ 1',
            'grade_level'         => 10,
            'academic_year_id'    => $this->academicYear->id,
            'homeroom_teacher_id' => $this->teacher->id,
        ]);

        $this->studentUser = User::create([
            'name'      => 'Rizky Ramadhan',
            'email'     => 'rizky.ramadhan@siswa.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
            'school_id' => $this->school->id,
        ]);

        $this->student = Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $this->studentUser->id,
            'class_id'   => $this->class->id,
            'nis'        => '260101',
            'nisn'       => '0081234567',
            'gender'     => 'L',
            'birth_date' => '2009-03-21',
        ]);
    }

    public function test_teacher_can_view_p5_index_and_create_project()
    {
        $response = $this->actingAs($this->teacher)->get(route('p5.index', ['class_id' => $this->class->id]));
        $response->assertStatus(200);
        $response->assertSee('Rapor Projek Penguatan Profil Pelajar Pancasila');

        // Store P5 project
        $storeResponse = $this->actingAs($this->teacher)->post(route('p5.store'), [
            'class_id'       => $this->class->id,
            'theme'          => 'Gaya Hidup Berkelanjutan',
            'title'          => 'Pengolahan Sampah Plastik Menjadi Ecobrick Kreatif',
            'description'    => 'Melatih kemandirian dan gotong royong dalam mengelola limbah sekolah.',
            'facilitator_id' => $this->teacher->id,
        ]);

        $storeResponse->assertRedirect();
        $this->assertDatabaseHas('p5_projects', [
            'school_id' => $this->school->id,
            'class_id'  => $this->class->id,
            'theme'     => 'Gaya Hidup Berkelanjutan',
            'title'     => 'Pengolahan Sampah Plastik Menjadi Ecobrick Kreatif',
        ]);
    }

    public function test_teacher_can_manage_targets_and_scores()
    {
        $project = P5Project::create([
            'school_id'        => $this->school->id,
            'academic_year_id' => $this->academicYear->id,
            'class_id'         => $this->class->id,
            'theme'            => 'Kearifan Lokal',
            'title'            => 'Eksplorasi Budaya Tradisional',
            'description'      => 'Mengenal dan melestarikan budaya lokal.',
            'facilitator_id'   => $this->teacher->id,
        ]);

        // Add Target
        $targetResponse = $this->actingAs($this->teacher)->post(route('p5.targets.store', $project->id), [
            'dimension'   => 'Bergotong Royong',
            'element'     => 'Kolaborasi',
            'sub_element' => 'Menyelaraskan tindakan sendiri dengan tindakan kelompok.',
        ]);
        $targetResponse->assertRedirect();

        $target = P5ProjectTarget::where('p5_project_id', $project->id)->first();
        $this->assertNotNull($target);
        $this->assertEquals('Bergotong Royong', $target->dimension);

        // Save Scores (BSH) & Notes
        $scoreResponse = $this->actingAs($this->teacher)->post(route('p5.scores.save', $project->id), [
            'scores' => [
                $target->id => [
                    $this->student->id => 'BSH',
                ],
            ],
            'notes' => [
                $this->student->id => 'Ananda sangat aktif memimpin kelompok pembuatan karya.',
            ],
        ]);
        $scoreResponse->assertRedirect();

        $this->assertDatabaseHas('p5_scores', [
            'p5_project_target_id' => $target->id,
            'student_id'           => $this->student->id,
            'predicate'            => 'BSH',
        ]);

        $this->assertDatabaseHas('p5_student_notes', [
            'p5_project_id' => $project->id,
            'student_id'    => $this->student->id,
            'process_notes' => 'Ananda sangat aktif memimpin kelompok pembuatan karya.',
        ]);
    }

    public function test_p5_pdf_report_card_can_be_downloaded()
    {
        $project = P5Project::create([
            'school_id'        => $this->school->id,
            'academic_year_id' => $this->academicYear->id,
            'class_id'         => $this->class->id,
            'theme'            => 'Rekayasa dan Teknologi',
            'title'            => 'Rancang Bangun Robot Pemilah Sampah',
            'facilitator_id'   => $this->teacher->id,
        ]);

        $target = P5ProjectTarget::create([
            'p5_project_id' => $project->id,
            'dimension'     => 'Bernalar Kritis',
            'element'       => 'Memperoleh Informasi',
            'sub_element'   => 'Mengidentifikasi dan menganalisis gagasan solutif.',
        ]);

        P5Score::create([
            'p5_project_target_id' => $target->id,
            'student_id'           => $this->student->id,
            'predicate'            => 'SAB',
        ]);

        P5StudentNote::create([
            'p5_project_id' => $project->id,
            'student_id'    => $this->student->id,
            'process_notes' => 'Karya inovasi teknologi yang dihasilkan sangat luar biasa.',
        ]);

        // Download Single PDF
        $pdfResponse = $this->actingAs($this->teacher)->get(route('p5.student.pdf', [
            'projectId' => $project->id,
            'studentId' => $this->student->id,
        ]));
        $pdfResponse->assertStatus(200);
        $this->assertEquals('application/pdf', $pdfResponse->headers->get('content-type'));

        // Download Class ZIP
        $zipResponse = $this->actingAs($this->teacher)->get(route('p5.download-zip', $project->id));
        $zipResponse->assertStatus(200);
        $zipResponse->assertHeader('Content-Disposition');
        $this->assertStringEndsWith('.zip', $zipResponse->headers->get('Content-Disposition'));
    }

    public function test_student_can_view_p5_in_portal_and_download_pdf()
    {
        $project = P5Project::create([
            'school_id'        => $this->school->id,
            'academic_year_id' => $this->academicYear->id,
            'class_id'         => $this->class->id,
            'theme'            => 'Kewirausahaan',
            'title'            => 'Bazar Produk Kreatif Daur Ulang',
            'facilitator_id'   => $this->teacher->id,
        ]);

        $response = $this->actingAs($this->studentUser)->get(route('student.p5'));
        $response->assertStatus(200);
        $response->assertSee('Bazar Produk Kreatif Daur Ulang');
        $response->assertSee('Kewirausahaan');

        // Student downloads own PDF
        $pdfResponse = $this->actingAs($this->studentUser)->get(route('student.p5.pdf', $project->id));
        $pdfResponse->assertStatus(200);
        $this->assertEquals('application/pdf', $pdfResponse->headers->get('content-type'));
    }
}
