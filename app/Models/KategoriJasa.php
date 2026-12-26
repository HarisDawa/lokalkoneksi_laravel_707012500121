<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriJasa extends Model
{
    protected $table = 'kategori_jasa';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'tingkat_prioritas',
        'tarif_mulai',
    ];

    public function pesanans(): HasMany
    {
        return $this->hasMany(PesananJasa::class, 'kategori_id');
    }
}
