# Panduan Pengguna Petugas Pelayanan Kantor Cabang (Officer)

- **Sistem:** Panel Petugas Portal PT Jasa Raharja (Persero)
- **Peran Sistem:** Petugas Pelayanan Santunan (`officer`)
- **Tujuan Dokumen:** Memberikan panduan operasional front-office dalam menangani antrean tiket konsultasi, membalas pertanyaan warga, menambahkan catatan internal, dan melakukan eskalasi tiket antar-kantor.

---

## 1. Masuk ke Panel Petugas & Keamanan Autentikasi

1. Buka tautan `/admin` pada peramban web komputer kantor Anda.
2. Masukkan alamat email kedinasan (`@jasaraharja.co.id`) dan kata sandi Anda.
3. Masukkan kode 6 digit dari aplikasi autentikator dua faktor (2FA TOTP) pada ponsel Anda.
4. Klik **Masuk**. Jika berhasil, Anda akan diarahkan ke Dasbor Petugas.

---

## 2. Memantau Antrean Kotak Masuk Tiket

1. Klik menu navigasi **Konsultasi & Layanan** -> **Kotak Masuk Tiket**.
2. Anda hanya dapat melihat tiket yang ditujukan ke kantor cabang wilayah kerja Anda.
3. Tabel antrean dirancang bebas dari data pribadi (Zero-PII) demi kepatuhan UU PDP:
   - Kolom yang terlihat: Kode Tiket, Topik Konsultasi, Petugas Penanggung Jawab, Status Tiket, Waktu Masuk, dan Batas SLA.
4. Tiket dengan lencana status berwarna biru (`Baru`) menandakan ada warga yang baru mengajukan pertanyaan dan memerlukan tanggapan segera (batas respons pertama default maksimal **1 hari kerja** pada jam layanan 08.00–17.00 WIB, Senin–Jumat dikurangi hari libur).

---

## 3. Mengambil Tanggung Jawab Tiket (*Assign to Me*)

1. Klik tombol **Lihat Detail** (ikon mata) pada baris tiket yang berstatus `Baru`.
2. Pada halaman detail tiket, nama pemohon dan nomor kontak akan didekripsi secara aman khusus untuk Anda.
3. Tekan tombol aksi **Ambil Tanggung Jawab** (*Assign to Me*) pada sudut kanan atas.
4. Status tiket seketika berubah menjadi `Dalam Proses` (`in_progress`) dan nama Anda tercatat sebagai penanggung jawab penanganan tiket. Tindakan ini dicatat ke log audit sistem.

---

## 4. Mengirimkan Tanggapan Resmi kepada Penanya

1. Baca dengan seksama duduk perkara dan pertanyaan warga pada gelembung percakapan.
2. Tekan tombol aksi **Kirim Balasan**.
3. **Menggunakan Templat Respon Cepat (*Canned Response*):**
   - Pilih templat yang sesuai pada dropdown (misal: *Format Dokumen Berkas RS*, *Alur Penjaminan Rumah Sakit*, atau *Penjelasan Kadaluarsa Klaim*).
   - Teks baku akan otomatis terisi pada kotak pesan.
4. Sesuaikan sapaan nama pemohon dan lengkapi rincian informasi spesifik rumah sakit setempat.
5. Tekan **Kirim Tanggapan**.
6. Sistem akan:
   - Mengenkripsi isi tanggapan dan menyematkannya pada linimasa percakapan.
   - Mengirimkan email notifikasi antrean otomatis kepada penanya (tanpa membocorkan isi/PIN) bahwa jawabannya telah tersedia.
   - Mencatat waktu respons pertama (`first_response_at`) untuk penilaian SLA.

---

## 5. Menambahkan Catatan Internal Staf (*Internal Notes*)

Catatan internal digunakan untuk koordinasi antarsesama staf kantor (misal: verifikasi laporan polisi, konfirmasi tagihan rumah sakit, atau catatan koordinasi dengan kepolisian) yang **TIDAK BOLEH terbaca oleh warga penanya**:
1. Tekan tombol aksi **Tambah Catatan Internal**.
2. Masukkan rincian catatan internal Anda (contoh: *"Sudah konfirmasi ke IGD RSUD Siti Fatimah, korban rawat inap kamar 302, kuitansi menyusul."*).
3. Klik **Simpan Catatan Internal**.
4. Catatan akan ditampilkan pada linimasa dengan kotak berlatar **kuning dengan garis putus-putus** yang hanya tampak di panel admin.

---

## 6. Mengeskalasi / Melimpahkan Tiket ke Kantor Lain

Jika setelah membaca pertanyaan ternyata domisili kejadian kecelakaan berada di bawah wilayah kerja kantor cabang/perwakilan lain:
1. Tekan tombol aksi **Eskalasi Tiket**.
2. Pilih **Kantor Cabang Tujuan** pada dropdown (misal: *Kantor Cabang Lahat*).
3. Tuliskan alasan pelimpahan pada kotak dialog (contoh: *"Lokasi laka di Muara Enim, masuk wilayah kerja Kantor Perwakilan Lahat."*).
4. Klik **Konfirmasi Eskalasi**.
5. **Dampak Otorisasi:** Tiket seketika berpindah ke antrean kantor tujuan. Anda dan staf kantor cabang Anda tidak lagi memiliki hak akses ke tiket tersebut demi menjaga batas wilayah operasional penanganan.

---

## 7. Menutup Tiket Konsultasi

1. Setelah seluruh pertanyaan penanya terjawab tuntas dan tidak ada lagi tanggapan lanjutan:
2. Tekan tombol aksi **Tutup Tiket**.
3. Tiket akan berstatus `Selesai` (`closed`).
4. Penanya akan diberikan kesempatan memberikan penilaian bintang kepuasan (1-5) pada halaman pelacakan mereka.
