# Backlog Pengembangan Proyek (`03-backlog`)

| | |
| :--- | :--- |
| **Acuan Utama** | `docs/00-rancangan-sistem.md` (Bagian 12) & `docs/02-srs-user-story.md` |
| **Skala Estimasi** | **S** (Kecil: ≤ 0,5 hari), **M** (Sedang: 1 hari), **L** (Besar: 1,5–2 hari) |
| **Label Standar** | `perancangan`, `desain`, `database`, `publik`, `konsultasi`, `admin`, `keamanan`, `privasi`, `bug`, `deploy` |

---

## 1. Tahap 2: Desain Web (UI/UX)

| Kode | Judul Item | Deskripsi Satu Kalimat | FR / NFR Terkait | Kriteria Selesai | Estimasi | Label | Ketergantungan |
| :--- | :--- | :--- | :--- | :--- | :---: | :--- | :--- |
| **BL-2.1** | Design Brief dan Arah Visual | Menetapkan kepribadian visual empatik, palet warna netral yang lulus kontras WCAG 2.2 AA, tipografi, dan komponen Kotak Informasi Umum. | `FR-B5`, `NFR-2`, `NFR-7`, `NFR-9` | `docs/04-design-brief.md` tersedia dan semua pasangan warna teks/latar lulus rasio kontras 4,5:1. | **S** | `desain` | Tahap 1 selesai |
| **BL-2.2** | Content Design dan Microcopy | Menyusun pedoman nada bahasa empatik, microcopy tiap halaman, teks penafian 3 panjang, persetujuan privasi `v1`, templat email, dan 10 FAQ awal. | `FR-B5`, `FR-C1`, `FR-C4`, `FR-D1`, `FR-D3`, `NFR-9` | `docs/05-content-design.md` tersedia dan bebas dari seluruh frasa terlarang. | **M** | `desain`, `privasi` | `BL-2.1` |
| **BL-2.3** | Wireframe Mobile & Desktop | Merancang tata letak ASCII/teks untuk ukuran layar 390px dan 1280px pada seluruh halaman publik, alur konsultasi, dan kotak masuk admin beserta kondisi khusus. | `FR-A1`–`FR-D3`, `NFR-7` | `docs/06-wireframe.md` memuat wireframe 390px & 1280px termasuk kondisi data kosong dan terkunci. | **M** | `desain` | `BL-2.2` |
| **BL-2.4** | Spesifikasi Design System | Mendefinisikan *design tokens* Tailwind CSS 4 (`@theme`), spesifikasi varian/state 18 komponen UI, aturan aksesibilitas, dan tema panel Filament. | `NFR-2`, `NFR-7` | `docs/07-design-system.md` lengkap dengan spesifikasi state `default`, `hover`, `focus`, `disabled`, dan `error`. | **M** | `desain` | `BL-2.3` |
| **BL-2.5** | Prototipe Visual Statis & Evaluasi | Membangun prototipe HTML+CSS statis untuk Beranda, Detail Kantor, dan Hasil Wizard, lalu mengambil tangkapan layar 390px & 1280px serta merangkum keputusan desain. | `FR-A2`, `FR-B2`, `NFR-2`, `NFR-7` | `prototype/`, `docs/prototype-screenshots/`, dan `docs/08-keputusan-desain.md` tersedia. | **M** | `desain` | `BL-2.4` |

---

## 2. Tahap 3: Database, Model, Policy, dan Data Awal

