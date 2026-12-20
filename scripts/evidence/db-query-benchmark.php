<?php

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

$perfDb = getenv('PERF_DB_DATABASE') ?: 'jr_portal_perf';
Config::set('database.connections.pgsql.database', $perfDb);
DB::purge('pgsql');
DB::reconnect('pgsql');

$totalRows = DB::table('offices')->count();
$iterations = 10;

$percentile = static function (array $values, float $p): float {
    sort($values);
    $idx = ($p / 100) * (count($values) - 1);
    $lo = (int) floor($idx);
    $hi = (int) ceil($idx);
    if ($lo === $hi) {
        return round($values[$lo], 3);
    }

    return round($values[$lo] + ($values[$hi] - $values[$lo]) * ($idx - $lo), 3);
};

$measure = static function (string $mode, string $kw) use ($iterations, $percentile): array {
    $norm = mb_strtolower($kw);
    $times = [];
    $planLines = [];

    for ($i = 0; $i <= $iterations; $i++) {
        $elapsedMs = DB::transaction(static function () use ($mode, $kw, $norm, $i, &$planLines): float {
            if ($mode === 'before_seq_scan') {
                DB::statement('SET LOCAL enable_bitmapscan = off');
                DB::statement('SET LOCAL enable_indexscan = off');
                $sql = "
                    SELECT id, name, city, province
                    FROM offices
                    WHERE is_active = true
                      AND deleted_at IS NULL
                      AND (
                        search_vector @@ plainto_tsquery('indonesian', unaccent(?))
                        OR similarity(unaccent(name), ?) > 0.3
                        OR similarity(unaccent(city), ?) > 0.3
                        OR similarity(unaccent(address), ?) > 0.3
                      )
                    ORDER BY
                      ts_rank(search_vector, plainto_tsquery('indonesian', unaccent(?))) DESC,
                      greatest(similarity(unaccent(name), ?), similarity(unaccent(city), ?)) DESC
                    LIMIT 9
                ";
                $bindings = [$kw, $kw, $kw, $kw, $kw, $kw, $kw];
            } else {
                $sql = "
                    SELECT id, name, city, province
                    FROM offices
                    WHERE is_active = true
                      AND deleted_at IS NULL
                      AND (
                        search_vector @@ plainto_tsquery('indonesian', public.immutable_unaccent(?))
                        OR public.immutable_unaccent(lower(name)) % public.immutable_unaccent(?)
                        OR public.immutable_unaccent(lower(city)) % public.immutable_unaccent(?)
                        OR public.immutable_unaccent(lower(address)) % public.immutable_unaccent(?)
                      )
                    ORDER BY
                      ts_rank(search_vector, plainto_tsquery('indonesian', public.immutable_unaccent(?))) DESC,
                      greatest(
                        similarity(public.immutable_unaccent(lower(name)), public.immutable_unaccent(?)),
                        similarity(public.immutable_unaccent(lower(city)), public.immutable_unaccent(?))
                      ) DESC
                    LIMIT 9
                ";
                $bindings = [$kw, $norm, $norm, $norm, $kw, $norm, $norm];
            }

            if ($i === 0) {
                $explain = DB::select('EXPLAIN (ANALYZE, BUFFERS) '.$sql, $bindings);
                $planLines = array_map(static fn ($r): string => $r->{'QUERY PLAN'}, $explain);

                return 0.0;
            }

            $t0 = hrtime(true);
            DB::select($sql, $bindings);
            $t1 = hrtime(true);

            return ($t1 - $t0) / 1_000_000;
        });

        if ($i > 0) {
            $times[] = $elapsedMs;
        }
    }

    return [
        'mode' => $mode,
        'keyword' => $kw,
        'iterations' => $iterations,
        'min_ms' => round(min($times), 3),
        'median_ms' => $percentile($times, 50),
        'p95_ms' => $percentile($times, 95),
        'max_ms' => round(max($times), 3),
        'times_ms' => array_map(static fn (float $v): float => round($v, 3), $times),
        'explain_plan' => $planLines,
    ];
};

$results = [
    'measured_at' => date('c'),
    'database' => $perfDb,
    'total_offices' => $totalRows,
    'pg_trgm_similarity_threshold' => DB::selectOne('SELECT show_limit() AS threshold')->threshold,
    'benchmarks' => [
        $measure('before_seq_scan', 'palembang'),
        $measure('before_seq_scan', 'palmbang'),
        $measure('after_gin_trgm', 'palembang'),
        $measure('after_gin_trgm', 'palmbang'),
    ],
];

$outDir = __DIR__.'/../../docs/evidence/performance';
if (! is_dir($outDir)) {
    mkdir($outDir, 0777, true);
}

$outFile = $outDir.'/db-query-benchmark.json';
file_put_contents($outFile, json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);

foreach ($results['benchmarks'] as $b) {
    echo "{$b['mode']} | kw={$b['keyword']} | min={$b['min_ms']}ms | median={$b['median_ms']}ms | p95={$b['p95_ms']}ms | max={$b['max_ms']}ms\n";
}
echo "Saved: {$outFile}\n";
