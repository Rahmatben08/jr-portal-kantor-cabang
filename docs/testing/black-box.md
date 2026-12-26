# Ringkasan Pengujian Black-Box (Tahap 7)

- **Tanggal Eksekusi:** 2026-12-26
- **Lingkungan:** Uji lokal Windows (`http://127.0.0.1:8040`, `APP_ENV=production`, `APP_DEBUG=false`, OPcache CLI aktif) serta basis data uji terisolasi `jr_portal_testing` (Pest).
- **Keterangan Verifikasi:** Kasus yang diverifikasi melalui Playwright dijalankan langsung pada browser Chromium; kasus yang hanya diverifikasi melalui rangkaian uji otomatis Pest ditandai secara eksplisit `"diuji lewat tes otomatis"` (bukan `"manual"`). Data lengkap 10 kolom tersedia pada [black-box.csv](black-box.csv).
- **Hasil Ringkas:** **20 dari 20 kasus lulus** (`18` Lulus penuh, `2` Lulus dengan catatan `TC-03` & `TC-04`, `0` Gagal). Rangkaian 7 berkas tes Pest terkait lulus seluruhnya (`72` tes, `577` asersi).

| ID | Modul | Skenario | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-01** | Direktori | Pencarian salah ketik (`palmbang`) | Menampilkan kantor di Palembang | 2 tautan profil kantor Palembang tampil tanpa pesan kosong (Playwright) | Lulus |
| **TC-02** | Direktori | Filter provinsi & jenis kantor | Daftar tersaring & sinkron ke URL | 3 tautan kantor cabang Sumatera Selatan (`?province=...&type=branch`) | Lulus |
| **TC-03** | Profil Kantor | Jadwal 7 hari, status & koordinat | HTTP 200, label fiktif, jadwal & status tampil | HTTP 200, 7/7 hari & lencana tampil; koordinat di DB tidak dicetak saat `maps_url` kosong | Lulus dengan catatan |
| **TC-04** | Wizard | Meninggal, lalu lintas jalan | Plafon Rp50 jt, 6 bulan, terverifikasi, PMK 16 & PP 18 | Rp50 jt, 6 bulan, terverifikasi JDIH, UU 34/1964 & PP 18/1965 (PMK 16 hanya di label JDIH Kemenkeu) | Lulus dengan catatan |
| **TC-05** | Wizard | Luka-luka, angkutan umum udara | Plafon perawatan Rp25 jt, 6 bulan | Rp25.000.000, batas 6 bulan, dan lencana terverifikasi JDIH tampil | Lulus |
| **TC-06** | Wizard | Belum yakin (Skenario A vs B) | Perbandingan Skenario A & B + sitasi | Skenario A, B, UU No. 34/1964, dan PP No. 18/1965 tampil | Lulus |
| **TC-07** | Konsultasi | Kirim valid & PIN sekali tampil | Tiket + PIN 1x, `no-store`, hilang saat reload | `KS-20261226-CEP7` dibuat, `no-store` aktif, reload menyembunyikan PIN | Lulus |
| **TC-08** | Konsultasi | Validasi formulir kosong | Tetap di form, ringkasan galat wajib | Alert `"Mohon periksa kembali 5 isian berikut"` tampil | Lulus |
| **TC-09** | Privasi | NIK 16 digit / rekening ditolak | Form menolak input sensitif | Playwright menolak NIK + diuji lewat tes otomatis (`ConsultationSecurityHardeningTest`) | Lulus |
| **TC-10** | Keamanan | Honeypot terisi ditolak diam-diam | Tidak membuat baris tiket baru | Diuji lewat tes otomatis (`ConsultationFormAndConfirmationTest`): 0 tiket baru | Lulus |
| **TC-11** | Keamanan | Rate limit pengajuan ke-6/IP | Pengajuan ke-6 diblokir (`rate_limit`) | Diuji lewat tes otomatis (`ConsultationSecurityHardeningTest`): tepat 5 tiket | Lulus |
| **TC-12** | Lacak Tiket | Kode & PIN valid membuka tiket | Percakapan & balasan petugas tampil | `KS-20261226-UYK8` terbuka dengan PIN valid; balasan publik tampil | Lulus |
| **TC-13** | Keamanan | PIN salah 5x lockout & anti-enumerasi | Pesan identik; kunci 15 menit | Diuji lewat tes otomatis (`ConsultationTrackerTest` & `ConsultationSecurityHardeningTest`) | Lulus |
| **TC-14** | Lacak Tiket | Balasan lanjutan pemohon | Status kembali ke `in_progress` | Diuji lewat tes otomatis (`ConsultationTrackerTest`): status `in_progress` | Lulus |
| **TC-15** | Lacak Tiket | Rating kepuasan 1–5 | Rating & komentar tersimpan | Diuji lewat tes otomatis (`ConsultationTrackerTest`): rating 5/5 tersimpan | Lulus |
| **TC-16** | Autentikasi | Login staf + 2FA wajib admin | Admin wajib 2FA; `officer` opsional | Playwright: `super_admin` & `branch_admin` via TOTP, `officer` langsung masuk | Lulus |
| **TC-17** | Otorisasi | Isolasi tiket antarkantor | Kantor lain tidak terlihat / `404` | Diuji lewat tes otomatis (`ConsultationOfficeIsolationMatrixTest`): `404` tanpa PII | Lulus |
| **TC-18** | Privasi | Catatan internal tersembunyi | Tidak tampil di halaman lacak pemohon | Playwright: bocor=`false` pada `KS-20261226-UYK8` + `ConsultationTrackerTest` | Lulus |
| **TC-19** | Laporan | Ekspor CSV agregat bebas PII | Admin `200` bebas PII; `officer` `403` | Playwright: `super_admin` `200` (14 baris, bebas PII), `officer` `403` | Lulus |
| **TC-20** | CRUD Kantor | `branch_admin` vs `officer` (`403`) | Admin kantor `200`; `officer` `403` | Playwright: `/admin/offices/2079/edit` -> `branch_admin` `200`, `officer` `403` | Lulus |
