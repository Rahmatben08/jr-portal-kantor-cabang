<x-app-layout title="Kebijakan Privasi Data Pribadi">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <x-breadcrumb :items="[['label' => 'Kebijakan Privasi']]" />

        <div class="space-y-2">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Kebijakan Pelindungan Data Pribadi
            </h1>
            <p class="text-sm text-slate-500">
                Pembaruan Terakhir: 21 November 2026 | Kepatuhan terhadap Undang-Undang Republik Indonesia Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP).
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-6 text-sm text-slate-700 leading-relaxed shadow-xs">
            <section class="space-y-2">
                <h2 class="text-base font-bold text-slate-900">1. Prinsip Minimisasi Data Kependudukan</h2>
                <p>
                    Portal ini secara tegas menerapkan prinsip <em>data minimization</em> sesuai Pasal 16 ayat (1) huruf b UU PDP. Formulir layanan konsultasi <strong>dilarang dan tidak pernah meminta</strong> data kependudukan sensitif seperti:
                </p>
                <ul class="list-disc list-inside space-y-1 pl-2 text-slate-600">
                    <li>Nomor Induk Kependudukan (NIK)</li>
                    <li>Nomor Kartu Keluarga (KK)</li>
                    <li>Nomor Rekening Bank atau data finansial pribadi</li>
                    <li>Unggahan berkas identitas resmi kependudukan (KTP/SIM)</li>
                </ul>
                <p class="pt-1">
                    Sistem hanya memerlukan nama panggilan/pemohon serta alamat surel (email) atau nomor telepon seluler sebagai saluran konfirmasi jawaban tiket.
                </p>
            </section>

            <section class="space-y-2 pt-4 border-t border-slate-100">
                <h2 class="text-base font-bold text-slate-900">2. Keamanan dan Enkripsi Data Saat Diam (*At Rest*)</h2>
                <p>
                    Sesuai mandat Pasal 35 UU PDP, seluruh data identitas pemohon (`requester_name`, `requester_email`, `requester_phone`), subjek pertanyaan, isi pesan percakapan, dan komentar umpan balik <strong>wajib terenkripsi secara kriptografis menggunakan algoritma AES-256-CBC</strong> sebelum disimpan ke dalam tabel basis data PostgreSQL.
                </p>
            </section>

            <section class="space-y-2 pt-4 border-t border-slate-100">
                <h2 class="text-base font-bold text-slate-900">3. Hak Akses dan Isolasi Kantor Cabang</h2>
                <p>
                    Akses terhadap rekaman tiket konsultasi dibatasi secara ketat berdasarkan kebijakan otorisasi multi-level (*multi-level authorization*). Petugas kantor cabang hanya berwenang membaca dan menanggapi tiket yang ditujukan ke kantor cabangnya sendiri. Apabila tiket dieskalasi ke cabang lain, kantor cabang asal secara otomatis kehilangan otorisasi akses.
                </p>
            </section>

            <section class="space-y-2 pt-4 border-t border-slate-100">
                <h2 class="text-base font-bold text-slate-900">4. Masa Retensi dan Anonimisasi Otomatis</h2>
                <p>
                    Seluruh data tiket konsultasi yang telah berstatus selesai/ditutup (*closed*) akan disimpan selama maksimal <strong>12 (dua belas) bulan</strong>. Setelah melampaui batas waktu retensi tersebut, data pribadi pemohon akan dianonimkan secara permanen (*anonymized*) sehingga tidak dapat lagi dikaitkan dengan individu manapun.
                </p>
            </section>

            <section class="space-y-2 pt-4 border-t border-slate-100">
                <h2 class="text-base font-bold text-slate-900">5. Hak Subjek Data & Permohonan Penghapusan</h2>
                <p>
                    Sebagai pemilik data pribadi, Anda memiliki hak untuk meminta akses, perbaikan, maupun penghapusan riwayat tiket Anda sebelum batas waktu 12 bulan. Permohonan dapat diajukan kepada administrator penelitian melalui kontak yang tercantum pada penafian sistem.
                </p>
            </section>
        </div>
    </div>
</x-app-layout>
