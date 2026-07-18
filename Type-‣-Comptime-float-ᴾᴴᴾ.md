[JavaScript](Type-‣-Comptime-float) | PHP

---
In the Zig language, **comptime float** is the type used for numeric literals with decimal places. 
In PHP, it's represented as `double` like all float types. Floating pointer numbers with 
greater precision than `f64` will experience precision loss.

```zig
const std = @import("std");

pub const pi = std.math.pi;

pub fn printPi() void {
    std.debug.print("{d}\n", .{pi});
}
```
```php
<?php

$m = zigar_use(__DIR__ . '/comptime-float-example-1.zig');

echo $m->pi, "\n";
$m->printPi();
```
```
3.141592653589793
3.1415926535897932384626433832795028
```

---
[Types](Types-ᴾᴴᴾ) | [Comptime int](Type-‣-Comptime-int-ᴾᴴᴾ)
