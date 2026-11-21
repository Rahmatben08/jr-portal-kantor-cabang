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

// Clean up any old Batch 3 admin screens (12, 13, 14, 15)
for (const child of [...targetPage.children]) {
  if (child.name.includes("12-Admin-Login") || child.name.includes("13-Admin-Kotak-Masuk") || child.name.includes("14-Admin-Detail-Tiket") || child.name.includes("15-Admin-Dasbor")) {
    child.remove();
  }
}

// Reposition 16-Admin-Kantor-Desktop to Row 4 Position 5: x = 5540, y = 3500
const s16 = targetPage.findOne(n => n.name.includes("16-Admin-Kantor"));
if (s16) {
  s16.x = 5540;
  s16.y = 3500;
}

// ========================================================
// ROW 4, SCREEN 1: 12-ADMIN-LOGIN-DESKTOP (1280px)
// ========================================================
const s12 = figma.createAutoLayout('VERTICAL', { name: '12-Admin-Login-Desktop (1280px)', itemSpacing: 0 });
s12.fills = solid(cCanvas);
s12.resize(1280, 100);
s12.layoutSizingVertical = 'HUG';
s12.x = 100;
s12.y = 3500;

s12.appendChild(createAdminBanner(1280));

// Simple public/staf top bar
const s12Header = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 20, paddingLeft: 48, paddingRight: 48, paddingTop: 16, paddingBottom: 16, counterAxisAlignItems: 'CENTER' });
s12Header.primaryAxisAlignItems = 'SPACE_BETWEEN';
s12Header.fills = solid(cSurface);
s12Header.strokes = solid(cBorderDefault);
s12Header.strokeWeight = 1;
s12Header.resize(1280, 72);
const s12Brand = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 14, counterAxisAlignItems: 'CENTER' });
s12Brand.appendChild(createEmblem());
const s12BrandCol = figma.createAutoLayout('VERTICAL', { itemSpacing: 2 });
s12BrandCol.appendChild(createText('Portal Informasi Pelayanan Kantor Cabang', 'Bold', 17, cPrimary));
s12BrandCol.appendChild(createText('PT Jasa Raharja (Persero) — Autentikasi Pegawai', 'Regular', 13, cInkSecondary));
s12Brand.appendChild(s12BrandCol);
s12Header.appendChild(s12Brand);
const s12PortalLink = createText('← Kembali ke Portal Publik', 'Medium', 14, cPrimary);
s12Header.appendChild(s12PortalLink);
s12.appendChild(s12Header);

// Body
const s12Body = figma.createAutoLayout('VERTICAL', { itemSpacing: 28, paddingLeft: 48, paddingRight: 48, paddingTop: 50, paddingBottom: 60, counterAxisAlignItems: 'CENTER' });
s12Body.fills = solid(cCanvas);
s12Body.resize(1280, 650);
s12Body.layoutSizingVertical = 'HUG';

// Login Card
const s12Card = figma.createAutoLayout('VERTICAL', { itemSpacing: 22, paddingLeft: 40, paddingRight: 40, paddingTop: 36, paddingBottom: 36 });
s12Card.fills = solid(cSurface);
s12Card.strokes = solid(cBorderDefault);
s12Card.strokeWeight = 1;
s12Card.cornerRadius = 12;
s12Card.resize(520, 500);
s12Card.layoutSizingVertical = 'HUG';

const s12CardHead = figma.createAutoLayout('VERTICAL', { itemSpacing: 6, counterAxisAlignItems: 'CENTER' });
s12CardHead.appendChild(createText('Masuk ke Panel Staf Cabang', 'Bold', 22, cInk));
s12CardHead.appendChild(createText('Gunakan kredensial resmi kedinasan Jasa Raharja', 'Regular', 14, cInkSecondary));
s12Card.appendChild(s12CardHead);

// Security Alert
const secAlert = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 10, paddingLeft: 14, paddingRight: 14, paddingTop: 10, paddingBottom: 10, counterAxisAlignItems: 'CENTER' });
secAlert.fills = solid(cWarningBg);
secAlert.strokes = solid(cWarning);
secAlert.strokeWeight = 1;
secAlert.cornerRadius = 6;
secAlert.resize(440, 48);
secAlert.layoutSizingVertical = 'HUG';
secAlert.appendChild(createWrappingText('Akses Terbatas: Hanya untuk petugas dan staf terdaftar. Aktivitas login diawasi dan tercatat dalam log audit kedinasan.', 'Regular', 12, rgb(146, 64, 14), 410));
s12Card.appendChild(secAlert);

