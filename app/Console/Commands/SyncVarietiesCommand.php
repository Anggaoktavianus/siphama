<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Variety;
use App\Models\PlantingArea;
use Illuminate\Support\Str;

class SyncVarietiesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'siphama:sync-varieties';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync Variety Master Data (Planting Age) from Transaction Data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting Variety Synchronization...');

        $varieties = Variety::with('plantingAreas')->get();
        $updatedCount = 0;

        foreach ($varieties as $variety) {
            $areas = $variety->plantingAreas;
            
            if ($areas->isEmpty()) {
                continue;
            }

            $mins = [];
            $maxs = [];

            foreach ($areas as $area) {
                if (empty($area->planting_age_text)) continue;

                // Normalize: "7-110", "1- 105", "7-Panen"
                // Extract all numbers
                preg_match_all('/\d+/', $area->planting_age_text, $matches);
                $numbers = $matches[0] ?? [];

                if (count($numbers) >= 2) {
                    $mins[] = (int) $numbers[0];
                    $maxs[] = (int) $numbers[1];
                } elseif (count($numbers) == 1) {
                    // Single number, assume it's max or singular point
                    // Logic: if string contains "Panen" and 1 number, number is starts?
                    // Let's assume singular number is max age if typical, or min?
                    // Safe bet: add to both or ignore.
                    $val = (int) $numbers[0];
                    $mins[] = $val;
                    $maxs[] = $val; 
                }
            }

            if (!empty($mins) || !empty($maxs)) {
                
                // Strategy: Use the MOST COMMON (Mode) or AVERAGE?
                // Or simply the MIN of Mins and MAX of Maxs to show range capability?
                // Let's go with Average for a "Representative" number.
                
                $avgMin = !empty($mins) ? (int) round(collect($mins)->avg()) : null;
                $avgMax = !empty($maxs) ? (int) round(collect($maxs)->avg()) : null;

                // Only update if currently null
                if (is_null($variety->planting_age_min) || is_null($variety->planting_age_max)) {
                    $variety->update([
                        'planting_age_min' => $avgMin,
                        'planting_age_max' => $avgMax ?? $avgMin // If max null, use min match
                    ]);
                    $updatedCount++;
                }
            }
        }

        $this->info("Successfully synched {$updatedCount} varieties.");
    }
}
