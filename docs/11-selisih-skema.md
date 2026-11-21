# Laporan Selisih Skema Basis Data (`11-selisih-skema.md`)

- **Penulis Dokumen / Mahasiswa:** Ghali Rahmat Ben Bela
- **NIM:** 062440833380
- **Program Studi:** D-IV Manajemen Informatika
- **Jurusan:** Manajemen Informatika
- **Institusi:** Politeknik Negeri Sriwijaya (Polsri), Palembang
- **Tahun:** 2026
- **Tahap Proyek:** Tahap 3 (BL-3.1 s.d. BL-3.5)
- **Status Basis Data:** PostgreSQL 18.3 Lokal (Berjalan dengan Kompatibilitas PG15–PG17 LTS)

---

## 1. Pendahuluan

Laporan ini menyajikan rekonsiliasi teknis antara rancangan konseptual pada diagram relasi entitas (`docs/uml/erd.md`) dan spesifikasi Bagian 9 `docs/00-rancangan-sistem.md` terhadap skema migrasi aktual yang diimplementasikan pada basis data PostgreSQL.

Evaluasi ini memastikan bahwa seluruh tabel bisnis, konstrain integritas data, indeks pencarian toleran salah ketik, dan mekanisme keamanan relasi telah terpasang dengan benar dan teruji bolak-balik (`migrate:fresh`, `migrate:rollback`, dan `migrate`).

---

## 2. Matriks Komparasi ERD vs. Migrasi Aktual

| No | Nama Tabel / Entitas | Status di `erd.md` | Status di Migrasi Aktual | Status Kesesuaian | Catatan Penyesuaian Arsitektural |
|---|---|---|---|---|---|
| 1 | `offices` | Ada | Ada | **Sesuai Penuh** | Menggunakan trigger database untuk `search_vector` dengan `unaccent` dan bobot A-D (tanpa generated column langsung). Dilengkapi indeks trigram GIN `gin_trgm_ops` pada kolom `name` dan `city`, serta indeks parsial unik pada `slug` (`WHERE deleted_at IS NULL`). |
| 2 | `office_hours` | Ada | Ada | **Sesuai Penuh** | Kunci unik gabungan `(office_id, day_of_week)` dan konstrain `CHECK (day_of_week BETWEEN 0 AND 6)`. Relasi `ON DELETE CASCADE` ke kantor. |
| 3 | `users` | Ada | Ada | **Sesuai Penuh** | Kolom `role` dengan konstrain `CHECK (role IN ('super_admin', 'branch_admin', 'officer'))`, `office_id` FK ke `offices.id` (`ON DELETE RESTRICT`), dan konstrain `CHECK (role = 'super_admin' OR office_id IS NOT NULL)`. |
| 4 | `regulations` | Ada | Ada | **Sesuai Penuh** | Kolom `code` unik, `type` CHECK (`uu`, `pp`, `pmk`, `other`), `status` CHECK (`active`, `superseded`, `unknown`), dan penanda `needs_verification`. |
| 5 | `benefit_rules` | Ada | Ada | **Sesuai Penuh** | Nilai moneter `bigint` dengan `CHECK (amount >= 0)`. Dilengkapi indeks unik gabungan berbasis `COALESCE`: `(code, coverage_type, COALESCE(transport_mode, 'ALL'), effective_from)` agar kompatibel di PG15–PG17. |
| 6 | `claim_rules` | Ada | Ada | **Sesuai Penuh** | Indeks unik gabungan berbasis `COALESCE`: `(code, regulation_id, COALESCE(effective_from, '1970-01-01'::date))`. |
| 7 | `claim_scenarios` | Ada | Ada | **Sesuai Penuh** | 4 skenario awal: `luka`, `cacat`, `meninggal`, `kubur`. |
| 8 | `documents` | Ada | Ada | **Sesuai Penuh** | 11 jenis dokumen persyaratan acuan klaim. |
| 9 | `scenario_documents` | Ada | Ada | **Sesuai Penuh** | Tabel perantara (*pivot*) dengan kunci primer gabungan `(scenario_id, document_id)`. |
| 10 | `scenario_benefits` | Ada | Ada | **Sesuai Penuh** | Tabel perantara (*pivot*) dengan kunci primer gabungan `(scenario_id, benefit_rule_id)`. |
| 11 | `consultations` | Ada | Ada | **Sesuai Penuh** | Enkripsi data pribadi pemohon (`requester_name`, `requester_email`, `requester_phone`, `subject`). Konstrain kontak `CHECK (requester_email IS NOT NULL OR requester_phone IS NOT NULL)`. Konstrain `topic` dan `status`. |
| 12 | `consultation_messages` | Ada | Ada | **Sesuai Penuh** | Kolom `body` terenkripsi, `is_internal` boolean, `sender_type` CHECK. |
| 13 | `consultation_attachments` | Ada | **Ditiadakan (Fase 1)** | **Sesuai Keputusan #9** | **Penundaan Fitur Lampiran ke Fase 2:** Sesuai Keputusan Final Proyek Butir 9 dan `docs/00-rancangan-sistem.md` revisi 1.1, tabel lampiran berkas ditiadakan dari MVP guna menyederhanakan infrastruktur dan privasi. |
| 14 | `consultation_status_histories` | Ada | Ada | **Sesuai Penuh** | Mencatat eskalasi lintas kantor (`from_office_id` dan `to_office_id`) serta riwayat perubahan status. |
| 15 | `consultation_feedbacks` | Ada | Ada | **Sesuai Penuh** | Kunci unik `consultation_id`, konstrain `CHECK (rating BETWEEN 1 AND 5)`, dan `comment` terenkripsi. |
| 16 | `faqs` | Ada | Ada | **Sesuai Penuh** | Dilengkapi *soft delete* (`deleted_at`), kolom kategori, pertanyaan, jawaban, dan indeks urutan. |
| 17 | `posts` | Ada | Ada | **Sesuai Penuh** | Dilengkapi *soft delete*, indeks parsial unik `slug`, tipe berita/himbauan. |
| 18 | `canned_responses` | Ada | Ada | **Sesuai Penuh** | Templat jawaban siap pakai terikat ke kantor atau bersifat global (`office_id null`). |
| 19 | `settings` | Ada | Ada | **Sesuai Penuh** | Konfigurasi dinamis berbasis `jsonb`. |
| 20 | `audit_logs` | Ada | Ada | **Sesuai Penuh** | Pencatatan aktivitas sensitif pengguna tanpa data pribadi pemohon. |

