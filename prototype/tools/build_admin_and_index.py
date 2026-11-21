import os

proto_dir = r"C:\Users\ghali\.gemini\antigravity\scratch\jr-portal-kantor-cabang\prototype"
os.makedirs(proto_dir, exist_ok=True)

import sys
sys.path.append(os.path.join(proto_dir, "tools"))
from build_all_fase3 import wrap_page

def make_admin_header(active_nav=""):
    nav_links = [
        ("Kotak Masuk", "13-admin-kotak-masuk.html", "kotak-masuk"),
        ("Detail Tiket", "14-admin-detail-tiket.html", "detail-tiket"),
        ("Dasbor Statistik", "15-admin-dasbor.html", "dasbor"),
        ("Pengaturan Kantor", "16-admin-kantor.html", "kantor"),
    ]
    links_html = ""
    for label, href, key in nav_links:
        act_class = " active" if active_nav == key else ""
        links_html += f'<a href="{href}" class="nav-link{act_class}">{label}</a>\n'

    return f"""
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <!-- Prototype Banner Staf -->
    <aside class="prototype-banner" role="complementary" aria-label="Penafian status prototipe">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
        <span>Prototipe penelitian — Acuan visual antarmuka staf (Implementasi akhir Filament 5)</span>
    </aside>

    <!-- Header Panel Staf Admin -->
    <header class="site-header" style="border-bottom: 2px solid var(--color-brand-primary);">
        <div class="site-header-inner">
            <a href="13-admin-kotak-masuk.html" class="header-brand">
                <img src="images/jasa-raharja-logo.png" alt="Logo Resmi PT Jasa Raharja (Persero)" class="brand-logo-img" width="44" height="40">
                <div class="header-title-text">
                    <span class="header-title-main">Panel Staf Admin Jasa Raharja</span>
                    <span class="header-title-sub">Kantor Cabang Palembang (contoh)</span>
                </div>
            </a>

            <nav class="nav-desktop" aria-label="Navigasi Panel Admin">
                {links_html}
                <a href="01-beranda.html" class="nav-link" style="color: var(--color-ink-muted);">Portal Publik</a>
                <a href="12-admin-login.html" class="nav-link" style="color: var(--color-danger);">Keluar</a>
            </nav>

            <button class="menu-toggle-btn" aria-label="Buka menu navigasi admin" aria-expanded="false" onclick="toggleMenu()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
        <div id="mobile-nav" class="mobile-nav-panel">
            {links_html}
            <a href="01-beranda.html" class="nav-link">Portal Publik</a>
            <a href="12-admin-login.html" class="nav-link" style="color: var(--color-danger);">Keluar</a>
        </div>
    </header>
    """

def make_admin_footer():
    return """
    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-brand-row">
                <img src="images/jasa-raharja-logo.png" alt="Logo PT Jasa Raharja" class="footer-logo-img" width="48" height="44">
                <div>
                    <div class="footer-brand-title">Panel Staf Pelayanan Konsultasi — PT Jasa Raharja (Persero)</div>
                    <p class="footer-brand-mandate">Spesifikasi visual dan alur interaksi staf kantor cabang untuk implementasi akhir Laravel Filament 5 (contoh).</p>
                </div>
            </div>

            <ul class="footer-nav">
                <li><a href="13-admin-kotak-masuk.html" class="footer-link">Kotak Masuk Tiket</a></li>
                <li><a href="15-admin-dasbor.html" class="footer-link">Dasbor Statistik</a></li>
                <li><a href="16-admin-kantor.html" class="footer-link">Pengaturan Kantor</a></li>
                <li><a href="01-beranda.html" class="footer-link">Kembali ke Portal Publik</a></li>
                <li><a href="index.html" class="footer-link">Daftar Isi Prototipe</a></li>
            </ul>
            <div class="footer-meta">
                <p>Prototipe Antarmuka Penelitian Polsri 2026 (contoh). Bukan kanal resmi pelaporan santunan.</p>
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

def wrap_admin_page(title, content, active_nav=""):
    return f"""<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{title} — Panel Admin Jasa Raharja</title>
    <link rel="stylesheet" href="prototype-base.css">
</head>
<body>
    {make_admin_header(active_nav)}
    <main id="main-content" class="container">
        <!-- Kotak Informasi Acuan Filament -->
        <div class="info-box info-box-warning" role="region" aria-label="Acuan Visual Filament" style="margin-bottom: var(--space-6);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
            <div class="info-box-content">
                <span class="info-box-title">Acuan Visual Antarmuka Staf</span>
                <span class="info-box-desc">Layar panel staf admin ini berfungsi sebagai spesifikasi acuan visual dan perilaku fungsional. Implementasi akhir akan menggunakan kerangka kerja Laravel Filament 5.</span>
            </div>
        </div>

        {content}
    </main>
    {make_admin_footer()}
</body>
</html>
"""

# =============================================================================
# 12-admin-login.html
# =============================================================================
c_12 = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="01-beranda.html" class="breadcrumb-link">Beranda</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Masuk Staf Admin</span>
</nav>

<div class="container-narrow" style="padding-top: var(--space-4);">
    <div class="page-header" style="text-align: left;">
        <h1 class="page-title">Masuk ke Panel Staf Admin</h1>
        <p class="page-subtitle">Akses khusus petugas dan administrator kantor cabang PT Jasa Raharja untuk pengelolaan tiket dan data kantor.</p>
    </div>

    <!-- Peringatan Keamanan & Acuan -->
    <div class="info-box info-box-info" role="region" aria-label="Info Masuk Staf" style="margin-bottom: var(--space-6);">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
        <div class="info-box-content">
            <span class="info-box-title">Autentikasi Dua Faktor (2FA) Wajib Aktif</span>
            <span class="info-box-desc">Seluruh akun staf diwajibkan menggunakan aplikasi autentikator resmi untuk menghasilkan kode TOTP 6-digit saat masuk.</span>
        </div>
    </div>

    <!-- Formulir Masuk -->
    <form action="13-admin-kotak-masuk.html" method="get" class="card" style="display: flex; flex-direction: column; gap: var(--space-5);">
        <div class="form-group">
            <label for="admin-email" class="form-label required">Email Dinas</label>
            <input type="email" id="admin-email" class="input-control" value="petugas.palembang@jasaraharja.co.id" placeholder="nama@jasaraharja.co.id" required>
            <span class="form-hint">Gunakan alamat surel kedinasan resmi terdaftar.</span>
        </div>

        <div class="form-group">
            <label for="admin-password" class="form-label required">Kata Sandi</label>
            <input type="password" id="admin-password" class="input-control" value="SandiAman2026!" placeholder="Masukkan kata sandi..." required>
            <span class="form-hint">Minimal 12 karakter kombinasi huruf besar, kecil, angka, dan simbol (contoh).</span>
        </div>

        <div class="form-group">
            <label for="admin-totp" class="form-label required">Kode Verifikasi 2FA (TOTP 6-Digit)</label>
            <input type="text" id="admin-totp" class="input-control" value="482910" placeholder="123456" maxlength="6" pattern="[0-9]{6}" style="font-family: var(--font-family-tabular); font-size: var(--font-size-lg); letter-spacing: 0.15em; max-width: 200px;" required>
            <span class="form-hint">Buka aplikasi Authenticator dinas Anda untuk melihat 6 angka acak.</span>
        </div>

        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: var(--space-3); margin-top: var(--space-2);">
            <button type="submit" class="btn btn-primary" style="min-width: 180px;">Masuk ke Panel Staf</button>
            <a href="01-beranda.html" class="btn btn-ghost">Batal & Kembali ke Beranda</a>
        </div>
    </form>

    <div style="margin-top: var(--space-6); padding: var(--space-4); border-top: 1px solid var(--color-border-subtle); font-size: var(--font-size-sm); color: var(--color-ink-secondary);">
        <p>Kendala akun atau reset 2FA? Hubungi Tim Dukungan TI Kantor Wilayah Sumatera Selatan via sambungan telepon internal (contoh).</p>
    </div>
</div>
"""

