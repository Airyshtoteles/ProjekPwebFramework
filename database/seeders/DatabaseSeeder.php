<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Admin default (username: admin, password: password)
        DB::table('users')->insertOrIgnore([
            [
                'id' => 1,
                'username' => 'admin',
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
                'nama_lengkap' => 'Administrator',
                'email' => 'admin@lapakpangkalan.com',
                'no_hp' => '081234567890',
                'role' => 'admin',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'username' => 'petugas1',
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
                'nama_lengkap' => 'Ahmad Rizki',
                'email' => 'ahmad@lapakpangkalan.com',
                'no_hp' => '081234567891',
                'role' => 'petugas',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // Kategori dagangan
        DB::table('kategori_dagangan')->insertOrIgnore([
            ['id' => 1, 'nama_kategori' => 'Makanan', 'deskripsi' => 'Berbagai macam makanan siap saji dan olahan', 'icon' => 'egg-fried', 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nama_kategori' => 'Minuman', 'deskripsi' => 'Aneka minuman segar dan kemasan', 'icon' => 'cup-straw', 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nama_kategori' => 'Sembako', 'deskripsi' => 'Kebutuhan pokok sehari-hari', 'icon' => 'basket', 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'nama_kategori' => 'Jajanan', 'deskripsi' => 'Aneka jajanan dan camilan', 'icon' => 'cookie', 'urutan' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'nama_kategori' => 'Sayur & Buah', 'deskripsi' => 'Sayur mayur segar dan buah-buahan', 'icon' => 'tree', 'urutan' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'nama_kategori' => 'Kerajinan', 'deskripsi' => 'Produk kerajinan tangan desa', 'icon' => 'palette', 'urutan' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'nama_kategori' => 'Pakaian', 'deskripsi' => 'Pakaian dan aksesoris', 'icon' => 'handbag', 'urutan' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8, 'nama_kategori' => 'Lainnya', 'deskripsi' => 'Kategori dagangan lainnya', 'icon' => 'box', 'urutan' => 8, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Pengaturan situs
        DB::table('pengaturan')->insertOrIgnore([
            ['setting_key' => 'site_name', 'setting_value' => 'Lapak Pedagang Desa Pangkalan', 'setting_type' => 'text', 'setting_group' => 'umum', 'label' => 'Nama Situs', 'deskripsi' => 'Nama sistem yang ditampilkan di header', 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'site_tagline', 'setting_value' => 'Pusat Pedagang Masjid Desa Pangkalan', 'setting_type' => 'text', 'setting_group' => 'umum', 'label' => 'Tagline', 'deskripsi' => 'Slogan pendek situs', 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'site_logo', 'setting_value' => '', 'setting_type' => 'image', 'setting_group' => 'umum', 'label' => 'Logo Situs', 'deskripsi' => 'Upload logo situs (format PNG/JPG)', 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'hero_title', 'setting_value' => 'Selamat Datang di Lapak Pedagang Desa Pangkalan', 'setting_type' => 'text', 'setting_group' => 'landing', 'label' => 'Judul Hero', 'deskripsi' => 'Judul utama di hero section', 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'hero_subtitle', 'setting_value' => 'Temukan berbagai produk berkualitas dari pedagang lokal kami. Dukung ekonomi desa dengan berbelanja di lapak pedagang Masjid Desa Pangkalan.', 'setting_type' => 'textarea', 'setting_group' => 'landing', 'label' => 'Subjudul Hero', 'deskripsi' => 'Teks deskripsi di bawah judul hero', 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'hero_image', 'setting_value' => '', 'setting_type' => 'image', 'setting_group' => 'landing', 'label' => 'Gambar Hero', 'deskripsi' => 'Gambar background hero section', 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'about_title', 'setting_value' => 'Tentang Lapak Pedagang', 'setting_type' => 'text', 'setting_group' => 'landing', 'label' => 'Judul Tentang', 'deskripsi' => 'Judul section tentang', 'urutan' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'about_text', 'setting_value' => 'Lapak Pedagang Desa Pangkalan dikelola oleh Karang Taruna sebagai wadah bagi masyarakat desa untuk berjualan. Berlokasi strategis di depan Masjid Desa Pangkalan, lapak ini menjadi pusat kegiatan ekonomi masyarakat setempat. Dengan sistem pengelolaan yang transparan, kami berkomitmen memberikan pelayanan terbaik bagi pedagang dan pembeli.', 'setting_type' => 'textarea', 'setting_group' => 'landing', 'label' => 'Teks Tentang', 'deskripsi' => 'Paragraf tentang lapak', 'urutan' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'keuntungan_1', 'setting_value' => 'Lokasi strategis di depan masjid desa', 'setting_type' => 'text', 'setting_group' => 'landing', 'label' => 'Keuntungan 1', 'deskripsi' => '', 'urutan' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'keuntungan_2', 'setting_value' => 'Harga sewa lapak terjangkau', 'setting_type' => 'text', 'setting_group' => 'landing', 'label' => 'Keuntungan 2', 'deskripsi' => '', 'urutan' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'keuntungan_3', 'setting_value' => 'Dikelola profesional oleh Karang Taruna', 'setting_type' => 'text', 'setting_group' => 'landing', 'label' => 'Keuntungan 3', 'deskripsi' => '', 'urutan' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'keuntungan_4', 'setting_value' => 'Fasilitas lengkap (listrik, meja, tenda)', 'setting_type' => 'text', 'setting_group' => 'landing', 'label' => 'Keuntungan 4', 'deskripsi' => '', 'urutan' => 9, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'retribusi_info', 'setting_value' => 'Retribusi lapak mulai dari Rp 10.000/hari. Tersedia paket mingguan dan bulanan dengan harga lebih hemat. Pembayaran bisa dilakukan secara tunai kepada petugas Karang Taruna.', 'setting_type' => 'textarea', 'setting_group' => 'landing', 'label' => 'Info Retribusi', 'deskripsi' => 'Informasi harga retribusi', 'urutan' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'contact_whatsapp', 'setting_value' => '6281234567890', 'setting_type' => 'text', 'setting_group' => 'kontak', 'label' => 'WhatsApp Admin', 'deskripsi' => 'Nomor WhatsApp untuk kontak (format: 628xxx)', 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'contact_email', 'setting_value' => 'karangtaruna@desapangkalan.id', 'setting_type' => 'text', 'setting_group' => 'kontak', 'label' => 'Email', 'deskripsi' => 'Alamat email kontak', 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'contact_address', 'setting_value' => 'Jl. Masjid Desa Pangkalan, Kec. Pangkalan, Kab. Karawang, Jawa Barat', 'setting_type' => 'textarea', 'setting_group' => 'kontak', 'label' => 'Alamat', 'deskripsi' => 'Alamat lengkap lokasi lapak', 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'maps_embed', 'setting_value' => '', 'setting_type' => 'textarea', 'setting_group' => 'kontak', 'label' => 'Google Maps Embed', 'deskripsi' => 'URL embed Google Maps (iframe src)', 'urutan' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'footer_text', 'setting_value' => '© 2024 Lapak Pedagang Desa Pangkalan. Dikelola oleh Karang Taruna Desa Pangkalan.', 'setting_type' => 'text', 'setting_group' => 'umum', 'label' => 'Teks Footer', 'deskripsi' => 'Teks copyright di footer', 'urutan' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'max_upload_size', 'setting_value' => '2048', 'setting_type' => 'number', 'setting_group' => 'sistem', 'label' => 'Maks Upload (KB)', 'deskripsi' => 'Batas ukuran upload file dalam KB', 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'maintenance_mode', 'setting_value' => '0', 'setting_type' => 'boolean', 'setting_group' => 'sistem', 'label' => 'Mode Pemeliharaan', 'deskripsi' => 'Aktifkan untuk menonaktifkan situs sementara', 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Contoh slot lapak
        DB::table('slot_lapak')->insertOrIgnore([
            ['id' => 1, 'kode_slot' => 'A1', 'lokasi_deskripsi' => 'Sisi kiri masjid, baris depan posisi 1', 'ukuran' => '2x2 meter', 'harga_harian' => 10000, 'harga_mingguan' => 60000, 'harga_bulanan' => 200000, 'status' => 'tersedia', 'fasilitas' => 'Tenda, Listrik, Air', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'kode_slot' => 'A2', 'lokasi_deskripsi' => 'Sisi kiri masjid, baris depan posisi 2', 'ukuran' => '2x2 meter', 'harga_harian' => 10000, 'harga_mingguan' => 60000, 'harga_bulanan' => 200000, 'status' => 'tersedia', 'fasilitas' => 'Tenda, Listrik, Air', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'kode_slot' => 'A3', 'lokasi_deskripsi' => 'Sisi kiri masjid, baris depan posisi 3', 'ukuran' => '2x2 meter', 'harga_harian' => 10000, 'harga_mingguan' => 60000, 'harga_bulanan' => 200000, 'status' => 'tersedia', 'fasilitas' => 'Tenda, Listrik, Air', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'kode_slot' => 'A4', 'lokasi_deskripsi' => 'Sisi kiri masjid, baris depan posisi 4', 'ukuran' => '2x3 meter', 'harga_harian' => 15000, 'harga_mingguan' => 90000, 'harga_bulanan' => 300000, 'status' => 'tersedia', 'fasilitas' => 'Tenda, Listrik, Air', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'kode_slot' => 'A5', 'lokasi_deskripsi' => 'Sisi kiri masjid, baris depan posisi 5', 'ukuran' => '2x3 meter', 'harga_harian' => 15000, 'harga_mingguan' => 90000, 'harga_bulanan' => 300000, 'status' => 'tersedia', 'fasilitas' => 'Tenda, Listrik, Air', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'kode_slot' => 'B1', 'lokasi_deskripsi' => 'Sisi kanan masjid, baris depan posisi 1', 'ukuran' => '2x2 meter', 'harga_harian' => 10000, 'harga_mingguan' => 60000, 'harga_bulanan' => 200000, 'status' => 'tersedia', 'fasilitas' => 'Tenda, Listrik, Air', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'kode_slot' => 'B2', 'lokasi_deskripsi' => 'Sisi kanan masjid, baris depan posisi 2', 'ukuran' => '2x2 meter', 'harga_harian' => 10000, 'harga_mingguan' => 60000, 'harga_bulanan' => 200000, 'status' => 'tersedia', 'fasilitas' => 'Tenda, Listrik, Air', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8, 'kode_slot' => 'B3', 'lokasi_deskripsi' => 'Sisi kanan masjid, baris depan posisi 3', 'ukuran' => '2x2 meter', 'harga_harian' => 10000, 'harga_mingguan' => 60000, 'harga_bulanan' => 200000, 'status' => 'tersedia', 'fasilitas' => 'Tenda, Listrik, Air', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 9, 'kode_slot' => 'B4', 'lokasi_deskripsi' => 'Sisi kanan masjid, baris depan posisi 4', 'ukuran' => '2x3 meter', 'harga_harian' => 15000, 'harga_mingguan' => 90000, 'harga_bulanan' => 300000, 'status' => 'tersedia', 'fasilitas' => 'Tenda, Listrik, Air', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 10, 'kode_slot' => 'B5', 'lokasi_deskripsi' => 'Sisi kanan masjid, baris depan posisi 5', 'ukuran' => '2x3 meter', 'harga_harian' => 15000, 'harga_mingguan' => 90000, 'harga_bulanan' => 300000, 'status' => 'tersedia', 'fasilitas' => 'Tenda, Listrik, Air', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 11, 'kode_slot' => 'C1', 'lokasi_deskripsi' => 'Depan masjid, posisi tengah 1', 'ukuran' => '3x3 meter', 'harga_harian' => 20000, 'harga_mingguan' => 120000, 'harga_bulanan' => 400000, 'status' => 'tersedia', 'fasilitas' => 'Tenda, Listrik, Air', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 12, 'kode_slot' => 'C2', 'lokasi_deskripsi' => 'Depan masjid, posisi tengah 2', 'ukuran' => '3x3 meter', 'harga_harian' => 20000, 'harga_mingguan' => 120000, 'harga_bulanan' => 400000, 'status' => 'tersedia', 'fasilitas' => 'Tenda, Listrik, Air', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
