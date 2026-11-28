<x-app-layout :title="$office->name">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <!-- Breadcrumb -->
        <x-breadcrumb :items="[
            ['label' => 'Kantor Cabang', 'url' => url('/kantor')],
            ['label' => $office->name]
        ]" />

        <!-- Header Profil Kantor -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="flex items-center justify-between flex-wrap gap-3">
                <div class="flex items-center gap-2">
                    <x-badge type="info">{{ $office->type->label() }}</x-badge>
                    @if ($office->handles_claims)
                        <x-badge type="success">Melayani Konsultasi Klaim</x-badge>
                    @endif
                </div>

                <!-- Status Jam Layanan Hari Ini (hanya tampil bila sumber terkonfirmasi official/phone) -->
                @if (in_array($currentStatus['status'], ['open', 'closed'], true))
                    <x-badge :type="$currentStatus['badge']">
                        {{ $currentStatus['label'] }}
                    </x-badge>
                @endif
            </div>

            <div class="space-y-2">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    {{ $office->name }}
                </h1>
                <p class="text-sm sm:text-base text-slate-600 flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span>{{ $office->city }}, {{ $office->province }}</span>
                </p>
            </div>
        </div>

        <!-- Tata Letak 2 Kolom (Konten Utama 2/3 & Panel Samping 1/3) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- Kolom Utama (2/3) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Kartu Informasi Alamat & Kontak -->
                <x-card title="Alamat & Kontak Resmi">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="sm:col-span-2 space-y-1">
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Alamat Lengkap</dt>
                            <dd class="text-slate-900 font-medium leading-relaxed">{{ $office->address }}</dd>
                            @if ($office->postal_code)
                                <dd class="text-xs text-slate-500">Kode Pos: {{ $office->postal_code }}</dd>
                            @endif
                        </div>

                        <div class="space-y-1">
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Nomor Telepon</dt>
                            <dd class="text-slate-900 font-medium">
                                @if ($office->phone)
                                    <a href="tel:{{ $office->phone }}" class="text-[#0B4F8A] hover:underline">
                                        {{ $office->phone }}
                                    </a>
                                @else
                                    <span class="text-slate-400">Tidak tersedia</span>
                                @endif
                            </dd>
                        </div>

                        <div class="space-y-1">
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Alamat Email</dt>
                            <dd class="text-slate-900 font-medium">
                                @if ($office->email)
                                    <a href="mailto:{{ $office->email }}" class="text-[#0B4F8A] hover:underline">
                                        {{ $office->email }}
                                    </a>
                                @else
                                    <span class="text-slate-400">Tidak tersedia</span>
                                @endif
                            </dd>
                        </div>

                        @if ($office->service_area)
                            <div class="sm:col-span-2 space-y-1 pt-2 border-t border-slate-100">
                                <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Wilayah Cakupan Layanan</dt>
                                <dd class="text-slate-700 leading-relaxed">{{ $office->service_area }}</dd>
                            </div>
                        @endif

                        @if ($office->head_position)
                            <div class="sm:col-span-2 space-y-1 pt-2 border-t border-slate-100">
                                <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Jabatan Pimpinan Kantor</dt>
                                <dd class="text-slate-700">{{ $office->head_position }}</dd>
                            </div>
                        @endif
                    </dl>
                </x-card>

                <!-- Kartu Jadwal Operasional Mingguan -->
                <x-card title="Jadwal Jam Operasional">
                    @php
                        $hasConfirmedHoursSource = $office->hours_source !== null
                            && $office->hours_source !== \App\Enums\OfficeHoursSource::Unknown;
                    @endphp
                    <div class="space-y-4">
                        @if ($hasConfirmedHoursSource && $office->hours->isNotEmpty())
                            <div class="overflow-hidden border border-slate-200 rounded-lg">
                                <table class="w-full text-sm text-left">
                                    <thead class="bg-slate-50 text-slate-700 text-xs uppercase font-semibold border-b border-slate-200">
                                        <tr>
                                            <th class="px-4 py-3">Hari</th>
                                            <th class="px-4 py-3">Jam Buka</th>
                                            <th class="px-4 py-3">Jam Tutup</th>
                                            <th class="px-4 py-3">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @php
                                            $currentDayOfWeek = \Carbon\Carbon::now('Asia/Jakarta')->dayOfWeek;
                                        @endphp
                                        @foreach ($office->hours->sortBy('day_of_week') as $hour)
                                            <tr class="{{ $hour->day_of_week === $currentDayOfWeek ? 'bg-sky-50/60 font-semibold text-[#0B4F8A]' : 'text-slate-700' }}">
                                                <td class="px-4 py-2.5 flex items-center gap-1.5">
                                                    <span>{{ $hour->dayName() }}</span>
                                                    @if ($hour->day_of_week === $currentDayOfWeek)
                                                        <span class="text-[10px] bg-[#0B4F8A] text-white px-1.5 py-0.2 rounded font-bold">Hari ini</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-2.5 font-mono text-xs">
                                                    {{ $hour->is_closed || ! $hour->open_time ? '—' : substr((string) $hour->open_time, 0, 5) . ' WIB' }}
                                                </td>
                                                <td class="px-4 py-2.5 font-mono text-xs">
                                                    {{ $hour->is_closed || ! $hour->close_time ? '—' : substr((string) $hour->close_time, 0, 5) . ' WIB' }}
                                                </td>
                                                <td class="px-4 py-2.5">
                                                    @if ($hour->is_closed)
                                                        <span class="text-rose-600 font-semibold text-xs">Tutup</span>
                                                    @else
                                                        <span class="text-emerald-700 font-semibold text-xs">Operasional</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        <x-alert type="info">
                            <strong>Keterangan Jam Layanan:</strong> {{ $currentStatus['note'] }} (Sumber data: {{ $currentStatus['source_label'] }}).
                        </x-alert>
                    </div>
                </x-card>

                <!-- Daftar Kantor Pelayanan Bawahan (Bila Kantor Cabang/Wilayah) -->
                @if ($office->children->count() > 0)
                    <x-card title="Kantor Pelayanan di Bawah Naungan Kantor Ini">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($office->children as $child)
                                <div class="p-3.5 border border-slate-200 rounded-lg hover:border-sky-300 transition-colors bg-slate-50/50">
                                    <h4 class="font-bold text-sm text-slate-900">
                                        <a href="{{ url('/kantor/' . $child->slug) }}" class="hover:text-[#0B4F8A]">
                                            {{ $child->name }}
                                        </a>
                                    </h4>
                                    <p class="text-xs text-slate-500 mt-1">{{ $child->city }}, {{ $child->province }}</p>
                                    @if ($child->phone)
                                        <p class="text-xs text-slate-600 mt-1 font-mono">{{ $child->phone }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </x-card>
                @endif
            </div>

            <!-- Panel Samping (1/3) -->
            <div class="space-y-6">
                <!-- Aksi Konsultasi Cepat -->
                <div class="bg-gradient-to-br from-sky-50 to-white rounded-xl border border-sky-200 p-6 space-y-4 shadow-xs">
                    <div class="space-y-1">
                        <h3 class="text-base font-bold text-slate-900 leading-snug">
                            Butuh Informasi Santunan?
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Ajukan pertanyaan secara daring ke petugas {{ $office->name }} tanpa perlu datang ke kantor.
                        </p>
                    </div>

                    <x-button variant="primary" href="{{ url('/konsultasi?office=' . $office->id) }}" class="w-full">
                        Ajukan Konsultasi ke Kantor Ini
                    </x-button>

                    <p class="text-[11px] text-slate-500 leading-tight">
                        🔒 Kepatuhan UU PDP: Tidak meminta NIK, nomor KK, maupun rekening bank.
                    </p>
                </div>

                <!-- Tautan Rute Peta Lokasi -->
                <x-card title="Petunjuk Arah & Peta Lokasi">
                    <div class="space-y-3">
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Buka rute perjalanan menuju kantor ini langsung melalui aplikasi navigasi di perangkat Anda.
                        </p>
                        @php
                            $routeUrl = $office->maps_url ?: 'https://www.google.com/maps/search/?api=1&query=' . urlencode($office->name . ' ' . $office->address);
                        @endphp
                        <a
                            href="{{ $routeUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center w-full min-h-11 px-4 py-2.5 rounded-lg text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-300 transition-colors gap-2"
                        >
                            <svg class="w-4 h-4 text-red-600 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                            </svg>
                            <span>Buka di Google Maps</span>
                        </a>
                    </div>
                </x-card>

                <!-- Kantor Induk (Bila Ada) -->
                @if ($office->parent)
                    <x-card title="Kantor Induk">
                        <div class="space-y-2 text-sm">
                            <p class="text-xs text-slate-500">Kantor ini berinduk secara struktural ke:</p>
                            <p class="font-bold text-slate-900">
                                <a href="{{ url('/kantor/' . $office->parent->slug) }}" class="text-[#0B4F8A] hover:underline">
                                    {{ $office->parent->name }}
                                </a>
                            </p>
                            <p class="text-xs text-slate-600">{{ $office->parent->city }}, {{ $office->parent->province }}</p>
                        </div>
                    </x-card>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
