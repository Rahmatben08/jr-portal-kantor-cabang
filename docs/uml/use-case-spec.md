# Spesifikasi Tertulis Use Case (`use-case-spec`)

Dokumen ini menjabarkan spesifikasi rinci untuk ke-13 *use case* (`U1` s.d. `U13`) pada `docs/uml/use-case.md` dan `docs/00-rancangan-sistem.md`.

---

## U1: Cari dan Lihat Profil Kantor
- **Aktor Utama:** Pengunjung
- **Prasyarat:** Halaman `/kantor` dapat diakses dan database memiliki data kantor aktif (`is_active = true`).
- **Alur Utama:**
  1. Pengunjung membuka halaman `/kantor`.
  2. Pengunjung mengetikkan kata kunci nama/kota kantor atau memilih filter provinsi, kota, dan jenis kantor.
  3. Sistem menjalankan pencarian menggunakan `tsvector`, `pg_trgm`, dan `unaccent` pada kantor aktif serta menampilkan daftar kartu kantor yang relevan.
  4. Pengunjung memilih salah satu kantor untuk membuka `/kantor/{slug}`.
  5. Sistem menampilkan profil kantor (alamat, telepon, email bila ada, jam layanan bila terkonfirmasi, tanggal verifikasi terakhir, relasi kantor induk/bawahan, tombol rute, dan tombol konsultasi).
- **Alur Alternatif:**
  - *A1 (Tidak ada hasil pencarian):* Sistem menampilkan pesan bahwa kantor tidak ditemukan dan menyediakan tombol untuk mengatur ulang filter.
  - *A2 (Jam layanan atau koordinat kosong):* Sistem menyembunyikan lencana buka/tutup dan peta Leaflet, menampilkan keterangan netral, serta membangun tautan rute dari teks alamat.
  - *A3 (Kantor nonaktif diakses langsung via URL):* Sistem mengembalikan respons `404 Not Found`.
- **Pascakondisi:** Pengunjung memperoleh informasi kontak/rute kantor atau berpindah ke formulir konsultasi dengan kantor tujuan terpilih.

---

## U2: Gunakan Wizard Panduan Santunan
- **Aktor Utama:** Pengunjung
- **Prasyarat:** Data `claim_scenarios`, `documents`, `benefit_rules`, `claim_rules`, dan `regulations` tersedia di database.
- **Alur Utama:**
  1. Pengunjung membuka `/panduan-santunan`.
  2. **Langkah 1:** Pengunjung memilih salah satu kondisi korban (`A` s.d. `D`).
  3. **Langkah 2:** Pengunjung memilih jenis perlindungan (`public_transport`, `road_traffic`, atau `unknown`) serta memilih provinsi/kota secara opsional.
  4. **Langkah 3 (Hasil):** Sistem memanggil `GuideResolver` dan menampilkan Kotak Informasi Umum (penafian) di bagian atas, daftar dokumen dengan kotak centang, aturan batas waktu pengajuan, batas nominal informatif, dasar hukum beserta tanggal berlaku & tanggal verifikasi, serta saran kantor cabang.
  5. Pengunjung dapat memilih untuk mencetak daftar dokumen, mencari kantor, atau melanjutkan ke formulir konsultasi dengan skenario terisi otomatis.
- **Alur Alternatif:**
  - *A1 (Pengunjung memilih "Tidak tahu" jenis perlindungan):* Sistem menampilkan perbandingan kedua rezim perlindungan secara berdampingan dan menyarankan konsultasi ke petugas.
  - *A2 (Terdapat aturan yang `needs_verification = true`):* Sistem menampilkan penanda *"Informasi sedang diverifikasi terhadap sumber resmi"* pada baris terkait.
- **Pascakondisi:** Pengunjung memahami daftar dokumen dan batas waktu pengajuan secara informatif.

---

## U3: Baca Dasar Hukum, FAQ, dan Berita
- **Aktor Utama:** Pengunjung
- **Prasyarat:** Halaman `/dasar-hukum`, `/faq`, `/berita`, `/kanal-resmi`, `/privasi`, dan `/penafian` aktif.
- **Alur Utama:**
  1. Pengunjung memilih menu Dasar Hukum, FAQ, Berita, atau Kanal Resmi.
  2. Sistem menyajikan data terbit dari cache/database disertai penafian informasi umum.
  3. Pada halaman FAQ, pengunjung dapat memfilter pertanyaan per kategori atau kata kunci.
- **Alur Alternatif:**
  - *A1 (Pengunjung mengakses URL berita yang belum terbit):* Sistem mengembalikan `404 Not Found`.
