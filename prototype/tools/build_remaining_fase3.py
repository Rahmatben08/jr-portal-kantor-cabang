import os

proto_dir = r"C:\Users\ghali\.gemini\antigravity\scratch\jr-portal-kantor-cabang\prototype"

from build_all_fase3 import wrap_page

# -----------------------------------------------------------------------------
# 07a-dasar-hukum.html
# -----------------------------------------------------------------------------
c_07a = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Dasar Hukum</span>
</nav>

<div class="page-header">
    <h1 class="page-title">Dasar Hukum & Regulasi Santunan</h1>
    <p class="page-subtitle">Daftar peraturan perundang-undangan Republik Indonesia yang mendasari penyelenggaraan jaminan sosial santunan kecelakaan Jasa Raharja.</p>
</div>

<div class="info-box info-box-info">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
    <div class="info-box-content">
        <span class="info-box-title">Status Sinkronisasi JDIH</span>
        <span class="info-box-desc">Seluruh pasal dan besaran santunan di portal ini diverifikasi secara berkala terhadap teks primer Jaringan Dokumentasi dan Informasi Hukum (JDIH).</span>
    </div>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Nomor & Tahun</th>
                <th>Tentang / Pokok Pengaturan</th>
                <th>Status Verifikasi</th>
                <th>Tautan Dokumen</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>UU No. 33 Tahun 1964</strong></td>
                <td>Dana Pertanggungan Wajib Kecelakaan Penumpang Umum</td>
                <td><span class="badge badge-answered">Aktif (Terverifikasi)</span></td>
                <td><a href="https://jdih.kemenkeu.go.id" target="_blank" rel="noopener" style="color: var(--color-brand-primary);">JDIH Kemenkeu &rarr;</a></td>
            </tr>
            <tr>
                <td><strong>UU No. 34 Tahun 1964</strong></td>
                <td>Dana Kecelakaan Lalu Lintas Jalan</td>
                <td><span class="badge badge-answered">Aktif (Terverifikasi)</span></td>
                <td><a href="https://jdih.kemenkeu.go.id" target="_blank" rel="noopener" style="color: var(--color-brand-primary);">JDIH Kemenkeu &rarr;</a></td>
            </tr>
            <tr>
                <td><strong>PP No. 17 Tahun 1965</strong></td>
                <td>Ketentuan Pelaksanaan UU No. 33 Tahun 1964</td>
                <td><span class="badge badge-answered">Aktif (Terverifikasi)</span></td>
                <td><a href="https://jdih.kemenkeu.go.id" target="_blank" rel="noopener" style="color: var(--color-brand-primary);">JDIH Kemenkeu &rarr;</a></td>
            </tr>
            <tr>
                <td><strong>PP No. 18 Tahun 1965</strong></td>
                <td>Ketentuan Pelaksanaan UU No. 34 Tahun 1964</td>
                <td><span class="badge badge-unverified">Proses Pencocokan Primer</span></td>
                <td><a href="https://jdih.kemenkeu.go.id" target="_blank" rel="noopener" style="color: var(--color-brand-primary);">JDIH Kemenkeu &rarr;</a></td>
            </tr>
            <tr>
                <td><strong>PMK No. 15/PMK.010/2017</strong></td>
                <td>Besaran Santunan dan Iuran Wajib Penumpang Umum</td>
                <td><span class="badge badge-answered">Aktif (Terverifikasi)</span></td>
                <td><a href="https://jdih.kemenkeu.go.id" target="_blank" rel="noopener" style="color: var(--color-brand-primary);">JDIH Kemenkeu &rarr;</a></td>
            </tr>
            <tr>
                <td><strong>PMK No. 16/PMK.010/2017</strong></td>
                <td>Besaran Santunan dan Sumbangan Wajib Dana Lalu Lintas</td>
                <td><span class="badge badge-answered">Aktif (Terverifikasi)</span></td>
                <td><a href="https://jdih.kemenkeu.go.id" target="_blank" rel="noopener" style="color: var(--color-brand-primary);">JDIH Kemenkeu &rarr;</a></td>
            </tr>
        </tbody>
    </table>
