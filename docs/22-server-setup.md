# Runbook Penyiapan Server Produksi & Konfigurasi Nginx/Systemd (BL-8.1)

- **Judul Proyek:** Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)
- **Penyusun:** Ghali Rahmat Ben Bela
- **Kelas:** 5MIO, Program Studi D-IV Manajemen Informatika, Politeknik Negeri Sriwijaya
- **Tahun:** 2026
- **Sistem Operasi Target:** Ubuntu 24.04 LTS (Noble Numbat) / Ubuntu 22.04 LTS (Jammy Jellyfish)
- **Spesifikasi Minimum VPS:** 1–2 vCPU, **RAM minimal 2 GB** (disarankan tambah swap 1 GB bila 2 GB), disk 20 GB SSD
- **Dasar Kebutuhan:** `NFR-3` (Keamanan Infrastruktur), `NFR-5` (Keandalan Operasional & Pemeliharaan)

---

## 1. Ikhtisar Arsitektur Server

Arsitektur produksi dirancang untuk berjalan di atas satu server virtual privat (VPS) atau Dedicated Server dengan prinsip isolasi proses dan hak akses minimal:

```
[Pengunjung Publik / Staf Petugas]
              │
              ▼ HTTPS (Port 443)
[Firewall UFW (Hanya Port 22, 80, 443)]
              │
              ▼
[Web Server Nginx (Reverse Proxy & Static Cache)]
              │
              ▼ Unix Socket (/var/run/php/php8.3-fpm-jr-portal.sock)
[PHP 8.3-FPM (Pool Khusus Pengguna 'jr-portal')]
              │
              ▼ Localhost Socket (Port 5432)
[Basis Data PostgreSQL (Database: jr_portal)]
              ▲
              │
[Systemd Units: jr-queue-worker.service & jr-scheduler.timer]
```

---

## 2. Langkah Demi Langkah Penyiapan Server (Runbook)

### Langkah 1: Pembaruan Sistem & Pembuatan User Deployment Terisolasi

```bash
# 1. Update paket sistem
sudo apt update && sudo apt upgrade -y

# 2. Buat pengguna sistem terisolasi tanpa akses root (no sudo)
sudo adduser --system --group --home /var/www/jr-portal jr-portal
sudo usermod -aG www-data jr-portal
```

### Langkah 2: Pemasangan Paket Dependensi Dasar & PHP 8.3

```bash
# 1. Tambahkan repository PHP Ondrej Sury
sudo apt install -y software-properties-common curl git unzip ufw
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

# 2. Pasang PHP 8.3 dan ekstensi yang diwajibkan
sudo apt install -y php8.3-fpm php8.3-cli php8.3-pgsql php8.3-mbstring \
    php8.3-xml php8.3-curl php8.3-zip php8.3-bcmath php8.3-intl \
    php8.3-gd php8.3-opcache

# 3. Pasang Composer
curl -sS https://getcomposer.org/installer | sudo php -- --install-dir=/usr/local/bin --filename=composer

# 4. Pasang Node.js 22 LTS untuk build aset Vite
curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash -
sudo apt install -y nodejs
```

### Langkah 3: Pemasangan & Pengamanan PostgreSQL 15/16/17/18

```bash
# 1. Pasang PostgreSQL
sudo apt install -y postgresql postgresql-contrib

# 2. Buat database produksi dan user khusus (Ganti PASSWORD_AMAN_ANDA)
sudo -u postgres psql -c "CREATE USER jr_user WITH PASSWORD 'PASSWORD_AMAN_ANDA';"
sudo -u postgres psql -c "CREATE DATABASE jr_portal OWNER jr_user;"
sudo -u postgres psql -d jr_portal -c "CREATE EXTENSION IF NOT EXISTS pg_trgm;"
sudo -u postgres psql -d jr_portal -c "CREATE EXTENSION IF NOT EXISTS unaccent;"

# 3. Pastikan PostgreSQL hanya mendengarkan localhost (Port 5432 tertutup dari internet)
# Periksa /etc/postgresql/*/main/postgresql.conf: listen_addresses = 'localhost'
```

### Langkah 4: Konfigurasi Firewall UFW

```bash
# 1. Buka hanya port yang esensial
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow 22/tcp    # SSH
sudo ufw allow 80/tcp    # HTTP (Let's Encrypt renewal)
sudo ufw allow 443/tcp   # HTTPS
sudo ufw enable
```

### Langkah 5: Deployment Kode Sumber Aplikasi

