<x-app-layout title="Kabar & Edukasi Keselamatan">
    <div class="bg-white lg:bg-[#F8FAFC]">
        <div class="max-w-[1280px] mx-auto px-4 lg:px-12 py-5 lg:py-10 flex flex-col gap-3 lg:gap-4">
            {{-- Tajuk & Pengantar (Figma 72:192 Desktop & 154:133 Mobile) --}}
            <h1 class="font-bold text-[20px] leading-[26px] text-[#1E293B] lg:text-[30px] lg:leading-[38px] lg:text-[#0B4F8A]">
                <span class="lg:hidden">Kabar &amp; edukasi keselamatan</span>
                <span class="hidden lg:inline">Kabar &amp; Edukasi Keselamatan</span>
            </h1>

            <p class="lg:hidden text-[14px] leading-[20px] text-[#475569]">
                Kabar terbaru tentang santunan dan langkah kecil untuk perjalanan yang lebih aman.
            </p>
            <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569]">
                Kabar terbaru dari kantor cabang, tips berkendara aman, dan informasi layanan untuk Anda.
            </p>

            @if ($posts->isNotEmpty())
                @php
                    $featured = $posts->first();
                    $otherPosts = $posts->slice(1);
                    $featuredCity = $featured?->office?->city
                        ? trim((string) preg_replace('/^(Kota|Kabupaten)\s+/i', '', $featured->office->city))
                        : 'Palembang';
                @endphp

                {{-- Tampilan Desktop: Berita Utama + Grid 3 Kolom (Figma 72:219 & 72:230) --}}
                <div class="hidden lg:flex flex-col gap-4">
                    @if ($featured)
                        <a
                            href="{{ route('public.news.detail', $featured->slug) }}"
                            class="group bg-white border border-[#E2E8F0] hover:border-[#0B4F8A] rounded-[12px] p-6 flex items-center gap-7 min-h-[240px] transition-colors"
                        >
                            <div class="bg-[#F1F5F9] rounded-[8px] w-[240px] h-[190px] px-6 flex flex-col justify-center shrink-0">
                                <p class="font-bold text-[25px] leading-[34px] text-[#0B4F8A]">
                                    Kabar dari<br>{{ $featuredCity }}
                                </p>
                            </div>

                            <div class="flex-1 min-w-0 flex flex-col gap-2.5">
                                <div class="flex items-center gap-3">
                                    <span class="bg-[#F0FDF4] text-[#166534] font-bold text-[12px] leading-[16px] px-2 py-1 rounded-[4px] shrink-0">
                                        Berita utama
                                    </span>
                                    <span class="text-[13px] leading-[20px] text-[#475569]">
                                        {{ $featured->published_at?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') ?? '—' }} &bull; {{ $featured->type->label() }}
                                    </span>
                                </div>

                                <h2 class="font-bold text-[22px] leading-[28px] text-[#0F172A] group-hover:text-[#0B4F8A] transition-colors">
                                    {{ $featured->title }}
                                </h2>

                                <p class="text-[16px] leading-[24px] text-[#475569] line-clamp-3">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($featured->body), 220) }}
                                </p>

                                <span class="font-bold text-[14px] leading-[20px] text-[#0B4F8A] group-hover:underline">
                                    Baca selengkapnya →
                                </span>
                            </div>
                        </a>
                    @endif

                    @if ($otherPosts->isNotEmpty())
                        <div class="grid grid-cols-3 gap-5">
                            @foreach ($otherPosts as $post)
                                <a
                                    href="{{ route('public.news.detail', $post->slug) }}"
                                    class="group bg-white border border-[#E2E8F0] hover:border-[#0B4F8A] rounded-[10px] p-6 flex flex-col gap-3 min-h-[268px] transition-colors"
                                >
                                    <span class="bg-[#F1F5F9] text-[#0B4F8A] font-bold text-[12px] leading-[16px] px-2 py-1 rounded-[4px] self-start">
                                        {{ $post->type->label() }}
                                    </span>

                                    <h2 class="font-bold text-[18px] leading-[26px] text-[#0F172A] group-hover:text-[#0B4F8A] line-clamp-2 transition-colors">
                                        {{ $post->title }}
                                    </h2>

                                    <p class="text-[16px] leading-[24px] text-[#475569] line-clamp-4 flex-1">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($post->body), 160) }}
                                    </p>

                                    <time
                                        datetime="{{ $post->published_at?->timezone('Asia/Jakarta')->toDateString() }}"
                                        class="text-[13px] leading-[20px] text-[#475569]"
                                    >
                                        {{ $post->published_at?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y') ?? '—' }}
                                    </time>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @if ($posts->hasPages())
                        <div class="pt-2">
                            {{ $posts->links() }}
                        </div>
                    @endif
                </div>

                {{-- Tampilan Mobile: Daftar Kartu Vertikal (Figma 154:116-132) --}}
                <div class="lg:hidden flex flex-col gap-3">
                    @foreach ($posts as $post)
                        <a
                            href="{{ route('public.news.detail', $post->slug) }}"
                            class="bg-white border border-[#E2E8F0] rounded-[12px] p-4 flex flex-col gap-2"
                        >
                            <p class="font-medium text-[12px] leading-[16px] text-[#475569]">
                                {{ $post->published_at?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') ?? '—' }} &bull; {{ $post->type->label() }}
                            </p>

                            <h2 class="font-bold text-[16px] leading-[22px] text-[#1E293B]">
                                {{ $post->title }}
                            </h2>

                            <p class="text-[14px] leading-[20px] text-[#334155] line-clamp-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($post->body), 160) }}
                            </p>

                            <span class="font-bold text-[14px] leading-[20px] text-[#016DB7]">
                                Baca cerita lengkap →
                            </span>
                        </a>
                    @endforeach

                    @if ($posts->hasMorePages())
                        <a
                            href="{{ $posts->nextPageUrl() }}"
                            class="w-full h-12 rounded-[10px] bg-white border-[1.5px] border-[#016DB7] hover:bg-[#EFF6FF] font-bold text-[14px] leading-[20px] text-[#016DB7] flex items-center justify-center transition-colors"
                        >
                            Muat kabar lainnya
                        </a>
                    @endif
                </div>
            @else
                <div class="bg-white border border-[#E2E8F0] rounded-[12px] p-10 text-center flex flex-col items-center gap-2">
                    <p class="font-bold text-[16px] text-[#0F172A]">Belum ada artikel publikasi</p>
                    <p class="text-[14px] text-[#475569]">Kabar dan edukasi keselamatan akan ditampilkan di halaman ini.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
