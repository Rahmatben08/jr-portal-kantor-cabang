<x-app-layout title="Beranda">
    <!-- Hero Section -->
    <section class="bg-gradient-to-b from-sky-50/70 to-slate-50 border-b border-slate-200/80 py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-100 text-[#0B4F8A] text-xs font-semibold">
                <span>Prototipe Penelitian Tugas Akhir 2026</span>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight max-w-4xl mx-auto leading-tight">
                Informasi Kantor Cabang & Panduan Santunan Jasa Raharja
            </h1>

            <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
                Temukan alamat kantor cabang resmi, periksa estimasi hak santunan kecelakaan lalu lintas, dan ajukan konsultasi persyaratan klaim secara mudah.
            </p>

            <!-- Form Pencarian Cepat Kantor -->
            <form action="{{ url('/kantor') }}" method="GET" class="max-w-2xl mx-auto pt-2">
                <div class="flex flex-col sm:flex-row items-center gap-2 p-1.5 bg-white rounded-2xl border border-slate-300 shadow-sm focus-within:border-[#0B4F8A] focus-within:ring-2 focus-within:ring-[#0B4F8A]/20">
                    <div class="relative w-full">
                        <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input
                            type="search"
                            name="keyword"
                            placeholder="Cari nama kantor cabang, kota, atau provinsi..."
                            class="w-full min-h-11 pl-11 pr-4 text-sm sm:text-base text-slate-900 placeholder:text-slate-400 border-none focus:outline-hidden"
                        />
                    </div>
                    <x-button type="submit" variant="primary" class="w-full sm:w-auto shrink-0">
                        Cari Kantor
                    </x-button>
                </div>
            </form>
        </div>
    </section>

    <!-- 3 Alur Layanan Utama -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="text-center space-y-2 mb-10">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Layanan Informasi Mandiri
            </h2>
            <p class="text-sm sm:text-base text-slate-600 max-w-xl mx-auto">
                Tiga fitur utama untuk mempermudah masyarakat memperoleh kepastian informasi dan konsultasi.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Kartu 1: Direktori Kantor -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 hover:border-sky-300 hover:shadow-md transition-all flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-sky-50 text-[#0B4F8A] flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Direktori Kantor Cabang</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Cari alamat lengkap, nomor telepon, wilayah kerja, dan jam operasional kantor cabang serta kantor pelayanan di seluruh Indonesia.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100">
                    <x-button variant="outline" href="{{ url('/kantor') }}" class="w-full">
                        Lihat Direktori Kantor →
                    </x-button>
                </div>
            </div>

            <!-- Kartu 2: Panduan Santunan -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 hover:border-sky-300 hover:shadow-md transition-all flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-sky-50 text-[#0B4F8A] flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Panduan Hak Santunan</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Simulasi interaktif perhitungan plafon santunan meninggal dunia, luka-luka, dan cacat tetap sesuai PMK 15 & 16 / 2017 beserta lembar centang dokumen.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100">
                    <x-button variant="outline" href="{{ url('/panduan-santunan') }}" class="w-full">
                        Buka Panduan Santunan →
                    </x-button>
                </div>
            </div>

            <!-- Kartu 3: Layanan Konsultasi -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 hover:border-sky-300 hover:shadow-md transition-all flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-sky-50 text-[#0B4F8A] flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Layanan Konsultasi Online</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Ajukan pertanyaan persyaratan klaim langsung ke kantor cabang tujuan. Diproteksi PIN 6 digit dan aman tanpa meminta NIK maupun rekening bank.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100">
                    <x-button variant="primary" href="{{ url('/konsultasi') }}" class="w-full">
                        Ajukan Konsultasi Sekarang →
                    </x-button>
                </div>
            </div>
        </div>
    </section>

    <!-- Kantor Cabang Unggulan -->
    <section class="bg-slate-100/70 py-12 sm:py-16 border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="space-y-1">
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                        Kantor Cabang Terdaftar
                    </h2>
                    <p class="text-sm text-slate-600">
                        Menampilkan sebagian kantor cabang contoh dan wilayah penelitian.
                    </p>
                </div>
                <x-button variant="outline" href="{{ url('/kantor') }}">
                    Lihat Semua Kantor ({{ $stats['offices_count'] }}) →
                </x-button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($featuredOffices as $office)
                    <x-office-card :office="$office" />
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
