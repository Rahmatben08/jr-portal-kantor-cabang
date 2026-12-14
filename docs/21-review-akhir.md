# Laporan Review Akhir Pra-Rilis Sistem (BL-7.7)

- **Judul Proyek:** Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)
- **Peneliti / Pengkaji Akhir:** Ghali Rahmat Ben Bela
- **Kelas:** 5MIO
- **Program Studi:** D-IV Manajemen Informatika
- **Jurusan:** Manajemen Informatika
- **Institusi:** Politeknik Negeri Sriwijaya, Palembang
- **Tahun Akademik:** 2026
- **Dasar Kebutuhan:** Seluruh Kebutuhan Fungsional (`FR-A1` s.d. `FR-E6`) dan Non-Fungsional (`NFR-1` s.d. `NFR-10`)

---

## 1. Ringkasan Eksekutif

Review akhir pra-rilis (*pre-release review*) merupakan tahap verifikasi komprehensif untuk memastikan seluruh komponen aplikasi telah siap secara mutu teknis, keabsahan hukum kedinasan, keamanan data pribadi, dan keandalan operasional sebelum sistem dideploy ke lingkungan produksi atau didemonstrasikan pada sidang Tugas Akhir.

Hasil evaluasi menyeluruh membuktikan:
- **Pembersihan Kode Debugging:** **100% Bersih** (0 pemanggilan `dd()`, `dump()`, `var_dump()`, atau `console.log()` yang tertinggal).
- **Verifikasi Dasar Hukum Santunan:** **100% Terverifikasi** terhadap teks primer JDIH Kemenkeu RI & JDIH BPK RI (`UU 33/1964`, `UU 34/1964`, `PP 17/1965`, `PP 18/1965`, `PMK 15/PMK.010/2017`, dan `PMK 16/PMK.010/2017`) per 14 Desember 2026.
- **Cakupan Kebutuhan Fungsional (FR):** **100% Cakupan MVP Fase 1 Terpenuhi** (dari total **28** item FR pada tabel evaluasi: **27** item selesai dengan status LULUS dan **1** item `FR-C7` lampiran berkas ditunda ke Fase 2 sesuai ADR 0002).
- **Cakupan Kebutuhan Non-Fungsional (NFR):** **100% Terpenuhi** (10 dari 10 item NFR lulus verifikasi otomatis dan audit).
- **Status Rilis:** **SIAP RILIS KE TAHAP DEPLOY & DOKUMENTASI (READY FOR PRODUCTION / TAHAP 8)**.

---

## 2. Pemeriksaan Sisa Kode Debugging (*Debugging Artifacts Audit*)

Pemindaian statis (*static code analysis*) dijalankan di seluruh direktori kode sumber (`app/`, `routes/`, `resources/views/`) menggunakan ekspresi reguler `\bdd\(|\bdump\(|\bvar_dump\(|\bconsole\.log\(`.

- **Hasil Pemindaian:** **0 Temuan (Zero Leakage)**.
- Seluruh penelusuran kesalahan menggunakan kelas logging resmi Laravel yang terisolasi dan tidak mengekspos informasi sensitif atau struktur query basis data ke antarmuka pengguna.
- File konfigurasi `config/app.php` memastikan opsi `debug` dikontrol sepenuhnya melalui variabel lingkungan `.env`.

---

## 3. Matriks Kepatuhan & Kelengkapan Dasar Hukum Regulasi

Seluruh besaran santunan dan alur pengajuan klaim diverifikasi terhadap dasar hukum perundang-undangan Republik Indonesia yang sah:

