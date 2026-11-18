---
name: cek-privasi
description: Periksa kepatuhan privasi data pribadi (UU PDP) dan otorisasi per kantor
---

# Workflow: Periksa Kepatuhan Privasi dan Otorisasi (`/cek-privasi`)

Jalankan audit privasi dan otorisasi berikut pada repositori:

1. **Enkripsi Kolom Data Pribadi:**
   - Daftar seluruh kolom yang menyimpan data pribadi (`requester_name`, `requester_email`, `requester_phone` pada `consultations`, serta `body` pada `consultation_messages`) dan pastikan semuanya memakai cast `encrypted` pada Model Eloquent.

2. **Kebocoran pada Log, Email, dan Pesan Galat:**
   - Pastikan tidak ada data pribadi atau PIN tiket yang ditulis ke log aplikasi, dikirim dalam isi notifikasi email, atau ditampilkan dalam pesan *exception*/galat.

3. **Otorisasi Policy & Pembatasan Kantor (`office_id`):**
   - Pastikan setiap rute, komponen Livewire, dan aksi Filament yang menyentuh tiket konsultasi atau profil kantor memakai `Policy` dan pembatasan `office_id`.

4. **Eksekusi Tes Matriks Otorisasi:**
   - Jalankan pengujian matriks otorisasi dengan Pest dan laporkan hasilnya.

5. **Format Laporan Akhir:**
   Laporkan seluruh temuan dalam tabel Markdown dengan kolom:
   `| Area Pemeriksaan | Tingkat Risiko (Tinggi/Sedang/Rendah) | Status | Temuan & Rekomendasi |`
