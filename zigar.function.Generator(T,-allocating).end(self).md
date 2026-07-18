JavaScript | [PHP](zigar.function.Generator(T,-allocating).end(self)-ᴾᴴᴾ)

---
Indicate the end of content generation by calling 
[yield()](zigar.function.Generator(T,-allocating).yield(self,-value)) with `null`.

**Usage:**

```zig
const std = @import("std");
const zigar = @import("zigar");

const Generator = zigar.function.Generator(?error{OutOfMemory}![]u8, true);

pub fn start() !void {
    try zigar.thread.use();
}

pub fn stop() void {
    zigar.thread.end();
}

pub fn getStrings(generator: Generator) !void {
    const thread = try std.Thread.spawn(.{}, generateStrings, .{generator});
    thread.detach();
}

fn generateStrings(generator: Generator) void {
    const a = generator.allocator;
    for (0..10) |i| {
        if (!generator.yield(std.fmt.allocPrint(a, "string {d}", .{i}))) break;
    } else generator.end();
}
```
```js
import { getStrings, start, stop } from './generator-example-1.zig';

try {
    start();
    for await (const s of getStrings()) {
        console.log(s.string);
        await new Promise(r => setTimeout(r, 100));
    }
} finally {
    stop();
}
```
```
```
string 0
string 1
string 2
string 3
string 4
string 5
string 6
string 7
string 8
string 9
```

**Arguments:**

* `self`: `@This()`

**Return value:**

`void`

---
[Generator(T, allocating)](zigar.function.Generator(T,-allocating))
