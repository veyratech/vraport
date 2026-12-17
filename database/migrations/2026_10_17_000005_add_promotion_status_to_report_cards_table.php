<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('report_cards', function (Blueprint $table) {
            $table->string('promotion_status', 50)->nullable()->default('auto')->after('notes_homeroom')
                ->comment('Status kenaikan: auto, naik, tinggal, lulus, tidak_lulus, custom');
            $table->string('promotion_target_class', 100)->nullable()->after('promotion_status');
            $table->text('promotion_notes')->nullable()->after('promotion_target_class');
        });
    }

    public function down(): void
    {
        Schema::table('report_cards', function (Blueprint $table) {
            $table->dropColumn(['promotion_status', 'promotion_target_class', 'promotion_notes']);
        });
    }
};
