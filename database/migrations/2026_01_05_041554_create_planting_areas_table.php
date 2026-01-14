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
        Schema::create('planting_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('observation_period_id')->constrained()->onDelete('cascade');
            $table->char('regency_id', 4)->nullable();
            $table->char('district_id', 7)->nullable();
            $table->char('village_id', 10)->nullable();
            $table->foreignId('commodity_id')->constrained();
            $table->foreignId('variety_id')->nullable()->constrained();
            $table->string('variety_text', 200)->nullable()->comment('Varietas dalam format teks (multiple)');
            
            // Data Lahan
            $table->decimal('total_area', 10, 2)->comment('Luas total (Ha)');
            $table->integer('planting_age_min')->nullable()->comment('Umur tanaman minimal (hari)');
            $table->integer('planting_age_max')->nullable()->comment('Umur tanaman maksimal (hari)');
            $table->string('planting_age_text', 50)->nullable()->comment('Umur tanaman format teks (7-110)');
            
            // Koordinat
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            
            // Metadata
            $table->enum('data_source', ['jateng', 'kabupaten', 'manual'])->default('manual');
            $table->string('source_sheet', 50)->nullable()->comment('Nama sheet sumber (BMS, TMG, dll)');
            
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['observation_period_id', 'regency_id']);
            $table->index('commodity_id');
            $table->index(['data_source', 'source_sheet']);
            
            // Foreign keys will be added after wilayah tables are populated
            // $table->foreign('regency_id')->references('id')->on('regencies');
            // $table->foreign('district_id')->references('id')->on('districts');
            // $table->foreign('village_id')->references('id')->on('villages');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planting_areas');
    }
};
