#!/usr/bin/env bash
# Skrip deploy ulang aplikasi di VPS Ubuntu 24.04 (/var/www/jr-portal/deploy/deploy.sh)
set -euo pipefail

APP_DIR="${APP_DIR:-/var/www/jr-portal}"
cd "${APP_DIR}"

echo "1. Mengaktifkan mode pemeliharaan..."
php artisan down --retry=60 || true

trap 'php artisan up || true' EXIT

echo "2. Menarik pembaruan kode..."
git pull --ff-only

echo "3. Memasang dependensi PHP produksi..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "4. Menjalankan migrasi basis data..."
php artisan migrate --force

echo "5. Membangun ulang cache Laravel & Filament..."
php artisan optimize
php artisan filament:optimize

echo "6. Memberi sinyal restart queue worker..."
php artisan queue:restart

echo "7. Memuat ulang PHP-FPM untuk membersihkan OPcache (jika diizinkan sudoers)..."
if command -v systemctl >/dev/null 2>&1; then
    sudo systemctl reload php8.3-fpm || echo "Lewati reload php8.3-fpm (jalankan manual: sudo systemctl reload php8.3-fpm)"
fi

echo "8. Menonaktifkan mode pemeliharaan..."
php artisan up
trap - EXIT

echo "9. Menjalankan pemeriksaan pra-terbang produksi..."
php artisan portal:preflight
