<?php

declare(strict_types=1);

namespace Mgd\Infobanner\Service;

use Mgd\Infobanner\Core\Config;

/**
 * Was ist das für eine Shopseite
 */
final class ShopPage
{
    /**
     * @param string $route Symfony Route
     * @param list<string> $bases Unterordner vom Shop bzw. Verkaufskanal
     * @return array{types:list<string>,path:string}
     */
    public static function of(string $route, string $uri, array $bases): array
    {
        $types = array_keys(array_filter([
            'home' => $route === 'frontend.home.page',
            'product' => $route === 'frontend.detail.page',
            'category' => $route === 'frontend.navigation.page',
            'account' => str_starts_with($route, 'frontend.account.') || str_starts_with($route, 'frontend.wishlist.'),
            'checkout' => str_starts_with($route, 'frontend.checkout.'),
        ]));
        // längster Unterordner zuerst
        usort($bases, static fn (string $a, string $b): int => strlen($b) <=> strlen($a));
        foreach ($bases as $base) {
            $short = Config::relativePath($uri, $base);
            if ($base !== '' && $short !== '/' . ltrim($uri, '/')) {
                $uri = $short;
                break;
            }
        }

        return ['types' => $types, 'path' => '/' . ltrim($uri, '/')];
    }
}
