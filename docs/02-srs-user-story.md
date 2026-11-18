# Spesifikasi Kebutuhan Perangkat Lunak (SRS) & User Story (`02-srs-user-story`)

| | |
| :--- | :--- |
| **Acuan Utama** | `docs/00-rancangan-sistem.md` (Versi 1.1) & `docs/01-review-rancangan.md` |
| **Tanggal** | 18 November 2026 |
| **Format Kriteria Penerimaan** | Given – When – Then (Terukur & Dapat Diuji Otomatis) |

---

## 1. User Story dan Kriteria Penerimaan per Kebutuhan Fungsional (FR)

### A. Direktori Kantor (`FR-A1` s.d. `FR-A5`)

#### FR-A1: Pencarian dan Filter Direktori Kantor
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Pengunjung**, saya ingin mencari kantor berdasarkan nama atau alamat (termasuk bila terdapat salah ketik atau karakter beraksen) serta memfilter berdasarkan provinsi, kota, dan jenis kantor supaya saya dapat menemukan kantor pelayanan yang melayani wilayah saya.
- **Kriteria Penerimaan:**
  1. **AC-A1.1 (Pencarian Persis & Toleran Salah Ketik):**
     - *Given* terdapat kantor aktif bernama `"Kantor Wilayah Utama Jawa Timur"` di kota `"Surabaya"`,
     - *When* pengunjung memasukkan kata kunci `"surabya"` (salah ketik satu huruf) atau `"Sürabaya"` (dengan aksen) pada kolom pencarian `/kantor`,
     - *Then* sistem menampilkan `"Kantor Wilayah Utama Jawa Timur"` pada daftar hasil pencarian dengan status HTTP `200`.
  2. **AC-A1.2 (Filter Kombinasi Provinsi, Kota, dan Jenis Kantor):**
     - *Given* pengunjung berada di halaman `/kantor`,
     - *When* pengunjung memilih filter Provinsi `"Jawa Tengah"` dan Jenis `"regional"`,
     - *Then* sistem hanya menampilkan kartu kantor aktif yang memiliki `province = 'Jawa Tengah'` dan `type = 'regional'`, serta menyinkronkan parameter filter ke query string URL.
  3. **AC-A1.3 (Kasus Gagal / Kantor Nonaktif & Hasil Kosong):**
     - *Given* terdapat kantor `"Kantor Cabang Uji Nonaktif"` dengan `is_active = false`,
     - *When* pengunjung mencari `"Nonaktif"` di `/kantor`,
     - *Then* kantor nonaktif tersebut **tidak ditampilkan**, dan sistem menampilkan pesan kondisi kosong beserta tombol untuk menghapus filter pencarian.

#### FR-A2: Halaman Detail Kantor
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Pengunjung**, saya ingin melihat detail profil kantor (alamat, telepon, email, jam layanan, wilayah kerja, kantor induk, kantor di bawahnya, tombol rute, dan tombol konsultasi) supaya saya mengetahui saluran kontak dan cakupan layanan kantor tersebut.
- **Kriteria Penerimaan:**
  1. **AC-A2.1 (Tampilan Detail Lengkap & Pra-isi Kantor Konsultasi):**
     - *Given* sebuah kantor aktif memiliki `slug = 'kanwil-utama-jawa-timur'` dan `handles_claims = true`,
     - *When* pengunjung membuka `/kantor/kanwil-utama-jawa-timur` dan menekan tombol `"Konsultasi ke kantor ini"`,
     - *Then* halaman menampilkan alamat, tautan `tel:`, tautan `mailto:`, relasi kantor induk/bawahan, dan mengarahkan pengunjung ke `/konsultasi` dengan kantor tujuan sudah terpilih otomatis.
  2. **AC-A2.2 (Kasus Gagal / Kantor Nonaktif Mengembalikan 404):**
     - *Given* sebuah kantor memiliki `is_active = false` atau sudah dihapus lunak (`deleted_at IS NOT NULL`),
     - *When* pengunjung mengakses URL `/kantor/{slug}` kantor tersebut secara langsung,
     - *Then* server mengembalikan respons HTTP `404 Not Found`.
  3. **AC-A2.3 (Kasus Khusus / Data Opsional Kosong):**
     - *Given* sebuah kantor aktif memiliki `email = null` dan `service_area = null`,
     - *When* pengunjung membuka halaman detail kantor tersebut,
     - *Then* tombol email dan bagian wilayah kerja tidak menampilkan teks `"null"` atau `"-"` yang membingungkan, melainkan disembunyikan atau menampilkan kalimat netral.

#### FR-A3: Peta Lokasi dan Tautan Rute
- **Prioritas MoSCoW:** *Should Have*
- **User Story:** Sebagai **Pengunjung**, saya ingin melihat peta lokasi kantor dan membuka tautan penunjuk arah (*rute*) supaya saya dapat menuju kantor tersebut tanpa tersesat.
- **Kriteria Penerimaan:**
  1. **AC-A3.1 (Koordinat Tersedia):**
     - *Given* sebuah kantor aktif memiliki nilai `latitude = -7.289166` dan `longitude = 112.734398`,
     - *When* pengunjung membuka halaman detail kantor tersebut,
     - *Then* sistem merender elemen kontainer peta Leaflet + OpenStreetMap beserta atribusi OpenStreetMap dan teks alternatif alamat.
  2. **AC-A3.2 (Kasus Khusus / Koordinat & `maps_url` Kosong):**
     - *Given* sebuah kantor aktif memiliki `latitude = null`, `longitude = null`, dan `maps_url = null`,
     - *When* pengunjung membuka halaman detail kantor tersebut,
     - *Then* sistem **tidak** memuat pustaka JavaScript Leaflet, tidak terjadi galat JavaScript, dan tombol `"Rute"` tetap berfungsi menggunakan URL pencarian peta berdasarkan teks `address` dan `city`.

#### FR-A4: Penanda Verifikasi Data Kantor
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Pengunjung**, saya ingin melihat tanggal terakhir data kantor diverifikasi supaya saya mengetahui kemutakhiran informasi kontak dan alamat kantor tersebut.
- **Kriteria Penerimaan:**
  1. **AC-A4.1 (Kantor Sudah Diverifikasi):**
     - *Given* sebuah kantor aktif memiliki `verified_at = '2026-11-18 08:00:00+00'`,
     - *When* pengunjung membuka halaman detail kantor,
     - *Then* halaman menampilkan teks `"Terakhir diverifikasi: 18 November 2026"` dalam zona waktu `Asia/Jakarta`.
  2. **AC-A4.2 (Kasus Khusus / Kantor Belum Pernah Diverifikasi):**
     - *Given* sebuah kantor aktif memiliki `verified_at = null`,
     - *When* pengunjung membuka halaman detail kantor,
     - *Then* halaman menampilkan penanda `"Data profil sedang dalam proses verifikasi berkala"`.

