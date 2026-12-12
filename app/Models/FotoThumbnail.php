<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoThumbnail extends Model
{
    protected $fillable = [
        'image_path',
        'urutan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}