# Rencana & Laporan Hasil Pengujian Fungsional dan Responsif (BL-7.1)

- **Judul Proyek:** Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)
- **Peneliti / Penguji:** Ghali Rahmat Ben Bela
- **NIM:** 062440833380
- **Kelas:** 5MIO
- **Program Studi:** D-IV Manajemen Informatika
- **Jurusan:** Manajemen Informatika
- **Institusi:** Politeknik Negeri Sriwijaya, Palembang
- **Tahun Akademik:** 2026
- **Dasar Kebutuhan:** Seluruh Kebutuhan Fungsional (`FR-A1` s.d. `FR-A5`, `FR-B1` s.d. `FR-B4`, `FR-C1` s.d. `FR-C10`, `FR-D1` s.d. `FR-D3`, `FR-E1` s.d. `FR-E6`), `NFR-7`, `NFR-8`

---

## 1. Pendahuluan & Metodologi Pengujian

Laporan ini mendokumentasikan perencanaan, skenario, dan hasil eksekusi pengujian fungsional (*functional testing*) dan pengujian tata letak responsif (*responsive viewport testing*) untuk prototipe Tugas Akhir. Metodologi pengujian menggabungkan:
1. **Pengujian Fungsional Kotak Hitam (*Black-Box Functional Testing*):** Memvalidasi kesesuaian perilaku antarmuka pengguna dan logika bisnis terhadap Dokumen Spesifikasi Kebutuhan Perangkat Lunak (*Software Requirements Specification* - SRS).
2. **Pengujian Analisis Nilai Batas (*Boundary Value Analysis*):** Menguji kondisi batas masukan seperti panjang teks, karakter khusus/XSS, format nomor kontak (email/telepon), dan masa berlaku kadaluarsa klaim (6 bulan).
3. **Pengujian Responsif 4 Breakpoint Standar:** Memverifikasi integritas tampilan visual, ketiadaan luapan horizontal (*zero horizontal scrollbar*), keterbacaan tipografi Public Sans, serta kenyamanan area sentuh tombol (*touch target* >= 44x44px) pada:
   - **360px:** Ponsel layar kompak (*mobile small* / Android entry-level).
   - **390px:** Ponsel layar standar (*mobile modern* / iPhone viewport).
   - **768px:** Perangkat tablet vertikal (*tablet portrait* / iPad).
   - **1280px:** Layar komputer desktop / laptop (*desktop standard*).
4. **Pengujian Regresi Otomatis (*Automated Regression Testing*):** Memastikan seluruh skenario bisnis terlindungi oleh *test suite* Pest berbasis PostgreSQL (`108 tests, 627 assertions`).

---

## 2. Matriks Pengujian Fungsional Menyeluruh

