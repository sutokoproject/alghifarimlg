@extends('layouts.frontend')

@section('title', 'Beranda | Masjid Al-Ghifari')

@section('content')

    <div class="min-h-screen bg-white">

        {{-- Hero Slider dan CTA --}}
        <section class="relative bg-gradient-to-b from-[#2687BB] to-[#225979] pb-[42px]">

            @include('components.frontend.header')

            <div class="pt-[86px]">
                @include('components.frontend.hero-slider', [
                    'sliders' => $sliders,
                ])
            </div>

            <div class="absolute left-4 right-4 z-20" style="bottom: -24px;">
                <div class="flex h-[56px] items-center justify-between gap-2 rounded-full bg-[#F4F1D9] p-2 shadow-md">

                    <div class="min-w-0 pl-3">
                        <h2 class="truncate text-[15px] font-semibold leading-tight text-[#225979]">
                            Simpan Hartamu Diakhirat
                        </h2>

                        <p class="text-[9px] leading-tight text-gray-500">
                            Investasikan Hartamu Untuk Akhirat
                        </p>
                    </div>

                    <a
                        href="{{ route('infaq.sekarang') }}"
                        class="flex shrink-0 items-center gap-1 rounded-full bg-[#225979] px-5 py-2.5 text-sm font-semibold text-[#F5F4D6] transition-colors duration-200 hover:bg-[#2687BB] active:bg-[#2687BB]"
                    >
                        <img
                            src="{{ asset('images/donasi.svg') }}"
                            alt=""
                            class="h-5 w-5 object-contain"
                        >
                        Donasi
                    </a>

                </div>
            </div>

        </section>

        {{-- Menu Utama --}}
        <div class="mb-1">
            @include('components.frontend.quick-menu')
        </div>

        {{-- Program Donasi --}}
        <section id="donasi" class="mb-1">
            @include('components.frontend.donation-programs', [
                'programDonasis' => $programDonasis,
            ])
        </section>

        {{-- Acara Terbaru --}}
        <div class="mb-1">
            @include('components.frontend.event-home', [
                'events' => $events,
            ])
        </div>

        {{-- Info Kajian --}}
        <div class="mb-1">
            @include('components.frontend.kajian-home', [
                'jadwalKajianMendatang' => $jadwalKajianMendatang,
                'tanggalKajian' => $tanggalKajian,
                'fotoKajian' => $fotoKajian,
            ])
        </div>

        {{-- Berita Terbaru --}}
        <div class="mb-1">
        @include('components.frontend.latest-news', [
            'beritas' => $beritas,
        ])
        </div>

    </div>

@endsection