<?php

namespace App\Filament\Resources\DonasiOnlines\Pages;

use App\Exports\DonasiOnlineExport;
use App\Filament\Resources\DonasiOnlines\DonasiOnlineResource;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\Width;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListDonasiOnlines extends ListRecords
{
    protected static string $resource = DonasiOnlineResource::class;

    protected function getFilteredExportQuery(): Builder
    {
        $query = $this->getFilteredTableQuery()->clone();

        // Terapkan search bar aktif jika ada
        $search = trim((string) ($this->tableSearch ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $q) use ($search): void {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('no_handphone', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        // Terapkan urutan dari filter nominal (ASC/DESC), atau fallback ke sort tabel aktif
        $urutanNominal = $this->tableFilters['nominal']['urutan_nominal'] ?? null;
        if (in_array($urutanNominal, ['asc', 'desc'], true)) {
            $query->reorder('nominal_donasi', $urutanNominal);
        } else {
            $sortColumn = method_exists($this, 'getTableSortColumn')
                ? $this->getTableSortColumn()
                : ($this->tableSort ?? null);

            if (filled($sortColumn)) {
                $direction = ($this->tableSortDirection ?? 'desc') === 'asc' ? 'asc' : 'desc';
                $query->reorder((string) $sortColumn, $direction);
            } else {
                $query->reorder('tanggal', 'desc');
            }
        }

        return $query;
    }

    protected function getActiveFilterSummary(): string
    {
        $parts = [];

        $dari = $this->tableFilters['tanggal']['dari_tanggal'] ?? null;
        $sampai = $this->tableFilters['tanggal']['sampai_tanggal'] ?? null;
        if (filled($dari) || filled($sampai)) {
            $parts[] = 'Tanggal: ' . ($dari ?: 'Awal') . ' s/d ' . ($sampai ?: 'Akhir');
        }

        $min = $this->tableFilters['nominal']['nominal_min'] ?? null;
        $max = $this->tableFilters['nominal']['nominal_max'] ?? null;
        $urutan = $this->tableFilters['nominal']['urutan_nominal'] ?? null;
        if (filled($min) || filled($max)) {
            $parts[] = 'Nominal: Rp ' . number_format((int) ($min ?: 0), 0, ',', '.')
                . ' s/d '
                . (filled($max) ? 'Rp ' . number_format((int) $max, 0, ',', '.') : 'Tidak terbatas');
        }
        if (in_array($urutan, ['asc', 'desc'], true)) {
            $parts[] = 'Urutan Nominal: ' . strtoupper($urutan);
        }

        $status = $this->tableFilters['status']['value'] ?? null;
        if (filled($status)) {
            $parts[] = 'Status: ' . strtoupper((string) $status);
        }

        $search = trim((string) ($this->tableSearch ?? ''));
        if ($search !== '') {
            $parts[] = 'Pencarian: "' . $search . '"';
        }

        return $parts === [] ? 'Semua Data (Tanpa Filter)' : implode(' | ', $parts);
    }

    protected function getHeaderActions(): array
    {
        return [
            ActionGroup::make([
                Action::make('exportExcel')
                    ->label('Export Excel (.xlsx)')
                    ->icon('heroicon-o-table-cells')
                    ->action(function (): BinaryFileResponse {
                        return Excel::download(
                            new DonasiOnlineExport(
                                $this->getFilteredExportQuery(),
                                $this->getActiveFilterSummary(),
                                $this->getReportProgramTitle(),
                            ),
                            $this->getExportFilename('xlsx')
                        );
                    }),

                Action::make('exportPdf')
                    ->label('Cetak PDF (.pdf)')
                    ->icon('heroicon-o-printer')
                    ->action(function (): StreamedResponse {
                        $records = $this->getFilteredExportQuery()->get();

                        $pdf = Pdf::loadView('exports.donasi-online-pdf', [
                            'records' => $records,
                            'reportTitle' => $this->getReportProgramTitle(),
                            'filterSummary' => $this->getActiveFilterSummary(),
                        ])->setPaper('a4', 'landscape');

                        return response()->streamDownload(
                            fn () => print($pdf->output()),
                            $this->getExportFilename('pdf')
                        );
                    }),
            ])
                ->label('Cetak Data')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->button(),

            CreateAction::make()
                ->label('Input Donasi Manual')
                ->modalHeading('Donasi Online')
                ->modalWidth(Width::Medium)
                ->modalSubmitActionLabel('Simpan Donasi')
                ->modalFooterActionsAlignment(Alignment::End)
                ->mutateDataUsing(function (array $data): array {
                    $digits = (int) preg_replace('/\D/', '', (string) ($data['nominal_donasi'] ?? 0));

                    if ($digits < 1000) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'nominal_donasi' => 'Nominal donasi minimal Rp 1.000.',
                        ]);
                    }

                    $data['nominal_donasi'] = $digits;
                    $data['tanggal'] ??= now()->toDateString();
                    $data['status'] ??= 'draft';

                    return $data;
                }),
        ];
    }
    protected function getReportProgramTitle(): string
    {
        $programId = $this->tableFilters['program_donasi_id']['value'] ?? null;

        if (filled($programId)) {
            $judul = \App\Models\ProgramDonasi::query()->whereKey($programId)->value('judul');

            return $judul ? 'Laporan Donasi Online - ' . $judul : 'Laporan Donasi Online';
        }

        $activeProgram = \App\Models\ProgramDonasi::query()
            ->where('is_active', true)
            ->value('judul');

        return $activeProgram
            ? 'Laporan Donasi Online - ' . $activeProgram
            : 'Laporan Donasi Online (Semua Program)';
    }

    protected function getReportProgramSlug(): string
    {
        $programId = $this->tableFilters['program_donasi_id']['value'] ?? null;

        $judul = filled($programId)
            ? \App\Models\ProgramDonasi::query()->whereKey($programId)->value('judul')
            : \App\Models\ProgramDonasi::query()->where('is_active', true)->value('judul');

        if (blank($judul)) {
            return 'semua-program';
        }

        // Ubah "Program Donasi Ramadhan" -> "ProgramDonasiRamadhan" (StudlyCase aman untuk nama file)
        $clean = \Illuminate\Support\Str::of((string) $judul)
            ->ascii()
            ->replaceMatches('/[^A-Za-z0-9\s]+/', ' ')
            ->studly()
            ->toString();

        return $clean !== '' ? $clean : 'semua-program';
    }

    protected function getExportFilename(string $extension): string
    {
        $programSlug = $this->getReportProgramSlug();
        $timestamp = now()->format('Y-m-d-His');

        return "donasi-online-{$programSlug}-{$timestamp}.{$extension}";
    }
}