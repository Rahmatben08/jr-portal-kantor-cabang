<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    {{-- Breadcrumb Navigasi --}}
    <x-breadcrumb :items="[['label' => 'Kirim Pertanyaan Konsultasi']]" />

    {{-- Header Halaman --}}
    <div class="space-y-2">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Kirim Pertanyaan Konsultasi Santunan
        </h1>
        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
            Ajukan pertanyaan seputar kelengkapan dokumen persyaratan atau informasi layanan kantor kepada petugas cabang terkait.
        </p>
    </div>

    {{-- Kotak Peringatan Larangan Data Sensitif UU PDP --}}
    <x-alert variant="warning" title="Penting: Jangan Tuliskan Data Kependudukan & Perbankan">
        Demi keamanan dan pelindungan data pribadi Anda sesuai UU PDP No. 27/2022, <strong>DILARANG</strong> menuliskan NIK KTP, nomor Kartu Keluarga (KK), atau nomor rekening bank pada formulir ini.
    </x-alert>

    {{-- Galat Pembatasan Laju Akses --}}
    @error('rate_limit')
        <x-alert variant="danger" title="Akses Dibatasi Sementara">
            {{ $message }}
        </x-alert>
    @enderror

    {{-- Formulir Konsultasi --}}
    <form wire:submit="submit" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
        {{-- Honeypot bot protection (tersembunyi dari manusia) --}}
        <div class="hidden" aria-hidden="true">
            <label for="f-website">Jangan isi kolom ini jika Anda manusia</label>
            <input type="text" id="f-website" wire:model="honeypot" tabindex="-1" autocomplete="off" />
        </div>

        {{-- Kantor Cabang Tujuan --}}
        <div class="space-y-1.5">
            <label for="f-kantor" class="block text-sm font-semibold text-slate-900">
                Kantor Cabang Tujuan <span class="text-rose-600">*</span>
            </label>
            <select
                id="f-kantor"
                wire:model="office_id"
                class="w-full min-h-11 px-3.5 py-2.5 bg-white border border-slate-400 rounded-lg text-sm text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                required
            >
                <option value="">Pilih Kantor Cabang Penangan...</option>
                @foreach ($offices as $office)
                    <option value="{{ $office->id }}">
                        {{ $office->name }} ({{ $office->city }}, {{ $office->province }})
                    </option>
                @endforeach
            </select>
            @error('office_id')
                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        {{-- Topik Pertanyaan --}}
        <div class="space-y-1.5">
            <label for="f-topik" class="block text-sm font-semibold text-slate-900">
                Topik Pertanyaan <span class="text-rose-600">*</span>
            </label>
            <select
                id="f-topik"
                wire:model="topic"
                class="w-full min-h-11 px-3.5 py-2.5 bg-white border border-slate-400 rounded-lg text-sm text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                required
            >
                @foreach ($topics as $item)
                    <option value="{{ $item->value }}">
                        {{ $item->label() }}
                    </option>
                @endforeach
            </select>
            @error('topic')
                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        {{-- Subjek Pertanyaan --}}
        <div class="space-y-1.5">
            <label for="f-subjek" class="block text-sm font-semibold text-slate-900">
                Subjek Pertanyaan <span class="text-rose-600">*</span>
            </label>
            <input
                id="f-subjek"
                type="text"
                wire:model="subject"
                placeholder="Contoh: Konfirmasi kelengkapan berkas santunan luka-luka"
                class="w-full min-h-11 px-3.5 py-2.5 bg-white border border-slate-400 rounded-lg text-sm text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                required
                maxlength="200"
            />
            @error('subject')
                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        {{-- Rincian Pertanyaan --}}
        <div class="space-y-1.5">
            <div class="flex items-center justify-between">
                <label for="f-pesan" class="block text-sm font-semibold text-slate-900">
                    Rincian Pertanyaan / Kronologi <span class="text-rose-600">*</span>
                </label>
                <span class="text-xs text-slate-500 font-mono">
                    {{ strlen($body) }} / 2.000 karakter
                </span>
            </div>
            <textarea
                id="f-pesan"
                wire:model.live="body"
                rows="5"
                placeholder="Tuliskan pertanyaan Anda secara runtut dan jelas. Jangan mencantumkan NIK atau nomor rekening..."
                class="w-full p-3.5 bg-white border border-slate-400 rounded-lg text-sm text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                required
                maxlength="2000"
            ></textarea>
            @error('body')
                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tanggal Kejadian (Opsional) --}}
        <div class="space-y-1.5">
            <label for="f-tanggal" class="block text-sm font-semibold text-slate-900">
                Tanggal Kejadian Kecelakaan <span class="text-xs font-normal text-slate-500">(Opsional bila relevan)</span>
            </label>
            <input
                id="f-tanggal"
                type="date"
                wire:model="accident_date"
                max="{{ now('Asia/Jakarta')->toDateString() }}"
                class="w-full sm:w-64 min-h-11 px-3.5 py-2.5 bg-white border border-slate-400 rounded-lg text-sm text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
            />
            @error('accident_date')
                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        {{-- Identitas Pemohon --}}
        <div class="space-y-1.5 pt-2 border-t border-slate-100">
            <label for="f-nama" class="block text-sm font-semibold text-slate-900">
                Nama Lengkap Anda <span class="text-rose-600">*</span>
            </label>
            <input
                id="f-nama"
                type="text"
                wire:model="requester_name"
                placeholder="Nama lengkap penanya"
                class="w-full min-h-11 px-3.5 py-2.5 bg-white border border-slate-400 rounded-lg text-sm text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                required
                maxlength="100"
            />
            @error('requester_name')
                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        {{-- Kontak Balasan (Minimal Satu) --}}
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 sm:p-5 space-y-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">
                    Kontak Balasan (Wajib Isi Minimal Satu) <span class="text-rose-600">*</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Digunakan untuk menyampaikan pemberitahuan saat petugas mengirimkan jawaban atas konsultasi Anda.
                </p>
            </div>

            @error('contact')
                <div class="p-3 bg-rose-50 border border-rose-200 rounded-lg text-xs font-semibold text-rose-800">
                    {{ $message }}
                </div>
            @enderror

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="f-email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Alamat Email
                    </label>
                    <input
                        id="f-email"
                        type="email"
                        wire:model="requester_email"
                        placeholder="nama@email.com"
                        class="w-full min-h-11 px-3.5 py-2.5 bg-white border border-slate-400 rounded-lg text-sm text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                    />
                    @error('requester_email')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="f-telepon" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Nomor Telepon / WhatsApp
                    </label>
                    <input
                        id="f-telepon"
                        type="tel"
                        wire:model="requester_phone"
                        placeholder="Contoh: 081234567890"
                        class="w-full min-h-11 px-3.5 py-2.5 bg-white border border-slate-400 rounded-lg text-sm text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                    />
                    @error('requester_phone')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Persetujuan Pemrosesan Data Pribadi --}}
        <div class="pt-2">
            <label class="flex items-start gap-3 cursor-pointer">
                <input
                    type="checkbox"
                    wire:model="consent"
                    class="mt-1 w-4 h-4 text-[#0B4F8A] border-slate-400 rounded focus:ring-[#0B4F8A]"
                    required
                />
                <span class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                    Saya menyetujui pemrosesan data identitas kontak di atas semata-mata untuk keperluan komunikasi konsultasi santunan sesuai <a href="{{ route('public.privacy') }}" target="_blank" class="text-[#0B4F8A] font-semibold underline hover:text-[#093D6B]">Kebijakan Privasi</a> (UU No. 27/2022).
                </span>
            </label>
            @error('consent')
                <p class="text-xs text-rose-600 mt-1.5 font-medium pl-7">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol Kirim Pertanyaan --}}
        <div class="pt-4 border-t border-slate-100">
            <x-button type="submit" variant="primary" class="w-full text-base py-3">
                <span wire:loading.remove wire:target="submit">Kirim Pertanyaan Konsultasi</span>
                <span wire:loading wire:target="submit" class="inline-flex items-center gap-2">
                    <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    Sedang Mengirim Pertanyaan...
                </span>
            </x-button>
        </div>
    </form>
</div>
