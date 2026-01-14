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
        Schema::create('attack_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pest_attack_id')->constrained()->onDelete('cascade')->comment('Serangan periode saat ini');
            $table->foreignId('previous_period_id')->nullable()->constrained('observation_periods')->comment('Periode sebelumnya');
            
            // Data Periode Sebelumnya (LKS TB LALU)
            $table->decimal('previous_light', 10, 2)->default(0);
            $table->decimal('previous_moderate', 10, 2)->default(0);
            $table->decimal('previous_severe', 10, 2)->default(0);
            $table->decimal('previous_puso', 10, 2)->default(0);
            
            // Fluktuasi
            $table->enum('fluctuation', ['naik', 'turun', 'tetap', 'baru'])->nullable()->comment('Tren serangan');
            $table->decimal('fluctuation_percentage', 10, 2)->nullable()->comment('Persentase perubahan (%)');
            $table->decimal('fluctuation_area', 10, 2)->nullable()->comment('Selisih luas (Ha)');
            
            // Kondisi Serangan TB Lalu
            $table->enum('previous_condition', ['ringan', 'sedang', 'berat', 'puso', 'tidak_ada'])->nullable()->comment('Kondisi periode sebelumnya');
            
            // Analisis
            $table->boolean('is_outbreak')->default(false)->comment('Apakah terjadi ledakan populasi');
            $table->decimal('outbreak_threshold', 5, 2)->nullable()->comment('Threshold outbreak (%)');
            
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('fluctuation');
            $table->index('is_outbreak');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attack_history');
    }
};
