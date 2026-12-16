<?php

declare(strict_types=1);

namespace Mgd\Infobanner\Kit\Platform\Shopware;

// Shop kann den Admin warnen (Glocke + Mail), Test-Attrappen müssen das nicht können
interface AdminWarn
{
    public function warnAdmin(string $subject, string $notice, string $body): void;
}