| Kode | Judul Item | Deskripsi Satu Kalimat | FR / NFR Terkait | Kriteria Selesai | Estimasi | Label | Ketergantungan |
| :--- | :--- | :--- | :--- | :--- | :---: | :--- | :--- |
| **BL-3.1** | Migrasi Skema PostgreSQL Lengkap | Membuat seluruh migrasi tabel bisnis, indeks GIN `tsvector`/`pg_trgm`, `CHECK` constraint, dan metode `down()` yang teruji bolak-balik di PostgreSQL. | `FR-A1`–`FR-E6`, `NFR-8` | `migrate:fresh`, `migrate:rollback`, dan `migrate` sukses di PostgreSQL serta tes constraint Pest lulus. | **L** | `database` | Tahap 2 selesai |
| **BL-3.2** | Model Eloquent, Enum, Cast Enkripsi, Observer, & Policy | Mengimplementasikan Model dengan `$fillable` eksplisit, cast `encrypted` untuk data pribadi, `Observer` pembersih cache/audit, serta `Policy` dan *Global Scope* per kantor. | `FR-E2`, `FR-E3`, `NFR-3`, `NFR-4` | Seluruh tes matriks otorisasi (`peran x kantor x aksi`) dan tes enkripsi kolom lulus 100%, serta `/cek-privasi` lulus. | **L** | `database`, `keamanan`, `privasi` | `BL-3.1` |
| **BL-3.3** | Seeder Data Hukum, Dokumen, Skenario, FAQ, & Pengaturan | Menyusun berkas JSON sumber aturan hukum dan membuat seeder idempoten (`needs_verification = true`) beserta lembar kerja verifikasi hukum. | `FR-B1`, `FR-B2`, `FR-B4`, `FR-D1`, `NFR-10` | `db:seed` dijalankan 2 kali dengan hasil identik без duplikasi dan `docs/09-verifikasi-hukum.md` tersedia. | **M** | `database` | `BL-3.2` |
| **BL-3.4** | Perintah Impor CSV Kantor (`offices:import`) & Laporan Kantor | Membuat perintah artisan `offices:import` (mendukung `--dry-run`) dan `offices:report` beserta 3 kantor sampel dari situs resmi. | `FR-A1`–`FR-A5` | Impor CSV berjalan idempoten, relasi induk-anak tersambung, dan tes pencarian salah ketik lulus. | **M** | `database`, `publik` | `BL-3.2` |
| **BL-3.5** | Tinjauan Skema Database & Audit Privasi Tahap 3 | Mencocokkan `docs/uml/erd.md` terhadap migrasi aktual serta menjalankan pemeriksaan `/cek-privasi`. | `NFR-4`, `NFR-8` | `docs/11-selisih-skema.md` dan `docs/12-cek-privasi-tahap3.md` tersedia, seluruh tes hijau. | **S** | `database`, `privasi` | `BL-3.3`, `BL-3.4` |

---

## 3. Tahap 4: Portal Publik (SELESAI)

