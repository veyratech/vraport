<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->boolean('is_cleared')->default(true)->after('class_id')->comment('Status bebas tanggungan (administrasi/perpustakaan) untuk unduh rapor/SKL');
            $table->string('clearance_notes', 255)->nullable()->after('is_cleared')->comment('Catatan tanggungan jika belum bebas tanggungan');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['is_cleared', 'clearance_notes']);
        });
    }
};
