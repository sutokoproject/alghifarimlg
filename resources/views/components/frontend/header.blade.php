<header
    id="main-header"
    class="pointer-events-none fixed inset-x-0 top-0 z-50 transition-transform duration-300 ease-in-out"
>
    <div class="pointer-events-auto mx-auto w-full max-w-[430px] border-b border-white/20 bg-[#225979]/75 shadow-sm backdrop-blur-xl">

        <div class="flex h-[56px] items-center justify-between px-5">

            <a href="{{ route('home') }}" class="flex items-center">
                <img
                    src="{{ asset('images/logo-alghifari-putih.svg') }}"
                    alt="Masjid Al-Ghifari"
                    class="h-11 w-auto object-contain"
                >
            </a>

            <button
                id="menu-toggle"
                type="button"
                class="flex h-11 w-11 flex-col items-center justify-center gap-[5px] rounded-xl transition hover:bg-white/10"
                aria-label="Buka menu"
                aria-expanded="false"
                aria-controls="mobile-menu"
            >
                <span class="menu-line h-[3px] w-8 rounded-full bg-white transition-all duration-300"></span>
                <span class="menu-line h-[3px] w-8 rounded-full bg-white transition-all duration-300"></span>
                <span class="menu-line h-[3px] w-8 rounded-full bg-white transition-all duration-300"></span>
            </button>

        </div>

        <div
            id="mobile-menu"
            class="invisible max-h-0 -translate-y-3 overflow-hidden border-t border-transparent bg-[#225979]/90 px-5 pt-2 pb-0 opacity-0 shadow-xl backdrop-blur-xl transition-all duration-300 ease-in-out"
        >
            <nav class="flex flex-col gap-1">

                <a
                    href="{{ route('infaq.sekarang') }}"
                    class="flex items-center justify-between rounded-full bg-[#f4f1e3] px-5 py-2.5 font-semibold text-[#225979] transition hover:bg-white"
                >
                    <span>Donasi</span>
                </a>

                <a
                    href="{{ route('kajian-rutin') }}"
                    class="rounded-xl px-5 py-2.5 font-medium text-white transition hover:bg-white/15"
                >
                    Jadwal Kajian
                </a>

                <a
                    href="{{ route('berita.index') }}"
                    class="rounded-xl px-5 py-2.5 font-medium text-white transition hover:bg-white/15"
                >
                    Berita
                </a>

                <a
                    href="{{ url('/admin/login') }}"
                    class="rounded-xl px-5 py-2.5 font-medium text-white transition hover:bg-white/15"
                >
                    Login
                </a>

            </nav>
        </div>

    </div>
</header>
