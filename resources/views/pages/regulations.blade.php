<x-app-layout title="Dasar Hukum & Besaran Santunan">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <x-breadcrumb :items="[['label' => 'Dasar Hukum & Besaran Santunan']]" />

        <div class="space-y-2">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Dasar Hukum & Besaran Santunan Resmi
            </h1>
            <p class="text-sm sm:text-base text-slate-600 max-w-3xl leading-relaxed">
                Seluruh besaran santunan dan mekanisme penjaminan kecelakaan PT Jasa Raharja bersumber murni dari teks peraturan perundang-undangan Republik Indonesia yang berlaku secara sah.
            </p>
        </div>

        <!-- Tabel Peraturan Perundang-undangan -->
        <x-card title="Daftar Peraturan Perundang-undangan Acuan">
            <div class="overflow-x-auto border border-slate-200 rounded-lg">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-700 text-xs uppercase font-semibold border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Nama Peraturan</th>
                            <th class="px-4 py-3">Nomor & Tahun</th>
                            <th class="px-4 py-3">Mulai Berlaku</th>
                            <th class="px-4 py-3">Teks Primer Resmi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($regulations as $reg)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-4 py-3 font-mono text-xs font-bold text-[#0B4F8A]">
                                    {{ $reg->code }}
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $reg->title }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $reg->number }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 font-mono text-xs">
                                    {{ $reg->effective_from?->format('d M Y') ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <a
                                        href="{{ $reg->source_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 text-xs font-semibold text-[#0B4F8A] hover:underline"
                                    >
                                        <span>Buka Dokumen</span>
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>

        <!-- Tabel Besaran Santunan Lalu Lintas Jalan (PMK 16/2017) -->
        <x-card title="Plafon Santunan Kecelakaan Lalu Lintas Jalan (UU 34/1964 & PMK 16/2017)">
            <div class="overflow-x-auto border border-slate-200 rounded-lg">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-700 text-xs uppercase font-semibold border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Jenis Hak Santunan</th>
                            <th class="px-4 py-3">Sifat Plafon</th>
                            <th class="px-4 py-3">Besaran Maksimal</th>
                            <th class="px-4 py-3">Penerima Hak / Rujukan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($benefitsRoad as $b)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-4 py-3 font-semibold text-slate-900">
                                    {{ $b->name }}
                                </td>
                                <td class="px-4 py-3">
                                    <x-badge type="info">{{ $b->kind->label() }}</x-badge>
                                </td>
                                <td class="px-4 py-3 font-extrabold text-[#0B4F8A] font-mono">
                                    Rp {{ number_format($b->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">
                                    {{ $b->unit_note ?? $b->article_ref }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>

        <!-- Tabel Besaran Santunan Penumpang Angkutan Umum (PMK 15/2017) -->
        <x-card title="Plafon Santunan Penumpang Angkutan Umum (UU 33/1964 & PMK 15/2017)">
            <div class="overflow-x-auto border border-slate-200 rounded-lg">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-700 text-xs uppercase font-semibold border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Moda Transportasi</th>
                            <th class="px-4 py-3">Jenis Santunan</th>
                            <th class="px-4 py-3">Besaran Maksimal</th>
                            <th class="px-4 py-3">Rujukan Ketentuan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($benefitsPub as $b)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-4 py-3 font-bold text-slate-700 uppercase text-xs">
                                    {{ $b->transport_mode?->label() ?? 'Semua Moda' }}
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-900">
                                    {{ $b->name }}
                                </td>
                                <td class="px-4 py-3 font-extrabold text-[#0B4F8A] font-mono">
                                    Rp {{ number_format($b->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">
                                    {{ $b->article_ref ?? 'PMK 15/2017' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>

        <x-alert type="info" title="Penafian Status Data Hukum">
            Data hukum di atas disajikan untuk tujuan informatif dan akademik. Keputusan persetujuan dan verifikasi keabsahan klaim dilakukan secara resmi oleh petugas kantor cabang PT Jasa Raharja yang berwenang.
        </x-alert>
    </div>
</x-app-layout>
