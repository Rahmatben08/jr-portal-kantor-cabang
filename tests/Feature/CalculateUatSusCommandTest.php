<?php

use Illuminate\Support\Facades\Artisan;

test('perintah uat:calculate-sus menghitung rumus SUS John Brooke dan metrik tugas secara akurat serta menolak berkas kosong', function (): void {
    // 1. Templat bawaan yang masih kosong harus ditolak agar tidak menghasilkan angka palsu
    $emptyExit = Artisan::call('uat:calculate-sus', [
        'sus_csv' => base_path('docs/uat/templat-jawaban-sus.csv'),
    ]);
    expect($emptyExit)->toBe(1);

    // 2. Uji perhitungan matematis pada berkas CSV sementara (nilai lama 1/0 tetap diterima)
    $susTmp = tempnam(sys_get_temp_dir(), 'sus_test_');
    $taskTmp = tempnam(sys_get_temp_dir(), 'task_test_');

    file_put_contents($susTmp, implode("\n", [
        'respondent_id,q1,q2,q3,q4,q5,q6,q7,q8,q9,q10',
        'R-UJI-01,5,1,5,1,5,1,5,1,5,1', // skor 100,0
        'R-UJI-02,4,2,4,2,4,2,4,2,4,2', // skor 75,0
    ]));

    file_put_contents($taskTmp, implode("\n", [
        'respondent_id,task_code,completed,duration_seconds,notes',
        'R-UJI-01,T1,1,40,Lancar',
        'R-UJI-01,T2,1,60,Lancar',
        'R-UJI-02,T1,1,50,Lancar',
        'R-UJI-02,T2,0,90,Perlu bantuan',
    ]));

    try {
        $exitCode = Artisan::call('uat:calculate-sus', [
            'sus_csv' => $susTmp,
            '--tasks' => $taskTmp,
        ]);
        $output = Artisan::output();

        expect($exitCode)->toBe(0)
            ->and($output)->toContain('87,5 / 100')
            ->and($output)->toContain('Excellent (Luar Biasa)')
            ->and($output)->toContain('75,0% (3 dari 4 skenario tugas tuntas')
            ->and($output)->toContain('60,0 detik');
    } finally {
        @unlink($susTmp);
        @unlink($taskTmp);
    }
});

test('perintah uat:calculate-sus menerima status S/SB/G tanpa membedakan huruf besar/kecil serta menghitung agregasi per tugas dan responden unik', function (): void {
    $susTmp = tempnam(sys_get_temp_dir(), 'sus_ssbg_');
    $taskTmp = tempnam(sys_get_temp_dir(), 'task_ssbg_');

    file_put_contents($susTmp, implode("\n", [
        'respondent_id,q1,q2,q3,q4,q5,q6,q7,q8,q9,q10',
        'R01,5,1,5,1,5,1,5,1,5,1', // 100,0
        'R02,4,2,4,2,4,2,4,2,4,2', // 75,0
        'R03,3,3,3,3,3,3,3,3,3,3', // 50,0
    ]));

    file_put_contents($taskTmp, implode("\n", [
        'respondent_id,task_code,completed,duration_seconds,notes',
        'U01,SCN-01,S,40,Mandiri',
        'U02,SCN-01,s,60,Mandiri huruf kecil',
        'U01,SCN-02,SB,100,Dengan bantuan',
        'U02,SCN-02,G,200,Gagal',
        'U03,SCN-02,sb,150,Dengan bantuan huruf kecil',
    ]));

    try {
        $exitCode = Artisan::call('uat:calculate-sus', [
            'sus_csv' => $susTmp,
            '--tasks' => $taskTmp,
        ]);
        $output = Artisan::output();

        // SUS: rata-rata 75,0; median 75,0; terendah 50,0 (R03); tertinggi 100,0 (R01)
        // Tugas: 3 responden unik (U01, U02, U03), 5 percobaan (S=2, SB=2, G=1)
        // Mandiri: 2/5 = 40,0%; Termasuk bantuan: 4/5 = 80,0%; Rata-rata waktu: (40+60+100+200+150)/5 = 110,0 detik
        // Per tugas: SCN-01 (2 percobaan, S=2, SB=0, G=0, 100,0%, 100,0%, 50,0 detik)
        //            SCN-02 (3 percobaan, S=0, SB=2, G=1, 0,0%, 66,7%, 150,0 detik)
        expect($exitCode)->toBe(0)
            ->and($output)->toContain('Median: 75,0')
            ->and($output)->toContain('Terendah: 50,0 (R03)')
            ->and($output)->toContain('Tertinggi: 100,0 (R01)')
            ->and($output)->toContain('SCN-01')
            ->and($output)->toContain('50,0')
            ->and($output)->toContain('SCN-02')
            ->and($output)->toContain('66,7%')
            ->and($output)->toContain('150,0')
            ->and($output)->toContain('3 responden unik, 5 percobaan (S=2, SB=2, G=1)')
            ->and($output)->toContain('Keberhasilan mandiri: 40,0% (2/5)')
            ->and($output)->toContain('Keberhasilan termasuk bantuan: 80,0% (4/5)')
            ->and($output)->toContain('110,0 detik')
            ->and($output)->toContain('--- Ringkasan Siap Tempel ke Bab IV (Bagian 4.3) ---');
    } finally {
        @unlink($susTmp);
        @unlink($taskTmp);
    }
});

