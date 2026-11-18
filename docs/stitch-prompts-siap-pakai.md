# Prompt Google Stitch & Figma Make (Siap Salin — Nilai HEX & Font Sudah Terisi)

Dokumen ini berisi **Prompt Master (S0)** dari `docs/03b-tahap2-desain-stitch-figma.md` yang seluruh variabel `<HEX>`, `<FONT>`, dan `<RADIUS>`-nya **sudah diisi otomatis** sesuai `docs/04-design-brief.md` dan `docs/07-design-system.md`.

Anda cukup menyalin (*copy-paste*) blok di bawah ini langsung ke **[Google Stitch (stitch.withgoogle.com)](https://stitch.withgoogle.com)** atau **Figma AI / Figma Make** untuk menghasilkan file desain Figma secara instan:

---

## Prompt S0: Konteks Master (Sudah Terisi Nilai Design System)

```markdown
Rancang antarmuka web untuk "Portal Informasi Kantor Cabang (Prototipe)": portal informasi umum dan konsultasi untuk calon penanya yang terkait santunan kecelakaan lalu lintas pada PT Jasa Raharja. Pengguna bisa sedang panik atau berduka, jadi rancang untuk MENGURANGI beban pikiran, bukan memukau.

KEPRIBADIAN: tenang, jelas, tepercaya, ramah. Tingkat keramaian visual rendah. Banyak ruang kosong, hirarki jelas, satu aksi utama per layar.

PALET WARNA (WCAG 2.2 AA Teruji):
- Primer: #0B4F8A (Hover: #083B66, Soft: #E0F2FE)
- Aksen: #0284C7
- Teks Utama: #0F172A (Teks Sekunder: #475569)
- Latar Halaman (Canvas): #F8FAFC
- Permukaan Kartu (Surface): #FFFFFF
- Garis Batas Input: #64748B (Garis Kartu: #CBD5E1)
- Status Info (Kotak Informasi Umum): Latar #EFF6FF, Garis #3B82F6, Teks #1E3A8A
- Status Peringatan: Latar #FFFBEB, Garis #D97706, Teks #78350F
- Status Bahaya/Galat: Latar #FEF2F2, Garis #DC2626, Teks #991B1B
- Status Sukses: Latar #F0FDF4, Garis #16A34A, Teks #14532D

TIPOGRAFI: Plus Jakarta Sans (SemiBold 600, Bold 700) untuk judul dan Inter (Regular 400, Medium 500, SemiBold 600) untuk isi. Teks isi minimal 16px. Judul jelas, satu H1 per layar.

BENTUK: radius 8px untuk tombol/input dan 12px untuk kartu, bayangan sangat tipis, tombol dan area sentuh minimal 44px tinggi (48px untuk tombol utama), jarak mengikuti kelipatan 4/8px.

BAHASA: semua teks dalam Bahasa Indonesia yang sederhana dan empatik, tanpa jargon hukum, tanpa bahasa menakut-nakuti. Pakai "biasanya", "umumnya", "informasi umum". DILARANG menulis "Anda berhak", "pasti disetujui", "pasti cair".

ATURAN WAJIB DI DESAIN:
- Pita/label "Prototipe penelitian — Portal informasi akademik, bukan kanal klaim resmi" di bagian paling atas halaman.
- Kotak "Informasi Umum" (ikon info, latar #EFF6FF, teks #1E3A8A jelas, bukan huruf kecil): "Informasi ini bersifat umum dan bukan keputusan klaim. Untuk kepastian, hubungi kanal resmi." Tampil di setiap layar yang memuat dokumen, batas waktu, atau nominal.
- MODE MEREK B: Gunakan slot logo di Header kiri atas (atau lampirkan logo resmi dari jasaraharja.co.id tanpa mengubah proporsi/warnanya). Tanpa foto kecelakaan atau foto korban.
- Semua data adalah contoh dan ditandai: "Kantor Wilayah Sumatera Selatan (Contoh)", "Jl. Kapten A. Rivai No. 18, Palembang (contoh)", "Maks Rp20.000.000 (contoh)", "Terakhir diverifikasi: 18 November 2026 (contoh)".
- Status tidak hanya dibedakan lewat warna: selalu ada teks dan ikon.

NAVIGASI: Header dengan slot logo, nama portal, menu (Beranda, Cari Kantor, Panduan Santunan, Konsultasi, Dasar Hukum, FAQ, Berita), dan menu hamburger di mobile. Footer: Privasi, Penafian, Kanal Resmi.
Tiga jalur utama selalu terlihat dan mudah dijangkau: Cari kantor, Panduan santunan, Kirim konsultasi.
```
