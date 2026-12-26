# Checklist Sidang & Demo Prototipe (1 Halaman)

- **Aplikasi:** Portal Informasi Kantor Cabang & Layanan Konsultasi Klaim Santunan *(prototipe penelitian akademik, bukan situs resmi PT Jasa Raharja)*
- **Tag Rilis:** `v1.0.3-sidang` (cadangan kode & riwayat Git ada di `../backups-jr-portal/`)
- **Catatan:** Jangan menyimpan atau menayangkan kata sandi, `APP_KEY`, QR/secret 2FA, maupun kode pemulihan di layar presentasi.

---

## 1. Urutan Menyalakan Demo (Cloudflare Quick Tunnel)
1. Pastikan laptop terhubung ke internet dan **PostgreSQL** sudah berjalan (`127.0.0.1:5432`).
2. Buka PowerShell di folder repositori, lalu jalankan (opsional bila ingin mereset 12 tiket contoh):
   ```powershell
   php artisan demo:reset --base-date=2026-12-20 --force
   ```
3. Jalankan skrip demo (tidak mengubah `.env`; otomatis membersihkan `config:cache`, menyalakan `serve`, `schedule:work`, `queue:work`, dan `cloudflared`):
   ```powershell
   powershell -ExecutionPolicy Bypass -File .\scripts\demo-tunnel.ps1
   ```
   *(Jika `cloudflared` belum terpasang, jalankan `winget install --id Cloudflare.cloudflared`, lalu buka ulang PowerShell.)*
4. Salin URL `https://<acak>.trycloudflare.com` yang muncul di layar, lalu buka di browser.
5. Setelah sidang selesai, tekan **`Ctrl+C`** di jendela PowerShell tersebut agar seluruh proses berhenti bersih.

---

## 2. Akun Demo per Peran (Tanpa Kata Sandi)
*Seluruh kata sandi berasal dari `DEMO_PASSWORD` di `.env` lokal pengembang (jangan ditampilkan di slide/rekaman). Akun lama `@jasaraharja.co.id` dinonaktifkan sebelum demo publik.*

| Peran | Email | 2FA (TOTP) | Lingkup Akses |
| :--- | :--- | :--- | :--- |
| **`super_admin`** | `superadmin.demo@example.test` | **Wajib** | Nasional (dasbor, semua kantor/tiket, audit log, CSV agregat) |
| **`branch_admin`** | `admin.cabang.demo@example.test` | **Wajib** | Kantor Cabang Simulasi Palembang *(Data Fiktif)* + CRUD kantor & CSV agregat |
| **`officer`** | `petugas.demo@example.test` | Opsional | Kotak masuk & balasan tiket Kantor Palembang (tanpa CRUD kantor/CSV) |

---

## 3. Alur Demo Singkat (5 Menit)
1. **Menit 0–1 — Beranda & Penafian:** Tunjukkan banner *"Prototipe penelitian, bukan situs resmi PT Jasa Raharja"*, navigasi utama, serta tampilan mobile (`390 px`) / desktop (`1280 px`).
2. **Menit 1–2 — Direktori & Salah Ketik (`/kantor`):** Ketik `palmbang` (salah ketik disengaja) -> hasil menampilkan kantor Palembang berlabel `(Data Fiktif)` beserta jam layanan.
3. **Menit 2–3 — Wizard Santunan (`/panduan-santunan`):** Pilih *luka-luka* -> *kecelakaan lalu lintas jalan* -> tunjukkan plafon, daftar dokumen, batas `6 bulan`, dan lencana terverifikasi JDIH (`PMK 15/16` & `PP 17/18`). Buka `/dasar-hukum` singkat untuk menunjukkan catatan netral pada `UU 33/34`.
4. **Menit 3–4 — Konsultasi & Lacak (`/konsultasi` -> `/konsultasi/lacak`):** Coba masukkan NIK dummy 16 digit (ditolak `PiiGuard`), lalu kirim pertanyaan fiktif -> tunjukkan **PIN sekali tampil** (`no-store`) -> lacak kembali tiket tersebut.
5. **Menit 4–5 — Panel Admin (`/admin/login`):** Masuk sebagai `officer` (langsung) atau `admin` (tantangan 2FA TOTP) -> tunjukkan kotak masuk bebas PII, catatan internal tersembunyi dari pemohon, dasbor agregat, dan pratinjau ekspor CSV bebas PII.

---

## 4. Rencana Cadangan Bila Internet Mati (Mode Lokal)
Jalankan aplikasi secara lokal tanpa Cloudflare Tunnel memakai variabel lingkungan lokal (`SESSION_SECURE_COOKIE=false` hanya di env proses):
```powershell
$env:APP_ENV = 'local'
$env:APP_DEBUG = 'false'
$env:APP_URL = 'http://127.0.0.1:8000'
$env:SESSION_SECURE_COOKIE = 'false'
$env:APP_ALLOW_INDEXING = 'false'
php artisan config:clear
php -d opcache.enable_cli=1 artisan serve --host=127.0.0.1 --port=8000 --no-reload
```
Buka **`http://127.0.0.1:8000`** di browser. Seluruh fitur portal publik dan panel admin (termasuk 2FA dengan aplikasi authenticator luring di ponsel) tetap berjalan penuh tanpa internet.
