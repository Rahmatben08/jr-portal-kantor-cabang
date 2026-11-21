
// 1. Load Fonts
await figma.loadFontAsync({ family: 'Public Sans', style: 'Regular' });
await figma.loadFontAsync({ family: 'Public Sans', style: 'Medium' });
await figma.loadFontAsync({ family: 'Public Sans', style: 'SemiBold' });
await figma.loadFontAsync({ family: 'Public Sans', style: 'Bold' });

// 2. Switch to Page 3:2
const targetPage = figma.root.children.find(p => p.id === '3:2') || figma.currentPage;
await figma.setCurrentPageAsync(targetPage);
targetPage.name = "01 Fondasi, Tokens & Komponen (Fase 2)";

// Clear old children if any
for (const child of targetPage.children) {
  child.remove();
}

// 3. Create Logo Image
const logoBytes = figma.base64Decode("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");
const logoImg = figma.createImage(logoBytes);
const logoPaint = { type: 'IMAGE', scaleMode: 'FIT', imageHash: logoImg.hash };

// Helper colors
const rgb = (r, g, b) => ({ r: r/255, g: g/255, b: b/255 });
const solid = (color, opacity = 1) => [{ type: 'SOLID', color, opacity }];

const cPrimary = rgb(1, 69, 125);       // #01457D Jasa Raharja Blue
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

function createText(text, fontStyle = 'Regular', fontSize = 16, color = cInk) {
  const t = figma.createText();
  t.fontName = { family: 'Public Sans', style: fontStyle };
  t.fontSize = fontSize;
  t.characters = text;
  t.fills = solid(color);
  return t;
}

// Master Layout Frame
const mainFrame = figma.createAutoLayout('VERTICAL', {
  name: 'Fondasi Sistem Desain & Komponen Master (Fase 2)',
  itemSpacing: 48,
  paddingLeft: 48,
  paddingRight: 48,
  paddingTop: 48,
  paddingBottom: 48
});
mainFrame.fills = solid(cCanvas);
mainFrame.x = 100;
mainFrame.y = 100;

// ==========================================
// 1. SECTION: COVER & DESIGN TOKENS
// ==========================================
const tokenSection = figma.createAutoLayout('VERTICAL', { itemSpacing: 16 });
tokenSection.appendChild(createText('1. PALET WARNA RESMI & TOKEN DESAIN (DISUAIKAN DENGAN JASARAHARJA.CO.ID)', 'Bold', 22, cPrimary));
tokenSection.appendChild(createText('Standar warna korporat PT Jasa Raharja (Persero) dengan kepatuhan kontras WCAG 2.2 Level AAA/AA.', 'Regular', 16, cInkSecondary));

const swatchesRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 16 });
const colors = [
  { name: 'Primary Blue (8.52:1 AAA)', hex: '#01457D', col: cPrimary },
  { name: 'Primary Navy Hover', hex: '#00326C', col: cPrimaryHover },
  { name: 'Accent Blue (Logo)', hex: '#016DB7', col: cAccent },
  { name: 'Soft Sky (Surface)', hex: '#F0F9FF', col: cSoftSky, border: true },
  { name: 'Dark Ink (#0F172A)', hex: '#0F172A', col: cInk },
  { name: 'Secondary Ink', hex: '#475569', col: cInkSecondary },
  { name: 'Success (#16A34A)', hex: '#16A34A', col: cSuccess },
  { name: 'Warning (#D97706)', hex: '#D97706', col: cWarning }
];

