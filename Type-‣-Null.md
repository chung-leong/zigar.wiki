The literal **null** in Zig is represented as `null` in JavaScript. You will only encounter it if 
you explicitly export `null`.

```zig
pub const Null = null;
```
```js
import { Null } from './null-example-1.zig';

console.log(Null);
```
```
null
```

As `@TypeOf(null)` is a comptime type, you can only put it into a [struct](Type-‣-Struct) if you 
make it a [comptime field](Comptime-fields):

```zig
pub const NumberAndNothing = struct {
    number: i32,
    comptime nothing: @TypeOf(null) = null,
};
```
```js
import { NumberAndNothing } from './null-example-2.zig';

const struct = new NumberAndNothing({ number: 1234 });
console.log(struct.valueOf());
```

---
[Types](Types)
