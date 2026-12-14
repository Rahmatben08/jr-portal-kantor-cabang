# BAB I: PENDAHULUAN

## 1.1 Latar Belakang

Transportasi jalan dan angkutan umum memegang peranan vital dalam mendorong mobilitas masyarakat dan pertumbuhan ekonomi nasional di Indonesia. Namun, peningkatan volume lalu lintas kendaraan bermotor juga berbanding lurus dengan tingginya risiko peristiwa kecelakaan lalu lintas. Berdasarkan data Korps Lalu Lintas Kepolisian Negara Republik Indonesia (Korlantas Polri), angka kecelakaan lalu lintas jalan setiap tahunnya mencapai lebih dari 100.000 kejadian dengan korban luka-luka maupun meninggal dunia yang memerlukan perlindungan sosial secara cepat dan tepat.

Dalam rangka memberikan perlindungan dasar bagi masyarakat, Pemerintah Republik Indonesia mengamanatkan PT Jasa Raharja (Persero) sebagai Badan Usaha Milik Negara (BUMN) yang menyelenggarakan Program Asuransi Sosial berdasarkan Undang-Undang Nomor 33 Tahun 1964 tentang Dana Pertanggungan Wajib Kecelakaan Penumpang dan Undang-Undang Nomor 34 Tahun 1964 tentang Dana Kecelakaan Lalu Lintas Jalan. Santunan yang diberikan mencakup santunan meninggal dunia, cacat tetap, biaya perawatan medis di rumah sakit, biaya ambulans, manfaat P3K, hingga biaya penguburan bagi korban yang tidak memiliki ahli waris, dengan besaran nominal yang diatur secara sah melalui Peraturan Menteri Keuangan Nomor 15/PMK.010/2017 dan Nomor 16/PMK.010/2017.

Meskipun sistem penjaminan klaim rumah sakit secara terpadu telah berjalan, dalam praktiknya di lapangan masyarakat masih menghadapi berbagai kendala informasi yang signifikan ketika mengalami musibah kecelakaan. Berdasarkan kajian Prasetyo dan Utomo (2022), salah satu hambatan terbesar dalam pengurusan asuransi sosial adalah asimetri informasi mengenai pembagian wilayah kerja kantor perwakilan serta ketidakpastian pemenuhan berkas administrasi awal. Banyak keluarga korban yang tidak mengetahui kantor cabang atau perwakilan terdekat yang berwenang melayani wilayah terjadinya kecelakaan, jam operasional resmi loket pelayanan, serta kanal koordinasi langsung dengan petugas pelayanan.

Selain itu, ketentuan hukum Pasal 10 ayat (2) PP No. 17 Tahun 1965 dan PP No. 18 Tahun 1965 secara tegas menetapkan bahwa hak santunan akan dinyatakan **kedaluwarsa jika tidak diajukan dalam jangka waktu 6 (enam) bulan** sejak tanggal peristiwa kecelakaan terjadi. Kurangnya pemahaman masyarakat terhadap batas waktu kedaluwarsa ini seringkali berujung pada hangusnya hak santunan korban, terutama pada kasus-kasus kecelakaan yang membutuhkan perawatan medis lanjutan berbulan-bulan (Rahardjo, 2021).

Di sisi lain, perkembangan teknologi informasi dan regulasi nasional menuntut standar privasi yang ketat. Berlakunya **Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)** mewajibkan setiap pengendali data pribadi untuk menerapkan prinsip minimisasi data (*data minimization*), persetujuan eksplisit (*explicit consent*), serta enkripsi data yang kuat guna mencegah kebocoran informasi kependudukan masyarakat. Pada sistem konvensional atau aplikasi konsultasi daring yang belum terstandarisasi, pemohon kerap kali diminta mengunggah dokumen sensitif seperti Nomor Induk Kependudukan (NIK), Kartu Keluarga (KK), atau nomor rekening bank secara bebas, yang membuka celah kerentanan penyalahgunaan identitas digital.

Penelitian terdahulu yang dilakukan oleh Susanto dkk. (2023) mengenai sistem informasi pelayanan asuransi publik menunjukkan bahwa penyediaan portal mandiri berbasis web mampu meningkatkan kepuasan pengguna hingga 42% dan memangkas waktu tunggu layanan. Namun, penelitian tersebut belum mengintegrasikan kepatuhan teknis UU PDP dan standar aksesibilitas peramban untuk penyandang disabilitas temporer akibat cedera kecelakaan.