// Field: Email / NIP
const fEmail = figma.createAutoLayout('VERTICAL', { itemSpacing: 6 });
fEmail.appendChild(createText('NIP Kedinasan atau Email Resmi *', 'Medium', 14, cInk));
const inpEmail = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 14, paddingRight: 14, paddingTop: 11, paddingBottom: 11 });
inpEmail.fills = solid(cSurface);
inpEmail.strokes = solid(cBorderDefault);
inpEmail.strokeWeight = 1;
inpEmail.cornerRadius = 6;
inpEmail.resize(440, 42);
inpEmail.appendChild(createText('staf.palembang@jasaraharja.co.id (contoh)', 'Regular', 14, cInkSecondary));
fEmail.appendChild(inpEmail);
s12Card.appendChild(fEmail);

// Field: Password
const fPass = figma.createAutoLayout('VERTICAL', { itemSpacing: 6 });
const fPassRow = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER' });
fPassRow.primaryAxisAlignItems = 'SPACE_BETWEEN';
fPassRow.resize(440, 20);
fPassRow.appendChild(createText('Kata Sandi *', 'Medium', 14, cInk));
fPassRow.appendChild(createText('Lupa Kata Sandi?', 'Medium', 13, cPrimary));
fPass.appendChild(fPassRow);
const inpPass = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 14, paddingRight: 14, paddingTop: 11, paddingBottom: 11 });
inpPass.fills = solid(cSurface);
inpPass.strokes = solid(cBorderDefault);
inpPass.strokeWeight = 1;
inpPass.cornerRadius = 6;
inpPass.resize(440, 42);
inpPass.appendChild(createText('•••••••••••••••• (contoh)', 'Regular', 14, cInkSecondary));
fPass.appendChild(inpPass);
s12Card.appendChild(fPass);

// Field: 2FA TOTP
const f2fa = figma.createAutoLayout('VERTICAL', { itemSpacing: 6 });
f2fa.appendChild(createText('Kode Keamanan 2FA / TOTP (6 Angka) *', 'Medium', 14, cInk));
const inp2fa = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 14, paddingRight: 14, paddingTop: 11, paddingBottom: 11 });
inp2fa.fills = solid(cSurface);
inp2fa.strokes = solid(cBorderDefault);
inp2fa.strokeWeight = 1;
inp2fa.cornerRadius = 6;
inp2fa.resize(440, 42);
inp2fa.appendChild(createText('482 910 (contoh)', 'Bold', 15, cPrimary));
f2fa.appendChild(inp2fa);
s12Card.appendChild(f2fa);

// Checkbox Remember
const chkRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 10, counterAxisAlignItems: 'CENTER' });
const chkBox = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 4, paddingRight: 4, paddingTop: 2, paddingBottom: 2 });
chkBox.fills = solid(cPrimary);
chkBox.cornerRadius = 4;
chkBox.resize(18, 18);
chkBox.appendChild(createText('✓', 'Bold', 12, cSurface));
chkRow.appendChild(chkBox);
chkRow.appendChild(createText('Ingat sesi login di perangkat kerja ini selama 8 jam', 'Regular', 13, cInkSecondary));
s12Card.appendChild(chkRow);

// Login Button
const btnLogin = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 20, paddingRight: 20, paddingTop: 13, paddingBottom: 13, counterAxisAlignItems: 'CENTER' });
btnLogin.primaryAxisAlignItems = 'CENTER';
btnLogin.fills = solid(cPrimary);
btnLogin.cornerRadius = 8;
btnLogin.resize(440, 48);
btnLogin.appendChild(createText('Masuk ke Panel Staf Cabang', 'Bold', 15, cSurface));
s12Card.appendChild(btnLogin);

s12Body.appendChild(s12Card);
s12.appendChild(s12Body);
s12.appendChild(createAdminFooter());


