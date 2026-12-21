import crypto from 'node:crypto';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import puppeteer from 'puppeteer-core';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, '../..');
const baseUrl = (process.argv[2] || process.env.BASE_URL || 'http://127.0.0.1:8031').replace(/\/$/, '');
const outDir = path.join(repoRoot, 'docs/evidence/screenshots');
const executablePath = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

fs.mkdirSync(outDir, { recursive: true });

// Baca DEMO_PASSWORD dan DEMO_TOTP_SECRET dari .env tanpa pernah mencetak nilainya
const readEnvFile = (envPath) => {
    const map = {};
    if (!fs.existsSync(envPath)) return map;
    for (const line of fs.readFileSync(envPath, 'utf8').split(/\r?\n/)) {
        const trimmed = line.trim();
        if (!trimmed || trimmed.startsWith('#')) continue;
        const eq = trimmed.indexOf('=');
        if (eq === -1) continue;
        const key = trimmed.slice(0, eq).trim();
        let val = trimmed.slice(eq + 1).trim();
        if ((val.startsWith('"') && val.endsWith('"')) || (val.startsWith("'") && val.endsWith("'"))) {
            val = val.slice(1, -1);
        }
        map[key] = val;
    }
    return map;
};

const envVars = readEnvFile(path.join(repoRoot, '.env'));
const demoPassword = process.env.DEMO_PASSWORD || envVars.DEMO_PASSWORD || '';
const demoTotpSecret = process.env.DEMO_TOTP_SECRET || envVars.DEMO_TOTP_SECRET || '';

if (!demoPassword || !demoTotpSecret) {
    console.error('DEMO_PASSWORD atau DEMO_TOTP_SECRET tidak tersedia di .env / env.');
    process.exit(1);
}

// Implementasi RFC 6238 TOTP (HMAC-SHA1, langkah 30 detik, 6 digit, Base32) dengan node:crypto
const base32Decode = (input) => {
    const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    const clean = input.toUpperCase().replace(/=+$/, '').replace(/\s+/g, '');
    let bits = 0;
    let value = 0;
    const bytes = [];
    for (const ch of clean) {
        const idx = alphabet.indexOf(ch);
        if (idx === -1) throw new Error('Karakter Base32 tidak valid');
        value = (value << 5) | idx;
        bits += 5;
        if (bits >= 8) {
            bytes.push((value >>> (bits - 8)) & 0xff);
            bits -= 8;
        }
    }
    return Buffer.from(bytes);
};

let lastTotpCode = null;
const generateTotp = async (secretBase32) => {
    const stepSeconds = 30;
    const compute = () => {
        const nowSec = Math.floor(Date.now() / 1000);
        const remaining = stepSeconds - (nowSec % stepSeconds);
        const counter = Math.floor(nowSec / stepSeconds);
        const buf = Buffer.alloc(8);
        buf.writeUInt32BE(Math.floor(counter / 0x100000000), 0);
        buf.writeUInt32BE(counter >>> 0, 4);
        const key = base32Decode(secretBase32);
        const hmac = crypto.createHmac('sha1', key).update(buf).digest();
        const offset = hmac[hmac.length - 1] & 0x0f;
        const code = ((hmac[offset] & 0x7f) << 24)
            | ((hmac[offset + 1] & 0xff) << 16)
            | ((hmac[offset + 2] & 0xff) << 8)
            | (hmac[offset + 3] & 0xff);
        return { code: String(code % 1_000_000).padStart(6, '0'), remaining };
    };

    let { code, remaining } = compute();
    if (remaining < 3 || code === lastTotpCode) {
        await new Promise((r) => setTimeout(r, (remaining + 0.5) * 1000));
        ({ code } = compute());
    }
    lastTotpCode = code;
    return code;
};

