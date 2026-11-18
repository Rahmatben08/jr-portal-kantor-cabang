<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 flex items-center justify-center p-6">
    <main class="max-w-xl w-full rounded-xl border border-slate-200 bg-white p-8 shadow-sm text-center">
        <p class="inline-block rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900">
            Prototipe penelitian
        </p>
        <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900">
            Portal Informasi Kantor Cabang dan Layanan Konsultasi Klaim Santunan
        </h1>
        <p class="mt-2 text-sm text-slate-600">
            Portal ini menyediakan informasi umum dan konsultasi, bukan kanal klaim resmi dan bukan pemberi keputusan klaim.
        </p>
    </main>
</body>
</html>
