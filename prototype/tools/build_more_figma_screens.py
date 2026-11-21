# Script to generate additional screens into Page 02 Desain Layar Hi-Fi (Fase 3) in Figma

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

// Remove any existing screen 16, 10, or 02 if previously added
for (const child of targetPage.children) {{
  if (child.name.includes("16-Admin-Kantor") || child.name.includes("10-Konsultasi-Lacak") || child.name.includes("02-Direktori-Kantor")) {{
    child.remove();
  }}
}}

// ==========================================
// 5. SCREEN: 16-ADMIN-KANTOR (DESKTOP 1280px)
// ==========================================
const screenAdmin = figma.createAutoLayout('VERTICAL', {{ name: '16-Admin-Kantor-Desktop (1280px)', itemSpacing: 0 }});
screenAdmin.fills = solid(cCanvas);
screenAdmin.resize(1280, 100);
screenAdmin.layoutSizingVertical = 'HUG';
screenAdmin.x = 4730;
screenAdmin.y = 100;

screenAdmin.appendChild(createBanner(1280, 'Prototipe penelitian — Acuan visual antarmuka staf (Implementasi akhir Filament 5)'));

// Header Staf Admin
const adminHeader = figma.createAutoLayout('HORIZONTAL', {{
  itemSpacing: 32,
  paddingLeft: 48,
  paddingRight: 48,
  paddingTop: 14,
  paddingBottom: 14
}});
adminHeader.fills = solid(cSurface);
adminHeader.strokes = solid(cPrimary);
adminHeader.strokeWeight = 2;
adminHeader.resize(1280, 76);
adminHeader.primaryAxisAlignItems = 'SPACE_BETWEEN';
adminHeader.counterAxisAlignItems = 'CENTER';

const aBrandGroup = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 14, counterAxisAlignItems: 'CENTER' }});
aBrandGroup.appendChild(createEmblem());
const aTitleCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 2 }});
aTitleCol.appendChild(createText('Panel Staf Admin Jasa Raharja', 'Bold', 18, cPrimary));
aTitleCol.appendChild(createText('Kantor Cabang Palembang (contoh)', 'Regular', 14, cInkSecondary));
aBrandGroup.appendChild(aTitleCol);
adminHeader.appendChild(aBrandGroup);

const aNavGroup = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24, counterAxisAlignItems: 'CENTER' }});
aNavGroup.appendChild(createText('Kotak Masuk', 'Medium', 15, cInk));
aNavGroup.appendChild(createText('Detail Tiket', 'Medium', 15, cInk));
aNavGroup.appendChild(createText('Dasbor Statistik', 'Medium', 15, cInk));
aNavGroup.appendChild(createText('Pengaturan Kantor', 'Bold', 15, cPrimary));
aNavGroup.appendChild(createText('Portal Publik', 'Medium', 15, cInkSecondary));
adminHeader.appendChild(aNavGroup);
screenAdmin.appendChild(adminHeader);

// Admin Main Content
const aContent = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 32, paddingBottom: 40 }});
aContent.fills = solid(cCanvas);
aContent.resize(1280, 600);
aContent.layoutSizingVertical = 'HUG';

// Filament info alert
const filamentAlert = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 16, paddingLeft: 20, paddingRight: 20, paddingTop: 14, paddingBottom: 14 }});
filamentAlert.fills = solid(cWarningBg);
filamentAlert.strokes = solid(cWarning);
filamentAlert.strokeWeight = 1;
filamentAlert.cornerRadius = 8;
filamentAlert.resize(1184, 60);
const alertTextCol = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 2 }});
alertTextCol.appendChild(createText('Acuan Visual Antarmuka Staf (Filament 5)', 'Bold', 15, cWarning));
alertTextCol.appendChild(createText('Layar panel staf ini berfungsi sebagai acuan visual dan perilaku fungsional. Implementasi akhir menggunakan Laravel Filament 5.', 'Regular', 14, rgb(120, 53, 15)));
filamentAlert.appendChild(alertTextCol);
aContent.appendChild(filamentAlert);