| Kode | Judul Item | Deskripsi Satu Kalimat | FR / NFR Terkait | Kriteria Selesai | Estimasi | Label | Ketergantungan | Status |
| :--- | :--- | :--- | :--- | :--- | :---: | :--- | :--- | :---: |
| **BL-4.1** | Layout Publik, Design Tokens Tailwind 4, & Komponen Blade | Menerapkan *design tokens* di `resources/css/app.css`, membuat layout utama dengan banner prototipe, dan membangun 14 komponen Blade aksesibel. | `FR-B5`, `NFR-2`, `NFR-7` | Seluruh halaman *sitemap* mengembalikan status `200`, memiliki `<h1>` tunggal, dan fokus keyboard terlihat jelas. | **M** | `publik`, `desain` | Tahap 2 & 3 selesai | **SELESAI** |
| **BL-4.2** | Service `OfficeSearch`, `GuideResolver`, dan `BusinessHours` | Mengimplementasikan logika pencarian kantor PostgreSQL, resolusi aturan panduan santunan per skenario/rezim, dan status jam layanan beserta *caching*. | `FR-A1`, `FR-A5`, `FR-B1`, `FR-B2`, `NFR-1` | Tes unit/fitur untuk 4 skenario x 3 jenis perlindungan dan `BusinessHours` lulus dengan jumlah query tetap. | **M** | `publik`, `database` | `BL-3.3`, `BL-3.4` | **SELESAI** |
| **BL-4.3** | Halaman Direktori Kantor (`/kantor`) & Detail Kantor (`/kantor/{slug}`) | Membangun komponen Livewire pencarian/filter kantor dan halaman detail kantor dengan peta Leaflet malas (*lazy-loaded*) serta penanganan nilai kosong. | `FR-A1`–`FR-A5`, `NFR-1`, `NFR-7` | Pencarian, filter URL, detail kantor tanpa jam/koordinat, dan 404 untuk kantor nonaktif lulus uji di 390px & 1280px. | **M** | `publik` | `BL-4.1`, `BL-4.2` | **SELESAI** |
| **BL-4.4** | Wizard Panduan Santunan (`/panduan-santunan`) & Versi Cetak | Membangun wizard 3 langkah Livewire dengan daftar dokumen centang, perbandingan 2 rezim saat memilih "Tidak tahu", dan tampilan cetak rapi. | `FR-B1`, `FR-B2`, `FR-B3`, `FR-B5` | Semua kombinasi wizard bekerja, bebas kata terlarang & bebas nominal *hardcode* di view, serta versi cetak memuat penafian. | **L** | `publik` | `BL-4.1`, `BL-4.2` | **SELESAI** |
| **BL-4.5** | Halaman Beranda, Dasar Hukum, FAQ, Berita, Kanal Resmi, & Kebijakan | Membangun halaman `/`, `/dasar-hukum`, `/faq`, `/berita`, `/kanal-resmi`, `/privasi`, dan `/penafian` yang seluruh datanya bersumber dari database. | `FR-B4`, `FR-D1`, `FR-D2`, `FR-D3` | Seluruh halaman tampil benar di 390px & 1280px, tautan keluar memakai `rel="noopener noreferrer"`, dan tes lulus. | **M** | `publik` | `BL-4.3`, `BL-4.4` | **SELESAI** |
| **BL-4.6** | SEO Dasar, Sitemap, Kontrol Pengindeksan, & Polishing Responsif | Mengatur meta tag SEO, `robots.txt` dan `sitemap.xml` dengan sakelar `APP_ALLOW_INDEXING`, serta merapikan tampilan di 5 lebar layar (360px–1440px). | `NFR-1`, `NFR-2`, `NFR-7` | Tidak ada scroll horizontal di semua lebar layar dan `docs/13-catatan-polishing.md` tersedia. | **S** | `publik`, `desain` | `BL-4.5` | **SELESAI** |

---

## 4. Tahap 5: Layanan Konsultasi Klaim Santunan

