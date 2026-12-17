<?php

declare(strict_types=1);

namespace AgrosupDijon\BulmaPackage\Palette;

use Spatie\Color\Color;
use Spatie\Color\Contrast;
use Spatie\Color\Exceptions\InvalidColorValue;
use Spatie\Color\Hex;
use Spatie\Color\Hsl;

final readonly class ColorPalette
{
    private const MIN_CONTRAST_RATIO_ON_WHITE = 4.5;

    private function __construct(private array $colors)
    {
    }

    public static function fromRecord(array $record): ?self
    {
        $colors = [];
        foreach ($record as $field => $value) {
            try {
                $colors[$field] = Hex::fromString((string)$value)->toHsl();
            } catch (InvalidColorValue) {
                // Ignore error if color is invalid
            }
        }

        return $colors !== [] ? new self($colors) : null;
    }

    public function has(string $name): bool
    {
        return isset($this->colors[$name]);
    }

    public function get(string $name): ?Hsl
    {
        return $this->colors[$name] ?? null;
    }

    public function generate(array $settings): array
    {
        $variables = $this->collectVariables($settings);

        $prefix = strtolower((string)($settings['cssVarsPrefix'] ?? ''));
        $prefix = trim((string)preg_replace('/[^a-z0-9-]/', '', $prefix), '-');
        $prefix = $prefix !== '' ? $prefix : 'bulma';

        $lines = [];
        foreach ($variables as $name => $value) {
            $lines[] = sprintf('  --%s-%s: %s;', $prefix, $name, $value);
        }

        return $lines;
    }

    protected function collectVariables(array $settings): array
    {
        $variables = [];

        if ($primary = $this->get('primary')) {
            $variables['primary-h'] = round($primary->hue());
            $variables['primary-s'] = round($primary->saturation()) . '%';
            $variables['primary-l'] = round($primary->lightness()) . '%';
            $variables['primary'] = $primary;

            if (Contrast::ratio($primary, Hex::fromString('#ffffff')) < self::MIN_CONTRAST_RATIO_ON_WHITE) {
                $variables['primary-invert-l'] = '0%';
                $variables['header-primary-inverted-button-background-l'] = 'var(--bulma-primary-invert-l)';
                $variables['header-primary-inverted-button-color-l'] = 'var(--bulma-primary-l)';
            }

            if ($settings['linkFallbackToPrimary'] ?? false) {
                // Default link variables
                $variables['link-h'] = 'var(--bulma-primary-h)';
                $variables['link-s'] = 'var(--bulma-primary-s)';
                $variables['link-on-scheme-l'] = round($this->getOnSchemeLightness($primary, Hex::fromString('#ffffff'))) . '%';
            }
        }

        if ($link = $this->get('link')) {
            // Custom link variables
            $variables['link-h'] = round($link->hue());
            $variables['link-s'] = round($link->saturation()) . '%';
            $variables['link-on-scheme-l'] = round($this->getOnSchemeLightness($link, Hex::fromString('#ffffff'))) . '%';
        }

        foreach (['success', 'info', 'warning', 'danger'] as $name) {
            if ($color = $this->get($name)) {
                $variables[$name . '-h'] = round($color->hue());
                $variables[$name . '-s'] = round($color->saturation()) . '%';
                $variables[$name . '-l'] = round($color->lightness()) . '%';

                if (Contrast::ratio($color, Hex::fromString('#000000')) < self::MIN_CONTRAST_RATIO_ON_WHITE) {
                    $variables[$name . '-invert-l'] = '100%';
                }
            }
        }

        return $variables;
    }

    protected function getOnSchemeLightness(Hsl $base, Color $schemeMain): float
    {
        $step = Contrast::calculateLuminance($base->toHex()) > Contrast::calculateLuminance($schemeMain->toHex())
            ? 5.0
            : -5.0;

        $color = $base;
        for ($i = 0; $i < 21; $i++) {
            if (Contrast::ratio($color, $schemeMain) > 5) {
                break;
            }

            $color = new Hsl(
                $color->hue(),
                $color->saturation(),
                max(0.0, min(100.0, $color->lightness() + $step))
            );
        }

        return $color->lightness();
    }
}
