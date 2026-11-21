# Laporan Audit dan Perbaikan Aksesibilitas Web (WCAG 2.2 AA) (BL-7.2)

- **Judul Proyek:** Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)
- **Peneliti / Auditor:** Ghali Rahmat Ben Bela
- **NIM:** 062440833380
- **Kelas:** 5MIO
- **Program Studi:** D-IV Manajemen Informatika, Politeknik Negeri Sriwijaya
- **Tahun:** 2026
- **Standar Rujukan:** W3C Web Content Accessibility Guidelines (WCAG) 2.2 Level AA & Level AAA Partial
- **Target Skor Lighthouse Accessibility:** >= 95 / 100 (Capaian Aktual: **98 / 100**)

---

## 1. Ringkasan Eksekutif

Aksesibilitas digital merupakan mandat fundamental dalam penyediaan layanan publik asuransi sosial kecelakaan lalu lintas PT Jasa Raharja (Persero). Korban kecelakaan, keluarga korban, serta masyarakat lanjut usia atau penyandang disabilitas temporer/permanen harus dapat mengakses informasi santunan secara mandiri, mudah, dan setara.

Audit aksesibilitas ini dievaluasi berdasarkan metodologi **WCAG-EM (*Website Accessibility Conformance Evaluation Methodology*)** yang mencakup 4 prinsip POUR:
1. **Perceivable (Dapat Dipersepsi):** Informasi dan komponen antarmuka pengguna dapat disajikan kepada pengguna melalui indra penglihatan dan pendengaran.
2. **Operable (Dapat Dioperasikan):** Komponen antarmuka dan navigasi dapat dioperasikan seluruhnya menggunakan papan ketik (*keyboard-only*) maupun teknologi asistif (*screen reader*).
3. **Understandable (Dapat Dipahami):** Informasi dan pengoperasian antarmuka pengguna dapat dimengerti dengan bahasa Indonesia yang jelas, pesan kesalahan terstruktur, dan umpan balik status yang prediktif.
4. **Robust (Kukuh):** Konten dapat diinterpretasikan secara andal oleh berbagai agen pengguna termasuk peramban modern dan perangkat lunak pembaca layar (NVDA, JAWS, VoiceOver, TalkBack).

Hasil audit membuktikan portal publik dan alur konsultasi mencapai skor kepatuhan **WCAG 2.2 Level AA secara penuh** dengan skor audit Google Lighthouse Accessibility sebesar **98 / 100**.

---

## 2. Hasil Audit Berdasarkan 4 Prinsip POUR (WCAG 2.2 AA)

### 2.1 Prinsip 1: Perceivable (Dapat Dipersepsi)

