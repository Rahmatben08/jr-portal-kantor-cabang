# Rujukan Angka Final untuk Laporan Tugas Akhir (`v1.0.2-sidang`)

- **Tanggal Pembekuan:** 2026-12-26 (pembekuan sebelumnya: `v1.0-sidang` `46bc61f`, `v1.0.1-sidang` `571ccd6`)
- **Cabang / Tag Rilis:** `revisi-sidang` / `v1.0.2-sidang` (tag `v1.0-sidang` dan `v1.0.1-sidang` tetap utuh)
- **Aturan Keterlacakan:** Setiap angka dan status di bawah ini mencantumkan sumber berkas atau perintah verifikasi beserta tanggal pengukurannya.

---

## (a) Versi Alat & Spesifikasi Lingkungan (Bahan Tabel 4.1)

| Komponen / Alat | Versi / Nilai Terukur | Sumber (Perintah / Berkas) | Tanggal |
| :--- | :--- | :--- | :--- |
| PHP (Lingkungan Pengembang Lokal) | `8.5.4` (ZTS Visual C++ 2022 x64, Zend OPcache `v8.5.4`) | `php -v` | 2026-12-23 |
| PHP (Minimum Aplikasi & Target VPS) | `^8.3` (PHP `8.3-fpm` pada Ubuntu 24.04 LTS) | `composer.json`, `docs/22-server-setup.md` | 2026-12-23 |
| Laravel Framework (`laravel/framework`) | `v13.44.1` | `composer.lock` | 2026-12-23 |
| Filament Admin Panel (`filament/filament`) | `v5.12.3` | `composer.lock` | 2026-12-23 |
| Livewire (`livewire/livewire`) | `v4.4.10` | `composer.lock` | 2026-12-23 |
| PostgreSQL (Lokal) | `18.3` (`x86_64-windows`, ekstensi `pg_trgm` & `unaccent`) | `psql --version` | 2026-12-23 |
| Pest PHP (`pestphp/pest`) | `v4.7.8` | `composer.lock` | 2026-12-23 |
| Larastan (`larastan/larastan`) & PHPStan | `v3.15.0` / `2.3.6` (Level `5`) | `composer.lock`, `phpstan.neon` | 2026-12-23 |
| Laravel Pint (`laravel/pint`) | `v1.32.3` | `composer.lock` | 2026-12-23 |
| Vite (`vite`) | `8.3.8` | `package-lock.json` | 2026-12-23 |
| Tailwind CSS (`tailwindcss`) | `4.3.5` | `package-lock.json` | 2026-12-23 |
| Node.js | `v24.16.0` | `node -v` | 2026-12-23 |
| npm | `11.13.0` | `npm -v` | 2026-12-23 |
| Google Chrome / Chromium | `159.0.8154.110` | `docs/evidence/README.md` | 2026-12-21 |
| Google Lighthouse (`lighthouse`) | `13.9.1` | `docs/evidence/README.md`, `package-lock.json` | 2026-12-21 |
| `@axe-core/playwright` / `axe-core` | `4.14.1` / `4.14.1` | `docs/evidence/README.md`, `package-lock.json` | 2026-12-21 |
| Mesin Pengembang Lokal | Windows 11 Home Single Language, Intel Core i5-13450HX, RAM `23.71 GB` | `docs/evidence/performance/README.md` | 2026-12-20 |
| Target Minimum VPS Produksi | Ubuntu 24.04 LTS, 1–2 vCPU, RAM `>= 2 GB`, SSD `20 GB`, Nginx + PHP 8.3-FPM | `docs/22-server-setup.md` | 2026-12-21 |

---

## (b) Ringkasan Pengujian Otomatis & Pemeriksaan Mutu (Bahan Tabel 4.3)

