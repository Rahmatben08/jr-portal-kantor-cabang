@php
    $allBenefits = $benefitsRoad->concat($benefitsPub)->keyBy('code');
    $formatRupiah = static fn (?int $amount): string => $amount !== null
        ? 'Rp'.number_format($amount, 0, ',', '.')
        : '—';
    $formatJuta = static fn (?int $amount): string => $amount !== null
        ? 'Rp'.number_format($amount / 1_000_000, 0, ',', '.').' juta'
        : '—';

    $deathAmount = $allBenefits->get('DEATH_ROAD')?->amount;
    $medicalRoadAmount = $allBenefits->get('MEDICAL_ROAD')?->amount;
    $medicalAirAmount = $allBenefits->get('MEDICAL_PUB_AIR')?->amount;
    $disabilityAmount = $allBenefits->get('PERM_DISABILITY_ROAD')?->amount;
    $burialAmount = $allBenefits->get('BURIAL_ROAD')?->amount;
    $firstAidAmount = $allBenefits->get('FIRST_AID_ROAD')?->amount;
    $ambulanceAmount = $allBenefits->get('AMBULANCE_ROAD')?->amount;
    $claimRulesCollection = isset($claimRules) ? $claimRules : collect();
    $pubExpirationRule = $claimRulesCollection->get('EXPIRATION_LIMIT_PUB');
    $pubExpirationText = $pubExpirationRule?->value_number !== null
        ? $pubExpirationRule->value_number.' '.strtolower($pubExpirationRule->value_unit?->label() ?? 'bulan')
        : null;

    $evidencedCodes = ['PMK-15-2017', 'PMK-16-2017', 'PP-17-1965', 'PP-18-1965'];
    $evidencedRegulations = $regulations->filter(static fn ($reg): bool => in_array($reg->code, $evidencedCodes, true));
    $uu33 = $regulations->firstWhere('code', 'UU-33-1964');
    $uu34 = $regulations->firstWhere('code', 'UU-34-1964');
    $uu33Unverified = $uu33 === null || (bool) $uu33->needs_verification || blank($uu33->verified_at);
    $uu34Unverified = $uu34 === null || (bool) $uu34->needs_verification || blank($uu34->verified_at);

    $hasUnverified = $evidencedRegulations->contains('needs_verification', true)
        || $evidencedRegulations->contains(static fn ($reg): bool => blank($reg->verified_at))
        || $allBenefits->contains('needs_verification', true)
        || $claimRulesCollection->contains('needs_verification', true);
    $latestVerifiedAt = $evidencedRegulations->pluck('verified_at')->filter()->max();
    $verifiedDateText = $latestVerifiedAt
        ? \Illuminate\Support\Carbon::parse($latestVerifiedAt)->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y')
        : null;
    $sourceLabel = \App\Models\Regulation::sourceLabelsFromUrls($evidencedRegulations->pluck('source_url')->all());
    $pmk15Url = $regulations->firstWhere('code', 'PMK-15-2017')?->source_url;
    $jdihUrl = filled($pmk15Url)
        ? $pmk15Url
        : $regulations->first(static fn ($reg): bool => filled($reg->source_url))?->source_url;
@endphp

