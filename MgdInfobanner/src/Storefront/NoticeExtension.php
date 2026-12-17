<?php

declare(strict_types=1);

namespace Mgd\Infobanner\Storefront;

use DateTimeImmutable;
use DateTimeZone;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class NoticeExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('mgd_hinweisbox_zeitraum', $this->schedule(...)),
            new TwigFunction('mgd_hinweisbox_artikel_passt', $this->matchesProduct(...)),
        ];
    }

    /**
     * Stellt Unix-Zeitstempel in Millisekunden bereit. Bei ungültigen Werten
     * bleibt die Box verborgen. Leere Felder begrenzen den Zeitraum nicht.
     *
     * @return array{start: ?int, end: ?int}|null
     */
    public function schedule(mixed $start, mixed $end): ?array
    {
        $from = $this->parseDate($start);
        $until = $this->parseDate($end);
        if ($from === false || $until === false || ($from !== null && $until !== null && $from >= $until)) {
            return null;
        }

        return ['start' => $from, 'end' => $until];
    }

    /**
     * Artikelnummern werden exakt abgeglichen. Die leere Liste gilt für alle Artikel.
     *
     * @param iterable<mixed> $numbers
     */
    public function matchesProduct(mixed $filter, iterable $numbers): bool
    {
        if (!is_string($filter) || trim($filter) === '') {
            return true;
        }

        $allowed = preg_split('/[\r\n,;]+/', $filter) ?: [];
        $allowed = array_values(array_filter(array_map(trim(...), $allowed), static fn (string $number): bool => $number !== ''));

        foreach ($numbers as $number) {
            if (is_string($number) && in_array($number, $allowed, true)) {
                return true;
            }
        }

        return false;
    }

    private function parseDate(mixed $value): int|null|false
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return null;
        }
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}[T ]\d{2}:\d{2}(?::\d{2}(?:\.\d{1,6})?)?(?:Z|[+-]\d{2}:?\d{2})?$/D', $value)) {
            return false;
        }

        // Der Admin speichert UTC; ein expliziter Offset im Wert hat Vorrang.
        try {
            $date = new DateTimeImmutable($value, new DateTimeZone('UTC'));
        } catch (\Exception) {
            return false;
        }
        if (DateTimeImmutable::getLastErrors() !== false) {
            return false;
        }

        return $date->getTimestamp() * 1000 + (int) $date->format('v');
    }
}
