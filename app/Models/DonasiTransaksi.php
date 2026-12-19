<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonasiTransaksi extends Model
{
    protected $table = 'donasi_transaksis';

    protected $fillable = [
        'program_donasi_id',
        'nama_donatur',
        'no_hp',
        'alamat',
        'nominal',
        'sembunyikan_nama',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'integer',
            'sembunyikan_nama' => 'boolean',
        ];
    }

    public function programDonasi(): BelongsTo
    {
        return $this->belongsTo(ProgramDonasi::class);
    }
}