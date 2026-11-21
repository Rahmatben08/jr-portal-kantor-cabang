# Complete and Flawless Fase 3 Screens Generator for Figma
# Rebuilds Page 02 Desain Layar Hi-Fi (Fase 3) with perfect Auto-Layout,
# HUG vertical sizing on all cards, zero overflow, proper table columns,
# and high-fidelity styling.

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

// 2. Target Page: 02 Desain Layar Hi-Fi (Fase 3)
const targetPage = figma.root.children.find(p => p.name.includes("Fase 3")) || figma.currentPage;
await figma.setCurrentPageAsync(targetPage);

// Clear old frames to rebuild clean, ordered layout
for (const child of [...targetPage.children]) {{
  child.remove();
}}

// Helper colors
const rgb = (r, g, b) => ({{ r: r/255, g: g/255, b: b/255 }});
const solid = (color, opacity = 1) => [{{ type: 'SOLID', color, opacity }}];

const cPrimary = rgb(1, 69, 125);       // #01457D Corporate Blue (WCAG AAA 8.52:1)
const cPrimaryHover = rgb(0, 50, 108);  // #00326C Navy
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
const cWarningBg = rgb(255, 251, 235);  // #FFFBEB
const cSuccessBg = rgb(240, 253, 244);  // #F0FDF4
const cDangerBg = rgb(254, 242, 242);   // #FEF2F2
const cSurfaceMuted = rgb(241, 245, 249); // #F1F5F9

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
  t.resize(fixedWidth, 20);
  t.textAutoResize = 'HEIGHT';
  return t;
}}

function createEmblem() {{
  const node = figma.createNodeFromSvg('{svg_emblem}');
  node.name = "Logo Emblem Resmi PT Jasa Raharja (Persero)";
  return node;
}}

function createBanner(width = 1280, text = 'Prototipe penelitian — Bukan situs resmi PT Jasa Raharja') {{
  const b = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 8, paddingLeft: 48, paddingRight: 48, paddingTop: 8, paddingBottom: 8 }});
  b.fills = solid(rgb(238, 242, 255));
  b.strokes = solid(rgb(199, 210, 254));
  b.strokeWeight = 1;
  b.resize(width, 36);
  b.appendChild(createText(text, 'Medium', 14, rgb(67, 56, 202)));
  return b;
}}

function createHeaderDesktop(activeNav = 'Kantor Cabang') {{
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
  const navs = ['Kantor Cabang', 'Panduan Santunan', 'Layanan Konsultasi', 'Dasar Hukum', 'FAQ', 'Lacak Tiket'];
  for (const n of navs) {{
    const isAct = (n === activeNav);
    navGroup.appendChild(createText(n, isAct ? 'Bold' : 'Medium', 15, isAct ? cPrimary : cInk));
  }}
  header.appendChild(navGroup);
  return header;
}}

function createFooterDesktop() {{
  const footer = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 20, paddingLeft: 48, paddingRight: 48, paddingTop: 32, paddingBottom: 32 }});
  footer.fills = solid(cSurface);
  footer.strokes = solid(cBorderDefault);
  footer.strokeWeight = 1;
  footer.resize(1280, 220);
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

// ========================================================
// 1. SCREEN: 01-BERANDA-DESKTOP (1280px)
// ========================================================
const sBeranda = figma.createAutoLayout('VERTICAL', {{ name: '01-Beranda-Desktop (1280px)', itemSpacing: 0 }});
sBeranda.fills = solid(cCanvas);
sBeranda.resize(1280, 100);
sBeranda.layoutSizingVertical = 'HUG';
sBeranda.x = 100;
sBeranda.y = 100;

sBeranda.appendChild(createBanner(1280));
sBeranda.appendChild(createHeaderDesktop('Kantor Cabang'));

const bContent = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 28, paddingLeft: 48, paddingRight: 48, paddingTop: 40, paddingBottom: 48 }});
bContent.fills = solid(cCanvas);
bContent.resize(1280, 400);
bContent.layoutSizingVertical = 'HUG';

// Hero Section
const heroCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 10 }});
heroCol.appendChild(createText('Portal Informasi Pelayanan Kantor Cabang', 'Bold', 32, cPrimary));
heroCol.appendChild(createWrappingText('Temukan kantor cabang Jasa Raharja terdekat di seluruh Indonesia, pelajari hak santunan kecelakaan lalu lintas, atau konsultasikan berkas klaim Anda secara transparan.', 'Regular', 16, cInkSecondary, 800));
bContent.appendChild(heroCol);

// Quick Search Box
const searchCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 14, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 }});
searchCard.fills = solid(cSurface);
searchCard.strokes = solid(cBorderDefault);
searchCard.strokeWeight = 1;
searchCard.cornerRadius = 8;
searchCard.resize(1184, 110);
searchCard.layoutSizingVertical = 'HUG';

searchCard.appendChild(createText('Pencarian Cepat Kantor Cabang Terdekat', 'Bold', 18, cInk));
const searchBar = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 14, counterAxisAlignItems: 'CENTER' }});
const sInp = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 12, paddingBottom: 12 }});
sInp.fills = solid(cCanvas);
sInp.strokes = solid(cBorderStrong);
sInp.strokeWeight = 1;
sInp.cornerRadius = 6;
sInp.resize(920, 46);
sInp.appendChild(createText('Ketik nama kota, kabupaten, atau alamat kantor (contoh: Palembang, Lahat)...', 'Regular', 14, cInkSecondary));
searchBar.appendChild(sInp);

const sBtn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 24, paddingRight: 24, paddingTop: 13, paddingBottom: 13 }});
sBtn.fills = solid(cPrimary);
sBtn.cornerRadius = 6;
sBtn.appendChild(createText('Cari Kantor', 'Bold', 15, cSurface));
searchBar.appendChild(sBtn);
searchCard.appendChild(searchBar);
bContent.appendChild(searchCard);

// 2 Unboxed Nav Rows (Rule 3)
const navRowsCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 16 }});
navRowsCol.resize(1184, 160);
navRowsCol.layoutSizingVertical = 'HUG';

