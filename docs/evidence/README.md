# Panduan Reproduksi Bukti Pengujian & Tangkapan Layar (`docs/evidence/`)

- **Tanggal Pembaruan Terakhir:** 2026-12-21

## Versi Perangkat Lunak

| Komponen | Versi Terukur |
| :--- | :--- |
| Node.js | `v24.16.0` |
| Google Chrome / Chromium | `159.0.8154.110` |
| `@axe-core/playwright` / `axe-core` | `4.14.1` / `4.14.1` |
| `lighthouse` | `13.9.1` |
| `puppeteer-core` / `playwright-core` | `^25.18.1` / `^1.59.1` |
| PHP / PostgreSQL | `8.5.4` (OPcache CLI aktif) / `18.3` |

## 1. Tangkapan Layar (`docs/evidence/screenshots/*.png`)
Berkas PNG pada `docs/evidence/screenshots/*.png` **diabaikan oleh `.gitignore`** (tidak di-commit ke repositori karena memuat logo resmi pada mode demo berizin `APP_SHOW_OFFICIAL_LOGO=true` dan dapat dibuat ulang secara deterministik kapan saja; salinan arsip lokal disimpan di luar repositori pada `backups-jr-portal/screenshots-*`).

Langkah membuat ulang seluruh 23 tangkapan layar (`1280x800` dan `390x844`):
```bash
# 1. Pastikan aset terbuild dan data demo di-reset deterministik
npm run build
php artisan demo:reset --base-date=2026-12-20 --force

# 2. Jalankan server lokal (APP_ENV=production, APP_DEBUG=false, OPcache aktif)
APP_ENV=production APP_DEBUG=false APP_URL=http://127.0.0.1:8032 SESSION_SECURE_COOKIE=false \
  php -d opcache.enable_cli=1 artisan serve --host=127.0.0.1 --port=8032 --no-reload

# 3. Jalankan skrip screenshot (membaca DEMO_PASSWORD & DEMO_TOTP_SECRET dari .env saat runtime)
node scripts/evidence/screenshots.mjs http://127.0.0.1:8032

# 4. Kembalikan data demo ke 12 tiket bersih setelah selesai (skrip 07 membuat 1 tiket uji)
php artisan demo:reset --base-date=2026-12-20 --force
```

## 2. Audit Aksesibilitas `axe-core` (`docs/evidence/axe-summary.md`)
```bash
node scripts/evidence/axe-audit.mjs http://127.0.0.1:8032 docs/evidence/axe-after.json
```

## 3. Audit Lighthouse (`docs/evidence/lighthouse-summary.md`)
```bash
node scripts/evidence/lighthouse-audit.mjs http://127.0.0.1:8032
```
- Kategori: `performance`, `accessibility`, `best-practices` (`3` kali per halaman untuk profil `mobile` dan `desktop`, dilaporkan median).
- Kategori `seo` tidak dijalankan karena `APP_ALLOW_INDEXING=false` (`noindex`) memang disengaja.

## 4. Pengukuran Kinerja & Uji Beban (`docs/evidence/performance/README.md`)
Lihat [docs/evidence/performance/README.md](performance/README.md) untuk metodologi, benchmark kueri DB (`500`/`2.000`/`5.000` baris realistis), uji beban HTTP, dan pengukuran hidrasi Livewire.
