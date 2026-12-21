# Panduan Cadangan Demo via Cloudflare Tunnel (`cloudflared`)

Dokumen ini digunakan sebagai opsi cadangan demo sementara apabila VPS belum tersedia. **Peringatan:** selama demo berlangsung melalui tunnel dari mesin lokal, laptop/PC pengembang harus tetap menyala dan terhubung ke internet.

## 1. Perbedaan Quick Tunnel vs Named Tunnel
- **Quick Tunnel (`cloudflared tunnel --url http://127.0.0.1:8000`):** Tidak memerlukan domain, URL acak `*.trycloudflare.com` berubah setiap kali dijalankan ulang. Cocok untuk demo singkat sekali pakai.
- **Named Tunnel:** Menggunakan domain/subdomain tetap melalui akun Cloudflare (`cloudflared tunnel run <nama>`). Cocok bila penguji UAT membutuhkan tautan stabil selama beberapa hari.

## 2. Pengaturan `.env` Saat Menggunakan Cloudflare Tunnel
Karena `cloudflared` berjalan di mesin yang sama dan meneruskan lalu lintas HTTPS ke server lokal HTTP:
1. `TRUSTED_PROXIES=127.0.0.1` — Wajib agar Laravel membaca IP klien asli dari header `X-Forwarded-For` dan `X-Forwarded-Proto=https` dari `cloudflared` lokal.
2. `APP_URL=https://<subdomain-tunnel>` — Sesuaikan dengan URL HTTPS yang diberikan Cloudflare Tunnel.
3. `SESSION_SECURE_COOKIE=true` — Aman disetel `true` karena pengguna mengakses lewat HTTPS Cloudflare, meskipun server lokal di belakang `cloudflared` berjalan di `http://127.0.0.1:8000`.
4. `APP_ENV=production` dan `APP_DEBUG=false` — Pastikan mode demo tetap mengaktifkan 2FA admin dan header keamanan.
