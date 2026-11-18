# Wireframe Mobile (390px) dan Desktop (1280px) (`06-wireframe`)

| | |
| :--- | :--- |
| **Acuan Utama** | `docs/00-rancangan-sistem.md` (Bagian 7), `docs/04-design-brief.md`, & `docs/05-content-design.md` |
| **Pendekatan** | *Mobile-First* (`390px`) dan *Desktop* (`1280px`), dilengkapi varian kondisi khusus |

---

## 1. Beranda (`/`)

```text
MOBILE (390px)                                     DESKTOP (1280px)
+----------------------------------------+         +--------------------------------------------------------------------------------+
| [!] Prototipe penelitian (Bukan resmi) |         | [!] Prototipe penelitian — Portal informasi akademik, bukan kanal klaim resmi   |
+----------------------------------------+         +--------------------------------------------------------------------------------+
| [Slot Logo / Placeholder]     [= Menu] |         | [Slot Logo] Portal Informasi Kantor   Kantor | Panduan | Konsultasi | FAQ | ...|
+----------------------------------------+         +--------------------------------------------------------------------------------+
|                                        |         |                                                                                |
| H1: Cari kantor cabang dan pahami      |         |          H1: Cari kantor cabang dan pahami langkah awal pengajuan santunan     |
| langkah awal pengajuan santunan        |         |          Informasi umum lokasi kantor, dokumen, dan layanan konsultasi awal.   |
|                                        |         |                                                                                |
| [ Ketik kota atau nama kantor...     ] |         |          [ Ketik kota atau nama kantor (misal: Palembang)... ] [ Cari Kantor ] |
| [        Cari Kantor (48px)          ] |         |                                                                                |
|                                        |         |  +------------------------+ +------------------------+ +--------------------+  |
| +------------------------------------+ |         |  | [Ikon] Cari Kantor     | | [Ikon] Panduan Santunan| | [Ikon] Konsultasi  |  |
| | [Ikon] Cari Kantor Cabang       -> | |         |  | Alamat, kontak, & rute | | Daftar dokumen & batas | | Tanya petugas &    |  |
| | Temukan alamat, telepon, dan rute  | |         |  | kantor terdekat.       | | waktu dalam 3 langkah. | | lacak tiket Anda.  |  |
| +------------------------------------+ |         |  | [Buka Direktori ->]    | | [Mulai Panduan ->]     | | [Buat Pertanyaan->]|  |
| +------------------------------------+ |         |  +------------------------+ +------------------------+ +--------------------+  |
| | [Ikon] Panduan Dokumen Santunan -> | |         |                                                                                |
| | Lihat daftar dokumen 3 langkah     | |         |  +--------------------------------------------------------------------------+  |
| +------------------------------------+ |         |  | (i) Informasi Umum (Bukan Keputusan Klaim): Informasi di portal ini      |  |
| +------------------------------------+ |         |  |     bersifat panduan awal. Keputusan klaim adalah kewenangan resmi...    |  |
| | [Ikon] Kirim Konsultasi         -> | |         |  +--------------------------------------------------------------------------+  |
| | Tanya petugas & lacak balasan      | |         |                                                                                |
| +------------------------------------+ |         |  H2: Berita & Himbauan Terbaru                          [Lihat Semua Berita ->]|
|                                        |         |  +------------------------+ +------------------------+ +--------------------+  |
| +------------------------------------+ |         |  | [Himbauan] 18 Nov 2026 | | [Berita] 15 Nov 2026   | | [Berita] 10 Nov 26 |  |
| | (i) Informasi Umum: Bukan          | |         |  | Judul Berita Contoh A  | | Judul Berita Contoh B  | | Judul Contoh C     |  |
| |     keputusan persetujuan klaim.   | |         |  +------------------------+ +------------------------+ +--------------------+  |
| +------------------------------------+ |         |                                                                                |
| H2: Berita & Himbauan Terbaru          |         |  +--------------------------------------------------------------------------+  |
| [ Kartu Berita Contoh 1 ]              |         |  | Butuh kanal klaim resmi? Kunjungi Halaman Kanal Resmi (Call Center, App) |  |
| [ Kartu Berita Contoh 2 ]              |         |  +--------------------------------------------------------------------------+  |
| [ Tautan ke Kanal Resmi -> ]           |         +--------------------------------------------------------------------------------+
+----------------------------------------+         | Footer: Kebijakan Privasi | Penafian | Dasar Hukum | Kanal Resmi | Prototipe   |
| Footer: Privasi | Penafian | Kanal     |         +--------------------------------------------------------------------------------+
+----------------------------------------+
```

