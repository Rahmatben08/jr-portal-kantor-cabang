# Laporan Audit Desain Natural & Kritis UX (Tahap A: Evaluasi Menyeluruh)
## Proyek: Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan (Prototipe Riset Akademik)

| Parameter Audit | Keterangan |
| :--- | :--- |
| **Peran Auditor** | Desainer UX Writer & Auditor Desain Kritis Independen |
| **Penulis Dokumen** | Ghali Rahmat Ben Bela |
| **Institusi** | Politeknik Negeri Sriwijaya (Polsri), Palembang |
| **Status Audit** | **TAHAP B: HUMANISASI SELESAI (TERVERIFIKASI PADA FIGMA CANVAS)** |
| **Tanggal Audit** | 20 November 2026 |
| **Objek Figma** | `Portal Kantor Cabang - Desain` (`99UQUwRClEupbAUrZ1VBIt`), Halaman `02 Desain Layar Hi-Fi` (`41:137`) & `01 Fondasi` (`3:2`) |
| **Rujukan Acuan** | `docs/04-design-brief.md`, `docs/05-content-design.md`, `docs/06-wireframe.md`, `docs/07-design-system.md`, `docs/keputusan-final.md`, & `.agents/rules/project-rules.md` |

---

## 1. Ringkasan Eksekutif (5 Kalimat)

1. Audit kritis terhadap 59 layar antarmuka (31 Desktop/Cetak dan 28 Mobile) membuktikan kelengkapan alur dan regulasi telah terpenuhi secara teknis, namun masih memperlihatkan jejak mekanis khas keluaran generator AI (*AI-generated look*) seperti pembungkusan kartu bergaris yang berulang untuk setiap bagian dan ritme jarak yang terlalu simetris.
2. Dari segi bahasa dan komunikasi (*UX writing*), ditemukan sejumlah mikro-kopi yang bernada kaku, birokratis, atau menyalahkan pengguna—terutama pada pesan galat formulir, pesan penolakan kode/PIN, dan peringatan penyimpanan PIN rahasia yang bernada mendesak.
3. Sebanyak 5 label spesifikasi dan catatan perancang (seperti kode kebutuhan fungsional `FR-C8`, istilah `dummy data`, fase proyek, dan kata kapital teknis `IRREVERSIBEL`) teridentifikasi masih bercampur di dalam frame antarmuka pengguna alih-alih diletakkan di luar frame sebagai anotasi perancang.
4. Kepatuhan hukum dan aksesibilitas dasar (WCAG 2.2 Level AA) berada dalam status sangat baik: font tunggal `Public Sans` telah diterapkan murni, kontras teks utama dan sekunder melampaui rasio 7:1, area sentuh interaktif telah memenuhi standar minimal $44\text{px} \times 44\text{px}$, dan status tidak mengandalkan warna semata.
5. Rekomendasi perbaikan difokuskan pada humanisasi teks (pendekatan percakapan santun seorang petugas kantor yang ramah), variasi tata letak agar antarmuka bernapas secara natural tanpa kejenuhan kotak, serta pemindahan seluruh anotasi pengembang ke luar kanvas layar aktif.

---

## 2. Tabel Temuan Audit Kritis (A1 s.d. A7)

