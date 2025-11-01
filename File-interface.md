Interface implemented by objects representing files in the 
[virtual file system](Virtual-file-system). It contains methods for reading, writing, and 
changing file position. Methods can be either synchronous or asynchronous, with the latter case 
limiting operations to worker threads.

Objects implementing the file interface are used in the following contexts:

* As an argument of a Zig function expecting a [std.fs.File](Interface-struct-‣-File)
* As an argument of a Zig function expecting a [std.io.AnyReader](Interface-struct-‣-Reader) 
or [std.io.AnyWriter](Interface-struct-‣-Writer)
* As the return value of an ['open'](Event-‣-open.md) event listener
* As the second argument of [__zigar.redirect()]([__zigar.redirect()](__zigar.redirect(name,-stream).md))

## Automatic conversion

The following objects are automatically provided with file interfaces:

* `null` (sync, read-write)
* `string` (sync, read-only, seekable)
* `array` (sync, write-only)
* `Uint8Array` (sync, read-write, seekable)
* `Blob` (async, read-only, seekable)
* `ReadableStreamDefaultReader` (async, read-only)
* `ReadableStreamBYOBReader` (async, read-only)
* `WritableStreamDefaultWriter` (async, write-only)

Example 1:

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

// using a string as a file
print('Hello world\n'.repeat(5));
```
```
Hello world
Hello world
Hello world
Hello world
Hello world
```

Zigar attaches a `close` method to the original object that allows you to close the file descriptor
created during the conversion to `std.fs.File` from JavaScript. The above example passes a `string`
so we weren't able to do that. Making the string an object fixes this issue:

```js
import { print } from './file-example-1.zig';

const s = Object('Hello world\n'.repeat(5));
print(s);
s.close();
```

When multiple descriptors are opened to the same object, a call to `close()` closes them all.

You can also choose to close the file on the Zig side with the help of `@constCast()`.

Example 2:

```zig
const std = @import("std");

pub fn print(text: []const u8) void {
    std.debug.print("{s}\n", .{text});
}
```
```js
import { __zigar, print } from './file-example-2.zig';

print('hello');
// redirecting stderr to null
const stderr = __zigar.redirect('stderr', null);
print('world');
// restoring stderr
__zigar.redirect('stderr', stderr);
print('hello');
```
```
hello
hello
```

Example 3:

```zig
const std = @import("std");

const zigar = @import("zigar");

var gpa = std.heap.DebugAllocator(.{}).init;
var work_queue: zigar.thread.WorkQueue(worker) = .{};

pub fn startup() !void {
    try work_queue.init(.{
        .allocator = gpa.allocator(),
        .n_jobs = 1,
    });
}

pub fn shutdown(promise: zigar.function.Promise(void)) void {
    return work_queue.deinitAsync(promise);
}

pub const print = work_queue.promisify(worker.print);

const worker = struct {
    pub fn print() !void {
        var file = try std.fs.openFileAbsolute("/index.html", .{});
        defer file.close();
        const stdout = std.io.getStdOut();
        var buffer: [1024]u8 = undefined;
        while (true) {
            const len = try file.read(&buffer);
            if (len == 0) break;
            _ = try stdout.write(buffer[0..len]);
        }
    }
};
```
```js
import { __zigar, print, shutdown, startup } from './file-example-3.zig';

__zigar.on('open', async (evt) => {
  // use content from a website
  console.log(`${evt.path}:`);
  const response = await fetch(`https://example.net/${evt.path}`);
  return response.body.getReader();
})

startup();
try {
  await print();
} finally {
  await shutdown();
}
```
```
index.html:
<!doctype html><html lang="en"><head><title>Example Domain</title><meta name="viewport" content="width=device-width, initial-scale=1"><style>body{background:#eee;width:60vw;margin:15vh auto;font-family:system-ui,sans-serif}h1{font-size:1.5em}div{opacity:0.8}a:link,a:visited{color:#348}</style><body><div><h1>Example Domain</h1><p>This domain is for use in documentation examples without needing permission. Avoid use in operations.<p><a href="https://iana.org/domains/example">Learn more</a></div></body></html>
```

## Methods

If the built-in support is unable to meet your needs, you can define a stream class of your own. 
It should have the following methods:

* `poll()` *(optional)*  
  Return the number of bytes that are immediately readable/writable or a promise if no data/space 
  is currently available.
* `pread(len, offset)` *(optional)*  
  Read up to `len` bytes from the stream at `offset`. The return value is expected to be a `Uint8Array`.
* `pwrite(bytes, offset)` *(optional)* 
  Write `bytes` to the stream at `offset`. `bytes` is always a `Uint8Array`. 
* `read(len)`  
  Read up to `len` bytes from the stream. The return value is expected to be a `Uint8Array`. 
* `readnb(len)` *(optional)*  
  Perform a read operation in a non-blocking fashion.
* `write(bytes)`  
  Write `bytes` operation to stream. `bytes` is always a `Uint8Array`.
* `writenb(bytes)`  
  Perform a write in a non-blocking fashion.
* `seek(offset, whence)` *(optional)*  
  Change file position. `whence` can be 0, 1, or 2 (SET, CUR, END). If this function is absent, 
  the stream is not seekable .
* `tell()` *(optional)*  
  Return the file position.

All methods except `readnb()` and `writenb()` can be `async`. These two should throw the following
error when no data/space is available.

The write methods can be omitted when the stream is read-only and vice-versa.

```js
class WouldBlock extends Error {
  errno = 6; // EAGAIN

  constructor() {
    super(`Would block`);
  }
}
```

## Properties

* `size`: `number`  
  The size of the file.

---
[Virtual file system](Virtual-file-system) | [Directory interface](Directory-interface)