</div>
"""
with open(os.path.join(proto_dir, "07a-dasar-hukum.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Dasar Hukum", c_07a, "dasar-hukum"))

# -----------------------------------------------------------------------------
# 07b-faq.html
# -----------------------------------------------------------------------------
c_07b = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Tanya Jawab (FAQ)</span>
</nav>

<div class="page-header">
    <h1 class="page-title">Pertanyaan yang Sering Diajukan (FAQ)</h1>
    <p class="page-subtitle">Informasi seputar berkas persyaratan, alur konsultasi, dan batas waktu pengajuan santunan.</p>
</div>

<section style="display: flex; flex-direction: column; gap: var(--space-3); max-width: 840px;">
    <div class="accordion-item">
        <button class="accordion-header" aria-expanded="true">
            <span>Berapa lama batas waktu pengajuan konsultasi atau pengajuan santunan?</span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
        </button>
        <div class="accordion-body">
            Umumnya ada batas waktu pengajuan. Angka dan dasar hukumnya sedang diverifikasi terhadap sumber resmi. Disarankan agar keluarga korban segera menghubungi kantor cabang terdekat untuk berkonsultasi mengenai kelengkapan berkas awal.
        </div>
    </div>

    <div class="accordion-item">
        <button class="accordion-header" aria-expanded="false">
            <span>Apakah saya perlu membayar biaya administrasi saat mengajukan santunan?</span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
        </button>
        <div class="accordion-body">
            Tidak ada pungutan biaya apa pun dalam pengurusan santunan Jasa Raharja. Seluruh proses pelayanan pengajuan santunan dan konsultasi tidak dipungut biaya (gratis). Waspadai oknum yang meminta imbalan mengatasnamakan petugas resmi.
        </div>
    </div>

    <div class="accordion-item">
        <button class="accordion-header" aria-expanded="false">
            <span>Bagaimana jika korban tidak memiliki kuitansi asli rumah sakit?</span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
        </button>
        <div class="accordion-body">
            Untuk korban yang menjalani perawatan di rumah sakit yang telah bekerja sama dengan Jasa Raharja, sistem penjaminan langsung (surat jaminan) dapat diterbitkan sehingga keluarga tidak perlu membayar biaya perawatan hingga batas maksimal yang ditentukan peraturan.
        </div>
    </div>

    <div class="accordion-item">
        <button class="accordion-header" aria-expanded="false">
            <span>Bagaimana cara melacak tiket konsultasi yang telah saya kirimkan?</span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
        </button>
        <div class="accordion-body">
            Buka menu <a href="10-konsultasi-lacak.html" style="color: var(--color-brand-primary);">Lacak Tiket</a>, lalu masukkan Kode Tiket (contoh: KS-20261118-XXXX) dan PIN rahasia 6 digit yang Anda peroleh saat mengirimkan formulir.
        </div>
    </div>
</section>
"""
with open(os.path.join(proto_dir, "07b-faq.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Tanya Jawab (FAQ)", c_07b, "faq"))

# -----------------------------------------------------------------------------
# 07c-berita.html
# -----------------------------------------------------------------------------
c_07c = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Berita & Himbauan</span>
</nav>

<div class="page-header">
    <h1 class="page-title">Berita & Himbauan Keselamatan</h1>
    <p class="page-subtitle">Publikasi siaran pers resmi dan informasi keselamatan berkendara bagi masyarakat.</p>
</div>

<section style="display: flex; flex-direction: column; gap: var(--space-4); max-width: 840px;">
    <article style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4);">
        <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: 4px;">
            <span class="badge badge-verified">Himbauan</span> 18 November 2026 (contoh)
        </div>
        <h2 style="font-size: var(--font-size-lg); font-weight: var(--font-weight-bold); margin-bottom: var(--space-2);">
            <a href="07d-detail-berita.html" style="color: var(--color-ink); text-decoration: none;">Himbauan Keselamatan Berkendara dan Kewaspadaan Musim Hujan</a>
        </h2>
        <p style="color: var(--color-ink-secondary); font-size: var(--font-size-base); margin-bottom: var(--space-3);">
            Pengendara diimbau memeriksa kelaikan rem dan ban kendaraan bermotor saat melintasi jalur rawan genangan air di wilayah Sumatera Selatan (contoh).
        </p>
        <a href="07d-detail-berita.html" class="btn btn-secondary" style="font-size: var(--font-size-sm); min-height: 38px;">Baca Selengkapnya &rarr;</a>
    </article>

    <article style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4);">
        <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: 4px;">
            <span class="badge badge-new">Siaran Pers</span> 15 November 2026 (contoh)
        </div>
        <h2 style="font-size: var(--font-size-lg); font-weight: var(--font-weight-bold); margin-bottom: var(--space-2);">
            <a href="07d-detail-berita.html" style="color: var(--color-ink); text-decoration: none;">Sosialisasi Hak Perlindungan Penumpang Angkutan Umum Resmi</a>
        </h2>
        <p style="color: var(--color-ink-secondary); font-size: var(--font-size-base); margin-bottom: var(--space-3);">
            Penumpang dihimbau menggunakan moda transportasi resmi yang memiliki jaminan perlindungan asuransi kecelakaan penumpang.
        </p>
        <a href="07d-detail-berita.html" class="btn btn-secondary" style="font-size: var(--font-size-sm); min-height: 38px;">Baca Selengkapnya &rarr;</a>
    </article>
