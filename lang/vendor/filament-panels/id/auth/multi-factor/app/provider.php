<?php

return [

    'management_schema' => [

        'actions' => [

            'label' => 'Aplikasi authenticator',

            'below_content' => 'Gunakan aplikasi yang aman untuk membuat kode sementara untuk verifikasi saat login.',

            'messages' => [
                'enabled' => 'Aktif',
                'disabled' => 'Nonaktif',
            ],

        ],

    ],

    'login_form' => [

        'label' => 'Gunakan kode dari aplikasi authenticator Anda',

        'code' => [

            'label' => 'Kode keamanan 6 digit',

            'validation_attribute' => 'kode',

            'actions' => [

                'use_recovery_code' => [
                    'label' => 'Gunakan kode pemulihan darurat',
                ],

            ],

            'messages' => [

                'invalid' => 'Kode yang Anda masukkan tidak valid.',

            ],

        ],

        'recovery_code' => [

            'label' => 'Atau, masukkan kode pemulihan darurat',

            'validation_attribute' => 'kode pemulihan',

            'messages' => [

                'invalid' => 'Kode pemulihan yang Anda masukkan tidak valid.',

            ],

        ],

    ],

];
