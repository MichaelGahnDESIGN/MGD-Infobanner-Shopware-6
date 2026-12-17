<?php
// erzeugt Shopware config.xml aus den Listen im Kern
$root = __DIR__ . '/../MgdInfobanner/src';
require $root . '/Core/Config.php';
require $root . '/Core/AdminForm.php';

use Mgd\Infobanner\Core\AdminForm;
use Mgd\Infobanner\Core\Config;

$x = static fn (string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
$label = static fn (string $t) => "            <label>{$x($t)}</label>\n            <label lang=\"de-DE\">{$x($t)}</label>\n";
$field = static function (string $type, string $name, string $text, ?string $default = null, string $help = '') use ($x, $label): string {
    $o = "        <input-field type=\"$type\">\n            <name>$name</name>\n" . $label($text);
    if ($help !== '') {
        $o .= "            <helpText>{$x($help)}</helpText>\n            <helpText lang=\"de-DE\">{$x($help)}</helpText>\n";
    }
    if ($default !== null) {
        $o .= "            <defaultValue>{$x($default)}</defaultValue>\n";
    }

    return $o . "        </input-field>\n";
};
$select = static function (string $name, string $text, array $options, string $default) use ($x, $label): string {
    $o = "        <input-field type=\"single-select\">\n            <name>$name</name>\n" . $label($text) . "            <options>\n";
    foreach ($options as $id => $t) {
        $o .= "                <option>\n                    <id>$id</id>\n                    <name>{$x($t)}</name>\n                    <name lang=\"de-DE\">{$x($t)}</name>\n                </option>\n";
    }

    return $o . "            </options>\n            <defaultValue>$default</defaultValue>\n        </input-field>\n";
};
$multi = static function (string $name, string $text, array $options) use ($x, $label): string {
    $o = "        <input-field type=\"multi-select\">\n            <name>$name</name>\n" . $label($text) . "            <options>\n";
    foreach ($options as $id => $t) {
        $o .= "                <option>\n                    <id>$id</id>\n                    <name>{$x($t)}</name>\n                    <name lang=\"de-DE\">{$x($t)}</name>\n                </option>\n";
    }

    return $o . "            </options>\n        </input-field>\n";
};
$tab = static fn (string $name, string $de, string $en): string =>
    "    <tab>\n        <name>$name</name>\n        <title>{$x($en)}</title>\n        <title lang=\"de-DE\">{$x($de)}</title>\n";
$card = static function (string $de, string $en, string $subtitleDe = '', string $subtitleEn = '') use ($x): string {
    $markup = "    <card>\n        <title>{$x($en)}</title>\n        <title lang=\"de-DE\">{$x($de)}</title>\n";
    if ($subtitleDe !== '') {
        $markup .= "        <subtitle>{$x($subtitleEn)}</subtitle>\n        <subtitle lang=\"de-DE\">{$x($subtitleDe)}</subtitle>\n";
    }

    return $markup;
};

// Eigener Einstieg für den häufigsten Anwendungsfall. Die Feldnamen steuern weiterhin dieselben gespeicherten Werte.
$notice = $tab('notice', 'Hinweisbox', 'Notice box');
$notice .= $card('Inhalt und Farbe', 'Content and colour',
    'Wähle oben den Verkaufskanal, dessen Hinweisbox du bearbeiten möchtest.',
    'Select the sales channel whose notice box you want to edit.');
$notice .= $field('bool', 'noticeEnabled', 'Hinweisbox anzeigen', 'false');
$notice .= $field('text', 'noticeHeading', 'Überschrift', '', 'Optional. Erscheint fett über dem Hinweistext.');
$notice .= $field('textarea', 'noticeMessage', 'Hinweistext', '', 'Zeilenumbrüche bleiben erhalten.');
$notice .= $select('noticeTone', 'Farbstil', ['forest' => 'Waldgrün', 'amber' => 'Bernstein', 'blue' => 'Blau'], 'forest');
$notice .= "    </card>\n" . $card('Platzierung', 'Placement');
$notice .= $select('noticeProductPlacement', 'Artikelseite', [
    'off' => 'Ausblenden', 'afterPrice' => 'Direkt nach dem Preis', 'beforeBuy' => 'Vor dem Kaufbereich', 'afterBuy' => 'Unter dem Kaufbereich',
], 'beforeBuy');
$notice .= $select('noticeCartPlacement', 'Warenkorbseite', [
    'off' => 'Ausblenden', 'beforeItems' => 'Über den Artikeln', 'afterItems' => 'Unter den Artikeln', 'beforeCheckout' => 'Vor „Zur Kasse“',
], 'beforeCheckout');
$notice .= $field('textarea', 'noticeProductNumbers', 'Artikelnummern', '', 'Optional. Je Zeile oder durch Komma getrennt. Im Warenkorb reicht ein passender Artikel.');
$notice .= "    </card>\n" . $card('Zeitraum', 'Schedule');
$notice .= $field('datetime', 'noticeStartsAt', 'Anzeigen ab', '', 'Leer lassen für sofortige Anzeige. Die Eingabe folgt der Zeitzone des Admin-Profils.');
$notice .= $field('datetime', 'noticeEndsAt', 'Anzeigen bis', '', 'Leer lassen für eine unbegrenzte Anzeige. Das Ende muss nach dem Start liegen.');
$notice .= "    </card>\n    </tab>\n";

// Shopware: Inhaltsseiten sind Kategorien
$pages = AdminForm::LABELS['pages'];
unset($pages['content']);
$pages['category'] = 'Kategorie- und Inhalts-Seiten';
$presets = ['own' => 'Eigene Farben (Felder unten)'];
foreach (Config::presets() as $k => $p) {
    $presets[$k] = $p['label'];
}
$d = Config::defaults();
$out = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<config xmlns:xsi=\"http://www.w3.org/2001/XMLSchema-instance\"\n        xsi:noNamespaceSchemaLocation=\"https://raw.githubusercontent.com/shopware/shopware/trunk/src/Core/System/SystemConfig/Schema/config.xsd\">\n";
$out .= $notice;
for ($n = 1; $n <= 5; $n++) {
    $ex = $n === 1 ? AdminForm::blank(true) : $d;
    $b = "b$n";
    $out .= $tab("banner$n", "Banner $n", "Banner $n");
    $out .= $card('Inhalt und Link', 'Content and link');
    $out .= $field('bool', "{$b}Active", 'Banner anzeigen', 'false');
    $out .= $field('text', "{$b}Prefix", 'Fetter Anfang', $ex['prefix']);
    $out .= $field('textarea', "{$b}Text", 'Text', $ex['text']);
    $out .= $field('text', "{$b}ButtonLabel", 'Knopf-Beschriftung (leer = kein Knopf)', $ex['button_label']);
    $out .= $field('text', "{$b}ButtonUrl", 'Knopf-Link', $ex['button_url'], 'Erlaubt: https://…, ein Pfad wie /kontakt, mailto: oder tel:. Alles andere zeigt keinen Knopf.');
    $out .= $field('bool', "{$b}ButtonNewTab", 'Link in neuem Tab öffnen', 'false');
    $out .= "    </card>\n" . $card('Platzierung und Zeitraum', 'Placement and schedule');
    $out .= $field('datetime', "{$b}Start", 'Zeigen ab (leer = sofort)');
    $out .= $field('datetime', "{$b}End", 'Zeigen bis (leer = dauerhaft)');
    $out .= $select("{$b}Position", 'Wo soll das Banner erscheinen?', AdminForm::LABELS['position'], 'above_footer');
    $out .= $multi("{$b}ShowOn", 'Hier zeigen (nichts gewählt = alle Seiten)', ['all' => 'Alle Seiten'] + $pages);
    $out .= $field('textarea', "{$b}ShowPaths", 'Zusätzlich auf bestimmten Seiten', null, 'Eine Adresse pro Zeile, zum Beispiel /kontakt. Ein Stern am Ende wie /sale/* gilt für alles darunter. Dann „Alle Seiten“ oben nicht wählen.');
    $out .= $multi("{$b}HideOn", 'Hier nie zeigen', $pages);
    $out .= $field('textarea', "{$b}HidePaths", 'Bestimmte Seiten ausschließen', null, 'Eine Adresse pro Zeile. Ausschließen gewinnt immer.');
    $out .= "    </card>\n" . $card('Gestaltung', 'Appearance');
    $out .= $select("{$b}Layout", 'Anordnung', AdminForm::LABELS['layout'], 'center');
    $out .= $select("{$b}Preset", 'Farbvorlage', $presets, 'own');
    $out .= $select("{$b}Gradient", 'Verlauf', AdminForm::LABELS['gradient'], 'middle');
    $out .= $field('colorpicker', "{$b}Color1", 'Hintergrundfarbe 1', $d['color1']);
    $out .= $field('colorpicker', "{$b}Color2", 'Hintergrundfarbe 2 (für den Verlauf)', $d['color2']);
    $out .= $field('colorpicker', "{$b}TextColor", 'Schriftfarbe', $d['text_color'], 'Achte auf guten Kontrast: dunkle Schrift auf hellem Grund oder umgekehrt.');
    $out .= $field('colorpicker', "{$b}ButtonBg", 'Knopf-Farbe', $d['button_bg']);
    $out .= $field('colorpicker', "{$b}ButtonColor", 'Knopf-Schrift', $d['button_color']);
    $out .= $field('bool', "{$b}Closable", 'Besucher dürfen das Banner schließen', 'false');
    $out .= "    </card>\n    </tab>\n";
}
file_put_contents($root . '/Resources/config/config.xml', $out . "</config>\n");
echo "config.xml ok\n";

// Katalog für Konfiguration Export/Import - gleich aus der config.xml abgeleitet, so passt beides immer zusammen
$types = ['bool' => 'bool', 'text' => 'string', 'textarea' => 'string', 'datetime' => 'string', 'single-select' => 'enum', 'multi-select' => 'set', 'colorpicker' => 'color'];
$max = ['Prefix' => 80, 'Text' => 500, 'ButtonLabel' => 40, 'ButtonUrl' => 500, 'Start' => 40, 'End' => 40, 'ShowPaths' => 6200, 'HidePaths' => 6200];
$max += ['noticeHeading' => 120, 'noticeMessage' => 3000, 'noticeProductNumbers' => 6200, 'noticeStartsAt' => 40, 'noticeEndsAt' => 40];
$options = [];
foreach (simplexml_load_string($out . '</config>')->xpath('/config/tab/card/input-field') as $f) {
    $name = (string) $f->name;
    $type = $types[(string) $f['type']];
    $default = (string) $f->defaultValue;
    $o = ['id' => strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $name)), 'type' => $type, 'exportable' => true,
        'default' => $type === 'bool' ? $default === 'true' : ($type === 'set' ? [] : $default)];
    if ($type === 'string') {
        $o['maxLength'] = $max[preg_replace('/^b\d/', '', $name)];
    }
    if ($type === 'enum' || $type === 'set') {
        $o['enum'] = [];
        foreach ($f->options->option as $opt) {
            $o['enum'][] = (string) $opt->id;
        }
    }
    $options[] = $o;
}
file_put_contents($root . '/Resources/config/optionen.json', json_encode(['schema' => 1, 'product' => 'mgd-infobanner-shopware', 'options' => $options],
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . "\n");
echo "optionen.json ok\n";
