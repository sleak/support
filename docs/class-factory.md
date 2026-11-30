# ClassFactory

`Sleak\Support\ClassFactory` collects class names and drops duplicates. The string is not escaped. Escape it where it is written into markup.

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
| `get()` | The joined class string, or an empty string before the first `add` / `apply`. |

Call `add()` or `apply()` before `get()`. The combined string is only set from `join()`.
