# Diagram Use Case (`use-case`)

Diagram berikut menggambarkan seluruh aktor dan interaksi use case (`U1` sampai `U13`) pada Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan, konsisten dengan Bagian 5 `docs/00-rancangan-sistem.md`.

```mermaid
flowchart LR
  P(["Pengunjung"])
  Q(["Penanya (Kode Tiket + PIN)"])
  O(["Petugas Layanan (officer)"])
  B(["Admin Kantor (branch_admin)"])
  S(["Admin Pusat (super_admin)"])

  subgraph Portal["Portal Informasi Kantor Cabang & Konsultasi Santunan"]
    U1("U1: Cari dan Lihat Profil Kantor")
    U2("U2: Gunakan Wizard Panduan Santunan")
    U3("U3: Baca Dasar Hukum, FAQ, dan Berita")
    U4("U4: Kirim Tiket Konsultasi")
    U5("U5: Lacak dan Balas Tiket")
    U6("U6: Beri Penilaian Layanan")
    U7("U7: Jawab dan Kelola Tiket Kantor")
    U8("U8: Eskalasi Tiket Antar Kantor")
    U9("U9: Kelola Profil dan Jam Layanan Kantor")
    U10("U10: Kelola Akun Petugas Kantor")
    U11("U11: Kelola Regulasi, Besaran, Dokumen, FAQ, Berita, dan Pengaturan")
    U12("U12: Kelola Semua Pengguna, Anonimisasi, dan Lihat Jejak Audit")
    U13("U13: Lihat Dasbor dan Ekspor Laporan Agregat")
  end

  P --> U1
  P --> U2
  P --> U3

  Q --> U4
  Q --> U5
  Q --> U6

  O --> U7
  O --> U8

  B --> U7
  B --> U8
  B --> U9
  B --> U10
  B --> U13

  S --> U7
  S --> U8
  S --> U9
  S --> U11
  S --> U12
  S --> U13

  U4 -.->|"include: pilih kantor"| U1
  U2 -.->|"extend: lanjut konsultasi"| U4
  U6 -.->|"include: verifikasi tiket"| U5
```