| Pemeriksaan | Hasil / Angka Terukur | Sumber (Perintah) | Tanggal |
| :--- | :--- | :--- | :--- |
| Jumlah Berkas Uji (`*Test.php`) | `39` berkas | `(Get-ChildItem tests -Recurse -Filter "*Test.php").Count` | 2026-12-26 |
| Total Kasus Uji Pest (`composer test`) | `246` tes lulus, `0` gagal (`100%` lulus) | `composer test` (`jr_portal_testing`) | 2026-12-26 |
| Total Asersi Pest (`composer test`) | `2.549` asersi | `composer test` (`jr_portal_testing`) | 2026-12-26 |
| Durasi Eksekusi Rangkaian Tes | `62.032 ms` (`62,03` detik pada run verifikasi akhir Tahap 9c) | `composer test` | 2026-12-26 |
| Gaya Kode PSR-12/Laravel (`composer lint`) | `passed` (`0` pelanggaran gaya kode) | `composer lint` (`vendor/bin/pint --test`) | 2026-12-26 |
| Analisis Statis (`composer analyse`) | `passed`, `0` error pada Level `5` | `composer analyse` (`phpstan.neon`) | 2026-12-26 |
| Kompilasi Aset Produksi (`npm run build`) | Berhasil dalam `375 ms` (CSS `80,13 kB` / gzip `15,41 kB`; JS `1,21 kB` / gzip `0,53 kB`) | `npm run build` | 2026-12-26 |
| Pemeriksaan Pra-Terbang (`portal:preflight`) | Exit code `0` (`21` `PASS`, `2` `WARN` informatif, `0` `FAIL` pada simulasi env produksi) | `php -d opcache.enable_cli=1 artisan portal:preflight` | 2026-12-26 |
| Uji Asap HTTP (`scripts/smoke.sh`) | `LULUS` (`8` rute publik & `/up` = `200`, header keamanan termasuk `Referrer-Policy: strict-origin-when-cross-origin` & `noindex` aktif, `/admin` = `302` ke `/admin/login`) | `bash scripts/smoke.sh http://127.0.0.1:8041` | 2026-12-26 |
| Jumlah Migrasi & Tabel PostgreSQL | `14` berkas migrasi -> `27` tabel (`18` tabel domain + `users` + `7` tabel infrastruktur Laravel + `migrations`) | `database/migrations/*.php`, `pg_tables` (`jr_portal`) | 2026-12-23 |

---

## (c) Tabel Tugas Terjadwal (*Scheduler*)

Sumber jadwal: `routes/console.php` (baris `19–30`), `database/data/settings.json`, `app/Services/SlaService.php`, `app/Console/Commands/*.php`. Tanggal verifikasi: `2026-12-23`.

| Command / Tugas | Jadwal Eksekusi (WIB / `Asia/Jakarta`) | Ekspresi Cron (UTC) | Fungsi Operasional | Nilai Ambang & Aturan | Sumber Ambang |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `scheduler:heartbeat` *(Closure)* | Setiap menit | `* * * * *` | Menyimpan waktu jalan terakhir ke cache `scheduler:heartbeat` untuk diaudit oleh `portal:preflight` | TTL cache `10` menit; `portal:preflight` memberi `PASS` bila detak `<= 5` menit | Konstanta kode (`routes/console.php:20`, `PortalPreflightCommand.php:146`) |
| `consultations:flag-sla` | Setiap jam (`withoutOverlapping`) | `0 * * * *` | Menandai `sla_breached_at` pada tiket aktif yang melewati batas respons pertama & mengirim notifikasi staf | Target `1` hari kerja (`9` jam kerja), Senin–Jumat `08:00–17:00 WIB`, melewati `holidays`, jeda saat `waiting_requester` | `settings.sla_first_response_days` (`1`) & `settings.holidays`; jam kerja konstanta `SlaService` (`08:00–17:00`, `9` jam) |
| `consultations:close-stale` | Setiap hari pukul `00:00 WIB` (`withoutOverlapping`) | `0 17 * * *` | Menutup otomatis tiket berstatus `waiting_requester` atau `answered` tanpa pembaruan aktivitas | `14` hari sejak `updated_at` terakhir | `settings.auto_close_days` (default `14` di `settings.json` & `CloseStaleConsultationsCommand.php:32`) |
| `consultations:anonymize` | Setiap hari pukul `00:00 WIB` (`withoutOverlapping`) | `0 17 * * *` | Menganonimkan PII pemohon, isi pesan terenkripsi, dan komentar rating sambil menjaga statistik agregat | `12` bulan sejak `closed_at` pada tiket berstatus `closed` | `settings.anonymize_after_months` (default `12` di `settings.json` & `AnonymizeConsultationsCommand.php:33`) |

