# Laporan Tinjauan Kepatuhan Teknis Privasi Data (Prinsip UU PDP No. 27/2022) (BL-7.5)

- **Judul Proyek:** Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)
- **Peneliti / Peninjau Privasi:** Ghali Rahmat Ben Bela
- **Kelas:** 5MIO
- **Program Studi:** D-IV Manajemen Informatika, Politeknik Negeri Sriwijaya
- **Tahun:** 2026
- **Dasar Yuridis:** Undang-Undang Republik Indonesia Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)
- **Dasar Kebutuhan:** `NFR-4` (Kepatuhan Privasi Data Pribadi), `FR-C1`, `FR-C2`, `FR-C8`, `FR-C10`

---

## 1. Latar Belakang & Ruang Lingkup Kepatuhan

Sebagai badan usaha milik negara yang menyelenggarakan asuransi sosial kecelakaan lalu lintas dan angkutan umum jalan, PT Jasa Raharja (Persero) berkedudukan sebagai **Pengendali Data Pribadi (*Data Controller*)**. Dalam konteks prototipe penelitian Tugas Akhir ini, sistem membatasi perannya sebagai kanal pemberian konsultasi pra-klaim, panduan persyaratan dokumen, dan pengecekan masa kedaluwarsa. Sistem tidak memproses penetapan keputusan pencairan santunan atau transfer dana perbankan secara langsung.

Tinjauan kepatuhan teknis ini merujuk secara ketat pada asas-asas pemrosesan data pribadi yang diatur dalam **Pasal 16 s.d. Pasal 54 UU PDP**.

---

## 2. Inventarisasi Data Pribadi (*Personal Data Inventory*)

Sistem mengidentifikasi dan mengelompokkan data yang diproses ke dalam matriks inventaris berikut:

| Kategori Data | Elemen Data | Klasifikasi UU PDP | Justifikasi Kebutuhan | Mekanisme Penyimpanan | Batas Masa Simpan (Retensi) |
| :--- | :--- | :---: | :--- | :--- | :--- |
| **Identitas Pemohon** | Nama Pemohon (Panggilan/Inisial) | Data Umum | Mengetahui panggilan sapaan penanya | Enkripsi AES-256-CBC | Dihapus permanen (dianonimkan) pasca retensi |
| **Kontak Penanya** | Alamat Email | Data Umum | Mengirimkan notifikasi antrean tiket | Enkripsi AES-256-CBC | Dihapus permanen (dianonimkan) pasca retensi |
| **Kontak Penanya** | Nomor Telepon / HP | Data Umum | Koordinasi cepat petugas kantor | Enkripsi AES-256-CBC | Dihapus permanen (dianonimkan) pasca retensi |
| **Isi Permohonan** | Judul & Isi Konsultasi | Data Umum | Memahami duduk perkara kecelakaan | Enkripsi AES-256-CBC | Dihapus permanen (dianonimkan) pasca retensi |
| **Kredensial Akses** | PIN Pelacakan (6 Digit) | Data Sensitif Internal | Membatasi akses percakapan penanya | Digest Hashing SHA-256 | Dihapus saat tiket dianonimkan |
| **Jejak Audit** | Alamat IP Pengguna | Data Teknis | Mencegah penyalahgunaan & audit | Hash Hashing SHA-256 | Disimpan 1 tahun untuk audit kepatuhan |
| **Data Kependudukan** | NIK (Nomor KTP) | Data Spesifik | **DILARANG DIKUMPULKAN** | **TIDAK ADA DALAM DATABASE** | **TIDAK DIKUMPULKAN** |
| **Data Kependudukan** | Nomor Kartu Keluarga (KK) | Data Spesifik | **DILARANG DIKUMPULKAN** | **TIDAK ADA DALAM DATABASE** | **TIDAK DIKUMPULKAN** |
| **Data Finansial** | Nomor Rekening Bank | Data Keuangan Pribadi| **DILARANG DIKUMPULKAN** | **TIDAK ADA DALAM DATABASE** | **TIDAK DIKUMPULKAN** |

---

## 3. Implementasi Prinsip-Prinsip Pokok UU PDP

