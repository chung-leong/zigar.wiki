JavaScript | [PHP](Meta-type-‣-isArgumentString(T,-arg_index)-ᴾᴴᴾ)

---
Determine whether an argument to a callback function should be a text string.

**Usage:**

```zig
const std = @import("std");

const Callback = fn ([]const u8) void;
pub fn call(cb: *const Callback) void {
    cb("hello");
}

pub const @"meta(zigar)" = struct {
    pub fn isArgumentString(comptime T: type, comptime arg_index: usize) bool {
        return T == Callback and arg_index == 0;
    }
};
```
```js
import { call } from './meta-type-string-example-3.zig';

call(arg => console.log(arg));
```
```
hello
```

**Arguments:**

* `T` - Callback function type
* `arg_index` - Index of argument in question

---
[Meta types](Meta-types) | [Text string](Meta-type-‣-Text-string)
