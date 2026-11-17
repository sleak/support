# General

`Sleak\Support\General` holds the small helpers that did not earn their own class. None of them need a WordPress bootstrap. `pp()` calls `wp_die()` only when that function exists.

## buildLink

```php
General::buildLink('url:https%3A%2F%2Fexample.com|title:Hello|target:_blank');
```

When `$value` is a string, it is split on `|`, then each piece is split on the first `:` via `preg_split('/\:/')`.

| Key | Result |
|-----|--------|
| `url` | Sets `href` to the rawurldecoded value and unsets `url`. |
| `title` | Sets both `title` and `aria-label`. |
| anything else | Sets that key to the rawurldecoded value. |

A pair is skipped when the name is empty or there is no value segment after `:`. An empty value is applied (`url:` sets `href` to `''` and unsets `url`). A non-string `$value` is ignored. The return value is `(object)` of the default array after those changes. The default is `url: false`, `title: false`, `target: _self`, `rel: ''`.

## parseBool

Walks an array recursively. The exact strings `"true"` and `"false"` become booleans. Other values stay as they are. A non-array argument is left untouched. The array is passed by reference.

## isJson

`Illuminate\Support\Str::isJson($string)`.

## pp

Prints `<pre>`, `print_r($print)`, `</pre>`. When `$wp_die` is true and `wp_die` exists, it calls `wp_die()`. Otherwise it returns after printing.

## isAcfMetaKey

Returns `true` when any of these hold:

1. `$key` itself starts with `field_`.
2. The value stored at `$allMeta[$key]` (or its first element, when the value is an array) is a string starting with `field_`.
3. `$allMeta['_'.$key]` (or its first element) is a string starting with `field_`.
4. `$acfFields` is an array and `$key` is one of its keys, or `$key` starts with `_` and the remainder is one of its keys.

Otherwise it returns `false`. The method reads plain arrays. It does not call ACF or WordPress.
