# BAB III: METODOLOGI PENELITIAN

## 3.1 Tahapan Penelitian

Penelitian Tugas Akhir ini dilaksanakan melalui 6 (enam) tahapan utama yang terstruktur secara sistematis:

```
[Tahap 1: Identifikasi Masalah & Studi Literatur Regulasi Asuransi/UU PDP]
                                │
                                ▼
[Tahap 2: Pengumpulan Data & Analisis Kebutuhan Sistem (SRS)]
                                │
                                ▼
[Tahap 3: Perancangan Arsitektur, UML, Skema PostgreSQL, & UI/UX]
                                │
                                ▼
[Tahap 4: Implementasi Perangkat Lunak Menggunakan Laravel, Livewire, & Filament]
                                │
                                ▼
[Tahap 5: Pengujian Sistem (Pest, WCAG 2.2 AA, Performa, OWASP Top 10, & UAT)]
                                │
                                ▼
[Tahap 6: Penyusunan Laporan Akhir & Dokumentasi Rilis v1.0.0]
```

---

## 3.2 Waktu dan Tempat Penelitian

- **Tempat Penelitian:** Penelitian dan pengembangan sistem dilaksanakan di Laboratorium Komputer Jurusan Manajemen Informatika, Politeknik Negeri Sriwijaya, Palembang, dengan studi kasus operasional pada PT Jasa Raharja (Persero) Cabang Sumatera Selatan.
- **Waktu Penelitian:** Penelitian dilaksanakan selama satu semester akademik (Agustus 2026 sampai dengan November 2026).

---

## 3.3 Metode Pengumpulan Data

Data yang digunakan dalam penelitian ini dikumpulkan melalui tiga metode utama:
1. **Studi Dokumentasi & Literatur Hukum:** Mengkaji secara mendalam teks perundang-undangan primer, meliputi UU No. 33 Tahun 1964, UU No. 34 Tahun 1964, PP No. 17/1965, PP No. 18/1965, PMK No. 15/PMK.010/2017, PMK No. 16/PMK.010/2017, UU No. 27 Tahun 2022 (UU PDP), serta dokumen SOP Pelayanan Klaim PT Jasa Raharja.
2. **Observasi Dokumen & Prosedur Layanan:** Mengamati alur penerimaan berkas klaim di loket pelayanan kantor cabang, formulir permohonan santunan konvensional, serta format checklist persyaratan rumah sakit mitra.
3. **Wawancara Terstruktur:** Menggali informasi dari staf pelayanan mengenai pola pertanyaan yang paling sering diajukan masyarakat, kendala koordinasi berkas klaim antar-kantor wilayah, serta kebutuhan pelaporan statistik bulanan.

---

## 3.4 Metode Pengembangan Perangkat Lunak (*Agile / Scrum*)

Pengembangan sistem menerapkan metodologi **Agile** dengan kerangka kerja **Scrum** yang diorganisasikan ke dalam iterasi *Sprint* (tahap kerja) yang terukur:
- **Sprint 1 (Fondasi & Desain):** Penyusunan arsitektur sistem, backlog, pembuatan wireframe, design brief, dan prototype visual Stitch/Figma.
- **Sprint 2 (Database & Model):** Perancangan skema PostgreSQL, pembuatan tabel, model Eloquent, seeder data hukum, serta pengujian mekanisme enkripsi at-rest.
- **Sprint 3 (Portal Publik):** Membangun direktori kantor cabang, pencarian instan GIN Trigram, filter provinsi, detail jam operasional, dan integrasi peta.
- **Sprint 4 (Layanan Konsultasi Klaim):** Membangun wizard panduan santunan 3 langkah, formulir konsultasi minimasi data, layar konfirmasi PIN sekali tampil, dan pelacakan tiket dua arah.
- **Sprint 5 (Panel Admin Filament):** Membangun antarmuka petugas, kotak masuk tiket bebas PII, autentikasi 2FA, aksi penanganan/eskalasi tiket, dasbor agregat, dan ekspor CSV.
- **Sprint 6 (QA & Finalisasi):** Audit aksesibilitas WCAG 2.2 AA, audit performa Web Vitals, audit keamanan OWASP Top 10, tinjauan UU PDP, penyiapan UAT/SUS, dan runbook server.

---

## 3.5 Analisis Kebutuhan Sistem

