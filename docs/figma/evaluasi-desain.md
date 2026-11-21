# Evaluasi Desain UX & Prototipe Antarmuka ("Portal Kantor Cabang - Desain")

| Parameter | Keterangan |
| :--- | :--- |
| **Peran Reviewer** | Reviewer Desain UX & Prototyper Independen |
| **Penulis Proyek** | Ghali Rahmat Ben Bela |
| **Institusi** | Politeknik Negeri Sriwijaya (Polsri), Palembang |
| **Tanggal Audit** | 19 November 2026 |
| **Dokumen Acuan** | `docs/00-rancangan-sistem.md`, `docs/04-design-brief.md`, `docs/05-content-design.md`, `docs/06-wireframe.md`, `docs/07-design-system.md`, `docs/03b-tahap2-desain-stitch-figma.md`, `docs/keputusan-final.md`, & `.agents/rules/project-rules.md` |
| **Objek Audit Figma** | File Figma `Portal Kantor Cabang - Desain` (`99UQUwRClEupbAUrZ1VBIt`), Halaman `00 Peta` dan `02 Desain Layar Hi-Fi (Fase 3)` |

---

## 1. Ringkasan Evaluasi (5 Kalimat)

1. Prototipe antarmuka pada halaman `02 Desain Layar Hi-Fi (Fase 3)` telah memuat 23 bingkai (*frame*) desktop berukuran 1280px yang mencakup rute utama beranda, direktori kantor, wizard panduan, formulir konsultasi, pelacakan tiket, halaman informasi hukum/kebijakan, serta modul admin staf.
2. Namun demikian, cakupan layar responsif mengalami ketimpangan parah karena sebanyak 22 dari 23 layar hanya tersedia dalam versi desktop (1280px), dengan hanya satu bingkai versi mobile 390px yang digambar (`01-Beranda-Mobile`), sehingga melanggar prinsip *mobile-first* yang diamanatkan pada rancangan sistem.
3. Seluruh elemen visual antarmuka di atas kanvas saat ini masih berupa bingkai lepas (*raw frames*) tanpa satupun pemanfaatan komponen master (*Figma Components/Instances*), meskipun pustaka variabel token lokal (*Figma Variables*) telah tersedia sebanyak 61 variabel.
4. Ditemukan pelanggaran substansial terhadap aturan proyek dan etika hukum penelitian, di antaranya pelabelan lencana "Terverifikasi JDIH" pada data regulasi yang seharusnya berlabel "Sedang diverifikasi terhadap sumber resmi", pemunculan kolom "Inisial Pemohon" pada tabel kotak masuk admin, serta ketiadaan komponen "Kotak Informasi Umum" penafian klaim di beberapa layar penting.
5. Dari sisi aksesibilitas dan interaktivitas, ditemukan teks berukuran terlalu kecil (hingga 10px–11px di area tabel admin dan berita), puluhan target sentuh interaktif berukuran di bawah 44px, 13 elemen teks yang menyisipkan karakter emotikon/simbol centang mentah, serta ketiadaan varian kondisi khusus (seperti varian cetak A4, varian kosong, dan varian galat penuh).

---

## 2. Tabel Temuan Evaluasi Desain

