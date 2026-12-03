#!/usr/bin/env python3
# Shopware Admin Datei zusammensetzen: CMS Element + Baukasten Seite (kein Build nötig)
import json, os

root = os.path.join(os.path.dirname(os.path.abspath(__file__)), '..', 'MgdInfobanner', 'src')
read = lambda p: open(os.path.join(root, p), encoding='utf-8').read()
element = read('Resources/app/administration/src/module/mgd-infobanner/index.js')
css = read('Resources/app/administration/src/module/mgd-infobanner/mgd-infobanner.css')
element = element.replace("import './mgd-infobanner.css';\n", '')
style = ("// Vorschau CSS\nconst style = document.createElement('style');\n"
         f"style.textContent = {json.dumps(css)};\ndocument.head.appendChild(style);\n")
out = ('// MGD Infobanner Admin - erzeugt von tools/make-admin.py\n(function () {\n\'use strict\';\n'
       + style + element + '})();\n\n' + read('Kit/Platform/Shopware/administration/mgd-kit.js'))

def write(path, text):
    full = os.path.join(root, 'Resources/public/administration', path)
    os.makedirs(os.path.dirname(full), exist_ok=True)
    open(full, 'w', encoding='utf-8').write(text)

write('js/mgd-infobanner.js', out)
# Shopware 6.7 findet die Datei über .vite
write('.vite/entrypoints.json', json.dumps({
    'base': '/bundles/mgdinfobanner/administration/',
    'entryPoints': {'mgd-infobanner': {'css': [], 'dynamic': [], 'js': ['/bundles/mgdinfobanner/administration/js/mgd-infobanner.js'], 'legacy': False, 'preload': []}},
    'legacy': False, 'metadatas': {}, 'version': ['7.1.0', 7, 1, 0], 'viteServer': None,
}, indent=2) + '\n')
write('.vite/manifest.json', json.dumps({'main.js': {'file': 'js/mgd-infobanner.js', 'name': 'mgd-infobanner', 'src': 'main.js', 'isEntry': True}}, indent=2) + '\n')
print('admin ok')