```bash
# 1. Clone repository ke direktori target (disarankan memakai Deploy Key SSH read-only)
sudo git clone git@github.com:Rahmatben08/jr-portal-kantor-cabang.git /var/www/jr-portal

# 2. Set kepemilikan direktori
sudo chown -R jr-portal:www-data /var/www/jr-portal
sudo chmod -R 775 /var/www/jr-portal/storage /var/www/jr-portal/bootstrap/cache

# 3. Salin templat lingkungan produksi (.env.production.example)
cd /var/www/jr-portal
sudo -u jr-portal cp .env.production.example .env

# 4. Konfigurasi .env (diisi manual oleh administrator server; lihat Checklist .env Produksi di bawah):
# APP_ENV=production
# APP_DEBUG=false
# APP_TIMEZONE=UTC               # WAJIB UTC (perhitungan & tampilan eksplisit Asia/Jakarta; zona server bukan dasar perhitungan)
# DB_TIMEZONE=UTC                # WAJIB UTC agar sesi PostgreSQL konsisten lintas lingkungan
# APP_ALLOW_INDEXING=false       # WAJIB false agar prototipe tidak diindeks mesin pencari publik
# APP_SHOW_OFFICIAL_LOGO=false   # Set true setelah aset merek diunggah manual ke public/images/merek/ dan izin tercatat
# APP_URL=https://demo-prototipe-ta.example.test
# SESSION_SECURE_COOKIE=true     # WAJIB true di balik HTTPS
# MAIL_SCHEME=tls                # Gunakan MAIL_SCHEME (bukan MAIL_ENCRYPTION)
# QUEUE_CONNECTION=database      # Diproses oleh daemon jr-queue-worker.service
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=jr_portal
# DB_USERNAME=jr_user
# DB_PASSWORD=PASSWORD_AMAN_ANDA

# 5. Pasang dependensi dan kompilasi aset frontend
sudo -u jr-portal composer install --no-dev --optimize-autoloader
# Jalankan key:generate HANYA SEKALI saat instalasi awal.
# PERINGATAN: Kehilangan atau mengganti APP_KEY membuat data PII terenkripsi di database tidak dapat dibaca lagi!
sudo -u jr-portal php artisan key:generate
# Opsi A (build di server jika Node terpasang):
sudo -u jr-portal npm ci && sudo -u jr-portal npm run build
# Opsi B (tanpa Node di VPS): jalankan `npm run build` di laptop lalu salin folder `public/build/` ke server via rsync/scp.

# 6. Migrasi basis data dan seeder master netral (DatabaseSeeder tidak membuat akun admin/demo)
sudo -u jr-portal php artisan migrate --force
sudo -u jr-portal php artisan db:seed --force
# Impor data kantor cabang dari sumber CSV bawaan (database/data/offices_sample.csv)
# atau tentukan berkas CSV tersendiri melalui opsi --file=/path/ke/offices.csv.
# Catatan: Pada berkas bawaan database/data/offices_sample.csv, 7 dari 8 kantor sampel
# (seluruh baris selain kantor-pusat) berlabel "(Data Fiktif)" untuk keperluan simulasi/penelitian.
sudo -u jr-portal php artisan offices:import

# 7. Buat akun super admin perdana secara interaktif (tanpa argumen baris perintah)
# Perintah `portal:make-admin` (alias `admin:create`) meminta input interaktif:
#   - Nama lengkap administrator (minimal 3 karakter)
#   - Alamat email administrator (valid & unik)
#   - Kata sandi administrator (minimal 12 karakter, input tersembunyi sehingga tidak tercatat di bash_history)
sudo -u jr-portal php artisan portal:make-admin

# (Opsional UAT Demo di Production):
# Jika ingin mengisi data & akun demo di server demo:
# 1) Setel sementara ALLOW_DEMO_SEED=true dan DEMO_PASSWORD=<sandi_kuat_min_12_karakter> di .env
# 2) Jalankan: sudo -u jr-portal php artisan demo:reset --base-date=2026-12-20 --force
# 3) SEGERA kembalikan ALLOW_DEMO_SEED=false dan hapus DEMO_PASSWORD dari .env!
# Catatan: DEMO_TOTP_SECRET tidak berlaku di production; super_admin & branch_admin
# mendaftarkan 2FA sendiri saat login pertama, sedangkan penguji UAT dapat memakai akun officer demo (2FA opsional).

# 8. Optimasi cache produksi Laravel & Filament 5
sudo -u jr-portal php artisan optimize
sudo -u jr-portal php artisan filament:optimize
sudo -u jr-portal php artisan storage:link
```

#### Checklist `.env` Produksi

Sebelum membuka akses ke penguji UAT atau lingkungan produksi, pastikan variabel berikut terkonfigurasi dengan benar pada berkas `/var/www/jr-portal/.env`:

- `APP_ENV=production` — Mengaktifkan mode produksi Laravel dan kebijakan keamanan lingkungan non-lokal (termasuk kewajiban 2FA admin).
- `APP_DEBUG=false` — Mencegah kebocoran *stack trace* dan konfigurasi internal saat terjadi galat.
- `APP_URL=https://...` — Wajib menggunakan skema `https://` sesuai domain aktif agar tautan tanda terima, *sitemap*, dan aset terbentuk secara aman.
- `APP_SHOW_OFFICIAL_LOGO=false` (atau `true` pasca unggah manual aset) — Bawaan `false`; ubah menjadi `true` setelah berkas di `public/images/merek/` diunggah manual ke server dan izin pemakaian tercatat.
- `APP_ALLOW_INDEXING=false` — Wajib `false` agar rute `/robots.txt` mengembalikan `Disallow: /` dan mencegah pengindeksan mesin pencari publik.
- `SESSION_SECURE_COOKIE=true` — Memastikan cookie sesi dan token CSRF hanya dikirimkan melalui koneksi HTTPS terenkripsi.
- `MAIL_SCHEME` (bukan `MAIL_ENCRYPTION`) — Laravel 11/12/13 menggunakan variabel `MAIL_SCHEME` (mis. `tls`, `smtps`, atau `null`) pada konfigurasi `config/mail.php`, bukan `MAIL_ENCRYPTION`.
- `QUEUE_CONNECTION=database` & **Queue Worker Aktif** — Pengiriman email notifikasi tiket berjalan secara asinkron melalui tabel `jobs`; pastikan unit systemd `jr-queue-worker.service` (`php artisan queue:work`) aktif dan berjalan.

#### Unggah Aset Merek Manual ke `public/images/merek/` di Server

Karena repositori Git bersifat **publik**, direktori `public/images/merek/` dan `assets-mentah/` dikecualikan melalui `.gitignore` agar berkas logo resmi maupun foto gedung Kantor Pusat tidak tersimpan di repositori publik. Untuk menampilkan logo dan foto Kantor Pusat di server setelah izin tercatat, unggah berkas hasil optimasi secara manual ke server:

1. **Daftar Berkas dan Jalur Tujuan di Server:**
   - `/var/www/jr-portal/public/images/merek/jasa-raharja-logo.png` (Logo objek penelitian)
   - `/var/www/jr-portal/public/images/merek/foto/kantor-pusat-papan-nama-800.webp` (Foto papan nama Kantor Pusat, 800w)
   - `/var/www/jr-portal/public/images/merek/foto/kantor-pusat-papan-nama-400.webp` (Foto papan nama Kantor Pusat, 400w)
   - `/var/www/jr-portal/public/images/merek/foto/kantor-pusat-fasad-800.webp` (Foto fasad gedung Kantor Pusat, 800w — cadangan)
   - `/var/www/jr-portal/public/images/merek/foto/kantor-pusat-fasad-400.webp` (Foto fasad gedung Kantor Pusat, 400w — cadangan)
   - `/var/www/jr-portal/public/images/merek/foto/kantor-pusat-logo-dinding-800.webp` (Foto logo dinding Kantor Pusat, 800w — cadangan)
   - `/var/www/jr-portal/public/images/merek/foto/kantor-pusat-logo-dinding-400.webp` (Foto logo dinding Kantor Pusat, 400w — cadangan)

2. **Perintah Penyiapan Direktori dan Hak Akses di Server:**
   ```bash
   sudo -u jr-portal mkdir -p /var/www/jr-portal/public/images/merek/foto
   # Setelah menyalin berkas via scp/sftp ke direktori tersebut:
   sudo chown -R jr-portal:www-data /var/www/jr-portal/public/images/merek
   sudo chmod -R 755 /var/www/jr-portal/public/images/merek
   ```

3. **Aktivasi Saklar `.env`:**
   - Setel `APP_SHOW_OFFICIAL_LOGO=true` pada `/var/www/jr-portal/.env`, lalu jalankan `sudo -u jr-portal php artisan config:cache`.
   - **Peringatan:** Tanpa unggahan berkas di atas ke `public/images/merek/` (atau apabila `APP_SHOW_OFFICIAL_LOGO=false`), situs secara otomatis memakai emblem dan ilustrasi vektor netral tanpa menimbulkan tag `<img>` rusak.

### Langkah 6: Konfigurasi PHP-FPM Pool Khusus & OPcache

```bash
# 1. Salin konfigurasi pool
sudo cp /var/www/jr-portal/deploy/php-fpm-pool.conf /etc/php/8.3/fpm/pool.d/jr-portal.conf

# 2. Pastikan OPcache produksi aktif di /etc/php/8.3/fpm/conf.d/99-jr-opcache.ini:
#    opcache.enable=1
#    opcache.validate_timestamps=0
#    (Dengan validate_timestamps=0, WAJIB `sudo systemctl reload php8.3-fpm` setiap deploy!)

# 3. Restart layanan PHP-FPM
sudo systemctl restart php8.3-fpm
```

### Langkah 7: Konfigurasi Web Server Nginx & Pemasangan SSL Certbot