with open(os.path.join(proto_dir, "12-admin-login.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Masuk Staf Admin", c_12, ""))

# =============================================================================
# 13-admin-kotak-masuk.html
# =============================================================================
c_13 = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="13-admin-kotak-masuk.html" class="breadcrumb-link">Panel Admin</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Kotak Masuk Tiket</span>
</nav>

<div class="page-header">
    <h1 class="page-title">Kotak Masuk Tiket Konsultasi</h1>
    <p class="page-subtitle">Daftar pertanyaan konsultasi masyarakat yang masuk ke Kantor Cabang Palembang (contoh). Menampilkan metadata tiket tanpa memuat data pribadi pemohon.</p>
</div>

<!-- Perlindungan Privasi Data Pemohon Callout -->
<div class="info-box info-box-info" role="region" aria-label="Privasi Data Staf" style="margin-bottom: var(--space-6);">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
    <div class="info-box-content">
        <span class="info-box-title">Prinsip Minimalisasi Data Pribadi pada Daftar Tiket</span>
        <span class="info-box-desc">Nama, nomor kontak, dan identitas pribadi pemohon sengaja tidak dimunculkan pada daftar tabel publik staf ini. Rincian pemohon hanya dapat diakses pada halaman detail tiket setelah petugas melakukan konfirmasi penugasan.</span>
    </div>
</div>

<!-- Toolbar Filter Filament -->
<section style="margin-bottom: var(--space-6); background-color: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-4);">
    <div style="display: flex; gap: var(--space-3); flex-wrap: wrap; align-items: flex-end;">
        <div style="flex: 2 1 240px; min-width: 0;">
            <label for="filter-cari" class="form-label">Cari Kode Tiket</label>
            <input type="search" id="filter-cari" class="input-control" placeholder="Ketik kode (misal: KS-20261118-7QF4)...">
        </div>

        <div style="flex: 1 1 180px; min-width: 0;">
            <label for="filter-status" class="form-label">Status Tiket</label>
            <select id="filter-status" class="select-control">
                <option value="">Semua Status</option>
                <option value="baru" selected>Baru Masuk (1)</option>
                <option value="proses">Sedang Diproses (2)</option>
                <option value="selesai">Selesai (39)</option>
            </select>
        </div>

        <div style="flex: 1 1 180px; min-width: 0;">
            <label for="filter-sla" class="form-label">Tenggat SLA Respon</label>
            <select id="filter-sla" class="select-control">
                <option value="">Semua Tenggat</option>
                <option value="mendesak">Mendekati Jatuh Tempo (&lt; 4 Jam)</option>
                <option value="normal">Normal</option>
            </select>
        </div>

        <div style="flex-shrink: 0;">
            <button type="button" class="btn btn-secondary">Terapkan Filter</button>
        </div>
    </div>
</section>

<!-- Tabel Tiket Filament Style -->
<section style="margin-bottom: var(--space-8);">
    <div class="table-responsive">
        <table class="data-table" aria-label="Daftar Tiket Konsultasi Staf">
            <thead>
                <tr>
                    <th scope="col">Kode Tiket</th>
                    <th scope="col">Kantor Cabang</th>
                    <th scope="col">Skenario Santunan</th>
                    <th scope="col">Topik Konsultasi</th>
                    <th scope="col">Tanggal Masuk</th>
                    <th scope="col">Status</th>
                    <th scope="col">SLA Respon</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-family: var(--font-family-tabular); font-weight: var(--font-weight-bold); color: var(--color-brand-primary);">
                        KS-20261118-7QF4
                    </td>
                    <td>Cabang Palembang</td>
                    <td>Luka lalu meninggal dunia</td>
                    <td>Prosedur santunan meninggal dunia di tempat</td>
                    <td>18 Nov 2026, 08:30 WIB (contoh)</td>
                    <td><span class="badge badge-new">Baru Masuk</span></td>
                    <td><span class="badge badge-warning">2 Jam Tersisa (contoh)</span></td>
                    <td>
                        <a href="14-admin-detail-tiket.html" class="btn btn-primary" style="min-height: 38px; padding: var(--space-1) var(--space-3); font-size: var(--font-size-sm);">Buka Tiket</a>
                    </td>
                </tr>
                <tr>
                    <td style="font-family: var(--font-family-tabular); font-weight: var(--font-weight-bold); color: var(--color-brand-primary);">
                        KS-20261117-9XK2
                    </td>
                    <td>Cabang Palembang</td>
                    <td>Luka-luka dirawat</td>
                    <td>Persyaratan kuitansi biaya pengobatan</td>
                    <td>17 Nov 2026, 14:15 WIB (contoh)</td>
                    <td><span class="badge badge-process">Sedang Diproses</span></td>
                    <td><span class="badge badge-verified">18 Jam Tersisa (contoh)</span></td>
                    <td>
                        <a href="14-admin-detail-tiket.html" class="btn btn-secondary" style="min-height: 38px; padding: var(--space-1) var(--space-3); font-size: var(--font-size-sm);">Buka Tiket</a>
                    </td>
                </tr>
                <tr>
                    <td style="font-family: var(--font-family-tabular); font-weight: var(--font-weight-bold); color: var(--color-brand-primary);">
                        KS-20261116-3ML8
                    </td>
                    <td>Perwakilan Baturaja</td>
                    <td>Meninggal di tempat</td>
                    <td>Batas waktu pengajuan santunan</td>
                    <td>16 Nov 2026, 10:00 WIB (contoh)</td>
                    <td><span class="badge badge-verified">Selesai</span></td>
                    <td><span style="font-size: var(--font-size-sm); color: var(--color-ink-muted);">Terpenuhi Tepat Waktu (contoh)</span></td>
                    <td>
                        <a href="14-admin-detail-tiket.html" class="btn btn-ghost" style="min-height: 38px; padding: var(--space-1) var(--space-3); font-size: var(--font-size-sm);">Buka Tiket</a>
                    </td>
                </tr>
                <tr>
                    <td style="font-family: var(--font-family-tabular); font-weight: var(--font-weight-bold); color: var(--color-brand-primary);">
                        KS-20261115-4PQ1
                    </td>
                    <td>Perwakilan Lubuklinggau</td>
                    <td>Luka hingga cacat tetap</td>
                    <td>Kelengkapan surat keterangan medis</td>
                    <td>15 Nov 2026, 11:20 WIB (contoh)</td>
                    <td><span class="badge badge-verified">Selesai</span></td>
                    <td><span style="font-size: var(--font-size-sm); color: var(--color-ink-muted);">Terpenuhi Tepat Waktu (contoh)</span></td>
                    <td>
                        <a href="14-admin-detail-tiket.html" class="btn btn-ghost" style="min-height: 38px; padding: var(--space-1) var(--space-3); font-size: var(--font-size-sm);">Buka Tiket</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: var(--space-4); flex-wrap: wrap; gap: var(--space-3);">
        <span style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">Menampilkan 1–4 dari 42 tiket konsultasi (contoh)</span>
        <nav class="pagination" aria-label="Navigasi Halaman Tiket">
            <button class="pagination-btn" disabled>&larr; Sebelumnya</button>
            <button class="pagination-btn active">1</button>
            <button class="pagination-btn">2</button>
            <button class="pagination-btn">3</button>
            <button class="pagination-btn">Selanjutnya &rarr;</button>
        </nav>
    </div>
