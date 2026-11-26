# Laporan Audit Menyeluruh Desain Figma & Keterhubungan Prototipe
**Proyek: Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan**  
*Prototipe Riset Terapan Tugas Akhir — Program Sarjana Terapan (D-IV) Manajemen Informatika*  
*Politeknik Negeri Sriwijaya (Polsri), Palembang — Tahun Akademik 2026*

---

## 1. Parameter Audit & Pernyataan Keadaan Berkas

| Parameter | Keterangan Dokumen & Pelaksanaan |
| :--- | :--- |
| **Peran Auditor** | Auditor QA Desain, Aksesibilitas Web & Prototipe |
| **Penulis Proyek** | **Ghali Rahmat Ben Bela** |
| **Institusi** | Politeknik Negeri Sriwijaya (Polsri), Palembang |
| **Tanggal Audit & Revisi** | **21 November 2026** (Audit awal baca-saja, diikuti koreksi laporan dan eksekusi Batch B1 atas persetujuan pengguna) |
| **Objek Berkas Figma** | `Portal Kantor Cabang - Desain` (File Key: `99UQUwRClEupbAUrZ1VBIt`) |
| **Halaman Audit Utama** | `02 Desain Layar Hi-Fi (Fase 3)` (Node: `41:137`) & `01 Fondasi, Tokens & Komponen (Fase 2)` (Node: `3:2`) |
| **Dasar Aturan (Urutan)** | 1. `docs/keputusan-final.md`<br>2. `docs/00-rancangan-sistem.md` (Sitemap 7.1, Prinsip Desain 7.2, FR/NFR 4)<br>3. `.agents/rules/project-rules.md`<br>4. Dokumen `docs/figma/*` (merujuk `audit-natural.md` Tahap A tanpa mengulang pemeriksaan nada & tampilan generik AI) |
| **Keadaan Berkas Tahap Audit Baca-Saja** | **5.905 node** sebelum & sesudah audit baca-saja (Document: 1, `0:1`: 227, `3:2`: 558, `3:3`: 181, `41:137`: 4.938 — *dihitung otomatis, belum diverifikasi alat lain*) |
| **Keadaan Berkas Pasca Batch B1** | **5.925 node** (`41:137`: 4.958 node, +20 node dari lencana JDIH dan label kolom input terlihat; `3:2`: 558 node — mutasi warna `#94A3B8` ke `#64748B` pada `122:7`) |

---

## 2. Papan Hasil Audit (Scorecard)

| Bagian Audit | Dimensi Evaluasi | Layar Diperiksa / Total | Status Bagian | P0 | P1 | P2 | Alasan Status & Catatan Utama |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| **1** | **Inventaris Desain** | 61 / 61 layar (100%) | **LULUS** | 0 | 0 | 0 | 4 Halaman, 61 layar (34 Desktop, 1 Cetak A4, 26 Mobile), 51 Komponen, 61 Variabel, 759 reaksi. |
| **2** | **Kelengkapan terhadap FR/NFR** | 61 / 61 layar (100%) | **SEBAGIAN** | 0 | 0 | 1 | FR publik lengkap; 3 layar admin tambahan (`AuditLog`, `Regulation`, `User`) belum punya frame Figma (`AUD-FR-01`). |
| **3** | **Keterhubungan Prototipe** | 61 / 61 layar (100%) | **LULUS** | 0 | 0 | 1 | 759 reaksi valid, 0 broken link, 0 dead-end, 0 orphan. Paritas publik 100%; admin khusus desktop (`AUD-CONN-01`). |
| **4** | **Cakupan State Layar Kunci** | 61 / 61 layar (100%) | **SEBAGIAN** | 0 | 2 | 0 | Antrean kosong admin belum ada (`AUD-STA-01`); status tiket `waiting_requester` & `spam` absen, `"Dianonimkan"` bukan status (`AUD-STA-02`). |
| **5** | **Konsistensi Data Lintas Layar** | 61 / 61 layar (100%) | **SEBAGIAN** | 0 | 1 | 0 | Alamat, telepon, dan email kantor cabang/staf tampak seperti data nyata tanpa pemisahan fiktif/verifikasi (`AUD-DAT-01`). |
| **6** | **Kepatuhan Aturan Keputusan Final** | 61 / 61 layar (100%) | **GAGAL** *(saat audit awal)* | 2 | 2 | 1 | 2 P0 teks kepastian/dijamin (**selesai di B1**); klausul logo & baris penafian footer absen di 61 layar (`AUD-RUL-03`); lencana JDIH belum menyeluruh (`AUD-RUL-04`). |
| **7** | **Aksesibilitas (WCAG 2.2 AA)** | 15 Sampel + 676 Target | **SEBAGIAN** | 0 | 3 | 0 | Placeholder `#94A3B8` 2,56:1 gagal AA (**selesai di B1**); 146/676 target efektif `< 24px` (`AUD-ACC-02`); teks hijau `#16A34A` 3,29:1 gagal AA (`AUD-ACC-03`). |
| **8** | **Konsistensi Design System** | 61 / 61 layar (100%) | **SEBAGIAN** | 0 | 2 | 1 | 11 node memakai font `Inter`/`Plus Jakarta Sans` (`AUD-SYS-01`); 2 warna biru primer bercampur `#01457D` vs `#0B4F8A` (`AUD-SYS-02`); 0 Figma Styles (`AUD-SYS-03`). |
| **9** | **Kesiapan Serah Terima Laravel** | 61 / 61 layar (100%) | **LULUS** | 0 | 0 | 0 | Penilaian khusus Figma: pemetaan 61 layar ke Sitemap 7.1 lengkap dan komponen berulang bernama jelas (implementasi Laravel belum diverifikasi di audit ini). |
| **10**| **Rekonsiliasi dengan Tahap A** | 61 / 61 layar (100%) | **LULUS** | 0 | 0 | 0 | Selisih 59 ke 61 layar dan 721 ke 759 reaksi terjelaskan oleh penambahan layar `10b` & `10c` Desktop di Tahap B. |
| **TOTAL**| **Audit Menyeluruh (61 Layar)** | **61 / 61 (100%)** | **BELUM SIAP UAT** | **2** | **10** | **4** | **Total 16 Temuan (2 P0, 10 P1, 4 P2) — 2 P0 & 1 P1 (`AUD-ACC-01`) telah selesai di Batch B1.** |

