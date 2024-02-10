In Zig, there are two varieties of integers: signed and unsigned. The former has the prefix `i` and is used when negative values are possible. The latter has the prefix `u` and is used when a variable is always positive. Integers in Zig have arbitrary bit-size (up to 65535). Ones that are 32-bit or smaller are represented in JavaScript as `number`. Those larger than 32-bit are represented as `bigint`.

```zig
const std = @import("std");

pub fn print32(number: i32) void {
    std.debug.print("number = {d}\n", .{number});
}

pub fn print33(number: i33) void {
    std.debug.print("number = {d}\n", .{number});
}
```
```js
import { print32, print33 } from './int-example-1.zig';

print32(123);
try {
    print33(123);
} catch (err) {
    console.log(err.message);
}
print33(123n);
```
```
number = 123
print33(args[0]): Cannot mix BigInt and other types, use explicit conversions
number = 123
```

Two special integer types, `isize` and `usize`, can be either `number` or `bigint` in JavaScript depending on whether their values exceed [`MAX_SAFE_INTEGER`](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Number/MAX_SAFE_INTEGER).

```zig
pub fn number(big: bool) usize {
    return if (big) 0xFFFF_FFFF_FFFF_FFF else 0x001F_FFFF_FFFF_FFFF;
}
```
```js
import { number } from './int-example-2.zig';

console.log(typeof number(false));
console.log(typeof number(true));
```
```
number
bigint
```
When runtime safety is active (i.e. when `optimize` is `Debug` or `ReleaseSafe`), values exceeding a type's range will cause an error to be thrown on the JavaScript side.

```zig
const std = @import("std");

pub fn print8(number: i8) void {
    std.debug.print("number = {d}\n", .{number});
}
```
```
import { print8 } from './int-example-3.zig&optimize=Debug';

try {
   print8(128);
} catch (err) {
   console.log(err.message);
}
```
```
print8(args[0]): Int8 cannot represent the value given: 128
```

When runtime safety is off, an integer overflow would not cause an error. Te value would simply wrap around.

```
import { print8 } from './int-example-3.zig&optimize=ReleaseSmall';

print8(128);
```
```
-128
```

Integers smaller than 8-bit like `u2` or `u4` are typically only used in [packed struct](Struct). Using only as many bits as necessary for the range required helps reduce the size of data structures. 

```zig
pub const UserPreferences = packed struct {
    option1: bool = false,
    option2: u2 = 0,
    option3: u3 = 0,
    option4: u4 = 0,
    option5: bool = false,
    option6: bool = false,
    option7: u2 = 0,
    option8: u2 = 0,
};
```
```js
import { UserPreferences } from './int-example-4.zig';

const pref = new UserPreferences({ 
    option2: 2,
    option3: 7,
    option4: 15,
    option7: 1,
    option8: 3,
});
console.log(pref.valueOf());
console.log(`size = ${pref.dataView.byteLength}`);
```
```
{
  option1: false,
  option2: 2,
  option3: 7,
  option4: 15,
  option5: false,
  option6: false,
  option7: 1,
  option8: 3
}
size = 2
```