# ADR 0003: Penggunaan PostgreSQL Lokal untuk Pengembangan dan Demo (Supabase Tidak Dipakai)

- **Status:** Disetujui
- **Tanggal:** 21 November 2026
- **Penulis:** Ghali Rahmat Ben Bela
- **Institusi:** Politeknik Negeri Sriwijaya

---

## 1. Konteks

Pada awal Tahap 3 (Database, Model, Policy, dan Data Awal), dievaluasi dua opsi penyediaan basis data PostgreSQL untuk proyek *Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan*:
1. **Opsi Layanan Cloud (Supabase Managed PostgreSQL):** Menggunakan basis data PostgreSQL terkelola di cloud melalui Supabase.
2. **Opsi Lokal (PostgreSQL 18.3 Lokal):** Menggunakan layanan PostgreSQL lokal yang sudah terpasang dan aktif berjalan pada mesin pengembang (*localhost* port 5432).

Sistem ini dirancang untuk Tugas Akhir Diploma IV Manajemen Informatika yang memerlukan keandalan tinggi saat pengembangan, pengujian unit/fitur otomatis, serta demonstrasi langsung di hadapan dosen pembimbing dan penguji.

---

## 2. Keputusan

Kami memutuskan untuk **menggunakan PostgreSQL lokal untuk seluruh kegiatan pengembangan dan demonstrasi sidang Tugas Akhir; Supabase tidak dipakai**.

Ketentuan teknis yang mengikat keputusan ini meliputi:
1. **Dua Basis Data Terpisah:**
   - Basis data pengembangan (*development*): `jr_portal`
   - Basis data pengujian otomatis (*automated testing* Pest): `jr_portal_testing`
   - Mekanisme proteksi (*test DB guard*) wajib aktif untuk memastikan pengujian tidak pernah menyentuh atau menghapus data pengembangan.
2. **Kepatuhan Kompatibilitas Versi (Tanpa Fitur Khusus PG18):**
   - Meskipun PostgreSQL lokal yang berjalan adalah versi 18.3, skema migrasi dan query **dilarang keras menggunakan fitur khusus PostgreSQL 18**.
   - Seluruh konstruksi basis data wajib mematuhi standar fitur PostgreSQL LTS (versi 15, 16, dan 17): tipe data `timestamptz`, `bigint`, `jsonb`, indeks `GIN` untuk `tsvector` dan `pg_trgm`, ekstensi `unaccent`, serta kolom terkomputasi `GENERATED ALWAYS AS ... STORED`.
   - Dengan pembatasan ini, pemindahan ke server *hosting* produksi di masa depan murni hanya memerlukan penyesuaian berkas konfigurasi `.env`.
3. **Tanpa Pembuatan Akun Cloud:**
   - Tidak ada pembuatan akun atau proyek cloud pihak ketiga apa pun.

---

## 3. Alasan Keputusan

1. **Kesiapan dan Efisiensi Mesin Pengembang:**
   Layanan PostgreSQL versi 18.3 telah aktif berjalan di port 5432 mesin lokal pengembang. Penggunaan instans lokal mengeliminasi waktu *setup* cloud dan tidak membebani penggunaan memori (RAM) dibandingkan jika harus menjalankan kontainer Docker tambahan.
2. **Kemandirian Penuh terhadap Jaringan Internet (Dukungan Demonstrasi Sidang):**
   Demonstrasi aplikasi saat seminar proposal, ujian komprehensif, maupun sidang Tugas Akhir harus bebas dari risiko kegagalan jaringan internet, latensi tinggi, atau kebijakan *auto-pause* pada layanan cloud gratis (seperti penonaktifan proyek Supabase setelah periode tidak aktif).
3. **Kepatuhan Privasi Data dan UU PDP:**
   Karena portal ini mengelola simulasi data konsultasi, identitas pemohon, dan log audit staf kedinasan, penyimpanan basis data secara lokal memastikan data uji coba terisolasi sepenuhnya di mesin pengembang tanpa perpindahan ke server pihak ketiga di luar yurisdiksi.
4. **Portabilitas Lingkungan Produksi via `.env`:**
   Laravel menggunakan driver PDO `pgsql` standar yang sepenuhnya agnostik terhadap infrastruktur fisik basis data. Selama standar SQL dan ekstensi PostgreSQL dijaga tetap portabel (kompatibel PG15–PG17), migrasi ke lingkungan *hosting* produksi (seperti VPS Linux, dedicated server, atau penyedia cloud mana pun) cukup dilakukan dengan memperbarui variabel koneksi di `.env` tanpa mengubah satupun berkas migrasi atau kode aplikasi.

---

## 4. Konsekuensi

### Positif
- **Latensi Nol (0 ms):** Eksekusi migrasi, pembenihan (*seeder*), dan suite pengujian Pest berjalan instan.
- **Dapat Dijalankan Offline:** Pengembang dapat bekerja dan menguji sistem di mana saja tanpa koneksi internet.
- **Kerahasiaan Kredensial:** Kredensial basis data (`DB_PASSWORD`) dikelola mandiri secara lokal di dalam `.env` tanpa pernah dibagikan atau dicatat di dalam repositori publik.

### Kompromi & Mitigasi
- **Visualisasi GUI Data:** Tidak tersedianya dashboard web bawaan seperti Supabase Table Editor diatasi dengan memanfaatkan aplikasi manajemen basis data lokal standar (seperti DBeaver, TablePlus, atau pgAdmin) yang langsung terhubung ke `localhost:5432`.
- **Kebutuhan Server untuk Demo Daring:** Apabila di kemudian hari diperlukan pengujian daring lintas pengguna, ekspor skema dan data idempoten (`pg_dump`) siap dijalankan kapan saja karena skema telah dirancang 100% portabel.
