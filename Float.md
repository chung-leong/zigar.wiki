Floats are used to store numbers with decimal parts. There are five types in Zig: `f16` (half-precision), `f32` (single-precision), `f64` (double-precision), `f80` (extended precision), and `f128` (quadruple-precision). They are all represented in JavaScript as `number`. Because `number` is defined by ECMA to be a double-precision float, returning `f80` and `f128` to JavaScript will result in loss in precision.

```zig
const std = @import("std");

pub fn getPi64() f64 {
    return std.math.pi;
}

pub fn getPi80() f80 {
    return std.math.pi;
}

pub fn getPi128() f128 {
    return std.math.pi;
}

pub fn printPi64() void {
    std.debug.print("pi = {d} (zig)\n", .{@as(f64, std.math.pi)});
}

pub fn printPi80() void {
    std.debug.print("pi = {d} (zig)\n", .{@as(f80, std.math.pi)});
}

pub fn printPi128() void {
    std.debug.print("pi = {d} (zig)\n", .{@as(f80, std.math.pi)});
}
```
```js
import {
    getPi64,
    getPi80,
    getPi128,
    printPi64,
    printPi80,
    printPi128,
} from './float-example-1.zig';

console.log(`pi = ${getPi64()} (js)`), 
printPi64();
console.log(`pi = ${getPi80()} (js)`), 
printPi80();
console.log(`pi = ${getPi128()} (js)`), 
printPi128();
```
```
TODO
```

Conversely, converting `f16` and `f32` to string not using [`toPrecision()](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Number/toPrecision) will lead to misleading results.

```zig
const std = @import("std");

pub fn getPi64() f64 {
    return std.math.pi;
}

pub fn getPi32() f32 {
    return std.math.pi;
}

pub fn getPi16() f16 {
    return std.math.pi;
}

pub fn printPi64() void {
    std.debug.print("pi = {d} (zig)\n", .{@as(f64, std.math.pi)});
}

pub fn printPi32() void {
    std.debug.print("pi = {d} (zig)\n", .{@as(f32, std.math.pi)});
}

pub fn printPi16() void {
    std.debug.print("pi = {d} (zig)\n", .{@as(f16, std.math.pi)});
}
```
```js
import {
    getPi16,
    getPi32,
    getPi64,
    printPi16,
    printPi32,
    printPi64,
} from './float-example-1.zig';

console.log(`pi = ${getPi64()} (js)`), 
printPi64();
console.log(`pi = ${getPi32()} (js)`), 
printPi32();
console.log(`pi = ${getPi16()} (js)`), 
printPi16();
```
```
TODO
```
