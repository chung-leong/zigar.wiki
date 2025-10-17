Set one of the system objects.

## env

An object containing environment variables overriding those provided by the OS

```zig
const std = @import("std");

var gpa = std.heap.GeneralPurposeAllocator(.{}){};

pub fn print() !void {
    var env = try std.process.getEnvMap(gpa.allocator());
    defer env.deinit();
    var iter = env.iterator();
    while (iter.next()) |entry| {
        std.debug.print("{s} = {s}\n", .{ entry.key_ptr.*, entry.value_ptr.* });
    }
}
```
```js
import { __zigar, print } from './special-exports-example-4.zig';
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

## wasi 

WASI interface object that provides base-level system call support. WebAssembly only.

```zig
const std = @import("std");

pub fn print(path: []const u8) !void {
    var file = try std.fs.openFileAbsolute(path, .{});
    defer file.close();
    const stdout = std.io.getStdOut();
    var buffer: [128]u8 = undefined;
    while (true) {
        const read = try file.read(&buffer);
        if (read == 0) break;
        _ = try stdout.write(buffer[0..read]);
    }
}
```
```js
import { fileURLToPath } from 'node:url';
import { WASI } from 'node:wasi';
import { __zigar, print } from './special-exports-example-5.zig';
const { set } = __zigar;

set('wasi', new WASI({
  version: 'preview1',
  args: [],
  env: {},
  preopens: { '/': '/' },
}));

const path = fileURLToPath(import.meta.url);
print(path);
```
```
import { fileURLToPath } from 'node:url';
import { WASI } from 'node:wasi';
import { __zigar, print } from './special-exports-example-5.zig';
const { set } = __zigar;

set('wasi', new WASI({
  version: 'preview1',
  args: [],
  env: {},
  preopens: { '/': '/' },
}));

const path = fileURLToPath(import.meta.url);
print(path);
```

---
[Special exports: __zigar](Special-exports-__zigar)
