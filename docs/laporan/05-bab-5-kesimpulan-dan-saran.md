# BAB V: KESIMPULAN DAN SARAN

## 5.1 Kesimpulan

Berdasarkan hasil analisis, perancangan, implementasi, dan pengujian yang telah dilaksanakan pada penelitian Tugas Akhir ini, dapat ditarik beberapa kesimpulan utama yang menjawab rumusan masalah penelitian:

1. **Keberhasilan Pembangunan Direktori Kantor Cabang Interaktif:**
   Sistem berhasil menyediakan modul direktori kantor cabang PT Jasa Raharja (Persero) yang responsif dengan fitur pencarian teks sebagian (*fuzzy search*) berkecepatan tinggi berbasis indeks PostgreSQL GIN Trigram. Integrasi informasi jadwal jam buka resmi hari kerja, status buka/tutup, nomor kontak cepat WhatsApp, serta integrasi titik koordinat Google Maps mampu mengatasi kendala asimetri informasi lokasi kantor bagi masyarakat.
2. **Akurasi Perhitungan Hak Santunan & Edukasi Masa Kedaluwarsa:**
   Fitur wizard panduan santunan 3 langkah berhasil memetakan jenis kecelakaan lalu lintas dan kondisi korban ke dalam aturan hukum PMK No. 15/PMK.010/2017 dan No. 16/PMK.010/2017 secara presisi. Modul ini efektif memberikan checklist berkas persyaratan klaim rumah sakit/kepolisian serta banner peringatan dini mengenai batas kedaluwarsa hak santunan 6 bulan sesuai PP No. 17/18 Tahun 1965 guna mencegah hangusnya hak santunan korban.
3. **Kepatuhan Penuh Asas Pelindungan Data Pribadi (UU PDP No. 27/2022):**
   Layanan konsultasi klaim berbasis tiket dua arah berhasil menerapkan prinsip minimisasi data secara ketat tanpa meminta NIK, nomor KK, maupun nomor rekening bank. Kriptografi *at-rest* AES-256-CBC pada seluruh atribut data pribadi pemohon, hashing PIN pelacakan 6 digit (SHA-256) sekali tampil, tampilan antrean petugas bebas PII, dan job pembersihan retensi berkala membuktikan bahwa layanan publik dapat beroperasi aman dari risiko kebocoran identitas digital.
4. **Efektivitas Kontrol Akses & Akuntabilitas Operasional Kedinasan:**
   Panel petugas Filament yang dibangun dengan kontrol akses berbasis peran (RBAC) dan pembatasan wilayah kerja (*multi-tenant office scoping*) berhasil mengisolasi akses tiket per kantor cabang. Mekanisme eskalasi tiket antar-kantor secara otomatis memindahkan otorisasi akses ke kantor tujuan. Jejak audit *append-only* mencatat seluruh mutasi operasional staf, dan modul ekspor CSV menghasilkan laporan kinerja bulanan murni agregat yang bebas data pribadi.
5. **Capaian Mutu Aksesibilitas, Performa, dan Keamanan:**
   Pengujian otomatis Pest menunjukkan 108 kasus uji (627 asersi) berstatus lulus 100%. Audit aksesibilitas WCAG 2.2 Level AA meraih skor Google Lighthouse 98,8/100 dengan kontras teks hingga 17,06:1. Pengujian performa seluler menghasilkan skor Lighthouse 94/100 dengan LCP 1,24 detik dan kueri PostgreSQL berkecepatan sub-milidetik (< 0,5 ms). Audit keamanan OWASP Top 10 mengonfirmasi 0 celah kerentanan yang tersisa.

---

## 5.2 Keterbatasan Penelitian

Penulis menyadari bahwa prototipe sistem yang dibangun memiliki beberapa keterbatasan operasional:
1. **Status Prototipe Non-Komersial:** Sistem dirancang sebagai prototipe riset akademik untuk konsultasi pra-klaim dan panduan persyaratan. Sistem tidak terhubung langsung ke sistem pencairan keuangan perbankan atau keputusan akhir penolakan/persetujuan santunan resmi.
2. **Penundaan Fitur Lampiran Privat (ADR 0002):** Fitur unggah berkas lampiran digital dinonaktifkan sementara pada Fase 1 ini guna meminimalkan risiko kepatuhan hukum penanganan berkas identitas di lingkungan prototipe.
3. **Data UAT Lapangan Bersifat Menunggu:** Instrumen pengujian penerimaan pengguna (UAT) dan kuesioner System Usability Scale (SUS) telah siap secara metodologis, namun data skor empiris masih menunggu sesi pengujian langsung dengan responden nyata di lapangan.
4. **Cakupan Seeder Wilayah:** Data seeder profil kantor cabang pada prototipe difokuskan secara mendalam pada wilayah kerja Provinsi Sumatera Selatan (Kantor Cabang Palembang, Kantor Perwakilan Lahat, Baturaja, Lubuklinggau, dan Muara Enim).

---

## 5.3 Saran Pengembangan Lanjutan (Rencana Fase 2)

Untuk penyempurnaan dan kesiapan integrasi penuh ke lingkungan produksi korporat PT Jasa Raharja (Persero), diajukan beberapa saran pengembangan:
1. **Pengaktifan Fitur Lampiran Berkas Terenkripsi (Fase 2):** Mengaktifkan modul unggah dokumen privat (`attachments_enabled`) dengan validasi tipe berkas MIME ketat (PDF/JPG maksimal 5 MB), pemindaian antivirus otomatis (*ClamAV*), dan penyimpanan berkas terenkripsi pada *object storage* (S3-compatible) berakses *presigned URL* berbatas waktu.
2. **Integrasi Integrator Data Korlantas Polri & Dukcapil:** Menghubungkan sistem verifikasi tiket dengan API sistem IRSMS (*Integrated Road Safety Management System*) Korlantas Polri untuk sinkronisasi nomor Laporan Polisi secara otomatis.
3. **Integrasi Kanal Pesan Singkat (WhatsApp Official API):** Menambahkan gateway WhatsApp Business API resmi agar penanya yang tidak memiliki email dapat menerima notifikasi status tiket langsung ke nomor ponselnya.
4. **Pengembangan Fitur PWA (*Progressive Web App*):** Menambahkan service worker dan manifest PWA agar portal dapat diakses secara semi-luring (*offline-first*) untuk membaca panduan checklist dokumen santunan saat warga berada di area rumah sakit dengan sinyal telekomunikasi terbatas.
5. **Pelaksanaan Sesi Pengujian UAT Responden Riil:** Menjadwalkan sesi pengujian empiris bersama 15–20 responden masyarakat dan staf loket kantor cabang untuk mengisi lembar observasi dan kuesioner SUS yang telah disiapkan.
