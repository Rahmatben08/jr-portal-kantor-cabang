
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

function createBanner(width = 1280) {
  const b = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 8, paddingLeft: 48, paddingRight: 48, paddingTop: 8, paddingBottom: 8 });
  b.fills = solid(rgb(238, 242, 255));
  b.strokes = solid(rgb(199, 210, 254));
  b.strokeWeight = 1;
  b.resize(width, 36);
  b.appendChild(createText('Prototipe penelitian — Bukan situs resmi PT Jasa Raharja', 'Medium', 14, rgb(67, 56, 202)));
  return b;
}

function createPublicHeader(activeNav = 'Dasar Hukum') {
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
  titleCol.appendChild(createText('Portal Informasi Kantor Cabang', 'Bold', 18, cPrimary));
  titleCol.appendChild(createText('PT Jasa Raharja (Persero) (contoh)', 'Regular', 14, cInkSecondary));
  brand.appendChild(titleCol);
  header.appendChild(brand);

  const nav = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 24, counterAxisAlignItems: 'CENTER' });
  const navs = ['Kantor Cabang', 'Panduan Santunan', 'Layanan Konsultasi', 'Dasar Hukum', 'FAQ', 'Lacak Tiket'];
  for (const n of navs) {
    const isAct = (n === activeNav);
    nav.appendChild(createText(n, isAct ? 'Bold' : 'Medium', 15, isAct ? cPrimary : cInk));
  }
  header.appendChild(nav);
  return header;
}

function createPublicFooter() {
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


// Clean up existing 07e, 07f, 07g
for (const child of [...targetPage.children]) {
  if (child.name.includes("07e-Kanal-Resmi") || child.name.includes("07f-Privasi") || child.name.includes("07g-Penafian")) {
    child.remove();
  }
}

// ----------------------------------------------------
// SCREEN 07e: 07e-Kanal-Resmi-Desktop (1280px)
// ----------------------------------------------------
const s07e = figma.createAutoLayout('VERTICAL', { name: '07e-Kanal-Resmi-Desktop (1280px)', itemSpacing: 0 });
s07e.fills = solid(cCanvas);
s07e.resize(1280, 100);
s07e.layoutSizingVertical = 'HUG';
s07e.x = 5540;
s07e.y = 5400;

s07e.appendChild(createBanner(1280));
s07e.appendChild(createPublicHeader('Kantor Cabang'));

const c07e = figma.createAutoLayout('VERTICAL', { itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 });
c07e.fills = solid(cCanvas);
c07e.resize(1280, 600);
c07e.layoutSizingVertical = 'HUG';

c07e.appendChild(createText('Kanal Komunikasi & Layanan Resmi PT Jasa Raharja', 'Bold', 28, cPrimary));
c07e.appendChild(createText('Daftar resmi kanal pengaduan, informasi publik, media sosial resmi, dan aplikasi digital terverifikasi.', 'Regular', 15, cInkSecondary));

// Anti Fraud Warning Box
const fraudBox = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 14, paddingLeft: 20, paddingRight: 20, paddingTop: 14, paddingBottom: 14, counterAxisAlignItems: 'CENTER' });
fraudBox.fills = solid(cDangerBg);
fraudBox.strokes = solid(cDanger);
fraudBox.strokeWeight = 1;
fraudBox.cornerRadius = 8;
fraudBox.resize(1184, 56);
fraudBox.layoutSizingVertical = 'HUG';
const fraudCol = figma.createAutoLayout('VERTICAL', { itemSpacing: 2 });
fraudCol.appendChild(createText('Waspada Modus Penipuan & Calo Santunan', 'Bold', 15, cDanger));
fraudCol.appendChild(createText('Seluruh pengajuan santunan Jasa Raharja 100% GRATIS tanpa biaya perantara. Jangan pernah mentransfer uang ke rekening perorangan.', 'Regular', 13, rgb(153, 27, 27)));
fraudBox.appendChild(fraudCol);
c07e.appendChild(fraudBox);

