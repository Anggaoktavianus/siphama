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
        Schema::create('pest_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique()->comment('Kode OPT (0101=PBP, 0102=WBC, dll)');
            $table->string('name', 100)->comment('Nama OPT');
            $table->string('full_name', 200)->nullable()->comment('Nama lengkap');
            $table->string('scientific_name', 200)->nullable()->comment('Nama ilmiah');
            $table->enum('category', ['hama', 'penyakit', 'gulma']);
            $table->text('description')->nullable();
            $table->text('control_method')->nullable()->comment('Metode pengendalian yang direkomendasikan');
            $table->decimal('threshold_level', 5, 2)->nullable()->comment('Ambang ekonomi (%)');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('code');
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pest_types');
    }
};
