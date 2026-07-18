JavaScript | [PHP](Meta-type-‣-isFieldClampedArray(T,-name)-ᴾᴴᴾ)

---
Determine whether a struct/union field should be a `U8ClampedArray`.

**Usage:**

```zig
const std = @import("std");

const Struct = struct {
    field: []const u8 = "hello",
};
pub const structure: Struct = .{};

pub const @"meta(zigar)" = struct {
    pub fn isFieldClampedArray(comptime T: type, comptime name: std.meta.FieldEnum(T)) bool {
        return T == Struct and name == .field;
    }
};
```
```js
import { structure } from './meta-type-clamped-array-example-2.zig';

console.log(structure.field);
```
```
Uint8ClampedArray(5) [ 104, 101, 108, 108, 111 ]
```

**Arguments:**

* `T` - Struct/union type in question
* `name` - Name of the field represented by an enum

---
[Meta types](Meta-types) | [Clamped array](Meta-type-‣-Clamped-array)
