# Daftar Hal yang Harus Dikonfirmasi (`todo-konfirmasi`)

Dokumen ini mencatat seluruh butir pada Bagian 14 `docs/00-rancangan-sistem.md` yang memerlukan konfirmasi dari dosen pembimbing atau pihak PT Jasa Raharja. Agent dilarang mengarang jawaban untuk butir-butir di bawah ini.

| No | Hal yang Harus Dikonfirmasi | Status | Jawaban / Keputusan Sementara | Tanggal |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Status proyek: prototipe akademik (Tugas Akhir) atau akan dipakai resmi oleh perusahaan? Siapa dosen pembimbing dan pemberi izin? | Belum | Prototipe penelitian Tugas Akhir; menampilkan banner "Prototipe penelitian" | - |
| 2 | Izin penggunaan logo dan foto resmi PT Jasa Raharja (`Mode Merek`) | Sudah (Mode B Akademik) | Memakai **Mode B** sesuai `docs/03b-tahap2-desain-stitch-figma.md`: logo dan foto dari `jasaraharja.co.id` dipakai sebagai identifikasi subjek penelitian di `assets-mentah/merek/` dengan pencatatan sumber di `sumber.md` dan *fallback* otomatis ke *placeholder* bila berkas tidak ada; teks resmi tetap ditulis ulang | 2026-11-18 |
| 3 | Sumber resmi daftar kantor lengkap (CSV atau data internal) dan penanggung jawab pembaruan | Belum | Menggunakan 3 kantor sampel dari situs resmi (`source_url` tercatat) | - |
| 4 | Jam layanan resmi tiap kantor dan cakupan wilayah kerja | Belum | Disimpan `null` (belum dikonfirmasi) hingga ada data resmi per kantor | - |
| 5 | Target SLA resmi (respons pertama & penyelesaian) serta kebijakan eskalasi antar kantor | Belum | Nilai usulan di `settings`: respons pertama = 1 hari kerja, penyelesaian = 3 hari kerja, auto-close = 14 hari | - |
| 6 | Kebijakan penerimaan lampiran berkas pada konsultasi dan masa retensi menurut bagian hukum | Belum | Nilai usulan di `settings`: `attachments_enabled = false`, retensi lampiran = 30 hari setelah tutup, anonimisasi tiket = 12 bulan setelah tutup | - |
| 7 | Verifikasi teks primer aturan hukum: PMK 15 & 16 Tahun 2017 beserta perubahannya, PP 17 & 18 Tahun 1965 di JDIH Kemenkeu | Belum | Seluruh baris awal ditandai `needs_verification = true` dan `verified_at = null` | - |
| 8 | Daftar pengguna awal (admin pusat, admin kantor cabang, petugas), nama domain, dan lokasi server hosting (wajib PostgreSQL di Indonesia) | Belum | Menunggu keputusan deployment | - |
| 9 | Kebutuhan integrasi dengan kanal resmi yang sudah ada (Call Center 1500020, JR Care, JR Connect, MyJasfren) atau cukup tautan keluar | Belum | Menggunakan halaman `/kanal-resmi` berisi tautan keluar (`rel="noopener noreferrer"`) | - |
| 10 | Calon responden pengujian UAT dan kuesioner SUS (jumlah dan kriteria responden) | Belum | Akan diisi dari responden nyata pada Tahap 7 | - |
