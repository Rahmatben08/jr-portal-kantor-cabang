# Rancangan Sistem

**Rancang Bangun Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan Berbasis Web pada PT Jasa Raharja Menggunakan PHP Framework Laravel dan PostgreSQL**

| | |
|---|---|
| Versi | 1.2 (penyelarasan Mode B aturan merek & tambahan data Kanwil Sumsel) |
| Tanggal | 18 November 2026 |
| Stack | Laravel 13 (PHP 8.3+), PostgreSQL, Livewire 4, Filament 5, Tailwind CSS 4 |
| Alat kerja | Antigravity + GitHub |

Dokumen ini adalah **sumber acuan tunggal**. Semua prompt di file `01` sampai `09` membaca dokumen ini (setelah disalin ke repo sebagai `docs/00-rancangan-sistem.md`). Kalau ada keputusan yang berubah, ubah di sini dulu.

---

## 1. Gambaran umum

### 1.1 Latar belakang

PT Jasa Raharja (Persero) menyelenggarakan asuransi sosial bagi korban kecelakaan lalu lintas dan angkutan umum. Menurut halaman beranda resminya (dicek 18 November 2026), perusahaan punya jaringan 29 Kantor Wilayah, 63 Kantor Cabang, dan 31 Kantor Pelayanan, dengan kanal digital JR Care, JR Connect, dan MyJasfren, serta WhatsApp 1500020.

Informasi kantor cabang dan tata cara klaim sudah ada di kanal resmi. Portal ini diusulkan sebagai **lapisan informasi dan konsultasi yang berfokus pada kantor cabang**: masyarakat menemukan kantor yang tepat, memahami dokumen dan batas waktu klaim, lalu bertanya ke kantor terkait tanpa harus datang dulu.

> **Hipotesis masalah (harus dibuktikan lewat wawancara/kuesioner, jangan ditulis sebagai fakta):** korban atau keluarga sering tidak tahu kantor mana yang melayani, dokumen apa yang harus disiapkan, dan berapa lama batas pengajuan, sehingga bolak-balik ke kantor atau terlambat mengajukan.

### 1.2 Rumusan masalah

1. Bagaimana menyajikan profil kantor cabang (alamat, kontak, jam layanan, wilayah) agar mudah dicari dan selalu mutakhir?
2. Bagaimana membantu masyarakat memahami jenis santunan, dokumen yang diperlukan, dan batas waktu pengajuan sesuai kondisi korban?
3. Bagaimana menyediakan layanan konsultasi klaim yang tercatat, bisa dilacak, dan terarah ke kantor yang tepat, tanpa mengorbankan keamanan data pribadi?
4. Bagaimana memastikan staf kantor cabang hanya mengakses konsultasi dan data milik cabangnya?

### 1.3 Tujuan

1. Membangun portal web publik dengan direktori kantor (pencarian, filter, detail, rute).
2. Membangun **Panduan Santunan** berbasis aturan: jenis kondisi korban → daftar dokumen, batas waktu, dan batas nominal informatif beserta dasar hukumnya.
3. Membangun layanan konsultasi berbasis tiket dengan kode pelacakan, balasan petugas, status, dan SLA internal.
4. Membangun panel admin berperan (pusat, admin kantor, petugas) dengan jejak audit.
5. Menguji kegunaan (SUS), kecepatan, aksesibilitas, dan keamanan.

### 1.4 Ruang lingkup

| Termasuk (MVP) | Tidak termasuk |
|---|---|
| Direktori kantor, profil, jam layanan, peta, tautan rute | Pengajuan klaim resmi, unggah berkas klaim, persetujuan atau penolakan klaim |
| Panduan Santunan (wizard dokumen dan batas waktu) | Penentuan layak/tidaknya klaim atau perhitungan nominal pasti |
| Konsultasi tiket, pelacakan, balasan, notifikasi email | Pembayaran, pencairan, integrasi ke sistem inti santunan |
| FAQ, berita/himbauan sederhana, dasar hukum | Aplikasi mobile, chat langsung (real time) |
| Panel admin, peran per kantor, jejak audit, laporan agregat | Integrasi WhatsApp Business API, SSO internal (Fase 2) |

### 1.5 Posisi terhadap kanal resmi (wajib dipatuhi)

- Portal ini **informasi umum dan konsultasi**, bukan keputusan klaim. Setiap halaman yang memuat nominal atau syarat harus menampilkan penafian dan tautan ke kanal resmi.
- **Mode Merek B (Identifikasi Subjek Penelitian):** Logo dan foto kantor resmi PT Jasa Raharja dari `jasaraharja.co.id` boleh dipakai sebagai identifikasi objek penelitian dari folder `assets-mentah/merek/` selama berkas `assets-mentah/merek/sumber.md` terisi lengkap (mencatat URL sumber resmi, tanggal unduh, dan dasar penggunaan). Logo tidak boleh diubah warna/proporsinya dan memiliki satu slot di Header/Footer (`config/branding.php`) yang otomatis kembali (*fallback*) ke *placeholder* bila berkas logo atau `sumber.md` tidak tersedia. Teks resmi tetap tidak boleh disalin mentah (ditulis ulang dengan kata sendiri dan dikutip sumbernya).
- Karena adanya logo identifikasi objek penelitian dapat membuat pengunjung mengira situs ini adalah kanal resmi, label **"Prototipe penelitian"** dan penafian **"Portal ini bukan situs/kanal resmi PT Jasa Raharja"** wajib ditampilkan lebih jelas di Header, Footer, dan Kotak Informasi Umum.
- Isi hukum (nominal, batas waktu, dokumen) disimpan sebagai **data bertanggal dan bersumber** yang bisa diubah admin pusat, bukan ditulis di kode.

### 1.6 Metode pengembangan

Prototyping bertahap dengan siklus: rancang → desain → bangun → uji → tinjau. Setiap tahap punya file prompt dan satu atau lebih Pull Request. Peta tahap ada di bagian 12.

---

## 2. Dasar informasi (hasil riset 18 November 2026)

Angka dan aturan di bawah ini bahan **data awal seeder**, bukan kebenaran final. Setiap baris harus diverifikasi ke teks aturan atau halaman resmi sebelum tampil di produksi (kolom `verified_at` dan `needs_verification`).

### 2.1 Dasar hukum

