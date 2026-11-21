@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
    'disabled' => false,
])

@php
$baseClasses = 'inline-flex items-center justify-center gap-2 min-h-11 px-5 py-2.5 rounded-lg text-sm font-semibold transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer';

$variants = [
    'primary' => 'bg-[#0B4F8A] text-white hover:bg-[#083B66] shadow-xs active:bg-[#062c4d]',
    'secondary' => 'bg-slate-100 text-slate-800 hover:bg-slate-200 border border-slate-300 active:bg-slate-300',
    'outline' => 'bg-transparent text-[#0B4F8A] hover:bg-sky-50 border border-[#0B4F8A] active:bg-sky-100',
    'ghost' => 'bg-transparent text-slate-700 hover:bg-slate-100 hover:text-slate-900 active:bg-slate-200',
    'danger' => 'bg-[#DC2626] text-white hover:bg-[#B91C1C] shadow-xs active:bg-[#991b1b]',
];

$classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
