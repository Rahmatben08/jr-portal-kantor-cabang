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

        $tasksOption = $this->option('tasks');
        $hasTasksOption = is_string($tasksOption) && trim($tasksOption) !== '';
        $taskRows = [];

        if ($hasTasksOption) {
            if (! is_file($tasksOption)) {
                $this->components->error("Berkas CSV observasi tugas tidak ditemukan: {$tasksOption}");

                return self::FAILURE;
            }

            $taskRows = $this->readCsvRows($tasksOption);
        }

        $isSimulation = $this->isDummyPath($susPath)
            || $this->hasSimulationMarker($susRows)
            || ($hasTasksOption && ($this->isDummyPath((string) $tasksOption) || $this->hasSimulationMarker($taskRows)));

        if ($isSimulation) {
            $this->components->error('DATA SIMULASI - jangan ditempel ke laporan');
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
        $rawScores = array_column($respondentResults, 'raw_score');
        $meanSus = array_sum($rawScores) / $totalRespondents;
        $overallMeta = self::interpretSusScore($meanSus);

        $sortedScores = $rawScores;
        sort($sortedScores);
        $midIndex = intdiv($totalRespondents, 2);
        $medianSus = ($totalRespondents % 2 === 0)
            ? (($sortedScores[$midIndex - 1] + $sortedScores[$midIndex]) / 2.0)
            : $sortedScores[$midIndex];

        $minRespondent = $respondentResults[0];
        $maxRespondent = $respondentResults[0];
        foreach ($respondentResults as $res) {
            if ($res['raw_score'] < $minRespondent['raw_score']) {
                $minRespondent = $res;
            }
            if ($res['raw_score'] > $maxRespondent['raw_score']) {
                $maxRespondent = $res;
            }
        }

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

        $formattedMeanSus = number_format($meanSus, 1, ',', '.');
        $formattedMedianSus = number_format($medianSus, 1, ',', '.');

        $this->line(sprintf(
            'Ringkasan SUS (N = %d): Rata-rata %s | Median: %s | Terendah: %s (%s) | Tertinggi: %s (%s)',
            $totalRespondents,
            $formattedMeanSus,
            $formattedMedianSus,
            $minRespondent['score'],
            $minRespondent['respondent_id'],
            $maxRespondent['score'],
            $maxRespondent['respondent_id']
        ));

        $completionRateText = '[BELUM DIHITUNG: sertakan opsi --tasks=...]';
        $meanDurationText = '[BELUM DIHITUNG: sertakan opsi --tasks=...]';

        if ($hasTasksOption && $taskRows !== []) {
            $totalTasks = count($taskRows);
            $sCount = 0;
            $sbCount = 0;
            $gCount = 0;
            $durations = [];
            $uniqueTaskRespondents = [];
            /** @var array<string, array{task_code: string, attempts: int, s: int, sb: int, g: int, durations: list<float>}> $perTaskStats */
            $perTaskStats = [];

            foreach ($taskRows as $tIndex => $tRow) {
                $tLine = $tIndex + 2;
                $completedRaw = strtolower(trim((string) ($tRow['completed'] ?? '')));

                if ($completedRaw === 's' || in_array($completedRaw, ['1', 'true', 'ya', 'lulus', 'berhasil', 'yes'], true)) {
                    $statusKey = 's';
                    $sCount++;
                } elseif ($completedRaw === 'sb') {
                    $statusKey = 'sb';
                    $sbCount++;
                } elseif ($completedRaw === 'g' || in_array($completedRaw, ['0', 'false', 'tidak', 'gagal', 'no'], true)) {
                    $statusKey = 'g';
                    $gCount++;
                } else {
                    $this->components->error("Baris tugas {$tLine}: kolom completed harus bernilai S/SB/G, 1/0, atau ya/tidak.");

                    return self::FAILURE;
                }

                $taskRespondentId = trim((string) ($tRow['respondent_id'] ?? ''));
                if ($taskRespondentId !== '') {
                    $uniqueTaskRespondents[$taskRespondentId] = true;
                }

                $taskCode = trim((string) ($tRow['task_code'] ?? ''));
                if ($taskCode === '') {
                    $taskCode = '-';
                }

                if (! isset($perTaskStats[$taskCode])) {
                    $perTaskStats[$taskCode] = [
                        'task_code' => $taskCode,
                        'attempts' => 0,
                        's' => 0,
                        'sb' => 0,
                        'g' => 0,
                        'durations' => [],
                    ];
                }

                $perTaskStats[$taskCode]['attempts']++;
                $perTaskStats[$taskCode][$statusKey]++;

                $durationRaw = trim((string) ($tRow['duration_seconds'] ?? ''));
                if ($durationRaw !== '') {
                    if (! is_numeric($durationRaw) || (float) $durationRaw < 0) {
                        $this->components->error("Baris tugas {$tLine}: duration_seconds harus berupa angka >= 0.");

                        return self::FAILURE;
                    }
                    $durationVal = (float) $durationRaw;
                    $durations[] = $durationVal;
                    $perTaskStats[$taskCode]['durations'][] = $durationVal;
                }
            }

            $taskTableRows = [];
            foreach ($perTaskStats as $stat) {
                $taskIndRate = ($stat['s'] / $stat['attempts']) * 100;
                $taskAssRate = (($stat['s'] + $stat['sb']) / $stat['attempts']) * 100;
                $taskAvgDur = $stat['durations'] !== []
                    ? number_format(array_sum($stat['durations']) / count($stat['durations']), 1, ',', '.')
                    : '-';

                $taskTableRows[] = [
                    $stat['task_code'],
                    (string) $stat['attempts'],
                    (string) $stat['s'],
                    (string) $stat['sb'],
                    (string) $stat['g'],
                    number_format($taskIndRate, 1, ',', '.').'%',
                    number_format($taskAssRate, 1, ',', '.').'%',
                    $taskAvgDur,
                ];
            }

            $this->newLine();
            $this->table(
                [
                    'Kode Tugas',
                    'Percobaan',
                    'S',
                    'SB',
                    'G',
                    'Keberhasilan Mandiri (%)',
                    'Keberhasilan Termasuk Bantuan (%)',
                    'Rata-rata Waktu (detik)',
                ],
                $taskTableRows
            );

            $completedWithAssist = $sCount + $sbCount;
            $independentRate = ($sCount / $totalTasks) * 100;
            $assistedRate = ($completedWithAssist / $totalTasks) * 100;
            $uniqueRespondentCount = count($uniqueTaskRespondents);

            if ($durations !== []) {
                $meanDuration = array_sum($durations) / count($durations);
                $meanDurationText = sprintf('%s detik', number_format($meanDuration, 1, ',', '.'));
            }

            $formattedIndRate = number_format($independentRate, 1, ',', '.');
            $formattedAssRate = number_format($assistedRate, 1, ',', '.');

            $this->line(sprintf(
                'Total Observasi Tugas: %d responden unik, %d percobaan (S=%d, SB=%d, G=%d) | Keberhasilan mandiri: %s%% (%d/%d) | Keberhasilan termasuk bantuan: %s%% (%d/%d) | Rata-rata waktu keseluruhan: %s',
                $uniqueRespondentCount,
                $totalTasks,
                $sCount,
                $sbCount,
                $gCount,
                $formattedIndRate,
                $sCount,
                $totalTasks,
                $formattedAssRate,
                $completedWithAssist,
                $totalTasks,
                $meanDurationText
            ));

            $completionRateText = sprintf(
                '%s%% (%d dari %d skenario tugas tuntas; mandiri: %s%% [%d/%d], termasuk bantuan: %s%% [%d/%d], %d responden unik)',
                $formattedAssRate,
                $completedWithAssist,
                $totalTasks,
                $formattedIndRate,
                $sCount,
                $totalTasks,
                $formattedAssRate,
                $completedWithAssist,
                $totalTasks,
                $uniqueRespondentCount
            );
        }

        $this->newLine();
        if ($isSimulation) {
            $this->line('[DATA SIMULASI: ringkasan tidak dibuat]');

            return self::SUCCESS;
        }

        $this->line('--- Ringkasan Siap Tempel ke Bab IV (Bagian 4.3) ---');
        $this->line("- Tingkat Keberhasilan Tugas (Completion Rate): {$completionRateText}");
        $this->line("- Rata-rata Waktu Tugas (Mean Time on Task): {$meanDurationText}");
        $this->line("- Rata-rata Skor SUS Keseluruhan (N = {$totalRespondents}): {$formattedMeanSus} / 100 (Median: {$formattedMedianSus}, Terendah: {$minRespondent['score']} [{$minRespondent['respondent_id']}], Tertinggi: {$maxRespondent['score']} [{$maxRespondent['respondent_id']}])");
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
     * Memeriksa apakah path berkas berada pada direktori dummy.
     */
    private function isDummyPath(string $path): bool
    {
        $normalized = str_replace('\\', '/', $path);

        return preg_match('#(^|/)dummy(/|$)#i', $normalized) === 1;
    }

    /**
     * Memeriksa apakah baris CSV memiliki kolom Penanda yang berisi "DATA SIMULASI".
     *
     * @param  list<array<string, string>>  $rows
     */
    private function hasSimulationMarker(array $rows): bool
    {
        foreach ($rows as $row) {
            $marker = (string) ($row['penanda'] ?? '');
            if (stripos($marker, 'DATA SIMULASI') !== false) {
                return true;
            }
        }

        return false;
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