// ========================================================
// ROW 4, SCREEN 2: 13-ADMIN-KOTAK-MASUK-DESKTOP (1280px)
// ========================================================
const s13 = figma.createAutoLayout('VERTICAL', { name: '13-Admin-Kotak-Masuk-Desktop (1280px)', itemSpacing: 0 });
s13.fills = solid(cCanvas);
s13.resize(1280, 100);
s13.layoutSizingVertical = 'HUG';
s13.x = 1460;
s13.y = 3500;

s13.appendChild(createAdminBanner(1280));
s13.appendChild(createAdminHeader('Kotak Masuk'));

const s13Content = figma.createAutoLayout('VERTICAL', { itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 });
s13Content.fills = solid(cCanvas);
s13Content.resize(1280, 600);
s13Content.layoutSizingVertical = 'HUG';

// Title & subtitle
const s13TitleCol = figma.createAutoLayout('VERTICAL', { itemSpacing: 4 });
s13TitleCol.appendChild(createText('Kotak Masuk Pertanyaan & Konsultasi Santunan', 'Bold', 26, cPrimary));
s13TitleCol.appendChild(createText('Kelola dan tanggapi konsultasi pemohon yang dialokasikan ke Kantor Cabang Palembang.', 'Regular', 15, cInkSecondary));
s13Content.appendChild(s13TitleCol);

// Quick Stats Bar (4 Metric Cards)
const statsRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 16 });
statsRow.resize(1184, 90);
function createMiniStat(title, count, badgeText, badgeBg, badgeColor) {
  const c = figma.createAutoLayout('VERTICAL', { itemSpacing: 6, paddingLeft: 20, paddingRight: 20, paddingTop: 16, paddingBottom: 16 });
  c.fills = solid(cSurface);
  c.strokes = solid(cBorderDefault);
  c.strokeWeight = 1;
  c.cornerRadius = 8;
  c.resize(284, 90);
  const rowTop = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER' });
  rowTop.primaryAxisAlignItems = 'SPACE_BETWEEN';
  rowTop.resize(244, 24);
  rowTop.appendChild(createText(title, 'Medium', 13, cInkSecondary));
  const b = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 });
  b.fills = solid(badgeBg);
  b.cornerRadius = 4;
  b.appendChild(createText(badgeText, 'Bold', 11, badgeColor));
  rowTop.appendChild(b);
  c.appendChild(rowTop);
  c.appendChild(createText(count, 'Bold', 24, cInk));
  return c;
}
statsRow.appendChild(createMiniStat('Tiket Baru Hari Ini', '5 Tiket', 'Perlu Respon', cDangerBg, cDanger));
statsRow.appendChild(createMiniStat('Sedang Ditangani', '12 Tiket', 'Dalam SLA', cSoftSky, cPrimary));
statsRow.appendChild(createMiniStat('Mendekati Batas SLA', '3 Tiket', '< 2 Jam', cWarningBg, cWarning));
statsRow.appendChild(createMiniStat('Selesai Pekan Ini', '38 Tiket', '97.4%', cSuccessBg, cSuccess));
s13Content.appendChild(statsRow);

// Filter & Search Controls
const filterCard = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 16, paddingLeft: 20, paddingRight: 20, paddingTop: 14, paddingBottom: 14, counterAxisAlignItems: 'CENTER' });
filterCard.fills = solid(cSurface);
filterCard.strokes = solid(cBorderDefault);
filterCard.strokeWeight = 1;
filterCard.cornerRadius = 8;
filterCard.resize(1184, 62);
filterCard.primaryAxisAlignItems = 'SPACE_BETWEEN';

const leftFilters = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 14, counterAxisAlignItems: 'CENTER' });
// Search box
const searchInp = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 12, paddingRight: 12, paddingTop: 8, paddingBottom: 8, counterAxisAlignItems: 'CENTER' });
searchInp.fills = solid(cCanvas);
searchInp.strokes = solid(cBorderDefault);
searchInp.strokeWeight = 1;
searchInp.cornerRadius = 6;
searchInp.resize(320, 36);
searchInp.appendChild(createText('Cari no. tiket atau pemohon...', 'Regular', 13, cInkSecondary));
leftFilters.appendChild(searchInp);

