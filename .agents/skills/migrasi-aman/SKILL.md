---
name: migrasi-aman
description: Ubah skema database PostgreSQL dengan aman sesuai aturan proyek
---

# Workflow: Ubah Skema Database dengan Aman (`/migrasi-aman`)

Ikuti langkah-langkah berikut setiap kali ada perubahan skema database:

1. **Klarifikasi Kebutuhan:**
   - Tanyakan atau pastikan: perubahan apa yang dilakukan, tabel mana yang terdampak, dan apakah data lama harus dipertahankan.

2. **Perencanaan (Planning Mode):**
   - Tulis *implementation plan* secara rinci dan tunggu persetujuan pengguna sebelum mengeksekusi.

3. **Pembuatan Migrasi Baru:**
   - Buat file migrasi **BARU** (dilarang keras mengedit migrasi yang sudah ada di branch `main`) lengkap dengan metode `down()` yang membalik perubahan secara aman.

4. **Sinkronisasi Artefak Kode & Dokumen:**
   - Perbarui Model (`$fillable`, `casts`, relasi), Factory, Seeder, Policy, serta bagian 9 di `docs/00-rancangan-sistem.md` bila skema berubah.

5. **Pengujian Otomatis:**
   - Tambahkan atau perbarui pengujian Pest untuk constraint dan perilaku baru.
   - Uji `php artisan migrate`, `php artisan migrate:rollback --step=1`, dan `php artisan migrate` kembali di PostgreSQL.

6. **Usulan Commit:**
   - Usulkan pesan commit dengan format `feat(db): <ringkasan perubahan>`.
