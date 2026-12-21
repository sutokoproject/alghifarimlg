<section class="bg-white px-4 py-4">
    <h2 class="mb-5 text-[18px] font-semibold text-[#225979]">
        Donasi Program Masjid
    </h2>

    <div class="space-y-5">
        @forelse ($programDonasis as $program)
            @php
                $target = (int) ($program->jumlah_kebutuhan ?? 0);
                $saldoMasuk = (int) ($program->saldo_masuk ?? 0);
                $jumlahDonatur = (int) ($program->donatur_done_count ?? $program->jumlah_donatur ?? 0);
                $kekurangan = (int) ($program->saldo_kekurangan ?? max(0, $target - $saldoMasuk));
                $persen = $target > 0 ? min(100, (int) round(($saldoMasuk / $target) * 100)) : 0;
                $persenVisual = $target > 0 && $saldoMasuk > 0
                    ? max(2, min(100, round(($saldoMasuk / $target) * 100, 2)))
                    : 0;

                $details = is_array($program->detail_program)
                    ? $program->detail_program
                    : array_filter(array_map('trim', explode(',', (string) ($program->detail_program ?? ''))));
            @endphp

            <div class="relative min-h-[215px] w-full overflow-hidden rounded-2xl bg-gradient-to-br from-[#13384E] via-[#225979] to-[#2687BB] shadow-md sm:min-h-[235px]">
                {{-- Ornamen gradasi & shape --}}
                <div class="pointer-events-none absolute inset-0 overflow-hidden rounded-[inherit]">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#2687BB] via-[#225979] to-[#122e40]"></div>
                    <svg class="h-full w-full opacity-50" viewBox="0 0 600 320" fill="none" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                        <defs>
                            <linearGradient id="blueRibbon04" x1="0%" y1="100%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#F5F4D6" stop-opacity="0.12" />
                                <stop offset="65%" stop-color="#e0f2fe" stop-opacity="0.45" />
                                <stop offset="100%" stop-color="#F5F4D6" stop-opacity="0.3" />
                            </linearGradient>
                        </defs>
                        @for ($i = 0; $i < 12; $i++)
                            <path d="M -20 340 C {{ 90 + $i * 16 }} 140, {{ 270 + $i * 12 }} 95, 630 {{ 20 + $i * 18 }}" stroke="url(#blueRibbon04)" stroke-width="0.9" />
                        @endfor
                    </svg>
                </div>

                <div class="relative z-10 flex min-h-[215px] flex-col justify-between gap-3 p-4 text-white sm:min-h-[235px]">
                    <div>
                        <p class="line-clamp-1 text-[11px] font-medium uppercase tracking-wider text-[#F5F4D6]/90">
                            {{ $program->judul }}
                        </p>
                        <h3 class="mt-1 text-[clamp(18px,10vw,32px)] font-semibold leading-tight">
                            Rp. {{ number_format($target, 0, ',', '.') }}
                        </h3>
                    </div>

                    <div>
                        <div class="flex items-center justify-between text-[11px] font-medium text-white/90">
                            <span>Detail Program</span>
                            <span>{{ $persen }}%</span>
                        </div>

                        @if (!empty($details))
                            <div class="mt-1 flex w-full min-w-0 flex-nowrap gap-1 overflow-hidden">
                                @foreach ($details as $detail)
                                    <span class="flex min-w-0 flex-1 items-center justify-center whitespace-nowrap rounded-full bg-[#F5F4D6] px-1.5 py-1 text-center text-[clamp(5px,1.7vw,8px)] font-medium leading-tight text-[#225979]">
                                        {{ $detail }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-1.5 h-[9px] w-full overflow-hidden rounded-full bg-white/25">
                            <div
                                @class(['h-full rounded-full bg-[#F5F4D6] transition-all duration-500'])
                                @style(['width: ' . number_format($persenVisual, 2, '.', '') . '%'])
                            ></div>
                        </div>

                        <div class="mt-1 grid grid-cols-3 items-center gap-1 text-[9px]">
                            <p class="truncate">
                                Saldo Masuk
                                <span class="font-bold text-[#F5F4D6]">
                                    Rp {{ number_format($saldoMasuk, 0, ',', '.') }}
                                </span>
                            </p>

                            <p class="text-center">
                                <span class="font-bold text-[#F5F4D6]">{{ number_format($jumlahDonatur, 0, ',', '.') }}</span> Donatur
                            </p>

                            <p class="truncate text-right">
                                Kekurangan
                                <span class="font-bold text-amber-200">
                                    Rp {{ number_format($kekurangan, 0, ',', '.') }}
                                </span>
                            </p>
                        </div>
                    </div>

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