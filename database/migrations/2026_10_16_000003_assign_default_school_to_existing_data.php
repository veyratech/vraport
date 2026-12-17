<?php

use App\Models\School;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Get or create default school
        $school = School::first();
        if (!$school) {
            $school = School::create([
                'name'           => 'SMK Negeri 1 Percontohan',
                'code'           => 'smkn1demo',
                'npsn'           => '10203040',
                'level'          => 'SMK',
                'address'        => 'Jl. Pendidikan No. 123, Kota Edukasi',
                'phone'          => '021-12345678',
                'email'          => 'info@smkn1demo.sch.id',
                'website'        => 'https://smkn1demo.sch.id',
                'principal_name' => 'Dr. H. Sulaiman, M.Pd.',
                'principal_nip'  => '197501012000031001',
                'status'         => 'active',
            ]);
        }

        $schoolId = $school->id;

        // Associate existing non-super_admin users to default school
        DB::table('users')
            ->where('role', '!=', 'super_admin')
            ->whereNull('school_id')
            ->update(['school_id' => $schoolId]);

        // Associate other existing records to default school
        DB::table('academic_years')->whereNull('school_id')->update(['school_id' => $schoolId]);
        DB::table('classes')->whereNull('school_id')->update(['school_id' => $schoolId]);
        DB::table('subjects')->whereNull('school_id')->update(['school_id' => $schoolId]);
        DB::table('students')->whereNull('school_id')->update(['school_id' => $schoolId]);
        DB::table('report_cards')->whereNull('school_id')->update(['school_id' => $schoolId]);
    }

    public function down(): void
    {
        // Reversible without data loss
    }
};
