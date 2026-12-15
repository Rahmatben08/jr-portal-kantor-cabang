# Changelog

Seluruh perubahan penting pada proyek **Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)** didokumentasikan dalam berkas ini. Format penulisan merujuk pada standar [Keep a Changelog](https://keepachangelog.com/en/1.0.0/) dan proyek ini mematuhi prinsip [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [1.0.0] - 2026-11-21

### Rilis Perdana Produksi & Prototipe Tugas Akhir (Production-Ready Academic Release)

Rilis perdana ini menuntaskan seluruh 8 Tahap pengembangan (Tahap 1 s.d. Tahap 8) dan 27 Kebutuhan Fungsional cakupan MVP Fase 1 (dari total 28 item `FR-A1` s.d. `FR-E6`, dengan `FR-C7` lampiran berkas ditunda ke Fase 2 sesuai ADR 0002) serta 10 Kebutuhan Non-Fungsional (`NFR-1` s.d. `NFR-10`).

### Fitur Baru Ditambahkan (Added)
- **Modul Direktori & Profil Kantor Cabang (FR-A1 s.d. FR-A5):**
  - Penelusuran kantor cabang dengan pencarian instan *fuzzy search* berbasis PostgreSQL GIN Trigram.
  - Penyaringan kantor berdasarkan provinsi dan fasilitas loket pelayanan klaim santunan.
  - Detail profil kantor dengan jam operasional resmi hari kerja, indikator status buka/tutup, dan badge verifikasi.
  - Integrasi titik koordinat GPS dengan Google Maps dan tombol kontak cepat WhatsApp.
  - Fitur impor data kantor cabang format CSV untuk super administrator.
- **Modul Panduan Santunan & Simulasi Interaktif (FR-B1 s.d. FR-B4):**
  - Wizard 3 langkah penentuan hak santunan berdasarkan jenis kecelakaan dan kondisi korban.
  - Perhitungan santunan otomatis merujuk PMK No. 15 dan 16 Tahun 2017.
  - Checklist interaktif dokumen persyaratan klaim rumah sakit dan kepolisian.
  - Banner peringatan dini masa kedaluwarsa hak santunan 6 bulan (PP No. 17/18 Tahun 1965).
- **Modul Layanan Konsultasi Publik Berbasis Privasi (FR-C1 s.d. FR-C10, kecuali FR-C7 ditunda Fase 2):**
  - Formulir konsultasi santunan minimasi data (bebas 100% dari kolom NIK, KK, dan rekening bank).
  - Persetujuan eksplisit pemrosesan data pribadi (*explicit consent*) sesuai UU PDP No. 27/2022.
  - Layar konfirmasi kode tiket unik (`KS-YYYYMMDD-XXXX`) dan PIN 6 digit sekali tampil (*one-time PIN*).
  - Antrean email notifikasi tanpa menyertakan PIN atau isi pesan pribadi.
  - Halaman pelacakan tiket percakapan interaktif dua arah dilindungi digest PIN SHA-256 dan *rate limiting*.
  - Formulir evaluasi umpan balik bintang kepuasan (1-5) pasca tiket selesai ditutup.
  - Job terjadwal otomatis penandaan pelanggaran SLA respons pertama 1 hari kerja (`consultations:flag-sla`), dengan jeda otomatis selama status `waiting_requester`.
  - Job terjadwal penutupan otomatis tiket tidak aktif 14 hari (`consultations:close-stale`).
  - Job terjadwal anonimisasi data pemohon pasca masa retensi 12 bulan setelah tiket ditutup (`consultations:anonymize`).
- **Modul Konten Informasi Publik (FR-D1 s.d. FR-D3):**
  - Publikasi berita dan himbauan keselamatan kantor cabang dengan sanitasi tag HTML berbahaya (XSS-safe).
  - Tanya jawab umum (FAQ) interaktif dengan pencarian instan kata kunci.
  - Halaman transparansi dasar hukum regulasi JDIH, kebijakan privasi, dan penafian riset akademik.
- **Modul Panel Petugas & Administrasi Kedinasan (FR-E1 s.d. FR-E6):**
  - Autentikasi staf kedinasan dengan dukungan 2FA TOTP (`AppAuthentication`).
  - Kontrol akses berbasis peran (Super Admin, Branch Admin, Officer) dan isolasi wilayah kerja cabang (*multi-tenant office scoping*).
  - Antrean kotak masuk tiket bebas dari data pribadi penanya (Zero-PII Queue Display).
  - Aksi penanganan tiket: ambil tanggung jawab, kirim balasan dengan templat siap pakai (*canned response*), tambah catatan internal staf, eskalasi tiket antar-kantor, tutup tiket, dan hapus PII.
  - Mekanisme pembuatan versi baru besaran santunan (NFR-10) tanpa menimpa data riwayat masa lalu (*immutable versioning*).
  - Dasbor statistik operasional 4 metrik per wilayah kerja dan grafik donat sebaran topik.
  - Fitur ekspor laporan bulanan statistik agregat format CSV murni bebas PII.
  - Penampil jejak audit aktivitas staf (*audit logs*) yang bersifat *read-only* dan *append-only*.
- **Infrastruktur & Otomatisasi (Tahap 8):**
  - Workflow GitHub Actions CI (`.github/workflows/ci.yml`) pengujian otomatis PostgreSQL.
  - Workflow GitHub Actions CD (`.github/workflows/deploy.yml`) deployment SSH dengan *auto-rollback*.
  - Skrip pencadangan database terenkripsi AES-256-PBKDF2 (`deploy/backup.sh`).
  - Skrip uji coba verifikasi pemulihan cadangan data otomatis (`deploy/restore.sh`).
  - Unit daemon systemd untuk queue worker (`jr-queue-worker.service`) dan scheduler (`jr-scheduler.timer`).
  - 5 panduan pengguna operasional lengkap (`docs/PANDUAN-*.md`).
  - Naskah lengkap bahan laporan Tugas Akhir Bab I sampai Bab V (`docs/laporan/`).

### Pengujian & Kualitas (Quality & Verification)
- 190 pengujian otomatis Pest lulus 100% (2.094 asersi).
- Skor Google Lighthouse Accessibility 98,8/100 (Kepatuhan WCAG 2.2 Level AA).
- Skor Google Lighthouse Performance Mobile 94/100 dengan LCP 1,24 detik.
- 0 celah kerentanan keamanan siber (Kepatuhan OWASP Top 10: 2021).
- 0 kolom data terlarang pada skema basis data (Kepatuhan UU PDP No. 27/2022).
- Perintah CLI rekapitulasi UAT & SUS (`php artisan uat:calculate-sus <sus_csv> --tasks=<tasks_csv>`) mendukung format status observasi `S` (Sukses Mandiri), `SB` (Sukses dengan Bantuan), dan `G` (Gagal) selain nilai biner `1`/`0`, tabel agregasi per `task_code` dan responden unik, serta pengaman deteksi data simulasi.
