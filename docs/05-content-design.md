# Content Design dan Microcopy (`05-content-design`)

| | |
| :--- | :--- |
| **Acuan Utama** | `docs/04-design-brief.md`, `docs/00-rancangan-sistem.md` (Versi 1.2), & `.agents/rules/project-rules.md` (Poin 3, 4, 6, 11) |
| **Bahasa** | Bahasa Indonesia yang sederhana, empatik, tenang, dan bebas jargon hukum |

---

## 1. Pedoman Nada Bahasa (6 Prinsip dengan Contoh Benar & Salah)

| No | Prinsip Nada Bahasa | ❌ Contoh Salah (Jangan Dipakai) | ✅ Contoh Benar (Wajib Dipakai) |
| :--- | :--- | :--- | :--- |
| **1** | **Informatif, Bukan Memutuskan Klaim** *(Tidak pernah menjanjikan persetujuan atau pencairan)* | *"Anda berhak menerima santunan Rp50.000.000 dan klaim Anda pasti cair."* | *"Berdasarkan PMK No. 16/PMK.010/2017, batas nominal informatif untuk kondisi meninggal dunia adalah Rp50.000.000."* |
| **2** | **Sederhana & Bebas Jargon Hukum** *(Gunakan kata sehari-hari yang dipahami masyarakat awam)* | *"Tertanggung wajib memenuhi persyaratan administratif sebelum daluwarsa tuntutan."* | *"Berikut dokumen yang biasanya perlu disiapkan sebelum batas waktu pengajuan."* |
| **3** | **Tenang & Tidak Menakut-nakuti** *(Hindari kata bernada ancaman atau vonis)* | *"Jika lewat 6 bulan maka hak Anda gugur dan ditolak selamanya!"* | *"Pengajuan umumnya memiliki batas waktu 6 bulan sejak tanggal kejadian. Sebaiknya segera hubungi kantor pelayanan terdekat."* |
| **4** | **Jujur terhadap Status Data** *(Tidak menampilkan teks aneh saat data kosong atau belum diverifikasi)* | `"Jam layanan: null - null"` atau `"Terverifikasi: -"` | *"Jam layanan belum tersedia di portal ini. Silakan hubungi kantor melalui telepon."* |
| **5** | **Pesan Galat yang Membantu Memperbaiki** *(Jelaskan apa yang kurang dan cara memperbaikinya)* | `"Input tidak valid. Error 422."` | *"Mohon isi alamat email atau nomor telepon (minimal salah satu) agar petugas dapat menghubungi Anda."* |
| **6** | **Melindungi Privasi Sejak Awal** *(Ingatkan pengguna agar tidak mengirim data sensitif yang tidak diperlukan)* | `"Masukkan seluruh data diri dan nomor identitas Anda di sini."` | *"Demi keamanan data pribadi Anda, mohon jangan menuliskan NIK, nomor KK, atau nomor rekening di dalam pesan."* |

---

## 2. Microcopy per Halaman di Sitemap

### 2.1 Header & Banner Prototipe
- **Banner Prototipe:** `Prototipe penelitian — Portal informasi umum & konsultasi akademik, bukan kanal klaim resmi PT Jasa Raharja.`
- **Menu Navigasi:** `Beranda` | `Cari Kantor` | `Panduan Santunan` | `Konsultasi` | `Dasar Hukum` | `FAQ` | `Berita`
- **Tautan Lompat Aksesibilitas:** `Lompat ke konten utama`

### 2.2 Beranda (`/`)
- **Judul Utama (`H1`):** `Cari kantor cabang dan pahami langkah awal pengajuan santunan`
- **Subjudul:** `Informasi umum mengenai lokasi kantor pelayanan, daftar dokumen yang biasanya diperlukan, dan layanan tanya-jawab awal untuk membantu Anda.`
- **Label Pencarian Cepat:** `Cari kantor menurut kota atau nama kantor`
- **Placeholder Input Pencarian:** `Contoh: Palembang, Surabaya, atau Semarang...`
- **Tombol Pencarian:** `Cari Kantor`
- **Tiga Kartu Jalur Utama:**
  1. **Cari Kantor Cabang:** `Temukan alamat, nomor telepon, dan rute menuju kantor pelayanan terdekat.` → Tombol: `Buka Direktori Kantor`
  2. **Panduan Dokumen Santunan:** `Lihat daftar dokumen yang umumnya diminta sesuai kondisi korban dalam 3 langkah.` → Tombol: `Mulai Panduan`
  3. **Kirim Konsultasi:** `Tanyakan informasi syarat atau prosedur ke petugas kantor cabang dan lacak balasannya.` → Tombol: `Buat Pertanyaan`

