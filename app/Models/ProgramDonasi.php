<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramDonasi extends Model
{
    protected $fillable = [
        'judul',
        'jumlah_kebutuhan',
        'detail_program',
        'nomor_telepon',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_kebutuhan' => 'integer',
            'foto' => 'array',
        ];
    }
}