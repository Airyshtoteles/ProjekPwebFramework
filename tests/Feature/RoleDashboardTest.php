<?php

namespace Tests\Feature;

use App\Models\Pedagang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_can_access_dashboard_and_pembayaran_pages()
    {
        $petugas = User::create([
            'username' => 'petugasuser',
            'email' => 'petugas@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Petugas User',
            'role' => 'petugas',
            'is_active' => 1,
        ]);

        $this->actingAs($petugas)->get('/petugas/dashboard')->assertStatus(200)->assertSee('Dashboard Petugas');
        $this->actingAs($petugas)->get('/petugas/pembayaran')->assertStatus(200)->assertSee('Daftar Pembayaran');
        $this->actingAs($petugas)->get('/petugas/laporan')->assertStatus(200)->assertSee('Laporan Pembayaran');
    }

    public function test_pedagang_can_access_dashboard_and_profile_pages()
    {
        $user = User::create([
            'username' => 'pedagangrole',
            'email' => 'pedagangrole@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Pedagang Role',
            'role' => 'pedagang',
            'is_active' => 1,
        ]);

        Pedagang::create([
            'user_id' => $user->id,
            'nama_usaha' => 'Warung Role Test',
            'status' => 'aktif',
        ]);

        $this->actingAs($user)->get('/pedagang/dashboard')->assertStatus(200)->assertSee('Dashboard Pedagang');
        $this->actingAs($user)->get('/pedagang/profil')->assertStatus(200)->assertSee('Profil Usaha');
        $this->actingAs($user)->get('/pedagang/slot')->assertStatus(200)->assertSee('Info Slot Lapak');
    }
}
