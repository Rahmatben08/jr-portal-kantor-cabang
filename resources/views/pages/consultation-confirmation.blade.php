<x-app-layout title="Konfirmasi Tiket Konsultasi">
    <div
        class="bg-[#F8FAFC]"
        x-data="{
            ticketCopied: false,
            pinCopied: false,
            copyText(text, type) {
                if (!navigator.clipboard) return;
                navigator.clipboard.writeText(text).then(() => {
                    if (type === 'ticket') {
                        this.ticketCopied = true;
                        setTimeout(() => this.ticketCopied = false, 2500);
                    } else if (type === 'pin') {
                        this.pinCopied = true;
                        setTimeout(() => this.pinCopied = false, 2500);
                    }
                });
            }
        }"
    >
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-12 py-6 lg:py-9 flex flex-col gap-5 lg:gap-6">
            @if ($ticketCode && $plainPin)
                {{-- Header Berhasil (Figma 66:104 Desktop & 153:85 Mobile) --}}
                <div class="flex items-start lg:items-center gap-4">
                    <div
                        aria-hidden="true"
                        class="hidden lg:flex w-12 h-12 rounded-full bg-[#F0FDF4] border-2 border-[#16A34A] text-[#14532D] items-center justify-center shrink-0"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <div class="flex flex-col gap-1">
                        <h1 class="font-bold text-[24px] leading-[30px] text-[#1E293B] lg:text-[28px] lg:leading-[42px] lg:text-[#0B4F8A]">
                            <span class="lg:hidden">Pertanyaan Anda sudah tercatat</span>
                            <span class="hidden lg:inline">Pertanyaan Anda berhasil dicatat</span>
                        </h1>
                        <p class="text-[14px] leading-[21px] lg:text-[16px] lg:leading-[24px] text-[#475569]">
                            Terima kasih. Tiket Anda sudah diteruskan ke petugas {{ $officeName }}.
                        </p>
                    </div>
                </div>

                {{-- Kotak Pengingat PIN Tampil Sekali (Figma 66:110 Desktop & 153:85 Mobile) --}}
                <div
                    role="status"
                    class="bg-white border border-[#D97706] border-l-4 rounded-[8px] px-4 py-3.5 lg:bg-[#FFFBEB] lg:border-[#FEF3C7] lg:border-l lg:rounded-[10px] lg:px-5 lg:py-4 flex flex-col gap-1"
                >
                    <p class="font-bold text-[14px] lg:text-[16px] leading-[22px] lg:leading-[24px] text-[#0F172A] lg:text-[#78350F]">
                        Simpan kode tiket dan PIN Anda
                    </p>
                    <p class="text-[13px] lg:text-[16px] leading-[20px] lg:leading-[24px] text-[#475569] lg:text-[#78350F]">
                        PIN ini hanya ditampilkan sekali demi keamanan Anda. Catat atau simpan sebelum meninggalkan halaman ini.
                    </p>
                </div>

                {{-- Kartu Kredensial Kode Tiket & 6 Kotak Digit PIN (Figma 66:114) --}}
                <section class="bg-white border border-[#E2E8F0] rounded-[12px] p-5 lg:p-7 flex flex-col gap-5">
                    {{-- Kode Tiket --}}
                    <div class="flex flex-col gap-2">
                        <span class="text-[13px] lg:text-[14px] font-bold leading-[21px] text-[#475569]">
                            Kode tiket Anda
                        </span>

                        <div class="flex items-center justify-between gap-3 lg:bg-[#F8FAFC] lg:border lg:border-[#CBD5E1] lg:rounded-[8px] lg:h-[52px] lg:px-4 lg:max-w-[600px]">
                            <span class="font-mono font-bold text-[20px] leading-[30px] text-[#0F172A] lg:text-[#0B4F8A]">
                                {{ $ticketCode }}
                            </span>
                            <button
                                type="button"
                                @click="copyText('{{ $ticketCode }}', 'ticket')"
                                class="inline-flex items-center justify-center min-h-11 px-3.5 py-2 rounded-[6px] bg-white border border-[#CBD5E1] hover:border-[#0B4F8A] text-[14px] font-medium text-[#0B4F8A] transition-colors shrink-0 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                            >
                                <span x-show="!ticketCopied">Salin kode</span>
                                <span x-show="ticketCopied" x-cloak class="text-[#166534] font-semibold">Tersalin!</span>
                            </button>
                        </div>
                    </div>

                    {{-- PIN Rahasia 6 Digit --}}
                    <div class="flex flex-col gap-2.5">
                        <span class="text-[13px] lg:text-[14px] font-bold leading-[21px] text-[#475569]">
                            PIN rahasia · 6 digit
                        </span>

                        <div class="flex flex-wrap items-center gap-2.5">
                            @foreach (str_split($plainPin) as $digit)
                                <div class="w-11 h-12 lg:w-12 lg:h-12 rounded-[8px] bg-[#F8FAFC] border-[1.5px] border-[#CBD5E1] flex items-center justify-center font-mono font-bold text-[20px] lg:text-[22px] leading-[28px] text-[#0B4F8A] lg:text-[#0F172A]">
                                    {{ $digit }}
                                </div>
                            @endforeach

                            <button
                                type="button"
                                @click="copyText('{{ $plainPin }}', 'pin')"
                                class="inline-flex items-center justify-center min-h-11 px-3.5 py-2 rounded-[6px] bg-white border border-[#CBD5E1] hover:border-[#0B4F8A] text-[13px] font-medium text-[#0B4F8A] transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                            >
                                <span x-show="!pinCopied">Salin PIN</span>
                                <span x-show="pinCopied" x-cloak class="text-[#166534] font-semibold">Tersalin!</span>
                            </button>
                        </div>

                        <p class="lg:hidden text-[13px] leading-[20px] text-[#78350F]">
                            Jaga kerahasiaan PIN Anda. Petugas tidak akan pernah memintanya melalui SMS atau telepon. Jangan bagikan kepada siapa pun.
                        </p>
                        <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569]">
                            Gunakan kode tiket dan PIN ini untuk melihat balasan petugas di menu Lacak Tiket.
                        </p>
                    </div>

                    {{-- Tombol Utama Desktop (Figma 66:137) --}}
                    <div class="hidden lg:block pt-1">
                        <a
                            href="{{ url('/konsultasi/lacak?kode=' . $ticketCode) }}"
                            class="inline-flex items-center justify-center h-12 px-6 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[16px] font-bold leading-[24px] text-white transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                        >
                            Lacak tiket saya →
                        </a>
                    </div>
                </section>

                {{-- Tombol Aksi Mobile (Figma 153:85) --}}
                <div class="lg:hidden flex flex-col gap-3">
                    <a
                        href="{{ url('/konsultasi/lacak?kode=' . $ticketCode) }}"
                        class="w-full h-12 px-4 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[14px] font-bold text-white flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                    >
                        Lacak tiket Anda
                    </a>
                    <a
                        href="{{ route('public.home') }}"
                        class="w-full h-12 px-4 rounded-[8px] bg-white border border-[#CBD5E1] hover:bg-[#F8FAFC] text-[14px] font-bold text-[#0B4F8A] flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                    >
                        Kembali ke beranda
                    </a>
                </div>
            @else
                {{-- Keadaan Saat Halaman Dimuat Ulang (PIN Sudah Diamankan) --}}
                <section class="bg-white border border-[#E2E8F0] rounded-[12px] p-6 lg:p-10 max-w-2xl mx-auto text-center flex flex-col items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-[#F1F5F9] text-[#475569] flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h1 class="font-bold text-[22px] lg:text-[24px] leading-[30px] text-[#0F172A]">
                            Informasi Kredensial Telah Diamankan
                        </h1>
                        <p class="text-[14px] lg:text-[15px] leading-[22px] text-[#475569] max-w-md mx-auto">
                            Demi pelindungan data pribadi Anda, PIN rahasia 6 digit hanya ditampilkan sekali saat tiket pertama kali dibuat. Silakan gunakan kode tiket dan PIN yang telah Anda simpan pada halaman pelacakan.
                        </p>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3 w-full sm:w-auto">
                        <a
                            href="{{ route('public.consultation.track') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center h-11 px-5 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[14px] font-bold text-white transition-colors"
                        >
                            Buka Halaman Pelacakan
                        </a>
                        <a
                            href="{{ route('public.home') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center h-11 px-5 rounded-[8px] bg-white border border-[#CBD5E1] hover:bg-[#F8FAFC] text-[14px] font-semibold text-[#0F172A] transition-colors"
                        >
                            Kembali ke Beranda
                        </a>
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
