<?php

namespace App\Filament\Widgets;

use App\Models\DonasiOnline;
use App\Models\JadwalKajian;
use App\Models\PendaftarDonaturTetap;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MasjidStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalDonasiDone = (int) DonasiOnline::query()
            ->where('status', 'done')
            ->sum('nominal_donasi');

        $jumlahDonasiDraft = DonasiOnline::query()
            ->where('status', 'draft')
            ->count();

        $donaturTetapVerified = PendaftarDonaturTetap::query()
            ->where('status', 'verified')
            ->where('is_active', true)
            ->count();

        $totalKajian = JadwalKajian::query()->count();

        return [
            Stat::make('Donasi Masuk', 'Rp ' . number_format($totalDonasiDone, 0, ',', '.'))
                ->description('Donasi terverifikasi')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Donasi Menunggu', number_format($jumlahDonasiDraft, 0, ',', '.'))
                ->description('Perlu verifikasi')
                ->descriptionIcon('heroicon-m-clock')
                ->color($jumlahDonasiDraft > 0 ? 'warning' : 'gray'),

            Stat::make('Donatur Tetap Aktif', number_format($donaturTetapVerified, 0, ',', '.'))
                ->description('Status terverifikasi & aktif')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('info'),

            Stat::make('Jadwal Kajian Rutin', number_format($totalKajian, 0, ',', '.'))
                ->description('Subuh & Maghrib terjadwal')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),
        ];
    }
}