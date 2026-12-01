<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        <!-- Section 1: SLA & Retensi -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs dark:border-white/10 dark:bg-gray-900">
            <h3 class="text-base font-semibold text-gray-950 dark:text-white">Parameter Layanan & Otomatisasi Antrean</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Aturan waktu kerja dan siklus hidup tiket konsultasi.</p>

            <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-3">
                <div>
                    <label for="sla_first_response_days" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Target Waktu Respons Pertama (Hari Kerja)</label>
                    <input type="number" id="sla_first_response_days" wire:model="sla_first_response_days" min="1" max="30" class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-600 focus:ring-blue-600 dark:border-white/20 dark:bg-gray-800 dark:text-white" required>
                    <span class="mt-1 block text-xs text-gray-500">Dihitung Senin–Jumat 08.00–17.00 WIB dikurangi hari libur (default: 1 hari kerja).</span>
                </div>

                <div>
                    <label for="auto_close_days" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tutup Otomatis Tiket Tidak Aktif (Hari)</label>
                    <input type="number" id="auto_close_days" wire:model="auto_close_days" min="1" max="90" class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-600 focus:ring-blue-600 dark:border-white/20 dark:bg-gray-800 dark:text-white" required>
                    <span class="mt-1 block text-xs text-gray-500">Tiket berstatus menunggu pemohon tanpa balasan (default: 14 hari).</span>
                </div>

                <div>
                    <label for="anonymize_after_months" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Masa Retensi Anonimisasi PII (Bulan)</label>
                    <input type="number" id="anonymize_after_months" wire:model="anonymize_after_months" min="1" max="60" class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-600 focus:ring-blue-600 dark:border-white/20 dark:bg-gray-800 dark:text-white" required>
                    <span class="mt-1 block text-xs text-gray-500">Data pribadi dihapus permanen sesuai UU PDP (default: 12 bulan).</span>
                </div>
            </div>
        </div>

        <!-- Section 2: UU PDP Persetujuan -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs dark:border-white/10 dark:bg-gray-900">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-950 dark:text-white">Persetujuan Pemrosesan Data Pribadi (UU No. 27/2022)</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Teks klausul yang disetujui pemohon saat mengajukan konsultasi baru.</p>
                </div>
                <span class="inline-flex items-center rounded-md bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 ring-1 ring-blue-700/10 ring-inset dark:bg-blue-900/30 dark:text-blue-300">
                    Versi Aktif: v{{ $consent_version }}
                </span>
            </div>

            <div class="mt-4 rounded-lg bg-blue-50 p-3 text-xs text-blue-800 dark:bg-blue-950/40 dark:text-blue-200">
                Setiap kali teks persetujuan diubah dan disimpan, nomor versi persetujuan (<code>consent_version</code>) akan dinaikkan secara otomatis agar audit persetujuan lama tetap terlacak secara historis.
            </div>

            <div class="mt-4">
                <label for="consent_text" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Teks Klausul Persetujuan</label>
                <textarea id="consent_text" wire:model="consent_text" rows="4" class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-600 focus:ring-blue-600 dark:border-white/20 dark:bg-gray-800 dark:text-white" required></textarea>
            </div>
        </div>

        <!-- Tombol Simpan -->
        <div class="flex justify-end">
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#0B4F8A] px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-[#093e6d] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]">
                Simpan Perubahan Pengaturan
            </button>
        </div>
    </form>
</x-filament-panels::page>