Berdasarkan latar belakang permasalahan di atas, diperlukan sebuah rancang bangun sistem informasi yang holistik. Oleh karena itu, penelitian Tugas Akhir ini mengambil judul: **"Rancang Bangun Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan Berbasis Web Menggunakan Framework Laravel pada PT Jasa Raharja (Persero)"**.

---

## 1.2 Rumusan Masalah

Berdasarkan latar belakang yang telah diuraikan, rumusan masalah dalam penelitian Tugas Akhir ini adalah:
1. Bagaimana merancang dan membangun direktori profil kantor cabang PT Jasa Raharja (Persero) yang interaktif dengan integrasi informasi jam layanan operasional dan navigasi peta koordinat?
2. Bagaimana membangun fitur simulasi panduan pengajuan klaim santunan (*wizard*) yang mampu memetakan jenis kecelakaan dan menghitung estimasi hak santunan secara akurat sesuai PMK No. 15 dan 16 Tahun 2017?
3. Bagaimana mengimplementasikan layanan konsultasi pra-klaim berbasis tiket yang memenuhi prinsip pelindungan data pribadi (UU PDP No. 27/2022) melalui minimisasi data (*zero* NIK/KK), enkripsi data *at-rest* AES-256-CBC, serta PIN pelacakan 6 digit sekali tampil?
4. Bagaimana merancang panel administrasi kedinasan berbasis Filament dengan pemisahan wilayah kerja (*multi-tenant office scoping*), autentikasi 2FA, eskalasi tiket antar-kantor, dan ekspor laporan statistik agregat bebas data pribadi?
5. Bagaimana tingkat aksesibilitas sistem terhadap standar WCAG 2.2 Level AA dan performa aplikasi pada perangkat seluler?

---

## 1.3 Batasan Masalah

Agar pembahasan dalam Tugas Akhir ini terarah dan fokus pada sasaran penelitian, ditetapkan batasan-batasan masalah sebagai berikut:
1. Sistem yang dibangun berstatus sebagai **Prototipe Penelitian Akademik (Non-Komersial)**, yang berfungsi sebagai kanal informasi profil kantor, edukasi hak santunan, dan konsultasi pra-klaim persyaratan berkas. Sistem **bukan merupakan kanal pengajuan klaim resmi dan bukan penentu keputusan pencairan dana santunan**.
2. Lingkup basis data kantor cabang mencakup kantor perwakilan dan gerai samsat di wilayah kerja PT Jasa Raharja (Persero) dengan penekanan studi kasus pada Kantor Cabang Utama dan Kantor Perwakilan di Provinsi Sumatera Selatan.
3. Aturan perhitungan santunan merujuk secara ketat pada UU No. 33/1964, UU No. 34/1964, PP No. 17/1965, PP No. 18/1965, serta PMK No. 15/PMK.010/2017 dan No. 16/PMK.010/2017.
4. Kepatuhan privasi data dibatasi pada asas-asas teknis UU PDP No. 27/2022: minimisasi data kontak, persetujuan eksplisit, enkripsi data pribadi, pembatasan retensi dengan anonimisasi otomatis, dan ketiadaan formulir upload NIK/KK/rekening (ADR 0002).
5. Tumpukan teknologi yang digunakan mencakup framework PHP Laravel, Livewire, Alpine.js, Tailwind CSS, Filament Admin Panel, dan basis data relasional PostgreSQL lokal (kompatibel PG15-PG17 per ADR 0003).

---

## 1.4 Tujuan dan Manfaat Penelitian

### 1.4.1 Tujuan Penelitian
Adapun tujuan yang hendak dicapai melalui penelitian ini adalah:
1. Menghasilkan sistem portal web yang menyajikan informasi profil kantor cabang PT Jasa Raharja, jadwal jam buka resmi, kontak cepat, dan petunjuk arah Google Maps secara responsif.
2. Membangun modul panduan santunan 3 langkah yang memberikan checklist dokumen persyaratan klaim dan peringatan masa kedaluwarsa 6 bulan secara interaktif.
3. Mengembangkan sistem konsultasi tiket dua arah yang menjamin privasi penanya melalui enkripsi data pribadi AES-256-CBC, hashing PIN pelacakan SHA-256, dan antrean petugas bebas PII.
4. Menyediakan antarmuka panel petugas dan admin cabang dengan kontrol akses berbasis peran (RBAC), fitur eskalasi antar kantor cabang, dan ekspor laporan statistik agregat format CSV.
5. Memenuhi standar aksesibilitas digital WCAG 2.2 Level AA (skor Lighthouse >= 95) dan standar performa seluler (skor Lighthouse >= 90 dengan LCP < 2,5 detik).