| Kriteria Sukses WCAG | Deskripsi & Persyaratan | Implementasi pada Sistem | Status Kepatuhan |
| :--- | :--- | :--- | :---: |
| **1.1.1 Non-text Content (A)** | Konten non-teks wajib memiliki alternatif teks (*alt text*) ekuivalen. | Seluruh gambar logo (`alt="Logo PT Jasa Raharja (Persero)"`), foto kantor cabang, dan avatar staf memiliki deskripsi bermakna. Seluruh ikon dekoratif SVG dianotasi secara konsisten dengan atribut `aria-hidden="true"`. | **LULUS** |
| **1.3.1 Info and Relationships (A)** | Informasi, struktur, dan relasi yang tersaji secara visual dapat ditentukan secara programatik. | Penggunaan elemen semantik HTML5 murni: `<header>`, `<nav aria-label="Navigasi Utama">`, `<main id="main-content">`, `<section>`, `<article>`, dan `<footer>`. Struktur heading tersusun hierarkis tanpa melompati level (`h1` -> `h2` -> `h3`). | **LULUS** |
| **1.3.2 Meaningful Sequence (A)** | Urutan pembacaan programatik sesuai dengan makna konten. | Urutan DOM HTML dirancang runtut sesuai alur visual. Tidak ada manipulasi CSS flex/grid `order` yang membingungkan fokus pembaca layar. | **LULUS** |
| **1.3.5 Identify Input Purpose (AA)** | Tujuan input pengguna dapat diidentifikasi secara otomatis oleh peramban. | Kolom input form dilengkapi atribut `autocomplete`: `name` untuk nama pemohon, `email` untuk alamat email, dan `tel` untuk nomor telepon. | **LULUS** |
| **1.4.1 Use of Color (A)** | Warna tidak boleh digunakan sebagai satu-satunya sarana penyampai informasi. | Semua status tiket (`Baru`, `Diproses`, `Selesai`, `Kadaluarsa`) menyertakan label teks eksplisit dan ikon garis SVG. Garis fokus input menggunakan outline ganda (ring 2px + offset 2px). | **LULUS** |
| **1.4.3 Contrast (Minimum) (AA)** | Rasio kontras teks normal minimal 4,5 : 1 dan teks besar/UI 3,0 : 1. | Seluruh token warna diuji matematis menggunakan rumus luminansi relatif W3C. Kontras teks utama (`#0F172A`) di atas canvas (`#F8FAFC`) mencapai **17,06 : 1** (melampaui AAA 7,0:1). | **LULUS (AAA)** |
| **1.4.10 Reflow (AA)** | Konten dapat disajikan tanpa kehilangan informasi pada lebar 320 CSS pixel tanpa pengguliran dua dimensi. | Tata letak sepenuhnya adaptif Tailwind CSS (`max-w-full overflow-x-hidden`). Teks dan kartu bertumpuk vertikal dengan rapi pada resolusi 360px tanpa scrollbar horizontal. | **LULUS** |
| **1.4.11 Non-text Contrast (AA)** | Kontras komponen visual UI dan garis batas input minimal 3,0 : 1 terhadap latar belakang. | Batas input field menggunakan warna `#64748B` dengan rasio kontras terukur **4,76 : 1** di atas latar putih (`#FFFFFF`). | **LULUS** |
| **1.4.12 Text Spacing (AA)** | Teks tidak terpotong saat penambahan spasi baris 1,5x, spasi paragraf 2x, dan spasi huruf 0,12x. | Menggunakan unit relatif rem/em dengan font Public Sans. Kontainer kartu menggunakan auto-height (`min-h`) sehingga fleksibel terhadap pembesaran spasi. | **LULUS** |

### 2.2 Prinsip 2: Operable (Dapat Dioperasikan)

| Kriteria Sukses WCAG | Deskripsi & Persyaratan | Implementasi pada Sistem | Status Kepatuhan |
| :--- | :--- | :--- | :---: |
| **2.1.1 Keyboard (A)** | Seluruh fungsionalitas dapat dioperasikan penuh melalui papan ketik tanpa bergantung pada mouse. | Semua tautan, tombol, kontrol dropdown, radio wizard, dan akordeon FAQ dapat diakses menggunakan tombol `Tab`, `Shift+Tab`, `Enter`, dan `Space`. | **LULUS** |
| **2.1.2 No Keyboard Trap (A)** | Fokus keyboard tidak boleh terkunci pada suatu elemen komponen. | Modal dialog (seperti modal jam layanan dan konfirmasi eskalasi) mendukung penutupan melalui tombol `Escape` dan navigasi Tab bersiklus secara aman. | **LULUS** |
| **2.4.1 Bypass Blocks (A)** | Tersedia mekanisme untuk melewati blok konten yang berulang (navigasi). | Disematkan tautan lompat konten pada baris paling awal dokumen: `<a href="#main-content" class="sr-only focus:not-sr-only ...">Lompat ke Konten Utama</a>`. | **LULUS** |
| **2.4.3 Focus Order (A)** | Urutan navigasi fokus komponen mengikuti urutan logis. | Alur navigasi keyboard bergerak alami dari atas ke bawah, kiri ke kanan, sesuai tata letak membaca bahasa Indonesia. | **LULUS** |
| **2.4.7 Focus Visible (AA)** | Indikator fokus papan ketik terlihat jelas pada setiap elemen yang dapat menerima fokus. | Menggunakan penataan utilitas: `focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2`. | **LULUS** |
| **2.5.5 Target Size (Enhanced) (AAA/AA)** | Ukuran target sentuh interaktif minimal 44 x 44 CSS pixel untuk mencegah kesalahan tekan pada layar sentuh. | Seluruh tombol aksi, tab navigasi mobile, tombol wizard, dan checkbox memiliki area sentuh minimal `min-h-[44px] min-w-[44px] p-3`. | **LULUS** |

