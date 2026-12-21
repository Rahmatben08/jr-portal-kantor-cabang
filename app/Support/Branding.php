<?php

namespace App\Support;

final class Branding
{
    /**
     * Mengembalikan konfigurasi branding tervalidasi dengan fallback placeholder otomatis.
     *
     * @return array{
     *     show_official_logo: bool,
     *     logo_url: ?string,
     *     dark_bg_logo_url: ?string,
     *     portal_name: string,
     *     subtitle: string,
     *     official_logo_clause: string
     * }
     */
    public static function resolve(): array
    {
        $logoRelativePath = ltrim((string) config('branding.logo_path', 'images/merek/jasa-raharja-logo.png'), '/');
        $darkBgRelativePath = ltrim((string) config('branding.dark_bg_logo_path', ''), '/');
        $flagEnabled = filter_var(config('branding.show_official_logo', false), FILTER_VALIDATE_BOOLEAN);
        $logoExists = $logoRelativePath !== '' && is_file(self::resolvePublicFilePath($logoRelativePath));
        $darkBgExists = $darkBgRelativePath !== '' && is_file(self::resolvePublicFilePath($darkBgRelativePath));
        $showOfficialLogo = $flagEnabled && $logoExists;

        return [
            'show_official_logo' => $showOfficialLogo,
            'logo_url' => $showOfficialLogo ? asset($logoRelativePath) : null,
            'dark_bg_logo_url' => ($flagEnabled && $darkBgExists) ? asset($darkBgRelativePath) : null,
            'portal_name' => (string) config('branding.portal_name', 'Portal Informasi Kantor Cabang'),
            'subtitle' => (string) config('branding.subtitle', 'Prototipe penelitian, bukan situs resmi PT Jasa Raharja'),
            'official_logo_clause' => (string) config(
                'branding.official_logo_clause',
                'Logo: objek penelitian — logo, nama, dan foto Kantor Pusat digunakan atas izin untuk keperluan penelitian akademik (tugas akhir); situs ini prototipe penelitian, bukan situs resmi PT Jasa Raharja.'
            ),
        ];
    }

    /**
     * Mengembalikan URL dan srcset (400w/800w) untuk foto Kantor Pusat di public/images/merek/foto/,
     * atau null apabila APP_SHOW_OFFICIAL_LOGO=false maupun berkas fisik tidak tersedia.
     *
     * @return array{url: string, srcset: string}|null
     */
    public static function photo(string $name): ?array
    {
        $flagEnabled = filter_var(config('branding.show_official_logo', false), FILTER_VALIDATE_BOOLEAN);
        if (! $flagEnabled) {
            return null;
        }

        $cleanName = trim($name);
        if ($cleanName === '' || preg_match('/^[a-z0-9-]+$/i', $cleanName) !== 1) {
            return null;
        }

        $photoDir = trim((string) config('branding.photo_dir', 'images/merek/foto'), '/');
        $rel400 = "{$photoDir}/{$cleanName}-400.webp";
        $rel800 = "{$photoDir}/{$cleanName}-800.webp";
        $has400 = is_file(self::resolvePublicFilePath($rel400));
        $has800 = is_file(self::resolvePublicFilePath($rel800));

        if (! $has400 && ! $has800) {
            return null;
        }

        $url400 = $has400 ? asset($rel400) : null;
        $url800 = $has800 ? asset($rel800) : null;

        $srcsetParts = [];
        if ($url400 !== null) {
            $srcsetParts[] = "{$url400} 400w";
        }
        if ($url800 !== null) {
            $srcsetParts[] = "{$url800} 800w";
        }

        return [
            'url' => $url400 ?? (string) $url800,
            'srcset' => implode(', ', $srcsetParts),
        ];
    }

    /**
     * Menyelesaikan path fisik berkas aset di direktori public (atau direktori isolasi pada pengujian).
     */
    private static function resolvePublicFilePath(string $relativePath): string
    {
        $customBase = config('branding.public_base_path');
        if (is_string($customBase) && trim($customBase) !== '') {
            return rtrim($customBase, '/\\').DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, ltrim($relativePath, '/\\'));
        }

        return public_path($relativePath);
    }
}
