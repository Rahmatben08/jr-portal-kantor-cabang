# Activity Diagram: Wizard Panduan Santunan (`activity-panduan`)

Diagram aktivitas berikut menggambarkan alur penggunaan Wizard Panduan Santunan 3 langkah beserta resolusi aturan dari database menggunakan *swimlane* (`subgraph`) antara Pengunjung dan Sistem Portal.

```mermaid
flowchart TD
  subgraph Pengunjung["Pengunjung"]
    U1(["Mulai"]) --> U2["Buka halaman /panduan-santunan"]
    U2 --> U3["Langkah 1: Pilih kondisi korban (A, B, C, atau D)"]
    U3 --> U4["Langkah 2: Pilih jenis perlindungan (Angkutan Umum / Lalu Lintas Jalan / Tidak Tahu) & kota opsional"]
    U4 --> U5["Tekan tombol Lihat Panduan"]
    U6["Baca Kotak Informasi Umum (penafian), daftar dokumen, batas waktu, batas nominal informatif, & dasar hukum"] --> U7["Centang daftar dokumen yang sudah disiapkan (di sisi klien)"]
    U7 --> U8{"Tindakan lanjutan?"}
    U8 -->|Cetak / Simpan PDF| U9["Cetak daftar dokumen beserta penafian & tanggal"]
    U8 -->|Kirim Konsultasi| U10["Buka /konsultasi (skenario & kantor otomatis terisi)"]
    U8 -->|Cari Kantor| U11["Buka /kantor"]
    U9 --> U12(["Selesai"])
    U10 --> U12
    U11 --> U12
  end

  subgraph Sistem["Sistem Portal (GuideResolver + PostgreSQL)"]
    U5 --> S1{"Pilihan kondisi & perlindungan valid?"}
    S1 -->|Tidak| S2["Tampilkan pesan validasi (role=alert)"]
    S2 --> U3
    S1 -->|Ya| S3["Perbarui query string URL agar hasil dapat dibagikan"]
    S3 --> S4{"Nilai coverage_type?"}
    S4 -->|public_transport atau road_traffic| S5["Ambil dokumen skenario, claim_rules, & benefit_rules aktif sesuai coverage_type"]
    S4 -->|unknown (Tidak tahu)| S6["Ambil aturan untuk kedua rezim perlindungan secara berdampingan"]
    S5 --> S7["Ambil dasar hukum (regulations), tanggal verifikasi, & kantor aktif sesuai kota (bila diisi)"]
    S6 --> S7
    S7 --> S8{"Ada baris dengan needs_verification = true?"}
    S8 -->|Ya| S9["Tandai baris terkait dengan lencana 'Informasi sedang diverifikasi terhadap sumber resmi'"]
    S8 -->|Tidak| S10["Siapkan tampilan hasil lengkap dengan Kotak Informasi Umum di bagian atas"]
    S9 --> S10
    S10 --> U6
  end
```
