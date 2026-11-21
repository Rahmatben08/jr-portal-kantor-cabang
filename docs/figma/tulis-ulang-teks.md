# Naskah Penulisan Ulang Mikro-Kopi Antarmuka (Tahap B1: Humanisasi Teks)
## Proyek: Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan (Prototipe Riset Akademik)

| Parameter Dokumen | Keterangan |
| :--- | :--- |
| **Peran** | Desainer UX Writer & Auditor Desain Kritis |
| **Penulis Proyek** | Ghali Rahmat Ben Bela |
| **Institusi** | Politeknik Negeri Sriwijaya (Polsri), Palembang |
| **Tahap Pengerjaan** | **Tahap B1 — Naskah Tulis Ulang Teks (Menunggu Persetujuan Pengguna)** |
| **Tanggal Penyusunan** | 20 November 2026 |
| **Dokumen Acuan** | `docs/04-design-brief.md`, `docs/05-content-design.md`, `docs/figma/audit-natural.md`, & `.agents/rules/project-rules.md` |

---

## 1. Prinsip Humanisasi Naskah (Pendekatan Petugas Ramah)

1. **Kalimat Pendek & Nada Membantu (*Conversational & Empathetic*):**  
   Pengguna portal ini sering kali merupakan korban musibah atau keluarga yang sedang cemas dan panik. Teks ditulis seperti tutur kata seorang petugas meja bantuan (*helpdesk*) kantor cabang yang ramah, tenang, dan siap memandu, bukan bahasa regulasi birokratis yang dingin.
2. **Tidak Menyalahkan Pengguna (*Non-Accusatory Error States*):**  
   Menghilangkan frasa seperti *"kesalahan pengisian"*, *"yang Anda masukkan tidak sesuai"*, atau *"input salah"*. Digantikan dengan pernyataan faktual yang berfokus pada apa yang perlu dicek dan disiapkan.
3. **Selalu Memberikan Langkah Berikutnya (*Clear Actionable Next Steps*):**  
   Setiap pesan galat, kondisi buntu, atau kondisi terkunci wajib memberikan solusi konkret (misal: apa yang harus dilakukan jika PIN hilang, atau ke mana warga harus menghubungi kantor terdekat bila sistem terkunci).
4. **Bebas Jargon Sistem & Kode Spesifikasi (*No Leakage of Dev Spec*):**  
   Menghapus seluruh istilah internal pengembang seperti `(FR-C8)`, `(dummy data)`, `(Fase 1 hingga Fase 4)`, dan kata kapital kaku `IRREVERSIBEL`.
5. **Format Data Contoh yang Realistis & Dinamis (*Organic Dummy Data*):**  
   Menghilangkan pengulangan kaku nama *"Budi Santoso"* dan nomor tiket *"KS-20261118-7QF4"* di setiap layar. Menggantinya dengan variasi nama warga Indonesia yang wajar dan nomor referensi fiktif yang beragam.

---

## 2. Tabel Perbandingan Naskah Sebelum & Sesudah per Layar / Komponen