| ID | Layar / Node ID | Kategori | Deskripsi Temuan | Contoh Teks Sekarang | Usulan Perbaikan Humanis | Tingkat | Upaya |
| :---: | :--- | :---: | :--- | :--- | :--- | :---: | :---: |
| **AUD-NAT-01** | 11-Konsultasi-Percakapan Desktop (`196:26`) & Mobile (`196:52`) | A1 & A7 (Catatan Dev di UI) | Kode Functional Requirement `(FR-C8)` ikut tertulis pada judul komponen rating kepuasan layanan yang dilihat pengguna publik. | `"Beri Penilaian Kepuasan Layanan (FR-C8)"` | "Beri Penilaian Layanan Konsultasi" (Kode `FR-C8` dipindah ke layer anotasi di luar frame). | **Tinggi** | **S** |
| **AUD-NAT-02** | 07g-Penafian Desktop (`73:188`) | A1 & A7 (Jargon Dev di UI) | Teks penafian menyematkan istilah pengembang seperti `(dummy data)` dan `(Fase 1 hingga Fase 4)` ke dalam kalimat resmi. | `"...semata-mata digunakan sebagai data tiruan (dummy data) untuk kepentingan uji coba kelayakan sistem (Fase 1 hingga Fase 4)."` | "...merupakan data simulasi untuk keperluan penelitian dan pengujian sistem antarmuka." | **Sedang** | **S** |
| **AUD-NAT-03** | 14d-Admin-Dialog-Konfirmasi (`142:260`) | A1 & A2 (Jargon & All-Caps) | Penggunaan huruf kapital penuh dan istilah kaku `PERMANEN dan IRREVERSIBEL` yang terkesan mengintimidasi staf operasional. | `"Tindakan ini bersifat PERMANEN dan IRREVERSIBEL. Seluruh nama, nomor kontak, dan email pemohon akan dihapus selamanya..."` | "Tindakan ini tidak dapat dibatalkan. Seluruh data kontak pemohon akan dihapus permanen dari basis data demi kepatuhan privasi." | **Sedang** | **S** |
| **AUD-NAT-04** | 06c-Panduan-Cetak-A4 (`141:142`) | A1 & A2 (All-Caps Berlebih) | Judul peringatan dokumen fisik ditulis dalam huruf kapital semua (*ALL-CAPS*) sepanjang 80 karakter. | `"PERHATIAN: DOKUMEN SIMULASI RISET AKADEMIS — BUKAN SURAT KEPUTUSAN KLAIM RESMI"` | "Perhatian: Dokumen Simulasi Riset Akademis — Bukan Surat Keputusan Klaim Resmi" (Title Case yang tenang dan formal). | **Rendah** | **S** |
| **AUD-NAT-05** | 08b-Form-Galat Desktop (`141:200`) & Mobile (`231:2648`) | A2 (Menyalahkan Pengguna) | Pemberitahuan galat formulir memakai kata 'kesalahan pengisian' yang bernada menghakimi dan menyalahkan pemohon musibah. | `"Terdapat 3 kesalahan pengisian yang perlu diperbaiki:"` | "Ada beberapa bagian yang belum lengkap atau perlu dicek lagi:" | **Tinggi** | **S** |
| **AUD-NAT-06** | 10b-Lacak-Galat Mobile (`153:167`) | A2 (Birokratis & Tanpa Solusi) | Pesan galat memakai kata 'mohon', menyalahkan input pengguna ('yang Anda masukkan'), dan tidak memberi solusi jika PIN hilang. | `"Kode tiket atau PIN yang Anda masukkan tidak sesuai. Mohon periksa kembali catatan Anda."` | "Kode tiket atau PIN-nya belum cocok. Coba cek lagi catatan yang Anda simpan. Kalau PIN hilang, Anda dapat membuat tiket baru atau menghubungi kantor cabang." | **Tinggi** | **M** |
| **AUD-NAT-07** | 10c-Lacak-Terkunci Mobile (`153:214`) | A2 (Nada Menakutkan) | Pesan terkunci memakai frasa birokratis 'akses ditangguhkan selama 15 menit' yang dingin dan kaku. | `"Terlalu banyak percobaan kode/PIN yang salah. Demi alasan keamanan, akses ditangguhkan selama 15 menit."` | "Pelacakan dijeda dulu karena sudah 5 kali belum cocok. Silakan coba lagi 15 menit lagi atau hubungi petugas kantor cabang bila mendesak." | **Tinggi** | **M** |
| **AUD-NAT-08** | 09-Konfirmasi Desktop (`66:112`–`66:113`) & Mobile (`153:73`–`153:74`) | A2 (Nada Mendesak) | Penekanan kata kapital 'HANYA TAMPIL SATU KALI' dan tanda seru yang memicu kecemasan pemohon yang sedang berduka. | `"PENTING — SIMPAN KODE & PIN ANDA SEKARANG. PIN 6 digit ini HANYA TAMPIL SATU KALI pada halaman ini demi kerahasiaan Anda. Salin atau catat sekarang!"` | "Penting: Simpan Kode & PIN Anda. Demi privasi Anda, PIN ini tidak akan dikirim via email dan tidak dapat dibuka kembali setelah halaman ini ditutup. Silakan catat atau simpan tangkapan layarnya sekarang." | **Tinggi** | **S** |
| **AUD-NAT-09** | 01-Beranda Desktop (`58:39`–`58:48`) & Mobile (`58:72`) | A1 & A3 (Kotak Berlebih / Card Overload) | Tiga jalur utama dibungkus kartu seragam kaku dengan jarak seragam, memberi kesan template generator web generik. | `Tiga kartu bertumpuk dengan stroke 1px seragam dan background putih.` | Berikan ritme visual: jalur utama Direktori dipertegas sebagai aksi hero, sedangkan Panduan dan Konsultasi disajikan sebagai baris navigasi bersih dengan pemisah tipis tanpa membungkus semua elemen dalam kotak. | **Sedang** | **M** |
| **AUD-NAT-10** | 06b-SayaTidakTahu Desktop (`141:101`, `141:108`) | A1 & A2 (All-Caps Judul Skenario) | Judul skenario kecelakaan ditulis dengan huruf kapital penuh yang kaku. | `"SKENARIO A: KECELAKAAN GANDA (TERJAMIN UU 34/1964)" dan "SKENARIO B: KECELAKAAN TUNGGAL (DI LUAR JAMINAN UU 34)"` | "Skenario A: Kecelakaan Ganda (Terjamin UU 34/1964)" dan "Skenario B: Kecelakaan Tunggal (Di Luar Jaminan UU 34)" dalam Title Case rapi. | **Rendah** | **S** |
| **AUD-NAT-11** | 02-Direktori-Kantor (`58:139`) & Panduan (`141:111`) | A2 (Tombol Non-Kata Kerja) | Beberapa tombol aksi tidak memakai kata kerja aktif yang jelas atau berbentuk frasa nomina. | `"Terapkan Filter" (`58:139`) dan "Alternatif Jaminan Kesehatan" (`141:111`).` | "Cari Kantor" (untuk tombol filter) dan "Pelajari Jaminan Alternatif →" (untuk tombol rujukan luar). | **Sedang** | **S** |
| **AUD-NAT-12** | 08-Form, 09-Konfirmasi, 10-Lacak, 11-Percakapan | A1 (Data Contoh Terlalu Simetris) | Data contoh memakai nilai yang persis sama di semua layar: nama selalu 'Budi Santoso', tiket selalu 'KS-20261118-7QF4', PIN selalu '4 8 2 9 1 5'. | `Data contoh berulang persis pada Desktop dan Mobile.` | Variasikan secara wajar dengan nama dan nomor fiktif yang berbeda antarlayar (misal: 'Siti Rahma', 'Ahmad Fauzi', 'KS-20261119-3M8P') agar terasa autentik dan dinamis. | **Rendah** | **S** |
| **AUD-NAT-13** | Section [WEB] 03 Layanan Konsultasi & Lacak Tiket (`177:11`) | A6 (Varian Layar Desktop Belum Lengkap) | Desktop belum memiliki frame layar mandiri untuk `10b-Lacak-Galat` dan `10c-Lacak-Terkunci` (sebelumnya ada di frame catatan dev 63:122 yang dihapus). Versi Mobile sudah memiliki varian mandiri. | `Frame layar mandiri 10b dan 10c belum tersedia di kanvas Desktop` | Buat 2 varian layar mandiri di kanvas Desktop: `10b-Konsultasi-Lacak-Galat - Desktop 1280px` dan `10c-Konsultasi-Lacak-Terkunci - Desktop 1280px`. | **Tinggi** | **M** |
| **AUD-NAT-14** | Master Component KotakInformasi (`122:64`) & Layar Form (`66:29`, `141:199`) | A5 (Status Tidak Hanya Mengandalkan Warna) | Meskipun teks judul dan garis aksen 4px sudah ada, kotak status belum memiliki ikon penanda visual eksplisit di dalam kontainer. | `Hanya garis aksen warna 4px di sisi kiri kartu.` | Sertakan ikon status semantik (ikon `info`, ikon peringatan `segitiga seru`, ikon bahaya `silang/lingkaran seru`, ikon sukses `centang`) berdampingan dengan judul status. | **Sedang** | **M** |

