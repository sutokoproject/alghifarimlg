<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    public function pendaftars(): HasMany
    {
        return $this->hasMany(Pendaftar::class);
    }
    
    protected $fillable = [
        'foto',
        'judul',
        'deskripsi',
        'tanggal',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }
}
