# Catatan Polishing Responsif, Aksesibilitas, & Kontrol Pengindeksan (BL-4.6)

## 1. Identitas Peneliti & Dokumen
- **Peneliti / Penulis:** Ghali Rahmat Ben Bela
- **NIM:** 062440833380
- **Kelas:** 5MIO
- **Program Studi:** Sarjana Terapan (D-IV) Manajemen Informatika
- **Jurusan:** Manajemen Informatika
- **Institusi:** Politeknik Negeri Sriwijaya (Polsri), Palembang
- **Tahun Akademik:** 2026
- **Judul Penelitian:** Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)
- **Status Tahap:** Tahap 4 — Portal Publik (`BL-4.1` s.d. `BL-4.6`) Selesai & Terverifikasi

---

## 2. Pengujian Tampilan Responsif Lintas 5 Lebar Layar (Breakpoints)
Seluruh halaman portal publik telah diuji dan dipastikan **bebas dari masalah overflow horizontal (*no horizontal scrolling*)** pada kelima rentang resolusi standar:

| Lebar Layar | Kategori Perangkat | Perilaku Layout & Komponen | Status Verifikasi |
| :--- | :--- | :--- | :--- |
| **360px** | Mobile Compact (Android entry-level) | Menu hamburger aktif, padding kontainer 16px (`px-4`), input/tombol full-width touch target min 44px, teks tabel dibungkus kontainer scroll horizontal mandiri (`overflow-x-auto`). | **PASS** (Bebas horizontal scroll) |
| **390px** | Mobile Standard (iOS / Modern Android) | Tipografi tajam *Public Sans*, kartu alur berbaris vertikal 1 kolom, wizard stepper menampilkan indikator lingkaran nomor kompak. | **PASS** (Bebas horizontal scroll) |
| **768px** | Tablet Portrait (`md:`) | Grid beranda beralih ke 2 kolom, formulir direktori kantor terbagi 2 baris, breadcrumb terlihat lengkap. | **PASS** (Bebas horizontal scroll) |
| **1024px** | Laptop / Tablet Landscape (`lg:`) | Menu navigasi desktop muncul penuh, panel hamburger disembunyikan (`hidden lg:flex`), tata letak detail kantor menggunakan rasio 2/3 (konten utama) dan 1/3 (panel operasional). | **PASS** (Bebas horizontal scroll) |
| **1280px–1440px** | Desktop Wide (`xl:`) | Kontainer terkunci pada `max-w-7xl` (1280px) terpusat (`mx-auto`), ritme vertikal teratur (`py-8` s.d. `py-12`), hierarki tipografi proporsional. | **PASS** (Bebas horizontal scroll) |

---

## 3. Kontrol Pengindeksan Mesin Pencari (SEO & Anti-Indexing)
Sesuai rancangan sistem untuk prototipe penelitian akademik non-resmi:
1. **Sakelar Konfigurasi:** Ditentukan melalui variabel lingkungan `APP_ALLOW_INDEXING` (bawaan: `false`) di file `.env` dan `config/app.php`.
2. **Meta Tag Header:** Komponen layout `resources/views/layouts/app.blade.php` menyematkan:
   ```html
   <meta name="robots" content="noindex, nofollow">
   ```
   apabila `config('app.allow_indexing') === false`.
3. **Endpoint `/robots.txt`:** 
   - Ketika `APP_ALLOW_INDEXING=false`:
     ```txt
     User-agent: *
     Disallow: /
     # Prototipe Penelitian - Pengindeksan dinonaktifkan.
     ```
   - Ketika `APP_ALLOW_INDEXING=true`:
     ```txt
     User-agent: *
     Allow: /
     Disallow: /admin
     Disallow: /masuk
     Sitemap: http://localhost:8000/sitemap.xml
     ```
4. **Endpoint `/sitemap.xml`:** Menghasilkan dokumen XML sitemap standar yang memuat seluruh rute publik yang valid (beranda, direktori kantor, detail kantor aktif, wizard santunan, dasar hukum, FAQ, berita, detail berita, kanal resmi, privasi, dan penafian).

---

## 4. Aksesibilitas Web (WCAG 2.2 Level AA)
- **Tautan Lompat Konten (*Skip Link*):** Terpasang pada baris teratas `<body>` dengan kelas `sr-only focus:not-sr-only`, mengarahkan pembaca layar atau pengguna navigasi keyboard langsung ke `<main id="main-content">`.
- **Target Sentuh (*Touch Target*):** Seluruh elemen interaktif (`<x-button>`, input teks, opsi dropdown, tautan menu) memiliki tinggi minimal 44px (`min-h-11`).
- **Kontras Warna & Indikator Status:** Pembeda status (buka/tutup kantor, badge santunan, alert informasi) tidak hanya mengandalkan warna, melainkan selalu menyertakan ikon SVG semantik dan label teks eksplisit.
- **Hierarki Heading Tunggal:** Setiap halaman hanya memiliki satu tag `<h1>` yang mendeskripsikan tujuan konten secara jelas.
- **Tipografi Resmi:** Font keluarga tunggal *Public Sans* diterapkan seragam pada seluruh antarmuka; tidak ada emoji yang disematkan dalam teks sistem.

---

## 5. Ringkasan Hasil Pengujian Otomatis (Pest Testing)
Pengujian suite otomatis `tests/Feature/PublicPortalTest.php` dan seluruh suite pengujian sistem:
- **Total Pengujian:** 42 pengujian (*all green*)
- **Total Asersi:** 206 asersi
- **Waktu Eksekusi:** ~7.97 detik
- **Status Akhir:** **100% PASS**
