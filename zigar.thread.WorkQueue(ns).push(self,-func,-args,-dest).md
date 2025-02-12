**Arguments:**

* `self`: [`@This()`](zigar.thread.WorkQueue(ns))
* comptime `func`:  `anytype`
* `args`: `std.meta.ArgsTuple(@TypeOf(func))`
* `dest`: `?PromiseOf(func)` or `?GeneratorOf(func)`