| Aturan | Peran | Sumber |
|---|---|---|
| UU No. 33 Tahun 1964 | Dana pertanggungan wajib kecelakaan penumpang angkutan umum | Halaman Jasa Raharja; indonesiabaik.id |
| UU No. 34 Tahun 1964 | Dana kecelakaan lalu lintas jalan | Halaman Jasa Raharja; indonesiabaik.id |
| PP No. 17 Tahun 1965 | Pelaksanaan dana kecelakaan penumpang | sorotutama.com (sekunder) |
| PP No. 18 Tahun 1965 | Pelaksanaan dana kecelakaan lalu lintas jalan (termasuk batas waktu tuntutan) | sorotutama.com (sekunder) |
| PMK 15/PMK.010/2017 | Besar santunan dan iuran wajib penumpang angkutan umum | sorotutama.com; dailymailindonesia.com (sekunder) |
| PMK 16/PMK.010/2017 | Besar santunan dan SWDKLLJ kendaraan bermotor; berlaku sejak 1 Juni 2017 | pasal.id (status "belum ditinjau") |

Catatan: sebuah artikel hukumonline (13 November 2024) menautkan judul "Ketentuan Santunan Korban Kecelakaan Lalu Lintas Disesuaikan", tetapi isinya tidak terbaca. Pencarian tidak menemukan PMK pengganti, namun **status berlaku harus dicek ulang di JDIH Kemenkeu** sebelum rilis.

### 2.2 Besaran santunan (data awal)

| Kode | Jenis | Nilai | Penerima / catatan | Sumber |
|---|---|---|---|---|
| `DEATH` | Meninggal dunia | Rp50.000.000 | Ahli waris | Beranda Jasa Raharja; PMK 16 Pasal 3 ayat (2) huruf a |
| `PERM_DISABILITY` | Cacat tetap | Persentase tingkat cacat x Rp50.000.000 (maks 100%) | Korban. Persentase menurut PP 18/1965 Pasal 10 ayat (3) | sorotutama; hukumonline |
| `MEDICAL` | Biaya perawatan | Maks Rp20.000.000 per orang (jalan, darat, sungai/danau/feri, laut); maks Rp25.000.000 untuk angkutan udara | Dibayar ke rumah sakit | Beranda Jasa Raharja; sorotutama |
| `BURIAL` | Penguburan | Rp4.000.000 | Hanya bila tidak ada ahli waris; ke penyelenggara penguburan. PMK 16 Pasal 4 | pasal.id |
| `AMBULANCE` | Ambulans | Maks Rp500.000 | | sorotutama; hukumonline |
| `FIRST_AID` | Pertolongan pertama (P3K) | Maks Rp1.000.000 | | sorotutama; hukumonline |

Jenis perlindungan menurut beranda: perlindungan penumpang angkutan umum resmi dan perlindungan pihak ketiga (di luar kendaraan penyebab kecelakaan). Ini menentukan rezim aturan (`coverage_type`): `public_transport` dan `road_traffic`.

### 2.3 Batas waktu dan aturan

| Kode | Aturan | Sumber |
|---|---|---|
| `FILING_DEADLINE` | Tuntutan diajukan paling lama **6 bulan** sejak kecelakaan, atau hak gugur (PP 18/1965 Pasal 18 ayat 1) | sorotutama (sekunder) |
| `PAYOUT_CLAIM_DEADLINE` | Santunan yang sudah disahkan ditagih dalam **3 bulan** | sorotutama |
| `LAWSUIT_DEADLINE` | Gugatan ke pengadilan dalam **6 bulan** sejak tuntutan ditolak tertulis | sorotutama |
| `MEDICAL_WINDOW` | Kematian atau cacat tetap terjadi dalam **365 hari** sejak kecelakaan; perawatan dihitung paling lama 365 hari | sorotutama |

Satu sumber sekunder saja. **Wajib dicocokkan ke teks PP 18/1965** sebelum ditampilkan sebagai fakta.

### 2.4 Dokumen per kondisi korban (data awal)

Dokumen dasar untuk semua pengajuan: formulir pengajuan santunan; formulir keterangan singkat kecelakaan; formulir kesehatan korban; keterangan ahli waris bila korban meninggal.

| Kondisi (`claim_scenarios`) | Dokumen pendukung |
|---|---|
| A. Luka-luka dirawat | Laporan polisi + sketsa TKP; kuitansi asli biaya perawatan dan obat; fotokopi KTP korban; surat kuasa bila diwakilkan; surat rujukan bila pindah rumah sakit |
| B. Luka hingga cacat tetap | Laporan polisi + sketsa TKP; keterangan cacat tetap dari dokter; fotokopi KTP korban; foto kondisi cacat |
| C. Luka lalu meninggal dunia | Laporan polisi + sketsa TKP; surat kematian; fotokopi KTP korban dan KK ahli waris; surat nikah atau akta kelahiran/kenal lahir; kuitansi asli perawatan dan obat; surat rujukan bila ada |
| D. Meninggal di tempat kejadian | Laporan polisi + sketsa TKP; surat kematian; fotokopi KTP dan KK; surat nikah atau akta kelahiran/kenal lahir |

Sumber: indonesiabaik.id (sekunder). Cocokkan dengan halaman Layanan Santunan di situs resmi.

### 2.5 Kanal resmi dan data kantor

| Item | Nilai (dari situs resmi, dicek 18 November 2026) |
|---|---|
| Kantor Pusat | Jl. H. R. Rasuna Said Kav. C-2, Kuningan, Jakarta 12920; telp (021) 5203454 |
| Email pengaduan | pelayanan.pengaduan@jasaraharja.co.id |
| WhatsApp / call center | 1500020 (juga tercantum 081210500500) |
| Aplikasi | JR Care, JR Connect, MyJasfren |
| Media sosial | Instagram `@pt_jasaraharja`, X `@pt_jasaraharja`, TikTok `@jasaraharja.official`, Facebook JasaRaharja |
| Jaringan kantor | 29 Kanwil, 63 Cabang, 31 Kantor Pelayanan (hanya jumlah; daftar alamat ada di halaman kantor `jasaraharja.co.id/id/complaint/{n}`) |
| Contoh kantor | 1) Kanwil Sumatera Selatan, Jl. Kapten A. Rivai No. 18, Kec. Ilir Timur I, Palembang, Sumatera Selatan, (0711) 354040.<br>2) Kanwil Utama Jawa Timur, Jl. P. Diponegoro No. 96-98, Surabaya, (031) 5675102.<br>3) Kanwil Utama Jawa Tengah, Jl. Sultan Agung No.100, Wonotingal, Candisari, Semarang, (024) 3546140 |

Bentuk data per kantor di situs resmi: nama, jenis (wilayah/cabang/pelayanan), alamat, telepon, email, tautan "Rute", foto, dan kontak pimpinan. **Tidak ada** jam layanan dan koordinat. Karena itu `office_hours` dan koordinat di portal ini diisi manual lewat konfirmasi kantor dan boleh kosong.