const row1 = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER', paddingLeft: 8, paddingRight: 8, paddingTop: 16, paddingBottom: 16 }});
row1.primaryAxisAlignItems = 'SPACE_BETWEEN';
row1.strokes = solid(cBorderDefault);
row1.strokeWeight = 1;
row1.strokeTopWeight = 0;
row1.strokeLeftWeight = 0;
row1.strokeRightWeight = 0;
row1.resize(1184, 64);
const r1Left = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 2 }});
r1Left.appendChild(createText('Panduan Dokumen Santunan Kecelakaan', 'Bold', 18, cPrimary));
r1Left.appendChild(createText('Pahami alur, syarat dokumen rumah sakit/kepolisian, dan batas waktu pengajuan santunan.', 'Regular', 14, cInkSecondary));
row1.appendChild(r1Left);
row1.appendChild(createText('Buka Panduan →', 'Bold', 15, cAccent));
navRowsCol.appendChild(row1);

const row2 = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER', paddingLeft: 8, paddingRight: 8, paddingTop: 16, paddingBottom: 16 }});
row2.primaryAxisAlignItems = 'SPACE_BETWEEN';
row2.strokes = solid(cBorderDefault);
row2.strokeWeight = 1;
row2.strokeTopWeight = 0;
row2.strokeLeftWeight = 0;
row2.strokeRightWeight = 0;
row2.resize(1184, 64);
const r2Left = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 2 }});
r2Left.appendChild(createText('Kirim Konsultasi Santunan Online', 'Bold', 18, cPrimary));
r2Left.appendChild(createText('Ajukan pertanyaan atau konsultasikan kendala klaim langsung ke petugas kantor cabang terkait.', 'Regular', 14, cInkSecondary));
row2.appendChild(r2Left);
row2.appendChild(createText('Mulai Konsultasi →', 'Bold', 15, cAccent));
navRowsCol.appendChild(row2);
bContent.appendChild(navRowsCol);

sBeranda.appendChild(bContent);
sBeranda.appendChild(createFooterDesktop());
targetPage.appendChild(sBeranda);

// ========================================================
// 2. SCREEN: 01-BERANDA-MOBILE (390px)
// ========================================================
const sBerandaMob = figma.createAutoLayout('VERTICAL', {{ name: '01-Beranda-Mobile (390px)', itemSpacing: 0 }});
sBerandaMob.fills = solid(cCanvas);
sBerandaMob.resize(390, 100);
sBerandaMob.layoutSizingVertical = 'HUG';
sBerandaMob.x = 1460;
sBerandaMob.y = 100;

sBerandaMob.appendChild(createBanner(390, 'Prototipe penelitian (contoh)'));

const mobHeader = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER', paddingLeft: 16, paddingRight: 16, paddingTop: 12, paddingBottom: 12 }});
mobHeader.primaryAxisAlignItems = 'SPACE_BETWEEN';
mobHeader.fills = solid(cSurface);
mobHeader.strokes = solid(cBorderDefault);
mobHeader.strokeWeight = 1;
mobHeader.resize(390, 64);
const mbBrand = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 10, counterAxisAlignItems: 'CENTER' }});
mbBrand.appendChild(createEmblem());
const mbTitle = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 1 }});
mbTitle.appendChild(createText('Portal Kantor Cabang', 'Bold', 15, cPrimary));
mbTitle.appendChild(createText('PT Jasa Raharja (contoh)', 'Regular', 12, cInkSecondary));
mbBrand.appendChild(mbTitle);
mobHeader.appendChild(mbBrand);
mobHeader.appendChild(createText('☰ Menu', 'Bold', 14, cPrimary));
sBerandaMob.appendChild(mobHeader);

const mbContent = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 20, paddingLeft: 16, paddingRight: 16, paddingTop: 24, paddingBottom: 32 }});
mbContent.fills = solid(cCanvas);
mbContent.resize(390, 400);
mbContent.layoutSizingVertical = 'HUG';

mbContent.appendChild(createWrappingText('Portal Informasi Pelayanan Kantor Cabang', 'Bold', 22, cPrimary, 358));
mbContent.appendChild(createWrappingText('Temukan kantor cabang Jasa Raharja terdekat, pelajari hak santunan, atau ajukan konsultasi berkas klaim.', 'Regular', 14, cInkSecondary, 358));

const mbSearch = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 12 }});
const mbInp = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10 }});
mbInp.fills = solid(cSurface);
mbInp.strokes = solid(cBorderStrong);
mbInp.strokeWeight = 1;
mbInp.cornerRadius = 6;
mbInp.resize(358, 44);
mbInp.appendChild(createText('Ketik nama kota / kantor (contoh)...', 'Regular', 14, cInkSecondary));
mbSearch.appendChild(mbInp);

const mbBtn = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER', primaryAxisAlignItems: 'CENTER', paddingTop: 12, paddingBottom: 12 }});
mbBtn.fills = solid(cPrimary);
mbBtn.cornerRadius = 6;
mbBtn.resize(358, 44);
mbBtn.appendChild(createText('Cari Kantor', 'Bold', 14, cSurface));
mbSearch.appendChild(mbBtn);
mbContent.appendChild(mbSearch);

// Mobile Unboxed Links
const mbLinks = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 14 }});
const ml1 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 4, paddingBottom: 12 }});
ml1.strokes = solid(cBorderDefault);
ml1.strokeWeight = 1;
ml1.strokeTopWeight = 0;
ml1.strokeLeftWeight = 0;
ml1.strokeRightWeight = 0;
ml1.resize(358, 60);
ml1.appendChild(createText('Panduan Dokumen Santunan →', 'Bold', 16, cPrimary));
ml1.appendChild(createText('Pahami alur dan syarat berkas resmi.', 'Regular', 13, cInkSecondary));
mbLinks.appendChild(ml1);

const ml2 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 4, paddingBottom: 12 }});
ml2.strokes = solid(cBorderDefault);
ml2.strokeWeight = 1;
ml2.strokeTopWeight = 0;
ml2.strokeLeftWeight = 0;
ml2.strokeRightWeight = 0;
ml2.resize(358, 60);
ml2.appendChild(createText('Kirim Konsultasi Santunan →', 'Bold', 16, cPrimary));
ml2.appendChild(createText('Ajukan pertanyaan langsung ke petugas cabang.', 'Regular', 13, cInkSecondary));
mbLinks.appendChild(ml2);
mbContent.appendChild(mbLinks);

sBerandaMob.appendChild(mbContent);
targetPage.appendChild(sBerandaMob);

