<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedagang extends Model
{
    protected $table = 'pedagang';

    protected $fillable = [
        'user_id',
        'nama_usaha',
        'kategori_id',
        'deskripsi_usaha',
        'alamat',
        'no_whatsapp',
        'foto_usaha',
        'jam_buka',
        'hari_operasi',
        'status',
        'tanggal_bergabung',
        'catatan',
    ];

    protected $casts = [
        'tanggal_bergabung' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriDagangan::class, 'kategori_id');
    }

    public function slot()
    {
        return $this->hasOne(SlotLapak::class, 'pedagang_id');
    }

    public function galeri()
    {
        return $this->hasMany(GaleriPedagang::class, 'pedagang_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'pedagang_id');
    }
}