Data kontak pribadi pejabat tidak disimpan di portal (hanya jabatan, bila perlu).

---

## 3. Aktor dan peran

| Aktor | Akun? | Hak utama |
|---|---|---|
| Pengunjung | Tidak | Lihat kantor, panduan, FAQ, berita |
| Penanya | Tidak (pakai kode tiket + PIN) | Kirim konsultasi, lacak, balas, beri penilaian |
| Petugas layanan (`officer`) | Ya | Lihat dan jawab tiket kantornya, catatan internal, ubah status |
| Admin kantor (`branch_admin`) | Ya | Semua hak petugas + kelola profil kantor dan jam layanan kantornya + kelola petugas kantornya |
| Admin pusat (`super_admin`) | Ya | Semua kantor, regulasi, besaran, dokumen, FAQ, berita, pengguna, jejak audit, laporan |

Peran disimpan di `users.role`. Pembatasan per kantor lewat `users.office_id` dan Policy (bukan hanya menyembunyikan menu).

---

## 4. Kebutuhan

### 4.1 Fungsional

**A. Direktori kantor**

| ID | Kebutuhan |
|---|---|
| FR-A1 | Daftar kantor dengan pencarian nama/alamat (toleran salah ketik) dan filter provinsi, kota, jenis kantor |
| FR-A2 | Halaman detail kantor: alamat, telepon, email, jam layanan, wilayah kerja, kantor induk dan kantor di bawahnya, tombol rute, tombol "Konsultasi ke kantor ini" |
| FR-A3 | Peta lokasi (bila ada koordinat) dan tautan rute dari alamat bila koordinat kosong |
| FR-A4 | Penanda "terakhir diverifikasi" pada setiap kantor |
| FR-A5 | Status buka/tutup hanya bila jam layanan terkonfirmasi; bila tidak, tidak ditampilkan |

| **B. Panduan Santunan** | |
| ID | Kebutuhan |
|---|---|
| FR-B1 | Wizard 3 langkah: kondisi korban → jenis perlindungan (angkutan umum / lalu lintas jalan / tidak tahu) dan pilihan opsional provinsi/kota → hasil |
| FR-B2 | Hasil: daftar dokumen (centang), batas waktu pengajuan, batas nominal informatif, dasar hukum, kantor yang disarankan (berdasarkan provinsi/kota bila dipilih, atau ajakan ke direktori kantor), tombol konsultasi |
| FR-B3 | Daftar dokumen bisa dicetak atau diunduh PDF |
| FR-B4 | Halaman "Dasar Hukum dan Besaran Santunan" dari database, dengan tanggal berlaku dan tanggal verifikasi |
| FR-B5 | Penafian jelas di bagian atas setiap hasil. Tidak ada kalimat "Anda berhak" atau "klaim Anda disetujui" |

**C. Konsultasi**

| ID | Kebutuhan |
|---|---|
| FR-C1 | Formulir konsultasi: kantor tujuan (hanya kantor aktif dengan `handles_claims = true`, atau pilihan "Layanan Pusat" yang mengarahkan tiket ke kantor `head_office`), topik, subjek, pesan, nama, kontak (email dan/atau telepon), persetujuan data pribadi |
| FR-C2 | Sistem membuat kode tiket acak dan PIN 6 digit, ditampilkan sekali dan dikirim lewat email bila ada |
| FR-C3 | Halaman pelacakan (kode + PIN): status, riwayat percakapan, kolom balasan |
| FR-C4 | Notifikasi email ke penanya saat petugas membalas, dan ke petugas saat tiket baru |
| FR-C5 | Petugas: kotak masuk per kantor, ambil tiket (assign), balas, catatan internal, ubah status, balasan siap pakai |
| FR-C6 | Eskalasi tiket ke kantor wilayah/pusat dengan catatan |
| FR-C7 | Lampiran opsional (fitur bisa dimatikan): pdf/jpg/png maks 5 MB, disimpan privat, dihapus otomatis setelah tiket ditutup |
| FR-C8 | Penilaian kepuasan (1 sampai 5 dan komentar) setelah tiket dijawab |
| FR-C9 | Penutupan otomatis tiket yang menunggu penanya melewati batas hari |
| FR-C10 | Anonimisasi data pribadi tiket setelah masa simpan |

**D. Konten**

| ID | Kebutuhan |
|---|---|
| FR-D1 | FAQ per kategori, dikelola admin |
| FR-D2 | Berita/himbauan sederhana (judul, isi, tanggal, kantor opsional) |
| FR-D3 | Halaman kanal resmi, kebijakan privasi, dan penafian |

**E. Admin dan keamanan**

| ID | Kebutuhan |
|---|---|
| FR-E1 | Login staf, kata sandi kuat, pembatasan percobaan, autentikasi dua langkah bila tersedia |
| FR-E2 | Pembatasan akses per peran dan per kantor (Policy), diuji otomatis |
| FR-E3 | Jejak audit: siapa mengubah regulasi/kantor, siapa membuka atau membalas tiket |
| FR-E4 | Dasbor agregat: tiket baru, rata-rata waktu respons pertama, tiket melewati SLA, tiket per kantor, topik terbanyak |
| FR-E5 | Ekspor laporan agregat CSV (tanpa data pribadi) |
| FR-E6 | Perintah artisan `admin:create` untuk akun pertama (tanpa kata sandi bawaan) |

### 4.2 Non-fungsional

| ID | Kebutuhan | Target |
|---|---|---|
| NFR-1 | Performa halaman publik (HP, 4G) | LCP < 2,5 detik, CLS < 0,1, Lighthouse Performance >= 90 |
| NFR-2 | Aksesibilitas | WCAG 2.2 AA, Lighthouse Accessibility >= 95 |
| NFR-3 | Keamanan | OWASP Top 10 ditinjau, tidak ada temuan tinggi/sedang tersisa |
| NFR-4 | Privasi | Sesuai prinsip UU No. 27 Tahun 2022 (PDP): minimisasi, persetujuan, retensi, hak hapus |
| NFR-5 | Ketersediaan | Target 99% (usulan, sesuaikan dengan hosting) |
| NFR-6 | Kegunaan | Skor SUS >= 68 dari responden nyata |
| NFR-7 | Responsif | Nyaman di 360px sampai desktop |
| NFR-8 | Kemudahan pemeliharaan | Tes Pest hijau di PostgreSQL, Pint dan Larastan lulus, CI wajib hijau |
| NFR-9 | Bahasa | Bahasa Indonesia sederhana, empatik (pengguna mungkin korban atau keluarga yang berduka) |
| NFR-10 | Data hukum | Setiap nominal/aturan punya dasar hukum, tanggal berlaku, tanggal verifikasi |

