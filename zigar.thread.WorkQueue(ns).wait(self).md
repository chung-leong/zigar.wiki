Wait until all threads have started and called `ns.onThreadStart()` (if present). Return any error 
encountered by any of the threads.

**Arguments:**

* `self`: [`@This()`](zigar.thread.WorkQueue(ns))

**Return value:**

[`ThreadStartError!void`](zigar.thread.WorkQueue(ns).ThreadStartError.md)

