<?php
// kleine Tests: Shopware Felder > Banner > HTML
foreach (['Config', 'Renderer', 'Placement'] as $c) {
    require __DIR__ . "/../MgdInfobanner/src/Core/$c.php";
}
require __DIR__ . '/../MgdInfobanner/src/Service/BannerConfig.php';

use Mgd\Infobanner\Core\Placement;
use Mgd\Infobanner\Core\Renderer;
use Mgd\Infobanner\Service\BannerConfig;

$n = 0;
$ok = static function (bool $c, string $what) use (&$n): void {
    if (!$c) {
        fwrite(STDERR, "FEHLER: $what\n");
        exit(1);
    }
    $n++;
};
$html = static fn (array $config, bool $home = false, bool $checkout = false) => Placement::collect(BannerConfig::globals($config), ['types' => array_keys(array_filter(['home' => $home, 'checkout' => $checkout])), 'path' => '/']);

$ok(implode('', $html([])) === '', 'ohne Einstellungen nix sichtbar');
$base = ['b1Active' => true, 'b1Prefix' => 'Neu:', 'b1Text' => 'Hallo <script>', 'b1ButtonLabel' => 'Support', 'b1ButtonUrl' => '/kontakt', 'b1Position' => 'above_footer'];
$out = $html($base);
$ok(str_contains($out['above_footer'], 'Neu:'), 'Banner 1 über dem Footer');
$ok(!str_contains($out['above_footer'], '<script>'), 'Text maskiert');
$ok(str_contains($out['above_footer'], 'href="/kontakt"'), 'Knopf Link');
$ok(!str_contains($html(['b1ButtonUrl' => 'javascript:alert(1)'] + $base)['above_footer'], '<a '), 'böser Link > kein Knopf');
$two = $html($base + ['b2Active' => true, 'b2Text' => 'Zweites', 'b2Position' => 'top', 'b2Visibility' => 'home']);
$ok(($two['top'] ?? '') === '', 'nur Startseite');
$ok(str_contains($html($base + ['b2Active' => true, 'b2Text' => 'Zweites', 'b2Position' => 'top', 'b2Visibility' => 'home'], true)['top'], 'Zweites'), 'Startseite');
$ok(implode('', $html(['b1Visibility' => 'no_checkout'] + $base, false, true)) === '', 'nicht in der Kasse');
$ok(str_contains($html(['b1Preset' => 'blau'] + $base)['above_footer'], '#101c3f'), 'Farbvorlage');
$cms = Renderer::render(BannerConfig::banner(['prefix' => 'A', 'text' => 'B', 'buttonLabel' => 'C', 'buttonUrl' => 'https://example.com', 'buttonNewTab' => true, 'preset' => 'own', 'color1' => '#123456', 'gradient' => 'none', 'textColor' => '#ffffff']));
$ok(str_contains($cms, '#123456') && str_contains($cms, 'rel="noopener noreferrer"'), 'CMS Element');
$ok(Renderer::render(BannerConfig::banner(['color1' => 'red;}x{', 'text' => 'B'])) !== '' && !str_contains(Renderer::render(BannerConfig::banner(['color1' => 'red;}x{', 'text' => 'B'])), 'red;}'), 'böse Farbe');
$ok(Renderer::render(BannerConfig::banner(['text' => ['x']])) === '', 'Array statt Text');
// Zeitraum
$ok(implode('', $html(['b1End' => '2020-01-01T10:00:00.000+00:00'] + $base)) === '', 'abgelaufen');
$ok(str_contains($html(['b1Start' => '2020-01-01T10:00:00.000+00:00', 'b1End' => '2090-01-01T10:00:00.000+00:00'] + $base)['above_footer'], 'data-mgdib-until='), 'im Zeitraum');
$ok(count(BannerConfig::globals([])) === 5 && str_contains($html($base + ['b5Active' => true, 'b5Text' => 'Fuenf', 'b5Position' => 'top'])['top'], 'Fuenf'), '5 Banner');
$ok(Renderer::render(BannerConfig::banner(['text' => 'B', 'end' => '2020-01-01T10:00'])) === '', 'CMS Element abgelaufen');
echo "OK $n Tests\n";