| ID Temuan | Layar / Node ID Terkait | Kategori | Deskripsi Temuan Kritis | Tingkat | Saran Perbaikan Spesifik |
| :---: | :--- | :--- | :--- | :---: | :--- |
| **EV-01** | Seluruh Kanvas `02 Desain Layar Hi-Fi` (Node `41:137`) | **Coverage & Responsivitas** | Sebanyak 22 rute layar hanya memiliki versi Desktop (1280px). Versi Mobile (390px) hanya ada 1 buah (`58:72`, itu pun terpotong dengan tinggi 534px). Dokumen `docs/04-design-brief.md` dan `docs/06-wireframe.md` mewajibkan pendekatan *mobile-first* 390px untuk seluruh layar publik. | **Tinggi** | Buat bingkai versi mobile (390px) untuk seluruh alur publik (Direktori, Detail, Wizard 1–3, Form, Konfirmasi, Lacak, Percakapan, dan Informasi). |
| **EV-02** | `07a-Dasar-Hukum-Desktop` (`72:2`, Node `72:31`) | **Integritas Hukum & Aturan** | Menampilkan teks *"Terverifikasi Jaringan Dokumentasi & Informasi Hukum (JDIH)"*. Hal ini melanggar Aturan Proyek Poin 4 & 14 serta Keputusan Final Butir 14 yang mewajibkan seluruh aturan hukum berlabel *"Sedang diverifikasi terhadap sumber resmi"* sebelum sidang UAT. | **Tinggi** | Ubah teks dan lencana pada node `72:31` menjadi: *"Sedang diverifikasi terhadap sumber resmi (JDIH)"*. |
| **EV-03** | `13-Admin-Kotak-Masuk-Desktop` (`69:71`, Node `69:142`) | **Privasi Data & Aturan Admin** | Header tabel memuat kolom *"Inisial Pemohon"*. Dokumen `docs/06-wireframe.md` (Baris 240) dan `00 Peta` (Node `19:162`) secara tegas menetapkan: *"Tabel daftar tiket kantor sendiri TANPA kolom nama, inisial, email, telepon, subjek, atau isi pesan."* | **Tinggi** | Hapus kolom "Inisial Pemohon" dari tabel antrean tiket admin. Ganti dengan kolom "Topik" atau "Kategori Skenario" sesuai rancangan Filament 5. |
| **EV-04** | `01-Beranda-Desktop` (`58:2`), `06-Panduan-Hasil-Desktop` (`63:2`), `08-Konsultasi-Form-Desktop` (`66:2`) | **Komponen Wajib Penafian** | Tidak ditemukan komponen formal *"Kotak Informasi Umum (Bukan Keputusan Klaim)"* dengan latar biru lembut (`#EFF6FF`), garis kiri tebal 4px (`#0B4F8A`), dan ikon informasi di bagian atas dokumen/hasil/form sebagaimana diwajibkan `docs/04-design-brief.md` Bagian 6. | **Tinggi** | Sisipkan blok `KotakInformasi` resmi berbunyi: *"Informasi Umum (Bukan Keputusan Klaim): Informasi di portal ini bersifat panduan awal..."* di bawah hero Beranda, di atas hasil dokumen Panduan, dan di atas formulir konsultasi. |
| **EV-05** | Seluruh Kanvas `41:137` (Node `58:147`, `58:158`, `58:169`, `63:28`, `63:30`, `63:186`, `63:190`, `65:111`, `66:106`, `66:193`, `70:95`) | **Anti "Desain AI" & Tipografi** | Ditemukan 13 teks yang menyematkan karakter emoji/simbol mentah (`✓`, `⚠`, `☰`) di dalam *string* teks (misal: *"Terverifikasi ✓"*, *"Belum Dikonfirmasi ⚠"*, *"☰ Menu"*). Melanggar aturan *"tidak ada emoji"* dan panduan ikon garis SVG independen. | **Sedang** | Hapus karakter `✓` dan `⚠` dari teks string. Ganti dengan komponen lencana (*Badge*) yang memisahkan ikon vektor SVG garis dengan teks label. |
| **EV-06** | `01-Beranda-Desktop` (`58:2`, Node `58:39`–`58:48`) | **Tata Letak & Anti "Desain AI"** | Tiga jalur utama Beranda belum menerapkan spesifikasi wireframe: 1 tombol utama ("Cari Kantor") dan 2 baris besar dengan tinggi minimal 56px (`min-h-[56px]`) untuk "Panduan Dokumen Santunan" dan "Kirim Konsultasi". Saat ini masih berupa kartu bertumpuk standar yang kaku. | **Sedang** | Tata ulang 2 jalur di bawah pencarian kantor menjadi baris kontainer penuh setinggi $\ge 56\text{px}$ dengan judul tebal, 1 baris deskripsi bantuan, dan tombol panah di ujung kanan. |
| **EV-07** | Seluruh Kanvas Layar (23 Layar) | **Struktur Komponen Teknis** | Jumlah komponen master (`COMPONENT`) dan varian (`COMPONENT_SET`) bernilai 0. Seluruh tombol, kartu kantor, header, footer, dan kolom input dibuat manual berulang kali sebagai *raw frame*, menyulitkan pemeliharaan dan berisiko inkonsisten. | **Sedang** | Konversi elemen berulang (Header, Footer, OfficeCard, Button, Badge, Alert) menjadi Master Component di halaman `01 Fondasi, Tokens & Komponen`. |
| **EV-08** | Layar Admin (`69:71`, `70:2`, `70:120`, `63:153`) dan Berita (`72:192`, `73:2`) | **Aksesibilitas (Ukuran Teks)** | Ditemukan ukuran teks 10px pada tabel admin (`69:146`), 11px pada tanggal berita (`72:208`), dan 12px–13px pada tombol aksi. Aturan aksesibilitas WCAG 2.2 menetapkan teks isi minimal 16px dan teks label/bantuan minimal 14px (badge minimal 12px). | **Sedang** | Tingkatkan ukuran teks tabel admin menjadi minimal 14px dan teks isi bacaan/berita menjadi 16px standar. |
| **EV-09** | Seluruh Layar (Total 116 Elemen Interaktif) | **Aksesibilitas (Touch Target)** | Terdata 116 elemen interaktif (tombol, tautan header/footer, input filter, tombol buka tiket, dan tombol aksi kartu) yang memiliki tinggi fisik di bawah 44px (berkisar antara 16px s.d. 42px), melanggar batas minimal area sentuh WCAG 2.2 SC 2.5.8 ($\ge 44\text{px} \times 44\text{px}$). | **Tinggi** | Bungkus elemen interaktif ke dalam kontainer *auto-layout* dengan padding vertikal memadai agar area klik minimal $44\text{px} \times 44\text{px}$. |
| **EV-10** | Layar Admin (`69:2`, `69:71`, `70:2`, `70:120`, `63:153`) | **Banner Penafian Admin** | Banner penafian di panel admin berbunyi *"Prototipe penelitian — Acuan visual antarmuka staf (Internal)"*, tidak menyertakan klausul *"Bukan situs resmi PT Jasa Raharja"* secara eksplisit seperti pada header publik. | **Rendah** | Samakan bunyi banner penafian di header admin agar konsisten: *"Prototipe penelitian — Panel internal staf akademik, bukan kanal resmi PT Jasa Raharja"*. |
| **EV-11** | Jarak Horizontal Antar-Bingkai (`73:2`, `73:88`, `73:152`) | **Kerapian Kanvas Figma** | Jarak horizontal (*gap X*) antara `07e-Kanal-Resmi` ke `07f-Privasi` dan dari `07f-Privasi` ke `07g-Penafian` hanya berjarak 80px (aturan proyek menetapkan jarak minimal antarframe adalah 120px). | **Rendah** | Geser posisi koordinat X frame `73:88` dan `73:152` agar jarak renggangnya minimal 120px–150px. |
| **EV-12** | Tipografi Layar | **Ketidaksesuaian Font Token** | Seluruh 23 layar menggunakan keluarga font `Public Sans` (`Public Sans Regular`, `Medium`, `Bold`), sedangkan dokumen `docs/04-design-brief.md` dan `docs/07-design-system.md` menetapkan kombinasi `Plus Jakarta Sans` (Judul) dan `Inter` (Teks Isi). | **Sedang** | Selaraskan tipografi ke `Plus Jakarta Sans` untuk judul (H1–H3) dan `Inter` untuk isi & formulir, atau perbarui dokumen spesifikasi bila `Public Sans` diputuskan sebagai pengganti resmi. |
| **EV-13** | Kontras Teks Sekunder/Muted | **Aksesibilitas (WCAG Kontras)** | Beberapa teks abu-abu keterangan (seperti `#94A3B8` di atas latar `#FFFFFF` atau `#F8FAFC`) memiliki rasio kontras terukur sekitar 2,8 : 1 s.d. 3,5 : 1, di bawah batas minimum 4,5 : 1 untuk teks berukuran reguler. | **Sedang** | Gelapkan warna teks sekunder ke token `text-secondary` (`#475569`, rasio kontras 7,2 : 1) agar lulus uji kontras WCAG 2.2 AA. |

