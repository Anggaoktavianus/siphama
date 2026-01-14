<?php

namespace App\Services;

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;
use App\Models\Commodity;
use App\Models\PestType;
use App\Models\ObservationPeriod;
use App\Models\PlantingArea;
use App\Models\PestAttack;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ExcelImportService
{
    protected $command;
    protected $errors = [];
    protected $stats = [
        'processed' => 0,
        'success' => 0,
        'failed' => 0
    ];

    public function import($filePath, $sheetName = 'all', $command = null)
    {
        $this->command = $command;
        $this->resetStats();

        // Load the file specifically to get sheet names first if needed, 
        // or just use the reader to process.
        
        // Strategy: We will use a custom Import class that implements WithMultipleSheets
        // But since we need dynamic logic, we might just load everything into a collection first or use the ToCollection concern.
        
        $import = new class($this) implements \Maatwebsite\Excel\Concerns\ToCollection, \Maatwebsite\Excel\Concerns\WithChunkReading, \Maatwebsite\Excel\Concerns\WithStartRow 
        {
            protected $service;
            protected $targetSheet;

            public function __construct($service, $targetSheet = 'all') {
                $this->service = $service;
                $this->targetSheet = $targetSheet;
            }

            public function collection(\Illuminate\Support\Collection $rows) {
                DB::transaction(function() use ($rows) {
                    foreach ($rows as $row) {
                        $this->service->processRow($row);
                    }
                });
            }
            
            public function chunkSize(): int
            {
                return 500;
            }

            public function startRow(): int { return 13; }
        };


        if ($sheetName !== 'all') {
             // For now, simple import of first sheet
             Excel::import($import, $filePath);
        } else {
             // Try to import all/first sheet using simple import
             Excel::import($import, $filePath);
        }

        return $this->stats;
    }

    public function log($message)
    {
        if ($this->command) {
            $this->command->info($message);
        }
    }



    public function processRow($row, $sheetName = null)
    {
        $this->stats['processed']++;
        
        // Basic validation
        $kabupatenName = isset($row[1]) ? trim($row[1]) : null;
        if (!$kabupatenName) return;

        try {
            // 1. Resolve Regency
            // Normalize: "BANYUMAS" -> Match "KABUPATEN BANYUMAS" or "KOTA SEMARANG"
            // Simple approach: Try exact, then try prefixing KABUPATEN/KOTA.
            $regency = Regency::where('name', $kabupatenName)
                ->orWhere('name', 'LIKE', "%$kabupatenName%")
                ->first();
            
            // ... (Regency manual mapping logic if needed, skipping for brevity in replacement if block extraction works)
            // But I am replacing the whole block range 41-149.
            // Wait, I need to include Regency lookup logic explicitly or I lose it.
            
            if (!$regency) {
                 // Try manual mapping logic...
                 // (Re-inserting manual mapping logic for safety)
                $normalized = str_replace('KAB. ', '', $kabupatenName);
                $manualMapping = [ 'KM MAGELANG' => 'KOTA MAGELANG', 'KOTA MGL' => 'KOTA MAGELANG', 'KOTA MAGELANG' => 'KOTA MAGELANG', 'KOTA PEKALONGAN' => 'KOTA PEKALONGAN', 'KOTA PKL' => 'KOTA PEKALONGAN', 'KOTA SMG' => 'KOTA SEMARANG', 'KOTA SLT' => 'KOTA SALATIGA', 'KOTA SKA' => 'KOTA SURAKARTA', 'KOTA TGL' => 'KOTA TEGAL' ];
                $upperName = strtoupper($kabupatenName);
                if (isset($manualMapping[$upperName])) {
                    $regency = Regency::where('name', $manualMapping[$upperName])->first();
                } else {
                    $regency = Regency::where('name', 'LIKE', "%$normalized%")->first();
                }
            }
            
            if (!$regency) {
                // Log warning and skip instead of throw to continue processing other rows
                 Log::warning("Regency not found for row: " . json_encode($row));
                 return;
            }

            // 2. Resolve Commodity & Variety
            $commodityName = isset($row[3]) ? trim($row[3]) : 'Unknown';
            $varietyName = isset($row[4]) ? trim($row[4]) : null;
            $varietyText = null;
            $variety = null;

            // Fix Commodity Collision using simple logic: Find by Name first.
            $commodity = Commodity::where('name', $commodityName)->first();
            if (!$commodity) {
                 $cCode = substr(Str::slug($commodityName), 0, 10);
                 if (Commodity::where('code', $cCode)->exists()) {
                     $cCode = substr($cCode, 0, 6) . rand(1000,9999);
                 }
                 $commodity = Commodity::create([
                     'name' => $commodityName, 
                     'code' => $cCode, 
                     'category' => 'tanaman_pangan'
                 ]);
            }

            if ($varietyName) {
                // If variety name contains comma or is very long, treat as text
                if (str_contains($varietyName, ',') || strlen($varietyName) > 50) {
                    $varietyText = $varietyName;
                } else {
                    $variety = $commodity->varieties()->where('name', $varietyName)->first();
                    if (!$variety) {
                        $code = substr(Str::slug($commodityName . '-' . $varietyName), 0, 20);
                        // Try to find if code exists to avoid collision
                        if ($commodity->varieties()->where('code', $code)->exists()) {
                            $code = substr($code, 0, 15) . '-' . rand(1000,9999);
                        }
                        $variety = $commodity->varieties()->create([
                            'name' => $varietyName,
                            'code' => $code
                        ]);
                    }
                    $varietyText = $varietyName; // Still save text for consistency
                }
            }
            
            // 3. Resolve Pest Type
            $pestName = isset($row[8]) ? trim($row[8]) : 'Unknown';
            $pestCode = isset($row[7]) ? trim($row[7]) : null;
            $pestType = null;
            if ($pestCode) {
                 $pestType = PestType::where('code', substr($pestCode, 0, 20))->first();
            }
            
            if (!$pestType) {
                $pestType = PestType::firstOrCreate(
                    ['name' => $pestName],
                    [
                        'code' => $pestCode ? substr($pestCode, 0, 20) : substr(Str::slug($pestName), 0, 20),
                        'category' => 'hama',
                        'description' => 'Imported from Excel'
                    ]
                );
            }

            // 4. Create Planting Area
            // Find or create Observation Period (Sept 2025 as default for sample)
            $period = ObservationPeriod::firstOrCreate(
                ['name' => 'Periode September 2025'],
                [
                    'code' => 'SEP2025',
                    'start_date' => '2025-09-01',
                    'end_date' => '2025-09-30',
                    'year' => 2025,
                    'period_number' => 9,
                    'is_active' => true,
                    'status' => 'active'
                ]
            );
            $periodId = $period->id; 

            // Log before create
            // Log::info("Creating Planting Area for regency {$regency->id} commodity {$commodity->id}");

            $plantingArea = PlantingArea::create([
                'observation_period_id' => $periodId,
                'regency_id' => $regency->id,
                'commodity_id' => $commodity->id,
                'variety_id' => $variety ? $variety->id : null,
                'variety_text' => $varietyText ?? $varietyName, // Ensure we save text
                'total_area' => (float) ($row[5] ?? 0),
                'planting_age_text' => $row[6] ?? null,
                'data_source' => 'jateng',
                'source_sheet' => $sheetName,
                'notes' => 'Imported via Excel'
            ]);

            // 5. Create Pest Attack
            $pestAttack = PestAttack::create([
                'planting_area_id' => $plantingArea->id,
                'pest_type_id' => $pestType->id,
                'observation_period_id' => $periodId,
                'observation_date' => '2025-09-16', // Fixed to TB 2 Sep 2025 start date
                
                // Sisa Serangan (Remaining)
                'remaining_light' => (float) ($row[9] ?? 0),
                'remaining_moderate' => (float) ($row[10] ?? 0),
                'remaining_severe' => (float) ($row[11] ?? 0),
                'remaining_puso' => (float) ($row[12] ?? 0),
                
                // Tambah Serangan (New)
                'new_light' => (float) ($row[16] ?? 0),
                'new_moderate' => (float) ($row[17] ?? 0),
                'new_severe' => (float) ($row[18] ?? 0),
                'new_puso' => (float) ($row[19] ?? 0),
                
                // Controlled
                // Index 21 (Pestisida), 23 (Eradi), 24 (Cara)
                 'controlled_area' => (float) ($row[21] ?? 0) + (float) ($row[23] ?? 0) + (float) ($row[24] ?? 0),
                
                'harvested_area' => (float) ($row[15] ?? 0),
                'alert_area' => (float) ($row[31] ?? 0),
                
                'severity_level' => 'ringan', // Simplified defaults or calc logic needed
                'data_source' => 'jateng',
                'source_sheet' => $sheetName
            ]);

            // 6. Create Pest Control (If Data Exists)
            $chem = (float)($row[21] ?? 0);
            $bio  = (float)($row[22] ?? 0); // Assuming 22 is Hayati/Biological
            $erad = (float)($row[23] ?? 0);
            $other= (float)($row[24] ?? 0);
            
            if ($chem > 0 || $bio > 0 || $erad > 0 || $other > 0) {
                 \App\Models\PestControl::create([
                     'pest_attack_id' => $pestAttack->id,
                     'control_date' => '2025-09-16',
                     'pesticide_chemical_area' => $chem,
                     'pesticide_biological_area' => $bio,
                     'eradication_area' => $erad,
                     'other_method_area' => $other,
                     'data_source' => 'jateng',
                     'notes' => 'Imported via Excel'
                 ]);
            }
            
            $this->stats['success']++;
        } catch (\Exception $e) {
            $this->stats['failed']++;
            $msg = "Sheet: $sheetName Row: " . ($row[0] ?? '?') . " - Error: " . $e->getMessage();
            $this->errors[] = $msg;
            Log::error($msg);
        }
    }

    public function getErrors()
    {
        return $this->errors;
    }

    private function resetStats()
    {
        $this->stats = ['processed' => 0, 'success' => 0, 'failed' => 0];
        $this->errors = [];
    }
}
