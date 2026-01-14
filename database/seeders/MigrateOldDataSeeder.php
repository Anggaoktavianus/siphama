<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MigrateOldDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "Starting migration of old data...\n\n";
        
        // 1. Migrate jenis_tanamans to commodities
        $this->migrateCommodities();
        
        // 2. Migrate jenis_opts to pest_types
        $this->migratePestTypes();
        
        echo "\n✅ Migration completed successfully!\n";
    }
    
    /**
     * Migrate jenis_tanamans to commodities table
     */
    private function migrateCommodities()
    {
        echo "📦 Migrating jenis_tanamans to commodities...\n";
        
        $tanamans = DB::table('jenis_tanamans')->get();
        
        foreach ($tanamans as $tanaman) {
            // Determine category based on ID range
            $category = $this->determineCommodityCategory($tanaman->id);
            
            DB::table('commodities')->updateOrInsert(
                ['id' => $tanaman->id],
                [
                    'code' => str_pad($tanaman->id, 3, '0', STR_PAD_LEFT),
                    'name' => $tanaman->name,
                    'category' => $category,
                    'is_active' => true,
                    'created_at' => $tanaman->created_at ?? now(),
                    'updated_at' => $tanaman->updated_at ?? now(),
                ]
            );
        }
        
        echo "   ✓ Migrated {$tanamans->count()} commodities\n";
    }
    
    /**
     * Determine commodity category based on ID
     */
    private function determineCommodityCategory($id)
    {
        // Tanaman Pangan: 31-38
        if ($id >= 31 && $id <= 38) {
            return 'tanaman_pangan';
        }
        
        // Hortikultura Sayuran: 39-44, 67-76, 82-91, 93
        if (in_array($id, [39, 40, 41, 42, 43, 44, 67, 68, 69, 70, 71, 72, 75, 76, 82, 83, 84, 85, 86, 89, 91, 93])) {
            return 'hortikultura';
        }
        
        // Hortikultura Buah: 45-56, 73, 74, 77-81, 88, 98
        if (in_array($id, [45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 73, 74, 77, 78, 79, 80, 81, 88, 98])) {
            return 'hortikultura';
        }
        
        // Hortikultura Bunga: 57-61, 90, 92, 96, 97
        if (in_array($id, [57, 58, 59, 60, 61, 90, 92, 96, 97])) {
            return 'hortikultura';
        }
        
        // Hortikultura Biofarmaka: 62-66
        if ($id >= 62 && $id <= 66) {
            return 'hortikultura';
        }
        
        // Lainnya: 87, 94, 95
        if (in_array($id, [87, 94, 95])) {
            return 'hortikultura';
        }
        
        return 'hortikultura'; // Default
    }
    
    /**
     * Migrate jenis_opts to pest_types table
     */
    private function migratePestTypes()
    {
        echo "🐛 Migrating jenis_opts to pest_types...\n";
        
        $opts = DB::table('jenis_opts')->get();
        
        foreach ($opts as $opt) {
            // Determine category based on kode
            $category = $this->determinePestCategory($opt->kode, $opt->name);
            
            DB::table('pest_types')->updateOrInsert(
                ['id' => $opt->id],
                [
                    'code' => str_pad($opt->kode, 4, '0', STR_PAD_LEFT),
                    'name' => $opt->name,
                    'full_name' => $opt->name,
                    'category' => $category,
                    'is_active' => true,
                    'created_at' => $opt->created_at ?? now(),
                    'updated_at' => $opt->updated_at ?? now(),
                ]
            );
        }
        
        echo "   ✓ Migrated {$opts->count()} pest types\n";
    }
    
    /**
     * Determine pest category based on kode and name
     */
    private function determinePestCategory($kode, $name)
    {
        $nameLower = strtolower($name);
        
        // Keywords for penyakit (disease)
        $diseaseKeywords = [
            'blast', 'hawar', 'bercak', 'bakteri', 'tungro', 'kerdil', 
            'virus', 'busuk', 'layu', 'karat', 'bulai', 'gosong', 
            'kudis', 'nematoda', 'antraknosa', 'fusarium', 'embun',
            'jamur', 'cendawan', 'mozaic', 'mosaik', 'bls', 'brs',
            'cvpd', 'tristeza', 'kanker', 'diplodia', 'cercospora',
            'phytophtora', 'pseudomonas', 'xanthomonas', 'helminthosproium',
            'sarocladium', 'pyricularia', 'altenaria', 'oidium',
            'pheronospora', 'verticillium', 'sapu', 'rebah'
        ];
        
        // Check if name contains disease keywords
        foreach ($diseaseKeywords as $keyword) {
            if (strpos($nameLower, $keyword) !== false) {
                return 'penyakit';
            }
        }
        
        // Keywords for gulma (weed)
        $weedKeywords = ['gulma', 'rumput'];
        foreach ($weedKeywords as $keyword) {
            if (strpos($nameLower, $keyword) !== false) {
                return 'gulma';
            }
        }
        
        // Default to hama (pest)
        return 'hama';
    }
}