---

## 2.1 Hasil Pemeriksaan Spesifik Aturan Konten & Integritas Desain

Berikut adalah rekapitulasi audit mandiri terhadap 7 poin kepatuhan ketat yang diinstruksikan:

1. **Kata Terlarang (*Forbidden Phrases*):**
   * **Hasil:** **LULUS 100% (BERSIH)**. Tidak ditemukan satupun frasa *"Anda berhak"*, *"pasti disetujui"*, *"pasti cair"*, *"gugur"*, atau *"ditolak selamanya"* di seluruh 23 layar kanvas. Kata *"keputusan klaim"* hanya muncul dalam konteks penafian resmi (*"Bukan Keputusan Klaim"*).
2. **Penandaan Data Simulasi `(contoh)`:**
   * **Hasil:** **LULUS SEBAGIAN (PERLU KONSISTENSI)**. Seluruh besaran nominal (misal `Rp50.000.000 (contoh)`), kode tiket (`KS-20261119-0821 (contoh)`), PIN (`839201 (contoh)`), tanggal, dan nama instansi telah bertanda `(contoh)`. Namun pada rincian alamat kantor cabang di `02-Direktori-Kantor` dan `03-Detail-Kantor`, beberapa baris alamat fisik masih tampak nyata tanpa embel-embel contoh sehingga perlu dipertegas seragam.
3. **Jumlah Keluarga Font (*Font Families*):**
   * **Hasil:** **LULUS BATAS JUMLAH ($\le 2$), TETAPI TIDAK SESUAI SPESIFIKASI TOKEN**. Ditemukan tepat 2 keluarga font di kanvas: `Public Sans` (Weight: Regular, Medium, Bold, SemiBold) dan `Inter` (Weight: Regular, Semi Bold). Meskipun memenuhi aturan $\le 2$ keluarga font, dokumen desain `docs/04-design-brief.md` menetapkan font judul adalah `Plus Jakarta Sans`.