### 2.3 Direktori Kantor (`/kantor`) & Detail Kantor (`/kantor/{slug}`)
- **Judul Halaman (`/kantor`):** `Direktori Kantor Pelayanan`
- **Subjudul:** `Temukan kantor wilayah, kantor cabang, atau kantor pelayanan berdasarkan provinsi dan kota.`
- **Label Filter:** `Provinsi` (`Semua Provinsi`), `Kota/Kabupaten` (`Semua Kota`), `Jenis Kantor` (`Semua Jenis`, `Kantor Pusat`, `Kantor Wilayah`, `Kantor Cabang`, `Kantor Pelayanan`).
- **Teks Kondisi Tidak Ada Hasil:** `Belum ditemukan kantor yang sesuai dengan kata kunci atau filter Anda. Coba kurangi filter atau gunakan nama kota lain.` → Tombol: `Atur Ulang Filter`
- **Detail Kantor — Lencana Verifikasi:**
  - Bila `verified_at` terisi: `Terakhir diverifikasi: {tanggal}`
  - Bila `verified_at` kosong: `Data profil sedang dalam verifikasi berkala`
- **Detail Kantor — Kondisi Jam Layanan Kosong:** `Jam layanan belum tersedia di portal ini. Silakan hubungi kantor melalui nomor telepon yang tertera.`
- **Detail Kantor — Tombol Aksi:** `Buka Rute di Peta` | `Hubungi via Telepon` | `Kirim Email` | `Konsultasi ke Kantor Ini`

### 2.4 Wizard Panduan Santunan (`/panduan-santunan`)
- **Judul Halaman (`H1`):** `Panduan Informasi Dokumen Santunan`
- **Langkah 1 — Judul:** `Langkah 1 dari 3: Bagaimana kondisi korban akibat kecelakaan?`
  - Pilihan A: `Luka-luka dan menjalani perawatan di rumah sakit/fasilitas kesehatan`
  - Pilihan B: `Mengalami luka hingga mengakibatkan cacat tetap`
  - Pilihan C: `Sempat dirawat lalu meninggal dunia`
  - Pilihan D: `Meninggal dunia di lokasi kejadian`
- **Langkah 2 — Judul:** `Langkah 2 dari 3: Jenis kendaraan atau perlindungan apa yang terlibat?`
  - Pilihan 1 (`public_transport`): `Penumpang angkutan umum resmi (bus, kereta api, kapal laut/feri, pesawat)`
  - Pilihan 2 (`road_traffic`): `Kecelakaan lalu lintas jalan (pihak ketiga / di luar kendaraan penyebab)`
  - Pilihan 3 (`unknown`): `Saya belum yakin / tidak tahu` *(Teks bantuan: "Kami akan menampilkan informasi untuk kedua jenis perlindungan sekaligus.")*
  - Pilihan Opsional Lokasi: `Pilih provinsi atau kota (opsional, untuk menampilkan kantor terdekat)`
- **Langkah 3 — Judul Hasil:** `Langkah 3 dari 3: Ringkasan Informasi Dokumen dan Ketentuan Umum`
- **Tombol Aksi Hasil:** `Cetak / Simpan Daftar Dokumen` | `Tanyakan via Konsultasi` | `Cari Kantor Terdekat`

