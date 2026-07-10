<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Pedagang;
use App\Models\KategoriDagangan;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function login()
    {
        return view('auth.login', [
            'page_title' => 'Login'
        ]);
    }

    /**
     * Handle login process.
     */
    public function loginProcess(Request $request)
    {
        $username = trim($request->input('username', ''));
        $password = $request->input('password', '');

        if (empty($username) || empty($password)) {
            return redirect()->route('login')
                ->withInput($request->only('username'))
                ->with('error', 'Username dan password wajib diisi.');
        }

        $user = User::where('username', $username)->first();

        if (!$user || !$user->is_active) {
            log_activity('login_gagal', 'auth', null, 'Username tidak ditemukan atau dinonaktifkan: ' . $username);
            return redirect()->route('login')
                ->withInput($request->only('username'))
                ->with('error', 'Username atau password salah.');
        }

        if (!Hash::check($password, $user->password)) {
            log_activity('login_gagal', 'auth', $user->id, 'Password salah untuk: ' . $username);
            return redirect()->route('login')
                ->withInput($request->only('username'))
                ->with('error', 'Username atau password salah.');
        }

        // Check if pedagang account is pending approval
        if ($user->role === 'pedagang') {
            $pedagang = $user->pedagang;
            if ($pedagang && $pedagang->status === 'menunggu') {
                return redirect()->route('login')
                    ->withInput($request->only('username'))
                    ->with('warning', 'Akun Anda belum disetujui oleh admin. Silakan tunggu konfirmasi.');
            }
        }

        // Successful login
        Auth::login($user);
        $request->session()->regenerate();

        // Update last login
        $user->update([
            'last_login' => now()
        ]);

        log_activity('login', 'auth', $user->id, 'Login berhasil sebagai ' . $user->role);

        $dashboardRoute = match($user->role) {
            'admin'    => 'admin.dashboard',
            'petugas'  => 'petugas.dashboard',
            'pedagang' => 'pedagang.dashboard',
            default    => 'landing',
        };

        return redirect()->intended(route($dashboardRoute))
            ->with('success', 'Selamat datang, ' . $user->nama_lengkap . '!');
    }

    /**
     * Show the registration form.
     */
    public function register()
    {
        $kategori_list = KategoriDagangan::where('is_active', 1)
            ->orderBy('urutan')
            ->get();

        return view('auth.register', [
            'page_title' => 'Daftar Pedagang',
            'kategori_list' => $kategori_list
        ]);
    }

    /**
     * Handle registration process.
     */
    public function registerProcess(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required',
            'username' => ['required', 'min:4', 'regex:/^[a-zA-Z0-9_]+$/', 'unique:users,username'],
            'password' => 'required|min:6',
            'confirm_password' => 'required|same:password',
            'nama_usaha' => 'required',
            'no_whatsapp' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'deskripsi_usaha' => 'nullable|string',
            'kategori_id' => 'nullable|exists:kategori_dagangan,id'
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 4 karakter.',
            'username.regex' => 'Username hanya boleh huruf, angka, dan underscore.',
            'username.unique' => 'Username sudah digunakan. Silakan pilih username lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'confirm_password.required' => 'Konfirmasi password wajib diisi.',
            'confirm_password.same' => 'Konfirmasi password tidak cocok.',
            'nama_usaha.required' => 'Nama usaha wajib diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
            'kategori_id.exists' => 'Kategori dagangan yang dipilih tidak valid.'
        ]);

        if ($validator->fails()) {
            $errorString = implode('<br>', $validator->errors()->all());
            return redirect()->back()
                ->withInput()
                ->with('error', $errorString);
        }

        try {
            DB::beginTransaction();

            // Create User
            $user = User::create([
                'username' => trim($request->input('username')),
                'password' => Hash::make($request->input('password')),
                'nama_lengkap' => trim($request->input('nama_lengkap')),
                'no_hp' => trim($request->input('no_whatsapp')),
                'role' => 'pedagang',
                'is_active' => 1
            ]);

            // Create Pedagang
            $pedagang = Pedagang::create([
                'user_id' => $user->id,
                'nama_usaha' => trim($request->input('nama_usaha')),
                'kategori_id' => $request->filled('kategori_id') ? (int)$request->input('kategori_id') : null,
                'no_whatsapp' => trim($request->input('no_whatsapp')),
                'deskripsi_usaha' => trim($request->input('deskripsi_usaha', '')),
                'status' => 'menunggu',
                'tanggal_bergabung' => now()->toDateString()
            ]);

            DB::commit();

            log_activity('register', 'auth', $user->id, 'Pendaftaran pedagang baru: ' . $pedagang->nama_usaha);

            // Notify all admins
            $admins = User::where('role', 'admin')->where('is_active', 1)->get();
            foreach ($admins as $admin) {
                create_notification(
                    $admin->id,
                    'Pendaftaran Pedagang Baru',
                    'Pedagang "' . $pedagang->nama_usaha . '" mendaftar dan menunggu persetujuan.',
                    'info',
                    route('admin.pedagang.index')
                );
            }

            return redirect()->route('login')
                ->with('success', 'Pendaftaran berhasil! Akun Anda akan diverifikasi oleh admin. Silakan tunggu konfirmasi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.');
        }
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            log_activity('logout', 'auth', Auth::id(), 'Logout');
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Show the change password form.
     */
    public function changePassword()
    {
        $role = Auth::user()->role;
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route($role . '.dashboard')],
            ['label' => 'Ubah Password']
        ];

        return view('auth.change_password', [
            'page_title' => 'Ubah Password',
            'breadcrumb' => $breadcrumb
        ]);
    }

    /**
     * Handle change password process.
     */
    public function changePasswordProcess(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|same:new_password',
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 6 karakter.',
            'confirm_password.required' => 'Konfirmasi password baru wajib diisi.',
            'confirm_password.same' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->with('error', implode('<br>', $validator->errors()->all()));
        }

        $user = Auth::user();

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return redirect()->back()
                ->with('error', 'Password lama salah.');
        }

        $user->update([
            'password' => Hash::make($request->input('new_password'))
        ]);

        log_activity('update', 'auth', $user->id, 'Mengubah password');

        $dashboardRoute = match($user->role) {
            'admin'    => 'admin.dashboard',
            'petugas'  => 'petugas.dashboard',
            'pedagang' => 'pedagang.dashboard',
            default    => 'landing',
        };

        return redirect()->route($dashboardRoute)
            ->with('success', 'Password berhasil diubah.');
    }
}
