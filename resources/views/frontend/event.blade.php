@extends('layouts.frontend')

@section('content')
    <div class="min-h-screen bg-white pb-12">

        {{-- Header Banner sesuai mockup --}}
        <header class="bg-[#225979] px-10 py-6 text-center shadow-sm">
            <h1 class="leading-snug tracking-wide">
                <span class="block text-lg font-bold text-[#F5F4D6]">
                    Event Kajian Spesial
                </span>
                <span class="block text-md font-base text-white/95">
                    Masjid Abu Dzar Alghifari Malang
                </span>
            </h1>
        </header>

        {{-- Daftar Kartu Event --}}
        <main class="mx-auto w-full max-w-[430px] space-y-5 px-4 pt-6">
            @forelse ($events as $event)
                @php
                    $isFinished = (bool) ($event->is_finished ?? false);
                @endphp

                <article
                    class="group relative aspect-[3/4] w-full overflow-hidden rounded-[26px] bg-[#225979] shadow-md"
                    data-event-id="{{ $event->id }}"
                >
                    @if ($event->foto)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($event->foto) }}"
                            alt="{{ $event->judul }}"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.02]"
                            loading="lazy"
                        >
                    @endif

                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-black/15"></div>

                    <div class="absolute inset-x-0 bottom-0 p-5">
                        @if ($isFinished)
                            <button
                                type="button"
                                disabled
                                class="flex h-12 w-full cursor-not-allowed items-center justify-center rounded-full bg-gray-500/90 px-5 text-[14px] font-semibold text-white/90"
                            >
                                Acara Selesai
                            </button>
                        @else
                            <a
                                href="{{ route('event.daftar', $event->slug ?: $event->id) }}"
                                data-event-judul="{{ $event->judul }}"
                                class="flex h-12 w-full items-center justify-center rounded-full bg-[#F5F4D6] px-5 text-[14px] font-semibold text-[#225979] shadow-sm transition hover:bg-[#225979] hover:text-[#F5F4D6] active:scale-[0.99]"
                            >
                                Daftar Sekarang
                            </a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-2xl bg-gray-100 px-5 py-12 text-center">
                    <p class="text-sm font-semibold text-gray-600">Belum ada event tersedia.</p>
                    <p class="mt-1 text-xs text-gray-500">Event &amp; kajian spesial akan tampil di sini.</p>
                </div>
            @endforelse
        </main>

    </div>
@endsection