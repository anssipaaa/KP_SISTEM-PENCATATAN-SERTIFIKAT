<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Tambahkan ini untuk hashing password

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat akun Super Admin
        User::create([
            'name' => 'Super Administrator',
            'email' => 'super@sistem.com',
            'nim_nip' => 'superadmin',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
        ]);

        // 2. Membuat akun Admin Fakultas
        User::create([
            'name' => 'Admin Tarbiyah dan Keguruan',
            'email' => 'admin.tarbiyah@sistem.com',
            'nim_nip' => '198501012010011001',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'fakultas' => 'ILMU TARBIYAH DAN KEGURUAN',
        ]);

        // 3. Membuat akun Dosen
        User::create([
            'name' => 'Dosen Tarbiyah, M.Pd',
            'email' => 'dosen@sistem.com',
            'nim_nip' => '198005122005011002',
            'password' => Hash::make('password123'),
            'role' => 'dosen',
            'fakultas' => 'ILMU TARBIYAH DAN KEGURUAN',
        ]);

        // 4. Membuat akun Mahasiswa (Cipa)
        User::create([
            'name' => 'Cipa',
            'email' => 'cipa@sistem.com',
            'nim_nip' => '2108107001',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'fakultas' => 'ILMU TARBIYAH DAN KEGURUAN',
        ]);
    }
}
