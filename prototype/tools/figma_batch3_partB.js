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

function createAdminBanner(width = 1280) {
  const b = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 8, paddingLeft: 48, paddingRight: 48, paddingTop: 8, paddingBottom: 8 });
  b.fills = solid(rgb(238, 242, 255));
  b.strokes = solid(rgb(199, 210, 254));
  b.strokeWeight = 1;
  b.resize(width, 36);
  b.appendChild(createText('Prototipe penelitian — Acuan visual antarmuka staf (Implementasi akhir Filament 5)', 'Medium', 14, rgb(67, 56, 202)));
  return b;
}

function createAdminHeader(activeTab = 'Kotak Masuk') {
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

  const brand = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 14, counterAxisAlignItems: 'CENTER' });
  brand.appendChild(createEmblem());
  const titleCol = figma.createAutoLayout('VERTICAL', { itemSpacing: 2 });
  titleCol.appendChild(createText('Panel Staf Admin Jasa Raharja', 'Bold', 18, cPrimary));
  titleCol.appendChild(createText('Kantor Cabang Palembang (contoh)', 'Regular', 14, cInkSecondary));
  brand.appendChild(titleCol);
  header.appendChild(brand);

  const nav = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 24, counterAxisAlignItems: 'CENTER' });
  const tabs = ['Kotak Masuk', 'Detail Tiket', 'Dasbor Statistik', 'Pengaturan Kantor'];
  for (const t of tabs) {
    if (t === activeTab) {
      const pill = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 12, paddingRight: 12, paddingTop: 6, paddingBottom: 6 });
      pill.fills = solid(cSoftSky);
      pill.cornerRadius = 6;
      pill.appendChild(createText(t, 'Bold', 15, cPrimary));
      nav.appendChild(pill);
    } else {
      nav.appendChild(createText(t, 'Medium', 15, cInk));
    }
  }
  nav.appendChild(createText('Portal Publik', 'Medium', 15, cInkSecondary));
  nav.appendChild(createText('Keluar', 'Medium', 15, cDanger));
  header.appendChild(nav);
  return header;
}

function createAdminFooter() {
  const footer = figma.createAutoLayout('VERTICAL', { itemSpacing: 20, paddingLeft: 48, paddingRight: 48, paddingTop: 32, paddingBottom: 32 });
  footer.fills = solid(cSurface);
  footer.strokes = solid(cBorderDefault);
  footer.strokeWeight = 1;
  footer.resize(1280, 200);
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


// Clean up any old 14 and 15
for (const child of [...targetPage.children]) {
  if (child.name.includes("14-Admin-Detail-Tiket") || child.name.includes("15-Admin-Dasbor")) {
    child.remove();
  }
}
// ========================================================
// ROW 4, SCREEN 3: 14-ADMIN-DETAIL-TIKET-DESKTOP (1280px)
// ========================================================
const s14 = figma.createAutoLayout('VERTICAL', { name: '14-Admin-Detail-Tiket-Desktop (1280px)', itemSpacing: 0 });
s14.fills = solid(cCanvas);
s14.resize(1280, 100);
s14.layoutSizingVertical = 'HUG';
s14.x = 2820;
s14.y = 3500;

s14.appendChild(createAdminBanner(1280));
s14.appendChild(createAdminHeader('Detail Tiket'));

const s14Content = figma.createAutoLayout('VERTICAL', { itemSpacing: 20, paddingLeft: 48, paddingRight: 48, paddingTop: 30, paddingBottom: 40 });
s14Content.fills = solid(cCanvas);
s14Content.resize(1280, 600);
s14Content.layoutSizingVertical = 'HUG';

// Back & Breadcrumb
const bcRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 10, counterAxisAlignItems: 'CENTER' });
bcRow.appendChild(createText('← Kembali ke Antrean Kotak Masuk', 'Bold', 14, cPrimary));
bcRow.appendChild(createText('•', 'Regular', 14, cBorderStrong));
bcRow.appendChild(createText('Tiket #KS-20261119-0821', 'Medium', 14, cInkSecondary));
s14Content.appendChild(bcRow);

// Ticket Title Bar
const tktTitleBar = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER', paddingLeft: 24, paddingRight: 24, paddingTop: 16, paddingBottom: 16 });
tktTitleBar.fills = solid(cSurface);
tktTitleBar.strokes = solid(cBorderDefault);
tktTitleBar.strokeWeight = 1;
tktTitleBar.cornerRadius = 8;
tktTitleBar.resize(1184, 72);
tktTitleBar.primaryAxisAlignItems = 'SPACE_BETWEEN';

