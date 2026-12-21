@php
        $namaHari = [
            'senin' => 'Senin',
            'selasa' => 'Selasa',
            'rabu' => 'Rabu',
            'kamis' => 'Kamis',
            'jumat' => 'Jumat',
            'sabtu' => 'Sabtu',
            'ahad' => 'Ahad',
        ];

        $namaPekan = [
            'pekan_1' => 'Pekan 1',
            'pekan_2' => 'Pekan 2',
            'pekan_3' => 'Pekan 3',
            'pekan_4' => 'Pekan 4',
            'pekan_5' => 'Pekan 5',
            'full' => 'Setiap Pekan',
        ];

        $hariIniKey = match (now()->dayOfWeekIso) {
            1 => 'senin',
            2 => 'selasa',
            3 => 'rabu',
            4 => 'kamis',
            5 => 'jumat',
            6 => 'sabtu',
            default => 'ahad',
        };
        $hariIniLabel = $namaHari[$hariIniKey] ?? 'Hari Ini';

        $pesanKajian = implode("\n", [
            '',
            'Bismillah',
            'Assalamu’alaikum Warahmatullahi Wabarakatuh, Admin.',
            "Izin bertanya, untuk jadwal kajian hari ini {$hariIniLabel} apakah ada update atau tetap sesuai jadwal?",
            '',
            'Jazakumullahu khairan',
        ]);

        $waAdminKajian = \App\Models\PengaturanAdmin::nomorWa();
        $waKajianUrl = 'https://wa.me/' . $waAdminKajian . '?text=' . rawurlencode($pesanKajian);
@endphp

