<x-app-layout title="Berita & Himbauan Keselamatan">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        {{-- Breadcrumb --}}
        <x-breadcrumb :items="[['label' => 'Berita & Himbauan Keselamatan']]" />

        {{-- Header Halaman --}}
        <div class="space-y-2">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Berita & Himbauan Keselamatan
            </h1>
            <p class="text-base text-slate-600 max-w-3xl">
                Publikasi siaran pers, artikel edukasi lalu lintas, dan pengumuman operasional bagi masyarakat (contoh).
            </p>
        </div>

        {{-- Daftar Artikel Berita / Himbauan --}}
        <div class="max-w-4xl space-y-6">
            @forelse ($posts as $post)
                <article class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-xs hover:border-slate-300 transition-colors space-y-4">
                    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                        @if ($post->type->value === 'announcement')
                            <x-badge variant="warning">
                                {{ $post->type->label() }}
                            </x-badge>
                        @else
                            <x-badge variant="info">
                                {{ $post->type->label() }}
                            </x-badge>
                        @endif
                        <time datetime="{{ $post->published_at?->timezone('Asia/Jakarta')->toDateString() }}">
                            {{ $post->published_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y') ?? '18 November 2026' }} (contoh)
                        </time>
                        @if ($post->office)
                            <span>&bull;</span>
                            <span>{{ $post->office->name }}</span>
                        @endif
                    </div>

                    <div class="space-y-2">
                        <h2 class="text-xl font-bold text-slate-900 leading-snug">
                            <a href="{{ route('public.news.detail', $post->slug) }}" class="hover:text-primary-700 transition-colors">
                                {{ $post->title }}
                            </a>
                        </h2>
                        <p class="text-sm text-slate-600 leading-relaxed line-clamp-3">
                            {{ Str::limit(strip_tags($post->body), 220) }}
                        </p>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('public.news.detail', $post->slug) }}" class="inline-flex items-center text-sm font-semibold text-primary-700 hover:text-primary-800">
                            Baca Selengkapnya
                            <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center space-y-3">
                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-slate-900">Belum ada artikel publikasi</p>
                    <p class="text-xs text-slate-500">Artikel dan himbauan keselamatan akan ditampilkan di halaman ini.</p>
                </div>
            @endforelse

            {{-- Pagination --}}
            @if ($posts->hasPages())
                <div class="pt-4">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