- **Pascakondisi:** Pengunjung mendapatkan informasi peraturan, tanya-jawab umum, atau tautan menuju kanal resmi perusahaan.

---

## U4: Kirim Tiket Konsultasi
- **Aktor Utama:** Penanya
- **Prasyarat:** Halaman `/konsultasi` aktif dan minimal satu kantor aktif (`handles_claims = true`) tersedia di database.
- **Alur Utama:**
  1. Penanya membuka `/konsultasi`.
  2. Penanya memilih kantor tujuan (atau memilih *"Layanan Pusat"* yang memetakan ke kantor `head_office`), memilih topik, skenario kondisi korban (opsional), mengisi subjek, pesan pertanyaan, tanggal kejadian (opsional), nama lengkap, serta minimal satu kontak (email atau telepon).
  3. Penanya membaca peringatan larangan menulis NIK/KTP/rekening dan mencentang kotak persetujuan data pribadi (`consent_version`).
  4. Sistem memeriksa *honeypot*, batas laju (*throttle*), dan validasi input.
  5. Sistem menormalisasi kontak kosong menjadi `null`, mengenkripsi data pribadi (`requester_name`, `requester_email`, `requester_phone`, `subject`, `body`), membuat kode tiket acak (`KS-YYYYMMDD-XXXX`) dan hash dari PIN 6 digit, serta menyimpan tiket berstatus `new`.
  6. Sistem menampilkan halaman konfirmasi berisi kode tiket dan PIN 6 digit **satu kali** (dengan header `Cache-Control: no-store`) dan mengantrekan email notifikasi.
- **Alur Alternatif:**
  - *A1 (Validasi gagal / kontak kosong keduanya / persetujuan belum dicentang):* Sistem menampilkan pesan galat yang menjelaskan cara memperbaiki input.
  - *A2 (Penanya hanya mengisi nomor telepon tanpa email):* Tiket tetap dibuat dan notifikasi email hanya dikirim ke petugas kantor tujuan.
  - *A3 (Halaman konfirmasi dimuat ulang):* PIN 6 digit tidak ditampilkan kembali.
- **Pascakondisi:** Tiket baru berstatus `new` tersimpan terenkripsi di database dan siap ditangani petugas kantor tujuan.

---

## U5: Lacak dan Balas Tiket
- **Aktor Utama:** Penanya
- **Prasyarat:** Penanya memiliki kode tiket dan PIN 6 digit dari tiket yang belum dianonimkan.
- **Alur Utama:**
  1. Penanya membuka `/konsultasi/lacak` dan memasukkan kode tiket beserta PIN 6 digit.
  2. Sistem memeriksa batas percobaan `PinService` dan memverifikasi kecocokan kode tiket serta hash PIN.
  3. Sistem menyimpan izin akses tiket pada sesi sementara (berlaku 30 menit tanpa menyimpan PIN) dan menampilkan detail tiket: status, timeline status, dan riwayat pesan publik (`is_internal = false`).
  4. Penanya menulis pesan balasan tambahan (dan lampiran bila fitur diaktifkan).
  5. Sistem menyimpan pesan terenkripsi; jika status sebelumnya `answered` atau `waiting_requester`, status kembali menjadi `in_progress`, dan sistem mengantrekan notifikasi ke petugas kantor.
- **Alur Alternatif:**
  - *A1 (Kode tiket tidak ditemukan atau PIN salah):* Sistem menampilkan pesan galat yang identik untuk keduanya dan menambah penghitung kegagalan.
  - *A2 (Gagal 5 kali dalam 15 menit):* Sistem mengunci akses pelacakan untuk kombinasi kode tiket + hash IP tersebut selama 15 menit.
  - *A3 (Tiket sudah berstatus `closed`):* Kolom balasan dinonaktifkan dan sistem menyarankan pembuatan tiket baru dengan merujuk kode lama.
  - *A4 (Tiket sudah dianonimkan):* Sistem menampilkan pemberitahuan bahwa data pribadi tiket telah dihapus sesuai kebijakan retensi.
- **Pascakondisi:** Penanya melihat perkembangan tiket atau berhasil mengirim balasan lanjutan.

---

## U6: Beri Penilaian Layanan
- **Aktor Utama:** Penanya
- **Prasyarat:** Penanya telah terverifikasi di halaman pelacakan (`U5`), tiket berstatus `answered` atau `closed`, dan belum ada penilaian untuk tiket tersebut.
- **Alur Utama:**
  1. Penanya memilih skor kepuasan (1 sampai 5 bintang) dan mengisi komentar ulasan opsional.
  2. Sistem memvalidasi input, mengenkripsi `comment`, dan menyimpan data ke `consultation_feedbacks`.
