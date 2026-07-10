<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders_successfully()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Login');
    }

    public function test_login_succeeds_with_correct_credentials()
    {
        $user = User::create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Test User',
            'role' => 'pedagang',
            'is_active' => 1
        ]);

        // Also create associated merchant so it doesn't trigger pending approval
        \App\Models\Pedagang::create([
            'user_id' => $user->id,
            'nama_usaha' => 'Test Usaha',
            'status' => 'aktif'
        ]);

        $response = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'password123'
        ]);

        $response->assertRedirect('/pedagang/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_incorrect_credentials()
    {
        User::create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Test User',
            'role' => 'pedagang',
            'is_active' => 1
        ]);

        $response = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'wrongpassword'
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_registration_page_renders_successfully()
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Daftar Pedagang');
    }

    public function test_registration_succeeds_with_valid_data()
    {
        \App\Models\KategoriDagangan::create([
            'nama_kategori' => 'Makanan',
            'deskripsi' => 'Kuliner',
            'is_active' => 1
        ]);

        $response = $this->post('/register', [
            'username' => 'newmerchant',
            'email' => 'merchant@example.com',
            'password' => 'password123',
            'confirm_password' => 'password123',
            'nama_lengkap' => 'New Merchant',
            'nama_usaha' => 'Lapak Baru',
            'kategori_id' => 1,
            'no_whatsapp' => '081234567890',
            'alamat' => 'Bandung'
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'username' => 'newmerchant',
            'role' => 'pedagang'
        ]);

        $this->assertDatabaseHas('pedagang', [
            'nama_usaha' => 'Lapak Baru',
            'status' => 'menunggu'
        ]);
    }

    public function test_registration_validation_fails()
    {
        $response = $this->post('/register', [
            'username' => '',
            'email' => 'invalid-email',
            'password' => '123',
            'confirm_password' => '456',
            'nama_lengkap' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_logout_invalidates_session()
    {
        $user = User::create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Test User',
            'role' => 'pedagang',
            'is_active' => 1
        ]);

        $response = $this->actingAs($user)->get('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }
}
