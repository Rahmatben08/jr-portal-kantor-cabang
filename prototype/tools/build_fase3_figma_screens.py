# Script to generate Figma Hi-Fi Screens for Fase 3 (Beranda Desktop 1280 & Mobile 390)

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

function createWrappingText(text, fontStyle = 'Regular', fontSize = 14, color = cInk, fixedWidth = 590) {{
  const t = figma.createText();
  t.fontName = {{ family: 'Public Sans', style: fontStyle }};
  t.fontSize = fontSize;
  t.characters = text;
  t.fills = solid(color);
  t.textAutoResize = 'HEIGHT';
  t.resize(fixedWidth, 20);
  return t;
}}

function createEmblem() {{
  const node = figma.createNodeFromSvg('{svg_emblem}');
  node.name = "Logo Emblem Resmi PT Jasa Raharja (Persero)";
  return node;
}}

// ==========================================
// 1. SCREEN: 01-BERANDA (DESKTOP 1280px)
// ==========================================
const screenBerandaDesk = figma.createAutoLayout('VERTICAL', {{
  name: '01-Beranda-Desktop (1280px)',
  itemSpacing: 0
}});
screenBerandaDesk.fills = solid(cCanvas);
screenBerandaDesk.resize(1280, 100);
screenBerandaDesk.layoutSizingVertical = 'HUG';
screenBerandaDesk.x = 100;
screenBerandaDesk.y = 100;

// 1.1 Banner Penelitian
const bannerDesk = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 8, paddingLeft: 48, paddingRight: 48, paddingTop: 8, paddingBottom: 8 }});
bannerDesk.fills = solid(rgb(238, 242, 255));
bannerDesk.strokes = solid(rgb(199, 210, 254));
bannerDesk.strokeWeight = 1;
bannerDesk.resize(1280, 36);
bannerDesk.appendChild(createText('Prototipe penelitian — Bukan situs resmi PT Jasa Raharja', 'Medium', 14, rgb(67, 56, 202)));
screenBerandaDesk.appendChild(bannerDesk);

// 1.2 Header Bar
const headerDesk = figma.createAutoLayout('HORIZONTAL', {{
  itemSpacing: 32,
  paddingLeft: 48,
  paddingRight: 48,
  paddingTop: 14,
  paddingBottom: 14
}});
headerDesk.fills = solid(cSurface);
headerDesk.strokes = solid(cBorderDefault);
headerDesk.strokeWeight = 1;
headerDesk.resize(1280, 76);
headerDesk.primaryAxisAlignItems = 'SPACE_BETWEEN';
headerDesk.counterAxisAlignItems = 'CENTER';

const brandGroup = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 14, counterAxisAlignItems: 'CENTER' }});
brandGroup.appendChild(createEmblem());
const titleCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 2 }});
titleCol.appendChild(createText('Portal Informasi Kantor Cabang', 'Bold', 18, cPrimary));
titleCol.appendChild(createText('PT Jasa Raharja (Persero) (contoh)', 'Regular', 14, cInkSecondary));
brandGroup.appendChild(titleCol);
headerDesk.appendChild(brandGroup);

const navGroup = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24, counterAxisAlignItems: 'CENTER' }});
navGroup.appendChild(createText('Kantor Cabang', 'Bold', 15, cPrimary));
navGroup.appendChild(createText('Panduan Santunan', 'Medium', 15, cInk));
navGroup.appendChild(createText('Layanan Konsultasi', 'Medium', 15, cInk));
navGroup.appendChild(createText('Dasar Hukum', 'Medium', 15, cInk));
navGroup.appendChild(createText('FAQ', 'Medium', 15, cInk));
navGroup.appendChild(createText('Lacak Tiket', 'Medium', 15, cInk));
headerDesk.appendChild(navGroup);
screenBerandaDesk.appendChild(headerDesk);

