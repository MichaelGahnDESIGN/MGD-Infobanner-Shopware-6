<?php

declare(strict_types=1);

namespace Mgd\Infobanner\Subscriber;

use Mgd\Infobanner\Core\Placement;
use Mgd\Infobanner\Service\BannerConfig;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Shopware\Storefront\Event\StorefrontRenderEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Globale Banner an die Storefront geben (je Verkaufskanal)
 */
final class StorefrontSubscriber implements EventSubscriberInterface
{
    public function __construct(private readonly SystemConfigService $config)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [StorefrontRenderEvent::class => 'onRender'];
    }

    public function onRender(StorefrontRenderEvent $event): void
    {
        $route = (string) $event->getRequest()->attributes->get('_route');
        $config = $this->config->get('MgdInfobanner.config', $event->getSalesChannelContext()->getSalesChannelId());
        $event->setParameter('mgdInfobanner', Placement::collect(
            BannerConfig::globals(is_array($config) ? $config : []),
            $route === 'frontend.home.page',
            str_starts_with($route, 'frontend.checkout.'),
            time(),
            new \DateTimeZone(BannerConfig::ZONE)
        ));
    }
}
