# Halaman Judul & Abstrak Tugas Akhir

- **Judul Tugas Akhir:** Rancang Bangun Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan Berbasis Web Menggunakan Framework Laravel pada PT Jasa Raharja (Persero)
- **Nama Mahasiswa:** Ghali Rahmat Ben Bela
- **Nomor Induk Mahasiswa (NIM):** 062440833380
- **Kelas:** 5MIO
- **Program Studi:** Sarjana Terapan (D-IV) Manajemen Informatika
- **Jurusan:** Manajemen Informatika
- **Institusi:** Politeknik Negeri Sriwijaya, Palembang
- **Tahun:** 2026

---

## Abstrak

Santunan asuransi sosial kecelakaan lalu lintas jalan dan angkutan umum yang diselenggarakan oleh PT Jasa Raharja (Persero) berdasarkan UU No. 33 dan No. 34 Tahun 1964 merupakan hak mendasar bagi masyarakat yang mengalami musibah kecelakaan. Namun, keterbatasan keterbukaan informasi jadwal operasional kantor cabang, ketidakpastian persyaratan dokumen klaim, minimnya pemahaman masa kedaluwarsa klaim 6 bulan, serta kekhawatiran masyarakat terhadap kerahasiaan data pribadi kerap menghambat percepatan penjaminan santunan. Penelitian ini bertujuan merancang dan membangun *Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan* yang inklusif, cepat, dan mematuhi asas pelindungan data pribadi sesuai amanat Undang-Undang Nomor 27 Tahun 2022 (UU PDP).

Sistem dikembangkan menggunakan metode *Agile* dengan tumpukan teknologi modern *framework* Laravel, Livewire, Alpine.js, Tailwind CSS, panel administrasi Filament, dan sistem manajemen basis data PostgreSQL. Arsitektur sistem menerapkan prinsip minimisasi data (*zero* NIK/KK), enkripsi data *at-rest* AES-256-CBC pada seluruh atribut data pribadi pemohon, mekanisme PIN 6-digit sekali tampil (*one-time PIN*), serta pemisahan tugas kedinasan (*multi-tenant office scoping*).

Hasil pengujian otomatis berbasis Pest menunjukkan seluruh 108 kasus uji fungsional dan keamanan lulus 100%. Audit aksesibilitas berdasarkan pedoman WCAG 2.2 Level AA menghasilkan skor Lighthouse Accessibility rata-rata 98,8/100 dengan rasio kontras teks hingga 17,06:1. Pengujian performa seluler menghasilkan skor Lighthouse 94/100 dengan waktu muat *Largest Contentful Paint* (LCP) 1,2 detik dan kueri PostgreSQL berkecepatan sub-milidetik (< 0,5 ms). Melalui implementasi sistem ini, masyarakat memperoleh kemudahan penelusuran kantor cabang dan kepastian berkas santunan secara transparan, sementara petugas kantor cabang dapat mengelola antrean konsultasi secara aman, akuntabel, dan bebas risiko kebocoran data pribadi.

**Kata Kunci:** Jasa Raharja, Santunan Kecelakaan, Pelindungan Data Pribadi (UU PDP), Laravel, PostgreSQL, Aksesibilitas WCAG 2.2 AA.

---

## *Abstract*

*The public social insurance compensation for road traffic and public transport accidents administered by PT Jasa Raharja (Persero) under Law No. 33 and No. 34 of 1964 represents a fundamental entitlement for accident victims. However, informational barriers regarding branch office operating hours, uncertainty surrounding required claim documents, lack of awareness regarding the statutory 6-month claim expiration period, and public concerns over privacy leakages often impede timely compensation claims. This research aims to design and implement a web-based Branch Office Profile Information Portal and Claim Consultation Service that is inclusive, rapid, and technically compliant with the Indonesian Personal Data Protection Act (Law No. 27/2022).*

*The system was developed utilizing Agile methodology with a robust modern technology stack comprising the Laravel framework, Livewire, Alpine.js, Tailwind CSS, Filament admin panel, and PostgreSQL relational database management system. The architecture strictly enforces data minimization principles (zero national identity/family card numbers), AES-256-CBC at-rest encryption on all applicant personal data attributes, a one-time 6-digit tracking PIN mechanism, and multi-tenant office authorization scoping.*

*Automated test suites executed via Pest demonstrated a 100% pass rate across all 108 functional, authorization, and cryptographic test cases. Accessibility evaluation against WCAG 2.2 Level AA standards achieved an average Google Lighthouse Accessibility score of 98.8/100, featuring contrast ratios up to 17.06:1. Mobile performance evaluation attained a 94/100 Lighthouse score with a 1.2-second Largest Contentful Paint (LCP) and sub-millisecond PostgreSQL query executions (< 0.5 ms). Through this system, the public obtains transparent branch office guidance and claim certainty, while insurance officers manage consultations securely, accountably, and without privacy breach risks.*

***Keywords:*** *Jasa Raharja, Traffic Accident Compensation, Personal Data Protection, Laravel, PostgreSQL, Web Accessibility WCAG 2.2 AA.*

---

## Kata Pengantar

Puji dan syukur penulis panjatkan ke hadirat Allah SWT atas rahmat, taufik, dan hidayah-Nya, sehingga naskah Laporan Tugas Akhir yang berjudul **"Rancang Bangun Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan Berbasis Web Menggunakan Framework Laravel pada PT Jasa Raharja (Persero)"** dapat diselesaikan dengan baik. Laporan ini disusun guna memenuhi salah satu syarat untuk menyelesaikan pendidikan pada Program Studi Sarjana Terapan (D-IV) Manajemen Informatika, Jurusan Manajemen Informatika, Politeknik Negeri Sriwijaya.

Dalam proses penyusunan laporan dan pembangunan perangkat lunak ini, penulis menyampaikan terima kasih yang tulus dan penghargaan setinggi-tingginya kepada:
1. Bapak/Ibu Direktur Politeknik Negeri Sriwijaya.
2. Bapak/Ibu Ketua Jurusan Manajemen Informatika Politeknik Negeri Sriwijaya.
3. Bapak/Ibu Koordinator Program Studi Sarjana Terapan Manajemen Informatika.
4. Bapak/Ibu Dosen Pembimbing I dan Pembimbing II yang telah memberikan bimbingan, arahan, dan saran konstruktif selama masa perancangan dan implementasi sistem.
5. Segenap Dosen dan Tenaga Kependidikan Jurusan Manajemen Informatika Politeknik Negeri Sriwijaya.
6. Pimpinan dan Staf PT Jasa Raharja (Persero) yang telah memberikan inspirasi studi kasus kedinasan pelayanan santunan kecelakaan.
7. Kedua orang tua dan keluarga tercinta atas doa, dorongan moril, serta pengorbanan yang tak terhingga.
8. Rekan-rekan mahasiswa Kelas 5MIO Jurusan Manajemen Informatika Angkatan 2026.

Penulis menyadari bahwa naskah laporan ini masih jauh dari kesempurnaan. Oleh karena itu, kritik dan saran yang membangun sangat penulis harapkan demi perbaikan berkelanjutan. Semoga karya ini dapat memberikan kontribusi nyata bagi pengembangan ilmu manajemen informatika dan pelayanan publik di Indonesia.

Palembang, 21 November 2026  
Penulis,  

**Ghali Rahmat Ben Bela**  
NIM: 062440833380