#### FR-A5: Status Buka/Tutup Berdasarkan Jam Layanan Terkonfirmasi
- **Prioritas MoSCoW:** *Should Have*
- **User Story:** Sebagai **Pengunjung**, saya ingin melihat jadwal jam layanan dan status buka/tutup kantor hanya apabila datanya telah terkonfirmasi supaya saya tidak datang di luar jam operasional.
- **Kriteria Penerimaan:**
  1. **AC-A5.1 (Jam Layanan Terkonfirmasi):**
     - *Given* sebuah kantor memiliki baris `office_hours` pada hari Senin (`day_of_week = 1`, `open_time = '08:00:00'`, `close_time = '17:00:00'`, `is_closed = false`),
     - *When* halaman diakses pada hari Senin pukul `09:00 WIB`,
     - *Then* sistem menampilkan daftar jam layanan per hari dan lencana status `"Buka"` (sedangkan pada pukul `07:59 WIB` atau `17:00 WIB` menampilkan `"Tutup"`).
  2. **AC-A5.2 (Kasus Khusus / Jam Layanan Belum Ada di Database):**
     - *Given* sebuah kantor tidak memiliki baris sama sekali di tabel `office_hours`,
     - *When* pengunjung membuka halaman detail kantor,
     - *Then* sistem **tidak** menampilkan lencana `"Buka"` maupun `"Tutup"`, dan menampilkan kalimat `"Jam layanan belum tersedia di portal ini. Silakan hubungi kantor melalui telepon."`

---

### B. Panduan Santunan (`FR-B1` s.d. `FR-B5`)

#### FR-B1: Wizard 3 Langkah Panduan Santunan
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Pengunjung**, saya ingin mengikuti panduan bertahap (memilih kondisi korban A–D, memilih jenis perlindungan beserta kota opsional, lalu melihat hasil) supaya saya memahami persyaratan tanpa kebingungan membaca teks peraturan yang panjang.
- **Kriteria Penerimaan:**
  1. **AC-B1.1 (Penyelesaian 3 Langkah & Sinkronisasi URL):**
     - *Given* pengunjung membuka `/panduan-santunan`,
     - *When* pengunjung memilih Kondisi `A` (Luka-luka dirawat) pada Langkah 1, memilih jenis perlindungan `"Lalu lintas jalan"` (`road_traffic`) pada Langkah 2, dan menekan tombol lihat hasil,
     - *Then* wizard berpindah ke Langkah 3 (Hasil), memperbarui indikator langkah ke `3 dari 3`, dan menyimpan parameter pilihan di query string URL agar tautan hasil dapat dibagikan atau dimuat ulang.
  2. **AC-B1.2 (Kasus Gagal / Melompati Langkah Tanpa Pilihan):**
     - *Given* pengunjung berada di Langkah 1 dan belum memilih kondisi korban,
     - *When* pengunjung menekan tombol `"Lanjut"`,
     - *Then* sistem menolak berpindah ke Langkah 2 dan menampilkan pesan validasi dengan atribut `role="alert"`.

#### FR-B2: Hasil Panduan Santunan & Saran Kantor
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Pengunjung**, saya ingin melihat daftar dokumen persyaratan (dengan kotak centang bantu), batas waktu pengajuan, batas nominal informatif, dasar hukum, serta saran kantor pelayanan supaya saya dapat menyiapkan berkas dengan benar.
- **Kriteria Penerimaan:**
  1. **AC-B2.1 (Data Berasal dari Database & Sesuai Skenario):**
     - *Given* pengunjung menyelesaikan wizard untuk Kondisi `C` (Luka lalu meninggal dunia) dan perlindungan `public_transport` serta memilih kota `"Surabaya"`,
     - *When* halaman hasil ditampilkan,
     - *Then* sistem menampilkan daftar dokumen untuk skenario `C` (termasuk dokumen wajib dan bersyarat), aturan `FILING_DEADLINE`, batas nominal informatif `DEATH` dan `MEDICAL` dari tabel `benefit_rules`, dasar hukum dari `regulations`, serta daftar kantor aktif di `"Surabaya"`.
  2. **AC-B2.2 (Kasus Khusus / Jawaban "Tidak Tahu" Jenis Perlindungan):**
     - *Given* pengunjung memilih kondisi korban `A` pada Langkah 1,
     - *When* pengunjung memilih `"Tidak tahu"` (`coverage_type = unknown`) pada Langkah 2,
     - *Then* sistem menampilkan perbandingan informasi kedua rezim perlindungan (`public_transport` dan `road_traffic`) secara berdampingan dengan penjelasan netral serta tombol ajakan berkonsultasi ke petugas.
  3. **AC-B2.3 (Penanda Baris Belum Terverifikasi):**
     - *Given* salah satu baris pada `benefit_rules` atau `claim_rules` yang ditampilkan memiliki `needs_verification = true`,
     - *When* hasil wizard dirender,
     - *Then* baris tersebut tetap ditampilkan disertai lencana teks `"Informasi sedang diverifikasi terhadap sumber resmi"`.

#### FR-B3: Cetak / Unduh Daftar Dokumen Persyaratan
- **Prioritas MoSCoW:** *Should Have*
- **User Story:** Sebagai **Pengunjung**, saya ingin mencetak atau menyimpan daftar dokumen persyaratan beserta penafian dan tanggal cetak supaya saya dapat membawanya sebagai daftar periksa fisik saat mengurus berkas.
- **Kriteria Penerimaan:**
  1. **AC-B3.1 (Kelengkapan Elemen Cetak):**
     - *Given* pengunjung berada di Langkah 3 (Hasil) Wizard Panduan Santunan,
     - *When* pengunjung menggunakan fitur `"Cetak / Simpan PDF"`,
     - *Then* tampilan cetak memuat kondisi korban yang dipilih, daftar dokumen dengan kotak centang, batas waktu informatif, dasar hukum, kotak penafian lengkap, serta tanggal cetak, dan menyembunyikan elemen navigasi/tombol interaktif.
  2. **AC-B3.2 (Kasus Gagal / Cetak Sebelum Hasil Tersedia):**
     - *Given* pengunjung masih berada di Langkah 1 atau Langkah 2 wizard,
     - *When* halaman dirender,
     - *Then* tombol `"Cetak / Simpan PDF"` belum ditampilkan.

#### FR-B4: Halaman Dasar Hukum dan Besaran Santunan
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Pengunjung**, saya ingin melihat tabel peraturan dan tabel besaran santunan lengkap beserta pasal, tanggal berlaku, dan tanggal verifikasi supaya saya dapat memeriksa rujukan peraturan secara transparan.
- **Kriteria Penerimaan:**
  1. **AC-B4.1 (Data Dinamis dari Tabel `regulations` dan `benefit_rules`):**
     - *Given* database memiliki data peraturan dan aturan besaran santunan yang berlaku pada hari ini,
     - *When* pengunjung mengakses `/dasar-hukum`,
     - *Then* halaman menampilkan seluruh peraturan dan besaran santunan yang berlaku beserta nomor pasal, tautan sumber (`source_url`), dan status verifikasi tanpa ada angka rupiah yang di-*hardcode* di berkas Blade.
  2. **AC-B4.2 (Versi Lama Tidak Ditampilkan sebagai Aturan Aktif):**
     - *Given* terdapat baris `benefit_rules` lama yang memiliki `effective_to` di masa lalu dan baris versi baru yang berlaku saat ini,
     - *When* pengunjung mengakses `/dasar-hukum`,
     - *Then* tabel utama hanya menampilkan baris aturan yang masih berlaku pada tanggal hari ini.

