<header class="sticky top-0 z-40 bg-white border-b border-slate-200 shadow-xs" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-18">
            <!-- Identitas Brand / Logo -->
            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}" class="flex items-center gap-3 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-md py-1">
                    <div class="w-10 h-10 rounded-full bg-[#0B4F8A] text-white flex items-center justify-center font-bold text-sm tracking-tighter shrink-0 shadow-xs">
                        JR
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-sm sm:text-base text-slate-900 leading-tight">Portal Informasi Profil Kantor & Konsultasi</span>
                        <span class="text-xs text-slate-500 leading-tight">Objek Penelitian: PT Jasa Raharja (Persero)</span>
                    </div>
                </a>
            </div>

            <!-- Navigasi Desktop -->
            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-1 xl:gap-2">
                <a href="{{ url('/') }}" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->is('/') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:text-[#0B4F8A] hover:bg-slate-50' }}">
                    Beranda
                </a>
                <a href="{{ url('/kantor') }}" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->is('kantor*') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:text-[#0B4F8A] hover:bg-slate-50' }}">
                    Kantor Cabang
                </a>
                <a href="{{ url('/panduan-santunan') }}" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->is('panduan-santunan*') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:text-[#0B4F8A] hover:bg-slate-50' }}">
                    Panduan Santunan
                </a>
                <a href="{{ url('/konsultasi') }}" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->is('konsultasi') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:text-[#0B4F8A] hover:bg-slate-50' }}">
                    Layanan Konsultasi
                </a>
                <a href="{{ url('/konsultasi/lacak') }}" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->is('konsultasi/lacak*') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:text-[#0B4F8A] hover:bg-slate-50' }}">
                    Lacak Tiket
                </a>
                <a href="{{ url('/dasar-hukum') }}" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->is('dasar-hukum*') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:text-[#0B4F8A] hover:bg-slate-50' }}">
                    Dasar Hukum
                </a>
                <a href="{{ url('/faq') }}" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->is('faq*') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:text-[#0B4F8A] hover:bg-slate-50' }}">
                    FAQ
                </a>
                <a href="{{ url('/berita') }}" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->is('berita*') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:text-[#0B4F8A] hover:bg-slate-50' }}">
                    Berita
                </a>
            </nav>

            <!-- Tombol Masuk Admin & Hamburger Mobile -->
            <div class="flex items-center gap-2">
                <a href="{{ url('/admin') }}" class="hidden sm:inline-flex items-center justify-center min-h-11 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-[#0B4F8A] bg-sky-50 hover:bg-sky-100 rounded-lg transition-colors border border-sky-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]">
                    Panel Petugas
                </a>

                <!-- Tombol Menu Mobile -->
                <button
                    type="button"
                    class="lg:hidden inline-flex items-center justify-center min-h-11 min-w-11 p-2 rounded-lg text-slate-700 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen"
                    aria-controls="mobile-menu"
                    aria-label="Buka menu navigasi"
                >
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Panel Menu Mobile -->
    <div
        id="mobile-menu"
        x-show="mobileMenuOpen"
        x-cloak
        class="lg:hidden border-t border-slate-200 bg-white px-4 pt-2 pb-4 space-y-1 shadow-lg"
    >
        <a href="{{ url('/') }}" class="block px-3 py-2.5 rounded-lg text-base font-medium {{ request()->is('/') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
            Beranda
        </a>
        <a href="{{ url('/kantor') }}" class="block px-3 py-2.5 rounded-lg text-base font-medium {{ request()->is('kantor*') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
            Kantor Cabang
        </a>
        <a href="{{ url('/panduan-santunan') }}" class="block px-3 py-2.5 rounded-lg text-base font-medium {{ request()->is('panduan-santunan*') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
            Panduan Santunan
        </a>
        <a href="{{ url('/konsultasi') }}" class="block px-3 py-2.5 rounded-lg text-base font-medium {{ request()->is('konsultasi') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
            Layanan Konsultasi
        </a>
        <a href="{{ url('/konsultasi/lacak') }}" class="block px-3 py-2.5 rounded-lg text-base font-medium {{ request()->is('konsultasi/lacak*') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
            Lacak Tiket
        </a>
        <a href="{{ url('/dasar-hukum') }}" class="block px-3 py-2.5 rounded-lg text-base font-medium {{ request()->is('dasar-hukum*') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
            Dasar Hukum
        </a>
        <a href="{{ url('/faq') }}" class="block px-3 py-2.5 rounded-lg text-base font-medium {{ request()->is('faq*') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
            FAQ
        </a>
        <a href="{{ url('/berita') }}" class="block px-3 py-2.5 rounded-lg text-base font-medium {{ request()->is('berita*') ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
            Berita
        </a>
        <div class="pt-2 border-t border-slate-100">
            <a href="{{ url('/admin') }}" class="block w-full text-center px-4 py-2.5 rounded-lg text-base font-semibold text-[#0B4F8A] bg-sky-50 border border-sky-200">
                Masuk Panel Petugas
            </a>
        </div>
    </div>
</header>