</section>
"""
with open(os.path.join(proto_dir, "07c-berita.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Berita & Himbauan", c_07c, ""))

# -----------------------------------------------------------------------------
# 07d-detail-berita.html
# -----------------------------------------------------------------------------
c_07d = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <a href="07c-berita.html" class="breadcrumb-link">Berita & Himbauan</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Detail Artikel</span>
</nav>

<article class="container-narrow" style="padding-left: 0; padding-right: 0;">
    <div style="margin-bottom: var(--space-2);">
        <span class="badge badge-verified">Himbauan Keselamatan</span>
        <span style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-left: var(--space-2);">18 November 2026 (contoh)</span>
    </div>
    <h1 class="page-title">Himbauan Keselamatan Berkendara dan Kewaspadaan Musim Hujan</h1>
    
    <div style="font-size: var(--font-size-base); line-height: var(--line-height-base); color: var(--color-ink); margin-top: var(--space-6); display: flex; flex-direction: column; gap: var(--space-4);">
        <p><strong>Palembang (contoh)</strong> — Memasuki musim penghujan di wilayah Sumatera Selatan dan sekitarnya, PT Jasa Raharja Cabang Sumatera Selatan mengimbau seluruh pengguna jalan raya untuk meningkatkan kewaspadaan berkendara guna menekan risiko musibah kecelakaan lalu lintas.</p>
        
        <p>Berdasarkan data evaluasi lapangan, kondisi jalan yang licin serta jarak pandang yang terbatas menjadi faktor pemicu kecelakaan lalu lintas jalan. Para pengemudi kendaraan roda dua maupun roda empat diharapkan secara rutin memeriksa kesiapan teknis kendaraan, meliputi fungsi rem, lampu penerangan utama, serta ketebalan alur ban.</p>

        <p>Bagi masyarakat yang membutuhkan informasi mengenai kantor pelayanan atau berkonsultasi mengenai kelengkapan berkas santunan, portal ini menyediakan layanan informasi direktori dan konsultasi awal yang terhubung ke petugas kantor cabang terdekat.</p>
    </div>

    <div style="margin-top: var(--space-8); padding-top: var(--space-4); border-top: 1px solid var(--color-border-subtle);">
        <a href="07c-berita.html" class="btn btn-secondary">&larr; Kembali ke Daftar Berita</a>
    </div>
</article>
"""
with open(os.path.join(proto_dir, "07d-detail-berita.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Detail Berita", c_07d, ""))

# -----------------------------------------------------------------------------
# 07e-kanal-resmi.html
# -----------------------------------------------------------------------------
c_07e = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Kanal Resmi</span>
</nav>

<div class="page-header">
    <h1 class="page-title">Saluran & Kanal Resmi PT Jasa Raharja</h1>
    <p class="page-subtitle">Akses langsung ke kanal pelaporan santunan resmi, layanan contact center 24 jam, dan aplikasi digital korporat.</p>
</div>

<div class="info-box info-box-warning">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
    <div class="info-box-content">
        <span class="info-box-title">Penting: Pengajuan Klaim Resmi</span>
        <span class="info-box-desc">Portal ini merupakan sistem informasi penelitian. Untuk pengajuan berkas klaim santunan resmi yang sah secara hukum, silakan gunakan saluran resmi berikut:</span>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: var(--space-4); margin-bottom: var(--space-8);">
    <div style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4);">
        <h2 style="font-size: var(--font-size-lg); font-weight: var(--font-weight-bold); margin-bottom: var(--space-2);">Contact Center 24 Jam</h2>
        <p style="font-size: var(--font-size-base); color: var(--color-ink-secondary); margin-bottom: var(--space-3);">Layanan panggilan bebas pulsa untuk informasi dan laporan musibah.</p>
        <a href="tel:1500020" class="btn btn-primary" style="width: 100%;">Telepon 1500020 (contoh)</a>
    </div>

    <div style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4);">
        <h2 style="font-size: var(--font-size-lg); font-weight: var(--font-weight-bold); margin-bottom: var(--space-2);">Portal Web Resmi</h2>
        <p style="font-size: var(--font-size-base); color: var(--color-ink-secondary); margin-bottom: var(--space-3);">Situs portal korporat resmi PT Jasa Raharja (Persero).</p>
        <a href="https://www.jasaraharja.co.id" target="_blank" rel="noopener" class="btn btn-secondary" style="width: 100%;">Kunjungi jasaraharja.co.id &rarr;</a>
    </div>

    <div style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4);">
        <h2 style="font-size: var(--font-size-lg); font-weight: var(--font-weight-bold); margin-bottom: var(--space-2);">Aplikasi Mobile JRku</h2>
        <p style="font-size: var(--font-size-base); color: var(--color-ink-secondary); margin-bottom: var(--space-3);">Aplikasi mobile resmi untuk pengajuan santunan online dari ponsel.</p>
        <a href="https://play.google.com" target="_blank" rel="noopener" class="btn btn-secondary" style="width: 100%;">Buka di Google Play &rarr;</a>
    </div>
