[JavaScript](zigar.thread.WorkQueue(ns)) | PHP

---
Define a work queue for running functions in multiple worker threads. It accepts a namespace (a 
`struct`, `union`, `enum` or `opaque`) as an argument. Public functions within that namespace 
can then be invoked asynchronously with the help of
[push()](zigar.thread.WorkQueue(ns).push(self,-func,-args,-dest)-ᴾᴴᴾ).

Functions by the name of `onThreadStart` and `onThreadEnd`, if contained in `ns`, will run at the 
start and end of each thread. Arguments to these functions are provided through the `options` 
object given to [init()](zigar.thread.WorkQueue(ns).init(self,-options)-ᴾᴴᴾ). Their return values
must be `void`. `onThreadStart` can return an error as well. 

During the queue initialization, [zigar.thread.use()](zigar.thread.use()-ᴾᴴᴾ) is called. During 
shutdown, [zigar.thread.end()](zigar.thread.end()-ᴾᴴᴾ) is called when the last thread ends.

**Usage**

```zig
const std = @import("std");

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(worker) = .{};

pub const startup = work_queue.promisify(.startup);
pub const shutdown = work_queue.promisify(.shutdown);
pub const hello = work_queue.promisify(worker.hello);
pub const world = work_queue.promisify(worker.world);

const worker = struct {
    pub fn hello(name: []const u8) void {
        std.debug.print("Hello, {s}!\n", .{name});
    }

    pub fn world() void {
        std.debug.print("The world is yours!\n", .{});
    }
};
```
```php
<?php

$m = zigar_use(__DIR__ . '/work-queue-example-1.zig');

$m->startup(4);
$m->hello('Tony');
$m->world();
$m->shutdown();
```
```
Hello, Tony!
The world is yours!
```

**Arguments:**

* `ns`: `type`

**Constants:**

* [Options](zigar.thread.WorkQueue(ns).Options-ᴾᴴᴾ): `type`
* [ThreadEndParams](zigar.thread.WorkQueue(ns).ThreadEndParams-ᴾᴴᴾ): `type`
* [ThreadStartError](zigar.thread.WorkQueue(ns).ThreadStartError-ᴾᴴᴾ): `type`
* [ThreadStartParams](zigar.thread.WorkQueue(ns).ThreadStartParams-ᴾᴴᴾ): `type`

**Functions:**

* [Asyncified(T)](zigar.thread.WorkQueue(ns).Asyncified(T)-ᴾᴴᴾ)
* [asyncify(self, func)](zigar.thread.WorkQueue(ns).asyncify(self,-func)-ᴾᴴᴾ)
* [clear(self)](zigar.thread.WorkQueue(ns).clear(self)-ᴾᴴᴾ)
* [deinitAsync(self, promise)](zigar.thread.WorkQueue(ns).deinitAsync(self,-promise)-ᴾᴴᴾ)
* [init(self, options)](zigar.thread.WorkQueue(ns).init(self,-options)-ᴾᴴᴾ)
* [Promisified(func)](zigar.thread.WorkQueue(ns).Promisified(func)-ᴾᴴᴾ)
* [promisify(self, func)](zigar.thread.WorkQueue(ns).promisify(self,-func)-ᴾᴴᴾ)
* [push(self, func, args, dest)](zigar.thread.WorkQueue(ns).push(self,-func,-args,-dest)-ᴾᴴᴾ)
* [wait(self)](zigar.thread.WorkQueue(ns).wait(self)-ᴾᴴᴾ)
* [waitAsync(self, promise)](zigar.thread.WorkQueue(ns).waitAsync(self,-promise)-ᴾᴴᴾ)
