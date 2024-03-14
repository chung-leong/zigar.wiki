This example demonstrates the basics of using Zigar. We'll import and use a function that prints
out a simple message:

```zig
const std = @import("std");

pub fn hello() void {
    std.debug.print("Hello world!", .{});
}
```

Choose the platform you're interested in:

* [Node](hello-(Node))
* [Electron](hello-(Electron))
* [NW.js](hello-(NW.js))
* [Vite](hello-(Vite))
* [Rollup](hello-(Rollup))
* [Webpack](hello-(webpack))

[SHA-1 digest example](SHA1-digest)