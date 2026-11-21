import puppeteer from 'puppeteer-core';
import fs from 'fs';
import path from 'path';

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const targetUrl = 'https://www.jasaraharja.co.id/id';

async function inspect() {
    console.log('Navigating to ' + targetUrl + '...');
    const browser = await puppeteer.launch({
        executablePath: chromePath,
        headless: 'new',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();
    await page.setViewport({ width: 1280, height: 900 });

    try {
        await page.goto(targetUrl, { waitUntil: 'networkidle2', timeout: 35000 });
    } catch (e) {
        console.log('Navigation timeout or error, proceeding with loaded DOM:', e.message);
    }

    const screenshotPath = path.resolve('docs/prototype-screenshots/web-induk-jasaraharja.png');
    await page.screenshot({ path: screenshotPath, fullPage: false });
    console.log('Screenshot saved to ' + screenshotPath);

    const info = await page.evaluate(() => {
        const brandColors = new Set();
        const fonts = new Set();

        document.querySelectorAll('*').forEach(el => {
            const s = window.getComputedStyle(el);
            if (s.backgroundColor && s.backgroundColor !== 'rgba(0, 0, 0, 0)' && s.backgroundColor !== 'rgb(255, 255, 255)') {
                brandColors.add(s.backgroundColor);
            }
            if (s.color) brandColors.add(s.color);
            if (s.fontFamily) {
                const f = s.fontFamily.split(',')[0].trim().replace(/['"]/g, '');
                fonts.add(f);
            }
        });

        const logoImgs = [];
        document.querySelectorAll('img').forEach(img => {
            const src = img.src || '';
            const alt = img.alt || '';
            if (src.toLowerCase().includes('logo') || alt.toLowerCase().includes('logo') || alt.toLowerCase().includes('jasa')) {
                logoImgs.push({ src, alt, width: img.naturalWidth, height: img.naturalHeight });
            }
        });

        // Header and navbar elements
        const header = document.querySelector('header');
        const headerInfo = header ? {
            text: header.innerText.substring(0, 300),
            bg: window.getComputedStyle(header).backgroundColor,
            color: window.getComputedStyle(header).color
        } : null;

        // Footer elements
        const footer = document.querySelector('footer');
        const footerInfo = footer ? {
            text: footer.innerText.substring(0, 300),
            bg: window.getComputedStyle(footer).backgroundColor,
            color: window.getComputedStyle(footer).color
        } : null;

        return {
            title: document.title,
            headerInfo,
            footerInfo,
            logoImgs,
            fonts: Array.from(fonts),
            colors: Array.from(brandColors)
        };
    });

    fs.writeFileSync('docs/prototype-screenshots/web-induk-analysis.json', JSON.stringify(info, null, 2));
    console.log('Analysis saved to docs/prototype-screenshots/web-induk-analysis.json');
    console.log('Title:', info.title);
    console.log('Logos found:', info.logoImgs);
    console.log('Header info:', info.headerInfo);
    console.log('Footer info:', info.footerInfo);

    await browser.close();
}

inspect().catch(console.error);
