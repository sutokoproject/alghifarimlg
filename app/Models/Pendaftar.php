<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendaftar extends Model
{
    protected $fillable = [
        'event_id',
        'nama_lengkap',
        'nomor_telepon',
        'alamat',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}