</section>
"""

with open(os.path.join(proto_dir, "13-admin-kotak-masuk.html"), "w", encoding="utf-8") as f:
    f.write(wrap_admin_page("Kotak Masuk Tiket", c_13, "kotak-masuk"))

# =============================================================================
# 14-admin-detail-tiket.html
# =============================================================================
c_14 = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="13-admin-kotak-masuk.html" class="breadcrumb-link">Kotak Masuk</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Tiket KS-20261118-7QF4</span>
</nav>

<!-- Header Tiket & Toolbar Aksi Staf -->
<div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-4); margin-bottom: var(--space-6); padding-bottom: var(--space-6); border-bottom: 1px solid var(--color-border-default);">
    <div>
        <div style="display: flex; align-items: center; gap: var(--space-3); flex-wrap: wrap; margin-bottom: var(--space-2);">
            <h1 class="page-title" style="margin: 0; font-family: var(--font-family-tabular);">KS-20261118-7QF4</h1>
            <span class="badge badge-new">Baru Masuk</span>
            <span class="badge badge-warning">SLA: 2 Jam Tersisa (contoh)</span>
        </div>
        <p style="margin: 0; color: var(--color-ink-secondary); font-size: var(--font-size-base);">Diterima pada 18 November 2026 pukul 08:30 WIB (contoh) &bull; Tujuan: Kantor Cabang Palembang</p>
    </div>

    <!-- Toolbar Aksi Staf -->
    <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
        <button type="button" class="btn btn-primary">Ambil Tiket Ini</button>
        <button type="button" class="btn btn-secondary">Balas Pemohon</button>
        <button type="button" class="btn btn-secondary">Tambah Catatan Internal</button>
        <button type="button" class="btn btn-ghost">Eskalasi ke Kanwil</button>
        <button type="button" class="btn btn-ghost" style="color: var(--color-danger);">Tutup Tiket</button>
    </div>
</div>

<!-- Layout 2 Kolom (Utama: Riwayat Pesan & Balasan; Samping: Data Pemohon & Audit) -->
<div style="display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 360px); gap: var(--space-8); align-items: start;">
    
    <!-- Kolom Kiri: Riwayat Percakapan & Catatan Internal Staf -->
    <div style="display: flex; flex-direction: column; gap: var(--space-6); min-width: 0;">
        
        <!-- Pesan Asli Pemohon -->
        <article class="card" style="background-color: var(--color-surface); border-left: 4px solid var(--color-brand-primary);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-3);">
                <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">
                    Pertanyaan Pemohon (Publik)
                </div>
                <time style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">18 Nov 2026, 08:30 WIB (contoh)</time>
            </div>
            <div style="font-size: var(--font-size-base); color: var(--color-ink); line-height: var(--line-height-base); white-space: pre-wrap;">Selamat pagi bapak/ibu petugas Jasa Raharja. Keluarga kami mengalami kecelakaan di Palembang pada tanggal 10 November 2026 (contoh). Berkas kuitansi asli sudah kami kumpulkan dari tempat perawatan. Apakah pengajuan santunan tetap memerlukan surat rujukan dari fasilitas kesehatan tingkat pertama atau cukup berkas resume medis penanganan gawat darurat? Mohon penjelasannya. Terima kasih.</div>
        </article>

        <!-- Acuan Catatan Internal Staf (Bebas Nama RS & Kondisi Medis) -->
        <div class="internal-note-box">
            <div class="internal-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                [CATATAN INTERNAL — HANYA STAF]
            </div>
            <p class="internal-note-text"><strong>Petugas A (18 Nov 2026, 09:15 WIB, contoh):</strong> Berkas pengajuan awal telah diterima di sistem kantor cabang. Sedang dalam proses pengecekan kelengkapan administrasi dan koordinasi dengan unit operasional terkait.</p>
        </div>

        <!-- Balasan Terkirim ke Pemohon -->
        <article class="card" style="background-color: #F8FAFC; border: 1px solid var(--color-border-default);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-3);">
                <div>
                    <span style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">Petugas B — Pelayanan Cabang Palembang</span>
                    <span class="badge badge-verified" style="margin-left: var(--space-2);">Respon Resmi (contoh)</span>
                </div>
                <time style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">18 Nov 2026, 10:00 WIB (contoh)</time>
            </div>
            <div style="font-size: var(--font-size-base); color: var(--color-ink); line-height: var(--line-height-base); white-space: pre-wrap;">Selamat pagi. Terima kasih telah menghubungi Kantor Cabang Jasa Raharja Palembang.

Untuk pengajuan santunan biaya perawatan luka-luka, dokumen yang diwajibkan meliputi:
1. Laporan Polisi (LP) terkait peristiwa kecelakaan.
2. Kuitansi asli biaya pengobatan dan perawatan yang sah.
3. Resume medis resmi yang ditandatangani oleh dokter yang merawat.

Surat rujukan dari fasilitas kesehatan tingkat pertama tidak diwajibkan bila penanganan awal dilakukan pada fasilitas darurat. Silakan membawa berkas fisik asli ke kantor cabang kami di Jl. Kolonel H. Barlian No. 12 Palembang pada jam kerja layanan.</div>
        </article>

        <!-- Formulir Tambah Balasan / Catatan Internal -->
        <div class="card" style="border-top: 2px solid var(--color-brand-primary);">
            <h2 class="section-title" style="font-size: var(--font-size-lg); margin-bottom: var(--space-3);">Tulis Balasan / Tambah Catatan</h2>
            
            <div style="display: flex; gap: var(--space-2); margin-bottom: var(--space-4); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: var(--space-2);">
                <button type="button" class="btn btn-primary" style="min-height: 36px; font-size: var(--font-size-sm);">Balasan Publik ke Pemohon</button>
                <button type="button" class="btn btn-secondary" style="min-height: 36px; font-size: var(--font-size-sm);">Catatan Internal Staf</button>
            </div>

            <div class="form-group">
                <label for="admin-reply-text" class="form-label required">Isi Balasan Resmi</label>
                <textarea id="admin-reply-text" class="textarea-control" rows="5" placeholder="Ketik balasan resmi kepada pemohon di sini..."></textarea>
                <span class="form-hint">Balasan ini akan dapat dibaca langsung oleh pemohon pada layar pelacakan tiket publik.</span>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: var(--space-3); margin-top: var(--space-4);">
                <button type="button" class="btn btn-primary">Kirim Balasan Resmi (contoh)</button>
            </div>
        </div>

    </div>

    <!-- Kolom Kanan: Panel Data Pemohon & Audit Staf -->
    <aside style="display: flex; flex-direction: column; gap: var(--space-6); min-width: 0;">
        
        <!-- Kartu Identitas Pemohon (Terenkripsi/Tersensor) -->
        <div class="card" style="background-color: var(--color-surface);">
            <h2 class="section-title" style="font-size: var(--font-size-base); margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-border-subtle);">Data Pemohon (Tersensor)</h2>
            <dl style="display: flex; flex-direction: column; gap: var(--space-3); font-size: var(--font-size-base); margin: 0;">
                <div>
                    <dt style="color: var(--color-ink-secondary); font-size: var(--font-size-sm);">Nama Lengkap:</dt>
                    <dd style="font-weight: var(--font-weight-bold); margin: 0;">Bpk. Ahmad (contoh)</dd>
                </div>
                <div>
                    <dt style="color: var(--color-ink-secondary); font-size: var(--font-size-sm);">Nomor Kontak Ponsel:</dt>
                    <dd style="font-family: var(--font-family-tabular); margin: 0;">0812-XXXX-7890 (contoh)</dd>
                </div>
                <div>
                    <dt style="color: var(--color-ink-secondary); font-size: var(--font-size-sm);">Identitas NIK KTP:</dt>
                    <dd style="font-family: var(--font-family-tabular); margin: 0;">1671XXXXXXXX0001 (contoh)</dd>
                </div>
                <div>
                    <dt style="color: var(--color-ink-secondary); font-size: var(--font-size-sm);">Lokasi Peristiwa:</dt>
                    <dd style="margin: 0;">Kota Palembang, Sumatera Selatan (contoh)</dd>
                </div>
                <div>
                    <dt style="color: var(--color-ink-secondary); font-size: var(--font-size-sm);">Kategori Skenario:</dt>
                    <dd style="margin: 0;">Luka lalu meninggal dunia</dd>
                </div>
            </dl>
        </div>

        <!-- Kartu Kepatuhan SLA Tiket -->
        <div class="card" style="background-color: var(--color-surface);">
            <h2 class="section-title" style="font-size: var(--font-size-base); margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-border-subtle);">Status SLA & Audit Layanan</h2>
            <dl style="display: flex; flex-direction: column; gap: var(--space-3); font-size: var(--font-size-base); margin: 0;">
                <div>
                    <dt style="color: var(--color-ink-secondary); font-size: var(--font-size-sm);">Batas Maksimal Tanggapan:</dt>
                    <dd style="font-weight: var(--font-weight-bold); margin: 0;">24 Jam Kerja (contoh)</dd>
                </div>
                <div>
                    <dt style="color: var(--color-ink-secondary); font-size: var(--font-size-sm);">Waktu Tanggap Pertama:</dt>
                    <dd style="color: var(--color-success); font-weight: var(--font-weight-bold); margin: 0;">1 Jam 30 Menit (Terpenuhi)</dd>
                </div>
                <div>
                    <dt style="color: var(--color-ink-secondary); font-size: var(--font-size-sm);">Petugas Penanggung Jawab:</dt>
                    <dd style="margin: 0;">Petugas B (NIP: 1987XXXX (contoh))</dd>
                </div>
            </dl>
        </div>

    </aside>

</div>
"""