### 3.1 Asas Pengumpulan Terbatas & Spesifik (Minimisasi Data - Pasal 16 ayat 2 huruf b)
- **Ketentuan Teknis:** Sistem hanya meminta data kontak minimum yang esensial untuk membalas pertanyaan pemohon.
- **Pemeriksaan Skema Basis Data:** Tidak ada satu pun kolom `nik`, `kk`, `no_ktp`, atau `rekening` di seluruh skema tabel PostgreSQL (`PrivacyAuditEndpointTest` membuktikan 0 kolom terlarang).
- **Fleksibilitas Kontak:** Pemohon diizinkan mengisi email saja atau nomor telepon saja (tidak dipaksa mengisi keduanya), serta diperbolehkan menggunakan nama panggilan/inisial tanpa harus melampirkan foto KTP pada prototipe konsultasi ini.

### 3.2 Asas Pemrosesan Berdasarkan Persetujuan Sah (*Explicit Consent* - Pasal 20 ayat 2 huruf a)
- **Persetujuan Eksplisit:** Formulir konsultasi mewajibkan pemohon memberi centang persetujuan secara sadar (*affirmative action*) sebelum tombol kirim dapat ditekan:
  > *"Saya menyetujui data kontak saya digunakan semata-mata oleh petugas kantor cabang PT Jasa Raharja untuk menindaklanjuti pertanyaan konsultasi santunan kecelakaan ini sesuai UU No. 27/2022 tentang Pelindungan Data Pribadi."*
- **Pelacakan Versi Persetujuan (*Consent Versioning*):** Setiap tiket mencatat `consent_version` (misal `v1.0`) dan timestamp `consented_at`. Jika administrator memperbarui redaksi kebijakan privasi di halaman pengaturan, sistem secara otomatis menaikkan nomor versi persetujuan dan mencatatnya ke dalam `audit_logs`.

### 3.3 Asas Keamanan Data Pribadi (Kriptografi & Kontrol Akses - Pasal 35)
- **Enkripsi Data At-Rest:** Seluruh kolom data pribadi pemohon disimpan dalam bentuk *ciphertext* terenkripsi AES-256-CBC. Kunci enkripsi dikelola melalui variabel lingkungan `APP_KEY` dan tidak pernah disimpan dalam basis data.
- **Ketiadaan Kebocoran di Antrean Petugas:** Tampilan tabel antrean tiket di panel petugas Filament murni hanya menampilkan kode tiket, kategori topik, status tiket, dan tanggal masuk. Nama pemohon dan nomor telepon tidak pernah diekspos di daftar antrean (*Zero-PII Queue Display*).
- **Ekspor Laporan Murni Agregat:** Berkas CSV laporan bulanan yang dapat diunduh administrator cabang hanya memuat nama kantor, topik, jumlah tiket, rata-rata durasi respons, dan rata-rata kepuasan penanya (bebas 100% dari kolom data pribadi pemohon).

### 3.4 Asas Pembatasan Masa Retensi & Hak Penghapusan (*Right to Erasure* - Pasal 16 ayat 2 huruf f & Pasal 43)
- **Job Pembersihan Terjadwal (`consultations:anonymize`):** Berjalan otomatis secara berkala untuk memindai tiket yang telah berstatus selesai (`closed`) melebihi batas retensi yang ditentukan di pengaturan sistem (`anonymize_after_months`, default: **12 bulan** pasca tiket ditutup).
- **Prosedur Anonimisasi Baku:**
  1. Mengosongkan/menganonimkan data kontak (`requester_name`, `requester_email`, `requester_phone`, `subject`, `pin_hash`) serta komentar umpan balik (`comment`).
  2. Menimpa isi riwayat percakapan dengan string aman terenkripsi: `[Pesan telah dihapus permanen sesuai kebijakan retensi data UU PDP]`.
  3. Mempertahankan nilai metadata agregat (`office_id`, `topic`, `status`, `created_at`, `closed_at`) untuk keperluan statistik operasional kedinasan tanpa bisa dihubungkan kembali ke individu manapun.
  4. Mencatat tanggal pembersihan pada kolom `anonymized_at` dan membukukan kejadian tersebut pada `audit_logs`.
