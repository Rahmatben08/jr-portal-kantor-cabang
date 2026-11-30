<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Jadwal Tugas Berkala Konsultasi Santunan (Scheduler)
|--------------------------------------------------------------------------
*/

// 1. Pemeriksaan dan penandaan pelanggaran SLA setiap jam
Schedule::command('consultations:flag-sla')->hourly();

// 2. Penutupan otomatis tiket tidak aktif (> 14 hari) setiap hari tengah malam WIB
Schedule::command('consultations:close-stale')->daily()->timezone('Asia/Jakarta');

// 3. Prosedur anonimisasi data pribadi (> 12 bulan) setiap hari tengah malam WIB
Schedule::command('consultations:anonymize')->daily()->timezone('Asia/Jakarta');
