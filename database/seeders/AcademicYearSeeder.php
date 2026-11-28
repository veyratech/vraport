<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use Illuminate\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    public function run(): void
    {
        $schoolId = \App\Models\School::first()?->id;

        AcademicYear::create([
            'school_id'   => $schoolId,
            'name'        => '2026/2027',
            'semester'    => 'Ganjil',
            'report_date' => '2026-12-19',
            'is_active'   => true,
        ]);

        AcademicYear::create([
            'school_id'   => $schoolId,
            'name'        => '2025/2026',
            'semester'    => 'Genap',
            'report_date' => '2026-06-20',
            'is_active'   => false,
        ]);
    }
}
