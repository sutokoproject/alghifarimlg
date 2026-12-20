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
                <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-[#F5F4D6]/15 blur-xl"></div>
                <div class="pointer-events-none absolute -bottom-14 -left-10 h-44 w-44 rounded-full bg-cyan-300/15 blur-2xl"></div>
                <div class="pointer-events-none absolute right-6 top-1/2 h-24 w-24 -translate-y-1/2 rotate-12 rounded-3xl border border-white/15 bg-white/5"></div>
                <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(245,244,214,0.16),transparent_55%)]"></div>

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