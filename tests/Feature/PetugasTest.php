<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Pedagang;
use App\Models\SlotLapak;
use App\Models\Pembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PetugasTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->petugas = User::create([
            'username' => 'petugasuser',
            'email' => 'petugas@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Petugas User',
            'role' => 'petugas',
            'is_active' => 1
        ]);
    }

    public function test_guest_cannot_access_petugas_dashboard()
    {
        $response = $this->get('/petugas/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_pedagang_cannot_access_petugas_dashboard()
    {
        $pedagangUser = User::create([
            'username' => 'pedaganguser',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Merchant',
            'role' => 'pedagang',
            'is_active' => 1
        ]);

        $response = $this->actingAs($pedagangUser)->get('/petugas/dashboard');
        $response->assertStatus(403);
    }

    public function test_petugas_can_access_dashboard()
    {
        $response = $this->actingAs($this->petugas)->get('/petugas/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Pembayaran Terbaru');
    }

    public function test_petugas_can_approve_pedagang()
    {
        $user = User::create([
            'username' => 'merchantnew',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Merchant New',
            'role' => 'pedagang',
            'is_active' => 1
        ]);

        $pedagang = Pedagang::create([
            'user_id' => $user->id,
            'nama_usaha' => 'Lapak Baru',
            'status' => 'menunggu'
        ]);

        $response = $this->actingAs($this->petugas)->post('/petugas/pedagang/' . $pedagang->id . '/approve', [
            'new_status' => 'aktif'
        ]);

        $response->assertRedirect('/petugas/pedagang/' . $pedagang->id);
        $this->assertEquals('aktif', $pedagang->fresh()->status);
    }

    public function test_petugas_can_assign_slot()
    {
        $slot = SlotLapak::create([
            'kode_slot' => 'C1',
            'status' => 'tersedia'
        ]);

        $user = User::create([
            'username' => 'merchantnew',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Merchant New',
            'role' => 'pedagang',
            'is_active' => 1
        ]);

        $pedagang = Pedagang::create([
            'user_id' => $user->id,
            'nama_usaha' => 'Lapak Baru',
            'status' => 'aktif'
        ]);

        $response = $this->actingAs($this->petugas)->post('/petugas/slot/' . $slot->id . '/assign', [
            'action' => 'assign',
            'pedagang_id' => $pedagang->id
        ]);

        $response->assertRedirect('/petugas/slot/' . $slot->id . '/assign');
        $this->assertEquals($pedagang->id, $slot->fresh()->pedagang_id);
        $this->assertEquals('terisi', $slot->fresh()->status);
    }

    public function test_petugas_can_verify_pembayaran()
    {
        $user = User::create([
            'username' => 'merchantnew',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Merchant New',
            'role' => 'pedagang',
            'is_active' => 1
        ]);

        $pedagang = Pedagang::create([
            'user_id' => $user->id,
            'nama_usaha' => 'Lapak Baru',
            'status' => 'aktif'
        ]);

        $slot = SlotLapak::create([
            'kode_slot' => 'D1',
            'pedagang_id' => $pedagang->id,
            'status' => 'terisi'
        ]);

        $pembayaran = Pembayaran::create([
            'kode_pembayaran' => 'PAY-001',
            'pedagang_id' => $pedagang->id,
            'slot_id' => $slot->id,
            'periode_tipe' => 'bulanan',
            'tanggal_bayar' => now()->toDateString(),
            'periode_mulai' => now()->toDateString(),
            'periode_selesai' => now()->addMonth()->toDateString(),
            'jumlah_bayar' => 300000,
            'metode_bayar' => 'transfer',
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->petugas)->post('/petugas/pembayaran/' . $pembayaran->id . '/verify');
        $response->assertRedirect('/petugas/pembayaran/' . $pembayaran->id);
        $this->assertEquals('lunas', $pembayaran->fresh()->status);
    }
}