for (const c of colors) {
  const box = figma.createAutoLayout('VERTICAL', { itemSpacing: 8, paddingLeft: 12, paddingRight: 12, paddingTop: 12, paddingBottom: 12 });
  box.fills = solid(cSurface);
  box.strokes = solid(cBorderDefault);
  box.strokeWeight = 1;
  box.cornerRadius = 6;
  box.resize(150, 110);

  const rect = figma.createRectangle();
  rect.resize(126, 44);
  rect.cornerRadius = 4;
  rect.fills = solid(c.col);
  if (c.border) {
    rect.strokes = solid(cBorderDefault);
    rect.strokeWeight = 1;
  }
  box.appendChild(rect);

  const label = createText(c.name, 'SemiBold', 12, cInk);
  const code = createText(c.hex, 'Regular', 12, cInkSecondary);
  box.appendChild(label);
  box.appendChild(code);
  swatchesRow.appendChild(box);
}
tokenSection.appendChild(swatchesRow);
mainFrame.appendChild(tokenSection);

// ==========================================
// 2. SECTION: HEADER DESKTOP (1280px)
// ==========================================
const headerSection = figma.createAutoLayout('VERTICAL', { itemSpacing: 16 });
headerSection.appendChild(createText('2. KOMPONEN HEADER RESMI (DESKTOP 1280px & MOBILE 390px)', 'Bold', 22, cPrimary));

// Prototype Banner
const banner = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 8, paddingLeft: 24, paddingRight: 24, paddingTop: 8, paddingBottom: 8 });
banner.fills = solid(rgb(238, 242, 255));
banner.strokes = solid(rgb(199, 210, 254));
banner.strokeWeight = 1;
banner.resize(1280, 36);
banner.appendChild(createText('Prototipe penelitian — Bukan situs resmi PT Jasa Raharja', 'Medium', 14, rgb(67, 56, 202)));

// Desktop Header Frame
const headerDesk = figma.createAutoLayout('HORIZONTAL', {
  itemSpacing: 32,
  paddingLeft: 32,
  paddingRight: 32,
  paddingTop: 12,
  paddingBottom: 12
});
headerDesk.fills = solid(cSurface);
headerDesk.strokes = solid(cBorderDefault);
headerDesk.strokeWeight = 1;
headerDesk.resize(1280, 72);
headerDesk.primaryAxisAlignItems = 'SPACE_BETWEEN';
headerDesk.counterAxisAlignItems = 'CENTER';

// Brand Group (Logo + Text)
const brandGroup = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 12, counterAxisAlignItems: 'CENTER' });
const logoRect = figma.createRectangle();
logoRect.resize(48, 40);
logoRect.fills = [logoPaint];
brandGroup.appendChild(logoRect);

const titleCol = figma.createAutoLayout('VERTICAL', { itemSpacing: 2 });
titleCol.appendChild(createText('Portal Informasi Kantor Cabang', 'Bold', 16, cPrimary));
titleCol.appendChild(createText('PT Jasa Raharja (Persero) (contoh)', 'Regular', 14, cInkSecondary));
brandGroup.appendChild(titleCol);
headerDesk.appendChild(brandGroup);

// Nav Links
const navGroup = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 24, counterAxisAlignItems: 'CENTER' });
navGroup.appendChild(createText('Kantor Cabang', 'Bold', 16, cPrimary));
navGroup.appendChild(createText('Panduan Santunan', 'Medium', 16, cInk));
navGroup.appendChild(createText('Layanan Konsultasi', 'Medium', 16, cInk));
navGroup.appendChild(createText('Dasar Hukum', 'Medium', 16, cInk));
navGroup.appendChild(createText('FAQ', 'Medium', 16, cInk));
navGroup.appendChild(createText('Lacak Tiket', 'Medium', 16, cInk));
headerDesk.appendChild(navGroup);

const headerContainer = figma.createAutoLayout('VERTICAL', { itemSpacing: 0 });
headerContainer.appendChild(banner);
headerContainer.appendChild(headerDesk);
headerSection.appendChild(headerContainer);
mainFrame.appendChild(headerSection);

// ==========================================
// 3. SECTION: TOMBOL & STATUS
// ==========================================
const btnSection = figma.createAutoLayout('VERTICAL', { itemSpacing: 16 });
btnSection.appendChild(createText('3. SPESIMEN TOMBOL (BUTTON VARIANTS)', 'Bold', 22, cPrimary));

const btnRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 16, counterAxisAlignItems: 'CENTER' });

// Primary Button
const btnPrimary = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 20, paddingRight: 20, paddingTop: 10, paddingBottom: 10 });
btnPrimary.fills = solid(cPrimary);
btnPrimary.cornerRadius = 6;
btnPrimary.appendChild(createText('Cari kantor cabang', 'SemiBold', 16, cSurface));
btnRow.appendChild(btnPrimary);

// Secondary Button
const btnSecondary = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 20, paddingRight: 20, paddingTop: 10, paddingBottom: 10 });
btnSecondary.fills = solid(cSurface);
btnSecondary.strokes = solid(cBorderDefault);
btnSecondary.strokeWeight = 1;
btnSecondary.cornerRadius = 6;
btnSecondary.appendChild(createText('Panduan Santunan', 'SemiBold', 16, cInk));
btnRow.appendChild(btnSecondary);

// Ghost Button
const btnGhost = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 16, paddingRight: 16, paddingTop: 10, paddingBottom: 10 });
btnGhost.fills = [];
btnGhost.appendChild(createText('Lihat Semua Berita &rarr;', 'SemiBold', 16, cPrimary));
btnRow.appendChild(btnGhost);

// Disabled Button
const btnDisabled = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 20, paddingRight: 20, paddingTop: 10, paddingBottom: 10 });
btnDisabled.fills = solid(rgb(226, 232, 240));
btnDisabled.cornerRadius = 6;
btnDisabled.appendChild(createText('Langkah Berikutnya', 'SemiBold', 16, rgb(100, 116, 139)));
btnRow.appendChild(btnDisabled);

btnSection.appendChild(btnRow);
mainFrame.appendChild(btnSection);

// ==========================================
// 4. SECTION: FORMULIR & KONTROL INPUT
// ==========================================
const formSection = figma.createAutoLayout('VERTICAL', { itemSpacing: 16 });
formSection.appendChild(createText('4. FORMULIR & KONTROL INPUT', 'Bold', 22, cPrimary));

const formBox = figma.createAutoLayout('VERTICAL', { itemSpacing: 16, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 });
formBox.fills = solid(cSurface);
formBox.strokes = solid(cBorderDefault);
formBox.strokeWeight = 1;
formBox.cornerRadius = 8;
formBox.resize(640, 240);

const inpGroup1 = figma.createAutoLayout('VERTICAL', { itemSpacing: 6 });
inpGroup1.appendChild(createText('Pilih Kantor Cabang Terdekat', 'SemiBold', 14, cInk));
const selectBox = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10, counterAxisAlignItems: 'CENTER' });
selectBox.fills = solid(cSurface);
selectBox.strokes = solid(cBorderStrong);
selectBox.strokeWeight = 1;
selectBox.cornerRadius = 6;
selectBox.resize(592, 42);
selectBox.primaryAxisAlignItems = 'SPACE_BETWEEN';
selectBox.appendChild(createText('Kantor Cabang Palembang — Jl. Contoh No. 1 (contoh)', 'Regular', 16, cInk));
selectBox.appendChild(createText('▼', 'Regular', 12, cInkSecondary));
inpGroup1.appendChild(selectBox);
formBox.appendChild(inpGroup1);

const inpGroup2 = figma.createAutoLayout('VERTICAL', { itemSpacing: 6 });
inpGroup2.appendChild(createText('Nomor Kontak Pemohon', 'SemiBold', 14, cInk));
const inputPhone = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10 });
inputPhone.fills = solid(cSurface);
inputPhone.strokes = solid(cBorderStrong);
inputPhone.strokeWeight = 1;
inputPhone.cornerRadius = 6;
inputPhone.resize(592, 42);
inputPhone.appendChild(createText('0812-XXXX-7890 (contoh)', 'Regular', 16, cInk));
inpGroup2.appendChild(inputPhone);
formBox.appendChild(inpGroup2);

