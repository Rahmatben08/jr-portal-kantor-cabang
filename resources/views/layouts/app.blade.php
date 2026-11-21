<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' — Portal Profil Kantor & Konsultasi Santunan JR' : 'Portal Informasi Profil Kantor Cabang & Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)' }}</title>
    <meta name="description" content="{{ $description ?? 'Portal informasi resmi dan layanan konsultasi klaim santunan kecelakaan lalu lintas PT Jasa Raharja (Persero) berbasis kantor cabang.' }}">

    @if (! config('app.allow_indexing', false))
        <meta name="robots" content="noindex, nofollow">
    @endif

    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Vite Assets & Fonts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 text-slate-800 font-sans antialiased flex flex-col selection:bg-[#E0F2FE] selection:text-[#0B4F8A]">
    <!-- Tautan Aksesibilitas: Lompat Langsung ke Konten Utama (WCAG 2.2) -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:px-4 focus:py-2.5 focus:bg-white focus:text-[#0B4F8A] focus:font-semibold focus:rounded-lg focus:shadow-lg focus:ring-2 focus:ring-[#0B4F8A]">
        Lompat ke konten utama
    </a>

    <!-- Banner Prototipe Penelitian Wajib -->
    <x-prototype-banner />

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
