<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ObservationPeriod;
use Carbon\Carbon;

class ObservationPeriodJatengSeeder extends Seeder
{
    /**
     * Seed observation period for Jateng CSV data
     */
    public function run(): void
    {
        // TB 2 (16-30 September 2025)
        ObservationPeriod::updateOrCreate(
            ['code' => 'TB2-2025-SEP'],
            [
                'name' => 'TB 2 (16-30 September 2025)',
                'season' => 'TB2',
                'start_date' => Carbon::parse('2025-09-16'),
                'end_date' => Carbon::parse('2025-09-30'),
                'year' => 2025,
                'period_number' => 2,
                'description' => 'Periode pengamatan TB 2 - Data dari BPTPHP Jawa Tengah',
                'is_active' => true,
            ]
        );

        $this->command->info('✓ Created observation period: TB 2 (16-30 September 2025)');
    }
}
