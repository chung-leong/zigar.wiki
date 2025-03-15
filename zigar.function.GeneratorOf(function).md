Define a [generator type](Generator) compatible with `function`. If the function has an argument 
that is a `Generator`, that Generator type is returned. Otherwise the return value must be an 
iterator or an error union of one. 

**Example:**
const std = @import("std");
const zigar = @import("zigar");

fn test1() error{InitFailed}!Iterator {
    return error.InitFailed;
}

const Iterator = struct {
    pub fn next(_: *@This()) error{NextFailed}!?i32 {
        return null;
    }
};

fn test2(generator: zigar.function.Generator(?bool)) void {
    generator.end();
}

comptime {
    std.debug.assert(zigar.function.GeneratorOf(test1) == zigar.function.Generator(error{ InitFailed, NextFailed }!?i32));
    std.debug.assert(zigar.function.GeneratorOf(test2) == zigar.function.Generator(?bool));
}

**Arguments:**

* `function: anytype`  
  A function or a function type. 

**Return value:**

`Generator(T)`

---
[`Generator`](zigar.function.Generator(T))