#### FR-B5: Kotak Penafian dan Larangan Frasa Keputusan Klaim
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Pengunjung**, saya ingin membaca penafian yang jelas di bagian atas setiap halaman panduan dan dasar hukum supaya saya memahami bahwa informasi di portal ini bersifat umum dan bukan keputusan persetujuan klaim.
- **Kriteria Penerimaan:**
  1. **AC-B5.1 (Keberadaan Kotak Informasi Umum di Atas Hasil):**
     - *Given* pengunjung membuka halaman hasil `/panduan-santunan` atau `/dasar-hukum`,
     - *When* halaman selesai dimuat,
     - *Then* komponen `KotakInformasi` (penafian) tampil di atas tabel/daftar hasil.
  2. **AC-B5.2 (Bebas dari Frasa Terlarang):**
     - *Given* seluruh kombinasi skenario (`A`–`D` x 3 jenis perlindungan) dijalankan pada `/panduan-santunan` dan `/dasar-hukum`,
     - *When* keluaran HTML diperiksa secara otomatis,
     - *Then* HTML tidak mengandung frasa `"Anda berhak"`, `"pasti disetujui"`, atau `"pasti cair"` (tanpa peka huruf besar/kecil).

---

### C. Layanan Konsultasi Klaim (`FR-C1` s.d. `FR-C10`)

#### FR-C1: Formulir Pengiriman Konsultasi Publik
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Penanya**, saya ingin mengirim pertanyaan konsultasi ke kantor cabang tertentu (atau ke Layanan Pusat bila saya belum tahu kantornya) dengan mencantumkan minimal satu kontak (email atau telepon) dan menyetujui kebijakan privasi supaya pertanyaan saya ditangani oleh petugas yang tepat.
- **Kriteria Penerimaan:**
  1. **AC-C1.1 (Kirim Valid dengan Email Saja atau Telepon Saja):**
     - *Given* penanya mengisi kantor tujuan aktif (atau memilih `"Layanan Pusat"` yang memetakan ke kantor `head_office`), topik, subjek, pesan, nama, dan **hanya mengisi nomor telepon** (`requester_email` dikosongkan), serta mencentang kotak persetujuan data pribadi,
     - *When* penanya menekan tombol `"Kirim Konsultasi"`,
     - *Then* sistem menormalisasi `requester_email` menjadi `null`, mengenkripsi `requester_name`, `requester_phone`, `subject`, dan `body` pesan pertama, menyimpan `consent_version` dan `consented_at`, serta membuat tiket berstatus `new`.
  2. **AC-C1.2 (Kasus Gagal / Tanpa Kontak Sama Sekali atau Tanpa Persetujuan):**
     - *Given* penanya mengosongkan baik kolom email maupun kolom telepon, **atau** tidak mencentang kotak persetujuan data pribadi,
     - *When* penanya menekan tombol `"Kirim Konsultasi"`,
     - *Then* sistem menolak penyimpanan tiket dan menampilkan pesan galat Bahasa Indonesia yang jelas pada kolom terkait.
  3. **AC-C1.3 (Kasus Gagal / Kantor Nonaktif atau Honeypot Terisi):**
     - *Given* permintaan pengiriman memanipulasi `office_id` ke kantor yang `is_active = false` atau `handles_claims = false`, **atau** mengisi kolom tersembunyi *honeypot*,
     - *When* formulir dikirim,
     - *Then* sistem menolak pembuatan tiket dan tidak menyimpan baris baru di tabel `consultations`.

#### FR-C2: Pembuatan Kode Tiket Acak dan PIN 6 Digit (Tampil Sekali)
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Penanya**, saya ingin memperoleh kode tiket unik dan PIN 6 digit tepat satu kali setelah mengirim konsultasi supaya hanya saya yang dapat membuka percakapan tiket tersebut tanpa perlu membuat akun.
- **Kriteria Penerimaan:**
  1. **AC-C2.1 (Format Kode Tiket, Hash PIN, dan Tampil Sekali):**
     - *Given* penanya berhasil mengirim formulir konsultasi yang valid,
     - *When* halaman konfirmasi ditampilkan,
     - *Then* sistem menampilkan kode tiket berformat `KS-YYYYMMDD-XXXX` (4 karakter acak tanpa `0/O/1/I`) dan PIN 6 digit disertai header HTTP `Cache-Control: no-store`, sedangkan di database kolom `pin_hash` menyimpan *hash* bcrypt (bukan PIN asli).
  2. **AC-C2.2 (Kasus Gagal / Muat Ulang Halaman Konfirmasi Tidak Menampilkan PIN Lagi):**
     - *Given* penanya sudah melihat halaman konfirmasi yang menampilkan PIN 6 digit,
     - *When* penanya memuat ulang (*refresh*) halaman tersebut,
     - *Then* PIN 6 digit **tidak ditampilkan lagi** di layar.

#### FR-C3: Pelacakan Tiket dan Percakapan Penanya (Anti-Enumerasi & Lockout)
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Penanya**, saya ingin melacak status tiket dan membalas pesan petugas menggunakan kode tiket dan PIN 6 digit supaya saya dapat menindaklanjuti konsultasi dengan aman.
- **Kriteria Penerimaan:**
  1. **AC-C3.1 (Verifikasi Berhasil & Catatan Internal Tersembunyi):**
     - *Given* tiket `KS-20261118-ABCD` memiliki 1 pesan penanya, 1 balasan petugas (`is_internal = false`), dan 1 catatan internal petugas (`is_internal = true`),
     - *When* penanya memasukkan kode tiket dan PIN yang benar di `/konsultasi/lacak`,
     - *Then* sistem menampilkan status tiket, riwayat status, pesan penanya, dan balasan petugas, serta **tidak pernah** merender isi catatan internal (`is_internal = true`) di dalam HTML.
  2. **AC-C3.2 (Kasus Gagal / Pesan Galat Identik untuk Kode Salah vs PIN Salah):**
     - *Given* terdapat tiket valid `KS-20261118-ABCD`,
     - *When* pengguna A memasukkan kode yang tidak ada (`KS-20261118-ZZZZ`) dan pengguna B memasukkan kode valid (`KS-20261118-ABCD`) dengan PIN yang salah,
     - *Then* keduanya menerima pesan galat yang **persis sama** (*"Kode tiket atau PIN yang Anda masukkan tidak sesuai."*) sehingga keberadaan kode tiket tidak dapat ditebak.
  3. **AC-C3.3 (Kasus Gagal / Penguncian Setelah 5 Kali Percobaan PIN Gagal):**
     - *Given* seseorang telah gagal memasukkan PIN sebanyak 5 kali berturut-turut untuk kode tiket dan IP yang sama dalam rentang 15 menit,
     - *When* ia melakukan percobaan ke-6 (walaupun dengan PIN yang benar),
     - *Then* sistem menolak akses dan menampilkan pesan agar mencoba kembali setelah masa penguncian 15 menit berakhir.
  4. **AC-C3.4 (Balasan Penanya Mengubah Status Kembali ke `in_progress`):**
     - *Given* tiket berstatus `waiting_requester` atau `answered`,
     - *When* penanya yang terverifikasi mengirim pesan balasan baru,
     - *Then* pesan tersimpan terenkripsi dan status tiket otomatis berubah menjadi `in_progress`.

