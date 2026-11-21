# Script to build perfected Figma Fase 2 Showcase code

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

// 2. Switch to Page 3:2
const targetPage = figma.root.children.find(p => p.id === '3:2') || figma.currentPage;
await figma.setCurrentPageAsync(targetPage);
targetPage.name = "01 Fondasi, Tokens & Komponen (Fase 2)";

// Clear old children
for (const child of targetPage.children) {{
  child.remove();
}}

// Helper colors
const rgb = (r, g, b) => ({{ r: r/255, g: g/255, b: b/255 }});
const solid = (color, opacity = 1) => [{{ type: 'SOLID', color, opacity }}];

const cPrimary = rgb(1, 69, 125);       // #01457D Jasa Raharja Blue (AAA 8.52:1)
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

// Master Layout Frame
const mainFrame = figma.createAutoLayout('VERTICAL', {{
  name: 'Fondasi Sistem Desain & Komponen Master (Fase 2)',
  itemSpacing: 48,
  paddingLeft: 48,
  paddingRight: 48,
  paddingTop: 48,
  paddingBottom: 48
}});
mainFrame.fills = solid(cCanvas);
mainFrame.x = 100;
mainFrame.y = 100;

// ==========================================
// 1. SECTION: COVER & DESIGN TOKENS
// ==========================================
const tokenSection = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 16 }});
tokenSection.appendChild(createText('1. PALET WARNA RESMI & TOKEN DESAIN (DISUAIKAN DENGAN JASARAHARJA.CO.ID)', 'Bold', 22, cPrimary));
tokenSection.appendChild(createText('Standar warna korporat PT Jasa Raharja (Persero) dengan kepatuhan kontras WCAG 2.2 Level AAA/AA.', 'Regular', 16, cInkSecondary));

const swatchesRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 16 }});
const colors = [
  {{ name: 'Primary Blue (8.52:1 AAA)', hex: '#01457D', col: cPrimary }},
  {{ name: 'Primary Navy Hover', hex: '#00326C', col: cPrimaryHover }},
  {{ name: 'Accent Blue (Logo)', hex: '#016DB7', col: cAccent }},
  {{ name: 'Soft Sky (Surface)', hex: '#F0F9FF', col: cSoftSky, border: true }},
  {{ name: 'Dark Ink (#0F172A)', hex: '#0F172A', col: cInk }},
  {{ name: 'Secondary Ink', hex: '#475569', col: cInkSecondary }},
  {{ name: 'Success (#16A34A)', hex: '#16A34A', col: cSuccess }},
  {{ name: 'Warning (#D97706)', hex: '#D97706', col: cWarning }}
];

for (const c of colors) {{
  const box = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 8, paddingLeft: 12, paddingRight: 12, paddingTop: 12, paddingBottom: 12 }});
  box.fills = solid(cSurface);
  box.strokes = solid(cBorderDefault);
  box.strokeWeight = 1;
  box.cornerRadius = 6;
  box.resize(150, 110);

  const rect = figma.createRectangle();
  rect.resize(126, 44);
  rect.cornerRadius = 4;
  rect.fills = solid(c.col);
  if (c.border) {{
    rect.strokes = solid(cBorderDefault);
    rect.strokeWeight = 1;
  }}
  box.appendChild(rect);

  const label = createText(c.name, 'SemiBold', 12, cInk);
  const code = createText(c.hex, 'Regular', 12, cInkSecondary);
  box.appendChild(label);
  box.appendChild(code);
  swatchesRow.appendChild(box);
}}
tokenSection.appendChild(swatchesRow);
mainFrame.appendChild(tokenSection);

// ==========================================
// 2. SECTION: HEADER DESKTOP (1280px)
// ==========================================
const headerSection = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 16 }});
headerSection.appendChild(createText('2. KOMPONEN HEADER RESMI (DESKTOP 1280px & MOBILE 390px)', 'Bold', 22, cPrimary));

// Prototype Banner
const banner = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 8, paddingLeft: 24, paddingRight: 24, paddingTop: 8, paddingBottom: 8 }});
banner.fills = solid(rgb(238, 242, 255));
banner.strokes = solid(rgb(199, 210, 254));
banner.strokeWeight = 1;
banner.resize(1280, 36);
banner.appendChild(createText('Prototipe penelitian — Bukan situs resmi PT Jasa Raharja', 'Medium', 14, rgb(67, 56, 202)));

// Desktop Header Frame
const headerDesk = figma.createAutoLayout('HORIZONTAL', {{
  itemSpacing: 32,
  paddingLeft: 32,
  paddingRight: 32,
  paddingTop: 12,
  paddingBottom: 12
}});
headerDesk.fills = solid(cSurface);
headerDesk.strokes = solid(cBorderDefault);
headerDesk.strokeWeight = 1;
headerDesk.resize(1280, 72);
headerDesk.primaryAxisAlignItems = 'SPACE_BETWEEN';
headerDesk.counterAxisAlignItems = 'CENTER';

