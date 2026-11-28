<?php

namespace Tests\Feature;

use App\Imports\StudentsImport;
use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class StudentImportTemplateTest extends TestCase
{
    use RefreshDatabase;

    private School $school;
    private School $otherSchool;
    private User $admin;
    private ClassModel $class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->school = School::create([
            'name'  => 'SMK Veyra Nusantara',
            'code'  => 'smkveyra',
            'npsn'  => '12345678',
            'level' => 'SMK',
        ]);

        $this->otherSchool = School::create([
            'name'  => 'SMA Mitra Lain',
            'code'  => 'smamitra',
            'npsn'  => '87654321',
            'level' => 'SMA',
        ]);

        $this->admin = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Admin Sekolah',
            'email'     => 'admin.import@smk.id',
            'password'  => 'admin123',
            'role'      => 'school_admin',
        ]);

        $homeroom = User::create([
            'school_id' => $this->school->id,
            'name'      => 'Wali Kelas',
            'email'     => 'wali.import@smk.id',
            'password'  => 'guru123',
            'role'      => 'teacher',
        ]);

        $otherHomeroom = User::create([
            'school_id' => $this->otherSchool->id,
            'name'      => 'Wali Kelas Lain',
            'email'     => 'wali.import@smamitra.id',
            'password'  => 'guru123',
            'role'      => 'teacher',
        ]);

        $this->class = ClassModel::create([
            'school_id'           => $this->school->id,
            'academic_year_id'    => $this->createYear($this->school)->id,
            'homeroom_teacher_id' => $homeroom->id,
            'name'                => 'X RPL-1',
            'grade_level'         => 10,
        ]);

        // Same class name at another school: the importer must not touch it.
        ClassModel::create([
            'school_id'           => $this->otherSchool->id,
            'academic_year_id'    => $this->createYear($this->otherSchool)->id,
            'homeroom_teacher_id' => $otherHomeroom->id,
            'name'                => 'X RPL-1',
            'grade_level'         => 10,
        ]);
    }

    private function createYear(School $school): AcademicYear
    {
        return AcademicYear::create([
            'school_id' => $school->id,
            'name'      => '2025/2026',
            'semester'  => 'Ganjil',
            'is_active' => true,
        ]);
    }

    private function importCsv(string $content): void
    {
        $path = tempnam(sys_get_temp_dir(), 'students_import_') . '.csv';
        file_put_contents($path, $content);

        try {
            Excel::import(new StudentsImport(), $path);
        } finally {
            @unlink($path);
        }
    }

    public function test_student_template_header_is_importable_by_excel_importer(): void
    {
        $response = $this->actingAs($this->admin)->get(route('students.template'));

        $response->assertStatus(200);

        $content = $response->streamedContent();
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        $header = str_getcsv(strtok($content, "\r\n"), ',');

        $this->assertSame(
            ['nama', 'nis', 'nisn', 'gender', 'birth_date', 'email', 'kelas'],
            $header
        );

        $this->actingAs($this->admin);
        $this->importCsv($content);

        $this->assertDatabaseHas('students', [
            'nis'       => '1001',
            'school_id' => $this->school->id,
        ]);
    }

    public function test_excel_import_uses_birth_date_header_and_school_scope(): void
    {
        $this->actingAs($this->admin);

        $csv = "nama,nis,nisn,gender,birth_date,email,kelas\n" .
            "Rina Novita,7001,00770011,P,2008-09-20,rina.excel@smk.id,X RPL-1\n" .
            "Budi Excel,7002,00770022,L,2008-11-05,,X RPL-1\n";

        $this->importCsv($csv);

        $this->assertDatabaseHas('students', [
            'nis'        => '7001',
            'school_id'  => $this->school->id,
            'class_id'   => $this->class->id,
            'gender'     => 'P',
            'birth_date' => '2008-09-20 00:00:00',
        ]);

        $this->assertDatabaseHas('users', [
            'email'     => 'rina.excel@smk.id',
            'role'      => 'student',
            'school_id' => $this->school->id,
        ]);

        // Empty email column falls back to a generated address.
        $generated = User::where('role', 'student')->where('name', 'Budi Excel')->first();
        $this->assertNotNull($generated);
        $this->assertSame($this->school->id, $generated->school_id);
        $this->assertStringContainsString('@siswa.id', $generated->email);

        // Nothing leaked into the other school.
        $this->assertSame(0, User::where('school_id', $this->otherSchool->id)->where('role', 'student')->count());
        $this->assertSame(0, \App\Models\Student::where('school_id', $this->otherSchool->id)->count());
    }
}
