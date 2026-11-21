import urllib.request
import re

url = 'https://www.jasaraharja.co.id/id'
headers = {'User-Agent': 'Mozilla/5.0'}
req = urllib.request.Request(url, headers=headers)
try:
    with urllib.request.urlopen(req) as resp:
        html = resp.read().decode('utf-8', errors='ignore')
        matches = [m for m in re.findall(r'src=["\']([^"\']+)["\']', html) if 'logo' in m.lower()]
        print('Logo src matches:', matches)
except Exception as e:
    print('Error:', e)
