# Review Independen Rancangan Sistem (`01-review-rancangan`)

| | |
| :--- | :--- |
| **Dokumen yang Ditinjau** | `docs/00-rancangan-sistem.md` (Versi 1.0, 18 November 2026) & `.agents/rules/project-rules.md` |
| **Tanggal Tinjauan** | 18 November 2026 |
| **Peran Peninjau** | Reviewer Independen (Business Analyst, System Architect, & Privacy Auditor) |
| **Status** | Disetujui & Diterapkan ke `docs/00-rancangan-sistem.md` v1.1 (18 November 2026) |

---

## 1. Kontradiksi, Celah Rancangan, dan Ketidakkonsistenan Istilah

### 1.1 Kontradiksi dan Celah Fungsional/Arsitektural

1. **Tujuan "Layanan Pusat" pada Konsultasi vs Pembatasan `office_id` (Bagian 3, Bagian 4.1 `FR-C1`, & Bagian 9.2 `consultations`):**
   - **Temuan:** Pada Bagian 4.1 (`FR-C1`), formulir konsultasi mengizinkan penanya memilih *"kantor tujuan (atau 'layanan pusat')"*. Pada Bagian 9.2 (`consultations`), kolom `office_id` bersifat wajib (`bigint FK` tidak *nullable*). Sementara itu, pada Bagian 3 (`Aktor dan peran`) dan Bagian 9.2 (`users`), peran `super_admin` memiliki `office_id = null`, sedangkan `officer` dan `branch_admin` wajib terikat ke satu `office_id`.
   - **Celah:** Belum didefinisikan apakah pilihan *"Layanan Pusat"* di formulir konsultasi akan mengarahkan `consultations.office_id` ke baris kantor dengan `type = 'head_office'`, serta siapa aktor yang bertugas menjawab tiket yang masuk ke Kantor Pusat (apakah ada `officer`/`branch_admin` yang ditempatkan di `head_office`, atau `super_admin` ikut membalas tiket).

2. **Constraint Keunikan `code` vs Pembuatan Versi Aturan Hukum & Multi-Rezim Perlindungan (Bagian 2.2, Bagian 9.2 `regulations`, `benefit_rules`, `claim_rules`, & Aturan Proyek Poin 4):**
   - **Temuan:** Pada Bagian 9.2:
     - `regulations.code` diberi constraint `UNIQUE` (misal `PMK-16-2017`).
     - `benefit_rules` memiliki `code` (misal `DEATH`, `MEDICAL`), `coverage_type` (`road_traffic`, `public_transport`), `transport_mode` (`null`, darat/laut vs udara), serta masa berlaku (`effective_from`, `effective_to`).
     - `claim_rules` memiliki `code` (misal `FILING_DEADLINE`).
   - **Celah:** Pada Bagian 2.2, satu kode seperti `MEDICAL` memiliki nilai berbeda antara moda darat/laut (`Rp20.000.000`) dan udara (`Rp25.000.000`), serta terbagi atas dua rezim perlindungan (`road_traffic` dan `public_transport`). Selain itu, Bagian 13 (`Risiko dan mitigasi`) menyatakan bahwa aturan/nominal disimpan sebagai *"data berversi"* (baris lama ditutup dengan `effective_to` dan baris baru ditambahkan saat aturan berubah). Jika `code` pada `benefit_rules` atau `claim_rules` dipasang `UNIQUE` tunggal di database, maka penyimpanan multi-rezim (`road_traffic` vs `public_transport`) maupun pembuatan versi baru akan gagal karena pelanggaran constraint `UNIQUE`.

3. **Penentuan "Kantor yang Disarankan" pada Hasil Panduan Santunan (Bagian 4.1 `FR-B2` vs Bagian 6.1):**
   - **Temuan:** `FR-B2` menyebutkan bahwa hasil Panduan Santunan menampilkan *"kantor yang disarankan"*. Namun pada diagram alur Bagian 6.1 (`Panduan Santunan`) dan sketsa layar Bagian 7.3 (`WIZARD HASIL`), langkah wizard hanya menanyakan (1) kondisi korban `A`–`D` dan (2) jenis perlindungan (`public_transport`, `road_traffic`, `unknown`), tanpa menanyakan lokasi/kota pengguna.
   - **Celah:** Tanpa input provinsi/kota opsional di dalam wizard, sistem tidak memiliki dasar data untuk menyarankan kantor tertentu pada halaman hasil.

