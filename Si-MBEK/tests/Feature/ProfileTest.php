<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    private User $pegawai;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->pegawai = User::factory()->pegawai()->create([
            'name' => 'Nama Awal',
            'email' => 'awal@simbek.com',
            'password' => 'password123',
        ]);
        $this->actingAs($this->pegawai);
    }

    public function test_pegawai_can_open_profile_page(): void
    {
        $this->get(route('profil.edit'))
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Nama Awal')
            ->assertSee('awal@simbek.com');
    }

    public function test_pemilik_can_open_profile_page(): void
    {
        $pemilik = User::factory()->pemilik()->create();

        $this->actingAs($pemilik)
            ->get(route('profil.edit'))
            ->assertOk()
            ->assertSee('Profil Saya');
    }

    public function test_user_can_update_own_name_and_email(): void
    {
        $this->put(route('profil.update'), [
            'name' => 'Nama Baru',
            'email' => 'baru@simbek.com',
        ])->assertRedirect(route('profil.edit'))->assertSessionHas('success');

        $this->assertDatabaseHas('user', [
            'id_user' => $this->pegawai->id_user,
            'name' => 'Nama Baru',
            'email' => 'baru@simbek.com',
        ]);
    }

    public function test_user_can_change_password_with_current_password(): void
    {
        $this->put(route('profil.update'), [
            'name' => $this->pegawai->name,
            'email' => $this->pegawai->email,
            'current_password' => 'password123',
            'password' => 'passwordBaru456',
            'password_confirmation' => 'passwordBaru456',
        ])->assertRedirect(route('profil.edit'))->assertSessionHas('success');

        $this->assertTrue(Hash::check('passwordBaru456', $this->pegawai->fresh()->password));
    }

    public function test_password_change_requires_correct_current_password(): void
    {
        $this->put(route('profil.update'), [
            'name' => $this->pegawai->name,
            'email' => $this->pegawai->email,
            'current_password' => 'salah',
            'password' => 'passwordBaru456',
            'password_confirmation' => 'passwordBaru456',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password123', $this->pegawai->fresh()->password));
    }

    public function test_email_must_be_unique_across_accounts(): void
    {
        User::factory()->pegawai()->create(['email' => 'dipakai@simbek.com']);

        $this->put(route('profil.update'), [
            'name' => $this->pegawai->name,
            'email' => 'dipakai@simbek.com',
        ])->assertSessionHasErrors('email');
    }

    public function test_user_cannot_escalate_own_role_via_profile_form(): void
    {
        $this->put(route('profil.update'), [
            'name' => $this->pegawai->name,
            'email' => $this->pegawai->email,
            'role' => 'pemilik',
        ])->assertRedirect(route('profil.edit'));

        $this->assertSame('pegawai', $this->pegawai->fresh()->role);
    }

    public function test_guest_cannot_access_profile(): void
    {
        auth()->logout();

        $this->get(route('profil.edit'))->assertRedirect(route('login'));
    }
}