// 1.3 Hero Section (Pencarian Cepat)
const heroSection = figma.createAutoLayout('VERTICAL', {{
  itemSpacing: 20,
  paddingLeft: 48,
  paddingRight: 48,
  paddingTop: 48,
  paddingBottom: 48
}});
heroSection.fills = solid(cSurface);
heroSection.strokes = solid(cBorderSubtle);
heroSection.strokeWeight = 1;
heroSection.resize(1280, 260);

heroSection.appendChild(createText('Cari kantor cabang dan pahami langkah awal pengajuan santunan', 'Bold', 28, cInk));
heroSection.appendChild(createWrappingText('Portal terpadu untuk pencarian alamat kantor operasional, jam layanan per hari, panduan syarat dokumen santunan, dan konsultasi interaktif pemohon.', 'Regular', 16, cInkSecondary, 1000));

// Form Search Box
const searchRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 12, counterAxisAlignItems: 'CENTER' }});
const searchInput = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 16, paddingRight: 16, paddingTop: 12, paddingBottom: 12, counterAxisAlignItems: 'CENTER' }});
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
heroSection.appendChild(searchRow);
screenBerandaDesk.appendChild(heroSection);

// 1.4 Dua Jalur Beranda Polos (Tanpa Kotak, Pemisah Tipis)
const pathwaysSection = figma.createAutoLayout('VERTICAL', {{
  itemSpacing: 32,
  paddingLeft: 48,
  paddingRight: 48,
  paddingTop: 40,
  paddingBottom: 40
}});
pathwaysSection.fills = solid(cCanvas);
pathwaysSection.resize(1280, 280);

// Jalur 1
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
pathwaysSection.appendChild(p1);

// Thin Divider
const pDivider = figma.createRectangle();
pDivider.resize(1184, 1);
pDivider.fills = solid(cBorderDefault);
pathwaysSection.appendChild(pDivider);

// Jalur 2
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
pathwaysSection.appendChild(p2);
screenBerandaDesk.appendChild(pathwaysSection);

// 1.5 Berita & Himbauan
const newsSection = figma.createAutoLayout('VERTICAL', {{
  itemSpacing: 20,
  paddingLeft: 48,
  paddingRight: 48,
  paddingTop: 36,
  paddingBottom: 40
}});
newsSection.fills = solid(cSurface);
newsSection.strokes = solid(cBorderSubtle);
newsSection.strokeWeight = 1;
newsSection.resize(1280, 320);

newsSection.appendChild(createText('Berita & Informasi Pelayanan Terkini', 'Bold', 22, cInk));

const newsCardsRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24 }});
const newsData = [
  {{ title: 'Sosialisasi Keselamatan Lalu Lintas Bersama Korlantas Polri (contoh)', date: '18 Nov 2026', desc: 'Jasa Raharja memperkuat integrasi digital untuk percepatan validasi laporan kepolisian secara terpadu.' }},
  {{ title: 'Peningkatan Pelayanan Kantor Cabang Wilayah Sumatera Selatan (contoh)', date: '16 Nov 2026', desc: 'Kantor Cabang Palembang membuka kanal konsultasi pemohon yang terhubung langsung dengan sistem tiket.' }},
  {{ title: 'Tata Cara Pengajuan Santunan Korban Kecelakaan Angkutan Umum (contoh)', date: '14 Nov 2026', desc: 'Simak dokumen wajib dan alur pelaporan agar proses santunan dapat dicairkan tepat waktu dan transparan.' }}
];

for (const n of newsData) {{
  const nCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 10, paddingLeft: 20, paddingRight: 20, paddingTop: 18, paddingBottom: 18 }});
  nCard.fills = solid(cCanvas);
  nCard.strokes = solid(cBorderDefault);
  nCard.strokeWeight = 1;
  nCard.cornerRadius = 8;
  nCard.resize(378, 180);

  const nDate = createText(n.date + ' (contoh)', 'Regular', 12, cInkSecondary);
  const nTitle = createWrappingText(n.title, 'Bold', 15, cPrimary, 338);
  const nDesc = createWrappingText(n.desc, 'Regular', 13, cInkSecondary, 338);
  nCard.appendChild(nDate);
  nCard.appendChild(nTitle);
  nCard.appendChild(nDesc);
  newsCardsRow.appendChild(nCard);
}}
newsSection.appendChild(newsCardsRow);
screenBerandaDesk.appendChild(newsSection);

