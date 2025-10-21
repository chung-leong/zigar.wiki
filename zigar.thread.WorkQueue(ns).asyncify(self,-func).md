Define a function that call the given function in a worker thread. On the JavaScript side, the 
resulting function will return either a 
[Promise](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Promise)
or an 
[AsyncGenerator](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/AsyncGenerator)
depending whether the original function returns an iterator or not.

`func` must be a public function in the namespace used to define the work queue type.

**Usage**

```zig
const std = @import("std");

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(ns) = .{};
var gpa = std.heap.GeneralPurposeAllocator(.{}){};
const allocator = gpa.allocator();

pub fn startup() !void {
    try work_queue.init(.{
        .allocator = allocator,
        .n_jobs = 1,
    });
}

pub fn shutdown(promise: zigar.function.Promise(void)) void {
    return work_queue.deinitAsync(promise);
}

pub const sequence = work_queue.asyncify(ns.sequence);

const ns = struct {
    const Iterator = struct {
        current: usize = 0,
        total: usize,

        pub fn next(self: *@This()) ?usize {
            if (self.current >= self.total) return null;
            std.Thread.sleep(100 * 1000000); // pause for 100us
            self.current += 1;
            return self.current;
        }
    };

    pub fn sequence(len: usize) Iterator {
        return .{ .total = len };
    }
};
```
```js
import { sequence, shutdown, startup } from './work-queue-example-8.zig';

startup();
try {
    for await (const number of sequence(7)) {
        // stderr is unbuffered so text appear immediately
        process.stderr.write(`${number}\n`);
    }
} finally {
    await shutdown();
}
```

**Arguments:**

* `self`: `@This()`
* `func`: `anytype`  
  Must be a function.
 

**Return value:**

`Asyncified(@TypeOf(func))`

---
[WorkQueue(ns)](zigar.thread.WorkQueue(ns)) |
[Asyncified(T)](zigar.thread.WorkQueue(ns).Asyncified(T))