| Kode | Judul Item | Deskripsi Satu Kalimat | FR / NFR Terkait | Kriteria Selesai | Estimasi | Label | Ketergantungan |
| :--- | :--- | :--- | :--- | :--- | :---: | :--- | :--- |
| **BL-5.1** | Service Kode Tiket, PIN, SLA, dan Kelas Action Konsultasi [SELESAI] | Membangun `TicketCodeGenerator`, `PinService` (anti-enumerasi & lockout 5x), `Sla` (hari kerja & jeda `waiting_requester`), serta 8 kelas `Action` transaksional. | `FR-C1`–`FR-C6`, `NFR-3`, `NFR-4` | Seluruh tes transisi status, lockout PIN, enkripsi, perhitungan SLA, dan pemeriksaan tanpa data pribadi di log lulus. | **L** | `konsultasi`, `keamanan`, `privasi` | Tahap 3 selesai |
| **BL-5.2** | Formulir Pengiriman Konsultasi Publik (`/konsultasi`) [SELESAI] | Membangun formulir Livewire dengan peringatan larangan NIK/KTP, *honeypot*, *throttle*, persetujuan berversi, dan halaman konfirmasi kode+PIN sekali tampil (`no-store`). | `FR-C1`, `FR-C2`, `NFR-3`, `NFR-4` | Kirim valid menghasilkan tiket, muat ulang tidak menampilkan PIN lagi, dan tes validasi/throttle lulus. | **M** | `konsultasi`, `privasi` | `BL-4.1`, `BL-5.1` |
| **BL-5.3** | Halaman Pelacakan Tiket (`/konsultasi/lacak`), Balasan, & Penilaian [SELESAI] | Membangun alur verifikasi Kode+PIN dengan sesi sementara 30 menit, tampilan percakapan tanpa catatan internal, kolom balasan penanya, dan form penilaian 1–5. | `FR-C3`, `FR-C8`, `NFR-3` | Pesan galat kode/PIN salah identik, catatan internal tidak pernah bocor di HTML, dan penilaian hanya bisa dikirim sekali. | **M** | `konsultasi`, `keamanan` | `BL-5.2` |
| **BL-5.4** | Notifikasi Email Antrean Tanpa Data Pribadi [SELESAI] | Membuat kelas notifikasi `ShouldQueue` untuk penanya, petugas kantor, dan ringkasan SLA admin kantor tanpa menyertakan PIN maupun isi pesan. | `FR-C4`, `NFR-4` | Tes `Notification::fake()` membuktikan isi email bebas data pribadi/PIN dan penanya tanpa email tidak memicu galat. | **M** | `konsultasi`, `privasi` | `BL-5.1` |
| **BL-5.5** | Fitur Lampiran Privat Opsional (`attachments_enabled`) [DITUNDA FASE 2] | Ditunda ke Fase 2 per ADR 0002 dan Prompt F1 guna meminimalkan risiko kepatuhan berkas identitas di prototipe riset TA. | `FR-C7`, `NFR-3` | Pengaturan lampiran dinonaktifkan secara aman; skema siap diaktifkan pada Fase 2. | **M** | `konsultasi`, `keamanan` | `BL-5.2`, `BL-5.3` |
| **BL-5.6** | Job Terjadwal SLA, Tutup Otomatis, & Anonimisasi [SELESAI] | Membuat perintah artisan terjadwal `consultations:close-stale`, `consultations:flag-sla`, `consultations:anonymize`, dan `consultations:anonymize-one`. | `FR-C9`, `FR-C10`, `NFR-4` | Seluruh perintah mendukung `--dry-run`, terdaftar di scheduler, dan lulus pengujian `travelTo()` di Pest. | **M** | `konsultasi`, `privasi` | `BL-5.1` |

---

## 5. Tahap 6: Panel Admin (Filament), Peran, Dasbor, dan Audit

