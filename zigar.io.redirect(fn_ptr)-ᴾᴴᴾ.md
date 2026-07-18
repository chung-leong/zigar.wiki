[JavaScript](zigar.io.redirect(fn_ptr)) | PHP

---
Apply IO redirection to the dynamically linked library that contains the function referenced by
`fn_ptr`. 

**Usage:**

```zig
const std = @import("std");

const zigar = @import("zigar");

pub fn call(path: []const u8, fn_name: [:0]const u8) !void {
    var lib = try std.DynLib.open(path);
    defer lib.close();
    const fn_ptr = lib.lookup(*const fn () void, fn_name) orelse return error.UnableToFindFunction;
    try zigar.io.redirect(fn_ptr);
    fn_ptr();
}
```
```zig
// source code for dynamically linked library
const std = @import("std");

export fn print() void {
    std.debug.print("Hello world\n", .{});
}
```
```php
<?php

$m = zigar_use(__DIR__ . '/io-redirection-example-1.zig');
$zigar = $m->__zigar;

switch (PHP_OS_FAMILY) {
  case 'Windows': $ext = 'dll'; break;
  case 'Darwin': $ext = 'dylib'; break;
  default: $ext = 'so'; break;
}

$path = __DIR__ . "/lib/print.${ext}";
ob_start();
$m->call($path, 'print');
$captured = ob_get_clean();
debug_zval_dump($captured);
```
```
string(12) "Hello world
" refcount(2)
```

**Note:**

The Zig module should be the only code using the library in question. Do not redirect libraries 
used by PHP itself or other extensions. 

The above example would not work on Linux on ARM if the dynamically linked library does not use
libc. Redirection of direct system calls relies on 
[syscall user dispatch](https://docs.kernel.org/admin-guide/syscall-user-dispatch.html), a kernel 
feature excluse to x86.
