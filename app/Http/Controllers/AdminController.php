<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pedagang;
use App\Models\SlotLapak;
use App\Models\KategoriDagangan;
use App\Models\Pembayaran;
use App\Models\LogAktivitas;
use App\Models\Pengumuman;
use App\Models\Pengaturan;
use App\Models\GaleriPedagang;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function dashboard()
    {
        $page_title = 'Dashboard Admin';
        $breadcrumb = [['label' => 'Dashboard']];

        $pedagang_aktif = Pedagang::where('status', 'aktif')->count();
        $total_slot = SlotLapak::count();
        $slot_terisi = SlotLapak::where('status', 'terisi')->count();
        $persen_terisi = $total_slot > 0 ? round(($slot_terisi / $total_slot) * 100) : 0;

        $pendapatan_bulan = Pembayaran::where('status', 'lunas')
            ->whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('jumlah_bayar');

        $pending_pedagang = Pedagang::where('status', 'menunggu')->count();
        $pending_payment = Pembayaran::where('status', 'pending')->count();

        // Monthly Income Chart (Last 6 months)
        $chart_data = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = now()->subMonths($i);
            $month = $monthDate->format('Y-m');
            $label = $monthDate->isoFormat('MMM YYYY'); // or format('M Y')
            
            $value = Pembayaran::where('status', 'lunas')
                ->whereRaw("DATE_FORMAT(tanggal_bayar, '%Y-%m') = ?", [$month])
                ->sum('jumlah_bayar');

            $chart_data[] = [
                'label' => $label,
                'value' => (float)$value
            ];
        }

        $slot_tersedia = SlotLapak::where('status', 'tersedia')->count();
        $slot_perbaikan = SlotLapak::where('status', 'perbaikan')->count();
        $slot_dipesan = SlotLapak::where('status', 'dipesan')->count();

        $recent_logs = LogAktivitas::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recent_payments = Pembayaran::with(['pedagang', 'slot'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'page_title', 'breadcrumb', 'pedagang_aktif', 'total_slot',
            'slot_terisi', 'persen_terisi', 'pendapatan_bulan',
            'pending_pedagang', 'pending_payment', 'chart_data',
            'slot_tersedia', 'slot_perbaikan', 'slot_dipesan',
            'recent_logs', 'recent_payments'
        ));
    }

    /**
     * Pedagang Management
     */
    public function pedagangIndex(Request $request)
    {
        $page_title = 'Kelola Pedagang';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pedagang']
        ];

        $filter_status = $request->status;
        $filter_kategori = (int)$request->kategori;
        $search = trim($request->search);

        $query = Pedagang::with(['user', 'kategori', 'slot']);

        if ($filter_status && in_array($filter_status, ['aktif', 'nonaktif', 'menunggu'])) {
            $query->where('status', $filter_status);
        }
        if ($filter_kategori > 0) {
            $query->where('kategori_id', $filter_kategori);
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_usaha', 'like', "%{$search}%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('nama_lengkap', 'like', "%{$search}%");
                  });
            });
        }

        $pedagang_list = $query->orderBy('created_at', 'desc')->paginate(10);
        $kategoris = KategoriDagangan::where('is_active', 1)->orderBy('nama_kategori')->get();

        return view('admin.pedagang.index', compact(
            'page_title', 'breadcrumb', 'pedagang_list', 'kategoris',
            'filter_status', 'filter_kategori', 'search'
        ));
    }

    public function pedagangCreate()
    {
        $page_title = 'Tambah Pedagang';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pedagang', 'url' => route('admin.pedagang.index')],
            ['label' => 'Tambah']
        ];

        $kategoris = KategoriDagangan::where('is_active', 1)->orderBy('nama_kategori')->get();

        return view('admin.pedagang.create', compact('page_title', 'breadcrumb', 'kategoris'));
    }

    public function pedagangStore(Request $request)
    {
        $request->validate([
            'username' => 'required|max:50|unique:users,username',
            'password' => 'required|min:6',
            'nama_lengkap' => 'required|max:100',
            'nama_usaha' => 'required|max:150',
            'status' => 'required|in:aktif,nonaktif,menunggu',
            'foto_usaha' => 'nullable|image|max:2048'
        ]);

        $foto_usaha = null;
        if ($request->hasFile('foto_usaha')) {
            $file = $request->file('foto_usaha');
            $filename = uniqid('img_', true) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/uploads/usaha'), $filename);
            $foto_usaha = 'usaha/' . $filename;
        }

        $is_active = ($request->status === 'aktif') ? 1 : 0;
        $tanggal_bergabung = ($request->status === 'aktif') ? now()->toDateString() : null;

        try {
            DB::beginTransaction();

            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'nama_lengkap' => $request->nama_lengkap,
                'email' => $request->email ?: null,
                'no_hp' => $request->no_hp ?: null,
                'role' => 'pedagang',
                'is_active' => $is_active
            ]);

            $pedagang = Pedagang::create([
                'user_id' => $user->id,
                'nama_usaha' => $request->nama_usaha,
                'kategori_id' => $request->kategori_id ?: null,
                'deskripsi_usaha' => $request->deskripsi_usaha ?: null,
                'alamat' => $request->alamat ?: null,
                'no_whatsapp' => $request->no_whatsapp ?: null,
                'foto_usaha' => $foto_usaha,
                'jam_buka' => $request->jam_buka ?: null,
                'hari_operasi' => $request->hari_operasi ?: null,
                'status' => $request->status,
                'tanggal_bergabung' => $tanggal_bergabung,
                'catatan' => $request->catatan ?: null
            ]);

            DB::commit();

            log_activity('Tambah', 'Pedagang', $pedagang->id, "Menambah pedagang: {$request->nama_usaha} (pemilik: {$request->nama_lengkap})");

            if ($request->status === 'aktif') {
                create_notification(
                    $user->id,
                    'Akun Pedagang Aktif',
                    'Akun pedagang Anda telah dibuat dan langsung diaktifkan oleh admin.',
                    'sukses',
                    route('pedagang.dashboard')
                );
            }

            return redirect()->route('admin.pedagang.index')->with('success', 'Pedagang berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($foto_usaha) {
                File::delete(public_path('assets/uploads/' . $foto_usaha));
            }
            return redirect()->back()->withInput()->with('error', 'Gagal menambah pedagang: ' . $e->getMessage());
        }
    }

    public function pedagangShow($id)
    {
        $page_title = 'Detail Pedagang';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pedagang', 'url' => route('admin.pedagang.index')],
            ['label' => 'Detail']
        ];

        $pedagang = Pedagang::with(['user', 'kategori', 'slot'])->findOrFail($id);
        $slot = SlotLapak::where('pedagang_id', $id)->first();
        $payments = Pembayaran::with('slot')
            ->where('pedagang_id', $id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        $galeri = GaleriPedagang::where('pedagang_id', $id)->orderBy('urutan', 'asc')->get();

        return view('admin.pedagang.show', compact('page_title', 'breadcrumb', 'pedagang', 'slot', 'payments', 'galeri'));
    }

    public function pedagangEdit($id)
    {
        $page_title = 'Edit Pedagang';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pedagang', 'url' => route('admin.pedagang.index')],
            ['label' => 'Edit']
        ];

        $pedagang = Pedagang::with('user')->findOrFail($id);
        $kategoris = KategoriDagangan::where('is_active', 1)->orderBy('nama_kategori')->get();

        return view('admin.pedagang.edit', compact('page_title', 'breadcrumb', 'pedagang', 'kategoris'));
    }

    public function pedagangUpdate(Request $request, $id)
    {
        $pedagang = Pedagang::findOrFail($id);
        $user = User::findOrFail($pedagang->user_id);

        $request->validate([
            'nama_lengkap' => 'required|max:100',
            'nama_usaha' => 'required|max:150',
            'status' => 'required|in:aktif,nonaktif,menunggu',
            'password' => 'nullable|min:6',
            'foto_usaha' => 'nullable|image|max:2048'
        ]);

        $foto_usaha = $pedagang->foto_usaha;
        if ($request->hasFile('foto_usaha')) {
            $file = $request->file('foto_usaha');
            $filename = uniqid('img_', true) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/uploads/usaha'), $filename);
            
            // Delete old photo
            if ($pedagang->foto_usaha) {
                File::delete(public_path('assets/uploads/' . $pedagang->foto_usaha));
            }
            $foto_usaha = 'usaha/' . $filename;
        }

        try {
            DB::beginTransaction();

            $userData = [
                'nama_lengkap' => $request->nama_lengkap,
                'email' => $request->email ?: null,
                'no_hp' => $request->no_hp ?: null,
            ];
            if (!empty($request->password)) {
                $userData['password'] = Hash::make($request->password);
            }
            $user->update($userData);

            $pedagang->update([
                'nama_usaha' => $request->nama_usaha,
                'kategori_id' => $request->kategori_id ?: null,
                'deskripsi_usaha' => $request->deskripsi_usaha ?: null,
                'alamat' => $request->alamat ?: null,
                'no_whatsapp' => $request->no_whatsapp ?: null,
                'foto_usaha' => $foto_usaha,
                'jam_buka' => $request->jam_buka ?: null,
                'hari_operasi' => $request->hari_operasi ?: null,
                'status' => $request->status,
                'catatan' => $request->catatan ?: null
            ]);

            DB::commit();

            log_activity('Ubah', 'Pedagang', $id, "Mengubah pedagang: {$request->nama_usaha}");
            return redirect()->route('admin.pedagang.index')->with('success', 'Data pedagang berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui pedagang: ' . $e->getMessage());
        }
    }

    public function pedagangDelete(Request $request, $id)
    {
        $pedagang = Pedagang::findOrFail($id);

        // Check for active pembayaran
        $active_payments = Pembayaran::where('pedagang_id', $id)
            ->whereIn('status', ['pending', 'lunas'])
            ->count();

        if ($active_payments > 0) {
            return redirect()->route('admin.pedagang.index')->with('error', 'Pedagang tidak dapat dihapus karena masih memiliki pembayaran aktif.');
        }

        try {
            DB::beginTransaction();

            // Unassign slot
            SlotLapak::where('pedagang_id', $id)->update([
                'pedagang_id' => null,
                'status' => 'tersedia'
            ]);

            // Delete gallery files
            $gallery = GaleriPedagang::where('pedagang_id', $id)->get();
            foreach ($gallery as $g) {
                File::delete(public_path('assets/uploads/' . $g->file_foto));
            }
            GaleriPedagang::where('pedagang_id', $id)->delete();

            // Delete non-active payments
            Pembayaran::where('pedagang_id', $id)->delete();

            // Delete merchant photo
            if ($pedagang->foto_usaha) {
                File::delete(public_path('assets/uploads/' . $pedagang->foto_usaha));
            }

            // Delete pedagang
            $pedagang->delete();

            // Delete user
            User::where('id', $pedagang->user_id)->delete();

            DB::commit();

            log_activity('Hapus', 'Pedagang', $id, "Menghapus pedagang: {$pedagang->nama_usaha}");
            return redirect()->route('admin.pedagang.index')->with('success', 'Pedagang berhasil dihapus beserta semua data terkait.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.pedagang.index')->with('error', 'Gagal menghapus pedagang: ' . $e->getMessage());
        }
    }

    public function pedagangApprove(Request $request, $id)
    {
        $pedagang = Pedagang::findOrFail($id);
        $new_status = $request->new_status;

        if (!in_array($new_status, ['aktif', 'nonaktif'])) {
            $new_status = 'aktif';
        }

        try {
            DB::beginTransaction();

            if ($new_status === 'aktif') {
                $pedagang->update([
                    'status' => 'aktif',
                    'tanggal_bergabung' => $pedagang->tanggal_bergabung ?: now()->toDateString()
                ]);

                User::where('id', $pedagang->user_id)->update(['is_active' => 1]);

                create_notification(
                    $pedagang->user_id,
                    'Pendaftaran Disetujui',
                    'Selamat! Pendaftaran pedagang Anda telah disetujui oleh admin.',
                    'sukses',
                    route('pedagang.dashboard')
                );

                log_activity('Approve', 'Pedagang', $id, "Menyetujui pedagang: {$pedagang->nama_usaha}");
                $msg = 'Pedagang berhasil disetujui.';
            } else {
                $pedagang->update(['status' => 'nonaktif']);

                User::where('id', $pedagang->user_id)->update(['is_active' => 0]);

                create_notification(
                    $pedagang->user_id,
                    'Pendaftaran Ditolak',
                    'Mohon maaf, pendaftaran pedagang Anda belum dapat disetujui oleh admin. Silakan hubungi admin untuk informasi lebih lanjut.',
                    'peringatan',
                    route('pedagang.dashboard')
                );

                log_activity('Reject', 'Pedagang', $id, "Menolak pedagang: {$pedagang->nama_usaha}");
                $msg = 'Pedagang berhasil ditolak.';
            }

            DB::commit();
            return redirect()->route('admin.pedagang.index')->with('success', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.pedagang.index')->with('error', 'Gagal memproses pedagang: ' . $e->getMessage());
        }
    }

    /**
     * Slot Lapak Management
     */
    public function slotIndex(Request $request)
    {
        $page_title = 'Kelola Slot Lapak';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Slot Lapak']
        ];

        $filter_status = $request->status;
        $search = trim($request->q);

        $query = SlotLapak::with('pedagang');

        if ($filter_status && in_array($filter_status, ['tersedia', 'terisi', 'perbaikan', 'dipesan'])) {
            $query->where('status', $filter_status);
        }
        if ($search !== '') {
            $query->where(function($q) use ($search) {
                $q->where('kode_slot', 'like', "%{$search}%")
                  ->orWhere('lokasi_deskripsi', 'like', "%{$search}%")
                  ->orWhereHas('pedagang', function($pq) use ($search) {
                      $pq->where('nama_usaha', 'like', "%{$search}%");
                  });
            });
        }

        $slots = $query->orderBy('kode_slot', 'asc')->paginate(10);

        return view('admin.slot.index', compact('page_title', 'breadcrumb', 'slots', 'filter_status', 'search'));
    }

    public function slotCreate()
    {
        $page_title = 'Tambah Slot';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Slot Lapak', 'url' => route('admin.slot.index')],
            ['label' => 'Tambah']
        ];

        return view('admin.slot.create', compact('page_title', 'breadcrumb'));
    }

    public function slotStore(Request $request)
    {
        $request->validate([
            'kode_slot' => 'required|max:20|unique:slot_lapak,kode_slot',
            'harga_harian' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,perbaikan',
            'foto_slot' => 'nullable|image|max:2048'
        ]);

        $foto_slot = null;
        if ($request->hasFile('foto_slot')) {
            $file = $request->file('foto_slot');
            $filename = uniqid('img_', true) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/uploads/slot'), $filename);
            $foto_slot = 'slot/' . $filename;
        }

        try {
            $slot = SlotLapak::create([
                'kode_slot' => $request->kode_slot,
                'ukuran' => $request->ukuran ?: null,
                'status' => $request->status,
                'lokasi_deskripsi' => $request->lokasi_deskripsi ?: null,
                'harga_harian' => $request->harga_harian,
                'harga_mingguan' => $request->harga_mingguan ?: null,
                'harga_bulanan' => $request->harga_bulanan ?: null,
                'fasilitas' => $request->fasilitas ?: null,
                'foto_slot' => $foto_slot,
                'catatan' => $request->catatan ?: null,
            ]);

            log_activity('Tambah', 'Slot', $slot->id, "Menambah slot lapak: {$request->kode_slot}");
            return redirect()->route('admin.slot.index')->with('success', 'Slot lapak berhasil ditambahkan.');
        } catch (\Exception $e) {
            if ($foto_slot) {
                File::delete(public_path('assets/uploads/' . $foto_slot));
            }
            return redirect()->back()->withInput()->with('error', 'Gagal menambah slot: ' . $e->getMessage());
        }
    }

    public function slotEdit($id)
    {
        $page_title = 'Edit Slot';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Slot Lapak', 'url' => route('admin.slot.index')],
            ['label' => 'Edit']
        ];

        $slot = SlotLapak::findOrFail($id);

        return view('admin.slot.edit', compact('page_title', 'breadcrumb', 'slot'));
    }

    public function slotUpdate(Request $request, $id)
    {
        $slot = SlotLapak::findOrFail($id);

        $request->validate([
            'kode_slot' => 'required|max:20|unique:slot_lapak,kode_slot,' . $id,
            'harga_harian' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,terisi,perbaikan,dipesan',
            'foto_slot' => 'nullable|image|max:2048'
        ]);

        $foto_slot = $slot->foto_slot;
        if ($request->hasFile('foto_slot')) {
            $file = $request->file('foto_slot');
            $filename = uniqid('img_', true) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/uploads/slot'), $filename);

            // Delete old photo
            if ($slot->foto_slot) {
                File::delete(public_path('assets/uploads/' . $slot->foto_slot));
            }
            $foto_slot = 'slot/' . $filename;
        }

        try {
            $slot->update([
                'kode_slot' => $request->kode_slot,
                'ukuran' => $request->ukuran ?: null,
                'status' => $request->status,
                'lokasi_deskripsi' => $request->lokasi_deskripsi ?: null,
                'harga_harian' => $request->harga_harian,
                'harga_mingguan' => $request->harga_mingguan ?: null,
                'harga_bulanan' => $request->harga_bulanan ?: null,
                'fasilitas' => $request->fasilitas ?: null,
                'foto_slot' => $foto_slot,
                'catatan' => $request->catatan ?: null,
            ]);

            log_activity('Ubah', 'Slot', $id, "Mengubah slot lapak: {$request->kode_slot}");
            return redirect()->route('admin.slot.index')->with('success', 'Data slot lapak berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui slot: ' . $e->getMessage());
        }
    }

    public function slotDelete(Request $request, $id)
    {
        $slot = SlotLapak::findOrFail($id);

        try {
            if ($slot->foto_slot) {
                File::delete(public_path('assets/uploads/' . $slot->foto_slot));
            }

            $slot->delete();

            log_activity('Hapus', 'Slot', $id, "Menghapus slot lapak: {$slot->kode_slot}");
            return redirect()->route('admin.slot.index')->with('success', 'Slot lapak berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.slot.index')->with('error', 'Gagal menghapus slot: ' . $e->getMessage());
        }
    }

    public function slotAssign($id)
    {
        $page_title = 'Assign Pedagang ke Slot';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Slot Lapak', 'url' => route('admin.slot.index')],
            ['label' => 'Assign Pedagang']
        ];

        $slot = SlotLapak::with('pedagang')->findOrFail($id);

        // Get active merchants not assigned to any other slot (or currently to this one)
        $pedagang_options = Pedagang::with('user')
            ->where('status', 'aktif')
            ->where(function($q) use ($id) {
                $q->whereNotExists(function($sq) use ($id) {
                    $sq->select(DB::raw(1))
                       ->from('slot_lapak')
                       ->whereRaw('slot_lapak.pedagang_id = pedagang.id')
                       ->where('slot_lapak.id', '!=', $id);
                })->orWhere('id', '=', $slot->pedagang_id ?? 0);
            })
            ->orderBy('nama_usaha')
            ->get();

        return view('admin.slot.assign', compact('page_title', 'breadcrumb', 'slot', 'pedagang_options'));
    }

    public function slotAssignProcess(Request $request, $id)
    {
        $slot = SlotLapak::findOrFail($id);
        $pedagang_id = $request->pedagang_id ?: null;

        try {
            DB::beginTransaction();

            if ($pedagang_id) {
                $pedagang = Pedagang::where('id', $pedagang_id)->where('status', 'aktif')->firstOrFail();

                // Unassign merchant from other slots
                SlotLapak::where('pedagang_id', $pedagang_id)
                    ->where('id', '!=', $id)
                    ->update(['pedagang_id' => null, 'status' => 'tersedia']);

                // Assign to this one
                $slot->update(['pedagang_id' => $pedagang_id, 'status' => 'terisi']);

                log_activity('Assign', 'Slot', $id, "Assign pedagang {$pedagang->nama_usaha} ke slot {$slot->kode_slot}");
                $msg = "Pedagang berhasil di-assign ke slot {$slot->kode_slot}.";
            } else {
                // Unassign
                $slot->update(['pedagang_id' => null, 'status' => 'tersedia']);

                log_activity('Unassign', 'Slot', $id, "Unassign pedagang dari slot {$slot->kode_slot}");
                $msg = "Pedagang berhasil di-unassign dari slot {$slot->kode_slot}.";
            }

            DB::commit();
            return redirect()->route('admin.slot.index')->with('success', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses assignment: ' . $e->getMessage());
        }
    }

    /**
     * Kategori Management
     */
    public function kategoriIndex()
    {
        $page_title = 'Kelola Kategori';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Kategori']
        ];

        // Fetch categories with merchants count
        $rows = KategoriDagangan::withCount('pedagang')
            ->orderBy('urutan', 'asc')
            ->orderBy('nama_kategori', 'asc')
            ->get();

        return view('admin.kategori.index', compact('page_title', 'breadcrumb', 'rows'));
    }

    public function kategoriCreate()
    {
        $page_title = 'Tambah Kategori';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Kategori', 'url' => route('admin.kategori.index')],
            ['label' => 'Tambah']
        ];

        return view('admin.kategori.create', compact('page_title', 'breadcrumb'));
    }

    public function kategoriStore(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100',
            'urutan' => 'required|integer|min:0'
        ]);

        try {
            $is_active = $request->has('is_active') ? 1 : 0;

            $kategori = KategoriDagangan::create([
                'nama_kategori' => $request->nama_kategori,
                'deskripsi' => $request->deskripsi ?: null,
                'icon' => $request->icon ?: null,
                'urutan' => $request->urutan,
                'is_active' => $is_active
            ]);

            log_activity('Tambah', 'Kategori', $kategori->id, "Menambah kategori: {$request->nama_kategori}");
            return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambah kategori: ' . $e->getMessage());
        }
    }

    public function kategoriEdit($id)
    {
        $page_title = 'Edit Kategori';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Kategori', 'url' => route('admin.kategori.index')],
            ['label' => 'Edit']
        ];

        $kategori = KategoriDagangan::findOrFail($id);

        return view('admin.kategori.edit', compact('page_title', 'breadcrumb', 'kategori'));
    }

    public function kategoriUpdate(Request $request, $id)
    {
        $kategori = KategoriDagangan::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|max:100',
            'urutan' => 'required|integer|min:0'
        ]);

        try {
            $is_active = $request->has('is_active') ? 1 : 0;

            $kategori->update([
                'nama_kategori' => $request->nama_kategori,
                'deskripsi' => $request->deskripsi ?: null,
                'icon' => $request->icon ?: null,
                'urutan' => $request->urutan,
                'is_active' => $is_active
            ]);

            log_activity('Ubah', 'Kategori', $id, "Mengubah kategori: {$request->nama_kategori}");
            return redirect()->route('admin.kategori.index')->with('success', 'Data kategori berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui kategori: ' . $e->getMessage());
        }
    }

    public function kategoriDelete(Request $request, $id)
    {
        $kategori = KategoriDagangan::findOrFail($id);

        try {
            // Nullify or delete categories references in merchants
            Pedagang::where('kategori_id', $id)->update(['kategori_id' => null]);

            $kategori->delete();

            log_activity('Hapus', 'Kategori', $id, "Menghapus kategori: {$kategori->nama_kategori}");
            return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.kategori.index')->with('error', 'Gagal menghapus kategori: ' . $e->getMessage());
        }
    }

    /**
     * User Management
     */
    public function usersIndex(Request $request)
    {
        $page_title = 'Kelola Pengguna';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pengguna']
        ];

        $filter_role = $request->role;
        $search = trim($request->search);

        $query = User::query();

        if ($filter_role && in_array($filter_role, ['admin', 'petugas', 'pedagang'])) {
            $query->where('role', $filter_role);
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.users.index', compact('page_title', 'breadcrumb', 'users', 'filter_role', 'search'));
    }

    public function usersCreate()
    {
        $page_title = 'Tambah Pengguna';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pengguna', 'url' => route('admin.users.index')],
            ['label' => 'Tambah']
        ];

        return view('admin.users.create', compact('page_title', 'breadcrumb'));
    }

    public function usersStore(Request $request)
    {
        $request->validate([
            'username' => 'required|max:50|unique:users,username',
            'nama_lengkap' => 'required|max:100',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,petugas,pedagang'
        ]);

        try {
            $is_active = $request->has('is_active') ? 1 : 0;

            $user = User::create([
                'username' => $request->username,
                'nama_lengkap' => $request->nama_lengkap,
                'email' => $request->email ?: null,
                'no_hp' => $request->no_hp ?: null,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'is_active' => $is_active
            ]);

            log_activity('Tambah', 'Pengguna', $user->id, "Menambah pengguna: {$request->username} ({$request->role})");
            return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambah pengguna: ' . $e->getMessage());
        }
    }

    public function usersEdit($id)
    {
        $page_title = 'Edit Pengguna';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pengguna', 'url' => route('admin.users.index')],
            ['label' => 'Edit']
        ];

        $user = User::findOrFail($id);

        return view('admin.users.edit', compact('page_title', 'breadcrumb', 'user'));
    }

    public function usersUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => 'required|max:50|unique:users,username,' . $id,
            'nama_lengkap' => 'required|max:100',
            'password' => 'nullable|min:6',
            'role' => 'required|in:admin,petugas,pedagang'
        ]);

        try {
            $is_active = $request->has('is_active') ? 1 : 0;

            $data = [
                'username' => $request->username,
                'nama_lengkap' => $request->nama_lengkap,
                'email' => $request->email ?: null,
                'no_hp' => $request->no_hp ?: null,
                'role' => $request->role,
                'is_active' => $is_active
            ];
            if (!empty($request->password)) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            log_activity('Ubah', 'Pengguna', $id, "Mengubah pengguna: {$request->username}");
            return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui pengguna: ' . $e->getMessage());
        }
    }

    public function usersDelete(Request $request, $id)
    {
        if ($id == auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user = User::findOrFail($id);

        try {
            // If the user has a pedagang, block deletion or handle cascade
            if ($user->role === 'pedagang' && Pedagang::where('user_id', $id)->exists()) {
                return redirect()->route('admin.users.index')->with('error', 'Pengguna ini terhubung dengan data Pedagang. Hapus pedagang terlebih dahulu.');
            }

            $user->delete();

            log_activity('Hapus', 'Pengguna', $id, "Menghapus pengguna: {$user->username}");
            return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')->with('error', 'Gagal menghapus pengguna: ' . $e->getMessage());
        }
    }

    /**
     * Pembayaran Management
     */
    public function pembayaranIndex(Request $request)
    {
        $page_title = 'Kelola Pembayaran';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pembayaran']
        ];

        $filter_status = $request->status;
        $search = trim($request->search);
        $date_from = $request->date_from;
        $date_to = $request->date_to;

        $query = Pembayaran::with(['pedagang', 'slot', 'recorder']);

        if ($filter_status && in_array($filter_status, ['lunas', 'pending', 'gagal'])) {
            $query->where('status', $filter_status);
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('kode_pembayaran', 'like', "%{$search}%")
                  ->orWhereHas('pedagang', function($pq) use ($search) {
                      $pq->where('nama_usaha', 'like', "%{$search}%");
                  });
            });
        }
        if ($date_from) {
            $query->where('tanggal_bayar', '>=', $date_from);
        }
        if ($date_to) {
            $query->where('tanggal_bayar', '<=', $date_to);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.pembayaran.index', compact(
            'page_title', 'breadcrumb', 'payments', 'filter_status',
            'search', 'date_from', 'date_to'
        ));
    }

    public function pembayaranCreate()
    {
        $page_title = 'Tambah Pembayaran';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pembayaran', 'url' => route('admin.pembayaran.index')],
            ['label' => 'Tambah']
        ];

        // Get merchants with active slots
        $pedagang_list = Pedagang::with(['user', 'slot'])
            ->where('status', 'aktif')
            ->whereHas('slot')
            ->get();

        $pedagang_json = [];
        foreach ($pedagang_list as $pd) {
            $pedagang_json[$pd->id] = [
                'slot_id' => $pd->slot->id,
                'kode_slot' => $pd->slot->kode_slot,
                'harga_harian' => (float)$pd->slot->harga_harian,
                'harga_mingguan' => (float)($pd->slot->harga_mingguan ?? 0),
                'harga_bulanan' => (float)($pd->slot->harga_bulanan ?? 0),
            ];
        }

        return view('admin.pembayaran.create', compact('page_title', 'breadcrumb', 'pedagang_list', 'pedagang_json'));
    }

    public function pembayaranStore(Request $request)
    {
        $request->validate([
            'pedagang_id' => 'required|integer|min:1',
            'slot_id' => 'required|integer|min:1',
            'periode_tipe' => 'required|in:harian,mingguan,bulanan',
            'tanggal_bayar' => 'required|date',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:1',
            'metode_bayar' => 'required|in:tunai,transfer',
            'bukti_bayar' => 'nullable|image|max:2048'
        ]);

        $bukti_bayar = null;
        if ($request->hasFile('bukti_bayar')) {
            $file = $request->file('bukti_bayar');
            $filename = uniqid('img_', true) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/uploads/pembayaran'), $filename);
            $bukti_bayar = 'pembayaran/' . $filename;
        }

        try {
            $kode_pembayaran = generate_kode_pembayaran();

            $payment = Pembayaran::create([
                'kode_pembayaran' => $kode_pembayaran,
                'pedagang_id' => $request->pedagang_id,
                'slot_id' => $request->slot_id,
                'periode_tipe' => $request->periode_tipe,
                'tanggal_bayar' => $request->tanggal_bayar,
                'periode_mulai' => $request->periode_mulai,
                'periode_selesai' => $request->periode_selesai,
                'jumlah_bayar' => $request->jumlah_bayar,
                'metode_bayar' => $request->metode_bayar,
                'bukti_bayar' => $bukti_bayar,
                'status' => 'pending',
                'keterangan' => $request->keterangan ?: null,
                'recorded_by' => auth()->id()
            ]);

            log_activity('Tambah', 'Pembayaran', $payment->id, "Menambah pembayaran: {$kode_pembayaran}");
            return redirect()->route('admin.pembayaran.index')->with('success', "Pembayaran berhasil ditambahkan dengan kode: {$kode_pembayaran}");
        } catch (\Exception $e) {
            if ($bukti_bayar) {
                File::delete(public_path('assets/uploads/' . $bukti_bayar));
            }
            return redirect()->back()->withInput()->with('error', 'Gagal menambah pembayaran: ' . $e->getMessage());
        }
    }

    public function pembayaranShow($id)
    {
        $page_title = 'Detail Pembayaran';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pembayaran', 'url' => route('admin.pembayaran.index')],
            ['label' => 'Detail']
        ];

        $payment = Pembayaran::with(['pedagang.user', 'slot', 'recorder'])->findOrFail($id);

        return view('admin.pembayaran.show', compact('page_title', 'breadcrumb', 'payment'));
    }

    public function pembayaranVerify(Request $request, $id)
    {
        $payment = Pembayaran::with('pedagang')->findOrFail($id);

        if ($payment->status !== 'pending') {
            return redirect()->route('admin.pembayaran.index')->with('warning', 'Pembayaran ini sudah diverifikasi atau berstatus gagal.');
        }

        try {
            $payment->update([
                'status' => 'lunas',
                'recorded_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            create_notification(
                $payment->pedagang->user_id,
                'Pembayaran Terverifikasi',
                "Pembayaran {$payment->kode_pembayaran} sebesar " . format_rupiah($payment->jumlah_bayar) . " telah diverifikasi.",
                'sukses',
                route('pedagang.pembayaran.index')
            );

            log_activity('Verifikasi', 'Pembayaran', $id, "Memverifikasi pembayaran: {$payment->kode_pembayaran} ({$payment->pedagang->nama_usaha})");
            return redirect()->route('admin.pembayaran.index')->with('success', "Pembayaran {$payment->kode_pembayaran} berhasil diverifikasi.");
        } catch (\Exception $e) {
            return redirect()->route('admin.pembayaran.index')->with('error', 'Gagal memverifikasi pembayaran: ' . $e->getMessage());
        }
    }

    public function pembayaranReject(Request $request, $id)
    {
        $payment = Pembayaran::with('pedagang')->findOrFail($id);
        $alasan = trim($request->keterangan);

        if (empty($alasan)) {
            return redirect()->back()->with('error', 'Alasan penolakan wajib diisi.');
        }

        if ($payment->status !== 'pending') {
            return redirect()->route('admin.pembayaran.show', $id)->with('warning', 'Pembayaran ini sudah diverifikasi atau berstatus ' . $payment->status . '.');
        }

        try {
            $new_keterangan = ($payment->keterangan ? $payment->keterangan . "\n" : "") . "DITOLAK: " . $alasan;

            $payment->update([
                'status' => 'gagal',
                'verified_at' => now(),
                'recorded_by' => auth()->id(),
                'keterangan' => $new_keterangan,
            ]);

            log_activity('Verifikasi', 'Pembayaran', $id, "Menolak pembayaran {$payment->kode_pembayaran} ({$payment->pedagang->nama_usaha}). Alasan: {$alasan}");

            create_notification(
                $payment->pedagang->user_id,
                'Pembayaran Ditolak',
                "Pembayaran {$payment->kode_pembayaran} sebesar " . format_rupiah($payment->jumlah_bayar) . " ditolak administrator. Alasan: {$alasan}",
                'bahaya',
                route('pedagang.pembayaran.index')
            );

            return redirect()->route('admin.pembayaran.show', $id)->with('success', "Pembayaran {$payment->kode_pembayaran} berhasil ditolak.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function pembayaranDelete(Request $request, $id)
    {
        $payment = Pembayaran::findOrFail($id);

        try {
            if ($payment->bukti_bayar) {
                File::delete(public_path('assets/uploads/' . $payment->bukti_bayar));
            }

            $payment->delete();

            log_activity('Hapus', 'Pembayaran', $id, "Menghapus pembayaran: {$payment->kode_pembayaran}");
            return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.pembayaran.index')->with('error', 'Gagal menghapus pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Reports
     */
    public function laporanPedagang(Request $request)
    {
        $page_title = 'Laporan Pedagang';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Laporan Pedagang']
        ];

        $filter_status = $request->status ?? '';
        $filter_kategori = (int)($request->kategori ?? 0);

        $total_pedagang = Pedagang::count();
        $pedagang_aktif = Pedagang::where('status', 'aktif')->count();
        $pedagang_nonaktif = Pedagang::where('status', 'nonaktif')->count();
        $pedagang_menunggu = Pedagang::where('status', 'menunggu')->count();

        $kategori_list = KategoriDagangan::where('is_active', 1)->orderBy('nama_kategori')->get();

        // Chart Data
        $chart_data = KategoriDagangan::withCount('pedagang')
            ->where('is_active', 1)
            ->orderBy('urutan')
            ->get()
            ->map(function($kat) {
                return [
                    'label' => $kat->nama_kategori,
                    'value' => $kat->pedagang_count
                ];
            });

        // Query
        $query = Pedagang::with(['kategori', 'user']);

        if ($filter_status !== '') {
            $query->where('status', $filter_status);
        }
        if ($filter_kategori > 0) {
            $query->where('kategori_id', $filter_kategori);
        }

        $pedagang_list = $query->orderBy('status', 'asc')->orderBy('nama_usaha', 'asc')->get();

        return view('admin.laporan.pedagang', compact(
            'page_title', 'breadcrumb', 'filter_status', 'filter_kategori',
            'total_pedagang', 'pedagang_aktif', 'pedagang_nonaktif', 'pedagang_menunggu',
            'kategori_list', 'chart_data', 'pedagang_list'
        ));
    }

    public function laporanSlot()
    {
        $page_title = 'Laporan Slot Lapak';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Laporan Slot']
        ];

        $total_slot = SlotLapak::count();
        $slot_tersedia = SlotLapak::where('status', 'tersedia')->count();
        $slot_terisi = SlotLapak::where('status', 'terisi')->count();
        $slot_perbaikan = SlotLapak::where('status', 'perbaikan')->count();
        $slot_dipesan = SlotLapak::where('status', 'dipesan')->count();

        $persen_terisi = $total_slot > 0 ? round(($slot_terisi / $total_slot) * 100, 1) : 0;

        $rows = SlotLapak::with('pedagang')->orderBy('kode_slot', 'asc')->get();

        return view('admin.laporan.slot', compact(
            'page_title', 'breadcrumb', 'total_slot', 'slot_tersedia', 'slot_terisi',
            'slot_perbaikan', 'slot_dipesan', 'persen_terisi', 'rows'
        ));
    }

    public function laporanPembayaran(Request $request)
    {
        $page_title = 'Laporan Pembayaran';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Laporan Pembayaran']
        ];

        $tanggal_mulai = $request->tanggal_mulai ?? now()->startOfMonth()->toDateString();
        $tanggal_selesai = $request->tanggal_selesai ?? now()->toDateString();
        $filter_status = $request->status ?? '';

        $query_counts = Pembayaran::whereBetween('tanggal_bayar', [$tanggal_mulai, $tanggal_selesai]);

        $total_pembayaran = (clone $query_counts)->count();
        $total_lunas = (clone $query_counts)->where('status', 'lunas')->count();
        $total_pending = (clone $query_counts)->where('status', 'pending')->count();
        $total_uang_masuk = (clone $query_counts)->where('status', 'lunas')->sum('jumlah_bayar');

        $query = Pembayaran::with(['pedagang', 'slot', 'recorder'])
            ->whereBetween('tanggal_bayar', [$tanggal_mulai, $tanggal_selesai]);

        if ($filter_status !== '') {
            $query->where('status', $filter_status);
        }

        $pembayaran_list = $query->orderBy('tanggal_bayar', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.laporan.pembayaran', compact(
            'page_title', 'breadcrumb', 'tanggal_mulai', 'tanggal_selesai', 'filter_status',
            'total_pembayaran', 'total_lunas', 'total_pending', 'total_uang_masuk', 'pembayaran_list'
        ));
    }

    public function laporanPendapatan(Request $request)
    {
        $page_title = 'Laporan Pendapatan';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Laporan Pendapatan']
        ];

        $selected_year = (int)($request->tahun ?? date('Y'));
        $prev_year = $selected_year - 1;

        // Available years
        $years = Pembayaran::selectRaw('DISTINCT YEAR(tanggal_bayar) AS tahun')
            ->orderBy('tahun', 'desc')
            ->pluck('tahun')
            ->toArray();

        if (empty($years)) {
            $years = [(int)date('Y')];
        }
        if (!in_array($selected_year, $years)) {
            $years[] = $selected_year;
            sort($years);
            $years = array_reverse($years);
        }

        $bulan_names = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $monthly_data = [];
        $total_income = 0;
        $highest_month = '';
        $highest_value = 0;

        for ($m = 1; $m <= 12; $m++) {
            $row = Pembayaran::selectRaw('COUNT(*) AS jumlah_transaksi, COALESCE(SUM(jumlah_bayar), 0) AS total_pendapatan')
                ->where('status', 'lunas')
                ->whereYear('tanggal_bayar', $selected_year)
                ->whereMonth('tanggal_bayar', $m)
                ->first();

            $monthly_data[$m] = [
                'bulan' => $bulan_names[$m],
                'jumlah_transaksi' => (int)$row->jumlah_transaksi,
                'total_pendapatan' => (float)$row->total_pendapatan,
            ];

            $total_income += (float)$row->total_pendapatan;

            if ((float)$row->total_pendapatan > $highest_value) {
                $highest_value = (float)$row->total_pendapatan;
                $highest_month = $bulan_names[$m];
            }
        }

        $avg_monthly = $total_income / 12;

        // Previous year data
        $prev_year_data = [];
        $prev_year_total = 0;
        $has_prev_year = Pembayaran::whereYear('tanggal_bayar', $prev_year)
            ->where('status', 'lunas')
            ->exists();

        if ($has_prev_year) {
            for ($m = 1; $m <= 12; $m++) {
                $total = Pembayaran::where('status', 'lunas')
                    ->whereYear('tanggal_bayar', $prev_year)
                    ->whereMonth('tanggal_bayar', $m)
                    ->sum('jumlah_bayar');

                $prev_year_data[$m] = (float)$total;
                $prev_year_total += $prev_year_data[$m];
            }
        }

        // Chart Data
        $chart_labels = [];
        $chart_current = [];
        $chart_prev = [];
        for ($m = 1; $m <= 12; $m++) {
            $chart_labels[] = substr($bulan_names[$m], 0, 3);
            $chart_current[] = $monthly_data[$m]['total_pendapatan'];
            if ($has_prev_year) {
                $chart_prev[] = $prev_year_data[$m];
            }
        }

        $growth = ($has_prev_year && $prev_year_total > 0)
            ? round((($total_income - $prev_year_total) / $prev_year_total) * 100, 1)
            : null;

        return view('admin.laporan.pendapatan', compact(
            'page_title', 'breadcrumb', 'selected_year', 'prev_year', 'years',
            'monthly_data', 'total_income', 'highest_month', 'highest_value',
            'avg_monthly', 'has_prev_year', 'prev_year_data', 'prev_year_total',
            'chart_labels', 'chart_current', 'chart_prev', 'growth'
        ));
    }

    public function laporanExport(Request $request)
    {
        $report_type = $request->report_type;

        $bulan_names = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        switch ($report_type) {
            case 'pedagang':
                $filename = 'laporan_pedagang_' . date('Y-m-d') . '.csv';
                
                $headers = [
                    'Content-Type' => 'text/csv; charset=utf-8',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                ];

                $callback = function() use ($request) {
                    $output = fopen('php://output', 'w');
                    // BOM for UTF-8 Excel
                    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
                    fputcsv($output, ['No', 'Nama Usaha', 'Pemilik', 'Kategori', 'No HP', 'WhatsApp', 'Status', 'Tanggal Bergabung']);

                    $filter_status = $request->status ?? '';
                    $filter_kategori = (int)($request->kategori ?? 0);

                    $query = Pedagang::with(['kategori', 'user']);
                    if ($filter_status !== '') {
                        $query->where('status', $filter_status);
                    }
                    if ($filter_kategori > 0) {
                        $query->where('kategori_id', $filter_kategori);
                    }

                    $no = 1;
                    foreach ($query->orderBy('status')->orderBy('nama_usaha')->get() as $row) {
                        fputcsv($output, [
                            $no++,
                            $row->nama_usaha,
                            $row->user->nama_lengkap ?? '-',
                            $row->kategori->nama_kategori ?? '-',
                            $row->user->no_hp ?? '-',
                            $row->no_whatsapp ?? '-',
                            ucfirst($row->status),
                            $row->tanggal_bergabung ? $row->tanggal_bergabung->format('d/m/Y') : '-',
                        ]);
                    }
                    fclose($output);
                };

                return response()->stream($callback, 200, $headers);

            case 'slot':
                $filename = 'laporan_slot_' . date('Y-m-d') . '.csv';

                $headers = [
                    'Content-Type' => 'text/csv; charset=utf-8',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                ];

                $callback = function() {
                    $output = fopen('php://output', 'w');
                    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
                    fputcsv($output, ['No', 'Kode Slot', 'Lokasi', 'Ukuran', 'Harga Harian', 'Harga Mingguan', 'Harga Bulanan', 'Pedagang', 'Status', 'Fasilitas']);

                    $no = 1;
                    foreach (SlotLapak::with('pedagang')->orderBy('kode_slot')->get() as $row) {
                        fputcsv($output, [
                            $no++,
                            $row->kode_slot,
                            $row->lokasi_deskripsi ?? '-',
                            $row->ukuran ?? '-',
                            $row->harga_harian,
                            $row->harga_mingguan ?? '-',
                            $row->harga_bulanan ?? '-',
                            $row->pedagang->nama_usaha ?? '-',
                            ucfirst($row->status),
                            $row->fasilitas ?? '-',
                        ]);
                    }
                    fclose($output);
                };

                return response()->stream($callback, 200, $headers);

            case 'pembayaran':
                $tanggal_mulai = $request->tanggal_mulai ?? date('Y-m-01');
                $tanggal_selesai = $request->tanggal_selesai ?? date('Y-m-d');
                $filter_status = $request->status ?? '';

                $filename = 'laporan_pembayaran_' . $tanggal_mulai . '_' . $tanggal_selesai . '.csv';

                $headers = [
                    'Content-Type' => 'text/csv; charset=utf-8',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                ];

                $callback = function() use ($tanggal_mulai, $tanggal_selesai, $filter_status) {
                    $output = fopen('php://output', 'w');
                    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
                    fputcsv($output, ['No', 'Kode Pembayaran', 'Pedagang', 'Slot', 'Periode Tipe', 'Periode Mulai', 'Periode Selesai', 'Tanggal Bayar', 'Jumlah Bayar', 'Metode Bayar', 'Status', 'Keterangan']);

                    $query = Pembayaran::with(['pedagang', 'slot'])
                        ->whereBetween('tanggal_bayar', [$tanggal_mulai, $tanggal_selesai]);

                    if ($filter_status !== '') {
                        $query->where('status', $filter_status);
                    }

                    $no = 1;
                    foreach ($query->orderBy('tanggal_bayar', 'desc')->get() as $row) {
                        fputcsv($output, [
                            $no++,
                            $row->kode_pembayaran,
                            $row->pedagang->nama_usaha ?? '-',
                            $row->slot->kode_slot ?? '-',
                            ucfirst($row->periode_tipe),
                            $row->periode_mulai ? $row->periode_mulai->format('d/m/Y') : '-',
                            $row->periode_selesai ? $row->periode_selesai->format('d/m/Y') : '-',
                            $row->tanggal_bayar ? $row->tanggal_bayar->format('d/m/Y') : '-',
                            $row->jumlah_bayar,
                            ucfirst($row->metode_bayar),
                            ucfirst($row->status),
                            $row->keterangan ?? '',
                        ]);
                    }
                    fclose($output);
                };

                return response()->stream($callback, 200, $headers);

            case 'pendapatan':
                $tahun = (int)($request->tahun ?? date('Y'));
                $filename = 'laporan_pendapatan_' . $tahun . '.csv';

                $headers = [
                    'Content-Type' => 'text/csv; charset=utf-8',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                ];

                $callback = function() use ($tahun, $bulan_names) {
                    $output = fopen('php://output', 'w');
                    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
                    fputcsv($output, ['Bulan', 'Jumlah Transaksi', 'Total Pendapatan']);

                    $grand_total = 0;
                    $grand_transaksi = 0;

                    for ($m = 1; $m <= 12; $m++) {
                        $row = Pembayaran::selectRaw('COUNT(*) AS jumlah_transaksi, COALESCE(SUM(jumlah_bayar), 0) AS total_pendapatan')
                            ->where('status', 'lunas')
                            ->whereYear('tanggal_bayar', $tahun)
                            ->whereMonth('tanggal_bayar', $m)
                            ->first();

                        fputcsv($output, [
                            $bulan_names[$m],
                            $row->jumlah_transaksi,
                            $row->total_pendapatan,
                        ]);

                        $grand_total += (float)$row->total_pendapatan;
                        $grand_transaksi += (int)$row->jumlah_transaksi;
                    }

                    fputcsv($output, ['TOTAL', $grand_transaksi, $grand_total]);
                    fclose($output);
                };

                return response()->stream($callback, 200, $headers);

            default:
                return redirect()->route('admin.dashboard')->with('error', 'Tipe laporan tidak valid.');
        }
    }

    /**
     * Announcements
     */
    public function pengumumanIndex(Request $request)
    {
        $page_title = 'Kelola Pengumuman';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pengumuman']
        ];

        $filter_tipe = $request->tipe;
        $filter_status = $request->status;
        $search = trim($request->search);

        $query = Pengumuman::query();

        if ($filter_tipe && in_array($filter_tipe, ['info', 'penting', 'promo'])) {
            $query->where('tipe', $filter_tipe);
        }
        if ($filter_status !== null && $filter_status !== '') {
            $query->where('is_active', $filter_status);
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        $rows = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.pengumuman.index', compact('page_title', 'breadcrumb', 'rows', 'filter_tipe', 'filter_status', 'search'));
    }

    public function pengumumanCreate()
    {
        $page_title = 'Tambah Pengumuman';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pengumuman', 'url' => route('admin.pengumuman.index')],
            ['label' => 'Tambah']
        ];

        return view('admin.pengumuman.create', compact('page_title', 'breadcrumb'));
    }

    public function pengumumanStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:200',
            'isi' => 'required',
            'tipe' => 'required|in:info,penting,promo',
            'tampil_di' => 'required|in:semua,landing,dashboard'
        ]);

        try {
            $is_active = $request->has('is_active') ? 1 : 0;

            $pengumuman = Pengumuman::create([
                'judul' => $request->judul,
                'isi' => $request->isi,
                'tipe' => $request->tipe,
                'tampil_di' => $request->tampil_di,
                'tanggal_mulai' => $request->tanggal_mulai ?: null,
                'tanggal_selesai' => $request->tanggal_selesai ?: null,
                'is_active' => $is_active,
                'created_by' => auth()->id()
            ]);

            log_activity('Tambah', 'Pengumuman', $pengumuman->id, "Menambah pengumuman: {$request->judul}");
            return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambah pengumuman: ' . $e->getMessage());
        }
    }

    public function pengumumanEdit($id)
    {
        $page_title = 'Edit Pengumuman';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pengumuman', 'url' => route('admin.pengumuman.index')],
            ['label' => 'Edit']
        ];

        $pengumuman = Pengumuman::findOrFail($id);

        return view('admin.pengumuman.edit', compact('page_title', 'breadcrumb', 'pengumuman'));
    }

    public function pengumumanUpdate(Request $request, $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        $request->validate([
            'judul' => 'required|max:200',
            'isi' => 'required',
            'tipe' => 'required|in:info,penting,promo',
            'tampil_di' => 'required|in:semua,landing,dashboard'
        ]);

        try {
            $is_active = $request->has('is_active') ? 1 : 0;

            $pengumuman->update([
                'judul' => $request->judul,
                'isi' => $request->isi,
                'tipe' => $request->tipe,
                'tampil_di' => $request->tampil_di,
                'tanggal_mulai' => $request->tanggal_mulai ?: null,
                'tanggal_selesai' => $request->tanggal_selesai ?: null,
                'is_active' => $is_active
            ]);

            log_activity('Ubah', 'Pengumuman', $id, "Mengubah pengumuman: {$request->judul}");
            return redirect()->route('admin.pengumuman.index')->with('success', 'Data pengumuman berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui pengumuman: ' . $e->getMessage());
        }
    }

    public function pengumumanDelete(Request $request, $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        try {
            $pengumuman->delete();
            log_activity('Hapus', 'Pengumuman', $id, "Menghapus pengumuman: {$pengumuman->judul}");
            return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.pengumuman.index')->with('error', 'Gagal menghapus pengumuman: ' . $e->getMessage());
        }
    }

    /**
     * Settings
     */
    public function pengaturanIndex()
    {
        $page_title = 'Pengaturan Situs';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Pengaturan']
        ];

        $rows = Pengaturan::orderBy('setting_group')->orderBy('urutan')->get();

        $groups = [];
        foreach ($rows as $row) {
            $groups[$row->setting_group][] = $row;
        }

        $group_info = [
            'umum' => ['label' => 'Umum', 'icon' => 'bi-gear'],
            'landing' => ['label' => 'Landing Page', 'icon' => 'bi-house'],
            'kontak' => ['label' => 'Kontak', 'icon' => 'bi-envelope'],
            'sistem' => ['label' => 'Sistem', 'icon' => 'bi-sliders'],
        ];

        return view('admin.pengaturan.index', compact('page_title', 'breadcrumb', 'groups', 'group_info'));
    }

    public function pengaturanUpdate(Request $request)
    {
        $all_settings = Pengaturan::orderBy('id')->get();
        $updated_count = 0;

        try {
            foreach ($all_settings as $setting) {
                $key = $setting->setting_key;
                $field_name = 'setting_' . $key;
                $new_value = $setting->setting_value;

                if ($setting->setting_type === 'image') {
                    if ($request->hasFile($field_name)) {
                        $file = $request->file($field_name);
                        
                        // Validate format
                        if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'])) {
                            return redirect()->route('admin.pengaturan.index')->with('error', "File {$setting->label} harus berformat JPG, PNG, atau WebP.");
                        }

                        // Generate filename
                        $filename = 'setting_' . $key . '_' . time() . '.' . $file->getClientOriginalExtension();
                        $file->move(public_path('assets/uploads'), $filename);

                        // Delete old file
                        $old_file = $request->input('current_' . $key);
                        if (!empty($old_file)) {
                            File::delete(public_path('assets/uploads/' . $old_file));
                        }
                        $new_value = $filename;
                    } else {
                        $new_value = $request->input('current_' . $key) ?? $setting->setting_value;
                    }
                } elseif ($setting->setting_type === 'boolean') {
                    $new_value = $request->has($field_name) ? '1' : '0';
                } else {
                    if ($request->has($field_name)) {
                        $new_value = trim($request->input($field_name));
                    }
                }

                if ($new_value !== $setting->setting_value) {
                    $setting->update(['setting_value' => $new_value]);
                    $updated_count++;
                }
            }

            log_activity('Ubah', 'Pengaturan', null, "Memperbarui {$updated_count} pengaturan situs");
            return redirect()->route('admin.pengaturan.index')->with('success', "Pengaturan berhasil disimpan ({$updated_count} perubahan).");
        } catch (\Exception $e) {
            return redirect()->route('admin.pengaturan.index')->with('error', 'Gagal menyimpan pengaturan: ' . $e->getMessage());
        }
    }

    /**
     * Logs
     */
    public function logIndex(Request $request)
    {
        $page_title = 'Log Aktivitas';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Log Aktivitas']
        ];

        $filter_user = (int)($request->user ?? 0);
        $filter_aksi = trim($request->aksi ?? '');
        $filter_modul = trim($request->modul ?? '');
        $filter_tanggal_mulai = $request->tanggal_mulai ?? '';
        $filter_tanggal_selesai = $request->tanggal_selesai ?? '';

        $query = LogAktivitas::with('user');

        if ($filter_user > 0) {
            $query->where('user_id', $filter_user);
        }
        if ($filter_aksi !== '') {
            $query->where('aksi', 'like', "%{$filter_aksi}%");
        }
        if ($filter_modul !== '') {
            $query->where('modul', $filter_modul);
        }
        if ($filter_tanggal_mulai !== '') {
            $query->whereDate('created_at', '>=', $filter_tanggal_mulai);
        }
        if ($filter_tanggal_selesai !== '') {
            $query->whereDate('created_at', '<=', $filter_tanggal_selesai);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(10);

        $users_list = User::orderBy('nama_lengkap', 'asc')->get();
        $modul_list = LogAktivitas::select('modul')
            ->whereNotNull('modul')
            ->where('modul', '!=', '')
            ->distinct()
            ->orderBy('modul', 'asc')
            ->pluck('modul')
            ->toArray();

        return view('admin.log.index', compact(
            'page_title', 'breadcrumb', 'logs', 'users_list', 'modul_list',
            'filter_user', 'filter_aksi', 'filter_modul',
            'filter_tanggal_mulai', 'filter_tanggal_selesai'
        ));
    }
}