---

## 5. Use case

```mermaid
flowchart LR
  P([Pengunjung])
  Q([Penanya])
  O([Petugas layanan])
  B([Admin kantor])
  S([Admin pusat])

  subgraph Portal
    U1(Cari dan lihat kantor)
    U2(Gunakan Panduan Santunan)
    U3(Baca FAQ dan berita)
    U4(Kirim konsultasi)
    U5(Lacak dan balas tiket)
    U6(Beri penilaian)
    U7(Jawab dan kelola tiket)
    U8(Eskalasi tiket)
    U9(Kelola profil kantor)
    U10(Kelola petugas kantor)
    U11(Kelola regulasi, dokumen, FAQ, berita)
    U12(Kelola pengguna dan lihat audit)
    U13(Lihat laporan agregat)
  end

  P --> U1
  P --> U2
  P --> U3
  Q --> U4
  Q --> U5
  Q --> U6
  O --> U7
  O --> U8
  B --> U9
  B --> U10
  S --> U11
  S --> U12
  S --> U13
  B --> U13
  U4 -.->|termasuk| U1
  U2 -.->|diperluas| U4
```

Spesifikasi tertulis tiap use case (aktor, prasyarat, alur utama, alur alternatif, hasil) dibuat di Tahap 1 (`docs/uml/`).

---

## 6. Alur utama

### 6.1 Panduan Santunan

```mermaid
flowchart TD
  A["Mulai"] --> B["Pilih kondisi korban A sampai D"]
  B --> C{"Jenis perlindungan + kota opsional?"}
  C -->|Angkutan umum| D["coverage = public_transport"]
  C -->|Lalu lintas jalan| E["coverage = road_traffic"]
  C -->|Tidak tahu| F["coverage = unknown, tampilkan keduanya + saran konsultasi"]
  D --> G["Ambil aturan, dokumen, batas nominal, dan saran kantor dari database"]
  E --> G
  F --> G
  G --> H["Tampilkan Kotak Informasi Umum (penafian) di atas + hasil + dasar hukum + tanggal verifikasi"]
  H --> I{"Lanjut?"}
  I -->|Cetak/unduh| J["Daftar dokumen cetak/PDF"]
  I -->|Konsultasi| K["Form konsultasi terisi skenario & kantor"]
  I -->|Cari kantor| L["Direktori kantor"]
```

### 6.2 Konsultasi

```mermaid
sequenceDiagram
  actor Q as Penanya
  participant W as Portal
  participant D as PostgreSQL
  participant M as Antrean email
  actor O as Petugas kantor

  Q->>W: Isi form + setuju data pribadi
  W->>W: Validasi, throttle, honeypot
  W->>D: Simpan tiket (data pribadi terenkripsi), hash PIN
  W-->>Q: Kode tiket + PIN (ditampilkan sekali)
  W->>M: Email konfirmasi ke penanya, notifikasi ke kantor
  O->>W: Buka kotak masuk kantornya
  W->>D: Catat audit baca, tugaskan ke petugas
  O->>W: Balas (status = answered)
  W->>M: Email "ada balasan" tanpa isi pesan
  Q->>W: Lacak dengan kode + PIN
  W-->>Q: Riwayat dan balasan
  Q->>W: Balas atau beri penilaian
```

### 6.3 Status tiket

```mermaid
stateDiagram-v2
  [*] --> new
  new --> in_progress: petugas mengambil
  new --> spam: ditandai spam
  in_progress --> waiting_requester: petugas minta info
  in_progress --> answered: petugas menjawab
  waiting_requester --> in_progress: penanya membalas
  waiting_requester --> closed: lewat batas hari (otomatis)
  answered --> in_progress: penanya membalas
  answered --> closed: selesai atau lewat batas hari
  closed --> [*]
  spam --> [*]
```

| Kode | Label (UI) |
|---|---|
| `new` | Baru |
| `in_progress` | Sedang diproses |
| `waiting_requester` | Menunggu balasan Anda |
| `answered` | Sudah dijawab |
| `closed` | Selesai |
| `spam` | Ditandai spam (hanya terlihat staf) |

### 6.4 SLA dan eskalasi (usulan, harus dikonfirmasi perusahaan)

- Respons pertama: target 1 hari kerja. Penyelesaian: 3 hari kerja. Nilai disimpan di `settings` agar bisa diubah.
- Perhitungan SLA menggunakan hari kerja (Senin–Jumat di luar daftar `settings.holidays`). Arloji SLA penyelesaian **dihentikan sementara (*paused*)** selama tiket berstatus `waiting_requester` (menunggu balasan penanya).
- Tiket yang melewati target SLA diberi penanda `sla_breached_at` dan ditampilkan sebagai "melewati SLA" di dasbor.
- Eskalasi: petugas atau admin kantor memindahkan `office_id` ke kantor induk (wilayah/pusat) atau kantor tujuan lain dengan catatan wajib. Kolom `original_office_id` menyimpan kantor tujuan paling awal saat tiket dibuat, sedangkan perpindahan setiap tahap (`from_office_id` → `to_office_id`) tersimpan di `consultation_status_histories`. Setelah dieskalasi, kantor asal tidak lagi memiliki akses ke tiket tersebut.
- Tiket yang ditujukan ke "Layanan Pusat" (`head_office`) dapat ditangani oleh petugas/admin yang ditempatkan di Kantor Pusat maupun oleh `super_admin`.
- Tiket yang menunggu penanya (`waiting_requester`) atau sudah dijawab (`answered`) tanpa aktivitas lebih dari 14 hari ditutup otomatis (nilai usulan di `settings.auto_close_days`).

---

## 7. Rancangan antarmuka

### 7.1 Sitemap

| Rute | Halaman | Isi utama |
|---|---|---|
| `/` | Beranda | Pencarian kantor, 3 jalur cepat (Cari kantor, Panduan santunan, Konsultasi), penafian, berita terbaru |
| `/kantor` | Direktori kantor | Pencarian, filter, daftar, peta |
| `/kantor/{slug}` | Detail kantor | Profil, kontak, jam, rute, kantor di bawahnya, tombol konsultasi |
| `/panduan-santunan` | Wizard | 3 langkah, hasil, cetak |
| `/dasar-hukum` | Dasar hukum dan besaran | Tabel dari database, tanggal verifikasi |
| `/faq` | FAQ | Per kategori, pencarian |
| `/berita`, `/berita/{slug}` | Berita/himbauan | Daftar dan detail |
| `/konsultasi` | Form konsultasi | Pilih kantor, isi, persetujuan |
| `/konsultasi/lacak` | Pelacakan | Kode + PIN, riwayat, balas |
| `/kanal-resmi` | Kanal resmi | Kontak dan aplikasi resmi, tautan keluar |
| `/privasi`, `/penafian` | Kebijakan | Teks dari admin |
| `/admin` | Panel admin (Filament) | Berdasarkan peran |
| `/up` | Health check | |

