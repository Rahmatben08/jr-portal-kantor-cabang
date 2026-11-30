<header
    data-mobile-menu-root
    class="sticky top-0 z-40 bg-white border-b border-slate-200 print:hidden"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4 min-h-18 py-2.5">
            <!-- Identitas Portal & Slot Logo -->
            <a
                href="{{ route('public.home') }}"
                class="flex items-center gap-3 min-h-11 min-w-0 rounded-lg py-1 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
            >
                @if ($showOfficialLogo && $logoUrl)
                    <img
                        src="{{ $logoUrl }}"
                        alt="Logo objek penelitian"
                        width="40"
                        height="40"
                        class="w-10 h-10 object-contain shrink-0"
                    >
                @else
                    <span
                        data-branding-placeholder="header"
                        aria-hidden="true"
                        class="w-10 h-10 rounded-full bg-[#E0F2FE] border border-[#0B4F8A]/25 text-[#0B4F8A] inline-flex items-center justify-center shrink-0"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                    </span>
                @endif

                <span class="flex flex-col min-w-0">
                    <span class="font-bold text-sm sm:text-base text-[#0B4F8A] leading-tight">
                        {{ $portalName }}
                    </span>
                    <span class="text-xs text-slate-600 leading-snug">
                        {{ $subtitle }}
                    </span>
                </span>
            </a>

            <!-- Navigasi Desktop (>= 1024px) -->
            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-1 shrink-0">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['url'] }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="inline-flex items-center min-h-11 px-3 py-2 text-sm font-medium whitespace-nowrap rounded-lg transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] {{ $item['active'] ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-800 hover:text-[#0B4F8A] hover:bg-slate-50' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Tombol Menu Mobile & Tablet (< 1024px) -->
            <button
                type="button"
                data-mobile-menu-toggle
                class="lg:hidden inline-flex items-center justify-center min-h-11 min-w-11 p-2 rounded-lg text-slate-700 hover:text-[#0B4F8A] hover:bg-slate-100 transition-colors shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="Buka menu navigasi"
            >
                <svg
                    data-mobile-menu-icon="open"
                    class="w-6 h-6"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg
                    data-mobile-menu-icon="close"
                    class="w-6 h-6 hidden"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Panel Menu Mobile & Tablet -->
    <nav
        id="mobile-menu"
        data-mobile-menu
        aria-label="Navigasi Utama Mobile"
        hidden
        class="lg:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1 shadow-md"
    >
        @foreach ($navItems as $item)
            <a
                href="{{ $item['url'] }}"
                @if ($item['active']) aria-current="page" @endif
                class="flex items-center min-h-11 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] {{ $item['active'] ? 'text-[#0B4F8A] bg-sky-50 font-semibold' : 'text-slate-800 hover:text-[#0B4F8A] hover:bg-slate-50' }}"
            >
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
</header>
