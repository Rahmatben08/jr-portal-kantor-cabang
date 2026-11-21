import os

proto_dir = r"C:\Users\ghali\.gemini\antigravity\scratch\jr-portal-kantor-cabang\prototype"
os.makedirs(proto_dir, exist_ok=True)

# Helper function
def make_header(active_nav=""):
    nav_links = [
        ("Kantor Cabang", "02-direktori-kantor.html", "kantor"),
        ("Panduan Santunan", "04-panduan-langkah1.html", "panduan"),
        ("Konsultasi", "08-konsultasi-form.html", "konsultasi"),
        ("Dasar Hukum", "07a-dasar-hukum.html", "dasar-hukum"),
        ("FAQ", "07b-faq.html", "faq"),
        ("Lacak Tiket", "10-konsultasi-lacak.html", "lacak"),
    ]
    links_html = ""
    for label, href, key in nav_links:
        act_class = " active" if active_nav == key else ""
        links_html += f'<a href="{href}" class="nav-link{act_class}">{label}</a>\n'

    return f"""
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <!-- Prototype Banner Resmi -->
    <aside class="prototype-banner" role="complementary" aria-label="Penafian status prototipe">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
        <span>Prototipe penelitian — Bukan situs resmi PT Jasa Raharja</span>
    </aside>

    <!-- Header Publik -->
    <header class="site-header">
        <div class="site-header-inner">
            <a href="01-beranda.html" class="header-brand">
                <img src="images/jasa-raharja-logo.png" alt="Logo Resmi PT Jasa Raharja (Persero)" class="brand-logo-img" width="44" height="40">
                <div class="header-title-text">
                    <span class="header-title-main">Portal Informasi Kantor</span>
                    <span class="header-title-sub">PT Jasa Raharja (Persero) (contoh)</span>
                </div>
            </a>

            <nav class="nav-desktop" aria-label="Navigasi Utama">
                {links_html}
            </nav>

            <button class="menu-toggle-btn" aria-label="Buka menu navigasi" aria-expanded="false" onclick="toggleMenu()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
        <div id="mobile-nav" class="mobile-nav-panel">
            {links_html}
        </div>
    </header>
    """

def make_footer():
    return """
    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-brand-row">
                <img src="images/jasa-raharja-logo.png" alt="Logo PT Jasa Raharja" class="footer-logo-img" width="48" height="44">
                <div>
                    <div class="footer-brand-title">PT Jasa Raharja (Persero)</div>
                    <p class="footer-brand-mandate">Melaksanakan Asuransi Kecelakaan Penumpang Alat Angkutan Umum dan Asuransi Tanggung Jawab Menurut Hukum Terhadap Pihak Ketiga sebagaimana diatur UU No. 33 & 34 Tahun 1964 berikut peraturan pelaksanaannya (contoh).</p>
                </div>
            </div>

            <div class="footer-contact-row">
                <span><strong>Kantor Pusat:</strong> Jl. H. R. Rasuna Said Kav. C-2 Kuningan, Jakarta 12920 (contoh)</span>
                <span><strong>Contact Center:</strong> 1500020 (contoh)</span>
                <span><strong>SMS/WA:</strong> 081210500500 (contoh)</span>
                <span><strong>Telepon:</strong> (021) 5203454 (contoh)</span>
            </div>

            <ul class="footer-nav">
                <li><a href="07f-privasi.html" class="footer-link">Kebijakan Privasi</a></li>
                <li><a href="07a-dasar-hukum.html" class="footer-link">Dasar Hukum</a></li>
                <li><a href="07g-penafian.html" class="footer-link">Penafian Penelitian</a></li>
                <li><a href="07b-faq.html" class="footer-link">Tanya Jawab (FAQ)</a></li>
                <li><a href="07e-kanal-resmi.html" class="footer-link">Kanal Resmi Jasa Raharja</a></li>
                <li><a href="12-admin-login.html" class="footer-link">Portal Staf Admin</a></li>
            </ul>
            <div class="footer-meta">
                <p>Prototipe Sistem Informasi Portal Kantor Cabang dan Konsultasi Santunan Jasa Raharja (contoh).</p>
                <p>Dibuat untuk penelitian akademik Politeknik Negeri Sriwijaya (Polsri) Tahun 2026. Bukan kanal resmi pelaporan santunan.</p>
            </div>
        </div>
    </footer>
    <script>
    function toggleMenu() {
        const p = document.getElementById('mobile-nav');
        const b = document.querySelector('.menu-toggle-btn');
        if (p) {
            const isOpen = p.classList.toggle('open');
            b.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
    }
    </script>
    """

