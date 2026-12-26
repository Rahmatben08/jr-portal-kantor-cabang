# Petunjuk Penguji (1 Halaman) & Teks Siap Tempel Google Form UAT

- **Kode Dokumen:** UAT-GFORM-2026
- **Penyusun:** Ghali Rahmat Ben Bela (D-IV Manajemen Informatika, Politeknik Negeri Sriwijaya)
- **Status:** Siap digunakan untuk pengumpulan data responden nyata (belum ada jawaban yang direkam)
- **Catatan Keamanan:** Penguji publik **tidak diberi akun admin** dan **tidak diminta mengisi data pribadi asli** (NIK, nomor KTP, nomor KK, nomor rekening, atau alamat rumah asli).

---

## Bagian A — Petunjuk Satu Halaman untuk Penguji Publik

> *Cetak halaman ini atau kirim sebagai pesan pembuka kepada peserta uji.*

**Halo, terima kasih sudah bersedia membantu pengujian prototipe tugas akhir ini.**

Aplikasi yang Anda uji adalah **prototipe penelitian** *Portal Informasi Kantor Cabang dan Layanan Konsultasi Klaim Santunan* (bukan situs resmi PT Jasa Raharja). Yang diuji adalah **kemudahan dan kejelasan sistem**, bukan kemampuan Anda — jadi tidak ada jawaban benar atau salah.

**Sebelum mulai (2 menit):**
1. Buka tautan prototipe: `[URL_DEMO_UAT]` *(diisi oleh peneliti sebelum sesi dimulai)*.
2. Gunakan ponsel (lebar ~390 px) atau laptop/PC Anda seperti biasa.
3. **Aturan penting privasi:** Jangan pernah mengetik data pribadi asli (NIK, nomor KTP, nomor rekening, atau email/telepon pribadi bila tidak ingin). Untuk tugas formulir konsultasi, gunakan data fiktif seperti nama `Budi Uji`, email `budi.uji@example.test`, atau nomor `080000000000`.
4. Pengujian ini **hanya untuk halaman publik**. Anda tidak memerlukan login atau akun admin apa pun.

**Selama pengujian (±10–15 menit):**
1. Kerjakan **5 tugas singkat** pada bagian formulir di bawah ini secara berurutan.
2. Tidak perlu terburu-buru; bila ada tombol, istilah, atau halaman yang membingungkan, silakan catat pada pertanyaan terbuka.
3. Setelah selesai mencoba, isi **10 pernyataan penilaian (SUS)** dengan skala 1 (Sangat Tidak Setuju) sampai 5 (Sangat Setuju).
4. Tekan **Kirim**.

Terima kasih atas waktu dan masukan jujur Anda.

---

## Bagian B — Teks Siap Tempel Google Form

> *Salin setiap bagian di bawah ini langsung ke Google Form baru.*

### Judul Form
`Evaluasi Pengguna (UAT) — Prototipe Portal Informasi & Konsultasi Santunan`

### Deskripsi Form & Persetujuan Singkat (*Informed Consent*)
```text
Formulir ini digunakan untuk penelitian Tugas Akhir D-IV Manajemen Informatika, Politeknik Negeri Sriwijaya (Ghali Rahmat Ben Bela).

Yang Anda uji adalah prototipe akademik (BUKAN situs resmi PT Jasa Raharja). Partisipasi bersifat sukarela dan membutuhkan waktu sekitar 10–15 menit.

Perlindungan Data & Anonimitas:
- Jawaban dicatat menggunakan kode anonim (tanpa nama asli, NIK, nomor rekening, atau data sensitif lain).
- Selama mencoba formulir konsultasi pada situs demo, WAJIB gunakan data fiktif (contoh: nama "Penguji Demo", email "penguji@example.test", telepon "080000000000").
- Data hanya diolah secara agregat untuk kebutuhan penyusunan Bab IV Laporan Tugas Akhir.

Dengan mencentang pilihan persetujuan di bawah, Anda menyatakan bersedia berpartisipasi secara sukarela dan memahami ketentuan di atas.
```

### Pertanyaan Wajib Persetujuan (*Checkbox*)
- **Persetujuan Partisipasi** *(Wajib)*
  - `[ ]` Saya telah membaca penjelasan di atas, bersedia berpartisipasi secara sukarela, dan akan menggunakan data fiktif selama pengujian.

### Bagian 1 — Data Umum (Anonim)
1. **Kode Responden** *(Jawaban singkat, opsional — diisi fasilitator jika sesi terpandu, contoh: `R-01`)*
2. **Perangkat utama yang Anda gunakan** *(Pilihan ganda, wajib)*:
   - Ponsel Android
   - iPhone (iOS)
   - Laptop / PC Desktop
   - Tablet
3. **Rentang usia** *(Pilihan ganda, wajib)*:
   - 17–25 tahun
   - 26–35 tahun
   - 36–45 tahun
   - 46–60 tahun
   - > 60 tahun

### Bagian 2 — Lima Tugas Penguji Publik
*Untuk setiap tugas, gunakan pilihan ganda wajib:* `Berhasil mandiri (S)` | `Berhasil dengan bantuan (SB)` | `Tidak berhasil (G)`