### 3.5.1 Kebutuhan Fungsional (*Functional Requirements* - FR)
Sistem merumuskan 28 kebutuhan fungsional (27 diimplementasikan pada MVP Fase 1 dan 1 kebutuhan `FR-C7` lampiran berkas ditunda ke Fase 2 sesuai ADR 0002) yang dikelompokkan ke dalam 5 modul utama:
1. **Modul Direktori & Profil Kantor Cabang (`FR-A1` s.d. `FR-A5`):** Penelusuran kantor dengan pencarian instan, filter provinsi/layanan, rincian jam layanan resmi, integrasi peta koordinat Google Maps, kontak WhatsApp cepat, dan impor data CSV.
2. **Modul Panduan Santunan (*Wizard*) (`FR-B1` s.d. `FR-B4`):** Simulasi aturan santunan kecelakaan 3 langkah, transparansi dasar hukum UU 33/34 & PMK, checklist dokumen klaim interaktif, dan peringatan batas kedaluwarsa 6 bulan.
3. **Modul Layanan Konsultasi Publik (`FR-C1` s.d. `FR-C10`, dengan `FR-C7` ditunda Fase 2):** Formulir konsultasi tanpa NIK/KK, persetujuan privasi eksplisit, tampilan kode tiket & PIN sekali tampil, notifikasi email antrean tanpa PII/PIN, pelacakan percakapan aman, pembatasan laju pelacakan (*rate limiting*), penilaian rating kepuasan bintang 1-5, job otomatis batas SLA 1 hari kerja dan tutup otomatis 14 hari, serta anonimisasi data pemohon pasca masa retensi 12 bulan.
4. **Modul Konten Informasi Publik (`FR-D1` s.d. `FR-D3`):** Publikasi berita dan himbauan keselamatan kantor cabang (dengan sanitasi XSS), FAQ interaktif, serta panduan kanal resmi pencegahan calo.
5. **Modul Panel Petugas & Administrator (`FR-E1` s.d. `FR-E6`):** Autentikasi staf dengan dukungan 2FA TOTP, kontrol akses RBAC multi-kantor, pencatatan jejak audit *append-only*, dasbor statistik operasional agregat, ekspor laporan CSV bebas PII, dan templat respon cepat (*canned responses*).

### 3.5.2 Kebutuhan Non-Fungsional (*Non-Functional Requirements* - NFR)
- **NFR-1 (Kinerja):** Waktu muat halaman pertama < 2,5 detik (LCP), kueri PostgreSQL berkecepatan sub-milidetik, dan bebas masalah N+1 kueri.
- **NFR-2 (Aksesibilitas):** Mematuhi standar WCAG 2.2 Level AA dengan skor Google Lighthouse Accessibility minimal 95/100 dan rasio kontras teks >= 4,5:1.
- **NFR-3 (Keamanan Siber):** Lulus audit kerentanan OWASP Top 10: 2021 tanpa celah tingkat tinggi/sedang, proteksi CSRF, sanitasi XSS, dan pembatasan laju permintaan (*rate limiting*).
- **NFR-4 (Privasi Data UU PDP):** Enkripsi *at-rest* AES-256-CBC untuk seluruh data pribadi pemohon, hashing IP dan PIN menggunakan SHA-256, serta ketiadaan kolom NIK/KK/rekening.
- **NFR-5 (Keandalan & Ketersediaan):** Ketersediaan sistem 99,5% dengan skrip backup terenkripsi harian dan kemampuan *disaster recovery* otomatis.
- **NFR-6 (Kebergunaan / Usability):** Instrumen UAT dan evaluasi kuesioner System Usability Scale (SUS) siap pakai untuk responden nyata.
- **NFR-7 (Dukungan Responsif):** Beroperasi optimal pada 4 resolusi standar (360px, 390px, 768px, 1280px) tanpa pengguliran horizontal (*zero horizontal scrollbar*).
- **NFR-8 (Kualitas Kode):** Dilindungi pengujian otomatis berbasis Pest dengan tingkat keberhasilan 100% dan analisis statis Larastan Level 5.
- **NFR-9 (Tipografi Konsisten):** Menggunakan keluarga huruf tunggal *Public Sans* untuk konsistensi visual instansi pemerintah.
- **NFR-10 (Integritas Riwayat Regulasi):** Perubahan aturan santunan menerapkan mekanisme versi baru (*versioning*) tanpa menimpa baris riwayat yang telah berlaku di masa lalu.

---

## 3.6 Perancangan Sistem (Diagram UML & Alur Data)

### 3.6.1 Perbandingan Alur Sistem Berjalan vs Alur Sistem Usulan

```
A. ALUR SISTEM BERJALAN (KONVENSIONAL):
Masyarakat Mengalami Musibah
       │
       ▼
Mencari Info Secara Mandiri / Tanya Pihak Lain (Rawan Calo / Misinformasi)
       │
       ▼
Datang ke Kantor Cabang Fisik (Sering Salah Kantor / Melewati Jam Layanan)
       │
       ▼
Menyerahkan Berkas Fotokopi KTP/KK/Kuitansi ke Petugas Loket
       │
       ▼
Berkas Tertunda / Tidak Lengkap / Kadaluarsa 6 Bulan Terlewati

B. ALUR SISTEM USULAN (PORTAL DIGITAL TERPADU):
Masyarakat Mengalami Musibah
       │
       ▼
Membuka Portal Publik (Cek Profil Kantor, Jam Buka, Peta Lokasi Terdekat)
       │
       ▼
Simulasi Wizard 3 Langkah (Mengetahui Hak Santunan & Unduh Checklist Syarat)
       │
       ▼
Konsultasi Pra-Klaim via Tiket (Minimisasi Data, Bebas NIK, Enkripsi AES-256)
       │
       ▼
Mendapatkan Kode Tiket & PIN Sekali Tampil -> Lacak Jawaban Petugas & Notifikasi Email
       │
       ▼
Petugas Menanggapi Cepat (SLA 1 Hari Kerja) / Dilakukan Eskalasi Antar-Kantor
       │
       ▼
Warga Datang ke Kantor yang Tepat dengan Berkas Lengkap Sebelum 6 Bulan
```

