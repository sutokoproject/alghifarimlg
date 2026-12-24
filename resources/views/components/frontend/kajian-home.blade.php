<section id="info-kajian" class="bg-white px-4 py-4">

    {{-- Header --}}
    <div class="mb-5 flex items-center justify-between gap-2">
        <h2 class="text-[18px] font-semibold text-[#225979]">
            Info Kajian Rutin
        </h2>

        <a
            href="{{ route('kajian-rutin') }}"
            class="flex items-center gap-1 text-[11px] font-medium text-gray-400 transition-colors duration-200 hover:text-[#2687BB] active:text-[#2687BB]"
            onclick="this.classList.add('text-[#2687BB]'); setTimeout(() => this.classList.remove('text-[#2687BB]'), 350)"
        >
            Tanya Jadwal Kajian
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
        </a>
    </div>

    @if ($jadwalKajianMendatang && $tanggalKajian)

        <div data-kajian-card class="relative aspect-[16/9] w-full overflow-hidden rounded-2xl bg-[#225979]">

            {{-- Background --}}
            @if ($fotoKajian)
                <img
                    src="{{ Storage::disk('public')->url($fotoKajian) }}"
                    alt="Background Kajian"
                    class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-out"
                >
            @endif

            {{-- Overlay --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/35 to-black/20"></div>

            <div class="absolute inset-0 flex flex-col justify-between p-4 text-white">

                {{-- Badge Mendatang --}}
                <div class="flex justify-end">
                    <span class="inline-flex items-center gap-2 rounded-full bg-[#FFFFFF] px-3 py-1 text-[10px] font-medium text-[#225979]">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-500 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-red-600"></span>
                        </span>
                        Mendatang
                    </span>
                </div>

                {{-- Informasi Kajian --}}
                <div>
                    <span class="inline-flex rounded-full bg-[#225979] px-3 py-1 text-[10px] font-medium text-white">
                        Kajian {{ ucfirst($jadwalKajianMendatang->kategori) }}
                        -
                            {{ $tanggalKajian->locale('id')->dayOfWeekIso === 7
                                ? 'Ahad'
                                : $tanggalKajian->locale('id')->translatedFormat('l') }},
                            {{ $tanggalKajian->locale('id')->translatedFormat('d F Y') }}
                    </span>

                    <h3
                        data-fit-text
                        class="mt-1 w-full whitespace-nowrap text-[28px] font-semibold leading-tight text-white"
                    >
                        {{ $jadwalKajianMendatang->nama_kajian }}
                    </h3>

                    <p class="mt-1 text-[clamp(12px,3.5vw,18px)] font-medium leading-tight text-white/95">
                        {{ $jadwalKajianMendatang->nama_ustadz }}
                    </p>
                </div>

            </div>
        </div>

    @else

        <div class="flex aspect-[16/9] items-center justify-center rounded-2xl bg-gray-100 p-5 text-center">
            <p class="text-sm text-gray-500">
                Belum ada jadwal kajian mendatang.
            </p>
        </div>

    @endif

</section>
