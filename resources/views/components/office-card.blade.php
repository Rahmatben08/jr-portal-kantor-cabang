@props([
    'office',
])

<article class="bg-white rounded-xl border border-slate-200 shadow-xs hover:shadow-md hover:border-sky-300 transition-all p-5 flex flex-col justify-between h-full group">
    <div class="space-y-3">
        <!-- Lencana Tipe & Verifikasi -->
        <div class="flex items-center justify-between flex-wrap gap-2">
            <x-badge type="info">
                {{ $office->type->label() }}
            </x-badge>

            @if ($office->verified_at)
                <span class="text-xs text-slate-500 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Terverifikasi
                </span>
            @endif
        </div>

        <!-- Nama Kantor -->
        <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-[#0B4F8A] transition-colors leading-snug">
            <a href="{{ url('/kantor/' . $office->slug) }}" class="focus-visible:outline-2 focus-visible:outline-[#0B4F8A] rounded">
                {{ $office->name }}
            </a>
        </h3>

        <!-- Alamat -->
        <p class="text-xs sm:text-sm text-slate-600 line-clamp-2 leading-relaxed">
            {{ $office->address }}
        </p>

        <!-- Informasi Lokasi & Kontak -->
        <div class="space-y-1.5 pt-2 border-t border-slate-100 text-xs text-slate-600">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                </svg>
                <span>{{ $office->city }}, {{ $office->province }}</span>
            </div>

            @if ($office->phone)
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                    </svg>
                    <span>{{ $office->phone }}</span>
                </div>
            @endif

            @if ($office->hours_note && $office->hours_source !== null && $office->hours_source !== \App\Enums\OfficeHoursSource::Unknown)
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="truncate">{{ $office->hours_note }}</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="pt-4 mt-3 border-t border-slate-100">
        <a href="{{ url('/kantor/' . $office->slug) }}" class="inline-flex items-center justify-center w-full min-h-11 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-[#0B4F8A] bg-sky-50 hover:bg-sky-100 rounded-lg transition-colors border border-sky-200 focus-visible:outline-2 focus-visible:outline-[#0B4F8A]">
            Lihat Detail Kantor & Rute
        </a>
    </div>
</article>