- **Perintah Hak Hapus Mandiri (`consultations:anonymize-one {ticket_code}`):** Disediakan bagi staf atau petugas atas permohonan resmi penanya yang meminta data pribadinya segera dihapus sebelum masa retensi berakhir.

---

## 4. Prosedur Penanganan Insiden Keamanan Data Pribadi (*Data Breach Notification Protocol*)

Sesuai ketentuan **Pasal 46 UU PDP**, Pengendali Data Pribadi wajib memberitahukan terjadinya kegagalan pelindungan data pribadi paling lambat 3 x 24 jam. Prosedur teknis yang disiapkan:

```
[Deteksi Celah / Insiden]
       │
       ▼
[Isolasi Sistem & Pembekuan Sesi Staf Terkait]
       │
       ▼
[Pemeriksaan Jejak Audit (audit_logs) & Rekonstruksi Lingkup Kebocoran]
       │
       ▼
[Pemberitahuan Tertulis kepada Lembaga Pelindungan Data Pribadi (Komdigi) & Subjek Data Terkait]
  • Menguraikan data pribadi yang terungkap
  • Menjelaskan langkah mitigasi darurat yang telah diambil
  • Menyediakan kanal kontak petugas privasi yang dapat dihubungi
       │
       ▼
[Pembaruan Kunci Kriptografi & Penutupan Celah Keamanan]
```

---

## 5. Daftar Pertanyaan Koordinasi dengan Bagian Hukum / Pejabat Pelindungan Data (DPO)

Untuk implementasi penuh skala produksi korporat, disiapkan 5 poin klarifikasi operasional bagi Divisi Hukum PT Jasa Raharja (Persero):
1. **Masa Simpan Retensi Legal & Lokasi Server:** Apakah masa retensi **12 bulan** pasca penutupan konsultasi telah selaras dengan pedoman kearsipan perasuransian, serta bagaimana kebijakan penempatan pusat data di wilayah hukum Indonesia menurut UU PDP dan PP PSTE apabila kelak sistem memproses data operasional nyata?
2. **Klausul Penafian Prototipe Akademik:** Apakah penafian yang terpasang pada halaman `/penafian` telah memadai untuk memitigasi klaim pertanggungjawaban hukum selama masa demonstrasi penelitian Tugas Akhir?
3. **Pendelegasian Akses Staf Cabang:** Apakah penetapan peran admin kantor cabang (`branch_admin`) yang membawahi petugas pelayanan (`officer`) sudah sesuai dengan Surat Keputusan (SK) pembagian tugas kantor perwakilan wilayah?
4. **Alur Pelimpahan Tiket Lintas Wilayah:** Apakah pencatatan audit pada saat eskalasi tiket antar kantor cabang memenuhi standar pembuktian hukum administratif jika terjadi sengketa santunan di kemudian hari?
5. **Kebijakan Pemanfaatan Data Agregat:** Apakah statistik volume kecelakaan lalu lintas per wilayah kerja cabang diizinkan untuk dipublikasikan sebagai materi edukasi keselamatan berkendara bagi publik?

---

## 6. Hasil Verifikasi Audit Endpoint `/cek-privasi`

Sistem menyediakan rute verifikasi audit otomatis berbasis kode HTTP pada `/cek-privasi`:
- **Status Respon:** `HTTP 200 OK`
- **Pemeriksaan Kolom Terlarang:** `PASS` (0 kolom NIK/KK/Rekening ditemukan di skema basis data)
- **Pemeriksaan Model Encryption Cast:** `PASS` (Seluruh 6 atribut PII terdaftar dengan cast `encrypted`)
- **Pemeriksaan Penyimpanan Ciphertext:** `PASS` (Data pada baris tabel tersimpan dalam ciphertext enkripsi)
- **Minimisasi Data:** `PASS` (Formulir tidak meminta berkas identitas berlebih)

---

## 7. Kesimpulan BL-7.5

Sistem Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero) telah memenuhi seluruh prinsip **Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)** secara terukur dan dapat dibuktikan melalui mekanisme enkripsi, minimisasi, persetujuan eksplisit, kontrol akses, dan siklus retensi otomatis.
