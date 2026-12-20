@extends('layouts.frontend')

@section('content')
    <div class="min-h-screen bg-white pb-16">
        <article class="mx-auto w-full max-w-[430px] px-[18px] pt-6">

            {{-- Judul Utama --}}
            <h1 class="text-lg font-bold uppercase leading-snug text-[#225979]">
                {{ $berita->judul }}
            </h1>

            {{-- Metadata: Jenis Berita & Tanggal --}}
            <div class="mt-3 flex items-center justify-between gap-3 text-xs">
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
                <div class="mt-5 text-sm leading-[1.65] text-gray-600 [&_h2]:mt-3 [&_h2]:mb-1.5 [&_h2]:text-base [&_h2]:font-bold [&_h2]:text-[#225979] [&_h3]:mt-2.5 [&_h3]:mb-1 [&_h3]:text-sm [&_h3]:font-bold [&_h3]:text-[#225979] [&_li]:mb-1.5 [&_li]:text-sm [&_li]:leading-[1.65] [&_ol]:my-2 [&_ol]:list-decimal [&_ol]:pl-5 [&_p]:my-2 [&_p]:text-sm [&_p]:leading-[1.65] [&_ul]:my-2 [&_ul]:list-disc [&_ul]:pl-5">
                    {!! $berita->deskripsi !!}
                </div>

        </article>

        {{-- Form Donasi di Bawah Artikel --}}
        <div class="mx-auto w-full max-w-[430px] pt-4">
            @include('components.frontend.form-donasi')
        </div>
    </div>
@endsection