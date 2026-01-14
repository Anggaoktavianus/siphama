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
        Schema::create('seasonal_patterns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pest_type_id')->constrained();
            $table->char('regency_id', 4)->nullable();
            $table->foreignId('commodity_id')->constrained();
            
            $table->enum('season', ['MT1', 'MT2', 'MT3', 'TB1', 'TB2', 'TB3']);
            $table->integer('year');
            
            // Statistik
            $table->decimal('avg_attack_area', 10, 2)->nullable()->comment('Rata-rata luas serangan (Ha)');
            $table->decimal('max_attack_area', 10, 2)->nullable()->comment('Luas serangan maksimal (Ha)');
            $table->decimal('min_attack_area', 10, 2)->nullable()->comment('Luas serangan minimal (Ha)');
            $table->integer('total_attack_count')->nullable()->comment('Jumlah kejadian serangan');
            
            // Tingkat Keparahan Dominan
            $table->enum('dominant_severity', ['ringan', 'sedang', 'berat', 'puso'])->nullable();
            
            // Prediksi
            $table->boolean('is_high_risk_season')->default(false)->comment('Musim berisiko tinggi');
            $table->enum('risk_level', ['rendah', 'sedang', 'tinggi', 'sangat_tinggi'])->nullable();
            
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['pest_type_id', 'regency_id', 'commodity_id', 'season', 'year'], 'uk_pattern');
            $table->index(['season', 'year']);
            $table->index(['is_high_risk_season', 'risk_level']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seasonal_patterns');
    }
};