formSection.appendChild(formBox);
mainFrame.appendChild(formSection);

// ==========================================
// 5. SECTION: LENCANA & CATATAN INTERNAL
// ==========================================
const badgeSection = figma.createAutoLayout('VERTICAL', { itemSpacing: 16 });
badgeSection.appendChild(createText('5. LENCANA STATUS & CATATAN INTERNAL STAF', 'Bold', 22, cPrimary));

const badgeRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 12 });
const badges = [
  { text: 'Baru Masuk', bg: rgb(239, 246, 255), fg: rgb(29, 78, 216), stroke: rgb(147, 197, 253) },
  { text: 'Sedang Diproses', bg: rgb(240, 253, 250), fg: rgb(15, 118, 110), stroke: rgb(153, 246, 228) },
  { text: 'Selesai', bg: rgb(240, 253, 244), fg: rgb(21, 128, 61), stroke: rgb(187, 247, 208) },
  { text: 'Terverifikasi', bg: rgb(240, 253, 244), fg: rgb(21, 128, 61), stroke: rgb(187, 247, 208) }
];

for (const b of badges) {
  const bgBadge = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 10, paddingRight: 10, paddingTop: 4, paddingBottom: 4 });
  bgBadge.fills = solid(b.bg);
  bgBadge.strokes = solid(b.stroke);
  bgBadge.strokeWeight = 1;
  bgBadge.cornerRadius = 12;
  bgBadge.appendChild(createText(b.text, 'SemiBold', 14, b.fg));
  badgeRow.appendChild(bgBadge);
}
badgeSection.appendChild(badgeRow);

// Internal Note Box
const internalNote = figma.createAutoLayout('VERTICAL', { itemSpacing: 8, paddingLeft: 16, paddingRight: 16, paddingTop: 14, paddingBottom: 14 });
internalNote.fills = solid(rgb(255, 253, 240));
internalNote.strokes = solid(rgb(217, 119, 6));
internalNote.strokeWeight = 2;
internalNote.dashPattern = [6, 4];
internalNote.cornerRadius = 6;
internalNote.resize(640, 90);

const noteBadge = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 });
noteBadge.fills = solid(rgb(254, 243, 199));
noteBadge.strokes = solid(rgb(245, 158, 11));
noteBadge.strokeWeight = 1;
noteBadge.cornerRadius = 4;
noteBadge.appendChild(createText('[CATATAN INTERNAL — HANYA STAF]', 'Bold', 12, rgb(146, 64, 14)));
internalNote.appendChild(noteBadge);

internalNote.appendChild(createText('Petugas A (18 Nov 2026, 09:15 WIB, contoh): Berkas pengajuan awal telah diterima di kantor cabang. Sedang dalam proses pengecekan kelengkapan administrasi.', 'Regular', 14, cInk));
badgeSection.appendChild(internalNote);
mainFrame.appendChild(badgeSection);

// ==========================================
// 6. SECTION: KODE TIKET & PIN (TABULAR NUMS)
// ==========================================
const ticketSection = figma.createAutoLayout('VERTICAL', { itemSpacing: 16 });
ticketSection.appendChild(createText('6. DISPLAY KODE TIKET & 6-DIGIT PIN (TABULAR NUMS)', 'Bold', 22, cPrimary));

const ticketCard = figma.createAutoLayout('VERTICAL', { itemSpacing: 8, paddingLeft: 20, paddingRight: 20, paddingTop: 16, paddingBottom: 16 });
ticketCard.fills = solid(cCanvas);
ticketCard.strokes = solid(cBorderDefault);
ticketCard.strokeWeight = 1;
ticketCard.cornerRadius = 8;
ticketCard.resize(440, 110);

ticketCard.appendChild(createText('KS-20261118-7QF4', 'Bold', 26, cPrimary));

