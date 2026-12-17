<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Projek P5 Utama
        Schema::create('p5_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->string('theme', 150)->comment('Tema Projek Kemendikbud');
            $table->string('title', 255)->comment('Judul / Nama Projek P5');
            $table->text('description')->nullable()->comment('Deskripsi / Gambaran Umum Projek');
            $table->foreignId('facilitator_id')->nullable()->constrained('users')->onDelete('set null')->comment('Koordinator / Fasilitator P5');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['school_id', 'class_id', 'academic_year_id']);
        });

        // 2. Target Dimensi & Sub-elemen Projek P5
        Schema::create('p5_project_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('p5_project_id')->constrained('p5_projects')->onDelete('cascade');
            $table->string('dimension', 150)->comment('Dimensi Profil Pelajar Pancasila');
            $table->string('element', 200)->nullable()->comment('Elemen');
            $table->text('sub_element')->comment('Sub-elemen capaian fase');
            $table->timestamps();

            $table->index('p5_project_id');
        });

        // 3. Asesmen / Nilai Capaian Dimensi Siswa (MB, SB, BSH, SAB)
        Schema::create('p5_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('p5_project_target_id')->constrained('p5_project_targets')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->enum('predicate', ['MB', 'SB', 'BSH', 'SAB'])->nullable()->comment('MB=Mulai Berkembang, SB=Sedang Berkembang, BSH=Berkembang Sesuai Harapan, SAB=Sangat Berkembang');
            $table->timestamps();

            $table->unique(['p5_project_target_id', 'student_id'], 'p5_scores_target_student_unique');
        });

        // 4. Catatan Proses Siswa pada Projek P5
        Schema::create('p5_student_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('p5_project_id')->constrained('p5_projects')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->text('process_notes')->nullable()->comment('Catatan deskripsi perkembangan proses projek');
            $table->timestamps();

            $table->unique(['p5_project_id', 'student_id'], 'p5_notes_project_student_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('p5_student_notes');
        Schema::dropIfExists('p5_scores');
        Schema::dropIfExists('p5_project_targets');
        Schema::dropIfExists('p5_projects');
    }
};
