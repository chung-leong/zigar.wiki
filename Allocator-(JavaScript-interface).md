[`std.mem.Allocator`](https://ziglang.org/documentation/0.14.1/std/#std.mem.Allocator)'s functions 
are not available in JavaScript. You have to use the following instead:

* [`alloc(len, align)`](Allocator.alloc(len\[,-align-=-1\]))
* [`free(arg)`](Allocator.free(arg))
* [`dupe(arg)`](Allocator.dupe(arg))
