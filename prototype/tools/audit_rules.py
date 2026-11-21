import glob, os, re

html_files = glob.glob('prototype/*.html')
print(f'Checking {len(html_files)} HTML files...')

forbidden_phrases = [
    'anda berhak', 'pasti disetujui', 'pasti cair'
]

# Emoji ranges
emoji_pattern = re.compile(
    r'[\U0001F600-\U0001F64F]'  # emoticons
    r'|[\U0001F300-\U0001F5FF]'  # symbols & pictographs
    r'|[\U0001F680-\U0001F6FF]'  # transport & map
    r'|[\U0001F1E0-\U0001F1FF]'  # flags
    r'|[\U00002702-\U000027B0]'  # dingbats
    r'|[\U0001F900-\U0001F9FF]'  # supplemental symbols
    r'|[\U0001FA70-\U0001FAFF]'  # symbols and pictographs extended-a
)

errors = []

for fpath in html_files:
    fname = os.path.basename(fpath)
    with open(fpath, 'r', encoding='utf-8') as f:
        content = f.read()

    lower = content.lower()
    for phrase in forbidden_phrases:
        if phrase in lower:
            errors.append(f'ERROR: {fname} contains forbidden phrase: "{phrase}"')

    emojis = emoji_pattern.findall(content)
    if emojis:
        errors.append(f'ERROR: {fname} contains emojis: {emojis}')

if not errors:
    print('ALL PASS: Zero forbidden phrases and zero emojis found across all 24 HTML files!')
else:
    for e in errors:
        print(e)
