@props([
    'label' => null,
    'name' => '',
    'rows' => 4,
    'error' => null,
    'hint' => null,
    'required' => false,
    'maxlength' => null,
])

@php
$id = $name ? 'textarea-' . $name : 'textarea-' . uniqid();
$errorId = $id . '-error';
$hintId = $id . '-hint';

$hasError = (bool) $error;

$borderClass = $hasError
    ? 'border-[#DC2626] text-slate-900 focus:border-[#DC2626] focus:ring-2 focus:ring-[#DC2626]/20'
    : 'border-slate-400 text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20';
@endphp

<div class="space-y-1.5 w-full" x-data="{ count: 0, max: {{ $maxlength ?? 'null' }} }">
    @if ($label)
        <div class="flex items-center justify-between">
            <label for="{{ $id }}" class="block text-sm font-semibold text-slate-900">
                {{ $label }}
                @if ($required)
                    <span class="text-[#DC2626]" aria-hidden="true">*</span>
                @endif
            </label>
            @if ($maxlength)
                <span class="text-xs text-slate-400 font-mono" aria-live="polite">
                    <span x-text="count"></span>/{{ $maxlength }}
                </span>
            @endif
        </div>
    @endif

    <div class="relative">
        <textarea
            id="{{ $id }}"
            name="{{ $name }}"
            rows="{{ $rows }}"
            @if ($maxlength) maxlength="{{ $maxlength }}" @endif
            @input="count = $event.target.value.length"
            x-init="count = $el.value.length"
            {{ $required ? 'required' : '' }}
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            @if ($hasError) aria-describedby="{{ $errorId }}" @elseif ($hint) aria-describedby="{{ $hintId }}" @endif
            {{ $attributes->merge(['class' => 'w-full px-3.5 py-2.5 bg-white border rounded-lg text-base transition-colors ' . $borderClass]) }}
        >{{ $slot }}</textarea>
    </div>

    @if ($hint && ! $hasError)
        <p id="{{ $hintId }}" class="text-xs text-slate-500 leading-normal">{{ $hint }}</p>
    @endif

    @if ($hasError)
        <p id="{{ $errorId }}" class="text-xs font-semibold text-[#DC2626] flex items-center gap-1">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 7.5h.008v.008H12v-.008z" />
            </svg>
            <span>{{ $error }}</span>
        </p>
    @endif
</div>
