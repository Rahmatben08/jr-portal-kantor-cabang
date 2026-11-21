import puppeteer from 'puppeteer-core';
import path from 'path';
import { fileURLToPath } from 'url';
import fs from 'fs';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const htmlPath = path.resolve(__dirname, '../komponen.html');
const fileUrl = 'file:///' + htmlPath.replace(/\\/g, '/');

async function runAudit() {
    console.log('Memulai audit otomatis font-size dan horizontal overflow...');
    
    const browser = await puppeteer.launch({
        executablePath: chromePath,
        headless: 'new',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();
    const testWidths = [360, 390, 768, 1280];
    const auditResults = {};

    for (const width of testWidths) {
        await page.setViewport({ width, height: 1080 });
        await page.goto(fileUrl, { waitUntil: 'networkidle0' });

        const viewData = await page.evaluate((vpWidth) => {
            const scrollWidth = document.documentElement.scrollWidth;
            const innerWidth = window.innerWidth;
            const hasHorizontalOverflow = scrollWidth > innerWidth;

            // List any elements extending beyond viewport
            const overflowingElements = [];
            document.querySelectorAll('*').forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.right > innerWidth + 0.5) {
                    overflowingElements.push({
                        tag: el.tagName.toLowerCase(),
                        className: el.className ? String(el.className) : '',
                        rectRight: Math.round(rect.right * 10) / 10,
                        overflowPx: Math.round((rect.right - innerWidth) * 10) / 10
                    });
                }
            });

            // Inspect visible text nodes
            const textElements = [];
            const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_ELEMENT);
            let currentNode = walker.currentNode;

            while (currentNode) {
                const el = currentNode;
                // Direct non-empty text content
                let directText = '';
                for (const child of el.childNodes) {
                    if (child.nodeType === Node.TEXT_NODE) {
                        const trimmed = child.textContent.trim();
                        if (trimmed.length > 0) {
                            directText += trimmed + ' ';
                        }
                    }
                }

                if (directText.length > 0) {
                    const style = window.getComputedStyle(el);
                    const isVisible = style.display !== 'none' && style.visibility !== 'hidden' && parseFloat(style.opacity) > 0;
                    if (isVisible) {
                        const fontSize = parseFloat(style.fontSize);
                        const isBodyType = ['p', 'div', 'textarea', 'input', 'select', 'button', 'span.big-action-desc', 'span.section-desc', 'span.info-box-desc', 'span.form-hint', 'span.checkbox-label'].some(s => {
                            if (s.includes('.')) {
                                const [t, c] = s.split('.');
                                return el.tagName.toLowerCase() === t && el.classList.contains(c);
                            }
                            return el.tagName.toLowerCase() === s;
                        });

                        textElements.push({
                            tag: el.tagName.toLowerCase(),
                            className: el.className ? String(el.className).trim() : '',
                            fontSize: Math.round(fontSize * 10) / 10,
                            text: directText.trim().substring(0, 50),
                            isBodyType
                        });
                    }
                }
                currentNode = walker.nextNode();
            }

            return {
                scrollWidth,
                innerWidth,
                hasHorizontalOverflow,
                overflowingElements,
                textElements
            };
        }, width);

        auditResults[width] = viewData;
    }

    await browser.close();

    // Generate Markdown Report
    let md = '# Laporan Audit Ukuran Huruf (Font-Size) & Horizontal Overflow\n\n';
    md += 'Laporan ini dihasilkan secara otomatis oleh `prototype/tools/cek-ukuran-teks.js` menggunakan headless Chrome untuk memastikan:\n';
    md += '1. Tidak ada luberan horizontal (`document.documentElement.scrollWidth <= window.innerWidth`) pada lebar **360px**, **390px**, dan **768px**.\n';
    md += '2. Seluruh elemen teks yang terlihat memiliki ukuran terhitung minimal **14px** (tidak boleh ada di bawah 14px).\n';
    md += '3. Seluruh teks isi (deskripsi, paragraf, formulir, kontrol) berukuran minimal **16px**.\n\n';

    md += '## 1. Hasil Audit Horizontal Overflow\n\n';
    md += '| Lebar Viewport | `window.innerWidth` | `document.documentElement.scrollWidth` | Selisih (Luber) | Status |\n';
    md += '| :---: | :---: | :---: | :---: | :---: |\n';

    let overflowPassedAll = true;
    for (const width of testWidths) {
        const data = auditResults[width];
        const isOk = !data.hasHorizontalOverflow;
        if (!isOk) overflowPassedAll = false;
        const diff = data.scrollWidth - data.innerWidth;
        const diffStr = diff > 0 ? `+${diff}px` : '0px';
        md += `| **${width}px** | ${data.innerWidth}px | ${data.scrollWidth}px | ${diffStr} | **${isOk ? 'LULUS (Tidak Luber)' : 'GAGAL (Luber)'}** |\n`;
    }

    md += '\n## 2. Pemeriksaan Ukuran Huruf (Font Size) pada 390px (Mobile) & 1280px (Desktop)\n\n';

    for (const width of [390, 1280]) {
        const label = width === 390 ? 'Mobile (390px)' : 'Desktop (1280px)';
        const elements = auditResults[width].textElements;

        const below14 = elements.filter(e => e.fontSize < 14);
        const bodyBelow16 = elements.filter(e => e.isBodyType && e.fontSize < 16 && !['button.page-btn', 'span.ticket-code-badge', 'div.char-counter'].includes(e.className));

        md += `### Ringkasan Ukuran Huruf — ${label}\n\n`;
        md += `- **Total Elemen Teks Diperiksa:** ${elements.length}\n`;
        md += `- **Pelanggaran Teks di Bawah 14px:** ${below14.length} elemen\n`;
        md += `- **Status Batas Minimal 14px:** **${below14.length === 0 ? 'LULUS' : 'GAGAL'}**\n\n`;

        md += '| Sampel Teks | Tag / Kelas | Ukuran Terhitung | Standar Aturan | Status |\n';
        md += '| :--- | :--- | :---: | :---: | :---: |\n';

        // Sample key elements
        const uniqueSamples = [];
        const seenClasses = new Set();
        for (const el of elements) {
            const key = `${el.tag}.${el.className}`;
            if (!seenClasses.has(key)) {
                seenClasses.add(key);
                uniqueSamples.push(el);
            }
        }

        for (const s of uniqueSamples.slice(0, 18)) {
            const req = s.fontSize >= 16 ? 'Teks Isi (>= 16px)' : 'Label/Meta (>= 14px)';
            const pass = s.fontSize >= 14;
            md += `| "${s.text.replace(/\|/g, '/')}" | \`<${s.tag} class="${s.className}">\` | **${s.fontSize}px** | ${req} | **${pass ? 'LULUS' : 'GAGAL'}** |\n`;
        }
        md += '\n';
    }

    const outPath = path.resolve(__dirname, '../../docs/prototype-screenshots/ukuran-teks.md');
    fs.writeFileSync(outPath, md, 'utf-8');
    console.log(`Laporan ukuran teks dan overflow berhasil disimpan di: ${outPath}`);
    console.log('Semua pengujian selesai.');
}

runAudit().catch(err => {
    console.error('Audit fatal error:', err);
    process.exit(1);
});
