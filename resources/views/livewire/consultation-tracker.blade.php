<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    @if (! $consultation)
        {{-- ========================================== --}}
        {{-- KEADAAN A: FORMULIR VERIFIKASI KODE & PIN  --}}
        {{-- ========================================== --}}
        <div class="max-w-xl mx-auto space-y-8">
            <x-breadcrumb :items="[['label' => 'Lacak Tiket Konsultasi']]" />

            <div class="space-y-2 text-center">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Lacak Status & Balasan Konsultasi
                </h1>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Masukkan Kode Tiket dan PIN rahasia 6 digit untuk membaca tanggapan resmi dari petugas kantor cabang.
                </p>
            </div>

            {{-- Pesan Galat Anti-Enumerasi / Lockout --}}
            @error('verification')
                <x-alert variant="danger" title="Pemeriksaan Kredensial Tiket">
                    {{ $message }}
                </x-alert>
            @enderror

            <form wire:submit="verify" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
                {{-- Input Kode Tiket --}}
                <div class="space-y-1.5">
                    <label for="track-code" class="block text-sm font-semibold text-slate-900">
                        Kode Tiket <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="track-code"
                        type="text"
                        wire:model="ticket_code"
                        placeholder="Contoh: KS-20261121-7A3F"
                        class="w-full min-h-11 px-3.5 py-2.5 bg-white border border-slate-400 rounded-lg font-mono text-base uppercase text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                        required
                    />
                    @error('ticket_code')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input PIN Rahasia (6 Digit) --}}
                <div class="space-y-1.5">
                    <label for="track-pin" class="block text-sm font-semibold text-slate-900">
                        PIN Rahasia (6 Digit Angka) <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="track-pin"
                        type="password"
                        wire:model="pin"
                        placeholder="••••••"
                        maxlength="6"
                        inputmode="numeric"
                        class="w-full min-h-11 px-3.5 py-2.5 bg-white border border-slate-400 rounded-lg font-mono text-center tracking-widest text-xl text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                        required
                    />
                    <span class="block text-xs text-slate-500">
                        Masukkan 6 digit angka PIN yang Anda peroleh saat membuat tiket.
                    </span>
                    @error('pin')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol Verifikasi --}}
                <div class="pt-2">
                    <x-button type="submit" variant="primary" class="w-full text-base py-3">
                        <span wire:loading.remove wire:target="verify">Buka Tiket Konsultasi →</span>
                        <span wire:loading wire:target="verify" class="inline-flex items-center gap-2">
                            <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            Memeriksa Kredensial...
                        </span>
                    </x-button>
                </div>
            </form>

            <div class="text-center text-xs text-slate-500 space-y-1">
                <p>Belum memiliki tiket konsultasi? <a href="{{ route('public.consultation.form') }}" class="text-[#0B4F8A] font-semibold underline">Ajukan pertanyaan baru</a></p>
            </div>
        </div>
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
                                    @if ($hist->note)
                                        <p class="text-xs text-slate-600 bg-slate-50 rounded p-1.5 mt-1">
                                            {{ $hist->note }}
                                        </p>
                                    @endif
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
