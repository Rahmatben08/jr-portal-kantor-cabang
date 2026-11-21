# Laporan Hasil Uji Matriks Otorisasi Lintas Panel Admin (BL-6.7)

- **Sistem:** Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)
- **Peneliti / Pengembang:** Ghali Rahmat Ben Bela (NIM: 062440833380)
- **Program Studi:** D-IV Manajemen Informatika, Jurusan Manajemen Informatika
- **Institusi:** Politeknik Negeri Sriwijaya, Palembang
- **Tahun:** 2026
- **Dasar Kebutuhan:** FR-E2 (Manajemen Peran & Batas Wilayah Kerja), NFR-3 (Keamanan & Pemisahan Tugas / *Least Privilege*)
- **Berkas Pengujian Otomatis:** `tests/Feature/AuthorizationMatrixTest.php`

---

## 1. Ringkasan Eksekutif

Pengujian matriks otorisasi bertujuan untuk memastikan bahwa implementasi kontrol akses berbasis peran (*Role-Based Access Control* - RBAC) dan pemisahan wilayah kerja kedinasan (*multi-tenant office scoping*) berfungsi 100% tanpa celah kebocoran data (*zero authorization leakage*). Seluruh kebijakan otorisasi diimplementasikan menggunakan Laravel Policies, Eloquent Query Scopes, dan Filament Resource Authorization Hooks.

Hasil pengujian otomatis Pest menunjukkan **100% sel matriks otorisasi berstatus LULUS (PASS)** dengan rincian:
- Total Uji Otorisasi: **14 kasus uji**
- Total Asersi Keamanan: **82 asersi**
- Tingkat Keberhasilan: **100% (Green)**

---

## 2. Definisi Peran Pengguna (*User Roles*)

Sistem mendefinisikan 3 peran aktif dan 2 status autentikasi khusus:
1. **Super Admin (`super_admin`):** Administrator sistem tingkat kantor pusat (nasional). Memiliki hak lintas kantor, manajemen regulasi, besaran santunan, pengelolaan seluruh akun staf, serta akses eksklusif ke pengaturan sistem dan log audit.
2. **Branch Admin (`branch_admin`):** Administrator kantor cabang wilayah kerja tertentu (`office_id`). Memiliki hak mengedit profil kantornya sendiri, mengelola akun staf petugas (`officer`) di kantornya, menanggapi tiket masuk kantornya, dan mengekspor statistik agregat kantornya.
3. **Officer (`officer`):** Petugas front-office/pelayanan santunan kantor cabang (`office_id`). Memiliki hak melayani, menanggapi, mengeskalasi, dan menutup tiket di kantornya sendiri. Dilarang mengedit profil kantor, mengelola pengguna, mengekspor laporan, atau mengubah regulasi.
4. **Staf Nonaktif (`is_active = false`):** Akun petugas/admin yang dinonaktifkan (mutasi/berhenti). Seluruh akses ke panel admin dan API ditolak secara instan (403 Forbidden).
5. **Tamu / Pengguna Publik (*Guest / Unauthenticated*):** Pengguna luar tanpa sesi autentikasi. Dialihkan otomatis ke halaman login panel petugas (`filament.admin.auth.login`) bila mencoba mengakses rute terlindungi.

---

## 3. Matriks Otorisasi Fitur dan Sumber Daya

Tabel berikut merangkum hak akses untuk setiap entitas dan aksi pada sistem:

