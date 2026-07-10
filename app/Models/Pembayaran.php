<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'kode_pembayaran',
        'pedagang_id',
        'slot_id',
        'periode_tipe',
        'tanggal_bayar',
        'periode_mulai',
        'periode_selesai',
        'jumlah_bayar',
        'metode_bayar',
        'bukti_bayar',
        'status',
        'keterangan',
        'recorded_by',
        'verified_at',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'periode_mulai' => 'date',
        'periode_selesai' => 'date',
        'verified_at' => 'datetime',
    ];

    public function pedagang()
    {
        return $this->belongsTo(Pedagang::class, 'pedagang_id');
    }

    public function slot()
    {
        return $this->belongsTo(SlotLapak::class, 'slot_id');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
