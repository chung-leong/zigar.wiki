JavaScript | [PHP](https://www.php.net/manual/en/streamwrapper.stream-metadata.php)

---
Occurs when a system call is made to change the last-modified and last-accessed time of a file.

**Usage**

```zig
const std = @import("std");
pub const utimes = std.c.utimes;
```
```js
import { __zigar, utimes } from './event-utimes-example-1.zig';
const { on } = __zigar;

on('utimes', (evt) => {
  console.log(evt);
  return true;
});

utimes('/var/mushroom/kingdom/mario.txt', [
  { sec: 5000, usec: 1234 },
  { sec: 8000, usec: 4567 },
]);
```
```
{
  parent: null,
  path: 'var/mushroom/kingdom/mario.txt',
  times: { atime: 5000001234000n, mtime: 8000004567000n },
  flags: { symlinkFollow: true }
}
```

Using a file descriptor:

```zig
const std = @import("std");

pub fn setTimes(path: [:0]const u8, times: ?*[2]std.c.timeval) !void {
    const fd = try std.posix.open(path, .{}, 0);
    defer std.posix.close(fd);
    if (std.c.futimes(fd, times) != 0) return error.UnableToSetTimes;
}
```
```js
import { __zigar, setTimes } from './event-utimes-example-2.zig';
const { on } = __zigar;

on('open', (evt) => {
  return new Uint8Array(16);
});
on('uimes', (evt) => {
  console.log(evt);
  return true;
});

setTimes('/var/mushroom/kingdom/mario.txt', [
  { sec: 5000, usec: 1234 },
  { sec: 8000, usec: 4567 },
]);
```
```
{
  parent: null,
  path: 'var/mushroom/kingdom/mario.txt',
  target: Uint8Array(16) [
    0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0,
    0, 0, 0, 0
  ],
  times: { atime: 5000001234000n, mtime: 8000004567000n },
  flags: {}
}
```

**Event fields:**

* `parent`: `object`  
  The parent directory, if the event is triggered by a call to
  [utimensat()](https://man7.org/linux/man-pages/man2/utimensat.2.html) or if the file descriptor 
  was obtained using [openat()](https://man7.org/linux/man-pages/man2/openat2.2.html). It's `null`
  when an absolute path is used to reference the file.
* `target`: `object`
  The object previously returned by the `open` listener. Present only when event is triggered by 
  a call to [futimes()](https://man7.org/linux/man-pages/man3/futimes.3.html) or 
  [futimens()](https://man7.org/linux/man-pages/man3/futimens.3p.html).
* `path`: `string`  
  Relative path to the file. No leading slash even when an absolute path is used.
* `times`: `{ atime: bigint, mtime: bigint }`
  The new last-accessed and last-modified time, in nanoseconds.
* `flags`: `{ symlinkFollow: boolean }`

**Return value:**

`boolean` | `undefined`  
`true` if the operation succeeds or `false` otherwise. `undefined` means the listener declined to 
handle the event, allowing the operation to be handled by the actual file system.

**Note:**

The callback function can be `async`, provided that it's never invoked in the main thread.

---
[Events](Events)
