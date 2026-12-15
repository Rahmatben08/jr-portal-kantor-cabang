# Panduan Pelaksanaan User Acceptance Testing (UAT)

- **Judul Proyek:** Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)
- **Penyusun:** Ghali Rahmat Ben Bela
- **Program Studi:** D-IV Manajemen Informatika, Politeknik Negeri Sriwijaya
- **Tahun Akademik:** 2026
- **Dasar Kebutuhan:** `NFR-6` (Pengujian Penerimaan Pengguna & Pengukuran Usability)

---

## 1. Tujuan Pengujian

Pengujian Penerimaan Pengguna (*User Acceptance Testing* - UAT) bertujuan untuk:
1. Memvalidasi bahwa seluruh fitur yang dibangun telah memenuhi kebutuhan fungsional masyarakat dan staf operasional PT Jasa Raharja (Persero).
2. Mengidentifikasi kendala kegunaan (*usability issues*), hambatan kognitif, dan ambiguitas label antarmuka saat pengguna berinteraksi langsung dengan sistem.
3. Mengukur tingkat kepuasan dan kebergunaan sistem secara objektif menggunakan instrumen baku **System Usability Scale (SUS)**.

---

## 2. Target Jumlah dan Kriteria Responden

Sesuai Keputusan Final Proyek (`todo-konfirmasi.md` Butir 10), evaluasi melibatkan responden nyata dengan pembagian sasaran sebagai berikut:

### A. Sesi Uji Skenario Tugas Observasi (Target: 5–8 Responden)
- **Responden Publik / Masyarakat:** Warga berusia 17–60 tahun yang mampu mengoperasikan peramban ponsel cerdas (*smartphone*) atau laptop untuk menjalankan 5 tugas publik (`02-skenario-tugas-publik.md`).
- **Responden Peran Petugas / Pengelola:** Staf pelayanan atau partisipan terlatih yang menjalankan 5 tugas operasional panel admin menggunakan akun simulasi fiktif (`03-skenario-tugas-petugas.md`).

### B. Kuesioner System Usability Scale / SUS (Target: 20–30 Responden)
- Responden nyata yang telah mencoba alur utama portal (termasuk peserta sesi uji tugas di atas ditambah responden penguji mandiri) dan mengisi 10 pernyataan baku SUS (`05-kuesioner-sus.md`) secara jujur setelah berinteraksi dengan sistem.

---

## 3. Langkah Operasional Pengujian

1. **Tahap Pra-Uji (Penyiapan Data Simulasi, Briefing & Informed Consent):**
   - Siapkan data uji fiktif menggunakan seeder UAT: `php artisan db:seed --class=UatScenarioSeeder`.
   - Fasilitator menjelaskan tujuan penelitian Tugas Akhir tanpa mendemonstrasikan cara mengklik tombol (membiarkan responden bereksplorasi mandiri).
   - Menjelaskan bahwa yang diuji adalah keandalan sistem, bukan kemampuan responden.
   - Responden menyetujui lembar persetujuan serta aturan penggunaan data fiktif (tanpa NIK/KK/rekening asli).
2. **Tahap Pelaksanaan Tugas (Task Execution):**
   - Responden menerima lembar skenario tugas bernomor dan menjalankannya secara berurutan.
   - Fasilitator mencatat waktu tempuh (*time on task* dalam detik) dan status penyelesaian pada lembar observasi (`04-lembar-observasi.md` / kolom `completed` pada `templat-observasi-tugas.csv`) menggunakan kode `S` (*Sukses Mandiri*), `SB` (*Sukses dengan Bantuan*), atau `G` (*Gagal*) — maupun nilai biner `1` (berhasil) / `0` (gagal).
3. **Tahap Pasca-Uji (Kuesioner SUS & Wawancara Singkat):**
   - Responden mengisi 10 butir pernyataan kuesioner SUS (skala 1–5) secara mandiri (`05-kuesioner-sus.md` / `templat-jawaban-sus.csv`) serta memberikan masukan kualitatif.
4. **Tahap Pengolahan Data Otomatis (Rekapitulasi Skor SUS & Tugas):**
   - Setelah berkas CSV terisi data responden nyata, jalankan perintah kalkulasi otomatis:
     ```bash
     php artisan uat:calculate-sus docs/uat/templat-jawaban-sus.csv --tasks=docs/uat/templat-observasi-tugas.csv
     ```
   - Opsi `--tasks=` membaca status `S`/`SB`/`G` (serta `1`/`0` atau `ya`/`tidak`), lalu menampilkan tabel agregasi per `task_code` (jumlah percobaan, `S`, `SB`, `G`, keberhasilan mandiri, keberhasilan termasuk bantuan, dan rata-rata waktu tempuh) beserta jumlah responden unik.
   - Salin hasil perhitungan *Completion Rate*, *Mean Time on Task*, *Rata-rata Skor SUS*, dan *Adjective Rating* ke `06-rekap-rumus-sus.md` serta Bagian 4.3 `docs/laporan/04-bab-4-hasil-dan-pembahasan.md`.

---

## 4. Etika Penelitian & Integritas Data

- **Larangan Fabrikasi:** Data hasil uji tidak boleh direkayasa, dikarang, atau dimanipulasi. Seluruh angka responden wajib bersumber dari sesi pengujian nyata.
- **Kerahasiaan Identitas:** Identitas responden disamarkan menggunakan kode responden (`R-01`, `R-02`, dst.).
- **Data Uji Fiktif:** Selama sesi pengujian, responden dilarang memasukkan NIK atau nomor rekening asli; sistem menyediakan akun dan skenario simulasi yang sepenuhnya aman.