with open(os.path.join(proto_dir, "14-admin-detail-tiket.html"), "w", encoding="utf-8") as f:
    f.write(wrap_admin_page("Detail Tiket KS-20261118-7QF4", c_14, "detail-tiket"))

# =============================================================================
# 15-admin-dasbor.html
# =============================================================================
c_15 = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="13-admin-kotak-masuk.html" class="breadcrumb-link">Panel Admin</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Dasbor Statistik</span>
</nav>

<div class="page-header">
    <h1 class="page-title">Dasbor Statistik & Kinerja Layanan (contoh)</h1>
    <p class="page-subtitle">Ringkasan metrik kepatuhan SLA konsultasi, volume tiket per kantor cabang, dan distribusi topik santunan bulan berjalan.</p>
</div>

<!-- 4 Metrik Utama -->
<section style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-8);">
    <div class="card" style="border-top: 4px solid var(--color-brand-primary);">
        <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: var(--space-1);">Total Tiket Masuk</div>
        <div style="font-size: var(--font-size-2xl); font-weight: var(--font-weight-bold); font-family: var(--font-family-tabular);">142 Tiket</div>
        <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-top: var(--space-2);">Bulan November 2026 (contoh)</div>
    </div>

    <div class="card" style="border-top: 4px solid var(--color-success);">
        <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: var(--space-1);">Kepatuhan SLA Respon</div>
        <div style="font-size: var(--font-size-2xl); font-weight: var(--font-weight-bold); font-family: var(--font-family-tabular); color: var(--color-success);">98,4%</div>
        <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-top: var(--space-2);">&ge; 95% Standar Layanan (contoh)</div>
    </div>

    <div class="card" style="border-top: 4px solid #3B82F6;">
        <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: var(--space-1);">Rata-rata Waktu Tanggap</div>
        <div style="font-size: var(--font-size-2xl); font-weight: var(--font-weight-bold); font-family: var(--font-family-tabular);">42 Menit</div>
        <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-top: var(--space-2);">Target: &lt; 2 Jam (contoh)</div>
    </div>

    <div class="card" style="border-top: 4px solid var(--color-warning);">
        <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: var(--space-1);">Tiket Menunggu Respon</div>
        <div style="font-size: var(--font-size-2xl); font-weight: var(--font-weight-bold); font-family: var(--font-family-tabular); color: var(--color-warning);">3 Tiket</div>
        <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-top: var(--space-2);">Perlu tindakan segera (contoh)</div>
    </div>
