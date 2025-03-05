Return `true` if module has been unloaded from memory; `false` otherwise.

```zig
const std = @import("std");

pub fn hello() void {
    std.debug.print("hello\n", .{});
}
```
```js
import { __zigar } from './special-exports-example-1.zig';
const { abandon, released } = __zigar;

abandon();
// force garbage collection to occur (need --expose-gc)
gc();   
// give V8 a chance to invoke object finalizers
await new Promise(r => setTimeout(r, 0));
console.log(released());
```
