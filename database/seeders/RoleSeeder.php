<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'superadmin',
                'display_name' => 'Super Administrator',
                'description' => 'Full access ke seluruh sistem',
                'permissions' => json_encode([
                    'users' => ['create', 'read', 'update', 'delete'],
                    'roles' => ['create', 'read', 'update', 'delete'],
                    'master_data' => ['create', 'read', 'update', 'delete'],
                    'pest_attacks' => ['create', 'read', 'update', 'delete'],
                    'pest_controls' => ['create', 'read', 'update', 'delete'],
                    'reports' => ['create', 'read', 'update', 'delete', 'export'],
                    'settings' => ['read', 'update'],
                    'scope' => 'national'
                ]),
                'is_active' => true,
            ],
            [
                'name' => 'admin_provinsi',
                'display_name' => 'Admin Provinsi',
                'description' => 'Administrator tingkat provinsi',
                'permissions' => json_encode([
                    'users' => ['create', 'read', 'update', 'delete'], // Manage users di provinsinya
                    'pest_attacks' => ['create', 'read', 'update', 'delete'],
                    'pest_controls' => ['create', 'read', 'update', 'delete'],
                    'reports' => ['create', 'read', 'update', 'approve', 'export'],
                    'master_data' => ['read'],
                    'scope' => 'province'
                ]),
                'is_active' => true,
            ],
            [
                'name' => 'admin_karisidenan',
                'display_name' => 'Admin Lab Karisidenan',
                'description' => 'Administrator tingkat karisidenan (wilayah eks-karesidenan)',
                'permissions' => json_encode([
                    'pest_attacks' => ['create', 'read', 'update', 'delete'],
                    'pest_controls' => ['create', 'read', 'update', 'delete'],
                    'reports' => ['create', 'read', 'export'],
                    'master_data' => ['read'],
                    'analysis' => ['read', 'create'], // Analisis pola serangan
                    'recommendations' => ['create', 'read'], // Rekomendasi pengendalian
                    'scope' => 'karisidenan'
                ]),
                'is_active' => true,
            ],
            [
                'name' => 'admin_kabkota',
                'display_name' => 'Admin Kabupaten/Kota',
                'description' => 'Administrator tingkat kabupaten/kota',
                'permissions' => json_encode([
                    'users' => ['create', 'read', 'update'], // Manage users di kabupatennya
                    'pest_attacks' => ['create', 'read', 'update', 'delete'],
                    'pest_controls' => ['create', 'read', 'update', 'delete'],
                    'reports' => ['create', 'read', 'submit', 'export'],
                    'master_data' => ['read'],
                    'scope' => 'regency'
                ]),
                'is_active' => true,
            ],
            [
                'name' => 'admin_kecamatan',
                'display_name' => 'Admin Kecamatan',
                'description' => 'Administrator tingkat kecamatan',
                'permissions' => json_encode([
                    'users' => ['create', 'read', 'update'], // Manage penyuluh di kecamatannya
                    'pest_attacks' => ['create', 'read', 'update', 'verify'],
                    'pest_controls' => ['create', 'read', 'update'],
                    'reports' => ['create', 'read', 'export'],
                    'master_data' => ['read'],
                    'scope' => 'district'
                ]),
                'is_active' => true,
            ],
            [
                'name' => 'penyuluh',
                'display_name' => 'Penyuluh Pertanian',
                'description' => 'Petugas lapangan untuk input data serangan OPT',
                'permissions' => json_encode([
                    'pest_attacks' => ['create', 'read', 'update'], // Hanya data sendiri yang pending
                    'pest_controls' => ['create', 'read'],
                    'reports' => ['read'],
                    'master_data' => ['read'],
                    'documents' => ['upload'], // Upload foto
                    'scope' => 'village'
                ]),
                'is_active' => true,
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['name' => $role['name']],
                array_merge($role, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        $this->command->info('✅ 6 roles seeded successfully!');
    }
}
