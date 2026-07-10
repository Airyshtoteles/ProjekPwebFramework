<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Pedagang;
use App\Models\SlotLapak;
use App\Models\Pembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PedagangTest extends TestCase
{
    use RefreshDatabase;

    private User $pedagangUser;
    private Pedagang $pedagang;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pedagangUser = User::create([
            'username' => 'merchantuser',
            'email' => 'merchant@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Merchant User',
            'role' => 'pedagang',
            'is_active' => 1
        ]);

        $this->pedagang = Pedagang::create([
            'user_id' => $this->pedagangUser->id,
            'nama_usaha' => 'Lapak Testing',
            'status' => 'aktif'
        ]);
    }

    public function test_guest_cannot_access_pedagang_dashboard()
    {
        $response = $this->get('/pedagang/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_cannot_access_pedagang_dashboard()
    {
        $adminUser = User::create([
            'username' => 'adminuser',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Admin',
            'role' => 'admin',
            'is_active' => 1
        ]);

        $response = $this->actingAs($adminUser)->get('/pedagang/dashboard');
        $response->assertStatus(403);
    }

    public function test_pedagang_can_access_dashboard()
    {
        $response = $this->actingAs($this->pedagangUser)->get('/pedagang/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Lapak Testing');
    }

    public function test_pedagang_can_update_profile()
    {
        $response = $this->actingAs($this->pedagangUser)->post('/pedagang/profil', [
            'nama_usaha' => 'Lapak Testing Updated',
            'no_whatsapp' => '081234567899',
            'alamat' => 'Alamat Baru'
        ]);

        $response->assertRedirect('/pedagang/profil');
        $this->assertEquals('Lapak Testing Updated', $this->pedagang->fresh()->nama_usaha);
    }

    public function test_pedagang_can_submit_payment()
    {
        $slot = SlotLapak::create([
            'kode_slot' => 'E1',
            'pedagang_id' => $this->pedagang->id,
            'status' => 'terisi',
            'harga_harian' => 15000
        ]);

        $response = $this->actingAs($this->pedagangUser)->post('/pedagang/pembayaran/bayar', [
            'periode_tipe' => 'harian',
            'tanggal_bayar' => now()->toDateString(),
            'periode_mulai' => now()->toDateString(),
            'periode_selesai' => now()->addDay()->toDateString(),
            'jumlah_bayar' => 15000,
            'metode_bayar' => 'tunai',
            'bukti_bayar' => \Illuminate\Http\UploadedFile::fake()->image('bukti.jpg')
        ]);

        $pembayaran = Pembayaran::first();
        $response->assertRedirect('/pedagang/pembayaran/' . $pembayaran->id);
        $this->assertDatabaseHas('pembayaran', [
            'pedagang_id' => $this->pedagang->id,
            'jumlah_bayar' => 15000,
            'status' => 'pending'
        ]);
    }
}
