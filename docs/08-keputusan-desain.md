# Evaluasi Prototipe dan Keputusan Desain Final (`08-keputusan-desain`)

| | |
| :--- | :--- |
| **Acuan Utama** | `docs/04-design-brief.md`, `docs/06-wireframe.md`, `docs/07-design-system.md`, & `prototype/index.html` |
| **Tanggal Evaluasi** | 18 November 2026 |

---

## 1. Evaluasi Prototipe Visual terhadap Design Brief (5 Temuan & Perbaikan)

Sebelum menetapkan spesifikasi final untuk implementasi **Tahap 4**, prototipe statis pada `prototype/index.html` dievaluasi pada ukuran layar Mobile (`390px`) dan Desktop (`1280px`) terhadap prinsip ketenangan, keterbacaan, kontras, dan kejelasan penafian:

| No | Kelemahan Awal yang Ditemukan | Dampak bagi Pengguna (Korban/Keluarga) | Perbaikan yang Diterapkan pada Prototipe & Design System |
| :--- | :--- | :--- | :--- |
| **1** | **Posisi Kotak Informasi Umum (Penafian) pada Hasil Wizard:** Jika diletakkan di bawah daftar dokumen, pengguna di layar `390px` harus menggulir cukup jauh sebelum membaca bahwa angka nominal bersifat informatif. | Risiko pengguna mengira angka batas nominal maksimal adalah jumlah pasti yang akan diterima. | Memindahkan komponen `KotakInformasi` tepat di **bawah judul `H1`** dan **di atas** daftar dokumen serta kartu nominal pada layar Hasil Wizard. |
| **2** | **Kepadatan Tombol Aksi di Detail Kantor pada Layar `390px`:** Tiga tombol (`Konsultasi`, `Telepon`, `Rute`) dalam satu baris sempit membuat teks tombol terpotong dan tinggi area sentuh kurang nyaman. | Sulit ditekan dengan satu ibu jari saat pengguna sedang terburu-buru. | Mengatur `.action-bar` dengan `flex-wrap: wrap`, tinggi minimal `48px` untuk aksi utama (`Konsultasi ke Kantor Ini`), dan lebar penuh pada layar sempit. |
| **3** | **Kontras Garis Batas (`border`) Kolom Pencarian:** Garis batas abu-abu muda (`#E2E8F0`) pada input pencarian di atas latar putih kurang terlihat jelas di layar ponsel dengan kecerahan tinggi di luar ruangan. | Pengguna lambat mengenali kotak input pencarian kantor. | Menaikkan warna garis batas seluruh elemen input menjadi `--color-border-strong: #64748B` (rasio kontras **4,8 : 1** terhadap `#FFFFFF`, melampaui syarat WCAG 2.2 AA `3,0 : 1` untuk komponen UI). |
| **4** | **Pembeda Dokumen "Wajib" vs "Bersyarat":** Jika hanya dibedakan melalui warna lencana, pengguna dengan gangguan penglihatan warna sulit membedakan dokumen utama dan dokumen kondisi khusus. | Kebingungan saat menyiapkan berkas awal. | Menambahkan label teks eksplisit `"Wajib"` dan `"Bersyarat (Bila Ada)"` disertai penjelasan kondisi tepat di bawah nama dokumen. |
| **5** | **Kejelasan Status Aturan yang Belum Diverifikasi Primer:** Penanda verifikasi yang terlalu kecil mudah terlewat. | Pengguna tidak menyadari bahwa suatu pasal masih menunggu pencocokan teks primer JDIH. | Menggunakan komponen lencana `.badge-warning` (`#FFFBEB` dengan garis `#D97706` dan teks `#78350F`, kontras **8,9 : 1**) bertuliskan `"Informasi sedang diverifikasi terhadap sumber resmi"`. |

---

## 2. Keputusan Desain Final untuk Tahap 4 (Portal Publik) & Tahap 6 (Admin)

1. **Palet Warna Terkunci di `@theme` Tailwind CSS 4:**
   - Menggunakan warna primer `#0B4F8A` (kontras `8,3:1` dengan teks putih), latar halaman `#F8FAFC`, permukaan kartu `#FFFFFF`, dan teks utama `#0F172A` (kontras `17,8:1`).
2. **Hierarki Satu Tujuan Utama per Layar:**
   - **Beranda:** Fokus pada pencarian kantor cepat dan 3 kartu jalur utama (`Cari Kantor`, `Panduan Santunan`, `Kirim Konsultasi`) tanpa gambar *hero* dekoratif besar yang mendorong konten ke bawah lipatan layar (*below the fold*).
   - **Detail Kantor:** Menampilkan status verifikasi dan 3 tombol tindakan langsung di bagian atas, serta menyembunyikan peta/jam layanan secara anggun apabila datanya masih `null`.
   - **Wizard Panduan Santunan:** Menyimpan *state* langkah di URL, menempatkan penafian di bagian paling atas hasil, dan mendukung pencetakan bersih melalui `@media print`.
3. **Slot Identitas Mode B (`config/branding.php`):**
   - Komponen Header menyediakan satu slot logo fleksibel yang merender logo identifikasi subjek penelitian dari `assets-mentah/merek/` (jika berkas dan `sumber.md` tersedia) atau otomatis menampilkan kotak *placeholder* `"LOGO"` bila belum tersedia, selalu didampingi pita **"Prototipe penelitian"** di puncak halaman.
