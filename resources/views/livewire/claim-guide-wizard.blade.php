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
        <!-- LANGKAH 2: PILIH JENIS KECELAKAAN (Figma 65:85 & 151:139) -->
        <!-- ========================================== -->
        @if ($step === 2)
            <div class="flex flex-col gap-4 lg:gap-5">
                <div class="flex flex-col gap-2">
                    <h1 class="font-bold text-[22px] leading-[29px] text-[#1E293B] lg:text-[28px] lg:leading-[36px] lg:text-[#0B4F8A]">
                        <span class="lg:hidden">Ceritakan kejadiannya</span>
                        <span class="hidden lg:inline">Panduan dokumen santunan</span>
                    </h1>
                    <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569]">
                        Panduan ini membantu mengetahui dokumen yang umumnya disiapkan dan batas waktu pengajuan dalam 3 langkah.
                    </p>
                </div>

                <!-- Kartu Mobile 151:139 -->
                <div class="lg:hidden bg-white border border-[#E2E8F0] rounded-[12px] p-4 flex flex-col gap-3">
                    <h2 class="font-bold text-[14px] leading-[21px] text-[#1E293B]">
                        Kecelakaan seperti apa yang terjadi?
                    </h2>

                    <div role="radiogroup" aria-label="Pilih jenis kecelakaan" class="flex flex-col gap-3">
                        <button
                            type="button"
                            role="radio"
                            aria-checked="{{ $coverageType === 'road_traffic' ? 'true' : 'false' }}"
                            wire:click="chooseCoverage('road_traffic')"
                            class="w-full min-h-12 px-3.5 py-2.5 rounded-[8px] flex items-center text-left text-[14px] leading-[20px] transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] {{ $coverageType === 'road_traffic' ? 'bg-[#EFF6FF] border border-[#0B4F8A] border-l-[3px] font-bold text-[#0B4F8A]' : 'bg-white border border-[#CBD5E1] font-normal text-[#1E293B]' }}"
                        >
                            Tabrakan 2 kendaraan atau lebih
                        </button>

                        <div class="flex flex-col gap-2">
                            <button
                                type="button"
                                role="radio"
                                aria-checked="{{ $coverageType === 'public_transport' ? 'true' : 'false' }}"
                                wire:click="chooseCoverage('public_transport', '{{ $transportMode }}')"
                                class="w-full min-h-12 px-3.5 py-2.5 rounded-[8px] flex items-center text-left text-[14px] leading-[20px] transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] {{ $coverageType === 'public_transport' ? 'bg-[#EFF6FF] border border-[#0B4F8A] border-l-[3px] font-bold text-[#0B4F8A]' : 'bg-white border border-[#CBD5E1] font-normal text-[#1E293B]' }}"
                            >
                                Kecelakaan angkutan umum
                            </button>

                            @if ($coverageType === 'public_transport')
                                <div class="grid grid-cols-3 gap-2 pl-2">
                                    @foreach (['land' => 'Darat / KA', 'sea' => 'Laut / Feri', 'air' => 'Udara'] as $modeKey => $modeLabel)
                                        <button
                                            type="button"
                                            wire:click="chooseCoverage('public_transport', '{{ $modeKey }}')"
                                            class="min-h-11 px-2 py-2 rounded-[8px] text-[13px] font-semibold text-center border transition-colors cursor-pointer {{ $transportMode === $modeKey ? 'bg-[#0B4F8A] border-[#0B4F8A] text-white' : 'bg-white border-[#CBD5E1] text-[#1E293B]' }}"
                                        >
                                            {{ $modeLabel }}
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <button
                            type="button"
                            role="radio"
                            aria-checked="{{ $coverageType === 'unknown' ? 'true' : 'false' }}"
                            wire:click="chooseCoverage('unknown')"
                            class="w-full min-h-12 px-3.5 py-2.5 rounded-[8px] flex items-center text-left text-[14px] leading-[20px] transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] {{ $coverageType === 'unknown' ? 'bg-[#EFF6FF] border border-[#0B4F8A] border-l-[3px] font-bold text-[#0B4F8A]' : 'bg-white border border-[#CBD5E1] font-normal text-[#1E293B]' }}"
                        >
                            Saya belum yakin
                        </button>
                    </div>

                    <button
                        type="button"
                        wire:click="proceedToStep3"
                        class="w-full h-12 px-3 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[14px] font-bold leading-[20px] text-white flex items-center justify-center transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                    >
                        Lihat berkas yang dibutuhkan →
                    </button>

                    <button
                        type="button"
                        wire:click="goToStep(1)"
                        class="w-full min-h-11 px-3 py-2 rounded-[8px] text-[13px] font-medium text-[#475569] hover:text-[#0B4F8A] transition-colors cursor-pointer"
                    >
                        ← Kembali ke langkah 1
                    </button>
                </div>

                <!-- Kartu Desktop 65:85 -->
                <div class="hidden lg:flex bg-white border border-[#E2E8F0] rounded-[12px] px-7 py-6 flex-col gap-3">
                    <div class="flex flex-col gap-1">
                        <h2 class="font-bold text-[20px] leading-[28px] text-[#0F172A]">
                            Kecelakaan seperti apa yang terjadi?
                        </h2>
                        <p class="text-[16px] leading-[24px] text-[#475569]">
                            Pilih yang paling sesuai. Jika belum yakin, Anda tetap bisa melanjutkan.
                        </p>
                    </div>

                    <div role="radiogroup" aria-label="Pilih jenis kecelakaan" class="flex flex-col gap-3">
                        <!-- Opsi 1: Lalu lintas jalan -->
                        <button
                            type="button"
                            role="radio"
                            aria-checked="{{ $coverageType === 'road_traffic' ? 'true' : 'false' }}"
                            wire:click="chooseCoverage('road_traffic')"
                            class="w-full min-h-[72px] px-5 py-3 rounded-[8px] flex items-center gap-4 text-left transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] {{ $coverageType === 'road_traffic' ? 'bg-[#EFF6FF] border-2 border-[#016DB7]' : 'bg-white border border-[#E2E8F0] hover:border-[#94A3B8]' }}"
                        >
                            <span
                                aria-hidden="true"
                                class="w-5 h-5 rounded-full bg-white flex items-center justify-center shrink-0 {{ $coverageType === 'road_traffic' ? 'border-[1.5px] border-[#016DB7]' : 'border-[1.5px] border-[#64748B]' }}"
                            >
                                @if ($coverageType === 'road_traffic')
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#016DB7]"></span>
                                @endif
                            </span>
                            <span class="flex flex-col gap-1 flex-1 min-w-0">
                                <span class="font-bold text-[16px] leading-[22px] text-[#0F172A]">
                                    Kecelakaan lalu lintas jalan
                                </span>
                                <span class="text-[15px] leading-[22px] text-[#475569]">
                                    Tabrakan antara dua kendaraan bermotor, atau pejalan kaki tertabrak kendaraan di jalan raya (UU No. 34/1964).
                                </span>
                            </span>
                        </button>

                        <!-- Opsi 2: Angkutan umum -->
                        <div class="flex flex-col gap-2">
                            <button
                                type="button"
                                role="radio"
                                aria-checked="{{ $coverageType === 'public_transport' ? 'true' : 'false' }}"
                                wire:click="chooseCoverage('public_transport', '{{ $transportMode }}')"
                                class="w-full min-h-[72px] px-5 py-3 rounded-[8px] flex items-center gap-4 text-left transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] {{ $coverageType === 'public_transport' ? 'bg-[#EFF6FF] border-2 border-[#016DB7]' : 'bg-white border border-[#E2E8F0] hover:border-[#94A3B8]' }}"
                            >
                                <span
                                    aria-hidden="true"
                                    class="w-5 h-5 rounded-full bg-white flex items-center justify-center shrink-0 {{ $coverageType === 'public_transport' ? 'border-[1.5px] border-[#016DB7]' : 'border-[1.5px] border-[#64748B]' }}"
                                >
                                    @if ($coverageType === 'public_transport')
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#016DB7]"></span>
                                    @endif
                                </span>
                                <span class="flex flex-col gap-1 flex-1 min-w-0">
                                    <span class="font-bold text-[16px] leading-[22px] text-[#0F172A]">
                                        Kecelakaan angkutan umum
                                    </span>
                                    <span class="text-[15px] leading-[22px] text-[#475569]">
                                        Penumpang sah angkutan umum resmi di darat, laut, sungai, danau, atau udara (UU No. 33/1964).
                                    </span>
                                </span>
                            </button>

                            @if ($coverageType === 'public_transport')
                                <div class="flex items-center gap-3 pl-9 pt-1">
                                    <span class="text-[13px] font-semibold text-[#475569]">Moda angkutan:</span>
                                    <div class="flex items-center gap-2">
                                        @foreach (['land' => 'Darat / KA', 'sea' => 'Laut / Feri', 'air' => 'Udara'] as $modeKey => $modeLabel)
                                            <button
                                                type="button"
                                                wire:click="chooseCoverage('public_transport', '{{ $modeKey }}')"
                                                class="min-h-10 px-3.5 py-1.5 rounded-[8px] text-[13px] font-semibold border transition-colors cursor-pointer {{ $transportMode === $modeKey ? 'bg-[#0B4F8A] border-[#0B4F8A] text-white' : 'bg-white border-[#CBD5E1] text-[#0F172A] hover:border-[#0B4F8A]' }}"
                                            >
                                                {{ $modeLabel }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Opsi 3: Saya belum yakin -->
                        <button
                            type="button"
                            role="radio"
                            aria-checked="{{ $coverageType === 'unknown' ? 'true' : 'false' }}"
                            wire:click="chooseCoverage('unknown')"
                            class="w-full min-h-[72px] px-5 py-3 rounded-[8px] flex items-center gap-4 text-left transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] {{ $coverageType === 'unknown' ? 'bg-[#EFF6FF] border-2 border-[#016DB7]' : 'bg-white border border-[#E2E8F0] hover:border-[#94A3B8]' }}"
                        >
                            <span
                                aria-hidden="true"
                                class="w-5 h-5 rounded-full bg-white flex items-center justify-center shrink-0 {{ $coverageType === 'unknown' ? 'border-[1.5px] border-[#016DB7]' : 'border-[1.5px] border-[#64748B]' }}"
                            >
                                @if ($coverageType === 'unknown')
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#016DB7]"></span>
                                @endif
                            </span>
                            <span class="flex flex-col gap-1 flex-1 min-w-0">
                                <span class="font-bold text-[16px] leading-[22px] text-[#0F172A]">
                                    Saya belum yakin
                                </span>
                                <span class="text-[15px] leading-[22px] text-[#475569]">
                                    Lihat perbandingan kedua jenis perlindungan untuk membantu Anda memahami pilihan yang sesuai.
                                </span>
                            </span>
                        </button>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <button
                            type="button"
                            wire:click="goToStep(1)"
                            class="inline-flex items-center justify-center min-h-11 px-5 py-3 rounded-[8px] bg-white border border-[#64748B] hover:bg-[#F8FAFC] text-[15px] font-medium leading-[22px] text-[#475569] transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                        >
                            ← Kembali
                        </button>
                        <button
                            type="button"
                            wire:click="proceedToStep3"
                            class="inline-flex items-center justify-center min-h-11 px-6 py-3 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[15px] font-bold leading-[22px] text-white transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                        >
                            Lihat dokumen yang diperlukan →
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- ========================================== -->
        <!-- LANGKAH 3: HASIL & DOKUMEN (Figma 63:2, 151:180, 141:71, 231:2567) -->
        <!-- ========================================== -->
        @if ($step === 3)
            @php
                $benefits = $guideData['benefits'] ?? collect();
                $documents = $guideData['documents'] ?? collect();
                $primaryBenefit = $benefits->first();
                $extraBenefits = $benefits->slice(1);
                $deadlineMonths = $deadlineRule?->value_number ?? 6;
                $deadlineText = $deadlineMonths . ' bulan sejak kejadian';
                $needsJdihVerification = $benefits->contains(fn ($b) => (bool) $b->needs_verification)
                    || (bool) ($deadlineRule?->needs_verification ?? true);
                $verifiedDates = $benefits
                    ->map(fn ($b) => $b->verified_at)
                    ->push($deadlineRule?->verified_at)
                    ->push($deadlineRule?->regulation?->verified_at)
                    ->filter();
                $verifiedDateText = $verifiedDates->isNotEmpty()
                    ? $verifiedDates->max()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y')
                    : '20 Des 2026';
                $sourceLabel = \App\Models\Regulation::sourceLabelsFromUrls(
                    $benefits->map(fn ($b) => $b->regulation?->source_url)
                        ->push($deadlineRule?->regulation?->source_url)
                        ->all()
                );
                $lawLabel = $coverageType === 'public_transport' ? 'UU No. 33 Tahun 1964' : 'UU No. 34 Tahun 1964';
                $desktopResultTitle = $coverageType === 'public_transport'
                    ? 'Hasil analisis santunan penumpang angkutan umum'
                    : 'Hasil analisis santunan kecelakaan lalu lintas';
                $primaryMetricLabel = match ($scenario) {
                    'luka' => 'Biaya perawatan maksimal',
                    'cacat' => 'Santunan cacat tetap maksimal',
                    'meninggal' => 'Santunan meninggal dunia',
                    'kubur' => 'Biaya penguburan',
                    default => $primaryBenefit?->name ?? 'Estimasi plafon santunan',
                };
                $printUrl = url('/panduan-santunan/cetak') . '?' . http_build_query([
                    'scenario' => $scenario,
                    'coverageType' => $coverageType,
                    'transportMode' => $transportMode,
                ]);
            @endphp

            @if ($coverageType !== 'unknown')
                <!-- STATE 06-PANDUAN-HASIL (Desktop 63:2 & Mobile 151:180) -->
                <div class="flex flex-col gap-4 lg:gap-6">
                    <h1 class="font-bold text-[22px] leading-[28px] text-[#1E293B] lg:text-[28px] lg:leading-[38px] lg:text-[#0B4F8A]">
                        <span class="lg:hidden">Panduan dokumen Anda</span>
                        <span class="hidden lg:inline">{{ $desktopResultTitle }}</span>
                    </h1>

                    <!-- Callout Panduan Awal (Mobile #EFF6FF + badge JDIH; Desktop putih garis kiri #0B4F8A) -->
                    <div class="bg-[#EFF6FF] lg:bg-white border border-[#0B4F8A] border-l-4 rounded-[8px] px-3.5 py-3 lg:px-5 lg:py-3.5 flex flex-col gap-1.5">
                        <p class="font-bold text-[13px] leading-[18px] text-[#083B66] lg:text-[15px] lg:leading-[22px] lg:text-[#0F172A]">
                            Panduan awal, bukan keputusan klaim
                        </p>
                        <p class="lg:hidden text-[13px] leading-[18px] text-[#475569]">
                            Daftar ini menjadi panduan awal untuk keperluan akademis.
                        </p>
                        <p class="hidden lg:block text-[14px] leading-[20px] text-[#475569]">
                            Informasi ini membantu Anda menyiapkan pengajuan dan bukan merupakan persetujuan klaim resmi.
                        </p>
                        @if ($needsJdihVerification)
                            <span class="lg:hidden inline-flex items-center self-start min-h-6 px-2.5 py-0.5 rounded-[6px] bg-[#FEF3C7] border border-[#D97706] text-[12px] font-semibold text-[#92400E]">
                                Sedang diverifikasi terhadap sumber resmi (JDIH)
                            </span>
                        @else
                            <span class="lg:hidden inline-flex items-center self-start min-h-6 px-2.5 py-0.5 rounded-[6px] bg-[#ECFDF5] border border-[#059669] text-[12px] font-semibold text-[#065F46]">
                                Terverifikasi terhadap sumber resmi {{ $sourceLabel }} ({{ $verifiedDateText }})
                            </span>
                        @endif
                    </div>

                    <!-- Kartu Ringkasan Indikasi Santunan (Desktop 63:34 + ringkasan plafon untuk Mobile) -->
                    <section class="bg-white border border-[#E2E8F0] lg:border-[#CBD5E1] rounded-[10px] p-4 lg:px-7 lg:py-6 flex flex-col gap-4 lg:gap-5">
                        @if ($needsJdihVerification)
                            <p class="hidden lg:block font-semibold text-[16px] leading-[24px] text-[#0F172A]">
                                Ringkasan ini disusun dari pilihan Anda dan bukan penilaian atas kejadian Anda. Ketentuan {{ $lawLabel }} dijelaskan di bawah dan sedang diverifikasi terhadap sumber resmi.
                            </p>

                            <span class="hidden lg:inline-flex items-center self-start min-h-6 px-2.5 py-0.5 rounded-[6px] bg-[#FEF3C7] border border-[#D97706] text-[12px] font-semibold text-[#92400E]">
                                Sedang diverifikasi terhadap sumber resmi (JDIH)
                            </span>
                        @else
                            <p class="hidden lg:block font-semibold text-[16px] leading-[24px] text-[#0F172A]">
                                Ringkasan ini disusun dari pilihan Anda dan bukan penilaian atas kejadian Anda. Ketentuan {{ $lawLabel }} dan besaran santunan di bawah ini telah dicocokkan terhadap sumber resmi JDIH.
                            </p>

                            <span class="hidden lg:inline-flex items-center self-start min-h-6 px-2.5 py-0.5 rounded-[6px] bg-[#ECFDF5] border border-[#059669] text-[12px] font-semibold text-[#065F46]">
                                Terverifikasi terhadap sumber resmi {{ $sourceLabel }} ({{ $verifiedDateText }})
                            </span>
                        @endif

                        <div class="flex flex-wrap gap-x-10 lg:gap-x-16 gap-y-4">
                            @if ($primaryBenefit)
                                <div class="flex flex-col gap-1.5">
                                    <span class="text-[13px] lg:text-[14px] leading-[20px] text-[#475569]">
                                        {{ $primaryMetricLabel }}
                                    </span>
                                    <span class="font-bold text-[20px] lg:text-[22px] leading-[28px] lg:leading-[30px] text-[#0B4F8A]">
                                        Rp {{ number_format($primaryBenefit->amount, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endif

                            <div class="flex flex-col gap-1.5">
                                <span class="text-[13px] lg:text-[14px] leading-[20px] text-[#475569]">
                                    Batas pengajuan berkas
                                </span>
                                <span class="font-bold text-[20px] lg:text-[22px] leading-[28px] lg:leading-[30px] text-[#0B4F8A]">
                                    {{ $deadlineText }}
                                </span>
                                @if (filled($deadlineRule?->article_ref))
                                    <span class="text-[12px] leading-[16px] text-[#64748B]">
                                        {{ strtoupper((string) $deadlineRule->regulation?->type?->value) }} No. {{ $deadlineRule->regulation?->number }} {{ $deadlineRule->article_ref }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($extraBenefits->isNotEmpty())
                            <div class="pt-3 border-t border-[#E2E8F0] flex flex-wrap gap-x-8 gap-y-2 text-[13px] leading-[20px] text-[#475569]">
                                @foreach ($extraBenefits as $extra)
                                    <span>
                                        {{ $extra->name }}:
                                        <strong class="font-semibold text-[#0F172A]">Rp {{ number_format($extra->amount, 0, ',', '.') }}</strong>
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    <!-- Kartu Dokumen yang Perlu Disiapkan (Desktop 63:43 & Mobile 151:216) -->
                    <section class="bg-white border border-[#E2E8F0] lg:border-[#CBD5E1] rounded-[10px] p-4 lg:px-7 lg:py-6 flex flex-col gap-3 lg:gap-3.5">
                        <h2 class="font-bold text-[14px] leading-[20px] text-[#1E293B] lg:text-[18px] lg:leading-[24px] lg:text-[#0F172A]">
                            <span class="lg:hidden">Berkas yang wajib Anda siapkan</span>
                            <span class="hidden lg:inline">Mari siapkan dokumen berikut</span>
                        </h2>

                        <ol class="flex flex-col gap-2.5 lg:gap-3">
                            @foreach ($documents as $doc)
                                <li class="text-[13px] leading-[20px] text-[#475569] lg:text-[16px] lg:leading-[24px] lg:text-[#0F172A]">
                                    <span class="hidden lg:inline font-normal">{{ $loop->iteration }}.&nbsp;&nbsp;</span>{{ $doc->name }}
                                    @if ($doc->pivot?->note)
                                        <span class="block text-[12px] lg:text-[13px] text-[#64748B] lg:pl-5 mt-0.5">
                                            {{ $doc->pivot->note }}
                                        </span>
                                    @endif
                                </li>
                            @endforeach
                        </ol>

                        <!-- Tombol Utama Mobile di dalam kartu (Figma 151:222) -->
                        <a
                            href="{{ url('/konsultasi?scenario=' . $scenario) }}"
                            class="lg:hidden mt-1 w-full h-11 px-4 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[14px] font-bold leading-[20px] text-white flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                        >
                            Konsultasi di kantor terdekat →
                        </a>
                    </section>

                    <!-- Baris Aksi Selanjutnya (Desktop 92:2 + aksi sekunder Mobile) -->
                    <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3">
                        <a
                            href="{{ url('/konsultasi?scenario=' . $scenario) }}"
                            class="hidden lg:inline-flex items-center justify-center h-11 px-5 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[14px] font-semibold leading-[20px] text-white transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                        >
                            Konsultasikan berkas ke kantor cabang →
                        </a>

                        <a
                            href="{{ route('public.offices') }}"
                            class="inline-flex items-center justify-center h-11 px-[18px] rounded-[8px] bg-white border border-[#64748B] hover:bg-[#F8FAFC] text-[14px] font-semibold leading-[20px] text-[#0F172A] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                        >
                            Cari kantor cabang terdekat
                        </a>

                        <button
                            type="button"
                            wire:click="resetWizard"
                            class="inline-flex items-center justify-center h-11 px-3 rounded-[8px] text-[14px] font-medium leading-[20px] text-[#475569] hover:text-[#0B4F8A] transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                        >
                            Ulangi panduan
                        </button>

                        <a
                            href="{{ $printUrl }}"
                            class="inline-flex items-center justify-center h-11 px-5 lg:min-w-[160px] rounded-[8px] bg-white border-[1.5px] border-[#CBD5E1] hover:border-[#0B4F8A] text-[14px] font-semibold leading-[20px] text-[#0F172A] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                        >
                            Cetak Berkas (A4)
                        </a>
                    </div>
                </div>
            @else
                <!-- STATE 06b-PANDUAN-HASIL-SAYATIDAKTAHU (Desktop 141:71 & Mobile 231:2567) -->
                <div class="flex flex-col gap-3 lg:gap-4">
                    <!-- Versi Mobile 231:2567 -->
                    <div class="lg:hidden flex flex-col gap-3">
                        <section class="bg-white border border-[#D97706] border-l-4 rounded-[8px] p-5 flex flex-col gap-2.5">
                            <h1 class="font-bold text-[16px] leading-[22px] text-[#0F172A]">
                                Ringkasan panduan belum dapat ditentukan
                            </h1>
                            @if ($needsJdihVerification)
                                <p class="text-[14px] leading-[21px] text-[#0F172A]">
                                    Ringkasan ini disusun dari pilihan Anda dan bukan penilaian atas kejadian Anda. Petugas cabang dapat membantu menjelaskan ketentuan UU No. 33 dan 34 Tahun 1964 yang sedang diverifikasi terhadap sumber resmi.
                                </p>
                                <span class="inline-flex items-center self-start min-h-6 px-2.5 py-0.5 rounded-[6px] bg-[#FEF3C7] border border-[#D97706] text-[12px] font-semibold text-[#92400E]">
                                    Sedang diverifikasi terhadap sumber resmi (JDIH)
                                </span>
                            @else
                                <p class="text-[14px] leading-[21px] text-[#0F172A]">
                                    Ringkasan ini disusun dari pilihan Anda dan bukan penilaian atas kejadian Anda. Petugas cabang dapat membantu menjelaskan ketentuan UU No. 33 dan 34 Tahun 1964 sesuai naskah resmi JDIH.
                                </p>
                                <span class="inline-flex items-center self-start min-h-6 px-2.5 py-0.5 rounded-[6px] bg-[#ECFDF5] border border-[#059669] text-[12px] font-semibold text-[#065F46]">
                                    Terverifikasi terhadap sumber resmi JDIH ({{ $verifiedDateText }})
                                </span>
                            @endif
                        </section>

                        <a
                            href="{{ url('/konsultasi?scenario=' . $scenario) }}"
                            class="w-full h-12 min-h-11 px-4 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[14px] font-semibold leading-[20px] text-white flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                        >
                            Konsultasi dengan petugas cabang →
                        </a>

                        <a
                            href="{{ route('public.offices') }}"
                            class="w-full h-12 min-h-11 px-4 rounded-[8px] bg-white border border-[#64748B] hover:bg-[#F8FAFC] text-[14px] font-semibold leading-[20px] text-[#0F172A] flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                        >
                            Cari kantor cabang terdekat
                        </a>

                        <button
                            type="button"
                            wire:click="resetWizard"
                            class="w-full min-h-11 px-3 py-2 rounded-[8px] text-[14px] font-medium text-[#475569] hover:text-[#0B4F8A] transition-colors cursor-pointer"
                        >
                            ← Ulangi panduan
                        </button>
                    </div>

                    <!-- Versi Desktop 141:71 -->
                    <div class="hidden lg:flex flex-col gap-4">
                        <h1 class="font-bold text-[28px] leading-[38px] text-[#1E293B]">
                            Mari kenali situasi kecelakaan Anda
                        </h1>
                        <p class="text-[15px] leading-[24px] text-[#475569] max-w-[1080px]">
                            Belum yakin dengan kejadiannya? Tidak apa-apa. Bandingkan dua skenario berdasarkan UU No. 33 dan 34 Tahun 1964 berikut untuk memahami dokumen yang perlu Anda siapkan.
                        </p>
                        @if ($needsJdihVerification)
                            <span class="inline-flex items-center self-start min-h-6 px-2.5 py-0.5 rounded-[6px] bg-[#FEF3C7] border border-[#D97706] text-[12px] font-semibold text-[#92400E]">
                                Sedang diverifikasi terhadap sumber resmi (JDIH)
                            </span>
                        @else
                            <span class="inline-flex items-center self-start min-h-6 px-2.5 py-0.5 rounded-[6px] bg-[#ECFDF5] border border-[#059669] text-[12px] font-semibold text-[#065F46]">
                                Terverifikasi terhadap sumber resmi JDIH ({{ $verifiedDateText }})
                            </span>
                        @endif

                        <div class="grid grid-cols-2 gap-6 pt-1">
                            <!-- Skenario A: Lingkup UU 34/1964 -->
                            <section class="bg-white border border-[#E2E8F0] rounded-[12px] p-6 flex flex-col justify-between gap-4">
                                <div class="flex flex-col gap-4">
                                    <div class="bg-[#EFF6FF] rounded-[6px] px-2.5 py-2 text-[12px] font-bold leading-[16px] text-[#0B4F8A]">
                                        Skenario A · Lingkup UU No. 34 Tahun 1964
                                    </div>
                                    <h2 class="font-bold text-[20px] leading-[28px] text-[#1E293B]">
                                        Melibatkan dua kendaraan atau lebih
                                    </h2>
                                    <div class="flex flex-col gap-3 text-[14px] leading-[22px] text-[#475569]">
                                        <p>
                                            @if ($needsJdihVerification)
                                                Ringkasan ini disusun dari pilihan Anda dan bukan penilaian atas kejadian Anda. Ketentuan UU No. 34 Tahun 1964 untuk kecelakaan yang melibatkan kendaraan lain, pejalan kaki, atau penumpang angkutan umum sedang diverifikasi terhadap sumber resmi.
                                            @else
                                                Ringkasan ini disusun dari pilihan Anda dan bukan penilaian atas kejadian Anda. Ketentuan UU No. 34 Tahun 1964 untuk kecelakaan yang melibatkan kendaraan lain, pejalan kaki, atau penumpang angkutan umum mengacu pada naskah resmi JDIH yang telah diverifikasi.
                                            @endif
                                        </p>
                                        <div>
                                            <p class="font-medium text-[#1E293B] mb-1">Dokumen yang umumnya disiapkan:</p>
                                            <ul class="space-y-1">
                                                @foreach ($documents as $doc)
                                                    <li>• {{ $doc->name }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <a
                                    href="{{ url('/konsultasi?scenario=' . $scenario) }}"
                                    class="w-full h-12 px-4 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[14px] font-bold leading-[20px] text-white flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                                >
                                    Konsultasikan situasi Anda →
                                </a>
                            </section>

                            <!-- Skenario B: Di luar jaminan UU 34/1964 -->
                            <section class="bg-white border border-[#E2E8F0] rounded-[12px] p-6 flex flex-col justify-between gap-4">
                                <div class="flex flex-col gap-4">
                                    <div class="bg-[#F1F5F9] rounded-[6px] px-2.5 py-2 text-[12px] font-bold leading-[16px] text-[#475569]">
                                        Skenario B · Di luar jaminan UU No. 34 Tahun 1964
                                    </div>
                                    <h2 class="font-bold text-[20px] leading-[28px] text-[#1E293B]">
                                        Kendaraan pribadi jatuh atau menabrak sendiri
                                    </h2>
                                    <div class="flex flex-col gap-3 text-[14px] leading-[22px] text-[#475569]">
                                        <p>
                                            Contohnya, motor tergelincir tanpa melibatkan kendaraan lain. Dana ini melindungi orang yang berada di luar kendaraan yang menimbulkan kecelakaan (Pasal 4 ayat (1) UU No. 34 Tahun 1964 beserta penjelasannya jo. Pasal 10 ayat (1) PP No. 18 Tahun 1965), sehingga kejadian seperti ini pada umumnya tidak termasuk jaminan Jasa Raharja.
                                        </p>
                                        <div>
                                            <p class="font-medium text-[#1E293B] mb-1">Anda dapat mempertimbangkan BPJS Kesehatan:</p>
                                            <ul class="space-y-1">
                                                <li>• Gunakan untuk biaya perawatan di fasilitas kesehatan</li>
                                                <li>• Koordinasikan laporan polisi untuk verifikasi klaim</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <a
                                    href="{{ route('public.faq') }}"
                                    class="w-full h-12 px-4 rounded-[8px] bg-white border border-[#91B0CF] border-l-4 hover:bg-[#EFF6FF] text-[14px] font-bold leading-[20px] text-[#0B4F8A] flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                                >
                                    Pelajari pilihan BPJS Kesehatan →
                                </a>
                            </section>
                        </div>

                        <div class="flex items-center gap-3 pt-2">
                            <button
                                type="button"
                                wire:click="resetWizard"
                                class="inline-flex items-center justify-center h-11 px-4 rounded-[8px] bg-white border border-[#64748B] hover:bg-[#F8FAFC] text-[14px] font-medium text-[#475569] transition-colors cursor-pointer"
                            >
                                ← Ulangi panduan
                            </button>
                            <a
                                href="{{ $printUrl }}"
                                class="inline-flex items-center justify-center h-11 px-5 rounded-[8px] bg-white border-[1.5px] border-[#CBD5E1] hover:border-[#0B4F8A] text-[14px] font-semibold text-[#0F172A] transition-colors"
                            >
                                Cetak Berkas (A4)
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>
</div>