const shot = async (page, filename, width, height, fullPage = true) => {
    await page.setViewport({ width, height });
    await new Promise((r) => setTimeout(r, 250));
    const audit = await page.evaluate(() => {
        const txt = document.body?.innerText || '';
        const doc = document.documentElement;
        return {
            overflowX: doc.scrollWidth > doc.clientWidth,
            scrollWidth: doc.scrollWidth,
            clientWidth: doc.clientWidth,
            hasKsUat: txt.includes('KS-UAT'),
            hasRealAdminEmail: txt.includes('admin@jasaraharja.co.id'),
            hasFiktif: txt.includes('Data Fiktif'),
            hasDisclaimerText: txt.includes('Prototipe penelitian, bukan situs resmi PT Jasa Raharja'),
        };
    });
    if (audit.hasKsUat || audit.hasRealAdminEmail) {
        throw new Error(`Audit gagal pada ${filename}: ${JSON.stringify(audit)}`);
    }
    const dest = path.join(outDir, filename);
    await page.screenshot({ path: dest, fullPage });
    console.log(`Captured: ${filename} | overflowX=${audit.overflowX} (${audit.scrollWidth}/${audit.clientWidth}) | fiktif=${audit.hasFiktif} | disclaimer=${audit.hasDisclaimerText}`);
};

const capturePublicBoth = async (browser, url, baseName, prepareFn = null) => {
    for (const [w, h] of [[1280, 800], [390, 844]]) {
        const ctx = await browser.createBrowserContext();
        const page = await ctx.newPage();
        await page.setViewport({ width: w, height: h });
        await page.goto(url, { waitUntil: 'networkidle0' });
        if (prepareFn) {
            await prepareFn(page);
        }
        await shot(page, `${baseName}-${w}.png`, w, h, true);
        await ctx.close();
    }
};

const stateDir = fs.mkdtempSync(path.join(os.tmpdir(), 'jr-shot-state-'));

const saveStorageState = async (page, role) => {
    const cookies = await page.cookies();
    const storage = await page.evaluate(() => ({ ...localStorage }));
    fs.writeFileSync(path.join(stateDir, `${role}.json`), JSON.stringify({ cookies, storage }), 'utf8');
};

const loadStorageState = async (page, role) => {
    const raw = JSON.parse(fs.readFileSync(path.join(stateDir, `${role}.json`), 'utf8'));
    if (raw.cookies?.length) {
        await page.setCookie(...raw.cookies);
    }
};

const loginAdmin = async (browser, role, email, with2fa, captureEmptyScreens = false) => {
    const ctx = await browser.createBrowserContext();
    const page = await ctx.newPage();
    await page.setViewport({ width: 1280, height: 800 });

    await page.goto(`${baseUrl}/admin/login`, { waitUntil: 'networkidle0' });
    await page.waitForSelector('input[type="email"]');

    if (captureEmptyScreens) {
        await shot(page, '09-login-admin-1280.png', 1280, 800, true);
    }

    await page.type('input[type="email"]', email);
    await page.type('input[type="password"]', demoPassword);
    await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle0', timeout: 20000 }).catch(() => null),
        page.click('button[type="submit"]'),
    ]);
    await new Promise((r) => setTimeout(r, 800));

    if (with2fa) {
        // Pastikan bukan halaman penyiapan 2FA (QR/secret)
        const hasQrOrSetup = await page.evaluate(() => {
            const txt = document.body.innerText.toLowerCase();
            return txt.includes('kode pemulihan') && txt.includes('pindai') || Boolean(document.querySelector('svg[data-qr], img[alt*="QR"]'));
        });
        if (hasQrOrSetup) {
            throw new Error(`Akun ${email} masuk ke halaman penyiapan 2FA, bukan tantangan 2FA.`);
        }

        if (captureEmptyScreens) {
            await shot(page, '10-tantangan-2fa-1280.png', 1280, 800, true);
        }

        const totpCode = await generateTotp(demoTotpSecret);
        const codeInput = await page.$('input[autocomplete="one-time-code"], input[name*="code"], input[type="text"], input[inputmode="numeric"]');
        if (!codeInput) {
            throw new Error(`Input tantangan 2FA tidak ditemukan untuk ${email}`);
        }
        await codeInput.type(totpCode);
        await Promise.all([
            page.waitForNavigation({ waitUntil: 'networkidle0', timeout: 20000 }).catch(() => null),
            page.click('button[type="submit"]'),
        ]);
        await new Promise((r) => setTimeout(r, 800));
    }

    if (page.url().includes('/login') || page.url().includes('multi-factor')) {
        throw new Error(`Login gagal untuk ${email}; URL saat ini: ${page.url()}`);
    }

    await saveStorageState(page, role);
    await ctx.close();
};

const browser = await puppeteer.launch({
    executablePath,
    headless: true,
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
});

