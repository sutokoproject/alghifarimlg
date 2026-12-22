<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = [
        'foto',
        'judul',
        'slug',
        'deskripsi',
        'tanggal',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (self $event): void {
            if (blank($event->slug) || $event->isDirty('judul')) {
                $baseSlug = Str::slug($event->judul);
                $slug = $baseSlug;
                $counter = 2;

                while (
                    static::query()
                        ->where('slug', $slug)
                        ->when($event->exists, fn ($q) => $q->whereKeyNot($event->getKey()))
                        ->exists()
                ) {
                    $slug = "{$baseSlug}-{$counter}";
                    $counter++;
                }

                $event->slug = $slug;
            }
        });
    }
}