### 7.2 Prinsip desain

- Tenang, jelas, tepercaya. Tidak ramai. Kontras tinggi. Teks besar di HP.
- Bahasa empatik dan sederhana, tanpa jargon hukum. Contoh: "Berikut dokumen yang biasanya diminta" bukan "Persyaratan administratif wajib".
- Penafian tampil sebagai kotak informasi yang jelas, bukan huruf kecil.
- Jalur utama selalu terlihat: Cari kantor, Panduan santunan, Konsultasi.
- Tidak ada animasi yang mengganggu. Hormati `prefers-reduced-motion`.

### 7.3 Sketsa halaman kunci

```
BERANDA (mobile)                 DETAIL KANTOR (mobile)
+---------------------------+    +---------------------------+
| [Logo placeholder]  [Menu]|    | < Kantor                  |
| Label: Prototipe penelitian|   | Kantor Cabang X           |
|                           |    | Diverifikasi: 18 Nov 2026 |
| Cari kantor terdekat      |    | [Rute] [Telepon] [Email]  |
| [ kota / nama kantor  ][Q]|    | Alamat ........           |
|                           |    | Jam layanan: ....         |
| [Cari kantor]             |    | Wilayah kerja: ....       |
| [Panduan santunan]        |    | [Konsultasi ke kantor ini]|
| [Kirim konsultasi]        |    | Kantor di bawahnya: ...   |
|                           |    +---------------------------+
| (i) Informasi umum, bukan |
|     keputusan klaim.      |
| Berita terbaru ...        |
+---------------------------+

WIZARD HASIL (mobile)            LACAK TIKET (mobile)
+---------------------------+    +---------------------------+
| Kondisi: Luka dirawat     |    | Tiket KS-20261118-7QF4    |
| Batas pengajuan: 6 bulan* |    | Status: Sudah dijawab     |
| Dokumen (centang):        |    | ----- percakapan -----    |
| [ ] Laporan polisi + sketsa|   | Anda: ...                 |
| [ ] Kuitansi asli ...     |    | Petugas: ...              |
| Batas nominal: s.d. Rp20 jt|   | [ Balas ........ ] [Kirim]|
| Dasar hukum: ... (tgl)    |    | Beri penilaian: * * * * * |
| (i) Informasi umum ...    |    +---------------------------+
| [Cetak] [Konsultasi] [Kantor]|
+---------------------------+
```

---

## 8. Arsitektur

```mermaid
flowchart LR
  subgraph Klien
    HP[Browser HP/desktop]
  end
  subgraph Server
    N[Nginx + HTTPS]
    A[Laravel 13: Blade, Livewire 4, Alpine]
    F[Filament 5: /admin]
    Q[Queue worker]
    S[Scheduler]
  end
  subgraph Data
    PG[(PostgreSQL)]
    FS[(Disk privat: lampiran)]
    C[(Cache)]
  end
  EM[SMTP email]

  HP --> N --> A
  N --> F
  A --> PG
  F --> PG
  A --> C
  A --> FS
  A --> Q
  Q --> EM
  S --> A
```

| Bagian | Pilihan | Alasan |
|---|---|---|
| Pola | Monolit Laravel berlapis: Controller/Livewire → Action/Service → Model | Sederhana, cukup untuk skala satu perusahaan |
| Tampilan publik | Blade + Livewire 4 + Alpine + Tailwind 4 | Dirender di server, ringan di HP, mudah dites |
| Admin | Filament 5 (butuh Livewire 4) | Cepat membangun CRUD berperan |
| Database | PostgreSQL dengan ekstensi `pg_trgm` dan `unaccent` | Pencarian kantor toleran salah ketik dan tanpa aksen |
| Antrean | Driver `database` dulu (Redis opsional) | Tanpa komponen tambahan |
| Cache | Driver `database` atau `file`; data publik di-cache dan dibersihkan saat admin mengubah | |
| Email | SMTP lewat antrean | |
| Lampiran | Disk privat, diunduh lewat rute berotorisasi | Tidak pernah dilayani langsung oleh web server |
| Uji | Pest + Livewire testing di PostgreSQL | Konsistensi perilaku dengan produksi |
| Peta | Leaflet + OpenStreetMap (tanpa kunci API), opsional | Tidak bergantung layanan berbayar |

Struktur folder utama: `app/Models`, `app/Actions`, `app/Services` (`OfficeSearch`, `GuideResolver`, `TicketCodeGenerator`, `Sla`), `app/Policies`, `app/Livewire`, `app/Filament`, `app/Notifications`, `database/seeders/data`.

---

## 9. Rancangan database (PostgreSQL)

### 9.1 ERD

```mermaid
erDiagram
  OFFICES ||--o{ OFFICES : "induk"
  OFFICES ||--o{ OFFICE_HOURS : "punya"
  OFFICES ||--o{ USERS : "menaungi"
  OFFICES ||--o{ CONSULTATIONS : "menerima"
  OFFICES ||--o{ POSTS : "opsional"
  USERS ||--o{ CONSULTATIONS : "menangani"
  USERS ||--o{ AUDIT_LOGS : "melakukan"
  CONSULTATIONS ||--o{ CONSULTATION_MESSAGES : "berisi"
  CONSULTATIONS ||--o{ CONSULTATION_STATUS_HISTORIES : "riwayat"
  CONSULTATIONS ||--o| CONSULTATION_FEEDBACKS : "dinilai"
  CONSULTATION_MESSAGES ||--o{ CONSULTATION_ATTACHMENTS : "melampirkan"
  CLAIM_SCENARIOS ||--o{ CONSULTATIONS : "skenario kondisi"
  CLAIM_SCENARIOS ||--o{ SCENARIO_DOCUMENTS : "butuh"
  DOCUMENTS ||--o{ SCENARIO_DOCUMENTS : "dipakai"
  CLAIM_SCENARIOS ||--o{ SCENARIO_BENEFITS : "mencakup"
  BENEFIT_RULES ||--o{ SCENARIO_BENEFITS : "dipakai"
  REGULATIONS ||--o{ BENEFIT_RULES : "dasar"
  REGULATIONS ||--o{ CLAIM_RULES : "dasar"
  CANNED_RESPONSES }o--o| OFFICES : "milik"
```