def wrap_page(title, content, active_nav=""):
    return f"""<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{title} — Portal Jasa Raharja</title>
    <link rel="stylesheet" href="prototype-base.css">
</head>
<body>
    {make_header(active_nav)}
    <main id="main-content" class="container">
        {content}
    </main>
    {make_footer()}
</body>
</html>
"""

# =============================================================================
# 02-direktori-kantor.html
# =============================================================================
c_02 = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Direktori Kantor</span>
</nav>

<div class="page-header">
    <h1 class="page-title">Direktori Kantor Cabang & Pelayanan</h1>
    <p class="page-subtitle">Daftar alamat, kontak layanan, dan wilayah kerja kantor Jasa Raharja di seluruh Indonesia.</p>
</div>

<!-- Filter Pencarian -->
<section style="margin-bottom: var(--space-6); background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4);">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)); gap: var(--space-3); align-items: end;">
        <div class="form-group" style="margin: 0;">
            <label for="filter-cari" class="form-label">Cari Nama / Kota</label>
            <input type="search" id="filter-cari" class="input-control" placeholder="Kata kunci...">
        </div>
        <div class="form-group" style="margin: 0;">
            <label for="filter-provinsi" class="form-label">Provinsi</label>
            <select id="filter-provinsi" class="select-control">
                <option value="">Semua Provinsi</option>
                <option value="sumsel" selected>Sumatera Selatan (contoh)</option>
                <option value="jatim">Jawa Timur (contoh)</option>
            </select>
        </div>
        <div class="form-group" style="margin: 0;">
            <label for="filter-jenis" class="form-label">Jenis Kantor</label>
            <select id="filter-jenis" class="select-control">
                <option value="">Semua Jenis Kantor</option>
                <option value="kanwil">Kantor Wilayah</option>
                <option value="cabang">Kantor Cabang</option>
                <option value="kp">Kantor Pelayanan</option>
            </select>
        </div>
        <div style="display: flex; gap: var(--space-2);">
            <button class="btn btn-secondary" style="flex: 1;">Atur Ulang</button>
            <button class="btn btn-primary" style="flex: 1;">Filter</button>
        </div>
    </div>
</section>

<!-- Jumlah Hasil -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4);">
    <span style="font-size: var(--font-size-base); color: var(--color-ink-secondary);">Menampilkan 3 kantor cabang aktif (contoh)</span>
</div>

