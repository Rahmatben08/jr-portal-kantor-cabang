@props([
    'title' => null,
    'subtitle' => null,
    'as' => 'div',
])

<{{ $as }} {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-slate-200/90 shadow-xs p-6 transition-all']) }}>
    @if ($title || $subtitle)
        <header class="mb-4 space-y-1">
            @if ($title)
                <h3 class="text-lg font-bold text-slate-900 leading-snug">{{ $title }}</h3>
            @endif
            @if ($subtitle)
                <p class="text-sm text-slate-500 leading-relaxed">{{ $subtitle }}</p>
            @endif
        </header>
    @endif

    <div>
        {{ $slot }}
    </div>
</{{ $as }}>