### 9.2 Tabel inti

Aturan umum: kunci `bigint` identity; waktu `timestamptz` (simpan UTC, tampil Asia/Jakarta); uang `bigint` rupiah dengan CHECK >= 0; `created_at`/`updated_at` di semua tabel; soft delete hanya untuk `offices`, `posts`, `faqs`.

**`offices`**

| Kolom | Tipe | Catatan |
|---|---|---|
| id | bigint PK | |
| parent_id | bigint FK null | ke `offices.id`, ON DELETE RESTRICT |
| type | varchar | CHECK in (`head_office`,`regional`,`branch`,`service_post`) |
| name | varchar | |
| slug | varchar | UNIQUE (parsial: `WHERE deleted_at IS NULL`) |
| address | text | |
| city | varchar | indeks |
| province | varchar | indeks |
| postal_code | varchar null | |
| phone | varchar null | |
| email | varchar null | |
| service_area | text null | wilayah kerja, hanya bila terkonfirmasi |
| latitude, longitude | numeric(9,6) null | CHECK rentang |
| maps_url | varchar null | |
| photo_path | varchar null | |
| head_position | varchar null | jabatan saja, tanpa nama pribadi |
| handles_claims | boolean | default true |
| is_active | boolean | |
| source_url | varchar null | halaman sumber |
| verified_at | timestamptz null | |
| search_vector | tsvector | indeks GIN; ditambah indeks `gin_trgm_ops` pada nama dan kota |

**`office_hours`**: `office_id`, `day_of_week` (0 sampai 6), `open_time` time null, `close_time` time null, `is_closed`. UNIQUE (`office_id`, `day_of_week`). Kosong berarti jam belum terkonfirmasi.

**`users`**: kolom standar + `role` (CHECK in `super_admin`,`branch_admin`,`officer`), `office_id` null (wajib untuk non-super_admin), `is_active`, `last_login_at`, kolom 2FA Filament 5 (`app_authentication_secret` text terenkripsi null, `app_authentication_recovery_codes` text terenkripsi null).

**`regulations`**: `id`, `code` (UNIQUE, mis. `PMK-16-2017`), `title`, `type` (`uu`,`pp`,`pmk`,`other`), `number`, `year`, `source_url`, `effective_from` date, `effective_to` date null, `status` (`active`,`superseded`,`unknown`), `verified_at` null, `needs_verification` boolean.

**`benefit_rules`**: `id`, `code` (mis. `DEATH`, indeks biasa non-unik agar mendukung multi-rezim, multi-moda, dan pembuatan versi baru), `name`, `coverage_type` (`road_traffic`,`public_transport`), `transport_mode` null, `kind` (`fixed`,`max`,`percent_of_max`), `amount` bigint null, `unit_note` text null, `regulation_id` FK, `article_ref` varchar null, `effective_from`, `effective_to` null, `verified_at`, `needs_verification`. CHECK `amount >= 0`.

**`claim_rules`**: `id`, `code` (mis. `FILING_DEADLINE`, indeks biasa non-unik agar mendukung versi aturan baru dengan `effective_from`/`effective_to`), `title`, `value_number` int null, `value_unit` (`day`,`month`) null, `description` text, `regulation_id` FK, `article_ref`, `effective_from` date null, `effective_to` date null, `verified_at`, `needs_verification`.

**`claim_scenarios`**: `id`, `code` (`A`..`D`), `name`, `description`, `sort`, `is_active`.

**`documents`**: `id`, `name`, `description`, `is_original_required` boolean, `is_conditional` boolean, `condition_note` null.

**`scenario_documents`**: `scenario_id`, `document_id`, `is_required`, `note`, `sort`. PK (`scenario_id`,`document_id`).

**`scenario_benefits`**: `scenario_id`, `benefit_rule_id`.

**`consultations`**

| Kolom | Tipe | Catatan |
|---|---|---|
| id | bigint PK | |
| ticket_code | varchar | UNIQUE, format `KS-YYYYMMDD-XXXX` (4 karakter acak), tidak berurutan |
| pin_hash | varchar | hash dari PIN 6 digit |
| office_id | bigint FK | kantor tujuan saat ini |
| original_office_id | bigint FK null | kantor tujuan pertama sebelum eskalasi |
| claim_scenario_id | bigint FK null | |
| topic | varchar | CHECK in (`documents`,`deadline`,`procedure`,`office_info`,`status_followup`,`other`) |
| requester_name | text | **terenkripsi** |
| requester_email | text null | **terenkripsi** |
| requester_phone | text null | **terenkripsi** |
| email_hash | varchar null | hash untuk pembatasan laju, bukan untuk pencarian |
| subject | text | **terenkripsi** |
| accident_date | date null | opsional |
| status | varchar | CHECK sesuai 6.3 |
| assigned_to | bigint FK null | |
| first_response_at, answered_at, closed_at, sla_breached_at | timestamptz null | |
| consent_version | varchar | |
| consented_at | timestamptz | |
| ip_hash | varchar null | hash berkunci, bukan IP mentah |
| anonymized_at | timestamptz null | |

Wajib: email atau telepon (string kosong dinormalisasi menjadi `null` sebelum enkripsi; CHECK di tingkat aplikasi dan constraint database `requester_email IS NOT NULL OR requester_phone IS NOT NULL`). Indeks: (`office_id`,`status`,`created_at`), (`assigned_to`,`status`), `ticket_code`.

**`consultation_messages`**: `id`, `consultation_id`, `sender_type` (`requester`,`officer`,`system`), `user_id` null, `body` text **terenkripsi**, `is_internal` boolean (catatan internal tidak pernah tampil ke penanya), `created_at`.

**`consultation_attachments`**: `id`, `message_id`, `disk_path`, `original_name` text **terenkripsi**, `mime`, `size_bytes`, `sha256`, `delete_after` timestamptz.

**`consultation_status_histories`**: `consultation_id`, `from_status`, `to_status`, `from_office_id` bigint FK null, `to_office_id` bigint FK null, `user_id` null, `note`, `created_at`.

**`consultation_feedbacks`**: `consultation_id` UNIQUE, `rating` smallint CHECK 1..5, `comment` text null **terenkripsi**.

**`faqs`**: `category`, `question`, `answer`, `sort`, `is_published`. **`posts`**: `type` (`news`,`advisory`), `title`, `slug` (UNIQUE parsial `WHERE deleted_at IS NULL`), `body`, `office_id` null, `published_at`. **`canned_responses`**: `office_id` null, `title`, `body`. **`settings`**: `key` UNIQUE, `value` jsonb. **`audit_logs`**: `user_id` null, `action`, `subject_type`, `subject_id`, `changes` jsonb (tanpa data pribadi), `ip_hash`, `created_at`.

