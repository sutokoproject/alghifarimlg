@extends('layouts.frontend')

@section('content')
    <div class="min-h-screen bg-white pb-16">

        {{-- Banner Hero Slider --}}
        @if ($sliders->isNotEmpty())
            <section
                class="mx-4 pt-4"
                data-hero-slider
                data-hero-card
            >
                <div class="relative aspect-[16/9] w-full overflow-hidden rounded-2xl shadow-sm">
                    @foreach ($sliders as $index => $slider)
                        <div
                            class="absolute inset-0 transition-opacity duration-700 ease-in-out {{ $index === 0 ? 'opacity-100' : 'pointer-events-none opacity-0' }}"
                            data-hero-slide
                            aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                        >
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($slider->image_path) }}"
                                alt="Slider Masjid Al-Ghifari {{ $index + 1 }}"
                                class="h-full w-full object-cover"
                                @if ($index !== 0) loading="lazy" @else fetchpriority="high" @endif
                            >
                        </div>
                    @endforeach
                </div>

                @if ($sliders->count() > 1)
                    <div class="mt-2.5 flex items-center justify-center gap-1.5">
                        @foreach ($sliders as $index => $slider)
                            <button
                                type="button"
                                class="h-1.5 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-5 bg-[#225979]' : 'w-1.5 bg-gray-300' }}"
                                data-hero-dot="{{ $index }}"
                                aria-label="Tampilkan slide {{ $index + 1 }}"
                                aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        {{-- Daftar Berita + Search + Filter Popover --}}
        <section
            id="daftar-berita"
            data-berita-page
            class="mx-auto w-full max-w-[430px] px-4 pt-6"
        >
            <div class="mb-3.5 flex items-center justify-between gap-2">
                <h1 class="text-[18px] font-semibold text-[#225979]">
                    Berita Terbaru
                </h1>

                <span
                    data-berita-active-label
                    class="hidden rounded-full bg-[#225979]/10 px-3 py-1 text-[11px] font-medium text-[#225979]"
                ></span>
            </div>

            {{-- Search + Tombol Filter --}}
            <div class="relative mb-4">
                <div class="flex items-center gap-2">
                    <div
                        class="flex h-11 flex-1 items-center rounded-full border border-gray-400 bg-gray-100 px-4 transition-all duration-200 focus-within:border-[#2687BB] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#2687BB]/35 focus-within:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
                    >
                        <input
                            id="search-berita"
                            type="search"
                            placeholder="Cari judul atau jenis berita..."
                            autocomplete="off"
                            data-berita-search
                            class="w-full bg-transparent text-xs text-gray-700 outline-none placeholder:text-gray-400"
                        >
                    </div>

                    <button
                        type="button"
                        data-berita-filter-toggle
                        aria-expanded="false"
                        aria-controls="berita-filter-panel"
                        aria-label="Filter jenis berita"
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-gray-400 bg-gray-100 text-gray-500 transition hover:border-[#2687BB] hover:bg-gray-200/80 hover:text-[#225979]"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16l-6.5 7.5V19l-3 1v-7.5L4 5Z"/>
                        </svg>
                    </button>
                </div>

                {{-- Panel Filter Jenis Berita (tanpa tombol Terapkan / Reset & tanpa centang) --}}
                <div
                    id="berita-filter-panel"
                    data-berita-filter-panel
                    class="absolute right-0 top-13 z-30 hidden w-full rounded-2xl border border-gray-200 bg-white p-3 shadow-xl"
                >
                    <p class="mb-2 px-1 text-[11px] font-semibold uppercase tracking-wide text-gray-400">
                        Jenis Berita
                    </p>

                    <div class="flex flex-col gap-1">
                        <button
                            type="button"
                            data-berita-filter="all"
                            data-berita-filter-label="Semua"
                            aria-pressed="true"
                            class="w-full rounded-xl bg-[#225979] px-3.5 py-2.5 text-left text-xs font-semibold text-white transition"
                        >
                            Semua
                        </button>

                        @foreach ($jenisBeritas as $jenis)
                            <button
                                type="button"
                                data-berita-filter="{{ $jenis->id }}"
                                data-berita-filter-label="{{ $jenis->nama }}"
                                aria-pressed="false"
                                class="w-full rounded-xl bg-transparent px-3.5 py-2.5 text-left text-xs font-medium text-gray-700 transition hover:bg-gray-100"
                            >
                                {{ $jenis->nama }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- List Kartu Berita --}}
            <div class="space-y-3">
                @forelse ($beritas as $berita)
                    @php
                        $jenisNama = $berita->jenisBerita?->nama ?? 'Berita';
                        $searchText = mb_strtolower($berita->judul . ' ' . $jenisNama);
                    @endphp

                    <a
                        href="{{ route('berita.show', $berita) }}"
                        data-berita-item
                        data-jenis-id="{{ $berita->jenis_berita_id }}"
                        data-search-text="{{ $searchText }}"
                        class="block rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#2687BB]/40"
                    >
                        <article class="flex items-center gap-3 rounded-2xl border border-gray-200 bg-white p-2.5 shadow-sm transition-all duration-300 ease-out hover:-translate-y-0.5 hover:border-[#2687BB]/50 hover:shadow-md">
                            @if ($berita->foto)
                                <div class="h-[74px] w-[112px] shrink-0 overflow-hidden rounded-xl bg-gray-100">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($berita->foto) }}"
                                        alt="{{ $berita->judul }}"
                                        class="h-full w-full object-cover"
                                        loading="lazy"
                                    >
                                </div>
                            @else
                                <div class="flex h-[74px] w-[112px] shrink-0 items-center justify-center rounded-xl bg-gray-100">
                                    <span class="text-[11px] text-gray-400">Tanpa Foto</span>
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <p class="text-[11px] font-medium text-[#2687BB]">
                                    {{ $jenisNama }}
                                </p>

                                <h2 class="mt-0.5 line-clamp-2 text-[14px] font-semibold leading-snug text-gray-800">
                                    {{ $berita->judul }}
                                </h2>

                                <p class="mt-1 text-[10px] text-gray-400">
                                    {{ $berita->tanggal?->locale('id')->translatedFormat('l, j F Y') }}
                                </p>
                            </div>
                        </article>
                    </a>
                @empty
                    <div class="rounded-2xl bg-gray-50 px-5 py-10 text-center">
                        <p class="text-sm text-gray-500">Belum ada berita tersedia.</p>
                    </div>
                @endforelse

                <div
                    data-berita-empty
                    class="hidden rounded-2xl bg-gray-50 px-5 py-10 text-center"
                >
                    <p class="text-sm font-medium text-gray-600">Berita tidak ditemukan.</p>
                    <p class="mt-1 text-xs text-gray-400">Coba kata kunci lain atau pilih jenis berita Semua.</p>
                </div>
            </div>
        </section>
    </div>
@endsection