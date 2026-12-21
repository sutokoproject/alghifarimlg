
@php
    $homeEvents = $events
        ->sortByDesc('tanggal')
        ->take(4);
@endphp

@if ($homeEvents->isNotEmpty())
    <section id="acara-terbaru" class="bg-white px-4 py-4">

        {{-- Header Section --}}
        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-[18px] font-semibold text-[#225979]">
                Acara Terbaru
            </h2>

            <a
                href="{{ route('event') }}"
                class="flex items-center gap-1 text-[11px] font-medium text-gray-400 transition-colors duration-200 hover:text-[#2687BB] active:text-[#2687BB]"
            >
                Lihat Semua
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M13 6l6 6-6 6"/>
                </svg>
            </a>
        </div>

        {{-- Event Cards --}}
        <div class="flex snap-x snap-mandatory gap-4 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">

            @foreach ($homeEvents as $event)
                @php
                    $eventDate = $event->tanggal
                        ? \Carbon\Carbon::parse($event->tanggal)->startOfDay()
                        : null;

                    $isFinished = isset($event->is_finished)
                        ? (bool) $event->is_finished
                        : ($eventDate
                            ? $eventDate->lt(\Carbon\Carbon::today())
                            : false);
                @endphp

                <article
                    class="relative h-[340px] w-[256px] shrink-0 snap-start overflow-hidden rounded-[22px] bg-[#225979] shadow-sm"
                    data-event-card
                >

                    @if ($event->foto)
                        <img
                            src="{{ Storage::disk('public')->url($event->foto) }}"
                            alt="{{ $event->judul }}"
                            class="absolute inset-0 h-full w-full object-cover"
                            loading="lazy"
                        >
                    @endif

                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-black/10"></div>

                    <div class="absolute inset-x-0 bottom-0 p-4">
                        @if ($isFinished)
                            <button
                                type="button"
                                disabled
                                class="flex w-full cursor-not-allowed items-center justify-center gap-1.5 rounded-full bg-gray-500/90 px-4 py-2.5 text-[14px] font-semibold text-white/90"
                            >
                                Acara Selesai
                            </button>
                        @else
                            <a
                                href="{{ route('event.daftar', $event) }}"
                                class="flex w-full items-center justify-center gap-1.5 rounded-full bg-[#225979] px-4 py-2.5 text-[14px] font-semibold text-[#F5F4D6] transition-colors duration-200 hover:bg-[#2687BB] hover:text-[#F5F4D6] active:bg-[#225979]"
                            >
                                Daftar Sekarang
                            </a>
                        @endif
                    </div>

                </article>
            @endforeach

        </div>

    </section>
@endif
