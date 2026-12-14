# Panduan Pengguna Administrator Pusat (Super Admin)

- **Sistem:** Panel Admin Portal PT Jasa Raharja (Persero)
- **Peran Sistem:** Administrator Pusat (`super_admin`)
- **Tujuan Dokumen:** Memberikan panduan pengelolaan skala nasional untuk kantor cabang, verifikasi dasar hukum & regulasi, pembuatan versi baru besaran santunan (NFR-10), pengelolaan berita, peninjauan jejak audit, dan pemantauan sistem secara menyeluruh.

---

## 1. Lingkup Kewenangan Super Administrator

Sebagai Administrator Pusat di Kantor Pusat PT Jasa Raharja (Persero):
- Anda memiliki akses penuh lintas seluruh kantor cabang di 34 provinsi.
- Anda memiliki hak eksklusif memodifikasi daftar dasar hukum, aturan santunan, dan versi persetujuan data pribadi.
- Anda memiliki akses eksklusif ke menu **Jejak Audit** dan **Pengaturan Sistem**.

---

## 2. Mengelola Seluruh Kantor Cabang & Verifikasi Data

1. Buka menu **Manajemen Kantor** -> **Profil Kantor Cabang**.
2. Anda dapat melihat, mencari, dan mengedit profil kantor cabang, kantor perwakilan, atau gerai samsat di seluruh Indonesia.
3. **Menambahkan Kantor Cabang Baru:**
   - Tekan tombol **Tambah Kantor Baru**.
   - Masukkan tipe kantor (`Cabang`, `Perwakilan`, atau `Gerai`).
   - Masukkan nama kantor, kode cabang, alamat, kota, provinsi, dan kontak resmi.
   - Masukkan koordinat peta untuk integrasi penelusuran publik.
4. **Verifikasi Resmi Kantor Cabang:**
   - Tekan aksi **Tandai Terverifikasi** pada tabel.
   - Tindakan ini akan menyematkan lencana verifikasi resmi pada halaman publik.
5. **Impor Massal Kantor Cabang via CSV:**
   - Tekan tombol aksi **Impor CSV Kantor**.
   - Unggah berkas data kantor format CSV sesuai format kolom standar.

---

## 3. Manajemen Regulasi Hukum & Verifikasi JDIH

1. Buka menu **Regulasi & Hukum** -> **Peraturan Perundangan**.
2. Seluruh regulasi (`UU No. 33/1964`, `UU No. 34/1964`, `PP 17/1965`, `PP 18/1965`, `PMK 15/2017`, `PMK 16/2017`) terdaftar di sini beserta tabel relasi **Aturan Batas Waktu & Prosedur Klaim**.
3. **Memverifikasi Tautan JDIH & Rujukan Pasal:**
   - Tekan aksi **Verifikasi JDIH** pada baris peraturan, aturan batas waktu klaim, maupun pada menu **Besaran Santunan**.
   - Pastikan URL mengarah ke domain teks primer resmi (`jdih.kemenkeu.go.id` atau `peraturan.bpk.go.id`) dan rujukan pasal/ayat sesuai naskah asli.
   - Simpan konfirmasi; sistem mencatat `verified_at`, menyetel `needs_verification = false`, dan merekam jejak audit verifikasi.

---

## 4. Pembuatan Versi Baru Besaran Santunan (Integritas NFR-10)

Jika pemerintah (Kementerian Keuangan) menerbitkan Peraturan Menteri Keuangan baru yang menaikkan nominal santunan kecelakaan:
1. Buka menu **Regulasi & Hukum** -> **Besaran Santunan**.
2. **DILARANG MENGUBAH / MENIMPA NOMINAL ATURAN LAMA SECARA LANGSUNG**, karena akan merusak riwayat perhitungan santunan kecelakaan di masa lalu.
3. Temukan aturan santunan yang hendak diperbarui (misal: *Biaya Perawatan Darat/Laut*).
4. Klik tombol aksi **Buat Versi Baru** (*Create New Version*).
5. Pada jendela dialog:
   - Masukkan **Nominal Santunan Baru** (contoh: Rp25.000.000).
   - Masukkan **Tanggal Berlaku Baru** (contoh: `2027-01-01`).
   - Masukkan nomor regulasi penetapan baru.
6. Klik **Konfirmasi Buat Versi Baru**.
7. **Mekanisme Otomatis Sistem:**
   - Aturan versi lama secara otomatis disetel tanggal berakhirnya: `effective_to = 2026-12-31`.
   - Dibuat baris baru dengan tanggal mulai: `effective_from = 2027-01-01` dan `effective_to = NULL` (aktif selamanya).
   - Seluruh mutasi dibukukan pada `audit_logs` dengan aksi `benefit_rule.versioned`.

---

## 5. Pengelolaan Berita & Himbauan Keselamatan (Sanitasi XSS)

1. Buka menu **Konten Pendukung** -> **Berita & Himbauan**.
2. Anda dapat menerbitkan artikel berita santunan nasional maupun himbauan keselamatan berkendara.
3. Editor rich-text sistem dilengkapi filter keamanan otomatis yang membuang tag JavaScript berbahaya (`<script>`, `<iframe>`) untuk melindungi pengunjung dari serangan *Stored XSS*.

---

## 6. Memeriksa Jejak Audit Keamanan (*Audit Logs*)

1. Buka menu **Pengaturan & Akses** -> **Jejak Audit**.
2. Tabel ini bersifat *read-only* dan *append-only* (tidak dapat dimanipulasi atau dihapus).
3. Anda dapat memantau:
   - Riwayat staf yang login (`auth.login`) beserta IP hash.
   - Riwayat staf yang membuka detail data pribadi tiket (`consultation.viewed`).
   - Riwayat tiket yang dialihkan antar kantor (`consultation.escalated`).
   - Riwayat anonimisasi data pribadi pemohon (`consultation.anonymized`).
   - Riwayat pengunduhan data statistik (`report.exported_csv`).

---

## 7. Pengaturan Sistem Global (*Manage Settings*)

1. Buka menu **Pengaturan & Akses** -> **Pengaturan Sistem**.
2. Anda dapat menyesuaikan konfigurasi operasional:
   - **Target Waktu Respons Pertama (Hari Kerja — `sla_first_response_days`):** Default **1 hari kerja** (Senin–Jumat 08.00–17.00 WIB dikurangi hari libur; arloji SLA dijeda selama tiket berstatus menunggu balasan pemohon).
   - **Tutup Otomatis Tiket Tidak Aktif (Hari — `auto_close_days`):** Default **14 hari** tanpa balasan pemohon pada status `waiting_requester`.
   - **Masa Retensi Anonimisasi PII (Bulan — `anonymize_after_months`):** Default **12 bulan** pasca tiket ditutup (berlaku seragam pada job anonimisasi, halaman detail tiket, dan halaman publik `/privasi`).
   - **Teks Persetujuan Pemrosesan Data Pribadi (*Consent Text*):** Jika teks diubah, sistem secara otomatis menaikkan nomor versi persetujuan (`consent_version` naik dari `1.0` ke `1.1`) dan mencatatnya ke jejak audit.