### Kesimpulan Kesiapan UAT & Serah Terima:
> **Desain Figma BELUM siap dipakai untuk UAT sampai 2 temuan P0 (selesai di Batch B1) dan sisa temuan P1 pada daftar perbaikan (klausul penafian/logo footer, area sentuh `< 24px`, kontras teks hijau `#16A34A`, penyatuan token biru primer, 11 node font sisa, kelengkapan status tiket Bagian 6.3, dan verifikasi data kantor) diselesaikan.**

---

## 3. Rincian Temuan Audit per Bagian

### 3.1 Bagian 1: Inventaris Desain — **LULUS** (0 P0, 0 P1, 0 P2)
- **Metode Pengukuran:** Pemindaian otomatis hierarki `figma.root` via Plugin API (*dihitung otomatis, belum diverifikasi alat lain*).
- **Halaman (4 halaman):** `00 Peta` (`0:1`: 227 node), `01 Fondasi, Tokens & Komponen (Fase 2)` (`3:2`: 558 node), `Arsip v1` (`3:3`: 181 node), `02 Desain Layar Hi-Fi (Fase 3)` (`41:137`: 4.938 node saat audit awal; 4.958 node pasca B1).
- **Jumlah Layar (61 layar):** 34 Desktop 1280px, 1 Cetak A4 794px (`141:137`), 26 Mobile 390px.
- **Komponen & Variabel:** 15 Component Sets (45 varian) + 6 Standalone Components = **51 Komponen Master**; 3 Variable Collections (`Primitives` 24, `Color` 26, `Spacing & Radius` 11) = **61 Variabel**; 0 Paint/Text/Effect Styles.
- **Titik Awal Alur Prototipe:** Desktop `58:2` (`01-Beranda`) & `69:2` (`12-Admin-Login`); Mobile `58:72` (`01-Beranda`).
- **Status Dokumen `docs/figma/`:** `README.md` (berlaku), `audit-natural.md` (berlaku), `audit-prototype.md` (berlaku), `tulis-ulang-teks.md` (berlaku), `peta-ke-tahap4.md` (berlaku), `evaluasi-desain.md` (digantikan), `selisih-wireframe.md` (usang), `selisih-tokens.md` (usang).

---

### 3.2 Bagian 2: Kelengkapan terhadap Rancangan — **SEBAGIAN** (0 P0, 0 P1, 1 P2)
- **Ringkasan Matriks FR-A1 s.d. FR-E6:**
  - **Ada (21 FR):** FR-A1, FR-A2, FR-A3, FR-A4, FR-A5, FR-B1, FR-B2, FR-B3, FR-B4, FR-B5, FR-C1, FR-C2, FR-C3, FR-C5, FR-C6, FR-C8, FR-D1, FR-D2, FR-D3, FR-E1, FR-E4, FR-E5.
  - **Sebagian (2 FR):** FR-E2 (panel pengguna belum ada frame mandiri), FR-E3 (timeline tiket ada di `14-Admin-Detail-Tiket`, namun indeks jejak audit global belum ada frame mandiri).
  - **Tidak perlu di Figma (5 FR):** FR-C4 (antrean email sistem), FR-C7 (lampiran berkas ditunda ke Fase 2 per Keputusan Final Butir 9 — bukan celah), FR-C9 (penutupan otomatis 14 hari oleh scheduler sistem), FR-C10 (anonimisasi 12 bulan oleh scheduler sistem), FR-E6 (perintah konsol `admin:create`).
- **Temuan:**
  - **`AUD-FR-01` (P2):**
    - **ID Node:** Section `177:13` (`[WEB] 05 Panel Admin & Operasional Staf`).
    - **Nama Layar:** Panel Admin Staf.
    - **Kutipan Atribut:** Belum terdapat frame visual mandiri untuk pengelolaan regulasi (`Regulation`), jejak audit global (`AuditLog`), dan kelola pengguna (`User`).
    - **Aturan / FR:** `docs/00-rancangan-sistem.md` Bagian 4.1 (FR-E2, FR-E3) & Bagian 7.1.
    - **Saran:** Tambahkan 3 frame pendukung pada kanvas Section `177:13` bila diperlukan untuk dokumentasi visual panel admin lengkap.
    - **Prioritas:** **P2** *(diturunkan sesuai koreksi karena modul CRUD admin menggunakan pola standar Filament)*.

---

### 3.3 Bagian 3: Keterhubungan Prototipe — **LULUS** (0 P0, 0 P1, 1 P2)
- **Metode Pengukuran:** Penelusuran graf `reactions` pada seluruh 61 frame layar di halaman `41:137` (*dihitung otomatis, belum diverifikasi alat lain*).
- **Hasil Kuantitatif:** 759 reaksi valid, **0 broken link**, **0 dead-end**, **0 layar yatim**. Seluruh 6 kelompok alur (a)–(f) di Desktop dan alur publik (a)–(e) di Mobile dapat diselesaikan sampai akhir dengan jalur kembali.
- **Paritas Desktop & Mobile:** 100% paritas pada seluruh layar publik (termasuk `10b` & `10c` yang sudah tersedia mandiri di Desktop dan Mobile) serta layar galat `404`/`500`. Layar khusus satu sisi: `00b-Menu-Drawer` (khusus Mobile), `06c-Panduan-Cetak-A4` (khusus cetak A4 794px), dan 9 layar Admin (`12`–`16`, khusus Desktop).
- **Temuan:**
  - **`AUD-CONN-01` (P2):**
    - **ID Node:** Section `177:13` (`69:2`, `142:9`, `69:71`, `70:2`, `142:78`, `142:140`, `142:209`, `70:120`, `63:153`).
    - **Nama Layar:** Panel Admin (Layar 12 s.d. 16).
    - **Kutipan Atribut:** Hanya tersedia kanvas Desktop 1280px tanpa varian Mobile 390px.
    - **Aturan / FR:** NFR-7 (Responsif).
    - **Saran:** Catat secara eksplisit di anotasi kanvas bahwa tampilan mobile admin mengikuti pola responsif bawaan Filament.
    - **Prioritas:** **P2**.