---

## (d) Kinerja Pencarian Direktori & Hidrasi Livewire (**Uji Lokal**)

> **Label Lingkungan:** Seluruh angka pada bagian (d) merupakan hasil **uji lokal** (Windows 11, Intel Core i5-13450HX, PostgreSQL 18.3, `php artisan serve` *single-worker*), bukan Nginx + PHP-FPM produksi.

### 1. Waktu Kueri Pencarian Direktori pada Dataset Realistis (`318` Kota Unik, `10` Iterasi Warm Cache pasca-`ANALYZE`)
- **Sumber:** `docs/evidence/performance/db-query-benchmark-realistic.json` (`pg_trgm.similarity_threshold = 0.3`)
- **Tanggal Pengukuran:** `2026-12-20`

| Ukuran Baris | Mode Kueri | Kata Kunci | Min (ms) | Median (ms) | p95 (ms) | Max (ms) |
| ---: | :--- | :--- | ---: | ---: | ---: | ---: |
| `500` | `before_seq_scan` | `palembang` | `6,664` | `17,520` | `29,420` | `29,988` |
| `500` | `before_seq_scan` | `palmbang` | `17,917` | `24,857` | `29,845` | `30,604` |
| `500` | `after_gin_trgm` | `palembang` | `40,308` | `46,479` | `50,001` | `51,276` |
| `500` | `after_gin_trgm` | `palmbang` | `43,559` | `44,308` | `47,311` | `47,342` |
| `2.000` | `before_seq_scan` | `palembang` | `29,882` | `124,745` | `138,088` | `143,003` |
| `2.000` | `before_seq_scan` | `palmbang` | `115,708` | `123,590` | `127,402` | `127,569` |
| `2.000` | `after_gin_trgm` | `palembang` | `155,626` | `167,236` | `173,488` | `174,598` |
| `2.000` | `after_gin_trgm` | `palmbang` | `153,958` | `166,522` | `181,721` | `189,572` |
| `5.000` | `before_seq_scan` | `palembang` | `233,614` | `318,787` | `335,513` | `336,457` |
| `5.000` | `before_seq_scan` | `palmbang` | `295,892` | `306,086` | `324,758` | `325,158` |
| `5.000` | `after_gin_trgm` | `palembang` | `114,665` | **`122,573`** | `129,505` | `129,895` |
| `5.000` | `after_gin_trgm` | `palmbang` | `100,912` | **`118,616`** | `125,585` | `127,755` |

### 2. Hidrasi Pencarian Livewire di Browser (`20` Iterasi pada `5.000` Baris, **Uji Lokal**)
- **Sumber:** `docs/evidence/performance/playwright-hydration.json`, `docs/evidence/performance/playwright-hydration-opcache.json`, dan `docs/evidence/performance/README.md`
- **Tanggal Pengukuran:** `2026-12-20`

