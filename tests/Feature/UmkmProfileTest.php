<?php

namespace Tests\Feature;

use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UmkmProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_umkm_can_create_profile_without_image(): void
    {
        $user = User::forceCreate([
            'name' => 'UMKM Test',
            'email' => 'umkm@example.com',
            'password' => bcrypt('password'),
            'role' => 'umkm',
        ]);

        $response = $this->actingAs($user)->put(route('umkm.profil.update'), [
            'nama_usaha' => 'Stand Maju',
            'kategori' => ['Kuliner', 'Fashion'],
            'alamat' => 'Jl. Merdeka',
            'deskripsi' => 'Usaha contoh',
        ]);

        $response->assertRedirect(route('umkm.dashboard'));

        $this->assertDatabaseHas('umkms', [
            'user_id' => $user->id,
            'nama_usaha' => 'Stand Maju',
            'kategori' => 'Kuliner, Fashion',
            'alamat' => 'Jl. Merdeka',
            'status' => 'pending',
            'gambar' => null,
        ]);
    }

    public function test_profile_form_displays_saved_name(): void
    {
        $user = User::forceCreate([
            'name' => 'UMKM Test',
            'email' => 'umkm@example.com',
            'password' => bcrypt('password'),
            'role' => 'umkm',
        ]);

        Umkm::create([
            'user_id' => $user->id,
            'nama_usaha' => 'Stand Simpan',
            'kategori' => 'Kriya',
            'alamat' => 'Jl. Test',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($user)->get(route('umkm.profil'));

        $response->assertOk();
        $response->assertSee('value="Stand Simpan"', false);
    }
}
