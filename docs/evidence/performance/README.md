# Bukti Pengukuran Kinerja Pencarian Direktori Kantor (Tahap 6b)

- **Tanggal Pengukuran:** 2026-12-20
- **Basis Data Uji:** `jr_portal_perf` (5.000 baris kantor sintetis berlabel `(Data Fiktif)` pada 10 kota)
- **Lingkungan:** Uji lokal (Windows, `php artisan serve` *single-worker*) — **bukan** Nginx + PHP-FPM. Angka konkurensi tinggi bersifat indikatif karena server bawaan PHP di Windows tidak mendukung `PHP_CLI_SERVER_WORKERS`.

## Spesifikasi Mesin & Perangkat Lunak

| Komponen | Nilai Terukur |
| :--- | :--- |
| Sistem Operasi | Microsoft Windows 11 Home Single Language |
| CPU | 13th Gen Intel(R) Core(TM) i5-13450HX |
| RAM | 23.71 GB |
| PHP | 8.5.4 |
| OPcache | Nonaktif pada CLI/server lokal (`disabled/cli`) |
| PostgreSQL | PostgreSQL 18.3 (x86_64-windows, 64-bit) |
| Node.js / npm | v24.16.0 / 11.13.0 |
| Konfigurasi Aplikasi | `APP_ENV=production`, `APP_DEBUG=false`, aset terbuild (`npm run build`) |

## 1. Diagnosis & Perbaikan Indeks Trigram Fungsional (`offices`)

### Sebelum Perbaikan
Query `App\Services\OfficeSearch` memakai `similarity(unaccent(name), ?) > 0.3` (tanpa operator `%` dan memakai `unaccent()` yang `STABLE`, bukan `IMMUTABLE`), sehingga PostgreSQL tidak dapat memakai indeks `gin_trgm_ops` lama dan jatuh ke `Seq Scan on offices`:
- `500` baris: `Seq Scan` (`palembang`: `27.836 ms`, `palmbang`: `20.394 ms`)
- `2.000` baris: `Seq Scan` (`palembang`: `107.325 ms`, `palmbang`: `91.851 ms`)
- `5.000` baris: `Seq Scan` (`palembang`: `290.450 ms`, `palmbang`: `266.945 ms`)

### Sesudah Perbaikan
Migrasi `2026_12_20_000001_add_functional_trigram_indexes_to_offices_table.php` menambahkan fungsi `public.immutable_unaccent(text)` dan tiga indeks fungsional `GIN gin_trgm_ops` pada `public.immutable_unaccent(lower(name|city|address))`. Query `OfficeSearch` diselaraskan memakai operator `%` dan `pg_trgm.similarity_threshold = 0.3`.
Hasil `EXPLAIN (ANALYZE, BUFFERS)` pada `5.000` baris menunjukkan planner beralih ke `BitmapOr` -> `Bitmap Index Scan` (`offices_search_vector_idx` + ketiga indeks `offices_*_immutable_unaccent_lower_trgm_idx`) -> `Bitmap Heap Scan on offices`.

| Mode | Kata Kunci | Iterasi | Min (ms) | Median (ms) | p95 (ms) | Max (ms) | Rencana Eksekusi Utama |
| :--- | :--- | ---: | ---: | ---: | ---: | ---: | :--- |
| `before_seq_scan` | `palembang` | 10 | 222.789 | 241.875 | 252.335 | 252.704 | `Seq Scan on offices` |
| `before_seq_scan` | `palmbang` | 10 | 181.523 | 243.307 | 260.163 | 260.186 | `Seq Scan on offices` |
| `after_gin_trgm` | `palembang` | 10 | 270.915 | 377.398 | 437.167 | 437.910 | `Bitmap Heap Scan` (`Bitmap Index Scan` 4 indeks) |
| `after_gin_trgm` | `palmbang` | 10 | 308.400 | 331.412 | 361.387 | 371.745 | `Bitmap Heap Scan` (`Bitmap Index Scan` 4 indeks) |

*Catatan teknis:* Pada 5.000 baris sintetis yang seluruhnya berbagi prefiks `"Kantor Cabang Sintetis ..."`, indeks trigram tetap terpakai (`Bitmap Index Scan` dalam `1.973–2.378 ms`), namun fase `Bitmap Heap Scan` melakukan recheck `Rows Removed by Index Recheck: 4500` karena kemiripan trigram tinggi antardata sintetis. Data mentah tersimpan di `docs/evidence/performance/db-query-benchmark.json`.

## 2. Uji Beban HTTP `GET /kantor?keyword=palembang`