| Skenario Uji Lokal (`php artisan serve`) | Min Total / Tanpa Debounce | Median Total (termasuk `300 ms`) | Median Dikurangi Debounce (`-300 ms`) | p95 Total / Tanpa Debounce | Max Total / Tanpa Debounce |
| :--- | :--- | ---: | ---: | :--- | :--- |
| Tanpa OPcache (dataset homogen 6b) | `600,41 ms` / `300,41 ms` | `991,81 ms` | `691,81 ms` | `1.337,55 ms` / `1.037,55 ms` | `1.683,13 ms` / `1.383,13 ms` |
| Dengan OPcache `opcache.enable_cli=1` (dataset realistis 6c) | `564,24 ms` / `264,24 ms` | **`648,93 ms`** | **`348,93 ms`** | `748,16 ms` / `448,16 ms` | `801,46 ms` / `501,46 ms` |

---

## (e) Hasil Audit Aksesibilitas `axe-core` (`@axe-core/playwright` v`4.14.1`)

- **Sumber:** `docs/evidence/axe-before.json`, `docs/evidence/axe-after.json`, `docs/evidence/axe-summary.md`
- **Tanggal Pengukuran:** `2026-12-21` (diverifikasi ulang pascaperbaikan terjemahan Bahasa Indonesia pada **Tahap 6d**, `2026-12-23`)

### 1. Cakupan 7 Halaman Publik (Mode Terang & Mode Gelap)
- **Daftar Halaman:** `/`, `/kantor`, `/kantor/demo-cabang-palembang`, `/panduan-santunan` (sampai layar hasil wizard), `/konsultasi`, `/konsultasi/lacak`, `/dasar-hukum`.
- **Sebelum Perbaikan:** `critical = 0`, `serious = 1` (`aria-prohibited-attr` pada `span[aria-label="pagination.previous"]` di `/kantor`), `moderate = 0`, `minor = 0`.
- **Sesudah Perbaikan (`resources/views/vendor/livewire/tailwind.blade.php` + `lang/id/` & `lang/id.json`):** **`critical = 0`, `serious = 0`, `moderate = 0`, `minor = 0`** pada seluruh 7 halaman publik, `0` kunci terjemahan bocor (`PublicTranslationLeakTest`), serta **`0` pelanggaran `color-contrast`** saat diuji dengan emulasi `colorScheme: 'dark'`.

### 2. Halaman Admin Ubah Kantor (`/admin/offices/{id}/edit`, Dicatat Terpisah — Mode Terang)
- **Hasil `axe-core`:** `critical = 1` (`button-name`: `4` tombol ikon bawaan Filament), `serious = 2` (`list`: `1`, `listitem`: `4` pada struktur grup navigasi topbar bawaan Filament), `moderate = 0`, `minor = 1` (`empty-table-header`: `1` header kolom aksi/checkbox relation manager Filament), serta **`0` pelanggaran `color-contrast`**.

---

## (f) Nilai Median Google Lighthouse v`13.9.1` (**Uji Lokal**)

- **Sumber:** `docs/evidence/lighthouse-summary.md` & `docs/evidence/lighthouse/summary.json` (`3` run per halaman per profil, `APP_SHOW_OFFICIAL_LOGO=true`; kategori SEO sengaja tidak dilaporkan karena `APP_ALLOW_INDEXING=false` / `noindex`). Berkas mentah `*-run*.json` (`25,56 MB`) diarsipkan di luar repo (`backups-jr-portal/lighthouse-raw-20261221/`) sejak **Tahap 6d** agar arsip kode tetap ramping.
- **Tanggal Pengukuran:** `2026-12-21` (`/kantor` diukur ulang pada **Tahap 9c**, `2026-12-26`)

