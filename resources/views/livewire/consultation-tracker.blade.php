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
                    <p class="text-[14px] leading-[21px] lg:text-[16px] lg:leading-[24px] text-[#475569]">
                        Lihat status dan balasan petugas kantor cabang dengan kode tiket dan PIN Anda.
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
                    class="bg-white border border-[#E2E8F0] rounded-[12px] p-5 lg:p-8 flex flex-col gap-6"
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

                <p class="text-[13px] lg:text-[14px] leading-[20px] text-[#475569]">
                    Belum memiliki tiket konsultasi?
                    <a href="{{ route('public.consultation.form') }}" class="text-[#0B4F8A] font-semibold underline hover:text-[#083B66]">
                        Ajukan pertanyaan baru
                    </a>
                </p>
            </div>
        @endif
    @else
        {{-- ========================================== --}}
        {{-- KEADAAN B: DETAIL PERCAKAPAN TIKET AKTIF   --}}
        {{-- ========================================== --}}
        <div class="space-y-6">
            {{-- Breadcrumb Navigasi --}}
            <x-breadcrumb :items="[
                ['label' => 'Lacak Tiket', 'url' => route('public.consultation.track')],
                ['label' => $consultation->ticket_code]
            ]" />

            {{-- Header Tiket & Aksi Keluar --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-mono text-lg font-black text-slate-900 bg-slate-100 px-3 py-1 rounded-md">
                            {{ $consultation->ticket_code }}
                        </span>

                        @if ($consultation->status->value === 'answered')
                            <x-badge variant="success">Sudah Dijawab</x-badge>
                        @elseif ($consultation->status->value === 'waiting_requester')
                            <x-badge variant="warning">Menunggu Balasan Anda</x-badge>
                        @elseif ($consultation->status->value === 'in_progress')
                            <x-badge variant="info">Sedang Diproses Petugas</x-badge>
                        @elseif ($consultation->status->value === 'closed')
                            <x-badge variant="default">Tiket Ditutup</x-badge>
                        @else
                            <x-badge variant="default">Tiket Baru Masuk</x-badge>
                        @endif

                        <span class="text-xs text-slate-500">
                            Kantor Penangan: <strong>{{ $consultation->office->name }}</strong>
                        </span>
                    </div>

                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                        {{ $consultation->subject }}
                    </h1>
                </div>

                <div class="shrink-0">
                    <x-button type="button" variant="outline" wire:click="logout">
                        Keluar Sesi Lacak
                    </x-button>
                </div>
            </div>

            {{-- Tata Letak 2 Kolom: Kiri Percakapan (2/3), Kanan Linimasa & Feedback (1/3) --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                {{-- Kolom Kiri: Riwayat Percakapan Publik --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
                        <div class="border-b border-slate-100 pb-4">
                            <h2 class="text-base font-bold text-slate-900">
                                Riwayat Percakapan Resmi
                            </h2>
                            <p class="text-xs text-slate-500">
                                Tanggapan dan instruksi resmi dari petugas kantor cabang Jasa Raharja.
                            </p>
                        </div>

                        {{-- Daftar Bubble Pesan --}}
                        <div class="space-y-6">
                            @forelse ($messages as $msg)
                                @if ($msg->sender_type->value === 'requester')
                                    {{-- Pesan Pemohon (Biru, Kanan) --}}
                                    <div class="flex flex-col items-end space-y-1">
                                        <span class="text-xs text-slate-400">
                                            Anda &bull; {{ $msg->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                                        </span>
                                        <div class="bg-sky-50 border border-sky-200 rounded-2xl rounded-tr-xs p-4 sm:p-5 max-w-2xl text-sm text-slate-800 leading-relaxed shadow-xs">
                                            {!! nl2br(e($msg->body)) !!}
                                        </div>
                                    </div>
                                @else
                                    {{-- Pesan Petugas (Putih/Border, Kiri) --}}
                                    <div class="flex flex-col items-start space-y-1">
                                        <span class="text-xs font-medium text-[#0B4F8A]">
                                            Petugas {{ $consultation->office->name }} &bull; {{ $msg->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                                        </span>
                                        <div class="bg-white border border-slate-300 rounded-2xl rounded-tl-xs p-4 sm:p-5 max-w-2xl text-sm text-slate-900 leading-relaxed shadow-xs">
                                            {!! nl2br(e($msg->body)) !!}
                                        </div>
                                    </div>
                                @endif
                            @empty
                                <p class="text-sm text-slate-500 italic text-center py-6">
                                    Belum ada percakapan tercatat.
                                </p>
                            @endforelse
                        </div>

                        {{-- Formulir Kirim Tanggapan Balasan --}}
                        @if (! in_array($consultation->status->value, ['closed', 'spam'], true))
                            <div class="pt-6 border-t border-slate-100 space-y-4">
                                <h3 class="text-sm font-bold text-slate-900">
                                    Kirim Tanggapan / Jawaban Tambahan
                                </h3>

                                @if (session()->has('reply_success'))
                                    <x-alert variant="success" title="Tanggapan Terkirim">
                                        {{ session('reply_success') }}
                                    </x-alert>
                                @endif

                                <form wire:submit="sendReply" class="space-y-3">
                                    <textarea
                                        wire:model="reply_body"
                                        rows="4"
                                        placeholder="Tuliskan tanggapan tambahan jika ada data atau penjelasan yang perlu Anda tanyakan kembali..."
                                        class="w-full p-3.5 bg-white border border-slate-400 rounded-lg text-sm text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                                        required
                                        maxlength="2000"
                                    ></textarea>
                                    @error('reply_body')
                                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                                    @enderror

                                    <div class="flex justify-end">
                                        <x-button type="submit" variant="primary">
                                            <span wire:loading.remove wire:target="sendReply">Kirim Tanggapan</span>
                                            <span wire:loading wire:target="sendReply" class="inline-flex items-center gap-1.5">
                                                Mengirim...
                                            </span>
                                        </x-button>
                                    </div>
                                </form>
                            </div>
                        @else
                            <div class="pt-6 border-t border-slate-100">
                                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs text-slate-600 text-center">
                                    Tiket konsultasi ini telah berstatus <strong>Ditutup</strong>. Jika Anda memerlukan informasi atau konsultasi baru, silakan ajukan pertanyaan pada halaman pengajuan baru.
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Kolom Kanan: Linimasa Status & Umpan Balik (1/3) --}}
                <div class="space-y-6">
                    {{-- Linimasa Status Tiket --}}
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                        <h2 class="text-base font-bold text-slate-900">
                            Linimasa Status Tiket
                        </h2>

                        <ol class="relative border-l border-slate-200 ml-3 space-y-5">
                            @foreach ($statusHistories as $hist)
                                <li class="ml-4 space-y-0.5">
                                    <div class="absolute -left-1.5 mt-1.5 w-3 h-3 rounded-full border-2 border-white {{ $loop->first ? 'bg-[#0B4F8A] ring-4 ring-sky-100' : 'bg-slate-300' }}"></div>
                                    <p class="text-xs font-bold text-slate-900">
                                        {{ match($hist->to_status) {
                                            'new' => 'Tiket Baru Masuk',
                                            'in_progress' => 'Sedang Ditangani Petugas',
                                            'waiting_requester' => 'Menunggu Data Pemohon',
                                            'answered' => 'Telah Dijawab Petugas',
                                            'closed' => 'Konsultasi Selesai / Ditutup',
                                            'spam' => 'Ditandai Sebagai Spam',
                                            default => $hist->to_status,
                                        } }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        {{ $hist->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                                    </p>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    {{-- Widget Penilaian Kepuasan Layanan --}}
                    @if (in_array($consultation->status->value, ['answered', 'closed'], true))
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                            <h2 class="text-base font-bold text-slate-900">
                                Penilaian Kepuasan Layanan
                            </h2>

                            @if ($consultation->feedback)
                                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-center space-y-2">
                                    <div class="flex items-center justify-center gap-1 text-amber-500">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-5 h-5 {{ $i <= $consultation->feedback->rating ? 'text-amber-400 fill-amber-400' : 'text-slate-300' }}" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <p class="text-xs font-bold text-emerald-900">
                                        Terima Kasih Atas Penilaian Anda ({{ $consultation->feedback->rating }}/5)
                                    </p>
                                    @if ($consultation->feedback->comment)
                                        <p class="text-xs text-slate-600 italic">
                                            "{{ $consultation->feedback->comment }}"
                                        </p>
                                    @endif
                                </div>
                            @else
                                <p class="text-xs text-slate-600">
                                    Bagaimana kepuasan Anda terhadap kecepatan dan kejelasan jawaban dari petugas kami?
                                </p>

                                @if (session()->has('feedback_success'))
                                    <x-alert variant="success" title="Terima Kasih">
                                        {{ session('feedback_success') }}
                                    </x-alert>
                                @endif

                                <form wire:submit="submitRating" class="space-y-3">
                                    <div class="flex items-center justify-between gap-1">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <button
                                                type="button"
                                                wire:click="$set('feedback_rating', {{ $star }})"
                                                class="flex-1 py-2 text-sm font-bold rounded-lg border transition-colors {{ $feedback_rating === $star ? 'bg-[#0B4F8A] text-white border-[#0B4F8A]' : 'bg-slate-50 text-slate-700 border-slate-300 hover:bg-slate-100' }}"
                                            >
                                                {{ $star }}
                                            </button>
                                        @endfor
                                    </div>

                                    <div class="space-y-1">
                                        <input
                                            type="text"
                                            wire:model="feedback_comment"
                                            placeholder="Komentar singkat (opsional)..."
                                            class="w-full min-h-10 px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:border-[#0B4F8A] focus:ring-1 focus:ring-[#0B4F8A]"
                                            maxlength="500"
                                        />
                                    </div>

                                    <x-button type="submit" variant="secondary" class="w-full text-xs py-2">
                                        Kirim Penilaian Layanan
                                    </x-button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
    </div>
</div>