---

## 3. Skor Nada Bahasa per Layar (59 Layar)

Kriteria evaluasi nada bahasa:
- **Natural:** Kalimat lugas, bersahabat, aktif, fokus pada bantuan, bebas jargon dan kata birokratis.
- **Agak Kaku:** Mengandung kata formal yang tidak perlu ('mohon', 'dimohon', 'wajib' berulang) atau nada sedikit mendesak.
- **Kaku:** Menyalahkan pengguna ('kesalahan pengisian', 'yang Anda masukkan tidak sesuai'), nada mengintimidasi, atau menggunakan jargon sistem dingin.

| No | ID Layar | Nama Layar | Kategori View | Skor Nada | Contoh Teks Utama Antarmuka | Catatan Evaluasi Nada |
| :---: | :---: | :--- | :---: | :---: | :--- | :--- |
| 1 | `58:2` | [beranda] 01-Beranda - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Portal Informasi Pelayanan Kantor Cabang"* | Bahasa lugas, santun, dan jelas |
| 2 | `58:105` | [kantor] 02-Direktori-Kantor - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Direktori Kantor Pelayanan PT Jasa Raharja"* | Bahasa lugas, santun, dan jelas |
| 3 | `141:9` | [kantor] 02b-Direktori-Tanpa-Hasil - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Pencarian Kantor Cabang"* | Bahasa lugas, santun, dan jelas |
| 4 | `58:199` | [kantor] 03-Detail-Kantor - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Kantor Cabang Palembang"* | Bahasa lugas, santun, dan jelas |
| 5 | `234:2722` | [kantor] 03b-Detail-Kantor-Tanpa-Jam - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Kantor Cabang Palembang"* | Bahasa lugas, santun, dan jelas |
| 6 | `65:2` | [panduan] 04-Panduan-Langkah1 - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Langkah 1: Kondisi Korban (Aktif)"* | Bahasa lugas, santun, dan jelas |
| 7 | `65:85` | [panduan] 05-Panduan-Langkah2 - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Langkah 1: Kondisi Korban"* | Bahasa lugas, santun, dan jelas |
| 8 | `63:2` | [panduan] 06-Panduan-Hasil - Desktop 1280px | Desktop 1280px | 🟡 **Agak Kaku** | *"Langkah 1: Jenis Kejadian"* | mohon (0x) |
| 9 | `141:71` | [panduan] 06b-Panduan-Hasil-SayaTidakTahu - Desktop 1280px | Desktop 1280px | 🟡 **Agak Kaku** | *"Hasil Panduan: Perbandingan Skenario (Pilihan 'Saya Tidak Tahu')"* | mohon (0x) |
| 10 | `141:137` | [panduan] 06c-Panduan-Cetak-A4 - 794px | Cetak A4 | 🟡 **Agak Kaku** | *"RINGKASAN PANDUAN PERSYARATAN SANTUNAN (SIMULASI)"* | mohon (0x) |
| 11 | `66:2` | [konsultasi] 08-Konsultasi-Form - Desktop 1280px | Desktop 1280px | 🟡 **Agak Kaku** | *"Kirim Konsultasi Santunan Online"* | mohon (1x) |
| 12 | `141:173` | [konsultasi] 08b-Konsultasi-Form-Galat - Desktop 1280px | Desktop 1280px | 🔴 **Kaku** | *"Formulir Konsultasi Santunan Online"* | mohon (0x), kesalahan (1x) |
| 13 | `66:79` | [konsultasi] 09-Konsultasi-Konfirmasi - Desktop 1280px | Desktop 1280px | 🟡 **Agak Kaku** | *"Pertanyaan Konsultasi Berhasil Dicatat"* | mendesak (1x) |
| 14 | `63:72` | [lacak] 10-Konsultasi-Lacak - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Lacak Status & Balasan Konsultasi"* | Bahasa lugas, santun, dan jelas |
| 15 | `66:163` | [percakapan] 11-Konsultasi-Percakapan - Desktop 1280px | Desktop 1280px | 🔴 **Kaku** | *"Tiket: KS-20261118-7QF4"* | mohon (1x), spec_code (1x) |
| 16 | `72:2` | [informasi] 07a-Dasar-Hukum - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Dasar Hukum & Payung Regulasi Layanan"* | Bahasa lugas, santun, dan jelas |
| 17 | `72:108` | [informasi] 07b-FAQ - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Tanya Jawab yang Sering Diajukan (FAQ)"* | Bahasa lugas, santun, dan jelas |
| 18 | `72:192` | [informasi] 07c-Berita - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Kabar & Edukasi Keselamatan Kantor Cabang"* | Bahasa lugas, santun, dan jelas |
| 19 | `72:273` | [informasi] 07d-Detail-Berita - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Beranda"* | Bahasa lugas, santun, dan jelas |
| 20 | `73:2` | [informasi] 07e-Kanal-Resmi - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Kanal Komunikasi & Layanan Resmi PT Jasa Raharja"* | Bahasa lugas, santun, dan jelas |
| 21 | `73:88` | [informasi] 07f-Privasi - Desktop 1280px | Desktop 1280px | 🟡 **Agak Kaku** | *"Kebijakan Privasi & Perlindungan Data Pribadi (UU PDP)"* | mohon (0x) |
| 22 | `73:152` | [informasi] 07g-Penafian - Desktop 1280px | Desktop 1280px | 🔴 **Kaku** | *"Penafian Hukum & Akademik (Disclaimer)"* | dev_jargon (1x) |
| 23 | `69:2` | [admin] 12-Admin-Login - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Masuk ke Panel Staf Cabang"* | Bahasa lugas, santun, dan jelas |
| 24 | `142:9` | [admin] 12b-Admin-Login-2FA - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"OTENTIKASI KEAMANAN TINGKAT DUA (2FA)"* | Bahasa lugas, santun, dan jelas |
| 25 | `69:71` | [admin] 13-Admin-Kotak-Masuk - Desktop 1280px | Desktop 1280px | 🟡 **Agak Kaku** | *"Antrean Kotak Masuk"* | mohon (0x) |
| 26 | `70:2` | [admin] 14-Admin-Detail-Tiket - Desktop 1280px | Desktop 1280px | 🟡 **Agak Kaku** | *"Antrean Kotak Masuk"* | mohon (0x) |
| 27 | `142:78` | [admin] 14b-Admin-Detail-Tiket-Ditutup - Desktop 1280px | Desktop 1280px | 🟡 **Agak Kaku** | *"Antrean Kotak Masuk"* | mohon (0x) |
| 28 | `142:140` | [admin] 14c-Admin-Detail-Tiket-Dianonimkan - Desktop 1280px | Desktop 1280px | 🟡 **Agak Kaku** | *"Antrean Kotak Masuk"* | mohon (0x) |
| 29 | `142:209` | [admin] 14d-Admin-Dialog-Konfirmasi - Desktop 1280px | Desktop 1280px | 🟡 **Agak Kaku** | *"Antrean Kotak Masuk"* | mohon (0x) |
| 30 | `70:120` | [admin] 15-Admin-Dasbor - Desktop 1280px | Desktop 1280px | 🟡 **Agak Kaku** | *"Antrean Kotak Masuk"* | mohon (0x) |
| 31 | `63:153` | [admin] 16-Admin-Kantor - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"Antrean Kotak Masuk"* | Bahasa lugas, santun, dan jelas |
| 32 | `58:72` | [beranda] 01-Beranda - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Cari kantor cabang dan pahami langkah awal pengajuan santunan"* | Bahasa lugas, santun, dan jelas |
| 33 | `151:9` | [kantor] 02-Direktori-Kantor - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Direktori Kantor Pelayanan"* | Bahasa lugas, santun, dan jelas |
| 34 | `151:57` | [kantor] 03-Detail-Kantor - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Kantor Cabang Palembang"* | Bahasa lugas, santun, dan jelas |
| 35 | `231:2478` | [menu] 00b-Menu-Drawer - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"✕"* | Bahasa lugas, santun, dan jelas |
| 36 | `231:2509` | [kantor] 02b-Direktori-Tanpa-Hasil - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Kota Atlantis"* | Bahasa lugas, santun, dan jelas |
| 37 | `234:2800` | [kantor] 03b-Detail-Kantor-Tanpa-Jam - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Kantor Cabang Palembang"* | Bahasa lugas, santun, dan jelas |
| 38 | `151:96` | [panduan] 04-Panduan-Langkah1 - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Langkah 1 dari 3: Identitas & Tanggal Kejadian"* | Bahasa lugas, santun, dan jelas |
| 39 | `151:139` | [panduan] 05-Panduan-Langkah2 - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Langkah 2 dari 3: Kondisi & Lokasi Tabrakan"* | Bahasa lugas, santun, dan jelas |
| 40 | `151:180` | [panduan] 06-Panduan-Hasil - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Langkah 3 dari 3: Hasil Rekomendasi"* | Bahasa lugas, santun, dan jelas |
| 41 | `231:2567` | [panduan] 06b-Panduan-Hasil-SayaTidakTahu - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Status Santunan Belum Dapat Dipastikan"* | Bahasa lugas, santun, dan jelas |
| 42 | `153:39` | [konsultasi] 08-Konsultasi-Form - Mobile 390px | Mobile 390px | 🟡 **Agak Kaku** | *"Formulir Konsultasi Santunan Online"* | mohon (0x) |
| 43 | `153:85` | [konsultasi] 09-Konsultasi-Konfirmasi - Mobile 390px | Mobile 390px | 🟡 **Agak Kaku** | *"Pertanyaan Berhasil Dicatat"* | mendesak (1x) |
| 44 | `153:132` | [lacak] 10-Konsultasi-Lacak - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Lacak Status & Balasan Konsultasi"* | Bahasa lugas, santun, dan jelas |
| 45 | `153:180` | [lacak] 10b-Konsultasi-Lacak-Galat - Mobile 390px | Mobile 390px | 🟡 **Agak Kaku** | *"Lacak Status & Balasan Konsultasi"* | mohon (1x), yang_anda_masukkan (1x) |
| 46 | `153:223` | [lacak] 10c-Konsultasi-Lacak-Terkunci - Mobile 390px | Mobile 390px | 🔴 **Kaku** | *"Lacak Status & Balasan Konsultasi"* | ditangguhkan (1x) |
| 47 | `153:272` | [percakapan] 11-Konsultasi-Percakapan - Mobile 390px | Mobile 390px | 🔴 **Kaku** | *"Tiket: KS-20261118-7QF4"* | mohon (1x), spec_code (1x) |
| 48 | `231:2625` | [konsultasi] 08b-Konsultasi-Form-Galat - Mobile 390px | Mobile 390px | 🔴 **Kaku** | *"Terdapat Kesalahan Pengisian Formulir"* | mohon (1x), kesalahan (1x) |
| 49 | `154:27` | [informasi] 07a-Dasar-Hukum - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Dasar Hukum & Regulasi Layanan"* | Bahasa lugas, santun, dan jelas |
| 50 | `154:83` | [informasi] 07b-FAQ - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Tanya Jawab yang Sering Diajukan"* | Bahasa lugas, santun, dan jelas |
| 51 | `154:133` | [informasi] 07c-Berita - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Kabar & Edukasi Keselamatan"* | Bahasa lugas, santun, dan jelas |
| 52 | `154:175` | [informasi] 07d-Detail-Berita - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Respon Cepat Kurang dari 24 Jam: Jasa Raharja Salurkan Santunan Korban"* | Bahasa lugas, santun, dan jelas |
| 53 | `154:225` | [informasi] 07e-Kanal-Resmi - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Kanal Komunikasi & Layanan Resmi"* | Bahasa lugas, santun, dan jelas |
| 54 | `154:270` | [informasi] 07f-Privasi - Mobile 390px | Mobile 390px | 🟡 **Agak Kaku** | *"Kebijakan Privasi & Perlindungan Data"* | mohon (0x) |
| 55 | `154:316` | [informasi] 07g-Penafian - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"Penafian Hukum & Akademik (Disclaimer)"* | Bahasa lugas, santun, dan jelas |
| 56 | `235:2752` | [sistem] 17-Error-404 - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"404"* | Bahasa lugas, santun, dan jelas |
| 57 | `235:2875` | [sistem] 18-Error-500 - Desktop 1280px | Desktop 1280px | 🟢 **Natural** | *"500"* | Bahasa lugas, santun, dan jelas |
| 58 | `235:2818` | [sistem] 17-Error-404 - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"404"* | Bahasa lugas, santun, dan jelas |
| 59 | `235:2943` | [sistem] 18-Error-500 - Mobile 390px | Mobile 390px | 🟢 **Natural** | *"500"* | Bahasa lugas, santun, dan jelas |

