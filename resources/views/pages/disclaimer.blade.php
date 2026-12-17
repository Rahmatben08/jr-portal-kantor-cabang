<x-app-layout title="Penafian Hukum & Akademik">
    <div class="bg-white lg:bg-[#F8FAFC]">
        <div class="max-w-[1280px] mx-auto px-4 lg:px-12 py-5 lg:py-9 flex flex-col gap-3 lg:gap-4">
            {{-- Tajuk & Pengantar (Figma 73:152 Desktop & 154:316 Mobile) --}}
            <h1 class="font-bold text-[20px] leading-[28px] text-[#1E293B] lg:text-[30px] lg:leading-[38px] lg:text-[#0B4F8A]">
                <span class="lg:hidden">Informasi hukum &amp; akademik</span>
                <span class="hidden lg:inline">Penafian hukum &amp; akademik</span>
            </h1>

            <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569]">
                Kenali tujuan prototipe ini, penggunaan data simulasi, dan kanal layanan resmi sebelum melanjutkan.
            </p>

            {{-- Versi Mobile (Figma 154:302–315) --}}
            <div class="lg:hidden flex flex-col gap-3">
                <section class="bg-[#FFFBEB] border border-[#DE9E4D] border-l-[3px] rounded-[8px] p-3.5 flex flex-col gap-2 text-[14px] leading-[20px]">
                    <h2 class="font-bold text-[#1E293B]">Prototipe akademik, bukan situs resmi</h2>
                    <p class="text-[#334155]">
                        Situs ini adalah prototipe penelitian, bukan situs resmi PT Jasa Raharja (Persero). Untuk pengajuan resmi, silakan gunakan kanal resmi perusahaan.
                    </p>
                </section>

                <section class="bg-white border border-[#E2E8F0] rounded-[8px] p-3.5 flex flex-col gap-2 text-[14px] leading-[20px]">
                    <h2 class="font-bold text-[#1E293B]">1. Tujuan penelitian</h2>
                    <p class="text-[#334155]">
                        Prototipe ini dikembangkan khusus untuk Tugas Akhir / Skripsi tahun 2026 pada Program Studi D-IV Manajemen Informatika, Politeknik Negeri Sriwijaya (Polsri), Palembang.
                    </p>
                </section>

                <section class="bg-white border border-[#E2E8F0] rounded-[8px] p-3.5 flex flex-col gap-2 text-[14px] leading-[20px]">
                    <h2 class="font-bold text-[#1E293B]">2. Data hanya untuk simulasi</h2>
                    <p class="text-[#334155]">
                        Data kantor cabang berlabel "(Data Fiktif)" bukan data resmi. Nomor telepon, alamat kantor cabang, jadwal layanan, dan tiket di sini adalah data tiruan yang digunakan hanya untuk uji coba sistem.
                    </p>
                </section>

                <section class="bg-white border border-[#E2E8F0] rounded-[8px] p-3.5 flex flex-col gap-2 text-[14px] leading-[20px]">
                    <h2 class="font-bold text-[#1E293B]">3. Penggunaan logo, nama, dan foto Kantor Pusat</h2>
                    <p class="text-[#334155]">
                        Logo, nama, dan foto Kantor Pusat digunakan atas izin untuk keperluan penelitian akademik (tugas akhir). Situs ini merupakan prototipe penelitian, bukan situs resmi PT Jasa Raharja (Persero).
                    </p>
                </section>

                <section class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-[8px] p-3.5 flex flex-col gap-1 text-[14px] leading-[20px]">
                    <h2 class="font-bold text-[#1E293B]">Tentang peneliti</h2>
                    <p class="font-semibold text-[#334155]">Ghali Rahmat Ben Bela</p>
                    <p class="text-[#334155]">D-IV Manajemen Informatika</p>
                    <p class="text-[#334155]">Politeknik Negeri Sriwijaya</p>
                </section>
            </div>

            {{-- Versi Desktop (Figma 73:179–193) --}}
            <div class="hidden lg:flex bg-white border border-[#E2E8F0] rounded-[12px] px-7 py-6 flex-col gap-5">
                <section class="flex flex-col gap-1.5">
                    <h2 class="font-bold text-[17px] leading-[24px] text-[#0F172A]">
                        1. Prototipe untuk penelitian akademik
                    </h2>
                    <p class="text-[16px] leading-[23px] text-[#475569]">
                        Situs ini dikembangkan untuk Tugas Akhir / Skripsi tahun 2026 pada Program Studi D-IV Manajemen Informatika, Jurusan Manajemen Informatika, Politeknik Negeri Sriwijaya (Polsri), Palembang.
                    </p>
                </section>

                <section class="flex flex-col gap-1.5">
                    <h2 class="font-bold text-[17px] leading-[24px] text-[#0F172A]">
                        2. Bukan situs atau kanal pengajuan resmi
                    </h2>
                    <p class="text-[16px] leading-[23px] text-[#475569]">
                        @if (filled($officialCallCenter))
                            Situs ini merupakan prototipe penelitian, bukan situs resmi PT Jasa Raharja (Persero). Untuk mengajukan santunan, silakan kunjungi kantor cabang resmi, gunakan aplikasi JRku / JR Care, atau hubungi kanal resmi {{ $officialCallCenter }}.
                        @else
                            Situs ini merupakan prototipe penelitian, bukan situs resmi PT Jasa Raharja (Persero). Untuk mengajukan santunan, silakan kunjungi kantor cabang resmi atau gunakan aplikasi JRku / JR Care.
                        @endif
                    </p>
                </section>

                <section class="flex flex-col gap-1.5">
                    <h2 class="font-bold text-[17px] leading-[24px] text-[#0F172A]">
                        3. Data simulasi, tidak mengikat secara hukum
                    </h2>
                    <p class="text-[16px] leading-[23px] text-[#475569]">
                        Data kantor cabang berlabel "(Data Fiktif)" bukan data resmi. Nomor telepon, alamat kantor, jadwal operasional, nomor tiket, dan nama petugas di portal ini digunakan sebagai data simulasi untuk penelitian akademik dan evaluasi sistem, bukan sebagai acuan layanan resmi.
                    </p>
                </section>

                <section class="flex flex-col gap-1.5">
                    <h2 class="font-bold text-[17px] leading-[24px] text-[#0F172A]">
                        4. Penggunaan logo, nama, dan foto Kantor Pusat
                    </h2>
                    <p class="text-[16px] leading-[23px] text-[#475569]">
                        Logo, nama, dan foto Kantor Pusat digunakan atas izin untuk keperluan penelitian akademik (tugas akhir). Situs ini adalah prototipe penelitian, bukan situs resmi PT Jasa Raharja (Persero), dan data kantor cabang berlabel "(Data Fiktif)" bukan data resmi perusahaan.
                    </p>
                </section>

                <section class="bg-[#EFF6FF] rounded-[8px] px-5 py-4 flex flex-col gap-1 leading-[21px]">
                    <h2 class="font-bold text-[14px] text-[#0B4F8A]">Pengembang &amp; peneliti</h2>
                    <p class="font-medium text-[15px] text-[#475569]">Ghali Rahmat Ben Bela</p>
                    <p class="text-[15px] text-[#475569]">Program Studi D-IV Manajemen Informatika, Jurusan Manajemen Informatika</p>
                    <p class="font-bold text-[15px] text-[#475569]">Politeknik Negeri Sriwijaya (Polsri), Palembang — 2026</p>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
