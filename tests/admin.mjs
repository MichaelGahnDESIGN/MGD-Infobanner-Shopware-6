// Admin Datei im Nachbau laden: Element, Block, Vorschau-Stile
import { readFileSync } from 'node:fs';
import vm from 'node:vm';
const code = readFileSync(new URL('../MgdInfobanner/src/Resources/public/administration/js/mgd-infobanner.js', import.meta.url), 'utf8');
const comps = {}; const cms = { el: [], block: [] }; let n = 0;
const ok = (c, m) => { if (!c) { console.error('FEHLER: ' + m); process.exit(1); } n++; };
const Shopware = {
  Component: { register: (name, def) => { comps[name] = def; } },
  Mixin: { getByName: () => ({}) },
  Module: { register: () => {} }, Application: { addServiceProviderDecorator: () => {} }, Locale: { extend: () => {} },
  Service: (s) => (s === 'cmsService' ? { registerCmsElement: (e) => cms.el.push(e), registerCmsBlock: (b) => cms.block.push(b) } : { addNewPrivilege: () => {}, addPrivilegeMappingEntry: () => {} }),
  Store: { get: () => ({}) }, State: { get: () => ({}) }, Classes: { ApiService: class {} },
};
const document = { createElement: () => ({}), head: { appendChild: () => {} }, getElementById: () => null, querySelector: () => null, querySelectorAll: () => [], addEventListener: () => {} };
const window = { Shopware, document, addEventListener: () => {} };
vm.runInNewContext(code, { Shopware, window, document, console, setTimeout, clearTimeout, MutationObserver: class { observe() {} } });
ok(cms.el[0]?.name === 'mgd-infobanner', 'Element registriert');
ok(cms.block[0]?.slots.content === 'mgd-infobanner', 'Block mit Element');
['sw-cms-el-mgd-infobanner', 'sw-cms-el-config-mgd-infobanner', 'sw-cms-el-preview-mgd-infobanner', 'sw-cms-block-mgd-infobanner', 'sw-cms-preview-mgd-infobanner'].forEach((c) => ok(comps[c]?.template, c));
const d = cms.el[0].defaultConfig;
ok(d.prefix.value === 'Neues System:' && d.buttonLabel.value === 'Support' && d.color1.value === '#ff9d24', 'Beispiel als Vorgabe');
const view = comps['sw-cms-el-mgd-infobanner'];
const vmFake = { element: { config: { ...d, preset: { value: 'blau' } } } };
vmFake.get = view.methods.get.bind(vmFake);
vmFake.colors = view.computed.colors.call(vmFake);
ok(view.computed.boxStyle.call(vmFake).backgroundImage.includes('#2a48b8'), 'Vorschau nimmt Farbvorlage');
vmFake.element.config = { ...d, color1: { value: 'url(//x.example)' } };
vmFake.colors = view.computed.colors.call(vmFake);
ok(vmFake.colors.color1 === '#ff9d24', 'kaputte Farbe kommt nicht in die Vorschau');
const form = comps['sw-cms-el-config-mgd-infobanner'].data();
ok(form.layouts.every((o) => o.id && o.label) && form.presets[0].id === 'own', 'Auswahllisten');
ok(d.start.value === '' && d.end.value === '' && comps['sw-cms-el-config-mgd-infobanner'].template.includes('type="datetime-local"'), 'Zeitraum im Element');
console.log('OK ' + n + ' Tests');
