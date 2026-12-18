@if ($fotoThumbnails->isNotEmpty())
    <section class="px-[18px]" data-banner-slider>
        <div
            id="banner-thumbnail"
            class="relative aspect-video w-full overflow-hidden rounded-2xl bg-[#225979]"
        >
            @foreach ($fotoThumbnails as $index => $foto)
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($foto->image_path) }}"
                    alt="Banner Kajian {{ $index + 1 }}"
                    data-banner-slide
                    aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                    class="absolute inset-0 h-full w-full object-cover transition-opacity duration-700 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                >
            @endforeach
        </div>

        @if ($fotoThumbnails->count() > 1)
            <div class="mt-2 flex justify-center gap-1">
                @foreach ($fotoThumbnails as $index => $foto)
                    <button
                        type="button"
                        data-banner-dot
                        class="h-1 rounded-full transition-all {{ $index === 0 ? 'w-3 bg-[#225979]' : 'w-1 bg-gray-300' }}"
                        aria-label="Banner {{ $index + 1 }}"
                        aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                    ></button>
                @endforeach
            </div>
        @endif
    </section>
@endif