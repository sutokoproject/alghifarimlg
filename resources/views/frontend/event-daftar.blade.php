@extends('layouts.frontend')

@section('content')
    <div class="min-h-screen bg-white pb-6">

        {{-- Header Biru --}}
        <header class="bg-[#225979] px-10 py-6 text-center text-white shadow-sm">
            <h1 class="text-[15px] font-semibold leading-snug">
                {{ $event->judul }}
            </h1>
        </header>

        <main class="mx-auto w-full max-w-[430px] px-[18px] pt-6">

            {{-- Notifikasi Sukses / Error --}}
            @if (session('success'))
                <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                    <ul class="list-disc space-y-0.5 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Card Formulir Pendaftaran --}}
            <section
                id="pendaftaran-event"
                data-event-donation-form
                class="rounded-2xl bg-[#e5e5e5] p-[18px]"
            >
                <h2 class="text-sm font-bold text-[#225979]">
                    Formulir Pendaftaran
                </h2>

                <form
                    action="{{ route('event.daftar.store', $event) }}"
                    method="POST"
                >
                    @csrf

                    <div class="mt-4 space-y-4">
                        <div>
                            <label for="nama_lengkap" class="mb-2 block text-sm text-gray-700">
                                Nama Lengkap
                            </label>
                            <input
                                id="nama_lengkap"
                                name="nama_lengkap"
                                type="text"
                                value="{{ old('nama_lengkap') }}"
                                placeholder="Fulan..."
                                required
                                class="h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35 focus:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
                            >
                        </div>

                        <div>
                            <label for="no_hp" class="mb-2 block text-sm text-gray-700">
                                Nomor handphone (WhatsApp)
                            </label>
                            <input
                                id="no_hp"
                                name="no_hp"
                                type="tel"
                                value="{{ old('no_hp') }}"
                                placeholder="08xxxxxx..."
                                required
                                class="h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35 focus:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
                            >
                        </div>

                        <div>
                            <label for="alamat" class="mb-2 block text-sm text-gray-700">
                                Alamat (Opsional)
                            </label>
                            <input
                                id="alamat"
                                name="alamat"
                                type="text"
                                value="{{ old('alamat') }}"
                                placeholder="Griya Shanta..."
                                class="h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35 focus:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
                            >
                        </div>
                    </div>

                    <div class="mt-6">
                        <p class="mb-3 text-sm text-gray-700">
                            Pilih Nominal Donasi (Opsional)
                        </p>

                        <div class="flex gap-1.5 overflow-x-auto pb-2 text-sm">
                            @foreach ([50000, 100000, 25000, 10000] as $nominal)
                                <button
                                    type="button"
                                    data-nominal-preset="{{ $nominal }}"
                                    aria-pressed="false"
                                    class="inline-flex h-11 shrink-0 items-center justify-center rounded-full border border-gray-400 px-4 text-sm leading-none text-gray-700 transition-all duration-200 hover:border-[#2687BB]"
                                >
                                    Rp. {{ number_format($nominal, 0, ',', '.') }}
                                </button>
                            @endforeach
                        </div>

                        <input
                            name="nominal_donasi"
                            type="text"
                            inputmode="numeric"
                            value="{{ old('nominal_donasi') }}"
                            placeholder="Nominal Lain, Misal 1.000.000"
                            data-nominal-custom
                            class="mt-2 h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-center text-xs outline-none transition-all duration-200 placeholder:text-xs placeholder:font-normal focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35 focus:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
                        >
                    </div>

                    <div class="mt-5">
                        @if ($isFinished)
                            <button
                                type="button"
                                disabled
                                class="flex h-11 w-full cursor-not-allowed items-center justify-center rounded-full bg-gray-400 text-sm font-semibold text-white"
                            >
                                Acara Selesai
                            </button>
                        @else
                            <button
                                type="submit"
                                class="flex h-11 w-full items-center justify-center rounded-full bg-[#225979] text-sm font-semibold text-white shadow-sm transition hover:bg-[#2687BB] active:scale-[0.99]"
                            >
                                Daftar Sekarang
                            </button>
                        @endif
                    </div>
                </form>
            </section>

            {{-- Deskripsi Event --}}
            <article class="mt-6 space-y-4 text-[13px] leading-relaxed text-gray-600">
                @if ($event->tanggal)
                    <p class="text-xs font-semibold text-[#225979]">
                        Tanggal: {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d F Y') }}
                    </p>
                @endif

                @if ($event->deskripsi)
                    <div class="mt-3 text-sm leading-[1.65] text-gray-600 [&_h2]:mt-3 [&_h2]:mb-1.5 [&_h2]:text-base [&_h2]:font-bold [&_h2]:text-[#225979] [&_h3]:mt-2.5 [&_h3]:mb-1 [&_h3]:text-sm [&_h3]:font-bold [&_h3]:text-[#225979] [&_li]:mb-1.5 [&_li]:text-sm [&_li]:leading-[1.65] [&_ol]:my-2 [&_ol]:list-decimal [&_ol]:pl-5 [&_p]:my-2 [&_p]:text-sm [&_p]:leading-[1.65] [&_ul]:my-2 [&_ul]:list-disc [&_ul]:pl-5">
                        {!! $event->deskripsi !!}
                    </div>
                @endif
            </article>

        </main>
    </div>

<script>
        document.addEventListener('DOMContentLoaded', () => {
            const formSection = document.querySelector('[data-event-donation-form]');
            if (!formSection) return;

            const presets = Array.from(formSection.querySelectorAll('[data-nominal-preset]'));
            const customInput = formSection.querySelector('[data-nominal-custom]');
            if (!customInput) return;

            const activeClasses = ['border-[#225979]', 'bg-[#225979]', 'font-semibold', 'text-white'];
            const inactiveClasses = ['border-gray-400', 'text-gray-700', 'hover:border-[#2687BB]'];
            const numberTextClasses = ['text-base', 'font-bold', 'tracking-wide', 'text-[#225979]'];
            const placeholderTextClasses = ['text-xs', 'font-normal', 'tracking-normal', 'text-gray-700'];

            const formatRupiah = (digits) => digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            const syncInputScale = (hasValue) => {
                numberTextClasses.forEach((cls) => customInput.classList.toggle(cls, hasValue));
                placeholderTextClasses.forEach((cls) => customInput.classList.toggle(cls, !hasValue));
            };

            const syncPresetState = (activeValue) => {
                presets.forEach((btn) => {
                    const isMatch = activeValue !== '' && btn.dataset.nominalPreset === activeValue;
                    btn.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
                    activeClasses.forEach((cls) => btn.classList.toggle(cls, isMatch));
                    inactiveClasses.forEach((cls) => btn.classList.toggle(cls, !isMatch));
                });
            };

            const applyValue = (digits) => {
                const formatted = digits ? formatRupiah(digits) : '';
                customInput.value = formatted;
                syncInputScale(Boolean(formatted));
                syncPresetState(digits);
            };

            presets.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const rawValue = btn.dataset.nominalPreset || '';
                    const isAlreadyActive = btn.getAttribute('aria-pressed') === 'true';

                    applyValue(isAlreadyActive ? '' : rawValue);
                });
            });

            customInput.addEventListener('input', () => {
                const digits = customInput.value.replace(/\D/g, '');
                applyValue(digits);
            });

            const initialDigits = customInput.value.replace(/\D/g, '');
            applyValue(initialDigits);
        });
    </script>
@endsection