<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ObservationPeriod;
use Carbon\Carbon;

class ObservationPeriodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ObservationPeriod::create([
            'id' => 1,
            'code' => 'TB-2-SEP-2025',
            'name' => 'TB 2 SEPTEMBER 2025',
            'start_date' => '2025-09-16', // TB 2 starts mid month usually
            'end_date' => '2025-09-30',
            'year' => 2025,
            'period_number' => 18, // example
            'description' => 'Periode Pengamatan TB 2 September 2025',
            'is_active' => true
        ]);
    }
}
