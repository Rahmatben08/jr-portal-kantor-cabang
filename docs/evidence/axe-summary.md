# Ringkasan Audit Aksesibilitas `axe-core` (Tahap 6)

- **Tanggal Pengukuran:** 2026-12-21 (diperbarui dan diverifikasi ulang pada Tahap 6d, 2026-12-23)
- **Perkakas:** `@axe-core/playwright` v`4.14.1` (`axe-core` v`4.14.1`, `devDependencies` di `package.json`), dijalankan melalui `scripts/evidence/axe-audit.mjs` pada Chromium lokal (`1280x800`, `APP_SHOW_OFFICIAL_LOGO=true`).
- **Cakupan Halaman (7 halaman publik):** `/`, `/kantor`, `/kantor/demo-cabang-palembang`, `/panduan-santunan` (sampai hasil wizard), `/konsultasi`, `/konsultasi/lacak`, `/dasar-hukum`.

## Ringkasan Pelanggaran Sebelum vs Sesudah Perbaikan

| Halaman | Sebelum (`critical / serious / moderate / minor`) | Sesudah (`critical / serious / moderate / minor`) |
| :--- | :---: | :---: |
| `/` (Beranda) | `0 / 0 / 0 / 0` | `0 / 0 / 0 / 0` |
| `/kantor` (Direktori Kantor) | `0 / 1 / 0 / 0` | `0 / 0 / 0 / 0` |
| `/kantor/demo-cabang-palembang` | `0 / 0 / 0 / 0` | `0 / 0 / 0 / 0` |
| `/panduan-santunan` (Hasil Wizard) | `0 / 0 / 0 / 0` | `0 / 0 / 0 / 0` |
| `/konsultasi` (Formulir Konsultasi) | `0 / 0 / 0 / 0` | `0 / 0 / 0 / 0` |
| `/konsultasi/lacak` (Lacak Konsultasi) | `0 / 0 / 0 / 0` | `0 / 0 / 0 / 0` |
| `/dasar-hukum` (Dasar Hukum) | `0 / 0 / 0 / 0` | `0 / 0 / 0 / 0` |
| **Total** | **`0 / 1 / 0 / 0`** | **`0 / 0 / 0 / 0`** |

## Detail Temuan & Perbaikan

1. **`aria-prohibited-attr` (`serious`, 1 node pada `/kantor`):**
   - **Sebelum:** Template paginasi bawaan Livewire merender `<span aria-disabled="true" aria-label="pagination.previous">` tanpa atribut `role` yang valid sehingga `aria-label` pada `<span>` melanggar aturan ARIA (`aria-prohibited-attr`).
   - **Perbaikan:** Mempublikasikan/menyesuaikan [resources/views/vendor/livewire/tailwind.blade.php](../../../resources/views/vendor/livewire/tailwind.blade.php) untuk menambahkan `role="link"` pada elemen `<span>` tombol paginasi nonaktif (`previous` dan `next`), tanpa mengubah tampilan maupun desain. Pada **Tahap 6d**, kunci terjemahan yang sebelumnya bocor (`aria-label="pagination.previous"` / `"pagination.next"`, `"Pagination Navigation"`, `"Showing ... to ... of ... results"`, `"Go to page :page"`) telah dilengkapi dengan terjemahan Bahasa Indonesia di `lang/id/` dan `lang/id.json`, lalu diverifikasi ulang bebas kunci terjemahan bocor (`\b(pagination|validation|auth|passwords|messages)\.[a-z_]+`) dan lulus `axe-core` (`0/0/0/0`).
   - **Sesudah:** `0` pelanggaran pada seluruh 7 halaman publik (`critical=0, serious=0, moderate=0, minor=0`).
2. **Temuan `moderate` dan `minor`:** `0` temuan di seluruh 7 halaman publik.
3. **Pemeriksaan Mode Gelap (`colorScheme: 'dark'`) pada Halaman Publik (Tahap 6e):** Seluruh 6 rute publik (`/`, `/kantor`, `/panduan-santunan`, `/konsultasi`, `/konsultasi/lacak`, `/dasar-hukum`) mencatat `0` pelanggaran `color-contrast` setelah menghapus kelas `dark:*` bawaan dari template paginasi Livewire.
4. **Audit Halaman Admin Ubah Kantor (`/admin/offices/{id}/edit`, Mode Terang):**
   - Hasil `axe-core`: `critical = 1` (`button-name`: 4 tombol ikon bawaan Filament), `serious = 2` (`list`: 1, `listitem`: 4 pada navigasi grup topbar bawaan Filament), `moderate = 0`, `minor = 1` (`empty-table-header`: 1 kolom header checkbox/aksi tabel relation manager bawaan Filament), serta **`0` pelanggaran `color-contrast`** (tabel jadwal dan tombol `Batal` terbaca jelas).

## Berkas Bukti Mentah
- Sebelum perbaikan: `docs/evidence/axe-before.json`
- Sesudah perbaikan: `docs/evidence/axe-after.json`