</div>
"""
with open(os.path.join(proto_dir, "07e-kanal-resmi.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Kanal Resmi", c_07e, ""))

# -----------------------------------------------------------------------------
# 07f-privasi.html
# -----------------------------------------------------------------------------
c_07f = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Kebijakan Privasi</span>
</nav>

<article class="container-narrow" style="padding-left: 0; padding-right: 0;">
    <h1 class="page-title">Kebijakan Privasi (Versi v1)</h1>
    <p class="page-subtitle">Ketentuan perlindungan data pribadi pemohon konsultasi santunan sesuai amanat Undang-Undang No. 27 Tahun 2022 tentang Perlindungan Data Pribadi (UU PDP).</p>

    <div style="display: flex; flex-direction: column; gap: var(--space-4); font-size: var(--font-size-base); color: var(--color-ink); line-height: var(--line-height-base);">
        <h2 class="section-title">1. Prinsip Minimasi Data</h2>
        <p>Layanan konsultasi ini dirancang berdasarkan asas minimasi data. Pemohon <strong>dilarang</strong> mencantumkan Nomor Induk Kependudukan (NIK), nomor Kartu Keluarga, nomor rekening bank, atau riwayat rekam medis terperinci di dalam pesan konsultasi.</p>

        <h2 class="section-title">2. Data yang Dikumpulkan</h2>
        <p>Data yang dikumpulkan saat Anda mengirimkan pertanyaan meliputi nama pemohon, alamat email atau nomor telepon (minimal salah satu untuk notifikasi), tanggal musibah (opsional), serta isi pesan pertanyaan.</p>

        <h2 class="section-title">3. Keamanan & Enkripsi</h2>
        <p>Seluruh data kontak dan rincian pesan dienkripsi di tingkat basis data. Akses petugas terhadap data pemohon dicatat secara otomatis dalam jejak audit (audit log) sistem.</p>

        <h2 class="section-title">4. Retensi & Penghapusan Otomatis</h2>
        <p>Data pesan konsultasi dan tiket yang telah berstatus ditutup akan dianonimkan secara otomatis setelah 30 hari (contoh), serta lampiran berkas dihapus permanen demi melindungi privasi masyarakat.</p>
    </div>
</article>
"""
with open(os.path.join(proto_dir, "07f-privasi.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Kebijakan Privasi", c_07f, ""))

# -----------------------------------------------------------------------------
# 07g-penafian.html
# -----------------------------------------------------------------------------
c_07g = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Penafian Penelitian</span>
</nav>

<article class="container-narrow" style="padding-left: 0; padding-right: 0;">
    <h1 class="page-title">Penafian Hukum & Status Penelitian</h1>
    <p class="page-subtitle">Keterangan mengenai batasan tanggung jawab hukum sistem prototipe informasi ini.</p>

    <div class="info-box info-box-info" style="margin-top: var(--space-6);">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
        <div class="info-box-content">
            <span class="info-box-title">Prototipe Penelitian Akademik</span>
            <span class="info-box-desc">Situs web ini merupakan produk penelitian skripsi/tugas akhir mahasiswa Politeknik Negeri Sriwijaya (Polsri) Tahun 2026. Situs ini bukan kanal resmi pelaporan santunan PT Jasa Raharja (Persero).</span>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: var(--space-4); font-size: var(--font-size-base); color: var(--color-ink); line-height: var(--line-height-base); margin-top: var(--space-6);">
        <p>1. Informasi lokasi kantor, jam pelayanan, dokumen persyaratan, dan batas nominal yang ditampilkan pada portal ini bersumber dari peraturan perundang-undangan dan data publik, namun tidak dapat dijadikan sebagai penetapan jaminan hukum yang mengikat.</p>
        <p>2. Penetapan hak santunan, verifikasi keabsahan kuitansi rumah sakit, dan pencairan dana santunan sepenuhnya merupakan kewenangan pejabat resmi PT Jasa Raharja yang berwenang.</p>
        <p>3. Pengelola prototipe ini tidak bertanggung jawab atas kerugian moril maupun materiil yang timbul akibat ketergantungan sepihak pada informasi yang disajikan.</p>
    </div>