</section>

<!-- Tabel Kinerja SLA Per Kantor Cabang -->
<section style="margin-bottom: var(--space-8);">
    <h2 class="section-title">Kinerja SLA Per Kantor Cabang & Perwakilan</h2>
    <div class="table-responsive">
        <table class="data-table" aria-label="Tabel Kinerja SLA Per Kantor Cabang">
            <thead>
                <tr>
                    <th scope="col">Nama Kantor Cabang</th>
                    <th scope="col">Tipe Kantor</th>
                    <th scope="col">Tiket Ditangani</th>
                    <th scope="col">Rata-rata Tanggapan</th>
                    <th scope="col">Kepatuhan SLA</th>
                    <th scope="col">Status Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight: var(--font-weight-bold);">Kantor Cabang Palembang</td>
                    <td>Cabang Utama</td>
                    <td style="font-family: var(--font-family-tabular);">84 Tiket (contoh)</td>
                    <td style="font-family: var(--font-family-tabular);">38 Menit (contoh)</td>
                    <td><span class="badge badge-verified">99,1% (contoh)</span></td>
                    <td><span class="badge badge-verified">Terverifikasi</span></td>
                </tr>
                <tr>
                    <td style="font-weight: var(--font-weight-bold);">Kantor Perwakilan Baturaja</td>
                    <td>Perwakilan</td>
                    <td style="font-family: var(--font-family-tabular);">36 Tiket (contoh)</td>
                    <td style="font-family: var(--font-family-tabular);">45 Menit (contoh)</td>
                    <td><span class="badge badge-verified">97,5% (contoh)</span></td>
                    <td><span class="badge badge-verified">Terverifikasi</span></td>
                </tr>
                <tr>
                    <td style="font-weight: var(--font-weight-bold);">Kantor Perwakilan Lubuklinggau</td>
                    <td>Perwakilan</td>
                    <td style="font-family: var(--font-family-tabular);">22 Tiket (contoh)</td>
                    <td style="font-family: var(--font-family-tabular);">50 Menit (contoh)</td>
                    <td><span class="badge badge-verified">98,0% (contoh)</span></td>
                    <td><span class="badge badge-verified">Terverifikasi</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<!-- Distribusi Topik Konsultasi (Daftar Bertipografi Kuat) -->
<section style="margin-bottom: var(--space-8);">
    <h2 class="section-title">Distribusi Kategori Konsultasi Santunan (contoh)</h2>
    <div style="border-top: 1px solid var(--color-border-subtle);">
        <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-3) 0; border-bottom: 1px solid var(--color-border-subtle);">
            <div>
                <span style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">A. Luka-luka dirawat</span>
                <span style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-left: var(--space-2);">(Kuitansi rumah sakit & resume medis)</span>
            </div>
            <div style="font-family: var(--font-family-tabular); font-weight: var(--font-weight-bold);">54% (77 Tiket) (contoh)</div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-3) 0; border-bottom: 1px solid var(--color-border-subtle);">
            <div>
                <span style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">C. Luka lalu meninggal dunia</span>
                <span style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-left: var(--space-2);">(Kombinasi biaya perawatan & santunan ahli waris)</span>
            </div>
            <div style="font-family: var(--font-family-tabular); font-weight: var(--font-weight-bold);">24% (34 Tiket) (contoh)</div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-3) 0; border-bottom: 1px solid var(--color-border-subtle);">
            <div>
                <span style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">D. Meninggal di tempat kejadian</span>
                <span style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-left: var(--space-2);">(Santunan ahli waris sah)</span>
            </div>
            <div style="font-family: var(--font-family-tabular); font-weight: var(--font-weight-bold);">15% (21 Tiket) (contoh)</div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; padding: var(--space-3) 0; border-bottom: 1px solid var(--color-border-subtle);">
            <div>
                <span style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">B. Luka hingga cacat tetap</span>
                <span style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-left: var(--space-2);">(Surat keterangan dokter & penetapan tabel cacat)</span>
            </div>
            <div style="font-family: var(--font-family-tabular); font-weight: var(--font-weight-bold);">7% (10 Tiket) (contoh)</div>
        </div>
    </div>
</section>

<!-- Tombol Aksi Ekspor -->
<div style="display: flex; justify-content: flex-end; gap: var(--space-3);">
    <button type="button" class="btn btn-secondary">Unduh Rekap Laporan Bulanan (CSV) (contoh)</button>
</div>
"""

with open(os.path.join(proto_dir, "15-admin-dasbor.html"), "w", encoding="utf-8") as f:
    f.write(wrap_admin_page("Dasbor Statistik", c_15, "dasbor"))

# =============================================================================
# 16-admin-kantor.html
# =============================================================================
c_16 = """
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="13-admin-kotak-masuk.html" class="breadcrumb-link">Panel Admin</a>
    <span aria-hidden="true">/</span>
    <span class="breadcrumb-current" aria-current="page">Pengaturan Kantor Cabang</span>
</nav>

<div class="page-header">
    <h1 class="page-title">Formulir Kelola Kantor Cabang & Jam Layanan</h1>
    <p class="page-subtitle">Kelola informasi publik kantor cabang, status verifikasi keabsahan data, serta jadwal jam layanan operasional harian.</p>
</div>

<!-- Informasi Status Verifikasi Saat Ini -->
<section style="background-color: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); padding: var(--space-5); margin-bottom: var(--space-8);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-4);">
        <div>
            <div style="display: flex; align-items: center; gap: var(--space-2); margin-bottom: var(--space-2);">
                <span class="badge badge-verified">Terverifikasi</span>
                <span style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">Status Keabsahan Kantor Terkini</span>
            </div>
            <p style="margin: 0; color: var(--color-ink-secondary); font-size: var(--font-size-base);">Terakhir diverifikasi oleh Tim Pengawas Wilayah pada 10 November 2026 (contoh).</p>
        </div>
        
        <!-- Tombol Aksi Menonjol: Tandai Terverifikasi -->
        <button type="button" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: var(--space-2);">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            Tandai Terverifikasi
        </button>
    </div>
</section>

