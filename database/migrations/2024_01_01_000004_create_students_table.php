<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');
            $table->string('nis', 30)->unique();
            $table->string('nisn', 30)->unique();
            $table->enum('gender', ['L', 'P']);
            $table->date('birth_date');
            $table->foreignId('class_id')
                ->constrained('classes')
                ->onDelete('restrict');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('students', function (Blueprint $table) {
            $table->index('nis');
            $table->index('nisn');
            $table->index('class_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
