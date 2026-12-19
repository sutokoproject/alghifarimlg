<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonasiOnline extends Model
{
    protected $table = 'donasi_onlines';

    protected $fillable = [
        'program_donasi_id',
        'nama',
        'no_handphone',
        'alamat',
        'nominal_donasi',
        'tanggal',
        'status',
        'sembunyikan_nama',
    ];

    protected function casts(): array
    {
        return [
            'nominal_donasi' => 'integer',
            'tanggal' => 'date',
            'sembunyikan_nama' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (DonasiOnline $donasi): void {
            if (blank($donasi->program_donasi_id)) {
                $donasi->program_donasi_id = ProgramDonasi::query()
                    ->where('is_active', true)
                    ->value('id');
            }
        });
    }

    public function programDonasi(): BelongsTo
    {
        return $this->belongsTo(ProgramDonasi::class, 'program_donasi_id');
    }

    public function getNamaTampilAttribute(): string
    {
        return $this->sembunyikan_nama ? 'Hamba Allah' : $this->nama;
    }
}