const tktTitleLeft = figma.createAutoLayout('VERTICAL', { itemSpacing: 4 });
tktTitleLeft.appendChild(createText('Tiket #KS-20261119-0821: Klarifikasi Kuitansi RS Charitas', 'Bold', 20, cInk));
tktTitleLeft.appendChild(createText('Diajukan oleh Tn. Budi Santoso (contoh) • 19 November 2026, 09:15 WIB', 'Regular', 13, cInkSecondary));
tktTitleBar.appendChild(tktTitleLeft);

const tktBadges = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 10, counterAxisAlignItems: 'CENTER' });
const bStat = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 10, paddingRight: 10, paddingTop: 4, paddingBottom: 4 });
bStat.fills = solid(cSoftSky);
bStat.cornerRadius = 6;
bStat.appendChild(createText('Status: Sedang Ditangani', 'Bold', 12, cPrimary));
tktBadges.appendChild(bStat);

const bSla = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 10, paddingRight: 10, paddingTop: 4, paddingBottom: 4 });
bSla.fills = solid(cWarningBg);
bSla.strokes = solid(cWarning);
bSla.strokeWeight = 1;
bSla.cornerRadius = 6;
bSla.appendChild(createText('Sisa SLA: 01j 45m', 'Bold', 12, rgb(180, 83, 9)));
tktBadges.appendChild(bSla);
tktTitleBar.appendChild(tktBadges);

s14Content.appendChild(tktTitleBar);

// Split Layout: 2 Columns (Left: 760px Conversation & Editor, Right: 400px Metadata & Disposition)
const splitGrid = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 24 });
splitGrid.resize(1184, 500);
splitGrid.layoutSizingVertical = 'HUG';

// --- LEFT COLUMN: 760px ---
const colLeft = figma.createAutoLayout('VERTICAL', { itemSpacing: 20 });
colLeft.resize(760, 500);
colLeft.layoutSizingVertical = 'HUG';

// Message 1 (Pemohon)
const msgPemohon = figma.createAutoLayout('VERTICAL', { itemSpacing: 8, paddingLeft: 20, paddingRight: 20, paddingTop: 16, paddingBottom: 16 });
msgPemohon.fills = solid(cSurfaceMuted);
msgPemohon.strokes = solid(cBorderSubtle);
msgPemohon.strokeWeight = 1;
msgPemohon.cornerRadius = 8;
msgPemohon.resize(760, 100);
msgPemohon.layoutSizingVertical = 'HUG';
const m1Head = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER' });
m1Head.primaryAxisAlignItems = 'SPACE_BETWEEN';
m1Head.resize(720, 20);
m1Head.appendChild(createText('Tn. Budi Santoso (Pemohon) (contoh)', 'Bold', 14, cInk));
m1Head.appendChild(createText('19 Nov 2026, 09:15 WIB', 'Regular', 12, cInkSecondary));
msgPemohon.appendChild(m1Head);
msgPemohon.appendChild(createWrappingText('Selamat pagi admin Jasa Raharja Cabang Palembang. Mau bertanya, untuk kuitansi perawatan IGD RS Charitas apakah harus legalisir basah dari direksi RS atau cukup cap stempel dari kasir rawat inap? Karena berkas kami masih tertahan di bagian administrasi RS. Terima kasih banyak atas infonya.', 'Regular', 14, cInk, 720));
colLeft.appendChild(msgPemohon);

// Internal Note (CATATAN INTERNAL STAF)
const noteInternal = figma.createAutoLayout('VERTICAL', { itemSpacing: 8, paddingLeft: 20, paddingRight: 20, paddingTop: 16, paddingBottom: 16 });
noteInternal.fills = solid(cWarningBg);
noteInternal.strokes = solid(cWarning);
noteInternal.strokeWeight = 1;
noteInternal.dashPattern = [4, 4];
noteInternal.cornerRadius = 8;
noteInternal.resize(760, 90);
noteInternal.layoutSizingVertical = 'HUG';
const nHead = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 10, counterAxisAlignItems: 'CENTER' });
const nBadge = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 });
nBadge.fills = solid(rgb(254, 240, 138));
nBadge.cornerRadius = 4;
nBadge.appendChild(createText('CATATAN INTERNAL — HANYA STAF', 'Bold', 11, rgb(133, 77, 14)));
nHead.appendChild(nBadge);
nHead.appendChild(createText('Oleh Petugas Ahmad F. (contoh) • 19 Nov 2026, 09:40 WIB', 'Regular', 12, cInkSecondary));
noteInternal.appendChild(nHead);
noteInternal.appendChild(createWrappingText('Data IRSMS Polda Sumsel terverifikasi: LP/112/XI/2026/Lantas Polrestabes Palembang. RS Charitas sudah terintegrasi JR Care, koordinasi dengan PIC RS an. Sdr. Ridwan sudah dilakukan untuk penagihan langsung (overbooking).', 'Regular', 13, rgb(113, 63, 18), 720));
colLeft.appendChild(noteInternal);

