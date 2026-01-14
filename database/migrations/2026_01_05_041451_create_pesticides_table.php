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
        Schema::create('pesticides', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique()->nullable();
            $table->string('name', 200);
            $table->enum('type', ['kimia', 'hayati', 'organik']);
            $table->text('active_ingredient')->nullable()->comment('Bahan aktif');
            $table->text('target_pest')->nullable()->comment('OPT target');
            $table->string('dosage', 100)->nullable()->comment('Dosis anjuran');
            $table->text('application_method')->nullable()->comment('Cara aplikasi');
            $table->integer('safety_period')->nullable()->comment('Masa tunggu panen (hari)');
            $table->boolean('is_registered')->default(true)->comment('Terdaftar di Kementan');
            $table->string('registration_number', 100)->nullable()->comment('Nomor registrasi');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('type');
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesticides');
    }
};
