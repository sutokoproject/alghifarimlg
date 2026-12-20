<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftarDonaturTetap extends Model
{
    use HasFactory;

    protected $table = 'pendaftar_donatur_tetaps';

    protected $fillable = [
        'nama',
        'no_handphone',
        'alamat',
        'nominal_komitmen',
        'status',
        'is_active',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'nominal_komitmen' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeTerverifikasi($query)
    {
        return $query->where('status', 'verified');
    }
}