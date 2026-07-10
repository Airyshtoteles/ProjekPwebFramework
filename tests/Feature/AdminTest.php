<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Pedagang;
use App\Models\KategoriDagangan;
use App\Models\SlotLapak;
use App\Models\Pembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'username' => 'adminuser',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Admin User',
            'role' => 'admin',
            'is_active' => 1
        ]);
    }

    public function test_guest_cannot_access_admin_dashboard()
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_pedagang_cannot_access_admin_dashboard()
    {
        $pedagangUser = User::create([
            'username' => 'pedaganguser',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Merchant',
            'role' => 'pedagang',
            'is_active' => 1
        ]);

        $response = $this->actingAs($pedagangUser)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_admin_can_access_dashboard()
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Pedagang Aktif');
    }

    public function test_admin_can_view_pedagang_list()
    {
        $response = $this->actingAs($this->admin)->get('/admin/pedagang');
        $response->assertStatus(200);
    }

    public function test_admin_can_approve_pedagang()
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

        $response = $this->actingAs($this->admin)->post('/admin/pedagang/' . $pedagang->id . '/approve', [
            'new_status' => 'aktif'
        ]);

        $response->assertRedirect('/admin/pedagang');
        $this->assertEquals('aktif', $pedagang->fresh()->status);
    }

    public function test_admin_can_crud_slot()
    {
        // 1. Create
        $response = $this->actingAs($this->admin)->post('/admin/slot', [
            'kode_slot' => 'B5',
            'lokasi_deskripsi' => 'Area Barat',
            'ukuran' => '3x3',
            'harga_harian' => 15000,
            'status' => 'tersedia'
        ]);

        $response->assertRedirect('/admin/slot');
        $this->assertDatabaseHas('slot_lapak', ['kode_slot' => 'B5']);

        $slot = SlotLapak::where('kode_slot', 'B5')->first();

        // 2. Edit/Update
        $response = $this->actingAs($this->admin)->post('/admin/slot/' . $slot->id . '/update', [
            'kode_slot' => 'B5-Updated',
            'lokasi_deskripsi' => 'Area Barat 2',
            'ukuran' => '3x4',
            'harga_harian' => 20000,
            'status' => 'perbaikan'
        ]);

        $response->assertRedirect('/admin/slot');
        $this->assertEquals('B5-Updated', $slot->fresh()->kode_slot);

        // 3. Delete
        $response = $this->actingAs($this->admin)->post('/admin/slot/' . $slot->id . '/delete');
        $response->assertRedirect('/admin/slot');
        $this->assertDatabaseMissing('slot_lapak', ['id' => $slot->id]);
    }

    public function test_admin_can_assign_slot()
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

        $response = $this->actingAs($this->admin)->post('/admin/slot/' . $slot->id . '/assign', [
            'pedagang_id' => $pedagang->id
        ]);

        $response->assertRedirect('/admin/slot');
        $this->assertEquals($pedagang->id, $slot->fresh()->pedagang_id);
        $this->assertEquals('terisi', $slot->fresh()->status);
    }

    public function test_admin_can_crud_kategori()
    {
        // 1. Create
        $response = $this->actingAs($this->admin)->post('/admin/kategori', [
            'nama_kategori' => 'Jasa',
            'deskripsi' => 'Layanan',
            'urutan' => 1,
            'is_active' => 1
        ]);

        $response->assertRedirect('/admin/kategori');
        $this->assertDatabaseHas('kategori_dagangan', ['nama_kategori' => 'Jasa']);

        $kat = KategoriDagangan::where('nama_kategori', 'Jasa')->first();

        // 2. Delete
        $response = $this->actingAs($this->admin)->post('/admin/kategori/' . $kat->id . '/delete');
        $response->assertRedirect('/admin/kategori');
        $this->assertDatabaseMissing('kategori_dagangan', ['id' => $kat->id]);
    }

    public function test_admin_can_verify_pembayaran()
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

        $response = $this->actingAs($this->admin)->post('/admin/pembayaran/' . $pembayaran->id . '/verify');
        $response->assertRedirect('/admin/pembayaran');
        $this->assertEquals('lunas', $pembayaran->fresh()->status);
    }
}
