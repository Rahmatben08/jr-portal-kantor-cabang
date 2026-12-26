# Audit Klaim Laporan vs Kenyataan Kode Aktual (`v1.0.2-sidang`)

- **Tanggal Audit:** 2026-12-26 (audit sebelumnya: `v1.0-sidang` `2026-12-23`, `v1.0.1-sidang` `2026-12-26`)
- **Sumber Naskah yang Diperiksa (Baca-Saja, Tanpa Diubah):**
  1. Draf repositori: `docs/laporan/00-halaman-judul-dan-abstrak.md` s.d. `06-daftar-pustaka.md`
  2. Naskah PDF Bab I–III (`Laporan_Project_Akhir_SII_Bab1_sd_Bab3.pdf`) beserta struktur Tabel/Potongan Kode Bab IV–V

---

## 1. Tabel Klaim vs Kode Aktual (NFR-01 s.d. NFR-05, Tabel, Potongan Kode, & Pemeriksaan Khusus)

| Bagian Laporan | Klaim di Naskah Laporan | Status | Alasan Satu Baris & Kenyataan Kode | Berkas Rujukan |
| :--- | :--- | :--- | :--- | :--- |
| **NFR-01** *(Keamanan Autentikasi & Akses)* | Sesi *remember* 480 menit, 2FA TOTP wajib bagi `super_admin` & `branch_admin` (`EnsureAdminMultiFactorAuthentication`), `Policy` per kantor, lockout PIN 5x / 15 menit, CSRF & honeypot (di draf `docs/laporan/03:125` tertulis `officer` pakai 2FA). | **Perlu direvisi** | Di `production`, 2FA admin dikunci selalu wajib (`AUTH_REQUIRE_ADMIN_MFA=false` diabaikan), `officer` bersifat opsional, dan lockout PIN kini berbasis `tiket + IP` (`5x`) ditambah pengaman per `tiket` (`15x`). | `app/Http/Middleware/EnsureAdminMultiFactorAuthentication.php`, `app/Services/PinService.php`, `config/auth.php` |
| **NFR-02** *(Privasi & Pelindungan Data Pribadi — `PiiGuard`)* | Menolak masukan NIK/KTP/rekening, menyimpan `consent_version` & `consented_at`, mengenkripsi 6 kolom sensitif, serta menganonimkan tiket 12 bulan setelah ditutup (di draf `docs/laporan/01:49` & `04:13,56` tertulis PIN di-hash `SHA-256`). | **Perlu direvisi** | `PiiGuard` menolak `>= 16` digit menempel, NIK berpemisah seragam (`4-4-4-4`/`6-6-4`/`8-8` termasuk digit Unicode), serta nomor rekening **hanya jika berpenanda eksplisit** (`rek`/`rekening`/`norek` + `>= 8` digit); selain itu `pin_hash` memakai `bcrypt` (`Hash::make`), bukan `SHA-256` (`SHA-256` dipakai untuk `email_hash` & `ip_hash`). | `app/Services/PiiGuard.php`, `app/Services/PinService.php`, `app/Actions/Consultation/CreateConsultationAction.php` |
| **NFR-03** *(Kinerja & Skalabilitas Basis Data)* | Cache berbasis tabel `database`, indeks GIN (`search_vector` & `pg_trgm`) pada `offices`, indeks komposit tiket, antrean email asinkron (di draf `docs/laporan/00,03,05` diklaim kueri PostgreSQL `< 0,5 ms`). | **Perlu direvisi** | Arsitektur cache/queue/indeks sesuai, tetapi pencarian direktori `5.000` baris realistis terukur median `122,573 ms` (`palembang`) dan `118,616 ms` (`palmbang`), bukan `< 0,5 ms` (`0,147 ms` hanya kueri agregasi tabel kecil). | `app/Services/OfficeSearch.php`, `docs/evidence/performance/db-query-benchmark-realistic.json` |
| **NFR-04** *(Antarmuka Responsif & Klaim WCAG)* | Mendukung `390 px` & `1280 px`, panel admin `1280 px`, font *Public Sans* lokal, serta klaim *"memenuhi standar WCAG 2.2 Level AA"* (skor lama `98,8/100`). | **Perlu direvisi** | Ubah menjadi *"mengacu pada WCAG 2.2 Level AA"*: 7 halaman publik mencatat `0` pelanggaran `axe-core` dan median Lighthouse Accessibility **`100`** di seluruh 7 halaman publik (mobile & desktop, `/kantor` desktop naik `97 -> 100` pasca-6d), namun halaman admin Ubah Kantor memiliki `4` temuan internal Filament dan uji pembaca layar manual belum dilakukan. | `docs/evidence/axe-summary.md`, `docs/evidence/lighthouse-summary.md`, `app/Providers/Filament/AdminPanelProvider.php` |
| **NFR-05** *(Integritas Regulasi & Pemeliharaan)* | Atribut `needs_verification` & `verified_at` pada regulasi/jam layanan, standar PSR-12 dengan Laravel Pint, bebas galat PHPStan/Larastan, dan teruji otomatis dengan Pest di PostgreSQL. | **Sesuai** | `4` regulasi berbukti visual (`PMK 15/16`, `PP 17/18`) & `27` aturan terverifikasi (`verified_at = 2026-12-20`); `UU 33/34` ditandai netral belum dicocokkan (`needs_verification = true`); `lint` lulus, `analyse` `0` error, dan `246` tes Pest (`2.549` asersi) lulus. | `docs/evidence/regulasi-verifikasi.md`, `database/data/regulations.json`, `phpstan.neon` |
| **Enum `hours_source` (`"unknown"`)** | Tabel 3.1 `FR-01` hanya menyebut lencana status operasional berdasarkan sumber jadwal `official` atau `phone`. | **Perlu direvisi** | Enum `OfficeHoursSource` memiliki 4 nilai (`official`, `google_maps`, `phone`, dan `unknown` -> *"Belum Terkonfirmasi"*), di mana `unknown` dipakai untuk data kantor yang belum terverifikasi/simulasi atau memiliki 0 baris jadwal. | `app/Enums/OfficeHoursSource.php`, `app/Services/BusinessHours.php` |
| **Ambang Retensi `14` Hari & `12` Bulan** | Penutupan otomatis tiket tidak aktif `14` hari dan anonimisasi PII `12` bulan setelah tiket ditutup. | **Sesuai** | `consultations:close-stale` membaca `settings.auto_close_days` (`14`) dan `consultations:anonymize` membaca `settings.anonymize_after_months` (`12`), keduanya dijadwalkan harian pukul `00:00 WIB`. | `app/Console/Commands/CloseStaleConsultationsCommand.php`, `app/Console/Commands/AnonymizeConsultationsCommand.php`, `routes/console.php` |
| **Jam Kerja SLA** | Target respons pertama `1` hari kerja, Senin–Jumat pukul `08.00–17.00 WIB`, melewati `settings.holidays`, dan dijeda saat `waiting_requester`. | **Sesuai** | `SlaService` menghitung tepat jam kerja `08:00–17:00 WIB` (`9` jam/hari), melewati akhir pekan & `settings.holidays`, serta mengurangi `pausedBusinessSeconds` selama status `waiting_requester`. | `app/Services/SlaService.php`, `app/Console/Commands/FlagSlaConsultationsCommand.php` |
| **Subbab 3.2 & Indeks Trigram** | Menyebut *"tiga belas berkas migrasi"* membentuk `18` tabel domain + `users` + `7` tabel infrastruktur, serta indeks `gin_trgm_ops` pada `offices`. | **Perlu direvisi** | Jumlah tabel domain (`18` + `users` + `7` infrastruktur + `migrations` = `27` tabel) sesuai, tetapi jumlah berkas migrasi kini **`14` berkas** karena penambahan fungsi `public.immutable_unaccent(text)` dan 3 indeks GIN fungsional `public.immutable_unaccent(lower(name\|city\|address))` dengan operator `%`. | `database/migrations/2026_12_20_000001_add_functional_trigram_indexes_to_offices_table.php`, `app/Services/OfficeSearch.php` |
| **Tabel 2.2** *(Spesifikasi Teknologi Pendukung)* | Mencantumkan PostgreSQL, Composer (Laravel 13, Filament 5, Livewire 4), Tailwind CSS v4 & Vite, Pest PHP, serta Laravel Pint & PHPStan. | **Sesuai** | Kelima kelompok perkakas dan perannya sesuai dengan dependensi aktual proyek (tambahkan catatan Larastan berjalan pada Level 5 serta `@axe-core/playwright` & Lighthouse untuk audit UI). | `composer.json`, `package.json`, `phpstan.neon` |
| **Tabel 3.1** *(Ringkasan Kebutuhan Fungsional)* | Memetakan `FR-01` s.d. `FR-06` untuk 5 aktor; pada draf `docs/laporan/01:25` masih ada frasa *"menghitung estimasi hak santunan"*. | **Perlu direvisi** | Tabel 3.1 PDF sudah akurat menyebut *"plafon informatif"*, hanya perlu menambah nilai `hours_source = unknown` pada `FR-01`; pada draf `docs/laporan/01:25` ganti *"menghitung estimasi hak santunan"* menjadi *"menampilkan batas maksimal (plafon) santunan beserta syarat berkasnya"*. | `app/Enums/OfficeHoursSource.php`, `resources/views/livewire/claim-guide-wizard.blade.php` |
| **Tabel 3.3** *(Kamus Data & Relasi Entitas)* | Memetakan 7 kelompok tabel (`18` tabel domain + `users`), kunci asing, konstrain `CHECK`, `deleted_at IS NULL`, serta `search_vector` & trigram. | **Perlu direvisi** | Struktur tabel, FK, dan `CHECK` sesuai, namun kolom `offices` pada Tabel 3.3 perlu menyebut indeks trigram fungsional `public.immutable_unaccent(lower(...))` (`gin_trgm_ops`). | `database/migrations/2026_11_20_000001_create_offices_table.php`, `database/migrations/2026_12_20_000001_add_functional_trigram_indexes_to_offices_table.php` |
| **Tabel 4.1** *(Spesifikasi Perangkat Lunak & Lingkungan)* | Di draf `docs/laporan/03:153-154` tertulis `PHP 8.2 LTS` dan `Laravel 11/12`; spesifikasi server produksi belum dipisahkan dari mesin uji lokal. | **Tidak lagi benar** | Proyek memakai `PHP ^8.3` (lokal `8.5.4`), `Laravel v13.44.1`, `Filament v5.12.3`, `Livewire v4.4.10`, `PostgreSQL 18.3`, `Vite 8.3.8`, `Tailwind 4.3.5`, `Pest v4.7.8`, `Larastan v3.15.0`, `Pint v1.32.3`; salin versi eksak dari `docs/evidence/angka-final.md` bagian (a). | `docs/evidence/angka-final.md`, `composer.lock`, `package-lock.json` |
| **Tabel 4.3** *(Hasil Pengujian Otomatis)* | Tertulis angka lama (`108` tes / `627` asersi di Abstrak & Bab V; `190` tes / `2.094` asersi di Bab IV; atau baseline `201` tes / `2.232` asersi) serta menyebut `KS-UAT-*` di Bab IV (`04:76`). | **Tidak lagi benar** | Angka final pembekuan rilis `v1.0.2-sidang` adalah **`39` berkas uji, `246` tes lulus (100%), `2.549` asersi**, dan data demo kini memakai `DemoSeeder` (`12` tiket `KS-YYYYMMDD-XXXX`, tanpa `KS-UAT-*`). | `docs/evidence/angka-final.md`, `database/seeders/DemoSeeder.php` |
| **Tabel 4.4** *(Pengujian Fungsional / Validasi Masukan)* | Sebelumnya menyamakan tes otomatis dengan pengujian black-box manual dan belum memuat kasus NIK Unicode/berpemisah, rekening berpenanda, lockout `tiket + IP`, serta 2FA wajib di `production`. | **Perlu direvisi** | Kini tersedia tabel black-box `20` kasus (`TC-01` s.d. `TC-20`: `18` Lulus, `2` Lulus dengan catatan `TC-03` & `TC-04`) yang memisahkan `skrip Playwright` dan `tes Pest` (`246` tes). | `docs/testing/black-box.csv`, `docs/testing/black-box.md`, `tests/Feature/ConsultationSecurityHardeningTest.php` |
| **Potongan Kode 1–3** | Potongan kode lama di Bab IV belum mencerminkan operator `%` + `public.immutable_unaccent`, penguncian 2FA `production`, dan `PiiGuard` terbaru. | **Tidak lagi benar** | Ganti ketiga potongan kode di Bab IV dengan kode aktual dari `OfficeSearch.php`, `EnsureAdminMultiFactorAuthentication.php`, dan `PiiGuard.php` (disertakan di Bagian 2 dokumen ini). | `app/Services/OfficeSearch.php`, `app/Http/Middleware/EnsureAdminMultiFactorAuthentication.php`, `app/Services/PiiGuard.php` |
| **Daftar Pustaka & Sitasi Regulasi** | Di PDF Bab I–III (hal. 19), PMK 15/2017 dan PMK 16/2017 digabung satu entri dan PP 17/18 Tahun 1965 belum masuk; di draf `docs/laporan/01:11` & `02:21` kedaluwarsa 6 bulan dirujuk ke *"Pasal 10 ayat (2) PP 17/18 1965"*. | **Perlu direvisi** | Pisahkan PMK 15/PMK.010/2017 dan PMK 16/PMK.010/2017 menjadi 2 entri (seperti di `docs/laporan/06-daftar-pustaka.md:5-8`), cantumkan PP 17/1965 & PP 18/1965, dan perbaiki rujukan kedaluwarsa 6 bulan ke **PP 17/1965 Pasal 16 & Pasal 18 ayat (1) huruf a** serta **PP 18/1965 Pasal 18 ayat (1) huruf a**. | `docs/evidence/regulasi-verifikasi.md`, `docs/laporan/06-daftar-pustaka.md` |
| **Saran 1** *(Lampiran Berkas Terenkripsi Fase 2)* | Mengusulkan pengaktifan unggah berkas privat terenkripsi dengan validasi MIME, pemindaian antivirus, dan *presigned URL* pada Fase 2 (`docs/laporan/05:33`). | **Sesuai** | Fitur lampiran berkas memang sengaja tidak diimplementasikan pada Fase 1 demi minimisasi risiko data pribadi pada prototipe akademik. | `docs/laporan/05-bab-5-kesimpulan-dan-saran.md` |
| **Saran 2** *(Integrasi IRSMS Korlantas & Dukcapil)* | Mengusulkan integrasi API eksternal IRSMS Korlantas Polri untuk sinkronisasi laporan polisi (`docs/laporan/05:34`). | **Sesuai** | Prototipe saat ini berdiri mandiri tanpa koneksi API ke jaringan internal Jasa Raharja maupun Korlantas Polri. | `docs/laporan/05-bab-5-kesimpulan-dan-saran.md` |
| **Saran 3** *(Integrasi WhatsApp Official API)* | Mengusulkan kanal notifikasi WhatsApp Business API selain notifikasi email antrean (`docs/laporan/05:35`). | **Sesuai** | Saat ini notifikasi tiket hanya menggunakan kanal email asinkron (`ShouldQueue`) bebas PIN dan bebas isi pertanyaan. | `app/Notifications/ConsultationCreatedRequesterNotification.php` |
| **Saran 4 (dan 5)** *(PWA Semi-Luring, Uji Beban VPS Produksi, & Pelaksanaan UAT Responden Riil)* | Mengusulkan PWA *offline-first* (`05:36`) dan pelaksanaan sesi UAT bersama responden riil (`05:37`). | **Perlu direvisi** | Pertahankan saran pelaksanaan UAT responden riil (karena skor SUS lapangan belum diambil) dan tambahkan saran pelaksanaan uji beban pada infrastruktur VPS Nginx + PHP-FPM produksi serta audit pembaca layar manual. | `docs/laporan/05-bab-5-kesimpulan-dan-saran.md`, `docs/deploy/RUNBOOK-UJI-SERVER.md` |