4. **Kontras Pasangan Teks dan Latar:**
   * **Hasil:** **LULUS PADA TEKS UTAMA, GAGAL PADA TEKS SEKUNDER/MUTED**. Teks utama (`#0F172A`) di atas putih/kanvas menghasilkan rasio kontras sangat tinggi (>16:1, lulus AAA). Namun teks keterangan sekunder abu-abu terang (`#94A3B8` dan `#A0AEC0`) di area subjudul dan tabel admin hanya menghasilkan rasio kontras 2,8:1 s.d. 3,5:1 (gagal ambang batas WCAG 2.2 AA minimal 4,5:1).
5. **Pesan Galat Salah Kode & Salah PIN Identik (Anti-Enumerasi):**
   * **Hasil:** **LULUS 100%**. Pada layar pelacakan `10-Konsultasi-Lacak-Desktop` (`63:72`), teks pesan galat tertulis identik: *"Kombinasi kode tiket atau PIN tidak sesuai. Periksa kembali catatan Anda (contoh)."* Tidak ada pembedaan pesan antara kode tidak ditemukan vs PIN salah, sehingga prinsip keamanan anti-enumerasi terpenuhi penuh.
6. **Catatan Internal Tidak Muncul di Layar Penanya:**
   * **Hasil:** **LULUS 100%**. Catatan internal staf hanya muncul di panel admin `14-Admin-Detail-Tiket-Desktop` (`70:2`) dengan penanda `[🔒 CATATAN INTERNAL]`. Layar percakapan publik pemohon `11-Konsultasi-Percakapan-Desktop` (`66:163`) bersih dari catatan internal staf.
7. **Label Banner Prototipe Satu Baris:**
   * **Hasil:** **LULUS PADA LAYAR PUBLIK, PERLU PENYELARASAN PADA ADMIN**. Seluruh 18 layar publik memuat banner pita satu baris penuh berbunyi: *"Prototipe penelitian — Bukan situs resmi PT Jasa Raharja"* (dimensi 369px x 16px). Pada 5 layar admin, banner berbunyi *"Prototipe penelitian — Acuan visual antarmuka staf (Internal)"* dan perlu diselaraskan teks penafiannya.

---

## 2.2 Rincian Elemen Interaktif di Bawah Area Sentuh Minimal 44px (per Layar)

Audit area sentuh interaktif (WCAG 2.2 SC 2.5.8 Target Size Minimum $44\text{px} \times 44\text{px}$) dilakukan **hanya pada elemen yang memiliki pemicu aksi interaktif (*interactive prototype reactions*)**, bukan seluruh node teks statis:

| Nama Layar | Jumlah Elemen Interaktif < 44px | Daftar Elemen Interaktif Teridentifikasi (Tinggi Fisik Aktual) |
| :--- | :---: | :--- |
| **01-Beranda-Desktop** (`58:2`) | **7 Elemen** | Menu Header: Kantor Cabang (18px), Panduan Santunan (18px), Layanan Konsultasi (18px), Dasar Hukum (18px), FAQ (18px), Lacak Tiket (18px); Tombol Cari Kantor Hero (`58:33`, tinggi 40px). |
| **02-Direktori-Kantor-Desktop** (`58:105`) | **10 Elemen** | Filter Wilayah (`58:135`, 38px), Filter Kategori (`58:137`, 38px), Tombol Terapkan Filter (`58:139`, 38px); Tombol Kartu Kantor 1–3 (`58:151`, `58:162`, `58:173`, tinggi 36px); Tautan Menu Header (18px). |
| **03-Detail-Kantor-Desktop** (`58:199`) | **5 Elemen** | Tombol aksi cepat: Buka Rute (36px), Telepon (36px), Email (36px); Tautan Menu Header (18px). |
| **04-Panduan-Langkah1-Desktop** (`65:2`) | **6 Elemen** | Tautan Menu Header (18px); Tautan Footer (18px). *(Kartu opsi utama berukuran 48px, sudah lulus)*. |
| **05-Panduan-Langkah2-Desktop** (`65:85`) | **6 Elemen** | Tautan Menu Header (18px); Tautan Footer (18px). |
| **06-Panduan-Hasil-Desktop** (`63:2`) | **7 Elemen** | Tautan Menu Header (18px); Tombol Ulangi Panduan (36px); Tautan Footer (18px). |
| **08-Konsultasi-Form-Desktop** (`66:2`) | **8 Elemen** | Tautan Menu Header (18px); Kotak centang persetujuan PDP (`66:65`, area klik label 20px); Tautan Footer (18px). |
| **09-Konsultasi-Konfirmasi-Desktop** (`66:79`) | **7 Elemen** | Tautan Menu Header (18px); Tombol Salin PIN (`66:119`, 36px); Tautan Footer (18px). |
| **10-Konsultasi-Lacak-Desktop** (`63:72`) | **7 Elemen** | Tautan Menu Header (18px); Tombol Buka Tiket Konsultasi (`63:120`, 40px); Tautan Footer (18px). |
| **11-Konsultasi-Percakapan-Desktop** (`66:163`) | **7 Elemen** | Tautan Menu Header (18px); Tombol Kirim Tanggapan (`66:206`, 38px); Tautan Footer (18px). |
| **12-Admin-Login-Desktop** (`69:2`) | **2 Elemen** | Tombol `← Kembali ke Portal Publik` (`69:19`, 16px); Tombol `Masuk ke Panel Staf Cabang` (`69:45`, 42px). |
| **13-Admin-Kotak-Masuk-Desktop** (`69:71`) | **10 Elemen** | Navigasi Menu Admin (`69:91`–`69:95`, 18px); Tombol aksi `Buka Tiket` pada 5 baris antrean (`69:165`, `69:181`, `69:197`, `69:213`, `69:229`, tinggi 32px). |
| **14-Admin-Detail-Tiket-Desktop** (`70:2`) | **8 Elemen** | Navigasi Menu Admin (18px); Tombol `← Kembali ke Antrean` (`70:28`, 32px); Tombol `Kirim Tanggapan Resmi` (`70:69`, 38px); Tombol `+ Simpan Catatan Internal` (`70:71`, 38px). |
| **15-Admin-Dasbor-Desktop** (`70:120`) | **5 Elemen** | Navigasi Menu Admin (18px). |
| **16-Admin-Kantor-Desktop** (`63:153`) | **7 Elemen** | Navigasi Menu Admin (18px); Tombol `Simpan Perubahan` (`63:328`, 40px); Tombol `Batal / Kembalikan` (`63:330`, 40px). |
| **07a s.d. 07g Halaman Informasi** (7 Layar) | **14 Elemen** | Tautan Menu Header (18px) dan tautan footer navigasi (18px) pada masing-masing layar informasi kebijakan. |
| **TOTAL KESELURUHAN** | **116 Elemen** | **Seluruh 116 elemen interaktif tersebut memerlukan penambahan padding vertikal/area klik menjadi minimal 44px.** |

---

## 3. Daftar Layar dan Varian Kondisi Khusus (Perbandingan Peta vs Aktual)

Berdasarkan perbandingan antara Halaman `00 Peta` (Node `19:4` & `19:146`) dengan layar riil di `02 Desain Layar Hi-Fi (Fase 3)`:

### Tabel Cakupan Layar (Coverage Matrix)