<!-- Formulir Detail Kantor -->
<form action="03-detail-kantor.html" method="get">
    <section class="card" style="margin-bottom: var(--space-8);">
        <h2 class="section-title" style="margin-bottom: var(--space-4); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: var(--space-2);">Informasi Pokok Kantor</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-4);">
            <div class="form-group">
                <label for="nama-kantor" class="form-label required">Nama Kantor Cabang</label>
                <input type="text" id="nama-kantor" class="input-control" value="Kantor Cabang Palembang (contoh)" required>
            </div>

            <div class="form-group">
                <label for="tipe-kantor" class="form-label required">Kategori Kantor</label>
                <select id="tipe-kantor" class="select-control" required>
                    <option value="Cabang Utama" selected>Kantor Cabang Utama</option>
                    <option value="Cabang">Kantor Cabang</option>
                    <option value="Perwakilan">Kantor Perwakilan</option>
                </select>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: var(--space-4);">
            <label for="alamat-kantor" class="form-label required">Alamat Lengkap Kantor</label>
            <textarea id="alamat-kantor" class="textarea-control" rows="2" required>Jl. Kolonel H. Barlian No. 12, KM 5.5, Palembang, Sumatera Selatan 30151 (contoh)</textarea>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: var(--space-4);">
            <div class="form-group">
                <label for="telepon-kantor" class="form-label required">Nomor Telepon Operasional</label>
                <input type="tel" id="telepon-kantor" class="input-control" value="(0711) 412345 (contoh)" required>
            </div>

            <div class="form-group">
                <label for="koordinat-kantor" class="form-label">Koordinat Lokasi Peta (Latitude, Longitude)</label>
                <input type="text" id="koordinat-kantor" class="input-control" value="-2.954123, 104.756284 (contoh)">
            </div>
        </div>
    </section>

    <!-- Tabel Jam Layanan Per Hari dengan Buka / Tutup / Belum dikonfirmasi -->
    <section class="card" style="margin-bottom: var(--space-8);">
        <h2 class="section-title" style="margin-bottom: var(--space-2);">Jadwal Jam Layanan Harian</h2>
        <p style="color: var(--color-ink-secondary); font-size: var(--font-size-base); margin-bottom: var(--space-4);">Tentukan ketersediaan petugas layanan tatap muka per hari operasional dengan status visual yang jelas.</p>

        <div class="table-responsive">
            <table class="data-table" aria-label="Tabel Jadwal Jam Layanan Mingguan">
                <thead>
                    <tr>
                        <th scope="col">Hari Layanan</th>
                        <th scope="col">Status Ketersediaan</th>
                        <th scope="col">Jam Buka</th>
                        <th scope="col">Jam Tutup</th>
                        <th scope="col">Keterangan Khusus</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="font-weight: var(--font-weight-bold);">Senin</td>
                        <td><span class="status-pill status-open">Buka</span></td>
                        <td><input type="time" class="input-control" value="08:00" style="padding: 4px 8px; max-width: 130px;"></td>
                        <td><input type="time" class="input-control" value="15:30" style="padding: 4px 8px; max-width: 130px;"></td>
                        <td>Pelayanan berkas & santunan</td>
                    </tr>
                    <tr>
                        <td style="font-weight: var(--font-weight-bold);">Selasa</td>
                        <td><span class="status-pill status-open">Buka</span></td>
                        <td><input type="time" class="input-control" value="08:00" style="padding: 4px 8px; max-width: 130px;"></td>
                        <td><input type="time" class="input-control" value="15:30" style="padding: 4px 8px; max-width: 130px;"></td>
                        <td>Pelayanan berkas & santunan</td>
                    </tr>
                    <tr>
                        <td style="font-weight: var(--font-weight-bold);">Rabu</td>
                        <td><span class="status-pill status-open">Buka</span></td>
                        <td><input type="time" class="input-control" value="08:00" style="padding: 4px 8px; max-width: 130px;"></td>
                        <td><input type="time" class="input-control" value="15:30" style="padding: 4px 8px; max-width: 130px;"></td>
                        <td>Pelayanan berkas & santunan</td>
                    </tr>
                    <tr>
                        <td style="font-weight: var(--font-weight-bold);">Kamis</td>
                        <td><span class="status-pill status-open">Buka</span></td>
                        <td><input type="time" class="input-control" value="08:00" style="padding: 4px 8px; max-width: 130px;"></td>
                        <td><input type="time" class="input-control" value="15:30" style="padding: 4px 8px; max-width: 130px;"></td>
                        <td>Pelayanan berkas & santunan</td>
                    </tr>
                    <tr>
                        <td style="font-weight: var(--font-weight-bold);">Jumat</td>
                        <td><span class="status-pill status-open">Buka</span></td>
                        <td><input type="time" class="input-control" value="08:00" style="padding: 4px 8px; max-width: 130px;"></td>
                        <td><input type="time" class="input-control" value="15:00" style="padding: 4px 8px; max-width: 130px;"></td>
                        <td>Istirahat ibadah 11:30 - 13:00</td>
                    </tr>
                    <tr>
                        <td style="font-weight: var(--font-weight-bold);">Sabtu</td>
                        <td><span class="status-pill status-closed">Tutup</span></td>
                        <td><span style="color: var(--color-ink-muted);">-</span></td>
                        <td><span style="color: var(--color-ink-muted);">-</span></td>
                        <td>Libur akhir pekan reguler</td>
                    </tr>
                    <tr>
                        <td style="font-weight: var(--font-weight-bold);">Minggu / Hari Libur</td>
                        <td><span class="status-pill status-unconfirmed">Belum dikonfirmasi</span></td>
                        <td><span style="color: var(--color-ink-muted);">-</span></td>
                        <td><span style="color: var(--color-ink-muted);">-</span></td>
                        <td>Menyesuaikan keputusan libur nasional pemerintah</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tombol Aksi Simpan -->
    <div style="display: flex; gap: var(--space-3); flex-wrap: wrap;">
        <button type="submit" class="btn btn-primary">Simpan Perubahan Kantor</button>
        <a href="03-detail-kantor.html" class="btn btn-secondary">Lihat Pratinjau Layar Publik</a>
        <a href="13-admin-kotak-masuk.html" class="btn btn-ghost">Batal & Kembali</a>
    </div>