---

## 2. Tiga Potongan Kode Versi Terbaru (Disalin dari Kode Aktual)

### Potongan Kode 1 — Pencarian Direktori Toleran Salah Ketik (`tsvector` & Indeks GIN Trigram Fungsional)
- **Berkas:** `app/Services/OfficeSearch.php` (baris `41–61`)

```php
        // Pencarian Teks Penuh & Toleran Salah Ketik (PostgreSQL tsvector & pg_trgm dengan indeks fungsional)
        if (! empty($keyword)) {
            $cleanKeyword = trim($keyword);
            $normalizedKeyword = mb_strtolower($cleanKeyword);

            $query->where(function (Builder $q) use ($cleanKeyword, $normalizedKeyword): void {
                $q->whereRaw("search_vector @@ plainto_tsquery('indonesian', public.immutable_unaccent(?))", [$cleanKeyword])
                    ->orWhereRaw('public.immutable_unaccent(lower(name)) % public.immutable_unaccent(?)', [$normalizedKeyword])
                    ->orWhereRaw('public.immutable_unaccent(lower(city)) % public.immutable_unaccent(?)', [$normalizedKeyword])
                    ->orWhereRaw('public.immutable_unaccent(lower(address)) % public.immutable_unaccent(?)', [$normalizedKeyword]);
            });

            // Urutkan berdasarkan kemiripan terbaik
            $query->orderByRaw("
                ts_rank(search_vector, plainto_tsquery('indonesian', public.immutable_unaccent(?))) DESC,
                greatest(
                    similarity(public.immutable_unaccent(lower(name)), public.immutable_unaccent(?)),
                    similarity(public.immutable_unaccent(lower(city)), public.immutable_unaccent(?))
                ) DESC
            ", [$cleanKeyword, $normalizedKeyword, $normalizedKeyword]);
        }
```

