# Changelog

## Unreleased

- `Color` converts hex, RGB, HSL, and OKLCH, and covers mixing, contrast, and CSS color strings.

## 1.0.0

- Initial release.
- `AttributeFactory`, `ClassFactory`, `InlineStyleFactory`, `Slug`, and `General` moved from the Sleak theme (`App\Utilities`) with the same behavior.
- The theme-only `ABSPATH` file guards are not part of the package. The classes load without WordPress, except `ClassFactory::get()`, which still calls `esc_attr()`.
