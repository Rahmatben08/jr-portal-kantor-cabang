# Part 1: Screens 01-Beranda-Desktop, 01-Beranda-Mobile, 02-Direktori-Kantor-Desktop, 03-Detail-Kantor-Desktop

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

// Clear old frames to rebuild clean layout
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

const heroCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 10 }});
heroCol.appendChild(createText('Portal Informasi Pelayanan Kantor Cabang', 'Bold', 32, cPrimary));
heroCol.appendChild(createWrappingText('Temukan kantor cabang Jasa Raharja terdekat di seluruh Indonesia, pelajari hak santunan kecelakaan lalu lintas, atau konsultasikan berkas klaim Anda secara transparan.', 'Regular', 16, cInkSecondary, 800));
bContent.appendChild(heroCol);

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

// 2 Unboxed Nav Rows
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

return {{
  status: 'PART1_SUCCESS',
  screens: targetPage.children.map(c => ({{ id: c.id, name: c.name, width: c.width, height: c.height, x: c.x, y: c.y }}))
}};
"""

with open(r'C:\Users\ghali\.gemini\antigravity\scratch\jr-portal-kantor-cabang\prototype\tools\figma_fase3_part1.js', 'w', encoding='utf-8') as f:
    f.write(js_code)

print("Generated prototype/tools/figma_fase3_part1.js successfully")
