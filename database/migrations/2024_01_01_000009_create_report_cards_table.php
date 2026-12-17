<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
                ->constrained('students')
                ->onDelete('restrict');
            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->onDelete('restrict');
            $table->foreignId('class_id')
                ->constrained('classes')
                ->onDelete('restrict');
            $table->unsignedTinyInteger('final_attendance_sick')->default(0)->comment('Total hari sakit');
            $table->unsignedTinyInteger('final_attendance_permission')->default(0)->comment('Total hari izin');
            $table->unsignedTinyInteger('final_attendance_alpha')->default(0)->comment('Total hari alpha');
            $table->text('notes_homeroom')->nullable()->comment('Catatan wali kelas');
            $table->string('qr_hash_token', 64)->unique()->comment('Token hash untuk verifikasi digital rapor');
            $table->boolean('is_locked')->default(false)->comment('Rapor sudah dikunci/tidak');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('report_cards', function (Blueprint $table) {
            $table->index('student_id');
            $table->index(['academic_year_id', 'class_id']);
            $table->index('qr_hash_token');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_cards');
    }
};
