[JavaScript](zigar.thread.WorkQueue(ns).promisify(self,-func)) | PHP

---
Define a function that call the given function in a worker thread. On the JavaScript side, the 
resulting function will be `async`--i.e. it returns a 
[Promise](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Promise).

**Usage**

```zig
const std = @import("std");

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(worker) = .{};

pub const startup = work_queue.promisify(.startup);
pub const shutdown = work_queue.promisify(.shutdown);
pub const hello = work_queue.promisify(worker.hello);

const worker = struct {
    pub fn hello() void {
        std.Thread.sleep(500 * 1000000); // pause for half a second
        std.debug.print("Hello, world!", .{});
    }
};
```
```php
<?php

$m = zigar_use(__DIR__ . '/work-queue-example-7.zig');

$m->startup(1);
try {
    $m->hello();
} finally {
    $m->shutdown();
}
```
```
Hello, world!
```

**Arguments:**

* `self`: `@This()`
* `func`: `anytype`  
A public function in the namespace used to define the work queue type or an enum literal denoting 
one of the following control functions:
  * `.startup` - start up the work queue with the specified number of threads, obtaining memory from
either [std.heap.c_allocator](https://ziglang.org/documentation/0.16.0/std/#std.heap.c_allocator)
or 
[std.heap.wasm_allocator](https://ziglang.org/documentation/0.16.0/std/#std.heap.wasm_allocator).
  * `.shutdown` - shut down the work queue, returning when the 
  
**Return value:**

`Promisified(func)`

**Note:**

This function calls [asyncify()](zigar.thread.WorkQueue(ns).asyncify(self,-func)-ᴾᴴᴾ) and throws a
compilation error if the resulting function does not return a promise.

---
[WorkQueue(ns)](zigar.thread.WorkQueue(ns)-ᴾᴴᴾ) |
[Promisified(func)](zigar.thread.WorkQueue(ns).Promisified(func)-ᴾᴴᴾ)
