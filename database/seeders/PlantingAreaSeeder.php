<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\PlantingArea;
use App\Models\ObservationPeriod;
use App\Models\Commodity;
use App\Models\Variety;
use App\Models\Village;
use Carbon\Carbon;

class PlantingAreaSeeder extends Seeder
{
    public function run(): void
    {
        // Get references
        $period = ObservationPeriod::firstOrCreate(
            ['code' => 'PH-2026-01-01'],
            [
                'name' => 'Periode Januari 2026 - I',
                'season' => 'MT1',
                'start_date' => '2026-01-01',
                'end_date' => '2026-01-15',
                'year' => 2026,
                'period_number' => 1,
                'is_active' => true,
            ]
        );

        $padi = Commodity::where('name', 'like', '%Padi%')->first();
        $regency = DB::table('regencies')->where('id', '3374')->first(); // Kota Semarang
        $district = DB::table('districts')->where('regency_id', '3374')->first();
        $village = DB::table('villages')->where('district_id', $district->id)->first();

        // Create sample planting areas
        PlantingArea::create([
            'observation_period_id' => $period->id,
            // 'province_id' removed as per schema
            'regency_id' => $regency->id,
            'district_id' => $district->id,
            'village_id' => $village->id,
            'commodity_id' => $padi->id,
            'variety_id' => null,
            'total_area' => 25.5,
            'planting_age_min' => 40,
            'planting_age_max' => 50,
            'planting_age_text' => '40-50 HST',
            'data_source' => 'manual',
        ]);
        
        PlantingArea::create([
            'observation_period_id' => $period->id,
            // 'province_id' removed
            'regency_id' => $regency->id,
            'district_id' => $district->id,
            'village_id' => $village->id,
            'commodity_id' => $padi->id,
            'variety_id' => null,
            'total_area' => 10.0,
            'planting_age_min' => 10,
            'planting_age_max' => 20,
            'planting_age_text' => '10-20 HST',
            'data_source' => 'manual',
        ]);

        $this->command->info('✅ Sample Planting Areas seeded!');
    }
}
