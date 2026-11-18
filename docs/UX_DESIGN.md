# UX Design Specification: Portal Informasi Kantor Cabang & Konsultasi Santunan

> **Dibuat dengan:** `ux-design` (6-Pass Forced Designer Mindset), `ui-ux-pro-max`, `frontend-design`, `wcag-accessibility-checker`, & `ai-ui-ux-motion-engine`
> **Acuan Utama:** `docs/00-rancangan-sistem.md` (v1.2) & `docs/02-srs-user-story.md`
> **Tanggal:** 18 November 2026

---

## Bagian I: Fondasi UX (6-Pass Forced Designer Mindset)

### Pass 1: User Intent & Mental Model (*"Apa yang dipikirkan pengguna saat membuka situs ini?"*)
- **Kondisi Emosional & Konteks Penggunaan:**
  Pengguna utama adalah korban kecelakaan lalu lintas atau anggota keluarga yang sedang berada di rumah sakit, kantor polisi, atau rumah duka. Mereka mengakses situs dari layar ponsel dengan koneksi seluler dan berada di bawah tekanan emosional tinggi.
- **Kesenjangan Mental Model yang Harus Dijembatani:**
  1. *Miskonsepsi 1:* Pengguna mengira situs ini adalah formulir klaim pencairan uang langsung.
     - *Solusi Desain:* Komponen `KotakInformasi` diletakkan di bagian atas setiap halaman hasil/ketentuan dengan bahasa tenang: *"Panduan ini membantu Anda menyiapkan berkas awal sebelum ke kantor pelayanan. Penentuan keterjaminan dan pencairan dilakukan secara resmi oleh PT Jasa Raharja."*
  2. *Miskonsepsi 2:* Pengguna takut salah memilih kantor cabang.
     - *Solusi Desain:* Di formulir konsultasi tersedia opsi paling atas **"Layanan Pusat (Pilih ini bila belum tahu kantor cabang wilayah Anda)"** serta fitur pra-isi otomatis (*pre-fill*) saat pengguna menekan tombol konsultasi dari halaman detail kantor.
  3. *Miskonsepsi 3:* Pengguna lupa menyimpan PIN 6 digit karena terbiasa dengan fitur "Lupa Password" via email.
     - *Solusi Desain:* Layar setelah kirim menampilkan kartu khusus berbingkai tegas dengan tombol **"Salin Kode & PIN Sekaligus"** serta penjelasan visual mengapa PIN hanya muncul satu kali demi kerahasiaan data mereka.

### Pass 2: Information Architecture (*"Apa saja yang ada dan bagaimana pengelompokannya?"*)
- **Prinsip Struktur (`frontend-design`):**
  - **Pilihan Paralel TIDAK Diberi Nomor Urut:** Tiga jalur utama di Beranda (*Cari Kantor Cabang*, *Panduan Dokumen Santunan*, *Kirim Konsultasi*) adalah tiga pintu masuk paralel, sehingga dibedakan dengan **ikon vektor SVG semantik** (Gedung/Pin Lokasi, Dokumen Centang, Pesan Konsultasi), **bukan** angka `1 / 2 / 3`.
  - **Alur Berurutan WAJIB Diberi Nomor Urut:** Wizard Panduan Santunan (`Langkah 1` → `Langkah 2` → `Langkah 3`) dan Timeline Status Tiket adalah urutan kronologis sejati, sehingga menggunakan indikator angka dan progres yang eksplisit.

### Pass 3: Affordances & Action Clarity (*"Tindakan apa yang langsung jelas tanpa penjelasan?"*)
- **Larangan Tanda Panah Teks (`->`) & Emoji (`🔒`):**
  Sesuai `frontend-design` dan `ui-ux-pro-max`, seluruh tombol menggunakan kata kerja aktif Bahasa Indonesia tanpa akhiran `->` mentah, dan seluruh ikon menggunakan `<svg aria-hidden="true">` (Heroicons/Lucide), bukan karakter emoji.
- **Pembeda Elemen Interaktif vs Informatif:**
  - **Tombol Utama (`Primary CTA`):** Latar biru tua `#0B4F8A`, teks putih `#FFFFFF` (kontras `8,3:1`), tinggi `48px`.
  - **Tombol Sekunder (`Secondary Action`):** Latar putih `#FFFFFF`, garis tepi `1.5px solid #0B4F8A`, teks `#0B4F8A`.
  - **Kotak Input Formulir:** Latar putih `#FFFFFF`, garis tepi `#64748B` (kontras `4,8:1`), tinggi `48px`, dengan fokus `outline: 3px solid #0B4F8A`.
  - **Kartu Radio Wizard:** Memiliki lingkaran indikator radio `20px` di sisi kiri dan berubah latar menjadi `#EFF6FF` dengan garis `#0B4F8A` (`2px`) saat dipilih (`aria-checked="true"`).

