import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import puppeteer from 'puppeteer-core';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const baseUrl = (process.argv[2] || process.env.BASE_URL || 'http://127.0.0.1:8018').replace(/\/$/, '');
const iterations = Number(process.env.HYDRATION_ITERATIONS || 20);
const executablePath = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

const percentile = (arr, p) => {
    const sorted = [...arr].sort((a, b) => a - b);
    const idx = (p / 100) * (sorted.length - 1);
    const lo = Math.floor(idx);
    const hi = Math.ceil(idx);
    if (lo === hi) return Number(sorted[lo].toFixed(2));
    return Number((sorted[lo] + (sorted[hi] - sorted[lo]) * (idx - lo)).toFixed(2));
};

const browser = await puppeteer.launch({
    executablePath,
    headless: true,
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
});

const page = await browser.newPage();
await page.setViewport({ width: 1280, height: 800 });

await page.goto(`${baseUrl}/kantor`, { waitUntil: 'domcontentloaded' });
await page.waitForSelector('#search-keyword');
await page.waitForFunction(() => Boolean(window.Livewire));

const timingsMs = [];
const pairs = [
    { keyword: 'palembang', expected: process.env.EXPECTED_PALEMBANG || 'Perwakilan Palembang' },
    { keyword: 'surabaya', expected: process.env.EXPECTED_SURABAYA || 'Perwakilan Surabaya' },
];

for (let i = 0; i < iterations; i++) {
    const target = pairs[i % pairs.length];
    await page.click('#search-keyword');
    await page.keyboard.down('Control');
    await page.keyboard.press('KeyA');
    await page.keyboard.up('Control');
    await page.keyboard.press('Backspace');
    await page.type('#search-keyword', target.keyword, { delay: 10 });
    const t0 = performance.now();

    await page.waitForFunction(
        (expectedText) => document.body.innerText.includes(expectedText),
        { timeout: 20000 },
        target.expected
    );

    const t1 = performance.now();
    timingsMs.push(Number((t1 - t0).toFixed(2)));
}

await browser.close();

const summary = {
    measured_at: new Date().toISOString(),
    target_url: `${baseUrl}/kantor`,
    iterations,
    min_ms: Math.min(...timingsMs),
    median_ms: percentile(timingsMs, 50),
    p95_ms: percentile(timingsMs, 95),
    max_ms: Math.max(...timingsMs),
    timings_ms: timingsMs,
};

const outDir = path.resolve(__dirname, '../../docs/evidence/performance');
fs.mkdirSync(outDir, { recursive: true });
const outFile = process.env.OUT_FILE
    ? path.resolve(process.cwd(), process.env.OUT_FILE)
    : path.join(outDir, 'playwright-hydration.json');
fs.writeFileSync(outFile, JSON.stringify(summary, null, 2) + '\n', 'utf8');
console.log(`Saved: ${outFile}`);
console.log(JSON.stringify({ min_ms: summary.min_ms, median_ms: summary.median_ms, p95_ms: summary.p95_ms, max_ms: summary.max_ms }));