// Page Title
const aTitleGroup = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 4 }});
aTitleGroup.appendChild(createText('Formulir Kelola Kantor Cabang & Jam Layanan', 'Bold', 26, cPrimary));
aTitleGroup.appendChild(createText('Kelola informasi publik kantor cabang, status verifikasi keabsahan data, serta jadwal jam layanan operasional harian.', 'Regular', 15, cInkSecondary));
aContent.appendChild(aTitleGroup);

// Verification Status Banner
const verifBox = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER', paddingLeft: 24, paddingRight: 24, paddingTop: 18, paddingBottom: 18 }});
verifBox.primaryAxisAlignItems = 'SPACE_BETWEEN';
verifBox.fills = solid(cSurface);
verifBox.strokes = solid(cBorderDefault);
verifBox.strokeWeight = 1;
verifBox.cornerRadius = 8;
verifBox.resize(1184, 76);

const verifLeft = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 4 }});
const verifRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 12, counterAxisAlignItems: 'CENTER' }});
const badgeVerif = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 10, paddingRight: 10, paddingTop: 4, paddingBottom: 4 }});
badgeVerif.fills = solid(cSuccessBg);
badgeVerif.strokes = solid(cSuccess);
badgeVerif.strokeWeight = 1;
badgeVerif.cornerRadius = 4;
badgeVerif.appendChild(createText('Terverifikasi ✓', 'Bold', 13, cSuccess));
verifRow.appendChild(badgeVerif);
verifRow.appendChild(createText('Status Keabsahan Kantor Terkini', 'Bold', 16, cInk));
verifLeft.appendChild(verifRow);
verifLeft.appendChild(createText('Terakhir diverifikasi oleh Tim Pengawas Wilayah pada 10 November 2026 (contoh).', 'Regular', 14, cInkSecondary));
verifBox.appendChild(verifLeft);

const btnTandai = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 18, paddingRight: 18, paddingTop: 10, paddingBottom: 10 }});
btnTandai.fills = solid(cPrimary);
btnTandai.cornerRadius = 6;
btnTandai.appendChild(createText('Tandai Terverifikasi ✓', 'Bold', 14, cSurface));
verifBox.appendChild(btnTandai);
aContent.appendChild(verifBox);

// Form Card
const formCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 16, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 }});
formCard.fills = solid(cSurface);
formCard.strokes = solid(cBorderDefault);
formCard.strokeWeight = 1;
formCard.cornerRadius = 8;
formCard.resize(1184, 180);

formCard.appendChild(createText('Informasi Pokok Kantor', 'Bold', 18, cInk));

const fRow1 = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24 }});
const fCol1 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
fCol1.appendChild(createText('Nama Kantor Cabang', 'Medium', 14, cInk));
const inp1 = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 10, paddingBottom: 10 }});
inp1.fills = solid(cCanvas);
inp1.strokes = solid(cBorderStrong);
inp1.strokeWeight = 1;
inp1.cornerRadius = 6;
inp1.resize(556, 42);
inp1.appendChild(createText('Kantor Cabang Palembang (contoh)', 'Regular', 14, cInk));
fCol1.appendChild(inp1);
fRow1.appendChild(fCol1);

const fCol2 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
fCol2.appendChild(createText('Kategori Kantor', 'Medium', 14, cInk));
const inp2 = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 10, paddingBottom: 10 }});
inp2.fills = solid(cCanvas);
inp2.strokes = solid(cBorderStrong);
inp2.strokeWeight = 1;
inp2.cornerRadius = 6;
inp2.resize(556, 42);
inp2.appendChild(createText('Kantor Cabang Utama', 'Regular', 14, cInk));
fCol2.appendChild(inp2);
fRow1.appendChild(fCol2);
formCard.appendChild(fRow1);

const fRow2 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 6 }});
fRow2.appendChild(createText('Alamat Lengkap Kantor', 'Medium', 14, cInk));
const inp3 = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 10, paddingBottom: 10 }});
inp3.fills = solid(cCanvas);
inp3.strokes = solid(cBorderStrong);
inp3.strokeWeight = 1;
inp3.cornerRadius = 6;
inp3.resize(1136, 42);
inp3.appendChild(createText('Jl. Kolonel H. Barlian No. 12, KM 5.5, Palembang, Sumatera Selatan 30151 (contoh)', 'Regular', 14, cInk));
fRow2.appendChild(inp3);
formCard.appendChild(fRow2);
aContent.appendChild(formCard);

