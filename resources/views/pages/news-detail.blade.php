@php
    $publishedLabel = $post->published_at?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') ?? '—';
    $paragraphs = array_values(array_filter(
        preg_split("/\r?\n\r?\n/", trim((string) $post->body)) ?: [],
        static fn (string $p): bool => trim($p) !== ''
    ));
    $leadParagraphs = count($paragraphs) > 1 ? array_slice($paragraphs, 0, -1) : $paragraphs;
    $closingParagraph = count($paragraphs) > 1 ? end($paragraphs) : null;
@endphp

<x-app-layout :title="$post->title">
    <div class="bg-white lg:bg-[#F8FAFC]">
        <div class="max-w-[1280px] mx-auto px-6 lg:px-20 py-6 lg:pt-8 lg:pb-12 flex flex-col gap-5 lg:gap-6">
            {{-- Breadcrumb Desktop (Figma 72:298) --}}
            <nav aria-label="Breadcrumb" class="hidden lg:flex items-center gap-2 text-[14px] leading-[20px]">
                <a href="{{ route('public.home') }}" class="text-[#475569] hover:text-[#0B4F8A] hover:underline">
                    Beranda
                </a>
                <span class="text-[#64748B]" aria-hidden="true">›</span>
                <a href="{{ route('public.news') }}" class="text-[#475569] hover:text-[#0B4F8A] hover:underline">
                    Kabar &amp; Edukasi
                </a>
                <span class="text-[#64748B]" aria-hidden="true">›</span>
                <span class="font-bold text-[#0B4F8A]">
                    {{ $post->type->label() }} &bull; {{ \Illuminate\Support\Str::limit($post->title, 44) }}
                </span>
            </nav>

            {{-- Tautan Kembali Mobile (Figma 417:3106) --}}
            <a
                href="{{ route('public.news') }}"
                class="lg:hidden inline-flex items-center min-h-11 font-medium text-[13px] leading-[20px] text-[#016DB7] hover:underline self-start"
            >
                ← Kembali ke Kabar &amp; Edukasi
            </a>

            {{-- Konten Artikel (Figma 72:304 Desktop & 154:181 Mobile) --}}
            <article class="lg:bg-white lg:border lg:border-[#CBD5E1] lg:rounded-[12px] lg:px-12 lg:py-10 flex flex-col gap-5 lg:gap-6">
                <h1 class="font-bold text-[22px] leading-[28px] text-[#1E293B] lg:text-[32px] lg:leading-[42px] lg:text-[#0F172A]">
                    {{ $post->title }}
                </h1>

                <div class="lg:hidden font-medium text-[12px] leading-[18px] text-[#64748B]">
                    <p>{{ $publishedLabel }}</p>
                    <p>{{ $post->type->label() }} (Prototipe)</p>
                </div>

                <p class="hidden lg:block text-[14px] leading-[22px] text-[#475569]">
                    {{ $publishedLabel }} &bull; {{ $post->type->label() }} (Prototipe)
                </p>

                {{-- Area Ilustrasi Desktop (Figma 72:307) --}}
                <div class="hidden lg:flex h-[180px] rounded-[8px] bg-[#F1F5F9] items-center justify-center px-6 text-center">
                    <p class="font-bold text-[14px] leading-[22px] text-[#64748B]">
                        Ilustrasi contoh imbauan keselamatan berkendara (konten simulasi prototipe)
                    </p>
                </div>

                {{-- Paragraf Utama --}}
                @foreach ($leadParagraphs as $paragraph)
                    <p class="text-[14px] leading-[21px] text-[#1E293B] {{ $loop->first ? 'lg:text-[18px] lg:leading-[29px]' : 'lg:text-[17px] lg:leading-[28px]' }} lg:text-[#0F172A]">
                        {!! nl2br(e($paragraph)) !!}
                    </p>
                @endforeach

                {{-- Ringkasan / Catatan Prototipe (Figma 72:311 Desktop & 154:170 Mobile) --}}
                <aside class="bg-[#F1F5F9] border-l-[3px] border-[#016DB7] lg:border-l-0 rounded-[8px] p-4 lg:px-6 lg:py-5">
                    <p class="font-bold lg:font-medium text-[14px] leading-[21px] text-[#334155] lg:text-[17px] lg:leading-[28px] lg:text-[#475569]">
                        Catatan prototipe penelitian: Materi artikel ini disajikan sebagai contoh edukasi keselamatan lalu lintas. Informasi prosedur resmi tersedia melalui kanal resmi PT Jasa Raharja (Persero).
                    </p>
                </aside>

                {{-- Paragraf Penutup --}}
                @if ($closingParagraph !== null)
                    <p class="text-[14px] leading-[21px] text-[#1E293B] lg:text-[17px] lg:leading-[28px] lg:text-[#0F172A]">
                        {!! nl2br(e($closingParagraph)) !!}
                    </p>
                @endif

                {{-- Tombol Kembali Mobile (Figma 154:173) --}}
                <a
                    href="{{ route('public.news') }}"
                    class="lg:hidden w-full h-12 rounded-[8px] bg-white border border-[#016DB7] hover:bg-[#EFF6FF] font-bold text-[14px] leading-[20px] text-[#016DB7] flex items-center justify-center transition-colors"
                >
                    Kembali ke Daftar Berita
                </a>
            </article>
        </div>
    </div>
</x-app-layout>
