<x-filament-panels::page>
    @php
        $record = $this->getRecord();
        $slaSummary = $this->getSlaSummary();
        $messages = $record->messages()->with('user')->chronological()->get();
        $statusHistories = $record->statusHistories()->with(['user', 'fromOffice', 'toOffice'])->chronological()->get();
        $cannedResponses = $this->getAvailableCannedResponses();
        $closingHistory = $statusHistories->last(static fn ($h): bool => (string) $h->to_status === 'closed');
        $closedAt = $record->closed_at ?? $closingHistory?->created_at ?? $record->updated_at;
        $closedByName = $closingHistory?->user?->name ?? $record->assignedTo?->name;
        $anonymizationMonths = $this->getAnonymizationMonths();
    @endphp

    @if ($record->anonymized_at !== null)
        {{-- Layar 14c: Detail Tiket Dianonimkan (Figma 142:140 — Desktop 1280px) --}}
        <div class="flex flex-col gap-6">
            <div class="flex min-h-[44px] flex-wrap items-center gap-2.5 text-[14px] leading-[20px] text-[#475569]">
                <a
                    href="{{ \App\Filament\Resources\Consultations\ConsultationResource::getUrl('index') }}"
                    class="inline-flex min-h-[44px] items-center font-bold text-[#475569] hover:text-[#0B4F8A] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-xs"
                >
                    ← Kembali ke kotak masuk
                </a>
            </div>

            {{-- Ringkasan Tiket + Lencana Status Terpisah (Figma 142:165 & 122:72) --}}
            <section class="flex flex-wrap items-center justify-between gap-4 rounded-[12px] border border-[#E2E8F0] bg-white p-6">
                <h1 class="text-[22px] font-bold leading-[30px] text-[#1E293B]">
                    Tiket konsultasi #{{ $record->ticket_code }}
                </h1>
                <span class="inline-flex h-[24px] items-center justify-center rounded-full border border-[#CBD5E1] bg-[#F1F5F9] px-2.5 py-1 text-[12px] font-bold text-[#475569] whitespace-nowrap">
                    {{ $record->status->adminLabel() }}
                </span>
            </section>

            {{-- Pita Keterangan Retensi Terpisah dari Status Tiket (Figma 417:2929) --}}
            <div role="note" class="flex items-center gap-2.5 rounded-[8px] border border-[#D97706] bg-[#FFFBEB] px-4 py-2.5">
                <svg class="h-4 w-4 shrink-0 text-[#78350F]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 2.5L4 5v4.5c0 3.7 2.5 6.8 6 8 3.5-1.2 6-4.3 6-8V5l-6-2.5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 10l1.75 1.75L12.75 8.25" />
                </svg>
                <p class="text-[13px] font-medium leading-normal text-[#78350F]">
                    Keterangan retensi: Data pribadi pemohon pada tiket yang telah ditutup ini sudah dianonimkan (retensi {{ $anonymizationMonths }} bulan selesai).
                </p>
            </div>

            {{-- Informasi Perlindungan Data (Figma 142:169) --}}
            <section class="flex flex-col gap-2.5 rounded-[12px] border border-[#FEF3C7] bg-[#FFFBEB] p-6 leading-[26px]">
                <h2 class="text-[18px] font-bold text-[#1E293B]">
                    Masa penyimpanan {{ $anonymizationMonths }} bulan telah berakhir
                </h2>
                <p class="text-[16px] text-[#475569]">
                    Tiket ini telah ditutup lebih dari {{ $anonymizationMonths }} bulan. Mengacu pada prinsip pelindungan data pribadi (UU No. 27 Tahun 2022), seluruh identitas dan kontak pemohon telah dihapus secara permanen untuk melindungi privasi.
                </p>
            </section>

            {{-- Detail Tiket Teranonimkan (Figma 142:172) --}}
            <section class="flex flex-col rounded-[12px] border border-[#E2E8F0] bg-white px-6 py-3">
                <div class="flex flex-col gap-1 border-b border-[#E2E8F0] py-4 sm:flex-row sm:items-center sm:gap-8">
                    <span class="text-[15px] font-bold leading-[24px] text-[#1E293B] sm:w-[240px] shrink-0">Nama pemohon</span>
                    <span class="text-[16px] leading-[26px] text-[#475569]">Dihapus untuk melindungi privasi</span>
                </div>
                <div class="flex flex-col gap-1 border-b border-[#E2E8F0] py-4 sm:flex-row sm:items-center sm:gap-8">
                    <span class="text-[15px] font-bold leading-[24px] text-[#1E293B] sm:w-[240px] shrink-0">Nomor kontak / WhatsApp</span>
                    <span class="text-[16px] leading-[26px] text-[#475569]">Dihapus untuk melindungi privasi</span>
                </div>
                <div class="flex flex-col gap-1 border-b border-[#E2E8F0] py-4 sm:flex-row sm:items-center sm:gap-8">
                    <span class="text-[15px] font-bold leading-[24px] text-[#1E293B] sm:w-[240px] shrink-0">Email pemohon</span>
                    <span class="text-[16px] leading-[26px] text-[#475569]">Dihapus untuk melindungi privasi</span>
                </div>
                <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:gap-8">
                    <span class="text-[15px] font-bold leading-[24px] text-[#1E293B] sm:w-[240px] shrink-0">Uraian pertanyaan</span>
                    <span class="text-[16px] leading-[26px] text-[#475569]">Pertanyaan telah dibersihkan dari data pribadi untuk arsip statistik pelayanan publik.</span>
                </div>
            </section>
        </div>
    @elseif ($record->isClosed())
        {{-- Layar 14b: Detail Tiket Ditutup (Figma 142:78 — Desktop 1280px) --}}
        <div class="flex flex-col gap-6">
            <div class="flex min-h-[44px] flex-wrap items-center gap-2.5 text-[14px] leading-[20px] text-[#475569]">
                <a
                    href="{{ \App\Filament\Resources\Consultations\ConsultationResource::getUrl('index') }}"
                    class="inline-flex min-h-[44px] items-center font-bold text-[#475569] hover:text-[#0B4F8A] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-xs"
                >
                    ← Kembali ke kotak masuk
                </a>
            </div>

            {{-- Judul dan Status Selesai (Figma 142:103) --}}
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-[22px] font-bold leading-[30px] text-[#1E293B]">
                    Tiket konsultasi #{{ $record->ticket_code }}
                </h1>

                <div class="inline-flex items-center justify-center rounded-[18px] bg-[#E2E8F0] px-4 py-2 text-[12px] font-bold leading-[18px] text-[#166534]">
                    <span>Selesai · </span><span>{{ $record->status->adminLabel() }}</span>
                </div>
            </div>

            {{-- Ringkasan Penyelesaian (Figma 142:107) --}}
            <section class="flex flex-col gap-3 rounded-[12px] bg-[#F0FDF4] p-6">
                <h2 class="text-[17px] font-bold leading-[24px] text-[#166534]">
                    Konsultasi Anda sudah selesai
                </h2>
                <div class="text-[15px] leading-[24px] text-[#475569]">
                    <p>
                        Tiket ditutup pada {{ $closedAt->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y') }}, pukul {{ $closedAt->timezone('Asia/Jakarta')->format('H:i') }} WIB{{ filled($closedByName) ? ' oleh '.$closedByName : '' }}.
                    </p>
                    <p>
                        {{ filled($closingHistory?->note) ? $closingHistory->note : 'Seluruh tanggapan telah dicatat dan percakapan kini berstatus arsip terkunci.' }}
                    </p>
                </div>
            </section>

            {{-- Arsip Percakapan Terkunci (Figma 142:110) --}}
            <section class="flex flex-col gap-6 rounded-[12px] border border-[#E2E8F0] bg-white p-6">
                <h2 class="text-[17px] font-bold leading-[24px] text-[#1E293B]">
                    Riwayat percakapan · Arsip terkunci
                </h2>

                <div class="flex flex-col gap-5 text-[15px] leading-[26px] text-[#172B4D]">
                    @forelse ($messages as $msg)
                        @if ($msg->is_internal)
                            <div class="rounded-[8px] border border-[#FEF3C7] bg-[#FFFBEB] p-4">
                                <p class="text-[13px] font-bold text-[#78350F]">
                                    Catatan internal · Hanya staf · {{ $msg->user?->name ?? 'Staf' }} · {{ $msg->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y, H:i') }} WIB
                                </p>
                                <p class="mt-1 whitespace-pre-line font-normal text-[#665338]">{{ $msg->body }}</p>
                            </div>
                        @else
                            <div>
                                <p class="font-bold text-[#172B4D]">
                                    {{ $msg->sender_type->value === 'requester' ? 'Pemohon' : 'Petugas Layanan' }} &nbsp;·&nbsp; {{ $msg->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y, H:i') }} WIB
                                </p>
                                <p class="whitespace-pre-line font-normal text-[#172B4D]">{{ $msg->body }}</p>
                            </div>
                        @endif
                    @empty
                        <p class="text-[#475569]">Belum ada riwayat percakapan tercatat.</p>
                    @endforelse
                </div>
            </section>

            {{-- Informasi Balasan Terkunci (Figma 142:113) --}}
            <section class="flex flex-col gap-3 rounded-[12px] bg-[#F1F5F9] p-6">
                <h2 class="text-[16px] font-bold leading-[24px] text-[#1E293B]">
                    Masih ada yang ingin ditanyakan?
                </h2>
                <p class="text-[15px] leading-[24px] text-[#475569]">
                    Percakapan ini sudah ditutup, jadi Anda tidak dapat mengirim balasan di sini. Jika ada pertanyaan lain, silakan buat tiket konsultasi baru melalui portal publik. Petugas siap membantu Anda kembali.
                </p>
            </section>

            @if ($record->feedback)
                <section class="flex flex-col gap-3 rounded-[12px] border border-[#E2E8F0] bg-white p-6">
                    <h2 class="text-[16px] font-bold leading-[20px] text-[#0F172A]">Penilaian pemohon</h2>
                    <div class="flex items-center gap-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="text-xl {{ $i <= $record->feedback->rating ? 'text-[#D97706]' : 'text-[#CBD5E1]' }}">★</span>
                        @endfor
                        <span class="ml-2 text-[14px] font-bold text-[#0F172A]">({{ $record->feedback->rating }}/5)</span>
                    </div>
                    @if ($record->feedback->comment)
                        <p class="rounded-[8px] bg-[#F8FAFC] p-3 text-[13px] italic text-[#475569]">
                            "{{ $record->feedback->comment }}"
                        </p>
                    @endif
                </section>
            @endif
        </div>
    @else
    <div class="flex flex-col gap-6">
        {{-- Tautan Kembali & Nomor Tiket (Figma 70:28) --}}
        <div class="flex min-h-[44px] flex-wrap items-center gap-2.5 text-[14px] leading-[20px] text-[#475569]">
            <a
                href="{{ \App\Filament\Resources\Consultations\ConsultationResource::getUrl('index') }}"
                class="inline-flex min-h-[44px] items-center font-bold text-[#475569] hover:text-[#0B4F8A] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-xs"
            >
                ← Kembali ke kotak masuk
            </a>
            <span aria-hidden="true">•</span>
            <span class="font-medium">Tiket #{{ $record->ticket_code }}</span>
        </div>

        {{-- Ringkasan Tiket (Figma 70:32) --}}
        <section class="flex flex-col justify-between gap-4 rounded-[12px] border border-[#CBD5E1] bg-white p-6 lg:flex-row lg:items-center">
            <div class="flex flex-col gap-2 min-w-0">
                <h1 class="text-[24px] font-bold leading-[32px] text-[#0F172A]">
                    {{ $record->subject }}
                </h1>
                <p class="text-[14px] leading-[20px] text-[#475569]">
                    Diajukan oleh {{ $record->requester_name }} • {{ $record->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j F Y, H:i') }} WIB
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <span class="inline-flex items-center rounded-[20px] px-3 py-2 text-[14px] font-bold leading-[20px]
                    {{ $record->status->value === 'new' ? 'bg-[#EFF6FF] text-[#0B4F8A]' : '' }}
                    {{ $record->status->value === 'in_progress' ? 'bg-[#EFF6FF] text-[#0B4F8A]' : '' }}
                    {{ $record->status->value === 'waiting_requester' ? 'bg-[#FFFBEB] text-[#92400E]' : '' }}
                    {{ $record->status->value === 'answered' ? 'bg-[#F0FDF4] text-[#166534]' : '' }}
                    {{ $record->status->value === 'closed' ? 'bg-[#F1F5F9] text-[#475569]' : '' }}
                    {{ $record->status->value === 'spam' ? 'bg-[#FEF2F2] text-[#991B1B]' : '' }}
                ">
                    {{ $record->status->adminLabel() }}
                </span>

                <span class="inline-flex items-center rounded-[20px] px-3 py-2 text-[14px] font-bold leading-[20px]
                    {{ $slaSummary['is_breached'] ? 'bg-[#FEF2F2] text-[#991B1B]' : 'bg-[#FFFBEB] text-[#92400E]' }}
                ">
                    {{ $slaSummary['label'] }}
                </span>
            </div>
        </section>

        {{-- Dua Kolom Utama: Percakapan (760px) & Informasi/Tindak Lanjut (400px) — Figma 70:41 --}}
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            {{-- Kolom Kiri: Percakapan + Tulis Balasan / Catatan Internal (Figma 70:42) --}}
            <div class="flex flex-col gap-4 lg:col-span-8">
                @foreach ($messages as $msg)
                    @if ($msg->is_internal)
                        {{-- Catatan Internal · Hanya Staf (Figma 70:48) --}}
                        <article class="flex flex-col gap-3 rounded-[12px] border border-[#FEF3C7] bg-[#FFFBEB] p-6">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-[4px] bg-[#FEF3C7] px-2 py-1 text-[12px] font-bold leading-[20px] text-[#78350F]">
                                    Catatan internal · Hanya staf
                                </span>
                                <span class="text-[12px] leading-[20px] text-[#475569]">
                                    {{ $msg->user?->name ?? 'Staf' }} • {{ $msg->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y, H:i') }} WIB
                                </span>
                            </div>
                            <div class="whitespace-pre-line text-[16px] leading-[24px] text-[#665338]">{{ $msg->body }}</div>
                        </article>
                    @elseif ($msg->sender_type->value === 'requester')
                        {{-- Pesan Pemohon (Figma 70:43) --}}
                        <article class="flex flex-col gap-3 rounded-[12px] border border-[#E2E8F0] bg-[#F1F5F9] p-6">
                            <div class="flex flex-wrap items-center justify-between gap-2 leading-[20px]">
                                <span class="text-[14px] font-bold text-[#0F172A]">
                                    {{ $record->requester_name }} · Pemohon
                                </span>
                                <span class="text-[12px] text-[#475569]">
                                    {{ $msg->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y, H:i') }} WIB
                                </span>
                            </div>
                            <div class="whitespace-pre-line text-[16px] leading-[24px] text-[#334155]">{{ $msg->body }}</div>
                        </article>
                    @else
                        {{-- Balasan Petugas (Figma 70:54) --}}
                        <article class="flex flex-col gap-3 rounded-[12px] border border-[#CBD5E1] border-l-[3px] bg-white p-6">
                            <div class="flex flex-wrap items-center justify-between gap-2 leading-[20px]">
                                <span class="text-[14px] font-bold text-[#0F172A]">
                                    {{ $msg->user?->name ?? 'Petugas Layanan' }} · Petugas Layanan
                                </span>
                                <span class="text-[12px] text-[#475569]">
                                    {{ $msg->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y, H:i') }} WIB
                                </span>
                            </div>
                            <div class="whitespace-pre-line text-[16px] leading-[24px] text-[#334155]">{{ $msg->body }}</div>
                        </article>
                    @endif
                @endforeach

                {{-- Kotak Tulis Balasan atau Catatan Internal (Figma 70:59) --}}
                @if (! $record->isClosed())
                    <section class="flex flex-col gap-4 rounded-[12px] border border-[#E2E8F0] bg-white p-6">
                        <h2 class="text-[16px] font-bold leading-[20px] text-[#0F172A]">
                            Tulis balasan atau catatan internal
                        </h2>

                        <div class="flex flex-wrap items-center gap-2.5 text-[14px] leading-[20px] text-[#475569]">
                            <label for="jr-canned-select" class="font-normal">Gunakan templat:</label>
                            <select
                                id="jr-canned-select"
                                wire:model.live="selectedCannedResponseId"
                                class="min-h-[40px] rounded-[6px] border border-[#64748B] bg-[#F8FAFC] px-3 py-1.5 text-[14px] font-medium text-[#475569] focus:border-[#0B4F8A] focus:outline-none"
                            >
                                <option value="">Pilih templat balasan...</option>
                                @foreach ($cannedResponses as $canned)
                                    <option value="{{ $canned->id }}">{{ $canned->title }}</option>
                                @endforeach
                            </select>

                            <label for="jr-reply-status" class="ml-auto font-normal">Status setelah dibalas:</label>
                            <select
                                id="jr-reply-status"
                                wire:model="replyStatus"
                                class="min-h-[40px] rounded-[6px] border border-[#64748B] bg-[#F8FAFC] px-3 py-1.5 text-[14px] font-medium text-[#0F172A] focus:border-[#0B4F8A] focus:outline-none"
                            >
                                <option value="answered">Dijawab</option>
                                <option value="waiting_requester">Menunggu penanya</option>
                            </select>
                        </div>

                        <div>
                            <label for="jr-reply-body" class="sr-only">Isi balasan atau catatan internal</label>
                            <textarea
                                id="jr-reply-body"
                                wire:model="replyBody"
                                rows="4"
                                placeholder="Tulis balasan untuk pemohon, atau gunakan templat di atas…"
                                class="w-full rounded-[6px] border border-[#64748B] bg-white px-4 py-3 text-[14px] leading-[20px] text-[#0F172A] placeholder-[#475569] focus:border-[#0B4F8A] focus:outline-none"
                            ></textarea>
                            @error('replyBody')
                                <p role="alert" class="mt-1.5 text-[13px] font-medium text-[#DC2626]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button
                                type="button"
                                wire:click="sendInlineReply"
                                wire:loading.attr="disabled"
                                class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-[8px] bg-[#0B4F8A] px-4 py-3 text-[14px] font-bold leading-[20px] text-white hover:bg-[#083B66] transition-colors"
                            >
                                Kirim balasan ke pemohon
                            </button>

                            <button
                                type="button"
                                wire:click="saveInlineInternalNote"
                                wire:loading.attr="disabled"
                                class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-[8px] border border-[#64748B] border-l-4 bg-white px-4 py-3 text-[14px] font-bold leading-[20px] text-[#475569] hover:bg-[#F8FAFC] transition-colors"
                            >
                                Simpan catatan internal
                            </button>
                        </div>
                    </section>
                @endif
            </div>

            {{-- Kolom Kanan: Informasi Pemohon + Penanggung Jawab & Tindak Lanjut (Figma 70:73) --}}
            <aside class="flex flex-col gap-5 lg:col-span-4">
                {{-- Informasi Pemohon (Privasi UU PDP) — Figma 70:74 --}}
                <section class="flex flex-col gap-5 rounded-[12px] border border-[#E2E8F0] bg-white p-6">
                    <h2 class="text-[16px] font-bold leading-[20px] text-[#0F172A]">
                        Informasi pemohon (Privasi UU PDP)
                    </h2>

                    <div class="flex flex-col gap-1 text-[14px] leading-[20px]">
                        <span class="text-[#475569]">Nama pemohon</span>
                        <span class="font-semibold text-[#0F172A]">{{ $record->requester_name }}</span>
                    </div>

                    <div class="flex flex-col gap-1 text-[14px] leading-[20px]">
                        <span class="text-[#475569]">Nomor kontak</span>
                        <span class="font-semibold text-[#0F172A]">{{ \App\Filament\Resources\Consultations\Pages\ViewConsultation::maskPhone($record->requester_phone) }}</span>
                    </div>

                    <div class="flex flex-col gap-1 text-[14px] leading-[20px]">
                        <span class="text-[#475569]">Email</span>
                        <span class="font-semibold text-[#0F172A]">{{ \App\Filament\Resources\Consultations\Pages\ViewConsultation::maskEmail($record->requester_email) }}</span>
                    </div>

                    <div class="flex flex-col gap-1 text-[14px] leading-[20px]">
                        <span class="text-[#475569]">Kantor cabang tujuan</span>
                        <span class="font-semibold text-[#0F172A]">{{ $record->office?->name ?? '—' }}</span>
                    </div>
                </section>

                {{-- Penanggung Jawab & Tindak Lanjut — Figma 70:88 --}}
                <section class="flex flex-col gap-5 rounded-[12px] border border-[#E2E8F0] bg-white p-6">
                    <h2 class="text-[16px] font-bold leading-[20px] text-[#0F172A]">
                        Penanggung jawab &amp; tindak lanjut
                    </h2>

                    <div class="flex flex-col gap-2">
                        <span class="text-[14px] leading-[20px] text-[#475569]">Petugas penanggung jawab</span>
                        <div class="flex min-h-[44px] items-center rounded-[6px] border border-[#64748B] px-3 py-2 text-[14px] font-medium leading-[20px] text-[#475569]">
                            {{ $record->assignedTo?->name ?? 'Belum ditugaskan' }}
                        </div>
                    </div>

                    @if (! $record->isClosed())
                        <div class="flex flex-col gap-2.5">
                            <button
                                type="button"
                                wire:click="mountAction('close_ticket')"
                                class="inline-flex h-[44px] w-full cursor-pointer items-center justify-center gap-2 rounded-[6px] border border-[#14532D] bg-white px-4 py-2.5 text-[14px] font-bold leading-[20px] text-[#166534] hover:bg-[#F0FDF4] transition-colors"
                            >
                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.5l3 3 7-7" />
                                </svg>
                                <span>Tandai tiket selesai</span>
                            </button>

                            <button
                                type="button"
                                wire:click="mountAction('escalate')"
                                class="inline-flex h-[44px] w-full cursor-pointer items-center justify-center rounded-[6px] border border-[#CBD5E1] bg-[#F8FAFC] px-4 py-2.5 text-[14px] font-semibold leading-[20px] text-[#475569] hover:bg-[#F1F5F9] transition-colors"
                            >
                                Alihkan ke cabang lain
                            </button>
                        </div>
                    @endif

                    @if (auth()->user()?->isSuperAdmin() && $record->anonymized_at === null)
                        <button
                            type="button"
                            wire:click="mountAction('anonymize')"
                            class="inline-flex h-[44px] w-full cursor-pointer items-center justify-center rounded-[6px] border border-[#FECACA] bg-[#FEF2F2] px-4 py-2.5 text-[13px] font-bold leading-[20px] text-[#991B1B] hover:bg-[#FEE2E2] transition-colors"
                        >
                            Anonimkan data pemohon
                        </button>
                    @endif
                </section>

                {{-- Penilaian Kepuasan Pemohon (jika ada) --}}
                @if ($record->feedback)
                    <section class="flex flex-col gap-3 rounded-[12px] border border-[#E2E8F0] bg-white p-6">
                        <h2 class="text-[16px] font-bold leading-[20px] text-[#0F172A]">Penilaian pemohon</h2>
                        <div class="flex items-center gap-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="text-xl {{ $i <= $record->feedback->rating ? 'text-[#D97706]' : 'text-[#CBD5E1]' }}">★</span>
                            @endfor
                            <span class="ml-2 text-[14px] font-bold text-[#0F172A]">({{ $record->feedback->rating }}/5)</span>
                        </div>
                        @if ($record->feedback->comment)
                            <p class="rounded-[8px] bg-[#F8FAFC] p-3 text-[13px] italic text-[#475569]">
                                "{{ $record->feedback->comment }}"
                            </p>
                        @endif
                    </section>
                @endif

                {{-- Riwayat Perjalanan Tiket (kronologis deterministik) --}}
                @if ($statusHistories->isNotEmpty())
                    <section class="flex flex-col gap-4 rounded-[12px] border border-[#E2E8F0] bg-white p-6">
                        <h2 class="text-[16px] font-bold leading-[20px] text-[#0F172A]">Riwayat perjalanan tiket</h2>
                        <ul role="list" class="flex flex-col gap-3">
                            @foreach ($statusHistories as $history)
                                <li class="border-l-2 border-[#CBD5E1] pl-3 text-[13px] leading-[19px]">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-semibold text-[#0F172A]">
                                            {{ \App\Enums\ConsultationStatus::tryFrom((string) $history->to_status)?->adminLabel() ?? $history->to_status }}
                                        </span>
                                        <time class="text-[12px] text-[#64748B]" datetime="{{ $history->created_at->toIso8601String() }}">
                                            {{ $history->created_at->timezone('Asia/Jakarta')->format('d/m H:i') }} WIB
                                        </time>
                                    </div>
                                    @if ($history->user)
                                        <p class="text-[12px] text-[#64748B]">oleh {{ $history->user->name }}</p>
                                    @endif
                                    @if ($history->from_office_id && $history->to_office_id)
                                        <p class="mt-0.5 text-[12px] font-medium text-[#0B4F8A]">
                                            Eskalasi: {{ $history->fromOffice?->name }} → {{ $history->toOffice?->name }}
                                        </p>
                                    @endif
                                    @if ($history->note)
                                        <p class="mt-1 text-[12px] text-[#475569]">{{ $history->note }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </aside>
        </div>
    </div>
    @endif
</x-filament-panels::page>