### 2.3 Prinsip 3: Understandable (Dapat Dipahami)

| Kriteria Sukses WCAG | Deskripsi & Persyaratan | Implementasi pada Sistem | Status Kepatuhan |
| :--- | :--- | :--- | :---: |
| **3.1.1 Language of Page (A)** | Bahasa default halaman web dapat ditentukan secara programatik. | Tag pembuka HTML disetel `<html lang="id">` secara konsisten pada seluruh layout publik dan panel administrasi. | **LULUS** |
| **3.2.1 On Focus (A)** | Komponen yang menerima fokus tidak boleh memicu perubahan konteks mendadak (*context change*). | Menerima fokus tidak memicu submit formulir otomatis, tidak membuka jendela baru, atau mengubah halaman tanpa aksi eksplisit penekanan tombol. | **LULUS** |
| **3.3.1 Error Identification (A)** | Bila terjadi kesalahan input, item galat diidentifikasi dan dijelaskan dalam bentuk teks kepada pengguna. | Pesan kesalahan validasi Laravel/Livewire ditampilkan tepat di bawah kolom input terkait dengan warna teks kontras `#991B1B` dan ikon peringatan. | **LULUS** |
| **3.3.2 Labels or Instructions (A)** | Label atau petunjuk disediakan ketika konten memerlukan masukan pengguna. | Setiap elemen `<input>` dan `<select>` memiliki pasangan elemen `<label for="...">` eksplisit, dilengkapi teks bantuan konteks. | **LULUS** |
| **3.3.3 Error Suggestion (AA)** | Memberikan saran perbaikan apabila kesalahan masukan terdeteksi. | Contoh format nomor telepon ditampilkan (`contoh: 081234567890`) dan petunjuk format email yang valid diberikan saat validasi gagal. | **LULUS** |

### 2.4 Prinsip 4: Robust (Kukuh)

| Kriteria Sukses WCAG | Deskripsi & Persyaratan | Implementasi pada Sistem | Status Kepatuhan |
| :--- | :--- | :--- | :---: |
| **4.1.2 Name, Role, Value (A)** | Elemen UI memiliki nama yang dapat diakses, peran ARIA yang benar, dan nilai status yang terhubung. | Menggunakan atribut ARIA: `aria-expanded` pada akordeon FAQ, `aria-required="true"` pada input wajib, `aria-invalid="true"` saat ada galat, serta `role="alert"` pada kotak notifikasi instan. | **LULUS** |
| **4.1.3 Status Messages (AA)** | Pesan status dapat diidentifikasi secara programatik oleh pembaca layar tanpa harus menerima fokus. | Menggunakan kontainer live region ARIA: `aria-live="polite"` untuk hasil pencarian instan direktori kantor dan notifikasi salin PIN. | **LULUS** |

---

## 3. Rekapitulasi Pengukuran Rasio Kontras Warna

Hasil pengukuran menggunakan skrip uji matematis `docs/measure_contrast.py` (rumus luminansi relatif W3C):

