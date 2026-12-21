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

    public static function nextUrutan(?int $ignoreId = null): int
    {
        $used = static::query()
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->whereNotNull('urutan')
            ->orderBy('urutan')
            ->pluck('urutan')
            ->map(fn ($val) => (int) $val)
            ->all();

        $candidate = 1;

        foreach ($used as $number) {
            if ($number < 1) {
                continue;
            }

            if ($number === $candidate) {
                $candidate++;
            } elseif ($number > $candidate) {
                break;
            }
        }

        return $candidate;
    }
}