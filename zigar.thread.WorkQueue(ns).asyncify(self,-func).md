JavaScript | [PHP](zigar.thread.WorkQueue(ns).asyncify(self,-func)-ᴾᴴᴾ)

---
Define a function that call the given function in a worker thread. On the JavaScript side, the 
resulting function will return either a 
[Promise](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Promise)
or an 
[AsyncGenerator](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/AsyncGenerator)
depending whether the original function returns an iterator or not.

**Usage**

```zig
const std = @import("std");

const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(ns) = .{};

pub const shutdown = work_queue.promisify(.shutdown);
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
  A public function in the namespace used to define the work queue type.

**Return value:**

`Asyncified(@TypeOf(func))`

---
[WorkQueue(ns)](zigar.thread.WorkQueue(ns)) |
[Asyncified(T)](zigar.thread.WorkQueue(ns).Asyncified(T))