// 3 Big Channel Cards
const chGrid = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 20 });
chGrid.resize(1184, 240);
chGrid.layoutSizingVertical = 'HUG';

function createChCard(title, subtitle, contactVal, badgeTxt) {
  const ch = figma.createAutoLayout('VERTICAL', { itemSpacing: 12, paddingLeft: 24, paddingRight: 24, paddingTop: 20, paddingBottom: 20 });
  ch.fills = solid(cSurface);
  ch.strokes = solid(cBorderDefault);
  ch.strokeWeight = 1;
  ch.cornerRadius = 8;
  ch.resize(381, 220);
  ch.layoutSizingVertical = 'HUG';

  const b = figma.createAutoLayout('HORIZONTAL', { paddingLeft: 8, paddingRight: 8, paddingTop: 2, paddingBottom: 2 });
  b.fills = solid(cSoftSky);
  b.cornerRadius = 4;
  b.appendChild(createText(badgeTxt, 'Bold', 11, cPrimary));
  ch.appendChild(b);

  ch.appendChild(createText(title, 'Bold', 18, cInk));
  ch.appendChild(createWrappingText(subtitle, 'Regular', 13, cInkSecondary, 333));
  ch.appendChild(createText(contactVal, 'Bold', 18, cPrimary));
  return ch;
}

chGrid.appendChild(createChCard('Contact Center 24 Jam', 'Pusat panggilan darurat kecelakaan dan verifikasi informasi nasional.', '1500020 (contoh)', 'BEBAS PULSA'));
chGrid.appendChild(createChCard('Layanan SMS / WhatsApp', 'Kanal pengiriman pesan singkat dan konsultasi cepat tanggap.', '0812 10 500 500 (contoh)', 'WHATSAPP RESMI'));
chGrid.appendChild(createChCard('Situs Web Resmi Induk', 'Portal korporasi nasional PT Jasa Raharja (Persero).', 'www.jasaraharja.co.id (contoh)', 'PORTAL UTAMA'));

c07e.appendChild(chGrid);

// Digital Services Row
const digCard = figma.createAutoLayout('VERTICAL', { itemSpacing: 14, paddingLeft: 28, paddingRight: 28, paddingTop: 22, paddingBottom: 22 });
digCard.fills = solid(cSurface);
digCard.strokes = solid(cBorderDefault);
digCard.strokeWeight = 1;
digCard.cornerRadius = 8;
digCard.resize(1184, 180);
digCard.layoutSizingVertical = 'HUG';
digCard.appendChild(createText('Aplikasi & Ekosistem Digital Resmi', 'Bold', 16, cInk));

const appRow = figma.createAutoLayout('HORIZONTAL', { itemSpacing: 24 });
function createAppItem(appName, appDesc) {
  const col = figma.createAutoLayout('VERTICAL', { itemSpacing: 4 });
  col.resize(350, 70);
  col.appendChild(createText(appName, 'Bold', 14, cPrimary));
  col.appendChild(createWrappingText(appDesc, 'Regular', 13, cInkSecondary, 350));
  return col;
}
appRow.appendChild(createAppItem('JRku / JR Connect', 'Aplikasi mobile bagi masyarakat untuk pengajuan santunan dan pembayaran SWDKLLJ online.'));
appRow.appendChild(createAppItem('JR Care', 'Sistem integrasi digital rumah sakit untuk percepatan jaminan penanganan korban luka-luka.'));
appRow.appendChild(createAppItem('IRSMS Polri Integrasi', 'Sistem pelaporan kepolisian terintegrasi untuk verifikasi keabsahan kecelakaan lalu lintas.'));
digCard.appendChild(appRow);
c07e.appendChild(digCard);

s07e.appendChild(c07e);
s07e.appendChild(createPublicFooter());


