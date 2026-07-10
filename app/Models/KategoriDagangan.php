<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriDagangan extends Model
{
    protected $table = 'kategori_dagangan';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'icon',
        'urutan',
        'is_active',
    ];

    public function pedagang()
    {
        return $this->hasMany(Pedagang::class, 'kategori_id');
    }
}
