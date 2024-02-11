Zig enums are represented as unique objects in JavaScript.

```zig
const std = @import("std");

pub const Pet = enum { dog, cat, dragon };

pub fn print(pet: Pet) void {
    std.debug.print("pet = {s}\n", .{@tagName(pet)});
}
```
```js
import { Pet, print } from './enum-example-1.zig';

console.log(typeof Pet.dog);
print(Pet.dog);
print(Pet.cat);
```
```
object
dog
cat
```

`string` and `number` are casted automatically to enum with the corresponding name or value.

```js
import { print } from './enum-example-1.zig';

print('dog');
print(1);
try {
  print('dingo');
} catch (err) {
  console.log(err.message);
}
```
```
pet = dog
pet = cat
print(args[0]): Enum item of the type enum-example-1.Pet expected, received dingo
```