| Kode Peta | Nama Layar Sesuai Sitemap | Desktop (1280px) | Mobile (390px) | Varian Kondisi Khusus Tergambar | Status Kelengkapan |
| :---: | :--- | :---: | :---: | :--- | :---: |
| **P-01** | Beranda (`/`) | **Ada** (`58:2`) | **Ada** (`58:72`) | Normal, Berita (Kosong Berita: Belum) | **Cukup** (Mobile perlu dirapikan) |
| **P-02** | Direktori Kantor (`/kantor`) | **Ada** (`58:105`) | ❌ **KURANG** | Normal, Filter (Kosong/Tanpa Hasil: Belum, Memuat: Belum) | ⚠️ **KURANG (Mobile & Varian Kosong)** |
| **P-03** | Detail Kantor (`/kantor/{slug}`) | **Ada** (`58:199`) | ❌ **KURANG** | Normal (Tanpa Jam: Teks saja, Tanpa Koordinat: Belum) | ⚠️ **KURANG (Mobile & Varian Peta Null)** |
| **W-01** | Wizard Langkah 1 (`/panduan-santunan`) | **Ada** (`65:2`) | ❌ **KURANG** | Normal (Galat Langkah Belum Dipilih: Belum) | ⚠️ **KURANG (Mobile & Galat)** |
| **W-02** | Wizard Langkah 2 (`/panduan-santunan`) | **Ada** (`65:85`) | ❌ **KURANG** | Normal (Varian "Saya Tidak Tahu" 2 Kolom: Belum) | ⚠️ **KURANG (Mobile & Varian Tidak Tahu)** |
| **W-03** | Wizard Langkah 3: Hasil | **Ada** (`63:2`) | ❌ **KURANG** | Normal, Checklist Dokumen | ⚠️ **KURANG (Mobile & Kotak Info Umum)** |
| **W-04** | Hasil Cetak Dokumen (Print A4 PDF) | ❌ **KURANG** | ❌ **KURANG** | Belum digambar sama sekali di kanvas Figma | ❌ **KURANG TOTAL** |
| **K-01** | Formulir Konsultasi (`/konsultasi`) | **Ada** (`66:2`) | ❌ **KURANG** | Normal, Peringatan NIK (Galat Validasi: Belum, Memuat: Belum) | ⚠️ **KURANG (Mobile & Varian Galat)** |
| **K-02** | Konfirmasi Kode Tiket & PIN (Tampil Sekali) | **Ada** (`66:79`) | ❌ **KURANG** | Normal, Peringatan Sekali Tampil | ⚠️ **KURANG (Mobile)** |
| **K-03** | Masuk Lacak Tiket (`/konsultasi/lacak`) | **Ada** (`63:72`) | ❌ **KURANG** | Normal, Teks Galat/Terkunci (Frame terpisah: Belum) | ⚠️ **KURANG (Mobile & Frame Varian)** |
| **K-04** | Percakapan & Penilaian Kepuasan | **Ada** (`66:163`) | ❌ **KURANG** | Normal (Tiket Ditutup: Belum, Tiket Dianonimkan: Belum) | ⚠️ **KURANG (Mobile & Varian Closed)** |
| **INF-1** | Dasar Hukum & Besaran (`/dasar-hukum`) | **Ada** (`72:2`) | ❌ **KURANG** | Tabel Normal (Mobile Kartu Bertumpuk: Belum) | ⚠️ **KURANG (Mobile)** |
| **INF-2** | Tanya Jawab (`/faq`) | **Ada** (`72:108`) | ❌ **KURANG** | Accordion Terbuka (State Tertutup & Tanpa Hasil: Belum) | ⚠️ **KURANG (Mobile & State Tertutup)** |
| **INF-3** | Kabar & Edukasi Berita (`/berita`) | **Ada** (`72:192`) | ❌ **KURANG** | Grid Kartu Normal (Varian Berita Kosong: Belum) | ⚠️ **KURANG (Mobile)** |
| **INF-4** | Detail Berita (`/berita/{slug}`) | **Ada** (`72:273`) | ❌ **KURANG** | Artikel Normal | ⚠️ **KURANG (Mobile)** |
| **INF-5** | Kanal Resmi Jasa Raharja (`/kanal-resmi`) | **Ada** (`73:2`) | ❌ **KURANG** | Daftar Kartu Kanal | ⚠️ **KURANG (Mobile)** |
| **INF-6** | Kebijakan Privasi (`/privasi`) | **Ada** (`73:88`) | ❌ **KURANG** | Dokumen Kebijakan PDP v1 | ⚠️ **KURANG (Mobile)** |
| **INF-7** | Penafian Penelitian (`/penafian`) | **Ada** (`73:152`) | ❌ **KURANG** | Dokumen Penafian Akademik | ⚠️ **KURANG (Mobile)** |
| **A-01** | Login Staf Admin (`/admin/login`) | **Ada** (`69:2`) | — | Form Email & Sandi (Layar Input OTP 2FA: Belum) | ⚠️ **KURANG (Varian 2FA)** |
| **A-02** | Kotak Masuk Tiket (`/admin/consultations`) | **Ada** (`69:71`) | — | Tabel Daftar (Varian Kosong: Belum, Filter Spam: Belum) | ⚠️ **KURANG (Varian Kosong)** |
| **A-03** | Detail Tiket Staf (`/admin/consultations/{id}`) | **Ada** (`70:2`) | — | Percakapan, Catatan Internal (Dialog Eskalasi: Belum) | ⚠️ **KURANG (Dialog Eskalasi Modal)** |
| **A-04** | Dasbor Statistik & SLA (`/admin`) | **Ada** (`70:120`) | — | Kartu Metrik Agregat (Varian Ekspor CSV: Belum) | **Lengkap (Tingkat Hi-Fi Desktop)** |
| **A-05** | Form Profil & Jam Kantor (`/admin/offices`) | **Ada** (`63:153`) | — | Form Data Kantor & Jam Operasional | **Lengkap (Tingkat Hi-Fi Desktop)** |

---

## 4. Hasil Penelusuran Alur Perjalanan Pengguna (User Flows)

### Alur A: Pencarian Kantor Cabang & Konsultasi Langsung
$$\text{Beranda} \xrightarrow{\text{Cari / Menu}} \text{Direktori Kantor} \xrightarrow{\text{Pilih Cabang}} \text{Detail Kantor} \xrightarrow{\text{"Konsultasi ke Kantor Ini"}} \text{Form Konsultasi (Kantor Terisi)}$$
* **Kondisi Aktual:** Berjalan lancar pada desktop. Tombol *"← Kembali ke Direktori Kantor Cabang"* telah tersedia pada `03-Detail-Kantor-Desktop`.
* **Kekurangan:** Tidak ada alur balik dari Form Konsultasi kembali ke Detail Kantor jika pengguna ingin membatalkan pemilihan kantor.

