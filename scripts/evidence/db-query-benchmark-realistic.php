<?php

declare(strict_types=1);

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

$iterations = (int) ($argv[1] ?? 10);
$targetDb = (string) ($argv[2] ?? 'jr_portal_perf');

config(['database.connections.pgsql.database' => $targetDb]);
DB::purge('pgsql');

// 310+ nama kota/kabupaten unik di Indonesia (hanya nama wilayah untuk simulasi)
$cities = [
    'Palembang', 'Baturaja', 'Lahat', 'Lubuklinggau', 'Prabumulih', 'Pagar Alam', 'Muara Enim', 'Sekayu', 'Kayu Agung', 'Indralaya',
    'Martapura', 'Muaradua', 'Tebing Tinggi', 'Rupit', 'Talang Ubi', 'Pangkalpinang', 'Sungailiat', 'Tanjung Pandan', 'Manggar', 'Toboali',
    'Koba', 'Mentok', 'Bandar Lampung', 'Metro', 'Kalianda', 'Kotabumi', 'Liwa', 'Pringsewu', 'Gedong Tataan', 'Gunung Sugih',
    'Menggala', 'Sukadana', 'Blambangan Umpu', 'Krui', 'Panaragan', 'Bengkulu', 'Curup', 'Manna', 'Argamakmur', 'Mukomuko',
    'Kepahiang', 'Tais', 'Bintuhan', 'Karang Tinggi', 'Tubei', 'Jambi', 'Sungai Penuh', 'Muara Bulian', 'Muara Bungo', 'Bangko',
    'Kuala Tungkal', 'Sarolangun', 'Sengeti', 'Muara Tebo', 'Muara Sabak', 'Siulak', 'Pekanbaru', 'Dumai', 'Bangkinang', 'Bengkalis',
    'Tembilahan', 'Rengat', 'Pasir Pengaraian', 'Bagansiapiapi', 'Siak Sri Indrapura', 'Teluk Kuantan', 'Selatpanjang', 'Pangkalan Kerinci', 'Batam', 'Tanjungpinang',
    'Tanjung Balai Karimun', 'Ranai', 'Daik Lingga', 'Tarempa', 'Bintan Buyu', 'Padang', 'Bukittinggi', 'Payakumbuh', 'Solok', 'Sawahlunto',
    'Padang Panjang', 'Pariaman', 'Lubuk Basung', 'Batusangkar', 'Painan', 'Lubuk Sikaping', 'Muaro Sijunjung', 'Arosuka', 'Simpang Ampek', 'Sarilamak',
    'Padang Aro', 'Tuapejat', 'Pulau Punjung', 'Medan', 'Binjai', 'Pematangsiantar', 'Tanjungbalai', 'Tebing Tinggi Deli', 'Sibolga', 'Padangsidimpuan',
    'Gunungsitoli', 'Lubuk Pakam', 'Stabat', 'Kisaran', 'Rantauprapat', 'Kabanjahe', 'Sidikalang', 'Tarutung', 'Balige', 'Panyabungan',
    'Sipirok', 'Sibuhuan', 'Doloksanggul', 'Pangururan', 'Salak', 'Limapuluh', 'Sei Rampah', 'Kotapinang', 'Aek Kanopan', 'Banda Aceh',
    'Sabang', 'Langsa', 'Lhokseumawe', 'Subulussalam', 'Meulaboh', 'Sigli', 'Bireuen', 'Takengon', 'Tapaktuan', 'Kutacane',
    'Idi Rayeuk', 'Lhoksukon', 'Jantho', 'Calang', 'Blangpidie', 'Sinabang', 'Singkil', 'Karang Baru', 'Redelong', 'Blangkejeren',
    'Jakarta Pusat', 'Jakarta Utara', 'Jakarta Barat', 'Jakarta Selatan', 'Jakarta Timur', 'Kepulauan Seribu', 'Bogor', 'Depok', 'Bekasi', 'Tangerang',
    'Tangerang Selatan', 'Serang', 'Cilegon', 'Rangkasbitung', 'Pandeglang', 'Tigaraksa', 'Cibinong', 'Cikarang', 'Bandung', 'Cimahi',
    'Tasikmalaya', 'Banjar', 'Cirebon', 'Sukabumi', 'Garut', 'Ciamis', 'Kuningan', 'Majalengka', 'Sumedang', 'Subang',
    'Purwakarta', 'Karawang', 'Indramayu', 'Cianjur', 'Soreang', 'Ngamprah', 'Singaparna', 'Parigi', 'Pelabuhanratu', 'Sumber',
    'Semarang', 'Surakarta', 'Salatiga', 'Magelang', 'Pekalongan', 'Tegal', 'Cilacap', 'Purwokerto', 'Purbalingga', 'Banjarnegara',
    'Kebumen', 'Purworejo', 'Wonosobo', 'Mungkid', 'Boyolali', 'Klaten', 'Sukoharjo', 'Wonogiri', 'Karanganyar', 'Sragen',
    'Purwodadi', 'Blora', 'Rembang', 'Pati', 'Kudus', 'Jepara', 'Demak', 'Ungaran', 'Temanggung', 'Kendal',
    'Batang', 'Kajen', 'Pemalang', 'Slawi', 'Brebes', 'Yogyakarta', 'Sleman', 'Bantul', 'Wates', 'Wonosari',
    'Surabaya', 'Malang', 'Batu', 'Kediri', 'Blitar', 'Madiun', 'Mojokerto', 'Pasuruan', 'Probolinggo', 'Sidoarjo',
    'Gresik', 'Lamongan', 'Tuban', 'Bojonegoro', 'Ngawi', 'Magetan', 'Ponorogo', 'Pacitan', 'Trenggalek', 'Tulungagung',
    'Nganjuk', 'Jombang', 'Bangil', 'Kraksaan', 'Lumajang', 'Jember', 'Bondowoso', 'Situbondo', 'Banyuwangi', 'Bangkalan',
    'Sampang', 'Pamekasan', 'Sumenep', 'Kepanjen', 'Kanigoro', 'Denpasar', 'Badung', 'Gianyar', 'Tabanan', 'Bangli',
    'Klungkung', 'Karangasem', 'Singaraja', 'Negara', 'Mataram', 'Bima', 'Praya', 'Selong', 'Gerung', 'Tanjung',
    'Sumbawa Besar', 'Dompu', 'Taliwang', 'Woha', 'Kupang', 'Ende', 'Maumere', 'Larantuka', 'Ruteng', 'Labuan Bajo',
    'Waingapu', 'Waikabubak', 'Atambua', 'Kefamenanu', 'Soe', 'Bajawa', 'Kalabahi', 'Lewoleba', 'Pontianak', 'Singkawang',
    'Mempawah', 'Sambas', 'Bengkayang', 'Ngabang', 'Sanggau', 'Sekadau', 'Sintang', 'Putussibau', 'Ketapang', 'Sukadana Kalbar',
    'Nanga Pinoh', 'Sungai Raya', 'Palangka Raya', 'Sampit', 'Pangkalan Bun', 'Kuala Kapuas', 'Buntok', 'Muara Teweh', 'Kasongan', 'Pulang Pisau',
    'Kuala Kurun', 'Tamiang Layang', 'Puruk Cahu', 'Nanga Bulik', 'Sukamara', 'Banjarmasin', 'Banjarbaru', 'Martapura Kalsel', 'Marabahan', 'Rantau',
    'Kandangan', 'Barabai', 'Amuntai', 'Tanjung Tabalong', 'Pelaihari', 'Kotabaru', 'Batulicin', 'Paringin', 'Samarinda', 'Balikpapan',
    'Bontang', 'Tenggarong', 'Sangatta', 'Tanjung Redeb', 'Tanah Grogot', 'Penajam', 'Sendawar', 'Ujoh Bilang', 'Tarakan', 'Tanjung Selor',
    'Nunukan', 'Malinau', 'Tideng Pale', 'Manado', 'Bitung', 'Tomohon', 'Kotamobagu', 'Tondano', 'Airmadidi', 'Amurang',
    'Ratahan', 'Tahuna', 'Ondong Siau', 'Melonguane', 'Lolak', 'Tutuyan', 'Boroko', 'Palu', 'Luwuk', 'Poso',
    'Tolitoli', 'Buol', 'Donggala', 'Parigi Moutong', 'Ampana', 'Bungku', 'Kolonodale', 'Salakan', 'Banggai', 'Sigi Biromaru',
    'Makassar', 'Parepare', 'Palopo', 'Sungguminasa', 'Maros', 'Pangkajene', 'Barru', 'Watampone', 'Sengkang', 'Watansoppeng',
    'Sinjai', 'Bulukumba', 'Bantaeng', 'Jeneponto', 'Takalar', 'Benteng', 'Pinrang', 'Enrekang', 'Makale', 'Rantepao',
    'Masamba', 'Malili', 'Kendari', 'Baubau', 'Unaaha', 'Kolaka', 'Raha', 'Pasarwajo', 'Wangi-Wangi', 'Lasusua',
    'Andoolo', 'Buranga', 'Rumbia', 'Tirawuta', 'Gorontalo', 'Limboto', 'Tilamuta', 'Marisa', 'Suwawa', 'Kwandang',
    'Mamuju', 'Majene', 'Polewali', 'Mamasa', 'Pasangkayu', 'Topoyo', 'Ambon', 'Tual', 'Masohi', 'Namlea',
    'Dobo', 'Saumlaki', 'Tiakur', 'Piru', 'Bula', 'Ternate', 'Tidore', 'Jailolo', 'Tobelo', 'Labuha',
    'Sanana', 'Maba', 'Weda', 'Daruba', 'Bobong', 'Jayapura', 'Sentani', 'Biak', 'Serui', 'Sarmi',
    'Merauke', 'Timika', 'Nabire', 'Wamena', 'Sorong', 'Manokwari', 'Fakfak', 'Kaimana', 'Raja Ampat',
];

