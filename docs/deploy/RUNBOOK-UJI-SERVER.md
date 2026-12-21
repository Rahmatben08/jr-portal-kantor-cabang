# Runbook Uji Kinerja Server Produksi (`docs/deploy/RUNBOOK-UJI-SERVER.md`)

Panduan ini digunakan untuk mengisi tabel kosong **"Uji Server Produksi (VPS Nginx + PHP-FPM)"** pada [docs/evidence/performance/README.md](../evidence/performance/README.md) dan [docs/evidence/lighthouse-summary.md](../evidence/lighthouse-summary.md).

## A. Langkah di Server VPS (Kueri DB & Spesifikasi)
1. **Catat spesifikasi perangkat keras dan perangkat lunak server:**
   ```bash
   lscpu | head -n 20
   free -h
   php -v
   php -r "var_export(opcache_get_status(false)['opcache_enabled'] ?? false);"
   psql --version
   nginx -v
   ```
2. **Buat basis data sementara `portal_perf` (JANGAN menyentuh database demo/produksi):**
   ```bash
   sudo -u postgres createdb -O jr_user portal_perf
   sudo -u postgres psql -d portal_perf -c "CREATE EXTENSION IF NOT EXISTS pg_trgm; CREATE EXTENSION IF NOT EXISTS unaccent;"
   DB_DATABASE=portal_perf php artisan migrate --force
   ```
3. **Jalankan benchmark kueri realistis (`500`, `2.000`, `5.000` baris):**
   ```bash
   php scripts/evidence/db-query-benchmark-realistic.php 10 portal_perf
   ```
4. **Hapus basis data sementara setelah selesai:**
   ```bash
   sudo -u postgres dropdb portal_perf
   ```

## B. Langkah dari Laptop Penguji (Terhadap `BASE_URL` VPS)
Pastikan seluruh skrip hanya melakukan `GET` dan tidak mengirim formulir ke database demo:
1. **Uji beban HTTP `GET /kantor?keyword=palembang` (`10`, `25`, `50` koneksi x `30` detik):**
   ```bash
   BASE_URL=https://demo-prototipe-ta.example.test node scripts/evidence/http-load-autocannon.mjs
   ```
2. **Uji hidrasi Livewire (`20` iterasi pada `/kantor`, pencarian tanpa kirim formulir):**
   ```bash
   BASE_URL=https://demo-prototipe-ta.example.test node scripts/evidence/playwright-hydration.mjs
   ```
3. **Audit Lighthouse (`3` kali per halaman untuk profil `mobile` dan `desktop`):**
   ```bash
   BASE_URL=https://demo-prototipe-ta.example.test node scripts/evidence/lighthouse-audit.mjs
   ```

## C. Pelabelan Hasil & Lokasi Berkas
- Beri label hasil pada laporan dan README sebagai: **`uji server produksi (VPS <CPU/RAM/OS>)`**.
- Simpan/perbarui ringkasan angka ke:
  - [docs/evidence/performance/README.md](../evidence/performance/README.md) (tabel `Uji Server Produksi`)
  - [docs/evidence/lighthouse-summary.md](../evidence/lighthouse-summary.md) (tabel `Uji Server Produksi`)
