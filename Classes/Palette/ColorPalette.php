<?php

declare(strict_types=1);

namespace AgrosupDijon\BulmaPackage\Palette;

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

    public function collectVariables(): array
    {
        $variables = [];

        if ($primary = $this->get('primary')) {
            $variables[] = '  --bulma-primary-h: ' . round($primary->hue()) . ';';
            $variables[] = '  --bulma-primary-s: ' . round($primary->saturation()) . '%;';
            $variables[] = '  --bulma-primary-l: ' . round($primary->lightness()) . '%;';
            $variables[] = '  --bulma-primary: ' . $primary . ';';

            if (Contrast::ratio($primary, Hex::fromString('#ffffff')) < self::MIN_CONTRAST_RATIO_ON_WHITE) {
                $variables[] = '  --bulma-primary-invert-l: 0%;';
                $variables[] = '  --bulma-header-primary-inverted-button-background-l: var(--bulma-primary-invert-l);';
                $variables[] = '  --bulma-header-primary-inverted-button-color-l: var(--bulma-primary-l);';
            }
        }

        foreach (['success', 'info', 'warning', 'danger'] as $name) {
            if ($color = $this->get($name)) {
                $variables[] = '  --bulma-' . $name . '-h: ' . round($color->hue()) . ';';
                $variables[] = '  --bulma-' . $name . '-s: ' . round($color->saturation()) . '%;';
                $variables[] = '  --bulma-' . $name . '-l: ' . round($color->lightness()) . '%;';

                if (Contrast::ratio($color, Hex::fromString('#000000')) < self::MIN_CONTRAST_RATIO_ON_WHITE) {
                    $variables[] = '  --bulma-' . $name . '-invert-l: 100%;';
                }
            }
        }

        if ($link = $this->get('link')) {
            $variables[] = '  --bulma-link-h: ' . round($link->hue()) . ';';
            $variables[] = '  --bulma-link-s: ' . round($link->saturation()) . '%;';
            $variables[] = '  --bulma-link-on-scheme: 31%;';
        } elseif ($this->has('primary')) {
            $variables[] = '  --bulma-link-h: var(--bulma-primary-h);';
            $variables[] = '  --bulma-link-s: var(--bulma-primary-s);';
            $variables[] = '  --bulma-link-on-scheme: 31%;';
        }

        return $variables;
    }
}
