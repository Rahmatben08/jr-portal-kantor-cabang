# Perancangan Sistem: Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan (Prototipe)

| Parameter | Keterangan |
|---|---|
| Proyek | Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan |
| Dokumen | Perancangan Sistem (System Design) |
| Versi | 1.1 |
| Tanggal | 19 November 2026 |
| Status | Disetujui (Keputusan Final / Asumsi Tugas Akhir) |
| Penulis / Peneliti | **Ghali Rahmat Ben Bela** |
| Institusi | Politeknik Negeri Sriwijaya (Polsri) |
| Target rilis | Prototipe fungsional (Fase 1: MVP tanpa lampiran) |

---

## 1. Pendahuluan

### 1.1 Latar belakang

Masyarakat yang mengalami musibah kecelakaan lalu lintas atau keluarganya sering berada dalam kondisi bingung, panik, dan berduka. Dalam kondisi tersebut, mereka membutuhkan informasi yang cepat, jelas, dan pasti mengenai:
1. Ke kantor Jasa Raharja mana mereka harus datang atau menghubungi.
2. Santunan apa yang relevan dengan situasi mereka dan berapa batas nominalnya.
3. Dokumen apa saja yang harus disiapkan sebelum datang.
4. Ke mana mereka bisa bertanya bila kasusnya belum jelas, tanpa harus langsung datang ke kantor fisik.

Situs resmi perusahaan saat ini telah memuat direktori kantor dan informasi santunan, namun informasi jam operasional harian kantor cabang belum tersedia secara lengkap, proses konsultasi interaktif berstatus tiket belum terwadahi secara terdesentralisasi per kantor cabang, dan panduan persyaratan santunan masih berbentuk teks panjang yang memerlukan pemilahan mandiri oleh korban.

### 1.2 Tujuan proyek

Membangun prototipe web responsif (portal informasi publik + panel administrasi staf) yang:
1. Menyediakan direktori kantor Jasa Raharja yang mudah dicari (nama, alamat, kota, provinsi, toleran terhadap salah ketik) dengan jam operasional, kontak, dan rute.
2. Memandu pengguna melalui wizard sederhana 3 langkah untuk mengetahui dokumen yang diperlukan, batas waktu pengajuan, dan batas nominal informatif sesuai dasar hukum yang berlaku.
3. Menyediakan layanan konsultasi berbasis tiket (kode tiket + PIN) yang dialokasikan ke kantor cabang terdekat, tanpa mengharuskan pengguna mendaftar akun.
4. Memberikan panel admin untuk petugas kantor cabang (menjawab dan mengelola tiket kantornya) dan admin pusat (mengelola kantor, regulasi hukum, FAQ, berita, pengguna, dan memantau SLA).

### 1.3 Sasaran pengguna

1. **Korban kecelakaan atau keluarganya (pengguna umum / pemohon):** mayoritas mengakses lewat smartphone saat berada di rumah sakit, kantor polisi, atau rumah duka. Membutuhkan antarmuka yang tenang, tidak ramai, teks terbaca jelas, dan bahasa sederhana tanpa jargon hukum berbelit.
2. **Petugas layanan kantor cabang:** mengakses panel web di komputer kantor untuk membalas konsultasi masuk dan membuat catatan internal.
3. **Admin kantor cabang:** mengelola data profil kantor, jam operasional, dan staf kantornya.
4. **Admin pusat (Kantor Pusat):** mengelola regulasi, besaran santunan, daftar kantor nasional, dan melihat statistik operasional agregat.

### 1.4 Ruang lingkup

**Masuk dalam ruang lingkup Fase 1 (MVP Prototipe):**
- Direktori kantor cabang, perwakilan, dan kantor pelayanan nasional dengan fitur pencarian toleran salah ketik (`pg_trgm`) dan filter wilayah.
- Wizard interaktif panduan santunan 3 langkah menghasilkan daftar ceklis dokumen, batas waktu pengajuan, nominal santunan informatif, dasar hukum, dan saran kantor terdekat berdasarkan pilihan provinsi/kota.
- Layanan konsultasi publik berbasis tiket acak dan PIN 6 digit (autentikasi tanpa akun pemohon), diarahkan ke kantor cabang tertentu atau opsi "Layanan Pusat" (`head_office`).
- Notifikasi pembaruan tiket via email pemohon dan notifikasi tiket baru ke petugas cabang.
- Penilaian kepuasan layanan (rating 1–5 dan komentar) setelah konsultasi dijawab petugas.
- Panel administrasi staf berbasis peran (`super_admin`, `branch_admin`, `officer`) dengan jejak audit aktivitas sensitif.
- Kebijakan privasi kepatuhan UU No. 27/2022 (UU PDP): minimisasi data (tanpa NIK/KK/rekening), enkripsi kolom sensitif, dan prosedur anonimisasi data tiket 12 bulan setelah ditutup.
- Penyalinan data kantor resmi untuk Kantor Pusat, 2 kantor wilayah contoh (Jawa Timur dan Jawa Tengah), serta **satu provinsi lengkap: Sumatera Selatan** (Kantor Wilayah/Cabang dan Kantor Pelayanan di Sumsel). Gerai Samsat tidak masuk cakupan.

**Tidak masuk dalam ruang lingkup Fase 1 (Ditunda ke Fase 2 / Di Luar Lingkup):**
- **Unggah lampiran berkas konsultasi (FR-C7 ditunda ke Fase 2):** tidak ada penyimpanan berkas PDF/gambar dari pemohon guna menyederhanakan keamanan infrastruktur dan beban penanganan privasi pada MVP.
- **Pengambilan keputusan klaim:** portal murni bersifat informatif dan konsultatif; tidak memproses verifikasi berkas hukum atau mencairkan dana santunan.
- **Integrasi langsung sistem internal PT Jasa Raharja (JR Care, JR Connect, Call Center 1500020):** portal hanya menyediakan tautan rujukan keluar pada halaman `/kanal-resmi`.
- **Gerai Samsat dan pembayaran PKB/SWDKLLJ:** fokus portal adalah kantor pelayanan santunan Jasa Raharja.

### 1.5 Posisi terhadap kanal resmi & aturan merek (Keputusan Final)

- Portal berstatus **prototipe penelitian akademik Tugas Akhir**, bukan situs resmi milik PT Jasa Raharja (Persero), bukan kanal klaim resmi, dan tidak berwenang memutuskan klaim santunan.
- **Identitas Visual Mandiri:** Portal wajib memiliki identitas visual sendiri. Dilarang meniru gaya visual, skema warna, tata letak, maupun grafis situs resmi perusahaan. Dilarang menggunakan foto, ilustrasi, atau teks resmi perusahaan.
- **Pengecualian Penggunaan Logo Resmi Terbatas:** Logo resmi PT Jasa Raharja diperbolehkan secara terbatas semata-mata atas **izin lisan, tanggal 18 November 2026, belum tertulis** dari dosen pembimbing (izin resmi perusahaan: belum ada), khusus sebagai elemen identifikasi objek penelitian ilmiah Tugas Akhir. Ketentuan wajib:
  1. Satu berkas logo disimpan di `assets-mentah/merek/` dengan pencatatan tautan sumber resmi di `sumber.md`.
  2. Logo tidak diubah bentuk, warna, atau proporsinya.
  3. Logo ditampilkan dalam ukuran kecil dengan label penjelas *"Objek penelitian"* di Header dan Footer, bukan sebagai logo identitas utama portal.
  4. Komponen memiliki *fallback* otomatis ke kotak teks *placeholder* bila berkas logo tidak tersedia.
  5. Tampilan logo dikendalikan secara terpusat melalui flag lingkungan `APP_SHOW_OFFICIAL_LOGO` (default `false`; bernilai `true` hanya pada server lokal atau saat sesi demo tertutup).
