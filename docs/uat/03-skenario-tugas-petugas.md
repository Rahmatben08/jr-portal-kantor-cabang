# Skenario Tugas UAT - Staf Petugas Pelayanan & Admin Kantor Cabang

- **Kode Dokumen:** UAT-SCN-ADM-2026
- **Target Partisipan:** Petugas Pelayanan Santunan & Administrator Kantor Cabang
- **Prasyarat Perangkat:** Komputer PC Desktop atau Laptop dengan resolusi minimal 1280px

---

## Petunjuk bagi Partisipan
Silakan jalankan tugas operasional di bawah ini menggunakan akun staf simulasi yang disediakan oleh fasilitator.

---

### Skenario Tugas 1: Autentikasi Staf Kedinasan & Masuk ke Panel Admin
- **Latar Belakang:** Anda adalah petugas pelayanan di Kantor Cabang Palembang yang baru memulai jam dinas kantor.
- **Tugas yang Diberikan:**
  1. Akses halaman `/admin/login`.
  2. Masukkan alamat email kedinasan dan kata sandi yang telah diberikan.
  3. Lakukan verifikasi kode 2FA (TOTP) jika diminta oleh sistem.
  4. Periksa ringkasan antrean tiket aktif pada Dasbor Statistik.
- **Kriteria Keberhasilan Tugas:** Berhasil login masuk ke panel Filament dan melihat 4 kartu statistik wilayah kerja Palembang.

---

### Skenario Tugas 2: Membuka Kotak Masuk & Mengambil Tanggung Jawab Tiket
- **Latar Belakang:** Terdapat permohonan konsultasi baru dari warga mengenai berkas kuitansi rumah sakit mitra.
- **Tugas yang Diberikan:**
  1. Buka menu navigasi **Kotak Masuk Tiket**.
  2. Perhatikan daftar tabel antrean (pastikan tidak ada kebocoran NIK/nama/kontak pemohon di tabel).
  3. Buka detail tiket yang berstatus `Baru`.
  4. Lakukan aksi **Ambil Tanggung Jawab** (*Assign to Me*) agar tiket beralih ke nama Anda.
- **Kriteria Keberhasilan Tugas:** Status tiket berubah menjadi `Dalam Proses` dan petugas penanggung jawab tercatat nama Anda.

---

### Skenario Tugas 3: Menjawab Tiket Konsultasi Menggunakan Templat Respon Cepat
- **Latar Belakang:** Anda ingin membalas pertanyaan warga dengan format standar resmi kantor cabang.
- **Tugas yang Diberikan:**
  1. Pada halaman detail tiket, tekan tombol aksi **Kirim Balasan Resmi**.
  2. Pilih templat balasan siap pakai (*Canned Response*) untuk topik persyaratan dokumen klaim.
  3. Sesuaikan teks balasan dengan sapaan pemohon.
  4. Kirim balasan resmi kepada pemohon.
- **Kriteria Keberhasilan Tugas:** Pesan balasan resmi berhasil tersimpan di linimasa percakapan dengan gelembung warna putih.

---

### Skenario Tugas 4: Menambahkan Catatan Internal Staf & Eskalasi Lintas Kantor
- **Latar Belakang:** Berdasarkan analisis, tempat kejadian perkara kecelakaan berada di wilayah hukum Kantor Perwakilan Lahat. Tiket perlu dilimpahkan ke kantor terkait.
- **Tugas yang Diberikan:**
  1. Tambahkan **Catatan Internal**: *"Sudah dikonfirmasi lokasi laka di wilayah Lahat, dilimpahkan ke Cabang Lahat."*
  2. Lakukan aksi **Eskalasi Tiket**.
  3. Pilih kantor cabang tujuan (Kantor Cabang Lahat).
  4. Konfirmasi pelimpahan tiket.
- **Kriteria Keberhasilan Tugas:** Catatan internal tersimpan berlatar kuning (khusus internal staf), tiket tereskalasi ke Lahat, dan otorisasi akses beralih.

---

### Skenario Tugas 5: Mengunduh Laporan Statistik Agregat Bebas Data Pribadi (CSV)
- **Latar Belakang:** Sebagai admin kantor, Anda membutuhkan laporan bulanan volume konsultasi dan kepatuhan SLA santunan.
- **Tugas yang Diberikan:**
  1. Buka menu **Kotak Masuk Tiket**.
  2. Tekan tombol **Ekspor Statistik Bebas PII** pada pojok kanan atas tabel.
  3. Buka berkas `.csv` yang terunduh dan periksa isinya.
  4. Pastikan kolom hanya berisi: nama kantor, topik, status, jumlah tiket, rata-rata respon, dan rating (tanpa kolom nama atau kontak warga).
- **Kriteria Keberhasilan Tugas:** Berkas CSV terunduh secara benar dan terbukti 100% bebas dari data pribadi penanya.
