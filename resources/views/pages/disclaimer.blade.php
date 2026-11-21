<x-app-layout title="Penafian Akademik & Batasan Sistem">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <x-breadcrumb :items="[['label' => 'Penafian Akademik']]" />

        <div class="space-y-2">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Penafian Akademik & Batasan Sistem
            </h1>
            <p class="text-sm text-slate-500">
                Pernyataan Resmi Batasan Prototipe Penelitian Tugas Akhir 2026.
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-6 text-sm text-slate-700 leading-relaxed shadow-xs">
            <section class="space-y-2">
                <h2 class="text-base font-bold text-slate-900">1. Identitas Penulis dan Penelitian</h2>
                <p>
                    Aplikasi ini dirancang dan dikembangkan sebagai produk penelitian Tugas Akhir oleh:
                </p>
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1 font-mono text-xs text-slate-800">
                    <p><strong>Nama Peneliti:</strong> Ghali Rahmat Ben Bela</p>
                    <p><strong>Nomor Induk Mahasiswa (NIM):</strong> 062440833380</p>
                    <p><strong>Kelas:</strong> 5MIO</p>
                    <p><strong>Program Studi:</strong> Sarjana Terapan (D-IV) Manajemen Informatika</p>
                    <p><strong>Jurusan:</strong> Manajemen Informatika</p>
                    <p><strong>Institusi:</strong> Politeknik Negeri Sriwijaya (Polsri), Palembang</p>
                    <p><strong>Tahun Akademik:</strong> 2026</p>
                </div>
            </section>

            <section class="space-y-2 pt-4 border-t border-slate-100">
                <h2 class="text-base font-bold text-slate-900">2. Penegasan Status Non-Resmi</h2>
                <p>
                    Situs web ini <strong>BUKAN SITUS RESMI OPERASIONAL PT JASA RAHARJA (PERSERO)</strong>. Seluruh merek, lambang, nama korporat, serta format peraturan perundang-undangan digunakan semata-mata sebagai objek kajian perancangan sistem informasi akademik Tugas Akhir mahasiswa.
                </p>
            </section>

            <section class="space-y-2 pt-4 border-t border-slate-100">
                <h2 class="text-base font-bold text-slate-900">3. Sifat Layanan Non-Transaksional</h2>
                <p>
                    Sistem ini bersifat murni <strong>informatif dan konsultatif edukatif</strong>:
                </p>
                <ul class="list-disc list-inside space-y-1 pl-2 text-slate-600">
                    <li>Tidak memproses pencairan atau pembayaran dana santunan secara riil.</li>
                    <li>Tidak melakukan penetapan keputusan sah atas penerimaan atau penolakan berkas klaim santunan.</li>
                    <li>Tidak terhubung secara langsung (*direct integration*) dengan basis data operasional rahasia internal PT Jasa Raharja.</li>
                </ul>
            </section>

            <section class="space-y-2 pt-4 border-t border-slate-100">
                <h2 class="text-base font-bold text-slate-900">4. Prosedur Klaim Santunan yang Sah</h2>
                <p>
                    Bagi masyarakat yang mengalami musibah kecelakaan lalu lintas atau keluarganya menjadi korban kecelakaan, prosedur pengurusan santunan yang sah wajib dilakukan melalui:
                </p>
                <ol class="list-decimal list-inside space-y-1 pl-2 text-slate-600">
                    <li>Melaporkan kejadian kepada unit Satlantas Polres setempat untuk diterbitkan Laporan Polisi (LP).</li>
                    <li>Menghubungi petugas Jasa Raharja di rumah sakit yang merawat atau mendatangi kantor cabang resmi terdekat.</li>
                    <li>Menghubungi Call Center resmi PT Jasa Raharja di nomor telepon <strong>1500020</strong> atau mengunjungi situs resmi <strong><a href="https://www.jasaraharja.co.id" target="_blank" rel="noopener noreferrer" class="text-[#0B4F8A] hover:underline">www.jasaraharja.co.id</a></strong>.</li>
                </ol>
            </section>
        </div>
    </div>
</x-app-layout>
