# Dokumentasi File Desain Figma (`Portal Kantor Cabang - Desain`)

| | |
| :--- | :--- |
| **Nama File Figma** | `Portal Kantor Cabang - Desain` |
| **Tautan File Figma** | [https://www.figma.com/design/99UQUwRClEupbAUrZ1VBIt](https://www.figma.com/design/99UQUwRClEupbAUrZ1VBIt) |
| **File Key** | `99UQUwRClEupbAUrZ1VBIt` |
| **Tanggal Pembuatan & Ekspor** | 18 November 2026 |

---

## 1. Struktur Halaman di File Figma

Mengikuti batasan paket Figma Starter (maksimal 3 halaman per file), seluruh artefak `00 Cover` s.d. `06 Catatan Aksesibilitas` disusun secara terstruktur ke dalam 3 halaman:

| Halaman Figma | ID Halaman | Isi Utama |
| :--- | :---: | :--- |
| **`01 Cover, Tokens & Komponen`** | `0:1` | Frame Cover proyek (`3:66`), Koleksi Variabel (`Primitives`, `Color`, `Spacing & Radius`), serta 9 Komponen Master (`PrototypeBanner`, `KotakInformasi`, `Button/Primary`, `Button/Outline`, `Badge/*`, `OfficeCard`) |
| **`02 Layar Desktop (1280px)`** | `3:2` | Frame Beranda (`5:4`), Hasil Wizard Panduan Santunan (`5:40`), serta Konsultasi Kode+PIN & Kotak Masuk Admin (`5:66`) |
| **`03 Layar Mobile (390px) & A11y`** | `3:3` | Frame Mobile Beranda (`6:4`), Detail Kantor (`6:23`), Hasil Wizard (`6:38`), serta Catatan Aksesibilitas WCAG 2.2 AA (`6:51`) |

---

## 2. Daftar Frame dan Tangkapan Layar (`docs/figma/`)

| Nama Frame di Figma | Node ID | Rute Aplikasi | Ukuran | Berkas Screenshot |
| :--- | :---: | :--- | :---: | :--- |
| `Desktop — 01 Beranda (1280px)` | `5:4` | `/` | `1280px` | [`beranda-desktop-1280.png`](beranda-desktop-1280.png) |
| `Desktop — 02 Hasil Wizard Panduan Santunan (1280px)` | `5:40` | `/panduan-santunan` | `1280px` | Tercakup di Halaman 2 Figma |
| `Desktop — 03 Konsultasi, Kode+PIN & Admin Inbox (1280px)` | `5:66` | `/konsultasi`, `/konsultasi/lacak`, `/admin` | `1280px` | Tercakup di Halaman 2 Figma |
| `Mobile — 01 Beranda (390px)` | `6:4` | `/` | `390px` | [`beranda-mobile-390.png`](beranda-mobile-390.png) |
| `Mobile — 02 Detail Kantor (390px)` | `6:23` | `/kantor/{slug}` | `390px` | Tercakup di Halaman 3 Figma |
| `Mobile — 03 Wizard Hasil (390px)` | `6:38` | `/panduan-santunan` | `390px` | Tercakup di Halaman 3 Figma |
