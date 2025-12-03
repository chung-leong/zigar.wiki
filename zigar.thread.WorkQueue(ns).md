Define a work queue for running functions in multiple worker threads. It accepts a namespace (a 
`struct`, `union`, `enum` or `opaque`) as an argument. Public functions within that namespace 
can then be invoked asynchronously with the help of
[push()](zigar.thread.WorkQueue(ns).push(self,-func,-args,-dest)).

Functions by the name of `onThreadStart` and `onThreadEnd`, if contained in `ns`, will run at the 
start and end of each thread. Arguments to these functions are provided through the `options` 
object given to [init()](zigar.thread.WorkQueue(ns).init(self,-options)). Their return values 
must be `void`. `onThreadStart` can return an error as well. 

During the queue initialization, [zigar.thread.use()](zigar.thread.use()) is called. During 
shutdown, [zigar.thread.end()](zigar.thread.end()) is called when the last thread ends.

**Usage**

```zig
const std = @import("std");

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(worker) = .{};
var gpa = std.heap.GeneralPurposeAllocator(.{}){};
const allocator = gpa.allocator();

pub fn startup(num_threads: usize) !void {
    try work_queue.init(.{
        .allocator = allocator,
        .n_jobs = num_threads,
    });
}

pub fn shutdown(promise: zigar.function.Promise(void)) void {
    work_queue.deinitAsync(promise);
}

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
```js
import { hello, world, startup, shutdown } from './work-queue-example-1.zig';

startup(4);
await hello('Tony');
await world();
await shutdown();
```
```
Hello, Tony!
The world is yours!
```

**Arguments:**

* `ns`: `type`

**Constants:**

* [Options](zigar.thread.WorkQueue(ns).Options): `type`
* [ThreadEndParams](zigar.thread.WorkQueue(ns).ThreadEndParams): `type`
* [ThreadStartError](zigar.thread.WorkQueue(ns).ThreadStartError): `type`
* [ThreadStartParams](zigar.thread.WorkQueue(ns).ThreadStartParams): `type`

**Functions:**

* [Asyncified(T)](zigar.thread.WorkQueue(ns).Asyncified(T))
* [asyncify(self, func)](zigar.thread.WorkQueue(ns).asyncify(self,-func))
* [clear(self)](zigar.thread.WorkQueue(ns).clear(self))
* [deinitAsync(self, promise)](zigar.thread.WorkQueue(ns).deinitAsync(self,-promise))
* [init(self, options)](zigar.thread.WorkQueue(ns).init(self,-options))
* [Promisified(func)](zigar.thread.WorkQueue(ns).Promisified(func))
* [promisify(self, func)](zigar.thread.WorkQueue(ns).promisify(self,-func))
* [push(self, func, args, dest)](zigar.thread.WorkQueue(ns).push(self,-func,-args,-dest))
* [wait(self)](zigar.thread.WorkQueue(ns).wait(self))
* [waitAsync(self, promise)](zigar.thread.WorkQueue(ns).waitAsync(self,-promise))
