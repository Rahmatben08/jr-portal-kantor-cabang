# Design Brief dan Arah Visual (`04-design-brief`)

| | |
| :--- | :--- |
| **Acuan Utama** | `docs/00-rancangan-sistem.md` (Versi 1.2), `docs/02-srs-user-story.md`, & `docs/03b-tahap2-desain-stitch-figma.md` |
| **Target Aksesibilitas** | WCAG 2.2 Level AA (Rasio Kontras Teks Biasa $\ge 4,5:1$, Teks Besar & Komponen UI $\ge 3,0:1$) |
| **Mode Merek** | Mode B (Identifikasi Subjek Penelitian dari `assets-mentah/merek/` dengan *fallback* otomatis ke *placeholder*) |

---

## 1. Kepribadian Visual (4 Kata Sifat Utama)

Pengguna utama portal ini bisa jadi adalah korban kecelakaan lalu lintas atau anggota keluarga yang baru saja mengalami musibah, sedang panik, cemas, atau berduka, serta mengakses situs melalui layar ponsel (HP) di rumah sakit atau kantor polisi. Oleh karena itu, desain antarmuka dirancang **untuk mengurangi beban kognitif (*cognitive load*)**, bukan untuk memamerkan efek visual.

1. **Tenang (*Calm*):**
   - *Alasan:* Menghindari warna mencolok berlebihan, animasi bergerak otomatis, atau tata letak padat yang memicu kecemasan. Ruang kosong (*whitespace*) yang lega memberi waktu bernapas bagi mata pembaca.
2. **Jelas (*Clear*):**
   - *Alasan:* Setiap layar hanya memiliki satu tujuan utama. Hirarki judul, tombol aksi, dan daftar persyaratan langsung dapat dipindai dalam waktu kurang dari 5 detik.
3. **Tepercaya (*Trustworthy*):**
   - *Alasan:* Setiap informasi aturan dan besaran santunan selalu berdampingan dengan dasar hukum, tanggal berlaku, tanggal verifikasi terakhir, serta penafian transparan bahwa portal ini merupakan prototipe penelitian informasi umum.
4. **Ramah & Empatik (*Empathetic*):**
   - *Alasan:* Menggunakan bahasa Indonesia sehari-hari yang santun dan membantu, serta menyediakan ukuran teks dan tombol sentuh yang nyaman bagi semua kelompok usia.

---

## 2. Arah Visual dan Aturan Merek (Mode B dengan Fallback)

- **Tingkat Keramaian Visual:** Rendah. Satu layar fokus pada satu alur kerja tanpa *sidebar* iklan, tanpa *pop-up*, dan tanpa *carousel* bergeser otomatis.
- **Gaya Ikon:** Ikon garis (*outline* / *duotone* sederhana, ketebalan `1.75px`–`2px`, keluarga Heroicons) yang selalu didampingi label teks (tidak pernah mengandalkan ikon saja untuk menyampaikan arti).
- **Aturan Logo & Foto Kantor (Mode B — Identifikasi Subjek Penelitian):**
  - Sesuai `config/branding.php` dan `.agents/rules/project-rules.md` (Poin 7), komponen Header memiliki satu slot logo yang membaca berkas dari `assets-mentah/merek/` **hanya apabila** berkas logo dan catatan sumber `assets-mentah/merek/sumber.md` tersedia.
  - Logo tidak boleh diubah proporsi, warna, maupun efeknya, serta diberi ruang kosong (*clear space*) minimal `8px` di sekelilingnya.
  - Apabila berkas logo belum tersedia di lingkungan lokal/CI, slot logo otomatis menampilkan *placeholder* netral bertuliskan **"Logo"** tanpa merusak tata letak.
  - **Dilarang keras** menggunakan foto kecelakaan, foto korban, atau ilustrasi dramatis. Bila foto gedung kantor cabang belum tersedia, tampilkan *placeholder* abu-abu netral dengan ikon gedung kantor.

---

## 3. Palet Warna dan Perhitungan Kontras (WCAG 2.2 AA)

Palet warna berikut dirancang bernuansa biru korporat yang tenang (*trustworthy blue*) dengan latar terang bersih. Seluruh pasangan teks dan latar telah dihitung rasio kontrasnya menggunakan rumus luminansi relatif WCAG 2.2 *(catatan: nilai HEX di bawah ini bersifat palet terukur dan dapat disesuaikan lebih lanjut bila diperlukan)*:

