<?php

namespace Tests\Feature;

use App\Models\Kambing;
use App\Models\Kandang;
use App\Models\Perkawinan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Modul2Test extends TestCase
{
    use RefreshDatabase;

    private User $pemilik;
    private User $pegawai;
    private Kandang $kandang;
    private Kambing $jantan;
    private Kambing $betina;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->pemilik = User::factory()->pemilik()->create();
        $this->pegawai = User::factory()->pegawai()->create();

        $this->kandang = Kandang::create([
            'blok_kandang' => 'Blok A',
            'kapasitas_maksimal' => 20,
            'kategori' => 'betina',
        ]);

        $this->jantan = Kambing::create([
            'id_kandang' => $this->kandang->id_kandang,
            'jenis_ras' => 'Boer',
            'jenis_kelamin' => 'jantan',
            'tanggal_lahir' => '2023-01-01',
            'status_ternak' => 'indukan',
            'status_aktif' => true,
        ]);

        $this->betina = Kambing::create([
            'id_kandang' => $this->kandang->id_kandang,
            'jenis_ras' => 'Etawa',
            'jenis_kelamin' => 'betina',
            'tanggal_lahir' => '2023-02-01',
            'status_ternak' => 'indukan',
            'status_aktif' => true,
        ]);
    }

    /* ------------------------------ Kambing ------------------------------ */

    public function test_both_roles_can_view_kambing_list_and_detail(): void
    {
        foreach ([$this->pemilik, $this->pegawai] as $user) {
            $this->actingAs($user);

            $this->get(route('kambing.index'))->assertOk()->assertSee('Etawa');
            $this->get(route('kambing.show', $this->betina->id_kambing))->assertOk();
        }
    }

    public function test_pegawai_can_create_kambing(): void
    {
        $this->actingAs($this->pegawai);

        $this->post(route('kambing.store'), [
            'id_kandang' => $this->kandang->id_kandang,
            'jenis_ras' => 'Kacang',
            'jenis_kelamin' => 'betina',
            'tanggal_lahir' => '2024-05-10',
            'status_ternak' => 'anakan',
        ])->assertRedirect(route('kambing.index'))->assertSessionHas('success');

        $this->assertDatabaseHas('kambing', [
            'id_kandang' => $this->kandang->id_kandang,
            'jenis_ras' => 'Kacang',
            'jenis_kelamin' => 'betina',
            'status_ternak' => 'anakan',
        ]);
    }

    public function test_kambing_validation_rejects_invalid_input(): void
    {
        $this->actingAs($this->pegawai);

        $this->post(route('kambing.store'), [
            'id_kandang' => 999999,
            'jenis_ras' => '',
            'jenis_kelamin' => 'invalid',
            'tanggal_lahir' => now()->addYear()->toDateString(),
            'status_ternak' => 'invalid',
        ])->assertSessionHasErrors([
            'id_kandang',
            'jenis_ras',
            'jenis_kelamin',
            'tanggal_lahir',
            'status_ternak',
        ]);
    }

    public function test_pemilik_can_create_update_and_delete_kambing(): void
    {
        $this->actingAs($this->pemilik);

        $this->get(route('kambing.create'))->assertOk();

        $this->post(route('kambing.store'), [
            'id_kandang' => $this->kandang->id_kandang,
            'jenis_ras' => 'Ilegal',
            'jenis_kelamin' => 'jantan',
            'tanggal_lahir' => '2024-01-01',
            'status_ternak' => 'indukan',
        ])->assertRedirect(route('kambing.index'));

        $this->put(route('kambing.update', $this->jantan->id_kambing), [
            'id_kandang' => $this->kandang->id_kandang,
            'jenis_ras' => 'Diubah',
            'jenis_kelamin' => 'jantan',
            'tanggal_lahir' => '2023-01-01',
            'status_ternak' => 'indukan',
        ])->assertRedirect(route('kambing.index'));

        $this->assertDatabaseHas('kambing', [
            'id_kambing' => $this->jantan->id_kambing,
            'jenis_ras' => 'Diubah',
        ]);

        $this->delete(route('kambing.destroy', $this->jantan->id_kambing))
            ->assertRedirect(route('kambing.index'));

        $this->assertDatabaseMissing('kambing', ['id_kambing' => $this->jantan->id_kambing]);
    }

    public function test_pegawai_can_update_but_cannot_delete_kambing(): void
    {
        $this->actingAs($this->pegawai);

        $this->put(route('kambing.update', $this->betina->id_kambing), [
            'id_kandang' => $this->kandang->id_kandang,
            'jenis_ras' => 'Etawa Super',
            'jenis_kelamin' => 'betina',
            'tanggal_lahir' => '2023-02-01',
            'status_ternak' => 'anakan',
        ])->assertRedirect(route('kambing.index'));

        $this->assertDatabaseHas('kambing', [
            'id_kambing' => $this->betina->id_kambing,
            'jenis_ras' => 'Etawa Super',
            'status_ternak' => 'anakan',
        ]);

        $this->delete(route('kambing.destroy', $this->betina->id_kambing))->assertStatus(403);

        $this->assertDatabaseHas('kambing', ['id_kambing' => $this->betina->id_kambing]);
    }

    /* ---------------------------- Perkawinan ---------------------------- */

    public function test_both_roles_can_view_perkawinan_list_and_detail(): void
    {
        $perkawinan = Perkawinan::create([
            'id_pejantan' => $this->jantan->id_kambing,
            'id_betina' => $this->betina->id_kambing,
            'id_user' => $this->pegawai->id_user,
            'tanggal_kawin' => now()->subMonths(5)->toDateString(),
            'tanggal_melahirkan' => now()->subDays(10)->toDateString(),
            'litter_size' => 2,
        ]);

        foreach ([$this->pemilik, $this->pegawai] as $user) {
            $this->actingAs($user);

            $this->get(route('perkawinan.index'))->assertOk();
            $this->get(route('perkawinan.show', $perkawinan->id_perkawinan))->assertOk();
        }
    }

    public function test_pegawai_can_create_update_and_delete_perkawinan(): void
    {
        $this->actingAs($this->pegawai);

        $this->post(route('perkawinan.store'), [
            'id_pejantan' => $this->jantan->id_kambing,
            'id_betina' => $this->betina->id_kambing,
            'tanggal_kawin' => now()->subMonths(5)->toDateString(),
            'tanggal_melahirkan' => now()->subDays(5)->toDateString(),
            'litter_size' => 3,
        ])->assertRedirect(route('perkawinan.index'))->assertSessionHas('success');

        $perkawinan = Perkawinan::firstOrFail();

        $this->assertDatabaseHas('perkawinan', [
            'id_perkawinan' => $perkawinan->id_perkawinan,
            'id_pejantan' => $this->jantan->id_kambing,
            'id_betina' => $this->betina->id_kambing,
            'id_user' => $this->pegawai->id_user,
            'litter_size' => 3,
        ]);

        $this->put(route('perkawinan.update', $perkawinan->id_perkawinan), [
            'id_pejantan' => $this->jantan->id_kambing,
            'id_betina' => $this->betina->id_kambing,
            'tanggal_kawin' => now()->subMonths(5)->toDateString(),
            'tanggal_melahirkan' => now()->subDays(4)->toDateString(),
            'litter_size' => 4,
        ])->assertRedirect(route('perkawinan.index'));

        $this->assertDatabaseHas('perkawinan', [
            'id_perkawinan' => $perkawinan->id_perkawinan,
            'litter_size' => 4,
        ]);

        $this->delete(route('perkawinan.destroy', $perkawinan->id_perkawinan))
            ->assertRedirect(route('perkawinan.index'));

        $this->assertDatabaseMissing('perkawinan', ['id_perkawinan' => $perkawinan->id_perkawinan]);
    }

    public function test_pejantan_must_be_male_and_betina_must_be_female(): void
    {
        $this->actingAs($this->pegawai);

        $response = $this->post(route('perkawinan.store'), [
            'id_pejantan' => $this->betina->id_kambing,
            'id_betina' => $this->jantan->id_kambing,
            'tanggal_kawin' => now()->subMonths(2)->toDateString(),
        ]);

        $response->assertSessionHasErrors(['id_pejantan', 'id_betina']);
        $this->assertDatabaseCount('perkawinan', 0);
    }

    public function test_perkawinan_requires_litter_size_when_birth_date_is_filled(): void
    {
        $this->actingAs($this->pegawai);

        $this->post(route('perkawinan.store'), [
            'id_pejantan' => $this->jantan->id_kambing,
            'id_betina' => $this->betina->id_kambing,
            'tanggal_kawin' => now()->subMonths(3)->toDateString(),
            'tanggal_melahirkan' => now()->subDays(3)->toDateString(),
        ])->assertSessionHasErrors(['litter_size']);
    }

    public function test_pemilik_cannot_create_update_or_delete_perkawinan(): void
    {
        $perkawinan = Perkawinan::create([
            'id_pejantan' => $this->jantan->id_kambing,
            'id_betina' => $this->betina->id_kambing,
            'id_user' => $this->pegawai->id_user,
            'tanggal_kawin' => now()->subMonths(4)->toDateString(),
        ]);

        $this->actingAs($this->pemilik);

        $this->get(route('perkawinan.create'))->assertStatus(403);

        $this->post(route('perkawinan.store'), [
            'id_pejantan' => $this->jantan->id_kambing,
            'id_betina' => $this->betina->id_kambing,
            'tanggal_kawin' => now()->toDateString(),
        ])->assertStatus(403);

        $this->put(route('perkawinan.update', $perkawinan->id_perkawinan), [
            'id_pejantan' => $this->jantan->id_kambing,
            'id_betina' => $this->betina->id_kambing,
            'tanggal_kawin' => now()->subMonths(4)->toDateString(),
            'litter_size' => 5,
        ])->assertStatus(403);

        $this->delete(route('perkawinan.destroy', $perkawinan->id_perkawinan))->assertStatus(403);

        $this->assertDatabaseHas('perkawinan', [
            'id_perkawinan' => $perkawinan->id_perkawinan,
            'litter_size' => null,
        ]);
    }

    public function test_pemilik_can_filter_kambing_data(): void
    {
        $kandangLain = Kandang::create([
            'blok_kandang' => 'Blok B',
            'kapasitas_maksimal' => 15,
            'kategori' => 'betina',
        ]);

        $anakan = Kambing::create([
            'id_kandang' => $kandangLain->id_kandang,
            'jenis_ras' => 'Kacang',
            'jenis_kelamin' => 'betina',
            'tanggal_lahir' => '2025-01-01',
            'status_ternak' => 'anakan',
            'status_aktif' => true,
        ]);

        $this->actingAs($this->pemilik);

        $this->get(route('kambing.index', ['jenis_kelamin' => 'jantan']))
            ->assertOk()
            ->assertViewHas('kambing', fn ($data) => $data->total() === 1
                && $data->first()->id_kambing === $this->jantan->id_kambing);

        $this->get(route('kambing.index', ['status_ternak' => 'anakan']))
            ->assertOk()
            ->assertViewHas('kambing', fn ($data) => $data->total() === 1
                && $data->first()->id_kambing === $anakan->id_kambing);

        $this->get(route('kambing.index', ['search' => 'Kacang']))
            ->assertOk()
            ->assertViewHas('kambing', fn ($data) => $data->total() === 1
                && $data->first()->id_kambing === $anakan->id_kambing);

        $this->get(route('kambing.index', ['kandang' => $kandangLain->id_kandang]))
            ->assertOk()
            ->assertViewHas('kambing', fn ($data) => $data->total() === 1
                && $data->first()->id_kambing === $anakan->id_kambing);
    }

    public function test_pemilik_can_filter_perkawinan_data(): void
    {
        $betinaLain = Kambing::create([
            'id_kandang' => $this->kandang->id_kandang,
            'jenis_ras' => 'Kacang',
            'jenis_kelamin' => 'betina',
            'tanggal_lahir' => '2023-03-01',
            'status_ternak' => 'indukan',
            'status_aktif' => true,
        ]);

        $sudah = Perkawinan::create([
            'id_pejantan' => $this->jantan->id_kambing,
            'id_betina' => $this->betina->id_kambing,
            'id_user' => $this->pegawai->id_user,
            'tanggal_kawin' => now()->subDays(60)->toDateString(),
            'tanggal_melahirkan' => now()->subDays(10)->toDateString(),
            'litter_size' => 2,
        ]);

        $menunggu = Perkawinan::create([
            'id_pejantan' => $this->jantan->id_kambing,
            'id_betina' => $betinaLain->id_kambing,
            'id_user' => $this->pegawai->id_user,
            'tanggal_kawin' => now()->subDays(10)->toDateString(),
        ]);

        $this->actingAs($this->pemilik);

        $this->get(route('perkawinan.index', ['status' => 'menunggu']))
            ->assertOk()
            ->assertViewHas('perkawinan', fn ($data) => $data->total() === 1
                && $data->first()->id_perkawinan === $menunggu->id_perkawinan);

        $this->get(route('perkawinan.index', ['id_betina' => $betinaLain->id_kambing]))
            ->assertOk()
            ->assertViewHas('perkawinan', fn ($data) => $data->total() === 1
                && $data->first()->id_perkawinan === $menunggu->id_perkawinan);

        $this->get(route('perkawinan.index', ['search' => 'Kacang']))
            ->assertOk()
            ->assertViewHas('perkawinan', fn ($data) => $data->total() === 1
                && $data->first()->id_perkawinan === $menunggu->id_perkawinan);

        $this->get(route('perkawinan.index', ['dari' => now()->subDays(20)->toDateString()]))
            ->assertOk()
            ->assertViewHas('perkawinan', fn ($data) => $data->total() === 1
                && $data->first()->id_perkawinan === $menunggu->id_perkawinan);

        $this->get(route('perkawinan.index', ['status' => 'sudah']))
            ->assertOk()
            ->assertViewHas('perkawinan', fn ($data) => $data->total() === 1
                && $data->first()->id_perkawinan === $sudah->id_perkawinan);
    }
}
