# Perbandingan Layar Figma vs `docs/06-wireframe.md` & Pemeriksaan Aturan

## 1. Perbandingan Struktur Frame Figma vs Wireframe

| Layar | Status di Figma (`99UQUwRClEupbAUrZ1VBIt`) | Status di Prototipe HTML (`prototype/index.html`) | Catatan Selisih terhadap `docs/06-wireframe.md` |
| :--- | :--- | :--- | :--- |
| **Beranda (`/`)** | Tersedia di Desktop (`5:4`) & Mobile (`6:4`) | Tersedia (`#screen-beranda`) | Sesuai wireframe (Banner prototipe, Header slot logo Mode B, pencarian cepat, 3 jalur utama, Kotak Informasi Umum). |
| **Direktori & Detail Kantor (`/kantor`, `/kantor/{slug}`)** | Tersedia di Mobile (`6:23`) & Komponen `OfficeCard` (`4:22`) | Tersedia (`#screen-direktori`, `#screen-detail`) | Sesuai wireframe, menampilkan varian jam layanan belum terkonfirmasi secara netral tanpa status buka/tutup palsu. |
| **Wizard Panduan Santunan (`/panduan-santunan`)** | Tersedia di Desktop (`5:40`) & Mobile (`6:38`) | Tersedia (`#screen-wizard`) | Sesuai wireframe, Kotak Informasi Umum berada di bagian paling atas hasil sebelum daftar dokumen dan batas nominal. |
| **Konsultasi, Kode+PIN & Lacak Tiket (`/konsultasi`, `/konsultasi/lacak`)** | Tersedia di Desktop (`5:66`) | Tersedia (`#screen-konsultasi`, `#screen-lacak`) | Sesuai wireframe (peringatan larangan NIK/KK, Kode+PIN sekali tampil, pesan galat anti-enumerasi identik). |
| **Kotak Masuk Admin (`/admin`)** | Tersedia di Desktop (`5:66`) | Tersedia (`#screen-admin`) | Sesuai wireframe (tabel daftar tanpa data pribadi dan catatan internal berlabel khusus staf). |

---

## 2. Pemeriksaan Kepatuhan Aturan Proyek pada Layar Desain

| Layar | Pemeriksaan | Status | Catatan Bukti |
| :--- | :--- | :---: | :--- |
| Semua Layar Publik | Tidak ada kata terlarang (*"Anda berhak"*, *"pasti disetujui"*, *"pasti cair"*) | **Lulus** | Menggunakan istilah *"umumnya diminta"* dan *"batas nominal informatif"*. |
| Semua Layar Publik | Label `"Prototipe penelitian"` dan `KotakInformasi` tampil jelas | **Lulus** | Komponen `PrototypeBanner` (`4:4`) dan `KotakInformasi` (`4:6`) terpasang di atas konten. |
| Semua Layar | Data bertanda `"contoh"` | **Lulus** | Seluruh kantor, nominal, tanggal verifikasi, kode tiket, dan PIN diberi label `(contoh)`. |
| Semua Layar | Rasio kontras warna memenuhi WCAG 2.2 AA ($\ge 4,5:1$ teks, $\ge 3,0:1$ UI) | **Lulus** | Teks utama `17,8:1`, tombol primer `8,3:1`, batas input `4,8:1`. |
| Kotak Masuk Admin | Daftar tiket tidak menampilkan nama, email, telepon, subjek, atau isi pesan | **Lulus** | Hanya menampilkan Kode Tiket, Kantor, Topik, Skenario, Status, Petugas, dan SLA. |
