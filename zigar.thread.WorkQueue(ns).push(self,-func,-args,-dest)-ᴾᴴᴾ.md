[JavaScript](zigar.thread.WorkQueue(ns).push(self,-func,-args,-dest)) | PHP

---
Push a work item onto the queue to be be worked on by the first available worker thread.

If the work queue has not yet been initialized, it'll be initialized with a single thread
and its allocator set to either 
[std.heap.c_allocator](https://ziglang.org/documentation/0.15.2/std/#std.heap.c_allocator) or 
[std.heap.wasm_allocator](https://ziglang.org/documentation/0.15.2/std/#std.heap.wasm_allocator).

You usually don't need to use this function. You can use 
[promisify()](zigar.thread.WorkQueue(ns).promisify(self,-func)-ᴾᴴᴾ) to more easily define new 
functions that performs the push operations.

**Usage**

```zig
const std = @import("std");
const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(thread_ns) = .{};
var gpa = std.heap.DebugAllocator(.{}).init;
const allocator = gpa.allocator();

pub fn shutdown(promise: zigar.function.Promise(void)) void {
    work_queue.deinitAsync(promise);
}

pub fn getOneNumber(promise: zigar.function.PromiseOf(thread_ns.getOneNumber)) !void {
    try work_queue.push(thread_ns.getOneNumber, .{}, promise);
}

pub fn getMultipleNumbers(generator: zigar.function.GeneratorOf(thread_ns.getMultipleNumbers)) !void {
    try work_queue.push(thread_ns.getMultipleNumbers, .{}, generator);
}

const thread_ns = struct {
    pub fn getOneNumber() i32 {
        return 1234;
    }

    pub fn getMultipleNumbers() NumberIterator {
        return NumberIterator{ .current = 7, .last = 10 };
    }

    const NumberIterator = struct {
        current: i32,
        last: i32,

        pub fn next(self: *@This()) ?i32 {
            if (self.current <= self.last) {
                defer self.current += 1;
                return self.current;
            } else return null;
        }
    };
};
```
```php
<?php

$m = zigar_use(__DIR__ . '/work-queue-example-6.zig');

try {
    $number = $m->getOneNumber();
    echo "One number: $number\n";
    echo "Multiple numbers:\n";
    foreach ($m->getMultipleNumbers() as $number) {
        echo "$number\n";
    }
} finally {
    $m->shutdown();
}
```
```
One number: 1234
Multiple numbers:
7
8
9
10
```

**Arguments:**

* `self`: `@This()`
* comptime `func`:  `anytype`  
  A public function in `ns`.
* `args`: `std.meta.ArgsTuple(@TypeOf(func))`
  Tuple holding arguments for `func`.
* `dest`: `?PromiseOf(func)` or `?GeneratorOf(func)`
  Optional `Promise` or `Generator` struct depending on whether `func` returns an iterator.

**Return value:**

`error{OutOfMemory}!void`

---
[WorkQueue(ns)](zigar.thread.WorkQueue(ns)-ᴾᴴᴾ) |
[PromiseOf(function)](zigar.function.PromiseOf(function)-ᴾᴴᴾ) |
[GeneratorOf(function)](zigar.function.GeneratorOf(function)-ᴾᴴᴾ) |
[Iterator](Interface-struct-‣-Iterator-ᴾᴴᴾ)