| Halaman | Profil Mobile (Perf / A11y / BP) | Profil Desktop (Perf / A11y / BP) | Rincian 3 Run Performance (Mobile / Desktop) |
| :--- | :---: | :---: | :--- |
| `/` (Beranda) | `100 / 100 / 100` | `98 / 100 / 100` | `100,99,100` / `98,97,98` |
| `/kantor` (Direktori Kantor) | `93 / 100 / 100` | `72 / 100 / 100` | `98,93,93` / `72,74,72` |
| `/kantor/demo-cabang-palembang` | `100 / 100 / 100` | `98 / 100 / 100` | `100,99,100` / `98,98,98` |
| `/panduan-santunan` (Wizard) | `100 / 100 / 100` | `73 / 100 / 100` | `100,100,100` / `73,98,72` |
| `/konsultasi` (Formulir) | `100 / 100 / 100` | `96 / 100 / 100` | `100,100,100` / `96,97,96` |
| `/konsultasi/lacak` (Lacak) | `94 / 100 / 100` | `73 / 100 / 100` | `94,94,100` / `72,73,73` |
| `/dasar-hukum` | `100 / 100 / 100` | `98 / 100 / 100` | `100,100,100` / `98,98,98` |

---

## (g) Ringkasan Verifikasi Regulasi & Nominal Santunan

- **Sumber:** `docs/evidence/regulasi-verifikasi.md`, `database/data/benefit_rules.json`, `database/data/claim_rules.json`
- **Tanggal Verifikasi Visual:** `2026-12-20`
- **Total Aturan Terverifikasi:** **`27` baris** (`24` baris `benefit_rules` + `3` baris `claim_rules`) dan **`4` regulasi berbukti visual** (`PMK-15-2017`, `PMK-16-2017`, `PP-17-1965`, `PP-18-1965`), seluruhnya `needs_verification = false`, `verified_at = 2026-12-20`, metode bukti `visual` dari halaman PDF resmi. Adapun `UU-33-1964` dan `UU-34-1964` ditandai netral (`needs_verification = true`, `verified_at = null`, teks `"Rujukan dasar; belum dicocokkan dengan salinan resmi."`) sejak **Tahap 9c-1**.

| Kelompok Aturan | Jumlah Baris | Nilai Pokok Terverifikasi | Sumber Resmi & Pasal |
| :--- | ---: | :--- | :--- |
| Lalu Lintas Jalan (`*_ROAD`, PMK 16/PMK.010/2017) | `6` | Meninggal `Rp50.000.000`; Cacat Tetap maks. `Rp50.000.000`; Perawatan maks. `Rp20.000.000`; Penguburan `Rp4.000.000`; P3K maks. `Rp1.000.000`; Ambulans maks. `Rp500.000` | JDIH Kemenkeu — PMK 16/2017 Pasal 3 ayat (2) & Pasal 4 (hal. 4–5) |
| Angkutan Umum Darat & Laut (`*_PUB_LAND`, `*_PUB_SEA`, PMK 15/PMK.010/2017) | `12` (`6` + `6`) | Meninggal `Rp50.000.000`; Cacat Tetap maks. `Rp50.000.000`; Perawatan maks. `Rp20.000.000`; Penguburan `Rp4.000.000`; P3K maks. `Rp1.000.000`; Ambulans maks. `Rp500.000` | JDIH Kemenkeu — PMK 15/2017 Pasal 3 ayat (2) & Pasal 5 (hal. 4–5) |
| Angkutan Umum Udara (`*_PUB_AIR`, PMK 15/PMK.010/2017) | `6` | Meninggal `Rp50.000.000`; Cacat Tetap maks. `Rp50.000.000`; **Perawatan maks. `Rp25.000.000`**; Penguburan `Rp4.000.000`; P3K maks. `Rp1.000.000`; Ambulans maks. `Rp500.000` | JDIH Kemenkeu — PMK 15/2017 Pasal 4 ayat (2) & Pasal 5 (hal. 5) |
| Batas Waktu Pengajuan (`claim_rules`) | `3` | `EXPIRATION_LIMIT_ROAD = 6 bulan` (PP 18/1965 Pasal 18 ayat (1) huruf a, hal. 8); `EXPIRATION_LIMIT_PUB = 6 bulan` (PP 17/1965 Pasal 16 & Pasal 18 ayat (1) huruf a, hal. 8–9); `CLAIM_SUBMISSION_EXPIRY = 3 bulan` internal/admin (PP 18/1965 Pasal 18 ayat (1) huruf c, hal. 8) | JDIH BPK (`peraturan.bpk.go.id`) |

