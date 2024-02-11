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

```zig
pub fn get4(offset: i32) [4]i32 {
    var values: [4]32;
    for (values, 0..) |*value_ptr, index| {
        value_ptr.* = index + offset;
    }
    return values;
}
```
```js
import { get4 } from './array-example-2.zig';

const array = get4(80);
console.log(array[3]);
for (const value of array) {
    console.log(value);
}
console.log([ ...array ]);
```
```
80
80
81
82
83
80, 81, 82, 83
```

Array objects also provide `get` and `set` methods. Accessing an array through them is more performant than using the `[]` operator.

```js
import { get4 } from './array-example-2.zig';

const array = get4(80);
for (const { get, set, length } = array, i = 0; i < length; i++) {
    console.log(get(i));
    set(i, i + 101);
}
console.log([ ...array ]);
```
```
80
81
82
83
101, 102, 103, 104
```