// 1.6 Footer Institusional Resmi Sesuai Web Induk
const footerDesk = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 20, paddingLeft: 48, paddingRight: 48, paddingTop: 32, paddingBottom: 32 }});
footerDesk.fills = solid(cSurface);
footerDesk.strokes = solid(cBorderDefault);
footerDesk.strokeWeight = 1;
footerDesk.resize(1280, 240);
footerDesk.layoutSizingVertical = 'HUG';

const fBrandRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 16, counterAxisAlignItems: 'MIN' }});
fBrandRow.appendChild(createEmblem());
const fTextCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 4 }});
fTextCol.appendChild(createText('PT Jasa Raharja (Persero)', 'Bold', 16, cInk));
fTextCol.appendChild(createWrappingText('Melaksanakan Asuransi Kecelakaan Penumpang Alat Angkutan Umum dan Asuransi Tanggung Jawab Menurut Hukum Terhadap Pihak Ketiga sebagaimana diatur UU No. 33 & 34 Tahun 1964 berikut peraturan pelaksanaannya (contoh).', 'Regular', 14, cInkSecondary, 1150));
fBrandRow.appendChild(fTextCol);
footerDesk.appendChild(fBrandRow);

const contactRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 32 }});
contactRow.appendChild(createText('Kantor Pusat: Jl. H. R. Rasuna Said Kav. C-2 Kuningan, Jakarta 12920 (contoh)', 'Regular', 14, cInkSecondary));
contactRow.appendChild(createText('Contact Center: 1500020 (contoh)', 'Medium', 14, cPrimary));
contactRow.appendChild(createText('SMS/WA: 081210500500 (contoh)', 'Medium', 14, cPrimary));
footerDesk.appendChild(contactRow);

const fNavRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24 }});
fNavRow.appendChild(createText('Kebijakan Privasi', 'Medium', 14, cInkSecondary));
fNavRow.appendChild(createText('Dasar Hukum', 'Medium', 14, cInkSecondary));
fNavRow.appendChild(createText('Penafian Penelitian', 'Medium', 14, cInkSecondary));
fNavRow.appendChild(createText('Tanya Jawab (FAQ)', 'Medium', 14, cInkSecondary));
fNavRow.appendChild(createText('Kanal Resmi Jasa Raharja', 'Medium', 14, cInkSecondary));
footerDesk.appendChild(fNavRow);

screenBerandaDesk.appendChild(footerDesk);
targetPage.appendChild(screenBerandaDesk);

// ==========================================
// 2. SCREEN: 01-BERANDA (MOBILE 390px)
// ==========================================
const screenBerandaMobile = figma.createAutoLayout('VERTICAL', {{
  name: '01-Beranda-Mobile (390px)',
  itemSpacing: 0
}});
screenBerandaMobile.fills = solid(cCanvas);
screenBerandaMobile.resize(390, 100);
screenBerandaMobile.layoutSizingVertical = 'HUG';
screenBerandaMobile.x = 1480;
screenBerandaMobile.y = 100;

// 2.1 Mobile Banner
const bannerMob = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 8, paddingLeft: 16, paddingRight: 16, paddingTop: 8, paddingBottom: 8 }});
bannerMob.fills = solid(rgb(238, 242, 255));
bannerMob.strokes = solid(rgb(199, 210, 254));
bannerMob.strokeWeight = 1;
bannerMob.resize(390, 48);
bannerMob.appendChild(createWrappingText('Prototipe penelitian — Bukan situs resmi PT Jasa Raharja', 'Medium', 12, rgb(67, 56, 202), 358));
screenBerandaMobile.appendChild(bannerMob);