### Potongan Kode 2 — Penegakan Kewajiban 2FA Admin di Lingkungan Produksi
- **Berkas:** `app/Http/Middleware/EnsureAdminMultiFactorAuthentication.php` (baris `13–54`)

```php
    public function handle(Request $request, Closure $next): mixed
    {
        $user = Filament::auth()->user() ?? $request->user();

        if (! ($user instanceof User) || ! $user->is_active) {
            return $next($request);
        }

        if (! self::shouldEnforceForCurrentEnvironment()) {
            return $next($request);
        }

        if (! $user->requiresMultiFactorAuthentication()) {
            return $next($request);
        }

        if (MultiFactorChallenge::make()->hasEnabledProviders($user)) {
            return $next($request);
        }

        $setupUrl = Filament::getSetUpRequiredMultiFactorAuthenticationUrl();

        if (blank($setupUrl)) {
            abort(403, 'Autentikasi dua faktor (2FA) wajib diaktifkan sebelum mengakses panel admin.');
        }

        return redirect()->guest($setupUrl);
    }

    /**
     * Menentukan apakah kewajiban 2FA admin aktif pada lingkungan saat ini.
     * AUTH_REQUIRE_ADMIN_MFA=false hanya dihormati di local dan testing;
     * di luar keduanya (termasuk production/staging), 2FA admin selalu wajib.
     */
    public static function shouldEnforceForCurrentEnvironment(): bool
    {
        if (! app()->environment(['local', 'testing'])) {
            return true;
        }

        return (bool) config('auth.require_admin_mfa', true);
    }
```