<!-- Daftar Kantor (Baris Polos Bergaris Tipis) -->
<section style="display: flex; flex-direction: column; gap: var(--space-4); margin-bottom: var(--space-6);">
    <!-- Item 1 -->
    <article style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-2); margin-bottom: var(--space-2);">
            <div style="display: flex; gap: var(--space-2); align-items: center; flex-wrap: wrap;">
                <span class="badge badge-verified">Kantor Wilayah</span>
                <span class="badge badge-answered">Terverifikasi: 18 Nov 2026 (contoh)</span>
            </div>
            <span style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">Sumatera Selatan</span>
        </div>
        <h2 style="font-size: var(--font-size-xl); font-weight: var(--font-weight-bold); margin-bottom: var(--space-2);">
            <a href="03-detail-kantor.html" style="color: var(--color-ink); text-decoration: none;">Kantor Wilayah Sumatera Selatan (contoh)</a>
        </h2>
        <p style="color: var(--color-ink-secondary); font-size: var(--font-size-base); margin-bottom: var(--space-3);">
            Jl. Contoh No. 1, Kec. Ilir Timur I, Kota Palembang, Sumatera Selatan (contoh)
        </p>
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-3); border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-3);">
            <span style="font-size: var(--font-size-base); color: var(--color-ink);">Telepon: (0711) 354040 (contoh)</span>
            <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                <a href="08-konsultasi-form.html" class="btn btn-secondary">Konsultasi</a>
                <a href="03-detail-kantor.html" class="btn btn-primary">Lihat Detail Kantor</a>
            </div>
        </div>
    </article>

    <!-- Item 2 -->
    <article style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-2); margin-bottom: var(--space-2);">
            <div style="display: flex; gap: var(--space-2); align-items: center; flex-wrap: wrap;">
                <span class="badge badge-closed">Kantor Cabang</span>
                <span class="badge badge-answered">Terverifikasi: 15 Nov 2026 (contoh)</span>
            </div>
            <span style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">Sumatera Selatan</span>
        </div>
        <h2 style="font-size: var(--font-size-xl); font-weight: var(--font-weight-bold); margin-bottom: var(--space-2);">
            <a href="03-detail-kantor.html" style="color: var(--color-ink); text-decoration: none;">Kantor Cabang Lahat (contoh)</a>
        </h2>
        <p style="color: var(--color-ink-secondary); font-size: var(--font-size-base); margin-bottom: var(--space-3);">
            Jl. Contoh No. 1, Bandar Jaya, Kabupaten Lahat, Sumatera Selatan (contoh)
        </p>
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-3); border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-3);">
            <span style="font-size: var(--font-size-base); color: var(--color-ink);">Telepon: (0731) 321000 (contoh)</span>
            <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                <a href="08-konsultasi-form.html" class="btn btn-secondary">Konsultasi</a>
                <a href="03-detail-kantor.html" class="btn btn-primary">Lihat Detail Kantor</a>
            </div>
        </div>
    </article>

    <!-- Item 3 -->
    <article style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-2); margin-bottom: var(--space-2);">
            <div style="display: flex; gap: var(--space-2); align-items: center; flex-wrap: wrap;">
                <span class="badge badge-closed">Kantor Cabang</span>
                <span class="badge badge-unverified">Sedang Diverifikasi Sumber Resmi</span>
            </div>
            <span style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">Sumatera Selatan</span>
        </div>
        <h2 style="font-size: var(--font-size-xl); font-weight: var(--font-weight-bold); margin-bottom: var(--space-2);">
            <a href="03-detail-kantor.html" style="color: var(--color-ink); text-decoration: none;">Kantor Cabang Baturaja (contoh)</a>
        </h2>
        <p style="color: var(--color-ink-secondary); font-size: var(--font-size-base); margin-bottom: var(--space-3);">
            Jl. Contoh No. 1, Baturaja Lama, Kabupaten Ogan Komering Ulu (contoh)
        </p>
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-3); border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-3);">
            <span style="font-size: var(--font-size-base); color: var(--color-ink);">Telepon: (0735) 320111 (contoh)</span>
            <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                <a href="08-konsultasi-form.html" class="btn btn-secondary">Konsultasi</a>
                <a href="03-detail-kantor.html" class="btn btn-primary">Lihat Detail Kantor</a>
            </div>
        </div>
    </article>
</section>

<!-- Varian Tidak Ada Hasil (Empty State Specimen) -->
<div style="background: var(--color-canvas); border: 1px dashed var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-6); text-align: center; margin-bottom: var(--space-6);">
    <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-lg); color: var(--color-ink); margin-bottom: var(--space-1);">Varian Kosong: Belum Ditemukan Kantor yang Sesuai</div>
    <p style="color: var(--color-ink-secondary); font-size: var(--font-size-base); margin-bottom: var(--space-3);">Coba gunakan kata kunci kota lain atau atur ulang filter pencarian Anda.</p>
    <a href="02-direktori-kantor.html" class="btn btn-secondary">Atur Ulang Semua Filter</a>
</div>

<!-- Paginasi -->
<nav class="pagination" aria-label="Paginasi Halaman Direktori">
    <button class="page-btn btn-disabled" disabled aria-disabled="true">Sebelumnya</button>
    <button class="page-btn active" aria-current="page">1</button>
    <button class="page-btn">2</button>
    <button class="page-btn">Berikutnya</button>
