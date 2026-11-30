# AttributeFactory

`Sleak\Support\AttributeFactory` builds one HTML attribute string.

```php
$attributes = new Sleak\Support\AttributeFactory;
$attributes->add('id', 'main');
$attributes->data('component', 'card');
$attributes->add('options', ['loop' => true]);

echo $attributes->get();
// class is not set here; id, data-component, and options, sorted by name
```

## Methods

| Method | Behavior |
|--------|----------|
| `add($attr, $value)` | Sets `$attr` when both arguments are not `''`. Arrays and objects are stored as JSON. A later `add` for the same name replaces the value. |
| `data($attr, $value)` | Same as `add`, with `data-` prefixed to the name. |
| `remove($attr)` | Unsets the name when it exists. `false` and `''` are ignored. Always rebuilds the string. |
| `toArray()` | The current name/value map. |
| `get()` | The attribute string, or `null` before the first successful `add` / `data`. Names are sorted with `ksort`. Names and values are escaped with `htmlspecialchars`. Booleans render as the bare name when `true` and as an empty token when `false`. Everything else renders as `name="value"`. `toArray()` stays raw. |

Names are not validated. `not a name` is stored as-is. Parity's factory rejects names that fail its pattern; this one does not. See [parity-overlap.md](parity-overlap.md).
