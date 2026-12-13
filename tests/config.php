<?php
// Konfiguration sichern: Katalog passt zur config.xml, Export und Import laufen
spl_autoload_register(static function (string $c): void {
    if (str_starts_with($c, 'Mgd\\Infobanner\\')) {
        require __DIR__ . '/../MgdInfobanner/src/' . str_replace('\\', '/', substr($c, 15)) . '.php';
    }
});

use Mgd\Infobanner\Kit\Config\ConfigFile;
use Mgd\Infobanner\Kit\Config\ConfigService;
use Mgd\Infobanner\Kit\Config\ConfigStore;
use Mgd\Infobanner\Kit\Platform\Shopware\ConfigStoreShopware;

$n = 0;
$ok = static function (bool $c, string $what) use (&$n): void {
    if (!$c) {
        fwrite(STDERR, "FEHLER: $what\n");
        exit(1);
    }
    $n++;
};
$res = __DIR__ . '/../MgdInfobanner/src/Resources/config';
$cat = ConfigService::catalogFrom("$res/optionen.json", 'mgd-infobanner-shopware');
$ok($cat !== null, 'Katalog gültig');
$names = [];
foreach (simplexml_load_file("$res/config.xml")->card as $card) {
    foreach ($card->{'input-field'} as $f) {
        $names[] = (string) $f->name;
    }
}
$ok(array_map([ConfigStoreShopware::class, 'name'], $cat->exportable()) === $names, 'jede Option = Feld der config.xml');

$store = new class () implements ConfigStore {
    public array $v = [];
    private array $s = [];
    public function values(): array
    {
        return $this->v;
    }
    public function save(array $values): bool
    {
        $this->v = $values;
        return true;
    }
    public function snapshots(): array
    {
        return $this->s;
    }
    public function saveSnapshots(array $snapshots): bool
    {
        $this->s = $snapshots;
        return true;
    }
};
$svc = new ConfigService($cat, $store);
$store->v = ['b1_active' => true, 'b1_text' => 'Hallo', 'b3_show_on' => ['home'], 'b5_color1' => '#123456'];
$file = ConfigFile::toJson($svc->export('shopware6', '1.3.4')['file']);
$store->v = [];
$pre = $svc->previewFile($file, 'shopware6');
$ok($pre['ok'] && array_column($pre['changes'], 'id') === ['b1_active', 'b1_text', 'b3_show_on', 'b5_color1'], 'Vorschau zeigt genau die Unterschiede');
$ok($svc->apply(ConfigFile::parse($file)['file']['options'], $pre['revision'], array_column($pre['changes'], 'id'))['ok'], 'Import');
$ok($store->v['b1_text'] === 'Hallo', 'Wert ist da');
$ok(!$svc->previewFile(str_replace('Hallo', 'Hallx', $file), 'shopware6')['ok'], 'verändert > abgelehnt');
echo "OK $n Tests\n";
