<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\ReportCard;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportCardPdfTest extends TestCase
{
    use RefreshDatabase;

    private School $school;
    private User $teacher;
    private User $studentUser;
    private Student $student;
    private ReportCard $reportCard;

    protected function setUp(): void
    {
        parent::setUp();

        $this->school = School::create([
            'name'                => 'SMK Veyra Nusantara',
            'code'                => 'smkveyra',
            'npsn'                => '88776655',
            'level'               => 'SMK',
            'principal_name'      => 'Prof. Dr. Irwan Hidayat, M.Kom.',
            'principal_nip'       => '198001012005011002',
            'status'              => 'active',
        ]);

        $this->teacher = User::create([
            'name'      => 'Guru Wali Kelas',
            'email'     => 'guru.wali@smkveyra.sch.id',
            'password'  => bcrypt('password'),
            'role'      => 'teacher',
            'school_id' => $this->school->id,
        ]);

        $this->studentUser = User::create([
            'name'      => 'Bintang Pelajar',
            'email'     => 'bintang@siswa.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
            'school_id' => $this->school->id,
        ]);

        $academicYear = AcademicYear::create([
            'school_id' => $this->school->id,
            'name'      => '2026/2027',
            'semester'  => 'Ganjil',
            'is_active' => true,
        ]);

        $class = ClassModel::create([
            'school_id'           => $this->school->id,
            'name'                => 'X RPL-1',
            'grade_level'         => 10,
            'academic_year_id'    => $academicYear->id,
            'homeroom_teacher_id' => $this->teacher->id,
        ]);

        $this->student = Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $this->studentUser->id,
            'nis'        => '1001',
            'nisn'       => '0011223344',
            'gender'     => 'L',
            'birth_date' => '2008-01-01',
            'class_id'   => $class->id,
        ]);

        $this->reportCard = ReportCard::create([
            'school_id'                   => $this->school->id,
            'student_id'                  => $this->student->id,
            'academic_year_id'            => $academicYear->id,
            'class_id'                    => $class->id,
            'final_attendance_sick'       => 0,
            'final_attendance_permission' => 1,
            'final_attendance_alpha'      => 0,
            'notes_homeroom'              => 'Prestasi luar biasa, pertahankan prestasimu!',
            'qr_hash_token'               => 'test_token_1234567890',
            'is_locked'                   => true,
        ]);
    }

    public function test_academic_report_card_pdf_can_be_downloaded()
    {
        $response = $this->actingAs($this->teacher)
            ->get(route('report-cards.pdf', ['id' => $this->reportCard->id]));

        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_cover_pdf_can_be_downloaded()
    {
        $response = $this->actingAs($this->teacher)
            ->get(route('report-cards.cover-pdf', ['id' => $this->reportCard->id]));

        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_biodata_pdf_can_be_downloaded()
    {
        $response = $this->actingAs($this->teacher)
            ->get(route('report-cards.biodata-pdf', ['id' => $this->reportCard->id]));

        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_full_bundle_pdf_can_be_downloaded()
    {
        $response = $this->actingAs($this->teacher)
            ->get(route('report-cards.bundle-pdf', ['id' => $this->reportCard->id]));

        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_unlocked_report_card_rejects_download()
    {
        $this->reportCard->update(['is_locked' => false]);

        $response = $this->actingAs($this->teacher)
            ->get(route('report-cards.pdf', ['id' => $this->reportCard->id]));

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_student_can_download_own_pdf_but_not_others()
    {
        // 1. Own PDF
        $responseOwn = $this->actingAs($this->studentUser)
            ->get(route('report-cards.bundle-pdf', ['id' => $this->reportCard->id]));
        $responseOwn->assertStatus(200);

        // 2. Other student
        $otherUser = User::create([
            'name'      => 'Siswa Lain',
            'email'     => 'lain@siswa.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
            'school_id' => $this->school->id,
        ]);

        $responseOther = $this->actingAs($otherUser)
            ->get(route('report-cards.bundle-pdf', ['id' => $this->reportCard->id]));
        $responseOther->assertStatus(403);
    }

    public function test_can_update_extracurriculars_and_achievements_and_render_in_pdf()
    {
        $this->reportCard->update(['is_locked' => false]); // F2: lock now blocks edits

        $response = $this->actingAs($this->teacher)
            ->put(route('reports.update', ['id' => $this->reportCard->id]), [
                'notes_homeroom'              => 'Siswa yang sangat berprestasi dan berbakat.',
                'final_attendance_sick'       => 1,
                'final_attendance_permission' => 2,
                'final_attendance_alpha'      => 0,
                'extracurriculars'            => [
                    [
                        'name'      => 'Klub Robotik & Coding',
                        'predicate' => 'A (Sangat Baik)',
                        'notes'     => 'Merancang robot otomatis dan aktif dalam kompetisi IT.',
                    ],
                ],
                'achievements'                => [
                    [
                        'name'     => 'Juara 1 Lomba Coding Tingkat Provinsi',
                        'category' => 'Teknologi',
                        'notes'    => 'Diselenggarakan oleh Dinas Pendidikan Provinsi.',
                    ],
                ],
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->reportCard->refresh();
        $this->assertCount(1, $this->reportCard->extracurriculars);
        $this->assertEquals('Klub Robotik & Coding', $this->reportCard->extracurriculars[0]['name']);
        $this->assertCount(1, $this->reportCard->achievements);
        $this->assertEquals('Juara 1 Lomba Coding Tingkat Provinsi', $this->reportCard->achievements[0]['name']);

        // Download bundle PDF to ensure it compiles without error
        // F17: bundle-pdf hanya boleh terkunci; relock sebelum cek PDF.
        $this->reportCard->update(['is_locked' => true]);
        $pdfResponse = $this->actingAs($this->teacher)
            ->get(route('report-cards.bundle-pdf', ['id' => $this->reportCard->id]));
        $pdfResponse->assertStatus(200);
        $this->assertEquals('application/pdf', $pdfResponse->headers->get('content-type'));
    }
}
