import os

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

function createHeaderDesktop(activeNav = 'Layanan Konsultasi') {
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

// Clean up existing 08, 09, 11 if any
for (const child of [...targetPage.children]) {
  if (child.name.includes("08-Konsultasi") || child.name.includes("09-Konsultasi") || child.name.includes("11-Konsultasi")) {
    child.remove();
  }
}

// Reposition 10-Konsultasi-Lacak to Row 3: x=2820, y=2200
const p10 = targetPage.findOne(n => n.name.includes("10-Konsultasi-Lacak"));
if (p10) {
  p10.x = 2820;
  p10.y = 2200;
}

// ========================================================
// ROW 3, SCREEN 1: 08-KONSULTASI-FORM-DESKTOP (1280px)
// ========================================================
const sK1 = figma.createAutoLayout('VERTICAL', { name: '08-Konsultasi-Form-Desktop (1280px)', itemSpacing: 0 });
sK1.fills = solid(cCanvas);
sK1.resize(1280, 100);
sK1.layoutSizingVertical = 'HUG';
sK1.x = 100;
sK1.y = 2200;

sK1.appendChild(createBanner(1280));
sK1.appendChild(createHeaderDesktop('Layanan Konsultasi'));

const k1Content = figma.createAutoLayout('VERTICAL', { itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 });
k1Content.fills = solid(cCanvas);
k1Content.resize(1280, 500);
k1Content.layoutSizingVertical = 'HUG';

k1Content.appendChild(createText('Kirim Konsultasi Santunan Online', 'Bold', 28, cPrimary));
k1Content.appendChild(createText('Ajukan pertanyaan seputar kelengkapan dokumen atau informasi kantor kepada petugas cabang terdekat.', 'Regular', 15, cInkSecondary));

// Warning box: Data sensitif
const warnBox = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 14, paddingLeft: 20, paddingRight: 20, paddingTop: 14, paddingBottom: 14, counterAxisAlignItems: 'CENTER' });
warnBox.fills = solid(cWarningBg);
warnBox.strokes = solid(cWarning);
warnBox.strokeWeight = 1;
warnBox.cornerRadius = 8;
warnBox.resize(1184, 56);
warnBox.layoutSizingVertical = 'HUG';
const warnCol = figma.createAutoLayout('VERTICAL', { itemSpacing: 2 });
warnCol.appendChild(createText('Penting: Jangan Tuliskan Data Sensitif', 'Bold', 15, cWarning));
warnCol.appendChild(createText('Demi privasi Anda, JANGAN menuliskan NIK KTP, nomor Kartu Keluarga, atau nomor rekening bank di dalam formulir ini.', 'Regular', 14, rgb(120, 53, 15)));
warnBox.appendChild(warnCol);
k1Content.appendChild(warnBox);

// Form Card
const fCardK = figma.createAutoLayout('VERTICAL', { itemSpacing: 18, paddingLeft: 28, paddingRight: 28, paddingTop: 24, paddingBottom: 24 });
fCardK.fills = solid(cSurface);
fCardK.strokes = solid(cBorderDefault);
fCardK.strokeWeight = 1;
fCardK.cornerRadius = 8;
fCardK.resize(1184, 450);
fCardK.layoutSizingVertical = 'HUG';

// Field 1: Kantor Cabang
const fg1 = figma.createAutoLayout('VERTICAL', { itemSpacing: 6 });
fg1.appendChild(createText('Kantor Cabang Tujuan *', 'Medium', 14, cInk));
const sel1 = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER', paddingLeft: 14, paddingRight: 14, paddingTop: 11, paddingBottom: 11 });
sel1.primaryAxisAlignItems = 'SPACE_BETWEEN';
sel1.fills = solid(cCanvas);
sel1.strokes = solid(cBorderStrong);
sel1.strokeWeight = 1;
sel1.cornerRadius = 6;
sel1.resize(1128, 44);
sel1.appendChild(createText('Kantor Cabang Palembang — Jl. Kolonel H. Barlian No. 12 (contoh)', 'Regular', 14, cInk));
sel1.appendChild(createText('▾', 'Regular', 14, cInkSecondary));
fg1.appendChild(sel1);
fCardK.appendChild(fg1);

