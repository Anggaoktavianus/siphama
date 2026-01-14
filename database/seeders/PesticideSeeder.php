<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PesticideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pesticides = [
            [
                'code' => 'PST-KIM-001',
                'name' => 'Pestisida Kimia (Umum)',
                'type' => 'kimia',
                'active_ingredient' => 'Bahan kimia sintetis',
                'target_pest' => 'Berbagai jenis OPT',
                'dosage' => 'Sesuai anjuran label',
                'application_method' => 'Penyemprotan',
                'safety_period' => 7,
                'is_registered' => true,
                'registration_number' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'PST-HAY-001',
                'name' => 'Pestisida Hayati (Umum)',
                'type' => 'hayati',
                'active_ingredient' => 'Mikroorganisme atau bahan alami',
                'target_pest' => 'Berbagai jenis OPT',
                'dosage' => 'Sesuai anjuran label',
                'application_method' => 'Penyemprotan',
                'safety_period' => 3,
                'is_registered' => true,
                'registration_number' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'PST-ORG-001',
                'name' => 'Pestisida Organik (Umum)',
                'type' => 'organik',
                'active_ingredient' => 'Ekstrak nabati',
                'target_pest' => 'Berbagai jenis OPT',
                'dosage' => 'Sesuai anjuran',
                'application_method' => 'Penyemprotan',
                'safety_period' => 1,
                'is_registered' => false,
                'registration_number' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('pesticides')->insert($pesticides);
    }
}