// Schedule Table Card with 3 status: Buka, Tutup, Belum Dikonfirmasi
const tableCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 14, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 }});
tableCard.fills = solid(cSurface);
tableCard.strokes = solid(cBorderDefault);
tableCard.strokeWeight = 1;
tableCard.cornerRadius = 8;
tableCard.resize(1184, 280);

tableCard.appendChild(createText('Jadwal Jam Layanan Harian & Ketersediaan Petugas', 'Bold', 18, cInk));
tableCard.appendChild(createText('Tentukan ketersediaan petugas layanan tatap muka per hari operasional dengan status visual yang jelas (Buka, Tutup, Belum Dikonfirmasi).', 'Regular', 14, cInkSecondary));

const scheduleItems = [
  {{ day: 'Senin', status: 'Buka', bg: cSuccessBg, border: cSuccess, time: '08:00 - 15:30 WIB' }},
  {{ day: 'Selasa', status: 'Buka', bg: cSuccessBg, border: cSuccess, time: '08:00 - 15:30 WIB' }},
  {{ day: 'Rabu', status: 'Buka', bg: cSuccessBg, border: cSuccess, time: '08:00 - 15:30 WIB' }},
  {{ day: 'Kamis', status: 'Buka', bg: cSuccessBg, border: cSuccess, time: '08:00 - 15:30 WIB' }},
  {{ day: 'Jumat', status: 'Buka', bg: cSuccessBg, border: cSuccess, time: '08:00 - 16:00 WIB' }},
  {{ day: 'Sabtu', status: 'Tutup', bg: rgb(254, 242, 242), border: cDanger, time: 'Tutup' }},
  {{ day: 'Minggu / Libur Nasional', status: 'Tutup', bg: rgb(254, 242, 242), border: cDanger, time: 'Tutup' }},
  {{ day: 'Layanan Daring Khusus', status: 'Belum Dikonfirmasi', bg: cWarningBg, border: cWarning, time: 'Menunggu konfirmasi PIC' }}
];

for (const sc of scheduleItems) {{
  const sRow = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER' }});
  sRow.primaryAxisAlignItems = 'SPACE_BETWEEN';
  sRow.resize(1136, 22);
  sRow.appendChild(createText(sc.day, 'Medium', 14, cInk));
  
  const statusPill = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 }});
  statusPill.fills = solid(sc.bg);
  statusPill.strokes = solid(sc.border);
  statusPill.strokeWeight = 1;
  statusPill.cornerRadius = 4;
  statusPill.appendChild(createText(sc.status, 'Bold', 12, sc.border));
  sRow.appendChild(statusPill);

  sRow.appendChild(createText(sc.time, 'Regular', 14, cInkSecondary));
  tableCard.appendChild(sRow);
}}
aContent.appendChild(tableCard);

screenAdmin.appendChild(aContent);
screenAdmin.appendChild(createFooterDesktop());
targetPage.appendChild(screenAdmin);

// ==========================================
// 6. SCREEN: 10-KONSULTASI-LACAK (DESKTOP 1280px)
// ==========================================
const screenLacak = figma.createAutoLayout('VERTICAL', {{ name: '10-Konsultasi-Lacak-Desktop (1280px)', itemSpacing: 0 }});
screenLacak.fills = solid(cCanvas);
screenLacak.resize(1280, 100);
screenLacak.layoutSizingVertical = 'HUG';
screenLacak.x = 6110;
screenLacak.y = 100;

screenLacak.appendChild(createBanner(1280));
screenLacak.appendChild(createHeaderDesktop());

const lContent = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 }});
lContent.fills = solid(cCanvas);
lContent.resize(1280, 500);
lContent.layoutSizingVertical = 'HUG';

lContent.appendChild(createText('Lacak Status Konsultasi Santunan', 'Bold', 26, cPrimary));
lContent.appendChild(createText('Pantau tindak lanjut konsultasi Anda dengan memasukkan kode tiket dan PIN rahasia 6-digit.', 'Regular', 15, cInkSecondary));

