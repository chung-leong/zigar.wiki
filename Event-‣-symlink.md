JavaScript | ~~PHP~~

---
Occurs when a system call is made to create a symbolic link.

**Usage**

```zig
const std = @import("std");
pub const symlink = std.posix.symlink;
```
```js
import { __zigar, symlink } from './event-symlink-example-1.zig';
const { on } = __zigar;

on('symlink', (evt) => {
  console.log(evt);
  return true;
})

symlink('/var/mushroom/kingdom/luigi.txt', '/var/mushroom/kingdom/mario.txt');
```
```
{
  parent: null,
  path: 'var/mushroom/kingdom/mario.txt',
  target: '/var/mushroom/kingdom/luigi.txt'
}
```

**Event fields:**

* `parent`: `object`  
  The parent directory, if the event is triggered by a call to
  [symlinkat()](https://linux.die.net/man/2/symlinkat) or 
  [std.fs.Dir.symLink()](https://ziglang.org/documentation/0.15.2/std/#std.fs.Dir.symLink).
  It's `null` when an absolute path is used to reference the file.
* `path`: `string`  
  Relative path to the link being created. No leading slash even when an absolute path is used.
* `target`: `string`  
  Absolute path to the file being linked to. 

**Return value:**

`boolean`|`undefined`  
`true` if the operation succeeds or `false` otherwise. `undefined` means the listener 
declined to handle the event, allowing the operation to be handled by the actual file system.

**Note:**

The callback function can be `async`, provided that it's never invoked in the main thread.

---
[Events](Events)
