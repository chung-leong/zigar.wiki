[JavaScript](zigar.function.GeneratorArgOf(function)) | PHP

---
Return the first [generator type](Interface-struct-‣-Generator-ᴾᴴᴾ) in the argument list of 
`function`.

**Example:**

```zig
const std = @import("std");
const zigar = @import("zigar");

fn world(generator: zigar.function.Generator(?bool, false)) void {
    generator.end();
}

comptime {
    std.debug.assert(zigar.function.GeneratorArgOf(world) == zigar.function.Generator(?bool, false));
}
```

**Arguments:**

* `function`: `anytype`  
  A function or a function type. 

**Return value:**

`Generator(T, allocating)`

---
[Generator(T, allocating)](zigar.function.Generator(T,-allocating)-ᴾᴴᴾ) | 
[GeneratorOf(function)](zigar.function.GeneratorOf(function)-ᴾᴴᴾ)
