Set one of system objects:

* `env` - an object containing environment variables that override the ones provided by the OS
* `wasi` - a WASI interface object that provides base-level system call support (WebAssembly only)

```zig
const std = @import("std");

pub fn hello() void {
    std.debug.print("hello\n", .{});
}
```
```js
import { __zigar, print } from './special-exports-example-1.zig';
const { set } = __zigar;

set('env', {
    HOME: '/home/fake',
    USER: 'fake',
});
print();
```
```
HOME = /home/fake
USER = fake
```

---
[Special exports: __zigar](Special-exports-__zigar)
