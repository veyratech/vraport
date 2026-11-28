<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $school = \App\Models\School::first();
        $schoolId = $school?->id;

        $admins = [
            [
                'name'      => 'Super Admin',
                'email'     => 'admin@veyraeducate.com',
                'password'  => Hash::make('admin123'),
                'role'      => 'super_admin',
                'school_id' => null,
            ],
            [
                'name'      => 'Kepala Sekolah',
                'email'     => 'kepsek@smkn1demo.sch.id',
                'password'  => Hash::make('kepsek123'),
                'role'      => 'school_admin',
                'school_id' => $schoolId,
            ],
        ];

        foreach ($admins as $admin) {
            User::firstOrCreate(['email' => $admin['email']], $admin);
        }

        $teachers = [
            [
                'name'     => 'Drs. Bambang Sutrisno, M.Pd.',
                'email'    => 'bambang@smkn1demo.sch.id',
                'password' => Hash::make('guru123'),
                'role'     => 'teacher',
            ],
            [
                'name'     => 'Sri Wahyuni, S.Pd.',
                'email'    => 'sri@smkn1demo.sch.id',
                'password' => Hash::make('guru123'),
                'role'     => 'teacher',
            ],
            [
                'name'     => 'Hendra Wijaya, S.Pd.',
                'email'    => 'hendra@smkn1demo.sch.id',
                'password' => Hash::make('guru123'),
                'role'     => 'teacher',
            ],
            [
                'name'     => 'Ratna Sari, S.Pd.',
                'email'    => 'ratna@smkn1demo.sch.id',
                'password' => Hash::make('guru123'),
                'role'     => 'teacher',
            ],
            [
                'name'     => 'Agus Prasetyo, M.Si.',
                'email'    => 'agus@smkn1demo.sch.id',
                'password' => Hash::make('guru123'),
                'role'     => 'teacher',
            ],
        ];

        foreach ($teachers as $teacher) {
            $teacher['school_id'] = $schoolId;
            User::firstOrCreate(['email' => $teacher['email']], $teacher);
        }

        $students = [
            [
                'name'     => 'Ahmad Fauzi',
                'email'    => 'ahmad@siswa.smkn1demo.sch.id',
                'password' => Hash::make('siswa123'),
                'role'     => 'student',
            ],
            [
                'name'     => 'Siti Nurhaliza',
                'email'    => 'siti@siswa.smkn1demo.sch.id',
                'password' => Hash::make('siswa123'),
                'role'     => 'student',
            ],
            [
                'name'     => 'Budi Santoso',
                'email'    => 'budi@siswa.smkn1demo.sch.id',
                'password' => Hash::make('siswa123'),
                'role'     => 'student',
            ],
            [
                'name'     => 'Dewi Lestari',
                'email'    => 'dewi@siswa.smkn1demo.sch.id',
                'password' => Hash::make('siswa123'),
                'role'     => 'student',
            ],
            [
                'name'     => 'Rizky Pratama',
                'email'    => 'rizky@siswa.smkn1demo.sch.id',
                'password' => Hash::make('siswa123'),
                'role'     => 'student',
            ],
            [
                'name'     => 'Maya Indah',
                'email'    => 'maya@siswa.smkn1demo.sch.id',
                'password' => Hash::make('siswa123'),
                'role'     => 'student',
            ],
            [
                'name'     => 'Fajar Nugroho',
                'email'    => 'fajar@siswa.smkn1demo.sch.id',
                'password' => Hash::make('siswa123'),
                'role'     => 'student',
            ],
            [
                'name'     => 'Putri Rahayu',
                'email'    => 'putri@siswa.smkn1demo.sch.id',
                'password' => Hash::make('siswa123'),
                'role'     => 'student',
            ],
            [
                'name'     => 'Dimas Adi',
                'email'    => 'dimas@siswa.smkn1demo.sch.id',
                'password' => Hash::make('siswa123'),
                'role'     => 'student',
            ],
            [
                'name'     => 'Nadia Putri',
                'email'    => 'nadia@siswa.smkn1demo.sch.id',
                'password' => Hash::make('siswa123'),
                'role'     => 'student',
            ],
        ];

        foreach ($students as $student) {
            $student['school_id'] = $schoolId;
            User::firstOrCreate(['email' => $student['email']], $student);
        }
    }
}