### 1.4.2 Manfaat Penelitian
Penelitian ini diharapkan memberikan manfaat nyata bagi berbagai pihak:
1. **Bagi Masyarakat (Korban & Keluarga Korban Kecelakaan):**
   - Memperoleh kepastian informasi lokasi kantor cabang yang berwenang melayani klaim santunan.
   - Memahami secara transparan hak santunan dan kelengkapan dokumen yang wajib dipenuhi sebelum mendatangi kantor cabang atau rumah sakit.
   - Merasa aman saat berkonsultasi karena data pribadinya dilindungi penuh oleh enkripsi dan tidak diminta menyerahkan nomor identitas kependudukan yang sensitif.
2. **Bagi PT Jasa Raharja (Persero):**
   - Mengurangi beban antrean pertanyaan berulang di loket fisik kantor cabang.
   - Membantu petugas cabang memantau batas kepatuhan waktu respons pertama (SLA 1 hari kerja) permohonan warga secara terukur.
   - Memiliki instrumen pelaporan statistik volume konsultasi yang akuntabel dan selaras dengan regulasi pelindungan data pribadi nasional.
3. **Bagi Penulis & Pengembangan Ilmu Pengetahuan:**
   - Menerapkan keilmuan rekayasa perangkat lunak, arsitektur basis data PostgreSQL, kriptografi aplikasi web, dan metodologi *Agile* dalam menyelesaikan permasalahan nyata pelayanan publik.
   - Memenuhi salah satu persyaratan kelulusan pada Program Studi Sarjana Terapan (D-IV) Manajemen Informatika Politeknik Negeri Sriwijaya.

---

## 1.5 Sistematika Penulisan

Laporan Tugas Akhir ini disusun secara sistematis ke dalam 5 (lima) bab sebagai berikut:

- **BAB I: PENDAHULUAN**  
  Menguraikan latar belakang masalah asuransi sosial dan privasi data, rumusan masalah, batasan penelitian, tujuan dan manfaat yang ingin dicapai, serta sistematika penulisan laporan.
- **BAB II: TINJAUAN PUSTAKA**  
  Menjelaskan landasan teori yang mendasari penelitian, meliputi profil PT Jasa Raharja, regulasi santunan asuransi kecelakaan, asas-asas UU PDP No. 27/2022, konsep *web framework* Laravel, arsitektur reaktif Livewire, manajemen basis data PostgreSQL, standar WCAG 2.2, serta tinjauan penelitian terdahulu (*state of the art*).
- **BAB III: METODOLOGI PENELITIAN**  
  Menguraikan tahapan penelitian, lokasi dan waktu penelitian, metode pengumpulan data, metodologi pengembangan sistem *Agile/Scrum*, analisis kebutuhan fungsional dan non-fungsional, perancangan diagram alir (*flowchart*), diagram kasus penggunaan (*use case diagram*), serta perancangan skema konseptual dan fisik basis data.
- **BAB IV: HASIL DAN PEMBAHASAN**  
  Menyajikan implementasi antarmuka portal publik, layanan konsultasi klaim, modul wizard santunan, dan panel admin Filament. Bab ini juga memuat hasil pengujian otomatis Pest, audit aksesibilitas WCAG 2.2, audit performa Web Vitals, audit keamanan OWASP Top 10, tinjauan privasi, serta instrumen pengujian *User Acceptance Testing* (UAT) dan SUS.
- **BAB V: KESIMPULAN DAN SARAN**  
  Memuat kesimpulan akhir dari hasil penelitian yang menjawab seluruh rumusan masalah, keterbatasan prototipe sistem yang dibangun, serta saran-saran strategis untuk pengembangan lanjutan pada Fase 2.
- **DAFTAR PUSTAKA**  
  Memuat daftar seluruh rujukan ilmiah, buku teks, jurnal terakreditasi, dan peraturan perundang-undangan yang disitasi dalam naskah laporan sesuai format baku APA.
