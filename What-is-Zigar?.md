What is Zigar?
--------------

Zigar is a toolkit for running Zig code written in JavaScript environment. It lets you use Zig in
web apps, server-side apps, and desktop apps. It consists of a runtime for accessing Zig data 
structures, adapters that perform call marshalling, and a module managing the compilation process.

Hello world using Zigar:
```zig
const std = @import("std");

pub fn hello() void {
    std.debug.print("Hello world!", .{});
}
```
```js
import { hello } from './hello.zig';

hello();
```

--- 
[What can I do with Zigar?](What-can-I-do-with-Zigar%3F)