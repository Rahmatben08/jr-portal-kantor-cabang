@props([
    'title' => '',
    'open' => false,
])

@php
$id = 'accordion-' . uniqid();
@endphp

<div class="border border-slate-200 rounded-lg overflow-hidden bg-white shadow-xs" x-data="{ expanded: {{ $open ? 'true' : 'false' }} }">
    <h3>
        <button
            type="button"
            class="flex items-center justify-between w-full min-h-12 px-5 py-3.5 text-left text-sm sm:text-base font-semibold text-slate-900 hover:bg-slate-50 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
            @click="expanded = !expanded"
            :aria-expanded="expanded"
            aria-controls="{{ $id }}-content"
        >
            <span>{{ $title }}</span>
            <svg
                class="w-5 h-5 text-slate-500 shrink-0 transition-transform duration-200"
                :class="{ 'rotate-180': expanded }"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="2"
                stroke="currentColor"
                aria-hidden="true"
            >
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </button>
    </h3>

    <div
        id="{{ $id }}-content"
        x-show="expanded"
        x-cloak
        class="px-5 pb-4 pt-1 text-sm text-slate-600 leading-relaxed border-t border-slate-100"
    >
        {{ $slot }}
    </div>
</div>
