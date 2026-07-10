<?php

namespace App\Http\Controllers;

use App\Models\Pedagang;
use App\Models\SlotLapak;
use App\Models\Pembayaran;
use App\Models\User;
use App\Models\KategoriDagangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetugasController extends Controller
{
    /**
     * Petugas Dashboard
     */
    public function dashboard()
    {
        $user_id = auth()->id();
        $page_title = 'Dashboard Petugas';
        $breadcrumb = [['label' => 'Dashboard']];

        // Stat Cards
        $pedagang_aktif = Pedagang::where('status', 'aktif')->count();

        $bayar_hari_ini = Pembayaran::whereDate('tanggal_bayar', now()->toDateString())
            ->where('recorded_by', $user_id)
            ->selectRaw('count(*) as jml, COALESCE(sum(jumlah_bayar), 0) as total')
            ->first();

        $pending_payment = Pembayaran::where('status', 'pending')->count();

        // Slot Overview
        $slot_tersedia = SlotLapak::where('status', 'tersedia')->count();
        $slot_terisi = SlotLapak::where('status', 'terisi')->count();
        $slot_perbaikan = SlotLapak::where('status', 'perbaikan')->count();
        $slot_dipesan = SlotLapak::where('status', 'dipesan')->count();
        $total_slot = $slot_tersedia + $slot_terisi + $slot_perbaikan + $slot_dipesan;

        // Recent Payments by current petugas
        $recent_payments = Pembayaran::with(['pedagang', 'slot'])
            ->where('recorded_by', $user_id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('petugas.dashboard', compact(
            'page_title',
            'breadcrumb',
            'pedagang_aktif',
            'bayar_hari_ini',
            'pending_payment',
            'slot_tersedia',
            'slot_terisi',
            'slot_perbaikan',
            'slot_dipesan',
            'total_slot',
            'recent_payments'
        ));
    }

    /**
     * Merchant List
     */
    public function pedagangIndex(Request $request)
    {
        $page_title = 'Daftar Pedagang';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('petugas.dashboard')],
            ['label' => 'Pedagang']
        ];

        $search = trim($request->input('search', ''));
        $status = $request->input('status', '');

        $query = Pedagang::with(['user', 'kategori', 'slot']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_usaha', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($qu) use ($search) {
                      $qu->where('nama_lengkap', 'like', "%{$search}%");
                  });
            });
        }

        if (in_array($status, ['aktif', 'nonaktif', 'menunggu'])) {
            $query->where('status', $status);
        }

        $pedagangs = $query->orderBy('nama_usaha', 'asc')->paginate(10)->withQueryString();

        return view('petugas.pedagang.index', compact(
            'page_title',
            'breadcrumb',
            'pedagangs',
            'search',
            'status'
        ));
    }

    /**
     * Merchant Detail
     */
    public function pedagangShow($id)
    {
        $pedagang = Pedagang::with(['user', 'kategori', 'slot', 'galeri'])->find($id);

        if (!$pedagang) {
            return redirect()->route('petugas.pedagang.index')->with('error', 'Pedagang tidak ditemukan.');
        }

        $page_title = 'Detail Pedagang - ' . $pedagang->nama_usaha;
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('petugas.dashboard')],
            ['label' => 'Pedagang', 'url' => route('petugas.pedagang.index')],
            ['label' => 'Detail']
        ];

        $slot = $pedagang->slot;

        $payments = Pembayaran::with('slot')
            ->where('pedagang_id', $id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        $gallery = $pedagang->galeri()
            ->orderBy('urutan', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('petugas.pedagang.detail', compact(
            'page_title',
            'breadcrumb',
            'pedagang',
            'slot',
            'payments',
            'gallery'
        ));
    }

    /**
     * Approve or Reject Merchant Status
     */
    public function pedagangApprove(Request $request, $id)
    {
        $pedagang = Pedagang::find($id);
        if (!$pedagang) {
            return redirect()->route('petugas.pedagang.index')->with('error', 'Pedagang tidak ditemukan.');
        }

        $new_status = $request->input('new_status', 'aktif');
        if (!in_array($new_status, ['aktif', 'nonaktif'])) {
            $new_status = 'aktif';
        }

        try {
            DB::beginTransaction();

            $user = $pedagang->user;

            if ($new_status === 'aktif') {
                $pedagang->update([
                    'status' => 'aktif',
                    'tanggal_bergabung' => $pedagang->tanggal_bergabung ?? now()->toDateString()
                ]);

                if ($user) {
                    $user->update(['is_active' => 1]);
                }

                create_notification(
                    $pedagang->user_id,
                    'Pendaftaran Disetujui',
                    'Selamat! Pendaftaran pedagang Anda telah disetujui.',
                    'sukses',
                    route('pedagang.dashboard')
                );

                log_activity('Approve', 'Pedagang', $id, "Menyetujui pedagang: {$pedagang->nama_usaha}");
                $message = 'Pedagang berhasil disetujui.';
            } else {
                $pedagang->update(['status' => 'nonaktif']);

                if ($user) {
                    $user->update(['is_active' => 0]);
                }

                create_notification(
                    $pedagang->user_id,
                    'Pendaftaran Ditolak',
                    'Mohon maaf, pendaftaran pedagang Anda belum dapat disetujui. Silakan hubungi petugas/admin untuk informasi lebih lanjut.',
                    'peringatan',
                    route('pedagang.dashboard')
                );

                log_activity('Reject', 'Pedagang', $id, "Menolak pedagang: {$pedagang->nama_usaha}");
                $message = 'Pedagang berhasil ditolak.';
            }

            DB::commit();
            return redirect()->route('petugas.pedagang.show', $id)->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('petugas.pedagang.show', $id)->with('error', 'Gagal memproses pedagang: ' . $e->getMessage());
        }
    }

    /**
     * Slot lapak listing
     */
    public function slotIndex()
    {
        $page_title = 'Daftar Slot Lapak';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('petugas.dashboard')],
            ['label' => 'Slot Lapak']
        ];

        $slots = SlotLapak::with('pedagang')->orderBy('kode_slot', 'asc')->get();

        return view('petugas.slot.index', compact('page_title', 'breadcrumb', 'slots'));
    }

    /**
     * Slot assignment form
     */
    public function slotAssignForm($id)
    {
        $slot = SlotLapak::with('pedagang')->find($id);
        if (!$slot) {
            return redirect()->route('petugas.slot.index')->with('error', 'Slot tidak ditemukan.');
        }

        $page_title = 'Assign Slot - ' . $slot->kode_slot;
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('petugas.dashboard')],
            ['label' => 'Slot Lapak', 'url' => route('petugas.slot.index')],
            ['label' => 'Assign']
        ];

        // Fetch active merchants without a slot (for assignment)
        $unassigned_merchants = Pedagang::with('user')
            ->where('status', 'aktif')
            ->whereDoesntHave('slot')
            ->orderBy('nama_usaha', 'asc')
            ->get();

        return view('petugas.slot.assign', compact(
            'page_title',
            'breadcrumb',
            'slot',
            'unassigned_merchants'
        ));
    }

    /**
     * Assign or unassign merchant to slot
     */
    public function slotAssign(Request $request, $id)
    {
        $slot = SlotLapak::find($id);
        if (!$slot) {
            return redirect()->route('petugas.slot.index')->with('error', 'Slot tidak ditemukan.');
        }

        $action = $request->input('action');

        try {
            DB::beginTransaction();

            if ($action === 'assign') {
                $pedagang_id = $request->input('pedagang_id');
                if (!$pedagang_id) {
                    return redirect()->route('petugas.slot.assign.form', $id)->with('error', 'Pilih pedagang terlebih dahulu.');
                }

                $pedagang = Pedagang::where('id', $pedagang_id)->where('status', 'aktif')->first();
                if (!$pedagang) {
                    return redirect()->route('petugas.slot.assign.form', $id)->with('error', 'Pedagang tidak valid atau tidak aktif.');
                }

                // Check merchant doesn't already have another slot
                $existing_slot = SlotLapak::where('pedagang_id', $pedagang_id)->where('id', '!=', $id)->first();
                if ($existing_slot) {
                    return redirect()->route('petugas.slot.assign.form', $id)->with('error', 'Pedagang sudah memiliki slot lain.');
                }

                $slot->update([
                    'pedagang_id' => $pedagang_id,
                    'status' => 'terisi',
                ]);

                log_activity('assign', 'slot', $id, "Assign pedagang #{$pedagang_id} ({$pedagang->nama_usaha}) ke slot {$slot->kode_slot}");

                create_notification(
                    $pedagang->user_id,
                    'Slot Ditetapkan',
                    "Anda telah ditetapkan di slot {$slot->kode_slot}.",
                    'sukses',
                    route('pedagang.slot.index')
                );

                $message = "Pedagang {$pedagang->nama_usaha} berhasil di-assign ke slot {$slot->kode_slot}.";
            } elseif ($action === 'unassign') {
                if (!$slot->pedagang_id) {
                    return redirect()->route('petugas.slot.assign.form', $id)->with('warning', 'Slot ini tidak memiliki pedagang.');
                }

                $pedagang = Pedagang::find($slot->pedagang_id);

                $slot->update([
                    'pedagang_id' => null,
                    'status' => 'tersedia',
                ]);

                log_activity('unassign', 'slot', $id, "Unassign pedagang dari slot {$slot->kode_slot}");

                if ($pedagang) {
                    create_notification(
                        $pedagang->user_id,
                        'Slot Dilepas',
                        "Anda telah dilepas dari slot {$slot->kode_slot}.",
                        'peringatan',
                        route('pedagang.slot.index')
                    );
                }

                $message = "Pedagang berhasil dilepas dari slot {$slot->kode_slot}.";
            } else {
                return redirect()->route('petugas.slot.assign.form', $id)->with('error', 'Aksi tidak valid.');
            }

            DB::commit();
            return redirect()->route('petugas.slot.assign.form', $id)->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('petugas.slot.assign.form', $id)->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Payments List
     */
    public function pembayaranIndex(Request $request)
    {
        $page_title = 'Daftar Pembayaran';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('petugas.dashboard')],
            ['label' => 'Pembayaran']
        ];

        $search = trim($request->input('search', ''));
        $status = $request->input('status', '');
        $date_from = $request->input('date_from', '');
        $date_to = $request->input('date_to', '');

        $query = Pembayaran::with(['pedagang', 'slot', 'recorder']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('kode_pembayaran', 'like', "%{$search}%")
                  ->orWhereHas('pedagang', function ($qp) use ($search) {
                      $qp->where('nama_usaha', 'like', "%{$search}%");
                  });
            });
        }

        if (in_array($status, ['lunas', 'pending', 'gagal'])) {
            $query->where('status', $status);
        }

        if ($date_from !== '') {
            $query->where('tanggal_bayar', '>=', $date_from);
        }

        if ($date_to !== '') {
            $query->where('tanggal_bayar', '<=', $date_to);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('petugas.pembayaran.index', compact(
            'page_title',
            'breadcrumb',
            'payments',
            'search',
            'status',
            'date_from',
            'date_to'
        ));
    }

    /**
     * Create new payment form
     */
    public function pembayaranCreate()
    {
        $page_title = 'Catat Pembayaran Baru';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('petugas.dashboard')],
            ['label' => 'Pembayaran', 'url' => route('petugas.pembayaran.index')],
            ['label' => 'Catat Baru']
        ];

        // Fetch active merchants with slots
        $merchants = Pedagang::with(['user', 'slot'])
            ->where('status', 'aktif')
            ->whereHas('slot', function ($q) {
                $q->where('status', 'terisi');
            })
            ->get();

        // Build merchant data array for JSON encoding (used by JS auto-fill)
        $merchant_data = [];
        foreach ($merchants as $m) {
            $merchant_data[$m->id] = [
                'slot_id' => $m->slot->id,
                'kode_slot' => $m->slot->kode_slot,
                'harga_harian' => (float)$m->slot->harga_harian,
                'harga_mingguan' => (float)($m->slot->harga_mingguan ?? 0),
                'harga_bulanan' => (float)($m->slot->harga_bulanan ?? 0),
            ];
        }

        return view('petugas.pembayaran.create', compact(
            'page_title',
            'breadcrumb',
            'merchants',
            'merchant_data'
        ));
    }

    /**
     * Store a payment record
     */
    public function pembayaranStore(Request $request)
    {
        $user_id = auth()->id();

        // Validate
        $request->validate([
            'pedagang_id' => 'required|integer',
            'slot_id' => 'required|integer',
            'periode_tipe' => 'required|in:harian,mingguan,bulanan',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
            'jumlah_bayar' => 'required|numeric|min:0',
            'metode_bayar' => 'required|in:tunai,transfer',
            'bukti_bayar' => 'nullable|image|max:2048'
        ]);

        $pedagang_id = (int)$request->input('pedagang_id');
        $slot_id = (int)$request->input('slot_id');
        $periode_tipe = $request->input('periode_tipe');
        $periode_mulai = $request->input('periode_mulai');
        $periode_selesai = $request->input('periode_selesai');
        $jumlah_bayar = (float)$request->input('jumlah_bayar');
        $metode_bayar = $request->input('metode_bayar');
        $keterangan = trim($request->input('keterangan', ''));

        $pedagang = Pedagang::where('id', $pedagang_id)->where('status', 'aktif')->first();
        if (!$pedagang) {
            return redirect()->back()->withInput()->with('error', 'Pedagang tidak ditemukan atau tidak aktif.');
        }

        $slot = SlotLapak::where('id', $slot_id)->where('pedagang_id', $pedagang_id)->first();
        if (!$slot) {
            return redirect()->back()->withInput()->with('error', 'Slot tidak valid untuk pedagang ini.');
        }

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
                'pedagang_id' => $pedagang_id,
                'slot_id' => $slot_id,
                'periode_tipe' => $periode_tipe,
                'tanggal_bayar' => now()->toDateString(),
                'periode_mulai' => $periode_mulai,
                'periode_selesai' => $periode_selesai,
                'jumlah_bayar' => $jumlah_bayar,
                'metode_bayar' => $metode_bayar,
                'bukti_bayar' => $bukti_filename,
                'status' => 'pending',
                'keterangan' => $keterangan ?: null,
                'recorded_by' => $user_id
            ]);

            log_activity('create', 'pembayaran', $payment->id, "Catat pembayaran {$kode} untuk {$pedagang->nama_usaha} sebesar " . format_rupiah($jumlah_bayar));

            create_notification(
                $pedagang->user_id,
                'Pembayaran Dicatat',
                "Pembayaran {$kode} sebesar " . format_rupiah($jumlah_bayar) . " telah dicatat. Menunggu verifikasi.",
                'info',
                route('pedagang.pembayaran.show', $payment->id)
            );

            DB::commit();
            return redirect()->route('petugas.pembayaran.show', $payment->id)->with('success', "Pembayaran {$kode} berhasil dicatat.");
        } catch (\Exception $e) {
            DB::rollBack();
            if ($bukti_filename && file_exists(public_path('assets/uploads/' . $bukti_filename))) {
                unlink(public_path('assets/uploads/' . $bukti_filename));
            }
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Payment detail
     */
    public function pembayaranShow($id)
    {
        $payment = Pembayaran::with(['pedagang.user', 'slot', 'recorder'])->find($id);

        if (!$payment) {
            return redirect()->route('petugas.pembayaran.index')->with('error', 'Pembayaran tidak ditemukan.');
        }

        $page_title = 'Detail Pembayaran - ' . $payment->kode_pembayaran;
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('petugas.dashboard')],
            ['label' => 'Pembayaran', 'url' => route('petugas.pembayaran.index')],
            ['label' => 'Detail']
        ];

        return view('petugas.pembayaran.detail', compact(
            'page_title',
            'breadcrumb',
            'payment'
        ));
    }

    /**
     * Verify payment (set status to lunas)
     */
    public function pembayaranVerify(Request $request, $id)
    {
        $payment = Pembayaran::with(['pedagang.user'])->find($id);

        if (!$payment) {
            return redirect()->route('petugas.pembayaran.index')->with('error', 'Pembayaran tidak ditemukan.');
        }

        if ($payment->status !== 'pending') {
            return redirect()->route('petugas.pembayaran.show', $id)->with('warning', 'Pembayaran ini sudah diverifikasi or berstatus ' . $payment->status . '.');
        }

        try {
            DB::beginTransaction();

            $payment->update([
                'status' => 'lunas',
                'recorded_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            log_activity('verify', 'pembayaran', $id, "Verifikasi pembayaran {$payment->kode_pembayaran} untuk {$payment->pedagang->nama_usaha}");

            create_notification(
                $payment->pedagang->user_id,
                'Pembayaran Diverifikasi',
                "Pembayaran {$payment->kode_pembayaran} sebesar " . format_rupiah($payment->jumlah_bayar) . " telah diverifikasi dan dinyatakan lunas.",
                'sukses',
                route('pedagang.pembayaran.show', $id)
            );

            DB::commit();
            return redirect()->route('petugas.pembayaran.show', $id)->with('success', "Pembayaran {$payment->kode_pembayaran} berhasil diverifikasi.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('petugas.pembayaran.show', $id)->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Reject payment (set status to gagal)
     */
    public function pembayaranReject(Request $request, $id)
    {
        $payment = Pembayaran::with(['pedagang.user'])->find($id);

        if (!$payment) {
            return redirect()->route('petugas.pembayaran.index')->with('error', 'Pembayaran tidak ditemukan.');
        }

        $alasan = trim($request->input('keterangan', ''));
        if (empty($alasan)) {
            return redirect()->route('petugas.pembayaran.show', $id)->with('error', 'Alasan penolakan wajib diisi.');
        }

        if ($payment->status !== 'pending') {
            return redirect()->route('petugas.pembayaran.show', $id)->with('warning', 'Pembayaran ini sudah diverifikasi or berstatus ' . $payment->status . '.');
        }

        try {
            DB::beginTransaction();

            $new_keterangan = ($payment->keterangan ? $payment->keterangan . "\n" : "") . "DITOLAK: " . $alasan;

            $payment->update([
                'status' => 'gagal',
                'recorded_by' => auth()->id(),
                'verified_at' => now(),
                'keterangan' => $new_keterangan,
            ]);

            log_activity('reject', 'pembayaran', $id, "Menolak pembayaran {$payment->kode_pembayaran} untuk {$payment->pedagang->nama_usaha}. Alasan: {$alasan}");

            create_notification(
                $payment->pedagang->user_id,
                'Pembayaran Ditolak',
                "Pembayaran {$payment->kode_pembayaran} sebesar " . format_rupiah($payment->jumlah_bayar) . " ditolak petugas. Alasan: {$alasan}",
                'bahaya',
                route('pedagang.pembayaran.show', $id)
            );

            DB::commit();
            return redirect()->route('petugas.pembayaran.show', $id)->with('success', "Pembayaran {$payment->kode_pembayaran} berhasil ditolak.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('petugas.pembayaran.show', $id)->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Laporan index
     */
    public function laporanIndex(Request $request)
    {
        $page_title = 'Laporan Pembayaran';
        $breadcrumb = [
            ['label' => 'Dashboard', 'url' => route('petugas.dashboard')],
            ['label' => 'Laporan Pembayaran']
        ];

        $date_from = $request->input('date_from', date('Y-m-01'));
        $date_to = $request->input('date_to', date('Y-m-d'));

        // Detailed list in the range
        $payments = Pembayaran::with(['pedagang', 'slot', 'recorder'])
            ->whereBetween('tanggal_bayar', [$date_from, $date_to])
            ->orderBy('tanggal_bayar', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Summary calculations
        $summary = [
            'total_count' => $payments->count(),
            'total_lunas' => $payments->where('status', 'lunas')->sum('jumlah_bayar'),
            'total_pending' => $payments->where('status', 'pending')->sum('jumlah_bayar'),
            'total_gagal' => $payments->where('status', 'gagal')->sum('jumlah_bayar'),
            'total_tunai' => $payments->where('status', 'lunas')->where('metode_bayar', 'tunai')->sum('jumlah_bayar'),
            'total_transfer' => $payments->where('status', 'lunas')->where('metode_bayar', 'transfer')->sum('jumlah_bayar'),
            'count_lunas' => $payments->where('status', 'lunas')->count(),
            'count_pending' => $payments->where('status', 'pending')->count(),
            'count_gagal' => $payments->where('status', 'gagal')->count(),
        ];

        return view('petugas.laporan.pembayaran', compact(
            'page_title',
            'breadcrumb',
            'payments',
            'date_from',
            'date_to',
            'summary'
        ));
    }

    /**
     * Export reports to CSV
     */
    public function laporanExport(Request $request)
    {
        $date_from = $request->input('date_from', date('Y-m-01'));
        $date_to = $request->input('date_to', date('Y-m-d'));

        $payments = Pembayaran::with(['pedagang', 'slot', 'recorder'])
            ->whereBetween('tanggal_bayar', [$date_from, $date_to])
            ->orderBy('tanggal_bayar', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'laporan_pembayaran_' . $date_from . '_' . $date_to . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($payments) {
            $output = fopen('php://output', 'w');
            
            // BOM for Excel UTF-8
            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header row
            fputcsv($output, [
                'Kode Pembayaran',
                'Nama Usaha',
                'Kode Slot',
                'Tipe Periode',
                'Periode Mulai',
                'Periode Selesai',
                'Tanggal Bayar',
                'Jumlah Bayar',
                'Metode Bayar',
                'Status',
                'Keterangan',
                'Dicatat Oleh',
                'Diverifikasi',
                'Dibuat'
            ]);

            // Data rows
            foreach ($payments as $pay) {
                fputcsv($output, [
                    $pay->kode_pembayaran,
                    $pay->pedagang->nama_usaha ?? '',
                    $pay->slot->kode_slot ?? '',
                    ucfirst($pay->periode_tipe),
                    $pay->periode_mulai ? $pay->periode_mulai->format('Y-m-d') : '',
                    $pay->periode_selesai ? $pay->periode_selesai->format('Y-m-d') : '',
                    $pay->tanggal_bayar ? $pay->tanggal_bayar->format('Y-m-d') : '',
                    $pay->jumlah_bayar,
                    ucfirst($pay->metode_bayar),
                    ucfirst($pay->status),
                    $pay->keterangan ?? '',
                    $pay->recorder->nama_lengkap ?? '',
                    $pay->verified_at ? $pay->verified_at->format('Y-m-d H:i:s') : '',
                    $pay->created_at ? $pay->created_at->format('Y-m-d H:i:s') : ''
                ]);
            }

            fclose($output);
        };

        log_activity('export', 'laporan', null, "Export CSV laporan pembayaran periode {$date_from} s/d {$date_to}");

        return response()->stream($callback, 200, $headers);
    }
}