### Pass 4: Cognitive Load & Decision Minimization (*"Di mana pengguna akan ragu-ragu?"*)
- **Penghitung Kesiapan Dokumen Interaktif:** Pada hasil Wizard Panduan Santunan, saat pengguna mencentang daftar dokumen yang sudah mereka miliki, sistem menampilkan penghitung progres langsung (misal: **"2 dari 5 dokumen telah Anda centang"**) sehingga pengguna merasa terbantu secara nyata.
- **Pemisahan Dokumen Wajib vs Bersyarat:** Dokumen yang hanya dibutuhkan pada kondisi tertentu (seperti *Surat Rujukan RS* atau *Surat Kuasa*) diberi lencana `"Bersyarat (Bila Ada)"` agar pengguna tidak panik mencari dokumen yang sebenarnya tidak berlaku bagi kasus mereka.

### Pass 5: State Design & Feedback (*"Bagaimana sistem merespons setiap keadaan?"*)
| Komponen / Layar | State Kosong (`Empty`) | State Memuat (`Loading`) | State Galat (`Error`) | State Khusus Domain |
| :--- | :--- | :--- | :--- | :--- |
| **Direktori Kantor (`/kantor`)** | Pesan ramah + tombol `"Atur Ulang Semua Filter"` | Kerangka kartu (*skeleton*) tenang tanpa kedipan cepat | Pesan gagal memuat + tombol muat ulang | Kantor tanpa `office_hours`: tampilkan kalimat netral tanpa lencana buka/tutup |
| **Wizard Panduan (`/panduan-santunan`)** | Langkah 1 belum dipilih | Indikator pembaruan hasil | `role="alert"` bila menekan lanjut tanpa memilih kondisi | Pilihan `"Saya belum yakin"`: tampilkan tabel perbandingan 2 rezim berdampingan |
| **Form Konsultasi (`/konsultasi`)** | Formulir bersih, kotak persetujuan belum tercentang | Tombol terkunci (`disabled`) + teks `"Mengirim..."` | Ringkasan galat di atas (`role="alert"`) + pesan `@error` tepat di bawah kolom terkait, input lama tetap tersimpan (`old()`) | Layar Sukses: Kode Tiket + PIN 6 digit tampil sekali (`Cache-Control: no-store`) |
| **Pelacakan Tiket (`/konsultasi/lacak`)** | Input Kode Tiket & 6 kotak digit PIN | Tombol `"Memverifikasi..."` | Pesan identik untuk Kode salah maupun PIN salah (anti-enumerasi) | Terkunci 15 menit setelah 5x gagal; tiket `closed` menolak balasan baru; tiket `anonymized` menampilkan pemberitahuan retensi |

### Pass 6: Flow Integrity Check (*"Apakah seluruh alur terasa menyatu tanpa jalan buntu?"*)
- Setiap halaman hasil selalu memiliki jalur lanjut yang terhubung:
  - Dari **Detail Kantor** → tombol `"Konsultasi ke Kantor Ini"` langsung membuka `/konsultasi?kantor={slug}` dengan kantor tujuan sudah terisi.
  - Dari **Hasil Wizard Panduan Santunan** → tombol `"Tanyakan Kondisiku ke Petugas"` langsung membuka `/konsultasi?skenario={code}` dengan kondisi korban sudah terpilih.
  - Dari **Layar Sukses Kirim Konsultasi** → tombol `"Buka Halaman Pelacakan Tiket"` langsung mengisi kode tiket di `/konsultasi/lacak?kode=KS-...`.

---

## Bagian II: Ringkasan Perbaikan Visual dari 4 Skill GitHub

1. **`frontend-design` (`anthropics/skills`):**
   - Menghapus penomoran `1. / 2. / 3.` pada kartu jalur utama Beranda (karena ketiganya adalah pilihan paralel, bukan urutan langkah).
   - Menghapus tanda panah ASCII `->` pada teks tombol dan menggantinya dengan ikon SVG chevron vektor yang bersih.
   - Menghapus pemisah titik tengah (`•`) pada bilah navigasi utama dan menggunakan jarak ruang (*gap*) tipografi yang rapi.
2. **`ui-ux-pro-max` (`nextlevelbuilder/ui-ux-pro-max-skill`):**
   - Mengganti seluruh emoji (seperti `🔒`) dengan ikon SVG vektor (`Heroicons`/`Lucide`) ber-atribut `aria-hidden="true"`.
   - Menerapkan gaya *Civic Minimalism & Swiss Grid*: tata letak berstruktur tegas, kontras tinggi (`#0F172A` di atas `#F8FAFC`/`#FFFFFF`), dan fokus pada keterbacaan informasi hukum/dokumen.
3. **`wcag-accessibility-checker` (`savourylie/cktk`):**
   - Memastikan setiap `<input>`, `<select>`, dan `<textarea>` memiliki `<label for="...">` eksplisit, atribut `aria-describedby` untuk teks bantuan/galat, area sentuh minimal `48px`, serta dukungan penuh navigasi keyboard.
4. **`ai-ui-ux-motion-engine` (`OpaceDigitalAgency/skills`):**
   - Menambahkan transisi mikro yang halus (`200ms cubic-bezier(0.22, 1, 0.36, 1)`) pada pergantian layar, umpan balik tombol salin Kode/PIN, dan penghitung kesiapan dokumen, yang otomatis dinonaktifkan ketika pengguna mengaktifkan `prefers-reduced-motion: reduce`.