4. **Hak Akses dan Riwayat Kantor setelah Eskalasi Tiket (Bagian 4.1 `FR-C6`, Bagian 6.4, & Bagian 9.2 `consultations`):**
   - **Temuan:** Tabel `consultations` menyimpan `office_id` (kantor tujuan saat ini) dan `original_office_id` (sebelum eskalasi).
   - **Celah:**
     1. Belum dinyatakan secara tegas apakah setelah tiket dieskalasi dari Kantor A ke Kantor B, petugas/admin Kantor A (`original_office_id`) masih boleh melihat tiket tersebut secara *read-only* atau aksesnya langsung tertutup sepenuhnya.
     2. Jika terjadi eskalasi lebih dari satu tingkat (misalnya dari `service_post` → `branch` → `regional`), belum dijelaskan apakah `original_office_id` tetap menyimpan kantor paling awal saat tiket dibuat, sementara jejak perpindahan per tahap disimpan di `consultation_status_histories`.

5. **Validasi `CHECK` Database pada Kolom Kontak Terenkripsi (Bagian 9.2 `consultations`):**
   - **Temuan:** Bagian 9.2 mewajibkan *"email atau telepon (CHECK di tingkat aplikasi dan constraint tidak keduanya null)"*, sedangkan `requester_email` dan `requester_phone` memakai *cast* `encrypted`.
   - **Celah:** Jika nilai input kosong (`""`) tidak dinormalisasi menjadi `null` sebelum dienkripsi oleh Eloquent, Laravel akan mengenkripsi string kosong menjadi *ciphertext* yang tidak `NULL` di PostgreSQL, sehingga constraint `CHECK (requester_email IS NOT NULL OR requester_phone IS NOT NULL)` menjadi tidak efektif.

6. **Perhitungan SLA dan Hari Libur (Bagian 6.4 & Bagian 9.2 `settings`):**
   - **Temuan:** Bagian 6.4 menetapkan SLA respons pertama `1 hari kerja` dan penyelesaian `3 hari kerja`, serta tiket `new` yang melewati target respons pertama diberi penanda *"melewati SLA"*.
   - **Celah:**
     1. Belum dirinci jam kerja acuan untuk perhitungan SLA (apakah dihitung per 24 jam pada hari Senin–Jumat, atau mengikuti jam kerja kantor).
     2. Saat tiket berada pada status `waiting_requester` (menunggu balasan penanya), apakah arloji SLA penyelesaian (`3 hari kerja`) dihentikan sementara (*paused*) atau tetap berjalan? *(Asumsi: umumnya SLA dihentikan sementara saat menunggu penanya, namun perlu ketegasan di rancangan).*

### 1.2 Kebutuhan Tanpa Rancangan & Rancangan Tanpa Kebutuhan

| Jenis Temuan | Lokasi di Dokumen | Penjelasan |
| :--- | :--- | :--- |
| **Rancangan tanpa kebutuhan eksplisit** | Bagian 9.2 (`offices.handles_claims`) | Kolom `handles_claims` (`boolean default true`) ada di skema tabel `offices`, tetapi tidak ada penjelasan di `FR-A1`/`FR-A2` atau `FR-C1` mengenai dampaknya (misal: apakah kantor dengan `handles_claims = false` tetap bisa dipilih sebagai tujuan konsultasi klaim atau diberi keterangan khusus). |
| **Kebutuhan dengan rancangan hak akses belum rinci** | Bagian 4.1 (`FR-C5`) & Bagian 9.2 (`canned_responses`) | `FR-C5` menyebut fitur *"balasan siap pakai"* dan tabel `canned_responses` memiliki `office_id null`, namun Bagian 3 (`Aktor dan peran`) belum merinci siapa yang berhak mengelola balasan siap pakai tingkat pusat (`office_id = null`) dan tingkat kantor (`office_id` terisi). |
| **Kebutuhan tanpa kolom penanda di database** | Bagian 4.1 (`FR-E4`), Bagian 6.4 (SLA) | Bagian 6.4 menyebut tiket yang melewati SLA diberi penanda di dasbor. Belum dijelaskan apakah status *"melewati SLA"* dihitung dinamis saat query dijalankan atau disimpan sebagai kolom waktu/boolean (misal `sla_breached_at`) pada `consultations` agar mudah diindeks di PostgreSQL. |

