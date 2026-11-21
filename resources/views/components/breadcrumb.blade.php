@props([
    'items' => [],
])

<nav aria-label="Breadcrumb" class="py-3">
    <ol class="flex items-center flex-wrap gap-1.5 text-xs sm:text-sm text-slate-500">
        <li>
            <a href="{{ url('/') }}" class="hover:text-[#0B4F8A] transition-colors focus-visible:outline-2 focus-visible:outline-[#0B4F8A] rounded">
                Beranda
            </a>
        </li>

        @foreach ($items as $item)
            <li class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>

                @if (! empty($item['url']) && ! $loop->last)
                    <a href="{{ $item['url'] }}" class="hover:text-[#0B4F8A] transition-colors focus-visible:outline-2 focus-visible:outline-[#0B4F8A] rounded">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="font-semibold text-slate-800" aria-current="page">
                        {{ $item['label'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
