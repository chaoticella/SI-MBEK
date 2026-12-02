<?php

namespace Tests\Feature;

use App\Models\Kambing;
use App\Models\Kandang;
use App\Models\KondisiFisik;
use App\Models\Penyakit;
use App\Models\Perkawinan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Modul4LaporanTest extends TestCase
{
    use RefreshDatabase;

    protected User $pengelola;
    protected User $pegawai;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->pengelola = User::create([
            'name'         => 'Pengelola Modul 4',
            'email'        => 'pengelola.m4@simbek.com',
            'password'     => Hash::make('password123'),
            'role'         => 'pengelola',
            'status_aktif' => true,
        ]);

        $this->pegawai = User::create([
            'name'         => 'Pegawai Modul 4',
            'email'        => 'pegawai.m4@simbek.com',
            'password'     => Hash::make('password123'),
            'role'         => 'pegawai',
            'status_aktif' => true,
        ]);
    }

    public function test_dashboard_menampilkan_statistik_modul_4(): void
    {
        $kandangBetina = Kandang::create([
            'blok_kandang'       => 'Blok A1',
            'kapasitas_maksimal' => 20,
            'kategori'           => 'betina',
            'status_aktif'       => true,
        ]);
        $kandangJantan = Kandang::create([
            'blok_kandang'       => 'Blok B1',
            'kapasitas_maksimal' => 10,
            'kategori'           => 'jantan',
            'status_aktif'       => true,
        ]);

        $pejantan = Kambing::create([
            'id_kandang'    => $kandangJantan->id_kandang,
            'jenis_ras'     => 'Boer',
            'jenis_kelamin' => 'jantan',
            'tanggal_lahir' => now()->subYears(2),
            'status_ternak' => 'indukan',
            'status_aktif'  => true,
        ]);

        $indukan = Kambing::create([
            'id_kandang'    => $kandangBetina->id_kandang,
            'jenis_ras'     => 'Etawa',
            'jenis_kelamin' => 'betina',
            'tanggal_lahir' => now()->subYears(2),
            'status_ternak' => 'indukan',
            'status_aktif'  => true,
        ]);

        Penyakit::create([
            'id_kambing'     => $indukan->id_kambing,
            'id_user'        => $this->pengelola->id,
            'tanggal_sakit'  => now()->subDays(10),
            'diagnosa'       => 'Diare',
            'gejala'         => 'Lemas dan mencret',
            'tanggal_sembuh' => now()->subDays(2),
        ]);

        Perkawinan::create([
            'tanggal_kawin'       => now()->subMonths(5),
            'pejantan_id'         => $pejantan->id_kambing,
            'indukan_id'          => $indukan->id_kambing,
            'estimasi_melahirkan' => now(),
            'jumlah_anak_lahir'   => 2,
        ]);

        $this->actingAs($this->pengelola)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total Populasi Kambing')
            ->assertSee('Tingkat Kesembuhan')
            ->assertSee('Kelahiran Bulan Ini')
            ->assertSee('100%');
    }

    public function test_pegawai_tidak_bisa_mengakses_halaman_laporan_bulanan(): void
    {
        $this->actingAs($this->pegawai)
            ->get(route('laporan.index'))
            ->assertStatus(403);

        $this->actingAs($this->pegawai)
            ->get(route('laporan.pdf', 'populasi'))
            ->assertStatus(403);
    }

    public function test_pengelola_dapat_mengakses_semua_laporan_cetak_dan_pdf(): void
    {
        $kandang = Kandang::create([
            'blok_kandang'       => 'Blok Uji',
            'kapasitas_maksimal' => 15,
            'kategori'           => 'betina',
            'status_aktif'       => true,
        ]);

        $kambing = Kambing::create([
            'id_kandang'    => $kandang->id_kandang,
            'jenis_ras'     => 'Saanen',
            'jenis_kelamin' => 'betina',
            'tanggal_lahir' => now()->startOfMonth(),
            'status_ternak' => 'anakan',
            'status_aktif'  => true,
        ]);

        KondisiFisik::create([
            'id_kambing'  => $kambing->id_kambing,
            'id_user'     => $this->pengelola->id,
            'tanggal_cek' => now()->toDateString(),
            'berat_badan' => 12.5,
            'nafsu_makan' => 'baik',
            'suhu_tubuh'  => 39.0,
        ]);

        $this->actingAs($this->pengelola);

        $this->get(route('laporan.index'))->assertOk()->assertSee('Pusat Laporan Bulanan');
        $this->get(route('laporan.populasi'))->assertOk()->assertSee('Rekap Populasi');
        $this->get(route('laporan.kesehatan'))->assertOk()->assertSee('Laporan Riwayat Kesehatan');
        $this->get(route('laporan.perkawinan'))->assertOk()->assertSee('Laporan Perkawinan');

        foreach (['populasi', 'kesehatan', 'perkawinan'] as $jenis) {
            $this->get(route('laporan.cetak', $jenis))
                ->assertOk()
                ->assertSee('Pratinjau Cetak');

            $pdfResponse = $this->get(route('laporan.pdf', $jenis));
            $pdfResponse->assertOk();
            $this->assertStringContainsString(
                'application/pdf',
                (string) $pdfResponse->headers->get('content-type')
            );
        }
    }
}