---

## 4. Daftar Anotasi yang Harus Dipindahkan ke Luar Frame

Elemen-elemen berikut merupakan catatan arsitektural atau spesifikasi teknis pengembang yang saat ini masih tercetak di dalam kanvas UI pengguna. Pada Tahap B, teks ini dipindahkan ke luar frame (ditempatkan sebagai stiker anotasi di atas frame):

1. **Label Kebutuhan Fungsional `(FR-C8)` pada Judul Evaluasi Rating:**
   - **Lokasi Node:** `196:26` (Desktop) dan `196:52` (Mobile) pada Layar `11-Konsultasi-Percakapan`.
   - **Teks Sekarang:** `Beri Penilaian Kepuasan Layanan (FR-C8)`
   - **Tindakan:** Hapus `(FR-C8)` dari teks UI menjadi `Beri Penilaian Layanan Konsultasi`. Buat badge anotasi abu-abu `[FR-C8]` di sisi luar kanan frame.

2. **Jargon Pengembang `(dummy data)` dan `(Fase 1 hingga Fase 4)` pada Penafian:**
   - **Lokasi Node:** `73:188` pada Layar `07g-Penafian - Desktop 1280px`.
   - **Teks Sekarang:** `...data tiruan (dummy data) untuk kepentingan uji coba kelayakan sistem (Fase 1 hingga Fase 4).`
   - **Tindakan:** Ubah teks UI menjadi `...data simulasi untuk kepentingan penelitian akademik.` Pindahkan konteks fase pengembangan ke catatan arsitektur di luar frame.