| Kode | Judul Item | Deskripsi Satu Kalimat | FR / NFR Terkait | Kriteria Selesai | Estimasi | Label | Ketergantungan |
| :--- | :--- | :--- | :--- | :--- | :---: | :--- | :--- |
| **BL-6.1** | Konfigurasi Panel Admin, Keamanan Login, 2FA, & Resource Pengguna [SELESAI] | Mengatur tema dan keamanan login `/admin`, dukungan 2FA, serta pengelolaan akun pengguna dengan pembatasan ketat untuk `branch_admin` dan `super_admin`. | `FR-E1`, `FR-E2`, `FR-E3`, `FR-E6` | Pengguna nonaktif ditolak masuk, `branch_admin` hanya bisa mengelola `officer` kantornya, dan audit login tercatat. | **M** | `admin`, `keamanan` | Tahap 3 selesai |
| **BL-6.2** | Resource Kantor, Jam Layanan, Verifikasi, & Impor CSV Admin [SELESAI] | Membangun pengelolaan profil kantor dan `office_hours`, aksi "Tandai terverifikasi", serta impor CSV kantor dengan pratinjau untuk `super_admin`. | `FR-A1`–`FR-A5`, `FR-E2`, `FR-E3` | `branch_admin` hanya dapat mengubah kantornya sendiri, cache dibersihkan otomatis, dan audit tercatat. | **M** | `admin` | `BL-3.4`, `BL-6.1` |
| **BL-6.3** | Resource Peraturan, Besaran Santunan, Aturan Klaim, & Versi Baru [SELESAI] | Membangun antarmuka khusus `super_admin` untuk memverifikasi data hukum dan membuat versi aturan baru tanpa menimpa versi lama yang sudah terverifikasi. | `FR-B2`, `FR-B4`, `FR-E3`, `NFR-10` | Hanya `super_admin` yang dapat mengakses, aksi verifikasi wajib mengisi `source_url`, dan versi baru menutup `effective_to` lama. | **M** | `admin` | `BL-4.2`, `BL-6.1` |
| **BL-6.4** | Resource FAQ, Berita/Himbauan, Balasan Siap Pakai, & Pengaturan [SELESAI] | Membangun pengelolaan FAQ, berita (dengan sanitasi HTML), templat balasan siap pakai, serta halaman pengaturan sistem (`consent_version`, SLA, retensi). | `FR-C5`, `FR-D1`–`FR-D3` | Editor berita membuang tag `<script>`/`<iframe>` dan perubahan teks persetujuan menaikkan `consent_version`. | **M** | `admin` | `BL-6.1` |
| **BL-6.5** | Kotak Masuk Tiket Konsultasi Petugas & Aksi Penanganan [SELESAI] | Membangun daftar tiket tanpa data pribadi, tampilan detail dengan pencatatan audit `consultation.viewed`, seluruh aksi penanganan/eskalasi, dan aksi anonimisasi. | `FR-C5`, `FR-C6`, `FR-C10`, `FR-E2`, `FR-E3` | Tiket kantor lain tidak muncul di daftar dan mengembalikan `403` via URL; pembukaan detail mencatat audit. | **L** | `admin`, `konsultasi`, `privasi` | `BL-5.1`–`BL-5.6`, `BL-6.4` |
| **BL-6.6** | Dasbor Statistik Agregat, Ekspor CSV, & Penampil Jejak Audit [SELESAI] | Membangun widget agregat dasbor per cakupan kantor, ekspor laporan CSV murni agregat, dan penampil `audit_logs` *read-only* untuk `super_admin`. | `FR-E3`, `FR-E4`, `FR-E5` | Hasil `EXPLAIN ANALYZE` tercatat di `docs/14-catatan-query.md`, dan CSV terbukti bebas dari kolom data pribadi. | **M** | `admin`, `privasi` | `BL-6.5` |
| **BL-6.7** | Pengujian Matriks Otorisasi Lintas Panel Admin [SELESAI] | Menguji seluruh kombinasi peran (`officer`, `branch_admin`, `super_admin`, nonaktif, tamu) terhadap setiap halaman dan aksi Filament untuk kantor sendiri dan kantor lain. | `FR-E2`, `NFR-3` | `docs/15-hasil-uji-otorisasi.md` tersedia dan 100% sel matriks otorisasi lulus di Pest. | **S** | `admin`, `keamanan` | `BL-6.1`–`BL-6.6` |

---

## 6. Tahap 7: QA, Aksesibilitas, Performa, Keamanan, Privasi, dan UAT

