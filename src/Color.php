<?php

namespace Sleak\Support;

class Color
{
    /**
     * Normalize a hex color to a 6-digit lowercase string without "#".
     *
     * Accepts "#rgb", "rgb", "#rrggbb", and "rrggbb".
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @return string|null Six lowercase digits, or null when `$hex` is not a hex color.
     */
    public static function normalizeHex(string $hex): ?string
    {
        $hex = ltrim(trim($hex), '#');

        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }

        if (strlen($hex) !== 6 || ! ctype_xdigit($hex)) {
            return null;
        }

        return strtolower($hex);
    }

    /**
     * Convert a hex color to RGB channels.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @return array{r: int, g: int, b: int}|null Channels in 0–255, or null when `$hex` is invalid.
     */
    public static function hexToRgb(string $hex): ?array
    {
        $normalized = self::normalizeHex($hex);

        if ($normalized === null) {
            return null;
        }

        return [
            'r' => hexdec(substr($normalized, 0, 2)),
            'g' => hexdec(substr($normalized, 2, 2)),
            'b' => hexdec(substr($normalized, 4, 2)),
        ];
    }

    /**
     * Convert a hex color to a comma-separated RGB string.
     *
     * Use the result in `rgba(var(--token), alpha)`. Invalid input returns "0, 0, 0" so the variable still parses.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @return string Channels formatted as "r, g, b".
     */
    public static function hexToRgbString(string $hex): string
    {
        $rgb = self::hexToRgb($hex);

        if ($rgb === null) {
            return '0, 0, 0';
        }

        return sprintf('%d, %d, %d', $rgb['r'], $rgb['g'], $rgb['b']);
    }

    /**
     * Convert RGB channels to a hex color.
     *
     * Each channel is clamped to 0–255.
     *
     * @param  int  $r  Red channel.
     * @param  int  $g  Green channel.
     * @param  int  $b  Blue channel.
     * @return string Hex color with a leading "#", for example "#fab526".
     */
    public static function rgbToHex(int $r, int $g, int $b): string
    {
        return sprintf(
            '#%02x%02x%02x',
            self::clampChannel($r),
            self::clampChannel($g),
            self::clampChannel($b)
        );
    }

    /**
     * Convert a hex color to HSL.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @return array{h: float, s: float, l: float}|null Hue in degrees and saturation and lightness in 0–1, or null when `$hex` is invalid.
     */
    public static function hexToHsl(string $hex): ?array
    {
        $rgb = self::hexToRgb($hex);

        if ($rgb === null) {
            return null;
        }

        $r = $rgb['r'] / 255;
        $g = $rgb['g'] / 255;
        $b = $rgb['b'] / 255;

        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $delta = $max - $min;
        $lightness = ($max + $min) / 2;

        if ($delta == 0.0) {
            return [
                'h' => 0.0,
                's' => 0.0,
                'l' => round($lightness, 3),
            ];
        }

        $saturation = $lightness < 0.5
            ? $delta / ($max + $min)
            : $delta / (2 - $max - $min);

        if ($max == $r) {
            $hue = 60 * fmod(($g - $b) / $delta, 6);
        } elseif ($max == $g) {
            $hue = 60 * (($b - $r) / $delta + 2);
        } else {
            $hue = 60 * (($r - $g) / $delta + 4);
        }

        if ($hue < 0) {
            $hue += 360;
        }

        return [
            'h' => round($hue, 3),
            's' => round($saturation, 3),
            'l' => round($lightness, 3),
        ];
    }

    /**
     * Convert HSL to a hex color.
     *
     * Hue values outside 0–360 wrap. Saturation and lightness are clamped to 0–1.
     *
     * @param  float  $hue  Hue in degrees.
     * @param  float  $saturation  Saturation from 0 to 1.
     * @param  float  $lightness  Lightness from 0 to 1.
     * @return string Hex color with a leading "#".
     */
    public static function hslToHex(float $hue, float $saturation, float $lightness): string
    {
        $hue = fmod($hue, 360);

        if ($hue < 0) {
            $hue += 360;
        }

        $saturation = max(0, min(1, $saturation));
        $lightness = max(0, min(1, $lightness));

        $chroma = (1 - abs(2 * $lightness - 1)) * $saturation;
        $x = $chroma * (1 - abs(fmod($hue / 60, 2) - 1));
        $match = $lightness - $chroma / 2;

        if ($hue < 60) {
            [$r, $g, $b] = [$chroma, $x, 0];
        } elseif ($hue < 120) {
            [$r, $g, $b] = [$x, $chroma, 0];
        } elseif ($hue < 180) {
            [$r, $g, $b] = [0, $chroma, $x];
        } elseif ($hue < 240) {
            [$r, $g, $b] = [0, $x, $chroma];
        } elseif ($hue < 300) {
            [$r, $g, $b] = [$x, 0, $chroma];
        } else {
            [$r, $g, $b] = [$chroma, 0, $x];
        }

        return self::rgbToHex(
            (int) round(($r + $match) * 255),
            (int) round(($g + $match) * 255),
            (int) round(($b + $match) * 255)
        );
    }

    /**
     * Raise the HSL lightness of a hex color.
     *
     * The result stops at white. `$percent` is 0–100, so 10 adds 0.10 lightness.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @param  float  $percent  Percentage of lightness to add.
     * @return string|null Lightened hex color, or null when `$hex` is invalid.
     */
    public static function lighten(string $hex, float $percent): ?string
    {
        $hsl = self::hexToHsl($hex);

        if ($hsl === null) {
            return null;
        }

        return self::hslToHex($hsl['h'], $hsl['s'], $hsl['l'] + ($percent / 100));
    }

    /**
     * Lower the HSL lightness of a hex color.
     *
     * The result stops at black. `$percent` is 0–100, so 10 subtracts 0.10 lightness.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @param  float  $percent  Percentage of lightness to subtract.
     * @return string|null Darkened hex color, or null when `$hex` is invalid.
     */
    public static function darken(string $hex, float $percent): ?string
    {
        $hsl = self::hexToHsl($hex);

        if ($hsl === null) {
            return null;
        }

        return self::hslToHex($hsl['h'], $hsl['s'], $hsl['l'] - ($percent / 100));
    }

    /**
     * Convert a hex color to OKLCH.
     *
     * Uses Björn Ottosson's sRGB to OKLab conversion. Gray colors have hue 0.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @return array{l: float, c: float, h: float}|null Lightness in 0–1, chroma, and hue in degrees, or null when `$hex` is invalid.
     */
    public static function hexToOklch(string $hex): ?array
    {
        $rgb = self::hexToRgb($hex);

        if ($rgb === null) {
            return null;
        }

        $r = self::linearize($rgb['r'] / 255);
        $g = self::linearize($rgb['g'] / 255);
        $b = self::linearize($rgb['b'] / 255);

        $l = self::cbrt(0.4122214708 * $r + 0.5363325363 * $g + 0.0514459929 * $b);
        $m = self::cbrt(0.2119034982 * $r + 0.6806995451 * $g + 0.1073969566 * $b);
        $s = self::cbrt(0.0883024619 * $r + 0.2817188376 * $g + 0.6299787005 * $b);

        $oklabL = 0.2104542553 * $l + 0.7936177850 * $m - 0.0040720468 * $s;
        $oklabA = 1.9779984951 * $l - 2.4285922050 * $m + 0.4505937099 * $s;
        $oklabB = 0.0259040371 * $l + 0.7827717662 * $m - 0.8086757660 * $s;

        $chroma = sqrt($oklabA * $oklabA + $oklabB * $oklabB);
        $hue = atan2($oklabB, $oklabA) * 180 / M_PI;

        if ($hue < 0) {
            $hue += 360;
        }

        if ($chroma < 0.0001) {
            $chroma = 0;
            $hue = 0;
        }

        return [
            'l' => round($oklabL, 4),
            'c' => round($chroma, 4),
            'h' => round($hue, 3),
        ];
    }

    /**
     * Convert OKLCH to a hex color.
     *
     * Channels that fall outside sRGB are clipped.
     *
     * @param  float  $lightness  Lightness from 0 to 1.
     * @param  float  $chroma  OKLCH chroma.
     * @param  float  $hue  Hue in degrees. Values outside 0–360 wrap.
     * @return string Hex color with a leading "#".
     */
    public static function oklchToHex(float $lightness, float $chroma, float $hue): string
    {
        $hue = deg2rad(fmod($hue, 360));
        $a = $chroma * cos($hue);
        $b = $chroma * sin($hue);

        $l = self::cube($lightness + 0.3963377774 * $a + 0.2158037573 * $b);
        $m = self::cube($lightness - 0.1055613458 * $a - 0.0638541728 * $b);
        $s = self::cube($lightness - 0.0894841775 * $a - 1.2914855480 * $b);

        $red = self::delinearize(4.0767416621 * $l - 3.3077115913 * $m + 0.2309699292 * $s);
        $green = self::delinearize(-1.2684380046 * $l + 2.6097574011 * $m - 0.3413193965 * $s);
        $blue = self::delinearize(-0.0041960863 * $l - 0.7034186147 * $m + 1.7076147010 * $s);

        return self::rgbToHex(
            (int) round($red * 255),
            (int) round($green * 255),
            (int) round($blue * 255)
        );
    }

    /**
     * Read the OKLCH hue of a hex color.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @return float|null Hue in degrees, or null when `$hex` is invalid. Gray is 0.
     */
    public static function hexToHue(string $hex): ?float
    {
        return self::hexToOklch($hex)['h'] ?? null;
    }

    /**
     * Read the OKLCH chroma of a hex color.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @return float|null Chroma, or null when `$hex` is invalid.
     */
    public static function hexToChroma(string $hex): ?float
    {
        return self::hexToOklch($hex)['c'] ?? null;
    }

    /**
     * Read the OKLCH lightness of a hex color.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @return float|null Lightness from 0 to 1, or null when `$hex` is invalid.
     */
    public static function hexToLightness(string $hex): ?float
    {
        return self::hexToOklch($hex)['l'] ?? null;
    }

    /**
     * Mix two hex colors in gamma-encoded sRGB.
     *
     * Matches `color-mix(in srgb, ...)`. `$amount` is the fraction of `$with`, so 0.1 is 10%.
     *
     * @param  string  $base  Starting hex color.
     * @param  string  $with  Hex color mixed in.
     * @param  float  $amount  Fraction of `$with`, clamped to 0–1.
     * @return string|null Mixed hex color, or null when either color is invalid.
     */
    public static function mix(string $base, string $with, float $amount): ?string
    {
        $from = self::hexToRgb($base);
        $to = self::hexToRgb($with);

        if ($from === null || $to === null) {
            return null;
        }

        $amount = max(0, min(1, $amount));
        $keep = 1 - $amount;

        return self::rgbToHex(
            (int) round($from['r'] * $keep + $to['r'] * $amount),
            (int) round($from['g'] * $keep + $to['g'] * $amount),
            (int) round($from['b'] * $keep + $to['b'] * $amount)
        );
    }

    /**
     * Mix a hex color with black.
     *
     * `$blackPercent` is a fraction, so 0.1 is 10% black. Invalid input returns "#000000".
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @param  float  $blackPercent  Fraction of black, clamped to 0–1.
     * @return string Mixed hex color.
     */
    public static function mixWithBlack(string $hex, float $blackPercent): string
    {
        return self::mix($hex, '#000000', $blackPercent) ?? '#000000';
    }

    /**
     * Calculate the WCAG relative luminance of a hex color.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @return float|null Luminance from 0 to 1, or null when `$hex` is invalid.
     */
    public static function relativeLuminance(string $hex): ?float
    {
        $rgb = self::hexToRgb($hex);

        if ($rgb === null) {
            return null;
        }

        $r = self::linearize($rgb['r'] / 255);
        $g = self::linearize($rgb['g'] / 255);
        $b = self::linearize($rgb['b'] / 255);

        return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
    }

    /**
     * Calculate the WCAG contrast ratio between two hex colors.
     *
     * @param  string  $foreground  Foreground hex color.
     * @param  string  $background  Background hex color.
     * @return float|null Ratio from 1 to 21, rounded to two decimals, or null when either color is invalid.
     */
    public static function contrastRatio(string $foreground, string $background): ?float
    {
        $first = self::relativeLuminance($foreground);
        $second = self::relativeLuminance($background);

        if ($first === null || $second === null) {
            return null;
        }

        $lighter = max($first, $second);
        $darker = min($first, $second);

        return round(($lighter + 0.05) / ($darker + 0.05), 2);
    }

    /**
     * Decide whether a hex color is dark enough for white text.
     *
     * True when relative luminance is below `$threshold`. The default, 0.179, is the WCAG switch point. Invalid input returns false.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @param  float  $threshold  Luminance below which the color counts as dark.
     * @return bool True when the color is dark.
     */
    public static function isDark(string $hex, float $threshold = 0.179): bool
    {
        $luminance = self::relativeLuminance($hex);

        if ($luminance === null) {
            return false;
        }

        return $luminance < $threshold;
    }

    /**
     * Choose black or white text for a hex background.
     *
     * @param  string  $hex  Background hex color, with or without a leading "#".
     * @return string|null "#ffffff" or "#000000", or null when `$hex` is invalid.
     */
    public static function preferredText(string $hex): ?string
    {
        if (self::hexToRgb($hex) === null) {
            return null;
        }

        return self::isDark($hex) ? '#ffffff' : '#000000';
    }

    /**
     * Format a hex color as a CSS `rgb()` or `rgba()` value.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @param  float|null  $alpha  Optional alpha from 0 to 1. Omitted alpha uses `rgb()`.
     * @return string|null For example "rgb(195, 53, 202)", or null when `$hex` is invalid.
     */
    public static function toCssRgb(string $hex, ?float $alpha = null): ?string
    {
        $rgb = self::hexToRgb($hex);

        if ($rgb === null) {
            return null;
        }

        if ($alpha === null) {
            return sprintf('rgb(%d, %d, %d)', $rgb['r'], $rgb['g'], $rgb['b']);
        }

        return sprintf('rgba(%d, %d, %d, %s)', $rgb['r'], $rgb['g'], $rgb['b'], self::formatNumber($alpha));
    }

    /**
     * Format a hex color as a CSS `hsl()` value.
     *
     * Saturation and lightness are percentages.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @return string|null For example "hsl(0, 100%, 50%)", or null when `$hex` is invalid.
     */
    public static function toCssHsl(string $hex): ?string
    {
        $hsl = self::hexToHsl($hex);

        if ($hsl === null) {
            return null;
        }

        return sprintf(
            'hsl(%s, %s%%, %s%%)',
            self::formatNumber($hsl['h']),
            self::formatNumber($hsl['s'] * 100),
            self::formatNumber($hsl['l'] * 100)
        );
    }

    /**
     * Format a hex color as a CSS `oklch()` value.
     *
     * @param  string  $hex  Hex color, with or without a leading "#".
     * @return string|null For example "oklch(1 0 0)", or null when `$hex` is invalid.
     */
    public static function toCssOklch(string $hex): ?string
    {
        $oklch = self::hexToOklch($hex);

        if ($oklch === null) {
            return null;
        }

        return sprintf(
            'oklch(%s %s %s)',
            self::formatNumber($oklch['l']),
            self::formatNumber($oklch['c']),
            self::formatNumber($oklch['h'])
        );
    }

    /**
     * Clamp one RGB channel to 0–255.
     *
     * @param  int  $channel  Channel value.
     * @return int Clamped channel.
     */
    private static function clampChannel(int $channel): int
    {
        return max(0, min(255, $channel));
    }

    /**
     * Convert one sRGB channel to linear light.
     *
     * @param  float  $channel  Gamma-encoded channel from 0 to 1.
     * @return float Linear channel.
     */
    private static function linearize(float $channel): float
    {
        return $channel <= 0.04045
            ? $channel / 12.92
            : (($channel + 0.055) / 1.055) ** 2.4;
    }

    /**
     * Convert one linear-light channel back to sRGB.
     *
     * Values outside 0–1 are clipped before encoding.
     *
     * @param  float  $channel  Linear channel.
     * @return float Gamma-encoded channel from 0 to 1.
     */
    private static function delinearize(float $channel): float
    {
        $channel = max(0, min(1, $channel));

        return $channel <= 0.0031308
            ? 12.92 * $channel
            : 1.055 * ($channel ** (1 / 2.4)) - 0.055;
    }

    /**
     * Cube root that keeps the sign of a negative value.
     *
     * @param  float  $value  Value to root.
     * @return float Signed cube root.
     */
    private static function cbrt(float $value): float
    {
        return $value < 0 ? -pow(-$value, 1 / 3) : pow($value, 1 / 3);
    }

    /**
     * Cube a value, keeping the sign.
     *
     * @param  float  $value  Value to cube.
     * @return float Cubed value.
     */
    private static function cube(float $value): float
    {
        return $value * $value * $value;
    }

    /**
     * Format a float for a CSS color function.
     *
     * Trims trailing zeros and keeps up to four decimal places.
     *
     * @param  float  $value  Number to format.
     * @return string Compact decimal string.
     */
    private static function formatNumber(float $value): string
    {
        $formatted = rtrim(rtrim(sprintf('%.4f', $value), '0'), '.');

        return $formatted === '' ? '0' : $formatted;
    }
}
