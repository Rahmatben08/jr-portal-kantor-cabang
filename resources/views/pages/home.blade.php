@php
    $localHeroPhotoUrl = null;
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        $candidate = "images/merek/beranda-tim-pelayanan.{$ext}";
        if (is_file(public_path($candidate))) {
            $localHeroPhotoUrl = asset($candidate);
            break;
        }
    }
@endphp

<x-app-layout title="Beranda">
    <div class="bg-[#F8FAFC]">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-12 pt-5 pb-6 lg:py-10 flex flex-col gap-4 lg:gap-6">
            <!-- Pengantar Layanan (Figma 58:2 Desktop & 58:72 Mobile) -->
            <section aria-labelledby="beranda-heading" class="flex flex-col gap-3">
                <h1
                    id="beranda-heading"
                    class="font-bold text-[24px] leading-[32px] text-[#0F172A] lg:text-[36px] lg:leading-[44px] lg:text-[#0B4F8A]"
                >
                    <span class="lg:hidden">Langkah awal informasi pengajuan santunan</span>
                    <span class="hidden lg:inline">Panduan informasi kantor cabang &amp; santunan</span>
                </h1>

                <p class="lg:hidden text-[16px] font-normal leading-[25px] text-[#475569]">
                    Temukan kantor terdekat, siapkan dokumen, dan konsultasikan langkah awal Anda.
                </p>

                <div class="hidden lg:block text-[17px] font-normal leading-[26px] text-[#475569] max-w-[1100px]">
                    <p>Temukan kantor cabang Jasa Raharja terdekat, pahami langkah awal pengajuan santunan,</p>
                    <p>atau kirim pertanyaan konsultasi melalui portal penelitian ini.</p>
                </div>
            </section>

            <!-- Kartu Pencarian Kantor Cabang -->
            <section
                aria-label="Pencarian kantor cabang"
                class="bg-white border border-[#64748B] lg:border-[#E2E8F0] rounded-[12px] p-4 lg:p-6 flex flex-col gap-3.5 lg:gap-4"
            >
                <label
                    for="home-office-search"
                    class="lg:hidden text-[13px] font-semibold text-[#1E293B]"
                >
                    Cari kantor cabang atau kota
                </label>

                <label
                    for="home-office-search"
                    class="hidden lg:block text-[20px] font-bold leading-[26px] text-[#0F172A]"
                >
                    Temukan kantor cabang terdekat
                </label>

                <form action="{{ route('public.offices') }}" method="GET" class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3.5 lg:gap-3 w-full">
                    <input
                        id="home-office-search"
                        type="search"
                        name="keyword"
                        placeholder="Masukkan kota, kabupaten, atau alamat kantor"
                        class="flex-1 min-h-12 lg:h-[50px] px-3.5 py-3 rounded-[8px] bg-[#F8FAFC] border border-[#CBD5E1] lg:border-[#64748B] text-[14px] lg:text-[15px] text-[#0F172A] placeholder:text-[#64748B] lg:placeholder:text-[#475569] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20"
                    />
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center min-h-12 lg:h-[50px] lg:w-[148px] px-6 py-3 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[16px] lg:text-[15px] font-semibold lg:font-bold text-white transition-colors shrink-0 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                    >
                        Cari kantor
                    </button>
                </form>
            </section>

            <!-- Aksi Cepat Mobile (Figma 58:72) -->
            <div class="lg:hidden flex flex-col gap-4">
                <a
                    href="{{ route('public.offices') }}"
                    class="flex items-center min-h-14 p-4 rounded-[12px] bg-white border border-[#64748B] text-[16px] font-bold leading-[24px] text-[#0B4F8A] hover:bg-[#F8FAFC] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                >
                    Lihat kantor cabang
                </a>

                <a
                    href="{{ route('public.guide') }}"
                    class="flex items-center min-h-14 p-4 rounded-[12px] bg-white border border-[#CBD5E1] text-[16px] font-bold leading-[24px] text-[#0B4F8A] hover:bg-[#F8FAFC] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                >
                    Cek dokumen santunan
                </a>

                <a
                    href="{{ route('public.consultation.form') }}"
                    class="flex items-center min-h-14 p-4 rounded-[12px] bg-white border border-[#CBD5E1] text-[16px] font-bold leading-[24px] text-[#0B4F8A] hover:bg-[#F8FAFC] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                >
                    Konsultasikan langkah awal
                </a>

                <div class="bg-white border border-[#0B4F8A] border-l-4 rounded-[8px] px-5 py-3.5 flex flex-col gap-1.5">
                    <p class="text-[15px] font-bold text-[#0F172A]">
                        Panduan awal, bukan keputusan klaim
                    </p>
                    <p class="text-[14px] font-normal leading-[20px] text-[#475569]">
                        Informasi ini adalah panduan awal dan simulasi persyaratan. Penetapan hak dan persetujuan klaim sepenuhnya menjadi kewenangan pejabat penilai PT Jasa Raharja (Persero).
                    </p>
                </div>
            </div>

            <!-- Konten Desktop (Figma 58:2) -->
            <div class="hidden lg:flex flex-col gap-6">
                <!-- Callout Informasi Awal tentang Klaim -->
                <div class="bg-white border border-[#0B4F8A] border-l-4 rounded-[8px] px-5 py-3.5 flex flex-col gap-1.5">
                    <p class="text-[15px] font-bold text-[#0F172A]">
                        Sebagai panduan awal, bukan persetujuan klaim
                    </p>
                    <p class="text-[14px] font-normal text-[#475569]">
                        Informasi di sini membantu Anda memulai. Persetujuan klaim tetap mengikuti proses pemeriksaan resmi.
                    </p>
                </div>

                <!-- Pilihan Bantuan (2 Kartu Sejajar) -->
                <div class="grid grid-cols-2 gap-5">
                    <a
                        href="{{ route('public.guide') }}"
                        class="group bg-white border border-[#E2E8F0] hover:border-[#0B4F8A] rounded-[12px] px-6 py-[22px] min-h-[166px] flex flex-col justify-between gap-4 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                    >
                        <div class="flex flex-col gap-2">
                            <h2 class="text-[20px] font-bold leading-[26px] text-[#0B4F8A]">
                                Siapkan pengajuan santunan
                            </h2>
                            <p class="text-[16px] font-normal leading-[24px] text-[#475569]">
                                Pelajari alur pengajuan, dokumen rumah sakit dan kepolisian, serta batas waktunya.
                            </p>
                        </div>
                        <span class="text-[15px] font-bold text-[#016DB7] group-hover:underline">
                            Lihat panduan →
                        </span>
                    </a>

                    <a
                        href="{{ route('public.consultation.form') }}"
                        class="group bg-white border border-[#E2E8F0] hover:border-[#0B4F8A] rounded-[12px] px-6 py-[22px] min-h-[166px] flex flex-col justify-between gap-4 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                    >
                        <div class="flex flex-col gap-2">
                            <h2 class="text-[20px] font-bold leading-[26px] text-[#0B4F8A]">
                                Ada yang ingin ditanyakan?
                            </h2>
                            <p class="text-[16px] font-normal leading-[24px] text-[#475569]">
                                Sampaikan pertanyaan atau kendala klaim Anda kepada petugas kantor cabang.
                            </p>
                        </div>
                        <span class="text-[15px] font-bold text-[#016DB7] group-hover:underline">
                            Mulai konsultasi →
                        </span>
                    </a>
                </div>

                {{-- Kartu Pendampingan Empatik --}}
                <section class="bg-white border border-[#E2E8F0] rounded-[12px] pl-5 pr-6 py-5 min-h-[178px] flex items-center gap-7">
                    <div class="w-[236px] h-[138px] rounded-[8px] overflow-hidden shrink-0 bg-[#EFF6FF] border border-[#E2E8F0] flex items-center justify-center">
                        @if ($localHeroPhotoUrl)
                            <img
                                src="{{ $localHeroPhotoUrl }}"
                                alt="Dokumentasi tim pelayanan"
                                width="236"
                                height="138"
                                class="w-full h-full object-cover"
                            />
                        @else
                            <svg
                                viewBox="0 0 236 138"
                                width="236"
                                height="138"
                                fill="none"
                                aria-hidden="true"
                                class="w-full h-full"
                            >
                                <rect width="236" height="138" fill="#EFF6FF" />
                                <circle cx="48" cy="112" r="34" fill="#E0F2FE" />
                                <circle cx="196" cy="28" r="24" fill="#E0F2FE" />
                                <rect x="64" y="24" width="84" height="92" rx="8" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2" />
                                <rect x="78" y="42" width="44" height="6" rx="3" fill="#0B4F8A" />
                                <rect x="78" y="56" width="56" height="5" rx="2.5" fill="#CBD5E1" />
                                <rect x="78" y="68" width="52" height="5" rx="2.5" fill="#CBD5E1" />
                                <rect x="78" y="80" width="38" height="5" rx="2.5" fill="#CBD5E1" />
                                <circle cx="154" cy="92" r="22" fill="#F0FDF4" stroke="#16A34A" stroke-width="2.5" />
                                <path d="M145 92.5L151.2 98.5L163.5 85.5" stroke="#16A34A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        @endif
                    </div>

                    <div class="flex-1 flex flex-col gap-2.5 min-w-0">
                        <h2 class="text-[20px] font-bold leading-[26px] text-[#0B4F8A]">
                            Anda tidak perlu menghadapi proses ini sendiri
                        </h2>
                        <p class="text-[16px] font-normal leading-[24px] text-[#475569]">
                            Petugas kantor cabang melayani penjelasan alur serta kelengkapan berkas santunan secara terbuka.
                        </p>
                        <p class="text-[12px] font-medium leading-[18px] text-[#64748B]">
                            {{ $localHeroPhotoUrl ? 'Dokumentasi tim pelayanan' : 'Ilustrasi pendampingan layanan kantor cabang (prototipe penelitian)' }}
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
