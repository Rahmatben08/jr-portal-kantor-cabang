<x-app-layout title="Tanya Jawab Layanan (FAQ)">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <x-breadcrumb :items="[['label' => 'Tanya Jawab (FAQ)']]" />

        <div class="space-y-2 text-center max-w-2xl mx-auto">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Pertanyaan yang Sering Diajukan (FAQ)
            </h1>
            <p class="text-sm text-slate-600 leading-relaxed">
                Jawaban resmi atas pertanyaan seputar syarat pengajuan santunan, penjaminan rumah sakit, dan batas waktu klaim Jasa Raharja.
            </p>
        </div>

        <!-- Form Pencarian FAQ -->
        <form action="{{ url('/faq') }}" method="GET" class="max-w-xl mx-auto">
            <div class="relative">
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari pertanyaan atau kata kunci (contoh: kadaluarsa, luka, syarat)..."
                    class="w-full min-h-11 pl-11 pr-4 bg-white border border-slate-300 rounded-xl text-sm focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors shadow-xs"
                />
                <svg class="w-4 h-4 text-slate-400 absolute left-4 top-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </div>
        </form>

        <!-- Daftar FAQ per Kategori -->
        @if ($faqs->count() > 0)
            <div class="space-y-8">
                @php
                    $categoryLabels = [
                        'umum' => 'Informasi Umum Jasa Raharja',
                        'santunan' => 'Besaran Santunan & Penjaminan',
                        'prosedur' => 'Prosedur & Alur Pengajuan',
                        'persyaratan' => 'Dokumen Persyaratan Klaim',
                        'batas_waktu' => 'Batas Waktu & Kedaluwarsa',
                    ];
                @endphp

                @foreach ($faqs as $category => $items)
                    <div class="space-y-3">
                        <h2 class="text-base sm:text-lg font-bold text-slate-900 border-b border-slate-200 pb-2">
                            {{ $categoryLabels[$category] ?? ucfirst($category) }}
                        </h2>

                        <div class="space-y-2">
                            @foreach ($items as $faq)
                                <x-accordion :title="$faq->question">
                                    <p class="leading-relaxed">{{ $faq->answer }}</p>
                                </x-accordion>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center space-y-3">
                <p class="text-sm text-slate-500">Tidak ada pertanyaan yang cocok dengan pencarian "<strong>{{ $search }}</strong>".</p>
                <x-button variant="outline" href="{{ url('/faq') }}">
                    Tampilkan Semua Pertanyaan
                </x-button>
            </div>
        @endif

        <!-- Bantuan Lebih Lanjut -->
        <div class="bg-sky-50 border border-sky-200 rounded-xl p-6 text-center space-y-2">
            <h3 class="text-base font-bold text-slate-900">Pertanyaan Anda Belum Terjawab?</h3>
            <p class="text-xs sm:text-sm text-slate-600 max-w-lg mx-auto">
                Ajukan pertanyaan langsung ke petugas kantor cabang melalui Layanan Konsultasi Online.
            </p>
            <div class="pt-2">
                <x-button variant="primary" href="{{ url('/konsultasi') }}">
                    Ajukan Pertanyaan Konsultasi →
                </x-button>
            </div>
        </div>
    </div>
</x-app-layout>
