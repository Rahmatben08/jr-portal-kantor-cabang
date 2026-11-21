import os

proto_dir = r"C:\Users\ghali\.gemini\antigravity\scratch\jr-portal-kantor-cabang\prototype"
os.makedirs(proto_dir, exist_ok=True)

from build_all_fase3 import wrap_page

# -----------------------------------------------------------------------------
# 1. 01-beranda.html
# -----------------------------------------------------------------------------
beranda_content = """
<div class="page-header">
    <h1 class="page-title">Cari kantor cabang dan pahami langkah awal pengajuan santunan</h1>
    <p class="page-subtitle">Informasi umum lokasi kantor cabang, panduan dokumen persyaratan, dan layanan konsultasi awal Jasa Raharja.</p>
</div>

<!-- Kolom Pencarian Cepat -->
<section style="margin-bottom: var(--space-8);">
    <div style="display: flex; gap: var(--space-2); max-width: 640px; flex-wrap: wrap;">
        <input type="search" class="input-control" placeholder="Ketik kota atau nama kantor (misal: Palembang)..." style="flex: 1 1 280px;" aria-label="Cari kantor cabang">
        <a href="02-direktori-kantor.html" class="btn btn-primary" style="flex-shrink: 0;">Cari kantor</a>
    </div>
</section>

<!-- Tiga Jalur Beranda (1 Tombol Utama + 2 Baris Polos dengan Pemisah Tipis) -->
<section style="margin-bottom: var(--space-8);">
    <h2 class="section-title">Layanan Utama Portal</h2>
    <div class="homepage-lanes">
        <a href="04-panduan-langkah1.html" class="big-action-row-plain">
            <div class="big-action-text">
                <span class="big-action-title">Panduan Dokumen Santunan</span>
                <span class="big-action-desc">Lihat persyaratan berkas dan ketentuan batas waktu pengajuan dalam 3 langkah mudah.</span>
            </div>
            <svg class="big-action-arrow" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </a>

        <a href="08-konsultasi-form.html" class="big-action-row-plain">
            <div class="big-action-text">
                <span class="big-action-title">Kirim Pertanyaan Konsultasi</span>
                <span class="big-action-desc">Ajukan pertanyaan langsung ke petugas kantor cabang dan lacak balasan dengan kode tiket rahasia.</span>
            </div>
            <svg class="big-action-arrow" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </a>
    </div>
</section>

<!-- Kotak Informasi Umum Penafian -->
<div class="info-box info-box-info" role="region" aria-label="Penafian Umum">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
    <div class="info-box-content">
        <span class="info-box-title">Informasi Umum (Bukan Keputusan Persetujuan Klaim)</span>
        <span class="info-box-desc">Informasi pada portal ini bersifat panduan awal. Penetapan keabsahan hak santunan merupakan kewenangan resmi pejabat PT Jasa Raharja setelah berkas fisik diverifikasi di kantor cabang.</span>
    </div>
</div>

<!-- Berita & Himbauan Terbaru (Baris Polos) -->
<section style="margin-top: var(--space-8);">
    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: var(--space-4);">
        <h2 class="section-title" style="margin: 0;">Berita & Himbauan Terbaru</h2>
        <a href="07c-berita.html" class="btn btn-ghost" style="padding: 0; min-height: auto;">Lihat Semua Berita &rarr;</a>
    </div>

    <div style="border-top: 1px solid var(--color-border-subtle);">
        <article style="padding: var(--space-4) 0; border-bottom: 1px solid var(--color-border-subtle);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: 4px;">
                <span class="badge badge-verified">Himbauan</span> 18 November 2026 (contoh)
            </div>
            <h3 style="font-size: var(--font-size-lg); font-weight: var(--font-weight-bold); margin-bottom: 4px;">
                <a href="07d-detail-berita.html" style="color: var(--color-ink); text-decoration: none;">Himbauan Keselamatan Berkendara dan Kewaspadaan Musim Hujan</a>
            </h3>
            <p style="color: var(--color-ink-secondary); font-size: var(--font-size-base);">Pengendara diimbau memeriksa kondisi kendaraan dan mematuhi batas kecepatan di ruas jalan raya rawan genangan air.</p>
        </article>

        <article style="padding: var(--space-4) 0; border-bottom: 1px solid var(--color-border-subtle);">
            <div style="font-size: var(--font-size-sm); color: var(--color-ink-secondary); margin-bottom: 4px;">
                <span class="badge badge-new">Siaran Pers</span> 15 November 2026 (contoh)
            </div>
            <h3 style="font-size: var(--font-size-lg); font-weight: var(--font-weight-bold); margin-bottom: 4px;">
                <a href="07d-detail-berita.html" style="color: var(--color-ink); text-decoration: none;">Sosialisasi Hak Perlindungan Penumpang Angkutan Umum Resmi</a>
            </h3>
            <p style="color: var(--color-ink-secondary); font-size: var(--font-size-base);">Pastikan memilih armada angkutan umum resmi yang terdaftar dan memiliki jaminan perlindungan perjalanan.</p>
        </article>
    </div>
</section>

<!-- Saluran Resmi Callout -->
<div style="margin-top: var(--space-8); padding: var(--space-4); background-color: var(--color-surface); border: 1px solid var(--color-border-default); border-radius: var(--radius-control); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-3);">
    <div>
        <div style="font-weight: var(--font-weight-bold); font-size: var(--font-size-base);">Butuh penanganan cepat atau saluran pengajuan klaim resmi?</div>
        <div style="font-size: var(--font-size-base); color: var(--color-ink-secondary);">Kunjungi halaman kanal resmi untuk nomor Contact Center 1500020 dan aplikasi resmi JRku.</div>
    </div>
    <a href="07e-kanal-resmi.html" class="btn btn-secondary">Buka Kanal Resmi</a>
</div>
"""

with open(os.path.join(proto_dir, "01-beranda.html"), "w", encoding="utf-8") as f:
    f.write(wrap_page("Beranda", beranda_content, ""))

print("01-beranda.html created")
