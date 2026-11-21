import glob, os, re

html_files = glob.glob('prototype/*.html')
existing_basenames = {os.path.basename(f) for f in html_files}

link_errors = []

href_pattern = re.compile(r'href=["\']([^"\']+\.html)(?:#[^"\']*)?["\']')

for fpath in html_files:
    fname = os.path.basename(fpath)
    with open(fpath, 'r', encoding='utf-8') as f:
        content = f.read()

    matches = href_pattern.findall(content)
    for target in matches:
        # Strip query strings if any
        target_clean = target.split('?')[0]
        if target_clean not in existing_basenames and not target_clean.startswith('http'):
            link_errors.append(f'BROKEN LINK in {fname}: -> {target}')

if not link_errors:
    print('ALL PASS: Every internal link points to a valid, existing HTML file! Zero broken links.')
else:
    for e in set(link_errors):
        print(e)
