<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identitas Portal & Kendali Logo Objek Penelitian
    |--------------------------------------------------------------------------
    |
    | Logo resmi objek penelitian hanya ditampilkan apabila
    | APP_SHOW_OFFICIAL_LOGO bernilai true DAN berkas logo tersedia di folder
    | lokal yang diabaikan oleh .gitignore (public/images/merek/). Apabila
    | flag bernilai false atau berkas tidak tersedia, komponen otomatis
    | menggunakan emblem placeholder netral.
    |
    */

    'show_official_logo' => filter_var(env('APP_SHOW_OFFICIAL_LOGO', false), FILTER_VALIDATE_BOOLEAN),

    'portal_name' => env('BRANDING_PORTAL_NAME', 'Portal Informasi Kantor Cabang'),

    'subtitle' => env('BRANDING_SUBTITLE', 'Prototipe penelitian, bukan situs resmi PT Jasa Raharja'),

    'logo_path' => env('BRANDING_LOGO_PATH', 'images/merek/jasa-raharja-logo.png'),

    'official_logo_clause' => 'Logo: objek penelitian',

];
