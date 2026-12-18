@extends('layouts.frontend')

@section('content')
    <div class="min-h-screen bg-white pb-16">
        <article class="mx-auto w-full max-w-[430px] px-[18px] pt-5">

            {{-- Judul Utama --}}
            <h1 class="text-[16px] font-bold uppercase leading-snug text-[#225979]">
                {{ $berita->judul }}
            </h1>

            {{-- Metadata: Jenis Berita & Tanggal --}}
            <div class="mt-3 flex items-center justify-between gap-3 text-[11px]">
                <span class="font-medium text-[#2687BB]">
                    {{ $berita->jenisBerita->nama ?? 'Berita' }}
                </span>

                @if ($berita->tanggal)
                    <time
                        datetime="{{ \Carbon\Carbon::parse($berita->tanggal)->toDateString() }}"
                        class="text-gray-400"
                    >
                        {{ \Carbon\Carbon::parse($berita->tanggal)->locale('id')->translatedFormat('l, j F Y') }}
                    </time>
                @endif
            </div>

            {{-- Foto Berita --}}
            @if ($berita->foto)
                <div class="mt-4 overflow-hidden rounded-2xl bg-gray-100 shadow-sm">
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($berita->foto) }}"
                        alt="{{ $berita->judul }}"
                        class="aspect-[16/10] w-full object-cover"
                        loading="lazy"
                    >
                </div>
            @endif

            {{-- Isi / Deskripsi Berita --}}
            <div class="mt-5 space-y-4 text-[13px] leading-relaxed text-gray-600">
                {!! nl2br(e($berita->deskripsi)) !!}
            </div>

        </article>

        {{-- Form Donasi di Bawah Artikel --}}
        <div class="mx-auto w-full max-w-[430px] pt-4">
            @include('components.frontend.form-donasi')
        </div>
    </div>
@endsection