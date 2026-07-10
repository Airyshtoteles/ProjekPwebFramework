<?php

use App\Models\Pengaturan;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use Illuminate\Support\Str;

if (!function_exists('format_rupiah')) {
    function format_rupiah($number): string {
        return 'Rp ' . number_format((float)$number, 0, ',', '.');
    }
}

if (!function_exists('format_tanggal')) {
    function format_tanggal($date, string $format = 'd/m/Y'): string {
        if (empty($date)) return '-';
        return date($format, strtotime($date));
    }
}

if (!function_exists('format_waktu')) {
    function format_waktu($datetime): string {
        if (empty($datetime)) return '-';
        return date('d/m/Y H:i', strtotime($datetime));
    }
}

if (!function_exists('get_settings')) {
    function get_settings(): array {
        static $settings = null;
        if ($settings === null) {
            try {
                $settings = Pengaturan::pluck('setting_value', 'setting_key')->toArray();
            } catch (\Exception $e) {
                $settings = [];
            }
        }
        return $settings;
    }
}

if (!function_exists('get_setting')) {
    function get_setting(string $key, string $default = ''): string {
        $settings = get_settings();
        return $settings[$key] ?? $default;
    }
}

if (!function_exists('status_badge')) {
    function status_badge(string $status): string {
        $map = [
            'aktif'     => 'success',
            'nonaktif'  => 'secondary',
            'menunggu'  => 'warning',
            'tersedia'  => 'success',
            'terisi'    => 'danger',
            'perbaikan' => 'secondary',
            'dipesan'   => 'warning',
            'lunas'     => 'success',
            'pending'   => 'warning',
            'gagal'     => 'danger',
        ];
        $color = $map[$status] ?? 'secondary';
        return '<span class="badge bg-' . $color . '">' . ucfirst(htmlspecialchars($status)) . '</span>';
    }
}

if (!function_exists('truncate')) {
    function truncate(string $text, int $length = 100): string {
        return Str::limit($text, $length);
    }
}

if (!function_exists('whatsapp_link')) {
    function whatsapp_link(string $number, string $message = ''): string {
        $number = preg_replace('/[^0-9]/', '', $number);
        if (strpos($number, '0') === 0) {
            $number = '62' . substr($number, 1);
        }
        $url = 'https://wa.me/' . $number;
        if ($message) {
            $url .= '?text=' . urlencode($message);
        }
        return $url;
    }
}

if (!function_exists('generate_kode_pembayaran')) {
    function generate_kode_pembayaran(): string {
        try {
            $num = Pembayaran::whereDate('created_at', now())->count() + 1;
        } catch (\Exception $e) {
            $num = 1;
        }
        return 'PAY-' . date('Ymd') . '-' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('log_activity')) {
    function log_activity(string $aksi, string $modul, ?int $referensi_id = null, ?string $detail = null): void {
        try {
            LogAktivitas::create([
                'user_id' => auth()->id(),
                'aksi' => $aksi,
                'modul' => $modul,
                'referensi_id' => $referensi_id,
                'detail' => $detail,
                'ip_address' => request()->ip(),
                'user_agent' => substr(request()->userAgent() ?? '', 0, 255),
            ]);
        } catch (\Exception $e) {
            // Silently fail
        }
    }
}

if (!function_exists('create_notification')) {
    function create_notification(int $user_id, string $judul, string $pesan, string $tipe = 'info', ?string $link = null): void {
        try {
            Notifikasi::create([
                'user_id' => $user_id,
                'judul' => $judul,
                'pesan' => $pesan,
                'tipe' => $tipe,
                'link' => $link,
                'is_read' => 0,
            ]);
        } catch (\Exception $e) {
            // Silently fail
        }
    }
}

if (!function_exists('current_user_id')) {
    function current_user_id(): ?int {
        return auth()->id();
    }
}

if (!function_exists('current_user_role')) {
    function current_user_role(): ?string {
        return auth()->user()->role ?? null;
    }
}

if (!function_exists('current_user_name')) {
    function current_user_name(): string {
        return auth()->user()->nama_lengkap ?? 'Pengguna';
    }
}

if (!function_exists('get_unread_notif_count')) {
    function get_unread_notif_count(): int {
        if (!auth()->check()) return 0;
        try {
            return Notifikasi::where('user_id', auth()->id())->where('is_read', 0)->count();
        } catch (\Exception $e) {
            return 0;
        }
    }
}

if (!function_exists('get_recent_notifications')) {
    function get_recent_notifications(int $limit = 5): array {
        if (!auth()->check()) return [];
        try {
            return Notifikasi::where('user_id', auth()->id())->orderBy('created_at', 'desc')->limit($limit)->get()->toArray();
        } catch (\Exception $e) {
            return [];
        }
    }
}

if (!function_exists('get_upload_url')) {
    function get_upload_url(?string $filepath, string $default = ''): string {
        if (empty($filepath)) return $default;
        return asset('assets/uploads/' . $filepath);
    }
}