### 2.5 Formulir Konsultasi (`/konsultasi`) & Halaman Konfirmasi
- **Judul Halaman (`H1`):** `Kirim Pertanyaan Konsultasi`
- **Subjudul:** `Gunakan formulir ini untuk menanyakan informasi kelengkapan dokumen, batas waktu, atau prosedur layanan ke kantor cabang.`
- **Label & Teks Bantuan Bidang Formulir:**
  - **Kantor Tujuan:** `Pilih kantor cabang tujuan` *(Teks bantuan: "Pilih 'Layanan Pusat' bila Anda belum mengetahui kantor cabang yang melayani wilayah Anda.")*
  - **Topik Pertanyaan:** `Apa yang ingin Anda tanyakan?` (`Kelengkapan Dokumen`, `Batas Waktu Pengajuan`, `Prosedur Layanan`, `Informasi Kantor`, `Tindak Lanjut Informasi`, `Lainnya`)
  - **Kondisi Korban (Opsional):** `Kondisi korban (opsional)`
  - **Subjek Pertanyaan:** `Ringkasan singkat pertanyaan Anda` *(Contoh: "Pertanyaan dokumen surat keterangan ahli waris")*
  - **Isi Pertanyaan:** `Tuliskan pertanyaan Anda secara jelas`
  - **Tanggal Kejadian (Opsional):** `Tanggal kejadian kecelakaan (opsional)`
  - **Nama Lengkap:** `Nama Anda`
  - **Alamat Email & Nomor Telepon:** `Alamat Email` dan `Nomor Telepon / WhatsApp` *(Teks bantuan: "Wajib mengisi minimal salah satu (email atau nomor telepon).")*
- **Pesan Galat Validasi:**
  - Tanpa kontak: `Mohon isi alamat email atau nomor telepon (minimal salah satu) agar kami dapat menghubungi Anda.`
  - Tanpa persetujuan: `Anda perlu mencentang persetujuan pemrosesan data pribadi sebelum mengirim pertanyaan.`
- **Halaman Konfirmasi Setelah Kirim:**
  - **Judul (`H1`):** `Pertanyaan Konsultasi Anda Telah Tercatat`
  - **Kotak Peringatan Penyimpanan PIN:** `PENTING: Simpan Kode Tiket dan PIN 6 digit di bawah ini sekarang (catat atau tangkap layar). Demi keamanan privasi Anda, PIN hanya ditampilkan satu kali ini saja dan tidak akan dikirim melalui email maupun ditampilkan lagi setelah halaman ini ditutup.`
  - **Tombol:** `Salin Kode Tiket` | `Salin PIN` | `Buka Halaman Pelacakan Tiket`

### 2.6 Halaman Pelacakan Tiket (`/konsultasi/lacak`)
- **Struktur Layar Terpisah (Desktop & Mobile):**
  - **Layar Normal (`10`):** Formulir pelacakan standar untuk memasukkan Kode Tiket dan 6 Digit PIN Rahasia.
  - **Layar Galat Validasi (`10b`):** Tampil ketika kombinasi Kode Tiket atau PIN tidak cocok di database, tanpa membocorkan bagian mana yang salah (*anti-enumerasi*).
  - **Layar Terkunci Sistem (`10c`):** Tampil ketika sistem mendeteksi 5 kali percobaan gagal berturut-turut untuk melindungi kerahasiaan percakapan.
- **Judul Halaman (`H1`):** `Lacak Status dan Balasan Konsultasi`
- **Label Input:** `Kode Tiket Konsultasi *` dan `PIN Rahasia (6 Digit Angka) *`
- **Pesan Galat Kode atau PIN Belum Sesuai (Layar `10b` — Humanis & Anti-Enumerasi):**
  > **Judul:** `Kode Tiket atau PIN Belum Sesuai`  
  > **Isi Pesan:** `Kombinasi kode tiket atau PIN yang Anda masukkan belum cocok dengan catatan kami. Coba periksa kembali catatan yang Anda simpan saat mengirim tiket. Jika PIN hilang, Anda dapat membuat tiket baru atau menghubungi kantor cabang.`  
  > **Tombol Aksi:** `Coba Lacak Lagi` & `Kembali ke Beranda`
- **Pesan Saat Terkunci Sistem (Layar `10c` — Setelah 5 Kali Gagal):**
  > **Judul:** `Pelacakan Dijeda Sementara Demi Keamanan`  
  > **Isi Pesan:** `Sistem mendeteksi 5 kali percobaan kode tiket atau PIN yang tidak cocok. Untuk melindungi kerahasiaan percakapan dan data pribadi pemohon, akses pelacakan ditangguhkan selama 15 menit.`  
  > **Penghitung Waktu:** `Waktu Tunggu Tersisa: 14 menit 52 detik`  
  > **Langkah Bantuan:** `Butuh bantuan segera mengenai santunan? Hubungi petugas resmi melalui Contact Center atau kunjungi kantor cabang terdekat.`  
  > **Tombol Aksi:** `Hubungi Contact Center 1500020` & `Kembali ke Beranda`