</article>
"""
with open(os.path.join(proto_dir, "07g-penafian.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Penafian Penelitian", c_07g, ""))

# -----------------------------------------------------------------------------
# 08-konsultasi-form.html
# -----------------------------------------------------------------------------
c_08 = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Kirim Konsultasi</span>
</nav>

<div class="page-header">
    <h1 class="page-title">Kirim Pertanyaan Konsultasi Santunan</h1>
    <p class="page-subtitle">Ajukan pertanyaan seputar kelengkapan dokumen atau informasi kantor kepada petugas cabang terdekat.</p>
</div>

<div class="container-narrow" style="padding-left: 0; padding-right: 0;">
    
    <div class="info-box info-box-warning">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        <div class="info-box-content">
            <span class="info-box-title">Penting: Jangan Tuliskan Data Sensitif</span>
            <span class="info-box-desc">Demi privasi Anda, <strong>JANGAN</strong> menuliskan NIK KTP, nomor Kartu Keluarga, atau nomor rekening bank di dalam formulir ini.</span>
        </div>
    </div>

    <form action="09-konsultasi-konfirmasi.html" method="get">
        <div class="form-group">
            <label for="f-kantor" class="form-label">Kantor Cabang Tujuan <span class="form-label-required">*</span></label>
            <select id="f-kantor" class="select-control" required>
                <option value="">Pilih Kantor Cabang...</option>
                <option value="1" selected>Kantor Wilayah Sumatera Selatan — Jl. Contoh No. 1, Palembang (contoh)</option>
                <option value="2">Kantor Cabang Lahat — Jl. Contoh No. 1, Lahat (contoh)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="f-topik" class="form-label">Topik Pertanyaan <span class="form-label-required">*</span></label>
            <select id="f-topik" class="select-control" required>
                <option value="dokumen" selected>Kelengkapan Dokumen Persyaratan</option>
                <option value="waktu">Ketentuan Batas Waktu Pengajuan</option>
                <option value="prosedur">Prosedur Penjaminan Rumah Sakit</option>
                <option value="lainnya">Pertanyaan Lainnya</option>
            </select>
        </div>

        <div class="form-group">
            <label for="f-subjek" class="form-label">Subjek Pertanyaan <span class="form-label-required">*</span></label>
            <input type="text" id="f-subjek" class="input-control" placeholder="Contoh: Pertanyaan Berkas Kuitansi RS (contoh)" value="Pertanyaan Berkas Kuitansi RS (contoh)" required>
        </div>

        <div class="form-group">
            <label for="f-pesan" class="form-label">Rincian Pertanyaan <span class="form-label-required">*</span></label>
            <textarea id="f-pesan" class="textarea-control" required placeholder="Tuliskan pertanyaan Anda secara jelas...">Keluarga kami mengalami musibah kecelakaan di Palembang pada tanggal 10 November 2026 (contoh). Kuitansi asli sudah terkumpul, apakah perlu surat rujukan tambahan untuk perawatan lanjutan?</textarea>
            <div class="char-counter">Karakter: 198 / 2.000 (contoh)</div>
        </div>

        <div class="form-group">
            <label for="f-nama" class="form-label">Nama Anda <span class="form-label-required">*</span></label>
            <input type="text" id="f-nama" class="input-control" placeholder="Nama lengkap pengaju" value="Budi Santoso (contoh)" required>
        </div>

        <div style="background: var(--color-canvas); padding: var(--space-4); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); margin-bottom: var(--space-4);">
            <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base); margin-bottom: var(--space-1);">Kontak Balasan (Isi Minimal Satu) <span class="form-label-required">*</span></div>
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: var(--space-3);">Digunakan untuk pemberitahuan saat petugas menjawab tiket Anda.</div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: var(--space-3);">
                <div class="form-group" style="margin: 0;">
                    <label for="f-email" class="form-label">Alamat Email</label>
                    <input type="email" id="f-email" class="input-control" placeholder="nama@contoh.test" value="budi@contoh.test">
                </div>
                <div class="form-group" style="margin: 0;">
                    <label for="f-telepon" class="form-label">Nomor Telepon / WA</label>
                    <input type="tel" id="f-telepon" class="input-control" placeholder="081234567890">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" class="checkbox-input" required checked>
                <span>Saya menyetujui pemrosesan data pribadi untuk keperluan konsultasi santunan sesuai <a href="07f-privasi.html" target="_blank" style="color: var(--color-brand-primary);">Kebijakan Privasi</a> (Versi v1, contoh).</span>
            </label>
        </div>

        <div style="margin-top: var(--space-6);">
            <button type="submit" class="btn btn-primary" style="width: 100%;">Kirim Pertanyaan Konsultasi</button>
        </div>
    </form>
</div>
"""
with open(os.path.join(proto_dir, "08-konsultasi-form.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Formulir Konsultasi", c_08, "konsultasi"))

