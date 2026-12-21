import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { AxeBuilder } from '@axe-core/playwright';
import { chromium } from 'playwright-core';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, '../..');
const baseUrl = (process.argv[2] || process.env.BASE_URL || 'http://127.0.0.1:8032').replace(/\/$/, '');
const outFile = process.argv[3]
    ? path.resolve(process.cwd(), process.argv[3])
    : path.join(repoRoot, 'docs/evidence/axe-results.json');
const executablePath = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

const pkg = JSON.parse(fs.readFileSync(path.join(repoRoot, 'package.json'), 'utf8'));
const axePkg = JSON.parse(fs.readFileSync(path.join(repoRoot, 'node_modules/@axe-core/playwright/package.json'), 'utf8'));
const axeCorePkg = JSON.parse(fs.readFileSync(path.join(repoRoot, 'node_modules/axe-core/package.json'), 'utf8'));

const browser = await chromium.launch({
    executablePath,
    headless: true,
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
});

const targets = [
    { name: 'Beranda', path: '/' },
    { name: 'Direktori Kantor', path: '/kantor' },
    { name: 'Profil Kantor Demo', path: '/kantor/demo-cabang-palembang' },
    {
        name: 'Wizard Santunan (Hasil)',
        path: '/panduan-santunan',
        prepare: async (page) => {
            await page.waitForFunction(() => Boolean(window.Livewire));
            await page.evaluate(() => {
                const btns = Array.from(document.querySelectorAll('button'));
                const fatal = btns.find((b) => (b.getAttribute('wire:click') || '').toLowerCase().includes('fatal') || b.innerText.toLowerCase().includes('meninggal'));
                fatal?.click();
            });
            await page.waitForTimeout(400);
            await page.evaluate(() => document.querySelector('[wire\\:click="proceedToStep2"]')?.click());
            await page.waitForFunction(() => Boolean(document.querySelector('[wire\\:click="proceedToStep3"]')));
            await page.evaluate(() => {
                const els = Array.from(document.querySelectorAll('[wire\\:click="chooseCoverage(\'road_traffic\')"]'));
                const vis = els.find((el) => el.offsetParent !== null) || els[0];
                vis?.click();
            });
            await page.waitForTimeout(400);
            await page.evaluate(() => document.querySelector('[wire\\:click="proceedToStep3"]')?.click());
            await page.waitForFunction(() => document.body.innerText.includes('terverifikasi') || document.body.innerText.includes('Pasal'));
        },
    },
    { name: 'Formulir Konsultasi', path: '/konsultasi' },
    { name: 'Lacak Konsultasi', path: '/konsultasi/lacak' },
    { name: 'Dasar Hukum', path: '/dasar-hukum' },
];

const summaryCounts = { critical: 0, serious: 0, moderate: 0, minor: 0 };
const pages = [];

try {
    for (const target of targets) {
        const ctx = await browser.newContext({ viewport: { width: 1280, height: 800 } });
        const page = await ctx.newPage();
        await page.goto(`${baseUrl}${target.path}`, { waitUntil: 'networkidle' });
        if (target.prepare) {
            await target.prepare(page);
        }
        const results = await new AxeBuilder({ page }).analyze();
        const counts = { critical: 0, serious: 0, moderate: 0, minor: 0 };
        const violations = results.violations.map((v) => {
            const impact = v.impact || 'minor';
            counts[impact] = (counts[impact] || 0) + 1;
            summaryCounts[impact] = (summaryCounts[impact] || 0) + 1;
            return {
                id: v.id,
                impact,
                help: v.help,
                helpUrl: v.helpUrl,
                nodes_count: v.nodes.length,
                nodes_sample: v.nodes.slice(0, 3).map((n) => ({
                    target: n.target,
                    failureSummary: n.failureSummary,
                })),
            };
        });
        pages.push({
            name: target.name,
            path: target.path,
            counts,
            violations,
        });
        console.log(`${target.path} -> critical=${counts.critical}, serious=${counts.serious}, moderate=${counts.moderate}, minor=${counts.minor}`);
        await ctx.close();
    }
} finally {
    await browser.close();
}

const payload = {
    measured_at: new Date().toISOString(),
    base_url: baseUrl,
    axe_playwright_version: axePkg.version,
    axe_core_version: axeCorePkg.version,
    dev_dependency: pkg.devDependencies?.['@axe-core/playwright'] ?? null,
    total_violations_by_impact: summaryCounts,
    pages,
};

fs.mkdirSync(path.dirname(outFile), { recursive: true });
fs.writeFileSync(outFile, JSON.stringify(payload, null, 2) + '\n', 'utf8');
console.log(`Saved: ${outFile}`);
console.log('Total by impact:', JSON.stringify(summaryCounts));