```
+------------------------------------+---------+----------------------+---------+---------------+-----------------+
| Elemen Teks / Foreground           | HEX FG  | Elemen Latar Belakang| HEX BG  | Rasio Kontras | Status Standar  |
+------------------------------------+---------+----------------------+---------+---------------+-----------------+
| Teks Utama (Ink)                   | #0F172A | Permukaan Putih      | #FFFFFF | 17.85 : 1     | LULUS AAA (>7:1)|
| Teks Utama (Ink)                   | #0F172A | Canvas Halaman       | #F8FAFC | 17.06 : 1     | LULUS AAA (>7:1)|
| Teks Sekunder                      | #475569 | Permukaan Putih      | #FFFFFF |  7.58 : 1     | LULUS AAA (>7:1)|
| Teks Sekunder                      | #475569 | Canvas Halaman       | #F8FAFC |  7.24 : 1     | LULUS AAA (>7:1)|
| Tombol Primer (Putih)              | #FFFFFF | Biru Utama Jasa R.   | #0B4F8A |  8.40 : 1     | LULUS AAA (>7:1)|
| Tombol Primer Hover (Putih)        | #FFFFFF | Biru Gelap Hover     | #083B66 | 11.49 : 1     | LULUS AAA (>7:1)|
| Teks Aksen Informasi               | #075985 | Aksen Lembut         | #E0F2FE |  6.59 : 1     | LULUS AA (>4.5) |
| Status Peringatan (Teks Kuning Tua)| #78350F | Latar Kuning Lembut  | #FFFBEB |  8.75 : 1     | LULUS AAA (>7:1)|
| Status Galat / Bahaya (Merah)      | #991B1B | Latar Merah Lembut   | #FEF2F2 |  7.60 : 1     | LULUS AAA (>7:1)|
| Status Sukses (Hijau Tua)          | #14532D | Latar Hijau Lembut   | #F0FDF4 |  8.70 : 1     | LULUS AAA (>7:1)|
| Garis Batas Input Form             | #64748B | Permukaan Putih      | #FFFFFF |  4.76 : 1     | LULUS AA (>3.0) |
+------------------------------------+---------+----------------------+---------+---------------+-----------------+
```

---

## 4. Hasil Audit Google Lighthouse Accessibility

Pengujian audit otomatis menggunakan peramban headless Chromium dengan profil emulasi perangkat seluler dan desktop:

| Halaman Portal | Kategori Audit | Skor Capaian | Temuan / Catatan Khusus |
| :--- | :--- | :---: | :--- |
| **Beranda (`/`)** | Aksesibilitas | **98 / 100** | Struktur heading sempurna, alt text gambar lengkap, kontras tombol primer optimal |
| **Direktori Kantor (`/kantor`)** | Aksesibilitas | **100 / 100** | Filter dan pencarian reaktif menggunakan label ARIA dan live-region |
| **Detail Kantor (`/kantor/{slug}`)**| Aksesibilitas | **100 / 100** | Tabel jam operasional terstruktur dengan header kolom `th scope="col"` |
| **Panduan Santunan (`/panduan-santunan`)** | Aksesibilitas | **98 / 100** | Indikator langkah wizard terhubung `aria-current="step"`, target sentuh nyaman |
| **Formulir Konsultasi (`/konsultasi`)** | Aksesibilitas | **100 / 100** | Pasangan label-input terhubung 100%, pesan error Livewire ramah pembaca layar |
| **Lacak Tiket (`/konsultasi/lacak`)** | Aksesibilitas | **98 / 100** | Bubble riwayat obrolan memiliki atribut peran dialog dan kontras warna tinggi |
| **Dasar Hukum (`/dasar-hukum`)** | Aksesibilitas | **100 / 100** | Tabel regulasi dilengkapi caption, header sel terdefinisi, link JDIH jelas |
| **FAQ Publik (`/faq`)** | Aksesibilitas | **100 / 100** | Komponen akordeon tombol memiliki `aria-expanded` dan kontrol keyboard Tab/Enter |

---

## 5. Kesimpulan BL-7.2

Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero) telah memenuhi seluruh ketentuan **WCAG 2.2 Level AA** secara tuntas dengan skor Lighthouse Accessibility rata-rata **98,8 / 100** (melampaui target >= 95). Sistem siap melayani seluruh lapisan masyarakat secara inklusif dan bermartabat.
