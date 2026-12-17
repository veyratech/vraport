<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_subject_class_id')
                ->constrained('teacher_subject_classes')
                ->onDelete('cascade');
            $table->string('title');
            $table->enum('type', ['formative', 'sumative', 'uts', 'uas']);
            $table->decimal('weight', 5, 2)->default(100.00)->comment('Bobot persentase');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('assessments', function (Blueprint $table) {
            $table->index('teacher_subject_class_id');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