// Message 2 (Petugas Staf)
const msgStaf = figma.createAutoLayout('VERTICAL', { itemSpacing: 8, paddingLeft: 20, paddingRight: 20, paddingTop: 16, paddingBottom: 16 });
msgStaf.fills = solid(cSoftSky);
msgStaf.strokes = solid(rgb(186, 230, 253));
msgStaf.strokeWeight = 1;
msgStaf.cornerRadius = 8;
msgStaf.resize(760, 90);
msgStaf.layoutSizingVertical = 'HUG';
const m2Head = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER' });
m2Head.primaryAxisAlignItems = 'SPACE_BETWEEN';
m2Head.resize(720, 20);
m2Head.appendChild(createText('Petugas Staf Jasa Raharja (Ahmad Fauzi) (contoh)', 'Bold', 14, cPrimary));
m2Head.appendChild(createText('19 Nov 2026, 10:00 WIB', 'Regular', 12, cInkSecondary));
msgStaf.appendChild(m2Head);
msgStaf.appendChild(createWrappingText('Selamat pagi Bapak Budi. Cukup menggunakan kuitansi bermaterai dengan cap stempel basah resmi kasir/keuangan RS Charitas. Selain itu, karena RS Charitas telah bekerja sama dalam sistem JR Care, Bapak juga dapat meminta formulir penagihan langsung agar biaya dijamin langsung oleh Jasa Raharja hingga batas maksimal plafon luka-luka Rp20.000.000.', 'Regular', 14, cInk, 720));
colLeft.appendChild(msgStaf);

// Editor Form
const editorBox = figma.createAutoLayout('VERTICAL', { itemSpacing: 14, paddingLeft: 20, paddingRight: 20, paddingTop: 18, paddingBottom: 18 });
editorBox.fills = solid(cSurface);
editorBox.strokes = solid(cBorderDefault);
editorBox.strokeWeight = 1;
editorBox.cornerRadius = 8;
editorBox.resize(760, 220);
editorBox.layoutSizingVertical = 'HUG';
editorBox.appendChild(createText('Tulis Tanggapan Resmi Staf atau Tambah Catatan Internal', 'Bold', 15, cInk));

// Template picker
const tmplRow = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER', itemSpacing: 10 });
tmplRow.appendChild(createText('Gunakan Templat Cepat:', 'Regular', 13, cInkSecondary));
const tmplDrop = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 10, paddingRight: 10, paddingTop: 4, paddingBottom: 4, itemSpacing: 6, counterAxisAlignItems: 'CENTER' });
tmplDrop.fills = solid(cCanvas);
tmplDrop.strokes = solid(cBorderDefault);
tmplDrop.strokeWeight = 1;
tmplDrop.cornerRadius = 4;
tmplDrop.appendChild(createText('Penjelasan Jaminan RS (JR Care)', 'Medium', 12, cInk));
tmplDrop.appendChild(createText('▼', 'Regular', 10, cInkSecondary));
tmplRow.appendChild(tmplDrop);
editorBox.appendChild(tmplRow);

// Text area
const txtArea = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 14, paddingRight: 14, paddingTop: 12, paddingBottom: 12 });
txtArea.fills = solid(cSurface);
txtArea.strokes = solid(cBorderDefault);
txtArea.strokeWeight = 1;
txtArea.cornerRadius = 6;
txtArea.resize(720, 80);
txtArea.appendChild(createWrappingText('Ketik tanggapan resmi kedinasan atau klik templat di atas...', 'Regular', 13, cInkSecondary, 690));
editorBox.appendChild(txtArea);

// Action buttons row
const actRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 12, counterAxisAlignItems: 'CENTER' });
actRow.primaryAxisAlignItems = 'SPACE_BETWEEN';
actRow.resize(720, 38);

