The `zigar.function.Generation` parametric struct provides an interface to a JavaScript
[Async Generator object](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/AsyncGenerator).
It's analogous to a [`Promise`](Promise), except that it yields data multiple times.

## JavaScript-to-Zig function calls

When a Zig function accepts a `Generator` as an argument, on the JavaScript side it returns an
async generator:

```zig
const std = @import("std");
const zigar = @import("zigar");

const Generator = zigar.function.Generator(?error{OutOfMemory}![]u8);

pub fn start() !void {
    try zigar.thread.use();
}

pub fn stop() void {
    zigar.thread.end();
}

pub fn getStrings(a: std.mem.Allocator, generator: Generator) !void {
    const thread = try std.Thread.spawn(.{}, generateStrings, .{ a, generator });
    thread.detach();
}

fn generateStrings(a: std.mem.Allocator, generator: Generator) void {
    for (0..10) |i| {
        if (!generator.yield(std.fmt.allocPrint(a, "string {d}", .{i}))) break;
    } else generator.end();
}
```
```js
import { getStrings, start, stop } from './generator-example-1.zig';

try {
    start();
    for await (const s of getStrings()) {
        console.log(s.string);
        await new Promise(r => setTimeout(r, 100));
    }
} finally {
    stop();
}
```
```
string 0
string 1
string 2
string 3
string 4
string 5
string 6
string 7
string 8
string 9
```

The code above spawns a thread, which sends strings to the JavaScript side, one after another.
Generation would pause when result previously sent hasn't been processed yet.

The `yield()` method returns false when the `for async ()` loop on the JavaScript side is
broken by a `break`, `return`, or `throw` statement:

```zig
const std = @import("std");
const zigar = @import("zigar");

const Generator = zigar.function.Generator(?error{OutOfMemory}![]u8);

pub fn start() !void {
    try zigar.thread.use();
}

pub fn stop() void {
    zigar.thread.end();
}

pub fn getStrings(a: std.mem.Allocator, generator: Generator) !void {
    const thread = try std.Thread.spawn(.{}, generateStrings, .{ a, generator });
    thread.detach();
}

fn generateStrings(a: std.mem.Allocator, generator: Generator) void {
    for (0..10) |i| {
        std.debug.print("generating item {d}\n", .{i});
        if (!generator.yield(std.fmt.allocPrint(a, "string {d}", .{i}))) break;
    } else generator.end();
}
```
```js
import { getStrings, start, stop } from './generator-example-2.zig';

try {
    start();
    for await (const s of getStrings()) {
        console.log(s.string);
        break;
    }
} finally {
    console.log('finally');
    stop();
}
```
```
generating item 0
string 0
generating item 1
finally
```

Note the order of the printed lines. The `finally` clause is reached only after `yield()` has
returned false (i.e. after the stoppage of content generation on the Zig side).

`end()` is simply `yield(null)`, with the return value ignored. It should not be called when
`yield()` has previously returned `false`.

If the function returns an error, the async generator would throw it on the JavaScript side:

```zig
const std = @import("std");
const zigar = @import("zigar");

const Generator = zigar.function.Generator(?error{OutOfMemory}![]u8);

pub fn start() !void {
    try zigar.thread.use();
}

pub fn stop() void {
    zigar.thread.end();
}

pub fn getStrings(_: std.mem.Allocator, _: Generator) !void {
    return error.OutOfMemory;
}
```
```js
import { getStrings, start, stop } from './generator-example-3.zig';

try {
    start();
    for await (const s of getStrings());
} catch (err) {
    console.error(err);
} finally {
    stop();
}
```
```
Error: Out of memory
    at getStrings (<anonymous>:1:26192)
    at file:///home/cleong/zigar.wiki/examples/generator-example-3.js:5:25 {
  number: 1
}
```

You can use the `pipe()` method to generate results from a Zig iterator:

```zig
const std = @import("std");
const zigar = @import("zigar");

var gpa = std.heap.GeneralPurposeAllocator(.{}){};
const allocator = gpa.allocator();

const Generator = zigar.function.Generator(?[]const u8);

pub fn start() !void {
    try zigar.thread.use();
}

pub fn stop() void {
    zigar.thread.end();
}

pub fn splitSequence(text: []const u8, delimiter: []const u8, generator: Generator) !void {
    const text_copy = try allocator.dupe(u8, text);
    const delimiter_copy = try allocator.dupe(u8, delimiter);
    const thread = try std.Thread.spawn(.{}, generateSequence, .{
        text_copy,
        delimiter_copy,
        generator,
    });
    thread.detach();
}

fn generateSequence(text: []const u8, delimiter: []const u8, generator: Generator) void {
    defer allocator.free(text);
    defer allocator.free(delimiter);
    const iter = std.mem.splitSequence(u8, text, delimiter);
    generator.pipe(iter);
}
```
```js
import { splitSequence, start, stop } from './generator-example-4.zig';

try {
    start();
    for await (const s of splitSequence('hello||world||123||chicken', '||')) {
        console.log(s.string);
    }
} finally {
    stop();
}
```
```
hello
world
123
chicken
```

As in case of [`Promise`](Promise), you can use `zigar.thread.WorkQueue` to handle the
asynchronous generation of results:

```zig
const std = @import("std");
const zigar = @import("zigar");

var work_queue: zigar.thread.WorkQueue(thread_ns) = .{};
const allocator = zigar.mem.getDefaultAllocator();

pub fn start(threads: usize) !void {
    try zigar.thread.use();
    try work_queue.init(.{
        .allocator = allocator,
        .n_jobs = threads,
    });
}

pub fn stop() void {
    work_queue.deinit();
    zigar.thread.end();
}

const Generator = zigar.function.GeneratorOf(thread_ns.scanDir);

pub fn scanDir(path: []const u8, generator: Generator) !void {
    const path_copy = try allocator.dupe(u8, path);
    try work_queue.push(thread_ns.scanDir, .{path_copy}, generator);
}

const thread_ns = struct {
    pub fn scanDir(path: []const u8) !std.fs.Dir.Iterator {
        defer allocator.free(path);
        const dir = try std.fs.openDirAbsolute(path, .{ .iterate = true });
        return dir.iterate();
    }
};
```
```js
import { availableParallelism } from 'os';
import { scanDir, start, stop } from './generator-example-5.zig';

try {
    start(availableParallelism());
    for await (const file of scanDir(process.cwd())) {
        console.log(`${file.name.string} (${file.kind})`);
    }
} finally {
    stop();
}
```
```
generator-example-1.js (file)
generator-example-1.zig (file)
generator-example-2.js (file)
generator-example-2.zig (file)
...
```

Because `scanDir()` returns an iterator, the third argument to `push()` is expected to
be a compatible `Generator` type. We use `zigar.function.GeneratorOf` to define it, based on the
return value of the iterator's `next()` method
([`IteratorError`](https://ziglang.org/documentation/master/std/#std.fs.Dir.IteratorError) `!`
[`Entry`](https://ziglang.org/documentation/master/std/#std.fs.Dir.Entry) in this case) with
the error set of the function itself
([`OpenError`](https://ziglang.org/documentation/master/std/#std.fs.File.OpenError) from
[`openDirAbsolute()`](https://ziglang.org/documentation/master/std/#std.fs.openDirAbsolute))
added in. If `WorkQueue` manages to obtain an iterator, `pipe()` is called on it to send its
output through to the JavaScript generator.

