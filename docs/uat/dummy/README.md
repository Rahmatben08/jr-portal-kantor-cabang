# Data Dummy Simulasi UAT & SUS

> **PENANDA:** `DATA SIMULASI - bukan hasil pengujian nyata`

Berkas di dalam direktori `docs/uat/dummy/` ini **hanya berisi data simulasi (dummy)** untuk menguji alur rekapitulasi dan memverifikasi perintah CLI `php artisan uat:calculate-sus`.

## Ketentuan Penggunaan
1. **Bukan Hasil UAT Nyata:** Data pada berkas ini bukan berasal dari responden lapangan sesungguhnya.
2. **Dilarang Dikutip di Laporan:** Seluruh angka pada direktori ini **tidak boleh** disalin atau dikutip ke dalam Laporan Tugas Akhir (`docs/laporan/04-bab-4-hasil-dan-pembahasan.md`) maupun dokumen rekapitulasi resmi (`docs/uat/06-rekap-rumus-sus.md`).
3. **Templat Resmi Tetap Kosong:** Templat resmi untuk pengujian nyata tetap berada di `docs/uat/templat-jawaban-sus.csv` dan `docs/uat/templat-observasi-tugas.csv`.

## Daftar Berkas
- `DUMMY-jawaban-sus.csv` — Data simulasi 24 responden kuesioner SUS (`R01`–`R24`) dengan struktur kolom sesuai `templat-jawaban-sus.csv` (`respondent_id,q1..q10`) disertai kolom informasi `Profil (simulasi)` dan `Penanda`.
- `DUMMY-observasi-tugas.csv` — Data simulasi observasi 6 responden (`U01`–`U06`) pada 5 skenario tugas (`SCN-01`–`SCN-05`, total 30 percobaan) dengan urutan kolom utama sesuai `templat-observasi-tugas.csv` (`respondent_id,task_code,completed,duration_seconds,notes`) disertai kolom tambahan `Nama tugas`, `Kesalahan interaksi`, dan `Penanda`.
