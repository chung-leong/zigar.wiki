## From JavaScript to Zig (native code)

JavaScript uses 
[garbage collection](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Memory_management#garbage_collection)
to manage object lifetime. In the process, the language engine would at times need to move data from one 
location to another location. For example, after an object has survived multiple sweeps, the 
[V8 engine](https://v8.dev/blog/orinoco-parallel-scavenger) would relocate it from the 
"young generation" heap to the "old generation" heap, which less frequently gc'ed.

When you call a Zig function a pointer as argument, Zigar would update the address stored in the pointer
with its target's current position in physical memory. If the target itself contains pointers, 
these too will get updated.

```zig
const std = @import("std");

pub fn set(ptr1: *i16, ptr2: *i32) void {
    ptr2.* = 0x22222222;
    ptr1.* = 0x1111;
}
```
```js
import { set } from './data-transfer-example-1.zig';

const buffer = new ArrayBuffer(16);
const i32 = new DataView(buffer, 1, 4);
const i16 = new DataView(buffer, 3, 2);
set(i16, i32);
console.log(buffer);
```
```
ArrayBuffer {
  [Uint8Contents]: <00 22 22 11 11 00 00 00 00 00 00 00 00 00 00 00>,
  byteLength: 16
}
```

```js
import { set } from './data-transfer-example-1.zig';

const buffer = new ArrayBuffer(16);
const i32 = new DataView(buffer, 1, 4);
const i16 = new DataView(buffer, 4, 2);
try {
    set(i16, i32);
} catch (err) {
    console.log(err.message);
}
```
```
Unable to simultaneously align memory to 4-byte and 2-byte boundary
```

## From Zig to JavaScript (native vode)

After a function call, Zigar would check examine pointers contained in the return value as well as
non-const pointers in the arguments.  