</nav>
"""
with open(os.path.join(proto_dir, "02-direktori-kantor.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Direktori Kantor", c_02, "kantor"))

# =============================================================================
# 03-detail-kantor.html
# =============================================================================
c_03 = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <a href="02-direktori-kantor.html" class="breadcrumb-link">Direktori Kantor</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Kanwil Sumatera Selatan (contoh)</span>
</nav>

<div class="page-header">
    <div style="display: flex; gap: var(--space-2); margin-bottom: var(--space-2); flex-wrap: wrap;">
        <span class="badge badge-verified">Kantor Wilayah</span>
        <span class="badge badge-answered">Terverifikasi: 18 Nov 2026 (contoh)</span>
    </div>
    <h1 class="page-title">Kantor Wilayah Sumatera Selatan (contoh)</h1>
    <p class="page-subtitle">Kantor koordinasi operasional wilayah provinsi Sumatera Selatan.</p>
</div>

<!-- Tombol Tindakan Cepat -->
<section style="display: flex; gap: var(--space-3); flex-wrap: wrap; margin-bottom: var(--space-8);">
    <a href="08-konsultasi-form.html" class="btn btn-primary">Konsultasi ke Kantor Ini</a>
    <a href="#peta" class="btn btn-secondary">Buka Rute di Peta</a>
    <a href="tel:0711354040" class="btn btn-secondary">Hubungi (0711) 354040 (contoh)</a>
</section>

<!-- Informasi Profil & Jam Layanan -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr)); gap: var(--space-6); margin-bottom: var(--space-8);">
    <div>
        <h2 class="section-title" style="margin-top: 0;">Alamat & Kontak Lengkap</h2>
        <p style="font-size: var(--font-size-base); color: var(--color-ink); margin-bottom: var(--space-2);">
            Jl. Contoh No. 1, Kelurahan 26 Ilir, Kecamatan Ilir Timur I, Kota Palembang, Sumatera Selatan (contoh)
        </p>
        <p style="font-size: var(--font-size-base); color: var(--color-ink-secondary); margin-bottom: var(--space-2);">
            Kode Pos: 30121 (contoh)
        </p>
        <p style="font-size: var(--font-size-base); color: var(--color-ink-secondary);">
            Email Layanan: kanwil.sumsel@contoh.test (contoh)
        </p>
    </div>

    <div>
        <h2 class="section-title" style="margin-top: 0;">Jam Layanan Kantor</h2>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr><th>Hari</th><th>Jam Buka</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <tr><td>Senin – Kamis</td><td>08.00 – 16.00 WIB (contoh)</td><td><span class="status-pill status-open">Buka</span></td></tr>
                    <tr><td>Jumat</td><td>08.00 – 16.30 WIB (contoh)</td><td><span class="status-pill status-open">Buka</span></td></tr>
                    <tr><td>Sabtu – Minggu</td><td>—</td><td><span class="status-pill status-closed">Tutup</span></td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Varian Kondisi Jam Layanan Belum Tersedia -->
        <div style="background: var(--color-canvas); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-3); font-size: var(--font-size-sm); color: var(--color-ink-secondary);">
            <strong>Varian Kondisi B:</strong> Bila jam layanan belum terkonfirmasi, ditampilkan pesan: <em>"Jam layanan belum tersedia di portal ini. Silakan hubungi kantor sebelum berkunjung."</em>
        </div>
    </div>
</div>

<!-- Peta Lokasi -->
<section id="peta" style="margin-bottom: var(--space-8);">
    <h2 class="section-title">Peta Lokasi Kantor</h2>
    <div style="height: 240px; background-color: var(--color-surface-muted); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); display: flex; align-items: center; justify-content: center; flex-direction: column; gap: var(--space-2); padding: var(--space-4); text-align: center;">
        <span style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">Kontainer Peta Interaktif (Leaflet / OSM, contoh)</span>
        <span style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">Koordinat: -2.976074, 104.745631 (contoh)</span>
        <span style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">(Varian C: Bila koordinat null, peta tidak dimuat dan langsung menampilkan teks alamat di atas)</span>
    </div>
</section>

<!-- Relasi Jaringan Kantor -->
<section style="border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-6);">
    <h2 class="section-title">Relasi Jaringan Kantor</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: var(--space-4);">
        <div>
            <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base); margin-bottom: var(--space-1);">Kantor Induk:</div>
            <a href="02-direktori-kantor.html" style="color: var(--color-brand-primary); font-size: var(--font-size-base);">Kantor Pusat PT Jasa Raharja (Jakarta, contoh)</a>
        </div>
        <div>
            <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base); margin-bottom: var(--space-1);">Kantor di Bawah Koordinasi:</div>
            <ul style="padding-left: var(--space-4); color: var(--color-ink); font-size: var(--font-size-base);">
                <li><a href="03-detail-kantor.html" style="color: var(--color-brand-primary);">Kantor Cabang Lahat (contoh)</a></li>
                <li><a href="03-detail-kantor.html" style="color: var(--color-brand-primary);">Kantor Cabang Baturaja (contoh)</a></li>
            </ul>
        </div>
    </div>
</section>
"""
with open(os.path.join(proto_dir, "03-detail-kantor.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Detail Kantor Cabang", c_03, "kantor"))

