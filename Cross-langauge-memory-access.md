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