---

## 2. Direktori Kantor (`/kantor`) & Kondisi Khusus

```text
MOBILE (390px)                                     DESKTOP (1280px)
+----------------------------------------+         +--------------------------------------------------------------------------------+
| Beranda > Direktori Kantor             |         | Beranda > Direktori Kantor                                                     |
| H1: Direktori Kantor Pelayanan         |         | H1: Direktori Kantor Pelayanan                                                 |
| [ Cari nama kantor / kota...         ] |         +-----------------------+--------------------------------------------------------+
| [ v Filter Provinsi, Kota, & Jenis   ] |         | FILTER PENCARIAN      | [ Cari nama kantor atau alamat...                    ] |
| +------------------------------------+ |         | Provinsi:             | Menampilkan 3 kantor aktif                             |
| | Provinsi: [ Semua Provinsi       v]| |         | [ Semua Provinsi    v]| +----------------------------------------------------+ |
| | Kota    : [ Semua Kota           v]| |         | Kota:                 | | [Kantor Wilayah]  Terverifikasi: 18 Nov 2026       | |
| | Jenis   : [ Semua Jenis          v]| |         | [ Semua Kota        v]| | Kanwil Sumatera Selatan (Contoh)                   | |
| +------------------------------------+ |         | Jenis Kantor:         | | Jl. Kapten A. Rivai No. 18, Palembang              | |
|                                        |         | (x) Semua             | | Telp: (0711) 354040     [Lihat Detail] [Konsultasi]| |
| +------------------------------------+ |         | ( ) Kantor Pusat      | +----------------------------------------------------+ |
| | [Kantor Wilayah]                   | |         | ( ) Kantor Wilayah    | +----------------------------------------------------+ |
| | Kanwil Sumatera Selatan (Contoh)   | |         | ( ) Kantor Cabang     | | [Kantor Wilayah]  Terverifikasi: 18 Nov 2026       | |
| | Jl. Kapten A. Rivai No. 18, Plg    | |         | ( ) Kantor Pelayanan  | | Kanwil Utama Jawa Timur (Contoh)                   | |
| | Telp: (0711) 354040                | |         | [Atur Ulang Filter]   | | Jl. P. Diponegoro No. 96-98, Surabaya              | |
| | [   Lihat Detail Kantor (44px)   ] | |         +-----------------------+ +----------------------------------------------------+ |
| +------------------------------------+ |         |                       | [ < Sebelumnya ]   Halaman 1 dari 1   [ Berikutnya > ] |
+----------------------------------------+         +-----------------------+--------------------------------------------------------+

VARIAN KONDISI TIDAK ADA HASIL:
+--------------------------------------------------------------------------+
| [Ikon Pencarian] Belum ditemukan kantor yang sesuai filter Anda.         |
| Coba gunakan kata kunci kota lain atau hapus filter yang aktif.          |
| [ Atur Ulang Semua Filter ]                                              |
+--------------------------------------------------------------------------+
```

---

## 3. Detail Kantor (`/kantor/{slug}`) & Tiga Varian Kondisi

