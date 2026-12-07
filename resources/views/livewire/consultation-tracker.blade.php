<div class="bg-[#F8FAFC]">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-12 py-6 lg:py-10">
    @if (! $consultation)
        @if ($isLocked)
            {{-- ========================================== --}}
            {{-- KEADAAN 10c: PELACAKAN DIJEDA 15 MENIT (Figma 285:2925 & 153:223) --}}
            {{-- ========================================== --}}
            <div
                class="flex flex-col gap-4"
                x-data="{
                    remaining: {{ max(1, $lockoutSeconds) }},
                    init() {
                        const timer = setInterval(() => {
                            if (this.remaining > 0) {
                                this.remaining--;
                            } else {
                                clearInterval(timer);
                            }
                        }, 1000);
                    },
                    get formatted() {
                        const mins = Math.floor(this.remaining / 60);
                        const secs = this.remaining % 60;
                        return `${mins} menit ${String(secs).padStart(2, '0')} detik`;
                    }
                }"
            >
                <div class="flex flex-col gap-1.5">
                    <h1 class="font-bold text-[22px] leading-[28px] text-[#1E293B] lg:text-[28px] lg:leading-[34px] lg:text-[#0B4F8A]">
                        Lacak Status &amp; Balasan Konsultasi
                    </h1>
                    <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569]">
                        Pantau status dan baca balasan konsultasi Anda dengan aman.
                    </p>
                </div>

                {{-- Versi Desktop 285:2925 --}}
                <section
                    role="alert"
                    class="hidden lg:flex bg-white border border-[#E2E8F0] border-l-4 border-l-[#D97706] rounded-[12px] p-7 flex-col gap-4"
                >
                    <h2 class="font-bold text-[20px] leading-[28px] text-[#92400E]">
                        Pelacakan dijeda sementara
                    </h2>
                    <p class="text-[16px] leading-[24px] text-[#475569] max-w-[960px]">
                        {{ $errors->first('verification') ?: 'Kode tiket atau PIN yang dimasukkan belum cocok dalam 5 percobaan. Untuk menjaga kerahasiaan percakapan dan data pribadi Anda, akses pelacakan dijeda selama 15 menit.' }}
                    </p>
                    <div class="inline-flex items-center self-start h-10 px-3.5 rounded-[6px] bg-[#FEF3C7] text-[14px] font-bold text-[#92400E]">
                        Coba lagi dalam&nbsp;<span x-text="formatted">{{ intdiv(max(1, $lockoutSeconds), 60) }} menit {{ str_pad((string) (max(1, $lockoutSeconds) % 60), 2, '0', STR_PAD_LEFT) }} detik</span>
                    </div>
                    <p class="text-[16px] leading-[24px] text-[#64748B]">
                        Butuh bantuan terkait santunan? Kunjungi kanal resmi atau kantor cabang terdekat.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        @if (filled($officialCallCenter))
                            <a
                                href="tel:{{ preg_replace('/[^0-9+]/', '', $officialCallCenter) }}"
                                class="inline-flex items-center justify-center h-11 px-6 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[14px] font-bold text-white transition-colors"
                            >
                                Hubungi Contact Center {{ $officialCallCenter }}
                            </a>
                        @else
                            <a
                                href="{{ route('public.channels') }}"
                                class="inline-flex items-center justify-center h-11 px-6 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[14px] font-bold text-white transition-colors"
                            >
                                Lihat Kanal Resmi Jasa Raharja
                            </a>
                        @endif
                        <a
                            href="{{ route('public.home') }}"
                            class="inline-flex items-center justify-center h-11 px-6 rounded-[8px] bg-white border border-[#CBD5E1] hover:bg-[#F8FAFC] text-[14px] font-bold text-[#0F172A] transition-colors"
                        >
                            Kembali ke beranda
                        </a>
                    </div>
                </section>

                {{-- Versi Mobile 153:223 --}}
                <div role="alert" class="lg:hidden flex flex-col gap-3">
                    <section class="bg-[#FEF2F2]/40 border border-[#FECACA] rounded-[12px] p-4 flex flex-col gap-1.5">
                        <h2 class="font-bold text-[15px] leading-[22px] text-[#0F172A]">
                            Pelacakan dijeda sementara
                        </h2>
                        <p class="text-[14px] leading-[20px] text-[#475569]">
                            {{ $errors->first('verification') ?: 'Kode atau PIN belum cocok setelah 5 kali percobaan. Untuk keamanan Anda, pelacakan dijeda selama 15 menit.' }}
                        </p>
                    </section>

                    <section class="bg-white border border-[#E2E8F0] rounded-[12px] p-4 flex flex-col gap-2">
                        <p class="font-bold text-[14px] text-[#0F172A]">Anda bisa mencoba lagi dalam</p>
                        <p class="font-bold text-[24px] leading-[30px] text-[#0F172A]" x-text="formatted">
                            {{ intdiv(max(1, $lockoutSeconds), 60) }} menit {{ str_pad((string) (max(1, $lockoutSeconds) % 60), 2, '0', STR_PAD_LEFT) }} detik
                        </p>
                        <p class="text-[13px] leading-[20px] text-[#475569]">
                            Butuh bantuan terkait santunan? Kunjungi kanal resmi atau kantor cabang terdekat.
                        </p>
                    </section>

                    @if (filled($officialCallCenter))
                        <a
                            href="tel:{{ preg_replace('/[^0-9+]/', '', $officialCallCenter) }}"
                            class="w-full h-12 px-4 rounded-[8px] bg-white border-[1.5px] border-[#0B4F8A] text-[14px] font-bold text-[#0B4F8A] flex items-center justify-center"
                        >
                            Hubungi Contact Center {{ $officialCallCenter }}
                        </a>
                    @else
                        <a
                            href="{{ route('public.channels') }}"
                            class="w-full h-12 px-4 rounded-[8px] bg-white border-[1.5px] border-[#0B4F8A] text-[14px] font-bold text-[#0B4F8A] flex items-center justify-center"
                        >
                            Lihat Kanal Resmi Jasa Raharja
                        </a>
                    @endif

                    <a
                        href="{{ route('public.home') }}"
                        class="w-full h-12 px-4 rounded-[8px] bg-[#0F172A] hover:bg-[#1E293B] text-[14px] font-bold text-white flex items-center justify-center"
                    >
                        Kembali ke beranda
                    </a>
                </div>
            </div>
        @else
            {{-- ========================================== --}}
            {{-- KEADAAN 10 & 10b: FORMULIR VERIFIKASI KODE & PIN (Figma 63:72, 271:2871, 153:132, 153:180) --}}
            {{-- ========================================== --}}
            @php
                $hasVerificationError = $errors->has('verification');
            @endphp

            <div class="flex flex-col gap-5 lg:gap-6">
                <div class="flex flex-col gap-2">
                    <h1 class="font-bold text-[24px] leading-[30px] text-[#1E293B] lg:text-[30px] lg:leading-[38px] lg:text-[#0B4F8A]">
                        @if ($hasVerificationError)
                            <span class="lg:hidden">Lacak konsultasi Anda</span>
                            <span class="hidden lg:inline">Status dan balasan konsultasi</span>
                        @else
                            <span class="lg:hidden">Cek status konsultasi Anda</span>
                            <span class="hidden lg:inline">Cek kabar konsultasi Anda</span>
                        @endif
                    </h1>
                    <p class="lg:hidden text-[14px] leading-[21px] text-[#475569]">
                        Masukkan kode tiket dan PIN 6 digit untuk melihat status serta balasan petugas.
                    </p>
                    <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569]">
                        {{ $hasVerificationError ? 'Lihat perkembangan konsultasi dan balasan petugas dengan kode tiket serta PIN 6 digit Anda.' : 'Lihat status dan balasan petugas kantor cabang dengan kode tiket dan PIN Anda.' }}
                    </p>
                </div>

                {{-- Pesan Galat 10b Anti-Enumerasi (Figma 271:2871 Desktop & 153:180 Mobile) --}}
                @error('verification')
                    <div
                        role="alert"
                        aria-live="polite"
                        class="bg-white border border-[#DC2626] border-l-4 lg:border-l lg:bg-[#FEF2F2] rounded-[8px] px-4 py-3.5 lg:px-5 lg:py-4 flex flex-col gap-1"
                    >
                        <p class="font-bold text-[15px] leading-[21px] text-[#0F172A] lg:text-[#991B1B]">
                            Kode tiket atau PIN belum cocok
                        </p>
                        <p class="text-[13px] lg:text-[14px] leading-[20px] text-[#475569]">
                            {{ $message }} Jika lupa PIN, Anda dapat membuat tiket baru atau menghubungi kantor cabang.
                        </p>
                    </div>
                @enderror

                <form
                    wire:submit="verify"
                    novalidate
                    class="lg:bg-white lg:border lg:border-[#E2E8F0] lg:rounded-[12px] lg:p-8 flex flex-col gap-5 lg:gap-6"
                    x-data="{
                        digits: ['', '', '', '', '', ''],
                        init() {
                            this.syncFromWire(this.$wire.pin || '');
                            this.$watch('$wire.pin', (val) => this.syncFromWire(val || ''));
                        },
                        syncFromWire(val) {
                            const clean = String(val).replace(/\D/g, '').slice(0, 6);
                            for (let i = 0; i < 6; i++) {
                                this.digits[i] = clean[i] || '';
                            }
                        },
                        pushToWire() {
                            this.$wire.set('pin', this.digits.join(''), false);
                        },
                        onInput(idx, e) {
                            const val = e.target.value.replace(/\D/g, '');
                            if (val.length > 1) {
                                this.handleString(val, idx);
                                return;
                            }
                            this.digits[idx] = val;
                            this.pushToWire();
                            if (val && idx < 5) {
                                this.$refs['pinBox' + (idx + 1)]?.focus();
                            }
                        },
                        onKeydown(idx, e) {
                            if (e.key === 'Backspace' && !this.digits[idx] && idx > 0) {
                                this.$refs['pinBox' + (idx - 1)]?.focus();
                            } else if (e.key === 'ArrowLeft' && idx > 0) {
                                this.$refs['pinBox' + (idx - 1)]?.focus();
                            } else if (e.key === 'ArrowRight' && idx < 5) {
                                this.$refs['pinBox' + (idx + 1)]?.focus();
                            }
                        },
                        onPaste(e) {
                            const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
                            if (pasted) {
                                e.preventDefault();
                                this.handleString(pasted, 0);
                            }
                        },
                        handleString(str, startIdx) {
                            const chars = str.slice(0, 6 - startIdx).split('');
                            chars.forEach((ch, offset) => {
                                this.digits[startIdx + offset] = ch;
                            });
                            this.pushToWire();
                            const nextIdx = Math.min(5, startIdx + chars.length);
                            this.$refs['pinBox' + nextIdx]?.focus();
                        }
                    }"
                >
                    <div class="grid grid-cols-1 {{ $hasVerificationError ? 'lg:grid-cols-1 lg:max-w-[540px]' : 'lg:grid-cols-2 lg:gap-12' }} gap-5 items-start">
                        {{-- Input Kode Tiket --}}
                        <div class="flex flex-col gap-1.5">
                            <label for="track-code" class="text-[14px] font-semibold leading-[20px] text-[#0F172A]">
                                Kode tiket konsultasi *
                            </label>
                            <input
                                id="track-code"
                                type="text"
                                wire:model="ticket_code"
                                placeholder="Contoh: KS-20261118-7QF4"
                                aria-invalid="{{ ($errors->has('ticket_code') || $hasVerificationError) ? 'true' : 'false' }}"
                                class="w-full h-12 lg:h-11 px-3.5 rounded-[8px] bg-white border-[1.5px] {{ ($errors->has('ticket_code') || $hasVerificationError) ? 'border-[#DC2626]' : 'border-[#64748B]' }} font-mono text-[15px] lg:text-[16px] uppercase text-[#0F172A] placeholder:text-[#64748B] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                            />
                            @error('ticket_code')
                                <p class="text-[13px] font-medium text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Input PIN 6 Digit --}}
                        <div class="flex flex-col gap-2.5">
                            <label for="track-pin-mobile" class="text-[14px] font-semibold lg:font-medium leading-[20px] text-[#0F172A]">
                                <span class="lg:hidden">PIN rahasia (6 digit) *</span>
                                <span class="hidden lg:inline">PIN 6 digit *</span>
                            </label>

                            {{-- Mobile Input Tunggal (Figma 153:132 & 153:180) --}}
                            <input
                                id="track-pin-mobile"
                                type="password"
                                wire:model="pin"
                                placeholder="••••••"
                                maxlength="6"
                                inputmode="numeric"
                                autocomplete="one-time-code"
                                aria-invalid="{{ ($errors->has('pin') || $hasVerificationError) ? 'true' : 'false' }}"
                                class="lg:hidden w-full h-12 px-3.5 rounded-[8px] bg-white border-[1.5px] {{ ($errors->has('pin') || $hasVerificationError) ? 'border-[#DC2626]' : 'border-[#64748B]' }} font-mono text-[18px] tracking-[0.25em] text-[#0F172A] placeholder:text-[#64748B] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                            />

                            {{-- Desktop 6 Kotak Digit Terpisah (Figma 63:106 & 271:2871) --}}
                            <div class="hidden lg:flex items-center gap-2.5" role="group" aria-label="Masukkan 6 digit PIN">
                                @for ($i = 0; $i < 6; $i++)
                                    <input
                                        type="text"
                                        inputmode="numeric"
                                        maxlength="1"
                                        x-ref="pinBox{{ $i }}"
                                        x-model="digits[{{ $i }}]"
                                        @input="onInput({{ $i }}, $event)"
                                        @keydown="onKeydown({{ $i }}, $event)"
                                        @paste="onPaste($event)"
                                        aria-label="Digit PIN ke-{{ $i + 1 }}"
                                        class="w-[52px] h-[52px] rounded-[8px] bg-white border-[1.5px] {{ ($errors->has('pin') || $hasVerificationError) ? 'border-[#DC2626]' : 'border-[#64748B]' }} text-center font-mono font-bold text-[20px] leading-[28px] text-[#0F172A] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                                    />
                                @endfor
                            </div>

                            <p class="hidden lg:block text-[14px] leading-[20px] text-[#475569]">
                                Gunakan PIN yang Anda simpan saat mengirim konsultasi.
                            </p>

                            @error('pin')
                                <p class="text-[13px] font-medium text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Callout Mobile Jaga Kerahasiaan PIN (Figma 153:132) --}}
                    @if (! $hasVerificationError)
                        <div class="lg:hidden bg-white border border-[#0B4F8A] border-l-4 rounded-[8px] px-4 py-3 flex flex-col gap-1">
                            <p class="font-bold text-[14px] text-[#0F172A]">Jaga kerahasiaan PIN Anda</p>
                            <p class="text-[13px] leading-[19px] text-[#475569]">
                                PIN melindungi riwayat konsultasi Anda. Jangan bagikan kepada siapa pun.
                            </p>
                        </div>
                    @endif

                    {{-- Tombol Aksi --}}
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center h-12 px-6 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[15px] lg:text-[16px] font-bold leading-[24px] text-white transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                        >
                            <span wire:loading.remove wire:target="verify">
                                @if ($hasVerificationError)
                                    <span class="lg:hidden">Coba lacak lagi</span>
                                    <span class="hidden lg:inline">Coba lagi</span>
                                @else
                                    <span class="lg:hidden">Lihat status dan balasan →</span>
                                    <span class="hidden lg:inline">Lihat konsultasi Anda →</span>
                                @endif
                            </span>
                            <span wire:loading wire:target="verify" class="inline-flex items-center gap-2">
                                <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                Memeriksa kredensial…
                            </span>
                        </button>

                        @if ($hasVerificationError)
                            <a
                                href="{{ route('public.home') }}"
                                class="inline-flex items-center justify-center h-12 px-6 rounded-[8px] bg-white border border-[#CBD5E1] hover:bg-[#F8FAFC] text-[14px] lg:text-[15px] font-bold text-[#0B4F8A] lg:text-[#0F172A] transition-colors"
                            >
                                Kembali ke beranda
                            </a>
                        @endif
                    </div>
                </form>

                @if (! $hasVerificationError && filled($officialCallCenter))
                    <p class="lg:hidden text-[13px] leading-[20px] text-[#64748B]">
                        Lupa kode tiket atau PIN?<br>
                        Hubungi Contact Center {{ $officialCallCenter }}.
                    </p>
                @endif
            </div>
        @endif
    @else
        {{-- ========================================== --}}
        {{-- KEADAAN 11: PERCAKAPAN & PENILAIAN (Figma 66:163 & 153:272) --}}
        {{-- ========================================== --}}
        @php
            $statusBadgeConfig = match ($consultation->status->value) {
                'answered' => [
                    'desktop' => 'Sudah dibalas',
                    'mobile' => 'Sudah dibalas petugas',
                    'class' => 'bg-[#F0FDF4] text-[#166534] border border-[#BBF7D0] lg:border-0',
                    'check' => true,
                ],
                'waiting_requester' => [
                    'desktop' => 'Menunggu balasan Anda',
                    'mobile' => 'Menunggu balasan Anda',
                    'class' => 'bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] lg:border-0',
                    'check' => false,
                ],
                'in_progress' => [
                    'desktop' => 'Sedang ditangani',
                    'mobile' => 'Sedang ditangani',
                    'class' => 'bg-[#EFF6FF] text-[#0B4F8A] border border-[#BFDBFE] lg:border-0',
                    'check' => false,
                ],
                'closed' => [
                    'desktop' => 'Konsultasi selesai',
                    'mobile' => 'Konsultasi selesai',
                    'class' => 'bg-[#F1F5F9] text-[#475569] border border-[#CBD5E1] lg:border-0',
                    'check' => true,
                ],
                default => [
                    'desktop' => 'Baru diterima',
                    'mobile' => 'Baru diterima',
                    'class' => 'bg-[#EFF6FF] text-[#0B4F8A] border border-[#BFDBFE] lg:border-0',
                    'check' => false,
                ],
            };

            $ratingLabels = [
                1 => 'Sangat tidak puas',
                2 => 'Tidak puas',
                3 => 'Cukup puas',
                4 => 'Puas',
                5 => 'Sangat puas',
            ];
        @endphp

        <div class="flex flex-col gap-5 lg:gap-6">
            {{-- Tautan Kembali Mobile (Figma 153:272) --}}
            <button
                type="button"
                wire:click="logout"
                class="lg:hidden inline-flex items-center min-h-11 text-[14px] font-semibold text-[#0B4F8A] hover:underline self-start cursor-pointer"
            >
                ← Kembali ke lacak tiket
            </button>

            {{-- Kartu Ringkasan Tiket (Figma 66:188 Desktop & 153:272 Mobile) --}}
            <section class="flex flex-col gap-2.5 lg:bg-white lg:border lg:border-[#E2E8F0] lg:rounded-[12px] lg:p-7 lg:flex-row lg:items-center lg:justify-between lg:gap-4">
                <div class="flex flex-col gap-1 lg:gap-1.5 min-w-0">
                    <h1 class="font-bold text-[22px] leading-[28px] text-[#1E293B] lg:text-[24px] lg:leading-[36px] lg:text-[#0B4F8A]">
                        Tiket {{ $consultation->ticket_code }}
                    </h1>
                    <p class="text-[14px] leading-[20px] lg:text-[16px] lg:leading-[24px] text-[#475569]">
                        {{ $consultation->office->name }} &bull; {{ $consultation->topic->label() }}
                    </p>
                </div>

                <span class="inline-flex items-center self-start lg:self-center gap-1.5 px-3 py-1.5 rounded-full text-[13px] lg:text-[14px] font-bold leading-[21px] shrink-0 {{ $statusBadgeConfig['class'] }}">
                    @if ($statusBadgeConfig['check'])
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    @endif
                    <span class="lg:hidden">{{ $statusBadgeConfig['mobile'] }}</span>
                    <span class="hidden lg:inline">{{ $statusBadgeConfig['desktop'] }}</span>
                </span>
            </section>

            {{-- Riwayat Percakapan Publik (HANYA is_internal = false / AC-C3.1) --}}
            <div class="flex flex-col gap-4 lg:gap-6">
                @forelse ($messages as $msg)
                    @if ($msg->sender_type->value === 'requester')
                        {{-- Pesan Pemohon (Figma 66:194 Desktop & 153:272 Mobile) --}}
                        <article class="bg-white border border-[#E2E8F0] rounded-[12px] p-5 lg:p-7 flex flex-col gap-2.5">
                            <p class="text-[13px] lg:text-[14px] leading-[21px] text-[#475569]">
                                <span class="font-bold text-[#1E293B] lg:font-normal lg:text-[#475569]">Pertanyaan Anda</span>
                                <span class="hidden lg:inline"> &bull; </span>
                                <span class="block lg:inline font-semibold lg:font-normal text-[#1E293B] lg:text-[#475569]">
                                    {{ $msg->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                                </span>
                            </p>
                            @if ($loop->first && filled($consultation->subject))
                                <h2 class="font-bold text-[17px] lg:text-[20px] leading-[24px] lg:leading-[30px] text-[#1E293B]">
                                    {{ $consultation->subject }}
                                </h2>
                            @endif
                            <div class="text-[15px] lg:text-[17px] leading-[23px] lg:leading-[26px] text-[#1E293B]">
                                {!! nl2br(e($msg->body)) !!}
                            </div>
                        </article>
                    @else
                        {{-- Balasan Petugas Jasa Raharja (Figma 66:198 Desktop #EFF6FF & Mobile #F0FDF4) --}}
                        <article class="bg-[#F0FDF4] border border-[#BBF7D0] lg:bg-[#EFF6FF] lg:border-[#CBD5E1] rounded-[12px] p-5 lg:p-7 flex flex-col gap-2.5">
                            <h2 class="hidden lg:block font-bold text-[20px] leading-[30px] text-[#0B4F8A]">
                                Balasan petugas Jasa Raharja
                            </h2>
                            <p class="text-[13px] lg:text-[14px] leading-[21px] text-[#166534] lg:text-[#475569]">
                                <span class="lg:hidden font-bold block">Petugas {{ $consultation->office->name }}</span>
                                <span class="hidden lg:inline">Tim Layanan {{ $consultation->office->name }} &bull; </span>
                                <span class="font-semibold lg:font-normal">
                                    {{ $msg->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                                </span>
                            </p>
                            <div class="text-[15px] lg:text-[17px] leading-[23px] lg:leading-[26px] text-[#1E293B]">
                                {!! nl2br(e($msg->body)) !!}
                            </div>
                        </article>
                    @endif
                @empty
                    <div class="bg-white border border-[#E2E8F0] rounded-[12px] p-6 text-center text-[14px] text-[#475569]">
                        Belum ada percakapan tercatat.
                    </div>
                @endforelse
            </div>

            {{-- Callout Mobile Layanan Gratis (Figma 153:272) --}}
            <div class="lg:hidden bg-white border border-[#0B4F8A] border-l-4 rounded-[8px] px-4 py-3 flex flex-col gap-1">
                <p class="font-bold text-[14px] text-[#0F172A]">Layanan konsultasi ini gratis</p>
                <p class="text-[13px] leading-[19px] text-[#475569]">
                    Jawaban ini merupakan keterangan resmi dari petugas cabang. Anda tidak dikenakan biaya konsultasi.
                </p>
            </div>

            {{-- Kartu Balasan Lanjutan (Figma 66:202 Desktop & 153:272 Mobile) --}}
            @if (! in_array($consultation->status->value, ['closed', 'spam'], true))
                <section class="lg:bg-white lg:border lg:border-[#E2E8F0] lg:rounded-[12px] lg:p-7 flex flex-col gap-4">
                    <h2 class="font-bold text-[16px] lg:text-[20px] leading-[24px] lg:leading-[30px] text-[#1E293B]">
                        Masih ada yang ingin ditanyakan?
                    </h2>

                    @if (session()->has('reply_success'))
                        <div role="status" class="bg-[#F0FDF4] border border-[#16A34A] border-l-4 rounded-[8px] px-4 py-3 text-[14px] font-medium text-[#166534]">
                            {{ session('reply_success') }}
                        </div>
                    @endif

                    <form wire:submit="sendReply" class="flex flex-col gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="reply-body" class="sr-only">Tulis balasan atau pertanyaan lanjutan Anda</label>
                            <textarea
                                id="reply-body"
                                wire:model="reply_body"
                                rows="3"
                                maxlength="2000"
                                placeholder="Tulis balasan atau pertanyaan lanjutan Anda di sini…"
                                aria-invalid="{{ $errors->has('reply_body') ? 'true' : 'false' }}"
                                class="w-full min-h-[96px] px-4 py-3.5 rounded-[8px] bg-white border {{ $errors->has('reply_body') ? 'border-[#DC2626]' : 'border-[#64748B]' }} text-[15px] lg:text-[16px] leading-[24px] text-[#0F172A] placeholder:text-[#475569] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                                required
                            ></textarea>
                            @error('reply_body')
                                <p class="text-[13px] font-medium text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <button
                                type="submit"
                                class="w-full lg:w-auto inline-flex items-center justify-center h-12 px-5 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[15px] lg:text-[16px] font-bold leading-[24px] text-white transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                            >
                                <span wire:loading.remove wire:target="sendReply">Kirim balasan</span>
                                <span wire:loading wire:target="sendReply">Mengirim balasan…</span>
                            </button>
                        </div>
                    </form>
                </section>
            @else
                <section class="bg-white border border-[#E2E8F0] rounded-[12px] p-5 lg:p-6 text-[14px] text-[#475569]">
                    Tiket konsultasi ini telah berstatus <strong class="text-[#0F172A]">Selesai / Ditutup</strong>. Jika Anda memerlukan bantuan baru, silakan
                    <a href="{{ route('public.consultation.form') }}" class="text-[#0B4F8A] font-semibold underline hover:text-[#083B66]">ajukan pertanyaan baru</a>.
                </section>
            @endif

            {{-- Kartu Penilaian Pengalaman Layanan (Figma 196:22 Desktop & 153:272 Mobile) --}}
            @if (in_array($consultation->status->value, ['answered', 'closed'], true))
                <section class="bg-white border border-[#E2E8F0] rounded-[12px] p-5 lg:p-7 flex flex-col gap-4">
                    <h2 class="font-bold text-[16px] lg:text-[20px] leading-[24px] lg:leading-[30px] text-[#1E293B]">
                        Bagaimana pengalaman Anda?
                    </h2>

                    @if ($consultation->feedback)
                        <div class="bg-[#F0FDF4] border border-[#16A34A] border-l-4 rounded-[8px] p-4 flex flex-col gap-2">
                            <p class="font-bold text-[15px] text-[#166534]">
                                Terima Kasih Atas Penilaian Anda ({{ $consultation->feedback->rating }}/5)
                            </p>
                            @if ($consultation->feedback->comment)
                                <p class="text-[14px] text-[#475569] italic">
                                    “{{ $consultation->feedback->comment }}”
                                </p>
                            @endif
                        </div>
                    @else
                        <p class="text-[14px] lg:text-[16px] leading-[21px] lg:leading-[24px] text-[#475569]">
                            Seberapa puas Anda dengan kecepatan dan kejelasan tanggapan petugas?
                        </p>

                        @if (session()->has('feedback_success'))
                            <div role="status" class="bg-[#F0FDF4] border border-[#16A34A] border-l-4 rounded-[8px] px-4 py-3 text-[14px] font-medium text-[#166534]">
                                {{ session('feedback_success') }}
                            </div>
                        @endif

                        <form wire:submit="submitRating" class="flex flex-col gap-4">
                            <div role="radiogroup" aria-label="Pilih tingkat kepuasan 1 sampai 5" class="grid grid-cols-5 gap-2 lg:gap-3">
                                @foreach ($ratingLabels as $star => $starLabel)
                                    @php $isPicked = $feedback_rating === $star; @endphp
                                    <button
                                        type="button"
                                        role="radio"
                                        aria-checked="{{ $isPicked ? 'true' : 'false' }}"
                                        wire:click="$set('feedback_rating', {{ $star }})"
                                        class="min-h-11 px-2 py-2.5 lg:px-2.5 lg:py-3 rounded-[8px] flex flex-col items-center justify-center gap-1 transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] {{ $isPicked ? 'bg-[#EFF6FF] border-2 border-[#0B4F8A]' : 'bg-white border border-[#64748B] hover:border-[#0B4F8A]' }}"
                                    >
                                        <span class="font-bold text-[14px] lg:text-[18px] leading-[20px] lg:leading-[27px] text-[#0B4F8A]">
                                            ★ {{ $star }}
                                        </span>
                                        <span class="hidden lg:block text-[14px] leading-[21px] text-[#475569] text-center">
                                            {{ $starLabel }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>

                            <div>
                                <label for="feedback-comment" class="sr-only">Saran perbaikan portal (opsional)</label>
                                <input
                                    id="feedback-comment"
                                    type="text"
                                    wire:model="feedback_comment"
                                    maxlength="500"
                                    placeholder="Ada saran untuk perbaikan portal kami? Tulis di sini (opsional)."
                                    class="w-full min-h-12 px-4 py-3.5 rounded-[8px] bg-white border border-[#64748B] text-[14px] lg:text-[16px] leading-[24px] text-[#0F172A] placeholder:text-[#475569] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                                />
                            </div>

                            <div>
                                <button
                                    type="submit"
                                    class="w-full lg:w-auto inline-flex items-center justify-center h-12 px-5 rounded-[8px] bg-white border border-[#0B4F8A] text-[#0B4F8A] hover:bg-[#EFF6FF] lg:bg-[#0B4F8A] lg:hover:bg-[#083B66] lg:border-0 lg:text-white text-[15px] lg:text-[16px] font-bold leading-[24px] transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                                >
                                    Kirim penilaian
                                </button>
                            </div>
                        </form>
                    @endif
                </section>
            @endif

            {{-- Tautan Kembali Desktop (Figma 92:9) --}}
            <button
                type="button"
                wire:click="logout"
                class="hidden lg:inline-flex items-center min-h-11 pr-3 py-1 text-[16px] font-bold leading-[24px] text-[#0B4F8A] hover:underline self-start cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-[6px]"
            >
                ← Kembali ke pelacakan tiket
            </button>
        </div>
    @endif
    </div>
</div>
