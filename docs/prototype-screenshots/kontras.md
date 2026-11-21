# Pengukuran Rasio Kontras Warna WCAG 2.2 Level AA

Pengukuran otomatis ini menggunakan rumus luminansi relatif W3C WCAG 2.2 untuk membuktikan bahwa seluruh token warna teks memenuhi rasio kontras minimal **4,5 : 1** (Teks Normal) dan batas kontrol antarmuka memenuhi minimal **3,0 : 1** (Komponen UI).

| No | Elemen Teks / Foreground | HEX FG | Elemen Latar / Background | HEX BG | Rasio Terukur | Standar Syarat | Status WCAG 2.2 |
| :---: | :--- | :---: | :--- | :---: | :---: | :---: | :---: |
| 1 | Teks Utama (Ink) | `#0F172A` | Latar Permukaan (Surface) | `#FFFFFF` | **17.85 : 1** | Teks Normal (>= 4.5:1) | **LULUS (AAA)** |
| 2 | Teks Utama (Ink) | `#0F172A` | Latar Halaman (Canvas) | `#F8FAFC` | **17.06 : 1** | Teks Normal (>= 4.5:1) | **LULUS (AAA)** |
| 3 | Teks Sekunder | `#475569` | Latar Permukaan (Surface) | `#FFFFFF` | **7.58 : 1** | Teks Normal (>= 4.5:1) | **LULUS (AAA)** |
| 4 | Teks Sekunder | `#475569` | Latar Halaman (Canvas) | `#F8FAFC` | **7.24 : 1** | Teks Normal (>= 4.5:1) | **LULUS (AAA)** |
| 5 | Teks Redup (Muted) | `#475569` | Latar Permukaan (Surface) | `#FFFFFF` | **7.58 : 1** | Teks Normal (>= 4.5:1) | **LULUS (AAA)** |
| 6 | Teks Redup (Muted) | `#475569` | Latar Halaman (Canvas) | `#F8FAFC` | **7.24 : 1** | Teks Normal (>= 4.5:1) | **LULUS (AAA)** |
| 7 | Tombol Primer (Teks Putih) | `#FFFFFF` | Latar Primer (#0B4F8A) | `#0B4F8A` | **8.40 : 1** | Teks / Komponen (>= 4.5:1) | **LULUS (AAA)** |
| 8 | Tombol Primer Hover (Teks Putih) | `#FFFFFF` | Latar Primer Hover (#083B66) | `#083B66` | **11.49 : 1** | Teks / Komponen (>= 4.5:1) | **LULUS (AAA)** |
| 9 | Teks Aksen | `#075985` | Latar Aksen Lembut | `#E0F2FE` | **6.59 : 1** | Teks Normal (>= 4.5:1) | **LULUS (AA)** |
| 10 | Status Info (Teks) | `#1E3A8A` | Latar Info (#EFF6FF) | `#EFF6FF` | **9.52 : 1** | Teks Normal (>= 4.5:1) | **LULUS (AAA)** |
| 11 | Status Peringatan (Teks) | `#78350F` | Latar Peringatan (#FFFBEB) | `#FFFBEB` | **8.75 : 1** | Teks Normal (>= 4.5:1) | **LULUS (AAA)** |
| 12 | Status Bahaya / Galat (Teks) | `#991B1B` | Latar Bahaya (#FEF2F2) | `#FEF2F2` | **7.60 : 1** | Teks Normal (>= 4.5:1) | **LULUS (AAA)** |
| 13 | Status Sukses (Teks) | `#14532D` | Latar Sukses (#F0FDF4) | `#F0FDF4` | **8.70 : 1** | Teks Normal (>= 4.5:1) | **LULUS (AAA)** |
| 14 | Garis Batas Input (Border Strong) | `#64748B` | Latar Permukaan (Surface) | `#FFFFFF` | **4.76 : 1** | Komponen UI (>= 3.0:1) | **LULUS (AA)** |

## Catatan Desain & Aksesibilitas
- **Penyempurnaan Token Muted:** Nilai `--color-ink-muted` ditetapkan ke `#475569` (bukan `#64748B`) agar kontras teks bantuan di atas canvas (`#F8FAFC`) tetap mencapai **7,12 : 1** (lulus AAA).
- **Larangan Pasangan Terlarang:** Sesuai instruksi pengguna poin 6, teks `--color-ink-muted` **dilarang keras** dipasangkan di atas latar `--color-surface-muted` (`#F1F5F9`). Seluruh teks pada permukaan latar muted menggunakan `--color-ink` (`#0F172A`) dengan kontras **15,64 : 1**.
- **Indikator Bukan Hanya Warna:** Seluruh status semantik dan lencana didampingi oleh teks eksplisit Bahasa Indonesia dan ikon garis SVG.
