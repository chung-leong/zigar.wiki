[JavaScript](__zigar.abandon()) | PHP
---
Import functions and constants into PHP's global namespace. 

You can also use the top-level-function [zigar_import()](zigar_import([cb])) to accomplish the same
task.

Use [__zigar‐>unimport()](__zigar‐>unimport()-ᴾᴴᴾ) to remove the imported symbols. Doing allows the
module to be garbage-collected.

**Usage:**

```zig
const std = @import("std");

pub fn hello() void {
    return std.debug.print("Hello world\n", .{});
}
```
```php
<?php

$m = zigar_use(__DIR__ . '/unimport-example-1.zig');
$m->__zigar->import(function($name, $type) {
    echo "$name = $type\n";
    return "duck_$name";
});

duck_hello();
$m->__zigar->unimport();
duck_hello();
```
```
hello = function
Hello world
PHP Fatal error:  Uncaught Error: Call to undefined function duck_hello() in /home/rwiggum/examples/unimport-example-1.php:11
Stack trace:
#0 {main}
  thrown in /home/rwiggum/examples/unimport-example-1.php on line 11

```

---
[Special exports: __zigar](Special-exports-__zigar-ᴾᴴᴾ) | [unimport()](__zigar‐>unimport()-ᴾᴴᴾ)