# =============================================================================
# 04-panduan-langkah1.html
# =============================================================================
c_04 = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Panduan Santunan</span>
</nav>

<div class="page-header">
    <h1 class="page-title">Panduan Informasi Dokumen Santunan</h1>
    <p class="page-subtitle">Ketahui kelengkapan dokumen persyaratan dan ketentuan batas waktu pengajuan dalam 3 langkah terarah.</p>
</div>

<!-- Stepper 3 Langkah (Langkah 1 Aktif) -->
<div class="stepper" role="tablist">
    <div class="step-item active" aria-current="step">
        <div class="step-num">1</div>
        <span>1. Kondisi Korban</span>
    </div>
    <div class="step-divider" aria-hidden="true"></div>
    <div class="step-item">
        <div class="step-num">2</div>
        <span>2. Jenis Santunan</span>
    </div>
    <div class="step-divider" aria-hidden="true"></div>
    <div class="step-item">
        <div class="step-num">3</div>
        <span>3. Hasil Panduan</span>
    </div>
</div>

<div class="container-narrow" style="padding-left: 0; padding-right: 0;">
    <h2 class="section-title">Langkah 1 dari 3: Bagaimana kondisi korban musibah kecelakaan?</h2>
    <p class="section-subtitle">Pilih salah satu kondisi korban di bawah ini untuk menentukan daftar dokumen yang relevan.</p>

    <!-- 4 Pilihan Radio Sesuai Rancangan Sistem Bagian 2.4 -->
    <form action="05-panduan-langkah2.html" method="get">
        <label class="radio-card selected">
            <input type="radio" name="kondisi" value="A" class="radio-card-input" checked>
            <div class="radio-card-body">
                <span class="radio-card-title">A. Luka-luka dirawat</span>
                <span class="radio-card-desc">Korban mengalami luka-luka dan menjalani perawatan medis di fasilitas kesehatan.</span>
            </div>
        </label>

        <label class="radio-card">
            <input type="radio" name="kondisi" value="B" class="radio-card-input">
            <div class="radio-card-body">
                <span class="radio-card-title">B. Luka hingga cacat tetap</span>
                <span class="radio-card-desc">Korban mengalami luka yang mengakibatkan hilangnya fungsi anggota badan secara permanen.</span>
            </div>
        </label>

        <label class="radio-card">
            <input type="radio" name="kondisi" value="C" class="radio-card-input">
            <div class="radio-card-body">
                <span class="radio-card-title">C. Luka lalu meninggal dunia</span>
                <span class="radio-card-desc">Korban sempat mendapatkan perawatan medis di rumah sakit sebelum dinyatakan meninggal dunia.</span>
            </div>
        </label>

        <label class="radio-card">
            <input type="radio" name="kondisi" value="D" class="radio-card-input">
            <div class="radio-card-body">
                <span class="radio-card-title">D. Meninggal di tempat kejadian</span>
                <span class="radio-card-desc">Korban meninggal dunia secara langsung di lokasi kejadian musibah kecelakaan.</span>
            </div>
        </label>

        <div style="margin-top: var(--space-6); display: flex; justify-content: space-between; align-items: center;">
            <a href="01-beranda.html" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Lanjut ke Langkah 2 &rarr;</button>
        </div>
    </form>
