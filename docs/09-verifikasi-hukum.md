# Lembar Kerja Verifikasi Aturan Hukum & Santunan (`09-verifikasi-hukum.md`)

- **Penulis Dokumen / Mahasiswa:** Ghali Rahmat Ben Bela
- **NIM:** 062440833380
- **Program Studi:** D-IV Manajemen Informatika
- **Jurusan:** Manajemen Informatika
- **Institusi:** Politeknik Negeri Sriwijaya (Polsri), Palembang
- **Tahun:** 2026
- **Status Basis Data Awal:** `needs_verification = true`, `verified_at = null`

---

## 1. Pendahuluan dan Tujuan Lembar Kerja

Sesuai dengan Keputusan Proyek Butir 2 dan Batasan Faktual Penelitian Tugas Akhir, seluruh data aturan hukum, besaran santunan, dan batas waktu klaim pada portal ini bersumber murni dari teks peraturan perundang-undangan publik Republik Indonesia. 

Untuk menjaga integritas akademik dan mencegah misinformasi publik, seluruh baris awal pada tabel `regulations`, `benefit_rules`, dan `claim_rules` diberi penanda status `needs_verification = true` dan `verified_at = null`. Lembar kerja ini menjadi instrumen verifikasi mandiri yang wajib diperiksa silang oleh penulis terhadap teks primer resmi (portal JDIH Kementerian Keuangan RI dan Database Peraturan BPK RI) sebelum pelaksanaan UAT (*User Acceptance Testing*) dan sidang Tugas Akhir.

---

## 2. Matriks Verifikasi Peraturan Perundang-undangan (`regulations`)