- **Banner Penafian Wajib:** Setiap halaman publik wajib menampilkan banner *"Prototipe penelitian — Bukan situs resmi PT Jasa Raharja"* dan tautan ke kanal resmi.
- **Pernyataan Hak Cipta di Footer:** Seluruh halaman memuat klausul resmi: *"Logo milik PT Jasa Raharja, dipakai untuk identifikasi objek penelitian atas izin dosen pembimbing. Belum ada izin tertulis dari perusahaan."*
- **Pencegahan Pengindeksan Publik:** Seluruh halaman dikunci dari perayapan mesin pencari dengan konfigurasi `APP_ALLOW_INDEXING=false` (`robots.txt` dan meta `noindex, nofollow`). Demo hanya diakses secara lokal atau server percobaan tertutup.

---

## 2. Dasar Informasi dan Data Awal

Angka dan ketentuan di bawah ini merupakan data seeder awal yang wajib ditandai `needs_verification = true` dan `verified_at = null` sampai diverifikasi mandiri oleh penulis ke teks perundang-undangan primer (JDIH Kemenkeu dan peraturan.bpk.go.id) sebelum pelaksanaan UAT.

### 2.1 Dasar hukum utama

| Aturan | Peran Regulasi | Sumber Primer Target Verifikasi |
|---|---|---|
| UU No. 33 Tahun 1964 | Dana pertanggungan wajib kecelakaan penumpang angkutan umum | JDIH Kemenkeu / BPK |
| UU No. 34 Tahun 1964 | Dana kecelakaan lalu lintas jalan pihak ketiga | JDIH Kemenkeu / BPK |
| PP No. 17 Tahun 1965 | Pelaksanaan dana pertanggungan wajib kecelakaan penumpang | JDIH Kemenkeu / BPK |
| PP No. 18 Tahun 1965 | Pelaksanaan dana kecelakaan lalu lintas jalan | JDIH Kemenkeu / BPK |
| PMK No. 15/PMK.010/2017 | Besar santunan dan iuran wajib penumpang angkutan umum | JDIH Kemenkeu |
| PMK No. 16/PMK.010/2017 | Besar santunan dan SWDKLLJ kendaraan bermotor | JDIH Kemenkeu |

### 2.2 Besaran santunan informatif (data awal)

| Kode | Jenis Santunan | Nilai Maksimal | Penerima Hak / Catatan | Dasar Hukum |
|---|---|---|---|---|
| `DEATH` | Meninggal dunia | Rp50.000.000 | Ahli waris yang sah | PMK 15 & 16 / 2017 Pasal 3 |
| `PERM_DISABILITY` | Cacat tetap | Persentase x Rp50.000.000 (maks 100%) | Korban kecelakaan | PP 18/1965 Pasal 10 |
| `MEDICAL` | Biaya perawatan luka-luka | Maks Rp20.000.000 (Darat/Laut); Maks Rp25.000.000 (Udara) | Rumah sakit / penjaminan JR Care | PMK 15 & 16 / 2017 Pasal 3 |
| `BURIAL` | Penguburan | Rp4.000.000 | Penyelenggara makam (bila tanpa ahli waris) | PMK 15 & 16 / 2017 Pasal 4 |
| `AMBULANCE` | Manfaat tambahan ambulans | Maks Rp500.000 | Penggantian biaya transportasi darurat | PMK 15 & 16 / 2017 |
| `FIRST_AID` | Manfaat tambahan P3K | Maks Rp1.000.000 | Penggantian pertolongan pertama di TKP | PMK 15 & 16 / 2017 |

Rezim santunan (`coverage_type`) terbagi dua: `public_transport` (penumpang sah angkutan umum) dan `road_traffic` (pihak ketiga di luar kendaraan penyebab).

### 2.3 Batas waktu klaim

| Kode | Ketentuan Waktu | Dasar Hukum |
|---|---|---|
| `FILING_DEADLINE` | Kedaluwarsa klaim: pengajuan maksimal **6 bulan** sejak kecelakaan | PP 18/1965 Pasal 18 ayat 1 |
| `PAYOUT_CLAIM_DEADLINE` | Penagihan santunan yang disetujui maksimal **3 bulan** | PP 18/1965 |
| `LAWSUIT_DEADLINE` | Pengajuan gugatan pengadilan maksimal **6 bulan** sejak penolakan | PP 18/1965 |

### 2.4 Dokumen persyaratan klaim

- **Meninggal dunia:** Formulir pengajuan, KTP ahli waris, Akta Kematian, Surat Keterangan Ahli Waris kelurahan, Kartu Keluarga, dan Laporan Polisi (LP).
- **Luka-luka rawat inap:** Laporan Polisi (LP), kuitansi asli biaya perawatan bermaterai berstempel RS, resume medis, KTP korban.
- **Cacat tetap:** Laporan Polisi (LP), surat keterangan cacat tetap dari dokter yang merawat, resume medis, KTP korban.

### 2.5 Data kantor dan sumber jam layanan (Keputusan Final)

| Item | Sumber & Kebijakan Data |
|---|---|
| Kantor Pusat | Jl. H. R. Rasuna Said Kav. C-2, Kuningan, Jakarta 12920; telp (021) 5203454 |
| Contoh Kanwil Sampel | 1) Kanwil Utama Jawa Timur, Jl. P. Diponegoro No. 96-98, Surabaya, (031) 5675102.<br>2) Kanwil Utama Jawa Tengah, Jl. Sultan Agung No.100, Semarang, (024) 3546140. |
| Cakupan Provinsi Penuh | **Provinsi Sumatera Selatan:** seluruh Kantor Wilayah/Cabang dan Kantor Pelayanan di wilayah Sumsel disalin secara manual dari halaman resmi direktori kantor Jasa Raharja. Gerai Samsat tidak masuk cakupan. |
| Atribut Wajib Kantor | Setiap baris kantor wajib memiliki `source_url` resmi dan `verified_at`. |
| Sumber Jam Layanan | Urutan prioritas pengumpulan data jam layanan operasional kantor: (1) Situs resmi PT Jasa Raharja (`hours_source = official`), (2) Konfirmasi telepon atau kunjungan langsung (`hours_source = phone`), dan (3) Google Maps sebagai cadangan berlabel (`hours_source = google_maps`, wajib mencantumkan tanggal `hours_verified_at`, dan tanpa menampilkan *badge* Buka/Tutup *real-time*). Pengumpulan disalin secara **manual** (dilarang *scraping* otomatis). Wajib mengisi atribut `hours_source`, `hours_verified_at`, dan `hours_note` (bila pola jam tidak seragam). |
| Aturan & Asumsi Jam Layanan | Dilarang keras mengarang jam "umum" (misal 08.00–16.00) tanpa sumber rujukan. Bagian jam disembunyikan bila data tidak ada. Risiko ketentuan penggunaan (*Terms of Service*) Google Maps terkait larangan penayangan massal dicatat sebagai asumsi simulasi akademik pada laporan TA. |