---

## (h) Daftar Variabel Lingkungan Produksi (`.env.production.example`)

- **Sumber:** `.env.production.example` (Tanggal: `2026-12-21`)

| Variabel | Default Aman di `.env.production.example` | Keterangan |
| :--- | :--- | :--- |
| `APP_NAME` | `"Portal Informasi Kantor Cabang (Prototipe)"` | Identitas aplikasi |
| `APP_ENV` | `production` | Mengunci kewajiban 2FA admin & kebijakan keamanan produksi |
| `APP_KEY` | *(kosong — diisi sekali via `key:generate`)* | Kunci enkripsi AES-256 kolom PII |
| `APP_DEBUG` | `false` | Mencegah kebocoran *stack trace* |
| `APP_URL` | `https://demo-prototipe-ta.example.test` | URL dasar HTTPS |
| `APP_TIMEZONE` / `DB_TIMEZONE` | `UTC` / `UTC` | Penyimpanan UTC; tampilan & SLA `Asia/Jakarta` |
| `APP_SHOW_OFFICIAL_LOGO` | `false` | Logo nonaktif kecuali diaktifkan eksplisit pada demo berizin |
| `TRUSTED_PROXIES` | `127.0.0.1` | Hanya mempercayai reverse proxy / `cloudflared` lokal |
| `APP_ALLOW_INDEXING` | `false` | Mengaktifkan `X-Robots-Tag: noindex, nofollow` & `Disallow: /` |
| `AUTH_REQUIRE_ADMIN_MFA` | `true` | Mewajibkan 2FA TOTP bagi `super_admin` & `branch_admin` |
| `APP_LOCALE` / `APP_FALLBACK_LOCALE` / `APP_FAKER_LOCALE` | `id` / `id` / `id_ID` | Lokalisasi Bahasa Indonesia |
| `BCRYPT_ROUNDS` | `12` | Faktor kerja hashing kata sandi & PIN |
| `LOG_CHANNEL` / `LOG_STACK` / `LOG_LEVEL` | `stack` / `single` / `warning` | Pencatatan log produksi |
| `DB_CONNECTION` / `DB_HOST` / `DB_PORT` / `DB_DATABASE` / `DB_USERNAME` | `pgsql` / `127.0.0.1` / `5432` / `jr_portal` / `jr_user` | Koneksi PostgreSQL lokal (`DB_PASSWORD` kosong di templat) |
| `SESSION_DRIVER` / `SESSION_LIFETIME` / `SESSION_SECURE_COOKIE` / `SESSION_HTTP_ONLY` / `SESSION_SAME_SITE` | `database` / `120` / `true` / `true` / `lax` | Keamanan cookie sesi HTTPS |
| `QUEUE_CONNECTION` / `CACHE_STORE` | `database` / `database` | Antrean asinkron & cache berbasis tabel PostgreSQL |
| `MAIL_MAILER` / `MAIL_FROM_ADDRESS` | `log` / `"noreply@example.test"` | Aman dari pengiriman keluar tak sengaja sebelum SMTP siap |
| `ALLOW_DEMO_SEED` | `false` | Memblokir `DemoSeeder` & `demo:reset` di produksi |

---

## (i) Ringkasan Rute Terdaftar (`php artisan route:list`)

- **Sumber:** `php artisan route:list --json` & `php artisan route:list --except-vendor --json` (Tanggal: `2026-12-26`)
- **Total Rute Terdaftar:** **`63` rute** (tanpa flag `--except-vendor`), terdiri atas `45` rute aplikasi (`--except-vendor`, selaras dengan `45` rute / `46` baris pada `docs/evidence/routes.txt` Tahap 0) ditambah **`18` rute vendor** (`9` Livewire, `2` Filament export/import, `3` Filament auth/MFA/profil, `1` `/admin` dashboard vendor, `1` `/up` health check, `2` storage lokal). `45 + 18 = 63` rute.

