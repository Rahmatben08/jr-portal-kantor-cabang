# ADR 0001: Pemilihan Stack Laravel 13, PostgreSQL, Livewire 4, Filament 5, dan Tailwind CSS 4

- **Status:** Disetujui
- **Tanggal:** 18 November 2026

## Konteks

Proyek ini membangun portal informasi profil kantor cabang, wizard panduan santunan berbasis aturan hukum, serta layanan konsultasi klaim santunan berbasis tiket dengan kontrol akses per kantor cabang dan perlindungan data pribadi (UU PDP). Sistem harus mudah dipelihara, cepat diakses melalui perangkat seluler (HP), mendukung pencarian kantor yang toleran terhadap salah ketik (*typo-tolerant*), dan memiliki panel administrasi multi-peran (`super_admin`, `branch_admin`, `officer`) yang dilengkapi jejak audit.

## Keputusan

Kami memutuskan untuk menggunakan arsitektur monolit modern berbasis:
1. **Backend & Kerangka Kerja Utama:** Laravel 13 (**PHP minimum 8.3+**; lingkungan pengembangan lokal menggunakan **PHP 8.5.4**) dengan pemisahan lapis `Action`, `Service`, `Model`, dan `Policy`.
   - **Catatan Kompatibilitas Versi PHP:** Meskipun lingkungan lokal menjalankan **PHP 8.5.4**, server *hosting* produksi nantinya kemungkinan menyediakan **PHP 8.3 atau 8.4**. Oleh karena itu, **dilarang menggunakan fitur atau sintaks khusus PHP 8.4/8.5** (tetap patuhi kompatibilitas PHP 8.3). Setelah penyedia *hosting* produksi ditentukan, versi target PHP wajib dikunci melalui `config.platform.php` di dalam `composer.json` agar Composer menolak paket yang membutuhkan versi PHP lebih tinggi dari server produksi.
2. **Basis Data Utama & Pengujian:** PostgreSQL (lingkungan pengembangan lokal menggunakan **PostgreSQL 18.3**) dengan ekstensi `pg_trgm` (pencarian kemiripan trigram) dan `unaccent` (pencarian tanpa aksen), serta tipe `timestamptz` dan `bigint`. Seluruh pengujian otomatis (Pest) dijalankan terhadap PostgreSQL (database khusus `jr_portal_testing`, bukan SQLite) agar fitur spesifik PostgreSQL teruji secara akurat.
   - **Catatan Kompatibilitas Versi PostgreSQL:** Meskipun lingkungan lokal menjalankan **PostgreSQL 18.3**, **hindari penggunaan fitur khusus PostgreSQL 18** (gunakan fitur standar yang kompatibel dengan PostgreSQL 15/16/17 LTS seperti `tsvector`, `pg_trgm`, `unaccent`, `jsonb`, `bigint`, `timestamptz`, dan `GENERATED ALWAYS AS ... STORED`) sampai penyedia layanan *hosting* produksi dipilih dan versi PostgreSQL di server produksi dipastikan.
3. **Antarmuka Portal Publik:** Laravel Blade + Livewire 4 + Alpine.js + Tailwind CSS 4. Halaman dirender di server (*Server-Side Rendering*) untuk menjaga kecepatan muat awal (LCP) dan kemudahan SEO, dengan interaktivitas ringan pada wizard dan pencarian direktori.
4. **Panel Administrasi:** Filament 5 di jalur `/admin` yang terintegrasi langsung dengan `Action` dan `Policy` Laravel.
5. **Penjaminan Kualitas:** Pest, Laravel Pint (`composer lint`), dan Larastan (`composer analyse`).

## Konsekuensi

### Positif
- Pencarian kantor yang salah ketik (misal `"surabya"`) dapat ditangani langsung oleh PostgreSQL (`tsvector` + `pg_trgm`) tanpa memerlukan layanan mesin pencari tambahan seperti Elasticsearch atau Meilisearch.
- Logika bisnis dan aturan otorisasi (`Policy`) hanya ditulis satu kali dan digunakan bersama oleh komponen publik Livewire maupun panel admin Filament.
- Enkripsi kolom sensitif (`encrypted` cast) dan antrean pengiriman email (`database` queue) langsung tersedia di dalam ekosistem inti Laravel.

### Negatif / Kompromi
- Membutuhkan server hosting yang menyediakan PostgreSQL beserta hak pembuatan ekstensi `pg_trgm` dan `unaccent` (tidak dapat menggunakan *shared hosting* yang hanya mendukung MySQL atau GitHub Pages).
- Kolom yang dienkripsi di tingkat aplikasi (`requester_name`, `requester_email`, `requester_phone`, `body`) tidak dapat dicari menggunakan operator `LIKE` di database, sehingga pencarian tiket dibatasi menggunakan `ticket_code`, kantor, status, dan rentang tanggal.
