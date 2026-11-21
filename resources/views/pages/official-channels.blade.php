<x-app-layout title="Direktori Kanal Resmi">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <x-breadcrumb :items="[['label' => 'Kanal Resmi']]" />

        <div class="space-y-2">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Direktori Kanal Komunikasi Resmi PT Jasa Raharja
            </h1>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                Berikut adalah saluran komunikasi resmi operasional PT Jasa Raharja (Persero). Seluruh layanan dan pengurusan santunan Jasa Raharja bebas biaya (tidak dipungut biaya apapun).
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Call Center 24 Jam -->
            <x-card title="Pusat Panggilan (Call Center)">
                <div class="space-y-3 text-sm">
                    <p class="text-xs text-slate-500">Layanan suara resmi PT Jasa Raharja 24 jam sehari, 7 hari seminggu:</p>
                    <div class="text-2xl font-extrabold text-[#0B4F8A] font-mono">
                        1500020
                    </div>
                    <p class="text-xs text-slate-600">Dapat dihubungi dari telepon rumah maupun telepon seluler di seluruh wilayah Indonesia.</p>
                </div>
            </x-card>

            <!-- SMS & WhatsApp Center -->
            <x-card title="Pesan Singkat & WhatsApp Resmi">
                <div class="space-y-3 text-sm">
                    <p class="text-xs text-slate-500">Saluran informasi pesan teks resmi:</p>
                    <div class="text-xl font-bold text-slate-900 font-mono">
                        0812-10-500-020
                    </div>
                    <p class="text-xs text-slate-600">Layanan bantuan interaktif untuk pemantauan informasi santunan.</p>
                </div>
            </x-card>

            <!-- Situs Web Resmi -->
            <x-card title="Situs Web Resmi Korporat">
                <div class="space-y-3 text-sm">
                    <p class="text-xs text-slate-500">Portal utama PT Jasa Raharja (Persero):</p>
                    <a
                        href="https://www.jasaraharja.co.id"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-base font-bold text-[#0B4F8A] hover:underline inline-flex items-center gap-1.5"
                    >
                        <span>www.jasaraharja.co.id</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                        </svg>
                    </a>
                    <p class="text-xs text-slate-600">Memuat pengumuman perusahaan, laporan kinerja, dan publikasi resmi.</p>
                </div>
            </x-card>

            <!-- Media Sosial Resmi -->
            <x-card title="Media Sosial Terverifikasi">
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center justify-between">
                        <span class="text-slate-600">Instagram:</span>
                        <a href="https://instagram.com/pt_jasaraharja" target="_blank" rel="noopener noreferrer" class="font-bold text-[#0B4F8A] hover:underline">
                            @pt_jasaraharja
                        </a>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="text-slate-600">Twitter / X:</span>
                        <a href="https://twitter.com/pt_jasaraharja" target="_blank" rel="noopener noreferrer" class="font-bold text-[#0B4F8A] hover:underline">
                            @pt_jasaraharja
                        </a>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="text-slate-600">Facebook:</span>
                        <a href="https://facebook.com/ptjasaraharjapersero" target="_blank" rel="noopener noreferrer" class="font-bold text-[#0B4F8A] hover:underline">
                            PT Jasa Raharja
                        </a>
                    </li>
                </ul>
            </x-card>
        </div>

        <x-alert type="warning" title="Waspada Penipuan & Praktik Calo">
            Pengurusan klaim santunan PT Jasa Raharja <strong>TIDAK DIPUNGUT BIAYA APAPUN (GRATIS)</strong>. Hindari pihak-pihak yang menjanjikan pencairan dana dengan meminta imbalan atau uang muka. Hubungi kantor cabang terdekat atau Call Center 1500020 jika menemui indikasi kecurangan.
        </x-alert>
    </div>
</x-app-layout>
