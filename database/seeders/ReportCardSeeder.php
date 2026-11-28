<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\ReportCard;
use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ReportCardSeeder extends Seeder
{
    public function run(): void
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        $classes = ClassModel::where('academic_year_id', $academicYear->id)->get();

        $schoolId = \App\Models\School::first()?->id;

        foreach ($classes as $class) {
            $students = Student::where('class_id', $class->id)->get();

            foreach ($students as $student) {
                ReportCard::create([
                    'school_id'                       => $schoolId,
                    'student_id'                      => $student->id,
                    'academic_year_id'                => $academicYear->id,
                    'class_id'                        => $class->id,
                    'final_attendance_sick'           => rand(0, 8),
                    'final_attendance_permission'     => rand(0, 5),
                    'final_attendance_alpha'          => rand(0, 3),
                    'notes_homeroom'                  => $this->generateNote(),
                    'qr_hash_token'                   => sha1(Str::uuid() . now()->timestamp . Str::random(16)),
                    'is_locked'                       => rand(0, 1) === 1,
                ]);
            }
        }
    }

    private function generateNote(): string
    {
        $notes = [
            'Terus tingkatkan semangat belajar dan jangan mudah menyerah.',
            'Perlu bimbingan lebih lanjut di rumah untuk mata pelajaran tertentu.',
            'Sudah menunjukkan perkembangan yang cukup baik, pertahankan!',
            'Kerapian dan kedisiplinan perlu ditingkatkan kembali.',
            'Potensi akademik baik, tingkatkan fokus saat mengikuti pembelajaran.',
            'Aktif dalam kegiatan kelas namun perlu lebih disiplin waktu.',
        ];

        return $notes[array_rand($notes)];
    }
}
