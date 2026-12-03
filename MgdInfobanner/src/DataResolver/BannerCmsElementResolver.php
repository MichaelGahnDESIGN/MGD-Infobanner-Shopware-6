<?php

declare(strict_types=1);

namespace Mgd\Infobanner\DataResolver;

use Mgd\Infobanner\Core\Renderer;
use Mgd\Infobanner\Service\BannerConfig;
use Mgd\Infobanner\Struct\BannerStruct;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\CriteriaCollection;
use Shopware\Core\Content\Cms\DataResolver\Element\AbstractCmsElementResolver;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;

/**
 * Erlebniswelten Element mgd-infobanner
 */
class BannerCmsElementResolver extends AbstractCmsElementResolver
{
    public function getType(): string
    {
        return 'mgd-infobanner';
    }

    public function collect(CmsSlotEntity $slot, ResolverContext $resolverContext): ?CriteriaCollection
    {
        return null;
    }

    public function enrich(CmsSlotEntity $slot, ResolverContext $resolverContext, ElementDataCollection $result): void
    {
        $fields = [];
        foreach ($slot->getFieldConfig() as $field) {
            $fields[$field->getName()] = $field->getValue();
        }
        $slot->setData(new BannerStruct(Renderer::render(BannerConfig::banner($fields), false, time(), new \DateTimeZone(BannerConfig::ZONE))));
    }
}
