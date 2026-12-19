<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $reportTitle ?? 'Laporan Donasi Online' }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        .header { margin-bottom: 14px; border-bottom: 2px solid #225979; padding-bottom: 8px; }
        .header h2 { margin: 0; color: #225979; font-size: 16px; }
        .header p { margin: 3px 0 0; font-size: 10px; color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background-color: #225979; color: #ffffff; font-size: 10px; }
        .num { text-align: right; }
        .center { text-align: center; }
        .total-row td { background-color: #f1f5f9; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $reportTitle ?? 'Laporan Donasi Online' }}</h2>
        <p>
            Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB |
            Total Data: {{ $records->count() }} |
            Filter: {{ $filterSummary ?? 'Semua Data (Tanpa Filter)' }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="center" style="width: 36px;">No</th>
                <th>Nama</th>
                <th>No. Handphone</th>
                <th>Alamat</th>
                <th class="num">Nominal Donasi</th>
                <th class="center">Tanggal</th>
                <th class="center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $index => $row)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $row->nama_tampil }}</td>
                    <td>{{ $row->no_handphone }}</td>
                    <td>{{ $row->alamat ?: '-' }}</td>
                    <td class="num">Rp {{ number_format((int) $row->nominal_donasi, 0, ',', '.') }}</td>
                    <td class="center">{{ $row->tanggal?->format('d/m/Y') ?? '-' }}</td>
                    <td class="center">{{ strtoupper((string) $row->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">Tidak ada data donasi.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="4" class="num">Total Nominal</td>
                <td class="num">Rp {{ number_format((int) $records->sum('nominal_donasi'), 0, ',', '.') }}</td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>
</body>
</html>