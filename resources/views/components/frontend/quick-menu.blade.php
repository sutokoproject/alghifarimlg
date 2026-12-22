<section class="bg-white px-3 pt-[48px]">
    <div class="grid grid-cols-4 gap-2">

        {{-- Kajian Rutin --}}
        <a href="{{ route('kajian-rutin') }}" class="flex min-w-0 flex-col items-center text-center transition-all duration-200 ease-out hover:scale-105 active:scale-95">
            <div class="flex h-[60px] w-[60px] max-w-full items-center justify-center rounded-[14px] bg-[#225979] transition-colors duration-200 active:bg-[#2687BB]">
                <img src="{{ asset('images/kajian.svg') }}" alt="Kajian Rutin" class="h-[30px] w-[30px] object-contain">
            </div>
            <span class="mt-2 text-[11px] leading-[1.4] text-[#225979]">Kajian Rutin</span>
        </a>

        {{-- Buka Puasa --}}
        <a href="{{ route('buka-puasa.index') }}" class="flex min-w-0 flex-col items-center text-center transition-all duration-200 ease-out hover:scale-105 active:scale-95">
            <div class="flex h-[60px] w-[60px] max-w-full items-center justify-center rounded-[14px] bg-[#225979] transition-colors duration-200 active:bg-[#2687BB]">
                <img src="{{ asset('images/makan.svg') }}" alt="Buka Puasa" class="h-[30px] w-[30px] object-contain">
            </div>
            <span class="mt-2 text-[11px] leading-[1.4] text-[#225979]">Buka Puasa<br>GRATIS</span>
        </a>

        {{-- Operasional Dakwah --}}
        <a href="{{ route('operasional-dakwah.index') }}" class="flex min-w-0 flex-col items-center text-center transition-all duration-200 ease-out hover:scale-105 active:scale-95">
            <div class="flex h-[60px] w-[60px] max-w-full items-center justify-center rounded-[14px] bg-[#225979] transition-colors duration-200 active:bg-[#2687BB]">
                <img src="{{ asset('images/operasional.svg') }}" alt="Operasional Dakwah" class="h-[30px] w-[30px] object-contain">
            </div>
            <span class="mt-2 text-[11px] leading-[1.4] text-[#225979]">Operasional<br>Dakwah</span>
        </a>

        {{-- Event & Kajian Spesial --}}
        <a href="{{ route('event') }}" class="flex min-w-0 flex-col items-center text-center transition-all duration-200 ease-out hover:scale-105 active:scale-95">
            <div class="flex h-[60px] w-[60px] max-w-full items-center justify-center rounded-[14px] bg-[#225979] transition-colors duration-200 active:bg-[#2687BB]">
                <img src="{{ asset('images/event.svg') }}" alt="Event" class="h-[30px] w-[30px] object-contain">
            </div>
            <span class="mt-2 text-[11px] leading-[1.4] text-[#225979]">Event & Kajian<br>Spesial</span>
        </a>

    </div>
</section>