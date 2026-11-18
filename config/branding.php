<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mode Merek (Branding Mode)
    |--------------------------------------------------------------------------
    |
    | Pilihan: "placeholder" (Mode A) atau "official" (Mode B).
    | Pada Mode B, logo resmi dari assets-mentah/merek/ hanya ditampilkan bila
    | berkas logo dan berkas pencatatan sumber (sumber.md) keduanya tersedia
    | dan tidak kosong. Bila tidak tersedia, tampilan otomatis kembali ke
    | placeholder netral.
    |
    */

    'mode' => env('BRANDING_MODE', 'official'),

    'logo_path' => env('BRANDING_LOGO_PATH', 'assets-mentah/merek/logo-jasaraharja.png'),

    'source_manifest' => env('BRANDING_SOURCE_MANIFEST', 'assets-mentah/merek/sumber.md'),

    'prototype_label' => 'Prototipe penelitian',

    'official_disclaimer' => 'Portal ini merupakan prototipe penelitian akademik dan bukan situs atau kanal klaim resmi PT Jasa Raharja.',

];
