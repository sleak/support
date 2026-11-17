# Overlap with Parity

Parity ships its own factories in `Parity\Support`. Sleak 3.3 moves the theme factories into this package unchanged. The two sets are not interchangeable. Converge them after the theme's remaining Acorn components are on schema-only `compose()`.

## AttributeFactory

| | `Sleak\Support\AttributeFactory` | `Parity\Support\AttributeFactory` |
|--|----------------------------------|-----------------------------------|
| Final | No | Yes |
| `add` | Untyped. Skips when the name or value is `''`. Replaces an existing name. JSON-encodes arrays and objects. | Typed. Rejects names that fail `isValidName()`. Allows an empty value. JSON-encodes arrays and objects. |
| `data` | Prefixes `data-` and stores the value. | None. |
| `remove` | Untyped, default `false`. Rebuilds the string. | Typed. Unsets the name. |
| `get` | Sorted `name="value"` string. `true` is a bare name. `false` is an empty token. `null` before the first add. | None. Callers read `toArray()`. |
| `toArray` | Current map. | Current map. |
| `isValidName` | None. Any non-empty name is stored, including `not a name`. | Static. `/^[a-zA-Z_:][\w:.-]*$/`. |

## ClassFactory

| | `Sleak\Support\ClassFactory` | `Parity\Support\ClassFactory` |
|--|------------------------------|-------------------------------|
| Final | No | Yes |
| Construction | No arguments. | Optional `ClassStrategy` and `Host`. |
| Strategy | None. Names are joined in insertion order. | `TailwindClassStrategy` or `PassthroughClassStrategy`, from the constructor or `config('parity.classes.strategy')`. `join()` runs the strategy's `merge()`. |
| `add` / `apply` | Split on spaces, skip empties and duplicates. `apply` returns `$this`. | Split on spaces. Duplicates are left for the strategy to merge. `apply` returns `$this`. |
| `remove` | Exact match. Returns bool. Rejoins immediately. | Exact match. Returns bool. Marks the list dirty. |
| `unapply` | `remove` that returns `$this`. | None. |
| `get` | `esc_attr()` of the joined string. | Host `escAttr()` when a host is bound, otherwise `htmlspecialchars`. |

## InlineStyleFactory

| | `Sleak\Support\InlineStyleFactory` | `Parity\Support\InlineStyleFactory` |
|--|------------------------------------|-------------------------------------|
| Final | No | Yes |
| Storage | List of `{prop, value}` pairs. Duplicate properties are kept. | Map of property to value. A later `add` replaces the property. |
| `add` | Untyped. Skips `''`. Does not return `$this`. | Typed `string`. Returns `$this`. |
| `get` | `prop: value;` joined with spaces. `background-image` is `background-image:url(value);`. `null` before the first add. | `prop: value` joined with `; `, no trailing semicolon, no `url()` special case. `''` when empty. |
| `isset` | Whether a property has been stored. | None. |
| `toArray` | None. | The property map. |

## Recommendation

Leave both sets in place for 3.3. Theme call sites use `Sleak\Support`. Parity's renderer uses `Parity\Support`, including class strategies and the host escaper.

After the remaining Acorn components use `compose()`, the theme no longer needs its own attribute, class, and style builders for those components. At that point, delete the Sleak factories that Parity covers and keep `Slug` and `General` here. Do not make Parity depend on this package to get there: Parity's factories are typed, final, and tied to `ClassStrategy` and `Host`.