#### FR-C4: Notifikasi Email Tanpa Data Pribadi
- **Prioritas MoSCoW:** *Should Have*
- **User Story:** Sebagai **Penanya** dan **Petugas**, saya ingin menerima notifikasi email saat tiket dibuat atau dibalas tanpa memuat isi pesan sensitif maupun PIN di dalam email supaya saya segera mengetahui pembaruan tiket dengan tetap menjaga kerahasiaan data pribadi.
- **Kriteria Penerimaan:**
  1. **AC-C4.1 (Email Konfirmasi & Balasan Bebas Data Sensitif):**
     - *Given* penanya mengisi alamat email saat membuat tiket dan petugas kemudian membalas tiket tersebut,
     - *When* job notifikasi dijalankan melalui antrean (`ShouldQueue`),
     - *Then* email terkirim ke penanya dan petugas kantor terkait hanya memuat kode tiket, nama kantor, status, dan tautan `/konsultasi/lacak?kode=KS-...`, serta **tidak memuat** PIN, nama korban, nomor telepon, maupun isi pesan konsultasi.
  2. **AC-C4.2 (Kasus Khusus / Penanya Tidak Punya Email):**
     - *Given* penanya hanya mengisi nomor telepon (`requester_email = null`),
     - *When* tiket dibuat atau dibalas oleh petugas,
     - *Then* sistem tetap mengirim notifikasi email ke petugas kantor terkait, melewati pengiriman email ke penanya tanpa memicu *exception*/galat, dan tiket tetap tersimpan normal.

#### FR-C5: Kotak Masuk Petugas, Penugasan, Catatan Internal, dan Balasan Siap Pakai
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Petugas Layanan (`officer`)**, saya ingin melihat kotak masuk tiket khusus kantor saya, mengambil tiket, menulis catatan internal, dan membalas penanya menggunakan templat balasan siap pakai supaya saya dapat merespons konsultasi secara terarah dan konsisten.
- **Kriteria Penerimaan:**
  1. **AC-C5.1 (Daftar Tiket Tanpa Data Pribadi & Pembatasan Kantor):**
     - *Given* petugas berasal dari Kantor A (`office_id = 1`),
     - *When* petugas membuka daftar tiket di panel admin,
     - *Then* tabel daftar hanya menampilkan tiket milik Kantor A (`office_id = 1`) dengan kolom kode tiket, topik, skenario, status, petugas, dan indikator SLA, serta **tidak menampilkan** nama, email, telepon, subjek, maupun isi pesan.
  2. **AC-C5.2 (Ambil Tiket, Balas Publik, dan Rekam `first_response_at` Sekali Saja):**
     - *Given* tiket berstatus `new` dan `first_response_at = null`,
     - *When* petugas Kantor A mengambil tiket (`in_progress`) lalu mengirim balasan publik pertama,
     - *Then* status berubah menjadi `answered` (atau `waiting_requester`), `first_response_at` terisi waktu saat itu, dan balasan kedua selanjutnya tidak mengubah nilai `first_response_at` yang sudah tercatat.
  3. **AC-C5.3 (Kasus Gagal / Akses Lintas Kantor Ditolak 403):**
     - *Given* tiket nomor ID `99` merupakan milik Kantor B (`office_id = 2`),
     - *When* petugas atau admin kantor dari Kantor A (`office_id = 1`) mencoba membuka URL detail tiket `99` atau memanggil aksi balasan,
     - *Then* sistem menolak dengan status HTTP `403 Forbidden`.

#### FR-C6: Eskalasi Tiket Antar Kantor
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Petugas Layanan (`officer`)** atau **Admin Kantor (`branch_admin`)**, saya ingin mengalihkan (*eskalasi*) tiket ke kantor wilayah induk atau kantor tujuan lain disertai catatan alasan supaya pertanyaan yang berada di luar kewenangan kantor saya dapat ditangani oleh kantor yang tepat.
- **Kriteria Penerimaan:**
  1. **AC-C6.1 (Perpindahan Kantor, Pencatatan Riwayat, dan Pencabutan Akses Kantor Asal):**
     - *Given* tiket awalnya berada di Kantor Cabang A (`office_id = 10`, `original_office_id = null`),
     - *When* petugas Kantor A melakukan eskalasi ke Kantor Wilayah B (`office_id = 2`) dengan mengisi catatan alasan,
     - *Then* kolom `office_id` tiket berubah menjadi `2`, `original_office_id` terisi `10`, baris baru tercatat di `consultation_status_histories` (`from_office_id = 10`, `to_office_id = 2`), notifikasi dikirim ke petugas Kantor B, dan petugas Kantor A tidak lagi melihat atau dapat membuka tiket tersebut (`403`).
  2. **AC-C6.2 (Kasus Gagal / Eskalasi Tanpa Catatan Alasan):**
     - *Given* petugas memilih aksi eskalasi tiket ke kantor lain,
     - *When* kolom catatan alasan dikosongkan,
     - *Then* sistem menolak eskalasi dan menampilkan pesan validasi bahwa catatan alasan wajib diisi.

#### FR-C7: Unggahan dan Unduhan Lampiran Privat (Opsional Berdasarkan Pengaturan)
- **Prioritas MoSCoW:** *Could Have*
- **User Story:** Sebagai **Penanya** atau **Petugas**, saya ingin melampirkan berkas pendukung (PDF/JPG/PNG maksimal 5 MB) ketika fitur lampiran diaktifkan supaya penjelasan konsultasi lebih jelas tanpa mengekspos berkas ke publik.
- **Kriteria Penerimaan:**
  1. **AC-C7.1 (Fitur Nonaktif Secara Bawaan Menolak Unggahan):**
     - *Given* pengaturan `settings.attachments_enabled` bernilai `false`,
     - *When* halaman konsultasi dimuat atau ada permintaan HTTP langsung yang mengirim berkas lampiran,
     - *Then* kolom unggah tidak ditampilkan di antarmuka dan server menolak berkas unggahan.
  2. **AC-C7.2 (Validasi Ukuran, Tipe Isi Berkas/MIME, dan Penyimpanan Privat):**
     - *Given* `settings.attachments_enabled` bernilai `true`,
     - *When* pengguna mencoba mengunggah berkas berukuran `6 MB` **atau** berkas skrip `.php`/`.exe` yang diganti namanya menjadi `.pdf`,
     - *Then* server menolak unggahan dengan pesan galat validasi; sedangkan berkas PDF asli berukuran `1 MB` disimpan di disk privat dengan nama acak, `original_name` dienkripsi, dan hanya dapat diunduh melalui rute berotorisasi (`403` jika diakses oleh petugas kantor lain atau penanya tiket lain).

