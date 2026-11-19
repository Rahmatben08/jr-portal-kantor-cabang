# Dokumentasi File Desain Figma (`Portal Kantor Cabang - Desain`)

| Parameter | Keterangan |
| :--- | :--- |
| **Nama Proyek** | Portal Informasi Pelayanan Kantor Cabang PT Jasa Raharja (Persero) |
| **Penulis & Peneliti** | **Ghali Rahmat Ben Bela** |
| **Institusi** | Politeknik Negeri Sriwijaya (Polsri), Palembang |
| **Tautan File Figma** | [https://www.figma.com/design/99UQUwRClEupbAUrZ1VBIt](https://www.figma.com/design/99UQUwRClEupbAUrZ1VBIt) |
| **File Key** | `99UQUwRClEupbAUrZ1VBIt` |
| **Halaman Utama Desain Hi-Fi** | `02 Desain Layar Hi-Fi (Fase 3)` (`node-id=41:137`) |
| **Total Layar Selesai** | **23 Layar Hi-Fi Terstruktur (100% Lengkap)** |
| **Standar Tipografi & Warna** | `Public Sans` (Variable Font), Tailwind Slate 50-900, Corporate Blue (`#01457D`), Logo Blue (`#016DB7`) |

---

## 1. Struktur Halaman di File Figma

File Figma telah ditingkatkan ke lisensi **Figma Education / Professional** sehingga mendukung struktur multi-halaman penuh tanpa batas:

| Halaman Figma | ID Halaman | Isi Utama & Status |
| :--- | :---: | :--- |
| **`00 Peta`** | `0:1` | Peta arsitektur informasi dan pemetaan wireframe Fase 1 |
| **`01 Fondasi, Tokens & Komponen (Fase 2)`** | `3:2` | Design tokens warna, radius, spasi, serta library master components lengkap (Buttons, Badges, Cards, Alert, Tables) |
| **`02 Desain Layar Hi-Fi (Fase 3)`** | `41:137` | **23 Layar Hi-Fi Lengkap** tersusun dalam 5 baris grid yang rapi dan konsisten |
| **`Arsip v1`** | `3:3` | Arsip desain eksplorasi awal |

---

## 2. Matriks 23 Layar Hi-Fi di Halaman `02 Desain Layar Hi-Fi (Fase 3)`

Layar disusun dalam 5 baris grid logis berdasarkan alur pengguna (*user journey*):

### Baris 1: Alur Utama Beranda & Direktori Kantor (y = 100)
| No | Nama Layar di Figma | Node ID | Posisi (x, y) | Dimensi | Deskripsi Layar |
| :-: | :--- | :---: | :---: | :---: | :--- |
| 1 | `01-Beranda-Desktop (1280px)` | `58:2` | (100, 100) | 1280 x 802 | Beranda publik desktop dengan hero pencarian kantor, navigasi cepat, dan statistik |
| 2 | `01-Beranda-Mobile (390px)` | `58:72` | (1460, 100) | 390 x 534 | Tampilan beranda responsif smartphone (viewport iPhone 14/15) |
| 3 | `02-Direktori-Kantor-Desktop (1280px)` | `58:105` | (1930, 100) | 1280 x 794 | Direktori kantor cabang, perwakilan, dan gerai Samsat se-Indonesia dengan filter provinsi |
| 4 | `03-Detail-Kantor-Desktop (1280px)` | `58:199` | (3290, 100) | 1280 x 767 | Profil lengkap kantor (Palembang): alamat, jam buka, kontak, peta, dan nama petugas PIC |

### Baris 2: Wizard Panduan Santunan 3 Langkah (y = 1100)
| No | Nama Layar di Figma | Node ID | Posisi (x, y) | Dimensi | Deskripsi Layar |
| :-: | :--- | :---: | :---: | :---: | :--- |
| 5 | `04-Panduan-Langkah1-Desktop (1280px)` | `65:2` | (100, 1100) | 1280 x 983 | Langkah 1: Klasifikasi jenis kecelakaan (darat, laut, udara, kecelakaan ganda vs tunggal) |
| 6 | `05-Panduan-Langkah2-Desktop (1280px)` | `65:85` | (1460, 1100) | 1280 x 911 | Langkah 2: Kondisi korban (luka-luka rawat inap, cacat tetap, meninggal dunia) |
| 7 | `06-Panduan-Hasil-Desktop (1280px)` | `63:2` | (2820, 1100) | 1280 x 800 | Langkah 3: Ringkasan hak santunan (PMK 15/16 2017), daftar ceklis berkas, dan unduh panduan |

### Baris 3: Alur Konsultasi Pemohon & Pelacakan (y = 2200)
| No | Nama Layar di Figma | Node ID | Posisi (x, y) | Dimensi | Deskripsi Layar |
| :-: | :--- | :---: | :---: | :---: | :--- |
| 8 | `08-Konsultasi-Form-Desktop (1280px)` | `66:2` | (100, 2200) | 1280 x 1073 | Formulir konsultasi daring tanpa NIK (kepatuhan UU PDP No. 27/2022) |
| 9 | `09-Konsultasi-Konfirmasi-Desktop (1280px)` | `66:79` | (1460, 2200) | 1280 x 850 | Layar sukses penerbitan Kode Tiket (KS-...) dan PIN 6-digit keamanan |
| 10 | `10-Konsultasi-Lacak-Desktop (1280px)` | `63:72` | (2820, 2200) | 1280 x 901 | Pelacakan status tindak lanjut tiket konsultasi dengan autentikasi dua kunci (Kode+PIN) |
| 11 | `11-Konsultasi-Percakapan-Desktop (1280px)` | `66:163` | (4180, 2200) | 1280 x 951 | Ruang pesan dua arah antara pemohon dan staf kantor cabang |

### Baris 4: Panel Staf Admin Cabang (y = 3500)
| No | Nama Layar di Figma | Node ID | Posisi (x, y) | Dimensi | Deskripsi Layar |
| :-: | :--- | :---: | :---: | :---: | :--- |
| 12 | `12-Admin-Login-Desktop (1280px)` | `69:2` | (100, 3500) | 1280 x 977 | Layar autentikasi staf kedinasan dengan perlindungan 2FA TOTP |
| 13 | `13-Admin-Kotak-Masuk-Desktop (1280px)` | `69:71` | (1460, 3500) | 1280 x 1012 | Antrean tiket masuk (tanpa NIK), 4 metrik ringkas, filter SLA, dan ekspor CSV |
| 14 | `14-Admin-Detail-Tiket-Desktop (1280px)` | `70:2` | (2820, 3500) | 1280 x 1128 | Detail tiket, riwayat percakapan, editor respons resmi, catatan internal staf, dan disposisi |
| 15 | `15-Admin-Dasbor-Desktop (1280px)` | `70:120` | (4180, 3500) | 1280 x 961 | Dasbor statistik kinerja cabang, kepatuhan batas SLA (24 menit), dan distribusi topik |
| 16 | `16-Admin-Kantor-Desktop (1280px)` | `63:153` | (5540, 3500) | 1280 x 1471 | Formulir kelola informasi kantor cabang, status verifikasi keabsahan, dan tabel jam layanan |

### Baris 5: Pusat Informasi & Regulasi Hukum (y = 5400)
| No | Nama Layar di Figma | Node ID | Posisi (x, y) | Dimensi | Deskripsi Layar |
| :-: | :--- | :---: | :---: | :---: | :--- |
| 17 | `07a-Dasar-Hukum-Desktop (1280px)` | `72:2` | (100, 5400) | 1280 x 1199 | Landasan hukum UU 33/1964, UU 34/1964, PMK 15&16/2017 terverifikasi JDIH |
| 18 | `07b-FAQ-Desktop (1280px)` | `72:108` | (1460, 5400) | 1280 x 1031 | Tanya jawab interaktif format accordion (kedaluwarsa 6 bulan, kecelakaan ganda vs tunggal) |
| 19 | `07c-Berita-Desktop (1280px)` | `72:192` | (2820, 5400) | 1280 x 854 | Kabar & edukasi keselamatan berkendara, siaran pers penyaluran santunan proaktif |
| 20 | `07d-Detail-Berita-Desktop (1280px)` | `72:273` | (4180, 5400) | 1280 x 1022 | Tampilan membaca artikel berita lengkap dengan tipografi bersih, blockquote, dan navigasi |
| 21 | `07e-Kanal-Resmi-Desktop (1280px)` | `73:2` | (5540, 5400) | 1280 x 909 | Direktori kanal komunikasi resmi (Contact Center 1500020, SMS/WA, JR Care, JRku) & peringatan anti-calo |
| 22 | `07f-Privasi-Desktop (1280px)` | `73:88` | (6900, 5400) | 1280 x 820 | Kebijakan privasi data pemohon sesuai Undang-Undang No. 27 Tahun 2022 (UU PDP) |
| 23 | `07g-Penafian-Desktop (1280px)` | `73:152` | (8260, 5400) | 1280 x 877 | Penafian akademik Tugas Akhir Polsri (Ghali Rahmat Ben Bela, Politeknik Negeri Sriwijaya) |

---

## 3. Berkas Tangkapan Layar Resmi (`docs/figma/`)

- [01-Beranda-Desktop](file:///C:/Users/ghali/.gemini/antigravity/scratch/jr-portal-kantor-cabang/docs/figma/fase3-beranda-desktop.png)
- [02-Direktori-Kantor](file:///C:/Users/ghali/.gemini/antigravity/scratch/jr-portal-kantor-cabang/docs/figma/fase3-direktori-kantor-desktop.png)
- [03-Detail-Kantor](file:///C:/Users/ghali/.gemini/antigravity/scratch/jr-portal-kantor-cabang/docs/figma/fase3-detail-kantor-desktop.png)
- [06-Panduan-Hasil](file:///C:/Users/ghali/.gemini/antigravity/scratch/jr-portal-kantor-cabang/docs/figma/fase3-panduan-hasil-desktop.png)
- [07a-Dasar-Hukum](file:///C:/Users/ghali/.gemini/antigravity/scratch/jr-portal-kantor-cabang/docs/figma/07a-dasar-hukum.png)
- [07g-Penafian-Akademik](file:///C:/Users/ghali/.gemini/antigravity/scratch/jr-portal-kantor-cabang/docs/figma/07g-penafian.png)
- [10-Konsultasi-Lacak](file:///C:/Users/ghali/.gemini/antigravity/scratch/jr-portal-kantor-cabang/docs/figma/fase3-konsultasi-lacak-desktop.png)
- [13-Admin-Kotak-Masuk](file:///C:/Users/ghali/.gemini/antigravity/scratch/jr-portal-kantor-cabang/docs/figma/13-admin-kotak-masuk.png)
- [14-Admin-Detail-Tiket](file:///C:/Users/ghali/.gemini/antigravity/scratch/jr-portal-kantor-cabang/docs/figma/14-admin-detail-tiket.png)
- [15-Admin-Dasbor](file:///C:/Users/ghali/.gemini/antigravity/scratch/jr-portal-kantor-cabang/docs/figma/15-admin-dasbor.png)
- [16-Admin-Kantor](file:///C:/Users/ghali/.gemini/antigravity/scratch/jr-portal-kantor-cabang/docs/figma/fase3-admin-no-alert.png)
