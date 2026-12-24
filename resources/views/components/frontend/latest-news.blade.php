<section id="berita" class="bg-white px-4 py-4">

    {{-- Header --}}
    <div class="mb-5 flex items-center justify-between">
        <h2 class="text-[18px] font-semibold text-[#225979]">
            Berita Terbaru
        </h2>

        <a
            href="{{ route('berita.index') }}"
            class="group/link inline-flex items-center gap-1 text-[11px] font-medium text-gray-400 transition-colors duration-200 hover:text-[#2687BB] active:text-[#225979]"
        >
            Lihat Semua
            <svg class="h-4 w-4 transition-transform duration-200 ease-out group-hover/link:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
        </a>
    </div>

    {{-- Daftar Berita --}}
    <div class="space-y-3">

        @forelse ($beritas as $berita)

            <a
                href="{{ route('berita.show', $berita) }}"
                class="group block rounded-2xl focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2687BB]/50"
            >
                <article
                    data-berita-card
                    class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white p-2 shadow-[0_2px_10px_-3px_rgba(34,89,121,0.06)] transition-[border-color,box-shadow,transform] duration-200 ease-out group-hover:border-[#2687BB]/45 group-hover:shadow-[0_10px_24px_-8px_rgba(34,89,121,0.16)] group-active:scale-[0.99] group-active:shadow-[0_2px_6px_-2px_rgba(34,89,121,0.1)]"
                >

                    {{-- Foto --}}
                    @if ($berita->foto)
                        <div class="h-[75px] w-[112px] shrink-0 overflow-hidden rounded-xl bg-slate-100">
                            <img
                                src="{{ Storage::disk('public')->url($berita->foto) }}"
                                alt="{{ $berita->judul }}"
                                class="h-full w-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.04]"
                                loading="lazy"
                            >
                        </div>
                    @else
                        <div class="flex h-[88px] w-[112px] shrink-0 items-center justify-center rounded-xl bg-slate-100">
                            <span class="text-xs text-gray-400">Tanpa Foto</span>
                        </div>
                    @endif

                    {{-- Informasi Berita --}}
                    <div class="min-w-0 flex-1">
                        <p class="text-[12px] font-medium text-[#225979]">
                            {{ $berita->jenisBerita?->nama ?? 'Berita' }}
                        </p>

                        <h3 class="mt-0.5 line-clamp-2 text-[14px] font-semibold leading-snug text-gray-800 transition-colors duration-200 group-hover:text-[#225979]">
                            {{ $berita->judul }}
                        </h3>

                        <p class="mt-1 text-[10px] text-gray-400">
                            {{ $berita->tanggal?->locale('id')->translatedFormat('l, j F Y') }}
                        </p>
                    </div>

                </article>
            </a>

        @empty

            <div class="rounded-2xl bg-gray-50 px-5 py-8 text-center">
                <p class="text-sm text-gray-500">
                    Belum ada berita terbaru.
                </p>
            </div>

        @endforelse

    </div>

</section>