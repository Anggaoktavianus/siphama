<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Commodity;

class CommodityFromSqlSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Delete all existing commodities
        echo "Deleting existing commodities...\n";
        Commodity::query()->delete();
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        // Commodities from SQL file (jenis_tanamans table)
        // ID mapping: SQL id (31-98) will be mapped to new auto-increment IDs
        $commodities = [
            ['code' => '01', 'name' => 'PADI'],
            ['code' => '02', 'name' => 'JAGUNG'],
            ['code' => '03', 'name' => 'UBI KAYU'],
            ['code' => '04', 'name' => 'UBI JALAR'],
            ['code' => '05', 'name' => 'KACANG TANAH'],
            ['code' => '06', 'name' => 'KEDELE'],
            ['code' => '07', 'name' => 'KACANG HIJAU'],
            ['code' => '08', 'name' => 'SORGHUM'],
            ['code' => '09', 'name' => 'KUBIS'],
            ['code' => '10', 'name' => 'KENTANG'],
            ['code' => '11', 'name' => 'TOMAT'],
            ['code' => '12', 'name' => 'BAWANG MERAH'],
            ['code' => '13', 'name' => 'CABAI'],
            ['code' => '14', 'name' => 'BAWANG PUTIH'],
            ['code' => '15', 'name' => 'JERUK'],
            ['code' => '16', 'name' => 'MANGGA'],
            ['code' => '17', 'name' => 'PISANG'],
            ['code' => '18', 'name' => 'DURIAN'],
            ['code' => '19', 'name' => 'SALAK'],
            ['code' => '20', 'name' => 'RAMBUTAN'],
            ['code' => '21', 'name' => 'NENAS'],
            ['code' => '22', 'name' => 'SIRSAK'],
            ['code' => '23', 'name' => 'MARKISAH'],
            ['code' => '24', 'name' => 'BELIMBING'],
            ['code' => '25', 'name' => 'MANGGIS'],
            ['code' => '26', 'name' => 'SEMANGKA/MELON'],
            ['code' => '27', 'name' => 'GERBEDA'],
            ['code' => '28', 'name' => 'GLADIOL'],
            ['code' => '29', 'name' => 'SEDAP MALAM'],
            ['code' => '30', 'name' => 'MAWAR'],
            ['code' => '31', 'name' => 'KRISAN'],
            ['code' => '32', 'name' => 'JAHE'],
            ['code' => '33', 'name' => 'TEMULAWAK'],
            ['code' => '34', 'name' => 'KUNYIT'],
            ['code' => '35', 'name' => 'LENGKUAS'],
            ['code' => '36', 'name' => 'KENCUR'],
            ['code' => '37', 'name' => 'BAWANG DAUN'],
            ['code' => '38', 'name' => 'BUNCIS'],
            ['code' => '39', 'name' => 'TERONG'],
            ['code' => '40', 'name' => 'KAPRI'],
            ['code' => '41', 'name' => 'WORTEL'],
            ['code' => '42', 'name' => 'KACANG PANJANG'],
            ['code' => '43', 'name' => 'DUKU'],
            ['code' => '44', 'name' => 'NANGKA'],
            ['code' => '45', 'name' => 'SAWI'],
            ['code' => '46', 'name' => 'FETSAY'],
            ['code' => '47', 'name' => 'KELENGKENG'],
            ['code' => '48', 'name' => 'MELON'],
            ['code' => '49', 'name' => 'ALPUKAT'],
            ['code' => '50', 'name' => 'JAMBU AIR'],
            ['code' => '51', 'name' => 'PEPAYA'],
            ['code' => '52', 'name' => 'TIMUN'],
            ['code' => '53', 'name' => 'BAYAM'],
            ['code' => '54', 'name' => 'BROKOLI'],
            ['code' => '55', 'name' => 'PARE'],
            ['code' => '56', 'name' => 'GAMBAS'],
            ['code' => '57', 'name' => 'KACANG TUNGGAK'],
            ['code' => '58', 'name' => 'STOWBERI'],
            ['code' => '59', 'name' => 'BUNGA KOL'],
            ['code' => '60', 'name' => 'MELATI'],
            ['code' => '61', 'name' => 'KOL BUNGA'],
            ['code' => '62', 'name' => 'ANGGREK'],
            ['code' => '63', 'name' => 'KANGKUNG'],
            ['code' => '64', 'name' => 'PETAI'],
            ['code' => '65', 'name' => 'PETE'],
            ['code' => '66', 'name' => 'LETHER LEAF'],
            ['code' => '67', 'name' => 'CARCIA'],
            ['code' => '68', 'name' => 'JAMBU BIJI'],
        ];
        
        echo "Inserting " . count($commodities) . " commodities...\n";
        
        foreach ($commodities as $commodity) {
            Commodity::create([
                'code' => $commodity['code'],
                'name' => $commodity['name'],
                'is_active' => true,
            ]);
        }
        
        echo "✓ Successfully seeded " . count($commodities) . " commodities\n";
        
        // Store mapping for pest types seeder
        // SQL ID 31 (PADI) -> New ID 1
        // SQL ID 32 (JAGUNG) -> New ID 2
        // etc.
    }
}
