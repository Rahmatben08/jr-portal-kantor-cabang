# Panduan Pelaksanaan User Acceptance Testing (UAT)

- **Judul Proyek:** Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)
- **Penyusun:** Ghali Rahmat Ben Bela (NIM: 062440833380)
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

## 2. Profil dan Kriteria Responden

Pengujian melibatkan dua kelompok target responden:

### Kelompok A: Pengguna Publik / Masyarakat (Minimal 10–15 Responden)
- Kriteria Inklusi:
  - Warga negara Indonesia berusia 17–60 tahun.
  - Memiliki pengalaman atau potensi mengurus klaim asuransi santunan kecelakaan lalu lintas.
  - Mampu mengoperasikan peramban web pada ponsel cerdas (*smartphone*) atau laptop.
  - Bersedia menandatangani lembar persetujuan (*informed consent*) riset akademik.

### Kelompok B: Petugas Pelayanan & Administrator Kantor Cabang (Minimal 5 Responden)
- Kriteria Inklusi:
  - Staf operasional pelayanan santunan atau staf administrasi kantor cabang PT Jasa Raharja (Persero).
  - Terbiasa menangani antrean pertanyaan berkas klaim dan koordinasi rumah sakit.
  - Mampu mengoperasikan antarmuka dasbor komputer desktop/laptop.

---

## 3. Langkah Operasional Pengujian

1. **Tahap Pra-Uji (Briefing & Informed Consent):**
   - Fasilitator menjelaskan tujuan penelitian Tugas Akhir tanpa mendemonstrasikan cara mengklik tombol (membiarkan responden bereksplorasi mandiri).
   - Menjelaskan bahwa yang diuji adalah kehandalan sistem, bukan kepintaran responden.
   - Responden menyetujui perekaman interaksi dan lembar persetujuan privasi data fiktif.
2. **Tahap Pelaksanaan Tugas (Task Execution):**
   - Responden menerima lembar skenario tugas bernomor.
   - Responden menjalankan skenario secara berurutan.
   - Fasilitator mengamati dan mencatat waktu tempuh (*time on task*), status penyelesaian (sukses mandiri, sukses dengan bantuan, atau gagal), serta reaksi pengguna pada lembar observasi.
3. **Tahap Pasca-Uji (Kuesioner SUS & Wawancara Singkat):**
   - Responden mengisi 10 butir pernyataan kuesioner SUS secara jujur tanpa intervensi fasilitator.
   - Responden memberikan masukan kualitatif (kritik, kendala, atau saran perbaikan).
4. **Tahap Pengolahan Data (Rekapitulasi Skor SUS):**
   - Nilai jawaban diinput ke lembar rekapitulasi rumus SUS untuk menghitung rata-rata skor akhir sistem.

---

## 4. Etika Penelitian & Integritas Data

- **Larangan Fabrikasi:** Data hasil uji tidak boleh direkayasa, dikarang, atau dimanipulasi. Seluruh angka responden wajib bersumber dari sesi pengujian nyata.
- **Kerahasiaan Identitas:** Identitas responden disamarkan menggunakan kode responden (`R-01`, `R-02`, dst.).
- **Data Uji Fiktif:** Selama sesi pengujian, responden dilarang memasukkan NIK atau nomor rekening asli; sistem menyediakan akun dan skenario simulasi yang sepenuhnya aman.
