<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Variety;
use App\Models\Commodity;

class FixVarietiesSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Fixing Variety Commodity IDs...');

        // Map Codes to Commodities
        $codes = [
            '01' => 'Padi',
            '02' => 'Jagung',
            '03' => 'Kedelai',
            '04' => 'Kacang Tanah',
            '05' => 'Kacang Hijau',
            '06' => 'Ubi Kayu',
            '07' => 'Ubi Jalar',
            '10' => 'Kentang',
            '12' => 'Bawang Merah',
            '13' => 'Cabai',
        ];

        $commodities = Commodity::whereIn('code', array_keys($codes))->get()->keyBy('code');
        
        // Helper to get ID safely
        $getId = fn($code) => $commodities[$code]->id ?? null;

        // Old ID Mapping (Fallback based on analysis)
        $oldIdMap = [
            31 => $getId('01'),
            309 => $getId('01'),
            32 => $getId('02'),
            310 => $getId('02'),
            36 => $getId('03'),
            311 => $getId('03'),
            35 => $getId('04'),
            312 => $getId('04'),
            37 => $getId('05'),
            313 => $getId('05'),
            34 => $getId('06'), // Assumed Ubi Kayu based on context
            314 => $getId('06'),
            33 => $getId('07'), // Assumed Ubi Jalar (UJ 5)
            315 => $getId('07'), 
        ];

        // Keyword Mapping (Priority)
        $keywordMap = [
            'IR 64' => $getId('01'),
            'Ciherang' => $getId('01'),
            'Inpari' => $getId('01'),
            'Mekongga' => $getId('01'),
            'Sintanur' => $getId('01'),
            'Situ Bagendit' => $getId('01'),
            'Cakrabuana' => $getId('01'),
            'Anting' => $getId('01'),
            'Barito' => $getId('01'),
            'Brunei' => $getId('01'),

            'Bisi' => $getId('02'),
            'NK' => $getId('02'),
            'Pionir' => $getId('02'),
            'Pioner' => $getId('02'),
            'Hibrida' => $getId('02'),
            'Pertiw' => $getId('02'),
            'P 21' => $getId('02'),
            'Anoman' => $getId('01'), // Correcting Anoman to Padi

            'Grobogan' => $getId('03'),
            'Anjasmoro' => $getId('03'),
            'Willis' => $getId('03'),
            'Argomulyo' => $getId('03'),
            'Burangrang' => $getId('03'),
            'Demas' => $getId('03'),
            'Devon' => $getId('03'),

            'Kelinci' => $getId('04'),
            'Gajah' => $getId('04'),
            'Jerapah' => $getId('04'),
            'Bison' => $getId('04'),
            'Domba' => $getId('04'),
            'Tuban' => $getId('04'),
            'Hypoma' => $getId('04'),

            'Vima' => $getId('05'),
            'Murai' => $getId('05'),
            'Perkutut' => $getId('05'),
            'Sriti' => $getId('05'),
            'Wallet' => $getId('05'),
            'Gelatik' => $getId('05'),

            'Adira' => $getId('06'),
            'Malang' => $getId('06'),
            'Lanting' => $getId('06'),
            'Kasesart' => $getId('06'),
            'Mentega' => $getId('06'),

            'UJ' => $getId('07'),
            'Ubi Jalar' => $getId('07'),
            'Cilembu' => $getId('07'),
            
            'Granola' => $getId('10'),
            'Atlantik' => $getId('10'),
            'Cipanas' => $getId('10'),

            'Keriting' => $getId('13'),
            'Rawit' => $getId('13'),
            'Besar' => $getId('13'),
            'Cabai' => $getId('13'),
            
            'Bawang' => $getId('12'),
        ];

        // Process Updates
        $count = 0;
        foreach(Variety::all() as $v) {
            $newId = null;
            
            // Check keywords first
            foreach($keywordMap as $key => $id) {
                if ($id && stripos($v->name, $key) !== false) {
                    $newId = $id;
                    break;
                }
            }
            
            // Fallback to old ID map
            if (!$newId && isset($oldIdMap[$v->commodity_id])) {
                $newId = $oldIdMap[$v->commodity_id];
            }
            
            // "Lokal" handling - use old ID map preference
            if (stripos($v->name, 'Lokal') !== false && isset($oldIdMap[$v->commodity_id])) {
                 $newId = $oldIdMap[$v->commodity_id];
            }
            
            if ($newId && $newId != $v->commodity_id) {
                $v->commodity_id = $newId;
                $v->save();
                $count++;
            }
        }
        
        $this->command->info("Updated $count varieties.");
    }
}
