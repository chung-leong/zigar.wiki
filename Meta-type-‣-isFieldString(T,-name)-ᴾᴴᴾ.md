[JavaScript](Meta-type-‣-isFieldString(T,-name)) | PHP

---
Determine whether a struct/union field should be a text string.

**Usage:**

```zig
const std = @import("std");

const Struct = struct {
    field: []const u8 = "hello",
};
pub const structure: Struct = .{};

pub const @"meta(zigar)" = struct {
    pub fn isFieldString(comptime T: type, comptime name: std.meta.FieldEnum(T)) bool {
        return T == Struct and name == .field;
    }
};
```
```js
import { structure } from './meta-type-string-example-2.zig';

console.log(structure.field);
```
```
[ 104, 101, 108, 108, 111 ]
```

**Arguments:**

* `T` - Struct/union type in question
* `name` - Name of the field represented by an enum

---
[Meta types](Meta-types-ᴾᴴᴾ) | [Text string](Meta-type-‣-Text-string-ᴾᴴᴾ)
