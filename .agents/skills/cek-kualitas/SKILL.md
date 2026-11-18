---
name: cek-kualitas
description: Periksa kualitas kode, aturan domain, privasi log, migrasi, dan aksesibilitas sebelum commit
---

# Workflow: Periksa Kualitas Sebelum Commit (`/cek-kualitas`)

Jalankan seluruh pemeriksaan berikut secara berurutan dan laporkan hasilnya secara jujur:

1. **Alat Kualitas Kode & Build:**
   - Jalankan `composer lint` (Laravel Pint)
   - Jalankan `composer test` (Pest di PostgreSQL)
   - Jalankan `composer analyse` (Larastan)
   - Jalankan `npm run build` (Vite + Tailwind CSS 4)

2. **Pencarian Kode Sisa Debugging:**
   - Cari sisa `TODO:`, `dd(`, `dump(`, `ray(`, dan `console.log` di folder `app/`, `resources/`, `routes/`, dan `database/`.

3. **Pemeriksaan Hardcode Nominal & Aturan Hukum:**
   - Cari nominal rupiah (`Rp`, angka jutaan) atau aturan batas waktu yang tertulis langsung (*hardcode*) di `resources/views/` dan `app/Livewire/`. Semua nominal dan aturan wajib berasal dari database.

4. **Pemeriksaan Frasa Terlarang:**
   - Cari frasa terlarang di `resources/views/`: `"Anda berhak"`, `"pasti disetujui"`, `"pasti cair"`.

5. **Pemeriksaan Kebocoran Data Pribadi di Log:**
   - Cari pemanggilan `Log::` atau `logger(` yang menulis `requester_name`, `requester_email`, `requester_phone`, `body`, atau PIN tiket.

6. **Verifikasi Migrasi Baru:**
   - Pastikan setiap migrasi baru memiliki metode `down()` yang benar, lalu jalankan `php artisan migrate:rollback --step=1` dan `php artisan migrate` untuk membuktikannya.

7. **Pemeriksaan Aksesibilitas Gambar:**
   - Pastikan seluruh elemen `<img>` di `resources/views/` memiliki atribut `alt`.

8. **Format Laporan Akhir:**
   Tampilkan hasil dalam tabel Markdown dengan kolom:
   `| Pemeriksaan | Status (Lulus/Gagal) | Catatan |`
