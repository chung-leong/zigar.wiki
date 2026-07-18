JavaScript | [PHP](zigar.function.PromiseArgOf(function)-ᴾᴴᴾ)

---
Return the first [promise type](Interface-struct-‣-Promise-ᴾᴴᴾ) in the argument list of `function`.

**Example:**

```zig
const std = @import("std");
const zigar = @import("zigar");

fn world(promise: zigar.function.Promise(bool)) void {
    promise.resolve(true);
}

comptime {
    std.debug.assert(zigar.function.PromiseArgOf(world) == zigar.function.Promise(bool));
}
```

**Arguments:**

* `function`: `anytype`  
   A function or a function type.

**Return value:**

* `Promise(T)`

---
[Promise(T)](zigar.function.Promise(T)-ᴾᴴᴾ) |
[PromiseArgOf(function)](zigar.function.PromiseArgOf(function)-ᴾᴴᴾ)
