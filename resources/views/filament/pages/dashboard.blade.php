<x-filament-panels::page>
    @php
        $data = $this->getDashboardData();
        $periodOptions = $this->getPeriodOptions();
    @endphp

    {{-- Layar 15: Admin Dasbor (Figma 70:120 — Desktop 1280px, agregat tanpa PII) --}}
    <div class="flex flex-col gap-6">
        {{-- Header & Pemilih Periode (Figma 70:146) --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="text-[26px] font-bold leading-tight text-[#0B4F8A]">
                    Dasbor Kinerja &amp; Pemenuhan SLA Layanan Cabang
                </h1>
                <p class="text-[16px] leading-snug text-[#475569]">
                    {{ $data['scope_subtitle'] }}
                </p>
            </div>

            <div class="inline-flex items-center gap-2 rounded-[6px] border border-[#CBD5E1] bg-white px-3.5 py-2 text-[14px]">
                <label for="dashboard-period-select" class="font-semibold text-[#0F172A] whitespace-nowrap">
                    Periode:
                </label>
                <select
                    id="dashboard-period-select"
                    wire:model.live="selectedPeriod"
                    aria-label="Pilih periode statistik dasbor"
                    class="border-0 bg-transparent pr-6 text-[14px] font-semibold text-[#0F172A] focus:outline-none focus:ring-0"
                >
                    @foreach ($periodOptions as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- 4 Kartu KPI Agregat (Figma 70:153) --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {{-- KPI 1: Total Konsultasi Masuk --}}
            <article class="flex min-h-[110px] flex-col justify-between gap-1.5 rounded-[8px] border border-[#CBD5E1] bg-white px-5 py-[18px]">
                <p class="text-[14px] font-medium text-[#475569]">Total Konsultasi Masuk</p>
                <p class="text-[26px] font-bold leading-tight text-[#0F172A]">{{ $data['total_tickets'] }} Tiket</p>
                <div class="flex flex-wrap items-center gap-2 text-[14px]">
                    <span @class([
                        'font-bold',
                        'text-[#14532D]' => $data['total_delta_tone'] === 'positive',
                        'text-[#991B1B]' => $data['total_delta_tone'] === 'negative',
                        'text-[#475569]' => $data['total_delta_tone'] === 'neutral',
                    ])>{{ $data['total_delta_label'] }}</span>
                    <span class="text-[#475569]">{{ $data['total_delta_suffix'] }}</span>
                </div>
            </article>

            {{-- KPI 2: Rata-rata Respon Awal --}}
            <article class="flex min-h-[110px] flex-col justify-between gap-1.5 rounded-[8px] border border-[#CBD5E1] bg-white px-5 py-[18px]">
                <p class="text-[14px] font-medium text-[#475569]">Rata-rata Respon Awal</p>
                <p class="text-[26px] font-bold leading-tight text-[#0F172A]">{{ $data['avg_response_value'] }}</p>
                <div class="flex flex-wrap items-center gap-2 text-[14px]">
                    <span @class([
                        'font-bold',
                        'text-[#14532D]' => $data['avg_response_tone'] === 'positive',
                        'text-[#0B4F8A]' => $data['avg_response_tone'] === 'primary',
                        'text-[#991B1B]' => $data['avg_response_tone'] === 'negative',
                        'text-[#475569]' => $data['avg_response_tone'] === 'neutral',
                    ])>{{ $data['avg_response_status'] }}</span>
                    <span class="text-[#475569]">Target ≤ {{ $data['target_days'] }} hari kerja</span>
                </div>
            </article>

            {{-- KPI 3: Kepatuhan Batas SLA --}}
            <article class="flex min-h-[110px] flex-col justify-between gap-1.5 rounded-[8px] border border-[#CBD5E1] bg-white px-5 py-[18px]">
                <p class="text-[14px] font-medium text-[#475569]">Kepatuhan Batas SLA</p>
                <p class="text-[26px] font-bold leading-tight text-[#0F172A]">{{ $data['sla_compliance_value'] }}</p>
                <div class="flex flex-wrap items-center gap-2 text-[14px]">
                    <span @class([
                        'font-bold',
                        'text-[#0B4F8A]' => $data['sla_compliance_tone'] === 'primary',
                        'text-[#92400E]' => $data['sla_compliance_tone'] === 'warning',
                        'text-[#475569]' => $data['sla_compliance_tone'] === 'neutral',
                    ])>{{ $data['sla_compliance_status'] }}</span>
                    <span class="text-[#475569]">Standar Layanan</span>
                </div>
            </article>

            {{-- KPI 4: Indeks Kepuasan Pemohon --}}
            <article class="flex min-h-[110px] flex-col justify-between gap-1.5 rounded-[8px] border border-[#CBD5E1] bg-white px-5 py-[18px]">
                <p class="text-[14px] font-medium text-[#475569]">Indeks Kepuasan Pemohon</p>
                <p class="text-[26px] font-bold leading-tight text-[#0F172A]">{{ $data['satisfaction_value'] }}</p>
                <div class="flex flex-wrap items-center gap-2 text-[14px]">
                    @if ($data['satisfaction_delta_label'] !== '')
                        <span @class([
                            'font-bold',
                            'text-[#14532D]' => $data['satisfaction_delta_tone'] === 'positive',
                            'text-[#991B1B]' => $data['satisfaction_delta_tone'] === 'negative',
                            'text-[#475569]' => $data['satisfaction_delta_tone'] === 'neutral',
                        ])>{{ $data['satisfaction_delta_label'] }}</span>
                    @endif
                    <span class="text-[#475569]">{{ $data['satisfaction_count'] }} ulasan</span>
                </div>
            </article>
        </div>

        {{-- 2 Kartu Distribusi Topik & Waktu Respon per Hari Kerja (Figma 70:178) --}}
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            {{-- Kiri: Distribusi Topik Konsultasi Pemohon (Figma 70:179) --}}
            <section class="flex flex-col gap-4 rounded-[8px] border border-[#CBD5E1] bg-white px-6 py-5">
                <div class="flex flex-col gap-1">
                    <h2 class="text-[16px] font-bold text-[#0F172A]">
                        Distribusi Topik Konsultasi Pemohon
                    </h2>
                    <p class="text-[15px] text-[#475569]">
                        Persentase pertanyaan yang masuk berdasarkan kategori layanan.
                    </p>
                </div>

                <div class="flex flex-col gap-4">
                    @foreach ($data['topic_distribution'] as $topicItem)
                        <div class="flex flex-col gap-1.5">
                            <div class="flex items-center justify-between gap-3 text-[14px]">
                                <span class="font-medium text-[#0F172A]">{{ $topicItem['label'] }}</span>
                                <span class="font-bold text-[#475569] whitespace-nowrap">
                                    {{ $topicItem['count'] }} tiket ({{ $topicItem['percentage'] }}%)
                                </span>
                            </div>
                            <div class="h-[12px] w-full overflow-hidden rounded-[4px] bg-[#F1F5F9]">
                                <div
                                    class="h-[12px] rounded-[4px] bg-[#0B4F8A] transition-all"
                                    style="width: {{ $topicItem['percentage'] }}%"
                                ></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Kanan: Waktu Respon Rata-rata per Hari Kerja (Figma 70:206) --}}
            <section class="flex flex-col gap-4 rounded-[8px] border border-[#CBD5E1] bg-white px-6 py-5">
                <div class="flex flex-col gap-1">
                    <h2 class="text-[16px] font-bold text-[#0F172A]">
                        Waktu Respon Rata-rata per Hari Kerja
                    </h2>
                    <p class="text-[15px] text-[#475569]">
                        Evaluasi kecepatan tanggapan staf dibandingkan ambang batas SLA {{ $data['target_days'] }} hari kerja ({{ $data['target_hours'] }} jam kerja).
                    </p>
                </div>

                <div class="flex flex-col gap-3">
                    @foreach ($data['weekday_responses'] as $row)
                        <div class="flex min-h-[40px] items-center justify-between gap-3 rounded-[6px] bg-[#F8FAFC] px-3 py-2.5">
                            <span class="text-[14px] font-medium text-[#0F172A]">{{ $row['day'] }}</span>
                            <div class="flex items-center gap-3">
                                <span class="text-[14px] font-bold text-[#0F172A] whitespace-nowrap">{{ $row['value'] }}</span>
                                <span @class([
                                    'inline-flex items-center rounded-[4px] px-2 py-0.5 text-[13px] font-bold whitespace-nowrap',
                                    'bg-[#F0FDF4] text-[#14532D]' => $row['tone'] === 'positive',
                                    'bg-[#FEF2F2] text-[#991B1B]' => $row['tone'] === 'negative',
                                    'bg-[#F1F5F9] text-[#475569]' => $row['tone'] === 'neutral',
                                ])>{{ $row['badge'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</x-filament-panels::page>
