# ADR 0002: Penyesuaian Ruang Lingkup, Batasan Merek, dan Arsitektur Prototipe Tugas Akhir

- **Status:** Disetujui
- **Tanggal:** 19 November 2026
- **Penulis / Peneliti:** **Ghali Rahmat Ben Bela** (Politeknik Negeri Sriwijaya)

## Konteks

Proyek ini dibangun sebagai **Tugas Akhir** mahasiswa di Politeknik Negeri Sriwijaya (Polsri), Palembang. Pada rancangan awal (v1.0), terdapat ambiguitas terkait batasan legalitas penggunaan aset merek resmi PT Jasa Raharja (Persero), cakupan entri data kantor nasional yang terlampau luas, risiko penanganan berkas unggahan pemohon pada formulir publik, serta ketergantungan fitur database pada versi PostgreSQL yang belum tentu didukung oleh server *hosting* rilis.

Untuk menjaga integritas akademik, mematuhi etika hak kekayaan intelektual (HAKI), serta memastikan prototipe dapat diselesaikan secara tuntas dan teruji dalam rentang waktu pengerjaan Tugas Akhir, diperlukan keputusan final untuk mengunci ruang lingkup, arsitektur data, dan kebijakan sistem.

## Keputusan

Kami memutuskan untuk menetapkan batasan ruang lingkup dan arsitektur sebagai berikut:

1. **Status Sistem & Batasan Merek:**
   - Portal berstatus murni sebagai **prototipe penelitian akademik Tugas Akhir**, bukan kanal klaim resmi dan bukan pemberi keputusan klaim.
   - **Identitas Visual Mandiri:** Portal wajib memiliki identitas visual sendiri. Dilarang meniru gaya visual, skema warna, tata letak, maupun grafis situs resmi perusahaan. Dilarang menggunakan foto, ilustrasi, atau teks resmi perusahaan. Palet antarmuka adalah **palet netral sendiri, ditentukan di Tahap 2B (`docs/03b-tahap2-desain-stitch-figma.md`), tidak diambil dari warna logo resmi, dan masih dapat berubah**.
   - **Pengecualian Logo Resmi Terbatas:** Logo resmi PT Jasa Raharja diperbolehkan secara terbatas semata-mata atas **izin lisan, tanggal 18 November 2026, belum tertulis** dari dosen pembimbing (izin perusahaan: belum ada), khusus sebagai elemen identifikasi objek penelitian: satu berkas di `assets-mentah/merek/`, sumber dicatat di `sumber.md`, tidak diubah, tampil kecil dengan label *"Objek penelitian"* di header dan footer, memiliki *fallback* otomatis ke *placeholder*, dan dikendalikan via flag `APP_SHOW_OFFICIAL_LOGO` (default `false`; `true` hanya di komputer lokal / demo tertutup). Selama belum ada izin tertulis perusahaan, versi berlogo resmi tidak dipasang di alamat publik.
   - Setiap halaman publik menampilkan banner *"Prototipe penelitian, bukan situs resmi"* dan tautan ke kanal resmi. Footer memuat klausul resmi hak cipta logo: *"Logo milik PT Jasa Raharja, dipakai untuk identifikasi objek penelitian atas izin dosen pembimbing. Belum ada izin tertulis dari perusahaan."* Pengindeksan mesin pencari dimatikan (`APP_ALLOW_INDEXING=false`).

2. **Cakupan Data Kantor & Jam Layanan:**
   - Data kantor dibatasi pada: Kantor Pusat, 2 kantor wilayah contoh (Jawa Timur dan Jawa Tengah dari Bagian 2.5), serta **satu provinsi lengkap: Sumatera Selatan** (seluruh Kantor Wilayah/Cabang dan Kantor Pelayanan di Sumsel). Data disalin secara manual dari halaman resmi daftar kantor situs Jasa Raharja. Gerai Samsat tidak masuk cakupan. Wajib menyertakan `source_url` dan `verified_at`.
   - Data jam layanan disalin secara **manual** mengikuti urutan prioritas: (1) situs resmi (`hours_source = official`), (2) konfirmasi telepon atau kunjungan (`hours_source = phone`), dan (3) Google Maps sebagai cadangan berlabel (`hours_source = google_maps`, tanggal `hours_verified_at`, tanpa *badge* Buka/Tutup). Dilarang mengarang jam umum tanpa sumber. Lencana status *"Buka sekarang / Tutup"* HANYA diberikan untuk data bersumber `official` atau `phone`. Bila jam layanan tidak ada, bagian informasi jam disembunyikan. Risiko ketentuan penggunaan (*Terms of Service*) Google Maps terkait larangan penayangan massal dicatat sebagai asumsi simulasi akademik.

