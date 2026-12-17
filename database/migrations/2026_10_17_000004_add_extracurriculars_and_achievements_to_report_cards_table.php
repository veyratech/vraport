<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('report_cards', function (Blueprint $table) {
            $table->json('extracurriculars')->nullable()->after('notes_homeroom');
            $table->json('achievements')->nullable()->after('extracurriculars');
        });
    }

    public function down(): void
    {
        Schema::table('report_cards', function (Blueprint $table) {
            $table->dropColumn(['extracurriculars', 'achievements']);
        });
    }
};
