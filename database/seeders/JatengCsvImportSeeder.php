<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{PestAttack, PestControl, PlantingArea, PestType, ObservationPeriod, Regency, Commodity, Variety};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JatengCsvImportSeeder extends Seeder
{
    private $observationPeriod;
    private $pestTypes = [];
    private $regencies = [];
    private $commodities = [];
    private $varieties = [];
    private $plantingAreas = [];
    
    private $stats = [
        'planting_areas' => 0,
        'pest_attacks' => 0,
        'pest_controls' => 0,
        'skipped' => 0,
        'errors' => [],
    ];

    public function run(): void
    {
        $this->command->info('Starting Jateng CSV Import...');

        // Clear existing data as requested
        $this->command->info('Clearing old operational data...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        PestControl::truncate();
        PestAttack::truncate();
        PlantingArea::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        // Load master data
        $this->loadMasterData();
        
        // Import CSV
        $csvFile = base_path('sampel_jateng_cleaned.csv');
        
        if (!file_exists($csvFile)) {
            $this->command->error("CSV file not found: $csvFile");
            return;
        }
        
        $handle = fopen($csvFile, 'r');
        $rowNumber = 0;
        
        DB::beginTransaction();
        
        try {
            while (($row = fgetcsv($handle)) !== false) {
                $rowNumber++;
                $this->processRow($row, $rowNumber);
            }
            
            DB::commit();
            $this->printStats();
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error("Import failed at row $rowNumber: " . $e->getMessage());
            throw $e;
        } finally {
            fclose($handle);
        }
    }
    
    private $pestTypesByName = [];
    private $regencyMapping = [
        '3330' => '3329', // Brebes often miscoded as 3330
    ];

    private function loadMasterData()
    {
        $this->command->info('Loading master data...');
        
        // Observation Period
        $this->observationPeriod = ObservationPeriod::where('code', 'TB2-2025-SEP')->first();
        if (!$this->observationPeriod) {
            throw new \Exception('Observation period TB2-2025-SEP not found. Run ObservationPeriodJatengSeeder first.');
        }
        
        // Pest Types (indexed by code and name)
        PestType::all()->each(function($pt) {
            $this->pestTypes[$pt->code] = $pt;
            $this->pestTypesByName[strtolower($pt->name)] = $pt;
        });
        
        // Regencies (indexed by id which contains the code)
        Regency::all()->each(function($r) {
            $this->regencies[$r->id] = $r; // id is '3301', '3302', etc.
        });
        
        // Commodities (indexed by code)
        Commodity::all()->each(function($c) {
            $this->commodities[$c->code] = $c;
        });
        
        $this->command->info("✓ Loaded: {$this->observationPeriod->name}, " . count($this->pestTypes) . " pest types, " . count($this->regencies) . " regencies");
    }
    
    private function processRow($row, $rowNumber)
    {
        // CSV columns (0-indexed):
        // 0=Kode Kab, 1=Kabupaten, 2=Kode Kom, 3=Komoditas, 4=Varietas, 5=Luas, 6=Umur,
        // 7=Kode OPT, 8=Jenis OPT,
        // 9-13=SISA (R,S,B,P,Jml), 14=Terkendali, 15=Panen,
        // 16-20=TAMBAH (R,S,B,P,Jml),
        // 21-24=PENGENDALIAN (Kimia,Hayati,Eradikasi,Lain), 25=Jml Pengendalian,
        // 26-30=KEADAAN (R,S,B,P,Jml), 31=Waspada
        
        $regencyCode = trim($row[0] ?? '');
        $commodityCode = trim($row[2] ?? '');
        $varietyName = trim($row[4] ?? '');
        $pestCode = trim($row[7] ?? '');
        
        // Skip if missing critical data
        if (empty($regencyCode) || empty($commodityCode) || empty($pestCode)) {
            $this->stats['skipped']++;
            return;
        }
        
        // Apply regency mapping
        if (isset($this->regencyMapping[$regencyCode])) {
            $regencyCode = $this->regencyMapping[$regencyCode];
        }

        // Get master data
        $regency = $this->regencies[$regencyCode] ?? null;
        $commodity = $this->commodities[$commodityCode] ?? null;
        $pestType = $this->pestTypes[$pestCode] ?? null;
        
        // Fallback: Try looking up pest by name if code failed
        if (!$pestType) {
            // Trim leading zeros (e.g. '101' vs '0101')
            $altCode = ltrim($pestCode, '0');
            $pestType = $this->pestTypes[$altCode] ?? null;
            
            // Try by name
            if (!$pestType) {
                 $pestName = trim($row[8] ?? '');
                 if (!empty($pestName)) {
                     $pestType = $this->pestTypesByName[strtolower($pestName)] ?? null;
                     
                     // If still null, CREATE it (specific fix for known missing data)
                     if (!$pestType) {
                         $this->command->warn("Creating missing pest type: $pestName ($pestCode) for commodity " . $commodity->name);
                         
                         $pestType = PestType::create([
                             'code' => $pestCode,
                             'name' => $pestName,
                             'commodity_id' => $commodity->id,
                             'category' => (stripos($pestName, 'wereng') !== false || stripos($pestName, 'kumbang') !== false) ? 'hama' : 'penyakit',
                             'is_active' => true,
                         ]);
                         
                         // Add to local cache
                         $this->pestTypes[$pestCode] = $pestType;
                         $this->pestTypesByName[strtolower($pestName)] = $pestType;
                     }
                 }
            }
        }
        
        if (!$regency) {
            $this->stats['errors'][] = "Row $rowNumber: Regency not found (Code: $regencyCode)";
            $this->stats['skipped']++;
            return;
        }

        if (!$commodity) {
             $this->stats['errors'][] = "Row $rowNumber: Commodity not found (Code: $commodityCode)";
             $this->stats['skipped']++;
             return;
        }

        if (!$pestType) {
             $this->stats['errors'][] = "Row $rowNumber: Pest Type not found (Code: $pestCode, Name: " . ($row[8] ?? '') . ")";
             $this->stats['skipped']++;
             return;
        }
        
        // Get or create variety
        $variety = $this->getOrCreateVariety($varietyName, $commodity->id);
        
        // Get or create planting area
        $plantingArea = $this->getOrCreatePlantingArea($regency, $commodity, $variety, $row);
        
        // Create PestAttack
        $pestAttack = $this->createPestAttack($plantingArea, $pestType, $row, $rowNumber);
        
        // Create PestControl (if has control data)
        $this->createPestControl($pestAttack, $row);
    }
    
    private function getOrCreateVariety($name, $commodityId)
    {
        if (empty($name)) {
            $name = 'Unknown';
        }
        
        $key = $commodityId . '_' . $name;
        
        if (!isset($this->varieties[$key])) {
            $this->varieties[$key] = Variety::firstOrCreate(
                ['name' => $name, 'commodity_id' => $commodityId],
                ['is_active' => true]
            );
        }
        
        return $this->varieties[$key];
    }
    
    private $regencyVillageCache = [];

    private function getOrCreatePlantingArea($regency, $commodity, $variety, $row)
    {
        $totalArea = floatval($row[5] ?? 0);
        
        // Find a representative village (first one) for this regency
        // This is a WORKAROUND to make data appear in the App which requires Village selection
        if (!isset($this->regencyVillageCache[$regency->id])) {
            $village = \App\Models\Village::whereHas('district', function($q) use ($regency) {
                $q->where('regency_id', $regency->id);
            })->first();
            
            $this->regencyVillageCache[$regency->id] = $village ? $village->id : null;
        }
        $villageId = $this->regencyVillageCache[$regency->id];
        
        // Use unique key based on regency + commodity + variety
        $key = $regency->id . '_' . $commodity->id . '_' . $variety->id;
        
        if (!isset($this->plantingAreas[$key])) {
            $this->plantingAreas[$key] = PlantingArea::firstOrCreate(
                [
                    'regency_id' => $regency->id,
                    'commodity_id' => $commodity->id,
                    'variety_id' => $variety->id,
                    'observation_period_id' => $this->observationPeriod->id,
                ],
                [
                    'village_id' => $villageId, // Assign the found village ID
                    'total_area' => $totalArea > 0 ? $totalArea : 1, // Default 1 if 0
                ]
            );
            $this->stats['planting_areas']++;
        }
        
        return $this->plantingAreas[$key];
    }
    
    private function createPestAttack($plantingArea, $pestType, $row, $rowNumber)
    {
        $pestAttack = PestAttack::create([
            'planting_area_id' => $plantingArea->id,
            'pest_type_id' => $pestType->id,
            'observation_period_id' => $this->observationPeriod->id,
            'observation_date' => $this->observationPeriod->start_date,
            'observation_month' => $this->observationPeriod->start_date->month,
            
            // SISA SERANGAN (cols 9-12)
            'remaining_light' => floatval($row[9] ?? 0),
            'remaining_moderate' => floatval($row[10] ?? 0),
            'remaining_severe' => floatval($row[11] ?? 0),
            'remaining_puso' => floatval($row[12] ?? 0),
            
            // Terkendali & Panen (cols 14-15)
            'controlled_area' => floatval($row[14] ?? 0),
            'harvested_area' => floatval($row[15] ?? 0),
            
            // TAMBAH SERANGAN (cols 16-19)
            'new_light' => floatval($row[16] ?? 0),
            'new_moderate' => floatval($row[17] ?? 0),
            'new_severe' => floatval($row[18] ?? 0),
            'new_puso' => floatval($row[19] ?? 0),
            
            // KEADAAN AKHIR (cols 26-29)
            'final_light' => floatval($row[26] ?? 0),
            'final_moderate' => floatval($row[27] ?? 0),
            'final_severe' => floatval($row[28] ?? 0),
            'final_puso' => floatval($row[29] ?? 0),
            
            // Total & Waspada (cols 30-31)
            'total_attack_area' => floatval($row[30] ?? 0),
            'alert_area' => floatval($row[31] ?? 0),
            
            // Metadata
            'data_source' => 'jateng',
            'source_sheet' => 'TB2-2025-SEP',
            'source_row_number' => $rowNumber,
        ]);
        
        $this->stats['pest_attacks']++;
        return $pestAttack;
    }
    
    private function createPestControl($pestAttack, $row)
    {
        // PENGENDALIAN (cols 21-24)
        $chemicalArea = floatval($row[21] ?? 0);
        $biologicalArea = floatval($row[22] ?? 0);
        $eradicationArea = floatval($row[23] ?? 0);
        $otherArea = floatval($row[24] ?? 0);
        
        $totalControl = $chemicalArea + $biologicalArea + $eradicationArea + $otherArea;
        
        // Only create if there's control data
        if ($totalControl > 0) {
            PestControl::create([
                'pest_attack_id' => $pestAttack->id,
                'control_date' => $pestAttack->observation_date,
                'pesticide_chemical_area' => $chemicalArea,
                'pesticide_biological_area' => $biologicalArea,
                'eradication_area' => $eradicationArea,
                'other_method_area' => $otherArea,
                'data_source' => 'jateng',
            ]);
            
            $this->stats['pest_controls']++;
        }
    }
    
    private function printStats()
    {
        $this->command->info("\n=== Import Complete ===");
        $this->command->info("Planting Areas: {$this->stats['planting_areas']}");
        $this->command->info("Pest Attacks: {$this->stats['pest_attacks']}");
        $this->command->info("Pest Controls: {$this->stats['pest_controls']}");
        $this->command->info("Skipped Rows: {$this->stats['skipped']}");
        
        if (!empty($this->stats['errors'])) {
            $this->command->warn("\nErrors (" . count($this->stats['errors']) . "):");
            foreach (array_slice($this->stats['errors'], 0, 10) as $error) {
                $this->command->warn("  - $error");
            }
            if (count($this->stats['errors']) > 10) {
                $this->command->warn("  ... and " . (count($this->stats['errors']) - 10) . " more");
            }
        }
    }
}
