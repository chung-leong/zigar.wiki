[std.io.AnyWriter](https://ziglang.org/documentation/0.14.1/std/#std.io.AnyWriter) provides write
access to data streams. Objects implementing the write portion of the
[file interface](File-interface) can be passed to Zig functions accepting this struct as arguments. 
The converse is not possible. JavaScript cannot directly use Zig writers.

## Using synchronous stream

## Using asychronous stream

```zig
const std = @import("std");

const zigar = @import("zigar");

var gpa = std.heap.GeneralPurposeAllocator(.{}){};
var work_queue: zigar.thread.WorkQueue(thread_ns) = .{};

pub fn startup() !void {
    try work_queue.init(.{ .allocator = gpa.allocator() });
}

pub fn shutdown(promise: zigar.function.Promise(void)) void {
    work_queue.deinitAsync(promise);
}

pub fn save(
    writer: std.io.AnyWriter,
    promise: zigar.function.PromiseOf(thread_ns.save),
) !void {
    try work_queue.push(thread_ns.save, .{writer}, promise);
}

const thread_ns = struct {
    pub fn save(writer: std.io.AnyWriter) !void {
        var buffer: [128]u8 = undefined;
        for (&buffer, 0..) |*ptr, i| ptr.* = @intCast(i);
        _ = try writer.write(&buffer);
    }
};
```
```js
import { save, shutdown, startup } from './writer-example-1.zig';

startup() 
try {
  const stream = new WritableStream({
    write(buf) {
      console.log(buf);
    }
  });
  const writer = stream.getWriter();
  await save(writer);
} finally {
  await shutdown();
}
```
```
Uint8Array(128) [
   0,  1,  2,  3,  4,  5,  6,  7,  8,  9, 10, 11,
  12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23,
  24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35,
  36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47,
  48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59,
  60, 61, 62, 63, 64, 65, 66, 67, 68, 69, 70, 71,
  72, 73, 74, 75, 76, 77, 78, 79, 80, 81, 82, 83,
  84, 85, 86, 87, 88, 89, 90, 91, 92, 93, 94, 95,
  96, 97, 98, 99,
  ... 28 more items
]
```

----
[Interface structs](Interface-structs) | [Reader](Interface-struct-‣-Reader)