</form>
"""

with open(os.path.join(proto_dir, "16-admin-kantor.html"), "w", encoding="utf-8") as f:
    f.write(wrap_admin_page("Pengaturan Kantor Cabang", c_16, "kantor"))

# =============================================================================
# index.html (Master Daftar Isi Seluruh Layar Fase 3)
# =============================================================================
c_index = """<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Isi Prototipe Antarmuka (Fase 3) — Jasa Raharja</title>
    <link rel="stylesheet" href="prototype-base.css">
    <style>
        .toc-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: var(--space-6);
            margin-top: var(--space-6);
        }
        .toc-group {
            background-color: var(--color-surface);
            border: 1px solid var(--color-border-default);
            border-radius: var(--radius-control);
            padding: var(--space-5);
            display: flex;
            flex-direction: column;
            gap: var(--space-4);
        }
        .toc-group-title {
            font-size: var(--font-size-lg);
            font-weight: var(--font-weight-bold);
            color: var(--color-ink);
            padding-bottom: var(--space-2);
            border-bottom: 2px solid var(--color-brand-primary);
            margin: 0;
        }
        .toc-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: var(--space-3);
        }
        .toc-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: var(--space-2) 0;
            border-bottom: 1px solid var(--color-border-subtle);
        }
        .toc-item:last-child {
            border-bottom: none;
        }
        .toc-link {
            font-size: var(--font-size-base);
            font-weight: var(--font-weight-bold);
            color: var(--color-brand-primary);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: var(--space-2);
        }
        .toc-link:hover {
            text-decoration: underline;
        }
        .toc-desc {
            font-size: var(--font-size-sm);
            color: var(--color-ink-secondary);
        }
        .toc-badge {
            font-size: var(--font-size-sm);
            font-family: var(--font-family-tabular);
            padding: 1px 6px;
            border-radius: 4px;
            background-color: var(--color-canvas);
            border: 1px solid var(--color-border-default);
            color: var(--color-ink-muted);
        }
    </style>
