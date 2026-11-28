# Prosedur Backup Terenkripsi & Uji Pemulihan Data (BL-8.3)

- **Judul Proyek:** Portal Informasi Profil Kantor Cabang dan Layanan Konsultasi Klaim Santunan PT Jasa Raharja (Persero)
- **Penyusun:** Ghali Rahmat Ben Bela
- **Kelas:** 5MIO, Program Studi D-IV Manajemen Informatika, Politeknik Negeri Sriwijaya
- **Tahun Akademik:** 2026
- **Dasar Kebutuhan:** `NFR-3` (Keamanan Data), `NFR-4` (Kepatuhan Privasi Data UU PDP), `NFR-5` (Keandalan Operasional & Pemulihan Bencana)

---

## 1. Ringkasan & Strategi Cadangan Data (*Backup Strategy*)

Strategi pencadangan data dirancang untuk menjamin kelangsungan operasional sistem (*Business Continuity Plan*) sekaligus mematuhi prinsip kerahasiaan data pribadi sesuai amanat **Undang-Undang No. 27 Tahun 2022 (UU PDP)**:

1. **Jadwal Pencadangan:** Eksekusi otomatis setiap hari pukul 02.00 WIB (dini hari saat beban lalu lintas paling rendah).
2. **Format Pencadangan:** Ekspor SQL PostgreSQL penuh (`pg_dump --clean --if-exists`) terkompresi Gzip.
3. **Standar Enkripsi Salinan Cadangan:** Seluruh berkas cadangan dienkripsi menggunakan algoritma **OpenSSL AES-256-CBC** dengan derivasi kunci aman **PBKDF2 100.000 iterasi**. Berkas mentah tak terenkripsi seketika dihapus dari penyimpanan.
4. **Kebijakan Rotasi Retensi:** Berkas cadangan lokal disimpan selama maksimal **30 hari**. Berkas yang melampaui usia 30 hari dibersihkan otomatis oleh skrip.

---

## 2. Penjadwalan Otomatis di Server Linux

### 2.1 Penyiapan Berkas Lingkungan Rahasia (`chmod 600` Milik `root`)

Untuk mencegah frasa sandi tersimpan di riwayat perintah shell (`~/.bash_history`), **jangan pernah mengetikkan nilai `BACKUP_PASSPHRASE` secara langsung pada baris perintah**. Simpan variabel di berkas lingkungan khusus milik `root` dengan izin akses `600`:

```bash
# Buat berkas kosong milik root dengan izin akses ketat 600
sudo install -m 600 -o root -g root /dev/null /etc/jr-portal/backup.env

# Isi nama variabel melalui editor (jangan masukkan frasa ke perintah shell)
# Di dalam /etc/jr-portal/backup.env, definisikan baris:
#   export BACKUP_PASSPHRASE=<isi frasa sandi kuat di dalam editor>
sudoedit /etc/jr-portal/backup.env
```

### 2.2 Jadwal Cron Harian

Cadangan data dijalankan secara otomatis melalui penjadwal Cron sistem pengguna `root` dengan memuat `/etc/jr-portal/backup.env`:

```bash
# Buka crontab root
sudo crontab -e

# Tambahkan baris jadwal backup harian pukul 02.00 WIB (skrip berhenti bila BACKUP_PASSPHRASE kosong):
0 2 * * * . /etc/jr-portal/backup.env && /bin/bash /var/www/jr-portal/deploy/backup.sh >> /var/backups/jr-portal/cron.log 2>&1
```

---

## 3. Langkah Demi Langkah Pemulihan Darurat (*Disaster Recovery*)

Jika terjadi kerusakan server fisik atau bencana pusat data, pemulihan ke server baru dilakukan dengan langkah berikut (memuat `BACKUP_PASSPHRASE` dari berkas env `root` berizin `600`):