```text
MOBILE (390px)                                     DESKTOP (1280px)
+----------------------------------------+         +--------------------------------------------------------------------------------+
| Beranda > Kantor > Kanwil Sumsel       |         | Beranda > Direktori Kantor > Kanwil Sumatera Selatan                           |
| [Kantor Wilayah]                       |         | [Kantor Wilayah]  [Terakhir diverifikasi: 18 November 2026]                    |
| H1: Kanwil Sumatera Selatan (Contoh)   |         | H1: Kantor Wilayah Sumatera Selatan (Contoh)                                   |
| Terakhir diverifikasi: 18 Nov 2026     |         +------------------------------------------------+-------------------------------+
|                                        |         | INFORMASI PROFIL & KONTAK                      | TINDAKAN CEPAT                |
| [ Buka Rute ]  [ Telepon ]  [ Email ]  |         | Alamat Lengkap:                                | [ Konsultasi ke Kantor Ini  ] |
|                                        |         | Jl. Kapten A. Rivai No. 18, Kec. Ilir Timur I, | [ Buka Rute di Peta         ] |
| [  Konsultasi ke Kantor Ini (48px)   ] |         | Kota Palembang, Sumatera Selatan               | [ Hubungi (0711) 354040     ] |
|                                        |         |                                                +-------------------------------+
| Alamat:                                |         | Jam Layanan:                                   | RELASI JARINGAN KANTOR        |
| Jl. Kapten A. Rivai No. 18, Palembang  |         | (Varian B: "Jam layanan belum tersedia di      | Kantor Induk:                 |
|                                        |         |  portal ini. Silakan hubungi kantor.")         | -> Kantor Pusat               |
| Jam Layanan:                           |         |                                                | Kantor di Bawahnya:           |
| Jam layanan belum tersedia di portal   |         | Lokasi Peta (Varian A - bila koordinat ada):   | -> Kantor Cabang Contoh A     |
| ini. Silakan hubungi kantor.           |         | [ Kontainer Peta Leaflet + Atribusi OSM ]      | -> Kantor Pelayanan Contoh B  |
|                                        |         | (Varian C - bila koordinat null: peta tidak    |                               |
| Kantor Induk: Kantor Pusat             |         |  dimuat, langsung menampilkan teks alamat)     |                               |
| Kantor di Bawahnya: [Daftar Tautan]    |         +------------------------------------------------+-------------------------------+
+----------------------------------------+
```

---

## 4. Wizard Panduan Santunan (`/panduan-santunan`) — 3 Langkah & Varian "Tidak Tahu"

