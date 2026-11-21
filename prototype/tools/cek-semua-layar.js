import puppeteer from 'puppeteer-core';
import path from 'path';
import { fileURLToPath } from 'url';
import fs from 'fs';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const protoDir = path.resolve(__dirname, '../');

const htmlFiles = fs.readdirSync(protoDir)
    .filter(f => f.endsWith('.html'))
    .sort();

console.log(`Menemukan ${htmlFiles.length} file HTML untuk diaudit.`);

async function auditAll() {
    const browser = await puppeteer.launch({
        executablePath: chromePath,
        headless: 'new',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();
    const testWidths = [360, 390, 768, 1280];

    let totalScreens = htmlFiles.length;
    let failedScreens = 0;
    const summary = [];

    for (const file of htmlFiles) {
        const filePath = path.join(protoDir, file);
        const fileUrl = 'file:///' + filePath.replace(/\\/g, '/');
        
        let screenHasError = false;
        const screenResult = { file, overflows: {}, fontIssues: [] };

        for (const width of testWidths) {
            await page.setViewport({ width, height: 1080 });
            await page.goto(fileUrl, { waitUntil: 'networkidle0' });

            const data = await page.evaluate((vpWidth) => {
                const scrollWidth = document.documentElement.scrollWidth;
                const innerWidth = window.innerWidth;
                const diff = scrollWidth - innerWidth;

                // Find elements below 14px
                const smallTexts = [];
                const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_ELEMENT);
                let node = walker.currentNode;

                while (node) {
                    let directText = '';
                    for (const child of node.childNodes) {
                        if (child.nodeType === Node.TEXT_NODE) {
                            const trimmed = child.textContent.trim();
                            if (trimmed.length > 0) directText += trimmed + ' ';
                        }
                    }

                    if (directText.length > 0) {
                        const style = window.getComputedStyle(node);
                        const isVisible = style.display !== 'none' && style.visibility !== 'hidden' && parseFloat(style.opacity) > 0;
                        if (isVisible) {
                            const fs = parseFloat(style.fontSize);
                            if (fs < 13.5) { // allow 0.5px rounding margin
                                smallTexts.push({
                                    tag: node.tagName.toLowerCase(),
                                    className: node.className ? String(node.className).trim() : '',
                                    fontSize: Math.round(fs * 10) / 10,
                                    text: directText.trim().substring(0, 40)
                                });
                            }
                        }
                    }
                    node = walker.nextNode();
                }

                return { scrollWidth, innerWidth, diff, smallTexts };
            }, width);

            if (data.diff > 0.5) {
                screenHasError = true;
                screenResult.overflows[width] = data.diff;
            }

            if (data.smallTexts.length > 0) {
                screenHasError = true;
                screenResult.fontIssues.push({ width, smallTexts: data.smallTexts });
            }
        }

        if (screenHasError) {
            failedScreens++;
            console.log(`❌ ${file}: Overflow atau font-size issue ditemukan!`, screenResult);
        } else {
            console.log(`✅ ${file}: LULUS 360px, 390px, 768px, 1280px (0px overflow, font >= 14px)`);
        }
        summary.push({ file, screenHasError, screenResult });
    }

    await browser.close();

    console.log(`\n================ AUDIT SUMMARY ================`);
    console.log(`Total Layar Diuji: ${totalScreens}`);
    console.log(`Layar Lolos: ${totalScreens - failedScreens}`);
    console.log(`Layar Gagal: ${failedScreens}`);
    if (failedScreens === 0) {
        console.log(`🎉 SELURUH ${totalScreens} LAYAR LULUS SEMPURNA!`);
    }
}

auditAll().catch(console.error);
