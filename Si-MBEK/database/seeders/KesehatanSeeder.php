<?php

namespace Database\Seeders;

use App\Models\Kambing;
use App\Models\Kandang;
use App\Models\KondisiFisik;
use App\Models\Penyakit;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh Modul 3: kondisi fisik mingguan & riwayat penyakit.
 * Kolom mengikuti ERD (tanpa tinggi_badan, diagnosa, atau catatan).
 */
class KesehatanSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'pegawai')->orderBy('id_user')->first()
            ?? User::orderBy('id_user')->first();

        $kambing = Kambing::orderBy('id_kambing')->get();

        if ($kambing->isEmpty()) {
            $this->command?->warn('KesehatanSeeder dilewati: belum ada data kambing.');

            return;
        }

        $kandangIsolasi = Kandang::where('kategori', 'isolasi')->first();

        // Dua kambing dengan kasus aktif dipindah ke kandang isolasi.
        $idSakitAktif = [
            $kambing[min(5, $kambing->count() - 1)]->id_kambing,
            $kambing[min(8, $kambing->count() - 1)]->id_kambing,
        ];

        if ($kandangIsolasi) {
            Kambing::whereIn('id_kambing', $idSakitAktif)
                ->update(['id_kandang' => $kandangIsolasi->id_kandang]);
        }

        // Kondisi fisik mingguan, 6 minggu terakhir.
        foreach ($kambing as $idx => $k) {
            $berat = 22 + ($idx * 1.6) % 16;
            $sakit = in_array($k->id_kambing, $idSakitAktif, true);

            foreach (range(5, 0) as $minggu) {
                $sedangSakit = $sakit && $minggu <= 1;

                KondisiFisik::firstOrCreate(
                    [
                        'id_kambing'  => $k->id_kambing,
                        'tanggal_cek' => now()->subWeeks($minggu)->toDateString(),
                    ],
                    [
                        'id_user'     => $user?->id_user,
                        'berat_badan' => round($berat += ($sedangSakit ? -0.8 : 0.4), 1),
                        'nafsu_makan' => $sedangSakit ? 'buruk' : ($minggu === 4 ? 'sedang' : 'baik'),
                        'suhu_tubuh'  => $sedangSakit ? 40.3 : round(38.7 + ($idx % 5) / 10, 1),
                        'bcs'         => $sedangSakit ? 2.0 : 3.0,
                        'famacha'     => $sedangSakit && $k->id_kambing === $idSakitAktif[1] ? 4 : 2,
                    ]
                );
            }
        }

        if (Penyakit::count() > 0) {
            return;
        }

        $idPada = fn (int $index) => $kambing[$index % $kambing->count()]->id_kambing;

        // [index_kambing, hari_lalu_sakit, hari_lalu_sembuh, hari_lalu_mati, gejala, obat/vaksin]
        $data = [
            [$idPada(0), 8, 2, null, 'Batuk, pilek, demam, napas cepat', 'Oxytetracycline LA 20% (1 ml/10 kg BB)'],
            [$idPada(3), 40, 3, null, 'Lemas, kurus, selaput mata pucat', 'Albendazole 10% (10 mg/kg BB)'],
            [$idPada(5), 5, null, null, 'Diare, tidak mau makan, dehidrasi', 'Elektrolit oral + Vitamin B Kompleks'],
            [$idPada(8), 6, null, null, 'Gatal, kerontokan bulu di leher dan telinga', 'Ivermectin 1% (1 ml/50 kg BB)'],
            [$idPada(7), 75, 60, null, 'Perut kiri membesar, gelisah', 'Minyak nabati 100 ml + anti-bloat'],
            [$idPada(2), 100, null, 96, 'Nafas berat, lemah, tidak mau makan', 'Antibiotik injeksi (upaya terakhir)'],
            [$idPada(9), 135, 120, null, 'Demam tinggi, leleran hidung', 'Sulfadimidine (dosis sesuai BB)'],
        ];

        foreach ($data as [$idKambing, $hariSakit, $hariSembuh, $hariMati, $gejala, $obat]) {
            Penyakit::create([
                'id_kambing'        => $idKambing,
                'id_user'           => $user?->id_user,
                'tanggal_sakit'     => now()->subDays($hariSakit)->toDateString(),
                'gejala'            => $gejala,
                'jenis_obat_vaksin' => $obat,
                'tanggal_sembuh'    => $hariSembuh !== null ? now()->subDays($hariSembuh)->toDateString() : null,
                'tanggal_kematian'  => $hariMati !== null ? now()->subDays($hariMati)->toDateString() : null,
            ]);
        }

        $this->command?->info(
            'KesehatanSeeder: ' . KondisiFisik::count() . ' catatan kondisi, '
            . Penyakit::count() . ' kasus penyakit.'
        );
    }
}