test('perintah uat:calculate-sus tetap menerima seluruh variasi nilai lama pada kolom completed', function (): void {
    $susTmp = tempnam(sys_get_temp_dir(), 'sus_legacy_');
    $taskTmp = tempnam(sys_get_temp_dir(), 'task_legacy_');

    file_put_contents($susTmp, implode("\n", [
        'respondent_id,q1,q2,q3,q4,q5,q6,q7,q8,q9,q10',
        'R01,4,2,4,2,4,2,4,2,4,2',
    ]));

    file_put_contents($taskTmp, implode("\n", [
        'respondent_id,task_code,completed,duration_seconds,notes',
        'U01,T1,1,30,Satu',
        'U01,T1,true,30,True',
        'U01,T1,ya,30,Ya',
        'U01,T1,lulus,30,Lulus',
        'U01,T1,berhasil,30,Berhasil',
        'U01,T1,yes,30,Yes',
        'U02,T2,0,50,Nol',
        'U02,T2,false,50,False',
        'U02,T2,tidak,50,Tidak',
        'U02,T2,gagal,50,Gagal',
        'U02,T2,no,50,No',
    ]));

    try {
        $exitCode = Artisan::call('uat:calculate-sus', [
            'sus_csv' => $susTmp,
            '--tasks' => $taskTmp,
        ]);
        $output = Artisan::output();

        // 6 sukses (dihitung S) dan 5 gagal (dihitung G) dari 11 percobaan
        expect($exitCode)->toBe(0)
            ->and($output)->toContain('2 responden unik, 11 percobaan (S=6, SB=0, G=5)')
            ->and($output)->toContain('Keberhasilan mandiri: 54,5% (6/11)')
            ->and($output)->toContain('Keberhasilan termasuk bantuan: 54,5% (6/11)');
    } finally {
        @unlink($susTmp);
        @unlink($taskTmp);
    }
});

test('perintah uat:calculate-sus menolak nilai completed yang tidak dikenal dan menyebutkan nomor baris', function (): void {
    $susTmp = tempnam(sys_get_temp_dir(), 'sus_invalid_');
    $taskTmp = tempnam(sys_get_temp_dir(), 'task_invalid_');

    file_put_contents($susTmp, implode("\n", [
        'respondent_id,q1,q2,q3,q4,q5,q6,q7,q8,q9,q10',
        'R01,4,2,4,2,4,2,4,2,4,2',
    ]));

    file_put_contents($taskTmp, implode("\n", [
        'respondent_id,task_code,completed,duration_seconds,notes',
        'U01,SCN-01,S,45,Baris 2 valid',
        'U01,SCN-02,SB,60,Baris 3 valid',
        'U01,SCN-03,RAGU,90,Baris 4 tidak valid',
    ]));

    try {
        $exitCode = Artisan::call('uat:calculate-sus', [
            'sus_csv' => $susTmp,
            '--tasks' => $taskTmp,
        ]);
        $output = Artisan::output();

        expect($exitCode)->toBe(1)
            ->and($output)->toContain('Baris tugas 4');
    } finally {
        @unlink($susTmp);
        @unlink($taskTmp);
    }
});

test('perintah uat:calculate-sus menampilkan peringatan data simulasi dan menahan blok Bab IV jika ada kolom Penanda DATA SIMULASI atau berada di folder dummy', function (): void {
    // 1. Deteksi via kolom Penanda "DATA SIMULASI"
    $susMarkerTmp = tempnam(sys_get_temp_dir(), 'sus_sim_');
    file_put_contents($susMarkerTmp, implode("\n", [
        'respondent_id,q1,q2,q3,q4,q5,q6,q7,q8,q9,q10,Penanda',
        'R01,4,2,4,2,4,2,4,2,4,2,DATA SIMULASI - bukan hasil pengujian nyata',
    ]));

    // 2. Deteksi via path folder dummy (tanpa kolom Penanda)
    $dummyDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'uat_test_'.uniqid().DIRECTORY_SEPARATOR.'dummy';
    mkdir($dummyDir, 0777, true);
    $susDummyPath = $dummyDir.DIRECTORY_SEPARATOR.'sample-sus.csv';
    file_put_contents($susDummyPath, implode("\n", [
        'respondent_id,q1,q2,q3,q4,q5,q6,q7,q8,q9,q10',
        'R01,4,2,4,2,4,2,4,2,4,2',
    ]));

    try {
        $exitMarker = Artisan::call('uat:calculate-sus', [
            'sus_csv' => $susMarkerTmp,
        ]);
        $outputMarker = Artisan::output();

        expect($exitMarker)->toBe(0)
            ->and($outputMarker)->toContain('DATA SIMULASI - jangan ditempel ke laporan')
            ->and($outputMarker)->toContain('[DATA SIMULASI: ringkasan tidak dibuat]')
            ->and($outputMarker)->not->toContain('Ringkasan Siap Tempel ke Bab IV');

        $exitPath = Artisan::call('uat:calculate-sus', [
            'sus_csv' => $susDummyPath,
        ]);
        $outputPath = Artisan::output();

        expect($exitPath)->toBe(0)
            ->and($outputPath)->toContain('DATA SIMULASI - jangan ditempel ke laporan')
            ->and($outputPath)->toContain('[DATA SIMULASI: ringkasan tidak dibuat]')
            ->and($outputPath)->not->toContain('Ringkasan Siap Tempel ke Bab IV');
    } finally {
        @unlink($susMarkerTmp);
        @unlink($susDummyPath);
        @rmdir($dummyDir);
        @rmdir(dirname($dummyDir));
    }
});
