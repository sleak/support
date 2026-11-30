# Overlap with Parity

Parity ships its own factories in `Sleak\Parity\Support`. The theme calls the factories in this package. The two sets are not interchangeable.

## AttributeFactory

| | `Sleak\Support\AttributeFactory` | `Sleak\Parity\Support\AttributeFactory` |
|--|----------------------------------|-----------------------------------|
| Final | No | Yes |
| `add` | Untyped. Skips when the name or value is `''`. Replaces an existing name. JSON-encodes arrays and objects. | Typed. Rejects names that fail `isValidName()`. Allows an empty value. JSON-encodes arrays and objects. |
| `data` | Prefixes `data-` and stores the value. | None. |
| `remove` | Untyped, default `false`. Rebuilds the string. | Typed. Unsets the name. |
| `get` | Sorted `name="value"` string. `true` is a bare name. `false` is an empty token. `null` before the first add. | None. Callers read `toArray()`. |
| `toArray` | Current map. | Current map. |
| `isValidName` | None. Any non-empty name is stored, including `not a name`. | Static. `/^[a-zA-Z_:][\w:.-]*$/`. |

## ClassFactory

| | `Sleak\Support\ClassFactory` | `Sleak\Parity\Support\ClassFactory` |
|--|------------------------------|-------------------------------|
| Final | No | Yes |
| Construction | No arguments. | Optional `ClassStrategy` and `Host`. |
| Strategy | None. Names are joined in insertion order. | `TailwindClassStrategy` or `PassthroughClassStrategy`, from the constructor or `config('parity.classes.strategy')`. `join()` runs the strategy's `merge()`. |
| `add` / `apply` | Split on spaces, skip empties and duplicates. `apply` returns `$this`. | Split on spaces. Duplicates are left for the strategy to merge. `apply` returns `$this`. |
| `remove` | Exact match. Returns bool. Rejoins immediately. | Exact match. Returns bool. Marks the list dirty. |
| `unapply` | `remove` that returns `$this`. | None. |
| `get` | Joined string, not escaped. | Host `escAttr()` when a host is bound, otherwise `htmlspecialchars`. |

## InlineStyleFactory

| | `Sleak\Support\InlineStyleFactory` | `Sleak\Parity\Support\InlineStyleFactory` |
|--|------------------------------------|-------------------------------------|
| Final | No | Yes |
| Storage | List of `{prop, value}` pairs. Duplicate properties are kept. | Map of property to value. A later `add` replaces the property. |
| `add` | Untyped. Skips `''`. Does not return `$this`. | Typed `string`. Returns `$this`. |
| `get` | `prop: value;` joined with spaces. `background-image` is `background-image:url(value);`. `null` before the first add. | `prop: value` joined with `; `, no trailing semicolon, no `url()` special case. `''` when empty. |
| `isset` | Whether a property has been stored. | None. |
| `toArray` | None. | The property map. |

## Recommendation

Theme call sites use `Sleak\Support`. Parity's renderer uses `Sleak\Parity\Support`, including class strategies and the host escaper. Parity's factories are typed, final, and tied to `ClassStrategy` and `Host`. Do not make Parity depend on this package.