</div>
"""
with open(os.path.join(proto_dir, "04-panduan-langkah1.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Panduan Langkah 1: Kondisi Korban", c_04, "panduan"))

# =============================================================================
# 05-panduan-langkah2.html
# =============================================================================
c_05 = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <a href="04-panduan-langkah1.html" class="breadcrumb-link">Panduan Santunan</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Langkah 2</span>
</nav>

<div class="page-header">
    <h1 class="page-title">Panduan Informasi Dokumen Santunan</h1>
    <p class="page-subtitle">Ketahui kelengkapan dokumen persyaratan dan ketentuan batas waktu pengajuan dalam 3 langkah terarah.</p>
</div>

<!-- Stepper (Langkah 2 Aktif) -->
<div class="stepper" role="tablist">
    <div class="step-item completed">
        <div class="step-num" aria-hidden="true">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
        </div>
        <span>1. Kondisi Korban</span>
    </div>
    <div class="step-divider" aria-hidden="true"></div>
    <div class="step-item active" aria-current="step">
        <div class="step-num">2</div>
        <span>2. Jenis Santunan</span>
    </div>
    <div class="step-divider" aria-hidden="true"></div>
    <div class="step-item">
        <div class="step-num">3</div>
        <span>3. Hasil Panduan</span>
    </div>
</div>

<div class="container-narrow" style="padding-left: 0; padding-right: 0;">
    <h2 class="section-title">Langkah 2 dari 3: Apa jenis moda atau kecelakaan yang terjadi?</h2>
    <p class="section-subtitle">Pilih salah satu dari 3 kategori perlindungan hukum berikut:</p>

    <!-- 3 Pilihan Sesuai Arahan Pengguna -->
    <form action="06-panduan-langkah3-hasil.html" method="get">
        <label class="radio-card selected">
            <input type="radio" name="coverage" value="road_traffic" class="radio-card-input" checked>
            <div class="radio-card-body">
                <span class="radio-card-title">Lalu lintas jalan</span>
                <span class="radio-card-desc">Tabrakan antar dua kendaraan bermotor atau pejalan kaki yang tertabrak kendaraan di jalan raya (UU No. 34/1964).</span>
            </div>
        </label>

        <label class="radio-card">
            <input type="radio" name="coverage" value="public_transport" class="radio-card-input">
            <div class="radio-card-body">
                <span class="radio-card-title">Angkutan umum</span>
                <span class="radio-card-desc">Penumpang sah pada alat angkutan penumpang umum resmi darat, laut, sungai, danau, atau udara (UU No. 33/1964).</span>
            </div>
        </label>

        <label class="radio-card">
            <input type="radio" name="coverage" value="unknown" class="radio-card-input">
            <div class="radio-card-body">
                <span class="radio-card-title">Saya tidak tahu</span>
                <span class="radio-card-desc">Pilih ini jika Anda belum yakin kategori hukumnya. Portal akan menampilkan perbandingan kedua rezim perlindungan.</span>
            </div>
        </label>

        <div style="margin-top: var(--space-6); display: flex; justify-content: space-between; align-items: center;">
            <a href="04-panduan-langkah1.html" class="btn btn-secondary">&larr; Kembali ke Langkah 1</a>
            <button type="submit" class="btn btn-primary">Lihat Hasil Panduan &rarr;</button>
        </div>
    </form>
</div>
"""
with open(os.path.join(proto_dir, "05-panduan-langkah2.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Panduan Langkah 2: Jenis Santunan", c_05, "panduan"))

# =============================================================================
# 06-panduan-langkah3-hasil.html
# =============================================================================
c_06 = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <a href="04-panduan-langkah1.html" class="breadcrumb-link">Panduan Santunan</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Hasil Panduan</span>
</nav>

<div class="page-header" style="margin-bottom: var(--space-4);">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-2);">
        <div>
            <h1 class="page-title">Hasil Panduan Informasi Dokumen Santunan</h1>
            <p class="page-subtitle" style="margin-bottom: 0;">Skenario Terpilih: Kondisi A (Luka-luka dirawat) &mdash; Lalu Lintas Jalan (contoh)</p>
        </div>
        <button class="btn btn-secondary" onclick="window.print()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
            Cetak / Simpan PDF
        </button>
    </div>
