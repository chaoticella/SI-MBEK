<?php

namespace Database\Seeders;

use App\Models\Kandang;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Urutan penting: user -> kandang -> kambing indukan -> perkawinan
     * (sekaligus membuat anakan) -> kesehatan untuk seluruh kambing.
     */
    public function run(): void
    {
        // 1. Akun pengguna (role mengikuti ERD: pemilik / pegawai).
        $users = [
            ['name' => 'Hendra Wijaya', 'email' => 'pemilik@gmail.com', 'role' => 'pemilik', 'status_aktif' => true],
            ['name' => 'Dimas Saputra', 'email' => 'dimas@gmail.com', 'role' => 'pegawai', 'status_aktif' => true],
            ['name' => 'Nadia Putri', 'email' => 'nadia@gmail.com', 'role' => 'pegawai', 'status_aktif' => true],
            ['name' => 'Tono Budiman', 'email' => 'tono@gmail.com', 'role' => 'pegawai', 'status_aktif' => false],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user + ['password' => Hash::make('password123')]
            );
        }

        // 2. Kandang (blok) sesuai kategori.
        $kandangs = [
            ['blok_kandang' => 'Blok 1', 'kapasitas_maksimal' => 25, 'kategori' => 'jantan'],
            ['blok_kandang' => 'Blok 2', 'kapasitas_maksimal' => 30, 'kategori' => 'betina'],
            ['blok_kandang' => 'Blok 3', 'kapasitas_maksimal' => 10, 'kategori' => 'isolasi'],
            ['blok_kandang' => 'Blok 4', 'kapasitas_maksimal' => 20, 'kategori' => 'betina'],
            ['blok_kandang' => 'Blok 5', 'kapasitas_maksimal' => 15, 'kategori' => 'jantan'],
        ];

        foreach ($kandangs as $kandang) {
            Kandang::updateOrCreate(['blok_kandang' => $kandang['blok_kandang']], $kandang);
        }

        // 3. Kambing indukan, lalu 4. perkawinan + anakan, lalu 5. kesehatan.
        $this->call(KambingSeeder::class);
        $this->call(PerkawinanSeeder::class);
        $this->call(KesehatanSeeder::class);
    }
}