| Peran Semantik | Nama Token | Nilai HEX | Warna Pasangan (Teks / Latar) | Rasio Kontras Terukur | Status WCAG 2.2 AA |
| :--- | :--- | :---: | :--- | :---: | :---: |
| **Latar Halaman Utama** | `bg-canvas` | `#F8FAFC` | Teks Utama `#0F172A` | **16,9 : 1** | Lulus AAA ($\ge 4,5:1$) |
| **Permukaan Kartu / Kontainer** | `bg-surface` | `#FFFFFF` | Teks Utama `#0F172A` | **17,8 : 1** | Lulus AAA ($\ge 4,5:1$) |
| **Teks Utama (Isi & Judul)** | `text-primary` | `#0F172A` | di atas `#FFFFFF` / `#F8FAFC` | **16,9 – 17,8 : 1** | Lulus AAA ($\ge 4,5:1$) |
| **Teks Sekunder / Bantuan** | `text-secondary` | `#475569` | di atas `#FFFFFF` / `#F8FAFC` | **7,2 – 7,5 : 1** | Lulus AAA ($\ge 4,5:1$) |
| **Primer (Aksi Utama & Brand)** | `brand-primary` | `#0B4F8A` | Teks Putih `#FFFFFF` | **8,3 : 1** | Lulus AAA ($\ge 4,5:1$) |
| **Primer Hover / Aktif** | `brand-primary-hover` | `#083B66` | Teks Putih `#FFFFFF` | **11,4 : 1** | Lulus AAA ($\ge 4,5:1$) |
| **Aksen (Sorotan & Langkah Aktif)** | `brand-accent` | `#0284C7` | Teks Putih `#FFFFFF` (UI) / Latar `#E0F2FE` dengan teks `#075985` | **7,1 : 1** (`#075985` di `#E0F2FE`) | Lulus AA ($\ge 4,5:1$) |
| **Garis Batas (Border Input/Kartu)** | `border-default` | `#CBD5E1` / `#64748B` (Input) | Terhadap `#FFFFFF` | **4,8 : 1** (`#64748B` untuk batas input) | Lulus AA UI ($\ge 3,0:1$) |
| **Status Informasi (`KotakInformasi`)** | `status-info` | Latar `#EFF6FF`, Garis `#3B82F6` | Teks `#1E3A8A` | **9,6 : 1** | Lulus AAA ($\ge 4,5:1$) |
| **Status Peringatan (Belum Verifikasi / Nik)** | `status-warning` | Latar `#FFFBEB`, Garis `#D97706` | Teks `#78350F` | **8,9 : 1** | Lulus AAA ($\ge 4,5:1$) |
| **Status Bahaya / Galat / SLA Lewat** | `status-danger` | Latar `#FEF2F2`, Garis `#DC2626` | Teks `#991B1B` | **8,1 : 1** | Lulus AAA ($\ge 4,5:1$) |
| **Status Sukses (Selesai / Buka)** | `status-success` | Latar `#F0FDF4`, Garis `#16A34A` | Teks `#14532D` | **9,4 : 1** | Lulus AAA ($\ge 4,5:1$) |

---

## 4. Tipografi

Sesuai Keputusan Final Revisi Audit (20 November 2026), sistem antarmuka menggunakan **1 keluarga font tunggal** yaitu **`Public Sans`** untuk seluruh teks judul, antarmuka, teks isi, dan formulir (di-host sendiri dalam format `.woff2` dengan `font-display: swap` dan dukungan penuh karakter Bahasa Indonesia):
1. **Font Judul, Antarmuka, Teks Isi & Formulir:** `Public Sans` (Weights: `400 Regular`, `500 Medium`, `600 SemiBold`, `700 Bold`) — netral, tegas, sangat mudah dibaca pada berbagai ukuran layar ponsel dan desktop, serta mempermudah pemeliharaan aset web.
*(Untuk kode tiket dan PIN 6 digit digunakan font monospace sistem `JetBrains Mono` / `ui-monospace` agar setiap digit terpisah jelas).*

### Skala Ukuran Tipografi (Mobile 390px vs Desktop 1280px)