const tAct = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 12, counterAxisAlignItems: 'CENTER' });
tAct.primaryAxisAlignItems = 'SPACE_BETWEEN';
tAct.resize(400, 36);
tAct.appendChild(createText('PIN Rahasia: 482910 (contoh)', 'Medium', 14, cInkSecondary));

const copyBtn = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 12, paddingRight: 12, paddingTop: 4, paddingBottom: 4 });
copyBtn.fills = solid(cSurface);
copyBtn.strokes = solid(cBorderDefault);
copyBtn.strokeWeight = 1;
copyBtn.cornerRadius = 4;
copyBtn.appendChild(createText('Salin Kode', 'SemiBold', 14, cPrimary));
tAct.appendChild(copyBtn);
ticketCard.appendChild(tAct);

ticketSection.appendChild(ticketCard);
mainFrame.appendChild(ticketSection);

// ==========================================
// 7. SECTION: FOOTER RESMI (SESUAI JASARAHARJA.CO.ID)
// ==========================================
const footerSection = figma.createAutoLayout('VERTICAL', { itemSpacing: 16 });
footerSection.appendChild(createText('7. FOOTER INSTITUSIONAL RESMI (SESUAI WEB INDUK)', 'Bold', 22, cPrimary));

const footerDesk = figma.createAutoLayout('VERTICAL', { itemSpacing: 24, paddingLeft: 32, paddingRight: 32, paddingTop: 32, paddingBottom: 32 });
footerDesk.fills = solid(cSurface);
footerDesk.strokes = solid(cBorderDefault);
footerDesk.strokeWeight = 1;
footerDesk.resize(1280, 220);

const fBrandRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 16, counterAxisAlignItems: 'MIN' });
const fLogoRect = figma.createRectangle();
fLogoRect.resize(48, 44);
fLogoRect.fills = [logoPaint];
fBrandRow.appendChild(fLogoRect);

const fTextCol = figma.createAutoLayout('VERTICAL', { itemSpacing: 4 });
fTextCol.appendChild(createText('PT Jasa Raharja (Persero)', 'Bold', 16, cInk));
fTextCol.appendChild(createText('Melaksanakan Asuransi Kecelakaan Penumpang Alat Angkutan Umum dan Asuransi Tanggung Jawab Menurut Hukum Terhadap Pihak Ketiga sebagaimana diatur UU No. 33 & 34 Tahun 1964 berikut peraturan pelaksanaannya (contoh).', 'Regular', 14, cInkSecondary));
fBrandRow.appendChild(fTextCol);
footerDesk.appendChild(fBrandRow);

const contactRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 32 });
contactRow.appendChild(createText('Kantor Pusat: Jl. H. R. Rasuna Said Kav. C-2 Kuningan, Jakarta 12920 (contoh)', 'Regular', 14, cInkSecondary));
contactRow.appendChild(createText('Contact Center: 1500020 (contoh)', 'Medium', 14, cPrimary));
contactRow.appendChild(createText('SMS/WA: 081210500500 (contoh)', 'Medium', 14, cPrimary));
footerDesk.appendChild(contactRow);

const fNavRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 24 });
fNavRow.appendChild(createText('Kebijakan Privasi', 'Medium', 14, cInkSecondary));
fNavRow.appendChild(createText('Dasar Hukum', 'Medium', 14, cInkSecondary));
fNavRow.appendChild(createText('Penafian Penelitian', 'Medium', 14, cInkSecondary));
fNavRow.appendChild(createText('Tanya Jawab (FAQ)', 'Medium', 14, cInkSecondary));
fNavRow.appendChild(createText('Kanal Resmi Jasa Raharja', 'Medium', 14, cInkSecondary));
footerDesk.appendChild(fNavRow);

footerSection.appendChild(footerDesk);
mainFrame.appendChild(footerSection);

return {
  status: 'SUCCESS',
  createdFrameId: mainFrame.id,
  createdFrameName: mainFrame.name,
  width: mainFrame.width,
  height: mainFrame.height,
  pageName: targetPage.name
};
