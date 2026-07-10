<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriPedagang extends Model
{
    protected $table = 'galeri_pedagang';

    protected $fillable = [
        'pedagang_id',
        'judul',
        'file_foto',
        'deskripsi',
        'urutan',
        'is_active',
    ];

    public function pedagang()
    {
        return $this->belongsTo(Pedagang::class, 'pedagang_id');
    }
}
