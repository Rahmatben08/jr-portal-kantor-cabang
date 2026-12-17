# Panduan Pengelola Sistem & Tim DevOps (System Operator)

- **Sistem:** Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)
- **Peran Target:** DevOps Engineer, System Administrator, Database Administrator (DBA)
- **Tujuan Dokumen:** Panduan teknis pemeliharaan server, pengelolaan environment, antrean worker, scheduler, backup, pemantauan kesehatan aplikasi, dan penanganan insiden darurat.

---

## 1. Arsitektur Tumpukan Layanan (*Service Stack*)

- **Runtime:** PHP 8.3-FPM (Pool khusus pengguna `jr-portal`, grup `www-data`).
- **Web Server:** Nginx 1.24+ (Reverse Proxy, SSL Termination, HTTP/2, Static Cache).
- **Basis Data:** PostgreSQL 15/16/17/18 Lokal (Port 5432, Ekstensi: `pg_trgm`, `unaccent`).
- **Background Processes:**
  - Antrean Pekerjaan: Systemd `jr-queue-worker.service` (`php artisan queue:work`).
  - Penjadwal Berkala: Systemd `jr-scheduler.timer` (`php artisan schedule:run` tiap menit).
- **Penyimpanan Berkas:** Local Storage `/var/www/jr-portal/storage/app/public` terhubung ke `/public/storage`.

---

## 2. Manajemen Berkas Lingkungan (`.env`)

Berkas `.env` di server demo/VPS wajib dilindungi dengan izin akses `chmod 600` milik user `jr-portal`. Izin pemakaian logo dan foto Kantor Pusat untuk penelitian akademik telah diberikan; namun karena repositori Git bersifat publik, berkas aset di `public/images/merek/` tidak di-commit ke Git melainkan diunggah secara manual ke server (lihat `docs/22-server-setup.md`). Saklar `APP_SHOW_OFFICIAL_LOGO` tetap dipertahankan (default `false`; ubah menjadi `true` setelah aset merek diunggah ke server dan izin tercatat), sementara pengindeksan mesin pencari wajib tetap dimatikan (`APP_ALLOW_INDEXING=false`):

```env
APP_NAME="Portal Informasi Kantor Cabang (Prototipe)"
APP_ENV=production
APP_KEY=base64:... (Wajib di-generate unik di server produksi)
APP_DEBUG=false
APP_URL=https://demo-prototipe-ta.example.test
APP_TIMEZONE=UTC
DB_TIMEZONE=UTC
APP_ALLOW_INDEXING=false
APP_SHOW_OFFICIAL_LOGO=false

LOG_CHANNEL=daily
LOG_LEVEL=warning

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=jr_portal
DB_USERNAME=jr_user
DB_PASSWORD="KATA_SANDI_DATABASE_DIRAHASIAKAN"

QUEUE_CONNECTION=database
CACHE_STORE=database
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_SECURE_COOKIE=true
AUTH_REQUIRE_ADMIN_MFA=true

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_SCHEME=tls
MAIL_FROM_ADDRESS="noreply@demo-prototipe-ta.example.test"
MAIL_FROM_NAME="Portal Informasi Kantor Cabang (Prototipe)"
```

---

## 3. Perintah Rutin Operasional (*Artisan CLI Quick Reference*)

Jalankan perintah ini menggunakan user `jr-portal`:

```bash
# 1. Bersihkan dan perbarui cache optimasi produksi
sudo -u jr-portal php artisan optimize:clear
sudo -u jr-portal php artisan config:cache
sudo -u jr-portal php artisan route:cache
sudo -u jr-portal php artisan view:cache

# 2. Jalankan migrasi basis data (bila ada rilis baru)
sudo -u jr-portal php artisan migrate --force

# 3. Buat akun super admin baru secara aman
sudo -u jr-portal php artisan admin:create

# 4. Restart antrean worker pasca deployment
sudo -u jr-portal php artisan queue:restart

# 5. Jalankan manual pemindaian SLA santunan 1 hari kerja (dry-run)
sudo -u jr-portal php artisan consultations:flag-sla --dry-run

# 6. Jalankan manual penutupan tiket tidak aktif 14 hari (dry-run)
sudo -u jr-portal php artisan consultations:close-stale --dry-run

# 7. Jalankan manual anonimisasi retensi data 12 bulan UU PDP (dry-run)
sudo -u jr-portal php artisan consultations:anonymize --dry-run

# 8. Anonimkan satu tiket tertentu atas permintaan warga (Right to Erasure)
sudo -u jr-portal php artisan consultations:anonymize-one KS-20261121-ABCD
```

