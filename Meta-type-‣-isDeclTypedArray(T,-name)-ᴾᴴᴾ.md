[JavaScript](Meta-type-‣-isDeclTypedArray(T,-name)) | PHP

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
```php
<?php

$m = zigar_use(__DIR__ . '/meta-type-typed-array-example-1.zig');

print_r($m->declaration);
```
```
Uint8Array Object
(
    [[ITEMS]] => Array
        (
            [0] => 104
            [1] => 101
            [2] => 108
            [3] => 108
            [4] => 111
        )

    [buffer] => ArrayBuffer Object
        (
            [byteLength] => 5
            [detached] => 
            [readOnly] => 1
        )

    [byteLength] => 5
    [byteOffset] => 0
    [length] => 5
)
```

**Arguments:**

* `T`: `type` - Namespace containing the decl
* `name`: `std.meta.DeclEnum(T)`:  - Name of the decl represented by an enum

---
[Meta types](Meta-types-ᴾᴴᴾ) | [Typed array](Meta-type-‣-Typed-array-ᴾᴴᴾ)
