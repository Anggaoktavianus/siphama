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
        Schema::create('control_pesticides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pest_control_id')->constrained()->onDelete('cascade');
            $table->foreignId('pesticide_id')->constrained();
            $table->enum('pesticide_type', ['kimia', 'hayati']);
            
            $table->decimal('quantity', 10, 2)->comment('Jumlah pestisida');
            $table->string('unit', 20)->comment('Satuan (liter, kg, ml, dll)');
            $table->string('dosage', 100)->nullable()->comment('Dosis per hektar');
            $table->string('application_method', 200)->nullable()->comment('Cara aplikasi (semprot, tabur, dll)');
            $table->integer('application_frequency')->nullable()->comment('Frekuensi aplikasi');
            
            $table->decimal('cost', 15, 2)->nullable()->comment('Biaya pestisida (Rp)');
            
            $table->timestamps();
            
            $table->index('pesticide_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('control_pesticides');
    }
};