---

### 3.4 Bagian 4: Cakupan State pada Layar Kunci — **SEBAGIAN** (0 P0, 2 P1, 0 P2)
- **Temuan:**
  - **`AUD-STA-01` (P1):**
    - **ID Node:** `69:71` (`[admin] 13-Admin-Kotak-Masuk - Desktop 1280px`).
    - **Nama Layar:** Kotak Masuk Admin.
    - **Kutipan Atribut:** Hanya tersedia state antrean terisi; belum ada varian state kosong (0 tiket) maupun state memuat (*loading*).
    - **Aturan / FR:** FR-C5 & Bagian Audit 4 (cakupan state layar kunci).
    - **Saran:** Tambahkan varian state antrean kosong untuk kotak masuk admin.
    - **Prioritas:** **P1**.
  - **`AUD-STA-02` (P1):**
    - **ID Node:** `69:71` (`69:178`, `69:210`, `69:226`), `142:78` (`142:106`), `142:140` (`142:168`).
    - **Nama Layar:** `13-Admin-Kotak-Masuk`, `14b-Admin-Detail-Tiket-Ditutup`, `14c-Admin-Detail-Tiket-Dianonimkan`.
    - **Kutipan Teks:** Status yang muncul hanya `"Baru"`, `"Selesai"`, `"Selesai · Ditutup"`, `"Tiket Dijawab Petugas"`, dan `"Data dianonimkan"` (`142:168`). Tidak ditemukan tampilan status `"Menunggu Penanya"` (`waiting_requester` — dengan jeda SLA/auto-close 14 hari) maupun `"Spam"` (`spam`). Selain itu, `"Data dianonimkan"` ditempatkan di slot lencana status padahal menurut Diagram 6.3 anonimisasi bukan status tiket, melainkan operasi retensi 12 bulan pasca-`closed`.
    - **Aturan / FR:** `docs/00-rancangan-sistem.md` Bagian 6.3 (Siklus Status Tiket) & Bagian 6.4 (SLA Pause pada `waiting_requester`).
    - **Saran:** Tampilkan filter/badge status `"Menunggu Penanya (SLA Dijeda)"` dan `"Spam"` pada `13-Admin-Kotak-Masuk`; pada `14c-Admin-Detail-Tiket-Dianonimkan`, pertahankan badge status `"Ditutup"` dan pisahkan `"Data pribadi telah dianonimkan"` sebagai lencana/keterangan retensi, bukan status tiket.
    - **Prioritas:** **P1**.

---

### 3.5 Bagian 5: Konsistensi Data Lintas Layar — **SEBAGIAN** (0 P0, 1 P1, 0 P2)
- **Temuan:**
  - **`AUD-DAT-01` (P1):**
    - **ID Node:** `58:149`, `58:150`, `58:160`, `58:161` (`02-Direktori-Kantor`), `69:30` (`12-Admin-Login`), `151:49`, `151:54` (`02-Direktori-Kantor - Mobile`).
    - **Nama Layar:** Direktori Kantor, Detail Kantor, dan Login Admin.
    - **Kutipan Teks:** `"Jl. Kolonel H. Barlian No. 12, KM 5.5, Palembang"`, `"Telepon: (0711) 412345"`, `"Jl. Mayor Ruslan No. 45, Lahat, Sumatera Selatan"`, `"Telepon: (0731) 321890"`, `"staf.palembang@jasaraharja.co.id"`. Alamat Palembang/Lahat tampak seperti alamat nyata namun nomor telepon `(0711) 412345` merupakan angka berurutan rekaan, sementara email login staf memakai domain resmi `@jasaraharja.co.id`.
    - **Aturan / FR:** `docs/keputusan-final.md` Butir 5 & 12; `.agents/rules/project-rules.md` Poin 5 (dilarang mengarang data kantor; akun uji staf fiktif tidak boleh membingungkan dengan akun dinas nyata).
    - **Saran:** Cocokkan alamat & telepon kantor Sumsel dengan daftar resmi PT Jasa Raharja (cantumkan sumber & tanggal verifikasi) atau beri tanda jelas simulasi; ubah contoh email login fiktif ke domain simulasi aman (mis. `staf.palembang@contoh.id`).
    - **Prioritas:** **P1**.

---