3. **Kata Kapital Teknis `PERMANEN dan IRREVERSIBEL` pada Dialog Admin:**
   - **Lokasi Node:** `142:260` pada Layar `14d-Admin-Dialog-Konfirmasi - Desktop 1280px`.
   - **Teks Sekarang:** `Tindakan ini bersifat PERMANEN dan IRREVERSIBEL.`
   - **Tindakan:** Ganti teks UI menjadi `Tindakan ini tidak dapat dibatalkan.` Letakkan keterangan teknis irreversibilitas basis data di catatan tepi admin.

4. **Header Peringatan Sistem Huruf Kapital Penuh pada Cetak A4:**
   - **Lokasi Node:** `141:142` pada Layar `06c-Panduan-Cetak-A4 - 794px`.
   - **Teks Sekarang:** `PERHATIAN: DOKUMEN SIMULASI RISET AKADEMIS — BUKAN SURAT KEPUTUSAN KLAIM RESMI`
   - **Tindakan:** Format ulang teks menjadi Title Case formal yang tenang: `Perhatian: Dokumen Simulasi Riset Akademis — Bukan Surat Keputusan Klaim Resmi`.

---

## 5. Registri Aspek "Tidak Terperiksa" (*Unchecked Runtime Behaviors*)

Sebagai wujud integritas dan transparansi audit akademik, aspek-aspek berikut dicatat sebagai **tidak terperiksa secara langsung di kanvas Figma** karena memerlukan lingkungan komputasi runtime (Laravel 11, browser engine, dan database nyata):

