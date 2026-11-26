#!/usr/bin/env bash
# ==============================================================================
# Skrip Backup Terenkripsi Basis Data PostgreSQL - Portal PT Jasa Raharja
# Lokasi di server: /var/www/jr-portal/deploy/backup.sh
# ==============================================================================

set -euo pipefail

# Konfigurasi Direktori & Waktu
BACKUP_DIR="${BACKUP_DIR:-/var/backups/jr-portal}"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
BACKUP_FILENAME="jr_portal_${TIMESTAMP}.sql.gz"
ENCRYPTED_FILENAME="${BACKUP_FILENAME}.enc"
LOG_FILE="${BACKUP_DIR}/backup.log"

# Konfigurasi Basis Data
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-5432}"
DB_NAME="${DB_DATABASE:-jr_portal}"
DB_USER="${DB_USERNAME:-jr_user}"

# Pastikan folder backup tersedia
mkdir -p "${BACKUP_DIR}"

# Wajibkan BACKUP_PASSPHRASE sebelum menjalankan dump agar tidak menyisakan berkas tak terenkripsi
if [ -z "${BACKUP_PASSPHRASE:-}" ]; then
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] GALAT: Variabel lingkungan BACKUP_PASSPHRASE wajib disetel. Proses backup dibatalkan." | tee -a "${LOG_FILE}" >&2
    exit 1
fi

echo "[$(date '+%Y-%m-%d %H:%M:%S')] Memulai proses backup database ${DB_NAME}..." >> "${LOG_FILE}"

# 1. Dump basis data PostgreSQL terkompresi gzip
PGPASSWORD="${DB_PASSWORD:-}" pg_dump -h "${DB_HOST}" -p "${DB_PORT}" -U "${DB_USER}" -d "${DB_NAME}" --clean --if-exists | gzip -9 > "${BACKUP_DIR}/${BACKUP_FILENAME}"

# 2. Enkripsi berkas backup menggunakan OpenSSL AES-256-CBC (NFR-3, NFR-4)
openssl enc -aes-256-cbc -salt -pbkdf2 -iter 100000 \
    -in "${BACKUP_DIR}/${BACKUP_FILENAME}" \
    -out "${BACKUP_DIR}/${ENCRYPTED_FILENAME}" \
    -pass pass:"${BACKUP_PASSPHRASE}"

# Hapus berkas mentah tak terenkripsi seketika demi kepatuhan UU PDP
rm -f "${BACKUP_DIR}/${BACKUP_FILENAME}"
chmod 600 "${BACKUP_DIR}/${ENCRYPTED_FILENAME}"

echo "[$(date '+%Y-%m-%d %H:%M:%S')] Backup terenkripsi berhasil disimpan: ${ENCRYPTED_FILENAME}" >> "${LOG_FILE}"

# 3. Rotasi Backup: Hapus arsip backup yang berusia lebih dari 30 hari
find "${BACKUP_DIR}" -type f -name "jr_portal_*.sql.gz.enc" -mtime +30 -delete
echo "[$(date '+%Y-%m-%d %H:%M:%S')] Pembersihan rotasi backup > 30 hari selesai." >> "${LOG_FILE}"
