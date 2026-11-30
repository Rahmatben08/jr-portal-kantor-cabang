<footer class="bg-white text-slate-700 border-t border-slate-200 mt-16 print:hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-5">
        <!-- Bagian 1: Slot Logo & Tentang Portal Ini -->
        <div class="flex items-start gap-3.5">
            @if ($showOfficialLogo && $logoUrl)
                <img
                    src="{{ $logoUrl }}"
                    alt="Logo objek penelitian"
                    width="40"
                    height="40"
                    class="w-10 h-10 object-contain shrink-0 mt-0.5"
                >
            @else
                <span
                    data-branding-placeholder="footer"
                    aria-hidden="true"
                    class="w-10 h-10 rounded-full bg-[#E0F2FE] border border-[#0B4F8A]/25 text-[#0B4F8A] inline-flex items-center justify-center shrink-0 mt-0.5"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                    </svg>
                </span>
            @endif

            <div class="space-y-1.5 min-w-0">
                <h2 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">
                    Tentang portal ini
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-4xl">
                    Portal ini merupakan prototipe penelitian (karya akademik) untuk penyediaan informasi kantor cabang dan konsultasi awal, bukan situs maupun kanal klaim resmi. Untuk pengajuan klaim dan konfirmasi layanan operasional, silakan mengakses langsung saluran resmi PT Jasa Raharja (Persero).
                </p>
            </div>
        </div>

        <!-- Bagian 2: Kanal Resmi PT Jasa Raharja (Persero) — Sumber, Tanggal, Alamat, & Kontak dari Settings -->
        <div class="space-y-2">
            <h2 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">
                Kanal resmi PT Jasa Raharja (Persero)
            </h2>

            @if ($sourceUrl || $formattedFetchedAt)
                <p class="text-xs text-slate-600 leading-relaxed">
                    @if ($sourceUrl)
                        <span>Sumber data rujukan:</span>
                        <a
                            href="{{ $sourceUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-medium text-[#0B4F8A] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-xs"
                        >
                            {{ $sourceHost }}
                        </a>
                    @endif
                    @if ($sourceUrl && $formattedFetchedAt)
                        <span aria-hidden="true"> · </span>
                    @endif
                    @if ($formattedFetchedAt)
                        <span>Diambil {{ $formattedFetchedAt }} (WIB)</span>
                    @endif
                </p>
            @endif

            @if ($headOfficeAddress || $websiteUrl || $callCenter || $smsWhatsapp)
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs sm:text-sm text-slate-700">
                    @if ($headOfficeAddress)
                        <span>Kantor Pusat: {{ $headOfficeAddress }}</span>
                    @endif

                    @if ($websiteUrl)
                        <a
                            href="{{ $websiteUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 font-semibold text-[#0B4F8A] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-xs"
                        >
                            <span>Situs Resmi: {{ $websiteHost }}</span>
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                        </a>
                    @endif

                    @if ($callCenter)
                        <span class="font-semibold text-[#0B4F8A]">Contact Center: {{ $callCenter }}</span>
                    @endif

                    @if ($smsWhatsapp)
                        <span class="font-semibold text-[#0B4F8A]">SMS/WA: {{ $smsWhatsapp }}</span>
                    @endif
                </div>
            @endif
        </div>

        <!-- Bagian 3: Tautan Informasi & Klausul Logo Kondisional -->
        <div class="border-t border-slate-100 pt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <nav aria-label="Navigasi Footer" class="flex flex-wrap items-center gap-x-5 gap-y-1">
                @foreach ($footerLinks as $link)
                    <a
                        href="{{ $link['url'] }}"
                        class="inline-flex items-center min-h-11 text-xs sm:text-sm text-slate-700 hover:text-[#0B4F8A] hover:underline transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-xs"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            @if ($showOfficialLogo)
                <p class="text-xs font-medium text-slate-600 shrink-0">
                    {{ $officialLogoClause }}
                </p>
            @endif
        </div>
    </div>
</footer>