### 1.3 Ketidakkonsistenan Istilah

| Istilah di Bagian Awal | Istilah di Bagian Lain | Lokasi | Usulan Penyeragaman |
| :--- | :--- | :--- | :--- |
| `admin cabang` | `Admin kantor (branch_admin)` | Bagian 1.3 vs Bagian 3 | Gunakan istilah Bahasa Indonesia **Admin kantor** (kode peran tetap `branch_admin`), karena pengguna peran ini dapat ditempatkan di Kantor Wilayah (`regional`), Kantor Cabang (`branch`), maupun Kantor Pelayanan (`service_post`). |
| Relasi `CLAIM_SCENARIOS \|\|--o{ CONSULTATIONS : "topik"` | Kolom `claim_scenario_id` dan kolom `topic` | Bagian 9.1 (ERD) vs Bagian 9.2 (`consultations`) | Pada ERD Bagian 9.1, label relasi `CLAIM_SCENARIOS` ke `CONSULTATIONS` sebaiknya ditulis `"skenario kondisi"`, bukan `"topik"`, karena tabel `consultations` sudah memiliki kolom `topic` tersendiri (`documents`, `deadline`, `procedure`, dll.). |
| `kantor pelayanan` | `service_post` | Bagian 1.1 & 2.5 vs Bagian 9.2 (`offices.type`) | Sudah baik (Bahasa Indonesia di UI, Bahasa Inggris di kode), namun perlu dipastikan pemetaan label UI: `head_office` = Kantor Pusat, `regional` = Kantor Wilayah, `branch` = Kantor Cabang, `service_post` = Kantor Pelayanan. |

---

## 2. Pemeriksaan Kelayakan Skema Database terhadap Kebutuhan Fungsional (FR)

Tabel berikut memetakan setiap Kebutuhan Fungsional (`FR-A1` s.d. `FR-E6`) pada Bagian 4.1 terhadap skema database pada Bagian 9.2:

| ID FR | Ringkasan Kebutuhan | Tabel & Kolom Pendukung di Bagian 9.2 | Status | Catatan Kelayakan / Kekurangan |
| :--- | :--- | :--- | :--- | :--- |
| **FR-A1** | Daftar kantor: pencarian toleran salah ketik & filter provinsi, kota, jenis | `offices` (`name`, `address`, `city`, `province`, `type`, `is_active`, `search_vector`, indeks GIN & `gin_trgm_ops`) | **Ada (Kurang Detail)** | Indeks trigram baru disebut pada `name` dan `city`; pastikan `search_vector` mencakup `name`, `address`, `city`, dan `province` dengan `unaccent`. |
| **FR-A2** | Detail kantor: alamat, kontak, jam, wilayah, induk/bawahan, rute, tombol konsultasi | `offices` (`parent_id`, `address`, `phone`, `email`, `service_area`, `maps_url`, `handles_claims`), `office_hours` | **Ada** | Relasi mandiri `parent_id` ke `offices.id` dan tabel `office_hours` mendukung penuh. |
| **FR-A3** | Peta lokasi (bila ada koordinat) & tautan rute dari alamat bila kosong | `offices` (`latitude`, `longitude`, `maps_url`, `address`) | **Ada** | Kolom `latitude`, `longitude`, dan `maps_url` mendukung kondisi kosong (`null`). |
| **FR-A4** | Penanda "terakhir diverifikasi" pada setiap kantor | `offices` (`verified_at`, `source_url`) | **Ada** | Kolom `verified_at` (`timestamptz null`) tersedia. |
| **FR-A5** | Status buka/tutup hanya bila jam layanan terkonfirmasi | `office_hours` (`day_of_week`, `open_time`, `close_time`, `is_closed`) | **Ada** | Jika sebuah kantor tidak memiliki baris di `office_hours`, status dianggap belum terkonfirmasi. |
| **FR-B1** | Wizard 3 langkah: kondisi korban → jenis perlindungan → hasil | `claim_scenarios` (`code` A..D, `is_active`, `sort`), `benefit_rules` (`coverage_type`) | **Ada** | Mendukung penuh pilihan kondisi A–D dan `coverage_type` (`public_transport`, `road_traffic`, `unknown`). |
| **FR-B2** | Hasil wizard: daftar dokumen, batas waktu, batas nominal informatif, dasar hukum, saran kantor | `claim_scenarios`, `scenario_documents`, `documents`, `scenario_benefits`, `benefit_rules`, `claim_rules`, `regulations`, `offices` | **Kurang** | Perlu kejelasan constraint `code` non-unik/komposit pada `benefit_rules` agar multi-rezim dan multi-moda tersimpan tanpa konflik, serta parameter kota opsional untuk menyarankan kantor. |
| **FR-B3** | Daftar dokumen bisa dicetak atau diunduh PDF | Data dari tabel `FR-B2` | **Ada** | Tidak memerlukan tabel tambahan. |
| **FR-B4** | Halaman Dasar Hukum dan Besaran Santunan dari database | `regulations`, `benefit_rules`, `claim_rules` (`effective_from`, `effective_to`, `verified_at`, `needs_verification`) | **Ada** | Seluruh atribut tanggal berlaku dan status verifikasi tersedia. |
| **FR-B5** | Penafian jelas di setiap hasil, tanpa kalimat terlarang | `settings` (teks penafian) | **Ada** | Dikelola melalui tabel `settings` dan komponen UI. |
| **FR-C1** | Formulir konsultasi: kantor tujuan, topik, subjek, pesan, nama, kontak, persetujuan | `consultations`, `consultation_messages` | **Kurang** | Deskripsi pesan awal penanya disimpan di `consultation_messages` (baris pertama `sender_type = 'requester'`), perlu diperjelas di Bagian 9.2 karena `consultations` hanya menyimpan `subject`. |
| **FR-C2** | Kode tiket acak & PIN 6 digit ditampilkan sekali + dikirim email | `consultations` (`ticket_code`, `pin_hash`), tabel `jobs` (antrean email) | **Ada** | `ticket_code` (`UNIQUE`) dan `pin_hash` tersedia; PIN asli tidak disimpan. |
| **FR-C3** | Halaman pelacakan (kode + PIN): status, riwayat percakapan, balasan | `consultations`, `consultation_messages`, `consultation_status_histories` | **Kurang** | Belum ada kolom/mekanisme pembatasan percobaan gagal PIN per tiket atau waktu kunci (*lockout*) jika tidak memakai cache/rate-limiter. Jika memakai `RateLimiter` berbasis cache (`database`), tabel `cache` sudah mendukung. |
| **FR-C4** | Notifikasi email ke penanya & petugas | `consultations`, `users` (`email`, `office_id`, `is_active`), `jobs` | **Ada** | Diantrekan melalui tabel `jobs`. |
| **FR-C5** | Kotak masuk petugas per kantor, ambil tiket, balas, catatan internal, ubah status, balasan siap pakai | `consultations` (`office_id`, `assigned_to`, `status`), `consultation_messages` (`is_internal`), `canned_responses` | **Ada** | Indeks (`office_id`, `status`, `created_at`) dan (`assigned_to`, `status`) sudah dirancang. |
| **FR-C6** | Eskalasi tiket ke kantor wilayah/pusat dengan catatan | `consultations` (`office_id`, `original_office_id`), `consultation_status_histories` (`note`) | **Kurang** | `consultation_status_histories` baru mencatat `from_status` dan `to_status`; saat eskalasi antar kantor tanpa perubahan status (atau dengan status tetap), perpindahan `from_office_id` → `to_office_id` sebaiknya tercatat eksplisit. |
| **FR-C7** | Lampiran opsional (pdf/jpg/png maks 5 MB, disk privat, hapus otomatis) | `consultation_attachments` (`message_id`, `disk_path`, `original_name`, `mime`, `size_bytes`, `sha256`, `delete_after`), `settings` | **Ada** | Kolom metadata dan `delete_after` lengkap. |
| **FR-C8** | Penilaian kepuasan (1–5 dan komentar) setelah tiket dijawab | `consultation_feedbacks` (`consultation_id` UNIQUE, `rating` CHECK 1..5, `comment`) | **Ada** | Constraint `UNIQUE` pada `consultation_id` memastikan penilaian hanya diberikan sekali per tiket. |
| **FR-C9** | Penutupan otomatis tiket yang menunggu penanya melewati batas hari | `consultations` (`status`, `updated_at`, `closed_at`), `settings` | **Ada** | Dapat dihitung dari `updated_at` atau waktu pesan petugas terakhir. |
| **FR-C10** | Anonimisasi data pribadi tiket setelah masa simpan | `consultations` (`anonymized_at`, `requester_*`, `email_hash`, `ip_hash`), `consultation_messages` (`body`) | **Kurang** | Pada `consultation_feedbacks`, kolom `comment` (komentar bebas penanya) dapat berisi data pribadi yang ditulis penanya, tetapi belum disebut dalam prosedur enkripsi maupun anonimisasi. |
| **FR-D1** | FAQ per kategori dikelola admin | `faqs` (`category`, `question`, `answer`, `sort`, `is_published`, `deleted_at`) | **Ada** | Lengkap. |
| **FR-D2** | Berita/himbauan sederhana (judul, isi, tanggal, kantor opsional) | `posts` (`type`, `title`, `slug`, `body`, `office_id`, `published_at`, `deleted_at`) | **Kurang** | Kolom `slug` pada `posts` perlu diberi constraint `UNIQUE` (parsial `WHERE deleted_at IS NULL`, sama seperti `offices.slug`). |
| **FR-D3** | Halaman kanal resmi, kebijakan privasi, dan penafian | `settings` (`key`, `value` jsonb) | **Ada** | Dapat disimpan terstruktur di `settings`. |
| **FR-E1** | Login staf, kata sandi kuat, pembatasan percobaan, 2FA bila tersedia | `users` (`password`, `is_active`, `last_login_at`, kolom 2FA) | **Kurang** | Nama kolom 2FA pada `users` (misal `app_authentication_secret`, `app_authentication_recovery_codes` sesuai Filament 5) perlu ditetapkan sebelum migrasi Tahap 3. |
| **FR-E2** | Pembatasan akses per peran dan per kantor (Policy) | `users` (`role`, `office_id`, `is_active`) | **Ada** | Lengkap. |
| **FR-E3** | Jejak audit perubahan regulasi/kantor dan akses tiket | `audit_logs` (`user_id`, `action`, `subject_type`, `subject_id`, `changes`, `ip_hash`, `created_at`) | **Ada** | Lengkap. |
| **FR-E4** | Dasbor agregat (tiket baru, waktu respons, SLA, per kantor, topik) | `consultations` (`office_id`, `status`, `topic`, `created_at`, `first_response_at`, `answered_at`, `closed_at`) | **Kurang** | Akan lebih efisien jika ada kolom `sla_breached_at` (`timestamptz null`) pada `consultations` yang diperbarui oleh job/action. |
| **FR-E5** | Ekspor laporan agregat CSV tanpa data pribadi | Query agregat dari `consultations` dan `consultation_feedbacks` | **Ada** | Lengkap. |
| **FR-E6** | Perintah artisan `admin:create` | `users` | **Ada** | Sudah diimplementasikan di Tahap 0 dan akan disesuaikan dengan kolom `role = 'super_admin'` di Tahap 3. |

