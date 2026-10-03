[JavaScript](Interface-struct-‣-File) | PHP

---
The [std.Io.File](https://ziglang.org/documentation/0.17.0/std/#std.Io.File) struct
provides an interface to a file in Zig. When used as an argument to function exported to PHP, it
accepts a PHP stream [resource](https://www.php.net/manual/en/language.types.resource.php). During
the conversion process a virtual file descriptor is created. This file descriptor is closed 
automatically when the resource is freed.

The following example prints the contents of a PHP memory stream:

```zig
const std = @import("std");

pub fn print(file: std.Io.File) !void {
    var write_buffer: [1024]u8 = undefined;
    var stdout_writer = std.Io.File.stdout().writer(&write_buffer);
    const stdout = &stdout_writer.interface;
    var read_buffer: [1024]u8 = undefined;
    while (true) {
        const len = file.readStreaming(io, &[1][]u8{&read_buffer}) catch break;
        if (len == 0) break;
        _ = try stdout.write(read_buffer[0..len]);
    }
    try stdout.flush();
}
```
```php
<?php

$m = zigar_use(__DIR__ . '/file-example-1.zig');

$strm = fopen("php://memory", "w+");
for ($i = 0; $i < 3; $i++) {
    fwrite($strm, "Hello world\n");
}
rewind($strm);
$m->print($strm);
fclose($strm);
```
```
Hello world
Hello world
Hello world
```

This happens even when the resource isn't freed explicitly:

```zig
const std = @import("std");
var threaded_io = std.Io.Threaded.init_single_threaded;

const io = threaded_io.io();

var copy: std.Io.File = undefined;

pub fn print(file: std.Io.File) !void {
    // save a copy for printAgain()
    copy = file;
    var write_buffer: [1024]u8 = undefined;
    var stdout_writer = std.Io.File.stdout().writer(io, &write_buffer);
    const stdout = &stdout_writer.interface;
    var read_buffer: [1024]u8 = undefined;
    while (true) {
        const len = file.readStreaming(io, &[1][]u8{&read_buffer}) catch break;
        if (len == 0) break;
        _ = try stdout.write(read_buffer[0..len]);
    }
    try stdout.flush();
}

pub fn printAgain() !void {
    try print(copy);
}
```
```php
<?php

$m = zigar_use(__DIR__ . '/file-example-6.zig');

$strm = fopen("php://memory", "w+");
for ($i = 0; $i < 3; $i++) {
    fwrite($strm, "Hello world\n");
}
rewind($strm);
$m->print($strm);
rewind($strm);
$m->printAgain();
// this prints nothing since the file offset is at the end
$m->printAgain();
$strm = null;
// the file descriptor is not valid at this point
try {
    $m->printAgain();
} catch (Exception $e) {
    echo "$e\n";
}
```
```
Hello world
Hello world
Hello world
Hello world
Hello world
Hello world
ZigException: not open for reading in /home/rwiggum/examples/file-example-6.php:18
Stack trace:
#0 /home/rwiggum/examples/file-example-6.php(18): file-example-6->printAgain()
#1 {main}
```

The file descriptor can be used to close the file on the Zig side:

```zig
const std = @import("std");
var threaded_io = std.Io.Threaded.init_single_threaded;

const io = threaded_io.io();

var copy: std.Io.File = undefined;

pub fn print(file: std.Io.File) !void {
    defer file.close(io);
    var write_buffer: [1024]u8 = undefined;
    var stdout_writer = std.Io.File.stdout().writer(io, &write_buffer);
    const stdout = &stdout_writer.interface;
    var read_buffer: [1024]u8 = undefined;
    while (true) {
        const len = file.readStreaming(io, &[1][]u8{&read_buffer}) catch break;
        if (len == 0) break;
        _ = try stdout.write(read_buffer[0..len]);
    }
    try stdout.flush();
}
```
```php
<?php

$m = zigar_use(__DIR__ . '/file-example-5.zig');

$strm = fopen("php://memory", "w+");
fwrite($strm, "Hello world\n");
rewind($strm);
$m->print($strm);
// this call will fail
fclose($strm);
```
```
Hello world
PHP Fatal error:  Uncaught TypeError: fclose(): supplied resource is not a valid stream resource in /home/rwiggum/examples/file-example-5.php:10
```

**Note:**

Calling [std.Io.File.stat()](https://ziglang.org/documentation/0.17.0/std/#std.Io.File.stat) with
a virtual file will crash on Linux on non-x86 platforms due to the use of 
[direct syscalls](Virtual-file-system-ᴾᴴᴾ#limitations).

---
[Interface structs](Interface-structs-ᴾᴴᴾ)