</div>

<!-- KOTAK INFORMASI UMUM DI PALING ATAS (Aturan Mutlak Desain) -->
<div class="info-box info-box-info" role="region" aria-label="Penafian Hasil Panduan">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
    <div class="info-box-content">
        <span class="info-box-title">Informasi Umum (Bukan Penetapan Persetujuan Hak Santunan)</span>
        <span class="info-box-desc">Daftar dokumen persyaratan, batas waktu, dan batas nominal di bawah ini merupakan ringkasan informatif awal. Keputusan resmi persetujuan santunan merupakan kewenangan pejabat PT Jasa Raharja setelah berkas fisik asli diverifikasi.</span>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 340px), 1fr)); gap: var(--space-8); margin-bottom: var(--space-8);">
    
    <!-- Kolom Kiri: Checklist Dokumen Persyaratan -->
    <div>
        <h2 class="section-title" style="margin-top: 0;">Daftar Dokumen Persyaratan</h2>
        <p class="section-subtitle">Gunakan kotak centang di bawah ini untuk mencatat persiapan dokumen keluarga Anda:</p>

        <div style="display: flex; flex-direction: column; gap: var(--space-3);">
            <label class="checkbox-label" style="background: var(--color-surface); padding: var(--space-3); border: 1px solid var(--color-border-default); border-radius: var(--radius-control);">
                <input type="checkbox" class="checkbox-input" checked>
                <div>
                    <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">Formulir Pengajuan Santunan <span class="badge badge-verified">Wajib</span></div>
                    <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">Diisi dan ditandatangani oleh pemohon atau ahli waris sah.</div>
                </div>
            </label>

            <label class="checkbox-label" style="background: var(--color-surface); padding: var(--space-3); border: 1px solid var(--color-border-default); border-radius: var(--radius-control);">
                <input type="checkbox" class="checkbox-input" checked>
                <div>
                    <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">Laporan Polisi & Sketsa TKP <span class="badge badge-verified">Wajib</span></div>
                    <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">Diterbitkan oleh kepolisian lalu lintas di wilayah kejadian musibah.</div>
                </div>
            </label>

            <label class="checkbox-label" style="background: var(--color-surface); padding: var(--space-3); border: 1px solid var(--color-border-default); border-radius: var(--radius-control);">
                <input type="checkbox" class="checkbox-input">
                <div>
                    <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">Kuitansi Asli Biaya Perawatan & Obat <span class="badge badge-verified">Wajib</span></div>
                    <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">Dari rumah sakit atau klinik yang menangani perawatan korban (contoh).</div>
                </div>
            </label>

            <label class="checkbox-label" style="background: var(--color-surface); padding: var(--space-3); border: 1px solid var(--color-border-default); border-radius: var(--radius-control);">
                <input type="checkbox" class="checkbox-input">
                <div>
                    <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">Fotokopi KTP / Identitas Korban <span class="badge badge-verified">Wajib</span></div>
                    <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">Kartu tanda penduduk atau identitas resmi yang masih berlaku.</div>
                </div>
            </label>

            <label class="checkbox-label" style="background: var(--color-surface); padding: var(--space-3); border: 1px solid var(--color-border-default); border-radius: var(--radius-control);">
                <input type="checkbox" class="checkbox-input">
                <div>
                    <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">Surat Kuasa Bermaterai <span class="badge badge-progress">Bersyarat</span></div>
                    <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">Hanya diperlukan jika pengajuan berkas diwakilkan oleh keluarga.</div>
                </div>
            </label>

            <label class="checkbox-label" style="background: var(--color-surface); padding: var(--space-3); border: 1px solid var(--color-border-default); border-radius: var(--radius-control);">
                <input type="checkbox" class="checkbox-input">
                <div>
                    <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">Surat Rujukan Rumah Sakit <span class="badge badge-progress">Bersyarat</span></div>
                    <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">Hanya jika korban dipindahkan antar fasilitas kesehatan.</div>
                </div>
            </label>
        </div>
    </div>

    <!-- Kolom Kanan: Batas Waktu & Batas Nominal Informatif -->
    <div>
        <h2 class="section-title" style="margin-top: 0;">Ketentuan Batas Waktu & Nominal</h2>
        
        <div style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4); margin-bottom: var(--space-4);">
            <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base); color: var(--color-brand-primary); margin-bottom: var(--space-1);">Batas Waktu Pengajuan:</div>
            <p style="font-size: var(--font-size-base); color: var(--color-ink); margin-bottom: var(--space-2);">
                Umumnya ada batas waktu pengajuan (contoh: 6 bulan sejak musibah, sedang diverifikasi terhadap sumber resmi).
            </p>
            <span class="badge badge-unverified">Sedang Diverifikasi Sumber Resmi</span>
        </div>

        <div style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4); margin-bottom: var(--space-4);">
            <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base); color: var(--color-brand-primary); margin-bottom: var(--space-2);">Batas Nominal Maksimal (Informatif):</div>
            <ul style="padding-left: var(--space-4); font-size: var(--font-size-base); color: var(--color-ink); display: flex; flex-direction: column; gap: var(--space-2);">
                <li>Biaya Perawatan Medis: <strong>Maksimal Rp20.000.000 (contoh)</strong></li>
                <li>Biaya P3K di Lokasi / IGD: <strong>Maksimal Rp1.000.000 (contoh)</strong></li>
                <li>Biaya Transportasi Ambulans: <strong>Maksimal Rp500.000 (contoh)</strong></li>
            </ul>
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-top: var(--space-2);">
                Dasar Rujukan: PMK No. 16/PMK.010/2017 (contoh). Realisasi pembayaran sesuai verifikasi kuitansi riil.
            </div>
        </div>

        <!-- Saran Kantor Pelayanan -->
        <div style="border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4); background-color: var(--color-canvas);">
            <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base); margin-bottom: var(--space-1);">Saran Kantor Cabang Terdekat:</div>
            <div style="font-size: var(--font-size-base); color: var(--color-ink);">Kantor Wilayah Sumatera Selatan — (0711) 354040 (contoh)</div>
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: var(--space-3);">Jl. Contoh No. 1, Palembang (contoh)</div>
            <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                <a href="08-konsultasi-form.html" class="btn btn-primary" style="font-size: var(--font-size-sm); min-height: 38px;">Konsultasi dengan Skenario Ini</a>
                <a href="02-direktori-kantor.html" class="btn btn-secondary" style="font-size: var(--font-size-sm); min-height: 38px;">Cari Kantor Lain</a>
            </div>
        </div>
    </div>
