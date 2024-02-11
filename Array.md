In Zig, arrays can contain only a single type of values. Their lengths are fixed at compile time.

```zig
const std = @import("std");

pub fn print4(values: i32) void {
    std.debug.print("{d}\n", .{values});
}
```
```js
import { print4 } from './array-example-1.zig';

print4([ 123, 234, 345, 456 ]);
```
```
123, 234, 345, 456
```

Array objects support bracket operator and [iterator](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide/Iterators_and_Generators).