- **Alur Alternatif:**
  - *A1 (Penilaian sudah pernah dikirim):* Sistem menolak pengiriman ulang dan menyembunyikan formulir penilaian.
- **Pascakondisi:** Penilaian kepuasan tercatat tepat satu kali untuk tiket tersebut.

---

## U7: Jawab dan Kelola Tiket Kantor
- **Aktor Utama:** Petugas Layanan (`officer`), Admin Kantor (`branch_admin`), Admin Pusat (`super_admin`)
- **Prasyarat:** Aktor telah login di `/admin` dan memiliki hak akses (`ConsultationPolicy`) terhadap `office_id` tiket.
- **Alur Utama:**
  1. Petugas membuka menu Konsultasi di `/admin` yang menampilkan daftar tiket kantornya tanpa kolom data pribadi.
  2. Petugas membuka detail satu tiket; sistem mencatat aksi `consultation.viewed` ke `audit_logs`.
  3. Petugas menekan aksi **"Ambil Tiket"** (`AssignConsultation`); status berubah dari `new` menjadi `in_progress`.
  4. Petugas menulis balasan publik (dapat memilih templat dari `canned_responses`) dan memilih status tujuan (`answered` atau `waiting_requester`).
  5. Sistem mengenkripsi pesan, mengisi `first_response_at` bila ini respons pertama petugas, memperbarui status, mencatat `consultation_status_histories`, dan mengantrekan email notifikasi ke penanya (bila ada email).
- **Alur Alternatif:**
  - *A1 (Menambahkan catatan internal):* Petugas memilih aksi **"Catatan Internal"** (`is_internal = true`); catatan disimpan terenkripsi dengan label khusus staf dan tidak pernah dikirim atau ditampilkan ke penanya.
  - *A2 (Menandai tiket sebagai spam):* Petugas memilih **"Tandai Spam"**; status berubah menjadi `spam` dan disembunyikan dari kotak masuk utama.
- **Pascakondisi:** Tiket terjawab atau diperbarui statusnya beserta jejak riwayat dan audit.

---

## U8: Eskalasi Tiket Antar Kantor
- **Aktor Utama:** Petugas Layanan (`officer`), Admin Kantor (`branch_admin`), Admin Pusat (`super_admin`)
- **Prasyarat:** Tiket belum berstatus `closed`/`spam` dan aktor memiliki akses ke kantor tiket saat ini.
- **Alur Utama:**
  1. Pada halaman detail tiket, aktor memilih aksi **"Eskalasi Tiket"**.
  2. Aktor memilih kantor tujuan baru (misal kantor wilayah induk atau kantor pusat) dan mengisi catatan alasan eskalasi (wajib).
  3. Sistem menjalankan `EscalateConsultation` dalam transaksi database: mengisi `original_office_id` (bila eskalasi pertama), memindahkan `office_id` ke kantor baru, mengosongkan `assigned_to`, mencatat `from_office_id` dan `to_office_id` di `consultation_status_histories`, serta mengirim notifikasi ke petugas kantor tujuan baru.
- **Alur Alternatif:**
  - *A1 (Catatan alasan kosong):* Sistem menolak eskalasi dengan pesan validasi.
- **Pascakondisi:** Tiket berpindah ke kotak masuk kantor tujuan baru dan kantor asal tidak lagi memiliki akses ke tiket tersebut.

---

## U9: Kelola Profil dan Jam Layanan Kantor
- **Aktor Utama:** Admin Kantor (`branch_admin`), Admin Pusat (`super_admin`)
- **Prasyarat:** Aktor login di `/admin`; `branch_admin` dibatasi hanya pada `office_id` miliknya.
- **Alur Utama:**
  1. Admin membuka halaman sunting kantor.
  2. Admin memperbarui alamat, telepon, email, wilayah kerja, koordinat/tautan peta, foto kantor, serta daftar jam layanan per hari (`office_hours`).
  3. Admin menekan aksi **"Tandai Terverifikasi"** atau menyimpan perubahan.
  4. Sistem memperbarui `verified_at`, membersihkan cache direktori kantor, dan mencatat perubahan (`diff`) ke `audit_logs`.
- **Alur Alternatif:**
  - *A1 (`branch_admin` mencoba mengubah jenis kantor, kantor induk, atau status aktif):* Kolom tersebut dikunci/ditolak oleh server.
- **Pascakondisi:** Data profil kantor terbaru langsung tampil di portal publik.

---