| ID Layar / Node | Bagian Antarmuka | Teks Lama (Sebelum) | Usulan Teks Humanis (Sesudah) | Alasan Perubahan UX Writing |
| :---: | :--- | :--- | :--- | :--- |
| **58:2 / 58:72**<br>(Beranda) | Hero Subtitle | `Informasi umum lokasi kantor, daftar dokumen, dan layanan konsultasi awal.` | `Temukan alamat kantor pelayanan, cek daftar dokumen santunan, atau tanyakan langsung ke petugas cabang secara daring.` | Lebih aktif, ramah, dan menjelaskan manfaat nyata bagi pengguna. |
| **58:2 / 58:72**<br>(Beranda) | Placeholder Input Pencarian | `Ketik nama kota, kabupaten, atau alamat kantor (misal: Palembang, Lahat)...` | `Cari kota, kabupaten, atau kantor cabang (misal: Palembang, Lahat)...` | Lebih ringkas, menghilangkan kata 'ketik' yang mekanis. |
| **58:2 / 58:72**<br>(Beranda) | Tiga Jalur Utama: Jalur 1 | `Direktori Kantor Cabang`<br>`Temukan alamat, jam operasional, dan kontak cabang terdekat.` | `Direktori Kantor Pelayanan`<br>`Cari alamat, jam operasional, dan nomor telepon kantor cabang terdekat.` → Tombol: `Lihat Daftar Kantor →` | Tombol berbentuk kata kerja aktif; penamaan selaras dengan aturan istilah. |
| **58:2 / 58:72**<br>(Beranda) | Tiga Jalur Utama: Jalur 2 | `Panduan Dokumen Santunan`<br>`Pahami alur, syarat dokumen rumah sakit/kepolisian, dan batas waktu pengajuan santunan.` | `Panduan Persyaratan Dokumen`<br>`Ketahui daftar berkas yang perlu disiapkan sesuai kondisi musibah dalam 2 langkah ringkas.` → Tombol: `Mulai Panduan →` | Menghilangkan kata 'pahami alur' yang abstrak; memberikan janji waktu yang menenangkan. |
| **58:2 / 58:72**<br>(Beranda) | Tiga Jalur Utama: Jalur 3 | `Layanan Konsultasi Awal`<br>`Kirim pertanyaan tentang berkas santunan ke petugas kantor cabang dan pantau jawabannya.` | `Tanya Petugas Kantor Cabang`<br>`Ajukan pertanyaan seputar berkas santunan dan pantau tanggapannya menggunakan PIN rahasia.` → Tombol: `Tanya Sekarang →` | Menekankan bahwa yang membalas adalah petugas manusia dan mengingatkan privasi PIN. |
| **58:105 / 151:9**<br>(Direktori Kantor) | Tombol Aksi Filter | `Terapkan Filter` | `Cari Kantor` (atau `Saring Hasil`) | Kata kerja aksi yang jelas bagi pengguna awam. |
| **141:9 / 231:2509**<br>(Direktori Kosong) | Pesan Tidak Ada Hasil | `Tidak ditemukan kantor cabang untuk kata kunci 'Kabupaten Muara Fiktif'. Silakan periksa ejaan nama kabupaten/kota, atau pilih kantor cabang terdekat di wilayah Sumatera Selatan (misal: Palembang, Lahat, Baturaja).` | `Kantor belum ditemukan untuk kata kunci tersebut. Coba periksa ejaan nama kota, atau pilih kantor cabang terdekat berikut di Sumatera Selatan:` | Lebih ringkas, bersahabat, dan tidak berbelit-belit. |
| **58:199 / 151:57**<br>(Detail Kantor) | Label Jam Layanan Terkonfirmasi | `Jam Layanan: Senin - Jumat, 08.00 - 15.30 WIB (menurut konfirmasi telepon per 18 Nov 2026). Hubungi kantor untuk memastikan.` | `Jam Operasional: Senin – Jumat, 08.00 – 15.30 WIB`<br>*Terakhir dikonfirmasi via telepon per 18 Nov 2026. Disarankan menghubungi telepon kantor sebelum berkunjung.* | Format teks jam dibuat lebih terstruktur, catatan verifikasi dipisah sebagai teks bantuan tenang. |
| **234:2722 / 234:2800**<br>(Detail Tanpa Jam) | Varian Jam Belum Diverifikasi | `Jam Layanan: Informasi jam layanan sedang diverifikasi oleh kantor cabang. Hubungi nomor telepon untuk konfirmasi jadwal operasional.` | `Informasi jam operasional kantor ini sedang kami perbarui. Silakan hubungi nomor telepon kantor untuk menanyakan jadwal layanan hari ini.` | Menggunakan kata ganti "kami", jujur terhadap status data, dan solutif. |
| **65:2 / 151:96**<br>(Panduan Langkah 1) | Judul Wizard | `Langkah 1 dari 2: Bagaimana kondisi korban akibat musibah kecelakaan?` | `Langkah 1 dari 2: Bagaimana kondisi korban kecelakaan?` | Kalimat lebih ringkas dan hemat kata. |
| **65:85 / 151:139**<br>(Panduan Langkah 2) | Judul Wizard | `Langkah 2 dari 2: Jenis moda transportasi atau kecelakaan apa yang terjadi?` | `Langkah 2 dari 2: Apa jenis kendaraan atau musibah yang dialami?` | Lebih membumi bagi masyarakat awam tanpa istilah 'moda transportasi'. |
| **141:71 / 231:2567**<br>(Panduan Skenario 06b) | Judul Skenario A & B | `SKENARIO A: KECELAKAAN GANDA (TERJAMIN UU 34/1964)`<br>`SKENARIO B: KECELAKAAN TUNGGAL (DI LUAR JAMINAN UU 34)` | `Skenario 1: Tabrakan Dua Kendaraan atau Lebih (Dijamin UU 34/1964)`<br>`Skenario 2: Kecelakaan Tunggal Kendaraan Pribadi (Di Luar Jaminan Jasa Raharja)` | Mengganti ALL-CAPS menjadi Title Case rapi; mengganti istilah teknis ganda/tunggal dengan penjelasan sehari-hari. |
| **141:111**<br>(Panduan 06b) | Tombol Rujukan Luar | `Alternatif Jaminan Kesehatan` | `Pelajari Alternatif BPJS Kesehatan →` | Tombol kini jelas berupa tindakan membuka informasi BPJS. |
| **141:137**<br>(Cetak A4) | Judul Dokumen Cetak | `PERHATIAN: DOKUMEN SIMULASI RISET AKADEMIS — BUKAN SURAT KEPUTUSAN KLAIM RESMI` | `Perhatian: Dokumen Simulasi Riset Akademis — Bukan Surat Keputusan Klaim Resmi` | Mengubah huruf kapital penuh menjadi teks formal proporsional. |
| **66:2 / 153:39**<br>(Formulir Konsultasi) | Peringatan Privasi Form | `Penting: Jangan Tuliskan Data Sensitif. Demi privasi Anda, JANGAN menuliskan NIK KTP, nomor Kartu Keluarga, atau nomor rekening bank di dalam formulir ini.` | `Lindungi privasi Anda: Mohon jangan cantumkan NIK KTP, nomor Kartu Keluarga (KK), atau nomor rekening bank. Konsultasi ini hanya untuk tanya-jawab umum.` | Santun, tanpa huruf kapital yang membentak, memperjelas batasan lingkup konsultasi. |
| **141:200 / 231:2648**<br>(Formulir Galat 08b) | Judul Pemberitahuan Galat | `Terdapat 3 kesalahan pengisian yang perlu diperbaiki:` | `Ada beberapa bagian yang belum lengkap atau perlu dicek lagi:` | Tidak menghakimi pengguna sebagai pembuat "kesalahan". |
| **141:201 / 231:2649**<br>(Formulir Galat 08b) | Butir Rincian Galat | `• Nama lengkap pemohon wajib diisi minimal 3 karakter`<br>`• Format nomor telepon / WhatsApp tidak valid (misal: 081234567890)`<br>`• Uraian pertanyaan konsultasi wajib diisi minimal 20 karakter...` | `• Nama lengkap: isi minimal 3 huruf`<br>`• Nomor telepon: gunakan nomor aktif berawalan 08 (misal: 081234567890)`<br>`• Pertanyaan: tuliskan minimal 20 karakter agar petugas memahami keperluan Anda.` | Penjelasan lebih pendek, bersahabat, dan memberi alasan yang masuk akal. |
| **66:112 / 153:73**<br>(Konfirmasi Layar 09) | Judul Peringatan Simpan PIN | `PENTING — SIMPAN KODE & PIN ANDA SEKARANG` | `Simpan Kode Tiket dan PIN Anda` | Menghilangkan kapitalisasi ALL-CAPS dan tanda seru mendesak. |
| **66:113 / 153:74**<br>(Konfirmasi Layar 09) | Penjelasan Simpan PIN | `PIN 6 digit ini HANYA TAMPIL SATU KALI pada halaman ini demi kerahasiaan Anda. Salin atau simpan sekarang.` | `PIN rahasia ini hanya tampil satu kali di halaman ini dan tidak dikirim via email demi menjaga kerahasiaan Anda. Silakan catat atau tangkap layar sekarang.` | Menjelaskan *mengapa* (demi keamanan) tanpa kesan menakut-nakuti. |
| **63:72 / 153:132**<br>(Lacak Layar 10) | Teks Bantuan PIN Input | `Masukkan 6 digit angka PIN yang Anda simpan saat mengirim tiket.` | `Ketik 6 angka PIN rahasia yang Anda peroleh saat mengirim pertanyaan.` | Menggunakan kata kerja 'ketik', lebih santun dan jelas. |
| **153:167**<br>(Lacak Galat 10b) | Pesan Salah Kode / PIN *(Anti-Enumerasi)* | `Kode tiket atau PIN yang Anda masukkan tidak sesuai. Mohon periksa kembali catatan Anda.` | `Kode tiket atau PIN-nya belum cocok. Coba cek lagi catatan yang Anda simpan. Kalau PIN hilang, Anda dapat membuat pertanyaan konsultasi baru atau menghubungi kantor cabang.` | Menghilangkan kata 'yang Anda masukkan tidak sesuai'; memberikan solusi jika catatan PIN hilang. |
| **153:213 / 153:214**<br>(Lacak Terkunci 10c) | Pesan Layar Terkunci *(15 Menit)* | `Akses Pelacakan Sementara Terkunci. Terlalu banyak percobaan kode/PIN yang salah. Demi alasan keamanan, akses ditangguhkan selama 15 menit.` | `Pelacakan dijeda dulu karena sudah 5 kali belum cocok. Silakan coba lagi 15 menit lagi atau hubungi kantor cabang bila butuh bantuan cepat.` | Mengganti kata 'akses ditangguhkan' dengan 'dijeda dulu'; memberikan jalan keluar darurat ke kantor. |
| **196:26 / 196:52**<br>(Percakapan Layar 11) | Judul Komponen Rating | `Beri Penilaian Kepuasan Layanan (FR-C8)` | `Bagaimana Pelayanan Petugas Kami?`<br>*Penilaian Anda membantu kami meningkatkan mutu layanan informasi warga.* | Menghapus kode sistem `(FR-C8)`; mengganti dengan kalimat manusiawi yang ramah. |
| **73:188**<br>(Penafian Layar 07g) | Paragraf Data Simulasi | `...semata-mata digunakan sebagai data tiruan (dummy data) untuk kepentingan uji coba kelayakan sistem (Fase 1 hingga Fase 4).` | `...merupakan data simulasi untuk keperluan penelitian dan pengujian prototipe akademik.` | Menghapus istilah teknis `dummy data` dan pembagian `Fase 1 hingga Fase 4`. |
| **142:260**<br>(Admin Dialog 14d) | Konfirmasi Anonimkan Data | `Tindakan ini bersifat PERMANEN dan IRREVERSIBEL. Seluruh nama, nomor kontak, dan email pemohon akan dihapus selamanya dari database.` | `Tindakan ini tidak dapat dibatalkan. Seluruh data kontak pemohon akan dihapus permanen dari basis data sesuai kebijakan privasi.` | Mengganti jargon teknis `IRREVERSIBEL` dengan bahasa Indonesia formal yang jelas. |
| **235:2752 / 235:2818**<br>(Galat Sistem 404) | Pesan Halaman Tidak Ada | `404 - Halaman Tidak Ditemukan. Halaman yang Anda tuju tidak tersedia atau telah dipindahkan.` | `Halaman Tidak Ditemukan. Alamat yang Anda tuju mungkin salah ketik atau sudah berpindah. Silakan gunakan menu pencarian kantor atau kembali ke Beranda:` | Menyediakan langkah nyata berikutnya (pencarian kantor atau Beranda). |
| **235:2875 / 235:2943**<br>(Galat Sistem 500) | Pesan Gangguan Server | `500 - Terjadi Kendala Pada Server. Sistem kami sedang mengalami kendala teknis sementara. Mohon coba beberapa saat lagi.` | `Sistem Sedang Dalam Pemeliharaan. Terjadi kendala teknis sementara pada server kami. Silakan coba lagi beberapa saat lagi atau hubungi nomor telepon kantor cabang bila mendesak.` | Menenangkan pengguna musibah dan memberikan nomor darurat alternatif. |

