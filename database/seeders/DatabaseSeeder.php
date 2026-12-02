<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tenantId = 1;

        // 1. Cek kolom tabel 'school' sebelum insert agar tidak error
        $schoolTable = Schema::hasTable('school') ? 'school' : (Schema::hasTable('schools') ? 'schools' : null);

        if ($schoolTable) {
            $nameCol = Schema::hasColumn($schoolTable, 'name') ? 'name'
                     : (Schema::hasColumn($schoolTable, 'nama_sekolah') ? 'nama_sekolah' : null);

            if ($nameCol) {
                $existing = DB::table($schoolTable)->where($nameCol, 'SMA Negeri 1 Banyuwangi')->first();
                $tenantId = $existing ? $existing->id : DB::table($schoolTable)->insertGetId([
                    $nameCol     => 'SMA Negeri 1 Banyuwangi',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                // Jika tabel 'school' masih kosong tanpa kolom nama, buat 1 baris dasar
                $existing = DB::table($schoolTable)->first();
                $tenantId = $existing ? $existing->id : DB::table($schoolTable)->insertGetId([
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 2. Akun Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@lms.test'],
            [
                'name'      => 'Super Admin',
                'password'  => Hash::make('password123'),
                'role'      => 'super_admin',
                'tenant_id' => null,
                'is_active' => true,
            ]
        );

        // 3. Akun Admin Sekolah
        User::updateOrCreate(
            ['email' => 'admin_smansa@gmail.com'],
            [
                'name'      => 'Admin Sekolah',
                'password'  => Hash::make('password123'),
                'role'      => 'school_admin',
                'tenant_id' => $tenantId,
                'is_active' => true,
            ]
        );

        // 4. Contoh Data Guru
        User::updateOrCreate(
            ['email' => 'budi.guru@gmail.com'],
            [
                'name'        => 'Budi Santoso, S.Kom',
                'password'    => Hash::make('password123'),
                'role'        => 'teacher',
                'tenant_id'   => $tenantId,
                'nomor_induk' => '198705122015031002',
                'is_active'   => true,
            ]
        );

        // 5. Contoh Data Siswa
        User::updateOrCreate(
            ['email' => 'siti.siswa@gmail.com'],
            [
                'name'        => 'Siti Aminah',
                'password'    => Hash::make('password123'),
                'role'        => 'student',
                'tenant_id'   => $tenantId,
                'nomor_induk' => '0081234567',
                'is_active'   => true,
            ]
        );
    }
}
