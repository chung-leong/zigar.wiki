Electron no longer supports 
[external buffers](https://nodejs.org/api/n-api.html#napi_create_external_arraybuffer)
(see [issue](https://github.com/electron/electron/issues/35801)). This makes it impossible to 
expose memory from within a Zig module to JavaScript code. Global variables will 
therefore not be accessible:

```zig
pub const constant_number: i32 = 1234;
pub var variable_number: i32 = 1234;
```
```js
require('node-zigar');
const test = require('../zig/test.zig');

console.log(test.constant_number);
console.log(test.variable_number);
```
```
1234
undefined
```

Any attempt to return fixed memory will result in an error being thrown:

```zig
const std = @import("std");

pub fn greeting(allocator: std.mem.Allocator, copy: bool) ![]const u8 {
    const s = "Hello world";
    return if (copy) try allocator.dupe(u8, s) else s;
}
```
```js
require('node-zigar');
const test = require('../zig/test.zig');

console.log(test.greeting(true).string);
console.log(test.greeting(false).string);
```
```
Hello world
App threw an error during load
Error: External buffers are not allowed
    at NodeEnvironment.obtainFixedView (<anonymous>:5239:27)
    at NodeEnvironment.findMemory (<anonymous>:4297:19)
    at Proxy.callback (<anonymous>:5062:28)
    at Proxy.visitPointer (<anonymous>:765:8)
    at ErrorSet0000![]const u8.visitPointers (<anonymous>:971:33)
    at structure.constructor.visitPointers (<anonymous>:971:33)
    at NodeEnvironment.acquirePointerTargets (<anonymous>:5079:28)
    at NodeEnvironment.invokeThunk (<anonymous>:5302:14)
    at Function.greeting (<anonymous>:4606:23)
```