// ========================================================
// 3. SCREEN: 02-DIREKTORI-KANTOR-DESKTOP (1280px)
// ========================================================
const sDir = figma.createAutoLayout('VERTICAL', {{ name: '02-Direktori-Kantor-Desktop (1280px)', itemSpacing: 0 }});
sDir.fills = solid(cCanvas);
sDir.resize(1280, 100);
sDir.layoutSizingVertical = 'HUG';
sDir.x = 1930;
sDir.y = 100;

sDir.appendChild(createBanner(1280));
sDir.appendChild(createHeaderDesktop('Kantor Cabang'));

const dContent = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 }});
dContent.fills = solid(cCanvas);
dContent.resize(1280, 500);
dContent.layoutSizingVertical = 'HUG';

dContent.appendChild(createText('Direktori Kantor Pelayanan PT Jasa Raharja', 'Bold', 28, cPrimary));
dContent.appendChild(createText('Temukan alamat kantor cabang utama, kantor cabang, dan perwakilan di seluruh Indonesia untuk konsultasi tatap muka.', 'Regular', 15, cInkSecondary));

// Filter Bar
const filterCard = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 16, paddingLeft: 20, paddingRight: 20, paddingTop: 16, paddingBottom: 16, counterAxisAlignItems: 'CENTER' }});
filterCard.fills = solid(cSurface);
filterCard.strokes = solid(cBorderDefault);
filterCard.strokeWeight = 1;
filterCard.cornerRadius = 8;
filterCard.resize(1184, 76);
filterCard.layoutSizingVertical = 'HUG';

const fInp1 = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10 }});
fInp1.fills = solid(cCanvas);
fInp1.strokes = solid(cBorderStrong);
fInp1.strokeWeight = 1;
fInp1.cornerRadius = 6;
fInp1.resize(380, 42);
fInp1.appendChild(createText('Cari nama kantor atau kota...', 'Regular', 14, cInkSecondary));
filterCard.appendChild(fInp1);

const fInp2 = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10 }});
fInp2.fills = solid(cCanvas);
fInp2.strokes = solid(cBorderStrong);
fInp2.strokeWeight = 1;
fInp2.cornerRadius = 6;
fInp2.resize(260, 42);
fInp2.appendChild(createText('Provinsi: Sumatera Selatan (contoh)', 'Regular', 14, cInk));
filterCard.appendChild(fInp2);

const fInp3 = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10 }});
fInp3.fills = solid(cCanvas);
fInp3.strokes = solid(cBorderStrong);
fInp3.strokeWeight = 1;
fInp3.cornerRadius = 6;
fInp3.resize(240, 42);
fInp3.appendChild(createText('Kategori: Semua (contoh)', 'Regular', 14, cInk));
filterCard.appendChild(fInp3);

const fBtn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 20, paddingRight: 20, paddingTop: 11, paddingBottom: 11 }});
fBtn.fills = solid(cPrimary);
fBtn.cornerRadius = 6;
fBtn.appendChild(createText('Terapkan Filter', 'Bold', 14, cSurface));
filterCard.appendChild(fBtn);
dContent.appendChild(filterCard);

// 3 Office Cards
const dGrid = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24 }});
dGrid.resize(1184, 260);
dGrid.layoutSizingVertical = 'HUG';

const offices = [
  {{ name: 'Kantor Cabang Palembang (contoh)', type: 'Cabang Utama', verif: true, addr: 'Jl. Kolonel H. Barlian No. 12, KM 5.5, Palembang (contoh)', tel: '(0711) 412345 (contoh)' }},
  {{ name: 'Kantor Perwakilan Lahat (contoh)', type: 'Kantor Perwakilan', verif: true, addr: 'Jl. Mayor Ruslan No. 45, Lahat, Sumatera Selatan (contoh)', tel: '(0731) 321890 (contoh)' }},
  {{ name: 'Kantor Perwakilan Baturaja (contoh)', type: 'Kantor Perwakilan', verif: false, addr: 'Jl. Lintas Sumatera No. 88, Baturaja, OKU (contoh)', tel: '(0735) 21567 (contoh)' }}
];

for (const o of offices) {{
  const card = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 12, paddingLeft: 20, paddingRight: 20, paddingTop: 20, paddingBottom: 20 }});
  card.fills = solid(cSurface);
  card.strokes = solid(cBorderDefault);
  card.strokeWeight = 1;
  card.cornerRadius = 8;
  card.resize(378, 250);
  card.layoutSizingVertical = 'HUG';

  const cTop = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER' }});
  cTop.primaryAxisAlignItems = 'SPACE_BETWEEN';
  cTop.resize(338, 24);

  const tBadge = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 }});
  tBadge.fills = solid(cSoftSky);
  tBadge.cornerRadius = 4;
  tBadge.appendChild(createText(o.type, 'Medium', 12, cPrimary));
  cTop.appendChild(tBadge);

  const vBadge = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 }});
  vBadge.fills = solid(o.verif ? cSuccessBg : cWarningBg);
  vBadge.cornerRadius = 4;
  vBadge.appendChild(createText(o.verif ? 'Terverifikasi ✓' : 'Belum Dikonfirmasi ⚠', 'Bold', 12, o.verif ? cSuccess : cWarning));
  cTop.appendChild(vBadge);
  card.appendChild(cTop);

  card.appendChild(createText(o.name, 'Bold', 16, cInk));
  card.appendChild(createWrappingText(o.addr, 'Regular', 14, cInkSecondary, 338));
  card.appendChild(createText('Telp: ' + o.tel, 'Regular', 14, cInkSecondary));

  const oBtn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 9, paddingBottom: 9 }});
  oBtn.fills = solid(cPrimary);
  oBtn.cornerRadius = 6;
  oBtn.appendChild(createText('Lihat Profil & Jam Layanan →', 'Medium', 13, cSurface));
  card.appendChild(oBtn);

  dGrid.appendChild(card);
}}
dContent.appendChild(dGrid);

sDir.appendChild(dContent);
sDir.appendChild(createFooterDesktop());
targetPage.appendChild(sDir);

