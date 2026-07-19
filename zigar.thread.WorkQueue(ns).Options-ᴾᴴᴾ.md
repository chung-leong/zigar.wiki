[JavaScript](zigar.thread.WorkQueue(ns).Options) | PHP

---
Struct containing options for `WorkQueue`.

**Struct fields:**

* `allocator`: `std.mem.Allocator`  
   Allocator for obtaining memory used to store work items. Defaults to
   [std.heap.c_allocator](https://ziglang.org/documentation/0.15.2/std/#std.heap.c_allocator) or
   [std.heap.wasm_allocator](https://ziglang.org/documentation/0.15.2/std/#std.heap.wasm_allocator).
* `n_jobs`: `usize`  
   Number of worker threads. Defaults to `1`.
* `stack_size`: `usize`  
   Size of thread stack in bytes. Defaults to `262144` (256K) for WASM and 
   [std.Thread.SpawnConfig.default_stack_size](https://ziglang.org/documentation/0.15.2/std/#std.Thread.SpawnConfig.default_stack_size) 
   (16MB) for other platforms.
* `thread_start_params`: `ThreadStartParams`  
   Argument tuple for `ns.onThreadStart()`. Default to `{}` when function is absent`.
* `thread_end_params`: `ThreadEndParams`  
   Argument tuple for `ns.onThreadEnd()`. Default to `{}` when function is absent`.

---
[WorkQueue(ns)](zigar.thread.WorkQueue(ns)-ᴾᴴᴾ) |
[ThreadStartParams](zigar.thread.WorkQueue(ns).ThreadStartParams-ᴾᴴᴾ) |
[ThreadEndParams](zigar.thread.WorkQueue(ns).ThreadStartParams-ᴾᴴᴾ)  