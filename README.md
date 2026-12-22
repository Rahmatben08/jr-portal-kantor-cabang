# Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan (Prototipe)

> **Penafian (*Disclaimer*):** Aplikasi ini adalah **prototipe penelitian akademik** (Tugas Akhir Program Studi D-IV Manajemen Informatika, Politeknik Negeri Sriwijaya), **bukan situs maupun kanal pengajuan klaim resmi PT Jasa Raharja (Persero)** dan bukan pemberi keputusan pencairan santunan. Seluruh data kantor cabang contoh, tiket konsultasi, dan akun demonstrasi menggunakan **data fiktif** berlabel `(Data Fiktif)` di domain `@example.test`. Untuk layanan resmi, kunjungi [www.jasaraharja.co.id](https://www.jasaraharja.co.id).

- **Status Rilis:** `v1.0-sidang` (dibekukan untuk evaluasi dan sidang akademik)
- **Tumpukan Teknologi:** PHP `8.3+`, Laravel `13`, Livewire `4`, Filament `5`, Tailwind CSS `4` + Vite `8`, PostgreSQL (`pg_trgm` & `unaccent`), Pest `4`, Larastan (Level `5`), Laravel Pint.

---

## 1. Prasyarat Lingkungan

- **PHP** `>= 8.3` dengan ekstensi: `intl`, `mbstring`, `pdo_pgsql`, `openssl`, `ctype`, `fileinfo`, `xml`, `zip`, `bcmath`
- **PostgreSQL** `>= 15` (teruji lokal pada `18.3` dan CI pada `15`) dengan hak membuat ekstensi `pg_trgm` dan `unaccent`
- **Composer** `2.x`
- **Node.js** `>= 22` & **npm**

---

## 2. Instalasi Lokal

1. **Salin berkas konfigurasi dan buat basis data PostgreSQL:**
   ```bash
   cp .env.example .env
   ```
   Buat dua basis data PostgreSQL lokal (misalnya melalui `psql`):
   - `jr_portal` — basis data pengembangan/demo lokal
   - `jr_portal_testing` — basis data khusus pengujian otomatis Pest (`tests/TestCase.php` menolak menjalankan tes di luar `jr_portal_testing`)

   Pastikan pada `.env` nilai `APP_TIMEZONE=UTC` dan `DB_TIMEZONE=UTC` tetap dipertahankan (penyimpanan stempel waktu berbasis UTC; perhitungan jam kerja SLA dan tampilan UI dikonversi eksplisit ke `Asia/Jakarta`).

2. **Pasang dependensi, bangun aset, dan jalankan migrasi + data master:**
   ```bash
   composer install
   php artisan key:generate
   npm install
   npm run build
   php artisan migrate
   php artisan db:seed
   php artisan offices:import
   ```

3. **Buat akun administrator pertama secara interaktif (tanpa sandi bawaan):**
   ```bash
   php artisan portal:make-admin
   # (alias dari: php artisan admin:create)
   ```

---

## 3. Seeding Data Demo & Daftar Akun Demo

`DatabaseSeeder` hanya mengisi data master netral (pengaturan, regulasi terverifikasi JDIH, aturan plafon santunan, skenario klaim, dokumen persyaratan, dan FAQ). Untuk mengisi data simulasi yang bersih dan deterministik (`4` kantor simulasi `(Data Fiktif)` dengan jadwal 7 hari, `3` akun demo, `12` tiket `KS-YYYYMMDD-XXXX`, dan `4` templat balasan cepat):

1. Setel `DEMO_PASSWORD` (minimal 12 karakter) pada `.env` lokal Anda. (Opsional non-produksi: isi `DEMO_TOTP_SECRET` dalam format Base32 jika ingin mendaftarkan 2FA akun admin demo secara otomatis.)
2. Jalankan perintah reset deterministik:
   ```bash
   php artisan demo:reset --base-date=2026-12-20
   ```

### Daftar Akun Demo (Tanpa Kata Sandi)

Kata sandi membaca nilai `DEMO_PASSWORD` dari `.env` lokal masing-masing dan tidak pernah disimpan di repositori. Petunjuk pendaftaran TOTP manual tersedia di [`docs/DEMO-AKUN.md`](docs/DEMO-AKUN.md).

| Email Akun Demo | Peran (`role`) | Kewajiban 2FA | Lingkup Akses Kantor |
| :--- | :--- | :--- | :--- |
| `superadmin.demo@example.test` | `super_admin` | Wajib TOTP | Seluruh kantor (nasional) |
| `admin.cabang.demo@example.test` | `branch_admin` | Wajib TOTP | Kantor Cabang Simulasi Palembang (Data Fiktif) |
| `petugas.demo@example.test` | `officer` | Opsional | Kantor Cabang Simulasi Palembang (Data Fiktif) |

---

## 4. Menjalankan Pemeriksaan Kualitas & Pengujian

```bash
# 1. Pemeriksaan gaya kode PSR-12 / Laravel Pint
composer lint

# 2. Analisis tipe statis Larastan (PHPStan Level 5)
composer analyse

# 3. Seluruh pengujian otomatis Pest (wajib database jr_portal_testing)
composer test

# 4. Kompilasi aset produksi Vite
npm run build

# 5. Pemeriksaan kesiapan konfigurasi produksi (tanpa mencetak rahasia)
php artisan portal:preflight
```

---

## 5. Struktur Folder Utama

```text
├── app/
│   ├── Actions/          # Logika transaksi domain (pembuatan, balasan, eskalasi, penutupan tiket)
│   ├── Console/Commands/ # Perintah CLI (SLA, auto-close 14h, anonimisasi 12bln, demo:reset, portal:preflight)
│   ├── Enums/            # Backed enum PHP (status tiket, topik, peran staf, tipe kantor, sumber jam)
│   ├── Filament/         # Resource, widget SLA, halaman login/2FA, dan avatar lokal panel /admin
│   ├── Http/Middleware/  # Penegakan 2FA admin, header keamanan HTTP, dan noindex
│   ├── Livewire/         # Komponen publik interaktif (direktori kantor, wizard 3 langkah, konsultasi, lacak)
│   ├── Models/           # Model Eloquent (cast encrypted PII & scope isolasi kantor visibleTo)
│   ├── Policies/         # Otorisasi berbasis peran dan kantor cabang
│   └── Services/         # PiiGuard, PinService, SlaService, BusinessHours, OfficeSearch
├── config/               # Konfigurasi aplikasi, portal, sesi, dan kendali branding
├── database/             # 14 migrasi PostgreSQL, factory, seeder master & DemoSeeder, data JSON/CSV
├── deploy/               # Konfigurasi Nginx, PHP 8.3-FPM pool, Supervisor, systemd, dan deploy.sh
├── docs/
│   ├── deploy/           # Panduan Cloudflare Tunnel & runbook uji kinerja server produksi
│   ├── evidence/         # Bukti verifikasi regulasi, benchmark DB/Livewire, axe-core, Lighthouse, angka final
│   └── uat/              # Skenario UAT, kuesioner SUS Bahasa Indonesia, dan templat CSV kosong
├── resources/views/      # Templat Blade portal publik, komponen header/footer penafian, dan tema Filament
├── routes/               # Rute web publik/admin-ekspor (web.php) dan penjadwalan cron (console.php)
├── scripts/              # Skrip backup.sh, smoke.sh, dan otomasi pengambilan bukti di scripts/evidence/
└── tests/                # 38 berkas pengujian otomatis Pest (Feature & Unit)
```

---

## 6. Rujukan Dokumentasi Operasional & Bukti Pengujian

- **Deployment & Server Produksi:**
  - [`docs/22-server-setup.md`](docs/22-server-setup.md) — Runbook lengkap VPS Ubuntu 24.04 LTS (Nginx, PHP 8.3-FPM + OPcache, PostgreSQL, Supervisor, Cron, Logrotate)
  - [`.env.production.example`](.env.production.example) — Templat variabel lingkungan produksi dengan nilai bawaan aman
  - [`docs/23-backup-restore.md`](docs/23-backup-restore.md) & [`scripts/backup.sh`](scripts/backup.sh) — Prosedur pencadangan dan uji pemulihan basis data
  - [`docs/deploy/CLOUDFLARE-TUNNEL.md`](docs/deploy/CLOUDFLARE-TUNNEL.md) — Panduan cadangan demo melalui `cloudflared`
  - [`docs/deploy/RUNBOOK-UJI-SERVER.md`](docs/deploy/RUNBOOK-UJI-SERVER.md) — Prosedur pengisian tabel uji kinerja server produksi
- **Bukti Pengujian & Sinkronisasi Laporan (`docs/evidence/`):**
  - [`docs/evidence/angka-final.md`](docs/evidence/angka-final.md) — Kumpulan seluruh angka terverifikasi beserta sumber dan tanggal
  - [`docs/evidence/klaim-vs-kode.md`](docs/evidence/klaim-vs-kode.md) — Matriks audit klaim laporan vs implementasi kode aktual & 3 potongan kode terbaru
  - [`docs/evidence/regulasi-verifikasi.md`](docs/evidence/regulasi-verifikasi.md) — Tabel verifikasi visual PMK 15/2017, PMK 16/2017, PP 17/1965, dan PP 18/1965
  - [`docs/evidence/performance/README.md`](docs/evidence/performance/README.md) — Metodologi dan hasil benchmark indeks trigram fungsional & hidrasi Livewire
  - [`docs/evidence/axe-summary.md`](docs/evidence/axe-summary.md) & [`docs/evidence/lighthouse-summary.md`](docs/evidence/lighthouse-summary.md) — Ringkasan audit aksesibilitas dan Lighthouse
  - [`docs/evidence/figure-map.md`](docs/evidence/figure-map.md) & [`docs/CHANGELOG-REVISI.md`](docs/CHANGELOG-REVISI.md) — Peta gambar Bab IV dan riwayat perubahan Tahap 0–9