### Alur B: Wizard Panduan Syarat Santunan
$$\text{Beranda} \xrightarrow{\text{Mulai Panduan}} \text{Langkah 1 (Kondisi)} \xrightarrow{\text{Lanjut}} \text{Langkah 2 (Moda)} \xrightarrow{\text{Lanjut}} \text{Langkah 3 (Hasil \& Ceklis)} \xrightarrow{\text{Pintas Konsultasi}} \text{Form Konsultasi}$$
* **Kondisi Aktual:** Seluruh kartu pilihan pada Langkah 1 dan 2 telah terhubung maju, dan tombol aksi hasil pada Langkah 3 telah memiliki tombol *"Konsultasikan Berkas Ini"* serta *"← Cek Kantor Terdekat"*.
* **Kekurangan:** Opsi skenario *"Saya tidak tahu"* pada Langkah 2 belum memiliki visualisasi tabel perbandingan 2 rezim perlindungan secara berdampingan sebagaimana diamanatkan pada `docs/06-wireframe.md` (Baris 140–150). Layar cetak ringkasan PDF (W-04) belum ada.

### Alur C: Pengiriman Pertanyaan, Pelacakan Tiket, & Penilaian
$$\text{Form Konsultasi} \xrightarrow{\text{Kirim}} \text{Konfirmasi Kode+PIN} \xrightarrow{\text{Salin/Lanjut}} \text{Lacak Tiket} \xrightarrow{\text{Buka Tiket}} \text{Percakapan \& Rating} \xrightarrow{\text{Kirim Balasan / Selesai}}$$
* **Kondisi Aktual:** Siklus hidup tiket pemohon telah tersambung penuh dengan proteksi PIN sekali tampil.
* **Kekurangan:**
  - Varian tiket ditutup (*closed*) belum tergambar (saat ini hanya menampilkan percakapan aktif dengan kolom balasan terbuka).
  - Varian tiket dianonimkan (pesan bahwa data pribadi telah dimusnahkan setelah 12 bulan) belum ada.
  - Komponen formulir rating bintang 1–5 belum terpisah jelas dari kolom balasan teks.

### Alur Admin Staf (Panel Filament 5)
$$\text{Login Staf} \xrightarrow{\text{Autentikasi}} \text{Kotak Masuk} \xrightarrow{\text{Pilih Tiket}} \text{Detail Tiket (Kirim Balasan / Simpan Catatan)} \xrightarrow{\text{Dasbor / Pengaturan}}$$
* **Kondisi Aktual:** Navigasi bilah samping (*sidebar*) admin telah menghubungkan Kotak Masuk, Detail Tiket, Dasbor Statistik, dan Pengaturan Profil Kantor. Tombol kirim balasan resmi mengembalikan staf ke antrean kotak masuk.
* **Kekurangan:**
  - Fitur 2FA (TOTP) belum memiliki antarmuka layar pengisian kode autentikasi setelah memasukkan password.
  - Modal dialog konfirmasi untuk tindakan krusial (seperti *Eskalasi Tiket*, *Tutup Tiket*, atau *Tandai Spam*) belum digambar.

---

## 5. Analisis Desain, Anti "Desain AI", & Aksesibilitas

1. **Anti Pola "Desain AI":**
   - **Gradasi & Glassmorphism:** Kanvas bersih dari efek bayangan buram berlebihan (*glassmorphism*) atau gradasi neon. Tata letak menggunakan permukaan datar padat (*solid surface*) yang tenang.
   - **Perataan Teks:** Seluruh teks paragraf, judul, dan formulir telah menggunakan perataan kiri (*left-aligned*), menghindari kesalahan umum "semua teks di tengah".
   - **Karakter Emotikon:** Masih ditemukan 13 titik teks yang menggunakan karakter simbol Unicode mentah (`✓`, `⚠`) sebagai pengganti ikon profesional. Hal ini memberi kesan keluaran AI otomatis yang belum dirapikan.
2. **Kesesuaian Aksi Utama (One Primary Action per Screen):**
   - Sebagian besar layar mematuhi aturan satu tombol aksi utama berwarna primer (`brand-primary` `#0B4F8A`), dengan tombol sekunder menggunakan gaya *outline* atau *ghost*.
   - Pada Beranda, tombol *"Cari Kantor"* menjadi aksi utama, namun dua jalur alternatif di bawahnya belum berbentuk baris penuh $\ge 56\text{px}$ yang kontras.
3. **Kesesuaian Desain Sistem & Variabel:**
   - Variabel lokal (*Figma Variables*) untuk palet warna, spasi, dan radius telah terdefinisi sebanyak 61 variabel.
   - Namun, **ketiadaan komponen master** di halaman `01 Fondasi, Tokens & Komponen` merupakan kelemahan arsitektur desain yang paling mendasar pada file Figma ini.

