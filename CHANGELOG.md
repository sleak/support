# Changelog

## Unreleased

- `Color` converts hex, RGB, HSL, and OKLCH, and covers mixing, contrast, and CSS color strings.
- `AttributeFactory::get()` escapes attribute names and values. `toArray()` stays raw, for Blade's attribute bag. Array values are stored as JSON and escaped only in `get()`.
- `ClassFactory::get()` returns the class list unescaped. `esc_attr()` was encoding it before Blade or `AttributeFactory` encoded it again.

## 1.0.0

- Initial release.
- `AttributeFactory`, `ClassFactory`, `InlineStyleFactory`, `Slug`, and `General` moved from the Sleak theme (`App\Utilities`) with the same behavior.
- The theme-only `ABSPATH` file guards are not part of the package. The classes load without WordPress, except `ClassFactory::get()`, which still calls `esc_attr()`.
