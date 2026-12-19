@extends('layouts.frontend')

@section('content')
    <div class="min-h-screen bg-white pb-16">

        {{-- Banner Hero Slider --}}
        @if ($sliders->isNotEmpty())
            <section
                class="mx-4 mt-4"
                data-hero-slider
                data-hero-card
            >
                <div class="relative aspect-[16/9] w-full overflow-hidden rounded-2xl shadow-sm">
                    @foreach ($sliders as $index => $slider)
                        <div
                            class="absolute inset-0 transition-opacity duration-700 ease-in-out {{ $index === 0 ? 'opacity-100' : 'pointer-events-none opacity-0' }}"
                            data-hero-slide
                            aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                        >
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($slider->image_path) }}"
                                alt="Slider Masjid Al-Ghifari {{ $index + 1 }}"
                                class="h-full w-full object-cover"
                                @if ($index !== 0) loading="lazy" @else fetchpriority="high" @endif
                            >
                        </div>
                    @endforeach
                </div>

                @if ($sliders->count() > 1)
                    <div class="mt-2 flex items-center justify-center gap-1.5">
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

        <main class="mx-auto w-full max-w-[430px] px-[18px] pt-5">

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

            {{-- Card Formulir Infaq --}}
            <section
                id="form-infaq"
                data-infaq-form
                class="rounded-2xl bg-[#e5e5e5] p-[18px]"
            >
                <h1 class="text-sm font-bold text-[#225979]">
                    Support Program Masjid Abu Dzar Al-Ghifari
                </h1>

                <form
                    action="{{ route('infaq.sekarang.store') }}"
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
                            Pilih Nominal Donasi
                        </p>

                        <div class="flex gap-1.5 overflow-x-auto pb-2 text-sm [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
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
                            required
                            data-nominal-custom
                            class="mt-2 h-11 w-full rounded-full border border-gray-400 bg-transparent px-4 text-center text-xs outline-none transition-all duration-200 placeholder:text-xs placeholder:font-normal focus:border-[#2687BB] focus:bg-white focus:ring-2 focus:ring-[#2687BB]/35 focus:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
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

            {{-- Deskripsi Statis Program Masjid --}}
            <article class="mt-6 space-y-4 text-[13px] leading-relaxed text-gray-600">
                <p>
                    Infaq yang Anda titipkan melalui <strong class="font-semibold text-[#225979]">Masjid Abu Dzar Al-Ghifari</strong> menjadi bagian dari aliran amal jariyah untuk menghidupkan rumah Allah, menguatkan pendidikan Islam, serta melayani kebutuhan jamaah setiap hari.
                </p>

                <div class="space-y-3">
                    <div>
                        <h2 class="text-sm font-bold text-[#225979]">1. Kajian Rutin Harian</h2>
                        <p class="mt-1">
                            Insya Allah diselenggarakan setiap hari pada waktu <strong>ba'da Subuh</strong> dan <strong>ba'da Maghrib</strong> dengan bimbingan <strong>23 asatidz/ustadz</strong> yang membahas tafsir, hadits, fiqih, adab, dan tazkiyatun nafs secara berkesinambungan.
                        </p>
                    </div>

                    <div>
                        <h2 class="text-sm font-bold text-[#225979]">2. Buka Puasa Gratis (Senin–Kamis)</h2>
                        <p class="mt-1">
                            Program penyediaan hidangan berbuka puasa gratis yang rutin hadir setiap hari <strong>Senin dan Kamis</strong> bagi jamaah, musafir, serta mahasiswa perantau di sekitar masjid.
                        </p>
                    </div>

                    <div>
                        <h2 class="text-sm font-bold text-[#225979]">3. Kajian Spesial &amp; Tabligh Akbar</h2>
                        <p class="mt-1">
                            Agenda kajian tematik dan momentum besar keislaman dengan menghadirkan <strong>ustadz-ustadz nasional maupun narasumber tamu</strong> agar dakwah semakin luas dan menyentuh berbagai lapisan masyarakat.
                        </p>
                    </div>

                    <div>
                        <h2 class="text-sm font-bold text-[#225979]">4. Operasional Dakwah &amp; Pemeliharaan Masjid</h2>
                        <p class="mt-1">
                            Menopang keberlangsungan fasilitas ibadah sehari-hari, meliputi:
                        </p>
                        <ul class="mt-1.5 list-disc space-y-1 pl-5 text-gray-600">
                            <li>Pembayaran tagihan <strong>listrik</strong> (penerangan, sound system, pendingin ruangan).</li>
                            <li>Tagihan <strong>PDAM</strong> dan kebutuhan air wudhu serta kebersihan sanitasi.</li>
                            <li><strong>Operasional masjid</strong> (perlengkapan kajian, konsumsi pemateri, perawatan sarana, dan kebersihan harian).</li>
                        </ul>
                    </div>
                </div>

                <p class="rounded-2xl border border-[#2687BB]/20 bg-[#2687BB]/5 px-4 py-3 text-xs text-[#225979]">
                    Semoga setiap rupiah yang diinfaqkan diganti oleh Allah Ta'ala dengan keberkahan rezeki, kesehatan keluarga, dan pahala yang terus mengalir.
                </p>
            </article>

        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Slider Hero
            const sliderEl = document.querySelector('[data-hero-slider]');
            if (sliderEl) {
                const slides = Array.from(sliderEl.querySelectorAll('[data-hero-slide]'));
                const dots = Array.from(sliderEl.querySelectorAll('[data-hero-dot]'));
                let current = 0;

                const showSlide = (index) => {
                    if (!slides.length) return;
                    current = (index + slides.length) % slides.length;

                    slides.forEach((slide, i) => {
                        const active = i === current;
                        slide.classList.toggle('opacity-100', active);
                        slide.classList.toggle('opacity-0', !active);
                        slide.classList.toggle('pointer-events-none', !active);
                        slide.setAttribute('aria-hidden', active ? 'false' : 'true');
                    });

                    dots.forEach((dot, i) => {
                        const active = i === current;
                        dot.setAttribute('aria-current', active ? 'true' : 'false');
                        dot.classList.toggle('w-5', active);
                        dot.classList.toggle('bg-[#2687BB]', active);
                        dot.classList.toggle('w-1.5', !active);
                        dot.classList.toggle('bg-gray-300', !active);
                    });
                };

                dots.forEach((dot) => {
                    dot.addEventListener('click', () => showSlide(Number(dot.dataset.heroDot)));
                });

                if (slides.length > 1) {
                    setInterval(() => showSlide(current + 1), 4500);
                }
            }

            // Preset & Format Rupiah Infaq
            const formSection = document.querySelector('[data-infaq-form]');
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