// Field 2: Topik
const fg2 = figma.createAutoLayout('VERTICAL', { itemSpacing: 6 });
fg2.appendChild(createText('Topik Pertanyaan *', 'Medium', 14, cInk));
const sel2 = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER', paddingLeft: 14, paddingRight: 14, paddingTop: 11, paddingBottom: 11 });
sel2.primaryAxisAlignItems = 'SPACE_BETWEEN';
sel2.fills = solid(cCanvas);
sel2.strokes = solid(cBorderStrong);
sel2.strokeWeight = 1;
sel2.cornerRadius = 6;
sel2.resize(1128, 44);
sel2.appendChild(createText('Kelengkapan Dokumen Persyaratan Santunan (contoh)', 'Regular', 14, cInk));
sel2.appendChild(createText('▾', 'Regular', 14, cInkSecondary));
fg2.appendChild(sel2);
fCardK.appendChild(fg2);

// Field 3: Subjek
const fg3 = figma.createAutoLayout('VERTICAL', { itemSpacing: 6 });
fg3.appendChild(createText('Subjek Pertanyaan *', 'Medium', 14, cInk));
const inpSub = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 14, paddingRight: 14, paddingTop: 11, paddingBottom: 11 });
inpSub.fills = solid(cCanvas);
inpSub.strokes = solid(cBorderStrong);
inpSub.strokeWeight = 1;
inpSub.cornerRadius = 6;
inpSub.resize(1128, 44);
inpSub.appendChild(createText('Pertanyaan Berkas Kuitansi Rumah Sakit (contoh)', 'Regular', 14, cInk));
fg3.appendChild(inpSub);
fCardK.appendChild(fg3);

// Field 4: Textarea
const fg4 = figma.createAutoLayout('VERTICAL', { itemSpacing: 6 });
fg4.appendChild(createText('Isi Pertanyaan / Kronologi Umum *', 'Medium', 14, cInk));
const inpArea = figma.createAutoLayout('VERTICAL', { paddingLeft: 14, paddingRight: 14, paddingTop: 12, paddingBottom: 12 });
inpArea.fills = solid(cCanvas);
inpArea.strokes = solid(cBorderStrong);
inpArea.strokeWeight = 1;
inpArea.cornerRadius = 6;
inpArea.resize(1128, 96);
inpArea.appendChild(createText('Mohon informasi apakah kuitansi asli rumah sakit rujukan luar kota dapat diajukan bersamaan dengan berkas santunan korban kecelakaan lalu lintas? (contoh)', 'Regular', 14, cInk));
fg4.appendChild(inpArea);
fg4.appendChild(createText('Karakter: 142/2000 (contoh). Jangan menuliskan NIK, nomor rekening, atau identitas pribadi sensitif.', 'Regular', 13, cInkSecondary));
fCardK.appendChild(fg4);

// Submit Button
const btnSubmitK = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 24, paddingRight: 24, paddingTop: 13, paddingBottom: 13 });
btnSubmitK.fills = solid(cPrimary);
btnSubmitK.cornerRadius = 6;
btnSubmitK.appendChild(createText('Kirim Pertanyaan Konsultasi →', 'Bold', 15, cSurface));
fCardK.appendChild(btnSubmitK);

k1Content.appendChild(fCardK);
sK1.appendChild(k1Content);
sK1.appendChild(createFooterDesktop());
targetPage.appendChild(sK1);

// ========================================================
// ROW 3, SCREEN 2: 09-KONSULTASI-KONFIRMASI-DESKTOP (1280px)
// ========================================================
const sK2 = figma.createAutoLayout('VERTICAL', { name: '09-Konsultasi-Konfirmasi-Desktop (1280px)', itemSpacing: 0 });
sK2.fills = solid(cCanvas);
sK2.resize(1280, 100);
sK2.layoutSizingVertical = 'HUG';
sK2.x = 1460;
sK2.y = 2200;

sK2.appendChild(createBanner(1280));
sK2.appendChild(createHeaderDesktop('Layanan Konsultasi'));

