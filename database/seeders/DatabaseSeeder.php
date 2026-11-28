<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SchoolSeeder::class,
            AcademicYearSeeder::class,
            UserSeeder::class,
            SubjectSeeder::class,
            ClassSeeder::class,
            StudentSeeder::class,
            TeacherSubjectClassSeeder::class,
            AssessmentSeeder::class,
            StudentScoreSeeder::class,
            ReportCardSeeder::class,
            AnnouncementSeeder::class,
        ]);
    }
}
