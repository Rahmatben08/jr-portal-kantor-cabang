# Rencana Pengembangan Lanjutan (Fase 2) & Jadwal Pemeliharaan Sistem

- **Judul Proyek:** Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)
- **Penyusun:** Ghali Rahmat Ben Bela (NIM: 062440833380)
- **Kelas:** 5MIO, Program Studi D-IV Manajemen Informatika, Politeknik Negeri Sriwijaya
- **Tahun:** 2026
- **Status Rilis Saat Ini:** `v1.0.0` (Fase 1 Selesai Penuh)

---

## 1. Latar Belakang Pengembangan Fase 2

Pengembangan sistem Fase 1 telah berhasil mewujudkan prototipe penelitian Tugas Akhir yang fungsional, aman, dan patuh terhadap Undang-Undang Pelindungan Data Pribadi (UU PDP No. 27/2022). Untuk meningkatkan kapabilitas sistem ke tingkat implementasi skala penuh (*full enterprise-grade production*) di lingkungan PT Jasa Raharja (Persero), disusun *roadmap* pengembangan lanjutan pada **Fase 2**.

---

## 2. Peta Jalan Fitur Lanjutan (*Feature Roadmap* Fase 2)

### 2.1 Pengaktifan Fitur Lampiran Berkas Privat (`attachments_enabled`)
- **Dasar Penundaan Fase 1:** Berdasarkan **ADR 0002**, fitur unggah berkas identitas dinonaktifkan sementara untuk meminimalkan risiko kepatuhan hukum penanganan berkas digital pemohon pada prototipe riset akademik.
- **Rencana Implementasi Fase 2:**
  1. Pengaktifan konfigurasi `attachments_enabled = true` pada tabel `settings`.
  2. Pembatasan tipe berkas MIME ketat: hanya format PDF dan gambar JPEG/PNG dengan batas ukuran maksimal 5 MB per berkas.
  3. Pemindaian otomatis terhadap malware dan virus menggunakan integrasi daemon *ClamAV* sebelum berkas disimpan.
  4. Penyimpanan berkas terenkripsi menggunakan layanan *Object Storage* privat (S3-compatible / MinIO lokal) dengan tautan unduh sementara berbatas waktu (*presigned URL* maksimal 15 menit).
  5. Pencatatan setiap akses unduh berkas ke dalam tabel `audit_logs`.

### 2.2 Integrasi Antarmuka Sistem Eksternal (API Interoperability)
1. **IRSMS Korlantas Polri:** Mengintegrasikan endpoint API sistem *Integrated Road Safety Management System* (IRSMS) Korlantas Polri untuk memverifikasi keabsahan nomor Laporan Polisi (LP) secara otomatis saat warga memasukkan nomor laporan kecelakaan.
2. **Koneksi Verifikasi Dukcapil:** Menghubungkan modul verifikasi data kependudukan secara resmi melalui *secure gateway* Ditjen Dukcapil Kemendagri pada tahap pengajuan klaim formal.
3. **Sistem Rumah Sakit Mitra (*V-Claim / SIMRS*):** Sinkronisasi status penjaminan korban dan surat jaminan (*guarantee letter*) secara *real-time* dengan rumah sakit yang merawat korban kecelakaan.

### 2.3 Notifikasi Multi-Kanal Resmi (WhatsApp Business API)
- Penambahan gateway *WhatsApp Business Official API* terverifikasi (centang hijau) sebagai alternatif pengiriman notifikasi pembaruan status tiket konsultasi bagi penanya yang tidak memiliki atau jarang memeriksa email.
- Pesan WhatsApp tetap mematuhi prinsip privasi: tidak menyertakan PIN pelacakan atau isi pesan sensitif secara langsung di pesan chat.

### 2.4 Dukungan Aplikasi Web Progresif (*Progressive Web App* - PWA)
- Penambahan berkas `manifest.json` dan *service worker* untuk memungkinkan portal di-install ke layar beranda smartphone pengguna (*Add to Home Screen*).
- Kemampuan *offline-first* untuk membaca panduan persyaratan klaim santunan dan informasi alamat kantor cabang saat berada di rumah sakit atau wilayah dengan koneksi seluler tidak stabil.

---

## 3. Jadwal Pemeliharaan Rutin Sistem (*Maintenance Schedule*)

Untuk menjamin keandalan sistem (*NFR-5*) dan keberlanjutan kepatuhan keamanan (*NFR-3*), ditetapkan jadwal pemeliharaan berkala:

| Frekuensi | Item Pemeliharaan | Pelaksana | Prosedur Operasional |
| :--- | :--- | :---: | :--- |
| **Harian (02.00 WIB)** | Pencadangan Basis Data Terenkripsi | Skrip Otomatis (`backup.sh`) | Dump PostgreSQL, enkripsi AES-256, rotasi arsip > 30 hari. |
| **Harian (03.00 WIB)** | Penandaan SLA & Anonimisasi UU PDP | Scheduler Laravel | Menjalankan `consultations:flag-sla` dan `consultations:anonymize`. |
| **Mingguan** | Uji Coba Verifikasi Pemulihan Data | Tim DevOps / Admin | Menjalankan `restore.sh` ke database sementara `jr_portal_restore_test`. |
| **Mingguan** | Pemeriksaan Log Kesalahan (*Error Logs*) | Tim DevOps | Memeriksa log Nginx, PHP-FPM, dan `storage/logs/laravel-*.log`. |
| **Bulanan** | Pembaruan Paket Dependensi & Keamanan | Tim Pengembang | Menjalankan `composer audit`, `npm audit`, dan pembaruan patch keamanan Ubuntu. |
| **Kuartalan (3 Bulan)** | Evaluasi Kinerja Kueri & Indeks Database | DBA / Tim Teknis | Menjalankan `EXPLAIN ANALYZE` dan `VACUUM ANALYZE` pada tabel utama. |
| **Semesteran (6 Bulan)** | Tinjauan Akses Pengguna & Role Permisi | Super Admin & HRD | Menonaktifkan akun staf yang telah mutasi atau purnatugas. |
| **Tahunan (1 Tahun)** | Pengujian Penetrasi Keamanan (*Pentest*) | Tim Keamanan Siber | Menguji ketahanan aplikasi terhadap vektor serangan siber terkini. |

---

## 4. Kesimpulan Rencana Lanjutan

Dokumen rencana pemeliharaan dan peta jalan Fase 2 ini memastikan bahwa sistem memiliki arah pengembangan jangka panjang yang terukur, aman, dan siap bertransformasi menjadi bagian integral dari ekosistem digital PT Jasa Raharja (Persero).