// ========================================================
// 4. SCREEN: 03-DETAIL-KANTOR-DESKTOP (1280px)
// ========================================================
const sDetail = figma.createAutoLayout('VERTICAL', {{ name: '03-Detail-Kantor-Desktop (1280px)', itemSpacing: 0 }});
sDetail.fills = solid(cCanvas);
sDetail.resize(1280, 100);
sDetail.layoutSizingVertical = 'HUG';
sDetail.x = 3290;
sDetail.y = 100;

sDetail.appendChild(createBanner(1280));
sDetail.appendChild(createHeaderDesktop('Kantor Cabang'));

const dtContent = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 }});
dtContent.fills = solid(cCanvas);
dtContent.resize(1280, 500);
dtContent.layoutSizingVertical = 'HUG';

dtContent.appendChild(createText('Kantor Cabang Palembang (contoh)', 'Bold', 28, cPrimary));
dtContent.appendChild(createText('Kantor Cabang Utama — Wilayah Layanan: Kota Palembang dan sekitarnya (contoh)', 'Regular', 15, cInkSecondary));

const dtCols = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24 }});
dtCols.resize(1184, 300);
dtCols.layoutSizingVertical = 'HUG';

// Left info card
const dtLeft = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 14, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 }});
dtLeft.fills = solid(cSurface);
dtLeft.strokes = solid(cBorderDefault);
dtLeft.strokeWeight = 1;
dtLeft.cornerRadius = 8;
dtLeft.resize(580, 280);
dtLeft.layoutSizingVertical = 'HUG';

dtLeft.appendChild(createText('Informasi Kontak & Lokasi', 'Bold', 18, cInk));
dtLeft.appendChild(createWrappingText('Alamat: Jl. Kolonel H. Barlian No. 12, KM 5.5, Palembang, Sumatera Selatan 30151 (contoh)', 'Regular', 14, cInk, 532));
dtLeft.appendChild(createText('Telepon: (0711) 412345 (contoh)', 'Regular', 14, cInk));
dtLeft.appendChild(createText('Status Keabsahan: Terverifikasi oleh Tim Wilayah pada 10 Nov 2026 (contoh)', 'Regular', 13, cSuccess));

const dtBtn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 18, paddingRight: 18, paddingTop: 10, paddingBottom: 10 }});
dtBtn.fills = solid(cPrimary);
dtBtn.cornerRadius = 6;
dtBtn.appendChild(createText('Konsultasi ke Kantor Ini →', 'Bold', 14, cSurface));
dtLeft.appendChild(dtBtn);
dtCols.appendChild(dtLeft);

// Right Hours Card (HUG vertical)
const dtRight = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 10, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 }});
dtRight.fills = solid(cSurface);
dtRight.strokes = solid(cBorderDefault);
dtRight.strokeWeight = 1;
dtRight.cornerRadius = 8;
dtRight.resize(580, 280);
dtRight.layoutSizingVertical = 'HUG';

dtRight.appendChild(createText('Jadwal Layanan Tatap Muka (contoh)', 'Bold', 18, cInk));

const daysDt = [
  {{ day: 'Senin', time: '08:00 - 15:30 WIB', st: 'Buka', c: cSuccess }},
  {{ day: 'Selasa', time: '08:00 - 15:30 WIB', st: 'Buka', c: cSuccess }},
  {{ day: 'Rabu', time: '08:00 - 15:30 WIB', st: 'Buka', c: cSuccess }},
  {{ day: 'Kamis', time: '08:00 - 15:30 WIB', st: 'Buka', c: cSuccess }},
  {{ day: 'Jumat', time: '08:00 - 16:00 WIB', st: 'Buka', c: cSuccess }},
  {{ day: 'Sabtu', time: 'Tutup', st: 'Tutup', c: cDanger }},
  {{ day: 'Minggu / Libur', time: 'Tutup', st: 'Tutup', c: cDanger }}
];

for (const d of daysDt) {{
  const dRow = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER' }});
  dRow.primaryAxisAlignItems = 'SPACE_BETWEEN';
  dRow.resize(532, 22);
  dRow.appendChild(createText(d.day, 'Medium', 14, cInk));
  dRow.appendChild(createText(d.time, 'Regular', 14, cInkSecondary));
  dRow.appendChild(createText(d.st, 'Bold', 14, d.c));
  dtRight.appendChild(dRow);
}}
dtCols.appendChild(dtRight);
dtContent.appendChild(dtCols);

sDetail.appendChild(dtContent);
sDetail.appendChild(createFooterDesktop());
targetPage.appendChild(sDetail);

// ========================================================
// 5. SCREEN: 06-PANDUAN-HASIL-DESKTOP (1280px)
// ========================================================
const sPanduan = figma.createAutoLayout('VERTICAL', {{ name: '06-Panduan-Hasil-Desktop (1280px)', itemSpacing: 0 }});
sPanduan.fills = solid(cCanvas);
sPanduan.resize(1280, 100);
sPanduan.layoutSizingVertical = 'HUG';
sPanduan.x = 4650;
sPanduan.y = 100;

sPanduan.appendChild(createBanner(1280));
sPanduan.appendChild(createHeaderDesktop('Panduan Santunan'));

const pContent = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 }});
pContent.fills = solid(cCanvas);
pContent.resize(1280, 500);
pContent.layoutSizingVertical = 'HUG';

// Stepper
const stRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 16, counterAxisAlignItems: 'CENTER' }});
stRow.appendChild(createText('Langkah 1: Jenis Kejadian ✓', 'Medium', 14, cPrimary));
stRow.appendChild(createText('→', 'Regular', 14, cInkSecondary));
stRow.appendChild(createText('Langkah 2: Alat Angkutan ✓', 'Medium', 14, cPrimary));
stRow.appendChild(createText('→', 'Regular', 14, cInkSecondary));
stRow.appendChild(createText('Langkah 3: Hasil & Dokumen Syarat (Aktif)', 'Bold', 14, cPrimary));
pContent.appendChild(stRow);

pContent.appendChild(createText('Hasil Analisis: Jaminan Santunan Kecelakaan Lalu Lintas', 'Bold', 28, cPrimary));

// Summary Card (HUG vertical)
const sumCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 16, paddingLeft: 28, paddingRight: 28, paddingTop: 24, paddingBottom: 24 }});
sumCard.fills = solid(cSoftSky);
sumCard.strokes = solid(cAccent);
sumCard.strokeWeight = 1.5;
sumCard.cornerRadius = 8;
sumCard.resize(1184, 150);
sumCard.layoutSizingVertical = 'HUG';

