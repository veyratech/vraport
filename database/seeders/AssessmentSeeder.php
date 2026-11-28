<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\TeacherSubjectClass;
use Illuminate\Database\Seeder;

class AssessmentSeeder extends Seeder
{
    public function run(): void
    {
        $assignments = TeacherSubjectClass::with('subject')->get();

        $assessments = [];
        $weightsByType = [
            'formative' => 20.00,
            'sumative'  => 30.00,
            'uts'       => 25.00,
            'uas'       => 25.00,
        ];

        foreach ($assignments as $tsClass) {
            $subjectName = $tsClass->subject->name;
            $types = ['formative', 'sumative', 'uts', 'uas'];
            $counter = 1;

            foreach ($types as $type) {
                $title = match ($type) {
                    'formative' => "Formative {$counter}",
                    'sumative'  => "Sumatif Bab {$counter}",
                    'uts'       => "UTS {$subjectName}",
                    'uas'       => "UAS {$subjectName}",
                };

                $assessments[] = [
                    'teacher_subject_class_id' => $tsClass->id,
                    'title'                    => $title,
                    'type'                     => $type,
                    'weight'                   => $weightsByType[$type],
                    'created_at'               => now(),
                    'updated_at'               => now(),
                ];

                $counter++;
            }
        }

        foreach ($assessments as $assessment) {
            Assessment::create($assessment);
        }
    }
}