// Brand Group (Logo + Text)
const brandGroup = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 12, counterAxisAlignItems: 'CENTER' }});
const emblem = createEmblem();
brandGroup.appendChild(emblem);

const titleCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 2 }});
titleCol.appendChild(createText('Portal Informasi Kantor Cabang', 'Bold', 16, cPrimary));
titleCol.appendChild(createText('PT Jasa Raharja (Persero) (contoh)', 'Regular', 14, cInkSecondary));
brandGroup.appendChild(titleCol);
headerDesk.appendChild(brandGroup);

// Nav Links
const navGroup = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24, counterAxisAlignItems: 'CENTER' }});
navGroup.appendChild(createText('Kantor Cabang', 'Bold', 16, cPrimary));
navGroup.appendChild(createText('Panduan Santunan', 'Medium', 16, cInk));
navGroup.appendChild(createText('Layanan Konsultasi', 'Medium', 16, cInk));
navGroup.appendChild(createText('Dasar Hukum', 'Medium', 16, cInk));
navGroup.appendChild(createText('FAQ', 'Medium', 16, cInk));
navGroup.appendChild(createText('Lacak Tiket', 'Medium', 16, cInk));
headerDesk.appendChild(navGroup);

const headerContainer = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 0 }});
headerContainer.appendChild(banner);
headerContainer.appendChild(headerDesk);
headerSection.appendChild(headerContainer);
mainFrame.appendChild(headerSection);

// ==========================================
// 3. SECTION: TOMBOL & STATUS
// ==========================================
const btnSection = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 16 }});
btnSection.appendChild(createText('3. SPESIMEN TOMBOL (BUTTON VARIANTS)', 'Bold', 22, cPrimary));

const btnRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 16, counterAxisAlignItems: 'CENTER' }});

// Primary Button
const btnPrimary = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 20, paddingRight: 20, paddingTop: 10, paddingBottom: 10 }});
btnPrimary.fills = solid(cPrimary);
btnPrimary.cornerRadius = 6;
btnPrimary.appendChild(createText('Cari kantor cabang', 'SemiBold', 16, cSurface));
btnRow.appendChild(btnPrimary);

// Secondary Button
const btnSecondary = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 20, paddingRight: 20, paddingTop: 10, paddingBottom: 10 }});
btnSecondary.fills = solid(cSurface);
btnSecondary.strokes = solid(cBorderDefault);
btnSecondary.strokeWeight = 1;
btnSecondary.cornerRadius = 6;
btnSecondary.appendChild(createText('Panduan Santunan', 'SemiBold', 16, cInk));
btnRow.appendChild(btnSecondary);

// Ghost Button
const btnGhost = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 16, paddingRight: 16, paddingTop: 10, paddingBottom: 10 }});
btnGhost.fills = [];
btnGhost.appendChild(createText('Lihat Semua Berita →', 'SemiBold', 16, cPrimary));
btnRow.appendChild(btnGhost);

// Disabled Button
const btnDisabled = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 20, paddingRight: 20, paddingTop: 10, paddingBottom: 10 }});
btnDisabled.fills = solid(rgb(226, 232, 240));
btnDisabled.cornerRadius = 6;
btnDisabled.appendChild(createText('Langkah Berikutnya', 'SemiBold', 16, rgb(100, 116, 139)));
btnRow.appendChild(btnDisabled);

btnSection.appendChild(btnRow);
mainFrame.appendChild(btnSection);

// ==========================================
// 4. SECTION: FORMULIR & KONTROL INPUT
// ==========================================
const formSection = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 16 }});
formSection.appendChild(createText('4. FORMULIR & KONTROL INPUT', 'Bold', 22, cPrimary));

const formBox = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 16, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 }});
formBox.fills = solid(cSurface);
formBox.strokes = solid(cBorderDefault);
formBox.strokeWeight = 1;
formBox.cornerRadius = 8;
formBox.resize(640, 240);

const inpGroup1 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
inpGroup1.appendChild(createText('Pilih Kantor Cabang Terdekat', 'SemiBold', 14, cInk));
const selectBox = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10, counterAxisAlignItems: 'CENTER' }});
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

const inpGroup2 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
inpGroup2.appendChild(createText('Nomor Kontak Pemohon', 'SemiBold', 14, cInk));
const inputPhone = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10 }});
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
const badgeSection = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 16 }});
badgeSection.appendChild(createText('5. LENCANA STATUS & CATATAN INTERNAL STAF', 'Bold', 22, cPrimary));

const badgeRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 12 }});
const badges = [
  {{ text: 'Baru Masuk', bg: rgb(239, 246, 255), fg: rgb(29, 78, 216), stroke: rgb(147, 197, 253) }},
  {{ text: 'Sedang Diproses', bg: rgb(240, 253, 250), fg: rgb(15, 118, 110), stroke: rgb(153, 246, 228) }},
  {{ text: 'Selesai', bg: rgb(240, 253, 244), fg: rgb(21, 128, 61), stroke: rgb(187, 247, 208) }},
  {{ text: 'Terverifikasi', bg: rgb(240, 253, 244), fg: rgb(21, 128, 61), stroke: rgb(187, 247, 208) }}
];

