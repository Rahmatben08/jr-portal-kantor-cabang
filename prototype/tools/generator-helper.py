import os

proto_dir = r"C:\Users\ghali\.gemini\antigravity\scratch\jr-portal-kantor-cabang\prototype"

# Common Header Snippet
def make_header(active_nav=""):
    nav_links = [
        ("Kantor Cabang", "02-direktori-kantor.html", "kantor"),
        ("Panduan Santunan", "04-panduan-langkah1.html", "panduan"),
        ("Konsultasi", "08-konsultasi-form.html", "konsultasi"),
        ("Dasar Hukum", "07a-dasar-hukum.html", "dasar-hukum"),
        ("FAQ", "07b-faq.html", "faq"),
        ("Lacak Tiket", "10-konsultasi-lacak.html", "lacak"),
    ]
    
    links_html = ""
    for label, href, key in nav_links:
        act_class = " active" if active_nav == key else ""
        links_html += f'<a href="{href}" class="nav-link{act_class}">{label}</a>\n'

    return f"""
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <!-- Prototype Banner Resmi -->
    <aside class="prototype-banner" role="complementary" aria-label="Penafian status prototipe">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
        <span>Prototipe penelitian — Bukan situs resmi PT Jasa Raharja</span>
    </aside>

    <!-- Header Publik -->
    <header class="site-header">
        <div class="site-header-inner">
            <a href="01-beranda.html" class="header-brand">
                <div class="logo-slot" role="img" aria-label="Slot Logo Institusi">LOGO</div>
                <div class="header-title-text">
                    <span class="header-title-main">Portal Informasi Kantor</span>
                    <span class="header-title-sub">PT Jasa Raharja (Persero) (contoh)</span>
                </div>
            </a>

            <nav class="nav-desktop" aria-label="Navigasi Utama">
                {links_html}
            </nav>

            <button class="menu-toggle-btn" aria-label="Buka menu navigasi" aria-expanded="false" onclick="toggleMenu()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
        <!-- Mobile Dropdown Panel -->
        <div id="mobile-nav" class="mobile-nav-panel">
            {links_html}
        </div>
    </header>
    """

# Common Footer Snippet
def make_footer():
    return """
    <footer class="site-footer">
        <div class="footer-inner">
            <ul class="footer-nav">
                <li><a href="07f-privasi.html" class="footer-link">Kebijakan Privasi</a></li>
                <li><a href="07a-dasar-hukum.html" class="footer-link">Dasar Hukum</a></li>
                <li><a href="07g-penafian.html" class="footer-link">Penafian Penelitian</a></li>
                <li><a href="07b-faq.html" class="footer-link">Tanya Jawab (FAQ)</a></li>
                <li><a href="07e-kanal-resmi.html" class="footer-link">Kanal Resmi Jasa Raharja</a></li>
                <li><a href="12-admin-login.html" class="footer-link">Portal Staf Admin</a></li>
            </ul>
            <div class="footer-meta">
                <p>Prototipe Sistem Informasi Portal Kantor Cabang dan Konsultasi Santunan Jasa Raharja (contoh).</p>
                <p>Dibuat untuk penelitian akademik Politeknik Negeri Sriwijaya (Polsri) Tahun 2026. Bukan kanal resmi pelaporan santunan.</p>
            </div>
        </div>
    </footer>
    <script>
    function toggleMenu() {
        const p = document.getElementById('mobile-nav');
        const b = document.querySelector('.menu-toggle-btn');
        if (p) {
            const isOpen = p.classList.toggle('open');
            b.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
    }
    </script>
    """

def wrap_page(title, content, active_nav=""):
    return f"""<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{title} — Portal Jasa Raharja</title>
    <link rel="stylesheet" href="prototype-base.css">
</head>
<body>
    {make_header(active_nav)}
    <main id="main-content" class="container">
        {content}
    </main>
    {make_footer()}
</body>
</html>
"""

print("Helper script templates ready.")
