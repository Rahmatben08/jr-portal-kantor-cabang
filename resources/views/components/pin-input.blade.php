@props([
    'name' => 'pin',
    'label' => 'PIN Rahasia 6 Digit',
    'error' => null,
    'required' => true,
])

@php
$id = 'input-' . $name;
$errorId = $id . '-error';
@endphp

<div class="space-y-1.5 w-full">
    <label for="{{ $id }}" class="block text-sm font-semibold text-slate-900">
        {{ $label }}
        @if ($required)
            <span class="text-[#DC2626]" aria-hidden="true">*</span>
        @endif
    </label>

    <div class="relative max-w-xs">
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="password"
            inputmode="numeric"
            pattern="[0-9]{6}"
            maxlength="6"
            autocomplete="one-time-code"
            placeholder="••••••"
            {{ $required ? 'required' : '' }}
            aria-invalid="{{ $error ? 'true' : 'false' }}"
            @if ($error) aria-describedby="{{ $errorId }}" @endif
            {{ $attributes->merge(['class' => 'w-full min-h-12 px-4 py-2.5 text-center font-mono text-2xl tracking-[0.5em] bg-white border border-slate-400 rounded-lg focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors']) }}
        />
    </div>
    <p class="text-xs text-slate-500">Masukkan 6 digit angka PIN yang Anda buat saat mengajukan konsultasi.</p>

    @if ($error)
        <p id="{{ $errorId }}" class="text-xs font-semibold text-[#DC2626] flex items-center gap-1">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 7.5h.008v.008H12v-.008z" />
            </svg>
            <span>{{ $error }}</span>
        </p>
    @endif
</div>
