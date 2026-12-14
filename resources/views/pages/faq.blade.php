@php
    $categoryDesktopLabels = [
        'umum' => 'Informasi Umum',
        'santunan' => 'Santunan & Jaminan',
        'prosedur' => 'Prosedur & JR Care',
        'persyaratan' => 'Syarat Dokumen',
        'batas_waktu' => 'Batas Waktu Pengajuan',
    ];

    $categoryMobileLabels = [
        'umum' => 'Umum',
        'santunan' => 'Santunan',
        'prosedur' => 'Prosedur',
        'persyaratan' => 'Syarat',
        'batas_waktu' => 'Waktu proses',
    ];
@endphp

<x-app-layout title="Tanya Jawab Layanan (FAQ)">
    <div class="bg-white lg:bg-[#F8FAFC]">
        <div class="max-w-[1280px] mx-auto px-5 lg:px-12 py-6 lg:pt-9 lg:pb-10 flex flex-col gap-3.5 lg:gap-6">
            {{-- Tajuk & Pengantar (Figma 72:108 Desktop & 154:83 Mobile) --}}
            <h1 class="font-bold text-[22px] leading-[28px] text-[#1E293B] lg:text-[28px] lg:leading-[36px] lg:text-[#0B4F8A]">
                <span class="lg:hidden">Pertanyaan seputar santunan</span>
                <span class="hidden lg:inline">Tanya Jawab yang Sering Diajukan (FAQ)</span>
            </h1>

            <p class="lg:hidden text-[14px] leading-[20px] text-[#475569]">
                Temukan jawaban untuk membantu Anda memahami proses pengajuan santunan.
            </p>
            <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569]">
                Jawaban resmi atas pertanyaan umum masyarakat seputar pengajuan, syarat dokumen, dan jaminan santunan.
            </p>

            {{-- Filter Kategori FAQ (Figma 72:135 Desktop & 154:60 Mobile) --}}
            <nav aria-label="Kategori FAQ" class="flex flex-wrap items-center gap-1.5 lg:gap-2.5">
                <a
                    href="{{ route('public.faq') }}"
                    class="inline-flex items-center justify-center rounded-full px-2.5 py-[7px] lg:px-4 lg:py-2 text-[12px] lg:text-[14px] leading-[18px] lg:leading-[20px] transition-colors {{ $activeCategory === '' ? 'bg-[#016DB7] lg:bg-[#0B4F8A] border border-transparent lg:border-[#CBD5E1] text-white font-medium lg:font-bold' : 'bg-white border border-[#64748B] lg:border-[#CBD5E1] text-[#0F172A] font-medium hover:border-[#0B4F8A]' }}"
                >
                    <span class="lg:hidden">Semua</span>
                    <span class="hidden lg:inline">Semua Kategori</span>
                </a>

                @foreach ($categories as $cat)
                    @php $isActive = $activeCategory === $cat; @endphp
                    <a
                        href="{{ route('public.faq', ['kategori' => $cat]) }}"
                        class="inline-flex items-center justify-center rounded-full px-2.5 py-[7px] lg:px-4 lg:py-2 text-[12px] lg:text-[14px] leading-[18px] lg:leading-[20px] transition-colors {{ $isActive ? 'bg-[#016DB7] lg:bg-[#0B4F8A] border border-transparent lg:border-[#CBD5E1] text-white font-medium lg:font-bold' : 'bg-white border border-[#64748B] lg:border-[#CBD5E1] text-[#0F172A] font-medium hover:border-[#0B4F8A]' }}"
                    >
                        <span class="lg:hidden">{{ $categoryMobileLabels[$cat] ?? ucfirst($cat) }}</span>
                        <span class="hidden lg:inline">{{ $categoryDesktopLabels[$cat] ?? ucfirst($cat) }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- Daftar Akordeon FAQ (Figma 72:146-164 Desktop & 154:69-76 Mobile) --}}
            @if ($faqItems->isNotEmpty())
                <div class="flex flex-col gap-3.5 lg:gap-4">
                    @foreach ($faqItems as $faq)
                        <details
                            @if ($loop->first) open @endif
                            class="group bg-white open:bg-[#F8FAFC] lg:open:bg-white border border-[#E2E8F0] lg:border-[#CBD5E1] open:border-[#CBD5E1] lg:open:border-[#016DB7] rounded-[12px] lg:rounded-[8px] transition-colors"
                        >
                            <summary class="list-none [&::-webkit-details-marker]:hidden cursor-pointer flex items-center justify-between gap-3 p-4 lg:px-6 lg:py-[18px] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-[12px] lg:rounded-[8px]">
                                <span class="font-bold text-[14px] leading-[20px] text-[#1E293B] lg:text-[16px] lg:leading-[24px] lg:text-[#0F172A] lg:group-open:text-[#0B4F8A]">
                                    <span class="hidden lg:inline">{{ $loop->iteration }}. </span>{{ $faq->question }}
                                </span>
                                <span aria-hidden="true" class="lg:hidden font-bold text-[20px] leading-[24px] text-[#016DB7] shrink-0">
                                    <span class="group-open:hidden">+</span>
                                    <span class="hidden group-open:inline">−</span>
                                </span>
                                <span aria-hidden="true" class="hidden lg:inline text-[14px] leading-none text-[#475569] shrink-0">
                                    <span class="group-open:hidden">▼</span>
                                    <span class="hidden group-open:inline">▲</span>
                                </span>
                            </summary>

                            <div class="px-4 pb-4 lg:px-6 lg:pb-[18px] flex flex-col gap-3">
                                <p class="text-[14px] lg:text-[16px] leading-[20px] lg:leading-[24px] text-[#475569]">
                                    {{ $faq->answer }}
                                </p>
                                @if ($hasUnverified ?? false)
                                    <span class="inline-flex items-center self-start bg-[#FEF3C7] border border-[#D97706] rounded-[6px] px-[10px] py-[2px] min-h-[24px] font-semibold text-[12px] leading-[18px] text-[#92400E] lg:whitespace-nowrap">
                                        Sedang diverifikasi terhadap sumber resmi (JDIH)
                                    </span>
                                @endif
                            </div>
                        </details>
                    @endforeach
                </div>
            @else
                <div class="bg-white border border-[#E2E8F0] rounded-[12px] p-6 text-center flex flex-col items-center gap-3">
                    <p class="text-[14px] text-[#475569]">
                        Belum ada pertanyaan yang cocok untuk filter saat ini.
                    </p>
                    <a
                        href="{{ route('public.faq') }}"
                        class="inline-flex items-center justify-center min-h-11 px-4 rounded-[8px] border border-[#0B4F8A] text-[14px] font-bold text-[#0B4F8A] hover:bg-[#EFF6FF]"
                    >
                        Tampilkan Semua Pertanyaan
                    </a>
                </div>
            @endif

            {{-- Bantuan Konsultasi Mobile (Figma 154:78 & 154:81) --}}
            <section class="lg:hidden bg-[#EFF6FF] rounded-[12px] p-4 flex flex-col gap-1.5">
                <h2 class="font-bold text-[14px] leading-[20px] text-[#1E293B]">
                    Masih ada yang ingin ditanyakan?
                </h2>
                <p class="text-[14px] leading-[20px] text-[#475569]">
                    Petugas cabang terdekat siap membantu Anda melalui Konsultasi Online.
                </p>
            </section>

            <a
                href="{{ route('public.consultation.form') }}"
                class="lg:hidden w-full h-12 rounded-[10px] bg-[#016DB7] hover:bg-[#0B4F8A] font-bold text-[14px] leading-[20px] text-white flex items-center justify-center transition-colors"
            >
                Tanya petugas
            </a>
        </div>
    </div>
</x-app-layout>
