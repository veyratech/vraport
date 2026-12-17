<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Titimangsa rapor pada tabel academic_years
        Schema::table('academic_years', function (Blueprint $table) {
            $table->date('report_date')->nullable()->after('is_active')->comment('Tanggal titimangsa resmi pembagian rapor dinas');
        });

        // 2. Scan tanda tangan digital pada tabel users (guru/wali kelas)
        Schema::table('users', function (Blueprint $table) {
            $table->string('signature')->nullable()->after('role')->comment('Scan tanda tangan digital transparan guru/wali kelas');
        });

        // 3. Konfigurasi kelulusan & penomoran SKL pada tabel schools
        Schema::table('schools', function (Blueprint $table) {
            $table->date('graduation_date')->nullable()->after('principal_signature')->comment('Tanggal resmi penetapan kelulusan');
            $table->string('skl_letter_number_format', 150)->nullable()->after('graduation_date')->comment('Format penomoran surat SKL');
        });

        // 4. Tabel Surat Keterangan Lulus (SKL)
        Schema::create('skl_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
            $table->string('letter_number', 100)->comment('Nomor surat dinas SKL');
            $table->enum('status', ['LULUS', 'TIDAK LULUS'])->default('LULUS');
            $table->decimal('average_score', 5, 2)->default(0)->comment('Rata-rata nilai rapor');
            $table->decimal('exam_score', 5, 2)->nullable()->comment('Nilai ujian sekolah (jika ada)');
            $table->text('notes')->nullable();
            $table->string('qr_hash_token', 64)->unique()->comment('Token verifikasi keaslian SKL');
            $table->timestamps();

            $table->unique(['school_id', 'student_id', 'academic_year_id'], 'skl_student_year_unique');
        });

        // 5. Tabel Pengumuman & Kalender Akademik Sekolah
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->onDelete('cascade');
            $table->foreignId('author_id')->constrained('users')->onDelete('cascade');
            $table->string('title', 200);
            $table->text('content');
            $table->enum('category', ['akademik', 'ujian', 'rapor', 'libur', 'umum'])->default('umum');
            $table->enum('target_role', ['all', 'teacher', 'student'])->default('all');
            $table->date('event_date')->nullable()->comment('Tanggal agenda/deadline terkait');
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();

            $table->index(['school_id', 'is_pinned', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('skl_records');

        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn(['graduation_date', 'skl_letter_number_format']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('signature');
        });

        Schema::table('academic_years', function (Blueprint $table) {
            $table->dropColumn('report_date');
        });
    }
};
