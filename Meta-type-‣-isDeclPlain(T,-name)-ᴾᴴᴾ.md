[JavaScript](Meta-type-‣-isDeclPlain(T,-name)) | PHP

---
Determine whether a decl should be a plain JavaScript object.

**Usage:**

```zig
const std = @import("std");

pub const declaration: []const u8 = "hello";

const module = @This();
pub const @"meta(zigar)" = struct {
    pub fn isDeclPlain(comptime T: type, comptime name: std.meta.DeclEnum(T)) bool {
        return T == module and name == .declaration;
    }
};
```
```php
<?php

$m = zigar_use(__DIR__ . '/meta-type-plain-example-1.zig');

print_r($m->declaration);
```
```
Array
(
    [0] => 104
    [1] => 101
    [2] => 108
    [3] => 108
    [4] => 111
)
```

**Arguments:**

* `T`: `type` - Namespace containing the decl
* `name`: `std.meta.DeclEnum(T)`:  - Name of the decl represented by an enum

---
[Meta types](Meta-types-ᴾᴴᴾ) | [Plain object](Meta-type-‣-Plain-object-ᴾᴴᴾ)