| Kode | Judul Item | Deskripsi Satu Kalimat | FR / NFR Terkait | Kriteria Selesai | Estimasi | Label | Ketergantungan |
| :--- | :--- | :--- | :--- | :--- | :---: | :--- | :--- |
| **BL-7.1** | QA Fungsional Menyeluruh & Pengujian Responsif [SELESAI] | Menyusun tabel rencana uji (`docs/16-rencana-uji.md`) dan menjalankan pengujian di lebar 360px, 390px, 768px, dan 1280px untuk seluruh kriteria penerimaan. | Semua FR, `NFR-7`, `NFR-8` | Semua kasus uji berstatus lulus dan setiap bug yang ditemukan telah diperbaiki disertai tes regresi Pest. | **M** | `keamanan`, `publik`, `konsultasi` | Tahap 4–6 selesai |
| **BL-7.2** | Audit dan Perbaikan Aksesibilitas (WCAG 2.2 AA) [SELESAI] | Menjalankan audit Lighthouse/axe serta pemeriksaan navigasi keyboard, kontras, fokus, dan zoom 200% pada seluruh alur utama. | `NFR-2` | `docs/17-audit-aksesibilitas.md` tersedia dan skor Lighthouse Accessibility mencapai >= 95. | **M** | `publik`, `desain` | `BL-7.1` |
| **BL-7.3** | Audit dan Optimasi Performa Aplikasi & Query PostgreSQL [SELESAI] | Mengukur LCP, CLS, jumlah query, dan `EXPLAIN ANALYZE` pada ribuan baris uji, serta mengoptimalkan aset dan cache. | `NFR-1` | `docs/18-audit-performa.md` tersedia, skor Lighthouse Performance mobile >= 90, LCP < 2,5 detik, tanpa N+1 query. | **M** | `publik`, `database` | `BL-7.1` |
| **BL-7.4** | Audit Keamanan Aplikasi (OWASP Top 10) [SELESAI] | Meninjau dan memperbaiki seluruh potensi kerentanan kontrol akses, autentikasi, XSS/injeksi, kriptografi, header keamanan, unggahan, dan dependensi. | `NFR-3` | `docs/19-audit-keamanan.md` tersedia tanpa temuan tingkat tinggi/sedang yang tersisa. | **M** | `keamanan` | `BL-7.1` |
| **BL-7.5** | Tinjauan Kepatuhan Teknis Privasi (Prinsip UU PDP) [SELESAI] | Menyusun inventaris data pribadi, pemeriksaan minimisasi/enkripsi/retensi, alur penanganan insiden, dan daftar pertanyaan untuk bagian hukum. | `NFR-4` | `docs/20-tinjauan-privasi.md` tersedia lengkap dengan rekomendasi untuk setiap celah. | **S** | `privasi` | `BL-7.4` |
| **BL-7.6** | Penyiapan Instrumen UAT dan Kuesioner SUS [SELESAI] | Menyiapkan skenario tugas UAT, lembar observasi, kuesioner SUS, lembar rekap rumus SUS (kosong tanpa mengarang data), dan seeder data uji fiktif. | `NFR-6` | Seluruh berkas di `docs/uat/` siap digunakan untuk responden nyata tanpa ada angka hasil rekayasa. | **S** | `perancangan` | `BL-7.1` |
| **BL-7.7** | Review Akhir Pra-Rilis [SELESAI] | Memeriksa sisa kode debugging, kelengkapan verifikasi hukum, kesesuaian dengan seluruh tujuan/FR, dan menyusun daftar prioritas pra-rilis. | Semua FR & NFR | `docs/21-review-akhir.md` tersedia dan seluruh item wajib sebelum rilis telah dituntaskan. | **S** | `deploy`, `keamanan` | `BL-7.2`–`BL-7.6` |

---

## 7. Tahap 8: Deploy, CI/CD, Backup, Dokumentasi, dan Serah Terima