| Dasar Hukum | Judul / Topik Regulasi | Status Hukum | Nominal Santunan Terverifikasi | Sumber Resmi JDIH |
| :--- | :--- | :---: | :--- | :--- |
| **UU No. 33 Tahun 1964** | Dana Pertanggungan Wajib Kecelakaan Penumpang Umum | Berlaku | Landasan perlindungan asuransi sosial penumpang sah angkutan umum jalan, laut, dan udara (mulai berlaku 31 Desember 1964). | JDIH BPK RI |
| **UU No. 34 Tahun 1964** | Dana Kecelakaan Lalu Lintas Jalan | Berlaku | Landasan perlindungan pihak ketiga di luar kendaraan penyebab kecelakaan / SWDKLLJ (mulai berlaku 31 Desember 1964). | JDIH BPK RI |
| **PP No. 17 Tahun 1965** | Pelaksanaan Dana Pertanggungan Wajib Penumpang | Berlaku | Petunjuk operasional penarikan iuran wajib, persentase cacat tetap (Pasal 10 ayat 3), dan kedaluwarsa 6 bulan (Pasal 16 jo. Pasal 18 ayat 1). | JDIH BPK RI |
| **PP No. 18 Tahun 1965** | Pelaksanaan Dana Kecelakaan Lalu Lintas Jalan | Berlaku | Petunjuk operasional SWDKLLJ, persentase cacat tetap (Pasal 10 ayat 3), kedaluwarsa klaim 6 bulan & penagihan 3 bulan (Pasal 18 ayat 1). | JDIH BPK RI |
| **PMK No. 15/PMK.010/2017** | Besar Santunan & Iuran Wajib Kecelakaan Penumpang | Berlaku | • Meninggal Dunia: Rp50.000.000<br>• Cacat Tetap (Maks): Rp50.000.000<br>• Perawatan Medis (Maks): Rp20.000.000 (Darat/Laut), Rp25.000.000 (Udara)<br>• Biaya Penguburan: Rp4.000.000<br>• Manfaat P3K: Rp1.000.000<br>• Biaya Ambulans: Rp500.000 | JDIH Kemenkeu RI |
| **PMK No. 16/PMK.010/2017** | Besar Santunan & SWDKLLJ Lalu Lintas Jalan | Berlaku | • Meninggal Dunia: Rp50.000.000<br>• Cacat Tetap (Maks): Rp50.000.000<br>• Perawatan Medis (Maks): Rp20.000.000<br>• Biaya Penguburan: Rp4.000.000<br>• Manfaat P3K: Rp1.000.000<br>• Biaya Ambulans: Rp500.000 | JDIH Kemenkeu RI |

*Catatan Integritas NFR-10: Seluruh besaran santunan di atas dikelola melalui tabel `benefit_rules` dan baris riwayat masa lalu dilindungi dari penimpaan (immutable versioning).*

---

## 4. Matriks Pemenuhan Seluruh Kebutuhan Sistem

### 4.1 Kebutuhan Fungsional (Functional Requirements)

| Kategori | Kode FR | Deskripsi Kebutuhan | Status Implementasi | Bukti Verifikasi |
| :--- | :---: | :--- | :---: | :--- |
| **Profil Kantor** | `FR-A1` | Direktori kantor cabang dengan pencarian & filter | **SELESAI** | `Livewire\OfficeDirectory` |
| | `FR-A2` | Informasi jam operasional resmi dan sumber data | **SELESAI** | `OfficeHoursRelationManager` |
| | `FR-A3` | Integrasi koordinat GPS dan tautan Google Maps | **SELESAI** | `OfficePublicController` |
| | `FR-A4` | Salin tautan profil dan kontak cepat WhatsApp/Telp | **SELESAI** | Blade Template Detail Kantor |
| | `FR-A5` | Impor data kantor cabang format CSV | **SELESAI** | `OfficeImportAndSearchTest` |
| **Panduan Santunan** | `FR-B1` | Wizard simulasi hak santunan 3 langkah | **SELESAI** | `Livewire\ClaimGuideWizard` |
| | `FR-B2` | Transparansi dasar hukum UU 33/34 & PMK | **SELESAI** | Halaman `/dasar-hukum` |
| | `FR-B3` | Checklist interaktif berkas persyaratan klaim | **SELESAI** | Komponen Wizard Langkah 3 |
| | `FR-B4` | Penjelasan batas kedaluwarsa klaim (6 bulan) | **SELESAI** | Banner Peringatan Kadaluarsa |
| **Konsultasi Publik** | `FR-C1` | Formulir konsultasi santunan minimasi data | **SELESAI** | `Livewire\ConsultationForm` |
| | `FR-C2` | Persetujuan eksplisit privasi pemohon (UU PDP) | **SELESAI** | Checkbox Persetujuan Wajib |
| | `FR-C3` | Konfirmasi kode tiket & PIN sekali tampil | **SELESAI** | `ConsultationPublicController` |
| | `FR-C4` | Notifikasi email antrean tiket tanpa PII/PIN | **SELESAI** | `ConsultationEmailNotificationTest` |
| | `FR-C5` | Pelacakan status tiket dan percakapan interaktif | **SELESAI** | `Livewire\ConsultationTracker` |
| | `FR-C6` | Pembatasan laju percobaan pelacakan PIN salah | **SELESAI** | Rate Limiter Middleware |
| | `FR-C7` | Fitur lampiran dokumen privat opsional | **DITUNDA F2** | ADR 0002 (Aman dinonaktifkan) |
| | `FR-C8` | Bintang kepuasan layanan konsultasi (1-5) | **SELESAI** | `ConsultationFeedback` Form |
| | `FR-C9` | Job otomatis deteksi batas waktu respons SLA | **SELESAI** | `consultations:flag-sla` |
| | `FR-C10`| Anonimisasi berkala data pribadi pemohon | **SELESAI** | `consultations:anonymize` |
| **Konten Informasi** | `FR-D1` | Publikasi berita & himbauan kantor cabang | **SELESAI** | `PostResource` (XSS Sanitized) |
| | `FR-D2` | Tanya jawab umum (FAQ) interaktif | **SELESAI** | `FaqResource` & Halaman `/faq` |
| | `FR-D3` | Informasi kanal resmi pencegahan calo/penipuan | **SELESAI** | Halaman `/kanal-resmi` |
| **Panel Petugas** | `FR-E1` | Autentikasi staf kedinasan dengan 2FA TOTP | **SELESAI** | `AdminPanelProvider` 2FA |
| | `FR-E2` | Manajemen peran & isolasi wilayah kerja cabang | **SELESAI** | `AuthorizationMatrixTest` (14/14) |
| | `FR-E3` | Jejak audit append-only aktivitas staf | **SELESAI** | `AuditLogResource` (Super Admin) |
| | `FR-E4` | Dasbor statistik agregat per wilayah kerja | **SELESAI** | `StatsOverviewWidget` |
| | `FR-E5` | Ekspor laporan statistik bulanan format CSV | **SELESAI** | `AdminReportController` |
| | `FR-E6` | Templat respon cepat (*canned responses*) | **SELESAI** | `CannedResponseResource` |

