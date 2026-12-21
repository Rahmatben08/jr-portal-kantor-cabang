<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identitas Portal & Kendali Logo Objek Penelitian
    |--------------------------------------------------------------------------
    |
    | Logo resmi dan foto Kantor Pusat objek penelitian hanya ditampilkan
    | apabila APP_SHOW_OFFICIAL_LOGO bernilai true DAN berkas tersedia di folder
    | lokal yang diabaikan oleh .gitignore (public/images/merek/). Apabila
    | flag bernilai false atau berkas tidak tersedia, komponen otomatis
    | menggunakan emblem/ilustrasi placeholder netral.
    |
    */

    'show_official_logo' => filter_var(env('APP_SHOW_OFFICIAL_LOGO', false), FILTER_VALIDATE_BOOLEAN),

    'portal_name' => env('BRANDING_PORTAL_NAME', 'Portal Informasi Kantor Cabang'),

    'subtitle' => env('BRANDING_SUBTITLE', 'Prototipe penelitian, bukan situs resmi PT Jasa Raharja'),

    'logo_path' => env('BRANDING_LOGO_PATH', 'images/merek/jasa-raharja-logo.png'),

    'dark_bg_logo_path' => env('BRANDING_DARK_BG_LOGO_PATH'),

    'photo_dir' => env('BRANDING_PHOTO_DIR', 'images/merek/foto'),

    'public_base_path' => null,

    'official_logo_clause' => 'Logo: objek penelitian — logo, nama, dan foto Kantor Pusat digunakan atas izin untuk keperluan penelitian akademik (tugas akhir); situs ini prototipe penelitian, bukan situs resmi PT Jasa Raharja.',

];