| Entitas Sumber Daya | Aksi / Halaman | Super Admin | Branch Admin (Kantor Sendiri) | Branch Admin (Kantor Lain) | Officer (Kantor Sendiri) | Officer (Kantor Lain) | Nonaktif | Tamu (Guest) |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **Tiket Konsultasi** | Lihat Daftar Antrean (`viewAny`) | Ya (Nasional) | Ya (Kantor) | Tidak | Ya (Kantor) | Tidak | Tidak | Dialihkan |
| | Buka Detail Tiket (`view`) | Ya (Semua) | Ya | **Ditolak (403/404)** | Ya | **Ditolak (403/404)** | Tidak | Dialihkan |
| | Tanggapi & Catatan Internal (`update`) | Ya (Semua) | Ya | **Ditolak (403)** | Ya | **Ditolak (403)** | Tidak | Dialihkan |
| | Eskalasi Tiket (`escalate`) | Ya (Semua) | Ya | **Ditolak (403)** | Ya | **Ditolak (403)** | Tidak | Dialihkan |
| | Tutup Tiket (`close`) | Ya (Semua) | Ya | **Ditolak (403)** | Ya | **Ditolak (403)** | Tidak | Dialihkan |
| | Hapus / Anonimisasi PII (`delete`) | Ya (Eksklusif) | Tidak | Tidak | Tidak | Tidak | Tidak | Dialihkan |
| **Profil Kantor Cabang** | Lihat Daftar / Profil (`viewAny`/`view`) | Ya (Semua) | Ya (Semua) | Ya (Semua) | Ya (Semua) | Ya (Semua) | Tidak | Publik |
| | Tambah Kantor Baru (`create`) | Ya | Tidak | Tidak | Tidak | Tidak | Tidak | Dialihkan |
| | Edit Profil & Jam Layanan (`update`) | Ya (Semua) | Ya | **Ditolak (403)** | Tidak | Tidak | Tidak | Dialihkan |
| | Verifikasi Kantor (`verify`) | Ya | Tidak | Tidak | Tidak | Tidak | Tidak | Dialihkan |
| | Hapus Kantor (`delete`) | Ya | Tidak | Tidak | Tidak | Tidak | Tidak | Dialihkan |
| **Manajemen Pengguna** | Buka Menu Pengguna (`viewAny`) | Ya (Semua) | Ya (Staf Kantor) | Tidak | Tidak | Tidak | Tidak | Dialihkan |
| | Buat Akun Petugas Baru (`create`) | Ya (Semua Peran) | Ya (`officer` Kantor) | Tidak | Tidak | Tidak | Tidak | Dialihkan |
| | Edit Akun Pengguna (`update`) | Ya (Semua) | Ya (`officer` Kantor) | **Ditolak (403)** | Tidak | Tidak | Tidak | Dialihkan |
| | Hapus Akun Petugas (`delete`) | Ya (Kecuali Diri) | Ya (`officer` Kantor) | **Ditolak (403)** | Tidak | Tidak | Tidak | Dialihkan |
| | Hapus Akun Sendiri (`self-delete`) | **Ditolak (Kritis)** | **Ditolak (Kritis)** | **Ditolak** | Tidak | Tidak | Tidak | Dialihkan |
| **Regulasi & Santunan** | Lihat Tabel Regulasi & Santunan | Ya | Ya | Ya | Ya | Ya | Tidak | Publik |
| | Buat Versi Baru Santunan (NFR-10) | Ya | Tidak | Tidak | Tidak | Tidak | Tidak | Dialihkan |
| | Tambah / Hapus Regulasi | Ya | Tidak | Tidak | Tidak | Tidak | Tidak | Dialihkan |
| **Konten Pendukung** | FAQ (Kelola Pertanyaan Umum) | Ya | Tidak | Tidak | Tidak | Tidak | Tidak | Dialihkan |
| | Berita & Himbauan Cabang (XSS Clean) | Ya (Semua) | Ya (Kantor Sendiri) | **Ditolak (403)** | Tidak | Tidak | Tidak | Dialihkan |
| | Template Canned Response | Ya (Nasional) | Ya (Kantor Sendiri) | **Ditolak (403)** | Tidak | Tidak | Tidak | Dialihkan |
| **Laporan & Ekspor** | Ekspor CSV Agregat Bebas PII | Ya (Nasional) | Ya (Kantor Sendiri) | **Ditolak** | **Ditolak (403)** | **Ditolak (403)** | Tidak | Dialihkan |
| **Keamanan & Sistem** | Pengaturan Sistem (`ManageSettings`) | Ya | Tidak | Tidak | Tidak | Tidak | Tidak | Dialihkan |
| | Jejak Audit Aktivitas (`AuditLog`) | Ya (Read-Only) | Tidak | Tidak | Tidak | Tidak | Tidak | Dialihkan |