| Kode Aturan | Judul Peraturan | Nomor & Tahun | Sumber Teks Primer Resmi | Tanggal Berlaku | Status Awal | Status Verifikasi |
|---|---|---|---|---|---|---|
| `UU-33-1964` | Dana Pertanggungan Wajib Kecelakaan Penumpang | UU No. 33 Tahun 1964 | [JDIH BPK RI](https://peraturan.bpk.go.id/Details/50849/uu-no-33-tahun-1964) | 1964-11-28 | Aktif | Perlu Verifikasi |
| `UU-34-1964` | Dana Kecelakaan Lalu Lintas Jalan | UU No. 34 Tahun 1964 | [JDIH BPK RI](https://peraturan.bpk.go.id/Details/50850/uu-no-34-tahun-1964) | 1964-11-28 | Aktif | Perlu Verifikasi |
| `PP-17-1965` | Ketentuan Pelaksanaan Dana Pertanggungan Wajib Kecelakaan Penumpang | PP No. 17 Tahun 1965 | [JDIH BPK RI](https://peraturan.bpk.go.id/Details/51296/pp-no-17-tahun-1965) | 1965-04-06 | Aktif | Perlu Verifikasi |
| `PP-18-1965` | Ketentuan Pelaksanaan Dana Kecelakaan Lalu Lintas Jalan | PP No. 18 Tahun 1965 | [JDIH BPK RI](https://peraturan.bpk.go.id/Details/51297/pp-no-18-tahun-1965) | 1965-04-06 | Aktif | Perlu Verifikasi |
| `PMK-15-2017` | Besar Santunan & Iuran Wajib Kecelakaan Penumpang Umum | PMK No. 15/PMK.010/2017 | [JDIH Kemenkeu](https://jdih.kemenkeu.go.id/download/749aa018-9366-412f-9293-1b91eb0aafe1/15~PMK.010~2017Per.pdf) | 2017-06-01 | Aktif | Perlu Verifikasi |
| `PMK-16-2017` | Besar Santunan & SWDKLLJ Lalu Lintas Jalan | PMK No. 16/PMK.010/2017 | [JDIH Kemenkeu](https://jdih.kemenkeu.go.id/download/b9bbf977-cfc8-4770-9ee7-76fa563eb6a0/16~PMK.010~2017Per.pdf) | 2017-06-01 | Aktif | Perlu Verifikasi |

---

## 3. Matriks Verifikasi Besaran Santunan (`benefit_rules`)

### 3.1 Rezim Kecelakaan Lalu Lintas Jalan (`coverage_type: road_traffic` — PMK 16/2017)

| Kode Manfaat | Jenis Hak Santunan | Sifat Nominal | Nilai Plafon (Rp) | Rujukan Pasal Teks Primer | Penerima Hak yang Ditentukan | Catatan Verifikasi |
|---|---|---|---|---|---|---|
| `DEATH_ROAD` | Meninggal Dunia | Pasti (*Fixed*) | Rp50.000.000 | Pasal 3 ayat (1) huruf a | Ahli waris sah korban | Sesuai teks primer PMK 16/2017 |
| `PERM_DISABILITY_ROAD` | Cacat Tetap | Persentase Maksimal | Rp50.000.000 | Pasal 3 ayat (1) huruf b | Korban yang bersangkutan | Sesuai persentase tabel cacat PP 18/1965 |
| `MEDICAL_ROAD` | Biaya Perawatan Luka | Maksimal (*Biaya Nyata*) | Rp20.000.000 | Pasal 3 ayat (1) huruf c | RS faskes perawat / korban | Penggantian biaya perawatan nyata |
| `BURIAL_ROAD` | Biaya Penguburan | Pasti (*Fixed*) | Rp4.000.000 | Pasal 4 | Penyelenggara pemakaman | Hanya jika korban tidak punya ahli waris |
| `AMBULANCE_ROAD` | Manfaat Tambahan Ambulans | Maksimal (*Biaya Nyata*) | Rp500.000 | Pasal 3 ayat (1) huruf d | Faskes / penyedia ambulans | Transportasi darurat dari TKP ke RS |
| `FIRST_AID_ROAD` | Manfaat Tambahan P3K | Maksimal (*Biaya Nyata*) | Rp1.000.000 | Pasal 3 ayat (1) huruf e | Faskes / penolong pertama | Tindakan darurat P3K di faskes pertama |

### 3.2 Rezim Penumpang Angkutan Umum (`coverage_type: public_transport` — PMK 15/2017)

| Moda Angkutan | Jenis Hak Santunan | Kode Manfaat | Nilai Plafon (Rp) | Rujukan Pasal Teks Primer | Catatan Pembeda Antarmoda |
|---|---|---|---|---|---|
| **Darat** | Meninggal Dunia | `DEATH_PUB_LAND` | Rp50.000.000 | Pasal 3 ayat (1) huruf a | Berlaku untuk bus, travel resmi, kereta api |
| **Darat** | Cacat Tetap | `PERM_DISABILITY_PUB_LAND` | Rp50.000.000 | Pasal 3 ayat (1) huruf b | Maksimal persentase tabel cacat PP 17/1965 |
| **Darat** | Biaya Perawatan Luka | `MEDICAL_PUB_LAND` | Rp20.000.000 | Pasal 3 ayat (1) huruf c angka 1 | Batas atas biaya nyata darat |
| **Darat** | Biaya Penguburan | `BURIAL_PUB_LAND` | Rp4.000.000 | Pasal 4 | Bila tanpa ahli waris |
| **Darat** | Manfaat Ambulans | `AMBULANCE_PUB_LAND` | Rp500.000 | Pasal 3 ayat (1) huruf d | Biaya transportasi ambulans darurat |
| **Darat** | Manfaat P3K | `FIRST_AID_PUB_LAND` | Rp1.000.000 | Pasal 3 ayat (1) huruf e | Biaya P3K |
| **Laut / Danau** | Meninggal Dunia | `DEATH_PUB_SEA` | Rp50.000.000 | Pasal 3 ayat (1) huruf a | Kapal feri penyeberangan, kapal laut |
| **Laut / Danau** | Cacat Tetap | `PERM_DISABILITY_PUB_SEA` | Rp50.000.000 | Pasal 3 ayat (1) huruf b | Maksimal persentase tabel cacat PP 17/1965 |
| **Laut / Danau** | Biaya Perawatan Luka | `MEDICAL_PUB_SEA` | Rp20.000.000 | Pasal 3 ayat (1) huruf c angka 1 | Batas atas biaya nyata perairan |
| **Laut / Danau** | Biaya Penguburan | `BURIAL_PUB_SEA` | Rp4.000.000 | Pasal 4 | Bila tanpa ahli waris |
| **Laut / Danau** | Manfaat Ambulans | `AMBULANCE_PUB_SEA` | Rp500.000 | Pasal 3 ayat (1) huruf d | Biaya transportasi ambulans darurat |
| **Laut / Danau** | Manfaat P3K | `FIRST_AID_PUB_SEA` | Rp1.000.000 | Pasal 3 ayat (1) huruf e | Biaya P3K |
| **Udara** | Meninggal Dunia | `DEATH_PUB_AIR` | Rp50.000.000 | Pasal 3 ayat (1) huruf a | Penerbangan niaga berjadwal/charter sah |
| **Udara** | Cacat Tetap | `PERM_DISABILITY_PUB_AIR` | Rp50.000.000 | Pasal 3 ayat (1) huruf b | Maksimal persentase tabel cacat PP 17/1965 |
| **Udara** | Biaya Perawatan Luka | `MEDICAL_PUB_AIR` | **Rp25.000.000** | Pasal 3 ayat (1) huruf c angka 2 | **Khusus angkutan udara plafon Rp25.000.000** |
| **Udara** | Biaya Penguburan | `BURIAL_PUB_AIR` | Rp4.000.000 | Pasal 4 | Bila tanpa ahli waris |
| **Udara** | Manfaat Ambulans | `AMBULANCE_PUB_AIR` | Rp500.000 | Pasal 3 ayat (1) huruf d | Biaya transportasi ambulans darurat |
| **Udara** | Manfaat P3K | `FIRST_AID_PUB_AIR` | Rp1.000.000 | Pasal 3 ayat (1) huruf e | Biaya P3K |

---

## 4. Matriks Verifikasi Aturan Batas Waktu Klaim (`claim_rules`)

| Kode Aturan | Judul Aturan | Durasi & Satuan | Rujukan Teks Primer Resmi | Makna Hukum & Prosedural |
|---|---|---|---|---|
| `EXPIRATION_LIMIT_ROAD` | Kedaluwarsa Klaim Lalu Lintas Jalan | 6 Bulan | Pasal 10 PP No. 18/1965 | Permohonan santunan gugur jika tidak diajukan dalam tempo 6 bulan sejak kecelakaan. |
| `EXPIRATION_LIMIT_PUB` | Kedaluwarsa Klaim Angkutan Umum | 6 Bulan | Pasal 10 PP No. 17/1965 | Permohonan santunan gugur jika tidak diajukan dalam tempo 6 bulan sejak kecelakaan. |
| `CLAIM_SUBMISSION_EXPIRY` | Batas Waktu Penagihan Pembayaran | 3 Bulan | Pasal 10 ayat (2) PP No. 18/1965 | Hak pembayaran santunan yang telah disetujui gugur jika tidak ditagih dalam 3 bulan. |

---

## 5. Prosedur Verifikasi Mandiri oleh Penulis Sebelum UAT

1. Penulis membuka tautan teks primer resmi pada kolom *Sumber Teks Primer Resmi*.
2. Memeriksa konsistensi angka nominal, batasan pasal, serta definisi ahli waris dengan tabel database.
3. Melalui panel admin Filament (halaman Verifikasi Peraturan), `super_admin` melakukan klik aksi *"Tandai Terverifikasi"*, yang secara otomatis memperbarui kolom `verified_at` menjadi waktu pemeriksaan dan mengubah `needs_verification` menjadi `false`.
4. Seluruh histori verifikasi tercatat pada tabel `audit_logs`.