#### FR-C8: Penilaian Kepuasan Layanan Konsultasi
- **Prioritas MoSCoW:** *Should Have*
- **User Story:** Sebagai **Penanya**, saya ingin memberikan penilaian bintang (1 sampai 5) dan komentar opsional setelah tiket saya dijawab atau ditutup supaya kualitas layanan konsultasi kantor cabang dapat dievaluasi.
- **Kriteria Penerimaan:**
  1. **AC-C8.1 (Pemberian Penilaian Satu Kali & Enkripsi Komentar):**
     - *Given* tiket berstatus `answered` atau `closed` dan belum memiliki penilaian,
     - *When* penanya yang terverifikasi mengirim rating `5` dan komentar ulasan,
     - *Then* data tersimpan di `consultation_feedbacks` dengan `comment` terenkripsi, dan formulir penilaian tidak lagi dapat dikirim ulang untuk tiket yang sama.
  2. **AC-C8.2 (Kasus Gagal / Penilaian pada Tiket Belum Dijawab atau Rating di Luar 1–5):**
     - *Given* tiket masih berstatus `new` atau `in_progress` (atau input rating bernilai `0` atau `6`),
     - *When* permintaan penilaian dikirim,
     - *Then* sistem menolak penyimpanan penilaian.

#### FR-C9: Penutupan Otomatis Tiket Tidak Aktif
- **Prioritas MoSCoW:** *Should Have*
- **User Story:** Sebagai **Pengelola Sistem**, saya ingin sistem menutup secara otomatis tiket berstatus `waiting_requester` atau `answered` yang tidak memiliki aktivitas melebihi batas hari (`settings.auto_close_days`) supaya daftar tiket aktif tetap rapi dan akurat.
- **Kriteria Penerimaan:**
  1. **AC-C9.1 (Penutupan Otomatis Saat Melewati Batas Hari):**
     - *Given* `settings.auto_close_days = 14` dan terdapat tiket berstatus `waiting_requester` yang tidak memiliki aktivitas selama `15 hari`,
     - *When* perintah terjadwal `php artisan consultations:close-stale` dijalankan,
     - *Then* status tiket berubah menjadi `closed`, `closed_at` terisi, `consultation_status_histories` mencatat penutupan oleh `system`, dan `delete_after` pada lampiran tiket dihitung dari tanggal tutup tersebut.
  2. **AC-C9.2 (Mode `--dry-run` Tidak Mengubah Data):**
     - *Given* terdapat tiket yang memenuhi syarat penutupan otomatis,
     - *When* `php artisan consultations:close-stale --dry-run` dijalankan,
     - *Then* perintah hanya melaporkan jumlah tiket yang akan ditutup tanpa mengubah status di database.

#### FR-C10: Anonimisasi Data Pribadi Berdasarkan Retensi dan Permintaan Subjek Data
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Penanya (Subjek Data)** dan **Admin Pusat (`super_admin`)**, saya ingin data pribadi pada tiket dihapus/dianonimkan secara otomatis setelah masa retensi (`settings.anonymize_after_months`) atau segera atas permintaan penghapusan data supaya prinsip perlindungan data pribadi (UU PDP) terpenuhi tanpa merusak statistik agregat.
- **Kriteria Penerimaan:**
  1. **AC-C10.1 (Anonimisasi Menghapus Seluruh Data Pribadi & Mempertahankan Agregat):**
     - *Given* tiket telah berstatus `closed` selama lebih dari `12 bulan` (atau `super_admin` menjalankan `consultations:anonymize-one {code}`),
     - *When* proses anonimisasi dijalankan,
     - *Then* kolom `requester_name`, `requester_email`, `requester_phone`, `subject`, `accident_date`, `email_hash`, `ip_hash`, `consultation_messages.body`, dan `consultation_feedbacks.comment` dihapus/diganti penanda anonim, seluruh berkas `consultation_attachments` dihapus, `anonymized_at` terisi, sedangkan data agregat (`office_id`, `topic`, `claim_scenario_id`, `status`, `first_response_at`, `rating`) tetap utuh.
  2. **AC-C10.2 (Tiket yang Sudah Dianonimkan Tidak Dapat Dibuka dengan PIN Lama):**
     - *Given* sebuah tiket telah memiliki `anonymized_at IS NOT NULL`,
     - *When* penanya memasukkan kode tiket dan PIN lama di `/konsultasi/lacak`,
     - *Then* sistem menampilkan informasi bahwa data pribadi percakapan tiket tersebut telah dihapus sesuai kebijakan retensi privasi.

---

### D. Manajemen Konten Informasi (`FR-D1` s.d. `FR-D3`)

#### FR-D1: Pengelolaan dan Tampilan FAQ per Kategori
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Pengunjung**, saya ingin membaca daftar tanya-jawab umum (FAQ) yang dikelompokkan per kategori dan dapat dicari kata kuncinya supaya pertanyaan umum saya terjawab dengan cepat.
- **Kriteria Penerimaan:**
  1. **AC-D1.1 (Hanya Menampilkan FAQ yang Diterbitkan):**
     - *Given* terdapat 5 FAQ dengan `is_published = true` dan 1 FAQ dengan `is_published = false`,
     - *When* pengunjung membuka halaman `/faq`,
     - *Then* halaman hanya menampilkan 5 FAQ yang berstatus `is_published = true` diurutkan menurut `sort` dalam komponen *accordion* yang dapat dioperasikan dengan *keyboard*.
  2. **AC-D1.2 (Pembaruan FAQ oleh Admin Pusat Membersihkan Cache):**
     - *Given* halaman `/faq` menyajikan data yang telah di-*cache*,
     - *When* `super_admin` mengubah jawaban salah satu FAQ di panel admin,
     - *Then* *cache* FAQ langsung dibersihkan oleh *Observer* dan halaman `/faq` menampilkan jawaban terbaru.

#### FR-D2: Berita dan Himbauan Keselamatan
- **Prioritas MoSCoW:** *Should Have*
- **User Story:** Sebagai **Pengunjung**, saya ingin membaca berita kegiatan dan himbauan keselamatan berlalu lintas dari kantor pusat maupun kantor cabang supaya saya memperoleh informasi resmi terkini.
- **Kriteria Penerimaan:**
  1. **AC-D2.1 (Daftar & Detail Berita Terbit serta Sanitasi HTML):**
     - *Given* terdapat berita dengan `published_at` di masa lalu,
     - *When* pengunjung membuka `/berita` dan `/berita/{slug}`,
     - *Then* berita tampil dengan status `200`, dan apabila isi berita mengandung tag berbahaya seperti `<script>` atau `<iframe>`, tag tersebut telah dibersihkan (*sanitized*).
  2. **AC-D2.2 (Kasus Gagal / Berita Belum Terbit atau Draft Mengembalikan 404):**
     - *Given* sebuah berita memiliki `published_at = null` atau tanggal di masa depan,
     - *When* pengunjung mengakses `/berita` atau `/berita/{slug}` berita tersebut,
     - *Then* berita tidak muncul di daftar dan akses langsung ke `/berita/{slug}` mengembalikan status `404`.

