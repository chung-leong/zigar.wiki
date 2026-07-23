[JavaScript](__zigar.abandon()) | PHP

---
Import functions and constants into PHP's global namespace, using results from a callback function
as their names.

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
```

If no callback is given, then the symbols are imported as they're named in the Zig source file:

```php
<?php

$m = zigar_use(__DIR__ . '/import-example-1.zig');
$m->__zigar->import();

hello();
```
```
Hello world
```

If the callback returns `null` or `false`, the symbol is omitted:

```php
<?php

$m = zigar_use(__DIR__ . '/import-example-1.zig');
$m->__zigar->import(function ($name, $type) {
    if ($type === 'class') return null;
    return $name;
});

$obj = new Point(x: 1, y: 0);
```
```
PHP Fatal error:  Uncaught Error: Class "Point" not found in /home/rwiggum/examples/import-example-1c.php:9
```

The function does not check whether strings returned by the callback are proper identifiers in PHP:

```php
<?php

$m = zigar_use(__DIR__ . '/import-example-1.zig');
$m->__zigar->import(function ($name, $type) {
    return ($type === 'function') ? '¯\_(ツ)_/¯' : $name;
});

'¯\_(ツ)_/¯'();
```
```
Hello world
```

You can use the top-level-function [zigar_import()](zigar_import([cb])) to accomplish the same 
task.

Use [__zigar‐>unimport()](__zigar‐>unimport()-ᴾᴴᴾ) to remove the imported symbols. Doing allows the
module to be garbage-collected.

---
[Special exports: __zigar](Special-exports-__zigar-ᴾᴴᴾ) | [unimport()](__zigar‐>unimport()-ᴾᴴᴾ)
