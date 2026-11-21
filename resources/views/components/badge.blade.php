@props([
    'type' => 'neutral',
    'dot' => true,
])

@php
$configs = [
    'info' => 'bg-sky-50 text-[#0B4F8A] border-sky-200',
    'warning' => 'bg-amber-50 text-amber-800 border-amber-200',
    'danger' => 'bg-rose-50 text-rose-800 border-rose-200',
    'success' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
    'neutral' => 'bg-slate-100 text-slate-700 border-slate-200',
];

$dotColors = [
    'info' => 'bg-[#0B4F8A]',
    'warning' => 'bg-amber-600',
    'danger' => 'bg-rose-600',
    'success' => 'bg-emerald-600',
    'neutral' => 'bg-slate-500',
];

$class = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border ' . ($configs[$type] ?? $configs['neutral']);
$dotClass = 'w-1.5 h-1.5 rounded-full shrink-0 ' . ($dotColors[$type] ?? $dotColors['neutral']);
@endphp

<span {{ $attributes->merge(['class' => $class]) }}>
    @if ($dot)
        <span class="{{ $dotClass }}" aria-hidden="true"></span>
    @endif
    <span>{{ $slot }}</span>
</span>