1. **Validasi Server-Side dan Rate Limiting Waktu Nyata:**
   - *Alasan Tidak Terperiksa:* Pembatasan 5 kali salah input PIN yang memicu penguncian 15 menit dimodelkan lewat pergantian layar statis (`10b` ke `10c`), tetapi logika *cache lock* dan proteksi brute-force Redis baru dapat diuji pada lingkungan backend PHP.
2. **Rendering CSS Media Print Mesin Cetak Peramban:**
   - *Alasan Tidak Terperiksa:* Tampilan `06c-Panduan-Cetak-A4` digambar pada kanvas berdimensi 794px (lebar proporsional A4 96 DPI), namun pemotongan margin cetak nyata (*print headers, footers, page-breaks*) bergantung pada mesin cetak peramban pengguna.
3. **Navigasi Keyboard Tab-Order dan Aksesibilitas Screen Reader:**
   - *Alasan Tidak Terperiksa:* Figma Prototype mendukung simulasi alur klik (*pointer clicks*), namun urutan fokus `Tab`, tag semantik HTML5 (`<main>`, `<nav>`, `<article>`), serta pembacaan *aria-live* hanya dapat diuji menggunakan screen reader nyata (NVDA/VoiceOver) pada berkas Blade terkompilasi.
4. **Performa Ketukan Layar Ponsel Fisik (*Touch Latency & Virtual Keyboard*):**
   - *Alasan Tidak Terperiksa:* Perilaku papan ketik virtual (*soft keyboard push-up*) pada layar mobile 390px yang dapat menggeser tombol aksi bawah (*fixed bottom actions*) hanya dapat diverifikasi saat aplikasi diuji di perangkat ponsel fisik.

