<?php

declare(strict_types=1);

namespace Mgd\Infobanner\Struct;

use Shopware\Core\Framework\Struct\Struct;

class BannerStruct extends Struct
{
    public function __construct(protected string $html = '')
    {
    }

    public function getHtml(): string
    {
        return $this->html;
    }
}