#### FR-D3: Halaman Kanal Resmi, Kebijakan Privasi, dan Penafian
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Pengunjung**, saya ingin melihat daftar saluran layanan resmi PT Jasa Raharja (`/kanal-resmi`), kebijakan privasi (`/privasi`), dan penafian (`/penafian`) supaya saya mengetahui batas kewenangan portal penelitian ini dan cara mengakses kanal pengajuan klaim resmi.
- **Kriteria Penerimaan:**
  1. **AC-D3.1 (Tautan Keluar Kanal Resmi Aman & Berasal dari `settings`):**
     - *Given* data kontak dan aplikasi resmi disimpan di tabel `settings`,
     - *When* pengunjung membuka `/kanal-resmi`,
     - *Then* seluruh tautan eksternal memiliki atribut `target="_blank"` dan `rel="noopener noreferrer"` serta menampilkan pernyataan bahwa portal ini bukan kanal klaim resmi.
  2. **AC-D3.2 (Versi Persetujuan Privasi Tercantum & Dapat Diperbarui):**
     - *Given* `settings.consent_version` bernilai `'v1'`,
     - *When* `super_admin` memperbarui teks persetujuan privasi di pengaturan admin,
     - *Then* nilai `consent_version` naik otomatis (misal `'v2'`) dan ditampilkan pada halaman `/privasi` serta formulir `/konsultasi`.

---

### E. Panel Admin, Keamanan, Audit, dan Laporan (`FR-E1` s.d. `FR-E6`)

#### FR-E1: Autentikasi Staf, Kebijakan Kata Sandi, dan Pembatasan Percobaan
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Staf (`officer`, `branch_admin`, `super_admin`)**, saya ingin masuk ke panel `/admin` dengan autentikasi yang terlindung dari tebakan kata sandi dan mendukung 2FA supaya akun pengelolaan tidak disalahgunakan pihak luar.
- **Kriteria Penerimaan:**
  1. **AC-E1.1 (Pengguna Aktif Berhasil Masuk & Tercatat di Audit):**
     - *Given* seorang pengguna staf memiliki `is_active = true`,
     - *When* pengguna masuk di `/admin/login` dengan email dan kata sandi yang benar,
     - *Then* sesi diregenerasi, `last_login_at` diperbarui, dan baris `audit_logs` untuk aksi login tercatat.
  2. **AC-E1.2 (Kasus Gagal / Pengguna Nonaktif Ditolak Masuk):**
     - *Given* seorang pengguna staf memiliki `is_active = false`,
     - *When* pengguna tersebut mencoba masuk di `/admin/login` dengan kata sandi yang benar atau memiliki sesi sebelumnya,
     - *Then* `canAccessPanel()` mengembalikan `false` dan akses ke `/admin` ditolak.

#### FR-E2: Pembatasan Akses Berbasis Peran dan Kantor (Policy)
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Pengelola Sistem**, saya ingin setiap aksi terhadap tiket, kantor, pengguna, dan aturan hukum diperiksa melalui Laravel `Policy` berdasarkan `role` dan `office_id` supaya staf satu kantor tidak pernah dapat mengakses atau mengubah data kantor lain.
- **Kriteria Penerimaan:**
  1. **AC-E2.1 (`branch_admin` Hanya Mengelola Kantor dan Petugasnya Sendiri):**
     - *Given* seorang `branch_admin` ditempatkan di Kantor A (`office_id = 1`),
     - *When* ia membuat pengguna baru di panel admin,
     - *Then* ia hanya dapat membuat pengguna dengan peran `officer` pada `office_id = 1`, dan setiap percobaan membuat `super_admin`/`branch_admin` atau mengubah data Kantor B (`office_id = 2`) ditolak dengan status `403`.
  2. **AC-E2.2 (`officer` Hanya Mengelola Tiket Kantornya dan Dilarang Mengubah Profil Kantor/Regulasi):**
     - *Given* seorang `officer` ditempatkan di Kantor A (`office_id = 1`),
     - *When* ia mencoba mengakses halaman pengelolaan pengguna, mengubah profil kantor, atau mengubah tabel regulasi melalui URL langsung,
     - *Then* sistem menolak dengan status `403 Forbidden`.

#### FR-E3: Pencatatan Jejak Audit (`audit_logs`)
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Admin Pusat (`super_admin`)**, saya ingin seluruh perubahan pada data regulasi, profil kantor, pengguna, serta setiap pembukaan detail tiket oleh staf tercatat di `audit_logs` tanpa memuat data pribadi supaya seluruh aktivitas sensitif dapat diaudit.
- **Kriteria Penerimaan:**
  1. **AC-E3.1 (Pembukaan Detail Tiket & Perubahan Regulasi Tercatat):**
     - *Given* seorang petugas membuka halaman detail sebuah tiket konsultasi, atau `super_admin` memverifikasi baris aturan di `benefit_rules`,
     - *When* aksi tersebut terjadi,
     - *Then* sistem menambahkan baris baru di `audit_logs` berisi `user_id`, `action`, `subject_type`, `subject_id`, dan `changes` (tanpa menulis nama/email/telepon/isi pesan penanya).
  2. **AC-E3.2 (Kasus Gagal / Jejak Audit Tidak Dapat Diubah atau Dihapus dari UI):**
     - *Given* `super_admin` membuka halaman penampil Jejak Audit di `/admin`,
     - *When* halaman ditampilkan,
     - *Then* tidak ada aksi sunting maupun hapus pada baris `audit_logs`, dan peran `branch_admin` serta `officer` ditolak (`403`) bila mengakses halaman tersebut.

#### FR-E4: Dasbor Statistik Agregat
- **Prioritas MoSCoW:** *Should Have*
- **User Story:** Sebagai **Admin Kantor** dan **Admin Pusat**, saya ingin melihat ringkasan agregat di dasbor (jumlah tiket baru, rata-rata waktu respons pertama, jumlah tiket melewati SLA, distribusi topik, dan rata-rata penilaian kepuasan) sesuai cakupan kantor saya supaya kinerja layanan konsultasi terpantau.
- **Kriteria Penerimaan:**
  1. **AC-E4.1 (Agregat Terfilter Sesuai Cakupan Kantor Pengguna):**
     - *Given* Kantor A memiliki 3 tiket dan Kantor B memiliki 5 tiket,
     - *When* `branch_admin` Kantor A membuka dasbor `/admin`,
     - *Then* angka statistik pada widget hanya menghitung 3 tiket milik Kantor A (sedangkan `super_admin` melihat agregat seluruh kantor).
  2. **AC-E4.2 (Bebas dari Data Pribadi di Dasbor):**
     - *Given* dasbor `/admin` dirender untuk peran apa pun,
     - *When* keluaran HTML widget diperiksa,
     - *Then* tidak ada nama penanya, email, nomor telepon, maupun isi pesan di dalam widget dasbor.

