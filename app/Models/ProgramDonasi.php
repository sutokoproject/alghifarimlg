<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ProgramDonasi extends Model
{
    protected $fillable = [
        'judul',
        'jumlah_kebutuhan',
        'detail_program',
        'deskripsi_program',
        'deskripsi_lanjutan',
        'nomor_telepon',
        'foto',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_kebutuhan' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Saat update: jika foto berubah (atau dikosongkan), hapus file lama
        static::updating(function (ProgramDonasi $program): void {
            if (! $program->isDirty('foto')) {
                return;
            }

            $oldPath = self::normalizeFotoPath($program->getOriginal('foto'));
            $newPath = self::normalizeFotoPath($program->foto);

            if ($oldPath && $oldPath !== $newPath) {
                Storage::disk('public')->delete($oldPath);
            }
        });

        // Saat delete record: hapus juga file fotonya
        static::deleted(function (ProgramDonasi $program): void {
            $path = self::normalizeFotoPath($program->getOriginal('foto') ?? $program->foto);

            if ($path) {
                Storage::disk('public')->delete($path);
            }
        });
    }

    public static function normalizeFotoPath(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        if (is_array($value)) {
            $first = $value[0] ?? null;

            return filled($first) ? (string) $first : null;
        }

        if (is_string($value)) {
            $trimmed = trim($value);

            if (str_starts_with($trimmed, '[')) {
                $decoded = json_decode($trimmed, true);
                if (is_array($decoded) && filled($decoded[0] ?? null)) {
                    return (string) $decoded[0];
                }
            }

            return $trimmed;
        }

        return null;
    }

    public function getFotoPathAttribute(): ?string
    {
        return self::normalizeFotoPath($this->attributes['foto'] ?? null);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto_path ? Storage::disk('public')->url($this->foto_path) : null;
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(DonasiTransaksi::class);
    }

    public function getSaldoMasukAttribute(): int
    {
        if (! class_exists(DonasiTransaksi::class) || ! Schema::hasTable('donasi_transaksis')) {
            return 0;
        }

        return (int) $this->transaksis()
            ->where('status', 'verified')
            ->sum('nominal');
    }

    public function getSaldoKekuranganAttribute(): int
    {
        return max(0, (int) $this->jumlah_kebutuhan - $this->saldo_masuk);
    }
}