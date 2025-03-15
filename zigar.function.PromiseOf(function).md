Define a [promise type](Promise) compatible with `function`. If the function has an argument that 
is a `Promise`, that particular promise type is returned. Otherwise a promise of the its return 
value is returned.

**Example:**

```zig
const std = @import("std");
const zigar = @import("zigar");

fn test1() anyerror!i32 {
    return 1234;
}

fn test2(promise: zigar.function.Promise(bool)) void {
    promise.resolve(true);
}

comptime {
    std.debug.assert(zigar.function.PromiseOf(test1) == zigar.function.Promise(anyerror!i32));
    std.debug.assert(zigar.function.PromiseOf(test2) == zigar.function.Promise(bool));
}
```

**Arguments:**

* `function`: `anytype`  
   A function or a function type. The return value is going to be the promise's payload.

**Return value:**

* `Promise(T)`

---
[`Promise`](zigar.function.Promise(T))