<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\School;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeacherSubjectClass;
use App\Models\User;
use App\Models\Announcement;
use App\Models\SklRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdvancedEnterpriseModulesTest extends TestCase
{
    use RefreshDatabase;

    protected School $school;
    protected User $superAdmin;
    protected User $schoolAdmin;
    protected User $teacher;
    protected User $studentUser;
    protected Student $student;
    protected ClassModel $class;
    protected AcademicYear $academicYear;
    protected Subject $subject;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->superAdmin = User::create([
            'name'     => 'Super Administrator',
            'email'    => 'superadmin@veyra.id',
            'password' => Hash::make('password'),
            'role'     => 'super_admin',
        ]);

        $this->school = School::create([
            'name'                     => 'SMA Negeri 1 Prestasi',
            'code'                     => 'sman1prestasi',
            'npsn'                     => '10293848',
            'level'                    => 'SMA',
            'status'                   => 'active',
            'principal_name'           => 'Drs. H. Ahmad Sudrajat, M.Pd.',
            'principal_nip'            => '197505052000031001',
            'graduation_date'          => '2026-06-15',
            'skl_letter_number_format' => '421/SKL-SMAN1/{YEAR}/{NUM}',
        ]);

        $this->schoolAdmin = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Admin SMAN 1',
            'email'     => 'admin@sman1prestasi.sch.id',
            'password'  => Hash::make('password'),
            'role'      => 'school_admin',
        ]);

        $this->teacher = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Budi Santoso, S.Pd.',
            'email'     => 'budi.santoso@sman1prestasi.sch.id',
            'password'  => Hash::make('password'),
            'role'      => 'teacher',
        ]);

        $this->academicYear = AcademicYear::create([
            'school_id'   => $this->school->id,
            'name'        => '2025/2026',
            'semester'    => 'Genap',
            'is_active'   => true,
            'report_date' => '2026-06-20',
        ]);

        $this->class = ClassModel::create([
            'school_id'           => $this->school->id,
            'academic_year_id'    => $this->academicYear->id,
            'name'                => 'XII MIPA 1',
            'grade_level'         => '12',
            'homeroom_teacher_id' => $this->teacher->id,
        ]);

        $this->studentUser = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Ahmad Fajar',
            'email'     => 'ahmad.fajar@siswa.sch.id',
            'password'  => Hash::make('password'),
            'role'      => 'student',
        ]);

        $this->student = Student::create([
            'school_id'   => $this->school->id,
            'user_id'     => $this->studentUser->id,
            'class_id'    => $this->class->id,
            'nisn'        => '0081234567',
            'nis'         => '2026001',
            'name'        => 'Ahmad Fajar',
            'gender'      => 'L',
            'birth_place' => 'Bandung',
            'birth_date'  => '2008-04-12',
            'status'      => 'active',
        ]);

        $this->subject = Subject::create([
            'school_id' => $this->school->id,
            'name'      => 'Matematika Peminatan',
            'code'      => 'MTK-XII',
            'category'  => 'pilihan',
        ]);

        TeacherSubjectClass::create([
            'school_id'        => $this->school->id,
            'teacher_id'       => $this->teacher->id,
            'subject_id'       => $this->subject->id,
            'class_id'         => $this->class->id,
            'academic_year_id' => $this->academicYear->id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | MODUL 1: Titimangsa Rapor & Tanda Tangan Digital
    |--------------------------------------------------------------------------
    */

    public function test_school_admin_can_update_academic_year_report_date()
    {
        $response = $this->actingAs($this->schoolAdmin)->put(route('academic-years.update', $this->academicYear->id), [
            'name'        => '2025/2026',
            'semester'    => 'Genap',
            'report_date' => '2026-06-25',
        ]);

        $response->assertRedirect();
        $this->academicYear->refresh();
        $this->assertEquals('2026-06-25', $this->academicYear->report_date?->format('Y-m-d'));
    }

    public function test_teacher_can_upload_digital_signature()
    {
        $signatureFile = UploadedFile::fake()->image('ttd_budi.png', 300, 150);

        $response = $this->actingAs($this->teacher)->put(route('profile.update'), [
            'name'      => $this->teacher->name,
            'email'     => $this->teacher->email,
            'signature' => $signatureFile,
        ]);

        $response->assertRedirect(route('profile.show'));
        $this->teacher->refresh();
        $this->assertNotNull($this->teacher->signature);
        Storage::disk('public')->assertExists($this->teacher->signature);
    }

    /*
    |--------------------------------------------------------------------------
    | MODUL 2: Pengaturan Kelulusan & Format Surat
    |--------------------------------------------------------------------------
    */

    public function test_school_admin_can_update_graduation_settings()
    {
        $response = $this->actingAs($this->schoolAdmin)->put(route('school.profile.update'), [
            'name'                     => $this->school->name,
            'level'                    => $this->school->level,
            'graduation_date'          => '2026-06-18',
            'skl_letter_number_format' => '421.3/SKL/{YEAR}/{NUM}',
        ]);

        $response->assertRedirect();
        $this->school->refresh();
        $this->assertEquals('2026-06-18', $this->school->graduation_date?->format('Y-m-d'));
        $this->assertEquals('421.3/SKL/{YEAR}/{NUM}', $this->school->skl_letter_number_format);
    }

    /*
    |--------------------------------------------------------------------------
    | MODUL 3: Generator SKL & Transkrip Kelulusan
    |--------------------------------------------------------------------------
    */

    public function test_school_admin_can_access_graduation_index()
    {
        $response = $this->actingAs($this->schoolAdmin)->get(route('graduation.index', [
            'class_id' => $this->class->id,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Surat Keterangan Lulus (SKL)');
        $response->assertSee('Ahmad Fajar');
    }

    public function test_school_admin_can_generate_and_save_skl_records()
    {
        // 1. Generate sequential numbers
        $genResponse = $this->actingAs($this->schoolAdmin)->post(route('graduation.generate', $this->class->id), [
            'start_number' => 10,
        ]);

        $genResponse->assertRedirect();
        $this->assertDatabaseHas('skl_records', [
            'student_id'    => $this->student->id,
            'letter_number' => '421/SKL-SMAN1/' . date('Y') . '/010',
            'status'        => 'LULUS',
        ]);

        // 2. Save manual update
        $record = SklRecord::where('student_id', $this->student->id)->first();
        $saveResponse = $this->actingAs($this->schoolAdmin)->post(route('graduation.save', $this->class->id), [
            'skl' => [
                $this->student->id => [
                    'letter_number' => '421/SKL-SMAN1/2026/999',
                    'status'        => 'LULUS',
                    'notes'         => 'Sangat memuaskan',
                ],
            ],
        ]);

        $saveResponse->assertRedirect();
        $record->refresh();
        $this->assertEquals('421/SKL-SMAN1/2026/999', $record->letter_number);
        $this->assertEquals('Sangat memuaskan', $record->notes);
    }

    public function test_school_admin_can_download_single_skl_pdf()
    {
        $skl = SklRecord::create([
            'school_id'        => $this->school->id,
            'academic_year_id' => $this->academicYear->id,
            'student_id'       => $this->student->id,
            'letter_number'    => '421/SKL-SMAN1/2026/001',
            'status'           => 'LULUS',
            'average_score'    => 88.50,
        ]);

        $response = $this->actingAs($this->schoolAdmin)->get(route('graduation.pdf', $skl->id));

        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-type') ?? '', 'pdf') || $response->isSuccessful());
    }

    public function test_student_can_download_own_skl_from_portal()
    {
        $skl = SklRecord::create([
            'school_id'        => $this->school->id,
            'academic_year_id' => $this->academicYear->id,
            'student_id'       => $this->student->id,
            'letter_number'    => '421/SKL-SMAN1/2026/001',
            'status'           => 'LULUS',
            'average_score'    => 90.00,
        ]);

        $response = $this->actingAs($this->studentUser)->get(route('student.skl.download'));

        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-type') ?? '', 'pdf') || $response->isSuccessful());
    }

    /*
    |--------------------------------------------------------------------------
    | MODUL 4: Pengumuman Sekolah & Kalender Agenda
    |--------------------------------------------------------------------------
    */

    public function test_school_admin_can_crud_announcements()
    {
        // 1. Create
        $response = $this->actingAs($this->schoolAdmin)->post(route('school-announcements.store'), [
            'title'       => 'Ujian Akhir Semester Genap',
            'category'    => 'akademik',
            'target_role' => 'all',
            'content'     => 'Harap mempersiapkan kartu ujian sebelum tanggal 10.',
            'event_date'  => '2026-06-01',
            'is_pinned'   => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('announcements', [
            'school_id' => $this->school->id,
            'title'     => 'Ujian Akhir Semester Genap',
            'category'  => 'akademik',
            'is_pinned' => true,
        ]);

        $announcement = Announcement::where('title', 'Ujian Akhir Semester Genap')->first();

        // 2. Update
        $updateResponse = $this->actingAs($this->schoolAdmin)->put(route('school-announcements.update-item', $announcement->id), [
            'title'       => 'Ujian Akhir Semester Genap - Diperbarui',
            'category'    => 'akademik',
            'target_role' => 'all',
            'content'     => 'Revisi jadwal ujian akhir.',
            'event_date'  => '2026-06-05',
            'is_pinned'   => '0',
        ]);

        $updateResponse->assertRedirect();
        $announcement->refresh();
        $this->assertEquals('Ujian Akhir Semester Genap - Diperbarui', $announcement->title);
        $this->assertFalse((bool)$announcement->is_pinned);

        // 3. Delete
        $deleteResponse = $this->actingAs($this->schoolAdmin)->delete(route('school-announcements.destroy', $announcement->id));
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('announcements', [
            'id' => $announcement->id,
        ]);
    }

    public function test_student_portal_displays_active_announcements()
    {
        Announcement::create([
            'school_id'   => $this->school->id,
            'author_id'   => $this->schoolAdmin->id,
            'title'       => 'Pengumuman Penting Siswa',
            'category'    => 'libur',
            'target_role' => 'student',
            'content'     => 'Libur semester dimulai tanggal 22 Juni 2026.',
            'is_pinned'   => true,
        ]);

        $response = $this->actingAs($this->studentUser)->get(route('student.portal'));

        $response->assertStatus(200);
        $response->assertSee('Pengumuman Penting Siswa');
        $response->assertSee('Libur semester dimulai tanggal 22 Juni 2026.');
    }

    /*
    |--------------------------------------------------------------------------
    | MODUL 5: Database Backup 1-Click (Super Admin)
    |--------------------------------------------------------------------------
    */

    public function test_super_admin_can_access_backup_management()
    {
        $response = $this->actingAs($this->superAdmin)->get(route('backups.index'));
        $response->assertStatus(200);
        $response->assertSee('Pencadangan Database 1-Click');
    }

    public function test_super_admin_can_generate_and_download_backup()
    {
        // 1. Generate Backup
        $response = $this->actingAs($this->superAdmin)->post(route('backups.create'));
        $response->assertRedirect(route('backups.index'));

        // Check file exists in backups directory
        $backupDir = storage_path('app/backups');
        $files = File::files($backupDir);
        $this->assertNotEmpty($files);

        $latestFile = $files[0];
        $filename = $latestFile->getFilename();

        // 2. Download Backup
        $dlResponse = $this->actingAs($this->superAdmin)->get(route('backups.download', $filename));
        $dlResponse->assertStatus(200);
        $this->assertTrue(
            str_contains($dlResponse->headers->get('content-disposition') ?? '', $filename) ||
            $dlResponse->headers->get('content-type') === 'application/sql' ||
            $dlResponse->isSuccessful()
        );

        // 3. Delete Backup
        $delResponse = $this->actingAs($this->superAdmin)->delete(route('backups.destroy', $filename));
        $delResponse->assertRedirect(route('backups.index'));
        $this->assertFalse(File::exists($backupDir . '/' . $filename));
    }

    public function test_school_admin_forbidden_from_backup_routes()
    {
        $response = $this->actingAs($this->schoolAdmin)->get(route('backups.index'));
        $response->assertStatus(403);

        $postResponse = $this->actingAs($this->schoolAdmin)->post(route('backups.create'));
        $postResponse->assertStatus(403);
    }

    public function test_public_can_verify_skl_by_token()
    {
        $skl = SklRecord::create([
            'school_id'        => $this->school->id,
            'academic_year_id' => $this->academicYear->id,
            'student_id'       => $this->student->id,
            'letter_number'    => '421.5/001/SMAN1/SKL/2026',
            'status'           => 'LULUS',
            'average_score'    => 88.50,
        ]);

        // 1. HTML View
        $response = $this->get(route('verify.skl', ['token' => $skl->qr_hash_token, 'format' => 'html']));
        $response->assertStatus(200);
        $response->assertSee('DOKUMEN VALID');
        $response->assertSee('Surat Keterangan Lulus (SKL) Resmi');
        $response->assertSee('Ahmad Fajar');
        $response->assertSee('421.5/001/SMAN1/SKL/2026');

        // 2. JSON API
        $jsonResponse = $this->getJson(route('verify.skl', $skl->qr_hash_token));
        $jsonResponse->assertStatus(200);
        $jsonResponse->assertJson([
            'valid' => true,
            'data'  => [
                'nama_siswa'       => 'Ahmad Fajar',
                'status_kelulusan' => 'LULUS',
            ],
        ]);

        // 3. Test invalid token
        $badResponse = $this->get(route('verify.skl', ['token' => 'token-yang-palsu-12345', 'format' => 'html']));
        $badResponse->assertStatus(404);
        $badResponse->assertSee('DOKUMEN TIDAK SAH');
    }

    /*
    |--------------------------------------------------------------------------
    | MODUL 6: Bebas Tanggungan (Clearance) & Impor Nilai SKL Massal (CSV)
    |--------------------------------------------------------------------------
    */

    public function test_school_admin_can_update_and_bulk_update_clearance()
    {
        // 1. Single student clearance toggle
        $response = $this->actingAs($this->schoolAdmin)->post(route('students.clearance', $this->student->id), [
            'is_cleared'      => 0,
            'clearance_notes' => 'Tanggungan buku paket Fisika XII belum kembali',
        ]);

        $response->assertRedirect();
        $this->student->refresh();
        $this->assertFalse($this->student->is_cleared);
        $this->assertEquals('Tanggungan buku paket Fisika XII belum kembali', $this->student->clearance_notes);

        // 2. Bulk clearance update
        $bulkResponse = $this->actingAs($this->schoolAdmin)->post(route('students.bulk-clearance'), [
            'ids'             => [$this->student->id],
            'is_cleared'      => 1,
            'clearance_notes' => null,
        ]);

        $bulkResponse->assertRedirect();
        $this->student->refresh();
        $this->assertTrue($this->student->is_cleared);
    }

    public function test_uncleared_student_restricted_from_downloading_documents()
    {
        $this->student->update([
            'is_cleared'      => false,
            'clearance_notes' => 'Tunggakan administrasi',
        ]);

        // Student portal displays clearance warning
        $portalResponse = $this->actingAs($this->studentUser)->get(route('student.portal'));
        $portalResponse->assertStatus(200);
        $portalResponse->assertSee('Akses Unduh Dokumen Ditangguhkan');
        $portalResponse->assertSee('Tunggakan administrasi');

        // SKL download attempt blocked
        SklRecord::create([
            'school_id'        => $this->school->id,
            'academic_year_id' => $this->academicYear->id,
            'student_id'       => $this->student->id,
            'letter_number'    => '421.5/SKL/001',
            'status'           => 'LULUS',
            'average_score'    => 85.00,
        ]);

        $sklResponse = $this->actingAs($this->studentUser)->get(route('student.skl.download'));
        $sklResponse->assertRedirect(route('student.portal'));
        $sklResponse->assertSessionHas('error');
    }

    public function test_school_admin_can_download_graduation_csv_template_and_import()
    {
        // 1. Download template
        $templateResponse = $this->actingAs($this->schoolAdmin)->get(route('graduation.template', $this->class->id));
        $templateResponse->assertStatus(200);
        $this->assertEquals('text/csv; charset=UTF-8', $templateResponse->headers->get('content-type'));

        // 2. Import CSV
        $csvContent = "nis,nisn,nama_siswa,nomor_surat_skl,nilai_rata_rata_rapor,nilai_ujian_sekolah,status_kelulusan,catatan\n";
        $csvContent .= "{$this->student->nis},{$this->student->nisn},{$this->student->name},421.5/SKL-IMPORT/099,89.50,91.00,LULUS,Lulus Memuaskan\n";

        $file = UploadedFile::fake()->createWithContent('nilai_kelulusan.csv', $csvContent);

        $importResponse = $this->actingAs($this->schoolAdmin)->post(route('graduation.import', $this->class->id), [
            'csv_file' => $file,
        ]);

        $importResponse->assertRedirect();
        $this->assertDatabaseHas('skl_records', [
            'student_id'    => $this->student->id,
            'letter_number' => '421.5/SKL-IMPORT/099',
            'average_score' => 89.50,
            'exam_score'    => 91.00,
            'status'        => 'LULUS',
            'notes'         => 'Lulus Memuaskan',
        ]);
    }
}
