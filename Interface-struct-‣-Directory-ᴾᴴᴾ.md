[JavaScript](Interface-struct-‣-Directory) | PHP

---
The [std.Io.Dir](https://ziglang.org/documentation/0.17.0/std/#std.Io.Dir) struct
provides an interface to a directory in Zig. When used as an argument to function exported to PHP, it
accepts a PHP stream [resource](https://www.php.net/manual/en/language.types.resource.php). During
the conversion process a virtual file descriptor is created. This file descriptor is closed 
automatically when the resource is freed.

The following example lists the contents of a virtual directory:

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
```php
<?php

require_once __DIR__ . '/VirtualFSStream.php';

$m = zigar_use(__DIR__ . '/dir-example-1.zig');

$dir = new VirtualDir([
    'harry-truman.txt' => new VirtualFile,
    'doris-day.txt' => new VirtualFile,
    'red-china.txt' => new VirtualFile,
    'johnnie-ray.txt' => new VirtualFile,
    'south-pacific.txt' => new VirtualFile,
    'walter-winchell.txt' => new VirtualFile,
    'joe-dimaggio.txt' => new VirtualFile,
    'wiki' => new VirtualDir(),
]);
VirtualFSStream::add_root_node('we-didnt-start-the-fire', $dir);
$strm = opendir('vfs://we-didnt-start-the-fire');
$m->scan($strm);
closedir($strm);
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

As is the case with [File](Interface-struct-‣-File-ᴾᴴᴾ), closing the directory resource releases 
the file descriptor created during the conversion process. You can also choose to close the 
directory on the Zig side with the help of `@constCast()`:

```zig
    defer @constCast(&dir).close()
```

## Virtual FS wrapper

[VirtualFSStream](examples/VirtualFSStream.php) provides a relatively spartan 
[stream wrapper](https://www.php.net/manual/en/class.streamwrapper.php) that lets you to use 
strings as files. A key requirement for a stream wrapper is that it has a public "path" property.
This is necessary because [opendir](https://www.php.net/manual/en/function.opendir.php) does not 
save the path within the stream. Without the path, Zigar has no way of handling calls to 
[openat](https://linux.die.net/man/2/openat) and the likes.

This requirement means that you currently cannot pass a stream of a real directory in the file 
system:

```php
<?php

require_once __DIR__ . '/VirtualFSStream.php';

$m = zigar_use(__DIR__ . '/dir-example-1.zig');

$strm = opendir(__DIR__);
$m->scan($strm);
closedir($strm);
```
```
PHP Fatal error:  Uncaught Exception: args[0]: stream wrapper does not have the property 'path' (zig) in /home/rwiggum/examples/dir-example-1b.php:8
```

A workaround will be implemented in the next release of Zigar. Getting the path from a file 
descriptor is non-trivial so it's deferred for now.

## Opening a file

As `VirtualFSStream::dir_opendir()` does save the path to `$this`, we're able to use 
[std.Io.Dir.openFile](https://ziglang.org/documentation/0.17.0/std/#std.Io.Dir.openFile) to open a file 
using just its name:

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
```php
<?php

require_once __DIR__ . '/VirtualFSStream.php';

$m = zigar_use(__DIR__ . '/dir-example-2.zig');

$dir = new VirtualDir([
    'harry-truman.txt' => new VirtualFile('The 33rd president of the United States'),
    'doris-day.txt' => new VirtualFile('A shining star of the movie musicals of the 1950s'),
    'red-china.txt' => new VirtualFile('Communist victory in China’s 1945-49 civil war led to the establishment of the People’s Republic of China'),
    'johnnie-ray.txt' => new VirtualFile('The Elvis of the early 1950s'),
    'south-pacific.txt' => new VirtualFile('Rodgers and Hammerstein musical'),
    'walter-winchell.txt' => new VirtualFile('A journalist and radio host whose mix of news and gossip attracted the attention of Americans from the 1930s through the 1950s'),
    'joe-dimaggio.txt' => new VirtualFile('Baseball star with the New York Yankees'),
    'wiki' => new VirtualDir(),
]);
VirtualFSStream::add_root_node('we-didnt-start-the-fire', $dir);
$strm = opendir('vfs://we-didnt-start-the-fire');
$m->print($strm, 'harry-truman.txt');
$m->print($strm, 'joe-dimaggio.txt');
closedir($strm);
```
```
The 33rd president of the United States
Baseball star with the New York Yankees
```

**Note:**

Calling [std.Io.Dir.iterate()](https://ziglang.org/documentation/master/std/#std.Io.Dir.iterate)
with a virtual directory will crash on Linux on non-x86 platforms due to the use of 
[direct syscalls](Virtual-file-system-ᴾᴴᴾ#limitations).

---
[Interface structs](Interface-structs-ᴾᴴᴾ) | [Directory interface](Directory-interface-ᴾᴴᴾ)