const k2Content = figma.createAutoLayout('VERTICAL', { itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 });
k2Content.fills = solid(cCanvas);
k2Content.resize(1280, 500);
k2Content.layoutSizingVertical = 'HUG';

// Success Header
const succRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 16, counterAxisAlignItems: 'CENTER' });
const sIcon = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER', primaryAxisAlignItems: 'CENTER' });
sIcon.resize(48, 48);
sIcon.cornerRadius = 24;
sIcon.fills = solid(cSuccessBg);
sIcon.strokes = solid(cSuccess);
sIcon.strokeWeight = 2;
sIcon.appendChild(createText('✓', 'Bold', 24, cSuccess));
succRow.appendChild(sIcon);

const succText = figma.createAutoLayout('VERTICAL', { itemSpacing: 4 });
succText.appendChild(createText('Pertanyaan Konsultasi Berhasil Dicatat', 'Bold', 28, cPrimary));
succText.appendChild(createText('Tiket Anda telah diteruskan ke petugas Kantor Cabang Palembang (contoh).', 'Regular', 15, cInkSecondary));
succRow.appendChild(succText);
k2Content.appendChild(succRow);

// Danger Warning
const dBox = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 14, paddingLeft: 20, paddingRight: 20, paddingTop: 14, paddingBottom: 14, counterAxisAlignItems: 'CENTER' });
dBox.fills = solid(cDangerBg);
dBox.strokes = solid(cDanger);
dBox.strokeWeight = 1;
dBox.cornerRadius = 8;
dBox.resize(1184, 56);
dBox.layoutSizingVertical = 'HUG';
const dCol = figma.createAutoLayout('VERTICAL', { itemSpacing: 2 });
dCol.appendChild(createText('PENTING — SIMPAN KODE & PIN ANDA SEKARANG', 'Bold', 15, cDanger));
dCol.appendChild(createText('PIN 6 digit ini HANYA TAMPIL SATU KALI pada halaman ini demi kerahasiaan Anda. Salin atau simpan sekarang.', 'Regular', 14, rgb(153, 27, 27)));
dBox.appendChild(dCol);
k2Content.appendChild(dBox);

// Ticket & PIN Presentation Card
const tBoxCard = figma.createAutoLayout('VERTICAL', { itemSpacing: 20, paddingLeft: 28, paddingRight: 28, paddingTop: 24, paddingBottom: 24 });
tBoxCard.fills = solid(cSurface);
tBoxCard.strokes = solid(cBorderDefault);
tBoxCard.strokeWeight = 1;
tBoxCard.cornerRadius = 8;
tBoxCard.resize(1184, 300);
tBoxCard.layoutSizingVertical = 'HUG';

// Ticket Code Row
const tcRow = figma.createAutoLayout('VERTICAL', { itemSpacing: 8 });
tcRow.appendChild(createText('KODE TIKET ANDA:', 'Bold', 13, cInkSecondary));
const codeBar = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 14, counterAxisAlignItems: 'CENTER', paddingLeft: 16, paddingRight: 16, paddingTop: 10, paddingBottom: 10 });
codeBar.fills = solid(cCanvas);
codeBar.strokes = solid(cBorderStrong);
codeBar.strokeWeight = 1;
codeBar.cornerRadius = 6;
codeBar.resize(550, 48);
codeBar.primaryAxisAlignItems = 'SPACE_BETWEEN';
codeBar.appendChild(createText('KS-20261118-7QF4 (contoh)', 'Bold', 18, cPrimary));
const salinBtn = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 12, paddingRight: 12, paddingTop: 6, paddingBottom: 6 });
salinBtn.fills = solid(cSurface);
salinBtn.strokes = solid(cBorderStrong);
salinBtn.strokeWeight = 1;
salinBtn.cornerRadius = 4;
salinBtn.appendChild(createText('Salin Kode', 'Medium', 13, cInk));
codeBar.appendChild(salinBtn);
tcRow.appendChild(codeBar);
tBoxCard.appendChild(tcRow);

