The [std.fs.File](https://ziglang.org/documentation/0.14.1/std/#std.fs.File) struct
provides an interface to a file in Zig. Objects implementing the [file interface](File-interface)
can be passed to Zig functions accepting this struct as arguments. 

It provides more capacities than [Reader](Interface-struct-‣-Reader) and 
[Writer](Interface-struct-‣-Writer). A virtual file descriptor gets created during the conversion
process. A `close()` function gets attached to the original object, allowing you to release the 
descriptor:

```zig
const std = @import("std");

pub fn print(file: std.fs.File) !void {
    const stdout = std.io.getStdOut();
    var buffer: [1024]u8 = undefined;
    while (true) {
        const len = try file.read(&buffer);
        if (len == 0) break;
        _ = try stdout.write(buffer[0..len]);
    }
}
```
```js
import { print } from './file-example-1.zig';

const s = Object('Hello world\n');
print(s);
s.close();
```
```
Hello world
```

Alternately, you can free the file on the Zig side:

```zig
const std = @import("std");

pub fn print(file: std.fs.File) !void {
    defer file.close();
    const stdout = std.io.getStdOut();
    var buffer: [1024]u8 = undefined;
    while (true) {
        const len = try file.read(&buffer);
        if (len == 0) break;
        _ = try stdout.write(buffer[0..len]);
    }
}
```
```js
import { print } from './file-example-1.zig';

print('Hello world\n');
```
```
Hello world
```

Limitations on what can be read from or written to in the main threaded impacting 
[Reader](Interface-struct-‣-Reader) and [Writer](Interface-struct-‣-Writer)
are applicable here. Without the use of a worker thread you can only read from a string or 
an `Uint8Array` and write to an array or `Uint8Array`.

**Note:**

Calling [std.fs.File.stat()](https://ziglang.org/documentation/0.14.1/std/#std.fs.File.stat) with
a virtual file will crash on Linux on certain platforms due the use of 
[direct syscalls](Virtual-file-system.md#limitations).

---
[Interface structs](Interface-structs) | [File](Interface-struct-‣-File)
