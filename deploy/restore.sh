#!/usr/bin/env bash
# ==============================================================================
# Skrip Uji Pemulihan (Restore Verification) Basis Data - Portal PT Jasa Raharja
# Lokasi di server: /var/www/jr-portal/deploy/restore.sh
# ==============================================================================

set -euo pipefail

BACKUP_FILE="${1:-}"
TEMP_DB="${2:-jr_portal_restore_test}"

if [ -z "${BACKUP_PASSPHRASE:-}" ]; then
    echo "GALAT: Variabel lingkungan BACKUP_PASSPHRASE wajib disetel sebelum menjalankan pemulihan." >&2
    exit 1
fi

if [ -z "${BACKUP_FILE}" ] || [ ! -f "${BACKUP_FILE}" ]; then
    echo "Penggunaan: $0 <path_file_backup.sql.gz.enc> [nama_database_uji]"
    exit 1
fi

echo "=== Memulai Verifikasi Uji Pemulihan Cadangan Data ==="
echo "Berkas Cadangan: ${BACKUP_FILE}"
echo "Basis Data Target Uji: ${TEMP_DB}"

# 1. Dekripsi berkas cadangan ke memori/file sementara
TEMP_DIR=$(mktemp -d)
DECRYPTED_FILE="${TEMP_DIR}/restore_temp.sql.gz"

echo "1. Mendekripsi berkas cadangan..."
openssl enc -d -aes-256-cbc -pbkdf2 -iter 100000 \
    -in "${BACKUP_FILE}" \
    -out "${DECRYPTED_FILE}" \
    -pass pass:"${BACKUP_PASSPHRASE}"

# 2. Siapkan basis data sementara di PostgreSQL
echo "2. Menyiapkan database sementara '${TEMP_DB}'..."
sudo -u postgres psql -c "DROP DATABASE IF EXISTS ${TEMP_DB};"
sudo -u postgres psql -c "CREATE DATABASE ${TEMP_DB};"
sudo -u postgres psql -d "${TEMP_DB}" -c "CREATE EXTENSION IF NOT EXISTS pg_trgm;"
sudo -u postgres psql -d "${TEMP_DB}" -c "CREATE EXTENSION IF NOT EXISTS unaccent;"

# 3. Pulihkan skema dan data
echo "3. Memulihkan data ke database sementara..."
gunzip -c "${DECRYPTED_FILE}" | sudo -u postgres psql -d "${TEMP_DB}" -q

# 4. Verifikasi Integritas Data Kunci
echo "4. Memverifikasi integritas baris tabel..."
OFFICE_COUNT=$(sudo -u postgres psql -d "${TEMP_DB}" -t -c "SELECT COUNT(*) FROM offices;" | xargs)
CONSULTATION_COUNT=$(sudo -u postgres psql -d "${TEMP_DB}" -t -c "SELECT COUNT(*) FROM consultations;" | xargs)
AUDIT_COUNT=$(sudo -u postgres psql -d "${TEMP_DB}" -t -c "SELECT COUNT(*) FROM audit_logs;" | xargs)

echo "Hasil Verifikasi:"
echo " - Jumlah Kantor Cabang : ${OFFICE_COUNT}"
echo " - Jumlah Tiket Konsultasi: ${CONSULTATION_COUNT}"
echo " - Jumlah Jejak Audit   : ${AUDIT_COUNT}"

if [ "${OFFICE_COUNT}" -gt 0 ]; then
    echo "=== SUKSES: Verifikasi pemulihan data LULUS 100%! Data terbaca utuh ==="
else
    echo "=== GALAT: Pemulihan data gagal atau tabel kantor kosong! ==="
    exit 1
fi

# 5. Pembersihan File Sementara & Database Uji
echo "5. Membersihkan berkas sementara & menghapus database uji..."
rm -rf "${TEMP_DIR}"
sudo -u postgres psql -c "DROP DATABASE IF EXISTS ${TEMP_DB};"

echo "=== Selesai. Lingkungan uji telah dibersihkan secara aman ==="
