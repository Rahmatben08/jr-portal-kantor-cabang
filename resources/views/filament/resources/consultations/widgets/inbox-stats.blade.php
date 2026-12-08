<x-filament-widgets::widget>
    {{-- 4 Kartu Ringkasan Tiket Kotak Masuk (Figma 69:100–124) --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex flex-col gap-1.5 rounded-[10px] border border-[#E2E8F0] bg-white px-4 py-3.5">
            <div class="flex h-6 items-center justify-between gap-2">
                <span class="text-[13px] font-medium leading-[20px] text-[#475569]">Tiket baru hari ini</span>
                <span class="inline-flex items-center justify-center rounded-[6px] bg-[#FEF2F2] px-2 py-0.5 text-[11px] font-bold leading-[16px] text-[#991B1B] whitespace-nowrap">
                    Perlu respons
                </span>
            </div>
            <p class="text-[24px] font-bold leading-[30px] text-[#0F172A]">{{ $newToday }} tiket</p>
        </div>

        <div class="flex flex-col gap-1.5 rounded-[10px] border border-[#E2E8F0] bg-white px-4 py-3.5">
            <div class="flex h-6 items-center justify-between gap-2">
                <span class="text-[13px] font-medium leading-[20px] text-[#475569]">Sedang ditangani</span>
                <span class="inline-flex items-center justify-center rounded-[6px] bg-[#EFF6FF] px-2 py-0.5 text-[11px] font-bold leading-[16px] text-[#016DB7] whitespace-nowrap">
                    Sesuai SLA
                </span>
            </div>
            <p class="text-[24px] font-bold leading-[30px] text-[#0F172A]">{{ $inProgressOnSla }} tiket</p>
        </div>

        <div class="flex flex-col gap-1.5 rounded-[10px] border border-[#E2E8F0] bg-white px-4 py-3.5">
            <div class="flex h-6 items-center justify-between gap-2">
                <span class="text-[13px] font-medium leading-[20px] text-[#475569]">Mendekati batas SLA</span>
                <span class="inline-flex items-center justify-center rounded-[6px] bg-[#FFFBEB] px-2 py-0.5 text-[11px] font-bold leading-[16px] text-[#92400E] whitespace-nowrap">
                    &lt; 2 jam
                </span>
            </div>
            <p class="text-[24px] font-bold leading-[30px] text-[#0F172A]">{{ $nearSlaCount }} tiket</p>
        </div>

        <div class="flex flex-col gap-1.5 rounded-[10px] border border-[#E2E8F0] bg-white px-4 py-3.5">
            <div class="flex h-6 items-center justify-between gap-2">
                <span class="text-[13px] font-medium leading-[20px] text-[#475569]">Selesai minggu ini</span>
                <span class="inline-flex items-center justify-center rounded-[6px] bg-[#F0FDF4] px-2 py-0.5 text-[11px] font-bold leading-[16px] text-[#166534] whitespace-nowrap">
                    {{ $compliancePercent }}
                </span>
            </div>
            <p class="text-[24px] font-bold leading-[30px] text-[#0F172A]">{{ $completedThisWeek }} tiket</p>
        </div>
    </div>
</x-filament-widgets::widget>