---

## 3. Pemeriksaan Privasi (Prinsip UU No. 27 Tahun 2022 tentang PDP)

### 3.1 Inventaris Data Pribadi dalam Rancangan

| Elemen Data Pribadi | Tabel & Kolom | Enkripsi di Rancangan | Masa Retensi / Penghapusan | Hak Akses |
| :--- | :--- | :--- | :--- | :--- |
| Nama penanya | `consultations.requester_name` | Ya (`encrypted` cast) | Dianonimkan 12 bulan setelah `closed` (atau atas permintaan subjek data) | Penanya (via Kode+PIN), `officer` & `branch_admin` kantor tujuan, `super_admin` |
| Email penanya | `consultations.requester_email` | Ya (`encrypted` cast) | Dianonimkan 12 bulan setelah `closed` | Sama dengan di atas |
| Hash email (pembatas laju) | `consultations.email_hash` | HMAC satu arah | Dihapus (`null`) saat anonimisasi | Sistem internal (rate limiter) |
| Nomor telepon penanya | `consultations.requester_phone` | Ya (`encrypted` cast) | Dianonimkan 12 bulan setelah `closed` | Penanya (via Kode+PIN), `officer` & `branch_admin` kantor tujuan, `super_admin` |
| Subjek pertanyaan | `consultations.subject` | **Belum terenkripsi** (`varchar`) | **Belum disebut** dalam aturan anonimisasi | Staf kantor tujuan & `super_admin` |
| Tanggal kecelakaan | `consultations.accident_date` | Tidak (`date`) | **Belum disebut** dalam aturan anonimisasi | Staf kantor tujuan & `super_admin` |
| Isi pesan percakapan & catatan internal | `consultation_messages.body` | Ya (`encrypted` cast) | Diganti penanda saat anonimisasi (12 bulan setelah `closed`) | Penanya (hanya `is_internal = false`), staf kantor tujuan, `super_admin` |
| Berkas lampiran & nama asli berkas | `consultation_attachments` (`disk_path`, `original_name`) | Disk privat (`original_name` belum dienkripsi) | Dihapus fisik & barisnya 30 hari setelah tiket `closed` | Penanya (sesi aktif), staf kantor tujuan, `super_admin` |
| Komentar penilaian kepuasan | `consultation_feedbacks.comment` | **Belum terenkripsi** (`text`) | **Belum disebut** dalam aturan anonimisasi | Staf kantor tujuan & `super_admin` |
| Hash alamat IP | `consultations.ip_hash`, `audit_logs.ip_hash` | HMAC berkunci aplikasi | `consultations.ip_hash` di-`null`-kan saat anonimisasi | `super_admin` (khusus audit) |
| Data akun staf | `users` (`name`, `email`, `password`) | `password` di-hash (`bcrypt`) | Akun dinonaktifkan (`is_active = false`), tidak dihapus demi integritas audit | `branch_admin` (kantornya), `super_admin` |

