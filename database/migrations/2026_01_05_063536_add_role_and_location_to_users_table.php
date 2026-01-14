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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role_id')) {
                $table->foreignId('role_id')->nullable()->after('password')->constrained()->onDelete('set null');
                $table->char('province_id', 2)->nullable()->after('role_id');
                $table->char('regency_id', 4)->nullable()->after('province_id');
                $table->char('district_id', 7)->nullable()->after('regency_id');
                $table->enum('karisidenan', [
                    'Banyumas',
                    'Pekalongan', 
                    'Semarang',
                    'Surakarta',
                    'Kedu',
                    'Pati'
                ])->nullable()->after('district_id')->comment('Wilayah eks-karesidenan untuk Admin Lab Karisidenan');
                $table->boolean('is_active')->default(true)->after('karisidenan');
                $table->timestamp('last_login_at')->nullable()->after('is_active');
                
                // Foreign keys
                $table->foreign('province_id')->references('id')->on('provinces')->onDelete('set null');
                $table->foreign('regency_id')->references('id')->on('regencies')->onDelete('set null');
                $table->foreign('district_id')->references('id')->on('districts')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['province_id']);
            $table->dropForeign(['regency_id']);
            $table->dropForeign(['district_id']);
            
            $table->dropColumn([
                'role_id',
                'province_id',
                'regency_id',
                'district_id',
                'karisidenan',
                'is_active',
                'last_login_at'
            ]);
        });
    }
};
