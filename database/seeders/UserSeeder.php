<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $superadmin = Role::where('name', 'superadmin')->first();
        $adminProvinsi = Role::where('name', 'admin_provinsi')->first();
        $adminKarisidenan = Role::where('name', 'admin_karisidenan')->first();
        $adminKabkota = Role::where('name', 'admin_kabkota')->first();
        $adminKecamatan = Role::where('name', 'admin_kecamatan')->first();
        $penyuluh = Role::where('name', 'penyuluh')->first();

        // Get sample locations
        $provinsiJateng = DB::table('provinces')->where('id', '33')->first();
        $semarang = DB::table('regencies')->where('id', '3374')->first(); // Kota Semarang
        $banyumas = DB::table('regencies')->where('id', '3302')->first(); // Kab Banyumas
        $districtSemarang = DB::table('districts')->where('regency_id', '3374')->first();
        $districtBanyumas = DB::table('districts')->where('regency_id', '3302')->first();

        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@siphama.go.id',
                'password' => Hash::make('password'),
                'role_id' => $superadmin?->id,
                'province_id' => null,
                'regency_id' => null,
                'district_id' => null,
                'karisidenan' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Admin Provinsi Jawa Tengah',
                'email' => 'admin.provinsi@siphama.go.id',
                'password' => Hash::make('password'),
                'role_id' => $adminProvinsi?->id,
                'province_id' => '33',
                'regency_id' => null,
                'district_id' => null,
                'karisidenan' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Admin Lab Karisidenan Semarang',
                'email' => 'admin.karisidenan.semarang@siphama.go.id',
                'password' => Hash::make('password'),
                'role_id' => $adminKarisidenan?->id,
                'province_id' => '33',
                'regency_id' => null,
                'district_id' => null,
                'karisidenan' => 'Semarang',
                'is_active' => true,
            ],
            [
                'name' => 'Admin Lab Karisidenan Banyumas',
                'email' => 'admin.karisidenan.banyumas@siphama.go.id',
                'password' => Hash::make('password'),
                'role_id' => $adminKarisidenan?->id,
                'province_id' => '33',
                'regency_id' => null,
                'district_id' => null,
                'karisidenan' => 'Banyumas',
                'is_active' => true,
            ],
            [
                'name' => 'Admin Kota Semarang',
                'email' => 'admin.semarang@siphama.go.id',
                'password' => Hash::make('password'),
                'role_id' => $adminKabkota?->id,
                'province_id' => '33',
                'regency_id' => '3374',
                'district_id' => null,
                'karisidenan' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Admin Kabupaten Banyumas',
                'email' => 'admin.banyumas@siphama.go.id',
                'password' => Hash::make('password'),
                'role_id' => $adminKabkota?->id,
                'province_id' => '33',
                'regency_id' => '3302',
                'district_id' => null,
                'karisidenan' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Admin Kecamatan Semarang Tengah',
                'email' => 'admin.kec.smgtengah@siphama.go.id',
                'password' => Hash::make('password'),
                'role_id' => $adminKecamatan?->id,
                'province_id' => '33',
                'regency_id' => '3374',
                'district_id' => $districtSemarang?->id,
                'karisidenan' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Admin Kecamatan Purwokerto',
                'email' => 'admin.kec.purwokerto@siphama.go.id',
                'password' => Hash::make('password'),
                'role_id' => $adminKecamatan?->id,
                'province_id' => '33',
                'regency_id' => '3302',
                'district_id' => $districtBanyumas?->id,
                'karisidenan' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Penyuluh Semarang 1',
                'email' => 'penyuluh.smg1@siphama.go.id',
                'password' => Hash::make('password'),
                'role_id' => $penyuluh?->id,
                'province_id' => '33',
                'regency_id' => '3374',
                'district_id' => $districtSemarang?->id,
                'karisidenan' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Penyuluh Banyumas 1',
                'email' => 'penyuluh.bms1@siphama.go.id',
                'password' => Hash::make('password'),
                'role_id' => $penyuluh?->id,
                'province_id' => '33',
                'regency_id' => '3302',
                'district_id' => $districtBanyumas?->id,
                'karisidenan' => null,
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                array_merge($user, [
                    'email_verified_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        $this->command->info('✅ ' . count($users) . ' users seeded successfully!');
        $this->command->info('');
        $this->command->info('Login credentials (all passwords: password):');
        $this->command->info('  - superadmin@siphama.go.id (Superadmin)');
        $this->command->info('  - admin.provinsi@siphama.go.id (Admin Provinsi)');
        $this->command->info('  - admin.karisidenan.semarang@siphama.go.id (Admin Karisidenan Semarang)');
        $this->command->info('  - admin.semarang@siphama.go.id (Admin Kota Semarang)');
        $this->command->info('  - admin.kec.smgtengah@siphama.go.id (Admin Kecamatan)');
        $this->command->info('  - penyuluh.smg1@siphama.go.id (Penyuluh)');
    }
}
