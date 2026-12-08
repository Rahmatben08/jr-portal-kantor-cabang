<x-filament-widgets::widget>
    @php
        $office = $this->getOffice();
        $isVerified = $office?->verified_at !== null;
        $verifiedDateText = $isVerified
            ? $office->verified_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i').' WIB'
            : null;
    @endphp

    @if ($office !== null)
        {{-- Kartu Status Keabsahan Kantor Terkini (Figma 63:182) --}}
        <section class="flex flex-wrap items-center justify-between gap-4 rounded-[8px] border border-[#CBD5E1] bg-white px-6 py-[18px]">
            <div class="flex flex-col gap-1">
                <div class="flex flex-wrap items-center gap-3">
                    @if ($isVerified)
                        <span class="inline-flex items-center gap-1.5 rounded-[4px] border border-[#16A34A] bg-[#F0FDF4] px-2.5 py-1 text-[14px] font-bold leading-none text-[#14532D]">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5l3.5 3.5 7.5-7.5" />
                            </svg>
                            <span>Terverifikasi</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-[4px] border border-[#D97706] bg-[#FFFBEB] px-2.5 py-1 text-[14px] font-bold leading-none text-[#92400E]">
                            <span>Belum Terverifikasi</span>
                        </span>
                    @endif

                    <h2 class="text-[16px] font-bold leading-snug text-[#0F172A]">
                        Status Keabsahan Kantor Terkini
                    </h2>
                </div>

                <p class="text-[15px] leading-snug text-[#475569]">
                    @if ($isVerified)
                        Terakhir diverifikasi pada {{ $verifiedDateText }}.
                    @else
                        Data profil kantor ini belum memiliki stempel verifikasi. Periksa informasi publik lalu klik Tandai Terverifikasi.
                    @endif
                </p>
            </div>

            @if ($this->canVerify())
                <button
                    type="button"
                    wire:click="markAsVerified"
                    wire:loading.attr="disabled"
                    class="inline-flex min-h-[44px] cursor-pointer items-center justify-center gap-2 rounded-[6px] bg-[#0B4F8A] px-[18px] py-[10px] text-[14px] font-bold text-white transition hover:bg-[#083C6A] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] disabled:opacity-60"
                >
                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5l3.5 3.5 7.5-7.5" />
                    </svg>
                    <span>Tandai Terverifikasi</span>
                </button>
            @endif
        </section>
    @endif
</x-filament-widgets::widget>
