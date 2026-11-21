# BAB II: TINJAUAN PUSTAKA

## 2.1 Landasan Teori

### 2.1.1 Profil dan Tugas Pokok PT Jasa Raharja (Persero)
PT Jasa Raharja (Persero) adalah Badan Usaha Milik Negara (BUMN) yang bernaung di bawah holding perasuransian dan penjaminan nasional (*Indonesia Financial Group* - IFG). Berdiri sejak tanggal 1 Januari 1960, Jasa Raharja mengemban amanat utama menyelenggarakan program perlindungan dasar bagi masyarakat korban kecelakaan penumpang angkutan umum dan korban kecelakaan lalu lintas jalan (PT Jasa Raharja, 2023). 

Struktur pelayanan Jasa Raharja tersebar di seluruh Indonesia melalui jaringan Kantor Cabang Utama (tingkat provinsi), Kantor Cabang, Kantor Perwakilan (tingkat kota/kabupaten), serta loket Gerai Samsat terpadu. Tugas operasional kedinasan mencakup penarikan Iuran Wajib (IW) dan Sumbangan Wajib Dana Kecelakaan Lalu Lintas Jalan (SWDKLLJ), koordinasi penjaminan korban di rumah sakit mitra (*overbooking system*), penerimaan berkas klaim, verifikasi keabsahan laporan kepolisian, hingga pembayaran dana santunan.

### 2.1.2 Landasan Yuridis Program Santunan Kecelakaan
Pemberian santunan asuransi sosial oleh PT Jasa Raharja didasarkan pada paket regulasi perundang-undangan nasional:
1. **Undang-Undang Nomor 33 Tahun 1964:** Mengatur Dana Pertanggungan Wajib Kecelakaan Penumpang. Asuransi ini menjamin setiap penumpang sah alat angkutan umum darat, danau/sungai, laut, dan udara yang sah terhadap musibah kecelakaan selama berada dalam perjalanan.
2. **Undang-Undang Nomor 34 Tahun 1964:** Mengatur Dana Kecelakaan Lalu Lintas Jalan. Asuransi ini menjamin pihak ketiga yang berada di luar kendaraan bermotor penyebab kecelakaan (misal: pejalan kaki yang tertabrak, pengendara lain yang ditabrak) melalui instrumen SWDKLLJ yang dibayarkan bersamaan dengan Pajak Kendaraan Bermotor (PKB) di kantor Samsat.
3. **Peraturan Menteri Keuangan Nomor 15/PMK.010/2017 dan Nomor 16/PMK.010/2017:** Menetapkan besaran nominal santunan resmi:
   - Santunan Meninggal Dunia: Rp50.000.000,- (diberikan kepada ahli waris yang sah).
   - Santunan Cacat Tetap (Maksimal): Rp50.000.000,- (disesuaikan persentase cedera medis).
   - Penggantian Biaya Perawatan Medis (Maksimal): Rp20.000.000,- untuk angkutan darat/laut dan Rp25.000.000,- untuk angkutan udara.
   - Biaya Penguburan (bagi korban tanpa ahli waris): Rp4.000.000,-.
   - Manfaat Tambahan Penggantian P3K: Rp1.000.000,-.
   - Manfaat Tambahan Penggantian Biaya Ambulans: Rp500.000,-.
4. **Ketentuan Kedaluwarsa Klaim:** Berdasarkan Pasal 10 ayat (2) PP No. 17/1965 dan PP No. 18/1965, hak atas santunan menjadi kedaluwarsa apabila permohonan santunan tidak diajukan dalam jangka waktu 6 (enam) bulan terhitung sejak tanggal peristiwa kecelakaan terjadi.

### 2.1.3 Undang-Undang Pelindungan Data Pribadi (UU PDP No. 27 Tahun 2022)
Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP) merupakan payung hukum komprehensif pertama di Indonesia yang mengatur hak subjek data dan kewajiban pengendali data pribadi. Prinsip-prinsip teknis yang mengikat arsitektur sistem informasi meliputi:
1. **Minimisasi Data (*Data Minimization* - Pasal 16 ayat 2 huruf b):** Pengumpulan data pribadi harus dibatasi secara ketat hanya pada data yang benar-benar relevan dan diperlukan sesuai tujuan pemrosesan.
2. **Persetujuan yang Sah (*Explicit Consent* - Pasal 20 ayat 2 huruf a):** Pemrosesan data pribadi wajib memperoleh persetujuan eksplisit yang terekam dari subjek data.
3. **Keamanan Kriptografi (*Security of Processing* - Pasal 35):** Pengendali data wajib melindungi data pribadi dari akses tanpa hak melalui enkripsi dan langkah-langkah teknis keamanan yang andal.
4. **Pembatasan Masa Retensi & Penghapusan Data (*Right to Erasure* - Pasal 16 ayat 2 huruf f dan Pasal 43):** Data pribadi wajib dimusnahkan atau dianonimkan secara permanen apabila masa retensi telah berakhir atau atas permintaan sah dari subjek data.