### Hasil Uji Lokal (Windows, `php artisan serve` single-worker)
Pada Windows + Node v24, `autocannon` mengembalikan `0` respons (`0` `2xx`, `0` error), sehingga skrip otomatis menjalankan `node-http-fallback` (pool koneksi konkuren Node `http.request` berdurasi 30 detik, timeout soket 45 detik):

| Koneksi | Durasi (d) | Runner | Req/detik | p50 (ms) | p90 (ms) | p97.5 (ms) | p99 (ms) | 2xx | Timeout | Error |
| ---: | ---: | :--- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| 10 | 30 | `node-http-fallback` | 0.56 | 14443.27 | 23432.64 | 26256.36 | 26697.90 | 22 | 0 | 0 |
| 25 | 30 | `node-http-fallback` | 0.18 | 39380.73 | 42976.55 | 43613.59 | 43740.99 | 8 | 17 | 0 |
| 50 | 30 | `node-http-fallback` | 0.00 | 0.00 | 0.00 | 0.00 | 0.00 | 0 | 50 | 0 |

*Catatan:* Penurunan tajam pada 25 dan 50 koneksi terjadi karena `php artisan serve` di Windows hanya memiliki **1 worker** tanpa OPcache; permintaan ke-2..N mengantre serial melebihi batas timeout 45 detik. Data mentah tersimpan di `docs/evidence/performance/http-load-autocannon.json`.

### Uji Server Produksi (VPS Nginx + PHP-FPM — Diisi Setelah VPS Siap)

| Koneksi | Durasi (d) | Runner | Req/detik | p50 (ms) | p90 (ms) | p97.5 (ms) | p99 (ms) | 2xx | Timeout | Error |
| ---: | ---: | :--- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| 10 | 30 | `autocannon` | | | | | | | | |
| 25 | 30 | `autocannon` | | | | | | | | |
| 50 | 30 | `autocannon` | | | | | | | | |

## 3. Pengukuran Hidrasi Livewire (`puppeteer-core` / Chromium)

Pengukuran dilakukan pada `GET /kantor` dari ketikan karakter terakhir (`palembang` / `surabaya` bergantian, 20 iterasi) hingga teks hasil yang diharapkan tampil di DOM (termasuk `debounce` 300 ms dan round-trip Livewire):

| Metrik | Uji Lokal (Windows, `php artisan serve`) | Uji Server Produksi (VPS — Diisi Setelah Siap) |
| :--- | ---: | :--- |
| Iterasi | 20 | |
| Minimum | 600.41 ms | |
| **Median** | **991.81 ms** | |
| **p95** | **1337.55 ms** | |
| Maksimum | 1683.13 ms | |

Target `< 1 detik` tercapai pada nilai median (`991.81 ms`), sedangkan `p95` berada pada `1337.55 ms` (di atas 1 detik). Data mentah tersimpan di `docs/evidence/performance/playwright-hydration.json`.

### Mengapa `/livewire/update` Tidak Dibebani Langsung dengan `autocannon`
Endpoint `POST /livewire/update` memerlukan token CSRF sesi yang valid dan *snapshot checksum* Livewire yang ditandatangani secara kriptografis per komponen; mengirim payload statis berulang tanpa sesi browser menghasilkan `419 Page Expired` atau penolakan integritas snapshot (`CorruptComponentPayloadException`), sehingga tidak merepresentasikan beban nyata pengguna. Oleh karena itu, beban HTTP diuji pada `GET /kantor?keyword=...`, sedangkan pembaruan DOM Livewire diukur melalui browser nyata (`playwright-hydration.mjs`).

## 4. Pemeriksaan `wire:model.live`, Paginasi, dan N+1
- `resources/views/livewire/office-directory.blade.php` baris 33 sudah menggunakan `wire:model.live.debounce.300ms="keyword"` (debounce 300 ms aktif).
- `app/Livewire/OfficeDirectory.php` membatasi hasil per halaman (`perPage: 9`) dan melakukan *eager loading* `->with(['parent', 'hours'])`, sehingga tidak ditemukan kueri N+1 maupun batas hasil yang terlewat.

## Cara Mengulang Pengukuran (Lokal atau VPS)

```bash
# 1. Benchmark DB (opsional: BASE_DB via argumen kedua, default jr_portal_perf)
php scripts/evidence/db-query-benchmark.php 10 jr_portal_perf

# 2. Uji beban HTTP (ganti BASE_URL dengan URL VPS saat produksi)
BASE_URL=http://127.0.0.1:8029 node scripts/evidence/http-load-autocannon.mjs

# 3. Uji hidrasi Livewire 20x
BASE_URL=http://127.0.0.1:8029 node scripts/evidence/playwright-hydration.mjs
```
