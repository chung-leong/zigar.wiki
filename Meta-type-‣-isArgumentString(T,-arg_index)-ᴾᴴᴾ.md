[JavaScript](Meta-type-‣-isArgumentString(T,-arg_index)) | PHP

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
```php
<?php

$m = zigar_use(__DIR__ . '/meta-type-string-example-3.zig');

$m->call(function ($arg) {
    echo "$arg\n";
});

```
```
hello
```

**Arguments:**

* `T` - Callback function type
* `arg_index` - Index of argument in question

---
[Meta types](Meta-types-ᴾᴴᴾ) | [Text string](Meta-type-‣-Text-string-ᴾᴴᴾ)
