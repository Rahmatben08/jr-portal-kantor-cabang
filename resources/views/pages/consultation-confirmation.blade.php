<x-app-layout title="Konfirmasi Tiket Konsultasi">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8" x-data="{
        ticketCopied: false,
        pinCopied: false,
        copyText(text, type) {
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
    }">
        @if ($ticketCode && $plainPin)
            {{-- Header Berhasil --}}
            <div class="text-center space-y-3">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 ring-8 ring-emerald-50 mx-auto">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Pertanyaan Konsultasi Berhasil Dicatat
                </h1>
                <p class="text-sm sm:text-base text-slate-600">
                    Tiket Anda telah diteruskan ke petugas <strong>{{ $officeName }}</strong> (contoh).
                </p>
            </div>

            {{-- Peringatan Keras PIN Tampil Sekali --}}
            <x-alert variant="danger" title="PENTING — SIMPAN KODE & PIN ANDA SEKARANG">
                PIN 6-digit ini <strong>hanya tampil satu kali pada halaman ini</strong> dan tidak pernah dikirimkan melalui email demi kerahasiaan Anda. Salin atau catat sekarang sebelum menutup atau memuat ulang halaman ini.
            </x-alert>

            {{-- Kartu Kredensial Tiket & PIN --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
                {{-- Bagian Kode Tiket --}}
                <div class="space-y-2">
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                        Kode Tiket Anda:
                    </span>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-slate-50 border border-slate-200 rounded-xl">
                        <span class="font-mono text-xl sm:text-2xl font-black text-slate-900 tracking-wider">
                            {{ $ticketCode }}
                        </span>
                        <x-button
                            type="button"
                            variant="secondary"
                            class="sm:shrink-0"
                            @click="copyText('{{ $ticketCode }}', 'ticket')"
                        >
                            <span x-show="!ticketCopied">Salin Kode</span>
                            <span x-show="ticketCopied" x-cloak class="text-emerald-700 font-bold">Tersalin!</span>
                        </x-button>
                    </div>
                </div>

                {{-- Bagian PIN Rahasia --}}
                <div class="space-y-2 pt-4 border-t border-slate-100">
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                        PIN Rahasia (6 Digit):
                    </span>
                    <div class="space-y-3">
                        <div class="flex items-center justify-center gap-2 sm:gap-3">
                            @foreach (str_split($plainPin) as $digit)
                                <div class="w-11 h-14 sm:w-12 sm:h-16 flex items-center justify-center bg-sky-50 border-2 border-sky-300 rounded-xl font-mono text-2xl sm:text-3xl font-black text-[#0B4F8A] shadow-xs">
                                    {{ $digit }}
                                </div>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <span class="text-xs text-slate-500">
                                Digunakan bersama Kode Tiket untuk melacak jawaban.
                            </span>
                            <x-button
                                type="button"
                                variant="secondary"
                                class="text-xs py-1.5"
                                @click="copyText('{{ $plainPin }}', 'pin')"
                            >
                                <span x-show="!pinCopied">Salin PIN</span>
                                <span x-show="pinCopied" x-cloak class="text-emerald-700 font-bold">Tersalin!</span>
                            </x-button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi Lanjut --}}
            <div class="space-y-3 pt-2">
                <x-button
                    variant="primary"
                    href="{{ url('/konsultasi/lacak?kode=' . $ticketCode) }}"
                    class="w-full text-base py-3"
                >
                    Buka Halaman Pelacakan Tiket →
                </x-button>
                <div class="text-center">
                    <a href="{{ url('/') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 transition-colors">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        @else
            {{-- Keadaan Saat Halaman Dimuat Ulang (PIN Sudah Diamankan) --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-10 text-center space-y-6 shadow-xs">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-slate-100 text-slate-600 mx-auto">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>

                <div class="space-y-2">
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                        Informasi Kredensial Telah Diamankan
                    </h1>
                    <p class="text-sm text-slate-600 max-w-md mx-auto leading-relaxed">
                        Demi pelindungan data pribadi Anda, PIN rahasia 6-digit hanya ditampilkan sekali saat tiket pertama kali dibuat. Silakan gunakan Kode Tiket dan PIN yang telah Anda simpan pada halaman pelacakan.
                    </p>
                </div>

                <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <x-button variant="primary" href="{{ url('/konsultasi/lacak') }}" class="w-full sm:w-auto">
                        Buka Halaman Pelacakan
                    </x-button>
                    <x-button variant="outline" href="{{ url('/') }}" class="w-full sm:w-auto">
                        Kembali ke Beranda
                    </x-button>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
