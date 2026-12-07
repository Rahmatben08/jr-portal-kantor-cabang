@php
    $websiteDisplay = null;
    if (filled($officialWebsiteUrl)) {
        $parsedHost = parse_url($officialWebsiteUrl, PHP_URL_HOST);
        $websiteDisplay = is_string($parsedHost) && $parsedHost !== ''
            ? $parsedHost
            : preg_replace('#^https?://#i', '', rtrim($officialWebsiteUrl, '/'));
    }

    $hasAnyChannelCard = filled($officialCallCenter) || filled($officialSmsWhatsapp) || filled($officialWebsiteUrl);
@endphp

<x-app-layout title="Kanal Resmi PT Jasa Raharja (Persero)">
    <div class="bg-white lg:bg-[#F8FAFC]">
        <div class="max-w-[1280px] mx-auto px-5 lg:px-12 pt-5 pb-6 lg:py-10 flex flex-col gap-3 lg:gap-5">
            {{-- Tajuk & Pengantar (Figma 73:2 Desktop & 154:225 Mobile) --}}
            <h1 class="font-bold text-[21px] leading-[28px] text-[#083B66] lg:text-[30px] lg:leading-[40px] lg:text-[#0B4F8A]">
                <span class="lg:hidden">Kanal resmi Jasa Raharja</span>
                <span class="hidden lg:inline">Kanal resmi PT Jasa Raharja (Persero)</span>
            </h1>

            <p class="lg:hidden text-[14px] leading-[20px] text-[#475569]">
                Gunakan kanal resmi PT Jasa Raharja (Persero) di bawah ini untuk informasi, pengaduan, atau layanan resmi.
            </p>
            <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569]">
                Temukan kanal resmi PT Jasa Raharja untuk informasi, pengaduan, dan layanan santunan.
            </p>

            {{-- Peringatan Penipuan & Calo (Figma 73:29 Desktop & 441:3029 Mobile) --}}
            <section
                role="note"
                class="bg-white border border-[#D97706] border-l-4 rounded-[8px] px-5 py-3.5 lg:bg-[#FFFBEB] lg:border-[#FEF3C7] lg:border-l lg:rounded-[10px] lg:px-5 lg:py-4 flex flex-col gap-1.5 lg:gap-1"
            >
                <h2 class="font-bold text-[15px] leading-[20px] text-[#0F172A] lg:text-[16px] lg:leading-[24px] lg:text-[#92400E]">
                    <span class="lg:hidden">Hati-hati penipuan santunan</span>
                    <span class="hidden lg:inline">Pengajuan santunan gratis. Hindari penipuan dan calo.</span>
                </h2>
                <p class="lg:hidden text-[14px] leading-[20px] text-[#475569]">
                    Pengurusan santunan 100% gratis, tanpa perantara. Jangan transfer uang ke rekening pribadi.
                </p>
                <p class="hidden lg:block text-[16px] leading-[24px] text-[#66513A]">
                    Anda tidak perlu membayar perantara. Jangan pernah mengirim uang ke rekening perorangan.
                </p>
            </section>

            {{-- Kartu Kanal Resmi — HANYA ditampilkan bila tersedia di tabel settings (Pengecualian b) --}}
            @if ($hasAnyChannelCard)
                <div class="flex flex-col lg:flex-row gap-3 lg:gap-5 items-stretch">
                    @if (filled($officialCallCenter))
                        <article class="flex-1 bg-white border border-[#E2E8F0] rounded-[12px] p-4 lg:p-6 flex flex-col gap-1.5 lg:gap-3">
                            {{-- Mobile 154:211 --}}
                            <h2 class="lg:hidden font-bold text-[14px] leading-[20px] text-[#083B66]">
                                Layanan telepon 24 jam &bull; Bebas pulsa
                            </h2>
                            <a
                                href="tel:{{ preg_replace('/[^0-9+]/', '', $officialCallCenter) }}"
                                class="lg:hidden font-bold text-[22px] leading-[28px] text-[#016DB7] hover:underline"
                            >
                                {{ $officialCallCenter }}
                            </a>
                            <p class="lg:hidden text-[14px] leading-[20px] text-[#475569]">
                                Butuh bantuan darurat atau informasi layanan resmi? Gunakan kanal resmi di bawah ini.
                            </p>

                            {{-- Desktop 73:34 --}}
                            <span class="hidden lg:inline-flex self-start bg-[#F1F5F9] px-2 py-1 rounded-[4px] font-bold text-[11px] leading-[16px] tracking-[0.5px] text-[#0B4F8A]">
                                BEBAS PULSA
                            </span>
                            <h2 class="hidden lg:block font-bold text-[20px] leading-[28px] text-[#0F172A]">
                                Contact Center 24 Jam
                            </h2>
                            <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569] flex-1">
                                Gunakan kanal resmi di bawah ini untuk bantuan darurat kecelakaan dan pengecekan informasi.
                            </p>
                            <a
                                href="tel:{{ preg_replace('/[^0-9+]/', '', $officialCallCenter) }}"
                                class="hidden lg:inline-block font-bold text-[20px] leading-[28px] text-[#0B4F8A] hover:underline"
                            >
                                {{ $officialCallCenter }}
                            </a>
                        </article>
                    @endif

                    @if (filled($officialSmsWhatsapp))
                        <article class="flex-1 bg-white border border-[#E2E8F0] rounded-[12px] p-4 lg:p-6 flex flex-col gap-1.5 lg:gap-3">
                            {{-- Mobile 154:215 --}}
                            <h2 class="lg:hidden font-bold text-[14px] leading-[20px] text-[#083B66]">
                                SMS &amp; WhatsApp resmi
                            </h2>
                            <p class="lg:hidden font-bold text-[22px] leading-[28px] text-[#166534]">
                                {{ $officialSmsWhatsapp }}
                            </p>
                            <p class="lg:hidden text-[14px] leading-[20px] text-[#475569]">
                                Kirim pesan untuk konsultasi dan mendapatkan informasi yang Anda butuhkan.
                            </p>

                            {{-- Desktop 73:40 --}}
                            <span class="hidden lg:inline-flex self-start bg-[#F1F5F9] px-2 py-1 rounded-[4px] font-bold text-[11px] leading-[16px] tracking-[0.5px] text-[#0B4F8A]">
                                WHATSAPP RESMI
                            </span>
                            <h2 class="hidden lg:block font-bold text-[20px] leading-[28px] text-[#0F172A]">
                                Layanan SMS / WhatsApp
                            </h2>
                            <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569] flex-1">
                                Gunakan kanal pesan resmi untuk bertanya mengenai layanan PT Jasa Raharja (Persero).
                            </p>
                            <p class="hidden lg:block font-bold text-[20px] leading-[28px] text-[#0B4F8A]">
                                {{ $officialSmsWhatsapp }}
                            </p>
                        </article>
                    @endif

                    @if (filled($officialWebsiteUrl))
                        <article class="flex-1 bg-white border border-[#E2E8F0] rounded-[12px] p-4 lg:p-6 flex flex-col gap-1.5 lg:gap-3">
                            {{-- Mobile 154:222 --}}
                            <h2 class="lg:hidden font-bold text-[14px] leading-[20px] text-[#083B66]">
                                Situs resmi Jasa Raharja
                            </h2>
                            <a
                                href="{{ $officialWebsiteUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="lg:hidden font-bold text-[14px] leading-[20px] text-[#016DB7] hover:underline break-all"
                            >
                                {{ $websiteDisplay }}
                            </a>

                            {{-- Desktop 73:46 --}}
                            <span class="hidden lg:inline-flex self-start bg-[#F1F5F9] px-2 py-1 rounded-[4px] font-bold text-[11px] leading-[16px] tracking-[0.5px] text-[#0B4F8A]">
                                PORTAL UTAMA
                            </span>
                            <h2 class="hidden lg:block font-bold text-[20px] leading-[28px] text-[#0F172A]">
                                Situs Web Resmi
                            </h2>
                            <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569] flex-1">
                                Temukan informasi lengkap PT Jasa Raharja (Persero) melalui situs resmi perusahaan.
                            </p>
                            <a
                                href="{{ $officialWebsiteUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="hidden lg:inline-block font-bold text-[20px] leading-[28px] text-[#0B4F8A] hover:underline break-all"
                            >
                                {{ $websiteDisplay }}
                            </a>
                        </article>
                    @endif
                </div>
            @endif

            {{-- Kartu Mobile Aplikasi JRku (Figma 154:219) --}}
            <article class="lg:hidden bg-white border border-[#E2E8F0] rounded-[12px] p-4 flex flex-col gap-1.5">
                <h2 class="font-bold text-[14px] leading-[20px] text-[#083B66]">
                    Aplikasi JRku
                </h2>
                <p class="text-[14px] leading-[20px] text-[#475569]">
                    Unduh di Google Play atau App Store.
                </p>
            </article>

            {{-- Kartu Desktop Layanan Digital (Figma 73:52) --}}
            <section class="hidden lg:flex bg-white border border-[#E2E8F0] rounded-[12px] p-6 flex-col gap-4">
                <h2 class="font-bold text-[20px] leading-[28px] text-[#0F172A]">
                    Layanan digital untuk kebutuhan Anda
                </h2>
                <div class="grid grid-cols-3 gap-8 text-[16px] leading-[24px]">
                    <div class="flex flex-col gap-2">
                        <h3 class="font-bold text-[#0B4F8A]">JRku / JR Connect</h3>
                        <p class="text-[#475569]">
                            Ajukan santunan dan bayar SWDKLLJ secara online melalui aplikasi.
                        </p>
                    </div>
                    <div class="flex flex-col gap-2">
                        <h3 class="font-bold text-[#0B4F8A]">JR Care</h3>
                        <p class="text-[#475569]">
                            Membantu rumah sakit mempercepat jaminan penanganan korban luka-luka.
                        </p>
                    </div>
                    <div class="flex flex-col gap-2">
                        <h3 class="font-bold text-[#0B4F8A]">Integrasi IRSMS Polri</h3>
                        <p class="text-[#475569]">
                            Menghubungkan laporan kepolisian untuk verifikasi keabsahan kecelakaan lalu lintas.
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
