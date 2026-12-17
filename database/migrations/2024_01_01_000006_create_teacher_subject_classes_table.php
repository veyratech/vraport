<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_subject_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')
                ->constrained('users')
                ->onDelete('cascade');
            $table->foreignId('subject_id')
                ->constrained('subjects')
                ->onDelete('restrict');
            $table->foreignId('class_id')
                ->constrained('classes')
                ->onDelete('cascade');
            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->onDelete('cascade');

            $table->unique(['teacher_id', 'subject_id', 'class_id', 'academic_year_id'], 'tsc_teacher_subject_unique');
            $table->timestamps();
        });

        Schema::table('teacher_subject_classes', function (Blueprint $table) {
            $table->index(['teacher_id', 'academic_year_id'], 'tsc_teacher_year_idx');
            $table->index(['class_id', 'academic_year_id'], 'tsc_class_year_idx');
            $table->index('subject_id', 'tsc_subject_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_subject_classes');
    }
};
