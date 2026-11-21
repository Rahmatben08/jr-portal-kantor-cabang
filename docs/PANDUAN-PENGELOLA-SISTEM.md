# Panduan Pengelola Sistem & Tim DevOps (System Operator)

- **Sistem:** Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)
- **Peran Target:** DevOps Engineer, System Administrator, Database Administrator (DBA)
- **Tujuan Dokumen:** Panduan teknis pemeliharaan server, pengelolaan environment, antrean worker, scheduler, backup, pemantauan kesehatan aplikasi, dan penanganan insiden darurat.

---

## 1. Arsitektur Tumpukan Layanan (*Service Stack*)

- **Runtime:** PHP 8.2-FPM (Pool khusus pengguna `jr-portal`, grup `www-data`).
- **Web Server:** Nginx 1.24+ (Reverse Proxy, SSL Termination, HTTP/2, Static Cache).
- **Basis Data:** PostgreSQL 16/17/18 Lokal (Port 5432, Ekstensi: `pg_trgm`, `unaccent`).
- **Background Processes:**
  - Antrean Pekerjaan: Systemd `jr-queue-worker.service` (`php artisan queue:work`).
  - Penjadwal Berkala: Systemd `jr-scheduler.timer` (`php artisan schedule:run` tiap menit).
- **Penyimpanan Berkas:** Local Storage `/var/www/jr-portal/storage/app/public` terhubung ke `/public/storage`.

---

## 2. Manajemen Berkas Lingkungan (`.env`)

Berkas `.env` di server produksi wajib dilindungi dengan izin akses `chmod 600` milik user `jr-portal`:

```env
APP_NAME="Portal Kantor Cabang Jasa Raharja"
APP_ENV=production
APP_KEY=base64:... (Wajib di-generate unik di server produksi)
APP_DEBUG=false
APP_URL=https://portal-cabang.jasaraharja.co.id

LOG_CHANNEL=daily
LOG_LEVEL=warning

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=jr_portal
DB_USERNAME=jr_user
DB_PASSWORD="KATA_SANDI_DATABASE_DIRAHASIAKAN"

QUEUE_CONNECTION=database
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_SECURE_COOKIE=true

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io (atau SMTP resmi korporat)
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="layanan@jasaraharja.co.id"
MAIL_FROM_NAME="Layanan Konsultasi Jasa Raharja"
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
sudo -u jr-portal php artisan admin:create "Nama Admin" admin@jasaraharja.co.id "KataSandiKuatMinimal12Karakter"

# 4. Restart antrean worker pasca deployment
sudo -u jr-portal php artisan queue:restart

# 5. Jalankan manual pemindaian SLA santunan (dry-run)
sudo -u jr-portal php artisan consultations:flag-sla --dry-run

# 6. Jalankan manual penutupan tiket diam 7 hari (dry-run)
sudo -u jr-portal php artisan consultations:close-stale --dry-run

# 7. Jalankan manual anonimisasi retensi data UU PDP (dry-run)
sudo -u jr-portal php artisan consultations:anonymize --dry-run

# 8. Anonimkan satu tiket tertentu atas permintaan warga (Right to Erasure)
sudo -u jr-portal php artisan consultations:anonymize-one KS-20261121-ABCD
```

---

## 4. Pemantauan Kesehatan Sistem (*Healthcheck & Monitoring*)

1. **Endpoint Healthcheck `/up`:**
   - Digunakan oleh load balancer, uptime monitor (misal UptimeRobot, Nagios, Datadog), atau CI/CD deployment.
   - Mengembalikan respon `HTTP 200 OK` jika framework Laravel dan konektivitas dasar berfungsi normal.
   - Pengecekan via terminal: `curl -I https://portal-cabang.jasaraharja.co.id/up`.
2. **Endpoint Audit Kepatuhan Privasi `/cek-privasi`:**
   - Memverifikasi secara langsung di basis data bahwa tidak ada kolom data kependudukan terlarang (NIK, KK) dan seluruh atribut PII terenkripsi aman.
   - Pengecekan via terminal: `curl -s https://portal-cabang.jasaraharja.co.id/cek-privasi | jq .`.

---

## 5. Pemeliharaan Log & Rotasi Log Sistem

1. **Log Aplikasi Laravel:**
   - Berada di `/var/www/jr-portal/storage/logs/laravel-YYYY-MM-DD.log`.
   - Terkonfigurasi saluran harian (*daily*) dengan retensi otomatis 14 hari.
2. **Log Nginx & PHP-FPM:**
   - `/var/log/nginx/jr-portal-access.log` dan `/var/log/nginx/jr-portal-error.log`.
   - `/var/log/php8.2-fpm-jr-portal.log`.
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