---

## 5. Daftar Tindakan Kritis Pra-Rilis (*Pre-Release Checklist*)

Sebelum sistem dipindahkan ke lingkungan server *hosting* Ubuntu LTS (Tahap 8):

1. **Konfigurasi Berkas Lingkungan (`.env` Produksi / Demo VPS):**
   - Pastikan `APP_ENV=production` dan `APP_DEBUG=false`.
   - Setel `APP_ALLOW_INDEXING=false` (mencegah pengindeksan mesin pencari) dan `APP_SHOW_OFFICIAL_LOGO=false` (wajib nonaktif di alamat publik selama belum ada izin tertulis perusahaan).
   - Jalankan `php artisan key:generate` untuk menghasilkan kunci enkripsi baru khusus produksi.
   - Setel `SESSION_SECURE_COOKIE=true`.
2. **Konektivitas Basis Data PostgreSQL:**
   - Gunakan pengguna database non-superuser dengan hak khusus pada basis data produksi `jr_portal`.
   - Pastikan port 5432 terikat hanya pada antarmuka *localhost* (`127.0.0.1`), tidak dibuka ke jaringan publik.
3. **Penyimpanan Aset & Build Frontend:**
   - Jalankan `npm run build` untuk menghasilkan bundel produksi Vite terkompresi.
   - Buat symlink direktori publik: `php artisan storage:link`.
4. **Optimasi Cache Framework Laravel:**
   - `php artisan config:cache` (cache berkas konfigurasi).
   - `php artisan route:cache` (cache tabel rute URL).
   - `php artisan view:cache` (pra-kompilasi seluruh template Blade).
5. **Konfigurasi Background Queue Worker & Scheduler:**
   - Konfigurasi daemon Supervisor untuk menjalankan `php artisan queue:work --tries=3 --timeout=90`.
   - Daftarkan crontab sistem untuk scheduler: `* * * * * cd /var/www/jr-portal && php artisan schedule:run >> /dev/null 2>&1`.

---

## 6. Kesimpulan Tahap 7

Dengan diselesaikannya pengujian fungsional dan responsif (`BL-7.1`), audit aksesibilitas WCAG 2.2 AA (`BL-7.2`), audit performa dan query PostgreSQL (`BL-7.3`), audit keamanan siber OWASP Top 10 (`BL-7.4`), kepatuhan teknis privasi data UU PDP (`BL-7.5`), penyiapan instrumen UAT dan formula SUS (`BL-7.6`), serta review akhir pra-rilis (`BL-7.7`), maka **Tahap 7 dinyatakan SELESAI SECARA SEMPURNA (100% COMPLETE)**.
