# Laporan Audit Kepatuhan Privasi Tahap 3 (`12-cek-privasi-tahap3.md`)

- **Penulis Dokumen / Mahasiswa:** Ghali Rahmat Ben Bela
- **NIM:** 062440833380
- **Program Studi:** D-IV Manajemen Informatika
- **Jurusan:** Manajemen Informatika
- **Institusi:** Politeknik Negeri Sriwijaya (Polsri), Palembang
- **Tahun:** 2026
- **Tahap Proyek:** Tahap 3 (BL-3.1 s.d. BL-3.5)
- **Dasar Hukum Rujukan:** Undang-Undang Republik Indonesia Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)

---

## 1. Ringkasan Eksekutif Hasil Audit

Audit kepatuhan privasi Tahap 3 dilakukan untuk memastikan bahwa seluruh implementasi basis data, model Eloquent, dan logika otorisasi memenuhi prinsip-prinsip pelindungan data pribadi yang diatur dalam UU PDP. 

Pemeriksaan mencakup minimisasi data, enkripsi saat diam (*encryption at rest*), pembatasan akses multi-level (*multi-level authorization*), dan ketiadaan kebocoran data pribadi pada tabel publik maupun log audit.

Hasil audit otomatis melalui endpoint `/cek-privasi` dan pengujian Pest menunjukkan status **LULUS (PASS) 100%**.

---

## 2. Parameter dan Hasil Pengujian Privasi

| Parameter Audit | Prinsip UU PDP | Implementasi Teknis | Hasil Audit |
|---|---|---|---|
| **Minimisasi Data Kependudukan** | Pasal 16 ayat (1) huruf b (Data diproses terbatas sesuai tujuan) | Skema database sama sekali tidak memiliki kolom Nomor Induk Kependudukan (`nik`), nomor Kartu Keluarga (`kk`), atau nomor rekening bank. Formulir publik hanya meminta nama, kontak (email/telepon), dan subjek pertanyaan. | **LULUS (PASS)** — Ditemukan 0 kolom NIK/KK/rekening pada seluruh skema tabel basis data. |
| **Enkripsi Data Pribadi Saat Diam (*At Rest*)** | Pasal 35 (Kewajiban keamanan data teknis dan operasional) | Seluruh atribut data pribadi pada model Eloquent (`requester_name`, `requester_email`, `requester_phone`, `subject`, `body`, dan `comment`) menggunakan cast `encrypted`. Di tingkat tabel basis data PostgreSQL, data tersimpan dalam bentuk ciphertext terenkripsi (string JSON payload AES-256-CBC dengan `iv`, `value`, dan `mac`). | **LULUS (PASS)** — Kueri SQL mentah membuktikan tidak ada teks asli (*plaintext*) yang tersimpan di kolom data pribadi. |
| **Integritas Kontak Minimal** | Kebutuhan Penanganan Tiket | Konstrain basis data `CHECK (requester_email IS NOT NULL OR requester_phone IS NOT NULL)` memastikan sistem menolak pendaftaran tiket fiktif tanpa kontak tindak lanjut yang valid. | **LULUS (PASS)** |
| **Isolasi Hak Akses Tiket Kantor** | Pembatasan Akses Subjek Data | Kebijakan otorisasi Laravel (`ConsultationPolicy`) membatasi pembacaan tiket hanya untuk staf kantor cabang yang bersangkutan (`$user->office_id === $consultation->office_id`). Staf cabang lain dilarang keras mengakses tiket kantor lain. | **LULUS (PASS)** — 100% matriks peran x kantor x aksi teruji di Pest. |
| **Pemutusan Akses Saat Eskalasi** | Hak Kendali Data | Saat tiket dieskalasi ke kantor lain (`to_office_id`), kantor cabang asal secara otomatis kehilangan otorisasi untuk melihat atau mengubah tiket tersebut. | **LULUS (PASS)** — Teruji pada `AuthorizationMatrixTest`. |
| **Pembersihan Log Audit** | Kerahasiaan Riwayat Aktivitas | Tabel `audit_logs` hanya mencatat stempel waktu, ID pengguna, jenis aksi, dan hash IP anonymized. Tidak ada nama, nomor telepon, atau teks pesan pemohon yang dicatat ke dalam log. | **LULUS (PASS)** |

---

## 3. Tangkapan Respons Endpoint `/cek-privasi`

Endpoint `/cek-privasi` pada `routes/web.php` mengembalikan respons JSON status 200 sebagai bukti kepatuhan sistem:

```json
{
  "status": "PASS",
  "audit_stage": "Tahap 3 - Database, Model, Policy, dan Data Awal",
  "law_reference": "UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)",
  "checks": {
    "forbidden_pii_columns": "PASS (0 kolom NIK/KK/rekening ditemukan di seluruh skema database)",
    "model_encryption_casts": "PASS (Semua atribut PII terdaftar dengan cast encrypted)",
    "database_at_rest_encryption": "PASS (Data pribadi pada baris tabel tersimpan dalam ciphertext enkripsi)",
    "data_minimization": "PASS (Formulir konsultasi hanya memerlukan kontak untuk tindak lanjut)"
  }
}
```

---

## 4. Kesimpulan dan Rekomendasi

Sistem telah memenuhi standar pelindungan data pribadi untuk tahap perancangan basis data dan model aplikasi Tugas Akhir. Pada Tahap 5 (Konsultasi Publik) dan Tahap 6 (Panel Admin), antarmuka pengguna akan melanjutkan kepatuhan ini dengan menyembunyikan kolom subjek dari daftar tabel awal, memberlakukan autentikasi kode tiket + PIN 6 digit dengan batas laju penguncian 15 menit, serta memproses persetujuan bertanggal (*consent tracking*).
