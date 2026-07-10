<?php

namespace App\Http\Controllers;

use App\Models\Pedagang;
use App\Models\SlotLapak;
use App\Models\Pembayaran;
use App\Models\GaleriPedagang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedagangController extends Controller
{
    const MAX_GALLERY_PHOTOS = 10;

    /**
     * Pedagang Dashboard
     */
    public function dashboard()
    {
        $user_id = auth()->id();
        $page_title = 'Dashboard Pedagang';
        $breadcrumb = [['label' => 'Dashboard']];

        // Get own pedagang record
        $pedagang = Pedagang::with('kategori')->where('user_id', $user_id)->first();

        if (!$pedagang) {
            return redirect()->back()->with('error', 'Data pedagang tidak ditemukan. Hubungi admin.');
        }

        $pedagang_id = $pedagang->id;

        // Profile completeness calculation
        $completeness = 0;
        $total_fields = 6;
        if (!empty($pedagang->foto_usaha)) $completeness++;
        if (!empty($pedagang->deskripsi_usaha)) $completeness++;
        if (!empty($pedagang->no_whatsapp)) $completeness++;
        if (!empty($pedagang->jam_buka)) $completeness++;
        if (!empty($pedagang->hari_operasi)) $completeness++;

        $gallery_count = GaleriPedagang::where('pedagang_id', $pedagang_id)->count();
        if ($gallery_count > 0) $completeness++;

        $completeness_pct = round(($completeness / $total_fields) * 100);

        // Slot info
        $slot = SlotLapak::where('pedagang_id', $pedagang_id)->first();

        // Current period payment status
        $today = now()->toDateString();
        $current_payment = Pembayaran::where('pedagang_id', $pedagang_id)
            ->where('periode_mulai', '<=', $today)
            ->where('periode_selesai', '>=', $today)
            ->where('status', 'lunas')
            ->orderBy('periode_selesai', 'desc')
            ->first();

        // Last 5 payments
        $recent_payments = Pembayaran::with('slot')
            ->where('pedagang_id', $pedagang_id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Gallery preview
        $gallery = GaleriPedagang::where('pedagang_id', $pedagang_id)
            ->orderBy('urutan', 'asc')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // YTD total paid
        $total_paid_year = Pembayaran::where('pedagang_id', $pedagang_id)
            ->where('status', 'lunas')
            ->whereYear('tanggal_bayar', date('Y'))
            ->sum('jumlah_bayar');

        // Months active
        $months_active = Pembayaran::where('pedagang_id', $pedagang_id)
            ->where('status', 'lunas')
            ->selectRaw("COUNT(DISTINCT DATE_FORMAT(periode_mulai, '%Y-%m')) as cnt")
            ->first()->cnt;

        return view('pedagang.dashboard', compact(
            'page_title',
            'breadcrumb',
            'pedagang',
            'completeness_pct',
            'gallery_count',
            'slot',
            'current_payment',
            'recent_payments',
            'gallery',
            'total_paid_year',
            'months_active'
        ));
    }

    /**
     * Profile index
     */
    public function profilIndex()
    {
        $user_id = auth()->id();
        $page_title = 'Profil Usaha';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('pedagang.dashboard')],
            ['label' => 'Profil Usaha']
        ];

        $pedagang = Pedagang::with('kategori')->where('user_id', $user_id)->first();

        if (!$pedagang) {
            return redirect()->route('pedagang.dashboard')->with('error', 'Data pedagang tidak ditemukan.');
        }

        $slot = SlotLapak::where('pedagang_id', $pedagang->id)->first();

        return view('pedagang.profil.index', compact('page_title', 'breadcrumb', 'pedagang', 'slot'));
    }

    /**
     * Update profile details
     */
    public function profilUpdate(Request $request)
    {
        $user_id = auth()->id();

        $pedagang = Pedagang::where('user_id', $user_id)->first();
        if (!$pedagang) {
            return redirect()->route('pedagang.dashboard')->with('error', 'Data pedagang tidak ditemukan.');
        }

        // Validate
        $request->validate([
            'nama_usaha' => 'required|string|max:150',
            'deskripsi_usaha' => 'nullable|string',
            'alamat' => 'nullable|string',
            'no_whatsapp' => 'nullable|string|max:20',
            'jam_buka' => 'nullable|string|max:50',
            'hari_operasi' => 'nullable|string|max:100',
            'foto_usaha' => 'nullable|image|max:2048'
        ]);

        $foto_usaha = $pedagang->foto_usaha;
        if ($request->hasFile('foto_usaha')) {
            $file = $request->file('foto_usaha');
            $filename = uniqid('img_', true) . '.' . strtolower($file->getClientOriginalExtension());
            
            if (!file_exists(public_path('assets/uploads/pedagang'))) {
                mkdir(public_path('assets/uploads/pedagang'), 0755, true);
            }
            $file->move(public_path('assets/uploads/pedagang'), $filename);

            // Delete old photo if exists
            if ($pedagang->foto_usaha && file_exists(public_path('assets/uploads/' . $pedagang->foto_usaha))) {
                unlink(public_path('assets/uploads/' . $pedagang->foto_usaha));
            }
            $foto_usaha = 'pedagang/' . $filename;
        }

        try {
            $pedagang->update([
                'nama_usaha' => trim($request->input('nama_usaha')),
                'deskripsi_usaha' => trim((string) $request->input('deskripsi_usaha', '')),
                'alamat' => trim((string) $request->input('alamat', '')),
                'no_whatsapp' => trim((string) $request->input('no_whatsapp', '')),
                'jam_buka' => trim((string) $request->input('jam_buka', '')),
                'hari_operasi' => trim((string) $request->input('hari_operasi', '')),
                'foto_usaha' => $foto_usaha
            ]);

            log_activity('update', 'profil_pedagang', $pedagang->id, "Update profil usaha: {$pedagang->nama_usaha}");
            return redirect()->route('pedagang.profil.index')->with('success', 'Profil usaha berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('pedagang.profil.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Gallery list
     */
    public function galeriIndex()
    {
        $user_id = auth()->id();
        $page_title = 'Galeri Foto';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('pedagang.dashboard')],
            ['label' => 'Galeri Foto']
        ];

        $pedagang = Pedagang::where('user_id', $user_id)->first();
        if (!$pedagang) {
            return redirect()->route('pedagang.dashboard')->with('error', 'Data pedagang tidak ditemukan.');
        }

        $gallery = GaleriPedagang::where('pedagang_id', $pedagang->id)
            ->orderBy('urutan', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        $can_upload = count($gallery) < self::MAX_GALLERY_PHOTOS;
        $max_photos = self::MAX_GALLERY_PHOTOS;

        return view('pedagang.galeri.index', compact('page_title', 'breadcrumb', 'gallery', 'can_upload', 'max_photos'));
    }

    /**
     * Upload photo to gallery
     */
    public function galeriStore(Request $request)
    {
        $user_id = auth()->id();

        $pedagang = Pedagang::where('user_id', $user_id)->first();
        if (!$pedagang) {
            return redirect()->route('pedagang.dashboard')->with('error', 'Data pedagang tidak ditemukan.');
        }

        $count = GaleriPedagang::where('pedagang_id', $pedagang->id)->count();
        if ($count >= self::MAX_GALLERY_PHOTOS) {
            return redirect()->route('pedagang.galeri.index')->with('error', 'Batas maksimal ' . self::MAX_GALLERY_PHOTOS . ' foto telah tercapai.');
        }

        // Validate
        $request->validate([
            'foto' => 'required|image|max:2048',
            'judul' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string'
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = uniqid('img_', true) . '.' . strtolower($file->getClientOriginalExtension());
            
            if (!file_exists(public_path('assets/uploads/galeri'))) {
                mkdir(public_path('assets/uploads/galeri'), 0755, true);
            }
            $file->move(public_path('assets/uploads/galeri'), $filename);

            try {
                $gallery = GaleriPedagang::create([
                    'pedagang_id' => $pedagang->id,
                    'judul' => trim((string) $request->input('judul', '')),
                    'file_foto' => 'galeri/' . $filename,
                    'deskripsi' => trim((string) $request->input('deskripsi', '')),
                    'urutan' => $count + 1,
                    'is_active' => 1
                ]);

                log_activity('create', 'galeri', $gallery->id, "Upload foto galeri: " . ($request->input('judul') ?: 'Tanpa judul'));
                return redirect()->route('pedagang.galeri.index')->with('success', 'Foto berhasil diupload.');
            } catch (\Exception $e) {
                if (file_exists(public_path('assets/uploads/galeri/' . $filename))) {
                    unlink(public_path('assets/uploads/galeri/' . $filename));
                }
                return redirect()->route('pedagang.galeri.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        return redirect()->route('pedagang.galeri.index')->with('error', 'Pilih file foto untuk diupload.');
    }

    /**
     * Delete gallery photo
     */
    public function galeriDelete(Request $request, $id)
    {
        $user_id = auth()->id();

        $pedagang = Pedagang::where('user_id', $user_id)->first();
        if (!$pedagang) {
            return redirect()->route('pedagang.dashboard')->with('error', 'Data pedagang tidak ditemukan.');
        }

        $photo = GaleriPedagang::where('id', $id)->where('pedagang_id', $pedagang->id)->first();

        if (!$photo) {
            return redirect()->route('pedagang.galeri.index')->with('error', 'Foto tidak ditemukan atau bukan milik Anda.');
        }

        try {
            // Delete physical file
            if ($photo->file_foto && file_exists(public_path('assets/uploads/' . $photo->file_foto))) {
                unlink(public_path('assets/uploads/' . $photo->file_foto));
            }

            $photo->delete();

            log_activity('delete', 'galeri', $id, "Hapus foto galeri: " . ($photo->judul ?? 'Tanpa judul'));
            return redirect()->route('pedagang.galeri.index')->with('success', 'Foto berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('pedagang.galeri.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Slot info
     */
    public function slotIndex()
    {
        $user_id = auth()->id();
        $page_title = 'Info Slot Lapak';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('pedagang.dashboard')],
            ['label' => 'Slot Lapak']
        ];

        $pedagang = Pedagang::where('user_id', $user_id)->first();
        if (!$pedagang) {
            return redirect()->route('pedagang.dashboard')->with('error', 'Data pedagang tidak ditemukan.');
        }

        $slot = SlotLapak::where('pedagang_id', $pedagang->id)->first();

        $recent_payments = [];
        $current_payment = null;
        if ($slot) {
            $recent_payments = Pembayaran::where('pedagang_id', $pedagang->id)
                ->where('slot_id', $slot->id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $current_payment = Pembayaran::where('pedagang_id', $pedagang->id)
                ->where('slot_id', $slot->id)
                ->where('status', 'lunas')
                ->where('periode_selesai', '>=', now()->toDateString())
                ->first();
        }

        return view('pedagang.slot.index', compact('page_title', 'breadcrumb', 'slot', 'recent_payments', 'current_payment'));
    }

    /**
     * Payment history list
     */
    public function pembayaranIndex()
    {
        $user_id = auth()->id();
        $page_title = 'Riwayat Pembayaran';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('pedagang.dashboard')],
            ['label' => 'Riwayat Pembayaran']
        ];

        $pedagang = Pedagang::where('user_id', $user_id)->first();
        if (!$pedagang) {
            return redirect()->route('pedagang.dashboard')->with('error', 'Data pedagang tidak ditemukan.');
        }

        $payments = Pembayaran::where('pedagang_id', $pedagang->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pedagang.pembayaran.index', compact('page_title', 'breadcrumb', 'payments'));
    }

    /**
     * Pay rent page (displays interactive QRIS code)
     */
    public function pembayaranBayar()
    {
        $user_id = auth()->id();
        $page_title = 'Bayar Lapak via QRIS';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('pedagang.dashboard')],
            ['label' => 'Riwayat Pembayaran', 'url' => route('pedagang.pembayaran.index')],
            ['label' => 'Bayar via QRIS']
        ];

        $pedagang = Pedagang::where('user_id', $user_id)->first();
        if (!$pedagang) {
            return redirect()->route('pedagang.dashboard')->with('error', 'Data pedagang tidak ditemukan.');
        }

        $slot = SlotLapak::where('pedagang_id', $pedagang->id)->where('status', 'terisi')->first();
        if (!$slot) {
            return redirect()->route('pedagang.pembayaran.index')->with('error', 'Anda tidak memiliki slot lapak yang aktif. Silakan hubungi admin/petugas untuk penetapan slot.');
        }

        $kode_pembayaran = generate_kode_pembayaran();

        // Determine next start date
        $last_payment = Pembayaran::where('pedagang_id', $pedagang->id)
            ->where('status', 'lunas')
            ->orderBy('periode_selesai', 'desc')
            ->first();

        if ($last_payment) {
            $next_start_date = $last_payment->periode_selesai->addDay()->format('Y-m-d');
        } else {
            $next_start_date = now()->format('Y-m-d');
        }

        return view('pedagang.pembayaran.pay', compact(
            'page_title',
            'breadcrumb',
            'pedagang',
            'slot',
            'kode_pembayaran',
            'next_start_date'
        ));
    }

    /**
     * Submit simulated payment screenshot
     */
    public function pembayaranStore(Request $request)
    {
        $user_id = auth()->id();

        $pedagang = Pedagang::where('user_id', $user_id)->first();
        if (!$pedagang) {
            return redirect()->route('pedagang.dashboard')->with('error', 'Data pedagang tidak ditemukan.');
        }

        $slot = SlotLapak::where('pedagang_id', $pedagang->id)->where('status', 'terisi')->first();
        if (!$slot) {
            return redirect()->route('pedagang.pembayaran.index')->with('error', 'Anda tidak memiliki slot lapak yang aktif.');
        }

        // Validate
        $request->validate([
            'periode_tipe' => 'required|in:harian,mingguan,bulanan',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
            'jumlah_bayar' => 'required|numeric|min:0',
            'bukti_bayar' => 'required|image|max:2048',
            'keterangan' => 'nullable|string'
        ]);

        $periode_tipe = $request->input('periode_tipe');
        $periode_mulai = $request->input('periode_mulai');
        $periode_selesai = $request->input('periode_selesai');
        $jumlah_bayar = (float)$request->input('jumlah_bayar');
        $keterangan = trim((string) $request->input('keterangan', ''));

        // Handle upload
        $bukti_filename = null;
        if ($request->hasFile('bukti_bayar')) {
            $file = $request->file('bukti_bayar');
            $filename = uniqid('img_', true) . '.' . strtolower($file->getClientOriginalExtension());
            
            if (!file_exists(public_path('assets/uploads/pembayaran'))) {
                mkdir(public_path('assets/uploads/pembayaran'), 0755, true);
            }
            $file->move(public_path('assets/uploads/pembayaran'), $filename);
            $bukti_filename = 'pembayaran/' . $filename;
        }

        try {
            DB::beginTransaction();

            $kode = generate_kode_pembayaran();

            $payment = Pembayaran::create([
                'kode_pembayaran' => $kode,
                'pedagang_id' => $pedagang->id,
                'slot_id' => $slot->id,
                'periode_tipe' => $periode_tipe,
                'tanggal_bayar' => now()->toDateString(),
                'periode_mulai' => $periode_mulai,
                'periode_selesai' => $periode_selesai,
                'jumlah_bayar' => $jumlah_bayar,
                'metode_bayar' => 'transfer',
                'bukti_bayar' => $bukti_filename,
                'status' => 'pending',
                'keterangan' => $keterangan ?: 'Pembayaran mandiri via QRIS. Menunggu verifikasi bukti transfer.',
                'recorded_by' => null
            ]);

            log_activity('create', 'pembayaran', $payment->id, "Pembayaran QRIS mandiri {$kode} oleh pedagang {$pedagang->nama_usaha} sebesar " . format_rupiah($jumlah_bayar));

            // Notify all officers & admins
            $staffs = User::whereIn('role', ['admin', 'petugas'])->where('is_active', 1)->get();
            foreach ($staffs as $staff) {
                $link = ($staff->role === 'admin') 
                    ? route('admin.pembayaran.show', $payment->id) 
                    : route('petugas.pembayaran.show', $payment->id);
                
                create_notification(
                    $staff->id,
                    'Persetujuan QRIS Baru',
                    "Pedagang {$pedagang->nama_usaha} membayar " . format_rupiah($jumlah_bayar) . " via QRIS. Butuh ACC.",
                    'peringatan',
                    $link
                );
            }

            DB::commit();
            return redirect()->route('pedagang.pembayaran.show', $payment->id)->with('success', 'Pembayaran QRIS berhasil dikirim! Menunggu petugas melakukan verifikasi bukti transfer Anda.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($bukti_filename && file_exists(public_path('assets/uploads/' . $bukti_filename))) {
                unlink(public_path('assets/uploads/' . $bukti_filename));
            }
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    /**
     * Show payment detail
     */
    public function pembayaranShow($id)
    {
        $user_id = auth()->id();

        $pedagang = Pedagang::where('user_id', $user_id)->first();
        if (!$pedagang) {
            return redirect()->route('pedagang.dashboard')->with('error', 'Data pedagang tidak ditemukan.');
        }

        $payment = Pembayaran::with(['slot', 'recorder'])
            ->where('id', $id)
            ->where('pedagang_id', $pedagang->id)
            ->first();

        if (!$payment) {
            return redirect()->route('pedagang.pembayaran.index')->with('error', 'Pembayaran tidak ditemukan.');
        }

        $page_title = 'Detail Pembayaran - ' . $payment->kode_pembayaran;
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('pedagang.dashboard')],
            ['label' => 'Riwayat Pembayaran', 'url' => route('pedagang.pembayaran.index')],
            ['label' => 'Detail']
        ];

        return view('pedagang.pembayaran.detail', compact('page_title', 'breadcrumb', 'payment'));
    }
}
