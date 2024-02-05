What is Zigar?
--------------

Zigar is a toolkit for using Zig in JavaScript projects on different platforms, from web browsers to Node.js, NW.js and Electron. It consists of a runtime for accessing Zig data structures, adapters that perform call marshalling, and a module managing the compilation process.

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
 
[What can Zigar Do?](What-can-Zigar-do%3F)