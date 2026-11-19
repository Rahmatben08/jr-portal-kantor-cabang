# Dampak Keputusan Final Proyek terhadap Prompt Antigravity (Tahap 1.2 sampai 8.7)

Dokumen ini merangkum instruksi tambahan yang **wajib ditempelkan pada setiap prompt tahapan berikutnya** (sebelum bagian `BATASAN`) agar seluruh eksekusi kode, pengujian, dan dokumentasi selaras dengan Keputusan Final per 19 November 2026.

---

## 1. Tahap 1: Perancangan Lanjutan (Prompt 1.2, 1.3, 1.4)

### Prompt 1.2 (SRS & User Story) dan Prompt 1.3 (UML & State Diagram)
Tempelkan blok berikut di akhir bagian `TUGAS`:
```markdown
Terapkan `docs/keputusan-final.md`:
- FR-C7 (lampiran berkas) berstatus "Won't (Ditunda ke Fase 2)"; hapus keterlibatan lampiran berkas dari matriks keterlacakan kebutuhan, sequence diagram, class diagram, dan ERD.
- FR-A5: Lencana status "Buka sekarang / Tutup" HANYA diberikan untuk kantor dengan `hours_source` bertipe `official` atau `phone`. Untuk data bersumber `google_maps`, tampilkan teks jam layanan beserta sumber dan tanggal verifikasinya tanpa lencana buka/tutup. Bila jam layanan tidak ada, bagian informasi jam disembunyikan.
- Tambahkan User Story:
  1. Pengunjung dapat melihat sumber data (`hours_source`) dan tanggal verifikasi jam layanan kantor.
  2. Pengguna Wizard Panduan Santunan dapat memilih opsi provinsi/kota untuk mendapatkan saran kantor cabang terdekat.
  3. Pemohon dapat memilih opsi "Layanan Pusat" yang mengarahkan tiket ke kantor bertipe `head_office`.
- Tambahkan Kriteria Penerimaan (Acceptance Criteria):
  1. Halaman antarmuka tidak memuat foto, ilustrasi, atau teks resmi tiruan situs induk; identitas visual mandiri.
  2. Logo resmi identifikasi objek penelitian hanya tampil bila `APP_SHOW_OFFICIAL_LOGO=true`, berlabel "Objek penelitian", dan menggunakan fallback otomatis ke placeholder saat berkas tidak ada.
  3. Setiap halaman publik menampilkan banner "Prototipe penelitian, bukan situs resmi" dan footer klausul hak cipta logo.
- Diagram Siklus Tiket: Tambahkan penanda bahwa arloji perhitungan SLA dihentikan sementara (*paused*) selama tiket berstatus `waiting_requester` dan berjalan kembali saat penanya membalas. Eskalasi tiket mencatat `from_office_id` dan `to_office_id`, serta kantor cabang asal secara otomatis kehilangan akses ke tiket.
```

---

## 2. Tahap 2: Desain Visual & Prototipe Antarmuka (Prompt 2.1 sampai 2.5)

Tempelkan blok berikut di akhir bagian `TUGAS`:
```markdown
Terapkan `docs/keputusan-final.md`:
- Identitas visual mandiri: Dilarang meniru tampilan situs resmi perusahaan (warna, tata letak, gaya) dan dilarang memakai foto, ilustrasi, atau teks resmi perusahaan. Rancang nama proyek, wordmark sederhana, dan **palet netral sendiri (ditentukan di Tahap 2B (`docs/03b-tahap2-desain-stitch-figma.md`), tidak diambil dari warna logo resmi, dan masih dapat berubah)**, lalu dokumentasikan alasan desainnya sebagai bahan pembelaan di sidang tugas akhir.
- Logo resmi hanya sebagai elemen identifikasi berukuran kecil dengan label "Objek penelitian" di header dan footer, bukan logo utama portal. Rancang komponen `logo-identifikasi` dengan fallback placeholder teks dan kendali flag `APP_SHOW_OFFICIAL_LOGO`.
- Susunan informasi disusun berdasarkan kebutuhan pengguna dari dokumen perancangan, bukan menjiplak tata letak situs resmi perusahaan.
- Banner "Prototipe penelitian, bukan situs resmi" wajib tampil di setiap layar desain dan prototipe.
- Prototipe 2.5 tidak menggunakan aset dari internet kecuali logo identifikasi dari `assets-mentah/merek/` (dengan fallback otomatis). Foto kantor menggunakan placeholder netral.
- Halaman detail kantor: Rancang tampilan jam layanan dengan label sumber (`hours_source`), tanggal verifikasi, serta penanganan kondisi saat jam layanan kosong (disembunyikan secara rapi).
```

