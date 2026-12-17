<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' — ' . config('branding.portal_name') : config('branding.portal_name') }}</title>
    <meta name="description" content="{{ $description ?? config('branding.portal_name') . ' — ' . config('branding.subtitle') . '.' }}">

    @if (! config('app.allow_indexing', false))
        <meta name="robots" content="noindex, nofollow">
    @endif

    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Vite Assets & Fonts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 text-slate-800 font-sans antialiased flex flex-col selection:bg-[#E0F2FE] selection:text-[#0B4F8A]">
    <!-- Tautan Aksesibilitas: Lompat Langsung ke Konten Utama (WCAG 2.2) -->
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:inline-flex focus:items-center focus:min-h-11 focus:px-4 focus:py-2.5 focus:bg-white focus:text-[#0B4F8A] focus:font-semibold focus:rounded-lg focus:shadow-lg focus:outline-2 focus:outline-offset-2 focus:outline-[#0B4F8A]"
    >
        Lompat ke konten utama
    </a>

    <!-- Header Navigasi -->
    <x-header />

    <!-- Konten Halaman Utama -->
    <main id="main-content" class="grow focus:outline-hidden" tabindex="-1">
        {{ $slot }}
    </main>

    <!-- Footer Halaman -->
    <x-footer />
</body>
</html>
