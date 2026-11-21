import os
import json

code = r"""
// 1. Load Fonts
await figma.loadFontAsync({ family: 'Public Sans', style: 'Regular' });
await figma.loadFontAsync({ family: 'Public Sans', style: 'Medium' });
await figma.loadFontAsync({ family: 'Public Sans', style: 'SemiBold' });
await figma.loadFontAsync({ family: 'Public Sans', style: 'Bold' });

// 2. Target Page: 02 Desain Layar Hi-Fi (Fase 3)
const targetPage = figma.root.children.find(p => p.name.includes("Fase 3")) || figma.currentPage;
await figma.setCurrentPageAsync(targetPage);

// Helper colors (Tailwind Slate & Corporate Blue)
const rgb = (r, g, b) => ({ r: r/255, g: g/255, b: b/255 });
const solid = (color, opacity = 1) => [{ type: 'SOLID', color, opacity }];

const cPrimary = rgb(1, 69, 125);       // #01457D Corporate Blue
const cPrimaryHover = rgb(0, 50, 108);  // #00326C Navy
const cAccent = rgb(1, 109, 183);       // #016DB7 Logo Blue
const cSoftSky = rgb(240, 249, 255);    // #F0F9FF Sky 50
const cCanvas = rgb(248, 250, 252);     // #F8FAFC Slate 50
const cSurface = rgb(255, 255, 255);    // #FFFFFF
const cInk = rgb(15, 23, 42);           // #0F172A Slate 900
const cInkSecondary = rgb(71, 85, 105); // #475569 Slate 600
const cBorderDefault = rgb(203, 213, 225); // #CBD5E1 Slate 300
const cBorderSubtle = rgb(226, 232, 240);  // #E2E8F0 Slate 200
const cBorderStrong = rgb(100, 116, 139);  // #64748B Slate 500
const cSuccess = rgb(22, 163, 74);      // #16A34A
const cWarning = rgb(217, 119, 6);      // #D97706
const cDanger = rgb(220, 38, 38);       // #DC2626
const cWarningBg = rgb(255, 251, 235);  // #FFFBEB
const cSuccessBg = rgb(240, 253, 244);  // #F0FDF4
const cDangerBg = rgb(254, 242, 242);   // #FEF2F2
const cSurfaceMuted = rgb(241, 245, 249); // #F1F5F9

function createText(text, fontStyle = 'Regular', fontSize = 16, color = cInk) {
  const t = figma.createText();
  t.fontName = { family: 'Public Sans', style: fontStyle };
  t.fontSize = fontSize;
  t.characters = text;
  t.fills = solid(color);
  return t;
}

function createWrappingText(text, fontStyle = 'Regular', fontSize = 14, color = cInk, fixedWidth = 590) {
  const t = figma.createText();
  t.fontName = { family: 'Public Sans', style: fontStyle };
  t.fontSize = fontSize;
  t.characters = text;
  t.fills = solid(color);
  t.resize(fixedWidth, 20);
  t.textAutoResize = 'HEIGHT';
  return t;
}

function createEmblem() {
  const node = figma.createNodeFromSvg('<svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">   <circle cx="22" cy="22" r="21" fill="#016DB7" stroke="#004D85" stroke-width="1"/>   <circle cx="22" cy="22" r="18" fill="none" stroke="#FFFFFF" stroke-width="1.8"/>   <path d="M16 11 C13 11 11 13 11 16 C11 20 16 23 16 27 C16 29 14.5 31 12.5 31 C11 31 9.5 30 9 28.5" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>   <circle cx="16" cy="15" r="2.2" fill="#FFFFFF"/>   <path d="M22 10 L22 34" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>   <path d="M22 16 C25 16 28 17.5 29 20 C30 22 29 24.5 27 26 C25 27.5 23 28 22 28" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>   <path d="M22 22 C26 22 31 23.5 32 26 C33 28.5 31 31 27 32.5 C24 33.5 22 33 22 33" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>   <circle cx="28" cy="23" r="2" fill="#FFFFFF"/> </svg>');
  node.name = "Logo Emblem Resmi PT Jasa Raharja (Persero)";
  return node;
}

function createBanner(width = 1280, text = 'Prototipe penelitian — Bukan situs resmi PT Jasa Raharja') {
  const b = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 8, paddingLeft: 48, paddingRight: 48, paddingTop: 8, paddingBottom: 8 });
  b.fills = solid(rgb(238, 242, 255));
  b.strokes = solid(rgb(199, 210, 254));
  b.strokeWeight = 1;
  b.resize(width, 36);
  b.appendChild(createText(text, 'Medium', 14, rgb(67, 56, 202)));
  return b;
}

function createHeaderDesktop(activeNav = 'Panduan Santunan') {
  const header = figma.createAutoLayout('HORIZONTAL', {
    itemSpacing: 32,
    paddingLeft: 48,
    paddingRight: 48,
    paddingTop: 14,
    paddingBottom: 14
  });
  header.fills = solid(cSurface);
  header.strokes = solid(cBorderDefault);
  header.strokeWeight = 1;
  header.resize(1280, 76);
  header.primaryAxisAlignItems = 'SPACE_BETWEEN';
  header.counterAxisAlignItems = 'CENTER';

  const brandGroup = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 14, counterAxisAlignItems: 'CENTER' });
  brandGroup.appendChild(createEmblem());
  const titleCol = figma.createAutoLayout('VERTICAL', { itemSpacing: 2 });
  titleCol.appendChild(createText('Portal Informasi Kantor Cabang', 'Bold', 18, cPrimary));
  titleCol.appendChild(createText('PT Jasa Raharja (Persero) (contoh)', 'Regular', 14, cInkSecondary));
  brandGroup.appendChild(titleCol);
  header.appendChild(brandGroup);

  const navGroup = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 24, counterAxisAlignItems: 'CENTER' });
  const navs = ['Kantor Cabang', 'Panduan Santunan', 'Layanan Konsultasi', 'Dasar Hukum', 'FAQ', 'Lacak Tiket'];
  for (const n of navs) {
    const isAct = (n === activeNav);
    navGroup.appendChild(createText(n, isAct ? 'Bold' : 'Medium', 15, isAct ? cPrimary : cInk));
  }
  header.appendChild(navGroup);
  return header;
}

function createFooterDesktop() {
  const footer = figma.createAutoLayout('VERTICAL', { itemSpacing: 20, paddingLeft: 48, paddingRight: 48, paddingTop: 32, paddingBottom: 32 });
  footer.fills = solid(cSurface);
  footer.strokes = solid(cBorderDefault);
  footer.strokeWeight = 1;
  footer.resize(1280, 220);
  footer.layoutSizingVertical = 'HUG';

  const fBrandRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 16, counterAxisAlignItems: 'MIN' });
  fBrandRow.appendChild(createEmblem());
  const fTextCol = figma.createAutoLayout('VERTICAL', { itemSpacing: 4 });
  fTextCol.appendChild(createText('PT Jasa Raharja (Persero)', 'Bold', 16, cInk));
  fTextCol.appendChild(createWrappingText('Melaksanakan Asuransi Kecelakaan Penumpang Alat Angkutan Umum dan Asuransi Tanggung Jawab Menurut Hukum Terhadap Pihak Ketiga sebagaimana diatur UU No. 33 & 34 Tahun 1964 berikut peraturan pelaksanaannya (contoh).', 'Regular', 14, cInkSecondary, 1150));
  fBrandRow.appendChild(fTextCol);
  footer.appendChild(fBrandRow);

  const contactRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 32 });
  contactRow.appendChild(createText('Kantor Pusat: Jl. H. R. Rasuna Said Kav. C-2 Kuningan, Jakarta 12920 (contoh)', 'Regular', 14, cInkSecondary));
  contactRow.appendChild(createText('Contact Center: 1500020 (contoh)', 'Medium', 14, cPrimary));
  contactRow.appendChild(createText('SMS/WA: 081210500500 (contoh)', 'Medium', 14, cPrimary));
  footer.appendChild(contactRow);

  const fNavRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 24 });
  fNavRow.appendChild(createText('Kebijakan Privasi', 'Medium', 14, cInkSecondary));
  fNavRow.appendChild(createText('Dasar Hukum', 'Medium', 14, cInkSecondary));
  fNavRow.appendChild(createText('Penafian Penelitian', 'Medium', 14, cInkSecondary));
  fNavRow.appendChild(createText('Tanya Jawab (FAQ)', 'Medium', 14, cInkSecondary));
  fNavRow.appendChild(createText('Kanal Resmi Jasa Raharja', 'Medium', 14, cInkSecondary));
  footer.appendChild(fNavRow);
  return footer;
}

// Clean up existing 04 & 05 if any
for (const child of [...targetPage.children]) {
  if (child.name.includes("04-Panduan") || child.name.includes("05-Panduan")) {
    child.remove();
  }
}

// Move existing 06-Panduan-Hasil to Row 2: x=2820, y=1100
const p06 = targetPage.findOne(n => n.name.includes("06-Panduan-Hasil"));
if (p06) {
  p06.x = 2820;
  p06.y = 1100;
}

// ========================================================
// ROW 2, SCREEN 1: 04-PANDUAN-LANGKAH1-DESKTOP (1280px)
// ========================================================
const sP1 = figma.createAutoLayout('VERTICAL', { name: '04-Panduan-Langkah1-Desktop (1280px)', itemSpacing: 0 });
sP1.fills = solid(cCanvas);
sP1.resize(1280, 100);
sP1.layoutSizingVertical = 'HUG';
sP1.x = 100;
sP1.y = 1100;

sP1.appendChild(createBanner(1280));
sP1.appendChild(createHeaderDesktop('Panduan Santunan'));

const p1Content = figma.createAutoLayout('VERTICAL', { itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 });
p1Content.fills = solid(cCanvas);
p1Content.resize(1280, 500);
p1Content.layoutSizingVertical = 'HUG';

// Stepper Step 1 Active
const stRow1 = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 16, counterAxisAlignItems: 'CENTER' });
stRow1.appendChild(createText('Langkah 1: Kondisi Korban (Aktif)', 'Bold', 14, cPrimary));
stRow1.appendChild(createText('→', 'Regular', 14, cInkSecondary));
stRow1.appendChild(createText('Langkah 2: Jenis Moda Kecelakaan', 'Medium', 14, cInkSecondary));
stRow1.appendChild(createText('→', 'Regular', 14, cInkSecondary));
stRow1.appendChild(createText('Langkah 3: Hasil & Dokumen Syarat', 'Medium', 14, cInkSecondary));
p1Content.appendChild(stRow1);

p1Content.appendChild(createText('Panduan Informasi Dokumen Santunan', 'Bold', 28, cPrimary));
p1Content.appendChild(createText('Ketahui kelengkapan dokumen persyaratan dan ketentuan batas waktu pengajuan dalam 3 langkah terarah.', 'Regular', 15, cInkSecondary));

const formCard1 = figma.createAutoLayout('VERTICAL', { itemSpacing: 18, paddingLeft: 28, paddingRight: 28, paddingTop: 24, paddingBottom: 24 });
formCard1.fills = solid(cSurface);
formCard1.strokes = solid(cBorderDefault);
formCard1.strokeWeight = 1;
formCard1.cornerRadius = 8;
formCard1.resize(1184, 400);
formCard1.layoutSizingVertical = 'HUG';

formCard1.appendChild(createText('Langkah 1 dari 3: Bagaimana kondisi korban musibah kecelakaan?', 'Bold', 18, cInk));
formCard1.appendChild(createText('Pilih salah satu kondisi korban di bawah ini untuk menentukan daftar dokumen yang relevan (sesuai Bagian 2.4):', 'Regular', 14, cInkSecondary));

const options1 = [
  { opt: 'A. Luka-luka dirawat', desc: 'Korban mengalami luka-luka dan menjalani perawatan medis di fasilitas kesehatan resmi.', selected: true },
  { opt: 'B. Luka hingga cacat tetap', desc: 'Korban mengalami luka yang mengakibatkan hilangnya fungsi anggota badan secara permanen.', selected: false },
  { opt: 'C. Luka lalu meninggal dunia', desc: 'Korban sempat mendapatkan perawatan medis di rumah sakit sebelum dinyatakan meninggal dunia.', selected: false },
  { opt: 'D. Meninggal di tempat kejadian', desc: 'Korban dinyatakan meninggal dunia secara langsung di lokasi kejadian musibah kecelakaan.', selected: false }
];

for (const o of options1) {
  const rCard = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 16, paddingLeft: 20, paddingRight: 20, paddingTop: 14, paddingBottom: 14, counterAxisAlignItems: 'CENTER' });
  rCard.fills = solid(o.selected ? cSoftSky : cSurface);
  rCard.strokes = solid(o.selected ? cAccent : cBorderDefault);
  rCard.strokeWeight = o.selected ? 2 : 1;
  rCard.cornerRadius = 6;
  rCard.resize(1128, 56);

  const radioCircle = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER', primaryAxisAlignItems: 'CENTER' });
  radioCircle.resize(20, 20);
  radioCircle.cornerRadius = 10;
  radioCircle.strokes = solid(o.selected ? cAccent : cBorderStrong);
  radioCircle.strokeWeight = 2;
  if (o.selected) {
    const dot = figma.createAutoLayout('HORIZONTAL');
    dot.resize(10, 10);
    dot.cornerRadius = 5;
    dot.fills = solid(cAccent);
    radioCircle.appendChild(dot);
  }
  rCard.appendChild(radioCircle);

  const rTextCol = figma.createAutoLayout('VERTICAL', { itemSpacing: 2 });
  rTextCol.appendChild(createText(o.opt, 'Bold', 15, o.selected ? cPrimary : cInk));
  rTextCol.appendChild(createText(o.desc, 'Regular', 13, cInkSecondary));
  rCard.appendChild(rTextCol);

  formCard1.appendChild(rCard);
}

const btnNext1 = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 24, paddingRight: 24, paddingTop: 13, paddingBottom: 13 });
btnNext1.fills = solid(cPrimary);
btnNext1.cornerRadius = 6;
btnNext1.appendChild(createText('Lanjut ke Langkah 2: Jenis Moda →', 'Bold', 15, cSurface));
formCard1.appendChild(btnNext1);

p1Content.appendChild(formCard1);
sP1.appendChild(p1Content);
sP1.appendChild(createFooterDesktop());
targetPage.appendChild(sP1);

// ========================================================
// ROW 2, SCREEN 2: 05-PANDUAN-LANGKAH2-DESKTOP (1280px)
// ========================================================
const sP2 = figma.createAutoLayout('VERTICAL', { name: '05-Panduan-Langkah2-Desktop (1280px)', itemSpacing: 0 });
sP2.fills = solid(cCanvas);
sP2.resize(1280, 100);
sP2.layoutSizingVertical = 'HUG';
sP2.x = 1460;
sP2.y = 1100;

sP2.appendChild(createBanner(1280));
sP2.appendChild(createHeaderDesktop('Panduan Santunan'));

const p2Content = figma.createAutoLayout('VERTICAL', { itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 });
p2Content.fills = solid(cCanvas);
p2Content.resize(1280, 500);
p2Content.layoutSizingVertical = 'HUG';

// Stepper Step 2 Active
const stRow2 = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 16, counterAxisAlignItems: 'CENTER' });
stRow2.appendChild(createText('Langkah 1: Kondisi Korban ✓', 'Medium', 14, cPrimary));
stRow2.appendChild(createText('→', 'Regular', 14, cInkSecondary));
stRow2.appendChild(createText('Langkah 2: Jenis Moda Kecelakaan (Aktif)', 'Bold', 14, cPrimary));
stRow2.appendChild(createText('→', 'Regular', 14, cInkSecondary));
stRow2.appendChild(createText('Langkah 3: Hasil & Dokumen Syarat', 'Medium', 14, cInkSecondary));
p2Content.appendChild(stRow2);

p2Content.appendChild(createText('Panduan Informasi Dokumen Santunan', 'Bold', 28, cPrimary));
p2Content.appendChild(createText('Ketahui kelengkapan dokumen persyaratan dan ketentuan batas waktu pengajuan dalam 3 langkah terarah.', 'Regular', 15, cInkSecondary));

const formCard2 = figma.createAutoLayout('VERTICAL', { itemSpacing: 18, paddingLeft: 28, paddingRight: 28, paddingTop: 24, paddingBottom: 24 });
formCard2.fills = solid(cSurface);
formCard2.strokes = solid(cBorderDefault);
formCard2.strokeWeight = 1;
formCard2.cornerRadius = 8;
formCard2.resize(1184, 380);
formCard2.layoutSizingVertical = 'HUG';

formCard2.appendChild(createText('Langkah 2 dari 3: Apa jenis moda atau kecelakaan yang terjadi?', 'Bold', 18, cInk));
formCard2.appendChild(createText('Pilih salah satu dari 3 kategori perlindungan hukum berikut:', 'Regular', 14, cInkSecondary));

const options2 = [
  { opt: 'Lalu lintas jalan', desc: 'Tabrakan antar dua kendaraan bermotor atau pejalan kaki yang tertabrak kendaraan di jalan raya (UU No. 34/1964).', selected: true },
  { opt: 'Angkutan umum', desc: 'Penumpang sah pada alat angkutan penumpang umum resmi darat, laut, sungai, danau, atau udara (UU No. 33/1964).', selected: false },
  { opt: 'Saya tidak tahu', desc: 'Jika Anda ragu atau membutuhkan perbandingan kedua rezim perlindungan hukum untuk musibah ini.', selected: false }
];

for (const o of options2) {
  const rCard = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 16, paddingLeft: 20, paddingRight: 20, paddingTop: 14, paddingBottom: 14, counterAxisAlignItems: 'CENTER' });
  rCard.fills = solid(o.selected ? cSoftSky : cSurface);
  rCard.strokes = solid(o.selected ? cAccent : cBorderDefault);
  rCard.strokeWeight = o.selected ? 2 : 1;
  rCard.cornerRadius = 6;
  rCard.resize(1128, 56);

  const radioCircle = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER', primaryAxisAlignItems: 'CENTER' });
  radioCircle.resize(20, 20);
  radioCircle.cornerRadius = 10;
  radioCircle.strokes = solid(o.selected ? cAccent : cBorderStrong);
  radioCircle.strokeWeight = 2;
  if (o.selected) {
    const dot = figma.createAutoLayout('HORIZONTAL');
    dot.resize(10, 10);
    dot.cornerRadius = 5;
    dot.fills = solid(cAccent);
    radioCircle.appendChild(dot);
  }
  rCard.appendChild(radioCircle);

  const rTextCol = figma.createAutoLayout('VERTICAL', { itemSpacing: 2 });
  rTextCol.appendChild(createText(o.opt, 'Bold', 15, o.selected ? cPrimary : cInk));
  rTextCol.appendChild(createText(o.desc, 'Regular', 13, cInkSecondary));
  rCard.appendChild(rTextCol);

  formCard2.appendChild(rCard);
}

const btnRow2 = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 16 });
const btnBack2 = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 20, paddingRight: 20, paddingTop: 13, paddingBottom: 13 });
btnBack2.fills = solid(cSurface);
btnBack2.strokes = solid(cBorderStrong);
btnBack2.strokeWeight = 1;
btnBack2.cornerRadius = 6;
btnBack2.appendChild(createText('← Kembali ke Langkah 1', 'Medium', 15, cInkSecondary));
btnRow2.appendChild(btnBack2);

const btnNext2 = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 24, paddingRight: 24, paddingTop: 13, paddingBottom: 13 });
btnNext2.fills = solid(cPrimary);
btnNext2.cornerRadius = 6;
btnNext2.appendChild(createText('Lihat Hasil Analisis Dokumen →', 'Bold', 15, cSurface));
btnRow2.appendChild(btnNext2);
formCard2.appendChild(btnRow2);

p2Content.appendChild(formCard2);
sP2.appendChild(p2Content);
sP2.appendChild(createFooterDesktop());
targetPage.appendChild(sP2);

return {
  status: 'BATCH1_SUCCESS',
  screens: targetPage.children.map(c => ({ id: c.id, name: c.name, width: c.width, height: c.height, x: c.x, y: c.y }))
};
"""

out_file = r"C:\Users\ghali\.gemini\antigravity\scratch\jr-portal-kantor-cabang\prototype\tools\figma_batch1_wizard.js"
with open(out_file, "w", encoding="utf-8") as f:
    f.write(code.strip())
print(f"Generated {out_file} successfully")
