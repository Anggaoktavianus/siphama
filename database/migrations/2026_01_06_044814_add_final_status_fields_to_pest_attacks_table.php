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
        Schema::table('pest_attacks', function (Blueprint $table) {
            // KEADAAN SERANGAN AKHIR (setelah pengendalian)
            $table->decimal('final_light', 10, 2)->default(0)->after('alert_area')
                ->comment('Keadaan serangan ringan akhir (Ha)');
            $table->decimal('final_moderate', 10, 2)->default(0)->after('final_light')
                ->comment('Keadaan serangan sedang akhir (Ha)');
            $table->decimal('final_severe', 10, 2)->default(0)->after('final_moderate')
                ->comment('Keadaan serangan berat akhir (Ha)');
            $table->decimal('final_puso', 10, 2)->default(0)->after('final_severe')
                ->comment('Keadaan PUSO akhir (Ha)');
            $table->decimal('total_attack_area', 10, 2)->default(0)->after('final_puso')
                ->comment('Total luas serangan (Ha)');
            
            // Bulan pengamatan
            $table->integer('observation_month')->nullable()->after('observation_date')
                ->comment('Bulan pengamatan (1-12)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pest_attacks', function (Blueprint $table) {
            $table->dropColumn([
                'final_light',
                'final_moderate',
                'final_severe',
                'final_puso',
                'total_attack_area',
                'observation_month'
            ]);
        });
    }
};
