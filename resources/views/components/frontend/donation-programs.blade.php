<section class="bg-white px-4 py-4">
    <h2 class="mb-5 text-[18px] font-semibold text-[#225979]">
        Donasi Program Masjid
    </h2>

    <div class="space-y-5">
        @forelse ($programDonasis as $program)

            <div data-donation-card class="relative aspect-[16/9] w-full overflow-hidden rounded-2xl bg-[#225979] shadow-md">

                @if (!empty($program->foto))
                    <div class="absolute inset-0 overflow-hidden" data-donation-slider>
                        @foreach ($program->foto as $index => $foto)
                            <img
                                src="{{ Storage::disk('public')->url($foto) }}"
                                alt="{{ $program->judul }}"
                                class="absolute inset-0 h-full w-full object-cover transition-opacity duration-700 ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                                data-donation-slide
                                aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                                @if ($index > 0) loading="lazy" @endif
                            >
                        @endforeach
                    </div>
                @endif

                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-black/20"></div>

                <div class="absolute inset-0 flex flex-col justify-between p-4 text-white">

                    {{-- Blok Nominal Donasi --}}
                    <div>
                        <h3 class="mt-3 text-[clamp(18px,10vw,32px)] font-semibold leading-tight">
                            Rp. {{ number_format($program->jumlah_kebutuhan, 0, ',', '.') }}
                        </h3>
                    </div>

                    {{-- Blok Detail Program dan Statistik --}}
                    <div>
                        <p class="text-[11px] font-medium text-white/90">
                            Detail Program
                        </p>

                        @if ($program->detail_program)
                            <div class="mt-1 flex w-full min-w-0 flex-nowrap gap-1 overflow-hidden">
                                @foreach (explode(',', $program->detail_program) as $detail)
                                    <span class="flex min-w-0 flex-1 items-center justify-center whitespace-nowrap rounded-full bg-[#F5F4D6] px-1 py-1 text-center text-[clamp(5px,1.7vw,8px)] font-medium leading-tight text-[#225979]">
                                        {{ trim($detail) }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        {{-- Progress --}}
                        <div class="mt-1.5 h-[9px] w-full overflow-hidden rounded-full bg-[#F5F4D6]">
                            <div class="h-full w-0 rounded-full bg-[#225979]"></div>
                        </div>

                        {{-- Statistik --}}
                        <div class="mt-1 grid grid-cols-3 items-center gap-1 text-[9px]">
                            <p>
                                Saldo Masuk
                                <span class="font-bold">-</span>
                            </p>

                            <p class="text-center">
                                <span class="font-bold">-</span> Donatur
                            </p>

                            <p class="text-right">
                                Kekurangan
                                <span class="font-bold text-red-400">-</span>
                            </p>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="grid grid-cols-2 gap-2">
                        <a
                            href="{{ route('infaq.sekarang') }}"
                            onclick="this.animate([{backgroundColor:'#225979'},{backgroundColor:'#F5F4D6'}],{duration:100})"
                            class="flex items-center justify-center gap-1.5 rounded-full bg-[#F5F4D6] px-2 py-2.5 text-[12px] font-semibold text-[#225979] transition-colors duration-200 hover:bg-[#225979] hover:text-[#F5F4D6] active:bg-[#F5F4D6]"
                        >
                            Infaq Sekarang
                        </a>

                        <a
                            href="#donatur-tetap"
                            onclick="this.animate([{backgroundColor:'#F5F4D6'},{backgroundColor:'#225979'}],{duration:100})"
                            class="flex items-center justify-center gap-1.5 rounded-full bg-[#225979] px-2 py-2.5 text-[12px] font-semibold text-[#F5F4D6] transition-colors duration-200 hover:bg-[#2687BB] hover:text-[#F5F4D6] active:bg-[#225979]"
                        >
                            Daftar Donatur Tetap
                        </a>
                    </div>

                </div>
            </div>
        @empty
            <div class="rounded-2xl bg-gray-50 px-5 py-8 text-center">
                <p class="text-sm text-gray-500">
                    Belum ada program donasi yang tersedia.
                </p>
            </div>
        @endforelse
    </div>
</section>
