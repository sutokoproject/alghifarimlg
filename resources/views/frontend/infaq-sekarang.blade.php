@extends('layouts.frontend')

@section('content')
    @php
        $programs = $programDonasis ?? collect();
        $aktif = $programAktif ?? $programs->first();
        $kebutuhan = (int) ($aktif?->jumlah_kebutuhan ?? 0);
        $masuk = (int) ($aktif?->saldo_masuk ?? 0);
        $kekurangan = max(0, $kebutuhan - $masuk);
        $persen = $kebutuhan > 0 ? min(100, round(($masuk / $kebutuhan) * 100)) : 0;
        $fotoProgram = $aktif?->foto_path
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($aktif->foto_path)
            : null;
        $persenAman = (int) ($persen ?? 0);
    @endphp

    <div class="min-h-screen bg-white pb-12">

        {{-- 1. Hero Slider --}}
        @if ($sliders->isNotEmpty())
            <section class="mx-auto mt-4 w-full max-w-[430px] px-[18px]" data-hero-slider data-hero-card>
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
                    <div class="mt-2 flex items-center justify-center gap-1.5">
                        @foreach ($sliders as $index => $slider)
                            <button
                                type="button"
                                class="h-1.5 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-5 bg-[#2687BB]' : 'w-1.5 bg-gray-300' }}"
                                data-hero-dot="{{ $index }}"
                                aria-label="Tampilkan slide {{ $index + 1 }}"
                                aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        <main class="mx-auto w-full max-w-[430px] space-y-5 pt-4">

            {{-- 2. Card Program Donasi Aktif (Teks 1 -> Foto -> Teks 2) --}}
            @if ($aktif)
                <section class="overflow-hidden rounded-2xl bg-white">
                    <div class="p-4">
                        <h2 class="mt-2 text-base font-bold text-[#225979]">
                            {{ $aktif->judul }}
                        </h2>

                        @if ($aktif->deskripsi_program)
                            <p class="mt-2 pb-5 text-xs leading-relaxed text-gray-600">
                                {{ $aktif->deskripsi_program }}
                            </p>
                        @endif

                        @if ($fotoProgram)
                            <div class="my-3.5 overflow-hidden rounded-xl bg-slate-100">
                                <img
                                    src="{{ $fotoProgram }}"
                                    alt="{{ $aktif->judul }}"
                                    class="h-auto w-full object-cover"
                                >
                            </div>
                        @endif

                        @if ($aktif->deskripsi_lanjutan)
                            <div class="pt-5 text-xs leading-relaxed text-gray-600">
                                {!! nl2br(e($aktif->deskripsi_lanjutan)) !!}
                            </div>
                        @endif

                        @php
                            $persenTampil = $kebutuhan > 0 ? min(100, round(($masuk / $kebutuhan) * 100)) : 0;
                            $persenBar = $masuk > 0 ? max(2, min(100, ($masuk / $kebutuhan) * 100)) : 0;
                        @endphp

                        <div class="mt-4 border-t border-slate-100 pt-3.5">
                            <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-200">
                                <div
                                    @class(['h-full rounded-full bg-[#225979] transition-all duration-500'])
                                    @style(['width: ' . number_format($persenBar, 2, '.', '') . '%'])
                                ></div>
                            </div>
                            <div class="mt-2 flex items-center justify-between text-xs">
                                <div>
                                    <span class="text-gray-500">Terkumpul:</span>
                                    <strong class="text-[#225979]">Rp {{ number_format($masuk, 0, ',', '.') }}</strong>
                                </div>
                                <span class="font-semibold text-[#2687BB]">{{ $persenTampil }}%</span>
                            </div>
                            <p class="mt-0.5 text-[11px] text-gray-500">
                                Target: Rp {{ number_format($kebutuhan, 0, ',', '.') }} · Kekurangan: Rp {{ number_format($kekurangan, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </section>
            @endif

            {{-- Notifikasi Sukses / Error --}}
            @if (session('success'))
                <div class="mx-[18px] rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mx-[18px] rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                    <ul class="list-disc space-y-0.5 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- 3. Component Card Formulir Donasi --}}
            @include('components.frontend.form-donasi', [
                'programAktif' => $aktif,
            ])

        </main>
    </div>

    <script src="{{ asset('js/infaq-sekarang.js') }}" defer></script>
@endsection