<div class="min-h-screen bg-white pb-24">

    {{-- PENCARIAN DAN FILTER --}}
    <section class="relative mx-[18px] mt-5">
        <div class="flex items-center gap-2">
            <div
                id="search-kajian-box"
                class="flex h-11 flex-1 items-center rounded-full border-1 border-gray-400 bg-gray-100 px-4 transition-all duration-200 focus-within:border-[#2687BB] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#2687BB]/35 focus-within:shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]"
            >
                <input
                    id="search-kajian"
                    type="search"
                    placeholder="Cari Kajian atau Ustadz..."
                    class="w-full bg-transparent text-xs text-gray-700 outline-none placeholder:text-gray-400"
                >
            </div>

            <button
                id="filter-toggle"
                type="button"
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-gray-400 bg-gray-100 text-gray-500 transition hover:bg-gray-200"
                aria-label="Filter jadwal"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16l-6.5 7.5V19l-3 1v-7.5L4 5Z"/>
                </svg>
            </button>
        </div>

        <div id="filter-panel" class="absolute right-0 top-12 z-30 hidden w-full rounded-2xl border border-gray-200 bg-white p-4 shadow-xl">
            <div class="mb-3">
                <label class="mb-1 block text-xs font-semibold text-gray-600">Hari</label>
                <select id="filter-hari" class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:border-[#225979]">
                    <option value="">Semua Hari</option>
                    @foreach ($namaHari as $key => $hari)
                        <option value="{{ $key }}">{{ $hari }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-gray-600">Kategori</label>
                <select id="filter-kategori" class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:border-[#225979]">
                    <option value="">Semua Kategori</option>
                    <option value="subuh">Ba'da Subuh</option>
                    <option value="maghrib">Ba'da Maghrib</option>
                </select>
            </div>

            <div class="mt-3 flex gap-2">
                <button
                    id="apply-filter"
                    type="button"
                    class="flex-1 rounded-xl bg-[#225979] py-2 text-xs font-semibold text-white transition hover:bg-[#19445d]"
                >
                    Terapkan Filter
                </button>
                <button
                    id="reset-filter"
                    type="button"
                    class="flex-1 rounded-xl border border-gray-300 bg-gray-100 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-200"
                >
                    Reset Filter
                </button>
            </div>
        </div>
    </section>

    {{-- DAFTAR JADWAL KAJIAN --}}
    <section id="daftar-kajian" class="mx-[18px] mt-4 space-y-5">
        @forelse ($jadwalKajians as $hari => $jadwals)
            <div
                class="kajian-day rounded-2xl bg-[#e5e5e5] px-[18px] py-5"
                data-hari="{{ $hari }}"
            >
                <h2 class="mb-4 text-[17px] font-bold uppercase text-[#225979]">
                    HARI {{ $namaHari[$hari] ?? ucfirst($hari) }}
                </h2>

                <div class="space-y-3">
                    @foreach ($jadwals as $jadwal)
                        @php
                            $pekan = collect($jadwal->pekan ?? [])
                                ->map(fn ($item) => $namaPekan[$item] ?? $item)
                                ->implode(' & ');

                            $kategoriLabel = $jadwal->kategori === 'subuh'
                                ? 'Kajian Subuh'
                                : 'Kajian Maghrib';
                        @endphp

                        <article
                            class="kajian-item"
                            data-kategori="{{ $jadwal->kategori }}"
                            data-search="{{ strtolower($jadwal->nama_kajian . ' ' . $jadwal->nama_ustadz . ' ' . $jadwal->hari) }}"
                        >
                            <span class="inline-flex rounded-full bg-[#225979] px-3 py-[3px] text-[9px] font-medium text-white">
                                {{ $kategoriLabel }} · {{ $pekan }}
                            </span>

                            <h3 class="mt-1 text-[17px] font-bold leading-tight text-[#444444]">
                                {{ $jadwal->nama_kajian }}
                            </h3>

                            <p class="mt-0.5 text-[12px] font-medium text-gray-600">
                                {{ $jadwal->nama_ustadz }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="rounded-2xl bg-gray-100 px-5 py-10 text-center">
                <p class="text-sm font-semibold text-gray-600">Belum ada jadwal kajian.</p>
                <p class="mt-1 text-xs text-gray-500">Jadwal kajian akan ditampilkan di sini.</p>
            </div>
        @endforelse

        <div id="empty-search" class="hidden rounded-2xl bg-gray-100 px-5 py-10 text-center">
            <p class="text-sm font-semibold text-gray-600">Kajian tidak ditemukan.</p>
            <p class="mt-1 text-xs text-gray-500">Coba kata kunci atau filter lainnya.</p>
        </div>
    </section>

    {{-- BOTTOM ACTION --}}
    <div class="fixed inset-x-0 bottom-0 z-40 border-t border-gray-200 bg-white/95 px-[18px] py-3 backdrop-blur-md">
        <div class="mx-auto flex w-full max-w-[394px] gap-2">
            <a
                href="{{ $waKajianUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="flex h-11 min-w-0 flex-1 items-center justify-center gap-1.5 rounded-full border-1 border-gray-400 px-3 text-[11px] font-semibold text-gray-500 transition hover:bg-gray-100 sm:gap-2 sm:px-4 sm:text-[13px]"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-[#25D366] sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M20.52 3.48A11.82 11.82 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.96L0 24l6.32-1.66a11.85 11.85 0 0 0 5.74 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.49-8.42ZM12.07 21.8h-.01a9.86 9.86 0 0 1-5.03-1.38l-.36-.21-3.75.98 1-3.65-.24-.37a9.87 9.87 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.9 7c0 5.45-4.44 9.89-9.9 9.89Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.05 1.02-1.05 2.5s1.07 2.9 1.22 3.1c.15.2 2.11 3.22 5.11 4.52.71.31 1.27.49 1.7.63.72.23 1.37.2 1.89.12.58-.09 1.76-.72 2.01-1.41.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
                </svg>
                <span class="truncate">Tanya Jadwal Kajian</span>
            </a>

            <a
                href="#donasi"
                class="flex h-11 min-w-0 flex-1 items-center justify-center gap-1.5 rounded-full bg-[#225979] px-3 text-[11px] font-semibold text-[#F5F4D6] shadow-sm transition hover:bg-[#2687BB] sm:gap-2 sm:px-4 sm:text-[13px]"
            >
                <img
                    src="{{ asset('images/donasi.svg') }}"
                    alt="Donasi"
                    class="h-4 w-4 shrink-0 object-contain sm:h-5 sm:w-5"
                >
                <span class="truncate">Donasi Sekarang</span>
            </a>
        </div>
    </div>