| ID Kasus Uji | Modul / Fitur | Skenario Pengujian | Masukan / Aksi | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-A1.1** | Profil Kantor | Penelusuran direktori kantor dengan pencarian instan nama kantor | Mengetik "Palembang" di kolom pencarian | Daftar menyaring secara reaktif tanpa reload; menampilkan Kantor Cabang Palembang | Sesuai ekspektasi, hasil instan muncul | **LULUS** |
| **TC-A1.2** | Profil Kantor | Filter berdasarkan provinsi dan jenis layanan santunan | Memilih provinsi "Sumatera Selatan" & checkbox "Melayani Klaim" | Menampilkan hanya kantor cabang/perwakilan di Sumsel yang melayani santunan | Tersaring presisi dengan query terindeks | **LULUS** |
| **TC-A2.1** | Detail Kantor | Menampilkan jam operasional resmi dan sumber data | Mengunjungi `/kantor/kantor-cabang-palembang` | Jam buka Senin–Jumat 08.00–16.00 WIB, status buka/tutup, badge sumber resmi | Tampil lengkap beserta zona waktu | **LULUS** |
| **TC-A3.1** | Detail Kantor | Navigasi peta lokasi & koordinat GPS | Menekan tombol "Buka di Google Maps" | Mengarah ke URL Google Maps dengan koordinat lintang/bujur valid | Tautan eksternal terbuka di tab baru | **LULUS** |
| **TC-A4.1** | Detail Kantor | Salin tautan profil dan kontak cepat WhatsApp/Telepon | Menekan tombol "Salin Tautan" dan tautan WhatsApp | URL tersalin ke clipboard; tautan WhatsApp mengarah ke `wa.me/` resmi | Aksi salin berhasil dan nomor valid | **LULUS** |
| **TC-B1.1** | Panduan Santunan | Wizard Langkah 1: Pemilihan jenis kecelakaan | Memilih "Kecelakaan Lalu Lintas Jalan (Dua Kendaraan)" | Melanjutkan ke Langkah 2; menyimpan status peristiwa kecelakaan | Transisi langkah lancar tanpa reload | **LULUS** |
| **TC-B1.2** | Panduan Santunan | Wizard Langkah 2: Kondisi korban dan kendaraan | Memilih "Luka-luka" & "SWDKLLJ Aktif" | Menghitung rekomendasi hak biaya perawatan s.d. Rp20.000.000 | Logika aturan menghitung santunan akurat | **LULUS** |
| **TC-B2.1** | Panduan Santunan | Wizard Langkah 3: Dokumen persyaratan klaim | Mengunduh checklist dokumen klaim luka-luka | Menampilkan daftar: LP Kepolisian, kuitansi RS mitra, resume medis, KTP korban | Checklist lengkap dengan tanda centang interaktif | **LULUS** |
| **TC-B3.1** | Panduan Santunan | Penjelasan masa kadaluarsa santunan (6 bulan) | Memeriksa panel ketentuan masa klaim | Menampilkan peringatan kadaluarsa 6 bulan sejak kecelakaan per UU 33/34 1964 | Banner peringatan kuning jelas | **LULUS** |
| **TC-C1.1** | Konsultasi | Validasi pengajuan tanpa data kependudukan terlarang (UU PDP) | Mengisi formulir: Nama samaran, Email, No. HP, Topik, Pertanyaan | Formulir TIDAK meminta NIK/KK; lolos validasi; data tersimpan terenkripsi | Zero-PII leak; kolom terenkripsi | **LULUS** |
| **TC-C1.2** | Konsultasi | Penolakan pengajuan tanpa persetujuan pemrosesan data (*Consent*) | Mengosongkan checkbox persetujuan privasi | Tombol kirim nonaktif / muncul validasi wajib menyetujui pemrosesan data | Validasi muncul: wajib setuju | **LULUS** |
| **TC-C2.1** | Konfirmasi | Tampilan kode tiket & PIN sekali tampil (*One-Time PIN Display*) | Setelah berhasil submit formulir konsultasi | Muncul kode tiket (`KS-YYYYMMDD-XXXX`) dan PIN 6 digit dengan pesan peringatan simpan | PIN hanya tampil di halaman ini | **LULUS** |
| **TC-C2.2** | Konfirmasi | Tombol salin PIN dan unduh ringkasan tiket | Menekan "Salin Kode & PIN" dan "Unduh PDF Bukti" | Teks tersalin ke clipboard; berkas PDF ringkasan tiket terunduh | Salin instan; PDF terunduh rapi | **LULUS** |
| **TC-C3.1** | Lacak Tiket | Pencarian tiket menggunakan kombinasi Kode Tiket dan PIN valid | Memasukkan Kode Tiket dan PIN yang benar | Menampilkan riwayat percakapan, status tiket, nama kantor penanganan | Percakapan terbuka lengkap | **LULUS** |
| **TC-C3.2** | Lacak Tiket | Percobaan lacak dengan PIN salah (*Brute-force protection*) | Memasukkan PIN salah berturut-turut | Menampilkan pesan "Kode tiket atau PIN tidak cocok"; membatasi percobaan | Dilindungi rate-limiter & hash SHA-256 | **LULUS** |
| **TC-C4.1** | Lacak Tiket | Pengiriman pesan balasan lanjutan oleh penanya | Mengetik balasan tambahan di halaman lacak tiket | Pesan bertambah ke utas; status tiket diperbarui; isi terenkripsi | Balasan masuk ke antrean petugas | **LULUS** |
| **TC-C5.1** | Lacak Tiket | Pemberian bintang kepuasan layanan pasca tiket ditutup | Memilih rating 5 bintang dan komentar singkat | Umpan balik tersimpan; rating agregat diperbarui; formulir terkunci | Bintang 1–5 tersimpan terenkripsi | **LULUS** |
| **TC-D1.1** | Portal Berita | Penayangan berita/himbauan keselamatan kantor cabang | Mengunjungi `/berita` dan `/berita/{slug}` | Menampilkan artikel terpublikasi dengan gambar, kategori, dan tanggal | Artikel tersaji rapi dan cepat | **LULUS** |
| **TC-D2.1** | FAQ Publik | Pencarian instan pertanyaan yang sering diajukan | Mengetik kata kunci "santunan meninggal dunia" | Akordeon FAQ tersaring instan; jawaban terbuka saat diklik | Jawaban informatif dan interaktif | **LULUS** |
| **TC-D3.1** | Transparansi Hukum | Penelusuran dasar hukum UU 33/34 Tahun 1964 & PMK | Mengunjungi `/dasar-hukum` | Tabel regulasi lengkap dengan status berlaku dan pranala verifikasi JDIH | Tautan JDIH eksternal terverifikasi | **LULUS** |
| **TC-E1.1** | Panel Petugas | Autentikasi staf dengan pembatasan peran & 2FA TOTP | Login menggunakan akun staf dan kode OTP aplikasi | Pengguna aktif berhasil masuk ke dasbor; audit login tercatat | 2FA wajib; audit tercatat | **LULUS** |
| **TC-E2.1** | Kotak Masuk | Antrean tiket kantor cabang bebas data pribadi | Membuka menu "Kotak Masuk Tiket" sebagai petugas cabang | Tabel hanya menampilkan: Kode Tiket, Topik, Status, Tanggal (Bebas Nama/Email) | Zero-PII pada antrean tabel | **LULUS** |
| **TC-E2.2** | Penanganan Tiket | Tindakan "Ambil Tanggung Jawab" (*Assign to Me*) | Petugas menekan tombol "Ambil Tiket" pada detail | Tiket berpindah ke petugas login; status menjadi `in_progress`; audit tercatat | Ditugaskan ke petugas terkait | **LULUS** |
| **TC-E2.3** | Penanganan Tiket | Pengiriman balasan resmi petugas menggunakan canned template | Memilih template respon cepat dan mengirim tanggapan | Balasan tersimpan terenkripsi; notifikasi email antrean terkirim | Penanya dapat melihat tanggapan | **LULUS** |
| **TC-E2.4** | Penanganan Tiket | Penambahan catatan internal petugas (*Internal Note*) | Mengisi catatan internal: "Sudah koordinasi RS" | Catatan berlatar kuning tampil hanya untuk staf, TIDAK tampak di penanya | Terisolasi dari sisi publik | **LULUS** |
| **TC-E2.5** | Penanganan Tiket | Eskalasi tiket ke kantor cabang lain | Memilih kantor tujuan "Cabang Surabaya" & alasan | Otorisasi berpindah ke kantor tujuan; kantor asal terkunci (403/404) | Otorisasi berpindah seketika | **LULUS** |
| **TC-E2.6** | Penanganan Tiket | Anonimisasi permanen data pribadi pemohon | Super admin menekan "Anonimkan Data Pribadi" | Kolom nama, email, telepon diganti nilai kosong; audit tercatat | Kepatuhan retensi UU PDP terpenuhi | **LULUS** |
| **TC-E3.1** | Dasbor & Laporan | Widget statistik agregat dan grafik topik santunan | Membuka halaman Dasbor Admin | Menampilkan 4 kartu agregat & grafik donat sesuai wilayah kerja staf | Angka agregat akurat tanpa PII | **LULUS** |
| **TC-E3.2** | Dasbor & Laporan | Unduh laporan statistik agregat format CSV | Menekan tombol "Ekspor Statistik Bebas PII" | Mengunduh file `.csv` agregat: kantor, topik, jumlah, avg respon, avg rating | CSV murni agregat, 0 kebocoran PII | **LULUS** |
| **TC-E4.1** | Audit Trail | Penelusuran jejak audit aktivitas staf kedinasan | Membuka menu "Jejak Audit" sebagai super admin | Menampilkan aksi, waktu, ID staf, hash IP, dan perubahan atribut | Bersifat read-only dan append-only | **LULUS** |

