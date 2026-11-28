<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Assessment;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeacherSubjectClass;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeacherSubjectClassSeeder extends Seeder
{
    public function run(): void
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        $teachers = User::where('role', 'teacher')->get();
        $subjects = Subject::all();
        $classes = ClassModel::where('academic_year_id', $academicYear->id)->get();

        $assignments = [
            [0, 0, 0],
            [0, 1, 0],
            [0, 2, 0],
            [1, 0, 1],
            [1, 3, 1],
            [2, 0, 2],
            [2, 4, 2],
            [3, 1, 3],
            [3, 2, 3],
            [4, 3, 4],
            [4, 4, 4],
            [0, 5, 5],
            [1, 6, 5],
            [2, 7, 6],
            [3, 8, 6],
        ];

        foreach ($assignments as [$tIndex, $sIndex, $cIndex]) {
            if (!isset($teachers[$tIndex], $subjects[$sIndex], $classes[$cIndex])) {
                continue;
            }

            TeacherSubjectClass::create([
                'teacher_id'         => $teachers[$tIndex]->id,
                'subject_id'         => $subjects[$sIndex]->id,
                'class_id'           => $classes[$cIndex]->id,
                'academic_year_id'   => $academicYear->id,
            ]);
        }
    }
}
