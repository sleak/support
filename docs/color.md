# Color

`Sleak\Support\Color` converts and adjusts hex colors. Every parser goes through `normalizeHex()`, so `#rgb` and `#rrggbb` both work. Invalid input returns `null`, except the two helpers the admin CSS variables rely on.

## Channels

```php
Color::normalizeHex('#Fab');          // ffaabb
Color::hexToRgb('#c335ca');           // ['r' => 195, 'g' => 53, 'b' => 202]
Color::hexToRgbString('#c335ca');     // 195, 53, 202
Color::rgbToHex(195, 53, 202);        // #c335ca
```

`hexToRgbString()` returns `"0, 0, 0"` for an invalid color so `rgba(var(--token), alpha)` still parses. `rgbToHex()` clamps each channel to 0–255.

## HSL

Hue is degrees. Saturation and lightness are 0–1.

```php
Color::hexToHsl('#ff0000');           // ['h' => 0, 's' => 1, 'l' => 0.5]
Color::hslToHex(0, 1, 0.5);           // #ff0000
Color::lighten('#000000', 10);        // #1a1a1a
Color::darken('#ffffff', 10);         // #e6e6e6
```

`lighten()` and `darken()` take a percentage from 0 to 100. `10` moves lightness by 0.10. Both stop at white and black.

## OKLCH

Lightness is 0–1, chroma is the OKLCH chroma, and hue is degrees. The conversion is Björn Ottosson's sRGB ↔ OKLab, then OKLCH. Gray colors have hue `0`. `oklchToHex()` clips channels that fall outside sRGB.

```php
Color::hexToOklch('#ff0000');
Color::hexToLightness('#ff0000');
Color::hexToChroma('#ff0000');
Color::hexToHue('#ff0000');
Color::oklchToHex(0.628, 0.2577, 29.23);
```

## Mixing

`mix()` matches `color-mix()` in gamma-encoded sRGB. The third argument is the fraction of the second color, so `0.1` is 10%.

```php
Color::mix('#ffffff', '#000000', 0.1);   // #e6e6e6
Color::mixWithBlack('#c335ca', 0.1);     // #b030b6
```

`mixWithBlack()` returns `#000000` when the hex is invalid.

## Contrast

`relativeLuminance()` and `contrastRatio()` follow WCAG. `isDark()` is true when luminance is below `0.179`, the usual switch point for white text. `preferredText()` returns `#ffffff` or `#000000`.

```php
Color::contrastRatio('#000000', '#ffffff');  // 21
Color::preferredText('#171717');             // #ffffff
```

## CSS strings

```php
Color::toCssRgb('#c335ca');            // rgb(195, 53, 202)
Color::toCssRgb('#c335ca', 0.5);       // rgba(195, 53, 202, 0.5)
Color::toCssHsl('#ff0000');            // hsl(0, 100%, 50%)
Color::toCssOklch('#ffffff');          // oklch(1 0 0)
```
