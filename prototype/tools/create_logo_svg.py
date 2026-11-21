# Generate authentic vector SVG for Jasa Raharja logo

svg = '''<svg width="220" height="48" viewBox="0 0 220 48" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Emblem Circle -->
  <g transform="translate(4, 2)">
    <circle cx="22" cy="22" r="21" fill="#016DB7" stroke="#004D85" stroke-width="1"/>
    <!-- Outer concentric ring -->
    <circle cx="22" cy="22" r="18" fill="none" stroke="#FFFFFF" stroke-width="1.8"/>
    <!-- JR Monogram stylized waves -->
    <!-- Left loop / J stem -->
    <path d="M16 11 C13 11 11 13 11 16 C11 20 16 23 16 27 C16 29 14.5 31 12.5 31 C11 31 9.5 30 9 28.5" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
    <circle cx="16" cy="15" r="2.2" fill="#FFFFFF"/>
    <!-- Center divider stem -->
    <path d="M22 10 L22 34" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
    <!-- Right loop / R wave arcs -->
    <path d="M22 16 C25 16 28 17.5 29 20 C30 22 29 24.5 27 26 C25 27.5 23 28 22 28" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
    <path d="M22 22 C26 22 31 23.5 32 26 C33 28.5 31 31 27 32.5 C24 33.5 22 33 22 33" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
    <circle cx="28" cy="23" r="2" fill="#FFFFFF"/>
  </g>
  <!-- Brand Text -->
  <text x="56" y="21" font-family="'Public Sans', sans-serif" font-size="14" font-weight="700" letter-spacing="0.5" fill="#01457D">JASA RAHARJA</text>
  <!-- Divider line -->
  <line x1="56" y1="26" x2="165" y2="26" stroke="#94A3B8" stroke-width="1"/>
  <!-- Sub-brand IFG -->
  <text x="56" y="38" font-family="'Public Sans', sans-serif" font-size="10" font-weight="500" fill="#64748B">A member of </text>
  <text x="122" y="38" font-family="'Public Sans', sans-serif" font-size="10" font-weight="800" fill="#DC2626">IFG</text>
</svg>'''

with open('docs/figma/jr_logo_vector.svg', 'w', encoding='utf-8') as f:
    f.write(svg)

print('SVG written to docs/figma/jr_logo_vector.svg')
