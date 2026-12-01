<header
    data-mobile-menu-root
    class="sticky top-0 z-40 bg-white border-b border-[#E2E8F0] print:hidden"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4 min-h-[60px] lg:min-h-[72px] py-2">
            <!-- Identitas Portal & Slot Logo (Figma 58:2 / 58:72 + Pengecualian a) -->
            <a
                href="{{ route('public.home') }}"
                class="flex items-center gap-2.5 sm:gap-3 min-h-11 min-w-0 rounded-lg py-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
            >
                @if ($showOfficialLogo && $logoUrl)
                    <img
                        src="{{ $logoUrl }}"
                        alt="Logo objek penelitian"
                        width="44"
                        height="44"
                        class="w-[38px] h-[38px] sm:w-11 sm:h-11 object-contain shrink-0"
                    >
                @else
                    <span
                        data-branding-placeholder="header"
                        aria-hidden="true"
                        class="w-[38px] h-[38px] sm:w-11 sm:h-11 rounded-full bg-[#E0F2FE] border border-[#0B4F8A]/25 text-[#0B4F8A] inline-flex items-center justify-center shrink-0"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                    </span>
                @endif

                <span class="flex flex-col gap-0.5 min-w-0">
                    <span class="font-bold text-[14px] sm:text-[16px] text-[#0B4F8A] leading-tight">
                        {{ $portalName }}
                    </span>
                    <span class="text-[11px] sm:text-[13px] text-[#475569] leading-snug">
                        {{ $subtitle }}
                    </span>
                </span>
            </a>

            <!-- Navigasi Desktop (>= 1024px) -->
            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-2 shrink-0">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['url'] }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="inline-flex items-center min-h-11 px-3 py-2 text-[15px] font-medium whitespace-nowrap rounded-[8px] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] {{ $item['active'] ? 'text-[#0B4F8A] bg-[#E0F2FE] font-semibold' : 'text-[#0F172A] hover:text-[#0B4F8A] hover:bg-[#F8FAFC]' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Tombol Menu Mobile & Tablet (< 1024px, 44x44px target sesuai Figma) -->
            <button
                type="button"
                data-mobile-menu-toggle
                class="lg:hidden inline-flex items-center justify-center min-h-11 min-w-11 p-2 rounded-[8px] border border-[#E2E8F0] bg-white text-[#1E293B] hover:text-[#0B4F8A] hover:bg-[#F8FAFC] transition-colors shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="Buka menu navigasi"
            >
                <svg
                    data-mobile-menu-icon="open"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2.25"
                    stroke="currentColor"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg
                    data-mobile-menu-icon="close"
                    class="w-5 h-5 hidden"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2.25"
                    stroke="currentColor"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Panel Menu Mobile & Tablet — Mengikuti Figma 00b-Menu-Drawer (231:2478) -->
    <nav
        id="mobile-menu"
        data-mobile-menu
        aria-label="Navigasi Utama Mobile"
        hidden
        class="lg:hidden border-t border-[#E2E8F0] bg-white px-5 pt-5 pb-6 space-y-4 shadow-lg"
    >
        <div class="flex items-center justify-between h-12">
            <span class="text-[20px] font-bold leading-[28px] text-[#0F172A]">Menu</span>
            <button
                type="button"
                data-mobile-menu-close
                aria-label="Tutup menu navigasi"
                class="inline-flex items-center justify-center min-h-11 min-w-11 rounded-[8px] bg-[#F1F5F9] text-[#0F172A] hover:bg-[#E2E8F0] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.25" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="h-px bg-[#E2E8F0]" aria-hidden="true"></div>

        <div class="flex flex-col gap-1">
            <a
                href="{{ route('public.home') }}"
                @if ($isHomeActive) aria-current="page" @endif
                class="flex items-center justify-between min-h-12 px-3 rounded-[8px] text-[15px] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] {{ $isHomeActive ? 'bg-[#E0F2FE] text-[#0B4F8A] font-bold' : 'text-[#0F172A] font-medium hover:bg-[#F8FAFC] hover:text-[#0B4F8A]' }}"
            >
                <span>Beranda</span>
                <svg class="w-4 h-4 shrink-0 {{ $isHomeActive ? 'text-[#0B4F8A]' : 'text-[#64748B]' }}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>

            @foreach ($navItems as $item)
                <a
                    href="{{ $item['url'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="flex items-center justify-between min-h-12 px-3 rounded-[8px] text-[15px] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] {{ $item['active'] ? 'bg-[#E0F2FE] text-[#0B4F8A] font-bold' : 'text-[#0F172A] font-medium hover:bg-[#F8FAFC] hover:text-[#0B4F8A]' }}"
                >
                    <span>{{ $item['label'] }}</span>
                    <svg class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-[#0B4F8A]' : 'text-[#64748B]' }}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            @endforeach
        </div>

        <div class="h-px bg-[#E2E8F0]" aria-hidden="true"></div>

        <div class="flex flex-col gap-2">
            @if ($callCenter)
                <p class="text-[13px] font-bold text-[#0B4F8A]">
                    Butuh bantuan? Hubungi {{ $callCenter }}
                </p>
            @endif
            <p class="text-[12px] leading-[17px] text-[#475569]">
                Prototipe penelitian akademis, bukan situs resmi PT Jasa Raharja. Seluruh data diberi penanda.
            </p>
        </div>
    </nav>
</header>
