<?php

declare(strict_types=1);

namespace Mgd\Infobanner;

use Mgd\Infobanner\Kit\Install\Platform\Shopware as InstallShopware;
use Mgd\Infobanner\Kit\Platform\Shopware\ShopwareKit;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\ActivateContext;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\Framework\Plugin\Context\UpdateContext;
use Shopware\Core\System\SystemConfig\SystemConfigService;

// Plugin-Klasse MGD Infobanner - Kit unter src/Kit (Updates, Weitere Plugins, Automatische Updates)
class MgdInfobanner extends Plugin
{
    public const PRODUCT = 'mgd-infobanner-shopware';

    public function install(InstallContext $installContext): void
    {
        parent::install($installContext);
        $this->ping($installContext->getCurrentPluginVersion());
    }

    public function activate(ActivateContext $activateContext): void
    {
        parent::activate($activateContext);
        $this->ping($activateContext->getCurrentPluginVersion());
    }

    public function postUpdate(UpdateContext $updateContext): void
    {
        parent::postUpdate($updateContext);
        $this->ping($updateContext->getUpdatePluginVersion());
    }

    public function uninstall(UninstallContext $uninstallContext): void
    {
        parent::uninstall($uninstallContext);
        // abmelden bei theme.michael-gahn.de, Kit Config nur weg wenn Daten löschen
        ShopwareKit::forUninstall($uninstallContext, $this->container->get(SystemConfigService::class), 'mgd-infobanner-shopware')?->uninstall($uninstallContext);
    }

    // Install-Client melden (install/activate/update) - darf nie den Lifecycle kaputt machen
    private function ping(string $version): void
    {
        try {
            InstallShopware::client($this->container->get(SystemConfigService::class), 'MgdInfobanner.config.installState', self::PRODUCT, $version, self::domain())?->ping(true);
        } catch (\Throwable) {
        }
    }

    // Domain aus APP_URL, leer wenn nix da
    private static function domain(): string
    {
        $url = (string) ($_SERVER['APP_URL'] ?? $_ENV['APP_URL'] ?? getenv('APP_URL') ?: '');

        return strtolower((string) parse_url($url, PHP_URL_HOST));
    }
}