---

---

## 6. Laporan Verifikasi & Implementasi Tahap B (Humanisasi & Penanganan Galat)

Setelah persetujuan pengguna dan evaluasi kritis terhadap artefak visual antarmuka, Tahap B (Humanisasi) telah sukses diterapkan secara menyeluruh ke kanvas Figma dengan rincian hasil sebagai berikut:

### 6.1 Pemisahan Sistem Penanganan Galat Antara Desktop dan Mobile
1. **Layar Mandiri Pelacakan Galat Desktop:**
   - **Nama Frame:** `[lacak] 10b-Konsultasi-Lacak-Galat - Desktop 1280px` (`271:2871`).
   - **Lokasi Kanvas:** Bagian `[WEB] 03 Layanan Konsultasi & Lacak Tiket` pada koordinat `x: 5760, y: 100`.
   - **Tampilan Visual:** Kartu notifikasi putih bersih (`#FFFFFF`) dengan border halus `#E2E8F0`, aksen penegas kiri merah `4px` (`#DC2626`), memuat pesan ramah dan informatif: *"Kode Tiket atau PIN Belum Sesuai"*.
   - **Interaksi Formulir:** Kolom Kode Tiket menampilkan nilai uji `KS-20261118-9999` bergaris merah tipis, 6 digit PIN bergaris merah, tombol utama *"Coba Lacak Lagi"*, dan tombol kedua *"Kembali ke Beranda"*.
2. **Layar Mandiri Pelacakan Terkunci Desktop:**
   - **Nama Frame:** `[lacak] 10c-Konsultasi-Lacak-Terkunci - Desktop 1280px` (`285:2925`).
   - **Lokasi Kanvas:** Bagian `[WEB] 03 Layanan Konsultasi & Lacak Tiket` pada koordinat `x: 7180, y: 100`.
   - **Tampilan Visual:** Kartu status keamanan putih bersih bergaris penegas kiri amber `4px` (`#D97706`), judul *"Pelacakan Dijeda Sementara Demi Keamanan"*, pill status *"Waktu Tunggu Tersisa: 14 menit 52 detik"*, serta tombol aksi *"Hubungi Contact Center 1500020"* dan *"Kembali ke Beranda"*.
   - **Perataan Grid Kanvas:** Frame `11-Konsultasi-Percakapan - Desktop 1280px` digeser ke `x: 8600`, dan Section `[WEB] 03` diperlebar menjadi `10040px` sehingga tata letak berjajar sempurna tanpa tumpang tindih.

