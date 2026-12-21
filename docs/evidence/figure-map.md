# Peta Gambar Bukti ke Laporan Tugas Akhir (`docs/evidence/figure-map.md`)

Seluruh tangkapan layar pada tabel ini dihasilkan secara deterministik oleh `scripts/evidence/screenshots.mjs` setelah `php artisan demo:reset --base-date=2026-12-20 --force` pada kondisi `APP_SHOW_OFFICIAL_LOGO=true` (berkas PNG diabaikan oleh `.gitignore` dan dicadangkan di luar repositori).

| Berkas (`docs/evidence/screenshots/`) | Nomor Gambar di Laporan | Status di Bab IV | Usulan Keterangan Satu Baris |
| :--- | :--- | :--- | :--- |
| `01-beranda-1280.png` | **Gambar 4.1** | Sudah ada (diperbarui) | Tampilan beranda portal informasi kantor cabang pada layar desktop 1280 px lengkap dengan penafian prototipe penelitian. |
| `02-direktori-palmbang-1280.png` + `03-direktori-simulasi-1280.png` | **Gambar 4.2** | Sudah ada (diperbarui, saran gabung 2 panel) | Direktori kantor dengan pencarian toleran salah ketik (*fuzzy*) dan lencana status jam operasional (`official`, `phone`, belum terkonfirmasi). |
| `04-profil-kantor-official-1280.png` | **Gambar 4.3** | Baru | Halaman profil kantor cabang simulasi berstatus terverifikasi resmi beserta jadwal layanan 7 hari. |
| `05-hasil-wizard-1280.png` | **Gambar 4.4** | Sudah ada (diperbarui) | Hasil panduan santunan (*wizard*) untuk korban meninggal dunia angkutan jalan beserta lencana terverifikasi dan rujukan pasal. |
| `06-formulir-konsultasi-1280.png` + `07-konfirmasi-tiket-pin-1280.png` | **Gambar 4.5** | Sudah ada (diperbarui, saran gabung 2 panel) | Formulir pengajuan konsultasi publik dan halaman konfirmasi kode tiket serta PIN rahasia 6 digit sekali tampil. |
| `08-lacak-tiket-1280.png` | **Gambar 4.6** | Baru | Halaman pelacakan tiket pemohon yang menampilkan balasan resmi petugas serta formulir penilaian kepuasan (rating 1–5). |
| `09-login-admin-1280.png` + `10-tantangan-2fa-1280.png` | **Gambar 4.7** | Sudah ada (diperbarui, saran gabung 2 panel) | Halaman masuk panel staf dan layar verifikasi dua langkah (TOTP 6 digit) tanpa menampilkan secret maupun QR. |
| `11-kotak-masuk-tiket-1280.png` | **Gambar 4.8** | Baru | Kotak masuk tiket konsultasi pada panel petugas (*officer*) dengan isolasi kantor dan tanpa kolom data pribadi. |
| `12-detail-tiket-1280.png` | **Gambar 4.9** | Baru | Halaman detail tiket pada panel petugas yang menampilkan penyamaran kontak pemohon (UU PDP) dan catatan internal staf. |
| `13-dasbor-sla-1280.png` | **Gambar 4.10** | Baru | Dasbor agregat SLA dan distribusi topik konsultasi bebas data pribadi pada panel admin. |
| `14-crud-kantor-jadwal-1280.png` | **Gambar 4.11** | Baru | Formulir pengelolaan profil kantor cabang dan tabel jadwal layanan 7 hari oleh admin cabang. |
| `15-ekspor-csv-agregat-1280.png` | **Gambar 4.12** | Baru | Pratinjau tabel hasil ekspor CSV agregat bebas data pribadi dari rute `/admin/laporan/agregat-csv`. |
| `01-beranda-390.png` / `03-direktori-simulasi-390.png` / `05-hasil-wizard-390.png` | **Gambar 4.13** | Baru (gabungan tampilan seluler) | Contoh tampilan responsif seluler (lebar 390 px) pada beranda, direktori pencarian, dan hasil panduan santunan tanpa *overflow* horizontal. |

## Saran Penggabungan Panel untuk Menghemat Halaman Laporan
1. **Panel Masuk & 2FA (`09` + `10`):** Gabungkan `09-login-admin-1280.png` dan `10-tantangan-2fa-1280.png` berdampingan (2 kolom) sebagai satu gambar alur autentikasi admin.
2. **Panel Konsultasi & Konfirmasi (`06` + `07`):** Gabungkan `06-formulir-konsultasi-1280.png` dan `07-konfirmasi-tiket-pin-1280.png` menjadi alur pengajuan hingga penerbitan PIN sekali tampil.
3. **Panel Pencarian Direktori (`02` + `03`):** Gabungkan `02-direktori-palmbang-1280.png` dan `03-direktori-simulasi-1280.png` untuk memperlihatkan pencarian *fuzzy* dan variasi lencana jadwal sekaligus.
4. **Panel Tampilan Seluler (`01-beranda-390.png` + `03-direktori-simulasi-390.png` + `05-hasil-wizard-390.png`):** Susun 3 kolom sejajar sebagai satu gambar bukti responsivitas mobile `390 px`.
