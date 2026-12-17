<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->enum('category', ['wajib', 'muatan_lokal', 'pilihan']);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('subjects', function (Blueprint $table) {
            $table->index('code');
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
