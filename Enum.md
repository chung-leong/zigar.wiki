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

`string` and `number` are casted automatically to enums with the corresponding name or value.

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

Conversely, enums can be converted to `string` and `number` using [String()](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/String/String) and [Number()](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Number/Number).

```js
import { Pet } from './enum-example-1.zig';

console.log(String(Pet.cat));
console.log(Number(Pet.cat));
```
```
cat
1
```

[valueOf()](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Object/valueOf) and 
[JSON.stringify()](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/JSON/stringify) also convert enums to strings.

```js
import { Pet } from './enum-example-1.zig';

console.log(Pet.cat.valueOf());
console.log(JSON.stringify(Pet.cat));
```
```
cat
"cat"
```

Enums can appear inside [packed structs](Struct). An enum with 4 items would take up 2 bits, while an enum with 8 items would take up 3.

```zig
pub const Pet = enum { dog, cat, dragon, kangaroo };
pub const Car = enum { Toyota, Ford, Volkswagen, Tesla, Saab, Fiat, Nissan, Kia };
pub const Computer = enum { Apple, Dell, Lenovo, HP };

pub const Owner = packed struct {
    pet: Pet,
    car: Car,
    computer: Computer,
};
```
```js
import { Owner } from './enum-example-2.zig';

const owner = new Owner({ pet: 'kangaroo', car: 'Toyota', computer: 'Dell' });
console.log(owner.valueOf());
console.log(`size = ${owner.dataView.byteLength}`);
```
```
{ pet: 'kangaroo', car: 'Toyota', computer: 'Dell' }
size = 1
```