### 3.6 Bagian 6: Kepatuhan Aturan Keputusan Final — **GAGAL** *(saat audit awal; 2 P0 selesai di B1)* (2 P0, 2 P1, 1 P2)
- **Catatan Banner Atas:** Banner atas *"Prototipe penelitian, bukan situs resmi"* dihapus dari puncak frame individual atas keputusan penulis; penafian ditempatkan di footer.
- **Temuan:**
  - **`AUD-RUL-01` (P0 — SELESAI DI BATCH B1):**
    - **ID Node:** `63:35` (`[panduan] 06-Panduan-Hasil - Desktop 1280px`).
    - **Kutipan Teks Awal:** `"Berdasarkan UU No. 34 Tahun 1964, kejadian Anda terindikasi dijamin santunan."`
    - **Aturan / FR:** `docs/keputusan-final.md` Butir 1; `.agents/rules/project-rules.md` Poin 6 (larangan kata kepastian/penilaian atas kejadian pengguna).
    - **Tindakan Batch B1:** Ditulis ulang menjadi `"Ringkasan ini disusun dari pilihan Anda dan bukan penilaian atas kejadian Anda. Ketentuan UU No. 34 Tahun 1964 dijelaskan di bawah dan sedang diverifikasi terhadap sumber resmi."` + ditambahkan lencana `"Sedang diverifikasi terhadap sumber resmi (JDIH)"` (`406:2927`).
    - **Prioritas:** **P0**.
  - **`AUD-RUL-02` (P0 — SELESAI DI BATCH B1):**
    - **ID Node:** `141:101`, `141:103` (`06b-Panduan-Hasil-SayaTidakTahu - Desktop`), plus 10 node lain yang mengandung substring `"dijamin"`, `"pasti"`, `"disetujui"`, `"berhak"`, `"terindikasi"`: `72:64`, `72:148`, `72:155`, `72:313`, `73:127`, `70:58`, `142:112`, `142:250`, `231:2590`, `154:71`.
    - **Kutipan Teks Awal:** `"Skenario A · Dijamin UU No. 34 Tahun 1964"`, `"santunan dijamin oleh negara"`, `"Status santunan belum dapat dipastikan"`, dsb.
    - **Aturan / FR:** `docs/keputusan-final.md` Butir 1 & 14; `.agents/rules/project-rules.md` Poin 6.
    - **Tindakan Batch B1:** Seluruh 14 node teks ditulis ulang bersih tanpa penilaian atas kejadian pengguna + lencana JDIH ditambahkan pada `141:71` (`406:2929`), `151:180` (`406:2931`), `231:2567` (`406:2933`), dan `141:137` (`406:2935`). **Verifikasi ulang seluruh 61 layar:** `dijamin: 0`, `pasti: 0`, `disetujui: 0`, `berhak: 0`, `terindikasi: 0` (*dihitung otomatis via Plugin API, belum diverifikasi alat lain*).
    - **Prioritas:** **P0**.
  - **`AUD-RUL-03` (P1):**
    - **ID Node:** Master Footer `121:36` (page `3:2`) dan seluruh instance footer pada **61 / 61 layar** di page `41:137` (serta `141:137` Cetak A4).
    - **Nama Layar:** Seluruh 61 layar.
    - **Kutipan Teks:** Master Footer hanya memuat teks mandat UU 33/34 Tahun 1964, kontak resmi, dan 5 tautan menu (`Kebijakan Privasi`, `Dasar Hukum`, `Penafian Penelitian`, `Tanya Jawab (FAQ)`, `Kanal Resmi Jasa Raharja`). **0 / 61 layar** memuat baris teks penafian *"Prototipe penelitian, bukan situs resmi"* maupun klausul wajib *"Logo milik PT Jasa Raharja, dipakai untuk identifikasi objek penelitian atas izin dosen pembimbing. Belum ada izin tertulis dari perusahaan."* di dalam footer.
    - **Aturan / FR:** `docs/keputusan-final.md` Butir 2 & 3 (banner atas dihapus atas keputusan penulis; penafian ada di footer).
    - **Saran:** Tambahkan satu baris teks penafian prototipe dan klausul izin logo resmi secara langsung pada Master Component `Footer` (`121:36`) agar otomatis muncul di seluruh layar Desktop & Mobile, serta pada bagian bawah `06c-Panduan-Cetak-A4` (`141:137`).
    - **Prioritas:** **P1**.
  - **`AUD-RUL-04` (P1):**
    - **ID Node:** `72:2` (`07a-Dasar-Hukum - Desktop`), `63:39` (`06-Panduan-Hasil`), `141:156` (`06c-Panduan-Cetak-A4`).
    - **Nama Layar:** Layar yang menampilkan angka nominal santunan & dasar hukum.
    - **Kutipan Atribut:** Saat audit awal, lencana `"Sedang diverifikasi terhadap sumber resmi (JDIH)"` hanya ada pada `07a-Dasar-Hukum` (2 layar). Baris dasar hukum pada `06`, `06b`, `06c`, `06-Mobile`, `06b-Mobile` telah dilengkapi di Batch B1, namun baris angka nominal pada tabel `07a-Dasar-Hukum - Desktop` (`72:2`) dan baris estimasi nilai santunan `141:154` masih perlu lencana konsisten.
    - **Aturan / FR:** `docs/keputusan-final.md` Butir 14 & NFR-10.
    - **Saran:** Pastikan setiap blok angka nominal santunan (termasuk tabel di `72:2`) menampilkan lencana `"Sedang diverifikasi terhadap sumber resmi (JDIH)"`.
    - **Prioritas:** **P1**.
  - **`AUD-RUL-05` (P2):**
    - **ID Node:** `141:163` (`[panduan] 06c-Panduan-Cetak-A4 - 794px`).
    - **Kutipan Teks:** `"[ ] Buku rekening bank atas nama pemohon atau ahli waris"`.
    - **Aturan / FR:** `.agents/rules/project-rules.md` Poin 11.
    - **Saran:** Tambahkan keterangan singkat bahwa buku rekening hanya untuk penyerahan berkas resmi di loket kantor Jasa Raharja dan tidak diminta di portal konsultasi daring.
    - **Prioritas:** **P2**.

---

### 3.7 Bagian 7: Aksesibilitas (WCAG 2.2 AA) — **SEBAGIAN** (0 P0, 3 P1, 0 P2)
- **Rumus Kontras WCAG 2.2:**
  $$L = 0.2126 \times R_{\text{lin}} + 0.7152 \times G_{\text{lin}} + 0.0722 \times B_{\text{lin}}, \quad \text{Rasio} = \frac{L_1 + 0.05}{L_2 + 0.05} \; (L_1 > L_2)$$