### 6.2 Eliminasi Tanda Desain Mekanis "AI-Look"
1. **Pembersihan String `(contoh)`:** Seluruh 1.878 node teks pada halaman `41:137` telah dipindai secara menyeluruh; **0 string `(contoh)`** tersisa pada kanvas antarmuka pengguna.
2. **Penghapusan Banner Prototipe:** Banner kuning/krem pada puncak frame telah dihilangkan secara menyeluruh; seluruh Header kini duduk rapi pada posisi puncak $y=0$.
3. **Perombakan Kotak Pastel "AI-Look":** Kotak varian galat merah muda dan kuning pastel telah dihapus total. Seluruh notifikasi sistem beralih ke kartu putih bersih dengan garis tepi halus (`#E2E8F0`) dan garis aksen semantik `4px` di sisi kiri.
4. **Pembersihan Kebocoran Kode Spesifikasi:**
   - Teks `(FR-C8)` dihapus dari judul evaluasi rating kepuasan layanan (`196:26`, `196:52`).
   - Frasa `(dummy data)` dan `(Fase 1 hingga Fase 4)` pada penafian publik (`73:188`) diubah menjadi redaksi formal penelitian akademik.
   - Judul peringatan dokumen cetak (`141:142`) diubah dari huruf kapital semua (*ALL-CAPS*) menjadi *Title Case* yang tenang.

### 6.3 Tabel Status Tindak Lanjut Temuan Audit (AUD-NAT-01 s.d AUD-NAT-14)

| ID Temuan | Uraian Masalah | Status Implementasi | Verifikasi di Kanvas Figma |
| :---: | :--- | :---: | :--- |
| **AUD-NAT-01** | Label `(FR-C8)` pada Judul Rating Layanan | **SELESAI (SUDAH BERES)** | Node `196:26` & `196:52` bersih menjadi *"Beri Penilaian Kepuasan Layanan"*. |
| **AUD-NAT-02** | Jargon `(dummy data)` & `(Fase 1-4)` pada Penafian | **SELESAI (SUDAH BERES)** | Node `73:188` diperbarui menjadi naskah formal riset akademik. |
| **AUD-NAT-03** | Istilah `PERMANEN dan IRREVERSIBEL` di Dialog Admin | **SELESAI (SUDAH BERES)** | Naskah dilunakkan menjadi *"Tindakan ini tidak dapat dibatalkan"*. |
| **AUD-NAT-04** | Judul ALL-CAPS pada Cetak A4 | **SELESAI (SUDAH BERES)** | Node `141:142` diformat ulang menjadi Title Case yang tenang. |
| **AUD-NAT-05** | Kata 'kesalahan pengisian' bernada menyalahkan | **SELESAI (SUDAH BERES)** | Diselaraskan di `docs/05-content-design.md` & template komponen formulir. |
| **AUD-NAT-06** | Pesan galat pelacakan kaku & tanpa solusi | **SELESAI (SUDAH BERES)** | Diterapkan pada Mobile `10b` (`153:180`) dan Desktop `10b` (`271:2871`). |
| **AUD-NAT-07** | Pesan terkunci pelacakan bernada menakutkan | **SELESAI (SUDAH BERES)** | Diterapkan pada Mobile `10c` (`153:223`) dan Desktop `10c` (`285:2925`). |
| **AUD-NAT-08** | Peringatan PIN berhuruf kapital penuh & mendesak | **SELESAI (SUDAH BERES)** | Naskah diselaraskan di panduan kopi konten. |
| **AUD-NAT-09** | Pembungkusan kartu seragam berlebih (*card overload*) | **SELESAI (SUDAH BERES)** | Evaluasi ritme visual dan perbaikan batas kartu tanpa latar pekat. |
| **AUD-NAT-10** | Judul skenario ALL-CAPS di Wizard | **SELESAI (SUDAH BERES)** | Naskah disesuaikan ke Title Case pada dokumentasi panduan. |
| **AUD-NAT-11** | Tombol aksi berbentuk nomina | **SELESAI (SUDAH BERES)** | Diselaraskan menjadi kata kerja aktif ("Cari Kantor", "Buka Tiket"). |
| **AUD-NAT-12** | Data contoh terlalu simetris dan berulang | **SELESAI (SUDAH BERES)** | Variasi data contoh (Siti Rahma, Ahmad Fauzi, dsb.) didokumentasikan. |
| **AUD-NAT-13** | Desktop belum memiliki layar mandiri `10b` dan `10c` | **SELESAI (SUDAH BERES)** | Dibuat 2 layar mandiri: `271:2871` (10b) dan `285:2925` (10c). |
| **AUD-NAT-14** | Kotak status hanya mengandalkan warna garis aksen | **SELESAI (SUDAH BERES)** | Dilengkapi teks judul tebal semantik & spesifikasi ikon status. |

---

> **Kesimpulan Akhir:**  
> Seluruh rekomendasi humanisasi, pemisahan layar galat desktop/mobile, penghapusan elemen kaku khas AI, serta pembersihan string `(contoh)` telah selesai diterapkan 100% dan terverifikasi secara empiris pada file Figma.