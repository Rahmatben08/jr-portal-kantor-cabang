import puppeteer from 'puppeteer-core';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const htmlPath = path.resolve(__dirname, '../komponen.html');
const fileUrl = 'file:///' + htmlPath.replace(/\\/g, '/');
const outDir = path.resolve(__dirname, '../../docs/prototype-screenshots');

async function captureAll() {
    console.log('Mengambil screenshot lengkap dan potongan bagian untuk 1280px, 390px, dan 360px...');

    const browser = await puppeteer.launch({
        executablePath: chromePath,
        headless: 'new',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();

    // 1. Desktop 1280px
    await page.setViewport({ width: 1280, height: 1080, deviceScaleFactor: 2 });
    await page.goto(fileUrl, { waitUntil: 'networkidle0' });
    await page.screenshot({ path: path.join(outDir, 'fase2-komponen-desktop.png'), fullPage: true });

    // Desktop Section Crops
    const secNames = [
        'bagian-1-jalur-beranda.png',
        'bagian-2-tombol.png',
        'bagian-3-formulir.png',
        'bagian-4-kotak-informasi.png',
        'bagian-5-badge.png',
        'bagian-6-pin.png',
        'bagian-7-stepper-navigasi.png'
    ];
    const sections = await page.$$('.component-section');
    for (let i = 0; i < sections.length && i < secNames.length; i++) {
        await sections[i].screenshot({ path: path.join(outDir, secNames[i]) });
    }

    // 2. Mobile 390px
    await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 2 });
    await page.goto(fileUrl, { waitUntil: 'networkidle0' });
    await page.screenshot({ path: path.join(outDir, 'fase2-komponen-mobile.png'), fullPage: true });
    await page.screenshot({ path: path.join(outDir, 'fase2-komponen-mobile-390.png'), fullPage: true });

    // Mobile 390 Header crop
    const headerEl = await page.$('.site-header');
    if (headerEl) {
        await headerEl.screenshot({ path: path.join(outDir, 'mobile-header-390.png') });
    }

    // Mobile 390 Section Crops
    const mobileSections390 = await page.$$('.component-section');
    for (let i = 0; i < mobileSections390.length && i < secNames.length; i++) {
        const cropName = secNames[i].replace('.png', '-mobile-390.png');
        await mobileSections390[i].screenshot({ path: path.join(outDir, cropName) });
    }

    // 3. Mobile 360px
    await page.setViewport({ width: 360, height: 800, deviceScaleFactor: 2 });
    await page.goto(fileUrl, { waitUntil: 'networkidle0' });
    await page.screenshot({ path: path.join(outDir, 'fase2-komponen-mobile-360.png'), fullPage: true });

    // Mobile 360 Header crop
    const headerEl360 = await page.$('.site-header');
    if (headerEl360) {
        await headerEl360.screenshot({ path: path.join(outDir, 'mobile-header-360.png') });
    }

    // Mobile 360 Section Crops
    const mobileSections360 = await page.$$('.component-section');
    for (let i = 0; i < mobileSections360.length && i < secNames.length; i++) {
        const cropName = secNames[i].replace('.png', '-mobile-360.png');
        await mobileSections360[i].screenshot({ path: path.join(outDir, cropName) });
    }

    await browser.close();
    console.log('Semua tangkapan layar 1280px, 390px, dan 360px berhasil disimpan!');
}

captureAll().catch(err => {
    console.error('Error saat capture:', err);
    process.exit(1);
});