sumCard.appendChild(createText('Berdasarkan UU No. 34 Tahun 1964, kejadian ini terindikasi dijamin santunan (contoh):', 'SemiBold', 16, cPrimary));
const benRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 48 }});
const ben1 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 4 }});
ben1.appendChild(createText('Santunan Biaya Rawatan (Maksimal)', 'Regular', 13, cInkSecondary));
ben1.appendChild(createText('Rp 20.000.000 (contoh)', 'Bold', 22, cPrimary));
benRow.appendChild(ben1);

const ben2 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 4 }});
ben2.appendChild(createText('Batas Waktu Pengajuan Berkas', 'Regular', 13, cInkSecondary));
ben2.appendChild(createText('6 Bulan sejak kejadian (contoh)', 'Bold', 22, cWarning));
benRow.appendChild(ben2);
sumCard.appendChild(benRow);
pContent.appendChild(sumCard);

// Document Checklist Card (HUG vertical)
const docCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 14, paddingLeft: 28, paddingRight: 28, paddingTop: 24, paddingBottom: 24 }});
docCard.fills = solid(cSurface);
docCard.strokes = solid(cBorderDefault);
docCard.strokeWeight = 1;
docCard.cornerRadius = 8;
docCard.resize(1184, 180);
docCard.layoutSizingVertical = 'HUG';

docCard.appendChild(createText('Dokumen Wajib yang Perlu Disiapkan:', 'Bold', 18, cInk));
docCard.appendChild(createText('1. Laporan Polisi (LP) dari unit laka lantas setempat (contoh)', 'Regular', 15, cInk));
docCard.appendChild(createText('2. KTP korban / pemohon dan Kartu Keluarga (KK) yang masih berlaku (contoh)', 'Regular', 15, cInk));
docCard.appendChild(createText('3. Kuitansi asli biaya pengobatan & resume medis resmi dari rumah sakit (contoh)', 'Regular', 15, cInk));
pContent.appendChild(docCard);

sPanduan.appendChild(pContent);
sPanduan.appendChild(createFooterDesktop());
targetPage.appendChild(sPanduan);

// ========================================================
// 6. SCREEN: 10-KONSULTASI-LACAK-DESKTOP (1280px)
// ========================================================
const sLacak = figma.createAutoLayout('VERTICAL', {{ name: '10-Konsultasi-Lacak-Desktop (1280px)', itemSpacing: 0 }});
sLacak.fills = solid(cCanvas);
sLacak.resize(1280, 100);
sLacak.layoutSizingVertical = 'HUG';
sLacak.x = 6010;
sLacak.y = 100;

sLacak.appendChild(createBanner(1280));
sLacak.appendChild(createHeaderDesktop('Lacak Tiket'));

const lContent = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 }});
lContent.fills = solid(cCanvas);
lContent.resize(1280, 500);
lContent.layoutSizingVertical = 'HUG';

lContent.appendChild(createText('Lacak Status & Balasan Konsultasi', 'Bold', 28, cPrimary));
lContent.appendChild(createText('Masukkan Kode Tiket dan PIN rahasia 6 digit untuk membaca tanggapan resmi dari petugas kantor cabang.', 'Regular', 15, cInkSecondary));

// Input Form Card (Kode & 6-Digit PIN Boxes)
const lacakForm = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 20, paddingLeft: 28, paddingRight: 28, paddingTop: 24, paddingBottom: 24 }});
lacakForm.fills = solid(cSurface);
lacakForm.strokes = solid(cBorderDefault);
lacakForm.strokeWeight = 1;
lacakForm.cornerRadius = 8;
lacakForm.resize(1184, 250);
lacakForm.layoutSizingVertical = 'HUG';

// Ticket Code Input
const fCodeGrp = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
fCodeGrp.appendChild(createText('Kode Tiket Konsultasi *', 'Medium', 14, cInk));
const cInpBox = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 11, paddingBottom: 11 }});
cInpBox.fills = solid(cCanvas);
cInpBox.strokes = solid(cBorderStrong);
cInpBox.strokeWeight = 1;
cInpBox.cornerRadius = 6;
cInpBox.resize(480, 44);
cInpBox.appendChild(createText('KS-20261118-7QF4 (contoh)', 'Bold', 15, cPrimary));
fCodeGrp.appendChild(cInpBox);
lacakForm.appendChild(fCodeGrp);

// 6 PIN digit boxes
const fPinGrp = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 8 }});
fPinGrp.appendChild(createText('PIN Rahasia (6 Digit Angka) *', 'Medium', 14, cInk));
const pinBoxRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 10 }});
const pinDigits = ['4', '8', '2', '9', '1', '5'];
for (const digit of pinDigits) {{
  const dBox = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER', primaryAxisAlignItems: 'CENTER' }});
  dBox.fills = solid(cCanvas);
  dBox.strokes = solid(cBorderStrong);
  dBox.strokeWeight = 1.5;
  dBox.cornerRadius = 6;
  dBox.resize(46, 48);
  dBox.appendChild(createText(digit, 'Bold', 20, cInk));
  pinBoxRow.appendChild(dBox);
}}
fPinGrp.appendChild(pinBoxRow);
fPinGrp.appendChild(createText('Masukkan 6 digit angka PIN yang Anda simpan saat mengirim tiket (contoh).', 'Regular', 13, cInkSecondary));
lacakForm.appendChild(fPinGrp);

// Submit Button
const lSubmit = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 24, paddingRight: 24, paddingTop: 12, paddingBottom: 12 }});
lSubmit.fills = solid(cPrimary);
lSubmit.cornerRadius = 6;
lSubmit.appendChild(createText('Buka Tiket Konsultasi →', 'Bold', 15, cSurface));
lacakForm.appendChild(lSubmit);
lContent.appendChild(lacakForm);

// Error & Lock State Specimens
const stateCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 12 }});
stateCol.resize(1184, 120);
stateCol.layoutSizingVertical = 'HUG';