<x-app-layout title="Dasar Hukum Layanan Jasa Raharja">
    <div class="bg-white lg:bg-[#F8FAFC]">
        <div class="max-w-[1280px] mx-auto px-5 lg:px-12 py-6 lg:py-10 flex flex-col gap-4 lg:gap-5">
            {{-- Tajuk & Pengantar (Figma 72:2 Desktop & 154:27 Mobile) --}}
            <h1 class="font-bold text-[20px] leading-[26px] text-[#1E293B] lg:text-[32px] lg:leading-[40px] lg:text-[#0B4F8A]">
                <span class="lg:hidden">Dasar hukum &amp; regulasi</span>
                <span class="hidden lg:inline">Dasar hukum layanan Jasa Raharja</span>
            </h1>

            <p class="lg:hidden text-[14px] leading-[20px] text-[#64748B]">
                Kenali aturan yang menjadi dasar perlindungan kecelakaan dari PT Jasa Raharja.
            </p>
            <p class="hidden lg:block text-[17px] leading-[26px] text-[#475569]">
                Kenali aturan yang mendasari perlindungan penumpang dan korban kecelakaan lalu lintas jalan.
            </p>

            {{-- Kotak Panduan Awal (Figma 196:12 Desktop & 196:15 Mobile) --}}
            <section class="bg-[#EFF6FF] border border-[#CBD5E1] rounded-[10px] lg:rounded-[12px] p-3.5 lg:px-6 lg:py-5 flex flex-col gap-2 lg:gap-1.5">
                <h2 class="font-bold text-[13px] leading-[19px] text-[#1E293B] lg:text-[16px] lg:leading-[24px] lg:text-[#0F172A]">
                    Panduan awal, bukan keputusan klaim
                </h2>
                <p class="lg:hidden text-[13px] leading-[19px] text-[#334155]">
                    Informasi dan simulasi persyaratan di sini membantu Anda memahami langkah awal. Penetapan hak dan persetujuan klaim tetap menjadi kewenangan pejabat penilai PT Jasa Raharja (Persero).
                </p>
                <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569]">
                    Informasi dan simulasi persyaratan di portal ini membantu Anda memahami proses klaim. Penetapan hak dan persetujuan klaim tetap menjadi kewenangan pejabat penilai PT Jasa Raharja (Persero).
                </p>
            </section>

            {{-- Status Verifikasi Sumber (Figma 72:29 Desktop & 154:11 Mobile) --}}
            @if ($hasUnverified)
                <div class="lg:hidden inline-flex items-start self-start bg-[#FFFBEB] border border-[#FDE68A] rounded-[6px] px-2.5 py-2">
                    <p class="font-bold text-[12px] leading-[18px] text-[#92400E]">
                        Sedang diverifikasi ke sumber resmi (JDIH)
                    </p>
                </div>

                <section class="hidden lg:flex bg-[#FFFBEB] border border-[#FEF3C7] rounded-[12px] px-6 py-5 flex-col gap-1">
                    <h2 class="font-bold text-[16px] leading-[24px] text-[#78350F]">
                        Verifikasi sumber masih berlangsung
                    </h2>
                    <p class="text-[16px] leading-[24px] text-[#665638]">
                        Ringkasan di bawah ini sedang dicocokkan dengan sumber resmi. Rujukan: jdih.jasaraharja.co.id.
                    </p>
                </section>
            @else
                <div class="inline-flex items-center self-start bg-[#ECFDF5] border border-[#059669] rounded-[6px] px-3 py-1.5">
                    <p class="font-semibold text-[12px] leading-[18px] text-[#065F46]">
                        Terverifikasi terhadap sumber resmi {{ $sourceLabel }}{{ $verifiedDateText ? ' (' . $verifiedDateText . ')' : '' }} untuk PMK 15/16 dan PP 17/18
                    </p>
                </div>
            @endif

            {{-- Kartu 1: UU No. 33 Tahun 1964 (Figma 72:33 Desktop & 154:13 Mobile) --}}
            <article class="bg-white border border-[#E2E8F0] rounded-[10px] lg:rounded-[12px] p-4 lg:px-7 lg:py-6 flex flex-col gap-2 lg:gap-3.5">
                <div class="lg:hidden flex flex-col gap-2">
                    <h2 class="font-bold text-[16px] leading-[22px] text-[#1E293B]">
                        UU No. 33 Tahun 1964
                    </h2>
                    <p class="font-semibold text-[14px] leading-[20px] text-[#016DB7]">
                        Dana Pertanggungan Wajib Kecelakaan Penumpang
                    </p>
                    <p class="text-[14px] leading-[20px] text-[#334155]">
                        Melindungi penumpang sah angkutan umum darat, laut, danau, sungai, dan udara, sejak naik hingga tiba di tujuan yang sah.
                    </p>
                    @if ($uu33Unverified)
                        <p class="text-[12px] leading-[18px] text-[#64748B]">
                            Rujukan dasar; belum dicocokkan dengan salinan resmi.
                        </p>
                    @endif
                </div>

                <div class="hidden lg:flex flex-col gap-3.5">
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="font-bold text-[20px] leading-[28px] text-[#0F172A]">
                            Undang-Undang Dana Pertanggungan Wajib Kecelakaan Penumpang
                        </h2>
                        <span class="bg-[#F1F5F9] px-3 py-1.5 rounded-[6px] font-bold text-[14px] leading-[20px] text-[#0B4F8A] whitespace-nowrap shrink-0">
                            UU No. 33 Tahun 1964
                        </span>
                    </div>
                    <p class="text-[16px] leading-[24px] text-[#475569]">
                        Mengatur jaminan bagi penumpang sah angkutan umum darat, laut, danau, sungai, dan udara, sejak naik hingga tiba di pelabuhan atau tujuan yang sah.
                    </p>
                    @if ($uu33Unverified)
                        <p class="text-[13px] leading-[20px] text-[#64748B]">
                            Rujukan dasar; belum dicocokkan dengan salinan resmi.
                        </p>
                    @endif
                    <ul class="flex flex-col gap-2 text-[16px] leading-[24px]">
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[#0B4F8A]" aria-hidden="true">•</span>
                            <span class="font-medium text-[#0F172A]">Santunan diberikan untuk korban luka-luka, cacat tetap, atau meninggal dunia melalui ahli waris yang sah.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[#0B4F8A]" aria-hidden="true">•</span>
                            <span class="font-medium text-[#0F172A]">Iuran Wajib (IW) dibayarkan bersamaan dengan pembelian tiket resmi angkutan umum.</span>
                        </li>
                        @if ($pubExpirationText !== null)
                            <li class="flex items-start gap-2.5">
                                <span class="font-bold text-[#0B4F8A]" aria-hidden="true">•</span>
                                <span class="font-medium text-[#0F172A]">Berkas santunan diajukan paling lambat {{ $pubExpirationText }} setelah kecelakaan ({{ $pubExpirationRule->regulation?->number ? 'PP No. '.$pubExpirationRule->regulation->number : 'PP No. 17 Tahun 1965' }}).</span>
                            </li>
                        @endif
                    </ul>
                </div>
            </article>

            {{-- Kartu 2: UU No. 34 Tahun 1964 (Figma 72:49 Desktop & 154:17 Mobile) --}}
            <article class="bg-white border border-[#E2E8F0] rounded-[10px] lg:rounded-[12px] p-4 lg:px-7 lg:py-6 flex flex-col gap-2 lg:gap-3.5">
                <div class="lg:hidden flex flex-col gap-2">
                    <h2 class="font-bold text-[16px] leading-[22px] text-[#1E293B]">
                        UU No. 34 Tahun 1964
                    </h2>
                    <p class="font-semibold text-[14px] leading-[20px] text-[#016DB7]">
                        Dana Kecelakaan Lalu Lintas Jalan
                    </p>
                    <p class="text-[14px] leading-[20px] text-[#334155]">
                        Memberikan santunan bagi pihak ketiga yang menjadi korban kecelakaan akibat kendaraan bermotor lain. Tidak mencakup kecelakaan tunggal kendaraan pribadi.
                    </p>
                    @if ($uu34Unverified)
                        <p class="text-[12px] leading-[18px] text-[#64748B]">
                            Rujukan dasar; belum dicocokkan dengan salinan resmi.
                        </p>
                    @endif
                </div>

                <div class="hidden lg:flex flex-col gap-3.5">
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="font-bold text-[20px] leading-[28px] text-[#0F172A]">
                            Undang-Undang Dana Kecelakaan Lalu Lintas Jalan
                        </h2>
                        <span class="bg-[#F1F5F9] px-3 py-1.5 rounded-[6px] font-bold text-[14px] leading-[20px] text-[#0B4F8A] whitespace-nowrap shrink-0">
                            UU No. 34 Tahun 1964
                        </span>
                    </div>
                    <p class="text-[16px] leading-[24px] text-[#475569]">
                        Mengatur jaminan bagi pihak ketiga di luar kendaraan bermotor penyebab kecelakaan lalu lintas ganda, termasuk pejalan kaki dan pengendara lain yang tertabrak.
                    </p>
                    @if ($uu34Unverified)
                        <p class="text-[13px] leading-[20px] text-[#64748B]">
                            Rujukan dasar; belum dicocokkan dengan salinan resmi.
                        </p>
                    @endif
                    <ul class="flex flex-col gap-2 text-[16px] leading-[24px]">
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[#0B4F8A]" aria-hidden="true">•</span>
                            <span class="font-medium text-[#0F172A]">SWDKLLJ (Sumbangan Wajib Dana Kecelakaan Lalu Lintas Jalan) dibayar bersama PKB tahunan di Samsat.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[#0B4F8A]" aria-hidden="true">•</span>
                            <span class="font-medium text-[#0F172A]">Perlindungan mencakup kecelakaan antar kendaraan bermotor atau kendaraan yang menabrak pejalan kaki.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[#0B4F8A]" aria-hidden="true">•</span>
                            <span class="font-medium text-[#0F172A]">Perlu diketahui: kecelakaan tunggal kendaraan pribadi umumnya berada di luar lingkup perlindungan UU No. 34/1964.</span>
                        </li>
                    </ul>
                </div>
            </article>

            {{-- Kartu 3: PMK No. 15 & 16 / PMK.010 / 2017 (Figma 72:65 Desktop & 154:21 Mobile) --}}
            <article class="bg-white border border-[#E2E8F0] rounded-[10px] lg:rounded-[12px] p-4 lg:px-7 lg:py-6 flex flex-col gap-2 lg:gap-3.5">
                <div class="lg:hidden flex flex-col gap-2">
                    <h2 class="font-bold text-[16px] leading-[22px] text-[#1E293B]">
                        PMK No. 15 &amp; 16/PMK.010/2017
                    </h2>
                    <p class="font-semibold text-[14px] leading-[20px] text-[#016DB7]">
                        Besaran santunan &amp; batas biaya perawatan
                    </p>
                    <p class="text-[14px] leading-[20px] text-[#334155]">
                        Mengatur santunan meninggal dunia {{ $formatJuta($deathAmount) }}, cacat tetap maksimal {{ $formatJuta($disabilityAmount) }}, serta penggantian biaya perawatan medis di rumah sakit {{ $formatJuta($medicalRoadAmount) }}.
                    </p>
                </div>

                <div class="hidden lg:flex flex-col gap-3.5">
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="font-bold text-[20px] leading-[28px] text-[#0F172A]">
                            Besaran santunan dan biaya perawatan
                        </h2>
                        <span class="bg-[#F1F5F9] px-3 py-1.5 rounded-[6px] font-bold text-[14px] leading-[20px] text-[#0B4F8A] whitespace-nowrap shrink-0">
                            PMK No. 15 &amp; 16 / PMK.010 / 2017
                        </span>
                    </div>
                    <p class="text-[16px] leading-[24px] text-[#475569]">
                        Mengatur batas maksimal santunan yang berlaku di seluruh Indonesia.
                    </p>
                    <ul class="flex flex-col gap-2 text-[16px] leading-[24px]">
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[#0B4F8A]" aria-hidden="true">•</span>
                            <span class="font-medium text-[#0F172A]">Meninggal dunia: {{ $formatRupiah($deathAmount) }}, diberikan kepada ahli waris yang sah.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[#0B4F8A]" aria-hidden="true">•</span>
                            <span class="font-medium text-[#0F172A]">Perawatan dan pengobatan luka-luka: maksimal {{ $formatRupiah($medicalRoadAmount) }} (darat/laut) atau {{ $formatRupiah($medicalAirAmount) }} (udara).</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[#0B4F8A]" aria-hidden="true">•</span>
                            <span class="font-medium text-[#0F172A]">Cacat tetap: maksimal {{ $formatRupiah($disabilityAmount) }}.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[#0B4F8A]" aria-hidden="true">•</span>
                            <span class="font-medium text-[#0F172A]">Biaya penguburan bagi korban tanpa ahli waris sah: {{ $formatRupiah($burialAmount) }}; P3K: {{ $formatRupiah($firstAidAmount) }}; ambulans: {{ $formatRupiah($ambulanceAmount) }}.</span>
                        </li>
                    </ul>
                </div>
            </article>

            @if (filled($jdihUrl))
                {{-- Tombol Mobile Sumber Resmi JDIH (Figma 154:25) --}}
                <a
                    href="{{ $jdihUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="lg:hidden w-full h-12 px-3 rounded-[8px] bg-white border border-[#016DB7] hover:bg-[#EFF6FF] font-bold text-[14px] leading-[20px] text-[#016DB7] flex items-center justify-center transition-colors"
                >
                    Lihat sumber resmi di JDIH →
                </a>
            @endif
        </div>
    </div>
</x-app-layout>