</div>

<!-- Varian "Saya Tidak Tahu" (Komparasi 2 Rezim Hukum) -->
<section style="background: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-6); margin-top: var(--space-8);">
    <h2 class="section-title" style="margin-top: 0;">Varian: Penjelasan Komparasi Dua Rezim Perlindungan (Bila Memilih "Saya Tidak Tahu")</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: var(--space-4); margin-top: var(--space-3);">
        <div style="padding: var(--space-3); border: 1px solid var(--color-border-subtle); border-radius: var(--radius-control);">
            <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base); color: var(--color-brand-primary);">Rezim 1: Angkutan Umum Resmi</div>
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: var(--space-2);">Dasar: UU No. 33 Tahun 1964</div>
            <p style="font-size: var(--font-size-base); color: var(--color-ink);">Menjamin penumpang yang sah pada angkutan umum yang mengalami musibah perjalanan selama berada di dalam alat angkut resmi.</p>
        </div>
        <div style="padding: var(--space-3); border: 1px solid var(--color-border-subtle); border-radius: var(--radius-control);">
            <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base); color: var(--color-brand-primary);">Rezim 2: Lalu Lintas Jalan</div>
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: var(--space-2);">Dasar: UU No. 34 Tahun 1964</div>
            <p style="font-size: var(--font-size-base); color: var(--color-ink);">Menjamin pihak ketiga atau pejalan kaki yang menjadi korban tertabrak oleh kendaraan bermotor lain di ruang lalu lintas jalan.</p>
        </div>
    </div>
</section>
"""
with open(os.path.join(proto_dir, "06-panduan-langkah3-hasil.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Hasil Panduan Santunan", c_06, "panduan"))

print("02, 03, 04, 05, 06 generated successfully.")
