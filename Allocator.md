The [std.mem.Allocator](https://ziglang.org/documentation/master/std/#std.mem.Allocator) struct 
provides an interface to a memory allocator. It is used by Zig code to allocate and free memory. 
It can be also be used in JavaScript to allocate memory that's meant for Zig code. 

## JavaScript-to-Zig function calls

Zigar automatically provides an allocator to functions that expects one. This allocator obtains 
memory from the JavaScript language engine.

```zig
const std = @import("std");

pub fn dupe(allocator: std.mem.Allocator, s: []const u8) ![]const u8 {
    return try allocator.dupe(s);
}
```
```js
import { dupe } from './allocator-example-1.zig';

console.log(dupe('Hello world').string);
```
```
Hello world
```



```zig
const std = @import("std");
const zigar = @import("zigar");

pub const zigAllocator = zigar.mem.getDefaultAllocator();

pub fn dupe(allocator: std.mem.Allocator, s: []const u8) ![]const u8 {
    return try allocator.dupe(u8, s);
}

pub var text_ptr: ?[]const u8 = null;

pub fn print() void {
    std.debug.print("text = {?s}\n", .{text_ptr});
}
```
```js
import { default as mod, dupe, print } from './allocator-example-2.zig';

try {
    mod.text_ptr = dupe('Hello world');
} catch (err) {
    // assignment to pointer will fail because pointers in Zig memory 
    // cannot point to JavaScript memory 
}
print();
mod.text_ptr = dupe('Hello world', { allocator: mod.zigAllocator });
print();
```
```
text = null
text = Hello world
```