const errAlert = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 14, paddingLeft: 16, paddingRight: 16, paddingTop: 12, paddingBottom: 12, counterAxisAlignItems: 'CENTER' }});
errAlert.fills = solid(cDangerBg);
errAlert.strokes = solid(cDanger);
errAlert.strokeWeight = 1;
errAlert.cornerRadius = 6;
errAlert.resize(1184, 46);
errAlert.appendChild(createText('Varian Galat:', 'Bold', 14, cDanger));
errAlert.appendChild(createText('Kombinasi kode tiket atau PIN tidak sesuai. Periksa kembali catatan Anda (contoh).', 'Regular', 14, rgb(153, 27, 27)));
stateCol.appendChild(errAlert);

const lockAlert = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 14, paddingLeft: 16, paddingRight: 16, paddingTop: 12, paddingBottom: 12, counterAxisAlignItems: 'CENTER' }});
lockAlert.fills = solid(cWarningBg);
lockAlert.strokes = solid(cWarning);
lockAlert.strokeWeight = 1;
lockAlert.cornerRadius = 6;
lockAlert.resize(1184, 46);
lockAlert.appendChild(createText('Varian Terkunci:', 'Bold', 14, cWarning));
lockAlert.appendChild(createText('Percobaan gagal 5 kali. Pelacakan ditangguhkan selama 15 menit demi keamanan (contoh).', 'Regular', 14, rgb(120, 53, 15)));
stateCol.appendChild(lockAlert);
lContent.appendChild(stateCol);

sLacak.appendChild(lContent);
sLacak.appendChild(createFooterDesktop());
targetPage.appendChild(sLacak);

// ========================================================
// 7. SCREEN: 16-ADMIN-KANTOR-DESKTOP (1280px)
// ========================================================
const sAdmin = figma.createAutoLayout('VERTICAL', {{ name: '16-Admin-Kantor-Desktop (1280px)', itemSpacing: 0 }});
sAdmin.fills = solid(cCanvas);
sAdmin.resize(1280, 100);
sAdmin.layoutSizingVertical = 'HUG';
sAdmin.x = 7370;
sAdmin.y = 100;

sAdmin.appendChild(createBanner(1280, 'Prototipe penelitian — Acuan visual antarmuka staf (Implementasi akhir Filament 5)'));

// Header Staf Admin
const admHeader = figma.createAutoLayout('HORIZONTAL', {{
  itemSpacing: 32,
  paddingLeft: 48,
  paddingRight: 48,
  paddingTop: 14,
  paddingBottom: 14
}});
admHeader.fills = solid(cSurface);
admHeader.strokes = solid(cPrimary);
admHeader.strokeWeight = 2;
admHeader.resize(1280, 76);
admHeader.primaryAxisAlignItems = 'SPACE_BETWEEN';
admHeader.counterAxisAlignItems = 'CENTER';

const admBrand = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 14, counterAxisAlignItems: 'CENTER' }});
admBrand.appendChild(createEmblem());
const admTitleCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 2 }});
admTitleCol.appendChild(createText('Panel Staf Admin Jasa Raharja', 'Bold', 18, cPrimary));
admTitleCol.appendChild(createText('Kantor Cabang Palembang (contoh)', 'Regular', 14, cInkSecondary));
admBrand.appendChild(admTitleCol);
admHeader.appendChild(admBrand);

const admNav = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24, counterAxisAlignItems: 'CENTER' }});
admNav.appendChild(createText('Kotak Masuk', 'Medium', 15, cInk));
admNav.appendChild(createText('Detail Tiket', 'Medium', 15, cInk));
admNav.appendChild(createText('Dasbor Statistik', 'Medium', 15, cInk));

// Active tab pill
const actTabPill = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 12, paddingRight: 12, paddingTop: 6, paddingBottom: 6 }});
actTabPill.fills = solid(cSoftSky);
actTabPill.cornerRadius = 6;
actTabPill.appendChild(createText('Pengaturan Kantor', 'Bold', 15, cPrimary));
admNav.appendChild(actTabPill);

admNav.appendChild(createText('Portal Publik', 'Medium', 15, cInkSecondary));
admNav.appendChild(createText('Keluar', 'Medium', 15, cDanger));
admHeader.appendChild(admNav);
sAdmin.appendChild(admHeader);

// Admin Content
const aContent = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 32, paddingBottom: 40 }});
aContent.fills = solid(cCanvas);
aContent.resize(1280, 700);
aContent.layoutSizingVertical = 'HUG';

// Filament Alert
const filAlert = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 14, paddingLeft: 20, paddingRight: 20, paddingTop: 14, paddingBottom: 14, counterAxisAlignItems: 'CENTER' }});
filAlert.fills = solid(cWarningBg);
filAlert.strokes = solid(cWarning);
filAlert.strokeWeight = 1;
filAlert.cornerRadius = 8;
filAlert.resize(1184, 56);
filAlert.layoutSizingVertical = 'HUG';
const filText = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 2 }});
filText.appendChild(createText('Acuan Visual Antarmuka Staf', 'Bold', 15, cWarning));
filText.appendChild(createText('Layar panel staf admin ini berfungsi sebagai acuan visual dan perilaku fungsional. Implementasi akhir menggunakan Laravel Filament 5.', 'Regular', 14, rgb(120, 53, 15)));
filAlert.appendChild(filText);
aContent.appendChild(filAlert);

// Page Title
const aHeading = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 4 }});
aHeading.appendChild(createText('Formulir Kelola Kantor Cabang & Jam Layanan', 'Bold', 28, cPrimary));
aHeading.appendChild(createText('Kelola informasi publik kantor cabang, status verifikasi keabsahan data, serta jadwal jam layanan operasional harian.', 'Regular', 15, cInkSecondary));
aContent.appendChild(aHeading);

// Verification Status Banner
const verifBox = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER', paddingLeft: 24, paddingRight: 24, paddingTop: 18, paddingBottom: 18 }});
verifBox.primaryAxisAlignItems = 'SPACE_BETWEEN';
verifBox.fills = solid(cSurface);
verifBox.strokes = solid(cBorderDefault);
verifBox.strokeWeight = 1;
verifBox.cornerRadius = 8;
verifBox.resize(1184, 76);
verifBox.layoutSizingVertical = 'HUG';