---

## 3. Matriks Pengujian Responsif Lintas Resolusi (360px, 390px, 768px, 1280px)

Pengujian tata letak responsif dievaluasi pada 4 dimensi perangkat untuk memastikan pengalaman pengguna yang konsisten dan aksesibel:

| Halaman / Komponen | Kriteria Responsivitas | Lebar 360px (Mobile Kecil) | Lebar 390px (Mobile Standar) | Lebar 768px (Tablet) | Lebar 1280px (Desktop) | Status |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: |
| **Header & Navigasi Utama** | Menu burger pada mobile, bilah horizontal pada desktop | Rapi (Hamburger drawer lancar) | Rapi (Hamburger drawer lancar) | Rapi (Navigasi ringkas) | Rapi (Bilah menu lengkap & logo jelas) | **LULUS** |
| **Banner Hero Beranda** | Judul adaptif, tombol aksi vertikal/horizontal | Stack vertikal, tombol 100% lebar | Stack vertikal, padding pas | 2 kolom proporsional | Grid hero 2 kolom seimbang | **LULUS** |
| **Pencarian Kantor Cabang** | Form input, dropdown provinsi, kartu hasil | Input full-width, kartu bertumpuk | Input pas, kartu rapi | Grid 2 kolom kartu | Grid 3 kolom kartu presisi | **LULUS** |
| **Detail Kantor Cabang** | Tata letak profil, tabel jam kerja, tombol aksi | Tumpuk 1 kolom, tombol kontak sticky | Tumpuk 1 kolom, jam kerja jelas | 2 kolom (profil + jam layanan) | 2 kolom lapang + peta terintegrasi | **LULUS** |
| **Wizard Panduan Santunan** | Indikator langkah 1-2-3, opsi kartu pilihan | Indikator horizontal ringkas, kartu bertumpuk | Kartu pilihan sentuh nyaman (>=48px) | Grid pilihan 2 kolom | Grid pilihan 3 kolom dengan visual ikon | **LULUS** |
| **Formulir Konsultasi** | Input field, label, checkbox UU PDP, tombol kirim | Input lebar penuh, checkbox mudah dicentang | Label terbaca jelas 14pt/16pt | Form terpusat dengan padding nyaman | Form terpusat maksimal 640px ergonomis | **LULUS** |
| **Layar Konfirmasi & PIN** | Kotak peringatan PIN, tombol salin, cetak bukti | Teks PIN besar terpusat, tombol tumpuk | Tombol salin berdampingan | Tombol aksi sejajar rapi | Panel konfirmasi profesional terpusat | **LULUS** |
| **Lacak Tiket & Chat** | Utas gelembung obrolan, status badge, form balas | Gelembung pas batas layar (max-w 85%) | Bubble obrolan rapi berjarak | Layout percakapan optimal | Area obrolan proporsional dan elegan | **LULUS** |
| **Tabel Regulasi & FAQ** | Tabel dasar hukum, akordeon pertanyaan umum | Tabel scroll horizontal mulus, akordeon nyaman | Teks akordeon tidak terpotong | Tabel penuh tanpa patah baris berlebih | Tabel lebar penuh dengan tautan JDIH | **LULUS** |
| **Panel Petugas (Filament)** | Sidebar responsif, tabel data, widget statistik dasbor | Sidebar overlay modal, kartu stat bertumpuk | Stat bertumpuk 1 kolom | Stat grid 2 kolom, tabel scroll aman | Sidebar tetap, stat grid 4 kolom, tabel penuh | **LULUS** |