# -----------------------------------------------------------------------------
# 09-konsultasi-konfirmasi.html
# -----------------------------------------------------------------------------
c_09 = """
<div class="container-narrow" style="padding-left: 0; padding-right: 0; margin-top: var(--space-6);">
    <div style="text-align: center; margin-bottom: var(--space-6);">
        <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; border-radius: 50%; background: var(--color-success-bg); border: 2px solid var(--color-success-border); margin-bottom: var(--space-3);">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
        </div>
        <h1 class="page-title" style="margin-bottom: var(--space-1);">Pertanyaan Konsultasi Berhasil Dicatat</h1>
        <p style="font-size: var(--font-size-base); color: var(--color-ink-secondary);">Tiket Anda telah diteruskan ke petugas Kantor Cabang Palembang (contoh).</p>
    </div>

    <!-- Peringatan Keras Tampil Sekali -->
    <div class="info-box info-box-danger">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        <div class="info-box-content">
            <span class="info-box-title">PENTING &mdash; SIMPAN KODE & PIN ANDA SEKARANG</span>
            <span class="info-box-desc">PIN 6 digit ini <strong>hanya tampil satu kali pada halaman ini</strong> dan tidak dikirim via email demi kerahasiaan Anda. Salin atau catat sekarang sebelum menutup halaman ini.</span>
        </div>
    </div>

    <!-- Tampilan Kode Tiket & PIN (Responsif tidak pecah baris) -->
    <div style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-card); padding: var(--space-6); margin-bottom: var(--space-6);">
        <div style="margin-bottom: var(--space-6);">
            <div style="font-size: var(--font-size-sm); font-weight: var(--font-weight-bold); color: var(--color-ink-secondary); text-transform: uppercase; margin-bottom: var(--space-2);">KODE TIKET ANDA:</div>
            <div class="ticket-code-card" style="max-width: 100%;">
                <div class="ticket-code-value">KS-20261118-7QF4</div>
                <div class="ticket-code-actions">
                    <span class="ticket-code-badge">(contoh kode tiket)</span>
                    <button class="btn btn-secondary" style="min-height: 38px; padding: 0 var(--space-3); font-size: var(--font-size-sm);" onclick="alert('Kode tiket disalin!')">Salin Kode</button>
                </div>
            </div>
        </div>

        <div>
            <div style="font-size: var(--font-size-sm); font-weight: var(--font-weight-bold); color: var(--color-ink-secondary); text-transform: uppercase; margin-bottom: var(--space-2);">PIN RAHASIA (6 DIGIT):</div>
            <div class="pin-input-group" style="max-width: 100%;">
                <input type="text" class="pin-digit" value="4" readonly aria-label="Digit 1">
                <input type="text" class="pin-digit" value="8" readonly aria-label="Digit 2">
                <input type="text" class="pin-digit" value="2" readonly aria-label="Digit 3">
                <input type="text" class="pin-digit" value="9" readonly aria-label="Digit 4">
                <input type="text" class="pin-digit" value="1" readonly aria-label="Digit 5">
                <input type="text" class="pin-digit" value="5" readonly aria-label="Digit 6">
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: var(--space-2);">
                <span class="form-hint">6 digit angka rahasia (contoh)</span>
                <button class="btn btn-secondary" style="min-height: 38px; padding: 0 var(--space-3); font-size: var(--font-size-sm);" onclick="alert('PIN disalin!')">Salin PIN</button>
            </div>
        </div>
    </div>

    <!-- Tombol Lanjut ke Pelacakan -->
    <div style="display: flex; flex-direction: column; gap: var(--space-3);">
        <a href="10-konsultasi-lacak.html" class="btn btn-primary" style="width: 100%;">Buka Halaman Pelacakan Tiket &rarr;</a>
        <a href="01-beranda.html" class="btn btn-ghost" style="text-align: center;">Kembali ke Beranda</a>
    </div>
</div>
"""
with open(os.path.join(proto_dir, "09-konsultasi-konfirmasi.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Konfirmasi Tiket Konsultasi", c_09, "konsultasi"))

# -----------------------------------------------------------------------------
# 10-konsultasi-lacak.html
# -----------------------------------------------------------------------------
c_10 = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Lacak Tiket</span>
</nav>

<div class="page-header">
    <h1 class="page-title">Lacak Status & Balasan Konsultasi</h1>
    <p class="page-subtitle">Masukkan Kode Tiket dan PIN rahasia 6 digit untuk membaca tanggapan dari petugas kantor cabang.</p>
</div>

