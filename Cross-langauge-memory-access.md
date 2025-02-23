In a hybrid JavaScript-Zig application, each language has its own pool of memory. One is structured
to meet the needs of a dynamic language; the other meanwhile employs a scheme common to low-level,
programming languages:

![JavaScript vs Zig memory](images/javascript-zig-memory.png)

At times one language will need to access data stored in the memory of the other language. For 
instance, when a Zig function is called from JavaScript, it has to read data from variables passed
as arguments. While Zigar tries to make interoperation seamless, there're potential pitfalls.
Understanding what happens under the hood can help you diagnose problems when things don't work as
you'd expect.

## Passing arguments to Zig from JavaScript

Zig code is incapable of interacting with basic JavaScript types like `number`, `string`, and 
`object`. It can't read them, it can't modify them. These are too high-level. Zig works with 
lower-level data structures. [Zig data objects](Zig-data-structures-in-JavaScript) are just bytes
in continous memory. In JavaScript they're backed by instances of 
[`ArrayBuffer`](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/ArrayBuffer).

Regular JavaScript types are automatically converted to Zig data objects. Consider the following example:

```zig
const std = @import("std");

pub const Actor = struct {
    name: []u8,
    age: u32,
};

pub fn print(actor: Actor) void {
    std.debug.print("{s} is {d} years' old\n", .{ actor.name, actor.age });
}

pub fn deage(actor: *Actor, years: u32) void {
    actor.age -= years;
}
```
```js
import { print, deage } from './memory-example-1.zig';

const actor = {
    name: 'Arnold Schwarzenegger',
    age: 77,
};

print(actor);
deage(actor, 40);
print(actor);
```
```
Arnold Schwarzenegger is 77 years' old
Arnold Schwarzenegger is 77 years' old
```

Here, `actor` is a regular JavaScript object. When we call `print()`, a new Zig data object of the 
type `Actor` gets created using the content from the JavaScript object. `string` becomes `[]u8` and
`number` becomes `u32`. `print()` had no problem receiving a copy of `actor` because that's what 
the function is expecting. `deage()` on the other hand did not work as expected because it's 
supposed to modify the incoming object. It only modified the temporary copy, leaving the original 
object unchanged.

The above example would work properly if we'd started out with a Zig data object:

```js
import { Actor, print, deage } from './memory-example-1.zig';

const actor = new Actor({
    name: 'Arnold Schwarzenegger',
    age: 77,
});

print(actor);
deage(actor, 40);
print(actor);
```
```
Arnold Schwarzenegger is 77 years' old
Arnold Schwarzenegger is 37 years' old
```

Native code is capable of directly modifying the bytes in the `ArrayBuffer`. On the other hand 
WebAssembly code has no access to JavaScript memory. When a function call occurs, arguments are 
copied into WebAssembly memory and copied back afterward (when modifications are possible).

Copying can also occur during native code execution when a misaligned pointer is encountered. The 
example above still works when the object’s position in memory is off by one byte thanks to this
correction mechanism:

```js
import { __zigar, Actor, print, deage } from './memory-example-1.zig';

console.log(`alignment = ${__zigar.alignOf(Actor)}`);
const size = __zigar.sizeOf(Actor);
const buffer = new ArrayBuffer(size + 1);
const dv = new DataView(buffer, 1);
const actor = Actor(dv);
actor.$ = {
  name: 'Arnold Schwarzenegger',
  age: 77,
};

print(actor);
deage(actor, 40);
print(actor);
```
```
alignment = 8
Arnold Schwarzenegger is 77 years' old
Arnold Schwarzenegger is 37 years' old
```

Pointers passed to a function can be assumed to be valid only during the call. Afterward, the 
memory they referred to could be freed by JavaScript’s garbage collector. If the function 
accepts a [`Promise`](Promise) or [`Generator`](Generator) as an argument, then the lifetime of 
pointers is extended until the promise is resolved or the generator is stopped. Consider the 
following:

```zig
const std = @import("std");
const zigar = @import("zigar");

pub fn print(text: []const u8, promise: zigar.function.Promise(void)) !void {
    try zigar.thread.use();
    const thread = try std.Thread.spawn(.{}, output, .{ text, promise });
    thread.detach();
    // text will survive beyound this point
}

fn output(text: []const u8, promise: zigar.function.Promise(void)) void {
    std.debug.print("{s}\n", .{text});
    promise.resolve({});
    // text can now be gc'ed
    zigar.thread.end();
}
```
```js
import { print } from './memory-example-2.zig';

await print('Hello world');
```
```
Hello world
```

If `promise` were not present, there would be non-zero chance that `text` could be 
garbage-collected before the new thread get around to it.
