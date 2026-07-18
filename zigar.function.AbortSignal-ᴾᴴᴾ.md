[JavaScript](zigar.function.AbortSignal) | PHP

---
Struct that acts as an interface to an `AbortSignal` object.

**Usage**

```zig
const std = @import("std");
const zigar = @import("zigar");

const Promise = zigar.function.Promise(error{Aborted}!void);

pub fn start() !void {
    try zigar.thread.use();
}

pub fn stop() void {
    zigar.thread.end();
}

pub fn idle(promise: Promise, signal: zigar.function.AbortSignal) !void {
    const thread = try std.Thread.spawn(.{}, spin, .{ promise, signal });
    thread.detach();
}

pub fn spin(promise: Promise, signal: zigar.function.AbortSignal) void {
    while (signal.off()) {}
    promise.resolve(error.Aborted);
}
```
```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Revolt\EventLoop;

ini_set('zigar.event_loop', 'revolt');

EventLoop::defer(function() {
    $m = zigar_use(__DIR__ . '/abort-signal-example-1.zig');
    try {
        $m->start();
        $signal = new AbortSignal();
        EventLoop::delay(0.2, function() use($signal) {
            $signal->abort();
        });
        $m->idle(signal: $signal);
    } catch (Exception $e) {
        print_r($e);
    } finally {
        $m->stop();
    }
});
EventLoop::run();
```
```
ZigException Object
(
    [error] => aborted
)
```

**Struct fields:**

* `ptr`: `*const volatile i32`

**Functions:**

* [on(self)](zigar.function.AbortSignal.on(self)-ᴾᴴᴾ)
* [off(self)](zigar.function.AbortSignal.off(self)-ᴾᴴᴾ)

---
[Abort Signal](Interface-struct-‣-Abort-signal-ᴾᴴᴾ)
