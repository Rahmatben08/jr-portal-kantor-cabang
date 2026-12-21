#!/usr/bin/env bash
# Skrip backup PostgreSQL terkompresi dengan rotasi 7 hari & panduan salinan .env terenkripsi.
set -euo pipefail

BACKUP_DIR="${BACKUP_DIR:-/var/backups/jr-portal}"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-5432}"
DB_NAME="${DB_DATABASE:-jr_portal}"
DB_USER="${DB_USERNAME:-jr_user}"
RETENTION_DAYS="${RETENTION_DAYS:-7}"

mkdir -p "${BACKUP_DIR}"
DUMP_FILE="${BACKUP_DIR}/${DB_NAME}_${TIMESTAMP}.sql.gz"

echo "[1/3] Membuat dump terkompresi untuk ${DB_NAME}..."
PGPASSWORD="${DB_PASSWORD:-}" pg_dump -h "${DB_HOST}" -p "${DB_PORT}" -U "${DB_USER}" -d "${DB_NAME}" --clean --if-exists | gzip -9 > "${DUMP_FILE}"
chmod 600 "${DUMP_FILE}"
echo "Tersimpan: ${DUMP_FILE}"

# Opsional: enkripsi salinan .env bila ENV_BACKUP_PASSPHRASE disetel dan berkas .env ada
if [ -n "${ENV_BACKUP_PASSPHRASE:-}" ] && [ -f ".env" ]; then
    ENV_OUT="${BACKUP_DIR}/env_${TIMESTAMP}.enc"
    openssl enc -aes-256-cbc -salt -pbkdf2 -iter 100000 \
        -in ".env" -out "${ENV_OUT}" -pass pass:"${ENV_BACKUP_PASSPHRASE}"
    chmod 600 "${ENV_OUT}"
    echo "[2/3] Salinan .env terenkripsi tersimpan: ${ENV_OUT}"
else
    echo "[2/3] Lewati enkripsi .env otomatis. Simpan .env secara manual di brankas sandi terpisah (lihat docs/23-backup-restore.md)."
fi

echo "[3/3] Rotasi arsip lebih lama dari ${RETENTION_DAYS} hari..."
find "${BACKUP_DIR}" -type f \( -name "*.sql.gz" -o -name "env_*.enc" \) -mtime +"${RETENTION_DAYS}" -delete
echo "Selesai. Uji restore: gunzip -c ${DUMP_FILE} | psql -h ${DB_HOST} -p ${DB_PORT} -U ${DB_USER} -d jr_portal_restore_test"
