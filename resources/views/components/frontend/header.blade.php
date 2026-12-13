<header
    id="main-header"
    class="pointer-events-none fixed inset-x-0 top-0 z-50 transition-transform duration-300 ease-in-out"
>
    <div class="pointer-events-auto mx-auto w-full max-w-[430px] border-b border-white/20 bg-[#225979]/75 shadow-sm backdrop-blur-xl">

        <div class="flex h-[64px] items-center justify-between px-5">

            <a href="{{ route('home') }}" class="flex items-center">
                <img
                    src="{{ asset('images/logo-alghifari.png') }}"
                    alt="Masjid Al-Ghifari"
                    class="h-10 w-auto object-contain"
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
            class="hidden border-t border-white/20 bg-[#225979]/90 px-5 pb-5 pt-4 shadow-xl backdrop-blur-2xl"
        >
            <nav class="flex flex-col gap-2">

                <a
                    href="#donasi"
                    class="flex items-center justify-between rounded-full bg-[#f4f1e3] px-5 py-3 font-semibold text-[#225979] transition hover:bg-white"
                >
                    <span>Donasi</span>
                    <span class="text-lg">↗</span>
                </a>

                <a href="#jadwal-kajian" class="rounded-xl px-5 py-3 font-medium text-white transition hover:bg-white/15">
                    Jadwal Kajian
                </a>

                <a href="#berita" class="rounded-xl px-5 py-3 font-medium text-white transition hover:bg-white/15">
                    Berita
                </a>

                <a href="{{ url('/admin/login') }}" class="rounded-xl px-5 py-3 font-medium text-white transition hover:bg-white/15">
                    Login
                </a>

            </nav>
        </div>

    </div>
</header>