---

## 4. Pemantauan Kesehatan Sistem (*Healthcheck & Monitoring*)

1. **Endpoint Healthcheck `/up`:**
   - Digunakan oleh load balancer, uptime monitor (misal UptimeRobot, Nagios, Datadog), atau CI/CD deployment.
   - Mengembalikan respon `HTTP 200 OK` jika framework Laravel dan konektivitas dasar berfungsi normal.
   - Pengecekan via terminal: `curl -I https://demo-prototipe-ta.example.test/up`.
2. **Endpoint Audit Kepatuhan Privasi `/cek-privasi`:**
   - Memverifikasi secara langsung di basis data bahwa tidak ada kolom data kependudukan terlarang (NIK, KK) dan seluruh atribut PII terenkripsi aman.
   - Hanya dapat diakses oleh sesi `super_admin` aktif yang telah menyelesaikan verifikasi 2FA.

---

## 5. Pemeliharaan Log & Rotasi Log Sistem

1. **Log Aplikasi Laravel:**
   - Berada di `/var/www/jr-portal/storage/logs/laravel-YYYY-MM-DD.log`.
   - Terkonfigurasi saluran harian (*daily*) dengan retensi otomatis 14 hari.
2. **Log Nginx & PHP-FPM:**
   - `/var/log/nginx/jr-portal-access.log` dan `/var/log/nginx/jr-portal-error.log`.
   - `/var/log/php8.3-fpm-jr-portal.log`.
   - Menggunakan `logrotate` standar Ubuntu dengan kompresi mingguan.

---

## 6. Prosedur Tanggap Darurat (*Incident Response*)

### Masalah 1: Antrean Email Notifikasi Terhenti / Lambat
1. Periksa status layanan systemd: `sudo systemctl status jr-queue-worker.service`.
2. Periksa log kesalahan antrean: `sudo journalctl -u jr-queue-worker.service -n 50 --no-pager`.
3. Periksa tabel antrean yang gagal: `sudo -u jr-portal php artisan queue:failed`.
4. Jika aman untuk dicoba ulang: `sudo -u jr-portal php artisan queue:retry all`.
5. Restart worker: `sudo systemctl restart jr-queue-worker.service`.

### Masalah 2: Tingkat Beban CPU / Memori Database Meningkat
1. Buka PostgreSQL console: `sudo -u postgres psql -d jr_portal`.
2. Periksa kueri yang sedang berjalan:
   ```sql
   SELECT pid, now() - pg_stat_activity.query_start AS duration, query
   FROM pg_stat_activity
   WHERE (now() - pg_stat_activity.query_start) > interval '5 seconds';
   ```
3. Hentikan kueri yang terkunci (*blocked lock*): `SELECT pg_cancel_backend(pid);`.
4. Jalankan `ANALYZE;` pada database `jr_portal` untuk memperbarui statistik query planner.

### Masalah 3: Sertifikat SSL/TLS Kedaluwarsa
1. Uji pembaruan sertifikat Let's Encrypt: `sudo certbot renew --dry-run`.
2. Jika berhasil, jalankan pembaruan paksa: `sudo certbot renew --force-renewal`.
3. Reload konfigurasi web server: `sudo systemctl reload nginx`.

---

## 7. Manajemen Autentikasi Dua Faktor (2FA), Rotasi `APP_KEY`, & Kebijakan Cache

### 7.1 Kebijakan Kewajiban 2FA dan Variabel `AUTH_REQUIRE_ADMIN_MFA`
- Autentikasi dua faktor berbasis aplikasi TOTP (`AppAuthentication` dengan `recoverable()` dan `codeWindow(2)`) **wajib** untuk peran **Admin Pusat (`super_admin`)** dan **Admin kantor (`branch_admin`)**, serta **opsional** untuk **Petugas Layanan (`officer`)**.
- Penegakan dilakukan melalui middleware `EnsureAdminMultiFactorAuthentication` pada seluruh rute panel admin Filament **dan** rute ekspor statistik `/admin/laporan/agregat-csv`.
- Variabel lingkungan `AUTH_REQUIRE_ADMIN_MFA` bernilai bawaan `true`. Nilai `false` **hanya berlaku** pada lingkungan `local` dan `testing`; pada `production` atau lingkungan selain `local`/`testing`, kewajiban 2FA admin selalu aktif.

