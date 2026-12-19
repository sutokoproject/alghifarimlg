<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonaturTetapProgram extends Model
{
    protected $table = 'donatur_tetap_programs';

    protected $fillable = [
        'judul',
        'deskripsi_1',
        'foto_1',
        'deskripsi_2',
        'foto_2',
        'deskripsi_3',
    ];

    public static function normalizePath(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, strlen('storage/'));
        }

        if (str_starts_with($normalized, 'public/')) {
            $normalized = substr($normalized, strlen('public/'));
        }

        return $normalized !== '' ? $normalized : null;
    }
}