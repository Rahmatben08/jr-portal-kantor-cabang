# Ringkasan Audit Lighthouse (Tahap 6 — Uji Lokal)

- **Tanggal Pengukuran:** 2026-12-21 (`/kantor` diukur ulang pada **Tahap 9c**, 2026-12-26 pascaperbaikan terjemahan & `role="link"` paginasi)
- **Lingkungan:** **Uji lokal** (Windows 11, `php -d opcache.enable_cli=1 artisan serve`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_SHOW_OFFICIAL_LOGO=true`, aset `npm run build`).
- **Perkakas:** `lighthouse` v`13.9.1`, `3` kali pengulangan per halaman per profil (`mobile` & `desktop`), dilaporkan **nilai median**.
- **Catatan Penting:**
  - Skor **Performance** lokal bersifat **informatif** (`uji lokal`); angka resmi produksi diambil setelah VPS Nginx + PHP-FPM siap.
  - Kategori **SEO** tidak dilaporkan karena `APP_ALLOW_INDEXING=false` (`noindex, nofollow`) memang disengaja pada prototipe penelitian.

## Hasil Median Uji Lokal (`docs/evidence/lighthouse/summary.json`)

| Halaman | Profil | Performance (Median) | Accessibility (Median) | Best Practices (Median) | Skor 3 Run (Perf / A11y / BP) |
| :--- | :--- | ---: | ---: | ---: | :--- |
| `/` (Beranda) | Mobile | **100** | **100** | **100** | `100,99,100` / `100,100,100` / `100,100,100` |
| `/` (Beranda) | Desktop | **98** | **100** | **100** | `98,97,98` / `100,100,100` / `100,100,100` |
| `/kantor` (Direktori Kantor) | Mobile | **93** | **100** | **100** | `98,93,93` / `100,100,100` / `100,100,100` |
| `/kantor` (Direktori Kantor) | Desktop | **72** | **100** | **100** | `72,74,72` / `100,100,100` / `100,100,100` |
| `/kantor/demo-cabang-palembang` | Mobile | **100** | **100** | **100** | `100,99,100` / `100,100,100` / `100,100,100` |
| `/kantor/demo-cabang-palembang` | Desktop | **98** | **100** | **100** | `98,98,98` / `100,100,100` / `100,100,100` |
| `/panduan-santunan` (Wizard) | Mobile | **100** | **100** | **100** | `100,100,100` / `100,100,100` / `100,100,100` |
| `/panduan-santunan` (Wizard) | Desktop | **73** | **100** | **100** | `73,98,72` / `100,100,100` / `100,100,100` |
| `/konsultasi` (Formulir) | Mobile | **100** | **100** | **100** | `100,100,100` / `100,100,100` / `100,100,100` |
| `/konsultasi` (Formulir) | Desktop | **96** | **100** | **100** | `96,97,96` / `100,100,100` / `100,100,100` |
| `/konsultasi/lacak` (Lacak) | Mobile | **94** | **100** | **100** | `94,94,100` / `100,100,100` / `100,100,100` |
| `/konsultasi/lacak` (Lacak) | Desktop | **73** | **100** | **100** | `72,73,73` / `100,100,100` / `100,100,100` |
| `/dasar-hukum` | Mobile | **100** | **100** | **100** | `100,100,100` / `100,100,100` / `100,100,100` |
| `/dasar-hukum` | Desktop | **98** | **100** | **100** | `98,98,98` / `100,100,100` / `100,100,100` |

## Uji Server Produksi (VPS Nginx + PHP-FPM — Diisi Setelah VPS Siap)

| Halaman | Profil | Performance (Median) | Accessibility (Median) | Best Practices (Median) |
| :--- | :--- | :--- | :--- | :--- |
| `/` | Mobile / Desktop | | | |
| `/kantor` | Mobile / Desktop | | | |
| `/kantor/{slug}` | Mobile / Desktop | | | |
| `/panduan-santunan` | Mobile / Desktop | | | |
| `/konsultasi` | Mobile / Desktop | | | |
| `/konsultasi/lacak` | Mobile / Desktop | | | |
| `/dasar-hukum` | Mobile / Desktop | | | |

## Berkas Mentah
Ringkasan angka terverifikasi dilacak di repositori pada `docs/evidence/lighthouse/summary.json`, sedangkan 42 berkas JSON mentah (`01-beranda-mobile-run1.json` s.d. `07-dasar-hukum-desktop-run3.json`, total `25,56 MB` > batas 10 MB) dikecualikan melalui `.gitignore` dan diarsipkan di luar repositori (`backups-jr-portal/lighthouse-raw-20261221/`). Hasil ulang `/kantor` (6 berkas mentah) diarsipkan di `backups-jr-portal/lighthouse-raw-9c-20261226/`.