### 7.2 Prosedur Pemulihan Akun 2FA
1. **Pemulihan Mandiri (Kode Pemulihan Darurat):**
   - Saat ponsel atau aplikasi authenticator tidak dapat diakses, staf dapat memilih tautan **"Gunakan kode pemulihan darurat"** pada halaman tantangan 2FA.
   - Setiap kode pemulihan hanya dapat digunakan **satu kali** (dihapus secara atomik melalui *cache lock* dan transaksi basis data begitu berhasil diverifikasi).
   - Setelah berhasil masuk, segera perbarui perangkat authenticator atau buat ulang kode pemulihan melalui halaman Profil.
2. **Pemulihan Darurat oleh Operator Server (`admin:reset-2fa`):**
   - Apabila perangkat authenticator hilang **dan** seluruh kode pemulihan tidak tersedia, operator server (dengan persetujuan verifikasi identitas resmi) menjalankan:
     ```bash
     sudo -u jr-portal php artisan admin:reset-2fa
     ```
   - Perintah meminta alamat email dan konfirmasi interaktif sebelum menghapus `app_authentication_secret` dan `app_authentication_recovery_codes`, menghapus seluruh sesi aktif pengguna pada tabel `sessions`, merotasi `remember_token`, serta mencatat log audit `auth.2fa_reset_cli` tanpa menyimpan data pribadi atau rahasia 2FA.
   - Pada proses masuk berikutnya, akun admin otomatis diarahkan ke halaman pengaturan 2FA wajib untuk mendaftarkan perangkat baru beserta kode pemulihan baru.
3. **Akun Lama yang Mengaktifkan 2FA Tanpa Kode Pemulihan:**
   - Jika terdapat akun yang sebelumnya mengaktifkan 2FA opsional sebelum fitur `recoverable()` diaktifkan (memiliki secret tanpa kode pemulihan), pemegang akun cukup membuka halaman **Profil** dan memilih aksi **Regenerate recovery codes**, atau operator dapat menjalankan `php artisan admin:reset-2fa` agar pemegang akun melakukan pendaftaran ulang secara lengkap.

### 7.3 Dampak Rotasi `APP_KEY` terhadap 2FA & Data Terenkripsi
- Kolom `users.app_authentication_secret` (`encrypted`) dan `users.app_authentication_recovery_codes` (`encrypted:array`), bersama seluruh kolom PII pada tabel konsultasi, dienkripsi di tingkat aplikasi menggunakan `APP_KEY`.
- **Dampak jika `APP_KEY` diganti langsung tanpa kunci sebelumnya:** seluruh secret TOTP, kode pemulihan, dan data PII terenkripsi **tidak dapat didekripsi** (`DecryptException`), sehingga seluruh akun ber-2FA gagal login.
- **Prosedur rotasi aman:**
  1. Selalu pindahkan nilai `APP_KEY` lama ke variabel `APP_PREVIOUS_KEYS` (daftar kunci lama dipisahkan koma) agar Laravel tetap dapat mendekripsi data yang dienkripsi dengan kunci sebelumnya.
  2. Lakukan enkripsi ulang (*re-encryption*) secara terencana terhadap data aktif sebelum mencabut kunci lama dari `APP_PREVIOUS_KEYS`.
  3. Jika kunci lama hilang secara permanen, akun admin harus dipulihkan akses 2FA-nya menggunakan `php artisan admin:reset-2fa` setelah penggantian kunci.

### 7.4 Kebijakan Cache: Pertahankan `CACHE_STORE=database` & Larangan Cache Berbasis Sesi
- Aplikasi **wajib mempertahankan `CACHE_STORE=database`** (atau penyimpanan bersama yang mendukung *atomic lock* seperti Redis) pada lingkungan produksi dan staging.
- **DILARANG menggunakan cache berbasis sesi, memori per-proses, `array`, atau `null`** untuk layanan produksi, karena tiga mekanisme keamanan 2FA Filament bergantung pada cache bersama lintas request dan lintas worker:
  1. **Proteksi *replay* kode TOTP (`AppAuthentication::verifyCode`):** mencatat *time-step* terakhir yang diterima per secret agar kode 6 digit yang sama (atau lebih lama) tidak bisa dipakai ulang dalam jendela waktu `codeWindow(2)`.
  2. **Kunci atomik (*cache lock*) kode pemulihan (`AppAuthentication::verifyRecoveryCode`):** mencegah *race condition* penggunaan ganda kode pemulihan pada permintaan konkuren.
  3. **Pembatasan percobaan gagal (*rate limiting* `MultiFactorChallenge`):** memblokir percobaan verifikasi ke-6 secara konsisten lintas sesi dan lintas worker.