// Active ticket card
const activeCard = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 18, paddingLeft: 28, paddingRight: 28, paddingTop: 24, paddingBottom: 24 }});
activeCard.fills = solid(cSurface);
activeCard.strokes = solid(cBorderDefault);
activeCard.strokeWeight = 1;
activeCard.cornerRadius = 8;
activeCard.resize(1184, 220);

const actHead = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER' }});
actHead.primaryAxisAlignItems = 'SPACE_BETWEEN';
actHead.resize(1128, 30);
actHead.appendChild(createText('Kode Tiket: KS-20261118-7QF4 (contoh)', 'Bold', 20, cPrimary));

const actBadge = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 10, paddingRight: 10, paddingTop: 4, paddingBottom: 4 }});
actBadge.fills = solid(cWarningBg);
actBadge.strokes = solid(cWarning);
actBadge.strokeWeight = 1;
actBadge.cornerRadius = 4;
actBadge.appendChild(createText('Menunggu Tanggapan Petugas ⏳', 'Bold', 13, cWarning));
actHead.appendChild(actBadge);
activeCard.appendChild(actHead);

const actMetaRow = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 40 }});
actMetaRow.appendChild(createText('Kantor Tujuan: Kantor Cabang Palembang (contoh)', 'Medium', 14, cInkSecondary));
actMetaRow.appendChild(createText('Waktu Pengajuan: 18 November 2026, 14:20 WIB (contoh)', 'Medium', 14, cInkSecondary));
activeCard.appendChild(actMetaRow);

// Progress timeline
const timeBox = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 10, paddingLeft: 16, paddingRight: 16, paddingTop: 14, paddingBottom: 14 }});
timeBox.fills = solid(cCanvas);
timeBox.cornerRadius = 6;
timeBox.resize(1128, 80);

timeBox.appendChild(createText('1. Tiket Berhasil Dibuat (18 Nov 2026, 14:20 WIB) — Selesai ✓', 'Regular', 14, cSuccess));
timeBox.appendChild(createText('2. Penugasan ke Petugas Layanan Cabang — Dalam Proses (contoh)', 'SemiBold', 14, cWarning));
timeBox.appendChild(createText('3. Tanggapan Resmi Petugas — Menunggu balasan (contoh)', 'Regular', 14, cInkSecondary));
activeCard.appendChild(timeBox);
lContent.appendChild(activeCard);

screenLacak.appendChild(lContent);
screenLacak.appendChild(createFooterDesktop());
targetPage.appendChild(screenLacak);

// ==========================================
// 7. SCREEN: 02-DIREKTORI-KANTOR (DESKTOP 1280px)
// ==========================================
const screenDir = figma.createAutoLayout('VERTICAL', {{ name: '02-Direktori-Kantor-Desktop (1280px)', itemSpacing: 0 }});
screenDir.fills = solid(cCanvas);
screenDir.resize(1280, 100);
screenDir.layoutSizingVertical = 'HUG';
screenDir.x = 7490;
screenDir.y = 100;

screenDir.appendChild(createBanner(1280));
screenDir.appendChild(createHeaderDesktop());

const dirContent = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 }});
dirContent.fills = solid(cCanvas);
dirContent.resize(1280, 650);
dirContent.layoutSizingVertical = 'HUG';

dirContent.appendChild(createText('Direktori Kantor Pelayanan PT Jasa Raharja', 'Bold', 26, cPrimary));
dirContent.appendChild(createText('Temukan alamat kantor cabang utama, kantor cabang, dan perwakilan di seluruh Indonesia untuk konsultasi tatap muka.', 'Regular', 15, cInkSecondary));

// Filter Bar Card
const filterBar = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 16, paddingLeft: 20, paddingRight: 20, paddingTop: 16, paddingBottom: 16, counterAxisAlignItems: 'CENTER' }});
filterBar.fills = solid(cSurface);
filterBar.strokes = solid(cBorderDefault);
filterBar.strokeWeight = 1;
filterBar.cornerRadius = 8;
filterBar.resize(1184, 72);

