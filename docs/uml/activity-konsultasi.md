# Activity Diagram: Alur Layanan Konsultasi Klaim (`activity-konsultasi`)

Diagram aktivitas berikut menggunakan *swimlane* (`subgraph`) per aktor untuk menggambarkan alur pengiriman konsultasi, penanganan oleh petugas kantor, eskalasi, hingga pelacakan dan penilaian oleh penanya.

```mermaid
flowchart TD
  subgraph Penanya["Penanya (Masyarakat)"]
    A1(["Mulai"]) --> A2["Buka halaman /konsultasi"]
    A2 --> A3["Pilih kantor tujuan (atau Layanan Pusat), topik, isi form, & centang persetujuan"]
    A3 --> A4["Kirim formulir konsultasi"]
    A7["Simpan Kode Tiket & PIN 6 digit (tampil satu kali)"] --> A8["Buka /konsultasi/lacak & masukkan Kode Tiket + PIN"]
    A11["Baca balasan petugas"] --> A12{"Perlu membalas lagi?"}
    A12 -->|Ya| A13["Kirim pesan balasan penanya"]
    A12 -->|Tidak| A14["Beri penilaian kepuasan (1-5) & komentar opsional"]
    A14 --> A15(["Selesai"])
  end

  subgraph Sistem["Sistem Portal (Laravel + PostgreSQL)"]
    A4 --> S1{"Validasi input, honeypot, & throttle lolos?"}
    S1 -->|Tidak| S2["Tampilkan pesan galat validasi"]
    S2 --> A3
    S1 -->|Ya| S3["Normalisasi kontak kosong ke null, enkripsi data pribadi, & hash PIN"]
    S3 --> S4["Simpan tiket (status = new) & antrekan email notifikasi"]
    S4 --> A7
    S4 --> P1
    A8 --> S5{"Cek RateLimiter & kecocokan Kode + PIN"}
    S5 -->|Gagal / Terkunci| S6["Tampilkan pesan galat identik (anti-enumerasi)"]
    S6 --> A8
    S5 -->|Berhasil| S7["Buat sesi akses tiket sementara & tampilkan pesan publik (is_internal = false)"]
    S7 --> A11
    A13 --> S8["Enkripsi balasan, ubah status ke in_progress, & antrekan notifikasi ke petugas"]
    S8 --> P4
  end

  subgraph Petugas["Petugas / Admin Kantor Tujuan"]
    P1["Terima notifikasi & buka kotak masuk kantor (/admin)"] --> P2["Buka detail tiket (catat audit consultation.viewed)"]
    P2 --> P3{"Kewenangan kantor ini?"}
    P3 -->|Bukan, perlu eskalasi| P3E["Pilih kantor induk/tujuan & isi catatan alasan wajib"]
    P3E --> SE["Pindahkan office_id, catat riwayat kantor, & cabut akses kantor asal"]
    SE --> P1
    P3 -->|Ya| P4["Ambil tiket (status = in_progress)"]
    P4 --> P5["Tulis balasan publik (atau catatan internal) & pilih status"]
    P5 --> S9["Enkripsi pesan, catat first_response_at (bila pertama), ubah status (answered / waiting_requester)"]
    S9 --> S10["Antrekan email pemberitahuan balasan (tanpa isi pesan)"]
    S10 --> A8
  end
```
