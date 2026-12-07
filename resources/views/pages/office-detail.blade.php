@php
    $hasConfirmedHours = $office->hours_source !== null
        && $office->hours_source !== \App\Enums\OfficeHoursSource::Unknown
        && $office->hours->isNotEmpty();

    $canShowOpenClosedBadge = in_array(
        $office->hours_source,
        [\App\Enums\OfficeHoursSource::Official, \App\Enums\OfficeHoursSource::Phone],
        true,
    );

    $dayOrder = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 0 => 'Minggu / hari libur'];
    $hoursByDay = $office->hours->keyBy('day_of_week');

    $hoursVerifiedText = $office->hours_verified_at
        ? $office->hours_verified_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j F Y')
        : null;

    $officeVerifiedText = $office->verified_at
        ? $office->verified_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y')
        : null;

    $mapsUrl = null;
    if (filled($office->maps_url) && str_starts_with((string) $office->maps_url, 'https://')) {
        $isPlaceholderCid = preg_match('/\?cid=[a-zA-Z_-]+$/', (string) $office->maps_url) === 1;
        if (! $isPlaceholderCid) {
            $mapsUrl = $office->maps_url;
        }
    }
@endphp

<x-app-layout :title="$office->name">
    <div class="bg-[#F8FAFC]">
        <div class="max-w-[1280px] mx-auto px-5 sm:px-6 lg:px-12 py-6 lg:pt-8 lg:pb-10 flex flex-col gap-4 lg:gap-5">
            <!-- Tautan Kembali ke Direktori (Figma 100:2 Desktop & 417:2991 Mobile) -->
            <div>
                <a
                    href="{{ route('public.offices') }}"
                    class="inline-flex items-center min-h-11 py-1 text-[13px] lg:text-[14px] font-medium lg:font-semibold text-[#0B4F8A] hover:underline rounded-[6px] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                >
                    ← Kembali ke direktori kantor cabang
                </a>
            </div>

            <!-- Tajuk & Wilayah Layanan Kantor -->
            <div class="flex flex-col gap-2">
                <h1 class="font-bold text-[24px] leading-[30px] text-[#1E293B] lg:text-[32px] lg:leading-[40px] lg:text-[#0B4F8A]">
                    {{ $office->name }}
                </h1>
                <p class="text-[14px] leading-[21px] lg:text-[16px] lg:leading-[24px] text-[#475569]">
                    {{ $office->type->label() }}
                    @if (filled($office->service_area))
                        <span aria-hidden="true"> • </span>Melayani {{ $office->service_area }}
                    @else
                        <span aria-hidden="true"> • </span>{{ $office->city }}, {{ $office->province }}
                    @endif
                </p>
            </div>

            <!-- Grid 2 Kartu Sejajar 50/50 (Figma 58:226 & 234:2730) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                <!-- Kartu Kiri: Kontak dan Lokasi -->
                <section
                    aria-labelledby="kontak-lokasi-heading"
                    class="bg-white border border-[#E2E8F0] rounded-[12px] p-5 lg:px-7 lg:py-6 flex flex-col justify-between gap-5"
                >
                    <div class="flex flex-col gap-4">
                        <h2 id="kontak-lokasi-heading" class="text-[17px] lg:text-[20px] font-bold leading-[24px] lg:leading-[28px] text-[#0F172A]">
                            Kontak dan lokasi
                        </h2>

                        <div class="text-[14px] lg:text-[16px] leading-[21px] lg:leading-[24px] text-[#334155]">
                            <p class="font-bold lg:font-normal text-[#0F172A] lg:text-[#334155]">Alamat</p>
                            <p>
                                {{ $office->address }}@if (filled($office->postal_code) && ! str_contains((string) $office->address, (string) $office->postal_code)), {{ $office->postal_code }}@endif
                            </p>
                        </div>

                        @if (filled($office->phone))
                            <p class="text-[14px] lg:text-[16px] leading-[21px] lg:leading-[24px] text-[#334155]">
                                <span class="font-bold lg:font-normal text-[#0F172A] lg:text-[#334155]">Telepon:</span>
                                <a href="tel:{{ $office->phone }}" class="text-[#0B4F8A] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-xs">
                                    {{ $office->phone }}
                                </a>
                            </p>
                        @endif

                        @if (filled($office->email))
                            <p class="text-[14px] lg:text-[16px] leading-[21px] lg:leading-[24px] text-[#334155]">
                                <span class="font-bold lg:font-normal text-[#0F172A] lg:text-[#334155]">Email:</span>
                                <a href="mailto:{{ $office->email }}" class="text-[#0B4F8A] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-xs">
                                    {{ $office->email }}
                                </a>
                            </p>
                        @endif

                        @if ($mapsUrl)
                            <div>
                                <a
                                    href="{{ $mapsUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 text-[14px] font-semibold text-[#0B4F8A] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-xs"
                                >
                                    <span>Buka lokasi di Google Maps</span>
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                    </svg>
                                </a>
                            </div>
                        @endif

                        @if ($officeVerifiedText)
                            <p class="text-[14px] leading-[22px] text-[#166534]">
                                Informasi kantor telah diverifikasi pada {{ $officeVerifiedText }}.
                            </p>
                        @else
                            <p class="text-[13px] leading-[20px] text-[#92400E]">
                                Data kantor ini belum terverifikasi ulang. Hubungi kantor terkait untuk memastikan informasi terbaru.
                            </p>
                        @endif
                    </div>

                    <div class="pt-1">
                        <a
                            href="{{ route('public.consultation.form', ['office' => $office->id]) }}"
                            class="inline-flex items-center justify-center w-full lg:w-[256px] h-12 px-6 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[14px] lg:text-[15px] font-bold text-white transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                        >
                            Konsultasi di kantor ini →
                        </a>
                    </div>
                </section>

                <!-- Kartu Kanan: Jam Layanan Tatap Muka (03) atau Tanpa Jam (03b) -->
                <section
                    aria-labelledby="jam-layanan-heading"
                    class="bg-white border border-[#E2E8F0] rounded-[12px] p-5 lg:px-7 lg:py-6 flex flex-col gap-3"
                >
                    @if ($hasConfirmedHours)
                        <h2 id="jam-layanan-heading" class="text-[17px] lg:text-[20px] font-bold leading-[24px] lg:leading-[28px] text-[#0F172A]">
                            Jam layanan tatap muka
                        </h2>

                        <div class="text-[13px] lg:text-[14px] leading-[20px] text-[#475569]">
                            <p>
                                Jam layanan menurut {{ $currentStatus['source_label'] }}@if ($hoursVerifiedText) per {{ $hoursVerifiedText }}@endif.
                            </p>
                            <p>Sebelum berkunjung, hubungi kantor untuk memastikan jadwal.</p>
                        </div>

                        <div class="flex flex-col divide-y divide-[#F1F5F9] pt-1">
                            @foreach ($dayOrder as $dayNumber => $dayLabel)
                                @php
                                    $hour = $hoursByDay->get($dayNumber);
                                    $isClosedDay = $hour === null || $hour->is_closed || ! $hour->open_time || ! $hour->close_time;
                                    $timeRange = $isClosedDay
                                        ? '—'
                                        : substr((string) $hour->open_time, 0, 5).'–'.substr((string) $hour->close_time, 0, 5).' WIB';
                                @endphp
                                <div class="grid grid-cols-3 items-center py-1.5 text-[14px] leading-[24px]">
                                    <span class="font-medium text-[#334155]">{{ $dayLabel }}</span>
                                    <span class="text-center text-[#475569]">{{ $timeRange }}</span>
                                    <span class="text-right font-bold {{ ! $canShowOpenClosedBadge ? 'text-[#64748B]' : ($isClosedDay ? 'text-[#64748B]' : 'text-[#166534]') }}">
                                        @if ($canShowOpenClosedBadge)
                                            {{ $isClosedDay ? 'Tutup' : 'Buka' }}
                                        @else
                                            <span class="font-normal text-[12px]">Cek kantor</span>
                                        @endif
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- State 03b-Detail-Kantor-Tanpa-Jam (Figma 234:2722 Desktop & 234:2800 Mobile) -->
                        <h2 id="jam-layanan-heading" class="text-[17px] lg:text-[18px] font-bold leading-[24px] text-[#0F172A]">
                            Layanan tatap muka
                        </h2>

                        <div class="bg-[#FFFBEB] border border-[#D97706] border-l-4 rounded-[8px] px-5 py-3.5 flex flex-col gap-1.5">
                            <p class="text-[15px] font-bold leading-[22px] text-[#0F172A]">
                                Jam layanan sedang diperbarui. Sebelum berkunjung, silakan hubungi kantor cabang terkait untuk mengecek jadwal layanan atau gunakan formulir konsultasi daring.
                            </p>
                            <p class="text-[14px] font-normal leading-[20px] text-[#475569]">
                                Informasi ini menjadi panduan awal, bukan persetujuan klaim resmi.
                            </p>
                        </div>
                    @endif
                </section>
            </div>

            <!-- Daftar Kantor Pelayanan Bawahan (bila ada) -->
            @if ($office->children->isNotEmpty())
                <section class="bg-white border border-[#E2E8F0] rounded-[12px] p-5 lg:px-7 lg:py-6 flex flex-col gap-4">
                    <h2 class="text-[18px] font-bold text-[#0F172A]">
                        Kantor pelayanan di wilayah ini
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($office->children as $child)
                            <x-office-card :office="$child" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
