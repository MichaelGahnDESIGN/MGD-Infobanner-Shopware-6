// Erlebniswelten: Element + Block "MGD Infobanner"
import './mgd-infobanner.css';

// Farben gleich wie im Kern (Config::presets)
const PRESETS = {"orange":{"label":"Orange","gradient":"middle","color1":"#ff9d24","color2":"#ff7a00","textColor":"#1a1a2b","buttonBg":"#1a1a2b","buttonColor":"#ffffff"},"anthrazit":{"label":"Anthrazit","gradient":"horizontal","color1":"#25262a","color2":"#3b2629","textColor":"#ffffff","buttonBg":"#d6c49a","buttonColor":"#25262a"},"blau":{"label":"Blau","gradient":"horizontal","color1":"#101c3f","color2":"#2a48b8","textColor":"#ffffff","buttonBg":"#ffffff","buttonColor":"#101c3f"},"gruen":{"label":"Grün","gradient":"none","color1":"#14603a","color2":"#14603a","textColor":"#ffffff","buttonBg":"#ffffff","buttonColor":"#14603a"},"rot":{"label":"Rot","gradient":"none","color1":"#b01214","color2":"#b01214","textColor":"#ffffff","buttonBg":"#ffffff","buttonColor":"#8c0e10"},"hell":{"label":"Hell","gradient":"none","color1":"#fff4d6","color2":"#fff4d6","textColor":"#2b2b2b","buttonBg":"#2b2b2b","buttonColor":"#ffffff"}};
const LAYOUTS = [{"value":"center","label":"Mittig: Text und Knopf nebeneinander"},{"value":"left","label":"Linksbündig"},{"value":"split","label":"Text links, Knopf rechts"},{"value":"stack","label":"Mittig: Knopf unter dem Text"}];
const GRADIENTS = [{"value":"middle","label":"Verlauf: außen Farbe 1, Mitte Farbe 2"},{"value":"horizontal","label":"Verlauf von links nach rechts"},{"value":"diagonal","label":"Verlauf schräg"},{"value":"vertical","label":"Verlauf von oben nach unten"},{"value":"none","label":"Kein Verlauf (nur Farbe 1)"}];
const GRAD = { middle: '90deg,{a} 0%,{b} 50%,{a} 100%', horizontal: '90deg,{a},{b}', diagonal: '135deg,{a},{b}', vertical: '180deg,{a},{b}' };

const DEFAULTS = {"prefix":"Neues System:","text":"Da können noch Fehler passieren. Ist dir etwas aufgefallen, sag uns kurz Bescheid.","buttonLabel":"Support","buttonUrl":"\/kontakt","buttonNewTab":false,"closable":false,"start":"","end":"","layout":"center","preset":"own","gradient":"middle","color1":"#ff9d24","color2":"#ff7a00","textColor":"#1a1a2b","buttonBg":"#1a1a2b","buttonColor":"#ffffff"};
const defaultConfig = {};
Object.keys(DEFAULTS).forEach((key) => {
    defaultConfig[key] = { source: 'static', value: DEFAULTS[key] };
});

