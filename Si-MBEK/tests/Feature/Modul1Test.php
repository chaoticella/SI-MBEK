<?php

namespace Tests\Feature;

use App\Models\Kandang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Modul1Test extends TestCase
{
    use RefreshDatabase;

    protected User $pemilik;
    protected User $pegawai;
    protected User $inactiveUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pemilik = User::create([
            'name' => 'Pemilik Utama',
            'email' => 'pemilik.test@simbek.com',
            'password' => Hash::make('password123'),
            'role' => 'pemilik',
            'status_aktif' => true,
        ]);

        $this->pegawai = User::create([
            'name' => 'Pegawai Lapangan',
            'email' => 'pegawai.test@simbek.com',
            'password' => Hash::make('password123'),
            'role' => 'pegawai',
            'status_aktif' => true,
        ]);

        $this->inactiveUser = User::create([
            'name' => 'User Nonaktif',
            'email' => 'nonaktif.test@simbek.com',
            'password' => Hash::make('password123'),
            'role' => 'pegawai',
            'status_aktif' => false,
        ]);
    }

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('SI-MBEK');
        $response->assertSee('Masuk ke Sistem');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $response = $this->post('/login', [
            'email' => 'pemilik.test@simbek.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->pemilik);
    }

    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        $response = $this->post('/login', [
            'email' => 'pemilik.test@simbek.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $response = $this->post('/login', [
            'email' => 'nonaktif.test@simbek.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $this->actingAs($this->pemilik);
        $response = $this->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_pemilik_can_access_users_management(): void
    {
        $this->actingAs($this->pemilik);
        $response = $this->get('/users');

        $response->assertStatus(200);
        $response->assertSee('Manajemen Pengguna');
    }

    public function test_pegawai_cannot_access_users_management(): void
    {
        $this->actingAs($this->pegawai);
        $response = $this->get('/users');

        $response->assertStatus(403);
    }

    public function test_pemilik_can_create_user(): void
    {
        $this->actingAs($this->pemilik);

        $response = $this->post('/users', [
            'name' => 'Pegawai Baru',
            'email' => 'baru@simbek.com',
            'role' => 'pegawai',
            'password' => 'password123',
            'status_aktif' => '1',
        ]);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('user', [
            'email' => 'baru@simbek.com',
            'role' => 'pegawai',
        ]);
    }

    public function test_pemilik_can_toggle_user_status(): void
    {
        $this->actingAs($this->pemilik);

        $this->patch("/users/{$this->pegawai->id_user}/toggle-status");
        $this->assertDatabaseHas('user', [
            'id_user' => $this->pegawai->id_user,
            'status_aktif' => false,
        ]);
    }

    public function test_pemilik_cannot_deactivate_or_delete_own_account(): void
    {
        $this->actingAs($this->pemilik);

        $responseToggle = $this->patch("/users/{$this->pemilik->id_user}/toggle-status");
        $responseToggle->assertSessionHas('error');

        $responseDelete = $this->delete("/users/{$this->pemilik->id_user}");
        $responseDelete->assertSessionHas('error');
    }

    public function test_both_roles_can_view_kandang_list(): void
    {
        Kandang::create([
            'blok_kandang' => 'Blok Uji 1',
            'kapasitas_maksimal' => 20,
            'kategori' => 'jantan',
        ]);

        // Pegawai can view
        $this->actingAs($this->pegawai);
        $responsePegawai = $this->get('/kandang');
        $responsePegawai->assertStatus(200);
        $responsePegawai->assertSee('Blok Uji 1');

        // Pemilik can view
        $this->actingAs($this->pemilik);
        $responsePemilik = $this->get('/kandang');
        $responsePemilik->assertStatus(200);
        $responsePemilik->assertSee('Blok Uji 1');
    }

    public function test_pemilik_can_create_kandang(): void
    {
        $this->actingAs($this->pemilik);

        $response = $this->post('/kandang', [
            'blok_kandang' => 'Blok 99',
            'kapasitas_maksimal' => 35,
            'kategori' => 'betina',
        ]);

        $response->assertRedirect('/kandang');
        $this->assertDatabaseHas('kandang', [
            'blok_kandang' => 'Blok 99',
            'kapasitas_maksimal' => 35,
            'kategori' => 'betina',
        ]);
    }

    public function test_kandang_form_validation_rejects_invalid_input(): void
    {
        $this->actingAs($this->pemilik);

        $response = $this->post('/kandang', [
            'blok_kandang' => '',
            'kapasitas_maksimal' => -5,
            'kategori' => 'invalid_category',
        ]);

        $response->assertSessionHasErrors(['blok_kandang', 'kapasitas_maksimal', 'kategori']);
    }

    public function test_pegawai_cannot_create_kandang(): void
    {
        $this->actingAs($this->pegawai);

        $response = $this->post('/kandang', [
            'blok_kandang' => 'Blok Ilegal',
            'kapasitas_maksimal' => 10,
            'kategori' => 'jantan',
        ]);

        $response->assertStatus(403);
    }

    public function test_pegawai_cannot_update_or_delete_kandang(): void
    {
        $kandang = Kandang::create([
            'blok_kandang' => 'Blok Terkunci',
            'kapasitas_maksimal' => 10,
            'kategori' => 'jantan',
        ]);

        $this->actingAs($this->pegawai);

        $this->put("/kandang/{$kandang->id_kandang}", [
            'blok_kandang' => 'Blok Diubah',
            'kapasitas_maksimal' => 25,
            'kategori' => 'betina',
        ])->assertStatus(403);

        $this->delete("/kandang/{$kandang->id_kandang}")->assertStatus(403);
        $this->assertDatabaseHas('kandang', ['id_kandang' => $kandang->id_kandang]);
    }

    public function test_pemilik_can_update_and_delete_kandang(): void
    {
        $kandang = Kandang::create([
            'blok_kandang' => 'Blok Update',
            'kapasitas_maksimal' => 10,
            'kategori' => 'jantan',
        ]);

        $this->actingAs($this->pemilik);

        $this->put("/kandang/{$kandang->id_kandang}", [
            'blok_kandang' => 'Blok Diperbarui',
            'kapasitas_maksimal' => 25,
            'kategori' => 'betina',
        ])->assertRedirect('/kandang');

        $this->assertDatabaseHas('kandang', [
            'id_kandang' => $kandang->id_kandang,
            'blok_kandang' => 'Blok Diperbarui',
            'kapasitas_maksimal' => 25,
            'kategori' => 'betina',
        ]);

        $this->delete("/kandang/{$kandang->id_kandang}")->assertRedirect('/kandang');
        $this->assertDatabaseMissing('kandang', ['id_kandang' => $kandang->id_kandang]);
    }
}
