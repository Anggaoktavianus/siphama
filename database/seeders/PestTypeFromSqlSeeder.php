<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\{Commodity, PestType};

class PestTypeFromSqlSeeder extends Seeder
{
    public function run(): void
    {
        // Get commodity mapping: code -> id
        $commodities = Commodity::orderBy('code')->pluck('id', 'code')->toArray();
        
        // SQL ID (31-98) to Commodity Code (01-68) mapping
        $sqlIdToCode = [
            31 => '01', 32 => '02', 33 => '03', 34 => '04', 35 => '05', 36 => '06', 37 => '07',
            38 => '08', 39 => '09', 40 => '10', 41 => '11', 42 => '12', 43 => '13', 44 => '14',
            45 => '15', 46 => '16', 47 => '17', 48 => '18', 49 => '19', 50 => '20', 51 => '21',
            52 => '22', 53 => '23', 54 => '24', 55 => '25', 56 => '26', 57 => '27', 58 => '28',
            59 => '29', 60 => '30', 61 => '31', 62 => '32', 63 => '33', 64 => '34', 65 => '35',
            66 => '36', 67 => '37', 68 => '38', 69 => '39', 70 => '40', 71 => '41', 72 => '42',
            73 => '43', 74 => '44', 75 => '45', 76 => '46', 77 => '47', 78 => '48', 79 => '49',
            80 => '50', 81 => '51', 82 => '52', 83 => '53', 84 => '54', 85 => '55', 86 => '56',
            87 => '57', 88 => '58', 89 => '59', 90 => '60', 91 => '61', 92 => '62', 93 => '63',
            94 => '64', 95 => '65', 96 => '66', 97 => '67', 98 => '68',
        ];
        
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        echo "Deleting existing pest types...\n";
        PestType::query()->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        echo "Parsing SQL file...\n";
        $sql = file_get_contents(base_path('swskyhki_siphama (2).sql'));
        preg_match_all('/\((\d+), (\d+), (\d+), \'([^\']+)\'/', $sql, $matches, PREG_SET_ORDER);
        
        echo "Inserting " . count($matches) . " pest types...\n";
        
        $pestTypes = [];
        foreach ($matches as $match) {
            $sqlCommodityId = (int)$match[2];
            $commodityCode = $sqlIdToCode[$sqlCommodityId] ?? null;
            $commodityId = $commodityCode ? ($commodities[$commodityCode] ?? null) : null;
            
            $code = str_pad($match[3], 4, '0', STR_PAD_LEFT);
            $name = $match[4];
            $category = $this->detectCategory($name);
            
            $pestTypes[] = [
                'code' => $code,
                'name' => $name,
                'category' => $category,
                'commodity_id' => $commodityId,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            // Batch insert every 100 records
            if (count($pestTypes) >= 100) {
                DB::table('pest_types')->insert($pestTypes);
                $pestTypes = [];
            }
        }
        
        // Insert remaining
        if (!empty($pestTypes)) {
            DB::table('pest_types')->insert($pestTypes);
        }
        
        echo "✓ Successfully seeded " . count($matches) . " pest types\n";
    }
    
    private function detectCategory(string $name): string
    {
        $name = strtolower($name);
        
        $penyakit_keywords = [
            'busuk', 'hawar', 'blast', 'karat', 'virus', 'bakteri', 'layu', 'bercak',
            'tungro', 'kerdil', 'nematoda', 'fusarium', 'antraknosa', 'embun', 'kudis',
            'kanker', 'bakanae', 'sapu', 'jamur', 'cendawan', 'phytophtora', 'pseudomonas',
            'xanthomonas', 'cercospora', 'alternaria', 'pythium', 'rhizoctonia', 'sclerotium',
            'verticillium', 'mosaic', 'mosaik', 'cvpd', 'tristeza', 'banjir', 'kekeringan',
            'rebah', 'gugur', 'tumor', 'kembang', 'mati', 'totol', 'gosong', 'lapar',
            'kresek', 'blorok', 'akar gada', 'semai', 'mranggas', 'rispoh'
        ];
        
        foreach ($penyakit_keywords as $keyword) {
            if (strpos($name, $keyword) !== false) {
                return 'penyakit';
            }
        }
        
        return 'hama';
    }
}