// nur echte Farben in die Vorschau
const farbe = (c, fallback) => (/^(#([0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})|rgba?\([\d\s.,%]+\))$/i.test(String(c).trim()) ? String(c).trim() : fallback);

const withIds = (list) => list.map((o) => ({ id: o.value, ...o }));

const value = (element, key) => element?.config?.[key]?.value ?? DEFAULTS[key];

Shopware.Component.register('sw-cms-el-mgd-infobanner', {
    template: `
        <div class="mgdib-cms" :style="boxStyle">
            <span class="mgdib-cms__text"><strong v-if="get('prefix')">{{ get('prefix') }} </strong>{{ get('text') }}</span>
            <span v-if="get('buttonLabel')" class="mgdib-cms__btn" :style="btnStyle">{{ get('buttonLabel') }}</span>
        </div>`,
    mixins: [Shopware.Mixin.getByName('cms-element')],
    computed: {
        colors() {
            const preset = PRESETS[this.get('preset')];
            const own = (key) => farbe(this.get(key), DEFAULTS[key]);
            return preset || {
                gradient: this.get('gradient'), color1: own('color1'), color2: own('color2'),
                textColor: own('textColor'), buttonBg: own('buttonBg'), buttonColor: own('buttonColor'),
            };
        },
        boxStyle() {
            const c = this.colors;
            const g = GRAD[c.gradient];
            return {
                backgroundColor: c.color1,
                backgroundImage: g ? `linear-gradient(${g.split('{a}').join(c.color1).split('{b}').join(c.color2)})` : 'none',
                color: c.textColor,
                flexDirection: this.get('layout') === 'stack' ? 'column' : 'row',
                justifyContent: { left: 'flex-start', split: 'space-between' }[this.get('layout')] || 'center',
            };
        },
        btnStyle() {
            return { backgroundColor: this.colors.buttonBg, color: this.colors.buttonColor };
        },
    },
    created() {
        this.initElementConfig('mgd-infobanner');
    },
    methods: {
        get(key) {
            return value(this.element, key);
        },
    },
});

Shopware.Component.register('sw-cms-el-config-mgd-infobanner', {
    template: `
        <div class="mgdib-cms-config">
            <mt-text-field v-model="element.config.prefix.value" label="Fetter Anfang" @update:model-value="changed"></mt-text-field>
            <mt-textarea v-model="element.config.text.value" label="Text" @update:model-value="changed"></mt-textarea>
            <mt-text-field v-model="element.config.buttonLabel.value" label="Knopf-Beschriftung (leer = kein Knopf)" @update:model-value="changed"></mt-text-field>
            <mt-text-field v-model="element.config.buttonUrl.value" label="Knopf-Link (https://…, /seite, mailto: oder tel:)" @update:model-value="changed"></mt-text-field>
            <mt-switch v-model="element.config.buttonNewTab.value" label="Link in neuem Tab öffnen" @update:model-value="changed"></mt-switch>
            <mt-select v-model="element.config.layout.value" :options="layouts" label="Anordnung" @update:model-value="changed"></mt-select>
            <mt-select v-model="element.config.preset.value" :options="presets" label="Farbvorlage" @update:model-value="changed"></mt-select>
            <template v-if="element.config.preset.value === 'own'">
                <mt-select v-model="element.config.gradient.value" :options="gradients" label="Verlauf" @update:model-value="changed"></mt-select>
                <label v-for="field in colorFields" :key="field.key" class="mgdib-cms-color">
                    <input type="color" v-model="element.config[field.key].value" @input="changed">
                    <span>{{ field.label }}</span>
                </label>
            </template>
            <mt-switch v-model="element.config.closable.value" label="Besucher dürfen das Banner schließen" @update:model-value="changed"></mt-switch>
            <label class="mgdib-cms-date"><span>Zeigen ab (leer = sofort)</span><input type="datetime-local" v-model="element.config.start.value" @input="changed"></label>
            <label class="mgdib-cms-date"><span>Zeigen bis (leer = dauerhaft)</span><input type="datetime-local" v-model="element.config.end.value" @input="changed"></label>
            <p>Deutsche Zeit. Beide Felder leer: Das Banner bleibt dauerhaft.</p>
        </div>`,
    mixins: [Shopware.Mixin.getByName('cms-element')],
    data() {
        return {
            layouts: withIds(LAYOUTS),
            gradients: withIds(GRADIENTS),
            presets: withIds([{ value: 'own', label: 'Eigene Farben' }].concat(Object.keys(PRESETS).map((k) => ({ value: k, label: PRESETS[k].label })))),
            colorFields: [
                { key: 'color1', label: 'Hintergrundfarbe 1' }, { key: 'color2', label: 'Hintergrundfarbe 2 (Verlauf)' },
                { key: 'textColor', label: 'Schriftfarbe' }, { key: 'buttonBg', label: 'Knopf-Farbe' }, { key: 'buttonColor', label: 'Knopf-Schrift' },
            ],
        };
    },
    created() {
        this.initElementConfig('mgd-infobanner');
    },
    methods: {
        changed() {
            this.$emit('element-update', this.element);
        },
    },
});

Shopware.Component.register('sw-cms-el-preview-mgd-infobanner', {
    template: '<div class="mgdib-cms mgdib-cms--mini"><span><strong>Neu: </strong>Hinweis</span><span class="mgdib-cms__btn">Knopf</span></div>',
});

Shopware.Component.register('sw-cms-block-mgd-infobanner', {
    template: '<div class="sw-cms-block-mgd-infobanner"><slot name="content"></slot></div>',
});

Shopware.Component.register('sw-cms-preview-mgd-infobanner', {
    template: '<div class="mgdib-cms mgdib-cms--mini"><span><strong>Neu: </strong>Hinweis</span><span class="mgdib-cms__btn">Knopf</span></div>',
});

Shopware.Service('cmsService').registerCmsElement({
    name: 'mgd-infobanner',
    label: 'MGD Infobanner',
    component: 'sw-cms-el-mgd-infobanner',
    configComponent: 'sw-cms-el-config-mgd-infobanner',
    previewComponent: 'sw-cms-el-preview-mgd-infobanner',
    defaultConfig,
});

// Block, damit man es direkt ins Layout ziehen kann
Shopware.Service('cmsService').registerCmsBlock({
    name: 'mgd-infobanner',
    label: 'MGD Infobanner',
    category: 'text',
    component: 'sw-cms-block-mgd-infobanner',
    previewComponent: 'sw-cms-preview-mgd-infobanner',
    defaultConfig: { marginTop: '0', marginBottom: '0', marginLeft: '0', marginRight: '0', sizingMode: 'full_width' },
    slots: { content: 'mgd-infobanner' },
});
