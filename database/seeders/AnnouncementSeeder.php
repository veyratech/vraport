<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::first();
        if (!$school) {
            return;
        }

        $author = User::where('school_id', $school->id)->where('role', 'school_admin')->first()
            ?? User::first();

        if (!$author) {
            return;
        }

        Announcement::firstOrCreate(
            [
                'school_id' => $school->id,
                'title'     => 'Jadwal Penilaian Akhir Semester (PAS) & Pembagian Rapor',
            ],
            [
                'author_id'   => $author->id,
                'content'     => 'Diberitahukan kepada seluruh bapak/ibu guru dan peserta didik bahwa pelaksanaan PAS akan berlangsung mulai tanggal 01 Juni 2026. Pembagian lembar rapor hasil belajar dilaksanakan pada 20 Juni 2026.',
                'category'    => 'rapor',
                'target_role' => 'all',
                'event_date'  => '2026-06-20',
                'is_pinned'   => true,
            ]
        );

        Announcement::firstOrCreate(
            [
                'school_id' => $school->id,
                'title'     => 'Pengumuman Kelulusan & Pengambilan Berkas SKL Angkatan 2026',
            ],
            [
                'author_id'   => $author->id,
                'content'     => 'Bagi siswa-siswi tingkat akhir, Surat Keterangan Lulus (SKL) resmi dan transkrip nilai sementara dapat diunduh langsung melalui Portal Siswa atau diambil di ruang Tata Usaha mulai tanggal 15 Juni 2026.',
                'category'    => 'akademik',
                'target_role' => 'student',
                'event_date'  => '2026-06-15',
                'is_pinned'   => true,
            ]
        );
    }
}
