<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlotLapak extends Model
{
    protected $table = 'slot_lapak';

    protected $fillable = [
        'kode_slot',
        'lokasi_deskripsi',
        'ukuran',
        'harga_harian',
        'harga_mingguan',
        'harga_bulanan',
        'pedagang_id',
        'status',
        'fasilitas',
        'foto_slot',
        'catatan',
    ];

    public function pedagang()
    {
        return $this->belongsTo(Pedagang::class, 'pedagang_id');
    }
}
