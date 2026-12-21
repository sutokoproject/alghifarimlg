@php
    $aktifProgram = $programAktif ?? \App\Models\ProgramDonasi::query()->where('is_active', true)->first();
    $oldNominal = old('nominal_donasi', '');
    $hasOldNominal = filled($oldNominal);
    $waUrl = session('wa_url');
@endphp

<section
    id="donasi"
    data-donation-form
    @if ($waUrl) data-wa-url="{{ $waUrl }}" @endif
    class="mx-[18px] mt-5 rounded-2xl bg-[#e5e5e5] p-[18px]"
>
    <h2 class="text-sm font-bold text-[#225979]">
        Simpan Hartamu Disurga
    </h2>

    @if ($waUrl)
        <div class="mt-3 rounded-xl border border-emerald-300 bg-emerald-50 p-3 text-xs text-emerald-800">
            <p class="font-semibold">Donasi tersimpan sebagai Draft.</p>
            <a
                href="{{ $waUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="mt-2 inline-flex items-center justify-center rounded-full bg-[#225979] px-4 py-2 text-xs font-semibold text-white hover:bg-[#2687BB]"
            >
                Buka WhatsApp Konfirmasi
            </a>
        </div>
    @endif

    <form action="{{ route('infaq.sekarang.store') }}" method="POST" novalidate data-donation-submit-form>
        @csrf
        <input type="hidden" name="program_donasi_id" value="{{ $aktifProgram?->id }}">

        <div class="mt-4 space-y-4">
            <div>
                <label class="mb-2 block text-sm text-gray-700">
                    Nama Lengkap <span class="text-[#2687BB]">*</span>
                </label>
                <input
                    type="text"
                    name="nama_lengkap"
                    value="{{ old('nama_lengkap') }}"
                    placeholder="Fulan..."
                    required
                    data-donation-input
                    data-required-nama
                    class="h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35 focus:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm text-gray-700">
                    Nomor handphone (WhatsApp) <span class="text-[#2687BB]">*</span>
                </label>
                <input
                    type="tel"
                    name="no_hp"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    value="{{ old('no_hp') }}"
                    placeholder="08xxxxxx..."
                    required
                    data-donation-input
                    data-required-hp
                    class="h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35 focus:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm text-gray-700">Alamat (Opsional)</label>
                <input
                    type="text"
                    name="alamat"
                    value="{{ old('alamat') }}"
                    placeholder="Griya Shanta..."
                    data-donation-input
                    class="h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35 focus:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
                >
            </div>
        </div>

        <div class="mt-6">
            <p class="mb-3 text-sm text-gray-700">
                Pilih Nominal Donasi <span class="text-[#2687BB]">*</span>
            </p>

            <div class="flex gap-1.5 overflow-x-auto pb-2">
                @foreach ([50000, 100000, 25000, 10000] as $nominal)
                    <button
                        type="button"
                        data-nominal-preset="{{ $nominal }}"
                        aria-pressed="false"
                        class="inline-flex h-11 shrink-0 items-center justify-center whitespace-nowrap rounded-full border border-gray-400 px-4 text-sm font-medium leading-none tabular-nums text-gray-700 transition-colors duration-150 hover:border-[#2687BB]"
                    >
                        Rp. {{ number_format($nominal, 0, ',', '.') }}
                    </button>
                @endforeach
            </div>

            <input
                type="text"
                name="nominal_donasi"
                inputmode="numeric"
                value="{{ $oldNominal }}"
                placeholder="Input Nominal Lain, Misal 1.000.000"
                required
                data-donation-input
                data-nominal-custom
                class="mt-2 h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-center outline-none transition-all duration-200 placeholder:text-xs placeholder:font-normal placeholder:tracking-normal placeholder:text-gray-500 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35 focus:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)] {{ $hasOldNominal ? 'text-lg font-bold tracking-wide text-[#225979] tabular-nums' : 'text-xs' }}"
            >
        </div>

        <div class="mt-5 flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-semibold text-gray-700">Sembunyikan Nama Saya</p>
                <p class="text-xs text-gray-500">Tampil sebagai 'Hamba Allah' di daftar donatur</p>
            </div>

            <label class="relative inline-flex cursor-pointer items-center">
                <input
                    type="checkbox"
                    name="sembunyikan_nama"
                    value="1"
                    data-hide-name-toggle
                    @checked(old('sembunyikan_nama'))
                    class="peer sr-only"
                >
                <span class="h-6 w-10 rounded-full bg-gray-400 transition peer-checked:bg-[#225979]"></span>
                <span class="absolute left-1 h-4 w-4 rounded-full bg-white transition peer-checked:translate-x-4"></span>
            </label>
        </div>

        <div class="mt-5">
            <button
                type="submit"
                class="flex h-11 w-full items-center justify-center rounded-full bg-[#225979] text-sm font-semibold text-white shadow-sm transition hover:bg-[#2687BB] active:scale-[0.99]"
            >
                Donasi
            </button>
        </div>
    </form>
</section>