<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKajian extends Model
{
    protected $fillable = [
        'hari',
        'kategori',
        'nama_kajian',
        'nama_ustadz',
        'pekan',
    ];

    protected function casts(): array
    {
        return [
            'pekan' => 'array',
        ];
    }
}
