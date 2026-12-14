# Panduan Pengguna Administrator Kantor Cabang (Branch Admin)

- **Sistem:** Panel Admin Portal PT Jasa Raharja (Persero)
- **Peran Sistem:** Administrator Kantor Cabang (`branch_admin`)
- **Tujuan Dokumen:** Memberikan panduan pengelolaan profil kantor cabang, pengaturan jam operasional, pengelolaan akun petugas di wilayah kerjanya, pemantauan kepatuhan SLA antrean, dan pengunduhan laporan statistik agregat.

---

## 1. Lingkup Kewenangan Administrator Cabang

Sebagai Administrator Cabang, wewenang Anda dibatasi secara ketat pada kantor cabang tempat Anda ditugaskan (`office_id`):
- Anda **dapat** mengedit profil kantor, jadwal jam buka, dan nomor kontak kantor Anda.
- Anda **dapat** menambah, mengedit, atau menonaktifkan akun petugas (`officer`) di kantor Anda.
- Anda **dapat** memantau dasbor kepatuhan SLA dan mengekspor CSV agregat kantor Anda.
- Anda **dilarang** mengedit profil kantor lain, mengelola akun staf cabang lain, atau mengubah regulasi santunan nasional.

---

## 2. Mengelola Profil & Jam Operasional Kantor Cabang

1. Klik menu navigasi **Manajemen Kantor** -> **Profil Kantor Cabang**.
2. Klik tombol **Ubah** pada baris kantor cabang Anda.
3. Anda dapat memperbarui:
   - Alamat gedung kantor, nama jalan, dan kode pos.
   - Nomor telepon kantor dan nomor WhatsApp layanan pengaduan.
   - Koordinat garis lintang (*latitude*) dan garis bujur (*longitude*) untuk akurasi peta Google Maps.
4. **Mengatur Jadwal Jam Operasional (`Office Hours`):**
   - Gulir ke bawah pada tabel relasi *Jam Layanan Kantor*.
   - Atur jam buka dan jam tutup untuk masing-masing hari (Senin s.d. Jumat, contoh: `08:00` s.d. `16:00`).
   - Tentukan apakah hari Sabtu dan Minggu berstatus tutup atau beroperasi terbatas.
   - Pilih sumber data jadwal (*official* untuk jadwal resmi SK Direksi).
5. Klik **Simpan Perubahan**. Sistem secara otomatis membersihkan cache direktori publik sehingga pembaruan Anda langsung tayang di portal masyarakat.

---

## 3. Mengelola Akun Staf Petugas Pelayanan (`Officer`)

1. Klik menu navigasi **Pengaturan & Akses** -> **Kelola Pengguna**.
2. Anda hanya dapat melihat daftar petugas yang bertugas di kantor cabang Anda.
3. **Menambahkan Petugas Baru:**
   - Klik tombol **Tambah Petugas Baru**.
   - Masukkan Nama Lengkap staf, alamat email dinas (@jasaraharja.co.id), dan kata sandi minimal 12 karakter.
   - Kolom Peran secara otomatis terkunci pada `Petugas Layanan (Officer)` dan kolom Kantor Cabang terkunci pada kantor Anda.
   - Klik **Simpan**.
4. **Menonaktifkan Petugas (Mutasi / Resign):**
   - Buka form edit petugas terkait.
   - Hilangkan centang pada opsi **Akun Aktif** (`is_active`).
   - Petugas tersebut seketika dilarang masuk ke sistem dan tidak dapat mengakses tiket apapun.

---

## 4. Memantau Dasbor Metrik SLA Kantor Cabang

1. Buka halaman utama **Dasbor**.
2. Periksa 4 metrik kinerja kantor Anda:
   - **Tiket Aktif Antrean:** Jumlah total tiket berstatus `Baru` dan `Dalam Proses` yang sedang ditangani oleh staf Anda.
   - **Melewati Batas SLA:** Jumlah tiket aktif yang belum mendapatkan respons pertama melampaui batas SLA (default **1 hari kerja** pada jam layanan 08.00–17.00 WIB, Senin–Jumat dikurangi hari libur; perhitungan dijeda selama menunggu balasan pemohon). Jika angka ini merah (>0), segera instruksikan petugas untuk membalas tiket tersebut.
   - **Rata-rata Respons Pertama:** Kecepatan staf dalam jam/menit sejak tiket diajukan penanya.
   - **Rata-rata Kepuasan:** Skor penilaian bintang (1-5) dari warga yang telah dilayani oleh kantor Anda.
3. Grafik **Distribusi Topik** memperlihatkan kategori masalah yang paling sering ditanyakan masyarakat di wilayah Anda.

---

## 5. Mengunduh Laporan Statistik Agregat Format CSV

1. Buka menu **Kotak Masuk Tiket**.
2. Tekan tombol **Ekspor Statistik Bebas PII** (warna hijau) pada sudut kanan atas tabel antrean.
3. Berkas spreadsheet CSV akan terunduh otomatis ke komputer Anda:
   - Nama berkas: `laporan-agregat-konsultasi-YYYYMMDD-HHMMSS.csv`.
   - Berkas ini menyajikan rekap: nama kantor cabang, kategori topik, status tiket, total permohonan, rata-rata jam respons, dan rata-rata rating kepuasan.
   - Berkas ini terbukti **100% Bebas dari Data Pribadi (Bebas NIK/Nama/Kontak Warga)** sehingga aman untuk dijadikan lampiran laporan bulanan manajemen tanpa melanggar UU Pelindungan Data Pribadi.