1. **Tugas 1 (`SCN-01`) — Mencari Kantor & Jam Layanan:**
   Buka menu **Direktori Kantor**, cari kantor di kota **Palembang** (boleh coba ketik `palmbang` dengan sengaja salah ketik), buka profil kantor yang berlabel `(Data Fiktif)`, lalu periksa jam layanan serta tautan peta.
   - *(Opsional: berapa kira-kira waktu yang Anda butuhkan dalam detik, dan apakah ada kendala?)*
2. **Tugas 2 (`SCN-02`) — Simulasi Panduan Santunan (Wizard 3 Langkah):**
   Buka menu **Panduan Santunan**. Pilih skenario korban **luka-luka** akibat **tabrakan dua kendaraan di jalan raya**, lanjutkan ke hasil, lalu temukan batas maksimal (plafon) biaya perawatan, daftar dokumen syarat, dan batas waktu pengajuan **6 bulan**.
3. **Tugas 3 (`SCN-03`) — Mengajukan Konsultasi dengan Data Fiktif:**
   Buka menu **Konsultasi**, pilih kantor cabang Palembang, pilih topik dokumen persyaratan, isi **data fiktif** (contoh: `Penguji Demo`, `penguji@example.test`), tulis pertanyaan singkat tanpa NIK, centang persetujuan privasi, lalu kirim formulir.
4. **Tugas 4 (`SCN-04`) — Menyimpan Kode Tiket & PIN Sekali Tampil:**
   Pada halaman konfirmasi, salin atau catat **Kode Tiket** (`KS-...`) dan **PIN 6 digit** yang muncul satu kali. Coba muat ulang (*refresh*) halaman tersebut dan perhatikan apakah PIN masih ditampilkan.
5. **Tugas 5 (`SCN-05`) — Melacak Tiket Konsultasi:**
   Buka menu **Lacak Tiket**, masukkan **Kode Tiket** dan **PIN 6 digit** dari Tugas 4, lalu buka halaman percakapan tiket tersebut *(jika petugas uji sudah membalas pada sesi terpandu, coba beri penilaian bintang 1–5)*.

### Bagian 3 — Kuesioner System Usability Scale (SUS) — 10 Butir Bahasa Indonesia
*Jenis pertanyaan di Google Form:* **Kisi pilihan ganda** (atau 10 pertanyaan **Skala linier** 1–5, Wajib).
*Keterangan skala:* `1 = Sangat Tidak Setuju (STS)` · `2 = Tidak Setuju (TS)` · `3 = Netral (N)` · `4 = Setuju (S)` · `5 = Sangat Setuju (SS)`.
*Referensi terjemahan:* Sharfina & Santoso (2016) dari instrumen John Brooke (1996).

1. **Q1:** Saya berpikir bahwa saya ingin sering menggunakan sistem ini.
2. **Q2:** Saya merasa sistem ini terlalu rumit untuk digunakan.
3. **Q3:** Saya merasa sistem ini mudah untuk digunakan.
4. **Q4:** Saya pikir saya membutuhkan bantuan orang teknis untuk dapat menggunakan sistem ini.
5. **Q5:** Saya menemukan bahwa berbagai fitur dalam sistem ini terintegrasi dengan baik.
6. **Q6:** Saya merasa ada terlalu banyak hal yang tidak konsisten pada sistem ini.
7. **Q7:** Saya membayangkan bahwa kebanyakan orang akan belajar menggunakan sistem ini dengan sangat cepat.
8. **Q8:** Saya merasa sistem ini sangat membingungkan saat digunakan.
9. **Q9:** Saya merasa sangat percaya diri menggunakan sistem ini.
10. **Q10:** Saya perlu mempelajari banyak hal terlebih dahulu sebelum saya dapat menggunakan sistem ini dengan baik.

### Bagian 4 — Dua Pertanyaan Terbuka
1. **Menurut Anda, fitur atau informasi apa yang paling membantu pada portal ini?** *(Paragraf, wajib)*
2. **Bagian mana yang masih membingungkan, terasa lambat, atau perlu diperbaiki?** *(Paragraf, wajib)*

---

## Bagian C — Templat Kosong Hasil & Pengolahan Data

Setelah data responden nyata terkumpul dari Google Form:
1. Ekspor jawaban ke berkas CSV lokal (di luar folder `dummy/`).
2. Salin kolom ke templat kosong resmi:
   - [templat-jawaban-sus.csv](templat-jawaban-sus.csv) (`respondent_id,q1,q2,q3,q4,q5,q6,q7,q8,q9,q10`)
   - [templat-observasi-tugas.csv](templat-observasi-tugas.csv) (`respondent_id,task_code,completed,duration_seconds,notes`)
3. Jalankan perintah rekapitulasi otomatis:
   ```bash
   php artisan uat:calculate-sus docs/uat/templat-jawaban-sus.csv --tasks=docs/uat/templat-observasi-tugas.csv
   ```
4. Pindahkan hasil perhitungan asli ke tabel kosong di [06-rekap-rumus-sus.md](06-rekap-rumus-sus.md) dan Bab IV laporan.

> **Penting:** Berkas di folder `docs/uat/dummy/` hanya merupakan **contoh ilustrasi** untuk menguji perintah CLI `uat:calculate-sus`, **bukan** data responden dan **tidak boleh** dimasukkan ke folder hasil maupun dikutip dalam laporan.
