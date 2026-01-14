<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Commodity;

class CommoditySeeder extends Seeder
{
    public function run(): void
    {
        $commodities = [
            ['code' => '01', 'name' => 'Padi', 'category' => 'tanaman_pangan'],
            ['code' => '02', 'name' => 'Jagung', 'category' => 'tanaman_pangan'],
            ['code' => '03', 'name' => 'Ubi Kayu', 'category' => 'tanaman_pangan'],
            ['code' => '04', 'name' => 'Ubi Jalar', 'category' => 'tanaman_pangan'],
            ['code' => '05', 'name' => 'Kacang Tanah', 'category' => 'tanaman_pangan'],
            ['code' => '06', 'name' => 'Kedelai', 'category' => 'tanaman_pangan'],
            ['code' => '07', 'name' => 'Kacang Hijau', 'category' => 'tanaman_pangan'],
        ];
        
        foreach ($commodities as $commodity) {
            Commodity::updateOrCreate(
                ['code' => $commodity['code']],
                array_merge($commodity, ['is_active' => true])
            );
        }
        
        $this->command->info('✓ Seeded ' . count($commodities) . ' commodities');
    }
}
