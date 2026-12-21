
<section class="bg-white px-4 py-4">
    <h2 class="mb-5 text-[18px] font-semibold text-[#225979]">
        Donasi Program Masjid
    </h2>

    <div class="space-y-5">
        @forelse ($programDonasis as $program)
            @php
                $target = (float) ($program->jumlah_kebutuhan ?? $program->target_dana ?? 0);
                $saldoMasuk = (float) ($program->saldo_masuk ?? $program->total_masuk ?? 0);
                $jumlahDonatur = (int) ($program->donatur_done_count ?? $program->jumlah_donatur ?? 0);

                $kekurangan = isset($program->saldo_kekurangan)
                    ? (float) $program->saldo_kekurangan
                    : max(0, $target - $saldoMasuk);

                $ratio = $target > 0
                    ? min(100, ($saldoMasuk / $target) * 100)
                    : 0;

                $persen = $ratio > 0 && $ratio < 1
                    ? number_format($ratio, 1, ',', '.')
                    : (string) (int) round($ratio);

                $persenVisual = $target > 0 && $saldoMasuk > 0
                    ? max(2, min(100, round($ratio, 2)))
                    : 0;

                $details = is_array($program->detail_program)
                    ? $program->detail_program
                    : array_filter(array_map(
                        'trim',
                        explode(',', (string) ($program->detail_program ?? ''))
                    ));

                $detailItems = collect($details)
                    ->map(fn ($d) => trim((string) $d))
                    ->filter()
                    ->values();
            @endphp

            <div class="relative min-h-[215px] w-full overflow-hidden rounded-2xl bg-gradient-to-br from-[#13384E] via-[#225979] to-[#2687BB] shadow-md sm:min-h-[235px]">

                {{-- ORNAMEN --}}
                <div class="pointer-events-none absolute inset-0 overflow-hidden rounded-[inherit]">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#2687BB] via-[#225979] to-[#122e40]"></div>

                    <svg class="h-full w-full opacity-50"
                        viewBox="0 0 600 320"
                        fill="none"
                        preserveAspectRatio="xMidYMid slice"
                        aria-hidden="true"
                    >
                        <defs>
                            <linearGradient id="blueRibbon04" x1="0%" y1="100%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#F5F4D6" stop-opacity="0.12" />
                                <stop offset="65%" stop-color="#e0f2fe" stop-opacity="0.45" />
                                <stop offset="100%" stop-color="#F5F4D6" stop-opacity="0.3" />
                            </linearGradient>
                        </defs>

                        @for ($i = 0; $i < 12; $i++)
                            <path
                                d="M -20 340 C {{ 90 + $i * 16 }} 140, {{ 270 + $i * 12 }} 95, 630 {{ 20 + $i * 18 }}"
                                stroke="url(#blueRibbon04)"
                                stroke-width="0.9"
                            />
                        @endfor
                    </svg>
                </div>

                <div class="relative z-10 flex min-h-[215px] flex-col justify-between gap-3 p-4 text-white sm:min-h-[235px]">

                    {{-- INFORMASI PROGRAM --}}
                    <div>
                        <p class="line-clamp-1 text-lg font-medium uppercase tracking-wider text-[#F5F4D6]">
                            {{ $program->judul }}
                        </p>

                        <p class="mt-1 text-[10px] font-medium text-[#F5F4D6]">
                            Saldo Masuk
                        </p>

                        <h3 class="text-[clamp(18px,10vw,32px)] font-semibold leading-tight tabular-nums">
                            Rp. {{ number_format($saldoMasuk, 0, ',', '.') }}
                        </h3>

                        <div class="mt-2 flex items-center gap-1.5 text-[10px] leading-tight">
                            <span class="text-white/80">Total Kebutuhan</span>

                            <span class="font-bold text-[#F5F4D6] tabular-nums">
                                Rp {{ number_format($target, 0, ',', '.') }}
                            </span>
                        </div>

                        {{-- PROGRESS BAR --}}
                        <div class="mt-1 h-[9px] w-full overflow-hidden rounded-full bg-white/25">
                            <div
                                @class(['h-full rounded-full bg-[#F5F4D6] transition-all duration-500'])
                                @style(['width: ' . number_format($persenVisual, 2, '.', '') . '%'])
                            ></div>
                        </div>

                        {{-- STATISTIK --}}
                        <div class="mt-1 grid grid-cols-3 items-start gap-1.5 text-[9px] leading-tight">
                            <div class="min-w-0">
                                <p class="text-white/80">Kekurangan</p>
                                <p class="font-bold text-amber-200 tabular-nums">
                                    Rp {{ number_format($kekurangan, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="min-w-0 text-center">
                                <p class="text-white/80">Donatur</p>
                                <p class="font-bold text-[#F5F4D6] tabular-nums">
                                    {{ number_format($jumlahDonatur, 0, ',', '.') }} Orang
                                </p>
                            </div>

                            <div class="min-w-0 text-right">
                                <p class="text-white/80">Persentase</p>
                                <p class="font-bold text-[#F5F4D6] tabular-nums">
                                    {{ $persen }}%
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- DETAIL PROGRAM --}}
                    <div>
                        <div class="flex items-center justify-between text-[11px] font-medium text-white/90">
                            <span>Detail Program</span>
                        </div>

                        @if ($detailItems->isNotEmpty())
                            <div
                                class="detail-program-layout relative mt-1 w-full min-w-0"
                                data-details="{{ json_encode($detailItems->values()->all()) }}"
                            >

                                {{-- PENGUKUR BADGE --}}
                                <div class="detail-program-measure pointer-events-none invisible absolute left-0 top-0 flex w-max flex-nowrap items-center gap-1 whitespace-nowrap" aria-hidden="true">
                                    @foreach ($detailItems as $detail)
                                        <span class="inline-flex shrink-0 items-center rounded-full border border-[#F5F4D6]/80 px-1.5 py-1 text-[clamp(5px,1.7vw,8px)] font-medium leading-tight">
                                            {{ $detail }}
                                        </span>
                                    @endforeach
                                </div>

                                {{-- BARIS PERTAMA --}}
                                <div class="detail-program-row1 grid w-full min-w-0 gap-1">
                                    @foreach ($detailItems as $detail)
                                        <span class="flex min-w-0 items-center justify-center overflow-hidden rounded-full border border-[#F5F4D6]/80 bg-transparent px-1.5 py-1 text-[clamp(5px,1.7vw,8px)] font-medium leading-tight text-[#F5F4D6]">
                                            <span class="block w-full truncate text-center">
                                                {{ $detail }}
                                            </span>
                                        </span>
                                    @endforeach
                                </div>

                                {{-- BARIS KEDUA --}}
                                <div class="detail-program-row2 mt-1 flex w-full min-w-0 flex-wrap items-center gap-1"></div>

                            </div>
                        @endif
                    </div>

                    {{-- TOMBOL --}}
                    <div class="grid grid-cols-2 gap-2">
                        <a
                            href="{{ route('infaq.sekarang') }}"
                            class="flex min-w-0 items-center justify-center gap-1.5 truncate rounded-full bg-[#F5F4D6] px-2 py-2.5 text-[10px] font-semibold text-[#225979] transition-colors duration-200 hover:bg-[#225979] hover:text-[#F5F4D6] active:opacity-90 sm:text-[12px]"
                        >
                            Infaq Sekarang
                        </a>

                        <a
                            href="{{ route('pendaftar-donatur-tetap.index') }}"
                            class="flex min-w-0 items-center justify-center gap-1.5 truncate rounded-full bg-[#225979] px-2 py-2.5 text-[10px] font-semibold text-[#F5F4D6] transition-colors duration-200 hover:border-[#2687BB] hover:bg-[#2687BB] active:bg-[#225979] sm:text-[12px]"
                        >
                            Daftar Donatur Tetap
                        </a>
                    </div>

                </div>
            </div>

        @empty
            <div class="rounded-2xl bg-gray-50 px-5 py-8 text-center">
                <p class="text-sm text-gray-500">
                    Belum ada program donasi aktif yang tersedia.
                </p>
            </div>
        @endforelse
    </div>
</section>