</head>
<body>
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <aside class="prototype-banner" role="complementary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
        <span>Prototipe penelitian — Daftar Indeks Seluruh Layar Prototipe Fase 3</span>
    </aside>

    <header class="site-header">
        <div class="site-header-inner" style="flex-wrap: wrap; gap: var(--space-3);">
            <div class="header-brand" style="flex: 1 1 240px; min-width: 0;">
                <img src="images/jasa-raharja-logo.png" alt="Logo Resmi PT Jasa Raharja (Persero)" class="brand-logo-img" width="44" height="40">
                <div class="header-title-text">
                    <span class="header-title-main">Peta Indeks Antarmuka Rendah-Fidelitas (Fase 3)</span>
                    <span class="header-title-sub">Prototipe Penelitian Akademik Polsri 2026</span>
                </div>
            </div>
            <a href="01-beranda.html" class="btn btn-primary" style="flex-shrink: 0;">Buka Beranda Publik &rarr;</a>
        </div>
    </header>

    <main id="main-content" class="container" style="padding-top: var(--space-8); padding-bottom: var(--space-12);">
        <div class="page-header">
            <h1 class="page-title">Seluruh Layar Sistem Saling Terhubung (Tanpa Layar Buntu)</h1>
            <p class="page-subtitle">Peta lengkap 22 berkas antarmuka pengguna berbasis HTML/CSS statis, token desain CSS variabel, font lokal Public Sans, dan navigasi antarlayar penuh.</p>
        </div>

        <div class="toc-grid">
            
            <!-- Kelompok 1: Portal Publik & Informasi -->
            <div class="toc-group">
                <h2 class="toc-group-title">1. Portal Publik & Informasi</h2>
                <ul class="toc-list">
                    <li class="toc-item">
                        <a href="01-beranda.html" class="toc-link">
                            <span class="toc-badge">01</span> Beranda Utama
                        </a>
                        <span class="toc-desc">1 Aksi utama cari kantor, 2 baris polos layanan, callout penafian, berita terbaru.</span>
                    </li>
                    <li class="toc-item">
                        <a href="02-direktori-kantor.html" class="toc-link">
                            <span class="toc-badge">02</span> Direktori Kantor Cabang
                        </a>
                        <span class="toc-desc">Pencarian provinsi/kota, filter tipe kantor, daftar kartu kantor cabang.</span>
                    </li>
                    <li class="toc-item">
                        <a href="03-detail-kantor.html" class="toc-link">
                            <span class="toc-badge">03</span> Detail Kantor Cabang
                        </a>
                        <span class="toc-desc">Alamat, kontak telepon, jadwal jam operasional harian, tombol konsultasi langsung.</span>
                    </li>
                    <li class="toc-item">
                        <a href="07a-dasar-hukum.html" class="toc-link">
                            <span class="toc-badge">07a</span> Dasar Hukum & Regulasi
                        </a>
                        <span class="toc-desc">UU No. 33/1964, UU No. 34/1964, dan PMK batas santunan (contoh).</span>
                    </li>
                    <li class="toc-item">
                        <a href="07b-faq.html" class="toc-link">
                            <span class="toc-badge">07b</span> Tanya Jawab (FAQ)
                        </a>
                        <span class="toc-desc">Accordion pertanyaan umum dengan panah berputar dinamis (bebas kata gugur).</span>
                    </li>
                    <li class="toc-item">
                        <a href="07c-berita.html" class="toc-link">
                            <span class="toc-badge">07c</span> Indeks Berita & Himbauan
                        </a>
                        <span class="toc-desc">Daftar artikel keselamatan lalu lintas dan sosialisasi angkutan umum.</span>
                    </li>
                    <li class="toc-item">
                        <a href="07d-detail-berita.html" class="toc-link">
                            <span class="toc-badge">07d</span> Detail Artikel Berita
                        </a>
                        <span class="toc-desc">Tata letak baca berita editorial, metadata penulis, dan tanggal rilis.</span>
                    </li>
                    <li class="toc-item">
                        <a href="07e-kanal-resmi.html" class="toc-link">
                            <span class="toc-badge">07e</span> Kanal Resmi Jasa Raharja
                        </a>
                        <span class="toc-desc">Nomor telepon Contact Center 1500020, tautan aplikasi JRku, dan alamat resmi.</span>
                    </li>
                    <li class="toc-item">
                        <a href="07f-privasi.html" class="toc-link">
                            <span class="toc-badge">07f</span> Kebijakan Privasi
                        </a>
                        <span class="toc-desc">Komitmen perlindungan data, enkripsi nomor kontak, dan dasar hukum UU PDP.</span>
                    </li>
                    <li class="toc-item">
                        <a href="07g-penafian.html" class="toc-link">
                            <span class="toc-badge">07g</span> Penafian Riset Penelitian
                        </a>
                        <span class="toc-desc">Pernyataan tegas prototipe akademik independen Politeknik Negeri Sriwijaya.</span>
                    </li>
                </ul>
            </div>

            <!-- Kelompok 2: Panduan Santunan 3-Langkah -->
            <div class="toc-group">
                <h2 class="toc-group-title">2. Panduan Dokumen Santunan</h2>
                <ul class="toc-list">
                    <li class="toc-item">
                        <a href="04-panduan-langkah1.html" class="toc-link">
                            <span class="toc-badge">04</span> Langkah 1: Kondisi Korban
                        </a>
                        <span class="toc-desc">4 Pilihan baku SRS 2.4: Luka dirawat, Cacat tetap, Luka lalu meninggal, Meninggal di TKP.</span>
                    </li>
                    <li class="toc-item">
                        <a href="05-panduan-langkah2.html" class="toc-link">
                            <span class="toc-badge">05</span> Langkah 2: Jenis Angkutan
                        </a>
                        <span class="toc-desc">Hanya 3 pilihan: Angkutan umum, Lalu lintas jalan, Saya tidak tahu.</span>
                    </li>
                    <li class="toc-item">
                        <a href="06-panduan-langkah3-hasil.html" class="toc-link">
                            <span class="toc-badge">06</span> Langkah 3: Hasil & Berkas
                        </a>
                        <span class="toc-desc">Penafian di posisi teratas, daftar berkas wajib, angka contoh, perbandingan UU 33 vs 34.</span>
                    </li>
                </ul>
            </div>

            <!-- Kelompok 3: Konsultasi & Pelacakan Tiket -->
            <div class="toc-group">
                <h2 class="toc-group-title">3. Layanan Konsultasi & Lacak</h2>
                <ul class="toc-list">
                    <li class="toc-item">
                        <a href="08-konsultasi-form.html" class="toc-link">
                            <span class="toc-badge">08</span> Formulir Konsultasi
                        </a>
                        <span class="toc-desc">Pemilihan kantor cabang, penghitung karakter contoh, textarea bebas RS spesifik.</span>
                    </li>
                    <li class="toc-item">
                        <a href="09-konsultasi-konfirmasi.html" class="toc-link">
                            <span class="toc-badge">09</span> Konfirmasi Tiket & PIN
                        </a>
                        <span class="toc-desc">Pemberian kode tiket dan PIN rahasia 6-angka tabular, tombol salin responsif.</span>
                    </li>
                    <li class="toc-item">
                        <a href="10-konsultasi-lacak.html" class="toc-link">
                            <span class="toc-badge">10</span> Lacak Status Tiket
                        </a>
                        <span class="toc-desc">Input kode tiket & 6 kotak PIN, varian pesan galat, dan peringatan akun terkunci.</span>
                    </li>
                    <li class="toc-item">
                        <a href="11-konsultasi-percakapan.html" class="toc-link">
                            <span class="toc-badge">11</span> Percakapan & Jawaban
                        </a>
                        <span class="toc-desc">Linimasa tanya jawab publik, form balasan tambahan, dan widget rating kepuasan.</span>
                    </li>
                </ul>
            </div>

            <!-- Kelompok 4: Panel Staf Admin Filament -->
            <div class="toc-group">
                <h2 class="toc-group-title">4. Panel Staf Admin (Acuan Filament 5)</h2>
                <ul class="toc-list">
                    <li class="toc-item">
                        <a href="12-admin-login.html" class="toc-link">
                            <span class="toc-badge">12</span> Masuk Staf (Login 2FA)
                        </a>
                        <span class="toc-desc">Autentikasi email dinas, kata sandi, dan input 6-digit TOTP autentikator.</span>
                    </li>
                    <li class="toc-item">
                        <a href="13-admin-kotak-masuk.html" class="toc-link">
                            <span class="toc-badge">13</span> Kotak Masuk Tiket
                        </a>
                        <span class="toc-desc">Tabel Filament tanpa data pribadi pemohon, status SLA respon, filter dan pencarian.</span>
                    </li>
                    <li class="toc-item">
                        <a href="14-admin-detail-tiket.html" class="toc-link">
                            <span class="toc-badge">14</span> Detail & Aksi Tiket
                        </a>
                        <span class="toc-desc">Toolbar aksi petugas, catatan internal berbingkai kuning putus-putus, data pemohon tersensor.</span>
                    </li>
                    <li class="toc-item">
                        <a href="15-admin-dasbor.html" class="toc-link">
                            <span class="toc-badge">15</span> Dasbor Statistik Layanan
                        </a>
                        <span class="toc-desc">Metrik kepatuhan SLA 98,4% (contoh), kinerja kantor cabang, distribusi skenario santunan.</span>
                    </li>
                    <li class="toc-item">
                        <a href="16-admin-kantor.html" class="toc-link">
                            <span class="toc-badge">16</span> Kelola Kantor Cabang
                        </a>
                        <span class="toc-desc">Form data kantor, tombol "Tandai Terverifikasi", tabel jam layanan 7 hari: Buka / Tutup / Belum dikonfirmasi.</span>
                    </li>
                </ul>
            </div>

            <!-- Kelompok 5: Fondasi & Spesimen Sistem Desain -->
            <div class="toc-group">
                <h2 class="toc-group-title">5. Fondasi Sistem Desain</h2>
                <ul class="toc-list">
                    <li class="toc-item">
                        <a href="komponen.html" class="toc-link">
                            <span class="toc-badge">SP</span> Katalog Komponen Lengkap
                        </a>
                        <span class="toc-desc">Spesimen seluruh varian tombol, formulir, badge status, stepper, info box, dan PIN.</span>
                    </li>
                    <li class="toc-item">
                        <a href="tokens.css" class="toc-link" target="_blank">
                            <span class="toc-badge">CSS</span> Token Desain CSS
                        </a>
                        <span class="toc-desc">Palet warna WCAG AA, tipografi Public Sans, jarak modular, radius sudut, shadow halus.</span>
                    </li>
                    <li class="toc-item">
                        <a href="../docs/prototype-screenshots/ukuran-teks.md" class="toc-link" target="_blank">
                            <span class="toc-badge">MD</span> Laporan Audit Ukuran Teks
                        </a>
                        <span class="toc-desc">Verifikasi otomatis Playwright/Puppeteer: 0 elemen di bawah 14px, 0px horizontal overflow.</span>
                    </li>
                    <li class="toc-item">
                        <a href="../docs/prototype-screenshots/kontras.md" class="toc-link" target="_blank">
                            <span class="toc-badge">MD</span> Laporan Kontras Warna
                        </a>
                        <span class="toc-desc">Audit matematis WCAG 2.2 AA (semua pasangan token lolos rasio &ge; 4.5:1 / 3:1).</span>
                    </li>
                </ul>
            </div>

        </div>
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-meta">
                <p>Prototipe Penelitian Akademik &bull; Mahasiswa: Ghali Rahmat Ben Bela (NIM: 062440833380) &bull; D-IV Manajemen Informatika, Politeknik Negeri Sriwijaya 2026.</p>
            </div>
        </div>
    </footer>
</body>
</html>
"""

with open(os.path.join(proto_dir, "index.html"), "w", encoding="utf-8") as f:
    f.write(c_index)

print("Admin screens 12-16 and master index.html generated successfully!")
