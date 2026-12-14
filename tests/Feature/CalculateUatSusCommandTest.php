<?php

use Illuminate\Support\Facades\Artisan;

test('perintah uat:calculate-sus menghitung rumus SUS John Brooke dan metrik tugas secara akurat serta menolak berkas kosong', function (): void {
    // 1. Templat bawaan yang masih kosong harus ditolak agar tidak menghasilkan angka palsu
    $emptyExit = Artisan::call('uat:calculate-sus', [
        'sus_csv' => base_path('docs/uat/templat-jawaban-sus.csv'),
    ]);
    expect($emptyExit)->toBe(1);

    // 2. Uji perhitungan matematis pada berkas CSV sementara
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
            ->and($output)->toContain('75,0% (3 dari 4 skenario tugas tuntas)')
            ->and($output)->toContain('60,0 detik');
    } finally {
        @unlink($susTmp);
        @unlink($taskTmp);
    }
});
