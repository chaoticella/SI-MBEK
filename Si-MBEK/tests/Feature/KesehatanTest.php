<?php

namespace Tests\Feature;

use App\Models\Kambing;
use App\Models\Kandang;
use App\Models\KondisiFisik;
use App\Models\Penyakit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KesehatanTest extends TestCase
{
    use RefreshDatabase;

    private Kambing $kambing;
    private Kandang $isolasi;
    private User $pegawai;
    private User $pemilik;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->pegawai = User::factory()->pegawai()->create();
        $this->pemilik = User::factory()->pemilik()->create();
        $this->actingAs($this->pegawai);

        $biasa = Kandang::create(['blok_kandang' => 1, 'kapasitas_maksimal' => 10, 'kategori' => 'betina']);
        $this->isolasi = Kandang::create(['blok_kandang' => 9, 'kapasitas_maksimal' => 3, 'kategori' => 'isolasi']);
        $this->kambing = Kambing::create([
            'id_kandang' => $biasa->id_kandang, 'jenis_ras' => 'Etawa', 'jenis_kelamin' => 'betina',
            'tanggal_lahir' => '2024-01-01', 'status_ternak' => 'indukan', 'status_aktif' => true,
        ]);
    }

    /* ---------------- Kondisi fisik ---------------- */

    public function test_halaman_kondisi_fisik_tampil(): void
    {
        $this->get(route('kondisi-fisik.index'))->assertOk()->assertSee('Kondisi Fisik');
        $this->get(route('kondisi-fisik.create'))->assertOk()->assertSee('Berat Badan');
    }

    public function test_simpan_kondisi_fisik_dengan_koma_desimal(): void
    {
        $this->post(route('kondisi-fisik.store'), [
            'id_kambing' => $this->kambing->id_kambing, 'tanggal_cek' => today()->toDateString(),
            'berat_badan' => '32,5', 'nafsu_makan' => 'baik', 'suhu_tubuh' => '40,5', 'famacha' => 4,
        ])->assertRedirect(route('kondisi-fisik.index'))->assertSessionHas('success');

        $k = KondisiFisik::first();
        $this->assertEquals(32.5, (float) $k->berat_badan);
        $this->assertContains('Demam', $k->peringatan());
        $this->assertContains('Anemia (FAMACHA)', $k->peringatan());
    }

    public function test_kondisi_fisik_tidak_boleh_dobel_di_tanggal_sama(): void
    {
        $payload = ['id_kambing' => $this->kambing->id_kambing, 'tanggal_cek' => today()->toDateString(),
                    'berat_badan' => 30, 'nafsu_makan' => 'baik', 'suhu_tubuh' => 39];
        $this->post(route('kondisi-fisik.store'), $payload);
        $this->post(route('kondisi-fisik.store'), $payload)->assertSessionHasErrors('tanggal_cek');
    }

    public function test_update_show_dan_hapus_kondisi_fisik(): void
    {
        $k = KondisiFisik::create(['id_kambing' => $this->kambing->id_kambing, 'id_user' => $this->pegawai->id_user, 'tanggal_cek' => today(),
            'berat_badan' => 30, 'nafsu_makan' => 'baik', 'suhu_tubuh' => 39]);

        $this->get(route('kondisi-fisik.show', $k))->assertOk();
        $this->get(route('kondisi-fisik.edit', $k))->assertOk();
        $this->put(route('kondisi-fisik.update', $k), [
            'id_kambing' => $this->kambing->id_kambing, 'tanggal_cek' => today()->toDateString(),
            'berat_badan' => 31, 'nafsu_makan' => 'sedang', 'suhu_tubuh' => 39.1,
        ])->assertRedirect();
        $this->assertEquals(31, (float) $k->fresh()->berat_badan);

        $this->delete(route('kondisi-fisik.destroy', $k))->assertRedirect();
        $this->assertDatabaseCount('kondisi_fisik', 0);
    }

    public function test_ajax_kondisi_terakhir(): void
    {
        KondisiFisik::create(['id_kambing' => $this->kambing->id_kambing, 'id_user' => $this->pegawai->id_user, 'tanggal_cek' => today()->subWeek(),
            'berat_badan' => 28, 'nafsu_makan' => 'baik', 'suhu_tubuh' => 39]);

        $this->getJson(route('kondisi-fisik.terakhir', $this->kambing))
            ->assertOk()->assertJsonPath('terakhir.berat_badan', 28);
    }

    /* ---------------- Penyakit ---------------- */

    public function test_simpan_penyakit_dengan_obat_vaksin(): void
    {
        $this->post(route('penyakit.store'), [
            'id_kambing' => $this->kambing->id_kambing, 'tanggal_sakit' => today()->subDays(2)->toDateString(),
            'gejala' => 'gatal, bulu rontok', 'status_akhir' => 'sakit',
            'jenis_obat_vaksin' => 'Ivermectin 1% (1 ml/50 kg BB)',
        ])->assertRedirect(route('penyakit.index'))->assertSessionHas('warning'); // belum diisolasi

        $p = Penyakit::first();
        $this->assertSame('Ivermectin 1% (1 ml/50 kg BB)', $p->jenis_obat_vaksin);
        $this->assertSame('sakit', $p->status);
    }

    public function test_status_sembuh_wajib_tanggal_dan_tidak_sebelum_tanggal_sakit(): void
    {
        $this->post(route('penyakit.store'), [
            'id_kambing' => $this->kambing->id_kambing, 'tanggal_sakit' => today()->toDateString(),
            'gejala' => 'lemas', 'status_akhir' => 'sembuh',
        ])->assertSessionHasErrors('tanggal_sembuh');

        $this->post(route('penyakit.store'), [
            'id_kambing' => $this->kambing->id_kambing, 'tanggal_sakit' => today()->toDateString(),
            'gejala' => 'lemas', 'status_akhir' => 'sembuh', 'tanggal_sembuh' => today()->subDay()->toDateString(),
        ])->assertSessionHasErrors('tanggal_sembuh');
    }

    public function test_kambing_mati_otomatis_nonaktif(): void
    {
        $this->post(route('penyakit.store'), [
            'id_kambing' => $this->kambing->id_kambing, 'tanggal_sakit' => today()->subDays(3)->toDateString(),
            'gejala' => 'lemas', 'status_akhir' => 'mati', 'tanggal_kematian' => today()->toDateString(),
        ]);
        $this->assertFalse($this->kambing->fresh()->status_aktif);
    }

    public function test_notifikasi_isolasi_dan_tandai_sembuh(): void
    {
        $this->kambing->update(['id_kandang' => $this->isolasi->id_kandang]);
        $p = Penyakit::create(['id_kambing' => $this->kambing->id_kambing, 'id_user' => $this->pegawai->id_user, 'tanggal_sakit' => today()->subDay(),
            'gejala' => 'demam']);

        $this->get(route('penyakit.index'))->assertOk()
            ->assertSee('kambing sakit di kandang isolasi perlu dipantau')
            ->assertSee($this->kambing->kode);

        $this->get(route('penyakit.show', $p))->assertOk();
        $this->get(route('penyakit.edit', $p))->assertOk();

        $this->patch(route('penyakit.sembuh', $p))->assertRedirect();
        $this->assertSame('sembuh', $p->fresh()->status);

        $this->get(route('penyakit.index'))->assertDontSee('kambing sakit di kandang isolasi perlu dipantau');
    }

    public function test_filter_penyakit_berdasarkan_status(): void
    {
        Penyakit::create(['id_kambing' => $this->kambing->id_kambing, 'id_user' => $this->pegawai->id_user, 'tanggal_sakit' => today(), 'gejala' => 'AKTIF-X']);
        Penyakit::create(['id_kambing' => $this->kambing->id_kambing, 'id_user' => $this->pegawai->id_user, 'tanggal_sakit' => today()->subDays(9),
            'tanggal_sembuh' => today(), 'gejala' => 'SEMBUH-Y']);

        $this->get(route('penyakit.index', ['status' => 'sembuh']))
            ->assertOk()
            ->assertSee('SEMBUH-Y')
            ->assertViewHas('data', function ($data) {
                return $data->contains(fn ($p) => str_contains($p->gejala, 'SEMBUH-Y'))
                    && ! $data->contains(fn ($p) => str_contains($p->gejala, 'AKTIF-X'));
            });
    }

    /* ---------------- Read-only pemilik ---------------- */

    public function test_pemilik_dapat_melihat_kondisi_fisik_dan_penyakit(): void
    {
        $kondisi = KondisiFisik::create(['id_kambing' => $this->kambing->id_kambing, 'id_user' => $this->pegawai->id_user, 'tanggal_cek' => today(),
            'berat_badan' => 30, 'nafsu_makan' => 'baik', 'suhu_tubuh' => 39]);

        $penyakit = Penyakit::create(['id_kambing' => $this->kambing->id_kambing, 'id_user' => $this->pegawai->id_user, 'tanggal_sakit' => today(), 'gejala' => 'demam']);

        $this->actingAs($this->pemilik);

        $this->get(route('kondisi-fisik.index'))->assertOk();
        $this->get(route('kondisi-fisik.show', $kondisi))->assertOk();
        $this->get(route('penyakit.index'))->assertOk();
        $this->get(route('penyakit.show', $penyakit))->assertOk();
    }

    public function test_pemilik_tidak_dapat_mengubah_kondisi_fisik(): void
    {
        $kondisi = KondisiFisik::create(['id_kambing' => $this->kambing->id_kambing, 'id_user' => $this->pegawai->id_user, 'tanggal_cek' => today(),
            'berat_badan' => 30, 'nafsu_makan' => 'baik', 'suhu_tubuh' => 39]);

        $this->actingAs($this->pemilik);

        $this->get(route('kondisi-fisik.create'))->assertStatus(403);

        $this->post(route('kondisi-fisik.store'), [
            'id_kambing' => $this->kambing->id_kambing, 'tanggal_cek' => today()->subDay()->toDateString(),
            'berat_badan' => 31, 'nafsu_makan' => 'baik', 'suhu_tubuh' => 39,
        ])->assertStatus(403);

        $this->get(route('kondisi-fisik.edit', $kondisi))->assertStatus(403);

        $this->put(route('kondisi-fisik.update', $kondisi), [
            'id_kambing' => $this->kambing->id_kambing, 'tanggal_cek' => today()->toDateString(),
            'berat_badan' => 31, 'nafsu_makan' => 'sedang', 'suhu_tubuh' => 39.1,
        ])->assertStatus(403);

        $this->delete(route('kondisi-fisik.destroy', $kondisi))->assertStatus(403);
        $this->assertDatabaseHas('kondisi_fisik', ['id_kondisi' => $kondisi->id_kondisi]);
    }

    public function test_pemilik_tidak_dapat_mengubah_penyakit(): void
    {
        $penyakit = Penyakit::create(['id_kambing' => $this->kambing->id_kambing, 'id_user' => $this->pegawai->id_user, 'tanggal_sakit' => today(), 'gejala' => 'demam']);

        $this->actingAs($this->pemilik);

        $this->get(route('penyakit.create'))->assertStatus(403);

        $this->post(route('penyakit.store'), [
            'id_kambing' => $this->kambing->id_kambing, 'tanggal_sakit' => today()->toDateString(),
            'gejala' => 'lemas', 'status_akhir' => 'sakit',
        ])->assertStatus(403);

        $this->get(route('penyakit.edit', $penyakit))->assertStatus(403);

        $this->put(route('penyakit.update', $penyakit), [
            'id_kambing' => $this->kambing->id_kambing, 'tanggal_sakit' => today()->toDateString(),
            'gejala' => 'lemas', 'status_akhir' => 'sakit',
        ])->assertStatus(403);

        $this->patch(route('penyakit.sembuh', $penyakit))->assertStatus(403);
        $this->delete(route('penyakit.destroy', $penyakit))->assertStatus(403);
        $this->assertDatabaseHas('penyakit', ['id_penyakit' => $penyakit->id_penyakit]);
    }
}