#### FR-E5: Ekspor Laporan Agregat CSV Tanpa Data Pribadi
- **Prioritas MoSCoW:** *Should Have*
- **User Story:** Sebagai **Admin Kantor** dan **Admin Pusat**, saya ingin mengekspor laporan statistik konsultasi dalam format CSV yang hanya memuat angka agregat supaya laporan dapat digunakan untuk evaluasi tanpa risiko kebocoran data pribadi.
- **Kriteria Penerimaan:**
  1. **AC-E5.1 (Header dan Isi CSV Hanya Memuat Kolom Agregat):**
     - *Given* admin memilih rentang tanggal laporan dan menekan tombol `"Ekspor CSV"`,
     - *When* berkas CSV diunduh,
     - *Then* kolom CSV hanya berisi nama kantor, topik, status, jumlah tiket, rata-rata waktu respons pertama, dan rata-rata rating, serta **tidak memuat** kode tiket maupun kolom data pribadi penanya.
  2. **AC-E5.2 (Pembatasan Kantor pada Ekspor CSV):**
     - *Given* `branch_admin` Kantor A melakukan ekspor CSV,
     - *When* berkas CSV dihasilkan,
     - *Then* baris di dalam CSV hanya memuat data agregat Kantor A.

#### FR-E6: Perintah Interaktif `admin:create`
- **Prioritas MoSCoW:** *Must Have*
- **User Story:** Sebagai **Pengelola Sistem**, saya ingin membuat akun `super_admin` pertama melalui perintah terminal `php artisan admin:create` yang meminta kata sandi secara interaktif supaya sistem tidak pernah memiliki kata sandi bawaan di dalam kode maupun seeder.
- **Kriteria Penerimaan:**
  1. **AC-E6.1 (Pembuatan Akun `super_admin` Valid):**
     - *Given* pengelola menjalankan `php artisan admin:create` di terminal,
     - *When* pengelola mengisi nama, email unik, dan kata sandi minimal 12 karakter,
     - *Then* sistem menyimpan pengguna dengan `role = 'super_admin'`, `is_active = true`, `office_id = null`, dan kata sandi ter-hash.
  2. **AC-E6.2 (Kasus Gagal / Kata Sandi Kurang dari 12 Karakter atau Email Duplikat):**
     - *Given* pengelola menjalankan `php artisan admin:create`,
     - *When* pengelola memasukkan kata sandi 8 karakter atau email yang sudah terdaftar,
     - *Then* perintah menolak input tersebut dan menampilkan pesan validasi.

---

## 2. Daftar Kasus Khusus (Edge Cases) Wajib Uji

Tabel berikut merangkum 8 kasus khusus yang wajib diuji secara eksplisit:

| No | Kasus Khusus | FR Terkait | Perilaku Sistem yang Wajib Terjadi |
| :--- | :--- | :--- | :--- |
| 1 | **Data kantor kosong** (`office_hours` belum ada, `latitude`/`longitude` `null`, `email` `null`) | `FR-A2`, `FR-A3`, `FR-A5` | Halaman detail kantor tetap tampil (`200 OK`) tanpa teks `"null"`; lencana buka/tutup disembunyikan; pustaka peta Leaflet tidak dimuat; tombol Rute tetap bekerja memakai kueri alamat teks. |
| 2 | **Kantor nonaktif** (`is_active = false` atau *soft-deleted*) | `FR-A1`, `FR-A2`, `FR-C1` | Tidak muncul di pencarian `/kantor`, mengembalikan `404` bila dibuka lewat `/kantor/{slug}`, dan ditolak oleh validasi server bila dikirim sebagai `office_id` di form `/konsultasi`. |
| 3 | **Kode tiket salah** (tidak terdaftar di database) | `FR-C3` | Mengembalikan pesan galat yang **identik** dengan saat PIN salah (*"Kode tiket atau PIN yang Anda masukkan tidak sesuai."*), tanpa membocorkan apakah kode tiket tersebut ada. |
| 4 | **PIN salah 5 kali berturut-turut** | `FR-C3` | `RateLimiter` mengunci percobaan untuk kombinasi kode tiket + hash IP tersebut selama 15 menit; percobaan ke-6 langsung ditolak meskipun PIN benar. |
| 5 | **Tiket dialihkan/dieskalasi antar kantor** | `FR-C6`, `FR-E2` | `office_id` berpindah ke kantor tujuan baru, `original_office_id` tetap menyimpan kantor pertama, riwayat mencatat `from_office_id` dan `to_office_id`, serta staf kantor asal langsung kehilangan hak akses (`403`). |
| 6 | **Penanya tidak punya email** (hanya mengisi nomor telepon) | `FR-C1`, `FR-C4` | `requester_email` disimpan sebagai `null` (bukan string kosong terenkripsi); tiket berhasil dibuat; kode+PIN tampil di layar; job notifikasi hanya mengirim email ke petugas kantor tanpa gagal. |
| 7 | **Lampiran melebihi ukuran (> 5 MB) atau tipe berkas palsu** | `FR-C7` | Server memeriksa ukuran dan MIME dari isi berkas (*magic bytes*); berkas > 5 MB atau skrip yang disamarkan sebagai `.pdf`/`.jpg` langsung ditolak dengan pesan validasi. |
| 8 | **Wizard Panduan Santunan dengan jawaban "Tidak tahu"** (`coverage_type = unknown`) | `FR-B1`, `FR-B2` | Halaman hasil menampilkan kedua rezim perlindungan (`public_transport` dan `road_traffic`) secara berdampingan disertai penjelasan netral dan tombol konsultasi. |

---

## 3. Matriks Keterlacakan (Traceability Matrix)

