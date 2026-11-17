# InlineStyleFactory

`Sleak\Support\InlineStyleFactory` builds an inline `style` value.

```php
$style = new Sleak\Support\InlineStyleFactory;
$style->add('color', '#fff');
$style->add('background-image', 'https://example.com/a.png');

echo $style->get();
// color: #fff; background-image:url(https://example.com/a.png);
```

## Methods

| Method | Behavior |
|--------|----------|
| `add($property, $value)` | Appends a declaration when neither argument is `''`. A second `add` for the same property appends another declaration. It does not replace the first. |
| `get()` | Declarations joined with a space. Normal form is `prop: value;`. `background-image` is `background-image:url(value);` with no space after the colon. Returns `null` before the first successful `add`. |
| `isset($search)` | `true` when a stored declaration uses that property name. |

Empty properties and empty values are ignored.