- **Pesan Saat Tiket Sudah Ditutup (`closed`):**
  > `Tiket konsultasi ini telah selesai dan ditutup. Apabila Anda masih memiliki pertanyaan lanjutan, silakan buat tiket konsultasi baru dengan menyebutkan kode tiket ini sebagai rujukan.`
- **Pesan Saat Tiket Sudah Dianonimkan (`anonymized_at IS NOT NULL`):**
  > `Data pribadi dan isi percakapan pada tiket ini telah dihapus secara permanen sesuai kebijakan masa simpan (retensi) perlindungan data pribadi.`
- **Ketentuan Tanda Simulasi Riset:**
  > Teks antarmuka, label form, dan placeholder bersih murni dari kata `(contoh)`. Penandaan simulasi diwadahi melalui tautan `Penafian Penelitian` pada footer dan satu catatan netral per layar riset.

---

## 3. Teks Penafian dalam Tiga Panjang

1. **Versi Satu Kalimat (untuk kartu ringkasan & footer):**
   > *Informasi di portal ini bersifat umum untuk membantu persiapan awal Anda dan bukan merupakan keputusan persetujuan klaim santunan.*
2. **Versi Satu Paragraf (untuk komponen `KotakInformasi` di halaman Panduan Santunan & Dasar Hukum):**
   > **Informasi Umum (Bukan Keputusan Klaim):** Daftar dokumen, batas waktu, dan batas nominal di halaman ini disajikan sebagai panduan awal berdasarkan peraturan yang tercatat di sistem kami. Penentuan keterjaminan, kelengkapan berkas akhir, dan persetujuan santunan sepenuhnya merupakan kewenangan resmi PT Jasa Raharja melalui kantor pelayanan atau kanal resmi perusahaan.
3. **Versi Lengkap (untuk halaman `/penafian`):**
   > **Penafian (Disclaimer) Portal Informasi dan Konsultasi**
   >
   > 1. **Status Prototipe Penelitian:** Situs web ini merupakan prototipe penelitian akademik (Tugas Akhir) dan **bukan** situs web resmi maupun saluran pengajuan klaim resmi PT Jasa Raharja (Persero).
   > 2. **Sifat Informasi:** Seluruh informasi mengenai profil kantor cabang, dokumen persyaratan, batas waktu pengajuan, dan batas nominal santunan disusun untuk membantu masyarakat memahami gambaran umum prosedur layanan. Informasi tersebut tidak mengikat secara hukum dan tidak dapat dijadikan bukti persetujuan klaim.
   > 3. **Kewenangan Keputusan Klaim:** Keputusan mengenai keterjaminan kecelakaan, keabsahan dokumen, dan jumlah santunan yang dibayarkan hanya ditetapkan oleh petugas berwenang PT Jasa Raharja setelah proses verifikasi resmi.
   > 4. **Pembaruan Peraturan:** Meskipun setiap aturan dicantumkan bersama sumber dan tanggal verifikasinya, peraturan perundang-undangan dapat mengalami perubahan. Pengguna disarankan untuk selalu mengonfirmasi informasi terbaru melalui kantor cabang terdekat atau Call Center resmi 1500020.

---

## 4. Teks Persetujuan Data Pribadi (`v1`) dan Halaman `/privasi`

### 4.1 Teks Kotak Centang Persetujuan pada Formulir `/konsultasi` (`consent_version = v1`)
> `[ ] Saya menyetujui penyimpanan dan pemrosesan nama, kontak, serta isi pertanyaan saya secara terenkripsi untuk keperluan penanganan konsultasi ini sesuai Kebijakan Privasi (Versi v1).`

