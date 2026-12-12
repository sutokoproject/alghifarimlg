<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Berita extends Model
{
    protected $fillable = [
        'jenis_berita_id',
        'foto',
        'judul',
        'tanggal',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function jenisBerita(): BelongsTo
    {
        return $this->belongsTo(JenisBerita::class);
    }
}