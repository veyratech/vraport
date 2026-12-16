<?php

namespace Database\Seeders;

use App\Models\ClassModel;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        $academicYear = \App\Models\AcademicYear::where('is_active', true)->first();
        $schoolId = \App\Models\School::first()?->id;

        // Get teachers for this school (User model doesn't use SchoolScope)
        $teachers = User::where('role', 'teacher')
            ->where('school_id', $schoolId)
            ->get();

        // Fallback: if no teachers, create a default one
        if ($teachers->isEmpty()) {
            $teacher = User::create([
                'school_id' => $schoolId,
                'name'      => 'Guru Default',
                'email'     => 'guru@default.sekolah',
                'password'  => bcrypt('guru123'),
                'role'      => 'teacher',
            ]);
            $teachers = collect([$teacher]);
        }

        $classes = [
            ['name' => 'X IPA-1', 'grade_level' => 10],
            ['name' => 'X IPA-2', 'grade_level' => 10],
            ['name' => 'X IPS-1', 'grade_level' => 10],
            ['name' => 'XI IPA-1', 'grade_level' => 11],
            ['name' => 'XI IPS-1', 'grade_level' => 11],
            ['name' => 'XII IPA-1', 'grade_level' => 12],
            ['name' => 'XII IPS-1', 'grade_level' => 12],
        ];

        foreach ($classes as $index => $classData) {
            $teacher = $teachers->random();
            ClassModel::create([
                'school_id'            => $schoolId,
                'name'                 => $classData['name'],
                'grade_level'          => $classData['grade_level'],
                'academic_year_id'     => $academicYear->id,
                'homeroom_teacher_id'  => $teacher->id,
            ]);
        }
    }
}