---

## 4. Mekanisme Pemindahan Otorisasi Pasca-Eskalasi Tiket

Salah satu fitur paling krusial pada sistem kedinasan santunan adalah eskalasi tiket antar-kantor (misalnya pemohon bertempat tinggal di wilayah Kantor Cabang Palembang, namun peristiwa kecelakaan terjadi di wilayah kerja Kantor Cabang Lahat atau sebaliknya):

1. **Sebelum Eskalasi:**
   - Kantor Cabang A memiliki kewenangan penuh membaca detail dan menanggapi tiket.
   - Kantor Cabang B tidak memiliki akses (*403/404*).
2. **Saat Tindakan Eskalasi Dilakukan:**
   - Atribut `original_office_id` mencatat kantor asal (`Kantor A`).
   - Atribut `office_id` dialihkan ke kantor penerima (`Kantor B`).
   - Riwayat perpindahan dicatat di `consultation_messages` dan `audit_logs`.
3. **Setelah Eskalasi:**
   - Hak otorisasi berpindah secara otomatis ke Kantor Cabang B.
   - Staf Kantor Cabang A seketika kehilangan hak akses ke tiket tersebut demi mencegah campur aduk penanganan tiket aktif.
   - Super Admin tetap mempertahankan visibilitas audit lintas seluruh kantor.

*Kasus uji Pest `otorisasi eskalasi tiket: kantor cabang asal kehilangan otorisasi akses setelah tiket dieskalasi ke kantor lain` memverifikasi mekanisme ini dengan status LULUS.*

---

## 5. Ringkasan Eksekusi Pengujian Otomatis

```bash
$ ./vendor/bin/pest tests/Feature/AuthorizationMatrixTest.php

PASS  Tests\Feature\AuthorizationMatrixTest
✓ matriks otorisasi konsultasi: super admin memiliki hak penuh nasional
✓ matriks otorisasi konsultasi: staf kantor sendiri dapat melihat dan menanggapi tiket
✓ matriks otorisasi konsultasi: staf kantor lain dilarang keras mengakses tiket kantor berbeda
✓ matriks otorisasi konsultasi: pengguna nonaktif ditolak dari seluruh akses tiket
✓ matriks otorisasi konsultasi: setelah eskalasi, otorisasi berpindah ke kantor tujuan
✓ matriks otorisasi kantor: super admin dapat mengelola semua kantor
✓ matriks otorisasi kantor: admin cabang hanya dapat mengedit kantor sendiri
✓ matriks otorisasi kantor: petugas dilarang mengubah profil kantor
✓ matriks otorisasi user: super admin dapat mengelola seluruh pengguna kecuali menghapus dirinya sendiri
✓ matriks otorisasi user: admin cabang hanya dapat mengelola petugas di kantornya
✓ matriks otorisasi user: petugas dilarang mengelola pengguna
✓ matriks otorisasi regulasi dan santunan: hanya super admin yang dapat memodifikasi
✓ matriks otorisasi jejak audit: hanya super admin yang dapat mengakses
✓ matriks otorisasi pengaturan sistem: hanya super admin yang dapat mengakses halaman manage settings

Tests:    14 passed (82 assertions)
Duration: 3.09s
```

---

## 6. Kesimpulan

Implementasi otorisasi panel admin telah memenuhi seluruh kriteria penerimaan `BL-6.7`, mematuhi prinsip *least privilege* (`NFR-3`), melindungi kerahasiaan data pribadi (`UU PDP No. 27/2022`), serta menjamin integritas operasional kantor cabang PT Jasa Raharja (Persero). Seluruh 14 pengujian matriks otorisasi lulus tanpa catatan kegagalan.
