@if ($sliders->isNotEmpty())
    <section
        class="mx-4 mt-4"
        data-hero-slider
        data-hero-card
    >
        <div class="relative aspect-[16/9] w-full overflow-hidden rounded-2xl">
            @foreach ($sliders as $index => $slider)
                <div
                    class="absolute inset-0 transition-opacity duration-700 ease-in-out {{ $index === 0 ? 'opacity-100' : 'pointer-events-none opacity-0' }}"
                    data-hero-slide
                    aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                >
                    <img
                        src="{{ Storage::disk('public')->url($slider->image_path) }}"
                        alt="Slider Masjid Al-Ghifari {{ $index + 1 }}"
                        class="h-full w-full object-cover"
                        @if ($index !== 0) loading="lazy" @else fetchpriority="high" @endif
                    >
                </div>
            @endforeach
        </div>

        @if ($sliders->count() > 1)
            <div class="mt-2 flex justify-center items-center gap-1.5">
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