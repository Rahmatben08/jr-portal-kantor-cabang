<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CalculateUatSusCommand extends Command
{
    /**
     * Signature perintah kalkulasi hasil UAT & kuesioner SUS dari berkas CSV responden nyata.
     *
     * @var string
     */
    protected $signature = 'uat:calculate-sus
                            {sus_csv=docs/uat/templat-jawaban-sus.csv : Path berkas CSV jawaban SUS (respondent_id,q1..q10)}
                            {--tasks= : Path opsional berkas CSV observasi tugas UAT (respondent_id,task_code,completed,duration_seconds,notes)}';

    /**
     * Deskripsi perintah artisan.
     *
     * @var string
     */
    protected $description = 'Menghitung skor System Usability Scale (SUS) John Brooke dan metrik tugas UAT dari berkas CSV responden nyata.';

    /**
     * Menjalankan rekapitulasi skor SUS dan metrik observasi tugas UAT.
     */
    public function handle(): int
    {
        $susPath = (string) $this->argument('sus_csv');
        if (! is_file($susPath)) {
            $this->components->error("Berkas CSV SUS tidak ditemukan: {$susPath}");

            return self::FAILURE;
        }

        $susRows = $this->readCsvRows($susPath);
        if ($susRows === []) {
            $this->components->warn('Berkas CSV SUS masih kosong (belum ada baris jawaban responden nyata).');

            return self::FAILURE;
        }

        $respondentResults = [];
        foreach ($susRows as $index => $row) {
            $lineNo = $index + 2;
            $respondentId = trim((string) ($row['respondent_id'] ?? ''));
            if ($respondentId === '') {
                $this->components->error("Baris {$lineNo}: kolom respondent_id kosong.");

                return self::FAILURE;
            }

            $contributionSum = 0;
            for ($q = 1; $q <= 10; $q++) {
                $raw = trim((string) ($row["q{$q}"] ?? ''));
                if ($raw === '' || ! ctype_digit($raw)) {
                    $this->components->error("Baris {$lineNo} ({$respondentId}): jawaban q{$q} harus berupa bilangan bulat 1 sampai 5.");

                    return self::FAILURE;
                }

                $val = (int) $raw;
                if ($val < 1 || $val > 5) {
                    $this->components->error("Baris {$lineNo} ({$respondentId}): nilai q{$q}={$val} di luar skala Likert 1..5.");

                    return self::FAILURE;
                }

                // Pertanyaan ganjil: nilai - 1; pertanyaan genap: 5 - nilai
                $contributionSum += ($q % 2 === 1) ? ($val - 1) : (5 - $val);
            }

            $score = $contributionSum * 2.5;
            $meta = self::interpretSusScore($score);

            $respondentResults[] = [
                'respondent_id' => $respondentId,
                'contribution' => $contributionSum,
                'score' => number_format($score, 1, ',', '.'),
                'raw_score' => $score,
                'grade' => $meta['grade'],
                'adjective' => $meta['adjective'],
            ];
        }

        $totalRespondents = count($respondentResults);
        $meanSus = array_sum(array_column($respondentResults, 'raw_score')) / $totalRespondents;
        $overallMeta = self::interpretSusScore($meanSus);

        $this->table(
            ['Responden', 'Total Kontribusi', 'Skor SUS', 'Grade', 'Adjective Rating'],
            array_map(static fn (array $r): array => [
                $r['respondent_id'],
                (string) $r['contribution'],
                $r['score'],
                $r['grade'],
                $r['adjective'],
            ], $respondentResults)
        );

        $completionRateText = '[BELUM DIHITUNG: sertakan opsi --tasks=...]';
        $meanDurationText = '[BELUM DIHITUNG: sertakan opsi --tasks=...]';

        $tasksOption = $this->option('tasks');
        if (is_string($tasksOption) && trim($tasksOption) !== '') {
            if (! is_file($tasksOption)) {
                $this->components->error("Berkas CSV observasi tugas tidak ditemukan: {$tasksOption}");

                return self::FAILURE;
            }

            $taskRows = $this->readCsvRows($tasksOption);
            if ($taskRows !== []) {
                $totalTasks = count($taskRows);
                $completedTasks = 0;
                $durations = [];

                foreach ($taskRows as $tIndex => $tRow) {
                    $tLine = $tIndex + 2;
                    $completedRaw = strtolower(trim((string) ($tRow['completed'] ?? '')));
                    if (in_array($completedRaw, ['1', 'true', 'ya', 'lulus', 'berhasil', 'yes'], true)) {
                        $completedTasks++;
                    } elseif (! in_array($completedRaw, ['0', 'false', 'tidak', 'gagal', 'no'], true)) {
                        $this->components->error("Baris tugas {$tLine}: kolom completed harus bernilai 1/0 atau ya/tidak.");

                        return self::FAILURE;
                    }

                    $durationRaw = trim((string) ($tRow['duration_seconds'] ?? ''));
                    if ($durationRaw !== '') {
                        if (! is_numeric($durationRaw) || (float) $durationRaw < 0) {
                            $this->components->error("Baris tugas {$tLine}: duration_seconds harus berupa angka >= 0.");

                            return self::FAILURE;
                        }
                        $durations[] = (float) $durationRaw;
                    }
                }

                $completionRate = ($completedTasks / $totalTasks) * 100;
                $completionRateText = sprintf('%s%% (%d dari %d skenario tugas tuntas)', number_format($completionRate, 1, ',', '.'), $completedTasks, $totalTasks);

                if ($durations !== []) {
                    $meanDuration = array_sum($durations) / count($durations);
                    $meanDurationText = sprintf('%s detik', number_format($meanDuration, 1, ',', '.'));
                }
            }
        }

        $formattedMeanSus = number_format($meanSus, 1, ',', '.');
        $this->newLine();
        $this->line('--- Ringkasan Siap Tempel ke Bab IV (Bagian 4.3) ---');
        $this->line("- Tingkat Keberhasilan Tugas (Completion Rate): {$completionRateText}");
        $this->line("- Rata-rata Waktu Tugas (Mean Time on Task): {$meanDurationText}");
        $this->line("- Rata-rata Skor SUS Keseluruhan (N = {$totalRespondents}): {$formattedMeanSus} / 100");
        $this->line("- Kategori Adjective Rating SUS: {$overallMeta['adjective']} (Grade {$overallMeta['grade']} — {$overallMeta['acceptability']})");

        return self::SUCCESS;
    }

    /**
     * Menginterpretasikan skor SUS berdasarkan kategori Bangor et al. (2008).
     *
     * @return array{acceptability: string, grade: string, adjective: string}
     */
    public static function interpretSusScore(float $score): array
    {
        if ($score >= 80.3) {
            return [
                'acceptability' => 'Acceptable (Dapat Diterima)',
                'grade' => 'A',
                'adjective' => 'Excellent (Luar Biasa)',
            ];
        }

        if ($score >= 68.0) {
            return [
                'acceptability' => 'Acceptable (Dapat Diterima)',
                'grade' => 'B',
                'adjective' => 'Good (Baik)',
            ];
        }

        if ($score >= 51.0) {
            return [
                'acceptability' => 'Marginal (Batas Ragu-ragu)',
                'grade' => 'C',
                'adjective' => 'OK / Fair (Cukup)',
            ];
        }

        return [
            'acceptability' => 'Not Acceptable (Ditolak)',
            'grade' => 'F',
            'adjective' => 'Poor (Buruk)',
        ];
    }

    /**
     * Membaca berkas CSV berheader menjadi array asosiatif.
     *
     * @return list<array<string, string>>
     */
    private function readCsvRows(string $path): array
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            return [];
        }

        $header = fgetcsv($handle);
        if (! is_array($header)) {
            fclose($handle);

            return [];
        }

        $normalizedHeader = array_map(
            static fn (?string $col): string => strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $col))),
            $header
        );

        $rows = [];
        while (($data = fgetcsv($handle)) !== false) {
            if ($data === [null] || array_filter($data, static fn (?string $v): bool => trim((string) $v) !== '') === []) {
                continue;
            }

            $assoc = [];
            foreach ($normalizedHeader as $idx => $key) {
                if ($key !== '') {
                    $assoc[$key] = (string) ($data[$idx] ?? '');
                }
            }
            $rows[] = $assoc;
        }

        fclose($handle);

        return $rows;
    }
}
