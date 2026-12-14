# Lembar Kerja Verifikasi Aturan Hukum & Santunan (`09-verifikasi-hukum.md`)

- **Penulis Dokumen / Mahasiswa:** Ghali Rahmat Ben Bela
- **Program Studi:** D-IV Manajemen Informatika
- **Jurusan:** Manajemen Informatika
- **Institusi:** Politeknik Negeri Sriwijaya (Polsri), Palembang
- **Tahun:** 2026
- **Status Basis Data:** Terverifikasi terhadap teks primer (`needs_verification = false`, `verified_at = 2026-12-14T00:00:00+00:00`)

---

## 1. Pendahuluan dan Hasil Verifikasi Teks Primer

Sesuai dengan Keputusan Proyek Butir 2 dan Batasan Faktual Penelitian Tugas Akhir, seluruh data aturan hukum, besaran santunan, dan batas waktu klaim pada portal ini bersumber murni dari teks peraturan perundang-undangan publik Republik Indonesia.

Pada tanggal **14 Desember 2026**, seluruh baris pada tabel `regulations` (6 peraturan), `benefit_rules` (24 aturan besaran santunan), dan `claim_rules` (3 aturan batas waktu klaim) telah diperiksa silang secara langsung terhadap naskah salinan resmi di portal **JDIH Kementerian Keuangan RI** (`jdih.kemenkeu.go.id`) dan **Database Peraturan JDIH BPK RI** (`peraturan.bpk.go.id`). Hingga Desember 2026 belum terdapat peraturan perubahan yang mencabut atau mengubah PMK No. 15/PMK.010/2017 maupun PMK No. 16/PMK.010/2017.

---

## 2. Matriks Verifikasi Peraturan Perundang-undangan (`regulations`)

