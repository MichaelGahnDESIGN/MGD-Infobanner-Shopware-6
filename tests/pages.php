<?php
// Shopware Seiten erkennen + alte Einstellung
$s = __DIR__ . '/../MgdInfobanner/src';
foreach (['Core/Config', 'Core/Renderer', 'Core/Placement', 'Service/BannerConfig', 'Service/ShopPage'] as $c) {
    require "$s/$c.php";
}

use Mgd\Infobanner\Core\Placement;
use Mgd\Infobanner\Service\{BannerConfig, ShopPage};

$fails = 0;
$ok = static function (bool $c, string $w) use (&$fails): void {
    if (!$c) {
        $fails++;
        echo "FEHLER: $w\n";
    }
};
$p = ShopPage::of('frontend.detail.page', '/shop/en/Zelt/SW1', ['/shop/en', '/shop']);
$ok($p === ['types' => ['product'], 'path' => '/Zelt/SW1'], 'Artikel im Unterordner ' . json_encode($p));
$ok(ShopPage::of('frontend.home.page', '/', ['', ''])['types'] === ['home'], 'Startseite');
$ok(ShopPage::of('frontend.navigation.page', '/Kleidung/?p=2', [''])['path'] === '/Kleidung/?p=2', 'Kategorie');
$ok(ShopPage::of('frontend.account.login.page', '/account/login', [''])['types'] === ['account'], 'Konto');
$show = static fn (array $c, array $page): bool => Placement::collect(BannerConfig::globals(['b1Active' => true, 'b1Text' => 'a'] + $c), $page) !== [];
$home = ShopPage::of('frontend.home.page', '/', ['']);
$art = ShopPage::of('frontend.detail.page', '/Zelt/SW1', ['']);
$ok($show(['b1Visibility' => 'home'], $home) && !$show(['b1Visibility' => 'home'], $art), 'alte Einstellung bleibt');
$ok($show(['b1Visibility' => 'home', 'b1ShowOn' => ['all']], $art), 'neue Auswahl gewinnt');
$ok($show(['b1ShowOn' => ['product']], $art) && !$show(['b1ShowOn' => ['product']], $home), 'nur Artikel');
$ok($show(['b1ShowPaths' => '/Zelt/*'], $art) && !$show(['b1ShowPaths' => '/Zelt/*'], $home), 'bestimmte Seiten');
$ok(!$show(['b1HideOn' => ['product']], $art) && $show(['b1HideOn' => ['product']], $home), 'ausschliessen');
echo $fails === 0 ? "OK Seiten\n" : "$fails Fehler\n";
exit($fails === 0 ? 0 : 1);
