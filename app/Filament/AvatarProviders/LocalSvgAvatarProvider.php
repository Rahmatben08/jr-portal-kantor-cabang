<?php

namespace App\Filament\AvatarProviders;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

class LocalSvgAvatarProvider implements AvatarProvider
{
    /**
     * Menghasilkan avatar SVG data URI lokal berisi inisial pengguna (tanpa request jaringan pihak ketiga).
     */
    public function get(Model|Authenticatable $record): string
    {
        $rawName = trim(Filament::getNameForDefaultAvatar($record));

        $parts = preg_split('/\s+/u', $rawName) ?: [];
        $initials = '';

        foreach ($parts as $segment) {
            $letters = preg_replace('/^[^\p{L}\p{N}]+/u', '', $segment) ?? '';
            if ($letters !== '') {
                $initials .= mb_strtoupper(mb_substr($letters, 0, 1));
            }

            if (mb_strlen($initials) >= 2) {
                break;
            }
        }

        if ($initials === '') {
            $initials = 'U';
        }

        $safeInitials = htmlspecialchars($initials, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="64" height="64">'
            .'<rect width="64" height="64" rx="32" fill="#0B4F8A"/>'
            .'<text x="50%" y="52%" dominant-baseline="central" text-anchor="middle" '
            .'fill="#FFFFFF" font-family="Public Sans, system-ui, sans-serif" '
            .'font-size="24" font-weight="700">'.$safeInitials.'</text>'
            .'</svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
