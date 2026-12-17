<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
                ->constrained('students')
                ->onDelete('cascade');
            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->onDelete('cascade');
            $table->unsignedTinyInteger('sick')->default(0)->comment('Jumlah hari sakit');
            $table->unsignedTinyInteger('permission')->default(0)->comment('Jumlah hari izin');
            $table->unsignedTinyInteger('alpha')->default(0)->comment('Jumlah hari alpha');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->index('student_id');
            $table->index('academic_year_id');
            $table->unique(['student_id', 'academic_year_id'], 'attendance_student_year_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};