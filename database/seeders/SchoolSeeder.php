<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        School::firstOrCreate(
            ['code' => 'smkn1demo'],
            [
                'name'           => 'SMK Negeri 1 Percontohan',
                'npsn'           => '10203040',
                'level'          => 'SMK',
                'address'        => 'Jl. Pendidikan No. 123, Kota Edukasi',
                'phone'          => '021-12345678',
                'email'          => 'info@smkn1demo.sch.id',
                'website'        => 'https://smkn1demo.sch.id',
                'principal_name' => 'Dr. H. Sulaiman, M.Pd.',
                'principal_nip'            => '197501012000031001',
                'status'                   => 'active',
                'graduation_date'          => '2026-06-15',
                'skl_letter_number_format' => '421.5/{NO}/{SCHOOL_CODE}/SKL/{YEAR}',
            ]
        );
    }
}