## U10: Kelola Akun Petugas Kantor
- **Aktor Utama:** Admin Kantor (`branch_admin`)
- **Prasyarat:** Aktor login sebagai `branch_admin` yang aktif.
- **Alur Utama:**
  1. Admin Kantor membuka menu Pengguna di `/admin`.
  2. Admin Kantor menambahkan pengguna baru untuk kantornya; sistem mengunci `role = 'officer'` dan `office_id` sesuai kantor admin tersebut, lalu mengirim tautan penetapan kata sandi.
  3. Bila petugas sudah tidak bertugas, Admin Kantor menonaktifkan akun (`is_active = false`).
  4. Sistem mencatat seluruh aksi di `audit_logs`.
- **Alur Alternatif:**
  - *A1 (`branch_admin` mencoba membuat `super_admin` atau mengelola pengguna kantor lain):* Sistem menolak dengan `403 Forbidden`.
- **Pascakondisi:** Akun petugas kantor terkelola tanpa celah eskalasi hak akses.

---

## U11: Kelola Regulasi, Besaran, Dokumen, FAQ, Berita, dan Pengaturan
- **Aktor Utama:** Admin Pusat (`super_admin`) *(serta `branch_admin` khusus untuk berita kantornya)*
- **Prasyarat:** Aktor login sebagai `super_admin`.
- **Alur Utama:**
  1. Admin Pusat membuka resource Peraturan, Besaran Santunan (`benefit_rules`), Aturan Klaim (`claim_rules`), Skenario, atau Dokumen.
  2. Untuk memverifikasi data hukum awal, Admin Pusat mengisi `source_url` primer dan catatan, lalu menekan **"Tandai Terverifikasi"** (`needs_verification = false`, `verified_at = now()`).
  3. Jika terjadi perubahan nominal atau batas waktu pada aturan yang sudah terverifikasi, Admin Pusat menekan **"Buat Versi Baru"** yang mengisi `effective_to` pada baris lama dan membuat baris baru.
  4. Sistem membersihkan cache panduan publik dan mencatat perubahan ke `audit_logs`.
- **Alur Alternatif:**
  - *A1 (Menandai terverifikasi tanpa `source_url`):* Sistem menolak aksi dan meminta URL sumber primer.
- **Pascakondisi:** Data hukum, FAQ, berita, dan pengaturan sistem diperbarui dengan jejak audit dan langsung tercermin di halaman publik.

---

## U12: Kelola Semua Pengguna, Anonimisasi, dan Lihat Jejak Audit
- **Aktor Utama:** Admin Pusat (`super_admin`)
- **Prasyarat:** Aktor login sebagai `super_admin`.
- **Alur Utama:**
  1. Admin Pusat dapat membuat/menonaktifkan akun `super_admin`, `branch_admin`, dan `officer` untuk seluruh kantor, atau mengimpor data kantor melalui CSV (`offices:import`).
  2. Apabila terdapat permintaan penghapusan data pribadi dari subjek data (penanya), Admin Pusat membuka tiket terkait dan menjalankan aksi **"Anonimkan Tiket"** (`consultations:anonymize-one`) dengan catatan konfirmasi.
  3. Admin Pusat meninjau halaman Jejak Audit (`audit_logs`) menggunakan filter pengguna, jenis aksi, dan rentang tanggal.
- **Alur Alternatif:**
  - *A1 (Percobaan menyunting/menghapus `audit_logs`):* Sistem tidak menyediakan aksi ubah/hapus demi menjaga integritas jejak audit.
- **Pascakondisi:** Hak subjek data terpenuhi dan aktivitas sistem terpantau.

---

## U13: Lihat Dasbor dan Ekspor Laporan Agregat
- **Aktor Utama:** Admin Kantor (`branch_admin`), Admin Pusat (`super_admin`) *(serta `officer` untuk melihat dasbor kantornya)*
- **Prasyarat:** Aktor login di `/admin`.
- **Alur Utama:**
  1. Aktor membuka dasbor `/admin` dan melihat widget statistik agregat (tiket baru, belum diambil, rata-rata waktu respons pertama, melewati SLA, distribusi topik, dan rata-rata penilaian) sesuai cakupan kantornya.
  2. Pada halaman Laporan, Admin Kantor atau Admin Pusat memilih rentang tanggal dan menekan **"Ekspor CSV"**.
  3. Sistem menghasilkan berkas CSV yang hanya memuat kolom statistik agregat tanpa kode tiket maupun data pribadi.
- **Alur Alternatif:**
  - *A1 (Tidak ada tiket pada rentang tanggal yang dipilih):* Sistem menghasilkan tabel/CSV kosong dengan header kolom yang tetap valid.
- **Pascakondisi:** Statistik kinerja layanan konsultasi diperoleh tanpa mengekspos data pribadi penanya.
