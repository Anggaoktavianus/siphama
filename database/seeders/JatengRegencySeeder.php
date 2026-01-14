<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Regency, Province};

class JatengRegencySeeder extends Seeder
{
    public function run(): void
    {
        // regencies.id is char(4) containing the code (3301, 3302, etc.)
        // province_id is char(2) containing province code (33 for Jateng)
        $provinceId = '33';
        
        $regencies = [
            ['id' => '3301', 'name' => 'Cilacap'],
            ['id' => '3302', 'name' => 'Banyumas'],
            ['id' => '3303', 'name' => 'Purbalingga'],
            ['id' => '3304', 'name' => 'Banjarnegara'],
            ['id' => '3305', 'name' => 'Kebumen'],
            ['id' => '3306', 'name' => 'Purworejo'],
            ['id' => '3307', 'name' => 'Wonosobo'],
            ['id' => '3308', 'name' => 'Magelang'],
            ['id' => '3309', 'name' => 'Boyolali'],
            ['id' => '3310', 'name' => 'Klaten'],
            ['id' => '3311', 'name' => 'Sukoharjo'],
            ['id' => '3312', 'name' => 'Wonogiri'],
            ['id' => '3313', 'name' => 'Karanganyar'],
            ['id' => '3314', 'name' => 'Sragen'],
            ['id' => '3315', 'name' => 'Grobogan'],
            ['id' => '3316', 'name' => 'Blora'],
            ['id' => '3317', 'name' => 'Rembang'],
            ['id' => '3318', 'name' => 'Pati'],
            ['id' => '3319', 'name' => 'Kudus'],
            ['id' => '3320', 'name' => 'Jepara'],
            ['id' => '3321', 'name' => 'Demak'],
            ['id' => '3322', 'name' => 'Semarang'],
            ['id' => '3323', 'name' => 'Temanggung'],
            ['id' => '3324', 'name' => 'Kendal'],
            ['id' => '3325', 'name' => 'Batang'],
            ['id' => '3326', 'name' => 'Pekalongan'],
            ['id' => '3327', 'name' => 'Pemalang'],
            ['id' => '3328', 'name' => 'Tegal'],
            ['id' => '3329', 'name' => 'Brebes'],
            ['id' => '3371', 'name' => 'Kota Magelang'],
            ['id' => '3372', 'name' => 'Kota Surakarta'],
            ['id' => '3373', 'name' => 'Kota Salatiga'],
            ['id' => '3374', 'name' => 'Kota Semarang'],
            ['id' => '3375', 'name' => 'Kota Pekalongan'],
            ['id' => '3376', 'name' => 'Kota Tegal'],
        ];
        
        foreach ($regencies as $regency) {
            Regency::updateOrCreate(
                ['id' => $regency['id']],
                array_merge($regency, ['province_id' => $provinceId])
            );
        }
        
        $this->command->info('✓ Seeded ' . count($regencies) . ' Jawa Tengah regencies');
    }
}