- **Tabel 15 Sampel Pasangan Warna** *(dihitung otomatis via Plugin API, belum diverifikasi alat lain)*:

| No | Elemen & Layar Sampel | Teks | Latar | Rasio | Status WCAG 2.2 AA |
|---|---|---|---|:---:|:---:|
| 1 | Teks Utama (`01-Beranda` `58:2`) | `#0F172A` | `#FFFFFF` | **17,85 : 1** | LULUS |
| 2 | Teks Sekunder (`01-Beranda` `58:2`) | `#475569` | `#FFFFFF` | **7,58 : 1** | LULUS |
| 3 | Tombol Primer (`01-Beranda` `58:35`) | `#FFFFFF` | `#01457D` | **9,77 : 1** | LULUS |
| 4 | Tautan Aksen (`03-Detail-Kantor` `58:152`) | `#01457D` | `#FFFFFF` | **9,77 : 1** | LULUS |
| 5 | Teks Isian Input (`08-Form` `66:29`) | `#334155` | `#FFFFFF` | **10,35 : 1** | LULUS |
| 6 | **Placeholder Master Input (`3:2` `122:7`)** | **`#94A3B8`** *(sebelum B1)* | `#FFFFFF` | **2,56 : 1** | **GAGAL AA (P1 — diperbaiki ke `#64748B` = 4,76:1 di B1)** |
| 7 | Teks Header (`Header` `121:28`) | `#FFFFFF` | `#0B4F8A` | **8,40 : 1** | LULUS |
| 8 | Sub-judul Header (`12-Admin-Login` `69:2`) | `#CCD9F2` | `#0B4F8A` | **5,91 : 1** | LULUS |
| 9 | Kotak Informasi (`12-Admin-Login` `69:25`) | `#475569` | `#F1F6FA` | **6,97 : 1** | LULUS |
| 10| Badge Terverifikasi (`02-Direktori` `116:24`) | `#166534` | `#DCFCE7` | **6,49 : 1** | LULUS |
| 11| Badge Verifikasi JDIH (`07a-Hukum` `72:2`) | `#92400E` | `#FEF3C7` | **6,37 : 1** | LULUS |
| 12| Badge Galat (`08b-Form-Galat` `141:199`) | `#991B1B` | `#FEE2E2` | **6,80 : 1** | LULUS |
| 13| Teks PIN (`09-Konfirmasi` `66:112`) | `#01457D` | `#FFFFFF` | **9,77 : 1** | LULUS |
| 14| Teks Footer (`Footer` `228:1241`) | `#64748B` | `#FFFFFF` | **4,76 : 1** | LULUS |
| 15| **Teks Status Hijau (`15-Admin-Dasbor` `70:158`)** | **`#16A34A`** | `#FFFFFF` | **3,29 : 1** | **GAGAL AA (P1)** |

- **Metode Hitung Area Sentuh (*Touch Target*):** Memindai seluruh node yang memiliki `reactions.length > 0` pada halaman `41:137` (759 node mentah), lalu mengecualikan *child node* yang *parent*-nya juga memiliki `reactions` untuk memperoleh **676 elemen interaktif efektif**, kemudian membandingkan `width` dan `height` terhadap **24 × 24 px** (ambang WCAG 2.2 SC 2.5.8 AA) dan **44 × 44 px** (target internal proyek, bukan ambang WCAG). *(Dihitung otomatis, belum diverifikasi alat lain).*
  - Hasil: **146 / 676 elemen < 24 × 24 px** (gagal WCAG 2.2 AA); **196 / 676 elemen < 44 × 44 px** (di bawah target internal).
- **Daftar 20 Elemen Interaktif Efektif Terkecil (Unik per Komponen/Layar):**