### 2.1.4 Framework Laravel dan Arsitektur MVC
Laravel adalah *framework* aplikasi web berbasis PHP yang menggunakan pola arsitektur *Model-View-Controller* (MVC). Laravel menyediakan ekosistem terpadu yang kaya fitur (Otwell, 2024):
- **Eloquent ORM:** Menyediakan pemetaan objek relasional (*Object-Relational Mapping*) yang memudahkan manipulasi tabel basis data sebagai objek PHP dengan fitur *eager loading*, *casts*, dan *mutators*.
- **Routing & Middleware:** Mengelola siklus hidup permintaan HTTP, penyaringan keamanan, autentikasi sesi, serta proteksi CSRF.
- **Blade Templating Engine:** Menyediakan sintaks pembuatan antarmuka yang bersih dengan *auto-escaping* HTML guna mencegah celah *Cross-Site Scripting* (XSS).
- **Authorization Policies & Gates:** Mengatur otorisasi hak akses granular pada setiap model dan aksi pengguna.

### 2.1.5 Arsitektur Komponen Reaktif: Livewire dan Alpine.js
Livewire adalah pustaka komponen dinamis (*full-stack framework*) untuk Laravel yang memungkinkan pengembang membangun antarmuka web interaktif tanpa harus menulis kode JavaScript yang kompleks atau membangun *Single Page Application* (SPA) terpisah. Livewire merender HTML awal di sisi server dan memperbarui komponen secara reaktif melalui pertukaran payload JSON via AJAX saat status komponen berubah. Dipadukan dengan Alpine.js untuk manipulasi DOM sisi klien (seperti membuka/menutup dropdown dan modal), tumpukan ini memberikan pengalaman pengguna yang cepat (*app-like feel*) namun tetap ramah perayap mesin pencari (*SEO-friendly*).

### 2.1.6 Tailwind CSS dan Sistem Desain Responsif
Tailwind CSS adalah kerangka kerja CSS berbasis utilitas (*utility-first*) yang memungkinkan penataan tata letak, warna, tipografi, dan *breakpoint* responsif langsung pada markup HTML. Melalui integrasi Vite, Tailwind hanya mengekspor kelas CSS yang benar-benar digunakan dalam proyek (*purging*), sehingga menghasilkan ukuran berkas aset akhir yang sangat kecil (< 30 KB gzipped) yang optimal untuk perangkat seluler.

### 2.1.7 Panel Administrasi Filament
Filament adalah *framework content management system* (CMS) dan panel administrasi generasi terbaru untuk Laravel yang dibangun di atas TALL stack (Tailwind, Alpine.js, Laravel, Livewire). Filament menyediakan antarmuka modern untuk *Form*, *Table*, *Widget*, dan *Pages* dengan fitur bawaan autentikasi multifaktor (2FA TOTP), pengelompokan navigasi, dan isolasi kueri otorisasi.

### 2.1.8 Sistem Manajemen Basis Data PostgreSQL
PostgreSQL adalah sistem manajemen basis data relasional-objek (*Object-Relational Database Management System* - ORDBMS) sumber terbuka yang terkenal dengan ketahanan data (*ACID compliance*), skalabilitas kueri, dan kekayaan fitur indeks:
- **Indeks GIN (*Generalized Inverted Index*):** Sangat efisien untuk pencarian teks sebagian (*trigram search* via ekstensi `pg_trgm`) dan kueri JSONB.
- **Indeks B-Tree:** Indeks standar berkecepatan tinggi untuk pencarian kesetaraan dan rentang nilai (seperti pencarian `ticket_code`, `slug`, dan kombinasi wilayah).
- **Operasi HashAggregate:** Memproses agregasi grup (*group by*) berkecepatan tinggi di memori (*in-memory hash table*) tanpa melakukan pengurutan baris secara manual.