const btnKirimResmi = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 18, paddingRight: 18, paddingTop: 10, paddingBottom: 10 });
btnKirimResmi.fills = solid(cPrimary);
btnKirimResmi.cornerRadius = 6;
btnKirimResmi.appendChild(createText('Kirim Tanggapan Resmi ke Pemohon', 'Bold', 13, cSurface));
actRow.appendChild(btnKirimResmi);

const btnCatatanInt = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 16, paddingRight: 16, paddingTop: 10, paddingBottom: 10 });
btnCatatanInt.fills = solid(cWarningBg);
btnCatatanInt.strokes = solid(cWarning);
btnCatatanInt.strokeWeight = 1;
btnCatatanInt.cornerRadius = 6;
btnCatatanInt.appendChild(createText('+ Simpan Sebagai Catatan Internal', 'Bold', 13, rgb(146, 64, 14)));
actRow.appendChild(btnCatatanInt);

editorBox.appendChild(actRow);
colLeft.appendChild(editorBox);
splitGrid.appendChild(colLeft);

// --- RIGHT COLUMN: 400px Sidebar ---
const colRight = figma.createAutoLayout('VERTICAL', { itemSpacing: 16 });
colRight.resize(400, 500);
colRight.layoutSizingVertical = 'HUG';

// Card 1: Data Pemohon (UU PDP Compliant)
const cardPemohon = figma.createAutoLayout('VERTICAL', { itemSpacing: 12, paddingLeft: 20, paddingRight: 20, paddingTop: 18, paddingBottom: 18 });
cardPemohon.fills = solid(cSurface);
cardPemohon.strokes = solid(cBorderDefault);
cardPemohon.strokeWeight = 1;
cardPemohon.cornerRadius = 8;
cardPemohon.resize(400, 200);
cardPemohon.layoutSizingVertical = 'HUG';
cardPemohon.appendChild(createText('Informasi Pemohon (Privasi UU PDP)', 'Bold', 15, cInk));

function createMetaField(label, val) {
  const f = figma.createAutoLayout('VERTICAL', { itemSpacing: 2 });
  f.appendChild(createText(label, 'Regular', 12, cInkSecondary));
  f.appendChild(createText(val, 'SemiBold', 13, cInk));
  return f;
}
cardPemohon.appendChild(createMetaField('Nama Pemohon', 'Budi Santoso (contoh)'));
cardPemohon.appendChild(createMetaField('Nomor Kontak', '0812-****-4321 (dimaskir)'));
cardPemohon.appendChild(createMetaField('Email', 'b***@gmail.com (dimaskir)'));
cardPemohon.appendChild(createMetaField('Kantor Cabang Tujuan', 'Kantor Cabang Palembang (contoh)'));
colRight.appendChild(cardPemohon);

// Card 2: Status Eskalasi & Disposisi
const cardEskalasi = figma.createAutoLayout('VERTICAL', { itemSpacing: 14, paddingLeft: 20, paddingRight: 20, paddingTop: 18, paddingBottom: 18 });
cardEskalasi.fills = solid(cSurface);
cardEskalasi.strokes = solid(cBorderDefault);
cardEskalasi.strokeWeight = 1;
cardEskalasi.cornerRadius = 8;
cardEskalasi.resize(400, 220);
cardEskalasi.layoutSizingVertical = 'HUG';
cardEskalasi.appendChild(createText('Disposisi & Eskalasi Internal', 'Bold', 15, cInk));

const fPetugas = figma.createAutoLayout('VERTICAL', { itemSpacing: 4 });
fPetugas.appendChild(createText('Petugas Penanggung Jawab', 'Regular', 12, cInkSecondary));
const pBox = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 12, paddingRight: 12, paddingTop: 8, paddingBottom: 8 });
pBox.fills = solid(cCanvas);
pBox.strokes = solid(cBorderDefault);
pBox.strokeWeight = 1;
pBox.cornerRadius = 6;
pBox.resize(360, 36);
pBox.appendChild(createText('Ahmad Fauzi (Seksi Santunan) (contoh)', 'Medium', 13, cInk));
fPetugas.appendChild(pBox);
cardEskalasi.appendChild(fPetugas);

const btnTutup = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 16, paddingRight: 16, paddingTop: 10, paddingBottom: 10, counterAxisAlignItems: 'CENTER' });
btnTutup.primaryAxisAlignItems = 'CENTER';
btnTutup.fills = solid(cSuccessBg);
btnTutup.strokes = solid(cSuccess);
btnTutup.strokeWeight = 1;
btnTutup.cornerRadius = 6;
btnTutup.resize(360, 40);
btnTutup.appendChild(createText('✓ Tandai Tiket Telah Selesai', 'Bold', 13, cSuccess));
cardEskalasi.appendChild(btnTutup);

