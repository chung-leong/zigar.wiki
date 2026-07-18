JavaScript | [PHP](Meta-type-‣-isArgumentClampedArray(T,-arg_index)-ᴾᴴᴾ)

---
Determine whether an argument to a callback function should be a `U8ClampedArray`.

**Usage:**

```zig
const std = @import("std");

const Callback = fn ([]const u8) void;
pub fn call(cb: *const Callback) void {
    cb("hello");
}

pub const @"meta(zigar)" = struct {
    pub fn isArgumentClampedArray(comptime T: type, comptime arg_index: usize) bool {
        return T == Callback and arg_index == 0;
    }
};
```
```js
import { call } from './meta-type-clamped-array-example-3.zig';

call(arg => console.log(arg));
```
```
Uint8ClampedArray(5) [ 104, 101, 108, 108, 111 ]
```

**Arguments:**

* `T` - Callback function type
* `arg_index` - Index of argument in question

---
[Meta types](Meta-types) | [Clamped array](Meta-type-‣-Clamped-array)
