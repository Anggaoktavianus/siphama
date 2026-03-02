<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Variety;
use App\Models\PlantingArea;

class MergeDuplicateVarietiesSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Merging Duplicate Varieties...');

        // Find duplicates grouping by name and commodity_id
        $duplicates = Variety::select('name', 'commodity_id', DB::raw('count(*) as total'))
            ->groupBy('name', 'commodity_id')
            ->having('total', '>', 1)
            ->get();

        $mergedCount = 0;

        foreach ($duplicates as $dup) {
            // Get all varieties with this name and commodity_id
            $varieties = Variety::where('name', $dup->name)
                ->where('commodity_id', $dup->commodity_id)
                ->orderBy('id')
                ->get();

            if ($varieties->count() < 2) continue;

            // Keep the first one as master
            $master = $varieties->first();
            $masterId = $master->id;

            // The rest are to be merged and deleted
            $toMerge = $varieties->slice(1);

            foreach ($toMerge as $victim) {
                $victimId = $victim->id;
                
                // 1. Update PlantingArea
                // Update 'variety_id' to masterId
                $updatedPA = PlantingArea::where('variety_id', $victimId)->update(['variety_id' => $masterId]);
                
                // 2. Update PestAttackVariety Pivot
                // We need to be careful with unique constraints in pivot (pest_attack_id, variety_id)
                // If we blindly update, we might violate unique constraint if the attack already has the master variety.
                // So we check first.
                
                $pivotEntries = DB::table('pest_attack_variety')->where('variety_id', $victimId)->get();
                
                foreach($pivotEntries as $pivot) {
                    $attackId = $pivot->pest_attack_id;
                    
                    // Check if master already exists for this attack
                    $exists = DB::table('pest_attack_variety')
                        ->where('pest_attack_id', $attackId)
                        ->where('variety_id', $masterId)
                        ->exists();
                        
                    if ($exists) {
                        // If master already exists, just delete the victim entry
                        DB::table('pest_attack_variety')
                            ->where('pest_attack_id', $attackId)
                            ->where('variety_id', $victimId)
                            ->delete();
                    } else {
                        // If not, update victim to master
                        DB::table('pest_attack_variety')
                            ->where('pest_attack_id', $attackId)
                            ->where('variety_id', $victimId)
                            ->update(['variety_id' => $masterId]);
                    }
                }
                
                // 3. Delete the victim variety
                $victim->delete();
            }
            
            $mergedCount++;
            $this->command->info("Merged {$toMerge->count()} duplicates for {$dup->name} (Commodity {$dup->commodity_id})");
        }

        $this->command->info("Completed! Merged $mergedCount unique variety groups.");
    }
}