// PIN Row
const pinRow = figma.createAutoLayout('VERTICAL', { itemSpacing: 8 });
pinRow.appendChild(createText('PIN RAHASIA (6 DIGIT ANGKA):', 'Bold', 13, cInkSecondary));
const pinBoxRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 10 });
const digits = ['4', '8', '2', '9', '1', '5'];
for (const d of digits) {
  const b = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER', primaryAxisAlignItems: 'CENTER' });
  b.fills = solid(cCanvas);
  b.strokes = solid(cBorderStrong);
  b.strokeWeight = 1.5;
  b.cornerRadius = 6;
  b.resize(46, 48);
  b.appendChild(createText(d, 'Bold', 20, cInk));
  pinBoxRow.appendChild(b);
}
pinRow.appendChild(pinBoxRow);
pinRow.appendChild(createText('Gunakan kombinasi Kode Tiket dan PIN ini untuk membuka balasan petugas di menu Lacak Tiket.', 'Regular', 14, cInkSecondary));
tBoxCard.appendChild(pinRow);

// Action Button
const btnGoLacak = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 24, paddingRight: 24, paddingTop: 13, paddingBottom: 13 });
btnGoLacak.fills = solid(cPrimary);
btnGoLacak.cornerRadius = 6;
btnGoLacak.appendChild(createText('Lanjut ke Halaman Lacak Tiket →', 'Bold', 15, cSurface));
tBoxCard.appendChild(btnGoLacak);

k2Content.appendChild(tBoxCard);
sK2.appendChild(k2Content);
sK2.appendChild(createFooterDesktop());
targetPage.appendChild(sK2);

// ========================================================
// ROW 3, SCREEN 4: 11-KONSULTASI-PERCAKAPAN-DESKTOP (1280px)
// ========================================================
const sK4 = figma.createAutoLayout('VERTICAL', { name: '11-Konsultasi-Percakapan-Desktop (1280px)', itemSpacing: 0 });
sK4.fills = solid(cCanvas);
sK4.resize(1280, 100);
sK4.layoutSizingVertical = 'HUG';
sK4.x = 4180;
sK4.y = 2200;

sK4.appendChild(createBanner(1280));
sK4.appendChild(createHeaderDesktop('Lacak Tiket'));

const k4Content = figma.createAutoLayout('VERTICAL', { itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 });
k4Content.fills = solid(cCanvas);
k4Content.resize(1280, 500);
k4Content.layoutSizingVertical = 'HUG';

// Ticket Header
const tHead = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER', paddingLeft: 24, paddingRight: 24, paddingTop: 16, paddingBottom: 16 });
tHead.primaryAxisAlignItems = 'SPACE_BETWEEN';
tHead.fills = solid(cSurface);
tHead.strokes = solid(cBorderDefault);
tHead.strokeWeight = 1;
tHead.cornerRadius = 8;
tHead.resize(1184, 76);
tHead.layoutSizingVertical = 'HUG';

const tHeadLeft = figma.createAutoLayout('VERTICAL', { itemSpacing: 4 });
tHeadLeft.appendChild(createText('Tiket: KS-20261118-7QF4 (contoh)', 'Bold', 18, cPrimary));
tHeadLeft.appendChild(createText('Tujuan: Kantor Cabang Palembang — Topik: Kelengkapan Dokumen (contoh)', 'Regular', 14, cInkSecondary));
tHead.appendChild(tHeadLeft);

const stPill = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 10, paddingRight: 10, paddingTop: 4, paddingBottom: 4 });
stPill.fills = solid(cSuccessBg);
stPill.strokes = solid(cSuccess);
stPill.strokeWeight = 1;
stPill.cornerRadius = 4;
stPill.appendChild(createText('Dibalas oleh Petugas ✓', 'Bold', 13, cSuccess));
tHead.appendChild(stPill);
k4Content.appendChild(tHead);