const vLeft = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 4 }});
const vRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 12, counterAxisAlignItems: 'CENTER' }});
const vBadge = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 10, paddingRight: 10, paddingTop: 4, paddingBottom: 4 }});
vBadge.fills = solid(cSuccessBg);
vBadge.strokes = solid(cSuccess);
vBadge.strokeWeight = 1;
vBadge.cornerRadius = 4;
vBadge.appendChild(createText('Terverifikasi ✓', 'Bold', 13, cSuccess));
vRow.appendChild(vBadge);
vRow.appendChild(createText('Status Keabsahan Kantor Terkini', 'Bold', 16, cInk));
vLeft.appendChild(vRow);
vLeft.appendChild(createText('Terakhir diverifikasi oleh Tim Pengawas Wilayah pada 10 November 2026 (contoh).', 'Regular', 14, cInkSecondary));
verifBox.appendChild(vLeft);

const vBtn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 18, paddingRight: 18, paddingTop: 10, paddingBottom: 10 }});
vBtn.fills = solid(cPrimary);
vBtn.cornerRadius = 6;
vBtn.appendChild(createText('Tandai Terverifikasi ✓', 'Bold', 14, cSurface));
verifBox.appendChild(vBtn);
aContent.appendChild(verifBox);

// Form Card 1: Informasi Pokok Kantor (HUG vertical)
const fCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 18, paddingLeft: 24, paddingRight: 24, paddingTop: 22, paddingBottom: 22 }});
fCard.fills = solid(cSurface);
fCard.strokes = solid(cBorderDefault);
fCard.strokeWeight = 1;
fCard.cornerRadius = 8;
fCard.resize(1184, 250);
fCard.layoutSizingVertical = 'HUG';

fCard.appendChild(createText('Informasi Pokok Kantor', 'Bold', 18, cInk));

// Grid Row 1: Nama & Kategori
const fRow1 = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24 }});
const fCol1 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
fCol1.appendChild(createText('Nama Kantor Cabang *', 'Medium', 14, cInk));
const inpNama = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 11, paddingBottom: 11 }});
inpNama.fills = solid(cCanvas);
inpNama.strokes = solid(cBorderStrong);
inpNama.strokeWeight = 1;
inpNama.cornerRadius = 6;
inpNama.resize(556, 44);
inpNama.appendChild(createText('Kantor Cabang Palembang (contoh)', 'Regular', 14, cInk));
fCol1.appendChild(inpNama);
fRow1.appendChild(fCol1);

const fCol2 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
fCol2.appendChild(createText('Kategori Kantor *', 'Medium', 14, cInk));
const inpKat = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER', paddingLeft: 14, paddingRight: 14, paddingTop: 11, paddingBottom: 11 }});
inpKat.primaryAxisAlignItems = 'SPACE_BETWEEN';
inpKat.fills = solid(cCanvas);
inpKat.strokes = solid(cBorderStrong);
inpKat.strokeWeight = 1;
inpKat.cornerRadius = 6;
inpKat.resize(556, 44);
inpKat.appendChild(createText('Kantor Cabang Utama', 'Regular', 14, cInk));
inpKat.appendChild(createText('▾', 'Regular', 14, cInkSecondary));
fCol2.appendChild(inpKat);
fRow1.appendChild(fCol2);
fCard.appendChild(fRow1);

// Grid Row 2: Telepon & Koordinat
const fRow2 = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24 }});
const fCol3 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
fCol3.appendChild(createText('Nomor Telepon Operasional *', 'Medium', 14, cInk));
const inpTel = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 11, paddingBottom: 11 }});
inpTel.fills = solid(cCanvas);
inpTel.strokes = solid(cBorderStrong);
inpTel.strokeWeight = 1;
inpTel.cornerRadius = 6;
inpTel.resize(556, 44);
inpTel.appendChild(createText('(0711) 412345 (contoh)', 'Regular', 14, cInk));
fCol3.appendChild(inpTel);
fRow2.appendChild(fCol3);

const fCol4 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
fCol4.appendChild(createText('Koordinat Lokasi Peta (Latitude, Longitude)', 'Medium', 14, cInk));
const inpKoor = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 11, paddingBottom: 11 }});
inpKoor.fills = solid(cCanvas);
inpKoor.strokes = solid(cBorderStrong);
inpKoor.strokeWeight = 1;
inpKoor.cornerRadius = 6;
inpKoor.resize(556, 44);
inpKoor.appendChild(createText('-2.954123, 104.756284 (contoh)', 'Regular', 14, cInk));
fCol4.appendChild(inpKoor);
fRow2.appendChild(fCol4);
fCard.appendChild(fRow2);

// Row 3: Alamat Lengkap
const fRow3 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
fRow3.appendChild(createText('Alamat Lengkap Kantor *', 'Medium', 14, cInk));
const inpAlamat = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 11, paddingBottom: 11 }});
inpAlamat.fills = solid(cCanvas);
inpAlamat.strokes = solid(cBorderStrong);
inpAlamat.strokeWeight = 1;
inpAlamat.cornerRadius = 6;
inpAlamat.resize(1136, 44);
inpAlamat.appendChild(createText('Jl. Kolonel H. Barlian No. 12, KM 5.5, Palembang, Sumatera Selatan 30151 (contoh)', 'Regular', 14, cInk));
fRow3.appendChild(inpAlamat);
fCard.appendChild(fRow3);

aContent.appendChild(fCard);

// Form Card 2: Jadwal Jam Layanan Harian (Tabel Rapi & Lengkap dengan HUG)
const tCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 14, paddingLeft: 24, paddingRight: 24, paddingTop: 22, paddingBottom: 24 }});
tCard.fills = solid(cSurface);
tCard.strokes = solid(cBorderDefault);
tCard.strokeWeight = 1;
tCard.cornerRadius = 8;
tCard.resize(1184, 450);
tCard.layoutSizingVertical = 'HUG';

tCard.appendChild(createText('Jadwal Jam Layanan Harian & Ketersediaan Petugas', 'Bold', 18, cInk));
tCard.appendChild(createText('Tentukan ketersediaan petugas layanan tatap muka per hari operasional dengan status visual yang jelas (Buka, Tutup, Belum Dikonfirmasi).', 'Regular', 14, cInkSecondary));

// Table Container
const tableBox = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 0 }});
tableBox.strokes = solid(cBorderDefault);
tableBox.strokeWeight = 1;
tableBox.cornerRadius = 6;
tableBox.resize(1136, 400);
tableBox.layoutSizingVertical = 'HUG';

