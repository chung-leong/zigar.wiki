Shutdown the work queue, terminating worker threads and freeing memory used.

This function does not wait for the process to complete, since freezing the main thread could lead 
to deadlock. Use [deinitAsync()](zigar.thread.WorkQueue(ns).deinit(self)) if you need to know when
shutdown is complete.

**Usage**

```zig
const std = @import("std");
const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(ns) = .{};
var gpa = std.heap.GeneralPurposeAllocator(.{}){};
const allocator = gpa.allocator();

pub fn startup(num_threads: usize) !void {
    try work_queue.init(.{
        .allocator = allocator,
        .n_jobs = num_threads,
        .thread_start_params = .{ allocator, 1234, "Rats live on no evil star" },
        .thread_end_params = .{allocator},
    });
}

pub fn shutdown() !void {
    work_queue.deinit();
}

pub fn print(promise: zigar.function.PromiseOf(ns.print)) !void {
    try work_queue.push(ns.print, .{}, promise);
}

const ns = struct {
    threadlocal var text: []const u8 = undefined;

    pub fn onThreadStart(a: std.mem.Allocator, number: i32, string: []const u8) !void {
        text = try std.fmt.allocPrint(a, "number = {d}, string = {s}", .{ number, string });
    }

    pub fn onThreadEnd(a: std.mem.Allocator) void {
        a.free(text);
    }

    pub fn print() void {
        std.debug.print("{s}\n", .{text});
    }
};
```
```js
import { print, startup, shutdown } from './work-queue-example-2.zig';

startup(4);
await print();
shutdown();
```
```
number = 1234, string = Rats live on no evil star
```

**Arguments:**

* `self`: [`@This()`](zigar.thread.WorkQueue(ns))

**Return value:**

* `void` 
