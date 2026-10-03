JavaScript | [PHP](Interface-struct-‣-Directory-ᴾᴴᴾ)

---
The [std.Io.Dir](https://ziglang.org/documentation/0.17.0/std/#std.Io.Dir) struct
provides an interface to a directory in Zig. Objects implementing the 
[directory interface](Directory-interface) can be passed to Zig functions accepting this struct as
arguments. A JavaScript 
[Map](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Map) is can
be used to represent a directory:

```zig
const std = @import("std");

pub fn scan(dir: std.Io.Dir) !void {
    var iter = dir.iterate();
    while (try iter.next()) |entry| {
        const entry_type = switch (entry.kind) {
            .file => "file",
            .directory => "dir",
            else => "unknown",
        };
        std.debug.print("{s} ({s})\n", .{ entry.name, entry_type });
    }
}
```
```js
import { scan } from './dir-example-1.zig';

const map = new Map([
    [ 'harry-truman.txt', { type: 'file' } ],
    [ 'doris-day.txt', { type: 'file' } ],
    [ 'red-china.txt', { type: 'file' } ],
    [ 'johnnie-ray.txt', { type: 'file' } ],
    [ 'south-pacific.txt', { type: 'file' } ],
    [ 'walter-winchell.txt', { type: 'file' } ],
    [ 'joe-dimaggio.txt', { type: 'file' } ],
    [ 'wiki', { type: 'directory' } ],
]);
scan(map);
map.close();
```
```
harry-truman.txt (file)
doris-day.txt (file)
red-china.txt (file)
johnnie-ray.txt (file)
south-pacific.txt (file)
walter-winchell.txt (file)
joe-dimaggio.txt (file)
wiki (dir)
```

The `close()` function attached to the map to release the file descriptor created during the
conversion process. You can also choose to close the directory on the Zig side with the help of 
`@constCast()`:

```zig
    defer @constCast(&dir).close()
```

## Opening a file

A listener for the ['open'](Event-‣-open) event will receive the original object as `parent` when
[std.fs.dir.openFile()](https://ziglang.org/documentation/master/std/#std.Io.Dir.openFile) is used
to open one of the files contained in the directory:

```zig
const std = @import("std");
var threaded_io = std.Io.Threaded.init_single_threaded;

const io = threaded_io.io();

pub fn print(dir: std.Io.Dir, name: []const u8) !void {
    var file = try dir.openFile(io, name, .{});
    defer file.close(io);
    var stdout = std.Io.File.stdout();
    var read_buffer: [1024]u8 = undefined;
    while (true) {
        const len = file.readStreaming(io, &[1][]u8{&read_buffer}) catch break;
        if (len == 0) break;
        _ = try stdout.writeStreaming(io, "", &[1][]const u8{read_buffer[0..len]}, 1);
    }
    _ = try stdout.writeStreaming(io, "", &[1][]const u8{"\n"}, 1);
}
```
```js
import { __zigar, print } from './dir-example-2.zig';

__zigar.on('open', ({ parent, path }) => parent?.get?.(path)?.content ?? false);

const map = new Map([
    [ 'harry-truman.txt', { type: 'file', content: 'The 33rd president of the United States' } ],
    [ 'doris-day.txt', { type: 'file', content: 'A shining star of the movie musicals of the 1950s' } ],
    [ 'red-china.txt', { type: 'file', content: 'Communist victory in China’s 1945-49 civil war led to the establishment of the People’s Republic of China' } ],
    [ 'johnnie-ray.txt', { type: 'file', content: 'The Elvis of the early 1950s' } ],
    [ 'south-pacific.txt', { type: 'file', content: 'Rodgers and Hammerstein musical' } ],
    [ 'walter-winchell.txt', { type: 'file', content: 'A journalist and radio host whose mix of news and gossip attracted the attention of Americans from the 1930s through the 1950s' } ],
    [ 'joe-dimaggio.txt', { type: 'file', content: 'Baseball star with the New York Yankees' } ],
    [ 'wiki', { type: 'directory' } ],
]);
print(map, 'harry-truman.txt');
print(map, 'joe-dimaggio.txt');
map.close();
```
```
The 33rd president of the United States
Baseball star with the New York Yankees
```

**Note:**

Calling [std.Io.Dir.iterate()](https://ziglang.org/documentation/master/std/#std.Io.Dir.iterate)
with a virtual directory will crash on Linux on non-x86 platforms due to the use of 
[direct syscalls](Virtual-file-system#limitations).

---
[Interface structs](Interface-structs) | [Directory interface](Directory-interface)
