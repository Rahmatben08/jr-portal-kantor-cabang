<x-app-layout :title="$post->title">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        {{-- Breadcrumb --}}
        <x-breadcrumb :items="[
            ['label' => 'Berita & Himbauan', 'url' => route('public.news')],
            ['label' => Str::limit($post->title, 40)]
        ]" />

        <article class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-xs space-y-6">
            {{-- Meta info --}}
            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 pb-2">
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

            {{-- Title --}}
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                {{ $post->title }}
            </h1>

            {{-- Content --}}
            <div class="prose prose-slate max-w-none text-base text-slate-700 leading-relaxed space-y-4 pt-4 border-t border-slate-100">
                {!! nl2br(e($post->body)) !!}
            </div>

            {{-- Academic disclaimer for post --}}
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs text-slate-500 space-y-1">
                <p class="font-semibold text-slate-700">Catatan Prototipe Penelitian:</p>
                <p>Materi artikel, data lokasi, dan jadwal adalah simulasi untuk keperluan penelitian Tugas Akhir Politeknik Negeri Sriwijaya (Polsri) Tahun 2026. Untuk publikasi resmi perusahaan, silakan merujuk ke situs resmi jasaraharja.co.id.</p>
            </div>

            {{-- Back action --}}
            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('public.news') }}" class="inline-flex items-center text-sm font-semibold text-slate-700 hover:text-primary-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Daftar Berita
                </a>
            </div>
        </article>
    </div>
</x-app-layout>