---

## 3. Variasi Data Contoh Antarlayar (Anti-Simetris)

Untuk mengatasi kejanggalan data contoh yang terlalu seragam dan kaku (semua layar memakai Budi Santoso dan nomor tiket yang sama), berikut rancangan variasi data tiruan yang tetap realistis:

1. **Layar Formulir Publik (Layar 08 / 08b):**
   - Pemohon Contoh: `Siti Rahmawati` (Palembang)
   - Pertanyaan Contoh: *"Apakah kuitansi asli dari RSUD rujukan luar kota dapat diajukan bersamaan dengan berkas santunan?"*
   - Nomor WhatsApp: `0812-7890-4561`
2. **Layar Konfirmasi (Layar 09):**
   - Tiket Baru Dihasilkan: `KS-20261120-9K4P`
   - PIN Rahasia: `7 3 1 8 0 5`
3. **Layar Pelacakan (Layar 10 / 10b / 10c):**
   - Tiket Contoh Input: `KS-20261118-7QF4`
   - PIN Contoh Input: `4 8 2 9 1 5`
4. **Layar Percakapan (Layar 11):**
   - Pemohon Riwayat: `Ahmad Fauzi`
   - Tanggapan Petugas: `Petugas Pelayanan Cabang Palembang (Ibu Retno)`
   - Waktu Percakapan: `19 Nov 2026, 11:15 WIB`

---

## 4. Usulan Penandaan Data Simulasi (Non-Intrusif)

Untuk mematuhi aturan bahwa seluruh data transaksi fiktif berstatus simulasi tanpa merusak tampilan teks dengan menyelipkan `(contoh)` di tengah kalimat:
- **Teks Lapangan / Kolom UI:** Bersih dari kata `(contoh)` di dalam label, placeholder, maupun kalimat antarmuka.
- **Catatan Kaki Layar (*Footer Data Note*):** Disediakan satu baris catatan netral di bagian bawah setiap layar:
  > *"Data nama kantor, nomor telepon, jadwal, dan nomor tiket pada layar ini merupakan data simulasi untuk keperluan riset akademik."*
- Hal ini menjaga tampilan antarmuka tetap profesional setara aplikasi produksi nyata, sekaligus mempertahankan integritas kejujuran data akademik.
