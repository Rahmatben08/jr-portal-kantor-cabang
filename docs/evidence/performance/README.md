# Bukti Pengukuran Kinerja Pencarian Direktori Kantor (Tahap 6b & 6c)

- **Tanggal Pengukuran:** 2026-12-20
- **Basis Data Uji:** `jr_portal_perf` (5.000 baris sintetis; tidak menyentuh `jr_portal`)
- **Lingkungan:** Uji lokal (Windows, `php artisan serve` *single-worker*) — **bukan** Nginx + PHP-FPM.

## Spesifikasi Mesin & Perangkat Lunak

| Komponen | Nilai Terukur |
| :--- | :--- |
| Sistem Operasi | Microsoft Windows 11 Home Single Language |
| CPU | 13th Gen Intel(R) Core(TM) i5-13450HX |
| RAM | 23.71 GB |
| PHP | 8.5.4 (OPcache: nonaktif default pada 6b; diuji dengan `-d opcache.enable_cli=1` pada 6c) |
| PostgreSQL | PostgreSQL 18.3 (x86_64-windows, 64-bit) |
| Node.js / npm | v24.16.0 / 11.13.0 |
| Konfigurasi Aplikasi | `APP_ENV=production`, `APP_DEBUG=false`, aset terbuild (`npm run build`) |

## Metodologi

- **Cara memaksa mode `before`:** Mode `before_seq_scan` tidak menghapus indeks maupun mengubah `SET enable_*`, melainkan mengeksekusi kueri asli sebelum perbaikan (`similarity(unaccent(col), ?) > 0.3`). Karena `unaccent()` bersifat `STABLE` (bukan `IMMUTABLE`) dan `similarity() > x` bukan operator indeks GIN, planner PostgreSQL otomatis memilih `Seq Scan on offices` (terverifikasi pada seluruh `EXPLAIN`). Mode `after_gin_trgm` memakai `public.immutable_unaccent(lower(col)) % public.immutable_unaccent(?)` dengan `SET pg_trgm.similarity_threshold = 0.3`.
- **Jumlah pengulangan per pengukuran:** Benchmark kueri DB dijalankan **10 iterasi** per kombinasi mode/kata kunci/ukuran tabel (`500`, `2.000`, `5.000` baris); uji beban HTTP dijalankan **30 detik** per tingkat konkurensi (`10`/`25`/`50` koneksi pada 6b; `15 detik` untuk `1`/`5` koneksi OPcache pada 6c); pengukuran hidrasi Livewire dijalankan **20 iterasi** per skenario (`palembang`/`surabaya` bergantian).
- **Kondisi cache (hangat vs dingin):** Pengukuran DB dilakukan pada kondisi **cache hangat** (*warm cache*) setelah pengisian/pembaruan statistik `ANALYZE offices` dan pemanasan buffer bersama PostgreSQL, sehingga seluruh pembacaan halaman berasal dari memori (`Buffers: shared hit=...`, `read=0`).
- **Setelan PostgreSQL 18.3 penting (`jr_portal_perf`):** `shared_buffers = 128MB`, `work_mem = 4MB`, `effective_cache_size = 4GB`, `max_connections = 100`, `pg_trgm.similarity_threshold = 0.3`.
- **Spesifikasi perangkat keras:** Windows 11 Home Single Language, CPU 13th Gen Intel Core i5-13450HX, RAM 23.71 GB, PHP 8.5.4, PostgreSQL 18.3.

---

## 1. Diagnosis Tahap 6b vs Data Realistis Tahap 6c

### Mengapa Indeks Trigram Lebih Lambat pada Dataset Homogen 6b?
1. **Data sintetis 6b homogen:** Seluruh 5.000 baris memiliki pola `"Kantor Cabang Sintetis <Kota> <N> (Data Fiktif)"` (`uniq_city = 10`, hanya 10 kota). Trigram seperti `aba`, `ban`, `cab`, `kan`, `nto`, `tor`, `sin`, `fik`, `dat` muncul pada seluruh 5.000 baris (`row_count = 5000`).
2. **GIN mengembalikan 5.000/5.000 kandidat:** Pada `EXPLAIN (ANALYZE, BUFFERS, VERBOSE)` 6b (`last_analyze = 2026-12-20 01:56:28+00`), `Bitmap Index Scan on offices_name_immutable_unaccent_lower_trgm_idx` mengembalikan `rows=5000.00` (100% tabel), lalu `Bitmap Heap Scan` membaca seluruh 281 blok heap dan membuang `4.500` baris pada `Recheck Cond`.
3. **Dua kueri fuzzy per permintaan `GET /kantor`:** `DB::listen` menunjukkan `paginate(9)` menjalankan dua kueri berat pada `offices`: `select count(*) ...` (`552.46 ms` untuk `palembang`, `371.84 ms` untuk `palmbang`) dan `select * ... limit 9` (`354.72 ms` / `362.53 ms`), total `1.017,79 ms` (`9` kueri) dan `737,14 ms` (`8` kueri).