```text
LANGKAH 1 & 2 (MOBILE 390px)                       LANGKAH 3: HASIL PANDUAN (DESKTOP 1280px)
+----------------------------------------+         +--------------------------------------------------------------------------------+
| H1: Panduan Informasi Dokumen Santunan |         | Langkah: (✓) 1. Kondisi  --- (✓) 2. Perlindungan  --- (3) 3. Hasil Panduan     |
| [1. Kondisi] -> [2. Jenis] -> [3.Hasil]|         | [ < Ubah Pilihan ]                                        [ Cetak / Simpan PDF]|
+----------------------------------------+         +--------------------------------------------------------------------------------+
| Langkah 1 dari 3:                      |         | (i) INFORMASI UMUM (BUKAN KEPUTUSAN KLAIM): Daftar dokumen, batas waktu, dan   |
| Bagaimana kondisi korban kecelakaan?   |         |     batas nominal di bawah ini bersifat panduan awal menurut peraturan...      |
|                                        |         +------------------------------------------------+-------------------------------+
| +------------------------------------+ |         | DAFTAR DOKUMEN PERSYARATAN (Centang Persiapan) | RINGKASAN KETENTUAN INFORMASI |
| | (o) A. Luka-luka dan dirawat       | |         | [ ] Formulir pengajuan santunan        [Wajib] | Batas Waktu Pengajuan:        |
| |     Menjalani perawatan di RS      | |         | [ ] Laporan polisi + sketsa TKP        [Wajib] | Umumnya 6 bulan sejak kejadian|
| +------------------------------------+ |         | [ ] Kuitansi asli perawatan & obat     [Wajib] | Dasar: PP No. 18 Tahun 1965   |
| | ( ) B. Luka hingga cacat tetap     | |         | [ ] Fotokopi KTP korban                [Wajib] | [Sedang diverifikasi primer]  |
| +------------------------------------+ |         | [ ] Surat kuasa (bila diwakilkan)  [Bersyarat] | ----------------------------- |
| | ( ) C. Luka lalu meninggal dunia   | |         | [ ] Surat rujukan (bila pindah RS) [Bersyarat] | Batas Nominal Informatif:     |
| +------------------------------------+ |         |                                                | - Biaya Perawatan:            |
| | ( ) D. Meninggal di lokasi kejadian| |         | (Centang disimpan di browser Anda saja)        |   Maks Rp20.000.000 (contoh)  |
| +------------------------------------+ |         +------------------------------------------------+ - P3K: Maks Rp1.000.000       |
| [      Lanjut ke Langkah 2 ->        ] |         | SARAN KANTOR PELAYANAN (Kota: Palembang)       | - Ambulans: Maks Rp500.000    |
+----------------------------------------+         | Kanwil Sumatera Selatan — (0711) 354040        | Dasar: PMK 16/PMK.010/2017    |
                                                   | [ Konsultasi dengan Skenario Ini ] [Cari Lain] | [Lihat Detail Dasar Hukum ->] |
VARIAN "SAYA TIDAK TAHU" (coverage = unknown):     +------------------------------------------------+-------------------------------+
+--------------------------------------------------------------------------------+
| Anda memilih "Belum yakin jenis perlindungan". Berikut perbandingan keduanya:  |
| +-------------------------------------+--------------------------------------+ |
| | REZIM 1: ANGKUTAN UMUM RESMI        | REZIM 2: LALU LINTAS JALAN           | |
| | Dasar: UU No. 33/1964 & PMK 15/2017 | Dasar: UU No. 34/1964 & PMK 16/2017  | |
| | (Menampilkan rincian angkutan umum) | (Menampilkan rincian lalu lintas)    | |
| +-------------------------------------+--------------------------------------+ |
| Masih ragu? [ Tanyakan langsung ke Petugas Kantor Cabang -> ]                  |
+--------------------------------------------------------------------------------+
```

---

## 5. Formulir Konsultasi (`/konsultasi`) & Layar Konfirmasi Kode + PIN (Tampil Sekali)

