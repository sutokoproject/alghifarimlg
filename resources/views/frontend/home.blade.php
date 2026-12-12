
@extends('layouts.frontend')

@section('title', 'Beranda | Masjid Al-Ghifari')

@section('content')

    <div class="min-h-screen bg-white">

        <section class="relative bg-gradient-to-b from-[#2687BB] to-[#225979] pb-[42px]">

            @include('components.frontend.header')

            <div class="pt-[92px]">

                @include('components.frontend.hero-slider', [
                    'sliders' => $sliders,
                ])

            </div>

<div class="absolute left-4 right-4 z-20" style="bottom: -28px;">
    <div class="flex h-[56px] items-center justify-between gap-2 rounded-full bg-[#F4F1D9] p-2 shadow-md">

        <div class="min-w-0 pl-3">
            <h2 class="truncate text-[15px] font-semibold leading-tight text-[#28677B]">
                Simpan Hartamu Diakhirat
            </h2>

            <p class="text-[9px] leading-tight text-gray-500">
                Investasikan Hartamu Untuk Kehidupan Akhirat
            </p>
        </div>

        <a
            href="#donasi"
            class="flex shrink-0 items-center gap-2 rounded-full bg-[#28677B] px-5 py-3 text-sm font-semibold text-[#F5F4D6]"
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

        <section id="donasi" class="bg-white pt-16">
        </section>

    </div>

@endsection
