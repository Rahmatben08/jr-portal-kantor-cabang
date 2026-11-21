@props([
    'type' => 'info',
    'title' => null,
])

@php
$configs = [
    'info' => [
        'border' => 'border-l-4 border-l-[#0B4F8A]',
        'iconColor' => 'text-[#0B4F8A]',
        'titleColor' => 'text-[#0B4F8A]',
        'role' => 'region',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />',
    ],
    'warning' => [
        'border' => 'border-l-4 border-l-[#D97706]',
        'iconColor' => 'text-[#D97706]',
        'titleColor' => 'text-[#78350F]',
        'role' => 'alert',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />',
    ],
    'danger' => [
        'border' => 'border-l-4 border-l-[#DC2626]',
        'iconColor' => 'text-[#DC2626]',
        'titleColor' => 'text-[#991B1B]',
        'role' => 'alert',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 7.5h.008v.008H12v-.008z" />',
    ],
    'success' => [
        'border' => 'border-l-4 border-l-[#16A34A]',
        'iconColor' => 'text-[#16A34A]',
        'titleColor' => 'text-[#14532D]',
        'role' => 'status',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />',
    ],
];

$config = $configs[$type] ?? $configs['info'];
@endphp

<div role="{{ $config['role'] }}" {{ $attributes->merge(['class' => 'bg-white rounded-lg border border-slate-200 p-4 shadow-xs flex items-start gap-3.5 ' . $config['border']]) }}>
    <svg class="w-5 h-5 shrink-0 mt-0.5 {{ $config['iconColor'] }}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
        {!! $config['icon'] !!}
    </svg>
    <div class="space-y-1 grow text-sm text-slate-700 leading-relaxed">
        @if ($title)
            <h4 class="font-bold text-sm {{ $config['titleColor'] }} leading-snug">
                {{ $title }}
            </h4>
        @endif
        <div>
            {{ $slot }}
        </div>
    </div>
</div>
