# Full Fase 3 High-Fidelity Screens Generator for Figma

svg_emblem = '''<svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
  <circle cx="22" cy="22" r="21" fill="#016DB7" stroke="#004D85" stroke-width="1"/>
  <circle cx="22" cy="22" r="18" fill="none" stroke="#FFFFFF" stroke-width="1.8"/>
  <path d="M16 11 C13 11 11 13 11 16 C11 20 16 23 16 27 C16 29 14.5 31 12.5 31 C11 31 9.5 30 9 28.5" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
  <circle cx="16" cy="15" r="2.2" fill="#FFFFFF"/>
  <path d="M22 10 L22 34" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
  <path d="M22 16 C25 16 28 17.5 29 20 C30 22 29 24.5 27 26 C25 27.5 23 28 22 28" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
  <path d="M22 22 C26 22 31 23.5 32 26 C33 28.5 31 31 27 32.5 C24 33.5 22 33 22 33" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
  <circle cx="28" cy="23" r="2" fill="#FFFFFF"/>
</svg>'''.replace('\n', ' ')

js_code = f"""
// 1. Load Fonts
await figma.loadFontAsync({{ family: 'Public Sans', style: 'Regular' }});
await figma.loadFontAsync({{ family: 'Public Sans', style: 'Medium' }});
await figma.loadFontAsync({{ family: 'Public Sans', style: 'SemiBold' }});
await figma.loadFontAsync({{ family: 'Public Sans', style: 'Bold' }});

// 2. Switch to Page 02 Desain Layar Hi-Fi (Fase 3)
const targetPage = figma.root.children.find(p => p.name.includes("Fase 3")) || figma.currentPage;
await figma.setCurrentPageAsync(targetPage);

// Clear old children on target page
for (const child of targetPage.children) {{
  child.remove();
}}

// Helper colors
const rgb = (r, g, b) => ({{ r: r/255, g: g/255, b: b/255 }});
const solid = (color, opacity = 1) => [{{ type: 'SOLID', color, opacity }}];

const cPrimary = rgb(1, 69, 125);       // #01457D Corporate Blue (WCAG AAA 8.52:1)
const cPrimaryHover = rgb(0, 50, 108);  // #00326C Navy (11.20:1)
const cAccent = rgb(1, 109, 183);       // #016DB7 Logo Blue
const cSoftSky = rgb(240, 249, 255);    // #F0F9FF Sky 50
const cCanvas = rgb(248, 250, 252);     // #F8FAFC
const cSurface = rgb(255, 255, 255);    // #FFFFFF
const cInk = rgb(15, 23, 42);           // #0F172A
const cInkSecondary = rgb(71, 85, 105); // #475569
const cBorderDefault = rgb(203, 213, 225); // #CBD5E1
const cBorderSubtle = rgb(226, 232, 240);  // #E2E8F0
const cBorderStrong = rgb(100, 116, 139);  // #64748B
const cSuccess = rgb(22, 163, 74);      // #16A34A
const cWarning = rgb(217, 119, 6);      // #D97706
const cDanger = rgb(220, 38, 38);       // #DC2626

function createText(text, fontStyle = 'Regular', fontSize = 16, color = cInk) {{
  const t = figma.createText();
  t.fontName = {{ family: 'Public Sans', style: fontStyle }};
  t.fontSize = fontSize;
  t.characters = text;
  t.fills = solid(color);
  return t;
}}

// Rule 12c: resize() before textAutoResize
function createWrappingText(text, fontStyle = 'Regular', fontSize = 14, color = cInk, fixedWidth = 590) {{
  const t = figma.createText();
  t.fontName = {{ family: 'Public Sans', style: fontStyle }};
  t.fontSize = fontSize;
  t.characters = text;
  t.fills = solid(color);
  t.resize(fixedWidth, 20);
  t.textAutoResize = 'HEIGHT';
  return t;
}}

function createEmblem() {{
  const node = figma.createNodeFromSvg('{svg_emblem}');
  node.name = "Logo Emblem Resmi PT Jasa Raharja (Persero)";
  return node;
}}

function createHeaderDesktop() {{
  const header = figma.createAutoLayout('HORIZONTAL', {{
    itemSpacing: 32,
    paddingLeft: 48,
    paddingRight: 48,
    paddingTop: 14,
    paddingBottom: 14
  }});
  header.fills = solid(cSurface);
  header.strokes = solid(cBorderDefault);
  header.strokeWeight = 1;
  header.resize(1280, 76);
  header.primaryAxisAlignItems = 'SPACE_BETWEEN';
  header.counterAxisAlignItems = 'CENTER';

  const brandGroup = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 14, counterAxisAlignItems: 'CENTER' }});
  brandGroup.appendChild(createEmblem());
  const titleCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 2 }});
  titleCol.appendChild(createText('Portal Informasi Kantor Cabang', 'Bold', 18, cPrimary));
  titleCol.appendChild(createText('PT Jasa Raharja (Persero) (contoh)', 'Regular', 14, cInkSecondary));
  brandGroup.appendChild(titleCol);
  header.appendChild(brandGroup);

  const navGroup = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24, counterAxisAlignItems: 'CENTER' }});
  navGroup.appendChild(createText('Kantor Cabang', 'Bold', 15, cPrimary));
  navGroup.appendChild(createText('Panduan Santunan', 'Medium', 15, cInk));
  navGroup.appendChild(createText('Layanan Konsultasi', 'Medium', 15, cInk));
  navGroup.appendChild(createText('Dasar Hukum', 'Medium', 15, cInk));
  navGroup.appendChild(createText('FAQ', 'Medium', 15, cInk));
  navGroup.appendChild(createText('Lacak Tiket', 'Medium', 15, cInk));
  header.appendChild(navGroup);
  return header;
}}

function createFooterDesktop() {{
  const footer = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 20, paddingLeft: 48, paddingRight: 48, paddingTop: 32, paddingBottom: 32 }});
  footer.fills = solid(cSurface);
  footer.strokes = solid(cBorderDefault);
  footer.strokeWeight = 1;
  footer.resize(1280, 240);
  footer.layoutSizingVertical = 'HUG';

  const fBrandRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 16, counterAxisAlignItems: 'MIN' }});
  fBrandRow.appendChild(createEmblem());
  const fTextCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 4 }});
  fTextCol.appendChild(createText('PT Jasa Raharja (Persero)', 'Bold', 16, cInk));
  fTextCol.appendChild(createWrappingText('Melaksanakan Asuransi Kecelakaan Penumpang Alat Angkutan Umum dan Asuransi Tanggung Jawab Menurut Hukum Terhadap Pihak Ketiga sebagaimana diatur UU No. 33 & 34 Tahun 1964 berikut peraturan pelaksanaannya (contoh).', 'Regular', 14, cInkSecondary, 1150));
  fBrandRow.appendChild(fTextCol);
  footer.appendChild(fBrandRow);

  const contactRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 32 }});
  contactRow.appendChild(createText('Kantor Pusat: Jl. H. R. Rasuna Said Kav. C-2 Kuningan, Jakarta 12920 (contoh)', 'Regular', 14, cInkSecondary));
  contactRow.appendChild(createText('Contact Center: 1500020 (contoh)', 'Medium', 14, cPrimary));
  contactRow.appendChild(createText('SMS/WA: 081210500500 (contoh)', 'Medium', 14, cPrimary));
  footer.appendChild(contactRow);

  const fNavRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24 }});
  fNavRow.appendChild(createText('Kebijakan Privasi', 'Medium', 14, cInkSecondary));
  fNavRow.appendChild(createText('Dasar Hukum', 'Medium', 14, cInkSecondary));
  fNavRow.appendChild(createText('Penafian Penelitian', 'Medium', 14, cInkSecondary));
  fNavRow.appendChild(createText('Tanya Jawab (FAQ)', 'Medium', 14, cInkSecondary));
  fNavRow.appendChild(createText('Kanal Resmi Jasa Raharja', 'Medium', 14, cInkSecondary));
  footer.appendChild(fNavRow);
  return footer;
}}

function createBanner(width = 1280) {{
  const b = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 8, paddingLeft: 24, paddingRight: 24, paddingTop: 8, paddingBottom: 8 }});
  b.fills = solid(rgb(238, 242, 255));
  b.strokes = solid(rgb(199, 210, 254));
  b.strokeWeight = 1;
  b.resize(width, 36);
  b.appendChild(createText('Prototipe penelitian — Bukan situs resmi PT Jasa Raharja', 'Medium', 14, rgb(67, 56, 202)));
  return b;
}}

// ==========================================
// 1. SCREEN: 01-BERANDA (DESKTOP 1280px)
// ==========================================
const screenBerandaDesk = figma.createAutoLayout('VERTICAL', {{ name: '01-Beranda-Desktop (1280px)', itemSpacing: 0 }});
screenBerandaDesk.fills = solid(cCanvas);
screenBerandaDesk.resize(1280, 100);
screenBerandaDesk.layoutSizingVertical = 'HUG';
screenBerandaDesk.x = 100;
screenBerandaDesk.y = 100;

screenBerandaDesk.appendChild(createBanner(1280));
screenBerandaDesk.appendChild(createHeaderDesktop());

// Hero
const hero = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 20, paddingLeft: 48, paddingRight: 48, paddingTop: 48, paddingBottom: 48 }});
hero.fills = solid(cSurface);
hero.strokes = solid(cBorderSubtle);
hero.strokeWeight = 1;
hero.resize(1280, 240);
hero.layoutSizingVertical = 'HUG';
hero.appendChild(createText('Cari kantor cabang dan pahami langkah awal pengajuan santunan', 'Bold', 28, cInk));
hero.appendChild(createWrappingText('Portal terpadu untuk pencarian alamat kantor operasional, jam layanan per hari, panduan syarat dokumen santunan, dan konsultasi interaktif pemohon.', 'Regular', 16, cInkSecondary, 1000));

const searchRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 12, counterAxisAlignItems: 'CENTER' }});
const searchInput = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 16, paddingRight: 16, paddingTop: 12, paddingBottom: 12 }});
searchInput.fills = solid(cSurface);
searchInput.strokes = solid(cBorderStrong);
searchInput.strokeWeight = 1;
searchInput.cornerRadius = 6;
searchInput.resize(600, 48);
searchInput.appendChild(createText('Ketik nama kota, cabang, atau provinsi (misal: Palembang, Medan)...', 'Regular', 15, cInkSecondary));
searchRow.appendChild(searchInput);

const searchBtn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 24, paddingRight: 24, paddingTop: 12, paddingBottom: 12 }});
searchBtn.fills = solid(cPrimary);
searchBtn.cornerRadius = 6;
searchBtn.appendChild(createText('Cari Kantor', 'SemiBold', 16, cSurface));
searchRow.appendChild(searchBtn);
hero.appendChild(searchRow);
screenBerandaDesk.appendChild(hero);

// Dua Jalur Beranda Polos
const pSection = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 32, paddingLeft: 48, paddingRight: 48, paddingTop: 40, paddingBottom: 40 }});
pSection.fills = solid(cCanvas);
pSection.resize(1280, 280);
pSection.layoutSizingVertical = 'HUG';

const p1 = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24, counterAxisAlignItems: 'CENTER' }});
p1.primaryAxisAlignItems = 'SPACE_BETWEEN';
p1.resize(1184, 80);
const p1Text = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
p1Text.appendChild(createText('Jalur 1 — Informasi & Layanan Kantor Cabang Operasional', 'Bold', 20, cPrimary));
p1Text.appendChild(createWrappingText('Dapatkan alamat lengkap, nomor kontak terverifikasi, serta jam operasional per hari dengan status Buka, Tutup, atau Belum Dikonfirmasi secara transparan.', 'Regular', 15, cInkSecondary, 880));
p1.appendChild(p1Text);
const p1Btn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 20, paddingRight: 20, paddingTop: 10, paddingBottom: 10 }});
p1Btn.fills = solid(cPrimary);
p1Btn.cornerRadius = 6;
p1Btn.appendChild(createText('Buka Direktori Kantor →', 'SemiBold', 15, cSurface));
p1.appendChild(p1Btn);
pSection.appendChild(p1);

const pDiv = figma.createRectangle();
pDiv.resize(1184, 1);
pDiv.fills = solid(cBorderDefault);
pSection.appendChild(pDiv);

const p2 = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24, counterAxisAlignItems: 'CENTER' }});
p2.primaryAxisAlignItems = 'SPACE_BETWEEN';
p2.resize(1184, 80);
const p2Text = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
p2Text.appendChild(createText('Jalur 2 — Panduan Hak Santunan & Layanan Konsultasi Cepat', 'Bold', 20, cPrimary));
p2Text.appendChild(createWrappingText('Identifikasi jaminan santunan UU 33/34 Tahun 1964 melalui wizard 3 langkah sederhana, atau buat tiket konsultasi dengan kode KS-XXXX dan 6-digit PIN rahasia.', 'Regular', 15, cInkSecondary, 880));
p2.appendChild(p2Text);
const p2Btn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 20, paddingRight: 20, paddingTop: 10, paddingBottom: 10 }});
p2Btn.fills = solid(cSurface);
p2Btn.strokes = solid(cPrimary);
p2Btn.strokeWeight = 1.5;
p2Btn.cornerRadius = 6;
p2Btn.appendChild(createText('Mulai Panduan Wizard →', 'SemiBold', 15, cPrimary));
p2.appendChild(p2Btn);
pSection.appendChild(p2);
screenBerandaDesk.appendChild(pSection);

screenBerandaDesk.appendChild(createFooterDesktop());
targetPage.appendChild(screenBerandaDesk);

// ==========================================
// 2. SCREEN: 01-BERANDA (MOBILE 390px)
// ==========================================
const screenBerandaMobile = figma.createAutoLayout('VERTICAL', {{ name: '01-Beranda-Mobile (390px)', itemSpacing: 0 }});
screenBerandaMobile.fills = solid(cCanvas);
screenBerandaMobile.resize(390, 100);
screenBerandaMobile.layoutSizingVertical = 'HUG';
screenBerandaMobile.x = 1480;
screenBerandaMobile.y = 100;

const bMob = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 8, paddingLeft: 16, paddingRight: 16, paddingTop: 8, paddingBottom: 8 }});
bMob.fills = solid(rgb(238, 242, 255));
bMob.strokes = solid(rgb(199, 210, 254));
bMob.strokeWeight = 1;
bMob.resize(390, 48);
bMob.appendChild(createWrappingText('Prototipe penelitian — Bukan situs resmi PT Jasa Raharja', 'Medium', 12, rgb(67, 56, 202), 358));
screenBerandaMobile.appendChild(bMob);

const hMob = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 12, paddingLeft: 16, paddingRight: 16, paddingTop: 12, paddingBottom: 12 }});
hMob.fills = solid(cSurface);
hMob.strokes = solid(cBorderDefault);
hMob.strokeWeight = 1;
hMob.resize(390, 68);
hMob.primaryAxisAlignItems = 'SPACE_BETWEEN';
hMob.counterAxisAlignItems = 'CENTER';

const mbBrand = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 10, counterAxisAlignItems: 'CENTER' }});
mbBrand.appendChild(createEmblem());
const mbTitle = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 2 }});
mbTitle.appendChild(createText('Portal Kantor Cabang', 'Bold', 15, cPrimary));
mbTitle.appendChild(createText('Jasa Raharja (contoh)', 'Regular', 12, cInkSecondary));
mbBrand.appendChild(mbTitle);
hMob.appendChild(mbBrand);

const mBtn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 10, paddingRight: 10, paddingTop: 6, paddingBottom: 6 }});
mBtn.fills = solid(cCanvas);
mBtn.strokes = solid(cBorderDefault);
mBtn.strokeWeight = 1;
mBtn.cornerRadius = 6;
mBtn.appendChild(createText('Menu ☰', 'SemiBold', 13, cInk));
hMob.appendChild(mBtn);
screenBerandaMobile.appendChild(hMob);

const heroM = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 14, paddingLeft: 16, paddingRight: 16, paddingTop: 20, paddingBottom: 20 }});
heroM.fills = solid(cSurface);
heroM.strokes = solid(cBorderSubtle);
heroM.strokeWeight = 1;
heroM.resize(390, 200);
heroM.layoutSizingVertical = 'HUG';

heroM.appendChild(createWrappingText('Cari kantor cabang dan pahami langkah awal pengajuan santunan', 'Bold', 20, cInk, 358));
heroM.appendChild(createWrappingText('Portal terpadu alamat operasional, jam layanan per hari, dan konsultasi pemohon.', 'Regular', 14, cInkSecondary, 358));

const sInM = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10 }});
sInM.fills = solid(cSurface);
sInM.strokes = solid(cBorderStrong);
sInM.strokeWeight = 1;
sInM.cornerRadius = 6;
sInM.resize(358, 42);
sInM.appendChild(createText('Cari kantor / kota...', 'Regular', 14, cInkSecondary));
heroM.appendChild(sInM);

const sBtnM = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 16, paddingRight: 16, paddingTop: 10, paddingBottom: 10, counterAxisAlignItems: 'CENTER' }});
sBtnM.fills = solid(cPrimary);
sBtnM.cornerRadius = 6;
sBtnM.resize(358, 42);
sBtnM.primaryAxisAlignItems = 'CENTER';
sBtnM.appendChild(createText('Cari Kantor Cabang Terdekat', 'SemiBold', 15, cSurface));
heroM.appendChild(sBtnM);
screenBerandaMobile.appendChild(heroM);

// Mobile Pathways
const mPath = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 18, paddingLeft: 16, paddingRight: 16, paddingTop: 20, paddingBottom: 20 }});
mPath.fills = solid(cCanvas);
mPath.resize(390, 240);
mPath.layoutSizingVertical = 'HUG';

const mp1 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 8 }});
mp1.appendChild(createText('Jalur 1 — Informasi Kantor Cabang', 'Bold', 16, cPrimary));
mp1.appendChild(createWrappingText('Alamat, kontak terverifikasi, dan jam operasional per hari (Buka/Tutup/Belum Dikonfirmasi).', 'Regular', 13, cInkSecondary, 358));
const mp1Btn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 8, paddingBottom: 8, counterAxisAlignItems: 'CENTER' }});
mp1Btn.fills = solid(cPrimary);
mp1Btn.cornerRadius = 6;
mp1Btn.appendChild(createText('Buka Direktori Kantor →', 'SemiBold', 14, cSurface));
mp1.appendChild(mp1Btn);
mPath.appendChild(mp1);

const mDiv = figma.createRectangle();
mDiv.resize(358, 1);
mDiv.fills = solid(cBorderDefault);
mPath.appendChild(mDiv);

const mp2 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 8 }});
mp2.appendChild(createText('Jalur 2 — Panduan Hak Santunan', 'Bold', 16, cPrimary));
mp2.appendChild(createWrappingText('Identifikasi hak jaminan santunan UU 33/34 Tahun 1964 melalui wizard 3 langkah sederhana.', 'Regular', 13, cInkSecondary, 358));
const mp2Btn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 8, paddingBottom: 8, counterAxisAlignItems: 'CENTER' }});
mp2Btn.fills = solid(cSurface);
mp2Btn.strokes = solid(cPrimary);
mp2Btn.strokeWeight = 1.5;
mp2Btn.cornerRadius = 6;
mp2Btn.appendChild(createText('Mulai Panduan Wizard →', 'SemiBold', 14, cPrimary));
mp2.appendChild(mp2Btn);
mPath.appendChild(mp2);
screenBerandaMobile.appendChild(mPath);

targetPage.appendChild(screenBerandaMobile);

// ==========================================
// 3. SCREEN: 03-DETAIL-KANTOR (DESKTOP 1280px)
// ==========================================
const screenDetailDesk = figma.createAutoLayout('VERTICAL', {{ name: '03-Detail-Kantor-Desktop (1280px)', itemSpacing: 0 }});
screenDetailDesk.fills = solid(cCanvas);
screenDetailDesk.resize(1280, 100);
screenDetailDesk.layoutSizingVertical = 'HUG';
screenDetailDesk.x = 1970;
screenDetailDesk.y = 100;

screenDetailDesk.appendChild(createBanner(1280));
screenDetailDesk.appendChild(createHeaderDesktop());

// Content Area
const dContent = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 }});
dContent.fills = solid(cCanvas);
dContent.resize(1280, 500);
dContent.layoutSizingVertical = 'HUG';

// Breadcrumb
dContent.appendChild(createText('Beranda / Direktori Kantor / Cabang Palembang (contoh)', 'Regular', 14, cInkSecondary));

// Title row with Verified Badge
const dTitleRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 16, counterAxisAlignItems: 'CENTER' }});
dTitleRow.appendChild(createText('Kantor Cabang Palembang', 'Bold', 26, cPrimary));

const vBadge = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 10, paddingRight: 10, paddingTop: 4, paddingBottom: 4 }});
vBadge.fills = solid(rgb(240, 253, 244));
vBadge.strokes = solid(rgb(187, 247, 208));
vBadge.strokeWeight = 1;
vBadge.cornerRadius = 12;
vBadge.appendChild(createText('✓ Terverifikasi', 'SemiBold', 13, rgb(21, 128, 61)));
dTitleRow.appendChild(vBadge);
dContent.appendChild(dTitleRow);

// Info & Hours Grid
const dGrid = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 32 }});

// Left: Info Card
const dInfoCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 16, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 }});
dInfoCard.fills = solid(cSurface);
dInfoCard.strokes = solid(cBorderDefault);
dInfoCard.strokeWeight = 1;
dInfoCard.cornerRadius = 8;
dInfoCard.resize(560, 260);

dInfoCard.appendChild(createText('Informasi Operasional Kantor', 'Bold', 18, cInk));
dInfoCard.appendChild(createWrappingText('Alamat: Jl. Contoh No. 1, Kota Palembang, Sumatera Selatan (contoh)', 'Regular', 15, cInk, 510));
dInfoCard.appendChild(createText('Nomor Telepon: (0711) 312345 (contoh)', 'Regular', 15, cInk));
dInfoCard.appendChild(createText('Email Resmi: palembang@jasaraharja.co.id (contoh)', 'Regular', 15, cPrimary));

const dCtaBtn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 20, paddingRight: 20, paddingTop: 10, paddingBottom: 10 }});
dCtaBtn.fills = solid(cPrimary);
dCtaBtn.cornerRadius = 6;
dCtaBtn.appendChild(createText('Ajukan Konsultasi ke Cabang Ini', 'SemiBold', 15, cSurface));
dInfoCard.appendChild(dCtaBtn);
dGrid.appendChild(dInfoCard);

// Right: Hours Schedule Card
const dHoursCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 12, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 }});
dHoursCard.fills = solid(cSurface);
dHoursCard.strokes = solid(cBorderDefault);
dHoursCard.strokeWeight = 1;
dHoursCard.cornerRadius = 8;
dHoursCard.resize(592, 260);

dHoursCard.appendChild(createText('Jadwal Layanan Mingguan (contoh)', 'Bold', 18, cInk));

const days = [
  {{ day: 'Senin', time: '08:00 - 16:00 WIB', status: 'Buka', color: cSuccess }},
  {{ day: 'Selasa', time: '08:00 - 16:00 WIB', status: 'Buka', color: cSuccess }},
  {{ day: 'Rabu', time: '08:00 - 16:00 WIB', status: 'Buka', color: cSuccess }},
  {{ day: 'Kamis', time: '08:00 - 16:00 WIB', status: 'Buka', color: cSuccess }},
  {{ day: 'Jumat', time: '08:00 - 16:30 WIB', status: 'Buka', color: cSuccess }},
  {{ day: 'Sabtu', time: 'Tutup', status: 'Tutup', color: cDanger }},
  {{ day: 'Minggu / Libur', time: 'Tutup', status: 'Tutup', color: cDanger }}
];

for (const d of days) {{
  const dRow = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER' }});
  dRow.primaryAxisAlignItems = 'SPACE_BETWEEN';
  dRow.resize(544, 20);
  dRow.appendChild(createText(d.day, 'Medium', 14, cInk));
  dRow.appendChild(createText(d.time, 'Regular', 14, cInkSecondary));
  dRow.appendChild(createText(d.status, 'SemiBold', 14, d.color));
  dHoursCard.appendChild(dRow);
}}
dGrid.appendChild(dHoursCard);
dContent.appendChild(dGrid);
screenDetailDesk.appendChild(dContent);

screenDetailDesk.appendChild(createFooterDesktop());
targetPage.appendChild(screenDetailDesk);

// ==========================================
// 4. SCREEN: 06-PANDUAN-HASIL (DESKTOP 1280px)
// ==========================================
const screenPanduanDesk = figma.createAutoLayout('VERTICAL', {{ name: '06-Panduan-Hasil-Desktop (1280px)', itemSpacing: 0 }});
screenPanduanDesk.fills = solid(cCanvas);
screenPanduanDesk.resize(1280, 100);
screenPanduanDesk.layoutSizingVertical = 'HUG';
screenPanduanDesk.x = 3350;
screenPanduanDesk.y = 100;

screenPanduanDesk.appendChild(createBanner(1280));
screenPanduanDesk.appendChild(createHeaderDesktop());

// Panduan Content
const pContent = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 }});
pContent.fills = solid(cCanvas);
pContent.resize(1280, 500);
pContent.layoutSizingVertical = 'HUG';

// Stepper
const stepRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 16, counterAxisAlignItems: 'CENTER' }});
stepRow.appendChild(createText('Langkah 1: Jenis Kejadian ✓', 'Medium', 14, cPrimary));
stepRow.appendChild(createText('→', 'Regular', 14, cInkSecondary));
stepRow.appendChild(createText('Langkah 2: Alat Angkutan ✓', 'Medium', 14, cPrimary));
stepRow.appendChild(createText('→', 'Regular', 14, cInkSecondary));
stepRow.appendChild(createText('Langkah 3: Hasil & Panduan Syarat (Aktif)', 'Bold', 14, cPrimary));
pContent.appendChild(stepRow);

pContent.appendChild(createText('Hasil Analisis: Jaminan Santunan Korban Kecelakaan Lalu Lintas', 'Bold', 26, cPrimary));

// Summary Card
const sumCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 16, paddingLeft: 28, paddingRight: 28, paddingTop: 24, paddingBottom: 24 }});
sumCard.fills = solid(cSoftSky);
sumCard.strokes = solid(cAccent);
sumCard.strokeWeight = 1.5;
sumCard.cornerRadius = 8;
sumCard.resize(1184, 160);

sumCard.appendChild(createText('Berdasarkan UU No. 34 Tahun 1964, kejadian ini terindikasi dijamin santunan (contoh):', 'SemiBold', 16, cPrimary));

const benefitRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 48 }});
const b1 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 4 }});
b1.appendChild(createText('Santunan Biaya Rawatan (Maksimal)', 'Regular', 13, cInkSecondary));
b1.appendChild(createText('Rp 20.000.000 (contoh)', 'Bold', 22, cPrimary));
benefitRow.appendChild(b1);

const b2 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 4 }});
b2.appendChild(createText('Batas Waktu Pengajuan Berkas', 'Regular', 13, cInkSecondary));
b2.appendChild(createText('6 Bulan sejak kejadian (contoh)', 'Bold', 22, cWarning));
benefitRow.appendChild(b2);
sumCard.appendChild(benefitRow);
pContent.appendChild(sumCard);

// Document Checklist
const docCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 14, paddingLeft: 28, paddingRight: 28, paddingTop: 24, paddingBottom: 24 }});
docCard.fills = solid(cSurface);
docCard.strokes = solid(cBorderDefault);
docCard.strokeWeight = 1;
docCard.cornerRadius = 8;
docCard.resize(1184, 180);

docCard.appendChild(createText('Dokumen Wajib yang Perlu Disiapkan:', 'Bold', 18, cInk));
docCard.appendChild(createText('1. Laporan Polisi (LP) dari unit laka lantas setempat (contoh)', 'Regular', 15, cInk));
docCard.appendChild(createText('2. KTP korban / pemohon dan Kartu Keluarga (KK) yang masih berlaku (contoh)', 'Regular', 15, cInk));
docCard.appendChild(createText('3. Kuitansi asli biaya pengobatan & resume medis resmi dari rumah sakit (contoh)', 'Regular', 15, cInk));
pContent.appendChild(docCard);

screenPanduanDesk.appendChild(pContent);
screenPanduanDesk.appendChild(createFooterDesktop());
targetPage.appendChild(screenPanduanDesk);

return {{
  status: 'SUCCESS',
  createdCount: targetPage.children.length,
  screens: targetPage.children.map(c => ({{ id: c.id, name: c.name, width: c.width, height: c.height }})),
  pageName: targetPage.name
}};
"""

with open('prototype/tools/figma_fase3_all_screens.js', 'w', encoding='utf-8') as f:
    f.write(js_code)

print("Generated prototype/tools/figma_fase3_all_screens.js, length:", len(js_code))