// 2.2 Mobile Header
const headerMob = figma.createAutoLayout('HORIZONTAL', {{
  itemSpacing: 12,
  paddingLeft: 16,
  paddingRight: 16,
  paddingTop: 12,
  paddingBottom: 12
}});
headerMob.fills = solid(cSurface);
headerMob.strokes = solid(cBorderDefault);
headerMob.strokeWeight = 1;
headerMob.resize(390, 68);
headerMob.primaryAxisAlignItems = 'SPACE_BETWEEN';
headerMob.counterAxisAlignItems = 'CENTER';

const mobBrand = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 10, counterAxisAlignItems: 'CENTER' }});
mobBrand.appendChild(createEmblem());
const mobTitleCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 2 }});
mobTitleCol.appendChild(createText('Portal Kantor Cabang', 'Bold', 15, cPrimary));
mobTitleCol.appendChild(createText('Jasa Raharja (contoh)', 'Regular', 12, cInkSecondary));
mobBrand.appendChild(mobTitleCol);
headerMob.appendChild(mobBrand);

const menuBtn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 10, paddingRight: 10, paddingTop: 6, paddingBottom: 6 }});
menuBtn.fills = solid(cCanvas);
menuBtn.strokes = solid(cBorderDefault);
menuBtn.strokeWeight = 1;
menuBtn.cornerRadius = 6;
menuBtn.appendChild(createText('Menu ☰', 'SemiBold', 13, cInk));
headerMob.appendChild(menuBtn);
screenBerandaMobile.appendChild(headerMob);

// 2.3 Mobile Hero
const heroMob = figma.createAutoLayout('VERTICAL', {{
  itemSpacing: 16,
  paddingLeft: 16,
  paddingRight: 16,
  paddingTop: 24,
  paddingBottom: 24
}});
heroMob.fills = solid(cSurface);
heroMob.strokes = solid(cBorderSubtle);
heroMob.strokeWeight = 1;
heroMob.resize(390, 240);

heroMob.appendChild(createWrappingText('Cari kantor cabang dan pahami langkah awal pengajuan santunan', 'Bold', 20, cInk, 358));
heroMob.appendChild(createWrappingText('Portal terpadu alamat operasional, jam layanan per hari, dan konsultasi pemohon.', 'Regular', 14, cInkSecondary, 358));

const searchInputMob = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10 }});
searchInputMob.fills = solid(cSurface);
searchInputMob.strokes = solid(cBorderStrong);
searchInputMob.strokeWeight = 1;
searchInputMob.cornerRadius = 6;
searchInputMob.resize(358, 42);
searchInputMob.appendChild(createText('Cari kantor / kota...', 'Regular', 14, cInkSecondary));
heroMob.appendChild(searchInputMob);

const searchBtnMob = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 16, paddingRight: 16, paddingTop: 10, paddingBottom: 10, counterAxisAlignItems: 'CENTER' }});
searchBtnMob.fills = solid(cPrimary);
searchBtnMob.cornerRadius = 6;
searchBtnMob.resize(358, 42);
searchBtnMob.primaryAxisAlignItems = 'CENTER';
searchBtnMob.appendChild(createText('Cari Kantor Cabang Terdekat', 'SemiBold', 15, cSurface));
heroMob.appendChild(searchBtnMob);
screenBerandaMobile.appendChild(heroMob);

// 2.4 Mobile Pathways
const mobPathways = figma.createAutoLayout('VERTICAL', {{
  itemSpacing: 20,
  paddingLeft: 16,
  paddingRight: 16,
  paddingTop: 24,
  paddingBottom: 24
}});
mobPathways.fills = solid(cCanvas);
mobPathways.resize(390, 280);

