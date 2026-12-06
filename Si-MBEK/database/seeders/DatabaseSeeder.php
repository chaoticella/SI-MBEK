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
     */
    public function run(): void
    {
        // 1. Seed Users (Pengelola & Pegawai) - idempotent.
        $users = [
            ['name' => 'Natasha Alicia (Pengelola)', 'email' => 'pengelola@simbek.com', 'role' => 'pengelola', 'status_aktif' => true],
            ['name' => 'M. Galang Ramadhan (Pegawai Kandang)', 'email' => 'pegawai@simbek.com', 'role' => 'pegawai', 'status_aktif' => true],
            ['name' => 'Sri Muthia Azzahra (Pegawai)', 'email' => 'muthia@simbek.com', 'role' => 'pegawai', 'status_aktif' => true],
            ['name' => 'Kelly Daniella (Pegawai Nonaktif)', 'email' => 'kelly.nonaktif@simbek.com', 'role' => 'pegawai', 'status_aktif' => false],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                $user + ['password' => Hash::make('password123')]
            );
        }

        // 2. Seed Kandang data (Blok 1 - 5) - idempotent.
        $kandangs = [
            ['blok_kandang' => 'Blok 1', 'kapasitas_maksimal' => 25, 'kategori' => 'jantan', 'status_aktif' => true, 'keterangan' => 'Kandang pejantan indukan ras Kacang dan Saanen.'],
            ['blok_kandang' => 'Blok 2', 'kapasitas_maksimal' => 30, 'kategori' => 'betina', 'status_aktif' => true, 'keterangan' => 'Kandang kambing betina produktif ras Boer dan Etawa.'],
            ['blok_kandang' => 'Blok 3', 'kapasitas_maksimal' => 10, 'kategori' => 'isolasi', 'status_aktif' => true, 'keterangan' => 'Kandang karantina kambing bergejala sakit (Pneumonia, Cacingan).'],
            ['blok_kandang' => 'Blok 4', 'kapasitas_maksimal' => 20, 'kategori' => 'betina', 'status_aktif' => true, 'keterangan' => 'Kandang anakan betina lepas sapih ras Jawarandu.'],
            ['blok_kandang' => 'Blok 5', 'kapasitas_maksimal' => 15, 'kategori' => 'jantan', 'status_aktif' => true, 'keterangan' => 'Kandang penggemukan pejantan siap kawin.'],
        ];

        foreach ($kandangs as $kandang) {
            Kandang::firstOrCreate(['blok_kandang' => $kandang['blok_kandang']], $kandang);
        }

        // 3. Modul 2: master data kambing.
        $this->call(KambingSeeder::class);

        // 4. Modul 3: kondisi fisik & penyakit (memakai kambing yang sudah di-seed).
        $this->call(KesehatanSeeder::class);

        // 5. Modul 2: pencatatan perkawinan.
        $this->call(PerkawinanSeeder::class);
    }
}
