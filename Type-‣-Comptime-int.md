JavaScript | [PHP](Type-‣-Comptime-int-ᴾᴴᴾ)

---
**Comptime int** is the type for integer literals in the Zig language.

```zig
pub const width = 4;
```

In the above statement, `4` is `comptime_int`. Because `width` doesn't have a type specifier, it gets the type from right side. Hence it too is `comptime_int`.

Comptime integers are represented as either `number` or `bigint` depending on whether their values can fit within a 32-bit integer. This arrangement can be problematic in situations where constants from Zig interact with each others, since JavaScript does not allow the mixing of `number` and `bigint`.

```zig
pub const base = 0x0000_FFFF_FFFF_FFFF;
pub const offset = 16;
```
```js
import { base, offset } from './comptime-int-example-1.zig';

try {
    const address = base + offset;
} catch (err) {
    console.log(err.message);
}
```
```
Cannot mix BigInt and other types, use explicit conversions
```

The solution is to provide a specific type in such situations:

```zig
pub const base: usize = 0x0000_FFFF_FFFF_FFFF;
pub const offset: usize = 16;
```

---
[Types](Types) | [Comptime float](Type-‣-Comptime-float)
