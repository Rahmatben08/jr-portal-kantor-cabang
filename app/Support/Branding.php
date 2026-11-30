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
     *     portal_name: string,
     *     subtitle: string,
     *     official_logo_clause: string
     * }
     */
    public static function resolve(): array
    {
        $logoRelativePath = ltrim((string) config('branding.logo_path', 'images/merek/jasa-raharja-logo.png'), '/');
        $flagEnabled = filter_var(config('branding.show_official_logo', false), FILTER_VALIDATE_BOOLEAN);
        $logoExists = $logoRelativePath !== '' && file_exists(public_path($logoRelativePath));
        $showOfficialLogo = $flagEnabled && $logoExists;

        return [
            'show_official_logo' => $showOfficialLogo,
            'logo_url' => $showOfficialLogo ? asset($logoRelativePath) : null,
            'portal_name' => (string) config('branding.portal_name', 'Portal Informasi Kantor Cabang'),
            'subtitle' => (string) config('branding.subtitle', 'Prototipe penelitian, bukan situs resmi PT Jasa Raharja'),
            'official_logo_clause' => (string) config('branding.official_logo_clause', 'Logo: objek penelitian'),
        ];
    }
}