function createCol(w, h, child = null) {{
  const c = figma.createAutoLayout('HORIZONTAL');
  c.resize(w, h);
  if (child) c.appendChild(child);
  return c;
}}

// Table Header Row
const thRow = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER', paddingLeft: 16, paddingRight: 16, paddingTop: 12, paddingBottom: 12 }});
thRow.fills = solid(cSurfaceMuted);
thRow.strokes = solid(cBorderDefault);
thRow.strokeWeight = 1;
thRow.strokeTopWeight = 0;
thRow.strokeLeftWeight = 0;
thRow.strokeRightWeight = 0;
thRow.resize(1136, 44);

thRow.appendChild(createCol(180, 20, createText('Hari Layanan', 'Bold', 14, cInk)));
thRow.appendChild(createCol(200, 20, createText('Status Ketersediaan', 'Bold', 14, cInk)));
thRow.appendChild(createCol(150, 20, createText('Jam Buka', 'Bold', 14, cInk)));
thRow.appendChild(createCol(150, 20, createText('Jam Tutup', 'Bold', 14, cInk)));
thRow.appendChild(createCol(424, 20, createText('Keterangan Khusus', 'Bold', 14, cInk)));
tableBox.appendChild(thRow);

// 8 Table Data Rows
const scheduleData = [
  {{ day: 'Senin', st: 'Buka', bg: cSuccessBg, border: cSuccess, buka: '08:00 WIB', tutup: '15:30 WIB', note: 'Layanan operasional tatap muka reguler (contoh)' }},
  {{ day: 'Selasa', st: 'Buka', bg: cSuccessBg, border: cSuccess, buka: '08:00 WIB', tutup: '15:30 WIB', note: 'Layanan operasional tatap muka reguler (contoh)' }},
  {{ day: 'Rabu', st: 'Buka', bg: cSuccessBg, border: cSuccess, buka: '08:00 WIB', tutup: '15:30 WIB', note: 'Layanan operasional tatap muka reguler (contoh)' }},
  {{ day: 'Kamis', st: 'Buka', bg: cSuccessBg, border: cSuccess, buka: '08:00 WIB', tutup: '15:30 WIB', note: 'Layanan operasional tatap muka reguler (contoh)' }},
  {{ day: 'Jumat', st: 'Buka', bg: cSuccessBg, border: cSuccess, buka: '08:00 WIB', tutup: '16:00 WIB', note: 'Istirahat ibadah Jumat: 11:30 - 13:00 WIB (contoh)' }},
  {{ day: 'Sabtu', st: 'Tutup', bg: cDangerBg, border: cDanger, buka: '—', tutup: '—', note: 'Libur akhir pekan (contoh)' }},
  {{ day: 'Minggu / Libur', st: 'Tutup', bg: cDangerBg, border: cDanger, buka: '—', tutup: '—', note: 'Libur nasional (contoh)' }},
  {{ day: 'Layanan Daring', st: 'Belum Dikonfirmasi', bg: cWarningBg, border: cWarning, buka: '—', tutup: '—', note: 'Menunggu penetapan SK operasional kantor wilayah (contoh)' }}
];

for (let i = 0; i < scheduleData.length; i++) {{
  const rowData = scheduleData[i];
  const tr = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER', paddingLeft: 16, paddingRight: 16, paddingTop: 10, paddingBottom: 10 }});
  tr.fills = solid(i % 2 === 0 ? cSurface : cCanvas);
  if (i < scheduleData.length - 1) {{
    tr.strokes = solid(cBorderSubtle);
    tr.strokeWeight = 1;
    tr.strokeTopWeight = 0;
    tr.strokeLeftWeight = 0;
    tr.strokeRightWeight = 0;
  }}
  tr.resize(1136, 42);

  // Col 1: Day
  tr.appendChild(createCol(180, 20, createText(rowData.day, 'SemiBold', 14, cInk)));

  // Col 2: Pill
  const pill = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 }});
  pill.fills = solid(rowData.bg);
  pill.strokes = solid(rowData.border);
  pill.strokeWeight = 1;
  pill.cornerRadius = 4;
  pill.appendChild(createText(rowData.st, 'Bold', 12, rowData.border));
  tr.appendChild(createCol(200, 24, pill));

  // Col 3: Open time
  tr.appendChild(createCol(150, 20, createText(rowData.buka, 'Regular', 14, cInkSecondary)));

  // Col 4: Close time
  tr.appendChild(createCol(150, 20, createText(rowData.tutup, 'Regular', 14, cInkSecondary)));

  // Col 5: Note
  tr.appendChild(createCol(424, 20, createText(rowData.note, 'Regular', 13, cInkSecondary)));

  tableBox.appendChild(tr);
}}
tCard.appendChild(tableBox);
aContent.appendChild(tCard);

// Save / Cancel Action Bar
const actBar = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 16, counterAxisAlignItems: 'CENTER' }});
const btnSave = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 24, paddingRight: 24, paddingTop: 13, paddingBottom: 13 }});
btnSave.fills = solid(cPrimary);
btnSave.cornerRadius = 6;
btnSave.appendChild(createText('Simpan Perubahan Data Kantor', 'Bold', 15, cSurface));
actBar.appendChild(btnSave);

const btnCancel = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 20, paddingRight: 20, paddingTop: 13, paddingBottom: 13 }});
btnCancel.fills = solid(cSurface);
btnCancel.strokes = solid(cBorderStrong);
btnCancel.strokeWeight = 1;
btnCancel.cornerRadius = 6;
btnCancel.appendChild(createText('Batal / Kembalikan Semula', 'Medium', 15, cInkSecondary));
actBar.appendChild(btnCancel);
aContent.appendChild(actBar);

sAdmin.appendChild(aContent);
sAdmin.appendChild(createFooterDesktop());
targetPage.appendChild(sAdmin);

return {{
  status: 'SUCCESS',
  screens: targetPage.children.map(c => ({{ id: c.id, name: c.name, width: c.width, height: c.height, x: c.x, y: c.y }}))
}};
"""

with open(r'C:\Users\ghali\.gemini\antigravity\scratch\jr-portal-kantor-cabang\prototype\tools\figma_perfect_fase3.js', 'w', encoding='utf-8') as f:
    f.write(js_code)

print("Generated prototype/tools/figma_perfect_fase3.js successfully")
