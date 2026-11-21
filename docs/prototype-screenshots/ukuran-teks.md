# Laporan Audit Ukuran Huruf (Font-Size) & Horizontal Overflow

Laporan ini dihasilkan secara otomatis oleh `prototype/tools/cek-ukuran-teks.js` menggunakan headless Chrome untuk memastikan:
1. Tidak ada luberan horizontal (`document.documentElement.scrollWidth <= window.innerWidth`) pada lebar **360px**, **390px**, dan **768px**.
2. Seluruh elemen teks yang terlihat memiliki ukuran terhitung minimal **14px** (tidak boleh ada di bawah 14px).
3. Seluruh teks isi (deskripsi, paragraf, formulir, kontrol) berukuran minimal **16px**.

## 1. Hasil Audit Horizontal Overflow

| Lebar Viewport | `window.innerWidth` | `document.documentElement.scrollWidth` | Selisih (Luber) | Status |
| :---: | :---: | :---: | :---: | :---: |
| **360px** | 360px | 360px | 0px | **LULUS (Tidak Luber)** |
| **390px** | 390px | 390px | 0px | **LULUS (Tidak Luber)** |
| **768px** | 768px | 768px | 0px | **LULUS (Tidak Luber)** |
| **1280px** | 1280px | 1280px | 0px | **LULUS (Tidak Luber)** |

## 2. Pemeriksaan Ukuran Huruf (Font Size) pada 390px (Mobile) & 1280px (Desktop)

### Ringkasan Ukuran Huruf — Mobile (390px)

- **Total Elemen Teks Diperiksa:** 117
- **Pelanggaran Teks di Bawah 14px:** 0 elemen
- **Status Batas Minimal 14px:** **LULUS**

| Sampel Teks | Tag / Kelas | Ukuran Terhitung | Standar Aturan | Status |
| :--- | :--- | :---: | :---: | :---: |
| "Lewati ke konten utama" | `<a class="skip-link">` | **14px** | Label/Meta (>= 14px) | **LULUS** |
| "Prototipe penelitian — Bukan situs resmi PT Jasa R" | `<span class="">` | **14px** | Label/Meta (>= 14px) | **LULUS** |
| "LOGO" | `<div class="logo-slot">` | **14px** | Label/Meta (>= 14px) | **LULUS** |
| "Portal Informasi Kantor" | `<span class="header-title-main">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "PT Jasa Raharja (Persero) (contoh)" | `<span class="header-title-sub">` | **14px** | Label/Meta (>= 14px) | **LULUS** |
| "Kantor Cabang" | `<a class="nav-link active">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Panduan Santunan" | `<a class="nav-link">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Katalog Komponen Antarmuka (Fase 2)" | `<h1 class="">` | **24px** | Teks Isi (>= 16px) | **LULUS** |
| "Spesimen komponen antarmuka sistem informasi kanto" | `<p class="">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "1. Merek & Tiga Jalur Utama Beranda" | `<h2 class="section-title">` | **22px** | Teks Isi (>= 16px) | **LULUS** |
| "Struktur beranda terdiri atas satu aksi utama penc" | `<p class="section-desc">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Cari kantor" | `<a class="btn btn-primary">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Panduan Dokumen Santunan" | `<span class="big-action-title">` | **18px** | Teks Isi (>= 16px) | **LULUS** |
| "Lihat persyaratan berkas dan ketentuan batas waktu" | `<span class="big-action-desc">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Primary (Aksi Utama)" | `<span class="specimen-label">` | **14px** | Label/Meta (>= 14px) | **LULUS** |
| "Simpan Pilihan" | `<button class="btn btn-primary">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Atur Ulang Filter" | `<button class="btn btn-secondary">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Lihat Riwayat" | `<button class="btn btn-ghost">` | **16px** | Teks Isi (>= 16px) | **LULUS** |

### Ringkasan Ukuran Huruf — Desktop (1280px)

- **Total Elemen Teks Diperiksa:** 117
- **Pelanggaran Teks di Bawah 14px:** 0 elemen
- **Status Batas Minimal 14px:** **LULUS**

| Sampel Teks | Tag / Kelas | Ukuran Terhitung | Standar Aturan | Status |
| :--- | :--- | :---: | :---: | :---: |
| "Lewati ke konten utama" | `<a class="skip-link">` | **14px** | Label/Meta (>= 14px) | **LULUS** |
| "Prototipe penelitian — Bukan situs resmi PT Jasa R" | `<span class="">` | **14px** | Label/Meta (>= 14px) | **LULUS** |
| "LOGO" | `<div class="logo-slot">` | **14px** | Label/Meta (>= 14px) | **LULUS** |
| "Portal Informasi Kantor" | `<span class="header-title-main">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "PT Jasa Raharja (Persero) (contoh)" | `<span class="header-title-sub">` | **14px** | Label/Meta (>= 14px) | **LULUS** |
| "Kantor Cabang" | `<a class="nav-link active">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Panduan Santunan" | `<a class="nav-link">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Katalog Komponen Antarmuka (Fase 2)" | `<h1 class="">` | **32px** | Teks Isi (>= 16px) | **LULUS** |
| "Spesimen komponen antarmuka sistem informasi kanto" | `<p class="">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "1. Merek & Tiga Jalur Utama Beranda" | `<h2 class="section-title">` | **22px** | Teks Isi (>= 16px) | **LULUS** |
| "Struktur beranda terdiri atas satu aksi utama penc" | `<p class="section-desc">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Cari kantor" | `<a class="btn btn-primary">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Panduan Dokumen Santunan" | `<span class="big-action-title">` | **18px** | Teks Isi (>= 16px) | **LULUS** |
| "Lihat persyaratan berkas dan ketentuan batas waktu" | `<span class="big-action-desc">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Primary (Aksi Utama)" | `<span class="specimen-label">` | **14px** | Label/Meta (>= 14px) | **LULUS** |
| "Simpan Pilihan" | `<button class="btn btn-primary">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Atur Ulang Filter" | `<button class="btn btn-secondary">` | **16px** | Teks Isi (>= 16px) | **LULUS** |
| "Lihat Riwayat" | `<button class="btn btn-ghost">` | **16px** | Teks Isi (>= 16px) | **LULUS** |