---

## 3. Tahap 3: Basis Data, Model, dan Seeder (Prompt 3.1, 3.3, 3.4)

### Prompt 3.1 (Migrasi & Skema Database)
Tempelkan blok berikut di akhir bagian `TUGAS`:
```markdown
Terapkan `docs/keputusan-final.md` (Keputusan 9 sampai 10, 14 sampai 21):
- Dilarang membuat tabel `consultation_attachments`.
- Kolom `consultations.subject` dan `consultation_feedbacks.comment` wajib menggunakan cast `encrypted`. String kontak kosong dinormalisasi menjadi `null` sebelum proses enkripsi.
- Kolom `benefit_rules.code` dan `claim_rules.code` bukan UNIQUE tunggal. Buat unique index gabungan berbasis COALESCE: `(code, coverage_type, COALESCE(transport_mode, 'ALL'), effective_from)`. Kolom `posts.slug` menggunakan UNIQUE parsial (`WHERE deleted_at IS NULL`).
- Tabel `consultation_status_histories`: Tambahkan kolom `from_office_id` dan `to_office_id` (nullable FK ke offices.id).
- Tabel `consultations`: Tambahkan kolom `sla_breached_at` (timestamptz nullable).
- Tabel `offices`: Tambahkan kolom `hours_source` (varchar CHECK in `official`, `google_maps`, `phone`, `unknown`), `hours_verified_at` (timestamptz nullable), dan `hours_note` (text nullable).
- Kolom `offices.search_vector`: Dilarang menggunakan generated column langsung dengan fungsi `unaccent()`. Gunakan trigger database atau fungsi pembungkus immutable, dan jelaskan mekanismenya di implementation plan.
- Kepatuhan Lingkungan: Wajib kompatibel dengan PHP 8.3 (dilarang sintaks PHP 8.4/8.5). Basis data tanpa fitur khusus PG16 sampai PG18 dan tanpa `NULLS NOT DISTINCT`.
```

### Prompt 3.3 (Seeder Aturan Hukum & Pengaturan)
Tempelkan blok berikut di akhir bagian `TUGAS`:
```markdown
Terapkan `docs/keputusan-final.md`:
- Seeder aturan `benefit_rules` dan `claim_rules` wajib menggunakan kunci gabungan unik di atas (idempoten menggunakan `firstOrCreate` / `updateOrCreate`), bukan mencari berdasarkan `code` saja.
- Seluruh baris awal regulasi dan aturan santunan diset `needs_verification = true` dan `verified_at = null`.
- Konfigurasi tabel `settings`: Masukkan nilai `sla_first_response_days = 1`, `sla_resolution_days = 3`, `auto_close_days = 14`, `anonymize_after_months = 12`, `consent_version = '1.0'`, dan `holidays`. Dilarang memasukkan pengaturan `attachments_enabled` dan `attachment_retention_days`.
```

### Prompt 3.4 (Impor Data Kantor & Jam Layanan)
Tempelkan blok berikut di akhir bagian `TUGAS`:
```markdown
Terapkan `docs/keputusan-final.md`:
- Cakupan data: Kantor Pusat, 2 kantor wilayah contoh (Jawa Timur dan Jawa Tengah dari Bagian 2.5), serta **satu provinsi lengkap: Sumatera Selatan** (seluruh Kantor Wilayah/Cabang dan Kantor Pelayanan di Sumsel). Gerai Samsat tidak masuk cakupan.
- Kolom CSV kantor tambahan: `hours_source`, `hours_verified_at`, `hours_note`, `open_days` (misal `1-5`), `open_time`, `close_time`.
- Skrip importir memetakan pola hari dan jam menjadi baris `office_hours`. Bila pola jam tidak seragam, simpan keterangan pada `hours_note`.
- Panduan `docs/10-panduan-data-kantor.md`: Jam layanan disalin secara manual dari Google Maps atau telepon (tanpa scraping otomatis), wajib mencatat tautan sumber resmi dan tanggal verifikasi.
```

---

## 4. Tahap 4: Antarmuka Publik (Prompt 4.1, 4.3, 4.4, 4.5)

