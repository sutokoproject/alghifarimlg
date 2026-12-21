@extends('layouts.frontend')

@section('content')
    @php
        $programs = $programDonasis ?? collect();
        $aktif = $programAktif ?? $programs->first();
        $kebutuhan = (float) ($aktif?->jumlah_kebutuhan ?? 0);
        $masuk = (float) ($aktif?->saldo_masuk ?? 0);
        $kekurangan = max(0, $kebutuhan - $masuk);
        $fotoProgram = $aktif?->foto_path
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($aktif->foto_path)
            : null;

        $rasio = $kebutuhan > 0 ? min(100, ($masuk / $kebutuhan) * 100) : 0;

        if ($rasio <= 0) {
            $persenTampil = '0';
        } elseif ($rasio < 0.01) {
            $persenTampil = '<0,01';
        } elseif ($rasio < 1) {
            $persenTampil = rtrim(rtrim(number_format($rasio, 2, ',', '.'), '0'), ',');
        } else {
            $persenTampil = rtrim(rtrim(number_format($rasio, 1, ',', '.'), '0'), ',');
        }

        $persenBar = $masuk > 0 && $kebutuhan > 0
            ? max(2, min(100, $rasio))
            : 0;
    @endphp

    <div class="min-h-screen bg-white pb-6">

        {{-- 1. Hero Slider --}}
        @if ($sliders->isNotEmpty())
            <div class="pt-2">
                @include('components.frontend.hero-slider', [
                    'sliders' => $sliders,
                ])
            </div>
        @endif

        <main class="mx-auto w-full max-w-[430px] px-[18px] pt-6">

            {{-- 2. Card Program Donasi Aktif (Teks 1 -> Foto -> Teks 2) --}}
            @if ($aktif)
                <section class="overflow-hidden">
                    <h2 class="text-lg font-bold uppercase leading-snug text-[#225979]">
                        {{ $aktif->judul }}
                    </h2>

                    @if ($aktif->deskripsi_program)
                        <div class="mt-3 text-sm leading-[1.65] text-gray-600 [&_h2]:mt-3 [&_h2]:mb-1.5 [&_h2]:text-base [&_h2]:font-bold [&_h2]:text-[#225979] [&_h3]:mt-2.5 [&_h3]:mb-1 [&_h3]:text-sm [&_h3]:font-bold [&_h3]:text-[#225979] [&_li]:mb-1.5 [&_li]:text-sm [&_li]:leading-[1.65] [&_ol]:my-2 [&_ol]:list-decimal [&_ol]:pl-5 [&_p]:my-2 [&_p]:text-sm [&_p]:leading-[1.65] [&_ul]:my-2 [&_ul]:list-disc [&_ul]:pl-5">
                            {!! $aktif->deskripsi_program !!}
                        </div>
                    @endif

                    @if ($fotoProgram)
                        <div class="my-4 overflow-hidden rounded-xl bg-slate-100">
                            <img
                                src="{{ $fotoProgram }}"
                                alt="{{ $aktif->judul }}"
                                class="h-auto w-full object-cover"
                            >
                        </div>
                    @endif

                    @if ($aktif->deskripsi_lanjutan)
                        <div class="mt-3 text-sm leading-[1.65] text-gray-600 [&_h2]:mt-3 [&_h2]:mb-1.5 [&_h2]:text-base [&_h2]:font-bold [&_h2]:text-[#225979] [&_h3]:mt-2.5 [&_h3]:mb-1 [&_h3]:text-sm [&_h3]:font-bold [&_h3]:text-[#225979] [&_li]:mb-1.5 [&_li]:text-sm [&_li]:leading-[1.65] [&_ol]:my-2 [&_ol]:list-decimal [&_ol]:pl-5 [&_p]:my-2 [&_p]:text-sm [&_p]:leading-[1.65] [&_ul]:my-2 [&_ul]:list-disc [&_ul]:pl-5">
                            {!! $aktif->deskripsi_lanjutan !!}
                        </div>
                    @endif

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
                            <span class="font-semibold text-[#2687BB] tabular-nums">{{ $persenTampil }}%</span>
                        </div>
                        <p class="mt-0.5 text-[11px] text-gray-500">
                            Target: Rp {{ number_format($kebutuhan, 0, ',', '.') }} · Kekurangan: Rp {{ number_format($kekurangan, 0, ',', '.') }}
                        </p>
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

        </main>

        {{-- Form Donasi di Bawah Artikel --}}
        <div class="mx-auto w-full max-w-[430px] pt-4">
            @include('components.frontend.form-donasi')
        </div>
    </div>

    <script src="{{ asset('js/infaq-sekarang.js') }}" defer></script>
@endsection