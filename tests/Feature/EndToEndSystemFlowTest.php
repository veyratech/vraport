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

class EndToEndSystemFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_end_to_end_educational_and_report_lifecycle()
    {
        // =========================================================================
        // TAHAP 1: SUPER ADMIN MENYIAPKAN SEKOLAH & MEMILIH KONTEKS SEKOLAH AKTIF
        // =========================================================================
        $school = School::create([
            'name'           => 'SMK Unggulan Antigravity',
            'code'           => 'smk_antigravity',
            'npsn'           => '69781234',
            'level'          => 'SMK',
            'address'        => 'Jl. Digital No. 99, Kota Bandung',
            'city'           => 'Kota Bandung',
            'principal_name' => 'Dr. Ir. Hendra Saputra, M.Pd.',
            'principal_nip'  => '197508172000031001',
            'status'         => 'active',
        ]);

        $superAdmin = User::create([
            'name'     => 'Super Administrator',
            'email'    => 'superadmin@antigravity.test',
            'password' => bcrypt('password'),
            'role'     => 'super_admin',
        ]);

        // Super Admin sets active school context
        $switchResponse = $this->actingAs($superAdmin)
            ->post(route('schools.switch-context'), ['school_id' => $school->id]);
        $switchResponse->assertRedirect();
        $this->assertEquals($school->id, session('superadmin_active_school_id'));

        // =========================================================================
        // TAHAP 2: ADMIN SEKOLAH MENGATUR TAHUN PELAJARAN, KELAS, MAPEL & GURU
        // =========================================================================
        $admin = User::create([
            'name'      => 'Admin SMK Unggulan',
            'email'     => 'admin@smk-antigravity.test',
            'password'  => bcrypt('password'),
            'role'      => 'school_admin',
            'school_id' => $school->id,
        ]);

        $academicYear = AcademicYear::create([
            'school_id' => $school->id,
            'name'      => '2026/2027',
            'semester'  => 'Ganjil',
            'is_active' => true,
        ]);

        $homeroomTeacher = User::create([
            'name'      => 'Siti Rohmah, S.Pd.',
            'email'     => 'siti@smk-antigravity.test',
            'password'  => bcrypt('password'),
            'role'      => 'teacher',
            'school_id' => $school->id,
            'nip'       => '198205122008012003',
        ]);

        $class = ClassModel::create([
            'school_id'           => $school->id,
            'name'                => 'X PPLG 1',
            'grade_level'         => 10,
            'academic_year_id'    => $academicYear->id,
            'homeroom_teacher_id' => $homeroomTeacher->id,
        ]);

        // Create 2 Students in the class
        $userStudent1 = User::create([
            'name'      => 'Ahmad Fauzi',
            'email'     => 'ahmad@siswa.test',
            'password'  => bcrypt('password'),
            'role'      => 'student',
            'school_id' => $school->id,
        ]);
        $student1 = Student::create([
            'school_id'  => $school->id,
            'user_id'    => $userStudent1->id,
            'class_id'   => $class->id,
            'nis'        => '260101',
            'nisn'       => '0089123456',
            'gender'     => 'Laki-laki',
            'birth_place'=> 'Bandung',
            'birth_date' => '2009-04-12',
            'religion'   => 'Islam',
            'address'    => 'Jl. Terusan Buah Batu No. 12',
        ]);

        $userStudent2 = User::create([
            'name'      => 'Budi Prakoso',
            'email'     => 'budi@siswa.test',
            'password'  => bcrypt('password'),
            'role'      => 'student',
            'school_id' => $school->id,
        ]);
        $student2 = Student::create([
            'school_id'  => $school->id,
            'user_id'    => $userStudent2->id,
            'class_id'   => $class->id,
            'nis'        => '260102',
            'nisn'       => '0089123457',
            'gender'     => 'Laki-laki',
            'birth_place'=> 'Cimahi',
            'birth_date' => '2009-08-20',
            'religion'   => 'Islam',
            'address'    => 'Jl. Cimahi Raya No. 44',
        ]);

        // Create Subjects & Plotting
        $subjectRPL = Subject::create([
            'school_id' => $school->id,
            'name'      => 'Pemrograman Web & Perangkat Bergerak',
            'code'      => 'PWPB',
            'category'  => 'Kejuruan',
        ]);
        $tscRPL = TeacherSubjectClass::create([
            'school_id'          => $school->id,
            'teacher_id'         => $homeroomTeacher->id,
            'subject_id'         => $subjectRPL->id,
            'class_id'           => $class->id,
            'academic_year_id'   => $academicYear->id,
        ]);

        // =========================================================================
        // TAHAP 3: GURU MENGINPUT ASESMEN FORMATIF & SUMATIF SERTA NILAI SISWA
        // =========================================================================
        $assessmentSummative = Assessment::create([
            'teacher_subject_class_id'  => $tscRPL->id,
            'title'                     => 'Sumatif Akhir Semester (SAS)',
            'type'                      => 'sumative',
            'weight'                    => 1.0,
        ]);

        // Input score: Student 1 gets 90, Student 2 gets 80
        StudentScore::create([
            'assessment_id' => $assessmentSummative->id,
            'student_id'    => $student1->id,
            'score'         => 90.0,
        ]);
        StudentScore::create([
            'assessment_id' => $assessmentSummative->id,
            'student_id'    => $student2->id,
            'score'         => 80.0,
        ]);

        // =========================================================================
        // TAHAP 4: WALI KELAS MENGELOLA REKAP RAPOR, CATATAN, EKSKUL & MENGUNCI RAPOR
        // =========================================================================
        // Access reports dashboard to generate report card instances
        $reportsIndex = $this->actingAs($homeroomTeacher)
            ->get(route('reports.index', ['class_id' => $class->id]));
        $reportsIndex->assertStatus(200);

        $rcStudent1 = ReportCard::where('student_id', $student1->id)
            ->where('academic_year_id', $academicYear->id)
            ->firstOrFail();

        // Update details (Absensi, Catatan, Ekskul & Prestasi)
        $updateDetailsResponse = $this->actingAs($homeroomTeacher)
            ->put(route('reports.update', $rcStudent1->id), [
                'final_attendance_sick'       => 1,
                'final_attendance_permission' => 0,
                'final_attendance_alpha'      => 0,
                'notes_homeroom'              => 'Pertahankan prestasi belajar dan keaktifan berkarya.',
                'extracurriculars'            => [
                    [
                        'name'      => 'Klub Desain UI/UX & Web',
                        'predicate' => 'A (Sangat Baik)',
                        'notes'     => 'Aktif memimpin proyek portofolio tim kelas.',
                    ],
                ],
                'achievements'                => [
                    [
                        'name'     => 'Juara 1 Lomba Web Design Antar-SMK',
                        'category' => 'Teknologi Informasi',
                        'notes'    => 'Diselenggarakan oleh Politeknik Negeri.',
                    ],
                ],
            ]);
        $updateDetailsResponse->assertRedirect();
        $updateDetailsResponse->assertSessionHas('success');

        // Bulk lock the class reports
        $bulkLockResponse = $this->actingAs($homeroomTeacher)
            ->post(route('reports.bulk-lock', $class->id));
        $bulkLockResponse->assertRedirect();
        $bulkLockResponse->assertSessionHas('success');

        $rcStudent1->refresh();
        $this->assertTrue($rcStudent1->is_locked);
        $this->assertNotEmpty($rcStudent1->qr_hash_token);

        // =========================================================================
        // TAHAP 5: VERIFIKASI BUKU LEGER KELAS (PREVIEW & CSV EXPORT)
        // =========================================================================
        $legerPreview = $this->actingAs($admin)
            ->get(route('reports.leger.preview', $class->id));
        $legerPreview->assertStatus(200);
        $legerPreview->assertSee('BUKU LEGER HASIL BELAJAR PESERTA DIDIK');
        $legerPreview->assertSee('Ahmad Fauzi');
        $legerPreview->assertSee('Budi Prakoso');
        $legerPreview->assertSee('PWPB');
        $legerPreview->assertSee('Rata-Rata Kelas');

        $legerCsv = $this->actingAs($admin)
            ->get(route('reports.leger', $class->id));
        $legerCsv->assertStatus(200);
        $this->assertStringContainsString('Leger_Nilai_X_PPLG_1.csv', $legerCsv->headers->get('Content-Disposition'));

        // =========================================================================
        // TAHAP 6: PORTAL SISWA MENGAKSES NILAI & MENGUNDUH BUNDEL RAPOR LENGKAP
        // =========================================================================
        $portalResponse = $this->actingAs($userStudent1)
            ->get(route('student.portal'));
        $portalResponse->assertStatus(200);
        $portalResponse->assertSee('Ahmad Fauzi');
        $portalResponse->assertSee('Klub Desain UI/UX & Web');
        $portalResponse->assertSee('Juara 1 Lomba Web Design Antar-SMK');
        $portalResponse->assertSee('Bundel Lengkap');

        // Download Full Booklet PDF (Cover + Biodata + Report Card)
        $bundlePdfResponse = $this->actingAs($userStudent1)
            ->get(route('report-cards.bundle-pdf', $rcStudent1->id));
        $bundlePdfResponse->assertStatus(200);
        $this->assertEquals('application/pdf', $bundlePdfResponse->headers->get('content-type'));

        // =========================================================================
        // TAHAP 7: VERIFIKASI PUBLIK KEASLIAN DOKUMEN VIA QR TOKEN (/verify/{token})
        // =========================================================================
        $verifyResponse = $this->get('/verify/' . $rcStudent1->qr_hash_token);
        $verifyResponse->assertStatus(200);
        $verifyResponse->assertJson([
            'valid'   => true,
            'message' => 'VALID - Rapor Resmi Terverifikasi',
            'data'    => [
                'nama_siswa'   => 'Ahmad Fauzi',
                'nisn'         => '0089123456',
                'nama_sekolah' => 'SMK Unggulan Antigravity',
            ],
        ]);
    }
}