---

## 6. Kekurangan Desain yang Belum Tergambar tetapi Dibutuhkan Proyek

1. **Layar Cetak A4 / PDF Dokumen Panduan (`W-04`):**
   Diperlukan bagi pemohon yang ingin mencetak daftar kelengkapan berkas fisik untuk dibawa ke rumah sakit, kantor polisi, atau kantor Jasa Raharja. Layar ini harus berlatar putih bersih, memuat penafian akademik di bagian atas, tanggal cetak, dan daftar centang dokumen.
2. **Layar Status Galat Sistem (Error 404 & 500):**
   Diperlukan antarmuka ramah yang menjelaskan bahwa halaman tidak ditemukan atau server sedang mengalami kendala, dengan tombol cepat kembali ke Beranda atau kontak pengaduan darurat.
3. **Dialog Konfirmasi Tindakan Berisiko Staf:**
   - Konfirmasi penutupan tiket (*Close ticket confirmation*).
   - Dialog eskalasi tiket antar-kantor cabang (pemilihan kantor tujuan dan alasan pemindahan).
   - Konfirmasi tindakan penandaan spam.
4. **Varian Tiket Selesai & Tiket Dianonimkan pada Sisi Pemohon:**
   Antarmuka saat tiket telah berstatus `closed` (kolom kirim tanggapan dinonaktifkan secara anggun dan muncul ucapan terima kasih) serta saat tiket berstatus dianonimkan (pemberitahuan bahwa data pribadi telah dibersihkan sesuai UU PDP).
5. **Layar / Modal Autentikasi Dua Langkah (2FA TOTP):**
   Layar input 6 digit kode autentikator setelah staf memasukkan email dan kata sandi di `/admin/login`.

---

## 7. Rekomendasi Urutan Perbaikan Prioritas

Berikut adalah urutan kerja terstruktur yang direkomendasikan untuk dieksekusi pada perbaikan desain berikutnya:

### Prioritas 1: Kepatuhan Aturan Hukum, Privasi, & Anti-AI (Kritis)
1. Perbaiki lencana pada `07a-Dasar-Hukum-Desktop` (`72:31`) dari *"Terverifikasi JDIH"* menjadi *"Sedang diverifikasi terhadap sumber resmi (JDIH)"*.
2. Hapus kolom *"Inisial Pemohon"* pada tabel antrean `13-Admin-Kotak-Masuk-Desktop` (`69:142`) untuk menjamin kepatuhan *zero personal data* pada daftar antrean.
3. Bersihkan 13 karakter simbol/emoji mentah (`✓`, `⚠`, `☰`) dan gantikan dengan komponen ikon garis vektor yang rapi.
4. Sematkan komponen resmi *"Kotak Informasi Umum (Bukan Keputusan Klaim)"* di Beranda, Hasil Panduan, dan Formulir Konsultasi.

### Prioritas 2: Aksesibilitas & Perbaikan Tipografi
1. Tingkatkan seluruh ukuran teks terkecil yang berukuran 10px–11px menjadi minimal 14px (label/tabel) dan 16px (isi bacaan).
2. Perbesar area sentuh interaktif seluruh tautan dan tombol menjadi minimal $44\text{px} \times 44\text{px}$.
3. Koreksi kontras warna teks sekunder yang masih berada di bawah rasio 4,5 : 1 menjadi abu-abu slate gelap (`#475569`).

### Prioritas 3: Kelengkapan Varian Khusus & Layar Cetak
1. Rancang varian cetak A4 hitam-putih (`W-04`) untuk hasil panduan santunan.
2. Rancang varian kosong (*empty states*) untuk pencarian kantor tanpa hasil, berita kosong, dan kotak masuk tiket tanpa antrean.
3. Rancang varian perbandingan 2 kolom untuk pilihan *"Saya tidak tahu"* pada Wizard Langkah 2.
4. Rancang varian modal input 2FA pada login admin staf.

### Prioritas 4: Rekonstruksi Komponen & Varian Mobile (390px)
1. Buat komponen master resmi (Header, Footer, Button, Input, OfficeCard, Badge, KotakInformasi) di halaman `01 Fondasi, Tokens & Komponen`.
2. Susun varian layar *mobile-first* (390px) untuk seluruh alur utama pengguna publik (minimal 10 layar utama).
3. Rapikan jarak antar-bingkai horizontal minimal 120px untuk seluruh layar kanvas.

---
> **Status Tahap A:** Selesai dievaluasi (Mode Hanya Baca, tanpa mengubah isi file Figma). Menunggu persetujuan pengguna sebelum melangkah ke Tahap B.
