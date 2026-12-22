<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Berita extends Model
{
    protected $fillable = [
        'jenis_berita_id',
        'foto',
        'judul',
        'slug',
        'tanggal',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function jenisBerita(): BelongsTo
    {
        return $this->belongsTo(JenisBerita::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (self $berita): void {
            if (blank($berita->slug) || $berita->isDirty('judul')) {
                $baseSlug = Str::slug($berita->judul);
                $slug = $baseSlug;
                $counter = 2;

                while (
                    static::query()
                        ->where('slug', $slug)
                        ->when($berita->exists, fn ($q) => $q->whereKeyNot($berita->getKey()))
                        ->exists()
                ) {
                    $slug = "{$baseSlug}-{$counter}";
                    $counter++;
                }

                $berita->slug = $slug;
            }
        });
    }
}