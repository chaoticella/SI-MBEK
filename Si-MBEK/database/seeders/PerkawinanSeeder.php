<?php

namespace Database\Seeders;

use App\Models\Kambing;
use App\Models\Perkawinan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Data contoh Modul 2 (Pencatatan Perkawinan).
 * Jalankan setelah KambingSeeder: php artisan db:seed --class=PerkawinanSeeder
 */
class PerkawinanSeeder extends Seeder
{
    public function run(): void
    {
        if (Perkawinan::count() > 0) {
            $this->command?->warn('Data perkawinan sudah ada, PerkawinanSeeder dilewati.');

            return;
        }

        $pejantan = Kambing::where('jenis_kelamin', 'jantan')
            ->orderBy('id_kambing')->get();
        $indukan = Kambing::where('jenis_kelamin', 'betina')
            ->orderBy('id_kambing')->get();

        if ($pejantan->isEmpty() || $indukan->isEmpty()) {
            $this->command?->warn('PerkawinanSeeder butuh minimal 1 kambing jantan dan 1 kambing betina.');

            return;
        }

        // [hari_lalu_tanggal_kawin, jumlah_anak_lahir]
        // Jumlah anak > 0 = sudah melahirkan, 0 = masih menunggu kelahiran.
        $riwayat = [
            [210, 2],
            [180, 1],
            [150, 2],
            [120, 0],
            [90, 0],
            [75, 1],
            [45, 0],
            [20, 0],
        ];

        foreach ($riwayat as $i => [$hariLalu, $jumlahAnak]) {
            $tanggalKawin = Carbon::now()->subDays($hariLalu);

            Perkawinan::create([
                'tanggal_kawin'        => $tanggalKawin->toDateString(),
                'pejantan_id'          => $pejantan[$i % $pejantan->count()]->id_kambing,
                'indukan_id'           => $indukan[$i % $indukan->count()]->id_kambing,
                // Estimasi kebuntingan kambing ±150 hari.
                'estimasi_melahirkan'  => $tanggalKawin->copy()->addDays(150)->toDateString(),
                'jumlah_anak_lahir'    => $jumlahAnak,
            ]);
        }

        $this->command?->info('PerkawinanSeeder: ' . Perkawinan::count() . ' data perkawinan berhasil dibuat.');
    }
}
