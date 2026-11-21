@props([
    'label' => null,
    'name' => '',
    'checked' => false,
    'error' => null,
])

@php
$id = $name ? 'checkbox-' . $name : 'checkbox-' . uniqid();
$errorId = $id . '-error';
@endphp

<div class="space-y-1">
    <label for="{{ $id }}" class="flex items-start gap-3 min-h-11 py-2 cursor-pointer select-none group">
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="checkbox"
            value="1"
            {{ $checked ? 'checked' : '' }}
            aria-invalid="{{ $error ? 'true' : 'false' }}"
            @if ($error) aria-describedby="{{ $errorId }}" @endif
            {{ $attributes->merge(['class' => 'w-5 h-5 mt-0.5 rounded border-slate-400 text-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors shrink-0']) }}
        />
        <div class="text-sm text-slate-700 leading-relaxed group-hover:text-slate-900">
            @if ($label)
                <span>{{ $label }}</span>
            @else
                {{ $slot }}
            @endif
        </div>
    </label>

    @if ($error)
        <p id="{{ $errorId }}" class="text-xs font-semibold text-[#DC2626] flex items-center gap-1 pl-8">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 7.5h.008v.008H12v-.008z" />
            </svg>
            <span>{{ $error }}</span>
        </p>
    @endif
</div>