```bash
# 1. Pasang Nginx dan Certbot
sudo apt install -y nginx certbot python3-certbot-nginx

# 2. Salin template konfigurasi Nginx
sudo cp /var/www/jr-portal/deploy/nginx.conf /etc/nginx/sites-available/jr-portal.conf
sudo ln -s /etc/nginx/sites-available/jr-portal.conf /etc/nginx/sites-enabled/
sudo rm -f /etc/nginx/sites-enabled/default

# 3. Terbitkan sertifikat Let's Encrypt otomatis (gunakan domain netral demo, bukan domain resmi perusahaan)
sudo certbot --nginx -d demo-prototipe-ta.example.test

# 4. Uji konfigurasi sintaks dan reload Nginx
sudo nginx -t
sudo systemctl reload nginx
```

### Langkah 8: Konfigurasi Daemon Systemd untuk Antrean & Penjadwalan

```bash
# 1. Salin file service dan timer
sudo cp /var/www/jr-portal/deploy/systemd/jr-queue-worker.service /etc/systemd/system/
sudo cp /var/www/jr-portal/deploy/systemd/jr-scheduler.service /etc/systemd/system/
sudo cp /var/www/jr-portal/deploy/systemd/jr-scheduler.timer /etc/systemd/system/

# 2. Reload systemd dan aktifkan daemon
sudo systemctl daemon-reload

# 3. Aktifkan queue worker
sudo systemctl enable --now jr-queue-worker.service

# 4. Aktifkan scheduler timer
sudo systemctl enable --now jr-scheduler.timer

# 5. Periksa status layanan
sudo systemctl status jr-queue-worker.service
sudo systemctl status jr-scheduler.timer
```

---

## 3. Pemeliharaan Rutin & Perintah Cepat (*Quick Operations*)

| Tindakan Operasional | Perintah Bash di Server |
| :--- | :--- |
| **Lihat Log Antrean Worker** | `sudo journalctl -u jr-queue-worker.service -f` |
| **Restart Queue Worker Pasca Update** | `sudo systemctl restart jr-queue-worker.service` atau `php artisan queue:restart` |
| **Periksa Eksekusi Scheduler** | `sudo systemctl list-timers | grep jr-scheduler` dan `php artisan schedule:list` |
| **Periksa Pekerjaan Gagal (Queue)** | `php artisan queue:failed` |
| **Bersihkan Cache Aplikasi** | `sudo -u jr-portal php artisan optimize:clear && sudo -u jr-portal php artisan optimize` |
| **Cek Kesehatan Sistem** | `curl -i http://localhost/up` |

### Opsi Alternatif: Cron & Supervisor
Jika server menggunakan `cron` dan `supervisor` (sebagai alternatif *systemd* di atas):
- **Cron Scheduler** (`crontab -e` untuk user aplikasi):
  ```cron
  * * * * * cd /var/www/jr-portal && php artisan schedule:run >> /dev/null 2>&1
  ```
- **Supervisor Queue Worker:** Salin [deploy/supervisor-queue.conf](../deploy/supervisor-queue.conf) ke `/etc/supervisor/conf.d/jr-portal-worker.conf`, lalu jalankan:
  ```bash
  sudo supervisorctl reread && sudo supervisorctl update
  sudo supervisorctl status jr-portal-worker:*
  ```
- **Pemeriksaan Hidup Scheduler & Worker:**
  - Scheduler: jalankan `php artisan schedule:list` untuk memastikan seluruh tugas terdaftar, lalu periksa kunci cache `scheduler:heartbeat` (`php artisan tinker --execute="dump(cache('scheduler:heartbeat'))"`).
  - Queue Worker: jalankan `sudo supervisorctl status` (atau `sudo systemctl status jr-queue-worker.service`), cek antrean gagal via `php artisan queue:failed`, dan selalu jalankan `php artisan queue:restart` setelah setiap deploy.
- **Rotasi Log (`logrotate`):** Buat `/etc/logrotate.d/jr-portal`:
  ```text
  /var/www/jr-portal/storage/logs/*.log {
      daily
      missingok
      rotate 14
      compress
      delaycompress
      notifempty
      create 0640 jr-portal www-data
  }
  ```
- **Deploy Ulang & Pemeriksaan Pra-Terbang:**
  - Gunakan [deploy/deploy.sh](../deploy/deploy.sh) untuk pembaruan kode (`down` -> `git pull` -> `composer install --no-dev` -> `migrate --force` -> `optimize` + `filament:optimize` -> `queue:restart` -> `reload php8.3-fpm` -> `up` -> `portal:preflight`).
  - Jalankan `php artisan portal:preflight` dan `bash scripts/smoke.sh https://demo-prototipe-ta.example.test` untuk memastikan seluruh pemeriksaan `PASS` sebelum dibuka ke penguji.
