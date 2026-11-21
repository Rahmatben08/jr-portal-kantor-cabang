# Spesifikasi Design System (`07-design-system`)

| | |
| :--- | :--- |
| **Acuan Utama** | `docs/04-design-brief.md` & `docs/06-wireframe.md` |
| **Target Implementasi** | Tailwind CSS 4 (`@theme` di `resources/css/app.css`), Komponen Blade/Livewire 4, & Tema Filament 5 |

---

## 1. Design Tokens (Siap Dipindah ke Blok `@theme` Tailwind CSS 4)

```css
@theme {
    /* Tipografi (Keputusan Final 20 Nov 2026: Public Sans Tunggal) */
    --font-heading: 'Public Sans', ui-sans-serif, system-ui, sans-serif;
    --font-sans: 'Public Sans', ui-sans-serif, system-ui, sans-serif;
    --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;

    /* Warna Semantik Latar & Permukaan */
    --color-canvas: #F8FAFC;
    --color-surface: #FFFFFF;
    --color-surface-muted: #F1F5F9;

    /* Warna Semantik Teks */
    --color-ink: #0F172A;
    --color-ink-secondary: #475569;
    --color-ink-muted: #64748B;

    /* Warna Identitas / Aksi Utama */
    --color-brand-primary: #0B4F8A;
    --color-brand-primary-hover: #083B66;
    --color-brand-primary-soft: #E0F2FE;
    --color-brand-accent: #0284C7;

    /* Warna Garis Batas */
    --color-border-subtle: #E2E8F0;
    --color-border-default: #CBD5E1;
    --color-border-strong: #64748B;

    /* Warna Status Semantik (Lulus Kontras WCAG 2.2 AA) */
    --color-info-bg: #EFF6FF;
    --color-info-border: #3B82F6;
    --color-info-ink: #1E3A8A;

    --color-warning-bg: #FFFBEB;
    --color-warning-border: #D97706;
    --color-warning-ink: #78350F;

    --color-danger-bg: #FEF2F2;
    --color-danger-border: #DC2626;
    --color-danger-ink: #991B1B;

    --color-success-bg: #F0FDF4;
    --color-success-border: #16A34A;
    --color-success-ink: #14532D;

    /* Radius & Bayangan */
    --radius-control: 0.5rem;   /* 8px */
    --radius-card: 0.75rem;     /* 12px */
    --shadow-card: 0 1px 2px 0 rgb(15 23 42 / 0.05);
}
```

---

## 2. Spesifikasi Komponen UI, Varian, dan State

Seluruh komponen interaktif wajib memiliki indikator fokus keyboard yang jelas: `focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary`.

| No | Nama Komponen | Varian | State (`default`, `hover`, `focus`, `active`, `disabled`, `error`) & Aturan |
| :--- | :--- | :--- | :--- |
| **1** | `Button` (`<x-button>`) | `primary`, `secondary`, `outline`, `ghost`, `danger` | Tinggi minimal `44px` (`min-h-11 px-4 py-2.5`). `primary`: latar `#0B4F8A` teks `#FFFFFF`, `hover` `#083B66`, `disabled` `opacity-50 cursor-not-allowed`. Mendukung state `loading` (`wire:loading.attr="disabled"` + indikator putar teks). |
| **2** | `Input` (`<x-input>`) | `text`, `email`, `tel`, `date`, `search` | Tinggi minimal `44px`, ukuran font `16px` (`text-base`), border `#64748B` (`border-strong`). Pada state `error`: border `#DC2626`, atribut `aria-invalid="true"`, dan `aria-describedby` menunjuk ke elemen pesan galat. |
| **3** | `Select` (`<x-select>`) | Standar | Tinggi minimal `44px`, ukuran font `16px`, mendukung `default`, `focus`, `disabled`, dan `error`. |
| **4** | `Textarea` (`<x-textarea>`) | Standar + Penghitung Karakter | Ukuran font `16px`, baris minimal 4, dilengkapi penghitung karakter (`misal 120/2000`) untuk pesan konsultasi. |
| **5** | `Checkbox` (`<x-checkbox>`) | Standar & Kartu Dokumen | Kotak `20px x 20px` di dalam area sentuh label minimal `44px`. Wajib tidak tercentang secara bawaan untuk persetujuan data pribadi. |
| **6** | `Alert / KotakInformasi` (`<x-alert>`) | `info` (Penafian/Bantuan), `warning` (Peringatan/Terkunci), `danger` (Galat Validasi), `success` | Kartu putih bersih (`#FFFFFF`) dengan border halus (`#E2E8F0`), sudut membulat `8px` (`--radius-control`), dan garis penegas kiri solid `4px` (`#DC2626` danger, `#D97706` warning, `#0B4F8A` info). Menghindari latar pastel pekat agar antarmuka tidak terkesan artifisial/AI. Memuat ikon status SVG semantik + judul tebal + penjelasan solutif. Varian `danger` menggunakan `role="alert"`. |
| **7** | `Badge` (`<x-badge>`) | Status Tiket (`new`, `in_progress`, `waiting_requester`, `answered`, `closed`), Jenis Kantor, Verifikasi | Selalu menampilkan **ikon/titik bentuk + teks label Bahasa Indonesia** (tidak pernah hanya warna). |
| **8** | `OfficeCard` (`<x-office-card>`) | Daftar Direktori & Saran Kantor Wizard | Menampilkan lencana jenis kantor, nama kantor (`H3`), alamat, kota/provinsi, telepon, lencana tanggal verifikasi, dan tombol `"Lihat Detail"`. Menyembunyikan bagian kosong (`null`) secara rapi. |
| **9** | `OfficeFilter` | Baris Desktop & Panel Lipat Mobile | Mencakup input pencarian (`wire:model.live.debounce.300ms`), pemilih Provinsi, Kota, dan Jenis Kantor, serta tombol `"Atur Ulang Filter"`. |
| **10** | `Stepper` (`<x-stepper>`) | Wizard 3 Langkah | Menampilkan nomor langkah, nama langkah, dan status (`Selesai`, `Langkah Saat Ini` dengan `aria-current="step"`, `Belum Dilalui`). |
| **11** | `DocumentChecklist` | Hasil Wizard & Versi Cetak | Daftar dokumen dengan kotak centang sisi klien (Alpine.js), lencana `"Wajib"` (`status-info`) atau `"Bersyarat"` (`status-warning`), dan catatan kondisi dokumen. |
| **12** | `TicketTimeline` | Pelacakan Publik & Detail Admin | Daftar vertikal kronologis perubahan status tiket beserta waktu (`Asia/Jakarta`). Pada tampilan publik, catatan internal/eskalasi internal disembunyikan. |
| **13** | `MessageBubble` | `requester` (Penanya), `officer` (Petugas), `internal` (Catatan Internal Staf) | `requester`: latar `#EFF6FF` rata kanan. `officer`: latar `#FFFFFF` bergaris `#CBD5E1` rata kiri. `internal` (hanya di admin): latar `#FFFBEB` bergaris putus-putus `#D97706` dengan ikon kunci dan label **"🔒 CATATAN INTERNAL — HANYA STAF"**. |
| **14** | `PinInput` (`<x-pin-input>`) | 6 Digit Angka | Input `inputmode="numeric"` `pattern="[0-9]{6}"` `maxlength="6"` `autocomplete="one-time-code"` dengan tampilan digit jelas dan label yang ramah pembaca layar (*screen reader*). |
| **15** | `Accordion` (`<x-accordion>`) | Daftar FAQ | Menggunakan `<button aria-expanded="true|false" aria-controls="...">` dengan area sentuh minimal `44px` dan dukungan navigasi `Enter`/`Space`. |
| **16** | `Pagination` (`<x-pagination>`) | Direktori Kantor & Berita | Navigasi halaman `<nav aria-label="Paginasi">` dengan tombol Sebelumnya/Berikutnya minimal `44px`. |
| **17** | `Breadcrumb` (`<x-breadcrumb>`) | Semua Halaman Dalam | `<nav aria-label="Breadcrumb">` dengan `aria-current="page"` pada item terakhir. |
| **18** | `Header`, `Footer`, & `PrototypeBanner` | Seluruh Halaman Publik | `PrototypeBanner` selalu tampil di puncak halaman; `Header` sticky dengan slot logo (`config('branding')` fallback ke placeholder) dan menu hamburger mobile (`aria-expanded`); `Footer` memuat tautan Privasi, Penafian, Dasar Hukum, dan Kanal Resmi. |

