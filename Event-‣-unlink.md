JavaScript | [PHP](https://www.php.net/manual/en/streamwrapper.unlink.php)

---
Occurs when a system call is made to remove a file.

**Usage**

```zig
const std = @import("std");
pub const unlink = std.posix.unlink;
```
```js
import { __zigar, unlink } from './event-unlink-example-1.zig';
const { on } = __zigar;

on('unlink', (evt) => {
  console.log(evt);
  return true;
})

unlink('/var/mushroom/kingdom/mario.txt');
```
```
{ parent: null, path: 'var/mushroom/kingdom/mario.txt' }
```

**Event fields:**

* `parent`: `object`  
  The parent directory, if the event is triggered by a call to
  [unlinkat()](https://linux.die.net/man/2/unlinkat) or 
  [std.Io.Dir.deleteFile()](https://ziglang.org/documentation/0.17.0/std/#std.Io.Dir.deleteFile).
  It's `null` when an absolute path is used to reference the file.
* `path`: `string`  
  Relative path to the file. No leading slash even when an absolute path is used.

**Return value:**

`boolean`|`undefined`  
`true` if the operation succeeds or `false` otherwise. `undefined` means the listener 
declined to handle the event, allowing the operation to be handled by the actual file system.

**Note:**

The callback function can be `async`, provided that it's never invoked in the main thread.

---
[Events](Events)
