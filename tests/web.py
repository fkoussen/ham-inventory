"""Nur gegen eine separate lokale Testdatenbank ausführen."""
import os, re, secrets, urllib.request, urllib.parse, http.cookiejar

client = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
url = 'http://127.0.0.1:8515/'
password = secrets.token_hex(14)
page = ''

def visit(path='', **data):
    global page
    payload = None
    if data:
        data['token'] = re.search('name="token" value="([^"]+)"', page)[1]
        payload = urllib.parse.urlencode(data).encode()
    with client.open(url + path, payload) as response:
        page = response.read().decode()
        assert 'Fatal error' not in page
        return response.url[len(url):]

visit()
assert 'Einrichtungsschlüssel' in page, page[:500]
visit(action='setup', setup=os.environ['HAM_SETUP'], password=password)
assert 'Einrichtungsschlüssel' not in page and 'Anmelden' in page, page[:500]
visit(action='login', password=password)
assert 'Gerätebestand' in page, page[:500]
fields = dict(action='new', maker='Beispiel', model='Testgerät', status='Verfügbar')
a = visit(inventory='T-1', **fields)
b = visit(inventory='T-2', **fields)
assert a != b and a.startswith('?id=') and b.startswith('?id='), page[:500]
visit(inventory='T-1', **fields)
assert 'bereits vergeben' in page
visit(a, action='edit', status='Im Einsatz', location='Koffer', notes='<script>')
assert 'Koffer' in page and '&lt;script&gt;' in page
for fw in ['A','B','A']:
    visit(a, action='install', confirmed='yes', firmware=fw, modes='DMR')
    assert page.count('Aktuell') == 1
visit(a, action='install', confirmed='yes', firmware='')
assert page.count('Aktuell') == 1 and page.count(' UTC') == 3
assert re.findall('<h2>([AB])</h2>', page) == ['A','B','A']
visit('?q=DMR')
assert 'T-1' in page and 'T-2' not in page
visit(action='logout')
visit(a)
assert 'Anmelden' in page and 'Koffer' not in page
print('OK: Setup, Login, IDs, Dublette, Bearbeitung, Escaping, A/B/A, Rollback, Suche, Logout')