$cities = array_values(array_unique($cities));
if (count($cities) < 300) {
    fwrite(STDERR, 'City list has only '.count($cities)." unique entries; need >= 300.\n");
    exit(1);
}

$officePrefixes = [
    'Perwakilan',
    'Samsat Induk',
    'Gerai Pelayanan',
    'Loket Layanan',
    'Unit Operasional',
    'Pos Pelayanan',
    'Sentra Klaim',
    'Wilayah Kerja',
];

$streetNames = [
    'Jl. Jenderal Sudirman',
    'Jl. Ahmad Yani',
    'Jl. Diponegoro',
    'Jl. Gatot Subroto',
    'Jl. Imam Bonjol',
    'Jl. Kartini',
    'Jl. Veteran',
    'Jl. Pahlawan',
    'Jl. Merdeka',
    'Jl. Pemuda',
    'Jl. Nusantara',
    'Jl. Cendrawasih',
    'Jl. Sisingamangaraja',
    'Jl. Teuku Umar',
    'Jl. Hayam Wuruk',
    'Jl. Gajah Mada',
];

$districts = [
    'Ilir Timur', 'Sukarami', 'Kemuning', 'Kalidoni', 'Alang-Alang Lebar',
    'Gubeng', 'Tegalsari', 'Wonokromo', 'Rungkut', 'Genteng',
    'Coblong', 'Sumur Bandung', 'Cicendo', 'Buahbatu', 'Antapani',
    'Menteng', 'Gambir', 'Kebayoran', 'Setiabudi', 'Cempaka Putih',
    'Panakkukang', 'Rappocini', 'Tamalanrea', 'Banjarmasin Tengah', 'Ilir Barat',
];