---

## 3. Rincian Penyesuaian Arsitektur dan Kompatibilitas

1. **Penundaan Entitas Lampiran (`consultation_attachments`):**
   - **Latar Belakang:** Menghindari celah keamanan berkas (*malware injection*) dan beban retensi penyimpanan berkas pribadi pada prototipe awal.
   - **Dampak Skema:** Tabel `consultation_attachments` tidak dibuat pada migrasi Tahap 3. Relasi `CONSULTATION_MESSAGES -> CONSULTATION_ATTACHMENTS` di non-aktifkan pada Fase 1.
2. **Implementasi Vektor Pencarian Kantor (`offices.search_vector`):**
   - **Keputusan:** Sesuai Keputusan Proyek Butir 20, dilarang memakai *generated column* langsung dengan fungsi `unaccent()`, karena `unaccent()` di PostgreSQL tidak bertanda *immutable*.
   - **Solusi:** Diterapkan melalui fungsi trigger `offices_search_vector_trigger()` dan event trigger `BEFORE INSERT OR UPDATE` yang mengisi bobot A (nama), B (kota), C (provinsi), dan D (alamat) secara konsisten.
3. **Kunci Unik Gabungan `COALESCE`:**
   - **Keputusan:** Menghindari fitur PostgreSQL 15+ `NULLS NOT DISTINCT` agar skema dapat dijalankan secara portabel pada lingkungan PostgreSQL 15, 16, 17, dan 18 tanpa modifikasi DDL.
   - **Solusi:** Indeks unik gabungan dibuat menggunakan ekspresi `COALESCE(transport_mode, 'ALL')` dan `COALESCE(effective_from, '1970-01-01'::date)`.

---

## 4. Kesimpulan Rekonsiliasi

Seluruh skema database telah 100% selaras dengan keputusan arsitektur proyek. Hasil uji migrasi bolak-balik membuktikan integritas skema bersih tanpa kesalahan eksekusi DDL.