```text
FORMULIR KONSULTASI (MOBILE 390px)                 LAYAR KONFIRMASI SUKSES (MOBILE 390px & DESKTOP)
+----------------------------------------+         +-------------------------------------------------------------------+
| H1: Kirim Pertanyaan Konsultasi        |         | [✓] H1: Pertanyaan Konsultasi Anda Telah Tercatat                 |
| (i) Informasi Umum & Konsultasi Awal   |         |                                                                   |
|                                        |         | +---------------------------------------------------------------+ |
| Kantor Tujuan *                        |         | | /!\ PENTING — SIMPAN SEKARANG (HANYA TAMPIL SATU KALI INI):   | |
| [ Layanan Pusat / Pilih Kantor...   v] |         | | PIN 6 digit tidak dikirim lewat email dan tidak akan tampil   | |
|                                        |         | | lagi setelah Anda menutup atau memuat ulang halaman ini.      | |
| Topik Pertanyaan *                     |         | +---------------------------------------------------------------+ |
| [ Kelengkapan Dokumen               v] |         |                                                                   |
| Kondisi Korban (Opsional)              |         | +-------------------------------+ +-----------------------------+ |
| [ Kondisi A - Luka dirawat          v] |         | | KODE TIKET ANDA               | | PIN RAHASIA (6 DIGIT)       | |
| Subjek Pertanyaan *                    |         | | KS-20261118-7QF4 (contoh)     | | 4 8 2 9 1 5 (contoh)        | |
| [ Pertanyaan berkas kuitansi RS      ] |         | | [ Salin Kode Tiket ]          | | [ Salin PIN ]               | |
|                                        |         | +-------------------------------+ +-----------------------------+ |
| +------------------------------------+ |         |                                                                   |
| | /!\ JANGAN menulis NIK, nomor KK,  | |         | Kantor Tujuan : Kantor Wilayah Sumatera Selatan (Contoh)          |
| |     atau nomor rekening di pesan.  | |         | Status Tiket  : Baru                                              |
| +------------------------------------+ |         |                                                                   |
| Isi Pertanyaan *           (120/2000)  |         | [           Buka Halaman Pelacakan Tiket -> (48px)              ] |
| [ Tuliskan pertanyaan Anda...        ] |         +-------------------------------------------------------------------+
|                                        |
| Tanggal Kejadian (Opsional)            |
| [ 2026-11-10                         ] |
| Nama Anda *                            |
| [ Nama Contoh                        ] |
| Isi Email atau Telepon (Minimal satu)* |
| Email  : [ nama@contoh.test          ] |
| Telepon: [ 081234567890              ] |
|                                        |
| [ ] Saya menyetujui pemrosesan data    |
|     pribadi sesuai Kebijakan Privasi   |
|     (Versi v1). *                      |
|                                        |
| [     Kirim Konsultasi (48px)        ] |
+----------------------------------------+
```

---

## 6. Pelacakan Tiket (`/konsultasi/lacak`) & Kondisi Khusus

```text
MASUK LACAK TIKET (MOBILE 390px)                   DETAIL PERCAKAPAN TIKET (DESKTOP 1280px)
+----------------------------------------+         +--------------------------------------------------------------------------------+
| H1: Lacak Status & Balasan Konsultasi  |         | Tiket: KS-20261118-7QF4 (contoh)          Status: [✓ Sudah Dijawab]            |
|                                        |         | Kantor Tujuan: Kanwil Sumatera Selatan (contoh)            [Keluar Sesi Lacak] |
| Kode Tiket *                           |         +------------------------------------------------+-------------------------------+
| [ KS-20261118-7QF4                   ] |         | RIWAYAT PERCAKAPAN (Hanya Pesan Publik)        | TIMELINE STATUS TIKET         |
|                                        |         |                                                | (●) Baru                      |
| PIN 6 Digit *                          |         |                     +------------------------+ |     18 Nov 2026, 08:15 WIB    |
| [ 4 ] [ 8 ] [ 2 ] [ 9 ] [ 1 ] [ 5 ]    |         |                     | Anda • 18 Nov 08:15    | | (●) Sedang Diproses           |
|                                        |         |                     | Pertanyaan contoh...   | |     18 Nov 2026, 09:00 WIB    |
| [       Lihat Tiket (48px)           ] |         |                     +------------------------+ | (●) Sudah Dijawab             |
+----------------------------------------+         | +------------------------+                     |     18 Nov 2026, 10:20 WIB    |
                                                   | | Petugas Kantor • 10:20 |                     +-------------------------------+
VARIAN GALAT (Kode Salah = PIN Salah):             | | Halo, berikut panduan  |                     | BERI PENILAIAN LAYANAN        |
+----------------------------------------+         | | dokumen contoh...      |                     | Bagaimana kepuasan Anda?      |
| [!] Kode tiket atau PIN yang Anda      |         | +------------------------+                     | (1) (2) (3) (4) (5 - Sangat)  |
|     masukkan tidak sesuai.             |         | (Catatan internal staf TIDAK PERNAH tampil)    | Komentar (opsional):          |
+----------------------------------------+         | ---------------------------------------------- | [ .......................... ]|
VARIAN TERKUNCI (Gagal 5x / 15 menit):             | Kirim Balasan Tambahan:                        | [ Kirim Penilaian ]           |
+----------------------------------------+         | [ Tulis tanggapan lanjutan...                ] +-------------------------------+
| [!] Terlalu banyak percobaan gagal.    |         | [ Kirim Balasan ]                              |
|     Silakan coba lagi setelah 15 menit.|         +------------------------------------------------+
+----------------------------------------+
```

