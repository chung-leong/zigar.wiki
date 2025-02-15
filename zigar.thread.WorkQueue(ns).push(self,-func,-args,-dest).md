**Arguments:**

* `self`: [`@This()`](zigar.thread.WorkQueue(ns))
* comptime `func`:  `anytype`
* `args`: `std.meta.ArgsTuple(@TypeOf(func))`
* `dest`: [`?PromiseOf(func)`](zigar.function.PromiseOf(function).md) or 
  [`?GeneratorOf(func)`](zigar.function.GeneratorOf(function).md)