Tempelkan blok berikut di akhir bagian `TUGAS`:
```markdown
Terapkan `docs/keputusan-final.md`:
- Layout Utama (Prompt 4.1):
  1. Banner penafian "Prototipe penelitian, bukan situs resmi" wajib muncul di setiap halaman publik.
  2. Footer wajib memuat pernyataan resmi hak cipta logo Jasa Raharja.
  3. Komponen `logo-identifikasi` terikat dengan flag `APP_SHOW_OFFICIAL_LOGO` (default `false`) dan memiliki fallback otomatis ke placeholder teks.
  4. Menerapkan identitas visual sendiri; tanpa foto, ilustrasi, atau teks resmi perusahaan.
  5. Konfigurasi `robots` melarang perayapan mesin pencari bila `APP_ALLOW_INDEXING=false`.
- Direktori Kantor (Prompt 4.3): Tampilkan informasi jam layanan beserta sumber data dan tanggal verifikasinya. Lencana status "Buka sekarang / Tutup" HANYA diberikan untuk kantor dengan `hours_source` bertipe `official` atau `phone`. Untuk sumber `google_maps`, sembunyikan lencana buka/tutup. Bila jam kosong, sembunyikan bagian tersebut secara rapi. Buat pengujian otomatis untuk memastikan kantor bertipe `google_maps` tidak memunculkan badge buka/tutup dan kantor tanpa jam tidak merusak tampilan.
- Wizard Panduan Santunan (Prompt 4.4): Tambahkan dropdown opsional provinsi/kota untuk memberikan rekomendasi kantor cabang terdekat pada hasil panduan.
- Kanal Resmi (Prompt 4.5): Hanya menyediakan tautan rujukan keluar dengan atribut `rel="noopener noreferrer"`, disertai kalimat penjelas tegas bahwa portal ini bukan kanal resmi perusahaan.
```

---

## 5. Tahap 5: Modul Konsultasi & SLA (Prompt 5.1 sampai 5.6)

Tempelkan blok berikut di akhir bagian `TUGAS`:
```markdown
Terapkan `docs/keputusan-final.md`:
- **LEWATI PROMPT 5.5 (Modul Lampiran Berkas Ditunda).** Hapus seluruh rujukan fitur lampiran dari Prompt 5.1 (tanpa action lampiran), Prompt 5.2 (tanpa input file upload), Prompt 5.3, Prompt 5.4, dan Prompt 5.6 (tanpa job `attachments:purge`).
- Logika Perhitungan SLA (Prompt 5.1): Arloji perhitungan SLA wajib dihentikan sementara (*paused*) selama tiket berstatus `waiting_requester` dan berjalan kembali saat penanya mengirimkan balasan. Isi stempel waktu `sla_breached_at` saat batas SLA pertama kali terlampaui. Buat pengujian otomatis untuk memverifikasi bahwa durasi menunggu respons penanya tidak dihitung ke dalam SLA petugas.
- Eskalasi Tiket (Prompt 5.1): Tindakan eskalasi wajib mencatat `from_office_id` dan `to_office_id` pada riwayat status. Setelah eskalasi berhasil, kantor cabang asal secara otomatis kehilangan otorisasi akses ke tiket tersebut. Buat pengujian otomatis untuk memverifikasi pemutusan hak akses ini.
- Formulir Konsultasi (Prompt 5.2): Opsi "Layanan Pusat" secara otomatis mengarahkan tiket ke kantor cabang bertipe `head_office`.
- Enkripsi & Privasi: Enkripsi kolom `subject` tiket dan `comment` penilaian kepuasan. Daftar antrean tiket admin tidak boleh menampilkan subjek teks mentah.
- Prosedur Anonimisasi (Prompt 5.6): Proses pembersihan anonimisasi 12 bulan mencakup penghapusan data pada kolom `subject` dan `comment`.
```

---

## 6. Tahap 6: Panel Administrasi Staf Filament (Prompt 6.1 sampai 6.7)

