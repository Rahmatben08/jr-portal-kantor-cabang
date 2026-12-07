<div class="bg-[#F8FAFC]">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-20 py-6 lg:py-10 flex flex-col gap-4">
        {{-- Tautan Kembali Mobile (Figma 153:39) --}}
        <a
            href="{{ route('public.home') }}"
            class="lg:hidden inline-flex items-center min-h-11 text-[14px] font-semibold text-[#0B4F8A] hover:underline self-start"
        >
            ← Kembali ke beranda
        </a>

        {{-- Tajuk & Pengantar (Figma 66:2 & 141:173 Desktop, 153:39 Mobile) --}}
        <div class="flex flex-col gap-2">
            <h1 class="font-bold text-[24px] leading-[30px] text-[#1E293B] lg:text-[32px] lg:leading-[40px] {{ $errors->any() ? 'lg:text-[#1E293B]' : 'lg:text-[#0B4F8A]' }}">
                <span class="lg:hidden">Konsultasi santunan online</span>
                <span class="hidden lg:inline">
                    {{ $errors->any() ? 'Formulir konsultasi santunan online' : 'Ada pertanyaan tentang santunan?' }}
                </span>
            </h1>
            <p class="lg:hidden text-[14px] leading-[21px] text-[#475569]">
                Ada pertanyaan tentang dokumen atau kantor cabang? Sampaikan di sini, petugas cabang terdekat siap membantu.
            </p>
            @if (! $errors->any())
                <p class="hidden lg:block text-[16px] leading-[24px] text-[#475569]">
                    Sampaikan pertanyaan mengenai kelengkapan dokumen atau informasi kantor cabang melalui formulir konsultasi ini.
                </p>
            @endif
        </div>

        {{-- Kotak Informasi 1: Panduan Awal (Figma 122:368 Desktop & 153:39 Mobile) --}}
        <div class="bg-white border border-[#0B4F8A] border-l-4 rounded-[8px] px-4 py-3 lg:px-5 lg:py-3.5 flex flex-col gap-1.5">
            <p class="font-bold text-[14px] lg:text-[15px] leading-[20px] text-[#0F172A]">
                <span class="lg:hidden">Sebagai panduan awal</span>
                <span class="hidden lg:inline">Panduan awal untuk Anda</span>
            </p>
            <p class="text-[13px] lg:text-[14px] leading-[20px] text-[#475569]">
                <span class="lg:hidden">Informasi yang diberikan bukan keputusan atau persetujuan klaim resmi.</span>
                <span class="hidden lg:inline">Informasi ini menjadi panduan awal, bukan persetujuan klaim resmi.</span>
            </p>
        </div>

        {{-- Kotak Informasi 2: Pengingat Privasi UU PDP (Figma 441:3002 Desktop & 153:39 Mobile) --}}
        <div class="bg-white border border-[#D97706] border-l-4 rounded-[8px] px-4 py-3 lg:px-5 lg:py-3.5 flex flex-col gap-1.5">
            <p class="font-bold text-[14px] lg:text-[15px] leading-[20px] text-[#0F172A]">
                <span class="lg:hidden">Mari jaga data pribadi Anda</span>
                <span class="hidden lg:inline">Jaga keamanan data pribadi Anda</span>
            </p>
            <p class="text-[13px] lg:text-[14px] leading-[20px] text-[#475569]">
                <span class="lg:hidden">Jangan cantumkan NIK KTP, nomor Kartu Keluarga, atau nomor rekening bank di formulir ini.</span>
                <span class="hidden lg:inline">Cukup ceritakan pertanyaan Anda. Jangan sertakan NIK, nomor Kartu Keluarga, atau nomor rekening.</span>
            </p>
        </div>

        {{-- Ringkasan Galat Validasi 08b-Konsultasi-Form-Galat (Figma 141:173 & 231:2625) --}}
        @if ($errors->any())
            @php
                $errorFieldIds = [
                    'office_id' => 'f-kantor',
                    'topic' => 'f-topik',
                    'subject' => 'f-subjek',
                    'body' => 'f-pesan',
                    'accident_date' => 'f-tanggal',
                    'requester_name' => 'f-nama',
                    'contact' => 'f-telepon',
                    'requester_email' => 'f-email',
                    'requester_phone' => 'f-telepon',
                    'consent' => 'f-consent',
                ];
            @endphp
            <div
                role="alert"
                aria-live="polite"
                class="bg-white border border-[#DC2626] border-l-4 rounded-[8px] px-4 py-3.5 lg:px-5 lg:py-3.5 flex flex-col gap-1.5"
            >
                <p class="font-bold text-[15px] leading-[21px] text-[#0F172A]">
                    <span class="lg:hidden">Terdapat kesalahan pengisian formulir</span>
                    <span class="hidden lg:inline">Mohon periksa kembali {{ $errors->count() }} isian berikut</span>
                </p>
                <p class="lg:hidden text-[13px] leading-[19px] text-[#475569]">
                    Mohon periksa kolom yang ditandai warna merah di bawah ini.
                </p>
                <ul class="space-y-1 text-[13px] lg:text-[14px] leading-[20px] text-[#475569]">
                    @foreach ($errors->getMessages() as $field => $messages)
                        @php $targetId = $errorFieldIds[$field] ?? null; @endphp
                        @foreach ($messages as $errMsg)
                            <li>
                                @if ($targetId)
                                    <a href="#{{ $targetId }}" class="hover:text-[#0B4F8A] hover:underline">
                                        • {{ $errMsg }}
                                    </a>
                                @else
                                    • {{ $errMsg }}
                                @endif
                            </li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Kartu Formulir Pertanyaan (Figma 66:33 Desktop, tanpa pembungkus kartu di 153:39 Mobile) --}}
        <form
            wire:submit="submit"
            novalidate
            class="lg:bg-white lg:border lg:border-[#E2E8F0] lg:rounded-[12px] lg:p-7 flex flex-col gap-5"
        >
            {{-- Honeypot bot protection (tersembunyi dari manusia) --}}
            <div class="hidden" aria-hidden="true">
                <label for="f-website">Jangan isi kolom ini jika Anda manusia</label>
                <input type="text" id="f-website" wire:model="honeypot" tabindex="-1" autocomplete="off" />
            </div>

            {{-- 1. Kantor Cabang Tujuan --}}
            <div class="flex flex-col gap-2">
                <label for="f-kantor" class="text-[14px] lg:text-[15px] font-semibold lg:font-medium leading-[20px] text-[#0F172A]">
                    Kantor cabang tujuan *
                </label>
                <select
                    id="f-kantor"
                    wire:model="office_id"
                    aria-invalid="{{ $errors->has('office_id') ? 'true' : 'false' }}"
                    class="w-full min-h-12 px-4 py-3 leading-[22px] rounded-[8px] bg-white border-[1.5px] {{ $errors->has('office_id') ? 'border-[#DC2626]' : 'border-[#64748B]' }} text-[15px] lg:text-[16px] text-[#0F172A] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                >
                    <option value="">Pilih kantor cabang tujuan…</option>
                    @foreach ($offices as $office)
                        <option value="{{ $office->id }}">
                            {{ $office->name }} — {{ $office->city }}, {{ $office->province }}
                        </option>
                    @endforeach
                </select>
                @error('office_id')
                    <p class="text-[13px] font-medium leading-[19px] text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            {{-- 2. Topik Pertanyaan --}}
            <div class="flex flex-col gap-2">
                <label for="f-topik" class="text-[14px] lg:text-[15px] font-semibold lg:font-medium leading-[20px] text-[#0F172A]">
                    Topik pertanyaan *
                </label>
                <select
                    id="f-topik"
                    wire:model="topic"
                    aria-invalid="{{ $errors->has('topic') ? 'true' : 'false' }}"
                    class="w-full min-h-12 px-4 py-3 leading-[22px] rounded-[8px] bg-white border-[1.5px] {{ $errors->has('topic') ? 'border-[#DC2626]' : 'border-[#64748B]' }} text-[15px] lg:text-[16px] text-[#0F172A] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                >
                    @foreach ($topics as $item)
                        <option value="{{ $item->value }}">
                            {{ $item->label() }}
                        </option>
                    @endforeach
                </select>
                @error('topic')
                    <p class="text-[13px] font-medium leading-[19px] text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            {{-- 3. Judul Pertanyaan --}}
            <div class="flex flex-col gap-1.5">
                <label for="f-subjek" class="text-[14px] lg:text-[15px] font-semibold leading-[20px] text-[#0F172A]">
                    Judul pertanyaan *
                </label>
                <input
                    id="f-subjek"
                    type="text"
                    wire:model="subject"
                    placeholder="Contoh: Kuitansi rumah sakit rujukan luar kota"
                    maxlength="200"
                    aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}"
                    class="w-full h-12 lg:h-11 px-3.5 rounded-[8px] bg-white border-[1.5px] {{ $errors->has('subject') ? 'border-[#DC2626]' : 'border-[#64748B]' }} text-[15px] lg:text-[16px] text-[#0F172A] placeholder:text-[#64748B] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                />
                @error('subject')
                    <p class="text-[13px] font-medium leading-[19px] text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            {{-- 4. Ceritakan Pertanyaan Anda --}}
            <div class="flex flex-col gap-2">
                <label for="f-pesan" class="text-[14px] lg:text-[15px] font-semibold lg:font-medium leading-[20px] text-[#0F172A]">
                    <span class="lg:hidden">Apa yang ingin Anda tanyakan? *</span>
                    <span class="hidden lg:inline">Ceritakan pertanyaan Anda *</span>
                </label>
                <textarea
                    id="f-pesan"
                    wire:model.live="body"
                    rows="4"
                    maxlength="2000"
                    placeholder="Ceritakan pertanyaan Anda di sini (minimal 15 karakter). Jangan cantumkan NIK atau nomor rekening…"
                    aria-invalid="{{ $errors->has('body') ? 'true' : 'false' }}"
                    class="w-full min-h-[112px] px-4 py-3 rounded-[8px] bg-white border-[1.5px] {{ $errors->has('body') ? 'border-[#DC2626]' : 'border-[#64748B]' }} text-[15px] lg:text-[16px] leading-[24px] text-[#0F172A] placeholder:text-[#64748B] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                ></textarea>
                <p class="text-[13px] lg:text-[14px] leading-[20px] text-[#475569]">
                    {{ strlen($body) }}/2.000 karakter · Hindari mencantumkan data pribadi sensitif.
                </p>
                @error('body')
                    <p class="text-[13px] font-medium leading-[19px] text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            {{-- 5. Tanggal Kejadian (Opsional) --}}
            <div class="flex flex-col gap-1.5">
                <label for="f-tanggal" class="text-[14px] lg:text-[15px] font-semibold lg:font-medium leading-[20px] text-[#0F172A]">
                    Tanggal kejadian kecelakaan <span class="font-normal text-[#475569]">(opsional)</span>
                </label>
                <input
                    id="f-tanggal"
                    type="date"
                    wire:model="accident_date"
                    max="{{ now('Asia/Jakarta')->toDateString() }}"
                    aria-invalid="{{ $errors->has('accident_date') ? 'true' : 'false' }}"
                    class="w-full sm:w-64 h-12 lg:h-11 px-3.5 rounded-[8px] bg-white border-[1.5px] {{ $errors->has('accident_date') ? 'border-[#DC2626]' : 'border-[#64748B]' }} text-[15px] text-[#0F172A] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                />
                @error('accident_date')
                    <p class="text-[13px] font-medium leading-[19px] text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            {{-- 6. Identitas & Kontak Balasan (Dipertahankan sesuai UU PDP & Backend — Konflik #2) --}}
            <div class="pt-4 border-t border-[#E2E8F0] flex flex-col gap-4">
                <div class="flex flex-col gap-1.5">
                    <label for="f-nama" class="text-[14px] lg:text-[15px] font-semibold leading-[20px] text-[#0F172A]">
                        Nama lengkap Anda *
                    </label>
                    <input
                        id="f-nama"
                        type="text"
                        wire:model="requester_name"
                        placeholder="Tuliskan nama lengkap Anda (minimal 3 karakter)"
                        maxlength="100"
                        aria-invalid="{{ $errors->has('requester_name') ? 'true' : 'false' }}"
                        class="w-full h-12 lg:h-11 px-3.5 rounded-[8px] bg-white border-[1.5px] {{ $errors->has('requester_name') ? 'border-[#DC2626]' : 'border-[#64748B]' }} text-[15px] lg:text-[16px] text-[#0F172A] placeholder:text-[#64748B] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                    />
                    @error('requester_name')
                        <p class="text-[13px] font-medium leading-[19px] text-[#991B1B]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <div>
                        <p class="text-[14px] lg:text-[15px] font-semibold leading-[20px] text-[#0F172A]">
                            Kontak balasan (isi minimal salah satu) *
                        </p>
                        <p class="text-[13px] leading-[19px] text-[#475569] mt-0.5">
                            Digunakan semata-mata untuk memberi kabar saat petugas mengirim jawaban konsultasi Anda.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="f-telepon" class="text-[14px] font-medium leading-[20px] text-[#0F172A]">
                                Nomor telepon / WhatsApp
                            </label>
                            <input
                                id="f-telepon"
                                type="tel"
                                wire:model="requester_phone"
                                placeholder="Contoh: 081234567890"
                                aria-invalid="{{ ($errors->has('requester_phone') || $errors->has('contact')) ? 'true' : 'false' }}"
                                class="w-full h-12 lg:h-11 px-3.5 rounded-[8px] bg-white border-[1.5px] {{ ($errors->has('requester_phone') || $errors->has('contact')) ? 'border-[#DC2626]' : 'border-[#64748B]' }} text-[15px] lg:text-[16px] text-[#0F172A] placeholder:text-[#64748B] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                            />
                            @error('requester_phone')
                                <p class="text-[13px] font-medium leading-[19px] text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="f-email" class="text-[14px] font-medium leading-[20px] text-[#0F172A]">
                                Alamat email
                            </label>
                            <input
                                id="f-email"
                                type="email"
                                wire:model="requester_email"
                                placeholder="nama@email.com"
                                aria-invalid="{{ ($errors->has('requester_email') || $errors->has('contact')) ? 'true' : 'false' }}"
                                class="w-full h-12 lg:h-11 px-3.5 rounded-[8px] bg-white border-[1.5px] {{ ($errors->has('requester_email') || $errors->has('contact')) ? 'border-[#DC2626]' : 'border-[#64748B]' }} text-[15px] lg:text-[16px] text-[#0F172A] placeholder:text-[#64748B] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                            />
                            @error('requester_email')
                                <p class="text-[13px] font-medium leading-[19px] text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @error('contact')
                        <p class="text-[13px] font-medium leading-[19px] text-[#991B1B]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- 7. Persetujuan Sah Eksplisit UU PDP No. 27 Tahun 2022 --}}
            <div class="flex flex-col gap-1.5 pt-1">
                <label for="f-consent" class="flex items-start gap-3 cursor-pointer">
                    <input
                        id="f-consent"
                        type="checkbox"
                        wire:model="consent"
                        aria-invalid="{{ $errors->has('consent') ? 'true' : 'false' }}"
                        class="mt-0.5 w-5 h-5 rounded-[4px] border-[1.5px] {{ $errors->has('consent') ? 'border-[#DC2626]' : 'border-[#64748B]' }} text-[#0B4F8A] accent-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 shrink-0"
                    />
                    <span class="text-[13px] lg:text-[14px] leading-[20px] text-[#475569]">
                        Saya memberikan persetujuan sah secara eksplisit (Pasal 20 ayat (2) huruf a UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi) agar nama dan kontak balasan saya hanya digunakan untuk menindaklanjuti konsultasi ini sesuai <a href="{{ route('public.privacy') }}" target="_blank" class="text-[#0B4F8A] font-semibold underline hover:text-[#083B66]">Kebijakan Privasi</a>.
                    </span>
                </label>
                @error('consent')
                    <p class="text-[13px] font-medium leading-[19px] text-[#991B1B] pl-8">{{ $message }}</p>
                @enderror
            </div>

            {{-- 8. Tombol Kirim Pertanyaan (Figma 66:53) --}}
            <div class="pt-1">
                <button
                    type="submit"
                    class="w-full lg:w-auto inline-flex items-center justify-center h-12 px-6 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[15px] lg:text-[16px] font-bold leading-[24px] text-white transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                >
                    <span wire:loading.remove wire:target="submit">Kirim pertanyaan →</span>
                    <span wire:loading wire:target="submit" class="inline-flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        Sedang mengirim pertanyaan…
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