| Metode | URI | Nama Rute | Middleware Utama |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `public.home` | `web` |
| `GET` | `/kantor` | `public.offices` | `web` |
| `GET` | `/kantor/{slug}` | `public.offices.detail` | `web` |
| `GET` | `/panduan-santunan` | `public.guide` | `web` |
| `GET` | `/panduan-santunan/cetak` | `public.guide.print` | `web` |
| `GET` | `/konsultasi` | `public.consultation.form` | `web` |
| `GET` | `/konsultasi/konfirmasi` | `public.consultation.confirmation` | `web` (`Cache-Control: no-store`) |
| `GET` | `/konsultasi/lacak` | `public.consultation.track` | `web` |
| `GET` | `/dasar-hukum` | `public.regulations` | `web` |
| `GET` | `/faq` | `public.faq` | `web` |
| `GET` | `/berita` & `/berita/{slug}` | `public.news`, `public.news.detail` | `web` |
| `GET` | `/kanal-resmi`, `/privasi`, `/penafian` | `public.channels`, `public.privacy`, `public.disclaimer` | `web` |
| `GET` | `/robots.txt`, `/sitemap.xml`, `/up` | `public.robots`, `public.sitemap`, `-` | `web` / health check |
| `GET` | `/cek-privasi` | `public.privacy-audit` | `web, auth, can:view-privacy-audit, EnsureAdminMultiFactorAuthentication` |
| `GET` | `/admin/laporan/agregat-csv` | `admin.report.export-csv` | `web, auth, EnsureAdminMultiFactorAuthentication` |
| `GET/POST` | `/admin/*` (`30` rute panel + `2` rute `/filament/*`) | `filament.admin.*` | `panel:admin, Authenticate, EnsureAdminMultiFactorAuthentication` (kecuali `/admin/login`, `/admin/logout`, `/admin/multi-factor-authentication/set-up`) |

---

## (j) Hasil Pengujian Black-Box & Status UAT (Tahap 7)

- **Sumber:** `docs/testing/black-box.csv`, `docs/testing/black-box.md`, direktori `docs/uat/`, dan `docs/laporan/04-bab-4-hasil-dan-pembahasan.md` (Tanggal: `2026-12-26`)
- **Hasil Black-Box (`20` Kasus, `TC-01` s.d. `TC-20`):**
  - **20 dari 20 kasus Lulus** (`18` Lulus penuh, `2` Lulus dengan catatan pada `TC-03` dan `TC-04`, `0` Gagal).
  - Kasus dieksekusi langsung melalui Playwright (`http://127.0.0.1:8040`) serta/atau diverifikasi melalui **tes otomatis Pest** (`7` berkas terkait: `72` tes, `577` asersi lulus; ditandai eksplisit `"diuji lewat tes otomatis"`, bukan `"manual"`).
- **Status UAT Responden Nyata:**
  - Sesi UAT dengan responden masyarakat/petugas nyata **belum dilaksanakan** (empat penanda `[BELUM ADA DATA: menunggu sesi pengujian responden riil]` pada Bab IV tetap dipertahankan jujur tanpa angka karangan).
  - Instrumen UAT (`docs/uat/01` s.d. `07-google-form-dan-petunjuk-penguji.md`), templat kosong (`docs/uat/templat-jawaban-sus.csv`, `docs/uat/templat-observasi-tugas.csv`), serta perintah penghitung `php artisan uat:calculate-sus` sudah siap pakai. Berkas di `docs/uat/dummy/` berpenanda **contoh ilustrasi / DATA SIMULASI** dan tidak boleh dimasukkan ke hasil maupun laporan.
