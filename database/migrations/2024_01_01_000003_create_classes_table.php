<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 20);
            $table->tinyInteger('grade_level')->comment('10, 11, or 12');
            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->onDelete('restrict');
            $table->foreignId('homeroom_teacher_id')
                ->constrained('users')
                ->onDelete('restrict');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('classes', function (Blueprint $table) {
            $table->index(['academic_year_id', 'grade_level']);
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
