<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Index pada users table untuk filtering role dan school_id
        Schema::table('users', function (Blueprint $table) {
            $table->index('role', 'users_role_idx');
            // school_id might not exist on users directly, adding conditionally
        });

        // Index pada schools table untuk filtering status
        Schema::table('schools', function (Blueprint $table) {
            $table->index('status', 'schools_status_idx');
            $table->index('subscription_expires_at', 'schools_subscription_expires_idx');
        });

        // Index pada student_scores untuk query perhitungan nilai
        Schema::table('student_scores', function (Blueprint $table) {
            // Index sudah ada, pastikan composite index untuk query gabungan
            $table->index(['assessment_id', 'student_id'], 'student_scores_assessment_student_idx');
        });

        // Index pada report_cards untuk query locking dan status
        Schema::table('report_cards', function (Blueprint $table) {
            $table->index(['is_locked', 'school_id'], 'report_cards_locked_school_idx');
            $table->index(['student_id', 'academic_year_id', 'class_id'], 'report_cards_student_year_class_idx');
        });

        // Index pada academic_years untuk query aktif
        Schema::table('academic_years', function (Blueprint $table) {
            $table->index(['is_active', 'school_id'], 'academic_years_active_school_idx');
        });

        // Index pada students untuk query school-based
        Schema::table('students', function (Blueprint $table) {
            $table->index(['school_id', 'class_id'], 'students_school_class_idx');
        });

        // Index pada teacher_subject_classes untuk query per mapping guru_mapel
        Schema::table('teacher_subject_classes', function (Blueprint $table) {
            $table->index(['teacher_id', 'class_id', 'academic_year_id'], 'tsc_teacher_class_year_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_role_idx');
        });

        Schema::table('schools', function (Blueprint $table) {
            $table->dropIndex('schools_status_idx');
            $table->dropIndex('schools_subscription_expires_idx');
        });

        Schema::table('student_scores', function (Blueprint $table) {
            $table->dropIndex('student_scores_assessment_student_idx');
        });

        Schema::table('report_cards', function (Blueprint $table) {
            $table->dropIndex('report_cards_locked_school_idx');
            $table->dropIndex('report_cards_student_year_class_idx');
        });

        Schema::table('academic_years', function (Blueprint $table) {
            $table->dropIndex('academic_years_active_school_idx');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->dropIndex('students_school_class_idx');
        });

        Schema::table('teacher_subject_classes', function (Blueprint $table) {
            $table->dropIndex('tsc_teacher_class_year_idx');
        });
    }
};
