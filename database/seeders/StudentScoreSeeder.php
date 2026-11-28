<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\Student;
use App\Models\StudentScore;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentScoreSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();
        $assessments = Assessment::all();

        if ($students->isEmpty() || $assessments->isEmpty()) {
            return;
        }

        $scorePool = [45.00, 52.50, 58.00, 61.00, 65.50, 68.00, 70.00, 72.50, 75.00,
                      77.50, 80.00, 82.50, 85.00, 87.50, 90.00, 92.50, 95.00, 98.00, 100.00];

        foreach ($students as $student) {
            foreach ($assessments as $assessment) {
                $randomScore = $scorePool[array_rand($scorePool)];
                StudentScore::create([
                    'assessment_id' => $assessment->id,
                    'student_id'    => $student->id,
                    'score'         => $randomScore,
                ]);
            }
        }
    }
}