const mobP1 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 8 }});
mobP1.appendChild(createText('Jalur 1 — Informasi Kantor Cabang', 'Bold', 16, cPrimary));
mobP1.appendChild(createWrappingText('Alamat, kontak terverifikasi, dan jam operasional per hari (Buka/Tutup/Belum Dikonfirmasi).', 'Regular', 13, cInkSecondary, 358));
const mobP1Btn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 8, paddingBottom: 8, counterAxisAlignItems: 'CENTER' }});
mobP1Btn.fills = solid(cPrimary);
mobP1Btn.cornerRadius = 6;
mobP1Btn.appendChild(createText('Buka Direktori Kantor →', 'SemiBold', 14, cSurface));
mobP1.appendChild(mobP1Btn);
mobPathways.appendChild(mobP1);

const mobDiv = figma.createRectangle();
mobDiv.resize(358, 1);
mobDiv.fills = solid(cBorderDefault);
mobPathways.appendChild(mobDiv);

const mobP2 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 8 }});
mobP2.appendChild(createText('Jalur 2 — Panduan Hak Santunan', 'Bold', 16, cPrimary));
mobP2.appendChild(createWrappingText('Identifikasi hak jaminan santunan UU 33/34 Tahun 1964 melalui wizard 3 langkah sederhana.', 'Regular', 13, cInkSecondary, 358));
const mobP2Btn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 8, paddingBottom: 8, counterAxisAlignItems: 'CENTER' }});
mobP2Btn.fills = solid(cSurface);
mobP2Btn.strokes = solid(cPrimary);
mobP2Btn.strokeWeight = 1.5;
mobP2Btn.cornerRadius = 6;
mobP2Btn.appendChild(createText('Mulai Panduan Wizard →', 'SemiBold', 14, cPrimary));
mobP2.appendChild(mobP2Btn);
mobPathways.appendChild(mobP2);
screenBerandaMobile.appendChild(mobPathways);

// 2.5 Mobile Footer
const mobFooter = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 14, paddingLeft: 16, paddingRight: 16, paddingTop: 24, paddingBottom: 24 }});
mobFooter.fills = solid(cSurface);
mobFooter.strokes = solid(cBorderDefault);
mobFooter.strokeWeight = 1;
mobFooter.resize(390, 300);
mobFooter.layoutSizingVertical = 'HUG';

const mobFBrand = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 10, counterAxisAlignItems: 'CENTER' }});
mobFBrand.appendChild(createEmblem());
mobFBrand.appendChild(createText('PT Jasa Raharja (Persero)', 'Bold', 15, cInk));
mobFooter.appendChild(mobFBrand);

mobFooter.appendChild(createWrappingText('Melaksanakan Asuransi UU No. 33 & 34 Tahun 1964 (contoh).', 'Regular', 13, cInkSecondary, 358));
mobFooter.appendChild(createText('Contact Center: 1500020 (contoh)', 'Medium', 13, cPrimary));
mobFooter.appendChild(createText('SMS/WA: 081210500500 (contoh)', 'Medium', 13, cPrimary));

const mobFLinks = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
mobFLinks.appendChild(createText('• Kebijakan Privasi', 'Medium', 13, cInkSecondary));
mobFLinks.appendChild(createText('• Dasar Hukum', 'Medium', 13, cInkSecondary));
mobFLinks.appendChild(createText('• Tanya Jawab (FAQ)', 'Medium', 13, cInkSecondary));
mobFooter.appendChild(mobFLinks);

screenBerandaMobile.appendChild(mobFooter);
targetPage.appendChild(screenBerandaMobile);

return {{
  status: 'SUCCESS',
  screens: [
    {{ id: screenBerandaDesk.id, name: screenBerandaDesk.name, width: screenBerandaDesk.width, height: screenBerandaDesk.height }},
    {{ id: screenBerandaMobile.id, name: screenBerandaMobile.name, width: screenBerandaMobile.width, height: screenBerandaMobile.height }}
  ],
  pageName: targetPage.name
}};
"""

with open('prototype/tools/figma_fase3_screens.js', 'w', encoding='utf-8') as f:
    f.write(js_code)

print("Generated prototype/tools/figma_fase3_screens.js, length:", len(js_code))