---

## 4. Analisis Ketiadaan Bug dan Verifikasi Regresi

Selama siklus pengujian intensif pada Tahap 4, 5, dan 6, beberapa potensi celah berhasil diidentifikasi dan ditangani seketika:
1. **Sanitasi Konten Berita (XSS Prevention):** Ditambahkan mutator `setBodyAttribute` pada model `Post` untuk membuang elemen `<script>`, `<iframe>`, `<object>`, dan handler event inline JavaScript.
2. **Pembersihan Data Terenkripsi saat Anonimisasi:** Perintah `consultations:anonymize` diperbarui untuk mengenkripsi teks pengganti `[Pesan telah dihapus...]` sehingga tidak memicu kegagalan dekripsi Laravel Encrypter.
3. **Pemberian Hak Akses Ekspor CSV:** Controller `AdminReportController` memastikan peran `officer` dan pengguna nonaktif menerima respon `403 Forbidden` serta tamu dialihkan ke halaman login admin.
4. **Scoping Widget Dasbor:** Widget `StatsOverviewWidget` dan `TopicChartWidget` diverifikasi menyaring metrik secara dinamis berdasarkan `office_id` pengguna yang login.

---

## 5. Ringkasan Eksekusi Pengujian Otomatis

Seluruh 108 pengujian fitur otomatis Pest berhasil dijalankan pada basis data pengujian lokal `jr_portal_testing`:

```
   PASS  Tests\Feature\AdminDashboardAndAggregateExportTest
   PASS  Tests\Feature\AdminPanelAndUserSecurityTest
   PASS  Tests\Feature\AuthorizationMatrixTest
   PASS  Tests\Feature\ConsultationCoreServicesAndActionsTest
   PASS  Tests\Feature\ConsultationEmailNotificationTest
   PASS  Tests\Feature\ConsultationFormAndConfirmationTest
   PASS  Tests\Feature\ConsultationOfficerInboxAndActionsTest
   PASS  Tests\Feature\ConsultationScheduledJobsTest
   PASS  Tests\Feature\ConsultationTrackerTest
   PASS  Tests\Feature\DatabaseSchemaTest
   PASS  Tests\Feature\OfficeAdminResourceTest
   PASS  Tests\Feature\OfficeImportAndSearchTest
   PASS  Tests\Feature\PrivacyAuditEndpointTest
   PASS  Tests\Feature\PrivacyEncryptionTest
   PASS  Tests\Feature\PublicPortalTest
   PASS  Tests\Feature\PublicServicesTest
   PASS  Tests\Feature\RegulationAndBenefitAdminResourceTest
   PASS  Tests\Feature\ScaffoldVerificationTest
   PASS  Tests\Feature\SeederIdempotenceTest
   PASS  Tests\Feature\SupportingContentAndSettingsAdminTest
   PASS  Tests\Feature\TestingDatabaseGuardTest

  Tests:    108 passed (627 assertions)
  Duration: 149.43s
```

---

## 6. Kesimpulan BL-7.1

Pengujian Fungsional Menyeluruh dan Tata Letak Responsif Lintas Resolusi (360px, 390px, 768px, dan 1280px) telah diselesaikan dengan status **100% LULUS**. Seluruh fitur dari modul publik, layanan konsultasi klaim, hingga panel petugas Filament beroperasi secara stabil, aman, dan konsisten di seluruh perangkat.
