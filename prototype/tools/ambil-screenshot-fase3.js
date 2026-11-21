import puppeteer from 'puppeteer-core';
import path from 'path';
import { fileURLToPath } from 'url';
import fs from 'fs';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const protoDir = path.resolve(__dirname, '../');
const outDir = path.resolve(__dirname, '../../docs/prototype-screenshots/fase3');

if (!fs.existsSync(outDir)) {
    fs.mkdirSync(outDir, { recursive: true });
}

const screens = [
    '01-beranda.html',
    '02-direktori-kantor.html',
    '03-detail-kantor.html',
    '04-panduan-langkah1.html',
    '05-panduan-langkah2.html',
    '06-panduan-langkah3-hasil.html',
    '07a-dasar-hukum.html',
    '07b-faq.html',
    '07c-berita.html',
    '07d-detail-berita.html',
    '07e-kanal-resmi.html',
    '07f-privasi.html',
    '07g-penafian.html',
    '08-konsultasi-form.html',
    '09-konsultasi-konfirmasi.html',
    '10-konsultasi-lacak.html',
    '11-konsultasi-percakapan.html',
    '12-admin-login.html',
    '13-admin-kotak-masuk.html',
    '14-admin-detail-tiket.html',
    '15-admin-dasbor.html',
    '16-admin-kantor.html',
    'index.html'
];

async function captureAll() {
    console.log(`Memulai pengambilan screenshot untuk ${screens.length} layar (Desktop 1280px & Mobile 390px)...`);

    const browser = await puppeteer.launch({
        executablePath: chromePath,
        headless: 'new',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();

    for (const screen of screens) {
        const baseName = screen.replace('.html', '');
        const filePath = path.join(protoDir, screen);
        const fileUrl = 'file:///' + filePath.replace(/\\/g, '/');

        // 1. Desktop 1280px
        await page.setViewport({ width: 1280, height: 900, deviceScaleFactor: 1 });
        await page.goto(fileUrl, { waitUntil: 'networkidle0' });
        const desktopOut = path.join(outDir, `${baseName}-desktop-1280.png`);
        await page.screenshot({ path: desktopOut, fullPage: true });

        // 2. Mobile 390px
        await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 2 });
        await page.goto(fileUrl, { waitUntil: 'networkidle0' });
        const mobileOut = path.join(outDir, `${baseName}-mobile-390.png`);
        await page.screenshot({ path: mobileOut, fullPage: true });

        console.log(`Captured: ${baseName} (Desktop + Mobile)`);
    }

    await browser.close();
    console.log(`\nSelesai! Seluruh screenshot Fase 3 tersimpan di ${outDir}`);
}

captureAll().catch(console.error);
