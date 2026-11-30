# Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan (Prototipe)

> **Penafian (Disclaimer):** Repositori ini merupakan **Prototipe penelitian** untuk Tugas Akhir. Portal ini menyediakan informasi umum dan layanan konsultasi mengenai profil kantor cabang serta panduan dokumen santunan, **bukan kanal klaim resmi dan bukan pemberi keputusan klaim**.

Dokumen rancangan acuan tunggal tersedia di [`docs/00-rancangan-sistem.md`](docs/00-rancangan-sistem.md) dan aturan pengembangan di [`.agents/rules/project-rules.md`](.agents/rules/project-rules.md).

---

## Stack Teknologi

- **Framework:** Laravel 13 (`PHP 8.3+`)
- **Database:** PostgreSQL (`pg_trgm` dan `unaccent` wajib aktif)
- **Antarmuka Publik:** Blade + Livewire 4 + Alpine.js + Tailwind CSS 4 (Vite)
- **Panel Admin:** Filament 5 (`/admin`)
- **Kualitas & Pengujian:** Pest 4, Laravel Pint, Larastan (Level 5)

---

## Cara Menjalankan di Lingkungan Lokal

### 1. Kloning & Salin Konfigurasi Lingkungan

```bash
git clone <URL_REPO> jr-portal-kantor-cabang
cd jr-portal-kantor-cabang
cp .env.example .env
```

Buka berkas `.env` dan sesuaikan kredensial koneksi PostgreSQL lokal Anda (`DB_USERNAME`, `DB_PASSWORD`, `DB_HOST`, `DB_PORT`). Pastikan **`APP_TIMEZONE=UTC`** dan **`DB_TIMEZONE=UTC`** selalu aktif (wajib: seluruh penyimpanan stempel waktu di basis data menggunakan UTC, sementara perhitungan hari/jam kerja serta tampilan kalender dikonversi eksplisit ke `Asia/Jakarta`; zona waktu sistem operasi server tidak boleh menjadi dasar perhitungan). Buat dua database PostgreSQL:
- `jr_portal` (untuk pengembangan lokal)
- `jr_portal_testing` (khusus untuk pengujian otomatis Pest)

### 2. Menggunakan Laravel Sail (Docker) — *Opsi A*

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```

### 3. Menggunakan PHP & PostgreSQL Lokal — *Opsi B*

```bash
composer install
php artisan key:generate
php artisan migrate
npm install
npm run dev
```

### 4. Membuat Akun Administrator Pertama

Sistem tidak menyediakan akun dengan kata sandi bawaan di *seeder*. Jalankan perintah interaktif berikut di terminal:

```bash
php artisan admin:create
```

Setelah dibuat, halaman login panel admin dapat diakses melalui `/admin`.

---

## Pemeriksaan Kualitas & Pengujian

Seluruh pengujian wajib berjalan di atas PostgreSQL pada database `jr_portal_testing` (terdapat pengaman otomatis di `tests/TestCase.php` yang menolak menjalankan tes jika nama database bukan `jr_portal_testing`).

```bash
# 1. Periksa gaya kode (Laravel Pint)
composer lint

# 2. Analisis statis (Larastan Level 5)
composer analyse

# 3. Jalankan seluruh pengujian otomatis (Pest + PostgreSQL)
composer test

# 4. Bangun aset produksi (Vite + Tailwind CSS 4)
npm run build
```

---

## Deployment & CI/CD Otomatis

Proyek ini telah dikonfigurasi dengan alur otomatisasi berbasis GitHub Actions:
- **Continuous Integration (`.github/workflows/ci.yml`, status check: `ci`):** Berjalan otomatis pada setiap Pull Request dan `push` ke `main` menggunakan **PHP 8.3**, **Node.js 22 LTS**, dan **PostgreSQL 15** (service container dengan ekstensi `pg_trgm` dan `unaccent` pada database uji `jr_portal_testing`).
- **Cara membaca hasil CI di GitHub Actions / Pull Request:**
  - **Pemeriksaan wajib hijau (*blocking*):** `composer lint` (Pint), `composer analyse` (Larastan Level 5), `npm run build` (Vite), verifikasi versi PHP 8.3 & PostgreSQL 15 + ekstensi (`pg_trgm`, `unaccent`), serta `composer test` (Pest). Jika salah satu gagal, status check **`ci`** merah dan Pull Request tidak boleh di-merge sebelum diperbaiki.
  - **Pemeriksaan informasional (*non-blocking*):** `composer audit` dan `npm audit` berjalan dengan `continue-on-error: true` dan menuliskan ringkasan temuan ke bagian **Summary** pada halaman run GitHub Actions. Temuan pada tahap ini tidak memblokir merge, tetapi dicatat untuk pembaruan dependensi berkala.
  - Untuk melihat detail log kegagalan, buka tab **Checks** pada Pull Request → pilih status check **`ci`** → buka langkah yang bertanda silang merah (`x`).
- **Continuous Deployment (`.github/workflows/deploy.yml`):** Menerapkan rilis produksi ke server Ubuntu LTS via SSH, memperbarui dependensi, menjalankan migrasi, membangun aset Vite, dan memverifikasi kesehatan endpoint `/up`.
- **Mekanisme Rollback Otomatis:** Apabila endpoint `/up` gagal merespons `HTTP 200 OK` setelah deployment, skrip GitHub Actions seketika mengeksekusi `git reset --hard $PREV_COMMIT` dan mengembalikan sistem ke kondisi stabil sebelumnya.

Panduan operasional server lengkap tersedia di [`docs/22-server-setup.md`](docs/22-server-setup.md).
Prosedur backup dan pemulihan data terenkripsi tersedia di [`docs/23-backup-restore.md`](docs/23-backup-restore.md).