### 4.2 Isi Halaman Kebijakan Privasi (`/privasi`)
- **Data Apa yang Dikumpulkan:** Nama penanya, satu informasi kontak (alamat email dan/atau nomor telepon), kantor tujuan, topik/kondisi, subjek, tanggal kejadian (opsional), isi pesan konsultasi, serta berkas lampiran (hanya bila fitur lampiran diaktifkan). Sistem juga mencatat *hash* satu arah dari alamat IP dan email semata-mata untuk mencegah pengiriman spam.
- **Data yang Dilarang Dikirim:** Kami tidak meminta dan melarang pengiriman Nomor Induk Kependudukan (NIK), foto KTP, nomor Kartu Keluarga (KK), maupun nomor rekening bank melalui formulir konsultasi.
- **Untuk Apa Data Digunakan:** Semata-mata untuk menjawab pertanyaan konsultasi Anda dan menyalurkannya ke petugas kantor cabang yang relevan.
- **Siapa yang Dapat Mengakses:** Hanya Anda (melalui Kode Tiket dan PIN 6 digit), petugas layanan serta admin pada kantor cabang tujuan tiket Anda, dan administrator pusat untuk keperluan pengelolaan sistem. Seluruh pembukaan tiket oleh staf tercatat di dalam jejak audit.
- **Keamanan & Enkripsi:** Nama, alamat email, nomor telepon, subjek, isi pesan, komentar ulasan, dan nama berkas lampiran disimpan dalam keadaan terenkripsi di basis data.
- **Masa Simpan (Retensi) & Anonimisasi:** `TODO: Konfirmasi bagian hukum perusahaan` — Secara bawaan pada prototipe ini, berkas lampiran dihapus otomatis **30 hari** setelah tiket ditutup, sedangkan seluruh data pribadi pada tiket dihapus/dianonimkan secara permanen **12 bulan** setelah tiket ditutup (hanya menyisakan statistik agregat tanpa identitas).
- **Cara Meminta Penghapusan Data Lebih Awal:** Anda dapat mengajukan permintaan penghapusan/anonimisasi data tiket Anda kapan saja dengan menyebutkan Kode Tiket melalui kontak pengelola yang tertera di halaman ini. `TODO: Konfirmasi alamat kontak resmi petugas pelaksana pelindungan data pribadi (DPO).`

---

## 5. Peringatan Formulir Konsultasi (Anti-Data Sensitif Berlebih)

Kotak peringatan berwarna kuning lembut (`status-warning`) yang dipasang tepat di atas kolom **Isi Pertanyaan** pada `/konsultasi`:
> **Penting — Lindungi Data Pribadi Anda:**
> Mohon **jangan** menuliskan NIK, nomor Kartu Keluarga (KK), nomor rekening bank, atau kata sandi apa pun di dalam subjek maupun isi pertanyaan. Konsultasi ini hanya untuk tanya-jawab informasi umum dan persiapan berkas.

---

## 6. Templat Teks Email Notifikasi (Bebas Data Pribadi & Bebas PIN)

Sesuai aturan privasi, email **tidak boleh** memuat nama korban, isi pesan pertanyaan/balasan, data kesehatan, maupun PIN 6 digit:

1. **Email Konfirmasi Tiket Baru (ke Penanya):**
   - **Subjek:** `[Konsultasi #{ticket_code}] Pertanyaan Anda telah diterima`
   - **Isi:**
     > Halo,
     > Pertanyaan konsultasi Anda telah tercatat di sistem kami dengan rincian berikut:
     > - **Kode Tiket:** `{ticket_code}`
     > - **Kantor Tujuan:** `{office_name}`
     > - **Status Saat Ini:** Baru
     >
     > Anda dapat memeriksa perkembangan dan balasan petugas menggunakan Kode Tiket di atas beserta PIN 6 digit yang telah Anda simpan saat mengirim formulir melalui tautan berikut:
     > `{tracking_url}?kode={ticket_code}`
     >
     > *(Demi keamanan privasi Anda, kami tidak menampilkan isi pesan maupun PIN di dalam email ini).*

2. **Email Pemberitahuan Ada Balasan Petugas (ke Penanya):**
   - **Subjek:** `[Konsultasi #{ticket_code}] Ada balasan baru dari petugas`
   - **Isi:**
     > Halo,
     > Petugas layanan pada **{office_name}** telah memberikan tanggapan atas tiket konsultasi **`{ticket_code}`** (Status: *{status_label}*).
     >
     > Silakan buka tautan berikut dan masukkan PIN 6 digit Anda untuk membaca balasan atau mengirim tanggapan lanjutan:
     > `{tracking_url}?kode={ticket_code}`

3. **Email Pemberitahuan Tiket Ditutup & Permintaan Penilaian (ke Penanya):**
   - **Subjek:** `[Konsultasi #{ticket_code}] Tiket konsultasi telah selesai`
   - **Isi:**
     > Halo,
     > Tiket konsultasi **`{ticket_code}`** pada **{office_name}** telah ditandai selesai (*Selesai*).
     >
     > Apabila Anda berkenan, silakan buka tautan pelacakan berikut untuk memberikan penilaian tingkat kepuasan atas layanan informasi kami:
     > `{tracking_url}?kode={ticket_code}`

