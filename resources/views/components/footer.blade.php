<footer class="bg-slate-900 text-slate-300 border-t border-slate-800 mt-16 print:hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Kolom 1: Profil Penelitian & Penafian -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-white text-[#0B4F8A] flex items-center justify-center font-bold text-sm shrink-0">
                        JR
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-base leading-tight">Portal Informasi Profil Kantor & Konsultasi</h3>
                        <p class="text-xs text-slate-400">Prototipe Penelitian Tugas Akhir 2026</p>
                    </div>
                </div>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Sistem ini dibangun untuk memenuhi persyaratan akademik kelulusan Program Sarjana Terapan (D-IV) Manajemen Informatika, Politeknik Negeri Sriwijaya, Palembang.
                </p>
                <div class="text-xs text-amber-300/90 bg-amber-950/40 border border-amber-900/60 p-3 rounded-lg leading-relaxed">
                    <strong>Penafian:</strong> Portal ini <em>bukan situs resmi</em> operasional PT Jasa Raharja. Seluruh informasi disajikan murni untuk tujuan penelitian dan konsultasi non-transaksional.
                </div>
            </div>

            <!-- Kolom 2: Tautan Halaman Informasi -->
            <div class="space-y-3">
                <h4 class="text-white font-semibold text-sm tracking-wider uppercase">Informasi & Bantuan</h4>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="{{ url('/kantor') }}" class="text-slate-300 hover:text-white transition-colors">
                            Direktori Kantor Cabang
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/panduan-santunan') }}" class="text-slate-300 hover:text-white transition-colors">
                            Panduan Hak Santunan & Dokumen
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/konsultasi') }}" class="text-slate-300 hover:text-white transition-colors">
                            Pengajuan Pertanyaan / Konsultasi
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/konsultasi/lacak') }}" class="text-slate-300 hover:text-white transition-colors">
                            Pelacakan Tiket Konsultasi
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/dasar-hukum') }}" class="text-slate-300 hover:text-white transition-colors">
                            Teks Dasar Hukum & Peraturan
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/faq') }}" class="text-slate-300 hover:text-white transition-colors">
                            Tanya Jawab Layanan (FAQ)
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/berita') }}" class="text-slate-300 hover:text-white transition-colors">
                            Berita & Himbauan Keselamatan
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kolom 3: Saluran Resmi & Kebijakan -->
            <div class="space-y-3">
                <h4 class="text-white font-semibold text-sm tracking-wider uppercase">Kanal Resmi & Kebijakan</h4>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="{{ url('/kanal-resmi') }}" class="text-slate-300 hover:text-white transition-colors">
                            Direktori Kanal Resmi Jasa Raharja
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/privasi') }}" class="text-slate-300 hover:text-white transition-colors">
                            Kebijakan Privasi (UU No. 27/2022)
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/penafian') }}" class="text-slate-300 hover:text-white transition-colors">
                            Penafian Akademik & Batasan Sistem
                        </a>
                    </li>
                    <li>
                        <a href="https://www.jasaraharja.co.id" target="_blank" rel="noopener noreferrer" class="text-sky-400 hover:text-sky-300 transition-colors inline-flex items-center gap-1">
                            <span>Situs Resmi PT Jasa Raharja</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                        </a>
                    </li>
                </ul>

                <div class="pt-2 text-xs text-slate-400">
                    <p>Call Center Resmi: <strong class="text-white">1500020</strong></p>
                    <p>SMS / WhatsApp Center: <strong class="text-white">0812-10-500-020</strong></p>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-800 mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
            <p>© 2026 Ghali Rahmat Ben Bela (NIM: 062440833380) — D-IV Manajemen Informatika, Polsri.</p>
            <p>Ditenagai oleh Laravel 13, PostgreSQL & Tailwind CSS 4.</p>
        </div>
    </div>
</footer>