### 3.6.2 Diagram Kasus Penggunaan (*Use Case Diagram*)
Sistem mengidentifikasi 3 aktor utama:
1. **Pengguna Publik (Warga / Pemohon):** Menjelajah direktori kantor, melakukan simulasi wizard santunan, mengajukan konsultasi tiket, menyalin PIN sekali tampil, melacak percakapan tiket, dan memberikan rating kepuasan.
2. **Petugas Pelayanan Kantor Cabang (`officer`):** Mengautentikasi akun dengan 2FA, melihat kotak masuk tiket kantornya, mengambil tiket (*assign*), membalas tiket dengan templat, menambah catatan internal staf, mengeskalasi tiket ke cabang lain, dan menutup tiket.
3. **Administrator Kantor Cabang (`branch_admin`):** Mengelola jadwal jam kerja kantornya, mengelola akun staf petugas di kantornya, memantau dasbor SLA, dan mengekspor CSV agregat kantornya.
4. **Administrator Pusat (`super_admin`):** Mengelola seluruh kantor cabang, memverifikasi data regulasi JDIH, membuat versi baru santunan, mengelola FAQ/berita, mengelola seluruh akun pengguna, meninjau log audit, dan mengunduh statistik nasional.

---

## 3.7 Perancangan Basis Data Relasional (PostgreSQL)

Skema basis data dirancang ternormalisasi (3NF) di atas PostgreSQL dengan relasi tabel sebagai berikut:
1. `offices`: Menyimpan data profil kantor cabang, tipe, alamat, koordinat peta, status pelayanan santunan, dan verifikasi resmi.
2. `office_hours`: Menyimpan jadwal jam operasional harian kantor cabang (Senin–Minggu) beserta sumber data.
3. `users`: Menyimpan kredensial staf kedinasan, peran pengguna (`super_admin`, `branch_admin`, `officer`), referensi `office_id`, serta data rahasia 2FA TOTP.
4. `regulations`: Menyimpan daftar peraturan perundang-undangan (UU 33/34, PP, PMK) beserta pranala JDIH.
5. `benefit_rules`: Menyimpan rincian besaran nominal santunan, jenis manfaat, dan rentang tanggal berlaku (`effective_from` s.d. `effective_to`).
6. `claim_rules`: Menyimpan matriks aturan kondisi korban dan jenis angkutan untuk logika inferensi wizard santunan.
7. `consultations`: Menyimpan tiket konsultasi, kode tiket unik, hash PIN, topik, status, tanggal SLA, serta kolom data pribadi pemohon terenkripsi.
8. `consultation_messages`: Menyimpan riwayat percakapan tiket, tipe pengirim (penanya / petugas / catatan internal), dan isi pesan terenkripsi.
9. `consultation_feedbacks`: Menyimpan penilaian bintang kepuasan (1-5) dan komentar pemohon terenkripsi.
10. `audit_logs`: Menyimpan catatan jejak audit aktivitas staf kedinasan (*append-only*), waktu, aksi, dan hash alamat IP.
11. `posts` & `faqs`: Menyimpan konten publikasi berita/himbauan keselamatan dan tanya-jawab umum.

---

## 3.8 Spesifikasi Perangkat Keras dan Perangkat Lunak

### 3.8.1 Spesifikasi Perangkat Lunak
- Sistem Operasi Server: Ubuntu 24.04 LTS / Windows 11 (Lingkungan Pengembang)
- Web Server: Nginx 1.24+ / Built-in PHP Server
- Bahasa Pemrograman: PHP 8.2 LTS & JavaScript (ECMAScript 2022)
- Framework Web: Laravel 11/12, Livewire 4, Alpine.js, Filament 5
- Framework CSS: Tailwind CSS 4 dengan bundler Vite
- Basis Data: PostgreSQL 18.3 Lokal (kompatibel standar fitur PG15-PG17)
- Alat Pengujian: Pest 4, Laravel Pint, Larastan, Google Lighthouse

### 3.8.2 Spesifikasi Perangkat Keras Minimum (Lingkungan Server Produksi)
- Processor: Dual-Core 2.0 GHz (x86-64 Architecture)
- Memori (RAM): 2.0 GB (Minimal 1 GB ruang bebas)
- Penyimpanan (Disk): 20 GB SSD (NVMe / SATA III)
- Jaringan: Koneksi Internet Dedicated minimal 10 Mbps
