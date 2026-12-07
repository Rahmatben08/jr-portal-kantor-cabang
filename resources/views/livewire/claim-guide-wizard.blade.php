<div class="bg-[#F8FAFC]">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-16 py-6 lg:py-8 flex flex-col gap-4 lg:gap-4">
        <!-- Stepper Desktop (Figma 441:3035, 441:3049, 441:3063) -->
        @php
            $stepLabels = [
                'Kondisi korban',
                'Jenis kecelakaan',
                $step === 3 ? 'Hasil & dokumen' : 'Dokumen & batas waktu',
            ];
            $mobileStepSubtitle = match ($step) {
                1 => 'Langkah 1 dari 3 · Kondisi korban',
                2 => 'Langkah 2 dari 3 · Kondisi & lokasi',
                default => 'Langkah 3 dari 3 · Rekomendasi',
            };
        @endphp

        @if (! ($step === 3 && $coverageType === 'unknown'))
            <x-stepper :steps="$stepLabels" :current="$step" :interactive="true" />
            <p class="lg:hidden text-[12px] font-bold leading-[18px] text-[#0B4F8A]">
                {{ $mobileStepSubtitle }}
            </p>
        @endif

        <!-- ========================================== -->
        <!-- LANGKAH 1: PILIH KONDISI KORBAN (Figma 65:2 & 151:96) -->
        <!-- ========================================== -->
        @if ($step === 1)
            <div class="flex flex-col gap-4">
                <div class="flex flex-col gap-2">
                    <h1 class="font-bold text-[20px] leading-[28px] text-[#1E293B] lg:text-[30px] lg:leading-[40px] lg:text-[#0B4F8A]">
                        <span class="lg:hidden">Panduan dokumen santunan</span>
                        <span class="hidden lg:inline">Siapkan dokumen santunan Anda</span>
                    </h1>
                    <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569]">
                        Panduan ini membantu menyiapkan dokumen dan memahami batas waktu pengajuan dalam 3 langkah.
                    </p>
                </div>

                <div class="bg-white border border-[#E2E8F0] rounded-[12px] px-4 py-5 lg:p-6 flex flex-col gap-3">
                    <div class="flex flex-col gap-1">
                        <h2 class="font-bold text-[15px] leading-[22px] text-[#1E293B] lg:text-[20px] lg:leading-[28px] lg:text-[#0F172A]">
                            Bagaimana kondisi korban setelah kecelakaan?
                        </h2>
                        <p class="text-[14px] leading-[20px] lg:text-[16px] lg:leading-[24px] text-[#475569]">
                            Pilih kondisi yang sesuai untuk melihat dokumen yang dibutuhkan (sesuai Bagian 2.4).
                        </p>
                    </div>

                    <div role="radiogroup" aria-label="Pilih kondisi korban setelah kecelakaan" class="flex flex-col gap-3">
                        @foreach ($scenarios as $sc)
                            @php
                                $isSelected = $scenario === $sc->code;
                            @endphp
                            <button
                                type="button"
                                role="radio"
                                aria-checked="{{ $isSelected ? 'true' : 'false' }}"
                                wire:click="chooseScenario('{{ $sc->code }}')"
                                class="w-full min-h-[66px] px-4 py-3 lg:px-5 lg:py-2.5 rounded-[8px] flex items-center gap-4 text-left transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] {{ $isSelected ? 'bg-[#EFF6FF] border-2 border-[#016DB7]' : 'bg-white border border-[#E2E8F0] hover:border-[#94A3B8]' }}"
                            >
                                <span
                                    aria-hidden="true"
                                    class="w-5 h-5 rounded-full bg-white flex items-center justify-center shrink-0 {{ $isSelected ? 'border-2 border-[#016DB7]' : 'border-[1.5px] border-[#64748B]' }}"
                                >
                                    @if ($isSelected)
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#016DB7]"></span>
                                    @endif
                                </span>
                                <span class="flex flex-col gap-0.5 flex-1 min-w-0">
                                    <span class="font-bold text-[15px] lg:text-[16px] leading-[22px] text-[#0F172A]">
                                        {{ $sc->name }}
                                    </span>
                                    <span class="text-[13px] lg:text-[15px] leading-[20px] lg:leading-[22px] text-[#475569]">
                                        {{ $sc->description }}
                                    </span>
                                </span>
                            </button>
                        @endforeach
                    </div>

                    <div class="pt-1">
                        <button
                            type="button"
                            wire:click="proceedToStep2"
                            class="w-full lg:w-auto inline-flex items-center justify-center min-h-12 lg:min-h-11 px-5 py-3 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[14px] lg:text-[15px] font-bold leading-[20px] text-white transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                        >
                            <span class="lg:hidden">Lanjut ke langkah 2 →</span>
                            <span class="hidden lg:inline">Lanjut: jenis moda kecelakaan &nbsp;→</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif

    <!-- ========================================== -->
    <!-- LANGKAH 2: PILIH JENIS KEJADIAN / PERLINDUNGAN -->
    <!-- ========================================== -->
    @if ($step === 2)
        <div class="space-y-6">
            <div class="text-center space-y-1">
                <h2 class="text-lg font-bold text-slate-900">Pilih Jenis Kejadian Kecelakaan</h2>
                <p class="text-xs sm:text-sm text-slate-500">Tentukan moda atau konteks kejadian untuk menghitung jenis perlindungan undang-undang yang berlaku:</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Opsi 1: Lalu Lintas Jalan -->
                <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4 flex flex-col justify-between hover:border-sky-300 transition-all">
                    <div class="space-y-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-sky-800 bg-sky-50 px-2.5 py-1 rounded">
                            UU No. 34 / 1964
                        </span>
                        <h3 class="text-base font-bold text-slate-900">Lalu Lintas Jalan</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Kecelakaan di jalan raya yang melibatkan dua kendaraan atau lebih, atau pejalan kaki yang tertabrak kendaraan bermotor (bukan kecelakaan tunggal pribadi).
                        </p>
                    </div>
                    <x-button variant="primary" wire:click="selectCoverage('road_traffic')" class="w-full">
                        Pilih Lalu Lintas Jalan
                    </x-button>
                </div>

                <!-- Opsi 2: Angkutan Umum Resmi -->
                <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4 flex flex-col justify-between hover:border-sky-300 transition-all">
                    <div class="space-y-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded">
                            UU No. 33 / 1964
                        </span>
                        <h3 class="text-base font-bold text-slate-900">Penumpang Angkutan Umum</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Penumpang yang sah dan memiliki tiket pada angkutan umum resmi di darat, laut, sungai/danau, atau udara.
                        </p>
                        <!-- Pilihan Moda -->
                        <div class="pt-2 space-y-1.5">
                            <label class="text-xs font-semibold text-slate-700">Pilih Moda Transportasi:</label>
                            <div class="grid grid-cols-3 gap-1.5 text-xs">
                                <button
                                    type="button"
                                    wire:click="selectCoverage('public_transport', 'land')"
                                    class="p-2 border rounded text-center font-medium transition-colors hover:bg-slate-50 cursor-pointer {{ $transportMode === 'land' ? 'border-[#0B4F8A] text-[#0B4F8A] font-bold bg-sky-50' : 'border-slate-300 text-slate-700' }}"
                                >
                                    Darat / KA
                                </button>
                                <button
                                    type="button"
                                    wire:click="selectCoverage('public_transport', 'sea')"
                                    class="p-2 border rounded text-center font-medium transition-colors hover:bg-slate-50 cursor-pointer {{ $transportMode === 'sea' ? 'border-[#0B4F8A] text-[#0B4F8A] font-bold bg-sky-50' : 'border-slate-300 text-slate-700' }}"
                                >
                                    Laut / Feri
                                </button>
                                <button
                                    type="button"
                                    wire:click="selectCoverage('public_transport', 'air')"
                                    class="p-2 border rounded text-center font-medium transition-colors hover:bg-slate-50 cursor-pointer {{ $transportMode === 'air' ? 'border-[#0B4F8A] text-[#0B4F8A] font-bold bg-sky-50' : 'border-slate-300 text-slate-700' }}"
                                >
                                    Udara
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Opsi 3: Belum Yakin / Ragu -->
                <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4 flex flex-col justify-between hover:border-sky-300 transition-all">
                    <div class="space-y-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-800 bg-amber-50 px-2.5 py-1 rounded">
                            Komparasi Rezim
                        </span>
                        <h3 class="text-base font-bold text-slate-900">Belum Yakin</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Jika Anda masih ragu atau belum mengetahui jenis pertanggungan, pilih opsi ini untuk melihat perbandingan kedua aturan berdampingan.
                        </p>
                    </div>
                    <x-button variant="outline" wire:click="selectCoverage('unknown')" class="w-full">
                        Lihat Perbandingan Keduanya
                    </x-button>
                </div>
            </div>

            <div class="flex items-center justify-between pt-4">
                <x-button variant="ghost" wire:click="goToStep(1)">
                    ← Kembali ke Langkah 1
                </x-button>
            </div>
        </div>
    @endif

    <!-- ========================================== -->
    <!-- LANGKAH 3: HASIL RINCIAN HAK & DOKUMEN -->
    <!-- ========================================== -->
    @if ($step === 3)
        <div class="space-y-8 print:space-y-4">
            <!-- Header Ringkasan & Tombol Cetak -->
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs flex items-center justify-between flex-wrap gap-4 print:border-none print:shadow-none print:p-0">
                <div class="space-y-1">
                    <span class="text-xs font-bold text-[#0B4F8A] uppercase tracking-wider">
                        Hasil Simulasi Panduan Santunan
                    </span>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                        {{ $guideData['scenario']->name ?? 'Rincian Hak Santunan' }}
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500">
                        Rezim Perlindungan: <strong>{{ $coverageType === 'road_traffic' ? 'Kecelakaan Lalu Lintas Jalan (UU 34/1964)' : ($coverageType === 'public_transport' ? 'Penumpang Angkutan Umum (' . strtoupper($transportMode) . ' - UU 33/1964)' : 'Perbandingan Kedua Rezim Hukum') }}</strong>
                    </p>
                </div>

                <div class="flex items-center gap-2 print:hidden">
                    <x-button variant="outline" onclick="window.print()">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24-1.076-.672-2.03-1.28-2.829H18.56c-.608.8-1.04 1.753-1.28 2.829M6.72 13.829A4.5 4.5 0 0012 18a4.5 4.5 0 005.28-4.171M6.72 13.829c-.45-.078-.9-.12-1.354-.12a4.5 4.5 0 01-4.5-4.5c0-.9.27-1.74.74-2.436M17.28 13.829c.45-.078.9-.12 1.354-.12a4.5 4.5 0 004.5-4.5c0-.9-.27-1.74-.74-2.436" />
                        </svg>
                        <span>Cetak Panduan</span>
                    </x-button>
                    <x-button variant="ghost" wire:click="resetWizard">
                        Ulangi Panduan
                    </x-button>
                </div>
            </div>

            <!-- Bagian 1: Nominal Santunan -->
            @if ($coverageType !== 'unknown')
                <div class="space-y-4">
                    <h3 class="text-base sm:text-lg font-bold text-slate-900">
                        Plafon Besaran Santunan yang Berhak Diterima
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($guideData['benefits'] as $benefit)
                            <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-2 shadow-xs">
                                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                    {{ $benefit->kind->label() }}
                                </span>
                                <div class="text-xl sm:text-2xl font-extrabold text-[#0B4F8A]">
                                    Rp {{ number_format($benefit->amount, 0, ',', '.') }}
                                </div>
                                <h4 class="font-bold text-sm text-slate-900 leading-snug">
                                    {{ $benefit->name }}
                                </h4>
                                @if ($benefit->unit_note)
                                    <p class="text-xs text-slate-600 leading-relaxed pt-1 border-t border-slate-100">
                                        {{ $benefit->unit_note }}
                                    </p>
                                @endif
                                <div class="text-[11px] text-slate-400 pt-1">
                                    Dasar Hukum: {{ $benefit->regulation->title ?? 'PMK 2017' }} ({{ $benefit->article_ref ?? 'Pasal 3' }})
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <!-- Tampilan Komparasi 2 Rezim -->
                <div class="space-y-4">
                    <x-alert type="info" title="Perbandingan Aturan Santunan: UU 34/1964 vs UU 33/1964">
                        Karena Anda memilih belum yakin jenis perlindungan, berikut perbandingan besaran hak santunan antara Kecelakaan Lalu Lintas Jalan dan Penumpang Angkutan Umum:
                    </x-alert>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Kolom Lalu Lintas Jalan -->
                        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3 shadow-xs">
                            <span class="text-xs font-bold text-sky-800 bg-sky-50 px-2 py-0.5 rounded">
                                UU 34 / 1964 & PMK 16 / 2017
                            </span>
                            <h4 class="font-bold text-base text-slate-900">Kecelakaan Lalu Lintas Jalan</h4>
                            <div class="space-y-2 divide-y divide-slate-100">
                                @foreach ($guideData['comparison']['road_traffic'] as $b)
                                    <div class="pt-2 flex items-center justify-between text-xs">
                                        <span class="text-slate-700 font-medium">{{ $b->name }}</span>
                                        <strong class="text-[#0B4F8A]">Rp {{ number_format($b->amount, 0, ',', '.') }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Kolom Angkutan Umum -->
                        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3 shadow-xs">
                            <span class="text-xs font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded">
                                UU 33 / 1964 & PMK 15 / 2017
                            </span>
                            <h4 class="font-bold text-base text-slate-900">Penumpang Angkutan Umum</h4>
                            <div class="space-y-2 divide-y divide-slate-100">
                                @foreach ($guideData['comparison']['public_transport'] as $b)
                                    <div class="pt-2 flex items-center justify-between text-xs">
                                        <span class="text-slate-700 font-medium">{{ $b->name }}</span>
                                        <strong class="text-[#0B4F8A]">Rp {{ number_format($b->amount, 0, ',', '.') }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Bagian 2: Dokumen Persyaratan -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-slate-900">
                            Daftar Kelengkapan Dokumen Persyaratan
                        </h3>
                        <p class="text-xs text-slate-500">Centang dokumen yang telah Anda siapkan sebagai lembar periksa mandiri:</p>
                    </div>
                </div>

                <x-document-checklist :documents="$guideData['documents']" />
            </div>

            <!-- Penafian Akademik & Batas Waktu -->
            <x-alert type="warning" title="Batas Waktu Pengajuan & Penafian Penelitian">
                <p>
                    <strong>Batas Kedaluwarsa:</strong> Berdasarkan Pasal 10 PP No. 17 & 18 Tahun 1965, klaim hak santunan gugur jika tidak diajukan dalam tempo <strong>6 (enam) bulan</strong> sejak tanggal terjadinya kecelakaan.
                </p>
                <p class="mt-1 text-xs text-slate-600">
                    * Nominal di atas bersifat informatif dan disesuaikan dengan ketentuan peraturan perundang-undangan. Keputusan persetujuan dan pencairan santunan sepenuhnya merupakan wewenang verifikasi petugas resmi PT Jasa Raharja.
                </p>
            </x-alert>

            <!-- Aksi Lanjutan Konsultasi -->
            <div class="bg-sky-50 border border-sky-200 rounded-xl p-6 text-center space-y-3 print:hidden">
                <h3 class="text-base font-bold text-slate-900">
                    Masih Ragu Mengenai Persyaratan atau Perhitungan Santunan?
                </h3>
                <p class="text-xs sm:text-sm text-slate-600 max-w-xl mx-auto">
                    Kirimkan pertanyaan Anda secara langsung melalui Layanan Konsultasi Online kami ke petugas kantor cabang terkait.
                </p>
                <div>
                    <x-button variant="primary" href="{{ url('/konsultasi?scenario=' . $scenario) }}">
                        Ajukan Pertanyaan Konsultasi Sekarang →
                    </x-button>
                </div>
            </div>
        </div>
    @endif
    </div>
</div>