| ID FR | Deskripsi Singkat | Tahap Implementasi | Jenis Pengujian Utama |
| :--- | :--- | :---: | :--- |
| **FR-A1** | Pencarian (`tsvector` + `pg_trgm` + `unaccent`) & filter kantor | Tahap 3, 4, 7 | Pest Feature (PostgreSQL) + Livewire Test + Browser QA |
| **FR-A2** | Halaman detail kantor & pra-isi konsultasi | Tahap 4, 7 | Pest Feature + Browser QA |
| **FR-A3** | Peta Leaflet opsional & tautan rute alamat | Tahap 4, 7 | Pest Feature + Browser QA |
| **FR-A4** | Penanda tanggal verifikasi kantor | Tahap 4, 6 | Pest Feature + Livewire Test |
| **FR-A5** | Status buka/tutup berdasarkan `office_hours` | Tahap 4, 7 | Pest Unit (`BusinessHours`) + Pest Feature |
| **FR-B1** | Wizard 3 langkah Panduan Santunan | Tahap 4, 7 | Pest Livewire + Browser QA + Aksesibilitas |
| **FR-B2** | Hasil wizard (dokumen, batas waktu, nominal, dasar hukum, saran kantor) | Tahap 3, 4, 7 | Pest Unit (`GuideResolver`) + Pest Livewire |
| **FR-B3** | Cetak / simpan daftar dokumen | Tahap 4, 7 | Pest Feature + Browser QA (`@media print`) |
| **FR-B4** | Halaman Dasar Hukum dan Besaran Santunan | Tahap 3, 4, 6 | Pest Feature + Livewire Test |
| **FR-B5** | Penafian wajib & pemeriksaan kata terlarang | Tahap 4, 7 | Pest Feature (Automated Regex/Grep Assertion) |
| **FR-C1** | Formulir pengiriman konsultasi publik | Tahap 3, 5, 7 | Pest Action (`CreateConsultation`) + Pest Livewire |
| **FR-C2** | Kode tiket acak & PIN 6 digit tampil sekali | Tahap 5, 7 | Pest Unit (`TicketCodeGenerator`, `PinService`) + Pest Feature |
| **FR-C3** | Pelacakan tiket, anti-enumerasi, & lockout 5x | Tahap 5, 7 | Pest Feature + Security Test |
| **FR-C4** | Notifikasi email antrean tanpa data pribadi | Tahap 5, 7 | Pest Feature (`Notification::fake()`) + Privacy Check |
| **FR-C5** | Kotak masuk petugas, ambil tiket, balas, catatan internal, balasan siap pakai | Tahap 5, 6, 7 | Pest Action + Pest Filament/Livewire + Authorization Matrix |
| **FR-C6** | Eskalasi tiket antar kantor dengan catatan | Tahap 5, 6, 7 | Pest Action (`EscalateConsultation`) + Authorization Matrix |
| **FR-C7** | Unggahan & unduhan lampiran privat | Tahap 5, 7 | Pest Feature (`Storage::fake()`) + Security Test |
| **FR-C8** | Penilaian kepuasan 1–5 & komentar terenkripsi | Tahap 3, 5, 7 | Pest Feature + Database Constraint Test |
| **FR-C9** | Job penutupan otomatis tiket tidak aktif | Tahap 5, 7 | Pest Feature (`travelTo()`) |
| **FR-C10** | Job anonimisasi retensi & anonimisasi satu tiket | Tahap 5, 6, 7 | Pest Feature (`travelTo()`) + Privacy Audit |
| **FR-D1** | Pengelolaan & tampilan FAQ per kategori | Tahap 3, 4, 6 | Pest Feature + Filament Test |
| **FR-D2** | Pengelolaan & tampilan Berita/Himbauan (sanitasi HTML) | Tahap 3, 4, 6, 7 | Pest Feature + Security/XSS Test |
| **FR-D3** | Halaman Kanal Resmi, Privasi, dan Penafian berversi | Tahap 4, 6 | Pest Feature + Filament Settings Test |
| **FR-E1** | Login staf, kata sandi kuat, lockout, & 2FA | Tahap 3, 6, 7 | Pest Feature + Security Test |
| **FR-E2** | Pembatasan akses berbasis peran & kantor (`Policy`) | Tahap 3, 6, 7 | Pest Authorization Matrix (100% kombinasi peran x kantor) |
| **FR-E3** | Pencatatan & penampil jejak audit (`audit_logs`) | Tahap 3, 6, 7 | Pest Feature + Privacy Check |
| **FR-E4** | Dasbor statistik agregat per cakupan kantor | Tahap 6, 7 | Pest Filament Widget Test + Performance (`EXPLAIN ANALYZE`) |
| **FR-E5** | Ekspor laporan agregat CSV tanpa data pribadi | Tahap 6, 7 | Pest Feature (Header & Content Inspection) |
| **FR-E6** | Perintah artisan `admin:create` interaktif | Tahap 0, 3, 6 | Pest Console Test |

---

## 4. Matriks Hak Akses (Access Control Matrix)

Matriks ini adalah spesifikasi wajib untuk implementasi `Policy`, *Global Scope*, dan pengujian matriks otorisasi otomatis di Tahap 3 dan Tahap 6:

| Aksi / Sumber Daya | Tamu / Pengguna Nonaktif | Petugas Layanan (`officer`) | Admin Kantor (`branch_admin`) | Admin Pusat (`super_admin`) |
| :--- | :---: | :---: | :---: | :---: |
| **Akses Panel `/admin`** | Tidak | Ya | Ya | Ya |
| **Lihat Daftar & Detail Tiket Konsultasi** | Tidak *(Penanya via Kode+PIN di rute publik)* | **Hanya kantor sendiri** (`office_id`) | **Hanya kantor sendiri** (`office_id`) | Ya (Semua kantor) |
| **Ambil Tiket Sendiri (`Assign to self`)** | Tidak | **Hanya kantor sendiri** | **Hanya kantor sendiri** | Ya |
| **Tugaskan Tiket ke Petugas Lain (`Assign to officer`)** | Tidak | Tidak | **Hanya kantor sendiri** | Ya |
| **Balas Tiket / Minta Info / Tambah Catatan Internal / Tutup / Tandai Spam** | Tidak | **Hanya kantor sendiri** | **Hanya kantor sendiri** | Ya |
| **Eskalasi Tiket ke Kantor Induk/Tujuan Lain** | Tidak | **Hanya kantor sendiri** *(setelah eskalasi, akses kantor asal berakhir)* | **Hanya kantor sendiri** *(setelah eskalasi, akses kantor asal berakhir)* | Ya |
| **Anonimkan Paksa Satu Tiket (`anonymize-one`)** | Tidak | Tidak | Tidak | Ya |
| **Lihat Profil & Jam Layanan Kantor di Admin** | Tidak | **Hanya kantor sendiri** (Lihat saja) | **Hanya kantor sendiri** | Ya (Semua kantor) |
| **Ubah Profil Kantor, Jam Layanan, & Tandai Terverifikasi** | Tidak | Tidak | **Hanya kantor sendiri** *(tidak boleh ubah jenis, induk, atau status aktif)* | Ya (Semua kantor) |
| **Tambah / Nonaktifkan Kantor Baru & Impor CSV Kantor** | Tidak | Tidak | Tidak | Ya |
| **Kelola Balasan Siap Pakai (`canned_responses`)** | Tidak | Lihat & pakai (Global + kantornya) | **Hanya kantor sendiri** (Buat/Ubah/Hapus milik kantornya) | Ya (Global & semua kantor) |
| **Kelola Berita / Himbauan (`posts`)** | Tidak | Tidak | **Hanya kantor sendiri** (`office_id` miliknya) | Ya (Semua berita & pusat) |
| **Kelola Regulasi, Besaran Santunan, Aturan Klaim, Skenario, & Dokumen** | Tidak | Tidak | Tidak | Ya |
| **Kelola FAQ & Pengaturan Sistem (`settings`)** | Tidak | Tidak | Tidak | Ya |
| **Kelola Akun Pengguna (`users`)** | Tidak | Tidak | **Hanya `officer` di kantor sendiri** *(tidak bisa buat `branch_admin`/`super_admin`)* | Ya (Semua peran & kantor) |
| **Lihat Dasbor & Ekspor Laporan Agregat CSV** | Tidak | **Hanya agregat kantor sendiri** (Dasbor saja) | **Hanya agregat kantor sendiri** (Dasbor & CSV) | Ya (Semua kantor & filter per kantor) |
| **Lihat Jejak Audit (`audit_logs`)** | Tidak | Tidak | Tidak | Ya (Hanya baca, tidak bisa ubah/hapus) |