```bash
# 1. Pastikan PostgreSQL telah terpasang dan database target siap
sudo -u postgres psql -c "CREATE DATABASE jr_portal;"
sudo -u postgres psql -d jr_portal -c "CREATE EXTENSION IF NOT EXISTS pg_trgm;"
sudo -u postgres psql -d jr_portal -c "CREATE EXTENSION IF NOT EXISTS unaccent;"

# 2. Dekripsi dan pulihkan data menggunakan berkas env milik root (tanpa frasa di riwayat shell)
cd /var/www/jr-portal
sudo bash -c 'set -a && . /etc/jr-portal/backup.env && set +a && bash /var/www/jr-portal/deploy/restore.sh /var/backups/jr-portal/jr_portal_20261121_020000.sql.gz.enc jr_portal'
```

---

## 4. Prosedur Uji Verifikasi Pemulihan Rutin (Tanpa Downtime Produksi)

Untuk membuktikan bahwa berkas cadangan tidak mengalami korupsi data (*data corruption*), pengujian pemulihan dilakukan secara berkala ke dalam basis data sementara dengan memuat `BACKUP_PASSPHRASE` dari berkas env `root` berizin `600`:

```bash
# Jalankan skrip verifikasi otomatis tanpa menempatkan frasa sandi di riwayat shell
sudo bash -c 'set -a && . /etc/jr-portal/backup.env && set +a && bash /var/www/jr-portal/deploy/restore.sh /var/backups/jr-portal/jr_portal_TERBARU.sql.gz.enc jr_portal_restore_test'
```

Skrip ini akan secara otomatis:
1. Mendekripsi berkas cadangan ke direktori memori temporer terisolasi.
2. Membangun database sementara `jr_portal_restore_test`.
3. Memulihkan seluruh tabel dan relasi.
4. Menghitung jumlah baris data kantor, tiket, dan log audit untuk memastikan integritas data.
5. Menghapus database sementara dan membersihkan berkas dekripsi setelah pengujian sukses.

---

## 5. Kebijakan Data Terhapus vs Salinan Cadangan (Perspektif UU PDP)

Terdapat pertanyaan krusial dalam kepatuhan privasi data: *Bagaimana jika seorang pemohon meminta data pribadinya dihapus (Right to Erasure), atau tiket telah dianonimkan oleh sistem, namun data tersebut masih tersimpan dalam arsip backup historis?*

Sistem PT Jasa Raharja (Persero) menetapkan kebijakan hukum teknis berikut:
1. **Tujuan Salinan Cadangan Khusus Bencana:** Berkas backup terenkripsi semata-mata dicadangkan untuk keperluan pemulihan bencana (*Disaster Recovery*) jika server mengalami kerusakan fisik total, bukan untuk operasional harian.
2. **Keterisolasian Akses:** Berkas backup disimpan terenkripsi dengan izin akses ketat `chmod 600` (hanya dapat dibaca oleh root) dan tidak dapat diakses oleh staf biasa, admin kantor, maupun pihak luar.
3. **Penghapusan Alami Melalui Retensi 30 Hari:** Data pemohon yang telah dianonimkan pada basis data produksi aktif akan secara otomatis hilang dari seluruh salinan backup dalam kurun waktu 30 hari seiring dengan siklus rotasi penghapusan arsip backup lama.
4. **Larangan Restorasi Selektif Data Terhapus:** Jika dilakukan pemulihan database dari backup lama, sistem secara otomatis mengeksekusi job `consultations:anonymize` pasca restorasi guna memastikan data yang sudah berhak dihapus tetap dianonimkan kembali.

---

## 6. Catatan Keamanan Riwayat Git (`BACKUP_PASSPHRASE`)

Nilai bawaan (*fallback*) lama `BACKUP_PASSPHRASE` telah dihapus dari `deploy/backup.sh` dan `deploy/restore.sh`, namun **masih tercatat dalam riwayat commit Git lama (`2b973a9` dst.)**:
1. Jika nilai bawaan lama tersebut pernah digunakan untuk mengenkripsi berkas cadangan nyata, **frasa sandi (`BACKUP_PASSPHRASE`) dan seluruh berkas cadangan terkait wajib segera diganti/dienkripsi ulang** dengan kunci baru yang kuat.
2. Sebelum repositori dibuka ke publik, **riwayat Git wajib dibersihkan** (mis. menggunakan `git filter-repo`) agar nilai lama tidak lagi terbaca pada commit historis.
