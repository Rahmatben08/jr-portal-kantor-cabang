<x-filament-panels::page>
    @php
        $record = $this->getRecord();
    @endphp

    <div class="space-y-6">
        <!-- 1. Ringkasan Tiket & Status SLA -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Tiket</span>
                <div class="mt-2 text-xl font-bold text-gray-900 font-mono dark:text-white">{{ $record->ticket_code }}</div>
                <div class="mt-1 text-xs text-gray-500">Diajukan: {{ $record->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Status Konsultasi</span>
                <div class="mt-2">
                    <span class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold
                        {{ $record->status->value === 'new' ? 'bg-blue-50 text-blue-700 ring-1 ring-blue-700/10' : '' }}
                        {{ $record->status->value === 'in_progress' ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-700/10' : '' }}
                        {{ $record->status->value === 'waiting_requester' ? 'bg-gray-50 text-gray-700 ring-1 ring-gray-700/10' : '' }}
                        {{ $record->status->value === 'answered' ? 'bg-green-50 text-green-700 ring-1 ring-green-700/10' : '' }}
                        {{ $record->status->value === 'closed' ? 'bg-gray-100 text-gray-800 ring-1 ring-gray-600/20' : '' }}
                        {{ $record->status->value === 'spam' ? 'bg-red-50 text-red-700 ring-1 ring-red-700/10' : '' }}
                    ">
                        {{ $record->status->adminLabel() }}
                    </span>
                </div>
                <div class="mt-2 text-xs text-gray-500">Topik: {{ $record->topic->label() }}</div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Kepatuhan SLA</span>
                <div class="mt-2">
                    @if ($record->sla_breached_at !== null)
                        <span class="inline-flex items-center rounded-md bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 ring-1 ring-red-700/10">
                            Melewati Batas SLA ({{ $record->sla_breached_at->timezone('Asia/Jakarta')->format('d M H:i') }} WIB)
                        </span>
                    @elseif ($record->isClosed())
                        <span class="inline-flex items-center rounded-md bg-gray-50 px-2.5 py-1 text-xs font-semibold text-gray-700 ring-1 ring-gray-700/10">
                            Selesai Ditutup
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-md bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700 ring-1 ring-green-700/10">
                            Dalam Batas SLA (Normal)
                        </span>
                    @endif
                </div>
                <div class="mt-2 text-xs text-gray-500">
                    Respons pertama: {{ $record->first_response_at ? $record->first_response_at->timezone('Asia/Jakarta')->format('d M Y H:i') . ' WIB' : 'Belum direspons' }}
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Penugasan Petugas</span>
                <div class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">
                    {{ $record->assignedTo?->name ?? 'Belum Ada Petugas' }}
                </div>
                <div class="mt-1 text-xs text-gray-500">
                    Kantor: {{ $record->office?->name }}
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- 2. Kolom Kiri/Tengah: Percakapan & Isi Konsultasi (2 Kolom) -->
            <div class="space-y-6 lg:col-span-2">
                <!-- Data Pemohon -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs dark:border-white/10 dark:bg-gray-900">
                    <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider dark:text-white">Informasi Pemohon (Terenkripsi UU PDP)</h3>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <span class="text-xs text-gray-500">Nama Pemohon:</span>
                            <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $record->requester_name }}</div>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500">Kontak Terdaftar:</span>
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $record->requester_email ?? $record->requester_phone ?? 'Tidak ada data kontak' }}
                            </div>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500">Tanggal Kejadian Kecelakaan:</span>
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $record->accident_date ? $record->accident_date->format('d F Y') : 'Tidak dicantumkan' }}
                            </div>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500">Status Retensi Data:</span>
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                @if ($record->anonymized_at)
                                    <span class="text-red-600 font-semibold">Telah Dianonimkan ({{ $record->anonymized_at->timezone('Asia/Jakarta')->format('d M Y') }})</span>
                                @else
                                    <span class="text-green-600">Aktif Terenkripsi</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Subjek & Percakapan -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs dark:border-white/10 dark:bg-gray-900">
                    <h3 class="text-base font-bold text-gray-950 dark:text-white">{{ $record->subject }}</h3>
                    <p class="mt-1 text-xs text-gray-500">Kronologi percakapan resmi antara penanya dan petugas kantor cabang.</p>

                    <div class="mt-6 space-y-4">
                        @foreach ($record->messages()->with('user')->chronological()->get() as $msg)
                            @if ($msg->is_internal)
                                <!-- Catatan Internal Staf (Hanya Staf) -->
                                <div class="rounded-lg border-2 border-dashed border-amber-400 bg-amber-50 p-4 dark:border-amber-600 dark:bg-amber-950/30">
                                    <div class="flex items-center justify-between text-xs font-semibold text-amber-800 dark:text-amber-300">
                                        <span>CATATAN INTERNAL STAF — {{ $msg->user?->name ?? 'Staf' }}</span>
                                        <span>{{ $msg->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                                    </div>
                                    <div class="mt-2 text-sm text-amber-950 whitespace-pre-line dark:text-amber-100">
                                        {{ $msg->body }}
                                    </div>
                                </div>
                            @elseif ($msg->sender_type->value === 'requester')
                                <!-- Pesan Penanya (Latar Biru Lembut) -->
                                <div class="rounded-lg border border-blue-200 bg-[#EFF6FF] p-4 dark:border-blue-800 dark:bg-blue-950/40">
                                    <div class="flex items-center justify-between text-xs font-semibold text-blue-900 dark:text-blue-300">
                                        <span>Penanya ({{ $record->requester_name }})</span>
                                        <span>{{ $msg->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                                    </div>
                                    <div class="mt-2 text-sm text-blue-950 whitespace-pre-line dark:text-blue-100">
                                        {{ $msg->body }}
                                    </div>
                                </div>
                            @else
                                <!-- Balasan Petugas Resmi (Latar Putih Bersih) -->
                                <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-xs dark:border-white/10 dark:bg-gray-800">
                                    <div class="flex items-center justify-between text-xs font-semibold text-gray-900 dark:text-white">
                                        <span>Petugas Layanan ({{ $msg->user?->name ?? 'Petugas Jasa Raharja' }})</span>
                                        <span>{{ $msg->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                                    </div>
                                    <div class="mt-2 text-sm text-gray-800 whitespace-pre-line dark:text-gray-200">
                                        {{ $msg->body }}
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- 3. Kolom Kanan: Riwayat Status & Penilaian Kepuasan (1 Kolom) -->
            <div class="space-y-6">
                <!-- Penilaian Kepuasan Pemohon -->
                @if ($record->feedback)
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs dark:border-white/10 dark:bg-gray-900">
                        <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wider dark:text-white">Penilaian Pemohon</h4>
                        <div class="mt-3 flex items-center gap-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="text-xl {{ $i <= $record->feedback->rating ? 'text-amber-400' : 'text-gray-300' }}">★</span>
                            @endfor
                            <span class="ml-2 text-sm font-bold text-gray-900 dark:text-white">({{ $record->feedback->rating }}/5)</span>
                        </div>
                        @if ($record->feedback->comment)
                            <div class="mt-3 rounded-lg bg-gray-50 p-3 text-xs text-gray-700 italic dark:bg-gray-800 dark:text-gray-300">
                                "{{ $record->feedback->comment }}"
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Riwayat Status & Catatan Eskalasi -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs dark:border-white/10 dark:bg-gray-900">
                    <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wider dark:text-white">Riwayat Perjalanan Tiket</h4>
                    <div class="mt-4 flow-root">
                        <ul role="list" class="-mb-6">
                            @foreach ($record->statusHistories()->with(['user', 'fromOffice', 'toOffice'])->chronological()->get() as $history)
                                <li class="relative pb-6">
                                    @if (! $loop->last)
                                        <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-700" aria-hidden="true"></span>
                                    @endif
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700 ring-4 ring-white dark:bg-blue-900 dark:text-blue-300 dark:ring-gray-900">
                                                •
                                            </span>
                                        </div>
                                        <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                            <div>
                                                <p class="text-xs font-semibold text-gray-900 dark:text-white">
                                                    Status: <span class="text-blue-600 dark:text-blue-400">{{ $history->to_status }}</span>
                                                    @if ($history->user)
                                                        <span class="text-gray-500 font-normal">oleh {{ $history->user->name }}</span>
                                                    @endif
                                                </p>
                                                @if ($history->from_office_id && $history->to_office_id)
                                                    <p class="mt-0.5 text-xs text-purple-700 font-medium dark:text-purple-400">
                                                        Eskalasi: {{ $history->fromOffice?->name }} → {{ $history->toOffice?->name }}
                                                    </p>
                                                @endif
                                                @if ($history->note)
                                                    <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                                                        {{ $history->note }}
                                                    </p>
                                                @endif
                                            </div>
                                            <div class="text-right text-xs whitespace-nowrap text-gray-400">
                                                <time datetime="{{ $history->created_at->toIso8601String() }}">{{ $history->created_at->timezone('Asia/Jakarta')->format('d/m H:i') }} WIB</time>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