### Potongan Kode 3 — Normalisasi & Penolakan NIK / Rekening Berpenanda (`PiiGuard`)
- **Berkas:** `app/Services/PiiGuard.php` (baris `30–54`)

```php
    public function containsSensitiveIdentifier(?string $text): bool
    {
        if ($text === null || trim($text) === '') {
            return false;
        }

        $normalized = $this->normalize($text);

        // 1. Urutan 16 digit ke atas yang menempel tanpa pemisah (termasuk salah ketik NIK)
        if (preg_match('/(?<!\d)\d{16,}(?!\d)/u', $normalized) === 1) {
            return true;
        }

        // 2. NIK berpemisah seragam (spasi, titik, atau tanda hubung) pada pola kelompok 4-4-4-4, 6-6-4, atau 8-8
        if (preg_match('/(?<!\d)(?:\d{4}(?<sep>[ .-])\d{4}\k<sep>\d{4}\k<sep>\d{4}|\d{6}(?<sep2>[ .-])\d{6}\k<sep2>\d{4}|\d{8}(?<sep3>[ .-])\d{8})(?!\d)/u', $normalized) === 1) {
            return true;
        }

        // 3. Nomor rekening hanya jika diawali penanda eksplisit diikuti 8+ digit
        if (preg_match('/\b(?:no\.?\s*rek(?:ening)?|norek|rekening|rek\.?)\b[\s:.\-#]*\d(?:[ .-]\d|\d){7,}/iu', $normalized) === 1) {
            return true;
        }

        return false;
    }
```