### Hasil 6b (Data Homogen 5.000 Baris, Disimpan Terpisah)
Data mentah: `docs/evidence/performance/db-query-benchmark.json`

| Mode | Kata Kunci | Iterasi | Min (ms) | Median (ms) | p95 (ms) | Max (ms) | Rencana Eksekusi |
| :--- | :--- | ---: | ---: | ---: | ---: | ---: | :--- |
| `before_seq_scan` | `palembang` | 10 | 222.789 | 241.875 | 252.335 | 252.704 | `Seq Scan on offices` |
| `before_seq_scan` | `palmbang` | 10 | 181.523 | 243.307 | 260.163 | 260.186 | `Seq Scan on offices` |
| `after_gin_trgm` | `palembang` | 10 | 270.915 | 377.398 | 437.167 | 437.910 | `Bitmap Heap Scan` (recheck 4.500 baris) |
| `after_gin_trgm` | `palmbang` | 10 | 308.400 | 331.412 | 361.387 | 371.745 | `Bitmap Heap Scan` (recheck 4.500 baris) |

### Hasil 6c (Data Realistis: 318 Kota/Kabupaten Unik, Nama & Alamat Bervariasi, Setelah `ANALYZE offices`)
Data mentah: `docs/evidence/performance/db-query-benchmark-realistic.json`

| Ukuran Baris | Mode | Kata Kunci | Min (ms) | Median (ms) | p95 (ms) | Max (ms) |
| ---: | :--- | :--- | ---: | ---: | ---: | ---: |
| **500** | `before_seq_scan` | `palembang` | 6.664 | 17.520 | 29.420 | 29.988 |
| **500** | `before_seq_scan` | `palmbang` | 17.917 | 24.857 | 29.845 | 30.604 |
| **500** | `after_gin_trgm` | `palembang` | 40.308 | 46.479 | 50.001 | 51.276 |
| **500** | `after_gin_trgm` | `palmbang` | 43.559 | 44.308 | 47.311 | 47.342 |
| **2.000** | `before_seq_scan` | `palembang` | 29.882 | 124.745 | 138.088 | 143.003 |
| **2.000** | `before_seq_scan` | `palmbang` | 115.708 | 123.590 | 127.402 | 127.569 |
| **2.000** | `after_gin_trgm` | `palembang` | 155.626 | 167.236 | 173.488 | 174.598 |
| **2.000** | `after_gin_trgm` | `palmbang` | 153.958 | 166.522 | 181.721 | 189.572 |
| **5.000** | `before_seq_scan` | `palembang` | 233.614 | 318.787 | 335.513 | 336.457 |
| **5.000** | `before_seq_scan` | `palmbang` | 295.892 | 306.086 | 324.758 | 325.158 |
| **5.000** | `after_gin_trgm` | `palembang` | **114.665** | **122.573** | **129.505** | **129.895** |
| **5.000** | `after_gin_trgm` | `palmbang` | **100.912** | **118.616** | **125.585** | **127.755** |

*Kesimpulan:* Pada `5.000` baris realistis, indeks trigram fungsional **~2,6x lebih cepat** (`318,787 ms` -> `122,573 ms` untuk `palembang`; `306,086 ms` -> `118,616 ms` untuk `palmbang`), sedangkan pada `500` dan `2.000` baris `Seq Scan` masih lebih cepat karena tabel berukuran kecil.

---

## 2. Uji Beban HTTP `GET /kantor?keyword=palembang`

### Uji Lokal 6b — **Tidak representatif: PHP built-in server Windows, satu pekerja, tanpa OPcache**
Data mentah: `docs/evidence/performance/http-load-autocannon.json`

| Koneksi | Durasi (d) | Runner | Req/detik | p50 (ms) | p90 (ms) | p97.5 (ms) | p99 (ms) | 2xx | Timeout | Error |
| ---: | ---: | :--- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| 10 | 30 | `node-http-fallback` | 0.56 | 14443.27 | 23432.64 | 26256.36 | 26697.90 | 22 | 0 | 0 |
| 25 | 30 | `node-http-fallback` | 0.18 | 39380.73 | 42976.55 | 43613.59 | 43740.99 | 8 | 17 | 0 |
| 50 | 30 | `node-http-fallback` | 0.00 | 0.00 | 0.00 | 0.00 | 0.00 | 0 | 50 | 0 |

