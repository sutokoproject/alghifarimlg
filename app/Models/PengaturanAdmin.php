<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanAdmin extends Model
{
    protected $table = 'pengaturan_admins';

    protected $fillable = [
        'no_whatsapp_admin',
    ];

    public static function nomorWa(): string
    {
        $record = static::query()->latest('id')->first();
        $raw = (string) ($record?->no_whatsapp_admin ?? config('services.masjid.whatsapp', env('MASJID_WHATSAPP', '089676524908')));

        $digits = preg_replace('/\D/', '', $raw) ?? '';

        if ($digits === '') {
            return '6289676524908';
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }
}