### 3.2 Risiko Privasi yang Belum Tertutup

1. **Risiko P-1 — Kolom `consultations.subject` Tidak Dienkripsi dan Tidak Masuk Anonimisasi (Risiko: Tinggi):**
   - Penanya yang sedang panik sangat mungkin menuliskan nama korban, nomor polisi kendaraan, atau NIK langsung di kolom **Subjek** (misal: *"Klaim kecelakaan a.n. Budi Santoso NIK 3201..."*). Di Bagian 9.2, `subject` masih bertipe `varchar` biasa (tidak dienkripsi) dan belum tercantum dalam daftar kolom yang dihapus saat anonimisasi.
2. **Risiko P-2 — Kolom `consultation_feedbacks.comment` Tidak Dienkripsi dan Tidak Masuk Anonimisasi (Risiko: Sedang):**
   - Penanya dapat menuliskan identitas atau nomor telepon di dalam komentar ulasan kepuasan. Kolom ini perlu dienkripsi (`encrypted` cast) dan ikut dikosongkan (`null`) saat tiket dianonimkan.
3. **Risiko P-3 — Nama Berkas Asli (`consultation_attachments.original_name`) Memuat Identitas (Risiko: Sedang):**
   - Nama berkas unggahan pengguna sering memuat nama atau NIK (misal `KTP_Ahmad_317401.pdf`). Kolom `original_name` sebaiknya memakai cast `encrypted`, dan karena lampiran dihapus 30 hari setelah tiket ditutup, pastikan jika anonimisasi paksa (`consultations:anonymize-one`) dijalankan sebelum 30 hari, seluruh lampiran tiket tersebut juga langsung dihapus.
4. **Risiko P-4 — Salinan Data di Tabel `sessions` dan `jobs` / `failed_jobs` (Risiko: Sedang):**
   - Jika job notifikasi gagal dan masuk ke `failed_jobs`, payload job tidak boleh menyimpan model penuh atau teks pesan, melainkan hanya ID tiket (`consultation_id`), sesuai prinsip `SerializesModels` Laravel.

---

## 4. Pemeriksaan Hukum dan Informasi Publik

Berdasarkan Bagian 1.5 dan Aturan Proyek Poin 4–7, portal tidak boleh memberikan kesan sebagai pemberi keputusan klaim. Berikut bagian di `docs/00-rancangan-sistem.md` yang berisiko disalahartikan beserta usulan perbaikannya:

| Lokasi di `00-rancangan-sistem.md` | Teks / Konsep Saat Ini | Risiko Penafsiran | Usulan Perbaikan Kalimat |
| :--- | :--- | :--- | :--- |
| **Bagian 2.2 (Tabel Besaran Santunan, kolom Nilai)** | Menulis angka langsung seperti `"Rp50.000.000"` untuk Meninggal Dunia dan `"Rp4.000.000"` untuk Penguburan tanpa awalan keterangan di label tampilan. | Pengunjung dapat menganggap setiap kecelakaan otomatis mendapatkan nominal tersebut tanpa verifikasi keterjaminan oleh PT Jasa Raharja. | Pada tampilan publik, wajib gunakan label **"Batas Nominal Informatif (berdasarkan peraturan)"** dan sertakan keterangan: *"Penentuan keterjaminan dan besaran santunan yang disetujui merupakan kewenangan resmi PT Jasa Raharja setelah verifikasi dokumen."* |
| **Bagian 2.3 (`FILING_DEADLINE`)** | *"Tuntutan diajukan paling lama 6 bulan sejak kecelakaan, atau hak gugur (PP 18/1965 Pasal 18 ayat 1)"* | Kata *"hak gugur"* bersifat vonis hukum keras dan bersumber dari artikel sekunder (`sorotutama`). Jika kondisi korban khusus atau aturan memiliki pengecualian, kalimat ini terasa memvonis pengguna. | Gunakan kalimat informatif: *"Berdasarkan informasi awal atas PP No. 18 Tahun 1965, pengajuan umumnya memiliki batas waktu 6 bulan sejak tanggal kejadian. Segera hubungi kantor pelayanan terdekat untuk memastikan status pengajuan Anda."* |
| **Bagian 2.4 (Dokumen per kondisi korban)** | *"Dokumen dasar untuk semua pengajuan: ..."* | Kata *"untuk semua pengajuan"* dapat dibaca seolah-olah daftar tersebut sudah pasti lengkap dan final untuk seluruh kasus. | Ubah menjadi: *"Dokumen yang umumnya diminta sebagai kelengkapan awal (dapat berbeda sesuai hasil pemeriksaan petugas di kantor pelayanan):"* |
| **Bagian 7.3 (Sketsa Wizard Hasil)** | `Batas pengajuan: 6 bulan*` dan `Batas nominal: s.d. Rp20 jt` | Tanda bintang `*` sering diabaikan pembaca di layar HP jika kotak penafian diletakkan di bagian bawah setelah daftar dokumen. | Letakkan **Kotak Informasi Umum (Penafian)** di bagian **paling atas** halaman hasil wizard (sebelum daftar dokumen dan nominal), bukan hanya di bagian bawah. |

---

## 5. Pertanyaan Terbuka Sebelum Tahap 2 (Diurutkan dari yang Paling Menghambat)

1. **[Paling Menghambat - Alur Tiket Pusat] Bagaimana penanganan tiket yang memilih tujuan "Layanan Pusat"?**
   - Apakah tiket tersebut masuk ke baris kantor `Kantor Pusat` (`type = 'head_office'`) dan ditangani oleh `super_admin` atau oleh akun `officer` khusus Kantor Pusat?
2. **[Menghambat Skema Database Tahap 3] Apakah `super_admin` dapat membuat versi baru untuk `benefit_rules` dan `claim_rules` dengan `code` yang sama?**
   - Jika ya, maka kolom `code` pada `benefit_rules` dan `claim_rules` tidak boleh `UNIQUE` tunggal (melainkan indeks biasa atau unik komposit bersama `coverage_type`, `transport_mode`, dan `effective_from`).
3. **[Menghambat Desain Wizard Tahap 2] Bagaimana Wizard Panduan Santunan menyarankan kantor (`FR-B2`)?**
   - Apakah pada Langkah 2 atau Langkah 3 wizard ditambahkan pilihan opsional **Provinsi/Kota** agar sistem dapat menampilkan kantor cabang di wilayah tersebut?
4. **[Menghambat Policy Tahap 3 & 5] Apakah kantor asal (`original_office_id`) masih boleh melihat tiket yang sudah dieskalasi ke kantor lain?**
   - Pilih salah satu: (a) Kantor asal kehilangan akses sepenuhnya setelah eskalasi, atau (b) Kantor asal hanya bisa melihat status akhir secara *read-only* tanpa bisa membalas.
5. **[Menghambat Desain Form Tahap 2] Apakah kolom `subject` pada konsultasi akan dienkripsi (`encrypted` cast)?**
   - Mengingat daftar tiket di panel admin (Tahap 6) sudah dirancang tidak menampilkan subjek demi privasi, mengenkripsi `subject` sangat disarankan dan tidak mengganggu fitur pencarian tiket.

---