const fInp1 = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10 }});
fInp1.fills = solid(cCanvas);
fInp1.strokes = solid(cBorderStrong);
fInp1.strokeWeight = 1;
fInp1.cornerRadius = 6;
fInp1.resize(380, 42);
fInp1.appendChild(createText('Cari nama kantor atau kota...', 'Regular', 14, cInkSecondary));
filterBar.appendChild(fInp1);

const fInp2 = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10 }});
fInp2.fills = solid(cCanvas);
fInp2.strokes = solid(cBorderStrong);
fInp2.strokeWeight = 1;
fInp2.cornerRadius = 6;
fInp2.resize(260, 42);
fInp2.appendChild(createText('Provinsi: Sumatera Selatan (contoh)', 'Regular', 14, cInk));
filterBar.appendChild(fInp2);

const fInp3 = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 12, paddingRight: 12, paddingTop: 10, paddingBottom: 10 }});
fInp3.fills = solid(cCanvas);
fInp3.strokes = solid(cBorderStrong);
fInp3.strokeWeight = 1;
fInp3.cornerRadius = 6;
fInp3.resize(240, 42);
fInp3.appendChild(createText('Kategori: Semua (contoh)', 'Regular', 14, cInk));
filterBar.appendChild(fInp3);

const fBtn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 20, paddingRight: 20, paddingTop: 11, paddingBottom: 11 }});
fBtn.fills = solid(cPrimary);
fBtn.cornerRadius = 6;
fBtn.appendChild(createText('Terapkan Filter', 'Bold', 14, cSurface));
filterBar.appendChild(fBtn);
dirContent.appendChild(filterBar);

// Office Cards Grid (3 cards)
const cardGrid = figma.createAutoLayout('HORIZONTAL', {{ itemSpacing: 24 }});

// Card 1
const c1 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 14, paddingLeft: 20, paddingRight: 20, paddingTop: 20, paddingBottom: 20 }});
c1.fills = solid(cSurface);
c1.strokes = solid(cBorderDefault);
c1.strokeWeight = 1;
c1.cornerRadius = 8;
c1.resize(378, 260);

const c1Top = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER' }});
c1Top.primaryAxisAlignItems = 'SPACE_BETWEEN';
c1Top.resize(338, 24);
const c1Badge = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 }});
c1Badge.fills = solid(cSoftSky);
c1Badge.cornerRadius = 4;
c1Badge.appendChild(createText('Cabang Utama', 'Medium', 12, cPrimary));
c1Top.appendChild(c1Badge);
const c1Ver = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 }});
c1Ver.fills = solid(cSuccessBg);
c1Ver.cornerRadius = 4;
c1Ver.appendChild(createText('Terverifikasi ✓', 'Bold', 12, cSuccess));
c1Top.appendChild(c1Ver);
c1.appendChild(c1Top);

c1.appendChild(createText('Kantor Cabang Palembang (contoh)', 'Bold', 17, cInk));
c1.appendChild(createWrappingText('Jl. Kolonel H. Barlian No. 12, KM 5.5, Palembang (contoh)', 'Regular', 14, cInkSecondary, 338));
c1.appendChild(createText('Telp: (0711) 412345 (contoh)', 'Regular', 14, cInkSecondary));

const c1Btn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 9, paddingBottom: 9 }});
c1Btn.fills = solid(cPrimary);
c1Btn.cornerRadius = 6;
c1Btn.appendChild(createText('Lihat Profil & Jam Layanan →', 'Medium', 13, cSurface));
c1.appendChild(c1Btn);
cardGrid.appendChild(c1);

// Card 2
const c2 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 14, paddingLeft: 20, paddingRight: 20, paddingTop: 20, paddingBottom: 20 }});
c2.fills = solid(cSurface);
c2.strokes = solid(cBorderDefault);
c2.strokeWeight = 1;
c2.cornerRadius = 8;
c2.resize(378, 260);

