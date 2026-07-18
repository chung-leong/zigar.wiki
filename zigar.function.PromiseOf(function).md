JavaScript | [PHP](zigar.function.PromiseOf(function)-ᴾᴴᴾ)

---
Define a [promise type](Interface-struct-‣-Promise) with the return value type of `function` as the
payload. 

**Example:**

```zig
const std = @import("std");
const zigar = @import("zigar");

fn hello() anyerror!i32 {
    return 1234;
}

comptime {
    std.debug.assert(zigar.function.PromiseOf(hello) == zigar.function.Promise(anyerror!i32));
}
```

**Arguments:**

* `function`: `anytype`  
   A function or a function type.

**Return value:**

* `Promise(T)`

---
[Promise(T)](zigar.function.Promise(T)) |
[PromiseArgOf(function)](zigar.function.PromiseArgOf(function))
