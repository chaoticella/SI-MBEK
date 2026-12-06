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

    protected User $pemilik;
    protected User $pegawai;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->pemilik = User::create([
            'name'         => 'Pemilik Modul 4',
            'email'        => 'pemilik.m4@simbek.com',
            'password'     => Hash::make('password123'),
            'role'         => 'pemilik',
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
        ]);
        $kandangJantan = Kandang::create([
            'blok_kandang'       => 'Blok B1',
            'kapasitas_maksimal' => 10,
            'kategori'           => 'jantan',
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
            'id_user'        => $this->pegawai->id_user,
            'tanggal_sakit'  => now()->subDays(10),
            'gejala'         => 'Lemas dan mencret',
            'tanggal_sembuh' => now()->subDays(2),
        ]);

        Perkawinan::create([
            'id_pejantan'         => $pejantan->id_kambing,
            'id_betina'           => $indukan->id_kambing,
            'id_user'             => $this->pegawai->id_user,
            'tanggal_kawin'       => now()->subMonths(5),
            'tanggal_melahirkan'  => now(),
            'litter_size'         => 2,
        ]);

        $this->actingAs($this->pemilik)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total Populasi Kambing')
            ->assertSee('Tingkat Kesembuhan')
            ->assertSee('Kelahiran Bulan Ini')
            ->assertSee('100%');
    }

    public function test_hanya_pemilik_yang_dapat_mengakses_halaman_laporan_bulanan(): void
    {
        $this->actingAs($this->pemilik)
            ->get(route('laporan.index'))
            ->assertOk();

        $this->actingAs($this->pegawai)
            ->get(route('laporan.index'))
            ->assertForbidden();

        $this->actingAs($this->pegawai)
            ->get(route('laporan.populasi'))
            ->assertForbidden();

        $this->actingAs($this->pegawai)
            ->get(route('laporan.kesehatan'))
            ->assertForbidden();

        $this->actingAs($this->pegawai)
            ->get(route('laporan.perkawinan'))
            ->assertForbidden();
    }

    public function test_hanya_pemilik_yang_dapat_mengakses_laporan_cetak_dan_pdf(): void
    {
        $kandang = Kandang::create([
            'blok_kandang'       => 'Blok Uji',
            'kapasitas_maksimal' => 15,
            'kategori'           => 'betina',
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
            'id_user'     => $this->pegawai->id_user,
            'tanggal_cek' => now()->toDateString(),
            'berat_badan' => 12.5,
            'nafsu_makan' => 'baik',
            'suhu_tubuh'  => 39.0,
        ]);

        $jenisLaporan = ['populasi', 'kesehatan', 'perkawinan'];

        $this->actingAs($this->pemilik);

        $this->get(route('laporan.index'))->assertOk()->assertSee('Pusat Laporan Bulanan');
        $this->get(route('laporan.populasi'))->assertOk()->assertSee('Rekap Populasi');
        $this->get(route('laporan.kesehatan'))->assertOk()->assertSee('Laporan Riwayat Kesehatan');
        $this->get(route('laporan.perkawinan'))->assertOk()->assertSee('Laporan Perkawinan');

        foreach ($jenisLaporan as $jenis) {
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

        $this->actingAs($this->pegawai);

        foreach ($jenisLaporan as $jenis) {
            $this->get(route('laporan.cetak', $jenis))->assertForbidden();
            $this->get(route('laporan.pdf', $jenis))->assertForbidden();
        }
    }

    public function test_menu_laporan_hanya_tampil_untuk_pemilik(): void
    {
        $this->actingAs($this->pemilik)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Laporan & Analitik')
            ->assertSee('Laporan Bulanan & Cetak PDF');

        $this->actingAs($this->pegawai)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Laporan & Analitik')
            ->assertDontSee('Laporan Bulanan & Cetak PDF');
    }
}