4. **Email Notifikasi Tiket Baru / Eskalasi / Balasan Penanya (ke Petugas Kantor):**
   - **Subjek:** `[Kotak Masuk Kantor] Pembaruan Tiket #{ticket_code} ({event_label})`
   - **Isi:**
     > Terdapat pembaruan pada tiket konsultasi untuk **{office_name}**:
     > - **Kode Tiket:** `{ticket_code}`
     > - **Topik:** `{topic_label}`
     > - **Status:** `{status_label}`
     >
     > Silakan masuk ke panel pengelolaan (`/admin`) untuk meninjau dan menindaklanjuti tiket tersebut.

---

## 7. Teks Hasil Panduan Santunan untuk 4 Kondisi (`A` s.d. `D`)

Seluruh kalimat pengantar hasil di bawah ini menggunakan bahasa netral (tanpa menjanjikan persetujuan klaim), sedangkan angka batas nominal, batas waktu, dan daftar dokumen tetap diambil dinamis dari database:

- **Kondisi A (Luka-luka dan dirawat):**
  > *"Untuk kondisi korban yang menjalani perawatan medis akibat kecelakaan, berikut adalah dokumen yang umumnya perlu disiapkan serta informasi batas maksimum penggantian biaya perawatan rumah sakit, pertolongan pertama (P3K), dan ambulans menurut peraturan yang tercatat."*
- **Kondisi B (Luka hingga cacat tetap):**
  > *"Untuk kondisi korban yang mengalami cacat tetap berdasarkan surat keterangan dokter setelah perawatan kecelakaan, berikut adalah dokumen yang umumnya diminta serta ketentuan perhitungan santunan cacat tetap berdasarkan persentase tingkat cacat menurut peraturan yang berlaku."*
- **Kondisi C (Luka lalu meninggal dunia):**
  > *"Kami turut berdukacita atas musibah yang terjadi. Untuk kondisi korban yang sempat menjalani perawatan medis kemudian meninggal dunia, berikut adalah dokumen yang umumnya diperlukan oleh ahli waris (mencakup dokumen perawatan dan dokumen keterangan ahli waris) beserta informasi ketentuan santunan."*
- **Kondisi D (Meninggal dunia di tempat kejadian):**
  > *"Kami turut berdukacita atas musibah yang terjadi. Untuk kondisi korban yang meninggal dunia di lokasi kejadian, berikut adalah dokumen yang umumnya perlu disiapkan oleh ahli waris (atau penyelenggara penguburan apabila tidak terdapat ahli waris) beserta informasi ketentuan santunan."*

---

## 8. Daftar 10 FAQ Awal (Bersumber dari Bagian 2 Rancangan)

Seluruh FAQ di bawah ini disusun dengan kata sendiri berdasarkan data Bagian 2 `docs/00-rancangan-sistem.md`. Butir yang bersumber dari rujukan sekunder ditandai `[Perlu Verifikasi Sumber Primer]`:

1. **[Kategori: Umum] Apakah portal web ini merupakan tempat pengajuan klaim resmi PT Jasa Raharja?**
   - *Jawaban:* Bukan. Portal ini adalah prototipe penelitian informasi umum dan konsultasi awal. Pengajuan klaim santunan resmi tetap dilakukan melalui kantor pelayanan PT Jasa Raharja atau saluran digital resmi seperti JR Care.
2. **[Kategori: Umum] Apa perbedaan perlindungan penumpang angkutan umum dan kecelakaan lalu lintas jalan?**
   - *Jawaban:* Perlindungan penumpang angkutan umum diatur dalam UU No. 33 Tahun 1964 (melalui Iuran Wajib penumpang angkutan umum resmi), sedangkan perlindungan kecelakaan lalu lintas jalan diatur dalam UU No. 34 Tahun 1964 (melalui SWDKLLJ untuk pihak ketiga/korban di luar kendaraan penyebab kecelakaan).
