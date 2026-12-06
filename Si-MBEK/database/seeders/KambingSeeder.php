<?php

namespace Database\Seeders;

use App\Models\Kambing;
use App\Models\Kandang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Data contoh Modul 2 (Master Data Kambing).
 * Jalankan: php artisan db:seed --class=KambingSeeder
 */
class KambingSeeder extends Seeder
{
    public function run(): void
    {
        // Lewati kalau data kambing sudah ada supaya seeder aman dijalankan ulang.
        if (Kambing::count() > 0) {
            $this->command?->warn('Data kambing sudah ada, KambingSeeder dilewati.');

            return;
        }

        // Pastikan minimal ada kandang jantan, betina, dan isolasi.
        $kandangJantan = $this->kandang('jantan');
        $kandangBetina = $this->kandang('betina');
        $kandangIsolasi = $this->kandang('isolasi');

        $daftar = [
            // [ras, jenis_kelamin, umur_bulan, status_ternak, kandang]
            ['Etawa',   'jantan', 30, 'indukan', $kandangJantan],
            ['Boer',    'jantan', 26, 'indukan', $kandangJantan],
            ['Saanen',  'jantan', 22, 'indukan', $kandangJantan],
            ['Kacang',  'jantan', 14, 'anakan',  $kandangJantan],
            ['Etawa',   'betina', 32, 'indukan', $kandangBetina],
            ['Boer',    'betina', 28, 'indukan', $kandangBetina],
            ['Saanen',  'betina', 24, 'indukan', $kandangBetina],
            ['Jawarandu', 'betina', 20, 'indukan', $kandangBetina],
            ['Kacang',  'betina', 18, 'indukan', $kandangBetina],
            ['Etawa',   'betina', 10, 'anakan',  $kandangBetina],
            ['Boer',    'betina', 9,  'anakan',  $kandangBetina],
            ['Saanen',  'betina', 8,  'anakan',  $kandangBetina],
            ['Jawarandu', 'betina', 7, 'anakan', $kandangBetina],
            ['Kacang',  'jantan', 6,  'anakan',  $kandangJantan],
            ['Etawa',   'jantan', 5,  'anakan',  $kandangJantan],
            ['Boer',    'betina', 4,  'anakan',  $kandangBetina],
        ];

        foreach ($daftar as [$ras, $jenisKelamin, $umurBulan, $status, $kandang]) {
            Kambing::create([
                'id_kandang'    => $kandang->id_kandang,
                'jenis_ras'     => $ras,
                'jenis_kelamin' => $jenisKelamin,
                'tanggal_lahir' => Carbon::now()->subMonths($umurBulan)->toDateString(),
                'status_ternak' => $status,
                'status_aktif'  => true,
            ]);
        }

        // Dua kambing ditempatkan di kandang isolasi untuk contoh monitoring.
        Kambing::whereIn('jenis_ras', ['Kacang'])
            ->where('status_ternak', 'anakan')
            ->limit(1)
            ->update(['id_kandang' => $kandangIsolasi->id_kandang]);

        $this->command?->info('KambingSeeder: ' . Kambing::count() . ' data kambing berhasil dibuat.');
    }

    private function kandang(string $kategori): Kandang
    {
        return Kandang::firstOrCreate(
            ['kategori' => $kategori],
            [
                'blok_kandang' => $kategori === 'jantan' ? 'Blok 1' : ($kategori === 'betina' ? 'Blok 2' : 'Blok 3'),
                'kapasitas_maksimal' => $kategori === 'isolasi' ? 10 : 30,
                'status_aktif' => true,
                'keterangan' => 'Kandang ' . $kategori . ' (seeder).',
            ]
        );
    }
}
