# ClassFactory

`Sleak\Support\ClassFactory` collects class names, drops duplicates, and escapes the result.

```php
$classes = (new Sleak\Support\ClassFactory)
    ->apply('card panel')
    ->apply(['wide'])
    ->unapply('panel');

echo $classes->get(); // card wide
```

## Methods

| Method | Behavior |
|--------|----------|
| `add($class)` | Accepts a string or a list of strings. Splits on spaces, trims, and skips empty tokens and names already stored. |
| `apply($class)` | `add()` that returns `$this`. |
| `remove($class)` | Removes one exact name. Returns `true` when it was present. |
| `unapply($class)` | `remove()` that returns `$this`. |
| `get()` | The joined string passed through WordPress `esc_attr()`. |

`get()` requires `esc_attr()` to exist. WordPress provides it. The test suite defines a `htmlspecialchars` stand-in when the function is missing. Call `add()` or `apply()` before `get()`; the combined string is only set from `join()`.
