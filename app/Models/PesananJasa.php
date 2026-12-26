<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesananJasa extends Model
{
    protected $table = 'pesanan_jasa';

    protected $fillable = [
        'kategori_id',
        'user_id',
        'nama_pemesan',
        'lokasi_alamat',
        'keterangan',
        'estimasi_tarif',
        'status',
        'foto_name',
        'foto_path',
    ];

    protected $hidden = ['foto_path'];

    protected $appends = ['foto_url'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriJasa::class, 'kategori_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected function fotoUrl(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->foto_path
                ? url("/api/pesanans/{$this->id}/foto")
                : null
        );
    }
}