### 9.3 Aturan PostgreSQL

- Ekstensi `pg_trgm` dan `unaccent` dibuat lewat migrasi dengan `CREATE EXTENSION IF NOT EXISTS`.
- Pencarian kantor: gabungan `tsvector` (kata utuh) dan trigram (salah ketik), diurutkan menurut kemiripan.
- Semua foreign key punya aturan hapus eksplisit. `consultations` tidak ikut terhapus bila kantor dinonaktifkan (kantor memakai soft delete).
- `CHECK` untuk enum teks dan rentang angka. Pertimbangkan enum PHP di aplikasi, bukan enum PostgreSQL (lebih mudah dimigrasi).
- Data pribadi di `consultations` dan `consultation_messages` memakai cast `encrypted` Laravel. Kolom terenkripsi tidak bisa dicari, maka pencarian tiket hanya lewat `ticket_code`, kantor, status, tanggal.
- Seeder idempoten (`firstOrCreate`) dan tidak menimpa perubahan admin.

### 9.4 Data awal (seeder)

`regulations`, `benefit_rules`, `claim_rules`, `claim_scenarios`, `documents`, `scenario_documents` (dari bagian 2), `faqs` (dari copywriting yang disetujui), tiga kantor contoh dari bagian 2.5 beserta `source_url`, dan `settings` (SLA, batas hari, masa simpan). Daftar kantor lengkap diimpor dari CSV yang disusun manual dari situs resmi (perintah `offices:import`), bukan ditebak.

---

## 10. Keamanan dan privasi

### 10.1 Pengendalian keamanan

| Risiko | Pengendalian |
|---|---|
| Akses tiket kantor lain | Policy + `office_id` scope, tes otomatis "petugas kantor A tidak bisa melihat tiket kantor B" |
| Tebak kode tiket | Kode acak, PIN di-hash, pembatasan laju dan kunci 15 menit setelah 5 gagal |
| Spam/bot | Honeypot, throttle per IP dan per email-hash, Turnstile atau CAPTCHA opsional |
| SQL injection, XSS, CSRF | Eloquent/query builder berparameter, escape Blade, CSRF aktif |
| Mass assignment | `$fillable` eksplisit |
| Unggahan berbahaya | Validasi tipe dan ukuran, nama acak, disk privat, unduh lewat rute berotorisasi, pemindaian bila tersedia |
| Penyalahgunaan akun staf | Kata sandi kuat, 2FA, penguncian percobaan, sesi aman, jejak audit |
| Kebocoran konfigurasi | `APP_DEBUG=false`, rahasia hanya di `.env` server dan GitHub Secrets |
| Kebocoran data di log | Dilarang mencatat nama, email, telepon, isi pesan ke log |
| Dependensi rentan | `composer audit`, `npm audit`, pembaruan terjadwal |
| Kehilangan data | Backup harian terenkripsi, uji pulih bulanan |

### 10.2 Privasi (prinsip UU No. 27 Tahun 2022)

- **Minimisasi:** hanya nama, satu kontak, dan isi pertanyaan. Dilarang meminta NIK, nomor KK, atau nomor rekening. Formulir memberi peringatan agar penanya tidak menulis atau mengunggah KTP.
- **Persetujuan:** kotak persetujuan eksplisit dengan versi teks (`consent_version`), tidak dicentang sebelumnya.
- **Data kesehatan:** cerita kejadian dapat memuat data kesehatan. Perlakukan sebagai data sensitif: terenkripsi, akses dibatasi, tidak masuk laporan.
- **Retensi (usulan, konfirmasi ke bagian hukum perusahaan):** lampiran dihapus 30 hari setelah tiket ditutup (atau langsung dihapus saat anonimisasi paksa dijalankan); data pribadi (`requester_name`, `requester_email`, `requester_phone`, `subject`, `accident_date`, `email_hash`, `ip_hash`, `consultation_messages.body`, serta `consultation_feedbacks.comment`) di-anonimkan 12 bulan setelah ditutup, sedangkan data agregat (kantor, topik, skenario, status, waktu respons, nilai `rating`) tetap disimpan untuk statistik.
- **Hak subjek data:** penanya bisa meminta penghapusan lewat kontak di halaman privasi. Sediakan perintah artisan dan prosedur admin pusat untuk anonimisasi satu tiket, dan catat di jejak audit.
- **Transparansi:** halaman Kebijakan Privasi yang menjelaskan data apa, untuk apa, berapa lama, dan siapa yang bisa mengakses.

---

## 11. Rencana pengujian

| Jenis | Isi | Alat | Target |
|---|---|---|---|
| Unit/Feature | Service (GuideResolver, Sla, TicketCodeGenerator), Policy, Action, validasi, seeder | Pest + PostgreSQL | Semua hijau di CI |
| Komponen | Livewire: wizard, form konsultasi, pelacakan, inbox | Pest + Livewire | Hijau |
| Otorisasi | Matriks peran x kantor x aksi | Pest | 100% kasus matriks lulus |
| Black-box | Tabel kasus uji per FR | Manual + browser agent | Semua lulus atau tercatat |
| Aksesibilitas | Otomatis + manual (keyboard, pembaca layar, zoom 200%) | Lighthouse/axe | >= 95 |
| Performa | Lighthouse mobile, jumlah query halaman | Lighthouse, Debugbar/Telescope lokal | >= 90, tanpa N+1 |
| Keamanan | Checklist OWASP Top 10, uji akses tidak sah, uji unggahan | Manual + `composer audit` | Tanpa temuan tinggi/sedang |
| Kegunaan | UAT skenario + kuesioner SUS | Responden nyata (calon penanya dan petugas) | SUS >= 68 |

Hasil UAT dan SUS **hanya boleh diisi dari responden sungguhan**. Agent hanya menyiapkan skenario, kuesioner, dan lembar rekap, tidak mengarang angka.

---

## 12. Peta tahap dan jadwal (12 minggu, usulan)

