# Tahap 2B: Perancangan Desain di Stitch dan Figma

**Tujuan:** membuat desain visual layar demi layar (mobile 390px dan desktop 1280px) di Google Stitch, merapikannya menjadi file Figma dengan variabel dan komponen, lalu menyerahkannya sebagai acuan Tahap 4.
**Mode:** manual (kamu di Stitch/Figma) + Planning untuk prompt ke agent. **Branch:** `docs/desain-figma`.

Posisi dalam alur: kerjakan **setelah Prompt 2.4 (design system)** dan **sebelum atau sejajar dengan Prompt 2.5 (prototipe HTML)**. Hasil Stitch/Figma menjadi acuan visual; sumber kebenaran tetap `docs/04` sampai `docs/07`. Bila desain di Figma berbeda dari dokumen, putuskan mana yang benar lalu perbarui dokumennya.

```bash
git checkout -b docs/desain-figma
```

Prasyarat: `docs/04-design-brief.md`, `docs/05-content-design.md`, `docs/06-wireframe.md`, `docs/07-design-system.md` sudah ada.

Aturan tahap ini:
- **Merek mengikuti Mode Merek (lihat bagian A.0).** Mode A (bawaan): logo dan foto placeholder. Mode B: logo dan foto resmi PT Jasa Raharja yang diunduh dari sumber resmi (`jasaraharja.co.id`), dipakai sebagai identifikasi subjek penelitian dengan sumber dicatat. Teks resmi tetap ditulis ulang dengan kata sendiri, tidak disalin.
- **Semua angka, nama kantor, dan alamat di desain adalah data contoh** dan diberi tanda "contoh" yang terlihat (misalnya "Kantor Contoh A", "Rp xx juta (contoh)"). Jangan memakai nominal atau data kantor nyata sebagai isi desain.
- Tidak ada kalimat terlarang di desain: "Anda berhak", "klaim Anda pasti disetujui", "pasti cair". Pakai "biasanya", "umumnya", "informasi umum".
- Label "Prototipe penelitian" dan Kotak Informasi Umum tampil di setiap layar yang relevan.
- Warna hanya dari palet di `docs/07-design-system.md`. Palet masih placeholder.
- Fitur Stitch dan Figma berubah cepat. **Cek menu dan dokumentasi resmi di versi yang kamu pakai**, jangan mengandalkan nama tombol di dokumen ini.

---

## A. Persiapan manual

### A.0 Mode Merek (putuskan dulu)

| Mode | Kapan dipakai | Isi desain |
|---|---|---|
| **A. Placeholder** (bawaan) | Izin belum ada atau belum ditanyakan | Kotak "Logo", foto abu-abu netral |
| **B. Aset resmi** | Pembimbing/perusahaan setuju, atau dipakai sebagai identifikasi dalam karya ilmiah | Logo dan foto resmi dari `jasaraharja.co.id`, dengan sumber dicatat di `assets-mentah/merek/sumber.md` |

Untuk Mode B:
1. Unduh dari sumber resmi: situs `jasaraharja.co.id` (header/footer situs, halaman kantor, dan halaman profil/siaran pers bila ada panduan identitas). Utamakan berkas SVG/PNG asli.
2. Simpan di `assets-mentah/merek/` (folder ini sudah diabaikan `.gitignore` dari Tahap 0, jadi tidak ikut ter-commit) dengan catatan sumber: `sumber.md` berisi URL, tanggal unduh, dan dasar penggunaan.
3. Foto kantor: ambil dari halaman kantor resmi atau foto sendiri saat survei lapangan. Catat sumbernya. Jangan memakai foto korban atau kecelakaan.
4. Jangan mengubah logo (warna, proporsi, efek) dan beri ruang kosong di sekelilingnya.
5. Tetap pertahankan label "Prototipe penelitian" dan penafian bahwa portal ini **bukan kanal resmi** perusahaan.
6. Pakai warna dari logo/identitas hanya bila mengikuti panduan merek; kalau tidak, tetap pakai palet di `docs/07-design-system.md`.

---

## B. Prompt Stitch

### Prompt S0: Konteks master

````markdown
Rancang antarmuka web untuk "Portal Informasi Kantor Cabang (Prototipe)": portal informasi umum dan konsultasi untuk calon penanya yang terkait santunan kecelakaan lalu lintas. Pengguna bisa sedang panik atau berduka, jadi rancang untuk MENGURANGI beban pikiran, bukan memukau.

KEPRIBADIAN: tenang, jelas, tepercaya, ramah. Tingkat keramaian visual rendah. Banyak ruang kosong, hirarki jelas, satu aksi utama per layar.

PALET (placeholder): primer <HEX>, aksen <HEX>, teks <HEX>, latar <HEX>, permukaan <HEX>, info <HEX>, peringatan <HEX>, bahaya <HEX>, sukses <HEX>. Semua teks harus lolos kontras WCAG 2.2 AA (4,5:1 teks biasa, 3:1 teks besar dan komponen UI).

TIPOGRAFI: <FONT 1> untuk judul dan <FONT 2> untuk isi (maksimal 2 keluarga, mendukung Bahasa Indonesia). Teks isi minimal 16px. Judul jelas, satu H1 per layar.

BENTUK: radius <N>px, bayangan sangat tipis, tombol dan area sentuh minimal 44px tinggi, jarak mengikuti kelipatan 4/8px.

BAHASA: semua teks dalam Bahasa Indonesia yang sederhana dan empatik, tanpa jargon hukum, tanpa bahasa menakut-nakuti. Pakai "biasanya", "umumnya", "informasi umum". DILARANG menulis "Anda berhak", "pasti disetujui", "pasti cair".

ATURAN WAJIB DI DESAIN:
- Label kecil "Prototipe penelitian" di header, tidak mengganggu.
- Kotak "Informasi Umum" (ikon info, latar info lembut, teks jelas, bukan huruf kecil): "Informasi ini bersifat umum dan bukan keputusan klaim. Untuk kepastian, hubungi kanal resmi." Tampil di setiap layar yang memuat dokumen, batas waktu, atau nominal.
- LOGO dan FOTO (Mode B): gunakan gambar logo resmi yang dilampirkan apa adanya (jangan digambar ulang, jangan diubah warna/proporsinya, beri ruang kosong di sekelilingnya). Foto kantor: gunakan gambar yang dilampirkan, atau placeholder bila belum ada. Jangan meniru tata letak situs resmi; rancang tata letak sendiri. Tanpa foto stok orang, tanpa foto kecelakaan.
- Portal ini BUKAN situs resmi perusahaan. Penafian itu harus terlihat di header/footer dan di Kotak Informasi Umum.
- Semua data adalah contoh dan ditandai: "Kantor Contoh A", "Jl. Contoh No. 1", "Rp xx juta (contoh)", "Terakhir diverifikasi: tanggal contoh".
- Status tidak hanya dibedakan lewat warna: selalu ada teks (dan ikon).
- Tidak ada animasi mencolok, tidak ada carousel otomatis, tidak ada pop-up.

NAVIGASI: header dengan nama portal, menu (Kantor, Panduan Santunan, Konsultasi, Dasar Hukum, FAQ, Berita), dan menu hamburger di mobile. Footer: Privasi, Penafian, Kanal Resmi.
Tiga jalur utama selalu terlihat dan mudah dijangkau: Cari kantor, Panduan santunan, Kirim konsultasi.
````

*(Prompt S1 s.d. S9, Langkah C Figma, Checklist D, Prompt E0, dan Prompt E mengacu pada spesifikasi Tahap 2B).*
