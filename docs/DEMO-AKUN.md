# Akun Demo Simulasi (Non-Produksi)

Berkas ini mencantumkan akun demo yang dibuat oleh `DemoSeeder` / `php artisan demo:reset`.  
**Catatan:** Kata sandi tidak pernah disimpan di repositori; nilainya dibaca dari variabel lingkungan `DEMO_PASSWORD` (minimal 12 karakter) saat menjalankan seeder.

## Daftar Akun Demo

| Email | Peran (`role`) | Lingkup Kantor |
| :--- | :--- | :--- |
| `superadmin.demo@example.test` | `super_admin` | Seluruh kantor (nasional) |
| `admin.cabang.demo@example.test` | `branch_admin` | Kantor Cabang Simulasi Palembang (Data Fiktif) |
| `petugas.demo@example.test` | `officer` | Kantor Cabang Simulasi Palembang (Data Fiktif) |

## Petunjuk Enrol 2FA (TOTP)
1. Akun `super_admin` dan `branch_admin` **wajib** mengaktifkan autentikasi dua faktor (2FA) TOTP saat login pertama kali ke `/admin`.
2. Pindai kode QR pada halaman penyiapan 2FA menggunakan Google Authenticator / Microsoft Authenticator, lalu simpan kode pemulihan (*recovery codes*).
3. Khusus lingkungan **non-production** (misalnya pengambilan tangkapan layar otomatis Tahap 6), variabel lingkungan `DEMO_TOTP_SECRET` dapat diisi Base32 secret agar `DemoSeeder` mendaftarkan TOTP kedua akun admin tersebut secara otomatis. Di lingkungan `production`, `DEMO_TOTP_SECRET` diabaikan.
4. **Cara memasukkan `DEMO_TOTP_SECRET` secara manual ke aplikasi authenticator:**
   - Buka Google Authenticator / Microsoft Authenticator -> pilih **Tambah akun (`+`)** -> **Masukkan kunci penyiapan (*Enter a setup key*)**.
   - **Nama akun:** misalnya `Portal JR Demo (superadmin.demo@example.test)`.
   - **Kunci (*Key / Secret*):** salin persis nilai Base32 dari `DEMO_TOTP_SECRET` di `.env` (tanpa spasi).
   - **Jenis kunci:** pilih **Berdasarkan waktu (*Time-based* / TOTP)**, 6 digit, interval 30 detik.
5. Akun `officer` (`petugas.demo@example.test`) boleh masuk tanpa 2FA (opsional).
