<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Assessment;
use App\Models\ClassModel;
use App\Models\ReportCard;
use App\Models\School;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeacherSubjectClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SidebarNavigationWebTest extends TestCase
{
    use RefreshDatabase;

    private School $school;
    private User $teacher;
    private User $admin;
    private ClassModel $class;
    private AcademicYear $academicYear;
    private Subject $subject;
    private TeacherSubjectClass $tsc;

    protected function setUp(): void
    {
        parent::setUp();

        $this->school = School::create([
            'name'           => 'SMK Veyra Nusantara',
            'code'           => 'smkveyra',
            'npsn'           => '12345678',
            'level'          => 'SMK',
            'principal_name' => 'Dr. H. Sulaiman',
            'status'         => 'active',
        ]);

        $this->admin = User::create([
            'name'      => 'Admin SMK',
            'email'     => 'admin@smk.id',
            'password'  => bcrypt('password'),
            'role'      => 'school_admin',
            'school_id' => $this->school->id,
        ]);

        $this->teacher = User::create([
            'name'      => 'Guru Bambang',
            'email'     => 'bambang@smk.id',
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
            'name'                => 'X RPL-1',
            'grade_level'         => 10,
            'academic_year_id'    => $this->academicYear->id,
            'homeroom_teacher_id' => $this->teacher->id,
        ]);

        $this->subject = Subject::create([
            'school_id' => $this->school->id,
            'code'      => 'PROG',
            'name'      => 'Pemrograman Web',
            'category'  => 'pilihan',
        ]);

        $this->tsc = TeacherSubjectClass::create([
            'academic_year_id' => $this->academicYear->id,
            'class_id'         => $this->class->id,
            'teacher_id'       => $this->teacher->id,
            'subject_id'       => $this->subject->id,
        ]);
    }

    public function test_students_management_workflow()
    {
        // 1. Index
        $response = $this->actingAs($this->admin)->get(route('students.index'));
        $response->assertStatus(200);
        $response->assertSee('Data Peserta Didik');

        // 2. Store
        $storeResponse = $this->actingAs($this->admin)->post(route('students.store'), [
            'name'       => 'Siswa Baru Teladan',
            'email'      => 'siswa.baru@smk.id',
            'nis'        => '9001',
            'nisn'       => '1122334455',
            'gender'     => 'L',
            'class_id'   => $this->class->id,
            'birth_date' => '2008-05-10',
        ]);
        $storeResponse->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students', ['nis' => '9001', 'nisn' => '1122334455']);

        // 3. Update
        $student = Student::where('nis', '9001')->first();
        $updateResponse = $this->actingAs($this->admin)->put(route('students.update', $student->id), [
            'name'       => 'Siswa Baru Teladan Updated',
            'email'      => 'siswa.baru@smk.id',
            'nis'        => '9001',
            'nisn'       => '1122334455',
            'gender'     => 'L',
            'class_id'   => $this->class->id,
        ]);
        $updateResponse->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('users', ['name' => 'Siswa Baru Teladan Updated']);

        // 4. Destroy
        $destroyResponse = $this->actingAs($this->admin)->delete(route('students.destroy', $student->id));
        $destroyResponse->assertRedirect(route('students.index'));
        $this->assertSoftDeleted('students', ['id' => $student->id]);
    }

    public function test_students_bulk_destroy()
    {
        $u1 = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Siswa Bulk 1',
            'email'     => 'siswa.bulk1@smk.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
        ]);
        $s1 = Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $u1->id,
            'class_id'   => $this->class->id,
            'nis'        => '9901',
            'nisn'       => '9900000001',
            'gender'     => 'L',
            'birth_date' => '2008-01-01',
        ]);

        $u2 = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Siswa Bulk 2',
            'email'     => 'siswa.bulk2@smk.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
        ]);
        $s2 = Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $u2->id,
            'class_id'   => $this->class->id,
            'nis'        => '9902',
            'nisn'       => '9900000002',
            'gender'     => 'P',
            'birth_date' => '2008-02-02',
        ]);

        $response = $this->actingAs($this->admin)->post(route('students.bulk-destroy'), [
            'ids' => [$s1->id, $s2->id],
        ]);

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success');
        $this->assertSoftDeleted('students', ['id' => $s1->id]);
        $this->assertSoftDeleted('students', ['id' => $s2->id]);
        $this->assertSoftDeleted('users', ['id' => $u1->id]);
        $this->assertSoftDeleted('users', ['id' => $u2->id]);
    }

    public function test_students_destroy_all_preserves_other_schools()
    {
        $otherSchool = School::create([
            'name'   => 'SMK Mitra',
            'code'   => 'smkmitra',
            'npsn'   => '55667788',
            'level'  => 'SMK',
            'status' => 'active',
        ]);
        $otherYear = AcademicYear::create([
            'school_id' => $otherSchool->id,
            'name'      => '2026/2027',
            'semester'  => 'Ganjil',
            'is_active' => true,
        ]);
        $otherUser = User::create([
            'school_id' => $otherSchool->id,
            'name'      => 'Siswa Lain',
            'email'     => 'siswa.lain@mitra.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
        ]);
        $otherClass = ClassModel::create([
            'school_id'           => $otherSchool->id,
            'academic_year_id'    => $otherYear->id,
            'name'                => 'X TKJ 1',
            'grade_level'         => 10,
            'homeroom_teacher_id' => $this->admin->id,
        ]);
        $otherStudent = Student::create([
            'school_id'  => $otherSchool->id,
            'user_id'    => $otherUser->id,
            'class_id'   => $otherClass->id,
            'nis'        => '8801',
            'nisn'       => '8800000001',
            'gender'     => 'L',
            'birth_date' => '2008-03-03',
        ]);

        $myUser = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Siswa Saya',
            'email'     => 'siswa.saya@smk.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
        ]);
        Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $myUser->id,
            'class_id'   => $this->class->id,
            'nis'        => '7701',
            'nisn'       => '7700000001',
            'gender'     => 'L',
            'birth_date' => '2008-04-04',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('students.destroy-all'));

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success');

        $this->assertEquals(0, Student::where('school_id', $this->school->id)->count());
        $this->assertDatabaseHas('students', ['id' => $otherStudent->id, 'deleted_at' => null]);
    }

    public function test_teachers_bulk_destroy()
    {
        $t1 = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Guru Bulk 1',
            'email'     => 'guru.bulk1@smk.id',
            'password'  => bcrypt('password'),
            'role'      => 'teacher',
        ]);
        $t2 = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Guru Bulk 2',
            'email'     => 'guru.bulk2@smk.id',
            'password'  => bcrypt('password'),
            'role'      => 'teacher',
        ]);

        $response = $this->actingAs($this->admin)->post(route('teachers.bulk-destroy'), [
            'ids' => [$t1->id, $t2->id],
        ]);

        $response->assertRedirect(route('teachers.index'));
        $response->assertSessionHas('success');
        $this->assertSoftDeleted('users', ['id' => $t1->id]);
        $this->assertSoftDeleted('users', ['id' => $t2->id]);
    }

    public function test_teachers_destroy_all_preserves_admin_and_other_schools()
    {
        $otherSchool = School::create([
            'name'   => 'SMA Bintang',
            'code'   => 'smabintang',
            'npsn'   => '77889900',
            'level'  => 'SMA',
            'status' => 'active',
        ]);
        $otherTeacher = User::create([
            'school_id' => $otherSchool->id,
            'name'      => 'Guru Lain',
            'email'     => 'guru.lain@bintang.id',
            'password'  => bcrypt('password'),
            'role'      => 'teacher',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('teachers.destroy-all'));

        $response->assertRedirect(route('teachers.index'));
        $response->assertSessionHas('success');

        // Admin account must not be deleted
        $this->assertDatabaseHas('users', ['id' => $this->admin->id, 'deleted_at' => null]);
        // Other school teacher must not be deleted
        $this->assertDatabaseHas('users', ['id' => $otherTeacher->id, 'deleted_at' => null]);
        // Teachers in this school must be deleted
        $this->assertEquals(0, User::where('school_id', $this->school->id)->where('role', 'teacher')->count());
    }

    public function test_classes_bulk_destroy()
    {
        $c1 = ClassModel::create([
            'school_id'           => $this->school->id,
            'academic_year_id'    => $this->academicYear->id,
            'name'                => 'Kelas Kosong 1',
            'grade_level'         => 10,
            'homeroom_teacher_id' => $this->teacher->id,
        ]);
        $c2 = ClassModel::create([
            'school_id'           => $this->school->id,
            'academic_year_id'    => $this->academicYear->id,
            'name'                => 'Kelas Kosong 2',
            'grade_level'         => 11,
            'homeroom_teacher_id' => $this->teacher->id,
        ]);

        $response = $this->actingAs($this->admin)->post(route('classes.bulk-destroy'), [
            'ids' => [$c1->id, $c2->id],
        ]);

        $response->assertRedirect(route('classes.index'));
        $response->assertSessionHas('success');
        $this->assertSoftDeleted('classes', ['id' => $c1->id]);
        $this->assertSoftDeleted('classes', ['id' => $c2->id]);
    }

    public function test_classes_destroy_all()
    {
        // Delete any existing students in this school first so classes can be deleted
        Student::where('school_id', $this->school->id)->delete();

        $response = $this->actingAs($this->admin)->delete(route('classes.destroy-all'));

        $response->assertRedirect(route('classes.index'));
        $response->assertSessionHas('success');
        $this->assertEquals(0, ClassModel::where('school_id', $this->school->id)->count());
    }

    public function test_subjects_management_workflow()
    {
        // 1. Index
        $response = $this->actingAs($this->admin)->get(route('subjects.index'));
        $response->assertStatus(200);
        $response->assertSee('Kurikulum &amp; Mata Pelajaran', false);

        // 2. Store
        $storeResponse = $this->actingAs($this->admin)->post(route('subjects.store'), [
            'code'     => 'DB',
            'name'     => 'Basis Data',
            'category' => 'pilihan',
        ]);
        $storeResponse->assertRedirect(route('subjects.index'));
        $this->assertDatabaseHas('subjects', ['code' => 'DB', 'name' => 'Basis Data']);

        // 3. Update
        $subject = Subject::where('code', 'DB')->first();
        $updateResponse = $this->actingAs($this->admin)->put(route('subjects.update', $subject->id), [
            'code'     => 'DBD',
            'name'     => 'Basis Data Relasional',
            'category' => 'pilihan',
        ]);
        $updateResponse->assertRedirect(route('subjects.index'));
        $this->assertDatabaseHas('subjects', ['code' => 'DBD']);

        // 4. Destroy
        $destroyResponse = $this->actingAs($this->admin)->delete(route('subjects.destroy', $subject->id));
        $destroyResponse->assertRedirect(route('subjects.index'));
        $this->assertSoftDeleted('subjects', ['id' => $subject->id]);
    }

    public function test_subjects_bulk_destroy()
    {
        $s1 = Subject::create([
            'school_id' => $this->school->id,
            'code'      => 'BULK1',
            'name'      => 'Bulk Subject 1',
            'category'  => 'wajib',
        ]);
        $s2 = Subject::create([
            'school_id' => $this->school->id,
            'code'      => 'BULK2',
            'name'      => 'Bulk Subject 2',
            'category'  => 'pilihan',
        ]);

        $response = $this->actingAs($this->admin)->post(route('subjects.bulk-destroy'), [
            'ids' => [$s1->id, $s2->id],
        ]);

        $response->assertRedirect(route('subjects.index'));
        $response->assertSessionHas('success');
        $this->assertSoftDeleted('subjects', ['id' => $s1->id]);
        $this->assertSoftDeleted('subjects', ['id' => $s2->id]);
    }

    public function test_subjects_destroy_all_preserves_other_schools()
    {
        $otherSchool = School::create([
            'name'   => 'SMA Lain',
            'code'   => 'smain',
            'npsn'   => '87654321',
            'level'  => 'SMA',
            'status' => 'active',
        ]);
        $otherSubject = Subject::create([
            'school_id' => $otherSchool->id,
            'code'      => 'OTHERMAPEL',
            'name'      => 'Other Subject',
            'category'  => 'wajib',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('subjects.destroy-all'));

        $response->assertRedirect(route('subjects.index'));
        $response->assertSessionHas('success');

        $this->assertEquals(0, Subject::where('school_id', $this->school->id)->count());
        $this->assertDatabaseHas('subjects', ['id' => $otherSubject->id, 'deleted_at' => null]);
    }

    public function test_scores_input_and_assessment_workflow()
    {
        // 1. Index
        $response = $this->actingAs($this->teacher)->get(route('scores.index', [
            'class_id'                 => $this->class->id,
            'teacher_subject_class_id' => $this->tsc->id,
        ]));
        $response->assertStatus(200);
        $response->assertSee('Penilaian Akademik Siswa');

        // 2. Add Assessment
        $assessmentResponse = $this->actingAs($this->teacher)->post(route('scores.assessment.store'), [
            'teacher_subject_class_id' => $this->tsc->id,
            'title'                    => 'Tugas 1 Laravel',
            'type'                     => 'formative',
            'weight'                   => 20,
        ]);
        $assessmentResponse->assertStatus(302);
        $this->assertDatabaseHas('assessments', ['title' => 'Tugas 1 Laravel', 'type' => 'formative']);

        // 3. Store Scores
        $studentUser = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Ahmad Nilai',
            'email'     => 'ahmad.nilai@siswa.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
        ]);

        $student = Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $studentUser->id,
            'nis'        => '8001',
            'nisn'       => '8877665544',
            'gender'     => 'L',
            'birth_date' => '2008-01-01',
            'class_id'   => $this->class->id,
        ]);

        $assessment = Assessment::where('title', 'Tugas 1 Laravel')->first();

        $scoresResponse = $this->actingAs($this->teacher)->post(route('scores.store'), [
            'scores' => [
                $student->id => [
                    $assessment->id => 95,
                ],
            ],
        ]);
        $scoresResponse->assertStatus(302);
        $this->assertDatabaseHas('student_scores', [
            'student_id'    => $student->id,
            'assessment_id' => $assessment->id,
            'score'         => 95,
        ]);
    }

    public function test_reports_recap_and_lock_workflow()
    {
        // Create student
        $studentUser = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Citra Kirana',
            'email'     => 'citra@siswa.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
        ]);

        $student = Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $studentUser->id,
            'nis'        => '8002',
            'nisn'       => '8877665545',
            'gender'     => 'P',
            'birth_date' => '2008-01-01',
            'class_id'   => $this->class->id,
        ]);

        // 1. Index (will auto-provision report card for the student in class)
        $response = $this->actingAs($this->admin)->get(route('reports.index', ['class_id' => $this->class->id]));
        $response->assertStatus(200);
        $response->assertSee('Rekap &amp; Pengesahan Rapor Siswa', false);
        $response->assertSee('Citra Kirana');

        $reportCard = ReportCard::where('student_id', $student->id)->first();
        $this->assertNotNull($reportCard);
        $this->assertFalse($reportCard->is_locked);

        // 2. Lock Report Card
        $lockResponse = $this->actingAs($this->admin)->post(route('reports.lock', $reportCard->id));
        $lockResponse->assertStatus(302);
        $reportCard->refresh();
        $this->assertTrue($reportCard->is_locked);
        $this->assertNotEmpty($reportCard->qr_hash_token);

        // 3. Unlock first (F2: update blocked while locked), then update Homeroom Notes and Attendance
        $unlockResponse = $this->actingAs($this->admin)->post(route('reports.lock', $reportCard->id));
        $unlockResponse->assertStatus(302);
        $reportCard->refresh();
        $this->assertFalse($reportCard->is_locked);

        $notesResponse = $this->actingAs($this->admin)->put(route('reports.update', $reportCard->id), [
            'notes_homeroom'              => 'Terus pertahankan prestasi luar biasamu!',
            'final_attendance_sick'       => 1,
            'final_attendance_permission' => 0,
            'final_attendance_alpha'      => 0,
        ]);
        $notesResponse->assertStatus(302);
        $reportCard->refresh();
        $this->assertEquals('Terus pertahankan prestasi luar biasamu!', $reportCard->notes_homeroom);
        $this->assertEquals(1, $reportCard->final_attendance_sick);
    }

    public function test_academic_year_workflow()
    {
        // 1. Index
        $response = $this->actingAs($this->admin)->get(route('academic-years.index'));
        $response->assertStatus(200);
        $response->assertSee('Manajemen Tahun Pelajaran');

        // 2. Store
        $storeResponse = $this->actingAs($this->admin)->post(route('academic-years.store'), [
            'name'     => '2027/2028',
            'semester' => 'Ganjil',
        ]);
        $storeResponse->assertRedirect(route('academic-years.index'));
        $this->assertDatabaseHas('academic_years', [
            'name'      => '2027/2028',
            'semester'  => 'Ganjil',
            'is_active' => false,
        ]);

        $newYear = AcademicYear::where('name', '2027/2028')->first();

        // 3. Activate
        $activateResponse = $this->actingAs($this->admin)->post(route('academic-years.activate', $newYear->id));
        $activateResponse->assertRedirect(route('academic-years.index'));
        $this->assertDatabaseHas('academic_years', [
            'id'        => $newYear->id,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('academic_years', [
            'id'        => $this->academicYear->id,
            'is_active' => false,
        ]);
    }

    public function test_teachers_management_workflow()
    {
        // 1. Index
        $response = $this->actingAs($this->admin)->get(route('teachers.index'));
        $response->assertStatus(200);
        $response->assertSee('Daftar Guru & Akun Pengajar', false);

        // 2. Store
        $storeResponse = $this->actingAs($this->admin)->post(route('teachers.store'), [
            'name'     => 'Guru Yeni S.Pd',
            'email'    => 'yeni@smk.id',
            'password' => 'secret123',
            'role'     => 'teacher',
        ]);
        $storeResponse->assertRedirect(route('teachers.index'));
        $this->assertDatabaseHas('users', ['email' => 'yeni@smk.id', 'role' => 'teacher']);

        $teacherUser = User::where('email', 'yeni@smk.id')->first();

        // 3. Update
        $updateResponse = $this->actingAs($this->admin)->put(route('teachers.update', $teacherUser->id), [
            'name'  => 'Dra. Yeni S.Pd, M.M.',
            'email' => 'yeni@smk.id',
            'role'  => 'teacher',
        ]);
        $updateResponse->assertRedirect(route('teachers.index'));
        $this->assertDatabaseHas('users', ['id' => $teacherUser->id, 'name' => 'Dra. Yeni S.Pd, M.M.']);

        // 4. Destroy
        $destroyResponse = $this->actingAs($this->admin)->delete(route('teachers.destroy', $teacherUser->id));
        $destroyResponse->assertRedirect(route('teachers.index'));
        $this->assertSoftDeleted('users', ['id' => $teacherUser->id]);
    }

    public function test_classes_management_workflow()
    {
        // 1. Index
        $response = $this->actingAs($this->admin)->get(route('classes.index'));
        $response->assertStatus(200);
        $response->assertSee('Daftar Kelas & Wali Kelas', false);

        // 2. Store
        $storeResponse = $this->actingAs($this->admin)->post(route('classes.store'), [
            'name'                => 'X TKJ-1',
            'grade_level'         => 10,
            'homeroom_teacher_id' => $this->teacher->id,
        ]);
        $storeResponse->assertRedirect(route('classes.index'));
        $this->assertDatabaseHas('classes', ['name' => 'X TKJ-1', 'grade_level' => 10]);

        $newClass = ClassModel::where('name', 'X TKJ-1')->first();

        // 3. Update
        $updateResponse = $this->actingAs($this->admin)->put(route('classes.update', $newClass->id), [
            'name'                => 'X TKJ-1 Unggulan',
            'grade_level'         => 10,
            'homeroom_teacher_id' => $this->teacher->id,
        ]);
        $updateResponse->assertRedirect(route('classes.index'));
        $this->assertDatabaseHas('classes', ['id' => $newClass->id, 'name' => 'X TKJ-1 Unggulan']);

        // 4. Destroy
        $destroyResponse = $this->actingAs($this->admin)->delete(route('classes.destroy', $newClass->id));
        $destroyResponse->assertRedirect(route('classes.index'));
        $this->assertSoftDeleted('classes', ['id' => $newClass->id]);
    }

    public function test_students_csv_template_and_import()
    {
        // 1. Test template download
        $templateResponse = $this->actingAs($this->admin)->get(route('students.template'));
        $templateResponse->assertStatus(200);
        $templateResponse->assertHeader('Content-Disposition', 'attachment; filename="template_import_siswa.csv"');

        // 2. Test CSV upload with Indonesian semicolon and BOM
        $bom = pack('H*', 'EFBBBF');
        $csvContent = $bom . "nama;nis;nisn;gender;birth_date;email;kelas\n" .
            "Dimas Danang;5001;0099881122;L;2008-05-12;dimas@smk.id;X RPL-1\n" .
            "Rina Novita;5002;0099881123;P;2008-09-20;rina@smk.id;X RPL-1\n";

        $file = UploadedFile::fake()->createWithContent('siswa.csv', $csvContent);

        $importResponse = $this->actingAs($this->admin)->post(route('students.import'), [
            'file'             => $file,
            'default_class_id' => $this->class->id,
        ]);

        $importResponse->assertRedirect(route('students.index'));
        $importResponse->assertSessionHas('success');

        $this->assertDatabaseHas('students', [
            'nis'       => '5001',
            'school_id' => $this->school->id,
            'class_id'  => $this->class->id,
        ]);

        $this->assertDatabaseHas('users', [
            'name'      => 'Dimas Danang',
            'email'     => 'dimas@smk.id',
            'role'      => 'student',
            'school_id' => $this->school->id,
        ]);

        $this->assertDatabaseHas('students', [
            'nis'       => '5002',
            'school_id' => $this->school->id,
        ]);
    }

    public function test_teachers_csv_template_and_import()
    {
        // 1. Test template download
        $templateResponse = $this->actingAs($this->admin)->get(route('teachers.template'));
        $templateResponse->assertStatus(200);
        $templateResponse->assertHeader('Content-Disposition', 'attachment; filename="template_import_guru.csv"');

        // 2. Test CSV upload
        $csvContent = "nama,email,role,password\n" .
            "Ratna Sari S.Pd,ratna.guru@smk.id,teacher,guru123\n" .
            "Hendra Kurniawan M.Kom,hendra.admin@smk.id,school_admin,admin123\n";

        $file = UploadedFile::fake()->createWithContent('guru.csv', $csvContent);

        $importResponse = $this->actingAs($this->admin)->post(route('teachers.import'), [
            'file' => $file,
        ]);

        $importResponse->assertRedirect(route('teachers.index'));
        $importResponse->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name'      => 'Ratna Sari S.Pd',
            'email'     => 'ratna.guru@smk.id',
            'role'      => 'teacher',
            'school_id' => $this->school->id,
        ]);

        $this->assertDatabaseHas('users', [
            'name'      => 'Hendra Kurniawan M.Kom',
            'email'     => 'hendra.admin@smk.id',
            'role'      => 'school_admin',
            'school_id' => $this->school->id,
        ]);
    }

    public function test_student_portal_workflow()
    {
        // 1. Create a student user and student record
        $studentUser = User::create([
            'name'      => 'Siswa Bintang',
            'email'     => 'bintang@smk.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
            'school_id' => $this->school->id,
        ]);

        $student = Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $studentUser->id,
            'nis'        => '9001',
            'nisn'       => '0099887766',
            'gender'     => 'L',
            'birth_date' => '2008-01-01',
            'class_id'   => $this->class->id,
        ]);

        // 2. Student accesses the portal
        $portalResponse = $this->actingAs($studentUser)->get(route('student.portal'));
        $portalResponse->assertStatus(200);
        $portalResponse->assertSee('Siswa Bintang');
        $portalResponse->assertSee('0099887766');

        // 3. Student tries to access admin teacher route - must be forbidden (403)
        $forbiddenResponse = $this->actingAs($studentUser)->get(route('teachers.index'));
        $forbiddenResponse->assertStatus(403);
    }

    public function test_leger_export_workflow()
    {
        $response = $this->actingAs($this->admin)->get(route('reports.leger', $this->class->id));
        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition');
        $this->assertStringContainsString('Leger_Nilai', $response->headers->get('Content-Disposition'));
    }

    public function test_leger_interactive_preview_workflow()
    {
        // 1. Admin views interactive, printable leger
        $response = $this->actingAs($this->admin)->get(route('reports.leger.preview', $this->class->id));
        $response->assertStatus(200);
        $response->assertSee('BUKU LEGER HASIL BELAJAR PESERTA DIDIK');
        $response->assertSee($this->class->name);
        $response->assertSee('Rata-Rata Kelas');
        $response->assertSee('Cetak / Cetak PDF (Landscape)');

        // 2. Teacher can view their school class leger
        $teacherResponse = $this->actingAs($this->teacher)->get(route('reports.leger.preview', $this->class->id));
        $teacherResponse->assertStatus(200);

        // 3. Unauthorized other school user gets 403
        $otherSchool = School::create([
            'name'   => 'SMA Luar',
            'code'   => 'smaluar',
            'npsn'   => '99887711',
            'level'  => 'SMA',
            'status' => 'active',
        ]);
        $otherAdmin = User::create([
            'name'      => 'Admin Luar',
            'email'     => 'admin.luar@sekolah.id',
            'password'  => bcrypt('password'),
            'school_id' => $otherSchool->id,
            'role'      => 'school_admin',
        ]);
        $forbiddenResponse = $this->actingAs($otherAdmin)->get(route('reports.leger.preview', $this->class->id));
        $this->assertTrue(in_array($forbiddenResponse->status(), [403, 404]));
    }

    public function test_profile_and_password_update_workflow()
    {
        // 1. Access profile page
        $profileResponse = $this->actingAs($this->teacher)->get(route('profile.show'));
        $profileResponse->assertStatus(200);
        $profileResponse->assertSee($this->teacher->name);
        $profileResponse->assertSee($this->teacher->email);

        // 2. Update basic info (name & email)
        $updateResponse = $this->actingAs($this->teacher)->put(route('profile.update'), [
            'name'  => 'Guru Bambang Baru',
            'email' => 'bambang.baru@smk.id',
        ]);
        $updateResponse->assertRedirect(route('profile.show'));
        $this->assertDatabaseHas('users', [
            'id'    => $this->teacher->id,
            'name'  => 'Guru Bambang Baru',
            'email' => 'bambang.baru@smk.id',
        ]);

        // 3. Update password with wrong current password should fail
        $wrongPassResponse = $this->actingAs($this->teacher)->put(route('profile.update'), [
            'name'                  => 'Guru Bambang Baru',
            'email'                 => 'bambang.baru@smk.id',
            'current_password'      => 'wrongpassword',
            'password'              => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ]);
        $wrongPassResponse->assertSessionHasErrors('current_password');

        // 4. Update password with correct current password should succeed
        $correctPassResponse = $this->actingAs($this->teacher)->put(route('profile.update'), [
            'name'                  => 'Guru Bambang Baru',
            'email'                 => 'bambang.baru@smk.id',
            'current_password'      => 'password',
            'password'              => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ]);
        $correctPassResponse->assertRedirect(route('profile.show'));
        $correctPassResponse->assertSessionHas('success');
    }

    public function test_cover_pdf_download_workflow()
    {
        // Create student and report card
        $studentUser = User::create([
            'name'      => 'Siswa Bintang Cover',
            'email'     => 'bintang.cover@smk.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
            'school_id' => $this->school->id,
        ]);

        $student = Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $studentUser->id,
            'nis'        => '9002',
            'nisn'       => '0099887767',
            'gender'     => 'L',
            'birth_date' => '2008-01-01',
            'class_id'   => $this->class->id,
        ]);

        $reportCard = ReportCard::create([
            'school_id'                   => $this->school->id,
            'student_id'                  => $student->id,
            'academic_year_id'            => $this->academicYear->id,
            'class_id'                    => $this->class->id,
            'final_attendance_sick'       => 0,
            'final_attendance_permission' => 0,
            'final_attendance_alpha'      => 0,
            'qr_hash_token'               => 'token-cover-12345678',
            'is_locked'                   => true,
        ]);

        $response = $this->actingAs($this->admin)->get(route('report-cards.cover-pdf', $reportCard->id));
        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition');
        $this->assertStringContainsString('Sampul_Rapor', $response->headers->get('Content-Disposition'));
    }

    public function test_scores_template_download()
    {
        $response = $this->actingAs($this->teacher)->get(route('scores.template', $this->tsc->id));
        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition');
        $this->assertStringContainsString('Format_Nilai', $response->headers->get('Content-Disposition'));
    }

    public function test_scores_import_csv()
    {
        // 1. Create an assessment for this teacher subject class
        $assessment = Assessment::create([
            'teacher_subject_class_id' => $this->tsc->id,
            'academic_year_id'         => $this->academicYear->id,
            'title'                    => 'Formatif 1 TP 1',
            'type'                     => 'formative',
            'weight'                   => 20,
        ]);

        // 2. Create student in this class
        $studentUser = User::create([
            'name'      => 'Siswa Nilai Test',
            'email'     => 'siswa.nilai@smk.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
            'school_id' => $this->school->id,
        ]);

        $student = Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $studentUser->id,
            'nis'        => '8801',
            'nisn'       => '0088112233',
            'gender'     => 'L',
            'birth_date' => '2008-01-01',
            'class_id'   => $this->class->id,
        ]);

        // 3. Prepare CSV content
        $bom = pack('H*', 'EFBBBF');
        $csvContent = $bom . "nis;nisn;nama;asesmen_{$assessment->id}_formatif_1_tp_1\n" .
            "8801;0088112233;Siswa Nilai Test;88,5\n";

        $file = UploadedFile::fake()->createWithContent('nilai.csv', $csvContent);

        // 4. Post import
        $importResponse = $this->actingAs($this->teacher)->post(route('scores.import'), [
            'file'                     => $file,
            'teacher_subject_class_id' => $this->tsc->id,
        ]);

        $importResponse->assertSessionHas('success');

        $this->assertDatabaseHas('student_scores', [
            'student_id'    => $student->id,
            'assessment_id' => $assessment->id,
            'score'         => 88.5,
        ]);
    }

    public function test_subject_teacher_plotting_workflow()
    {
        // 1. Assign teacher to a new subject & class
        $newSubject = Subject::create([
            'school_id' => $this->school->id,
            'code'      => 'KIM',
            'name'      => 'Kimia',
            'category'  => 'pilihan',
        ]);

        $assignResponse = $this->actingAs($this->admin)->post(route('subjects.assign'), [
            'teacher_id'       => $this->teacher->id,
            'subject_id'       => $newSubject->id,
            'class_id'         => $this->class->id,
            'academic_year_id' => $this->academicYear->id,
        ]);

        $assignResponse->assertRedirect(route('subjects.index', ['tab' => 'assignments']));
        $assignResponse->assertSessionHas('success');

        $this->assertDatabaseHas('teacher_subject_classes', [
            'teacher_id' => $this->teacher->id,
            'subject_id' => $newSubject->id,
            'class_id'   => $this->class->id,
        ]);

        // 2. Prevent duplicate assignment
        $dupResponse = $this->actingAs($this->admin)->post(route('subjects.assign'), [
            'teacher_id'       => $this->teacher->id,
            'subject_id'       => $newSubject->id,
            'class_id'         => $this->class->id,
            'academic_year_id' => $this->academicYear->id,
        ]);
        $dupResponse->assertSessionHas('error');

        // 3. Unassign teacher
        $tsc = \App\Models\TeacherSubjectClass::where('subject_id', $newSubject->id)->first();
        $unassignResponse = $this->actingAs($this->admin)->delete(route('subjects.unassign', $tsc->id));
        $unassignResponse->assertRedirect(route('subjects.index', ['tab' => 'assignments']));
        $unassignResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('teacher_subject_classes', ['id' => $tsc->id]);
    }

    public function test_reports_bulk_lock_workflow()
    {
        $studentUser = User::create([
            'name'      => 'Siswa Bulk Lock',
            'email'     => 'siswa.bulklock@smk.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
            'school_id' => $this->school->id,
        ]);

        $student = Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $studentUser->id,
            'nis'        => '7701',
            'nisn'       => '0077112233',
            'gender'     => 'L',
            'birth_date' => '2008-01-01',
            'class_id'   => $this->class->id,
        ]);

        $reportCard = ReportCard::create([
            'school_id'                   => $this->school->id,
            'student_id'                  => $student->id,
            'academic_year_id'            => $this->academicYear->id,
            'class_id'                    => $this->class->id,
            'final_attendance_sick'       => 1,
            'final_attendance_permission' => 1,
            'final_attendance_alpha'      => 0,
            'is_locked'                   => false,
        ]);

        $response = $this->actingAs($this->admin)->post(route('reports.bulk-lock', $this->class->id));
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $reportCard->refresh();
        $this->assertTrue((bool)$reportCard->is_locked);
        $this->assertNotEmpty($reportCard->qr_hash_token);
    }

    public function test_student_portal_and_pdf_access()
    {
        $studentUser = User::create([
            'name'      => 'Siswa Portal Test',
            'email'     => 'siswa.portal@smk.id',
            'password'  => bcrypt('password'),
            'role'      => 'student',
            'school_id' => $this->school->id,
        ]);

        $student = Student::create([
            'school_id'  => $this->school->id,
            'user_id'    => $studentUser->id,
            'nis'        => '6601',
            'nisn'       => '0066112233',
            'gender'     => 'P',
            'birth_date' => '2008-05-15',
            'class_id'   => $this->class->id,
        ]);

        $reportCard = ReportCard::create([
            'school_id'                   => $this->school->id,
            'student_id'                  => $student->id,
            'academic_year_id'            => $this->academicYear->id,
            'class_id'                    => $this->class->id,
            'final_attendance_sick'       => 0,
            'final_attendance_permission' => 0,
            'final_attendance_alpha'      => 0,
            'is_locked'                   => true,
            'qr_hash_token'               => 'portal-token-998877',
        ]);

        // Student can access portal
        $portalResponse = $this->actingAs($studentUser)->get(route('student.portal'));
        $portalResponse->assertStatus(200);
        $portalResponse->assertSee('Siswa Portal Test');
        $portalResponse->assertSee('0066112233');

        // Student can download own PDF
        $pdfResponse = $this->actingAs($studentUser)->get(route('report-cards.pdf', $reportCard->id));
        $pdfResponse->assertStatus(200);
        $this->assertEquals('application/pdf', $pdfResponse->headers->get('content-type'));
    }
}

