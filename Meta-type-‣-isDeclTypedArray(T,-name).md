JavaScript | [PHP](Meta-type-‣-isDeclTypedArray(T,-name)-ᴾᴴᴾ)

---
Determine whether a decl should be a typed array.

**Usage:**

```zig
const std = @import("std");

pub const declaration: []const u8 = "hello";

const module = @This();
pub const @"meta(zigar)" = struct {
    pub fn isDeclTypedArray(comptime T: type, comptime name: std.meta.DeclEnum(T)) bool {
        return T == module and name == .declaration;
    }
};
```
```js
import { declaration } from './meta-type-typed-array-example-1.zig';

console.log(declaration);
```
```
Uint8Array(5) [ 104, 101, 108, 108, 111 ]
```

**Arguments:**

* `T`: `type` - Namespace containing the decl
* `name`: `std.meta.DeclEnum(T)`:  - Name of the decl represented by an enum

---
[Meta types](Meta-types) | [Typed array](Meta-type-‣-Typed-array)
