# Bukti Verifikasi Regulasi & Nominal Santunan

Seluruh nominal santunan (`benefit_rules`) dan batas waktu (`claim_rules`) pada portal dicocokkan secara visual terhadap salinan PDF resmi dari **JDIH Kemenkeu** (`jdih.kemenkeu.go.id`) dan **JDIH BPK** (`peraturan.bpk.go.id`).

| Kode | Nilai | Pasal / Ayat | Halaman PDF | URL Sumber | Tanggal Verifikasi | Bukti |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `DEATH_ROAD` | Rp50.000.000 (`fixed`) | PMK 16/2017 Pasal 3 ayat (2) huruf a | Hal. 4 | https://jdih.kemenkeu.go.id/download/934d9eef-ccdb-4b60-89b9-ee768b653808/16~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `PERM_DISABILITY_ROAD` | Maks. Rp50.000.000 (`percent_of_max`) | PMK 16/2017 Pasal 3 ayat (2) huruf b | Hal. 4 | https://jdih.kemenkeu.go.id/download/934d9eef-ccdb-4b60-89b9-ee768b653808/16~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `MEDICAL_ROAD` | Maks. Rp20.000.000 (`max`) | PMK 16/2017 Pasal 3 ayat (2) huruf c angka 1 | Hal. 4 | https://jdih.kemenkeu.go.id/download/934d9eef-ccdb-4b60-89b9-ee768b653808/16~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `AMBULANCE_ROAD` | Maks. Rp500.000 (`max`) | PMK 16/2017 Pasal 3 ayat (2) huruf c angka 2 | Hal. 4 | https://jdih.kemenkeu.go.id/download/934d9eef-ccdb-4b60-89b9-ee768b653808/16~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `FIRST_AID_ROAD` | Maks. Rp1.000.000 (`max`) | PMK 16/2017 Pasal 3 ayat (2) huruf c angka 3 | Hal. 4 | https://jdih.kemenkeu.go.id/download/934d9eef-ccdb-4b60-89b9-ee768b653808/16~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `BURIAL_ROAD` | Rp4.000.000 (`fixed`) | PMK 16/2017 Pasal 4 | Hal. 4–5 | https://jdih.kemenkeu.go.id/download/934d9eef-ccdb-4b60-89b9-ee768b653808/16~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `DEATH_PUB_LAND` | Rp50.000.000 (`fixed`) | PMK 15/2017 Pasal 3 ayat (2) huruf a | Hal. 4 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `PERM_DISABILITY_PUB_LAND` | Maks. Rp50.000.000 (`percent_of_max`) | PMK 15/2017 Pasal 3 ayat (2) huruf b | Hal. 4 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `MEDICAL_PUB_LAND` | Maks. Rp20.000.000 (`max`) | PMK 15/2017 Pasal 3 ayat (2) huruf c angka 1 | Hal. 4 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `AMBULANCE_PUB_LAND` | Maks. Rp500.000 (`max`) | PMK 15/2017 Pasal 3 ayat (2) huruf c angka 2 | Hal. 4 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `FIRST_AID_PUB_LAND` | Maks. Rp1.000.000 (`max`) | PMK 15/2017 Pasal 3 ayat (2) huruf c angka 3 | Hal. 4 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `BURIAL_PUB_LAND` | Rp4.000.000 (`fixed`) | PMK 15/2017 Pasal 5 | Hal. 5 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `DEATH_PUB_SEA` | Rp50.000.000 (`fixed`) | PMK 15/2017 Pasal 3 ayat (2) huruf a | Hal. 4 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `PERM_DISABILITY_PUB_SEA` | Maks. Rp50.000.000 (`percent_of_max`) | PMK 15/2017 Pasal 3 ayat (2) huruf b | Hal. 4 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `MEDICAL_PUB_SEA` | Maks. Rp20.000.000 (`max`) | PMK 15/2017 Pasal 3 ayat (2) huruf c angka 1 | Hal. 4 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `AMBULANCE_PUB_SEA` | Maks. Rp500.000 (`max`) | PMK 15/2017 Pasal 3 ayat (2) huruf c angka 2 | Hal. 4 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `FIRST_AID_PUB_SEA` | Maks. Rp1.000.000 (`max`) | PMK 15/2017 Pasal 3 ayat (2) huruf c angka 3 | Hal. 4 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `BURIAL_PUB_SEA` | Rp4.000.000 (`fixed`) | PMK 15/2017 Pasal 5 | Hal. 5 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `DEATH_PUB_AIR` | Rp50.000.000 (`fixed`) | PMK 15/2017 Pasal 4 ayat (2) huruf a | Hal. 5 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `PERM_DISABILITY_PUB_AIR` | Maks. Rp50.000.000 (`percent_of_max`) | PMK 15/2017 Pasal 4 ayat (2) huruf b | Hal. 5 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `MEDICAL_PUB_AIR` | Maks. Rp25.000.000 (`max`) | PMK 15/2017 Pasal 4 ayat (2) huruf c angka 1 | Hal. 5 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `AMBULANCE_PUB_AIR` | Maks. Rp500.000 (`max`) | PMK 15/2017 Pasal 4 ayat (2) huruf c angka 2 | Hal. 5 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `FIRST_AID_PUB_AIR` | Maks. Rp1.000.000 (`max`) | PMK 15/2017 Pasal 4 ayat (2) huruf c angka 3 | Hal. 5 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `BURIAL_PUB_AIR` | Rp4.000.000 (`fixed`) | PMK 15/2017 Pasal 5 | Hal. 5 | https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf | 2026-12-20 | `visual` |
| `EXPIRATION_LIMIT_ROAD` | 6 bulan (`month`) | PP 18/1965 Pasal 18 ayat (1) huruf a | Hal. 8 | https://peraturan.bpk.go.id/Download/61780/pp%20no%20018%20tahun%201965.pdf | 2026-12-20 | `visual` |
| `EXPIRATION_LIMIT_PUB` | 6 bulan (`month`) | PP 17/1965 Pasal 16 & Pasal 18 ayat (1) huruf a | Hal. 8–9 | https://peraturan.bpk.go.id/Download/61778/pp%20no%20017%20tahun%201965.pdf | 2026-12-20 | `visual` |
| `CLAIM_SUBMISSION_EXPIRY` | 3 bulan (`month`, internal/admin) | PP 18/1965 Pasal 18 ayat (1) huruf c | Hal. 8 | https://peraturan.bpk.go.id/Download/61780/pp%20no%20018%20tahun%201965.pdf | 2026-12-20 | `visual` |