| Kode Aturan | Judul Peraturan | Nomor & Tahun | Sumber Teks Primer Resmi | Tanggal Berlaku | Status Hukum | Status Verifikasi |
|---|---|---|---|---|---|---|
| `UU-33-1964` | Dana Pertanggungan Wajib Kecelakaan Penumpang | UU No. 33 Tahun 1964 | [JDIH BPK RI](https://peraturan.bpk.go.id/Details/50393/uu-no-33-tahun-1964) | 1964-12-31 (Pasal 10, LNRI 1964/137) | Aktif | Terverifikasi (2026-12-14) |
| `UU-34-1964` | Dana Kecelakaan Lalu Lintas Jalan | UU No. 34 Tahun 1964 | [JDIH BPK RI](https://peraturan.bpk.go.id/Details/50395/uu-no-34-tahun-1964) | 1964-12-31 (Pasal 9, LNRI 1964/138) | Aktif | Terverifikasi (2026-12-14) |
| `PP-17-1965` | Ketentuan-Ketentuan Pelaksanaan Dana Pertanggungan Wajib Kecelakaan Penumpang | PP No. 17 Tahun 1965 | [JDIH BPK RI](https://peraturan.bpk.go.id/Details/71305/pp-no-17-tahun-1965) | 1965-04-10 (Pasal 26, LNRI 1965/28) | Aktif | Terverifikasi (2026-12-14) |
| `PP-18-1965` | Ketentuan-Ketentuan Pelaksanaan Dana Kecelakaan Lalu Lintas Jalan | PP No. 18 Tahun 1965 | [JDIH BPK RI](https://peraturan.bpk.go.id/Details/71308/pp-no-18-tahun-1965) | 1965-04-10 (Pasal 24, LNRI 1965/29) | Aktif | Terverifikasi (2026-12-14) |
| `PMK-15-2017` | Besar Santunan & Iuran Wajib Kecelakaan Penumpang Umum | PMK No. 15/PMK.010/2017 | [JDIH Kemenkeu](https://jdih.kemenkeu.go.id/download/749aa018-9366-412f-9293-1b91eb0aafe1/15~PMK.010~2017Per.pdf) | 2017-06-01 (Pasal 12) | Aktif | Terverifikasi (2026-12-14) |
| `PMK-16-2017` | Besar Santunan & SWDKLLJ Lalu Lintas Jalan | PMK No. 16/PMK.010/2017 | [JDIH Kemenkeu](https://jdih.kemenkeu.go.id/download/b9bbf977-cfc8-4770-9ee7-76fa563eb6a0/16~PMK.010~2017Per.pdf) | 2017-06-01 (Pasal 10) | Aktif | Terverifikasi (2026-12-14) |

---

## 3. Matriks Verifikasi Besaran Santunan (`benefit_rules`)

### 3.1 Rezim Kecelakaan Lalu Lintas Jalan (`coverage_type: road_traffic` — PMK 16/PMK.010/2017)

| Kode Manfaat | Jenis Hak Santunan | Sifat Nominal | Nilai Plafon (Rp) | Rujukan Pasal Teks Primer | Penerima Hak yang Ditentukan | Status Verifikasi |
|---|---|---|---|---|---|---|
| `DEATH_ROAD` | Meninggal Dunia | Pasti (*Fixed*) | Rp50.000.000 | Pasal 3 ayat (2) huruf a | Ahli waris sah korban | Terverifikasi |
| `PERM_DISABILITY_ROAD` | Cacat Tetap | Persentase Maksimal | Rp50.000.000 | Pasal 3 ayat (2) huruf b | Korban (persentase Pasal 10 ayat (3) PP 18/1965) | Terverifikasi |
| `MEDICAL_ROAD` | Biaya Perawatan Luka | Maksimal (*Biaya Nyata*) | Rp20.000.000 | Pasal 3 ayat (2) huruf c angka 1 | RS faskes perawat / korban | Terverifikasi |
| `BURIAL_ROAD` | Biaya Penguburan | Pasti (*Fixed*) | Rp4.000.000 | Pasal 4 | Penyelenggara penguburan (tanpa ahli waris) | Terverifikasi |
| `AMBULANCE_ROAD` | Manfaat Tambahan Ambulans | Maksimal (*Biaya Nyata*) | Rp500.000 | Pasal 3 ayat (2) huruf c angka 2 | Faskes / penyedia ambulans ke faskes | Terverifikasi |
| `FIRST_AID_ROAD` | Manfaat Tambahan P3K | Maksimal (*Biaya Nyata*) | Rp1.000.000 | Pasal 3 ayat (2) huruf c angka 3 | Faskes / pertolongan pertama pada kecelakaan | Terverifikasi |

### 3.2 Rezim Penumpang Angkutan Umum (`coverage_type: public_transport` — PMK 15/PMK.010/2017)

| Moda Angkutan | Jenis Hak Santunan | Kode Manfaat | Nilai Plafon (Rp) | Rujukan Pasal Teks Primer | Catatan Pembeda Antarmoda | Status |
|---|---|---|---|---|---|---|
| **Darat** | Meninggal Dunia | `DEATH_PUB_LAND` | Rp50.000.000 | Pasal 3 ayat (2) huruf a | Bus, angkutan umum darat, kereta api | Terverifikasi |
| **Darat** | Cacat Tetap | `PERM_DISABILITY_PUB_LAND` | Rp50.000.000 | Pasal 3 ayat (2) huruf b | Persentase Pasal 10 ayat (3) PP 17/1965 | Terverifikasi |
| **Darat** | Biaya Perawatan Luka | `MEDICAL_PUB_LAND` | Rp20.000.000 | Pasal 3 ayat (2) huruf c angka 1 | Batas atas biaya perawatan nyata darat | Terverifikasi |
| **Darat** | Biaya Penguburan | `BURIAL_PUB_LAND` | Rp4.000.000 | Pasal 5 | Bila korban tanpa ahli waris | Terverifikasi |
| **Darat** | Manfaat Ambulans | `AMBULANCE_PUB_LAND` | Rp500.000 | Pasal 3 ayat (2) huruf c angka 2 | Biaya ambulans/kendaraan ke faskes | Terverifikasi |
| **Darat** | Manfaat P3K | `FIRST_AID_PUB_LAND` | Rp1.000.000 | Pasal 3 ayat (2) huruf c angka 3 | Biaya P3K | Terverifikasi |
| **Laut / Danau** | Meninggal Dunia | `DEATH_PUB_SEA` | Rp50.000.000 | Pasal 3 ayat (2) huruf a | Sungai/danau, feri/penyeberangan, laut | Terverifikasi |
| **Laut / Danau** | Cacat Tetap | `PERM_DISABILITY_PUB_SEA` | Rp50.000.000 | Pasal 3 ayat (2) huruf b | Persentase Pasal 10 ayat (3) PP 17/1965 | Terverifikasi |
| **Laut / Danau** | Biaya Perawatan Luka | `MEDICAL_PUB_SEA` | Rp20.000.000 | Pasal 3 ayat (2) huruf c angka 1 | Batas atas biaya perawatan nyata perairan | Terverifikasi |
| **Laut / Danau** | Biaya Penguburan | `BURIAL_PUB_SEA` | Rp4.000.000 | Pasal 5 | Bila korban tanpa ahli waris | Terverifikasi |
| **Laut / Danau** | Manfaat Ambulans | `AMBULANCE_PUB_SEA` | Rp500.000 | Pasal 3 ayat (2) huruf c angka 2 | Biaya ambulans/kendaraan ke faskes | Terverifikasi |
| **Laut / Danau** | Manfaat P3K | `FIRST_AID_PUB_SEA` | Rp1.000.000 | Pasal 3 ayat (2) huruf c angka 3 | Biaya P3K | Terverifikasi |
| **Udara** | Meninggal Dunia | `DEATH_PUB_AIR` | Rp50.000.000 | Pasal 4 ayat (2) huruf a | Penerbangan niaga nasional rute dalam negeri & angkutan haji udara (Pasal 9) | Terverifikasi |
| **Udara** | Cacat Tetap | `PERM_DISABILITY_PUB_AIR` | Rp50.000.000 | Pasal 4 ayat (2) huruf b | Persentase Pasal 10 ayat (3) PP 17/1965 | Terverifikasi |
| **Udara** | Biaya Perawatan Luka | `MEDICAL_PUB_AIR` | **Rp25.000.000** | Pasal 4 ayat (2) huruf c angka 1 | **Khusus angkutan udara plafon Rp25.000.000** | Terverifikasi |
| **Udara** | Biaya Penguburan | `BURIAL_PUB_AIR` | Rp4.000.000 | Pasal 5 | Bila korban tanpa ahli waris | Terverifikasi |
| **Udara** | Manfaat Ambulans | `AMBULANCE_PUB_AIR` | Rp500.000 | Pasal 4 ayat (2) huruf c angka 2 | Biaya ambulans/kendaraan ke faskes | Terverifikasi |
| **Udara** | Manfaat P3K | `FIRST_AID_PUB_AIR` | Rp1.000.000 | Pasal 4 ayat (2) huruf c angka 3 | Biaya P3K | Terverifikasi |

---

## 4. Matriks Verifikasi Aturan Batas Waktu Klaim (`claim_rules`)

| Kode Aturan | Judul Aturan | Durasi & Satuan | Rujukan Teks Primer Resmi | Makna Hukum & Prosedural | Status |
|---|---|---|---|---|---|
| `EXPIRATION_LIMIT_ROAD` | Kedaluwarsa Klaim Lalu Lintas Jalan | 6 Bulan | Pasal 18 ayat (1) huruf a PP No. 18/1965 | Hak atas pembayaran Dana gugur jika tuntutan tidak diajukan dalam waktu 6 bulan sesudah terjadinya kecelakaan lalu lintas jalan. | Terverifikasi |
| `EXPIRATION_LIMIT_PUB` | Kedaluwarsa Klaim Angkutan Umum | 6 Bulan | Pasal 16 jo. Pasal 18 ayat (1) huruf a PP No. 17/1965 | Tuntutan ganti kerugian pertanggungan harus diajukan dalam waktu 6 bulan sesudah terjadinya kecelakaan; hak gugur bila melewati batas tersebut. | Terverifikasi |
| `CLAIM_SUBMISSION_EXPIRY` | Batas Waktu Penagihan Pembayaran | 3 Bulan | Pasal 18 ayat (1) huruf c PP No. 18/1965 (serta Pasal 18 ayat (1) huruf c PP No. 17/1965) | Hak pembayaran gugur jika tidak direalisasikan dengan penagihan dalam waktu 3 bulan sesudah hak tersebut diakui, ditetapkan, atau disahkan. | Terverifikasi |

---

## 5. Pengelolaan Verifikasi di Panel Admin Filament

1. Pada menu **Regulasi & Hukum -> Peraturan Perundangan**, `super_admin` dapat memverifikasi ulang regulasi melalui aksi **Verifikasi JDIH** (`regulation.verified`) serta mengelola aturan batas waktu terkait pada tabel relasi **Aturan Batas Waktu & Prosedur Klaim** lengkap dengan aksi **Verifikasi JDIH** (`claim_rule.verified`).
2. Pada menu **Regulasi & Hukum -> Besaran Santunan**, `super_admin` dapat menandai verifikasi tiap komponen santunan melalui aksi **Verifikasi JDIH** (`benefit_rule.verified`) maupun menerbitkan versi aturan baru tanpa menimpa histori (`benefit_rule.versioned`).
3. Apabila terdapat aturan baru yang ditandai `needs_verification = true`, antarmuka publik (`/panduan-santunan`, `/panduan-santunan/cetak`, `/dasar-hukum`, dan `/faq`) secara otomatis menampilkan penanda *"Sedang diverifikasi terhadap sumber resmi (JDIH)"*.
