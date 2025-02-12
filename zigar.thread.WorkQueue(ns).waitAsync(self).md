Resolve the given promise when all threads have started and called `ns.onThreadStart()` (if 
present). Reject the promise if any error is encountered any of the threads.

**Arguments:**

* `self`: [`@This()`](zigar.thread.WorkQueue(ns))
* `promise`: [`Promise`](zigar.function.Promise(T))`(`[`ThreadStartError!void`](zigar.thread.WorkQueue(ns).ThreadStartError.md)`)`

**Return value:**

`void`

