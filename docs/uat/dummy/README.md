# Data Dummy (Contoh Ilustrasi) untuk Uji CLI UAT & SUS

> **PENANDA:** `DATA SIMULASI - contoh ilustrasi, bukan hasil pengujian nyata`

Berkas di dalam direktori `docs/uat/dummy/` ini **hanya berisi contoh ilustrasi (data dummy/simulasi)** untuk menguji alur rekapitulasi dan memverifikasi perintah CLI `php artisan uat:calculate-sus`.

## Ketentuan Penggunaan
1. **Bukan Hasil UAT Nyata:** Data pada berkas ini hanya **contoh ilustrasi**, bukan berasal dari responden lapangan sesungguhnya.
2. **Dilarang Dikutip di Laporan:** Seluruh angka pada direktori ini **tidak boleh** diletakkan di folder hasil, disalin, atau dikutip ke dalam Laporan Tugas Akhir (`docs/laporan/04-bab-4-hasil-dan-pembahasan.md`) maupun dokumen rekapitulasi resmi (`docs/uat/06-rekap-rumus-sus.md`).
3. **Templat Resmi Tetap Kosong:** Templat resmi untuk pengujian nyata tetap berada di `docs/uat/templat-jawaban-sus.csv` dan `docs/uat/templat-observasi-tugas.csv`.

## Daftar Berkas
- `DUMMY-jawaban-sus.csv` — Contoh ilustrasi 24 baris (`R01`–`R24`, bukan responden nyata) dengan struktur kolom sesuai `templat-jawaban-sus.csv` (`respondent_id,q1..q10`) disertai kolom informasi `Profil (simulasi)` dan `Penanda`.
- `DUMMY-observasi-tugas.csv` — Contoh ilustrasi observasi 6 baris penguji (`U01`–`U06`, bukan responden nyata) pada 5 skenario tugas publik resmi (`02-skenario-tugas-publik.md` & `04-lembar-observasi.md`, total 30 percobaan):
  - `SCN-01`: Penelusuran kantor cabang & jam layanan
  - `SCN-02`: Simulasi wizard santunan & cek syarat klaim
  - `SCN-03`: Pengajuan konsultasi & persetujuan UU PDP
  - `SCN-04`: Pencatatan PIN & salin bukti tiket
  - `SCN-05`: Lacak tiket & pengiriman rating kepuasan
  Urutan kolom utama disesuaikan dengan `templat-observasi-tugas.csv` (`respondent_id,task_code,completed,duration_seconds,notes`) disertai kolom tambahan `Nama tugas`, `Kesalahan interaksi`, dan `Penanda`.
