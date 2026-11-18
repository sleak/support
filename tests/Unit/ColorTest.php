<?php

use Sleak\Support\Color;

it('normalizes short and long hex', function () {
    expect(Color::normalizeHex(' #Fab '))->toBe('ffaabb')
        ->and(Color::normalizeHex('#C335CA'))->toBe('c335ca')
        ->and(Color::normalizeHex('zz'))->toBeNull()
        ->and(Color::normalizeHex('#c335c'))->toBeNull();
});

it('reads rgb channels and a css channel string', function () {
    expect(Color::hexToRgb('#c335ca'))->toBe(['r' => 195, 'g' => 53, 'b' => 202])
        ->and(Color::hexToRgb('nope'))->toBeNull()
        ->and(Color::hexToRgbString('#c335ca'))->toBe('195, 53, 202')
        ->and(Color::hexToRgbString('nope'))->toBe('0, 0, 0');
});

it('writes a clamped hex color', function () {
    expect(Color::rgbToHex(250, 181, 38))->toBe('#fab526')
        ->and(Color::rgbToHex(300, -4, 10))->toBe('#ff000a');
});

it('converts between hex and hsl', function () {
    expect(Color::hexToHsl('#ff0000'))->toBe(['h' => 0.0, 's' => 1.0, 'l' => 0.5])
        ->and(Color::hexToHsl('#ffffff'))->toBe(['h' => 0.0, 's' => 0.0, 'l' => 1.0])
        ->and(Color::hexToHsl('#000000'))->toBe(['h' => 0.0, 's' => 0.0, 'l' => 0.0])
        ->and(Color::hslToHex(0, 1, 0.5))->toBe('#ff0000')
        ->and(Color::hslToHex(120, 1, 0.5))->toBe('#00ff00')
        ->and(Color::hslToHex(240, 1, 0.5))->toBe('#0000ff');
});

it('lightens and darkens in hsl and clamps at the ends', function () {
    expect(Color::lighten('#000000', 10))->toBe('#1a1a1a')
        ->and(Color::darken('#ffffff', 10))->toBe('#e6e6e6')
        ->and(Color::lighten('#ffffff', 50))->toBe('#ffffff')
        ->and(Color::darken('#000000', 50))->toBe('#000000')
        ->and(Color::lighten('nope', 10))->toBeNull();
});

it('reads oklch components for known colors', function () {
    $white = Color::hexToOklch('#ffffff');
    $black = Color::hexToOklch('#000000');
    $red = Color::hexToOklch('#ff0000');

    expect($white['l'])->toEqualWithDelta(1, 0.001)
        ->and($white['c'])->toEqualWithDelta(0, 0.001)
        ->and($black['l'])->toEqualWithDelta(0, 0.001)
        ->and($black['c'])->toEqualWithDelta(0, 0.001)
        ->and($red['l'])->toEqualWithDelta(0.628, 0.01)
        ->and($red['c'])->toEqualWithDelta(0.2577, 0.01)
        ->and($red['h'])->toEqualWithDelta(29.23, 0.5)
        ->and(Color::hexToHue('#ff0000'))->toBe($red['h'])
        ->and(Color::hexToChroma('#ff0000'))->toBe($red['c'])
        ->and(Color::hexToLightness('#ff0000'))->toBe($red['l'])
        ->and(Color::hexToOklch('nope'))->toBeNull();
});

it('round-trips hex through oklch', function (string $hex) {
    $oklch = Color::hexToOklch($hex);

    expect(Color::oklchToHex($oklch['l'], $oklch['c'], $oklch['h']))->toBe($hex);
})->with([
    '#ffffff',
    '#000000',
    '#ff0000',
    '#00ff00',
    '#0000ff',
    '#fab526',
    '#c335ca',
    '#3089ce',
]);

it('mixes in gamma-encoded srgb', function () {
    expect(Color::mix('#ffffff', '#000000', 0.1))->toBe('#e6e6e6')
        ->and(Color::mixWithBlack('#ffffff', 0.1))->toBe('#e6e6e6')
        ->and(Color::mixWithBlack('#c335ca', 0.1))->toBe('#b030b6')
        ->and(Color::mixWithBlack('#c335ca', 0.2))->toBe('#9c2aa2')
        ->and(Color::mixWithBlack('nope', 0.1))->toBe('#000000')
        ->and(Color::mix('nope', '#ffffff', 0.5))->toBeNull();
});

it('reports contrast and a readable text color', function () {
    expect(Color::contrastRatio('#000000', '#ffffff'))->toBe(21.0)
        ->and(Color::contrastRatio('#ffffff', '#ffffff'))->toBe(1.0)
        ->and(Color::isDark('#000000'))->toBeTrue()
        ->and(Color::isDark('#ffffff'))->toBeFalse()
        ->and(Color::isDark('nope'))->toBeFalse()
        ->and(Color::preferredText('#171717'))->toBe('#ffffff')
        ->and(Color::preferredText('#fab526'))->toBe('#000000')
        ->and(Color::preferredText('nope'))->toBeNull();
});

it('formats css color functions', function () {
    expect(Color::toCssRgb('#c335ca'))->toBe('rgb(195, 53, 202)')
        ->and(Color::toCssRgb('#c335ca', 0.5))->toBe('rgba(195, 53, 202, 0.5)')
        ->and(Color::toCssHsl('#ff0000'))->toBe('hsl(0, 100%, 50%)')
        ->and(Color::toCssOklch('#ffffff'))->toBe('oklch(1 0 0)')
        ->and(Color::toCssRgb('nope'))->toBeNull();
});
