In Zig, `comptime_int` is type of for integer literals.

```zig
pub const width = 4;
```

In the above statement, `4` is `comptime_int`. Because no type is specified for `width`, it gets the type from right side so it too is `comptime_int`.

Comptime integers are represented as either `number` or `bigint` in JavaScript depending on whether their values can fit within a 32-bit integer. This arrangement can become problematic in situations where constants from Zig interact with each others since we cannot mix `number` and `bigint`.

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

The solution is to provide a specific type:

```zig
pub const base: usize = 0x0000_FFFF_FFFF_FFFF;
pub const offset: usize = 16;
```