---

## 3. Aturan Responsif (Breakpoints)

- **Mobile (`360px` – `639px`):** Satu kolom penuh (`grid-cols-1`), padding horizontal `16px`, menu navigasi dalam laci/panel lipat, filter direktori kantor dapat dibuka/tutup, tombol aksi utama melebar penuh (`w-full`).
- **Tablet (`640px` – `1023px`, `sm:` / `md:`):** Grid kartu 2 kolom (`grid-cols-2`), padding horizontal `24px`, perbandingan 2 rezim panduan mulai berdampingan.
- **Desktop (`1024px` – `1440px+`, `lg:` / `xl:`):** Lebar kontainer maksimum `1200px`, grid kartu 3 kolom (`grid-cols-3`), halaman detail kantor dan lacak tiket terbagi menjadi 2 kolom proporsional (`2/3` konten utama + `1/3` panel samping).

---

## 4. Aturan Aksesibilitas & Media Cetak

1. **Urutan Fokus & Tautan Lompat:** Elemen pertama di `<body>` adalah tautan `"Lompat ke konten utama"` (`href="#main-content"`) yang muncul saat menerima fokus `Tab`.
2. **Penanganan Galat Formulir:** Saat validasi gagal, kotak ringkasan galat di bagian atas formulir memiliki `role="alert"` dan `tabindex="-1"`, serta fokus diarahkan ke kolom pertama yang bermasalah.
3. **Gerakan Terkurangi (`prefers-reduced-motion`):**
   ```css
   @media (prefers-reduced-motion: reduce) {
       *, ::before, ::after {
           animation-duration: 0.01ms !important;
           transition-duration: 0.01ms !important;
           scroll-behavior: auto !important;
       }
   }
   ```
4. **Aturan Cetak (`@media print`):** Menyembunyikan `Header`, `Footer`, tombol navigasi, dan formulir pencarian (`print:hidden`), mengubah latar menjadi putih murni dengan teks hitam kontras tinggi, serta tetap mencetak `PrototypeBanner`, `KotakInformasi` (penafian), daftar dokumen centang, dasar hukum, dan tanggal cetak.

---

## 5. Penyesuaian Tema Panel Admin (Filament 5)

- **Nama Panel:** `Panel Pengelolaan Portal Kantor Cabang (Prototipe)`
- **Warna Primer Filament:** `Color::Hex('#0B4F8A')` (selaras dengan `--color-brand-primary` portal publik).
- **Warna Status Filament:** `info` (`#3B82F6`), `warning` (`#D97706`), `danger` (`#DC2626`), `success` (`#16A34A`).
- **Logo Panel:** Menggunakan slot konfigurasi `config('branding')` yang sama (fallback ke teks judul panel bila berkas logo di `assets-mentah/merek/` tidak tersedia).
- **Zona Waktu & Bahasa:** `Asia/Jakarta` dan lokalisasi Bahasa Indonesia (`id`).