| No | ID Node | Nama Elemen | Tipe | Layar | Ukuran (W × H px) | < 24px (AA)? | < 44px (Internal)? |
| :---: | :--- | :--- | :---: | :--- | :---: | :---: | :---: |
| 1 | `I227:87;205:78` | Dasar Hukum *(Footer Mobile — 24 instance)* | TEXT | `01-Beranda - Mobile` | `83 × 15` | YA (Gagal) | YA |
| 2 | `I227:87;205:76` | Kebijakan Privasi *(Footer Mobile)* | TEXT | `01-Beranda - Mobile` | `104 × 15` | YA (Gagal) | YA |
| 3 | `I227:87;205:82` | Tanya Jawab (FAQ) *(Footer Mobile)* | TEXT | `01-Beranda - Mobile` | `113 × 15` | YA (Gagal) | YA |
| 4 | `I227:87;205:80` | Penafian Penelitian *(Footer Mobile)* | TEXT | `01-Beranda - Mobile` | `118 × 15` | YA (Gagal) | YA |
| 5 | `I227:87;205:84` | Kanal Resmi Jasa Raharja *(Footer Mobile)* | TEXT | `01-Beranda - Mobile` | `155 × 15` | YA (Gagal) | YA |
| 6 | `72:299` | Beranda *(Breadcrumb)* | TEXT | `07d-Detail-Berita - Desktop` | `55 × 16` | YA (Gagal) | YA |
| 7 | `72:301` | Kabar & Edukasi *(Breadcrumb)* | TEXT | `07d-Detail-Berita - Desktop` | `107 × 16` | YA (Gagal) | YA |
| 8 | `I228:1932;205:41` | Portal Kantor Cabang *(Brand text)* | TEXT | `06-Panduan-Hasil - Mobile` | `144 × 16` | YA (Gagal) | YA |
| 9 | `142:247` | Batal *(Teks tombol dialog)* | TEXT | `14d-Admin-Dialog-Konfirmasi` | `34 × 20` | YA (Gagal) | YA |
| 10 | `151:46` | Cari kantor *(Teks tombol)* | TEXT | `02-Direktori-Kantor - Mobile` | `74 × 20` | YA (Gagal) | YA |
| 11 | `142:255` | Ya, tutup tiket *(Teks tombol)* | TEXT | `14d-Admin-Dialog-Konfirmasi` | `88 × 20` | YA (Gagal) | YA |
| 12 | `142:266` | Anonimkan permanen *(Teks tombol)* | TEXT | `14d-Admin-Dialog-Konfirmasi` | `136 × 20` | YA (Gagal) | YA |
| 13 | `151:138` | Lanjut ke langkah 2 → *(Teks tombol)* | TEXT | `04-Panduan-Langkah1 - Mobile` | `143 × 20` | YA (Gagal) | YA |
| 14 | `63:101` | Kode tiket konsultasi * *(Label ber-reaksi)* | TEXT | `10-Konsultasi-Lacak - Desktop` | `147 × 20` | YA (Gagal) | YA |
| 15 | `69:38` | Kode keamanan (6 digit) * *(Label ber-reaksi)* | TEXT | `12-Admin-Login - Desktop` | `168 × 20` | YA (Gagal) | YA |
| 16 | `151:95` | Konsultasi dengan kantor ini → *(Teks tombol)* | TEXT | `03-Detail-Kantor - Mobile` | `206 × 20` | YA (Gagal) | YA |
| 17 | `70:89` | Penanggung jawab & tindak lanjut *(Label)* | TEXT | `14-Admin-Detail-Tiket` | `261 × 20` | YA (Gagal) | YA |
| 18 | `234:2811` | Konsultasi dengan kantor ini → *(Teks tombol)* | TEXT | `03b-Detail-Tanpa-Jam - Mobile` | `284 × 20` | YA (Gagal) | YA |
| 19 | `153:166` | Kode tiket atau PIN belum cocok *(Teks)* | TEXT | `10b-Lacak-Galat - Mobile` | `318 × 20` | YA (Gagal) | YA |
| 20 | `151:48` | Kantor Cabang Palembang *(Judul kartu)* | TEXT | `02-Direktori-Kantor - Mobile` | `324 × 20` | YA (Gagal) | YA |

- **Temuan Bagian 7:**
  - **`AUD-ACC-01` (P1 — SELESAI DI BATCH B1):**
    - **ID Node:** `122:7` (page `3:2`), `58:132`, `136:29`, `151:42`, `231:2531` (page `41:137`).
    - **Kutipan Atribut:** Placeholder `#94A3B8` di atas `#FFFFFF` bernilai **2,56:1** (GAGAL WCAG 2.2 SC 1.4.3; WCAG tidak membebaskan placeholder). Kolom pencarian pada `02-Direktori` Desktop/Mobile, `01-Beranda` Mobile, dan `02b` Mobile belum memiliki label terlihat.
    - **Aturan / FR:** WCAG 2.2 SC 1.4.3 & SC 3.3.2; `.agents/rules/project-rules.md` Poin 15.
    - **Tindakan Batch B1:** Warna placeholder `122:7` dinaikkan ke `#64748B` (4,76:1 AA, terikat token `slate/500`), dan label terlihat ditambahkan di atas semua kolom pencarian yang belum berlabel (`406:2937`–`406:2945`).
    - **Prioritas:** **P1**.
  - **`AUD-ACC-02` (P1):**
    - **ID Node:** `205:75`–`205:84` (Footer Mobile), `72:299`, `72:301`, serta tombol yang interaksinya ditempel di child `TEXT` alih-alih frame pembungkus (`151:46`, `151:138`, `151:95`, `142:247`, `142:255`, `142:266`).
    - **Kutipan Atribut:** 146 elemen interaktif efektif memiliki tinggi 15–20px (`< 24px` ambang WCAG 2.2 AA).
    - **Aturan / FR:** WCAG 2.2 SC 2.5.8 (Target Size Minimum `24 × 24 px`) dan target internal `44 × 44 px`.
    - **Saran:** Pindahkan `reactions` dari node `TEXT` ke frame tombol pembungkus (`>= 44px`), dan beri padding vertikal pada container tautan footer mobile (`205:75`–`205:83`) serta breadcrumb agar tinggi sentuh minimal `24px` (target internal `44px`).
    - **Prioritas:** **P1**.
  - **`AUD-ACC-03` (P1):**
    - **ID Node:** `70:158`, `70:164`, `70:176`, `70:214`, `70:220`, `70:226`, `70:232`, `70:238` (`15-Admin-Dasbor`) dan `63:186` (`16-Admin-Kantor`).
    - **Kutipan Atribut:** Warna teks `#16A34A` di atas latar `#FFFFFF` / hijau pucat menghasilkan kontras **3,29:1** (`< 4,5:1`).
    - **Aturan / FR:** WCAG 2.2 SC 1.4.3 Level AA.
    - **Saran:** Ganti warna teks status hijau menjadi `#166534` (Green-800, rasio 6,49:1) atau `#14532D` (`green/900`).
    - **Prioritas:** **P1**.

---

