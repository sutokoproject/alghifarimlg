@extends('layouts.frontend')

@section('content')
    @php
        $programs = $donaturTetapPrograms ?? ($programs ?? collect());
        $aktif = $programAktif ?? $programs->first();

        $richClasses = 'mt-3 text-sm leading-[1.65] text-gray-600 [&_h2]:mt-3 [&_h2]:mb-1.5 [&_h2]:text-base [&_h2]:font-bold [&_h2]:text-[#225979] [&_h3]:mt-2.5 [&_h3]:mb-1 [&_h3]:text-sm [&_h3]:font-bold [&_h3]:text-[#225979] [&_li]:mb-1.5 [&_li]:text-sm [&_li]:leading-[1.65] [&_ol]:my-2 [&_ol]:list-decimal [&_ol]:pl-5 [&_p]:my-2 [&_p]:text-sm [&_p]:leading-[1.65] [&_ul]:my-2 [&_ul]:list-disc [&_ul]:pl-5';

        $foto1Path = \App\Models\DonaturTetapProgram::normalizePath($aktif?->foto_1);
        $foto2Path = \App\Models\DonaturTetapProgram::normalizePath($aktif?->foto_2);
        $foto1 = $foto1Path ? \Illuminate\Support\Facades\Storage::disk('public')->url($foto1Path) : null;
        $foto2 = $foto2Path ? \Illuminate\Support\Facades\Storage::disk('public')->url($foto2Path) : null;
    @endphp

    <div class="min-h-screen bg-white pb-8">

        {{-- 1. Hero Slider --}}
        @if (isset($sliders) && $sliders->isNotEmpty())
            <div class="pt-2">
                @include('components.frontend.hero-slider', [
                    'sliders' => $sliders,
                ])
            </div>
        @endif

        <main class="mx-auto w-full max-w-[430px] px-[18px] pt-6">

            {{-- 2. Konten Program Donatur Tetap --}}
            @if ($aktif)
                <section id="donatur-tetap" class="overflow-hidden">
                    <h2 class="text-lg font-bold uppercase leading-snug text-[#225979]">
                        {{ $aktif->judul }}
                    </h2>

                    @if ($aktif->deskripsi_1)
                        <div class="{{ $richClasses }}">
                            {!! $aktif->deskripsi_1 !!}
                        </div>
                    @endif

                    @if ($foto1)
                        <div class="my-4 overflow-hidden rounded-xl bg-slate-100">
                            <img
                                src="{{ $foto1 }}"
                                alt="{{ $aktif->judul }} - Foto 1"
                                class="h-auto w-full object-cover"
                            >
                        </div>
                    @endif

                    @if ($aktif->deskripsi_2)
                        <div class="{{ $richClasses }}">
                            {!! $aktif->deskripsi_2 !!}
                        </div>
                    @endif

                    @if ($foto2)
                        <div class="my-4 overflow-hidden rounded-xl bg-slate-100">
                            <img
                                src="{{ $foto2 }}"
                                alt="{{ $aktif->judul }} - Foto 2"
                                class="h-auto w-full object-cover"
                            >
                        </div>
                    @endif

                    @if ($aktif->deskripsi_3)
                        <div class="{{ $richClasses }}">
                            {!! $aktif->deskripsi_3 !!}
                        </div>
                    @endif
                </section>
            @endif

            {{-- Notifikasi Sukses / Error --}}
            @if (session('success'))
                <div class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                    <ul class="list-disc space-y-0.5 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- 3. Formulir Pendaftaran Donatur Tetap --}}
            <section
                id="form-donatur-tetap"
                class="mt-5 rounded-2xl bg-[#e5e5e5] p-[18px]"
            >
                <h2 class="text-sm font-bold text-[#225979]">
                    Formulir Pendaftaran Donatur Tetap
                </h2>

                    <form
                        action="{{ route('pendaftar-donatur-tetap.store') }}"
                        method="POST"
                        data-pendaftar-donatur-tetap-form
                    >
                    @csrf

                    @if ($aktif)
                        <input type="hidden" name="donatur_tetap_program_id" value="{{ $aktif->id }}">
                    @endif

                    <div class="mt-4 space-y-4">
                        <div>
                            <label for="dt_nama_lengkap" class="mb-2 block text-sm text-gray-700">
                                Nama Lengkap
                            </label>
                            <input
                                id="dt_nama_lengkap"
                                name="nama_lengkap"
                                type="text"
                                value="{{ old('nama_lengkap') }}"
                                placeholder="Fulan..."
                                required
                                class="h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35"
                            >
                        </div>

                        <div>
                            <label for="dt_no_hp" class="mb-2 block text-sm text-gray-700">
                                Nomor Handphone (WhatsApp)
                            </label>
                            <input
                                id="dt_no_hp"
                                name="no_hp"
                                type="tel"
                                value="{{ old('no_hp') }}"
                                placeholder="08xxxxxx..."
                                required
                                class="h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35"
                            >
                        </div>

                        <div>
                            <label for="dt_alamat" class="mb-2 block text-sm text-gray-700">
                                Alamat (Opsional)
                            </label>
                            <input
                                id="dt_alamat"
                                name="alamat"
                                type="text"
                                value="{{ old('alamat') }}"
                                placeholder="Griya Shanta..."
                                class="h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35"
                            >
                        </div>

                        <div>
                            <label for="dt_nominal_komitmen" class="mb-2 block text-sm text-gray-700">
                                Komitmen Donasi Bulanan
                            </label>

                            <div class="mb-2 flex gap-1.5 overflow-x-auto pb-1">
                                @foreach ([50000, 100000, 250000, 500000] as $nominal)
                                    <button
                                        type="button"
                                        data-dt-preset="{{ $nominal }}"
                                        class="inline-flex h-10 shrink-0 items-center justify-center rounded-full border border-gray-400 px-3.5 text-xs font-medium text-gray-700 transition hover:border-[#2687BB]"
                                    >
                                        Rp {{ number_format($nominal, 0, ',', '.') }}
                                    </button>
                                @endforeach
                            </div>

                            <input
                                id="dt_nominal_komitmen"
                                name="nominal_komitmen"
                                type="text"
                                inputmode="numeric"
                                value="{{ old('nominal_komitmen') }}"
                                placeholder="Nominal Lain, Misal 1.000.000"
                                required
                                data-dt-nominal-input
                                class="h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-center text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35"
                            >
                        </div>

                        <div>
                            <label for="dt_catatan" class="mb-2 block text-sm text-gray-700">
                                Catatan (Opsional)
                            </label>
                            <input
                                id="dt_catatan"
                                name="catatan"
                                type="text"
                                value="{{ old('catatan') }}"
                                placeholder="Misal: transfer tiap tanggal 5..."
                                class="h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-xs outline-none transition-all duration-200 focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35"
                            >
                        </div>
                    </div>

                    <div class="mt-5">
                        <button
                            type="submit"
                            class="flex h-11 w-full items-center justify-center rounded-full bg-[#225979] text-sm font-semibold text-white shadow-sm transition hover:bg-[#2687BB] active:scale-[0.99]"
                        >
                            Daftar &amp; Konfirmasi WhatsApp
                        </button>
                    </div>
                </form>
            </section>

        </main>
    </div>

    @if (session('wa_url'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const waUrl = @json(session('wa_url'));
                if (waUrl) {
                    window.open(waUrl, '_blank', 'noopener,noreferrer');
                }
            });
        </script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('[data-donatur-tetap-form]');
            if (!form) return;

            const input = form.querySelector('[data-dt-nominal-input]');
            const presets = Array.from(form.querySelectorAll('[data-dt-preset]'));
            if (!input) return;

            const formatId = (digits) => digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            const syncPresets = (digits) => {
                presets.forEach((btn) => {
                    const active = digits !== '' && btn.dataset.dtPreset === digits;
                    btn.classList.toggle('border-[#225979]', active);
                    btn.classList.toggle('bg-[#225979]', active);
                    btn.classList.toggle('text-white', active);
                    btn.classList.toggle('font-semibold', active);
                    btn.classList.toggle('border-gray-400', !active);
                    btn.classList.toggle('text-gray-700', !active);
                });
            };

            const applyDigits = (digits) => {
                input.value = digits ? formatId(digits) : '';
                syncPresets(digits);
            };

            presets.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const val = btn.dataset.dtPreset || '';
                    const current = input.value.replace(/\D/g, '');
                    applyDigits(current === val ? '' : val);
                });
            });

            input.addEventListener('input', () => {
                applyDigits(input.value.replace(/\D/g, ''));
            });

            applyDigits(input.value.replace(/\D/g, ''));
        });
    </script>
@endsection