Tempelkan blok berikut di akhir bagian `TUGAS`:
```markdown
Terapkan `docs/keputusan-final.md`:
- Label Tampilan Peran: Gunakan label antarmuka "Admin kantor" untuk peran teknis `branch_admin`.
- Autentikasi Ganda 2FA (Prompt 6.1): Cocokkan nama kolom dan integrasi 2FA dengan dokumentasi resmi paket Filament 5 yang terpasang di proyek, jangan menebak nama kolom.
- Sumber Daya Kantor (Prompt 6.2): Tambahkan kolom dan input untuk `hours_source`, `hours_verified_at`, `hours_note`, serta aksi (*action*) "Tandai jam terverifikasi".
- Pengaturan Sistem (Prompt 6.4): Dilarang membuat form pengaturan terkait batas lampiran berkas.
- Sumber Daya Konsultasi (Prompt 6.5): Antarmuka tanpa modul lampiran berkas. Tampilan tabel daftar tiket tidak menampilkan kolom subjek secara langsung untuk menjaga privasi pemohon.
```

---

## 7. Tahap 7: Penjaminan Mutu & Pengujian (Prompt 7.1 sampai 7.7)

Tempelkan blok berikut di akhir bagian `TUGAS`:
```markdown
Terapkan `docs/keputusan-final.md`:
- Tambahkan Kasus Uji Otomatis:
  1. Memastikan tidak ada foto, ilustrasi, atau teks resmi tiruan situs induk di seluruh halaman aplikasi.
  2. Logo identifikasi hanya tampil jika `APP_SHOW_OFFICIAL_LOGO=true`, memiliki label "Objek penelitian", dan mekanisme fallback ke placeholder bekerja sempurna saat berkas logo dihapus.
  3. Banner prototipe dan klausul hak cipta logo wajib ada di seluruh halaman publik.
  4. Situs tidak dapat diindeks oleh mesin pencari (`robots.txt` dan meta tag melarang indexing).
  5. Lencana Buka/Tutup tidak pernah muncul untuk kantor dengan `hours_source = google_maps`.
  6. Arloji SLA terbukti berhenti (*paused*) saat tiket berada dalam status `waiting_requester`.
  7. Kantor cabang asal terbukti ditolak saat mencoba membuka tiket yang telah dieskalasi ke kantor lain.
- Verifikasi Hukum Primer (Prompt 7.7): Penulis wajib melaporkan status penyelesaian verifikasi mandiri seluruh baris aturan santunan terhadap teks primer di JDIH Kemenkeu dan peraturan.bpk.go.id sebelum pengujian UAT dimulai.
- Integritas Pengujian Pengguna: Seluruh data uji UAT wajib berupa data simulasi fiktif. Hasil skor pengujian tugas dan kuesioner SUS wajib bersumber murni dari responden nyata (tidak boleh dikarang).
```

---

## 8. Tahap 8: Penerapan & Laporan Tugas Akhir (Prompt 8.1 sampai 8.7)

Tempelkan blok berikut di akhir bagian `TUGAS`:
```markdown
Terapkan `docs/keputusan-final.md`:
- Lingkungan Hosting: Server demo dijalankan pada komputer lokal pengembang atau VPS berskala kecil. Lewati Prompt 8.4 (domain resmi) bila tidak menggunakan domain khusus. Lokasi fisik server tidak dipersoalkan untuk prototipe dengan data simulasi fiktif; hosting luar negeri dicatat sebagai asumsi prototipe (bukan keputusan hukum) dan pertanyaan penempatan server di Indonesia (UU PDP dan PP PSTE) dimasukkan ke daftar telaah hukum jika kelak memakai data nyata.
- Kepatuhan Publikasi: Pastikan konfigurasi `APP_ALLOW_INDEXING=false`, banner penafian aktif, tidak ada aset resmi selain logo identifikasi terbatas, dan `APP_SHOW_OFFICIAL_LOGO=false` pada server yang dapat diakses oleh pihak luar (hanya boleh bernilai `true` pada komputer lokal atau sesi demo tertutup, kecuali telah ada izin tertulis dari perusahaan).
- Penguncian Versi: Kunci parameter `config.platform.php` di dalam `composer.json` sesuai versi PHP server (target PHP 8.3), serta samakan versi mayor PostgreSQL di lingkungan CI dan server hosting.
- Pencadangan Database: Skrip pencadangan database tetap menerapkan enkripsi berkas cadangan meskipun menggunakan data simulasi fiktif (sebagai penerapan prosedur keamanan yang baik).
- Bahan Naskah Laporan TA (Prompt 8.6): Bagian Bab Keterbatasan Penelitian wajib memuat seluruh butir dari bagian "Asumsi untuk Laporan Tugas Akhir" pada `docs/keputusan-final.md`, termasuk bahwa jam layanan bersumber dari Google Maps publik per tanggal tertentu, bukan data internal resmi perusahaan.
```