| Kode | Judul Item | Deskripsi Satu Kalimat | FR / NFR Terkait | Kriteria Selesai | Estimasi | Label | Ketergantungan |
| :--- | :--- | :--- | :--- | :--- | :---: | :--- | :--- |
| **BL-8.1** | Runbook Penyiapan Server & Konfigurasi Nginx/Systemd [SELESAI] | Menyusun panduan langkah demi langkah penyiapan server Ubuntu LTS, PHP-FPM, PostgreSQL, Nginx, HTTPS Certbot, dan queue worker. | `NFR-3`, `NFR-5` | `docs/22-server-setup.md` dan contoh konfigurasi di `deploy/` tersedia tanpa kredensial rahasia. | **M** | `deploy` | Tahap 7 selesai |
| **BL-8.2** | Workflow GitHub Actions CI & Deploy Otomatis [SELESAI] | Membuat `.github/workflows/ci.yml` (uji di PostgreSQL pada setiap PR) dan `.github/workflows/deploy.yml` (rilis dengan rollback otomatis bila `/up` gagal). | `NFR-5`, `NFR-8` | Kedua berkas YAML valid dan dokumentasi proses deploy/rollback tertulis di `README.md`. | **M** | `deploy` | `BL-8.1` |
| **BL-8.3** | Skrip Backup Terenkripsi & Uji Pemulihan Otomatis [SELESAI] | Membuat `deploy/backup.sh` (`pg_dump` + enkripsi `age`/GPG), prosedur `docs/23-backup-restore.md`, dan skrip uji pulih otomatis ke database sementara. | `NFR-3`, `NFR-4`, `NFR-5` | Skrip backup/uji pulih teruji di lingkungan lokal dan kebijakan data terhapus vs backup terdokumentasi. | **M** | `deploy`, `privasi` | `BL-8.1` |
| **BL-8.4** | Panduan Pengguna Publik, Petugas, Admin Kantor, & Pengelola [SELESAI] | Menyusun 5 panduan operasional berbahasa sederhana untuk pengguna publik, petugas layanan, admin kantor, admin pusat, dan pengelola sistem. | `FR-C5`, `FR-E1`–`FR-E5` | `docs/PANDUAN-*.md` tersedia lengkap dengan langkah bernomor. | **M** | `deploy` | Tahap 6 selesai |
| **BL-8.5** | Bahan Laporan Penelitian / Tugas Akhir (`docs/laporan/`) [SELESAI] | Menyusun naskah Bab Analisis, Perancangan, Implementasi, Pengujian, Daftar Sumber, serta Keterbatasan & Saran yang bersumber murni dari artefak nyata di repo. | Semua FR & NFR | Seluruh berkas di `docs/laporan/` tersedia dan bagian yang menunggu responden nyata bertanda `[BELUM ADA DATA]`. | **L** | `perancangan` | Tahap 7 selesai |
| **BL-8.6** | Rilis `v1.0.0`, Changelog, & Rencana Pemeliharaan / Fase 2 [SELESAI] | Menyusun `CHANGELOG.md`, `docs/24-rencana-fase-2.md`, jadwal pemeliharaan berkala, dan menyiapkan perintah Git tag `v1.0.0`. | `NFR-8`, `NFR-10` | `CHANGELOG.md` dan `docs/24-rencana-fase-2.md` siap, versi di `composer.json`/`package.json` adalah `1.0.0`. | **S** | `deploy` | `BL-8.1`–`BL-8.5` |

---

## 8. Cara Membuat Milestone dan Issue di GitHub

Jika repositori telah dihubungkan ke GitHub (`git remote add origin <URL_REPO>`) dan GitHub CLI (`gh`) telah terpasang serta terautentikasi (`gh auth login`), milestone dan issue dapat dibuat secara otomatis maupun manual:

1. **Membuat Label Standar:**
   ```bash
   gh label create perancangan --color 0E8A16 --force
   gh label create desain --color 5319E7 --force
   gh label create database --color 1D76DB --force
   gh label create publik --color 0052CC --force
   gh label create konsultasi --color FBCA04 --force
   gh label create admin --color D93F0B --force
   gh label create keamanan --color B60205 --force
   gh label create privasi --color E99695 --force
   gh label create deploy --color 006B75 --force
   ```
2. **Membuat Issue dari Tabel Backlog:**
   Gunakan tombol **New Issue** di tab **Issues** GitHub (memakai templat `.github/ISSUE_TEMPLATE/feature_request.md`) atau perintah:
   ```bash
   gh issue create --title "[BL-3.1] Migrasi Skema PostgreSQL Lengkap" --label "database" --body "Lihat spesifikasi di docs/03-backlog.md"
   ```