// Dropdown Status
const dropStatus = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 12, paddingRight: 12, paddingTop: 8, paddingBottom: 8, counterAxisAlignItems: 'CENTER', itemSpacing: 8 });
dropStatus.fills = solid(cCanvas);
dropStatus.strokes = solid(cBorderDefault);
dropStatus.strokeWeight = 1;
dropStatus.cornerRadius = 6;
dropStatus.resize(170, 36);
dropStatus.primaryAxisAlignItems = 'SPACE_BETWEEN';
dropStatus.appendChild(createText('Status: Semua', 'Medium', 13, cInk));
dropStatus.appendChild(createText('▼', 'Regular', 10, cInkSecondary));
leftFilters.appendChild(dropStatus);

// Dropdown SLA
const dropSla = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 12, paddingRight: 12, paddingTop: 8, paddingBottom: 8, counterAxisAlignItems: 'CENTER', itemSpacing: 8 });
dropSla.fills = solid(cCanvas);
dropSla.strokes = solid(cBorderDefault);
dropSla.strokeWeight = 1;
dropSla.cornerRadius = 6;
dropSla.resize(170, 36);
dropSla.primaryAxisAlignItems = 'SPACE_BETWEEN';
dropSla.appendChild(createText('Batas SLA: Semua', 'Medium', 13, cInk));
dropSla.appendChild(createText('▼', 'Regular', 10, cInkSecondary));
leftFilters.appendChild(dropSla);

filterCard.appendChild(leftFilters);

const btnExport = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 16, paddingRight: 16, paddingTop: 8, paddingBottom: 8, counterAxisAlignItems: 'CENTER' });
btnExport.fills = solid(cSoftSky);
btnExport.strokes = solid(cAccent);
btnExport.strokeWeight = 1;
btnExport.cornerRadius = 6;
btnExport.appendChild(createText('Ekspor Laporan (CSV)', 'Bold', 13, cPrimary));
filterCard.appendChild(btnExport);

s13Content.appendChild(filterCard);

// Table Container
const tblCard = figma.createAutoLayout('VERTICAL', { itemSpacing: 0 });
tblCard.fills = solid(cSurface);
tblCard.strokes = solid(cBorderDefault);
tblCard.strokeWeight = 1;
tblCard.cornerRadius = 8;
tblCard.resize(1184, 400);
tblCard.layoutSizingVertical = 'HUG';

// Table Header
const tblHead = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 0, paddingLeft: 20, paddingRight: 20, paddingTop: 14, paddingBottom: 14, counterAxisAlignItems: 'CENTER' });
tblHead.fills = solid(cSurfaceMuted);
tblHead.resize(1184, 44);
function createColHead(text, width) {
  const f = figma.createAutoLayout('HORIZONTAL');
  f.resize(width, 20);
  f.appendChild(createText(text, 'Bold', 13, cInkSecondary));
  return f;
}
tblHead.appendChild(createColHead('No. Tiket', 180));
tblHead.appendChild(createColHead('Inisial Pemohon', 180));
tblHead.appendChild(createColHead('Kategori Pertanyaan', 280));
tblHead.appendChild(createColHead('Waktu Masuk', 170));
tblHead.appendChild(createColHead('Status & SLA', 214));
tblHead.appendChild(createColHead('Aksi', 120));
tblCard.appendChild(tblHead);

