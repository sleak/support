# sleak/support

Small, framework-light helpers shared by the Sleak theme. The classes are the theme utilities moved out of `App\Utilities`.

| Class | Purpose |
|-------|---------|
| `Sleak\Support\AttributeFactory` | Build an HTML attribute string |
| `Sleak\Support\ClassFactory` | Collect, dedupe, and escape class names |
| `Sleak\Support\InlineStyleFactory` | Build an inline `style` string |
| `Sleak\Support\Color` | Hex, RGB, HSL, and OKLCH conversion, mixing, and contrast |
| `Sleak\Support\Slug` | Normalize and denormalize search slugs |
| `Sleak\Support\General` | Link strings, boolean strings, JSON, ACF meta keys |

There is no service provider. Require the package and call the classes.

## Install

```bash
composer require sleak/support
```

For local development, point Composer at a checkout:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../../../../../../Packages/support"
        }
    ]
}
```

`ClassFactory::get()` calls WordPress `esc_attr()` when that function exists. Outside WordPress, define `esc_attr()` yourself or the call will fail. The test suite ships a stand-in.

`orchestra/testbench` is a dev dependency so Larastan can boot an application. The library itself does not need it.

Publishing to Packagist under the `sleak` vendor is a manual step.

## Documentation

- [AttributeFactory](docs/attribute-factory.md)
- [ClassFactory](docs/class-factory.md)
- [InlineStyleFactory](docs/inline-style-factory.md)
- [Color](docs/color.md)
- [Slug](docs/slug.md)
- [General](docs/general.md)
- [Overlap with Parity](docs/parity-overlap.md)

## Scripts

```bash
composer test
composer analyse
composer format
```

## License

MIT
