#!/usr/bin/env bash
# Uji asap pasca-deploy (hanya GET, tidak menulis data ke DB).
# Penggunaan: bash scripts/smoke.sh https://demo-prototipe-ta.example.test
set -euo pipefail

BASE_URL="${1:-${BASE_URL:-}}"
if [ -z "${BASE_URL}" ]; then
    echo "Penggunaan: $0 <base-url>" >&2
    exit 1
fi
BASE_URL="${BASE_URL%/}"

PUBLIC_PATHS=("/" "/kantor" "/panduan-santunan" "/konsultasi" "/konsultasi/lacak" "/dasar-hukum" "/penafian" "/up")
FAILURES=0

check_url() {
    local path="$1"
    local url="${BASE_URL}${path}"
    local headers_file
    headers_file=$(mktemp)
    local code
    code=$(curl -sS -o /dev/null -D "${headers_file}" -w "%{http_code}" "${url}")

    if [ "${code}" != "200" ]; then
        echo "[FAIL] GET ${path} -> HTTP ${code} (harus 200)"
        FAILURES=$((FAILURES + 1))
    else
        echo "[PASS] GET ${path} -> HTTP 200"
    fi

    if [ "${path}" = "/" ]; then
        local hdrs
        hdrs=$(tr -d '\r' < "${headers_file}")
        for required in "X-Content-Type-Options: nosniff" "X-Frame-Options: SAMEORIGIN" "Referrer-Policy: strict-origin-when-cross-origin"; do
            if grep -qi "^${required}[[:space:]]*$" <<< "${hdrs}"; then
                echo "  [PASS] Header ${required}"
            else
                echo "  [FAIL] Header ${required} tidak ditemukan atau nilainya tidak sesuai"
                FAILURES=$((FAILURES + 1))
            fi
        done

        if grep -qi "^X-Robots-Tag:.*noindex" <<< "${hdrs}"; then
            echo "  [PASS] Header X-Robots-Tag noindex aktif"
        else
            echo "  [FAIL] Header X-Robots-Tag noindex tidak ditemukan"
            FAILURES=$((FAILURES + 1))
        fi

        if [[ "${BASE_URL}" == https://* ]]; then
            if grep -qi "^Strict-Transport-Security:" <<< "${hdrs}"; then
                echo "  [PASS] Header Strict-Transport-Security (HSTS) aktif"
            else
                echo "  [FAIL] Header HSTS tidak ditemukan pada HTTPS"
                FAILURES=$((FAILURES + 1))
            fi
        fi
    fi

    rm -f "${headers_file}"
}

for p in "${PUBLIC_PATHS[@]}"; do
    check_url "${p}"
done

# Pastikan /admin tanpa sesi mengarahkan ke halaman login
ADMIN_HEADERS=$(mktemp)
ADMIN_CODE=$(curl -sS -o /dev/null -D "${ADMIN_HEADERS}" -w "%{http_code}" "${BASE_URL}/admin")
ADMIN_LOC=$(grep -i "^Location:" "${ADMIN_HEADERS}" | tr -d '\r' || true)
rm -f "${ADMIN_HEADERS}"

if [[ "${ADMIN_CODE}" == "302" || "${ADMIN_CODE}" == "301" ]] && [[ "${ADMIN_LOC}" == *"/admin/login"* ]]; then
    echo "[PASS] GET /admin -> HTTP ${ADMIN_CODE} redirect ke login"
else
    echo "[FAIL] GET /admin -> HTTP ${ADMIN_CODE} (${ADMIN_LOC})"
    FAILURES=$((FAILURES + 1))
fi

if [ "${FAILURES}" -gt 0 ]; then
    echo "Smoke test GAGAL (${FAILURES} temuan)."
    exit 1
fi
echo "Smoke test LULUS semua pemeriksaan."
