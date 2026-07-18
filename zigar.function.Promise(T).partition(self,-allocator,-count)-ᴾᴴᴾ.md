[JavaScript](zigar.function.Promise(T).partition(self,-allocator,-count)) | PHP

---
Create a new promise that is fulfilled only after its `resolve()` method has been called a number 
of times. In effect, this function splits a promise into multiple parts. 

An error would cause immediate rejection.

Memory allocated for the promise's storage is freed when it's resolved.

**Usage:**

```zig
const std = @import("std");
const zigar = @import("zigar");

const Error = error{ SaltInCoffee, CannotLoseWeight };
const Promise = zigar.function.Promise(Error!usize);
var gpa = std.heap.DebugAllocator(.{}).init;
const allocator = gpa.allocator();

pub fn get1(promise: Promise) !void {
    const multipart_promise = try promise.partition(allocator, 10);
    for (0..10) |i| {
        multipart_promise.resolve(i);
    }
}

pub fn get2(promise: Promise) !void {
    const multipart_promise = try promise.partition(allocator, 10);
    for (0..10) |i| {
        multipart_promise.resolve(switch (i) {
            3 => error.SaltInCoffee,
            5 => error.CannotLoseWeight,
            else => i,
        });
    }
}
```
```php
<?php

$m = zigar_use(__DIR__ . '/promise-example-9.zig');

$result1 = $m->get1();
echo "$result1\n";
try {
    $m->get2();
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
```
```
9
Salt in coffee
```

**Arguments:**

* `self`: `@This()`
* `allocator`: `std.mem.Allocator`  
  Allocator used to obtain and free memory for the new promise object.
* `count`: `usize`  
  The number of times the new promise object's `resolve()` method needs to be called before the 
  original promise is fulfilled.

**Return value:**

* `error{OutOfMemory}|Promise(T)`

---
[Promise(T)](zigar.function.Promise(T)-ᴾᴴᴾ)