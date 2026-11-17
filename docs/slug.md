# Slug

`Sleak\Support\Slug` turns a search query into a path segment and back.

```php
Sleak\Support\Slug::normalize('Hello World');   // hello+world
Sleak\Support\Slug::denormalize('hello+world'); // Hello world
```

## Contract

`normalize($query)`:

1. Trims the string.
2. Lowercases it with `mb_strtolower`.
3. Passes it through `urlencode`, so spaces become `+` and non-ASCII bytes become percent-encoded uppercase hex.

`denormalize($slug)`:

1. Passes the slug through `urldecode` (`+` becomes a space).
2. Trims the result.
3. Uppercases only the first character with `mb_strtoupper`.

A normalize/denormalize round trip therefore keeps diacritics and word spacing, and it does not restore the original casing. `Hello World` comes back as `Hello world`. An empty or whitespace-only slug denormalizes to `''`.