$seedRealistic = static function (int $targetCount) use ($cities, $officePrefixes, $streetNames, $districts): void {
    DB::table('offices')->truncate();
    $now = now()->toDateTimeString();
    $batch = [];
    $cityCount = count($cities);

    for ($i = 1; $i <= $targetCount; $i++) {
        $city = $cities[($i - 1) % $cityCount];
        $prefix = $officePrefixes[($i - 1) % count($officePrefixes)];
        $street = $streetNames[($i * 3) % count($streetNames)];
        $district = $districts[($i * 7) % count($districts)];
        $unitCode = sprintf('%02d', (($i - 1) % 25) + 1);
        $name = "{$prefix} {$city} {$district} {$unitCode} (Data Fiktif)";
        $address = "{$street} No. {$i}, Kec. {$district}, {$city} (alamat fiktif)";

        $batch[] = [
            'parent_id' => null,
            'type' => 'branch',
            'name' => $name,
            'slug' => "realistis-{$i}",
            'address' => $address,
            'city' => $city,
            'province' => 'Wilayah Simulasi',
            'postal_code' => '30111',
            'phone' => null,
            'email' => null,
            'service_area' => $city,
            'latitude' => null,
            'longitude' => null,
            'maps_url' => null,
            'photo_path' => null,
            'head_position' => null,
            'handles_claims' => true,
            'is_active' => true,
            'source_url' => null,
            'verified_at' => null,
            'hours_source' => 'unknown',
            'hours_verified_at' => null,
            'hours_note' => 'Data simulasi realistis untuk uji beban',
            'created_at' => $now,
            'updated_at' => $now,
            'deleted_at' => null,
        ];

        if (count($batch) === 500) {
            DB::table('offices')->insert($batch);
            $batch = [];
        }
    }

    if ($batch !== []) {
        DB::table('offices')->insert($batch);
    }

    DB::statement('ANALYZE offices');
};

$percentile = static function (array $values, float $p): float {
    sort($values);
    $count = count($values);
    if ($count === 0) {
        return 0.0;
    }
    $index = ($p / 100) * ($count - 1);
    $lower = (int) floor($index);
    $upper = (int) ceil($index);
    if ($lower === $upper) {
        return round($values[$lower], 3);
    }

    return round($values[$lower] + ($values[$upper] - $values[$lower]) * ($index - $lower), 3);
};

