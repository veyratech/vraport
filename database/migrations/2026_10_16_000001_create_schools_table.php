<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 50)->unique()->comment('Slug / kode unik lembaga');
            $table->string('npsn', 20)->nullable();
            $table->enum('level', ['SD', 'SMP', 'SMA', 'SMK', 'Madrasah', 'Lainnya'])->default('SMA');
            $table->text('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('website', 255)->nullable();
            $table->string('logo')->nullable();
            $table->string('letterhead')->nullable()->comment('Kop surat lembaga');
            $table->string('principal_name')->nullable();
            $table->string('principal_nip', 50)->nullable();
            $table->enum('status', ['active', 'inactive', 'trial'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
