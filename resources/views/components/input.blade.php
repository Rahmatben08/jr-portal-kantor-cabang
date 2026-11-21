@props([
    'label' => null,
    'name' => '',
    'type' => 'text',
    'error' => null,
    'hint' => null,
    'required' => false,
])

@php
$id = $name ? 'input-' . $name : 'input-' . uniqid();
$errorId = $id . '-error';
$hintId = $id . '-hint';

$hasError = (bool) $error;

$borderClass = $hasError
    ? 'border-[#DC2626] text-slate-900 focus:border-[#DC2626] focus:ring-2 focus:ring-[#DC2626]/20'
    : 'border-slate-400 text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20';
@endphp

<div class="space-y-1.5 w-full">
    @if ($label)
        <label for="{{ $id }}" class="block text-sm font-semibold text-slate-900">
            {{ $label }}
            @if ($required)
                <span class="text-[#DC2626]" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            {{ $required ? 'required' : '' }}
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            @if ($hasError) aria-describedby="{{ $errorId }}" @elseif ($hint) aria-describedby="{{ $hintId }}" @endif
            {{ $attributes->merge(['class' => 'w-full min-h-11 px-3.5 py-2.5 bg-white border rounded-lg text-base transition-colors ' . $borderClass]) }}
        />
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