const c2Top = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER' }});
c2Top.primaryAxisAlignItems = 'SPACE_BETWEEN';
c2Top.resize(338, 24);
const c2Badge = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 }});
c2Badge.fills = solid(cSoftSky);
c2Badge.cornerRadius = 4;
c2Badge.appendChild(createText('Kantor Perwakilan', 'Medium', 12, cPrimary));
c2Top.appendChild(c2Badge);
const c2Ver = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 }});
c2Ver.fills = solid(cSuccessBg);
c2Ver.cornerRadius = 4;
c2Ver.appendChild(createText('Terverifikasi ✓', 'Bold', 12, cSuccess));
c2Top.appendChild(c2Ver);
c2.appendChild(c2Top);

c2.appendChild(createText('Kantor Perwakilan Lahat (contoh)', 'Bold', 17, cInk));
c2.appendChild(createWrappingText('Jl. Mayor Ruslan No. 45, Lahat, Sumatera Selatan (contoh)', 'Regular', 14, cInkSecondary, 338));
c2.appendChild(createText('Telp: (0731) 321890 (contoh)', 'Regular', 14, cInkSecondary));

const c2Btn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 9, paddingBottom: 9 }});
c2Btn.fills = solid(cPrimary);
c2Btn.cornerRadius = 6;
c2Btn.appendChild(createText('Lihat Profil & Jam Layanan →', 'Medium', 13, cSurface));
c2.appendChild(c2Btn);
cardGrid.appendChild(c2);

// Card 3
const c3 = figma.createAutoLayout('VERTICAL', {{ itemSpacing: 14, paddingLeft: 20, paddingRight: 20, paddingTop: 20, paddingBottom: 20 }});
c3.fills = solid(cSurface);
c3.strokes = solid(cBorderDefault);
c3.strokeWeight = 1;
c3.cornerRadius = 8;
c3.resize(378, 260);

const c3Top = figma.createAutoLayout('HORIZONTAL', {{ counterAxisAlignItems: 'CENTER' }});
c3Top.primaryAxisAlignItems = 'SPACE_BETWEEN';
c3Top.resize(338, 24);
const c3Badge = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 }});
c3Badge.fills = solid(cSoftSky);
c3Badge.cornerRadius = 4;
c3Badge.appendChild(createText('Kantor Perwakilan', 'Medium', 12, cPrimary));
c3Top.appendChild(c3Badge);
const c3Ver = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 }});
c3Ver.fills = solid(cWarningBg);
c3Ver.cornerRadius = 4;
c3Ver.appendChild(createText('Belum Dikonfirmasi ⚠', 'Bold', 12, cWarning));
c3Top.appendChild(c3Ver);
c3.appendChild(c3Top);

c3.appendChild(createText('Kantor Perwakilan Baturaja (contoh)', 'Bold', 17, cInk));
c3.appendChild(createWrappingText('Jl. Lintas Sumatera No. 88, Baturaja, Ogan Komering Ulu (contoh)', 'Regular', 14, cInkSecondary, 338));
c3.appendChild(createText('Telp: (0735) 21567 (contoh)', 'Regular', 14, cInkSecondary));

const c3Btn = figma.createAutoLayout('HORIZONTAL', {{ paddingLeft: 14, paddingRight: 14, paddingTop: 9, paddingBottom: 9 }});
c3Btn.fills = solid(cPrimary);
c3Btn.cornerRadius = 6;
c3Btn.appendChild(createText('Lihat Profil & Jam Layanan →', 'Medium', 13, cSurface));
c3.appendChild(c3Btn);
cardGrid.appendChild(c3);

dirContent.appendChild(cardGrid);
screenDir.appendChild(dirContent);
screenDir.appendChild(createFooterDesktop());
targetPage.appendChild(screenDir);

return {{
  status: 'SUCCESS',
  createdScreens: [screenAdmin.id, screenLacak.id, screenDir.id],
  pageChildrenCount: targetPage.children.length,
  screens: targetPage.children.map(c => ({{ id: c.id, name: c.name, width: c.width, height: c.height }}))
}};
"""

with open(r'C:\Users\ghali\.gemini\antigravity\scratch\jr-portal-kantor-cabang\prototype\tools\figma_add_screens.js', 'w', encoding='utf-8') as f:
    f.write(js_code)

print("Generated prototype/tools/figma_add_screens.js successfully")