### 3.8 Bagian 8: Konsistensi Design System — **SEBAGIAN** (0 P0, 2 P1, 1 P2)
- **Temuan:**
  - **`AUD-SYS-01` (P1):**
    - **ID Node:** `100:3`, `234:2727` (`Inter Semi Bold`); `136:28`, `136:30` (`Inter Regular`); `136:27`, `I136:31;4:11`, `136:33`, `136:35`, `136:37`, `196:10`, dkk. (`Plus Jakarta Sans`) — total **11 dari 1.874 node teks** (*dihitung otomatis, belum diverifikasi alat lain*).
    - **Aturan / FR:** `docs/00-rancangan-sistem.md` Bagian 7.2 (tipografi tunggal `Public Sans`).
    - **Saran:** Ubah seluruh 11 node ke `Public Sans` dengan ketebalan setara.
    - **Prioritas:** **P1**.
  - **`AUD-SYS-02` (P1):**
    - **ID Node:** 245 node memakai `#01457D` mentah (mis. `I227:11;131:1366`, `58:28`, `58:35`, `58:40`, `58:45`) dan 61 node memakai `#0B4F8A` (mis. `131:365`, `141:40`, `92:3`, `378:2979`), sedangkan variabel resmi `color/brand/primary` (`VariableID:3:38`) bernilai `#0B4F8A` (`blue/800`).
    - **Aturan / FR:** Konsistensi Design System (satu token warna primer).
    - **Saran:** Tetapkan **satu token biru primer tunggal** (`color/brand/primary` — rekomendasi `#0B4F8A` sesuai variabel existing atau perbarui `blue/800` ke `#01457D` lalu ikat semua 306 fill ke variabel `color/brand/primary`).
    - **Prioritas:** **P1**.
  - **`AUD-SYS-03` (P2):**
    - **ID Node:** Berkas dokumen Figma (`0` Local Text Styles, `0` Local Paint Styles).
    - **Saran:** Daftarkan Text Styles baku agar inspeksi tipografi lebih konsisten.
    - **Prioritas:** **P2**.

---

### 3.9 Bagian 9: Kesiapan Serah Terima ke Laravel (Penilaian Khusus Figma) — **LULUS** (0 P0, 0 P1, 0 P2)
- **Pemetaan Layar Figma ke Rute Sitemap 7.1:**
  - `/` (`01-Beranda`), `/kantor` (`02`, `02b`), `/kantor/{slug}` (`03`, `03b`), `/panduan-santunan` (`04`, `05`, `06`, `06b`, `06c`), `/dasar-hukum` (`07a`), `/faq` (`07b`), `/berita` & `/berita/{slug}` (`07c`, `07d`), `/kanal-resmi` (`07e`), `/privasi` (`07f`), `/penafian` (`07g`), `/konsultasi` (`08`, `08b`, `09`), `/konsultasi/lacak` (`10`, `10b`, `10c`, `11`), `/admin/*` (`12`–`16`), dan galat `404`/`500` (`17`, `18`).
- **Komponen Berulang:** 51 komponen di halaman `3:2` bernama jelas (`Header`, `Footer`, `Button`, `Input`, `Select`, `Textarea`, `Checkbox`, `KotakInformasi`, `Badge`, `Breadcrumb`, `Stepper`, `Accordion`, `MessageBubble`, `PinInput`, `TicketTimeline`, `OfficeCard`, `Rating`).
- **Data Contoh Fiktif untuk Seeder:** Daftar kantor percontohan, tiket fiktif (`KS-20261118-7QF4`), dan skenario percakapan terdokumentasi di kanvas (dengan catatan perbaikan `AUD-DAT-01`).
- **Catatan Lingkup:** Implementasi *controller*, *Livewire*, *Filament*, dan *seeder* di Laravel **belum diverifikasi pada audit Figma ini; lihat audit Laravel**.

---

### 3.10 Bagian 10: Rekonsiliasi dengan Tahap A — **LULUS** (0 P0, 0 P1, 0 P2)
- Tahap A mencatat **59 layar** & **721 reaksi**; audit ini menemukan **61 layar** & **759 reaksi** (+2 layar `10b` & `10c` Desktop di Tahap B, +38 reaksi).
- Klaim Tahap A tentang **0 broken link** dan **0 dead-end** terkonfirmasi 100%, namun penelusuran per-node di Bagian 7 mengungkap **146 target sentuh efektif `< 24px`** (karena banyak reaksi ditempel pada child `TEXT` atau tautan footer tanpa padding) dan 11 node font sisa yang belum tertangkap di Tahap A.

---

## 4. Daftar Perbaikan Terpadu (Integrated Fix List)

### Batch B1 — Prioritas P0 & Placeholder/Label (SELESAI DIEKSEKUSI & DIVERIFIKASI)
1. **`AUD-RUL-01` (P0 — Selesai):** `63:35` (`06-Panduan-Hasil`) ditulis ulang tanpa kata kepastian + ditambah lencana JDIH (`406:2927`).
2. **`AUD-RUL-02` (P0 — Selesai):** `141:101`, `141:103`, `72:64`, `72:148`, `72:155`, `72:313`, `73:127`, `70:58`, `142:112`, `142:250`, `231:2590`, `231:2591`, `154:71` ditulis ulang (0 kemunculan `dijamin`, `pasti`, `disetujui`, `berhak`, `terindikasi`) + ditambah lencana JDIH (`406:2929`, `406:2931`, `406:2933`, `406:2935`).
3. **`AUD-ACC-01` (P1 — Selesai):** Placeholder `122:7` dinaikkan dari `#94A3B8` (2,56:1) ke `#64748B` (4,76:1 AA) + label terlihat ditambahkan pada `58:132`, `136:29`, `151:42`, `231:2531`.

### Batch B2 — Layar/State Baru & Status Siklus Tiket (P1 & P2 — Menunggu Arahan)
4. **`AUD-STA-01` (P1):** Tambah varian `13b-Admin-Kotak-Masuk-Kosong` (`69:71`).
5. **`AUD-STA-02` (P1):** Tambah status `"Menunggu Penanya (SLA Dijeda)"` dan `"Spam"` di `13-Admin-Kotak-Masuk`, serta perbaiki `14c` agar `"Dianonimkan"` bukan lencana status tiket.
6. **`AUD-FR-01` (P2):** Tambah frame opsional admin `AuditLog`, `Regulation`, `User` di Section `177:13`.
7. **`AUD-CONN-01` (P2):** Tambah catatan dokumentasi responsif mobile admin di luar frame Section `177:13`.

