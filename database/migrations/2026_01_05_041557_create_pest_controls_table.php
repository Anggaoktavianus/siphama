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
        Schema::create('pest_controls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pest_attack_id')->constrained()->onDelete('cascade');
            $table->date('control_date');
            
            // PENGENDALIAN - Pestisida
            $table->decimal('pesticide_chemical_area', 10, 2)->default(0)->comment('Luas pengendalian pestisida kimia (Ha)');
            $table->decimal('pesticide_biological_area', 10, 2)->default(0)->comment('Luas pengendalian pestisida hayati (Ha)');
            
            // PENGENDALIAN - Eradikasi
            $table->decimal('eradication_area', 10, 2)->default(0)->comment('Luas eradikasi (Ha)');
            
            // PENGENDALIAN - Cara Lain
            $table->decimal('other_method_area', 10, 2)->default(0)->comment('Luas cara lain (Ha)');
            
            // Detail Metode
            $table->text('control_method_description')->nullable()->comment('Deskripsi detail metode pengendalian');
            $table->string('eradication_method', 200)->nullable()->comment('Metode eradikasi (cabut, bakar, dll)');
            $table->string('other_method', 200)->nullable()->comment('Metode cara lain');
            
            // Biaya
            $table->decimal('cost', 15, 2)->nullable()->comment('Biaya pengendalian (Rp)');
            
            // Efektivitas
            $table->enum('effectiveness', ['sangat_efektif', 'efektif', 'kurang_efektif', 'tidak_efektif'])->nullable();
            $table->decimal('effectiveness_percentage', 5, 2)->nullable()->comment('Persentase efektivitas (%)');
            
            // Metadata
            $table->enum('data_source', ['jateng', 'kabupaten', 'manual'])->default('manual');
            
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
            
            $table->index('control_date');
            $table->index('effectiveness');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pest_controls');
    }
};
