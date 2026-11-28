<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['name' => 'Ahmad Fauzi',     'nis' => '001',   'nisn' => '20260001', 'gender' => 'L', 'birth_date' => '2008-03-15', 'class_id' => 6],
            ['name' => 'Siti Nurhaliza',  'nis' => '002',   'nisn' => '20260002', 'gender' => 'P', 'birth_date' => '2008-07-22', 'class_id' => 6],
            ['name' => 'Budi Santoso',    'nis' => '003',   'nisn' => '20260003', 'gender' => 'L', 'birth_date' => '2007-11-08', 'class_id' => 4],
            ['name' => 'Dewi Lestari',    'nis' => '004',   'nisn' => '20260004', 'gender' => 'P', 'birth_date' => '2008-01-30', 'class_id' => 6],
            ['name' => 'Rizky Pratama',   'nis' => '005',   'nisn' => '20260005', 'gender' => 'L', 'birth_date' => '2007-09-12', 'class_id' => 4],
            ['name' => 'Maya Indah',      'nis' => '006',   'nisn' => '20260006', 'gender' => 'P', 'birth_date' => '2008-05-18', 'class_id' => 1],
            ['name' => 'Fajar Nugroho',   'nis' => '007',   'nisn' => '20260007', 'gender' => 'L', 'birth_date' => '2007-12-01', 'class_id' => 1],
            ['name' => 'Putri Rahayu',    'nis' => '008',   'nisn' => '20260008', 'gender' => 'P', 'birth_date' => '2008-04-25', 'class_id' => 2],
            ['name' => 'Dimas Adi',       'nis' => '009',   'nisn' => '20260009', 'gender' => 'L', 'birth_date' => '2007-08-14', 'class_id' => 5],
            ['name' => 'Nadia Putri',     'nis' => '010',   'nisn' => '20260010', 'gender' => 'P', 'birth_date' => '2008-06-03', 'class_id' => 7],
        ];

        $users = User::where('role', 'student')->get();

        $schoolId = \App\Models\School::first()?->id;

        $classes = \App\Models\ClassModel::all();

        foreach ($students as $index => $data) {
            $user = $users->shift();
            if (!$user) {
                break;
            }

            $targetClassId = $classes->isNotEmpty() 
                ? $classes[$index % $classes->count()]->id 
                : $data['class_id'];

            Student::create([
                'school_id'  => $schoolId,
                'user_id'    => $user->id,
                'nis'        => $data['nis'],
                'nisn'       => $data['nisn'],
                'gender'     => $data['gender'],
                'birth_date' => $data['birth_date'],
                'class_id'   => $targetClassId,
            ]);
        }
    }
}