try {
    // 01-04: halaman publik statis / direktori / profil kantor
    await capturePublicBoth(browser, `${baseUrl}/`, '01-beranda');
    await capturePublicBoth(browser, `${baseUrl}/kantor?keyword=palmbang`, '02-direktori-palmbang');
    await capturePublicBoth(browser, `${baseUrl}/kantor?keyword=simulasi`, '03-direktori-simulasi');
    await capturePublicBoth(browser, `${baseUrl}/kantor/demo-cabang-palembang`, '04-profil-kantor-official');

    // 05: hasil wizard (korban meninggal, angkutan jalan)
    const runWizard = async (page) => {
        await page.waitForFunction(() => Boolean(window.Livewire));
        await page.evaluate(() => {
            const btns = Array.from(document.querySelectorAll('button'));
            const fatal = btns.find((b) => (b.getAttribute('wire:click') || '').toLowerCase().includes('fatal') || b.innerText.toLowerCase().includes('meninggal'));
            if (fatal) fatal.click();
        });
        await new Promise((r) => setTimeout(r, 400));
        await page.evaluate(() => document.querySelector('[wire\\:click="proceedToStep2"]')?.click());
        await page.waitForFunction(() => Boolean(document.querySelector('[wire\\:click="proceedToStep3"]')));
        await page.evaluate(() => {
            const els = Array.from(document.querySelectorAll('[wire\\:click="chooseCoverage(\'road_traffic\')"]'));
            const vis = els.find((el) => el.offsetParent !== null) || els[0];
            vis?.click();
        });
        await new Promise((r) => setTimeout(r, 400));
        await page.evaluate(() => document.querySelector('[wire\\:click="proceedToStep3"]')?.click());
        await page.waitForFunction(() => document.body.innerText.includes('terverifikasi') || document.body.innerText.includes('Pasal'));
    };
    await capturePublicBoth(browser, `${baseUrl}/panduan-santunan`, '05-hasil-wizard', runWizard);

    // 06: formulir konsultasi
    await capturePublicBoth(browser, `${baseUrl}/konsultasi`, '06-formulir-konsultasi');

    // 07: kirim tiket baru & screenshot konfirmasi kode tiket + PIN (1280 & 390)
    let createdTicketCode = null;
    let createdPin = null;
    {
        const ctx = await browser.createBrowserContext();
        const page = await ctx.newPage();
        await page.setViewport({ width: 1280, height: 800 });
        await page.goto(`${baseUrl}/konsultasi`, { waitUntil: 'networkidle0' });
        await page.waitForFunction(() => Boolean(window.Livewire));

        const palembangOfficeId = await page.evaluate(() => {
            const sel = document.querySelector('[wire\\:model="office_id"]');
            const opt = Array.from(sel.options).find((o) => o.text.includes('Palembang')) || Array.from(sel.options).find((o) => o.value);
            return opt ? opt.value : '';
        });
        await page.select('[wire\\:model="office_id"]', palembangOfficeId);
        const firstTopic = await page.evaluate(() => {
            const sel = document.querySelector('[wire\\:model="topic"]');
            const opt = Array.from(sel.options).find((o) => o.value);
            return opt ? opt.value : '';
        });
        await page.select('[wire\\:model="topic"]', firstTopic);
        await page.type('[wire\\:model="subject"]', 'Simulasi pertanyaan prosedur pengajuan santunan');
        await page.type('[wire\\:model\\.live="body"]', 'Mohon informasi kelengkapan berkas pengajuan santunan kecelakaan lalu lintas untuk simulasi uji tampilan.');
        await page.type('[wire\\:model="requester_name"]', 'Penguji Simulasi');
        await page.type('[wire\\:model="requester_phone"]', '080000000000');
        await page.type('[wire\\:model="requester_email"]', 'penguji.simulasi@example.test');
        await page.click('[wire\\:model="consent"]');
        await new Promise((r) => setTimeout(r, 400));

        await Promise.all([
            page.waitForNavigation({ waitUntil: 'networkidle0', timeout: 20000 }),
            page.click('button[type="submit"]'),
        ]);

        const extracted = await page.evaluate(() => {
            const txt = document.body.innerText;
            const ticketMatch = txt.match(/KS-\d{8}-[A-Z0-9]{4}/);
            const pinSection = txt.split(/PIN rahasia/i)[1] || '';
            const spacedPinMatch = pinSection.match(/(\d)\s+(\d)\s+(\d)\s+(\d)\s+(\d)\s+(\d)/);
            const solidPinMatch = pinSection.match(/\b(\d{6})\b/);
            const pin = spacedPinMatch
                ? spacedPinMatch.slice(1, 7).join('')
                : (solidPinMatch ? solidPinMatch[1] : null);
            return {
                ticketCode: ticketMatch ? ticketMatch[0] : null,
                pin,
            };
        });
        createdTicketCode = extracted.ticketCode;
        createdPin = extracted.pin;
        console.log(`Created ticket: ${createdTicketCode} (PIN length: ${createdPin ? createdPin.length : 0})`);

        await shot(page, '07-konfirmasi-tiket-pin-1280.png', 1280, 800, true);
        await shot(page, '07-konfirmasi-tiket-pin-390.png', 390, 844, true);
        await ctx.close();
    }

    // 09 & 10 & login semua peran (@example.test)
    await loginAdmin(browser, 'super_admin', 'superadmin.demo@example.test', true, true);
    await loginAdmin(browser, 'branch_admin', 'admin.cabang.demo@example.test', true, false);
    await loginAdmin(browser, 'officer', 'petugas.demo@example.test', false, false);

    // 11 & 12: kotak masuk tiket + detail tiket (officer), dan balas tiket baru agar 08 bisa tampilkan balasan + form rating
    let targetDetailUrl = null;
    {
        const ctx = await browser.createBrowserContext();
        const page = await ctx.newPage();
        await page.setViewport({ width: 1280, height: 800 });
        await loadStorageState(page, 'officer');

        await page.goto(`${baseUrl}/admin/consultations`, { waitUntil: 'networkidle0' });
        await shot(page, '11-kotak-masuk-tiket-1280.png', 1280, 800, true);

        // Buka detail tiket yang baru dibuat (atau baris pertama di tabel)
        targetDetailUrl = await page.evaluate((code) => {
            const links = Array.from(document.querySelectorAll('a[href*="/admin/consultations/"]'));
            if (code) {
                const match = links.find((a) => a.innerText.includes(code));
                if (match) return match.href;
            }
            return links[0] ? links[0].href : null;
        }, createdTicketCode);

        if (!targetDetailUrl) {
            throw new Error('Tidak menemukan tautan detail tiket di /admin/consultations');
        }

        await page.goto(targetDetailUrl, { waitUntil: 'networkidle0' });

        // Tambah catatan internal agar tampak di 12-detail-tiket-1280.png
        const inlineTextarea = await page.$('textarea[placeholder*="Tulis balasan untuk pemohon"]');
        if (inlineTextarea) {
            await inlineTextarea.type('Catatan internal simulasi: verifikasi kelengkapan berkas awal telah dicatat.');
            await page.evaluate(() => {
                const btn = Array.from(document.querySelectorAll('button')).find((b) => b.innerText.includes('Simpan catatan internal'));
                btn?.click();
            });
            await new Promise((r) => setTimeout(r, 1500));
        }

        await shot(page, '12-detail-tiket-1280.png', 1280, 800, true);

        // Balas tiket baru sebagai officer agar 08-lacak-tiket menampilkan balasan petugas + form rating
        if (createdTicketCode && createdPin) {
            const replyBox = await page.$('textarea[placeholder*="Tulis balasan untuk pemohon"]');
            if (replyBox) {
                await replyBox.type('Terima kasih telah menghubungi kantor kami. Silakan menyiapkan surat keterangan kepolisian, identitas ahli waris, dan rekam medis resmi.');
                await page.evaluate(() => {
                    const btn = Array.from(document.querySelectorAll('button')).find((b) => b.innerText.includes('Kirim balasan ke pemohon'));
                    btn?.click();
                });
                await new Promise((r) => setTimeout(r, 1500));
            }
        }
        await ctx.close();
    }

    // 08: lacak tiket dengan balasan petugas dan form rating (1280 & 390)
    if (createdTicketCode && createdPin) {
        const trackFn = async (page) => {
            await page.waitForFunction(() => Boolean(window.Livewire));
            await page.type('#track-code', createdTicketCode);
            const width = page.viewport().width;
            if (width >= 1024) {
                const boxes = await page.$$('input[aria-label^="Digit PIN ke-"]');
                for (let idx = 0; idx < 6 && idx < boxes.length; idx++) {
                    await boxes[idx].type(createdPin[idx]);
                }
            } else {
                await page.type('#track-pin-mobile', createdPin);
            }
            await new Promise((r) => setTimeout(r, 300));
            await Promise.all([
                page.waitForSelector('[wire\\:click="logout"]', { timeout: 20000 }),
                page.click('main button[type="submit"]'),
            ]);
            await new Promise((r) => setTimeout(r, 600));
        };
        await capturePublicBoth(browser, `${baseUrl}/konsultasi/lacak`, '08-lacak-tiket', trackFn);
    }

    // 13 & 15: dasbor SLA & ekspor CSV agregat (super_admin)
    {
        const ctx = await browser.createBrowserContext();
        const page = await ctx.newPage();
        await page.setViewport({ width: 1280, height: 800 });
        await loadStorageState(page, 'super_admin');

        await page.goto(`${baseUrl}/admin`, { waitUntil: 'networkidle0' });
        await shot(page, '13-dasbor-sla-1280.png', 1280, 800, true);

        const cookies = await page.cookies();
        const cookieHeader = cookies.map((c) => `${c.name}=${c.value}`).join('; ');
        const csvResp = await fetch(`${baseUrl}/admin/laporan/agregat-csv`, {
            headers: { Cookie: cookieHeader },
        });
        if (!csvResp.ok) {
            throw new Error(`Gagal mengunduh CSV agregat: HTTP ${csvResp.status}`);
        }
        const csvText = await csvResp.text();
        const rows = csvText.trim().split(/\r?\n/).map((line) => line.split(','));

        const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        const tableRows = rows.map((cols, idx) => {
            const tag = idx === 0 ? 'th' : 'td';
            return `<tr>${cols.map((c) => `<${tag}>${esc(c.replace(/^"|"$/g, ''))}</${tag}>`).join('')}</tr>`;
        }).join('');

        const csvPage = await ctx.newPage();
        await csvPage.setViewport({ width: 1280, height: 800 });
        await csvPage.setContent(`<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Ekspor CSV Agregat (Data Simulasi)</title><style>body{font-family:system-ui,sans-serif;margin:24px;color:#0f172a;background:#fff}h1{font-size:18px;margin-bottom:8px}p{font-size:12px;color:#475569;margin-bottom:16px}table{border-collapse:collapse;width:100%;font-size:12px}th,td{border:1px solid #cbd5e1;padding:6px 8px;text-align:left}th{background:#f1f5f9;font-weight:600}</style></head><body><h1>Pratinjau Ekspor CSV Agregat Bebas Data Pribadi</h1><p>Sumber: GET /admin/laporan/agregat-csv (Uji Lokal)</p><table>${tableRows}</table></body></html>`, { waitUntil: 'domcontentloaded' });
        await shot(csvPage, '15-ekspor-csv-agregat-1280.png', 1280, 800, true);
        await csvPage.close();
        await ctx.close();
    }

    // 14: formulir CRUD kantor + jadwal 7 hari (branch_admin)
    {
        const ctx = await browser.createBrowserContext();
        const page = await ctx.newPage();
        await page.setViewport({ width: 1280, height: 800 });
        await loadStorageState(page, 'branch_admin');

        await page.goto(`${baseUrl}/admin/offices`, { waitUntil: 'networkidle0' });
        const editUrl = await page.evaluate(() => {
            const links = Array.from(document.querySelectorAll('a[href*="/admin/offices/"][href*="/edit"]'));
            const palembang = links.find((a) => a.closest('tr')?.innerText.includes('Palembang'));
            return (palembang || links[0])?.href || null;
        });
        if (!editUrl) {
            throw new Error('Tautan edit kantor tidak ditemukan di /admin/offices');
        }
        await page.goto(editUrl, { waitUntil: 'networkidle0' });
        await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight));
        await page.waitForFunction(() => !document.body.innerText.includes('Memuat...'), { timeout: 15000 }).catch(() => null);
        await page.evaluate(() => window.scrollTo(0, 0));
        await shot(page, '14-crud-kantor-jadwal-1280.png', 1280, 800, true);
        await ctx.close();
    }
} finally {
    await browser.close();
    fs.rmSync(stateDir, { recursive: true, force: true });
}
