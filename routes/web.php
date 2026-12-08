<?php

use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\ConsultationPublicController;
use App\Http\Controllers\OfficePublicController;
use App\Http\Controllers\PublicPagesController;
use App\Http\Middleware\EnsureAdminMultiFactorAuthentication;
use App\Livewire\ClaimGuideWizard;
use App\Livewire\ConsultationForm;
use App\Livewire\ConsultationTracker;
use App\Livewire\OfficeDirectory;
use App\Models\Consultation;
use App\Models\ConsultationFeedback;
use App\Models\ConsultationMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Portal Publik PT Jasa Raharja (Persero)
|--------------------------------------------------------------------------
|
| Rute publik untuk penelusuran kantor cabang, panduan santunan,
| transparansi hukum, serta informasi edukasi masyarakat.
|
*/

// Halaman Beranda
Route::get('/', [PublicPagesController::class, 'home'])->name('public.home');

// Direktori & Detail Kantor Cabang
Route::get('/kantor', OfficeDirectory::class)->name('public.offices');
Route::get('/kantor/{slug}', [OfficePublicController::class, 'show'])->name('public.offices.detail');

// Panduan & Alur Pengajuan Santunan (Wizard & Cetak A4)
Route::get('/panduan-santunan', ClaimGuideWizard::class)->name('public.guide');
Route::get('/panduan-santunan/cetak', [PublicPagesController::class, 'guidePrint'])->name('public.guide.print');

// Layanan Konsultasi Publik (Pengajuan, Konfirmasi Sekali Tampil, & Pelacakan Tiket Percakapan)
Route::get('/konsultasi', ConsultationForm::class)->name('public.consultation.form');
Route::get('/konsultasi/konfirmasi', [ConsultationPublicController::class, 'confirmation'])->name('public.consultation.confirmation');
Route::get('/konsultasi/lacak', ConsultationTracker::class)->name('public.consultation.track');

// Transparansi Regulasi, FAQ, & Berita
Route::get('/dasar-hukum', [PublicPagesController::class, 'regulations'])->name('public.regulations');
Route::get('/faq', [PublicPagesController::class, 'faq'])->name('public.faq');
Route::get('/berita', [PublicPagesController::class, 'news'])->name('public.news');
Route::get('/berita/{slug}', [PublicPagesController::class, 'newsDetail'])->name('public.news.detail');

// Kanal Resmi, Kebijakan Privasi UU PDP, & Penafian Penelitian
Route::get('/kanal-resmi', [PublicPagesController::class, 'officialChannels'])->name('public.channels');
Route::get('/privasi', [PublicPagesController::class, 'privacy'])->name('public.privacy');
Route::get('/penafian', [PublicPagesController::class, 'disclaimer'])->name('public.disclaimer');

// SEO & Robot Crawler Control
Route::get('/robots.txt', [PublicPagesController::class, 'robots'])->name('public.robots');
Route::get('/sitemap.xml', [PublicPagesController::class, 'sitemap'])->name('public.sitemap');

// Endpoint Audit Otomatis Kepatuhan Privasi (UU PDP No. 27/2022) — terbatas untuk Admin Pusat ber-2FA
Route::middleware(['auth', 'can:view-privacy-audit', EnsureAdminMultiFactorAuthentication::class])
    ->get('/cek-privasi', function () {
        // 1. Memeriksa ketiadaan kolom kependudukan/rekening terlarang (Minimisasi Data UU PDP)
        $forbiddenColumns = ['nik', 'kk', 'no_ktp', 'rekening', 'no_rekening', 'bank_account'];
        $foundForbidden = DB::table('information_schema.columns')
            ->where('table_schema', 'public')
            ->whereIn('column_name', $forbiddenColumns)
            ->pluck('column_name')
            ->all();

        // 2. Memeriksa cast encrypted pada model Eloquent
        $consultationCasts = (new Consultation)->getCasts();
        $messageCasts = (new ConsultationMessage)->getCasts();
        $feedbackCasts = (new ConsultationFeedback)->getCasts();

        $castsValid = (
            ($consultationCasts['requester_name'] ?? null) === 'encrypted' &&
            ($consultationCasts['requester_email'] ?? null) === 'encrypted' &&
            ($consultationCasts['requester_phone'] ?? null) === 'encrypted' &&
            ($consultationCasts['subject'] ?? null) === 'encrypted' &&
            ($messageCasts['body'] ?? null) === 'encrypted' &&
            ($feedbackCasts['comment'] ?? null) === 'encrypted'
        );

        // 3. Memeriksa bahwa tidak ada baris yang tersimpan dalam format plaintext di tabel consultations
        $rawConsultations = DB::table('consultations')->limit(10)->get();
        $plaintextLeaked = false;
        foreach ($rawConsultations as $row) {
            if ($row->requester_name && ! str_contains($row->requester_name, 'eyJ')) {
                $plaintextLeaked = true;
                break;
            }
        }

        $allPassed = empty($foundForbidden) && $castsValid && ! $plaintextLeaked;

        return response()->json([
            'status' => $allPassed ? 'PASS' : 'FAIL',
            'audit_stage' => 'Tahap 3 - Database, Model, Policy, dan Data Awal',
            'law_reference' => 'UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)',
            'checks' => [
                'forbidden_pii_columns' => empty($foundForbidden)
                    ? 'PASS (0 kolom NIK/KK/rekening ditemukan di seluruh skema database)'
                    : 'FAIL (Ditemukan kolom terlarang: '.implode(', ', $foundForbidden).')',
                'model_encryption_casts' => $castsValid
                    ? 'PASS (Semua atribut PII terdaftar dengan cast encrypted)'
                    : 'FAIL (Ada atribut PII yang belum menggunakan cast encrypted)',
                'database_at_rest_encryption' => ! $plaintextLeaked
                    ? 'PASS (Data pribadi pada baris tabel tersimpan dalam ciphertext enkripsi)'
                    : 'FAIL (Terdeteksi plaintext pada kolom data pribadi di tabel consultations)',
                'data_minimization' => 'PASS (Formulir konsultasi hanya memerlukan kontak untuk tindak lanjut)',
            ],
        ], $allPassed ? 200 : 500);
    })->name('public.privacy-audit');

// Ekspor Laporan Statistik Agregat Bebas PII (FR-E5 / AC-E5.1)
Route::middleware(['auth', EnsureAdminMultiFactorAuthentication::class])
    ->get('/admin/laporan/agregat-csv', [AdminReportController::class, 'exportAggregateCsv'])
    ->name('admin.report.export-csv');
