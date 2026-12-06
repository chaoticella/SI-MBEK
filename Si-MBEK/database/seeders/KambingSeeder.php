<?php

namespace Database\Seeders;

use App\Models\Kambing;
use App\Models\Kandang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Data indukan (master data kambing). Anakan dibuat oleh PerkawinanSeeder
 * agar jumlah anak lahir konsisten dengan litter_size pada data perkawinan.
 */
class KambingSeeder extends Seeder
{
    public function run(): void
    {
        if (Kambing::count() > 0) {
            $this->command?->warn('Data kambing sudah ada, KambingSeeder dilewati.');

            return;
        }

        $kandangJantan  = Kandang::where('kategori', 'jantan')->orderBy('blok_kandang')->firstOrFail();
        $kandangBetina  = Kandang::where('kategori', 'betina')->orderBy('blok_kandang')->firstOrFail();

        // [ras, jenis_kelamin, umur_bulan, status_ternak, kandang]
        $daftar = [
            ['Etawa',     'jantan', 36, 'indukan', $kandangJantan],
            ['Boer',      'jantan', 30, 'indukan', $kandangJantan],
            ['Saanen',    'jantan', 28, 'indukan', $kandangJantan],
            ['Kacang',    'jantan', 24, 'indukan', $kandangJantan],
            ['Etawa',     'betina', 34, 'indukan', $kandangBetina],
            ['Boer',      'betina', 30, 'indukan', $kandangBetina],
            ['Saanen',    'betina', 32, 'indukan', $kandangBetina],
            ['Jawarandu', 'betina', 26, 'indukan', $kandangBetina],
            ['Kacang',    'betina', 24, 'indukan', $kandangBetina],
            ['Boer',      'betina', 22, 'indukan', $kandangBetina],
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

        $this->command?->info('KambingSeeder: ' . Kambing::count() . ' kambing indukan dibuat.');
    }
}
