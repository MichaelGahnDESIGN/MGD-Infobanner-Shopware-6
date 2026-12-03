<?php

declare(strict_types=1);

namespace Mgd\Infobanner\Service;

use Mgd\Infobanner\Core\Config;

/**
 * Plugin Einstellungen / CMS Felder > Banner
 */
final class BannerConfig
{
    public const SLOTS = 5;
    // Zeiten ohne Angabe = deutsche Zeit
    public const ZONE = 'Europe/Berlin';

    // Shopware Feldname > Banner Feld
    private const MAP = [
        'Active' => 'active', 'Position' => 'position', 'Visibility' => 'visibility', 'ShowOn' => 'show_on', 'ShowPaths' => 'show_paths', 'HideOn' => 'hide_on', 'HidePaths' => 'hide_paths', 'Layout' => 'layout', 'Prefix' => 'prefix', 'Text' => 'text',
        'ButtonLabel' => 'button_label', 'ButtonUrl' => 'button_url', 'ButtonNewTab' => 'button_new_tab', 'Closable' => 'closable', 'Start' => 'start', 'End' => 'end',
        'Gradient' => 'gradient', 'Color1' => 'color1', 'Color2' => 'color2', 'TextColor' => 'text_color', 'ButtonBg' => 'button_bg', 'ButtonColor' => 'button_color',
    ];

    /**
     * @param array<string,mixed> $config Inhalt von MgdInfobanner.config
     * @return list<array<string,mixed>>
     */
    public static function globals(array $config): array
    {
        $out = [];
        for ($n = 1; $n <= self::SLOTS; $n++) {
            $fields = [];
            foreach (array_keys(self::MAP) as $key) {
                if (array_key_exists('b' . $n . $key, $config)) {
                    $fields[lcfirst($key)] = $config['b' . $n . $key];
                }
            }
            $fields['preset'] = $config['b' . $n . 'Preset'] ?? '';
            $out[] = ['id' => (string) $n] + self::banner($fields);
        }

        return $out;
    }

    /**
     * Felder in camelCase (prefix, buttonUrl, textColor ...)
     *
     * @param array<string,mixed> $fields
     * @return array<string,mixed>
     */
    public static function banner(array $fields): array
    {
        $data = [];
        foreach (self::MAP as $from => $to) {
            $from = lcfirst($from);
            if (isset($fields[$from])) {
                $data[$to] = $fields[$from];
            }
        }
        // noch nie neu gespeichert > alte Einstellung "Auf welchen Seiten" gilt weiter
        if (($data['show_on'] ?? []) === [] && ($data['hide_on'] ?? []) === [] && ($data['show_paths'] ?? '') === '' && ($data['hide_paths'] ?? '') === '') {
            unset($data['show_on'], $data['hide_on']);
        } else {
            $data += ['show_on' => []];
        }
        $preset = Config::presets()[is_string($fields['preset'] ?? null) ? $fields['preset'] : ''] ?? null;
        if ($preset !== null) {
            unset($preset['label']);
            $data = array_replace($data, $preset);
        }

        return $data;
    }
}