### Batch B3 — Konsistensi Design System & Aksesibilitas Target/Warna (P1 & P2 — Menunggu Arahan)
8. **`AUD-RUL-03` (P1):** Tambah baris penafian prototipe & klausul izin logo resmi pada Master Footer (`121:36`) dan `06c-Panduan-Cetak-A4` (`141:137`).
9. **`AUD-RUL-04` (P1):** Lengkapi lencana `"Sedang diverifikasi terhadap sumber resmi (JDIH)"` pada setiap blok angka nominal di `07a-Dasar-Hukum` (`72:2`) & `06c` (`141:154`).
10. **`AUD-ACC-02` (P1):** Perbaiki 146 elemen interaktif `< 24px` (pindahkan reaksi dari child `TEXT` ke frame tombol `>= 44px`, tambah padding tautan footer mobile & breadcrumb).
11. **`AUD-ACC-03` (P1):** Naikkan kontras 10 teks hijau `#16A34A` (3,29:1) di `15-Admin-Dasbor` & `16-Admin-Kantor` ke `#166534` (6,49:1).
12. **`AUD-SYS-01` (P1):** Konversi 11 node font `Inter`/`Plus Jakarta Sans` ke `Public Sans`.
13. **`AUD-SYS-02` (P1):** Satukan 245 fill `#01457D` dan 61 fill `#0B4F8A` ke satu token `color/brand/primary`.
14. **`AUD-SYS-03` (P2):** Publikasikan Local Text Styles pada panel Styles Figma.

### Batch B4 — Verifikasi Data Contoh & Teks (P1 & P2 — Menunggu Arahan)
15. **`AUD-DAT-01` (P1):** Verifikasi alamat/telepon kantor Sumsel terhadap daftar resmi atau ubah ke penanda simulasi yang jelas; ganti email login `staf.palembang@jasaraharja.co.id` ke domain fiktif aman.
16. **`AUD-RUL-05` (P2):** Tambah catatan pembeda buku rekening pada `141:163` (`06c-Panduan-Cetak-A4`).

---

## 5. Daftar Layar dan State Baru yang Perlu Ditambah

| Nama Layar / State | Tujuan | FR | Komponen Dipakai Ulang | Sambungan Dari / Ke |
|---|---|---|---|---|
| `13b-Admin-Kotak-Masuk-Kosong` | State antrean 0 tiket | FR-C5 | `Header`, `Card`, `Badge` | Dari `12-Admin-Login` / filter kosong &rarr; ke `15-Admin-Dasbor` |
| `16b-Admin-Regulasi-Hukum` *(P2)* | Kelola regulasi & verifikasi JDIH | FR-B4 | `Header`, `Table`, `Button` | Dari Menu Admin &rarr; kembali ke `13-Admin-Kotak-Masuk` |
| `16c-Admin-Jejak-Audit` *(P2)* | Daftar jejak audit aktivitas staf | FR-E3 | `Header`, `Table`, `Badge` | Dari Menu Admin &rarr; ke `14-Admin-Detail-Tiket` |
| `16d-Admin-Kelola-Pengguna` *(P2)* | Manajemen akun petugas cabang | FR-E2 | `Header`, `Table`, `Modal` | Dari Menu Admin &rarr; kembali ke `13-Admin-Kotak-Masuk` |

---

## 6. Hal yang Sengaja Tidak Diubah & Alasannya
1. **Pesan salah kode tiket atau PIN tetap generik** (*"Kode tiket atau PIN belum cocok"*) untuk mencegah enumerasi tiket.
2. **Peringatan PIN tampil satu kali** (`09-Konsultasi-Konfirmasi`) dan **durasi penguncian 15 menit** (`10c-Konsultasi-Lacak-Terkunci`) tetap dipertahankan demi keamanan & UU PDP.
3. **Label tombol aksi** (*"Cari Kantor"* / *"Terapkan Filter"*) sudah berbentuk kata kerja aktif.
4. **Banner atas tidak ditambahkan kembali** ke puncak frame karena dihapus atas keputusan penulis; penafian ditempatkan di footer (dan wajib dilengkapi di Batch B3 `AUD-RUL-03`).
5. **Fitur lampiran berkas (FR-C7)** tetap ditiadakan pada Fase 1 sesuai Keputusan Final Butir 9.

---

## 7. Perlu Dicek Manual
1. **Plugin Aksesibilitas Figma (Stark / Contrast):** Uji ulang kontras terhadap simulasi buta warna (*protanopia/deuteranopia*) dan verifikasi angka yang dihitung otomatis di laporan ini.
2. **Uji Prototipe di Ponsel Fisik (Figma Mirror):** Verifikasi kenyamanan area sentuh, *scrolling*, dan *soft keyboard* di layar 360px/390px.
3. **Urutan Fokus Keyboard (*Tab Order*):** Verifikasi urutan baca dan fokus `Tab` pada formulir, modal dialog, serta *screen reader* saat implementasi web.

---

## 8. Pernyataan Keadaan Berkas Figma
- **Sebelum Audit Baca-Saja:** 5.905 node (`0:1`: 227, `3:2`: 558, `3:3`: 181, `41:137`: 4.938, root: 1).
- **Sesudah Audit Baca-Saja (sebelum Batch B1):** 5.905 node — **tidak ada perubahan**.
- **Sesudah Eksekusi Batch B1 (atas instruksi eksplisit pengguna):** **5.925 node** (`41:137`: 4.958 node, +20 node dari 5 lencana JDIH + label kolom input terlihat; `3:2`: 558 node, mutasi warna placeholder `122:7` ke `#64748B`). Tidak ada perubahan pada Batch B2–B5 dan tidak ada commit Git.
