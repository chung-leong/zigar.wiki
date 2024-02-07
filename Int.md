In Zig, there are two varieties of integers: signed and unsigned. The former has the prefix `i` and is used when negative values are possible. The latter has the prefix `u` and used when used when only positive values are possible. Integers in Zig have arbitrary bit-width (up to 65535). Most of the time you would use the standard ones like `u8`, `i16`, `i32`, and `u64`.

Integers 32-bit or smaller are represented in JavaScript as `number`. Those larger than 32-bit are represented as `bigint`.

```zig
const std = @import("std");

pub print32(number: i32) void {
    std.debug,print("number = {d}\n", .{number});
}

pub print33(number: i33) void {
    std.debug,print("number = {d}\n", .{number});
}
```
```js
import { print32, print33 } from './int-example-1.zig';

print32(123);
try {
    print33(123);
} catch (err) {
    console.log(err.message);
}
print33(123n);
```
```
number = 123
TODO
number = 123
```