---

## 3. Aktor dan Peran Sistem

| Aktor | Akun? | Hak Akses Utama |
|---|---|---|
| Pengunjung | Tidak | Mencari kantor cabang, menjalankan panduan santunan, membaca dasar hukum, FAQ, berita |
| Penanya / Pemohon | Tidak (Kode + PIN) | Mengirim konsultasi, melacak status tiket, membalas percakapan, memberikan penilaian kepuasan |
| Petugas Layanan (`officer`) | Ya | Melihat tiket kantornya, mengambil tiket (*assign*), membalas percakapan resmi, menulis catatan internal, mengubah status tiket |
| Admin Kantor (`branch_admin`) | Ya | Seluruh hak petugas + mengelola profil dan jam layanan kantornya + mengelola akun petugas kantornya (label tampilan: "Admin kantor") |
| Admin Pusat (`super_admin`) | Ya | Mengelola seluruh kantor nasional, data regulasi hukum, dokumen, FAQ, berita, akun seluruh pengguna, memantau dasbor SLA dan jejak audit |

---

## 4. Kebutuhan Sistem

### 4.1 Kebutuhan fungsional (FR)

**A. Direktori Kantor**
- **FR-A1:** Pencarian kantor toleran salah ketik (`pg_trgm`) dan tanpa aksen (`unaccent`), dengan filter provinsi, kota, dan jenis kantor.
- **FR-A2:** Profil kantor lengkap: nama, jenis, alamat, telepon, email, jam layanan, wilayah kerja, tautan rute, dan tombol "Konsultasi ke kantor ini".
- **FR-A3:** Peta lokasi interaktif (Leaflet/OSM) dan tautan rute peta eksternal.
- **FR-A4:** Penanda visual tanggal verifikasi keabsahan data terakhir pada setiap kantor.
- **FR-A5:** Tampilan jam layanan beserta sumber dan tanggal verifikasi. Lencana status **"Buka sekarang / Tutup" HANYA tampil bila `hours_source` bertipe `official` atau `phone`**. Untuk data `google_maps`, jam ditampilkan tanpa lencana buka/tutup. Bila jam layanan tidak ada, bagian informasi jam disembunyikan secara rapi.

**B. Panduan Santunan (Wizard)**
- **FR-B1:** Wizard 3 langkah: kondisi korban → jenis moda perlindungan dan pilihan opsional provinsi/kota → ringkasan hasil.
- **FR-B2:** Tampilan hasil panduan: ceklis dokumen persyaratan, batas kedaluwarsa waktu, estimasi nominal santunan informatif, dasar hukum perundang-undangan, saran kantor cabang terdekat (berdasarkan provinsi/kota bila diisi), dan tombol pintas konsultasi.
- **FR-B3:** Fungsi cetak dan unduh ringkasan panduan dokumen dalam format PDF.
- **FR-B4:** Halaman publik daftar dasar hukum dan besaran santunan dinamis dari database.
- **FR-B5:** Penafian hukum jelas di bagian atas hasil panduan; larangan menampilkan kalimat keputusan mutlak (*"Anda pasti berhak"*).