<div class="container-narrow" style="padding-left: 0; padding-right: 0;">
    
    <!-- Form Masuk Lacak Tiket -->
    <form action="11-konsultasi-percakapan.html" method="get" style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-6); margin-bottom: var(--space-6);">
        <div class="form-group">
            <label for="l-kode" class="form-label">Kode Tiket <span class="form-label-required">*</span></label>
            <input type="text" id="l-kode" class="input-control" placeholder="Contoh: KS-20261118-7QF4" value="KS-20261118-7QF4" required style="font-family: var(--font-family-tabular);">
        </div>

        <div class="form-group">
            <label class="form-label">PIN Rahasia (6 Digit) <span class="form-label-required">*</span></label>
            <div class="pin-input-group" style="margin-top: var(--space-1);">
                <input type="text" class="pin-digit" maxlength="1" value="4" required aria-label="Digit 1">
                <input type="text" class="pin-digit" maxlength="1" value="8" required aria-label="Digit 2">
                <input type="text" class="pin-digit" maxlength="1" value="2" required aria-label="Digit 3">
                <input type="text" class="pin-digit" maxlength="1" value="9" required aria-label="Digit 4">
                <input type="text" class="pin-digit" maxlength="1" value="1" required aria-label="Digit 5">
                <input type="text" class="pin-digit" maxlength="1" value="5" required aria-label="Digit 6">
            </div>
            <span class="form-hint">Masukkan 6 digit angka PIN yang Anda simpan saat mengirim tiket (contoh).</span>
        </div>

        <div style="margin-top: var(--space-6);">
            <button type="submit" class="btn btn-primary" style="width: 100%;">Buka Tiket Konsultasi &rarr;</button>
        </div>
    </form>

    <!-- Spesimen Varian Galat & Terkunci untuk Evaluasi Desain -->
    <div style="border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-6);">
        <h2 class="section-title">Spesimen Varian Kondisi Lacak Tiket</h2>
        
        <!-- Varian Galat -->
        <div class="info-box info-box-danger" style="margin-bottom: var(--space-3);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
            <div class="info-box-content">
                <span class="info-box-title">Varian Galat: Kombinasi Tidak Sesuai</span>
                <span class="info-box-desc">Kode tiket atau PIN yang Anda masukkan tidak sesuai. Silakan periksa kembali catatan Anda.</span>
            </div>
        </div>

        <!-- Varian Terkunci Sementara -->
        <div class="info-box info-box-warning">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            <div class="info-box-content">
                <span class="info-box-title">Varian Terkunci: Terlalu Banyak Percobaan</span>
                <span class="info-box-desc">Percobaan gagal telah mencapai batas 5 kali. Demi keamanan, pelacakan tiket ini ditangguhkan selama 15 menit (contoh).</span>
            </div>
        </div>
    </div>
