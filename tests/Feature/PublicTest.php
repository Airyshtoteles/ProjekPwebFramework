<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Pedagang;
use App\Models\KategoriDagangan;
use App\Models\SlotLapak;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_successfully()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Desa Pangkalan');
    }

    public function test_catalog_page_renders_successfully()
    {
        $kat = KategoriDagangan::create([
            'nama_kategori' => 'Kuliner',
            'is_active' => 1
        ]);

        $user = User::create([
            'username' => 'merchant1',
            'password' => 'password123',
            'nama_lengkap' => 'Merchant One',
            'role' => 'pedagang',
            'is_active' => 1
        ]);

        Pedagang::create([
            'user_id' => $user->id,
            'nama_usaha' => 'Lapak Bakso',
            'kategori_id' => $kat->id,
            'status' => 'aktif'
        ]);

        $response = $this->get('/catalog');
        $response->assertStatus(200);
        $response->assertSee('Lapak Bakso');
    }

    public function test_about_page_renders_successfully()
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('Tentang Kami');
    }

    public function test_slot_map_page_renders_successfully()
    {
        SlotLapak::create([
            'kode_slot' => 'A1',
            'lokasi_deskripsi' => 'Depan gerbang',
            'status' => 'tersedia'
        ]);

        $response = $this->get('/slot-map');
        $response->assertStatus(200);
        $response->assertSee('A1');
    }

    public function test_merchant_detail_page_renders_successfully()
    {
        $user = User::create([
            'username' => 'merchant1',
            'password' => 'password123',
            'nama_lengkap' => 'Merchant One',
            'role' => 'pedagang',
            'is_active' => 1
        ]);

        $pedagang = Pedagang::create([
            'user_id' => $user->id,
            'nama_usaha' => 'Lapak Bakso',
            'status' => 'aktif'
        ]);

        $response = $this->get('/merchant/' . $pedagang->id);
        $response->assertStatus(200);
        $response->assertSee('Lapak Bakso');
    }
}