$runQuerySet = static function (string $mode, string $keyword) use ($iterations, $percentile): array {
    $sql = $mode === 'before_seq_scan'
        ? "SELECT id, name, city, address FROM offices
           WHERE is_active = true AND deleted_at IS NULL
             AND (
               search_vector @@ plainto_tsquery('indonesian', unaccent(?))
               OR similarity(unaccent(name), ?) > 0.3
               OR similarity(unaccent(city), ?) > 0.3
               OR similarity(unaccent(address), ?) > 0.3
             )
           ORDER BY
             ts_rank(search_vector, plainto_tsquery('indonesian', unaccent(?))) DESC,
             GREATEST(similarity(unaccent(name), ?), similarity(unaccent(city), ?)) DESC
           LIMIT 9"
        : "SELECT id, name, city, address FROM offices
           WHERE is_active = true AND deleted_at IS NULL
             AND (
               search_vector @@ plainto_tsquery('indonesian', public.immutable_unaccent(?))
               OR public.immutable_unaccent(lower(name)) % public.immutable_unaccent(?)
               OR public.immutable_unaccent(lower(city)) % public.immutable_unaccent(?)
               OR public.immutable_unaccent(lower(address)) % public.immutable_unaccent(?)
             )
           ORDER BY
             ts_rank(search_vector, plainto_tsquery('indonesian', public.immutable_unaccent(?))) DESC,
             GREATEST(
               similarity(public.immutable_unaccent(lower(name)), public.immutable_unaccent(?)),
               similarity(public.immutable_unaccent(lower(city)), public.immutable_unaccent(?))
             ) DESC
           LIMIT 9";

    $bindings = array_fill(0, 7, $keyword);
    $times = [];
    for ($i = 0; $i < $iterations; $i++) {
        $t0 = hrtime(true);
        DB::select($sql, $bindings);
        $t1 = hrtime(true);
        $times[] = round(($t1 - $t0) / 1e6, 3);
    }

    $explainRows = DB::select("EXPLAIN (ANALYZE, BUFFERS, VERBOSE) {$sql}", $bindings);
    $explainPlan = array_map(static fn (object $row): string => (string) $row->{'QUERY PLAN'}, $explainRows);

    return [
        'mode' => $mode,
        'keyword' => $keyword,
        'iterations' => $iterations,
        'min_ms' => min($times),
        'median_ms' => $percentile($times, 50),
        'p95_ms' => $percentile($times, 95),
        'max_ms' => max($times),
        'times_ms' => $times,
        'explain_plan' => $explainPlan,
    ];
};

DB::statement('SET pg_trgm.similarity_threshold = 0.3');

$sizes = [500, 2000, 5000];
$resultsBySize = [];

foreach ($sizes as $size) {
    $seedRealistic($size);
    $stat = DB::selectOne('SELECT relname, n_live_tup, last_analyze FROM pg_stat_user_tables WHERE relname = ?', ['offices']);
    $runs = [];
    foreach (['before_seq_scan', 'after_gin_trgm'] as $mode) {
        foreach (['palembang', 'palmbang'] as $kw) {
            $runs[] = $runQuerySet($mode, $kw);
        }
    }

    $resultsBySize[(string) $size] = [
        'row_count' => $size,
        'last_analyze' => $stat?->last_analyze,
        'runs' => $runs,
    ];
}

$uniqueness = DB::selectOne('SELECT COUNT(*) AS total, COUNT(DISTINCT name) AS uniq_name, COUNT(DISTINCT city) AS uniq_city, COUNT(DISTINCT address) AS uniq_addr FROM offices');

$outDir = __DIR__.'/../../docs/evidence/performance';
if (! is_dir($outDir)) {
    mkdir($outDir, 0777, true);
}

$outFile = $outDir.'/db-query-benchmark-realistic.json';
file_put_contents($outFile, json_encode([
    'measured_at' => now()->toIso8601String(),
    'database' => $targetDb,
    'unique_cities_pool' => count($cities),
    'final_5000_uniqueness' => $uniqueness,
    'pg_trgm_similarity_threshold' => 0.3,
    'sizes' => $resultsBySize,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n");

echo "Saved: {$outFile}\n";
foreach ($resultsBySize as $size => $block) {
    echo "=== Size {$size} (last_analyze={$block['last_analyze']}) ===\n";
    foreach ($block['runs'] as $row) {
        echo sprintf(
            "  %-16s | kw=%-10s | min=%7.3fms | median=%7.3fms | p95=%7.3fms | max=%7.3fms\n",
            $row['mode'],
            $row['keyword'],
            $row['min_ms'],
            $row['median_ms'],
            $row['p95_ms'],
            $row['max_ms']
        );
    }
}
