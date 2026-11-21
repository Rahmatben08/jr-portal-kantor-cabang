from bs4 import BeautifulSoup
import re, json

with open('docs/prototype-screenshots/web-induk.html', 'r', encoding='utf-8') as f:
    soup = BeautifulSoup(f.read(), 'html.parser')

print('--- IMAGES / LOGOS ---')
for img in soup.find_all('img'):
    src = img.get('src', '')
    alt = img.get('alt', '')
    if any(k in src.lower() or k in alt.lower() for k in ['logo', 'jasa', 'raharja', 'brand', 'bumn', 'danareksa']):
        print(f'src: {src} | alt: {alt}')

print('\n--- STYLESHEETS / FONTS ---')
for link in soup.find_all('link'):
    rel = link.get('rel', [])
    href = link.get('href', '')
    if 'stylesheet' in rel or 'font' in href:
        print(f'link: {href}')

print('\n--- NAVIGATION / HEADER ---')
for nav in soup.find_all(['nav', 'header']):
    print('TAG:', nav.name, 'CLASS:', nav.get('class'))
    text = nav.get_text(separator=' | ', strip=True)
    print('TEXT:', text[:300])

print('\n--- FOOTER ---')
for footer in soup.find_all('footer'):
    print('FOOTER CLASS:', footer.get('class'))
    text = footer.get_text(separator=' | ', strip=True)
    print('TEXT:', text[:400])