// Rows (Privacy Preserving: TANPA NIK)
function createTableRow(id, name, cat, time, status, statusBg, statusColor, slaText, slaColor) {
  const row = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 0, paddingLeft: 20, paddingRight: 20, paddingTop: 14, paddingBottom: 14, counterAxisAlignItems: 'CENTER' });
  row.fills = solid(cSurface);
  row.strokes = solid(cBorderSubtle);
  row.strokeWeight = 1;
  row.resize(1184, 52);

  // Col 1: ID
  const c1 = figma.createAutoLayout('HORIZONTAL');
  c1.resize(180, 20);
  c1.appendChild(createText(id, 'Bold', 13, cPrimary));
  row.appendChild(c1);

  // Col 2: Inisial
  const c2 = figma.createAutoLayout('HORIZONTAL');
  c2.resize(180, 20);
  c2.appendChild(createText(name, 'Medium', 13, cInk));
  row.appendChild(c2);

  // Col 3: Kategori
  const c3 = figma.createAutoLayout('HORIZONTAL');
  c3.resize(280, 20);
  c3.appendChild(createText(cat, 'Regular', 13, cInkSecondary));
  row.appendChild(c3);

  // Col 4: Waktu
  const c4 = figma.createAutoLayout('HORIZONTAL');
  c4.resize(170, 20);
  c4.appendChild(createText(time, 'Regular', 13, cInkSecondary));
  row.appendChild(c4);

  // Col 5: Status + SLA
  const c5 = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 8, counterAxisAlignItems: 'CENTER' });
  c5.resize(214, 24);
  const stBadge = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 });
  stBadge.fills = solid(statusBg);
  stBadge.cornerRadius = 4;
  stBadge.appendChild(createText(status, 'Bold', 11, statusColor));
  c5.appendChild(stBadge);
  c5.appendChild(createText(slaText, 'Medium', 12, slaColor));
  row.appendChild(c5);

  // Col 6: Aksi button
  const c6 = figma.createAutoLayout('HORIZONTAL');
  c6.resize(120, 28);
  const btnRow = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 12, paddingRight: 12, paddingTop: 4, paddingBottom: 4 });
  btnRow.fills = solid(cSoftSky);
  btnRow.cornerRadius = 4;
  btnRow.appendChild(createText('Buka Tiket', 'Bold', 12, cPrimary));
  c6.appendChild(btnRow);
  row.appendChild(c6);

  return row;
}

tblCard.appendChild(createTableRow('KS-20261119-0821', 'Tn. Budi S. (contoh)', 'Klarifikasi Kuitansi RS Charitas', '19 Nov 09:15', 'Ditangani', cSoftSky, cPrimary, 'Sisa: 01j 45m', cWarning));
tblCard.appendChild(createTableRow('KS-20261119-0940', 'Ny. Siti A. (contoh)', 'Dokumen Santunan Meninggal Dunia', '19 Nov 10:30', 'Baru', cDangerBg, cDanger, 'Sisa: 03j 15m', cSuccess));
tblCard.appendChild(createTableRow('KS-20261118-0512', 'Tn. Hendra W. (contoh)', 'Jam Layanan Samsat Palembang', '18 Nov 14:00', 'Ditangani', cSoftSky, cPrimary, 'Sisa: 00j 25m', cDanger));
tblCard.appendChild(createTableRow('KS-20261118-0401', 'Ny. Ratna M. (contoh)', 'Validasi Laporan Polisi (LP)', '18 Nov 11:20', 'Selesai', cSuccessBg, cSuccess, 'Selesai dlm 35m', cInkSecondary));
tblCard.appendChild(createTableRow('KS-20261117-0298', 'Tn. Agus P. (contoh)', 'Pengajuan Santunan Cacat Tetap', '17 Nov 16:40', 'Selesai', cSuccessBg, cSuccess, 'Selesai dlm 42m', cInkSecondary));

// Pagination
const tblFoot = figma.createAutoLayout('HORIZONTAL', { counterAxisAlignItems: 'CENTER', paddingLeft: 20, paddingRight: 20, paddingTop: 14, paddingBottom: 14 });
tblFoot.primaryAxisAlignItems = 'SPACE_BETWEEN';
tblFoot.resize(1184, 48);
tblFoot.appendChild(createText('Menampilkan 1-5 dari 38 tiket | Kantor Cabang Palembang (contoh)', 'Regular', 13, cInkSecondary));
const pagin = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 6 });
function createPageNum(txt, isActive = false) {
  const p = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 10, paddingRight: 10, paddingTop: 4, paddingBottom: 4 });
  p.fills = solid(isActive ? cPrimary : cCanvas);
  p.strokes = solid(cBorderDefault);
  p.strokeWeight = 1;
  p.cornerRadius = 4;
  p.appendChild(createText(txt, isActive ? 'Bold' : 'Medium', 12, isActive ? cSurface : cInk));
  return p;
}
pagin.appendChild(createPageNum('1', true));
pagin.appendChild(createPageNum('2'));
pagin.appendChild(createPageNum('3'));
pagin.appendChild(createPageNum('Berikutnya →'));
tblFoot.appendChild(pagin);
tblCard.appendChild(tblFoot);

s13Content.appendChild(tblCard);
s13.appendChild(s13Content);
s13.appendChild(createAdminFooter());



return { status: 'Part A complete: 12 & 13 created, 16 moved', created: [s12.id, s13.id], repositioned: s16 ? s16.id : null };