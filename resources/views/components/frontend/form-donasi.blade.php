<section id="donasi" data-donation-form class="mx-[18px] mt-5 rounded-2xl bg-[#e5e5e5] p-[18px]">
    <h2 class="text-sm font-bold text-[#225979]">
        Simpan Hartamu Disurga
    </h2>

    <div class="mt-4 space-y-4">
        <div>
            <label class="mb-2 block text-sm text-gray-700">Nama Lengkap</label>
            <input
                type="text"
                placeholder="Fulan..."
                data-donation-input
                class="h-11 w-full rounded-full border-1 border-gray-400 bg-transparent px-4 text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35 focus:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
            >
        </div>

        <div>
            <label class="mb-2 block text-sm text-gray-700">Nomor handphone (WhatsApp)</label>
            <input
                type="tel"
                placeholder="08xxxxxx..."
                data-donation-input
                class="h-11 w-full rounded-full border-1 border-gray-400 bg-transparent px-4 text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35 focus:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
            >
        </div>

        <div>
            <label class="mb-2 block text-sm text-gray-700">Alamat (Opsional)</label>
            <input
                type="text"
                placeholder="Griya Shanta..."
                data-donation-input
                class="h-11 w-full rounded-full border-1 border-gray-400 bg-transparent px-4 text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35 focus:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
            >
        </div>
    </div>

    <div class="mt-6">
        <p class="mb-3 text-sm text-gray-700">Pilih Nominal Donasi</p>

        <div class="text-sm flex gap-1.5 overflow-x-auto pb-2">
            @foreach ([50000, 100000, 25000, 10000] as $i => $nominal)
                <button
                    type="button"
                    data-nominal-preset="{{ $nominal }}"
                    aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                    class="h-11 shrink-0 rounded-full border-1 px-4 inline-flex items-center justify-center leading-none text-sm transition-all duration-200 {{ $i === 0 ? 'border-[#225979] bg-[#225979] font-semibold text-white' : 'border-gray-400 text-gray-700 hover:border-[#2687BB]' }}"
                >
                    Rp. {{ number_format($nominal, 0, ',', '.') }}
                </button>
            @endforeach
        </div>

        <input
            type="text"
            inputmode="numeric"
            placeholder="Nominal Lain, Misal 1.000.000"
            data-donation-input
            data-nominal-custom
            class="mt-2 h-11 w-full rounded-full border-1 border-gray-400 bg-transparent px-4 text-center text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35 focus:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
        >
    </div>

    <div class="mt-5 flex items-center justify-between gap-3">
        <div>
            <p class="text-sm font-semibold text-gray-700">Sembunyikan Nama Saya</p>
            <p class="text-xs text-gray-500">Tampil sebagai 'Hamba Allah' di daftar donatur</p>
        </div>

        <label class="relative inline-flex cursor-pointer items-center">
            <input type="checkbox" class="peer sr-only">
            <span class="h-6 w-10 rounded-full bg-gray-400 transition peer-checked:bg-[#225979]"></span>
            <span class="absolute left-1 h-4 w-4 rounded-full bg-white transition peer-checked:translate-x-4"></span>
        </label>
    </div>
</section>