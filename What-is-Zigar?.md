What is Zigar?
--------------

Zigar is a toolkit for running Zig code written in JavaScript environment. It let you use Zig in 
web apps, in server-side apps, and desktop apps (through Electron or NW.js). It consists of a 
runtime for accessing Zig data structures, adapters that perform call marshalling, and a module 
managing the compilation process.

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
[What can Zigar Do?](What-can-Zigar-do%3F)