3. **[Kategori: Dokumen] Dokumen dasar apa saja yang umumnya selalu diminta saat mengurus santunan?**
   - *Jawaban:* Secara umum, pengajuan memerlukan formulir pengajuan santunan, formulir keterangan singkat kecelakaan (laporan polisi beserta sketsa TKP), formulir keterangan kesehatan korban dari rumah sakit/dokter, identitas korban (KTP), serta surat keterangan ahli waris apabila korban meninggal dunia. `[Perlu Verifikasi Sumber Primer]`
4. **[Kategori: Dokumen] Dokumen tambahan apa yang biasanya diperlukan bila korban menjalani perawatan di rumah sakit?**
   - *Jawaban:* Selain laporan polisi dan identitas korban, umumnya diperlukan kuitansi asli biaya perawatan dan obat-obatan yang sah dari rumah sakit, surat kuasa apabila pengurusan diwakilkan, serta surat rujukan apabila korban sempat pindah rumah sakit. `[Perlu Verifikasi Sumber Primer]`
5. **[Kategori: Batas Waktu] Berapa lama batas waktu pengajuan santunan sejak tanggal kecelakaan?**
   - *Jawaban:* Berdasarkan informasi awal atas PP No. 18 Tahun 1965 Pasal 18 ayat (1), pengajuan tuntutan santunan umumnya disampaikan paling lambat 6 bulan sejak tanggal terjadinya kecelakaan. Kami sangat menyarankan untuk segera menghubungi kantor pelayanan terdekat. `[Perlu Verifikasi Sumber Primer]`
6. **[Kategori: Batas Waktu] Bagaimana ketentuan rentang waktu perawatan medis yang diperhitungkan?**
   - *Jawaban:* Berdasarkan rujukan awal atas ketentuan pelaksanaan dana kecelakaan, biaya perawatan serta kondisi meninggal dunia atau cacat tetap akibat kecelakaan umumnya diperhitungkan dalam rentang waktu paling lama 365 hari sejak hari terjadinya kecelakaan. `[Perlu Verifikasi Sumber Primer]`
7. **[Kategori: Besaran Informatif] Berapa batas nominal informatif santunan según PMK No. 15 dan 16 Tahun 2017?**
   - *Jawaban:* Berdasarkan data awal PMK No. 15/PMK.010/2017 dan PMK No. 16/PMK.010/2017, batas nominal informatif adalah Rp50.000.000 untuk meninggal dunia, maksimal Rp50.000.000 untuk cacat tetap (sesuai persentase tingkat cacat), maksimal Rp20.000.000 untuk biaya perawatan darat/laut/sungai (atau maksimal Rp25.000.000 untuk angkutan udara), maksimal Rp1.000.000 untuk P3K, maksimal Rp500.000 untuk ambulans, serta Rp4.000.000 untuk biaya penguburan apabila korban tidak memiliki ahli waris. Nilai pasti dan keterjaminan ditentukan oleh verifikasi resmi PT Jasa Raharja. `[Perlu Verifikasi Sumber Primer]`
8. **[Kategori: Konsultasi] Mengapa saya harus menyimpan Kode Tiket dan PIN 6 digit saat mengirim konsultasi?**
   - *Jawaban:* Portal ini tidak mengharuskan Anda membuat akun pengguna. Kode Tiket dan PIN 6 digit berfungsi sebagai kunci rahasia Anda untuk membaca balasan petugas. Demi keamanan privasi, PIN hanya ditampilkan satu kali di layar setelah Anda mengirim pertanyaan.
9. **[Kategori: Konsultasi] Bolehkah saya menuliskan nomor NIK, nomor KK, atau nomor rekening di kolom konsultasi?**
   - *Jawaban:* Tidak boleh. Demi perlindungan data pribadi Anda sesuai prinsip UU PDP, mohon jangan menuliskan NIK, nomor KK, maupun nomor rekening bank pada formulir konsultasi.
10. **[Kategori: Kanal Resmi] Ke mana saya dapat menghubungi saluran resmi PT Jasa Raharja secara langsung?**
    - *Jawaban:* Anda dapat menghubungi Call Center / WhatsApp resmi di nomor `1500020` (atau `081210500500`), email pengaduan `pelayanan.pengaduan@jasaraharja.co.id`, mengunjungi Kantor Pusat di Jl. H. R. Rasuna Said Kav. C-2 Kuningan Jakarta, atau menggunakan aplikasi resmi JR Care, JR Connect, dan MyJasfren.
