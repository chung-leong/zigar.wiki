JavaScript | ~~PHP~~

---
Return a promise that resolves when WebAssembly code finishes compiling and all Zig functions can be 
called synchronously.

```zig
const std = @import("std");

pub fn hello() void {
    std.debug.print("hello\n", .{});
}
```
```js
import { __zigar, hello } from './special-exports-example-1.zig';
const { init } = __zigar;
await init();
hello();
```
```
hello
```

Use of this function is only necessary when [topLevelAwait](Option-‣-topLevelAwait) is 
`false`. For node-zigar, this function is useless. It returns a promise that resolves immediately.

---
[Special exports: __zigar](Special-exports-__zigar)