for (const b of badges) {{
  const bgBadge = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 10, paddingRight: 10, paddingTop: 4, paddingBottom: 4 }});
  bgBadge.fills = solid(b.bg);
  bgBadge.strokes = solid(b.stroke);
  bgBadge.strokeWeight = 1;
  bgBadge.cornerRadius = 12;
  bgBadge.appendChild(createText(b.text, 'SemiBold', 14, b.fg));
  badgeRow.appendChild(bgBadge);
}}
badgeSection.appendChild(badgeRow);

// Internal Note Box
const internalNote = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 10, paddingLeft: 20, paddingRight: 20, paddingTop: 16, paddingBottom: 16 }});
internalNote.fills = solid(rgb(255, 253, 240));
internalNote.strokes = solid(rgb(217, 119, 6));
internalNote.strokeWeight = 2;
internalNote.dashPattern = [6, 4];
internalNote.cornerRadius = 6;
internalNote.resize(640, 105);

const noteBadge = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 }});
noteBadge.fills = solid(rgb(254, 243, 199));
noteBadge.strokes = solid(rgb(245, 158, 11));
noteBadge.strokeWeight = 1;
noteBadge.cornerRadius = 4;
noteBadge.appendChild(createText('[CATATAN INTERNAL — HANYA STAF]', 'Bold', 12, rgb(146, 64, 14)));
internalNote.appendChild(noteBadge);

const noteContent = createWrappingText('Petugas A (18 Nov 2026, 09:15 WIB, contoh): Berkas pengajuan awal telah diterima di kantor cabang. Sedang dalam proses pengecekan kelengkapan administrasi.', 'Regular', 14, cInk, 590);
internalNote.appendChild(noteContent);

badgeSection.appendChild(internalNote);
mainFrame.appendChild(badgeSection);

// ==========================================
// 6. SECTION: KODE TIKET & PIN (TABULAR NUMS)
// ==========================================
const ticketSection = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 16 }});
ticketSection.appendChild(createText('6. DISPLAY KODE TIKET & 6-DIGIT PIN (TABULAR NUMS)', 'Bold', 22, cPrimary));

const ticketCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 10, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 }});
ticketCard.fills = solid(cCanvas);
ticketCard.strokes = solid(cBorderDefault);
ticketCard.strokeWeight = 1;
ticketCard.cornerRadius = 8;
ticketCard.resize(440, 115);

ticketCard.appendChild(createText('KS-20261118-7QF4', 'Bold', 26, cPrimary));

const tAct = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 12, counterAxisAlignItems: 'CENTER' }});
tAct.primaryAxisAlignItems = 'SPACE_BETWEEN';
tAct.resize(392, 36);
tAct.appendChild(createText('PIN Rahasia: 482910 (contoh)', 'Medium', 14, cInkSecondary));

const copyBtn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 12, paddingRight: 12, paddingTop: 6, paddingBottom: 6 }});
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
const footerSection = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 16 }});
footerSection.appendChild(createText('7. FOOTER INSTITUSIONAL RESMI (SESUAI WEB INDUK)', 'Bold', 22, cPrimary));

const footerDesk = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 20, paddingLeft: 32, paddingRight: 32, paddingTop: 28, paddingBottom: 28 }});
footerDesk.fills = solid(cSurface);
footerDesk.strokes = solid(cBorderDefault);
footerDesk.strokeWeight = 1;
footerDesk.resize(1280, 240);

const fBrandRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 16, counterAxisAlignItems: 'MIN' }});
const fEmblem = createEmblem();
fBrandRow.appendChild(fEmblem);

const fTextCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 4 }});
fTextCol.appendChild(createText('PT Jasa Raharja (Persero)', 'Bold', 16, cInk));

const fMandate = createWrappingText('Melaksanakan Asuransi Kecelakaan Penumpang Alat Angkutan Umum dan Asuransi Tanggung Jawab Menurut Hukum Terhadap Pihak Ketiga sebagaimana diatur UU No. 33 & 34 Tahun 1964 berikut peraturan pelaksanaannya (contoh).', 'Regular', 14, cInkSecondary, 1150);
fTextCol.appendChild(fMandate);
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

footerSection.appendChild(footerDesk);
mainFrame.appendChild(footerSection);

// Attach main frame to page canvas
targetPage.appendChild(mainFrame);
footerDesk.layoutSizingVertical = 'HUG';

return {{

  status: 'SUCCESS',
  createdFrameId: mainFrame.id,
  createdFrameName: mainFrame.name,
  width: mainFrame.width,
  height: mainFrame.height,
  pageName: targetPage.name
}};
"""

with open('prototype/tools/figma_fase2_perfect.js', 'w', encoding='utf-8') as f:
    f.write(js_code)

print("Generated prototype/tools/figma_fase2_perfect.js, length:", len(js_code))