**C. Layanan Konsultasi**
- **FR-C1:** Formulir konsultasi daring tanpa NIK: kantor cabang tujuan (atau opsi "Layanan Pusat" yang mengarahkan tiket ke `head_office`), topik, subjek, pesan, nama pemohon, kontak (email dan/atau telepon), dan kotak persetujuan UU PDP.
- **FR-C2:** Pembuatan kode tiket unik acak (`KS-YYYYMMDD-XXXX`) dan PIN keamanan 6-digit (disimpan sebagai hash satu arah).
- **FR-C3:** Pelacakan tiket dua kunci (Kode Tiket + PIN) untuk melihat riwayat pesan dan mengirimkan balasan tambahan.
- **FR-C4:** Notifikasi email transaksional kepada pemohon dan petugas kantor terkait.
- **FR-C5:** Manajemen tiket bagi petugas: filter status, ambil tiket (*assign*), balasan resmi, templat respons cepat (*canned response*), dan catatan internal.
- **FR-C6:** Eskalasi tiket: memindahkan tiket ke kantor induk/wilayah lain dengan pencatatan `from_office_id` dan `to_office_id`. Kantor asal secara otomatis kehilangan akses setelah eskalasi.
- **FR-C7:** *(Won't — Ditunda ke Fase 2)* Modul lampiran berkas tidak diaktifkan pada Fase 1.
- **FR-C8:** Penilaian kepuasan bintang 1–5 dan komentar pemohon setelah tiket dijawab.
- **FR-C9:** Penutupan otomatis tiket yang menunggu respons pemohon melebihi batas waktu 14 hari.
- **FR-C10:** Anonimisasi data pribadi tiket secara terjadwal setelah 12 bulan tiket ditutup.

**D. Konten & Informasi**
- **FR-D1:** Halaman FAQ per kategori dengan pencarian kata kunci.
- **FR-D2:** Publikasi berita dan imbauan keselamatan lalu lintas dari kantor cabang/pusat.
- **FR-D3:** Direktori kanal resmi Jasa Raharja, kebijakan privasi UU PDP, dan penafian akademik.

**E. Administrasi & Keamanan**
- **FR-E1:** Autentikasi staf, proteksi *brute-force*, dan dukungan 2FA TOTP Filament 5.
- **FR-E2:** Kontrol akses berbasis peran dan kantor (`Policy`), diuji secara otomatis.
- **FR-E3:** Jejak audit aktivitas perubahan data regulasi, data kantor, serta pembacaan/penjawab tiket.
- **FR-E4:** Dasbor analitik agregat pemenuhan SLA dan sebaran topik konsultasi.
- **FR-E5:** Ekspor laporan statistik agregat CSV (tanpa memuat data pribadi).
- **FR-E6:** Perintah konsol Artisan `admin:create` untuk inisialisasi akun super administrator pertama.

### 4.2 Kebutuhan non-fungsional (NFR)

- **NFR-1 (Performa):** Waktu muat halaman publik (LCP) < 2,5 detik pada koneksi 4G seluler; skor Lighthouse Performance >= 90.
- **NFR-2 (Aksesibilitas):** Mematuhi standar WCAG 2.2 Level AA; skor Lighthouse Accessibility >= 95.
- **NFR-3 (Keamanan):** Lolos evaluasi OWASP Top 10; proteksi CSRF, sanitasi input, mitigasi honeypot/rate-limit.
- **NFR-4 (Privasi):** Kepatuhan prinsip UU No. 27/2022 (UU PDP): minimisasi data, persetujuan bertanggal, enkripsi kolom sensitif, dan pembersihan berkala.
- **NFR-5 (Ketersediaan):** Target waktu aktif 99% pada lingkungan server percobaan.
- **NFR-6 (Kegunaan):** Skor SUS (*System Usability Scale*) >= 68 berdasarkan pengujian responden nyata.
- **NFR-7 (Responsif):** Tampilan optimal pada lebar layar smartphone 360px dan 390px hingga layar desktop 1280px.
- **NFR-8 (Pemeliharaan):** Pengujian otomatis Pest lulus 100% pada database PostgreSQL; linting Laravel Pint dan analisis Larastan lulus.
- **NFR-9 (Bahasa):** Menggunakan Bahasa Indonesia yang baku, sederhana, komunikatif, dan bernada empatik.
- **NFR-10 (Integritas Hukum):** Setiap aturan dan nominal santunan terikat dengan dasar hukum, tanggal berlaku, dan status verifikasi.

---

## 5. Diagram Kasus Penggunaan (Use Case)

```mermaid
flowchart LR
  P([Pengunjung])
  Q([Penanya / Pemohon])
  O([Petugas Layanan])
  B([Admin Kantor])
  S([Admin Pusat])

  subgraph Portal Layanan Kantor Cabang
    U1(Cari dan Lihat Profil Kantor)
    U2(Simulasi Panduan Santunan)
    U3(Baca Dasar Hukum, FAQ, Berita)
    U4(Kirim Konsultasi Daring)
    U5(Lacak Status & Balas Tiket)
    U6(Beri Penilaian Kepuasan)
    U7(Jawab Tiket & Catatan Internal)
    U8(Eskalasi Tiket Antar-Kantor)
    U9(Kelola Profil & Jam Kantor)
    U10(Kelola Akun Petugas Cabang)
    U11(Kelola Regulasi, Dokumen, FAQ, Berita)
    U12(Kelola Pengguna & Jejak Audit)
    U13(Lihat Dasbor & Ekspor Laporan)
  end

  P --> U1
  P --> U2
  P --> U3
  Q --> U4
  Q --> U5
  Q --> U6
  O --> U7
  O --> U8
  B --> U9
  B --> U10
  B --> U13
  S --> U11
  S --> U12
  S --> U13
  U4 -.->|rujukan kantor| U1
  U2 -.->|pintas konsultasi| U4
```

---

## 6. Alur Operasional Sistem

### 6.1 Alur wizard panduan santunan

```mermaid
flowchart TD
  A["Mulai"] --> B["Langkah 1: Pilih Kondisi Korban (Luka / Cacat / Meninggal)"]
  B --> C{"Langkah 2: Pilih Jenis Perlindungan & Provinsi Opsional"}
  C -->|Angkutan Umum| D["Rezim: public_transport"]
  C -->|Lalu Lintas Jalan| E["Rezim: road_traffic"]
  C -->|Belum Tahu| F["Rezim: unknown (tampilkan kedua skenario)"]
  D --> G["Ambil aturan santunan, dokumen wajib, batas nominal, dan saran kantor dari database"]
  E --> G
  F --> G
  G --> H["Tampilkan banner penafian di atas + ceklis dokumen + dasar hukum + status verifikasi"]
  H --> I{"Tindakan Pengguna?"}
  I -->|Cetak/Unduh| J["Unduh ringkasan dokumen PDF"]
  I -->|Konsultasi| K["Formulir konsultasi terisi otomatis skenario & kantor tujuan"]
  I -->|Cari Kantor| L["Buka direktori kantor cabang"]
```

### 6.2 Alur konsultasi daring pemohon

```mermaid
sequenceDiagram
  actor Q as Penanya / Pemohon
  participant W as Portal Web
  participant D as PostgreSQL
  participant M as Antrean Email
  actor O as Petugas Cabang

  Q->>W: Isi formulir konsultasi (tanpa NIK) + setujui UU PDP
  W->>W: Validasi server, honeypot, dan rate limit
  W->>D: Simpan konsultasi (data kontak & subjek terenkripsi), simpan hash PIN
  W-->>Q: Tampilkan Kode Tiket + PIN 6-digit (sekali tampil)
  W->>M: Kirim email konfirmasi ke pemohon & notifikasi ke kantor cabang
  O->>W: Buka kotak masuk kantor cabang di panel admin
  W->>D: Catat audit baca tiket, tugaskan ke petugas
  O->>W: Kirim tanggapan resmi (status tiket = answered)
  W->>M: Kirim email pemberitahuan balasan (tanpa mencantumkan isi pesan sensitif)
  Q->>W: Akses halaman pelacakan dengan Kode Tiket + PIN
  W-->>Q: Tampilkan riwayat percakapan resmi
  Q->>W: Kirim balasan tambahan atau beri rating kepuasan (1-5)
```

### 6.3 Siklus status tiket konsultasi

```mermaid
stateDiagram-v2
  [*] --> new: Pemohon mengirim konsultasi
  new --> in_progress: Petugas mengambil tiket
  new --> spam: Ditandai spam oleh petugas
  in_progress --> waiting_requester: Petugas meminta klarifikasi berkas (SLA PAUSED)
  in_progress --> answered: Petugas memberikan tanggapan resmi
  waiting_requester --> in_progress: Pemohon membalas pesan (SLA RESUMED)
  waiting_requester --> closed: Lewat batas 14 hari tanpa balasan (Auto-close)
  answered --> in_progress: Pemohon membalas kembali
  answered --> closed: Ditandai selesai oleh petugas / lewat 14 hari
  closed --> [*]
  spam --> [*]
```

### 6.4 Aturan SLA dan eskalasi kantor (Keputusan Final)

- **Target SLA Operasional (Pengaturan Default):**
  - Respons awal petugas: target **1 hari kerja**.
  - Penyelesaian konsultasi: target **3 hari kerja**.
  - Penutupan otomatis tiket tanpa aktivitas: **14 hari kalender**.
- **Mekanisme Penghentian Arloji SLA (*SLA Pause*):**  
  Arloji perhitungan batas SLA **dihentikan sementara (*paused*)** selama tiket berstatus `waiting_requester` (menunggu balasan dari pemohon). Waktu berjalan kembali setelah pemohon mengirimkan balasan. Hal ini mencegah penalti waktu terhadap petugas akibat keterlambatan di sisi pemohon.
- **Penanda Keterlambatan SLA:**  
  Tiket yang melewati batas waktu respons ditandai dengan stempel waktu `sla_breached_at` dan ditampilkan pada panel peringatan dasbor admin.
- **Eskalasi Antar-Kantor Cabang:**  
  Petugas atau admin kantor dapat mendisposisikan tiket ke kantor wilayah atau kantor pusat dengan catatan wajib. Riwayat perpindahan dicatat pada tabel `consultation_status_histories` melalui kolom `from_office_id` dan `to_office_id`. **Setelah eskalasi berhasil dilakukan, kantor asal kehilangan hak akses terhadap tiket tersebut.**
- **Delegasi Layanan Pusat:**  
  Tiket yang ditujukan ke "Layanan Pusat" (`head_office`) ditangani oleh staf yang ditugaskan di Kantor Pusat atau oleh akun `super_admin`.

---

## 7. Rancangan Antarmuka Pengguna

### 7.1 Peta situs (Sitemap)

| Rute URL | Halaman Antarmuka | Fungsi Utama |
|---|---|---|
| `/` | Beranda Publik | Pencarian kantor, 3 akses cepat (Kantor, Panduan, Konsultasi), banner penafian, siaran pers terbaru |
| `/kantor` | Direktori Kantor | Pencarian toleran salah ketik, filter provinsi/kota/jenis kantor, daftar hasil, peta |
| `/kantor/{slug}` | Detail Kantor Cabang | Profil kantor, jam layanan bersumber, tanggal verifikasi, kontak, rute, tombol konsultasi |
| `/panduan-santunan` | Wizard Panduan | Wizard 3 langkah, ceklis berkas, dasar hukum, estimasi nominal, unduh PDF |
| `/dasar-hukum` | Dasar Hukum & Besaran | Tabel dinamis UU 33/34, PMK 15/16, tanggal berlaku, status verifikasi JDIH |
| `/faq` | Tanya Jawab (FAQ) | Daftar tanya jawab per kategori layanan, pencarian |
| `/berita`, `/berita/{slug}` | Kabar & Edukasi | Daftar dan tampilan membaca artikel keselamatan berlalu lintas |
| `/konsultasi` | Formulir Konsultasi | Form pengajuan tanpa NIK, persetujuan UU PDP |
| `/konsultasi/lacak` | Pelacakan Tiket | Autentikasi Kode + PIN, ruang pesan dua arah, penilaian kepuasan |
| `/kanal-resmi` | Kanal Resmi | Daftar kontak resmi Jasa Raharja dan tautan keluar aman |
| `/privasi`, `/penafian` | Privasi & Penafian | Kebijakan pelindungan data pribadi (UU PDP) dan penafian akademik Tugas Akhir |
| `/admin` | Panel Admin Staf | Panel manajemen berbasis peran (Filament 5) |
| `/up` | Pemeriksaan Sistem | Titik pantau *health check* aplikasi |

### 7.2 Prinsip visual antarmuka (Keputusan Final)

- **Identitas Visual Mandiri:** Antarmuka menggunakan **palet netral sendiri, ditentukan di Tahap 2B (`docs/03b-tahap2-desain-stitch-figma.md`), tidak diambil dari warna logo resmi, dan masih dapat berubah**. Menghindari tampilan yang menyerupai situs induk korporasi.
- **Tipografi & Hirarki:** Menggunakan jenis font variabel modern (`Public Sans`) dengan rasio kontras tinggi, area sentuh (*touch target*) minimal 44px di perangkat seluler, dan tanpa penggunaan ikon emotikon (emoji) pada teks antarmuka.
- **Bahasa Empatik:** Seluruh komunikasi publik disusun dengan nada tenang, jelas, komunikatif, dan empatik, menjauhi jargon hukum yang membingungkan keluarga korban musibah.
- **Banner Penafian Mencolok:** Kotak informasi penafian prototipe akademik ditampilkan secara konsisten di bagian atas setiap halaman publik, bukan diletakkan tersembunyi sebagai catatan kaki kecil.

---

## 8. Arsitektur Teknis Sistem

```mermaid
flowchart LR
  subgraph Klien Pengguna
    HP[Browser Seluler & Desktop]
  end
  subgraph Lapisan Peladen Aplikasi
    N[Nginx Web Server + HTTPS]
    A[Laravel 13: Blade, Livewire 4, Alpine.js]
    F[Filament 5: Panel Admin /admin]
    Q[Laravel Queue Worker: Antrean Email]
    S[Laravel Scheduler: Pembersihan & Anonimisasi]
  end
  subgraph Penyimpanan Data
    PG[(PostgreSQL: pg_trgm, unaccent)]
    C[(Cache Driver: Data Publik)]
  end
  EM[Layanan SMTP Email]

  HP --> N --> A
  N --> F
  A --> PG
  F --> PG
  A --> C
  A --> Q
  Q --> EM
  S --> A
```

---

## 9. Rancangan Basis Data (PostgreSQL)

### 9.1 Diagram relasi entitas (ERD) — Fase 1 (Tanpa Lampiran)

```mermaid
erDiagram
  OFFICES ||--o{ OFFICES : "parent_id (induk)"
  OFFICES ||--o{ OFFICE_HOURS : "jadwal operasional"
  OFFICES ||--o{ USERS : "penempatan staf"
  OFFICES ||--o{ CONSULTATIONS : "kantor tujuan"
  OFFICES ||--o{ POSTS : "penulis berita"
  OFFICES ||--o{ CANNED_RESPONSES : "templat respons"
  USERS ||--o{ CONSULTATIONS : "staf penanggung jawab"
  USERS ||--o{ AUDIT_LOGS : "pelaksana aktivitas"
  CONSULTATIONS ||--o{ CONSULTATION_MESSAGES : "percakapan"
  CONSULTATIONS ||--o{ CONSULTATION_STATUS_HISTORIES : "jejak eskalasi"
  CONSULTATIONS ||--o| CONSULTATION_FEEDBACKS : "penilaian kepuasan"
  CLAIM_SCENARIOS ||--o{ CONSULTATIONS : "kategori skenario"
  CLAIM_SCENARIOS ||--o{ SCENARIO_DOCUMENTS : "persyaratan"
  DOCUMENTS ||--o{ SCENARIO_DOCUMENTS : "dokumen acuan"
  CLAIM_SCENARIOS ||--o{ SCENARIO_BENEFITS : "hak santunan"
  BENEFIT_RULES ||--o{ SCENARIO_BENEFITS : "nominal acuan"
  REGULATIONS ||--o{ BENEFIT_RULES : "payung hukum"
  REGULATIONS ||--o{ CLAIM_RULES : "payung hukum"
```

### 9.2 Spesifikasi tabel database

**Aturan Umum:** Kunci primer `bigint identity`; stempel waktu `timestamptz` (disimpan UTC, disajikan Asia/Jakarta); nilai moneter `bigint` rupiah (CHECK >= 0); *soft delete* diterapkan pada `offices`, `posts`, `faqs`.

**`offices`**
- `id` bigint PK, `parent_id` bigint FK nullable ke `offices.id` (ON DELETE RESTRICT).
- `type` varchar CHECK (`head_office`, `regional`, `branch`, `service_post`).
- `name` varchar, `slug` varchar UNIQUE parsial (`WHERE deleted_at IS NULL`).
- `address` text, `city` varchar (indeks), `province` varchar (indeks), `postal_code` varchar null.
- `phone` varchar null, `email` varchar null, `service_area` text null.
- `latitude`, `longitude` numeric(9,6) null, `maps_url` varchar null, `photo_path` varchar null.
- `head_position` varchar null (jabatan resmi pimpinan cabang, tanpa nama pribadi).
- `handles_claims` boolean default true, `is_active` boolean default true.
- `source_url` varchar null, `verified_at` timestamptz null.
- `hours_source` varchar null CHECK (`official`, `google_maps`, `phone`, `unknown`).
- `hours_verified_at` timestamptz null, `hours_note` text null.
- `search_vector` tsvector (diindeks GIN; diperbarui melalui trigger database / fungsi pembungkus immutable, **tanpa generated column langsung dengan unaccent**). Indeks trigram `gin_trgm_ops` dipasang pada kolom `name` dan `city`.

**`office_hours`**
- `office_id` bigint FK, `day_of_week` smallint (0=Minggu s.d. 6=Sabtu), `open_time` time null, `close_time` time null, `is_closed` boolean default false.
- UNIQUE (`office_id`, `day_of_week`). Baris kosong menandakan jadwal operasional belum terkonfirmasi.

**`users`**
- Kolom standar Laravel + `role` varchar CHECK (`super_admin`, `branch_admin`, `officer`), `office_id` bigint FK nullable (wajib diisi untuk selain super_admin), `is_active` boolean default true, `last_login_at` timestamptz null.
- Kolom autentikasi 2FA TOTP Filament 5 disesuaikan dengan paket Filament 5 terpasang saat Tahap 3/6.

**`regulations`**
- `id` bigint PK, `code` varchar UNIQUE (misal `PMK-16-2017`), `title` varchar, `type` varchar (`uu`, `pp`, `pmk`, `other`), `number` varchar, `year` int, `source_url` varchar, `effective_from` date, `effective_to` date null, `status` varchar (`active`, `superseded`, `unknown`), `verified_at` timestamptz null, `needs_verification` boolean default true.

**`benefit_rules`**
- `id` bigint PK, `code` varchar (indeks biasa non-unik), `name` varchar, `coverage_type` varchar (`road_traffic`, `public_transport`), `transport_mode` varchar null (`land`, `sea`, `air`), `kind` varchar (`fixed`, `max`, `percent_of_max`), `amount` bigint CHECK >= 0, `unit_note` text null, `regulation_id` bigint FK, `article_ref` varchar null, `effective_from` date, `effective_to` date null, `verified_at` timestamptz null, `needs_verification` boolean default true.
- **Kunci Unik Gabungan:** Indeks UNIQUE gabungan berbasis `COALESCE`: `(code, coverage_type, COALESCE(transport_mode, 'ALL'), effective_from)`.

**`claim_rules`**
- `id` bigint PK, `code` varchar (indeks biasa non-unik), `title` varchar, `value_number` int null, `value_unit` varchar (`day`, `month`) null, `description` text, `regulation_id` bigint FK, `article_ref` varchar null, `effective_from` date null, `effective_to` date null, `verified_at` timestamptz null, `needs_verification` boolean default true.
- **Kunci Unik Gabungan:** Indeks UNIQUE gabungan: `(code, regulation_id, COALESCE(effective_from, '1970-01-01'))`.

**`claim_scenarios`**, **`documents`**, **`scenario_documents`**, **`scenario_benefits`**
- Mendefinisikan relasi kondisi kecelakaan (A: Luka Dirawat, B: Cacat Tetap, C: Meninggal Dunia, D: Penguburan) dengan dokumen persyaratan dan plafon santunan terkait.

**`consultations`**
- `id` bigint PK.
- `ticket_code` varchar UNIQUE (format `KS-YYYYMMDD-XXXX` acak non-sekuensial).
- `pin_hash` varchar (hash satu arah PIN 6 digit).
- `office_id` bigint FK (kantor cabang penanggung jawab saat ini).
- `original_office_id` bigint FK null (kantor cabang tujuan awal sebelum eskalasi).
- `claim_scenario_id` bigint FK null.
- `topic` varchar CHECK (`documents`, `deadline`, `procedure`, `office_info`, `status_followup`, `other`).
- `requester_name` text (**terenkripsi / cast encrypted**).
- `requester_email` text null (**terenkripsi / cast encrypted**).
- `requester_phone` text null (**terenkripsi / cast encrypted**).
- `email_hash` varchar null (hash untuk pembatasan laju pengiriman).
- `subject` text (**terenkripsi / cast encrypted**).
- `accident_date` date null.
- `status` varchar CHECK (`new`, `in_progress`, `waiting_requester`, `answered`, `closed`, `spam`).
- `assigned_to` bigint FK null ke `users.id`.
- `first_response_at`, `answered_at`, `closed_at`, `sla_breached_at` timestamptz null.
- `consent_version` varchar, `consented_at` timestamptz, `ip_hash` varchar null, `anonymized_at` timestamptz null.
- Aturan integritas kontak: String kosong dinormalisasi menjadi `null` sebelum enkripsi. Wajib terisi minimal salah satu: `requester_email IS NOT NULL OR requester_phone IS NOT NULL`.

**`consultation_messages`**
- `id` bigint PK, `consultation_id` bigint FK, `sender_type` varchar (`requester`, `officer`, `system`), `user_id` bigint FK null, `body` text (**terenkripsi / cast encrypted**), `is_internal` boolean default false, `created_at` timestamptz. Catatan internal tidak pernah disajikan kepada pemohon.

**`consultation_status_histories`**
- `id` bigint PK, `consultation_id` bigint FK, `from_status` varchar null, `to_status` varchar, `from_office_id` bigint FK null (kantor cabang sebelum eskalasi), `to_office_id` bigint FK null (kantor cabang setelah eskalasi), `user_id` bigint FK null, `note` text null, `created_at` timestamptz.

**`consultation_feedbacks`**
- `consultation_id` bigint FK UNIQUE, `rating` smallint CHECK (rating BETWEEN 1 AND 5), `comment` text null (**terenkripsi / cast encrypted**), `created_at` timestamptz.

**`faqs`**, **`posts`**, **`canned_responses`**, **`settings`**, **`audit_logs`**
- Tabel pendukung konten, templat respons, konfigurasi dinamis JSONB, dan pencatatan jejak audit aktivitas sensitif.

### 9.3 Aturan kompatibilitas lingkungan database

- Menggunakan PostgreSQL standar **tanpa fitur khusus PG16 sampai PG18 dan tanpa NULLS NOT DISTINCT**.
- Ekstensi `pg_trgm` dan `unaccent` diaktifkan melalui migrasi Laravel (`CREATE EXTENSION IF NOT EXISTS`).
- Seluruh relasi *foreign key* wajib memiliki aturan penghapusan eksplisit. Data konsultasi tidak boleh terhapus otomatis saat kantor dinonaktifkan.
- Seeder wajib bersifat idempoten (`firstOrCreate` atau `updateOrCreate`) dengan menggunakan kunci gabungan unik, serta tidak menimpa data yang telah diperbarui oleh administrator.

---

## 10. Keamanan Sistem dan Kepatuhan Privasi

### 10.1 Manajemen keamanan aplikasi

- **Kontrol Akses Multi-Level:** Hak akses tiket dibatasi secara ketat menggunakan Laravel `Policy` berdasarkan `office_id`. Petugas kantor cabang Palembang dilarang keras dapat membaca tiket milik kantor cabang lain.
- **Proteksi Tiket & PIN:** Kode tiket dihasilkan secara acak kriptografis. PIN 6 digit diverifikasi melalui hashing satu arah. Pembatasan laju (*rate limiting*) diberlakukan dengan penguncian sementara 15 menit setelah 5 kali percobaan gagal.
- **Pencegahan Eksploitasi:** Seluruh kueri menggunakan *parameterized binding* Eloquent, proteksi CSRF diaktifkan, input Blade di-*escape*, dan `$fillable` didefinisikan secara eksplisit.
- **Keamanan Akun Staf:** Pembatasan percobaan login, kata sandi kuat, autentikasi ganda (2FA TOTP), serta penonaktifan mode debug (`APP_DEBUG=false`) di lingkungan produksi.
- **Infrastruktur Uji Prototipe & Asumsi Hosting:** Seluruh data transaksi uji adalah data simulasi fiktif dan sistem tidak dibuka untuk publik luas. Lokasi server *hosting* (termasuk kemungkinan penggunaan layanan *cloud/hosting* luar negeri) merupakan asumsi prototipe penelitian dan bukan keputusan hukum definitif. Apabila di masa depan sistem diterapkan dengan data publik nyata, kepatuhan penempatan pusat data di Indonesia (sesuai regulasi PSE dan UU PDP) wajib ditelaah ulang dan dimasukkan ke dalam daftar pertanyaan telaah bagi bagian hukum perusahaan.

### 10.2 Kepatuhan privasi (Prinsip UU No. 27 Tahun 2022 / UU PDP)

1. **Minimisasi Data Kependudukan:** Formulir konsultasi secara tegas dilarang meminta Nomor Induk Kependudukan (NIK), nomor Kartu Keluarga (KK), nomor rekening bank, maupun dokumen identitas kependudukan.
2. **Persetujuan Bertanggal & Berversi:** Kotak persetujuan pemrosesan data kontak wajib dicentang manual oleh pemohon dengan versi klausul (`consent_version`) yang tercatat di database.
3. **Enkripsi Data Sensitif:** Kolom identitas dan isi narasi (`requester_name`, `requester_email`, `requester_phone`, `subject`, `body`, dan `comment`) dienkripsi di tingkat aplikasi (*application-level encryption* via Laravel `encrypted` cast).
4. **Siklus Retensi & Anonimisasi:** Tepat 12 bulan setelah tiket konsultasi berstatus ditutup (`closed`), *job* penjadwal sistem secara otomatis menghapus data pribadi pemohon dan mengubahnya menjadi data anonim permanen. Data agregat (kantor cabang, kategori topik, skenario santunan, durasi respon, dan nilai rating) tetap dipertahankan untuk kebutuhan analitik kinerja operasional.
5. **Hak Hapus Pemohon:** Pemohon berhak mengajukan permohonan penghapusan riwayat tiket sebelum batas 12 bulan melalui tautan layanan pada halaman kebijakan privasi.

---

## 11. Strategi Pengujian Kualitas

| Jenis Pengujian | Ruang Lingkup & Fokus | Alat Pengujian | Kriteria Lulus |
|---|---|---|---|
| Unit & Feature Testing | Logic Action, Service (Sla, GuideResolver, TicketCodeGenerator), Model, Policy, Seeder | Pest Framework + PostgreSQL | 100% tes lulus di lingkungan CI |
| Component Testing | Komponen Livewire 4: Wizard panduan, formulir konsultasi, pelacakan tiket, kotak masuk | Pest + Livewire Testing | 100% assertions valid |
| Otorisasi Matriks | Pengujian silang hak akses: Peran x Kantor Cabang x Aksi Tiket | Pest Test Matrix | Tidak ada celah lintas kantor cabang |
| Aksesibilitas Web | Pengujian kepatuhan standar WCAG 2.2 AA (kontras, navigasi keyboard, screen reader) | Lighthouse & axe-core | Skor aksesibilitas >= 95 |
| Performa Halaman | Kecepatan render, Core Web Vitals seluler, deteksi N+1 query | Lighthouse & Laravel Telescope | Skor performa >= 90, query efisien |
| Uji Keterpakaian (SUS) | Skenario tugas (5-8 responden) & kuesioner System Usability Scale (20-30 responden) | Responden pengguna nyata | Skor rata-rata SUS >= 68 |

*Catatan Integritas Ilmiah:* Angka evaluasi UAT dan SUS wajib bersumber murni dari responden nyata yang diuji oleh penulis. Dilarang mengarang atau memalsukan data hasil pengujian pengguna.

---

## 12. Tahapan Pengembangan Proyek (12 Minggu)

| Tahap | Panduan Prompt | Alokasi Waktu | Keluaran Utama |
|---|---|---|---|
| Tahap 0: Setup | `01-tahap0-setup.md` | Minggu 1 | Repositori Git, aturan proyek, scaffold Laravel 13 + PostgreSQL berjalan |
| Tahap 1: Perancangan | `02-tahap1-perancangan.md` | Minggu 1 | Keputusan final, dokumen SRS, diagram UML, dan backlog kebutuhan |
| Tahap 2: Desain UI/UX | `03-tahap2-desain.md` | Minggu 2 | Design brief, wireframe, design system mandiri, prototipe antarmuka |
| Tahap 3: Basis Data | `04-tahap3-database.md` | Minggu 3 | Migrasi database PostgreSQL, model Eloquent, policy, seeder aturan hukum |
| Tahap 4: Portal Publik | `05-tahap4-portal-publik.md` | Minggu 4–5 | Direktori kantor cabang, wizard panduan santunan, FAQ, berita |
| Tahap 5: Konsultasi | `06-tahap5-konsultasi.md` | Minggu 6–7 | Formulir konsultasi, pelacakan tiket, perhitungan SLA (pause), anonimisasi *(tanpa lampiran)* |
| Tahap 6: Admin Staf | `07-tahap6-admin.md` | Minggu 8–9 | Panel Filament 5: kotak masuk tiket, detail respon, profil kantor, dasbor agregat |
| Tahap 7: Penjaminan Mutu | `08-tahap7-qa-keamanan.md` | Minggu 10–11 | Pengujian otomatis, verifikasi hukum primer mandiri, audit aksesibilitas, UAT & SUS |
| Tahap 8: Penerapan | `09-tahap8-deploy-dokumentasi.md` | Minggu 12 | Penerapan demo server tertutup, penguncian platform PHP 8.3, naskah laporan Tugas Akhir |

---

## 13. Manajemen Risiko Proyek

| Identifikasi Risiko | Tingkat Dampak | Strategi Mitigasi Penulis |
|---|---|---|
| Perbedaan jam operasional kantor di lapangan | Sedang | Jam disalin manual dari Google Maps/telepon, dicantumkan sumber dan tanggal verifikasi, lencana buka/tutup dinonaktifkan untuk data maps, dan disajikan penafian untuk konfirmasi langsung. |
| Perubahan ketentuan nominal santunan pemerintah | Tinggi | Seluruh nominal dan aturan disimpan dinamis pada tabel database bertanggal, verifikasi mandiri ke JDIH Kemenkeu sebelum UAT, dan penafian di setiap halaman. |
| Kesalahpahaman pemohon mengira portal sebagai penentu klaim | Tinggi | Penegasan status prototipe di banner atas setiap halaman, bahasa empatik informatif, dan penafian hukum yang tidak dapat dilewati. |
| Kebocoran narasi pribadi konsultasi | Tinggi | Enkripsi kolom nama, kontak, subjek, pesan, dan komentar pemohon di database, isolasi akses per kantor cabang, dan penghapusan data otomatis 12 bulan. |
| Sanksi pelanggaran hak cipta merek perusahaan | Tinggi | Menerapkan identitas visual mandiri, logo resmi dibatasi untuk objek penelitian berlabel khusus atas izin dosen pembimbing, flag `APP_SHOW_OFFICIAL_LOGO=false` pada server publik, dan ketiadaan aset resmi lainnya. |

---

## 14. Hal yang Dikonfirmasi & Asumsi Penelitian

Seluruh butir di bawah ini telah ditetapkan oleh penulis sebagai asumsi penelitian Tugas Akhir dan dicatat secara transparan pada dokumen `docs/todo-konfirmasi.md` serta `docs/keputusan-final.md`:

1. **Status Proyek:** Prototipe penelitian akademik Tugas Akhir mahasiswa Jurusan Manajemen Informatika Polsri; bukan kanal resmi perusahaan.
2. **Izin Logo & Konten:** Izin penggunaan logo resmi terbatas secara akademik diberikan oleh dosen pembimbing dengan status **izin lisan, tanggal 18 November 2026, belum tertulis**; izin perusahaan belum ada sehingga logo dikendalikan via flag lingkungan dan tidak diunggah ke domain publik terbuka.
3. **Cakupan Wilayah Data:** Satu provinsi penuh yaitu Sumatera Selatan (seluruh Kantor Wilayah/Cabang dan Kantor Pelayanan di Sumsel) ditambah Kantor Pusat dan 2 kantor wilayah contoh (Jawa Timur dan Jawa Tengah). Gerai Samsat ditiadakan dari cakupan.
4. **Data Jam Layanan:** Urutan prioritas (1) situs resmi, (2) telepon/kunjungan, (3) Google Maps sebagai cadangan berlabel (`hours_source = google_maps`, tanggal, tanpa badge Buka/Tutup). Risiko ketentuan penggunaan (*Terms of Service*) Google Maps dicatat sebagai batasan simulasi akademik.
5. **Formulasi SLA:** Respons awal 1 hari kerja, penyelesaian 3 hari kerja, tutup otomatis 14 hari, jeda SLA saat `waiting_requester`, serta anonimisasi 12 bulan merupakan model usulan akademik penulis.
6. **Penundaan Fitur Lampiran:** Modul unggah berkas ditunda ke Fase 2 demi menjaga kesederhanaan dan keamanan sistem MVP.
7. **Verifikasi Hukum:** Data hukum pada tabel awal berstatus `needs_verification = true` dan diverifikasi mandiri oleh penulis ke portal JDIH Kemenkeu sebelum pengujian UAT.
8. **Infrastruktur Uji & Asumsi Hosting:** Server hosting dan akun pengguna menggunakan data simulasi fiktif; hosting luar negeri diperlakukan sebagai asumsi prototipe (bukan keputusan hukum) dan dimasukkan ke dalam daftar pertanyaan telaah bagi bagian hukum jika kelak memakai data nyata.
9. **Kanal Luar:** Penyediaan halaman `/kanal-resmi` dengan tautan keluar; tanpa integrasi API internal.
10. **Metodologi Responden UAT:** Pengujian dilakukan terhadap 5–8 responden skenario tugas dan 20–30 responden survei kuesioner SUS menggunakan data simulasi fiktif.

---

## 15. Daftar Sumber Rujukan

- [Situs Resmi PT Jasa Raharja (Persero)](https://www.jasaraharja.co.id/id): Menu, kanal resmi, profil jaringan kantor, ringkasan produk perlindungan dasar kecelakaan.
- [JDIH Kementerian Keuangan RI](https://jdih.kemenkeu.go.id/): Teks peraturan PMK No. 15/PMK.010/2017 dan PMK No. 16/PMK.010/2017.
- [Database Peraturan BPK RI](https://peraturan.bpk.go.id/): Teks resmi UU No. 33 Tahun 1964, UU No. 34 Tahun 1964, PP No. 17 Tahun 1965, dan PP No. 18 Tahun 1965.
- [Undang-Undang No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)](https://peraturan.bpk.go.id/Details/229798/uu-no-27-tahun-2022): Asas pemrosesan data, hak subjek data, dan kewajiban pengendali data pribadi.
- [Dokumentasi Resmi Laravel 13.x](https://laravel.com/docs/13.x): Standar arsitektur, kebijakan versi PHP 8.3, dan pengujian Pest.
- [Dokumentasi Resmi Filament 5 Admin Panel](https://filamentphp.com/docs): Manajemen sumber daya, otorisasi peran, dan integrasi komponen Livewire 4.

---

## 16. Riwayat Versi Dokumen

| Versi | Tanggal | Ringkasan Perubahan Arsitektur & Kebijakan |
|---|---|---|
| 1.0 | 18 November 2026 | Dokumen perancangan awal sistem prototipe portal kantor cabang dan konsultasi. |
| 1.1 | 19 November 2026 | **Penerapan Keputusan Final Proyek (Prompt F1):**<br>1. Penegasan status prototipe penelitian Tugas Akhir dan aturan merek mandiri (identitas visual sendiri, larangan meniru situs resmi, pembatasan logo resmi berlabel objek penelitian atas izin dosen pembimbing tanggal `[TANGGAL SEBENARNYA IZIN DOSEN, format 2026-11-xx]`, kendali `APP_SHOW_OFFICIAL_LOGO=false`, banner prototipe wajib, dan `APP_ALLOW_INDEXING=false`).<br>2. Penetapan cakupan data kantor: Kantor Pusat, 2 kantor wilayah contoh (Jawa Timur & Jawa Tengah), dan satu provinsi lengkap: Sumatera Selatan (hanya Kantor Wilayah/Cabang dan Kantor Pelayanan; Gerai Samsat ditiadakan).<br>3. Jam layanan disalin manual dari Google Maps/telepon dengan atribut `hours_source`, `hours_verified_at`, dan `hours_note`; lencana buka/tutup hanya untuk data `official`/`phone`.<br>4. Penundaan fitur lampiran berkas ke Fase 2 (penghapusan tabel `consultation_attachments`, penyederhanaan FR-C7, FR-C9, FR-C10, dan peringan jadwal Tahap 5).<br>5. Penghentian sementara (*pause*) arloji SLA saat tiket berstatus `waiting_requester`, penambahan kolom `sla_breached_at`, dan pencatatan eskalasi `from_office_id`/`to_office_id` dengan pelepasan akses kantor asal.<br>6. Penyesuaian skema database: kunci unik gabungan `COALESCE` pada `benefit_rules` dan `claim_rules`, enkripsi `subject` dan `comment`, pencarian kantor `search_vector` tanpa generated column langsung `unaccent()`, serta kepatuhan kompatibilitas PHP 8.3 dan PostgreSQL standar tanpa fitur khusus PG16–PG18 dan tanpa `NULLS NOT DISTINCT`. |