colRight.appendChild(cardEskalasi);
splitGrid.appendChild(colRight);

s14Content.appendChild(splitGrid);
s14.appendChild(s14Content);
s14.appendChild(createAdminFooter());


// ========================================================
// ROW 4, SCREEN 4: 15-ADMIN-DASBOR-DESKTOP (1280px)
// ========================================================
const s15 = figma.createAutoLayout('VERTICAL', { name: '15-Admin-Dasbor-Desktop (1280px)', itemSpacing: 0 });
s15.fills = solid(cCanvas);
s15.resize(1280, 100);
s15.layoutSizingVertical = 'HUG';
s15.x = 4180;
s15.y = 3500;

s15.appendChild(createAdminBanner(1280));
s15.appendChild(createAdminHeader('Dasbor Statistik'));

const s15Content = figma.createAutoLayout('VERTICAL', { itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 });
s15Content.fills = solid(cCanvas);
s15Content.resize(1280, 600);
s15Content.layoutSizingVertical = 'HUG';

// Title + Periode Filter
const s15TitleRow = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER' });
s15TitleRow.primaryAxisAlignItems = 'SPACE_BETWEEN';
s15TitleRow.resize(1184, 50);

const s15TitleCol = figma.createAutoLayout('VERTICAL', { itemSpacing: 4 });
s15TitleCol.appendChild(createText('Dasbor Kinerja & Pemenuhan SLA Layanan Cabang', 'Bold', 26, cPrimary));
s15TitleCol.appendChild(createText('Statistik agregat operasional Kantor Cabang Palembang (contoh).', 'Regular', 14, cInkSecondary));
s15TitleRow.appendChild(s15TitleCol);

const filterPeriod = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 14, paddingRight: 14, paddingTop: 8, paddingBottom: 8, itemSpacing: 8, counterAxisAlignItems: 'CENTER' });
filterPeriod.fills = solid(cSurface);
filterPeriod.strokes = solid(cBorderDefault);
filterPeriod.strokeWeight = 1;
filterPeriod.cornerRadius = 6;
filterPeriod.appendChild(createText('Periode: November 2026 (contoh)', 'SemiBold', 13, cInk));
filterPeriod.appendChild(createText('▼', 'Regular', 10, cInkSecondary));
s15TitleRow.appendChild(filterPeriod);
s15Content.appendChild(s15TitleRow);

// 4 Big Metric Cards
const mCardsRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 16 });
mCardsRow.resize(1184, 110);
function createBigMetric(title, val, subtitle, trend, trendColor) {
  const mc = figma.createAutoLayout('VERTICAL', { itemSpacing: 6, paddingLeft: 20, paddingRight: 20, paddingTop: 18, paddingBottom: 18 });
  mc.fills = solid(cSurface);
  mc.strokes = solid(cBorderDefault);
  mc.strokeWeight = 1;
  mc.cornerRadius = 8;
  mc.resize(284, 110);
  mc.appendChild(createText(title, 'Medium', 13, cInkSecondary));
  mc.appendChild(createText(val, 'Bold', 26, cInk));
  const subRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 8, counterAxisAlignItems: 'CENTER' });
  subRow.appendChild(createText(trend, 'Bold', 12, trendColor));
  subRow.appendChild(createText(subtitle, 'Regular', 12, cInkSecondary));
  mc.appendChild(subRow);
  return mc;
}
mCardsRow.appendChild(createBigMetric('Total Konsultasi Masuk', '142 Tiket', 'vs bln lalu', '+12.4%', cSuccess));
mCardsRow.appendChild(createBigMetric('Rata-rata Respon Awal', '24 Menit', 'Target < 60m', 'Sangat Baik', cSuccess));
mCardsRow.appendChild(createBigMetric('Kepatuhan Batas SLA', '97.2%', 'Standar Nasional', 'Memenuhi', cPrimary));
mCardsRow.appendChild(createBigMetric('Indeks Kepuasan Pemohon', '4.85 / 5.0', '98 ulasan', '+0.15', cSuccess));
s15Content.appendChild(mCardsRow);

// Chart Cards: 2 Columns
const chartsRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 20 });
chartsRow.resize(1184, 380);
chartsRow.layoutSizingVertical = 'HUG';