## 6. Rekomendasi Perubahan pada `docs/00-rancangan-sistem.md`

Seluruh rekomendasi di bawah ini telah **disetujui dan diterapkan** ke `docs/00-rancangan-sistem.md` versi 1.1:

| No | Bagian yang Diubah | Rekomendasi Perubahan | Alasan | Dampak | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **R-1** | **Bagian 9.2 (`consultations`, `consultation_feedbacks`, `consultation_attachments`) & Bagian 10.2** | Enkripsi kolom `consultations.subject`, `consultation_feedbacks.comment`, dan `consultation_attachments.original_name` dengan cast `encrypted`. Masukkan ketiganya (serta penghapusan paksa lampiran) ke dalam prosedur anonimisasi. Tambahkan aturan normalisasi string kosong menjadi `null` sebelum validasi/enkripsi pada `requester_email` dan `requester_phone`. | Menutup celah kebocoran data pribadi (NIK/nama korban) yang sering ditulis pengguna di kolom subjek, komentar ulasan, atau nama berkas (Risiko P-1, P-2, P-3). | **S** (Kecil) | `[DISETUJUI & DITERAPKAN]` |
| **R-2** | **Bagian 9.2 (`benefit_rules`, `claim_rules`, `posts`)** | 1) Pastikan `benefit_rules.code` dan `claim_rules.code` bukan `UNIQUE` tunggal agar mendukung multi-rezim (`road_traffic`/`public_transport`), multi-moda transportasi, dan pembuatan versi aturan baru (`effective_from`/`effective_to`).<br>2) Tambahkan constraint `UNIQUE` parsial (`WHERE deleted_at IS NULL`) pada `posts.slug`. | Mencegah kegagalan database saat seeder memasukkan besaran santunan untuk dua jenis perlindungan dan saat admin membuat versi aturan baru. | **S** (Kecil) | `[DISETUJUI & DITERAPKAN]` |
| **R-3** | **Bagian 9.2 (`consultation_status_histories` & `consultations`)** | Tambahkan kolom opsional `from_office_id` dan `to_office_id` (`bigint FK null`) pada `consultation_status_histories` untuk mencatat jejak eskalasi bertingkat secara akurat, serta kolom `sla_breached_at` (`timestamptz null`) pada `consultations`. Tetapkan bahwa `original_office_id` menyimpan kantor tujuan pertama dan kantor asal tidak lagi memiliki akses ke tiket setelah dieskalasi. | Memastikan jejak audit eskalasi antar kantor terekam meskipun terjadi lebih dari satu kali perpindahan, dan mempercepat query filter SLA di dasbor PostgreSQL. | **S** (Kecil) | `[DISETUJUI & DITERAPKAN]` |
| **R-4** | **Bagian 3, Bagian 4.1 (`FR-C1`), & Bagian 6.1 (`Panduan Santunan`)** | 1) Tegaskan bahwa pilihan *"Layanan Pusat"* pada form konsultasi mengarahkan tiket ke kantor dengan `type = 'head_office'`, yang dapat ditangani oleh petugas Kantor Pusat atau `super_admin`.<br>2) Tambahkan pilihan opsional **Kota/Provinsi** pada Wizard Panduan Santunan agar sistem dapat merekomendasikan kantor cabang terdekat sesuai `FR-B2`.<br>3) Seragamkan istilah *"Admin cabang"* di Bagian 1.3 menjadi *"Admin kantor"*. | Menghilangkan celah alur antara kebutuhan fungsional (`FR-B2`, `FR-C1`) dengan diagram alur dan skema peran pengguna. | **S** (Kecil) | `[DISETUJUI & DITERAPKAN]` |
| **R-5** | **Bagian 6.4 (SLA) & Bagian 9.2 (`users`)** | 1) Tegaskan bahwa perhitungan SLA dihentikan sementara (*paused*) ketika status tiket `waiting_requester`.<br>2) Rinci nama kolom 2FA pada tabel `users` (`app_authentication_secret`, `app_authentication_recovery_codes` terenkripsi) agar selaras dengan fitur Multi-Factor Authentication bawaan Filament 5. | Menghindari ketidakjelasan logika bisnis pada `App\Services\Sla` di Tahap 5 dan mencegah perubahan migrasi `users` di tengah jalan pada Tahap 6. | **S** (Kecil) | `[DISETUJUI & DITERAPKAN]` |