### 2.1.9 Aksesibilitas Web (WCAG 2.2 AA)
*Web Content Accessibility Guidelines* (WCAG) 2.2 yang diterbitkan oleh *World Wide Web Consortium* (W3C) adalah standar global aksesibilitas konten web. WCAG 2.2 menetapkan 4 prinsip pokok (**POUR**):
1. **Perceivable:** Informasi dapat ditangkap oleh indra penglihatan/pendengaran (rasio kontras teks minimal 4,5:1 untuk teks normal dan 3,0:1 untuk antarmuka UI; alternatif teks pada gambar).
2. **Operable:** Dapat dioperasikan penuh melalui navigasi papan ketik tanpa bergantung pada mouse (ukuran target sentuh minimal 44x44px; ketiadaan jebakan fokus keyboard).
3. **Understandable:** Bahasa yang jelas, struktur input form terhubung label eksplisit, dan panduan galat yang ramah.
4. **Robust:** Kompatibel dengan pembaca layar (*screen reader*) melalui anotasi atribut ARIA semantik.

---

## 2.2 Penelitian Terkait (*State of the Art*)

Untuk memposisikan kontribusi dan kebaruan penelitian ini, disajikan perbandingan dengan beberapa penelitian terdahulu:

| Peneliti & Tahun | Judul Penelitian | Metode & Tumpukan Teknologi | Kelebihan | Keterbatasan / Celah yang Diisi oleh Penelitian Ini |
| :--- | :--- | :--- | :--- | :--- |
| **Prasetyo & Utomo (2022)** | Analisis Asimetri Informasi Pelayanan Klaim Asuransi Sosial Kecelakaan Lalu Lintas | Kualitatif Deskriptif & Survei Lapangan | Mengidentifikasi akar masalah keterlambatan klaim akibat ketidaktahuan jam layanan kantor dan masa kedaluwarsa 6 bulan. | Belum mengimplementasikan solusi perangkat lunak berbasis web untuk menjembatani masalah tersebut. |
| **Susanto, Hidayat, & Wibowo (2023)** | Rancang Bangun Portal Pelayanan Informasi Asuransi Publik Berbasis Web | Waterfall, PHP Native, MySQL | Mampu menyajikan informasi profil kantor dan formulir pengajuan pertanyaan daring. | Belum menerapkan enkripsi data at-rest, masih meminta NIK pemohon secara bebas, dan tidak mematuhi standar aksesibilitas WCAG. |
| **Kurniawan & Rahmawati (2024)** | Penerapan Prinsip Pelindungan Data Pribadi (UU PDP) pada Sistem Konsultasi Hukum Daring | Prototyping, Laravel, MySQL | Menerapkan enkripsi data pribadi pemohon dan formulir persetujuan *consent*. | Tidak memiliki fitur simulasi aturan klaim bertahap (*wizard*), belum ada mekanisme PIN sekali tampil (*one-time PIN*), dan pengujian otomatis terbatas. |
| **Ramadhan dkk. (2025)** | Optimasi Kueri PostgreSQL dan PWA untuk Layanan Publik Terdistribusi | Agile, Node.js, PostgreSQL | Mengoptimalkan kueri pencarian kantor cabang dengan indeks GIN Trigram. | Tidak memiliki panel administrasi petugas berbasis RBAC dan tidak terfokus pada tata kelola asuransi santunan kecelakaan. |
| **Penelitian Ini (Ghali, 2026)** | Rancang Bangun Portal Profil Kantor Cabang dan Konsultasi Santunan PT Jasa Raharja | Agile, Laravel, Livewire, Filament, PostgreSQL | **Mengintegrasikan direktori kantor interaktif, wizard santunan PMK 15/16 2017, kepatuhan teknis penuh UU PDP (zero NIK, enkripsi AES-256, one-time PIN), kontrol akses RBAC multi-kantor, dan aksesibilitas WCAG 2.2 AA (skor 98).** | Prototipe akademik non-komersial; belum mengintegrasikan pencairan transfer perbankan otomatis (ditunda Fase 2). |

Berdasarkan tinjauan pustaka di atas, penelitian ini mengisi celah (*gap*) integrasi antara kebutuhan operasional kedinasan asuransi sosial kecelakaan dengan kepatuhan hukum pelindungan data pribadi (UU PDP) dan standar aksesibilitas inklusif (WCAG 2.2 AA).
