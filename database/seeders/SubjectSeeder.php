<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['code' => 'MAT',     'name' => 'Matematika',             'category' => 'wajib'],
            ['code' => 'BIN',     'name' => 'Bahasa Indonesia',       'category' => 'wajib'],
            ['code' => 'BING',    'name' => 'Bahasa Inggris',         'category' => 'wajib'],
            ['code' => 'IPA',     'name' => 'Ilmu Pengetahuan Alam',  'category' => 'wajib'],
            ['code' => 'IPS',     'name' => 'Ilmu Pengetahuan Sosial','category' => 'wajib'],
            ['code' => 'PKN',     'name' => 'PPKn',                   'category' => 'wajib'],
            ['code' => 'AGM',     'name' => 'Agama Islam',            'category' => 'wajib'],
            ['code' => 'PJK',     'name' => 'PJOK',                   'category' => 'wajib'],
            ['code' => 'BSA',     'name' => 'Bahasa Sunda',           'category' => 'muatan_lokal'],
            ['code' => 'INFOR',   'name' => 'Informatika',            'category' => 'pilihan'],
            ['code' => 'EKOKON',  'name' => 'Ekonomi Kopi',           'category' => 'pilihan'],
        ];

        $schoolId = \App\Models\School::first()?->id;

        foreach ($subjects as $subject) {
            $subject['school_id'] = $schoolId;
            Subject::firstOrCreate(
                ['code' => $subject['code'], 'school_id' => $schoolId],
                $subject
            );
        }
    }
}
