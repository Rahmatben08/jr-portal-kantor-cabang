<!DOCTYPE html>
<html lang="id" class="bg-[#F8FAFC] print:bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Panduan Persyaratan Santunan (Cetak A4) — {{ config('branding.portal_name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm;
        }
    </style>
</head>
<body class="font-sans antialiased text-[#1E293B] bg-[#F8FAFC] py-6 px-4 print:bg-white print:p-0">
    @php
        $scenarioModel = $guideData['scenario'] ?? null;
        $documents = $guideData['documents'] ?? collect();
        $benefits = $guideData['benefits'] ?? collect();
        $comparison = $guideData['comparison'] ?? null;
        $deadlineMonths = $deadlineRule?->value_number ?? 6;

        $modeLabel = match ($transportMode) {
            'sea' => 'Angkutan Laut / Penyeberangan',
            'air' => 'Angkutan Udara',
            default => 'Angkutan Darat / KA',
        };

        $coverageCategory = match ($coverageType) {
            'public_transport' => 'Kecelakaan penumpang angkutan umum (' . $modeLabel . ')',
            'unknown' => 'Perbandingan skenario (UU No. 33 & UU No. 34 Tahun 1964)',
            default => 'Tabrakan 2 kendaraan bermotor / kecelakaan lalu lintas jalan',
        };

        $categorySummary = $scenarioModel
            ? $coverageCategory . ' — ' . $scenarioModel->name
            : $coverageCategory;

        $regulationText = match ($coverageType) {
            'public_transport' => 'UU No. 33 Tahun 1964 jo. PP No. 17 Tahun 1965',
            'unknown' => 'UU No. 33 & UU No. 34 Tahun 1964 jo. PP No. 17 & 18 Tahun 1965',
            default => 'UU No. 34 Tahun 1964 jo. PP No. 18 Tahun 1965',
        };

        $displayBenefits = $coverageType === 'unknown'
            ? collect($comparison['road_traffic'] ?? [])
            : $benefits;

        $needsJdihVerification = $displayBenefits->contains(fn ($b) => (bool) $b->needs_verification)
            || (bool) ($deadlineRule?->needs_verification ?? true);
        $latestVerifiedAt = $displayBenefits->pluck('verified_at')
            ->push($deadlineRule?->verified_at)
            ->filter()
            ->max();
        $verifiedDateText = $latestVerifiedAt
            ? \Illuminate\Support\Carbon::parse($latestVerifiedAt)->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y')
            : null;
        $sourceLabel = \App\Models\Regulation::sourceLabelsFromUrls(
            $displayBenefits->map(fn ($b) => $b->regulation?->source_url)
                ->push($deadlineRule?->regulation?->source_url)
                ->all()
        );
    @endphp

    <!-- Lembar A4 794px (Figma 06c-Panduan-Cetak-A4 / 141:137) -->
    <main class="max-w-[794px] mx-auto bg-white p-6 sm:p-10 flex flex-col gap-3 shadow-xs border border-[#E2E8F0] print:shadow-none print:border-none print:p-0 print:max-w-none">
        <!-- Bilah Aksi Non-Cetak (Figma 430:2941) -->
        <div class="flex flex-wrap items-center justify-between gap-3 pb-1 print:hidden">
            <a
                href="{{ $backUrl }}"
                class="inline-flex items-center h-11 px-3.5 rounded-[8px] bg-[#F8FAFC] border border-[#64748B] hover:bg-[#EFF6FF] text-[13px] font-semibold text-[#0B4F8A] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
            >
                ← Kembali ke Hasil Panduan
            </a>

            <button
                type="button"
                onclick="window.print()"
                class="inline-flex items-center h-11 px-4 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[13px] font-semibold text-white transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
            >
                Cetak Berkas (A4)
            </button>
        </div>

        <!-- Judul dan Referensi (Figma 141:138) -->
        <header class="border-b-2 border-[#0B4F8A] pb-2.5 flex items-center justify-between gap-4">
            <h1 class="font-bold text-[22px] leading-[25px] text-[#0B4F8A]">
                Panduan persyaratan<br>santunan (simulasi)
            </h1>
            <div class="text-[11px] leading-[16px] text-[#475569] text-right shrink-0">
                <p>Ref: {{ $referenceCode }}</p>
                <p>{{ $printedAtWib }}</p>
            </div>
        </header>

        <!-- Catatan Dokumen Simulasi (Figma 441:2999) -->
        <section class="bg-white border border-[#0B4F8A] border-l-4 rounded-[8px] px-5 py-3.5 flex flex-col gap-1.5">
            <p class="font-bold text-[15px] leading-[20px] text-[#0F172A]">
                Simulasi riset akademis — bukan keputusan klaim resmi
            </p>
            <p class="text-[14px] leading-[20px] text-[#475569]">
                Silakan cetak panduan ini untuk memeriksa kelengkapan berkas sebelum datang ke kantor cabang.
            </p>
        </section>

        <!-- Informasi Sebelum Mengajukan (Figma 196:18) -->
        <section class="bg-white border border-[#0B4F8A] border-l-4 rounded-[4px] px-4 py-2.5 flex flex-col gap-1">
            <p class="font-bold text-[14px] leading-[20px] text-[#1E293B]">
                Yang perlu Anda ketahui
            </p>
            <p class="text-[13px] leading-[18px] text-[#475569]">
                Panduan ini berisi informasi awal dan simulasi persyaratan. Penetapan hak serta persetujuan klaim tetap menjadi kewenangan pejabat penilai PT Jasa Raharja (Persero).
            </p>
        </section>

        <!-- Tabel Ringkasan Pengajuan (Figma 141:144) -->
        <section class="bg-white border border-[#E2E8F0] rounded-[4px] overflow-hidden flex flex-col text-[12px] leading-[16px] text-[#1E293B]">
            <div class="bg-[#F8FAFC] px-3.5 py-2.5 flex flex-col sm:flex-row gap-1 sm:gap-3">
                <span class="sm:w-[206px] font-bold shrink-0">Kategori peristiwa</span>
                <span class="flex-1">{{ $categorySummary }}</span>
            </div>

            <div class="bg-white px-3.5 py-2.5 flex flex-col sm:flex-row gap-1 sm:gap-3 items-start">
                <span class="sm:w-[206px] font-bold shrink-0">Dasar regulasi</span>
                <div class="flex-1 flex flex-col gap-1.5 items-start">
                    <span>{{ $regulationText }}</span>
                    @if ($needsJdihVerification)
                        <span class="inline-flex items-center min-h-6 px-2.5 py-0.5 rounded-[6px] bg-[#FEF3C7] border border-[#D97706] text-[12px] font-semibold text-[#92400E]">
                            Sedang diverifikasi terhadap sumber resmi (JDIH)
                        </span>
                    @else
                        <span class="inline-flex items-center min-h-6 px-2.5 py-0.5 rounded-[6px] bg-[#ECFDF5] border border-[#059669] text-[12px] font-semibold text-[#065F46]">
                            Terverifikasi terhadap sumber resmi {{ $sourceLabel }}{{ $verifiedDateText ? ' (' . $verifiedDateText . ')' : '' }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="bg-[#F8FAFC] px-3.5 py-2.5 flex flex-col sm:flex-row gap-1 sm:gap-3">
                <span class="sm:w-[206px] font-bold shrink-0">Batas waktu pengajuan</span>
                <span class="flex-1">Maksimal {{ $deadlineMonths }} bulan sejak tanggal kecelakaan</span>
            </div>

            <div class="bg-white px-3.5 py-2.5 flex flex-col sm:flex-row gap-1 sm:gap-3 items-start">
                <span class="sm:w-[206px] font-bold shrink-0">Estimasi nilai santunan</span>
                <div class="flex-1 space-y-0.5">
                    @forelse ($displayBenefits as $benefit)
                        <p>
                            {{ $benefit->name }}:
                            <strong class="font-semibold">Rp{{ number_format($benefit->amount, 0, ',', '.') }}</strong>
                        </p>
                    @empty
                        <p>Mengikuti verifikasi petugas sesuai ketentuan peraturan yang berlaku.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Daftar Periksa Berkas (Figma 304:2979) -->
        <section class="flex flex-col gap-1.5 pt-1 text-[#1E293B]">
            <h2 class="font-bold text-[15px] leading-[22px]">
                Berkas yang perlu Anda bawa
            </h2>
            <ul class="flex flex-col gap-1.5">
                @foreach ($documents as $doc)
                    <li class="text-[13px] leading-[21px]">
                        <span class="font-mono mr-2">[&nbsp;&nbsp;]</span>{{ $doc->name }}
                    </li>
                @endforeach
            </ul>
        </section>

        <!-- Blok Tanda Tangan dan Verifikasi (Figma 141:164) -->
        <section class="grid grid-cols-2 gap-8 pt-6">
            <div class="flex flex-col">
                <p class="font-bold text-[12px] leading-[18px] text-[#1E293B]">
                    Pemohon / keluarga
                </p>
                <div class="h-[54px]"></div>
                <p class="text-[12px] leading-[18px] text-[#475569]">
                    Nama: ........................................
                </p>
            </div>
            <div class="flex flex-col">
                <p class="font-bold text-[12px] leading-[18px] text-[#1E293B]">
                    Petugas verifikasi kantor cabang
                </p>
                <div class="h-[54px]"></div>
                <p class="text-[12px] leading-[18px] text-[#475569]">
                    NIP: ............................................
                </p>
            </div>
        </section>
    </main>
</body>
</html>
