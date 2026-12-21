<?php

namespace App\Filament\Widgets;

use App\Models\DonasiOnline;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class DonasiMasukChart extends ChartWidget
{
    protected ?string $heading = 'Grafik Donasi Masuk';

    protected ?string $description = 'Akumulasi donasi berstatus Done per bulan';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected ?string $maxHeight = '260px';

    public ?string $filter = '6_months';

    protected function getFilters(): ?array
    {
        return [
            '7_days' => '7 Hari',
            '30_days' => '30 Hari',
            '6_months' => '6 Bulan',
            'year' => 'Tahun ' . now()->year,
        ];
    }

    protected function getFiltersFormWidth(): string
    {
        return 'md';
    }

    protected function getData(): array
    {
        $activeFilter = $this->filter ?? '6_months';

        if (in_array($activeFilter, ['7_days', '30_days'], true)) {
            $days = $activeFilter === '7_days' ? 7 : 30;
            $startDate = now()->subDays($days - 1)->startOfDay();
            $endDate = now()->endOfDay();

            $rows = DonasiOnline::query()
                ->where('status', 'done')
                ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()])
                ->selectRaw('DATE(tanggal) as periode, COALESCE(SUM(nominal_donasi), 0) as total')
                ->groupBy('periode')
                ->pluck('total', 'periode');

            $labels = [];
            $values = [];

            for ($cursor = $startDate->copy(); $cursor->lte($endDate); $cursor->addDay()) {
                $key = $cursor->toDateString();
                $labels[] = $cursor->translatedFormat('d M');
                $values[] = (float) ($rows[$key] ?? 0);
            }
        } elseif ($activeFilter === 'year') {
            $year = now()->year;
            $startMonth = Carbon::create($year, 1, 1)->startOfMonth();
            $endMonth = Carbon::create($year, 12, 1)->endOfMonth();

            $rows = DonasiOnline::query()
                ->where('status', 'done')
                ->whereBetween('tanggal', [$startMonth->toDateString(), $endMonth->toDateString()])
                ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as periode, COALESCE(SUM(nominal_donasi), 0) as total")
                ->groupBy('periode')
                ->pluck('total', 'periode');

            $labels = [];
            $values = [];

            for ($m = 1; $m <= 12; $m++) {
                $month = Carbon::create($year, $m, 1);
                $key = $month->format('Y-m');
                $labels[] = $month->translatedFormat('M Y');
                $values[] = (float) ($rows[$key] ?? 0);
            }
        } else {
            $startMonth = now()->subMonths(5)->startOfMonth();
            $endMonth = now()->endOfMonth();

            $rows = DonasiOnline::query()
                ->where('status', 'done')
                ->whereBetween('tanggal', [$startMonth->toDateString(), $endMonth->toDateString()])
                ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as periode, COALESCE(SUM(nominal_donasi), 0) as total")
                ->groupBy('periode')
                ->pluck('total', 'periode');

            $labels = [];
            $values = [];

            for ($i = 0; $i < 6; $i++) {
                $month = $startMonth->copy()->addMonths($i);
                $key = $month->format('Y-m');
                $labels[] = $month->translatedFormat('M Y');
                $values[] = (float) ($rows[$key] ?? 0);
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Donasi Masuk (Rp)',
                    'data' => $values,
                    'backgroundColor' => 'rgba(38, 135, 187, 0.22)',
                    'borderColor' => '#2687BB',
                    'pointBackgroundColor' => '#225979',
                    'pointBorderColor' => '#F5F4D6',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                ],
            ],
        ];
    }
}