</div>
"""
with open(os.path.join(proto_dir, "10-konsultasi-lacak.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Lacak Tiket", c_10, "lacak"))

# -----------------------------------------------------------------------------
# 11-konsultasi-percakapan.html
# -----------------------------------------------------------------------------
c_11 = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <a href="10-konsultasi-lacak.html" class="breadcrumb-link">Lacak Tiket</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Percakapan Tiket</span>
</nav>

<div class="page-header" style="margin-bottom: var(--space-4);">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-2);">
        <div>
            <div style="display: flex; gap: var(--space-2); align-items: center; margin-bottom: var(--space-1); flex-wrap: wrap;">
                <span class="ticket-code-value" style="font-size: 1.125rem;">KS-20261118-7QF4</span>
                <span class="badge badge-answered">Sudah Dijawab (contoh)</span>
            </div>
            <h1 class="page-title" style="font-size: var(--font-size-xl); margin-bottom: 0;">Subjek: Pertanyaan Berkas Kuitansi RS (contoh)</h1>
        </div>
        <a href="10-konsultasi-lacak.html" class="btn btn-secondary" style="font-size: var(--font-size-sm); min-height: 38px;">Keluar Sesi Lacak</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr)); gap: var(--space-8); margin-bottom: var(--space-8);">
    
    <!-- Kolom Kiri: Riwayat Percakapan Publik -->
    <div>
        <h2 class="section-title" style="margin-top: 0;">Riwayat Percakapan Publik</h2>
        
        <!-- Pesan Penanya -->
        <div style="margin-bottom: var(--space-4); display: flex; flex-direction: column; align-items: flex-end;">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: 2px;">Anda &bull; 18 Nov 2026, 08:15 WIB (contoh)</div>
            <div style="background: var(--color-info-bg); border: 1px solid #BFDBFE; border-radius: var(--radius-control); padding: var(--space-4); max-width: 90%;">
                <p style="font-size: var(--font-size-base); color: var(--color-info-ink); line-height: var(--line-height-base);">
                    Keluarga kami mengalami musibah kecelakaan di Palembang pada tanggal 10 November 2026 (contoh). Kuitansi asli sudah terkumpul, apakah perlu surat rujukan tambahan untuk perawatan lanjutan?
                </p>
            </div>
        </div>

        <!-- Balasan Petugas Cabang (Hanya Pesan Publik, Catatan Internal Tidak Pernah Tampil) -->
        <div style="margin-bottom: var(--space-6); display: flex; flex-direction: column; align-items: flex-start;">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: 2px;">Petugas Kantor Cabang Palembang &bull; 18 Nov 2026, 10:20 WIB (contoh)</div>
            <div style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4); max-width: 90%;">
                <p style="font-size: var(--font-size-base); color: var(--color-ink); line-height: var(--line-height-base); margin-bottom: var(--space-2);">
                    Yth. Bapak Budi Santoso, terima kasih telah menghubungi kami.
                </p>
                <p style="font-size: var(--font-size-base); color: var(--color-ink); line-height: var(--line-height-base);">
                    Untuk perawatan lanjutan, apabila dilakukan di rumah sakit yang sama, kuitansi asli dan rincian biaya farmasi sudah cukup. Surat rujukan hanya diperlukan apabila pasien dipindahkan ke fasilitas kesehatan lain. Silakan membawa berkas fisik asli ke kantor cabang kami di Palembang pada jam kerja.
                </p>
            </div>
        </div>

        <!-- Form Kirim Tanggapan Balasan -->
        <div style="border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-4);">
            <div class="form-group">
                <label for="f-balasan-penanya" class="form-label">Kirim Tanggapan Tambahan</label>
                <textarea id="f-balasan-penanya" class="textarea-control" placeholder="Tuliskan tanggapan tambahan jika ada informasi yang belum jelas..."></textarea>
            </div>
            <button class="btn btn-primary" onclick="alert('Balasan terkirim!')">Kirim Tanggapan</button>
        </div>
    </div>

    <!-- Kolom Kanan: Linimasa Status & Umpan Balik Layanan -->
    <div>
        <h2 class="section-title" style="margin-top: 0;">Linimasa Status Tiket</h2>
        
        <div style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4); margin-bottom: var(--space-6);">
            <div style="display: flex; flex-direction: column; gap: var(--space-3);">
                <div style="display: flex; gap: var(--space-3); align-items: flex-start;">
                    <div style="width: 10px; height: 10px; border-radius: 50%; background: #16A34A; margin-top: 6px; flex-shrink: 0;"></div>
                    <div>
                        <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">Sudah Dijawab Petugas</div>
                        <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">18 Nov 2026, 10:20 WIB (contoh)</div>
                    </div>
                </div>

                <div style="display: flex; gap: var(--space-3); align-items: flex-start;">
                    <div style="width: 10px; height: 10px; border-radius: 50%; background: #F59E0B; margin-top: 6px; flex-shrink: 0;"></div>
                    <div>
                        <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">Sedang Diproses oleh Petugas</div>
                        <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">18 Nov 2026, 09:00 WIB (contoh)</div>
                    </div>
                </div>

                <div style="display: flex; gap: var(--space-3); align-items: flex-start;">
                    <div style="width: 10px; height: 10px; border-radius: 50%; background: var(--color-border-strong); margin-top: 6px; flex-shrink: 0;"></div>
                    <div>
                        <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">Tiket Baru Masuk</div>
                        <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">18 Nov 2026, 08:15 WIB (contoh)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Widget Penilaian / Kepuasan Layanan -->
        <div style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4);">
            <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base); margin-bottom: var(--space-1);">Beri Penilaian Layanan Konsultasi</div>
            <p style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: var(--space-3);">Bagaimana kepuasan Anda terhadap tanggapan petugas kami?</p>
            
            <div style="display: flex; gap: var(--space-2); margin-bottom: var(--space-3);">
                <button class="btn btn-secondary" style="min-width: 44px; padding: 0;">1</button>
                <button class="btn btn-secondary" style="min-width: 44px; padding: 0;">2</button>
                <button class="btn btn-secondary" style="min-width: 44px; padding: 0;">3</button>
                <button class="btn btn-secondary" style="min-width: 44px; padding: 0;">4</button>
                <button class="btn btn-primary" style="min-width: 44px; padding: 0;">5</button>
            </div>
            
            <div class="form-group" style="margin-bottom: var(--space-3);">
                <input type="text" class="input-control" placeholder="Komentar singkat (opsional)...">
            </div>
            <button class="btn btn-secondary" style="font-size: var(--font-size-sm); min-height: 38px;">Kirim Penilaian</button>
        </div>
    </div>
</div>
"""
with open(os.path.join(proto_dir, "11-konsultasi-percakapan.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Percakapan Tiket", c_11, "lacak"))

print("07a-07g, 08-11 generated successfully.")