3. **Penundaan Fitur Lampiran Berkas ke Fase 2:**
   - Fitur unggah lampiran berkas konsultasi (FR-C7) resmi **ditunda ke Fase 2** dan ditiadakan dari cakupan MVP Fase 1. Tabel `consultation_attachments`, konfigurasi `attachments_enabled`/`attachment_retention_days`, dan *job* `attachments:purge` ditiadakan.

4. **Formulasi SLA & Manajemen Eskalasi:**
   - Target SLA operasional diatur di `settings` (respons pertama 1 hari kerja, penyelesaian 3 hari kerja, tutup otomatis 14 hari). **Arloji SLA dihentikan sementara (*paused*) selama tiket berstatus `waiting_requester`** dan berjalan kembali saat pemohon membalas. Kolom `sla_breached_at` mencatat waktu pertama kali SLA terlewati.
   - Eskalasi tiket mencatat `from_office_id` dan `to_office_id` pada `consultation_status_histories`. Setelah eskalasi, kantor cabang asal secara otomatis kehilangan akses ke tiket.

5. **Kepatuhan Teknis & Lingkungan Hosting:**
   - Kode program wajib kompatibel dengan **PHP 8.3** (dilarang fitur khusus PHP 8.4/8.5; `config.platform.php` dikunci di `composer.json`).
   - Basis data menggunakan PostgreSQL standar **tanpa fitur khusus PG16 sampai PG18 dan tanpa NULLS NOT DISTINCT**.
   - Kolom `offices.search_vector` dilarang memakai *generated column* langsung dengan `unaccent()` (menggunakan *trigger* database atau fungsi pembungkus *immutable*).
   - Kunci unik gabungan `benefit_rules` dan `claim_rules` menggunakan *unique index* berbasis `COALESCE`.
   - Kolom sensitif (`subject` dan `comment`) dienkripsi di aplikasi (`encrypted` cast). Normalisasi kontak string kosong ke `null`. Retensi anonimisasi 12 bulan setelah tiket ditutup.
   - Hosting demo dijalankan di komputer lokal atau VPS kecil dengan akun pengguna dan data transaksi fiktif. Lokasi server tidak dipersoalkan pada prototipe sebagai **asumsi prototipe simulasi (bukan keputusan hukum)**. Pertanyaan mengenai kewajiban penempatan server di Indonesia (UU PDP dan PP PSTE) ditambahkan ke dalam daftar pertanyaan telaah bagi bagian hukum apabila kelak sistem hendak diimplementasikan dengan data nyata.

## Konsekuensi

### Positif
- **Kepastian Hukum & Akademik:** Proyek terbebas dari sengketa peniruan merek korporasi publik karena menegakkan identitas visual sendiri, banner penafian yang tegas, serta pembatasan logo resmi berlabel objek penelitian yang dikendalikan oleh flag lingkungan.
- **Beban Kerja Realistis:** Pengurangan ruang lingkup entri data ke satu provinsi penuh (Sumatera Selatan) dan penundaan fitur lampiran berkas ke Fase 2 membebaskan pengembang dari risiko kerentanan berkas (*malware/shell upload*) dan beban kepatuhan penyimpanan berkas sensitif UU PDP, sehingga fokus dapat diarahkan penuh pada pematangan alur konsultasi berstatus tiket dan perhitungan SLA yang akurat.
- **Portabilitas Server Tinggi:** Kepatuhan terhadap PHP 8.3 dan PostgreSQL standar (tanpa fitur khusus PG16–PG18) menjamin sistem dapat berjalan lancar di berbagai penyedia layanan cloud/VPS tanpa kendala ketidakcocokan versi database.

### Negatif / Kompromi
- Pemohon belum dapat mengunggah bukti kuitansi atau surat keterangan dokter secara langsung di dalam portal pada Fase 1 (harus dijelaskan secara naratif pada kolom pesan atau ditunjukkan saat verifikasi tatap muka di kantor cabang).
- Informasi jam layanan operasional kantor cabang mengandalkan data publik Google Maps per tanggal verifikasi tertentu bila situs resmi tidak mencantumkan, bukan API data *real-time* internal perusahaan.

---

> **Catatan Penomoran ADR:** ADR ini bernomor **0002**. ADR berikutnya terkait evaluasi dan pemilihan skill desain antarmuka (misalnya adopsi `ui-ux-pro-max` atau `frontend-design`) nantinya akan bernomor **0003**.