// Left Chart: Kategori Konsultasi
const chart1 = figma.createAutoLayout('VERTICAL', { itemSpacing: 16, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 });
chart1.fills = solid(cSurface);
chart1.strokes = solid(cBorderDefault);
chart1.strokeWeight = 1;
chart1.cornerRadius = 8;
chart1.resize(582, 380);
chart1.layoutSizingVertical = 'HUG';
chart1.appendChild(createText('Distribusi Topik Konsultasi Pemohon', 'Bold', 16, cInk));
chart1.appendChild(createText('Persentase pertanyaan yang masuk berdasarkan kategori layanan (contoh).', 'Regular', 13, cInkSecondary));

function createBarMetric(cat, pct, count, barWidth) {
  const col = figma.createAutoLayout('VERTICAL', { itemSpacing: 6 });
  const rowInfo = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER' });
  rowInfo.primaryAxisAlignItems = 'SPACE_BETWEEN';
  rowInfo.resize(534, 18);
  rowInfo.appendChild(createText(cat, 'Medium', 13, cInk));
  rowInfo.appendChild(createText(`${count} tiket (${pct}%)`, 'Bold', 13, cInkSecondary));
  col.appendChild(rowInfo);

  const track = figma.createAutoLayout('HORIZONTAL');
  track.fills = solid(cSurfaceMuted);
  track.cornerRadius = 4;
  track.resize(534, 12);
  const fill = figma.createAutoLayout('HORIZONTAL');
  fill.fills = solid(cPrimary);
  fill.cornerRadius = 4;
  fill.resize(barWidth, 12);
  track.appendChild(fill);
  col.appendChild(track);
  return col;
}
chart1.appendChild(createBarMetric('Kelengkapan Kuitansi & Berkas RS', '44', '62', 235));
chart1.appendChild(createBarMetric('Prosedur Santunan Luka-Luka & Cacat', '28', '40', 150));
chart1.appendChild(createBarMetric('Syarat Santunan Meninggal Dunia & Ahli Waris', '18', '26', 96));
chart1.appendChild(createBarMetric('Jadwal Pelayanan Samsat & Kas Keliling', '10', '14', 53));

chartsRow.appendChild(chart1);

// Right Chart: Kinerja SLA Harian
const chart2 = figma.createAutoLayout('VERTICAL', { itemSpacing: 16, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 });
chart2.fills = solid(cSurface);
chart2.strokes = solid(cBorderDefault);
chart2.strokeWeight = 1;
chart2.cornerRadius = 8;
chart2.resize(582, 380);
chart2.layoutSizingVertical = 'HUG';
chart2.appendChild(createText('Waktu Respon Rata-rata per Hari Kerja', 'Bold', 16, cInk));
chart2.appendChild(createText('Evaluasi kecepatan tanggapan staf dibandingkan ambang batas SLA 60 menit.', 'Regular', 13, cInkSecondary));

function createDayRow(day, min, status, statusColor) {
  const r = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER', paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10 });
  r.primaryAxisAlignItems = 'SPACE_BETWEEN';
  r.fills = solid(cCanvas);
  r.cornerRadius = 6;
  r.resize(534, 40);
  r.appendChild(createText(day, 'Medium', 13, cInk));
  const rRight = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 12, counterAxisAlignItems: 'CENTER' });
  rRight.appendChild(createText(`${min} Menit (contoh)`, 'Bold', 13, cInk));
  const st = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 });
  st.fills = solid(statusColor === cSuccess ? cSuccessBg : cWarningBg);
  st.cornerRadius = 4;
  st.appendChild(createText(status, 'Bold', 11, statusColor));
  rRight.appendChild(st);
  r.appendChild(rRight);
  return r;
}
chart2.appendChild(createDayRow('Senin', '22', 'Sangat Cepat', cSuccess));
chart2.appendChild(createDayRow('Selasa', '28', 'Sangat Cepat', cSuccess));
chart2.appendChild(createDayRow('Rabu', '35', 'Sesuai SLA', cSuccess));
chart2.appendChild(createDayRow('Kamis', '19', 'Sangat Cepat', cSuccess));
chart2.appendChild(createDayRow('Jumat', '16', 'Sangat Cepat', cSuccess));

chartsRow.appendChild(chart2);
s15Content.appendChild(chartsRow);

s15.appendChild(s15Content);
s15.appendChild(createAdminFooter());


return { status: 'Part B complete: 14 & 15 created', created: [s14.id, s15.id] };