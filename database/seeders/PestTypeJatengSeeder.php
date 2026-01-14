<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PestType;
use Illuminate\Support\Facades\DB;

class PestTypeJatengSeeder extends Seeder
{
    /**
     * Seed pest types from Jateng CSV data
     */
    public function run(): void
    {
        $pestTypes = [
            // PADI (01xx)
            ['code' => '0101', 'name' => 'PBP (Penggerek Batang Padi)', 'category' => 'hama'],
            ['code' => '0102', 'name' => 'WBC (Wereng Batang Coklat)', 'category' => 'hama'],
            ['code' => '0104', 'name' => 'Tikus', 'category' => 'hama'],
            ['code' => '0106', 'name' => 'Hama Putih Palsu', 'category' => 'hama'],
            ['code' => '0107', 'name' => 'Walang Sangit', 'category' => 'hama'],
            ['code' => '0108', 'name' => 'Kepinding Tanah', 'category' => 'hama'],
            ['code' => '0110', 'name' => 'Burung', 'category' => 'hama'],
            ['code' => '0111', 'name' => 'Blas', 'category' => 'penyakit'],
            ['code' => '0112', 'name' => 'Hawar Pelepah', 'category' => 'penyakit'],
            ['code' => '0113', 'name' => 'Bercak Daun Cokelat (Bipolaris)', 'category' => 'penyakit'],
            ['code' => '0114', 'name' => 'BLB (Hawar Daun Bakteri)', 'category' => 'penyakit'],
            ['code' => '0115', 'name' => 'Tungro', 'category' => 'penyakit'],
            ['code' => '0120', 'name' => 'Cercospora', 'category' => 'penyakit'],
            ['code' => '0121', 'name' => 'Lalat Daun', 'category' => 'hama'],
            ['code' => '0124', 'name' => 'Penyakit BRS', 'category' => 'penyakit'],
            ['code' => '0125', 'name' => 'Belalang', 'category' => 'hama'],
            ['code' => '0128', 'name' => 'Siput Murbei', 'category' => 'hama'],
            ['code' => '0133', 'name' => 'Kembang Api', 'category' => 'penyakit'],
            ['code' => '0136', 'name' => 'Fisiologi', 'category' => 'penyakit'],

            // JAGUNG (02xx)
            ['code' => '0201', 'name' => 'Lalat Bibit', 'category' => 'hama'],
            ['code' => '0202', 'name' => 'Penggerek Batang', 'category' => 'hama'],
            ['code' => '0204', 'name' => 'Tikus', 'category' => 'hama'],
            ['code' => '0205', 'name' => 'Karat Daun', 'category' => 'penyakit'],
            ['code' => '0206', 'name' => 'Bulai', 'category' => 'penyakit'],
            ['code' => '0208', 'name' => 'Hawar Pelepah', 'category' => 'penyakit'],
            ['code' => '0215', 'name' => 'Hawar Daun', 'category' => 'penyakit'],
            ['code' => '0216', 'name' => 'Wereng Jagung', 'category' => 'hama'],
            ['code' => '0217', 'name' => 'Belalang', 'category' => 'hama'],
            ['code' => '0218', 'name' => 'Ulat Grayak Litura', 'category' => 'hama'],
            ['code' => '0220', 'name' => 'UGF (Ulat Grayak Frugiperda)', 'category' => 'hama'],
            ['code' => '0223', 'name' => 'Bercak Daun', 'category' => 'penyakit'],

            // UBI KAYU (03xx)
            ['code' => '0301', 'name' => 'Tungau Merah', 'category' => 'hama'],
            ['code' => '0312', 'name' => 'Uret', 'category' => 'hama'],

            // UBI JALAR (04xx)
            ['code' => '0407', 'name' => 'Bercak Daun Coklat (Cercospora)', 'category' => 'penyakit'],
            ['code' => '0437', 'name' => 'Busuk Batang', 'category' => 'penyakit'],

            // KEDELAI (06xx)
            ['code' => '0604', 'name' => 'Tikus', 'category' => 'hama'],
            ['code' => '0608', 'name' => 'Ulat Grayak Litura', 'category' => 'hama'],
            ['code' => '0611', 'name' => 'Kutu Daun', 'category' => 'hama'],
            ['code' => '0616', 'name' => 'Penggulung Daun', 'category' => 'hama'],
            ['code' => '0628', 'name' => 'Busuk Pangkal Batang (Sclerotium)', 'category' => 'penyakit'],
            ['code' => '0634', 'name' => 'Belalang', 'category' => 'hama'],

            // KACANG HIJAU (07xx)
            ['code' => '0701', 'name' => 'Penggerek Polong', 'category' => 'hama'],
            ['code' => '0703', 'name' => 'Bercak Daun (Cercospora)', 'category' => 'penyakit'],
            ['code' => '0704', 'name' => 'Tikus', 'category' => 'hama'],
            ['code' => '0705', 'name' => 'Virus Mozaik', 'category' => 'penyakit'],
            ['code' => '0707', 'name' => 'Bercak Sclerotium', 'category' => 'penyakit'],
            ['code' => '0715', 'name' => 'Penggulung Daun', 'category' => 'hama'],
            ['code' => '0720', 'name' => 'Ulat Grayak Litura', 'category' => 'hama'],
            ['code' => '0737', 'name' => 'Kumbang Perusak Bunga (Aphion sp.)', 'category' => 'hama'],
        ];

        $count = 0;
        foreach ($pestTypes as $pestType) {
            PestType::updateOrCreate(
                ['code' => $pestType['code']],
                array_merge($pestType, ['is_active' => true])
            );
            $count++;
        }

        $this->command->info('✓ Seeded/Updated ' . $count . ' pest types from Jateng data');
    }
}