### Uji Lokal 6c (OPcache Aktif: `opcache.enable_cli=1`) — **Indikatif, bukan Nginx/PHP-FPM**
Data mentah: `docs/evidence/performance/http-load-opcache-1-5.json`

| Koneksi | Durasi (d) | Runner | Req/detik | p50 (ms) | p95 (ms) | p99 (ms) | 2xx | Timeout | Error |
| ---: | ---: | :--- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| 1 | 15 | `node-http-opcache-single-worker` | 2.41 | 412.65 | 441.73 | 469.77 | 37 | 0 | 0 |
| 5 | 15 | `node-http-opcache-single-worker` | 2.40 | 2057.81 | 2262.70 | 2288.61 | 40 | 0 | 0 |

### Uji Server Produksi (VPS Nginx + PHP-FPM — Diisi Setelah VPS Siap)

| Koneksi | Durasi (d) | Runner | Req/detik | p50 (ms) | p90 (ms) | p97.5 (ms) | p99 (ms) | 2xx | Timeout | Error |
| ---: | ---: | :--- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| 10 | 30 | `autocannon` | | | | | | | | |
| 25 | 30 | `autocannon` | | | | | | | | |
| 50 | 30 | `autocannon` | | | | | | | | |

---

## 3. Pengukuran Hidrasi Livewire (`puppeteer-core` / Chromium)

**Titik Mulai & Berhenti Timer (`scripts/evidence/playwright-hydration.mjs`):**
- `t0 = performance.now()` dicatat **tepat setelah** `await page.type('#search-keyword', target.keyword, { delay: 10 })` selesai mengetik karakter terakhir (sehingga `t1 - t0` sudah mencakup masa tunggu `wire:model.live.debounce.300ms` selama `300 ms`).
- `t1 = performance.now()` dicatat **tepat saat** `page.waitForFunction(...)` mendeteksi teks kantor yang diharapkan muncul di `document.body.innerText`.

| Skenario (20 Iterasi, 5.000 Baris) | Total (termasuk debounce 300 ms) | Setelah Dikurangi Debounce (300 ms) | Berkas Bukti |
| :--- | :--- | :--- | :--- |
| **6b** (tanpa OPcache, data homogen) | Min `600.41 ms` · Median **`991.81 ms`** · p95 **`1337.55 ms`** · Max `1683.13 ms` | Min `300.41 ms` · Median **`691.81 ms`** · p95 **`1037.55 ms`** · Max `1383.13 ms` | `playwright-hydration.json` |
| **6c** (`opcache.enable_cli=1`, data realistis) *(indikatif, bukan Nginx/PHP-FPM)* | Min `564.24 ms` · Median **`648.93 ms`** · p95 **`748.16 ms`** · Max `801.46 ms` | Min `264.24 ms` · Median **`348.93 ms`** · p95 **`448.16 ms`** · Max `501.46 ms` | `playwright-hydration-opcache.json` |

### Mengapa `/livewire/update` Tidak Dibebani Langsung dengan `autocannon`
Endpoint `POST /livewire/update` memerlukan token CSRF sesi yang valid dan *snapshot checksum* Livewire yang ditandatangani secara kriptografis per komponen; mengirim payload statis berulang tanpa sesi browser menghasilkan `419 Page Expired` atau penolakan integritas snapshot (`CorruptComponentPayloadException`).

## 4. Pemeriksaan `wire:model.live`, Paginasi, dan N+1
- `resources/views/livewire/office-directory.blade.php` baris 33 menggunakan `wire:model.live.debounce.300ms="keyword"`.
- `app/Livewire/OfficeDirectory.php` membatasi hasil per halaman (`perPage: 9`) dan melakukan *eager loading* `->with(['parent', 'hours'])`.

## Cara Mengulang Pengukuran (Lokal atau VPS)

```bash
# 1. Benchmark DB data realistis (500, 2000, 5000 baris; default jr_portal_perf)
php scripts/evidence/db-query-benchmark-realistic.php 10 jr_portal_perf

# 2. Uji beban HTTP (ganti BASE_URL dengan URL VPS saat produksi)
BASE_URL=http://127.0.0.1:8030 node scripts/evidence/http-load-autocannon.mjs

# 3. Uji hidrasi Livewire 20x
BASE_URL=http://127.0.0.1:8030 node scripts/evidence/playwright-hydration.mjs
```