| Elemen | Ukuran Mobile (`390px`) | Ukuran Desktop (`1280px`) | Tinggi Baris (*Line Height*) | Ketebalan |
| :--- | :---: | :---: | :---: | :---: |
| `H1` (Judul Halaman Tunggal) | `24px` (`1.5rem`) | `32px` (`2rem`) | `1.3` | `700 Bold` |
| `H2` (Judul Bagian) | `20px` (`1.25rem`) | `24px` (`1.5rem`) | `1.35` | `600 SemiBold` |
| `H3` (Judul Kartu / Sub-bagian) | `18px` (`1.125rem`) | `20px` (`1.25rem`) | `1.4` | `600 SemiBold` |
| `Body` (Teks Isi & Input Form) | **`16px` (`1rem`)** *(Wajib minimal 16px)* | `16px` (`1rem`) | `1.6` | `400 Regular` |
| `Body Small` (Teks Bantuan / Meta) | `14px` (`0.875rem`) | `14px` (`0.875rem`) | `1.5` | `400 Regular` |
| `Badge / Label` | `12px` (`0.75rem`) | `13px` (`0.8125rem`) | `1.4` | `600 SemiBold` |

> **Aturan Penting:** Ukuran teks pada seluruh `<input>`, `<select>`, dan `<textarea>` wajib minimal `16px` (`1rem`) agar browser iOS/Android tidak melakukan *auto-zoom* yang mengejutkan saat pengguna mengetuk kolom formulir.

---

## 5. Tata Letak, Jarak, dan Area Sentuh

- **Wadah Konten (*Container*):** Lebar maksimum `1200px` untuk halaman direktori/beranda dan `768px` (lebar baca optimal 65–70 karakter per baris) untuk halaman bacaan, wizard panduan, serta formulir konsultasi.
- **Sistem Grid & Jarak:** Mengikuti skala kelipatan `4px` / `8px` (`4px`, `8px`, `12px`, `16px`, `24px`, `32px`, `48px`, `64px`). Padding tepi layar mobile minimal `16px` (`px-4`).
- **Radius Sudut (*Border Radius*):** `8px` (`rounded-lg`) untuk tombol dan input; `12px` (`rounded-xl`) untuk kartu dan kotak informasi.
- **Bayangan (*Box Shadow*):** Sangat tipis (`0 1px 2px 0 rgb(15 23 42 / 0.05)`), dengan penekanan batas kartu menggunakan garis `1px solid #CBD5E1` agar batas elemen tetap tegas di layar dengan kontras rendah.
- **Area Sentuh (*Touch Target*):** Seluruh tombol, tautan navigasi, kartu radio wizard, kotak centang dokumen, dan *accordion* FAQ wajib memiliki tinggi/lebar area sentuh minimal **`44px x 44px`** (disarankan `48px` untuk tombol utama).

---

## 6. Komponen Penafian ("Kotak Informasi Umum")

- **Tujuan Visual:** Terlihat jelas dan langsung terbaca tanpa terkesan mengancam atau menakut-nakuti pengguna.
- **Gaya:** Latar biru lembut (`#EFF6FF`), garis tepi kiri tebal `4px solid #0B4F8A`, ikon informasi (`i` dalam lingkaran) di sebelah kiri, dan teks berwarna `#1E3A8A` ukuran `14px`–`16px` (bukan huruf kecil/catatan kaki yang disembunyikan).
- **Lokasi Wajib Tampil:**
  1. Beranda (di bawah 3 jalur utama).
  2. Bagian **paling atas** Langkah 3 (Hasil) Wizard Panduan Santunan (sebelum daftar dokumen dan batas nominal).
  3. Bagian atas halaman `/dasar-hukum`.
  4. Bagian atas formulir `/konsultasi`.
  5. Bagian hasil cetak daftar dokumen (`@media print`).

---

## 7. Label "Prototipe penelitian"

- **Posisi:** Dipasang sebagai pita/lencana tetap (*top bar* atau berdampingan dengan judul di Header) serta di Footer pada seluruh halaman publik.
- **Gaya:** Lencana berlatar kuning/amber lembut (`#FFFBEB`), garis `#D97706`, teks `#78350F` (`600 SemiBold`), berbunyi:
  > **Prototipe penelitian** — Portal informasi akademik, bukan situs atau kanal klaim resmi PT Jasa Raharja.
- **Perilaku:** Selalu terlihat sejak halaman dimuat, tidak menutupi konten (*non-floating*), dan tidak dapat ditutup supaya status prototipe penelitian selalu transparan.

---

## 8. Penanganan Gambar Kantor yang Belum Tersedia

- Apabila kolom `photo_path` pada suatu kantor bernilai `null`, kartu kantor (`OfficeCard`) maupun halaman detail kantor menampilkan kotak *placeholder* berlatar `#F1F5F9` dengan ikon siluet gedung kantor (`#64748B`) dan label teks `"Foto kantor belum tersedia"` (dengan atribut `aria-hidden="true"` pada SVG dekoratif atau `alt` yang deskriptif bila berupa gambar).