// ----------------------------------------------------
// SCREEN 07f: 07f-Privasi-Desktop (1280px)
// ----------------------------------------------------
const s07f = figma.createAutoLayout('VERTICAL', { name: '07f-Privasi-Desktop (1280px)', itemSpacing: 0 });
s07f.fills = solid(cCanvas);
s07f.resize(1280, 100);
s07f.layoutSizingVertical = 'HUG';
s07f.x = 6900;
s07f.y = 5400;

s07f.appendChild(createBanner(1280));
s07f.appendChild(createPublicHeader('Kantor Cabang'));

const c07f = figma.createAutoLayout('VERTICAL', { itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 });
c07f.fills = solid(cCanvas);
c07f.resize(1280, 600);
c07f.layoutSizingVertical = 'HUG';

c07f.appendChild(createText('Kebijakan Privasi & Perlindungan Data Pribadi (UU PDP)', 'Bold', 28, cPrimary));
c07f.appendChild(createText('Komitmen kepatuhan terhadap Undang-Undang No. 27 Tahun 2022 tentang Pelindungan Data Pribadi.', 'Regular', 15, cInkSecondary));

const privCard = figma.createAutoLayout('VERTICAL', { itemSpacing: 18, paddingLeft: 36, paddingRight: 36, paddingTop: 28, paddingBottom: 32 });
privCard.fills = solid(cSurface);
privCard.strokes = solid(cBorderDefault);
privCard.strokeWeight = 1;
privCard.cornerRadius = 8;
privCard.resize(1184, 500);
privCard.layoutSizingVertical = 'HUG';

function createPrivSec(secTitle, secDesc) {
  const col = figma.createAutoLayout('VERTICAL', { itemSpacing: 6 });
  col.appendChild(createText(secTitle, 'Bold', 15, cInk));
  col.appendChild(createWrappingText(secDesc, 'Regular', 14, cInkSecondary, 1112));
  return col;
}

privCard.appendChild(createPrivSec(
  '1. Prinsip Minimalisasi Pengumpulan Data (Data Minimization)',
  'Pada portal layanan informasi dan konsultasi daring ini, kami menerapkan prinsip pembatasan data yang ketat. Pengguna secara tegas dilarang memasukkan data identitas kependudukan spesifik seperti NIK KTP, nomor Kartu Keluarga (KK), nomor rekening bank, maupun riwayat medis privat di dalam formulir konsultasi awal.'
));

privCard.appendChild(createPrivSec(
  '2. Tujuan Pemrosesan Data Kontak',
  'Data nomor telepon dan alamat email yang dimasukkan pemohon hanya digunakan semata-mata untuk pengiriman kode tiket pelacakan, PIN keamanan verifikasi, dan penyampaian notifikasi tanggapan resmi dari petugas kantor cabang terkait.'
));

privCard.appendChild(createPrivSec(
  '3. Keamanan Penyimpanan & Enkripsi',
  'Seluruh data komunikasi disimpan dalam basis data terenkripsi dan hanya dapat diakses oleh petugas dinas berwenang yang telah melewati autentikasi ganda (2FA TOTP). Setiap akses dan modifikasi data tercatat secara permanen dalam sistem log audit.'
));

privCard.appendChild(createPrivSec(
  '4. Hak Subjek Data Pribadi',
  'Pemohon berhak meminta penghapusan riwayat percakapan konsultasi, pembetulan data kontak yang keliru, serta penarikan persetujuan pemrosesan sewaktu-waktu sesuai ketentuan Pasal 8 hingga Pasal 13 UU No. 27 Tahun 2022.'
));

c07f.appendChild(privCard);
s07f.appendChild(c07f);
s07f.appendChild(createPublicFooter());


// ----------------------------------------------------
// SCREEN 07g: 07g-Penafian-Desktop (1280px)
// ----------------------------------------------------
const s07g = figma.createAutoLayout('VERTICAL', { name: '07g-Penafian-Desktop (1280px)', itemSpacing: 0 });
s07g.fills = solid(cCanvas);
s07g.resize(1280, 100);
s07g.layoutSizingVertical = 'HUG';
s07g.x = 8260;
s07g.y = 5400;