---

## 7. Panel Admin — Kotak Masuk & Detail Tiket (`/admin`, Acuan Tata Letak Filament)

```text
DAFTAR KOTAK MASUK TIKET ADMIN (DESKTOP 1280px — TANPA DATA PRIBADI)
+------------------+-----------------------------------------------------------------------------------------------+
| NAVIGASI ADMIN   | H1: Kotak Masuk Konsultasi                                                                    |
| - Dasbor         | Filter: [Status v] [Topik v] [Kantor v] [Petugas v] [Melewati SLA v] | Cari: [Kode Tiket... ] |
| - Konsultasi (3) | +------------------+----------------+------------+-------------+-----------+----------------+ |
| - Kantor         | | Kode Tiket       | Kantor         | Topik      | Skenario    | Status    | Indikator SLA  | |
| - Regulasi*      | +------------------+----------------+------------+-------------+-----------+----------------+ |
| - FAQ & Berita   | | KS-20261118-7QF4 | Kanwil Sumsel  | Dokumen    | Kondisi A   | [Baru]    | [! Lewat SLA]  | |
| - Pengguna*      | | KS-20261118-9K2M | Kanwil Sumsel  | Batas Waktu| Kondisi C   | [Dijawab] | [Dalam SLA]    | |
| - Jejak Audit*   | +------------------+----------------+------------+-------------+-----------+----------------+ |
| (*khusus pusat)  | Catatan Keamanan: Tabel daftar TIDAK memuat kolom nama, email, telepon, subjek, atau pesan.   |
+------------------+-----------------------------------------------------------------------------------------------+

DETAIL TIKET ADMIN (DESKTOP 1280px — PEMISAHAN JELAS BALASAN PUBLIK VS CATATAN INTERNAL)
+------------------------------------------------------------------+-----------------------------------------------+
| AKSI TIKET: [Ambil Tiket] [Balas] [Catatan Internal] [Eskalasi]  | DATA PENANYA (Audit Tercatat Saat Dibuka)     |
|             [Minta Info] [Tutup Tiket] [Tandai Spam]             | Nama   : Budi Contoh                          |
+------------------------------------------------------------------+ Email  : bu***@contoh.test [Tampilkan (Audit)]|
| PERCAKAPAN & CATATAN INTERNAL                                    | Telepon: 0812****7890      [Tampilkan (Audit)]|
| +--------------------------------------------------------------+ | Persetujuan: v1 (18 Nov 2026 08:15 WIB)       |
| | [PENANYA] 18 Nov 2026 08:15 WIB                              | +-----------------------------------------------+
| | Subjek: Pertanyaan berkas kuitansi RS (contoh)               | | FORMULIR BALASAN / CATATAN                    |
| | Isi pesan pertanyaan penanya...                              | | Gunakan Balasan Siap Pakai: [ Pilih Templat v]|
| +--------------------------------------------------------------+ | Mode: (●) Balasan Publik ke Penanya           |
| +--------------------------------------------------------------+ |       ( ) Catatan Internal (Hanya Staf)       |
| | [🔒 CATATAN INTERNAL - HANYA STAF] Petugas A • 09:10 WIB     | | [ Tulis isi balasan atau catatan...         ] |
| | (Latar kuning bergaris) Sudah dikonfirmasi ke bagian pelayanan| | Status Setelah Balas: [ Sudah Dijawab      v] |
| +--------------------------------------------------------------+ | [ Kirim ]                                     |
+------------------------------------------------------------------+-----------------------------------------------+
```
