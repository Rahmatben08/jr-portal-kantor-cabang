import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import * as chromeLauncher from 'chrome-launcher';
import lighthouse from 'lighthouse';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, '../..');
const baseUrl = (process.argv[2] || process.env.BASE_URL || 'http://127.0.0.1:8032').replace(/\/$/, '');
const chromePath = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const rawDir = path.join(repoRoot, 'docs/evidence/lighthouse');
const runsPerProfile = Number(process.env.LIGHTHOUSE_RUNS || 3);

fs.mkdirSync(rawDir, { recursive: true });

const lhPkg = JSON.parse(fs.readFileSync(path.join(repoRoot, 'node_modules/lighthouse/package.json'), 'utf8'));

const targets = [
    { slug: '01-beranda', name: 'Beranda', path: '/' },
    { slug: '02-kantor', name: 'Direktori Kantor', path: '/kantor' },
    { slug: '03-profil-kantor', name: 'Profil Kantor Demo', path: '/kantor/demo-cabang-palembang' },
    { slug: '04-panduan-santunan', name: 'Wizard Santunan', path: '/panduan-santunan' },
    { slug: '05-konsultasi', name: 'Formulir Konsultasi', path: '/konsultasi' },
    { slug: '06-lacak', name: 'Lacak Konsultasi', path: '/konsultasi/lacak' },
    { slug: '07-dasar-hukum', name: 'Dasar Hukum', path: '/dasar-hukum' },
];

const median = (arr) => {
    const s = [...arr].sort((a, b) => a - b);
    const mid = Math.floor(s.length / 2);
    return s.length % 2 !== 0 ? s[mid] : Math.round((s[mid - 1] + s[mid]) / 2);
};

const chrome = await chromeLauncher.launch({
    chromePath,
    chromeFlags: ['--headless', '--no-sandbox', '--disable-gpu', '--disable-setuid-sandbox'],
});

const summaryRows = [];

try {
    for (const target of targets) {
        const url = `${baseUrl}${target.path}`;
        for (const profile of ['mobile', 'desktop']) {
            const perfScores = [];
            const a11yScores = [];
            const bpScores = [];

            for (let run = 1; run <= runsPerProfile; run++) {
                const flags = {
                    logLevel: 'error',
                    output: 'json',
                    onlyCategories: ['performance', 'accessibility', 'best-practices'],
                    port: chrome.port,
                    formFactor: profile,
                    screenEmulation: profile === 'mobile'
                        ? { mobile: true, width: 390, height: 844, deviceScaleFactor: 2, disabled: false }
                        : { mobile: false, width: 1280, height: 800, deviceScaleFactor: 1, disabled: false },
                };

                const result = await lighthouse(url, flags);
                const lhr = result.lhr;

                const pScore = Math.round((lhr.categories.performance?.score ?? 0) * 100);
                const aScore = Math.round((lhr.categories.accessibility?.score ?? 0) * 100);
                const bScore = Math.round((lhr.categories['best-practices']?.score ?? 0) * 100);

                perfScores.push(pScore);
                a11yScores.push(aScore);
                bpScores.push(bScore);

                const rawFile = path.join(rawDir, `${target.slug}-${profile}-run${run}.json`);
                fs.writeFileSync(rawFile, result.report, 'utf8');
            }

            const row = {
                name: target.name,
                path: target.path,
                profile,
                runs: runsPerProfile,
                performance_runs: perfScores,
                performance_median: median(perfScores),
                accessibility_runs: a11yScores,
                accessibility_median: median(a11yScores),
                best_practices_runs: bpScores,
                best_practices_median: median(bpScores),
            };
            summaryRows.push(row);
            console.log(`${target.path} [${profile}] -> Perf=${row.performance_median} (${perfScores.join(',')}), A11y=${row.accessibility_median}, BP=${row.best_practices_median}`);
        }
    }
} finally {
    await chrome.kill();
}

const outSummaryJson = path.join(rawDir, 'summary.json');
fs.writeFileSync(outSummaryJson, JSON.stringify({
    measured_at: new Date().toISOString(),
    environment_label: 'uji lokal',
    base_url: baseUrl,
    lighthouse_version: lhPkg.version,
    runs_per_profile: runsPerProfile,
    seo_excluded_note: 'Kategori SEO tidak dilaporkan karena APP_ALLOW_INDEXING=false (noindex) memang disengaja.',
    results: summaryRows,
}, null, 2) + '\n', 'utf8');

console.log(`Saved summary JSON: ${outSummaryJson}`);
