<x-app-layout title="Kebijakan Privasi & Pelindungan Data Pribadi (UU PDP)">
    <div class="bg-white lg:bg-[#F8FAFC]">
        <div class="max-w-[1280px] mx-auto px-4 lg:px-12 pt-5 pb-6 lg:py-10 flex flex-col gap-4">
            {{-- Tajuk & Pengantar (Figma 73:88 Desktop & 154:270 Mobile) --}}
            <h1 class="font-bold text-[20px] leading-[26px] text-[#1E293B] lg:text-[28px] lg:leading-[36px] lg:text-[#0B4F8A]">
                <span class="lg:hidden">Privasi &amp; perlindungan data</span>
                <span class="hidden lg:inline">Kebijakan Privasi &amp; Pelindungan Data Pribadi (UU PDP)</span>
            </h1>

            <p class="lg:hidden text-[14px] leading-[20px] text-[#64748B]">
                Portal prototipe ini dirancang dengan prinsip perlindungan data pribadi (UU No. 27 Tahun 2022). Ini prototipe penelitian; kebijakan final memerlukan tinjauan hukum.
            </p>
            <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569]">
                Privasi Anda penting bagi kami. Portal prototipe ini dirancang dengan prinsip perlindungan data pribadi (UU No. 27 Tahun 2022). Ini prototipe penelitian; kebijakan final memerlukan tinjauan hukum.
            </p>

            {{-- Versi Mobile (Figma 154:258–269) --}}
            <div class="lg:hidden flex flex-col gap-4">
                <section class="bg-[#EFF6FF] border border-[#CBD5E1] border-l-[3px] rounded-[10px] p-4 flex flex-col gap-2 text-[14px] leading-[20px]">
                    <h2 class="font-bold text-[#1E293B]">Cukup bagikan data yang diperlukan</h2>
                    <p class="text-[#334155]">
                        Demi keamanan Anda, jangan masukkan NIK, nomor KK, nomor rekening, atau riwayat medis pribadi ke formulir konsultasi ini.
                    </p>
                </section>

                <section class="bg-white border border-[#E2E8F0] rounded-[10px] p-4 flex flex-col gap-2 text-[14px] leading-[20px]">
                    <h2 class="font-bold text-[#1E293B]">1. Untuk apa data Anda digunakan?</h2>
                    <p class="text-[#334155]">
                        Nama dan nomor telepon Anda hanya digunakan untuk mengirim notifikasi jawaban resmi dari petugas cabang terkait.
                    </p>
                </section>

                <section class="bg-white border border-[#E2E8F0] rounded-[10px] p-4 flex flex-col gap-2 text-[14px] leading-[20px]">
                    <h2 class="font-bold text-[#1E293B]">2. Disimpan maksimal {{ $anonymizeAfterMonths ?? 12 }} bulan</h2>
                    <p class="text-[#334155]">
                        Riwayat konsultasi disimpan maksimal {{ $anonymizeAfterMonths ?? 12 }} bulan setelah tiket ditutup untuk audit layanan. Setelah itu, data pribadi dianonimkan secara permanen.
                    </p>
                </section>

                <section class="bg-white border border-[#E2E8F0] rounded-[10px] p-4 flex flex-col gap-2 text-[14px] leading-[20px]">
                    <h2 class="font-bold text-[#1E293B]">3. Anda tetap punya kendali</h2>
                    <p class="text-[#334155]">
                        Anda dapat meminta penghapusan riwayat konsultasi melalui kanal yang tertera di portal. Ini prototipe penelitian; kebijakan final memerlukan tinjauan hukum.
                    </p>
                </section>
            </div>

            {{-- Versi Desktop (Figma 73:115–127) --}}
            <div class="hidden lg:flex bg-white border border-[#CBD5E1] rounded-[8px] px-8 py-7 flex-col gap-6 leading-[24px]">
                <section class="flex flex-col gap-2">
                    <h2 class="font-bold text-[18px] text-[#0F172A]">1. Cukup bagikan data yang diperlukan</h2>
                    <p class="text-[16px] text-[#475569]">
                        Kami membatasi pengumpulan data pada portal ini hanya pada informasi yang diperlukan untuk layanan informasi dan konsultasi daring. Untuk konsultasi awal, jangan cantumkan NIK KTP, nomor Kartu Keluarga (KK), nomor rekening bank, atau riwayat medis pribadi.
                    </p>
                </section>

                <section class="flex flex-col gap-2">
                    <h2 class="font-bold text-[18px] text-[#0F172A]">2. Kontak Anda hanya untuk keperluan layanan</h2>
                    <p class="text-[16px] text-[#475569]">
                        Nomor telepon dan alamat email Anda hanya digunakan untuk mengirim kode tiket pelacakan, PIN verifikasi keamanan, serta notifikasi tanggapan resmi dari petugas kantor cabang terkait.
                    </p>
                </section>

                <section class="flex flex-col gap-2">
                    <h2 class="font-bold text-[18px] text-[#0F172A]">3. Data Anda disimpan dengan aman &amp; berbatas waktu ({{ $anonymizeAfterMonths ?? 12 }} bulan)</h2>
                    <p class="text-[16px] text-[#475569]">
                        Seluruh data komunikasi disimpan dalam basis data terenkripsi. Akses ke panel pengelolaan dibatasi sesuai peran, dan akun admin wajib menggunakan autentikasi dua faktor. Setiap akses dan perubahan data dicatat dalam jejak akses untuk keperluan keamanan. Data pribadi pada riwayat konsultasi disimpan maksimal {{ $anonymizeAfterMonths ?? 12 }} bulan setelah tiket ditutup, lalu dianonimkan secara permanen.
                    </p>
                </section>

                <section class="flex flex-col gap-2">
                    <h2 class="font-bold text-[18px] text-[#0F172A]">4. Anda memiliki kendali atas data pribadi</h2>
                    <p class="text-[16px] text-[#475569]">
                        Anda dapat meminta penghapusan riwayat konsultasi melalui kanal yang tertera di portal. Ini prototipe penelitian; kebijakan final memerlukan tinjauan hukum.
                    </p>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