| Tahap | File prompt | Minggu | Keluaran utama |
|---|---|---|---|
| 0 Setup | `01-tahap0-setup.md` | 1 | Repo, rules, proyek Laravel + PostgreSQL berjalan |
| 1 Perancangan | `02-tahap1-perancangan.md` | 1 | Review rancangan, SRS, UML, backlog |
| 2 Desain | `03-tahap2-desain.md` | 2 | Design brief, wireframe, design system, prototipe |
| 3 Database | `04-tahap3-database.md` | 3 | Migrasi, model, policy, seeder, tes |
| 4 Portal publik | `05-tahap4-portal-publik.md` | 4 sampai 5 | Direktori kantor, Panduan Santunan, FAQ, berita |
| 5 Konsultasi | `06-tahap5-konsultasi.md` | 6 sampai 7 | Tiket, pelacakan, notifikasi, SLA, retensi |
| 6 Admin | `07-tahap6-admin.md` | 8 sampai 9 | Panel Filament, peran, dasbor, audit |
| 7 QA | `08-tahap7-qa-keamanan.md` | 10 sampai 11 | Tes, aksesibilitas, performa, keamanan, UAT, SUS |
| 8 Deploy | `09-tahap8-deploy-dokumentasi.md` | 12 | Server, CI/CD, backup, dokumentasi, rilis |

---

## 13. Risiko dan mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Data kantor tidak lengkap atau berubah | Informasi salah | Kolom `verified_at`, impor CSV bersumber, admin kantor memperbarui, penanda "terakhir diverifikasi" |
| Aturan/nominal berubah | Informasi hukum salah | Data berversi, tanggal verifikasi, penafian, jadwal tinjau tiap kuartal |
| Pengguna menafsirkan panduan sebagai keputusan klaim | Salah paham | Bahasa netral, penafian di setiap hasil, uji keterbacaan dengan responden |
| Kebocoran data pribadi | Pelanggaran PDP | Enkripsi, minimisasi, RBAC per kantor, audit, retensi, backup terenkripsi |
| Tidak ada izin memakai nama/logo | Masalah hukum | Label prototipe, placeholder, minta izin tertulis |
| Petugas tidak membalas tepat waktu | Pengalaman buruk | SLA, penanda, pengingat, dasbor |
| Akses ke responden dan petugas sulit | UAT lemah | Jadwalkan UAT sejak minggu 8 |
| Tidak ada hosting PostgreSQL yang cocok | Terlambat rilis | Putuskan hosting di minggu 1 |

---

## 14. Hal yang harus dikonfirmasi

Agent tidak boleh mengarang ini. Kumpulkan dan catat di `docs/todo-konfirmasi.md`:

1. Status proyek: prototipe akademik atau akan dipakai perusahaan? Siapa pembimbing dan pemberi izin?
2. Izin memakai nama, logo, dan konten resmi (tertulis).
3. Sumber resmi daftar kantor lengkap (CSV atau data internal) dan penanggung jawab pembaruan.
4. Jam layanan tiap kantor dan wilayah kerja.
5. SLA resmi (respons pertama, penyelesaian) dan kebijakan eskalasi.
6. Apakah lampiran boleh diterima, dan kebijakan retensi menurut bagian hukum.
7. Teks resmi aturan: PMK 15 dan 16 Tahun 2017 beserta perubahan, PP 17 dan 18 Tahun 1965. Status berlaku saat ini.
8. Siapa admin pusat, admin kantor, dan petugas; domain; hosting (wajib PostgreSQL).
9. Apakah perlu integrasi dengan kanal yang ada (call center, JR Care) atau cukup tautan keluar.
10. Calon responden UAT dan SUS (jumlah, asal).

---

## 15. Sumber

- [Beranda PT Jasa Raharja](https://www.jasaraharja.co.id/id): menu, kanal, kontak, jaringan kantor, ringkasan santunan
- [Halaman kantor Jasa Raharja](https://www.jasaraharja.co.id/id/complaint/5): contoh data per kantor (Kanwil Utama Jawa Timur)
- [Halaman kantor Jasa Raharja](https://www.jasaraharja.co.id/id/complaint/31): contoh data per kantor (Kanwil Utama Jawa Tengah)
- [Indonesiabaik.id: Syarat Memperoleh Santunan](https://indonesiabaik.id/infografis/syarat-memperoleh-santunan-jasa-raharja): dokumen per kondisi korban
- [Sorotutama: Santunan, besaran, syarat, batas waktu](https://sorotutama.com/santunan-jasa-raharja-besaran-rp-50-juta-syarat-klaim-dan-batas-waktu-enam-bulan): nominal, batas waktu, dasar hukum (sumber sekunder)
- [Hukumonline: Besaran santunan korban kecelakaan lalu lintas](https://www.hukumonline.com/klinik/a/besaran-santunan-korban-kecelakaan-lalu-lintas-lt6734c1392faf4): nominal, cacat tetap
- [Pasal.id: PMK 16/PMK.010/2017](https://pasal.id/peraturan/pmk/pmk-16-2017): pasal besar santunan dan status
- [Daily Mail Indonesia, 27 Februari 2026](https://dailymailindonesia.com/index.php/2026/02/27/51417/): penegasan besaran santunan
- [Dokumentasi rilis Laravel 13](https://laravel.com/docs/13.x/releases.md): persyaratan PHP dan masa dukungan
- Persyaratan Filament 5 (PHP 8.2+, Laravel 11.28+, Livewire 4): dari panduan upgrade Filament 5

Sumber sekunder dipakai hanya sebagai bahan awal. Teks resmi di JDIH Kemenkeu dan situs Jasa Raharja yang menjadi acuan akhir.

---

## 16. Riwayat versi

| Versi | Tanggal | Ringkasan perubahan |
|---|---|---|
| 1.0 | 18 November 2026 | Rancangan awal sistem |
| 1.1 | 18 November 2026 | Penerapan rekomendasi review independen Tahap 1 (`R-1` s.d. `R-5` dari `docs/01-review-rancangan.md`): enkripsi dan anonimisasi `subject`, `comment`, dan `original_name`; normalisasi string kosong menjadi `null` pada kontak; indeks non-unik pada `benefit_rules.code` dan `claim_rules.code` untuk versi aturan & multi-rezim; `UNIQUE` parsial pada `posts.slug`; penambahan `from_office_id`/`to_office_id` pada `consultation_status_histories` dan `sla_breached_at` pada `consultations`; penegasan alur "Layanan Pusat" (`head_office`), jeda SLA pada `waiting_requester`, pilihan kota opsional di Wizard Panduan Santunan, dan kolom 2FA Filament 5 pada `users`. |
| 1.2 | 18 November 2026 | Penyelarasan aturan merek ke Mode B (`Prompt E0` dari `docs/03b-tahap2-desain-stitch-figma.md`): mengizinkan penggunaan logo/foto resmi dari `jasaraharja.co.id` melalui `assets-mentah/merek/` dengan pencatatan sumber di `sumber.md` dan mekanisme *fallback* ke *placeholder* via `config/branding.php`, serta menambahkan data resmi Kantor Wilayah Sumatera Selatan (Palembang) pada Bagian 2.5. |


