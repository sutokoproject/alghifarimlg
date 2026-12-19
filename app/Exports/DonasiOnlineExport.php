<?php

namespace App\Exports;

use App\Models\DonasiOnline;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\BeforeSheet;

class DonasiOnlineExport implements FromQuery, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithTitle
{
    private int $rowNumber = 0;

    public function __construct(
        private readonly Builder $query,
        private readonly string $filterSummary = 'Semua Data (Tanpa Filter)',
        private readonly string $reportTitle = 'Laporan Donasi Online',
    ) {}

    public function query(): Builder
    {
        return $this->query;
    }

    public function title(): string
    {
        $clean = preg_replace('/[\\\\\/\?\*\[\]:]/', '-', $this->reportTitle) ?? 'Laporan Donasi';

        return mb_substr(trim($clean), 0, 31) ?: 'Laporan Donasi';
    }

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class => function (BeforeSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $sheet->setCellValue('A1', $this->reportTitle);
                $sheet->setCellValue('A2', 'Filter: ' . $this->filterSummary);
                $sheet->mergeCells('A1:G1');
                $sheet->mergeCells('A2:G2');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
                $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(10);
                $sheet->insertNewRowBefore(1, 2);
            },
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'No. Handphone',
            'Alamat',
            'Nominal Donasi',
            'Tanggal',
            'Status',
        ];
    }

    /**
     * @param DonasiOnline $record
     */
    public function map($record): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $record->nama_tampil,
            $record->no_handphone,
            $record->alamat ?: '-',
            (int) $record->nominal_donasi,
            $record->tanggal?->format('d/m/Y') ?? '-',
            strtoupper((string) $record->status),
        ];
    }
}