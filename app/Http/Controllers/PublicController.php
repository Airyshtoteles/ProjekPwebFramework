<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\KategoriDagangan;
use App\Models\Pedagang;
use App\Models\SlotLapak;
use App\Models\Pengumuman;
use App\Models\GaleriPedagang;

class PublicController extends Controller
{
    /**
     * Helper to paginate arrays/results if needed, matching the native paginate structure.
     */
    private function paginate(int $total_records, int $per_page = 9, int $current_page = 1): array
    {
        $total_pages = max(1, ceil($total_records / $per_page));
        $current_page = max(1, min($current_page, $total_pages));
        $offset = ($current_page - 1) * $per_page;

        return [
            'total_records' => $total_records,
            'per_page'      => $per_page,
            'current_page'  => $current_page,
            'total_pages'   => $total_pages,
            'offset'        => $offset,
            'has_prev'      => $current_page > 1,
            'has_next'      => $current_page < $total_pages,
        ];
    }

    public function landing()
    {
        $total_pedagang = Pedagang::where('status', 'aktif')->count();
        $total_slot_tersedia = SlotLapak::where('status', 'tersedia')->count();
        $total_kategori = KategoriDagangan::where('is_active', 1)->count();

        $today = now()->toDateString();
        $pengumuman_list = Pengumuman::where('is_active', 1)
            ->whereIn('tampil_di', ['landing', 'semua'])
            ->where(function($query) use ($today) {
                $query->whereNull('tanggal_mulai')
                      ->orWhere('tanggal_mulai', '<=', $today);
            })
            ->where(function($query) use ($today) {
                $query->whereNull('tanggal_selesai')
                      ->orWhere('tanggal_selesai', '>=', $today);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $kategori_list = KategoriDagangan::where('is_active', 1)
            ->withCount(['pedagang as jumlah_pedagang' => function ($query) {
                $query->where('status', 'aktif');
            }])
            ->orderBy('urutan', 'asc')
            ->get();

        $pedagang_unggulan = Pedagang::where('status', 'aktif')
            ->with(['kategori', 'user'])
            ->orderBy('tanggal_bergabung', 'desc')
            ->limit(6)
            ->get();

        $slot_summary_raw = SlotLapak::selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->get();

        $slot_summary = [
            'tersedia'  => 0,
            'terisi'    => 0,
            'dipesan'   => 0,
            'perbaikan' => 0,
        ];
        $total_slot = 0;
        foreach ($slot_summary_raw as $row) {
            $slot_summary[$row->status] = (int) $row->jumlah;
            $total_slot += (int) $row->jumlah;
        }

        $hero_title    = get_setting('hero_title', 'Lapak Pedagang Desa Pangkalan');
        $hero_subtitle = get_setting('hero_subtitle', 'Platform digital untuk mengelola dan mempromosikan pedagang di lingkungan desa.');
        $hero_image    = get_setting('hero_image', '');
        $about_text    = get_setting('about_text', '');
        $contact_wa    = get_setting('contact_whatsapp', '');
        $contact_email = get_setting('contact_email', '');
        $contact_addr  = get_setting('contact_address', '');

        $hero_bg_style = '';
        if ($hero_image) {
            $hero_bg_url = get_upload_url($hero_image);
            $hero_bg_style = "background-image: url('" . e($hero_bg_url) . "');";
        }

        return view('public.landing', compact(
            'total_pedagang',
            'total_slot_tersedia',
            'total_kategori',
            'pengumuman_list',
            'kategori_list',
            'pedagang_unggulan',
            'slot_summary',
            'total_slot',
            'hero_title',
            'hero_subtitle',
            'hero_bg_style',
            'about_text',
            'contact_wa',
            'contact_email',
            'contact_addr'
        ));
    }

    public function catalog(Request $request)
    {
        $search   = trim($request->input('search', ''));
        $kategori = (int) $request->input('kategori', 0);
        $hal      = max(1, (int) $request->input('hal', 1));
        $per_page = 9;

        $kategori_list = KategoriDagangan::where('is_active', 1)->orderBy('urutan', 'asc')->get();

        $query = Pedagang::where('status', 'aktif');

        if ($search !== '') {
            $query->where(function($q) use ($search) {
                $q->where('nama_usaha', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi_usaha', 'like', '%' . $search . '%');
            });
        }

        if ($kategori > 0) {
            $query->where('kategori_id', $kategori);
        }

        $total_records = $query->count();
        $pagination = $this->paginate($total_records, $per_page, $hal);

        $pedagang_list = $query->with(['kategori', 'user'])
            ->orderBy('tanggal_bergabung', 'desc')
            ->offset($pagination['offset'])
            ->limit($pagination['per_page'])
            ->get();

        $pagination_url = route('catalog');
        $queryParams = [];
        if ($search !== '') {
            $queryParams['search'] = $search;
        }
        if ($kategori > 0) {
            $queryParams['kategori'] = $kategori;
        }

        return view('public.catalog', compact(
            'search',
            'kategori',
            'kategori_list',
            'pedagang_list',
            'total_records',
            'pagination',
            'pagination_url',
            'queryParams'
        ));
    }

    public function merchantDetail($id)
    {
        $id = (int)$id;

        if ($id <= 0) {
            return redirect()->route('catalog');
        }

        $pedagang = Pedagang::where('id', $id)
            ->where('status', 'aktif')
            ->with(['kategori', 'user'])
            ->first();

        if (!$pedagang) {
            return redirect()->route('catalog')->with('error', 'Pedagang tidak ditemukan atau tidak aktif.');
        }

        $slot = SlotLapak::where('pedagang_id', $pedagang->id)->first();

        $gallery = GaleriPedagang::where('pedagang_id', $pedagang->id)
            ->where('is_active', 1)
            ->orderBy('urutan', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        $foto_utama = $pedagang->foto_usaha
            ? get_upload_url($pedagang->foto_usaha)
            : asset('assets/img/placeholder-shop.png');

        $page_title = $pedagang->nama_usaha;

        return view('public.merchant_detail', compact(
            'pedagang',
            'slot',
            'gallery',
            'foto_utama',
            'page_title'
        ));
    }

    public function slotMap()
    {
        $slots = SlotLapak::with(['pedagang' => function ($query) {
                $query->where('status', 'aktif')->with('kategori');
            }])
            ->orderBy('kode_slot', 'asc')
            ->get();

        $summary = ['tersedia' => 0, 'terisi' => 0, 'dipesan' => 0, 'perbaikan' => 0];
        foreach ($slots as $s) {
            $summary[$s->status] = ($summary[$s->status] ?? 0) + 1;
        }
        $total_slot = count($slots);

        return view('public.slot_map', compact('slots', 'summary', 'total_slot'));
    }

    public function about()
    {
        $about_text    = get_setting('about_text', '');
        $contact_wa    = get_setting('contact_whatsapp', '');
        $contact_email = get_setting('contact_email', '');
        $contact_addr  = get_setting('contact_address', '');
        $site_name     = get_setting('site_name', config('app.name', 'Lapak Pedagang Desa Pangkalan'));

        $total_pedagang = Pedagang::where('status', 'aktif')->count();
        $total_slot = SlotLapak::count();
        $total_kategori = KategoriDagangan::where('is_active', 1)->count();

        return view('public.about', compact(
            'about_text',
            'contact_wa',
            'contact_email',
            'contact_addr',
            'site_name',
            'total_pedagang',
            'total_slot',
            'total_kategori'
        ));
    }
}
