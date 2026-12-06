<?php

namespace Database\Seeders;

use App\Models\Kambing;
use App\Models\Kandang;
use App\Models\Perkawinan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Pencatatan perkawinan sekaligus kelahiran.
 * Setiap baris dengan tanggal_melahirkan akan membuat sejumlah anak
 * sesuai litter_size, sehingga rekap kelahiran dashboard konsisten
 * dengan data kambing yang benar-benar tercatat.
 */
class PerkawinanSeeder extends Seeder
{
    public function run(): void
    {
        if (Perkawinan::count() > 0) {
            $this->command?->warn('Data perkawinan sudah ada, PerkawinanSeeder dilewati.');

            return;
        }

        $pejantan = Kambing::where('jenis_kelamin', 'jantan')->orderBy('id_kambing')->get();
        $indukan  = Kambing::where('jenis_kelamin', 'betina')->orderBy('id_kambing')->get();
        $pegawai  = User::where('role', 'pegawai')->orderBy('id_user')->first();

        if ($pejantan->isEmpty() || $indukan->isEmpty()) {
            $this->command?->warn('PerkawinanSeeder butuh minimal 1 kambing jantan dan 1 kambing betina.');

            return;
        }

        // [hari_lalu_kawin, hari_lalu_melahirkan|null, litter_size]
        // Masa kebuntingan kambing ±150 hari.
        $riwayat = [
            [210, 60, 2],
            [190, 40, 1],
            [180, 30, 2],
            [175, 25, 1],
            [154, 4, 2],
            [152, 2, 1],
            [151, 1, 2],
            [120, null, null],
            [90, null, null],
            [30, null, null],
        ];

        foreach ($riwayat as $i => [$hariKawin, $hariLahir, $litter]) {
            $tanggalKawin = Carbon::now()->subDays($hariKawin)->startOfDay();
            $tanggalLahir = $hariLahir !== null
                ? Carbon::now()->subDays($hariLahir)->startOfDay()
                : null;

            $perkawinan = Perkawinan::create([
                'id_pejantan'       => $pejantan[$i % $pejantan->count()]->id_kambing,
                'id_betina'         => $indukan[$i % $indukan->count()]->id_kambing,
                'id_user'           => $pegawai?->id_user,
                'tanggal_kawin'     => $tanggalKawin->toDateString(),
                'tanggal_melahirkan' => $tanggalLahir?->toDateString(),
                'litter_size'       => $litter,
            ]);

            if ($tanggalLahir === null || ! $litter) {
                continue;
            }

            $betina = $perkawinan->betina;

            foreach (range(1, $litter) as $anakKe) {
                Kambing::create([
                    'id_kandang'    => $betina?->id_kandang
                        ?? Kandang::where('kategori', 'betina')->value('id_kandang'),
                    'jenis_ras'     => $betina?->jenis_ras ?? 'Kacang',
                    'jenis_kelamin' => $anakKe % 2 === 0 ? 'betina' : 'jantan',
                    'tanggal_lahir' => $tanggalLahir->toDateString(),
                    'status_ternak' => 'anakan',
                    'status_aktif'  => true,
                ]);
            }
        }

        $this->command?->info(
            'PerkawinanSeeder: ' . Perkawinan::count() . ' perkawinan, '
            . Perkawinan::whereNotNull('tanggal_melahirkan')->sum('litter_size') . ' anak lahir.'
        );
    }
}