// Message 1: Pemohon
const m1Card = figma.createAutoLayout('VERTICAL', { itemSpacing: 10, paddingLeft: 24, paddingRight: 24, paddingTop: 18, paddingBottom: 18 });
m1Card.fills = solid(cSurface);
m1Card.strokes = solid(cBorderDefault);
m1Card.strokeWeight = 1;
m1Card.cornerRadius = 8;
m1Card.resize(1184, 120);
m1Card.layoutSizingVertical = 'HUG';
m1Card.appendChild(createText('Pertanyaan Anda (18 November 2026, 14:15 WIB (contoh)):', 'Bold', 14, cInkSecondary));
m1Card.appendChild(createText('Subjek: Pertanyaan Berkas Kuitansi Rumah Sakit (contoh)', 'Bold', 16, cInk));
m1Card.appendChild(createWrappingText('Mohon informasi apakah kuitansi asli rumah sakit rujukan luar kota dapat diajukan bersamaan dengan berkas santunan korban kecelakaan lalu lintas? (contoh)', 'Regular', 14, cInk, 1136));
k4Content.appendChild(m1Card);

// Message 2: Balasan Resmi Petugas
const m2Card = figma.createAutoLayout('VERTICAL', { itemSpacing: 10, paddingLeft: 24, paddingRight: 24, paddingTop: 18, paddingBottom: 18 });
m2Card.fills = solid(cSoftSky);
m2Card.strokes = solid(cAccent);
m2Card.strokeWeight = 1.5;
m2Card.cornerRadius = 8;
m2Card.resize(1184, 150);
m2Card.layoutSizingVertical = 'HUG';
m2Card.appendChild(createText('Tanggapan Resmi Petugas Jasa Raharja (18 November 2026, 16:30 WIB (contoh)):', 'Bold', 14, cPrimary));
m2Card.appendChild(createText('Petugas Pelayanan: Tim Layanan Kantor Cabang Palembang (contoh)', 'Medium', 14, cInkSecondary));
m2Card.appendChild(createWrappingText('Terima kasih atas pertanyaan Anda. Kuitansi asli dari rumah sakit rujukan tetap sah dan dapat dilampirkan, asalkan disertai dengan resume medis lengkap dan rincian biaya yang dilegalisasi oleh pihak rumah sakit bersangkutan (contoh).', 'Regular', 14, cInk, 1136));
k4Content.appendChild(m2Card);

// Reply Card
const repCard = figma.createAutoLayout('VERTICAL', { itemSpacing: 14, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 });
repCard.fills = solid(cSurface);
repCard.strokes = solid(cBorderDefault);
repCard.strokeWeight = 1;
repCard.cornerRadius = 8;
repCard.resize(1184, 180);
repCard.layoutSizingVertical = 'HUG';
repCard.appendChild(createText('Kirim Balasan Tambahan', 'Bold', 16, cInk));
const repBox = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 14, paddingRight: 14, paddingTop: 12, paddingBottom: 12 });
repBox.fills = solid(cCanvas);
repBox.strokes = solid(cBorderStrong);
repBox.strokeWeight = 1;
repBox.cornerRadius = 6;
repBox.resize(1136, 64);
repBox.appendChild(createText('Ketik tanggapan atau pertanyaan lanjutan di sini (contoh)...', 'Regular', 14, cInkSecondary));
repCard.appendChild(repBox);

const btnRep = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 20, paddingRight: 20, paddingTop: 11, paddingBottom: 11 });
btnRep.fills = solid(cPrimary);
btnRep.cornerRadius = 6;
btnRep.appendChild(createText('Kirim Tanggapan →', 'Bold', 14, cSurface));
repCard.appendChild(btnRep);
k4Content.appendChild(repCard);

sK4.appendChild(k4Content);
sK4.appendChild(createFooterDesktop());
targetPage.appendChild(sK4);

return {
  status: 'BATCH2_SUCCESS',
  screens: targetPage.children.map(c => ({ id: c.id, name: c.name, width: c.width, height: c.height, x: c.x, y: c.y }))
};
"""

out_file = r"C:\Users\ghali\.gemini\antigravity\scratch\jr-portal-kantor-cabang\prototype\tools\figma_batch2_konsultasi.js"
with open(out_file, "w", encoding="utf-8") as f:
    f.write(code.strip())
print(f"Generated {out_file} successfully")