s07g.appendChild(createBanner(1280));
s07g.appendChild(createPublicHeader('Kantor Cabang'));

const c07g = figma.createAutoLayout('VERTICAL', { itemSpacing: 24, paddingLeft: 48, paddingRight: 48, paddingTop: 36, paddingBottom: 40 });
c07g.fills = solid(cCanvas);
c07g.resize(1280, 600);
c07g.layoutSizingVertical = 'HUG';

c07g.appendChild(createText('Penafian Hukum & Akademik (Disclaimer)', 'Bold', 28, cPrimary));
c07g.appendChild(createText('Keterangan resmi mengenai status prototipe penelitian akademik dan batasan tanggung jawab hukum.', 'Regular', 15, cInkSecondary));

const discCard = figma.createAutoLayout('VERTICAL', { itemSpacing: 18, paddingLeft: 36, paddingRight: 36, paddingTop: 28, paddingBottom: 32 });
discCard.fills = solid(cSurface);
discCard.strokes = solid(cBorderDefault);
discCard.strokeWeight = 1;
discCard.cornerRadius = 8;
discCard.resize(1184, 450);
discCard.layoutSizingVertical = 'HUG';

discCard.appendChild(createPrivSec(
  '1. Status Prototipe Penelitian Akademis',
  'Sistem informasi berbasis web ini merupakan prototipe penelitian akademik yang dikembangkan dalam rangka penyusunan Tugas Akhir / Skripsi pada Program Studi D-IV Manajemen Informatika, Jurusan Manajemen Informatika, Politeknik Negeri Sriwijaya (Polsri), Palembang tahun 2026.'
));

discCard.appendChild(createPrivSec(
  '2. Bukan Kanal Pengajuan Resmi PT Jasa Raharja',
  'Website dan antarmuka desain ini BUKAN merupakan website resmi milik PT Jasa Raharja (Persero). Seluruh pengajuan santunan yang sesungguhnya harus dilakukan melalui kantor cabang fisik resmi, aplikasi resmi JRku / JR Care, atau menghubungi kanal resmi 1500020.'
));

discCard.appendChild(createPrivSec(
  '3. Data Simulasi & Tidak Mengikat Secara Hukum',
  'Seluruh data nomor telepon, alamat kantor, jadwal operasional, nomor tiket simulasi, serta nama petugas yang tercantum di dalam portal ini semata-mata digunakan sebagai data tiruan (dummy data) untuk kepentingan uji coba kelayakan sistem (Fase 1 hingga Fase 4).'
));

// Identitas Peneliti / Mahasiswa Box
const mhsBox = figma.createAutoLayout('VERTICAL', { itemSpacing: 6, paddingLeft: 20, paddingRight: 20, paddingTop: 16, paddingBottom: 16 });
mhsBox.fills = solid(cSoftSky);
mhsBox.strokes = solid(cAccent);
mhsBox.strokeWeight = 1;
mhsBox.cornerRadius = 8;
mhsBox.resize(1112, 110);
mhsBox.layoutSizingVertical = 'HUG';
mhsBox.appendChild(createText('Identitas Pengembang & Peneliti:', 'Bold', 14, cPrimary));
mhsBox.appendChild(createText('Nama: Ghali Rahmat Ben Bela | NIM: 062440833380 | Kelas: 5MIO', 'Medium', 13, cInk));
mhsBox.appendChild(createText('Program Studi D-IV Manajemen Informatika, Jurusan Manajemen Informatika', 'Regular', 13, cInkSecondary));
mhsBox.appendChild(createText('Politeknik Negeri Sriwijaya (Polsri), Palembang (2026)', 'Bold', 13, cPrimary));
discCard.appendChild(mhsBox);

c07g.appendChild(discCard);
s07g.appendChild(c07g);
s07g.appendChild(createPublicFooter());

return {
  status: 'Part B of Batch 4 complete: 07e, 07f, 07g created',
  created: [s07e.id, s07f.id, s07g.id]
};
