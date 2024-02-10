In Zig, a function returns `void` when it has no useful information to return. `void` is a 0-byte type (akin to an empty `struct`). It's represented as `undefined` in JavaScript.

```zig
const std = @import("std");

pub fn hello() void {
    std.debug.print("Hello world!\n", .{});
}
```
```js
import { hello } from './void-example-1.zig';

console.log(hello());
```
```
Hello world!
undefined
```